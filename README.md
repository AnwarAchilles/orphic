<p align="center">
  <a href="https://github.com/AnwarAchilles/orphic/blob/main/LICENSE"><img alt="license" src="https://img.shields.io/badge/license-MIT-3fb950"></a>
  <img alt="php" src="https://img.shields.io/badge/php-8.2%2B-777bb4">
  <img alt="mcp" src="https://img.shields.io/badge/MCP-server-5DA6E0">
  <img alt="export" src="https://img.shields.io/badge/export-MP4%20%C2%B7%20WebM%20%C2%B7%20MOV%20%C2%B7%20GIF-555">
</p>

<p align="center">
  <img src="dist/assets/brand/orphic-512.png" alt="Orphic" width="160">
</p>

<h1 align="center">Orphic</h1>

<p align="center"><b>An Agentic System for Video Creation.</b><br>Write a video as JSON, preview it in the browser, export it with FFmpeg — or let Claude write it through MCP.</p>

---
<p align="center">
  <a href="https://youtu.be/8bs4P534Ya8">
    <img src="https://img.youtube.com/vi/8bs4P534Ya8/maxresdefault.jpg" alt="Orphic v1.0.0 Launch Video" width="800">
  </a>
</p>

Write a video as JSON (scenes, elements, animations), preview it live in the browser, and export it to **MP4, WebM, MOV, GIF or PNG frames**. Orphic is also an **MCP server**, so an AI such as Claude can write videos for you — from your own machine, on your own domain — and you export them in the Studio.

Built on the DEVNEET ecosystem: **Rune** (the `cast` CLI), **ExuraCSS** + **ExuraJS** (the Studio), **ExuraPHP** (the HTTP API), with native HTML, CSS and JavaScript underneath.

```text
JSON composition ──► Studio preview ──► Render video ──► FFmpeg ──► video file
        ▲
        └── written by you, or by Claude (MCP)
```

> [!WARNING]
> **Copyright is your responsibility — not Orphic's.**
> Orphic is only a tool for making videos. It downloads and mixes whatever you (or your AI) point it at: music, sound effects, images, videos and fonts from Openverse, NCS, YouTube, Pinterest, any link, or your own uploads. Orphic does **not** check, track or guarantee licenses, Creative Commons terms (CC BY credits, NC, ND, SA), trademarks or any other rights of the media you use or the videos you render.
> **You** — the person who makes and publishes the video — must make sure you have the right to use every file in it, and credit the authors where a license asks for it. The license labels Orphic shows (for example from Openverse) are copied from the source as a convenience and may be wrong or incomplete. The authors of Orphic accept no liability for how it is used.

---

## Contents

