# Cineva

**Programmatic Video Framework**

Create videos through code.

Cineva is a programmatic video framework designed to create, compose, animate, and render videos using web technologies.

Built upon the DEVNEET development ecosystem, Cineva utilizes native HTML, CSS, and JavaScript as its foundation, with ExuraCSS, ExuraJS and ExuraPHP helping organize and structure its implementation.

Cineva aims to provide a developer-friendly environment for creating videos through code, without requiring traditional video editing workflows.

---

## Vision

Make video creation programmable, composable, and reproducible.

Cineva treats video as a programmable composition of scenes, elements, animations, assets, and audio.

The goal is to enable developers to build videos through structured code and eventually support automated video production workflows.

---

## Philosophy

### Code First

Video compositions are defined and controlled through code rather than manually editing timelines.

### Native Web Technologies

Cineva uses HTML, CSS, and JavaScript as its fundamental visual technologies.

### Structured Development

Development and code organization follow the DEVNEET ecosystem, utilizing Rune, ExuraCSS, and ExuraJS.

### Composable

Scenes, visual elements, animations, and effects should be reusable and composable.

### Reproducible

The same composition and configuration should produce predictable output.

### Automation Friendly

Cineva should be suitable for automated video generation, including AI-driven workflows.

---

## Technology Stack

### Development Ecosystem

