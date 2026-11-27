/*
 * O R P H I C — SVG layer (src/vessel/svg.js, bundled after html.js)
 *
 * The "svg" element: vector art — an illustration, an icon, a logo — from a file or written inline,
 * recoloured with the theme:
 *
 *   { "type": "svg", "src": "assets/media/rocket.svg", "x": "50%", "y": "50%", "width": 420 }
 *   { "type": "svg", "svg": "<svg viewBox='0 0 24 24'><path d='…' fill='currentColor'/></svg>", "width": 160, "color": "$accent" }
 *   { "type": "svg", "src": "…", "width": 600, "colors": { "#000000": "$text", "#ff5a5f": "$primary" } }
 *
 *   color    replaces currentColor (icon sets use it)
 *   colors   { "<color in the file>": "<new color or $token>" } — every match in the file is replaced
 *   fill     one color for the whole art (a silhouette)
 *   width / height   the box; one of them is enough (the other follows the art's proportions)
 *
 * The art is rasterised at the size it is drawn, so it stays sharp. It moves like any element (x, y, in,
 * out, loop, animation, gsap, clip). Animated SVG (SMIL / CSS inside the file) shows its first state — for
 * animated vectors use the "html" element.
 */
(function (global) {
  'use strict';

  const Orphic = global.Orphic;
  if (!Orphic || typeof document === 'undefined') return;

  const arts = new Map(); // element id → { img, w, h }
  const SVG_NS = 'http://www.w3.org/2000/svg';

  /** The SVG source of an element: inline markup, or the file (through the Orphic media proxy). */
  async function source(el) {
    if (el.svg) return String(el.svg);
    const res = await fetch(Orphic.mediaSrc(String(el.src), 'image'));
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.text();
  }

  /** Parse, recolour and size the art; returns { svg text, natural w, h }. */
  function prepare(text, el, box) {
    const doc = new DOMParser().parseFromString(text, 'image/svg+xml');
    const root = doc.documentElement;
    if (!root || root.nodeName.toLowerCase() !== 'svg' || doc.getElementsByTagName('parsererror').length) throw new Error('not an SVG');
    if (!root.getAttribute('xmlns')) root.setAttribute('xmlns', SVG_NS);
    // natural proportions from viewBox, else width/height attributes
    const vb = (root.getAttribute('viewBox') || '').split(/[\s,]+/).map(Number);
    let nw = vb.length === 4 && vb[2] > 0 ? vb[2] : parseFloat(root.getAttribute('width')) || 300;
    let nh = vb.length === 4 && vb[3] > 0 ? vb[3] : parseFloat(root.getAttribute('height')) || 150;
    if (!root.getAttribute('viewBox')) root.setAttribute('viewBox', `0 0 ${nw} ${nh}`);
    // the drawn size: rasterise at it (× device scale) so the art stays sharp
    const w = box.w || (box.h ? (box.h * nw) / nh : nw);
    const h = box.h || (box.w ? (box.w * nh) / nw : nh);
    root.setAttribute('width', String(Math.max(1, Math.round(w * box.k))));
    root.setAttribute('height', String(Math.max(1, Math.round(h * box.k))));
    root.setAttribute('preserveAspectRatio', el.fit === 'fill' ? 'none' : el.fit === 'cover' ? 'xMidYMid slice' : 'xMidYMid meet');
    let out = new XMLSerializer().serializeToString(doc);
    if (el.colors && typeof el.colors === 'object') {
      for (const [from, to] of Object.entries(el.colors)) {
        out = out.replace(new RegExp(from.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi'), String(to));
      }
    }
    if (el.color) out = out.replace(/currentColor/g, String(el.color));
    if (el.fill) {
      // a silhouette: every painted shape gets the one color
      out = out.replace(/\sfill="(?!none)[^"]*"/g, ` fill="${el.fill}"`).replace(/fill:\s*(?!none)[^;"]+/g, `fill:${el.fill}`);
      out = out.replace(/^(\s*[^>]*?<svg\b)/, `$1 fill="${el.fill}"`);
    }
    return { text: out, w, h };
  }

  const Svg = {
    async load(engine, c) {
      arts.clear();
      const k = 2; // rasterise at 2× for a sharp preview and export at any scale ≤ 2
      const els = c.scenes.flatMap((s) => s.elements.filter((e) => e.type === 'svg'));
      await Promise.all(els.map(async (el) => {
        try {
          const box = { w: Number(Orphic.resolve('width', el.width, c)) || 0, h: Number(Orphic.resolve('height', el.height, c)) || 0, k };
          const art = prepare(await source(el), el, box);
          const img = new Image();
          img.src = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(art.text)}`;
          await img.decode();
          // the box an element without one gets from the art (bounds, clip and in/out effects read width/height)
          if (el.width == null) el.width = art.w;
          if (el.height == null) el.height = art.h;
          arts.set(el.id, { img, w: art.w, h: art.h });
        } catch (e) {
          console.warn(`Orphic svg: "${el.id}" could not load (${e.message})`, el.src || '(inline)');
        }
      }));
    },

    draw(engine, el, p) {
      if (el.type !== 'svg') return false;
      const art = arts.get(el.id);
      const w = Number(p.width) || (art ? art.w : 100), h = Number(p.height) || (art ? art.h : 100);
      const [x, y] = engine.box(p, w, h);
      if (!art) {
        engine.ctx.fillStyle = 'rgba(255,255,255,.06)';
        engine.ctx.fillRect(x, y, w, h);
        return true;
      }
      engine.ctx.drawImage(art.img, x, y, w, h);
      return true;
    },
  };

  Orphic.Svg = Orphic.use(Svg);
})(typeof window !== 'undefined' ? window : globalThis);