1. [Requirements](#requirements)
2. [Quick Start](#quick-start)
3. [Guide](#guide) — install · setup · run · Studio · first video · narration · export · connect an AI · check
4. [Cast Reference](#cast-reference) — every `php cast` command
5. [Composition Format](#composition-format)
6. [MCP Reference](#mcp-reference)
7. [HTTP API](#http-api)
8. [Configuration](#configuration)
9. [Security](#security)
10. [Troubleshooting](#troubleshooting)
11. [How It Works](#how-it-works)
12. [About Orphic](#about-orphic) — vision, architecture, roadmap

---

## Requirements

| Requirement | For | Notes |
|---|---|---|
| **PHP 8.2 or newer** (8.2+ is required) with `curl`, `openssl`, `mbstring`, `zip`, `fileinfo` | Everything | Step-by-step below — no installer needed on Windows |
| **Composer** | Installing Rune (once) | Can run as a single file, `composer.phar` — no install needed |
| Git | Optional | Or just **Download ZIP** from GitHub |
| A domain on Cloudflare (free plan) | Optional — Claude.ai on your own address | Without one: `php cast start --quick` gives a temporary `https://….trycloudflare.com` |

Everything else is fetched by **Rune Liberation** when needed: **FFmpeg** (video export), **cloudflared** (the tunnel) and a portable **Python** + edge-tts (`php cast voice --install`, neural voices).

---

## Quick Start

Already have PHP 8.2+ and Composer:

```bash
git clone https://github.com/AnwarAchilles/orphic
cd orphic
composer install
php cast setup
php cast start
```

Open <http://127.0.0.1:8000>, choose **Orphic Intro**, press **Render video**. The file appears in the Export panel and in `storage/renders/`.

Starting from zero (no Git, Composer or PHP)? Follow [1. Install](#1-install) below.

---

## Guide

### 1. Install

**a. Get Orphic.** With Git: `git clone https://github.com/AnwarAchilles/orphic`. Without Git: on the GitHub page press **Code → Download ZIP** and extract it (e.g. to `C:\orphic`).

**b. Get PHP 8.2 or newer.** Older PHP (8.1, 7.x) does not work.

<details open>
<summary><b>Windows</b> (portable, no installer)</summary>

1. Open <https://windows.php.net/download>, download the **PHP 8.2 (or newer) VS16 x64 Non Thread Safe** zip.
2. Extract it, e.g. to `C:\php`.
3. In that folder copy `php.ini-development` to `php.ini`, open `php.ini` and remove the `;` in front of these lines:
   ```ini
   extension_dir = "ext"
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=zip
   ```
4. HTTPS certificates: download [cacert.pem](https://curl.se/ca/cacert.pem) into `C:\php` and set in `php.ini`:
   ```ini
   curl.cainfo = "C:\php\cacert.pem"
   openssl.cafile = "C:\php\cacert.pem"
   ```
5. Add `C:\php` to your **PATH** (Start → "Edit the system environment variables" → Environment Variables → Path → New), then open a new terminal.
   No PATH? Use the full path instead of `php`, e.g. `C:\php\php.exe cast start`.

</details>

<details>
<summary><b>macOS</b></summary>

```bash
brew install php
```

</details>

<details>
<summary><b>Linux</b> (Debian / Ubuntu)</summary>

```bash
sudo apt install php-cli php-curl php-mbstring php-zip php-xml unzip
```

Your distribution must ship PHP 8.2+ (Ubuntu 24.04, Debian 12 do); older ones: the `ondrej/php` PPA.

</details>

Check it — the first line must say **PHP 8.2** or higher:

```bash
php -v
```

**c. Install Rune with Composer.** Open a terminal **inside the orphic folder**. Composer installed already? Run `composer install`. Not installed — run Composer as one file, nothing to install:

```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
```

```bash
php composer-setup.php
```

```bash
php composer.phar install
```

When it ends, the folder has a `vendor/` directory. Run `php cast` at any time to see every command with a short note.

### 2. Setup

```bash
php cast setup
```

The setup walks you through everything once:

1. checks PHP,
2. finds FFmpeg — or offers to fetch it (Windows) / tells you the install command (macOS, Linux),
3. loads the example compositions,
4. asks for a **hostname** for Claude.ai, e.g. `orphic.example.com` — leave it empty to stay local,
5. if you gave one: fetches `cloudflared`, opens the browser to authorize your Cloudflare account, and remembers the hostname.

The tunnel and its DNS record are created on the first `php cast start`. Run `php cast setup` again whenever you want to change the hostname.

### 3. Run

```bash
php cast start
```

Opens two windows — **Orphic - Serve** (Studio + API + MCP) and **Orphic - Tunnel** (your public address, **MCP only**: `/mcp` + its OAuth login; the Studio stays on this computer) — and prints the URLs. Close both windows to stop.

| You want | Command |
|---|---|
| Studio on this computer only | `php cast start --local` |
| A quick public address, no domain | `php cast start --quick` → random `https://….trycloudflare.com` |
| Your own domain (remembered after the first time) | `php cast start --hostname=orphic.example.com` |

### 4. The Studio

Open <http://127.0.0.1:8000> on this computer (the public address serves MCP only) — the landing page; the Studio is at `/studio`.

| Area | What it does |
|---|---|
| **Landing page** (`/`) | Orphic in one screen: what it is, **Go to Studio**, and your rendered movies as an auto-playing carousel (click a movie for sound) |
| **Top bar** | Pick a composition · **New** · ↻ reload · tabs **Story / Studio / Voice / Sound / Music / Assets / Movies** · status dots for API and FFmpeg |
| **Composition** (left) | The JSON of the video. **Apply** `Ctrl+Enter` previews · **Save** `Ctrl+S` stores · **{ }** formats |
| **Stage** (center) | Live preview. `Space` play/pause · `←` `→` one frame · `Shift+←/→` one second · `Home` / `End` · **Full / Half / Quarter** preview quality (export is always full size) · **▭** safe area guides · **⛶** / `F` / double-click = full screen |
| **Timeline** (bottom) | One block per scene — click to jump · **▶** play from it · **−/+** duration (click the number to type) · **⧉** duplicate · **✕** delete · **＋ Scene** adds one. Under it two lanes: **Voice** (scene narrations, dashed, and timeline voices) and **Sound** (sound effects) — click a clip to jump to it, drag a voice or a sound to move it, double-click it to open its page, double-click an empty spot of the Voice lane to add a voice there. Changes go into the JSON; **Save** keeps them |
| **Settings** (right) | Title, grade, Google Fonts, safe area, theme and frame rate — change them here, the JSON follows · format, duration, frames, scenes, audio, voices, sounds |
| **Voice & Sound** (right) | How many voices still need a file, how many sounds · **Voice →** · **Sound →** |
| **Export** (right) | Format · **Render video** · **Record WebM** · **Snapshot** · links to finished files |

### 4b. Start from a story

The **Story** tab (`/story`) is where a video begins — as a **script**, not a composition. The header holds the title, the format it is for, the voice (male / female — the AI picks the actual voice), the script (one paragraph per scene works best), notes for the AI and assets for the whole video (music, logo, footage; local or URL, as many as you like). Each scene has a title, a duration, a **hook** (an attention line), the narration (what is said), the visual (what is seen) and its own assets. **Script → scenes** splits the script into scenes.

Nothing is built from a story automatically. Ask your AI — *“make my story into a video”*: it reads the story through MCP as the brief, picks a recipe, writes the composition itself (using your assets where you put them) and links it back to the story — **Studio →** then opens it. Render it there, and find every result on the **Movies** tab (`/movies`: open, download, delete).

### 5. Your first video

Press **New**, type an id (`my-first-video`), choose what the video is for (the format — the size is picked once, at the start), replace the JSON with this, and press **Apply**:

```json
{
  "id": "my-first-video",
  "format": "landscape", "fps": 30,
  "theme": "midnight",
  "background": "$bg",
  "overlay": { "grain": 0.05, "vignette": 0.45 },
  "scenes": [
    {
      "duration": 3.5,
      "background": { "base": "$bg", "blobs": ["$primary/60", "$accent/50"] },
      "camera": { "zoom": [1, 1.06] },
      "elements": [
        { "type": "particles", "mode": "bokeh", "colors": ["$primary", "$accent"] },
        { "type": "text", "content": "Hello, Orphic!", "x": "50%", "y": "50%", "fontSize": 150, "fontWeight": 800,
          "in": { "preset": "mask-up", "split": "word" }, "out": "fade" }
      ]
    },
    {
      "duration": 3,
      "transition": { "type": "circle", "duration": 0.7 },
      "background": { "radial": ["#16224a", "$bg"], "dots": { "size": 48 } },
      "elements": [
        { "type": "text", "x": "50%", "y": "50%", "fontSize": 160, "fontWeight": 800,
          "counter": { "from": 0, "to": 100, "suffix": "%" }, "in": "zoom-in" },
        { "type": "star", "x": "70%", "y": "30%", "radius": 30, "points": 4, "innerRadius": 7, "fill": "$accent", "glow": 30,
          "in": { "preset": "pop", "delay": 0.8 }, "loop": "spin" }
      ]
    }
  ]
}
```

Press **Save** — it is stored as `storage/compositions/my-first-video.json`. Images, fonts and audio go under `dist/assets/` and are referenced relative to it (`"src": "assets/media/logo.png"`). The full format is in [COMPOSITION.md](COMPOSITION.md).

### 6. Narration (voice-over)

**Once:** set up the neural voices (a portable Python with [edge-tts](https://github.com/rany2/edge-tts), fetched through Rune Liberation on Windows):

```bash
php cast voice --install
php cast voice --test
```

Then open the **Voice** tab (top bar), or <http://127.0.0.1:8000/voice> (the old `/narrator` address still works):

1. **Choose the voice** (left):
   - **Neural voice (edge-tts)** — natural Microsoft voices such as *Gadis* and *Ardi* (Indonesian), also Javanese, Sundanese, Malay and English. The Orphic server makes the MP3 (needs internet).
   - **Browser voice (record)** — a voice of your browser, recorded from the tab: when asked what to share, choose **this tab** and tick **Share tab audio**. In Chrome use a *Google* voice; voices that play through the operating system are not captured.
   - Speed, pitch, volume, and how long after its scene a per-scene line begins. **Test voice** plays a sample.
2. **Write the voice-over on the timeline** (right). The strip on top shows the scenes and every voice where it is heard — click a clip to jump to its box.
   - **Timeline voices** (the main way) — **＋ Voice** adds a line right after the last one. Each line sits *at* a time, counted from the start of the video or *from* a scene (then it moves with that scene), and may run over scene changes. Also on the Studio timeline: double-click the Voice lane, drag a voice to move it.
   - **Per scene** (optional, folded) — a line locked to its scene, starting a moment after the scene begins; the bar shows whether it fits (about 2.5 words per second). **→ Timeline** moves it to the timeline at the same time, free to move from then on.
3. **Generate missing** (neural) / **● Record missing** (browser) — makes every voice that needs one, saves it to `dist/assets/narration/` and saves the composition. The button on a card does one voice; **▶ Play** listens to it.
4. Back in the **Studio**, **Render video** mixes the voices in. Changing a text or the voice marks it as *needs voice* again; until then the preview speaks it live.

From the terminal or from Claude: `php cast narrate --id=<id>` or the MCP tool `orphic_generate_narration` (scene narrations and timeline voices).

In the JSON it looks like this (the Voice page writes it for you):

```json
"narrator": { "engine": "edge", "lang": "id-ID", "voice": "id-ID-GadisNeural", "delay": 0.4 },
"scenes": [{ "id": "intro", "duration": 4, "narration": { "text": "Kopi terbaik dari dataran tinggi Gayo." }, "elements": [] }],
"voices": [{ "id": "voice-1", "text": "Dipetik tangan, dijemur matahari.", "scene": "intro", "start": 3.2 }]
```

### Sound effects

Open the **Sound** tab (`/sound`): search free sound effects on Openverse (whoosh, click, pop, ding, impact…) — or **Add link** (a direct audio URL or `openverse:<id>`) / **Upload** your own file into `dist/assets/sounds/` — preview with ▶ or ⤢ (a window with a link to open it in a new tab), choose where new sounds go (**At** seconds, **From** the start of the video or a scene) and press **Add**. Effects are downloaded into `dist/assets/sounds/`; each placed sound has its time, volume and cut. **Save** keeps them. In the Studio they sit on the **Sound** lane of the timeline — drag to move.

```json
"sounds": [{ "id": "sound-1", "src": "assets/sounds/whoosh-1a2b3c4d.mp3", "scene": "intro", "start": 0.2, "volume": 0.8 }]
```

From an AI: `orphic_search_sounds`, `orphic_add_sound`. The full keys are in [COMPOSITION.md](COMPOSITION.md#sounds).

### Audio from a link

Music and sounds do not have to be picked on a page first: a `src` in `audio` or `sounds` can simply be a **direct link** to an audio file (any site — NCS, a CDN, your own server) or **`"openverse:<id>"`**. When the composition is saved (Studio, API or MCP), Orphic downloads it once into the Music library (`audio`) or the Sound library (`sounds`), replaces the `src` with the local path and lists it on the **Music** / **Sound** tabs (the download is also in **Assets → Remote**). A link that is a web page rather than a file (a YouTube or Pinterest page) cannot be downloaded this way — the save keeps the `src` as written and says so. Images and videos take links too (cached on first use). Rights: see the warning at the top.

```json
"audio":  [{ "src": "https://example.com/music/track.mp3", "loop": true, "volume": 0.35, "duck": 0.35 }],
"sounds": [{ "src": "openverse:2b6c8a1e-…", "scene": "intro", "start": 0.2 }]
```

> edge-tts uses the online service behind Microsoft Edge's *Read Aloud*. It is not an official API and may change; `php cast voice --install` also upgrades edge-tts.

### 7. Export

| Button | Result | Needs |
|---|---|---|
| **Render video** | Exact frames encoded by FFmpeg, audio mixed in: MP4 · WebM · MOV (ProRes) · GIF · PNG sequence (zip) | FFmpeg |
| **Record WebM** | Records the canvas in real time in the browser, music + narration mixed in | nothing |
| **Snapshot** | The current frame as PNG | nothing |

Files are saved in `storage/renders/<job>/`. Frames are uploaded as raw PNG and retried; if one is still lost, the error names the missing frames.

### Background music

Open the **Music** tab (`/music`): search free music on [Openverse](https://openverse.org) — only **CC0**, **Public Domain** and **CC BY** licenses, all usable in videos — preview it with ▶, press **Use**. The track is downloaded into `dist/assets/music/` (your library, reused offline) and set as the composition's music:

```json
"audio": [{ "src": "assets/music/artist-title-1a2b3c4d.mp3", "music": true, "volume": 0.35, "loop": true,
            "fadeIn": 1.5, "fadeOut": 2.5, "duck": 0.35, "title": "…", "creator": "…", "license": "CC BY 4.0", "credit": "…" }]
```

- `loop` repeats it until the video ends, `duck` lowers it while a narration voice speaks (0.35 = 35 %), with smooth 0.3 s ramps — the same in the preview, the browser recording and the FFmpeg render.
- **CC BY** tracks need the artist credited: the Music page shows the credit line with a **Copy** button — put it in the video description or an end card.
- Your own files: **Upload** on the Music page (or drop MP3/OGG/WAV files into `dist/assets/music/`); a link: paste it into **Add link** (a direct audio URL or `openverse:<id>`). ⤢ previews a track in a window, with a link to open it in a new tab.
- From the terminal: `php cast music --search="calm piano"`, `php cast music --use=<id> --id=<composition>`; from an AI: `orphic_search_music`, `orphic_add_music`.

### Your media (Assets)

Open the **Assets** tab (`/assets`): drop images, videos or audio on the page (or press **Upload**) — they are kept in `dist/assets/media/` — or paste a direct file link into **Add link** (downloaded once into `dist/assets/media/remote/`). ⤢ previews any file in a window (or a new tab). Each file can be **added to a scene** (behind everything as a full-frame background, in the middle, or on the left / right half) or, for audio, **used as the music**; **Copy** gives the path to write in the JSON (`"src": "assets/media/photo.jpg"`). The list is grouped into **Uploads**, **Remote** (copies cached from URLs) and **Proxy** (light video copies for the preview), with name, format and size.

### 8. Connect an AI (MCP)

**Claude.ai (web, mobile)** — needs a public address (step 2 with a hostname, or `--quick`):

1. `php cast start`
2. `php cast check` — must end with **Ready** and print the connector URL
3. Claude.ai → **Settings → Connectors → Add custom connector** → paste `https://<your-hostname>/mcp` → **Add**
4. In a chat, enable **Orphic** in the tools menu and ask: *"Make a 10-second video about our coffee launch with 3 scenes, then give me the preview link."*
5. Open the link and press **Render video** to export it.

The connector is private to your Claude account. You can stop Orphic any time; the connector stays registered and works again after the next `php cast start` (same hostname).

**Claude Code**

```bash
claude mcp add orphic -- php /full/path/to/orphic/cast mcp
```

**Claude Desktop, Cursor and other clients** — print the exact configuration for your machine:

```bash
php cast mcp-config
```

### 9. Check

```bash
php cast check
```

Checks this machine (PHP, FFmpeg, cloudflared, Cloudflare login, local server) and the MCP endpoint (API, `initialize`, `tools/list`, a real `tools/call`, resources, prompts), and tells you how to fix anything that fails. It checks your remembered hostname, or the local server; check any address with `--url`:

```text
 ORPHIC :: CHECK https://orphic.example.com

 This machine
 ✓ PHP          8.2.36
 ✓ FFmpeg       …\@liberation\ffmpeg@latest\bin\ffmpeg.exe
 ✓ cloudflared  cloudflared@latest
 ✓ Cloudflare   authorized
 ✓ Local server http://127.0.0.1:8000

 MCP endpoint
 ✓ API          Orphic 1.0.0 · 84 ms · FFmpeg on
 ✓ initialize   protocol 2025-06-18 · orphic 1.0.0
 ✓ tools/list   8 tools — schema, list_compositions, …
 ✓ tools/call   orphic_list_compositions → 3 composition(s)
 ✓ resources    4 resource(s)
 ✓ prompts      1 prompt(s)

 [√] Ready. Connector URL: https://orphic.example.com/mcp
```

---

## Cast Reference

Every command is a cast of the Rune runite `cast`. Options are written `--name=value`; a bare `--name` means "on".

### Getting started

#### `php cast setup`
Guided first-time setup: PHP, FFmpeg, example compositions, hostname + Cloudflare login.

| Option | Meaning |
|---|---|
| `--hostname=orphic.example.com` | Skip the question and use this hostname |
| `--name=orphic` | Tunnel name in your Cloudflare account (default: first part of the hostname) |
| `--port=8000` | Local port |
| `--yes` | Accept the defaults, ask nothing |

#### `php cast start`
Starts the server and the tunnel, each in its own window (Rune Specter). Waits until the server answers before opening the tunnel. Remembers hostname, tunnel name and port.

| Option | Meaning |
|---|---|
| `--hostname=orphic.example.com` | Use (and remember) this hostname |
| `--quick` | Random `trycloudflare.com` address, no account needed |
| `--local` | Server only, no tunnel |
| `--port=8000` | Local port |
| `--name=orphic` | Tunnel name |
| `--forget` | Forget the remembered settings |

Without a desktop (a Linux server), the two processes run in the background instead of windows.

#### `php cast check`
Diagnoses this machine and the MCP endpoint (see [Guide § 9](#9-check)).

| Option | Meaning |
|---|---|
| `--url=https://orphic.example.com` | Address to check (default: remembered hostname, else `http://127.0.0.1:<port>`) |
| `--port=8000` | Local port |

### Running pieces by hand

#### `php cast serve`
Runs the Studio, HTTP API and MCP endpoint in the current window.

| Option | Meaning |
|---|---|
| `--port=8000` | Port |
| `--host=127.0.0.1` | Interface to listen on |
| `--public` | Listen on all interfaces (other devices on your network) |
| `--url=https://orphic.example.com` | Public address used in links given to AI clients |

#### `php cast tunnel`
Cloudflare Tunnel with `cloudflared` (fetched through Rune Liberation on first use). Start `serve` first.

| Usage | Meaning |
|---|---|
| `php cast tunnel` | Quick tunnel, random `trycloudflare.com` address |
| `php cast tunnel --login` | Authorize your Cloudflare account (once) |
| `php cast tunnel --name=orphic --hostname=orphic.example.com` | Named tunnel on your domain (creates the tunnel and its DNS record) |
| `php cast tunnel --token=<token>` | Run a tunnel made in the Cloudflare dashboard |
| `php cast tunnel --install` | Fetch / refresh `cloudflared` |
| `--port=8000` | Local port to expose |

### Video

#### `php cast new --id=my-video`
Creates a composition from the starter example. Options: `--title=`, `--format=` (`landscape`, `portrait`, `instagram`, `square`, …), `--width=`, `--height=`, `--fps=`.

#### `php cast list`
Lists saved compositions with size, fps, duration and scene count.

#### `php cast validate --file=path/to/video.json`
Checks a composition file and prints every problem, or its duration and frame count.

#### `php cast seed`
Copies `storage/examples/*.json` into `storage/compositions/`: `hello-orphic`, `orphic-intro` (motion + narration), `travel-reel` (portrait, photos + video, teal-orange grade) `cinematic-trailer` (video, cinema grade, lens flare, letterbox) and `templates-showcase` (every scene template). `--force` overwrites existing ones.

#### `php cast music`
Free background music. No option: lists the library (`dist/assets/music`). `--search="calm piano"` searches Openverse (CC0 / Public Domain / CC BY; `--page=`, `--length=short|medium|long`). `--get=<id>` downloads a track into the library. `--use=<file|id> --id=<composition>` sets it as the composition's music (`--volume=`, `--duck=`).

### Building the web

#### `php cast build`
Bundles `src/` into two files with Rune Crafter: `dist/index.php` (the UI: `src/vessel/` exura.css, exura.js, orphic.js + `src/index.*`) and `dist/api.php` (the API: `src/vessel/exura.php` + `src/api.php`, answering every `/api/*`). Edit only `src/`, then run it again — `dist/` is the web root that `php cast serve` serves.

#### `php exura setup`
The second runite: installs or updates the Exura series (CSS, JS, PHP) from the CDN into `src/vessel/` (`php exura css|js|php --install --tags=1.1.0`). Run `php cast build` afterwards.

### Tools

#### `php cast ffmpeg`
Shows which FFmpeg Orphic uses. `--install` fetches a static build through Rune Liberation (Windows); on macOS / Linux it prints the package-manager command.

#### `php cast mcp`
The MCP server over stdio — what Claude Code / Claude Desktop launch. You do not run it by hand.

#### `php cast mcp-config`
Prints the MCP client configuration (stdio and HTTP) for this machine.

#### `php cast voice`
Neural narration voices. `--install` fetches a portable Python through Rune Liberation into `@liberation/python@latest/` (Windows — always, even when another Python is on PATH, so edge-tts never lands in the system Python; macOS / Linux use the system `python3`) and runs `pip install --upgrade edge-tts`; `--test` says a sample into `storage/voice-test.mp3`. Without options it shows the Python and edge-tts in use. `ORPHIC_PYTHON` points to another Python.

#### `php cast narrate --id=my-video`
Makes the neural voices of a composition (scene narrations and timeline voices that need one; `--all` for every one) and saves them — same as **Generate missing** on the Voice page.

#### `php cast lint`
Syntax check of every PHP and JS file of the project (`php -l`, `node --check` when Node.js is installed). Handy after editing the code.

### Rune built-ins

| Command | Meaning |
|---|---|
| `php cast` | Main screen: every cast with its note |
| `php cast grimoire` | Inspect the runes behind the runite |
| `php cast sentinel --runtime-list` | Tools kept in `@liberation/` |
| `php cast sentinel --runtime-remove=ffmpeg@latest` | Remove a kept tool (then `--install` again to refresh) |

---

## Composition Format

A video is a list of **scenes** played one after another; each scene draws **elements**. Style comes from four layers: pick a **theme**, give elements **motion presets**, dress the scene (**background**, **camera**, **particles**, **overlay**), and use raw **keyframe animation** for anything else.

### Recipes — learn it step by step

`storage/examples/recipe-*.json` is a cookbook: working videos that each teach one technique, with a `"recipe"` block of numbered steps (the engine ignores it). `php cast seed` puts them in the Studio; an AI reads them with `orphic_recipes`.

| Recipe | Teaches |
|---|---|
| 01 · Basics | format, theme tokens, scenes, x / y, entrances, styles |
| 02 · Text motion | split letter / word / line, stagger, typewriter, counters, pills, gradient text, loops, transitions |
| 03 · Layout & templates | the nine templates, the 12 × 12 grid (`cell`), `place`, the safe area |
| 04 · Voice & sound | narration, timeline voices, music from a link with ducking, timed sound effects |
| 05 · GSAP choreography | multi-step moves on one element, a scene script with targets, labels, staggers |
| 06 · Media, clip & finish | photo + camera, video trim / speed, `clip` shapes, video inside letters, `clipSize` iris, grade / lens / overlay |
| 07 · Custom HTML | the `html` element: a UI card with a counting number, a growing bar chart |
| 08 · SVG art | inline icons in theme colors, recolored illustrations, silhouettes, clipped art |
| 09 · 3D | the `three` element: a lit object, a ring with an orbiting camera |
| 10 · A full video | all of it in one portrait reel |

| Level | Keys |
|---|---|
| Composition | `id`, `title`, `format` (`landscape` `portrait` `instagram` `square` `pinterest` `ultrawide` `landscape-4k` `landscape-hd`), `width`, `height`, `fps`, `theme` (`midnight` `sunset` `neon` `paper` `ocean` `mono`), `background`, `styles` (named looks), `overlay` (`grain`, `vignette`, `scanlines`, `letterbox`, `tint`), `fonts`, `scenes`, `audio`, `narrator`, `voices`, `sounds` |
| Layout | scene `template` (`title` `lower-third` `quote` `list` `stat` `split` `cta` `credits` `caption`) · element `cell: [col, col, row, row]` on a 12×12 grid or `place: "bottom-right"` |
| Look | `fonts` (any Google Fonts by name) · `safe` area margins (text wraps and stays inside) · `grade` (`cinema` `teal-orange` `warm` `cool` `noir` `vintage` `bleach` `dream` `matrix`) · `lens` (`bloom` `leak` `flare` `aberration`) |
| Theme tokens | `"$primary"`, `"$accent"`, `"$text"`, `"$muted"`, `"$surface"`, `"$bg"`, `"$display"`, `"$body"` — `"$primary/30"` = 30 % alpha |
| Scene | `duration`, `background` (color / `gradient` + `spin` / `radial` / `blobs` mesh / `image` + `grid` / `dots`), `camera` (`zoom`, `x`, `y`, `rotation`, `shake`), `transition` (`fade` `slide-*` `zoom` `zoom-out` `wipe-*` `circle` `blur` `flash` `dip`), `overlay`, `elements`, `narration` |
| Element | `text` `rect` `circle` `polygon` `star` `line` `path` (SVG) `image` `video` (URL or file, trim, speed, loop, volume) `particles` — `x`, `y`, `start`, `duration`, `opacity`, `rotation`, `scale`, `blur`, `shadow`, `glow`, gradient `fill`/`color`/`stroke` |
| Text extras | `split` letters / words / lines with a stagger, `typewriter`, `counter` (count-up), `box` (pill label), `stroke` outline, `transform` |
| Motion | `in` / `out`: `fade` `fade-up/down/left/right` `pop` `zoom-in/out` `blur-in` `rise` `drop` `spin-in` `flip-x/y` `stretch` `elastic` `mask-up/down/left/right` `wipe*` `typewriter` `glitch` · `loop`: `float` `bounce` `pulse` `breathe` `spin` `wobble` `sway` `wave` `shake` `flicker` |
| Animation | `{ "<property>": [from, …, to], "duration", "delay", "easing", "loop", "yoyo" }` — 30+ easings, `spring`, `cubic-bezier(…)`, `steps(n)` |
| Audio | `{ "src", "start", "volume", "fadeIn", "fadeOut", "trim" }` — mixed by FFmpeg on export |
| Narration | scene `"narration": "text"` or `{ text, voice, lang, rate, pitch, volume, delay }`; defaults in composition `narrator` — written and recorded on the **Voice** page; timeline voices: composition `"voices": [{ text, start, scene }]` |
| Sounds | composition `"sounds": [{ src, start, scene, volume, trim, duration, fadeIn, fadeOut }]` — the **Sound** page |
| GSAP | element or scene `"gsap": [{ to / from / fromTo / set, duration, ease: "back.out(1.7)", at: "+=0.3", target }]` — multi-step motion with GSAP timelines, frame-exact (see [COMPOSITION.md](COMPOSITION.md#gsap), example `storage/examples/gsap-showcase.json`) |

Everything is deterministic (seeded particles, closed-form motion), so frame N is always the same picture in preview and export.

Full reference: **[COMPOSITION.md](COMPOSITION.md)**. Examples: [`storage/examples/`](storage/examples).

---

## MCP Reference

Transports: **stdio** (`php cast mcp`) and **HTTP** (`POST /mcp`, also `/api/mcp`, JSON answers; through the tunnel only MCP + OAuth are online, the Studio stays on this machine). Protocol versions 2025-06-18, 2025-03-26, 2024-11-05.

| Tool | What it does |
|---|---|
| `orphic_schema` | Describes the composition format with an example — AI clients call it first |
| `orphic_list_stories` / `orphic_get_story` | The stories (scripts) written on the Story page — the brief for the composition the AI writes |
| `orphic_save_story` | Creates or updates a story (splits the script into scenes, or links the composition made from it) |
| `orphic_list_compositions` | Lists saved compositions |
| `orphic_get_composition` | Reads one composition |
| `orphic_validate_composition` | Checks a composition without saving |
| `orphic_create_composition` | Saves a composition (`overwrite: true` replaces) and returns the preview link |
| `orphic_add_scene` | Appends or inserts a scene |
| `orphic_delete_composition` | Deletes a composition |
| `orphic_generate_narration` | Makes the narration voices with edge-tts neural voices |
| `orphic_search_music` | Searches free music on Openverse (CC0 / Public Domain / CC BY) and lists the library |
| `orphic_add_music` | Downloads a track and sets it as a composition's background music (looped, faded, ducked) |
| `orphic_recipes` | The cookbook (start here): step-by-step working recipes 01–10, by id or by topic |
| `orphic_search_sounds` | Searches free sound effects on Openverse and lists the sound library |
| `orphic_add_sound` | Downloads a sound effect and places it on a composition's timeline (optionally anchored to a scene) |
| `orphic_list_assets` | Files already in Orphic (uploads, cached links, music and sound libraries) with their `src` |
| `orphic_add_asset` | Puts a file into Orphic: a `url` (downloaded now) or base64 `data` + `name` (max 10 MB) — for files the AI made itself; `to` = media / music / sound |
| `orphic_list_renders` | Recent render jobs |

Resources: `orphic://schema`, `orphic://compositions/{id}`. Prompt: `orphic_storyboard` (topic, duration, format).

---

## HTTP API

Built with ExuraPHP; answers are JSON with a `data` key.

| Method | Route | Purpose |
|---|---|---|
| GET | `/api/status` | Version, FFmpeg, formats, MCP URL |
| GET | `/api/schema` | Composition schema |
| GET | `/api/compositions` | List compositions |
| GET · POST · DELETE | `/api/composition?id=` | Read · save · delete |
| POST | `/api/validate` | Validate a composition |
| POST | `/api/narration` | Save a voice file recorded in the browser |
| POST | `/api/narration/generate` | Make the neural voices of a saved composition (`id`, `only`, `all`) |
| POST | `/api/narration/preview` | Hear a neural voice (answers `audio/mpeg`) |
| GET | `/api/music/search?q=&page=&length=` | Search free music on Openverse |
| GET | `/api/music` | The local music library |
| POST | `/api/music/download` | Download an Openverse track into the library (`id`) |
| POST | `/api/music/import` | Add a link to the library (`src` = direct URL or `openverse:<id>`, `kind`) |
| POST | `/api/music/upload?name=&kind=` | Upload your own audio (raw body) into the music or sound library |
| POST | `/api/music/use` | Set a library track as a composition's music (`composition`, `file`, `volume`, `duck`, …) |
| DELETE | `/api/music?file=` | Delete a library file |
| GET | `/api/stories` · `/api/story?id=` | Stories |
| POST | `/api/story` | Save a story |
| DELETE | `/api/story?id=` | Delete a story |
| DELETE | `/api/render?job=` | Delete a render (Movies) |
| GET | `/api/assets` | Your media (dist/assets/media + cached URLs) |
| POST | `/api/assets?name=` | Upload a file (raw body) |
| POST | `/api/assets/url` | Download a file link into dist/assets/media/remote (`url`) |
| DELETE | `/api/assets?src=` | Delete a media file |
| GET | `/api/media?src=&h=` | A media file with byte ranges (URLs cached; `h` = video edit proxy) |
| POST | `/api/render/start` → `/api/render/frame` → `/api/render/finish` | Render job |
| GET | `/api/render/job?job=` · `/api/render/file?job=` · `/api/renders` | Job status · output file · history |
| POST | `/mcp` (= `/api/mcp`) | MCP (JSON-RPC 2.0) |

---

## Configuration

No `.env`: this machine's settings live in **`.echoes/data.json`** (git-ignored, next to Rune's own `.echoes/cast/`). `php cast setup` and `php cast start --hostname=` fill it; read and change it with:

```bash
php cast echoes                                   # show (secrets hidden)
php cast echoes --set=server.mode=production      # set one value
php cast echoes --forget=server.hostname          # remove one value
```

```json
{ "server": { "hostname": "orphic.example.com", "port": 8000, "tunnel": "orphic", "url": "https://orphic.example.com", "mode": "production" },
  "tools":  { "ffmpeg": "C:/tools/ffmpeg.exe", "python": null } }
```

An environment variable still wins over the file:

| Key in `.echoes/data.json` | Environment variable | Default | Meaning |
|---|---|---|---|
| `server.url` | `ORPHIC_URL` | `https://<hostname>`, else local | Public address used in preview links |
| `server.hostname` · `server.port` · `server.tunnel` | — | — · `8000` · — | Your domain, the local port and the Cloudflare tunnel name (`start`, `check`, `setup`) |
| `server.mode` | `ORPHIC_MODE` | `development` | `production` hides the API trace block |
| `tools.ffmpeg` | `ORPHIC_FFMPEG` | auto | Path to an FFmpeg binary |
| `tools.python` | `ORPHIC_PYTHON` | auto | Python with edge-tts (default: `@liberation/python@latest`, then the system one) |
| — | `ORPHIC_KEEP_FRAMES` | — | `1` keeps PNG frames after encoding |

Older versions kept the domain in Rune's Specter soul (`.echoes/cast/soul.json`); it is moved into `data.json` automatically. The Cloudflare login itself stays where cloudflared keeps it (`~/.cloudflared/`).

| Folder | Holds | In git |
|---|---|---|
| `storage/compositions/` | Your compositions (JSON) | no |
| `storage/renders/` | Render jobs and output files | no |
| `dist/assets/narration/` | Narration voice files generated in the Studio | no |
| `@liberation/` | Tools fetched by Rune Liberation (ffmpeg, cloudflared, python) | no |
| `.echoes/` | Rune memory, incl. the remembered hostname | no |
| `~/.cloudflared/` | Your Cloudflare login and tunnel credentials | — |

---

## Security

A public address (Cloudflare Tunnel) is reachable by anyone — hostnames are not secret (HTTPS certificates are published in public logs). **Set an owner password** and Orphic protects it:

```bash
php cast auth --password            # asks for it (or --password=…); php cast setup asks too
php cast auth                       # status: on/off, connected clients, live tokens
php cast auth --revoke              # sign every client and browser out
php cast auth --off                 # remove the password (OPEN again)
```

| Who | How they get in |
|---|---|
| This machine (`http://127.0.0.1:8000`, `php cast mcp`) | always — no password |
| Claude.ai and other MCP clients | **OAuth 2.1**, the way MCP specifies it: the client registers itself (dynamic client registration), opens Orphic's authorize page, you type the owner password and press **Allow**; it gets a 1-hour token (PKCE S256, refreshed for 30 days, rotated). `/mcp` without a token answers `401` with the discovery header |
| You in a browser on the public address | nothing — the Studio is not online (404); only `/mcp` and the OAuth login answer there |

Endpoints: `/.well-known/oauth-protected-resource`, `/.well-known/oauth-authorization-server`, `/oauth/register`, `/oauth/authorize`, `/oauth/token`, `/oauth/login`, `/oauth/logout`. The password hash is in `.echoes/data.json` (`auth.owner`), clients and the sha256 of codes, tokens and sessions in `.echoes/auth.json` — both git-ignored, never pushed.

Without a password the public `/mcp` is **open**: anyone who knows the address can call the MCP tools, including creating and deleting compositions — `php cast check` says so. Run `php cast start` only while you use it, or `--local` when you do not need Claude.ai. Set `php cast echoes --set=server.mode=production` to hide the request trace (file paths) in API answers.

---

## Troubleshooting

Run `php cast check` first — it names most problems and their fix.

| Problem | Fix |
|---|---|
| `FFmpeg was not found` | Windows: `php cast ffmpeg --install` · macOS / Linux: `brew` / `apt install ffmpeg` · or set `ORPHIC_FFMPEG` |
| `error adding trust anchors` / `unable to get local issuer certificate` | PHP cannot verify HTTPS. Download [cacert.pem](https://curl.se/ca/cacert.pem) into your PHP folder and set `curl.cainfo` and `openssl.cafile` in `php.ini` (see `php --ini`) to that file |
| `Undefined constant "CURLOPT_XFERINFOFUNCTION"` | Use PHP 8.2+ |
| `Allowed memory size … exhausted` while fetching | Update Orphic (`git pull`); the fetch now lifts the memory limit |
| `… is already in @liberation/` | `php cast sentinel --runtime-remove=ffmpeg@latest` (or `cloudflared@latest`), then `--install` |
| Studio says **API offline** | Open it through `php cast start` / `serve`, not as a file |
| `Address already in use` | Use another port: `php cast start --port=8080` |
| `check` → HTTP 502 / 530 | The tunnel runs but the server does not — `php cast start` |
| `check` → domain does not resolve | Run `php cast start` once with `--hostname` (it creates the DNS record); the domain must be on Cloudflare |
| Claude.ai cannot connect | `php cast check` must say **Ready**; the URL must end with `/mcp` |
| Narrator: *edge-tts is not set up* / *No module named edge_tts* | `php cast voice --install` |
| Narrator: *edge-tts failed: … 403* | Update edge-tts (`php cast voice --install`) and check the computer clock; meanwhile use **Browser voice** |
| Narrator: *recording is silent* | That voice plays through the operating system, outside the tab. Choose a voice that plays in the tab (Chrome: *Google Bahasa Indonesia*) and share this tab with **Share tab audio** |
| Narrator: *No audio was shared* | Tick **Share tab audio** in the share dialog |
| No voices in the Narrator list | Install the language in your OS (Windows: Settings → Time & language → Speech) |
| Image / font / audio missing | Put it under `dist/assets/` and use a path relative to `dist/` (`assets/...`) |

---

## How It Works

```text
composition.json ─► Engine (canvas, deterministic frame N) ─► PNG frames ─► POST /api/render/frame
                                                                                 │
                              video file ◄── FFmpeg (encode + mix audio) ◄── /api/render/finish
```

The engine draws every frame on a canvas; frame N is always the same picture, so renders are reproducible. Rendering always happens in the Studio: the browser draws the frames, FFmpeg on the server encodes them.

```text
orphic/
├── cast                     Rune runite — every command
├── core/                    PHP core (PSR-4 Orphic\)
│   ├── Composition.php      schema v1: normalize + validate
│   ├── Store.php            compositions as JSON files
│   ├── Render.php           render jobs: frames → FFmpeg (+ audio)
│   ├── Narration.php        narration voice files (generate, save)
│   ├── EdgeTts.php          neural voices through edge-tts (portable Python)
│   ├── Liberation.php       finds tools kept by Rune Liberation
│   └── Mcp/                 MCP server: Server, Tools, Resources, Prompts
├── src/                     the web, edited here — `php cast build` bundles it
│   ├── index.head.html      <head>
│   ├── index.html           <body>: <exura-studio-page>, <exura-narrator-page> (Voice), <exura-sound-page>, <exura-music-page>, …
│   ├── index.css            the look (on top of ExuraCSS)
│   ├── index.js             ExuraJS modules: one class per page, each routes itself
│   ├── index.php            front door: /api/* → dist/api.php, files, the page
│   ├── api.php              HTTP API (ExuraPHP routes)
│   └── vessel/              libraries: exura.css, exura.js, exura.php (php exura setup), orphic.js (engine)
├── dist/                    web root — built, do not edit
│   ├── index.php            the UI in one file (php cast build)
│   ├── api.php              the API in one file (php cast build)
│   └── assets/              your media, narration voices, music library
├── exura                    Rune runite — installs Exura into src/vessel/
├── storage/
│   ├── examples/            sample compositions (php cast seed)
│   ├── compositions/        your compositions
│   ├── stories/             your stories
│   └── renders/             your videos
└── COMPOSITION.md           the composition format
```

---

## About Orphic

### Vision

Make video creation programmable, composable, and reproducible.

Orphic treats video as a programmable composition of scenes, elements, animations, assets, and audio.

The goal is to enable developers to build videos through structured code and eventually support automated video production workflows.

---

### Philosophy

#### Code First

Video compositions are defined and controlled through code rather than manually editing timelines.

#### Native Web Technologies

Orphic uses HTML, CSS, and JavaScript as its fundamental visual technologies.

#### Structured Development

Development and code organization follow the DEVNEET ecosystem, utilizing Rune, ExuraCSS, and ExuraJS.

#### Composable

Scenes, visual elements, animations, and effects should be reusable and composable.

#### Reproducible

The same composition and configuration should produce predictable output.

#### Automation Friendly

Orphic should be suitable for automated video generation, including AI-driven workflows.

---

### Technology Stack

#### Development Ecosystem

- [DEVNEET Rune](https://github.com/devneet-id/rune) — Development environment and ecosystem layer.

#### Foundation

- HTML — Visual composition structure.
- CSS — Styling and visual presentation.
- JavaScript — Logic, animation, timeline, and composition behavior.

#### Code Organization

- ExuraCSS — CSS structure and organization.
- ExuraJS — JavaScript structure and organization.
- ExuraPHP — HTTP API endpoints (render API, MCP over HTTP).

#### Rendering & Media Processing

Planned technologies:

- Browser rendering engine — Rendering web-based compositions.
- FFmpeg — Video encoding and media processing.
- Audio processing — Audio composition and synchronization.
- Image processing — Asset preparation and optimization.

The rendering and media-processing implementation may evolve as development progresses.

---

### Concept

A video is composed of scenes.

Each scene contains visual elements, animations, assets, and audio that are evaluated over time.

```text
Video
├── Composition
│   ├── Scene
│   │   ├── Elements
│   │   │   ├── Text
│   │   │   ├── Image
│   │   │   ├── Shape
│   │   │   └── Custom Element
│   │   ├── Animation
│   │   ├── Effects
│   │   └── Audio
│   ├── Scene
│   └── Scene
│
├── Timeline
│
└── Renderer
    └── Video Output
```

---

### Architecture

The architecture is planned to separate composition, timeline evaluation, rendering, and media processing.

```text
┌───────────────────────────────────┐
│              ORPHIC              │
│                                   │
│       Video Composition API       │
│                                   │
│  Composition / Scene / Timeline   │
│  Elements / Animation / Audio     │
└─────────────────┬─────────────────┘
                  │
┌─────────────────▼─────────────────┐
│       DEVNEET DEVELOPMENT         │
│                                   │
│              Rune                 │
│                                   │
│          ExuraCSS                 │
│          ExuraJS                  │
└─────────────────┬─────────────────┘
                  │
┌─────────────────▼─────────────────┐
│       NATIVE WEB FOUNDATION       │
│                                   │
│          HTML / CSS / JS          │
│                                   │
│       SVG / Canvas / DOM          │
└─────────────────┬─────────────────┘
                  │
┌─────────────────▼─────────────────┐
│          ORPHIC ENGINE            │
│                                   │
│  Timeline Evaluation              │
│  Frame Scheduler                 │
│  Scene Management                 │
│  Animation Engine                 │
│  Composition Resolution           │
└─────────────────┬─────────────────┘
                  │
┌─────────────────▼─────────────────┐
│            RENDERER               │
│                                   │
│      Browser Rendering Engine      │
│                                   │
│       Frame Capture               │
└─────────────────┬─────────────────┘
                  │
┌─────────────────▼─────────────────┐
│        MEDIA PROCESSING            │
│                                   │
│             FFmpeg                │
│                                   │
│     Video Encoding / Audio        │
└─────────────────┬─────────────────┘
                  │
                  ▼
             VIDEO OUTPUT
```

---

### Development Roadmap

#### Phase 0 — Foundation

- [x] Initialize repository.
- [x] Establish project structure.
- [x] Integrate DEVNEET Rune.
- [x] Establish ExuraCSS integration.
- [x] Establish ExuraJS integration.
- [x] Establish ExuraPHP integration (HTTP API).
- [x] MCP server foundation (stdio via Rune, HTTP via ExuraPHP).
- [x] Setup wizard, one-command start and public address (Cloudflare Tunnel via Rune Liberation).
- [x] Define development conventions.
- [x] Establish project documentation.

#### Phase 1 — Core

- [x] Composition system.
- [x] Scene system.
- [x] Resolution configuration.
- [x] Frame rate configuration.
- [x] Duration management.
- [x] Timeline foundation.

#### Phase 2 — Timeline Engine

- [x] Timeline evaluation.
- [x] Frame scheduling.
- [ ] Element positioning.
- [x] Scene sequencing.
- [x] Time-based execution.

#### Phase 3 — Animation Engine

- [ ] Animation primitives.
- [x] Property interpolation.
- [x] Keyframes.
- [x] Easing functions.
- [ ] Sequential animations.
- [ ] Parallel animations.
- [ ] Animation timing.

#### Phase 4 — Visual System

- [x] Text elements.
- [x] Image elements.
- [x] Shape elements.
- [ ] SVG support.
- [ ] HTML elements.
- [ ] Canvas support.

#### Phase 5 — Rendering Engine

- [x] Rendering pipeline.
- [x] Browser rendering integration.
- [x] Frame capture.
- [x] Rendering progress.
- [ ] Error handling.
- [x] Deterministic rendering.

#### Phase 6 — Media Processing

- [x] FFmpeg integration.
- [x] Video encoding.
- [ ] Audio processing.
- [ ] Audio synchronization.
- [x] Audio mixing.
- [ ] Export configuration.

#### Phase 7 — Effects & Transitions

- [ ] Basic effects.
- [ ] Transform effects.
- [ ] Visual filters.
- [x] Scene transitions.
- [ ] Custom effects.

#### Phase 8 — Developer Experience

- [x] CLI.
- [x] Preview mode.
- [x] Development server.
- [x] Debugging tools (`php cast check`).
- [x] Documentation.
- [x] Examples.

#### Phase 9 — Advanced Features

- [ ] Reusable components.
- [ ] Templates.
- [ ] Parallel rendering.
- [ ] Rendering optimization.
- [ ] Asset caching.
- [ ] Plugin system.

---

### Potential Use Cases

- Motion graphics.
- Educational videos.
- Programming tutorials.
- Data visualization.
- Automated social media videos.
- Video templates.
- Product presentations.
- Explainer videos.
- AI-generated video compositions.
- Dynamic content videos.
- Personalized videos.

---

### Future Possibilities

Orphic may eventually support integrations with:

- AI script generation.
- Text-to-speech.
- AI image generation.
- AI video generation.
- Automatic subtitles.
- Automatic scene planning.
- Data-driven video generation.
- Automated video pipelines.

These integrations are not part of the initial core scope.

---

### Project Status

**Status: Ready to use (v1.0.0) — see [CHANGELOG.md](CHANGELOG.md)**

The foundation is in place: the Studio, the deterministic canvas engine, export through FFmpeg, and the MCP server. The engine draws on a canvas today; DOM/SVG elements are next.

The architecture, API, technology choices, and implementation details may change as development progresses.

---

### License

[MIT](LICENSE) © 2026 Anwar Achilles. The license covers Orphic's own code — not the media you put in your videos (see the copyright warning at the top), nor third-party parts with their own licenses (Rune, Exura, GSAP, FFmpeg, edge-tts, cloudflared).
