// Step 8 (late style blocks printed with the page). Interleaved A/B on a throttled phone (4x CPU, 9/1.5 Mbps, 60 ms). The real page response is rewritten in flight
// (CDP Fetch, response stage), so both modes take the same path and cart/checkout keep their session (one piece in the
// basket, added before throttling). Places no orders. Usage: node abjs.mjs <tmp> <runs> <xform> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path'; import { lean8 } from './xform8.mjs'; import { rail10 } from './xform10.mjs'; import { filt11 } from './xform11.mjs'; const FILE_URL = 'https://none.invalid/'; const store = {};
const [TMP, RUNS, X, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const XF = { lean8, rail10, filt11, q8: h => h }; // q8: no rewrite; A/B use the live flags ?tjs_pre_off=1 / ?tjs_pre=1
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'abjs8-' + Date.now()) });
const res = {}; const seen = {};
async function addPiece(p) {
  await p.goto(B + '/product/14k-white-gold-diamond-ribbon-pendant/', { waitUntil: 'domcontentloaded', timeout: 120000 });
  const id = await p.evaluate(() => document.querySelector('form.cart [name=add-to-cart], form.cart button[name=add-to-cart]')?.value);
  return p.evaluate(async id => { const f = new FormData(); f.set('product_id', id); f.set('quantity', '1'); await fetch('/?wc-ajax=add_to_cart', { method: 'POST', body: f }); return (await (await fetch('/wp-json/wc/store/v1/cart')).json()).items_count; }, id);
}
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  let m;
  for (let a = 0; a < 4; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
    try {
      await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
      let items = null; if (/^\/(shopping-cart|my-checkout|checkout)\//.test(u)) items = await addPiece(p);
      const cdp = await p.createCDPSession();
      await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }, { urlPattern: FILE_URL, requestStage: 'Request' }, { urlPattern: '*', resourceType: 'XHR', requestStage: 'Request' }, { urlPattern: '*', resourceType: 'Fetch', requestStage: 'Request' }] });
      cdp.on('Fetch.requestPaused', async e => {
        try {
          if (e.responseStatusCode === undefined) { // request stage: serve the test file; block order placement
            if (e.request.url === FILE_URL) return cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: 200, responseHeaders: [{ name: 'Content-Type', value: 'application/javascript; charset=UTF-8' }, { name: 'Cache-Control', value: 'max-age=31536000' }], body: Buffer.from(store.body || '', 'utf8').toString('base64') });
            if (e.request.method === 'POST' && /wc-ajax=checkout|place_order|store\/v1\/checkout/.test(e.request.url + (e.request.postData || ''))) return cdp.send('Fetch.failRequest', { requestId: e.requestId, errorReason: 'BlockedByClient' });
            return cdp.send('Fetch.continueRequest', { requestId: e.requestId });
          }
          if (e.responseStatusCode >= 300 && e.responseStatusCode < 400) { if (!seen['r' + u]) { seen['r' + u] = 1; console.log(u, 'redirect', e.responseStatusCode, (e.responseHeaders || []).find(x => /^location$/i.test(x.name))?.value); } return cdp.send('Fetch.continueRequest', { requestId: e.requestId }); }
          const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); let h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body;
          const h2 = mode === 'B' ? XF[X](h, u) : h; if (mode === 'B' && !seen[u]) { seen[u] = 1; console.log(u, 'rewrite removes', h.length - h2.length, 'bytes', items !== null ? '(basket ' + items + ')' : ''); }
          const hdr = (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name));
          await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: hdr, body: Buffer.from(h2, 'utf8').toString('base64') });
        } catch (err) { console.log('rewrite failed', u, mode, String(err).slice(0, 160)); try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} }
      });
      await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
      p.on('pageerror', e => errs.push(e.message.slice(0, 90)));
      await p.evaluateOnNewDocument(() => { window.__lcp = 0; window.__tbt = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); new PerformanceObserver(l => { for (const e of l.getEntries()) window.__tbt += Math.max(0, e.duration - 50); }).observe({ type: 'longtask', buffered: true }); });
      await p.goto(B + u + (X === 'q8' ? (mode === 'A' ? '?tjs_pre_off=1' : '?tjs_pre=1') : ''), { waitUntil: 'load', timeout: 180000 });
      if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      m = await p.evaluate(() => { const n = performance.getEntriesByType('navigation')[0]; const f = performance.getEntriesByName('first-contentful-paint')[0]; return { fcp: Math.round(f ? f.startTime : 0), lcp: Math.round(window.__lcp), load: Math.round(n.loadEventEnd), tbt: Math.round(window.__tbt) }; });
      await sleep(4000);
      if (run === 0) await p.screenshot({ path: path.join(TMP, 'ab8-' + u.replace(/\W+/g, '_') + '-' + mode + '.png') });
      m.check = await p.evaluate(() => ({ pre: document.querySelectorAll('style[data-tjs-pre]').length, dupIds: [...document.querySelectorAll('style[id^=tjs-]')].map(s => s.id).filter((x, i, a) => a.indexOf(x) !== i).length, html: document.documentElement.className.split(/\s+/).filter(c => /tjs/.test(c)).sort().join(' '), body: document.body.className.split(/\s+/).filter(c => /tjs/.test(c)).sort().join(' '), tjsEls: document.querySelectorAll('[class*=tjs]').length, styles: document.querySelectorAll('style').length, polish: !!window.__tjsPolishLoaded, countrySelect: !!document.querySelector('#billing_country + .select2-container, #billing_country ~ .select2'), checkoutForm: !!document.querySelector('form.checkout'), cartRows: document.querySelectorAll('.cart_item, .woocommerce-cart-form__cart-item').length, scripts: document.scripts.length, s2: document.querySelectorAll('.select2-container').length, country: document.querySelector('#billing_country')?.tagName + ':' + document.querySelector('#billing_country')?.className }));
      m.errs = errs; await c.close(); break;
    } catch (e) { await c.close(); if (a === 3) throw e; await sleep(8000); }
  }
  (res[u] ??= { A: [], B: [] })[mode].push(m);
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const [u, r] of Object.entries(res)) for (const k of ['A', 'B']) console.log(u.slice(0, 40).padEnd(40), k === 'A' ? 'now   ' : 'change', ['fcp', 'lcp', 'load', 'tbt'].map(x => x + ' ' + med(r[k].map(v => v[x]))).join(' / '), '|', JSON.stringify(r[k][0].check), '| errors', JSON.stringify([...new Set(r[k].flatMap(v => v.errs))]).slice(0, 200));
