// Cart + checkout (1 item) with and without Swiper files, throttled phone, interleaved. Orders blocked.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, RUNS] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const rx = /swiper\/v8\/(css\/)?swiper\.min\.(css|js)/;
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sc-' + Date.now()) });
const res = {};
for (let run = 0; run < +RUNS; run++) for (const mode of (run % 2 ? ['B', 'A'] : ['A', 'B'])) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|wc\/store\/v1\/checkout|place_order/.test(r.url() + (r.postData() || ''))) return r.abort(); if (mode === 'B' && rx.test(r.url()) && !/\/product\//.test(p.url())) return r.abort(); r.continue(); });
  p.on('pageerror', e => errs.push(p.url().split('/')[3] + ': ' + e.message.slice(0, 80)));
  await p.goto('https://thejewelsstore.com/product/14k-white-gold-diamond-ribbon-pendant/', { waitUntil: 'networkidle2', timeout: 120000 }); await sleep(1500);
  await p.evaluate(() => { document.getElementById('cookiez-banner')?.remove(); document.querySelector('form.cart .single_add_to_cart_button').click(); }); await sleep(5000);
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  for (const u of ['/shopping-cart/', '/my-checkout/']) {
    await p.evaluateOnNewDocument(() => { window.__lcp = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) window.__lcp = e.startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); });
    await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'load', timeout: 180000 }); await sleep(3000);
    const m = await p.evaluate(() => { const n = performance.getEntriesByType('navigation')[0]; const f = performance.getEntriesByName('first-contentful-paint')[0]; const sw = [...document.scripts].some(s => /swiper/.test(s.src)); return { fcp: Math.round(f ? f.startTime : 0), lcp: Math.round(window.__lcp), load: Math.round(n.loadEventEnd), items: document.querySelectorAll('.cart_item, .woocommerce-cart-form__cart-item, .rtsb-cart-item, tr.cart_item').length, placeOrder: !!document.querySelector('#place_order'), pays: document.querySelectorAll('.wc_payment_method').length, total: (document.querySelector('.order-total .amount, .order-total td') || {}).textContent?.trim() }; });
    (res[u] ??= { A: [], B: [] })[mode].push(m);
  }
  res.errs = (res.errs || []).concat(errs.map(e => mode + ' ' + e)); await c.close();
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return s[Math.floor(s.length / 2)]; };
for (const u of ['/shopping-cart/', '/my-checkout/']) for (const k of ['A', 'B']) { const r = res[u][k]; console.log(u.padEnd(16), k === 'A' ? 'with Swiper   ' : 'without Swiper', ['fcp', 'lcp', 'load'].map(x => x + ' ' + med(r.map(v => v[x]))).join(' / '), '| last:', JSON.stringify((({ items, placeOrder, pays, total }) => ({ items, placeOrder, pays, total }))(r[r.length - 1]))); }
console.log('errors:', JSON.stringify([...new Set(res.errs)]));
