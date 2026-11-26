# Journey · Orphic

Built with: Rune 1.21.142 (Chanter, Whisper, Weaver, Aether, Forger, Keeper, Specter, Cipher, Crafter · Liberation · Sentinel · Reliquary) · ExuraPHP 1.1.0 · ExuraJS 1.1.0 · ExuraCSS (vendored, then installed by the `exura` runite)
By: AnwarAchilles · with Claude (Claude Code), who wrote the code and this file
Started: 2026-11 (the project began as "Cineva", renamed Orphic on 2026-11-24) · Status: in progress

> Written by Claude for its operator. Entries before 2026-11-23 come from an earlier session that was compacted, so their exact days are lost; their errors and fixes are kept as exactly as the notes allow. The decisions recorded are the operator's.

## Start

A programmatic video framework: a video is a JSON composition (scenes → elements → animations), drawn frame by frame on a browser canvas and encoded by FFmpeg. On top: a Studio web UI, narration (voice-over), music, and an MCP server so Claude can write videos itself — reachable from claude.ai through the operator's own domain.

What we knew: PHP, the DEVNEET stack (Rune for the CLI, Exura for the web), FFmpeg, canvas. What we did not know yet: how far Rune Liberation could carry the tools a video app needs (FFmpeg, cloudflared, Python) on a Windows machine with a portable PHP.

## Road

### 2026-11 · The runite `cast` as the whole CLI
**Tried** — one runite (`cast`) with Chanter casts for everything: `serve`, `mcp`, `new`, `seed`, `list`, `validate`, `lint`, later `setup`, `start`, `check`, `tunnel`, `ffmpeg`, `voice`, `narrate`, `music`, `build`.
**Hard** — `use Cineva\Cineva;` at the top of the runite made every `Cineva\Render` resolve as `Cineva\Cineva\Render` (lint and voice casts crashed with "class not found"). Plain PHP, but the single-file runite style invites exactly this alias.
**Did** — import each class (`use Orphic\Render;`) or write `\Orphic\X`.
**Wish** — a line in the Rune README / grimoire: "in a runite, import classes, do not alias the namespace root".

### 2026-11 · Milestone: Studio + export pipeline
Studio (ExuraJS modules + ExuraCSS), deterministic canvas engine, PNG frames → `POST /api/render/frame` → FFmpeg. MP4 / WebM / MOV / GIF / PNG zip.

### 2026-11 · ExuraJS templates
**Hard** — three surprises: (1) `{{x}}` placeholders inside `<select>` or as bare attributes were mangled by the template parser; (2) a module named `status` collided with `window.status` (ExuraJS puts modules on `window`); (3) every `render()` replaces innerHTML, so a textarea or a slider inside a template loses focus / its drag.
**Did** — render the whole `<select>` as `{{{select}}}`; `data-busy="{{busy}}"` instead of bare attributes; module renamed `health`; inputs kept out of re-rendered templates (plain DOM, delegated listeners, label-only updates while dragging).
**Wish** — ExuraJS docs: "what can hold a placeholder", a warning when a module name shadows a `window` builtin, and an opt-in keyed/partial render that keeps focused inputs.

### 2026-11 · ExuraPHP development trace
**Hard** — in development mode every JSON answer carries the `"E X U R A - 1.1.0"` trace with the request echoed back; for frame uploads (megabytes of base64) that doubled the traffic.
**Did** — `Exura::configure(['mode' => 'production'])` inside the heavy routes.
**Wish** — a per-route "no trace" flag, or the trace never echoing large bodies.

### 2026-11 · MCP over stdio and the Rune footer
**Tried** — `php cast mcp` as a stdio JSON-RPC server for Claude Code.
**Hard** — the Rune footer (`◇ Version=1.21.x: ϟ Execute=… Ξ Memory=…`) is printed on stdout when the cast ends; on a stdio transport anything that is not JSON breaks the client.
**Did** — the `mcp` cast exits on its own before the footer.
**Wish** — a documented quiet mode for a cast (no header/footer, stdout untouched) — any runite that serves a protocol needs it.

