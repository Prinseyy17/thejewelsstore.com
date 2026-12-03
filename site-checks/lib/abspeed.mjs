// Interleaved A/B speed test on a throttled phone (4x CPU, 4G). A = page as served; B = requests matching RX blocked (simulates not loading them).
// Usage: node abspeed.mjs <tmp> <runs> <regex> <path> [<path>...]   (INVERT=1: B adds the blocked file back instead — not used)
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, RUNS, RX, ...PAGES] = process.argv.slice(2); const rx = new RegExp(RX); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ab-' + Date.now()) });
const res = {};
for (const u of PAGES) { const c = await br.createBrowserContext(); const p = await c.newPage(); await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'load', timeout: 120000 }).catch(() => {}); await c.close(); }
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  await p.setRequestInterception(true); let blocked = 0; p.on('request', r => { if (mode === 'B' && rx.test(r.url())) { blocked++; r.abort(); } else r.continue(); });
  p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  await p.evaluateOnNewDocument(() => { window.__lcp = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); });
  let ok = false; for (let a = 0; a < 3 && !ok; a++) { try { await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'load', timeout: 180000 }); ok = !/sgcaptcha/.test(p.url()); } catch (e) { } if (!ok) await sleep(8000); }
  await sleep(2500);
  const m = await p.evaluate(() => { const n = performance.getEntriesByType('navigation')[0]; const f = performance.getEntriesByName('first-contentful-paint')[0]; return { fcp: Math.round(f ? f.startTime : 0), lcp: Math.round(window.__lcp), dcl: Math.round(n.domContentLoadedEventEnd), load: Math.round(n.loadEventEnd) }; });
  (res[u] ??= { A: [], B: [] })[mode].push({ ...m, blocked, errs: errs.length });
  await c.close();
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const [u, r] of Object.entries(res)) { const row = k => ['fcp', 'lcp', 'dcl', 'load'].map(x => `${x} ${med(r[k].map(v => v[x]))}`).join(' / '); console.log(u.padEnd(40), '\n   A (as now)  ', row('A'), '\n   B (without) ', row('B'), ` blocked ${r.B[0].blocked}, errors A ${r.A.reduce((s, v) => s + v.errs, 0)} B ${r.B.reduce((s, v) => s + v.errs, 0)}`); }
