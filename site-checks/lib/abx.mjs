// Interleaved A/B on a throttled phone with HTML rewrites. Both modes fetch the page HTML through Node as a guest.
// Usage: node abx.mjs <tmp> <runs> <lean5|ally|both> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path'; import { lean5, allyDelay, preloadMain } from './xform5.mjs';
const [TMP, RUNS, X, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const xf = (h, u) => X === 'lean5' ? lean5(h, u) : X === 'ally' ? allyDelay(h) : X === 'preload' ? preloadMain(h) : allyDelay(lean5(h, u));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'abx-' + Date.now()) });
const res = {}; const seen = {};
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  const h0 = await (await fetch(B + u)).text(); const html = mode === 'B' ? xf(h0, u) : h0;
  if (mode === 'B' && !seen[u]) { seen[u] = 1; console.log(u, 'rewrite changes', h0.length - html.length, 'bytes'); }
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|place_order/.test(r.url() + (r.postData() || ''))) return r.abort(); if (r.isNavigationRequest() && r.url() === B + u) return r.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: html }); r.continue(); });
  p.on('pageerror', e => errs.push(e.message.slice(0, 90)));
  await p.evaluateOnNewDocument(() => { window.__lcp = 0; window.__tbt = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); new PerformanceObserver(l => { for (const e of l.getEntries()) window.__tbt += Math.max(0, e.duration - 50); }).observe({ type: 'longtask', buffered: true }); });
  await p.goto(B + u, { waitUntil: 'load', timeout: 180000 }).catch(() => {});
  const m = await p.evaluate(() => { const n = performance.getEntriesByType('navigation')[0]; const f = performance.getEntriesByName('first-contentful-paint')[0]; return { fcp: Math.round(f ? f.startTime : 0), lcp: Math.round(window.__lcp), load: Math.round(n.loadEventEnd), tbt: Math.round(window.__tbt) }; });
  await sleep(7000); m.ally = await p.evaluate(() => !!document.querySelector('#ea11y-root') && !!window.ea11yWidget?.widget);
  (res[u] ??= { A: [], B: [] })[mode].push({ ...m, errs }); await c.close();
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const [u, r] of Object.entries(res)) for (const k of ['A', 'B']) console.log(u.slice(0, 46).padEnd(46), k === 'A' ? 'now   ' : 'change', ['fcp', 'lcp', 'load', 'tbt'].map(x => x + ' ' + med(r[k].map(v => v[x]))).join(' / '), '| ally ok', r[k].filter(v => v.ally).length + '/' + r[k].length, '| errors', JSON.stringify([...new Set(r[k].flatMap(v => v.errs))]).slice(0, 200));
