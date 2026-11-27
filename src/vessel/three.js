/*
 * O R P H I C — 3D layer (src/vessel/three.js, bundled after svg.js)
 *
 * The "three" element: a Three.js scene drawn into the frame, frame-exact. Three.js is not bundled: it is
 * imported from the jsDelivr CDN, version locked (three@0.160.0, ES module), the first time a composition uses it.
 *
 *   { "type": "three", "x": "50%", "y": "50%", "width": 1920, "height": 1080,
 *     "setup": "const knot = new THREE.Mesh(new THREE.TorusKnotGeometry(1, .32, 220, 32),
 *                 new THREE.MeshStandardMaterial({ color: '#5DA6E0', metalness: .6, roughness: .25 }));
 *               scene.add(knot);
 *               return t => { knot.rotation.y = t * .8; knot.rotation.x = t * .3; };" }
 *
 * setup     JS run once with THREE, scene, camera (perspective, at z = 6), renderer, width, height, theme (colors);
 *           it returns update(t) — t = seconds since the element start. update must depend on t only
 *           (no clocks, no random without a seed): the export renders frame N again and must get the same picture.
 * fov       camera field of view (default 45) · lights: false — no default lights (an ambient + a key light are added)
 * background a color for the 3D canvas (default transparent: the scene background shows through)
 * The box moves like any element (in, out, loop, animation, gsap, clip). The code runs with the Studio's privileges.
 */
(function (global) {
  'use strict';

  const Orphic = global.Orphic;
  if (!Orphic || typeof document === 'undefined') return;

  const views = new Map(); // element id → { renderer, scene, camera, update, w, h }
  let three = null;

  const Three = {
    src: 'https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js',

    /** THREE, imported once. */
    library() {
      three = three || import(/* webpackIgnore: true */ Three.src).catch((e) => {
        three = null;
        throw new Error(`Three.js could not be loaded from ${Three.src} — is the internet on? (${e.message})`);
      });
      return three;
    },

    async load(engine, c) {
      views.forEach((v) => { v.renderer.dispose(); v.renderer.forceContextLoss(); });
      views.clear();
      const els = c.scenes.flatMap((s) => s.elements.filter((e) => e.type === 'three'));
      if (!els.length) return;
      const THREE = await Three.library();
      for (const el of els) {
        try {
          const w = Math.max(2, Math.round(Number(Orphic.resolve('width', el.width, c)) || c.width));
          const h = Math.max(2, Math.round(Number(Orphic.resolve('height', el.height, c)) || c.height));
          if (el.width == null) el.width = w;
          if (el.height == null) el.height = h;
          const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
          renderer.setPixelRatio(1);
          renderer.setSize(w, h, false);
          renderer.outputColorSpace = THREE.SRGBColorSpace;
          if (el.background) renderer.setClearColor(new THREE.Color(String(el.background)), 1);
          else renderer.setClearColor(0x000000, 0);
          const scene = new THREE.Scene();
          const camera = new THREE.PerspectiveCamera(Number(el.fov ?? 45), w / h, 0.1, 1000);
          camera.position.set(0, 0, 6);
          if (el.lights !== false) {
            scene.add(new THREE.AmbientLight(0xffffff, 0.6));
            const key = new THREE.DirectionalLight(0xffffff, 1.6);
            key.position.set(3, 4, 5);
            scene.add(key);
          }
          // eslint-disable-next-line no-new-func
          const setup = new Function('THREE', 'scene', 'camera', 'renderer', 'width', 'height', 'theme', String(el.setup || ''));
          const update = setup(THREE, scene, camera, renderer, w, h, { ...engine.theme.colors });
          views.set(el.id, { renderer, scene, camera, update: typeof update === 'function' ? update : null, w, h });
        } catch (e) {
          console.warn(`Orphic three: "${el.id}" could not be set up`, e);
        }
      }
    },

    draw(engine, el, p, t) {
      if (el.type !== 'three') return false;
      const v = views.get(el.id);
      const w = Number(p.width) || (v ? v.w : 0), h = Number(p.height) || (v ? v.h : 0);
      if (!v || !w || !h) return true;
      try {
        if (v.update) v.update(Math.max(0, t - (el.start || 0)));
        v.renderer.render(v.scene, v.camera);
      } catch (e) {
        console.warn(`Orphic three: update of "${el.id}" failed`, e);
        v.update = null; // do not throw on every frame
      }
      const [x, y] = engine.box(p, w, h);
      engine.ctx.drawImage(v.renderer.domElement, x, y, w, h);
      return true;
    },
  };

  Orphic.Three = Orphic.use(Three);
})(typeof window !== 'undefined' ? window : globalThis);
