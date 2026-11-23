/*
 * C I N E V A — engine
 * Programmatic video framework: composition → scenes → elements → animation → frame.
 *
 * Deterministic by design: frame N of a composition is always the same picture,
 * whatever the speed of the machine. The Player plays it in real time, the
 * Exporter steps through it frame by frame. Schema: cineva/composition@1
 * (mirrors core/Composition.php).
 */
(function (global) {
  'use strict';

  const SCHEMA = 'cineva/composition@1';

  /* ───────────────────────────── E A S I N G ───────────────────────────── */

  const c1 = 1.70158, c2 = c1 * 1.525, c3 = c1 + 1, c4 = (2 * Math.PI) / 3;
  const bounceOut = (x) => {
    const n1 = 7.5625, d1 = 2.75;
    if (x < 1 / d1) return n1 * x * x;
    if (x < 2 / d1) return n1 * (x -= 1.5 / d1) * x + 0.75;
    if (x < 2.5 / d1) return n1 * (x -= 2.25 / d1) * x + 0.9375;
    return n1 * (x -= 2.625 / d1) * x + 0.984375;
  };

  const Easing = {
    linear: (x) => x,
    easeInQuad: (x) => x * x,
    easeOutQuad: (x) => 1 - (1 - x) * (1 - x),
    easeInOutQuad: (x) => (x < 0.5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2),
    easeInCubic: (x) => x * x * x,
    easeOutCubic: (x) => 1 - Math.pow(1 - x, 3),
    easeInOutCubic: (x) => (x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2),
    easeInQuart: (x) => x * x * x * x,
    easeOutQuart: (x) => 1 - Math.pow(1 - x, 4),
    easeInOutQuart: (x) => (x < 0.5 ? 8 * x * x * x * x : 1 - Math.pow(-2 * x + 2, 4) / 2),
    easeInExpo: (x) => (x === 0 ? 0 : Math.pow(2, 10 * x - 10)),
    easeOutExpo: (x) => (x === 1 ? 1 : 1 - Math.pow(2, -10 * x)),
    easeInOutExpo: (x) => x === 0 ? 0 : x === 1 ? 1 : x < 0.5 ? Math.pow(2, 20 * x - 10) / 2 : (2 - Math.pow(2, -20 * x + 10)) / 2,
    easeInBack: (x) => c3 * x * x * x - c1 * x * x,
    easeOutBack: (x) => 1 + c3 * Math.pow(x - 1, 3) + c1 * Math.pow(x - 1, 2),
    easeInOutBack: (x) => x < 0.5
      ? (Math.pow(2 * x, 2) * ((c2 + 1) * 2 * x - c2)) / 2
      : (Math.pow(2 * x - 2, 2) * ((c2 + 1) * (x * 2 - 2) + c2) + 2) / 2,
    easeOutElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : Math.pow(2, -10 * x) * Math.sin((x * 10 - 0.75) * c4) + 1,
    easeOutBounce: bounceOut,
  };

  /** Damped spring from 0 to 1, evaluated at `t` seconds (closed form, so it is deterministic). */
  function spring(t, options = {}) {
    if (t <= 0) return 0;
    const k = options.stiffness ?? 100, c = options.damping ?? 12, m = options.mass ?? 1;
    const w0 = Math.sqrt(k / m);
    const zeta = c / (2 * Math.sqrt(k * m));
    if (zeta < 1) {
      const wd = w0 * Math.sqrt(1 - zeta * zeta);
      return 1 - Math.exp(-zeta * w0 * t) * (Math.cos(wd * t) + ((zeta * w0) / wd) * Math.sin(wd * t));
    }
    return 1 - (1 + w0 * t) * Math.exp(-w0 * t);
  }

  /* ───────────────────────────── V A L U E S ───────────────────────────── */

  const AXIS_X = new Set(['x', 'x2', 'width', 'maxWidth']);
  const AXIS_Y = new Set(['y', 'y2', 'height']);
  const COLOR_PROPS = new Set(['fill', 'stroke', 'color']);

  function parseColor(value) {
    if (typeof value !== 'string') return null;
    const v = value.trim();
    let m = v.match(/^#([0-9a-f]{3,8})$/i);
    if (m) {
      let h = m[1];
      if (h.length === 3 || h.length === 4) h = h.split('').map((ch) => ch + ch).join('');
      const n = parseInt(h.slice(0, 6), 16);
      const a = h.length === 8 ? parseInt(h.slice(6, 8), 16) / 255 : 1;
      return [(n >> 16) & 255, (n >> 8) & 255, n & 255, a];
    }
    m = v.match(/^rgba?\(([^)]+)\)$/i);
    if (m) {
      const p = m[1].split(/[\s,/]+/).filter(Boolean).map(parseFloat);
      return [p[0], p[1], p[2], p[3] ?? 1];
    }
    return null;
  }

  const rgba = (c) => `rgba(${Math.round(c[0])},${Math.round(c[1])},${Math.round(c[2])},${+c[3].toFixed(4)})`;

  /** Turn "50%" into pixels along the axis of the property; numbers pass through. */
  function resolve(prop, value, frame) {
    if (typeof value === 'string' && value.trim().endsWith('%')) {
      const pct = parseFloat(value) / 100;
      if (AXIS_X.has(prop)) return pct * frame.width;
      if (AXIS_Y.has(prop)) return pct * frame.height;
      return pct * Math.min(frame.width, frame.height);
    }
    return value;
  }

  function lerp(prop, a, b, t, frame) {
    if (COLOR_PROPS.has(prop)) {
      const ca = parseColor(a), cb = parseColor(b);
      if (ca && cb) return rgba(ca.map((v, i) => v + (cb[i] - v) * t));
      return t < 1 ? a : b;
    }
    const na = Number(resolve(prop, a, frame)), nb = Number(resolve(prop, b, frame));
    if (Number.isNaN(na) || Number.isNaN(nb)) return t < 1 ? a : b;
    return na + (nb - na) * t;
  }

  /** Evenly spaced keyframes: [a, b, c] at progress 0, .5, 1. */
  function keyframes(prop, values, t, frame) {
    if (values.length === 1) return resolve(prop, values[0], frame);
    const span = values.length - 1;
    const pos = Math.min(Math.max(t, 0), 1) * span;
    const i = Math.min(Math.floor(pos), span - 1);
    return lerp(prop, values[i], values[i + 1], pos - i, frame);
  }

  /* ─────────────────────────── N O R M A L I Z E ─────────────────────────── */

  const clone = (v) => JSON.parse(JSON.stringify(v));

  /** Fill defaults exactly like core/Composition.php::normalize(). */
  function normalize(input) {
    const c = clone(input || {});
    c.schema = SCHEMA;
    c.id = slug(c.id || c.title || 'untitled');
    c.title = String(c.title ?? c.id);
    c.width = parseInt(c.width ?? 1920, 10);
    c.height = parseInt(c.height ?? 1080, 10);
    c.fps = parseInt(c.fps ?? 30, 10);
    c.background = c.background ?? '#000000';
    c.fonts = c.fonts || [];
    c.narrator = { ...NARRATOR, ...(c.narrator || {}) };
    c.audio = (c.audio || []).map((t) => (typeof t === 'string' ? { src: t } : t))
      .map((t) => ({ ...t, start: +(t.start ?? 0), volume: +(t.volume ?? 1) }));
    c.scenes = (c.scenes || []).map((scene, i) => {
      const s = { ...scene };
      s.id = String(s.id ?? `scene-${i + 1}`);
      s.duration = +(s.duration ?? 3);
      if (typeof s.transition === 'string') s.transition = { type: s.transition };
      if (s.transition) s.transition = { type: s.transition.type ?? 'fade', duration: +(s.transition.duration ?? 0.5) };
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
      s.elements = (s.elements || []).map((el, j) => {
        const e = { ...el };
        e.id = String(e.id ?? `${s.id}-${e.type ?? 'el'}-${j + 1}`);
        e.start = +(e.start ?? 0);
        if (e.animation && !Array.isArray(e.animation)) e.animation = [e.animation];
        e.animation = e.animation || [];
        return e;
      });
      return s;
    });
    c.duration = +c.scenes.reduce((sum, s) => sum + s.duration, 0).toFixed(4);
    return c;
  }

  function slug(value) {
    const s = String(value).toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    return s ? s.slice(0, 64) : 'untitled';
  }

  /* ─────────────────────────── N A R R A T O R ─────────────────────────── */

  /**
   * Narrator defaults (mirror Composition::NARRATOR). Engines:
   *   edge     Microsoft neural voices, made by the server with edge-tts → MP3
   *   browser  the browser text-to-speech, recorded from the shared tab (Record)
   */
  const NARRATOR = { engine: 'edge', lang: 'id-ID', voice: '', rate: 1, pitch: 1, volume: 1, delay: 0.3 };

  /** Neural voices per language (mirror of EdgeTts::VOICES); the first one is the default. */
  const EDGE_VOICES = {
    'id-ID': ['id-ID-GadisNeural', 'id-ID-ArdiNeural'],
    'jv-ID': ['jv-ID-SitiNeural', 'jv-ID-DimasNeural'],
    'su-ID': ['su-ID-TutiNeural', 'su-ID-JajangNeural'],
    'ms-MY': ['ms-MY-YasminNeural', 'ms-MY-OsmanNeural'],
    'en-US': ['en-US-AriaNeural', 'en-US-GuyNeural', 'en-US-JennyNeural', 'en-US-EmmaMultilingualNeural', 'en-US-AndrewMultilingualNeural'],
    'en-GB': ['en-GB-SoniaNeural', 'en-GB-RyanNeural'],
  };

  /** The settings a narration is spoken with: its own, else the composition narrator's. */
  function voiceOf(n, narrator = NARRATOR) {
    const v = { text: String(n.text ?? '') };
    for (const key of Object.keys(NARRATOR)) {
      const value = n[key] ?? narrator[key] ?? NARRATOR[key];
      v[key] = typeof NARRATOR[key] === 'number' ? Number(value) : String(value);
    }
    return v;
  }

  const num4 = (v) => Number(v).toFixed(4).replace(/0+$/, '').replace(/\.$/, '');

  /** Same recipe as Composition::narrationHash(): sha256 of engine|text|voice|lang|rate|pitch, 16 hex. */
  async function narrationHash(v) {
    const data = new TextEncoder().encode([v.engine, v.text, v.voice, v.lang, num4(v.rate), num4(v.pitch)].join('|'));
    const digest = await crypto.subtle.digest('SHA-256', data);
    return [...new Uint8Array(digest)].map((b) => b.toString(16).padStart(2, '0')).join('').slice(0, 16);
  }

  /** Recorded narrations as audio tracks (mirror Composition::narrationTracks). */
  function narrationTracks(c) {
    const tracks = [];
    let at = 0;
    for (const scene of c.scenes) {
      const n = scene.narration;
      if (n && n.src) {
        const v = voiceOf(n, c.narrator);
        const start = at + v.delay - (n.lead ?? 0);
        tracks.push({ src: n.src, start: Math.max(0, start), trim: Math.max(0, -start), volume: v.volume });
      }
      at += scene.duration;
    }
    return tracks;
  }

  /**
   * Narrator — two engines:
   *   edge     the server makes the MP3 with edge-tts (POST /api/narration/generate)
   *   browser  Record: the native text-to-speech speaks, the shared tab audio is recorded
   *            with MediaRecorder, and the file is uploaded (POST /api/narration)
   */
  const Narrator = {
    stream: null,
    warnings: [],

    /** The neural voice name for the edge engine (mirror of EdgeTts::voiceFor). */
    edgeVoice(v) {
      if (/^[a-z]{2,3}-[A-Z]{2}-\w+Neural$/.test(v.voice)) return v.voice;
      const list = EDGE_VOICES[v.lang] || EDGE_VOICES['id-ID'];
      return (v.voice && list.find((x) => x.toLowerCase().includes(v.voice.toLowerCase()))) || list[0];
    },

    /** Hear a neural voice without keeping it: the server answers an MP3 Blob. */
    async preview(v, base = '') {
      const res = await fetch(`${base}api/narration/preview`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(v),
      });
      const type = res.headers.get('Content-Type') || '';
      if (!res.ok || !type.startsWith('audio/')) {
        const json = await res.json().catch(() => ({}));
        throw new Error((json.error && json.error.message) || `Voice preview failed (HTTP ${res.status})`);
      }
      return res.blob();
    },

    /** Voices of this browser (they load asynchronously; wait once). */
    voices() {
      if (!global.speechSynthesis) return Promise.resolve([]);
      const list = speechSynthesis.getVoices();
      if (list.length) return Promise.resolve(list);
      this.loading = this.loading || new Promise((done) => {
        const timer = setTimeout(done, 1500);
        speechSynthesis.addEventListener('voiceschanged', () => { clearTimeout(timer); done(); }, { once: true });
      });
      return this.loading.then(() => speechSynthesis.getVoices());
    },

    /** The voice for settings: a name match within the language, else the first voice of the language. */
    pick(voices, v) {
      const lang = (v.lang || '').toLowerCase();
      const base = lang.split('-')[0];
      const name = (v.voice || '').toLowerCase();
      const same = (x) => x.lang.toLowerCase().replace('_', '-');
      const inLang = voices.filter((x) => same(x).startsWith(base));
      return (name && (inLang.find((x) => x.name.toLowerCase().includes(name)) || voices.find((x) => x.name.toLowerCase().includes(name))))
        || inLang.find((x) => same(x) === lang) || inLang[0] || null;
    },

    /** Speak settings with the native text-to-speech; resolves when the voice ends. */
    async speak(v) {
      if (!global.speechSynthesis) throw new Error('This browser has no text-to-speech');
      if (v.engine === 'edge') {
        // live preview of a neural voice: the browser voice with the same name (e.g. "Microsoft Gadis Online"), else the language default
        v = { ...v, voice: this.edgeVoice(v).replace(/^[a-z]{2,3}-[A-Z]{2}-/, '').replace(/(Multilingual)?Neural$/, '') };
      }
      const voice = this.pick(await this.voices(), v);
      speechSynthesis.cancel();
      return new Promise((done, fail) => {
        const u = new SpeechSynthesisUtterance(v.text);
        if (voice) u.voice = voice;
        u.lang = voice ? voice.lang : v.lang;
        u.rate = v.rate;
        u.pitch = v.pitch;
        u.volume = 1; // the level is applied when mixing
        u.onend = () => done(voice);
        u.onerror = (e) => (e.error === 'interrupted' || e.error === 'canceled' ? done(voice) : fail(new Error(`Speech failed: ${e.error}`)));
        speechSynthesis.speak(u);
      });
    },

    stop() { if (global.speechSynthesis) speechSynthesis.cancel(); },

    /** Ask once to share this tab with its audio; the stream is kept for the next recordings. */
    async share() {
      if (this.stream && this.stream.getAudioTracks().some((t) => t.readyState === 'live')) return this.stream;
      if (!navigator.mediaDevices || !navigator.mediaDevices.getDisplayMedia) throw new Error('This browser cannot record its audio — use Chrome or Edge');
      const stream = await navigator.mediaDevices.getDisplayMedia({
        video: true, // required by browsers; only the audio is used
        audio: { echoCancellation: false, noiseSuppression: false, autoGainControl: false, suppressLocalAudioPlayback: false },
        preferCurrentTab: true,
        selfBrowserSurface: 'include',
        systemAudio: 'include',
      });
      if (!stream.getAudioTracks().length) {
        stream.getTracks().forEach((t) => t.stop());
        throw new Error('No audio was shared — choose this tab and tick "Share tab audio".');
      }
      stream.getVideoTracks().forEach((t) => { t.enabled = false; });
      stream.getAudioTracks()[0].addEventListener('ended', () => { this.stream = null; });
      this.stream = stream;
      return stream;
    },

    /** Stop sharing. */
    release() {
      if (this.stream) this.stream.getTracks().forEach((t) => t.stop());
      this.stream = null;
    },

    /** Record one narration: speak while recording the shared audio. Returns { blob, length, lead }. */
    async record(v) {
      const stream = await this.share();
      const LEAD = 0.2;
      const mime = ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus'].find((m) => MediaRecorder.isTypeSupported(m)) || '';
      const recorder = new MediaRecorder(new MediaStream(stream.getAudioTracks()), mime ? { mimeType: mime } : undefined);
      const chunks = [];
      recorder.ondataavailable = (e) => e.data.size && chunks.push(e.data);
      const stopped = new Promise((done) => { recorder.onstop = done; });
      recorder.start();
      await sleep(LEAD * 1000);
      const t0 = performance.now();
      await this.speak(v);
      const length = (performance.now() - t0) / 1000;
      await sleep(300);
      recorder.stop();
      await stopped;
      const blob = new Blob(chunks, { type: recorder.mimeType || 'audio/webm' });
      if ((await peakOf(blob)) < 0.01) {
        throw new Error('The recording is silent: this voice does not play inside the tab. '
          + 'Use the engine "Neural voice", or pick a voice that plays in the tab (Chrome: "Google Bahasa Indonesia").');
      }
      return { blob, length, lead: LEAD };
    },

    /** Scenes whose voice file is missing or out of date. */
    async pending(c) {
      const list = [];
      for (const [index, scene] of c.scenes.entries()) {
        if (!scene.narration || !String(scene.narration.text || '').trim()) continue;
        const v = voiceOf(scene.narration, c.narrator);
        const hash = await narrationHash(v);
        if (!scene.narration.src || scene.narration.hash !== hash) list.push({ index, scene, v, hash });
      }
      return list;
    },

    /**
     * Record and upload scenes: `only` = scene indexes, else every scene that needs a voice.
     * Each file is saved by POST /api/narration and written into the scene (src, hash, length, lead).
     */
    async generate(c, { base = '', only = null, onProgress = () => {}, signal } = {}) {
      const todo = [];
      for (const [index, scene] of c.scenes.entries()) {
        if (!scene.narration || !String(scene.narration.text || '').trim()) continue;
        if (only && !only.includes(index)) continue;
        const v = voiceOf(scene.narration, c.narrator);
        const hash = await narrationHash(v);
        if (only || !scene.narration.src || scene.narration.hash !== hash) todo.push({ index, scene, v, hash });
      }
      if (!todo.length) return { generated: 0, results: [] };

      const results = [];
      this.warnings = [];
      // neural voices: the server makes them in one call (the composition must be saved)
      const neural = todo.filter((t) => t.v.engine === 'edge');
      if (neural.length) {
        onProgress({ phase: 'voice', done: 0, total: todo.length, scene: neural.map((t) => t.scene.id).join(', '), index: neural[0].index });
        const out = await api(base, 'narration/generate', { id: c.id, only: neural.map((t) => t.index), all: true });
        for (const g of out.generated) {
          const fresh = out.composition.scenes[g.index].narration;
          Object.assign(c.scenes[g.index].narration, { src: fresh.src, hash: fresh.hash, length: fresh.length, lead: fresh.lead });
          results.push({ scene: g.scene, index: g.index, length: g.length, src: g.src });
        }
        this.warnings = out.warnings || [];
        onProgress({ phase: 'saved', done: neural.length, total: todo.length });
      }

      const recorded = todo.filter((t) => t.v.engine !== 'edge');
      if (!recorded.length) return { generated: results.length, results };
      await this.share();
      try {
        for (const [i, item] of recorded.entries()) {
          if (signal && signal.aborted) throw new DOMException('Cancelled', 'AbortError');
          onProgress({ phase: 'voice', done: neural.length + i, total: todo.length, scene: item.scene.id, index: item.index });
          const out = await this.record(item.v);
          const saved = await api(base, 'narration', {
            composition: c.id, scene: item.scene.id, hash: item.hash, audio: await blobToDataURL(out.blob),
          });
          Object.assign(item.scene.narration, { src: saved.src, hash: item.hash, length: +out.length.toFixed(2), lead: out.lead });
          results.push({ scene: item.scene.id, index: item.index, length: out.length, src: saved.src });
          onProgress({ phase: 'saved', done: neural.length + i + 1, total: todo.length, scene: item.scene.id, index: item.index });
        }
      } finally {
        this.stop();
      }
      onProgress({ phase: 'done', done: todo.length, total: todo.length });
      return { generated: results.length, results };
    },
  };

  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  async function peakOf(blob) {
    try {
      const ctx = new (global.AudioContext || global.webkitAudioContext)();
      const buffer = await ctx.decodeAudioData(await blob.arrayBuffer());
      let peak = 0;
      for (let ch = 0; ch < buffer.numberOfChannels; ch++) {
        const data = buffer.getChannelData(ch);
        for (let i = 0; i < data.length; i += 16) peak = Math.max(peak, Math.abs(data[i]));
      }
      ctx.close();
      return peak;
    } catch {
      return 1; // cannot decode here: do not block, FFmpeg will still read it
    }
  }

  /* ───────────────────────────── E N G I N E ───────────────────────────── */

  const ANIMATION_KEYS = new Set(['duration', 'delay', 'easing', 'spring', 'loop', 'yoyo']);

  class Engine {
    constructor(canvas) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d', { alpha: false });
      this.composition = null;
      this.images = new Map();
      this.timeline = [];
    }

    /** Load a composition: normalize it, build the timeline, wait for images and fonts. */
    async load(input) {
      const c = normalize(input);
      this.composition = c;
      this.canvas.width = c.width;
      this.canvas.height = c.height;

      let at = 0;
      this.timeline = c.scenes.map((scene, index) => {
        const entry = { scene, index, start: at, end: at + scene.duration };
        at += scene.duration;
        return entry;
      });

      await Promise.all([this.loadFonts(c.fonts), this.loadImages(c)]);
      this.renderFrame(0);
      return c;
    }

    get fps() { return this.composition ? this.composition.fps : 30; }
    get duration() { return this.composition ? this.composition.duration : 0; }
    get totalFrames() { return Math.ceil(this.duration * this.fps); }

    async loadFonts(fonts) {
      if (!global.FontFace || !document.fonts) return;
      await Promise.all((fonts || []).map(async (font) => {
        try {
          const face = new FontFace(font.family, `url(${font.src})`, font.descriptors || {});
          document.fonts.add(await face.load());
        } catch (e) {
          console.warn(`Cineva: font "${font.family}" could not load`, e);
        }
      }));
      await document.fonts.ready;
    }

    async loadImages(c) {
      const sources = new Set();
      c.scenes.forEach((s) => {
        s.elements.forEach((e) => { if (e.type === 'image' && e.src) sources.add(e.src); });
        if (s.background && s.background.image) sources.add(s.background.image);
      });
      await Promise.all([...sources].map((src) => {
        if (this.images.has(src)) return null;
        return new Promise((done) => {
          const img = new Image();
          img.crossOrigin = 'anonymous';
          img.onload = () => { this.images.set(src, img); done(); };
          img.onerror = () => { console.warn(`Cineva: image "${src}" could not load`); done(); };
          img.src = src;
        });
      }));
    }

    /** Which scene plays at `time` (seconds), and the local time inside it. */
    locate(time) {
      const t = Math.min(Math.max(time, 0), Math.max(this.duration - 1e-6, 0));
      for (const entry of this.timeline) {
        if (t < entry.end) return { entry, local: t - entry.start };
      }
      const last = this.timeline[this.timeline.length - 1];
      return { entry: last, local: last ? last.scene.duration : 0 };
    }

    renderFrame(frame) {
      return this.renderTime(frame / this.fps);
    }

    /** Draw the picture at `time` seconds. */
    renderTime(time) {
      const c = this.composition;
      const ctx = this.ctx;
      if (!c) return;
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.globalAlpha = 1;
      ctx.filter = 'none';
      ctx.fillStyle = c.background;
      ctx.fillRect(0, 0, c.width, c.height);
      if (!this.timeline.length) return;

      const { entry, local } = this.locate(time);
      const tr = entry.scene.transition;
      if (tr && tr.type !== 'none' && tr.duration > 0 && local < tr.duration) {
        const p = Easing.easeInOutCubic(local / tr.duration);
        const prev = this.timeline[entry.index - 1];
        if (prev) this.withTransition(tr.type, p, false, () => this.drawScene(prev.scene, prev.scene.duration - 1e-6));
        this.withTransition(tr.type, p, true, () => this.drawScene(entry.scene, local));
      } else {
        this.drawScene(entry.scene, local);
      }
    }

    /** Apply the transform of a transition for the scene coming in (or going out). */
    withTransition(type, p, incoming, draw) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      ctx.save();
      const q = incoming ? 1 - p : -p; // offset factor
      switch (type) {
        case 'fade': if (incoming) ctx.globalAlpha = p; break;
        case 'slide-left': ctx.translate(q * W, 0); break;
        case 'slide-right': ctx.translate(-q * W, 0); break;
        case 'slide-up': ctx.translate(0, q * H); break;
        case 'slide-down': ctx.translate(0, -q * H); break;
        case 'zoom':
          if (incoming) {
            const s = 1.25 - 0.25 * p;
            ctx.globalAlpha = p;
            ctx.translate(W / 2, H / 2); ctx.scale(s, s); ctx.translate(-W / 2, -H / 2);
          }
          break;
      }
      draw();
      ctx.restore();
    }

    drawScene(scene, local) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      this.paintBackground(scene.background, W, H);
      for (const el of scene.elements) {
        if (local < el.start) continue;
        if (el.duration != null && local >= el.start + el.duration) continue;
        const props = this.evaluate(el, local);
        ctx.save();
        this.drawElement(el, props);
        ctx.restore();
      }
    }

    paintBackground(bg, W, H) {
      if (!bg) return;
      const ctx = this.ctx;
      if (typeof bg === 'string') {
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);
        return;
      }
      if (Array.isArray(bg.gradient) && bg.gradient.length) {
        const a = ((bg.angle ?? 180) - 90) * (Math.PI / 180);
        const r = Math.abs(W * Math.cos(a)) / 2 + Math.abs(H * Math.sin(a)) / 2;
        const g = ctx.createLinearGradient(W / 2 - Math.cos(a) * r, H / 2 - Math.sin(a) * r, W / 2 + Math.cos(a) * r, H / 2 + Math.sin(a) * r);
        bg.gradient.forEach((color, i) => g.addColorStop(i / Math.max(bg.gradient.length - 1, 1), color));
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      } else if (bg.color) {
        ctx.fillStyle = bg.color;
        ctx.fillRect(0, 0, W, H);
      }
      if (bg.image && this.images.has(bg.image)) {
        this.drawImageFit(this.images.get(bg.image), 0, 0, W, H, bg.fit || 'cover');
      }
    }

    /** The properties of an element at `local` seconds of its scene, animations applied. */
    evaluate(el, local) {
      const frame = this.composition;
      const props = {};
      for (const key of Object.keys(el)) props[key] = resolve(key, el[key], frame);
      const driven = new Set();

      for (const anim of el.animation) {
        const duration = anim.duration ?? 1;
        let t = local - el.start - (anim.delay ?? 0);
        const started = t >= 0;
        if (anim.loop && duration > 0 && t > 0) {
          const round = Math.floor(t / duration);
          t = t % duration;
          if (anim.yoyo && round % 2 === 1) t = duration - t;
        }
        const linear = duration > 0 ? Math.min(Math.max(t / duration, 0), 1) : 1;
        const eased = anim.easing === 'spring'
          ? spring(Math.max(t, 0), anim.spring)
          : (Easing[anim.easing] || Easing.easeOutCubic)(linear);

        for (const prop of Object.keys(anim)) {
          if (ANIMATION_KEYS.has(prop) || !Array.isArray(anim[prop])) continue;
          // an animation that has not started yet does not undo one that already played
          if (!started && driven.has(prop)) continue;
          props[prop] = keyframes(prop, anim[prop], eased, frame);
          driven.add(prop);
        }
      }
      return props;
    }

    drawElement(el, p) {
      const ctx = this.ctx;
      ctx.globalAlpha *= Math.min(Math.max(p.opacity ?? 1, 0), 1);
      if (ctx.globalAlpha <= 0) return;
      if (p.blur) ctx.filter = `blur(${p.blur}px)`;
      if (p.shadow) {
        ctx.shadowColor = p.shadow.color ?? 'rgba(0,0,0,.5)';
        ctx.shadowBlur = p.shadow.blur ?? 20;
        ctx.shadowOffsetX = p.shadow.x ?? 0;
        ctx.shadowOffsetY = p.shadow.y ?? 0;
      }

      if (el.type === 'line') return this.drawLine(p);

      ctx.translate(Number(p.x ?? 0), Number(p.y ?? 0));
      if (p.rotation) ctx.rotate((p.rotation * Math.PI) / 180);
      const s = p.scale ?? 1;
      if (s !== 1 || p.scaleX != null || p.scaleY != null) ctx.scale(s * (p.scaleX ?? 1), s * (p.scaleY ?? 1));

      switch (el.type) {
        case 'text': return this.drawText(p);
        case 'rect': return this.drawRect(p);
        case 'circle': return this.drawCircle(p);
        case 'image': return this.drawImage(p);
      }
    }

    /** Elements are centred on (x, y) unless anchor is "top-left". */
    box(p, w, h) {
      return p.anchor === 'top-left' ? [0, 0] : [-w / 2, -h / 2];
    }

    drawText(p) {
      const ctx = this.ctx;
      const size = Number(p.fontSize ?? 64);
      ctx.font = `${p.fontStyle ?? 'normal'} ${p.fontWeight ?? 600} ${size}px ${p.fontFamily ?? 'system-ui, -apple-system, Segoe UI, Roboto, sans-serif'}`;
      ctx.fillStyle = p.color ?? '#ffffff';
      ctx.textAlign = p.align ?? 'center';
      ctx.textBaseline = 'middle';
      if ('letterSpacing' in ctx) ctx.letterSpacing = `${p.letterSpacing ?? 0}px`;

      const lines = this.wrap(String(p.content ?? ''), p.maxWidth ? Number(p.maxWidth) : null);
      const lh = size * (p.lineHeight ?? 1.2);
      const top = p.anchor === 'top-left' ? lh / 2 : -((lines.length - 1) * lh) / 2;
      lines.forEach((line, i) => {
        if (p.stroke) {
          ctx.lineWidth = p.strokeWidth ?? 2;
          ctx.strokeStyle = p.stroke;
          ctx.strokeText(line, 0, top + i * lh);
        }
        ctx.fillText(line, 0, top + i * lh);
      });
    }

    wrap(text, maxWidth) {
      const out = [];
      for (const paragraph of text.split('\n')) {
        if (!maxWidth) { out.push(paragraph); continue; }
        let line = '';
        for (const word of paragraph.split(' ')) {
          const test = line ? `${line} ${word}` : word;
          if (this.ctx.measureText(test).width > maxWidth && line) {
            out.push(line);
            line = word;
          } else {
            line = test;
          }
        }
        out.push(line);
      }
      return out;
    }

    drawRect(p) {
      const ctx = this.ctx;
      const w = Number(p.width ?? 100), h = Number(p.height ?? 100);
      const [x, y] = this.box(p, w, h);
      ctx.beginPath();
      if (p.radius && ctx.roundRect) ctx.roundRect(x, y, w, h, Number(p.radius));
      else ctx.rect(x, y, w, h);
      this.paint(p, '#ffffff');
    }

    drawCircle(p) {
      const ctx = this.ctx;
      const r = Math.max(Number(p.radius ?? 50), 0);
      ctx.beginPath();
      ctx.arc(p.anchor === 'top-left' ? r : 0, p.anchor === 'top-left' ? r : 0, r, 0, Math.PI * 2);
      this.paint(p, '#ffffff');
    }

    drawLine(p) {
      const ctx = this.ctx;
      const x1 = Number(p.x ?? 0), y1 = Number(p.y ?? 0);
      const progress = Math.min(Math.max(p.progress ?? 1, 0), 1);
      const x2 = x1 + (Number(p.x2 ?? x1) - x1) * progress;
      const y2 = y1 + (Number(p.y2 ?? y1) - y1) * progress;
      ctx.beginPath();
      ctx.moveTo(x1, y1);
      ctx.lineTo(x2, y2);
      ctx.lineCap = p.lineCap ?? 'round';
      ctx.lineWidth = Number(p.strokeWidth ?? 4);
      ctx.strokeStyle = p.stroke ?? '#ffffff';
      ctx.stroke();
    }

    drawImage(p) {
      const img = this.images.get(p.src);
      const w = Number(p.width ?? (img ? img.naturalWidth : 100));
      const h = Number(p.height ?? (img ? img.naturalHeight : 100));
      const [x, y] = this.box(p, w, h);
      const ctx = this.ctx;
      if (p.radius && ctx.roundRect) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, Number(p.radius));
        ctx.clip();
      }
      if (!img) {
        ctx.fillStyle = 'rgba(255,255,255,.08)';
        ctx.fillRect(x, y, w, h);
        return;
      }
      this.drawImageFit(img, x, y, w, h, p.fit || 'cover');
    }

    drawImageFit(img, x, y, w, h, fit) {
      const iw = img.naturalWidth, ih = img.naturalHeight;
      if (fit === 'fill' || !iw || !ih) return this.ctx.drawImage(img, x, y, w, h);
      const scale = fit === 'contain' ? Math.min(w / iw, h / ih) : Math.max(w / iw, h / ih);
      const dw = iw * scale, dh = ih * scale;
      this.ctx.save();
      this.ctx.beginPath();
      this.ctx.rect(x, y, w, h);
      this.ctx.clip();
      this.ctx.drawImage(img, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
      this.ctx.restore();
    }

    paint(p, fallback) {
      const ctx = this.ctx;
      if (p.fill !== 'none') {
        ctx.fillStyle = p.fill ?? fallback;
        ctx.fill();
      }
      if (p.stroke) {
        ctx.shadowColor = 'transparent';
        ctx.lineWidth = Number(p.strokeWidth ?? 2);
        ctx.strokeStyle = p.stroke;
        ctx.stroke();
      }
    }
  }

  /* ───────────────────────────── P L A Y E R ───────────────────────────── */

  /** Real-time playback of an Engine, with the audio tracks played alongside. */
  class Player {
    constructor(engine) {
      this.engine = engine;
      this.frame = 0;
      this.playing = false;
      this.loop = true;
      this.listeners = new Set();
      this.audio = [];
      this.raf = null;
    }

    onFrame(fn) { this.listeners.add(fn); return () => this.listeners.delete(fn); }

    emit() { this.listeners.forEach((fn) => fn(this.frame, this)); }

    /** Prepare the audio elements of the loaded composition (preview only; export mixes with FFmpeg). */
    prepareAudio() {
      this.audio.forEach(({ el }) => el.pause());
      const c = this.engine.composition;
      this.spoken = new Set();
      this.audio = (c ? [...c.audio, ...narrationTracks(c)] : []).map((track) => {
        const el = new Audio(track.src);
        el.preload = 'auto';
        el.volume = Math.min(Math.max(track.volume ?? 1, 0), 1);
        return { track, el };
      });
    }

    /** Scenes with narration text but no voice file yet: speak it live with the browser voice (preview only). */
    liveNarration(time, play) {
      if (!play || !global.speechSynthesis || !this.engine.composition) return;
      const { entry, local } = this.engine.locate(time);
      const n = entry && entry.scene.narration;
      if (!n || n.src || !String(n.text || '').trim() || this.spoken.has(entry.index)) return;
      const v = voiceOf(n, this.engine.composition.narrator);
      if (local >= v.delay && local < v.delay + 0.5) {
        this.spoken.add(entry.index);
        Narrator.speak(v).catch(() => {});
      }
    }

    syncAudio(time, play) {
      this.liveNarration(time, play);
      for (const { track, el } of this.audio) {
        const at = time - track.start + (track.trim ?? 0);
        if (play && at >= 0 && (Number.isNaN(el.duration) || at < el.duration)) {
          if (Math.abs(el.currentTime - at) > 0.15) el.currentTime = at;
          if (el.paused) el.play().catch(() => {});
        } else if (!el.paused) {
          el.pause();
        }
      }
      if (!play) Narrator.stop();
    }

    seek(frame) {
      const total = this.engine.totalFrames;
      this.frame = Math.min(Math.max(Math.round(frame), 0), Math.max(total - 1, 0));
      this.engine.renderFrame(this.frame);
      this.spoken = new Set();
      Narrator.stop();
      if (this.playing) {
        this.origin = performance.now() - (this.frame / this.engine.fps) * 1000;
        this.syncAudio(this.frame / this.engine.fps, true);
      }
      this.emit();
    }

    play() {
      if (this.playing || !this.engine.composition) return;
      if (this.frame >= this.engine.totalFrames - 1) this.frame = 0;
      this.playing = true;
      this.origin = performance.now() - (this.frame / this.engine.fps) * 1000;
      const tick = (now) => {
        if (!this.playing) return;
        const time = (now - this.origin) / 1000;
        let frame = Math.floor(time * this.engine.fps);
        if (frame >= this.engine.totalFrames) {
          if (!this.loop) {
            this.frame = this.engine.totalFrames - 1;
            this.engine.renderFrame(this.frame);
            this.pause();
            return;
          }
          this.origin = now;
          frame = 0;
          this.audio.forEach(({ el }) => { el.currentTime = 0; });
          this.spoken = new Set();
          Narrator.stop();
        }
        if (frame !== this.frame) {
          this.frame = frame;
          this.engine.renderFrame(frame);
          this.emit();
        }
        this.syncAudio(frame / this.engine.fps, true);
        this.raf = requestAnimationFrame(tick);
      };
      this.raf = requestAnimationFrame(tick);
      this.emit();
    }

    pause() {
      this.playing = false;
      cancelAnimationFrame(this.raf);
      this.syncAudio(0, false);
      this.emit();
    }

    toggle() { this.playing ? this.pause() : this.play(); }
  }

  /* ─────────────────────────── E X P O R T E R ─────────────────────────── */

  const blobToDataURL = (blob) => new Promise((done, fail) => {
    const reader = new FileReader();
    reader.onload = () => done(reader.result);
    reader.onerror = fail;
    reader.readAsDataURL(blob);
  });

  const canvasBlob = (canvas, type = 'image/png', quality) =>
    new Promise((done) => canvas.toBlob(done, type, quality));

  async function api(base, route, body, method = 'POST') {
    const res = await fetch(`${base}api/${route}`, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: body ? JSON.stringify(body) : undefined,
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || json.error) {
      throw new Error((json.error && (json.error.message || JSON.stringify(json.error))) || `HTTP ${res.status}`);
    }
    return json.data;
  }

  const Exporter = {
    /**
     * Deterministic export: draw every frame, send it to the render API, let FFmpeg encode.
     * onProgress({ phase, frame, total, ratio })
     */
    async server(engine, { format = 'mp4', base = '', onProgress = () => {}, signal, concurrency = 4 } = {}) {
      const total = engine.totalFrames;
      onProgress({ phase: 'start', frame: 0, total, ratio: 0 });
      const job = await api(base, 'render/start', { composition: engine.composition, format });

      const inflight = new Set();
      let sent = 0;
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) throw new DOMException('Export cancelled', 'AbortError');
        engine.renderFrame(frame);
        const blob = await canvasBlob(engine.canvas, 'image/png'); // the bitmap is copied now
        const upload = blobToDataURL(blob)
          .then((image) => api(base, 'render/frame', { job: job.job, index: frame, image }))
          .then(() => {
            sent++;
            onProgress({ phase: 'frames', frame: sent, total, ratio: (sent / total) * 0.9 });
          });
        inflight.add(upload);
        upload.finally(() => inflight.delete(upload));
        if (inflight.size >= concurrency) await Promise.race(inflight);
      }
      await Promise.all(inflight);

      onProgress({ phase: 'encode', frame: total, total, ratio: 0.92 });
      const done = await api(base, 'render/finish', { job: job.job, format });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { ...done, url: `${base}${done.url}` };
    },

    /**
     * Browser-only export (no server): records the canvas in real time with MediaRecorder.
     * WebM, video only. Faithful timing needs the tab to stay in the foreground.
     */
    async browser(engine, { onProgress = () => {}, signal, bitrate = 12_000_000 } = {}) {
      if (!global.MediaRecorder || !engine.canvas.captureStream) throw new Error('MediaRecorder is not supported in this browser');
      const fps = engine.fps, total = engine.totalFrames;
      const stream = engine.canvas.captureStream(0);
      const track = stream.getVideoTracks()[0];
      const mime = ['video/webm;codecs=vp9', 'video/webm;codecs=vp8', 'video/webm'].find((m) => MediaRecorder.isTypeSupported(m));
      const recorder = new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: bitrate });
      const chunks = [];
      recorder.ondataavailable = (e) => e.data.size && chunks.push(e.data);
      const stopped = new Promise((done) => { recorder.onstop = done; });

      recorder.start();
      const origin = performance.now();
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) { recorder.stop(); throw new DOMException('Export cancelled', 'AbortError'); }
        engine.renderFrame(frame);
        track.requestFrame ? track.requestFrame() : null;
        onProgress({ phase: 'frames', frame: frame + 1, total, ratio: (frame + 1) / total });
        const wait = origin + ((frame + 1) * 1000) / fps - performance.now();
        if (wait > 0) await new Promise((r) => setTimeout(r, wait));
      }
      recorder.stop();
      await stopped;
      const blob = new Blob(chunks, { type: 'video/webm' });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { blob, url: URL.createObjectURL(blob), bytes: blob.size, format: 'webm' };
    },

    /** One frame as a PNG blob. */
    async snapshot(engine, frame) {
      engine.renderFrame(frame);
      return canvasBlob(engine.canvas, 'image/png');
    },
  };

  /* ───────────────────────────── P U B L I C ───────────────────────────── */

  const Cineva = {
    version: '0.1.0',
    schema: SCHEMA,
    Easing,
    spring,
    normalize,
    slug,
    Engine,
    Player,
    Exporter,
    Narrator,
    NARRATOR,
    EDGE_VOICES,
    voiceOf,
    narrationHash,
    narrationTracks,
    api,
    /** Cineva.create(composition, canvas?) → a loaded Engine (the README's entry point). */
    async create(composition, canvas = document.createElement('canvas')) {
      const engine = new Engine(canvas);
      await engine.load(composition);
      return engine;
    },
  };

  global.Cineva = Cineva;
})(typeof window !== 'undefined' ? window : globalThis);
