# Vessel

**Every library of this website lives here: Exura first.**

The vessel is a folder of libraries, carried by the runite into the page. `php cast build` takes it per folder, before the page: every `.html`, `.css`, `.js` and `.php` here joins `dist/index.php`, no need to list it in `cast`.

| File | From |
| ---- | ---- |
| `exura.css` | `php exura css` |
| `exura.js` | `php exura js` |
| `exura.php` | `php exura php` |

`php exura setup` fetches all three here (`EXURA_DIST = 'src/vessel/'`). Another library goes beside them, named after itself: `name.css`, `name.js`, `name.php`.

| File | Goes into |
| ---- | --------- |
| `*.head.html` | `<head>` |
| `*.html` | `<body>`, before `src/index.html` |
| `*.css` | `<style>`, before `src/index.css` |
| `*.js` | `<script>`, before `src/index.js` |
| `*.php` | on top, before `src/index.php` |

Other files (images, this README) stay out of the bundle, but still travel with the relic as shards.
