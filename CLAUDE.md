# CLAUDE.md — Orphic

Programmatic video framework: JSON composition → browser canvas engine → FFmpeg → video. Also an MCP server, so Claude can write videos. Owner works on **Windows** (PHP 8.2 portable at `C:\DEVNEET\...`), tests locally; answer in **Indonesian**, short. Push straight to `main` (owner's standing instruction). Do not put the owner's email in commands (privacy plugin blocks it) — use the configured git identity.

## Stack (DEVNEET ecosystem — keep it)
- **Rune** (`devneet/rune`, Composer): the runite `cast` is the CLI. Modes: Liberation unlocked (`Rune\Ethereal::liberation()`), tools kept in `@liberation/<name>@latest/` via `php cast sentinel --runtime-url=<url> --name=<name>@latest` (Rune unpacks only zip / tar.gz / tar.bz2 / tar by URL suffix; needs PHP ≥ 8.2).
- **ExuraPHP** (`lib/exura/exura.php`, vendored): HTTP API, `Exura::module(method, route, fn)`, JSON with `data`.
- **ExuraJS / ExuraCSS** (`src/vessel/`, installed by `php exura setup`): Studio UI modules (`Exura.module(function name(){})` + `<exura-name>` templates, `{{x}}` escaped, `{{{x}}}` raw) and attribute styling.
- No Node/Playwright (removed on purpose). No Motion / anime.js: they drive DOM in real time; the engine needs closed-form, seekable values per frame, so easings (incl. cubic-bezier/steps), stagger and presets are implemented natively in orphic.js.
- **GSAP** is the exception because it can be seeked: GSAP 3.12.5 from the jsDelivr CDN (`Motion.src`, NOT bundled, no local copy; loaded by script tag on first use) + the layer `src/vessel/gsap.js` (bundled after orphic.js) = an engine plugin (`Orphic.use({load, scene, element})`, hooks in Engine.load / drawScene / evaluate). Element `gsap` (time from el.start) and scene `gsap` (steps with `target` ids) → paused timelines on one proxy object per element, `seek(t, true)` per frame, `lazy:false`, no callbacks; driven keys overwrite props after `animation`; keepSafe skips GSAP-moved x/y. PHP validates in `Composition::gsapErrors`.

## Layout
```
cast                      Rune runite: every command (casts below)
core/ (PSR-4 Orphic\)     Orphic (paths, ffmpeg), Composition (schema v1 normalize/validate/warnings/narration*),
                          Store (storage/compositions/*.json), Render (jobs, FFmpeg via proc_open args, run()),
                          Narration (save/generate/preview voice files), EdgeTts (python -m edge_tts),
                          Liberation (find kept binaries, shallowest), Story (storage/stories/*.json pre-production: normalize/validate/save/build → composition), Music (Openverse search/download, library dist/assets/music + library.json, use()), Mcp/{Server,Tools,Resources,Prompts,RpcException}
src/                      THE WEB — edit here, then `php cast build` (Rune Crafter, relic-web-exura style):
  index.head.html         <head>
  index.html              <body>: one shared <header class="bar"> (same on every page: tabs, API + FFmpeg dots, #loadbar; page tools such as the composition picker sit in the page's .side-pick / panel heads) + <exura-story-page> / <exura-studio-page> / <exura-narrator-page> (Voice, /voice + /narrator) / <exura-sound-page> / <exura-music-page> / <exura-assets-page> / <exura-movies-page>; tabs Story · Studio · Voice · Sound · Music · Assets · Movies
  index.css               color theme (pure black ladder + primary #5DA6E0) + app layout; base look = vessel/exura.theme.css
  index.js                UI (shared helpers: api, strip, wanted, options, note, empty, press(btn, fn) spinner, online/offline/status, modal → confirm/prompt/choose (no native dialogs), fetch wrapper → load bar for api/ URLs; routed() sets the active tab). Preview controls are styled under #stage-wrap only; the play icon is swapped only when the state changes (icons have pointer-events:none) +
                          Keep (localStorage: current composition, no ?composition= in URLs; sessionStorage: cached status/compositions/music, Keep.drop after changes) +
                          bootStory/bootStudio/bootNarrator/bootMusic/bootAssets/bootMovies + classes Page*; timeline + inspector use delegated listeners and edit the JSON (editor.read → setSource → apply)
                          Studio editor = Form | JSON (`form`, Keep 'editorMode'): the form reads #source, a change writes only its key (set(path, type)), animated/object values jump to the JSON; repaint once per rAF keeping focus. Per-frame work is cached (timeline.mark blocks, transport nodes, exporter re-renders only on percent/phase change); Narrator hashes cached per voice settings
                          (ExuraJS class modules, `static name`, `routed()` → this.router(path) else dom.remove())
  index.php               front door: /api/* → require dist/api.php; static files; else the page
  api.php                 ExuraPHP routes (status, compositions, validate, render/*, narration*, music*, mcp)
  vessel/                 exura.css, exura.theme.css (base look, temp), exura.js, exura.php (php exura setup), orphic.js (engine: Easing, THEMES,
                          PRESETS, LOOPS, FORMATS, Engine, Player, Exporter, Narrator, normalize, narrationHash)
dist/                     web root, BUILT (git-ignored, run php cast build): index.php = UI (vessel css/js + src/index.*), api.php = vessel exura.php + src/api.php;
                          dist/assets/ = user media, narration (git-ignored), music (git-ignored)
exura                     runite: installs Exura into src/vessel/ (EXURA_DIST)
storage/examples/         hello-orphic, orphic-intro (narration), travel-reel (portrait, images+video), cinematic-trailer (video, grade, lens), templates-showcase, gsap-showcase — tracked in git; `cast seed` copies them into storage/compositions
COMPOSITION.md            the composition format (root; there is no docs/)
JOURNEY.md                the DEVNEET journey (devneet-id/lore covenant/journey.md): add an entry on every difficulty / milestone, oldest first, agent entries marked
storage/ (compositions, stories, renders), dist/assets/narration|music|media/remote|proxy, @liberation/, .echoes/   git-ignored
```

## Casts
`build` (src/ → dist/index.php + dist/api.php; run after every UI/API edit) · `setup` (wizard: FFmpeg, examples, hostname, cloudflared login) · `start` (serve + tunnel in Specter windows; `--hostname` remembered in `.echoes/data.json`, `--quick`, `--local`, `--forget`) · `check` (machine + MCP endpoint diagnosis, `--url`) · `serve` (`--port --url --public`) · `tunnel` (`--install --login --name --hostname --token`) · `ffmpeg` (`--install`, Windows via Liberation; brew/apt hint otherwise) · `voice` (`--install` portable Python + `pip install edge-tts`, `--test`) · `narrate --id [--all]` · `music` (`--search --get --use --id`) · `mcp` (stdio) · `mcp-config` · `new` · `seed [--force]` (storage/examples → storage/compositions) · `list` · `validate --file` · `lint` (php -l + node --check all files — run after edits).

## Style system (composition)
Theme (`midnight sunset neon paper ocean mono`, `$token` / `$token/NN` resolved in `Engine.prepare`, never in `content`) → `styles` (named, merged under the element; PHP `Composition::styled`) → `in`/`out`/`loop` presets (`effectOf` + `effectAt`; text `split` letter/word/line + `stagger`; `mask-*` clips, `wipe*` reveal, `typewriter`) → scene `background` (gradient+spin, radial, blobs, image, grid/dots), `camera`, `overlay` (grain/vignette/scanlines/letterbox/tint), transitions (16) → raw `animation`. Elements: text (box, counter, gradient color), rect, circle (progress ring), polygon, star, line, path (SVG d, progress draw-on), image, particles (seeded modes). Preset/theme/transition names exist in BOTH `orphic.js` and `Composition.php` constants — keep in sync, plus `describe()` and COMPOSITION.md.

## Layout & templates
`gridOf` = 12×12 over the safe area (`grid` on composition/scene); element `cell: [c1,c2,r1,r2]` / `place` (3×3 keywords) → `placed()` in `Engine.prepare` (after styles, before tokens) sets x/y/size/maxWidth/align. Scene `template` (TEMPLATES in JS: title, lower-third, quote, list, stat, split, cta, credits, caption) expands to elements first (scene elements on top), layout varies by `g.portrait`. PHP mirrors names/required fields in `Composition::TEMPLATES` / `PLACES` (validate + describe).

## Media & finish
`image`/`video` src = URL or path under dist/; with the server online (`Orphic.MEDIA.proxy`) they load via `GET /api/media?src=` (`core/Media.php`: remote → dist/assets/media/remote/<sha1>.<ext>, byte-range streaming; Render::asset uses it for FFmpeg audio). Video: one <video> per element id, `videoTime` (trim/speed/loop), `renderExact(frame)` seeks visible videos then draws (Exporter + paused preview), `playVideos` in real time; `volume>0` → `videoTracks` (PHP + JS, `end` → atrim). Fonts: any non-local fontFamily + `fonts: ["Name"]` load from Google Fonts per family (weights used; fallback plain family). Safe area (default 6%/8%, portrait 7%/10%; `safe:false`): text wraps at safe width, shrinks long words, `keepSafe` pulls boxes inside unless x/y animated; Studio ▭ = `engine.guides`. Finish order: scene → `drawLens` (bloom ¼-size blur, aberration via channel buffers, flare, leak) → `applyGrade` (`gradeOf`: GRADES presets + adjustments + washes + fade) → overlay → guides. GRADES/LENS lists in PHP + JS.

## Story (/story) & Movies (/movies)
Story = pre-production per id: title, format, theme, grade, lang, voice, music (library/asset audio), logline, script, notes (for the AI), status draft|ready|built, scenes [{id,title,narration,visual,media,template,duration}] (duration empty → ~2.5 words/s + 1.2). UI: list + form, "Script → scenes" (one per paragraph), Build → `POST /api/story/build` → `Story::build` (template per scene, media full frame + dim rect, narration, music) → Store::save, story.composition + status built. MCP: orphic_list_stories / get / save / build (AI reads the user's script, shapes scenes, builds, refines). Movies = `GET /api/renders` (url + bytes) plain list, Open/Download/Delete (`DELETE /api/render?job=`, `Render::remove`).

## Assets page (/assets)
`Media::library()` lists dist/assets/media/* (uploads), remote/ and proxy/ with `folder` + `format`, `Media::upload(name, bytes)` (raw body `POST /api/assets?name=`, slug name, never overwrites), `Media::remove(src)` (`DELETE /api/assets?src=`). UI: plain list grouped Uploads / Remote / Proxy (nothing loaded or played), drag & drop / Upload, filter by kind, Add to scene (background full frame / center / left / right via `cell`) or Use as music, Copy path. Saves the composition at once.

## Performance
Preview draws at `engine.scale` (Studio "Full/Half/Quarter", default Half, Keep 'quality'): canvas = composition × scale, `renderTime` sets `setTransform(scale)`; post effects (lens/grade/overlay/guides/buffers) work in device pixels; filter blur + shadow lengths × scale. Export/snapshot go through `withoutGuides` → scale 1. Videos load as FFmpeg edit proxies: `api/media?src=&h=<composition height>` → `Media::proxy` (H.264, ≤h, -g 12, no audio, dist/assets/media/proxy/) — fast seeking; original kept for audio/FFmpeg. Measured: heavy noir+lens 1080p 70 ms/frame → half 16 ms.

## Formats
A composition is designed for ONE size from the start (canvas: % positions follow the frame, px sizes don't). `format` (`Composition::FORMATS` = JS `FORMATS`: landscape, landscape-4k, landscape-hd, ultrawide, portrait, instagram, square, pinterest) fills width/height. AI asks what the video is for first (MCP instructions, `orphic_storyboard` purpose/format, `describe().before_you_start`). No resize UI in the Studio (removed on purpose).

## Audio
Tracks `{src,start,volume,fadeIn,fadeOut,trim,loop,duck}` + narration tracks + sound tracks.
Timeline items (`voices`, `sounds` at the composition root): `start` seconds, optional `scene` anchor → `timeAt(item, sceneStarts(c))` (PHP `Composition::timeAt/sceneStarts`, JS same names — keep identical). `voices` = scene-free voice-over (same voiceOf/narrationHash/`narration()` src-drop as `scene.narration`, no `delay`; files in narration/<comp>/voices/<id>-<hash>; `Narration::generate($c, $only scene idx, $all, $progress, $voices ids)`, JS `Narrator.items/pending/generate({only, voices})`); `narrationTracks/Spans` include them (ducking). `sounds` = effects → `soundTracks` (`duration` → `end`, fadeOut ends at `end`); library `Music::KINDS` music|sound (`dist/assets/sounds`, Openverse `sound_effect`, API `?kind=sound`), `Music::sound()`. Studio timeline = `.tl-scenes` blocks + `.tl-lane` Voice/Sound; clips placed through block geometry (`timeline.xOf/timeOf`), drag → `timeline.move` (re-anchors to the scene it lands in). `duck` uses narration spans (`Composition::narrationSpans` / JS `narrationSpans`, needs `length`) → FFmpeg `volume='expr':eval=frame` (`Render::duckExpression`), JS `duckAt` (Player + browser export gain curve) — same curve. `loop` → `-stream_loop -1`. Browser WebM export mixes audio via Web Audio → MediaStreamDestination. Frames upload as raw PNG body (`/api/render/frame?job=&index=`), retried 4×, `.part` then rename; finish lists missing frames. Openverse licenses filtered to cc0,pdm,by (CC BY needs `credit`). Audio links: `Store::save` → `Music::importAll` turns `audio`/`sounds` src = direct URL or `openverse:<id>` into library files (music / sounds, meta `url`), notes in `Store::$notes` (API `notes`, MCP saved()). Copyright is the user's job, not Orphic's (README warning) — never add license gating.

## Settings (.echoes, no .env)
`core/Echoes.php` (plain PHP, no Rune — cast AND web read/write it): `.echoes/data.json` = settings (`server.hostname/port/tunnel/url/mode`, `tools.ffmpeg/python`, later `auth`), `.echoes/auth.json` = OAuth state. `Echoes::get/set/forget/all/read/write`, `Echoes::setting(path, ENV, default)` (ORPHIC_* env wins). `php cast echoes [--set=a.b=v --forget=a.b]`. Never use `Specter::soul` for data (a soul is not storage); `Echoes::migrate()` moved the old `orphic-start` soul once. `Orphic::url()` = ORPHIC_URL → server.url → local.

## Auth (OAuth 2.1 for MCP, Studio login)
`core/Auth.php`, called first by the front door (`src/index.php`: `Auth::route($path)` for `/.well-known/oauth-*` + `/oauth/*`, then `Auth::allowed()` else `deny()` = 401 + `WWW-Authenticate: Bearer resource_metadata=…` for /api, redirect to /oauth/login for pages). Off until `auth.owner` (password hash) exists: `php cast auth --password/--revoke/--off`, `setup` asks. Local = REMOTE_ADDR loopback AND no Cf-Connecting-IP / X-Forwarded-For (cloudflared connects from 127.0.0.1 but adds the header) → always allowed; CLI always local. DCR (`/oauth/register`, public clients, https or localhost redirects), authorize page = owner password → code (5 min, sha256-stored), token = PKCE S256 only, access 1 h, refresh 30 d rotated, session cookie 14 d. State in `.echoes/auth.json` via Echoes. Issuer = `Auth::base()` = server.url. `cast check` from outside checks 401 + discovery instead of /api/status.

## Key decisions / gotchas
- **Determinism**: engine draws frame N on canvas; export = Studio sends PNG frames → `/api/render/frame` → FFmpeg (`/api/render/finish`). Formats mp4/webm/mov/gif/png(zip). Audio + narration tracks mixed by FFmpeg (`Composition::narrationTracks`).
- **Windows**: never `escapeshellarg` a `%` (becomes space) — run tools with `Render::run([...args])` (proc_open array, no shell). In `cast`, `use Orphic\Orphic;` makes `Orphic\X` resolve wrong → import classes (`use Orphic\Render;`) or write `\Orphic\X`.
- Composition schema mirrored in PHP (`core/Composition.php`) and JS (`normalize`, `voiceOf`, `narrationHash` = sha256 of `engine|text|voice|lang|rate|pitch`, 16 hex — must stay identical). A narration `src` is dropped server-side when its hash no longer matches.
- Literal `\\n` in text content / narration (AI clients escape twice) → real newline in both normalizers (`Composition::newlines`, JS `newlines`).
- `Composition::validate` blocks saving; non-blocking issues go to `Composition::warnings` (e.g. voice longer than scene).
- **Narration engines**: `edge` (default) = Microsoft neural voices via **edge-tts in Python** on the server (direct browser/PHP WebSocket to Microsoft → HTTP 403, dead end); `browser` = speechSynthesis + `getDisplayMedia` tab-audio Record (OS/“Online (Natural)” voices are NOT captured; Google voices in Chrome are). Piper has no Indonesian.
- Crafter strips `<script>`, `</script>` from JS, `<style>` from HTML/CSS and `<?php`, `<?=`, `?>` from PHP shards — never put those strings in src. Pages are removed from the DOM when their route does not match, so duplicate ids across pages are fine.
- ExuraJS templates: no placeholders inside `<select>` or as bare attributes (parser mangles them) — render whole `<select>` via `{{{select}}}`, use `data-busy="{{busy}}"`. Don't name modules after window builtins (`status` broke → `health`). Re-render replaces innerHTML: keep textareas/sliders out of re-rendered templates or update labels only (`voice.live`).
- MCP: JSON-RPC 2.0, protocol 2025-06-18/2025-03-26/2024-11-05; stdio stdout must stay pure JSON (`cast mcp` exits before the Rune footer). HTTP `/api/mcp` answers JSON (no SSE). 17 tools incl. stories (list/get/save/build), `orphic_generate_narration`, `orphic_search_music`, `orphic_add_music`, `orphic_search_sounds`, `orphic_add_sound`. Auth: OAuth 2.1 once an owner password is set (see Auth section).
- Users fixed PHP SSL with `curl.cainfo`/`openssl.cafile` → existing `cacert.pem` in their PHP folder; Sentinel downloads need `-d memory_limit=-1` (big zips) — `orphic_liberate()` does it.

## Workflow
Code in `src/` / `core/`, `php cast build`, `php cast lint`, commit (dist/index.php + dist/api.php are git-ignored), push to `main`. Keep README (tutorial + cast reference) and `COMPOSITION.md` (root) in sync with features. Testing in this VM is optional (owner tests on Windows); outbound to Microsoft/HF/downloads is blocked here.

## Open ideas
subtitles from narration text · DOM/SVG elements in the engine · Windows SAPI fallback voice.
