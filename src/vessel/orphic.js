/*
 * O R P H I C — engine
 * An Agentic System for Video Creation — the engine: composition → scenes → elements → animation → frame.
 *
 * Deterministic by design: frame N of a composition is always the same picture,
 * whatever the speed of the machine. The Player plays it in real time, the
 * Exporter steps through it frame by frame. Schema: orphic/composition@1
 * (mirrors core/Composition.php).
 */
(function (global) {
  'use strict';

  const SCHEMA = 'orphic/composition@1';

  /* ───────────────────────────── E A S I N G ───────────────────────────── */

  const c1 = 1.70158, c2 = c1 * 1.525, c3 = c1 + 1, c4 = (2 * Math.PI) / 3, c5 = (2 * Math.PI) / 4.5;
  const bounceOut = (x) => {
    const n1 = 7.5625, d1 = 2.75;
    if (x < 1 / d1) return n1 * x * x;
    if (x < 2 / d1) return n1 * (x -= 1.5 / d1) * x + 0.75;
    if (x < 2.5 / d1) return n1 * (x -= 2.25 / d1) * x + 0.9375;
    return n1 * (x -= 2.625 / d1) * x + 0.984375;
  };

  const Easing = {
    linear: (x) => x,
    easeInSine: (x) => 1 - Math.cos((x * Math.PI) / 2),
    easeOutSine: (x) => Math.sin((x * Math.PI) / 2),
    easeInOutSine: (x) => -(Math.cos(Math.PI * x) - 1) / 2,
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
    easeInCirc: (x) => 1 - Math.sqrt(1 - x * x),
    easeOutCirc: (x) => Math.sqrt(1 - Math.pow(x - 1, 2)),
    easeInOutCirc: (x) => x < 0.5 ? (1 - Math.sqrt(1 - Math.pow(2 * x, 2))) / 2 : (Math.sqrt(1 - Math.pow(-2 * x + 2, 2)) + 1) / 2,
    easeInBack: (x) => c3 * x * x * x - c1 * x * x,
    easeOutBack: (x) => 1 + c3 * Math.pow(x - 1, 3) + c1 * Math.pow(x - 1, 2),
    easeInOutBack: (x) => x < 0.5
      ? (Math.pow(2 * x, 2) * ((c2 + 1) * 2 * x - c2)) / 2
      : (Math.pow(2 * x - 2, 2) * ((c2 + 1) * (x * 2 - 2) + c2) + 2) / 2,
    easeInElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : -Math.pow(2, 10 * x - 10) * Math.sin((x * 10 - 10.75) * c4),
    easeOutElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : Math.pow(2, -10 * x) * Math.sin((x * 10 - 0.75) * c4) + 1,
    easeInOutElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : x < 0.5
      ? -(Math.pow(2, 20 * x - 10) * Math.sin((20 * x - 11.125) * c5)) / 2
      : (Math.pow(2, -20 * x + 10) * Math.sin((20 * x - 11.125) * c5)) / 2 + 1,
    easeInBounce: (x) => 1 - bounceOut(1 - x),
    easeOutBounce: bounceOut,
    easeInOutBounce: (x) => (x < 0.5 ? (1 - bounceOut(1 - 2 * x)) / 2 : (1 + bounceOut(2 * x - 1)) / 2),
  };

  /** CSS-like cubic-bezier(x1, y1, x2, y2): solve x for t (Newton, then bisection), return y. */
  function cubicBezier(x1, y1, x2, y2) {
    const bez = (t, a, b) => 3 * a * t * (1 - t) * (1 - t) + 3 * b * t * t * (1 - t) + t * t * t;
    const slope = (t, a, b) => 3 * a * (1 - t) * (1 - t) + 6 * (b - a) * t * (1 - t) + 3 * (1 - b) * t * t;
    return (x) => {
      if (x <= 0 || x >= 1) return x <= 0 ? 0 : 1;
      let t = x;
      for (let i = 0; i < 8; i++) {
        const d = slope(t, x1, x2);
        if (Math.abs(d) < 1e-6) break;
        t -= (bez(t, x1, x2) - x) / d;
      }
      if (t < 0 || t > 1 || Math.abs(bez(t, x1, x2) - x) > 1e-4) {
        let lo = 0, hi = 1;
        for (let i = 0; i < 30; i++) { t = (lo + hi) / 2; if (bez(t, x1, x2) < x) lo = t; else hi = t; }
      }
      return bez(t, y1, y2);
    };
  }

  const easingCache = new Map();

  /** An easing by name: a named curve, "cubic-bezier(a, b, c, d)" or "steps(n)". */
  function easingOf(name, fallback = 'easeOutCubic') {
    if (typeof name === 'function') return name;
    if (typeof name !== 'string') return Easing[fallback];
    if (Easing[name]) return Easing[name];
    if (easingCache.has(name)) return easingCache.get(name);
    let fn = Easing[fallback];
    let m = name.match(/^cubic-bezier\(\s*([-\d.]+)\s*,\s*([-\d.]+)\s*,\s*([-\d.]+)\s*,\s*([-\d.]+)\s*\)$/);
    if (m) fn = cubicBezier(+m[1], +m[2], +m[3], +m[4]);
    m = name.match(/^steps\(\s*(\d+)\s*\)$/);
    if (m) { const n = Math.max(1, +m[1]); fn = (x) => (x >= 1 ? 1 : Math.floor(x * n) / n); }
    easingCache.set(name, fn);
    return fn;
  }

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

  /** Video formats: [width, height, ratio, use] (mirror Composition::FORMATS). */
  const FORMATS = {
    landscape: [1920, 1080, '16:9', 'YouTube, website, presentation, TV'],
    'landscape-4k': [3840, 2160, '16:9', 'YouTube 4K, large screens'],
    'landscape-hd': [1280, 720, '16:9', 'light web video, quick drafts'],
    ultrawide: [2560, 1080, '21:9', 'cinematic banner, ultrawide screens'],
    portrait: [1080, 1920, '9:16', 'Instagram Reels, TikTok, YouTube Shorts, Stories, WhatsApp status'],
    instagram: [1080, 1350, '4:5', 'Instagram / Facebook feed post'],
    square: [1080, 1080, '1:1', 'feed post, LinkedIn, X (Twitter), marketplace'],
    pinterest: [1080, 1620, '2:3', 'Pinterest pin'],
  };

  /** A literal "\\n" (as some AI clients write it) becomes a real new line (mirror Composition::newlines). */
  const newlines = (text) => text.replace(/\\r\\n|\\n|\r\n/g, '\n');

  /** Fill defaults exactly like core/Composition.php::normalize(). */
  function normalize(input) {
    const c = clone(input || {});
    c.schema = SCHEMA;
    c.id = slug(c.id || c.title || 'untitled');
    c.title = String(c.title ?? c.id);
    const preset = FORMATS[c.format];
    c.width = parseInt(c.width ?? (preset ? preset[0] : 1920), 10);
    c.height = parseInt(c.height ?? (preset ? preset[1] : 1080), 10);
    c.fps = parseInt(c.fps ?? 30, 10);
    c.background = c.background ?? '#000000';
    c.fonts = (c.fonts || []).map((f) => (typeof f === 'string' ? { google: f } : f));
    c.narrator = { ...NARRATOR, ...(c.narrator || {}) };
    c.audio = (c.audio || []).map((t) => (typeof t === 'string' ? { src: t } : t))
      .map((t) => ({ ...t, start: +(t.start ?? 0), volume: +(t.volume ?? 1) }));
    c.scenes = (c.scenes || []).map((scene, i) => {
      const s = { ...scene };
      s.id = String(s.id ?? `scene-${i + 1}`);
      s.duration = +(s.duration ?? 3);
      if (typeof s.transition === 'string') s.transition = { type: s.transition };
      if (s.transition) s.transition = { ...s.transition, type: s.transition.type ?? 'fade', duration: +(s.transition.duration ?? 0.5) };
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
      if (s.narration && typeof s.narration.text === 'string') s.narration.text = newlines(s.narration.text);
      s.elements = (s.elements || []).map((el, j) => {
        const e = { ...el };
        e.id = String(e.id ?? `${s.id}-${e.type ?? 'el'}-${j + 1}`);
        e.start = +(e.start ?? 0);
        if (typeof e.content === 'string') e.content = newlines(e.content);
        if (e.animation && !Array.isArray(e.animation)) e.animation = [e.animation];
        e.animation = e.animation || [];
        return e;
      });
      return s;
    });
    // timeline voices and sound effects (mirror Composition::normalize): `start` counts from `scene` when anchored to one
    c.voices = (Array.isArray(c.voices) ? c.voices : [])
      .map((v) => (typeof v === 'string' ? { text: v } : v))
      .filter((v) => v && typeof v === 'object')
      .map((v, k) => ({ ...v, text: newlines(String(v.text ?? '')), id: String(v.id ?? `voice-${k + 1}`), start: +(v.start ?? 0) }));
    c.sounds = (Array.isArray(c.sounds) ? c.sounds : [])
      .map((s) => (typeof s === 'string' ? { src: s } : s))
      .filter((s) => s && typeof s === 'object')
      .map((s, k) => ({ ...s, id: String(s.id ?? `sound-${k + 1}`), start: +(s.start ?? 0), volume: +(s.volume ?? 1) }));
    c.duration = +c.scenes.reduce((sum, s) => sum + s.duration, 0).toFixed(4);
    return c;
  }

  /** Where every scene starts: { [scene id]: seconds } (mirror Composition::sceneStarts). */
  function sceneStarts(c) {
    const starts = {};
    let at = 0;
    for (const s of c.scenes || []) {
      starts[String(s.id)] = at;
      at += Number(s.duration ?? 3) || 0;
    }
    return starts;
  }

  /** When a timeline item (voice or sound) starts: its scene start + start, or start alone (mirror Composition::timeAt). */
  function timeAt(item, starts) {
    const scene = item.scene != null && item.scene !== '' ? String(item.scene) : '';
    return (scene ? starts[scene] || 0 : 0) + Number(item.start || 0);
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
    const starts = sceneStarts(c);
    for (const n of c.voices || []) {
      if (!n.src) continue;
      const start = timeAt(n, starts) - (n.lead ?? 0);
      tracks.push({ src: n.src, start: Math.max(0, start), trim: Math.max(0, -start), volume: voiceOf(n, c.narrator).volume });
    }
    return tracks;
  }

  /** Sound effects as audio tracks (mirror Composition::soundTracks). */
  function soundTracks(c) {
    const starts = sceneStarts(c);
    return (c.sounds || []).filter((s) => s.src).map((s) => {
      const start = timeAt(s, starts);
      const t = { src: s.src, start, volume: Number(s.volume ?? 1), trim: Number(s.trim || 0) };
      for (const key of ['fadeIn', 'fadeOut', 'duck']) if (s[key] != null && !Number.isNaN(Number(s[key]))) t[key] = Number(s[key]);
      if (s.loop) t.loop = true;
      if (Number(s.duration) > 0) t.end = start + Number(s.duration);
      return t;
    });
  }

  /** When each generated voice is heard: [{ from, to }] in seconds (mirror Composition::narrationSpans). */
  function narrationSpans(c) {
    const spans = [];
    let at = 0;
    for (const scene of c.scenes) {
      const n = scene.narration;
      if (n && n.src && n.length) {
        const v = voiceOf(n, c.narrator);
        spans.push({ from: at + v.delay, to: at + v.delay + Number(n.length) });
      }
      at += scene.duration;
    }
    const starts = sceneStarts(c);
    for (const n of c.voices || []) {
      if (n.src && n.length) {
        const from = timeAt(n, starts);
        spans.push({ from, to: from + Number(n.length) });
      }
    }
    return spans;
  }

  /** Music ducking: 1 normally, `duck` while a voice speaks, with 0.3 s ramps (mirror Render::duckExpression). */
  function duckAt(time, spans, duck, ramp = 0.3) {
    let m = 0;
    for (const s of spans) {
      m = Math.max(m, clamp01((time - (s.from - ramp)) / ramp) * clamp01((s.to + ramp - time) / ramp));
    }
    return 1 - (1 - duck) * m;
  }

  /** The sound of video elements with a volume (mirror Composition::videoTracks). */
  function videoTracks(c) {
    const tracks = [];
    let at = 0;
    for (const scene of c.scenes) {
      for (const el of scene.elements || []) {
        if (el.type === 'video' && el.src && Number(el.volume) > 0) {
          tracks.push({ src: el.src, start: at + Number(el.start || 0), trim: Number(el.trim || 0), volume: Number(el.volume), video: true,
            end: at + (el.duration != null ? Number(el.start || 0) + Number(el.duration) : scene.duration) });
        }
      }
      at += scene.duration;
    }
    return tracks;
  }

  /** Every audio track of a composition: music + video sound + generated voices + sound effects. */
  function audioTracks(c) {
    return [...(c.audio || []), ...videoTracks(c), ...narrationTracks(c), ...soundTracks(c)].filter((t) => t.src);
  }

  /**
   * Media (images, videos, audio) through the Orphic server when it runs: GET api/media?src= caches
   * remote files in dist/assets/media/remote/ and answers byte ranges, so videos seek and the canvas
   * is never tainted by another origin. Without the server, the original URL is used.
   */
  const MEDIA = { proxy: false, height: 1080 };
  function mediaSrc(src, kind = 'image') {
    if (!src || !MEDIA.proxy || /^(data|blob):/.test(src)) return src;
    // videos: an edit proxy made by FFmpeg (no taller than the composition, a keyframe every 12 frames → fast seeking)
    if (kind === 'video') return `api/media?src=${encodeURIComponent(src)}&h=${MEDIA.height}`;
    if (/^https?:\/\//i.test(src)) return `api/media?src=${encodeURIComponent(src)}`;
    return src;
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

    /**
     * Every voice of a composition with its target object: scene narrations ({ kind: 'scene', index, scene })
     * and timeline voices ({ kind: 'voice', index, id }). `target` is where src / hash / length / lead are written.
     */
    async items(c) {
      const list = [];
      for (const [index, scene] of (c.scenes || []).entries()) {
        const n = scene.narration;
        if (!n || typeof n !== 'object' || !String(n.text || '').trim()) continue;
        const v = voiceOf(n, c.narrator);
        list.push({ kind: 'scene', index, id: scene.id, scene, target: n, v, hash: await narrationHash(v) });
      }
      for (const [index, n] of (c.voices || []).entries()) {
        if (!n || typeof n !== 'object' || !String(n.text || '').trim()) continue;
        const v = voiceOf(n, c.narrator);
        list.push({ kind: 'voice', index, id: String(n.id ?? `voice-${index + 1}`), target: n, v, hash: await narrationHash(v) });
      }
      return list;
    },

    /** Voices (scene narrations and timeline voices) whose file is missing or out of date. */
    async pending(c) {
      return (await this.items(c)).filter((t) => !t.target.src || t.target.hash !== t.hash);
    },

    /**
     * Make and upload voices: `only` = scene indexes and / or `voices` = timeline voice ids (made even
     * when up to date), else every voice that needs one. Neural voices are made by the server in one
     * call (the composition must be saved); browser voices are recorded here and saved by POST /api/narration.
     * src, hash, length and lead are written into each scene narration / timeline voice of `c`.
     */
    async generate(c, { base = '', only = null, voices = null, onProgress = () => {}, signal } = {}) {
      const pick = !!(only || voices);
      const todo = (await this.items(c)).filter((t) => (pick
        ? (t.kind === 'scene' ? (only || []).includes(t.index) : (voices || []).includes(t.id))
        : !t.target.src || t.target.hash !== t.hash));
      if (!todo.length) return { generated: 0, results: [] };

      const results = [];
      this.warnings = [];
      const neural = todo.filter((t) => t.v.engine === 'edge');
      if (neural.length) {
        onProgress({ phase: 'voice', done: 0, total: todo.length, scene: neural.map((t) => t.id).join(', '), index: neural[0].index, kind: neural[0].kind });
        const out = await api(base, 'narration/generate', {
          id: c.id, all: true,
          only: neural.filter((t) => t.kind === 'scene').map((t) => t.index),
          voices: neural.filter((t) => t.kind === 'voice').map((t) => t.id),
        });
        for (const g of out.generated) {
          const item = neural.find((t) => (g.voice != null ? t.kind === 'voice' && t.id === g.voice : t.kind === 'scene' && t.index === g.index));
          const fresh = g.voice != null
            ? (out.composition.voices || []).find((x) => x.id === g.voice)
            : out.composition.scenes[g.index].narration;
          if (!item || !fresh) continue;
          Object.assign(item.target, { src: fresh.src, hash: fresh.hash, length: fresh.length, lead: fresh.lead });
          results.push({ kind: item.kind, scene: g.scene ?? null, voice: g.voice ?? null, index: g.index, length: g.length, src: g.src });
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
          onProgress({ phase: 'voice', done: neural.length + i, total: todo.length, scene: item.id, index: item.index, kind: item.kind });
          const out = await this.record(item.v);
          const saved = await api(base, 'narration', {
            composition: c.id, hash: item.hash, audio: await blobToDataURL(out.blob),
            ...(item.kind === 'voice' ? { voice: item.id } : { scene: item.scene.id }),
          });
          Object.assign(item.target, { src: saved.src, hash: item.hash, length: +out.length.toFixed(2), lead: out.lead });
          results.push({ kind: item.kind, scene: item.kind === 'scene' ? item.id : null, voice: item.kind === 'voice' ? item.id : null, index: item.index, length: out.length, src: saved.src });
          onProgress({ phase: 'saved', done: neural.length + i + 1, total: todo.length, scene: item.id, index: item.index, kind: item.kind });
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

  /* ───────────────────────────── S T Y L E ───────────────────────────── */

  const SYSTEM_FONT = 'system-ui, -apple-system, Segoe UI, Roboto, sans-serif';

  /**
   * Themes: a palette + fonts. Any string value "$primary" (or "$primary/40" for 40 % alpha)
   * becomes the theme color; "$display" / "$body" become the theme fonts. Mirrors Composition::THEMES.
   */
  const THEMES = {
    midnight: {
      colors: { bg: '#07070b', surface: '#141826', primary: '#5DA6E0', accent: '#C86DD7', text: '#F4F6FB', muted: '#8B93A7' },
      fonts: { display: `"Poppins", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Poppins:wght@500;700;800', 'Inter:wght@400;500;700'],
    },
    sunset: {
      colors: { bg: '#1a0b1e', surface: '#2c1433', primary: '#FF7A59', accent: '#FFC857', text: '#FFF5EC', muted: '#C9A9B8' },
      fonts: { display: `"Playfair Display", Georgia, serif`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Playfair Display:wght@600;800', 'Inter:wght@400;500;700'],
    },
    neon: {
      colors: { bg: '#05010d', surface: '#120a24', primary: '#00F0FF', accent: '#FF2E88', text: '#F5F0FF', muted: '#8A7FA8' },
      fonts: { display: `"Space Grotesk", ${SYSTEM_FONT}`, body: `"Space Grotesk", ${SYSTEM_FONT}` },
      google: ['Space Grotesk:wght@400;500;700'],
    },
    paper: {
      colors: { bg: '#F5F1E8', surface: '#FFFFFF', primary: '#1F3A5F', accent: '#E4572E', text: '#1B1B1B', muted: '#6B665E' },
      fonts: { display: `"DM Serif Display", Georgia, serif`, body: `"DM Sans", ${SYSTEM_FONT}` },
      google: ['DM Serif Display', 'DM Sans:wght@400;500;700'],
    },
    ocean: {
      colors: { bg: '#03131f', surface: '#0b2537', primary: '#2EC4B6', accent: '#5DA6E0', text: '#EAF6FF', muted: '#7FA3B8' },
      fonts: { display: `"Montserrat", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Montserrat:wght@600;800', 'Inter:wght@400;500;700'],
    },
    mono: {
      colors: { bg: '#0a0a0a', surface: '#171717', primary: '#FFFFFF', accent: '#FFD400', text: '#FFFFFF', muted: '#8A8A8A' },
      fonts: { display: `"Archivo Black", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Archivo Black', 'Inter:wght@400;500;700'],
    },
  };

  function themeOf(spec) {
    const own = spec && typeof spec === 'object' ? spec : {};
    const name = typeof spec === 'string' ? spec : (own.base || 'midnight');
    const base = THEMES[name] || THEMES.midnight;
    return {
      name,
      colors: { ...base.colors, ...(own.colors || {}) },
      fonts: { ...base.fonts, ...(own.fonts || {}) },
      google: [...base.google, ...(own.google || [])],
    };
  }

  /**
   * Color grades for `grade` (composition or scene): CSS-like adjustments + color washes blended
   * over the frame + lifted blacks (fade). Mirrors Composition::GRADES.
   */
  const GRADES = {
    cinema: { contrast: 1.12, saturation: 0.92, fade: 0.03, washes: [['#0d5c63', 'soft-light', 0.35], ['#ff9a3c', 'soft-light', 0.16]] },
    'teal-orange': { contrast: 1.15, saturation: 1.18, washes: [['#007c80', 'soft-light', 0.4], ['#ff8a3d', 'overlay', 0.14]] },
    warm: { saturation: 1.05, washes: [['#ff9a3c', 'soft-light', 0.35]] },
    cool: { saturation: 0.95, washes: [['#3c8cff', 'soft-light', 0.35]] },
    noir: { grayscale: 1, contrast: 1.35, brightness: 0.95 },
    vintage: { sepia: 0.35, contrast: 0.92, saturation: 0.8, fade: 0.08, washes: [['#ffd8a0', 'multiply', 0.15]] },
    bleach: { saturation: 0.45, contrast: 1.3, brightness: 1.05 },
    dream: { brightness: 1.05, contrast: 0.92, saturation: 1.1, fade: 0.05, washes: [['#ff9ad5', 'screen', 0.08]] },
    matrix: { saturation: 0.8, contrast: 1.1, washes: [['#20ff70', 'soft-light', 0.25]] },
  };

  /** composition.grade + scene.grade → one grade: { brightness, contrast, saturation, hue, sepia, grayscale, fade, washes }. */
  function gradeOf(...specs) {
    let g = null;
    for (const spec of specs) {
      if (!spec) continue;
      const o = typeof spec === 'string' ? { preset: spec } : spec;
      if (o.preset === 'none') { g = null; continue; }
      const base = GRADES[o.preset] || {};
      const amount = clamp01(o.amount ?? 1);
      const mix = (v, def) => (v == null ? def : def + (v - def) * amount);
      g = { ...(g || {}) };
      for (const key of ['brightness', 'contrast', 'saturation']) g[key] = o[key] ?? mix(base[key], g[key] ?? 1);
      for (const key of ['sepia', 'grayscale', 'fade', 'hue']) g[key] = o[key] ?? mix(base[key], g[key] ?? 0);
      g.washes = [...(o.preset ? (base.washes || []).map(([c, b, a]) => [c, b, a * amount]) : (g.washes || [])), ...(o.washes || [])];
      const temp = Number(o.temperature || 0);
      if (temp) g.washes.push([temp > 0 ? '#ff9a3c' : '#3c8cff', 'soft-light', Math.min(Math.abs(temp), 1) * 0.4]);
      const tint = Number(o.tint || 0);
      if (tint) g.washes.push([tint > 0 ? '#ff3dd6' : '#3dff7a', 'soft-light', Math.min(Math.abs(tint), 1) * 0.3]);
    }
    return g;
  }

  /** Families nobody needs to download. */
  const LOCAL_FONTS = new Set(['serif', 'sans-serif', 'monospace', 'cursive', 'fantasy', 'system-ui', '-apple-system', 'blinkmacsystemfont',
    'segoe ui', 'arial', 'helvetica', 'helvetica neue', 'georgia', 'times', 'times new roman', 'courier', 'courier new', 'verdana',
    'tahoma', 'trebuchet ms', 'impact', 'ui-sans-serif', 'ui-serif', 'ui-monospace', 'inherit']);

  const NO_TOKENS = new Set(['content', 'narration', 'narrator', 'title', 'id', 'src', 'd', 'audio', 'voices', 'sounds', 'html', 'css', 'js']);

  /** Replace "$token" strings with theme values, everywhere except text content. */
  function applyTokens(value, theme, key) {
    if (typeof value === 'string') {
      // a gradient stop with a position: "$accent 15%", "#5DE0B7 15%" → the color resolved, the position kept
      const st = value.match(/^(\S.*?)\s+(-?\d+(?:\.\d+)?)%$/);
      if (st) {
        const inner = applyTokens(st[1], theme, key);
        if (parseColor(inner) || /^[a-zA-Z]+$/.test(inner)) return `${inner} ${st[2]}%`;
      }
      // "#02040A/30", "rgb(…)/50", "white/40": any color with a /NN alpha, like the "$token/NN" form (AI clients write it,
      // and a canvas ignores a color it cannot read — it would paint with the previous, opaque one)
      const a = value.match(/^(#[0-9a-fA-F]{3,8}|rgba?\([^)]*\)|hsla?\([^)]*\)|[a-zA-Z]+)\s*\/\s*(\d{1,3})$/);
      if (a && !a[1].startsWith('$')) {
        const c = parseColor(a[1]);
        if (c) return rgba([c[0], c[1], c[2], c[3] * Math.min(+a[2], 100) / 100]);
      }
      const m = value.match(/^\$([a-zA-Z]+)(?:\/(\d{1,3}))?$/);
      if (!m) return value;
      const hit = theme.colors[m[1]] ?? theme.fonts[m[1]];
      if (hit == null) return value;
      if (m[2] == null) return hit;
      const c = parseColor(hit);
      return c ? rgba([c[0], c[1], c[2], c[3] * Math.min(+m[2], 100) / 100]) : hit;
    }
    if (Array.isArray(value)) return value.map((v) => applyTokens(v, theme, key));
    if (value && typeof value === 'object') {
      const out = {};
      for (const k of Object.keys(value)) out[k] = NO_TOKENS.has(k) ? value[k] : applyTokens(value[k], theme, k);
      return out;
    }
    return value;
  }

  /**
   * Motion presets for `in` / `out` (out plays the preset backwards, ending at the element end).
   * Tracks: opacity, dx, dy (px at 1080p, or % of the element box when `relative`), scale, scaleX,
   * scaleY, rotation, blur, reveal (0–1 wipe, `dir`), typed (0–1 typewriter). Mirrors Composition::PRESETS.
   */
  const PRESETS = {
    fade: { opacity: [0, 1] },
    'fade-up': { opacity: [0, 1], dy: [60, 0] },
    'fade-down': { opacity: [0, 1], dy: [-60, 0] },
    'fade-left': { opacity: [0, 1], dx: [80, 0] },
    'fade-right': { opacity: [0, 1], dx: [-80, 0] },
    pop: { opacity: [0, 1, 1], scale: [0.3, 1.08, 1] },
    'zoom-in': { opacity: [0, 1], scale: [0.5, 1] },
    'zoom-out': { opacity: [0, 1], scale: [1.8, 1] },
    'blur-in': { opacity: [0, 1], blur: [30, 0], scale: [1.15, 1], duration: 0.9 },
    rise: { opacity: [0, 1], dy: [160, 0], rotation: [6, 0], easing: 'easeOutExpo', duration: 1 },
    drop: { opacity: [0, 1, 1, 1], dy: [-240, 0, 0, 0], easing: 'easeOutBounce', duration: 1 },
    'spin-in': { opacity: [0, 1], rotation: [-180, 0], scale: [0.2, 1], easing: 'easeOutBack', duration: 0.9 },
    'flip-x': { opacity: [0, 1], scaleY: [0, 1], easing: 'easeOutBack' },
    'flip-y': { opacity: [0, 1], scaleX: [0, 1], easing: 'easeOutBack' },
    stretch: { scaleX: [0, 1], easing: 'easeOutExpo', duration: 0.8 },
    elastic: { opacity: [0, 1, 1], scale: [0, 1, 1], easing: 'easeOutElastic', duration: 1.2 },
    'mask-up': { dy: [110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-down': { dy: [-110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-left': { dx: [110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-right': { dx: [-110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    wipe: { reveal: [0, 1], dir: 'right', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-left': { reveal: [0, 1], dir: 'left', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-up': { reveal: [0, 1], dir: 'up', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-down': { reveal: [0, 1], dir: 'down', easing: 'easeInOutCubic', duration: 0.8 },
    typewriter: { typed: [0, 1], easing: 'linear', duration: 1.5 },
    glitch: { opacity: [0, 1, 0.3, 1, 0.6, 1], dx: [-30, 22, -14, 9, -4, 0], easing: 'linear', duration: 0.6 },
  };

  /** Looping motion for `loop`, starting once the `in` animation is done. Mirrors Composition::LOOPS. */
  const LOOPS = {
    float: { dy: [0, -14, 0], duration: 3 },
    bounce: { dy: [0, -24, 0], duration: 0.8, easing: 'easeInOutQuad' },
    pulse: { scale: [1, 1.06, 1], duration: 1.6 },
    breathe: { opacity: [1, 0.55, 1], duration: 2.4 },
    spin: { rotation: [0, 360], duration: 6, easing: 'linear' },
    wobble: { rotation: [0, -4, 4, 0], duration: 1.8 },
    sway: { dx: [0, 14, -14, 0], duration: 4 },
    wave: { dy: [0, -18, 0, 0], duration: 1.4 },
    shake: { dx: [0, -6, 6, -4, 4, 0], duration: 0.5, easing: 'linear' },
    flicker: { opacity: [1, 0.35, 1, 0.75, 1], duration: 0.9, easing: 'linear' },
  };

  const TRACKS = ['opacity', 'dx', 'dy', 'scale', 'scaleX', 'scaleY', 'rotation', 'blur', 'reveal', 'typed'];
  const SPLIT_STAGGER = { letter: 0.035, word: 0.08, line: 0.16 };
  const IDENTITY = Object.freeze({ opacity: 1, dx: 0, dy: 0, scale: 1, scaleX: 1, scaleY: 1, rotation: 0, blur: 0, reveal: 1, typed: 1, dir: 'right' });

  const clamp01 = (v) => Math.min(Math.max(v, 0), 1);

  function numAt(values, t) {
    if (!Array.isArray(values)) return Number(values);
    if (values.length === 1) return Number(values[0]);
    const span = values.length - 1;
    const pos = clamp01(t) * span;
    const i = Math.min(Math.floor(pos), span - 1);
    return Number(values[i]) + (Number(values[i + 1]) - Number(values[i])) * (pos - i);
  }

  /** `in: "pop"` or `{ preset, duration, delay, easing, split, stagger, amount }` → a ready effect. */
  function effectOf(spec, kind) {
    if (!spec) return null;
    const o = typeof spec === 'string' ? { preset: spec } : spec;
    const def = (kind === 'loop' ? LOOPS : PRESETS)[o.preset];
    if (!def) return null;
    const fallback = { in: ['easeOutCubic', 0.7], out: ['easeInCubic', 0.5], loop: ['easeInOutSine', 2] }[kind];
    const split = ['letter', 'word', 'line'].includes(o.split) ? o.split : null;
    return {
      kind, def,
      duration: Math.max(+(o.duration ?? def.duration ?? fallback[1]), 0),
      delay: +(o.delay ?? 0),
      ease: easingOf(o.easing ?? def.easing, fallback[0]),
      split,
      stagger: +(o.stagger ?? (split ? SPLIT_STAGGER[split] : 0)),
      amount: +(o.amount ?? 1),
    };
  }

  /** Seeded random numbers (mulberry32): particle i of seed s always lands at the same place. */
  function randoms(seed, i) {
    let a = (Math.imul(seed | 0, 2654435761) ^ Math.imul(i + 1, 1597334677)) >>> 0;
    return () => {
      a = (a + 0x6D2B79F5) >>> 0;
      let t = a;
      t = Math.imul(t ^ (t >>> 15), t | 1);
      t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  const wrap = (v, m) => ((v % m) + m) % m;

  /* ─────────────────────────── L A Y O U T ─────────────────────────── */

  /**
   * Layout grid: 12 columns × 12 rows over the safe area (composition or scene `grid: { columns, rows, gap }`).
   *   element `cell: [colStart, colEnd, rowStart, rowEnd]` (1-based, inclusive) → x / y, width / height, text maxWidth
   *   element `place: "top-left" | "top" | "top-right" | "left" | "center" | "right" | "bottom-left" | "bottom" | "bottom-right"`
   * Mirrors Composition::PLACES / TEMPLATES.
   */
  function gridOf(c, safe, own) {
    const spec = { columns: 12, rows: 12, gap: 0, ...(c.grid || {}), ...(own || {}) };
    const area = safe ? { x: safe.x, y: safe.y, w: c.width - 2 * safe.x, h: c.height - 2 * safe.y } : { x: 0, y: 0, w: c.width, h: c.height };
    const cols = Math.max(1, Math.round(spec.columns)), rows = Math.max(1, Math.round(spec.rows)), gap = Number(spec.gap) || 0;
    const cw = (area.w - gap * (cols - 1)) / cols, rh = (area.h - gap * (rows - 1)) / rows;
    const clampTo = (v, max) => Math.min(Math.max(Math.round(Number(v) || 1), 1), max);
    return {
      area, cols, rows, portrait: c.height > c.width * 1.05, width: c.width, height: c.height,
      cell(c1, c2 = c1, r1 = 1, r2 = r1) {
        [c1, c2] = [clampTo(c1, cols), clampTo(c2, cols)].sort((a, b) => a - b);
        [r1, r2] = [clampTo(r1, rows), clampTo(r2, rows)].sort((a, b) => a - b);
        const left = area.x + (c1 - 1) * (cw + gap), right = area.x + c2 * cw + (c2 - 1) * gap;
        const top = area.y + (r1 - 1) * (rh + gap), bottom = area.y + r2 * rh + (r2 - 1) * gap;
        return { left, right, top, bottom, w: right - left, h: bottom - top, x: (left + right) / 2, y: (top + bottom) / 2 };
      },
    };
  }

  const PLACES = {
    'top-left': ['left', 'top'], top: ['center', 'top'], 'top-right': ['right', 'top'],
    left: ['left', 'middle'], center: ['center', 'middle'], right: ['right', 'middle'],
    'bottom-left': ['left', 'bottom'], bottom: ['center', 'bottom'], 'bottom-right': ['right', 'bottom'],
  };

  /** Resolve `cell` / `place` into plain x, y, sizes (the element keeps any size it sets itself). */
  function placed(el, g) {
    let b = null, align = null;
    if (Array.isArray(el.cell) || (el.cell && typeof el.cell === 'object')) {
      const cl = Array.isArray(el.cell) ? el.cell : [...[].concat(el.cell.col ?? 1, el.cell.col ?? 1).slice(0, 2), ...[].concat(el.cell.row ?? 1, el.cell.row ?? 1).slice(0, 2)];
      b = g.cell(cl[0], cl[1] ?? cl[0], cl[2] ?? 1, cl[3] ?? cl[2] ?? 1);
    } else if (PLACES[el.place]) {
      const [h, v] = PLACES[el.place];
      const cols = { left: [1, 8], center: [1, 12], right: [5, 12] }[h];
      const rows = { top: [1, 3], middle: [5, 8], bottom: [10, 12] }[v];
      b = g.cell(cols[0], cols[1], rows[0], rows[1]);
      align = h;
    } else {
      return el;
    }
    const e = { ...el };
    if (e.type === 'text') {
      e.align = e.align ?? align ?? 'center';
      e.x = e.align === 'left' ? b.left : e.align === 'right' ? b.right : b.x;
      e.y = b.y;
      if (e.maxWidth == null) e.maxWidth = b.w;
    } else if (e.type === 'line') {
      e.x = b.left; e.y = b.y; e.x2 = b.right; e.y2 = b.y;
    } else {
      if (['rect', 'image', 'video', 'particles'].includes(e.type)) {
        e.width = e.width ?? b.w;
        e.height = e.height ?? b.h;
      }
      if (['circle', 'polygon', 'star'].includes(e.type)) e.radius = e.radius ?? Math.min(b.w, b.h) / 2;
      const w = Number(String(e.width ?? 0).endsWith('%') ? 0 : e.width ?? 0);
      e.x = align === 'left' && w ? b.left + w / 2 : align === 'right' && w ? b.right - w / 2 : b.x;
      e.y = b.y;
    }
    delete e.cell;
    delete e.place;
    return e;
  }

  /**
   * Scene templates: `"template": "quote", "text": "…", "author": "…"` becomes designed elements laid on the
   * grid (landscape and portrait), coloured by the theme tokens. The scene's own `elements` are drawn on top.
   */
  const TEMPLATES = {
    title(s, g) {
      const P = g.portrait;
      return [
        s.kicker && { type: 'text', content: s.kicker, cell: [1, 12, P ? 4 : 3, P ? 4 : 3], fontSize: 32, fontWeight: 600, letterSpacing: 10, transform: 'uppercase', color: '$primary', in: { preset: 'fade-up', delay: 0.2 } },
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 5 : 4, P ? 7 : 7], fontSize: P ? 120 : 140, fontWeight: 800, lineHeight: 1.05, in: { preset: 'mask-up', split: 'word', delay: 0.35 }, out: { preset: 'fade', duration: 0.4 } },
        { type: 'rect', cell: [1, 12, 8, 8], width: 160, height: 6, radius: 3, fill: { gradient: ['$primary', '$accent'] }, in: { preset: 'stretch', delay: 0.8 } },
        s.subtitle && { type: 'text', content: s.subtitle, cell: [2, 11, 9, 9], fontSize: P ? 40 : 42, fontWeight: 500, color: '$muted', in: { preset: 'fade', delay: 1 } },
      ];
    },
    'lower-third'(s, g) {
      const span = g.portrait ? [1, 12] : [1, 6];
      const box = g.cell(span[0], span[1], 10, 11);
      return [
        { type: 'rect', x: box.x, y: box.y, width: box.w, height: box.h, radius: 18, fill: '$bg/80', in: { preset: 'wipe', delay: 0.2 }, out: { preset: 'wipe-left', duration: 0.5 } },
        { type: 'rect', x: box.left + 4, y: box.y, width: 8, height: box.h * 0.7, radius: 4, fill: '$primary', in: { preset: 'flip-x', delay: 0.35 }, out: 'fade' },
        { type: 'text', content: s.title ?? s.name ?? '', x: box.left + 40, y: box.top + box.h * 0.36, align: 'left', maxWidth: box.w - 60, fontSize: 52, fontWeight: 800, in: { preset: 'mask-up', delay: 0.45 }, out: 'fade' },
        (s.subtitle ?? s.role) && { type: 'text', content: s.subtitle ?? s.role, x: box.left + 40, y: box.top + box.h * 0.72, align: 'left', maxWidth: box.w - 60, fontSize: 30, fontWeight: 600, color: '$primary', letterSpacing: 2, in: { preset: 'fade', delay: 0.7 }, out: 'fade' },
      ];
    },
    quote(s, g) {
      const P = g.portrait;
      return [
        { type: 'text', content: '“', cell: [1, 12, P ? 3 : 2, P ? 3 : 3], fontSize: 260, fontWeight: 800, color: '$primary/60', fontFamily: 'Georgia, serif', in: { preset: 'pop', delay: 0.1 } },
        { type: 'text', content: s.text ?? s.title ?? '', cell: [P ? 1 : 2, P ? 12 : 11, P ? 4 : 4, P ? 8 : 8], fontSize: P ? 66 : 72, fontWeight: 600, lineHeight: 1.3, in: { preset: 'fade-up', split: 'line', stagger: 0.25, delay: 0.4 } },
        s.author && { type: 'text', content: `— ${s.author}`, cell: [1, 12, P ? 10 : 10, P ? 10 : 10], fontSize: 34, fontWeight: 600, color: '$muted', letterSpacing: 2, in: { preset: 'fade', delay: 1.2 } },
      ];
    },
    list(s, g) {
      const items = (s.items || []).slice(0, 6);
      const P = g.portrait;
      // even rows below the title: the free height split by the number of items (at most 1.5 grid rows each)
      const first = P ? 4.5 : 3.5, step = Math.min(1.5, (11.5 - first) / Math.max(items.length, 1));
      return [
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 2 : 1, P ? 3 : 2], align: P ? 'center' : 'left', fontSize: P ? 92 : 96, fontWeight: 800, in: { preset: 'mask-up', split: 'word' } },
        ...items.flatMap((item, i) => {
          const full = g.cell(1, 12, 1, 12);
          const y = full.top + (full.h * (first + i * step)) / g.rows;
          const b = { left: full.left, w: full.w, y };
          return [
            { type: 'circle', x: b.left + 18, y: b.y, radius: 9, fill: '$primary', in: { preset: 'pop', delay: 0.5 + i * 0.25 } },
            { type: 'text', content: String(item), x: b.left + 52, y: b.y, align: 'left', maxWidth: b.w - 60, fontSize: P ? 50 : 54, fontWeight: 600, in: { preset: 'fade-left', delay: 0.55 + i * 0.25 } },
          ];
        }),
      ];
    },
    stat(s, g) {
      const P = g.portrait;
      const ring = g.cell(1, 12, P ? 3 : 2, P ? 8 : 9);
      const r = Math.min(ring.w, ring.h) / 2 * 0.9;
      return [
        { type: 'circle', x: ring.x, y: ring.y, radius: r, fill: 'none', stroke: '$surface', strokeWidth: 16 },
        { type: 'circle', x: ring.x, y: ring.y, radius: r, fill: 'none', stroke: { gradient: ['$primary', '$accent'], angle: 45 }, strokeWidth: 16, glow: 24,
          animation: { progress: [0, Math.min(Math.max(Number(s.progress ?? 1), 0), 1)], delay: 0.3, duration: 1.8, easing: 'easeInOutCubic' } },
        { type: 'text', x: ring.x, y: ring.y, fontSize: P ? 150 : 140, fontWeight: 800, safe: false,
          counter: { from: Number(s.from ?? 0), to: Number(s.value ?? 100), duration: 1.8, delay: 0.3, decimals: s.decimals ?? 0, prefix: s.prefix ?? '', suffix: s.suffix ?? '', separator: s.separator ?? ',', decimal: s.decimal ?? '.' },
          in: 'zoom-in' },
        s.label && { type: 'text', content: s.label, cell: [1, 12, P ? 10 : 11, P ? 10 : 11], fontSize: 40, fontWeight: 600, color: '$muted', in: { preset: 'fade', delay: 0.9 } },
      ];
    },
    split(s, g) {
      const P = g.portrait;
      const mediaRight = s.side === 'right';
      const media = P ? g.cell(1, 12, 1, 7) : mediaRight ? g.cell(7, 12, 1, 12) : g.cell(1, 6, 1, 12);
      const text = P ? [1, 12, 8, 12] : mediaRight ? [1, 6, 1, 12] : [7, 12, 1, 12];
      const t = g.cell(...text);
      const src = s.video || s.image;
      return [
        src && { type: s.video ? 'video' : 'image', src, x: media.x, y: media.y, width: media.w, height: media.h, fit: 'cover', radius: 24, loop: s.video ? true : undefined,
          in: { preset: 'zoom-out', duration: 1 } },
        { type: 'text', content: s.title ?? '', x: P ? t.x : t.left, y: t.top + t.h * (P ? 0.3 : 0.4), align: P ? 'center' : 'left', maxWidth: t.w, fontSize: P ? 84 : 88, fontWeight: 800, lineHeight: 1.08, in: { preset: 'mask-up', split: 'word', delay: 0.3 } },
        s.text && { type: 'text', content: s.text, x: P ? t.x : t.left, y: t.top + t.h * (P ? 0.68 : 0.62), align: P ? 'center' : 'left', maxWidth: t.w, fontSize: P ? 40 : 38, lineHeight: 1.45, color: '$muted', in: { preset: 'fade', delay: 0.8 } },
      ];
    },
    cta(s, g) {
      const P = g.portrait;
      return [
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 4 : 3, P ? 6 : 6], fontSize: P ? 110 : 120, fontWeight: 800, lineHeight: 1.05, in: { preset: 'mask-up', split: 'word' } },
        s.subtitle && { type: 'text', content: s.subtitle, cell: [2, 11, 7, 7], fontSize: 40, color: '$muted', in: { preset: 'fade', delay: 0.6 } },
        s.button && { type: 'text', content: s.button, cell: [1, 12, 9, 9], fontSize: 46, fontWeight: 700, color: '$bg', box: { fill: '$primary', padding: [52, 26], radius: 999 },
          in: { preset: 'pop', delay: 0.9 }, loop: { preset: 'pulse', delay: 0.4 } },
      ];
    },
    credits(s, g) {
      const lines = [].concat(s.title ? [s.title, ''] : [], s.lines || []);
      const lh = 64;
      const h = lines.length * lh;
      return lines.map((line, i) => ({
        type: 'text', content: String(line), x: g.width / 2, fontSize: s.title && i === 0 ? 64 : 40, fontWeight: s.title && i === 0 ? 800 : 500,
        color: s.title && i === 0 ? '$text' : '$muted', safe: false,
        animation: { y: [g.height + 80 + i * lh, -h - 80 + i * lh], duration: s.duration, easing: 'linear' },
      }));
    },
    caption(s, g) {
      return [{ type: 'text', content: s.text ?? s.title ?? '', cell: [1, 12, g.portrait ? 10 : 11, g.portrait ? 10 : 11], fontSize: g.portrait ? 46 : 42, fontWeight: 600, lineHeight: 1.3,
        box: { fill: '$bg/75', padding: [28, 14], radius: 12 }, in: { preset: 'fade-up', duration: 0.4 }, out: { preset: 'fade', duration: 0.3 } }];
    },
  };

  /* ───────────────────────────── E N G I N E ───────────────────────────── */

  const ANIMATION_KEYS = new Set(['duration', 'delay', 'easing', 'spring', 'loop', 'yoyo']);

  /**
   * Plugins hook into the engine without changing it (Orphic.use(plugin)):
   *   load(engine, c)                async, once per load (after prepare)
   *   scene(engine, scene, local)    before the elements of a scene are drawn
   *   element(engine, el, props, local)  after `animation`, may overwrite props
   *   draw(engine, el, props, t)     an element type the engine does not know ("html"): draw it, return true
   *   exact(engine, time)            async, before an exact frame (export, paused preview): get it ready
   * Everything must be a pure function of time: frame N is always the same picture.
   */
  const PLUGINS = [];

  /** Element types that take a `clip`. */
  const CLIPPABLE = new Set(['image', 'video', 'html', 'svg', 'three', 'rect', 'particles']);
  const CLIP_SHAPES = ['circle', 'ellipse', 'rounded', 'polygon', 'star', 'path', 'text'];

  /**
   * The clip of an element's box b = {x, y, w, h} as a Path2D, scaled by `size` around the centre (0 = nothing, 1 = full):
   *   "circle" · "ellipse" · "rounded" ({radius}) · {shape: "polygon", sides} or {points: [[0..1, 0..1], …]}
   *   {shape: "star", points, inner} · {shape: "path", d, viewBox: [w, h]}  (the path is fitted to the box)
   */
  function clipPath(spec, b, size = 1) {
    const cx = b.x + b.w / 2, cy = b.y + b.h / 2;
    const path = new Path2D();
    const r = (Math.min(b.w, b.h) / 2) * size;
    switch (spec.shape) {
      case 'circle':
        path.arc(cx, cy, r, 0, Math.PI * 2);
        return path;
      case 'ellipse':
        path.ellipse(cx, cy, (b.w / 2) * size, (b.h / 2) * size, 0, 0, Math.PI * 2);
        return path;
      case 'rounded': {
        const w = b.w * size, h = b.h * size;
        if (path.roundRect) path.roundRect(cx - w / 2, cy - h / 2, w, h, Number(spec.radius ?? 32) * size);
        else path.rect(cx - w / 2, cy - h / 2, w, h);
        return path;
      }
      case 'polygon': {
        if (Array.isArray(spec.points) && spec.points.length > 2) {
          spec.points.forEach(([px, py], i) => {
            const x = cx + (b.x + Number(px) * b.w - cx) * size, y = cy + (b.y + Number(py) * b.h - cy) * size;
            i ? path.lineTo(x, y) : path.moveTo(x, y);
          });
        } else {
          const n = Math.max(3, Number(spec.sides ?? 6));
          for (let i = 0; i < n; i++) {
            const a = -Math.PI / 2 + (i * Math.PI * 2) / n;
            i ? path.lineTo(cx + r * Math.cos(a), cy + r * Math.sin(a)) : path.moveTo(cx + r * Math.cos(a), cy + r * Math.sin(a));
          }
        }
        path.closePath();
        return path;
      }
      case 'star': {
        const n = Math.max(3, Number(spec.points ?? 5)) * 2, inner = Number(spec.inner ?? 0.45);
        for (let i = 0; i < n; i++) {
          const a = -Math.PI / 2 + (i * Math.PI) / (n / 2), rr = i % 2 ? r * inner : r;
          i ? path.lineTo(cx + rr * Math.cos(a), cy + rr * Math.sin(a)) : path.moveTo(cx + rr * Math.cos(a), cy + rr * Math.sin(a));
        }
        path.closePath();
        return path;
      }
      case 'path': {
        if (!spec.d) return null;
        const [vw, vh] = Array.isArray(spec.viewBox) ? spec.viewBox.map(Number) : [100, 100];
        const k = Math.min(b.w / vw, b.h / vh) * size;
        const m = new DOMMatrix().translate(cx - (vw * k) / 2, cy - (vh * k) / 2).scale(k);
        path.addPath(new Path2D(String(spec.d)), m);
        return path;
      }
      default:
        return null;
    }
  }

  class Engine {
    constructor(canvas) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d', { alpha: false });
      this.composition = null;
      this.theme = themeOf(null);
      this.themed = false;
      this.images = new Map();
      this.videos = new Map(); // element id → <video>
      this.buffers = [];
      this.guides = false;     // Studio preview: draw the safe area (never exported)
      this.scale = 1;          // preview quality: the canvas is drawn at scale × the composition size (export = 1)
      this.profile = null;     // Studio ⏱: { ms: {part: total ms}, frames } while measuring; null = no cost at all
      this.safe = null;
      this.paths = new Map();
      this.grain = [];
      this.timeline = [];
    }

    /** Load a composition: normalize it, apply theme + styles + presets, build the timeline, wait for assets. */
    async load(input) {
      this.source = normalize(input); // the document as written (sent to the server)
      const c = this.prepare(normalize(input));
      this.composition = c;
      this.canvas.width = Math.max(2, Math.round(c.width * this.scale));
      this.canvas.height = Math.max(2, Math.round(c.height * this.scale));
      MEDIA.height = c.height;

      let at = 0;
      this.timeline = c.scenes.map((scene, index) => {
        const entry = { scene, index, start: at, end: at + scene.duration };
        at += scene.duration;
        return entry;
      });

      // plugins (e.g. vessel/gsap.js) prepare their per-composition work: build timelines, load libraries
      await Promise.all([this.loadFonts(c), this.loadMedia(c), ...PLUGINS.filter((p) => p.load).map((p) => p.load(this, c))]);
      this.renderFrame(0);
      return c;
    }

    /** The render copy: theme tokens resolved, named styles merged, in/out/loop presets ready. */
    prepare(c) {
      this.themed = !!c.theme;
      this.theme = themeOf(c.theme);
      // safe area: the margin text stays inside (default on; `safe: false` turns it off)
      const portrait = c.height > c.width * 1.05;
      const safe = c.safe === false ? null : { x: portrait ? 0.07 : 0.06, y: portrait ? 0.1 : 0.08, ...(typeof c.safe === 'object' ? c.safe : {}) };
      this.safe = safe ? { x: safe.x * c.width, y: safe.y * c.height } : null;
      const styles = c.styles || {};
      c.scenes.forEach((s) => {
        const g = gridOf(c, this.safe, s.grid);
        // a template scene: its designed elements first, the scene's own elements on top
        if (s.template && TEMPLATES[s.template]) {
          const made = TEMPLATES[s.template](s, g).filter(Boolean).map((e, i) => ({ id: `${s.id}-${s.template}-${i + 1}`, start: 0, ...e }));
          s.elements = [...made, ...s.elements];
        }
        s.elements = s.elements.map((el) => {
          const names = [].concat(el.style || []);
          let e = el;
          if (names.length) e = Object.assign({}, ...names.map((n) => styles[n] || {}), el);
          if (e.animation && !Array.isArray(e.animation)) e.animation = [e.animation];
          e.animation = e.animation || [];
          e.start = Number(e.start ?? 0);
          return placed(e, g);
        });
      });
      const out = applyTokens(c, this.theme);
      out.scenes.forEach((s) => {
        s.elements.forEach((el) => {
          const fx = { in: effectOf(el.in, 'in'), out: effectOf(el.out, 'out'), loop: effectOf(el.loop, 'loop') };
          if (!fx.in && !fx.out && !fx.loop) return;
          fx.start = el.start;
          fx.end = el.duration != null ? el.start + Number(el.duration) : s.duration;
          fx.split = el.type === 'text' ? (fx.in && fx.in.split) || (fx.out && fx.out.split) || (fx.loop && fx.loop.split) : null;
          fx.mask = !!((fx.in && fx.in.def.mask) || (fx.out && fx.out.def.mask));
          el._fx = fx;
        });
      });
      return out;
    }

    /** Preview quality: 1 = full size, 0.5 = half (4× fewer pixels to draw, effects and grade included). */
    setScale(scale) {
      this.scale = Math.min(Math.max(Number(scale) || 1, 0.1), 1);
      if (!this.composition) return;
      this.canvas.width = Math.max(2, Math.round(this.composition.width * this.scale));
      this.canvas.height = Math.max(2, Math.round(this.composition.height * this.scale));
    }

    get fps() { return this.composition ? this.composition.fps : 30; }
    get duration() { return this.composition ? this.composition.duration : 0; }
    get totalFrames() { return Math.ceil(this.duration * this.fps); }

    /**
     * Fonts: `{ family, src }` files, Google Fonts by name (`fonts: ["Bebas Neue"]` or `{ google: "Inter:wght@400;800" }`),
     * the theme fonts, and every fontFamily used by a text element that is not a local font — loaded from Google Fonts
     * with the weights the composition uses. One <link> per family, so one unknown family never blocks the others.
     */
    async loadFonts(c) {
      if (!global.FontFace || !document.fonts) return;
      const families = new Map(); // family → Set of weights, or a full "Family:axis@…" spec
      const want = (family, weight) => {
        const name = String(family || '').split(',')[0].trim().replace(/^["']|["']$/g, '');
        if (!name || LOCAL_FONTS.has(name.toLowerCase())) return;
        if (!families.has(name)) families.set(name, new Set());
        if (weight) families.get(name).add(String(weight));
      };
      const specs = new Set(this.themed ? this.theme.google : []);
      const files = [];
      (c.fonts || []).forEach((f) => {
        if (f.src) return files.push(f);
        if (f.google && f.google.includes(':')) return specs.add(f.google);
        if (f.google) want(f.google);
      });
      c.scenes.forEach((s) => s.elements.forEach((e) => {
        if (e.type === 'text' && e.fontFamily) want(e.fontFamily, e.fontWeight ?? 600);
      }));
      specs.forEach((spec) => families.delete(spec.split(':')[0]));

      const link = (href) => new Promise((done) => {
        if (document.querySelector(`link[href="${href}"]`)) return done(true);
        const el = document.createElement('link');
        el.rel = 'stylesheet';
        el.href = href;
        el.onload = () => done(true);
        el.onerror = () => { el.remove(); done(false); };
        document.head.appendChild(el);
        setTimeout(() => done(false), 5000);
      });
      const enc = (v) => encodeURIComponent(v).replace(/%20/g, '+').replace(/%3A/g, ':').replace(/%40/g, '@').replace(/%3B/g, ';').replace(/%2C/g, ',');
      const css = (q) => `https://fonts.googleapis.com/css2?family=${enc(q)}&display=block`;
      const loads = [];

      const jobs = files.map(async (font) => {
        try {
          const face = new FontFace(font.family, `url(${font.src})`, font.descriptors || {});
          document.fonts.add(await face.load());
        } catch (e) {
          console.warn(`Orphic: font "${font.family}" could not load`, e);
        }
      });
      specs.forEach((spec) => jobs.push(link(css(spec)).then(() => {
        const [family, axis] = spec.split(':');
        (axis && axis.includes('@') ? axis.split('@')[1].split(';') : ['400']).forEach((w) => loads.push(document.fonts.load(`${w.split(',').pop()} 32px "${family}"`).catch(() => null)));
      })));
      families.forEach((weights, family) => jobs.push((async () => {
        const list = [...new Set(['400', ...weights])].filter((w) => /^\d{3}$/.test(w)).sort();
        // the weights asked for; when the family does not have them all, the family as it comes
        const ok = await link(css(`${family}:wght@${list.join(';')}`)) || await link(css(family));
        if (!ok) return console.warn(`Orphic: Google Fonts has no family "${family}" (or you are offline)`);
        list.forEach((w) => loads.push(document.fonts.load(`${w} 32px "${family}"`).catch(() => null)));
      })()));

      await Promise.all(jobs);
      await Promise.race([Promise.all(loads), new Promise((r) => setTimeout(r, 6000))]);
      await document.fonts.ready;
    }

    /** Images (by src) and videos (one <video> per element), through the media proxy when the server runs. */
    async loadMedia(c) {
      const images = new Set();
      const videos = [];
      c.scenes.forEach((s) => {
        s.elements.forEach((e) => {
          if (e.type === 'image' && e.src) images.add(e.src);
          if (e.type === 'video' && e.src) videos.push(e);
        });
        if (s.background && s.background.image) images.add(s.background.image);
      });
      this.videos.forEach((v) => { v.pause(); v.removeAttribute('src'); v.load(); });
      this.videos = new Map();
      const wait = (el, ok, fail, ms) => new Promise((done) => {
        const t = setTimeout(() => done(false), ms);
        el.addEventListener(ok, () => { clearTimeout(t); done(true); }, { once: true });
        el.addEventListener(fail, () => { clearTimeout(t); done(false); }, { once: true });
      });
      const loaded = this.loaded = (this.loaded || 0) + 1; // a newer load() stops the retries of this one
      const image = (src) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.src = mediaSrc(src, 'image');
        return wait(img, 'load', 'error', 45000).then((ok) => ok && img);
      };
      // an image that did not come (php -S serves one request at a time: a long video proxy makes the others wait)
      // is asked again in the background, and the frame on screen is drawn again when it arrives
      const retry = async (src, tries = 6) => {
        for (let i = 1; i <= tries && loaded === this.loaded && !this.images.has(src); i++) {
          await sleep(2000 * i);
          const img = await image(src);
          if (img && loaded === this.loaded) {
            this.images.set(src, img);
            this.renderFrame(this.shown ?? 0);
            return;
          }
        }
        if (!this.images.has(src)) console.warn(`Orphic: image "${src}" could not load`);
      };
      await Promise.all([
        ...[...images].map(async (src) => {
          if (this.images.has(src)) return;
          const img = await image(src);
          if (img) this.images.set(src, img);
          else retry(src); // not awaited: the Studio opens now, the image follows
        }),
        ...videos.map(async (e) => {
          const v = document.createElement('video');
          v.muted = true;
          v.playsInline = true;
          v.preload = 'auto';
          v.crossOrigin = 'anonymous';
          v.src = mediaSrc(e.src, 'video');
          if (await wait(v, 'loadeddata', 'error', 300000)) this.videos.set(e.id, v); // the first time, the server downloads + makes the proxy
          else console.warn(`Orphic: video "${e.src}" could not load`);
        }),
      ]);
    }

    /** The time inside the video file for an element at `local` seconds of its scene (trim, speed, loop). */
    videoTime(el, local) {
      const v = this.videos.get(el.id);
      const trim = Number(el.trim || 0);
      let t = (local - el.start) * Number(el.speed ?? 1) + trim;
      const dur = v && v.duration && Number.isFinite(v.duration) ? v.duration : 0;
      if (dur) {
        if (el.loop) {
          const span = Math.max(dur - trim, 0.05);
          t = trim + ((((t - trim) % span) + span) % span);
        }
        t = Math.min(t, dur - 0.04);
      }
      return Math.max(t, 0);
    }

    /** Video elements on screen at `time`: [element, local time] (the previous scene too during a transition). */
    visibleVideos(time) {
      if (!this.videos.size || !this.timeline.length) return [];
      const { entry, local } = this.locate(time);
      const out = [];
      const add = (scene, t) => scene.elements.forEach((el) => {
        if (el.type !== 'video' || !this.videos.has(el.id) || t < el.start) return;
        if (el.duration != null && t >= el.start + Number(el.duration)) return;
        out.push([el, t]);
      });
      add(entry.scene, local);
      const tr = entry.scene.transition;
      const prev = this.timeline[entry.index - 1];
      if (prev && tr && tr.type !== 'none' && local < tr.duration) add(prev.scene, prev.scene.duration - 1e-6);
      return out;
    }

    /** Seek every visible video to its exact frame (export, paused preview). */
    async seekVideos(time) {
      await Promise.all(this.visibleVideos(time).map(([el, local]) => {
        const v = this.videos.get(el.id);
        const target = this.videoTime(el, local);
        if (!v.paused) v.pause();
        if (Math.abs(v.currentTime - target) < 0.5 / this.fps && v.readyState >= 2) return null;
        return new Promise((done) => {
          const t = setTimeout(done, 4000);
          v.addEventListener('seeked', () => { clearTimeout(t); done(); }, { once: true });
          v.currentTime = target;
        });
      }));
    }

    /** Draw frame N exactly: videos seeked first. Use it for export and snapshots. */
    async renderExact(frame) {
      if (this.videos.size) await this.seekVideos(frame / this.fps);
      // plugins that draw asynchronously (vessel/html.js snapshots) get the exact frame ready first
      const exact = PLUGINS.filter((p) => p.exact);
      if (exact.length) await Promise.all(exact.map((p) => p.exact(this, frame / this.fps)));
      this.renderFrame(frame);
    }

    /** Real-time preview: visible videos play (re-synced when they drift), the others pause. */
    playVideos(time, playing) {
      const seen = new Set();
      if (playing) {
        for (const [el, local] of this.visibleVideos(time)) {
          const v = this.videos.get(el.id);
          seen.add(el.id);
          const target = this.videoTime(el, local);
          v.playbackRate = Number(el.speed ?? 1);
          if (Math.abs(v.currentTime - target) > 0.3) v.currentTime = target;
          if (v.paused) v.play().catch(() => {});
        }
      }
      this.videos.forEach((v, id) => { if (!seen.has(id) && !v.paused) v.pause(); });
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
      this.shown = frame; // the frame on screen, redrawn when a late image arrives
      return this.renderTime(frame / this.fps);
    }

    /** Draw the picture at `time` seconds. */
    renderTime(time) {
      if (this.profile) return this.measure('frame (total)', () => this.renderFrameAt(time), true);
      return this.renderFrameAt(time);
    }

    /**
     * Profiling (Studio Measure tab): `fn` timed — CPU time of the draw calls; with `profile.precise` the canvas
     * is flushed afterwards (a 1-pixel read waits for the GPU) so GPU time is included. Only while `engine.profile` is set.
     */
    measure(part, fn, frame = false) {
      const P = this.profile;
      if (!P) return fn();
      const t0 = performance.now();
      const out = fn();
      if (P.precise) { try { this.ctx.getImageData(0, 0, 1, 1); } catch (e) { /* tainted canvas: CPU time only */ } }
      P.ms[part] = (P.ms[part] || 0) + performance.now() - t0;
      if (frame) P.frames++;
      return out;
    }

    renderFrameAt(time) {
      const c = this.composition;
      const ctx = this.ctx;
      if (!c) return;
      ctx.setTransform(this.scale, 0, 0, this.scale, 0, 0); // composition units → device pixels
      ctx.globalAlpha = 1;
      ctx.globalCompositeOperation = 'source-over';
      ctx.filter = 'none';
      ctx.fillStyle = c.background;
      ctx.fillRect(0, 0, c.width, c.height);
      if (!this.timeline.length) return;

      const { entry, local } = this.locate(time);
      const tr = entry.scene.transition;
      if (tr && tr.type !== 'none' && tr.duration > 0 && local < tr.duration) {
        const p = easingOf(tr.easing, 'easeInOutCubic')(local / tr.duration);
        const prev = this.timeline[entry.index - 1];
        this.transition(tr.type, p,
          () => prev && this.drawScene(prev.scene, prev.scene.duration - 1e-6),
          () => this.drawScene(entry.scene, local));
      } else {
        this.drawScene(entry.scene, local);
      }
      if (this.profile) {
        this.measure('lens', () => this.drawLens({ ...(c.lens || {}), ...(entry.scene.lens || {}) }, time));
        this.measure('grade', () => this.applyGrade(gradeOf(c.grade, entry.scene.grade)));
        this.measure('overlay', () => this.drawOverlay({ ...(c.overlay || {}), ...(entry.scene.overlay || {}) }, time));
      } else {
        this.drawLens({ ...(c.lens || {}), ...(entry.scene.lens || {}) }, time);
        this.applyGrade(gradeOf(c.grade, entry.scene.grade));
        this.drawOverlay({ ...(c.overlay || {}), ...(entry.scene.overlay || {}) }, time);
      }
      if (this.guides) this.drawGuides();
    }

    /** An offscreen canvas the size of the frame (reused). */
    buffer(i, copy = true) {
      const W = this.canvas.width, H = this.canvas.height; // device pixels (preview may be scaled down)
      let b = this.buffers[i];
      if (!b) b = this.buffers[i] = document.createElement('canvas');
      if (b.width !== W || b.height !== H) { b.width = W; b.height = H; }
      const g = b.getContext('2d');
      g.setTransform(1, 0, 0, 1, 0, 0);
      g.globalAlpha = 1;
      g.globalCompositeOperation = 'source-over';
      g.filter = 'none';
      g.clearRect(0, 0, W, H);
      if (copy) g.drawImage(this.canvas, 0, 0);
      return b;
    }

    /** Color grading over the whole frame: adjustments, color washes, lifted blacks. */
    applyGrade(g) {
      if (!g) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      const f = [];
      if (Math.abs(g.brightness - 1) > 0.001) f.push(`brightness(${g.brightness})`);
      if (Math.abs(g.contrast - 1) > 0.001) f.push(`contrast(${g.contrast})`);
      if (Math.abs(g.saturation - 1) > 0.001) f.push(`saturate(${g.saturation})`);
      if (g.hue) f.push(`hue-rotate(${g.hue}deg)`);
      if (g.sepia) f.push(`sepia(${g.sepia})`);
      if (g.grayscale) f.push(`grayscale(${g.grayscale})`);
      if (f.length) {
        const b = this.buffer(0);
        ctx.filter = f.join(' ');
        ctx.drawImage(b, 0, 0);
        ctx.filter = 'none';
      }
      for (const [color, blend, alpha] of g.washes || []) {
        if (!(alpha > 0)) continue;
        ctx.globalCompositeOperation = blend || 'soft-light';
        ctx.globalAlpha = Math.min(alpha, 1);
        ctx.fillStyle = color;
        ctx.fillRect(0, 0, W, H);
      }
      if (g.fade > 0) {
        const v = Math.round(Math.min(g.fade, 0.5) * 255);
        ctx.globalCompositeOperation = 'lighten';
        ctx.globalAlpha = 1;
        ctx.fillStyle = `rgb(${v},${v},${v})`;
        ctx.fillRect(0, 0, W, H);
      }
      ctx.restore();
    }

    /**
     * Lens effects over the frame: bloom (glow of the bright parts), aberration (red/blue fringes, px),
     * flare (a light source with an anamorphic streak) and leak (warm light leaking in from the edges).
     */
    drawLens(L, time) {
      if (!L || !Object.keys(L).length) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height, k = H / 1080;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      if (L.bloom > 0) {
        // blurred at a quarter of the size (cheap), then laid back over the frame with "screen"
        const w = Math.max(1, Math.round(W / 4)), h = Math.max(1, Math.round(H / 4));
        const small = this.bloomBuffer || (this.bloomBuffer = document.createElement('canvas'));
        if (small.width !== w || small.height !== h) { small.width = w; small.height = h; }
        const g = small.getContext('2d');
        g.clearRect(0, 0, w, h);
        g.filter = `blur(${Math.max(1, Math.round(5 * k))}px) brightness(1.25)`;
        g.drawImage(this.canvas, 0, 0, w, h);
        g.filter = 'none';
        ctx.globalCompositeOperation = 'screen';
        ctx.globalAlpha = clamp01(+L.bloom) * 0.65;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(small, 0, 0, W, H);
      }
      if (L.aberration > 0) {
        const a = Math.max(1, Number(L.aberration) * k);
        const red = this.buffer(1), blue = this.buffer(2);
        for (const [buf, color] of [[red, '#ff0000'], [blue, '#0000ff']]) {
          const g = buf.getContext('2d');
          g.globalCompositeOperation = 'multiply';
          g.fillStyle = color;
          g.fillRect(0, 0, W, H);
        }
        ctx.globalAlpha = 1;
        ctx.globalCompositeOperation = 'multiply';
        ctx.fillStyle = '#00ff00';
        ctx.fillRect(0, 0, W, H);
        ctx.globalCompositeOperation = 'lighter';
        ctx.drawImage(red, a, 0);
        ctx.drawImage(blue, -a, 0);
      }
      if (L.leak > 0) {
        const amount = clamp01(+L.leak);
        ctx.globalCompositeOperation = 'screen';
        [['#ff6a2b', 0.08, 0.22, 0.23, 0], ['#ffc46b', 0.92, 0.75, 0.19, 2.1], ['#ff3d77', 0.15, 0.9, 0.15, 4.2]].forEach(([color, fx, fy, sp, ph]) => {
          const c = parseColor(color);
          const x = W * (fx + 0.12 * Math.sin(time * sp + ph)), y = H * (fy + 0.12 * Math.cos(time * sp * 0.8 + ph));
          const r = Math.max(W, H) * (0.45 + 0.1 * Math.sin(time * 0.31 + ph));
          const g = ctx.createRadialGradient(x, y, 0, x, y, r);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 0.75 * amount]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.globalAlpha = 1;
          ctx.fillStyle = g;
          ctx.fillRect(0, 0, W, H);
        });
      }
      if (L.flare) {
        const o = typeof L.flare === 'object' ? L.flare : { amount: Number(L.flare) };
        const amount = clamp01(o.amount ?? 1);
        const px = (v, size, def) => (v == null ? def : typeof v === 'string' && v.endsWith('%') ? (parseFloat(v) / 100) * size : Number(v));
        const x = px(o.x, W, W * 0.78) + 20 * k * Math.sin(time * 0.4), y = px(o.y, H, H * 0.22) + 10 * k * Math.cos(time * 0.3);
        const c = parseColor(o.color || '#a8d8ff') || [168, 216, 255, 1];
        ctx.globalCompositeOperation = 'screen';
        ctx.globalAlpha = 1;
        const glow = ctx.createRadialGradient(x, y, 0, x, y, 260 * k);
        glow.addColorStop(0, rgba([255, 255, 255, 0.9 * amount]));
        glow.addColorStop(0.15, rgba([c[0], c[1], c[2], 0.45 * amount]));
        glow.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = glow;
        ctx.fillRect(x - 260 * k, y - 260 * k, 520 * k, 520 * k);
        const streak = ctx.createLinearGradient(0, y, W, y);
        const sx = x / W;
        streak.addColorStop(0, rgba([c[0], c[1], c[2], 0]));
        streak.addColorStop(Math.min(Math.max(sx, 0.01), 0.99), rgba([c[0], c[1], c[2], 0.55 * amount]));
        streak.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = streak;
        ctx.fillRect(0, y - 3 * k, W, 6 * k);
        // ghosts along the line through the centre
        [0.35, 0.6, 1.25, 1.55].forEach((t, i) => {
          const gx = x + (W / 2 - x) * t * 1.2, gy = y + (H / 2 - y) * t * 1.2, r = (30 + i * 22) * k;
          const g = ctx.createRadialGradient(gx, gy, 0, gx, gy, r);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 0.12 * amount]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.fillStyle = g;
          ctx.fillRect(gx - r, gy - r, 2 * r, 2 * r);
        });
      }
      ctx.restore();
    }

    /** Studio preview only: the safe area (dashed) and the centre lines. */
    drawGuides() {
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height, sc = this.scale;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.strokeStyle = 'rgba(93,166,224,.85)';
      ctx.lineWidth = Math.max(1, H / 540);
      ctx.setLineDash([12 * H / 1080, 8 * H / 1080]);
      if (this.safe) ctx.strokeRect(this.safe.x * sc, this.safe.y * sc, W - 2 * this.safe.x * sc, H - 2 * this.safe.y * sc);
      ctx.strokeStyle = 'rgba(93,166,224,.35)';
      ctx.beginPath();
      ctx.moveTo(W / 2, 0); ctx.lineTo(W / 2, H);
      ctx.moveTo(0, H / 2); ctx.lineTo(W, H / 2);
      ctx.stroke();
      ctx.restore();
    }

    /** Scene transitions: how the scene comes in over the previous one (p = 0 → 1). */
    transition(type, p, prev, next) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      const layer = (fn, setup) => { ctx.save(); setup(); fn(); ctx.restore(); };
      const slide = (dx, dy) => {
        layer(prev, () => ctx.translate(-dx * p * W, -dy * p * H));
        layer(next, () => ctx.translate(dx * (1 - p) * W, dy * (1 - p) * H));
      };
      switch (type) {
        case 'slide-left': return slide(1, 0);
        case 'slide-right': return slide(-1, 0);
        case 'slide-up': return slide(0, 1);
        case 'slide-down': return slide(0, -1);
        case 'zoom':
          prev();
          return layer(next, () => {
            const s = 1.25 - 0.25 * p;
            ctx.globalAlpha = p;
            ctx.translate(W / 2, H / 2); ctx.scale(s, s); ctx.translate(-W / 2, -H / 2);
          });
        case 'zoom-out':
          next();
          return layer(prev, () => {
            const s = 1 + 0.35 * p;
            ctx.globalAlpha = 1 - p;
            ctx.translate(W / 2, H / 2); ctx.scale(s, s); ctx.translate(-W / 2, -H / 2);
          });
        case 'wipe-left': case 'wipe-right': case 'wipe-up': case 'wipe-down': {
          prev();
          const r = {
            'wipe-right': [0, 0, W * p, H], 'wipe-left': [W * (1 - p), 0, W * p, H],
            'wipe-down': [0, 0, W, H * p], 'wipe-up': [0, H * (1 - p), W, H * p],
          }[type];
          return layer(next, () => { ctx.beginPath(); ctx.rect(...r); ctx.clip(); });
        }
        case 'circle':
          prev();
          return layer(next, () => { ctx.beginPath(); ctx.arc(W / 2, H / 2, Math.hypot(W, H) / 2 * p, 0, Math.PI * 2); ctx.clip(); });
        case 'blur':
          layer(prev, () => { ctx.filter = `blur(${p * 40 * this.scale}px)`; });
          return layer(next, () => { ctx.globalAlpha = p; ctx.filter = `blur(${(1 - p) * 40 * this.scale}px)`; });
        case 'flash': case 'dip':
          (p < 0.5 ? prev : next)();
          ctx.save();
          ctx.globalAlpha = 1 - Math.abs(2 * p - 1);
          ctx.fillStyle = type === 'flash' ? '#ffffff' : '#000000';
          ctx.fillRect(0, 0, W, H);
          return ctx.restore();
        case 'fade':
        default:
          prev();
          return layer(next, () => { ctx.globalAlpha = p; });
      }
    }

    drawScene(scene, local) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      ctx.save();
      this.applyCamera(scene.camera, local, scene.duration);
      if (this.profile) {
        // the same work as below, each part timed (Studio ⏱)
        this.measure('background', () => this.paintBackground(scene.background, W, H, local));
        this.measure('gsap (scene timelines)', () => { for (const p of PLUGINS) if (p.scene) p.scene(this, scene, local); });
        for (const el of scene.elements) {
          if (local < el.start) continue;
          if (el.duration != null && local >= el.start + el.duration) continue;
          const name = `${el.type} · ${el.id}`;
          const props = this.measure(`values (anim + gsap) · ${el.id}`, () => this.evaluate(el, local));
          this.measure(name, () => { ctx.save(); this.drawElement(el, props, local); ctx.restore(); });
        }
        ctx.restore();
        return;
      }
      this.paintBackground(scene.background, W, H, local);
      for (const p of PLUGINS) if (p.scene) p.scene(this, scene, local);
      for (const el of scene.elements) {
        if (local < el.start) continue;
        if (el.duration != null && local >= el.start + el.duration) continue;
        const props = this.evaluate(el, local);
        ctx.save();
        this.drawElement(el, props, local);
        ctx.restore();
      }
      ctx.restore();
    }

    /** Scene camera: zoom / pan / rotate the whole scene over its duration (Ken Burns), plus shake. */
    applyCamera(cam, local, duration) {
      if (!cam) return;
      const frame = this.composition, { width: W, height: H } = frame;
      const e = easingOf(cam.easing, 'easeInOutSine')(clamp01(local / (cam.duration ?? duration)));
      const val = (v, prop, def) => (v == null ? def : Array.isArray(v) ? Number(keyframes(prop, v, e, frame)) : Number(resolve(prop, v, frame)));
      const zoom = val(cam.zoom, 'scale', 1);
      let x = val(cam.x, 'x', 0), y = val(cam.y, 'y', 0);
      const rot = val(cam.rotation, 'rotation', 0);
      if (cam.shake) {
        const a = Number(cam.shake) * (H / 1080);
        x += a * Math.sin(local * 21.7) * Math.sin(local * 7.3 + 1.1);
        y += a * Math.sin(local * 17.3 + 2.4) * Math.sin(local * 5.1);
      }
      this.ctx.translate(W / 2 + x, H / 2 + y);
      if (rot) this.ctx.rotate((rot * Math.PI) / 180);
      this.ctx.scale(zoom, zoom);
      this.ctx.translate(-W / 2, -H / 2);
    }

    /** A CSS color, or `{ gradient: [...], angle }` / `{ radial: [...] }`, laid over the box (x, y, w, h). */
    paintOf(spec, x, y, w, h) {
      if (!spec || typeof spec === 'string') return spec;
      const ctx = this.ctx;
      // stops spread evenly, or at their own position: ["#5DE0B7 15%", "#5DA6E0 85%"] (like CSS)
      const stops = (g, list) => {
        list.forEach((color, i) => {
          const at = typeof color === 'string' ? color.match(/^(.*\S)\s+(-?\d+(?:\.\d+)?)%$/) : null;
          const pos = at ? +at[2] / 100 : i / Math.max(list.length - 1, 1);
          try { g.addColorStop(Math.min(Math.max(pos, 0), 1), at ? at[1] : color); } catch (e) { /* a color the canvas cannot read */ }
        });
        return g;
      };
      if (Array.isArray(spec.gradient) && spec.gradient.length) {
        const a = ((spec.angle ?? 90) - 90) * (Math.PI / 180);
        const cx = x + w / 2, cy = y + h / 2;
        const r = Math.abs(w * Math.cos(a)) / 2 + Math.abs(h * Math.sin(a)) / 2;
        return stops(ctx.createLinearGradient(cx - Math.cos(a) * r, cy - Math.sin(a) * r, cx + Math.cos(a) * r, cy + Math.sin(a) * r), spec.gradient);
      }
      if (Array.isArray(spec.radial) && spec.radial.length) {
        const at = spec.at || ['50%', '50%'];
        const px = (v, size) => (typeof v === 'string' && v.endsWith('%') ? (parseFloat(v) / 100) * size : Number(v));
        const cx = x + px(at[0], w), cy = y + px(at[1], h);
        const r = Math.max(w, h) * (spec.size ?? 0.75);
        return stops(ctx.createRadialGradient(cx, cy, 0, cx, cy, r), spec.radial);
      }
      return spec.color ?? '#ffffff';
    }

    paintBackground(bg, W, H, t = 0) {
      if (!bg) return;
      const ctx = this.ctx;
      if (typeof bg === 'string') {
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);
        return;
      }
      if (Array.isArray(bg.gradient) && bg.gradient.length) {
        ctx.fillStyle = this.paintOf({ gradient: bg.gradient, angle: (bg.angle ?? 180) + (bg.spin ?? 0) * t }, 0, 0, W, H);
        ctx.fillRect(0, 0, W, H);
      } else if (Array.isArray(bg.radial) && bg.radial.length) {
        ctx.fillStyle = this.paintOf(bg, 0, 0, W, H);
        ctx.fillRect(0, 0, W, H);
      } else if (bg.color || bg.base) {
        ctx.fillStyle = bg.color || bg.base;
        ctx.fillRect(0, 0, W, H);
      }
      if (Array.isArray(bg.blobs)) this.paintBlobs(bg, W, H, t);
      if (bg.image && this.images.has(bg.image)) {
        this.drawImageFit(this.images.get(bg.image), 0, 0, W, H, bg.fit || 'cover');
      }
      if (bg.grid) this.paintGrid(bg.grid, W, H, t, false);
      if (bg.dots) this.paintGrid(bg.dots, W, H, t, true);
    }

    /** Soft colour blobs drifting slowly: a moving "mesh gradient". */
    paintBlobs(bg, W, H, t) {
      const ctx = this.ctx, speed = bg.speed ?? 1, size = bg.size ?? 0.55;
      ctx.save();
      bg.blobs.forEach((color, i) => {
        const c = parseColor(color);
        if (!c) return;
        const cx = W * (0.5 + 0.38 * Math.sin(t * 0.21 * speed * (1 + i * 0.37) + i * 2.1));
        const cy = H * (0.5 + 0.36 * Math.cos(t * 0.17 * speed * (1 + i * 0.29) + i * 1.3));
        const r = Math.max(W, H) * size * (0.85 + 0.15 * Math.sin(t * 0.3 * speed + i));
        const g = ctx.createRadialGradient(cx, cy, 0, cx, cy, r);
        g.addColorStop(0, rgba([c[0], c[1], c[2], c[3] * (bg.opacity ?? 0.85)]));
        g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      });
      ctx.restore();
    }

    /** Grid lines or dots over the background; `{ size, color, width | radius, move: [dx, dy] px/s }`. */
    paintGrid(spec, W, H, t, dots) {
      const ctx = this.ctx, k = H / 1080;
      const o = typeof spec === 'object' ? spec : {};
      const size = (o.size ?? (dots ? 40 : 80)) * k;
      const move = o.move || [0, 0];
      const ox = wrap(move[0] * k * t, size), oy = wrap(move[1] * k * t, size);
      ctx.save();
      ctx.fillStyle = ctx.strokeStyle = o.color ?? 'rgba(255,255,255,0.07)';
      ctx.lineWidth = (o.width ?? 1) * k;
      ctx.beginPath();
      if (dots) {
        const r = (o.radius ?? 2) * k;
        for (let x = ox - size; x <= W + size; x += size) {
          for (let y = oy - size; y <= H + size; y += size) { ctx.moveTo(x + r, y); ctx.arc(x, y, r, 0, Math.PI * 2); }
        }
        ctx.fill();
      } else {
        for (let x = ox; x <= W; x += size) { ctx.moveTo(x, 0); ctx.lineTo(x, H); }
        for (let y = oy; y <= H; y += size) { ctx.moveTo(0, y); ctx.lineTo(W, y); }
        ctx.stroke();
      }
      ctx.restore();
    }

    /** Film look over the whole frame: vignette, grain, scanlines, tint, letterbox. */
    drawOverlay(o, time) {
      if (!o || !Object.keys(o).length) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.filter = 'none';
      if (o.tint) {
        ctx.fillStyle = o.tint;
        ctx.fillRect(0, 0, W, H);
      }
      if (o.vignette) {
        const d = Math.hypot(W, H) / 2;
        const g = ctx.createRadialGradient(W / 2, H / 2, d * 0.35, W / 2, H / 2, d);
        g.addColorStop(0, 'rgba(0,0,0,0)');
        g.addColorStop(1, `rgba(0,0,0,${clamp01(+o.vignette)})`);
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      }
      if (o.scanlines) {
        if (!this.scan) {
          this.scan = document.createElement('canvas');
          this.scan.width = 1; this.scan.height = 4;
          const s = this.scan.getContext('2d');
          s.fillStyle = '#000'; s.fillRect(0, 0, 1, 2);
        }
        ctx.globalAlpha = clamp01(+o.scanlines);
        ctx.fillStyle = ctx.createPattern(this.scan, 'repeat');
        ctx.fillRect(0, 0, W, H);
        ctx.globalAlpha = 1;
      }
      if (o.grain) {
        const tile = this.grainTile(Math.floor(time * this.fps) % 6);
        ctx.globalCompositeOperation = 'overlay';
        ctx.globalAlpha = clamp01(+o.grain);
        ctx.fillStyle = ctx.createPattern(tile, 'repeat');
        ctx.fillRect(0, 0, W, H);
        ctx.globalCompositeOperation = 'source-over';
        ctx.globalAlpha = 1;
      }
      if (o.letterbox) {
        const bar = H * Math.min(+o.letterbox, 0.4);
        ctx.fillStyle = '#000';
        ctx.fillRect(0, 0, W, bar);
        ctx.fillRect(0, H - bar, W, bar);
      }
      ctx.restore();
    }

    grainTile(i) {
      if (!this.grain[i]) {
        const tile = document.createElement('canvas');
        tile.width = tile.height = 192;
        const g = tile.getContext('2d');
        const img = g.createImageData(192, 192);
        const r = randoms(97, i);
        for (let p = 0; p < img.data.length; p += 4) {
          const v = Math.floor(r() * 255);
          img.data[p] = img.data[p + 1] = img.data[p + 2] = v;
          img.data[p + 3] = 255;
        }
        g.putImageData(img, 0, 0);
        this.grain[i] = tile;
      }
      return this.grain[i];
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
        const linear = duration > 0 ? clamp01(t / duration) : 1;
        const eased = anim.easing === 'spring' ? spring(Math.max(t, 0), anim.spring) : easingOf(anim.easing)(linear);

        for (const prop of Object.keys(anim)) {
          if (ANIMATION_KEYS.has(prop) || !Array.isArray(anim[prop])) continue;
          // an animation that has not started yet does not undo one that already played
          if (!started && driven.has(prop)) continue;
          props[prop] = keyframes(prop, anim[prop], eased, frame);
          driven.add(prop);
        }
      }
      // plugins write the values they drive (vessel/gsap.js: the element's GSAP timeline at `local`)
      for (const p of PLUGINS) if (p.element) p.element(this, el, props, local);
      return props;
    }

    /**
     * The combined in/out/loop offsets at time t for unit i of n (a letter, word or line of a split
     * text; otherwise the whole element, i = 0 of 1). `box` gives the size for relative moves.
     */
    effectAt(fx, t, i, n, box) {
      const d = { ...IDENTITY };
      const k = this.composition.height / 1080;
      const apply = (f, e) => {
        const def = f.def;
        for (const key of TRACKS) {
          if (!def[key]) continue;
          const v = numAt(def[key], e);
          switch (key) {
            case 'opacity': case 'scale': case 'scaleX': case 'scaleY': d[key] *= v; break;
            case 'rotation': case 'blur': d[key] += v * (key === 'blur' ? k : 1); break;
            case 'dx': d.dx += def.relative ? (v / 100) * box().w : v * k * f.amount; break;
            case 'dy': d.dy += def.relative ? (v / 100) * box().h : v * k * f.amount; break;
            case 'reveal': d.reveal = Math.min(d.reveal, v); d.dir = def.dir || 'right'; break;
            case 'typed': d.typed = Math.min(d.typed, v); break;
          }
        }
      };
      let inEnd = fx.start;
      if (fx.in) {
        const f = fx.in;
        const begin = fx.start + f.delay + i * f.stagger;
        inEnd = fx.start + f.delay + f.duration + (n - 1) * f.stagger;
        apply(f, f.ease(f.duration > 0 ? clamp01((t - begin) / f.duration) : t >= begin ? 1 : 0));
      }
      if (fx.out) {
        const f = fx.out;
        const begin = fx.end - f.delay - f.duration - (n - 1 - i) * f.stagger;
        if (t >= begin) apply(f, 1 - f.ease(f.duration > 0 ? clamp01((t - begin) / f.duration) : 1));
      }
      if (fx.loop && fx.loop.duration > 0) {
        const f = fx.loop;
        const begin = inEnd + f.delay + i * f.stagger;
        if (t > begin) apply(f, f.ease(((t - begin) / f.duration) % 1));
      }
      return d;
    }

    drawElement(el, p, t) {
      const ctx = this.ctx;
      const fx = el._fx;
      const split = fx && fx.split;
      let box = null;
      const boxOf = () => box || (box = this.bounds(el, p, t) || { x: 0, y: 0, w: 0, h: 0 });
      const d = fx && !split ? this.effectAt(fx, t, 0, 1, boxOf) : IDENTITY;

      ctx.globalAlpha *= clamp01((p.opacity ?? 1) * d.opacity);
      if (ctx.globalAlpha <= 0.001) return;
      const blur = (Number(p.blur) || 0) + d.blur;
      const sc = this.scale; // filter and shadow lengths are device pixels
      if (blur > 0.05) ctx.filter = `blur(${blur * sc}px)`;
      if (p.shadow) {
        ctx.shadowColor = p.shadow.color ?? 'rgba(0,0,0,.5)';
        ctx.shadowBlur = (p.shadow.blur ?? 20) * sc;
        ctx.shadowOffsetX = (p.shadow.x ?? 0) * sc;
        ctx.shadowOffsetY = (p.shadow.y ?? 0) * sc;
      }
      if (p.glow) {
        const g = typeof p.glow === 'object' ? p.glow : { blur: Number(p.glow) };
        const own = [p.color, p.fill, p.stroke].find((v) => typeof v === 'string' && v !== 'none');
        ctx.shadowColor = g.color ?? own ?? this.theme.colors.primary;
        ctx.shadowBlur = (g.blur ?? 24) * sc;
        ctx.shadowOffsetX = ctx.shadowOffsetY = 0;
      }

      if (el.type === 'line' || el.type === 'particles') {
        if (d.dx || d.dy) ctx.translate(d.dx, d.dy);
        return el.type === 'line' ? this.drawLine(p) : this.drawParticles(p, t);
      }

      if (el.type === 'text') this.keepSafe(el, p, t);
      ctx.translate(Number(p.x ?? 0), Number(p.y ?? 0));
      if (p.rotation) ctx.rotate((p.rotation * Math.PI) / 180);
      const s = p.scale ?? 1;
      if (s !== 1 || p.scaleX != null || p.scaleY != null) ctx.scale(s * (p.scaleX ?? 1), s * (p.scaleY ?? 1));

      if (!split && (fx && fx.mask || d.reveal < 1)) this.clipBox(boxOf(), fx && fx.mask ? 1 : d.reveal, d.dir, !!(fx && fx.mask));
      this.applyDelta(d);

      // clip: the element seen through a shape (circle, polygon, star, path, rounded box) or inside the letters of a text
      if (p.clip && CLIPPABLE.has(el.type)) {
        const b = this.bounds(el, p, t);
        const spec = typeof p.clip === 'string' ? { shape: p.clip } : p.clip;
        const size = Math.max(0, Number(p.clipSize ?? spec.size ?? 1));
        if (b && spec.shape === 'text') return this.drawThroughText(el, p, t, d, spec, b, size);
        const path = b && clipPath(spec, b, size);
        if (path) ctx.clip(path);
      }
      return this.drawShape(el, p, t, d);
    }

    /** The element itself, at the origin of its box (transforms, effects and clip already set). */
    drawShape(el, p, t, d) {
      switch (el.type) {
        case 'text': return this.drawText(el, p, t, d);
        case 'rect': return this.drawRect(p);
        case 'circle': return this.drawCircle(p);
        case 'polygon': return this.drawPolygon(p, false);
        case 'star': return this.drawPolygon(p, true);
        case 'path': return this.drawPath(p);
        case 'image': return this.drawImage(p);
        case 'video': return this.drawVideo(el, p);
        default:
          // element types that live in a plugin (vessel/html.js "html", svg.js "svg", three.js "three"): the first one that draws it wins
          for (const plugin of PLUGINS) if (plugin.draw && plugin.draw(this, el, p, t)) return undefined;
      }
      return undefined;
    }

    /**
     * clip: { shape: "text", text, fontSize, fontWeight, fontFamily } — the element is drawn into a buffer of its box,
     * kept only where the letters are (destination-in), then put on the frame.
     */
    drawThroughText(el, p, t, d, spec, b, size) {
      const sc = this.scale;
      const W = Math.max(1, Math.ceil(b.w * sc)), H = Math.max(1, Math.ceil(b.h * sc));
      const off = this.textClip || (this.textClip = document.createElement('canvas'));
      if (off.width !== W || off.height !== H) { off.width = W; off.height = H; } else off.getContext('2d').clearRect(0, 0, W, H);
      const octx = off.getContext('2d');
      octx.setTransform(sc, 0, 0, sc, -b.x * sc, -b.y * sc);
      const main = this.ctx;
      this.ctx = octx;
      try { this.drawShape(el, p, t, d); } finally { this.ctx = main; }
      octx.setTransform(sc, 0, 0, sc, -b.x * sc, -b.y * sc);
      octx.globalCompositeOperation = 'destination-in';
      octx.globalAlpha = 1;
      octx.filter = 'none';
      octx.shadowColor = 'transparent';
      const family = spec.fontFamily ? `"${String(spec.fontFamily).replace(/"/g, '')}", sans-serif` : this.theme.fonts.display;
      const fs = Number(spec.fontSize ?? b.h * 0.8) * size;
      octx.font = `${spec.fontWeight ?? 900} ${fs}px ${family}`;
      octx.textAlign = 'center';
      octx.textBaseline = 'middle';
      octx.fillStyle = '#000';
      if (spec.letterSpacing != null && 'letterSpacing' in octx) octx.letterSpacing = `${Number(spec.letterSpacing)}px`;
      octx.fillText(String(spec.text ?? ''), b.x + b.w / 2, b.y + b.h / 2, b.w);
      octx.globalCompositeOperation = 'source-over';
      if ('letterSpacing' in octx) octx.letterSpacing = '0px';
      main.drawImage(off, b.x, b.y, b.w, b.h);
      return undefined;
    }

    /** Move a text back inside the safe area when its box crosses the margin (not while x/y are animated). */
    keepSafe(el, p, t) {
      if (!this.safe || p.safe === false || p.anchor === 'top-left') return;
      if (el.animation.some((a) => a.x || a.y)) return;
      if (el._motion && (el._motion.keys.has('x') || el._motion.keys.has('y'))) return; // moved by GSAP (vessel/gsap.js)
      const { width: W, height: H } = this.composition;
      const { box } = this.textLayout(p, t);
      const s = Number(p.scale ?? 1);
      const x = Number(p.x ?? 0), y = Number(p.y ?? 0);
      const left = x + box.x * s, right = left + box.w * s, top = y + box.y * s, bottom = top + box.h * s;
      const { x: mx, y: my } = this.safe;
      if (box.w * s <= W - 2 * mx) {
        if (left < mx) p.x = x + (mx - left);
        else if (right > W - mx) p.x = x - (right - (W - mx));
      }
      if (box.h * s <= H - 2 * my) {
        if (top < my) p.y = y + (my - top);
        else if (bottom > H - my) p.y = y - (bottom - (H - my));
      }
    }

    applyDelta(d) {
      const ctx = this.ctx;
      if (d.dx || d.dy) ctx.translate(d.dx, d.dy);
      if (d.rotation) ctx.rotate((d.rotation * Math.PI) / 180);
      if (d.scale !== 1 || d.scaleX !== 1 || d.scaleY !== 1) ctx.scale(d.scale * d.scaleX, d.scale * d.scaleY);
    }

    /** Clip to a box: a mask (padded, whole box) or a wipe showing `r` of it in direction `dir`. */
    clipBox(b, r, dir, mask) {
      const ctx = this.ctx;
      let { x, y, w, h } = b;
      if (mask) { x -= w * 0.08; w *= 1.16; y -= h * 0.06; h *= 1.12; }
      const rect = { right: [x, y, w * r, h], left: [x + w * (1 - r), y, w * r, h], down: [x, y, w, h * r], up: [x, y + h * (1 - r), w, h * r] }[dir] || [x, y, w * r, h];
      ctx.beginPath();
      ctx.rect(...rect);
      ctx.clip();
    }

    /** Elements are centred on (x, y) unless anchor is "top-left". */
    box(p, w, h) {
      return p.anchor === 'top-left' ? [0, 0] : [-w / 2, -h / 2];
    }

    /** The local box of an element (after its own x/y/rotation/scale), for masks, wipes and gradients. */
    bounds(el, p, t) {
      switch (el.type) {
        case 'rect': case 'image': case 'video': case 'html': case 'svg': case 'three': {
          const img = el.type === 'image' ? this.images.get(p.src) : null;
          const v = el.type === 'video' ? this.videos.get(el.id) : null;
          const w = Number(p.width ?? (img ? img.naturalWidth : v ? v.videoWidth : 100)), h = Number(p.height ?? (img ? img.naturalHeight : v ? v.videoHeight : 100));
          const [x, y] = this.box(p, w, h);
          return { x, y, w, h };
        }
        case 'circle': case 'polygon': case 'star': {
          const r = Math.max(Number(p.radius ?? 50), 0);
          return p.anchor === 'top-left' ? { x: 0, y: 0, w: 2 * r, h: 2 * r } : { x: -r, y: -r, w: 2 * r, h: 2 * r };
        }
        case 'text': return this.textLayout(p, t).box;
        case 'path': {
          const g = this.pathGeometry(p);
          return g ? { x: g.ox, y: g.oy, w: g.w, h: g.h } : null;
        }
        default: return null;
      }
    }

    /* ── text ── */

    textOf(p, t) {
      const c = p.counter;
      if (!c || typeof c !== 'object') return String(p.content ?? '');
      const pr = clamp01((t - (p.start ?? 0) - (c.delay ?? 0)) / (c.duration ?? 1.5));
      const from = Number(c.from ?? 0), to = Number(c.to ?? 100);
      const value = from + (to - from) * easingOf(c.easing, 'easeOutCubic')(pr);
      const decimals = Math.max(0, Math.min(6, c.decimals ?? 0));
      const [int, frac] = Math.abs(value).toFixed(decimals).split('.');
      const grouped = int.replace(/\B(?=(\d{3})+(?!\d))/g, c.separator ?? ',');
      return `${c.prefix ?? ''}${value < 0 ? '-' : ''}${grouped}${frac ? (c.decimal ?? '.') + frac : ''}${c.suffix ?? ''}`;
    }

    /** Set the font and lay the text out: lines, line height, start x of each line and the box. */
    textLayout(p, t) {
      const ctx = this.ctx;
      let size = Number(p.fontSize ?? 64);
      const weight = p.fontWeight ?? 600;
      const family = p.fontFamily ?? (this.themed ? (Number(weight) >= 700 ? this.theme.fonts.display : this.theme.fonts.body) : SYSTEM_FONT);
      const setFont = () => {
        ctx.font = `${p.fontStyle ?? 'normal'} ${weight} ${size}px ${family}`;
        if ('letterSpacing' in ctx) ctx.letterSpacing = `${(p.letterSpacing ?? 0) * (size / Number(p.fontSize ?? 64))}px`;
      };
      setFont();
      ctx.textAlign = 'left';
      ctx.textBaseline = 'middle';
      let text = this.textOf(p, t);
      if (p.transform === 'uppercase') text = text.toUpperCase();
      if (p.transform === 'lowercase') text = text.toLowerCase();
      // inside the safe area a text wraps at its width, and shrinks when one word is still too wide
      const safeWidth = this.safe && p.safe !== false ? this.composition.width - 2 * this.safe.x : null;
      const maxWidth = p.maxWidth ? Math.min(Number(p.maxWidth), safeWidth ?? Infinity) : safeWidth;
      const measure = () => this.wrap(text, maxWidth).map((line) => ({ text: line, width: ctx.measureText(line).width }));
      let lines = measure();
      const widest = Math.max(0, ...lines.map((l) => l.width));
      if (maxWidth && widest > maxWidth * 1.001) {
        size = Math.max(8, size * (maxWidth / widest));
        setFont();
        lines = measure();
      }
      const lh = size * (p.lineHeight ?? 1.2);
      const top = p.anchor === 'top-left' ? lh / 2 : -((lines.length - 1) * lh) / 2;
      const align = p.align ?? 'center';
      const startOf = (w) => (align === 'center' ? -w / 2 : align === 'right' ? -w : 0);
      lines.forEach((l, i) => { l.x = startOf(l.width); l.y = top + i * lh; });
      const maxW = Math.max(0, ...lines.map((l) => l.width));
      const box = { x: startOf(maxW), y: top - lh / 2, w: maxW, h: lines.length * lh };
      return { lines, lh, size, box };
    }

    drawText(el, p, t, d) {
      const ctx = this.ctx;
      const L = this.textLayout(p, t);
      const fx = el._fx;
      const { box } = L;

      if (p.box) {
        const b = typeof p.box === 'object' ? p.box : { fill: p.box };
        const pad = [].concat(b.padding ?? [L.size * 0.45, L.size * 0.22]);
        const px = Number(pad[0]), py = Number(pad[1] ?? pad[0]);
        const bx = box.x - px, by = box.y - py, bw = box.w + 2 * px, bh = box.h + 2 * py;
        ctx.save();
        ctx.beginPath();
        if (ctx.roundRect) ctx.roundRect(bx, by, bw, bh, Number(b.radius ?? Math.min(bh / 2, L.size * 0.3)));
        else ctx.rect(bx, by, bw, bh);
        ctx.fillStyle = this.paintOf(b.fill ?? this.theme.colors.surface, bx, by, bw, bh);
        ctx.fill();
        if (b.stroke) { ctx.shadowColor = 'transparent'; ctx.lineWidth = Number(b.strokeWidth ?? 2); ctx.strokeStyle = b.stroke; ctx.stroke(); }
        ctx.restore();
      }

      const color = p.color ?? (this.themed ? this.theme.colors.text : '#ffffff');
      const paint = (ox = 0, oy = 0) => this.paintOf(color, box.x - ox, box.y - oy, box.w, box.h);
      const ink = (str, x, y) => {
        if (p.stroke) {
          ctx.save();
          ctx.shadowColor = 'transparent';
          ctx.lineWidth = Number(p.strokeWidth ?? 2);
          ctx.strokeStyle = p.stroke;
          ctx.lineJoin = 'round';
          ctx.strokeText(str, x, y);
          ctx.restore();
        }
        if (p.fill !== 'none') ctx.fillText(str, x, y);
      };

      if (!fx || !fx.split) {
        ctx.fillStyle = paint();
        const total = L.lines.reduce((sum, l) => sum + [...l.text].length, 0);
        let left = d.typed < 1 ? Math.floor(total * d.typed) : Infinity;
        let caret = null;
        for (const l of L.lines) {
          if (left <= 0) break;
          const chars = [...l.text];
          const shown = left >= chars.length ? l.text : chars.slice(0, left).join('');
          left -= chars.length;
          ink(shown, l.x, l.y);
          caret = { x: l.x + ctx.measureText(shown).width, y: l.y };
        }
        if (d.typed < 1 && d.typed > 0 && caret) {
          ctx.fillRect(caret.x + L.size * 0.06, caret.y - L.size * 0.45, Math.max(2, L.size * 0.07), L.size * 0.9);
        }
        return;
      }

      // split text: every letter / word / line gets its own in/out/loop, with a stagger
      const units = [];
      L.lines.forEach((l) => {
        if (fx.split === 'line') return units.push({ text: l.text, x: l.x, y: l.y, w: l.width });
        const re = fx.split === 'word' ? /\S+/gu : /\S/gu;
        let m;
        while ((m = re.exec(l.text))) {
          units.push({ text: m[0], x: l.x + ctx.measureText(l.text.slice(0, m.index)).width, y: l.y, w: ctx.measureText(m[0]).width });
        }
      });
      const n = units.length;
      const base = ctx.globalAlpha;
      units.forEach((u, i) => {
        const ub = { x: u.x, y: u.y - L.lh / 2, w: u.w, h: L.lh };
        const ud = this.effectAt(fx, t, i, n, () => ub);
        if (ud.opacity <= 0.001 || ud.typed <= 0) return;
        ctx.save();
        ctx.globalAlpha = base * clamp01(ud.opacity);
        if (ud.blur > 0.05) ctx.filter = `blur(${((Number(p.blur) || 0) + ud.blur) * this.scale}px)`;
        if (fx.mask || ud.reveal < 1) this.clipBox(ub, fx.mask ? 1 : ud.reveal, ud.dir, fx.mask);
        const cx = u.x + u.w / 2;
        ctx.translate(cx, u.y);
        this.applyDelta(ud);
        ctx.fillStyle = paint(cx, u.y);
        ink(u.text, -u.w / 2, 0);
        ctx.restore();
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

    /* ── shapes ── */

    drawRect(p) {
      const ctx = this.ctx;
      const w = Number(p.width ?? 100), h = Number(p.height ?? 100);
      const [x, y] = this.box(p, w, h);
      ctx.beginPath();
      if (p.radius && ctx.roundRect) ctx.roundRect(x, y, w, h, Number(p.radius));
      else ctx.rect(x, y, w, h);
      this.paint(p, '#ffffff', { x, y, w, h });
    }

    drawCircle(p) {
      const ctx = this.ctx;
      const r = Math.max(Number(p.radius ?? 50), 0);
      const c = p.anchor === 'top-left' ? r : 0;
      ctx.beginPath();
      const sweep = clamp01(p.progress ?? 1) * Math.PI * 2;
      ctx.arc(c, c, r, -Math.PI / 2, -Math.PI / 2 + sweep);
      if (sweep < Math.PI * 2 && p.fill && p.fill !== 'none') { ctx.lineTo(c, c); ctx.closePath(); }
      this.paint(p, '#ffffff', { x: c - r, y: c - r, w: 2 * r, h: 2 * r });
    }

    /** Regular polygon (`sides`) or star (`points`, `innerRadius`), pointing up. */
    drawPolygon(p, star) {
      const ctx = this.ctx;
      const r = Math.max(Number(p.radius ?? 50), 0);
      const c = p.anchor === 'top-left' ? r : 0;
      const count = star ? Math.max(2, Math.round(p.points ?? 5)) * 2 : Math.max(3, Math.round(p.sides ?? 6));
      const inner = Number(p.innerRadius ?? r * 0.45);
      ctx.beginPath();
      for (let i = 0; i < count; i++) {
        const a = -Math.PI / 2 + (i / count) * Math.PI * 2;
        const rr = star && i % 2 ? inner : r;
        ctx[i ? 'lineTo' : 'moveTo'](c + Math.cos(a) * rr, c + Math.sin(a) * rr);
      }
      ctx.closePath();
      ctx.lineJoin = 'round';
      this.paint(p, '#ffffff', { x: c - r, y: c - r, w: 2 * r, h: 2 * r });
    }

    /** SVG path data: bounding box and length (measured once with a hidden <svg>). */
    pathInfo(d) {
      if (this.paths.has(d)) return this.paths.get(d);
      let info = null;
      try {
        const NS = 'http://www.w3.org/2000/svg';
        if (!this.svg) {
          this.svg = document.createElementNS(NS, 'svg');
          this.svg.setAttribute('style', 'position:absolute;width:0;height:0;overflow:hidden;visibility:hidden');
          document.body.appendChild(this.svg);
        }
        const el = document.createElementNS(NS, 'path');
        el.setAttribute('d', d);
        this.svg.appendChild(el);
        const b = el.getBBox();
        info = { path: new Path2D(d), x: b.x, y: b.y, w: b.width || 1, h: b.height || 1, length: el.getTotalLength() };
        el.remove();
      } catch (e) {
        console.warn('Orphic: path could not be read', e);
      }
      this.paths.set(d, info);
      return info;
    }

    /** Scale + offset of a path so it fits width/height and is centred (or top-left). */
    pathGeometry(p) {
      const info = p.d ? this.pathInfo(String(p.d)) : null;
      if (!info) return null;
      const sx = p.width != null ? Number(p.width) / info.w : p.height != null ? Number(p.height) / info.h : 1;
      const sy = p.height != null ? Number(p.height) / info.h : sx;
      const w = info.w * sx, h = info.h * sy;
      const [ox, oy] = this.box(p, w, h);
      return { info, sx, sy, w, h, ox, oy };
    }

    drawPath(p) {
      const g = this.pathGeometry(p);
      if (!g) return;
      const ctx = this.ctx, { info, sx, sy } = g;
      ctx.translate(g.ox, g.oy);
      ctx.scale(sx, sy);
      ctx.translate(-info.x, -info.y);
      const fill = p.fill ?? (p.stroke ? 'none' : '#ffffff');
      if (fill !== 'none') {
        ctx.fillStyle = this.paintOf(fill, info.x, info.y, info.w, info.h);
        ctx.fill(info.path);
      }
      if (p.stroke) {
        const progress = clamp01(p.progress ?? 1);
        ctx.shadowColor = p.glow ? ctx.shadowColor : 'transparent';
        ctx.lineWidth = Number(p.strokeWidth ?? 4) / ((sx + sy) / 2);
        ctx.lineCap = p.lineCap ?? 'round';
        ctx.lineJoin = 'round';
        if (progress < 1) ctx.setLineDash([info.length * progress, info.length + 1]);
        ctx.strokeStyle = this.paintOf(p.stroke, info.x, info.y, info.w, info.h);
        if (progress > 0) ctx.stroke(info.path);
      }
    }

    drawLine(p) {
      const ctx = this.ctx;
      const x1 = Number(p.x ?? 0), y1 = Number(p.y ?? 0);
      const progress = clamp01(p.progress ?? 1);
      const x2 = x1 + (Number(p.x2 ?? x1) - x1) * progress;
      const y2 = y1 + (Number(p.y2 ?? y1) - y1) * progress;
      ctx.beginPath();
      ctx.moveTo(x1, y1);
      ctx.lineTo(x2, y2);
      ctx.lineCap = p.lineCap ?? 'round';
      ctx.lineWidth = Number(p.strokeWidth ?? 4);
      ctx.strokeStyle = this.paintOf(p.stroke ?? '#ffffff', Math.min(x1, x2), Math.min(y1, y2), Math.abs(x2 - x1) || 1, Math.abs(y2 - y1) || 1);
      ctx.stroke();
    }

    /**
     * Particles, deterministic (seeded): modes float (drift up), snow (fall), sparkle (twinkle in place),
     * bokeh (big soft lights), stars (still, twinkling). Region = width × height around (x, y), else the frame.
     */
    drawParticles(p, t) {
      const ctx = this.ctx, { width: W, height: H } = this.composition, k = H / 1080;
      const rw = p.width != null ? Number(p.width) : W, rh = p.height != null ? Number(p.height) : H;
      const rx = p.width != null ? Number(p.x ?? W / 2) - rw / 2 : 0, ry = p.height != null ? Number(p.y ?? H / 2) - rh / 2 : 0;
      const mode = p.mode ?? 'float';
      const count = Math.min(Math.max(Math.round(p.count ?? (mode === 'bokeh' ? 18 : 70)), 0), 2000);
      const colors = [].concat(p.colors ?? p.fill ?? p.color ?? (this.themed ? this.theme.colors.text : '#ffffff'));
      const size = [].concat(p.size ?? (mode === 'bokeh' ? [40, 120] : mode === 'stars' ? [1, 3] : [2, 6]));
      const smin = Number(size[0]), smax = Number(size[1] ?? size[0]);
      const speed = Number(p.speed ?? (mode === 'bokeh' ? 20 : mode === 'snow' ? 60 : 40)) * k;
      const seed = Math.round(p.seed ?? 7);
      ctx.globalCompositeOperation = p.blend ?? (mode === 'sparkle' || mode === 'bokeh' ? 'lighter' : 'source-over');
      const base = ctx.globalAlpha;
      ctx.save();
      ctx.beginPath();
      ctx.rect(rx, ry, rw, rh);
      ctx.clip();
      for (let i = 0; i < count; i++) {
        const r = randoms(seed, i);
        const bx = r(), by = r(), bs = r(), ph = r() * Math.PI * 2, sf = 0.5 + r(), ci = Math.floor(r() * colors.length);
        const s = (smin + (smax - smin) * bs) * k;
        let x, y, a;
        switch (mode) {
          case 'snow':
            y = wrap(by * (rh + 2 * s) + t * speed * sf, rh + 2 * s) - s;
            x = bx * rw + Math.sin(t * 0.8 * sf + ph) * 22 * k;
            a = 0.45 + 0.55 * bs;
            break;
          case 'sparkle': case 'stars':
            x = bx * rw; y = by * rh;
            a = mode === 'stars' ? 0.35 + 0.65 * Math.abs(Math.sin(t * sf * 1.4 + ph)) : Math.pow(Math.max(0, Math.sin(t * (1.2 + sf * 2) + ph)), 4);
            break;
          case 'bokeh':
            x = wrap(bx * rw + Math.sin(t * 0.25 * sf + ph) * 70 * k + t * speed * (sf - 1), rw + 2 * s) - s;
            y = wrap(by * (rh + 2 * s) - t * speed * 0.6 * sf, rh + 2 * s) - s;
            a = 0.1 + 0.22 * bs;
            break;
          default: // float
            y = wrap(by * (rh + 2 * s) - t * speed * sf, rh + 2 * s) - s;
            x = bx * rw + Math.sin(t * 0.6 * sf + ph) * 26 * k;
            a = 0.3 + 0.6 * (0.5 + 0.5 * Math.sin(t * 1.3 * sf + ph));
        }
        if (a <= 0.003) continue;
        x += rx; y += ry;
        ctx.globalAlpha = base * a * (p.particleOpacity ?? 1);
        const color = colors[ci];
        if (mode === 'bokeh') {
          const c = parseColor(color) || [255, 255, 255, 1];
          const g = ctx.createRadialGradient(x, y, 0, x, y, s);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 1]));
          g.addColorStop(0.55, rgba([c[0], c[1], c[2], 0.6]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.fillStyle = g;
        } else {
          ctx.fillStyle = color;
        }
        ctx.beginPath();
        if (mode === 'sparkle') {
          const L = s * 2.2;
          ctx.moveTo(x, y - L); ctx.quadraticCurveTo(x, y, x + L, y); ctx.quadraticCurveTo(x, y, x, y + L);
          ctx.quadraticCurveTo(x, y, x - L, y); ctx.quadraticCurveTo(x, y, x, y - L);
        } else {
          ctx.arc(x, y, s, 0, Math.PI * 2);
        }
        ctx.fill();
      }
      ctx.restore();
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

    drawVideo(el, p) {
      const v = this.videos.get(el.id);
      const w = Number(p.width ?? (v ? v.videoWidth : this.composition.width));
      const h = Number(p.height ?? (v ? v.videoHeight : this.composition.height));
      const [x, y] = this.box(p, w, h);
      const ctx = this.ctx;
      if (p.radius && ctx.roundRect) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, Number(p.radius));
        ctx.clip();
      }
      if (!v || v.readyState < 2) {
        ctx.fillStyle = 'rgba(255,255,255,.06)';
        ctx.fillRect(x, y, w, h);
        return;
      }
      this.drawImageFit(v, x, y, w, h, p.fit || 'cover');
    }

    drawImageFit(img, x, y, w, h, fit) {
      const iw = img.naturalWidth || img.videoWidth, ih = img.naturalHeight || img.videoHeight;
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

    /** Fill and stroke the current path; fill / stroke may be gradients laid over `b`. */
    paint(p, fallback, b) {
      const ctx = this.ctx;
      if (p.fill !== 'none') {
        ctx.fillStyle = this.paintOf(p.fill ?? (this.themed ? this.theme.colors.primary : fallback), b.x, b.y, b.w, b.h);
        ctx.fill();
      }
      if (p.stroke) {
        if (!p.glow) ctx.shadowColor = 'transparent';
        ctx.lineWidth = Number(p.strokeWidth ?? 2);
        ctx.strokeStyle = this.paintOf(p.stroke, b.x, b.y, b.w, b.h);
        ctx.stroke();
      }
    }
  }

  /* ───────────────────────────── P L A Y E R ───────────────────────────── */

  /** Real-time playback of an Engine, with the audio tracks played alongside. */
  /* Preview audio through Howler.js (Web Audio: the sound is scheduled on the audio thread, so it stays smooth
   * while the page is busy, and its position comes from the audio clock — no re-seek because currentTime lagged).
   * jsDelivr, version locked, loaded once by script tag on first use (like GSAP); <audio> elements are the fallback.
   * Preview only: the export is mixed by FFmpeg (and the WebM recorder by its own Web Audio graph). */
  const Sound = {
    src: 'https://cdn.jsdelivr.net/npm/howler@2.2.4/dist/howler.min.js',
    loading: null,
    load() {
      if (global.Howl) return Promise.resolve(global.Howl);
      if (typeof document === 'undefined') return Promise.resolve(null);
      Sound.loading = Sound.loading || new Promise((done) => {
        const tag = document.createElement('script');
        tag.src = Sound.src;
        tag.async = true;
        tag.onload = () => done(global.Howl || null);
        tag.onerror = () => {
          console.warn(`Orphic: Howler.js could not be loaded from ${Sound.src} — preview audio uses <audio> elements`);
          done(null);
        };
        document.head.appendChild(tag);
      });
      return Sound.loading;
    },
  };

  class Player {
    constructor(engine) {
      this.engine = engine;
      this.frame = 0;
      this.playing = false;
      this.loop = true;
      this.listeners = new Set();
      this.audio = [];
      this.raf = null;
      // once Howler is there, rebuild the tracks with it (only while stopped: never cut a playing preview)
      Sound.load().then((Howl) => { if (Howl && this.engine.composition && !this.playing) this.prepareAudio(); });
    }

    onFrame(fn) { this.listeners.add(fn); return () => this.listeners.delete(fn); }

    emit() { this.listeners.forEach((fn) => fn(this.frame, this)); }

    /** Prepare the audio elements of the loaded composition (preview only; export mixes with FFmpeg). */
    prepareAudio() {
      // stop the old tracks now; unload them only after the new ones exist, so Howler keeps the decoded
      // buffer of a file that stays (no download + decode again on every Apply)
      const old = this.audio;
      old.forEach((a) => { if (a.howl) a.howl.stop(); else a.el.pause(); });
      const c = this.engine.composition;
      this.spoken = new Set();
      this.starts = null;
      this.spans = c ? narrationSpans(c) : [];
      const Howl = global.Howl;
      this.audio = (c ? audioTracks(c) : []).map((track) => {
        if (Howl) {
          // the media proxy URL has no extension: tell Howler the format from the original src
          const ext = (String(track.src).split(/[?#]/)[0].match(/\.([a-z0-9]+)$/i) || [])[1];
          const howl = new Howl({
            src: [mediaSrc(track.src, 'audio')], format: [ext ? ext.toLowerCase() : 'mp3'],
            html5: false, preload: true, loop: !!track.loop, volume: clamp01(track.volume ?? 1),
          });
          return { track, howl, id: null };
        }
        const el = new Audio(mediaSrc(track.src, 'audio'));
        el.preload = 'auto';
        el.loop = !!track.loop;
        el.volume = clamp01(track.volume ?? 1);
        return { track, el };
      });
      old.forEach((a) => { if (a.howl) a.howl.unload(); });
    }

    /** Voices with text but no file yet (scene narrations and timeline voices): speak them live with the browser voice (preview only). */
    liveNarration(time, play) {
      const c = this.engine.composition;
      if (!play || !global.speechSynthesis || !c) return;
      const { entry, local } = this.engine.locate(time);
      const n = entry && entry.scene.narration;
      if (n && !n.src && String(n.text || '').trim() && !this.spoken.has(entry.index)) {
        const v = voiceOf(n, c.narrator);
        if (local >= v.delay && local < v.delay + 0.5) {
          this.spoken.add(entry.index);
          Narrator.speak(v).catch(() => {});
        }
      }
      if (!(c.voices || []).length) return;
      const starts = this.starts || (this.starts = sceneStarts(c));
      for (const voice of c.voices) {
        const key = `v:${voice.id}`;
        if (voice.src || !String(voice.text || '').trim() || this.spoken.has(key)) continue;
        const at = timeAt(voice, starts);
        if (time >= at && time < at + 0.5) {
          this.spoken.add(key);
          Narrator.speak(voiceOf(voice, c.narrator)).catch(() => {});
        }
      }
    }

    syncAudio(time, play) {
      this.liveNarration(time, play);
      for (const a of this.audio) {
        const { track } = a;
        if (a.howl) { this.syncHowl(a, time, play); continue; }
        const el = a.el;
        let at = time - track.start + (track.trim ?? 0);
        if (track.loop && el.duration > 0) at %= el.duration;
        // a track with an end (video sound, a sound cut after its duration) stops there
        if (play && at >= 0 && (track.end == null || time < track.end) && (Number.isNaN(el.duration) || at < el.duration)) {
          el.volume = clamp01(this.levelAt(track, time));
          if (Math.abs(el.currentTime - at) > 0.25) el.currentTime = at;
          if (el.paused) el.play().catch(() => {});
        } else if (!el.paused) {
          el.pause();
        }
      }
      if (!play) Narrator.stop();
    }

    /** One Howler track: start it at the right offset, re-seek only on a real drift (audio clock), fades/ducking. */
    syncHowl(a, time, play) {
      const { track, howl } = a;
      const dur = howl.duration(); // 0 until loaded
      let at = time - track.start + (track.trim ?? 0);
      if (track.loop && dur > 0) at %= dur;
      const inside = play && at >= 0 && (track.end == null || time < track.end) && (!(dur > 0) || at < dur);
      if (!inside) {
        if (a.id != null && howl.playing(a.id)) howl.pause(a.id);
        return;
      }
      if (howl.state() !== 'loaded') return; // it starts on a later tick, at the right offset
      if (a.id == null || !howl.playing(a.id)) {
        a.id = howl.play(a.id == null ? undefined : a.id);
        howl.seek(at, a.id);
      } else if (Math.abs(Number(howl.seek(a.id)) - at) > 0.3) {
        howl.seek(at, a.id);
      }
      howl.volume(clamp01(this.levelAt(track, time)), a.id);
    }

    /** Track volume at a time: fades and ducking under the narration. */
    levelAt(track, time) {
      const total = this.engine.duration;
      let v = track.volume ?? 1;
      if (track.fadeIn) v *= clamp01((time - track.start) / track.fadeIn);
      if (track.fadeOut) v *= clamp01((Math.min(track.end ?? total, total) - time) / track.fadeOut); // same as Render::command
      if (track.duck != null && track.duck < 1) v *= duckAt(time, this.spans || [], Number(track.duck));
      return v;
    }

    seek(frame) {
      const total = this.engine.totalFrames;
      this.frame = Math.min(Math.max(Math.round(frame), 0), Math.max(total - 1, 0));
      this.engine.renderFrame(this.frame);
      if (!this.playing && this.engine.videos.size) {
        const at = this.frame;
        this.engine.renderExact(at).then(() => { if (!this.playing && this.frame === at) this.emit(); });
      }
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
          this.audio.forEach((a) => { if (a.el) a.el.currentTime = 0; }); // Howler tracks re-seek in syncAudio
          this.spoken = new Set();
          Narrator.stop();
        }
        this.engine.playVideos(frame / this.engine.fps, true);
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
      this.engine.playVideos(0, false);
      if (this.engine.videos.size) this.engine.renderExact(this.frame);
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

  /** Export never shows the Studio guides. */
  async function withoutGuides(engine, run) {
    const guides = engine.guides, scale = engine.scale;
    engine.guides = false;
    engine.setScale(1); // export is always full size
    const profile = engine.profile;
    engine.profile = null; // never measure (and flush) during an export
    engine.playVideos(0, false);
    try { return await run(); } finally { engine.guides = guides; engine.setScale(scale); engine.profile = profile; }
  }

  const Exporter = {
    /**
     * Deterministic export: draw every frame, send it to the render API, let FFmpeg encode.
     * onProgress({ phase, frame, total, ratio })
     */
    async server(engine, options = {}) {
      return withoutGuides(engine, () => this.serverRun(engine, options));
    },

    async serverRun(engine, { format = 'mp4', base = '', onProgress = () => {}, signal, concurrency = 3 } = {}) {
      const total = engine.totalFrames;
      onProgress({ phase: 'start', frame: 0, total, ratio: 0 });
      const job = await api(base, 'render/start', { composition: engine.source || engine.composition, format });

      // one frame: upload as raw PNG bytes, retried — a lost frame must never pass silently
      const upload = async (frame, blob) => {
        for (let attempt = 1; ; attempt++) {
          try {
            const res = await fetch(`${base}api/render/frame?job=${encodeURIComponent(job.job)}&index=${frame}`, {
              method: 'POST', headers: { 'Content-Type': blob.type || 'image/png' }, body: blob, signal,
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || json.error || !(json.data && json.data.saved)) throw new Error((json.error && json.error.message) || `HTTP ${res.status}`);
            return;
          } catch (e) {
            if (e.name === 'AbortError' || attempt >= 4) throw new Error(`Frame ${frame} could not be sent: ${e.message}`);
            await sleep(400 * attempt);
          }
        }
      };

      const inflight = new Set();
      let sent = 0, failure = null;
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) throw new DOMException('Export cancelled', 'AbortError');
        if (failure) throw failure;
        await engine.renderExact(frame);
        const blob = await canvasBlob(engine.canvas, 'image/png'); // the bitmap is copied now
        const task = upload(frame, blob).then(() => {
          sent++;
          onProgress({ phase: 'frames', frame: sent, total, ratio: (sent / total) * 0.9 });
        }, (e) => { failure = failure || e; });
        inflight.add(task);
        task.finally(() => inflight.delete(task));
        if (inflight.size >= concurrency) await Promise.race(inflight);
      }
      await Promise.all(inflight);
      if (failure) throw failure;

      onProgress({ phase: 'encode', frame: total, total, ratio: 0.92 });
      const done = await api(base, 'render/finish', { job: job.job, format });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { ...done, url: `${base}${done.url}` };
    },

    /**
     * Browser-only export (no server): records the canvas in real time with MediaRecorder,
     * with the music and narration mixed in through Web Audio. WebM (VP9/VP8 + Opus).
     * Faithful timing needs the tab to stay in the foreground.
     */
    async browser(engine, options = {}) {
      return withoutGuides(engine, () => this.browserRun(engine, options));
    },

    async browserRun(engine, { onProgress = () => {}, signal, bitrate = 12_000_000 } = {}) {
      if (!global.MediaRecorder || !engine.canvas.captureStream) throw new Error('MediaRecorder is not supported in this browser');
      const c = engine.composition;
      const fps = engine.fps, total = engine.totalFrames, duration = engine.duration;
      const stream = engine.canvas.captureStream(0);
      const track = stream.getVideoTracks()[0];

      // audio: decode every track, play it into a MediaStream that is recorded with the canvas
      const tracks = audioTracks(c);
      let ac = null, sources = [];
      if (tracks.length && (global.AudioContext || global.webkitAudioContext)) {
        onProgress({ phase: 'audio', frame: 0, total, ratio: 0 });
        ac = new (global.AudioContext || global.webkitAudioContext)();
        await ac.resume();
        const dest = ac.createMediaStreamDestination();
        const buffers = await Promise.all(tracks.map(async (t) => {
          try { return await ac.decodeAudioData(await (await fetch(mediaSrc(t.src, 'audio'))).arrayBuffer()); } catch (e) {
            console.warn(`Orphic: audio "${t.src}" could not load`, e);
            return null;
          }
        }));
        dest.stream.getAudioTracks().forEach((a) => stream.addTrack(a));
        sources = tracks.map((t, i) => ({ t, buffer: buffers[i], dest })).filter((x) => x.buffer);
      }

      const types = ac
        ? ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm']
        : ['video/webm;codecs=vp9', 'video/webm;codecs=vp8', 'video/webm'];
      const mime = types.find((m) => MediaRecorder.isTypeSupported(m));
      const recorder = new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: bitrate, audioBitsPerSecond: 160_000 });
      const chunks = [];
      recorder.ondataavailable = (e) => e.data.size && chunks.push(e.data);
      const stopped = new Promise((done) => { recorder.onstop = done; });

      await engine.renderExact(0);
      recorder.start();
      const origin = performance.now();
      if (ac) {
        const t0 = ac.currentTime;
        const spans = narrationSpans(c);
        for (const { t, buffer, dest } of sources) {
          const src = ac.createBufferSource();
          src.buffer = buffer;
          src.loop = !!t.loop;
          const gain = ac.createGain();
          // volume curve sampled every 50 ms: fades + ducking, the same as the preview and FFmpeg
          const steps = Math.ceil(duration / 0.05) + 1;
          const curve = new Float32Array(steps);
          const level = Player.prototype.levelAt.bind({ engine, spans });
          for (let i = 0; i < steps; i++) curve[i] = Math.max(0, level(t, Math.max(i * 0.05, t.start)));
          gain.gain.setValueCurveAtTime(curve, t0, duration);
          src.connect(gain).connect(dest);
          src.start(t0 + (t.start ?? 0), t.trim ?? 0);
          src.stop(t0 + Math.min(t.end ?? duration, duration));
        }
      }
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) { recorder.stop(); if (ac) ac.close(); throw new DOMException('Export cancelled', 'AbortError'); }
        await engine.renderExact(frame);
        track.requestFrame ? track.requestFrame() : null;
        onProgress({ phase: 'frames', frame: frame + 1, total, ratio: (frame + 1) / total });
        const wait = origin + ((frame + 1) * 1000) / fps - performance.now();
        if (wait > 0) await new Promise((r) => setTimeout(r, wait));
      }
      recorder.stop();
      await stopped;
      if (ac) ac.close();
      const blob = new Blob(chunks, { type: 'video/webm' });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { blob, url: URL.createObjectURL(blob), bytes: blob.size, format: 'webm', audio: sources.length };
    },

    /** One frame as a PNG blob. */
    async snapshot(engine, frame) {
      return withoutGuides(engine, async () => {
        await engine.renderExact(frame);
        return canvasBlob(engine.canvas, 'image/png');
      });
    },
  };

  /* ───────────────────────────── P U B L I C ───────────────────────────── */

  const Orphic = {
    version: '1.0.0',
    schema: SCHEMA,
    Easing,
    easingOf,
    spring,
    FORMATS,
    TEMPLATES,
    PLACES,
    GRADES,
    MEDIA,
    mediaSrc,
    THEMES,
    PRESETS,
    LOOPS,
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
    narrationSpans,
    videoTracks,
    soundTracks,
    audioTracks,
    sceneStarts,
    timeAt,
    api,
    resolve,
    parseColor,
    rgba,
    COLOR_PROPS,
    /** Add an engine plugin (see PLUGINS); returns it. */
    use(plugin) {
      if (plugin && !PLUGINS.includes(plugin)) PLUGINS.push(plugin);
      return plugin;
    },
    /** Orphic.create(composition, canvas?) → a loaded Engine (the README's entry point). */
    async create(composition, canvas = document.createElement('canvas')) {
      const engine = new Engine(canvas);
      await engine.load(composition);
      return engine;
    },
  };

  global.Orphic = Orphic;
})(typeof window !== 'undefined' ? window : globalThis);
