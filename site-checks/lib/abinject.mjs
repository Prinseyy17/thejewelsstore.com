// Live inverse A/B on a throttled phone: both modes get the page HTML through the same path (fetched by Node, as a guest);
// mode A puts back the files the live change removed (the "before"), mode B serves the page as it now is.
// Usage: node abinject.mjs <tmp> <runs> <path> [<path>...]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, RUNS, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const blog = await (await fetch(B + '/faqs/')).text();
const swCss = (blog.match(/<link[^>]+id='swiper-css'[^>]*>/) || [''])[0], swJs = (blog.match(/<script[^>]+id="swiper-js"[^>]*><\/script>/) || [''])[0];
const blk = (await (await fetch(B + '/gift-ideas-your-girlfriend-will-actually-love/')).text()).match(/<link[^>]+id='wp-block-library-css'[^>]*>/)[0];
const restore = (h, u) => { let o = h; if (!/id='wp-block-library-css'/.test(o)) o = o.replace(/<link rel='stylesheet'/, blk + '\n<link rel=\'stylesheet\''); if (/shopping-cart|my-checkout/.test(u)) { if (!/id='swiper-css'/.test(o)) o = o.replace('</head>', swCss + '\n</head>'); if (!/swiper\.min\.js/.test(o)) o = o.replace(/(<script[^>]+id="elementor-frontend-js")/, swJs + '\n$1'); } return o; };
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'abi-' + Date.now()) });
const res = {}; let checked = {};
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  const html0 = await (await fetch(B + u)).text(); const html = mode === 'A' ? restore(html0, u) : html0;
  if (!checked[u]) { checked[u] = 1; console.log(u, 'restored adds', html.length - html0.length, 'bytes of tags'); }
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|place_order/.test(r.url() + (r.postData() || ''))) return r.abort(); if (r.isNavigationRequest() && r.url() === B + u) return r.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: html }); r.continue(); });
  p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  await p.evaluateOnNewDocument(() => { window.__lcp = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); });
  await p.goto(B + u, { waitUntil: 'load', timeout: 180000 }).catch(() => {}); await sleep(2500);
  const m = await p.evaluate(() => { const n = performance.getEntriesByType('navigation')[0]; const f = performance.getEntriesByName('first-contentful-paint')[0]; return { fcp: Math.round(f ? f.startTime : 0), lcp: Math.round(window.__lcp), load: Math.round(n.loadEventEnd) }; });
  (res[u] ??= { A: [], B: [] })[mode].push({ ...m, errs: errs.length }); await c.close();
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const [u, r] of Object.entries(res)) for (const k of ['A', 'B']) console.log(u.padEnd(48), k === 'A' ? 'before' : 'now   ', ['fcp', 'lcp', 'load'].map(x => x + ' ' + med(r[k].map(v => v[x]))).join(' / '), 'errors', r[k].reduce((s, v) => s + v.errs, 0));