- [DEVNEET Rune](https://github.com/devneet-id/rune) — Development environment and ecosystem layer.

### Foundation

- HTML — Visual composition structure.
- CSS — Styling and visual presentation.
- JavaScript — Logic, animation, timeline, and composition behavior.

### Code Organization

- ExuraCSS — CSS structure and organization.
- ExuraJS — JavaScript structure and organization.
- ExuraPHP — HTTP API endpoints (render API, MCP over HTTP).

### Rendering & Media Processing

Planned technologies:

- Browser rendering engine — Rendering web-based compositions.
- FFmpeg — Video encoding and media processing.
- Audio processing — Audio composition and synchronization.
- Image processing — Asset preparation and optimization.

The rendering and media-processing implementation may evolve as development progresses.

---

## Concept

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

## Planned Features

### Composition

- Video composition definition.
- Resolution configuration.
- Frame rate configuration.
- Duration management.
- Reusable compositions.

### Scene System

- Multiple scenes.
- Scene duration.
- Scene sequencing.
- Scene transitions.
- Scene-level configuration.

### Timeline

- Time-based element positioning.
- Frame-based evaluation.
- Timeline sequencing.
- Parallel animations.
- Sequential animations.
- Timeline synchronization.

### Animation

- Property animation.
- Keyframes.
- Interpolation.
- Easing functions.
- Spring animation.
- Animation sequencing.
- Animation synchronization.

### Visual Elements

- Text.
- Images.
- Shapes.
- HTML elements.
- SVG.
- Canvas.

### Audio

- Audio tracks.
- Background music.
- Voice-over.
- Sound effects.
- Volume control.
- Fade in/out.
- Audio synchronization.
- Multiple audio tracks.

### Effects

- Opacity.
- Transform.
- Blur.
- Color adjustments.
- Filters.
- Transitions.
- Custom effects.

### Rendering

- Frame rendering.
- Rendering pipeline.
- Video encoding.
- Audio processing.
- Rendering progress.
- Error handling.

### Export

Planned output formats:

- MP4
- WebM
- MOV
- GIF
- Image sequences

---

## Architecture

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

## Getting Started

Requirements: **PHP 8.1+**, **Composer**, **FFmpeg** (for video export). Optional: **Node.js + Playwright** for headless rendering.

```bash
composer install
```

```bash
php cast seed
```

```bash
php cast serve
```

Open <http://127.0.0.1:8000> — the Studio. Edit the composition JSON, press **Apply** to preview, **Save** to store it, and **Render video** to export MP4 / WebM / MOV / GIF / PNG sequence.

The runite `cast` (shaped with [Rune](https://github.com/devneet-id/rune)) holds every command:

| Cast | Purpose |
|---|---|
| `php cast serve [--port=8000] [--public]` | Studio + HTTP API + MCP HTTP endpoint |
| `php cast mcp` | MCP server over stdio |
| `php cast mcp-config` | Print the MCP client configuration for this machine |
| `php cast render --id=<id> [--format=mp4]` | Headless export (needs Node.js + Playwright) |
| `php cast new --id=<id>` | New composition from the starter example |
| `php cast seed [--force]` | Copy `examples/*.json` into storage |
| `php cast list` | List saved compositions |
| `php cast validate --file=<path>` | Validate a composition file |
| `php cast tunnel` | Expose Studio + MCP through Cloudflare Tunnel |

---

## Project Structure

```text
cineva/
├── cast                     Rune runite — the CLI of the project
├── core/                    PHP core (PSR-4 Cineva\)
│   ├── Composition.php      schema v1: normalize + validate (single source of truth)
│   ├── Store.php            compositions as JSON files
│   ├── Render.php           render jobs: frames → FFmpeg (+ audio mixing)
│   ├── Headless.php         drives tools/render.mjs
│   └── Mcp/                 MCP server: Server, Tools, Resources, Prompts
├── api/routes.php           HTTP API, built with ExuraPHP
├── public/                  web root
│   ├── index.php            router (api → ExuraPHP, files, Studio)
│   ├── index.html           Studio UI (ExuraCSS + ExuraJS modules)
│   └── assets/
│       ├── cineva/cineva.js engine: Engine, Player, Exporter, Easing
│       ├── studio/          Studio modules and layout
│       └── vendor/exura/    ExuraCSS + ExuraJS (vendored dist)
├── lib/exura/exura.php      ExuraPHP (vendored dist)
├── tools/render.mjs         headless renderer (Playwright)
├── examples/                sample compositions
├── docs/                    documentation
└── storage/                 compositions/ and renders/ (git-ignored)
```

### Rendering pipeline

```text
composition.json ─► Engine (canvas, deterministic frame N) ─► PNG frames ─► POST api/render/frame
                                                                                │
                              video file ◄── FFmpeg (encode + mix audio) ◄── api/render/finish
```

The same pipeline runs from the Studio button, from `php cast render`, and from the MCP tool `cineva_render_composition`. **Record WebM** is a server-less fallback that records the canvas in real time with MediaRecorder.

---

## MCP Server

Cineva speaks the [Model Context Protocol](https://modelcontextprotocol.io), so an AI can write, preview and render videos.

| Transport | How |
|---|---|
| stdio | `php cast mcp` (Rune cast) |
| HTTP | `POST /api/mcp` while `php cast serve` runs (ExuraPHP route) |

```bash
claude mcp add cineva -- php /path/to/cineva/cast mcp
```

Claude Desktop (`claude_desktop_config.json`): run `php cast mcp-config` to print the exact block for your machine.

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

### Connect from Claude.ai (Cloudflare Tunnel)

Claude.ai custom connectors need a public HTTPS URL. `php cast tunnel` fetches `cloudflared` for your OS through **Rune Liberation** (kept in `@liberation/cloudflared@latest/`, git-ignored) and exposes the local server — no port forwarding needed.

```bash
php cast serve --port=8000
```

Quick test (random `https://*.trycloudflare.com`, no account):

```bash
php cast tunnel
```

Your own domain (authorize once, then run):

```bash
php cast tunnel --login
```

```bash
php cast tunnel --name=cineva --hostname=cineva.example.com
```

Then add `https://cineva.example.com/api/mcp` in Claude.ai → Settings → Connectors. Start `serve` with `CINEVA_URL=https://cineva.example.com` so preview links point to the public address. A tunnel made in the Cloudflare dashboard works too: `php cast tunnel --token=<token>`.

> The API has no authentication yet — anyone with the URL can create, delete and render compositions. Keep the tunnel up only while you use it.

Resources: `cineva://schema`, `cineva://compositions/{id}`. Prompt: `cineva_storyboard`.

---

## HTTP API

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

See [docs/COMPOSITION.md](docs/COMPOSITION.md) for the composition format.

---

## Example Concept

The following example illustrates the intended composition concept.

```javascript
Cineva.create({
    width: 1920,
    height: 1080,
    fps: 60,

    scenes: [
        {
            duration: 5,

            elements: [
                {
                    type: "text",
                    content: "Hello, World!",

                    animation: {
                        opacity: [0, 1],
                        duration: 1
                    }
                }
            ]
        }
    ]
});
```

The example is conceptual. The actual API and implementation may change during development.

---

## Development Roadmap

### Phase 0 — Foundation

- [x] Initialize repository.
- [x] Establish project structure.
- [x] Integrate DEVNEET Rune.
- [x] Establish ExuraCSS integration.
- [x] Establish ExuraJS integration.
- [x] Establish ExuraPHP integration (HTTP API).
- [x] MCP server foundation (stdio via Rune, HTTP via ExuraPHP).
- [x] Define development conventions.
- [x] Establish project documentation.

### Phase 1 — Core

- [x] Composition system.
- [x] Scene system.
- [x] Resolution configuration.
- [x] Frame rate configuration.
- [x] Duration management.
- [x] Timeline foundation.

### Phase 2 — Timeline Engine

- [x] Timeline evaluation.
- [x] Frame scheduling.
- [ ] Element positioning.
- [x] Scene sequencing.
- [x] Time-based execution.

### Phase 3 — Animation Engine

- [ ] Animation primitives.
- [x] Property interpolation.
- [x] Keyframes.
- [x] Easing functions.
- [ ] Sequential animations.
- [ ] Parallel animations.
- [ ] Animation timing.

### Phase 4 — Visual System

- [x] Text elements.
- [x] Image elements.
- [x] Shape elements.
- [ ] SVG support.
- [ ] HTML elements.
- [ ] Canvas support.

### Phase 5 — Rendering Engine

- [x] Rendering pipeline.
- [x] Browser rendering integration.
- [x] Frame capture.
- [x] Rendering progress.
- [ ] Error handling.
- [x] Deterministic rendering.

### Phase 6 — Media Processing

- [x] FFmpeg integration.
- [x] Video encoding.
- [ ] Audio processing.
- [ ] Audio synchronization.
- [x] Audio mixing.
- [ ] Export configuration.

### Phase 7 — Effects & Transitions

- [ ] Basic effects.
- [ ] Transform effects.
- [ ] Visual filters.
- [x] Scene transitions.
- [ ] Custom effects.

### Phase 8 — Developer Experience

- [x] CLI.
- [x] Preview mode.
- [x] Development server.
- [ ] Debugging tools.
- [ ] Documentation.
- [ ] Examples.

### Phase 9 — Advanced Features

- [ ] Reusable components.
- [ ] Templates.
- [ ] Parallel rendering.
- [ ] Rendering optimization.
- [ ] Asset caching.
- [ ] Plugin system.

---

## Potential Use Cases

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

## Future Possibilities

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

## Project Status

**Status: Foundation (v0.1.0)**

The foundation is in place: the Studio, the deterministic canvas engine, export through FFmpeg, and the MCP server. The engine draws on a canvas today; DOM/SVG elements are next.

The architecture, API, technology choices, and implementation details may change as development progresses.

---

## License

To be determined.