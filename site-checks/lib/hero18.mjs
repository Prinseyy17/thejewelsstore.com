// 8 Dec: tablet sizes for the video hero (768 / 820 / 1024 portrait and 1024 / 1180 landscape). Same checks as hero17.mjs.
// file loaded, does the pause button work, any JS errors, how many bytes, when the headline painted; screenshots of each.
// Usage: MSYS_NO_PATHCONV=1 node hero17.mjs <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const B = 'https://thejewelsstore.com/?nocache=' + Date.now(); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero17-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required'] });
const runs = [
  { name: 'tablet-768', vp: { width: 768, height: 1024, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
  { name: 'tablet-820', vp: { width: 820, height: 1180, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
  { name: 'tablet-1024p', vp: { width: 1024, height: 1366, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
  { name: 'tablet-1024l', vp: { width: 1024, height: 768, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
  { name: 'tablet-1180l', vp: { width: 1180, height: 820, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
];
const _old = [
  // old runs kept out:
  { name: 'desktop', vp: { width: 1440, height: 900 } },
  { name: 'phone', vp: { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true } },
  { name: 'reduced-motion', vp: { width: 1440, height: 900 }, reduce: true },
];
for (const R of runs) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(R.vp);
  if (R.reduce) await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 100)));
  let bytes = 0, vids = []; p.on('response', async r => { const u = r.url(); const l = +(r.headers()['content-length'] || 0); bytes += l; if (/\.mp4/.test(u)) vids.push(u.split('/').pop() + ' ' + r.status() + ' ' + (l / 1048576).toFixed(2) + 'MB'); });
  await p.goto(B, { waitUntil: 'load', timeout: 120000 });
  await p.evaluate(() => { document.querySelectorAll('.cky-consent-container,.cky-overlay').forEach(e => e.remove()); });
  await sleep(4500);
  const st = await p.evaluate(() => { const s = document.querySelector('[data-tjs-hv]'); if (!s) return null; const v = s.querySelector('.hv'), b = s.querySelector('.hv-btn'); const r = s.getBoundingClientRect(); const lcp = performance.getEntriesByType('largest-contentful-paint'); const fcp = performance.getEntriesByName('first-contentful-paint')[0];
    return { playing: s.classList.contains('is-playing'), src: (v.currentSrc || '').split('/').pop(), t: +v.currentTime.toFixed(2), paused: v.paused, btn: !b.hidden, h: Math.round(r.height), w: Math.round(r.width), media: !!s.querySelector('.media'), h1: s.querySelector('h1')?.textContent, h1size: getComputedStyle(s.querySelector('h1')).fontSize, btns: [...s.querySelectorAll('.btn')].map(a => a.textContent + ':' + getComputedStyle(a).backgroundColor), bg: getComputedStyle(s).backgroundImage.slice(0, 90), fcp: fcp && Math.round(fcp.startTime), scrollW: document.documentElement.scrollWidth, vw: innerWidth }; });
  await p.screenshot({ path: path.join(OUT, `hero-video-${R.name}-2026-12-08.png`) });
  let pause = null;
  if (st && st.btn) { await p.click('[data-tjs-hv] .hv-btn'); await sleep(600); pause = await p.evaluate(() => { const v = document.querySelector('[data-tjs-hv] .hv'); const b = document.querySelector('[data-tjs-hv] .hv-btn'); return { paused: v.paused, label: b.getAttribute('aria-label') }; }); }
  console.log(R.name, JSON.stringify(st), '\n  videos', vids.join(', ') || 'none', '| pause', JSON.stringify(pause), '| ~bytes', (bytes / 1048576).toFixed(2) + 'MB', errs.length ? '| JS errors: ' + errs.join('; ') : '| no JS errors');
  await c.close();
}
await br.close();
