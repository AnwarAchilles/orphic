/*
 * O R P H I C — UI
 * Built into dist/index.php with src/index.head.html, src/index.html, src/index.css and the
 * vessel (exura.css, exura.js, orphic.js) by `php cast build`.
 *
 * ExuraJS, one class per <exura-*>: `static async start()` wakes it and it routes itself.
 *   <exura-studio-page>     PageStudio     /            editor · stage · timeline · export
 *   <exura-narrator-page>   PageNarrator   /voice       voice-over per scene and on the timeline (/narrator too)
 *   <exura-sound-page>      PageSound      /sound       sound effects on the timeline (Openverse)
 *   <exura-music-page>      PageMusic      /music       free background music (Openverse)
 *   <exura-story-page>      PageStory      /story       a script (not a composition): voice, notes, assets, scenes — the AI's brief
 *   <exura-assets-page>     PageAssets     /assets      your media: upload, preview, add to a scene
 *   <exura-movies-page>     PageMovies     /movies      every rendered video
 *   <exura-docs-page>       PageDocs       /docs        README, COMPOSITION, CHANGELOG, JOURNEY (?name=); the ⓘ button bottom left
 * A link is a plain <a href="voice">: the server answers the same page, the matching module
 * boots, the others are removed (so their ids never clash).
 */

/* K E E P — what the browser remembers (never required: every read/write may fail quietly)
 *   localStorage    the composition you work on, across pages and reloads (no ?composition= in the URL)
 *   sessionStorage  API answers that rarely change, reused for a while in this tab
 */
const Keep = {
  read(key, store = sessionStorage) {
    try { return JSON.parse(store.getItem(`orphic.${key}`)); } catch (e) { return null; }
  },
  write(key, value, store = sessionStorage) {
    try { store.setItem(`orphic.${key}`, JSON.stringify(value)); } catch (e) { /* private mode, quota */ }
  },
  drop(key) {
    try { sessionStorage.removeItem(`orphic.${key}`); } catch (e) { /* ignore */ }
  },

  /** The composition to open: a ?composition= link (from MCP) wins once, then the remembered one. */
  current() {
    const url = new URL(location.href);
    const linked = url.searchParams.get('composition');
    if (linked) {
      this.use(linked);
      url.searchParams.delete('composition');
      history.replaceState(null, '', url.pathname + url.search + url.hash);
    }
    return linked || this.read('composition', localStorage);
  },
  use(id) { if (id) this.write('composition', id, localStorage); if (typeof UI !== 'undefined') setTimeout(() => UI.pickers()); },

  /** An API answer kept for `ms` in this tab; drop(key) after a change forces a fresh one. */
  async fresh(key, fetch, ms = 15000) {
    const kept = this.read(`cache.${key}`);
    if (kept && Date.now() - kept.at < ms) return kept.data;
    const data = await fetch();
    this.write(`cache.${key}`, { at: Date.now(), data });
    return data;
  },
};

/* U I — what every page shares (same API calls as before, only gathered in one place)
 *   api / strip / wanted / options / size / note   helpers the pages used to repeat
 *   press(button, fn)    spinner + disabled on the button while fn runs
 *   online / offline     the API dot in the shared header
 *   loadbar              a thin bar under the header while any api/ request runs (fetch is wrapped, not changed)
 */
