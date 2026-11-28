# Composition format — `orphic/composition@1`

A video is a list of **scenes** played one after another. Each scene holds **elements** drawn on a canvas, in order (later = on top). Times are in seconds; positions accept pixels (`960`) or percentages of the frame (`"50%"`); elements are centred on `(x, y)` unless `anchor: "top-left"`.

Style is built in layers — use as many as you like:

1. **Theme** — a palette + fonts, referenced with `"$tokens"`.
2. **Styles** — named looks you reuse (`"style": "title"`).
3. **Motion presets** — `in`, `out`, `loop`; text can be split into letters, words or lines with a stagger.
4. **Scene dressing** — animated backgrounds, camera, particles, overlays, transitions.
5. **Keyframe animation** — any property, any easing, for everything else.

The single source of truth is `core/Composition.php` (normalize + validate); the browser engine `src/vessel/orphic.js` reads the same document. AI clients get this description with the MCP tool `orphic_schema`. Everything is deterministic (seeded particles, closed-form motion): frame N is always the same picture in preview and export.

```json
{
  "id": "hello-orphic",
  "format": "landscape", "fps": 30,
  "theme": "midnight",
  "background": "$bg",
  "overlay": { "grain": 0.05, "vignette": 0.45 },
  "styles": {
    "title": { "type": "text", "fontSize": 150, "fontWeight": 800, "letterSpacing": -2 },
    "label": { "type": "text", "fontSize": 34, "color": "$primary", "letterSpacing": 8, "transform": "uppercase" }
  },
  "scenes": [
    {
      "id": "intro",
      "duration": 4,
      "background": { "base": "$bg", "blobs": ["$primary/60", "$accent/50", "$surface"] },
      "camera": { "zoom": [1, 1.06] },
      "elements": [
        { "type": "particles", "mode": "bokeh", "colors": ["$primary", "$accent"], "count": 14 },
        { "style": "label", "content": "Programmatic video", "x": "50%", "y": "36%", "in": { "preset": "fade-up", "delay": 0.2 } },
        { "style": "title", "content": "Hello, World!", "x": "50%", "y": "50%",
          "in": { "preset": "mask-up", "split": "word", "delay": 0.4 }, "out": "fade" },
        { "type": "rect", "x": "50%", "y": "62%", "width": 220, "height": 8, "radius": 4,
          "fill": { "gradient": ["$primary", "$accent"] }, "in": { "preset": "stretch", "delay": 0.9 } }
      ]
    }
  ]
}
```

## Composition

