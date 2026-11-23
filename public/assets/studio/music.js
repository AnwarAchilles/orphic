/*
 * C I N E V A — Music
 * Free background music for a composition: search Openverse (CC0 / Public Domain / CC BY),
 * preview, download into the library (public/assets/music) and set it as the music track —
 * looped, faded and ducked under the narration. Plain DOM, no re-rendered inputs.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const api = (route, body, method) => Cineva.api('', route, body, method);
  const MOODS = ['calm piano', 'upbeat', 'corporate', 'cinematic', 'lofi', 'ambient', 'acoustic', 'electronic', 'epic', 'happy', 'inspiring', 'jazz'];

  const M = {
    comp: null,       // the composition as stored
    dirty: false,
    library: [],
    search: null,     // last Openverse answer
    query: { q: '', page: 1, length: '' },
    audio: new Audio(),
    playing: null,    // key of the track being previewed
  };
  M.audio.addEventListener('ended', () => { M.playing = null; paintList(); });

  const say = (html, kind = '') => { $('#note').innerHTML = kind ? `<span class="${kind}">${html}</span>` : html; };
  const fmt = (s) => (s == null ? '' : `${Math.floor(s / 60)}:${String(Math.round(s % 60)).padStart(2, '0')}`);
  const badge = (license, credit) => `<span class="license ${credit ? 'credit' : 'free'}" title="${credit ? 'Credit the artist (CC BY)' : 'No credit needed'}">${esc(license || '')}</span>`;
  const musicTrack = () => (M.comp && (M.comp.audio || []).find((t) => t.music)) || null;

  /* ─────────────────────────── composition ─────────────────────────── */

  async function open(id) {
    if (M.dirty && !confirm('Discard the unsaved changes?')) { $('#picker').value = M.comp.id; return; }
    const c = await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET');
    delete c.schema;
    delete c.duration;
    M.comp = c;
    M.dirty = false;
    history.replaceState(null, '', `?composition=${encodeURIComponent(c.id)}`);
    $('#tab-studio').href = `./?composition=${encodeURIComponent(c.id)}`;
    $('#tab-narrator').href = `narrator?composition=${encodeURIComponent(c.id)}`;
    paintCurrent();
    paintList();
  }

  async function save() {
    const saved = await api('composition', M.comp);
    delete saved.schema;
    delete saved.duration;
    M.comp = saved;
    M.dirty = false;
    paintCurrent();
    say('Saved.');
  }

  /* ─────────────────────────── current music (left) ─────────────────────────── */

  function paintCurrent() {
    const box = $('#current');
    const t = musicTrack();
    if (!M.comp) { box.innerHTML = '<div class="note small">No composition.</div>'; return; }
    if (!t) {
      box.innerHTML = `<div class="note small">No music on <b>${esc(M.comp.title || M.comp.id)}</b> yet. Search on the right, preview with ▶ and press <b>Use</b>.</div>`;
      return;
    }
    const slider = (key, label, min, max, step, unit = '') => `
      <label class="field">
        <span class="muted">${label} <b class="value">${Number(t[key] ?? 0)}${unit}</b></span>
        <input type="range" min="${min}" max="${max}" step="${step}" value="${Number(t[key] ?? 0)}" data-key="${key}" data-unit="${unit}">
      </label>`;
    box.innerHTML = `
      <div>
        <div text="bold">${esc(t.title || t.src.split('/').pop())}</div>
        <div class="small muted">${esc(t.creator || '')} ${badge(t.license || 'your own file', t.credit)}</div>
      </div>
      ${slider('volume', 'Volume', 0, 1, 0.05)}
      ${slider('duck', 'Under the voice', 0.05, 1, 0.05, '×')}
      ${slider('fadeIn', 'Fade in', 0, 6, 0.5, ' s')}
      ${slider('fadeOut', 'Fade out', 0, 8, 0.5, ' s')}
      ${slider('start', 'Starts at', 0, Math.max(1, Math.floor((M.comp.scenes || []).reduce((s, x) => s + (x.duration || 0), 0))), 0.5, ' s')}
      <label class="row small"><input type="checkbox" data-key="loop" ${t.loop ? 'checked' : ''}> Loop until the video ends</label>
      ${t.credit ? `<div class="small muted">Credit (required, CC BY) — put it in the video description or an end card:</div>
        <div class="credit-box" id="credit">${esc(t.credit)}</div>` : ''}
      <div class="row">
        <button button="primary sm" id="save">Save${M.dirty ? ' •' : ''}</button>
        ${t.credit ? '<button button="sm" id="copy">Copy credit</button>' : ''}
        <button button="sm" id="remove" title="Remove the music from this composition">Remove</button>
      </div>
      <a class="small" href="./?composition=${encodeURIComponent(M.comp.id)}">Preview in the Studio →</a>`;

    box.querySelectorAll('input[type="range"]').forEach((input) => {
      input.addEventListener('input', () => {
        input.parentElement.querySelector('.value').textContent = `${Number(input.value)}${input.dataset.unit}`;
      });
      input.addEventListener('change', () => change(input.dataset.key, Number(input.value)));
    });
    box.querySelector('input[type="checkbox"]').addEventListener('change', (e) => change('loop', e.target.checked));
    $('#save').addEventListener('click', () => save().catch((e) => say(esc(e.message), 'warn')));
    $('#remove').addEventListener('click', () => {
      M.comp.audio = (M.comp.audio || []).filter((x) => !x.music);
      M.dirty = true;
      paintCurrent();
      paintList();
    });
    const copy = $('#copy');
    if (copy) copy.addEventListener('click', () => navigator.clipboard.writeText(t.credit).then(() => say('Credit copied.')));
  }

  function change(key, value) {
    const t = musicTrack();
    if (!t) return;
    t[key] = value;
    M.dirty = true;
    $('#save').textContent = 'Save •';
  }

  /* ─────────────────────────── search + library (right) ─────────────────────────── */

  function row(item, { key, src, inLibrary }) {
    const current = musicTrack();
    const isCurrent = current && inLibrary && current.src === src;
    const meta = [item.creator, fmt(item.duration), item.source, ...(item.genres || [])].filter(Boolean).map(esc).join(' · ');
    return `
      <div class="track${isCurrent ? ' current' : ''}">
        <button class="play${M.playing === key ? ' on' : ''}" data-play="${esc(key)}" data-src="${esc(src)}" title="Preview">${M.playing === key ? '❚❚' : '▶'}</button>
        <div style="min-width:0">
          <div class="title">${esc(item.title)} ${badge(item.license, item.credit)}</div>
          <div class="meta">${meta}${item.page ? ` · <a href="${esc(item.page)}" target="_blank" rel="noopener">source</a>` : ''}</div>
        </div>
        <div class="actions">
          ${isCurrent ? '<span class="chip ready">In use</span>' : `<button button="primary sm" data-use="${esc(inLibrary ? item.file : item.id)}" data-library="${inLibrary ? 1 : 0}">Use</button>`}
          ${inLibrary ? `<button button="sm" data-delete="${esc(item.file)}" title="Delete from the library">✕</button>` : ''}
        </div>
      </div>`;
  }

  function paintList() {
    const out = [];
    const files = new Set(M.library.map((e) => e.id).filter(Boolean));
    if (M.search) {
      const s = M.search;
      out.push(`<div class="list-title">Openverse · “${esc(s.query)}” · ${s.total} tracks</div>`);
      out.push(...s.results.map((r) => (files.has(r.id)
        ? row({ ...r, ...M.library.find((e) => e.id === r.id) }, { key: `l:${r.id}`, src: M.library.find((e) => e.id === r.id).src, inLibrary: true })
        : row(r, { key: `o:${r.id}`, src: r.url, inLibrary: false }))));
      if (!s.results.length) out.push('<div class="note small">Nothing found — try another word (in English works best).</div>');
      if (s.pages > 1) {
        out.push(`<div class="pager">
          <button button="sm" data-page="${s.page - 1}" ${s.page <= 1 ? 'disabled' : ''}>←</button>
          <span class="small muted">${s.page} / ${s.pages}</span>
          <button button="sm" data-page="${s.page + 1}" ${s.page >= s.pages ? 'disabled' : ''}>→</button></div>`);
      }
    }
    out.push(`<div class="list-title">Library · public/assets/music · ${M.library.length}</div>`);
    out.push(M.library.length
      ? M.library.map((e) => row(e, { key: `l:${e.file}`, src: e.src, inLibrary: true })).join('')
      : '<div class="note small">Empty. Tracks you use are kept here (or drop your own MP3 files in <code>public/assets/music</code>).</div>');
    $('#list').innerHTML = out.join('');
  }

  async function search(page = 1) {
    M.query = { q: $('#q').value.trim(), page, length: $('#length').value };
    say('Searching Openverse…');
    try {
      M.search = await api(`music/search?q=${encodeURIComponent(M.query.q)}&page=${page}&length=${M.query.length}`, null, 'GET');
      say(`Free music from <a href="https://openverse.org" target="_blank" rel="noopener">Openverse</a> — CC0 / Public Domain need no credit; <b>CC BY</b> needs the artist credited.`);
    } catch (e) {
      say(`Search failed: ${esc(e.message)}`, 'warn');
    }
    paintList();
  }

  async function use(ref, fromLibrary) {
    if (M.dirty && !confirm('Save the current changes first? (they are dropped otherwise)')) return;
    try {
      let file = ref;
      if (!fromLibrary) {
        say('Downloading into the library…');
        file = (await api('music/download', { id: ref })).file;
      }
      const done = await api('music/use', { composition: M.comp.id, file });
      M.comp = done.composition;
      delete M.comp.schema;
      delete M.comp.duration;
      M.dirty = false;
      M.library = await api('music', null, 'GET');
      say(`Music set: <b>${esc(done.track.title || file)}</b> — looped, faded and quieter under the narration. Adjust it on the left.`);
      paintCurrent();
      paintList();
    } catch (e) {
      say(`Could not use it: ${esc(e.message)}`, 'warn');
    }
  }

  function preview(key, src) {
    if (M.playing === key) {
      M.audio.pause();
      M.playing = null;
    } else {
      M.audio.src = src;
      M.audio.volume = 0.8;
      M.audio.play().catch((e) => say(`Cannot play it: ${esc(e.message)}`, 'warn'));
      M.playing = key;
    }
    paintList();
  }

  /* ─────────────────────────── wiring ─────────────────────────── */

  $('#search').addEventListener('submit', (e) => { e.preventDefault(); search(1); });
  $('#moods').innerHTML = MOODS.map((m) => `<button type="button" data-mood="${esc(m)}">${esc(m)}</button>`).join('');
  $('#moods').addEventListener('click', (e) => {
    const b = e.target.closest('[data-mood]');
    if (b) { $('#q').value = b.dataset.mood; search(1); }
  });
  $('#list').addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.play) return preview(b.dataset.play, b.dataset.src);
    if (b.dataset.use) return use(b.dataset.use, b.dataset.library === '1');
    if (b.dataset.page) return search(Number(b.dataset.page));
    if (b.dataset.delete && confirm(`Delete ${b.dataset.delete} from the library?`)) {
      await api(`music?file=${encodeURIComponent(b.dataset.delete)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn'));
      M.library = await api('music', null, 'GET');
      paintList();
    }
  });
  $('#picker').addEventListener('change', (e) => open(e.target.value).catch((err) => say(esc(err.message), 'warn')));
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); save().catch((err) => say(esc(err.message), 'warn')); }
  });
  window.addEventListener('beforeunload', (e) => { if (M.dirty) { e.preventDefault(); e.returnValue = ''; } });

  (async function boot() {
    let list = [];
    try {
      list = await api('compositions', null, 'GET');
      $('#dot-api').classList.add('on');
      M.library = await api('music', null, 'GET');
    } catch (e) {
      say('The API is offline — start <code>php cast start</code>.', 'warn');
      return;
    }
    const wanted = params.get('composition') || (list[0] && list[0].id);
    $('#picker').innerHTML = list.map((c) => `<option value="${esc(c.id)}"${c.id === wanted ? ' selected' : ''}>${esc(c.title || c.id)}</option>`).join('');
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
    else paintCurrent();
    paintList();
  })();
})();
