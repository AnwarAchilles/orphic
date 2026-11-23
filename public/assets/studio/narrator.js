/*
 * C I N E V A — Narrator
 * Write the voice-over of a composition scene by scene, choose the voice, and generate
 * the voice files in the browser. ExuraJS modules: picker · voice · summary.
 * The scene cards are plain DOM, so typing never re-renders a textarea.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const WORDS_PER_SECOND = 2.5;

  const N = {
    raw: null,        // the composition as stored (narrations as objects)
    dirty: false,
    status: [],       // per scene: 'none' | 'pending' | 'ready'
    audio: null,      // the <audio> playing a voice file
  };

  const api = (route, body, method) => Cineva.api('', route, body, method);
  const normalized = () => Cineva.normalize(N.raw);
  const narratorOf = () => normalized().narrator;

  /* ─────────────────────────── load / save ─────────────────────────── */

  async function open(id) {
    if (N.dirty && !confirm('Discard the unsaved changes?')) {
      picker.paint();
      return;
    }
    const c = await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET');
    delete c.schema;
    delete c.duration;
    c.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = c;
    setDirty(false);
    history.replaceState(null, '', `?composition=${encodeURIComponent(c.id)}`);
    $('#tab-studio').href = `./?composition=${encodeURIComponent(c.id)}`;
    $('#tab-music').href = `music?composition=${encodeURIComponent(c.id)}`;
    picker.paint();
    voice.show();
    cards();
    await refresh();
  }

  async function save() {
    // empty narrations are dropped, so the JSON stays clean
    N.raw.scenes.forEach((s) => {
      if (s.narration && !String(s.narration.text || '').trim()) delete s.narration;
    });
    const saved = await api('composition', N.raw);
    delete saved.schema;
    delete saved.duration;
    saved.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = saved;
    setDirty(false);
    await refresh();
    return saved;
  }

  function setDirty(on) {
    N.dirty = on;
    $('#dirty').textContent = on ? '· unsaved' : '';
  }

  /** Recompute every scene status (hash of text + voice settings against the stored file). */
  async function refresh() {
    const c = normalized();
    N.status = await Promise.all(c.scenes.map(async (s) => {
      const n = s.narration;
      if (!n || !String(n.text || '').trim()) return 'none';
      const hash = await Cineva.narrationHash(Cineva.voiceOf(n, c.narrator));
      return n.src && n.hash === hash ? 'ready' : 'pending';
    }));
    c.scenes.forEach((_, i) => paintCard(i));
    summary.paint();
  }

  /* ─────────────────────────── scene cards ─────────────────────────── */

  function cards() {
    const list = $('#scene-list');
    list.innerHTML = N.raw.scenes.map((s, i) => `
      <article class="scene-card" data-index="${i}">
        <header>
          <span class="scene-no">${i + 1}</span>
          <b>${esc(s.id || `scene-${i + 1}`)}</b>
          <span class="muted small">${Number(s.duration ?? 3)} s</span>
          <span class="chip" data-chip></span>
        </header>
        <textarea rows="3" placeholder="What the narrator says in this scene…" data-text>${esc(s.narration ? s.narration.text || '' : '')}</textarea>
        <footer>
          <div class="fit"><div class="fit-bar" data-bar></div></div>
          <span class="muted small" data-fit></span>
          <div class="actions">
            <button button="sm" data-play title="Play the voice (live when not generated yet)">▶ Play</button>
            <button button="sm" data-generate title="Make the voice of this scene">Generate</button>
          </div>
        </footer>
      </article>`).join('') || '<p class="muted">This composition has no scenes.</p>';

    list.querySelectorAll('.scene-card').forEach((card) => {
      const i = Number(card.dataset.index);
      $('[data-text]', card).addEventListener('input', (e) => setText(i, e.target.value));
      $('[data-play]', card).addEventListener('click', () => play(i));
      $('[data-generate]', card).addEventListener('click', () => generate([i]));
    });
  }

  let refreshTimer = null;
  function setText(i, text) {
    const scene = N.raw.scenes[i];
    const old = scene.narration || {};
    if ((old.text || '') === text) return;
    // a new text needs a new voice: drop the file reference, keep the scene's own voice settings
    const { src, hash, length, lead, ...rest } = old;
    scene.narration = { ...rest, text };
    setDirty(true);
    paintCard(i);
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(refresh, 250);
  }

  function paintCard(i) {
    const card = $(`.scene-card[data-index="${i}"]`);
    if (!card) return;
    const c = normalized();
    const scene = c.scenes[i];
    const n = scene.narration;
    const text = n ? String(n.text || '').trim() : '';
    const v = n ? Cineva.voiceOf(n, c.narrator) : Cineva.voiceOf({ text: '' }, c.narrator);
    const words = text ? text.split(/\s+/).length : 0;
    const status = N.status[i] || 'none';
    const seconds = status === 'ready' && n.length ? n.length : words / WORDS_PER_SECOND / (v.rate || 1);
    const room = Math.max(scene.duration - v.delay, 0.1);
    const ratio = seconds / room;

    const chip = $('[data-chip]', card);
    chip.className = `chip ${status}`;
    chip.textContent = { none: 'no narration', pending: 'needs voice', ready: `voice ${n && n.length ? `${n.length}s` : 'ready'}` }[status];

    const bar = $('[data-bar]', card);
    bar.style.width = `${Math.min(ratio, 1) * 100}%`;
    bar.classList.toggle('over', ratio > 1);
    $('[data-fit]', card).textContent = words
      ? `${words} words · ${status === 'ready' ? '' : '~'}${seconds.toFixed(1)}s of ${room.toFixed(1)}s${ratio > 1 ? ' — too long, shorten it or lengthen the scene' : ''}`
      : '';
    $('[data-generate]', card).disabled = !text;
    $('[data-generate]', card).textContent = v.engine === 'edge' ? 'Generate' : '● Record';
    $('[data-play]', card).disabled = !text;
  }

  async function play(i) {
    stopPlaying();
    const c = normalized();
    const n = c.scenes[i].narration;
    if (!n) return;
    if (N.status[i] === 'ready') {
      N.audio = new Audio(n.src);
      N.audio.volume = Cineva.voiceOf(n, c.narrator).volume;
      N.audio.play().catch((e) => summary.say(esc(e.message), 'warn'));
    } else if (Cineva.voiceOf(n, c.narrator).engine === 'edge') {
      const v = Cineva.voiceOf(n, c.narrator);
      summary.say('Making a sample…');
      Cineva.Narrator.preview(v)
        .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
        .catch((e) => summary.say(esc(e.message), 'warn'));
    } else {
      Cineva.Narrator.speak(Cineva.voiceOf(n, c.narrator)).catch((e) => summary.say(esc(e.message), 'warn'));
    }
  }

  function stopPlaying() {
    if (N.audio) N.audio.pause();
    Cineva.Narrator.stop();
  }

  /** Generate voices: `only` = scene indexes, or every scene that needs one. */
  async function generate(only = null) {
    if (summary.state.get('busy') === '1') return;
    stopPlaying();
    summary.state.set('busy', '1');
    try {
      if (N.dirty) await save();
      const c = N.raw;
      c.narrator = narratorOf();
      const out = await Cineva.Narrator.generate(c, {
        only,
        onProgress: ({ phase, done, total, scene, index }) => {
          if (phase === 'voice') {
            summary.say(normalized().narrator.engine === 'edge'
              ? `Making the voices — <b>${esc(scene)}</b>…`
              : `Recording ${done + 1} / ${total} — <b>${esc(scene)}</b>… stay on this tab and keep it quiet.`);
            const chip = $(`.scene-card[data-index="${index}"] [data-chip]`);
            if (chip) { chip.className = 'chip busy'; chip.textContent = 'working…'; }
          }
        },
      });
      await save();
      const warn = (Cineva.Narrator.warnings || []).map((w) => `<br><span class="warn">${esc(w)}</span>`).join('');
      summary.say((out.generated ? `<span class="ok">Made ${out.generated} voice(s) and saved.</span>` : '<span class="ok">All voices are up to date.</span>') + warn);
    } catch (e) {
      summary.say(e.name === 'NotAllowedError' ? 'Sharing was cancelled — choose this tab and tick "Share tab audio".' : esc(e.message), 'warn');
      await refresh();
    } finally {
      summary.state.set('busy', '0');
    summary.state.set('action', 'Generate');
    }
  }

  /* ───────────────────────────── modules ───────────────────────────── */

  Exura.module(function picker() {
    picker.state.set('select', '<select disabled><option>…</option></select>');
    picker.effect(() => picker.render(), ['select']);
    picker.list = [];

    picker.paint = () => {
      const current = N.raw && N.raw.id;
      picker.state.set('select', `<select aria-label="Composition" onchange="picker.open(this.value)">${
        picker.list.map((c) => `<option value="${esc(c.id)}"${c.id === current ? ' selected' : ''}>${esc(c.title || c.id)}</option>`).join('')}</select>`);
    };
    picker.open = (id) => open(id).catch((e) => summary.say(esc(e.message), 'warn'));
  });

  Exura.module(function voice() {
    ['engine', 'engineNote', 'lang', 'voice'].forEach((k) => voice.state.set(k, ''));
    ['rate', 'pitch', 'volume', 'delay'].forEach((k) => voice.state.set(k, 1));
    voice.effect(() => voice.render());

    const LANGS = [['id-ID', 'Indonesian'], ['jv-ID', 'Javanese'], ['su-ID', 'Sundanese'], ['ms-MY', 'Malay'], ['en-US', 'English (US)'], ['en-GB', 'English (UK)']];
    const select = (key, options, current) => `<select onchange="voice.set('${key}', this.value)">${
      options.map(([value, label]) => `<option value="${esc(value)}"${value === current ? ' selected' : ''}>${esc(label)}</option>`).join('')}</select>`;

    voice.show = async () => {
      if (!N.raw) return;
      const n = narratorOf();
      const edge = n.engine === 'edge';
      voice.state.set('engine', select('engine', [['edge', 'Neural voice (edge-tts)'], ['browser', 'Browser voice (record)']], n.engine));
      voice.state.set('engineNote', edge
        ? (N.voicesReady
          ? 'Natural Microsoft voices made by the Cineva server as MP3 (needs internet).'
          : '<span class="warn">edge-tts is not set up on the server — run <code>php cast voice --install</code>, or use "Browser voice".</span>')
        : 'The browser speaks each scene while this tab\'s audio is recorded. When the share dialog opens: choose <b>this tab</b> and tick <b>Share tab audio</b>.');
      voice.state.set('lang', select('lang', LANGS.some(([l]) => l === n.lang) ? LANGS : [[n.lang, n.lang], ...LANGS], n.lang));
      summary.state.set('action', edge ? 'Generate' : '● Record');

      if (edge) {
        const list = Cineva.EDGE_VOICES[n.lang] || Cineva.EDGE_VOICES['id-ID'];
        const current = Cineva.Narrator.edgeVoice(n);
        const options = list.map((name) => [name, name.replace(/^[a-z]{2,3}-[A-Z]{2}-/, '').replace(/Neural$/, '')]);
        if (!list.includes(current)) options.unshift([current, current]);
        voice.state.set('voice', select('voice', options, current));
      } else {
        const voices = await Cineva.Narrator.voices();
        const base = n.lang.split('-')[0].toLowerCase();
        const inLang = voices.filter((v) => v.lang.toLowerCase().replace('_', '-').startsWith(base));
        const picked = Cineva.Narrator.pick(voices, Cineva.voiceOf({ text: '' }, n));
        const options = (inLang.length ? inLang : voices).map((v) => [v.name, `${v.name}${v.localService ? '' : ' · online'}`]);
        voice.state.set('voice', options.length
          ? select('voice', options, picked ? picked.name : '')
          : '<select disabled><option>No voices for this language</option></select>');
      }
      ['rate', 'pitch', 'volume', 'delay'].forEach((k) => voice.state.set(k, +Number(n[k]).toFixed(2)));
    };

    /** Change a narrator setting for the whole composition. */
    voice.set = (key, value) => {
      N.raw.narrator = { ...(N.raw.narrator || {}), [key]: ['rate', 'pitch', 'volume', 'delay'].includes(key) ? Number(value) : value };
      if (key === 'engine' || key === 'lang') N.raw.narrator.voice = '';
      setDirty(true);
      voice.show();
      refresh();
    };

    /** While a slider moves: update its label only (re-rendering would drop the drag). */
    voice.live = (input) => {
      const label = input.parentElement.querySelector('.value');
      if (label) label.textContent = label.textContent.replace(/^[\d.]+/, Number(input.value).toFixed(2).replace(/\.?0+$/, ''));
    };

    voice.release = () => {
      Cineva.Narrator.release();
      summary.say('Stopped sharing this tab.');
    };

    voice.test = () => {
      stopPlaying();
      const c = normalized();
      const first = c.scenes.find((s) => s.narration && String(s.narration.text || '').trim());
      const v = Cineva.voiceOf(first ? first.narration : { text: 'Halo, ini suara narator Cineva.' }, c.narrator);
      if (v.engine === 'edge') {
        // hear the exact neural voice that will be saved
        summary.say('Making a sample…');
        Cineva.Narrator.preview(v)
          .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
          .catch((e) => summary.say(esc(e.message), 'warn'));
      } else {
        Cineva.Narrator.speak(v).catch((e) => summary.say(esc(e.message), 'warn'));
      }
    };
  });

  Exura.module(function summary() {
    summary.state.set('stats', '');
    summary.state.set('note', '');
    summary.state.set('busy', '0');
    summary.effect(() => summary.render());

    summary.say = (html, tone = '') => summary.state.set('note', tone ? `<span class="${tone}">${html}</span>` : html);

    summary.paint = () => {
      const count = (s) => N.status.filter((x) => x === s).length;
      const ready = count('ready');
      const pending = count('pending');
      summary.state.set('stats', `${ready + pending} / ${N.status.length} scenes narrated · `
        + (pending ? `<span class="warn">${pending} need a voice</span>` : `<span class="ok">${ready} voice(s) ready</span>`));
    };

    summary.save = () => save()
      .then(() => summary.say('<span class="ok">Saved.</span>'))
      .catch((e) => summary.say(esc(e.message), 'warn'));
    summary.generate = () => generate(null);
    summary.studio = async () => {
      if (N.dirty) await save();
      location.href = `./?composition=${encodeURIComponent(N.raw.id)}`;
    };
  });

  /* ───────────────────────────── boot ───────────────────────────── */

  async function boot() {
    picker();
    voice();
    summary();
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); summary.save(); }
    });
    window.addEventListener('beforeunload', (e) => { if (N.dirty) e.preventDefault(); });

    try {
      const status = await api('status', null, 'GET');
      N.voicesReady = !!status.voices;
      $('#dot-api').classList.add('on');
      picker.list = await api('compositions', null, 'GET');
    } catch (e) {
      summary.say('The API is offline — start <code>php cast start</code>.', 'warn');
      return;
    }
    const wanted = params.get('composition') || (picker.list[0] && picker.list[0].id);
    if (!wanted) {
      summary.say('No compositions yet — create one in the Studio.');
      return;
    }
    await picker.open(wanted);
    summary.say('Write the narration of each scene, choose the voice, then <b>Generate</b> (neural) or <b>● Record</b> (browser voice). Changes to text or voice mark scenes as <i>needs voice</i>.');
  }

  window.CinevaNarrator = { state: N, ready: boot() };
})();
