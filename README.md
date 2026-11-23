# Cineva

**Programmatic Video Framework**

Create videos through code.

Cineva is a programmatic video framework designed to create, compose, animate, and render videos using web technologies.

Built upon the DEVNEET development ecosystem, Cineva utilizes native HTML, CSS, and JavaScript as its foundation, with ExuraCSS, ExuraJS and ExuraPHP helping organize and structure its implementation.

Cineva aims to provide a developer-friendly environment for creating videos through code, without requiring traditional video editing workflows.

---

## Quick Start

```bash
composer install
php cast ffmpeg --install
php cast seed
php cast serve
```

Open <http://127.0.0.1:8000>, pick **Cineva Intro**, press **Render video**. The MP4 lands in `storage/renders/`.

---

## Tutorial

### 1. Install

You need **PHP 8.2+** and **Composer**. Tools Cineva fetches for you (FFmpeg on Windows, cloudflared) are downloaded by **Rune Liberation** (`php cast sentinel --runtime-url`).

```bash
git clone https://github.com/AnwarAchilles/cineva
cd cineva
composer install
```

**FFmpeg** turns frames into video. On **Windows**, let Rune Liberation fetch a static build into `@liberation/ffmpeg@latest/` (Cineva uses it before the system PATH):

```bash
php cast ffmpeg --install
```

On **macOS** run `brew install ffmpeg`; on **Linux** `sudo apt install ffmpeg` (or dnf / pacman).

Check which FFmpeg is used:

```bash
php cast ffmpeg
```

Load the example compositions:

```bash
php cast seed
```

### 2. Open the Studio

```bash
php cast serve
```

Open <http://127.0.0.1:8000>. Use another port with `--port=8080`, or `--public` to allow other devices on your network.

| Area | What it does |
|---|---|
| Top bar | Pick a composition, **New** creates one, the dots show API and FFmpeg status |
| Left — Composition | The JSON of the video. **Apply** (Ctrl+Enter) previews, **Save** (Ctrl+S) stores it |
| Center — Stage | The live preview. Space play/pause, ← → step a frame (Shift = 1 second), Home / End |
| Bottom — Timeline | One block per scene; click to jump |
| Right — Export | Format, **Render video**, **Record WebM**, **Snapshot**, and links to finished files |

### 3. Make your first video

Press **New**, give it an id, and edit the JSON. A video is a list of **scenes**; each scene has **elements**; elements have **animations**:

```json
{
  "id": "my-first-video",
  "width": 1920, "height": 1080, "fps": 30,
  "scenes": [
    {
      "duration": 3,
      "background": { "gradient": ["#101030", "#4360CF"], "angle": 135 },
      "elements": [
        { "type": "text", "content": "Hello!", "x": "50%", "y": "50%", "fontSize": 140, "color": "#fff",
          "animation": { "opacity": [0, 1], "scale": [0.8, 1], "duration": 1, "easing": "easeOutBack" } }
      ]
    },
    {
      "duration": 3,
      "transition": { "type": "slide-left", "duration": 0.6 },
      "background": "#0d0d12",
      "elements": [
        { "type": "circle", "x": "50%", "y": "50%", "radius": 200, "fill": "#4360CF",
          "animation": { "radius": [0, 200], "duration": 0.8, "easing": "spring" } }
      ]
    }
  ]
}
```

Press **Apply** to preview, **Save** to keep it in `storage/compositions/my-first-video.json`. Elements: `text`, `rect`, `circle`, `line`, `image`. Transitions: `fade`, `slide-left/right/up/down`, `zoom`. Every property, easing and option is in [docs/COMPOSITION.md](docs/COMPOSITION.md).

Images, fonts and audio go in `public/` (for example `public/assets/media/`) and are referenced relative to it: `"src": "assets/media/logo.png"`.

### 4. Export

In the Export panel:

| Button | Result |
|---|---|
| **Render video** | Exact frames encoded by FFmpeg, with audio: **MP4**, **WebM**, **MOV** (ProRes), **GIF**, **PNG sequence** (zip) |
| **Record WebM** | Records the canvas in real time in the browser — no server or FFmpeg needed, no audio |
| **Snapshot** | The current frame as PNG |

Files are saved in `storage/renders/<job>/`, and appear as links in the panel.

Render without opening a browser (needs Node.js and Playwright):

```bash
npm install
npx playwright install chromium
php cast render --id=my-first-video --format=mp4
```

### 5. Let an AI make videos (MCP)

Cineva is an MCP server: an AI can read the schema, write compositions, and render them.

**Claude Code**

```bash
claude mcp add cineva -- php /full/path/to/cineva/cast mcp
```

