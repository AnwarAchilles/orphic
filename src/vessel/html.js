/*
 * O R P H I C — custom code layer (src/vessel/html.js, bundled after gsap.js)
 *
 * The "html" element: your own HTML + CSS (+ JS) inside a composition — a UI card, a chart, magazine
 * typography, anything the built-in elements cannot draw — still frame-exact:
 *
 *   { "type": "html", "id": "card", "x": "50%", "y": "50%", "width": 900, "height": 520,
 *     "html": "<div class='card'><h1>Hello</h1></div>",
 *     "css":  ".card { … } h1 { animation: pop .8s ease-out both .3s } @keyframes pop { from { transform: scale(.6); opacity: 0 } }",
 *     "js":   "orphic.onFrame(t => document.querySelector('#n').textContent = Math.round(t * 40))",
 *     "fonts": ["Space Grotesk"] }
 *
 * How it stays frame-exact: the code lives in a hidden iframe of width × height. For a frame at time t
 * (seconds since the element's start) every CSS animation / transition / element.animate() is paused and
 * set to t, the onFrame callbacks run with t, then the DOM is copied with its computed styles into an SVG
 * <foreignObject>, decoded as an image and drawn on the canvas. Export waits for the exact snapshot of each
 * frame (Engine.renderExact → exact()); the live preview draws the latest one and redraws when the next arrives.
 *
 * Rules for the code: animate with CSS (@keyframes, transitions) or element.animate(), or compute from t in
 * orphic.onFrame — never with setTimeout / setInterval / requestAnimationFrame / Date (not seekable).
 * <img> sources are inlined; fonts come from Google Fonts by name ("fonts"). Not supported: ::before / ::after
 * content, CSS background-image URLs, <video> inside the code (use a video element under it).
 * The JS runs inside the Studio page with its privileges: treat composition code like code you paste.
 */
