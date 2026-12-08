// Item 1 (7 Dec night): style-work A/B for a CSS-only change. Guest, throttled phone (4x CPU, 9/1.5 Mbps, 60 ms),
// first visit, alternating A/B. Both modes go through the same in-flight interception (page + our tjs-css files);
// B applies the rewrite. Traced; reports median style recalc ms (UpdateLayoutTree), layout ms, blocking time, LCP.
// Usage: [XF=cards13|fewer16|fewer12] node ab12.mjs <tmp> <runs> <path>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path'; import { has12 } from './xform12.mjs'; import * as X13 from './xform13.mjs';
const [TMP, RUNS, ...PAGES] = process.argv.slice(2); const B = 'https://thejewelsstore.com'; const sleep = ms => new Promise(r => setTimeout(r, ms));
/* XF=cards13 | fewer16 | fewer12 (xform13.mjs) */ const X = process.env.XF ? X13[process.env.XF] : has12; const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ab12-' + Date.now()) });
const res = {}; const seen = {};
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  for (let a = 0; a < 3; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage();
    try {
      await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
      const cdp = await p.createCDPSession();
      await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }, { urlPattern: B + '/wp-content/uploads/tjs-css/*', resourceType: 'Stylesheet', requestStage: 'Response' }] });
      cdp.on('Fetch.requestPaused', async e => {
        try {
          if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId });
          const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const t = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body;
          const doc = e.resourceType === 'Document'; const t2 = mode === 'B' ? (doc ? X.htmlX(t) : X.cssX(t)) : t;
          if (mode === 'B' && !seen[e.request.url]) { seen[e.request.url] = 1; console.log('rewrite', e.request.url.replace(B, '').slice(0, 70), t2.length - t.length, 'chars'); }
          await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(t2, 'utf8').toString('base64') });
        } catch (err) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} }
      });
      await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.setCacheDisabled', { cacheDisabled: true }); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
      await p.evaluateOnNewDocument(() => { window.__lcp = 0; window.__tbt = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); new PerformanceObserver(l => { for (const e of l.getEntries()) window.__tbt += Math.max(0, e.duration - 50); }).observe({ type: 'longtask', buffered: true }); });
      const file = path.join(TMP, 'ab12-trace.json');
      await p.tracing.start({ path: file, categories: ['devtools.timeline', 'disabled-by-default-devtools.timeline'] });
      await p.goto(B + u, { waitUntil: 'load', timeout: 180000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      await sleep(4000); const m = await p.evaluate(() => ({ lcp: Math.round(window.__lcp), tbt: Math.round(window.__tbt), aed: document.body.classList.contains('tjs-aed-now'), pad: getComputedStyle(document.body).paddingTop, sym: getComputedStyle(document.querySelector('.woocommerce-Price-currencySymbol') || document.body).marginLeft, cards: document.querySelectorAll('.rtsb-col-grid').length, els: document.querySelectorAll('*').length, h: document.documentElement.scrollHeight }));
      await p.tracing.stop();
      const ev = JSON.parse(fs.readFileSync(file, 'utf8')).traceEvents; const main = ev.filter(x => x.name === 'thread_name' && x.args?.name === 'CrRendererMain').map(x => x.pid + ':' + x.tid);
      m.style = 0; m.layout = 0; for (const x of ev) if (x.ph === 'X' && main.includes(x.pid + ':' + x.tid)) { if (x.name === 'UpdateLayoutTree') m.style += x.dur / 1000; else if (x.name === 'Layout') m.layout += x.dur / 1000; }
      m.style = Math.round(m.style); m.layout = Math.round(m.layout);
      (res[u] ??= { A: [], B: [] })[mode].push(m); await c.close(); break;
    } catch (e) { await c.close(); if (a === 2) throw e; await sleep(8000); }
  }
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const [u, r] of Object.entries(res)) for (const k of ['A', 'B']) console.log(u.slice(0, 44).padEnd(44), k === 'A' ? 'now   ' : 'change', ['style', 'layout', 'tbt', 'lcp'].map(x => x + ' ' + med(r[k].map(v => v[x]))).join(' / '), '| cards', r[k][0].cards, 'elements', r[k][0].els, 'height', r[k][0].h, '| style runs', r[k].map(v => v.style).join(','));