const UI = {
  $: (selector, root = document) => root.querySelector(selector),
  esc: (s) => Exura.escape(s),
  api: (route, body, method) => Orphic.api('', route, body, method),

  /** A composition as the pages keep it: schema and duration are filled by normalize. */
  strip(c) {
    if (c) { delete c.schema; delete c.duration; }
    return c;
  },
  /** The id to open: the remembered one when it exists, else the first. */
  wanted(list, remembered = Keep.current()) {
    return list.some((c) => c.id === remembered) ? remembered : (list[0] && list[0].id);
  },
  options(list, current) {
    return list.map(([v, label]) => `<option value="${UI.esc(v)}"${String(v) === String(current ?? '') ? ' selected' : ''}>${UI.esc(label)}</option>`).join('');
  },
  compositionOptions(list, current) {
    return list.length ? UI.options(list.map((c) => [c.id, c.title || c.id]), current) : '<option value="">No compositions</option>';
  },
  size(b) {
    if (b == null) return '';
    return b > 1048576 ? `${(b / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(b / 1024))} KB`;
  },
  /** Write a message into a note element (kind: ok | warn). */
  note(selector, html, kind = '') {
    const el = UI.$(selector);
    if (el) el.innerHTML = kind ? `<span class="${kind}">${html}</span>` : html;
  },
  empty(html, icon = 'bx-folder-open') {
    return `<div class="empty"><i class='bx ${icon}'></i><div>${html}</div></div>`;
  },

  /** Standard JSON key order at every level: plain values, then objects, then arrays (same rule as Store::order). */
  order(v) {
    if (Array.isArray(v)) return v.map((x) => UI.order(x));
    if (!v || typeof v !== 'object') return v;
    const kind = (x) => (x && typeof x === 'object' ? (Array.isArray(x) ? 2 : 1) : 0);
    const out = {};
    for (const g of [0, 1, 2]) for (const k in v) if (kind(v[k]) === g) out[k] = UI.order(v[k]);
    return out;
  },

  async press(button, fn, ...args) {
    if (!button) return fn(...args); // no button (e.g. e.currentTarget read after an await): still do the work
    if (button.dataset.loading) return undefined;
    button.dataset.loading = '1';
    button.disabled = true;
    try {
      return await fn(...args);
    } finally {
      delete button.dataset.loading;
      button.disabled = false;
    }
  },

  online(version) {
    UI.$('#app-dot').classList.add('on');
    UI.$('#app-status').classList.remove('off');
    if (version || UI.$('#app-api').textContent === 'Connecting…') UI.$('#app-api').textContent = version ? `API · v${version}` : 'API';
  },
  /** The shared header asks the status once (cached like before, so the pages reuse the answer). */
  async status() {
    try {
      const s = await Keep.fresh('status', () => UI.api('status', null, 'GET'), 30000);
      UI.online(s.version);
      UI.$('#app-ffmpeg').classList.toggle('on', !!s.ffmpeg);
    } catch (e) {
      UI.offline();
    }
  },
  offline(say) {
    UI.$('#app-dot').classList.remove('on');
    UI.$('#app-status').classList.add('off');
    UI.$('#app-api').textContent = 'API offline';
    document.querySelectorAll('.skeleton').forEach((s) => s.remove());
    if (say) say('The API is offline — start <code>php cast start</code>.', 'warn');
  },

  /* M O D A L — the system dialog (replaces confirm / prompt; same answers, nicer and non-blocking)
   *   await UI.confirm(text, { title, ok, danger })    → true | false
   *   await UI.prompt(text, value, { title, ok })      → string | null
   *   await UI.choose(title, [[value, label, hint]], current) → value | null
   */
  modal({ title = '', html = '', input = null, choices = null, current = null, ok = 'OK', cancel = 'Cancel', danger = false, render = null, wide = false }) {
    return new Promise((resolve) => {
      const back = document.createElement('div');
      back.className = 'modal-back';
      back.innerHTML = `
        <div class="modal${wide ? ' wide' : ''}" role="dialog" aria-modal="true" aria-label="${UI.esc(title || 'Dialog')}">
          ${title ? `<div class="modal-title">${UI.esc(title)}</div>` : ''}
          ${html ? `<div class="modal-text">${html}</div>` : ''}
          ${input !== null ? `<input class="modal-input" value="${UI.esc(input)}" spellcheck="false">` : ''}
          ${choices ? `<div class="modal-choices">${choices.map(([v, label, hint]) => `
            <button type="button" class="modal-choice${String(v) === String(current) ? ' on' : ''}" data-value="${UI.esc(v)}">
              <b>${UI.esc(label)}</b>${hint ? `<span>${UI.esc(hint)}</span>` : ''}</button>`).join('')}</div>` : ''}
          ${render ? '<div class="modal-body"></div>' : ''}
          <div class="modal-actions">
            ${cancel ? `<button button="sm" data-modal="cancel">${UI.esc(cancel)}</button>` : ''}
            ${ok && !choices && !render ? `<button button="primary sm" class="${danger ? 'danger' : ''}" data-modal="ok">${UI.esc(ok)}</button>` : ''}
          </div>
        </div>`;
      const previous = document.activeElement;
      const field = back.querySelector('.modal-input');
      const close = (answer) => {
        document.removeEventListener('keydown', keys, true);
        back.classList.remove('open');
        setTimeout(() => back.remove(), 150);
        if (previous && previous.focus) previous.focus();
        resolve(answer);
      };
      const yes = () => close(field ? field.value : true);
      const no = () => close(field || choices ? null : false);
      const keys = (e) => {
        // a modal opened from a modal: only the top one answers
        if ([...document.querySelectorAll('.modal-back')].pop() !== back) return;
        if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); no(); }
        if (e.key === 'Enter' && !choices && !render && !e.target.closest('[data-modal="cancel"]')) { e.preventDefault(); e.stopPropagation(); yes(); }
      };
      back.addEventListener('mousedown', (e) => { if (e.target === back) no(); });
      back.addEventListener('click', (e) => {
        if (render && !e.target.closest('[data-modal]')) return; // the body handles its own clicks
        const b = e.target.closest('[data-modal], [data-value]');
        if (!b) return;
        if (b.dataset.value !== undefined) return close(choices.find(([v]) => String(v) === b.dataset.value)[0]);
        if (b.dataset.modal === 'ok') yes(); else no();
      });
      document.addEventListener('keydown', keys, true);
      document.body.appendChild(back);
      requestAnimationFrame(() => back.classList.add('open'));
      if (render) render(back.querySelector('.modal-body'), close);
      const focus = (render && back.querySelector('.modal-body input')) || field || back.querySelector('.modal-choice.on, .modal-choice, [data-modal="ok"], [data-modal="cancel"]');
      if (focus) { focus.focus(); if (field) field.select(); }
    });
  },
  confirm(text, { title = 'Are you sure?', ok = 'OK', danger = false } = {}) {
    return UI.modal({ title, html: UI.esc(text).replace(/\n/g, '<br>'), ok, danger });
  },
  prompt(text, value = '', { title = '', ok = 'OK' } = {}) {
    return UI.modal({ title, html: UI.esc(text), input: String(value ?? ''), ok });
  },
  choose(title, choices, current) {
    return UI.modal({ title, choices, current });
  },

  /* P R E V I E W — any asset (path under dist/ or URL) in a modal player, with a link to open it in a new tab */
  preview(src, title = '') {
    const ext = String(src).split(/[?#]/)[0].split('.').pop().toLowerCase();
    const type = (['mp3', 'ogg', 'oga', 'opus', 'wav', 'm4a', 'aac', 'flac'].includes(ext) ? 'audio'
      : ['mp4', 'm4v', 'mov', 'webm', 'mkv', 'ogv'].includes(ext) ? 'video' : 'image');
    const url = UI.esc(src);
    const player = type === 'audio' ? `<audio class="preview-media" src="${url}" controls autoplay></audio>`
      : type === 'video' ? `<video class="preview-media" src="${url}" controls autoplay playsinline></video>`
        : `<img class="preview-media" src="${url}" alt="">`;
    return UI.modal({
      title: title || String(src).split('/').pop(), wide: type !== 'audio', ok: '', cancel: 'Close',
      html: `<div class="preview-box">${player}</div>
        <div class="row small"><code class="preview-src">${url}</code>
        <a href="${url}" target="_blank" rel="noopener">Open in a new tab <i class='bx bx-link-external'></i></a></div>`,
    }).then((r) => { document.querySelectorAll('.preview-media').forEach((m) => m.pause && m.pause()); return r; });
  },

  /* P I C K E R — every page's composition <select aria-label="Composition"> (inside .side-pick) gets the Studio
   * look: the select stays (hidden) and keeps each page's own logic; the card shows the open composition and a
   * search modal picks another (sets the value + fires "change"). Labels follow the select and Keep.use(). */
  pickMeta(id) {
    const cached = Keep.read('cache.compositions');
    const c = cached && Array.isArray(cached.data) ? cached.data.find((x) => x.id === id) : null;
    return c ? [c.width && c.height ? `${c.width}×${c.height}` : '', c.fps ? `${c.fps} fps` : '',
      c.duration ? `${Math.round(c.duration * 10) / 10}s` : '', c.scenes != null ? `${c.scenes} scenes` : ''].filter(Boolean).join(' · ') : '';
  },
  pickers() {
    document.querySelectorAll('.side-pick select[aria-label="Composition"]').forEach((select) => {
      let card = select.nextElementSibling;
      if (!card || !card.classList.contains('comp-pick')) {
        select.hidden = true;
        card = document.createElement('button');
        card.type = 'button';
        card.className = 'comp-pick';
        card.title = 'Switch composition';
        card.addEventListener('click', () => UI.pickFrom(select));
        select.after(card);
      }
      const option = select.selectedOptions[0];
      const title = option && option.value ? option.textContent : (option ? option.textContent : '…');
      const html = `<span class="comp-pick-text"><span class="muted small">Composition</span><b>${UI.esc(title)}</b><span class="faint small">${UI.esc(UI.pickMeta(select.value))}</span></span><i class='bx bx-chevron-down'></i>`;
      if (card.innerHTML !== html) card.innerHTML = html;
      card.disabled = select.disabled || !select.options.length || !select.value;
    });
  },
  pickFrom(select) {
    const rows = [...select.options].filter((o) => o.value);
    return UI.modal({
      title: 'Compositions', wide: true, cancel: 'Close', ok: null,
      render: (body, close) => {
        body.innerHTML = `<div class="comp-tools"><div class="search-box"><i class='bx bx-search'></i><input type="search" placeholder="Search by title or id…" aria-label="Search"></div></div><div class="comp-list"></div>`;
        const list = body.querySelector('.comp-list');
        const search = body.querySelector('input');
        const paint = () => {
          const q = search.value.trim().toLowerCase();
          const shown = rows.filter((o) => !q || `${o.textContent} ${o.value}`.toLowerCase().includes(q));
          list.innerHTML = shown.length ? shown.map((o) => `
            <div class="comp-row${o.value === select.value ? ' on' : ''}">
              <button type="button" class="comp-open" data-open="${UI.esc(o.value)}"><b>${UI.esc(o.textContent)}</b>
                <span class="faint small">${UI.esc(o.value)}${UI.pickMeta(o.value) ? ` · ${UI.esc(UI.pickMeta(o.value))}` : ''}</span></button>
              ${o.value === select.value ? '<span class="chip ready">open</span>' : ''}
            </div>`).join('') : UI.empty(q ? 'Nothing matches.' : 'No compositions yet — make one in the Studio.', 'bx-movie');
        };
        search.addEventListener('input', paint);
        list.addEventListener('click', (e) => {
          const b = e.target.closest('[data-open]');
          if (!b) return;
          close();
          if (b.dataset.open === select.value) return;
          select.value = b.dataset.open;
          select.dispatchEvent(new Event('change', { bubbles: true }));
        });
        paint();
      },
    });
  },

  /* C O D E — the JSON editor: Ace (ace-builds 1.32.6, jsDelivr, version locked) over a <textarea>, loaded on first
   * use. The textarea stays the source: Ace writes into it on every change, and code that sets textarea.value /
   * focus() / setSelectionRange() reaches Ace. Without the CDN (offline) the plain textarea keeps working. */
  ACE: 'https://cdn.jsdelivr.net/npm/ace-builds@1.32.6/src-min-noconflict/',
  code(area, { onApply } = {}) {
    if (area.ace || area.aceLoading) return area.aceLoading || Promise.resolve(area.ace);
    const load = () => new Promise((resolve, reject) => {
      if (window.ace) return resolve(window.ace);
      const s = document.createElement('script');
      s.src = `${UI.ACE}ace.js`;
      s.onload = () => resolve(window.ace);
      s.onerror = () => reject(new Error('Ace did not load'));
      document.head.appendChild(s);
    });
    area.aceLoading = load().then((ace) => {
      ace.config.set('basePath', UI.ACE);
      const host = document.createElement('div');
      host.className = 'ace-host';
      area.after(host);
      const ed = ace.edit(host, {
        mode: 'ace/mode/json', theme: 'ace/theme/tomorrow_night', tabSize: 2, useSoftTabs: true, showPrintMargin: false,
        fontSize: '12.5px', fontFamily: 'var(--font-code), monospace', wrap: false, foldStyle: 'markbeginend',
        highlightActiveLine: true, scrollPastEnd: 0.3,
      });
      const proto = Object.getOwnPropertyDescriptor(HTMLTextAreaElement.prototype, 'value');
      let syncing = false;
      ed.session.setValue(proto.get.call(area));
      ed.session.on('change', () => {
        if (syncing) return;
        proto.set.call(area, ed.getValue());
        area.dispatchEvent(new Event('input', { bubbles: true }));
      });
      // code that writes the textarea updates Ace (keeping the cursor line when it can)
      Object.defineProperty(area, 'value', {
        configurable: true,
        get: () => proto.get.call(area),
        set: (v) => {
          proto.set.call(area, v);
          if (ed.getValue() === v) return;
          syncing = true;
          const at = ed.getCursorPosition();
          ed.session.setValue(v);
          ed.moveCursorToPosition(at);
          syncing = false;
        },
      });
      area.focus = () => ed.focus();
      area.setSelectionRange = (a) => {
        const p = ed.session.doc.indexToPosition(a, 0);
        ed.gotoLine(p.row + 1, p.column, false);
        ed.scrollToLine(Math.max(0, p.row - 4), false, false, () => {});
      };
      ed.commands.addCommand({ name: 'apply', bindKey: { win: 'Ctrl-Enter', mac: 'Cmd-Enter' }, exec: () => onApply && onApply() });
      ed.commands.removeCommand('gotoline'); // Ctrl+L stays the browser's
      area.hidden = true;
      area.ace = ed;
      return ed;
    }).catch((e) => { area.aceLoading = null; console.warn(e.message); return null; });
    return area.aceLoading;
  },

  /* U P L O A D — send one File as a raw body to an api route (…?name= added); returns the data */
  async upload(route, file) {
    const res = await fetch(`api/${route}${route.includes('?') ? '&' : '?'}name=${encodeURIComponent(file.name)}`, {
      method: 'POST', headers: { 'Content-Type': file.type || 'application/octet-stream' }, body: file,
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || json.error) throw new Error((json.error && json.error.message) || `HTTP ${res.status}`);
    return json.data;
  },

  loading: 0,
  load(step) {
    UI.loading = Math.max(0, UI.loading + step);
    const bar = UI.$('#loadbar');
    if (bar) bar.classList.toggle('on', UI.loading > 0);
    document.documentElement.classList.toggle('is-busy', UI.loading > 0);
  },
};

/* C L E A N U P — media no composition or story uses (only existing API calls)
 *   reads every composition + story, collects every string in them, then compares:
 *   uploads + music + sounds by path (music also by its source url / openverse id),
 *   remote copies by sha1(url) (Media names them by the first 20 hex of it),
 *   proxies cannot be matched (their name hashes the server path + mtime) — listed apart, never pre-selected:
 *   they are re-made when a video is used again. Narration files have no list API, so they are not touched.
 */
const Cleanup = {
  norm: (s) => String(s).trim().replace(/^(\.\/|\/)+/, '').replace(/^dist\//, ''),

  async sha1(text) {
    if (!(window.crypto && crypto.subtle)) return null; // http on a LAN address: no WebCrypto
    const buf = await crypto.subtle.digest('SHA-1', new TextEncoder().encode(text));
    return [...new Uint8Array(buf)].map((b) => b.toString(16).padStart(2, '0')).join('');
  },

  async scan() {
    const get = (route) => UI.api(route, null, 'GET');
    const [list, stories, assets, music, sounds] = await Promise.all([
      get('compositions'), get('stories').catch(() => []), get('assets'),
      get('music').catch(() => []), get('music?kind=sound').catch(() => []),
    ]);
    const failed = [];
    const docs = await Promise.all([
      ...list.map((c) => get(`composition?id=${encodeURIComponent(c.id)}`).catch(() => { failed.push(c.id); return null; })),
      ...stories.map((s) => get(`story?id=${encodeURIComponent(s.id)}`).catch(() => { failed.push(`story ${s.id}`); return null; })),
    ]);
    // every string anywhere in a composition or story counts as a reference
    const strings = new Set();
    const walk = (v) => {
      if (typeof v === 'string') { if (v) strings.add(Cleanup.norm(v)); return; }
      if (Array.isArray(v)) return v.forEach(walk);
      if (v && typeof v === 'object') Object.values(v).forEach(walk);
    };
    docs.forEach(walk);
    const urls = [...strings].filter((s) => /^https?:\/\//i.test(s));
    const hashes = new Set((await Promise.all(urls.map(Cleanup.sha1))).filter(Boolean).map((h) => h.slice(0, 20)));
    const noCrypto = urls.length > 0 && !(window.crypto && crypto.subtle);
    const used = (src) => strings.has(Cleanup.norm(src));
    const base = (file) => String(file).replace(/\.[^.]+$/, '');

    const item = (group, x, extra = {}) => ({ group, src: x.src, file: x.file, bytes: x.bytes || 0, ...extra });
    const out = { failed, noCrypto, groups: { uploads: [], remote: [], music: [], sounds: [], proxy: [] } };
    assets.forEach((a) => {
      if (a.folder === 'proxy') return out.groups.proxy.push(item('proxy', a));
      if (a.folder === 'remote') {
        if (!used(a.src) && !noCrypto && !hashes.has(base(a.file))) out.groups.remote.push(item('remote', a));
        return undefined;
      }
      if (!used(a.src)) out.groups.uploads.push(item('uploads', a));
      return undefined;
    });
    const inLibrary = (e) => used(e.src) || (e.url && strings.has(Cleanup.norm(e.url))) || (e.id && strings.has(`openverse:${e.id}`));
    music.forEach((e) => { if (!inLibrary(e)) out.groups.music.push(item('music', e, { kind: 'music', title: e.title })); });
    sounds.forEach((e) => { if (!inLibrary(e)) out.groups.sounds.push(item('sounds', e, { kind: 'sound', title: e.title })); });
    return out;
  },

  /** Throws unless the server says the file is gone (Orphic.api does not throw on removed:false). */
  async remove(x) {
    const out = x.kind
      ? await UI.api(`music?file=${encodeURIComponent(x.file)}&kind=${x.kind}`, null, 'DELETE')
      : await UI.api(`assets?src=${encodeURIComponent(x.src)}`, null, 'DELETE');
    if (!out || !out.removed) throw new Error('not deleted — the file may be in use (close the Studio preview / player) or read-only');
  },

  GROUPS: [
    ['uploads', 'Uploads', 'dist/assets/media — your files no composition uses'],
    ['remote', 'Remote copies', 'dist/assets/media/remote — cached from URLs no composition uses'],
    ['music', 'Music library', 'dist/assets/music'],
    ['sounds', 'Sound library', 'dist/assets/sounds'],
    ['proxy', 'Video proxies', 'dist/assets/media/proxy — cannot be matched; re-made when a video is used again'],
  ],

  open() {
    return UI.modal({
      title: 'Clean up media',
      wide: true,
      cancel: 'Close',
      ok: null,
      render: async (body, close) => {
        body.innerHTML = '<div class="skeleton"></div><div class="skeleton"></div><div class="skeleton"></div>';
        let scan;
        try {
          scan = await Cleanup.scan();
        } catch (e) {
          body.innerHTML = UI.empty(`Could not scan: ${UI.esc(e.message)}`, 'bx-error');
          return;
        }
        const all = Cleanup.GROUPS.flatMap(([g]) => scan.groups[g]);
        const safe = !scan.failed.length; // a composition that could not be read might use a file
        const notes = [
          scan.failed.length ? `<span class="warn">Could not read ${UI.esc(scan.failed.join(', '))} — nothing is pre-selected.</span>` : '',
          scan.noCrypto ? '<span class="warn">This address has no WebCrypto (plain http) — remote copies are kept.</span>' : '',
          'Narration files are not checked (no API to list them).',
        ].filter(Boolean).join('<br>');
        if (!all.length) {
          body.innerHTML = UI.empty('Nothing to clean — every file is used.', 'bx-check-circle') + `<div class="note small">${notes}</div>`;
          return;
        }
        body.innerHTML = `
          <div class="note small">${notes}</div>
          <div class="clean-list">${Cleanup.GROUPS.map(([g, label, hint]) => {
            const rows = scan.groups[g];
            if (!rows.length) return '';
            const on = safe && g !== 'proxy';
            return `<div class="clean-group" data-group="${g}">
              <label class="clean-head"><input type="checkbox" data-all="${g}"${on ? ' checked' : ''}>
                <b>${UI.esc(label)}</b><span class="faint small">${rows.length} · ${UI.size(rows.reduce((s, x) => s + x.bytes, 0))}</span></label>
              <div class="faint small clean-hint">${UI.esc(hint)}</div>
              ${rows.map((x, i) => `<label class="clean-row"><input type="checkbox" data-g="${g}" data-i="${i}"${on ? ' checked' : ''}>
                <span class="clean-name" title="${UI.esc(x.src)}">${UI.esc(x.title && x.title !== x.file ? `${x.title} · ${x.file}` : x.file)}</span>
                <span class="faint small">${UI.size(x.bytes)}</span></label>`).join('')}
            </div>`;
          }).join('')}</div>
          <div class="clean-foot"><span class="small muted" data-total></span>
            <button type="button" button="primary sm" class="danger" data-act="delete"><i class='bx bx-trash'></i> Delete selected</button></div>`;
        const picked = () => [...body.querySelectorAll('input[data-g]:checked')].map((c) => scan.groups[c.dataset.g][Number(c.dataset.i)]);
        const total = () => {
          const p = picked();
          body.querySelector('[data-total]').textContent = `${p.length} file(s) · ${UI.size(p.reduce((s, x) => s + x.bytes, 0)) || '0 KB'}`;
          body.querySelector('[data-act="delete"]').disabled = !p.length;
        };
        body.addEventListener('change', (e) => {
          const g = e.target.dataset.all;
          if (g) body.querySelectorAll(`input[data-g="${g}"]`).forEach((c) => { c.checked = e.target.checked; });
          total();
        });
        body.querySelector('[data-act="delete"]').addEventListener('click', async (e) => {
          const button = e.currentTarget; // gone after the first await
          const p = picked();
          const bytes = p.reduce((s, x) => s + x.bytes, 0);
          if (!p.length || !(await UI.confirm(`${p.length} file(s), ${UI.size(bytes)}. This cannot be undone.`, { title: 'Delete these files?', ok: 'Delete', danger: true }))) return;
          let done = 0;
          const errors = [];
          await UI.press(button, async () => {
            for (const x of p) {
              try { await Cleanup.remove(x); done++; } catch (err) { errors.push(`${x.file}: ${err.message}`); }
            }
          });
          ['cache.assets', 'cache.music', 'cache.sounds'].forEach((k) => Keep.drop(k));
          const freed = p.filter((x) => !errors.some((m) => m.startsWith(`${x.file}:`))).reduce((s, x) => s + x.bytes, 0);
          body.innerHTML = UI.empty(`Deleted ${done} of ${p.length} file(s)${done ? ` · ${UI.size(freed)} freed` : ''}.`, errors.length ? 'bx-error' : 'bx-check-circle')
            + (errors.length ? `<div class="note small warn">${errors.map(UI.esc).join('<br>')}</div>` : '')
            + '<div class="row"><button type="button" button="sm" data-act="rescan"><i class=\'bx bx-refresh\'></i> Scan again</button></div>';
          body.querySelector('[data-act="rescan"]').addEventListener('click', () => { close(); Cleanup.open(); });
        });
        total();
      },
    });
  },
};

/* every api/ request lights the load bar — the request itself is untouched */
(function () {
  const fetch = window.fetch.bind(window);
  window.fetch = (input, init) => {
    const url = typeof input === 'string' ? input : (input && input.url) || '';
    if (!/(^|\/)api\//.test(url)) return fetch(input, init);
    UI.load(1);
    return fetch(input, init).finally(() => UI.load(-1));
  };
})();

/* bootStudio — the page as it boots (runs only on its route) */
function bootStudio() {
/*
 * O R P H I C — Studio
 * The web UI around the engine, organized as ExuraJS modules:
 *   health · library · editor · inspector · timeline · exporter
 * The transport (play, seek, scrub) talks to the Orphic.Player directly.
 */
(function () {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);

  const Studio = {
    base: '',
    online: false,
    engine: new Orphic.Engine($('#canvas')),
    player: null,
    composition: null,
  };
  Studio.player = new Orphic.Player(Studio.engine);

  const pad = (n, size = 2) => String(Math.floor(n)).padStart(size, '0');
  const clock = (s) => `${pad(s / 60)}:${pad(s % 60)}.${pad((s % 1) * 100)}`;
  const kb = (bytes) => (bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.round(bytes / 1024)} KB`);

  /** Fallback when the API is not running (the page opened as a plain file or on a static host). */
  const STARTER = {
    id: 'hello-orphic',
    title: 'Hello Orphic',
    width: 1920, height: 1080, fps: 30, theme: 'midnight', background: '$bg',
    overlay: { grain: 0.05, vignette: 0.45 },
    scenes: [{
      id: 'intro', duration: 4,
      background: { base: '$bg', blobs: ['$primary/60', '$accent/50', '$surface'] },
      camera: { zoom: [1, 1.06] },
      elements: [
        { type: 'particles', mode: 'bokeh', colors: ['$primary', '$accent'], count: 14 },
        { type: 'text', content: 'Hello, World!', x: '50%', y: '50%', fontSize: 150, fontWeight: 800,
          in: { preset: 'mask-up', split: 'word', delay: 0.3 }, out: 'fade' },
      ],
    }],
  };

  /* ─────────────────────────── load / apply ─────────────────────────── */

  async function load(composition, { keepFrame = false } = {}) {
    const frame = Studio.player.frame;
    Studio.player.pause();
    const stage = $('#stage');
    const slow = setTimeout(() => stage.classList.add('is-loading'), 250);
    const c = await Studio.engine.load(composition).finally(() => { clearTimeout(slow); stage.classList.remove('is-loading'); });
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
    health.state.set('version', Orphic.version);

    health.check = async () => {
      try {
        const data = await Keep.fresh('status', () => Orphic.api(Studio.base, 'status', null, 'GET'), 30000);
        Studio.online = true;
        Orphic.MEDIA.proxy = true; // images / videos / audio through api/media (cached, seekable, same origin)
        Studio.ffmpeg = data.ffmpeg;
        health.state.set('api', 'on');
        health.state.set('ffmpeg', data.ffmpeg ? 'on' : 'off');
        health.state.set('version', data.version);
        UI.online(data.version);
      } catch (e) {
        Studio.online = false;
        UI.offline();
      }
    };
  });

  Exura.module(function library() {
    library.state.set('select', '<select disabled><option>…</option></select>');
    library.state.set('version', 0);
    library.effect(() => library.render(), ['select']);

    library.list = [];

    const meta = (c) => [c.width && c.height ? `${c.width}×${c.height}` : '', c.fps ? `${c.fps} fps` : '',
      c.duration ? `${Math.round(c.duration * 10) / 10}s` : '', c.scenes != null ? `${c.scenes} scenes` : ''].filter(Boolean).join(' · ');

    /** The side panel shows the open composition as one button; the list lives in a modal. */
    library.paint = (current) => {
      const c = library.list.find((x) => x.id === current);
      const open = Studio.composition;
      const title = c ? c.title || c.id : open ? open.title || open.id : '…';
      const info = c ? meta(c) : current ? 'not saved yet' : '';
      library.state.set('select', `
        <button type="button" class="comp-pick" onclick="library.browse()" title="Switch, create or delete compositions">
          <span class="comp-pick-text"><span class="muted small">Composition</span><b>${esc(title)}</b><span class="faint small">${esc(info)}</span></span>
          <i class='bx bx-chevron-down'></i>
        </button>`);
    };

    library.remove = async (id) => {
      await Orphic.api(Studio.base, `composition?id=${encodeURIComponent(id)}`, null, 'DELETE');
      Keep.drop('cache.compositions');
      await library.refresh();
      if (Studio.composition && Studio.composition.id === id) {
        // the open one is gone: open the next, or the starter
        if (library.list[0]) await library.open(library.list[0].id);
        else { await load(STARTER); editor.setSource(STARTER); library.paint(STARTER.id); }
      }
      editor.say(`Deleted <code>storage/compositions/${esc(id)}.json</code>.`, 'ok');
    };

    library.browse = () => UI.modal({
      title: 'Compositions',
      wide: true,
      cancel: 'Close',
      ok: null,
      render: (body, close) => {
        body.innerHTML = `
          <div class="comp-tools">
            <div class="search-box"><i class='bx bx-search'></i><input type="search" placeholder="Search by title or id…" aria-label="Search"></div>
            <button type="button" button="sm" class="icon" data-act="reload" title="Reload the list"><i class='bx bx-refresh'></i></button>
            <button type="button" button="primary sm" data-act="new"><i class='bx bx-plus'></i> New</button>
          </div>
          <div class="comp-list"></div>`;
        const list = body.querySelector('.comp-list');
        const search = body.querySelector('input');
        const paint = () => {
          const q = search.value.trim().toLowerCase();
          const current = Studio.composition && Studio.composition.id;
          const rows = library.list.filter((c) => !q || `${c.title} ${c.id}`.toLowerCase().includes(q));
          list.innerHTML = !Studio.online
            ? UI.empty('The API is offline — start <code>php cast start</code> to list and save compositions.', 'bx-wifi-off')
            : rows.length ? rows.map((c) => `
              <div class="comp-row${c.id === current ? ' on' : ''}">
                <button type="button" class="comp-open" data-open="${esc(c.id)}">
                  <b>${esc(c.title || c.id)}</b>
                  <span class="faint small">${esc(c.id)}${meta(c) ? ` · ${esc(meta(c))}` : ''}</span>
                </button>
                ${c.id === current ? '<span class="chip ready">open</span>' : ''}
                <button type="button" button="sm" class="icon" data-delete="${esc(c.id)}" title="Delete this composition"><i class='bx bx-trash'></i></button>
              </div>`).join('')
              : UI.empty(q ? 'Nothing matches.' : 'No compositions yet — press <b>New</b>.', 'bx-movie');
        };
        search.addEventListener('input', paint);
        body.addEventListener('click', async (e) => {
          const b = e.target.closest('[data-open], [data-delete], [data-act]');
          if (!b) return;
          if (b.dataset.open) { close(); return library.open(b.dataset.open); }
          if (b.dataset.act === 'new') { close(); return library.create(); }
          if (b.dataset.act === 'reload') {
            Keep.drop('cache.compositions');
            await UI.press(b, library.refresh);
            return paint();
          }
          if (b.dataset.delete) {
            const c = library.list.find((x) => x.id === b.dataset.delete) || { id: b.dataset.delete };
            const yes = await UI.confirm(`"${c.title || c.id}" — storage/compositions/${c.id}.json is deleted. Renders, voices and media files stay.`,
              { title: 'Delete composition?', ok: 'Delete', danger: true });
            if (!yes) return;
            await UI.press(b, library.remove, c.id).catch((err) => editor.say(esc(err.message), 'error'));
            paint();
          }
        });
        paint();
      },
    });

    library.refresh = async () => {
      if (!Studio.online) return library.paint(Studio.composition && Studio.composition.id);
      library.list = await Keep.fresh('compositions', () => Orphic.api(Studio.base, 'compositions', null, 'GET')).catch(() => []);
      library.paint(Studio.composition && Studio.composition.id);
    };

    library.open = async (id) => {
      try {
        const c = Studio.online ? await Orphic.api(Studio.base, `composition?id=${encodeURIComponent(id)}`, null, 'GET') : STARTER;
        await load(c);
        editor.setSource(c);
        editor.say(`Opened <b>${esc(c.title)}</b>.`, 'ok');
        Keep.use(c.id);
        library.paint(c.id);
      } catch (e) {
        editor.say(esc(e.message), 'error');
      }
    };

    library.create = async () => {
      const id = await UI.prompt('Letters, numbers and dashes.', `video-${Date.now().toString(36)}`, { title: 'New composition', ok: 'Next' });
      if (!id) return;
      // the size is chosen once, at the start: compositions are designed for one format
      const names = Object.keys(Orphic.FORMATS);
      const format = await UI.choose('What is the video for?',
        names.map((n) => [n, n, `${Orphic.FORMATS[n][0]}×${Orphic.FORMATS[n][1]} · ${Orphic.FORMATS[n][3]}`]), 'landscape');
      if (format === null) return;
      const c = { ...JSON.parse(JSON.stringify(STARTER)), id: Orphic.slug(id), title: id, format };
      delete c.width;
      delete c.height;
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
      source.value = JSON.stringify(UI.order(clean), null, 2);
      form.schedule();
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
      if (c) source.value = JSON.stringify(UI.order(c), null, 2);
    };

    editor.apply = async () => {
      const c = editor.read();
      if (!c) return null;
      if (Studio.online) {
        const check = await Orphic.api(Studio.base, 'validate', c).catch((e) => ({ valid: false, errors: [e.message] }));
        if (!check.valid) {
          editor.say(`<ul>${check.errors.map((m) => `<li>${esc(m)}</li>`).join('')}</ul>`, 'error');
          return null;
        }
      }
      await load(c, { keepFrame: true });
      editor.say('Applied.', 'ok');
      form.schedule();
      return c;
    };

    editor.save = async () => {
      const c = await editor.apply();
      if (!c) return;
      if (!Studio.online) return editor.say('Applied locally — start <code>php cast serve</code> to save.', 'info');
      try {
        const saved = await Orphic.api(Studio.base, 'composition', c);
        // audio links (URL / openverse:<id>) were imported into the libraries: show their local paths
        const srcs = (x) => JSON.stringify([...(x.audio || []), ...(x.sounds || [])].map((t) => (typeof t === 'string' ? t : t && t.src)));
        if (srcs(saved) !== srcs(c)) {
          editor.setSource(UI.strip({ ...saved }));
          await load(saved, { keepFrame: true });
        }
        editor.say(`Saved <code>storage/compositions/${esc(saved.id)}.json</code>.`, 'ok');
        Keep.use(saved.id);
        Keep.drop('cache.compositions');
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
    inspector.state.set('name', '–');
    inspector.state.set('facts', '');
    inspector.effect(() => inspector.render());

    const FPS = [24, 25, 30, 50, 60];
    const options = (list, current) => list.map(([v, label]) => `<option value="${esc(v)}"${String(v) === String(current ?? '') ? ' selected' : ''}>${esc(label)}</option>`).join('');

    inspector.show = (c) => {
      const raw = c; // the loaded composition keeps theme and format as written
      const format = raw.format && Orphic.FORMATS[raw.format] ? raw.format : '';
      inspector.state.set('name', c.title);
      inspector.state.set('facts', `
        <dl class="facts">
          <dt>Title</dt><dd><input data-key="title" value="${esc(c.title)}" aria-label="Title"></dd>
          <dt>Grade</dt><dd><select data-key="grade" aria-label="Color grade">${options([['', 'none'], ...Object.keys(Orphic.GRADES).map((g) => [g, g])], typeof raw.grade === 'string' ? raw.grade : raw.grade ? raw.grade.preset : '')}</select></dd>
          <dt>Fonts</dt><dd><input data-key="fonts" value="${esc((raw.fonts || []).filter((f) => f.google).map((f) => f.google).join(', '))}" placeholder="Google Fonts, e.g. Bebas Neue, Inter" aria-label="Google Fonts"></dd>
          <dt>Safe area</dt><dd><select data-key="safe" aria-label="Safe area">${options([['on', 'on (margins)'], ['off', 'off']], raw.safe === false ? 'off' : 'on')}</select></dd>
          <dt>Theme</dt><dd><select data-key="theme" aria-label="Theme">${options([['', 'none'], ...Object.keys(Orphic.THEMES).map((t) => [t, t])], typeof raw.theme === 'string' ? raw.theme : raw.theme ? raw.theme.base : '')}</select></dd>
          <dt>Frame rate</dt><dd><select data-key="fps" aria-label="Frame rate">${options([...new Set([...FPS, c.fps])].sort((a, b) => a - b).map((f) => [f, `${f} fps`]), c.fps)}</select></dd>
          <dt>Format</dt><dd>${format ? esc(format) : 'custom'} · ${c.width} × ${c.height}</dd>
          <dt>Duration</dt><dd>${c.duration} s</dd>
          <dt>Frames</dt><dd>${Math.ceil(c.duration * c.fps)}</dd>
          <dt>Scenes</dt><dd>${c.scenes.length}</dd>
          <dt>Audio</dt><dd>${c.audio.length ? `${c.audio.length} track(s)` : 'none'}</dd>
          <dt>Voices</dt><dd>${(c.voices || []).length + c.scenes.filter((s) => s.narration && String(s.narration.text || '').trim()).length || 'none'}</dd>
          <dt>Sounds</dt><dd>${(c.sounds || []).length || 'none'}</dd>
        </dl>`);
    };

    // a setting changed: write it into the JSON and preview (Save keeps it)
    document.querySelector('exura-inspector').addEventListener('change', async (e) => {
      const key = e.target.dataset && e.target.dataset.key;
      if (!key) return;
      const c = editor.read();
      if (!c) return;
      const value = e.target.value;
      if (key === 'fps') c.fps = Number(value);
      else if (key === 'theme') { if (value) c.theme = value; else delete c.theme; }
      else if (key === 'grade') {
        if (!value) delete c.grade;
        else if (c.grade && typeof c.grade === 'object') c.grade.preset = value;
        else c.grade = value;
      }
      else if (key === 'fonts') {
        const files = (c.fonts || []).filter((f) => typeof f === 'object' && f.src);
        const google = value.split(',').map((v) => v.trim()).filter(Boolean);
        c.fonts = [...files, ...google];
        if (!c.fonts.length) delete c.fonts;
      }
      else if (key === 'safe') { if (value === 'off') c.safe = false; else delete c.safe; }
      else c[key] = value;
      editor.setSource(c);
      if (await editor.apply()) editor.say(`${key === 'fps' ? 'Frame rate' : key[0].toUpperCase() + key.slice(1)} changed — <b>Save</b> to keep it.`, 'ok');
    });
  });


  /* ───────────────────── form view (Form | JSON) ─────────────────────
   * The JSON in #source stays the one source: the form reads it, a change writes only the key
   * it shows (editor.read → set → setSource → apply, like the inspector), everything else is kept.
   * Animated values / objects are not flattened: they get a button that jumps to them in the JSON. */

  const form = (() => {
    const view = $('#form-view');
    const panel = $('.panel.editor');
    const source = $('#source');
    const opened = new Set([0]);
    const TRANSITIONS = ['none', 'fade', 'slide-left', 'slide-right', 'slide-up', 'slide-down', 'zoom', 'zoom-out',
      'wipe-left', 'wipe-right', 'wipe-up', 'wipe-down', 'circle', 'blur', 'flash', 'dip'];
    const SHOWN = { text: ['content', 'fontSize', 'fontWeight', 'color', 'fontFamily'], image: ['src', 'fit'], video: ['src', 'fit', 'volume'] };
    const SKIP = new Set(['type', 'id', 'in', 'out', 'loop', 'x', 'y']);
    let mode = 'measure'; // the Studio opens on Measure
    let queued = false;
    let active = -1;

    const read = () => { try { return JSON.parse(source.value); } catch (e) { return null; } };
    const plain = (v) => v == null || ['string', 'number', 'boolean'].includes(typeof v);
    const label = (key) => key.replace(/([A-Z])/g, ' $1').replace(/^./, (s) => s.toUpperCase());

    /** One labelled input bound to a JSON path (data-path) with a value kind (data-type). */
    function field(name, path, value, { type = 'text', options = null, wide = false, area = false, hint = '' } = {}) {
      const cls = `ff${wide || area ? ' wide' : ''}`;
      if (!plain(value) && !['preset', 'transition', 'narration'].includes(type)) {
        // an empty list (e.g. "animation": [] that normalize writes) is nothing yet, not "animated"
        const what = Array.isArray(value) ? (value.length ? `${value.length} step${value.length > 1 ? 's' : ''}` : 'none') : 'object';
        return `<div class="${cls}"><span>${esc(name)}</span><button type="button" class="ff-json" data-jump="${esc(path)}"><i class='bx bx-code-curly'></i> ${what} — edit in JSON</button></div>`;
      }
      const v = value ?? '';
      let input;
      if (options) {
        const list = options.map((o) => (Array.isArray(o) ? o : [o, o || '—']));
        if (v !== '' && !list.some(([x]) => String(x) === String(v))) list.push([v, v]);
        input = `<select data-path="${esc(path)}" data-type="${type}">${UI.options(list, v)}</select>`;
      } else if (area) {
        input = `<textarea rows="2" data-path="${esc(path)}" data-type="${type}" placeholder="${esc(hint)}">${esc(v)}</textarea>`;
      } else if (type === 'bool') {
        input = `<input type="checkbox" data-path="${esc(path)}" data-type="bool"${v ? ' checked' : ''}>`;
      } else {
        input = `<input${type === 'number' ? ' type="number" step="any"' : ''} data-path="${esc(path)}" data-type="${type}" value="${esc(v)}" placeholder="${esc(hint)}">`;
      }
      return `<label class="${cls}${type === 'bool' ? ' ff-bool' : ''}"><span>${esc(name)}</span>${input}</label>`;
    }

    const presetOf = (v) => (v && typeof v === 'object' ? v.preset || '' : v || '');
    const presets = () => ['', ...Object.keys(Orphic.PRESETS)];

    function element(el, i, j) {
      const p = `scenes.${i}.elements.${j}`;
      const shown = SHOWN[el.type] || [];
      const rows = [];
      shown.forEach((k) => {
        if (k === 'content') rows.push(field('Text', `${p}.content`, el.content, { area: true }));
        else if (k === 'src') rows.push(field('Source', `${p}.src`, el.src, { wide: true, hint: 'https://… or assets/…' }));
        else if (k === 'fit') rows.push(field('Fit', `${p}.fit`, el.fit, { options: ['', 'cover', 'contain', 'fill'] }));
        else if (k === 'fontSize' || k === 'fontWeight' || k === 'volume') rows.push(field(label(k), `${p}.${k}`, el[k], { type: 'number' }));
        else rows.push(field(label(k), `${p}.${k}`, el[k], { hint: k === 'color' ? '$text' : '' }));
      });
      rows.push(field('X', `${p}.x`, el.x, { hint: '50%' }), field('Y', `${p}.y`, el.y, { hint: '50%' }));
      // every other plain key the element has (shapes, particles, …) — nothing is guessed
      Object.keys(el).filter((k) => !SKIP.has(k) && !shown.includes(k)).forEach((k) => {
        rows.push(field(label(k), `${p}.${k}`, el[k], { type: typeof el[k] === 'number' ? 'number' : typeof el[k] === 'boolean' ? 'bool' : 'text' }));
      });
      rows.push(field('In', `${p}.in`, presetOf(el.in), { type: 'preset', options: presets() }),
        field('Out', `${p}.out`, presetOf(el.out), { type: 'preset', options: presets() }));
      const title = el.type === 'text' ? String(el.content ?? '').split('\n')[0] : el.src ? String(el.src).split('/').pop() : el.mode || '';
      return `<div class="fe" data-path="${esc(p)}">
        <div class="fe-head">
          <span class="asset-kind ${esc(el.type)}">${esc(el.type || '?')}</span>
          <span class="fe-title">${esc(title)}</span>
          <span class="actions">
            <button type="button" button="sm" class="icon" data-jump="${esc(p)}" title="Show in the JSON"><i class='bx bx-code-curly'></i></button>
            <button type="button" button="sm" class="icon" data-act="el-remove" data-i="${i}" data-j="${j}" title="Delete this element"><i class='bx bx-trash'></i></button>
          </span>
        </div>
        <div class="fgrid">${rows.join('')}</div>
      </div>`;
    }

    function scene(s, i) {
      const p = `scenes.${i}`;
      const els = Array.isArray(s.elements) ? s.elements : [];
      const narration = s.narration && typeof s.narration === 'object' ? s.narration.text : s.narration;
      return `<details class="fs${i === active ? ' active' : ''}" data-i="${i}"${opened.has(i) ? ' open' : ''}>
        <summary>
          <span class="scene-no">${i + 1}</span>
          <b class="fs-id">${esc(s.id || `scene-${i + 1}`)}</b>
          <span class="faint small">${Number(s.duration) || 0}s · ${els.length} el${s.template ? ` · ${esc(s.template)}` : ''}</span>
          <button type="button" button="sm" class="icon fs-play" data-act="play" data-i="${i}" title="Play from this scene"><i class='bx bx-play'></i></button>
        </summary>
        <div class="fs-body">
          <div class="fgrid">
            ${field('Id', `${p}.id`, s.id)}
            ${field('Duration (s)', `${p}.duration`, s.duration, { type: 'number' })}
            ${field('Template', `${p}.template`, s.template, { options: ['', ...Object.keys(Orphic.TEMPLATES)] })}
            ${field('Transition', `${p}.transition`, s.transition ? s.transition.type || 'fade' : '', { type: 'transition', options: ['', ...TRANSITIONS] })}
            ${field('Background', `${p}.background`, s.background, { wide: true, hint: '$bg' })}
            ${field('Narration', `${p}.narration`, narration, { type: 'narration', area: true, hint: 'What is said in this scene (voice on the Voice page)' })}
          </div>
          <div class="fs-els">${els.map((el, j) => element(el, i, j)).join('')}</div>
          <div class="row">
            <button type="button" button="sm" data-act="el-add" data-i="${i}"><i class='bx bx-text'></i> Text</button>
            <button type="button" button="sm" data-jump="${p}"><i class='bx bx-code-curly'></i> Scene JSON</button>
          </div>
        </div>
      </details>`;
    }

    function audio(t, i) {
      const p = `audio.${i}`;
      return `<div class="fe">
        <div class="fe-head">
          <span class="asset-kind audio">${t.music ? 'music' : 'audio'}</span>
          <span class="fe-title" title="${esc(t.src || '')}">${esc(t.title || String(t.src || '').split('/').pop())}</span>
          <span class="actions"><button type="button" button="sm" class="icon" data-act="audio-remove" data-i="${i}" title="Remove this track"><i class='bx bx-trash'></i></button></span>
        </div>
        <div class="fgrid">
          ${field('Volume', `${p}.volume`, t.volume, { type: 'number' })}
          ${field('Start (s)', `${p}.start`, t.start, { type: 'number' })}
          ${field('Fade in', `${p}.fadeIn`, t.fadeIn, { type: 'number' })}
          ${field('Fade out', `${p}.fadeOut`, t.fadeOut, { type: 'number' })}
          ${field('Duck', `${p}.duck`, t.duck, { type: 'number' })}
          ${field('Loop', `${p}.loop`, t.loop, { type: 'bool' })}
        </div>
      </div>`;
    }

    /** The "from scene" choices of a voice / sound: the start of the video, or a scene (its start then counts from there). */
    const anchors = (c) => [['', 'start of the video'], ...(Array.isArray(c.scenes) ? c.scenes : []).map((s, i) => {
      const id = String(s.id ?? `scene-${i + 1}`);
      return [id, `scene ${i + 1} · ${id}`];
    })];

    function voiceItem(v, k, c) {
      const p = `voices.${k}`;
      return `<div class="fe">
        <div class="fe-head">
          <span class="asset-kind voice">voice</span>
          <span class="fe-title">${esc(v.id || `voice-${k + 1}`)}</span>
          <span class="faint small">${v.src ? 'made' : 'not made yet'}</span>
          <span class="actions"><button type="button" button="sm" class="icon" data-act="voice-remove" data-i="${k}" title="Remove this voice"><i class='bx bx-trash'></i></button></span>
        </div>
        <div class="fgrid">
          ${field('Text', `${p}.text`, v.text, { type: 'voicetext', area: true, hint: 'What is said (made on the Voice page)' })}
          ${field('Start (s)', `${p}.start`, v.start, { type: 'number' })}
          ${field('From', `${p}.scene`, v.scene ?? '', { type: 'anchor', options: anchors(c) })}
        </div>
      </div>`;
    }

    function soundItem(s, k, c) {
      const p = `sounds.${k}`;
      return `<div class="fe">
        <div class="fe-head">
          <span class="asset-kind sound">sound</span>
          <span class="fe-title" title="${esc(s.src || '')}">${esc(s.title || String(s.src || '').split('/').pop() || s.id || `sound-${k + 1}`)}</span>
          <span class="actions"><button type="button" button="sm" class="icon" data-act="sound-remove" data-i="${k}" title="Remove this sound"><i class='bx bx-trash'></i></button></span>
        </div>
        <div class="fgrid">
          ${field('Start (s)', `${p}.start`, s.start, { type: 'number' })}
          ${field('From', `${p}.scene`, s.scene ?? '', { type: 'anchor', options: anchors(c) })}
          ${field('Volume', `${p}.volume`, s.volume, { type: 'number' })}
          ${field('Trim (s)', `${p}.trim`, s.trim, { type: 'number' })}
          ${field('Duration (s)', `${p}.duration`, s.duration, { type: 'number', hint: 'whole file' })}
          ${field('Fade out', `${p}.fadeOut`, s.fadeOut, { type: 'number' })}
        </div>
      </div>`;
    }

    function paint() {
      queued = false;
      if (mode !== 'form') return;
      if (!source.value.trim()) { view.innerHTML = '<div class="skeleton"></div><div class="skeleton tall"></div><div class="skeleton tall"></div>'; return; }
      const c = read();
      // keep focus, caret and scroll across the repaint
      const focus = document.activeElement && view.contains(document.activeElement) ? document.activeElement.dataset.path : null;
      const top = view.scrollTop;
      if (!c) {
        view.innerHTML = UI.empty('The JSON has an error — fix it in <b>JSON</b> view.', 'bx-error');
        return;
      }
      const scenes = Array.isArray(c.scenes) ? c.scenes : [];
      const tracks = Array.isArray(c.audio) ? c.audio : [];
      const voices = (Array.isArray(c.voices) ? c.voices : []).filter((v) => v && typeof v === 'object');
      const sounds = (Array.isArray(c.sounds) ? c.sounds : []).filter((s) => s && typeof s === 'object');
      view.innerHTML = `
        <section class="fsec">
          <div class="fgrid">
            ${field('Title', 'title', c.title, { wide: true })}
            ${field('Background', 'background', c.background, { hint: '$bg' })}
            <div class="ff"><span>Size</span><div class="ff-static">${esc(c.format || 'custom')} · ${esc(c.width || '')}${c.width ? '×' : ''}${esc(c.height || '')}</div></div>
          </div>
        </section>
        <div class="fsec-title">Scenes <span class="faint">${scenes.length}</span></div>
        ${scenes.map(scene).join('')}
        <button type="button" button="sm" class="wide" data-act="scene-add"><i class='bx bx-plus'></i> Scene</button>
        <div class="fsec-title">Voices <span class="faint">${voices.length}</span></div>
        ${voices.map((v, k) => voiceItem(v, k, c)).join('')}
        <button type="button" button="sm" class="wide" data-act="voice-add"><i class='bx bx-microphone'></i> Voice at the playhead</button>
        <div class="fsec-title">Sounds <span class="faint">${sounds.length}</span></div>
        ${sounds.length ? sounds.map((s, k) => soundItem(s, k, c)).join('') : '<div class="note small empty-line">No sound effects — add them on the <a href="sound">Sound</a> page.</div>'}
        <div class="fsec-title">Audio <span class="faint">${tracks.length}</span></div>
        ${tracks.length ? tracks.map(audio).join('') : '<div class="note small empty-line">No audio — add music on the Music page.</div>'}`;
      view.scrollTop = top;
      if (focus) {
        const el = view.querySelector(`[data-path="${CSS.escape(focus)}"]`);
        if (el) el.focus();
      }
    }

    /** Repaint once per frame at most, and only while the form is visible. */
    function schedule() {
      if (mode !== 'form' || queued) return;
      queued = true;
      requestAnimationFrame(paint);
    }

    /** Write one value into the composition (only that key). */
    function set(c, path, raw, type) {
      const keys = path.split('.');
      const last = keys.pop();
      const o = keys.reduce((x, k) => (x == null ? x : x[k]), c);
      if (o == null) return;
      const cur = o[last];
      let v = raw;
      if (type === 'number') v = raw === '' ? undefined : Number(raw);
      else if (type === 'bool') v = !!raw;
      else if (type === 'preset') {
        if (raw && cur && typeof cur === 'object') { cur.preset = raw; return; }
        v = raw || undefined;
      } else if (type === 'transition') {
        if (raw && cur && typeof cur === 'object') { cur.type = raw; return; }
        v = raw ? { type: raw, duration: 0.5 } : undefined;
      } else if (type === 'narration') {
        if (cur && typeof cur === 'object') {
          // a new text needs a new voice (same as the Narrator page): drop the file reference
          const { src, hash, length, lead, ...rest } = cur;
          if (!raw) { delete o[last]; return; }
          o[last] = { ...rest, text: raw };
          return;
        }
        v = raw || undefined;
      } else if (type === 'voicetext') {
        // a timeline voice: a new text needs a new voice file
        delete o.src; delete o.hash; delete o.length; delete o.lead;
        o[last] = raw;
        return;
      } else if (type === 'anchor') {
        // another "from": keep the time it is heard at, count it from the new place
        const starts = Orphic.sceneStarts(Orphic.normalize(c));
        const at = Orphic.timeAt(o, starts);
        if (raw) o.scene = raw; else delete o.scene;
        o.start = Math.max(0, Math.round((at - (raw ? starts[raw] || 0 : 0)) * 100) / 100);
        return;
      } else if (raw === '' && last !== 'content' && last !== 'id') v = undefined;
      if (v === undefined || (typeof v === 'number' && Number.isNaN(v))) delete o[last];
      else o[last] = v;
    }

    /** Move the JSON caret to a path (scene by id, element by content / src / type, then the key). */
    function jump(path) {
      setMode('json');
      const c = read();
      const text = source.value;
      const parts = path.split('.');
      let at = 0;
      const s = c && parts[0] === 'scenes' ? (c.scenes || [])[Number(parts[1])] : null;
      if (s && s.id) { const i = text.indexOf(`"id": ${JSON.stringify(s.id)}`); if (i >= 0) at = i; }
      if (s && parts[2] === 'elements') {
        const el = (s.elements || [])[Number(parts[3])] || {};
        const key = el.content != null ? `"content": ${JSON.stringify(el.content)}` : el.src ? `"src": ${JSON.stringify(el.src)}` : `"type": ${JSON.stringify(el.type)}`;
        let i = text.lastIndexOf(key, at);
        if (i < 0) i = text.indexOf(key, at);
        if (i >= 0) at = i;
      }
      const last = parts[parts.length - 1];
      if (parts.length > 2 && !/^\d+$/.test(last)) {
        const i = text.indexOf(`"${last}":`, Math.max(0, text.lastIndexOf('{', at)));
        if (i >= 0) at = i;
      } else if (parts[0] === 'audio') {
        const i = text.indexOf('"audio":');
        if (i >= 0) at = i;
      }
      source.focus();
      source.setSelectionRange(at, at);
      const line = text.slice(0, at).split('\n').length;
      source.scrollTop = Math.max(0, (line - 4) * (parseFloat(getComputedStyle(source).lineHeight) || 20));
    }

    function setMode(m) {
      mode = m === 'json' ? 'json' : 'measure'; // Measure | JSON (the Form view is retired)
      panel.dataset.mode = mode;
      document.querySelectorAll('#editor-mode [data-mode]').forEach((b) => b.classList.toggle('on', b.dataset.mode === mode));
      if (mode === 'form') paint();
      else UI.code($('#source'), { onApply: () => editor.apply() }).then((ed) => ed && ed.resize());
    }

    async function commit(change, message, focus) {
      await timeline.edit(change, message, focus);
      paint();
    }

    view.addEventListener('change', async (e) => {
      const input = e.target.closest('[data-path]');
      if (!input || input.classList.contains('fe')) return;
      const c = editor.read();
      if (!c) return;
      set(c, input.dataset.path, input.type === 'checkbox' ? input.checked : input.value, input.dataset.type);
      editor.setSource(c);
      if (await editor.apply()) editor.say('Changed — <b>Save</b> to keep it.', 'ok');
    });

    view.addEventListener('toggle', (e) => {
      const d = e.target;
      if (!d.matches || !d.matches('details.fs')) return;
      const i = Number(d.dataset.i);
      if (d.open) opened.add(i); else opened.delete(i);
    }, true);

    view.addEventListener('click', (e) => {
      const b = e.target.closest('[data-jump], [data-act]');
      if (!b) {
        // a click on a scene header goes to that scene (the <details> toggles as usual)
        const head = e.target.closest('summary');
        const entry = head && Studio.engine.timeline[Number(head.parentElement.dataset.i)];
        if (entry) timeline.seek(entry.start + 1e-3);
        return;
      }
      if (b.dataset.jump) { e.preventDefault(); return jump(b.dataset.jump); }
      const i = Number(b.dataset.i);
      switch (b.dataset.act) {
        case 'play': {
          e.preventDefault(); // inside <summary>: no toggle
          const entry = Studio.engine.timeline[i];
          if (entry) timeline.play(entry.start);
          return;
        }
        case 'scene-add': opened.add(Studio.composition ? Studio.composition.scenes.length : 0); return commit(timeline.addScene, 'Scene added at the end', Infinity);
        case 'el-add': return commit((c) => {
          c.scenes[i].elements = c.scenes[i].elements || [];
          c.scenes[i].elements.push({ type: 'text', content: 'New text', x: '50%', y: '50%', fontSize: 90, fontWeight: 700, in: 'fade' });
        }, `Text added to scene ${i + 1}`, i);
        case 'el-remove': {
          const j = Number(b.dataset.j);
          return UI.confirm('The element is removed from this scene.', { title: 'Delete element?', ok: 'Delete', danger: true })
            .then((yes) => yes && commit((c) => { c.scenes[i].elements.splice(j, 1); }, `Element deleted from scene ${i + 1}`, i));
        }
        case 'audio-remove':
          return UI.confirm('The track is removed from the composition.', { title: 'Remove audio?', ok: 'Remove', danger: true })
            .then((yes) => yes && commit((c) => { c.audio.splice(i, 1); if (!c.audio.length) delete c.audio; }, 'Audio removed'));
        case 'voice-remove': return timeline.removeClip('voice', i).then(paint);
        case 'sound-remove': return timeline.removeClip('sound', i).then(paint);
        case 'voice-add': return timeline.addVoice(Studio.player.frame / Studio.engine.fps).then(paint);
      }
    });

    document.getElementById('editor-mode').addEventListener('click', (e) => {
      const b = e.target.closest('[data-mode]');
      if (b) setMode(b.dataset.mode);
    });

    /** The scene under the playhead (called only when it changes). */
    function mark(index) {
      active = index;
      view.querySelectorAll('details.fs').forEach((d) => d.classList.toggle('active', Number(d.dataset.i) === index));
    }

    setMode(mode);
    return { schedule, paint, mark, setMode };
  })();

  /* ───────────────────── full screen preview ───────────────────── */

  function toggleFullscreen() {
    const wrap = $('#stage-wrap');
    if (document.fullscreenElement) return document.exitFullscreen();
    (wrap.requestFullscreen || wrap.webkitRequestFullscreen).call(wrap);
  }

  Exura.module(function timeline() {
    timeline.state.set('blocks', '');
    timeline.effect(() => timeline.render(), ['blocks']);

    /* L A N E S — under the scenes: Voice (scene narrations + timeline voices) and Sound (sound effects).
     * A clip sits at its time inside the block of its scene (blocks have a min / max width, so time → x
     * goes through the blocks, like the playhead). Voices and sounds can be dragged; scene narrations follow their scene. */
    const WPS = 2.5; // words per second, the same estimate as the Voice page
    const words = (t) => (String(t || '').trim() ? String(t).trim().split(/\s+/).length : 0);
    const round = (v) => Math.round(v * 100) / 100;

    timeline.clips = (c) => {
      const starts = Orphic.sceneStarts(c);
      const voices = [];
      c.scenes.forEach((s, i) => {
        const n = s.narration;
        if (!n || !String(n.text || '').trim()) return;
        const v = Orphic.voiceOf(n, c.narrator);
        voices.push({ kind: 'narration', i, t: starts[s.id] + v.delay, len: Number(n.length) || words(n.text) / WPS / (v.rate || 1),
          label: n.text, ready: !!n.src, scene: s.id });
      });
      (c.voices || []).forEach((n, i) => {
        const v = Orphic.voiceOf(n, c.narrator);
        voices.push({ kind: 'voice', i, t: Orphic.timeAt(n, starts), len: Number(n.length) || words(n.text) / WPS / (v.rate || 1),
          label: n.text || n.id, ready: !!n.src, scene: n.scene });
      });
      const sounds = (c.sounds || []).map((s, i) => ({ kind: 'sound', i, t: Orphic.timeAt(s, starts),
        len: Number(s.duration) > 0 ? Number(s.duration) : Math.max(0.3, (Number(s.length) || 1) - Number(s.trim || 0)),
        label: s.title || String(s.src || '').split('/').pop() || s.id, ready: !!s.src, scene: s.scene }));
      return { voices, sounds };
    };

    const clip = (x) => {
      const what = { narration: 'Scene narration (moves with its scene; edit it on the Voice page)', voice: 'Voice', sound: 'Sound' }[x.kind];
      const icon = x.kind === 'sound' ? 'bx-bell' : 'bx-microphone';
      const where = `${x.t.toFixed(2)}s${x.scene ? ` · scene ${x.scene}` : ''}`;
      return `<div class="clip ${x.kind}${x.ready ? '' : ' pending'}" data-kind="${x.kind}" data-i="${x.i}" data-t="${x.t}" data-len="${x.len}"
        title="${esc(`${what} · ${where}${x.ready ? '' : ' · not made yet'}\n${x.label}`)}${x.kind === 'narration' ? '' : '\nDrag to move · double-click to open its page'}">
        <i class='bx ${icon}'></i><span>${esc(x.label)}</span>${x.kind === 'narration' ? ''
          : `<button class="clip-x" data-act="clip-remove" data-kind="${x.kind}" data-i="${x.i}" title="Remove"><i class='bx bx-x'></i></button>`}</div>`;
    };

    timeline.show = (c) => {
      let at = 0;
      const blocks = c.scenes.map((s, i) => {
        const start = at;
        at += s.duration;
        const tr = s.transition && s.transition.type !== 'none' ? esc(s.transition.type) : '&nbsp;';
        return `<div class="block" style="flex:${s.duration}" data-act="seek" data-i="${i}" data-index="${i}" data-start="${start}"
          title="${esc(s.id)} — click: go to this scene">
          <span>${esc(s.id)}</span><small>${tr}</small>
          <div class="block-tools">
            <button data-act="play" data-i="${i}" data-start="${start}" title="Play from this scene"><i class='bx bx-play'></i></button>
            <button data-act="shorter" data-i="${i}" title="Shorter (−0.5 s)"><i class='bx bx-minus'></i></button>
            <b data-act="type" data-i="${i}" title="Click to type the duration">${s.duration}s</b>
            <button data-act="longer" data-i="${i}" title="Longer (+0.5 s)"><i class='bx bx-plus'></i></button>
            <button data-act="duplicate" data-i="${i}" title="Duplicate this scene"><i class='bx bx-copy'></i></button>
            <button data-act="remove" data-i="${i}" title="Delete this scene"><i class='bx bx-trash'></i></button>
          </div></div>`;
      });
      blocks.push('<button class="block block-add" data-act="add" title="Add a scene at the end"><i class="bx bx-plus"></i> Scene</button>');
      const { voices, sounds } = timeline.clips(c);
      timeline.state.set('blocks', `<div class="tl-scenes">${blocks.join('')}</div>
        <div class="tl-lane" data-lane="voice">${voices.map(clip).join('')
          || "<span class='tl-hint'><i class='bx bx-microphone'></i> Voice — double-click here to add a voice at that time</span>"}</div>
        <div class="tl-lane" data-lane="sound">${sounds.map(clip).join('')
          || "<span class='tl-hint'><i class='bx bx-bell'></i> Sound — add effects on the <a href='sound'>Sound</a> page</span>"}</div>
        <div class="playhead" id="playhead"></div>`);
      timeline.cache = null; // re-read the blocks on the next frame
      requestAnimationFrame(timeline.layout);
    };

    /** The scene blocks with their timeline entries (read once per layout / drag). */
    const geometry = () => {
      const blocks = [...document.querySelectorAll('.timeline .block[data-index]')];
      return Studio.engine.timeline.map((e) => ({ e, b: blocks[e.index] })).filter((x) => x.b);
    };

    /** Seconds → x inside the timeline (through the block of the scene at that time). */
    timeline.xOf = (t, g = geometry()) => {
      if (!g.length) return 0;
      const hit = g.find((x) => t < x.e.end) || g[g.length - 1];
      const p = Math.min(Math.max((t - hit.e.start) / Math.max(hit.e.scene.duration, 1e-6), 0), 1);
      return hit.b.offsetLeft + p * hit.b.offsetWidth;
    };

    /** x inside the timeline → seconds (the gap between two blocks belongs to the left one). */
    timeline.timeOf = (px, g = geometry()) => {
      if (!g.length) return 0;
      const hit = [...g].reverse().find((x) => px >= x.b.offsetLeft) || g[0];
      return hit.e.start + Math.min(Math.max((px - hit.b.offsetLeft) / hit.b.offsetWidth, 0), 1) * hit.e.scene.duration;
    };

    timeline.layout = () => {
      const g = geometry();
      document.querySelectorAll('.timeline .clip').forEach((el) => {
        const t = Number(el.dataset.t), len = Number(el.dataset.len);
        const x = timeline.xOf(t, g);
        el.style.left = `${x}px`;
        el.style.width = `${Math.max(timeline.xOf(t + len, g) - x, 24)}px`;
      });
    };
    window.addEventListener('resize', () => requestAnimationFrame(timeline.layout));

    /** The scene a time falls in, from the raw JSON (ids as normalize fills them). */
    const sceneAt = (c, t) => {
      let at = 0;
      for (const [i, s] of c.scenes.entries()) {
        const d = Number(s.duration ?? 3) || 0;
        if (t < at + d || i === c.scenes.length - 1) return { id: String(s.id ?? `scene-${i + 1}`), at };
        at += d;
      }
      return { id: '', at: 0 };
    };
    const listOf = (c, kind) => (kind === 'voice' ? (c.voices = c.voices || []) : (c.sounds = c.sounds || []));

    /** Move a voice / sound to `t` seconds. Anchored to a scene: it stays anchored, to the scene it lands in. */
    timeline.move = (kind, i, t) => timeline.edit((c) => {
      const item = listOf(c, kind)[i];
      if (!item) return false;
      if (item.scene) {
        const host = sceneAt(c, t);
        item.scene = host.id;
        item.start = round(Math.max(0, t - host.at));
      } else {
        item.start = round(Math.max(0, t));
      }
      return undefined;
    }, `${kind === 'voice' ? 'Voice' : 'Sound'} moved to ${t.toFixed(2)}s`);

    /** A new timeline voice at `t`, anchored to the scene it falls in (so it moves with that scene). */
    timeline.addVoice = async (t) => {
      const text = await UI.prompt('What the voice says. It is made on the Voice page; the preview speaks it live until then.', '',
        { title: `New voice at ${t.toFixed(1)}s`, ok: 'Add' });
      if (!text || !text.trim()) return;
      await timeline.edit((c) => {
        const list = listOf(c, 'voice');
        const ids = new Set(list.map((v) => v.id));
        let n = list.length + 1;
        while (ids.has(`voice-${n}`)) n++;
        const host = sceneAt(c, t);
        list.push({ id: `voice-${n}`, text: text.trim(), scene: host.id, start: round(Math.max(0, t - host.at)) });
      }, `Voice added at ${t.toFixed(1)}s`);
    };

    timeline.removeClip = async (kind, i) => {
      if (!(await UI.confirm(`The ${kind} is removed from the timeline.`, { title: `Remove ${kind}?`, ok: 'Remove', danger: true }))) return;
      await timeline.edit((c) => {
        const key = kind === 'voice' ? 'voices' : 'sounds';
        if (!Array.isArray(c[key]) || !c[key][i]) return false;
        c[key].splice(i, 1);
        if (!c[key].length) delete c[key];
        return undefined;
      }, `${kind === 'voice' ? 'Voice' : 'Sound'} removed`);
    };

    const goto = (page) => {
      if (Studio.composition) Keep.use(Studio.composition.id);
      location.href = page;
    };

    timeline.seek = (seconds) => Studio.player.seek(Math.round(seconds * Studio.engine.fps));

    /** Start playing from a point (not from the first frame). */
    timeline.play = (seconds) => {
      timeline.seek(seconds + 1e-3);
      Studio.player.play();
    };

    /** Change the JSON of the composition, preview it and stay on scene `focus` (Save keeps it). */
    timeline.edit = async (change, message, focus) => {
      const c = editor.read();
      if (!c || !Array.isArray(c.scenes)) return;
      if (change(c) === false) return;
      editor.setSource(c);
      if (!(await editor.apply())) return;
      editor.say(`${message} — <b>Save</b> to keep it.`, 'ok');
      if (focus != null) {
        const entry = Studio.engine.timeline[Math.min(focus, Studio.engine.timeline.length - 1)];
        if (entry) timeline.seek(entry.start + 1e-3);
      }
    };

    const fit = (scene) => {
      scene.duration = Math.max(0.5, Math.round(Number(scene.duration) * 100) / 100);
      if (scene.transition && typeof scene.transition === 'object' && scene.transition.duration > scene.duration) {
        scene.transition.duration = scene.duration;
      }
    };

    timeline.setDuration = (i, value) => timeline.edit((c) => {
      c.scenes[i].duration = value;
      fit(c.scenes[i]);
    }, `Scene ${i + 1} is now ${Math.max(0.5, Math.round(value * 100) / 100)}s`, i);

    timeline.addScene = (c) => {
      const last = c.scenes[c.scenes.length - 1] || {};
      const ids = new Set(c.scenes.map((s) => s.id));
      let n = c.scenes.length + 1;
      while (ids.has(`scene-${n}`)) n++;
      c.scenes.push({
        id: `scene-${n}`,
        duration: 3,
        background: last.background || '$bg',
        transition: { type: 'fade', duration: 0.5 },
        elements: [{ type: 'text', content: 'New scene', x: '50%', y: '50%', fontSize: 110, fontWeight: 800, in: { preset: 'mask-up', split: 'word' } }],
      });
    };
    timeline.add = () => timeline.edit(timeline.addScene, 'Scene added at the end', Infinity);

    timeline.duplicate = (i) => timeline.edit((c) => {
      const copy = JSON.parse(JSON.stringify(c.scenes[i]));
      const ids = new Set(c.scenes.map((s) => s.id));
      let id = `${copy.id || 'scene'}-copy`, n = 2;
      while (ids.has(id)) id = `${copy.id || 'scene'}-copy-${n++}`;
      copy.id = id;
      if (copy.narration && typeof copy.narration === 'object') {
        delete copy.narration.src; delete copy.narration.hash; delete copy.narration.length; delete copy.narration.lead;
      }
      c.scenes.splice(i + 1, 0, copy);
    }, `Scene ${i + 1} duplicated`, i + 1);

    timeline.remove = async (i) => {
      const c = editor.read();
      if (!c || !Array.isArray(c.scenes)) return;
      if (c.scenes.length <= 1) return editor.say('A composition needs at least one scene.', 'error');
      if (!(await UI.confirm(`Delete scene "${c.scenes[i].id || i + 1}"?`, { title: 'Delete scene', ok: 'Delete', danger: true }))) return;
      await timeline.edit((x) => { x.scenes.splice(i, 1); }, `Scene ${i + 1} deleted`, Math.max(0, i - 1));
    };

    // one listener for every block (the blocks are re-rendered after each change)
    const host = document.querySelector('exura-timeline');
    host.addEventListener('click', (e) => {
      const el = e.target.closest('[data-act]');
      if (!el || !host.contains(el)) return;
      e.stopPropagation();
      const i = Number(el.dataset.i), c = Studio.composition;
      switch (el.dataset.act) {
        case 'seek': return timeline.seek(Number(el.dataset.start));
        case 'play': return timeline.play(Number(el.dataset.start));
        case 'shorter': return c && timeline.setDuration(i, c.scenes[i].duration - 0.5);
        case 'longer': return c && timeline.setDuration(i, c.scenes[i].duration + 0.5);
        case 'type': {
          if (!c) return;
          UI.prompt('Seconds.', c.scenes[i].duration, { title: `Duration of "${c.scenes[i].id}"` }).then((value) => {
            if (value !== null && Number(value) > 0) timeline.setDuration(i, Number(value));
          });
          return;
        }
        case 'add': return timeline.add();
        case 'duplicate': return timeline.duplicate(i);
        case 'remove': return timeline.remove(i);
        case 'clip-remove': return timeline.removeClip(el.dataset.kind, i);
      }
    });

    // clips: click = go to its time, drag = move it (voices and sounds), double-click = its page
    let drag = null;
    host.addEventListener('pointerdown', (e) => {
      const el = e.target.closest('.clip');
      if (!el || e.button !== 0 || e.target.closest('[data-act]')) return;
      drag = { el, x0: e.clientX, left: parseFloat(el.style.left) || 0, moved: false, id: e.pointerId };
      el.setPointerCapture(e.pointerId);
    });
    host.addEventListener('pointermove', (e) => {
      if (!drag || e.pointerId !== drag.id) return;
      const dx = e.clientX - drag.x0;
      if (Math.abs(dx) > 4) drag.moved = true;
      if (drag.moved && drag.el.dataset.kind !== 'narration') {
        drag.el.classList.add('dragging');
        drag.el.style.left = `${Math.max(0, drag.left + dx)}px`;
      }
    });
    const drop = (e, cancel = false) => {
      if (!drag || e.pointerId !== drag.id) return;
      const { el, moved } = drag;
      drag = null;
      el.classList.remove('dragging');
      if (cancel) return timeline.layout();
      const kind = el.dataset.kind;
      if (!moved || kind === 'narration') return timeline.seek(Number(el.dataset.t) + 1e-3);
      timeline.move(kind, Number(el.dataset.i), Math.max(0, timeline.timeOf(parseFloat(el.style.left) || 0)));
    };
    host.addEventListener('pointerup', (e) => drop(e));
    host.addEventListener('pointercancel', (e) => drop(e, true));
    host.addEventListener('dblclick', (e) => {
      const el = e.target.closest('.clip');
      if (el) return goto(el.dataset.kind === 'sound' ? 'sound' : 'voice');
      const lane = e.target.closest('.tl-lane[data-lane="voice"]');
      if (!lane || e.target.closest('a')) return;
      timeline.addVoice(timeline.timeOf(e.clientX - lane.getBoundingClientRect().left));
    });

    /* called on every frame while playing: the DOM is read once per render, classes change only
       * when the scene changes, the playhead is the only per-frame write */
    timeline.cache = null;
    timeline.mark = (frame) => {
      // blocks have a min/max width, so the playhead sits inside the block of its scene
      const time = frame / Studio.engine.fps;
      const { entry, local } = Studio.engine.locate(time);
      if (!timeline.cache || !timeline.cache.head || !timeline.cache.head.isConnected) {
        timeline.cache = { blocks: [...document.querySelectorAll('.timeline .block[data-index]')], head: $('#playhead'), index: -2 };
      }
      const cache = timeline.cache;
      const index = entry ? entry.index : -1;
      if (index !== cache.index) {
        cache.index = index;
        cache.blocks.forEach((b) => b.classList.toggle('active', Number(b.dataset.index) === index));
        form.mark(index);
      }
      const active = cache.blocks[index] || null;
      const head = cache.head;
      if (head && active && entry) {
        head.style.left = `${active.offsetLeft + (local / Math.max(entry.scene.duration, 1e-6)) * active.offsetWidth}px`;
        const bar = head.parentElement; // the scrolling timeline (the blocks sit in a row inside it)
        if (Studio.player.playing && (active.offsetLeft < bar.scrollLeft || active.offsetLeft + active.offsetWidth > bar.scrollLeft + bar.clientWidth)) {
          bar.scrollLeft = active.offsetLeft - 8;
        }
      }
    };
  });

  Exura.module(function narrator() {
    narrator.state.set('count', '');
    narrator.state.set('note', '');
    narrator.effect(() => narrator.render());
    narrator.pending = 0;

    /** How many voices there are (scene narrations + timeline voices), how many still need a file, and the sounds. */
    narrator.show = async (c) => {
      const run = (narrator.run = (narrator.run || 0) + 1);
      const all = await Orphic.Narrator.items(c);
      const pending = all.filter((t) => !t.target.src || t.target.hash !== t.hash);
      if (run !== narrator.run) return;
      narrator.pending = pending.length;
      const sounds = (c.sounds || []).length;
      narrator.state.set('count', [all.length ? `${all.length} voice(s)` : '', sounds ? `${sounds} sound(s)` : ''].filter(Boolean).join(' · '));
      narrator.state.set('note', (!all.length
        ? 'No voice-over yet. Write it on the Voice page, or double-click the Voice lane of the timeline.'
        : pending.length
          ? `<span class="warn">${pending.length} voice(s) not made yet</span> — the preview speaks them live; make them on the Voice page before rendering.`
          : '<span class="ok">All voices are made</span> — they are mixed into the render.')
        + (sounds ? '' : '<br>No sound effects — add them on the Sound page.'));
    };

    narrator.open = (page = 'voice') => {
      if (Studio.composition) Keep.use(Studio.composition.id);
      location.href = page;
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

    let last = { phase: '', percent: -1 };
    const progress = ({ phase, frame, total, ratio }) => {
      const percent = Math.round(ratio * 100);
      const note = { start: 'Starting…', frames: `Frame ${frame} / ${total}`, encode: 'Encoding with FFmpeg…', done: 'Done.' }[phase] || '';
      // the template re-renders only when the percent or the phase changes (not on every frame)
      if (phase !== last.phase || percent !== last.percent) {
        last = { phase, percent };
        exporter.state.set('note', note);
        exporter.state.set('percent', percent);
      }
      const el = document.querySelector('exura-exporter .export-note');
      if (el && el.textContent !== note) el.textContent = note;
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
        && !(await UI.confirm(`${narrator.pending} voice(s) are not made yet and will be silent.\nCancel, then make them on the Voice page — or render anyway.`, { title: 'Render without voices?', ok: 'Render anyway' }))) {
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
          ? await Orphic.Exporter.server(Studio.engine, options)
          : await Orphic.Exporter.browser(Studio.engine, options);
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
      const blob = await Orphic.Exporter.snapshot(Studio.engine, Studio.player.frame);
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
    $('#btn-full').addEventListener('click', toggleFullscreen);
    // preview quality: fewer pixels to draw while editing; export always renders full size
    const quality = $('#quality');
    quality.value = String(Keep.read('quality', localStorage) ?? 0.5);
    Studio.engine.setScale(Number(quality.value));
    quality.addEventListener('change', () => {
      Keep.write('quality', Number(quality.value), localStorage);
      Studio.engine.setScale(Number(quality.value));
      Studio.engine.renderExact(Studio.player.frame);
    });
    // Measure (left panel, first tab, on from the start): the engine times every part of the frame.
    // Light = CPU time of the draw calls (cheap, always on); Precise = waits for the GPU after each part (exact, slower).
    const measureEl = $('#measure');
    const precise = $('#measure-precise');
    const fresh = () => ({ ms: {}, frames: 0, since: performance.now(), precise: precise.checked });
    Studio.engine.profile = fresh();
    precise.addEventListener('change', () => { Studio.engine.profile = fresh(); });
    setInterval(() => {
      const P = Studio.engine.profile;
      if (!P || document.hidden) return;
      const frames = P.frames || 0;
      if (!frames) return; // keep the last numbers while nothing is drawn (paused)
      const total = (P.ms['frame (total)'] || 0) / frames;
      const budget = 1000 / Math.min(Studio.engine.fps, 60);
      const seconds = (performance.now() - P.since) / 1000;
      const rows = Object.entries(P.ms).filter(([k]) => k !== 'frame (total)').map(([k, ms]) => [k, ms / frames])
        .sort((x, y) => y[1] - x[1]).slice(0, 16);
      measureEl.innerHTML = `
        <div class="measure-sum${total > budget ? ' over' : ''}"><b>${total.toFixed(1)} ms</b><span>per frame · budget ${budget.toFixed(1)} ms · ${(frames / Math.max(seconds, 1e-3)).toFixed(0)} fps drawn</span></div>
        ${rows.map(([k, ms]) => `<div class="perf-row${ms > budget / 2 ? ' hot' : ''}"><span class="perf-bar" style="width:${Math.min(100, (ms / Math.max(total, 1e-3)) * 100)}%"></span><span class="perf-name" title="${esc(k)}">${esc(k)}</span><span class="perf-ms">${ms.toFixed(2)}</span></div>`).join('')}
        <div class="perf-foot">${P.precise ? 'Precise: GPU time included (play is slower now)' : 'CPU time of the draw calls — tick Precise for GPU time'} · last second</div>`;
      Studio.engine.profile = fresh(); // a rolling one-second window
    }, 1000);

    $('#btn-guides').addEventListener('click', (e) => {
      Studio.engine.guides = !Studio.engine.guides;
      e.currentTarget.classList.toggle('on', Studio.engine.guides);
      Studio.engine.renderFrame(Studio.player.frame);
    });
    $('#canvas').addEventListener('dblclick', toggleFullscreen);
    $('#btn-prev').addEventListener('click', () => player.seek(player.frame - 1));
    $('#btn-next').addEventListener('click', () => player.seek(player.frame + 1));
    scrubber.addEventListener('input', () => player.seek(Number(scrubber.value)));

    const timeEl = $('#time'), frameEl = $('#frame'), play = $('#btn-play');
    player.onFrame((frame) => {
      const fps = Studio.engine.fps;
      scrubber.value = frame;
      scrubber.style.setProperty('--pct', `${(frame / Math.max(Studio.engine.totalFrames - 1, 1)) * 100}%`);
      timeEl.textContent = `${clock(frame / fps)} / ${clock(Studio.engine.duration)}`;
      frameEl.textContent = `${frame} / ${Math.max(Studio.engine.totalFrames - 1, 0)}`;
      if (play.dataset.playing !== String(player.playing)) {
        play.dataset.playing = String(player.playing);
        play.innerHTML = player.playing ? "<i class='bx bx-pause'></i>" : "<i class='bx bx-play'></i>";
      }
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
      if (e.key === 'f' || e.key === 'F') toggleFullscreen();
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

    const remembered = Keep.current();
    const wanted = library.list.some((c) => c.id === remembered) ? remembered : (library.list[0] && library.list[0].id);
    if (Studio.online && wanted) {
      await library.open(wanted);
    } else {
      await load(STARTER);
      editor.setSource(STARTER);
      library.paint(STARTER.id);
      if (!Studio.online) editor.say('API offline — preview and WebM recording still work. Run <code>php cast serve</code> for saving and FFmpeg export.', 'info');
    }

    if (params.get('export')) exporter.state.set('format', params.get('export'));
  }

  window.OrphicStudio = { studio: Studio, ready: boot() };
})();
}

/* bootNarrator — the page as it boots (runs only on its route) */
function bootNarrator() {
/*
 * O R P H I C — Voice (route /voice, also /narrator)
 * Write the voice-over of a composition two ways — per scene (scene.narration, starts `delay` after
 * the scene) and on the timeline (composition.voices: at any time, optionally counted from a scene) —
 * choose the voice, and make the voice files. ExuraJS modules: picker · voice · summary.
 * The cards are plain DOM, so typing never re-renders a textarea.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const WORDS_PER_SECOND = 2.5;

  const N = {
    raw: null,        // the composition as stored (narrations and voices as objects)
    dirty: false,
    status: [],       // per scene: 'none' | 'pending' | 'ready'
    vstatus: [],      // per timeline voice: 'none' | 'pending' | 'ready'
    audio: null,      // the <audio> playing a voice file
  };

  /** Timeline voices as objects with an id (ids as normalize would fill them, so the server finds them). */
  function voicesOf(c) {
    const list = (Array.isArray(c.voices) ? c.voices : [])
      .map((v) => (typeof v === 'string' ? { text: v } : v))
      .filter((v) => v && typeof v === 'object');
    const ids = new Set(list.map((v) => v.id).filter(Boolean));
    list.forEach((v, k) => {
      if (v.id) return;
      let n = k + 1;
      while (ids.has(`voice-${n}`)) n++;
      v.id = `voice-${n}`;
      ids.add(v.id);
    });
    if (list.length) c.voices = list; else delete c.voices;
    return c;
  }

  const api = (route, body, method) => Orphic.api('', route, body, method);
  const normalized = () => Orphic.normalize(N.raw);
  const narratorOf = () => normalized().narrator;

  /* ─────────────────────────── load / save ─────────────────────────── */

  async function open(id) {
    if (N.dirty && !(await UI.confirm('Your changes on this composition are not saved.', { title: 'Discard changes?', ok: 'Discard', danger: true }))) {
      picker.paint();
      return;
    }
    const c = voicesOf(UI.strip(await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET')));
    c.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = c;
    setDirty(false);
    Keep.use(c.id);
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
    const before = (N.raw.voices || []).length;
    if (N.raw.voices) N.raw.voices = N.raw.voices.filter((v) => String(v.text || '').trim());
    const saved = voicesOf(UI.strip(await api('composition', N.raw)));
    saved.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = saved;
    setDirty(false);
    if ((saved.voices || []).length !== before) cards(); // empty voices were dropped
    await refresh();
    return saved;
  }

  function setDirty(on) {
    N.dirty = on;
    $('#dirty').hidden = !on;
  }

  /** sha256 once per text + voice settings (refresh runs while typing) */
  const hashes = new Map();
  const hashOf = (v) => {
    const key = JSON.stringify(v);
    if (!hashes.has(key)) hashes.set(key, Orphic.narrationHash(v));
    return hashes.get(key);
  };

  /** Recompute every status (hash of text + voice settings against the stored file). */
  async function refresh() {
    const c = normalized();
    const status = async (n) => {
      if (!n || !String(n.text || '').trim()) return 'none';
      const hash = await hashOf(Orphic.voiceOf(n, c.narrator));
      return n.src && n.hash === hash ? 'ready' : 'pending';
    };
    N.status = await Promise.all(c.scenes.map((s) => status(s.narration)));
    N.vstatus = await Promise.all(c.voices.map(status));
    c.scenes.forEach((_, i) => paintCard(i));
    c.voices.forEach((_, k) => paintVoice(k));
    paintStrip();
    summary.paint();
  }

  /* ─────────────────────────── scene cards ─────────────────────────── */

  /** The "from" choices of a timeline voice: the start of the video, or a scene. */
  const anchorOptions = (current) => UI.options([['', 'start of the video'],
    ...N.raw.scenes.map((s, i) => [String(s.id ?? `scene-${i + 1}`), `scene ${i + 1} · ${s.id ?? `scene-${i + 1}`}`])], current ?? '');

  /** Where a voice sits and how long it is (s): file length when made, else an estimate from its words. */
  function spanOf(n, c, at) {
    const text = String((n && n.text) || '').trim();
    const v = Orphic.voiceOf(n || { text: '' }, c.narrator);
    const seconds = n && n.src && n.length ? Number(n.length) : (text ? text.split(/\s+/).length : 0) / WORDS_PER_SECOND / (v.rate || 1);
    return { at, seconds };
  }

  /** The strip on top: scenes as blocks, every voice (scene and timeline) as a clip at the time it is heard. */
  function paintStrip() {
    const box = $('#voice-strip');
    if (!box || !N.raw) return;
    const c = normalized();
    const total = Math.max(c.duration, 0.1);
    const starts = Orphic.sceneStarts(c);
    const pct = (t) => `${Math.max(0, Math.min(t / total, 1)) * 100}%`;
    const blocks = c.scenes.map((s, i) => `<div class="vs-scene" style="left:${pct(starts[s.id] || 0)};width:${pct(s.duration)}" title="${esc(s.id)}"><span>${i + 1}</span></div>`).join('');
    const clips = [
      ...c.scenes.map((s, i) => (s.narration && String(s.narration.text || '').trim()
        ? { kind: 'scene', key: i, label: s.id, ...spanOf(s.narration, c, (starts[s.id] || 0) + Orphic.voiceOf(s.narration, c.narrator).delay) } : null)),
      ...c.voices.map((v, k) => ({ kind: 'voice', key: k, label: v.id, ...spanOf(v, c, Orphic.timeAt(v, starts)) })),
    ].filter(Boolean);
    box.innerHTML = `<div class="vs-scenes">${blocks}</div>
      <div class="vs-lane">${clips.map((x) => `<button class="vs-clip ${x.kind}" data-go="${x.kind}:${x.key}" style="left:${pct(x.at)};width:${pct(Math.max(x.seconds, 0.4))}"
        title="${esc(x.label)} · ${x.at.toFixed(1)}s → ${(x.at + x.seconds).toFixed(1)}s">${esc(x.label)}</button>`).join('')}</div>
      <div class="vs-scale small faint"><span>0s</span><span>${total.toFixed(1)}s</span></div>`;
  }

  function cards() {
    const list = $('#scene-list');
    const c = normalized();
    const starts = Orphic.sceneStarts(c);
    // timeline voices first, in the order they are heard (data-voice keeps the index in N.raw.voices)
    const order = (N.raw.voices || []).map((v, k) => [k, Orphic.timeAt(c.voices[k] || v, starts)]).sort((a, b) => a[1] - b[1]).map(([k]) => k);
    const voices = order.map((k) => {
      const v = N.raw.voices[k];
      return `
      <article class="scene-card voice-card" data-voice="${k}">
        <header>
          <span class="scene-no"><i class='bx bx-microphone'></i></span>
          <b>${esc(v.id)}</b>
          <label class="voice-at small muted">at <input type="number" min="0" step="0.1" value="${esc(v.start ?? 0)}" data-start aria-label="Start (seconds)"> s from
            <select data-scene aria-label="Counted from">${anchorOptions(v.scene)}</select></label>
          <span class="chip" data-chip></span>
          <button button="sm" class="icon" data-remove title="Remove this voice"><i class='bx bx-trash'></i></button>
        </header>
        <textarea rows="2" placeholder="What the voice says at this time…" data-text>${esc(v.text || '')}</textarea>
        <footer>
          <span class="muted small" data-fit></span>
          <div class="actions">
            <button button="sm" data-play title="Play the voice (live when not made yet)"><i class='bx bx-play'></i> Play</button>
            <button button="sm" data-generate title="Make this voice">Generate</button>
          </div>
        </footer>
      </article>`;
    }).join('');
    const sceneText = (s) => (s.narration ? (typeof s.narration === 'string' ? s.narration : s.narration.text || '') : '');
    const scenes = N.raw.scenes.map((s, i) => `
      <article class="scene-card" data-index="${i}">
        <header>
          <span class="scene-no">${i + 1}</span>
          <b>${esc(s.id || `scene-${i + 1}`)}</b>
          <span class="muted small">${Number(s.duration ?? 3)} s</span>
          <span class="chip" data-chip></span>
          <button button="sm" data-detach title="Move this line to the timeline: same time, then free to move across scenes">→ Timeline</button>
        </header>
        <textarea rows="2" placeholder="Optional — a line bound to this scene (starts ${esc(narratorOf().delay)} s after it begins)…" data-text>${esc(sceneText(s))}</textarea>
        <footer>
          <div class="fit"><div class="fit-bar" data-bar></div></div>
          <span class="muted small" data-fit></span>
          <div class="actions">
            <button button="sm" data-play title="Play the voice (live when not generated yet)"><i class='bx bx-play'></i> Play</button>
            <button button="sm" data-generate title="Make the voice of this scene">Generate</button>
          </div>
        </footer>
      </article>`).join('');

    list.innerHTML = `<div class="voice-strip" id="voice-strip"></div>
      <div class="list-title">Timeline voices · at any time, across scenes <button button="sm" data-add-voice><i class='bx bx-plus'></i> Voice</button></div>
      ${voices || '<div class="note small empty-line">No timeline voices yet — press <b>+ Voice</b>, or move a scene line here with <b>→ Timeline</b>.</div>'}
      <details class="scene-voices"${N.raw.scenes.some((s) => sceneText(s).trim()) ? ' open' : ''}>
        <summary class="list-title">Per scene (optional) · a line locked to its scene</summary>
        ${scenes || UI.empty('This composition has no scenes.')}
      </details>`;

    list.querySelectorAll('.scene-card[data-index]').forEach((card) => {
      const i = Number(card.dataset.index);
      $('[data-text]', card).addEventListener('input', (e) => setText(i, e.target.value));
      $('[data-play]', card).addEventListener('click', () => play(i));
      $('[data-generate]', card).addEventListener('click', (e) => UI.press(e.currentTarget, generate, [i]));
      $('[data-detach]', card).addEventListener('click', () => detach(i));
    });
    list.querySelectorAll('.voice-card').forEach((card) => {
      const k = Number(card.dataset.voice);
      $('[data-text]', card).addEventListener('input', (e) => setVoiceText(k, e.target.value));
      $('[data-start]', card).addEventListener('change', (e) => setVoicePlace(k, { start: e.target.value }));
      $('[data-scene]', card).addEventListener('change', (e) => setVoicePlace(k, { scene: e.target.value }));
      $('[data-play]', card).addEventListener('click', () => play(k, 'voice'));
      $('[data-generate]', card).addEventListener('click', (e) => UI.press(e.currentTarget, generate, [], [N.raw.voices[k].id]));
      $('[data-remove]', card).addEventListener('click', () => removeVoice(k));
    });
    $('[data-add-voice]', list).addEventListener('click', addVoice);
    $('#voice-strip').addEventListener('click', (e) => {
      const b = e.target.closest('[data-go]');
      if (!b) return;
      const [kind, key] = b.dataset.go.split(':');
      const card = $(kind === 'voice' ? `.voice-card[data-voice="${key}"]` : `.scene-card[data-index="${key}"]`);
      if (!card) return;
      const fold = card.closest('details');
      if (fold) fold.open = true;
      card.scrollIntoView({ block: 'center', behavior: 'smooth' });
      $('[data-text]', card).focus({ preventScroll: true });
    });
    paintStrip();
  }

  /** Move a scene's line to the timeline: same text, voice settings and time (anchored to that scene), file kept. */
  function detach(i) {
    const s = N.raw.scenes[i];
    if (!s.narration) return;
    const n = typeof s.narration === 'string' ? { text: s.narration } : { ...s.narration };
    if (!String(n.text || '').trim()) return;
    const c = normalized();
    const delay = Orphic.voiceOf(c.scenes[i].narration, c.narrator).delay;
    delete n.delay;
    const list = (N.raw.voices = N.raw.voices || []);
    const ids = new Set(list.map((v) => v.id));
    const base = `${s.id || `scene-${i + 1}`}-voice`;
    let id = base;
    for (let m = 2; ids.has(id); m++) id = `${base}-${m}`;
    list.push({ id, ...n, scene: String(s.id ?? `scene-${i + 1}`), start: delay });
    delete s.narration;
    setDirty(true);
    cards();
    refresh();
    summary.say(`Moved to the timeline as <b>${esc(id)}</b> — change "at" here or drag it in the Studio. Save; generate it again if the file was dropped.`);
  }

  function setVoiceText(k, text) {
    const v = N.raw.voices[k];
    if ((v.text || '') === text) return;
    delete v.src; delete v.hash; delete v.length; delete v.lead; // a new text needs a new voice
    v.text = text;
    setDirty(true);
    paintVoice(k);
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(refresh, 250);
  }

  /** Move a timeline voice: a new start, or another "from" (then the time it is heard at is kept). */
  function setVoicePlace(k, { start, scene }) {
    const v = N.raw.voices[k];
    if (scene !== undefined) {
      const starts = Orphic.sceneStarts(normalized());
      const at = Orphic.timeAt(v, starts);
      if (scene) v.scene = scene; else delete v.scene;
      v.start = Math.max(0, Math.round((at - (scene ? starts[scene] || 0 : 0)) * 100) / 100);
      const input = $(`.voice-card[data-voice="${k}"] [data-start]`);
      if (input) input.value = v.start;
    } else {
      v.start = Math.max(0, Number(start) || 0);
    }
    setDirty(true);
    paintVoice(k);
    paintStrip();
  }

  function addVoice() {
    const list = (N.raw.voices = N.raw.voices || []);
    const ids = new Set(list.map((v) => v.id));
    let n = list.length + 1;
    while (ids.has(`voice-${n}`)) n++;
    // a new voice starts where the last one ends (time from the video start: free, not tied to a scene)
    const c = normalized();
    const starts = Orphic.sceneStarts(c);
    const end = c.voices.reduce((m, v) => { const x = spanOf(v, c, Orphic.timeAt(v, starts)); return Math.max(m, x.at + x.seconds); }, 0);
    list.push({ id: `voice-${n}`, text: '', start: Math.round(Math.min(end ? end + 0.3 : 0.3, Math.max(c.duration - 1, 0)) * 10) / 10 });
    setDirty(true);
    cards();
    refresh();
    const card = $(`.voice-card[data-voice="${list.length - 1}"]`);
    if (card) { card.scrollIntoView({ block: 'nearest' }); $('[data-text]', card).focus(); }
  }

  async function removeVoice(k) {
    if (!(await UI.confirm(`"${N.raw.voices[k].id}" is removed from the timeline.`, { title: 'Remove voice?', ok: 'Remove', danger: true }))) return;
    N.raw.voices.splice(k, 1);
    if (!N.raw.voices.length) delete N.raw.voices;
    setDirty(true);
    cards();
    refresh();
  }

  function paintVoice(k) {
    const card = $(`.voice-card[data-voice="${k}"]`);
    if (!card) return;
    const c = normalized();
    const n = c.voices[k];
    if (!n) return;
    const text = String(n.text || '').trim();
    const v = Orphic.voiceOf(n, c.narrator);
    const words = text ? text.split(/\s+/).length : 0;
    const status = N.vstatus[k] || 'none';
    const seconds = status === 'ready' && n.length ? Number(n.length) : words / WORDS_PER_SECOND / (v.rate || 1);
    const at = Orphic.timeAt(n, Orphic.sceneStarts(c));
    const chip = $('[data-chip]', card);
    chip.className = `chip ${status}`;
    chip.textContent = { none: 'no text', pending: 'needs voice', ready: `voice ${n.length ? `${n.length}s` : 'ready'}` }[status];
    $('[data-fit]', card).textContent = `heard at ${at.toFixed(1)}s`
      + (words ? ` · ${words} words · ${status === 'ready' ? '' : '~'}${seconds.toFixed(1)}s` : '')
      + (at >= c.duration ? ' — after the video ends' : at + seconds > c.duration + 0.05 ? ` — runs past the end (${c.duration}s)` : '');
    $('[data-generate]', card).disabled = !text;
    $('[data-generate]', card).innerHTML = v.engine === 'edge' ? 'Generate' : "<i class='bx bx-radio-circle-marked'></i> Record";
    $('[data-play]', card).disabled = !text;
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
    const v = n ? Orphic.voiceOf(n, c.narrator) : Orphic.voiceOf({ text: '' }, c.narrator);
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
    $('[data-generate]', card).innerHTML = v.engine === 'edge' ? 'Generate' : "<i class='bx bx-radio-circle-marked'></i> Record";
    $('[data-play]', card).disabled = !text;
  }

  /** Play a voice: a scene narration (index i) or a timeline voice (kind 'voice'). */
  async function play(i, kind = 'scene') {
    stopPlaying();
    const c = normalized();
    const n = kind === 'voice' ? c.voices[i] : c.scenes[i].narration;
    if (!n) return;
    if ((kind === 'voice' ? N.vstatus[i] : N.status[i]) === 'ready') {
      N.audio = new Audio(n.src);
      N.audio.volume = Orphic.voiceOf(n, c.narrator).volume;
      N.audio.play().catch((e) => summary.say(esc(e.message), 'warn'));
    } else if (Orphic.voiceOf(n, c.narrator).engine === 'edge') {
      const v = Orphic.voiceOf(n, c.narrator);
      summary.say('Making a sample…');
      Orphic.Narrator.preview(v)
        .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
        .catch((e) => summary.say(esc(e.message), 'warn'));
    } else {
      Orphic.Narrator.speak(Orphic.voiceOf(n, c.narrator)).catch((e) => summary.say(esc(e.message), 'warn'));
    }
  }

  function stopPlaying() {
    if (N.audio) N.audio.pause();
    Orphic.Narrator.stop();
  }

  /** Generate voices: `only` = scene indexes and / or `voices` = timeline voice ids, or every voice that needs one. */
  async function generate(only = null, voices = null) {
    if (summary.state.get('busy') === '1') return;
    stopPlaying();
    summary.state.set('busy', '1');
    try {
      if (N.dirty) await save();
      if (!only && !voices) {
        // "Generate missing" makes exactly what the cards show as not ready (same check as the chips)
        only = N.status.map((st, i) => (st === 'pending' ? i : -1)).filter((i) => i >= 0);
        voices = N.vstatus.map((st, k) => (st === 'pending' ? String(N.raw.voices[k].id) : null)).filter(Boolean);
        if (!only.length && !voices.length) {
          summary.say('<span class="ok">All voices are up to date.</span>');
          return;
        }
      }
      const c = N.raw;
      c.narrator = narratorOf();
      const out = await Orphic.Narrator.generate(c, {
        only,
        voices,
        onProgress: ({ phase, done, total, scene, index, kind }) => {
          if (phase === 'voice') {
            summary.say(normalized().narrator.engine === 'edge'
              ? `Making the voices — <b>${esc(scene)}</b>…`
              : `Recording ${done + 1} / ${total} — <b>${esc(scene)}</b>… stay on this tab and keep it quiet.`);
            const chip = $(kind === 'voice' ? `.voice-card[data-voice="${index}"] [data-chip]` : `.scene-card[data-index="${index}"] [data-chip]`);
            if (chip) { chip.className = 'chip busy'; chip.textContent = 'working…'; }
          }
        },
      });
      await save();
      const warn = (Orphic.Narrator.warnings || []).map((w) => `<br><span class="warn">${esc(w)}</span>`).join('');
      summary.say((out.generated ? `<span class="ok">Made ${out.generated} voice(s) and saved.</span>` : '<span class="ok">All voices are up to date.</span>') + warn);
    } catch (e) {
      summary.say(e.name === 'NotAllowedError' ? 'Sharing was cancelled — choose this tab and tick "Share tab audio".' : esc(e.message), 'warn');
      await refresh();
    } finally {
      summary.state.set('busy', '0');
      summary.state.set('action', narratorOf().engine === 'edge' ? 'Generate' : "<i class='bx bx-radio-circle-marked'></i> Record");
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
          ? 'Natural Microsoft voices made by the Orphic server as MP3 (needs internet).'
          : '<span class="warn">edge-tts is not set up on the server — run <code>php cast voice --install</code>, or use "Browser voice".</span>')
        : 'The browser speaks each scene while this tab\'s audio is recorded. When the share dialog opens: choose <b>this tab</b> and tick <b>Share tab audio</b>.');
      voice.state.set('lang', select('lang', LANGS.some(([l]) => l === n.lang) ? LANGS : [[n.lang, n.lang], ...LANGS], n.lang));
      summary.state.set('action', edge ? 'Generate' : "<i class='bx bx-radio-circle-marked'></i> Record");

      if (edge) {
        const list = Orphic.EDGE_VOICES[n.lang] || Orphic.EDGE_VOICES['id-ID'];
        const current = Orphic.Narrator.edgeVoice(n);
        const options = list.map((name) => [name, name.replace(/^[a-z]{2,3}-[A-Z]{2}-/, '').replace(/Neural$/, '')]);
        if (!list.includes(current)) options.unshift([current, current]);
        voice.state.set('voice', select('voice', options, current));
      } else {
        const voices = await Orphic.Narrator.voices();
        const base = n.lang.split('-')[0].toLowerCase();
        const inLang = voices.filter((v) => v.lang.toLowerCase().replace('_', '-').startsWith(base));
        const picked = Orphic.Narrator.pick(voices, Orphic.voiceOf({ text: '' }, n));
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
      Orphic.Narrator.release();
      summary.say('Stopped sharing this tab.');
    };

    voice.test = () => {
      stopPlaying();
      const c = normalized();
      const first = c.scenes.find((s) => s.narration && String(s.narration.text || '').trim());
      const v = Orphic.voiceOf(first ? first.narration : { text: 'Halo, ini suara narator Orphic.' }, c.narrator);
      if (v.engine === 'edge') {
        // hear the exact neural voice that will be saved
        summary.say('Making a sample…');
        Orphic.Narrator.preview(v)
          .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
          .catch((e) => summary.say(esc(e.message), 'warn'));
      } else {
        Orphic.Narrator.speak(v).catch((e) => summary.say(esc(e.message), 'warn'));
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
      const all = [...N.status, ...N.vstatus];
      const count = (s) => all.filter((x) => x === s).length;
      const ready = count('ready');
      const pending = count('pending');
      const scenes = N.status.filter((x) => x !== 'none').length;
      summary.state.set('stats', `${scenes} / ${N.status.length} scenes · ${N.vstatus.length} on the timeline · `
        + (pending ? `<span class="warn">${pending} need a voice</span>` : `<span class="ok">${ready} voice(s) ready</span>`));
    };

    summary.save = () => save()
      .then(() => summary.say('<span class="ok">Saved.</span>'))
      .catch((e) => summary.say(esc(e.message), 'warn'));
    summary.generate = () => generate(null);
    summary.studio = async () => {
      if (N.dirty) await save();
      Keep.use(N.raw.id);
      location.href = 'studio';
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
      const status = await Keep.fresh('status', () => api('status', null, 'GET'), 30000);
      N.voicesReady = !!status.voices;
      UI.online(status.version);
      picker.list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
    } catch (e) {
      UI.offline(summary.say);
      return;
    }
    const wanted = UI.wanted(picker.list);
    if (!wanted) {
      $('#scene-list').innerHTML = UI.empty('No compositions yet — create one in the Studio.');
      picker.paint();
      return;
    }
    await picker.open(wanted);
    summary.say('Write the voice per scene, or on the timeline at an exact time (it can run over a scene change). Choose the voice, then <b>Generate</b> (neural) or <b>● Record</b> (browser voice). Changes to text or voice mark it as <i>needs voice</i>.');
  }

  window.OrphicVoice = { state: N, ready: boot() };
})();
}

/* bootMusic — the page as it boots (runs only on its route) */
/** The "Add link / Upload" bar of the Music and Sound pages: into the library of `kind`, then `done()` repaints. */
function wireAudioAdd(prefix, kind, say, done) {
  const esc = Exura.escape;
  const form = document.getElementById(`${prefix}-add`);
  const input = document.getElementById(`${prefix}-url`);
  const folder = kind === 'sound' ? 'dist/assets/sounds' : 'dist/assets/music';
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const src = input.value.trim();
    if (!src) return input.focus();
    UI.press(form.querySelector('[type="submit"]'), async () => {
      say('Downloading into the library…');
      try {
        const entry = await Orphic.api('', 'music/import', { src, kind });
        input.value = '';
        await done();
        say(`Added <b>${esc(entry.title || entry.file)}</b> to <code>${folder}</code>.`);
      } catch (err) {
        say(`Not added: ${esc(err.message)}`, 'warn');
      }
    });
  });
  document.getElementById(`${prefix}-file`).addEventListener('change', async (e) => {
    const files = [...e.target.files];
    e.target.value = '';
    let added = 0;
    for (const file of files) {
      say(`Uploading ${esc(file.name)} (${added + 1}/${files.length})…`);
      try { await UI.upload(`music/upload?kind=${kind}`, file); added++; } catch (err) { say(`${esc(file.name)}: ${esc(err.message)}`, 'warn'); }
    }
    await done();
    if (added) say(`${added} file(s) added to <code>${folder}</code>.`);
  });
}

function bootMusic() {
/*
 * O R P H I C — Music
 * Free background music for a composition: search Openverse (CC0 / Public Domain / CC BY),
 * preview, download into the library (dist/assets/music) and set it as the music track —
 * looped, faded and ducked under the narration. Plain DOM, no re-rendered inputs.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const api = (route, body, method) => Orphic.api('', route, body, method);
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
    if (M.dirty && !(await UI.confirm('Your music changes are not saved.', { title: 'Discard changes?', ok: 'Discard', danger: true }))) { $('#picker').value = M.comp.id; return; }
    const c = UI.strip(await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET'));
    M.comp = c;
    M.dirty = false;
    Keep.use(c.id);
    paintCurrent();
    paintList();
  }

  async function save() {
    const saved = UI.strip(await api('composition', M.comp));
    M.comp = saved;
    M.dirty = false;
    paintCurrent();
    say('Saved.');
  }

  /* ─────────────────────────── current music (left) ─────────────────────────── */

  function paintCurrent() {
    const box = $('#current');
    const t = musicTrack();
    if (!M.comp) { box.innerHTML = UI.empty('No composition.', 'bx-music'); return; }
    if (!t) {
      box.innerHTML = UI.empty(`No music on <b>${esc(M.comp.title || M.comp.id)}</b> yet. Search on the right, preview with <i class='bx bx-play'></i> and press <b>Use</b>.`, 'bx-music');
      return;
    }
    const slider = (key, label, min, max, step, unit = '') => `
      <label class="field">
        <span class="muted">${label} <b class="value">${Number(t[key] ?? 0)}${unit}</b></span>
        <input type="range" min="${min}" max="${max}" step="${step}" value="${Number(t[key] ?? 0)}" data-key="${key}" data-unit="${unit}">
      </label>`;
    box.innerHTML = `
      <div class="now-playing">
        <span class="now-icon"><i class='bx bx-music'></i></span>
        <div style="min-width:0">
          <div class="title">${esc(t.title || t.src.split('/').pop())}</div>
          <div class="small muted">${esc(t.creator || '')} ${badge(t.license || 'your own file', t.credit)}</div>
        </div>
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
      <a class="small" href="studio">Preview in the Studio <i class='bx bx-right-arrow-alt'></i></a>`;

    box.querySelectorAll('input[type="range"]').forEach((input) => {
      input.addEventListener('input', () => {
        input.parentElement.querySelector('.value').textContent = `${Number(input.value)}${input.dataset.unit}`;
      });
      input.addEventListener('change', () => change(input.dataset.key, Number(input.value)));
    });
    box.querySelector('input[type="checkbox"]').addEventListener('change', (e) => change('loop', e.target.checked));
    $('#save').addEventListener('click', (e) => UI.press(e.currentTarget, save).catch((err) => say(esc(err.message), 'warn')));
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
        <button class="play${M.playing === key ? ' on' : ''}" data-play="${esc(key)}" data-src="${esc(src)}" title="Preview">${M.playing === key ? "<i class='bx bx-pause'></i>" : "<i class='bx bx-play'></i>"}</button>
        <div style="min-width:0">
          <div class="title">${esc(item.title)} ${badge(item.license, item.credit)}</div>
          <div class="meta">${meta}${item.page ? ` · <a href="${esc(item.page)}" target="_blank" rel="noopener">source</a>` : ''}</div>
        </div>
        <div class="actions">
          ${isCurrent ? '<span class="chip ready">In use</span>' : `<button button="primary sm" data-use="${esc(inLibrary ? item.file : item.id)}" data-library="${inLibrary ? 1 : 0}">Use</button>`}
          <button button="sm" data-open="${esc(src)}" data-name="${esc(item.title || '')}" title="Preview in a window (or open in a new tab)"><i class='bx bx-expand-alt'></i></button>
          ${inLibrary ? `<button button="sm" data-delete="${esc(item.file)}" title="Delete from the library"><i class='bx bx-trash'></i></button>` : ''}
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
      if (!s.results.length) out.push(UI.empty('Nothing found — try another word (in English works best).', 'bx-search'));
      if (s.pages > 1) {
        out.push(`<div class="pager">
          <button button="sm" data-page="${s.page - 1}" ${s.page <= 1 ? 'disabled' : ''}><i class='bx bx-chevron-left'></i></button>
          <span class="small muted">${s.page} / ${s.pages}</span>
          <button button="sm" data-page="${s.page + 1}" ${s.page >= s.pages ? 'disabled' : ''}><i class='bx bx-chevron-right'></i></button></div>`);
      }
    }
    out.push(`<div class="list-title">Library · dist/assets/music · ${M.library.length}</div>`);
    out.push(M.library.length
      ? M.library.map((e) => row(e, { key: `l:${e.file}`, src: e.src, inLibrary: true })).join('')
      : UI.empty('Empty. Tracks you use are kept here (or drop your own MP3 files in <code>dist/assets/music</code>).', 'bx-music'));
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
    if (M.dirty && !(await UI.confirm('The unsaved music changes are dropped when you use another track.', { title: 'Drop changes?', ok: 'Continue' }))) return;
    try {
      let file = ref;
      if (!fromLibrary) {
        say('Downloading into the library…');
        file = (await api('music/download', { id: ref })).file;
      }
      const done = await api('music/use', { composition: M.comp.id, file });
      M.comp = UI.strip(done.composition);
      M.dirty = false;
      Keep.drop('cache.music');
      M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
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

  $('#search').addEventListener('submit', (e) => { e.preventDefault(); UI.press(e.target.querySelector('[type="submit"]'), search, 1); });
  wireAudioAdd('music', 'music', say, async () => {
    Keep.drop('cache.music');
    M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
    paintList();
  });
  $('#moods').innerHTML = MOODS.map((m) => `<button type="button" data-mood="${esc(m)}">${esc(m)}</button>`).join('');
  $('#moods').addEventListener('click', (e) => {
    const b = e.target.closest('[data-mood]');
    if (b) { $('#q').value = b.dataset.mood; search(1); }
  });
  $('#list').addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.play) return preview(b.dataset.play, b.dataset.src);
    if (b.dataset.open) { M.audio.pause(); M.playing = null; paintList(); return UI.preview(b.dataset.open, b.dataset.name); }
    if (b.dataset.use) return UI.press(b, use, b.dataset.use, b.dataset.library === '1');
    if (b.dataset.page) return UI.press(b, search, Number(b.dataset.page));
    if (b.dataset.delete && await UI.confirm(b.dataset.delete, { title: 'Delete from the library?', ok: 'Delete', danger: true })) {
      await UI.press(b, async () => {
        await api(`music?file=${encodeURIComponent(b.dataset.delete)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn'));
        Keep.drop('cache.music');
        M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
      });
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
      list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
      UI.online();
      M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
    } catch (e) {
      UI.offline(say);
      return;
    }
    const wanted = UI.wanted(list);
    $('#picker').innerHTML = UI.compositionOptions(list, wanted);
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
    else paintCurrent();
    paintList();
  })();
})();
}

