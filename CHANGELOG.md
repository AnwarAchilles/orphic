# Changelog

All notable changes to Orphic are written here, newest first.
Versions follow [Semantic Versioning](https://semver.org): **MAJOR** breaks the composition format or the MCP tools,
**MINOR** adds features, **PATCH** fixes bugs.

## Unreleased

### Added
- **Documents page** (`/docs?name=readme|composition|changelog|journey`): README, COMPOSITION, CHANGELOG and JOURNEY rendered as Markdown (marked + DOMPurify from jsDelivr), with the list on the right. Opened from a small ⓘ in the bottom-left corner, out of the way. `GET api/docs?name=`.

### Changed
- Orphic serves on `http://127.0.0.1:8082` (was 8000), so it runs beside Headquarters (8081). The saved port in `.echoes` moved too; restart `php cast start` (the tunnel follows the saved port).

## [1.0.0] — 2026-11-28

The first stable release: Orphic — An Agentic System for Video Creation.

### Engine & composition
- JSON composition (schema v1) → deterministic browser canvas engine → FFmpeg (MP4, WebM, MOV, GIF, PNG frames).
- Themes and `$token` colors, named styles, entrance / exit / loop presets, text split and stagger, 16 transitions,
  backgrounds, camera, overlays, lens effects and color grades.
- Layout: 12×12 grid (`cell`, `place`), safe area, scene templates (title, lower-third, quote, list, stat, split, cta,
  credits, caption), formats (landscape, portrait, square, …).
- Elements: text, shapes, path, image, video, particles, plus custom code (`html`), `svg`, `three` (3D) and `clip` masks.
- GSAP (3.12.5, CDN) as a seekable engine plugin for multi-step choreography.

### Audio
- Narration per scene and timeline `voices` (edge-tts neural voices or recorded browser voices).
- Background music with ducking, timed `sounds`, audio from links (`https://…`, `openverse:<id>`) imported on save.

### Studio & pages
- Landing page, Studio (Form | JSON editor with Ace, timeline with Voice / Sound lanes, inspector), Story, Voice,
  Sound, Music, Assets and Movies pages.
- Story = a script for the agent (format, voice, notes, assets; scenes with hook, narration, visual and assets).
- Upload, add-from-link and preview on the Music, Sound and Assets pages; one composition picker on every page.

### MCP & agents
- MCP server over stdio and HTTP (19 tools, resources, prompts) with OAuth 2.1 for public access.
- Cookbook recipes 01–10 (`orphic_recipes`) so any agent can follow working examples.
- Agents fetch media by URL first and can upload files they made (`orphic_list_assets`, `orphic_add_asset`).

### Setup
- `php cast` CLI on Rune: setup wizard, start (serve + Cloudflare tunnel), FFmpeg and Python / edge-tts through
  Rune Liberation, settings in `.echoes/`.
- MIT license.