| Key | Default | Notes |
|---|---|---|
| `id` | from `title` | slug, file name in `storage/compositions/` |
| `format` | — | the size by purpose, see [Formats](#formats) — fills `width` × `height` |
| `width` × `height` | from `format`, else 1920 × 1080 | even numbers (H.264) |
| `fps` | 30 | 1–120 |
| `theme` | — | `midnight` · `sunset` · `neon` · `paper` · `ocean` · `mono`, or `{ base, colors: {…}, fonts: {…} }` |
| `background` | `#000000` | CSS color or token (`"$bg"`) |
| `styles` | `{}` | named element styles, see [Styles](#styles) |
| `overlay` | — | film look over every frame, see [Overlay](#overlay) |
| `fonts` | `[]` | Google Fonts by name: `["Bebas Neue", "Inter"]` (or `{ google: "Inter:wght@400;800" }`, or `{ family, src }` files) — see [Fonts](#fonts) |
| `grid` | 12 × 12 | the layout grid over the safe area — see [Layout grid](#layout-grid) |
| `safe` | on | the safe area: `{ x: 0.06, y: 0.08 }` or `false` — see [Safe area](#safe-area) |
| `grade` | — | color grade over every frame — see [Color grading](#color-grading) |
| `lens` | — | lens effects — see [Lens](#lens) |
| `scenes` | — | required |
| `audio` | `[]` | `{ src, start, volume, fadeIn, fadeOut, trim, loop, duck }`, `src` relative to `dist/`, a direct audio URL or `"openverse:<id>"` (links are downloaded into the Music library on save); mixed by FFmpeg on export. `loop` repeats the track until the end; `duck` (0–1) lowers it while a narration voice speaks. Music from the **Music** page also carries `music: true`, `title`, `creator`, `license`, `credit` |
| `narrator` | `{ engine: "edge", lang: "id-ID", … }` | defaults for every voice (scene narrations and timeline voices), see [Narration](#narration) |
| `voices` | `[]` | voice-over on the timeline, at any time — see [Timeline voices](#timeline-voices) |
| `sounds` | `[]` | sound effects on the timeline — see [Sounds](#sounds) |

## Formats

A composition is designed for **one size, chosen at the start** — positions in `%` follow the frame, but sizes in px do not, so a 16:9 layout does not turn into a good 9:16 one by itself. Decide what the video is for first (the Studio's **New** asks, AI clients ask the user), then set `format`:

| `format` | Size | Ratio | For |
|---|---|---|---|
| `landscape` | 1920 × 1080 | 16:9 | YouTube, website, presentation, TV |
| `landscape-4k` | 3840 × 2160 | 16:9 | YouTube 4K, large screens |
| `landscape-hd` | 1280 × 720 | 16:9 | light web video, quick drafts |
| `ultrawide` | 2560 × 1080 | 21:9 | cinematic banner, ultrawide screens |
| `portrait` | 1080 × 1920 | 9:16 | Instagram Reels, TikTok, YouTube Shorts, Stories, WhatsApp status |
| `instagram` | 1080 × 1350 | 4:5 | Instagram / Facebook feed post |
| `square` | 1080 × 1080 | 1:1 | feed post, LinkedIn, X (Twitter), marketplace |
| `pinterest` | 1080 × 1620 | 2:3 | Pinterest pin |

Need two sizes? Make two compositions (`promo-16x9`, `promo-9x16`). Portrait tips: stack things vertically, ~3 words per line, keep ~8 % free at the top and bottom (app buttons).

## Theme

```json
"theme": "neon"
"theme": { "base": "paper", "colors": { "primary": "#0F766E" }, "fonts": { "display": "\"Fraunces\", serif" }, "google": ["Fraunces:wght@700"] }
```

| Theme | bg | primary | accent | Display font |
|---|---|---|---|---|
| `midnight` | `#07070b` | `#5DA6E0` | `#C86DD7` | Poppins |
| `sunset` | `#1a0b1e` | `#FF7A59` | `#FFC857` | Playfair Display |
| `neon` | `#05010d` | `#00F0FF` | `#FF2E88` | Space Grotesk |
| `paper` | `#F5F1E8` | `#1F3A5F` | `#E4572E` | DM Serif Display |
| `ocean` | `#03131f` | `#2EC4B6` | `#5DA6E0` | Montserrat |
| `mono` | `#0a0a0a` | `#FFFFFF` | `#FFD400` | Archivo Black |

**Tokens** — any string value: `$bg`, `$surface`, `$primary`, `$accent`, `$text`, `$muted`, `$display`, `$body`. Add `/NN` for alpha: `"$primary/30"`. Text content is never replaced.

With a theme, text defaults to `$text` in `$body`, or `$display` when `fontWeight` ≥ 700; shapes default to `$primary`. Theme fonts load from Google Fonts (with a system fallback when offline).

## Styles

```json
"styles": { "chip": { "type": "text", "fontSize": 44, "box": { "fill": "$surface" } } },
"elements": [{ "style": "chip", "content": "Rune", "x": "30%", "y": "60%" }]
```

The element wins over its style; `"style": ["chip", "big"]` merges several (later wins).

## Scene templates

The fastest way to a good-looking scene: pick a `template`, fill its fields on the scene, done. The engine lays it out on the grid for the format (landscape, portrait, square) and colours it with the theme; your own `elements` are drawn on top (e.g. a video behind a lower third).

```json
{ "id": "words", "template": "quote", "duration": 5, "text": "Simplicity is the ultimate sophistication.", "author": "Leonardo da Vinci" }
```

| `template` | Fields (* required) |
|---|---|
| `title` | `title`*, `kicker`, `subtitle` |
| `lower-third` | `title`* (name), `subtitle` (role) — over footage |
| `quote` | `text`*, `author` |
| `list` | `items`* (up to 6), `title` |
| `stat` | `value`*, `label`, `prefix`, `suffix`, `decimals`, `from`, `progress` (0–1 ring) |
| `split` | `title`*, `text`, `image` or `video`, `side` (`left`/`right`: where the media goes; portrait stacks it on top) |
| `cta` | `title`*, `subtitle`, `button` |
| `credits` | `lines`*, `title` — rolls up over the scene |
| `caption` | `text`* — a subtitle-like line at the bottom |

The scene keeps everything else: `background`, `transition`, `camera`, `grade`, `lens`, `narration`. See `storage/examples/templates-showcase.json`.

## Layout grid

Instead of guessing pixels, place elements on a **12 × 12 grid laid over the safe area** (`grid: { columns, rows, gap }` on the composition or a scene changes it):

```json
{ "type": "text", "content": "Big idea", "cell": [1, 12, 5, 6], "fontSize": 120 }
{ "type": "image", "src": "assets/media/photo.jpg", "cell": [7, 12, 1, 12], "fit": "cover" }
{ "type": "text", "content": "@yourname", "place": "bottom-right" }
```

- `cell: [colStart, colEnd, rowStart, rowEnd]` (1-based, inclusive). A text is aligned in the cell (`align`, default centre) and wraps at the cell width; shapes and media take the cell size unless they set `width` / `height`.
- `place`: `top-left` `top` `top-right` `left` `center` `right` `bottom-left` `bottom` `bottom-right` — a 3 × 3 position in the safe area (text aligns to its side).
- `cell` / `place` win over `x` / `y`; animations and presets still move the element from there.

## Scene

| Key | Notes |
|---|---|
| `duration` | seconds (required) |
| `template` | a designed scene — see [Scene templates](#scene-templates) |
| `background` | see [Backgrounds](#backgrounds) |
| `camera` | `{ zoom: [1, 1.08], x: [0, -40], y, rotation, easing, shake }` — moves the whole scene over its duration (Ken Burns). Values are a number or `[from, …, to]`; `shake` is an amplitude in px |
| `transition` | how the scene enters: `{ type, duration, easing }` — `none` `fade` `slide-left` `slide-right` `slide-up` `slide-down` `zoom` `zoom-out` `wipe-left` `wipe-right` `wipe-up` `wipe-down` `circle` `blur` `flash` `dip` |
| `overlay` | overrides the composition overlay for this scene |
| `elements` | list of elements |
| `narration` | voice-over: `"text"` or `{ text, voice, lang, rate, pitch, volume, delay }` |

### Backgrounds

| Form | Example |
|---|---|
| color | `"#101010"`, `"$bg"` |
| linear gradient | `{ "gradient": ["#07070b", "#101a33"], "angle": 120, "spin": 6 }` — `spin` rotates it (deg/s) |
| radial gradient | `{ "radial": ["#16224a", "$bg"], "at": ["50%", "40%"], "size": 0.75 }` |
| moving blobs (mesh gradient) | `{ "base": "$bg", "blobs": ["$primary/60", "$accent/50"], "speed": 1, "size": 0.55 }` |
| image | `{ "image": "assets/media/bg.jpg", "fit": "cover" }` |
| + grid / dots | add `"grid": { "size": 80, "color": "$primary/8", "move": [0, -20] }` or `"dots": { "size": 48, "radius": 2 }` |

### Fonts

Any family from [Google Fonts](https://fonts.google.com) works by name — list it in `fonts`, or just use it: every `fontFamily` of a text that is not a local font (Arial, Georgia, system-ui, …) is downloaded with the weights the composition uses.

```json
"fonts": ["Bebas Neue", "Inter"],
"elements": [{ "type": "text", "content": "BIG NEWS", "fontFamily": "Bebas Neue", "fontSize": 180 }]
```

A theme can point its tokens at them: `"theme": { "base": "ocean", "fonts": { "display": "\"Bebas Neue\", sans-serif" } }`. The Studio's **Settings** panel has a *Fonts* field too.

### Safe area

Text stays inside a margin so nothing runs off the frame or under app buttons: **6 % left/right and 8 % top/bottom** (7 % / 10 % in portrait). Inside it a text **wraps at the safe width**, **shrinks** when a single word is still too wide, and is **pulled back inside** when its box crosses the margin (not while its x/y are animated, so slide-ins still work).

- `"safe": { "x": 0.05, "y": 0.1 }` changes the margins, `"safe": false` turns it off; a text with `"safe": false` is left alone.
- The Studio's **▭** button shows the safe area and the centre lines (preview only, never exported).

### Color grading

`grade` on the composition (and per scene) colors every frame, like a LUT:

```json
"grade": "cinema"
"grade": { "preset": "teal-orange", "amount": 0.8, "contrast": 1.2, "temperature": 0.2 }
```

| Preset | Look |
|---|---|
| `cinema` | teal shadows, warm highlights, slight contrast, lifted blacks |
| `teal-orange` | the blockbuster look, stronger |
| `warm` · `cool` | golden / blue cast |
| `noir` | black and white, hard contrast |
| `vintage` | faded, sepia, soft |
| `bleach` | desaturated, contrasty (bleach bypass) |
| `dream` | soft, bright, pink glow |
| `matrix` | green tint |

Keys: `preset`, `amount` (0–1 strength of the preset), `brightness`, `contrast`, `saturation` (1 = unchanged), `hue` (degrees), `sepia`, `grayscale` (0–1), `temperature` and `tint` (−1…1), `fade` (lift the blacks, 0–0.5). A scene's `grade` overrides the composition's (`"none"` switches it off).

### Lens

`lens` on the composition (and per scene) simulates the camera lens:

```json
"lens": { "bloom": 0.3, "leak": 0.3, "aberration": 1.5, "flare": { "x": "72%", "y": "35%", "amount": 0.8, "color": "#ffcf8a" } }
```

| Key | Effect |
|---|---|
| `bloom` | 0–1 — bright parts glow |
| `leak` | 0–1 — warm light leaking in from the edges, drifting slowly |
| `flare` | 0–1 or `{ x, y, amount, color }` — a light source with an anamorphic streak and ghosts |
| `aberration` | px — red / blue fringes |

Order of the finish: scene → lens → grade → overlay (grain, vignette, letterbox).

### Overlay

`{ "grain": 0.06, "vignette": 0.5, "scanlines": 0.15, "letterbox": 0.1, "tint": "rgba(255,120,80,.08)" }` — all optional, 0–1 (letterbox = bar height as a fraction of the frame).

## Elements

Media (`image`, `video`, audio) can be a URL: the Orphic server downloads it once into `dist/assets/media/remote/` and serves it with byte ranges (`/api/media?src=`), so videos seek frame by frame and exports never break on another site's CORS. Videos are drawn **frame-exact** in the export (each frame seeks the video first). With FFmpeg installed, the server makes a light **edit proxy** of each video once (H.264, no taller than the composition, a keyframe every 12 frames) so seeking and preview stay fast; the original file is still used for the video's sound.

| Type | Properties |
|---|---|
| all | `x`, `y` (or `cell` / `place`, see [Layout grid](#layout-grid)), `start`, `duration`, `opacity`, `rotation` (deg), `scale`, `scaleX`, `scaleY`, `blur`, `shadow { color, blur, x, y }`, `glow` (px or `{ blur, color }`), `anchor`, `style`, `in`, `out`, `loop`, `animation` |
| `text` | `content` (`\n` for new lines), `color`, `fontSize`, `fontFamily`, `fontWeight`, `align`, `lineHeight`, `maxWidth` (wraps), `letterSpacing`, `transform` (`uppercase`/`lowercase`), `stroke`, `strokeWidth`, `fill: "none"` (outline only), `box`, `counter` |
| `rect` | `width`, `height`, `fill`, `stroke`, `strokeWidth`, `radius` |
| `circle` | `radius`, `fill`, `stroke`, `strokeWidth`, `progress` (0–1 draws an arc: progress rings) |
| `polygon` | `radius`, `sides` (6), `fill`, `stroke`, `strokeWidth` |
| `star` | `radius`, `points` (5), `innerRadius`, `fill`, `stroke`, `strokeWidth` |
| `line` | `x`, `y`, `x2`, `y2`, `stroke`, `strokeWidth`, `progress` (0–1) |
| `path` | `d` (SVG path data), `width` / `height` (fit), `fill`, `stroke`, `strokeWidth`, `progress` (0–1 draws the stroke on) |
| `image` | `src` (URL, or a path under `dist/`: `assets/media/photo.jpg`), `width`, `height`, `fit` (`cover`/`contain`/`fill`), `radius` |
| `video` | `src` (URL or path), `width`, `height` (default: the frame), `fit`, `radius`, `trim` (seconds into the file), `speed` (0.5 = slow motion), `loop` (repeat the file), `volume` (0 = muted, the default; > 0 mixes its sound into the export) |
| `particles` | `mode` (`float` `snow` `sparkle` `bokeh` `stars`), `count`, `colors` or `fill`, `size` `[min, max]`, `speed`, `seed`, `blend`, `width`/`height` (region around `x`,`y`; default the frame) |

**Paint** — `fill`, `color` and `stroke` take a color, a token, `{ "gradient": [...], "angle": 90 }` (a stop may carry its position like CSS: `["$accent 15%", "$primary 85%"]`) or `{ "radial": [...] }`; gradients are laid over the element.

**Text box** — `"box": { "fill": "$surface", "padding": [40, 22], "radius": 999, "stroke": "$primary/40" }` draws a pill/label behind the text (`"box": "$surface"` for short).

**Counter** — `"counter": { "from": 0, "to": 1250, "duration": 1.5, "delay": 0, "decimals": 0, "prefix": "Rp ", "suffix": "+", "separator": ".", "decimal": ",", "easing": "easeOutCubic" }` replaces `content` with a number counting up.

## Motion presets

```json
"in":   "pop"
"in":   { "preset": "mask-up", "split": "word", "stagger": 0.08, "delay": 0.4, "duration": 0.9, "easing": "easeOutExpo", "amount": 1 }
"out":  "fade"
"loop": { "preset": "float", "delay": 0.2 }
```

| | Presets |
|---|---|
| `in` / `out` | `fade` `fade-up` `fade-down` `fade-left` `fade-right` `pop` `zoom-in` `zoom-out` `blur-in` `rise` `drop` `spin-in` `flip-x` `flip-y` `stretch` `elastic` `mask-up` `mask-down` `mask-left` `mask-right` `wipe` `wipe-left` `wipe-up` `wipe-down` `typewriter` `glitch` |
| `loop` | `float` `bounce` `pulse` `breathe` `spin` `wobble` `sway` `wave` `shake` `flicker` |

- `in` starts at `element.start + delay`. `out` plays the preset backwards and **ends** at the element end (`start + duration`, else the scene end).
- `loop` starts when `in` has finished (+ its own `delay`) and repeats.
- **Text split** (`split`: `letter` · `word` · `line`) animates every piece on its own, `stagger` seconds apart (defaults 0.035 / 0.08 / 0.16). A split `loop` with a `stagger` makes a wave.
- `mask-*` slides the content in from behind an invisible edge (classic kinetic type); `wipe*` reveals it; `typewriter` types it with a caret.
- `amount` scales the travel distance (`2` = twice as far). Presets combine with `animation`.

## Animation

Fine control, an object or a list of objects:

```json
{ "opacity": [0, 1], "scale": [0.8, 1.1, 1], "duration": 1, "delay": 0.2, "easing": "easeOutBack" }
```

- Each animatable property takes `[from, …, to]`; more than two values are evenly spaced keyframes. Colors interpolate.
- `delay` is relative to the element `start`. Before an animation starts the element holds its first value; afterwards its last.
- Easings: `linear`, `easeIn/Out/InOut` + `Sine`, `Quad`, `Cubic`, `Quart`, `Expo`, `Circ`, `Back`, `Elastic`, `Bounce`; `spring` (with `spring: { stiffness, damping, mass }`); `cubic-bezier(a, b, c, d)`; `steps(n)`.
- `loop: true` repeats, `yoyo: true` reverses every other round.
- Animatable: `x y width height opacity rotation scale scaleX scaleY radius blur fill stroke strokeWidth color fontSize x2 y2 progress letterSpacing innerRadius glow`.

## GSAP

[GSAP](https://gsap.com) timelines for motion with several steps — sequences, labels, overlaps, staggers and GSAP's eases. Every timeline is built **paused** and seeked to the frame time, so the export stays frame-exact. GSAP is loaded from the jsDelivr CDN (gsap 3.12.5, needs internet) only when a composition uses `gsap` (the layer is `src/vessel/gsap.js`).

**On an element** — steps on that element, time 0 = the element `start`:

```json
{ "id": "box", "type": "rect", "x": "50%", "y": "50%", "width": 160, "height": 160, "radius": 18, "fill": "$primary",
  "gsap": [
    { "from": { "scale": 0, "rotation": -90 }, "duration": 0.6, "ease": "back.out(1.7)" },
    { "to": { "width": 420, "fill": "$accent" }, "duration": 0.5, "ease": "power2.inOut", "at": "+=0.4" },
    { "to": { "x": "+=120" }, "duration": 0.3, "ease": "power1.inOut", "repeat": 3, "yoyo": true },
    { "to": { "opacity": 0, "scale": 0.6 }, "duration": 0.4, "ease": "power2.in", "at": 3 }
  ] }
```

**On a scene** — steps with a `target` (an element id or a list), time 0 = the scene start: one script for several elements (open box 1, nudge it, close it, then box 2…):

```json
"gsap": [
  { "label": "open", "at": 0.5 },
  { "target": "lid", "to": { "y": "-=140", "rotation": -20 }, "duration": 0.5, "ease": "power3.out", "at": "open" },
  { "target": "gift", "from": { "scale": 0, "opacity": 0 }, "duration": 0.6, "ease": "elastic.out(1, 0.5)", "at": "<0.2" },
  { "target": ["star-1", "star-2", "star-3"], "from": { "opacity": 0, "y": "+=40" }, "duration": 0.4, "stagger": 0.1 },
  { "target": "lid", "to": { "y": "+=140", "rotation": 0 }, "duration": 0.4, "ease": "power2.in", "at": "+=1" }
]
```

| Key | Notes |
|---|---|
| `to` / `from` / `set` | an object of properties; `fromTo: [from, to]` (or `from` + `to` together) |
| `duration` | seconds (GSAP default 0.5) |
| `ease` | GSAP: `none`, `power1`–`power4`, `sine`, `expo`, `circ`, `back`, `elastic`, `bounce` + `.in` / `.out` / `.inOut`, `back.out(1.7)`, `elastic.out(1, 0.4)`, `steps(6)` — or an Orphic easing (`easeOutBack`, `cubic-bezier(…)`) |
| `at` | when: seconds, `"<"` (with the previous step), `"<0.2"`, `"+=0.3"` (after a gap), `"-=0.2"` (overlap), a label, `"label+=0.5"`. Without `at`, a step starts when the previous one ends |
| `label` | names a moment: `{ "label": "open", "at": 1 }` |
| `repeat`, `yoyo`, `repeatDelay` | GSAP repeats (`-1` = until the element / scene ends) |
| `stagger` | seconds between the targets of one step |
| `target` | scene steps only: element id(s) of this scene (give elements an `id`) |

Properties: any element property — numbers, `"60%"` (like the element), relative `"+=100"`, colors for `fill` / `stroke` / `color` (tokens like `"$accent"` work). Start values are the element's own; GSAP wins over `animation` for the same property. Elements made by a scene `template` have ids such as `<scene>-<template>-1`, but only your own elements can be checked by the server — target those.

## Custom code (`html`)

When the built-in elements are not enough — a UI card, a chart, a table, a code block, magazine typography, CSS effects — write the element yourself in HTML, CSS and JS. It stays **frame-exact**: the code runs in a hidden frame of `width` × `height`; for each frame every CSS animation is set to that moment, and the result is drawn on the canvas (the export waits for each exact frame).

```json
{ "type": "html", "id": "price", "x": "50%", "y": "50%", "width": 900, "height": 420, "radius": 24, "in": "fade-up",
  "fonts": ["Space Grotesk"],
  "html": "<div class='card'><small>PRO PLAN</small><h1><span id='n'>0</span>$</h1><p>per month</p></div>",
  "css": ".card{height:100%;padding:48px;border-radius:24px;background:linear-gradient(135deg,#1b2340,#0b0f1e);color:#fff;font-family:'Space Grotesk'} h1{font-size:120px;margin:0;animation:pop .7s cubic-bezier(.2,.8,.2,1) both .3s} @keyframes pop{from{transform:scale(.6);opacity:0}}",
  "js": "orphic.onFrame(t => document.getElementById('n').textContent = Math.min(29, Math.round(t * 20)))" }
```

| Key | Notes |
|---|---|
| `html` | the markup (required) |
| `css` | styles; `@keyframes` / `animation` / `transition` play from the element `start` (time 0) |
| `js` | runs once when the video loads; `orphic.onFrame(t => …)` is called for every frame with `t` = seconds since the element start |
| `width`, `height` | the box (required) — px or `"%"` of the frame |
| `fonts` | Google Fonts used by the code, e.g. `["Space Grotesk"]` (composition `fonts` are added too) |
| `radius` | rounded corners of the box |

Everything else of an element still works on the whole box: `x`, `y`, `cell` / `place`, `in`, `out`, `loop`, `animation`, `gsap`.

Rules: animate with CSS or `element.animate()`, or compute from `t` in `orphic.onFrame` — **never** `setTimeout`, `setInterval`, `requestAnimationFrame` or `Date` (they are not seekable; the server refuses them). `<img>` sources are inlined (URLs and `assets/…` paths work); not supported: `::before` / `::after` content, CSS `background-image` URLs, `<video>` inside the code (put a `video` element under the box instead). The code runs inside the Studio page — treat it like code you paste.

## SVG art (`svg`)

Illustrations, icons and logos as vectors — sharp at any size, recoloured with the theme:

```json
{ "type": "svg", "src": "assets/media/rocket.svg", "x": "50%", "y": "52%", "width": 420, "in": "pop" },
{ "type": "svg", "svg": "<svg viewBox='0 0 24 24'><path d='M12 2 2 22h20z' fill='currentColor'/></svg>", "x": "20%", "y": "30%", "width": 120, "color": "$accent" },
{ "type": "svg", "src": "https://example.com/art.svg", "width": 600, "colors": { "#000000": "$text", "#ff5a5f": "$primary" } }
```

| Key | Notes |
|---|---|
| `src` / `svg` | an `.svg` file (URL or `assets/…`), or the markup itself |
| `width`, `height` | one is enough — the other follows the art |
| `color` | replaces `currentColor` (most icon sets use it) |
| `colors` | `{ "<color in the file>": "<new color or $token>" }` |
| `fill` | one color for everything — a silhouette |
| `fit` | `contain` (default) · `cover` · `fill` |

It moves like any element (`in`, `out`, `loop`, `animation`, `gsap`, `clip`). Animation inside the file (SMIL / CSS) is not played — use the `html` element for animated vectors.

## Clip (`clip`)

See an `image`, `video`, `html`, `svg`, `three` or `rect` through a shape — or inside the letters of a word:

```json
{ "type": "image", "src": "assets/media/face.jpg", "x": "50%", "y": "50%", "width": 600, "height": 600, "clip": "circle" },
{ "type": "video", "src": "…", "width": "100%", "height": "100%", "clip": { "shape": "text", "text": "OCEAN", "fontSize": 360, "fontWeight": 900 } },
{ "type": "image", "src": "…", "width": 800, "height": 800, "clip": { "shape": "star", "points": 5 }, "animation": { "clipSize": [0, 1], "duration": 1.2, "easing": "easeOutBack" } }
```

| Shape | Options |
|---|---|
| `circle` · `ellipse` | — |
| `rounded` | `radius` (default 32) |
| `polygon` | `sides` (regular), or `points: [[x, y], …]` with x / y from 0 to 1 of the box |
| `star` | `points` (default 5), `inner` (0–1, default 0.45) |
| `path` | `d` (SVG path data), `viewBox: [w, h]` (default `[100, 100]`) — fitted into the box |
| `text` | `text`, `fontSize` (default 80 % of the box height), `fontWeight` (900), `fontFamily` (theme display font), `letterSpacing` |

`clipSize` (0 = closed, 1 = full, >1 larger) scales the shape around the centre and can be animated (`animation`, `gsap`) for iris openings and reveals.

## 3D (`three`)

A [Three.js](https://threejs.org) scene drawn frame-exact (r160, loaded from the jsDelivr CDN the first time it is used — needs internet). `setup` is JavaScript that builds the scene once and **returns `t => { … }`**, which places everything for `t` seconds since the element start:

```json
{ "type": "three", "x": "50%", "y": "50%", "width": 1920, "height": 1080, "in": "fade",
  "setup": "const m = new THREE.Mesh(new THREE.TorusKnotGeometry(1, .32, 220, 32), new THREE.MeshStandardMaterial({ color: theme.primary, metalness: .6, roughness: .25 })); scene.add(m); return t => { m.rotation.y = t * .8; m.rotation.x = t * .3; camera.position.z = 6 - t * .2; };" }
```

| Key | Notes |
|---|---|
| `setup` | JS with `THREE`, `scene`, `camera` (perspective, at z = 6), `renderer`, `width`, `height`, `theme` (the theme colors) — returns `t => { … }` (required) |
| `width`, `height` | the 3D canvas (default the whole frame) |
| `fov` | camera field of view (default 45) |
| `lights` | `false` = none; otherwise an ambient and a key light are added |
| `background` | a color, or nothing (transparent: the scene background shows) |

The update must depend on `t` only — no clocks, no `Math.random` (the server refuses them): the export draws frame N again and must get the same picture. The code runs inside the Studio page — treat it like code you paste.

## Tips for a good-looking video

- One theme, tokens everywhere; repeated looks in `styles`.
- Every element gets an `in`; delay them so the eye follows one thing at a time; leave ~1 s of calm at the end of a scene.
- Headlines: `mask-up` split by word, or `fade-up` split by letter. Labels: `typewriter` or `fade`.
- One moving background (blobs or a slow `spin`), a gentle `camera` zoom, particles for depth, `overlay` grain + vignette for a filmic finish.
- Big type (90–160 px at 1080p), at most ~8 words per scene.

## Narration

Voice-over, one per scene — written on the **Voice** page (`/voice`; `/narrator` still works). For a line at an exact time, or one that runs over a scene change, use [Timeline voices](#timeline-voices); both can be used in one video.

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

Keep the text short enough for the scene (≈ 2.5 words per second). The voice file is stored as `src`, `hash`, `length`, `lead` — do not write these yourself: when the text or the voice changes, the old file is dropped and the scene needs a voice again. AI clients make `edge` voices with the MCP tool `orphic_generate_narration`.

## Timeline voices

Voices placed on the timeline instead of inside a scene — the **Voice** lane of the Studio timeline (double-click it to add one, drag to move) and the *On the timeline* list of the Voice page:

```json
"voices": [
  { "id": "hook", "text": "Tiga hal yang jarang orang tahu.", "start": 0.4 },
  { "id": "turn", "text": "Dan yang terakhir paling penting.", "scene": "tips", "start": 1.2 }
]
```

| Key | Default | Notes |
|---|---|---|
| `id` | `voice-N` | unique; names the voice file |
| `text` | — | required |
| `start` | `0` | seconds — from the start of the video, or from the start of `scene` |
| `scene` | — | a scene id: the voice is anchored to it and moves when the scene moves or changes length |
| `engine`, `voice`, `lang`, `rate`, `pitch`, `volume` | from `narrator` | like a scene narration (`delay` is not used: `start` is the exact time) |

The voice may run over the next scene. Files land in `dist/assets/narration/<composition>/voices/`; `src`, `hash`, `length`, `lead` are written like for scene narrations. Music with `duck` is lowered under timeline voices too. Without a file, the Studio preview speaks the text live with a browser voice.

## Sounds

Sound effects on the timeline — the **Sound** page (`/sound`: search free effects on Openverse, kept in `dist/assets/sounds/`) and the **Sound** lane of the Studio timeline:

```json
"sounds": [
  { "id": "whoosh", "src": "assets/sounds/whoosh-1a2b3c4d.mp3", "scene": "intro", "start": 0.2, "volume": 0.8 },
  { "id": "ding", "src": "assets/sounds/ding-5e6f7a8b.mp3", "start": 6.5, "duration": 1, "fadeOut": 0.3 }
]
```

| Key | Default | Notes |
|---|---|---|
| `id` | `sound-N` | unique |
| `src` | — | required: a file under `dist/` (`assets/sounds/…`, `assets/media/…`), a direct audio URL or `"openverse:<id>"` — links are downloaded into the Sound library on save |
| `start` | `0` | seconds — from the start of the video, or from the start of `scene` |
| `scene` | — | anchor to a scene, like timeline voices |
| `volume` | `1` | mix level (above 1 is louder) |
| `trim` | `0` | seconds skipped at the start of the file |
| `duration` | the whole file | cut the sound after this many seconds |
| `fadeIn`, `fadeOut` | — | seconds; `fadeOut` ends at the cut (or the end of the video) |
| `loop`, `duck` | — | like `audio` tracks |

The Sound page also writes `title`, `length` (file length, for the timeline), `license`, `credit` (CC BY: credit the author) and `page`. AI clients use `orphic_search_sounds` and `orphic_add_sound`.
