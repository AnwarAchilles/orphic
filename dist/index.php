<?php
/* RUNE 1.21.142 | Created By @anwarachilles */
/**
 * Front door of the bundle (dist/index.php), run before the page:
 *   /api/...   → dist/api.php (ExuraPHP, built from src/api.php)
 *   files      → served as they are (dist/assets/...)
 *   anything   → the page; ExuraJS shows the Studio, Narrator or Music by the path
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/') || str_starts_with(ltrim($_SERVER['QUERY_STRING'] ?? '', '/'), 'api/')) {
  require __DIR__ . '/api.php';
  return;
}

if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
  return false; // let the built-in server send the static file
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="dark">
<meta name="description" content="Cineva — programmatic video: write a composition, preview it, export it.">
<title>Cineva</title>
  <style>
/* RUNE 1.11 | Created By @anwarachilles */
/* 
 * E X U R A - 1.1.0
 * 
 * created by | Anwar Achilles
 * normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css
 * 
 * */
:root {
  --version: 1.1.0;
  --font-used: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
  --font-code: Consolas, Monaco, 'Andale Mono', monospace;
  --color-default: #8E93A6;
  --color-default-1: rgba(142, 147, 166, 0.1);
  --color-default-2: rgba(142, 147, 166, 0.2);
  --color-default-3: rgba(142, 147, 166, 0.3);
  --color-default-4: rgba(142, 147, 166, 0.4);
  --color-default-5: rgba(142, 147, 166, 0.5);
  --color-default-6: rgba(142, 147, 166, 0.6);
  --color-default-7: rgba(142, 147, 166, 0.7);
  --color-default-8: rgba(142, 147, 166, 0.8);
  --color-default-9: rgba(142, 147, 166, 0.9);
  --color-default-10: rgba(142, 147, 166, 1);
  --color-primary: #4360CF;
  --color-primary-1: rgba(67, 96, 207, 0.1);
  --color-primary-2: rgba(67, 96, 207, 0.2);
  --color-primary-3: rgba(67, 96, 207, 0.3);
  --color-primary-4: rgba(67, 96, 207, 0.4);
  --color-primary-5: rgba(67, 96, 207, 0.5);
  --color-primary-6: rgba(67, 96, 207, 0.6);
  --color-primary-7: rgba(67, 96, 207, 0.7);
  --color-primary-8: rgba(67, 96, 207, 0.8);
  --color-primary-9: rgba(67, 96, 207, 0.9);
  --color-primary-10: rgba(67, 96, 207, 1);
  --color-secondary: #26272A;
  --color-secondary-1: rgba(38, 39, 42, 0.1);
  --color-secondary-2: rgba(38, 39, 42, 0.2);
  --color-secondary-3: rgba(38, 39, 42, 0.3);
  --color-secondary-4: rgba(38, 39, 42, 0.4);
  --color-secondary-5: rgba(38, 39, 42, 0.5);
  --color-secondary-6: rgba(38, 39, 42, 0.6);
  --color-secondary-7: rgba(38, 39, 42, 0.7);
  --color-secondary-8: rgba(38, 39, 42, 0.8);
  --color-secondary-9: rgba(38, 39, 42, 0.9);
  --color-secondary-10: rgba(38, 39, 42, 1);
  --color-dark: #171719;
  --color-dark-1: rgba(23, 23, 25, 0.1);
  --color-dark-2: rgba(23, 23, 25, 0.2);
  --color-dark-3: rgba(23, 23, 25, 0.3);
  --color-dark-4: rgba(23, 23, 25, 0.4);
  --color-dark-5: rgba(23, 23, 25, 0.5);
  --color-dark-6: rgba(23, 23, 25, 0.6);
  --color-dark-7: rgba(23, 23, 25, 0.7);
  --color-dark-8: rgba(23, 23, 25, 0.8);
  --color-dark-9: rgba(23, 23, 25, 0.9);
  --color-dark-10: rgba(23, 23, 25, 1);
  --color-light: #f5f5f5;
  --color-light-1: rgba(245, 245, 245, 0.1);
  --color-light-2: rgba(245, 245, 245, 0.2);
  --color-light-3: rgba(245, 245, 245, 0.3);
  --color-light-4: rgba(245, 245, 245, 0.4);
  --color-light-5: rgba(245, 245, 245, 0.5);
  --color-light-6: rgba(245, 245, 245, 0.6);
  --color-light-7: rgba(245, 245, 245, 0.7);
  --color-light-8: rgba(245, 245, 245, 0.8);
  --color-light-9: rgba(245, 245, 245, 0.9);
  --color-light-10: rgba(245, 245, 245, 1);
  --color-white: #FBFBFE;
  --color-white-1: rgba(251, 251, 254, 0.1);
  --color-white-2: rgba(251, 251, 254, 0.2);
  --color-white-3: rgba(251, 251, 254, 0.3);
  --color-white-4: rgba(251, 251, 254, 0.4);
  --color-white-5: rgba(251, 251, 254, 0.5);
  --color-white-6: rgba(251, 251, 254, 0.6);
  --color-white-7: rgba(251, 251, 254, 0.7);
  --color-white-8: rgba(251, 251, 254, 0.8);
  --color-white-9: rgba(251, 251, 254, 0.9);
  --color-white-10: rgba(251, 251, 254, 1);
  --color-black: #090909;
  --color-black-1: rgba(9, 9, 9, 0.1);
  --color-black-2: rgba(9, 9, 9, 0.2);
  --color-black-3: rgba(9, 9, 9, 0.3);
  --color-black-4: rgba(9, 9, 9, 0.4);
  --color-black-5: rgba(9, 9, 9, 0.5);
  --color-black-6: rgba(9, 9, 9, 0.6);
  --color-black-7: rgba(9, 9, 9, 0.7);
  --color-black-8: rgba(9, 9, 9, 0.8);
  --color-black-9: rgba(9, 9, 9, 0.9);
  --color-black-10: rgba(9, 9, 9, 1);
  --text-body: 1rem;
  --text-h1: 2.75rem;
  --text-h2: 2.25rem;
  --text-h3: 1.75rem;
  --text-h4: 1.50rem;
  --text-h5: 1.25rem;
  --text-h6: 1rem;
  --text-small: .75rem;
  --size-wh-1-2: 50%;
  --size-wh-1-3: 33.333333%;
  --size-wh-2-3: 66.666667%;
  --size-wh-1-4: 25%;
  --size-wh-2-4: 50%;
  --size-wh-3-4: 75%;
  --size-wh-1-5: 20%;
  --size-wh-2-5: 40%;
  --size-wh-3-5: 60%;
  --size-wh-4-5: 80%;
  --size-wh-1-6: 16.666667%;
  --size-wh-5-6: 83.333333%;
  --size-wh-1-8: 12.5%;
  --size-wh-2-8: 25%;
  --size-wh-3-8: 37.5%;
  --size-wh-4-8: 50%;
  --size-wh-5-8: 62.5%;
  --size-wh-6-8: 75%;
  --size-wh-7-8: 87.5%;
  --size-wh-1-10: 10%;
  --size-wh-2-10: 20%;
  --size-wh-3-10: 30%;
  --size-wh-4-10: 40%;
  --size-wh-5-10: 50%;
  --size-wh-6-10: 60%;
  --size-wh-7-10: 70%;
  --size-wh-8-10: 80%;
  --size-wh-9-10: 90%;
  --size-wh-1-12: 8.333333%;
  --size-wh-2-12: 16.666667%;
  --size-wh-3-12: 25%;
  --size-wh-4-12: 33.333333%;
  --size-wh-5-12: 41.666667%;
  --size-wh-6-12: 50%;
  --size-wh-7-12: 58.333333%;
  --size-wh-8-12: 66.666667%;
  --size-wh-9-12: 75%;
  --size-wh-10-12: 83.333333%;
  --size-wh-11-12: 91.666667%;
  --size-wh-auto: auto;
  --size-wh-min: min-content;
  --size-wh-max: max-content;
  --size-wh-fit: fit-content;
  --size-wh-full: 100%;
  --size-pm-0: 0;
  --size-pm-0-5: 0.25rem;
  --size-pm-1: 0.5rem;
  --size-pm-1-5: 0.75rem;
  --size-pm-2: 1rem;
  --size-pm-2-5: 1.25rem;
  --size-pm-3: 1.5rem;
  --size-pm-4: 1.75rem;
  --size-pm-5: 2rem;
  --size-pm-6: 2.25rem;
  --size-pm-7: 2.5rem;
  --size-pm-8: 2.75rem;
  --size-pm-9: 3rem;
  --size-pm-10: 3.25rem;
  --size-pm-auto: auto;
  /* fixed text on colored surfaces (never reversed) */
  --color-fixed-light: #f5f5f5;
  --color-fixed-dark: #171719;
  --color-fixed-white: #FBFBFE;
  --color-fixed-black: #090909;
}
/* dark mode = reversal: light <-> dark, white <-> black (with shades).
 * Works on <body dark> or any element; [light] brings the normal pairs back inside it. */
[dark] {
  --color-light: #171719;
  --color-light-1: rgba(23, 23, 25, 0.1);
  --color-light-2: rgba(23, 23, 25, 0.2);
  --color-light-3: rgba(23, 23, 25, 0.3);
  --color-light-4: rgba(23, 23, 25, 0.4);
  --color-light-5: rgba(23, 23, 25, 0.5);
  --color-light-6: rgba(23, 23, 25, 0.6);
  --color-light-7: rgba(23, 23, 25, 0.7);
  --color-light-8: rgba(23, 23, 25, 0.8);
  --color-light-9: rgba(23, 23, 25, 0.9);
  --color-light-10: rgba(23, 23, 25, 1);
  --color-dark: #f5f5f5;
  --color-dark-1: rgba(245, 245, 245, 0.1);
  --color-dark-2: rgba(245, 245, 245, 0.2);
  --color-dark-3: rgba(245, 245, 245, 0.3);
  --color-dark-4: rgba(245, 245, 245, 0.4);
  --color-dark-5: rgba(245, 245, 245, 0.5);
  --color-dark-6: rgba(245, 245, 245, 0.6);
  --color-dark-7: rgba(245, 245, 245, 0.7);
  --color-dark-8: rgba(245, 245, 245, 0.8);
  --color-dark-9: rgba(245, 245, 245, 0.9);
  --color-dark-10: rgba(245, 245, 245, 1);
  --color-white: #090909;
  --color-white-1: rgba(9, 9, 9, 0.1);
  --color-white-2: rgba(9, 9, 9, 0.2);
  --color-white-3: rgba(9, 9, 9, 0.3);
  --color-white-4: rgba(9, 9, 9, 0.4);
  --color-white-5: rgba(9, 9, 9, 0.5);
  --color-white-6: rgba(9, 9, 9, 0.6);
  --color-white-7: rgba(9, 9, 9, 0.7);
  --color-white-8: rgba(9, 9, 9, 0.8);
  --color-white-9: rgba(9, 9, 9, 0.9);
  --color-white-10: rgba(9, 9, 9, 1);
  --color-black: #FBFBFE;
  --color-black-1: rgba(251, 251, 254, 0.1);
  --color-black-2: rgba(251, 251, 254, 0.2);
  --color-black-3: rgba(251, 251, 254, 0.3);
  --color-black-4: rgba(251, 251, 254, 0.4);
  --color-black-5: rgba(251, 251, 254, 0.5);
  --color-black-6: rgba(251, 251, 254, 0.6);
  --color-black-7: rgba(251, 251, 254, 0.7);
  --color-black-8: rgba(251, 251, 254, 0.8);
  --color-black-9: rgba(251, 251, 254, 0.9);
  --color-black-10: rgba(251, 251, 254, 1);
}
[light] {
  --color-light: #f5f5f5;
  --color-light-1: rgba(245, 245, 245, 0.1);
  --color-light-2: rgba(245, 245, 245, 0.2);
  --color-light-3: rgba(245, 245, 245, 0.3);
  --color-light-4: rgba(245, 245, 245, 0.4);
  --color-light-5: rgba(245, 245, 245, 0.5);
  --color-light-6: rgba(245, 245, 245, 0.6);
  --color-light-7: rgba(245, 245, 245, 0.7);
  --color-light-8: rgba(245, 245, 245, 0.8);
  --color-light-9: rgba(245, 245, 245, 0.9);
  --color-light-10: rgba(245, 245, 245, 1);
  --color-dark: #171719;
  --color-dark-1: rgba(23, 23, 25, 0.1);
  --color-dark-2: rgba(23, 23, 25, 0.2);
  --color-dark-3: rgba(23, 23, 25, 0.3);
  --color-dark-4: rgba(23, 23, 25, 0.4);
  --color-dark-5: rgba(23, 23, 25, 0.5);
  --color-dark-6: rgba(23, 23, 25, 0.6);
  --color-dark-7: rgba(23, 23, 25, 0.7);
  --color-dark-8: rgba(23, 23, 25, 0.8);
  --color-dark-9: rgba(23, 23, 25, 0.9);
  --color-dark-10: rgba(23, 23, 25, 1);
  --color-white: #FBFBFE;
  --color-white-1: rgba(251, 251, 254, 0.1);
  --color-white-2: rgba(251, 251, 254, 0.2);
  --color-white-3: rgba(251, 251, 254, 0.3);
  --color-white-4: rgba(251, 251, 254, 0.4);
  --color-white-5: rgba(251, 251, 254, 0.5);
  --color-white-6: rgba(251, 251, 254, 0.6);
  --color-white-7: rgba(251, 251, 254, 0.7);
  --color-white-8: rgba(251, 251, 254, 0.8);
  --color-white-9: rgba(251, 251, 254, 0.9);
  --color-white-10: rgba(251, 251, 254, 1);
  --color-black: #090909;
  --color-black-1: rgba(9, 9, 9, 0.1);
  --color-black-2: rgba(9, 9, 9, 0.2);
  --color-black-3: rgba(9, 9, 9, 0.3);
  --color-black-4: rgba(9, 9, 9, 0.4);
  --color-black-5: rgba(9, 9, 9, 0.5);
  --color-black-6: rgba(9, 9, 9, 0.6);
  --color-black-7: rgba(9, 9, 9, 0.7);
  --color-black-8: rgba(9, 9, 9, 0.8);
  --color-black-9: rgba(9, 9, 9, 0.9);
  --color-black-10: rgba(9, 9, 9, 1);
}
/* Document
   ========================================================================== */
/**
 * 1. Correct the line height in all browsers.
 * 2. Prevent adjustments of font size after orientation changes in iOS.
 */
 html {
  line-height: 1.15; /* 1 */
  -webkit-text-size-adjust: 100%; /* 2 */
}
/* Sections
   ========================================================================== */
/**
 * Remove the margin in all browsers.
 */
body {
  margin: 0;
}
/**
 * Render the `main` element consistently in IE.
 */
main {
  display: block;
}
/**
 * Correct the font size and margin on `h1` elements within `section` and
 * `article` contexts in Chrome, Firefox, and Safari.
 */
h1 {
  font-size: 2em;
  margin: 0.67em 0;
}
/* Grouping content
   ========================================================================== */
/**
 * 1. Add the correct box sizing in Firefox.
 * 2. Show the overflow in Edge and IE.
 */
hr {
  box-sizing: content-box; /* 1 */
  height: 0; /* 1 */
  overflow: visible; /* 2 */
}
/**
 * 1. Correct the inheritance and scaling of font size in all browsers.
 * 2. Correct the odd `em` font sizing in all browsers.
 */
pre {
  font-family: monospace, monospace; /* 1 */
  font-size: 1em; /* 2 */
}
/* Text-level semantics
   ========================================================================== */
/**
 * Remove the gray background on active links in IE 10.
 */
a {
  background-color: transparent;
}
/**
 * 1. Remove the bottom border in Chrome 57-
 * 2. Add the correct text decoration in Chrome, Edge, IE, Opera, and Safari.
 */
abbr[title] {
  border-bottom: none; /* 1 */
  text-decoration: underline; /* 2 */
  text-decoration: underline dotted; /* 2 */
}
/**
 * Add the correct font weight in Chrome, Edge, and Safari.
 */
b,
strong {
  font-weight: bolder;
}
/**
 * 1. Correct the inheritance and scaling of font size in all browsers.
 * 2. Correct the odd `em` font sizing in all browsers.
 */
code,
kbd,
samp {
  font-family: monospace, monospace; /* 1 */
  font-size: 1em; /* 2 */
}
/**
 * Add the correct font size in all browsers.
 */
small {
  font-size: 80%;
}
/**
 * Prevent `sub` and `sup` elements from affecting the line height in
 * all browsers.
 */
sub,
sup {
  font-size: 75%;
  line-height: 0;
  position: relative;
  vertical-align: baseline;
}
sub {
  bottom: -0.25em;
}
sup {
  top: -0.5em;
}
/* Embedded content
   ========================================================================== */
/**
 * Remove the border on images inside links in IE 10.
 */
img {
  border-style: none;
}
/* Forms
   ========================================================================== */
/**
 * 1. Change the font styles in all browsers.
 * 2. Remove the margin in Firefox and Safari.
 */
button,
input,
optgroup,
select,
textarea {
  font-family: inherit; /* 1 */
  font-size: 100%; /* 1 */
  line-height: 1.15; /* 1 */
  margin: 0; /* 2 */
}
/**
 * Show the overflow in IE.
 * 1. Show the overflow in Edge.
 */
button,
input { /* 1 */
  overflow: visible;
}
/**
 * Remove the inheritance of text transform in Edge, Firefox, and IE.
 * 1. Remove the inheritance of text transform in Firefox.
 */
button,
select { /* 1 */
  text-transform: none;
}
/**
 * Correct the inability to style clickable types in iOS and Safari.
 */
button,
[type="button"],
[type="reset"],
[type="submit"] {
  -webkit-appearance: button;
}
/**
 * Remove the inner border and padding in Firefox.
 */
button::-moz-focus-inner,
[type="button"]::-moz-focus-inner,
[type="reset"]::-moz-focus-inner,
[type="submit"]::-moz-focus-inner {
  border-style: none;
  padding: 0;
}
/**
 * Restore the focus styles unset by the previous rule.
 */
button:-moz-focusring,
[type="button"]:-moz-focusring,
[type="reset"]:-moz-focusring,
[type="submit"]:-moz-focusring {
  outline: 1px dotted ButtonText;
}
/**
 * Correct the padding in Firefox.
 */
fieldset {
  padding: 0.35em 0.75em 0.625em;
}
/**
 * 1. Correct the text wrapping in Edge and IE.
 * 2. Correct the color inheritance from `fieldset` elements in IE.
 * 3. Remove the padding so developers are not caught out when they zero out
 *    `fieldset` elements in all browsers.
 */
legend {
  box-sizing: border-box; /* 1 */
  color: inherit; /* 2 */
  display: table; /* 1 */
  max-width: 100%; /* 1 */
  padding: 0; /* 3 */
  white-space: normal; /* 1 */
}
/**
 * Add the correct vertical alignment in Chrome, Firefox, and Opera.
 */
progress {
  vertical-align: baseline;
}
/**
 * Remove the default vertical scrollbar in IE 10+.
 */
textarea {
  overflow: auto;
}
/**
 * 1. Add the correct box sizing in IE 10.
 * 2. Remove the padding in IE 10.
 */
[type="checkbox"],
[type="radio"] {
  box-sizing: border-box; /* 1 */
  padding: 0; /* 2 */
}
/**
 * Correct the cursor style of increment and decrement buttons in Chrome.
 */
[type="number"]::-webkit-inner-spin-button,
[type="number"]::-webkit-outer-spin-button {
  height: auto;
}
/**
 * 1. Correct the odd appearance in Chrome and Safari.
 * 2. Correct the outline style in Safari.
 */
[type="search"] {
  -webkit-appearance: textfield; /* 1 */
  outline-offset: -2px; /* 2 */
}
/**
 * Remove the inner padding in Chrome and Safari on macOS.
 */
[type="search"]::-webkit-search-decoration {
  -webkit-appearance: none;
}
/**
 * 1. Correct the inability to style clickable types in iOS and Safari.
 * 2. Change font properties to `inherit` in Safari.
 */
::-webkit-file-upload-button {
  -webkit-appearance: button; /* 1 */
  font: inherit; /* 2 */
}
/* Interactive
   ========================================================================== */
/*
 * Add the correct display in Edge, IE 10+, and Firefox.
 */
details {
  display: block;
}
/*
 * Add the correct display in all browsers.
 */
summary {
  display: list-item;
}
/* Misc
   ========================================================================== */
/**
 * Add the correct display in IE 10+.
 */
template {
  display: none;
}
/**
 * Add the correct display in IE 10.
 */
[hidden] {
  display: none;
}
/* BASE ///////// */
html {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
}
* {
  color: inherit;
  box-sizing: border-box;
  transition: all .05s ease-in-out;
  overflow: visible;
}
body {
  margin: 0;
  padding: 0;
  font-family: var(--font-used);
  color: var(--color-dark);
  background-color: var(--color-white);
}
/* reversal scopes paint themselves with the (swapped) pair */
[dark],
[light] {
  color: var(--color-dark);
  background-color: var(--color-white);
}
h1,h2,h3,h4,h5,h6 {
  margin: 0;
  font-weight: 500;
  margin-bottom: var(--size-pm-1-5);
}
h1 { font-size: var(--text-h1); }
h2 { font-size: var(--text-h2); }
h3 { font-size: var(--text-h3); }
h4 { font-size: var(--text-h4); }
h5 { font-size: var(--text-h5); }
h6 { font-size: var(--text-h6); }
p {
  margin: 0;
  font-weight: 400;
  margin-bottom: var(--size-pm-1);
}
hr {
  border: 0;
  border-top: 1px solid var(--color-dark-2);
}
fieldset {
  width: fit-content;
  border: 1px solid var(--color-default-2);
  padding: var(--size-pm-1) var(--size-pm-2-5);
  box-sizing: border-box;
}
fieldset > legend {
  color: var(--color-default);
  letter-spacing: .04rem;
  padding: var(--size-pm-0-5);
}
a {
  color: var(--color-primary);
  text-decoration: none;
}
a:hover {
  text-decoration: underline;
}
u, ins, s, del {
  text-decoration-color: #dc3b3b;
  text-decoration-thickness: 2px;
}
s, del {
  color: var(--color-default);
}
strong, em {
  color: #dc3b3b;
}
q {
  display: inline;
  color: var(--color-default);
  font-style: italic;
  quotes: "\201C" "\201D" "\2018" "\2019";
}
q:before {
  content: open-quote;
}
q:after {
  content: close-quote;
}

abbr {
  border-bottom: 1px dotted;
  cursor: help;
}
abbr[title]::after {
  content: " (" attr(title) ")";
  font-size: var(--text-small);
  color: var(--color-default);
}
address {
  font-style: italic;
  margin: 0;
  padding: 0;
}
address p {
  margin: 0;
  padding: 0;
}
address a {
  color: var(--color-primary);
  text-decoration: none;
}
address a:hover {
  text-decoration: underline;
}
cite {
  font-style: italic;
  color: var(--color-default);
}
cite::before {
  content: "\2014";
}
blockquote {
  position: relative;
  font-style: italic;
  color: var(--color-default);
  margin: 0;
  padding-top: 5px;
  padding-bottom: 5px;
  padding-left: 20px;
  /* background-color: var(--color-default-1); */
}
blockquote:before {
  content: "";
  position: absolute;
  top: 50%;
  left: 0;
  width: 6px;
  height: 100%;
  background-color: var(--color-default-3);
  transform: translateY(-50%);
}

ul, ol {
  padding-left: var(--size-pm-3);
}
ul li, ol li {
  margin-bottom: var(--size-pm-1);
}
ol[type] li::marker,
ul[type] li::marker {
  color: var(--color-default);
}
small {
  font-size: var(--text-small);
}
code {
  font-family: var(--font-code);
  font-size: 14px;
  color: #df2163;
}
kbd {
  display: inline-block;
  padding: 3px 5px;
  font-size: 12px;
  line-height: 1.4;
  color: var(--color-dark);
  background-color: var(--color-light);
  border: 1px solid var(--color-default-5);
  border-radius: 3px;
  box-shadow: inset 0 -2px 0 var(--color-dark);
}
samp {
  font-family: var(--font-code);
  font-size: 14px;
  background-color: var(--color-default-1);
  padding: 2px 4px;
  border: 1px solid var(--color-default-5);
  border-radius: 3px;
}
var {
  font-style: italic;
}
mark {
  background-color: rgba(255, 250, 96, 0.3);
}
dd {
  margin-inline-start: var(--size-pm-1);
  margin-bottom: var(--size-pm-2);
}
button, [button] {
  letter-spacing: .01rem;
  border: 0;
  padding: var(--size-pm-1) var(--size-pm-2);
  font-weight: 500;
  cursor: pointer;
  margin-bottom: .3rem;
  color: inherit;
  background-color: var(--color-default-3);
  box-shadow: 0 1px 2px rgba(0, 0, 0, .10);
  transition: box-shadow .15s ease;
}
button:hover, button:focus,
[button]:hover, [button]:focus {
  box-shadow: 0 2px 4px rgba(0, 0, 0, .14);
}
/* Link button */
a[button] {
  text-decoration: none;
}
a[button=""] {
  color: var(--color-primary);
  background-color: transparent;
  box-shadow: none;
}
/* Sizes */
[button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
[button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
/* Unstyled button */
[button~="none"] {
  padding: 0;
  background: transparent;
  box-shadow: none;
  transition: none;
}
[button~="none"]:hover,
[button~="none"]:focus {
  box-shadow: none;
}
/* Color variants
 * light/white get dark text, dark/black light text — both follow dark-mode reversal;
 * every other color keeps a fixed white text. */
[button~="default"] {
  background-color: var(--color-default);
  color: var(--color-fixed-white);
  box-shadow: 0 1px 3px var(--color-default-3);
}
[button~="default"]:hover,
[button~="default"]:focus {
  box-shadow: 0 3px 5px var(--color-default-3);
}
[button~="primary"] {
  background-color: var(--color-primary);
  color: var(--color-fixed-white);
  box-shadow: 0 1px 3px var(--color-primary-3);
}
[button~="primary"]:hover,
[button~="primary"]:focus {
  box-shadow: 0 3px 5px var(--color-primary-3);
}
[button~="secondary"] {
  background-color: var(--color-secondary);
  color: var(--color-fixed-white);
  box-shadow: 0 1px 3px var(--color-secondary-3);
}
[button~="secondary"]:hover,
[button~="secondary"]:focus {
  box-shadow: 0 3px 5px var(--color-secondary-3);
}
[button~="dark"] {
  background-color: var(--color-dark);
  color: var(--color-white);
  box-shadow: 0 1px 3px var(--color-dark-3);
}
[button~="dark"]:hover,
[button~="dark"]:focus {
  box-shadow: 0 3px 5px var(--color-dark-3);
}
[button~="light"] {
  background-color: var(--color-light);
  color: var(--color-black);
  box-shadow: 0 1px 3px var(--color-light-3);
}
[button~="light"]:hover,
[button~="light"]:focus {
  box-shadow: 0 3px 5px var(--color-light-3);
}
[button~="white"] {
  background-color: var(--color-white);
  color: var(--color-black);
  box-shadow: 0 1px 3px var(--color-white-3);
}
[button~="white"]:hover,
[button~="white"]:focus {
  box-shadow: 0 3px 5px var(--color-white-3);
}
[button~="black"] {
  background-color: var(--color-black);
  color: var(--color-white);
  box-shadow: 0 1px 3px var(--color-black-3);
}
[button~="black"]:hover,
[button~="black"]:focus {
  box-shadow: 0 3px 5px var(--color-black-3);
}

@media (min-width: 640px) {
  [sm\:button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
  [sm\:button~="md"] { padding: var(--size-pm-1) var(--size-pm-2); font-size: inherit; }
  [sm\:button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
  [sm\:button~="default"] { background-color: var(--color-default); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-default-3); }
  [sm\:button~="primary"] { background-color: var(--color-primary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-primary-3); }
  [sm\:button~="secondary"] { background-color: var(--color-secondary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-secondary-3); }
  [sm\:button~="dark"] { background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 1px 3px var(--color-dark-3); }
  [sm\:button~="light"] { background-color: var(--color-light); color: var(--color-black); box-shadow: 0 1px 3px var(--color-light-3); }
  [sm\:button~="white"] { background-color: var(--color-white); color: var(--color-black); box-shadow: 0 1px 3px var(--color-white-3); }
  [sm\:button~="black"] { background-color: var(--color-black); color: var(--color-white); box-shadow: 0 1px 3px var(--color-black-3); }
}
@media (min-width: 768px) {
  [md\:button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
  [md\:button~="md"] { padding: var(--size-pm-1) var(--size-pm-2); font-size: inherit; }
  [md\:button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
  [md\:button~="default"] { background-color: var(--color-default); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-default-3); }
  [md\:button~="primary"] { background-color: var(--color-primary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-primary-3); }
  [md\:button~="secondary"] { background-color: var(--color-secondary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-secondary-3); }
  [md\:button~="dark"] { background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 1px 3px var(--color-dark-3); }
  [md\:button~="light"] { background-color: var(--color-light); color: var(--color-black); box-shadow: 0 1px 3px var(--color-light-3); }
  [md\:button~="white"] { background-color: var(--color-white); color: var(--color-black); box-shadow: 0 1px 3px var(--color-white-3); }
  [md\:button~="black"] { background-color: var(--color-black); color: var(--color-white); box-shadow: 0 1px 3px var(--color-black-3); }
}
@media (min-width: 1024px) {
  [lg\:button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
  [lg\:button~="md"] { padding: var(--size-pm-1) var(--size-pm-2); font-size: inherit; }
  [lg\:button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
  [lg\:button~="default"] { background-color: var(--color-default); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-default-3); }
  [lg\:button~="primary"] { background-color: var(--color-primary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-primary-3); }
  [lg\:button~="secondary"] { background-color: var(--color-secondary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-secondary-3); }
  [lg\:button~="dark"] { background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 1px 3px var(--color-dark-3); }
  [lg\:button~="light"] { background-color: var(--color-light); color: var(--color-black); box-shadow: 0 1px 3px var(--color-light-3); }
  [lg\:button~="white"] { background-color: var(--color-white); color: var(--color-black); box-shadow: 0 1px 3px var(--color-white-3); }
  [lg\:button~="black"] { background-color: var(--color-black); color: var(--color-white); box-shadow: 0 1px 3px var(--color-black-3); }
}
@media (min-width: 1280px) {
  [xl\:button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
  [xl\:button~="md"] { padding: var(--size-pm-1) var(--size-pm-2); font-size: inherit; }
  [xl\:button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
  [xl\:button~="default"] { background-color: var(--color-default); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-default-3); }
  [xl\:button~="primary"] { background-color: var(--color-primary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-primary-3); }
  [xl\:button~="secondary"] { background-color: var(--color-secondary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-secondary-3); }
  [xl\:button~="dark"] { background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 1px 3px var(--color-dark-3); }
  [xl\:button~="light"] { background-color: var(--color-light); color: var(--color-black); box-shadow: 0 1px 3px var(--color-light-3); }
  [xl\:button~="white"] { background-color: var(--color-white); color: var(--color-black); box-shadow: 0 1px 3px var(--color-white-3); }
  [xl\:button~="black"] { background-color: var(--color-black); color: var(--color-white); box-shadow: 0 1px 3px var(--color-black-3); }
}
@media (min-width: 1536px) {
  [xxl\:button~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1-5); font-size: var(--text-small); }
  [xxl\:button~="md"] { padding: var(--size-pm-1) var(--size-pm-2); font-size: inherit; }
  [xxl\:button~="lg"] { padding: var(--size-pm-1-5) var(--size-pm-3); font-size: var(--text-h5); }
  [xxl\:button~="default"] { background-color: var(--color-default); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-default-3); }
  [xxl\:button~="primary"] { background-color: var(--color-primary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-primary-3); }
  [xxl\:button~="secondary"] { background-color: var(--color-secondary); color: var(--color-fixed-white); box-shadow: 0 1px 3px var(--color-secondary-3); }
  [xxl\:button~="dark"] { background-color: var(--color-dark); color: var(--color-white); box-shadow: 0 1px 3px var(--color-dark-3); }
  [xxl\:button~="light"] { background-color: var(--color-light); color: var(--color-black); box-shadow: 0 1px 3px var(--color-light-3); }
  [xxl\:button~="white"] { background-color: var(--color-white); color: var(--color-black); box-shadow: 0 1px 3px var(--color-white-3); }
  [xxl\:button~="black"] { background-color: var(--color-black); color: var(--color-white); box-shadow: 0 1px 3px var(--color-black-3); }
}
/* CARD ///////// */
[card] {
  padding: var(--size-pm-1) var(--size-pm-2);
}
[card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
[card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }
[card~="default"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default);
}
[card~="default:1"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-1);
}
[card~="default:2"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-2);
}
[card~="default:3"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-3);
}
[card~="default:4"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-4);
}
[card~="default:5"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-5);
}
[card~="default:6"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-6);
}
[card~="default:7"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-7);
}
[card~="default:8"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-8);
}
[card~="default:9"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-9);
}
[card~="default:10"] {
  color: var(--color-fixed-dark);
  background-color: var(--color-default-10);
}
[card~="primary"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary);
}
[card~="primary:1"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-1);
}
[card~="primary:2"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-2);
}
[card~="primary:3"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-3);
}
[card~="primary:4"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-4);
}
[card~="primary:5"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-5);
}
[card~="primary:6"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-6);
}
[card~="primary:7"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-7);
}
[card~="primary:8"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-8);
}
[card~="primary:9"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-9);
}
[card~="primary:10"] {
  color: var(--color-fixed-light);
  background-color: var(--color-primary-10);
}
[card~="secondary"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary);
}
[card~="secondary:1"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-1);
}
[card~="secondary:2"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-2);
}
[card~="secondary:3"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-3);
}
[card~="secondary:4"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-4);
}
[card~="secondary:5"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-5);
}
[card~="secondary:6"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-6);
}
[card~="secondary:7"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-7);
}
[card~="secondary:8"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-8);
}
[card~="secondary:9"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-9);
}
[card~="secondary:10"] {
  color: var(--color-fixed-light);
  background-color: var(--color-secondary-10);
}
[card~="dark"] {
  color: var(--color-light);
  background-color: var(--color-dark);
}
[card~="dark:1"] {
  color: var(--color-light);
  background-color: var(--color-dark-1);
}
[card~="dark:2"] {
  color: var(--color-light);
  background-color: var(--color-dark-2);
}
[card~="dark:3"] {
  color: var(--color-light);
  background-color: var(--color-dark-3);
}
[card~="dark:4"] {
  color: var(--color-light);
  background-color: var(--color-dark-4);
}
[card~="dark:5"] {
  color: var(--color-light);
  background-color: var(--color-dark-5);
}
[card~="dark:6"] {
  color: var(--color-light);
  background-color: var(--color-dark-6);
}
[card~="dark:7"] {
  color: var(--color-light);
  background-color: var(--color-dark-7);
}
[card~="dark:8"] {
  color: var(--color-light);
  background-color: var(--color-dark-8);
}
[card~="dark:9"] {
  color: var(--color-light);
  background-color: var(--color-dark-9);
}
[card~="dark:10"] {
  color: var(--color-light);
  background-color: var(--color-dark-10);
}
[card~="light"] {
  color: var(--color-dark);
  background-color: var(--color-light);
}
[card~="light:1"] {
  color: var(--color-dark);
  background-color: var(--color-light-1);
}
[card~="light:2"] {
  color: var(--color-dark);
  background-color: var(--color-light-2);
}
[card~="light:3"] {
  color: var(--color-dark);
  background-color: var(--color-light-3);
}
[card~="light:4"] {
  color: var(--color-dark);
  background-color: var(--color-light-4);
}
[card~="light:5"] {
  color: var(--color-dark);
  background-color: var(--color-light-5);
}
[card~="light:6"] {
  color: var(--color-dark);
  background-color: var(--color-light-6);
}
[card~="light:7"] {
  color: var(--color-dark);
  background-color: var(--color-light-7);
}
[card~="light:8"] {
  color: var(--color-dark);
  background-color: var(--color-light-8);
}
[card~="light:9"] {
  color: var(--color-dark);
  background-color: var(--color-light-9);
}
[card~="light:10"] {
  color: var(--color-dark);
  background-color: var(--color-light-10);
}
[card~="black"] {
  color: var(--color-light);
  background-color: var(--color-black);
}
[card~="black:1"] {
  color: var(--color-light);
  background-color: var(--color-black-1);
}
[card~="black:2"] {
  color: var(--color-light);
  background-color: var(--color-black-2);
}
[card~="black:3"] {
  color: var(--color-light);
  background-color: var(--color-black-3);
}
[card~="black:4"] {
  color: var(--color-light);
  background-color: var(--color-black-4);
}
[card~="black:5"] {
  color: var(--color-light);
  background-color: var(--color-black-5);
}
[card~="black:6"] {
  color: var(--color-light);
  background-color: var(--color-black-6);
}
[card~="black:7"] {
  color: var(--color-light);
  background-color: var(--color-black-7);
}
[card~="black:8"] {
  color: var(--color-light);
  background-color: var(--color-black-8);
}
[card~="black:9"] {
  color: var(--color-light);
  background-color: var(--color-black-9);
}
[card~="black:10"] {
  color: var(--color-light);
  background-color: var(--color-black-10);
}
[card~="white"] {
  color: var(--color-dark);
  background-color: var(--color-white);
}
[card~="white:1"] {
  color: var(--color-dark);
  background-color: var(--color-white-1);
}
[card~="white:2"] {
  color: var(--color-dark);
  background-color: var(--color-white-2);
}
[card~="white:3"] {
  color: var(--color-dark);
  background-color: var(--color-white-3);
}
[card~="white:4"] {
  color: var(--color-dark);
  background-color: var(--color-white-4);
}
[card~="white:5"] {
  color: var(--color-dark);
  background-color: var(--color-white-5);
}
[card~="white:6"] {
  color: var(--color-dark);
  background-color: var(--color-white-6);
}
[card~="white:7"] {
  color: var(--color-dark);
  background-color: var(--color-white-7);
}
[card~="white:8"] {
  color: var(--color-dark);
  background-color: var(--color-white-8);
}
[card~="white:9"] {
  color: var(--color-dark);
  background-color: var(--color-white-9);
}
[card~="white:10"] {
  color: var(--color-dark);
  background-color: var(--color-white-10);
}

/* responsive: size only (colors are not responsive) */
@media (min-width: 640px) {
  [sm\:card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [sm\:card~="md"] { padding: var(--size-pm-1) var(--size-pm-2); }
  [sm\:card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }

}
@media (min-width: 768px) {
  [md\:card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [md\:card~="md"] { padding: var(--size-pm-1) var(--size-pm-2); }
  [md\:card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }

}
@media (min-width: 1024px) {
  [lg\:card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [lg\:card~="md"] { padding: var(--size-pm-1) var(--size-pm-2); }
  [lg\:card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }

}
@media (min-width: 1280px) {
  [xl\:card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [xl\:card~="md"] { padding: var(--size-pm-1) var(--size-pm-2); }
  [xl\:card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }

}
@media (min-width: 1536px) {
  [xxl\:card~="sm"] { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [xxl\:card~="md"] { padding: var(--size-pm-1) var(--size-pm-2); }
  [xxl\:card~="lg"] { padding: var(--size-pm-2) var(--size-pm-3); }

}
/* CONTAINER ///////// */
[container] {
  margin-left: auto;
  margin-right: auto;
  padding-left: var(--size-pm-2);
  padding-right: var(--size-pm-2);
  box-sizing: border-box;
}
[container~="overflow"] {
  overflow: auto;
  padding: 0;
  max-width: 99%;
}
[container~="fluid"] {
  width: 100%;
  padding-left: 0;
  padding-right: 0;
  margin-left: auto;
  margin-right: auto;
  box-sizing: border-box;
}
/* max width follows the breakpoints in exura.json → SCREEN */
@media (min-width: 640px) {
  [container]:not([container~="fluid"]) { max-width: 640px; }
}
@media (min-width: 768px) {
  [container]:not([container~="fluid"]) { max-width: 768px; }
}
@media (min-width: 1024px) {
  [container]:not([container~="fluid"]) { max-width: 1024px; }
}
@media (min-width: 1280px) {
  [container]:not([container~="fluid"]) { max-width: 1280px; }
}
@media (min-width: 1536px) {
  [container]:not([container~="fluid"]) { max-width: 1536px; }
}

@media (min-width: 640px) {
  [sm\:container] {
    margin-left: auto;
    margin-right: auto;
    padding-left: var(--size-pm-2);
    padding-right: var(--size-pm-2);
    box-sizing: border-box;
  }
  [sm\:container~="overflow"] {
    overflow: auto;
    padding: 0;
    max-width: 99%;
  }
  [sm\:container~="fluid"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
  }
  @media (min-width: 640px) {
    [sm\:container]:not([sm\:container~="fluid"]) { max-width: 640px; }
  }
  @media (min-width: 768px) {
    [sm\:container]:not([sm\:container~="fluid"]) { max-width: 768px; }
  }
  @media (min-width: 1024px) {
    [sm\:container]:not([sm\:container~="fluid"]) { max-width: 1024px; }
  }
  @media (min-width: 1280px) {
    [sm\:container]:not([sm\:container~="fluid"]) { max-width: 1280px; }
  }
  @media (min-width: 1536px) {
    [sm\:container]:not([sm\:container~="fluid"]) { max-width: 1536px; }
  }
}
@media (min-width: 768px) {
  [md\:container] {
    margin-left: auto;
    margin-right: auto;
    padding-left: var(--size-pm-2);
    padding-right: var(--size-pm-2);
    box-sizing: border-box;
  }
  [md\:container~="overflow"] {
    overflow: auto;
    padding: 0;
    max-width: 99%;
  }
  [md\:container~="fluid"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
  }
  @media (min-width: 640px) {
    [md\:container]:not([md\:container~="fluid"]) { max-width: 640px; }
  }
  @media (min-width: 768px) {
    [md\:container]:not([md\:container~="fluid"]) { max-width: 768px; }
  }
  @media (min-width: 1024px) {
    [md\:container]:not([md\:container~="fluid"]) { max-width: 1024px; }
  }
  @media (min-width: 1280px) {
    [md\:container]:not([md\:container~="fluid"]) { max-width: 1280px; }
  }
  @media (min-width: 1536px) {
    [md\:container]:not([md\:container~="fluid"]) { max-width: 1536px; }
  }
}
@media (min-width: 1024px) {
  [lg\:container] {
    margin-left: auto;
    margin-right: auto;
    padding-left: var(--size-pm-2);
    padding-right: var(--size-pm-2);
    box-sizing: border-box;
  }
  [lg\:container~="overflow"] {
    overflow: auto;
    padding: 0;
    max-width: 99%;
  }
  [lg\:container~="fluid"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
  }
  @media (min-width: 640px) {
    [lg\:container]:not([lg\:container~="fluid"]) { max-width: 640px; }
  }
  @media (min-width: 768px) {
    [lg\:container]:not([lg\:container~="fluid"]) { max-width: 768px; }
  }
  @media (min-width: 1024px) {
    [lg\:container]:not([lg\:container~="fluid"]) { max-width: 1024px; }
  }
  @media (min-width: 1280px) {
    [lg\:container]:not([lg\:container~="fluid"]) { max-width: 1280px; }
  }
  @media (min-width: 1536px) {
    [lg\:container]:not([lg\:container~="fluid"]) { max-width: 1536px; }
  }
}
@media (min-width: 1280px) {
  [xl\:container] {
    margin-left: auto;
    margin-right: auto;
    padding-left: var(--size-pm-2);
    padding-right: var(--size-pm-2);
    box-sizing: border-box;
  }
  [xl\:container~="overflow"] {
    overflow: auto;
    padding: 0;
    max-width: 99%;
  }
  [xl\:container~="fluid"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
  }
  @media (min-width: 640px) {
    [xl\:container]:not([xl\:container~="fluid"]) { max-width: 640px; }
  }
  @media (min-width: 768px) {
    [xl\:container]:not([xl\:container~="fluid"]) { max-width: 768px; }
  }
  @media (min-width: 1024px) {
    [xl\:container]:not([xl\:container~="fluid"]) { max-width: 1024px; }
  }
  @media (min-width: 1280px) {
    [xl\:container]:not([xl\:container~="fluid"]) { max-width: 1280px; }
  }
  @media (min-width: 1536px) {
    [xl\:container]:not([xl\:container~="fluid"]) { max-width: 1536px; }
  }
}
@media (min-width: 1536px) {
  [xxl\:container] {
    margin-left: auto;
    margin-right: auto;
    padding-left: var(--size-pm-2);
    padding-right: var(--size-pm-2);
    box-sizing: border-box;
  }
  [xxl\:container~="overflow"] {
    overflow: auto;
    padding: 0;
    max-width: 99%;
  }
  [xxl\:container~="fluid"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
  }
  @media (min-width: 640px) {
    [xxl\:container]:not([xxl\:container~="fluid"]) { max-width: 640px; }
  }
  @media (min-width: 768px) {
    [xxl\:container]:not([xxl\:container~="fluid"]) { max-width: 768px; }
  }
  @media (min-width: 1024px) {
    [xxl\:container]:not([xxl\:container~="fluid"]) { max-width: 1024px; }
  }
  @media (min-width: 1280px) {
    [xxl\:container]:not([xxl\:container~="fluid"]) { max-width: 1280px; }
  }
  @media (min-width: 1536px) {
    [xxl\:container]:not([xxl\:container~="fluid"]) { max-width: 1536px; }
  }
}
/* FLEX ///////// */
/* item-only values (1, auto, initial, none, s:*) do not turn the element into a flex container */
[flex]:where(:not([flex="1"]):not([flex="auto"]):not([flex="initial"]):not([flex="none"]):not([flex^="s:"])) {
  display: flex;
}
[flex~="inline"] {
  display: inline-flex;
}
[flex~="1"] { flex: 1; }
[flex~="auto"] { flex: auto; }
[flex~="initial"] { flex: initial; }
[flex~="none"] { flex: none; }
[flex~="d:row"] { flex-direction: row; }
[flex~="d:row-reverse"] { flex-direction: row-reverse; }
[flex~="d:column"] { flex-direction: column; }
[flex~="d:column-reverse"] { flex-direction: column-reverse; }
[flex~="wrap"] { flex-wrap: wrap; }
[flex~="nowrap"] { flex-wrap: nowrap; }
[flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
[flex~="j:start"]   { justify-content: flex-start; }
[flex~="j:center"]  { justify-content: center; }
[flex~="j:end"]     { justify-content: flex-end; }
[flex~="j:between"] { justify-content: space-between; }
[flex~="j:around"]  { justify-content: space-around; }
[flex~="j:evenly"]  { justify-content: space-evenly; }
[flex~="a:start"]     { align-items: flex-start; }
[flex~="a:middle"]    { align-items: center; }
[flex~="a:end"]       { align-items: flex-end; }
[flex~="a:stretch"]   { align-items: stretch; }
[flex~="a:baseline"]  { align-items: baseline; }
[flex~="c:start"]   { align-content: flex-start; }
[flex~="c:center"]  { align-content: center; }
[flex~="c:end"]     { align-content: flex-end; }
[flex~="c:between"] { align-content: space-between; }
[flex~="c:around"]  { align-content: space-around; }
[flex~="c:evenly"]  { align-content: space-evenly; }
[flex~="s:auto"]       { align-self: auto; }
[flex~="s:start"]      { align-self: flex-start; }
[flex~="s:center"]     { align-self: center; }
[flex~="s:end"]        { align-self: flex-end; }
[flex~="s:stretch"]    { align-self: stretch; }
[flex~="s:baseline"]   { align-self: baseline; }
@media (min-width: 640px) {
  [sm\:flex]:where(:not([sm\:flex="1"]):not([sm\:flex="auto"]):not([sm\:flex="initial"]):not([sm\:flex="none"]):not([sm\:flex^="s:"])) {
    display: flex;
  }
  [sm\:flex~="inline"] {
    display: inline-flex;
  }
  [sm\:flex~="1"] { flex: 1; }
  [sm\:flex~="auto"] { flex: auto; }
  [sm\:flex~="initial"] { flex: initial; }
  [sm\:flex~="none"] { flex: none; }
  [sm\:flex~="d:row"] { flex-direction: row; }
  [sm\:flex~="d:row-reverse"] { flex-direction: row-reverse; }
  [sm\:flex~="d:column"] { flex-direction: column; }
  [sm\:flex~="d:column-reverse"] { flex-direction: column-reverse; }
  [sm\:flex~="wrap"] { flex-wrap: wrap; }
  [sm\:flex~="nowrap"] { flex-wrap: nowrap; }
  [sm\:flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
  [sm\:flex~="j:start"]   { justify-content: flex-start; }
  [sm\:flex~="j:center"]  { justify-content: center; }
  [sm\:flex~="j:end"]     { justify-content: flex-end; }
  [sm\:flex~="j:between"] { justify-content: space-between; }
  [sm\:flex~="j:around"]  { justify-content: space-around; }
  [sm\:flex~="j:evenly"]  { justify-content: space-evenly; }
  [sm\:flex~="a:start"]     { align-items: flex-start; }
  [sm\:flex~="a:middle"]    { align-items: center; }
  [sm\:flex~="a:end"]       { align-items: flex-end; }
  [sm\:flex~="a:stretch"]   { align-items: stretch; }
  [sm\:flex~="a:baseline"]  { align-items: baseline; }
  [sm\:flex~="c:start"]   { align-content: flex-start; }
  [sm\:flex~="c:center"]  { align-content: center; }
  [sm\:flex~="c:end"]     { align-content: flex-end; }
  [sm\:flex~="c:between"] { align-content: space-between; }
  [sm\:flex~="c:around"]  { align-content: space-around; }
  [sm\:flex~="c:evenly"]  { align-content: space-evenly; }
  [sm\:flex~="s:auto"]       { align-self: auto; }
  [sm\:flex~="s:start"]      { align-self: flex-start; }
  [sm\:flex~="s:center"]     { align-self: center; }
  [sm\:flex~="s:end"]        { align-self: flex-end; }
  [sm\:flex~="s:stretch"]    { align-self: stretch; }
  [sm\:flex~="s:baseline"]   { align-self: baseline; }
}
@media (min-width: 768px) {
  [md\:flex]:where(:not([md\:flex="1"]):not([md\:flex="auto"]):not([md\:flex="initial"]):not([md\:flex="none"]):not([md\:flex^="s:"])) {
    display: flex;
  }
  [md\:flex~="inline"] {
    display: inline-flex;
  }
  [md\:flex~="1"] { flex: 1; }
  [md\:flex~="auto"] { flex: auto; }
  [md\:flex~="initial"] { flex: initial; }
  [md\:flex~="none"] { flex: none; }
  [md\:flex~="d:row"] { flex-direction: row; }
  [md\:flex~="d:row-reverse"] { flex-direction: row-reverse; }
  [md\:flex~="d:column"] { flex-direction: column; }
  [md\:flex~="d:column-reverse"] { flex-direction: column-reverse; }
  [md\:flex~="wrap"] { flex-wrap: wrap; }
  [md\:flex~="nowrap"] { flex-wrap: nowrap; }
  [md\:flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
  [md\:flex~="j:start"]   { justify-content: flex-start; }
  [md\:flex~="j:center"]  { justify-content: center; }
  [md\:flex~="j:end"]     { justify-content: flex-end; }
  [md\:flex~="j:between"] { justify-content: space-between; }
  [md\:flex~="j:around"]  { justify-content: space-around; }
  [md\:flex~="j:evenly"]  { justify-content: space-evenly; }
  [md\:flex~="a:start"]     { align-items: flex-start; }
  [md\:flex~="a:middle"]    { align-items: center; }
  [md\:flex~="a:end"]       { align-items: flex-end; }
  [md\:flex~="a:stretch"]   { align-items: stretch; }
  [md\:flex~="a:baseline"]  { align-items: baseline; }
  [md\:flex~="c:start"]   { align-content: flex-start; }
  [md\:flex~="c:center"]  { align-content: center; }
  [md\:flex~="c:end"]     { align-content: flex-end; }
  [md\:flex~="c:between"] { align-content: space-between; }
  [md\:flex~="c:around"]  { align-content: space-around; }
  [md\:flex~="c:evenly"]  { align-content: space-evenly; }
  [md\:flex~="s:auto"]       { align-self: auto; }
  [md\:flex~="s:start"]      { align-self: flex-start; }
  [md\:flex~="s:center"]     { align-self: center; }
  [md\:flex~="s:end"]        { align-self: flex-end; }
  [md\:flex~="s:stretch"]    { align-self: stretch; }
  [md\:flex~="s:baseline"]   { align-self: baseline; }
}
@media (min-width: 1024px) {
  [lg\:flex]:where(:not([lg\:flex="1"]):not([lg\:flex="auto"]):not([lg\:flex="initial"]):not([lg\:flex="none"]):not([lg\:flex^="s:"])) {
    display: flex;
  }
  [lg\:flex~="inline"] {
    display: inline-flex;
  }
  [lg\:flex~="1"] { flex: 1; }
  [lg\:flex~="auto"] { flex: auto; }
  [lg\:flex~="initial"] { flex: initial; }
  [lg\:flex~="none"] { flex: none; }
  [lg\:flex~="d:row"] { flex-direction: row; }
  [lg\:flex~="d:row-reverse"] { flex-direction: row-reverse; }
  [lg\:flex~="d:column"] { flex-direction: column; }
  [lg\:flex~="d:column-reverse"] { flex-direction: column-reverse; }
  [lg\:flex~="wrap"] { flex-wrap: wrap; }
  [lg\:flex~="nowrap"] { flex-wrap: nowrap; }
  [lg\:flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
  [lg\:flex~="j:start"]   { justify-content: flex-start; }
  [lg\:flex~="j:center"]  { justify-content: center; }
  [lg\:flex~="j:end"]     { justify-content: flex-end; }
  [lg\:flex~="j:between"] { justify-content: space-between; }
  [lg\:flex~="j:around"]  { justify-content: space-around; }
  [lg\:flex~="j:evenly"]  { justify-content: space-evenly; }
  [lg\:flex~="a:start"]     { align-items: flex-start; }
  [lg\:flex~="a:middle"]    { align-items: center; }
  [lg\:flex~="a:end"]       { align-items: flex-end; }
  [lg\:flex~="a:stretch"]   { align-items: stretch; }
  [lg\:flex~="a:baseline"]  { align-items: baseline; }
  [lg\:flex~="c:start"]   { align-content: flex-start; }
  [lg\:flex~="c:center"]  { align-content: center; }
  [lg\:flex~="c:end"]     { align-content: flex-end; }
  [lg\:flex~="c:between"] { align-content: space-between; }
  [lg\:flex~="c:around"]  { align-content: space-around; }
  [lg\:flex~="c:evenly"]  { align-content: space-evenly; }
  [lg\:flex~="s:auto"]       { align-self: auto; }
  [lg\:flex~="s:start"]      { align-self: flex-start; }
  [lg\:flex~="s:center"]     { align-self: center; }
  [lg\:flex~="s:end"]        { align-self: flex-end; }
  [lg\:flex~="s:stretch"]    { align-self: stretch; }
  [lg\:flex~="s:baseline"]   { align-self: baseline; }
}
@media (min-width: 1280px) {
  [xl\:flex]:where(:not([xl\:flex="1"]):not([xl\:flex="auto"]):not([xl\:flex="initial"]):not([xl\:flex="none"]):not([xl\:flex^="s:"])) {
    display: flex;
  }
  [xl\:flex~="inline"] {
    display: inline-flex;
  }
  [xl\:flex~="1"] { flex: 1; }
  [xl\:flex~="auto"] { flex: auto; }
  [xl\:flex~="initial"] { flex: initial; }
  [xl\:flex~="none"] { flex: none; }
  [xl\:flex~="d:row"] { flex-direction: row; }
  [xl\:flex~="d:row-reverse"] { flex-direction: row-reverse; }
  [xl\:flex~="d:column"] { flex-direction: column; }
  [xl\:flex~="d:column-reverse"] { flex-direction: column-reverse; }
  [xl\:flex~="wrap"] { flex-wrap: wrap; }
  [xl\:flex~="nowrap"] { flex-wrap: nowrap; }
  [xl\:flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
  [xl\:flex~="j:start"]   { justify-content: flex-start; }
  [xl\:flex~="j:center"]  { justify-content: center; }
  [xl\:flex~="j:end"]     { justify-content: flex-end; }
  [xl\:flex~="j:between"] { justify-content: space-between; }
  [xl\:flex~="j:around"]  { justify-content: space-around; }
  [xl\:flex~="j:evenly"]  { justify-content: space-evenly; }
  [xl\:flex~="a:start"]     { align-items: flex-start; }
  [xl\:flex~="a:middle"]    { align-items: center; }
  [xl\:flex~="a:end"]       { align-items: flex-end; }
  [xl\:flex~="a:stretch"]   { align-items: stretch; }
  [xl\:flex~="a:baseline"]  { align-items: baseline; }
  [xl\:flex~="c:start"]   { align-content: flex-start; }
  [xl\:flex~="c:center"]  { align-content: center; }
  [xl\:flex~="c:end"]     { align-content: flex-end; }
  [xl\:flex~="c:between"] { align-content: space-between; }
  [xl\:flex~="c:around"]  { align-content: space-around; }
  [xl\:flex~="c:evenly"]  { align-content: space-evenly; }
  [xl\:flex~="s:auto"]       { align-self: auto; }
  [xl\:flex~="s:start"]      { align-self: flex-start; }
  [xl\:flex~="s:center"]     { align-self: center; }
  [xl\:flex~="s:end"]        { align-self: flex-end; }
  [xl\:flex~="s:stretch"]    { align-self: stretch; }
  [xl\:flex~="s:baseline"]   { align-self: baseline; }
}
@media (min-width: 1536px) {
  [xxl\:flex]:where(:not([xxl\:flex="1"]):not([xxl\:flex="auto"]):not([xxl\:flex="initial"]):not([xxl\:flex="none"]):not([xxl\:flex^="s:"])) {
    display: flex;
  }
  [xxl\:flex~="inline"] {
    display: inline-flex;
  }
  [xxl\:flex~="1"] { flex: 1; }
  [xxl\:flex~="auto"] { flex: auto; }
  [xxl\:flex~="initial"] { flex: initial; }
  [xxl\:flex~="none"] { flex: none; }
  [xxl\:flex~="d:row"] { flex-direction: row; }
  [xxl\:flex~="d:row-reverse"] { flex-direction: row-reverse; }
  [xxl\:flex~="d:column"] { flex-direction: column; }
  [xxl\:flex~="d:column-reverse"] { flex-direction: column-reverse; }
  [xxl\:flex~="wrap"] { flex-wrap: wrap; }
  [xxl\:flex~="nowrap"] { flex-wrap: nowrap; }
  [xxl\:flex~="wrap-reverse"] { flex-wrap: wrap-reverse; }
  [xxl\:flex~="j:start"]   { justify-content: flex-start; }
  [xxl\:flex~="j:center"]  { justify-content: center; }
  [xxl\:flex~="j:end"]     { justify-content: flex-end; }
  [xxl\:flex~="j:between"] { justify-content: space-between; }
  [xxl\:flex~="j:around"]  { justify-content: space-around; }
  [xxl\:flex~="j:evenly"]  { justify-content: space-evenly; }
  [xxl\:flex~="a:start"]     { align-items: flex-start; }
  [xxl\:flex~="a:middle"]    { align-items: center; }
  [xxl\:flex~="a:end"]       { align-items: flex-end; }
  [xxl\:flex~="a:stretch"]   { align-items: stretch; }
  [xxl\:flex~="a:baseline"]  { align-items: baseline; }
  [xxl\:flex~="c:start"]   { align-content: flex-start; }
  [xxl\:flex~="c:center"]  { align-content: center; }
  [xxl\:flex~="c:end"]     { align-content: flex-end; }
  [xxl\:flex~="c:between"] { align-content: space-between; }
  [xxl\:flex~="c:around"]  { align-content: space-around; }
  [xxl\:flex~="c:evenly"]  { align-content: space-evenly; }
  [xxl\:flex~="s:auto"]       { align-self: auto; }
  [xxl\:flex~="s:start"]      { align-self: flex-start; }
  [xxl\:flex~="s:center"]     { align-self: center; }
  [xxl\:flex~="s:end"]        { align-self: flex-end; }
  [xxl\:flex~="s:stretch"]    { align-self: stretch; }
  [xxl\:flex~="s:baseline"]   { align-self: baseline; }
}
/* FORM ///////// */
input,
select,
textarea {
  width: 100%;
  padding: var(--size-pm-1) var(--size-pm-2);
  border: none;
  background-color: var(--color-default-1);
  margin-bottom: 0.3rem;
  outline: 0;
}
input[type="radio"],
input[type="checkbox"] {
  width: auto;
}
input[type="text"]:hover, input[type="text"]:focus,
input[type="password"]:hover, input[type="password"]:focus,
input[type="email"]:hover, input[type="email"]:focus,
input[type="url"]:hover, input[type="url"]:focus,
input[type="search"]:hover, input[type="search"]:focus,
input[type="tel"]:hover, input[type="tel"]:focus,
input[type="date"]:hover, input[type="date"]:focus,
input[type="time"]:hover, input[type="time"]:focus,
input[type="datetime-local"]:hover, input[type="datetime-local"]:focus,
input[type="color"]:hover, input[type="color"]:focus,
input[type="file"]:hover, input[type="file"]:focus,
input[type="submit"]:hover, input[type="submit"]:focus,
input[type="reset"]:hover, input[type="reset"]:focus,
input[type="button"]:hover, input[type="button"]:focus,
input[type="number"]:hover, input[type="number"]:focus {
  background-color: var(--color-default-3);
}
input[type="color"] {
  padding: 0rem;
}
input[type="range"] {
  -webkit-appearance: none;
  width: 100%;
  height: 5px;
  background: #ddd;
  border-radius: 5px;
  outline: none;
  transition: background 0.3s;
}
input[type="range"]:hover {
  background: #aaa;
}
input[type="range"]::-webkit-slider-runnable-track {
  height: 8px;
  background: var(--color-primary);
  border-radius: 5px;
}
input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  background: #fff;
  border: 2px solid var(--color-primary);
  border-radius: 50%;
  cursor: pointer;
  margin-top: -6px;
  transition: background 0.3s;
}
input[type="range"]::-webkit-slider-thumb:hover {
  background: var(--color-primary);
  color: white;
}
input[type="range"]::-moz-range-track {
  height: 8px;
  background: var(--color-primary);
  border-radius: 5px;
}
input[type="range"]::-moz-range-thumb {
  width: 20px;
  height: 20px;
  background: #fff;
  border: 2px solid var(--color-primary);
  border-radius: 50%;
  cursor: pointer;
}
/* LIST ///////// */
[list]:not(input) {
  list-style-position: outside;
  padding: 0;
}
/* layout stays weaker than utilities (flex="d:row", md:flex…) */
:where([list]:not(input)) {
  display: flex;
  flex-direction: column;
}
[list]:not([type]) {
  list-style-type: none;
}
[list] > * {
  padding: var(--size-pm-1) var(--size-pm-1);
  margin-bottom: 0;
}
[list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
[list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
[list~="wrap"] {
  flex-wrap: wrap;
}
[list~="dir:y"] {
  flex-direction: column;
}
[list~="dir:x"] {
  flex-direction: row !important;
}
[list~="ring:y"] > * {
  border-bottom: 1px solid var(--color-default-2);
}
[list~="ring:y"] > *:nth-last-child(1) {
  border-bottom: none;
}
[list~="ring:x"] > * {
  border-right: 1px solid var(--color-default-2);
}
[list~="ring:x"] > *:nth-last-child(1) {
  border-right: none;
}
/* line color: list="ring:y ring:primary-3" */
[list~="ring:default"] > * { border-color: var(--color-default); }
[list~="ring:default-1"] > * { border-color: var(--color-default-1); }
[list~="ring:default-2"] > * { border-color: var(--color-default-2); }
[list~="ring:default-3"] > * { border-color: var(--color-default-3); }
[list~="ring:default-4"] > * { border-color: var(--color-default-4); }
[list~="ring:default-5"] > * { border-color: var(--color-default-5); }
[list~="ring:default-6"] > * { border-color: var(--color-default-6); }
[list~="ring:default-7"] > * { border-color: var(--color-default-7); }
[list~="ring:default-8"] > * { border-color: var(--color-default-8); }
[list~="ring:default-9"] > * { border-color: var(--color-default-9); }
[list~="ring:default-10"] > * { border-color: var(--color-default-10); }
[list~="ring:primary"] > * { border-color: var(--color-primary); }
[list~="ring:primary-1"] > * { border-color: var(--color-primary-1); }
[list~="ring:primary-2"] > * { border-color: var(--color-primary-2); }
[list~="ring:primary-3"] > * { border-color: var(--color-primary-3); }
[list~="ring:primary-4"] > * { border-color: var(--color-primary-4); }
[list~="ring:primary-5"] > * { border-color: var(--color-primary-5); }
[list~="ring:primary-6"] > * { border-color: var(--color-primary-6); }
[list~="ring:primary-7"] > * { border-color: var(--color-primary-7); }
[list~="ring:primary-8"] > * { border-color: var(--color-primary-8); }
[list~="ring:primary-9"] > * { border-color: var(--color-primary-9); }
[list~="ring:primary-10"] > * { border-color: var(--color-primary-10); }
[list~="ring:secondary"] > * { border-color: var(--color-secondary); }
[list~="ring:secondary-1"] > * { border-color: var(--color-secondary-1); }
[list~="ring:secondary-2"] > * { border-color: var(--color-secondary-2); }
[list~="ring:secondary-3"] > * { border-color: var(--color-secondary-3); }
[list~="ring:secondary-4"] > * { border-color: var(--color-secondary-4); }
[list~="ring:secondary-5"] > * { border-color: var(--color-secondary-5); }
[list~="ring:secondary-6"] > * { border-color: var(--color-secondary-6); }
[list~="ring:secondary-7"] > * { border-color: var(--color-secondary-7); }
[list~="ring:secondary-8"] > * { border-color: var(--color-secondary-8); }
[list~="ring:secondary-9"] > * { border-color: var(--color-secondary-9); }
[list~="ring:secondary-10"] > * { border-color: var(--color-secondary-10); }
[list~="ring:dark"] > * { border-color: var(--color-dark); }
[list~="ring:dark-1"] > * { border-color: var(--color-dark-1); }
[list~="ring:dark-2"] > * { border-color: var(--color-dark-2); }
[list~="ring:dark-3"] > * { border-color: var(--color-dark-3); }
[list~="ring:dark-4"] > * { border-color: var(--color-dark-4); }
[list~="ring:dark-5"] > * { border-color: var(--color-dark-5); }
[list~="ring:dark-6"] > * { border-color: var(--color-dark-6); }
[list~="ring:dark-7"] > * { border-color: var(--color-dark-7); }
[list~="ring:dark-8"] > * { border-color: var(--color-dark-8); }
[list~="ring:dark-9"] > * { border-color: var(--color-dark-9); }
[list~="ring:dark-10"] > * { border-color: var(--color-dark-10); }
[list~="ring:light"] > * { border-color: var(--color-light); }
[list~="ring:light-1"] > * { border-color: var(--color-light-1); }
[list~="ring:light-2"] > * { border-color: var(--color-light-2); }
[list~="ring:light-3"] > * { border-color: var(--color-light-3); }
[list~="ring:light-4"] > * { border-color: var(--color-light-4); }
[list~="ring:light-5"] > * { border-color: var(--color-light-5); }
[list~="ring:light-6"] > * { border-color: var(--color-light-6); }
[list~="ring:light-7"] > * { border-color: var(--color-light-7); }
[list~="ring:light-8"] > * { border-color: var(--color-light-8); }
[list~="ring:light-9"] > * { border-color: var(--color-light-9); }
[list~="ring:light-10"] > * { border-color: var(--color-light-10); }
[list~="ring:white"] > * { border-color: var(--color-white); }
[list~="ring:white-1"] > * { border-color: var(--color-white-1); }
[list~="ring:white-2"] > * { border-color: var(--color-white-2); }
[list~="ring:white-3"] > * { border-color: var(--color-white-3); }
[list~="ring:white-4"] > * { border-color: var(--color-white-4); }
[list~="ring:white-5"] > * { border-color: var(--color-white-5); }
[list~="ring:white-6"] > * { border-color: var(--color-white-6); }
[list~="ring:white-7"] > * { border-color: var(--color-white-7); }
[list~="ring:white-8"] > * { border-color: var(--color-white-8); }
[list~="ring:white-9"] > * { border-color: var(--color-white-9); }
[list~="ring:white-10"] > * { border-color: var(--color-white-10); }
[list~="ring:black"] > * { border-color: var(--color-black); }
[list~="ring:black-1"] > * { border-color: var(--color-black-1); }
[list~="ring:black-2"] > * { border-color: var(--color-black-2); }
[list~="ring:black-3"] > * { border-color: var(--color-black-3); }
[list~="ring:black-4"] > * { border-color: var(--color-black-4); }
[list~="ring:black-5"] > * { border-color: var(--color-black-5); }
[list~="ring:black-6"] > * { border-color: var(--color-black-6); }
[list~="ring:black-7"] > * { border-color: var(--color-black-7); }
[list~="ring:black-8"] > * { border-color: var(--color-black-8); }
[list~="ring:black-9"] > * { border-color: var(--color-black-9); }
[list~="ring:black-10"] > * { border-color: var(--color-black-10); }

@media (min-width: 640px) {
  [sm\:list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [sm\:list~="md"] > * { padding: var(--size-pm-1) var(--size-pm-1); }
  [sm\:list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
  [sm\:list~="wrap"] { flex-wrap: wrap; }
  [sm\:list~="nowrap"] { flex-wrap: nowrap; }
  [sm\:list~="dir:y"] { flex-direction: column !important; }
  [sm\:list~="dir:x"] { flex-direction: row !important; }
  /* lines keep the color from list="ring:primary-3"; default grey otherwise */
  :where([sm\:list~="ring:x"], [sm\:list~="ring:y"]) > * { border-color: var(--color-default-2); }
  [sm\:list~="ring:y"] > * { border-style: none none solid none; border-width: 0 0 1px 0; }
  [sm\:list~="ring:y"] > *:nth-last-child(1) { border-bottom-style: none; }
  [sm\:list~="ring:x"] > * { border-style: none solid none none; border-width: 0 1px 0 0; }
  [sm\:list~="ring:x"] > *:nth-last-child(1) { border-right-style: none; }
  [sm\:list~="ring:none"] > * { border-style: none; }
}
@media (min-width: 768px) {
  [md\:list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [md\:list~="md"] > * { padding: var(--size-pm-1) var(--size-pm-1); }
  [md\:list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
  [md\:list~="wrap"] { flex-wrap: wrap; }
  [md\:list~="nowrap"] { flex-wrap: nowrap; }
  [md\:list~="dir:y"] { flex-direction: column !important; }
  [md\:list~="dir:x"] { flex-direction: row !important; }
  /* lines keep the color from list="ring:primary-3"; default grey otherwise */
  :where([md\:list~="ring:x"], [md\:list~="ring:y"]) > * { border-color: var(--color-default-2); }
  [md\:list~="ring:y"] > * { border-style: none none solid none; border-width: 0 0 1px 0; }
  [md\:list~="ring:y"] > *:nth-last-child(1) { border-bottom-style: none; }
  [md\:list~="ring:x"] > * { border-style: none solid none none; border-width: 0 1px 0 0; }
  [md\:list~="ring:x"] > *:nth-last-child(1) { border-right-style: none; }
  [md\:list~="ring:none"] > * { border-style: none; }
}
@media (min-width: 1024px) {
  [lg\:list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [lg\:list~="md"] > * { padding: var(--size-pm-1) var(--size-pm-1); }
  [lg\:list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
  [lg\:list~="wrap"] { flex-wrap: wrap; }
  [lg\:list~="nowrap"] { flex-wrap: nowrap; }
  [lg\:list~="dir:y"] { flex-direction: column !important; }
  [lg\:list~="dir:x"] { flex-direction: row !important; }
  /* lines keep the color from list="ring:primary-3"; default grey otherwise */
  :where([lg\:list~="ring:x"], [lg\:list~="ring:y"]) > * { border-color: var(--color-default-2); }
  [lg\:list~="ring:y"] > * { border-style: none none solid none; border-width: 0 0 1px 0; }
  [lg\:list~="ring:y"] > *:nth-last-child(1) { border-bottom-style: none; }
  [lg\:list~="ring:x"] > * { border-style: none solid none none; border-width: 0 1px 0 0; }
  [lg\:list~="ring:x"] > *:nth-last-child(1) { border-right-style: none; }
  [lg\:list~="ring:none"] > * { border-style: none; }
}
@media (min-width: 1280px) {
  [xl\:list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [xl\:list~="md"] > * { padding: var(--size-pm-1) var(--size-pm-1); }
  [xl\:list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
  [xl\:list~="wrap"] { flex-wrap: wrap; }
  [xl\:list~="nowrap"] { flex-wrap: nowrap; }
  [xl\:list~="dir:y"] { flex-direction: column !important; }
  [xl\:list~="dir:x"] { flex-direction: row !important; }
  /* lines keep the color from list="ring:primary-3"; default grey otherwise */
  :where([xl\:list~="ring:x"], [xl\:list~="ring:y"]) > * { border-color: var(--color-default-2); }
  [xl\:list~="ring:y"] > * { border-style: none none solid none; border-width: 0 0 1px 0; }
  [xl\:list~="ring:y"] > *:nth-last-child(1) { border-bottom-style: none; }
  [xl\:list~="ring:x"] > * { border-style: none solid none none; border-width: 0 1px 0 0; }
  [xl\:list~="ring:x"] > *:nth-last-child(1) { border-right-style: none; }
  [xl\:list~="ring:none"] > * { border-style: none; }
}
@media (min-width: 1536px) {
  [xxl\:list~="sm"] > * { padding: var(--size-pm-0-5) var(--size-pm-1); }
  [xxl\:list~="md"] > * { padding: var(--size-pm-1) var(--size-pm-1); }
  [xxl\:list~="lg"] > * { padding: var(--size-pm-2) var(--size-pm-2); }
  [xxl\:list~="wrap"] { flex-wrap: wrap; }
  [xxl\:list~="nowrap"] { flex-wrap: nowrap; }
  [xxl\:list~="dir:y"] { flex-direction: column !important; }
  [xxl\:list~="dir:x"] { flex-direction: row !important; }
  /* lines keep the color from list="ring:primary-3"; default grey otherwise */
  :where([xxl\:list~="ring:x"], [xxl\:list~="ring:y"]) > * { border-color: var(--color-default-2); }
  [xxl\:list~="ring:y"] > * { border-style: none none solid none; border-width: 0 0 1px 0; }
  [xxl\:list~="ring:y"] > *:nth-last-child(1) { border-bottom-style: none; }
  [xxl\:list~="ring:x"] > * { border-style: none solid none none; border-width: 0 1px 0 0; }
  [xxl\:list~="ring:x"] > *:nth-last-child(1) { border-right-style: none; }
  [xxl\:list~="ring:none"] > * { border-style: none; }
}
/* 
 * MISC
 * */
[misc~="d:none"] { display: none; }
[misc~="d:block"] { display: block; }
[misc~="d:inline-block"] { display: inline-block; }
[misc~="p:static"] { position: static; }
[misc~="p:absolute"] { position: absolute; }
[misc~="p:fixed"] { position: fixed; }
[misc~="p:sticky"] { position: sticky; }
[misc~="p:relative"] { position: relative; }
[misc~="z:0"] { z-index: 0; }
[misc~="z:1"] { z-index: 100; }
[misc~="z:2"] { z-index: 500; }
[misc~="z:3"] { z-index: 1000; }
[misc~="z:4"] { z-index: 1500; }
[misc~="z:5"] { z-index: 2000; }
[misc~="ws:wrap"] { white-space: wrap; }
[misc~="ws:nowrap"] { white-space: nowrap; }
[misc~="ws:pre"] { white-space: pre; }
[misc~="ws:pre-line"] { white-space: pre-line; }
[misc~="ws:pre-wrap"] { white-space: pre-wrap; }
[misc~="o:auto"] { overflow: auto; }
[misc~="o:hidden"] { overflow: hidden; }
[misc~="o:scroll"] { overflow: scroll; }
[misc~="o:visible"] { overflow: visible; }
[misc~="o:clip"] { overflow: clip; }
[misc~="ox:auto"] { overflow-x: auto; }
[misc~="ox:hidden"] { overflow-x: hidden; }
[misc~="ox:scroll"] { overflow-x: scroll; }
[misc~="ox:visible"] { overflow-x: visible; }
[misc~="ox:clip"] { overflow-x: clip; }
[misc~="oy:auto"] { overflow-y: auto; }
[misc~="oy:hidden"] { overflow-y: hidden; }
[misc~="oy:scroll"] { overflow-y: scroll; }
[misc~="oy:visible"] { overflow-y: visible; }
[misc~="oy:clip"] { overflow-y: clip; }

@media (min-width: 640px) {
  [sm\:misc~="d:none"] { display: none; }
  [sm\:misc~="d:block"] { display: block; }
  [sm\:misc~="d:inline-block"] { display: inline-block; }
  [sm\:misc~="p:static"] { position: static; }
  [sm\:misc~="p:absolute"] { position: absolute; }
  [sm\:misc~="p:fixed"] { position: fixed; }
  [sm\:misc~="p:sticky"] { position: sticky; }
  [sm\:misc~="p:relative"] { position: relative; }
  [sm\:misc~="z:0"] { z-index: 0; }
  [sm\:misc~="z:1"] { z-index: 100; }
  [sm\:misc~="z:2"] { z-index: 500; }
  [sm\:misc~="z:3"] { z-index: 1000; }
  [sm\:misc~="z:4"] { z-index: 1500; }
  [sm\:misc~="z:5"] { z-index: 2000; }
  [sm\:misc~="ws:wrap"] { white-space: wrap; }
  [sm\:misc~="ws:nowrap"] { white-space: nowrap; }
  [sm\:misc~="ws:pre"] { white-space: pre; }
  [sm\:misc~="ws:pre-line"] { white-space: pre-line; }
  [sm\:misc~="ws:pre-wrap"] { white-space: pre-wrap; }
  [sm\:misc~="o:auto"] { overflow: auto; }
  [sm\:misc~="o:hidden"] { overflow: hidden; }
  [sm\:misc~="o:scroll"] { overflow: scroll; }
  [sm\:misc~="o:visible"] { overflow: visible; }
  [sm\:misc~="o:clip"] { overflow: clip; }
  [sm\:misc~="ox:auto"] { overflow-x: auto; }
  [sm\:misc~="ox:hidden"] { overflow-x: hidden; }
  [sm\:misc~="ox:scroll"] { overflow-x: scroll; }
  [sm\:misc~="ox:visible"] { overflow-x: visible; }
  [sm\:misc~="ox:clip"] { overflow-x: clip; }
  [sm\:misc~="oy:auto"] { overflow-y: auto; }
  [sm\:misc~="oy:hidden"] { overflow-y: hidden; }
  [sm\:misc~="oy:scroll"] { overflow-y: scroll; }
  [sm\:misc~="oy:visible"] { overflow-y: visible; }
  [sm\:misc~="oy:clip"] { overflow-y: clip; }
}
@media (min-width: 768px) {
  [md\:misc~="d:none"] { display: none; }
  [md\:misc~="d:block"] { display: block; }
  [md\:misc~="d:inline-block"] { display: inline-block; }
  [md\:misc~="p:static"] { position: static; }
  [md\:misc~="p:absolute"] { position: absolute; }
  [md\:misc~="p:fixed"] { position: fixed; }
  [md\:misc~="p:sticky"] { position: sticky; }
  [md\:misc~="p:relative"] { position: relative; }
  [md\:misc~="z:0"] { z-index: 0; }
  [md\:misc~="z:1"] { z-index: 100; }
  [md\:misc~="z:2"] { z-index: 500; }
  [md\:misc~="z:3"] { z-index: 1000; }
  [md\:misc~="z:4"] { z-index: 1500; }
  [md\:misc~="z:5"] { z-index: 2000; }
  [md\:misc~="ws:wrap"] { white-space: wrap; }
  [md\:misc~="ws:nowrap"] { white-space: nowrap; }
  [md\:misc~="ws:pre"] { white-space: pre; }
  [md\:misc~="ws:pre-line"] { white-space: pre-line; }
  [md\:misc~="ws:pre-wrap"] { white-space: pre-wrap; }
  [md\:misc~="o:auto"] { overflow: auto; }
  [md\:misc~="o:hidden"] { overflow: hidden; }
  [md\:misc~="o:scroll"] { overflow: scroll; }
  [md\:misc~="o:visible"] { overflow: visible; }
  [md\:misc~="o:clip"] { overflow: clip; }
  [md\:misc~="ox:auto"] { overflow-x: auto; }
  [md\:misc~="ox:hidden"] { overflow-x: hidden; }
  [md\:misc~="ox:scroll"] { overflow-x: scroll; }
  [md\:misc~="ox:visible"] { overflow-x: visible; }
  [md\:misc~="ox:clip"] { overflow-x: clip; }
  [md\:misc~="oy:auto"] { overflow-y: auto; }
  [md\:misc~="oy:hidden"] { overflow-y: hidden; }
  [md\:misc~="oy:scroll"] { overflow-y: scroll; }
  [md\:misc~="oy:visible"] { overflow-y: visible; }
  [md\:misc~="oy:clip"] { overflow-y: clip; }
}
@media (min-width: 1024px) {
  [lg\:misc~="d:none"] { display: none; }
  [lg\:misc~="d:block"] { display: block; }
  [lg\:misc~="d:inline-block"] { display: inline-block; }
  [lg\:misc~="p:static"] { position: static; }
  [lg\:misc~="p:absolute"] { position: absolute; }
  [lg\:misc~="p:fixed"] { position: fixed; }
  [lg\:misc~="p:sticky"] { position: sticky; }
  [lg\:misc~="p:relative"] { position: relative; }
  [lg\:misc~="z:0"] { z-index: 0; }
  [lg\:misc~="z:1"] { z-index: 100; }
  [lg\:misc~="z:2"] { z-index: 500; }
  [lg\:misc~="z:3"] { z-index: 1000; }
  [lg\:misc~="z:4"] { z-index: 1500; }
  [lg\:misc~="z:5"] { z-index: 2000; }
  [lg\:misc~="ws:wrap"] { white-space: wrap; }
  [lg\:misc~="ws:nowrap"] { white-space: nowrap; }
  [lg\:misc~="ws:pre"] { white-space: pre; }
  [lg\:misc~="ws:pre-line"] { white-space: pre-line; }
  [lg\:misc~="ws:pre-wrap"] { white-space: pre-wrap; }
  [lg\:misc~="o:auto"] { overflow: auto; }
  [lg\:misc~="o:hidden"] { overflow: hidden; }
  [lg\:misc~="o:scroll"] { overflow: scroll; }
  [lg\:misc~="o:visible"] { overflow: visible; }
  [lg\:misc~="o:clip"] { overflow: clip; }
  [lg\:misc~="ox:auto"] { overflow-x: auto; }
  [lg\:misc~="ox:hidden"] { overflow-x: hidden; }
  [lg\:misc~="ox:scroll"] { overflow-x: scroll; }
  [lg\:misc~="ox:visible"] { overflow-x: visible; }
  [lg\:misc~="ox:clip"] { overflow-x: clip; }
  [lg\:misc~="oy:auto"] { overflow-y: auto; }
  [lg\:misc~="oy:hidden"] { overflow-y: hidden; }
  [lg\:misc~="oy:scroll"] { overflow-y: scroll; }
  [lg\:misc~="oy:visible"] { overflow-y: visible; }
  [lg\:misc~="oy:clip"] { overflow-y: clip; }
}
@media (min-width: 1280px) {
  [xl\:misc~="d:none"] { display: none; }
  [xl\:misc~="d:block"] { display: block; }
  [xl\:misc~="d:inline-block"] { display: inline-block; }
  [xl\:misc~="p:static"] { position: static; }
  [xl\:misc~="p:absolute"] { position: absolute; }
  [xl\:misc~="p:fixed"] { position: fixed; }
  [xl\:misc~="p:sticky"] { position: sticky; }
  [xl\:misc~="p:relative"] { position: relative; }
  [xl\:misc~="z:0"] { z-index: 0; }
  [xl\:misc~="z:1"] { z-index: 100; }
  [xl\:misc~="z:2"] { z-index: 500; }
  [xl\:misc~="z:3"] { z-index: 1000; }
  [xl\:misc~="z:4"] { z-index: 1500; }
  [xl\:misc~="z:5"] { z-index: 2000; }
  [xl\:misc~="ws:wrap"] { white-space: wrap; }
  [xl\:misc~="ws:nowrap"] { white-space: nowrap; }
  [xl\:misc~="ws:pre"] { white-space: pre; }
  [xl\:misc~="ws:pre-line"] { white-space: pre-line; }
  [xl\:misc~="ws:pre-wrap"] { white-space: pre-wrap; }
  [xl\:misc~="o:auto"] { overflow: auto; }
  [xl\:misc~="o:hidden"] { overflow: hidden; }
  [xl\:misc~="o:scroll"] { overflow: scroll; }
  [xl\:misc~="o:visible"] { overflow: visible; }
  [xl\:misc~="o:clip"] { overflow: clip; }
  [xl\:misc~="ox:auto"] { overflow-x: auto; }
  [xl\:misc~="ox:hidden"] { overflow-x: hidden; }
  [xl\:misc~="ox:scroll"] { overflow-x: scroll; }
  [xl\:misc~="ox:visible"] { overflow-x: visible; }
  [xl\:misc~="ox:clip"] { overflow-x: clip; }
  [xl\:misc~="oy:auto"] { overflow-y: auto; }
  [xl\:misc~="oy:hidden"] { overflow-y: hidden; }
  [xl\:misc~="oy:scroll"] { overflow-y: scroll; }
  [xl\:misc~="oy:visible"] { overflow-y: visible; }
  [xl\:misc~="oy:clip"] { overflow-y: clip; }
}
@media (min-width: 1536px) {
  [xxl\:misc~="d:none"] { display: none; }
  [xxl\:misc~="d:block"] { display: block; }
  [xxl\:misc~="d:inline-block"] { display: inline-block; }
  [xxl\:misc~="p:static"] { position: static; }
  [xxl\:misc~="p:absolute"] { position: absolute; }
  [xxl\:misc~="p:fixed"] { position: fixed; }
  [xxl\:misc~="p:sticky"] { position: sticky; }
  [xxl\:misc~="p:relative"] { position: relative; }
  [xxl\:misc~="z:0"] { z-index: 0; }
  [xxl\:misc~="z:1"] { z-index: 100; }
  [xxl\:misc~="z:2"] { z-index: 500; }
  [xxl\:misc~="z:3"] { z-index: 1000; }
  [xxl\:misc~="z:4"] { z-index: 1500; }
  [xxl\:misc~="z:5"] { z-index: 2000; }
  [xxl\:misc~="ws:wrap"] { white-space: wrap; }
  [xxl\:misc~="ws:nowrap"] { white-space: nowrap; }
  [xxl\:misc~="ws:pre"] { white-space: pre; }
  [xxl\:misc~="ws:pre-line"] { white-space: pre-line; }
  [xxl\:misc~="ws:pre-wrap"] { white-space: pre-wrap; }
  [xxl\:misc~="o:auto"] { overflow: auto; }
  [xxl\:misc~="o:hidden"] { overflow: hidden; }
  [xxl\:misc~="o:scroll"] { overflow: scroll; }
  [xxl\:misc~="o:visible"] { overflow: visible; }
  [xxl\:misc~="o:clip"] { overflow: clip; }
  [xxl\:misc~="ox:auto"] { overflow-x: auto; }
  [xxl\:misc~="ox:hidden"] { overflow-x: hidden; }
  [xxl\:misc~="ox:scroll"] { overflow-x: scroll; }
  [xxl\:misc~="ox:visible"] { overflow-x: visible; }
  [xxl\:misc~="ox:clip"] { overflow-x: clip; }
  [xxl\:misc~="oy:auto"] { overflow-y: auto; }
  [xxl\:misc~="oy:hidden"] { overflow-y: hidden; }
  [xxl\:misc~="oy:scroll"] { overflow-y: scroll; }
  [xxl\:misc~="oy:visible"] { overflow-y: visible; }
  [xxl\:misc~="oy:clip"] { overflow-y: clip; }
}
/* 
 * ring utilities
 * */
/* border */
[ring*="b:full"] {
  border: 0.06rem solid;
}
[ring*="b:top"] {
  border-top: 0.06rem solid;
  border-left-style: none !important;
  border-right-style: none !important;
  border-bottom-style: none !important;
}
[ring*="b:start"] {
  border-left: 0.06rem solid;
  border-top-style: none !important;
  border-right-style: none !important;
  border-bottom-style: none !important;
}
[ring*="b:end"] {
  border-right: 0.06rem solid;
  border-top-style: none !important;
  border-left-style: none !important;
  border-bottom-style: none !important;
}
[ring*="b:bottom"] {
  border-bottom: 0.06rem solid;
  border-top-style: none !important;
  border-left-style: none !important;
  border-right-style: none !important;
}
[ring*="b:"] {
  border-color: var(--color-default-2);
}
[ring*="b:solid"]   { border-style: solid; }
[ring*="b:dashed"]  { border-style: dashed; }
[ring*="b:dotted"]  { border-style: dotted; }
[ring*="b:double"]  { border-style: double; }
[ring*="b:groove"]  { border-style: groove; }
[ring*="b:inset"]   { border-style: inset; }
[ring*="b:outset"]  { border-style: outset; }
[ring*="b:ridge"]   { border-style: ridge; }
[ring*="b:none"]    { border-style: none; }
[ring*="b:1"] { border-width: 0.06rem; }
[ring*="b:2"] { border-width: 0.1rem; }
[ring*="b:3"] { border-width: 3px; }
[ring*="b:4"] { border-width: 4px; }

[ring*="b:default"] { border-color: var(--color-default); }
[ring*="b:default-1"] { border-color: var(--color-default-1); }
[ring*="b:default-2"] { border-color: var(--color-default-2); }
[ring*="b:default-3"] { border-color: var(--color-default-3); }
[ring*="b:default-4"] { border-color: var(--color-default-4); }
[ring*="b:default-5"] { border-color: var(--color-default-5); }
[ring*="b:default-6"] { border-color: var(--color-default-6); }
[ring*="b:default-7"] { border-color: var(--color-default-7); }
[ring*="b:default-8"] { border-color: var(--color-default-8); }
[ring*="b:default-9"] { border-color: var(--color-default-9); }
[ring*="b:default-10"] { border-color: var(--color-default-10); }
[ring*="b:primary"] { border-color: var(--color-primary); }
[ring*="b:primary-1"] { border-color: var(--color-primary-1); }
[ring*="b:primary-2"] { border-color: var(--color-primary-2); }
[ring*="b:primary-3"] { border-color: var(--color-primary-3); }
[ring*="b:primary-4"] { border-color: var(--color-primary-4); }
[ring*="b:primary-5"] { border-color: var(--color-primary-5); }
[ring*="b:primary-6"] { border-color: var(--color-primary-6); }
[ring*="b:primary-7"] { border-color: var(--color-primary-7); }
[ring*="b:primary-8"] { border-color: var(--color-primary-8); }
[ring*="b:primary-9"] { border-color: var(--color-primary-9); }
[ring*="b:primary-10"] { border-color: var(--color-primary-10); }
[ring*="b:secondary"] { border-color: var(--color-secondary); }
[ring*="b:secondary-1"] { border-color: var(--color-secondary-1); }
[ring*="b:secondary-2"] { border-color: var(--color-secondary-2); }
[ring*="b:secondary-3"] { border-color: var(--color-secondary-3); }
[ring*="b:secondary-4"] { border-color: var(--color-secondary-4); }
[ring*="b:secondary-5"] { border-color: var(--color-secondary-5); }
[ring*="b:secondary-6"] { border-color: var(--color-secondary-6); }
[ring*="b:secondary-7"] { border-color: var(--color-secondary-7); }
[ring*="b:secondary-8"] { border-color: var(--color-secondary-8); }
[ring*="b:secondary-9"] { border-color: var(--color-secondary-9); }
[ring*="b:secondary-10"] { border-color: var(--color-secondary-10); }
[ring*="b:dark"] { border-color: var(--color-dark); }
[ring*="b:dark-1"] { border-color: var(--color-dark-1); }
[ring*="b:dark-2"] { border-color: var(--color-dark-2); }
[ring*="b:dark-3"] { border-color: var(--color-dark-3); }
[ring*="b:dark-4"] { border-color: var(--color-dark-4); }
[ring*="b:dark-5"] { border-color: var(--color-dark-5); }
[ring*="b:dark-6"] { border-color: var(--color-dark-6); }
[ring*="b:dark-7"] { border-color: var(--color-dark-7); }
[ring*="b:dark-8"] { border-color: var(--color-dark-8); }
[ring*="b:dark-9"] { border-color: var(--color-dark-9); }
[ring*="b:dark-10"] { border-color: var(--color-dark-10); }
[ring*="b:light"] { border-color: var(--color-light); }
[ring*="b:light-1"] { border-color: var(--color-light-1); }
[ring*="b:light-2"] { border-color: var(--color-light-2); }
[ring*="b:light-3"] { border-color: var(--color-light-3); }
[ring*="b:light-4"] { border-color: var(--color-light-4); }
[ring*="b:light-5"] { border-color: var(--color-light-5); }
[ring*="b:light-6"] { border-color: var(--color-light-6); }
[ring*="b:light-7"] { border-color: var(--color-light-7); }
[ring*="b:light-8"] { border-color: var(--color-light-8); }
[ring*="b:light-9"] { border-color: var(--color-light-9); }
[ring*="b:light-10"] { border-color: var(--color-light-10); }
[ring*="b:white"] { border-color: var(--color-white); }
[ring*="b:white-1"] { border-color: var(--color-white-1); }
[ring*="b:white-2"] { border-color: var(--color-white-2); }
[ring*="b:white-3"] { border-color: var(--color-white-3); }
[ring*="b:white-4"] { border-color: var(--color-white-4); }
[ring*="b:white-5"] { border-color: var(--color-white-5); }
[ring*="b:white-6"] { border-color: var(--color-white-6); }
[ring*="b:white-7"] { border-color: var(--color-white-7); }
[ring*="b:white-8"] { border-color: var(--color-white-8); }
[ring*="b:white-9"] { border-color: var(--color-white-9); }
[ring*="b:white-10"] { border-color: var(--color-white-10); }
[ring*="b:black"] { border-color: var(--color-black); }
[ring*="b:black-1"] { border-color: var(--color-black-1); }
[ring*="b:black-2"] { border-color: var(--color-black-2); }
[ring*="b:black-3"] { border-color: var(--color-black-3); }
[ring*="b:black-4"] { border-color: var(--color-black-4); }
[ring*="b:black-5"] { border-color: var(--color-black-5); }
[ring*="b:black-6"] { border-color: var(--color-black-6); }
[ring*="b:black-7"] { border-color: var(--color-black-7); }
[ring*="b:black-8"] { border-color: var(--color-black-8); }
[ring*="b:black-9"] { border-color: var(--color-black-9); }
[ring*="b:black-10"] { border-color: var(--color-black-10); }
/* outline */
[ring*="o:full"] {
  outline: 0.06rem solid;
}
[ring*="o:"] {
  outline-color: var(--color-default-2);
}
[ring*="o:solid"]   { outline-style: solid; }
[ring*="o:dashed"]  { outline-style: dashed; }
[ring*="o:dotted"]  { outline-style: dotted; }
[ring*="o:double"]  { outline-style: double; }
[ring*="o:groove"]  { outline-style: groove; }
[ring*="o:inset"]   { outline-style: inset; }
[ring*="o:outset"]  { outline-style: outset; }
[ring*="o:ridge"]   { outline-style: ridge; }
[ring*="o:none"]    { outline-style: none; }
[ring*="o:1"] { outline-width: 0.06rem; }
[ring*="o:2"] { outline-width: 0.1rem; }
[ring*="o:3"] { outline-width: 3px; }
[ring*="o:4"] { outline-width: 4px; }

[ring*="o:default"] { outline-color: var(--color-default); }
[ring*="o:default-1"] { outline-color: var(--color-default-1); }
[ring*="o:default-2"] { outline-color: var(--color-default-2); }
[ring*="o:default-3"] { outline-color: var(--color-default-3); }
[ring*="o:default-4"] { outline-color: var(--color-default-4); }
[ring*="o:default-5"] { outline-color: var(--color-default-5); }
[ring*="o:default-6"] { outline-color: var(--color-default-6); }
[ring*="o:default-7"] { outline-color: var(--color-default-7); }
[ring*="o:default-8"] { outline-color: var(--color-default-8); }
[ring*="o:default-9"] { outline-color: var(--color-default-9); }
[ring*="o:default-10"] { outline-color: var(--color-default-10); }
[ring*="o:primary"] { outline-color: var(--color-primary); }
[ring*="o:primary-1"] { outline-color: var(--color-primary-1); }
[ring*="o:primary-2"] { outline-color: var(--color-primary-2); }
[ring*="o:primary-3"] { outline-color: var(--color-primary-3); }
[ring*="o:primary-4"] { outline-color: var(--color-primary-4); }
[ring*="o:primary-5"] { outline-color: var(--color-primary-5); }
[ring*="o:primary-6"] { outline-color: var(--color-primary-6); }
[ring*="o:primary-7"] { outline-color: var(--color-primary-7); }
[ring*="o:primary-8"] { outline-color: var(--color-primary-8); }
[ring*="o:primary-9"] { outline-color: var(--color-primary-9); }
[ring*="o:primary-10"] { outline-color: var(--color-primary-10); }
[ring*="o:secondary"] { outline-color: var(--color-secondary); }
[ring*="o:secondary-1"] { outline-color: var(--color-secondary-1); }
[ring*="o:secondary-2"] { outline-color: var(--color-secondary-2); }
[ring*="o:secondary-3"] { outline-color: var(--color-secondary-3); }
[ring*="o:secondary-4"] { outline-color: var(--color-secondary-4); }
[ring*="o:secondary-5"] { outline-color: var(--color-secondary-5); }
[ring*="o:secondary-6"] { outline-color: var(--color-secondary-6); }
[ring*="o:secondary-7"] { outline-color: var(--color-secondary-7); }
[ring*="o:secondary-8"] { outline-color: var(--color-secondary-8); }
[ring*="o:secondary-9"] { outline-color: var(--color-secondary-9); }
[ring*="o:secondary-10"] { outline-color: var(--color-secondary-10); }
[ring*="o:dark"] { outline-color: var(--color-dark); }
[ring*="o:dark-1"] { outline-color: var(--color-dark-1); }
[ring*="o:dark-2"] { outline-color: var(--color-dark-2); }
[ring*="o:dark-3"] { outline-color: var(--color-dark-3); }
[ring*="o:dark-4"] { outline-color: var(--color-dark-4); }
[ring*="o:dark-5"] { outline-color: var(--color-dark-5); }
[ring*="o:dark-6"] { outline-color: var(--color-dark-6); }
[ring*="o:dark-7"] { outline-color: var(--color-dark-7); }
[ring*="o:dark-8"] { outline-color: var(--color-dark-8); }
[ring*="o:dark-9"] { outline-color: var(--color-dark-9); }
[ring*="o:dark-10"] { outline-color: var(--color-dark-10); }
[ring*="o:light"] { outline-color: var(--color-light); }
[ring*="o:light-1"] { outline-color: var(--color-light-1); }
[ring*="o:light-2"] { outline-color: var(--color-light-2); }
[ring*="o:light-3"] { outline-color: var(--color-light-3); }
[ring*="o:light-4"] { outline-color: var(--color-light-4); }
[ring*="o:light-5"] { outline-color: var(--color-light-5); }
[ring*="o:light-6"] { outline-color: var(--color-light-6); }
[ring*="o:light-7"] { outline-color: var(--color-light-7); }
[ring*="o:light-8"] { outline-color: var(--color-light-8); }
[ring*="o:light-9"] { outline-color: var(--color-light-9); }
[ring*="o:light-10"] { outline-color: var(--color-light-10); }
[ring*="o:white"] { outline-color: var(--color-white); }
[ring*="o:white-1"] { outline-color: var(--color-white-1); }
[ring*="o:white-2"] { outline-color: var(--color-white-2); }
[ring*="o:white-3"] { outline-color: var(--color-white-3); }
[ring*="o:white-4"] { outline-color: var(--color-white-4); }
[ring*="o:white-5"] { outline-color: var(--color-white-5); }
[ring*="o:white-6"] { outline-color: var(--color-white-6); }
[ring*="o:white-7"] { outline-color: var(--color-white-7); }
[ring*="o:white-8"] { outline-color: var(--color-white-8); }
[ring*="o:white-9"] { outline-color: var(--color-white-9); }
[ring*="o:white-10"] { outline-color: var(--color-white-10); }
[ring*="o:black"] { outline-color: var(--color-black); }
[ring*="o:black-1"] { outline-color: var(--color-black-1); }
[ring*="o:black-2"] { outline-color: var(--color-black-2); }
[ring*="o:black-3"] { outline-color: var(--color-black-3); }
[ring*="o:black-4"] { outline-color: var(--color-black-4); }
[ring*="o:black-5"] { outline-color: var(--color-black-5); }
[ring*="o:black-6"] { outline-color: var(--color-black-6); }
[ring*="o:black-7"] { outline-color: var(--color-black-7); }
[ring*="o:black-8"] { outline-color: var(--color-black-8); }
[ring*="o:black-9"] { outline-color: var(--color-black-9); }
[ring*="o:black-10"] { outline-color: var(--color-black-10); }

/* shadow */
[ring~="s:full"] { box-shadow: 0 0 0.2rem var(--color-default-1); }
[ring~="s:top"] { box-shadow: 0 -0.1rem 0.2rem var(--color-default-1); }
[ring~="s:start"] { box-shadow: -0.1rem 0 0.2rem var(--color-default-1); }
[ring~="s:end"] { box-shadow: 0.1rem 0 0.2rem var(--color-default-1); }
[ring~="s:bottom"] { box-shadow: 0 0.1rem 0.2rem var(--color-default-1); }
[ring~="s:full"][ring~="s:lg"]{box-shadow:0 0 0.4rem var(--color-default-1);}
[ring~="s:top"][ring~="s:lg"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-1);}
[ring~="s:start"][ring~="s:lg"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:end"][ring~="s:lg"]{box-shadow:0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:bottom"][ring~="s:lg"]{box-shadow:0 0.1rem 0.4rem var(--color-default-1);}
[ring~="s:full"][ring~="s:sm"]{box-shadow:0 0 0.1rem var(--color-default-2);}
[ring~="s:top"][ring~="s:sm"]{box-shadow:0 -0.05rem 0.1rem var(--color-default-2);}
[ring~="s:start"][ring~="s:sm"]{box-shadow:-0.05rem 0 0.1rem var(--color-default-2);}
[ring~="s:end"][ring~="s:sm"]{box-shadow:0.05rem 0 0.1rem var(--color-default-2);}
[ring~="s:bottom"][ring~="s:sm"]{box-shadow:0 0.05rem 0.1rem var(--color-default-2);}
[ring~="s:full"][ring~="s:default-1"]{box-shadow:0 0 0.4rem var(--color-default-1);}
[ring~="s:top"][ring~="s:default-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-1);}
[ring~="s:start"][ring~="s:default-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:end"][ring~="s:default-1"]{box-shadow:0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:bottom"][ring~="s:default-1"]{box-shadow:0 0.1rem 0.4rem var(--color-default-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-1"]{box-shadow:0 0 0.4rem var(--color-default-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-1"]{box-shadow:0.1rem 0 0.4rem var(--color-default-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-1"]{box-shadow:0 0.1rem 0.4rem var(--color-default-1);}
[ring~="s:full"][ring~="s:default-2"]{box-shadow:0 0 0.4rem var(--color-default-2);}
[ring~="s:top"][ring~="s:default-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-2);}
[ring~="s:start"][ring~="s:default-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-2);}
[ring~="s:end"][ring~="s:default-2"]{box-shadow:0.1rem 0 0.4rem var(--color-default-2);}
[ring~="s:bottom"][ring~="s:default-2"]{box-shadow:0 0.1rem 0.4rem var(--color-default-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-2"]{box-shadow:0 0 0.4rem var(--color-default-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-2"]{box-shadow:0.1rem 0 0.4rem var(--color-default-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-2"]{box-shadow:0 0.1rem 0.4rem var(--color-default-2);}
[ring~="s:full"][ring~="s:default-3"]{box-shadow:0 0 0.4rem var(--color-default-3);}
[ring~="s:top"][ring~="s:default-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-3);}
[ring~="s:start"][ring~="s:default-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-3);}
[ring~="s:end"][ring~="s:default-3"]{box-shadow:0.1rem 0 0.4rem var(--color-default-3);}
[ring~="s:bottom"][ring~="s:default-3"]{box-shadow:0 0.1rem 0.4rem var(--color-default-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-3"]{box-shadow:0 0 0.4rem var(--color-default-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-3"]{box-shadow:0.1rem 0 0.4rem var(--color-default-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-3"]{box-shadow:0 0.1rem 0.4rem var(--color-default-3);}
[ring~="s:full"][ring~="s:default-4"]{box-shadow:0 0 0.4rem var(--color-default-4);}
[ring~="s:top"][ring~="s:default-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-4);}
[ring~="s:start"][ring~="s:default-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-4);}
[ring~="s:end"][ring~="s:default-4"]{box-shadow:0.1rem 0 0.4rem var(--color-default-4);}
[ring~="s:bottom"][ring~="s:default-4"]{box-shadow:0 0.1rem 0.4rem var(--color-default-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-4"]{box-shadow:0 0 0.4rem var(--color-default-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-4"]{box-shadow:0.1rem 0 0.4rem var(--color-default-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-4"]{box-shadow:0 0.1rem 0.4rem var(--color-default-4);}
[ring~="s:full"][ring~="s:default-5"]{box-shadow:0 0 0.4rem var(--color-default-5);}
[ring~="s:top"][ring~="s:default-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-5);}
[ring~="s:start"][ring~="s:default-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-5);}
[ring~="s:end"][ring~="s:default-5"]{box-shadow:0.1rem 0 0.4rem var(--color-default-5);}
[ring~="s:bottom"][ring~="s:default-5"]{box-shadow:0 0.1rem 0.4rem var(--color-default-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-5"]{box-shadow:0 0 0.4rem var(--color-default-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-5"]{box-shadow:0.1rem 0 0.4rem var(--color-default-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-5"]{box-shadow:0 0.1rem 0.4rem var(--color-default-5);}
[ring~="s:full"][ring~="s:default-6"]{box-shadow:0 0 0.4rem var(--color-default-6);}
[ring~="s:top"][ring~="s:default-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-6);}
[ring~="s:start"][ring~="s:default-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-6);}
[ring~="s:end"][ring~="s:default-6"]{box-shadow:0.1rem 0 0.4rem var(--color-default-6);}
[ring~="s:bottom"][ring~="s:default-6"]{box-shadow:0 0.1rem 0.4rem var(--color-default-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-6"]{box-shadow:0 0 0.4rem var(--color-default-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-6"]{box-shadow:0.1rem 0 0.4rem var(--color-default-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-6"]{box-shadow:0 0.1rem 0.4rem var(--color-default-6);}
[ring~="s:full"][ring~="s:default-7"]{box-shadow:0 0 0.4rem var(--color-default-7);}
[ring~="s:top"][ring~="s:default-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-7);}
[ring~="s:start"][ring~="s:default-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-7);}
[ring~="s:end"][ring~="s:default-7"]{box-shadow:0.1rem 0 0.4rem var(--color-default-7);}
[ring~="s:bottom"][ring~="s:default-7"]{box-shadow:0 0.1rem 0.4rem var(--color-default-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-7"]{box-shadow:0 0 0.4rem var(--color-default-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-7"]{box-shadow:0.1rem 0 0.4rem var(--color-default-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-7"]{box-shadow:0 0.1rem 0.4rem var(--color-default-7);}
[ring~="s:full"][ring~="s:default-8"]{box-shadow:0 0 0.4rem var(--color-default-8);}
[ring~="s:top"][ring~="s:default-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-8);}
[ring~="s:start"][ring~="s:default-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-8);}
[ring~="s:end"][ring~="s:default-8"]{box-shadow:0.1rem 0 0.4rem var(--color-default-8);}
[ring~="s:bottom"][ring~="s:default-8"]{box-shadow:0 0.1rem 0.4rem var(--color-default-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-8"]{box-shadow:0 0 0.4rem var(--color-default-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-8"]{box-shadow:0.1rem 0 0.4rem var(--color-default-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-8"]{box-shadow:0 0.1rem 0.4rem var(--color-default-8);}
[ring~="s:full"][ring~="s:default-9"]{box-shadow:0 0 0.4rem var(--color-default-9);}
[ring~="s:top"][ring~="s:default-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-9);}
[ring~="s:start"][ring~="s:default-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-9);}
[ring~="s:end"][ring~="s:default-9"]{box-shadow:0.1rem 0 0.4rem var(--color-default-9);}
[ring~="s:bottom"][ring~="s:default-9"]{box-shadow:0 0.1rem 0.4rem var(--color-default-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-9"]{box-shadow:0 0 0.4rem var(--color-default-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-9"]{box-shadow:0.1rem 0 0.4rem var(--color-default-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-9"]{box-shadow:0 0.1rem 0.4rem var(--color-default-9);}
[ring~="s:full"][ring~="s:default-10"]{box-shadow:0 0 0.4rem var(--color-default-10);}
[ring~="s:top"][ring~="s:default-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-10);}
[ring~="s:start"][ring~="s:default-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-10);}
[ring~="s:end"][ring~="s:default-10"]{box-shadow:0.1rem 0 0.4rem var(--color-default-10);}
[ring~="s:bottom"][ring~="s:default-10"]{box-shadow:0 0.1rem 0.4rem var(--color-default-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:default-10"]{box-shadow:0 0 0.4rem var(--color-default-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:default-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-default-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:default-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-default-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:default-10"]{box-shadow:0.1rem 0 0.4rem var(--color-default-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:default-10"]{box-shadow:0 0.1rem 0.4rem var(--color-default-10);}
[ring~="s:full"][ring~="s:primary-1"]{box-shadow:0 0 0.4rem var(--color-primary-1);}
[ring~="s:top"][ring~="s:primary-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-1);}
[ring~="s:start"][ring~="s:primary-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-1);}
[ring~="s:end"][ring~="s:primary-1"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-1);}
[ring~="s:bottom"][ring~="s:primary-1"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-1"]{box-shadow:0 0 0.4rem var(--color-primary-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-1"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-1"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-1);}
[ring~="s:full"][ring~="s:primary-2"]{box-shadow:0 0 0.4rem var(--color-primary-2);}
[ring~="s:top"][ring~="s:primary-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-2);}
[ring~="s:start"][ring~="s:primary-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-2);}
[ring~="s:end"][ring~="s:primary-2"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-2);}
[ring~="s:bottom"][ring~="s:primary-2"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-2"]{box-shadow:0 0 0.4rem var(--color-primary-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-2"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-2"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-2);}
[ring~="s:full"][ring~="s:primary-3"]{box-shadow:0 0 0.4rem var(--color-primary-3);}
[ring~="s:top"][ring~="s:primary-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-3);}
[ring~="s:start"][ring~="s:primary-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-3);}
[ring~="s:end"][ring~="s:primary-3"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-3);}
[ring~="s:bottom"][ring~="s:primary-3"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-3"]{box-shadow:0 0 0.4rem var(--color-primary-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-3"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-3"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-3);}
[ring~="s:full"][ring~="s:primary-4"]{box-shadow:0 0 0.4rem var(--color-primary-4);}
[ring~="s:top"][ring~="s:primary-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-4);}
[ring~="s:start"][ring~="s:primary-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-4);}
[ring~="s:end"][ring~="s:primary-4"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-4);}
[ring~="s:bottom"][ring~="s:primary-4"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-4"]{box-shadow:0 0 0.4rem var(--color-primary-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-4"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-4"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-4);}
[ring~="s:full"][ring~="s:primary-5"]{box-shadow:0 0 0.4rem var(--color-primary-5);}
[ring~="s:top"][ring~="s:primary-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-5);}
[ring~="s:start"][ring~="s:primary-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-5);}
[ring~="s:end"][ring~="s:primary-5"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-5);}
[ring~="s:bottom"][ring~="s:primary-5"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-5"]{box-shadow:0 0 0.4rem var(--color-primary-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-5"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-5"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-5);}
[ring~="s:full"][ring~="s:primary-6"]{box-shadow:0 0 0.4rem var(--color-primary-6);}
[ring~="s:top"][ring~="s:primary-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-6);}
[ring~="s:start"][ring~="s:primary-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-6);}
[ring~="s:end"][ring~="s:primary-6"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-6);}
[ring~="s:bottom"][ring~="s:primary-6"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-6"]{box-shadow:0 0 0.4rem var(--color-primary-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-6"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-6"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-6);}
[ring~="s:full"][ring~="s:primary-7"]{box-shadow:0 0 0.4rem var(--color-primary-7);}
[ring~="s:top"][ring~="s:primary-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-7);}
[ring~="s:start"][ring~="s:primary-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-7);}
[ring~="s:end"][ring~="s:primary-7"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-7);}
[ring~="s:bottom"][ring~="s:primary-7"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-7"]{box-shadow:0 0 0.4rem var(--color-primary-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-7"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-7"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-7);}
[ring~="s:full"][ring~="s:primary-8"]{box-shadow:0 0 0.4rem var(--color-primary-8);}
[ring~="s:top"][ring~="s:primary-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-8);}
[ring~="s:start"][ring~="s:primary-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-8);}
[ring~="s:end"][ring~="s:primary-8"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-8);}
[ring~="s:bottom"][ring~="s:primary-8"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-8"]{box-shadow:0 0 0.4rem var(--color-primary-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-8"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-8"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-8);}
[ring~="s:full"][ring~="s:primary-9"]{box-shadow:0 0 0.4rem var(--color-primary-9);}
[ring~="s:top"][ring~="s:primary-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-9);}
[ring~="s:start"][ring~="s:primary-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-9);}
[ring~="s:end"][ring~="s:primary-9"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-9);}
[ring~="s:bottom"][ring~="s:primary-9"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-9"]{box-shadow:0 0 0.4rem var(--color-primary-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-9"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-9"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-9);}
[ring~="s:full"][ring~="s:primary-10"]{box-shadow:0 0 0.4rem var(--color-primary-10);}
[ring~="s:top"][ring~="s:primary-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-10);}
[ring~="s:start"][ring~="s:primary-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-10);}
[ring~="s:end"][ring~="s:primary-10"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-10);}
[ring~="s:bottom"][ring~="s:primary-10"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:primary-10"]{box-shadow:0 0 0.4rem var(--color-primary-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:primary-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-primary-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:primary-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-primary-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:primary-10"]{box-shadow:0.1rem 0 0.4rem var(--color-primary-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:primary-10"]{box-shadow:0 0.1rem 0.4rem var(--color-primary-10);}
[ring~="s:full"][ring~="s:secondary-1"]{box-shadow:0 0 0.4rem var(--color-secondary-1);}
[ring~="s:top"][ring~="s:secondary-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-1);}
[ring~="s:start"][ring~="s:secondary-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-1);}
[ring~="s:end"][ring~="s:secondary-1"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-1);}
[ring~="s:bottom"][ring~="s:secondary-1"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-1"]{box-shadow:0 0 0.4rem var(--color-secondary-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-1"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-1"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-1);}
[ring~="s:full"][ring~="s:secondary-2"]{box-shadow:0 0 0.4rem var(--color-secondary-2);}
[ring~="s:top"][ring~="s:secondary-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-2);}
[ring~="s:start"][ring~="s:secondary-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-2);}
[ring~="s:end"][ring~="s:secondary-2"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-2);}
[ring~="s:bottom"][ring~="s:secondary-2"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-2"]{box-shadow:0 0 0.4rem var(--color-secondary-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-2"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-2"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-2);}
[ring~="s:full"][ring~="s:secondary-3"]{box-shadow:0 0 0.4rem var(--color-secondary-3);}
[ring~="s:top"][ring~="s:secondary-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-3);}
[ring~="s:start"][ring~="s:secondary-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-3);}
[ring~="s:end"][ring~="s:secondary-3"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-3);}
[ring~="s:bottom"][ring~="s:secondary-3"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-3"]{box-shadow:0 0 0.4rem var(--color-secondary-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-3"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-3"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-3);}
[ring~="s:full"][ring~="s:secondary-4"]{box-shadow:0 0 0.4rem var(--color-secondary-4);}
[ring~="s:top"][ring~="s:secondary-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-4);}
[ring~="s:start"][ring~="s:secondary-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-4);}
[ring~="s:end"][ring~="s:secondary-4"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-4);}
[ring~="s:bottom"][ring~="s:secondary-4"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-4"]{box-shadow:0 0 0.4rem var(--color-secondary-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-4"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-4"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-4);}
[ring~="s:full"][ring~="s:secondary-5"]{box-shadow:0 0 0.4rem var(--color-secondary-5);}
[ring~="s:top"][ring~="s:secondary-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-5);}
[ring~="s:start"][ring~="s:secondary-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-5);}
[ring~="s:end"][ring~="s:secondary-5"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-5);}
[ring~="s:bottom"][ring~="s:secondary-5"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-5"]{box-shadow:0 0 0.4rem var(--color-secondary-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-5"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-5"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-5);}
[ring~="s:full"][ring~="s:secondary-6"]{box-shadow:0 0 0.4rem var(--color-secondary-6);}
[ring~="s:top"][ring~="s:secondary-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-6);}
[ring~="s:start"][ring~="s:secondary-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-6);}
[ring~="s:end"][ring~="s:secondary-6"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-6);}
[ring~="s:bottom"][ring~="s:secondary-6"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-6"]{box-shadow:0 0 0.4rem var(--color-secondary-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-6"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-6"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-6);}
[ring~="s:full"][ring~="s:secondary-7"]{box-shadow:0 0 0.4rem var(--color-secondary-7);}
[ring~="s:top"][ring~="s:secondary-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-7);}
[ring~="s:start"][ring~="s:secondary-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-7);}
[ring~="s:end"][ring~="s:secondary-7"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-7);}
[ring~="s:bottom"][ring~="s:secondary-7"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-7"]{box-shadow:0 0 0.4rem var(--color-secondary-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-7"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-7"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-7);}
[ring~="s:full"][ring~="s:secondary-8"]{box-shadow:0 0 0.4rem var(--color-secondary-8);}
[ring~="s:top"][ring~="s:secondary-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-8);}
[ring~="s:start"][ring~="s:secondary-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-8);}
[ring~="s:end"][ring~="s:secondary-8"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-8);}
[ring~="s:bottom"][ring~="s:secondary-8"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-8"]{box-shadow:0 0 0.4rem var(--color-secondary-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-8"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-8"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-8);}
[ring~="s:full"][ring~="s:secondary-9"]{box-shadow:0 0 0.4rem var(--color-secondary-9);}
[ring~="s:top"][ring~="s:secondary-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-9);}
[ring~="s:start"][ring~="s:secondary-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-9);}
[ring~="s:end"][ring~="s:secondary-9"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-9);}
[ring~="s:bottom"][ring~="s:secondary-9"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-9"]{box-shadow:0 0 0.4rem var(--color-secondary-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-9"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-9"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-9);}
[ring~="s:full"][ring~="s:secondary-10"]{box-shadow:0 0 0.4rem var(--color-secondary-10);}
[ring~="s:top"][ring~="s:secondary-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-10);}
[ring~="s:start"][ring~="s:secondary-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-10);}
[ring~="s:end"][ring~="s:secondary-10"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-10);}
[ring~="s:bottom"][ring~="s:secondary-10"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:secondary-10"]{box-shadow:0 0 0.4rem var(--color-secondary-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:secondary-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-secondary-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:secondary-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-secondary-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:secondary-10"]{box-shadow:0.1rem 0 0.4rem var(--color-secondary-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:secondary-10"]{box-shadow:0 0.1rem 0.4rem var(--color-secondary-10);}
[ring~="s:full"][ring~="s:dark-1"]{box-shadow:0 0 0.4rem var(--color-dark-1);}
[ring~="s:top"][ring~="s:dark-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-1);}
[ring~="s:start"][ring~="s:dark-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-1);}
[ring~="s:end"][ring~="s:dark-1"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-1);}
[ring~="s:bottom"][ring~="s:dark-1"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-1"]{box-shadow:0 0 0.4rem var(--color-dark-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-1"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-1"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-1);}
[ring~="s:full"][ring~="s:dark-2"]{box-shadow:0 0 0.4rem var(--color-dark-2);}
[ring~="s:top"][ring~="s:dark-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-2);}
[ring~="s:start"][ring~="s:dark-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-2);}
[ring~="s:end"][ring~="s:dark-2"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-2);}
[ring~="s:bottom"][ring~="s:dark-2"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-2"]{box-shadow:0 0 0.4rem var(--color-dark-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-2"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-2"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-2);}
[ring~="s:full"][ring~="s:dark-3"]{box-shadow:0 0 0.4rem var(--color-dark-3);}
[ring~="s:top"][ring~="s:dark-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-3);}
[ring~="s:start"][ring~="s:dark-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-3);}
[ring~="s:end"][ring~="s:dark-3"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-3);}
[ring~="s:bottom"][ring~="s:dark-3"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-3"]{box-shadow:0 0 0.4rem var(--color-dark-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-3"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-3"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-3);}
[ring~="s:full"][ring~="s:dark-4"]{box-shadow:0 0 0.4rem var(--color-dark-4);}
[ring~="s:top"][ring~="s:dark-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-4);}
[ring~="s:start"][ring~="s:dark-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-4);}
[ring~="s:end"][ring~="s:dark-4"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-4);}
[ring~="s:bottom"][ring~="s:dark-4"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-4"]{box-shadow:0 0 0.4rem var(--color-dark-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-4"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-4"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-4);}
[ring~="s:full"][ring~="s:dark-5"]{box-shadow:0 0 0.4rem var(--color-dark-5);}
[ring~="s:top"][ring~="s:dark-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-5);}
[ring~="s:start"][ring~="s:dark-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-5);}
[ring~="s:end"][ring~="s:dark-5"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-5);}
[ring~="s:bottom"][ring~="s:dark-5"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-5"]{box-shadow:0 0 0.4rem var(--color-dark-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-5"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-5"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-5);}
[ring~="s:full"][ring~="s:dark-6"]{box-shadow:0 0 0.4rem var(--color-dark-6);}
[ring~="s:top"][ring~="s:dark-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-6);}
[ring~="s:start"][ring~="s:dark-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-6);}
[ring~="s:end"][ring~="s:dark-6"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-6);}
[ring~="s:bottom"][ring~="s:dark-6"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-6"]{box-shadow:0 0 0.4rem var(--color-dark-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-6"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-6"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-6);}
[ring~="s:full"][ring~="s:dark-7"]{box-shadow:0 0 0.4rem var(--color-dark-7);}
[ring~="s:top"][ring~="s:dark-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-7);}
[ring~="s:start"][ring~="s:dark-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-7);}
[ring~="s:end"][ring~="s:dark-7"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-7);}
[ring~="s:bottom"][ring~="s:dark-7"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-7"]{box-shadow:0 0 0.4rem var(--color-dark-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-7"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-7"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-7);}
[ring~="s:full"][ring~="s:dark-8"]{box-shadow:0 0 0.4rem var(--color-dark-8);}
[ring~="s:top"][ring~="s:dark-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-8);}
[ring~="s:start"][ring~="s:dark-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-8);}
[ring~="s:end"][ring~="s:dark-8"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-8);}
[ring~="s:bottom"][ring~="s:dark-8"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-8"]{box-shadow:0 0 0.4rem var(--color-dark-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-8"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-8"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-8);}
[ring~="s:full"][ring~="s:dark-9"]{box-shadow:0 0 0.4rem var(--color-dark-9);}
[ring~="s:top"][ring~="s:dark-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-9);}
[ring~="s:start"][ring~="s:dark-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-9);}
[ring~="s:end"][ring~="s:dark-9"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-9);}
[ring~="s:bottom"][ring~="s:dark-9"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-9"]{box-shadow:0 0 0.4rem var(--color-dark-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-9"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-9"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-9);}
[ring~="s:full"][ring~="s:dark-10"]{box-shadow:0 0 0.4rem var(--color-dark-10);}
[ring~="s:top"][ring~="s:dark-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-10);}
[ring~="s:start"][ring~="s:dark-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-10);}
[ring~="s:end"][ring~="s:dark-10"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-10);}
[ring~="s:bottom"][ring~="s:dark-10"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:dark-10"]{box-shadow:0 0 0.4rem var(--color-dark-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:dark-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-dark-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:dark-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-dark-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:dark-10"]{box-shadow:0.1rem 0 0.4rem var(--color-dark-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:dark-10"]{box-shadow:0 0.1rem 0.4rem var(--color-dark-10);}
[ring~="s:full"][ring~="s:light-1"]{box-shadow:0 0 0.4rem var(--color-light-1);}
[ring~="s:top"][ring~="s:light-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-1);}
[ring~="s:start"][ring~="s:light-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-1);}
[ring~="s:end"][ring~="s:light-1"]{box-shadow:0.1rem 0 0.4rem var(--color-light-1);}
[ring~="s:bottom"][ring~="s:light-1"]{box-shadow:0 0.1rem 0.4rem var(--color-light-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-1"]{box-shadow:0 0 0.4rem var(--color-light-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-1"]{box-shadow:0.1rem 0 0.4rem var(--color-light-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-1"]{box-shadow:0 0.1rem 0.4rem var(--color-light-1);}
[ring~="s:full"][ring~="s:light-2"]{box-shadow:0 0 0.4rem var(--color-light-2);}
[ring~="s:top"][ring~="s:light-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-2);}
[ring~="s:start"][ring~="s:light-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-2);}
[ring~="s:end"][ring~="s:light-2"]{box-shadow:0.1rem 0 0.4rem var(--color-light-2);}
[ring~="s:bottom"][ring~="s:light-2"]{box-shadow:0 0.1rem 0.4rem var(--color-light-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-2"]{box-shadow:0 0 0.4rem var(--color-light-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-2"]{box-shadow:0.1rem 0 0.4rem var(--color-light-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-2"]{box-shadow:0 0.1rem 0.4rem var(--color-light-2);}
[ring~="s:full"][ring~="s:light-3"]{box-shadow:0 0 0.4rem var(--color-light-3);}
[ring~="s:top"][ring~="s:light-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-3);}
[ring~="s:start"][ring~="s:light-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-3);}
[ring~="s:end"][ring~="s:light-3"]{box-shadow:0.1rem 0 0.4rem var(--color-light-3);}
[ring~="s:bottom"][ring~="s:light-3"]{box-shadow:0 0.1rem 0.4rem var(--color-light-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-3"]{box-shadow:0 0 0.4rem var(--color-light-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-3"]{box-shadow:0.1rem 0 0.4rem var(--color-light-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-3"]{box-shadow:0 0.1rem 0.4rem var(--color-light-3);}
[ring~="s:full"][ring~="s:light-4"]{box-shadow:0 0 0.4rem var(--color-light-4);}
[ring~="s:top"][ring~="s:light-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-4);}
[ring~="s:start"][ring~="s:light-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-4);}
[ring~="s:end"][ring~="s:light-4"]{box-shadow:0.1rem 0 0.4rem var(--color-light-4);}
[ring~="s:bottom"][ring~="s:light-4"]{box-shadow:0 0.1rem 0.4rem var(--color-light-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-4"]{box-shadow:0 0 0.4rem var(--color-light-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-4"]{box-shadow:0.1rem 0 0.4rem var(--color-light-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-4"]{box-shadow:0 0.1rem 0.4rem var(--color-light-4);}
[ring~="s:full"][ring~="s:light-5"]{box-shadow:0 0 0.4rem var(--color-light-5);}
[ring~="s:top"][ring~="s:light-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-5);}
[ring~="s:start"][ring~="s:light-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-5);}
[ring~="s:end"][ring~="s:light-5"]{box-shadow:0.1rem 0 0.4rem var(--color-light-5);}
[ring~="s:bottom"][ring~="s:light-5"]{box-shadow:0 0.1rem 0.4rem var(--color-light-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-5"]{box-shadow:0 0 0.4rem var(--color-light-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-5"]{box-shadow:0.1rem 0 0.4rem var(--color-light-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-5"]{box-shadow:0 0.1rem 0.4rem var(--color-light-5);}
[ring~="s:full"][ring~="s:light-6"]{box-shadow:0 0 0.4rem var(--color-light-6);}
[ring~="s:top"][ring~="s:light-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-6);}
[ring~="s:start"][ring~="s:light-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-6);}
[ring~="s:end"][ring~="s:light-6"]{box-shadow:0.1rem 0 0.4rem var(--color-light-6);}
[ring~="s:bottom"][ring~="s:light-6"]{box-shadow:0 0.1rem 0.4rem var(--color-light-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-6"]{box-shadow:0 0 0.4rem var(--color-light-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-6"]{box-shadow:0.1rem 0 0.4rem var(--color-light-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-6"]{box-shadow:0 0.1rem 0.4rem var(--color-light-6);}
[ring~="s:full"][ring~="s:light-7"]{box-shadow:0 0 0.4rem var(--color-light-7);}
[ring~="s:top"][ring~="s:light-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-7);}
[ring~="s:start"][ring~="s:light-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-7);}
[ring~="s:end"][ring~="s:light-7"]{box-shadow:0.1rem 0 0.4rem var(--color-light-7);}
[ring~="s:bottom"][ring~="s:light-7"]{box-shadow:0 0.1rem 0.4rem var(--color-light-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-7"]{box-shadow:0 0 0.4rem var(--color-light-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-7"]{box-shadow:0.1rem 0 0.4rem var(--color-light-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-7"]{box-shadow:0 0.1rem 0.4rem var(--color-light-7);}
[ring~="s:full"][ring~="s:light-8"]{box-shadow:0 0 0.4rem var(--color-light-8);}
[ring~="s:top"][ring~="s:light-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-8);}
[ring~="s:start"][ring~="s:light-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-8);}
[ring~="s:end"][ring~="s:light-8"]{box-shadow:0.1rem 0 0.4rem var(--color-light-8);}
[ring~="s:bottom"][ring~="s:light-8"]{box-shadow:0 0.1rem 0.4rem var(--color-light-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-8"]{box-shadow:0 0 0.4rem var(--color-light-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-8"]{box-shadow:0.1rem 0 0.4rem var(--color-light-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-8"]{box-shadow:0 0.1rem 0.4rem var(--color-light-8);}
[ring~="s:full"][ring~="s:light-9"]{box-shadow:0 0 0.4rem var(--color-light-9);}
[ring~="s:top"][ring~="s:light-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-9);}
[ring~="s:start"][ring~="s:light-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-9);}
[ring~="s:end"][ring~="s:light-9"]{box-shadow:0.1rem 0 0.4rem var(--color-light-9);}
[ring~="s:bottom"][ring~="s:light-9"]{box-shadow:0 0.1rem 0.4rem var(--color-light-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-9"]{box-shadow:0 0 0.4rem var(--color-light-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-9"]{box-shadow:0.1rem 0 0.4rem var(--color-light-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-9"]{box-shadow:0 0.1rem 0.4rem var(--color-light-9);}
[ring~="s:full"][ring~="s:light-10"]{box-shadow:0 0 0.4rem var(--color-light-10);}
[ring~="s:top"][ring~="s:light-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-10);}
[ring~="s:start"][ring~="s:light-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-10);}
[ring~="s:end"][ring~="s:light-10"]{box-shadow:0.1rem 0 0.4rem var(--color-light-10);}
[ring~="s:bottom"][ring~="s:light-10"]{box-shadow:0 0.1rem 0.4rem var(--color-light-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:light-10"]{box-shadow:0 0 0.4rem var(--color-light-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:light-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-light-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:light-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-light-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:light-10"]{box-shadow:0.1rem 0 0.4rem var(--color-light-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:light-10"]{box-shadow:0 0.1rem 0.4rem var(--color-light-10);}
[ring~="s:full"][ring~="s:white-1"]{box-shadow:0 0 0.4rem var(--color-white-1);}
[ring~="s:top"][ring~="s:white-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-1);}
[ring~="s:start"][ring~="s:white-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-1);}
[ring~="s:end"][ring~="s:white-1"]{box-shadow:0.1rem 0 0.4rem var(--color-white-1);}
[ring~="s:bottom"][ring~="s:white-1"]{box-shadow:0 0.1rem 0.4rem var(--color-white-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-1"]{box-shadow:0 0 0.4rem var(--color-white-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-1"]{box-shadow:0.1rem 0 0.4rem var(--color-white-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-1"]{box-shadow:0 0.1rem 0.4rem var(--color-white-1);}
[ring~="s:full"][ring~="s:white-2"]{box-shadow:0 0 0.4rem var(--color-white-2);}
[ring~="s:top"][ring~="s:white-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-2);}
[ring~="s:start"][ring~="s:white-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-2);}
[ring~="s:end"][ring~="s:white-2"]{box-shadow:0.1rem 0 0.4rem var(--color-white-2);}
[ring~="s:bottom"][ring~="s:white-2"]{box-shadow:0 0.1rem 0.4rem var(--color-white-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-2"]{box-shadow:0 0 0.4rem var(--color-white-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-2"]{box-shadow:0.1rem 0 0.4rem var(--color-white-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-2"]{box-shadow:0 0.1rem 0.4rem var(--color-white-2);}
[ring~="s:full"][ring~="s:white-3"]{box-shadow:0 0 0.4rem var(--color-white-3);}
[ring~="s:top"][ring~="s:white-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-3);}
[ring~="s:start"][ring~="s:white-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-3);}
[ring~="s:end"][ring~="s:white-3"]{box-shadow:0.1rem 0 0.4rem var(--color-white-3);}
[ring~="s:bottom"][ring~="s:white-3"]{box-shadow:0 0.1rem 0.4rem var(--color-white-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-3"]{box-shadow:0 0 0.4rem var(--color-white-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-3"]{box-shadow:0.1rem 0 0.4rem var(--color-white-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-3"]{box-shadow:0 0.1rem 0.4rem var(--color-white-3);}
[ring~="s:full"][ring~="s:white-4"]{box-shadow:0 0 0.4rem var(--color-white-4);}
[ring~="s:top"][ring~="s:white-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-4);}
[ring~="s:start"][ring~="s:white-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-4);}
[ring~="s:end"][ring~="s:white-4"]{box-shadow:0.1rem 0 0.4rem var(--color-white-4);}
[ring~="s:bottom"][ring~="s:white-4"]{box-shadow:0 0.1rem 0.4rem var(--color-white-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-4"]{box-shadow:0 0 0.4rem var(--color-white-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-4"]{box-shadow:0.1rem 0 0.4rem var(--color-white-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-4"]{box-shadow:0 0.1rem 0.4rem var(--color-white-4);}
[ring~="s:full"][ring~="s:white-5"]{box-shadow:0 0 0.4rem var(--color-white-5);}
[ring~="s:top"][ring~="s:white-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-5);}
[ring~="s:start"][ring~="s:white-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-5);}
[ring~="s:end"][ring~="s:white-5"]{box-shadow:0.1rem 0 0.4rem var(--color-white-5);}
[ring~="s:bottom"][ring~="s:white-5"]{box-shadow:0 0.1rem 0.4rem var(--color-white-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-5"]{box-shadow:0 0 0.4rem var(--color-white-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-5"]{box-shadow:0.1rem 0 0.4rem var(--color-white-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-5"]{box-shadow:0 0.1rem 0.4rem var(--color-white-5);}
[ring~="s:full"][ring~="s:white-6"]{box-shadow:0 0 0.4rem var(--color-white-6);}
[ring~="s:top"][ring~="s:white-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-6);}
[ring~="s:start"][ring~="s:white-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-6);}
[ring~="s:end"][ring~="s:white-6"]{box-shadow:0.1rem 0 0.4rem var(--color-white-6);}
[ring~="s:bottom"][ring~="s:white-6"]{box-shadow:0 0.1rem 0.4rem var(--color-white-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-6"]{box-shadow:0 0 0.4rem var(--color-white-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-6"]{box-shadow:0.1rem 0 0.4rem var(--color-white-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-6"]{box-shadow:0 0.1rem 0.4rem var(--color-white-6);}
[ring~="s:full"][ring~="s:white-7"]{box-shadow:0 0 0.4rem var(--color-white-7);}
[ring~="s:top"][ring~="s:white-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-7);}
[ring~="s:start"][ring~="s:white-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-7);}
[ring~="s:end"][ring~="s:white-7"]{box-shadow:0.1rem 0 0.4rem var(--color-white-7);}
[ring~="s:bottom"][ring~="s:white-7"]{box-shadow:0 0.1rem 0.4rem var(--color-white-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-7"]{box-shadow:0 0 0.4rem var(--color-white-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-7"]{box-shadow:0.1rem 0 0.4rem var(--color-white-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-7"]{box-shadow:0 0.1rem 0.4rem var(--color-white-7);}
[ring~="s:full"][ring~="s:white-8"]{box-shadow:0 0 0.4rem var(--color-white-8);}
[ring~="s:top"][ring~="s:white-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-8);}
[ring~="s:start"][ring~="s:white-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-8);}
[ring~="s:end"][ring~="s:white-8"]{box-shadow:0.1rem 0 0.4rem var(--color-white-8);}
[ring~="s:bottom"][ring~="s:white-8"]{box-shadow:0 0.1rem 0.4rem var(--color-white-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-8"]{box-shadow:0 0 0.4rem var(--color-white-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-8"]{box-shadow:0.1rem 0 0.4rem var(--color-white-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-8"]{box-shadow:0 0.1rem 0.4rem var(--color-white-8);}
[ring~="s:full"][ring~="s:white-9"]{box-shadow:0 0 0.4rem var(--color-white-9);}
[ring~="s:top"][ring~="s:white-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-9);}
[ring~="s:start"][ring~="s:white-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-9);}
[ring~="s:end"][ring~="s:white-9"]{box-shadow:0.1rem 0 0.4rem var(--color-white-9);}
[ring~="s:bottom"][ring~="s:white-9"]{box-shadow:0 0.1rem 0.4rem var(--color-white-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-9"]{box-shadow:0 0 0.4rem var(--color-white-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-9"]{box-shadow:0.1rem 0 0.4rem var(--color-white-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-9"]{box-shadow:0 0.1rem 0.4rem var(--color-white-9);}
[ring~="s:full"][ring~="s:white-10"]{box-shadow:0 0 0.4rem var(--color-white-10);}
[ring~="s:top"][ring~="s:white-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-10);}
[ring~="s:start"][ring~="s:white-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-10);}
[ring~="s:end"][ring~="s:white-10"]{box-shadow:0.1rem 0 0.4rem var(--color-white-10);}
[ring~="s:bottom"][ring~="s:white-10"]{box-shadow:0 0.1rem 0.4rem var(--color-white-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:white-10"]{box-shadow:0 0 0.4rem var(--color-white-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:white-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-white-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:white-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-white-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:white-10"]{box-shadow:0.1rem 0 0.4rem var(--color-white-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:white-10"]{box-shadow:0 0.1rem 0.4rem var(--color-white-10);}
[ring~="s:full"][ring~="s:black-1"]{box-shadow:0 0 0.4rem var(--color-black-1);}
[ring~="s:top"][ring~="s:black-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-1);}
[ring~="s:start"][ring~="s:black-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-1);}
[ring~="s:end"][ring~="s:black-1"]{box-shadow:0.1rem 0 0.4rem var(--color-black-1);}
[ring~="s:bottom"][ring~="s:black-1"]{box-shadow:0 0.1rem 0.4rem var(--color-black-1);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-1"]{box-shadow:0 0 0.4rem var(--color-black-1);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-1"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-1);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-1"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-1);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-1"]{box-shadow:0.1rem 0 0.4rem var(--color-black-1);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-1"]{box-shadow:0 0.1rem 0.4rem var(--color-black-1);}
[ring~="s:full"][ring~="s:black-2"]{box-shadow:0 0 0.4rem var(--color-black-2);}
[ring~="s:top"][ring~="s:black-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-2);}
[ring~="s:start"][ring~="s:black-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-2);}
[ring~="s:end"][ring~="s:black-2"]{box-shadow:0.1rem 0 0.4rem var(--color-black-2);}
[ring~="s:bottom"][ring~="s:black-2"]{box-shadow:0 0.1rem 0.4rem var(--color-black-2);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-2"]{box-shadow:0 0 0.4rem var(--color-black-2);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-2"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-2);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-2"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-2);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-2"]{box-shadow:0.1rem 0 0.4rem var(--color-black-2);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-2"]{box-shadow:0 0.1rem 0.4rem var(--color-black-2);}
[ring~="s:full"][ring~="s:black-3"]{box-shadow:0 0 0.4rem var(--color-black-3);}
[ring~="s:top"][ring~="s:black-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-3);}
[ring~="s:start"][ring~="s:black-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-3);}
[ring~="s:end"][ring~="s:black-3"]{box-shadow:0.1rem 0 0.4rem var(--color-black-3);}
[ring~="s:bottom"][ring~="s:black-3"]{box-shadow:0 0.1rem 0.4rem var(--color-black-3);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-3"]{box-shadow:0 0 0.4rem var(--color-black-3);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-3"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-3);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-3"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-3);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-3"]{box-shadow:0.1rem 0 0.4rem var(--color-black-3);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-3"]{box-shadow:0 0.1rem 0.4rem var(--color-black-3);}
[ring~="s:full"][ring~="s:black-4"]{box-shadow:0 0 0.4rem var(--color-black-4);}
[ring~="s:top"][ring~="s:black-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-4);}
[ring~="s:start"][ring~="s:black-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-4);}
[ring~="s:end"][ring~="s:black-4"]{box-shadow:0.1rem 0 0.4rem var(--color-black-4);}
[ring~="s:bottom"][ring~="s:black-4"]{box-shadow:0 0.1rem 0.4rem var(--color-black-4);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-4"]{box-shadow:0 0 0.4rem var(--color-black-4);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-4"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-4);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-4"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-4);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-4"]{box-shadow:0.1rem 0 0.4rem var(--color-black-4);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-4"]{box-shadow:0 0.1rem 0.4rem var(--color-black-4);}
[ring~="s:full"][ring~="s:black-5"]{box-shadow:0 0 0.4rem var(--color-black-5);}
[ring~="s:top"][ring~="s:black-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-5);}
[ring~="s:start"][ring~="s:black-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-5);}
[ring~="s:end"][ring~="s:black-5"]{box-shadow:0.1rem 0 0.4rem var(--color-black-5);}
[ring~="s:bottom"][ring~="s:black-5"]{box-shadow:0 0.1rem 0.4rem var(--color-black-5);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-5"]{box-shadow:0 0 0.4rem var(--color-black-5);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-5"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-5);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-5"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-5);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-5"]{box-shadow:0.1rem 0 0.4rem var(--color-black-5);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-5"]{box-shadow:0 0.1rem 0.4rem var(--color-black-5);}
[ring~="s:full"][ring~="s:black-6"]{box-shadow:0 0 0.4rem var(--color-black-6);}
[ring~="s:top"][ring~="s:black-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-6);}
[ring~="s:start"][ring~="s:black-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-6);}
[ring~="s:end"][ring~="s:black-6"]{box-shadow:0.1rem 0 0.4rem var(--color-black-6);}
[ring~="s:bottom"][ring~="s:black-6"]{box-shadow:0 0.1rem 0.4rem var(--color-black-6);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-6"]{box-shadow:0 0 0.4rem var(--color-black-6);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-6"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-6);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-6"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-6);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-6"]{box-shadow:0.1rem 0 0.4rem var(--color-black-6);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-6"]{box-shadow:0 0.1rem 0.4rem var(--color-black-6);}
[ring~="s:full"][ring~="s:black-7"]{box-shadow:0 0 0.4rem var(--color-black-7);}
[ring~="s:top"][ring~="s:black-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-7);}
[ring~="s:start"][ring~="s:black-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-7);}
[ring~="s:end"][ring~="s:black-7"]{box-shadow:0.1rem 0 0.4rem var(--color-black-7);}
[ring~="s:bottom"][ring~="s:black-7"]{box-shadow:0 0.1rem 0.4rem var(--color-black-7);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-7"]{box-shadow:0 0 0.4rem var(--color-black-7);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-7"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-7);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-7"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-7);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-7"]{box-shadow:0.1rem 0 0.4rem var(--color-black-7);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-7"]{box-shadow:0 0.1rem 0.4rem var(--color-black-7);}
[ring~="s:full"][ring~="s:black-8"]{box-shadow:0 0 0.4rem var(--color-black-8);}
[ring~="s:top"][ring~="s:black-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-8);}
[ring~="s:start"][ring~="s:black-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-8);}
[ring~="s:end"][ring~="s:black-8"]{box-shadow:0.1rem 0 0.4rem var(--color-black-8);}
[ring~="s:bottom"][ring~="s:black-8"]{box-shadow:0 0.1rem 0.4rem var(--color-black-8);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-8"]{box-shadow:0 0 0.4rem var(--color-black-8);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-8"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-8);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-8"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-8);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-8"]{box-shadow:0.1rem 0 0.4rem var(--color-black-8);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-8"]{box-shadow:0 0.1rem 0.4rem var(--color-black-8);}
[ring~="s:full"][ring~="s:black-9"]{box-shadow:0 0 0.4rem var(--color-black-9);}
[ring~="s:top"][ring~="s:black-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-9);}
[ring~="s:start"][ring~="s:black-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-9);}
[ring~="s:end"][ring~="s:black-9"]{box-shadow:0.1rem 0 0.4rem var(--color-black-9);}
[ring~="s:bottom"][ring~="s:black-9"]{box-shadow:0 0.1rem 0.4rem var(--color-black-9);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-9"]{box-shadow:0 0 0.4rem var(--color-black-9);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-9"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-9);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-9"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-9);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-9"]{box-shadow:0.1rem 0 0.4rem var(--color-black-9);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-9"]{box-shadow:0 0.1rem 0.4rem var(--color-black-9);}
[ring~="s:full"][ring~="s:black-10"]{box-shadow:0 0 0.4rem var(--color-black-10);}
[ring~="s:top"][ring~="s:black-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-10);}
[ring~="s:start"][ring~="s:black-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-10);}
[ring~="s:end"][ring~="s:black-10"]{box-shadow:0.1rem 0 0.4rem var(--color-black-10);}
[ring~="s:bottom"][ring~="s:black-10"]{box-shadow:0 0.1rem 0.4rem var(--color-black-10);}
[ring~="s:full"][ring~="s:lg"][ring~="s:black-10"]{box-shadow:0 0 0.4rem var(--color-black-10);}
[ring~="s:top"][ring~="s:lg"][ring~="s:black-10"]{box-shadow:0 -0.1rem 0.4rem var(--color-black-10);}
[ring~="s:start"][ring~="s:lg"][ring~="s:black-10"]{box-shadow:-0.1rem 0 0.4rem var(--color-black-10);}
[ring~="s:end"][ring~="s:lg"][ring~="s:black-10"]{box-shadow:0.1rem 0 0.4rem var(--color-black-10);}
[ring~="s:bottom"][ring~="s:lg"][ring~="s:black-10"]{box-shadow:0 0.1rem 0.4rem var(--color-black-10);}

/* responsive borders: md:ring="b:full", "b:bottom", "b:dashed", "b:2", "b:none"
 * (sides, style and width — colors and shadows are not responsive; set the color in ring="…") */
@media (min-width: 640px) {
  [sm\:ring*="b:"] { border-style: solid !important; border-width: 0.06rem !important; }
  :where([sm\:ring*="b:"]) { border-color: var(--color-default-2); }
  [sm\:ring*="b:dashed"] { border-style: dashed !important; }
  [sm\:ring*="b:dotted"] { border-style: dotted !important; }
  [sm\:ring*="b:double"] { border-style: double !important; }
  [sm\:ring*="b:2"] { border-width: 0.1rem !important; }
  [sm\:ring*="b:3"] { border-width: 3px !important; }
  [sm\:ring*="b:4"] { border-width: 4px !important; }
  [sm\:ring*="b:top"]    { border-right-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [sm\:ring*="b:end"]    { border-top-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [sm\:ring*="b:bottom"] { border-top-width: 0 !important; border-right-width: 0 !important; border-left-width: 0 !important; }
  [sm\:ring*="b:start"]  { border-top-width: 0 !important; border-right-width: 0 !important; border-bottom-width: 0 !important; }
  [sm\:ring*="b:none"] { border-style: none !important; }
}
@media (min-width: 768px) {
  [md\:ring*="b:"] { border-style: solid !important; border-width: 0.06rem !important; }
  :where([md\:ring*="b:"]) { border-color: var(--color-default-2); }
  [md\:ring*="b:dashed"] { border-style: dashed !important; }
  [md\:ring*="b:dotted"] { border-style: dotted !important; }
  [md\:ring*="b:double"] { border-style: double !important; }
  [md\:ring*="b:2"] { border-width: 0.1rem !important; }
  [md\:ring*="b:3"] { border-width: 3px !important; }
  [md\:ring*="b:4"] { border-width: 4px !important; }
  [md\:ring*="b:top"]    { border-right-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [md\:ring*="b:end"]    { border-top-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [md\:ring*="b:bottom"] { border-top-width: 0 !important; border-right-width: 0 !important; border-left-width: 0 !important; }
  [md\:ring*="b:start"]  { border-top-width: 0 !important; border-right-width: 0 !important; border-bottom-width: 0 !important; }
  [md\:ring*="b:none"] { border-style: none !important; }
}
@media (min-width: 1024px) {
  [lg\:ring*="b:"] { border-style: solid !important; border-width: 0.06rem !important; }
  :where([lg\:ring*="b:"]) { border-color: var(--color-default-2); }
  [lg\:ring*="b:dashed"] { border-style: dashed !important; }
  [lg\:ring*="b:dotted"] { border-style: dotted !important; }
  [lg\:ring*="b:double"] { border-style: double !important; }
  [lg\:ring*="b:2"] { border-width: 0.1rem !important; }
  [lg\:ring*="b:3"] { border-width: 3px !important; }
  [lg\:ring*="b:4"] { border-width: 4px !important; }
  [lg\:ring*="b:top"]    { border-right-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [lg\:ring*="b:end"]    { border-top-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [lg\:ring*="b:bottom"] { border-top-width: 0 !important; border-right-width: 0 !important; border-left-width: 0 !important; }
  [lg\:ring*="b:start"]  { border-top-width: 0 !important; border-right-width: 0 !important; border-bottom-width: 0 !important; }
  [lg\:ring*="b:none"] { border-style: none !important; }
}
@media (min-width: 1280px) {
  [xl\:ring*="b:"] { border-style: solid !important; border-width: 0.06rem !important; }
  :where([xl\:ring*="b:"]) { border-color: var(--color-default-2); }
  [xl\:ring*="b:dashed"] { border-style: dashed !important; }
  [xl\:ring*="b:dotted"] { border-style: dotted !important; }
  [xl\:ring*="b:double"] { border-style: double !important; }
  [xl\:ring*="b:2"] { border-width: 0.1rem !important; }
  [xl\:ring*="b:3"] { border-width: 3px !important; }
  [xl\:ring*="b:4"] { border-width: 4px !important; }
  [xl\:ring*="b:top"]    { border-right-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [xl\:ring*="b:end"]    { border-top-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [xl\:ring*="b:bottom"] { border-top-width: 0 !important; border-right-width: 0 !important; border-left-width: 0 !important; }
  [xl\:ring*="b:start"]  { border-top-width: 0 !important; border-right-width: 0 !important; border-bottom-width: 0 !important; }
  [xl\:ring*="b:none"] { border-style: none !important; }
}
@media (min-width: 1536px) {
  [xxl\:ring*="b:"] { border-style: solid !important; border-width: 0.06rem !important; }
  :where([xxl\:ring*="b:"]) { border-color: var(--color-default-2); }
  [xxl\:ring*="b:dashed"] { border-style: dashed !important; }
  [xxl\:ring*="b:dotted"] { border-style: dotted !important; }
  [xxl\:ring*="b:double"] { border-style: double !important; }
  [xxl\:ring*="b:2"] { border-width: 0.1rem !important; }
  [xxl\:ring*="b:3"] { border-width: 3px !important; }
  [xxl\:ring*="b:4"] { border-width: 4px !important; }
  [xxl\:ring*="b:top"]    { border-right-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [xxl\:ring*="b:end"]    { border-top-width: 0 !important; border-bottom-width: 0 !important; border-left-width: 0 !important; }
  [xxl\:ring*="b:bottom"] { border-top-width: 0 !important; border-right-width: 0 !important; border-left-width: 0 !important; }
  [xxl\:ring*="b:start"]  { border-top-width: 0 !important; border-right-width: 0 !important; border-bottom-width: 0 !important; }
  [xxl\:ring*="b:none"] { border-style: none !important; }
}
/* SIZE ///////// */
[size~="w:auto"] { width: auto; }
[size~="w:full"] { width: 100%; }
[size~="w:expand"] {width: auto; flex: 1;}
[size~="h:auto"] { height: auto; }
[size~="h:full"] { height: 100%; }
[size~="h:expand"] { height: auto; flex: 1; }
[size~="w:1/2"] { width: var(--size-wh-1-2); }
[size~="h:1/2"] { height: var(--size-wh-1-2); }
[size~="w:1/3"] { width: var(--size-wh-1-3); }
[size~="h:1/3"] { height: var(--size-wh-1-3); }
[size~="w:2/3"] { width: var(--size-wh-2-3); }
[size~="h:2/3"] { height: var(--size-wh-2-3); }
[size~="w:1/4"] { width: var(--size-wh-1-4); }
[size~="h:1/4"] { height: var(--size-wh-1-4); }
[size~="w:2/4"] { width: var(--size-wh-2-4); }
[size~="h:2/4"] { height: var(--size-wh-2-4); }
[size~="w:3/4"] { width: var(--size-wh-3-4); }
[size~="h:3/4"] { height: var(--size-wh-3-4); }
[size~="w:1/5"] { width: var(--size-wh-1-5); }
[size~="h:1/5"] { height: var(--size-wh-1-5); }
[size~="w:2/5"] { width: var(--size-wh-2-5); }
[size~="h:2/5"] { height: var(--size-wh-2-5); }
[size~="w:3/5"] { width: var(--size-wh-3-5); }
[size~="h:3/5"] { height: var(--size-wh-3-5); }
[size~="w:4/5"] { width: var(--size-wh-4-5); }
[size~="h:4/5"] { height: var(--size-wh-4-5); }
[size~="w:1/6"] { width: var(--size-wh-1-6); }
[size~="h:1/6"] { height: var(--size-wh-1-6); }
[size~="w:5/6"] { width: var(--size-wh-5-6); }
[size~="h:5/6"] { height: var(--size-wh-5-6); }
[size~="w:1/8"] { width: var(--size-wh-1-8); }
[size~="h:1/8"] { height: var(--size-wh-1-8); }
[size~="w:2/8"] { width: var(--size-wh-2-8); }
[size~="h:2/8"] { height: var(--size-wh-2-8); }
[size~="w:3/8"] { width: var(--size-wh-3-8); }
[size~="h:3/8"] { height: var(--size-wh-3-8); }
[size~="w:4/8"] { width: var(--size-wh-4-8); }
[size~="h:4/8"] { height: var(--size-wh-4-8); }
[size~="w:5/8"] { width: var(--size-wh-5-8); }
[size~="h:5/8"] { height: var(--size-wh-5-8); }
[size~="w:6/8"] { width: var(--size-wh-6-8); }
[size~="h:6/8"] { height: var(--size-wh-6-8); }
[size~="w:7/8"] { width: var(--size-wh-7-8); }
[size~="h:7/8"] { height: var(--size-wh-7-8); }
[size~="w:1/10"] { width: var(--size-wh-1-10); }
[size~="h:1/10"] { height: var(--size-wh-1-10); }
[size~="w:2/10"] { width: var(--size-wh-2-10); }
[size~="h:2/10"] { height: var(--size-wh-2-10); }
[size~="w:3/10"] { width: var(--size-wh-3-10); }
[size~="h:3/10"] { height: var(--size-wh-3-10); }
[size~="w:4/10"] { width: var(--size-wh-4-10); }
[size~="h:4/10"] { height: var(--size-wh-4-10); }
[size~="w:5/10"] { width: var(--size-wh-5-10); }
[size~="h:5/10"] { height: var(--size-wh-5-10); }
[size~="w:6/10"] { width: var(--size-wh-6-10); }
[size~="h:6/10"] { height: var(--size-wh-6-10); }
[size~="w:7/10"] { width: var(--size-wh-7-10); }
[size~="h:7/10"] { height: var(--size-wh-7-10); }
[size~="w:8/10"] { width: var(--size-wh-8-10); }
[size~="h:8/10"] { height: var(--size-wh-8-10); }
[size~="w:9/10"] { width: var(--size-wh-9-10); }
[size~="h:9/10"] { height: var(--size-wh-9-10); }
[size~="w:1/12"] { width: var(--size-wh-1-12); }
[size~="h:1/12"] { height: var(--size-wh-1-12); }
[size~="w:2/12"] { width: var(--size-wh-2-12); }
[size~="h:2/12"] { height: var(--size-wh-2-12); }
[size~="w:3/12"] { width: var(--size-wh-3-12); }
[size~="h:3/12"] { height: var(--size-wh-3-12); }
[size~="w:4/12"] { width: var(--size-wh-4-12); }
[size~="h:4/12"] { height: var(--size-wh-4-12); }
[size~="w:5/12"] { width: var(--size-wh-5-12); }
[size~="h:5/12"] { height: var(--size-wh-5-12); }
[size~="w:6/12"] { width: var(--size-wh-6-12); }
[size~="h:6/12"] { height: var(--size-wh-6-12); }
[size~="w:7/12"] { width: var(--size-wh-7-12); }
[size~="h:7/12"] { height: var(--size-wh-7-12); }
[size~="w:8/12"] { width: var(--size-wh-8-12); }
[size~="h:8/12"] { height: var(--size-wh-8-12); }
[size~="w:9/12"] { width: var(--size-wh-9-12); }
[size~="h:9/12"] { height: var(--size-wh-9-12); }
[size~="w:10/12"] { width: var(--size-wh-10-12); }
[size~="h:10/12"] { height: var(--size-wh-10-12); }
[size~="w:11/12"] { width: var(--size-wh-11-12); }
[size~="h:11/12"] { height: var(--size-wh-11-12); }
[size~="w:auto"] { width: var(--size-wh-auto); }
[size~="h:auto"] { height: var(--size-wh-auto); }
[size~="w:min"] { width: var(--size-wh-min); }
[size~="h:min"] { height: var(--size-wh-min); }
[size~="w:max"] { width: var(--size-wh-max); }
[size~="h:max"] { height: var(--size-wh-max); }
[size~="w:fit"] { width: var(--size-wh-fit); }
[size~="h:fit"] { height: var(--size-wh-fit); }
[size~="w:full"] { width: var(--size-wh-full); }
[size~="h:full"] { height: var(--size-wh-full); }

[size~="p:0"] { padding: var(--size-pm-0); }
[size~="m:0"] { margin: var(--size-pm-0); }
[size~="pt:0"] {  padding-top: var(--size-pm-0);  }
[size~="mt:0"] {  margin-top: var(--size-pm-0);  }
[size~="ps:0"] {  padding-left: var(--size-pm-0);  }
[size~="ms:0"] {  margin-left: var(--size-pm-0);  }
[size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
[size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
[size~="pe:0"] {  padding-right: var(--size-pm-0);  }
[size~="me:0"] {  margin-right: var(--size-pm-0);  }
[size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
[size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
[size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
[size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
[size~="p:0.5"] { padding: var(--size-pm-0-5); }
[size~="m:0.5"] { margin: var(--size-pm-0-5); }
[size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
[size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
[size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
[size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
[size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
[size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
[size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
[size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
[size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
[size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
[size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
[size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
[size~="p:1"] { padding: var(--size-pm-1); }
[size~="m:1"] { margin: var(--size-pm-1); }
[size~="pt:1"] {  padding-top: var(--size-pm-1);  }
[size~="mt:1"] {  margin-top: var(--size-pm-1);  }
[size~="ps:1"] {  padding-left: var(--size-pm-1);  }
[size~="ms:1"] {  margin-left: var(--size-pm-1);  }
[size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
[size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
[size~="pe:1"] {  padding-right: var(--size-pm-1);  }
[size~="me:1"] {  margin-right: var(--size-pm-1);  }
[size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
[size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
[size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
[size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
[size~="p:1.5"] { padding: var(--size-pm-1-5); }
[size~="m:1.5"] { margin: var(--size-pm-1-5); }
[size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
[size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
[size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
[size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
[size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
[size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
[size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
[size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
[size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
[size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
[size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
[size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
[size~="p:2"] { padding: var(--size-pm-2); }
[size~="m:2"] { margin: var(--size-pm-2); }
[size~="pt:2"] {  padding-top: var(--size-pm-2);  }
[size~="mt:2"] {  margin-top: var(--size-pm-2);  }
[size~="ps:2"] {  padding-left: var(--size-pm-2);  }
[size~="ms:2"] {  margin-left: var(--size-pm-2);  }
[size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
[size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
[size~="pe:2"] {  padding-right: var(--size-pm-2);  }
[size~="me:2"] {  margin-right: var(--size-pm-2);  }
[size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
[size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
[size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
[size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
[size~="p:2.5"] { padding: var(--size-pm-2-5); }
[size~="m:2.5"] { margin: var(--size-pm-2-5); }
[size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
[size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
[size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
[size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
[size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
[size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
[size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
[size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
[size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
[size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
[size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
[size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
[size~="p:3"] { padding: var(--size-pm-3); }
[size~="m:3"] { margin: var(--size-pm-3); }
[size~="pt:3"] {  padding-top: var(--size-pm-3);  }
[size~="mt:3"] {  margin-top: var(--size-pm-3);  }
[size~="ps:3"] {  padding-left: var(--size-pm-3);  }
[size~="ms:3"] {  margin-left: var(--size-pm-3);  }
[size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
[size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
[size~="pe:3"] {  padding-right: var(--size-pm-3);  }
[size~="me:3"] {  margin-right: var(--size-pm-3);  }
[size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
[size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
[size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
[size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
[size~="p:4"] { padding: var(--size-pm-4); }
[size~="m:4"] { margin: var(--size-pm-4); }
[size~="pt:4"] {  padding-top: var(--size-pm-4);  }
[size~="mt:4"] {  margin-top: var(--size-pm-4);  }
[size~="ps:4"] {  padding-left: var(--size-pm-4);  }
[size~="ms:4"] {  margin-left: var(--size-pm-4);  }
[size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
[size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
[size~="pe:4"] {  padding-right: var(--size-pm-4);  }
[size~="me:4"] {  margin-right: var(--size-pm-4);  }
[size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
[size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
[size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
[size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
[size~="p:5"] { padding: var(--size-pm-5); }
[size~="m:5"] { margin: var(--size-pm-5); }
[size~="pt:5"] {  padding-top: var(--size-pm-5);  }
[size~="mt:5"] {  margin-top: var(--size-pm-5);  }
[size~="ps:5"] {  padding-left: var(--size-pm-5);  }
[size~="ms:5"] {  margin-left: var(--size-pm-5);  }
[size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
[size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
[size~="pe:5"] {  padding-right: var(--size-pm-5);  }
[size~="me:5"] {  margin-right: var(--size-pm-5);  }
[size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
[size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
[size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
[size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
[size~="p:6"] { padding: var(--size-pm-6); }
[size~="m:6"] { margin: var(--size-pm-6); }
[size~="pt:6"] {  padding-top: var(--size-pm-6);  }
[size~="mt:6"] {  margin-top: var(--size-pm-6);  }
[size~="ps:6"] {  padding-left: var(--size-pm-6);  }
[size~="ms:6"] {  margin-left: var(--size-pm-6);  }
[size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
[size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
[size~="pe:6"] {  padding-right: var(--size-pm-6);  }
[size~="me:6"] {  margin-right: var(--size-pm-6);  }
[size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
[size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
[size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
[size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
[size~="p:7"] { padding: var(--size-pm-7); }
[size~="m:7"] { margin: var(--size-pm-7); }
[size~="pt:7"] {  padding-top: var(--size-pm-7);  }
[size~="mt:7"] {  margin-top: var(--size-pm-7);  }
[size~="ps:7"] {  padding-left: var(--size-pm-7);  }
[size~="ms:7"] {  margin-left: var(--size-pm-7);  }
[size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
[size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
[size~="pe:7"] {  padding-right: var(--size-pm-7);  }
[size~="me:7"] {  margin-right: var(--size-pm-7);  }
[size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
[size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
[size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
[size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
[size~="p:8"] { padding: var(--size-pm-8); }
[size~="m:8"] { margin: var(--size-pm-8); }
[size~="pt:8"] {  padding-top: var(--size-pm-8);  }
[size~="mt:8"] {  margin-top: var(--size-pm-8);  }
[size~="ps:8"] {  padding-left: var(--size-pm-8);  }
[size~="ms:8"] {  margin-left: var(--size-pm-8);  }
[size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
[size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
[size~="pe:8"] {  padding-right: var(--size-pm-8);  }
[size~="me:8"] {  margin-right: var(--size-pm-8);  }
[size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
[size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
[size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
[size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
[size~="p:9"] { padding: var(--size-pm-9); }
[size~="m:9"] { margin: var(--size-pm-9); }
[size~="pt:9"] {  padding-top: var(--size-pm-9);  }
[size~="mt:9"] {  margin-top: var(--size-pm-9);  }
[size~="ps:9"] {  padding-left: var(--size-pm-9);  }
[size~="ms:9"] {  margin-left: var(--size-pm-9);  }
[size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
[size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
[size~="pe:9"] {  padding-right: var(--size-pm-9);  }
[size~="me:9"] {  margin-right: var(--size-pm-9);  }
[size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
[size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
[size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
[size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
[size~="p:10"] { padding: var(--size-pm-10); }
[size~="m:10"] { margin: var(--size-pm-10); }
[size~="pt:10"] {  padding-top: var(--size-pm-10);  }
[size~="mt:10"] {  margin-top: var(--size-pm-10);  }
[size~="ps:10"] {  padding-left: var(--size-pm-10);  }
[size~="ms:10"] {  margin-left: var(--size-pm-10);  }
[size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
[size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
[size~="pe:10"] {  padding-right: var(--size-pm-10);  }
[size~="me:10"] {  margin-right: var(--size-pm-10);  }
[size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
[size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
[size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
[size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
[size~="p:auto"] { padding: var(--size-pm-auto); }
[size~="m:auto"] { margin: var(--size-pm-auto); }
[size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
[size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
[size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
[size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
[size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
[size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
[size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
[size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
[size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
[size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
[size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
[size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }


@media (min-width: 640px) {
  [sm\:size~="w:auto"] { width: auto; }
  [sm\:size~="w:full"] { width: 100%; }
  [sm\:size~="w:expand"] {width: auto; flex: 1;}
  [sm\:size~="h:auto"] { height: auto; }
  [sm\:size~="h:full"] { height: 100%; }
  [sm\:size~="h:expand"] { height: auto; flex: 1; }
  [sm\:size~="w:1/2"] { width: var(--size-wh-1-2); }
  [sm\:size~="h:1/2"] { height: var(--size-wh-1-2); }
  [sm\:size~="w:1/3"] { width: var(--size-wh-1-3); }
  [sm\:size~="h:1/3"] { height: var(--size-wh-1-3); }
  [sm\:size~="w:2/3"] { width: var(--size-wh-2-3); }
  [sm\:size~="h:2/3"] { height: var(--size-wh-2-3); }
  [sm\:size~="w:1/4"] { width: var(--size-wh-1-4); }
  [sm\:size~="h:1/4"] { height: var(--size-wh-1-4); }
  [sm\:size~="w:2/4"] { width: var(--size-wh-2-4); }
  [sm\:size~="h:2/4"] { height: var(--size-wh-2-4); }
  [sm\:size~="w:3/4"] { width: var(--size-wh-3-4); }
  [sm\:size~="h:3/4"] { height: var(--size-wh-3-4); }
  [sm\:size~="w:1/5"] { width: var(--size-wh-1-5); }
  [sm\:size~="h:1/5"] { height: var(--size-wh-1-5); }
  [sm\:size~="w:2/5"] { width: var(--size-wh-2-5); }
  [sm\:size~="h:2/5"] { height: var(--size-wh-2-5); }
  [sm\:size~="w:3/5"] { width: var(--size-wh-3-5); }
  [sm\:size~="h:3/5"] { height: var(--size-wh-3-5); }
  [sm\:size~="w:4/5"] { width: var(--size-wh-4-5); }
  [sm\:size~="h:4/5"] { height: var(--size-wh-4-5); }
  [sm\:size~="w:1/6"] { width: var(--size-wh-1-6); }
  [sm\:size~="h:1/6"] { height: var(--size-wh-1-6); }
  [sm\:size~="w:5/6"] { width: var(--size-wh-5-6); }
  [sm\:size~="h:5/6"] { height: var(--size-wh-5-6); }
  [sm\:size~="w:1/8"] { width: var(--size-wh-1-8); }
  [sm\:size~="h:1/8"] { height: var(--size-wh-1-8); }
  [sm\:size~="w:2/8"] { width: var(--size-wh-2-8); }
  [sm\:size~="h:2/8"] { height: var(--size-wh-2-8); }
  [sm\:size~="w:3/8"] { width: var(--size-wh-3-8); }
  [sm\:size~="h:3/8"] { height: var(--size-wh-3-8); }
  [sm\:size~="w:4/8"] { width: var(--size-wh-4-8); }
  [sm\:size~="h:4/8"] { height: var(--size-wh-4-8); }
  [sm\:size~="w:5/8"] { width: var(--size-wh-5-8); }
  [sm\:size~="h:5/8"] { height: var(--size-wh-5-8); }
  [sm\:size~="w:6/8"] { width: var(--size-wh-6-8); }
  [sm\:size~="h:6/8"] { height: var(--size-wh-6-8); }
  [sm\:size~="w:7/8"] { width: var(--size-wh-7-8); }
  [sm\:size~="h:7/8"] { height: var(--size-wh-7-8); }
  [sm\:size~="w:1/10"] { width: var(--size-wh-1-10); }
  [sm\:size~="h:1/10"] { height: var(--size-wh-1-10); }
  [sm\:size~="w:2/10"] { width: var(--size-wh-2-10); }
  [sm\:size~="h:2/10"] { height: var(--size-wh-2-10); }
  [sm\:size~="w:3/10"] { width: var(--size-wh-3-10); }
  [sm\:size~="h:3/10"] { height: var(--size-wh-3-10); }
  [sm\:size~="w:4/10"] { width: var(--size-wh-4-10); }
  [sm\:size~="h:4/10"] { height: var(--size-wh-4-10); }
  [sm\:size~="w:5/10"] { width: var(--size-wh-5-10); }
  [sm\:size~="h:5/10"] { height: var(--size-wh-5-10); }
  [sm\:size~="w:6/10"] { width: var(--size-wh-6-10); }
  [sm\:size~="h:6/10"] { height: var(--size-wh-6-10); }
  [sm\:size~="w:7/10"] { width: var(--size-wh-7-10); }
  [sm\:size~="h:7/10"] { height: var(--size-wh-7-10); }
  [sm\:size~="w:8/10"] { width: var(--size-wh-8-10); }
  [sm\:size~="h:8/10"] { height: var(--size-wh-8-10); }
  [sm\:size~="w:9/10"] { width: var(--size-wh-9-10); }
  [sm\:size~="h:9/10"] { height: var(--size-wh-9-10); }
  [sm\:size~="w:1/12"] { width: var(--size-wh-1-12); }
  [sm\:size~="h:1/12"] { height: var(--size-wh-1-12); }
  [sm\:size~="w:2/12"] { width: var(--size-wh-2-12); }
  [sm\:size~="h:2/12"] { height: var(--size-wh-2-12); }
  [sm\:size~="w:3/12"] { width: var(--size-wh-3-12); }
  [sm\:size~="h:3/12"] { height: var(--size-wh-3-12); }
  [sm\:size~="w:4/12"] { width: var(--size-wh-4-12); }
  [sm\:size~="h:4/12"] { height: var(--size-wh-4-12); }
  [sm\:size~="w:5/12"] { width: var(--size-wh-5-12); }
  [sm\:size~="h:5/12"] { height: var(--size-wh-5-12); }
  [sm\:size~="w:6/12"] { width: var(--size-wh-6-12); }
  [sm\:size~="h:6/12"] { height: var(--size-wh-6-12); }
  [sm\:size~="w:7/12"] { width: var(--size-wh-7-12); }
  [sm\:size~="h:7/12"] { height: var(--size-wh-7-12); }
  [sm\:size~="w:8/12"] { width: var(--size-wh-8-12); }
  [sm\:size~="h:8/12"] { height: var(--size-wh-8-12); }
  [sm\:size~="w:9/12"] { width: var(--size-wh-9-12); }
  [sm\:size~="h:9/12"] { height: var(--size-wh-9-12); }
  [sm\:size~="w:10/12"] { width: var(--size-wh-10-12); }
  [sm\:size~="h:10/12"] { height: var(--size-wh-10-12); }
  [sm\:size~="w:11/12"] { width: var(--size-wh-11-12); }
  [sm\:size~="h:11/12"] { height: var(--size-wh-11-12); }
  [sm\:size~="w:auto"] { width: var(--size-wh-auto); }
  [sm\:size~="h:auto"] { height: var(--size-wh-auto); }
  [sm\:size~="w:min"] { width: var(--size-wh-min); }
  [sm\:size~="h:min"] { height: var(--size-wh-min); }
  [sm\:size~="w:max"] { width: var(--size-wh-max); }
  [sm\:size~="h:max"] { height: var(--size-wh-max); }
  [sm\:size~="w:fit"] { width: var(--size-wh-fit); }
  [sm\:size~="h:fit"] { height: var(--size-wh-fit); }
  [sm\:size~="w:full"] { width: var(--size-wh-full); }
  [sm\:size~="h:full"] { height: var(--size-wh-full); }

  [sm\:size~="p:0"] { padding: var(--size-pm-0); }
  [sm\:size~="m:0"] { margin: var(--size-pm-0); }
  [sm\:size~="pt:0"] {  padding-top: var(--size-pm-0);  }
  [sm\:size~="mt:0"] {  margin-top: var(--size-pm-0);  }
  [sm\:size~="ps:0"] {  padding-left: var(--size-pm-0);  }
  [sm\:size~="ms:0"] {  margin-left: var(--size-pm-0);  }
  [sm\:size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
  [sm\:size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
  [sm\:size~="pe:0"] {  padding-right: var(--size-pm-0);  }
  [sm\:size~="me:0"] {  margin-right: var(--size-pm-0);  }
  [sm\:size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
  [sm\:size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
  [sm\:size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
  [sm\:size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
  [sm\:size~="p:0.5"] { padding: var(--size-pm-0-5); }
  [sm\:size~="m:0.5"] { margin: var(--size-pm-0-5); }
  [sm\:size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
  [sm\:size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
  [sm\:size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
  [sm\:size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
  [sm\:size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
  [sm\:size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
  [sm\:size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
  [sm\:size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
  [sm\:size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
  [sm\:size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
  [sm\:size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
  [sm\:size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
  [sm\:size~="p:1"] { padding: var(--size-pm-1); }
  [sm\:size~="m:1"] { margin: var(--size-pm-1); }
  [sm\:size~="pt:1"] {  padding-top: var(--size-pm-1);  }
  [sm\:size~="mt:1"] {  margin-top: var(--size-pm-1);  }
  [sm\:size~="ps:1"] {  padding-left: var(--size-pm-1);  }
  [sm\:size~="ms:1"] {  margin-left: var(--size-pm-1);  }
  [sm\:size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
  [sm\:size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
  [sm\:size~="pe:1"] {  padding-right: var(--size-pm-1);  }
  [sm\:size~="me:1"] {  margin-right: var(--size-pm-1);  }
  [sm\:size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
  [sm\:size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
  [sm\:size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
  [sm\:size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
  [sm\:size~="p:1.5"] { padding: var(--size-pm-1-5); }
  [sm\:size~="m:1.5"] { margin: var(--size-pm-1-5); }
  [sm\:size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
  [sm\:size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
  [sm\:size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
  [sm\:size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
  [sm\:size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
  [sm\:size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
  [sm\:size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
  [sm\:size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
  [sm\:size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
  [sm\:size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
  [sm\:size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
  [sm\:size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
  [sm\:size~="p:2"] { padding: var(--size-pm-2); }
  [sm\:size~="m:2"] { margin: var(--size-pm-2); }
  [sm\:size~="pt:2"] {  padding-top: var(--size-pm-2);  }
  [sm\:size~="mt:2"] {  margin-top: var(--size-pm-2);  }
  [sm\:size~="ps:2"] {  padding-left: var(--size-pm-2);  }
  [sm\:size~="ms:2"] {  margin-left: var(--size-pm-2);  }
  [sm\:size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
  [sm\:size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
  [sm\:size~="pe:2"] {  padding-right: var(--size-pm-2);  }
  [sm\:size~="me:2"] {  margin-right: var(--size-pm-2);  }
  [sm\:size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
  [sm\:size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
  [sm\:size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
  [sm\:size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
  [sm\:size~="p:2.5"] { padding: var(--size-pm-2-5); }
  [sm\:size~="m:2.5"] { margin: var(--size-pm-2-5); }
  [sm\:size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
  [sm\:size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
  [sm\:size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
  [sm\:size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
  [sm\:size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
  [sm\:size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
  [sm\:size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
  [sm\:size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
  [sm\:size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
  [sm\:size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
  [sm\:size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
  [sm\:size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
  [sm\:size~="p:3"] { padding: var(--size-pm-3); }
  [sm\:size~="m:3"] { margin: var(--size-pm-3); }
  [sm\:size~="pt:3"] {  padding-top: var(--size-pm-3);  }
  [sm\:size~="mt:3"] {  margin-top: var(--size-pm-3);  }
  [sm\:size~="ps:3"] {  padding-left: var(--size-pm-3);  }
  [sm\:size~="ms:3"] {  margin-left: var(--size-pm-3);  }
  [sm\:size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
  [sm\:size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
  [sm\:size~="pe:3"] {  padding-right: var(--size-pm-3);  }
  [sm\:size~="me:3"] {  margin-right: var(--size-pm-3);  }
  [sm\:size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
  [sm\:size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
  [sm\:size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
  [sm\:size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
  [sm\:size~="p:4"] { padding: var(--size-pm-4); }
  [sm\:size~="m:4"] { margin: var(--size-pm-4); }
  [sm\:size~="pt:4"] {  padding-top: var(--size-pm-4);  }
  [sm\:size~="mt:4"] {  margin-top: var(--size-pm-4);  }
  [sm\:size~="ps:4"] {  padding-left: var(--size-pm-4);  }
  [sm\:size~="ms:4"] {  margin-left: var(--size-pm-4);  }
  [sm\:size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
  [sm\:size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
  [sm\:size~="pe:4"] {  padding-right: var(--size-pm-4);  }
  [sm\:size~="me:4"] {  margin-right: var(--size-pm-4);  }
  [sm\:size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
  [sm\:size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
  [sm\:size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
  [sm\:size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
  [sm\:size~="p:5"] { padding: var(--size-pm-5); }
  [sm\:size~="m:5"] { margin: var(--size-pm-5); }
  [sm\:size~="pt:5"] {  padding-top: var(--size-pm-5);  }
  [sm\:size~="mt:5"] {  margin-top: var(--size-pm-5);  }
  [sm\:size~="ps:5"] {  padding-left: var(--size-pm-5);  }
  [sm\:size~="ms:5"] {  margin-left: var(--size-pm-5);  }
  [sm\:size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
  [sm\:size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
  [sm\:size~="pe:5"] {  padding-right: var(--size-pm-5);  }
  [sm\:size~="me:5"] {  margin-right: var(--size-pm-5);  }
  [sm\:size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
  [sm\:size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
  [sm\:size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
  [sm\:size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
  [sm\:size~="p:6"] { padding: var(--size-pm-6); }
  [sm\:size~="m:6"] { margin: var(--size-pm-6); }
  [sm\:size~="pt:6"] {  padding-top: var(--size-pm-6);  }
  [sm\:size~="mt:6"] {  margin-top: var(--size-pm-6);  }
  [sm\:size~="ps:6"] {  padding-left: var(--size-pm-6);  }
  [sm\:size~="ms:6"] {  margin-left: var(--size-pm-6);  }
  [sm\:size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
  [sm\:size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
  [sm\:size~="pe:6"] {  padding-right: var(--size-pm-6);  }
  [sm\:size~="me:6"] {  margin-right: var(--size-pm-6);  }
  [sm\:size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
  [sm\:size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
  [sm\:size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
  [sm\:size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
  [sm\:size~="p:7"] { padding: var(--size-pm-7); }
  [sm\:size~="m:7"] { margin: var(--size-pm-7); }
  [sm\:size~="pt:7"] {  padding-top: var(--size-pm-7);  }
  [sm\:size~="mt:7"] {  margin-top: var(--size-pm-7);  }
  [sm\:size~="ps:7"] {  padding-left: var(--size-pm-7);  }
  [sm\:size~="ms:7"] {  margin-left: var(--size-pm-7);  }
  [sm\:size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
  [sm\:size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
  [sm\:size~="pe:7"] {  padding-right: var(--size-pm-7);  }
  [sm\:size~="me:7"] {  margin-right: var(--size-pm-7);  }
  [sm\:size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
  [sm\:size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
  [sm\:size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
  [sm\:size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
  [sm\:size~="p:8"] { padding: var(--size-pm-8); }
  [sm\:size~="m:8"] { margin: var(--size-pm-8); }
  [sm\:size~="pt:8"] {  padding-top: var(--size-pm-8);  }
  [sm\:size~="mt:8"] {  margin-top: var(--size-pm-8);  }
  [sm\:size~="ps:8"] {  padding-left: var(--size-pm-8);  }
  [sm\:size~="ms:8"] {  margin-left: var(--size-pm-8);  }
  [sm\:size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
  [sm\:size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
  [sm\:size~="pe:8"] {  padding-right: var(--size-pm-8);  }
  [sm\:size~="me:8"] {  margin-right: var(--size-pm-8);  }
  [sm\:size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
  [sm\:size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
  [sm\:size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
  [sm\:size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
  [sm\:size~="p:9"] { padding: var(--size-pm-9); }
  [sm\:size~="m:9"] { margin: var(--size-pm-9); }
  [sm\:size~="pt:9"] {  padding-top: var(--size-pm-9);  }
  [sm\:size~="mt:9"] {  margin-top: var(--size-pm-9);  }
  [sm\:size~="ps:9"] {  padding-left: var(--size-pm-9);  }
  [sm\:size~="ms:9"] {  margin-left: var(--size-pm-9);  }
  [sm\:size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
  [sm\:size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
  [sm\:size~="pe:9"] {  padding-right: var(--size-pm-9);  }
  [sm\:size~="me:9"] {  margin-right: var(--size-pm-9);  }
  [sm\:size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
  [sm\:size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
  [sm\:size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
  [sm\:size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
  [sm\:size~="p:10"] { padding: var(--size-pm-10); }
  [sm\:size~="m:10"] { margin: var(--size-pm-10); }
  [sm\:size~="pt:10"] {  padding-top: var(--size-pm-10);  }
  [sm\:size~="mt:10"] {  margin-top: var(--size-pm-10);  }
  [sm\:size~="ps:10"] {  padding-left: var(--size-pm-10);  }
  [sm\:size~="ms:10"] {  margin-left: var(--size-pm-10);  }
  [sm\:size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
  [sm\:size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
  [sm\:size~="pe:10"] {  padding-right: var(--size-pm-10);  }
  [sm\:size~="me:10"] {  margin-right: var(--size-pm-10);  }
  [sm\:size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
  [sm\:size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
  [sm\:size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
  [sm\:size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
  [sm\:size~="p:auto"] { padding: var(--size-pm-auto); }
  [sm\:size~="m:auto"] { margin: var(--size-pm-auto); }
  [sm\:size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
  [sm\:size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
  [sm\:size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
  [sm\:size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
  [sm\:size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
  [sm\:size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
  [sm\:size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
  [sm\:size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
  [sm\:size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
  [sm\:size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
  [sm\:size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
  [sm\:size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }
}
@media (min-width: 768px) {
  [md\:size~="w:auto"] { width: auto; }
  [md\:size~="w:full"] { width: 100%; }
  [md\:size~="w:expand"] {width: auto; flex: 1;}
  [md\:size~="h:auto"] { height: auto; }
  [md\:size~="h:full"] { height: 100%; }
  [md\:size~="h:expand"] { height: auto; flex: 1; }
  [md\:size~="w:1/2"] { width: var(--size-wh-1-2); }
  [md\:size~="h:1/2"] { height: var(--size-wh-1-2); }
  [md\:size~="w:1/3"] { width: var(--size-wh-1-3); }
  [md\:size~="h:1/3"] { height: var(--size-wh-1-3); }
  [md\:size~="w:2/3"] { width: var(--size-wh-2-3); }
  [md\:size~="h:2/3"] { height: var(--size-wh-2-3); }
  [md\:size~="w:1/4"] { width: var(--size-wh-1-4); }
  [md\:size~="h:1/4"] { height: var(--size-wh-1-4); }
  [md\:size~="w:2/4"] { width: var(--size-wh-2-4); }
  [md\:size~="h:2/4"] { height: var(--size-wh-2-4); }
  [md\:size~="w:3/4"] { width: var(--size-wh-3-4); }
  [md\:size~="h:3/4"] { height: var(--size-wh-3-4); }
  [md\:size~="w:1/5"] { width: var(--size-wh-1-5); }
  [md\:size~="h:1/5"] { height: var(--size-wh-1-5); }
  [md\:size~="w:2/5"] { width: var(--size-wh-2-5); }
  [md\:size~="h:2/5"] { height: var(--size-wh-2-5); }
  [md\:size~="w:3/5"] { width: var(--size-wh-3-5); }
  [md\:size~="h:3/5"] { height: var(--size-wh-3-5); }
  [md\:size~="w:4/5"] { width: var(--size-wh-4-5); }
  [md\:size~="h:4/5"] { height: var(--size-wh-4-5); }
  [md\:size~="w:1/6"] { width: var(--size-wh-1-6); }
  [md\:size~="h:1/6"] { height: var(--size-wh-1-6); }
  [md\:size~="w:5/6"] { width: var(--size-wh-5-6); }
  [md\:size~="h:5/6"] { height: var(--size-wh-5-6); }
  [md\:size~="w:1/8"] { width: var(--size-wh-1-8); }
  [md\:size~="h:1/8"] { height: var(--size-wh-1-8); }
  [md\:size~="w:2/8"] { width: var(--size-wh-2-8); }
  [md\:size~="h:2/8"] { height: var(--size-wh-2-8); }
  [md\:size~="w:3/8"] { width: var(--size-wh-3-8); }
  [md\:size~="h:3/8"] { height: var(--size-wh-3-8); }
  [md\:size~="w:4/8"] { width: var(--size-wh-4-8); }
  [md\:size~="h:4/8"] { height: var(--size-wh-4-8); }
  [md\:size~="w:5/8"] { width: var(--size-wh-5-8); }
  [md\:size~="h:5/8"] { height: var(--size-wh-5-8); }
  [md\:size~="w:6/8"] { width: var(--size-wh-6-8); }
  [md\:size~="h:6/8"] { height: var(--size-wh-6-8); }
  [md\:size~="w:7/8"] { width: var(--size-wh-7-8); }
  [md\:size~="h:7/8"] { height: var(--size-wh-7-8); }
  [md\:size~="w:1/10"] { width: var(--size-wh-1-10); }
  [md\:size~="h:1/10"] { height: var(--size-wh-1-10); }
  [md\:size~="w:2/10"] { width: var(--size-wh-2-10); }
  [md\:size~="h:2/10"] { height: var(--size-wh-2-10); }
  [md\:size~="w:3/10"] { width: var(--size-wh-3-10); }
  [md\:size~="h:3/10"] { height: var(--size-wh-3-10); }
  [md\:size~="w:4/10"] { width: var(--size-wh-4-10); }
  [md\:size~="h:4/10"] { height: var(--size-wh-4-10); }
  [md\:size~="w:5/10"] { width: var(--size-wh-5-10); }
  [md\:size~="h:5/10"] { height: var(--size-wh-5-10); }
  [md\:size~="w:6/10"] { width: var(--size-wh-6-10); }
  [md\:size~="h:6/10"] { height: var(--size-wh-6-10); }
  [md\:size~="w:7/10"] { width: var(--size-wh-7-10); }
  [md\:size~="h:7/10"] { height: var(--size-wh-7-10); }
  [md\:size~="w:8/10"] { width: var(--size-wh-8-10); }
  [md\:size~="h:8/10"] { height: var(--size-wh-8-10); }
  [md\:size~="w:9/10"] { width: var(--size-wh-9-10); }
  [md\:size~="h:9/10"] { height: var(--size-wh-9-10); }
  [md\:size~="w:1/12"] { width: var(--size-wh-1-12); }
  [md\:size~="h:1/12"] { height: var(--size-wh-1-12); }
  [md\:size~="w:2/12"] { width: var(--size-wh-2-12); }
  [md\:size~="h:2/12"] { height: var(--size-wh-2-12); }
  [md\:size~="w:3/12"] { width: var(--size-wh-3-12); }
  [md\:size~="h:3/12"] { height: var(--size-wh-3-12); }
  [md\:size~="w:4/12"] { width: var(--size-wh-4-12); }
  [md\:size~="h:4/12"] { height: var(--size-wh-4-12); }
  [md\:size~="w:5/12"] { width: var(--size-wh-5-12); }
  [md\:size~="h:5/12"] { height: var(--size-wh-5-12); }
  [md\:size~="w:6/12"] { width: var(--size-wh-6-12); }
  [md\:size~="h:6/12"] { height: var(--size-wh-6-12); }
  [md\:size~="w:7/12"] { width: var(--size-wh-7-12); }
  [md\:size~="h:7/12"] { height: var(--size-wh-7-12); }
  [md\:size~="w:8/12"] { width: var(--size-wh-8-12); }
  [md\:size~="h:8/12"] { height: var(--size-wh-8-12); }
  [md\:size~="w:9/12"] { width: var(--size-wh-9-12); }
  [md\:size~="h:9/12"] { height: var(--size-wh-9-12); }
  [md\:size~="w:10/12"] { width: var(--size-wh-10-12); }
  [md\:size~="h:10/12"] { height: var(--size-wh-10-12); }
  [md\:size~="w:11/12"] { width: var(--size-wh-11-12); }
  [md\:size~="h:11/12"] { height: var(--size-wh-11-12); }
  [md\:size~="w:auto"] { width: var(--size-wh-auto); }
  [md\:size~="h:auto"] { height: var(--size-wh-auto); }
  [md\:size~="w:min"] { width: var(--size-wh-min); }
  [md\:size~="h:min"] { height: var(--size-wh-min); }
  [md\:size~="w:max"] { width: var(--size-wh-max); }
  [md\:size~="h:max"] { height: var(--size-wh-max); }
  [md\:size~="w:fit"] { width: var(--size-wh-fit); }
  [md\:size~="h:fit"] { height: var(--size-wh-fit); }
  [md\:size~="w:full"] { width: var(--size-wh-full); }
  [md\:size~="h:full"] { height: var(--size-wh-full); }

  [md\:size~="p:0"] { padding: var(--size-pm-0); }
  [md\:size~="m:0"] { margin: var(--size-pm-0); }
  [md\:size~="pt:0"] {  padding-top: var(--size-pm-0);  }
  [md\:size~="mt:0"] {  margin-top: var(--size-pm-0);  }
  [md\:size~="ps:0"] {  padding-left: var(--size-pm-0);  }
  [md\:size~="ms:0"] {  margin-left: var(--size-pm-0);  }
  [md\:size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
  [md\:size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
  [md\:size~="pe:0"] {  padding-right: var(--size-pm-0);  }
  [md\:size~="me:0"] {  margin-right: var(--size-pm-0);  }
  [md\:size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
  [md\:size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
  [md\:size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
  [md\:size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
  [md\:size~="p:0.5"] { padding: var(--size-pm-0-5); }
  [md\:size~="m:0.5"] { margin: var(--size-pm-0-5); }
  [md\:size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
  [md\:size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
  [md\:size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
  [md\:size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
  [md\:size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
  [md\:size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
  [md\:size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
  [md\:size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
  [md\:size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
  [md\:size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
  [md\:size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
  [md\:size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
  [md\:size~="p:1"] { padding: var(--size-pm-1); }
  [md\:size~="m:1"] { margin: var(--size-pm-1); }
  [md\:size~="pt:1"] {  padding-top: var(--size-pm-1);  }
  [md\:size~="mt:1"] {  margin-top: var(--size-pm-1);  }
  [md\:size~="ps:1"] {  padding-left: var(--size-pm-1);  }
  [md\:size~="ms:1"] {  margin-left: var(--size-pm-1);  }
  [md\:size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
  [md\:size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
  [md\:size~="pe:1"] {  padding-right: var(--size-pm-1);  }
  [md\:size~="me:1"] {  margin-right: var(--size-pm-1);  }
  [md\:size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
  [md\:size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
  [md\:size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
  [md\:size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
  [md\:size~="p:1.5"] { padding: var(--size-pm-1-5); }
  [md\:size~="m:1.5"] { margin: var(--size-pm-1-5); }
  [md\:size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
  [md\:size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
  [md\:size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
  [md\:size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
  [md\:size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
  [md\:size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
  [md\:size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
  [md\:size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
  [md\:size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
  [md\:size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
  [md\:size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
  [md\:size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
  [md\:size~="p:2"] { padding: var(--size-pm-2); }
  [md\:size~="m:2"] { margin: var(--size-pm-2); }
  [md\:size~="pt:2"] {  padding-top: var(--size-pm-2);  }
  [md\:size~="mt:2"] {  margin-top: var(--size-pm-2);  }
  [md\:size~="ps:2"] {  padding-left: var(--size-pm-2);  }
  [md\:size~="ms:2"] {  margin-left: var(--size-pm-2);  }
  [md\:size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
  [md\:size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
  [md\:size~="pe:2"] {  padding-right: var(--size-pm-2);  }
  [md\:size~="me:2"] {  margin-right: var(--size-pm-2);  }
  [md\:size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
  [md\:size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
  [md\:size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
  [md\:size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
  [md\:size~="p:2.5"] { padding: var(--size-pm-2-5); }
  [md\:size~="m:2.5"] { margin: var(--size-pm-2-5); }
  [md\:size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
  [md\:size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
  [md\:size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
  [md\:size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
  [md\:size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
  [md\:size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
  [md\:size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
  [md\:size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
  [md\:size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
  [md\:size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
  [md\:size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
  [md\:size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
  [md\:size~="p:3"] { padding: var(--size-pm-3); }
  [md\:size~="m:3"] { margin: var(--size-pm-3); }
  [md\:size~="pt:3"] {  padding-top: var(--size-pm-3);  }
  [md\:size~="mt:3"] {  margin-top: var(--size-pm-3);  }
  [md\:size~="ps:3"] {  padding-left: var(--size-pm-3);  }
  [md\:size~="ms:3"] {  margin-left: var(--size-pm-3);  }
  [md\:size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
  [md\:size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
  [md\:size~="pe:3"] {  padding-right: var(--size-pm-3);  }
  [md\:size~="me:3"] {  margin-right: var(--size-pm-3);  }
  [md\:size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
  [md\:size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
  [md\:size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
  [md\:size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
  [md\:size~="p:4"] { padding: var(--size-pm-4); }
  [md\:size~="m:4"] { margin: var(--size-pm-4); }
  [md\:size~="pt:4"] {  padding-top: var(--size-pm-4);  }
  [md\:size~="mt:4"] {  margin-top: var(--size-pm-4);  }
  [md\:size~="ps:4"] {  padding-left: var(--size-pm-4);  }
  [md\:size~="ms:4"] {  margin-left: var(--size-pm-4);  }
  [md\:size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
  [md\:size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
  [md\:size~="pe:4"] {  padding-right: var(--size-pm-4);  }
  [md\:size~="me:4"] {  margin-right: var(--size-pm-4);  }
  [md\:size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
  [md\:size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
  [md\:size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
  [md\:size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
  [md\:size~="p:5"] { padding: var(--size-pm-5); }
  [md\:size~="m:5"] { margin: var(--size-pm-5); }
  [md\:size~="pt:5"] {  padding-top: var(--size-pm-5);  }
  [md\:size~="mt:5"] {  margin-top: var(--size-pm-5);  }
  [md\:size~="ps:5"] {  padding-left: var(--size-pm-5);  }
  [md\:size~="ms:5"] {  margin-left: var(--size-pm-5);  }
  [md\:size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
  [md\:size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
  [md\:size~="pe:5"] {  padding-right: var(--size-pm-5);  }
  [md\:size~="me:5"] {  margin-right: var(--size-pm-5);  }
  [md\:size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
  [md\:size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
  [md\:size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
  [md\:size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
  [md\:size~="p:6"] { padding: var(--size-pm-6); }
  [md\:size~="m:6"] { margin: var(--size-pm-6); }
  [md\:size~="pt:6"] {  padding-top: var(--size-pm-6);  }
  [md\:size~="mt:6"] {  margin-top: var(--size-pm-6);  }
  [md\:size~="ps:6"] {  padding-left: var(--size-pm-6);  }
  [md\:size~="ms:6"] {  margin-left: var(--size-pm-6);  }
  [md\:size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
  [md\:size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
  [md\:size~="pe:6"] {  padding-right: var(--size-pm-6);  }
  [md\:size~="me:6"] {  margin-right: var(--size-pm-6);  }
  [md\:size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
  [md\:size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
  [md\:size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
  [md\:size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
  [md\:size~="p:7"] { padding: var(--size-pm-7); }
  [md\:size~="m:7"] { margin: var(--size-pm-7); }
  [md\:size~="pt:7"] {  padding-top: var(--size-pm-7);  }
  [md\:size~="mt:7"] {  margin-top: var(--size-pm-7);  }
  [md\:size~="ps:7"] {  padding-left: var(--size-pm-7);  }
  [md\:size~="ms:7"] {  margin-left: var(--size-pm-7);  }
  [md\:size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
  [md\:size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
  [md\:size~="pe:7"] {  padding-right: var(--size-pm-7);  }
  [md\:size~="me:7"] {  margin-right: var(--size-pm-7);  }
  [md\:size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
  [md\:size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
  [md\:size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
  [md\:size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
  [md\:size~="p:8"] { padding: var(--size-pm-8); }
  [md\:size~="m:8"] { margin: var(--size-pm-8); }
  [md\:size~="pt:8"] {  padding-top: var(--size-pm-8);  }
  [md\:size~="mt:8"] {  margin-top: var(--size-pm-8);  }
  [md\:size~="ps:8"] {  padding-left: var(--size-pm-8);  }
  [md\:size~="ms:8"] {  margin-left: var(--size-pm-8);  }
  [md\:size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
  [md\:size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
  [md\:size~="pe:8"] {  padding-right: var(--size-pm-8);  }
  [md\:size~="me:8"] {  margin-right: var(--size-pm-8);  }
  [md\:size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
  [md\:size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
  [md\:size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
  [md\:size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
  [md\:size~="p:9"] { padding: var(--size-pm-9); }
  [md\:size~="m:9"] { margin: var(--size-pm-9); }
  [md\:size~="pt:9"] {  padding-top: var(--size-pm-9);  }
  [md\:size~="mt:9"] {  margin-top: var(--size-pm-9);  }
  [md\:size~="ps:9"] {  padding-left: var(--size-pm-9);  }
  [md\:size~="ms:9"] {  margin-left: var(--size-pm-9);  }
  [md\:size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
  [md\:size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
  [md\:size~="pe:9"] {  padding-right: var(--size-pm-9);  }
  [md\:size~="me:9"] {  margin-right: var(--size-pm-9);  }
  [md\:size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
  [md\:size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
  [md\:size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
  [md\:size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
  [md\:size~="p:10"] { padding: var(--size-pm-10); }
  [md\:size~="m:10"] { margin: var(--size-pm-10); }
  [md\:size~="pt:10"] {  padding-top: var(--size-pm-10);  }
  [md\:size~="mt:10"] {  margin-top: var(--size-pm-10);  }
  [md\:size~="ps:10"] {  padding-left: var(--size-pm-10);  }
  [md\:size~="ms:10"] {  margin-left: var(--size-pm-10);  }
  [md\:size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
  [md\:size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
  [md\:size~="pe:10"] {  padding-right: var(--size-pm-10);  }
  [md\:size~="me:10"] {  margin-right: var(--size-pm-10);  }
  [md\:size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
  [md\:size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
  [md\:size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
  [md\:size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
  [md\:size~="p:auto"] { padding: var(--size-pm-auto); }
  [md\:size~="m:auto"] { margin: var(--size-pm-auto); }
  [md\:size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
  [md\:size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
  [md\:size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
  [md\:size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
  [md\:size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
  [md\:size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
  [md\:size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
  [md\:size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
  [md\:size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
  [md\:size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
  [md\:size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
  [md\:size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }
}
@media (min-width: 1024px) {
  [lg\:size~="w:auto"] { width: auto; }
  [lg\:size~="w:full"] { width: 100%; }
  [lg\:size~="w:expand"] {width: auto; flex: 1;}
  [lg\:size~="h:auto"] { height: auto; }
  [lg\:size~="h:full"] { height: 100%; }
  [lg\:size~="h:expand"] { height: auto; flex: 1; }
  [lg\:size~="w:1/2"] { width: var(--size-wh-1-2); }
  [lg\:size~="h:1/2"] { height: var(--size-wh-1-2); }
  [lg\:size~="w:1/3"] { width: var(--size-wh-1-3); }
  [lg\:size~="h:1/3"] { height: var(--size-wh-1-3); }
  [lg\:size~="w:2/3"] { width: var(--size-wh-2-3); }
  [lg\:size~="h:2/3"] { height: var(--size-wh-2-3); }
  [lg\:size~="w:1/4"] { width: var(--size-wh-1-4); }
  [lg\:size~="h:1/4"] { height: var(--size-wh-1-4); }
  [lg\:size~="w:2/4"] { width: var(--size-wh-2-4); }
  [lg\:size~="h:2/4"] { height: var(--size-wh-2-4); }
  [lg\:size~="w:3/4"] { width: var(--size-wh-3-4); }
  [lg\:size~="h:3/4"] { height: var(--size-wh-3-4); }
  [lg\:size~="w:1/5"] { width: var(--size-wh-1-5); }
  [lg\:size~="h:1/5"] { height: var(--size-wh-1-5); }
  [lg\:size~="w:2/5"] { width: var(--size-wh-2-5); }
  [lg\:size~="h:2/5"] { height: var(--size-wh-2-5); }
  [lg\:size~="w:3/5"] { width: var(--size-wh-3-5); }
  [lg\:size~="h:3/5"] { height: var(--size-wh-3-5); }
  [lg\:size~="w:4/5"] { width: var(--size-wh-4-5); }
  [lg\:size~="h:4/5"] { height: var(--size-wh-4-5); }
  [lg\:size~="w:1/6"] { width: var(--size-wh-1-6); }
  [lg\:size~="h:1/6"] { height: var(--size-wh-1-6); }
  [lg\:size~="w:5/6"] { width: var(--size-wh-5-6); }
  [lg\:size~="h:5/6"] { height: var(--size-wh-5-6); }
  [lg\:size~="w:1/8"] { width: var(--size-wh-1-8); }
  [lg\:size~="h:1/8"] { height: var(--size-wh-1-8); }
  [lg\:size~="w:2/8"] { width: var(--size-wh-2-8); }
  [lg\:size~="h:2/8"] { height: var(--size-wh-2-8); }
  [lg\:size~="w:3/8"] { width: var(--size-wh-3-8); }
  [lg\:size~="h:3/8"] { height: var(--size-wh-3-8); }
  [lg\:size~="w:4/8"] { width: var(--size-wh-4-8); }
  [lg\:size~="h:4/8"] { height: var(--size-wh-4-8); }
  [lg\:size~="w:5/8"] { width: var(--size-wh-5-8); }
  [lg\:size~="h:5/8"] { height: var(--size-wh-5-8); }
  [lg\:size~="w:6/8"] { width: var(--size-wh-6-8); }
  [lg\:size~="h:6/8"] { height: var(--size-wh-6-8); }
  [lg\:size~="w:7/8"] { width: var(--size-wh-7-8); }
  [lg\:size~="h:7/8"] { height: var(--size-wh-7-8); }
  [lg\:size~="w:1/10"] { width: var(--size-wh-1-10); }
  [lg\:size~="h:1/10"] { height: var(--size-wh-1-10); }
  [lg\:size~="w:2/10"] { width: var(--size-wh-2-10); }
  [lg\:size~="h:2/10"] { height: var(--size-wh-2-10); }
  [lg\:size~="w:3/10"] { width: var(--size-wh-3-10); }
  [lg\:size~="h:3/10"] { height: var(--size-wh-3-10); }
  [lg\:size~="w:4/10"] { width: var(--size-wh-4-10); }
  [lg\:size~="h:4/10"] { height: var(--size-wh-4-10); }
  [lg\:size~="w:5/10"] { width: var(--size-wh-5-10); }
  [lg\:size~="h:5/10"] { height: var(--size-wh-5-10); }
  [lg\:size~="w:6/10"] { width: var(--size-wh-6-10); }
  [lg\:size~="h:6/10"] { height: var(--size-wh-6-10); }
  [lg\:size~="w:7/10"] { width: var(--size-wh-7-10); }
  [lg\:size~="h:7/10"] { height: var(--size-wh-7-10); }
  [lg\:size~="w:8/10"] { width: var(--size-wh-8-10); }
  [lg\:size~="h:8/10"] { height: var(--size-wh-8-10); }
  [lg\:size~="w:9/10"] { width: var(--size-wh-9-10); }
  [lg\:size~="h:9/10"] { height: var(--size-wh-9-10); }
  [lg\:size~="w:1/12"] { width: var(--size-wh-1-12); }
  [lg\:size~="h:1/12"] { height: var(--size-wh-1-12); }
  [lg\:size~="w:2/12"] { width: var(--size-wh-2-12); }
  [lg\:size~="h:2/12"] { height: var(--size-wh-2-12); }
  [lg\:size~="w:3/12"] { width: var(--size-wh-3-12); }
  [lg\:size~="h:3/12"] { height: var(--size-wh-3-12); }
  [lg\:size~="w:4/12"] { width: var(--size-wh-4-12); }
  [lg\:size~="h:4/12"] { height: var(--size-wh-4-12); }
  [lg\:size~="w:5/12"] { width: var(--size-wh-5-12); }
  [lg\:size~="h:5/12"] { height: var(--size-wh-5-12); }
  [lg\:size~="w:6/12"] { width: var(--size-wh-6-12); }
  [lg\:size~="h:6/12"] { height: var(--size-wh-6-12); }
  [lg\:size~="w:7/12"] { width: var(--size-wh-7-12); }
  [lg\:size~="h:7/12"] { height: var(--size-wh-7-12); }
  [lg\:size~="w:8/12"] { width: var(--size-wh-8-12); }
  [lg\:size~="h:8/12"] { height: var(--size-wh-8-12); }
  [lg\:size~="w:9/12"] { width: var(--size-wh-9-12); }
  [lg\:size~="h:9/12"] { height: var(--size-wh-9-12); }
  [lg\:size~="w:10/12"] { width: var(--size-wh-10-12); }
  [lg\:size~="h:10/12"] { height: var(--size-wh-10-12); }
  [lg\:size~="w:11/12"] { width: var(--size-wh-11-12); }
  [lg\:size~="h:11/12"] { height: var(--size-wh-11-12); }
  [lg\:size~="w:auto"] { width: var(--size-wh-auto); }
  [lg\:size~="h:auto"] { height: var(--size-wh-auto); }
  [lg\:size~="w:min"] { width: var(--size-wh-min); }
  [lg\:size~="h:min"] { height: var(--size-wh-min); }
  [lg\:size~="w:max"] { width: var(--size-wh-max); }
  [lg\:size~="h:max"] { height: var(--size-wh-max); }
  [lg\:size~="w:fit"] { width: var(--size-wh-fit); }
  [lg\:size~="h:fit"] { height: var(--size-wh-fit); }
  [lg\:size~="w:full"] { width: var(--size-wh-full); }
  [lg\:size~="h:full"] { height: var(--size-wh-full); }

  [lg\:size~="p:0"] { padding: var(--size-pm-0); }
  [lg\:size~="m:0"] { margin: var(--size-pm-0); }
  [lg\:size~="pt:0"] {  padding-top: var(--size-pm-0);  }
  [lg\:size~="mt:0"] {  margin-top: var(--size-pm-0);  }
  [lg\:size~="ps:0"] {  padding-left: var(--size-pm-0);  }
  [lg\:size~="ms:0"] {  margin-left: var(--size-pm-0);  }
  [lg\:size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
  [lg\:size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
  [lg\:size~="pe:0"] {  padding-right: var(--size-pm-0);  }
  [lg\:size~="me:0"] {  margin-right: var(--size-pm-0);  }
  [lg\:size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
  [lg\:size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
  [lg\:size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
  [lg\:size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
  [lg\:size~="p:0.5"] { padding: var(--size-pm-0-5); }
  [lg\:size~="m:0.5"] { margin: var(--size-pm-0-5); }
  [lg\:size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
  [lg\:size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
  [lg\:size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
  [lg\:size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
  [lg\:size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
  [lg\:size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
  [lg\:size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
  [lg\:size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
  [lg\:size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
  [lg\:size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
  [lg\:size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
  [lg\:size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
  [lg\:size~="p:1"] { padding: var(--size-pm-1); }
  [lg\:size~="m:1"] { margin: var(--size-pm-1); }
  [lg\:size~="pt:1"] {  padding-top: var(--size-pm-1);  }
  [lg\:size~="mt:1"] {  margin-top: var(--size-pm-1);  }
  [lg\:size~="ps:1"] {  padding-left: var(--size-pm-1);  }
  [lg\:size~="ms:1"] {  margin-left: var(--size-pm-1);  }
  [lg\:size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
  [lg\:size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
  [lg\:size~="pe:1"] {  padding-right: var(--size-pm-1);  }
  [lg\:size~="me:1"] {  margin-right: var(--size-pm-1);  }
  [lg\:size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
  [lg\:size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
  [lg\:size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
  [lg\:size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
  [lg\:size~="p:1.5"] { padding: var(--size-pm-1-5); }
  [lg\:size~="m:1.5"] { margin: var(--size-pm-1-5); }
  [lg\:size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
  [lg\:size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
  [lg\:size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
  [lg\:size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
  [lg\:size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
  [lg\:size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
  [lg\:size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
  [lg\:size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
  [lg\:size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
  [lg\:size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
  [lg\:size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
  [lg\:size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
  [lg\:size~="p:2"] { padding: var(--size-pm-2); }
  [lg\:size~="m:2"] { margin: var(--size-pm-2); }
  [lg\:size~="pt:2"] {  padding-top: var(--size-pm-2);  }
  [lg\:size~="mt:2"] {  margin-top: var(--size-pm-2);  }
  [lg\:size~="ps:2"] {  padding-left: var(--size-pm-2);  }
  [lg\:size~="ms:2"] {  margin-left: var(--size-pm-2);  }
  [lg\:size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
  [lg\:size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
  [lg\:size~="pe:2"] {  padding-right: var(--size-pm-2);  }
  [lg\:size~="me:2"] {  margin-right: var(--size-pm-2);  }
  [lg\:size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
  [lg\:size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
  [lg\:size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
  [lg\:size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
  [lg\:size~="p:2.5"] { padding: var(--size-pm-2-5); }
  [lg\:size~="m:2.5"] { margin: var(--size-pm-2-5); }
  [lg\:size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
  [lg\:size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
  [lg\:size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
  [lg\:size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
  [lg\:size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
  [lg\:size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
  [lg\:size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
  [lg\:size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
  [lg\:size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
  [lg\:size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
  [lg\:size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
  [lg\:size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
  [lg\:size~="p:3"] { padding: var(--size-pm-3); }
  [lg\:size~="m:3"] { margin: var(--size-pm-3); }
  [lg\:size~="pt:3"] {  padding-top: var(--size-pm-3);  }
  [lg\:size~="mt:3"] {  margin-top: var(--size-pm-3);  }
  [lg\:size~="ps:3"] {  padding-left: var(--size-pm-3);  }
  [lg\:size~="ms:3"] {  margin-left: var(--size-pm-3);  }
  [lg\:size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
  [lg\:size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
  [lg\:size~="pe:3"] {  padding-right: var(--size-pm-3);  }
  [lg\:size~="me:3"] {  margin-right: var(--size-pm-3);  }
  [lg\:size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
  [lg\:size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
  [lg\:size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
  [lg\:size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
  [lg\:size~="p:4"] { padding: var(--size-pm-4); }
  [lg\:size~="m:4"] { margin: var(--size-pm-4); }
  [lg\:size~="pt:4"] {  padding-top: var(--size-pm-4);  }
  [lg\:size~="mt:4"] {  margin-top: var(--size-pm-4);  }
  [lg\:size~="ps:4"] {  padding-left: var(--size-pm-4);  }
  [lg\:size~="ms:4"] {  margin-left: var(--size-pm-4);  }
  [lg\:size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
  [lg\:size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
  [lg\:size~="pe:4"] {  padding-right: var(--size-pm-4);  }
  [lg\:size~="me:4"] {  margin-right: var(--size-pm-4);  }
  [lg\:size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
  [lg\:size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
  [lg\:size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
  [lg\:size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
  [lg\:size~="p:5"] { padding: var(--size-pm-5); }
  [lg\:size~="m:5"] { margin: var(--size-pm-5); }
  [lg\:size~="pt:5"] {  padding-top: var(--size-pm-5);  }
  [lg\:size~="mt:5"] {  margin-top: var(--size-pm-5);  }
  [lg\:size~="ps:5"] {  padding-left: var(--size-pm-5);  }
  [lg\:size~="ms:5"] {  margin-left: var(--size-pm-5);  }
  [lg\:size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
  [lg\:size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
  [lg\:size~="pe:5"] {  padding-right: var(--size-pm-5);  }
  [lg\:size~="me:5"] {  margin-right: var(--size-pm-5);  }
  [lg\:size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
  [lg\:size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
  [lg\:size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
  [lg\:size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
  [lg\:size~="p:6"] { padding: var(--size-pm-6); }
  [lg\:size~="m:6"] { margin: var(--size-pm-6); }
  [lg\:size~="pt:6"] {  padding-top: var(--size-pm-6);  }
  [lg\:size~="mt:6"] {  margin-top: var(--size-pm-6);  }
  [lg\:size~="ps:6"] {  padding-left: var(--size-pm-6);  }
  [lg\:size~="ms:6"] {  margin-left: var(--size-pm-6);  }
  [lg\:size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
  [lg\:size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
  [lg\:size~="pe:6"] {  padding-right: var(--size-pm-6);  }
  [lg\:size~="me:6"] {  margin-right: var(--size-pm-6);  }
  [lg\:size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
  [lg\:size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
  [lg\:size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
  [lg\:size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
  [lg\:size~="p:7"] { padding: var(--size-pm-7); }
  [lg\:size~="m:7"] { margin: var(--size-pm-7); }
  [lg\:size~="pt:7"] {  padding-top: var(--size-pm-7);  }
  [lg\:size~="mt:7"] {  margin-top: var(--size-pm-7);  }
  [lg\:size~="ps:7"] {  padding-left: var(--size-pm-7);  }
  [lg\:size~="ms:7"] {  margin-left: var(--size-pm-7);  }
  [lg\:size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
  [lg\:size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
  [lg\:size~="pe:7"] {  padding-right: var(--size-pm-7);  }
  [lg\:size~="me:7"] {  margin-right: var(--size-pm-7);  }
  [lg\:size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
  [lg\:size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
  [lg\:size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
  [lg\:size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
  [lg\:size~="p:8"] { padding: var(--size-pm-8); }
  [lg\:size~="m:8"] { margin: var(--size-pm-8); }
  [lg\:size~="pt:8"] {  padding-top: var(--size-pm-8);  }
  [lg\:size~="mt:8"] {  margin-top: var(--size-pm-8);  }
  [lg\:size~="ps:8"] {  padding-left: var(--size-pm-8);  }
  [lg\:size~="ms:8"] {  margin-left: var(--size-pm-8);  }
  [lg\:size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
  [lg\:size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
  [lg\:size~="pe:8"] {  padding-right: var(--size-pm-8);  }
  [lg\:size~="me:8"] {  margin-right: var(--size-pm-8);  }
  [lg\:size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
  [lg\:size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
  [lg\:size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
  [lg\:size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
  [lg\:size~="p:9"] { padding: var(--size-pm-9); }
  [lg\:size~="m:9"] { margin: var(--size-pm-9); }
  [lg\:size~="pt:9"] {  padding-top: var(--size-pm-9);  }
  [lg\:size~="mt:9"] {  margin-top: var(--size-pm-9);  }
  [lg\:size~="ps:9"] {  padding-left: var(--size-pm-9);  }
  [lg\:size~="ms:9"] {  margin-left: var(--size-pm-9);  }
  [lg\:size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
  [lg\:size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
  [lg\:size~="pe:9"] {  padding-right: var(--size-pm-9);  }
  [lg\:size~="me:9"] {  margin-right: var(--size-pm-9);  }
  [lg\:size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
  [lg\:size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
  [lg\:size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
  [lg\:size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
  [lg\:size~="p:10"] { padding: var(--size-pm-10); }
  [lg\:size~="m:10"] { margin: var(--size-pm-10); }
  [lg\:size~="pt:10"] {  padding-top: var(--size-pm-10);  }
  [lg\:size~="mt:10"] {  margin-top: var(--size-pm-10);  }
  [lg\:size~="ps:10"] {  padding-left: var(--size-pm-10);  }
  [lg\:size~="ms:10"] {  margin-left: var(--size-pm-10);  }
  [lg\:size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
  [lg\:size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
  [lg\:size~="pe:10"] {  padding-right: var(--size-pm-10);  }
  [lg\:size~="me:10"] {  margin-right: var(--size-pm-10);  }
  [lg\:size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
  [lg\:size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
  [lg\:size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
  [lg\:size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
  [lg\:size~="p:auto"] { padding: var(--size-pm-auto); }
  [lg\:size~="m:auto"] { margin: var(--size-pm-auto); }
  [lg\:size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
  [lg\:size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
  [lg\:size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
  [lg\:size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
  [lg\:size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
  [lg\:size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
  [lg\:size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
  [lg\:size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
  [lg\:size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
  [lg\:size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
  [lg\:size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
  [lg\:size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }
}
@media (min-width: 1280px) {
  [xl\:size~="w:auto"] { width: auto; }
  [xl\:size~="w:full"] { width: 100%; }
  [xl\:size~="w:expand"] {width: auto; flex: 1;}
  [xl\:size~="h:auto"] { height: auto; }
  [xl\:size~="h:full"] { height: 100%; }
  [xl\:size~="h:expand"] { height: auto; flex: 1; }
  [xl\:size~="w:1/2"] { width: var(--size-wh-1-2); }
  [xl\:size~="h:1/2"] { height: var(--size-wh-1-2); }
  [xl\:size~="w:1/3"] { width: var(--size-wh-1-3); }
  [xl\:size~="h:1/3"] { height: var(--size-wh-1-3); }
  [xl\:size~="w:2/3"] { width: var(--size-wh-2-3); }
  [xl\:size~="h:2/3"] { height: var(--size-wh-2-3); }
  [xl\:size~="w:1/4"] { width: var(--size-wh-1-4); }
  [xl\:size~="h:1/4"] { height: var(--size-wh-1-4); }
  [xl\:size~="w:2/4"] { width: var(--size-wh-2-4); }
  [xl\:size~="h:2/4"] { height: var(--size-wh-2-4); }
  [xl\:size~="w:3/4"] { width: var(--size-wh-3-4); }
  [xl\:size~="h:3/4"] { height: var(--size-wh-3-4); }
  [xl\:size~="w:1/5"] { width: var(--size-wh-1-5); }
  [xl\:size~="h:1/5"] { height: var(--size-wh-1-5); }
  [xl\:size~="w:2/5"] { width: var(--size-wh-2-5); }
  [xl\:size~="h:2/5"] { height: var(--size-wh-2-5); }
  [xl\:size~="w:3/5"] { width: var(--size-wh-3-5); }
  [xl\:size~="h:3/5"] { height: var(--size-wh-3-5); }
  [xl\:size~="w:4/5"] { width: var(--size-wh-4-5); }
  [xl\:size~="h:4/5"] { height: var(--size-wh-4-5); }
  [xl\:size~="w:1/6"] { width: var(--size-wh-1-6); }
  [xl\:size~="h:1/6"] { height: var(--size-wh-1-6); }
  [xl\:size~="w:5/6"] { width: var(--size-wh-5-6); }
  [xl\:size~="h:5/6"] { height: var(--size-wh-5-6); }
  [xl\:size~="w:1/8"] { width: var(--size-wh-1-8); }
  [xl\:size~="h:1/8"] { height: var(--size-wh-1-8); }
  [xl\:size~="w:2/8"] { width: var(--size-wh-2-8); }
  [xl\:size~="h:2/8"] { height: var(--size-wh-2-8); }
  [xl\:size~="w:3/8"] { width: var(--size-wh-3-8); }
  [xl\:size~="h:3/8"] { height: var(--size-wh-3-8); }
  [xl\:size~="w:4/8"] { width: var(--size-wh-4-8); }
  [xl\:size~="h:4/8"] { height: var(--size-wh-4-8); }
  [xl\:size~="w:5/8"] { width: var(--size-wh-5-8); }
  [xl\:size~="h:5/8"] { height: var(--size-wh-5-8); }
  [xl\:size~="w:6/8"] { width: var(--size-wh-6-8); }
  [xl\:size~="h:6/8"] { height: var(--size-wh-6-8); }
  [xl\:size~="w:7/8"] { width: var(--size-wh-7-8); }
  [xl\:size~="h:7/8"] { height: var(--size-wh-7-8); }
  [xl\:size~="w:1/10"] { width: var(--size-wh-1-10); }
  [xl\:size~="h:1/10"] { height: var(--size-wh-1-10); }
  [xl\:size~="w:2/10"] { width: var(--size-wh-2-10); }
  [xl\:size~="h:2/10"] { height: var(--size-wh-2-10); }
  [xl\:size~="w:3/10"] { width: var(--size-wh-3-10); }
  [xl\:size~="h:3/10"] { height: var(--size-wh-3-10); }
  [xl\:size~="w:4/10"] { width: var(--size-wh-4-10); }
  [xl\:size~="h:4/10"] { height: var(--size-wh-4-10); }
  [xl\:size~="w:5/10"] { width: var(--size-wh-5-10); }
  [xl\:size~="h:5/10"] { height: var(--size-wh-5-10); }
  [xl\:size~="w:6/10"] { width: var(--size-wh-6-10); }
  [xl\:size~="h:6/10"] { height: var(--size-wh-6-10); }
  [xl\:size~="w:7/10"] { width: var(--size-wh-7-10); }
  [xl\:size~="h:7/10"] { height: var(--size-wh-7-10); }
  [xl\:size~="w:8/10"] { width: var(--size-wh-8-10); }
  [xl\:size~="h:8/10"] { height: var(--size-wh-8-10); }
  [xl\:size~="w:9/10"] { width: var(--size-wh-9-10); }
  [xl\:size~="h:9/10"] { height: var(--size-wh-9-10); }
  [xl\:size~="w:1/12"] { width: var(--size-wh-1-12); }
  [xl\:size~="h:1/12"] { height: var(--size-wh-1-12); }
  [xl\:size~="w:2/12"] { width: var(--size-wh-2-12); }
  [xl\:size~="h:2/12"] { height: var(--size-wh-2-12); }
  [xl\:size~="w:3/12"] { width: var(--size-wh-3-12); }
  [xl\:size~="h:3/12"] { height: var(--size-wh-3-12); }
  [xl\:size~="w:4/12"] { width: var(--size-wh-4-12); }
  [xl\:size~="h:4/12"] { height: var(--size-wh-4-12); }
  [xl\:size~="w:5/12"] { width: var(--size-wh-5-12); }
  [xl\:size~="h:5/12"] { height: var(--size-wh-5-12); }
  [xl\:size~="w:6/12"] { width: var(--size-wh-6-12); }
  [xl\:size~="h:6/12"] { height: var(--size-wh-6-12); }
  [xl\:size~="w:7/12"] { width: var(--size-wh-7-12); }
  [xl\:size~="h:7/12"] { height: var(--size-wh-7-12); }
  [xl\:size~="w:8/12"] { width: var(--size-wh-8-12); }
  [xl\:size~="h:8/12"] { height: var(--size-wh-8-12); }
  [xl\:size~="w:9/12"] { width: var(--size-wh-9-12); }
  [xl\:size~="h:9/12"] { height: var(--size-wh-9-12); }
  [xl\:size~="w:10/12"] { width: var(--size-wh-10-12); }
  [xl\:size~="h:10/12"] { height: var(--size-wh-10-12); }
  [xl\:size~="w:11/12"] { width: var(--size-wh-11-12); }
  [xl\:size~="h:11/12"] { height: var(--size-wh-11-12); }
  [xl\:size~="w:auto"] { width: var(--size-wh-auto); }
  [xl\:size~="h:auto"] { height: var(--size-wh-auto); }
  [xl\:size~="w:min"] { width: var(--size-wh-min); }
  [xl\:size~="h:min"] { height: var(--size-wh-min); }
  [xl\:size~="w:max"] { width: var(--size-wh-max); }
  [xl\:size~="h:max"] { height: var(--size-wh-max); }
  [xl\:size~="w:fit"] { width: var(--size-wh-fit); }
  [xl\:size~="h:fit"] { height: var(--size-wh-fit); }
  [xl\:size~="w:full"] { width: var(--size-wh-full); }
  [xl\:size~="h:full"] { height: var(--size-wh-full); }

  [xl\:size~="p:0"] { padding: var(--size-pm-0); }
  [xl\:size~="m:0"] { margin: var(--size-pm-0); }
  [xl\:size~="pt:0"] {  padding-top: var(--size-pm-0);  }
  [xl\:size~="mt:0"] {  margin-top: var(--size-pm-0);  }
  [xl\:size~="ps:0"] {  padding-left: var(--size-pm-0);  }
  [xl\:size~="ms:0"] {  margin-left: var(--size-pm-0);  }
  [xl\:size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
  [xl\:size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
  [xl\:size~="pe:0"] {  padding-right: var(--size-pm-0);  }
  [xl\:size~="me:0"] {  margin-right: var(--size-pm-0);  }
  [xl\:size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
  [xl\:size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
  [xl\:size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
  [xl\:size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
  [xl\:size~="p:0.5"] { padding: var(--size-pm-0-5); }
  [xl\:size~="m:0.5"] { margin: var(--size-pm-0-5); }
  [xl\:size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
  [xl\:size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
  [xl\:size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
  [xl\:size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
  [xl\:size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
  [xl\:size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
  [xl\:size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
  [xl\:size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
  [xl\:size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
  [xl\:size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
  [xl\:size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
  [xl\:size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
  [xl\:size~="p:1"] { padding: var(--size-pm-1); }
  [xl\:size~="m:1"] { margin: var(--size-pm-1); }
  [xl\:size~="pt:1"] {  padding-top: var(--size-pm-1);  }
  [xl\:size~="mt:1"] {  margin-top: var(--size-pm-1);  }
  [xl\:size~="ps:1"] {  padding-left: var(--size-pm-1);  }
  [xl\:size~="ms:1"] {  margin-left: var(--size-pm-1);  }
  [xl\:size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
  [xl\:size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
  [xl\:size~="pe:1"] {  padding-right: var(--size-pm-1);  }
  [xl\:size~="me:1"] {  margin-right: var(--size-pm-1);  }
  [xl\:size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
  [xl\:size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
  [xl\:size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
  [xl\:size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
  [xl\:size~="p:1.5"] { padding: var(--size-pm-1-5); }
  [xl\:size~="m:1.5"] { margin: var(--size-pm-1-5); }
  [xl\:size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
  [xl\:size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
  [xl\:size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
  [xl\:size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
  [xl\:size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
  [xl\:size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
  [xl\:size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
  [xl\:size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
  [xl\:size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
  [xl\:size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
  [xl\:size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
  [xl\:size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
  [xl\:size~="p:2"] { padding: var(--size-pm-2); }
  [xl\:size~="m:2"] { margin: var(--size-pm-2); }
  [xl\:size~="pt:2"] {  padding-top: var(--size-pm-2);  }
  [xl\:size~="mt:2"] {  margin-top: var(--size-pm-2);  }
  [xl\:size~="ps:2"] {  padding-left: var(--size-pm-2);  }
  [xl\:size~="ms:2"] {  margin-left: var(--size-pm-2);  }
  [xl\:size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
  [xl\:size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
  [xl\:size~="pe:2"] {  padding-right: var(--size-pm-2);  }
  [xl\:size~="me:2"] {  margin-right: var(--size-pm-2);  }
  [xl\:size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
  [xl\:size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
  [xl\:size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
  [xl\:size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
  [xl\:size~="p:2.5"] { padding: var(--size-pm-2-5); }
  [xl\:size~="m:2.5"] { margin: var(--size-pm-2-5); }
  [xl\:size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
  [xl\:size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
  [xl\:size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
  [xl\:size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
  [xl\:size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
  [xl\:size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
  [xl\:size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
  [xl\:size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
  [xl\:size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
  [xl\:size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
  [xl\:size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
  [xl\:size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
  [xl\:size~="p:3"] { padding: var(--size-pm-3); }
  [xl\:size~="m:3"] { margin: var(--size-pm-3); }
  [xl\:size~="pt:3"] {  padding-top: var(--size-pm-3);  }
  [xl\:size~="mt:3"] {  margin-top: var(--size-pm-3);  }
  [xl\:size~="ps:3"] {  padding-left: var(--size-pm-3);  }
  [xl\:size~="ms:3"] {  margin-left: var(--size-pm-3);  }
  [xl\:size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
  [xl\:size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
  [xl\:size~="pe:3"] {  padding-right: var(--size-pm-3);  }
  [xl\:size~="me:3"] {  margin-right: var(--size-pm-3);  }
  [xl\:size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
  [xl\:size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
  [xl\:size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
  [xl\:size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
  [xl\:size~="p:4"] { padding: var(--size-pm-4); }
  [xl\:size~="m:4"] { margin: var(--size-pm-4); }
  [xl\:size~="pt:4"] {  padding-top: var(--size-pm-4);  }
  [xl\:size~="mt:4"] {  margin-top: var(--size-pm-4);  }
  [xl\:size~="ps:4"] {  padding-left: var(--size-pm-4);  }
  [xl\:size~="ms:4"] {  margin-left: var(--size-pm-4);  }
  [xl\:size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
  [xl\:size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
  [xl\:size~="pe:4"] {  padding-right: var(--size-pm-4);  }
  [xl\:size~="me:4"] {  margin-right: var(--size-pm-4);  }
  [xl\:size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
  [xl\:size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
  [xl\:size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
  [xl\:size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
  [xl\:size~="p:5"] { padding: var(--size-pm-5); }
  [xl\:size~="m:5"] { margin: var(--size-pm-5); }
  [xl\:size~="pt:5"] {  padding-top: var(--size-pm-5);  }
  [xl\:size~="mt:5"] {  margin-top: var(--size-pm-5);  }
  [xl\:size~="ps:5"] {  padding-left: var(--size-pm-5);  }
  [xl\:size~="ms:5"] {  margin-left: var(--size-pm-5);  }
  [xl\:size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
  [xl\:size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
  [xl\:size~="pe:5"] {  padding-right: var(--size-pm-5);  }
  [xl\:size~="me:5"] {  margin-right: var(--size-pm-5);  }
  [xl\:size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
  [xl\:size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
  [xl\:size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
  [xl\:size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
  [xl\:size~="p:6"] { padding: var(--size-pm-6); }
  [xl\:size~="m:6"] { margin: var(--size-pm-6); }
  [xl\:size~="pt:6"] {  padding-top: var(--size-pm-6);  }
  [xl\:size~="mt:6"] {  margin-top: var(--size-pm-6);  }
  [xl\:size~="ps:6"] {  padding-left: var(--size-pm-6);  }
  [xl\:size~="ms:6"] {  margin-left: var(--size-pm-6);  }
  [xl\:size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
  [xl\:size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
  [xl\:size~="pe:6"] {  padding-right: var(--size-pm-6);  }
  [xl\:size~="me:6"] {  margin-right: var(--size-pm-6);  }
  [xl\:size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
  [xl\:size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
  [xl\:size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
  [xl\:size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
  [xl\:size~="p:7"] { padding: var(--size-pm-7); }
  [xl\:size~="m:7"] { margin: var(--size-pm-7); }
  [xl\:size~="pt:7"] {  padding-top: var(--size-pm-7);  }
  [xl\:size~="mt:7"] {  margin-top: var(--size-pm-7);  }
  [xl\:size~="ps:7"] {  padding-left: var(--size-pm-7);  }
  [xl\:size~="ms:7"] {  margin-left: var(--size-pm-7);  }
  [xl\:size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
  [xl\:size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
  [xl\:size~="pe:7"] {  padding-right: var(--size-pm-7);  }
  [xl\:size~="me:7"] {  margin-right: var(--size-pm-7);  }
  [xl\:size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
  [xl\:size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
  [xl\:size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
  [xl\:size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
  [xl\:size~="p:8"] { padding: var(--size-pm-8); }
  [xl\:size~="m:8"] { margin: var(--size-pm-8); }
  [xl\:size~="pt:8"] {  padding-top: var(--size-pm-8);  }
  [xl\:size~="mt:8"] {  margin-top: var(--size-pm-8);  }
  [xl\:size~="ps:8"] {  padding-left: var(--size-pm-8);  }
  [xl\:size~="ms:8"] {  margin-left: var(--size-pm-8);  }
  [xl\:size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
  [xl\:size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
  [xl\:size~="pe:8"] {  padding-right: var(--size-pm-8);  }
  [xl\:size~="me:8"] {  margin-right: var(--size-pm-8);  }
  [xl\:size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
  [xl\:size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
  [xl\:size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
  [xl\:size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
  [xl\:size~="p:9"] { padding: var(--size-pm-9); }
  [xl\:size~="m:9"] { margin: var(--size-pm-9); }
  [xl\:size~="pt:9"] {  padding-top: var(--size-pm-9);  }
  [xl\:size~="mt:9"] {  margin-top: var(--size-pm-9);  }
  [xl\:size~="ps:9"] {  padding-left: var(--size-pm-9);  }
  [xl\:size~="ms:9"] {  margin-left: var(--size-pm-9);  }
  [xl\:size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
  [xl\:size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
  [xl\:size~="pe:9"] {  padding-right: var(--size-pm-9);  }
  [xl\:size~="me:9"] {  margin-right: var(--size-pm-9);  }
  [xl\:size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
  [xl\:size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
  [xl\:size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
  [xl\:size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
  [xl\:size~="p:10"] { padding: var(--size-pm-10); }
  [xl\:size~="m:10"] { margin: var(--size-pm-10); }
  [xl\:size~="pt:10"] {  padding-top: var(--size-pm-10);  }
  [xl\:size~="mt:10"] {  margin-top: var(--size-pm-10);  }
  [xl\:size~="ps:10"] {  padding-left: var(--size-pm-10);  }
  [xl\:size~="ms:10"] {  margin-left: var(--size-pm-10);  }
  [xl\:size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
  [xl\:size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
  [xl\:size~="pe:10"] {  padding-right: var(--size-pm-10);  }
  [xl\:size~="me:10"] {  margin-right: var(--size-pm-10);  }
  [xl\:size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
  [xl\:size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
  [xl\:size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
  [xl\:size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
  [xl\:size~="p:auto"] { padding: var(--size-pm-auto); }
  [xl\:size~="m:auto"] { margin: var(--size-pm-auto); }
  [xl\:size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
  [xl\:size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
  [xl\:size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
  [xl\:size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
  [xl\:size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
  [xl\:size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
  [xl\:size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
  [xl\:size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
  [xl\:size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
  [xl\:size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
  [xl\:size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
  [xl\:size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }
}
@media (min-width: 1536px) {
  [xxl\:size~="w:auto"] { width: auto; }
  [xxl\:size~="w:full"] { width: 100%; }
  [xxl\:size~="w:expand"] {width: auto; flex: 1;}
  [xxl\:size~="h:auto"] { height: auto; }
  [xxl\:size~="h:full"] { height: 100%; }
  [xxl\:size~="h:expand"] { height: auto; flex: 1; }
  [xxl\:size~="w:1/2"] { width: var(--size-wh-1-2); }
  [xxl\:size~="h:1/2"] { height: var(--size-wh-1-2); }
  [xxl\:size~="w:1/3"] { width: var(--size-wh-1-3); }
  [xxl\:size~="h:1/3"] { height: var(--size-wh-1-3); }
  [xxl\:size~="w:2/3"] { width: var(--size-wh-2-3); }
  [xxl\:size~="h:2/3"] { height: var(--size-wh-2-3); }
  [xxl\:size~="w:1/4"] { width: var(--size-wh-1-4); }
  [xxl\:size~="h:1/4"] { height: var(--size-wh-1-4); }
  [xxl\:size~="w:2/4"] { width: var(--size-wh-2-4); }
  [xxl\:size~="h:2/4"] { height: var(--size-wh-2-4); }
  [xxl\:size~="w:3/4"] { width: var(--size-wh-3-4); }
  [xxl\:size~="h:3/4"] { height: var(--size-wh-3-4); }
  [xxl\:size~="w:1/5"] { width: var(--size-wh-1-5); }
  [xxl\:size~="h:1/5"] { height: var(--size-wh-1-5); }
  [xxl\:size~="w:2/5"] { width: var(--size-wh-2-5); }
  [xxl\:size~="h:2/5"] { height: var(--size-wh-2-5); }
  [xxl\:size~="w:3/5"] { width: var(--size-wh-3-5); }
  [xxl\:size~="h:3/5"] { height: var(--size-wh-3-5); }
  [xxl\:size~="w:4/5"] { width: var(--size-wh-4-5); }
  [xxl\:size~="h:4/5"] { height: var(--size-wh-4-5); }
  [xxl\:size~="w:1/6"] { width: var(--size-wh-1-6); }
  [xxl\:size~="h:1/6"] { height: var(--size-wh-1-6); }
  [xxl\:size~="w:5/6"] { width: var(--size-wh-5-6); }
  [xxl\:size~="h:5/6"] { height: var(--size-wh-5-6); }
  [xxl\:size~="w:1/8"] { width: var(--size-wh-1-8); }
  [xxl\:size~="h:1/8"] { height: var(--size-wh-1-8); }
  [xxl\:size~="w:2/8"] { width: var(--size-wh-2-8); }
  [xxl\:size~="h:2/8"] { height: var(--size-wh-2-8); }
  [xxl\:size~="w:3/8"] { width: var(--size-wh-3-8); }
  [xxl\:size~="h:3/8"] { height: var(--size-wh-3-8); }
  [xxl\:size~="w:4/8"] { width: var(--size-wh-4-8); }
  [xxl\:size~="h:4/8"] { height: var(--size-wh-4-8); }
  [xxl\:size~="w:5/8"] { width: var(--size-wh-5-8); }
  [xxl\:size~="h:5/8"] { height: var(--size-wh-5-8); }
  [xxl\:size~="w:6/8"] { width: var(--size-wh-6-8); }
  [xxl\:size~="h:6/8"] { height: var(--size-wh-6-8); }
  [xxl\:size~="w:7/8"] { width: var(--size-wh-7-8); }
  [xxl\:size~="h:7/8"] { height: var(--size-wh-7-8); }
  [xxl\:size~="w:1/10"] { width: var(--size-wh-1-10); }
  [xxl\:size~="h:1/10"] { height: var(--size-wh-1-10); }
  [xxl\:size~="w:2/10"] { width: var(--size-wh-2-10); }
  [xxl\:size~="h:2/10"] { height: var(--size-wh-2-10); }
  [xxl\:size~="w:3/10"] { width: var(--size-wh-3-10); }
  [xxl\:size~="h:3/10"] { height: var(--size-wh-3-10); }
  [xxl\:size~="w:4/10"] { width: var(--size-wh-4-10); }
  [xxl\:size~="h:4/10"] { height: var(--size-wh-4-10); }
  [xxl\:size~="w:5/10"] { width: var(--size-wh-5-10); }
  [xxl\:size~="h:5/10"] { height: var(--size-wh-5-10); }
  [xxl\:size~="w:6/10"] { width: var(--size-wh-6-10); }
  [xxl\:size~="h:6/10"] { height: var(--size-wh-6-10); }
  [xxl\:size~="w:7/10"] { width: var(--size-wh-7-10); }
  [xxl\:size~="h:7/10"] { height: var(--size-wh-7-10); }
  [xxl\:size~="w:8/10"] { width: var(--size-wh-8-10); }
  [xxl\:size~="h:8/10"] { height: var(--size-wh-8-10); }
  [xxl\:size~="w:9/10"] { width: var(--size-wh-9-10); }
  [xxl\:size~="h:9/10"] { height: var(--size-wh-9-10); }
  [xxl\:size~="w:1/12"] { width: var(--size-wh-1-12); }
  [xxl\:size~="h:1/12"] { height: var(--size-wh-1-12); }
  [xxl\:size~="w:2/12"] { width: var(--size-wh-2-12); }
  [xxl\:size~="h:2/12"] { height: var(--size-wh-2-12); }
  [xxl\:size~="w:3/12"] { width: var(--size-wh-3-12); }
  [xxl\:size~="h:3/12"] { height: var(--size-wh-3-12); }
  [xxl\:size~="w:4/12"] { width: var(--size-wh-4-12); }
  [xxl\:size~="h:4/12"] { height: var(--size-wh-4-12); }
  [xxl\:size~="w:5/12"] { width: var(--size-wh-5-12); }
  [xxl\:size~="h:5/12"] { height: var(--size-wh-5-12); }
  [xxl\:size~="w:6/12"] { width: var(--size-wh-6-12); }
  [xxl\:size~="h:6/12"] { height: var(--size-wh-6-12); }
  [xxl\:size~="w:7/12"] { width: var(--size-wh-7-12); }
  [xxl\:size~="h:7/12"] { height: var(--size-wh-7-12); }
  [xxl\:size~="w:8/12"] { width: var(--size-wh-8-12); }
  [xxl\:size~="h:8/12"] { height: var(--size-wh-8-12); }
  [xxl\:size~="w:9/12"] { width: var(--size-wh-9-12); }
  [xxl\:size~="h:9/12"] { height: var(--size-wh-9-12); }
  [xxl\:size~="w:10/12"] { width: var(--size-wh-10-12); }
  [xxl\:size~="h:10/12"] { height: var(--size-wh-10-12); }
  [xxl\:size~="w:11/12"] { width: var(--size-wh-11-12); }
  [xxl\:size~="h:11/12"] { height: var(--size-wh-11-12); }
  [xxl\:size~="w:auto"] { width: var(--size-wh-auto); }
  [xxl\:size~="h:auto"] { height: var(--size-wh-auto); }
  [xxl\:size~="w:min"] { width: var(--size-wh-min); }
  [xxl\:size~="h:min"] { height: var(--size-wh-min); }
  [xxl\:size~="w:max"] { width: var(--size-wh-max); }
  [xxl\:size~="h:max"] { height: var(--size-wh-max); }
  [xxl\:size~="w:fit"] { width: var(--size-wh-fit); }
  [xxl\:size~="h:fit"] { height: var(--size-wh-fit); }
  [xxl\:size~="w:full"] { width: var(--size-wh-full); }
  [xxl\:size~="h:full"] { height: var(--size-wh-full); }

  [xxl\:size~="p:0"] { padding: var(--size-pm-0); }
  [xxl\:size~="m:0"] { margin: var(--size-pm-0); }
  [xxl\:size~="pt:0"] {  padding-top: var(--size-pm-0);  }
  [xxl\:size~="mt:0"] {  margin-top: var(--size-pm-0);  }
  [xxl\:size~="ps:0"] {  padding-left: var(--size-pm-0);  }
  [xxl\:size~="ms:0"] {  margin-left: var(--size-pm-0);  }
  [xxl\:size~="pb:0"] {  padding-bottom: var(--size-pm-0);  }
  [xxl\:size~="mb:0"] {  margin-bottom: var(--size-pm-0);  }
  [xxl\:size~="pe:0"] {  padding-right: var(--size-pm-0);  }
  [xxl\:size~="me:0"] {  margin-right: var(--size-pm-0);  }
  [xxl\:size~="py:0"] {  padding-top: var(--size-pm-0);  padding-bottom: var(--size-pm-0);  }
  [xxl\:size~="my:0"] {  margin-top: var(--size-pm-0);  margin-bottom: var(--size-pm-0);  }
  [xxl\:size~="px:0"] {  padding-left: var(--size-pm-0);  padding-right: var(--size-pm-0);  }
  [xxl\:size~="mx:0"] {  margin-left: var(--size-pm-0);  margin-right: var(--size-pm-0);  }
  [xxl\:size~="p:0.5"] { padding: var(--size-pm-0-5); }
  [xxl\:size~="m:0.5"] { margin: var(--size-pm-0-5); }
  [xxl\:size~="pt:0.5"] {  padding-top: var(--size-pm-0-5);  }
  [xxl\:size~="mt:0.5"] {  margin-top: var(--size-pm-0-5);  }
  [xxl\:size~="ps:0.5"] {  padding-left: var(--size-pm-0-5);  }
  [xxl\:size~="ms:0.5"] {  margin-left: var(--size-pm-0-5);  }
  [xxl\:size~="pb:0.5"] {  padding-bottom: var(--size-pm-0-5);  }
  [xxl\:size~="mb:0.5"] {  margin-bottom: var(--size-pm-0-5);  }
  [xxl\:size~="pe:0.5"] {  padding-right: var(--size-pm-0-5);  }
  [xxl\:size~="me:0.5"] {  margin-right: var(--size-pm-0-5);  }
  [xxl\:size~="py:0.5"] {  padding-top: var(--size-pm-0-5);  padding-bottom: var(--size-pm-0-5);  }
  [xxl\:size~="my:0.5"] {  margin-top: var(--size-pm-0-5);  margin-bottom: var(--size-pm-0-5);  }
  [xxl\:size~="px:0.5"] {  padding-left: var(--size-pm-0-5);  padding-right: var(--size-pm-0-5);  }
  [xxl\:size~="mx:0.5"] {  margin-left: var(--size-pm-0-5);  margin-right: var(--size-pm-0-5);  }
  [xxl\:size~="p:1"] { padding: var(--size-pm-1); }
  [xxl\:size~="m:1"] { margin: var(--size-pm-1); }
  [xxl\:size~="pt:1"] {  padding-top: var(--size-pm-1);  }
  [xxl\:size~="mt:1"] {  margin-top: var(--size-pm-1);  }
  [xxl\:size~="ps:1"] {  padding-left: var(--size-pm-1);  }
  [xxl\:size~="ms:1"] {  margin-left: var(--size-pm-1);  }
  [xxl\:size~="pb:1"] {  padding-bottom: var(--size-pm-1);  }
  [xxl\:size~="mb:1"] {  margin-bottom: var(--size-pm-1);  }
  [xxl\:size~="pe:1"] {  padding-right: var(--size-pm-1);  }
  [xxl\:size~="me:1"] {  margin-right: var(--size-pm-1);  }
  [xxl\:size~="py:1"] {  padding-top: var(--size-pm-1);  padding-bottom: var(--size-pm-1);  }
  [xxl\:size~="my:1"] {  margin-top: var(--size-pm-1);  margin-bottom: var(--size-pm-1);  }
  [xxl\:size~="px:1"] {  padding-left: var(--size-pm-1);  padding-right: var(--size-pm-1);  }
  [xxl\:size~="mx:1"] {  margin-left: var(--size-pm-1);  margin-right: var(--size-pm-1);  }
  [xxl\:size~="p:1.5"] { padding: var(--size-pm-1-5); }
  [xxl\:size~="m:1.5"] { margin: var(--size-pm-1-5); }
  [xxl\:size~="pt:1.5"] {  padding-top: var(--size-pm-1-5);  }
  [xxl\:size~="mt:1.5"] {  margin-top: var(--size-pm-1-5);  }
  [xxl\:size~="ps:1.5"] {  padding-left: var(--size-pm-1-5);  }
  [xxl\:size~="ms:1.5"] {  margin-left: var(--size-pm-1-5);  }
  [xxl\:size~="pb:1.5"] {  padding-bottom: var(--size-pm-1-5);  }
  [xxl\:size~="mb:1.5"] {  margin-bottom: var(--size-pm-1-5);  }
  [xxl\:size~="pe:1.5"] {  padding-right: var(--size-pm-1-5);  }
  [xxl\:size~="me:1.5"] {  margin-right: var(--size-pm-1-5);  }
  [xxl\:size~="py:1.5"] {  padding-top: var(--size-pm-1-5);  padding-bottom: var(--size-pm-1-5);  }
  [xxl\:size~="my:1.5"] {  margin-top: var(--size-pm-1-5);  margin-bottom: var(--size-pm-1-5);  }
  [xxl\:size~="px:1.5"] {  padding-left: var(--size-pm-1-5);  padding-right: var(--size-pm-1-5);  }
  [xxl\:size~="mx:1.5"] {  margin-left: var(--size-pm-1-5);  margin-right: var(--size-pm-1-5);  }
  [xxl\:size~="p:2"] { padding: var(--size-pm-2); }
  [xxl\:size~="m:2"] { margin: var(--size-pm-2); }
  [xxl\:size~="pt:2"] {  padding-top: var(--size-pm-2);  }
  [xxl\:size~="mt:2"] {  margin-top: var(--size-pm-2);  }
  [xxl\:size~="ps:2"] {  padding-left: var(--size-pm-2);  }
  [xxl\:size~="ms:2"] {  margin-left: var(--size-pm-2);  }
  [xxl\:size~="pb:2"] {  padding-bottom: var(--size-pm-2);  }
  [xxl\:size~="mb:2"] {  margin-bottom: var(--size-pm-2);  }
  [xxl\:size~="pe:2"] {  padding-right: var(--size-pm-2);  }
  [xxl\:size~="me:2"] {  margin-right: var(--size-pm-2);  }
  [xxl\:size~="py:2"] {  padding-top: var(--size-pm-2);  padding-bottom: var(--size-pm-2);  }
  [xxl\:size~="my:2"] {  margin-top: var(--size-pm-2);  margin-bottom: var(--size-pm-2);  }
  [xxl\:size~="px:2"] {  padding-left: var(--size-pm-2);  padding-right: var(--size-pm-2);  }
  [xxl\:size~="mx:2"] {  margin-left: var(--size-pm-2);  margin-right: var(--size-pm-2);  }
  [xxl\:size~="p:2.5"] { padding: var(--size-pm-2-5); }
  [xxl\:size~="m:2.5"] { margin: var(--size-pm-2-5); }
  [xxl\:size~="pt:2.5"] {  padding-top: var(--size-pm-2-5);  }
  [xxl\:size~="mt:2.5"] {  margin-top: var(--size-pm-2-5);  }
  [xxl\:size~="ps:2.5"] {  padding-left: var(--size-pm-2-5);  }
  [xxl\:size~="ms:2.5"] {  margin-left: var(--size-pm-2-5);  }
  [xxl\:size~="pb:2.5"] {  padding-bottom: var(--size-pm-2-5);  }
  [xxl\:size~="mb:2.5"] {  margin-bottom: var(--size-pm-2-5);  }
  [xxl\:size~="pe:2.5"] {  padding-right: var(--size-pm-2-5);  }
  [xxl\:size~="me:2.5"] {  margin-right: var(--size-pm-2-5);  }
  [xxl\:size~="py:2.5"] {  padding-top: var(--size-pm-2-5);  padding-bottom: var(--size-pm-2-5);  }
  [xxl\:size~="my:2.5"] {  margin-top: var(--size-pm-2-5);  margin-bottom: var(--size-pm-2-5);  }
  [xxl\:size~="px:2.5"] {  padding-left: var(--size-pm-2-5);  padding-right: var(--size-pm-2-5);  }
  [xxl\:size~="mx:2.5"] {  margin-left: var(--size-pm-2-5);  margin-right: var(--size-pm-2-5);  }
  [xxl\:size~="p:3"] { padding: var(--size-pm-3); }
  [xxl\:size~="m:3"] { margin: var(--size-pm-3); }
  [xxl\:size~="pt:3"] {  padding-top: var(--size-pm-3);  }
  [xxl\:size~="mt:3"] {  margin-top: var(--size-pm-3);  }
  [xxl\:size~="ps:3"] {  padding-left: var(--size-pm-3);  }
  [xxl\:size~="ms:3"] {  margin-left: var(--size-pm-3);  }
  [xxl\:size~="pb:3"] {  padding-bottom: var(--size-pm-3);  }
  [xxl\:size~="mb:3"] {  margin-bottom: var(--size-pm-3);  }
  [xxl\:size~="pe:3"] {  padding-right: var(--size-pm-3);  }
  [xxl\:size~="me:3"] {  margin-right: var(--size-pm-3);  }
  [xxl\:size~="py:3"] {  padding-top: var(--size-pm-3);  padding-bottom: var(--size-pm-3);  }
  [xxl\:size~="my:3"] {  margin-top: var(--size-pm-3);  margin-bottom: var(--size-pm-3);  }
  [xxl\:size~="px:3"] {  padding-left: var(--size-pm-3);  padding-right: var(--size-pm-3);  }
  [xxl\:size~="mx:3"] {  margin-left: var(--size-pm-3);  margin-right: var(--size-pm-3);  }
  [xxl\:size~="p:4"] { padding: var(--size-pm-4); }
  [xxl\:size~="m:4"] { margin: var(--size-pm-4); }
  [xxl\:size~="pt:4"] {  padding-top: var(--size-pm-4);  }
  [xxl\:size~="mt:4"] {  margin-top: var(--size-pm-4);  }
  [xxl\:size~="ps:4"] {  padding-left: var(--size-pm-4);  }
  [xxl\:size~="ms:4"] {  margin-left: var(--size-pm-4);  }
  [xxl\:size~="pb:4"] {  padding-bottom: var(--size-pm-4);  }
  [xxl\:size~="mb:4"] {  margin-bottom: var(--size-pm-4);  }
  [xxl\:size~="pe:4"] {  padding-right: var(--size-pm-4);  }
  [xxl\:size~="me:4"] {  margin-right: var(--size-pm-4);  }
  [xxl\:size~="py:4"] {  padding-top: var(--size-pm-4);  padding-bottom: var(--size-pm-4);  }
  [xxl\:size~="my:4"] {  margin-top: var(--size-pm-4);  margin-bottom: var(--size-pm-4);  }
  [xxl\:size~="px:4"] {  padding-left: var(--size-pm-4);  padding-right: var(--size-pm-4);  }
  [xxl\:size~="mx:4"] {  margin-left: var(--size-pm-4);  margin-right: var(--size-pm-4);  }
  [xxl\:size~="p:5"] { padding: var(--size-pm-5); }
  [xxl\:size~="m:5"] { margin: var(--size-pm-5); }
  [xxl\:size~="pt:5"] {  padding-top: var(--size-pm-5);  }
  [xxl\:size~="mt:5"] {  margin-top: var(--size-pm-5);  }
  [xxl\:size~="ps:5"] {  padding-left: var(--size-pm-5);  }
  [xxl\:size~="ms:5"] {  margin-left: var(--size-pm-5);  }
  [xxl\:size~="pb:5"] {  padding-bottom: var(--size-pm-5);  }
  [xxl\:size~="mb:5"] {  margin-bottom: var(--size-pm-5);  }
  [xxl\:size~="pe:5"] {  padding-right: var(--size-pm-5);  }
  [xxl\:size~="me:5"] {  margin-right: var(--size-pm-5);  }
  [xxl\:size~="py:5"] {  padding-top: var(--size-pm-5);  padding-bottom: var(--size-pm-5);  }
  [xxl\:size~="my:5"] {  margin-top: var(--size-pm-5);  margin-bottom: var(--size-pm-5);  }
  [xxl\:size~="px:5"] {  padding-left: var(--size-pm-5);  padding-right: var(--size-pm-5);  }
  [xxl\:size~="mx:5"] {  margin-left: var(--size-pm-5);  margin-right: var(--size-pm-5);  }
  [xxl\:size~="p:6"] { padding: var(--size-pm-6); }
  [xxl\:size~="m:6"] { margin: var(--size-pm-6); }
  [xxl\:size~="pt:6"] {  padding-top: var(--size-pm-6);  }
  [xxl\:size~="mt:6"] {  margin-top: var(--size-pm-6);  }
  [xxl\:size~="ps:6"] {  padding-left: var(--size-pm-6);  }
  [xxl\:size~="ms:6"] {  margin-left: var(--size-pm-6);  }
  [xxl\:size~="pb:6"] {  padding-bottom: var(--size-pm-6);  }
  [xxl\:size~="mb:6"] {  margin-bottom: var(--size-pm-6);  }
  [xxl\:size~="pe:6"] {  padding-right: var(--size-pm-6);  }
  [xxl\:size~="me:6"] {  margin-right: var(--size-pm-6);  }
  [xxl\:size~="py:6"] {  padding-top: var(--size-pm-6);  padding-bottom: var(--size-pm-6);  }
  [xxl\:size~="my:6"] {  margin-top: var(--size-pm-6);  margin-bottom: var(--size-pm-6);  }
  [xxl\:size~="px:6"] {  padding-left: var(--size-pm-6);  padding-right: var(--size-pm-6);  }
  [xxl\:size~="mx:6"] {  margin-left: var(--size-pm-6);  margin-right: var(--size-pm-6);  }
  [xxl\:size~="p:7"] { padding: var(--size-pm-7); }
  [xxl\:size~="m:7"] { margin: var(--size-pm-7); }
  [xxl\:size~="pt:7"] {  padding-top: var(--size-pm-7);  }
  [xxl\:size~="mt:7"] {  margin-top: var(--size-pm-7);  }
  [xxl\:size~="ps:7"] {  padding-left: var(--size-pm-7);  }
  [xxl\:size~="ms:7"] {  margin-left: var(--size-pm-7);  }
  [xxl\:size~="pb:7"] {  padding-bottom: var(--size-pm-7);  }
  [xxl\:size~="mb:7"] {  margin-bottom: var(--size-pm-7);  }
  [xxl\:size~="pe:7"] {  padding-right: var(--size-pm-7);  }
  [xxl\:size~="me:7"] {  margin-right: var(--size-pm-7);  }
  [xxl\:size~="py:7"] {  padding-top: var(--size-pm-7);  padding-bottom: var(--size-pm-7);  }
  [xxl\:size~="my:7"] {  margin-top: var(--size-pm-7);  margin-bottom: var(--size-pm-7);  }
  [xxl\:size~="px:7"] {  padding-left: var(--size-pm-7);  padding-right: var(--size-pm-7);  }
  [xxl\:size~="mx:7"] {  margin-left: var(--size-pm-7);  margin-right: var(--size-pm-7);  }
  [xxl\:size~="p:8"] { padding: var(--size-pm-8); }
  [xxl\:size~="m:8"] { margin: var(--size-pm-8); }
  [xxl\:size~="pt:8"] {  padding-top: var(--size-pm-8);  }
  [xxl\:size~="mt:8"] {  margin-top: var(--size-pm-8);  }
  [xxl\:size~="ps:8"] {  padding-left: var(--size-pm-8);  }
  [xxl\:size~="ms:8"] {  margin-left: var(--size-pm-8);  }
  [xxl\:size~="pb:8"] {  padding-bottom: var(--size-pm-8);  }
  [xxl\:size~="mb:8"] {  margin-bottom: var(--size-pm-8);  }
  [xxl\:size~="pe:8"] {  padding-right: var(--size-pm-8);  }
  [xxl\:size~="me:8"] {  margin-right: var(--size-pm-8);  }
  [xxl\:size~="py:8"] {  padding-top: var(--size-pm-8);  padding-bottom: var(--size-pm-8);  }
  [xxl\:size~="my:8"] {  margin-top: var(--size-pm-8);  margin-bottom: var(--size-pm-8);  }
  [xxl\:size~="px:8"] {  padding-left: var(--size-pm-8);  padding-right: var(--size-pm-8);  }
  [xxl\:size~="mx:8"] {  margin-left: var(--size-pm-8);  margin-right: var(--size-pm-8);  }
  [xxl\:size~="p:9"] { padding: var(--size-pm-9); }
  [xxl\:size~="m:9"] { margin: var(--size-pm-9); }
  [xxl\:size~="pt:9"] {  padding-top: var(--size-pm-9);  }
  [xxl\:size~="mt:9"] {  margin-top: var(--size-pm-9);  }
  [xxl\:size~="ps:9"] {  padding-left: var(--size-pm-9);  }
  [xxl\:size~="ms:9"] {  margin-left: var(--size-pm-9);  }
  [xxl\:size~="pb:9"] {  padding-bottom: var(--size-pm-9);  }
  [xxl\:size~="mb:9"] {  margin-bottom: var(--size-pm-9);  }
  [xxl\:size~="pe:9"] {  padding-right: var(--size-pm-9);  }
  [xxl\:size~="me:9"] {  margin-right: var(--size-pm-9);  }
  [xxl\:size~="py:9"] {  padding-top: var(--size-pm-9);  padding-bottom: var(--size-pm-9);  }
  [xxl\:size~="my:9"] {  margin-top: var(--size-pm-9);  margin-bottom: var(--size-pm-9);  }
  [xxl\:size~="px:9"] {  padding-left: var(--size-pm-9);  padding-right: var(--size-pm-9);  }
  [xxl\:size~="mx:9"] {  margin-left: var(--size-pm-9);  margin-right: var(--size-pm-9);  }
  [xxl\:size~="p:10"] { padding: var(--size-pm-10); }
  [xxl\:size~="m:10"] { margin: var(--size-pm-10); }
  [xxl\:size~="pt:10"] {  padding-top: var(--size-pm-10);  }
  [xxl\:size~="mt:10"] {  margin-top: var(--size-pm-10);  }
  [xxl\:size~="ps:10"] {  padding-left: var(--size-pm-10);  }
  [xxl\:size~="ms:10"] {  margin-left: var(--size-pm-10);  }
  [xxl\:size~="pb:10"] {  padding-bottom: var(--size-pm-10);  }
  [xxl\:size~="mb:10"] {  margin-bottom: var(--size-pm-10);  }
  [xxl\:size~="pe:10"] {  padding-right: var(--size-pm-10);  }
  [xxl\:size~="me:10"] {  margin-right: var(--size-pm-10);  }
  [xxl\:size~="py:10"] {  padding-top: var(--size-pm-10);  padding-bottom: var(--size-pm-10);  }
  [xxl\:size~="my:10"] {  margin-top: var(--size-pm-10);  margin-bottom: var(--size-pm-10);  }
  [xxl\:size~="px:10"] {  padding-left: var(--size-pm-10);  padding-right: var(--size-pm-10);  }
  [xxl\:size~="mx:10"] {  margin-left: var(--size-pm-10);  margin-right: var(--size-pm-10);  }
  [xxl\:size~="p:auto"] { padding: var(--size-pm-auto); }
  [xxl\:size~="m:auto"] { margin: var(--size-pm-auto); }
  [xxl\:size~="pt:auto"] {  padding-top: var(--size-pm-auto);  }
  [xxl\:size~="mt:auto"] {  margin-top: var(--size-pm-auto);  }
  [xxl\:size~="ps:auto"] {  padding-left: var(--size-pm-auto);  }
  [xxl\:size~="ms:auto"] {  margin-left: var(--size-pm-auto);  }
  [xxl\:size~="pb:auto"] {  padding-bottom: var(--size-pm-auto);  }
  [xxl\:size~="mb:auto"] {  margin-bottom: var(--size-pm-auto);  }
  [xxl\:size~="pe:auto"] {  padding-right: var(--size-pm-auto);  }
  [xxl\:size~="me:auto"] {  margin-right: var(--size-pm-auto);  }
  [xxl\:size~="py:auto"] {  padding-top: var(--size-pm-auto);  padding-bottom: var(--size-pm-auto);  }
  [xxl\:size~="my:auto"] {  margin-top: var(--size-pm-auto);  margin-bottom: var(--size-pm-auto);  }
  [xxl\:size~="px:auto"] {  padding-left: var(--size-pm-auto);  padding-right: var(--size-pm-auto);  }
  [xxl\:size~="mx:auto"] {  margin-left: var(--size-pm-auto);  margin-right: var(--size-pm-auto);  }
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}
table th, 
table td {
  padding: var(--size-pm-1) var(--size-pm-3);
  text-align: left;
  white-space: nowrap;
}
table th {
  letter-spacing: .04rem;
  font-weight: 500;
  font-size: 1.1rem;
}
table tbody tr:hover {
  background-color: var(--color-default-1);
}
/* sizes: table="sm" / table="lg" */
[table~="sm"] th, [table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
[table~="lg"] th, [table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
[table~="ring"] {
  border: 1px solid var(--color-default-2);
}
[table~="ring"] td,
[table~="ring"] th {
  border: 1px solid var(--color-default-2);
}
[table~="ring:x"] {
  border: none;
}
[table~="ring:x"] th,
[table~="ring:x"] td {
  border: none;
  border-right: 1px solid var(--color-default-2);
}
[table~="ring:x"] th:nth-last-child(1),
[table~="ring:x"] td:nth-last-child(1) {
  border: none;
}
[table~="ring:y"] {
  border: none;
}
[table~="ring:y"] th,
[table~="ring:y"] td {
  border: none;
}
[table~="ring:y"] tr {
  border-bottom: 1px solid var(--color-default-2);
}
[table~="ring:y"] tr:nth-last-child(1) td {
  border: none;
}
[table~="ring:y"] tfoot {
  border-top: 1px solid var(--color-default-2);
}
[table~="ring:y"] tfoot tr {
  border-bottom: none;
}
/* line color: table="ring:y ring:primary-3" */
[table~="ring:default"], [table~="ring:default"] :is(th, td, tr, tfoot) { border-color: var(--color-default); }
[table~="ring:default-1"], [table~="ring:default-1"] :is(th, td, tr, tfoot) { border-color: var(--color-default-1); }
[table~="ring:default-2"], [table~="ring:default-2"] :is(th, td, tr, tfoot) { border-color: var(--color-default-2); }
[table~="ring:default-3"], [table~="ring:default-3"] :is(th, td, tr, tfoot) { border-color: var(--color-default-3); }
[table~="ring:default-4"], [table~="ring:default-4"] :is(th, td, tr, tfoot) { border-color: var(--color-default-4); }
[table~="ring:default-5"], [table~="ring:default-5"] :is(th, td, tr, tfoot) { border-color: var(--color-default-5); }
[table~="ring:default-6"], [table~="ring:default-6"] :is(th, td, tr, tfoot) { border-color: var(--color-default-6); }
[table~="ring:default-7"], [table~="ring:default-7"] :is(th, td, tr, tfoot) { border-color: var(--color-default-7); }
[table~="ring:default-8"], [table~="ring:default-8"] :is(th, td, tr, tfoot) { border-color: var(--color-default-8); }
[table~="ring:default-9"], [table~="ring:default-9"] :is(th, td, tr, tfoot) { border-color: var(--color-default-9); }
[table~="ring:default-10"], [table~="ring:default-10"] :is(th, td, tr, tfoot) { border-color: var(--color-default-10); }
[table~="ring:primary"], [table~="ring:primary"] :is(th, td, tr, tfoot) { border-color: var(--color-primary); }
[table~="ring:primary-1"], [table~="ring:primary-1"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-1); }
[table~="ring:primary-2"], [table~="ring:primary-2"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-2); }
[table~="ring:primary-3"], [table~="ring:primary-3"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-3); }
[table~="ring:primary-4"], [table~="ring:primary-4"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-4); }
[table~="ring:primary-5"], [table~="ring:primary-5"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-5); }
[table~="ring:primary-6"], [table~="ring:primary-6"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-6); }
[table~="ring:primary-7"], [table~="ring:primary-7"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-7); }
[table~="ring:primary-8"], [table~="ring:primary-8"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-8); }
[table~="ring:primary-9"], [table~="ring:primary-9"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-9); }
[table~="ring:primary-10"], [table~="ring:primary-10"] :is(th, td, tr, tfoot) { border-color: var(--color-primary-10); }
[table~="ring:secondary"], [table~="ring:secondary"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary); }
[table~="ring:secondary-1"], [table~="ring:secondary-1"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-1); }
[table~="ring:secondary-2"], [table~="ring:secondary-2"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-2); }
[table~="ring:secondary-3"], [table~="ring:secondary-3"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-3); }
[table~="ring:secondary-4"], [table~="ring:secondary-4"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-4); }
[table~="ring:secondary-5"], [table~="ring:secondary-5"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-5); }
[table~="ring:secondary-6"], [table~="ring:secondary-6"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-6); }
[table~="ring:secondary-7"], [table~="ring:secondary-7"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-7); }
[table~="ring:secondary-8"], [table~="ring:secondary-8"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-8); }
[table~="ring:secondary-9"], [table~="ring:secondary-9"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-9); }
[table~="ring:secondary-10"], [table~="ring:secondary-10"] :is(th, td, tr, tfoot) { border-color: var(--color-secondary-10); }
[table~="ring:dark"], [table~="ring:dark"] :is(th, td, tr, tfoot) { border-color: var(--color-dark); }
[table~="ring:dark-1"], [table~="ring:dark-1"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-1); }
[table~="ring:dark-2"], [table~="ring:dark-2"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-2); }
[table~="ring:dark-3"], [table~="ring:dark-3"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-3); }
[table~="ring:dark-4"], [table~="ring:dark-4"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-4); }
[table~="ring:dark-5"], [table~="ring:dark-5"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-5); }
[table~="ring:dark-6"], [table~="ring:dark-6"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-6); }
[table~="ring:dark-7"], [table~="ring:dark-7"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-7); }
[table~="ring:dark-8"], [table~="ring:dark-8"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-8); }
[table~="ring:dark-9"], [table~="ring:dark-9"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-9); }
[table~="ring:dark-10"], [table~="ring:dark-10"] :is(th, td, tr, tfoot) { border-color: var(--color-dark-10); }
[table~="ring:light"], [table~="ring:light"] :is(th, td, tr, tfoot) { border-color: var(--color-light); }
[table~="ring:light-1"], [table~="ring:light-1"] :is(th, td, tr, tfoot) { border-color: var(--color-light-1); }
[table~="ring:light-2"], [table~="ring:light-2"] :is(th, td, tr, tfoot) { border-color: var(--color-light-2); }
[table~="ring:light-3"], [table~="ring:light-3"] :is(th, td, tr, tfoot) { border-color: var(--color-light-3); }
[table~="ring:light-4"], [table~="ring:light-4"] :is(th, td, tr, tfoot) { border-color: var(--color-light-4); }
[table~="ring:light-5"], [table~="ring:light-5"] :is(th, td, tr, tfoot) { border-color: var(--color-light-5); }
[table~="ring:light-6"], [table~="ring:light-6"] :is(th, td, tr, tfoot) { border-color: var(--color-light-6); }
[table~="ring:light-7"], [table~="ring:light-7"] :is(th, td, tr, tfoot) { border-color: var(--color-light-7); }
[table~="ring:light-8"], [table~="ring:light-8"] :is(th, td, tr, tfoot) { border-color: var(--color-light-8); }
[table~="ring:light-9"], [table~="ring:light-9"] :is(th, td, tr, tfoot) { border-color: var(--color-light-9); }
[table~="ring:light-10"], [table~="ring:light-10"] :is(th, td, tr, tfoot) { border-color: var(--color-light-10); }
[table~="ring:white"], [table~="ring:white"] :is(th, td, tr, tfoot) { border-color: var(--color-white); }
[table~="ring:white-1"], [table~="ring:white-1"] :is(th, td, tr, tfoot) { border-color: var(--color-white-1); }
[table~="ring:white-2"], [table~="ring:white-2"] :is(th, td, tr, tfoot) { border-color: var(--color-white-2); }
[table~="ring:white-3"], [table~="ring:white-3"] :is(th, td, tr, tfoot) { border-color: var(--color-white-3); }
[table~="ring:white-4"], [table~="ring:white-4"] :is(th, td, tr, tfoot) { border-color: var(--color-white-4); }
[table~="ring:white-5"], [table~="ring:white-5"] :is(th, td, tr, tfoot) { border-color: var(--color-white-5); }
[table~="ring:white-6"], [table~="ring:white-6"] :is(th, td, tr, tfoot) { border-color: var(--color-white-6); }
[table~="ring:white-7"], [table~="ring:white-7"] :is(th, td, tr, tfoot) { border-color: var(--color-white-7); }
[table~="ring:white-8"], [table~="ring:white-8"] :is(th, td, tr, tfoot) { border-color: var(--color-white-8); }
[table~="ring:white-9"], [table~="ring:white-9"] :is(th, td, tr, tfoot) { border-color: var(--color-white-9); }
[table~="ring:white-10"], [table~="ring:white-10"] :is(th, td, tr, tfoot) { border-color: var(--color-white-10); }
[table~="ring:black"], [table~="ring:black"] :is(th, td, tr, tfoot) { border-color: var(--color-black); }
[table~="ring:black-1"], [table~="ring:black-1"] :is(th, td, tr, tfoot) { border-color: var(--color-black-1); }
[table~="ring:black-2"], [table~="ring:black-2"] :is(th, td, tr, tfoot) { border-color: var(--color-black-2); }
[table~="ring:black-3"], [table~="ring:black-3"] :is(th, td, tr, tfoot) { border-color: var(--color-black-3); }
[table~="ring:black-4"], [table~="ring:black-4"] :is(th, td, tr, tfoot) { border-color: var(--color-black-4); }
[table~="ring:black-5"], [table~="ring:black-5"] :is(th, td, tr, tfoot) { border-color: var(--color-black-5); }
[table~="ring:black-6"], [table~="ring:black-6"] :is(th, td, tr, tfoot) { border-color: var(--color-black-6); }
[table~="ring:black-7"], [table~="ring:black-7"] :is(th, td, tr, tfoot) { border-color: var(--color-black-7); }
[table~="ring:black-8"], [table~="ring:black-8"] :is(th, td, tr, tfoot) { border-color: var(--color-black-8); }
[table~="ring:black-9"], [table~="ring:black-9"] :is(th, td, tr, tfoot) { border-color: var(--color-black-9); }
[table~="ring:black-10"], [table~="ring:black-10"] :is(th, td, tr, tfoot) { border-color: var(--color-black-10); }

@media (min-width: 640px) {
  [sm\:table~="sm"] th, [sm\:table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
  [sm\:table~="md"] th, [sm\:table~="md"] td { padding: var(--size-pm-1) var(--size-pm-3); }
  [sm\:table~="lg"] th, [sm\:table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
}
@media (min-width: 768px) {
  [md\:table~="sm"] th, [md\:table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
  [md\:table~="md"] th, [md\:table~="md"] td { padding: var(--size-pm-1) var(--size-pm-3); }
  [md\:table~="lg"] th, [md\:table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
}
@media (min-width: 1024px) {
  [lg\:table~="sm"] th, [lg\:table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
  [lg\:table~="md"] th, [lg\:table~="md"] td { padding: var(--size-pm-1) var(--size-pm-3); }
  [lg\:table~="lg"] th, [lg\:table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
}
@media (min-width: 1280px) {
  [xl\:table~="sm"] th, [xl\:table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
  [xl\:table~="md"] th, [xl\:table~="md"] td { padding: var(--size-pm-1) var(--size-pm-3); }
  [xl\:table~="lg"] th, [xl\:table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
}
@media (min-width: 1536px) {
  [xxl\:table~="sm"] th, [xxl\:table~="sm"] td { padding: var(--size-pm-0-5) var(--size-pm-1-5); }
  [xxl\:table~="md"] th, [xxl\:table~="md"] td { padding: var(--size-pm-1) var(--size-pm-3); }
  [xxl\:table~="lg"] th, [xxl\:table~="lg"] td { padding: var(--size-pm-2) var(--size-pm-4); }
}
/* TEXT ///////// */
[text~="lighter"] { font-weight: lighter; }
[text~="normal"] { font-weight: normal; }
[text~="bold"] { font-weight: bold; }
[text~="italic"] { font-style: italic; }
[text~="start"] { text-align: left; }
[text~="center"] { text-align: center; }
[text~="end"] { text-align: right; }
[text~="underline"] { text-decoration: underline; }
[text~="uppercase"] { text-transform: uppercase; }
[text~="lowercase"] { text-transform: lowercase; }
[text~="nowrap"] { white-space: nowrap; }
[text~="ellipsis"] {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
[text~="h1"] { font-size: var(--text-h1); }
[text~="h2"] { font-size: var(--text-h2); }
[text~="h3"] { font-size: var(--text-h3); }
[text~="h4"] { font-size: var(--text-h4); }
[text~="h5"] { font-size: var(--text-h5); }
[text~="h6"] { font-size: var(--text-h6); }
/* headings are blocks, but stay weaker than utilities (misc="d:none", md:misc…) */
:where([text~="h1"], [text~="h2"], [text~="h3"], [text~="h4"], [text~="h5"], [text~="h6"]) { display: block; }
[text~="default"] { color: var(--color-default); }
[text~="default:1"] { color: var(--color-default-1); }
[text~="default:2"] { color: var(--color-default-2); }
[text~="default:3"] { color: var(--color-default-3); }
[text~="default:4"] { color: var(--color-default-4); }
[text~="default:5"] { color: var(--color-default-5); }
[text~="default:6"] { color: var(--color-default-6); }
[text~="default:7"] { color: var(--color-default-7); }
[text~="default:8"] { color: var(--color-default-8); }
[text~="default:9"] { color: var(--color-default-9); }
[text~="default:10"] { color: var(--color-default-10); }
[text~="primary"] { color: var(--color-primary); }
[text~="primary:1"] { color: var(--color-primary-1); }
[text~="primary:2"] { color: var(--color-primary-2); }
[text~="primary:3"] { color: var(--color-primary-3); }
[text~="primary:4"] { color: var(--color-primary-4); }
[text~="primary:5"] { color: var(--color-primary-5); }
[text~="primary:6"] { color: var(--color-primary-6); }
[text~="primary:7"] { color: var(--color-primary-7); }
[text~="primary:8"] { color: var(--color-primary-8); }
[text~="primary:9"] { color: var(--color-primary-9); }
[text~="primary:10"] { color: var(--color-primary-10); }
[text~="secondary"] { color: var(--color-secondary); }
[text~="secondary:1"] { color: var(--color-secondary-1); }
[text~="secondary:2"] { color: var(--color-secondary-2); }
[text~="secondary:3"] { color: var(--color-secondary-3); }
[text~="secondary:4"] { color: var(--color-secondary-4); }
[text~="secondary:5"] { color: var(--color-secondary-5); }
[text~="secondary:6"] { color: var(--color-secondary-6); }
[text~="secondary:7"] { color: var(--color-secondary-7); }
[text~="secondary:8"] { color: var(--color-secondary-8); }
[text~="secondary:9"] { color: var(--color-secondary-9); }
[text~="secondary:10"] { color: var(--color-secondary-10); }
[text~="dark"] { color: var(--color-dark); }
[text~="dark:1"] { color: var(--color-dark-1); }
[text~="dark:2"] { color: var(--color-dark-2); }
[text~="dark:3"] { color: var(--color-dark-3); }
[text~="dark:4"] { color: var(--color-dark-4); }
[text~="dark:5"] { color: var(--color-dark-5); }
[text~="dark:6"] { color: var(--color-dark-6); }
[text~="dark:7"] { color: var(--color-dark-7); }
[text~="dark:8"] { color: var(--color-dark-8); }
[text~="dark:9"] { color: var(--color-dark-9); }
[text~="dark:10"] { color: var(--color-dark-10); }
[text~="light"] { color: var(--color-light); }
[text~="light:1"] { color: var(--color-light-1); }
[text~="light:2"] { color: var(--color-light-2); }
[text~="light:3"] { color: var(--color-light-3); }
[text~="light:4"] { color: var(--color-light-4); }
[text~="light:5"] { color: var(--color-light-5); }
[text~="light:6"] { color: var(--color-light-6); }
[text~="light:7"] { color: var(--color-light-7); }
[text~="light:8"] { color: var(--color-light-8); }
[text~="light:9"] { color: var(--color-light-9); }
[text~="light:10"] { color: var(--color-light-10); }
[text~="white"] { color: var(--color-white); }
[text~="white:1"] { color: var(--color-white-1); }
[text~="white:2"] { color: var(--color-white-2); }
[text~="white:3"] { color: var(--color-white-3); }
[text~="white:4"] { color: var(--color-white-4); }
[text~="white:5"] { color: var(--color-white-5); }
[text~="white:6"] { color: var(--color-white-6); }
[text~="white:7"] { color: var(--color-white-7); }
[text~="white:8"] { color: var(--color-white-8); }
[text~="white:9"] { color: var(--color-white-9); }
[text~="white:10"] { color: var(--color-white-10); }
[text~="black"] { color: var(--color-black); }
[text~="black:1"] { color: var(--color-black-1); }
[text~="black:2"] { color: var(--color-black-2); }
[text~="black:3"] { color: var(--color-black-3); }
[text~="black:4"] { color: var(--color-black-4); }
[text~="black:5"] { color: var(--color-black-5); }
[text~="black:6"] { color: var(--color-black-6); }
[text~="black:7"] { color: var(--color-black-7); }
[text~="black:8"] { color: var(--color-black-8); }
[text~="black:9"] { color: var(--color-black-9); }
[text~="black:10"] { color: var(--color-black-10); }
[text~="display:1"] { font-size: 4.5rem; }
@media (max-width: 768px) {
  [text~="display:1"] { font-size: 2.75rem; }
}
[text~="display:2"] { font-size: 4rem; }
@media (max-width: 768px) {
  [text~="display:2"] { font-size: 2.25rem; }
}
[text~="display:3"] { font-size: 3.5rem; }
@media (max-width: 768px) {
  [text~="display:3"] { font-size: 1.75rem; }
}
[text~="display:4"] { font-size: 3rem; }
@media (max-width: 768px) {
  [text~="display:4"] { font-size: 1.50rem; }
}
/* C I N E V A — Studio
 * ExuraCSS gives the base (reset, buttons, text); these tokens re-tint it.
 * Primary #5DA6E0 carries dark text: white on it would read at ~2.6:1. */

:root,
[dark] {
  /* ExuraCSS primary, re-tinted (buttons, text="primary", rings) */
  --color-primary: #5DA6E0;
  --color-primary-1: rgba(93, 166, 224, .1);
  --color-primary-2: rgba(93, 166, 224, .2);
  --color-primary-3: rgba(93, 166, 224, .3);
  --color-primary-4: rgba(93, 166, 224, .4);
  --color-primary-5: rgba(93, 166, 224, .5);
  --color-primary-6: rgba(93, 166, 224, .6);
  --color-primary-7: rgba(93, 166, 224, .7);
  --color-primary-8: rgba(93, 166, 224, .8);
  --color-primary-9: rgba(93, 166, 224, .9);
  --color-primary-10: rgba(93, 166, 224, 1);

  --primary: #5DA6E0;
  --primary-hover: #7AB8E8;
  --primary-press: #4893D0;
  --on-primary: #08121C;
  --primary-soft: rgba(93, 166, 224, .12);
  --primary-line: rgba(93, 166, 224, .35);

  --bg: #0A0D12;
  --surface: #11161D;
  --surface-2: #171D26;
  --surface-3: #1F2733;
  --line: rgba(160, 190, 220, .09);
  --line-strong: rgba(160, 190, 220, .16);
  --text: #E6EDF5;
  --muted: #8794A6;
  --ok: #4CC9A0;
  --error: #F2777A;

  --radius: 12px;
  --radius-sm: 8px;
  --gap: 12px;
  --shadow: 0 1px 0 rgba(255, 255, 255, .03) inset, 0 8px 24px rgba(0, 0, 0, .25);
  --ease: cubic-bezier(.2, .8, .2, 1);
}

html, body { height: 100%; }
body {
  margin: 0;
  background:
    radial-gradient(1200px 600px at 50% -20%, rgba(93, 166, 224, .08), transparent 60%),
    var(--bg);
  color: var(--text);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  -webkit-font-smoothing: antialiased;
}
::selection { background: var(--primary-line); }
.muted { color: var(--muted); }
.small { font-size: .78rem; }
code { font-family: var(--font-code); font-size: .85em; color: var(--primary-hover); }

/* ExuraJS module tags are unknown elements (inline by default) */
exura-editor, exura-inspector, exura-narrator, exura-exporter, exura-timeline, exura-health,
exura-picker, exura-voice, exura-summary { display: block; flex: none; }
exura-picker { flex: 1; min-width: 0; }
.note { color: var(--muted); line-height: 1.5; }
.note .ok, .ok { color: var(--ok); }
.note .warn, .warn { color: #F2B866; }

/* ── controls ─────────────────────────────────────── */
[button] {
  border-radius: var(--radius-sm);
  background: var(--surface-3);
  color: var(--text);
  border: 1px solid var(--line-strong);
  box-shadow: none;
  transition: background .15s var(--ease), border-color .15s var(--ease), transform .1s var(--ease), box-shadow .15s var(--ease);
}
[button]:hover { background: #26303E; border-color: rgba(160, 190, 220, .24); }
[button]:active { transform: translateY(1px); }
[button~="primary"] {
  background: var(--primary);
  color: var(--on-primary);
  border-color: transparent;
  font-weight: 600;
  box-shadow: 0 6px 18px -6px rgba(93, 166, 224, .55);
}
[button~="primary"]:hover,
[button~="primary"]:focus { background: var(--primary-hover); box-shadow: 0 8px 22px -6px rgba(93, 166, 224, .65); }
[button~="primary"]:active { background: var(--primary-press); }
button:focus-visible, select:focus-visible, input:focus-visible, textarea:focus-visible {
  outline: 2px solid var(--primary);
  outline-offset: 2px;
}
button[data-busy="1"] { opacity: .4; pointer-events: none; }

select, textarea, input { font: inherit; color: inherit; }
select {
  appearance: none;
  background: var(--surface-2) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238794A6' stroke-width='1.5'/%3E%3C/svg%3E") no-repeat right 10px center;
  border: 1px solid var(--line-strong);
  border-radius: var(--radius-sm);
  padding: 6px 30px 6px 10px;
  min-width: 0;
  transition: border-color .15s var(--ease);
}
select:hover { border-color: var(--primary-line); }

/* ── bar ─────────────────────────────────────────── */
.bar {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 10px 18px;
  border-bottom: 1px solid var(--line);
  background: rgba(17, 22, 29, .8);
  backdrop-filter: blur(8px);
  flex: none;
}
.brand { display: flex; align-items: center; gap: 10px; letter-spacing: .24em; font-size: .9rem; }
.brand-mark {
  display: grid;
  place-items: center;
  width: 26px;
  height: 26px;
  border-radius: 8px;
  background: linear-gradient(135deg, var(--primary), #3B7FC0);
  color: var(--on-primary);
  font-size: .75rem;
  letter-spacing: 0;
  box-shadow: 0 4px 14px -4px rgba(93, 166, 224, .7);
}
exura-library { flex: 1; min-width: 0; }
.library { display: flex; gap: 8px; align-items: center; }
.library select { width: min(340px, 100%); }
.status {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: .78rem;
  white-space: nowrap;
  padding: 5px 10px;
  border: 1px solid var(--line);
  border-radius: 999px;
  background: var(--surface);
}
.dot { width: 7px; height: 7px; border-radius: 50%; background: var(--error); display: inline-block; margin-left: 4px; }
.dot:first-child { margin-left: 0; }
.dot.on { background: var(--ok); box-shadow: 0 0 0 3px rgba(76, 201, 160, .15); }

/* ── studio grid ─────────────────────────────────── */
.studio {
  flex: 1;
  min-height: 0;
  display: grid;
  grid-template-columns: minmax(290px, 26%) minmax(0, 1fr) 290px;
  grid-template-rows: minmax(0, 1fr);
  gap: var(--gap);
  padding: var(--gap);
}
.panel {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  display: flex;
  flex-direction: column;
  min-height: 0;
  overflow: hidden;
}
.panel-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 12px 14px;
  border-bottom: 1px solid var(--line);
  font-size: .82rem;
  text-transform: uppercase;
  letter-spacing: .08em;
  color: var(--muted);
}
.panel-head [text~="bold"] { color: var(--text); }
.actions, .row { display: flex; gap: 6px; flex-wrap: wrap; }
.panel-head .actions { text-transform: none; letter-spacing: 0; }

/* ── editor ──────────────────────────────────────── */
#source {
  flex: 1;
  min-height: 0;
  resize: none;
  border: 0;
  outline: 0;
  padding: 14px;
  background: transparent;
  color: #CFE0F2;
  font-family: var(--font-code);
  font-size: 12.5px;
  line-height: 1.6;
  tab-size: 2;
  white-space: pre;
  caret-color: var(--primary);
}
.messages {
  border-top: 1px solid var(--line);
  padding: 9px 14px;
  font-size: .8rem;
  max-height: 140px;
  overflow: auto;
  color: var(--muted);
}
.messages ul { margin: 0; padding-left: 16px; }
.messages.ok { color: var(--ok); }
.messages.error { color: var(--error); background: rgba(242, 119, 122, .06); }

/* ── stage ───────────────────────────────────────── */
.stage-wrap { display: flex; flex-direction: column; gap: 10px; min-width: 0; min-height: 0; }
.stage {
  flex: 1;
  min-height: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: var(--radius);
  background:
    linear-gradient(var(--surface-2) 1px, transparent 1px) 0 0 / 32px 32px,
    linear-gradient(90deg, var(--surface-2) 1px, transparent 1px) 0 0 / 32px 32px,
    #0C1016;
  border: 1px solid var(--line);
  overflow: hidden;
  padding: 18px;
}
#canvas {
  display: block;
  max-width: 100%;
  max-height: 100%;
  width: auto;
  height: auto;
  border-radius: 6px;
  box-shadow: 0 0 0 1px var(--line-strong), 0 24px 60px -12px rgba(0, 0, 0, .7);
  background: #000;
}

.transport {
  display: flex;
  align-items: center;
  gap: 6px;
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 8px 12px;
  flex: none;
}
.transport button { min-width: 34px; }
#btn-play { min-width: 44px; }
.time, .frame { font-family: var(--font-code); font-size: .8rem; white-space: nowrap; }
.time { color: var(--text); }

/* timeline scrubber */
#scrubber {
  flex: 1;
  min-width: 60px;
  height: 22px;
  margin: 0 6px;
  background: transparent;
  appearance: none;
  -webkit-appearance: none;
  cursor: pointer;
}
#scrubber::-webkit-slider-runnable-track {
  height: 4px;
  border-radius: 4px;
  background: linear-gradient(90deg, var(--primary) var(--pct, 0%), var(--surface-3) var(--pct, 0%));
}
#scrubber::-moz-range-track { height: 4px; border-radius: 4px; background: var(--surface-3); }
#scrubber::-moz-range-progress { height: 4px; border-radius: 4px; background: var(--primary); }
#scrubber::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 14px;
  height: 14px;
  margin-top: -5px;
  border-radius: 50%;
  background: var(--primary);
  border: 2px solid var(--bg);
  box-shadow: 0 0 0 3px var(--primary-soft);
}
#scrubber::-moz-range-thumb {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: var(--primary);
  border: 2px solid var(--bg);
}

.timeline {
  position: relative;
  display: flex;
  gap: 4px;
  min-height: 64px;
  flex: none;
  overflow-x: auto;
  overflow-y: hidden;
  padding-top: 6px;
  scrollbar-width: thin;
}
.timeline .block {
  min-width: 132px;
  max-width: 260px;
  gap: 2px;
  border: 1px solid var(--line);
  border-radius: var(--radius-sm);
  background: var(--surface);
  color: var(--text);
  text-align: left;
  padding: 5px 10px;
  cursor: pointer;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  transition: background .15s var(--ease), border-color .15s var(--ease);
}
.timeline .block::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  background: var(--primary-line);
}
.timeline .block:hover { background: var(--surface-2); }
.timeline .block.active { background: var(--primary-soft); border-color: var(--primary-line); }
.timeline .block.active::before { background: var(--primary); }
.timeline .block span, .timeline .block small { display: block; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.3; }
.timeline .block span { font-size: .85rem; }
.timeline .block small { color: var(--muted); font-size: .7rem; }
.playhead {
  position: absolute;
  top: 0;
  bottom: 0;
  width: 2px;
  margin-left: -1px;
  background: var(--primary);
  box-shadow: 0 0 10px rgba(93, 166, 224, .8);
  border-radius: 2px;
  pointer-events: none;
  left: 0;
}

/* ── side ────────────────────────────────────────── */
.side { overflow: auto; }
.facts {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 8px 12px;
  margin: 0;
  padding: 14px;
  font-size: .85rem;
}
.facts dt { color: var(--muted); }
.facts dd { margin: 0; text-align: right; font-family: var(--font-code); }
.export { display: flex; flex-direction: column; gap: 10px; padding: 14px; }
.field { display: flex; flex-direction: column; gap: 6px; font-size: .78rem; }
.field select { width: 100%; }
.wide { width: 100%; padding-top: 10px; padding-bottom: 10px; }
.progress { height: 6px; border-radius: 6px; background: var(--surface-3); overflow: hidden; }
.progress-fill {
  height: 100%;
  border-radius: 6px;
  background: linear-gradient(90deg, #3B7FC0, var(--primary));
  transition: width .2s var(--ease);
}
.results { font-size: .84rem; line-height: 1.9; word-break: break-all; }
.results a { color: var(--primary); text-decoration: none; }
.results a:hover { color: var(--primary-hover); text-decoration: underline; }

/* scrollbars */
* { scrollbar-width: thin; scrollbar-color: var(--surface-3) transparent; }
::-webkit-scrollbar { width: 10px; height: 10px; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 10px; border: 2px solid var(--surface); }

/* ── tabs ────────────────────────────────────────── */
.tabs { display: flex; gap: 2px; margin-left: 10px; padding: 3px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface); letter-spacing: .02em; }
.tabs a { padding: 4px 12px; border-radius: 7px; color: var(--muted); text-decoration: none; font-size: .82rem; }
.tabs a:hover { color: var(--text); }
.tabs a.active { background: var(--primary-soft); color: var(--primary); }

/* ── narrator page ───────────────────────────────── */
.narrator-page {
  flex: 1;
  min-height: 0;
  display: grid;
  grid-template-columns: 300px minmax(0, 1fr);
  grid-template-rows: minmax(0, 1fr);
  gap: var(--gap);
  padding: var(--gap);
}
.narrator-page > aside { overflow: auto; }
.field .value { color: var(--text); font-weight: 600; margin-left: 4px; }
.field input[type="range"] { width: 100%; accent-color: var(--primary); }
.scenes-panel { min-width: 0; }
.summary-note { padding: 10px 14px; border-bottom: 1px solid var(--line); }
.scene-list { flex: 1; min-height: 0; overflow: auto; padding: 14px; display: flex; flex-direction: column; gap: 12px; }
.scene-card {
  background: var(--surface-2);
  border: 1px solid var(--line);
  border-radius: var(--radius);
  padding: 12px 14px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  transition: border-color .15s var(--ease);
}
.scene-card:focus-within { border-color: var(--primary-line); }
.scene-card header { display: flex; align-items: center; gap: 10px; }
.scene-no {
  display: grid; place-items: center; width: 24px; height: 24px; border-radius: 7px;
  background: var(--primary-soft); color: var(--primary); font-size: .78rem; font-weight: 700;
}
.scene-card textarea {
  width: 100%;
  box-sizing: border-box;
  resize: vertical;
  min-height: 64px;
  padding: 10px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--line-strong);
  background: var(--bg);
  line-height: 1.55;
  font-size: .95rem;
}
.scene-card footer { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.fit { flex: 0 0 140px; height: 5px; border-radius: 5px; background: var(--surface-3); overflow: hidden; }
.fit-bar { height: 100%; width: 0; background: var(--primary); border-radius: 5px; transition: width .2s var(--ease); }
.fit-bar.over { background: var(--error); }
.scene-card footer .actions { margin-left: auto; }
.chip { margin-left: auto; padding: 2px 9px; border-radius: 999px; font-size: .72rem; border: 1px solid var(--line-strong); color: var(--muted); white-space: nowrap; }
.chip.pending { color: #F2B866; border-color: rgba(242, 184, 102, .4); background: rgba(242, 184, 102, .08); }
.chip.ready { color: var(--ok); border-color: rgba(76, 201, 160, .4); background: rgba(76, 201, 160, .08); }
.chip.busy { color: var(--primary); border-color: var(--primary-line); background: var(--primary-soft); }

/* ── narrow screens ──────────────────────────────── */
@media (max-width: 1000px) {
  body { overflow: auto; }
  .studio, .narrator-page { grid-template-columns: 1fr; grid-template-rows: none; grid-auto-rows: auto; }
  .stage { min-height: 240px; }
  .editor { height: 360px; }
  .bar { flex-wrap: wrap; }
}

@media (prefers-reduced-motion: reduce) {
  * { transition: none !important; }
}

/* ── music page ──────────────────────────────────── */
.music-search { display: flex; gap: 8px; flex: 1; }
.music-search input[type="search"] { flex: 1; min-width: 0; padding: 7px 12px; border-radius: var(--radius-sm); border: 1px solid var(--line-strong); background: var(--bg); }
.music-search select { width: auto; }
.moods { display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 14px 0; }
.moods button { padding: 3px 11px; border-radius: 999px; border: 1px solid var(--line-strong); background: transparent; color: var(--muted); font-size: .78rem; cursor: pointer; }
.moods button:hover { color: var(--primary); border-color: var(--primary-line); }
.list-title { font-size: .72rem; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); margin: 6px 2px 0; }
.track {
  display: grid; grid-template-columns: 36px minmax(0, 1fr) auto; align-items: center; gap: 12px;
  background: var(--surface-2); border: 1px solid var(--line); border-radius: var(--radius); padding: 10px 12px;
}
.track.current { border-color: var(--primary-line); }
.track .play {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--primary-line); background: var(--primary-soft);
  color: var(--primary); cursor: pointer; font-size: .8rem;
}
.track .play.on { background: var(--primary); color: var(--on-primary); }
.track .title { font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.track .meta { font-size: .78rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.track .actions { display: flex; gap: 6px; }
.license { padding: 1px 7px; border-radius: 999px; border: 1px solid var(--line-strong); font-size: .7rem; margin-left: 4px; }
.license.free { color: var(--ok); border-color: rgba(76, 201, 160, .4); }
.license.credit { color: #F2B866; border-color: rgba(242, 184, 102, .4); }
.credit-box { font-size: .78rem; line-height: 1.5; padding: 8px 10px; border-radius: var(--radius-sm); background: var(--bg); border: 1px dashed var(--line-strong); word-break: break-word; }
.pager { display: flex; justify-content: center; gap: 8px; align-items: center; padding: 4px 0 8px; }

/* ── full screen preview ─────────────────────────── */
.stage-wrap:fullscreen { background: #000; padding: 16px; gap: 12px; }
.stage-wrap:fullscreen .stage { background: #000; border: 0; padding: 0; border-radius: 0; }
.stage-wrap:fullscreen #canvas { border-radius: 0; box-shadow: none; }
.stage-wrap:fullscreen .transport { opacity: .25; transition: opacity .2s var(--ease); }
.stage-wrap:fullscreen .transport:hover, .stage-wrap:fullscreen .transport:focus-within { opacity: 1; }
#canvas { cursor: zoom-in; }
.stage-wrap:fullscreen #canvas { cursor: zoom-out; }


/* ── pages: the <exura-*-page> wrappers do not box anything ── */
exura-studio-page, exura-narrator-page, exura-music-page { display: contents; }

/* ── timeline controls ───────────────────────────── */
.timeline .block { position: relative; cursor: pointer; }
.block-tools { display: flex; flex-wrap: nowrap; align-items: center; gap: 2px; margin-top: 4px; opacity: .55; transition: opacity .15s var(--ease); }
.timeline .block:hover .block-tools, .timeline .block.active .block-tools { opacity: 1; }
.block-tools button {
  min-width: 20px; height: 20px; padding: 0 5px; border-radius: 5px; border: 1px solid var(--line-strong);
  background: var(--surface); color: var(--text); font-size: .7rem; line-height: 1; cursor: pointer;
}
.block-tools button:hover { border-color: var(--primary-line); color: var(--primary); }
.block-tools b { font-size: .72rem; font-weight: 600; padding: 0 4px; font-family: var(--font-code); cursor: text; user-select: none; }

.timeline .block-add { flex: 0 0 auto; min-width: 96px; justify-content: center; align-items: center; color: var(--muted); border-style: dashed; padding: 0 14px; }
.timeline .block-add:hover { color: var(--primary); border-color: var(--primary-line); }
.facts dd input, .facts dd select {
  width: 100%; box-sizing: border-box; text-align: right; padding: 3px 6px; border-radius: 6px;
  border: 1px solid var(--line); background: var(--bg); color: var(--text); font: inherit;
}
.facts dd input:focus, .facts dd select:focus { border-color: var(--primary-line); outline: none; }

#btn-guides.on { border-color: var(--primary); color: var(--primary); }

#quality { width: auto; padding: 3px 6px; font-size: .78rem; }
  </style>
</head>
<body>
  <!-- C I N E V A — one page per <exura-*-page>; each routes itself (src/index.js) -->

<exura-studio-page>


  <header class="bar">
    <div class="brand">
      <span class="brand-mark">▶</span>
      <span text="bold">CINEVA</span>
      <nav class="tabs">
        <a href="./" class="active">Studio</a>
        <a href="narrator" id="tab-narrator">Narrator</a>
        <a href="music" id="tab-music">Music</a>
      </nav>
    </div>

    <exura-library>
      <div class="library">
        {{{select}}}
        <button button="sm" onclick="library.create()" title="New composition from the starter example">New</button>
        <button button="sm" onclick="Keep.drop('cache.compositions'); library.refresh()" title="Reload the list">↻</button>
      </div>
    </exura-library>

    <exura-health>
      <div class="status">
        <span class="dot {{api}}"></span><span class="muted">API</span>
        <span class="dot {{ffmpeg}}"></span><span class="muted">FFmpeg</span>
        <span class="muted">v{{version}}</span>
      </div>
    </exura-health>
  </header>

  <main class="studio">

    <!-- E D I T O R -->
    <section class="panel editor">
      <div class="panel-head">
        <span text="bold">Composition</span>
        <div class="actions">
          <button button="sm" onclick="editor.format()" title="Format JSON">{ }</button>
          <button button="sm" onclick="editor.apply()" title="Apply (Ctrl+Enter)">Apply</button>
          <button button="primary sm" onclick="editor.save()" title="Save to storage (Ctrl+S)">Save</button>
        </div>
      </div>
      <textarea id="source" spellcheck="false" aria-label="Composition JSON"></textarea>
      <exura-editor>
        <div class="messages {{tone}}">{{{message}}}</div>
      </exura-editor>
    </section>

    <!-- S T A G E -->
    <section class="stage-wrap" id="stage-wrap">
      <div class="stage" id="stage">
        <canvas id="canvas" width="1280" height="720"></canvas>
      </div>

      <div class="transport">
        <button button="sm" id="btn-start" title="First frame (Home)">⏮</button>
        <button button="sm" id="btn-prev" title="Previous frame (←)">◀︎</button>
        <button button="primary sm" id="btn-play" title="Play / pause (Space)">▶</button>
        <button button="sm" id="btn-next" title="Next frame (→)">▶︎</button>
        <button button="sm" id="btn-end" title="Last frame (End)">⏭</button>
        <input type="range" id="scrubber" min="0" max="0" value="0" step="1" aria-label="Timeline">
        <span class="time" id="time">00:00.00 / 00:00.00</span>
        <span class="frame muted" id="frame">0 / 0</span>
        <select id="quality" title="Preview quality — export is always full size" aria-label="Preview quality">
          <option value="1">Full</option>
          <option value="0.5">Half</option>
          <option value="0.25">Quarter</option>
        </select>
        <button button="sm" id="btn-guides" title="Show the safe area (preview only, never exported)">▭</button>
        <button button="sm" id="btn-full" title="Full screen (F)">⛶</button>
      </div>

      <exura-timeline>
        <div class="timeline">{{{blocks}}}</div>
      </exura-timeline>
    </section>

    <!-- E X P O R T -->
    <aside class="panel side">
      <exura-inspector>
        <div class="panel-head"><span text="bold">{{name}}</span><span class="small muted">settings</span></div>
        {{{facts}}}
      </exura-inspector>


      <exura-narrator>
        <div class="panel-head"><span text="bold">Narration</span><span class="small">{{count}}</span></div>
        <div class="export">
          <div class="note small">{{{note}}}</div>
          <button button="sm" onclick="narrator.open()">Open Narrator →</button>
        </div>
      </exura-narrator>

      <exura-exporter>
        <div class="panel-head"><span text="bold">Export</span></div>
        <div class="export">
          <label class="field">
            <span class="muted">Format</span>
            {{{select}}}
          </label>
          <button button="primary" class="wide" onclick="exporter.run('server')" data-busy="{{busy}}">Render video</button>
          <div class="row">
            <button button="sm" onclick="exporter.run('browser')" title="Record WebM in this browser, no server needed" data-busy="{{busy}}">Record WebM</button>
            <button button="sm" onclick="exporter.snapshot()" title="Save the current frame as PNG">Snapshot</button>
            <button button="sm" onclick="exporter.cancel()" data-busy="{{idle}}">Cancel</button>
          </div>
          <div class="progress"><div class="progress-fill" style="width: {{percent}}%"></div></div>
          <div class="muted small">{{note}}</div>
          <div class="results">{{{results}}}</div>
        </div>
      </exura-exporter>
    </aside>
  </main>
</exura-studio-page>

<exura-narrator-page>


  <header class="bar">
    <div class="brand">
      <span class="brand-mark">▶</span>
      <span text="bold">CINEVA</span>
      <nav class="tabs">
        <a href="./" id="tab-studio">Studio</a>
        <a href="narrator" class="active">Narrator</a>
        <a href="music" id="tab-music">Music</a>
      </nav>
    </div>

    <exura-picker>
      <div class="library">{{{select}}}</div>
    </exura-picker>

    <div class="status">
      <span class="dot" id="dot-api"></span><span class="muted">API</span>
      <span class="muted" id="dirty"></span>
    </div>
  </header>

  <main class="narrator-page">

    <!-- V O I C E -->
    <aside class="panel">
      <exura-voice>
        <div class="panel-head"><span text="bold">Voice</span></div>
        <div class="export">
          <label class="field">
            <span class="muted">Engine</span>
            {{{engine}}}
          </label>
          <div class="note small">{{{engineNote}}}</div>
          <label class="field">
            <span class="muted">Language</span>
            {{{lang}}}
          </label>
          <label class="field">
            <span class="muted">Voice</span>
            {{{voice}}}
          </label>
          <label class="field">
            <span class="muted">Speed <b class="value">{{rate}}×</b></span>
            <input type="range" min="0.5" max="2" step="0.05" value="{{rate}}" oninput="voice.live(this)" onchange="voice.set('rate', this.value)">
          </label>
          <label class="field">
            <span class="muted">Pitch <b class="value">{{pitch}}</b></span>
            <input type="range" min="0.5" max="1.5" step="0.05" value="{{pitch}}" oninput="voice.live(this)" onchange="voice.set('pitch', this.value)">
          </label>
          <label class="field">
            <span class="muted">Volume <b class="value">{{volume}}</b></span>
            <input type="range" min="0" max="1" step="0.05" value="{{volume}}" oninput="voice.live(this)" onchange="voice.set('volume', this.value)">
          </label>
          <label class="field">
            <span class="muted">Start after <b class="value">{{delay}} s</b> in each scene</span>
            <input type="range" min="0" max="2" step="0.1" value="{{delay}}" oninput="voice.live(this)" onchange="voice.set('delay', this.value)">
          </label>
          <div class="row">
            <button button="sm" onclick="voice.test()">Test voice</button>
            <button button="sm" onclick="voice.release()" title="Stop sharing this tab">Stop sharing</button>
          </div>
        </div>
      </exura-voice>
    </aside>

    <!-- S C E N E S -->
    <section class="panel scenes-panel">
      <exura-summary>
        <div class="panel-head">
          <span><span text="bold">Script</span> <span class="small">{{{stats}}}</span></span>
          <div class="actions">
            <button button="sm" onclick="summary.save()" title="Save (Ctrl+S)">Save</button>
            <button button="primary sm" onclick="summary.generate()" data-busy="{{busy}}" title="Make the voice of every scene that needs one">{{action}} missing</button>
            <button button="sm" onclick="summary.studio()">Open in Studio →</button>
          </div>
        </div>
        <div class="note small summary-note">{{{note}}}</div>
      </exura-summary>
      <div class="scene-list" id="scene-list"></div>
    </section>
  </main>
</exura-narrator-page>

<exura-music-page>


  <header class="bar">
    <div class="brand">
      <span class="brand-mark">▶</span>
      <span text="bold">CINEVA</span>
      <nav class="tabs">
        <a href="./" id="tab-studio">Studio</a>
        <a href="narrator" id="tab-narrator">Narrator</a>
        <a href="music" class="active">Music</a>
      </nav>
    </div>
    <div class="library"><select id="picker" aria-label="Composition"></select></div>
    <div class="status">
      <span class="dot" id="dot-api"></span><span class="muted">API</span>
    </div>
  </header>

  <main class="narrator-page music-page">

    <!-- C U R R E N T   M U S I C -->
    <aside class="panel">
      <div class="panel-head"><span text="bold">Background music</span></div>
      <div class="export" id="current">
        <div class="note small">Loading…</div>
      </div>
    </aside>

    <!-- S E A R C H  +  L I B R A R Y -->
    <section class="panel scenes-panel">
      <div class="panel-head">
        <form class="music-search" id="search">
          <input type="search" id="q" placeholder="Search free music: calm piano, upbeat, lofi, cinematic…" autocomplete="off">
          <select id="length" aria-label="Length">
            <option value="">Any length</option>
            <option value="short">Short (&lt; 30 s)</option>
            <option value="medium">Medium</option>
            <option value="long">Long</option>
          </select>
          <button button="primary sm" type="submit">Search</button>
        </form>
      </div>
      <div class="moods" id="moods"></div>
      <div class="note small summary-note" id="note">Free music from <a href="https://openverse.org" target="_blank" rel="noopener">Openverse</a> — only CC0, Public Domain and CC BY (credit the artist), so it can be used in your videos.</div>
      <div class="scene-list" id="list"></div>
    </section>
  </main>
</exura-music-page>
  <script>
/* RUNE 1.11 | Created By @anwarachilles */
/* 
 * E X U R A - 1.1.0
 * 
 * created by | Anwar Achilles
 * 
 * */
class ExuraEnvironment {
  // rebased by Exura.configure(); mode: 'development' (default) | 'production'
  static configure = new Map([
    ['version', '1.1.0'],
    ['mode', 'development'],
    ['url', `${window.location.protocol}//${window.location.host}/`],
    ['onError', null],
  ]);
  static banner = false;
  static module = new Map();
  static store = new Map();
  static render = new Map();
  
  static boiler = new Map();
  static state = new Map();
  static effect = new Map();
}
class ExuraDom {
 
  constructor(selector = 'body') {
    this.selector = selector;
    this.target = typeof selector === 'string' ? document.querySelector(selector) : selector;
    return new Proxy(this, {
      get(target, prop) {
        if (prop in target) return target[prop];
        if (typeof target.target[prop] === 'function') {
          return (...args) => {
            const result = target.target[prop](...args);
            return result === undefined ? target : result;
          };
        }
        return target.target[prop];
      },
      set(target, prop, value) {
        target.target[prop] = value;
        return true;
      }
    });
  }
  text(content) {
    if (content === undefined) return this.target.textContent;
    this.target.textContent = content;
    return this;
  }
  html(content) {
    if (content === undefined) return this.target.innerHTML;
    this.target.innerHTML = content;
    return this;
  }
  attr(attr, value) {
    if (value === undefined) return this.target.getAttribute(attr);
    this.target.setAttribute(attr, value);
    return this;
  }
  append(content) {
    this.target.append(content instanceof ExuraDom ? content.target : content);
    return this;
  }
  find(selector) {
    const found = this.target.querySelector(selector);
    return found ? new ExuraDom(found) : null;
  }
  on(event, callback) {
    this.target.addEventListener(event, callback);
    return this;
  }
  clear() {
    this.target.innerHTML = '';
  }
}
class ExuraStore extends Map {
  constructor(entries) {
    super(entries);
  }
  set(key, value) {
    // console.log(`Set data: ${key} = ${value} 💾`);
    return super.set(key, value);
  }
}
class ExuraState extends Map {
  constructor(ID) {
    super();
    this.ID = ID;
  }
  set(key, value) {
    const old = this.get(key);
    const changed = old !== value;
    super.set(key, value);
    if (changed) {
      const effects = ExuraEnvironment.effect.get(this.ID) || [];
      for (const record of effects) {
        if (record.deps === null) {
          Exura.trigger(record);
          continue;
        }
        if (!record.deps.includes(key)) continue;
        const currVals = record.deps.map(dep => this.get(dep));
        const depChanged = !currVals.every((v, i) => v === record.lastValues[i]);
        if (depChanged) {
          record.lastValues = currVals;
          Exura.trigger(record);
        }
      }
    }
    return this;
  }
}
class Exura {
  // rebase the settings: Exura.configure({ mode: 'production', onError: fn })
  static configure( options = {} ) {
    for (const [key, value] of Object.entries(options)) {
      ExuraEnvironment.configure.set(key, value);
    }
    return ExuraEnvironment.configure;
  }
  // the old name of configure(), kept so existing calls keep working
  static environment( options = {} ) {
    return Exura.configure(options);
  }
  static production() {
    return ExuraEnvironment.configure.get('mode') === 'production';
  }
  // development output: a banner once, then each note; production says nothing
  static notice( type, text ) {
    if (Exura.production()) return;
    if (!ExuraEnvironment.banner) {
      ExuraEnvironment.banner = true;
      console.debug(`E X U R A - ${ExuraEnvironment.configure.get('version')} ////// development`);
    }
    if (text !== undefined) console[type](`EXURA · ${text}`);
  }
  // production: an error goes to onError (when set) and never reaches the console
  static report( error ) {
    const onError = ExuraEnvironment.configure.get('onError');
    if (typeof onError === 'function') {
      try { onError(error); } catch (e) {}
    }
  }
  // run a callback of a module; in production its error is caught and reported
  static guard( fn, ...args ) {
    if (!Exura.production()) return fn(...args);
    try {
      return fn(...args);
    } catch (error) {
      Exura.report(error);
    }
  }
  static module( fn ) {
    const ID = fn.name;
    // tracking: a clashing name replaces what was there
    if (ExuraEnvironment.module.has(ID)) {
      Exura.notice('warn', `module ${ID}() already exists — the new one replaces it`);
    } else if (ID in window) {
      Exura.notice('warn', `window.${ID} already exists — module ${ID}() replaces it`);
    }
    // store
    fn.store = Exura.store(ID, {});
    // state
    fn.state = Exura.state(ID, {});
    
    // render
    if (document.querySelectorAll(`exura-${ID}`).length > 0) {
      const element = document.querySelector(`exura-${ID}`);
      ExuraEnvironment.render.set(ID, element);
      if (!ExuraEnvironment.boiler.has(ID)) {
        ExuraEnvironment.boiler.set(ID, element.innerHTML);
      }
      // fn.element = element;
      fn.dom = Exura.dom(`exura-${ID}`);
      fn.render = ( reBoiler ) => {
        Exura.render(ID, reBoiler);
      };
    }else {
      fn.dom = false;
      fn.render = () => {
        Exura.notice('warn', `${ID}(): <exura-${ID}> not found, render() does nothing`);
      };
    }
    
    // effect
    fn.effect = (fn, dependencies) => {
      Exura.effect(ID, fn, dependencies);
    };
    // watch
    fn.watch = (target, fn2) => {
      const found = fn.dom ? fn.dom.find(target) : null;
      if (!found) {
        Exura.notice('warn', `${ID}(): watch target ${target} not found`);
        return;
      }
      Exura.watch(found.target, fn2);
    };
    // router
    fn.router = (url, fn, element) => {
      Exura.router(url, fn, element);
    };
    // moduleing
    ExuraEnvironment.module.set(ID, fn);
    window[ID] = ExuraEnvironment.module.get(ID);
    Exura.notice('log', `module ${ID}() ✓`);
  }
  static load( ID ) {
    if (ID) {
      return [
        ExuraEnvironment.module.get(ID),
        ExuraEnvironment.store.get(ID),
        ExuraEnvironment.state.get(ID),
        ExuraEnvironment.effect.get(ID),
        ExuraEnvironment.render.get(ID),
      ];
    }else {
      return ExuraEnvironment.module;
    }
  }
  static store(ID, data) {
    if (!ExuraEnvironment.store.has(ID)) {
      // create an empty store on first use
      ExuraEnvironment.store.set(ID, new ExuraStore());
    }
    if (data) {
      const current = ExuraEnvironment.store.get(ID);
      ExuraEnvironment.store.set(ID, new ExuraStore([
        ...current,
        ...Object.entries(data)
      ]));
    }
    return ExuraEnvironment.store.get(ID) || false;
  }

  static escape(value) {
    return String(value)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;');
  }
  // {{key}} is escaped, {{{key}}} is inserted as raw HTML
  static render(ID, reBoiler = null) {
    if (reBoiler !== null) {
      ExuraEnvironment.boiler.set(ID, reBoiler);
    }
    let boiler = ExuraEnvironment.boiler.get(ID);
    let render = ExuraEnvironment.render.get(ID);
    let store = ExuraEnvironment.store.get(ID);
    let state = ExuraEnvironment.state.get(ID);
    let data = new Map([
      ...store,
      ...state
    ]);
    for (let [key, value] of data) {
      boiler = boiler.replaceAll(`{{{${key}}}}`, value);
      boiler = boiler.replaceAll(`{{${key}}}`, Exura.escape(value));
    }
    render.innerHTML = boiler;
  }

  static state(ID, newState = {}) {
    let store = ExuraEnvironment.state.get(ID);
    if (!store) {
      store = new ExuraState(ID);
      ExuraEnvironment.state.set(ID, store);
    }
    for (const [key, val] of Object.entries(newState)) {
      store.set(key, val);
    }
    return store;
  }
  // a module may hold many effects; deps = null runs on every state change
  static effect(ID, effectFn, deps = null) {
    const state = ExuraEnvironment.state.get(ID) || new ExuraState(ID);
    ExuraEnvironment.state.set(ID, state);
    const effects = ExuraEnvironment.effect.get(ID) || [];
    const record = {
      deps,
      lastValues: deps ? deps.map(dep => state.get(dep)) : [],
      effect: effectFn,
      running: false,
    };
    effects.push(record);
    ExuraEnvironment.effect.set(ID, effects);
    Exura.trigger(record);
  }
  static trigger(record) {
    if (record.running || typeof record.effect !== 'function') return;
    record.running = true;
    try {
      Exura.guard(record.effect);
    } finally {
      record.running = false;
    }
  }

  static router(endpoint, fn) {
    const path = location.pathname;
    const keys = [];
    const pattern = endpoint.replace(/:([^/]+)/g, (_, key) => {
      keys.push(key);
      return "([^/]+)";
    });
    const regex = new RegExp("^" + pattern + "$");
    const match = path.match(regex);
    if (match && typeof fn === 'function') {
      const params = {};
      keys.forEach((k, i) => {
        params[k] = match[i + 1];
      });
      Exura.guard(fn, params);
    }
  }

  static watch(element, fn, options = {}) {
    const { once = true } = options;
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          Exura.guard(fn, entry);
          if (once) {
            observer.unobserve(entry.target); // stop after the first hit when once is true
          }
        }
      });
    });
    observer.observe(element);
  }
  static dom(selector) {
    if (document.querySelector(`exura-${selector}`)) {
      selector = `exura-${selector}`;
    }
    return new ExuraDom(selector);
  }


}

// production: an uncaught error or rejected promise never reaches the console
window.addEventListener('error', (event) => {
  if (!Exura.production()) return;
  event.preventDefault();
  Exura.report(event.error || event.message);
});
window.addEventListener('unhandledrejection', (event) => {
  if (!Exura.production()) return;
  event.preventDefault();
  Exura.report(event.reason);
});
// development: the banner shows once the page is parsed, even when nothing else was noted
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => Exura.notice('debug'));
} else {
  setTimeout(() => Exura.notice('debug'));
}
/*
 * C I N E V A — engine
 * Programmatic video framework: composition → scenes → elements → animation → frame.
 *
 * Deterministic by design: frame N of a composition is always the same picture,
 * whatever the speed of the machine. The Player plays it in real time, the
 * Exporter steps through it frame by frame. Schema: cineva/composition@1
 * (mirrors core/Composition.php).
 */
(function (global) {
  'use strict';

  const SCHEMA = 'cineva/composition@1';

  /* ───────────────────────────── E A S I N G ───────────────────────────── */

  const c1 = 1.70158, c2 = c1 * 1.525, c3 = c1 + 1, c4 = (2 * Math.PI) / 3, c5 = (2 * Math.PI) / 4.5;
  const bounceOut = (x) => {
    const n1 = 7.5625, d1 = 2.75;
    if (x < 1 / d1) return n1 * x * x;
    if (x < 2 / d1) return n1 * (x -= 1.5 / d1) * x + 0.75;
    if (x < 2.5 / d1) return n1 * (x -= 2.25 / d1) * x + 0.9375;
    return n1 * (x -= 2.625 / d1) * x + 0.984375;
  };

  const Easing = {
    linear: (x) => x,
    easeInSine: (x) => 1 - Math.cos((x * Math.PI) / 2),
    easeOutSine: (x) => Math.sin((x * Math.PI) / 2),
    easeInOutSine: (x) => -(Math.cos(Math.PI * x) - 1) / 2,
    easeInQuad: (x) => x * x,
    easeOutQuad: (x) => 1 - (1 - x) * (1 - x),
    easeInOutQuad: (x) => (x < 0.5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2),
    easeInCubic: (x) => x * x * x,
    easeOutCubic: (x) => 1 - Math.pow(1 - x, 3),
    easeInOutCubic: (x) => (x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2),
    easeInQuart: (x) => x * x * x * x,
    easeOutQuart: (x) => 1 - Math.pow(1 - x, 4),
    easeInOutQuart: (x) => (x < 0.5 ? 8 * x * x * x * x : 1 - Math.pow(-2 * x + 2, 4) / 2),
    easeInExpo: (x) => (x === 0 ? 0 : Math.pow(2, 10 * x - 10)),
    easeOutExpo: (x) => (x === 1 ? 1 : 1 - Math.pow(2, -10 * x)),
    easeInOutExpo: (x) => x === 0 ? 0 : x === 1 ? 1 : x < 0.5 ? Math.pow(2, 20 * x - 10) / 2 : (2 - Math.pow(2, -20 * x + 10)) / 2,
    easeInCirc: (x) => 1 - Math.sqrt(1 - x * x),
    easeOutCirc: (x) => Math.sqrt(1 - Math.pow(x - 1, 2)),
    easeInOutCirc: (x) => x < 0.5 ? (1 - Math.sqrt(1 - Math.pow(2 * x, 2))) / 2 : (Math.sqrt(1 - Math.pow(-2 * x + 2, 2)) + 1) / 2,
    easeInBack: (x) => c3 * x * x * x - c1 * x * x,
    easeOutBack: (x) => 1 + c3 * Math.pow(x - 1, 3) + c1 * Math.pow(x - 1, 2),
    easeInOutBack: (x) => x < 0.5
      ? (Math.pow(2 * x, 2) * ((c2 + 1) * 2 * x - c2)) / 2
      : (Math.pow(2 * x - 2, 2) * ((c2 + 1) * (x * 2 - 2) + c2) + 2) / 2,
    easeInElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : -Math.pow(2, 10 * x - 10) * Math.sin((x * 10 - 10.75) * c4),
    easeOutElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : Math.pow(2, -10 * x) * Math.sin((x * 10 - 0.75) * c4) + 1,
    easeInOutElastic: (x) => x === 0 ? 0 : x === 1 ? 1 : x < 0.5
      ? -(Math.pow(2, 20 * x - 10) * Math.sin((20 * x - 11.125) * c5)) / 2
      : (Math.pow(2, -20 * x + 10) * Math.sin((20 * x - 11.125) * c5)) / 2 + 1,
    easeInBounce: (x) => 1 - bounceOut(1 - x),
    easeOutBounce: bounceOut,
    easeInOutBounce: (x) => (x < 0.5 ? (1 - bounceOut(1 - 2 * x)) / 2 : (1 + bounceOut(2 * x - 1)) / 2),
  };

  /** CSS-like cubic-bezier(x1, y1, x2, y2): solve x for t (Newton, then bisection), return y. */
  function cubicBezier(x1, y1, x2, y2) {
    const bez = (t, a, b) => 3 * a * t * (1 - t) * (1 - t) + 3 * b * t * t * (1 - t) + t * t * t;
    const slope = (t, a, b) => 3 * a * (1 - t) * (1 - t) + 6 * (b - a) * t * (1 - t) + 3 * (1 - b) * t * t;
    return (x) => {
      if (x <= 0 || x >= 1) return x <= 0 ? 0 : 1;
      let t = x;
      for (let i = 0; i < 8; i++) {
        const d = slope(t, x1, x2);
        if (Math.abs(d) < 1e-6) break;
        t -= (bez(t, x1, x2) - x) / d;
      }
      if (t < 0 || t > 1 || Math.abs(bez(t, x1, x2) - x) > 1e-4) {
        let lo = 0, hi = 1;
        for (let i = 0; i < 30; i++) { t = (lo + hi) / 2; if (bez(t, x1, x2) < x) lo = t; else hi = t; }
      }
      return bez(t, y1, y2);
    };
  }

  const easingCache = new Map();

  /** An easing by name: a named curve, "cubic-bezier(a, b, c, d)" or "steps(n)". */
  function easingOf(name, fallback = 'easeOutCubic') {
    if (typeof name === 'function') return name;
    if (typeof name !== 'string') return Easing[fallback];
    if (Easing[name]) return Easing[name];
    if (easingCache.has(name)) return easingCache.get(name);
    let fn = Easing[fallback];
    let m = name.match(/^cubic-bezier\(\s*([-\d.]+)\s*,\s*([-\d.]+)\s*,\s*([-\d.]+)\s*,\s*([-\d.]+)\s*\)$/);
    if (m) fn = cubicBezier(+m[1], +m[2], +m[3], +m[4]);
    m = name.match(/^steps\(\s*(\d+)\s*\)$/);
    if (m) { const n = Math.max(1, +m[1]); fn = (x) => (x >= 1 ? 1 : Math.floor(x * n) / n); }
    easingCache.set(name, fn);
    return fn;
  }

  /** Damped spring from 0 to 1, evaluated at `t` seconds (closed form, so it is deterministic). */
  function spring(t, options = {}) {
    if (t <= 0) return 0;
    const k = options.stiffness ?? 100, c = options.damping ?? 12, m = options.mass ?? 1;
    const w0 = Math.sqrt(k / m);
    const zeta = c / (2 * Math.sqrt(k * m));
    if (zeta < 1) {
      const wd = w0 * Math.sqrt(1 - zeta * zeta);
      return 1 - Math.exp(-zeta * w0 * t) * (Math.cos(wd * t) + ((zeta * w0) / wd) * Math.sin(wd * t));
    }
    return 1 - (1 + w0 * t) * Math.exp(-w0 * t);
  }

  /* ───────────────────────────── V A L U E S ───────────────────────────── */

  const AXIS_X = new Set(['x', 'x2', 'width', 'maxWidth']);
  const AXIS_Y = new Set(['y', 'y2', 'height']);
  const COLOR_PROPS = new Set(['fill', 'stroke', 'color']);

  function parseColor(value) {
    if (typeof value !== 'string') return null;
    const v = value.trim();
    let m = v.match(/^#([0-9a-f]{3,8})$/i);
    if (m) {
      let h = m[1];
      if (h.length === 3 || h.length === 4) h = h.split('').map((ch) => ch + ch).join('');
      const n = parseInt(h.slice(0, 6), 16);
      const a = h.length === 8 ? parseInt(h.slice(6, 8), 16) / 255 : 1;
      return [(n >> 16) & 255, (n >> 8) & 255, n & 255, a];
    }
    m = v.match(/^rgba?\(([^)]+)\)$/i);
    if (m) {
      const p = m[1].split(/[\s,/]+/).filter(Boolean).map(parseFloat);
      return [p[0], p[1], p[2], p[3] ?? 1];
    }
    return null;
  }

  const rgba = (c) => `rgba(${Math.round(c[0])},${Math.round(c[1])},${Math.round(c[2])},${+c[3].toFixed(4)})`;

  /** Turn "50%" into pixels along the axis of the property; numbers pass through. */
  function resolve(prop, value, frame) {
    if (typeof value === 'string' && value.trim().endsWith('%')) {
      const pct = parseFloat(value) / 100;
      if (AXIS_X.has(prop)) return pct * frame.width;
      if (AXIS_Y.has(prop)) return pct * frame.height;
      return pct * Math.min(frame.width, frame.height);
    }
    return value;
  }

  function lerp(prop, a, b, t, frame) {
    if (COLOR_PROPS.has(prop)) {
      const ca = parseColor(a), cb = parseColor(b);
      if (ca && cb) return rgba(ca.map((v, i) => v + (cb[i] - v) * t));
      return t < 1 ? a : b;
    }
    const na = Number(resolve(prop, a, frame)), nb = Number(resolve(prop, b, frame));
    if (Number.isNaN(na) || Number.isNaN(nb)) return t < 1 ? a : b;
    return na + (nb - na) * t;
  }

  /** Evenly spaced keyframes: [a, b, c] at progress 0, .5, 1. */
  function keyframes(prop, values, t, frame) {
    if (values.length === 1) return resolve(prop, values[0], frame);
    const span = values.length - 1;
    const pos = Math.min(Math.max(t, 0), 1) * span;
    const i = Math.min(Math.floor(pos), span - 1);
    return lerp(prop, values[i], values[i + 1], pos - i, frame);
  }

  /* ─────────────────────────── N O R M A L I Z E ─────────────────────────── */

  const clone = (v) => JSON.parse(JSON.stringify(v));

  /** Video formats: [width, height, ratio, use] (mirror Composition::FORMATS). */
  const FORMATS = {
    landscape: [1920, 1080, '16:9', 'YouTube, website, presentation, TV'],
    'landscape-4k': [3840, 2160, '16:9', 'YouTube 4K, large screens'],
    'landscape-hd': [1280, 720, '16:9', 'light web video, quick drafts'],
    ultrawide: [2560, 1080, '21:9', 'cinematic banner, ultrawide screens'],
    portrait: [1080, 1920, '9:16', 'Instagram Reels, TikTok, YouTube Shorts, Stories, WhatsApp status'],
    instagram: [1080, 1350, '4:5', 'Instagram / Facebook feed post'],
    square: [1080, 1080, '1:1', 'feed post, LinkedIn, X (Twitter), marketplace'],
    pinterest: [1080, 1620, '2:3', 'Pinterest pin'],
  };

  /** A literal "\\n" (as some AI clients write it) becomes a real new line (mirror Composition::newlines). */
  const newlines = (text) => text.replace(/\\r\\n|\\n|\r\n/g, '\n');

  /** Fill defaults exactly like core/Composition.php::normalize(). */
  function normalize(input) {
    const c = clone(input || {});
    c.schema = SCHEMA;
    c.id = slug(c.id || c.title || 'untitled');
    c.title = String(c.title ?? c.id);
    const preset = FORMATS[c.format];
    c.width = parseInt(c.width ?? (preset ? preset[0] : 1920), 10);
    c.height = parseInt(c.height ?? (preset ? preset[1] : 1080), 10);
    c.fps = parseInt(c.fps ?? 30, 10);
    c.background = c.background ?? '#000000';
    c.fonts = (c.fonts || []).map((f) => (typeof f === 'string' ? { google: f } : f));
    c.narrator = { ...NARRATOR, ...(c.narrator || {}) };
    c.audio = (c.audio || []).map((t) => (typeof t === 'string' ? { src: t } : t))
      .map((t) => ({ ...t, start: +(t.start ?? 0), volume: +(t.volume ?? 1) }));
    c.scenes = (c.scenes || []).map((scene, i) => {
      const s = { ...scene };
      s.id = String(s.id ?? `scene-${i + 1}`);
      s.duration = +(s.duration ?? 3);
      if (typeof s.transition === 'string') s.transition = { type: s.transition };
      if (s.transition) s.transition = { ...s.transition, type: s.transition.type ?? 'fade', duration: +(s.transition.duration ?? 0.5) };
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
      if (s.narration && typeof s.narration.text === 'string') s.narration.text = newlines(s.narration.text);
      s.elements = (s.elements || []).map((el, j) => {
        const e = { ...el };
        e.id = String(e.id ?? `${s.id}-${e.type ?? 'el'}-${j + 1}`);
        e.start = +(e.start ?? 0);
        if (typeof e.content === 'string') e.content = newlines(e.content);
        if (e.animation && !Array.isArray(e.animation)) e.animation = [e.animation];
        e.animation = e.animation || [];
        return e;
      });
      return s;
    });
    c.duration = +c.scenes.reduce((sum, s) => sum + s.duration, 0).toFixed(4);
    return c;
  }

  function slug(value) {
    const s = String(value).toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    return s ? s.slice(0, 64) : 'untitled';
  }

  /* ─────────────────────────── N A R R A T O R ─────────────────────────── */

  /**
   * Narrator defaults (mirror Composition::NARRATOR). Engines:
   *   edge     Microsoft neural voices, made by the server with edge-tts → MP3
   *   browser  the browser text-to-speech, recorded from the shared tab (Record)
   */
  const NARRATOR = { engine: 'edge', lang: 'id-ID', voice: '', rate: 1, pitch: 1, volume: 1, delay: 0.3 };

  /** Neural voices per language (mirror of EdgeTts::VOICES); the first one is the default. */
  const EDGE_VOICES = {
    'id-ID': ['id-ID-GadisNeural', 'id-ID-ArdiNeural'],
    'jv-ID': ['jv-ID-SitiNeural', 'jv-ID-DimasNeural'],
    'su-ID': ['su-ID-TutiNeural', 'su-ID-JajangNeural'],
    'ms-MY': ['ms-MY-YasminNeural', 'ms-MY-OsmanNeural'],
    'en-US': ['en-US-AriaNeural', 'en-US-GuyNeural', 'en-US-JennyNeural', 'en-US-EmmaMultilingualNeural', 'en-US-AndrewMultilingualNeural'],
    'en-GB': ['en-GB-SoniaNeural', 'en-GB-RyanNeural'],
  };

  /** The settings a narration is spoken with: its own, else the composition narrator's. */
  function voiceOf(n, narrator = NARRATOR) {
    const v = { text: String(n.text ?? '') };
    for (const key of Object.keys(NARRATOR)) {
      const value = n[key] ?? narrator[key] ?? NARRATOR[key];
      v[key] = typeof NARRATOR[key] === 'number' ? Number(value) : String(value);
    }
    return v;
  }

  const num4 = (v) => Number(v).toFixed(4).replace(/0+$/, '').replace(/\.$/, '');

  /** Same recipe as Composition::narrationHash(): sha256 of engine|text|voice|lang|rate|pitch, 16 hex. */
  async function narrationHash(v) {
    const data = new TextEncoder().encode([v.engine, v.text, v.voice, v.lang, num4(v.rate), num4(v.pitch)].join('|'));
    const digest = await crypto.subtle.digest('SHA-256', data);
    return [...new Uint8Array(digest)].map((b) => b.toString(16).padStart(2, '0')).join('').slice(0, 16);
  }

  /** Recorded narrations as audio tracks (mirror Composition::narrationTracks). */
  function narrationTracks(c) {
    const tracks = [];
    let at = 0;
    for (const scene of c.scenes) {
      const n = scene.narration;
      if (n && n.src) {
        const v = voiceOf(n, c.narrator);
        const start = at + v.delay - (n.lead ?? 0);
        tracks.push({ src: n.src, start: Math.max(0, start), trim: Math.max(0, -start), volume: v.volume });
      }
      at += scene.duration;
    }
    return tracks;
  }

  /** When each generated voice is heard: [{ from, to }] in seconds (mirror Composition::narrationSpans). */
  function narrationSpans(c) {
    const spans = [];
    let at = 0;
    for (const scene of c.scenes) {
      const n = scene.narration;
      if (n && n.src && n.length) {
        const v = voiceOf(n, c.narrator);
        spans.push({ from: at + v.delay, to: at + v.delay + Number(n.length) });
      }
      at += scene.duration;
    }
    return spans;
  }

  /** Music ducking: 1 normally, `duck` while a voice speaks, with 0.3 s ramps (mirror Render::duckExpression). */
  function duckAt(time, spans, duck, ramp = 0.3) {
    let m = 0;
    for (const s of spans) {
      m = Math.max(m, clamp01((time - (s.from - ramp)) / ramp) * clamp01((s.to + ramp - time) / ramp));
    }
    return 1 - (1 - duck) * m;
  }

  /** The sound of video elements with a volume (mirror Composition::videoTracks). */
  function videoTracks(c) {
    const tracks = [];
    let at = 0;
    for (const scene of c.scenes) {
      for (const el of scene.elements || []) {
        if (el.type === 'video' && el.src && Number(el.volume) > 0) {
          tracks.push({ src: el.src, start: at + Number(el.start || 0), trim: Number(el.trim || 0), volume: Number(el.volume), video: true,
            end: at + (el.duration != null ? Number(el.start || 0) + Number(el.duration) : scene.duration) });
        }
      }
      at += scene.duration;
    }
    return tracks;
  }

  /** Every audio track of a composition: music/sounds + video sound + generated narrations. */
  function audioTracks(c) {
    return [...(c.audio || []), ...videoTracks(c), ...narrationTracks(c)].filter((t) => t.src);
  }

  /**
   * Media (images, videos, audio) through the Cineva server when it runs: GET api/media?src= caches
   * remote files in dist/assets/media/remote/ and answers byte ranges, so videos seek and the canvas
   * is never tainted by another origin. Without the server, the original URL is used.
   */
  const MEDIA = { proxy: false, height: 1080 };
  function mediaSrc(src, kind = 'image') {
    if (!src || !MEDIA.proxy || /^(data|blob):/.test(src)) return src;
    // videos: an edit proxy made by FFmpeg (no taller than the composition, a keyframe every 12 frames → fast seeking)
    if (kind === 'video') return `api/media?src=${encodeURIComponent(src)}&h=${MEDIA.height}`;
    if (/^https?:\/\//i.test(src)) return `api/media?src=${encodeURIComponent(src)}`;
    return src;
  }

  /**
   * Narrator — two engines:
   *   edge     the server makes the MP3 with edge-tts (POST /api/narration/generate)
   *   browser  Record: the native text-to-speech speaks, the shared tab audio is recorded
   *            with MediaRecorder, and the file is uploaded (POST /api/narration)
   */
  const Narrator = {
    stream: null,
    warnings: [],

    /** The neural voice name for the edge engine (mirror of EdgeTts::voiceFor). */
    edgeVoice(v) {
      if (/^[a-z]{2,3}-[A-Z]{2}-\w+Neural$/.test(v.voice)) return v.voice;
      const list = EDGE_VOICES[v.lang] || EDGE_VOICES['id-ID'];
      return (v.voice && list.find((x) => x.toLowerCase().includes(v.voice.toLowerCase()))) || list[0];
    },

    /** Hear a neural voice without keeping it: the server answers an MP3 Blob. */
    async preview(v, base = '') {
      const res = await fetch(`${base}api/narration/preview`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(v),
      });
      const type = res.headers.get('Content-Type') || '';
      if (!res.ok || !type.startsWith('audio/')) {
        const json = await res.json().catch(() => ({}));
        throw new Error((json.error && json.error.message) || `Voice preview failed (HTTP ${res.status})`);
      }
      return res.blob();
    },

    /** Voices of this browser (they load asynchronously; wait once). */
    voices() {
      if (!global.speechSynthesis) return Promise.resolve([]);
      const list = speechSynthesis.getVoices();
      if (list.length) return Promise.resolve(list);
      this.loading = this.loading || new Promise((done) => {
        const timer = setTimeout(done, 1500);
        speechSynthesis.addEventListener('voiceschanged', () => { clearTimeout(timer); done(); }, { once: true });
      });
      return this.loading.then(() => speechSynthesis.getVoices());
    },

    /** The voice for settings: a name match within the language, else the first voice of the language. */
    pick(voices, v) {
      const lang = (v.lang || '').toLowerCase();
      const base = lang.split('-')[0];
      const name = (v.voice || '').toLowerCase();
      const same = (x) => x.lang.toLowerCase().replace('_', '-');
      const inLang = voices.filter((x) => same(x).startsWith(base));
      return (name && (inLang.find((x) => x.name.toLowerCase().includes(name)) || voices.find((x) => x.name.toLowerCase().includes(name))))
        || inLang.find((x) => same(x) === lang) || inLang[0] || null;
    },

    /** Speak settings with the native text-to-speech; resolves when the voice ends. */
    async speak(v) {
      if (!global.speechSynthesis) throw new Error('This browser has no text-to-speech');
      if (v.engine === 'edge') {
        // live preview of a neural voice: the browser voice with the same name (e.g. "Microsoft Gadis Online"), else the language default
        v = { ...v, voice: this.edgeVoice(v).replace(/^[a-z]{2,3}-[A-Z]{2}-/, '').replace(/(Multilingual)?Neural$/, '') };
      }
      const voice = this.pick(await this.voices(), v);
      speechSynthesis.cancel();
      return new Promise((done, fail) => {
        const u = new SpeechSynthesisUtterance(v.text);
        if (voice) u.voice = voice;
        u.lang = voice ? voice.lang : v.lang;
        u.rate = v.rate;
        u.pitch = v.pitch;
        u.volume = 1; // the level is applied when mixing
        u.onend = () => done(voice);
        u.onerror = (e) => (e.error === 'interrupted' || e.error === 'canceled' ? done(voice) : fail(new Error(`Speech failed: ${e.error}`)));
        speechSynthesis.speak(u);
      });
    },

    stop() { if (global.speechSynthesis) speechSynthesis.cancel(); },

    /** Ask once to share this tab with its audio; the stream is kept for the next recordings. */
    async share() {
      if (this.stream && this.stream.getAudioTracks().some((t) => t.readyState === 'live')) return this.stream;
      if (!navigator.mediaDevices || !navigator.mediaDevices.getDisplayMedia) throw new Error('This browser cannot record its audio — use Chrome or Edge');
      const stream = await navigator.mediaDevices.getDisplayMedia({
        video: true, // required by browsers; only the audio is used
        audio: { echoCancellation: false, noiseSuppression: false, autoGainControl: false, suppressLocalAudioPlayback: false },
        preferCurrentTab: true,
        selfBrowserSurface: 'include',
        systemAudio: 'include',
      });
      if (!stream.getAudioTracks().length) {
        stream.getTracks().forEach((t) => t.stop());
        throw new Error('No audio was shared — choose this tab and tick "Share tab audio".');
      }
      stream.getVideoTracks().forEach((t) => { t.enabled = false; });
      stream.getAudioTracks()[0].addEventListener('ended', () => { this.stream = null; });
      this.stream = stream;
      return stream;
    },

    /** Stop sharing. */
    release() {
      if (this.stream) this.stream.getTracks().forEach((t) => t.stop());
      this.stream = null;
    },

    /** Record one narration: speak while recording the shared audio. Returns { blob, length, lead }. */
    async record(v) {
      const stream = await this.share();
      const LEAD = 0.2;
      const mime = ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus'].find((m) => MediaRecorder.isTypeSupported(m)) || '';
      const recorder = new MediaRecorder(new MediaStream(stream.getAudioTracks()), mime ? { mimeType: mime } : undefined);
      const chunks = [];
      recorder.ondataavailable = (e) => e.data.size && chunks.push(e.data);
      const stopped = new Promise((done) => { recorder.onstop = done; });
      recorder.start();
      await sleep(LEAD * 1000);
      const t0 = performance.now();
      await this.speak(v);
      const length = (performance.now() - t0) / 1000;
      await sleep(300);
      recorder.stop();
      await stopped;
      const blob = new Blob(chunks, { type: recorder.mimeType || 'audio/webm' });
      if ((await peakOf(blob)) < 0.01) {
        throw new Error('The recording is silent: this voice does not play inside the tab. '
          + 'Use the engine "Neural voice", or pick a voice that plays in the tab (Chrome: "Google Bahasa Indonesia").');
      }
      return { blob, length, lead: LEAD };
    },

    /** Scenes whose voice file is missing or out of date. */
    async pending(c) {
      const list = [];
      for (const [index, scene] of c.scenes.entries()) {
        if (!scene.narration || !String(scene.narration.text || '').trim()) continue;
        const v = voiceOf(scene.narration, c.narrator);
        const hash = await narrationHash(v);
        if (!scene.narration.src || scene.narration.hash !== hash) list.push({ index, scene, v, hash });
      }
      return list;
    },

    /**
     * Record and upload scenes: `only` = scene indexes, else every scene that needs a voice.
     * Each file is saved by POST /api/narration and written into the scene (src, hash, length, lead).
     */
    async generate(c, { base = '', only = null, onProgress = () => {}, signal } = {}) {
      const todo = [];
      for (const [index, scene] of c.scenes.entries()) {
        if (!scene.narration || !String(scene.narration.text || '').trim()) continue;
        if (only && !only.includes(index)) continue;
        const v = voiceOf(scene.narration, c.narrator);
        const hash = await narrationHash(v);
        if (only || !scene.narration.src || scene.narration.hash !== hash) todo.push({ index, scene, v, hash });
      }
      if (!todo.length) return { generated: 0, results: [] };

      const results = [];
      this.warnings = [];
      // neural voices: the server makes them in one call (the composition must be saved)
      const neural = todo.filter((t) => t.v.engine === 'edge');
      if (neural.length) {
        onProgress({ phase: 'voice', done: 0, total: todo.length, scene: neural.map((t) => t.scene.id).join(', '), index: neural[0].index });
        const out = await api(base, 'narration/generate', { id: c.id, only: neural.map((t) => t.index), all: true });
        for (const g of out.generated) {
          const fresh = out.composition.scenes[g.index].narration;
          Object.assign(c.scenes[g.index].narration, { src: fresh.src, hash: fresh.hash, length: fresh.length, lead: fresh.lead });
          results.push({ scene: g.scene, index: g.index, length: g.length, src: g.src });
        }
        this.warnings = out.warnings || [];
        onProgress({ phase: 'saved', done: neural.length, total: todo.length });
      }

      const recorded = todo.filter((t) => t.v.engine !== 'edge');
      if (!recorded.length) return { generated: results.length, results };
      await this.share();
      try {
        for (const [i, item] of recorded.entries()) {
          if (signal && signal.aborted) throw new DOMException('Cancelled', 'AbortError');
          onProgress({ phase: 'voice', done: neural.length + i, total: todo.length, scene: item.scene.id, index: item.index });
          const out = await this.record(item.v);
          const saved = await api(base, 'narration', {
            composition: c.id, scene: item.scene.id, hash: item.hash, audio: await blobToDataURL(out.blob),
          });
          Object.assign(item.scene.narration, { src: saved.src, hash: item.hash, length: +out.length.toFixed(2), lead: out.lead });
          results.push({ scene: item.scene.id, index: item.index, length: out.length, src: saved.src });
          onProgress({ phase: 'saved', done: neural.length + i + 1, total: todo.length, scene: item.scene.id, index: item.index });
        }
      } finally {
        this.stop();
      }
      onProgress({ phase: 'done', done: todo.length, total: todo.length });
      return { generated: results.length, results };
    },
  };

  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  async function peakOf(blob) {
    try {
      const ctx = new (global.AudioContext || global.webkitAudioContext)();
      const buffer = await ctx.decodeAudioData(await blob.arrayBuffer());
      let peak = 0;
      for (let ch = 0; ch < buffer.numberOfChannels; ch++) {
        const data = buffer.getChannelData(ch);
        for (let i = 0; i < data.length; i += 16) peak = Math.max(peak, Math.abs(data[i]));
      }
      ctx.close();
      return peak;
    } catch {
      return 1; // cannot decode here: do not block, FFmpeg will still read it
    }
  }

  /* ───────────────────────────── S T Y L E ───────────────────────────── */

  const SYSTEM_FONT = 'system-ui, -apple-system, Segoe UI, Roboto, sans-serif';

  /**
   * Themes: a palette + fonts. Any string value "$primary" (or "$primary/40" for 40 % alpha)
   * becomes the theme color; "$display" / "$body" become the theme fonts. Mirrors Composition::THEMES.
   */
  const THEMES = {
    midnight: {
      colors: { bg: '#07070b', surface: '#141826', primary: '#5DA6E0', accent: '#C86DD7', text: '#F4F6FB', muted: '#8B93A7' },
      fonts: { display: `"Poppins", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Poppins:wght@500;700;800', 'Inter:wght@400;500;700'],
    },
    sunset: {
      colors: { bg: '#1a0b1e', surface: '#2c1433', primary: '#FF7A59', accent: '#FFC857', text: '#FFF5EC', muted: '#C9A9B8' },
      fonts: { display: `"Playfair Display", Georgia, serif`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Playfair Display:wght@600;800', 'Inter:wght@400;500;700'],
    },
    neon: {
      colors: { bg: '#05010d', surface: '#120a24', primary: '#00F0FF', accent: '#FF2E88', text: '#F5F0FF', muted: '#8A7FA8' },
      fonts: { display: `"Space Grotesk", ${SYSTEM_FONT}`, body: `"Space Grotesk", ${SYSTEM_FONT}` },
      google: ['Space Grotesk:wght@400;500;700'],
    },
    paper: {
      colors: { bg: '#F5F1E8', surface: '#FFFFFF', primary: '#1F3A5F', accent: '#E4572E', text: '#1B1B1B', muted: '#6B665E' },
      fonts: { display: `"DM Serif Display", Georgia, serif`, body: `"DM Sans", ${SYSTEM_FONT}` },
      google: ['DM Serif Display', 'DM Sans:wght@400;500;700'],
    },
    ocean: {
      colors: { bg: '#03131f', surface: '#0b2537', primary: '#2EC4B6', accent: '#5DA6E0', text: '#EAF6FF', muted: '#7FA3B8' },
      fonts: { display: `"Montserrat", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Montserrat:wght@600;800', 'Inter:wght@400;500;700'],
    },
    mono: {
      colors: { bg: '#0a0a0a', surface: '#171717', primary: '#FFFFFF', accent: '#FFD400', text: '#FFFFFF', muted: '#8A8A8A' },
      fonts: { display: `"Archivo Black", ${SYSTEM_FONT}`, body: `"Inter", ${SYSTEM_FONT}` },
      google: ['Archivo Black', 'Inter:wght@400;500;700'],
    },
  };

  function themeOf(spec) {
    const own = spec && typeof spec === 'object' ? spec : {};
    const name = typeof spec === 'string' ? spec : (own.base || 'midnight');
    const base = THEMES[name] || THEMES.midnight;
    return {
      name,
      colors: { ...base.colors, ...(own.colors || {}) },
      fonts: { ...base.fonts, ...(own.fonts || {}) },
      google: [...base.google, ...(own.google || [])],
    };
  }

  /**
   * Color grades for `grade` (composition or scene): CSS-like adjustments + color washes blended
   * over the frame + lifted blacks (fade). Mirrors Composition::GRADES.
   */
  const GRADES = {
    cinema: { contrast: 1.12, saturation: 0.92, fade: 0.03, washes: [['#0d5c63', 'soft-light', 0.35], ['#ff9a3c', 'soft-light', 0.16]] },
    'teal-orange': { contrast: 1.15, saturation: 1.18, washes: [['#007c80', 'soft-light', 0.4], ['#ff8a3d', 'overlay', 0.14]] },
    warm: { saturation: 1.05, washes: [['#ff9a3c', 'soft-light', 0.35]] },
    cool: { saturation: 0.95, washes: [['#3c8cff', 'soft-light', 0.35]] },
    noir: { grayscale: 1, contrast: 1.35, brightness: 0.95 },
    vintage: { sepia: 0.35, contrast: 0.92, saturation: 0.8, fade: 0.08, washes: [['#ffd8a0', 'multiply', 0.15]] },
    bleach: { saturation: 0.45, contrast: 1.3, brightness: 1.05 },
    dream: { brightness: 1.05, contrast: 0.92, saturation: 1.1, fade: 0.05, washes: [['#ff9ad5', 'screen', 0.08]] },
    matrix: { saturation: 0.8, contrast: 1.1, washes: [['#20ff70', 'soft-light', 0.25]] },
  };

  /** composition.grade + scene.grade → one grade: { brightness, contrast, saturation, hue, sepia, grayscale, fade, washes }. */
  function gradeOf(...specs) {
    let g = null;
    for (const spec of specs) {
      if (!spec) continue;
      const o = typeof spec === 'string' ? { preset: spec } : spec;
      if (o.preset === 'none') { g = null; continue; }
      const base = GRADES[o.preset] || {};
      const amount = clamp01(o.amount ?? 1);
      const mix = (v, def) => (v == null ? def : def + (v - def) * amount);
      g = { ...(g || {}) };
      for (const key of ['brightness', 'contrast', 'saturation']) g[key] = o[key] ?? mix(base[key], g[key] ?? 1);
      for (const key of ['sepia', 'grayscale', 'fade', 'hue']) g[key] = o[key] ?? mix(base[key], g[key] ?? 0);
      g.washes = [...(o.preset ? (base.washes || []).map(([c, b, a]) => [c, b, a * amount]) : (g.washes || [])), ...(o.washes || [])];
      const temp = Number(o.temperature || 0);
      if (temp) g.washes.push([temp > 0 ? '#ff9a3c' : '#3c8cff', 'soft-light', Math.min(Math.abs(temp), 1) * 0.4]);
      const tint = Number(o.tint || 0);
      if (tint) g.washes.push([tint > 0 ? '#ff3dd6' : '#3dff7a', 'soft-light', Math.min(Math.abs(tint), 1) * 0.3]);
    }
    return g;
  }

  /** Families nobody needs to download. */
  const LOCAL_FONTS = new Set(['serif', 'sans-serif', 'monospace', 'cursive', 'fantasy', 'system-ui', '-apple-system', 'blinkmacsystemfont',
    'segoe ui', 'arial', 'helvetica', 'helvetica neue', 'georgia', 'times', 'times new roman', 'courier', 'courier new', 'verdana',
    'tahoma', 'trebuchet ms', 'impact', 'ui-sans-serif', 'ui-serif', 'ui-monospace', 'inherit']);

  const NO_TOKENS = new Set(['content', 'narration', 'narrator', 'title', 'id', 'src', 'd', 'audio']);

  /** Replace "$token" strings with theme values, everywhere except text content. */
  function applyTokens(value, theme, key) {
    if (typeof value === 'string') {
      const m = value.match(/^\$([a-zA-Z]+)(?:\/(\d{1,3}))?$/);
      if (!m) return value;
      const hit = theme.colors[m[1]] ?? theme.fonts[m[1]];
      if (hit == null) return value;
      if (m[2] == null) return hit;
      const c = parseColor(hit);
      return c ? rgba([c[0], c[1], c[2], c[3] * Math.min(+m[2], 100) / 100]) : hit;
    }
    if (Array.isArray(value)) return value.map((v) => applyTokens(v, theme, key));
    if (value && typeof value === 'object') {
      const out = {};
      for (const k of Object.keys(value)) out[k] = NO_TOKENS.has(k) ? value[k] : applyTokens(value[k], theme, k);
      return out;
    }
    return value;
  }

  /**
   * Motion presets for `in` / `out` (out plays the preset backwards, ending at the element end).
   * Tracks: opacity, dx, dy (px at 1080p, or % of the element box when `relative`), scale, scaleX,
   * scaleY, rotation, blur, reveal (0–1 wipe, `dir`), typed (0–1 typewriter). Mirrors Composition::PRESETS.
   */
  const PRESETS = {
    fade: { opacity: [0, 1] },
    'fade-up': { opacity: [0, 1], dy: [60, 0] },
    'fade-down': { opacity: [0, 1], dy: [-60, 0] },
    'fade-left': { opacity: [0, 1], dx: [80, 0] },
    'fade-right': { opacity: [0, 1], dx: [-80, 0] },
    pop: { opacity: [0, 1, 1], scale: [0.3, 1.08, 1] },
    'zoom-in': { opacity: [0, 1], scale: [0.5, 1] },
    'zoom-out': { opacity: [0, 1], scale: [1.8, 1] },
    'blur-in': { opacity: [0, 1], blur: [30, 0], scale: [1.15, 1], duration: 0.9 },
    rise: { opacity: [0, 1], dy: [160, 0], rotation: [6, 0], easing: 'easeOutExpo', duration: 1 },
    drop: { opacity: [0, 1, 1, 1], dy: [-240, 0, 0, 0], easing: 'easeOutBounce', duration: 1 },
    'spin-in': { opacity: [0, 1], rotation: [-180, 0], scale: [0.2, 1], easing: 'easeOutBack', duration: 0.9 },
    'flip-x': { opacity: [0, 1], scaleY: [0, 1], easing: 'easeOutBack' },
    'flip-y': { opacity: [0, 1], scaleX: [0, 1], easing: 'easeOutBack' },
    stretch: { scaleX: [0, 1], easing: 'easeOutExpo', duration: 0.8 },
    elastic: { opacity: [0, 1, 1], scale: [0, 1, 1], easing: 'easeOutElastic', duration: 1.2 },
    'mask-up': { dy: [110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-down': { dy: [-110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-left': { dx: [110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    'mask-right': { dx: [-110, 0], relative: true, mask: true, easing: 'easeOutExpo', duration: 0.9 },
    wipe: { reveal: [0, 1], dir: 'right', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-left': { reveal: [0, 1], dir: 'left', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-up': { reveal: [0, 1], dir: 'up', easing: 'easeInOutCubic', duration: 0.8 },
    'wipe-down': { reveal: [0, 1], dir: 'down', easing: 'easeInOutCubic', duration: 0.8 },
    typewriter: { typed: [0, 1], easing: 'linear', duration: 1.5 },
    glitch: { opacity: [0, 1, 0.3, 1, 0.6, 1], dx: [-30, 22, -14, 9, -4, 0], easing: 'linear', duration: 0.6 },
  };

  /** Looping motion for `loop`, starting once the `in` animation is done. Mirrors Composition::LOOPS. */
  const LOOPS = {
    float: { dy: [0, -14, 0], duration: 3 },
    bounce: { dy: [0, -24, 0], duration: 0.8, easing: 'easeInOutQuad' },
    pulse: { scale: [1, 1.06, 1], duration: 1.6 },
    breathe: { opacity: [1, 0.55, 1], duration: 2.4 },
    spin: { rotation: [0, 360], duration: 6, easing: 'linear' },
    wobble: { rotation: [0, -4, 4, 0], duration: 1.8 },
    sway: { dx: [0, 14, -14, 0], duration: 4 },
    wave: { dy: [0, -18, 0, 0], duration: 1.4 },
    shake: { dx: [0, -6, 6, -4, 4, 0], duration: 0.5, easing: 'linear' },
    flicker: { opacity: [1, 0.35, 1, 0.75, 1], duration: 0.9, easing: 'linear' },
  };

  const TRACKS = ['opacity', 'dx', 'dy', 'scale', 'scaleX', 'scaleY', 'rotation', 'blur', 'reveal', 'typed'];
  const SPLIT_STAGGER = { letter: 0.035, word: 0.08, line: 0.16 };
  const IDENTITY = Object.freeze({ opacity: 1, dx: 0, dy: 0, scale: 1, scaleX: 1, scaleY: 1, rotation: 0, blur: 0, reveal: 1, typed: 1, dir: 'right' });

  const clamp01 = (v) => Math.min(Math.max(v, 0), 1);

  function numAt(values, t) {
    if (!Array.isArray(values)) return Number(values);
    if (values.length === 1) return Number(values[0]);
    const span = values.length - 1;
    const pos = clamp01(t) * span;
    const i = Math.min(Math.floor(pos), span - 1);
    return Number(values[i]) + (Number(values[i + 1]) - Number(values[i])) * (pos - i);
  }

  /** `in: "pop"` or `{ preset, duration, delay, easing, split, stagger, amount }` → a ready effect. */
  function effectOf(spec, kind) {
    if (!spec) return null;
    const o = typeof spec === 'string' ? { preset: spec } : spec;
    const def = (kind === 'loop' ? LOOPS : PRESETS)[o.preset];
    if (!def) return null;
    const fallback = { in: ['easeOutCubic', 0.7], out: ['easeInCubic', 0.5], loop: ['easeInOutSine', 2] }[kind];
    const split = ['letter', 'word', 'line'].includes(o.split) ? o.split : null;
    return {
      kind, def,
      duration: Math.max(+(o.duration ?? def.duration ?? fallback[1]), 0),
      delay: +(o.delay ?? 0),
      ease: easingOf(o.easing ?? def.easing, fallback[0]),
      split,
      stagger: +(o.stagger ?? (split ? SPLIT_STAGGER[split] : 0)),
      amount: +(o.amount ?? 1),
    };
  }

  /** Seeded random numbers (mulberry32): particle i of seed s always lands at the same place. */
  function randoms(seed, i) {
    let a = (Math.imul(seed | 0, 2654435761) ^ Math.imul(i + 1, 1597334677)) >>> 0;
    return () => {
      a = (a + 0x6D2B79F5) >>> 0;
      let t = a;
      t = Math.imul(t ^ (t >>> 15), t | 1);
      t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  const wrap = (v, m) => ((v % m) + m) % m;

  /* ─────────────────────────── L A Y O U T ─────────────────────────── */

  /**
   * Layout grid: 12 columns × 12 rows over the safe area (composition or scene `grid: { columns, rows, gap }`).
   *   element `cell: [colStart, colEnd, rowStart, rowEnd]` (1-based, inclusive) → x / y, width / height, text maxWidth
   *   element `place: "top-left" | "top" | "top-right" | "left" | "center" | "right" | "bottom-left" | "bottom" | "bottom-right"`
   * Mirrors Composition::PLACES / TEMPLATES.
   */
  function gridOf(c, safe, own) {
    const spec = { columns: 12, rows: 12, gap: 0, ...(c.grid || {}), ...(own || {}) };
    const area = safe ? { x: safe.x, y: safe.y, w: c.width - 2 * safe.x, h: c.height - 2 * safe.y } : { x: 0, y: 0, w: c.width, h: c.height };
    const cols = Math.max(1, Math.round(spec.columns)), rows = Math.max(1, Math.round(spec.rows)), gap = Number(spec.gap) || 0;
    const cw = (area.w - gap * (cols - 1)) / cols, rh = (area.h - gap * (rows - 1)) / rows;
    const clampTo = (v, max) => Math.min(Math.max(Math.round(Number(v) || 1), 1), max);
    return {
      area, cols, rows, portrait: c.height > c.width * 1.05, width: c.width, height: c.height,
      cell(c1, c2 = c1, r1 = 1, r2 = r1) {
        [c1, c2] = [clampTo(c1, cols), clampTo(c2, cols)].sort((a, b) => a - b);
        [r1, r2] = [clampTo(r1, rows), clampTo(r2, rows)].sort((a, b) => a - b);
        const left = area.x + (c1 - 1) * (cw + gap), right = area.x + c2 * cw + (c2 - 1) * gap;
        const top = area.y + (r1 - 1) * (rh + gap), bottom = area.y + r2 * rh + (r2 - 1) * gap;
        return { left, right, top, bottom, w: right - left, h: bottom - top, x: (left + right) / 2, y: (top + bottom) / 2 };
      },
    };
  }

  const PLACES = {
    'top-left': ['left', 'top'], top: ['center', 'top'], 'top-right': ['right', 'top'],
    left: ['left', 'middle'], center: ['center', 'middle'], right: ['right', 'middle'],
    'bottom-left': ['left', 'bottom'], bottom: ['center', 'bottom'], 'bottom-right': ['right', 'bottom'],
  };

  /** Resolve `cell` / `place` into plain x, y, sizes (the element keeps any size it sets itself). */
  function placed(el, g) {
    let b = null, align = null;
    if (Array.isArray(el.cell) || (el.cell && typeof el.cell === 'object')) {
      const cl = Array.isArray(el.cell) ? el.cell : [...[].concat(el.cell.col ?? 1, el.cell.col ?? 1).slice(0, 2), ...[].concat(el.cell.row ?? 1, el.cell.row ?? 1).slice(0, 2)];
      b = g.cell(cl[0], cl[1] ?? cl[0], cl[2] ?? 1, cl[3] ?? cl[2] ?? 1);
    } else if (PLACES[el.place]) {
      const [h, v] = PLACES[el.place];
      const cols = { left: [1, 8], center: [1, 12], right: [5, 12] }[h];
      const rows = { top: [1, 3], middle: [5, 8], bottom: [10, 12] }[v];
      b = g.cell(cols[0], cols[1], rows[0], rows[1]);
      align = h;
    } else {
      return el;
    }
    const e = { ...el };
    if (e.type === 'text') {
      e.align = e.align ?? align ?? 'center';
      e.x = e.align === 'left' ? b.left : e.align === 'right' ? b.right : b.x;
      e.y = b.y;
      if (e.maxWidth == null) e.maxWidth = b.w;
    } else if (e.type === 'line') {
      e.x = b.left; e.y = b.y; e.x2 = b.right; e.y2 = b.y;
    } else {
      if (['rect', 'image', 'video', 'particles'].includes(e.type)) {
        e.width = e.width ?? b.w;
        e.height = e.height ?? b.h;
      }
      if (['circle', 'polygon', 'star'].includes(e.type)) e.radius = e.radius ?? Math.min(b.w, b.h) / 2;
      const w = Number(String(e.width ?? 0).endsWith('%') ? 0 : e.width ?? 0);
      e.x = align === 'left' && w ? b.left + w / 2 : align === 'right' && w ? b.right - w / 2 : b.x;
      e.y = b.y;
    }
    delete e.cell;
    delete e.place;
    return e;
  }

  /**
   * Scene templates: `"template": "quote", "text": "…", "author": "…"` becomes designed elements laid on the
   * grid (landscape and portrait), coloured by the theme tokens. The scene's own `elements` are drawn on top.
   */
  const TEMPLATES = {
    title(s, g) {
      const P = g.portrait;
      return [
        s.kicker && { type: 'text', content: s.kicker, cell: [1, 12, P ? 4 : 3, P ? 4 : 3], fontSize: 32, fontWeight: 600, letterSpacing: 10, transform: 'uppercase', color: '$primary', in: { preset: 'fade-up', delay: 0.2 } },
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 5 : 4, P ? 7 : 7], fontSize: P ? 120 : 140, fontWeight: 800, lineHeight: 1.05, in: { preset: 'mask-up', split: 'word', delay: 0.35 }, out: { preset: 'fade', duration: 0.4 } },
        { type: 'rect', cell: [1, 12, 8, 8], width: 160, height: 6, radius: 3, fill: { gradient: ['$primary', '$accent'] }, in: { preset: 'stretch', delay: 0.8 } },
        s.subtitle && { type: 'text', content: s.subtitle, cell: [2, 11, 9, 9], fontSize: P ? 40 : 42, fontWeight: 500, color: '$muted', in: { preset: 'fade', delay: 1 } },
      ];
    },
    'lower-third'(s, g) {
      const span = g.portrait ? [1, 12] : [1, 6];
      const box = g.cell(span[0], span[1], 10, 11);
      return [
        { type: 'rect', x: box.x, y: box.y, width: box.w, height: box.h, radius: 18, fill: '$bg/80', in: { preset: 'wipe', delay: 0.2 }, out: { preset: 'wipe-left', duration: 0.5 } },
        { type: 'rect', x: box.left + 4, y: box.y, width: 8, height: box.h * 0.7, radius: 4, fill: '$primary', in: { preset: 'flip-x', delay: 0.35 }, out: 'fade' },
        { type: 'text', content: s.title ?? s.name ?? '', x: box.left + 40, y: box.top + box.h * 0.36, align: 'left', maxWidth: box.w - 60, fontSize: 52, fontWeight: 800, in: { preset: 'mask-up', delay: 0.45 }, out: 'fade' },
        (s.subtitle ?? s.role) && { type: 'text', content: s.subtitle ?? s.role, x: box.left + 40, y: box.top + box.h * 0.72, align: 'left', maxWidth: box.w - 60, fontSize: 30, fontWeight: 600, color: '$primary', letterSpacing: 2, in: { preset: 'fade', delay: 0.7 }, out: 'fade' },
      ];
    },
    quote(s, g) {
      const P = g.portrait;
      return [
        { type: 'text', content: '“', cell: [1, 12, P ? 3 : 2, P ? 3 : 3], fontSize: 260, fontWeight: 800, color: '$primary/60', fontFamily: 'Georgia, serif', in: { preset: 'pop', delay: 0.1 } },
        { type: 'text', content: s.text ?? s.title ?? '', cell: [P ? 1 : 2, P ? 12 : 11, P ? 4 : 4, P ? 8 : 8], fontSize: P ? 66 : 72, fontWeight: 600, lineHeight: 1.3, in: { preset: 'fade-up', split: 'line', stagger: 0.25, delay: 0.4 } },
        s.author && { type: 'text', content: `— ${s.author}`, cell: [1, 12, P ? 10 : 10, P ? 10 : 10], fontSize: 34, fontWeight: 600, color: '$muted', letterSpacing: 2, in: { preset: 'fade', delay: 1.2 } },
      ];
    },
    list(s, g) {
      const items = (s.items || []).slice(0, 6);
      const P = g.portrait;
      // even rows below the title: the free height split by the number of items (at most 1.5 grid rows each)
      const first = P ? 4.5 : 3.5, step = Math.min(1.5, (11.5 - first) / Math.max(items.length, 1));
      return [
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 2 : 1, P ? 3 : 2], align: P ? 'center' : 'left', fontSize: P ? 92 : 96, fontWeight: 800, in: { preset: 'mask-up', split: 'word' } },
        ...items.flatMap((item, i) => {
          const full = g.cell(1, 12, 1, 12);
          const y = full.top + (full.h * (first + i * step)) / g.rows;
          const b = { left: full.left, w: full.w, y };
          return [
            { type: 'circle', x: b.left + 18, y: b.y, radius: 9, fill: '$primary', in: { preset: 'pop', delay: 0.5 + i * 0.25 } },
            { type: 'text', content: String(item), x: b.left + 52, y: b.y, align: 'left', maxWidth: b.w - 60, fontSize: P ? 50 : 54, fontWeight: 600, in: { preset: 'fade-left', delay: 0.55 + i * 0.25 } },
          ];
        }),
      ];
    },
    stat(s, g) {
      const P = g.portrait;
      const ring = g.cell(1, 12, P ? 3 : 2, P ? 8 : 9);
      const r = Math.min(ring.w, ring.h) / 2 * 0.9;
      return [
        { type: 'circle', x: ring.x, y: ring.y, radius: r, fill: 'none', stroke: '$surface', strokeWidth: 16 },
        { type: 'circle', x: ring.x, y: ring.y, radius: r, fill: 'none', stroke: { gradient: ['$primary', '$accent'], angle: 45 }, strokeWidth: 16, glow: 24,
          animation: { progress: [0, Math.min(Math.max(Number(s.progress ?? 1), 0), 1)], delay: 0.3, duration: 1.8, easing: 'easeInOutCubic' } },
        { type: 'text', x: ring.x, y: ring.y, fontSize: P ? 150 : 140, fontWeight: 800, safe: false,
          counter: { from: Number(s.from ?? 0), to: Number(s.value ?? 100), duration: 1.8, delay: 0.3, decimals: s.decimals ?? 0, prefix: s.prefix ?? '', suffix: s.suffix ?? '', separator: s.separator ?? ',', decimal: s.decimal ?? '.' },
          in: 'zoom-in' },
        s.label && { type: 'text', content: s.label, cell: [1, 12, P ? 10 : 11, P ? 10 : 11], fontSize: 40, fontWeight: 600, color: '$muted', in: { preset: 'fade', delay: 0.9 } },
      ];
    },
    split(s, g) {
      const P = g.portrait;
      const mediaRight = s.side === 'right';
      const media = P ? g.cell(1, 12, 1, 7) : mediaRight ? g.cell(7, 12, 1, 12) : g.cell(1, 6, 1, 12);
      const text = P ? [1, 12, 8, 12] : mediaRight ? [1, 6, 1, 12] : [7, 12, 1, 12];
      const t = g.cell(...text);
      const src = s.video || s.image;
      return [
        src && { type: s.video ? 'video' : 'image', src, x: media.x, y: media.y, width: media.w, height: media.h, fit: 'cover', radius: 24, loop: s.video ? true : undefined,
          in: { preset: 'zoom-out', duration: 1 } },
        { type: 'text', content: s.title ?? '', x: P ? t.x : t.left, y: t.top + t.h * (P ? 0.3 : 0.4), align: P ? 'center' : 'left', maxWidth: t.w, fontSize: P ? 84 : 88, fontWeight: 800, lineHeight: 1.08, in: { preset: 'mask-up', split: 'word', delay: 0.3 } },
        s.text && { type: 'text', content: s.text, x: P ? t.x : t.left, y: t.top + t.h * (P ? 0.68 : 0.62), align: P ? 'center' : 'left', maxWidth: t.w, fontSize: P ? 40 : 38, lineHeight: 1.45, color: '$muted', in: { preset: 'fade', delay: 0.8 } },
      ];
    },
    cta(s, g) {
      const P = g.portrait;
      return [
        { type: 'text', content: s.title ?? '', cell: [1, 12, P ? 4 : 3, P ? 6 : 6], fontSize: P ? 110 : 120, fontWeight: 800, lineHeight: 1.05, in: { preset: 'mask-up', split: 'word' } },
        s.subtitle && { type: 'text', content: s.subtitle, cell: [2, 11, 7, 7], fontSize: 40, color: '$muted', in: { preset: 'fade', delay: 0.6 } },
        s.button && { type: 'text', content: s.button, cell: [1, 12, 9, 9], fontSize: 46, fontWeight: 700, color: '$bg', box: { fill: '$primary', padding: [52, 26], radius: 999 },
          in: { preset: 'pop', delay: 0.9 }, loop: { preset: 'pulse', delay: 0.4 } },
      ];
    },
    credits(s, g) {
      const lines = [].concat(s.title ? [s.title, ''] : [], s.lines || []);
      const lh = 64;
      const h = lines.length * lh;
      return lines.map((line, i) => ({
        type: 'text', content: String(line), x: g.width / 2, fontSize: s.title && i === 0 ? 64 : 40, fontWeight: s.title && i === 0 ? 800 : 500,
        color: s.title && i === 0 ? '$text' : '$muted', safe: false,
        animation: { y: [g.height + 80 + i * lh, -h - 80 + i * lh], duration: s.duration, easing: 'linear' },
      }));
    },
    caption(s, g) {
      return [{ type: 'text', content: s.text ?? s.title ?? '', cell: [1, 12, g.portrait ? 10 : 11, g.portrait ? 10 : 11], fontSize: g.portrait ? 46 : 42, fontWeight: 600, lineHeight: 1.3,
        box: { fill: '$bg/75', padding: [28, 14], radius: 12 }, in: { preset: 'fade-up', duration: 0.4 }, out: { preset: 'fade', duration: 0.3 } }];
    },
  };

  /* ───────────────────────────── E N G I N E ───────────────────────────── */

  const ANIMATION_KEYS = new Set(['duration', 'delay', 'easing', 'spring', 'loop', 'yoyo']);

  class Engine {
    constructor(canvas) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d', { alpha: false });
      this.composition = null;
      this.theme = themeOf(null);
      this.themed = false;
      this.images = new Map();
      this.videos = new Map(); // element id → <video>
      this.buffers = [];
      this.guides = false;     // Studio preview: draw the safe area (never exported)
      this.scale = 1;          // preview quality: the canvas is drawn at scale × the composition size (export = 1)
      this.safe = null;
      this.paths = new Map();
      this.grain = [];
      this.timeline = [];
    }

    /** Load a composition: normalize it, apply theme + styles + presets, build the timeline, wait for assets. */
    async load(input) {
      this.source = normalize(input); // the document as written (sent to the server)
      const c = this.prepare(normalize(input));
      this.composition = c;
      this.canvas.width = Math.max(2, Math.round(c.width * this.scale));
      this.canvas.height = Math.max(2, Math.round(c.height * this.scale));
      MEDIA.height = c.height;

      let at = 0;
      this.timeline = c.scenes.map((scene, index) => {
        const entry = { scene, index, start: at, end: at + scene.duration };
        at += scene.duration;
        return entry;
      });

      await Promise.all([this.loadFonts(c), this.loadMedia(c)]);
      this.renderFrame(0);
      return c;
    }

    /** The render copy: theme tokens resolved, named styles merged, in/out/loop presets ready. */
    prepare(c) {
      this.themed = !!c.theme;
      this.theme = themeOf(c.theme);
      // safe area: the margin text stays inside (default on; `safe: false` turns it off)
      const portrait = c.height > c.width * 1.05;
      const safe = c.safe === false ? null : { x: portrait ? 0.07 : 0.06, y: portrait ? 0.1 : 0.08, ...(typeof c.safe === 'object' ? c.safe : {}) };
      this.safe = safe ? { x: safe.x * c.width, y: safe.y * c.height } : null;
      const styles = c.styles || {};
      c.scenes.forEach((s) => {
        const g = gridOf(c, this.safe, s.grid);
        // a template scene: its designed elements first, the scene's own elements on top
        if (s.template && TEMPLATES[s.template]) {
          const made = TEMPLATES[s.template](s, g).filter(Boolean).map((e, i) => ({ id: `${s.id}-${s.template}-${i + 1}`, start: 0, ...e }));
          s.elements = [...made, ...s.elements];
        }
        s.elements = s.elements.map((el) => {
          const names = [].concat(el.style || []);
          let e = el;
          if (names.length) e = Object.assign({}, ...names.map((n) => styles[n] || {}), el);
          if (e.animation && !Array.isArray(e.animation)) e.animation = [e.animation];
          e.animation = e.animation || [];
          e.start = Number(e.start ?? 0);
          return placed(e, g);
        });
      });
      const out = applyTokens(c, this.theme);
      out.scenes.forEach((s) => {
        s.elements.forEach((el) => {
          const fx = { in: effectOf(el.in, 'in'), out: effectOf(el.out, 'out'), loop: effectOf(el.loop, 'loop') };
          if (!fx.in && !fx.out && !fx.loop) return;
          fx.start = el.start;
          fx.end = el.duration != null ? el.start + Number(el.duration) : s.duration;
          fx.split = el.type === 'text' ? (fx.in && fx.in.split) || (fx.out && fx.out.split) || (fx.loop && fx.loop.split) : null;
          fx.mask = !!((fx.in && fx.in.def.mask) || (fx.out && fx.out.def.mask));
          el._fx = fx;
        });
      });
      return out;
    }

    /** Preview quality: 1 = full size, 0.5 = half (4× fewer pixels to draw, effects and grade included). */
    setScale(scale) {
      this.scale = Math.min(Math.max(Number(scale) || 1, 0.1), 1);
      if (!this.composition) return;
      this.canvas.width = Math.max(2, Math.round(this.composition.width * this.scale));
      this.canvas.height = Math.max(2, Math.round(this.composition.height * this.scale));
    }

    get fps() { return this.composition ? this.composition.fps : 30; }
    get duration() { return this.composition ? this.composition.duration : 0; }
    get totalFrames() { return Math.ceil(this.duration * this.fps); }

    /**
     * Fonts: `{ family, src }` files, Google Fonts by name (`fonts: ["Bebas Neue"]` or `{ google: "Inter:wght@400;800" }`),
     * the theme fonts, and every fontFamily used by a text element that is not a local font — loaded from Google Fonts
     * with the weights the composition uses. One <link> per family, so one unknown family never blocks the others.
     */
    async loadFonts(c) {
      if (!global.FontFace || !document.fonts) return;
      const families = new Map(); // family → Set of weights, or a full "Family:axis@…" spec
      const want = (family, weight) => {
        const name = String(family || '').split(',')[0].trim().replace(/^["']|["']$/g, '');
        if (!name || LOCAL_FONTS.has(name.toLowerCase())) return;
        if (!families.has(name)) families.set(name, new Set());
        if (weight) families.get(name).add(String(weight));
      };
      const specs = new Set(this.themed ? this.theme.google : []);
      const files = [];
      (c.fonts || []).forEach((f) => {
        if (f.src) return files.push(f);
        if (f.google && f.google.includes(':')) return specs.add(f.google);
        if (f.google) want(f.google);
      });
      c.scenes.forEach((s) => s.elements.forEach((e) => {
        if (e.type === 'text' && e.fontFamily) want(e.fontFamily, e.fontWeight ?? 600);
      }));
      specs.forEach((spec) => families.delete(spec.split(':')[0]));

      const link = (href) => new Promise((done) => {
        if (document.querySelector(`link[href="${href}"]`)) return done(true);
        const el = document.createElement('link');
        el.rel = 'stylesheet';
        el.href = href;
        el.onload = () => done(true);
        el.onerror = () => { el.remove(); done(false); };
        document.head.appendChild(el);
        setTimeout(() => done(false), 5000);
      });
      const enc = (v) => encodeURIComponent(v).replace(/%20/g, '+').replace(/%3A/g, ':').replace(/%40/g, '@').replace(/%3B/g, ';').replace(/%2C/g, ',');
      const css = (q) => `https://fonts.googleapis.com/css2?family=${enc(q)}&display=block`;
      const loads = [];

      const jobs = files.map(async (font) => {
        try {
          const face = new FontFace(font.family, `url(${font.src})`, font.descriptors || {});
          document.fonts.add(await face.load());
        } catch (e) {
          console.warn(`Cineva: font "${font.family}" could not load`, e);
        }
      });
      specs.forEach((spec) => jobs.push(link(css(spec)).then(() => {
        const [family, axis] = spec.split(':');
        (axis && axis.includes('@') ? axis.split('@')[1].split(';') : ['400']).forEach((w) => loads.push(document.fonts.load(`${w.split(',').pop()} 32px "${family}"`).catch(() => null)));
      })));
      families.forEach((weights, family) => jobs.push((async () => {
        const list = [...new Set(['400', ...weights])].filter((w) => /^\d{3}$/.test(w)).sort();
        // the weights asked for; when the family does not have them all, the family as it comes
        const ok = await link(css(`${family}:wght@${list.join(';')}`)) || await link(css(family));
        if (!ok) return console.warn(`Cineva: Google Fonts has no family "${family}" (or you are offline)`);
        list.forEach((w) => loads.push(document.fonts.load(`${w} 32px "${family}"`).catch(() => null)));
      })()));

      await Promise.all(jobs);
      await Promise.race([Promise.all(loads), new Promise((r) => setTimeout(r, 6000))]);
      await document.fonts.ready;
    }

    /** Images (by src) and videos (one <video> per element), through the media proxy when the server runs. */
    async loadMedia(c) {
      const images = new Set();
      const videos = [];
      c.scenes.forEach((s) => {
        s.elements.forEach((e) => {
          if (e.type === 'image' && e.src) images.add(e.src);
          if (e.type === 'video' && e.src) videos.push(e);
        });
        if (s.background && s.background.image) images.add(s.background.image);
      });
      this.videos.forEach((v) => { v.pause(); v.removeAttribute('src'); v.load(); });
      this.videos = new Map();
      const wait = (el, ok, fail, ms) => new Promise((done) => {
        const t = setTimeout(() => done(false), ms);
        el.addEventListener(ok, () => { clearTimeout(t); done(true); }, { once: true });
        el.addEventListener(fail, () => { clearTimeout(t); done(false); }, { once: true });
      });
      await Promise.all([
        ...[...images].map(async (src) => {
          if (this.images.has(src)) return;
          const img = new Image();
          img.crossOrigin = 'anonymous';
          img.src = mediaSrc(src, 'image');
          if (await wait(img, 'load', 'error', 20000)) this.images.set(src, img);
          else console.warn(`Cineva: image "${src}" could not load`);
        }),
        ...videos.map(async (e) => {
          const v = document.createElement('video');
          v.muted = true;
          v.playsInline = true;
          v.preload = 'auto';
          v.crossOrigin = 'anonymous';
          v.src = mediaSrc(e.src, 'video');
          if (await wait(v, 'loadeddata', 'error', 300000)) this.videos.set(e.id, v); // the first time, the server downloads + makes the proxy
          else console.warn(`Cineva: video "${e.src}" could not load`);
        }),
      ]);
    }

    /** The time inside the video file for an element at `local` seconds of its scene (trim, speed, loop). */
    videoTime(el, local) {
      const v = this.videos.get(el.id);
      const trim = Number(el.trim || 0);
      let t = (local - el.start) * Number(el.speed ?? 1) + trim;
      const dur = v && v.duration && Number.isFinite(v.duration) ? v.duration : 0;
      if (dur) {
        if (el.loop) {
          const span = Math.max(dur - trim, 0.05);
          t = trim + ((((t - trim) % span) + span) % span);
        }
        t = Math.min(t, dur - 0.04);
      }
      return Math.max(t, 0);
    }

    /** Video elements on screen at `time`: [element, local time] (the previous scene too during a transition). */
    visibleVideos(time) {
      if (!this.videos.size || !this.timeline.length) return [];
      const { entry, local } = this.locate(time);
      const out = [];
      const add = (scene, t) => scene.elements.forEach((el) => {
        if (el.type !== 'video' || !this.videos.has(el.id) || t < el.start) return;
        if (el.duration != null && t >= el.start + Number(el.duration)) return;
        out.push([el, t]);
      });
      add(entry.scene, local);
      const tr = entry.scene.transition;
      const prev = this.timeline[entry.index - 1];
      if (prev && tr && tr.type !== 'none' && local < tr.duration) add(prev.scene, prev.scene.duration - 1e-6);
      return out;
    }

    /** Seek every visible video to its exact frame (export, paused preview). */
    async seekVideos(time) {
      await Promise.all(this.visibleVideos(time).map(([el, local]) => {
        const v = this.videos.get(el.id);
        const target = this.videoTime(el, local);
        if (!v.paused) v.pause();
        if (Math.abs(v.currentTime - target) < 0.5 / this.fps && v.readyState >= 2) return null;
        return new Promise((done) => {
          const t = setTimeout(done, 4000);
          v.addEventListener('seeked', () => { clearTimeout(t); done(); }, { once: true });
          v.currentTime = target;
        });
      }));
    }

    /** Draw frame N exactly: videos seeked first. Use it for export and snapshots. */
    async renderExact(frame) {
      if (this.videos.size) await this.seekVideos(frame / this.fps);
      this.renderFrame(frame);
    }

    /** Real-time preview: visible videos play (re-synced when they drift), the others pause. */
    playVideos(time, playing) {
      const seen = new Set();
      if (playing) {
        for (const [el, local] of this.visibleVideos(time)) {
          const v = this.videos.get(el.id);
          seen.add(el.id);
          const target = this.videoTime(el, local);
          v.playbackRate = Number(el.speed ?? 1);
          if (Math.abs(v.currentTime - target) > 0.3) v.currentTime = target;
          if (v.paused) v.play().catch(() => {});
        }
      }
      this.videos.forEach((v, id) => { if (!seen.has(id) && !v.paused) v.pause(); });
    }

    /** Which scene plays at `time` (seconds), and the local time inside it. */
    locate(time) {
      const t = Math.min(Math.max(time, 0), Math.max(this.duration - 1e-6, 0));
      for (const entry of this.timeline) {
        if (t < entry.end) return { entry, local: t - entry.start };
      }
      const last = this.timeline[this.timeline.length - 1];
      return { entry: last, local: last ? last.scene.duration : 0 };
    }

    renderFrame(frame) {
      return this.renderTime(frame / this.fps);
    }

    /** Draw the picture at `time` seconds. */
    renderTime(time) {
      const c = this.composition;
      const ctx = this.ctx;
      if (!c) return;
      ctx.setTransform(this.scale, 0, 0, this.scale, 0, 0); // composition units → device pixels
      ctx.globalAlpha = 1;
      ctx.globalCompositeOperation = 'source-over';
      ctx.filter = 'none';
      ctx.fillStyle = c.background;
      ctx.fillRect(0, 0, c.width, c.height);
      if (!this.timeline.length) return;

      const { entry, local } = this.locate(time);
      const tr = entry.scene.transition;
      if (tr && tr.type !== 'none' && tr.duration > 0 && local < tr.duration) {
        const p = easingOf(tr.easing, 'easeInOutCubic')(local / tr.duration);
        const prev = this.timeline[entry.index - 1];
        this.transition(tr.type, p,
          () => prev && this.drawScene(prev.scene, prev.scene.duration - 1e-6),
          () => this.drawScene(entry.scene, local));
      } else {
        this.drawScene(entry.scene, local);
      }
      this.drawLens({ ...(c.lens || {}), ...(entry.scene.lens || {}) }, time);
      this.applyGrade(gradeOf(c.grade, entry.scene.grade));
      this.drawOverlay({ ...(c.overlay || {}), ...(entry.scene.overlay || {}) }, time);
      if (this.guides) this.drawGuides();
    }

    /** An offscreen canvas the size of the frame (reused). */
    buffer(i, copy = true) {
      const W = this.canvas.width, H = this.canvas.height; // device pixels (preview may be scaled down)
      let b = this.buffers[i];
      if (!b) b = this.buffers[i] = document.createElement('canvas');
      if (b.width !== W || b.height !== H) { b.width = W; b.height = H; }
      const g = b.getContext('2d');
      g.setTransform(1, 0, 0, 1, 0, 0);
      g.globalAlpha = 1;
      g.globalCompositeOperation = 'source-over';
      g.filter = 'none';
      g.clearRect(0, 0, W, H);
      if (copy) g.drawImage(this.canvas, 0, 0);
      return b;
    }

    /** Color grading over the whole frame: adjustments, color washes, lifted blacks. */
    applyGrade(g) {
      if (!g) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      const f = [];
      if (Math.abs(g.brightness - 1) > 0.001) f.push(`brightness(${g.brightness})`);
      if (Math.abs(g.contrast - 1) > 0.001) f.push(`contrast(${g.contrast})`);
      if (Math.abs(g.saturation - 1) > 0.001) f.push(`saturate(${g.saturation})`);
      if (g.hue) f.push(`hue-rotate(${g.hue}deg)`);
      if (g.sepia) f.push(`sepia(${g.sepia})`);
      if (g.grayscale) f.push(`grayscale(${g.grayscale})`);
      if (f.length) {
        const b = this.buffer(0);
        ctx.filter = f.join(' ');
        ctx.drawImage(b, 0, 0);
        ctx.filter = 'none';
      }
      for (const [color, blend, alpha] of g.washes || []) {
        if (!(alpha > 0)) continue;
        ctx.globalCompositeOperation = blend || 'soft-light';
        ctx.globalAlpha = Math.min(alpha, 1);
        ctx.fillStyle = color;
        ctx.fillRect(0, 0, W, H);
      }
      if (g.fade > 0) {
        const v = Math.round(Math.min(g.fade, 0.5) * 255);
        ctx.globalCompositeOperation = 'lighten';
        ctx.globalAlpha = 1;
        ctx.fillStyle = `rgb(${v},${v},${v})`;
        ctx.fillRect(0, 0, W, H);
      }
      ctx.restore();
    }

    /**
     * Lens effects over the frame: bloom (glow of the bright parts), aberration (red/blue fringes, px),
     * flare (a light source with an anamorphic streak) and leak (warm light leaking in from the edges).
     */
    drawLens(L, time) {
      if (!L || !Object.keys(L).length) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height, k = H / 1080;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      if (L.bloom > 0) {
        // blurred at a quarter of the size (cheap), then laid back over the frame with "screen"
        const w = Math.max(1, Math.round(W / 4)), h = Math.max(1, Math.round(H / 4));
        const small = this.bloomBuffer || (this.bloomBuffer = document.createElement('canvas'));
        if (small.width !== w || small.height !== h) { small.width = w; small.height = h; }
        const g = small.getContext('2d');
        g.clearRect(0, 0, w, h);
        g.filter = `blur(${Math.max(1, Math.round(5 * k))}px) brightness(1.25)`;
        g.drawImage(this.canvas, 0, 0, w, h);
        g.filter = 'none';
        ctx.globalCompositeOperation = 'screen';
        ctx.globalAlpha = clamp01(+L.bloom) * 0.65;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(small, 0, 0, W, H);
      }
      if (L.aberration > 0) {
        const a = Math.max(1, Number(L.aberration) * k);
        const red = this.buffer(1), blue = this.buffer(2);
        for (const [buf, color] of [[red, '#ff0000'], [blue, '#0000ff']]) {
          const g = buf.getContext('2d');
          g.globalCompositeOperation = 'multiply';
          g.fillStyle = color;
          g.fillRect(0, 0, W, H);
        }
        ctx.globalAlpha = 1;
        ctx.globalCompositeOperation = 'multiply';
        ctx.fillStyle = '#00ff00';
        ctx.fillRect(0, 0, W, H);
        ctx.globalCompositeOperation = 'lighter';
        ctx.drawImage(red, a, 0);
        ctx.drawImage(blue, -a, 0);
      }
      if (L.leak > 0) {
        const amount = clamp01(+L.leak);
        ctx.globalCompositeOperation = 'screen';
        [['#ff6a2b', 0.08, 0.22, 0.23, 0], ['#ffc46b', 0.92, 0.75, 0.19, 2.1], ['#ff3d77', 0.15, 0.9, 0.15, 4.2]].forEach(([color, fx, fy, sp, ph]) => {
          const c = parseColor(color);
          const x = W * (fx + 0.12 * Math.sin(time * sp + ph)), y = H * (fy + 0.12 * Math.cos(time * sp * 0.8 + ph));
          const r = Math.max(W, H) * (0.45 + 0.1 * Math.sin(time * 0.31 + ph));
          const g = ctx.createRadialGradient(x, y, 0, x, y, r);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 0.75 * amount]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.globalAlpha = 1;
          ctx.fillStyle = g;
          ctx.fillRect(0, 0, W, H);
        });
      }
      if (L.flare) {
        const o = typeof L.flare === 'object' ? L.flare : { amount: Number(L.flare) };
        const amount = clamp01(o.amount ?? 1);
        const px = (v, size, def) => (v == null ? def : typeof v === 'string' && v.endsWith('%') ? (parseFloat(v) / 100) * size : Number(v));
        const x = px(o.x, W, W * 0.78) + 20 * k * Math.sin(time * 0.4), y = px(o.y, H, H * 0.22) + 10 * k * Math.cos(time * 0.3);
        const c = parseColor(o.color || '#a8d8ff') || [168, 216, 255, 1];
        ctx.globalCompositeOperation = 'screen';
        ctx.globalAlpha = 1;
        const glow = ctx.createRadialGradient(x, y, 0, x, y, 260 * k);
        glow.addColorStop(0, rgba([255, 255, 255, 0.9 * amount]));
        glow.addColorStop(0.15, rgba([c[0], c[1], c[2], 0.45 * amount]));
        glow.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = glow;
        ctx.fillRect(x - 260 * k, y - 260 * k, 520 * k, 520 * k);
        const streak = ctx.createLinearGradient(0, y, W, y);
        const sx = x / W;
        streak.addColorStop(0, rgba([c[0], c[1], c[2], 0]));
        streak.addColorStop(Math.min(Math.max(sx, 0.01), 0.99), rgba([c[0], c[1], c[2], 0.55 * amount]));
        streak.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = streak;
        ctx.fillRect(0, y - 3 * k, W, 6 * k);
        // ghosts along the line through the centre
        [0.35, 0.6, 1.25, 1.55].forEach((t, i) => {
          const gx = x + (W / 2 - x) * t * 1.2, gy = y + (H / 2 - y) * t * 1.2, r = (30 + i * 22) * k;
          const g = ctx.createRadialGradient(gx, gy, 0, gx, gy, r);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 0.12 * amount]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.fillStyle = g;
          ctx.fillRect(gx - r, gy - r, 2 * r, 2 * r);
        });
      }
      ctx.restore();
    }

    /** Studio preview only: the safe area (dashed) and the centre lines. */
    drawGuides() {
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height, sc = this.scale;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.strokeStyle = 'rgba(93,166,224,.85)';
      ctx.lineWidth = Math.max(1, H / 540);
      ctx.setLineDash([12 * H / 1080, 8 * H / 1080]);
      if (this.safe) ctx.strokeRect(this.safe.x * sc, this.safe.y * sc, W - 2 * this.safe.x * sc, H - 2 * this.safe.y * sc);
      ctx.strokeStyle = 'rgba(93,166,224,.35)';
      ctx.beginPath();
      ctx.moveTo(W / 2, 0); ctx.lineTo(W / 2, H);
      ctx.moveTo(0, H / 2); ctx.lineTo(W, H / 2);
      ctx.stroke();
      ctx.restore();
    }

    /** Scene transitions: how the scene comes in over the previous one (p = 0 → 1). */
    transition(type, p, prev, next) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      const layer = (fn, setup) => { ctx.save(); setup(); fn(); ctx.restore(); };
      const slide = (dx, dy) => {
        layer(prev, () => ctx.translate(-dx * p * W, -dy * p * H));
        layer(next, () => ctx.translate(dx * (1 - p) * W, dy * (1 - p) * H));
      };
      switch (type) {
        case 'slide-left': return slide(1, 0);
        case 'slide-right': return slide(-1, 0);
        case 'slide-up': return slide(0, 1);
        case 'slide-down': return slide(0, -1);
        case 'zoom':
          prev();
          return layer(next, () => {
            const s = 1.25 - 0.25 * p;
            ctx.globalAlpha = p;
            ctx.translate(W / 2, H / 2); ctx.scale(s, s); ctx.translate(-W / 2, -H / 2);
          });
        case 'zoom-out':
          next();
          return layer(prev, () => {
            const s = 1 + 0.35 * p;
            ctx.globalAlpha = 1 - p;
            ctx.translate(W / 2, H / 2); ctx.scale(s, s); ctx.translate(-W / 2, -H / 2);
          });
        case 'wipe-left': case 'wipe-right': case 'wipe-up': case 'wipe-down': {
          prev();
          const r = {
            'wipe-right': [0, 0, W * p, H], 'wipe-left': [W * (1 - p), 0, W * p, H],
            'wipe-down': [0, 0, W, H * p], 'wipe-up': [0, H * (1 - p), W, H * p],
          }[type];
          return layer(next, () => { ctx.beginPath(); ctx.rect(...r); ctx.clip(); });
        }
        case 'circle':
          prev();
          return layer(next, () => { ctx.beginPath(); ctx.arc(W / 2, H / 2, Math.hypot(W, H) / 2 * p, 0, Math.PI * 2); ctx.clip(); });
        case 'blur':
          layer(prev, () => { ctx.filter = `blur(${p * 40 * this.scale}px)`; });
          return layer(next, () => { ctx.globalAlpha = p; ctx.filter = `blur(${(1 - p) * 40 * this.scale}px)`; });
        case 'flash': case 'dip':
          (p < 0.5 ? prev : next)();
          ctx.save();
          ctx.globalAlpha = 1 - Math.abs(2 * p - 1);
          ctx.fillStyle = type === 'flash' ? '#ffffff' : '#000000';
          ctx.fillRect(0, 0, W, H);
          return ctx.restore();
        case 'fade':
        default:
          prev();
          return layer(next, () => { ctx.globalAlpha = p; });
      }
    }

    drawScene(scene, local) {
      const ctx = this.ctx, { width: W, height: H } = this.composition;
      ctx.save();
      this.applyCamera(scene.camera, local, scene.duration);
      this.paintBackground(scene.background, W, H, local);
      for (const el of scene.elements) {
        if (local < el.start) continue;
        if (el.duration != null && local >= el.start + el.duration) continue;
        const props = this.evaluate(el, local);
        ctx.save();
        this.drawElement(el, props, local);
        ctx.restore();
      }
      ctx.restore();
    }

    /** Scene camera: zoom / pan / rotate the whole scene over its duration (Ken Burns), plus shake. */
    applyCamera(cam, local, duration) {
      if (!cam) return;
      const frame = this.composition, { width: W, height: H } = frame;
      const e = easingOf(cam.easing, 'easeInOutSine')(clamp01(local / (cam.duration ?? duration)));
      const val = (v, prop, def) => (v == null ? def : Array.isArray(v) ? Number(keyframes(prop, v, e, frame)) : Number(resolve(prop, v, frame)));
      const zoom = val(cam.zoom, 'scale', 1);
      let x = val(cam.x, 'x', 0), y = val(cam.y, 'y', 0);
      const rot = val(cam.rotation, 'rotation', 0);
      if (cam.shake) {
        const a = Number(cam.shake) * (H / 1080);
        x += a * Math.sin(local * 21.7) * Math.sin(local * 7.3 + 1.1);
        y += a * Math.sin(local * 17.3 + 2.4) * Math.sin(local * 5.1);
      }
      this.ctx.translate(W / 2 + x, H / 2 + y);
      if (rot) this.ctx.rotate((rot * Math.PI) / 180);
      this.ctx.scale(zoom, zoom);
      this.ctx.translate(-W / 2, -H / 2);
    }

    /** A CSS color, or `{ gradient: [...], angle }` / `{ radial: [...] }`, laid over the box (x, y, w, h). */
    paintOf(spec, x, y, w, h) {
      if (!spec || typeof spec === 'string') return spec;
      const ctx = this.ctx;
      const stops = (g, list) => {
        list.forEach((color, i) => g.addColorStop(i / Math.max(list.length - 1, 1), color));
        return g;
      };
      if (Array.isArray(spec.gradient) && spec.gradient.length) {
        const a = ((spec.angle ?? 90) - 90) * (Math.PI / 180);
        const cx = x + w / 2, cy = y + h / 2;
        const r = Math.abs(w * Math.cos(a)) / 2 + Math.abs(h * Math.sin(a)) / 2;
        return stops(ctx.createLinearGradient(cx - Math.cos(a) * r, cy - Math.sin(a) * r, cx + Math.cos(a) * r, cy + Math.sin(a) * r), spec.gradient);
      }
      if (Array.isArray(spec.radial) && spec.radial.length) {
        const at = spec.at || ['50%', '50%'];
        const px = (v, size) => (typeof v === 'string' && v.endsWith('%') ? (parseFloat(v) / 100) * size : Number(v));
        const cx = x + px(at[0], w), cy = y + px(at[1], h);
        const r = Math.max(w, h) * (spec.size ?? 0.75);
        return stops(ctx.createRadialGradient(cx, cy, 0, cx, cy, r), spec.radial);
      }
      return spec.color ?? '#ffffff';
    }

    paintBackground(bg, W, H, t = 0) {
      if (!bg) return;
      const ctx = this.ctx;
      if (typeof bg === 'string') {
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);
        return;
      }
      if (Array.isArray(bg.gradient) && bg.gradient.length) {
        ctx.fillStyle = this.paintOf({ gradient: bg.gradient, angle: (bg.angle ?? 180) + (bg.spin ?? 0) * t }, 0, 0, W, H);
        ctx.fillRect(0, 0, W, H);
      } else if (Array.isArray(bg.radial) && bg.radial.length) {
        ctx.fillStyle = this.paintOf(bg, 0, 0, W, H);
        ctx.fillRect(0, 0, W, H);
      } else if (bg.color || bg.base) {
        ctx.fillStyle = bg.color || bg.base;
        ctx.fillRect(0, 0, W, H);
      }
      if (Array.isArray(bg.blobs)) this.paintBlobs(bg, W, H, t);
      if (bg.image && this.images.has(bg.image)) {
        this.drawImageFit(this.images.get(bg.image), 0, 0, W, H, bg.fit || 'cover');
      }
      if (bg.grid) this.paintGrid(bg.grid, W, H, t, false);
      if (bg.dots) this.paintGrid(bg.dots, W, H, t, true);
    }

    /** Soft colour blobs drifting slowly: a moving "mesh gradient". */
    paintBlobs(bg, W, H, t) {
      const ctx = this.ctx, speed = bg.speed ?? 1, size = bg.size ?? 0.55;
      ctx.save();
      bg.blobs.forEach((color, i) => {
        const c = parseColor(color);
        if (!c) return;
        const cx = W * (0.5 + 0.38 * Math.sin(t * 0.21 * speed * (1 + i * 0.37) + i * 2.1));
        const cy = H * (0.5 + 0.36 * Math.cos(t * 0.17 * speed * (1 + i * 0.29) + i * 1.3));
        const r = Math.max(W, H) * size * (0.85 + 0.15 * Math.sin(t * 0.3 * speed + i));
        const g = ctx.createRadialGradient(cx, cy, 0, cx, cy, r);
        g.addColorStop(0, rgba([c[0], c[1], c[2], c[3] * (bg.opacity ?? 0.85)]));
        g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      });
      ctx.restore();
    }

    /** Grid lines or dots over the background; `{ size, color, width | radius, move: [dx, dy] px/s }`. */
    paintGrid(spec, W, H, t, dots) {
      const ctx = this.ctx, k = H / 1080;
      const o = typeof spec === 'object' ? spec : {};
      const size = (o.size ?? (dots ? 40 : 80)) * k;
      const move = o.move || [0, 0];
      const ox = wrap(move[0] * k * t, size), oy = wrap(move[1] * k * t, size);
      ctx.save();
      ctx.fillStyle = ctx.strokeStyle = o.color ?? 'rgba(255,255,255,0.07)';
      ctx.lineWidth = (o.width ?? 1) * k;
      ctx.beginPath();
      if (dots) {
        const r = (o.radius ?? 2) * k;
        for (let x = ox - size; x <= W + size; x += size) {
          for (let y = oy - size; y <= H + size; y += size) { ctx.moveTo(x + r, y); ctx.arc(x, y, r, 0, Math.PI * 2); }
        }
        ctx.fill();
      } else {
        for (let x = ox; x <= W; x += size) { ctx.moveTo(x, 0); ctx.lineTo(x, H); }
        for (let y = oy; y <= H; y += size) { ctx.moveTo(0, y); ctx.lineTo(W, y); }
        ctx.stroke();
      }
      ctx.restore();
    }

    /** Film look over the whole frame: vignette, grain, scanlines, tint, letterbox. */
    drawOverlay(o, time) {
      if (!o || !Object.keys(o).length) return;
      const ctx = this.ctx, W = this.canvas.width, H = this.canvas.height;
      ctx.save();
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.filter = 'none';
      if (o.tint) {
        ctx.fillStyle = o.tint;
        ctx.fillRect(0, 0, W, H);
      }
      if (o.vignette) {
        const d = Math.hypot(W, H) / 2;
        const g = ctx.createRadialGradient(W / 2, H / 2, d * 0.35, W / 2, H / 2, d);
        g.addColorStop(0, 'rgba(0,0,0,0)');
        g.addColorStop(1, `rgba(0,0,0,${clamp01(+o.vignette)})`);
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      }
      if (o.scanlines) {
        if (!this.scan) {
          this.scan = document.createElement('canvas');
          this.scan.width = 1; this.scan.height = 4;
          const s = this.scan.getContext('2d');
          s.fillStyle = '#000'; s.fillRect(0, 0, 1, 2);
        }
        ctx.globalAlpha = clamp01(+o.scanlines);
        ctx.fillStyle = ctx.createPattern(this.scan, 'repeat');
        ctx.fillRect(0, 0, W, H);
        ctx.globalAlpha = 1;
      }
      if (o.grain) {
        const tile = this.grainTile(Math.floor(time * this.fps) % 6);
        ctx.globalCompositeOperation = 'overlay';
        ctx.globalAlpha = clamp01(+o.grain);
        ctx.fillStyle = ctx.createPattern(tile, 'repeat');
        ctx.fillRect(0, 0, W, H);
        ctx.globalCompositeOperation = 'source-over';
        ctx.globalAlpha = 1;
      }
      if (o.letterbox) {
        const bar = H * Math.min(+o.letterbox, 0.4);
        ctx.fillStyle = '#000';
        ctx.fillRect(0, 0, W, bar);
        ctx.fillRect(0, H - bar, W, bar);
      }
      ctx.restore();
    }

    grainTile(i) {
      if (!this.grain[i]) {
        const tile = document.createElement('canvas');
        tile.width = tile.height = 192;
        const g = tile.getContext('2d');
        const img = g.createImageData(192, 192);
        const r = randoms(97, i);
        for (let p = 0; p < img.data.length; p += 4) {
          const v = Math.floor(r() * 255);
          img.data[p] = img.data[p + 1] = img.data[p + 2] = v;
          img.data[p + 3] = 255;
        }
        g.putImageData(img, 0, 0);
        this.grain[i] = tile;
      }
      return this.grain[i];
    }

    /** The properties of an element at `local` seconds of its scene, animations applied. */
    evaluate(el, local) {
      const frame = this.composition;
      const props = {};
      for (const key of Object.keys(el)) props[key] = resolve(key, el[key], frame);
      const driven = new Set();

      for (const anim of el.animation) {
        const duration = anim.duration ?? 1;
        let t = local - el.start - (anim.delay ?? 0);
        const started = t >= 0;
        if (anim.loop && duration > 0 && t > 0) {
          const round = Math.floor(t / duration);
          t = t % duration;
          if (anim.yoyo && round % 2 === 1) t = duration - t;
        }
        const linear = duration > 0 ? clamp01(t / duration) : 1;
        const eased = anim.easing === 'spring' ? spring(Math.max(t, 0), anim.spring) : easingOf(anim.easing)(linear);

        for (const prop of Object.keys(anim)) {
          if (ANIMATION_KEYS.has(prop) || !Array.isArray(anim[prop])) continue;
          // an animation that has not started yet does not undo one that already played
          if (!started && driven.has(prop)) continue;
          props[prop] = keyframes(prop, anim[prop], eased, frame);
          driven.add(prop);
        }
      }
      return props;
    }

    /**
     * The combined in/out/loop offsets at time t for unit i of n (a letter, word or line of a split
     * text; otherwise the whole element, i = 0 of 1). `box` gives the size for relative moves.
     */
    effectAt(fx, t, i, n, box) {
      const d = { ...IDENTITY };
      const k = this.composition.height / 1080;
      const apply = (f, e) => {
        const def = f.def;
        for (const key of TRACKS) {
          if (!def[key]) continue;
          const v = numAt(def[key], e);
          switch (key) {
            case 'opacity': case 'scale': case 'scaleX': case 'scaleY': d[key] *= v; break;
            case 'rotation': case 'blur': d[key] += v * (key === 'blur' ? k : 1); break;
            case 'dx': d.dx += def.relative ? (v / 100) * box().w : v * k * f.amount; break;
            case 'dy': d.dy += def.relative ? (v / 100) * box().h : v * k * f.amount; break;
            case 'reveal': d.reveal = Math.min(d.reveal, v); d.dir = def.dir || 'right'; break;
            case 'typed': d.typed = Math.min(d.typed, v); break;
          }
        }
      };
      let inEnd = fx.start;
      if (fx.in) {
        const f = fx.in;
        const begin = fx.start + f.delay + i * f.stagger;
        inEnd = fx.start + f.delay + f.duration + (n - 1) * f.stagger;
        apply(f, f.ease(f.duration > 0 ? clamp01((t - begin) / f.duration) : t >= begin ? 1 : 0));
      }
      if (fx.out) {
        const f = fx.out;
        const begin = fx.end - f.delay - f.duration - (n - 1 - i) * f.stagger;
        if (t >= begin) apply(f, 1 - f.ease(f.duration > 0 ? clamp01((t - begin) / f.duration) : 1));
      }
      if (fx.loop && fx.loop.duration > 0) {
        const f = fx.loop;
        const begin = inEnd + f.delay + i * f.stagger;
        if (t > begin) apply(f, f.ease(((t - begin) / f.duration) % 1));
      }
      return d;
    }

    drawElement(el, p, t) {
      const ctx = this.ctx;
      const fx = el._fx;
      const split = fx && fx.split;
      let box = null;
      const boxOf = () => box || (box = this.bounds(el, p, t) || { x: 0, y: 0, w: 0, h: 0 });
      const d = fx && !split ? this.effectAt(fx, t, 0, 1, boxOf) : IDENTITY;

      ctx.globalAlpha *= clamp01((p.opacity ?? 1) * d.opacity);
      if (ctx.globalAlpha <= 0.001) return;
      const blur = (Number(p.blur) || 0) + d.blur;
      const sc = this.scale; // filter and shadow lengths are device pixels
      if (blur > 0.05) ctx.filter = `blur(${blur * sc}px)`;
      if (p.shadow) {
        ctx.shadowColor = p.shadow.color ?? 'rgba(0,0,0,.5)';
        ctx.shadowBlur = (p.shadow.blur ?? 20) * sc;
        ctx.shadowOffsetX = (p.shadow.x ?? 0) * sc;
        ctx.shadowOffsetY = (p.shadow.y ?? 0) * sc;
      }
      if (p.glow) {
        const g = typeof p.glow === 'object' ? p.glow : { blur: Number(p.glow) };
        const own = [p.color, p.fill, p.stroke].find((v) => typeof v === 'string' && v !== 'none');
        ctx.shadowColor = g.color ?? own ?? this.theme.colors.primary;
        ctx.shadowBlur = (g.blur ?? 24) * sc;
        ctx.shadowOffsetX = ctx.shadowOffsetY = 0;
      }

      if (el.type === 'line' || el.type === 'particles') {
        if (d.dx || d.dy) ctx.translate(d.dx, d.dy);
        return el.type === 'line' ? this.drawLine(p) : this.drawParticles(p, t);
      }

      if (el.type === 'text') this.keepSafe(el, p, t);
      ctx.translate(Number(p.x ?? 0), Number(p.y ?? 0));
      if (p.rotation) ctx.rotate((p.rotation * Math.PI) / 180);
      const s = p.scale ?? 1;
      if (s !== 1 || p.scaleX != null || p.scaleY != null) ctx.scale(s * (p.scaleX ?? 1), s * (p.scaleY ?? 1));

      if (!split && (fx && fx.mask || d.reveal < 1)) this.clipBox(boxOf(), fx && fx.mask ? 1 : d.reveal, d.dir, !!(fx && fx.mask));
      this.applyDelta(d);

      switch (el.type) {
        case 'text': return this.drawText(el, p, t, d);
        case 'rect': return this.drawRect(p);
        case 'circle': return this.drawCircle(p);
        case 'polygon': return this.drawPolygon(p, false);
        case 'star': return this.drawPolygon(p, true);
        case 'path': return this.drawPath(p);
        case 'image': return this.drawImage(p);
        case 'video': return this.drawVideo(el, p);
      }
    }

    /** Move a text back inside the safe area when its box crosses the margin (not while x/y are animated). */
    keepSafe(el, p, t) {
      if (!this.safe || p.safe === false || p.anchor === 'top-left') return;
      if (el.animation.some((a) => a.x || a.y)) return;
      const { width: W, height: H } = this.composition;
      const { box } = this.textLayout(p, t);
      const s = Number(p.scale ?? 1);
      const x = Number(p.x ?? 0), y = Number(p.y ?? 0);
      const left = x + box.x * s, right = left + box.w * s, top = y + box.y * s, bottom = top + box.h * s;
      const { x: mx, y: my } = this.safe;
      if (box.w * s <= W - 2 * mx) {
        if (left < mx) p.x = x + (mx - left);
        else if (right > W - mx) p.x = x - (right - (W - mx));
      }
      if (box.h * s <= H - 2 * my) {
        if (top < my) p.y = y + (my - top);
        else if (bottom > H - my) p.y = y - (bottom - (H - my));
      }
    }

    applyDelta(d) {
      const ctx = this.ctx;
      if (d.dx || d.dy) ctx.translate(d.dx, d.dy);
      if (d.rotation) ctx.rotate((d.rotation * Math.PI) / 180);
      if (d.scale !== 1 || d.scaleX !== 1 || d.scaleY !== 1) ctx.scale(d.scale * d.scaleX, d.scale * d.scaleY);
    }

    /** Clip to a box: a mask (padded, whole box) or a wipe showing `r` of it in direction `dir`. */
    clipBox(b, r, dir, mask) {
      const ctx = this.ctx;
      let { x, y, w, h } = b;
      if (mask) { x -= w * 0.08; w *= 1.16; y -= h * 0.06; h *= 1.12; }
      const rect = { right: [x, y, w * r, h], left: [x + w * (1 - r), y, w * r, h], down: [x, y, w, h * r], up: [x, y + h * (1 - r), w, h * r] }[dir] || [x, y, w * r, h];
      ctx.beginPath();
      ctx.rect(...rect);
      ctx.clip();
    }

    /** Elements are centred on (x, y) unless anchor is "top-left". */
    box(p, w, h) {
      return p.anchor === 'top-left' ? [0, 0] : [-w / 2, -h / 2];
    }

    /** The local box of an element (after its own x/y/rotation/scale), for masks, wipes and gradients. */
    bounds(el, p, t) {
      switch (el.type) {
        case 'rect': case 'image': case 'video': {
          const img = el.type === 'image' ? this.images.get(p.src) : null;
          const v = el.type === 'video' ? this.videos.get(el.id) : null;
          const w = Number(p.width ?? (img ? img.naturalWidth : v ? v.videoWidth : 100)), h = Number(p.height ?? (img ? img.naturalHeight : v ? v.videoHeight : 100));
          const [x, y] = this.box(p, w, h);
          return { x, y, w, h };
        }
        case 'circle': case 'polygon': case 'star': {
          const r = Math.max(Number(p.radius ?? 50), 0);
          return p.anchor === 'top-left' ? { x: 0, y: 0, w: 2 * r, h: 2 * r } : { x: -r, y: -r, w: 2 * r, h: 2 * r };
        }
        case 'text': return this.textLayout(p, t).box;
        case 'path': {
          const g = this.pathGeometry(p);
          return g ? { x: g.ox, y: g.oy, w: g.w, h: g.h } : null;
        }
        default: return null;
      }
    }

    /* ── text ── */

    textOf(p, t) {
      const c = p.counter;
      if (!c || typeof c !== 'object') return String(p.content ?? '');
      const pr = clamp01((t - (p.start ?? 0) - (c.delay ?? 0)) / (c.duration ?? 1.5));
      const from = Number(c.from ?? 0), to = Number(c.to ?? 100);
      const value = from + (to - from) * easingOf(c.easing, 'easeOutCubic')(pr);
      const decimals = Math.max(0, Math.min(6, c.decimals ?? 0));
      const [int, frac] = Math.abs(value).toFixed(decimals).split('.');
      const grouped = int.replace(/\B(?=(\d{3})+(?!\d))/g, c.separator ?? ',');
      return `${c.prefix ?? ''}${value < 0 ? '-' : ''}${grouped}${frac ? (c.decimal ?? '.') + frac : ''}${c.suffix ?? ''}`;
    }

    /** Set the font and lay the text out: lines, line height, start x of each line and the box. */
    textLayout(p, t) {
      const ctx = this.ctx;
      let size = Number(p.fontSize ?? 64);
      const weight = p.fontWeight ?? 600;
      const family = p.fontFamily ?? (this.themed ? (Number(weight) >= 700 ? this.theme.fonts.display : this.theme.fonts.body) : SYSTEM_FONT);
      const setFont = () => {
        ctx.font = `${p.fontStyle ?? 'normal'} ${weight} ${size}px ${family}`;
        if ('letterSpacing' in ctx) ctx.letterSpacing = `${(p.letterSpacing ?? 0) * (size / Number(p.fontSize ?? 64))}px`;
      };
      setFont();
      ctx.textAlign = 'left';
      ctx.textBaseline = 'middle';
      let text = this.textOf(p, t);
      if (p.transform === 'uppercase') text = text.toUpperCase();
      if (p.transform === 'lowercase') text = text.toLowerCase();
      // inside the safe area a text wraps at its width, and shrinks when one word is still too wide
      const safeWidth = this.safe && p.safe !== false ? this.composition.width - 2 * this.safe.x : null;
      const maxWidth = p.maxWidth ? Math.min(Number(p.maxWidth), safeWidth ?? Infinity) : safeWidth;
      const measure = () => this.wrap(text, maxWidth).map((line) => ({ text: line, width: ctx.measureText(line).width }));
      let lines = measure();
      const widest = Math.max(0, ...lines.map((l) => l.width));
      if (maxWidth && widest > maxWidth * 1.001) {
        size = Math.max(8, size * (maxWidth / widest));
        setFont();
        lines = measure();
      }
      const lh = size * (p.lineHeight ?? 1.2);
      const top = p.anchor === 'top-left' ? lh / 2 : -((lines.length - 1) * lh) / 2;
      const align = p.align ?? 'center';
      const startOf = (w) => (align === 'center' ? -w / 2 : align === 'right' ? -w : 0);
      lines.forEach((l, i) => { l.x = startOf(l.width); l.y = top + i * lh; });
      const maxW = Math.max(0, ...lines.map((l) => l.width));
      const box = { x: startOf(maxW), y: top - lh / 2, w: maxW, h: lines.length * lh };
      return { lines, lh, size, box };
    }

    drawText(el, p, t, d) {
      const ctx = this.ctx;
      const L = this.textLayout(p, t);
      const fx = el._fx;
      const { box } = L;

      if (p.box) {
        const b = typeof p.box === 'object' ? p.box : { fill: p.box };
        const pad = [].concat(b.padding ?? [L.size * 0.45, L.size * 0.22]);
        const px = Number(pad[0]), py = Number(pad[1] ?? pad[0]);
        const bx = box.x - px, by = box.y - py, bw = box.w + 2 * px, bh = box.h + 2 * py;
        ctx.save();
        ctx.beginPath();
        if (ctx.roundRect) ctx.roundRect(bx, by, bw, bh, Number(b.radius ?? Math.min(bh / 2, L.size * 0.3)));
        else ctx.rect(bx, by, bw, bh);
        ctx.fillStyle = this.paintOf(b.fill ?? this.theme.colors.surface, bx, by, bw, bh);
        ctx.fill();
        if (b.stroke) { ctx.shadowColor = 'transparent'; ctx.lineWidth = Number(b.strokeWidth ?? 2); ctx.strokeStyle = b.stroke; ctx.stroke(); }
        ctx.restore();
      }

      const color = p.color ?? (this.themed ? this.theme.colors.text : '#ffffff');
      const paint = (ox = 0, oy = 0) => this.paintOf(color, box.x - ox, box.y - oy, box.w, box.h);
      const ink = (str, x, y) => {
        if (p.stroke) {
          ctx.save();
          ctx.shadowColor = 'transparent';
          ctx.lineWidth = Number(p.strokeWidth ?? 2);
          ctx.strokeStyle = p.stroke;
          ctx.lineJoin = 'round';
          ctx.strokeText(str, x, y);
          ctx.restore();
        }
        if (p.fill !== 'none') ctx.fillText(str, x, y);
      };

      if (!fx || !fx.split) {
        ctx.fillStyle = paint();
        const total = L.lines.reduce((sum, l) => sum + [...l.text].length, 0);
        let left = d.typed < 1 ? Math.floor(total * d.typed) : Infinity;
        let caret = null;
        for (const l of L.lines) {
          if (left <= 0) break;
          const chars = [...l.text];
          const shown = left >= chars.length ? l.text : chars.slice(0, left).join('');
          left -= chars.length;
          ink(shown, l.x, l.y);
          caret = { x: l.x + ctx.measureText(shown).width, y: l.y };
        }
        if (d.typed < 1 && d.typed > 0 && caret) {
          ctx.fillRect(caret.x + L.size * 0.06, caret.y - L.size * 0.45, Math.max(2, L.size * 0.07), L.size * 0.9);
        }
        return;
      }

      // split text: every letter / word / line gets its own in/out/loop, with a stagger
      const units = [];
      L.lines.forEach((l) => {
        if (fx.split === 'line') return units.push({ text: l.text, x: l.x, y: l.y, w: l.width });
        const re = fx.split === 'word' ? /\S+/gu : /\S/gu;
        let m;
        while ((m = re.exec(l.text))) {
          units.push({ text: m[0], x: l.x + ctx.measureText(l.text.slice(0, m.index)).width, y: l.y, w: ctx.measureText(m[0]).width });
        }
      });
      const n = units.length;
      const base = ctx.globalAlpha;
      units.forEach((u, i) => {
        const ub = { x: u.x, y: u.y - L.lh / 2, w: u.w, h: L.lh };
        const ud = this.effectAt(fx, t, i, n, () => ub);
        if (ud.opacity <= 0.001 || ud.typed <= 0) return;
        ctx.save();
        ctx.globalAlpha = base * clamp01(ud.opacity);
        if (ud.blur > 0.05) ctx.filter = `blur(${((Number(p.blur) || 0) + ud.blur) * this.scale}px)`;
        if (fx.mask || ud.reveal < 1) this.clipBox(ub, fx.mask ? 1 : ud.reveal, ud.dir, fx.mask);
        const cx = u.x + u.w / 2;
        ctx.translate(cx, u.y);
        this.applyDelta(ud);
        ctx.fillStyle = paint(cx, u.y);
        ink(u.text, -u.w / 2, 0);
        ctx.restore();
      });
    }

    wrap(text, maxWidth) {
      const out = [];
      for (const paragraph of text.split('\n')) {
        if (!maxWidth) { out.push(paragraph); continue; }
        let line = '';
        for (const word of paragraph.split(' ')) {
          const test = line ? `${line} ${word}` : word;
          if (this.ctx.measureText(test).width > maxWidth && line) {
            out.push(line);
            line = word;
          } else {
            line = test;
          }
        }
        out.push(line);
      }
      return out;
    }

    /* ── shapes ── */

    drawRect(p) {
      const ctx = this.ctx;
      const w = Number(p.width ?? 100), h = Number(p.height ?? 100);
      const [x, y] = this.box(p, w, h);
      ctx.beginPath();
      if (p.radius && ctx.roundRect) ctx.roundRect(x, y, w, h, Number(p.radius));
      else ctx.rect(x, y, w, h);
      this.paint(p, '#ffffff', { x, y, w, h });
    }

    drawCircle(p) {
      const ctx = this.ctx;
      const r = Math.max(Number(p.radius ?? 50), 0);
      const c = p.anchor === 'top-left' ? r : 0;
      ctx.beginPath();
      const sweep = clamp01(p.progress ?? 1) * Math.PI * 2;
      ctx.arc(c, c, r, -Math.PI / 2, -Math.PI / 2 + sweep);
      if (sweep < Math.PI * 2 && p.fill && p.fill !== 'none') { ctx.lineTo(c, c); ctx.closePath(); }
      this.paint(p, '#ffffff', { x: c - r, y: c - r, w: 2 * r, h: 2 * r });
    }

    /** Regular polygon (`sides`) or star (`points`, `innerRadius`), pointing up. */
    drawPolygon(p, star) {
      const ctx = this.ctx;
      const r = Math.max(Number(p.radius ?? 50), 0);
      const c = p.anchor === 'top-left' ? r : 0;
      const count = star ? Math.max(2, Math.round(p.points ?? 5)) * 2 : Math.max(3, Math.round(p.sides ?? 6));
      const inner = Number(p.innerRadius ?? r * 0.45);
      ctx.beginPath();
      for (let i = 0; i < count; i++) {
        const a = -Math.PI / 2 + (i / count) * Math.PI * 2;
        const rr = star && i % 2 ? inner : r;
        ctx[i ? 'lineTo' : 'moveTo'](c + Math.cos(a) * rr, c + Math.sin(a) * rr);
      }
      ctx.closePath();
      ctx.lineJoin = 'round';
      this.paint(p, '#ffffff', { x: c - r, y: c - r, w: 2 * r, h: 2 * r });
    }

    /** SVG path data: bounding box and length (measured once with a hidden <svg>). */
    pathInfo(d) {
      if (this.paths.has(d)) return this.paths.get(d);
      let info = null;
      try {
        const NS = 'http://www.w3.org/2000/svg';
        if (!this.svg) {
          this.svg = document.createElementNS(NS, 'svg');
          this.svg.setAttribute('style', 'position:absolute;width:0;height:0;overflow:hidden;visibility:hidden');
          document.body.appendChild(this.svg);
        }
        const el = document.createElementNS(NS, 'path');
        el.setAttribute('d', d);
        this.svg.appendChild(el);
        const b = el.getBBox();
        info = { path: new Path2D(d), x: b.x, y: b.y, w: b.width || 1, h: b.height || 1, length: el.getTotalLength() };
        el.remove();
      } catch (e) {
        console.warn('Cineva: path could not be read', e);
      }
      this.paths.set(d, info);
      return info;
    }

    /** Scale + offset of a path so it fits width/height and is centred (or top-left). */
    pathGeometry(p) {
      const info = p.d ? this.pathInfo(String(p.d)) : null;
      if (!info) return null;
      const sx = p.width != null ? Number(p.width) / info.w : p.height != null ? Number(p.height) / info.h : 1;
      const sy = p.height != null ? Number(p.height) / info.h : sx;
      const w = info.w * sx, h = info.h * sy;
      const [ox, oy] = this.box(p, w, h);
      return { info, sx, sy, w, h, ox, oy };
    }

    drawPath(p) {
      const g = this.pathGeometry(p);
      if (!g) return;
      const ctx = this.ctx, { info, sx, sy } = g;
      ctx.translate(g.ox, g.oy);
      ctx.scale(sx, sy);
      ctx.translate(-info.x, -info.y);
      const fill = p.fill ?? (p.stroke ? 'none' : '#ffffff');
      if (fill !== 'none') {
        ctx.fillStyle = this.paintOf(fill, info.x, info.y, info.w, info.h);
        ctx.fill(info.path);
      }
      if (p.stroke) {
        const progress = clamp01(p.progress ?? 1);
        ctx.shadowColor = p.glow ? ctx.shadowColor : 'transparent';
        ctx.lineWidth = Number(p.strokeWidth ?? 4) / ((sx + sy) / 2);
        ctx.lineCap = p.lineCap ?? 'round';
        ctx.lineJoin = 'round';
        if (progress < 1) ctx.setLineDash([info.length * progress, info.length + 1]);
        ctx.strokeStyle = this.paintOf(p.stroke, info.x, info.y, info.w, info.h);
        if (progress > 0) ctx.stroke(info.path);
      }
    }

    drawLine(p) {
      const ctx = this.ctx;
      const x1 = Number(p.x ?? 0), y1 = Number(p.y ?? 0);
      const progress = clamp01(p.progress ?? 1);
      const x2 = x1 + (Number(p.x2 ?? x1) - x1) * progress;
      const y2 = y1 + (Number(p.y2 ?? y1) - y1) * progress;
      ctx.beginPath();
      ctx.moveTo(x1, y1);
      ctx.lineTo(x2, y2);
      ctx.lineCap = p.lineCap ?? 'round';
      ctx.lineWidth = Number(p.strokeWidth ?? 4);
      ctx.strokeStyle = this.paintOf(p.stroke ?? '#ffffff', Math.min(x1, x2), Math.min(y1, y2), Math.abs(x2 - x1) || 1, Math.abs(y2 - y1) || 1);
      ctx.stroke();
    }

    /**
     * Particles, deterministic (seeded): modes float (drift up), snow (fall), sparkle (twinkle in place),
     * bokeh (big soft lights), stars (still, twinkling). Region = width × height around (x, y), else the frame.
     */
    drawParticles(p, t) {
      const ctx = this.ctx, { width: W, height: H } = this.composition, k = H / 1080;
      const rw = p.width != null ? Number(p.width) : W, rh = p.height != null ? Number(p.height) : H;
      const rx = p.width != null ? Number(p.x ?? W / 2) - rw / 2 : 0, ry = p.height != null ? Number(p.y ?? H / 2) - rh / 2 : 0;
      const mode = p.mode ?? 'float';
      const count = Math.min(Math.max(Math.round(p.count ?? (mode === 'bokeh' ? 18 : 70)), 0), 2000);
      const colors = [].concat(p.colors ?? p.fill ?? p.color ?? (this.themed ? this.theme.colors.text : '#ffffff'));
      const size = [].concat(p.size ?? (mode === 'bokeh' ? [40, 120] : mode === 'stars' ? [1, 3] : [2, 6]));
      const smin = Number(size[0]), smax = Number(size[1] ?? size[0]);
      const speed = Number(p.speed ?? (mode === 'bokeh' ? 20 : mode === 'snow' ? 60 : 40)) * k;
      const seed = Math.round(p.seed ?? 7);
      ctx.globalCompositeOperation = p.blend ?? (mode === 'sparkle' || mode === 'bokeh' ? 'lighter' : 'source-over');
      const base = ctx.globalAlpha;
      ctx.save();
      ctx.beginPath();
      ctx.rect(rx, ry, rw, rh);
      ctx.clip();
      for (let i = 0; i < count; i++) {
        const r = randoms(seed, i);
        const bx = r(), by = r(), bs = r(), ph = r() * Math.PI * 2, sf = 0.5 + r(), ci = Math.floor(r() * colors.length);
        const s = (smin + (smax - smin) * bs) * k;
        let x, y, a;
        switch (mode) {
          case 'snow':
            y = wrap(by * (rh + 2 * s) + t * speed * sf, rh + 2 * s) - s;
            x = bx * rw + Math.sin(t * 0.8 * sf + ph) * 22 * k;
            a = 0.45 + 0.55 * bs;
            break;
          case 'sparkle': case 'stars':
            x = bx * rw; y = by * rh;
            a = mode === 'stars' ? 0.35 + 0.65 * Math.abs(Math.sin(t * sf * 1.4 + ph)) : Math.pow(Math.max(0, Math.sin(t * (1.2 + sf * 2) + ph)), 4);
            break;
          case 'bokeh':
            x = wrap(bx * rw + Math.sin(t * 0.25 * sf + ph) * 70 * k + t * speed * (sf - 1), rw + 2 * s) - s;
            y = wrap(by * (rh + 2 * s) - t * speed * 0.6 * sf, rh + 2 * s) - s;
            a = 0.1 + 0.22 * bs;
            break;
          default: // float
            y = wrap(by * (rh + 2 * s) - t * speed * sf, rh + 2 * s) - s;
            x = bx * rw + Math.sin(t * 0.6 * sf + ph) * 26 * k;
            a = 0.3 + 0.6 * (0.5 + 0.5 * Math.sin(t * 1.3 * sf + ph));
        }
        if (a <= 0.003) continue;
        x += rx; y += ry;
        ctx.globalAlpha = base * a * (p.particleOpacity ?? 1);
        const color = colors[ci];
        if (mode === 'bokeh') {
          const c = parseColor(color) || [255, 255, 255, 1];
          const g = ctx.createRadialGradient(x, y, 0, x, y, s);
          g.addColorStop(0, rgba([c[0], c[1], c[2], 1]));
          g.addColorStop(0.55, rgba([c[0], c[1], c[2], 0.6]));
          g.addColorStop(1, rgba([c[0], c[1], c[2], 0]));
          ctx.fillStyle = g;
        } else {
          ctx.fillStyle = color;
        }
        ctx.beginPath();
        if (mode === 'sparkle') {
          const L = s * 2.2;
          ctx.moveTo(x, y - L); ctx.quadraticCurveTo(x, y, x + L, y); ctx.quadraticCurveTo(x, y, x, y + L);
          ctx.quadraticCurveTo(x, y, x - L, y); ctx.quadraticCurveTo(x, y, x, y - L);
        } else {
          ctx.arc(x, y, s, 0, Math.PI * 2);
        }
        ctx.fill();
      }
      ctx.restore();
    }

    drawImage(p) {
      const img = this.images.get(p.src);
      const w = Number(p.width ?? (img ? img.naturalWidth : 100));
      const h = Number(p.height ?? (img ? img.naturalHeight : 100));
      const [x, y] = this.box(p, w, h);
      const ctx = this.ctx;
      if (p.radius && ctx.roundRect) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, Number(p.radius));
        ctx.clip();
      }
      if (!img) {
        ctx.fillStyle = 'rgba(255,255,255,.08)';
        ctx.fillRect(x, y, w, h);
        return;
      }
      this.drawImageFit(img, x, y, w, h, p.fit || 'cover');
    }

    drawVideo(el, p) {
      const v = this.videos.get(el.id);
      const w = Number(p.width ?? (v ? v.videoWidth : this.composition.width));
      const h = Number(p.height ?? (v ? v.videoHeight : this.composition.height));
      const [x, y] = this.box(p, w, h);
      const ctx = this.ctx;
      if (p.radius && ctx.roundRect) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, Number(p.radius));
        ctx.clip();
      }
      if (!v || v.readyState < 2) {
        ctx.fillStyle = 'rgba(255,255,255,.06)';
        ctx.fillRect(x, y, w, h);
        return;
      }
      this.drawImageFit(v, x, y, w, h, p.fit || 'cover');
    }

    drawImageFit(img, x, y, w, h, fit) {
      const iw = img.naturalWidth || img.videoWidth, ih = img.naturalHeight || img.videoHeight;
      if (fit === 'fill' || !iw || !ih) return this.ctx.drawImage(img, x, y, w, h);
      const scale = fit === 'contain' ? Math.min(w / iw, h / ih) : Math.max(w / iw, h / ih);
      const dw = iw * scale, dh = ih * scale;
      this.ctx.save();
      this.ctx.beginPath();
      this.ctx.rect(x, y, w, h);
      this.ctx.clip();
      this.ctx.drawImage(img, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
      this.ctx.restore();
    }

    /** Fill and stroke the current path; fill / stroke may be gradients laid over `b`. */
    paint(p, fallback, b) {
      const ctx = this.ctx;
      if (p.fill !== 'none') {
        ctx.fillStyle = this.paintOf(p.fill ?? (this.themed ? this.theme.colors.primary : fallback), b.x, b.y, b.w, b.h);
        ctx.fill();
      }
      if (p.stroke) {
        if (!p.glow) ctx.shadowColor = 'transparent';
        ctx.lineWidth = Number(p.strokeWidth ?? 2);
        ctx.strokeStyle = this.paintOf(p.stroke, b.x, b.y, b.w, b.h);
        ctx.stroke();
      }
    }
  }

  /* ───────────────────────────── P L A Y E R ───────────────────────────── */

  /** Real-time playback of an Engine, with the audio tracks played alongside. */
  class Player {
    constructor(engine) {
      this.engine = engine;
      this.frame = 0;
      this.playing = false;
      this.loop = true;
      this.listeners = new Set();
      this.audio = [];
      this.raf = null;
    }

    onFrame(fn) { this.listeners.add(fn); return () => this.listeners.delete(fn); }

    emit() { this.listeners.forEach((fn) => fn(this.frame, this)); }

    /** Prepare the audio elements of the loaded composition (preview only; export mixes with FFmpeg). */
    prepareAudio() {
      this.audio.forEach(({ el }) => el.pause());
      const c = this.engine.composition;
      this.spoken = new Set();
      this.spans = c ? narrationSpans(c) : [];
      this.audio = (c ? audioTracks(c) : []).map((track) => {
        const el = new Audio(mediaSrc(track.src, 'audio'));
        el.preload = 'auto';
        el.loop = !!track.loop;
        el.volume = clamp01(track.volume ?? 1);
        return { track, el };
      });
    }

    /** Scenes with narration text but no voice file yet: speak it live with the browser voice (preview only). */
    liveNarration(time, play) {
      if (!play || !global.speechSynthesis || !this.engine.composition) return;
      const { entry, local } = this.engine.locate(time);
      const n = entry && entry.scene.narration;
      if (!n || n.src || !String(n.text || '').trim() || this.spoken.has(entry.index)) return;
      const v = voiceOf(n, this.engine.composition.narrator);
      if (local >= v.delay && local < v.delay + 0.5) {
        this.spoken.add(entry.index);
        Narrator.speak(v).catch(() => {});
      }
    }

    syncAudio(time, play) {
      this.liveNarration(time, play);
      for (const { track, el } of this.audio) {
        let at = time - track.start + (track.trim ?? 0);
        if (track.loop && el.duration > 0) at %= el.duration;
        if (play && at >= 0 && (Number.isNaN(el.duration) || at < el.duration)) {
          el.volume = clamp01(this.levelAt(track, time));
          if (Math.abs(el.currentTime - at) > 0.25) el.currentTime = at;
          if (el.paused) el.play().catch(() => {});
        } else if (!el.paused) {
          el.pause();
        }
      }
      if (!play) Narrator.stop();
    }

    /** Track volume at a time: fades and ducking under the narration. */
    levelAt(track, time) {
      const total = this.engine.duration;
      let v = track.volume ?? 1;
      if (track.fadeIn) v *= clamp01((time - track.start) / track.fadeIn);
      if (track.fadeOut) v *= clamp01((total - time) / track.fadeOut);
      if (track.duck != null && track.duck < 1) v *= duckAt(time, this.spans || [], Number(track.duck));
      return v;
    }

    seek(frame) {
      const total = this.engine.totalFrames;
      this.frame = Math.min(Math.max(Math.round(frame), 0), Math.max(total - 1, 0));
      this.engine.renderFrame(this.frame);
      if (!this.playing && this.engine.videos.size) {
        const at = this.frame;
        this.engine.renderExact(at).then(() => { if (!this.playing && this.frame === at) this.emit(); });
      }
      this.spoken = new Set();
      Narrator.stop();
      if (this.playing) {
        this.origin = performance.now() - (this.frame / this.engine.fps) * 1000;
        this.syncAudio(this.frame / this.engine.fps, true);
      }
      this.emit();
    }

    play() {
      if (this.playing || !this.engine.composition) return;
      if (this.frame >= this.engine.totalFrames - 1) this.frame = 0;
      this.playing = true;
      this.origin = performance.now() - (this.frame / this.engine.fps) * 1000;
      const tick = (now) => {
        if (!this.playing) return;
        const time = (now - this.origin) / 1000;
        let frame = Math.floor(time * this.engine.fps);
        if (frame >= this.engine.totalFrames) {
          if (!this.loop) {
            this.frame = this.engine.totalFrames - 1;
            this.engine.renderFrame(this.frame);
            this.pause();
            return;
          }
          this.origin = now;
          frame = 0;
          this.audio.forEach(({ el }) => { el.currentTime = 0; });
          this.spoken = new Set();
          Narrator.stop();
        }
        this.engine.playVideos(frame / this.engine.fps, true);
        if (frame !== this.frame) {
          this.frame = frame;
          this.engine.renderFrame(frame);
          this.emit();
        }
        this.syncAudio(frame / this.engine.fps, true);
        this.raf = requestAnimationFrame(tick);
      };
      this.raf = requestAnimationFrame(tick);
      this.emit();
    }

    pause() {
      this.playing = false;
      cancelAnimationFrame(this.raf);
      this.syncAudio(0, false);
      this.engine.playVideos(0, false);
      if (this.engine.videos.size) this.engine.renderExact(this.frame);
      this.emit();
    }

    toggle() { this.playing ? this.pause() : this.play(); }
  }

  /* ─────────────────────────── E X P O R T E R ─────────────────────────── */

  const blobToDataURL = (blob) => new Promise((done, fail) => {
    const reader = new FileReader();
    reader.onload = () => done(reader.result);
    reader.onerror = fail;
    reader.readAsDataURL(blob);
  });

  const canvasBlob = (canvas, type = 'image/png', quality) =>
    new Promise((done) => canvas.toBlob(done, type, quality));

  async function api(base, route, body, method = 'POST') {
    const res = await fetch(`${base}api/${route}`, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: body ? JSON.stringify(body) : undefined,
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || json.error) {
      throw new Error((json.error && (json.error.message || JSON.stringify(json.error))) || `HTTP ${res.status}`);
    }
    return json.data;
  }

  /** Export never shows the Studio guides. */
  async function withoutGuides(engine, run) {
    const guides = engine.guides, scale = engine.scale;
    engine.guides = false;
    engine.setScale(1); // export is always full size
    engine.playVideos(0, false);
    try { return await run(); } finally { engine.guides = guides; engine.setScale(scale); }
  }

  const Exporter = {
    /**
     * Deterministic export: draw every frame, send it to the render API, let FFmpeg encode.
     * onProgress({ phase, frame, total, ratio })
     */
    async server(engine, options = {}) {
      return withoutGuides(engine, () => this.serverRun(engine, options));
    },

    async serverRun(engine, { format = 'mp4', base = '', onProgress = () => {}, signal, concurrency = 3 } = {}) {
      const total = engine.totalFrames;
      onProgress({ phase: 'start', frame: 0, total, ratio: 0 });
      const job = await api(base, 'render/start', { composition: engine.source || engine.composition, format });

      // one frame: upload as raw PNG bytes, retried — a lost frame must never pass silently
      const upload = async (frame, blob) => {
        for (let attempt = 1; ; attempt++) {
          try {
            const res = await fetch(`${base}api/render/frame?job=${encodeURIComponent(job.job)}&index=${frame}`, {
              method: 'POST', headers: { 'Content-Type': blob.type || 'image/png' }, body: blob, signal,
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || json.error || !(json.data && json.data.saved)) throw new Error((json.error && json.error.message) || `HTTP ${res.status}`);
            return;
          } catch (e) {
            if (e.name === 'AbortError' || attempt >= 4) throw new Error(`Frame ${frame} could not be sent: ${e.message}`);
            await sleep(400 * attempt);
          }
        }
      };

      const inflight = new Set();
      let sent = 0, failure = null;
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) throw new DOMException('Export cancelled', 'AbortError');
        if (failure) throw failure;
        await engine.renderExact(frame);
        const blob = await canvasBlob(engine.canvas, 'image/png'); // the bitmap is copied now
        const task = upload(frame, blob).then(() => {
          sent++;
          onProgress({ phase: 'frames', frame: sent, total, ratio: (sent / total) * 0.9 });
        }, (e) => { failure = failure || e; });
        inflight.add(task);
        task.finally(() => inflight.delete(task));
        if (inflight.size >= concurrency) await Promise.race(inflight);
      }
      await Promise.all(inflight);
      if (failure) throw failure;

      onProgress({ phase: 'encode', frame: total, total, ratio: 0.92 });
      const done = await api(base, 'render/finish', { job: job.job, format });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { ...done, url: `${base}${done.url}` };
    },

    /**
     * Browser-only export (no server): records the canvas in real time with MediaRecorder,
     * with the music and narration mixed in through Web Audio. WebM (VP9/VP8 + Opus).
     * Faithful timing needs the tab to stay in the foreground.
     */
    async browser(engine, options = {}) {
      return withoutGuides(engine, () => this.browserRun(engine, options));
    },

    async browserRun(engine, { onProgress = () => {}, signal, bitrate = 12_000_000 } = {}) {
      if (!global.MediaRecorder || !engine.canvas.captureStream) throw new Error('MediaRecorder is not supported in this browser');
      const c = engine.composition;
      const fps = engine.fps, total = engine.totalFrames, duration = engine.duration;
      const stream = engine.canvas.captureStream(0);
      const track = stream.getVideoTracks()[0];

      // audio: decode every track, play it into a MediaStream that is recorded with the canvas
      const tracks = audioTracks(c);
      let ac = null, sources = [];
      if (tracks.length && (global.AudioContext || global.webkitAudioContext)) {
        onProgress({ phase: 'audio', frame: 0, total, ratio: 0 });
        ac = new (global.AudioContext || global.webkitAudioContext)();
        await ac.resume();
        const dest = ac.createMediaStreamDestination();
        const buffers = await Promise.all(tracks.map(async (t) => {
          try { return await ac.decodeAudioData(await (await fetch(mediaSrc(t.src, 'audio'))).arrayBuffer()); } catch (e) {
            console.warn(`Cineva: audio "${t.src}" could not load`, e);
            return null;
          }
        }));
        dest.stream.getAudioTracks().forEach((a) => stream.addTrack(a));
        sources = tracks.map((t, i) => ({ t, buffer: buffers[i], dest })).filter((x) => x.buffer);
      }

      const types = ac
        ? ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm']
        : ['video/webm;codecs=vp9', 'video/webm;codecs=vp8', 'video/webm'];
      const mime = types.find((m) => MediaRecorder.isTypeSupported(m));
      const recorder = new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: bitrate, audioBitsPerSecond: 160_000 });
      const chunks = [];
      recorder.ondataavailable = (e) => e.data.size && chunks.push(e.data);
      const stopped = new Promise((done) => { recorder.onstop = done; });

      await engine.renderExact(0);
      recorder.start();
      const origin = performance.now();
      if (ac) {
        const t0 = ac.currentTime;
        const spans = narrationSpans(c);
        for (const { t, buffer, dest } of sources) {
          const src = ac.createBufferSource();
          src.buffer = buffer;
          src.loop = !!t.loop;
          const gain = ac.createGain();
          // volume curve sampled every 50 ms: fades + ducking, the same as the preview and FFmpeg
          const steps = Math.ceil(duration / 0.05) + 1;
          const curve = new Float32Array(steps);
          const level = Player.prototype.levelAt.bind({ engine, spans });
          for (let i = 0; i < steps; i++) curve[i] = Math.max(0, level(t, Math.max(i * 0.05, t.start)));
          gain.gain.setValueCurveAtTime(curve, t0, duration);
          src.connect(gain).connect(dest);
          src.start(t0 + (t.start ?? 0), t.trim ?? 0);
          src.stop(t0 + duration);
        }
      }
      for (let frame = 0; frame < total; frame++) {
        if (signal && signal.aborted) { recorder.stop(); if (ac) ac.close(); throw new DOMException('Export cancelled', 'AbortError'); }
        await engine.renderExact(frame);
        track.requestFrame ? track.requestFrame() : null;
        onProgress({ phase: 'frames', frame: frame + 1, total, ratio: (frame + 1) / total });
        const wait = origin + ((frame + 1) * 1000) / fps - performance.now();
        if (wait > 0) await new Promise((r) => setTimeout(r, wait));
      }
      recorder.stop();
      await stopped;
      if (ac) ac.close();
      const blob = new Blob(chunks, { type: 'video/webm' });
      onProgress({ phase: 'done', frame: total, total, ratio: 1 });
      return { blob, url: URL.createObjectURL(blob), bytes: blob.size, format: 'webm', audio: sources.length };
    },

    /** One frame as a PNG blob. */
    async snapshot(engine, frame) {
      return withoutGuides(engine, async () => {
        await engine.renderExact(frame);
        return canvasBlob(engine.canvas, 'image/png');
      });
    },
  };

  /* ───────────────────────────── P U B L I C ───────────────────────────── */

  const Cineva = {
    version: '0.1.0',
    schema: SCHEMA,
    Easing,
    easingOf,
    spring,
    FORMATS,
    TEMPLATES,
    PLACES,
    GRADES,
    MEDIA,
    mediaSrc,
    THEMES,
    PRESETS,
    LOOPS,
    normalize,
    slug,
    Engine,
    Player,
    Exporter,
    Narrator,
    NARRATOR,
    EDGE_VOICES,
    voiceOf,
    narrationHash,
    narrationTracks,
    narrationSpans,
    videoTracks,
    audioTracks,
    api,
    /** Cineva.create(composition, canvas?) → a loaded Engine (the README's entry point). */
    async create(composition, canvas = document.createElement('canvas')) {
      const engine = new Engine(canvas);
      await engine.load(composition);
      return engine;
    },
  };

  global.Cineva = Cineva;
})(typeof window !== 'undefined' ? window : globalThis);
/*
 * C I N E V A — UI
 * Built into dist/index.php with src/index.head.html, src/index.html, src/index.css and the
 * vessel (exura.css, exura.js, cineva.js) by `php cast build`.
 *
 * ExuraJS, one class per <exura-*>: `static async start()` wakes it and it routes itself.
 *   <exura-studio-page>     PageStudio     /            editor · stage · timeline · export
 *   <exura-narrator-page>   PageNarrator   /narrator    voice-over, scene by scene
 *   <exura-music-page>      PageMusic      /music       free background music (Openverse)
 * A link is a plain <a href="narrator">: the server answers the same page, the matching module
 * boots, the others are removed (so their ids never clash).
 */

/* K E E P — what the browser remembers (never required: every read/write may fail quietly)
 *   localStorage    the composition you work on, across pages and reloads (no ?composition= in the URL)
 *   sessionStorage  API answers that rarely change, reused for a while in this tab
 */
const Keep = {
  read(key, store = sessionStorage) {
    try { return JSON.parse(store.getItem(`cineva.${key}`)); } catch (e) { return null; }
  },
  write(key, value, store = sessionStorage) {
    try { store.setItem(`cineva.${key}`, JSON.stringify(value)); } catch (e) { /* private mode, quota */ }
  },
  drop(key) {
    try { sessionStorage.removeItem(`cineva.${key}`); } catch (e) { /* ignore */ }
  },

  /** The composition to open: a ?composition= link (from MCP) wins once, then the remembered one. */
  current() {
    const url = new URL(location.href);
    const linked = url.searchParams.get('composition');
    if (linked) {
      this.use(linked);
      url.searchParams.delete('composition');
      history.replaceState(null, '', url.pathname + url.search + url.hash);
    }
    return linked || this.read('composition', localStorage);
  },
  use(id) { if (id) this.write('composition', id, localStorage); },

  /** An API answer kept for `ms` in this tab; drop(key) after a change forces a fresh one. */
  async fresh(key, fetch, ms = 15000) {
    const kept = this.read(`cache.${key}`);
    if (kept && Date.now() - kept.at < ms) return kept.data;
    const data = await fetch();
    this.write(`cache.${key}`, { at: Date.now(), data });
    return data;
  },
};

/* bootStudio — the page as it boots (runs only on its route) */
function bootStudio() {
/*
 * C I N E V A — Studio
 * The web UI around the engine, organized as ExuraJS modules:
 *   health · library · editor · inspector · timeline · exporter
 * The transport (play, seek, scrub) talks to the Cineva.Player directly.
 */
(function () {
  'use strict';

  const $ = (selector) => document.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);

  const Studio = {
    base: '',
    online: false,
    engine: new Cineva.Engine($('#canvas')),
    player: null,
    composition: null,
  };
  Studio.player = new Cineva.Player(Studio.engine);

  const pad = (n, size = 2) => String(Math.floor(n)).padStart(size, '0');
  const clock = (s) => `${pad(s / 60)}:${pad(s % 60)}.${pad((s % 1) * 100)}`;
  const kb = (bytes) => (bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.round(bytes / 1024)} KB`);

  /** Fallback when the API is not running (the page opened as a plain file or on a static host). */
  const STARTER = {
    id: 'hello-cineva',
    title: 'Hello Cineva',
    width: 1920, height: 1080, fps: 30, theme: 'midnight', background: '$bg',
    overlay: { grain: 0.05, vignette: 0.45 },
    scenes: [{
      id: 'intro', duration: 4,
      background: { base: '$bg', blobs: ['$primary/60', '$accent/50', '$surface'] },
      camera: { zoom: [1, 1.06] },
      elements: [
        { type: 'particles', mode: 'bokeh', colors: ['$primary', '$accent'], count: 14 },
        { type: 'text', content: 'Hello, World!', x: '50%', y: '50%', fontSize: 150, fontWeight: 800,
          in: { preset: 'mask-up', split: 'word', delay: 0.3 }, out: 'fade' },
      ],
    }],
  };

  /* ─────────────────────────── load / apply ─────────────────────────── */

  async function load(composition, { keepFrame = false } = {}) {
    const frame = Studio.player.frame;
    Studio.player.pause();
    const c = await Studio.engine.load(composition);
    Studio.composition = c;
    Studio.player.prepareAudio();
    Studio.player.seek(keepFrame ? frame : 0);
    $('#scrubber').max = Math.max(Studio.engine.totalFrames - 1, 0);
    inspector.show(c);
    timeline.show(c);
    narrator.show(c);
    return c;
  }

  /* ───────────────────────────── modules ───────────────────────────── */

  Exura.module(function health() {
    health.state.set('api', 'off');
    health.state.set('ffmpeg', 'off');
    health.state.set('version', Cineva.version);
    health.effect(() => health.render());

    health.check = async () => {
      try {
        const data = await Keep.fresh('status', () => Cineva.api(Studio.base, 'status', null, 'GET'), 30000);
        Studio.online = true;
        Cineva.MEDIA.proxy = true; // images / videos / audio through api/media (cached, seekable, same origin)
        Studio.ffmpeg = data.ffmpeg;
        health.state.set('api', 'on');
        health.state.set('ffmpeg', data.ffmpeg ? 'on' : 'off');
        health.state.set('version', data.version);
      } catch (e) {
        Studio.online = false;
      }
    };
  });

  Exura.module(function library() {
    library.state.set('select', '<select disabled><option>…</option></select>');
    library.state.set('version', 0);
    library.effect(() => library.render(), ['select']);

    library.list = [];

    library.paint = (current) => {
      const options = library.list.map((c) =>
        `<option value="${esc(c.id)}"${c.id === current ? ' selected' : ''}>${esc(c.title || c.id)}</option>`);
      if (!library.list.some((c) => c.id === current) && current) {
        options.unshift(`<option value="${esc(current)}" selected>${esc(current)} (unsaved)</option>`);
      }
      library.state.set('select',
        `<select id="composition-select" aria-label="Composition" onchange="library.open(this.value)">${options.join('')}</select>`);
    };

    library.refresh = async () => {
      if (!Studio.online) return library.paint(Studio.composition && Studio.composition.id);
      library.list = await Keep.fresh('compositions', () => Cineva.api(Studio.base, 'compositions', null, 'GET')).catch(() => []);
      library.paint(Studio.composition && Studio.composition.id);
    };

    library.open = async (id) => {
      try {
        const c = Studio.online ? await Cineva.api(Studio.base, `composition?id=${encodeURIComponent(id)}`, null, 'GET') : STARTER;
        await load(c);
        editor.setSource(c);
        editor.say(`Opened <b>${esc(c.title)}</b>.`, 'ok');
        Keep.use(c.id);
        library.paint(c.id);
      } catch (e) {
        editor.say(esc(e.message), 'error');
      }
    };

    library.create = async () => {
      const id = prompt('Id of the new composition (letters, numbers, dashes):', `video-${Date.now().toString(36)}`);
      if (!id) return;
      // the size is chosen once, at the start: compositions are designed for one format
      const names = Object.keys(Cineva.FORMATS);
      const menu = names.map((n, i) => `${i + 1}. ${n} — ${Cineva.FORMATS[n][0]}×${Cineva.FORMATS[n][1]} · ${Cineva.FORMATS[n][3]}`).join('\n');
      const pick = prompt(`What is the video for? Type the number of the format:\n\n${menu}`, '1');
      if (pick === null) return;
      const format = names[Number(pick) - 1] || (names.includes(pick.trim()) ? pick.trim() : 'landscape');
      const c = { ...JSON.parse(JSON.stringify(STARTER)), id: Cineva.slug(id), title: id, format };
      delete c.width;
      delete c.height;
      await load(c);
      editor.setSource(c);
      if (Studio.online) await editor.save();
    };
  });

  Exura.module(function editor() {
    editor.state.set('message', 'Edit the JSON, then <b>Apply</b> (Ctrl+Enter) to preview or <b>Save</b> (Ctrl+S).');
    editor.state.set('tone', 'info');
    editor.effect(() => editor.render(), ['message', 'tone']);

    const source = $('#source');

    editor.say = (message, tone = 'info') => {
      editor.state.set('tone', tone);
      editor.state.set('message', message);
    };

    editor.setSource = (c) => {
      const clean = { ...c };
      delete clean.schema; // filled by normalize, no need to show it
      delete clean.duration;
      source.value = JSON.stringify(clean, null, 2);
    };

    editor.read = () => {
      try {
        return JSON.parse(source.value);
      } catch (e) {
        editor.say(`JSON error: ${esc(e.message)}`, 'error');
        return null;
      }
    };

    editor.format = () => {
      const c = editor.read();
      if (c) source.value = JSON.stringify(c, null, 2);
    };

    editor.apply = async () => {
      const c = editor.read();
      if (!c) return null;
      if (Studio.online) {
        const check = await Cineva.api(Studio.base, 'validate', c).catch((e) => ({ valid: false, errors: [e.message] }));
        if (!check.valid) {
          editor.say(`<ul>${check.errors.map((m) => `<li>${esc(m)}</li>`).join('')}</ul>`, 'error');
          return null;
        }
      }
      await load(c, { keepFrame: true });
      editor.say('Applied.', 'ok');
      return c;
    };

    editor.save = async () => {
      const c = await editor.apply();
      if (!c) return;
      if (!Studio.online) return editor.say('Applied locally — start <code>php cast serve</code> to save.', 'info');
      try {
        const saved = await Cineva.api(Studio.base, 'composition', c);
        editor.say(`Saved <code>storage/compositions/${esc(saved.id)}.json</code>.`, 'ok');
        Keep.use(saved.id);
        Keep.drop('cache.compositions');
        await library.refresh();
        library.paint(saved.id);
      } catch (e) {
        editor.say(esc(e.message), 'error');
      }
    };

    source.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') { e.preventDefault(); editor.apply(); }
      if (e.key === 'Tab') {
        e.preventDefault();
        const { selectionStart: a, selectionEnd: b } = source;
        source.setRangeText('  ', a, b, 'end');
      }
    });
  });

  Exura.module(function inspector() {
    inspector.state.set('name', '–');
    inspector.state.set('facts', '');
    inspector.effect(() => inspector.render());

    const FPS = [24, 25, 30, 50, 60];
    const options = (list, current) => list.map(([v, label]) => `<option value="${esc(v)}"${String(v) === String(current ?? '') ? ' selected' : ''}>${esc(label)}</option>`).join('');

    inspector.show = (c) => {
      const raw = c; // the loaded composition keeps theme and format as written
      const format = raw.format && Cineva.FORMATS[raw.format] ? raw.format : '';
      inspector.state.set('name', c.title);
      inspector.state.set('facts', `
        <dl class="facts">
          <dt>Title</dt><dd><input data-key="title" value="${esc(c.title)}" aria-label="Title"></dd>
          <dt>Grade</dt><dd><select data-key="grade" aria-label="Color grade">${options([['', 'none'], ...Object.keys(Cineva.GRADES).map((g) => [g, g])], typeof raw.grade === 'string' ? raw.grade : raw.grade ? raw.grade.preset : '')}</select></dd>
          <dt>Fonts</dt><dd><input data-key="fonts" value="${esc((raw.fonts || []).filter((f) => f.google).map((f) => f.google).join(', '))}" placeholder="Google Fonts, e.g. Bebas Neue, Inter" aria-label="Google Fonts"></dd>
          <dt>Safe area</dt><dd><select data-key="safe" aria-label="Safe area">${options([['on', 'on (margins)'], ['off', 'off']], raw.safe === false ? 'off' : 'on')}</select></dd>
          <dt>Theme</dt><dd><select data-key="theme" aria-label="Theme">${options([['', 'none'], ...Object.keys(Cineva.THEMES).map((t) => [t, t])], typeof raw.theme === 'string' ? raw.theme : raw.theme ? raw.theme.base : '')}</select></dd>
          <dt>Frame rate</dt><dd><select data-key="fps" aria-label="Frame rate">${options([...new Set([...FPS, c.fps])].sort((a, b) => a - b).map((f) => [f, `${f} fps`]), c.fps)}</select></dd>
          <dt>Format</dt><dd>${format ? esc(format) : 'custom'} · ${c.width} × ${c.height}</dd>
          <dt>Duration</dt><dd>${c.duration} s</dd>
          <dt>Frames</dt><dd>${Math.ceil(c.duration * c.fps)}</dd>
          <dt>Scenes</dt><dd>${c.scenes.length}</dd>
          <dt>Audio</dt><dd>${c.audio.length ? `${c.audio.length} track(s)` : 'none'}</dd>
        </dl>`);
    };

    // a setting changed: write it into the JSON and preview (Save keeps it)
    document.querySelector('exura-inspector').addEventListener('change', async (e) => {
      const key = e.target.dataset && e.target.dataset.key;
      if (!key) return;
      const c = editor.read();
      if (!c) return;
      const value = e.target.value;
      if (key === 'fps') c.fps = Number(value);
      else if (key === 'theme') { if (value) c.theme = value; else delete c.theme; }
      else if (key === 'grade') {
        if (!value) delete c.grade;
        else if (c.grade && typeof c.grade === 'object') c.grade.preset = value;
        else c.grade = value;
      }
      else if (key === 'fonts') {
        const files = (c.fonts || []).filter((f) => typeof f === 'object' && f.src);
        const google = value.split(',').map((v) => v.trim()).filter(Boolean);
        c.fonts = [...files, ...google];
        if (!c.fonts.length) delete c.fonts;
      }
      else if (key === 'safe') { if (value === 'off') c.safe = false; else delete c.safe; }
      else c[key] = value;
      editor.setSource(c);
      if (await editor.apply()) editor.say(`${key === 'fps' ? 'Frame rate' : key[0].toUpperCase() + key.slice(1)} changed — <b>Save</b> to keep it.`, 'ok');
    });
  });


  /* ───────────────────── full screen preview ───────────────────── */

  function toggleFullscreen() {
    const wrap = $('#stage-wrap');
    if (document.fullscreenElement) return document.exitFullscreen();
    (wrap.requestFullscreen || wrap.webkitRequestFullscreen).call(wrap);
  }

  Exura.module(function timeline() {
    timeline.state.set('blocks', '');
    timeline.effect(() => timeline.render(), ['blocks']);

    timeline.show = (c) => {
      let at = 0;
      const blocks = c.scenes.map((s, i) => {
        const start = at;
        at += s.duration;
        const tr = s.transition && s.transition.type !== 'none' ? esc(s.transition.type) : '&nbsp;';
        return `<div class="block" style="flex:${s.duration}" data-act="seek" data-i="${i}" data-index="${i}" data-start="${start}"
          title="${esc(s.id)} — click: go to this scene">
          <span>${esc(s.id)}</span><small>${tr}</small>
          <div class="block-tools">
            <button data-act="play" data-i="${i}" data-start="${start}" title="Play from this scene">▶</button>
            <button data-act="shorter" data-i="${i}" title="Shorter (−0.5 s)">−</button>
            <b data-act="type" data-i="${i}" title="Click to type the duration">${s.duration}s</b>
            <button data-act="longer" data-i="${i}" title="Longer (+0.5 s)">+</button>
            <button data-act="duplicate" data-i="${i}" title="Duplicate this scene">⧉</button>
            <button data-act="remove" data-i="${i}" title="Delete this scene">✕</button>
          </div></div>`;
      });
      blocks.push('<button class="block block-add" data-act="add" title="Add a scene at the end">＋ Scene</button>');
      timeline.state.set('blocks', blocks.join('') + '<div class="playhead" id="playhead"></div>');
    };

    timeline.seek = (seconds) => Studio.player.seek(Math.round(seconds * Studio.engine.fps));

    /** Start playing from a point (not from the first frame). */
    timeline.play = (seconds) => {
      timeline.seek(seconds + 1e-3);
      Studio.player.play();
    };

    /** Change the JSON of the composition, preview it and stay on scene `focus` (Save keeps it). */
    timeline.edit = async (change, message, focus) => {
      const c = editor.read();
      if (!c || !Array.isArray(c.scenes)) return;
      if (change(c) === false) return;
      editor.setSource(c);
      if (!(await editor.apply())) return;
      editor.say(`${message} — <b>Save</b> to keep it.`, 'ok');
      if (focus != null) {
        const entry = Studio.engine.timeline[Math.min(focus, Studio.engine.timeline.length - 1)];
        if (entry) timeline.seek(entry.start + 1e-3);
      }
    };

    const fit = (scene) => {
      scene.duration = Math.max(0.5, Math.round(Number(scene.duration) * 100) / 100);
      if (scene.transition && typeof scene.transition === 'object' && scene.transition.duration > scene.duration) {
        scene.transition.duration = scene.duration;
      }
    };

    timeline.setDuration = (i, value) => timeline.edit((c) => {
      c.scenes[i].duration = value;
      fit(c.scenes[i]);
    }, `Scene ${i + 1} is now ${Math.max(0.5, Math.round(value * 100) / 100)}s`, i);

    timeline.add = () => timeline.edit((c) => {
      const last = c.scenes[c.scenes.length - 1] || {};
      const ids = new Set(c.scenes.map((s) => s.id));
      let n = c.scenes.length + 1;
      while (ids.has(`scene-${n}`)) n++;
      c.scenes.push({
        id: `scene-${n}`,
        duration: 3,
        background: last.background || '$bg',
        transition: { type: 'fade', duration: 0.5 },
        elements: [{ type: 'text', content: 'New scene', x: '50%', y: '50%', fontSize: 110, fontWeight: 800, in: { preset: 'mask-up', split: 'word' } }],
      });
    }, 'Scene added at the end', Infinity);

    timeline.duplicate = (i) => timeline.edit((c) => {
      const copy = JSON.parse(JSON.stringify(c.scenes[i]));
      const ids = new Set(c.scenes.map((s) => s.id));
      let id = `${copy.id || 'scene'}-copy`, n = 2;
      while (ids.has(id)) id = `${copy.id || 'scene'}-copy-${n++}`;
      copy.id = id;
      if (copy.narration && typeof copy.narration === 'object') {
        delete copy.narration.src; delete copy.narration.hash; delete copy.narration.length; delete copy.narration.lead;
      }
      c.scenes.splice(i + 1, 0, copy);
    }, `Scene ${i + 1} duplicated`, i + 1);

    timeline.remove = (i) => timeline.edit((c) => {
      if (c.scenes.length <= 1) { editor.say('A composition needs at least one scene.', 'error'); return false; }
      if (!confirm(`Delete scene "${c.scenes[i].id || i + 1}"?`)) return false;
      c.scenes.splice(i, 1);
    }, `Scene ${i + 1} deleted`, Math.max(0, i - 1));

    // one listener for every block (the blocks are re-rendered after each change)
    const host = document.querySelector('exura-timeline');
    host.addEventListener('click', (e) => {
      const el = e.target.closest('[data-act]');
      if (!el || !host.contains(el)) return;
      e.stopPropagation();
      const i = Number(el.dataset.i), c = Studio.composition;
      switch (el.dataset.act) {
        case 'seek': return timeline.seek(Number(el.dataset.start));
        case 'play': return timeline.play(Number(el.dataset.start));
        case 'shorter': return c && timeline.setDuration(i, c.scenes[i].duration - 0.5);
        case 'longer': return c && timeline.setDuration(i, c.scenes[i].duration + 0.5);
        case 'type': {
          const value = c ? prompt(`Duration of scene "${c.scenes[i].id}" (seconds):`, c.scenes[i].duration) : null;
          if (value !== null && Number(value) > 0) timeline.setDuration(i, Number(value));
          return;
        }
        case 'add': return timeline.add();
        case 'duplicate': return timeline.duplicate(i);
        case 'remove': return timeline.remove(i);
      }
    });

    timeline.mark = (frame) => {
      // blocks have a min/max width, so the playhead sits inside the block of its scene
      const time = frame / Studio.engine.fps;
      const { entry, local } = Studio.engine.locate(time);
      let active = null;
      document.querySelectorAll('.timeline .block[data-index]').forEach((b) => {
        const on = entry && Number(b.dataset.index) === entry.index;
        b.classList.toggle('active', on);
        if (on) active = b;
      });
      const head = $('#playhead');
      if (head && active && entry) {
        head.style.left = `${active.offsetLeft + (local / Math.max(entry.scene.duration, 1e-6)) * active.offsetWidth}px`;
        const bar = active.parentElement;
        if (Studio.player.playing && (active.offsetLeft < bar.scrollLeft || active.offsetLeft + active.offsetWidth > bar.scrollLeft + bar.clientWidth)) {
          bar.scrollLeft = active.offsetLeft - 8;
        }
      }
    };
  });

  Exura.module(function narrator() {
    narrator.state.set('count', '');
    narrator.state.set('note', '');
    narrator.effect(() => narrator.render());
    narrator.pending = 0;

    /** How many scenes are narrated and how many still need a voice (written on the Narrator page). */
    narrator.show = async (c) => {
      const run = (narrator.run = (narrator.run || 0) + 1);
      const scenes = c.scenes.filter((s) => s.narration && String(s.narration.text || '').trim());
      const pending = await Cineva.Narrator.pending(c);
      if (run !== narrator.run) return;
      narrator.pending = pending.length;
      narrator.state.set('count', scenes.length ? `${scenes.length} scene(s)` : '');
      narrator.state.set('note', !scenes.length
        ? 'No voice-over yet. Write it on the Narrator page.'
        : pending.length
          ? `<span class="warn">${pending.length} scene(s) need a voice</span> — the preview speaks them live; make them on the Narrator page before rendering.`
          : '<span class="ok">All voices are generated</span> — they are mixed into the render.');
    };

    narrator.open = () => {
      if (Studio.composition) Keep.use(Studio.composition.id);
      location.href = 'narrator';
    };
  });

  Exura.module(function exporter() {
    const formats = [
      ['mp4', 'MP4 · H.264'], ['webm', 'WebM · VP9'], ['mov', 'MOV · ProRes'], ['gif', 'GIF'], ['png', 'PNG sequence (zip)'],
    ];
    exporter.state.set('format', 'mp4');
    exporter.state.set('busy', '0');
    exporter.state.set('idle', '1');
    exporter.state.set('percent', 0);
    exporter.state.set('note', 'Render video sends every frame to FFmpeg (exact frames, with audio).');
    exporter.state.set('results', '');
    exporter.effect(() => {
      const current = exporter.state.get('format');
      exporter.state.set('select', `<select id="export-format" onchange="exporter.state.set('format', this.value)">${
        formats.map(([v, label]) => `<option value="${v}"${v === current ? ' selected' : ''}>${label}</option>`).join('')}</select>`);
    }, ['format']);
    exporter.effect(() => exporter.render());

    exporter.items = [];
    exporter.controller = null;

    const progress = ({ phase, frame, total, ratio }) => {
      exporter.state.set('percent', Math.round(ratio * 100));
      exporter.state.set('note', {
        start: 'Starting…',
        frames: `Frame ${frame} / ${total}`,
        encode: 'Encoding with FFmpeg…',
        done: 'Done.',
      }[phase] || '');
    };

    const add = (item) => {
      exporter.items.unshift(item);
      exporter.state.set('results', exporter.items.map((r) =>
        `<a href="${esc(r.url)}" target="_blank" ${r.download ? `download="${esc(r.download)}"` : ''}>${esc(r.name)}</a>
         <span class="muted small">${esc(r.info)}</span>`).join('<br>'));
    };

    /** mode: 'server' (FFmpeg, exact) or 'browser' (MediaRecorder, real time, WebM). */
    exporter.run = async (mode = 'server', format = exporter.state.get('format')) => {
      if (exporter.state.get('busy') === '1' || !Studio.composition) return null;
      if (mode === 'server' && !Studio.online) {
        exporter.state.set('note', 'The render API is offline — use Record WebM, or start php cast serve.');
        return null;
      }
      if (mode === 'server' && narrator.pending > 0
        && !confirm(`${narrator.pending} scene(s) have no voice yet and will be silent. Render anyway?\n\n(Cancel, then make them on the Narrator page.)`)) {
        return null;
      }
      Studio.player.pause();
      exporter.controller = new AbortController();
      exporter.state.set('busy', '1');
      exporter.state.set('idle', '0');
      const startedAt = performance.now();
      try {
        const options = { onProgress: progress, signal: exporter.controller.signal, base: Studio.base, format };
        const out = mode === 'server'
          ? await Cineva.Exporter.server(Studio.engine, options)
          : await Cineva.Exporter.browser(Studio.engine, options);
        const seconds = ((performance.now() - startedAt) / 1000).toFixed(1);
        const name = mode === 'server' ? out.output : `${Studio.composition.id}.webm`;
        add({ url: out.url, name, download: mode === 'browser' ? name : null, info: `${kb(out.bytes)} · ${seconds}s` });
        exporter.state.set('note', `Exported in ${seconds}s.`);
        return out;
      } catch (e) {
        exporter.state.set('note', e.name === 'AbortError' ? 'Cancelled.' : `Failed: ${e.message}`);
        throw e;
      } finally {
        exporter.state.set('busy', '0');
        exporter.state.set('idle', '1');
        Studio.player.seek(Studio.player.frame);
      }
    };

    exporter.cancel = () => exporter.controller && exporter.controller.abort();

    exporter.snapshot = async () => {
      const blob = await Cineva.Exporter.snapshot(Studio.engine, Studio.player.frame);
      const name = `${Studio.composition.id}-frame-${Studio.player.frame}.png`;
      add({ url: URL.createObjectURL(blob), name, download: name, info: kb(blob.size) });
    };
  });

  /* ───────────────────────────── transport ───────────────────────────── */

  function transport() {
    const player = Studio.player;
    const scrubber = $('#scrubber');
    $('#btn-play').addEventListener('click', () => player.toggle());
    $('#btn-start').addEventListener('click', () => player.seek(0));
    $('#btn-end').addEventListener('click', () => player.seek(Studio.engine.totalFrames - 1));
    $('#btn-full').addEventListener('click', toggleFullscreen);
    // preview quality: fewer pixels to draw while editing; export always renders full size
    const quality = $('#quality');
    quality.value = String(Keep.read('quality', localStorage) ?? 0.5);
    Studio.engine.setScale(Number(quality.value));
    quality.addEventListener('change', () => {
      Keep.write('quality', Number(quality.value), localStorage);
      Studio.engine.setScale(Number(quality.value));
      Studio.engine.renderExact(Studio.player.frame);
    });
    $('#btn-guides').addEventListener('click', (e) => {
      Studio.engine.guides = !Studio.engine.guides;
      e.currentTarget.classList.toggle('on', Studio.engine.guides);
      Studio.engine.renderFrame(Studio.player.frame);
    });
    $('#canvas').addEventListener('dblclick', toggleFullscreen);
    $('#btn-prev').addEventListener('click', () => player.seek(player.frame - 1));
    $('#btn-next').addEventListener('click', () => player.seek(player.frame + 1));
    scrubber.addEventListener('input', () => player.seek(Number(scrubber.value)));

    player.onFrame((frame) => {
      const fps = Studio.engine.fps;
      scrubber.value = frame;
      scrubber.style.setProperty('--pct', `${(frame / Math.max(Studio.engine.totalFrames - 1, 1)) * 100}%`);
      $('#time').textContent = `${clock(frame / fps)} / ${clock(Studio.engine.duration)}`;
      $('#frame').textContent = `${frame} / ${Math.max(Studio.engine.totalFrames - 1, 0)}`;
      $('#btn-play').textContent = player.playing ? '❚❚' : '▶';
      timeline.mark(frame);
    });

    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); editor.save(); return; }
      if (e.target.closest('textarea, input, select')) return;
      if (e.key === ' ') { e.preventDefault(); player.toggle(); }
      if (e.key === 'ArrowLeft') player.seek(player.frame - (e.shiftKey ? Studio.engine.fps : 1));
      if (e.key === 'ArrowRight') player.seek(player.frame + (e.shiftKey ? Studio.engine.fps : 1));
      if (e.key === 'Home') player.seek(0);
      if (e.key === 'End') player.seek(Studio.engine.totalFrames - 1);
      if (e.key === 'f' || e.key === 'F') toggleFullscreen();
    });
  }

  /* ───────────────────────────── boot ───────────────────────────── */

  async function boot() {
    health();
    library();
    editor();
    inspector();
    timeline();
    narrator();
    exporter();
    transport();

    await health.check();
    await library.refresh();

    const remembered = Keep.current();
    const wanted = library.list.some((c) => c.id === remembered) ? remembered : (library.list[0] && library.list[0].id);
    if (Studio.online && wanted) {
      await library.open(wanted);
    } else {
      await load(STARTER);
      editor.setSource(STARTER);
      library.paint(STARTER.id);
      if (!Studio.online) editor.say('API offline — preview and WebM recording still work. Run <code>php cast serve</code> for saving and FFmpeg export.', 'info');
    }

    if (params.get('export')) exporter.state.set('format', params.get('export'));
  }

  window.CinevaStudio = { studio: Studio, ready: boot() };
})();
}

/* bootNarrator — the page as it boots (runs only on its route) */
function bootNarrator() {
/*
 * C I N E V A — Narrator
 * Write the voice-over of a composition scene by scene, choose the voice, and generate
 * the voice files in the browser. ExuraJS modules: picker · voice · summary.
 * The scene cards are plain DOM, so typing never re-renders a textarea.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const WORDS_PER_SECOND = 2.5;

  const N = {
    raw: null,        // the composition as stored (narrations as objects)
    dirty: false,
    status: [],       // per scene: 'none' | 'pending' | 'ready'
    audio: null,      // the <audio> playing a voice file
  };

  const api = (route, body, method) => Cineva.api('', route, body, method);
  const normalized = () => Cineva.normalize(N.raw);
  const narratorOf = () => normalized().narrator;

  /* ─────────────────────────── load / save ─────────────────────────── */

  async function open(id) {
    if (N.dirty && !confirm('Discard the unsaved changes?')) {
      picker.paint();
      return;
    }
    const c = await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET');
    delete c.schema;
    delete c.duration;
    c.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = c;
    setDirty(false);
    Keep.use(c.id);
    picker.paint();
    voice.show();
    cards();
    await refresh();
  }

  async function save() {
    // empty narrations are dropped, so the JSON stays clean
    N.raw.scenes.forEach((s) => {
      if (s.narration && !String(s.narration.text || '').trim()) delete s.narration;
    });
    const saved = await api('composition', N.raw);
    delete saved.schema;
    delete saved.duration;
    saved.scenes.forEach((s) => {
      if (typeof s.narration === 'string') s.narration = { text: s.narration };
    });
    N.raw = saved;
    setDirty(false);
    await refresh();
    return saved;
  }

  function setDirty(on) {
    N.dirty = on;
    $('#dirty').textContent = on ? '· unsaved' : '';
  }

  /** Recompute every scene status (hash of text + voice settings against the stored file). */
  async function refresh() {
    const c = normalized();
    N.status = await Promise.all(c.scenes.map(async (s) => {
      const n = s.narration;
      if (!n || !String(n.text || '').trim()) return 'none';
      const hash = await Cineva.narrationHash(Cineva.voiceOf(n, c.narrator));
      return n.src && n.hash === hash ? 'ready' : 'pending';
    }));
    c.scenes.forEach((_, i) => paintCard(i));
    summary.paint();
  }

  /* ─────────────────────────── scene cards ─────────────────────────── */

  function cards() {
    const list = $('#scene-list');
    list.innerHTML = N.raw.scenes.map((s, i) => `
      <article class="scene-card" data-index="${i}">
        <header>
          <span class="scene-no">${i + 1}</span>
          <b>${esc(s.id || `scene-${i + 1}`)}</b>
          <span class="muted small">${Number(s.duration ?? 3)} s</span>
          <span class="chip" data-chip></span>
        </header>
        <textarea rows="3" placeholder="What the narrator says in this scene…" data-text>${esc(s.narration ? s.narration.text || '' : '')}</textarea>
        <footer>
          <div class="fit"><div class="fit-bar" data-bar></div></div>
          <span class="muted small" data-fit></span>
          <div class="actions">
            <button button="sm" data-play title="Play the voice (live when not generated yet)">▶ Play</button>
            <button button="sm" data-generate title="Make the voice of this scene">Generate</button>
          </div>
        </footer>
      </article>`).join('') || '<p class="muted">This composition has no scenes.</p>';

    list.querySelectorAll('.scene-card').forEach((card) => {
      const i = Number(card.dataset.index);
      $('[data-text]', card).addEventListener('input', (e) => setText(i, e.target.value));
      $('[data-play]', card).addEventListener('click', () => play(i));
      $('[data-generate]', card).addEventListener('click', () => generate([i]));
    });
  }

  let refreshTimer = null;
  function setText(i, text) {
    const scene = N.raw.scenes[i];
    const old = scene.narration || {};
    if ((old.text || '') === text) return;
    // a new text needs a new voice: drop the file reference, keep the scene's own voice settings
    const { src, hash, length, lead, ...rest } = old;
    scene.narration = { ...rest, text };
    setDirty(true);
    paintCard(i);
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(refresh, 250);
  }

  function paintCard(i) {
    const card = $(`.scene-card[data-index="${i}"]`);
    if (!card) return;
    const c = normalized();
    const scene = c.scenes[i];
    const n = scene.narration;
    const text = n ? String(n.text || '').trim() : '';
    const v = n ? Cineva.voiceOf(n, c.narrator) : Cineva.voiceOf({ text: '' }, c.narrator);
    const words = text ? text.split(/\s+/).length : 0;
    const status = N.status[i] || 'none';
    const seconds = status === 'ready' && n.length ? n.length : words / WORDS_PER_SECOND / (v.rate || 1);
    const room = Math.max(scene.duration - v.delay, 0.1);
    const ratio = seconds / room;

    const chip = $('[data-chip]', card);
    chip.className = `chip ${status}`;
    chip.textContent = { none: 'no narration', pending: 'needs voice', ready: `voice ${n && n.length ? `${n.length}s` : 'ready'}` }[status];

    const bar = $('[data-bar]', card);
    bar.style.width = `${Math.min(ratio, 1) * 100}%`;
    bar.classList.toggle('over', ratio > 1);
    $('[data-fit]', card).textContent = words
      ? `${words} words · ${status === 'ready' ? '' : '~'}${seconds.toFixed(1)}s of ${room.toFixed(1)}s${ratio > 1 ? ' — too long, shorten it or lengthen the scene' : ''}`
      : '';
    $('[data-generate]', card).disabled = !text;
    $('[data-generate]', card).textContent = v.engine === 'edge' ? 'Generate' : '● Record';
    $('[data-play]', card).disabled = !text;
  }

  async function play(i) {
    stopPlaying();
    const c = normalized();
    const n = c.scenes[i].narration;
    if (!n) return;
    if (N.status[i] === 'ready') {
      N.audio = new Audio(n.src);
      N.audio.volume = Cineva.voiceOf(n, c.narrator).volume;
      N.audio.play().catch((e) => summary.say(esc(e.message), 'warn'));
    } else if (Cineva.voiceOf(n, c.narrator).engine === 'edge') {
      const v = Cineva.voiceOf(n, c.narrator);
      summary.say('Making a sample…');
      Cineva.Narrator.preview(v)
        .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
        .catch((e) => summary.say(esc(e.message), 'warn'));
    } else {
      Cineva.Narrator.speak(Cineva.voiceOf(n, c.narrator)).catch((e) => summary.say(esc(e.message), 'warn'));
    }
  }

  function stopPlaying() {
    if (N.audio) N.audio.pause();
    Cineva.Narrator.stop();
  }

  /** Generate voices: `only` = scene indexes, or every scene that needs one. */
  async function generate(only = null) {
    if (summary.state.get('busy') === '1') return;
    stopPlaying();
    summary.state.set('busy', '1');
    try {
      if (N.dirty) await save();
      const c = N.raw;
      c.narrator = narratorOf();
      const out = await Cineva.Narrator.generate(c, {
        only,
        onProgress: ({ phase, done, total, scene, index }) => {
          if (phase === 'voice') {
            summary.say(normalized().narrator.engine === 'edge'
              ? `Making the voices — <b>${esc(scene)}</b>…`
              : `Recording ${done + 1} / ${total} — <b>${esc(scene)}</b>… stay on this tab and keep it quiet.`);
            const chip = $(`.scene-card[data-index="${index}"] [data-chip]`);
            if (chip) { chip.className = 'chip busy'; chip.textContent = 'working…'; }
          }
        },
      });
      await save();
      const warn = (Cineva.Narrator.warnings || []).map((w) => `<br><span class="warn">${esc(w)}</span>`).join('');
      summary.say((out.generated ? `<span class="ok">Made ${out.generated} voice(s) and saved.</span>` : '<span class="ok">All voices are up to date.</span>') + warn);
    } catch (e) {
      summary.say(e.name === 'NotAllowedError' ? 'Sharing was cancelled — choose this tab and tick "Share tab audio".' : esc(e.message), 'warn');
      await refresh();
    } finally {
      summary.state.set('busy', '0');
    summary.state.set('action', 'Generate');
    }
  }

  /* ───────────────────────────── modules ───────────────────────────── */

  Exura.module(function picker() {
    picker.state.set('select', '<select disabled><option>…</option></select>');
    picker.effect(() => picker.render(), ['select']);
    picker.list = [];

    picker.paint = () => {
      const current = N.raw && N.raw.id;
      picker.state.set('select', `<select aria-label="Composition" onchange="picker.open(this.value)">${
        picker.list.map((c) => `<option value="${esc(c.id)}"${c.id === current ? ' selected' : ''}>${esc(c.title || c.id)}</option>`).join('')}</select>`);
    };
    picker.open = (id) => open(id).catch((e) => summary.say(esc(e.message), 'warn'));
  });

  Exura.module(function voice() {
    ['engine', 'engineNote', 'lang', 'voice'].forEach((k) => voice.state.set(k, ''));
    ['rate', 'pitch', 'volume', 'delay'].forEach((k) => voice.state.set(k, 1));
    voice.effect(() => voice.render());

    const LANGS = [['id-ID', 'Indonesian'], ['jv-ID', 'Javanese'], ['su-ID', 'Sundanese'], ['ms-MY', 'Malay'], ['en-US', 'English (US)'], ['en-GB', 'English (UK)']];
    const select = (key, options, current) => `<select onchange="voice.set('${key}', this.value)">${
      options.map(([value, label]) => `<option value="${esc(value)}"${value === current ? ' selected' : ''}>${esc(label)}</option>`).join('')}</select>`;

    voice.show = async () => {
      if (!N.raw) return;
      const n = narratorOf();
      const edge = n.engine === 'edge';
      voice.state.set('engine', select('engine', [['edge', 'Neural voice (edge-tts)'], ['browser', 'Browser voice (record)']], n.engine));
      voice.state.set('engineNote', edge
        ? (N.voicesReady
          ? 'Natural Microsoft voices made by the Cineva server as MP3 (needs internet).'
          : '<span class="warn">edge-tts is not set up on the server — run <code>php cast voice --install</code>, or use "Browser voice".</span>')
        : 'The browser speaks each scene while this tab\'s audio is recorded. When the share dialog opens: choose <b>this tab</b> and tick <b>Share tab audio</b>.');
      voice.state.set('lang', select('lang', LANGS.some(([l]) => l === n.lang) ? LANGS : [[n.lang, n.lang], ...LANGS], n.lang));
      summary.state.set('action', edge ? 'Generate' : '● Record');

      if (edge) {
        const list = Cineva.EDGE_VOICES[n.lang] || Cineva.EDGE_VOICES['id-ID'];
        const current = Cineva.Narrator.edgeVoice(n);
        const options = list.map((name) => [name, name.replace(/^[a-z]{2,3}-[A-Z]{2}-/, '').replace(/Neural$/, '')]);
        if (!list.includes(current)) options.unshift([current, current]);
        voice.state.set('voice', select('voice', options, current));
      } else {
        const voices = await Cineva.Narrator.voices();
        const base = n.lang.split('-')[0].toLowerCase();
        const inLang = voices.filter((v) => v.lang.toLowerCase().replace('_', '-').startsWith(base));
        const picked = Cineva.Narrator.pick(voices, Cineva.voiceOf({ text: '' }, n));
        const options = (inLang.length ? inLang : voices).map((v) => [v.name, `${v.name}${v.localService ? '' : ' · online'}`]);
        voice.state.set('voice', options.length
          ? select('voice', options, picked ? picked.name : '')
          : '<select disabled><option>No voices for this language</option></select>');
      }
      ['rate', 'pitch', 'volume', 'delay'].forEach((k) => voice.state.set(k, +Number(n[k]).toFixed(2)));
    };

    /** Change a narrator setting for the whole composition. */
    voice.set = (key, value) => {
      N.raw.narrator = { ...(N.raw.narrator || {}), [key]: ['rate', 'pitch', 'volume', 'delay'].includes(key) ? Number(value) : value };
      if (key === 'engine' || key === 'lang') N.raw.narrator.voice = '';
      setDirty(true);
      voice.show();
      refresh();
    };

    /** While a slider moves: update its label only (re-rendering would drop the drag). */
    voice.live = (input) => {
      const label = input.parentElement.querySelector('.value');
      if (label) label.textContent = label.textContent.replace(/^[\d.]+/, Number(input.value).toFixed(2).replace(/\.?0+$/, ''));
    };

    voice.release = () => {
      Cineva.Narrator.release();
      summary.say('Stopped sharing this tab.');
    };

    voice.test = () => {
      stopPlaying();
      const c = normalized();
      const first = c.scenes.find((s) => s.narration && String(s.narration.text || '').trim());
      const v = Cineva.voiceOf(first ? first.narration : { text: 'Halo, ini suara narator Cineva.' }, c.narrator);
      if (v.engine === 'edge') {
        // hear the exact neural voice that will be saved
        summary.say('Making a sample…');
        Cineva.Narrator.preview(v)
          .then((blob) => { summary.say(''); N.audio = new Audio(URL.createObjectURL(blob)); N.audio.volume = v.volume; return N.audio.play(); })
          .catch((e) => summary.say(esc(e.message), 'warn'));
      } else {
        Cineva.Narrator.speak(v).catch((e) => summary.say(esc(e.message), 'warn'));
      }
    };
  });

  Exura.module(function summary() {
    summary.state.set('stats', '');
    summary.state.set('note', '');
    summary.state.set('busy', '0');
    summary.effect(() => summary.render());

    summary.say = (html, tone = '') => summary.state.set('note', tone ? `<span class="${tone}">${html}</span>` : html);

    summary.paint = () => {
      const count = (s) => N.status.filter((x) => x === s).length;
      const ready = count('ready');
      const pending = count('pending');
      summary.state.set('stats', `${ready + pending} / ${N.status.length} scenes narrated · `
        + (pending ? `<span class="warn">${pending} need a voice</span>` : `<span class="ok">${ready} voice(s) ready</span>`));
    };

    summary.save = () => save()
      .then(() => summary.say('<span class="ok">Saved.</span>'))
      .catch((e) => summary.say(esc(e.message), 'warn'));
    summary.generate = () => generate(null);
    summary.studio = async () => {
      if (N.dirty) await save();
      Keep.use(N.raw.id);
      location.href = './';
    };
  });

  /* ───────────────────────────── boot ───────────────────────────── */

  async function boot() {
    picker();
    voice();
    summary();
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); summary.save(); }
    });
    window.addEventListener('beforeunload', (e) => { if (N.dirty) e.preventDefault(); });

    try {
      const status = await Keep.fresh('status', () => api('status', null, 'GET'), 30000);
      N.voicesReady = !!status.voices;
      $('#dot-api').classList.add('on');
      picker.list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
    } catch (e) {
      summary.say('The API is offline — start <code>php cast start</code>.', 'warn');
      return;
    }
    const remembered = Keep.current();
    const wanted = picker.list.some((c) => c.id === remembered) ? remembered : (picker.list[0] && picker.list[0].id);
    if (!wanted) {
      summary.say('No compositions yet — create one in the Studio.');
      return;
    }
    await picker.open(wanted);
    summary.say('Write the narration of each scene, choose the voice, then <b>Generate</b> (neural) or <b>● Record</b> (browser voice). Changes to text or voice mark scenes as <i>needs voice</i>.');
  }

  window.CinevaNarrator = { state: N, ready: boot() };
})();
}

/* bootMusic — the page as it boots (runs only on its route) */
function bootMusic() {
/*
 * C I N E V A — Music
 * Free background music for a composition: search Openverse (CC0 / Public Domain / CC BY),
 * preview, download into the library (dist/assets/music) and set it as the music track —
 * looped, faded and ducked under the narration. Plain DOM, no re-rendered inputs.
 */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const esc = Exura.escape;
  const params = new URLSearchParams(location.search);
  const api = (route, body, method) => Cineva.api('', route, body, method);
  const MOODS = ['calm piano', 'upbeat', 'corporate', 'cinematic', 'lofi', 'ambient', 'acoustic', 'electronic', 'epic', 'happy', 'inspiring', 'jazz'];

  const M = {
    comp: null,       // the composition as stored
    dirty: false,
    library: [],
    search: null,     // last Openverse answer
    query: { q: '', page: 1, length: '' },
    audio: new Audio(),
    playing: null,    // key of the track being previewed
  };
  M.audio.addEventListener('ended', () => { M.playing = null; paintList(); });

  const say = (html, kind = '') => { $('#note').innerHTML = kind ? `<span class="${kind}">${html}</span>` : html; };
  const fmt = (s) => (s == null ? '' : `${Math.floor(s / 60)}:${String(Math.round(s % 60)).padStart(2, '0')}`);
  const badge = (license, credit) => `<span class="license ${credit ? 'credit' : 'free'}" title="${credit ? 'Credit the artist (CC BY)' : 'No credit needed'}">${esc(license || '')}</span>`;
  const musicTrack = () => (M.comp && (M.comp.audio || []).find((t) => t.music)) || null;

  /* ─────────────────────────── composition ─────────────────────────── */

  async function open(id) {
    if (M.dirty && !confirm('Discard the unsaved changes?')) { $('#picker').value = M.comp.id; return; }
    const c = await api(`composition?id=${encodeURIComponent(id)}`, null, 'GET');
    delete c.schema;
    delete c.duration;
    M.comp = c;
    M.dirty = false;
    Keep.use(c.id);
    paintCurrent();
    paintList();
  }

  async function save() {
    const saved = await api('composition', M.comp);
    delete saved.schema;
    delete saved.duration;
    M.comp = saved;
    M.dirty = false;
    paintCurrent();
    say('Saved.');
  }

  /* ─────────────────────────── current music (left) ─────────────────────────── */

  function paintCurrent() {
    const box = $('#current');
    const t = musicTrack();
    if (!M.comp) { box.innerHTML = '<div class="note small">No composition.</div>'; return; }
    if (!t) {
      box.innerHTML = `<div class="note small">No music on <b>${esc(M.comp.title || M.comp.id)}</b> yet. Search on the right, preview with ▶ and press <b>Use</b>.</div>`;
      return;
    }
    const slider = (key, label, min, max, step, unit = '') => `
      <label class="field">
        <span class="muted">${label} <b class="value">${Number(t[key] ?? 0)}${unit}</b></span>
        <input type="range" min="${min}" max="${max}" step="${step}" value="${Number(t[key] ?? 0)}" data-key="${key}" data-unit="${unit}">
      </label>`;
    box.innerHTML = `
      <div>
        <div text="bold">${esc(t.title || t.src.split('/').pop())}</div>
        <div class="small muted">${esc(t.creator || '')} ${badge(t.license || 'your own file', t.credit)}</div>
      </div>
      ${slider('volume', 'Volume', 0, 1, 0.05)}
      ${slider('duck', 'Under the voice', 0.05, 1, 0.05, '×')}
      ${slider('fadeIn', 'Fade in', 0, 6, 0.5, ' s')}
      ${slider('fadeOut', 'Fade out', 0, 8, 0.5, ' s')}
      ${slider('start', 'Starts at', 0, Math.max(1, Math.floor((M.comp.scenes || []).reduce((s, x) => s + (x.duration || 0), 0))), 0.5, ' s')}
      <label class="row small"><input type="checkbox" data-key="loop" ${t.loop ? 'checked' : ''}> Loop until the video ends</label>
      ${t.credit ? `<div class="small muted">Credit (required, CC BY) — put it in the video description or an end card:</div>
        <div class="credit-box" id="credit">${esc(t.credit)}</div>` : ''}
      <div class="row">
        <button button="primary sm" id="save">Save${M.dirty ? ' •' : ''}</button>
        ${t.credit ? '<button button="sm" id="copy">Copy credit</button>' : ''}
        <button button="sm" id="remove" title="Remove the music from this composition">Remove</button>
      </div>
      <a class="small" href="./">Preview in the Studio →</a>`;

    box.querySelectorAll('input[type="range"]').forEach((input) => {
      input.addEventListener('input', () => {
        input.parentElement.querySelector('.value').textContent = `${Number(input.value)}${input.dataset.unit}`;
      });
      input.addEventListener('change', () => change(input.dataset.key, Number(input.value)));
    });
    box.querySelector('input[type="checkbox"]').addEventListener('change', (e) => change('loop', e.target.checked));
    $('#save').addEventListener('click', () => save().catch((e) => say(esc(e.message), 'warn')));
    $('#remove').addEventListener('click', () => {
      M.comp.audio = (M.comp.audio || []).filter((x) => !x.music);
      M.dirty = true;
      paintCurrent();
      paintList();
    });
    const copy = $('#copy');
    if (copy) copy.addEventListener('click', () => navigator.clipboard.writeText(t.credit).then(() => say('Credit copied.')));
  }

  function change(key, value) {
    const t = musicTrack();
    if (!t) return;
    t[key] = value;
    M.dirty = true;
    $('#save').textContent = 'Save •';
  }

  /* ─────────────────────────── search + library (right) ─────────────────────────── */

  function row(item, { key, src, inLibrary }) {
    const current = musicTrack();
    const isCurrent = current && inLibrary && current.src === src;
    const meta = [item.creator, fmt(item.duration), item.source, ...(item.genres || [])].filter(Boolean).map(esc).join(' · ');
    return `
      <div class="track${isCurrent ? ' current' : ''}">
        <button class="play${M.playing === key ? ' on' : ''}" data-play="${esc(key)}" data-src="${esc(src)}" title="Preview">${M.playing === key ? '❚❚' : '▶'}</button>
        <div style="min-width:0">
          <div class="title">${esc(item.title)} ${badge(item.license, item.credit)}</div>
          <div class="meta">${meta}${item.page ? ` · <a href="${esc(item.page)}" target="_blank" rel="noopener">source</a>` : ''}</div>
        </div>
        <div class="actions">
          ${isCurrent ? '<span class="chip ready">In use</span>' : `<button button="primary sm" data-use="${esc(inLibrary ? item.file : item.id)}" data-library="${inLibrary ? 1 : 0}">Use</button>`}
          ${inLibrary ? `<button button="sm" data-delete="${esc(item.file)}" title="Delete from the library">✕</button>` : ''}
        </div>
      </div>`;
  }

  function paintList() {
    const out = [];
    const files = new Set(M.library.map((e) => e.id).filter(Boolean));
    if (M.search) {
      const s = M.search;
      out.push(`<div class="list-title">Openverse · “${esc(s.query)}” · ${s.total} tracks</div>`);
      out.push(...s.results.map((r) => (files.has(r.id)
        ? row({ ...r, ...M.library.find((e) => e.id === r.id) }, { key: `l:${r.id}`, src: M.library.find((e) => e.id === r.id).src, inLibrary: true })
        : row(r, { key: `o:${r.id}`, src: r.url, inLibrary: false }))));
      if (!s.results.length) out.push('<div class="note small">Nothing found — try another word (in English works best).</div>');
      if (s.pages > 1) {
        out.push(`<div class="pager">
          <button button="sm" data-page="${s.page - 1}" ${s.page <= 1 ? 'disabled' : ''}>←</button>
          <span class="small muted">${s.page} / ${s.pages}</span>
          <button button="sm" data-page="${s.page + 1}" ${s.page >= s.pages ? 'disabled' : ''}>→</button></div>`);
      }
    }
    out.push(`<div class="list-title">Library · dist/assets/music · ${M.library.length}</div>`);
    out.push(M.library.length
      ? M.library.map((e) => row(e, { key: `l:${e.file}`, src: e.src, inLibrary: true })).join('')
      : '<div class="note small">Empty. Tracks you use are kept here (or drop your own MP3 files in <code>dist/assets/music</code>).</div>');
    $('#list').innerHTML = out.join('');
  }

  async function search(page = 1) {
    M.query = { q: $('#q').value.trim(), page, length: $('#length').value };
    say('Searching Openverse…');
    try {
      M.search = await api(`music/search?q=${encodeURIComponent(M.query.q)}&page=${page}&length=${M.query.length}`, null, 'GET');
      say(`Free music from <a href="https://openverse.org" target="_blank" rel="noopener">Openverse</a> — CC0 / Public Domain need no credit; <b>CC BY</b> needs the artist credited.`);
    } catch (e) {
      say(`Search failed: ${esc(e.message)}`, 'warn');
    }
    paintList();
  }

  async function use(ref, fromLibrary) {
    if (M.dirty && !confirm('Save the current changes first? (they are dropped otherwise)')) return;
    try {
      let file = ref;
      if (!fromLibrary) {
        say('Downloading into the library…');
        file = (await api('music/download', { id: ref })).file;
      }
      const done = await api('music/use', { composition: M.comp.id, file });
      M.comp = done.composition;
      delete M.comp.schema;
      delete M.comp.duration;
      M.dirty = false;
      Keep.drop('cache.music');
      M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
      say(`Music set: <b>${esc(done.track.title || file)}</b> — looped, faded and quieter under the narration. Adjust it on the left.`);
      paintCurrent();
      paintList();
    } catch (e) {
      say(`Could not use it: ${esc(e.message)}`, 'warn');
    }
  }

  function preview(key, src) {
    if (M.playing === key) {
      M.audio.pause();
      M.playing = null;
    } else {
      M.audio.src = src;
      M.audio.volume = 0.8;
      M.audio.play().catch((e) => say(`Cannot play it: ${esc(e.message)}`, 'warn'));
      M.playing = key;
    }
    paintList();
  }

  /* ─────────────────────────── wiring ─────────────────────────── */

  $('#search').addEventListener('submit', (e) => { e.preventDefault(); search(1); });
  $('#moods').innerHTML = MOODS.map((m) => `<button type="button" data-mood="${esc(m)}">${esc(m)}</button>`).join('');
  $('#moods').addEventListener('click', (e) => {
    const b = e.target.closest('[data-mood]');
    if (b) { $('#q').value = b.dataset.mood; search(1); }
  });
  $('#list').addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.play) return preview(b.dataset.play, b.dataset.src);
    if (b.dataset.use) return use(b.dataset.use, b.dataset.library === '1');
    if (b.dataset.page) return search(Number(b.dataset.page));
    if (b.dataset.delete && confirm(`Delete ${b.dataset.delete} from the library?`)) {
      await api(`music?file=${encodeURIComponent(b.dataset.delete)}`, null, 'DELETE').catch((err) => say(esc(err.message), 'warn'));
      Keep.drop('cache.music');
      M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
      paintList();
    }
  });
  $('#picker').addEventListener('change', (e) => open(e.target.value).catch((err) => say(esc(err.message), 'warn')));
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); save().catch((err) => say(esc(err.message), 'warn')); }
  });
  window.addEventListener('beforeunload', (e) => { if (M.dirty) { e.preventDefault(); e.returnValue = ''; } });

  (async function boot() {
    let list = [];
    try {
      list = await Keep.fresh('compositions', () => api('compositions', null, 'GET'));
      $('#dot-api').classList.add('on');
      M.library = await Keep.fresh('music', () => api('music', null, 'GET'), 60000);
    } catch (e) {
      say('The API is offline — start <code>php cast start</code>.', 'warn');
      return;
    }
    const remembered = Keep.current();
    const wanted = list.some((c) => c.id === remembered) ? remembered : (list[0] && list[0].id);
    $('#picker').innerHTML = list.map((c) => `<option value="${esc(c.id)}"${c.id === wanted ? ' selected' : ''}>${esc(c.title || c.id)}</option>`).join('');
    if (wanted) await open(wanted).catch((e) => say(esc(e.message), 'warn'));
    else paintCurrent();
    paintList();
  })();
})();
}


/* P A G E S */

/** Boot `page` when one of `paths` matches the address; otherwise remove its template. */
function routed(page, paths, boot) {
  let hit = false;
  paths.forEach((path) => page.router(path, () => { hit = true; }));
  if (!hit) return page.dom.remove();
  boot();
}

class PageStudio {
  static name = 'studio-page';
  static async start() { routed(this, ['/', '/index.php'], bootStudio); }
}
Exura.module(PageStudio);

class PageNarrator {
  static name = 'narrator-page';
  static async start() { routed(this, ['/narrator', '/narrator/'], bootNarrator); }
}
Exura.module(PageNarrator);

class PageMusic {
  static name = 'music-page';
  static async start() { routed(this, ['/music', '/music/'], bootMusic); }
}
Exura.module(PageMusic);

// <body>: the loader — unknown paths fall back to the Studio
class Pages {
  static start() {
    Exura.dom('body').attr('dark', '');
    const known = ['/', '/index.php', '/narrator', '/narrator/', '/music', '/music/'];
    if (!known.includes(location.pathname)) history.replaceState(null, '', '/' + location.search);
    PageStudio.start();
    PageNarrator.start();
    PageMusic.start();
  }
}

document.addEventListener('DOMContentLoaded', () => Pages.start());
  </script>
</body>
</html>