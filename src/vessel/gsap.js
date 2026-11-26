/*
 * O R P H I C — GSAP layer (src/vessel/gsap.js, bundled right after orphic.js)
 *
 * Lets a composition drive element properties with GSAP timelines — sequences, labels, eases such as
 * "power3.out", "back.out(1.7)", "elastic.out(1, 0.4)", "steps(6)", stagger across elements — while
 * frame N stays the same picture: every timeline is built PAUSED and seeked to the frame time
 * (tl.seek(t, true)); nothing runs on GSAP's clock, no callbacks.
 *
 * GSAP itself is not bundled: it is loaded from the jsDelivr CDN (gsap@3.12.5, GreenSock standard license)
 * the first time a composition uses `gsap` (Motion.src; needs internet).
 *
 *   element.gsap   steps on that element; time 0 = element.start
 *   scene.gsap     steps with a `target` (element id or [ids]); time 0 = scene start — choreography:
 *                  open a box, nudge it, close it again, then the next one…
 *
 * A step: { to | from | fromTo: [from, to] | set: {props}, duration, ease, at, repeat, yoyo, repeatDelay, stagger, target }
 *   - props: any element property — numbers (x, y, width, height, opacity, rotation, scale, scaleX, scaleY, radius,
 *     blur, progress, fontSize, letterSpacing, …), "60%" (resolved like the element), "+=100" (relative),
 *     colors for fill / stroke / color ("$accent" tokens included)
 *   - at: seconds, or a GSAP position: "<" (with the previous), "+=0.3" (after a gap), "label", "label+=0.2";
 *     without `at` a step follows the previous one
 *   - { label: "open", at: 1.2 } names a moment to place later steps at
 *   - ease: any GSAP ease, or an Orphic easing ("easeOutBack", "cubic-bezier(.2,.8,.2,1)")
 * The values GSAP writes win over `animation` for the same property; start values are the element's own.
 */
