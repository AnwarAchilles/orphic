# Composition format — `cineva/composition@1`

A video is a list of **scenes** played one after another. Each scene holds **elements** drawn on a canvas, in order (later = on top). Element properties can be **animated**. Times are in seconds.

The single source of truth is `core/Composition.php` (normalize + validate); the browser engine `public/assets/cineva/cineva.js` reads the same document. AI clients can fetch this description with the MCP tool `cineva_schema`.

```json
{
  "id": "hello-cineva",
  "title": "Hello Cineva",
  "width": 1280,
  "height": 720,
  "fps": 30,
  "background": "#0b0b12",
  "scenes": [
    {
      "id": "intro",
      "duration": 3,
      "background": { "gradient": ["#101030", "#4360CF"], "angle": 135 },
      "transition": { "type": "fade", "duration": 0.5 },
      "elements": [
        {
          "type": "text", "content": "Hello, World!", "x": "50%", "y": "50%",
          "fontSize": 96, "fontWeight": 800, "color": "#ffffff",
          "animation": [
            { "opacity": [0, 1], "y": ["56%", "50%"], "duration": 1, "easing": "easeOutCubic" }
          ]
        }
      ]
    }
  ],
  "audio": [{ "src": "assets/media/music.mp3", "start": 0, "volume": 0.8, "fadeIn": 1, "fadeOut": 1 }]
}
```

## Composition

| Key | Default | Notes |
|---|---|---|
| `id` | from `title` | slug, file name in `storage/compositions/` |
| `width` × `height` | 1920 × 1080 | even numbers (H.264) |
| `fps` | 30 | 1–120 |
| `background` | `#000000` | CSS color |
| `fonts` | `[]` | `{ family, src }` web fonts, loaded before rendering |
| `scenes` | — | required |
| `audio` | `[]` | `{ src, start, volume, fadeIn, fadeOut, trim }`, `src` relative to `public/`; mixed by FFmpeg on export |
| `narrator` | `{ lang: "id-ID", voice: "", rate: 1, pitch: 1, volume: 1, delay: 0.3 }` | defaults for every scene narration |

## Scene

| Key | Notes |
|---|---|
| `duration` | seconds (required) |
| `background` | CSS color, `{ gradient: [...], angle }`, `{ color }`, `{ image, fit }` |
| `transition` | how the scene enters: `none`, `fade`, `slide-left`, `slide-right`, `slide-up`, `slide-down`, `zoom` + `duration` |
| `elements` | list of elements |
| `narration` | voice-over: `"text"` or `{ text, voice, lang, rate, pitch, volume, delay }` (see below) |

## Elements

Positions accept pixels (`960`) or percentages of the frame (`"50%"`). Elements are centred on `(x, y)` unless `anchor: "top-left"`.

| Type | Properties |
|---|---|
| all | `x`, `y`, `start`, `duration`, `opacity`, `rotation` (deg), `scale`, `scaleX`, `scaleY`, `blur`, `shadow { color, blur, x, y }`, `anchor`, `animation` |
| `text` | `content` (`\n` for new lines), `color`, `fontSize`, `fontFamily`, `fontWeight`, `align`, `lineHeight`, `maxWidth` (wraps), `letterSpacing`, `stroke` |
| `rect` | `width`, `height`, `fill`, `stroke`, `strokeWidth`, `radius` |
| `circle` | `radius`, `fill`, `stroke`, `strokeWidth` |
| `line` | `x`, `y`, `x2`, `y2`, `stroke`, `strokeWidth`, `progress` (0–1) |
| `image` | `src`, `width`, `height`, `fit` (`cover`/`contain`/`fill`), `radius` |

## Animation

An object or a list of objects:

```json
{ "opacity": [0, 1], "scale": [0.8, 1.1, 1], "duration": 1, "delay": 0.2, "easing": "easeOutBack" }
```

- Each animatable property takes `[from, …, to]`; more than two values are evenly spaced keyframes. Colors interpolate.
- `delay` is relative to the element `start`. Before an animation starts the element holds its first value; afterwards its last.
- Easings: `linear`, `easeIn/Out/InOut` + `Quad`, `Cubic`, `Quart`, `Expo`, `Back`, `easeOutElastic`, `easeOutBounce`, `spring` (with `spring: { stiffness, damping, mass }`).
- `loop: true` repeats, `yoyo: true` reverses every other round.
- Animatable: `x y width height opacity rotation scale scaleX scaleY radius blur fill stroke strokeWidth color fontSize x2 y2 progress letterSpacing`.

## Narration

Voice-over, one per scene — written on the **Narrator** page (`/narrator`):

```json
"narrator": { "engine": "edge", "lang": "id-ID", "voice": "id-ID-GadisNeural", "rate": 1, "pitch": 1, "delay": 0.4 },
"scenes": [{ "duration": 4, "narration": "Kopi terbaik dari dataran tinggi Gayo.", "elements": [] }]
```

| Key | Default | Notes |
|---|---|---|
| `engine` | `edge` | `edge` — Microsoft neural voices made by the server with edge-tts (`id-ID-GadisNeural`, `id-ID-ArdiNeural`, `jv-ID-SitiNeural`, `su-ID-TutiNeural`, `ms-MY-YasminNeural`, `en-US-AriaNeural`, …) · `browser` — a browser voice, recorded from the tab |
| `lang` | `id-ID` | language of the voice |
| `voice` | first voice of `lang` | a neural voice name, or a browser voice name (or part of it) |
| `rate`, `pitch` | `1` | speed 0.5–2, pitch 0.5–1.5 |
| `volume` | `1` | mix level 0–1 |
| `delay` | `0.3` | seconds after the scene starts |

Keep the text short enough for the scene (≈ 2.5 words per second). The voice file is stored as `src`, `hash`, `length`, `lead` — do not write these yourself: when the text or the voice changes, the old file is dropped and the scene needs a voice again. AI clients make `edge` voices with the MCP tool `cineva_generate_narration`.
