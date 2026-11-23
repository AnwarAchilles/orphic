# Relic Web Exura

**Forged through Rune. Shaped with Exura.**

A small website built with Rune and the Exura series: ExuraCSS for the look, ExuraJS for the reactive parts, ExuraPHP for the API. Write the page in many small files, and Rune bundles them into one: `dist/index.php`.

![Relic Web Exura](dist/assets/snapshot.jpg)

**[Explore Rune ↗](https://github.com/devneet-id/rune)**
**[Explore Exura ↗](https://github.com/devneet-id/exura)**
**[Explore Reliquary ↗](https://github.com/devneet-id/reliquary)**

---

## The Relics

This repo holds two **relics**: runites sealed as `.rune`, listed in the **[Reliquary](https://github.com/devneet-id/reliquary)**.

| Relic | `.rune` | Carries |
| ----- | ------- | ------- |
| `devneet-id/relic-web-exura/cast` | `cast.rune` | the whole website: the runite `cast`, with `src/` (and its vessel), `dist/assets/`, `exura`, `.gitignore` and this README as shards |
| `devneet-id/relic-web-exura/exura` | `exura.rune` | the runite `exura` only; it fetches the Exura series from the CDN |

### Get the website

**From the void** — a new folder, Rune and one awakening file:

```bash
composer require devneet/rune
```

```php
#!/usr/bin/env php
<?php
require_once __DIR__ . '/vendor/autoload.php';

Rune\Ethereal::awakening();
```

Save it as `cast`, then:

```bash
php cast
```

Answer `y`, and choose `devneet-id/relic-web-exura/cast`.

**Into a runite you already have:**

```bash
php cast reliquary --relic-runite=devneet-id/relic-web-exura/cast
```

**Or clone this repo:**

```bash
git clone https://github.com/devneet-id/relic-web-exura.git
cd relic-web-exura
composer install
php exura setup
php cast start
```

Then open `http://127.0.0.1:8000`.

### Get Exura only

For a website of your own (such as **[relic-web](https://github.com/devneet-id/relic-web)**): save the same awakening file as `exura`, beside your `cast`, then:

```bash
php exura
```

Answer `y`, and choose `devneet-id/relic-web-exura/exura`. Or, from an `exura` runite you already have:

```bash
php exura reliquary --relic-runite=devneet-id/relic-web-exura/exura
```

Then `php exura setup`: Exura lands in your `src/vessel/`, and `php cast build` bundles it.

---

## Made with Rune

This app holds two **runites**, both engraved from the origin runes of **[Rune](https://github.com/devneet-id/rune)**, a lore-driven, modular concept beneath PHP:

| Runite | Job |
| ------ | --- |
| `cast` | builds, serves, stores and ships the website |
| `exura` | installs and removes the Exura series from the CDN |

| Rune | Role in this app |
| ---- | ---------------- |
| Aether | opens and closes the flow |
| Chanter | registers the casts |
| Whisper | speaks to the user and asks |
| Weaver | fills the templates while bundling |
| Crafter | bundles `src/` into `dist/index.php` |
| Forger | fetches, writes, removes and copies files |
| Cipher | gives every bundle its hash |
| Keeper | remembers the shards in `.echoes` |
| Specter | serves and watches beside the flow |

Want to engrave your own? Start from the **[Rune repository](https://github.com/devneet-id/rune)**.

### Requirements

* PHP 8.1+ with `curl` (or `allow_url_fopen`)
* Composer
* Rune 1.20+ *(for the reliquary)*

---

## The Website

```
src/
├── index.head.html   goes into <head>
├── index.html        goes into <body>
├── index.css         becomes <style>
├── index.js          becomes <script>
├── index.php         runs on top, before the page
└── vessel/           every library lives here, bundled first
    ├── exura.css     php exura css
    ├── exura.js      php exura js
    ├── exura.php     php exura php
    └── README.md
dist/
├── index.php         the bundle (php cast build)
└── assets/
    ├── background.jpg
    └── snapshot.jpg
```

* Edit only `src/`. `dist/index.php` is made by `php cast build`.
* Put images and fonts in `dist/assets/`. The page reads them as `assets/...`.
* **The vessel** is `src/vessel/`, the home of every library. `php cast build` takes it per folder, before the page: Exura lands there, and any `name.css`, `name.js`, `name.php` or `name.html` beside it joins the bundle too, no need to list it in `cast`. Images and folders inside stay out.
* **The background** is `dist/assets/background.jpg`. Drop your own image there, no rebuild needed.

| Exura part | In this page |
| ---------- | ------------ |
| ExuraCSS | layout as attributes (`flex`, `size`, `text`, `button`) and dark mode with `body[dark]` |
| ExuraJS | the `<exura-rune>` module: state → effect → render |
| ExuraPHP | the endpoint `GET ?/rune`, answered as JSON |

### Where Exura lives

`php exura setup` asks where to put Exura and remembers it in the runite itself (`const EXURA_DIST`):

| Folder | What happens |
| ------ | ------------ |
| `src/vessel/` *(this repo)* | `php cast build` bundles Exura into `dist/index.php` — one file to ship |
| `dist/exura/` | the files stay apart; link them in `src/index.head.html` |

For `dist/exura/`, add to `src/index.head.html`:

```html
<link rel="stylesheet" href="exura/exura.css">
<script src="exura/exura.js"></script>
```

`src/index.php` requires `exura/exura.php` by itself when Exura is not bundled.

---

## Registered Casts

### cast

| Cast | Description |
| ---- | ----------- |
| `build` | Bundle `src/` into `dist/index.php`. |
| `serve` | Serve `dist/` on `127.0.0.1:8000`. |
| `watch` | Rebuild when `src/` changes. |
| `start` | Build, then serve and watch. |
| `store` | Keep the assets as shards. |
| `ready` | Make `ready/` for production. |

### exura

| Cast | Spells | Description |
| ---- | ------ | ----------- |
| `setup` | `--dist` `--tags` `--install` | Set where and which version, then install. |
| `css` | `--install` `--remove` `--tags` `--part=clip` | Install or remove `exura.css` (or `exura-clip.css`). |
| `js` | `--install` `--remove` `--tags` | Install or remove `exura.js`. |
| `php` | `--install` `--remove` `--tags` | Install or remove `exura.php`. |

* `--tags` is a tag (`1.1.0`) or a branch (`1.x`, the latest of 1.x). Without it, `EXURA_TAGS` is used.
* `css`, `js` and `php` install by default; `--remove` deletes the file.

---

## Try it

Run every command inside this folder.

**The main screens** — every cast with its echo:

```bash
php cast
php exura
```

**Exura** — install the series:

```bash
php exura setup                                        # asks: where? install now?
php exura setup --dist=src/vessel/ --tags=1.1.0 --install
```

**Exura, one by one:**

```bash
php exura css                                          # install exura.css
php exura css --part=clip                              # install exura-clip.css (emoji icons)
php exura js --tags=1.x                                # the latest of 1.x
php exura php --remove                                 # remove exura.php
```

**Build** — many files become one:

```bash
php cast build
```

**Develop** — `serve` and `watch` run until **Ctrl+C**:

```bash
php cast serve                                         # http://127.0.0.1:8000
php cast watch                                         # rebuild on every change in src/
php cast start                                         # build, then serve & watch in their own windows
```

**The API** — ExuraPHP answers inside the same file:

```bash
curl "http://127.0.0.1:8000/?/rune"
```

**Ship** — a folder you can upload to any PHP host:

```bash
php cast ready                                         # build + store, then copy into ready/
```

**Share** — every runite seals its own relic:

```bash
php cast store
php cast reliquary --runite-relic                      # cast  -> cast.rune  (the website)
php exura reliquary --runite-relic                     # exura -> exura.rune (Exura only)
```

**Built-in casts of Rune** — every runite carries them: `grimoire`, `reliquary` and `sentinel`.

---

## What you learn

| Runite · Cast | Lesson |
| ------------- | ------ |
| `cast build` | Crafter: item, seed, shard, spark · Forger: scan the vessel per folder |
| `cast serve`, `watch`, `start` | Specter: a dev server, an observer, casts beside the flow |
| `cast store`, `ready` | Keeper shards, Forger copies |
| `exura setup` | Whisper asks; a runite rewrites its own settings |
| `exura css`, `js`, `php` | Forger: fetch, write and remove files |
| two relics | one repo, two runites, each sealed on its own |

**A website is many files, Rune makes it one, Exura gives it shape.**

---

## References

* [Rune](https://github.com/devneet-id/rune) — Application foundation and tooling.
* [Rune Lore](https://github.com/devneet-id/rune-lore) — The full documentation, from the void to the beyond.
* [Reliquary](https://github.com/devneet-id/reliquary) — The relics of Rune.
* [ExuraCSS](https://github.com/devneet-id/exuracss) — Styling framework.
* [ExuraJS](https://github.com/devneet-id/exurajs) — JavaScript framework.
* [ExuraPHP](https://github.com/devneet-id/exuraphp) — PHP framework.

---

**Built to create. Designed to evolve.**

**DEVNEET ©**