(function (global) {
  'use strict';

  const Orphic = global.Orphic;
  if (!Orphic || typeof document === 'undefined') return;

  const hosts = new Map(); // element id → host
  const KEEP = 6;          // snapshots kept per element

  /* modern-screenshot (jsDelivr, version locked, ES module, loaded on first use — like GSAP and three):
   * it clones the live DOM with only the styles that differ from the defaults, embeds fonts/images and
   * rasterises into a canvas. A context per element is reused frame after frame. If the CDN is not reachable,
   * the built-in copy below is used. Either way the result is a bitmap: drawing it each frame is cheap
   * (an SVG image was re-rasterised by the browser on every drawImage). */
  const Shot = {
    src: 'https://cdn.jsdelivr.net/npm/modern-screenshot@4.7.0/dist/index.mjs',
    lib: null,
    load() {
      Shot.lib = Shot.lib || import(/* webpackIgnore: true */ Shot.src).catch((e) => {
        console.warn(`Orphic html: modern-screenshot could not be loaded from ${Shot.src} — using the built-in copy (${e.message})`);
        return null;
      });
      return Shot.lib;
    },
  };
  const still = (node) => { if (node && node.style) { node.style.animation = 'none'; node.style.transition = 'none'; } };

  /** A canvas of w × h at `scale` with `img` drawn in it (fallback path). */
  function raster(img, w, h, scale) {
    const c = document.createElement('canvas');
    c.width = Math.max(1, Math.round(w * scale));
    c.height = Math.max(1, Math.round(h * scale));
    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
    return c;
  }

  const XHTML = 'http://www.w3.org/1999/xhtml';
  const tag = (name) => '<' + name; // tag literals stay out of the source (the bundler strips some of them)

  /* ─────────────────────────── fonts ─────────────────────────── */

  const fontCache = new Map(); // css2 query → @font-face css with the files inlined

  const toDataURL = (blob) => new Promise((done, fail) => {
    const r = new FileReader();
    r.onload = () => done(r.result);
    r.onerror = fail;
    r.readAsDataURL(blob);
  });

  /** Google Fonts → @font-face rules with the font files inlined (an SVG image cannot fetch anything). */
  async function fontFaces(families) {
    const names = [...new Set(families.filter(Boolean).map((f) => String(f).trim()))];
    if (!names.length) return '';
    const query = names.map((f) => `family=${encodeURIComponent(f).replace(/%20/g, '+')}:wght@300;400;500;600;700;800;900`).join('&');
    if (fontCache.has(query)) return fontCache.get(query);
    const job = (async () => {
      try {
        let css = await (await fetch(`https://fonts.googleapis.com/css2?${query}&display=block`)).text();
        const urls = [...new Set([...css.matchAll(/url\((https:[^)]+)\)/g)].map((m) => m[1]))];
        const inlined = await Promise.all(urls.map(async (u) => [u, await toDataURL(await (await fetch(u)).blob())]));
        for (const [u, data] of inlined) css = css.split(u).join(data);
        return css;
      } catch (e) {
        console.warn('Orphic html: fonts could not be loaded', names, e);
        return '';
      }
    })();
    fontCache.set(query, job);
    return job;
  }

  /* ─────────────────────────── hosts ─────────────────────────── */

  /** The hidden iframe that holds one element's code. */
  async function host(el, composition) {
    const w = Math.max(1, Math.round(Number(el.width) || 0)), h = Math.max(1, Math.round(Number(el.height) || 0));
    const frame = document.createElement('iframe');
    frame.setAttribute('aria-hidden', 'true');
    frame.tabIndex = -1;
    Object.assign(frame.style, { position: 'fixed', left: '-30000px', top: '0', width: `${w}px`, height: `${h}px`, border: '0', opacity: '0', pointerEvents: 'none' });
    document.body.appendChild(frame);
    const win = frame.contentWindow, doc = frame.contentDocument;

    const fonts = await fontFaces([...(el.fonts || []), ...(composition.fonts || []).map((f) => (typeof f === 'string' ? f : f.google && f.google.split(':')[0]))]);
    const base = doc.createElement('style');
    base.textContent = `html,body{margin:0;padding:0;width:${w}px;height:${h}px;overflow:hidden;background:transparent}*{box-sizing:border-box}\n${fonts}`;
    const own = doc.createElement('style');
    own.textContent = String(el.css || '');
    doc.head.append(base, own);
    doc.body.innerHTML = String(el.html || '');

    // <img>: inline every source (through the Orphic media proxy for remote files)
    await Promise.all([...doc.images].map(async (img) => {
      const src = img.getAttribute('src');
      if (!src || src.startsWith('data:')) return;
      try {
        img.src = await toDataURL(await (await fetch(Orphic.mediaSrc(src, 'image'))).blob());
        await img.decode().catch(() => {});
      } catch (e) {
        console.warn(`Orphic html: image "${src}" could not load`);
      }
    }));

    const h0 = { el, frame, win, doc, w, h, fonts, hooks: [], cache: new Map(), last: null, busy: null, want: null };
    win.orphic = { onFrame: (fn) => typeof fn === 'function' && h0.hooks.push(fn), width: w, height: h };
    if (el.js) {
      const s = doc.createElement('script');
      s.textContent = String(el.js);
      try { doc.body.appendChild(s); } catch (e) { console.warn(`Orphic html: the js of "${el.id}" failed`, e); }
    }
    await doc.fonts.ready.catch(() => {});
    return h0;
  }

  /* ─────────────────────────── snapshots ─────────────────────────── */

  const SKIP = new Set(['SCRIPT', 'STYLE', 'LINK', 'META', 'TEMPLATE', 'NOSCRIPT']);

  /** A copy of `node` with every computed style written inline (what the SVG image will show). */
  function copy(node, win) {
    if (node.nodeType === 3) return node.cloneNode(false);
    if (node.nodeType !== 1 || SKIP.has(node.tagName)) return null;
    let out;
    if (node.tagName === 'CANVAS') {
      out = document.createElementNS(XHTML, 'img');
      try { out.setAttribute('src', node.toDataURL()); } catch (e) { /* tainted canvas: left empty */ }
    } else {
      out = node.cloneNode(false);
      if (node.tagName === 'INPUT' || node.tagName === 'TEXTAREA') out.setAttribute('value', node.value);
    }
    const cs = win.getComputedStyle(node);
    let style = '';
    for (let i = 0; i < cs.length; i++) {
      const k = cs[i];
      style += `${k}:${cs.getPropertyValue(k)};`;
    }
    out.setAttribute('style', style + 'animation:none;transition:none;');
    for (const child of node.childNodes) {
      const c = copy(child, win);
      if (c) out.appendChild(c);
    }
    return out;
  }

  /** The picture of a host at t seconds (since the element start), as a bitmap of w × h × scale. */
  async function snapshot(h0, t, scale) {
    const ms = Math.max(0, t * 1000);
    for (const fn of h0.hooks) {
      try { fn(t); } catch (e) { console.warn(`Orphic html: onFrame of "${h0.el.id}" failed`, e); }
    }
    for (const a of h0.doc.getAnimations()) {
      a.pause();
      a.currentTime = ms;
    }
    const lib = await Shot.load();
    if (lib) {
      if (!h0.shot || h0.shotScale !== scale) {
        if (h0.shot) lib.destroyContext(h0.shot);
        h0.shot = await lib.createContext(h0.doc.body, {
          width: h0.w, height: h0.h, scale, backgroundColor: null, autoDestruct: false, timeout: 30000,
          drawImageInterval: 0,                                   // no wait between draws (a Safari workaround)
          font: h0.fonts ? { cssText: h0.fonts } : false,         // the Google Fonts already inlined for this host
          onCloneEachNode: still,                                 // the copy is a still of this moment
        });
        h0.shotScale = scale;
      }
      return lib.domToCanvas(h0.shot);
    }
    const root = document.createElementNS(XHTML, 'div');
    const bs = h0.win.getComputedStyle(h0.doc.body);
    root.setAttribute('style', `width:${h0.w}px;height:${h0.h}px;overflow:hidden;position:relative;font-family:${bs.fontFamily};color:${bs.color};`);
    for (const child of h0.doc.body.childNodes) {
      const c = copy(child, h0.win);
      if (c) root.appendChild(c);
    }
    const fonts = h0.fonts ? `${tag('style')}>${h0.fonts}${tag('/style')}>` : '';
    const svg = `${tag('svg')} xmlns="http://www.w3.org/2000/svg" width="${h0.w}" height="${h0.h}">${tag('foreignObject')} x="0" y="0" width="100%" height="100%">`
      + `${tag('div')} xmlns="${XHTML}">${fonts}${new XMLSerializer().serializeToString(root)}${tag('/div')}>${tag('/foreignObject')}>${tag('/svg')}>`;
    const img = new Image();
    img.src = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;
    await img.decode();
    return raster(img, h0.w, h0.h, scale);
  }

  /** The preview quality (export runs at 1): snapshots are made at that size. */
  const scaleOf = (engine) => Math.min(1, Math.max(0.1, Number(engine.scale) || 1));
  const keyOf = (t, scale) => `${Math.round(Math.max(0, t) * 1000)}@${scale}`;

  /** Make (or reuse) the snapshot at t; one at a time per host. */
  async function ready(h0, t, scale) {
    const key = keyOf(t, scale);
    if (h0.cache.has(key)) return h0.cache.get(key);
    while (h0.busy) await h0.busy;
    if (h0.cache.has(key)) return h0.cache.get(key);
    h0.busy = snapshot(h0, t, scale).then((img) => {
      h0.cache.set(key, img);
      h0.last = img;
      if (h0.cache.size > KEEP) h0.cache.delete(h0.cache.keys().next().value);
      return img;
    }, (e) => {
      console.warn(`Orphic html: "${h0.el.id}" could not be drawn`, e);
      return null;
    }).finally(() => { h0.busy = null; });
    return h0.busy;
  }

  /**
   * Live preview: never queue. While a snapshot is being made, only the newest wanted moment is remembered;
   * when it finishes, that one is made next (frames in between are skipped — the picture catches up, the page
   * stays free). The frame on screen is redrawn when its own snapshot arrives (paused preview).
   */
  function live(engine, h0, local, scale) {
    if (h0.busy) { h0.want = { local, scale }; return; }
    const shown = engine.shown;
    ready(h0, local, scale).then((made) => {
      if (made && engine.shown === shown) engine.renderFrame(shown);
      const next = h0.want;
      h0.want = null;
      if (next && !h0.cache.has(keyOf(next.local, next.scale))) live(engine, h0, next.local, next.scale);
    });
  }

  /** The html elements on screen at `time`, with their own time (the scene before too, during a transition). */
  function visible(engine, time) {
    const out = [];
    const { entry, local } = engine.locate(time);
    if (!entry) return out;
    const add = (scene, l) => scene.elements.forEach((el) => {
      if (el.type !== 'html' || l < el.start || (el.duration != null && l >= el.start + el.duration)) return;
      out.push([el, l - el.start]);
    });
    add(entry.scene, local);
    const tr = entry.scene.transition;
    const prev = engine.timeline[entry.index - 1];
    if (prev && tr && tr.type !== 'none' && local < tr.duration) add(prev.scene, prev.scene.duration - 1e-6);
    return out;
  }

  /* ─────────────────────────── the plugin ─────────────────────────── */

  const Html = {
    async load(engine, c) {
      hosts.forEach((h0) => {
        if (h0.shot && Shot.lib) Shot.lib.then((lib) => lib && lib.destroyContext(h0.shot)).catch(() => {});
        h0.frame.remove();
      });
      hosts.clear();
      const els = c.scenes.flatMap((s) => s.elements.filter((e) => e.type === 'html'));
      await Promise.all(els.map(async (el) => {
        try {
          hosts.set(el.id, await host(el, c));
        } catch (e) {
          console.warn(`Orphic html: "${el.id}" could not be set up`, e);
        }
      }));
    },

    /** Export / paused preview: the exact snapshots of this frame first. */
    async exact(engine, time) {
      const scale = scaleOf(engine);
      await Promise.all(visible(engine, time).map(([el, t]) => hosts.has(el.id) && ready(hosts.get(el.id), t, scale)));
    },

    draw(engine, el, p, t) {
      if (el.type !== 'html') return false;
      const h0 = hosts.get(el.id);
      const w = Number(p.width) || (h0 ? h0.w : 0), h = Number(p.height) || (h0 ? h0.h : 0);
      if (!h0 || !w || !h) return true;
      const local = t - (el.start || 0);
      const scale = scaleOf(engine);
      let img = h0.cache.get(keyOf(local, scale));
      if (!img) {
        // live preview: draw the latest snapshot now, the right one is made and drawn when it is ready
        img = h0.last;
        live(engine, h0, local, scale);
      }
      if (!img) return true;
      const [x, y] = engine.box(p, w, h);
      const ctx = engine.ctx;
      if (p.radius && ctx.roundRect) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, Number(p.radius));
        ctx.clip();
      }
      ctx.drawImage(img, x, y, w, h);
      return true;
    },
  };

  Orphic.Html = Orphic.use(Html);
})(typeof window !== 'undefined' ? window : globalThis);