(function (global) {
  'use strict';

  const Orphic = global.Orphic;
  if (!Orphic) return;

  const VERBS = ['to', 'from', 'fromTo', 'set'];
  const TIMING = ['duration', 'repeat', 'yoyo', 'repeatDelay', 'stagger'];
  /** Start values when the element does not say (a missing color starts transparent). */
  const DEFAULTS = { opacity: 1, scale: 1, scaleX: 1, scaleY: 1, rotation: 0, blur: 0, progress: 1, letterSpacing: 0 };

  const list = (v) => (Array.isArray(v) ? v : v && typeof v === 'object' ? [v] : []);

  /* ─────────────────────────── the library ─────────────────────────── */

  let loading = null;

  /** GSAP, loaded once from dist/assets (or already on the page). */
  function library() {
    if (global.gsap) return Promise.resolve(global.gsap);
    if (typeof document === 'undefined') return Promise.reject(new Error('GSAP needs a browser'));
    loading = loading || new Promise((done, fail) => {
      const tag = document.createElement('script');
      tag.src = Motion.src;
      tag.async = true;
      tag.onload = () => (global.gsap ? done(global.gsap) : fail(new Error('GSAP did not start')));
      tag.onerror = () => {
        loading = null;
        fail(new Error(`GSAP could not be loaded from ${Motion.src} — is the internet on?`));
      };
      document.head.appendChild(tag);
    });
    return loading;
  }

  /* ─────────────────────────── values ─────────────────────────── */

  /** A value GSAP can tween on a plain object: "60%" → px, colors → rgba(), the rest as written. */
  function value(prop, v, frame) {
    if (Orphic.COLOR_PROPS.has(prop) && typeof v === 'string') {
      const c = Orphic.parseColor(v);
      return c ? Orphic.rgba(c) : v;
    }
    if (typeof v === 'string' && v.trim().endsWith('%')) return Orphic.resolve(prop, v, frame);
    return v;
  }

  /** The props of a step, converted. */
  function props(vars, frame) {
    const out = {};
    for (const [k, v] of Object.entries(vars || {})) out[k] = value(k, v, frame);
    return out;
  }

  /** GSAP eases by name; Orphic easings (easeOutCubic, cubic-bezier(…)) as functions. */
  function ease(name) {
    if (typeof name !== 'string') return undefined;
    if (Orphic.Easing[name] || /^cubic-bezier\(/.test(name)) return Orphic.easingOf(name);
    return name;
  }

  /** The tween vars of a step: timing + ease; lazy off so a seek writes its values at once. */
  function timing(step) {
    const vars = { lazy: false };
    for (const k of TIMING) if (step[k] !== undefined) vars[k] = step[k];
    if (step.ease !== undefined) vars.ease = ease(step.ease);
    return vars;
  }

  /** `at` → a GSAP position (seconds, "<", "+=0.3", "label"); undefined = after the previous step. */
  const position = (step) => (typeof step.at === 'number' || typeof step.at === 'string' ? step.at : undefined);

  /* ─────────────────────────── building ─────────────────────────── */

  /** The motion of an element: one plain object GSAP writes to, and the keys it drives. */
  function motionOf(el) {
    if (!el._motion) el._motion = { proxy: {}, keys: new Set(), own: null };
    return el._motion;
  }

  /** Make sure the proxy has a start value for `prop` (the element's own value, resolved). */
  function seed(el, prop, sample, frame) {
    const m = motionOf(el);
    if (m.keys.has(prop)) return;
    m.keys.add(prop);
    let start = el[prop] !== undefined && typeof el[prop] !== 'object' ? value(prop, el[prop], frame) : DEFAULTS[prop];
    if (start === undefined) start = Orphic.COLOR_PROPS.has(prop) || typeof sample === 'string' ? 'rgba(0,0,0,0)' : 0;
    m.proxy[prop] = start;
  }

  /**
   * One paused timeline from a list of steps. `targetsOf(step)` gives the elements a step moves.
   * Steps that name an unknown element are skipped with a warning (the rest still plays).
   */
  function build(gsap, steps, targetsOf, frame, where) {
    const tl = gsap.timeline({ paused: true, defaults: { lazy: false } });
    for (const step of list(steps)) {
      if (!step || typeof step !== 'object') continue;
      const verb = step.fromTo ? 'fromTo' : step.set ? 'set' : step.to && step.from ? 'fromTo' : step.from ? 'from' : step.to ? 'to' : null;
      if (step.label && !verb) {
        tl.addLabel(String(step.label), position(step));
        continue;
      }
      if (!verb) continue;
      const els = targetsOf(step);
      if (!els.length) continue;
      const [a, b] = verb === 'fromTo' ? (Array.isArray(step.fromTo) ? step.fromTo : [step.from, step.to]) : [step[verb], null];
      for (const el of els) {
        for (const [k, v] of Object.entries({ ...(a || {}), ...(b || {}) })) seed(el, k, v, frame);
      }
      const proxies = els.map((el) => el._motion.proxy);
      const at = position(step);
      if (step.label) tl.addLabel(String(step.label), at);
      try {
        if (verb === 'set') tl.set(proxies, props(a, frame), at);
        else if (verb === 'fromTo') tl.fromTo(proxies, props(a, frame), { ...props(b, frame), ...timing(step) }, at);
        else tl[verb](proxies, { ...props(a, frame), ...timing(step) }, at);
      } catch (e) {
        console.warn(`Orphic gsap: a step in ${where} was skipped —`, e.message, step);
      }
    }
    return tl;
  }

  /* ─────────────────────────── the plugin ─────────────────────────── */

  const Motion = {
    src: 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
    library,

    /** Does a composition use GSAP? */
    uses(c) {
      return (c.scenes || []).some((s) => list(s.gsap).length || (s.elements || []).some((e) => list(e.gsap).length));
    },

    async load(engine, c) {
      (engine.motions || []).forEach((tl) => tl.kill());
      engine.motions = [];
      if (!Motion.uses(c)) return;
      const gsap = await library();
      const frame = c;
      for (const scene of c.scenes) {
        const byId = new Map(scene.elements.map((el) => [String(el.id), el]));
        for (const el of scene.elements) {
          if (!list(el.gsap).length) continue;
          const tl = build(gsap, el.gsap, () => [el], frame, `element "${el.id}"`);
          motionOf(el).own = tl;
          engine.motions.push(tl);
        }
        if (list(scene.gsap).length) {
          scene._motion = build(gsap, scene.gsap, (step) => {
            const ids = [].concat(step.target ?? []).map(String);
            const found = ids.map((id) => byId.get(id)).filter(Boolean);
            if (found.length < ids.length) {
              console.warn(`Orphic gsap: scene "${scene.id}" targets unknown element(s): ${ids.filter((id) => !byId.has(id)).join(', ')}`);
            }
            return found;
          }, frame, `scene "${scene.id}"`);
          engine.motions.push(scene._motion);
        }
      }
    },

    /** The scene timeline at `local` (before its elements are drawn). */
    scene(engine, scene, local) {
      if (scene._motion) scene._motion.seek(Math.max(0, local), true);
    },

    /** The element's own timeline at its time, then every driven value onto the props. */
    element(engine, el, p, local) {
      const m = el._motion;
      if (!m) return;
      if (m.own) m.own.seek(Math.max(0, local - (el.start || 0)), true);
      for (const k of m.keys) if (m.proxy[k] !== undefined) p[k] = m.proxy[k];
    },
  };

  Orphic.Motion = Orphic.use(Motion);
})(typeof window !== 'undefined' ? window : globalThis);