### 2026-11 · Milestone: claude.ai connector over the operator's domain
`php cast tunnel` fetches cloudflared through Liberation; `php cast start` opens serve + tunnel in two Specter windows and remembers the hostname with `Specter::soul()`; `php cast check` diagnoses the machine and the public MCP endpoint. Generic: anyone can use their own domain.

### 2026-11 · Liberation / Sentinel on Windows (the hardest part)
**Tried** — `php cast sentinel --runtime-url=<url> --name=<tool>@latest` for FFmpeg (BtbN win64 zip), cloudflared and a portable Python.
**Hard** —
1. On PHP 8.1: `Undefined constant CURLOPT_XFERINFOFUNCTION` inside Sentinel. Nothing said "needs PHP ≥ 8.2" before it failed. (Claude first wrote a custom downloader; the operator rejected changing the Rune repo or working around it, upgraded to PHP 8.2, and asked to go back to pure Sentinel.)
2. `SSL certificate problem: unable to get local issuer certificate` — the portable PHP's `php.ini` pointed `curl.cainfo` at a folder that did not exist. Fixed by the operator pointing it at the `cacert.pem` already in the PHP folder.
3. `Allowed memory size … exhausted` while unpacking the FFmpeg zip — fixed with `php -d memory_limit=-1 cast sentinel …`.
4. Archives are unpacked only by URL suffix (`.zip`, `.tar.gz`, `.tar.bz2`, `.tar`); a download URL without the suffix is not unpacked.
**Did** — `cineva_liberate()` (now `orphic_liberate()`) wraps Sentinel with `-d memory_limit=-1`; the README's Troubleshooting explains `curl.cainfo`; the project requires PHP ≥ 8.2.
**Wish** — Sentinel checks the PHP version and the CA bundle first and says what to do; streams big archives instead of loading them into memory; reads the archive type from the response (or a `--type=` spell) instead of the URL suffix.

### 2026-11 · Windows and shell quoting
**Hard** — FFmpeg failed with `Error opening input file frame_ 06d.png`: on Windows `escapeshellarg()` turns `%` into a space, so `frame_%06d.png` broke.
**Did** — run every tool through `proc_open` with an argument array (no shell): `Render::run([...])`.
**Wish** — a Rune helper to run a program with arguments safely on every OS (Forger or Specter), so nobody meets this again.

### 2026-11 · Narration: finding a voice
**Tried** — Microsoft neural voices straight from the browser and from PHP (WebSocket to the Read Aloud service) → HTTP 403 both ways. Piper has no Indonesian voice. Browser speechSynthesis + tab-audio capture works only for some voices.
**Did** — a portable Python fetched by Liberation (Windows embeddable zip; `import site` uncommented in `python*._pth`, pip bootstrapped) + `pip install edge-tts`; `php cast voice --install` does all of it.
**Wish** — a Liberation recipe for "a portable Python with pip" — the embeddable zip needs those two manual steps.

### 2026-11-23 · Reliquary and the relic-web-exura way
**Tried** — the operator asked to carve `devneet-id/relic-web-exura/cast` into a scratch folder as the reference for a `src/ → dist/index.php` build.
**Hard** — `php cast` (awakening) with no TTY took the empty answer as "begin from the void"; `php cast reliquary --relic-runite=…` stopped at `Continue? [y/n]` → "Nothing changed".
**Did** — `echo y | php cast reliquary --relic-runite=devneet-id/relic-web-exura/cast` worked at once (18 shards).
**Wish** — `--yes` (or `--relic=` on the awakening) for non-interactive runs: agents and CI cannot answer prompts.