/* bootSound — the page as it boots (runs only on its route) */
function bootSound() {
/*
 * O R P H I C — Sound
 * Sound effects on the timeline of a composition (composition.sounds): search Openverse
 * (CC0 / Public Domain / CC BY, category sound_effect), preview, download into the library
 * (dist/assets/sounds) and drop them at a time — counted from the video start or from a scene.
 * Like Music, but a sound is a clip on the timeline, as many as you like. Plain DOM.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const api = (route, body, method) => Orphic.api('', route, body, method);
  const IDEAS = ['whoosh', 'swoosh', 'click', 'pop', 'ding', 'bell', 'impact', 'riser', 'typing', 'camera shutter', 'applause', 'notification'];

  const S = {
    comp: null,       // the composition as stored
    dirty: false,
    library: [],
    search: null,     // last Openverse answer
    audio: new Audio(),
    playing: null,    // key of the sound being previewed
  };
  S.audio.addEventListener('ended', () => { S.playing = null; paintList(); paintPlaced(); });

  const say = (html, kind = '') => UI.note('#sound-note', html, kind);
  const fmt = (s) => (s == null ? '' : s < 60 ? `${Number(s).toFixed(1)} s` : `${Math.floor(s / 60)}:${String(Math.round(s % 60)).padStart(2, '0')}`);
  const badge = (license, credit) => `<span class="license ${credit ? 'credit' : 'free'}" title="${credit ? 'Credit the author (CC BY)' : 'No credit needed'}">${esc(license || '')}</span>`;
  const round = (v) => Math.round(v * 100) / 100;
  const sceneIds = () => (S.comp ? S.comp.scenes.map((s, i) => String(s.id ?? `scene-${i + 1}`)) : []);
  const anchors = (current) => UI.options([['', 'start of the video'], ...sceneIds().map((id, i) => [id, `scene ${i + 1} · ${id}`])], current ?? '');

  function setDirty(on) {
    S.dirty = on;
    $('#sound-dirty').hidden = !on;
    $('#sound-save').textContent = on ? 'Save •' : 'Save';
  }

  /* ─────────────────────────── composition ─────────────────────────── */

  async function open(id) {
    if (S.dirty && !(await UI.confirm('Your sound changes are not saved.', { title: 'Discard changes?', ok: 'Discard', danger: true }))) { $('#sound-picker').value = S.comp.id; return; }
    S.comp = UI.strip(await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET'));
    setDirty(false);
    Keep.use(S.comp.id);
    $('#sound-from').innerHTML = anchors(S.comp.scenes[0] ? sceneIds()[0] : '');
    paintPlaced();
    paintList();
  }

  async function save() {
    const saved = UI.strip(await api('composition', S.comp));
    S.comp = saved;
    setDirty(false);
    paintPlaced();
    say('<span class="ok">Saved.</span> Preview it in the <a href="studio">Studio</a> — the sounds sit on the Sound lane of the timeline.');
  }

  /* ─────────────────────────── placed sounds (left) ─────────────────────────── */

  function paintPlaced() {
    const box = $('#sound-placed');
    if (!S.comp) { box.innerHTML = UI.empty('No composition.', 'bx-bell'); return; }
    const sounds = S.comp.sounds || [];
    const starts = Orphic.sceneStarts(Orphic.normalize(S.comp));
    $('#sound-count').textContent = sounds.length ? String(sounds.length) : '';
    if (!sounds.length) {
      box.innerHTML = UI.empty(`No sounds on <b>${esc(S.comp.title || S.comp.id)}</b> yet. Search on the right, preview with <i class='bx bx-play'></i> and press <b>Add</b>.`, 'bx-bell');
      return;
    }
    box.innerHTML = sounds.map((s, k) => `
      <div class="placed" data-k="${k}">
        <div class="now-playing">
          <button class="play-mini${S.playing === `p:${k}` ? ' on' : ''}" button="sm" data-play="p:${k}" data-src="${esc(s.src || '')}" title="Preview">${S.playing === `p:${k}` ? "<i class='bx bx-pause'></i>" : "<i class='bx bx-play'></i>"}</button>
          <div style="min-width:0; flex:1">
            <div class="title">${esc(s.title || String(s.src || '').split('/').pop() || s.id)}</div>
            <div class="small muted">heard at ${Orphic.timeAt(s, starts).toFixed(2)} s ${s.license ? badge(s.license, s.credit) : ''}</div>
          </div>
          <button button="sm" class="icon" data-remove="${k}" title="Remove from this video"><i class='bx bx-trash'></i></button>
        </div>
        <div class="placed-grid">
          <label class="field"><span class="muted">At (s)</span><input type="number" min="0" step="0.1" value="${esc(s.start ?? 0)}" data-key="start"></label>
          <label class="field"><span class="muted">From</span><select data-key="scene">${anchors(s.scene)}</select></label>
          <label class="field"><span class="muted">Volume</span><input type="number" min="0" max="4" step="0.05" value="${esc(s.volume ?? 1)}" data-key="volume"></label>
          <label class="field"><span class="muted">Cut after (s)</span><input type="number" min="0" step="0.1" value="${esc(s.duration ?? '')}" placeholder="whole" data-key="duration"></label>
        </div>
      </div>`).join('');
  }

  /** A field of a placed sound changed. "From" keeps the time it is heard at. */
  function change(k, key, value) {
    const s = S.comp.sounds[k];
    if (!s) return;
    if (key === 'scene') {
      const starts = Orphic.sceneStarts(Orphic.normalize(S.comp));
      const at = Orphic.timeAt(s, starts);
      if (value) s.scene = value; else delete s.scene;
      s.start = Math.max(0, round(at - (value ? starts[value] || 0 : 0)));
    } else if (key === 'duration') {
      if (value === '' || Number(value) <= 0) delete s.duration; else s.duration = Number(value);
    } else {
      s[key] = Math.max(0, Number(value) || 0);
    }
    setDirty(true);
    paintPlaced();
  }

  /** Put a library sound on the composition, at the place chosen above. */
  function place(entry) {
    const list = (S.comp.sounds = S.comp.sounds || []);
    const ids = new Set(list.map((s) => s.id));
    let n = list.length + 1;
    while (ids.has(`sound-${n}`)) n++;
    const from = $('#sound-from').value;
    const sound = { id: `sound-${n}`, src: entry.src, ...(from ? { scene: from } : {}), start: Math.max(0, Number($('#sound-at').value) || 0) };
    for (const [key, value] of [['title', entry.title], ['length', entry.duration], ['license', entry.license], ['credit', entry.credit], ['page', entry.page]]) {
      if (value != null && value !== '') sound[key] = value;
    }
    list.push(sound);
    setDirty(true);
    paintPlaced();
    say(`Added <b>${esc(sound.title || sound.src)}</b> as ${esc(sound.id)} — <b>Save</b> to keep it.`);
  }

  /* ─────────────────────────── search + library (right) ─────────────────────────── */

  function row(item, { key, src, inLibrary }) {
    const meta = [item.creator, fmt(item.duration), item.source].filter(Boolean).map(esc).join(' · ');
    return `
      <div class="track">
        <button class="play${S.playing === key ? ' on' : ''}" data-play="${esc(key)}" data-src="${esc(src)}" title="Preview">${S.playing === key ? "<i class='bx bx-pause'></i>" : "<i class='bx bx-play'></i>"}</button>
        <div style="min-width:0">
          <div class="title">${esc(item.title)} ${badge(item.license, item.credit)}</div>
          <div class="meta">${meta}${item.page ? ` · <a href="${esc(item.page)}" target="_blank" rel="noopener">source</a>` : ''}</div>
        </div>
        <div class="actions">
          <button button="primary sm" data-add="${esc(inLibrary ? item.file : item.id)}" data-library="${inLibrary ? 1 : 0}" title="Put it on the timeline at the place on the left"><i class='bx bx-plus'></i> Add</button>
          <button button="sm" data-open="${esc(src)}" data-name="${esc(item.title || '')}" title="Preview in a window (or open in a new tab)"><i class='bx bx-expand-alt'></i></button>
          ${inLibrary ? `<button button="sm" data-delete="${esc(item.file)}" title="Delete from the library"><i class='bx bx-trash'></i></button>` : ''}
        </div>
      </div>`;
  }

  function paintList() {
    const out = [];
    const have = new Map(S.library.filter((e) => e.id).map((e) => [e.id, e]));
    if (S.search) {
      const s = S.search;
      out.push(`<div class="list-title">Openverse · “${esc(s.query)}” · ${s.total} sounds</div>`);
      out.push(...s.results.map((r) => (have.has(r.id)
        ? row({ ...r, ...have.get(r.id) }, { key: `l:${r.id}`, src: have.get(r.id).src, inLibrary: true })
        : row(r, { key: `o:${r.id}`, src: r.url, inLibrary: false }))));
      if (!s.results.length) out.push(UI.empty('Nothing found — try another word (English works best).', 'bx-search'));
      if (s.pages > 1) {
        out.push(`<div class="pager">
          <button button="sm" data-page="${s.page - 1}" ${s.page <= 1 ? 'disabled' : ''}><i class='bx bx-chevron-left'></i></button>
          <span class="small muted">${s.page} / ${s.pages}</span>
          <button button="sm" data-page="${s.page + 1}" ${s.page >= s.pages ? 'disabled' : ''}><i class='bx bx-chevron-right'></i></button></div>`);
      }
    }
    out.push(`<div class="list-title">Library · dist/assets/sounds · ${S.library.length}</div>`);
    out.push(S.library.length
      ? S.library.map((e) => row(e, { key: `l:${e.file}`, src: e.src, inLibrary: true })).join('')
      : UI.empty('Empty. Sounds you add are kept here (or drop your own files in <code>dist/assets/sounds</code>).', 'bx-bell'));
    $('#sound-list').innerHTML = out.join('');
  }

  async function search(page = 1) {
    const q = $('#sound-q').value.trim();
    say('Searching Openverse…');
    try {
      S.search = await api(`music/search?kind=sound&q=${encodeURIComponent(q)}&page=${page}&length=${$('#sound-length').value}`, null, 'GET');
      say('Free sound effects from <a href="https://openverse.org" target="_blank" rel="noopener">Openverse</a> — CC0 / Public Domain need no credit; <b>CC BY</b> needs the author credited.');
    } catch (e) {
      say(`Search failed: ${esc(e.message)}`, 'warn');
    }
    paintList();
  }

  async function reloadLibrary() {
    Keep.drop('cache.sounds');
    S.library = await Keep.fresh('sounds', () => api('music?kind=sound', null, 'GET'), 60000);
  }

  async function add(ref, fromLibrary) {
    if (!S.comp) return;
    try {
      let entry = fromLibrary ? S.library.find((e) => e.file === ref) : null;
      if (!entry) {
        say('Downloading into the library…');
        entry = await api('music/download', { id: ref, kind: 'sound' });
        await reloadLibrary();
      }
      place(entry);
      paintList();
    } catch (e) {
      say(`Could not add it: ${esc(e.message)}`, 'warn');
    }
  }

  function preview(key, src) {
    if (S.playing === key) {
      S.audio.pause();
      S.playing = null;
    } else if (src) {
      S.audio.src = src;
      S.audio.volume = 0.8;
      S.audio.play().catch((e) => say(`Cannot play it: ${esc(e.message)}`, 'warn'));
      S.playing = key;
    }
    paintList();
    paintPlaced();
  }

  /* ─────────────────────────── wiring ─────────────────────────── */

  $('#sound-search').addEventListener('submit', (e) => { e.preventDefault(); UI.press(e.target.querySelector('[type="submit"]'), search, 1); });
  wireAudioAdd('sound', 'sound', say, async () => {
    Keep.drop('cache.sounds');
    S.library = await Keep.fresh('sounds', () => api('music?kind=sound', null, 'GET'), 60000);
    paintList();
  });
  $('#sound-moods').innerHTML = IDEAS.map((m) => `<button type="button" data-idea="${esc(m)}">${esc(m)}</button>`).join('');
  $('#sound-moods').addEventListener('click', (e) => {
    const b = e.target.closest('[data-idea]');
    if (b) { $('#sound-q').value = b.dataset.idea; search(1); }
  });
  $('#sound-list').addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.play) return preview(b.dataset.play, b.dataset.src);
    if (b.dataset.open) { S.audio.pause(); S.playing = null; paintList(); return UI.preview(b.dataset.open, b.dataset.name); }
    if (b.dataset.add) return UI.press(b, add, b.dataset.add, b.dataset.library === '1');
    if (b.dataset.page) return UI.press(b, search, Number(b.dataset.page));
    if (b.dataset.delete && await UI.confirm(b.dataset.delete, { title: 'Delete from the library?', ok: 'Delete', danger: true })) {
      await UI.press(b, async () => {
        await api(`music?kind=sound&file=${encodeURIComponent(b.dataset.delete)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn'));
        await reloadLibrary();
      });
      paintList();
    }
  });
  $('#sound-placed').addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.play) return preview(b.dataset.play, b.dataset.src);
    if (b.dataset.remove !== undefined) {
      const k = Number(b.dataset.remove);
      if (!(await UI.confirm('The sound is removed from this video (it stays in the library).', { title: 'Remove sound?', ok: 'Remove', danger: true }))) return;
      S.comp.sounds.splice(k, 1);
      if (!S.comp.sounds.length) delete S.comp.sounds;
      setDirty(true);
      paintPlaced();
    }
  });
  $('#sound-placed').addEventListener('change', (e) => {
    const input = e.target.closest('[data-key]');
    const card = e.target.closest('.placed');
    if (input && card) change(Number(card.dataset.k), input.dataset.key, input.value);
  });
  $('#sound-save').addEventListener('click', (e) => UI.press(e.currentTarget, save).catch((err) => say(esc(err.message), 'warn')));
  $('#sound-picker').addEventListener('change', (e) => open(e.target.value).catch((err) => say(esc(err.message), 'warn')));
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); save().catch((err) => say(esc(err.message), 'warn')); }
  });
  window.addEventListener('beforeunload', (e) => { if (S.dirty) { e.preventDefault(); e.returnValue = ''; } });

  (async function boot() {
    let list = [];
    try {
      list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
      UI.online();
      S.library = await Keep.fresh('sounds', () => api('music?kind=sound', null, 'GET'), 60000);
    } catch (e) {
      UI.offline(say);
      return;
    }
    const wanted = UI.wanted(list);
    $('#sound-picker').innerHTML = UI.compositionOptions(list, wanted);
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
    else paintPlaced();
    paintList();
  })();
})();
}


/* bootAssets — the page as it boots (runs only on its route) */
function bootAssets() {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const api = (route, body, method) => Orphic.api('', route, body, method);
  const A = { comp: null, list: [], kind: '' };

  const say = (html, kind = '') => UI.note('#asset-note', html, kind);
  const size = UI.size;

  async function open(id) {
    const c = UI.strip(await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET'));
    A.comp = c;
    Keep.use(c.id);
    $('#asset-scene').innerHTML = (c.scenes || []).map((s, i) => `<option value="${i}">${i + 1}. ${esc(s.id || 'scene')}</option>`).join('');
    $('#asset-target').innerHTML = `Adding to <b>${esc(c.title || c.id)}</b> — saved at once.`;
  }

  async function refresh(fresh) {
    if (fresh) Keep.drop('cache.assets');
    A.list = await Keep.fresh('assets', () => api('assets', null, 'GET'), 30000);
    paint();
  }

  const FOLDERS = [
    ['uploads', 'Uploads', 'dist/assets/media — your files'],
    ['remote', 'Remote', 'dist/assets/media/remote — copies cached from URLs (named by a hash of the URL)'],
    ['proxy', 'Proxy', 'dist/assets/media/proxy — light video copies made by FFmpeg for the preview (re-made when deleted)'],
  ];

  // a plain list: nothing is loaded or played here
  function row(a) {
    const use = a.folder === 'proxy' ? '' : `<button button="primary sm" data-act="use">${a.kind === 'audio' ? 'Use as music' : 'Add to scene'}</button>`;
    return `<div class="asset-row" data-src="${esc(a.src)}">
      <span class="asset-kind ${esc(a.kind)}">${esc(a.kind)}</span>
      <span class="asset-name" title="${esc(a.src)}">${esc(a.file)}</span>
      <span class="asset-format">${esc((a.format || '').toUpperCase())}</span>
      <span class="asset-size">${size(a.bytes)}</span>
      <span class="asset-actions">${use}
        <button button="sm" data-act="preview" title="Preview in a window (or open in a new tab)"><i class='bx bx-expand-alt'></i></button>
        <button button="sm" data-act="copy" title="Copy the path for the JSON">Copy</button>
        <button button="sm" data-act="delete" title="Delete the file"><i class='bx bx-trash'></i></button>
      </span>
    </div>`;
  }

  function paint() {
    const list = A.list.filter((a) => !A.kind || a.kind === A.kind);
    $('#asset-grid').innerHTML = FOLDERS.map(([key, label, hint]) => {
      const rows = list.filter((a) => (a.folder || (a.remote ? 'remote' : 'uploads')) === key);
      return `<div class="asset-group">
        <div class="list-title">${esc(label)} · ${rows.length} <span class="muted small">${esc(hint)}</span></div>
        ${rows.length ? rows.map(row).join('') : `<div class="note small empty-line">${key === 'uploads' ? 'Nothing yet — drop files above, or press Upload.' : 'Empty.'}</div>`}
      </div>`;
    }).join('');
  }

  async function upload(files) {
    let done = 0;
    for (const file of files) {
      say(`Uploading ${esc(file.name)} (${done + 1}/${files.length})…`);
      try {
        const res = await fetch(`api/assets?name=${encodeURIComponent(file.name)}`, {
          method: 'POST', headers: { 'Content-Type': file.type || 'application/octet-stream' }, body: file,
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || json.error) throw new Error((json.error && json.error.message) || `HTTP ${res.status}`);
        done++;
      } catch (e) {
        say(`${esc(file.name)}: ${esc(e.message)}`, 'warn');
      }
    }
    await refresh(true);
    if (done) say(`${done} file(s) uploaded. Press <b>Add to scene</b> or copy the path into the JSON.`);
  }

  /** Put an asset into the composition and save it. */
  async function use(src) {
    const a = A.list.find((x) => x.src === src);
    if (!a || !A.comp || a.folder === 'proxy') return;
    const c = A.comp;
    if (a.kind === 'audio') {
      c.audio = (c.audio || []).filter((t) => !t.music);
      c.audio.unshift({ src, music: true, start: 0, volume: 0.35, fadeIn: 1.5, fadeOut: 2.5, loop: true, duck: 0.35, title: a.file });
    } else {
      const i = Number($('#asset-scene').value) || 0;
      const scene = c.scenes[i];
      if (!scene) return;
      const mode = $('#asset-mode').value;
      const el = { type: a.kind, src, fit: 'cover' };
      if (a.kind === 'video') el.loop = true;
      if (mode === 'background') Object.assign(el, { x: '50%', y: '50%', width: '100%', height: '100%' });
      if (mode === 'center') Object.assign(el, { cell: [3, 10, 2, 11], fit: 'contain', in: 'fade' });
      if (mode === 'left') Object.assign(el, { cell: [1, 6, 1, 12], radius: 24, in: 'fade' });
      if (mode === 'right') Object.assign(el, { cell: [7, 12, 1, 12], radius: 24, in: 'fade' });
      scene.elements = scene.elements || [];
      if (mode === 'background') scene.elements.unshift(el); else scene.elements.push(el);
    }
    try {
      const saved = UI.strip(await api('composition', c));
      A.comp = saved;
      Keep.drop('cache.compositions');
      say(a.kind === 'audio'
        ? `<b>${esc(a.file)}</b> is the music of ${esc(c.title || c.id)} now. Fine-tune it on the Music page.`
        : `Added to scene <b>${esc(c.scenes[Number($('#asset-scene').value) || 0].id)}</b>. <a href="studio">See it in the Studio <i class='bx bx-right-arrow-alt'></i></a>`);
    } catch (e) {
      say(`Not saved: ${esc(e.message)}`, 'warn');
    }
  }

  // wiring
  $('#asset-filters').addEventListener('click', (e) => {
    const b = e.target.closest('[data-kind]');
    if (!b) return;
    A.kind = b.dataset.kind;
    document.querySelectorAll('#asset-filters button').forEach((x) => x.classList.toggle('on', x === b));
    paint();
  });
  $('#asset-file').addEventListener('change', (e) => { upload([...e.target.files]); e.target.value = ''; });
  $('#asset-add').addEventListener('submit', (e) => {
    e.preventDefault();
    const url = $('#asset-url').value.trim();
    if (!url) return $('#asset-url').focus();
    UI.press(e.target.querySelector('[type="submit"]'), async () => {
      say('Downloading…');
      try {
        const a = await api('assets/url', { url });
        $('#asset-url').value = '';
        await refresh(true);
        say(`Added <b>${esc(a.file)}</b> (${esc(a.kind)}) to <code>dist/assets/media/remote/</code> — a composition can also use the link itself as "src".`);
      } catch (err) {
        say(`Not added: ${esc(err.message)}`, 'warn');
      }
    });
  });
  const drop = $('#asset-drop');
  ['dragenter', 'dragover'].forEach((t) => document.addEventListener(t, (e) => { e.preventDefault(); drop.classList.add('over'); }));
  ['dragleave', 'drop'].forEach((t) => document.addEventListener(t, (e) => { e.preventDefault(); if (t === 'drop' || !e.relatedTarget) drop.classList.remove('over'); }));
  document.addEventListener('drop', (e) => { if (e.dataTransfer && e.dataTransfer.files.length) upload([...e.dataTransfer.files]); });
  $('#asset-grid').addEventListener('click', async (e) => {
    const b = e.target.closest('[data-act]');
    if (!b) return;
    const src = b.closest('.asset-row').dataset.src;
    if (b.dataset.act === 'use') return UI.press(b, use, src);
    if (b.dataset.act === 'preview') return UI.preview(src);
    if (b.dataset.act === 'copy') return navigator.clipboard.writeText(src).then(() => say(`Copied <code>${esc(src)}</code> — use it as "src" in the JSON.`));
    if (b.dataset.act === 'delete' && await UI.confirm(src, { title: 'Delete this file?', ok: 'Delete', danger: true })) {
      await UI.press(b, () => api(`assets?src=${encodeURIComponent(src)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn')));
      refresh(true);
    }
  });
  $('#asset-picker').addEventListener('change', (e) => open(e.target.value).catch((err) => say(esc(err.message), 'warn')));

  (async function boot() {
    let list = [];
    try {
      list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
      UI.online();
    } catch (e) {
      UI.offline(say);
      return;
    }
    const wanted = UI.wanted(list);
    $('#asset-picker').innerHTML = UI.compositionOptions(list, wanted);
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
    await refresh(false).catch((e) => say(esc(e.message), 'warn'));
  })();
}

/* bootStory — the page as it boots (runs only on its route) */
function bootStory() {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const api = (route, body, method) => Orphic.api('', route, body, method);
  const S = { story: null, list: [], dirty: false };
  const say = (html, kind = '') => UI.note('#story-note', html, kind);
  const options = UI.options;
  const words = (t) => String(t || '').trim().split(/\s+/).filter(Boolean).length;
  const guess = (t) => (words(t) ? Math.max(3, Math.round((words(t) / 2.5 + 1.2) * 10) / 10) : 4);

  function blank() {
    return { id: '', title: '', format: 'landscape', voice: '', script: '', notes: '', assets: [], scenes: [] };
  }

  /** An editable list of assets (local path or URL), for the story or one scene. */
  const assetRows = (list) => `${(list || []).map((a, j) => `
    <div class="story-asset">
      <input data-asset value="${esc(a)}" list="story-media" placeholder="https://… or assets/media/…">
      <button button="sm" class="icon" data-act="asset-remove" data-j="${j}" title="Remove this asset"><i class='bx bx-x'></i></button>
    </div>`).join('')}<button button="sm" data-act="asset-add" title="Add an asset (local or URL)"><i class='bx bx-plus'></i> Asset</button>`;
  const readAssets = (box) => [...box.querySelectorAll('[data-asset]')].map((input) => input.value.trim());
  function assetAct(b, list) {
    if (b.dataset.act === 'asset-add') list.push('');
    if (b.dataset.act === 'asset-remove') list.splice(Number(b.dataset.j), 1);
  }

  function dirty(on = true) {
    S.dirty = on;
    $('#story-save').textContent = on ? 'Save •' : 'Save';
  }

  /* list */
  async function refreshList(fresh) {
    if (fresh) Keep.drop('cache.stories');
    S.list = await Keep.fresh('stories', () => api('stories', null, 'GET'), 10000);
    $('#story-count').textContent = S.list.length ? String(S.list.length) : '';
    $('#story-list').innerHTML = S.list.length ? S.list.map((x) => `
      <button class="story-item${S.story && S.story.id === x.id ? ' active' : ''}" data-id="${esc(x.id)}">
        <span class="story-item-title">${esc(x.title || x.id)}</span>
        <span class="small muted">${esc(x.format)} · ${x.scenes} scenes · ~${x.duration}s${x.voice ? ` · ${esc(x.voice)} voice` : ''}${x.composition ? ' · <b>video</b>' : ''}</span>
      </button>`).join('') : UI.empty('No stories yet — press <b>New story</b>.', 'bx-book-open');
  }

  /* editor */
  function fill() {
    const s = S.story;
    $('#story-body').hidden = !s;
    if (!s) return;
    s.assets = s.assets || [];
    $('#story-title').value = s.title;
    $('#story-id').value = s.id;
    $('#story-format').innerHTML = options(Object.entries(Orphic.FORMATS).map(([k, f]) => [k, `${k} — ${f[0]}×${f[1]} · ${f[3]}`]), s.format);
    $('#story-voice').value = s.voice || '';
    $('#story-script').value = s.script || '';
    $('#story-notes').value = s.notes || '';
    paintAssets();
    paintScenes();
    paintLibrary();
    $('#story-open').disabled = !s.composition;
  }

  function paintAssets() {
    $('#story-assets').innerHTML = assetRows(S.story.assets);
  }

  /** Suggestions for the asset inputs: uploads, music and sounds already in the library. */
  async function paintLibrary() {
    const [music, sounds, assets] = await Promise.all([
      Keep.fresh('music', () => api('music', null, 'GET'), 60000).catch(() => []),
      api('music?kind=sound', null, 'GET').catch(() => []),
      Keep.fresh('assets', () => api('assets', null, 'GET'), 30000).catch(() => []),
    ]);
    const rows = [
      ...assets.filter((a) => a.folder !== 'proxy').map((a) => [a.src, `${a.kind} · ${a.file}`]),
      ...music.map((m) => [m.src, `music · ${m.title || m.file}`]),
      ...sounds.map((m) => [m.src, `sound · ${m.title || m.file}`]),
    ];
    $('#story-media').innerHTML = rows.map(([v, l]) => `<option value="${esc(v)}">${esc(l)}</option>`).join('');
  }

  function paintScenes() {
    const s = S.story;
    const total = s.scenes.reduce((sum, x) => sum + (Number(x.duration) || guess(x.narration)), 0);
    $('#story-total').textContent = s.scenes.length ? `${s.scenes.length} scenes · ~${Math.round(total)}s` : '';
    $('#story-scenes').innerHTML = s.scenes.length ? s.scenes.map((x, i) => `
      <div class="story-scene" data-i="${i}">
        <header>
          <span class="scene-no">${i + 1}</span>
          <input data-k="title" value="${esc(x.title || '')}" placeholder="Scene title">
          <input data-k="duration" type="number" min="1" step="0.5" value="${esc(x.duration || '')}" placeholder="${guess(x.narration)}" title="Seconds (empty = from the narration)">
          <span class="actions">
            <button button="sm" data-act="up" title="Move up"><i class='bx bx-up-arrow-alt'></i></button>
            <button button="sm" data-act="down" title="Move down"><i class='bx bx-down-arrow-alt'></i></button>
            <button button="sm" data-act="remove" title="Delete"><i class='bx bx-trash'></i></button>
          </span>
        </header>
        <div class="story-scene-body">
          <label class="field"><span class="muted">Hook — what grabs attention</span><textarea data-k="hook" rows="2">${esc(x.hook || '')}</textarea></label>
          <label class="field"><span class="muted">Narration — what is said</span><textarea data-k="narration" rows="2">${esc(x.narration || '')}</textarea></label>
          <label class="field"><span class="muted">Visual — what is seen</span><textarea data-k="visual" rows="2">${esc(x.visual || '')}</textarea></label>
          <div class="field wide-field"><span class="muted">Assets for this scene (local or URL)</span><div class="story-assets">${assetRows(x.assets)}</div></div>
        </div>
      </div>`).join('') : UI.empty('No scenes yet — press <b>Script → scenes</b> or <b>+ Scene</b>, or let your AI write them.', 'bx-layer');
  }

  /** Read the form back into S.story. */
  function read() {
    const s = S.story;
    if (!s) return null;
    s.title = $('#story-title').value.trim();
    s.id = Orphic.slug($('#story-id').value.trim() || s.title || 'story');
    s.format = $('#story-format').value;
    s.voice = $('#story-voice').value;
    s.script = $('#story-script').value;
    s.notes = $('#story-notes').value;
    s.assets = readAssets($('#story-assets'));
    document.querySelectorAll('.story-scene').forEach((card) => {
      const x = s.scenes[Number(card.dataset.i)];
      card.querySelectorAll('[data-k]').forEach((input) => {
        x[input.dataset.k] = input.dataset.k === 'duration' ? (Number(input.value) || '') : input.value;
      });
      x.assets = readAssets(card);
    });
    return s;
  }

  async function open(id) {
    if (S.dirty && !(await UI.confirm('Your changes on this story are not saved.', { title: 'Discard changes?', ok: 'Discard', danger: true }))) return;
    S.story = await api(`story?id=${encodeURIComponent(id)}`, null, 'GET');
    Keep.write('story', id, localStorage);
    dirty(false);
    fill();
    refreshList();
    say(`Opened <b>${esc(S.story.title || S.story.id)}</b>.${S.story.composition ? ` Its video: <b>${esc(S.story.composition)}</b>.` : ''}`);
  }

  async function save() {
    const s = read();
    if (!s) return null;
    if (!s.title) { say('Give the story a title first.', 'warn'); return null; }
    try {
      S.story = await api('story', s);
      Keep.write('story', S.story.id, localStorage);
      dirty(false);
      fill();
      await refreshList(true);
      say(`Saved <code>storage/stories/${esc(S.story.id)}.json</code>.`);
      return S.story;
    } catch (e) {
      say(esc(e.message), 'warn');
      return null;
    }
  }

  // wiring
  $('#story-new').addEventListener('click', async () => {
    if (S.dirty && !(await UI.confirm('Your changes on this story are not saved.', { title: 'Discard changes?', ok: 'Discard', danger: true }))) return;
    S.story = blank();
    dirty(false);
    fill();
    refreshList();
    $('#story-title').focus();
    say('A new story — give it a title, write the script, then <b>Save</b>.');
  });
  $('#story-list').addEventListener('click', (e) => {
    const b = e.target.closest('[data-id]');
    if (b) UI.press(b, open, b.dataset.id).catch((err) => say(esc(err.message), 'warn'));
  });
  $('#story-body').addEventListener('input', () => dirty());
  $('#story-title').addEventListener('input', () => dirty());
  $('#story-save').addEventListener('click', (e) => UI.press(e.currentTarget, save));
  $('#story-open').addEventListener('click', () => {
    if (!S.story || !S.story.composition) return;
    Keep.use(S.story.composition);
    location.href = 'studio';
  });
  $('#story-delete').addEventListener('click', async (e) => {
    const button = e.currentTarget; // gone after the first await
    if (!S.story || !S.story.id || !(await UI.confirm(`"${S.story.title || S.story.id}" — its composition stays.`, { title: 'Delete this story?', ok: 'Delete', danger: true }))) return;
    await UI.press(button, () => api(`story?id=${encodeURIComponent(S.story.id)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn')));
    S.story = null;
    dirty(false);
    fill();
    refreshList(true);
    say('Deleted.');
  });
  $('#story-add').addEventListener('click', () => {
    if (!S.story) return;
    read();
    S.story.scenes.push({ id: `scene-${S.story.scenes.length + 1}`, title: '', hook: '', narration: '', visual: '', assets: [], duration: '' });
    paintScenes();
    dirty();
  });
  $('#story-split').addEventListener('click', async () => {
    if (!S.story) return;
    read();
    const parts = S.story.script.split(/\n\s*\n|\n(?=\S)/).map((p) => p.trim()).filter(Boolean);
    if (!parts.length) return say('Write the script first — one paragraph per scene.', 'warn');
    if (S.story.scenes.length && !(await UI.confirm(`The ${S.story.scenes.length} scene(s) are replaced with ${parts.length} from the script.`, { title: 'Replace the scenes?', ok: 'Replace' }))) return;
    S.story.scenes = parts.map((p, i) => ({ id: `scene-${i + 1}`, title: '', hook: '', narration: p, visual: '', assets: [], duration: '' }));
    paintScenes();
    dirty();
    say(`${parts.length} scene(s) from the script — add titles, visuals and assets, then <b>Save</b>.`);
  });
  $('#story-assets').addEventListener('click', (e) => {
    const b = e.target.closest('[data-act]');
    if (!b || !S.story) return;
    read();
    assetAct(b, S.story.assets);
    paintAssets();
    if (b.dataset.act === 'asset-add') [...document.querySelectorAll('#story-assets [data-asset]')].pop()?.focus();
    dirty();
  });
  $('#story-scenes').addEventListener('click', async (e) => {
    const b = e.target.closest('[data-act]');
    if (!b) return;
    read();
    const i = Number(b.closest('.story-scene').dataset.i);
    const list = S.story.scenes;
    if (b.dataset.act.startsWith('asset-')) {
      assetAct(b, list[i].assets);
      paintScenes();
      if (b.dataset.act === 'asset-add') [...document.querySelectorAll(`.story-scene[data-i="${i}"] [data-asset]`)].pop()?.focus();
      return dirty();
    }
    if (b.dataset.act === 'remove') {
      if (!(await UI.confirm('Its narration, visual and assets go with it.', { title: 'Delete this scene?', ok: 'Delete', danger: true }))) return;
      list.splice(i, 1);
    }
    if (b.dataset.act === 'up' && i > 0) [list[i - 1], list[i]] = [list[i], list[i - 1]];
    if (b.dataset.act === 'down' && i < list.length - 1) [list[i + 1], list[i]] = [list[i], list[i + 1]];
    paintScenes();
    dirty();
  });
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); save(); }
  });
  window.addEventListener('beforeunload', (e) => { if (S.dirty) { e.preventDefault(); e.returnValue = ''; } });

  (async function boot() {
    fill();
    try {
      await refreshList(false);
      UI.online();
    } catch (e) {
      return UI.offline(say);
    }
    const remembered = Keep.read('story', localStorage);
    const wanted = S.list.some((x) => x.id === remembered) ? remembered : (S.list[0] && S.list[0].id);
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
  })();
}

/* bootMovies — the page as it boots (runs only on its route) */
function bootMovies() {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const api = (route, body, method) => Orphic.api('', route, body, method);
  const size = UI.size;
  const when = (iso) => { try { return new Date(iso).toLocaleString(); } catch (e) { return iso || ''; } };

  async function refresh() {
    let list = [];
    try {
      list = await api('renders?limit=500', null, 'GET');
      UI.online();
    } catch (e) {
      UI.offline((html, kind) => UI.note('#movies-note', html, kind));
      return;
    }
    $('#movies-count').textContent = list.length ? String(list.length) : '';
    $('#movies-note').innerHTML = list.length ? 'Open plays the file in a new tab; Download saves it.' : '';
    if (!list.length) { $('#movie-list').innerHTML = UI.empty('No renders yet — press <b>Render video</b> in the Studio.', 'bx-film'); return; }
    // a plain list: nothing is loaded or played here
    $('#movie-list').innerHTML = list.map((j) => {
      const done = j.status === 'done' && j.url;
      return `<div class="movie-row" data-job="${esc(j.job)}">
        <span class="asset-kind ${done ? 'video' : ''}">${esc((j.format || '').toUpperCase())}</span>
        <span class="movie-name"><b>${esc(j.id || j.job)}</b><span class="small muted">${esc(j.job)}</span></span>
        <span class="asset-format">${j.width || ''}×${j.height || ''} · ${j.fps || ''} fps · ${j.duration || ''} s</span>
        <span class="asset-size">${size(j.bytes)}</span>
        <span class="asset-format">${esc(when(j.created))}</span>
        <span class="asset-actions">
          ${done ? `<a button="primary sm" href="${esc(j.url)}" target="_blank" rel="noopener">Open</a>
          <a button="sm" href="${esc(j.url)}&download=1">Download</a>` : `<span class="chip ${j.status === 'rendering' ? 'busy' : 'pending'}">${esc(j.status || '?')}</span>`}
          <button button="sm" class="icon" data-act="delete" title="Delete this render"><i class='bx bx-trash'></i></button>
        </span>
      </div>`;
    }).join('');
  }

  $('#movies-reload').addEventListener('click', (e) => UI.press(e.currentTarget, refresh));
  $('#movie-list').addEventListener('click', async (e) => {
    const b = e.target.closest('[data-act="delete"]');
    if (!b) return;
    const job = b.closest('.movie-row').dataset.job;
    if (!(await UI.confirm(job, { title: 'Delete this render?', ok: 'Delete', danger: true }))) return;
    await UI.press(b, () => api(`render?job=${encodeURIComponent(job)}`, null, 'DELETE').catch((err) => UI.note('#movies-note', esc(err.message), 'warn')));
    refresh();
  });
  refresh();
}

/* bootHome — the landing page: the title, Go to Studio / GitHub, feature cards, and two small movie windows
 * ([data-reel]) that each cycle through the rendered movies on their own (window 2 starts one movie later) */
function bootHome() {
  'use strict';

  const esc = Exura.escape;
  const PLAYABLE = ['mp4', 'webm', 'gif'];
  const reels = [...document.querySelectorAll('.home [data-reel]')].map((el) => ({ el, offset: Number(el.dataset.reel) || 0, index: 0, timer: null }));
  let movies = [];

  function stop(r) {
    clearTimeout(r.timer);
    r.el.querySelectorAll('video').forEach((v) => v.pause());
  }

  /** Show movie i in window r: only it plays (muted); the next comes when it ends, or after 12 s. */
  function show(r, i) {
    if (!movies.length) return;
    stop(r);
    r.index = (i + movies.length) % movies.length;
    r.el.querySelectorAll('.slide').forEach((s, k) => s.classList.toggle('on', k === r.index));
    const video = r.el.querySelector(`.slide[data-i="${r.index}"] video`);
    const next = () => show(r, r.index + 1);
    if (video) {
      video.currentTime = 0;
      video.play().catch(() => {});
      video.onended = movies.length > 1 ? next : () => { video.currentTime = 0; video.play().catch(() => {}); };
    }
    if (movies.length > 1) r.timer = setTimeout(next, Math.min(Number(movies[r.index].duration) || 8, 12) * 1000 + 400);
  }

  async function load() {
    let list = [];
    try {
      list = await Orphic.api('', 'renders?limit=40', null, 'GET');
      UI.online();
    } catch (e) {
      UI.offline();
      return;
    }
    movies = list.filter((j) => j.status === 'done' && j.url && PLAYABLE.includes(String(j.format).toLowerCase())).slice(0, 12);
    if (!movies.length) {
      reels.forEach((r) => r.el.remove()); // no movies yet: the title and the cards alone
      return;
    }
    const slides = movies.map((j, i) => `<div class="slide" data-i="${i}">${String(j.format).toLowerCase() === 'gif'
      ? `<img src="${esc(j.url)}" alt="">`
      : `<video src="${esc(j.url)}" muted playsinline preload="metadata"></video>`}</div>`).join('');
    reels.forEach((r) => {
      r.el.innerHTML = slides;
      r.el.title = 'Rendered with Orphic';
      setTimeout(() => show(r, r.offset), 2400 + r.offset * 300); // after the title has formed
    });
  }

  document.addEventListener('visibilitychange', () => reels.forEach((r) => (document.hidden ? stop(r) : show(r, r.index))));
  load();
}

/* P A G E S */

/** Boot `page` when one of `paths` matches the address; otherwise remove its template. */
function routed(page, paths, boot) {
  let hit = false;
  paths.forEach((path) => page.router(path, () => { hit = true; }));
  if (!hit) return page.dom.remove();
  // the shared header: this page's tab lights up
  const key = page.name.replace(/-page$/, '');
  document.querySelectorAll('#app-tabs a').forEach((a) => a.classList.toggle('active', a.dataset.page === key));
  document.body.dataset.page = key;
  boot();
}

// the landing page at / (the Studio moved to /studio)
class PageHome {
  static name = 'home-page';
  static async start() { routed(this, ['/', '/index.php'], bootHome); }
}
Exura.module(PageHome);

class PageStudio {
  static name = 'studio-page';
  static async start() { routed(this, ['/studio', '/studio/'], bootStudio); }
}
Exura.module(PageStudio);

// the Voice page (it was called Narrator: /narrator still opens it)
class PageNarrator {
  static name = 'narrator-page';
  static async start() { routed(this, ['/voice', '/voice/', '/narrator', '/narrator/'], bootNarrator); }
}
Exura.module(PageNarrator);

class PageSound {
  static name = 'sound-page';
  static async start() { routed(this, ['/sound', '/sound/'], bootSound); }
}
Exura.module(PageSound);

class PageStory {
  static name = 'story-page';
  static async start() { routed(this, ['/story', '/story/'], bootStory); }
}
Exura.module(PageStory);

// the documents (README, COMPOSITION, CHANGELOG, JOURNEY) as Markdown: marked + DOMPurify from jsDelivr
function bootDocs() {
  'use strict';

  const name = new URLSearchParams(location.search).get('name') || 'readme';
  const body = document.getElementById('docs-body');
  const libs = ['https://cdn.jsdelivr.net/npm/marked@12.0.2/marked.min.js', 'https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js'];
  const load = (src) => new Promise((resolve, reject) => {
    const tag = document.createElement('script');
    tag.src = src;
    tag.crossOrigin = 'anonymous';
    tag.onload = resolve;
    tag.onerror = reject;
    document.head.append(tag);
  });
  document.querySelectorAll('#docs-nav [data-doc]').forEach((a) => a.classList.toggle('active', a.dataset.doc === name));
  document.querySelector('.docs-fab')?.classList.add('active');
  (async () => {
    let doc;
    try { doc = await Orphic.api('', 'docs?name=' + encodeURIComponent(name), undefined, 'GET'); } catch (err) {
      body.innerHTML = `<p class="muted">${Exura.escape(err.message)}</p>`;
      return;
    }
    document.title = doc.file + ' · Orphic';
    document.getElementById('docs-meta').textContent = `${doc.file} · ${new Date(doc.updatedAt).toLocaleString()}`;
    body.innerHTML = `<pre>${Exura.escape(doc.text)}</pre>`;
    try {
      await Promise.all(libs.map(load));
      body.innerHTML = window.DOMPurify.sanitize(window.marked.parse(doc.text, { gfm: true }), { USE_PROFILES: { html: true } });
      body.querySelectorAll('a[href^="http"]').forEach((a) => { a.target = '_blank'; a.rel = 'noopener noreferrer'; });
    } catch (e) {
      // offline: the plain text stays
    }
  })();
}

class PageDocs {
  static name = 'docs-page';
  static async start() { routed(this, ['/docs', '/docs/'], bootDocs); }
}
Exura.module(PageDocs);

class PageMovies {
  static name = 'movies-page';
  static async start() { routed(this, ['/movies', '/movies/'], bootMovies); }
}
Exura.module(PageMovies);

class PageAssets {
  static name = 'assets-page';
  static async start() { routed(this, ['/assets', '/assets/'], bootAssets); }
}
Exura.module(PageAssets);

class PageMusic {
  static name = 'music-page';
  static async start() { routed(this, ['/music', '/music/'], bootMusic); }
}
Exura.module(PageMusic);

// <body>: the loader — unknown paths fall back to the landing page
class Pages {
  static start() {
    Exura.dom('body').attr('dark', '');
    UI.status();
    const clean = UI.$('#app-clean');
    if (clean) clean.addEventListener('click', () => Cleanup.open());
    const known = ['/', '/index.php', '/studio', '/studio/', '/story', '/story/', '/voice', '/voice/', '/narrator', '/narrator/', '/sound', '/sound/',
      '/music', '/music/', '/assets', '/assets/', '/movies', '/movies/', '/docs', '/docs/'];
    if (!known.includes(location.pathname)) history.replaceState(null, '', '/' + location.search);
    // an old link to a composition (/?composition=…, from MCP) still opens it in the Studio
    if (location.pathname === '/' && new URLSearchParams(location.search).has('composition')) history.replaceState(null, '', '/studio' + location.search);
    PageHome.start();
    PageStudio.start();
    PageNarrator.start();
    PageSound.start();
    PageMusic.start();
    PageAssets.start();
    PageStory.start();
    PageMovies.start();
    PageDocs.start();
    // composition pickers (not on the Studio: it has its own card): the Studio look, repainted when a page fills its <select>
    let pickTimer = null;
    if (!location.pathname.startsWith("/studio")) new MutationObserver(() => { clearTimeout(pickTimer); pickTimer = setTimeout(() => UI.pickers(), 30); })
      .observe(document.body, { childList: true, subtree: true });
    UI.pickers();
  }
}

document.addEventListener('DOMContentLoaded', () => Pages.start());