**Claude Desktop** — print the config block for your machine and paste it into `claude_desktop_config.json`:

```bash
php cast mcp-config
```

Then ask, for example: *"Make a 15-second video about our product launch with 4 scenes, then render it to MP4."* Keep `php cast serve` running to open the preview links the AI gives you.

### 6. Connect from Claude.ai (web)

Claude.ai needs a public HTTPS address. `php cast tunnel` fetches `cloudflared` through Rune Liberation and opens a Cloudflare Tunnel — no port forwarding.

**Quick test** (random `https://*.trycloudflare.com` address, no account):

```bash
php cast start --quick
```

**Your own domain on Cloudflare** — authorize once:

```bash
php cast tunnel --login
```

Then start everything with one command — the server and the tunnel open in their own windows (Rune Specter), and the hostname is remembered:

```bash
php cast start --hostname=cineva.example.com
```

Next times, just:

```bash
php cast start
```

Close the two windows to stop. Other modes: `php cast start --quick` (random trycloudflare address), `--local` (server only), `--forget` (forget the hostname).

In Claude.ai open **Settings → Connectors → Add custom connector** and enter `https://cineva.example.com/api/mcp`.

> ⚠️ The API has no authentication yet: anyone with the address can create, delete and render compositions. Run the tunnel only while you use it.

---

## Commands

| Command | Purpose |
|---|---|
| `php cast` | List every command |
| `php cast start [--hostname=] [--quick] [--local]` | Server + tunnel in their own windows; hostname remembered |
| `php cast serve [--port=8000] [--public] [--url=]` | Studio + HTTP API + MCP over HTTP (in this window) |
| `php cast seed [--force]` | Copy `examples/*.json` into storage |
| `php cast new --id=<id>` | New composition from the starter example |
| `php cast list` | List saved compositions |
| `php cast validate --file=<path>` | Check a composition file |
| `php cast render --id=<id> [--format=mp4]` | Headless export (mp4, webm, mov, gif, png) |
| `php cast ffmpeg [--install]` | Show / fetch FFmpeg |
| `php cast mcp` | MCP server over stdio |
| `php cast mcp-config` | MCP client configuration for this machine |
| `php cast tunnel [--install] [--login] [--name= --hostname=] [--token=]` | Cloudflare Tunnel |

Environment variables: `CINEVA_URL` (public address used in links), `CINEVA_FFMPEG` (FFmpeg path), `CINEVA_NODE` (Node.js path), `CINEVA_KEEP_FRAMES=1` (keep PNG frames after encoding), `CINEVA_MODE=production` (hide API trace).

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `FFmpeg was not found` | Windows: `php cast ffmpeg --install`; macOS/Linux: install it with brew / apt; or set `CINEVA_FFMPEG` to your ffmpeg path |
| Studio says **API offline** | Open it through `php cast serve`, not as a file |
| `Address already in use` | Another program uses the port: `php cast serve --port=8080` |
| `php cast render` → Playwright is not installed | `npm install` then `npx playwright install chromium` — or export from the Studio |
| `tunnel` → Nothing answers on 127.0.0.1:8000 | Start `php cast serve` first (same `--port`) |
| `Undefined constant "CURLOPT_XFERINFOFUNCTION"` | Rune Liberation downloads need PHP 8.2+ — upgrade PHP |
| `... is already in @liberation/` | The tool is already kept; to refresh it: `php cast sentinel --runtime-remove=ffmpeg@latest` (or `cloudflared@latest`), then `--install` again |
| Image/font/audio does not load | Put the file under `public/` and use a path relative to it |

---

## How It Works

```text
composition.json ─► Engine (canvas, deterministic frame N) ─► PNG frames ─► POST api/render/frame
                                                                                │
                              video file ◄── FFmpeg (encode + mix audio) ◄── api/render/finish
```

The same pipeline runs from the Studio button, `php cast render`, and the MCP tool `cineva_render_composition`.

```text
cineva/
├── cast                     Rune runite — every command
├── core/                    PHP core (PSR-4 Cineva\)
│   ├── Composition.php      schema v1: normalize + validate
│   ├── Store.php            compositions as JSON files
│   ├── Render.php           render jobs: frames → FFmpeg (+ audio)
│   ├── Headless.php         drives tools/render.mjs
│   ├── Liberation.php       finds tools kept by Rune Liberation (ffmpeg, cloudflared)
│   └── Mcp/                 MCP server: Server, Tools, Resources, Prompts
├── api/routes.php           HTTP API (ExuraPHP)
├── public/                  web root: Studio (ExuraCSS + ExuraJS) and engine (assets/cineva/cineva.js)
├── lib/exura/               ExuraPHP (vendored)
├── tools/render.mjs         headless renderer (Playwright)
├── examples/                sample compositions
├── docs/                    composition format
├── storage/                 compositions/ and renders/ (git-ignored)
└── @liberation/             fetched tools (git-ignored)
```

