/*
 * C I N E V A — Studio
 * The web UI around the engine, organized as ExuraJS modules:
 *   health · library · editor · inspector · timeline · exporter
 * The transport (play, seek, scrub) talks to the Cineva.Player directly.
 */
(function () {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);

  const Studio = {
    base: '',
    online: false,
    engine: new Cineva.Engine($('#canvas')),
    player: null,
    composition: null,
  };
  Studio.player = new Cineva.Player(Studio.engine);

  const pad = (n, size = 2) => String(Math.floor(n)).padStart(size, '0');
  const clock = (s) => `${pad(s / 60)}:${pad(s % 60)}.${pad((s % 1) * 100)}`;
  const kb = (bytes) => (bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.round(bytes / 1024)} KB`);

  /** Fallback when the API is not running (the page opened as a plain file or on a static host). */
  const STARTER = {
    id: 'hello-cineva',
    title: 'Hello Cineva',
    width: 1280, height: 720, fps: 30, background: '#0b0b12',
    scenes: [{
      id: 'intro', duration: 3,
      background: { gradient: ['#101030', '#5DA6E0'], angle: 135 },
      elements: [{
        type: 'text', content: 'Hello, World!', x: '50%', y: '50%', fontSize: 96, fontWeight: 800, color: '#ffffff',
        animation: [{ opacity: [0, 1], y: ['56%', '50%'], duration: 1, easing: 'easeOutCubic' }],
      }],
    }],
  };

  /* ─────────────────────────── load / apply ─────────────────────────── */

  async function load(composition, { keepFrame = false } = {}) {
    const frame = Studio.player.frame;
    Studio.player.pause();
    const c = await Studio.engine.load(composition);
    Studio.composition = c;
    Studio.player.prepareAudio();
    Studio.player.seek(keepFrame ? frame : 0);
    $('#scrubber').max = Math.max(Studio.engine.totalFrames - 1, 0);
    inspector.show(c);
    timeline.show(c);
    narrator.show(c);
    return c;
  }

  /* ───────────────────────────── modules ───────────────────────────── */

  Exura.module(function health() {
    health.state.set('api', 'off');
    health.state.set('ffmpeg', 'off');
    health.state.set('version', Cineva.version);
    health.effect(() => health.render());

    health.check = async () => {
      try {
        const data = await Cineva.api(Studio.base, 'status', null, 'GET');
        Studio.online = true;
        Studio.ffmpeg = data.ffmpeg;
        health.state.set('api', 'on');
        health.state.set('ffmpeg', data.ffmpeg ? 'on' : 'off');
        health.state.set('version', data.version);
      } catch (e) {
        Studio.online = false;
      }
    };
  });

  Exura.module(function library() {
    library.state.set('select', '<select disabled><option>…</option></select>');
    library.state.set('version', 0);
    library.effect(() => library.render(), ['select']);

    library.list = [];

    library.paint = (current) => {
      const options = library.list.map((c) =>
        `<option value="${esc(c.id)}"${c.id === current ? ' selected' : ''}>${esc(c.title || c.id)}</option>`);
      if (!library.list.some((c) => c.id === current) && current) {
        options.unshift(`<option value="${esc(current)}" selected>${esc(current)} (unsaved)</option>`);
      }
      library.state.set('select',
        `<select id="composition-select" aria-label="Composition" onchange="library.open(this.value)">${options.join('')}</select>`);
    };

    library.refresh = async () => {
      if (!Studio.online) return library.paint(Studio.composition && Studio.composition.id);
      library.list = await Cineva.api(Studio.base, 'compositions', null, 'GET').catch(() => []);
      library.paint(Studio.composition && Studio.composition.id);
    };

    library.open = async (id) => {
      try {
        const c = Studio.online ? await Cineva.api(Studio.base, `composition?id=${encodeURIComponent(id)}`, null, 'GET') : STARTER;
        await load(c);
        editor.setSource(c);
        editor.say(`Opened <b>${esc(c.title)}</b>.`, 'ok');
        history.replaceState(null, '', `?composition=${encodeURIComponent(c.id)}`);
        library.paint(c.id);
      } catch (e) {
        editor.say(esc(e.message), 'error');
      }
    };

    library.create = async () => {
      const id = prompt('Id of the new composition (letters, numbers, dashes):', `video-${Date.now().toString(36)}`);
      if (!id) return;
      const c = { ...JSON.parse(JSON.stringify(STARTER)), id: Cineva.slug(id), title: id };
      await load(c);
      editor.setSource(c);
      if (Studio.online) await editor.save();
    };
  });

  Exura.module(function editor() {
    editor.state.set('message', 'Edit the JSON, then <b>Apply</b> (Ctrl+Enter) to preview or <b>Save</b> (Ctrl+S).');
    editor.state.set('tone', 'info');
    editor.effect(() => editor.render(), ['message', 'tone']);

    const source = $('#source');

    editor.say = (message, tone = 'info') => {
      editor.state.set('tone', tone);
      editor.state.set('message', message);
    };

    editor.setSource = (c) => {
      const clean = { ...c };
      delete clean.schema; // filled by normalize, no need to show it
      delete clean.duration;
      source.value = JSON.stringify(clean, null, 2);
    };

    editor.read = () => {
      try {
        return JSON.parse(source.value);
      } catch (e) {
        editor.say(`JSON error: ${esc(e.message)}`, 'error');
        return null;
      }
    };

    editor.format = () => {
      const c = editor.read();
      if (c) source.value = JSON.stringify(c, null, 2);
    };

    editor.apply = async () => {
      const c = editor.read();
      if (!c) return null;
      if (Studio.online) {
        const check = await Cineva.api(Studio.base, 'validate', c).catch((e) => ({ valid: false, errors: [e.message] }));
        if (!check.valid) {
          editor.say(`<ul>${check.errors.map((m) => `<li>${esc(m)}</li>`).join('')}</ul>`, 'error');
          return null;
        }
      }
      await load(c, { keepFrame: true });
      editor.say('Applied.', 'ok');
      return c;
    };

    editor.save = async () => {
      const c = await editor.apply();
      if (!c) return;
      if (!Studio.online) return editor.say('Applied locally — start <code>php cast serve</code> to save.', 'info');
      try {
        const saved = await Cineva.api(Studio.base, 'composition', c);
        editor.say(`Saved <code>storage/compositions/${esc(saved.id)}.json</code>.`, 'ok');
        history.replaceState(null, '', `?composition=${encodeURIComponent(saved.id)}`);
        await library.refresh();
        library.paint(saved.id);
      } catch (e) {
        editor.say(esc(e.message), 'error');
      }
    };

    source.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') { e.preventDefault(); editor.apply(); }
      if (e.key === 'Tab') {
        e.preventDefault();
        const { selectionStart: a, selectionEnd: b } = source;
        source.setRangeText('  ', a, b, 'end');
      }
    });
  });

  Exura.module(function inspector() {
    ['title', 'width', 'height', 'fps', 'duration', 'frames', 'scenes', 'audio'].forEach((k) => inspector.state.set(k, '–'));
    inspector.effect(() => inspector.render());

    inspector.show = (c) => {
      inspector.state.set('title', c.title);
      inspector.state.set('width', c.width);
      inspector.state.set('height', c.height);
      inspector.state.set('fps', c.fps);
      inspector.state.set('duration', c.duration);
      inspector.state.set('frames', Math.ceil(c.duration * c.fps));
      inspector.state.set('scenes', c.scenes.length);
      inspector.state.set('audio', c.audio.length ? `${c.audio.length} track(s)` : 'none');
    };
  });

  Exura.module(function timeline() {
    timeline.state.set('blocks', '');
    timeline.effect(() => timeline.render(), ['blocks']);

    timeline.show = (c) => {
      let at = 0;
      const blocks = c.scenes.map((s, i) => {
        const start = at;
        at += s.duration;
        const tr = s.transition && s.transition.type !== 'none' ? ` · ${esc(s.transition.type)}` : '';
        return `<button class="block" style="flex:${s.duration}" data-index="${i}"
          onclick="timeline.seek(${start})" title="${esc(s.id)} — ${s.duration}s">
          <span>${esc(s.id)}</span><small>${s.duration}s${tr}</small></button>`;
      });
      timeline.state.set('blocks', blocks.join('') + '<div class="playhead" id="playhead"></div>');
    };

    timeline.seek = (seconds) => Studio.player.seek(Math.round(seconds * Studio.engine.fps));

    timeline.mark = (frame) => {
      const head = $('#playhead');
      const total = Math.max(Studio.engine.totalFrames - 1, 1);
      if (head) head.style.left = `${(frame / total) * 100}%`;
      const { entry } = Studio.engine.locate(frame / Studio.engine.fps);
      document.querySelectorAll('.timeline .block').forEach((b) =>
        b.classList.toggle('active', entry && Number(b.dataset.index) === entry.index));
    };
  });

  Exura.module(function narrator() {
    narrator.state.set('count', '');
    narrator.state.set('lang', 'id-ID');
    narrator.state.set('select', '<select disabled><option>Loading voices…</option></select>');
    narrator.state.set('busy', '0');
    narrator.state.set('note', '');
    narrator.effect(() => narrator.render());

    narrator.voices = [];

    const sharing = 'When the share dialog opens: <b>Chrome</b> (Google voices) — pick this tab and tick <i>Share tab audio</i>. '
      + '<b>Edge</b> (Online / Natural voices) — pick <i>Entire screen</i> and tick <i>Share system audio</i>.';

    /** Refresh the panel for a composition: voices of its language, how many scenes need a voice. */
    narrator.show = async (c) => {
      const run = (narrator.run = (narrator.run || 0) + 1); // a newer call wins
      const lang = c.narrator.lang;
      narrator.state.set('lang', lang);

      // how many scenes need a voice — right away, the voice list can come later
      const scenes = c.scenes.filter((s) => s.narration && String(s.narration.text || '').trim());
      const pending = await Cineva.Narrator.pending(c);
      if (run !== narrator.run) return;
      narrator.pending = pending.length;
      narrator.state.set('count', scenes.length ? `${scenes.length} scene(s)` : '');
      narrator.state.set('note', !scenes.length
        ? 'No narration yet. Add <code>"narration": "text"</code> to a scene.'
        : pending.length
          ? `<span class="warn">${pending.length} scene(s) need a voice</span> — the preview speaks them live; press <b>Generate voice</b> before rendering.<br>${sharing}`
          : '<span class="ok">All voices are generated</span> — they are mixed into the render.');

      narrator.voices = await Cineva.Narrator.voices();
      if (run !== narrator.run) return;
      const base = lang.split('-')[0].toLowerCase();
      const inLang = narrator.voices.filter((v) => v.lang.toLowerCase().replace('_', '-').startsWith(base));
      const list = inLang.length ? inLang : narrator.voices;
      const picked = Cineva.Narrator.pick(narrator.voices, Cineva.voiceOf({ text: '' }, c.narrator));
      narrator.state.set('select', list.length
        ? `<select id="narrator-voice" onchange="narrator.choose(this.value)">${list.map((v) =>
          `<option value="${esc(v.name)}"${picked && v.name === picked.name ? ' selected' : ''}>${esc(v.name)}${v.localService ? '' : ' · online'}</option>`).join('')}</select>`
        : '<select disabled><option>No text-to-speech voices in this browser</option></select>');
    };

    /** Choose the narrator voice for the whole composition (written into the JSON). */
    narrator.choose = (name) => {
      const source = editor.read();
      if (!source) return;
      source.narrator = { ...(source.narrator || {}), voice: name };
      editor.setSource(source);
      editor.apply();
    };

    narrator.test = async () => {
      const c = Studio.composition;
      if (!c) return;
      const first = c.scenes.find((s) => s.narration && s.narration.text);
      const v = Cineva.voiceOf(first ? first.narration : { text: 'Halo, ini suara narator Cineva.' }, c.narrator);
      Cineva.Narrator.stop();
      Cineva.Narrator.speak(v).catch((e) => narrator.state.set('note', esc(e.message)));
    };

    narrator.generate = async (all = false) => {
      if (narrator.state.get('busy') === '1') return;
      if (!Studio.online) return narrator.state.set('note', 'The API is offline — start <code>php cast start</code>.');
      const c = await editor.apply();
      if (!c) return;
      Studio.player.pause();
      narrator.state.set('busy', '1');
      try {
        const out = await Cineva.Narrator.generate(Studio.composition, {
          base: Studio.base,
          all,
          onProgress: ({ phase, done, total, scene }) => narrator.state.set('note',
            phase === 'done' ? 'Saving…' : `Recording ${done + 1} / ${total} — <b>${esc(scene)}</b>… keep quiet, do not switch tabs.`),
        });
        if (!out.generated) {
          narrator.state.set('note', '<span class="ok">Nothing to generate — all voices are up to date.</span>');
          return;
        }
        editor.setSource(Studio.composition);
        await editor.save();
        const tooLong = Studio.composition.scenes.filter((s) => s.narration && s.narration.length
          && Cineva.voiceOf(s.narration, Studio.composition.narrator).delay + s.narration.length > s.duration);
        if (tooLong.length) {
          editor.say(`Voice longer than the scene: ${tooLong.map((s) => `<b>${esc(s.id)}</b> (${s.narration.length}s)`).join(', ')} — make those scenes longer.`, 'error');
        }
      } catch (e) {
        narrator.state.set('note', e.name === 'NotAllowedError' ? 'Sharing was cancelled.' : `<span class="warn">${esc(e.message)}</span>`);
      } finally {
        narrator.state.set('busy', '0');
      }
    };
  });

  Exura.module(function exporter() {
    const formats = [
      ['mp4', 'MP4 · H.264'], ['webm', 'WebM · VP9'], ['mov', 'MOV · ProRes'], ['gif', 'GIF'], ['png', 'PNG sequence (zip)'],
    ];
    exporter.state.set('format', 'mp4');
    exporter.state.set('busy', '0');
    exporter.state.set('idle', '1');
    exporter.state.set('percent', 0);
    exporter.state.set('note', 'Render video sends every frame to FFmpeg (exact frames, with audio).');
    exporter.state.set('results', '');
    exporter.effect(() => {
      const current = exporter.state.get('format');
      exporter.state.set('select', `<select id="export-format" onchange="exporter.state.set('format', this.value)">${
        formats.map(([v, label]) => `<option value="${v}"${v === current ? ' selected' : ''}>${label}</option>`).join('')}</select>`);
    }, ['format']);
    exporter.effect(() => exporter.render());

    exporter.items = [];
    exporter.controller = null;

    const progress = ({ phase, frame, total, ratio }) => {
      exporter.state.set('percent', Math.round(ratio * 100));
      exporter.state.set('note', {
        start: 'Starting…',
        frames: `Frame ${frame} / ${total}`,
        encode: 'Encoding with FFmpeg…',
        done: 'Done.',
      }[phase] || '');
    };

    const add = (item) => {
      exporter.items.unshift(item);
      exporter.state.set('results', exporter.items.map((r) =>
        `<a href="${esc(r.url)}" target="_blank" ${r.download ? `download="${esc(r.download)}"` : ''}>${esc(r.name)}</a>
         <span class="muted small">${esc(r.info)}</span>`).join('<br>'));
    };

    /** mode: 'server' (FFmpeg, exact) or 'browser' (MediaRecorder, real time, WebM). */
    exporter.run = async (mode = 'server', format = exporter.state.get('format')) => {
      if (exporter.state.get('busy') === '1' || !Studio.composition) return null;
      if (mode === 'server' && !Studio.online) {
        exporter.state.set('note', 'The render API is offline — use Record WebM, or start php cast serve.');
        return null;
      }
      if (mode === 'server' && narrator.pending > 0
        && !confirm(`${narrator.pending} scene(s) have no generated voice yet and will be silent. Render anyway?\n\n(Cancel, then press "Generate voice" in the Narration panel.)`)) {
        return null;
      }
      Studio.player.pause();
      exporter.controller = new AbortController();
      exporter.state.set('busy', '1');
      exporter.state.set('idle', '0');
      const startedAt = performance.now();
      try {
        const options = { onProgress: progress, signal: exporter.controller.signal, base: Studio.base, format };
        const out = mode === 'server'
          ? await Cineva.Exporter.server(Studio.engine, options)
          : await Cineva.Exporter.browser(Studio.engine, options);
        const seconds = ((performance.now() - startedAt) / 1000).toFixed(1);
        const name = mode === 'server' ? out.output : `${Studio.composition.id}.webm`;
        add({ url: out.url, name, download: mode === 'browser' ? name : null, info: `${kb(out.bytes)} · ${seconds}s` });
        exporter.state.set('note', `Exported in ${seconds}s.`);
        return out;
      } catch (e) {
        exporter.state.set('note', e.name === 'AbortError' ? 'Cancelled.' : `Failed: ${e.message}`);
        throw e;
      } finally {
        exporter.state.set('busy', '0');
        exporter.state.set('idle', '1');
        Studio.player.seek(Studio.player.frame);
      }
    };

    exporter.cancel = () => exporter.controller && exporter.controller.abort();

    exporter.snapshot = async () => {
      const blob = await Cineva.Exporter.snapshot(Studio.engine, Studio.player.frame);
      const name = `${Studio.composition.id}-frame-${Studio.player.frame}.png`;
      add({ url: URL.createObjectURL(blob), name, download: name, info: kb(blob.size) });
    };
  });

  /* ───────────────────────────── transport ───────────────────────────── */

  function transport() {
    const player = Studio.player;
    const scrubber = $('#scrubber');
    $('#btn-play').addEventListener('click', () => player.toggle());
    $('#btn-start').addEventListener('click', () => player.seek(0));
    $('#btn-end').addEventListener('click', () => player.seek(Studio.engine.totalFrames - 1));
    $('#btn-prev').addEventListener('click', () => player.seek(player.frame - 1));
    $('#btn-next').addEventListener('click', () => player.seek(player.frame + 1));
    scrubber.addEventListener('input', () => player.seek(Number(scrubber.value)));

    player.onFrame((frame) => {
      const fps = Studio.engine.fps;
      scrubber.value = frame;
      scrubber.style.setProperty('--pct', `${(frame / Math.max(Studio.engine.totalFrames - 1, 1)) * 100}%`);
      $('#time').textContent = `${clock(frame / fps)} / ${clock(Studio.engine.duration)}`;
      $('#frame').textContent = `${frame} / ${Math.max(Studio.engine.totalFrames - 1, 0)}`;
      $('#btn-play').textContent = player.playing ? '❚❚' : '▶';
      timeline.mark(frame);
    });

    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); editor.save(); return; }
      if (e.target.closest('textarea, input, select')) return;
      if (e.key === ' ') { e.preventDefault(); player.toggle(); }
      if (e.key === 'ArrowLeft') player.seek(player.frame - (e.shiftKey ? Studio.engine.fps : 1));
      if (e.key === 'ArrowRight') player.seek(player.frame + (e.shiftKey ? Studio.engine.fps : 1));
      if (e.key === 'Home') player.seek(0);
      if (e.key === 'End') player.seek(Studio.engine.totalFrames - 1);
    });
  }

  /* ───────────────────────────── boot ───────────────────────────── */

  async function boot() {
    health();
    library();
    editor();
    inspector();
    timeline();
    narrator();
    exporter();
    transport();

    await health.check();
    await library.refresh();

    const wanted = params.get('composition');
    if (Studio.online && (wanted || library.list.length)) {
      await library.open(wanted || library.list[0].id);
    } else {
      await load(STARTER);
      editor.setSource(STARTER);
      library.paint(STARTER.id);
      if (!Studio.online) editor.say('API offline — preview and WebM recording still work. Run <code>php cast serve</code> for saving and FFmpeg export.', 'info');
    }

    if (params.get('export')) exporter.state.set('format', params.get('export'));
  }

  window.CinevaStudio = { studio: Studio, ready: boot() };
})();