### 2026-11-23 · Milestone: Crafter builds the web
`php cast build`: Crafter bundles `src/vessel/{exura.css, exura.js, orphic.js}` + `src/index.{head.html, html, css, js, php}` into one `dist/index.php`, and `src/vessel/exura.php` + `src/api.php` into `dist/api.php`. Pages are ExuraJS class modules that route themselves (`static name`, `this.router(path)`), as in the operator's personal website. The `exura` runite installs Exura into `src/vessel/`.
**Hard** — Crafter's cleaning removes `<script>`, `</script>`, `<style>`, `<?php`, `<?=`, `?>` with `str_ireplace` **anywhere** in a shard, not only the wrapping tags — a JS string `"</script>"` or a PHP `?>` in a string would be silently cut.
**Did** — checked the sources hold none of those strings, and wrote it down as a project rule.
**Wish** — clean only the outer wrapper (first/last tag), or warn when a marker appears inside the content.

### 2026-11-23 · PHP's built-in server
**Hard** — `php -S` is single-threaded and does not answer byte ranges for static files, so videos could not seek frame by frame; `PHP_CLI_SERVER_WORKERS` does not exist on Windows.
**Did** — `GET /api/media` streams files with ranges (206) and caches remote media; FFmpeg makes light edit proxies (H.264, keyframe every 12 frames) so seeking is cheap.
**Wish** — `Specter::devserver` with workers and range support on every OS.

### 2026-11-24 · Git and built files
**Hard** — `dist/index.php` kept showing in `git status` after it was added to `.gitignore` (an ignore rule does not apply to a file already tracked).
**Did** — `git rm --cached dist/index.php`.
**Wish** — the relic-web templates commit `dist/index.php`; a note on "commit the bundle or ignore it, not both" would save the confusion.

### 2026-11-24 · Milestone: Orphic
Story (pre-production) → Studio → Narrator → Music → Assets → Movies; themes, motion presets, templates, layout grid, color grading, lens effects; 15 MCP tools. Renamed Cineva → Orphic in one pass.

### 2026-11-26 · One shell for six pages (agent)
**Hard** — every page carried its own copy of the header, API helper, "API offline" message and composition picker logic; nothing showed that a request was running, and `cast build` listed vessel files by hand, so `exura.theme.css` never reached `dist/`.
**Did** — one shared header (a page's `.bar-tools` moves into its slot when it boots, ExuraJS keeps the element reference), a `UI` object (api, strip, wanted, options, press, online/offline), a load bar from a thin `fetch` wrapper for `api/` URLs, skeletons in the static HTML; added `exura.theme.css` to the build list. No API change.
**Wish** — Crafter picking up every file in `src/vessel/` by itself.

## Notes that made it easier (for the next builder)

- One runite, many casts: keep every command in `cast`; use `Specter::cast()` to open long-running pieces (server, tunnel) in their own windows and `Specter::soul()` to remember settings.
- Wrap Sentinel: `php -d memory_limit=-1 cast sentinel …`, and check `curl.cainfo` before the first download on Windows.
- Never shell-quote on Windows; pass argument arrays to `proc_open`.
- Stdio servers: exit before the Rune footer.
- ExuraJS: whole `<select>` as `{{{raw}}}`, no bare-attribute placeholders, no module names that shadow `window`, inputs outside re-rendered templates.
- ExuraPHP: production mode on routes that receive or send big bodies.
- Crafter: keep `<script>` / `?>` strings out of shards; `.head.html` goes into `<head>`.
- Reliquary from scripts: `echo y | php cast reliquary --relic-runite=…`.

## End

Not finished — the project keeps growing. The three things DEVNEET should fix first:

1. **Sentinel on Windows**: a PHP-version and CA-bundle check with a clear message, streamed unpacking (no memory limit needed), archive type from the response instead of the URL suffix.
2. **Clean stdout for casts**: a quiet mode without the Rune header/footer, for MCP/stdio and any cast whose output is data.
3. **Crafter cleaning**: strip only the wrapping tags of a shard; and non-interactive `--yes` for awakening/reliquary.
