#!/usr/bin/env node
/*
 * C I N E V A — headless renderer
 *
 *   node tools/render.mjs --id=hello-cineva --format=mp4 [--php=php] [--url=http://127.0.0.1:8000]
 *
 * Starts a private PHP server (unless --url is given), opens the Studio in headless
 * Chromium, and runs the same deterministic export the "Render video" button runs:
 * every frame drawn by the engine → render API → FFmpeg. Progress goes to stderr;
 * the result is one JSON line on stdout: {"ok":true,"path":"...","bytes":123,...}
 * Called by `php cast render` and the MCP tool `cineva_render_composition`.
 */
import { spawn } from 'node:child_process';
import { createRequire } from 'node:module';
import { createServer } from 'node:net';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const args = Object.fromEntries(process.argv.slice(2).map((a) => {
  const [k, ...v] = a.replace(/^--/, '').split('=');
  return [k, v.length ? v.join('=') : '1'];
}));

const log = (message) => process.stderr.write(`${message}\n`);
const finish = (result, code = 0) => {
  process.stdout.write(`${JSON.stringify(result)}\n`);
  process.exit(code);
};

if (!args.id) finish({ ok: false, error: 'Usage: node tools/render.mjs --id=<composition> [--format=mp4]' }, 1);
const format = args.format || 'mp4';

/* Playwright (or playwright-core): the project's own install first, then a global one */
let chromium;
const require = createRequire(path.join(root, 'package.json'));
for (const name of ['playwright', 'playwright-core']) {
  try { ({ chromium } = require(name)); break; } catch { /* next */ }
  try { ({ chromium } = await import(name)); break; } catch { /* next */ }
}
if (!chromium) {
  finish({ ok: false, error: 'Playwright is not installed. In the Cineva folder run: npm install' }, 1);
}

/* A browser: CINEVA_CHROMIUM, Playwright's own Chromium, then the installed Chrome or Edge */
async function launchBrowser() {
  const tries = [];
  if (process.env.CINEVA_CHROMIUM) tries.push(['CINEVA_CHROMIUM', { executablePath: process.env.CINEVA_CHROMIUM }]);
  tries.push(['Playwright Chromium', {}], ['Google Chrome', { channel: 'chrome' }], ['Microsoft Edge', { channel: 'msedge' }]);
  const failed = [];
  for (const [label, options] of tries) {
    try {
      const b = await chromium.launch({ headless: true, ...options });
      log(`browser ${label}`);
      return b;
    } catch (e) {
      failed.push(`${label}: ${e.message.split('\n')[0]}`);
    }
  }
  throw new Error(`No browser could start. Run: npx playwright install chromium (or install Chrome / Edge). Tried — ${failed.join(' | ')}`);
}

const freePort = () => new Promise((done, fail) => {
  const srv = createServer();
  srv.unref();
  srv.on('error', fail);
  srv.listen(0, '127.0.0.1', () => {
    const { port } = srv.address();
    srv.close(() => done(port));
  });
});

let server = null;
let browser = null;
const cleanup = async () => {
  if (browser) await browser.close().catch(() => {});
  if (server) server.kill();
};
process.on('SIGINT', async () => { await cleanup(); process.exit(130); });

try {
  let base = args.url;
  if (!base) {
    const port = await freePort();
    base = `http://127.0.0.1:${port}`;
    server = spawn(args.php || 'php', [
      '-d', 'post_max_size=512M', '-d', 'memory_limit=1024M', '-d', 'max_execution_time=0',
      '-S', `127.0.0.1:${port}`, '-t', path.join(root, 'public'), path.join(root, 'public', 'index.php'),
    ], { cwd: root, stdio: 'ignore', env: { ...process.env, CINEVA_URL: base } });
    // wait until the API answers
    for (let i = 0; i < 50; i++) {
      try {
        const res = await fetch(`${base}/api/status`);
        if (res.ok) break;
      } catch { /* not yet */ }
      await new Promise((r) => setTimeout(r, 100));
    }
  }
  log(`studio  ${base}/?composition=${args.id}`);

  browser = await launchBrowser();
  const page = await browser.newPage();
  page.on('pageerror', (e) => log(`page error: ${e.message}`));

  let last = -1;
  await page.exposeFunction('cinevaProgress', ({ phase, frame, total, ratio }) => {
    const pct = Math.floor(ratio * 100);
    if (pct >= last + 5 || phase !== 'frames') {
      last = pct;
      log(`${String(pct).padStart(3)}%  ${phase}${phase === 'frames' ? ` ${frame}/${total}` : ''}`);
    }
  });

  await page.goto(`${base}/?composition=${encodeURIComponent(args.id)}`, { waitUntil: 'load' });
  const result = await page.evaluate(async ({ id, format }) => {
    await window.CinevaStudio.ready;
    const studio = window.CinevaStudio.studio;
    if (!studio.composition || studio.composition.id !== id) throw new Error(`Composition "${id}" could not be loaded`);
    return window.CinevaStudio.render(format, (p) => window.cinevaProgress(p));
  }, { id: args.id, format });

  await cleanup();
  finish({
    ok: true,
    job: result.job,
    format: result.format,
    output: result.output,
    bytes: result.bytes,
    frames: result.totalFrames,
    path: path.join(root, 'storage', 'renders', result.job, result.output),
  });
} catch (e) {
  await cleanup();
  finish({ ok: false, error: e.message.split('\n')[0].slice(0, 600) }, 1);
}