### MCP tools

| Tool | Purpose |
|---|---|
| `cineva_schema` | Describe the composition format (call first) |
| `cineva_list_compositions` / `cineva_get_composition` | Read compositions |
| `cineva_validate_composition` | Check without saving |
| `cineva_create_composition` | Save (or replace with `overwrite`) |
| `cineva_add_scene` | Append / insert a scene |
| `cineva_delete_composition` | Delete |
| `cineva_render_composition` | Export to mp4 / webm / mov / gif / png |
| `cineva_list_renders` | Recent render jobs |

Resources: `cineva://schema`, `cineva://compositions/{id}`. Prompt: `cineva_storyboard`. Transports: stdio (`php cast mcp`) and HTTP (`POST /api/mcp`).

### HTTP API

Built with ExuraPHP; every answer is JSON with a `data` key.

| Method | Route | Purpose |
|---|---|---|
| GET | `api/status` | Version, FFmpeg availability, formats |
| GET | `api/schema` | Composition schema |
| GET | `api/compositions` | List |
| GET / POST / DELETE | `api/composition?id=` | Read / save / delete |
| POST | `api/validate` | Validate a composition |
| POST | `api/render/start` → `api/render/frame` → `api/render/finish` | Render job |
| GET | `api/render/job?job=` · `api/render/file?job=` · `api/renders` | Job status, output file, history |
| POST | `api/mcp` | MCP (JSON-RPC 2.0) |

---

## About Cineva

### Vision

Make video creation programmable, composable, and reproducible.

Cineva treats video as a programmable composition of scenes, elements, animations, assets, and audio.

The goal is to enable developers to build videos through structured code and eventually support automated video production workflows.

---

### Philosophy

#### Code First

Video compositions are defined and controlled through code rather than manually editing timelines.

#### Native Web Technologies

Cineva uses HTML, CSS, and JavaScript as its fundamental visual technologies.

#### Structured Development

Development and code organization follow the DEVNEET ecosystem, utilizing Rune, ExuraCSS, and ExuraJS.

#### Composable

Scenes, visual elements, animations, and effects should be reusable and composable.

#### Reproducible

The same composition and configuration should produce predictable output.

#### Automation Friendly

Cineva should be suitable for automated video generation, including AI-driven workflows.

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

### Planned Features

#### Composition

- Video composition definition.
- Resolution configuration.
- Frame rate configuration.
- Duration management.
- Reusable compositions.

#### Scene System

- Multiple scenes.
- Scene duration.
- Scene sequencing.
- Scene transitions.
- Scene-level configuration.

#### Timeline

- Time-based element positioning.
- Frame-based evaluation.
- Timeline sequencing.
- Parallel animations.
- Sequential animations.
- Timeline synchronization.

#### Animation

- Property animation.
- Keyframes.
- Interpolation.
- Easing functions.
- Spring animation.
- Animation sequencing.
- Animation synchronization.

#### Visual Elements

- Text.
- Images.
- Shapes.
- HTML elements.
- SVG.
- Canvas.

#### Audio

- Audio tracks.
- Background music.
- Voice-over.
- Sound effects.
- Volume control.
- Fade in/out.
- Audio synchronization.
- Multiple audio tracks.

#### Effects

- Opacity.
- Transform.
- Blur.
- Color adjustments.
- Filters.
- Transitions.
- Custom effects.

#### Rendering

- Frame rendering.
- Rendering pipeline.
- Video encoding.
- Audio processing.
- Rendering progress.
- Error handling.

#### Export

Planned output formats:

- MP4
- WebM
- MOV
- GIF
- Image sequences

---

### Architecture

The architecture is planned to separate composition, timeline evaluation, rendering, and media processing.

```text
┌───────────────────────────────────┐
│              CINEVA              │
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
│          CINEVA ENGINE            │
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
- [ ] Debugging tools.
- [ ] Documentation.
- [ ] Examples.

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

Cineva may eventually support integrations with:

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

**Status: Foundation (v0.1.0)**

The foundation is in place: the Studio, the deterministic canvas engine, export through FFmpeg, and the MCP server. The engine draws on a canvas today; DOM/SVG elements are next.

The architecture, API, technology choices, and implementation details may change as development progresses.

---

### License

To be determined.
