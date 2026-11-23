# Cineva

**Programmatic Video Framework**

Create videos through code.

Cineva is a programmatic video framework designed to create, compose, animate, and render videos using web technologies.

Built upon the DEVNEET development ecosystem, Cineva utilizes native HTML, CSS, and JavaScript as its foundation, with ExuraCSS and ExuraJS helping organize and structure its implementation.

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

- [ ] Initialize repository.
- [ ] Establish project structure.
- [ ] Integrate DEVNEET Rune.
- [ ] Establish ExuraCSS integration.
- [ ] Establish ExuraJS integration.
- [ ] Define development conventions.
- [ ] Establish project documentation.

### Phase 1 — Core

- [ ] Composition system.
- [ ] Scene system.
- [ ] Resolution configuration.
- [ ] Frame rate configuration.
- [ ] Duration management.
- [ ] Timeline foundation.

### Phase 2 — Timeline Engine

- [ ] Timeline evaluation.
- [ ] Frame scheduling.
- [ ] Element positioning.
- [ ] Scene sequencing.
- [ ] Time-based execution.

### Phase 3 — Animation Engine

- [ ] Animation primitives.
- [ ] Property interpolation.
- [ ] Keyframes.
- [ ] Easing functions.
- [ ] Sequential animations.
- [ ] Parallel animations.
- [ ] Animation timing.

### Phase 4 — Visual System

- [ ] Text elements.
- [ ] Image elements.
- [ ] Shape elements.
- [ ] SVG support.
- [ ] HTML elements.
- [ ] Canvas support.

### Phase 5 — Rendering Engine

- [ ] Rendering pipeline.
- [ ] Browser rendering integration.
- [ ] Frame capture.
- [ ] Rendering progress.
- [ ] Error handling.
- [ ] Deterministic rendering.

### Phase 6 — Media Processing

- [ ] FFmpeg integration.
- [ ] Video encoding.
- [ ] Audio processing.
- [ ] Audio synchronization.
- [ ] Audio mixing.
- [ ] Export configuration.

### Phase 7 — Effects & Transitions

- [ ] Basic effects.
- [ ] Transform effects.
- [ ] Visual filters.
- [ ] Scene transitions.
- [ ] Custom effects.

### Phase 8 — Developer Experience

- [ ] CLI.
- [ ] Preview mode.
- [ ] Development server.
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

**Status: Planning**

Cineva is currently in the planning and architectural design stage.

The architecture, API, technology choices, and implementation details may change as development progresses.

---

## License

To be determined.