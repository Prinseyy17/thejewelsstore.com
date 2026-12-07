// Swiper use in quick view and in a filled cart/checkout (guest; orders blocked)
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sw2-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 });
await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|wc\/store\/v1\/checkout|place_order/.test(r.url() + (r.postData() || ''))) r.abort(); else r.continue(); });
await p.evaluateOnNewDocument(() => { let S; window.__sw = 0; Object.defineProperty(window, 'Swiper', { configurable: true, get() { return S; }, set(v) { S = new Proxy(v, { construct(t, a) { window.__sw++; window.__swEl = (window.__swEl || []).concat([(a[0] && (a[0].className || a[0])) + '']); return Reflect.construct(t, a); } }); } }); });
const go = async u => { for (let a = 0; a < 3; a++) { try { await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 90000 }); if (/sgcaptcha/.test(p.url())) throw 1; return; } catch (e) { await sleep(8000); } } };
const rep = async t => console.log(t.padEnd(22), JSON.stringify(await p.evaluate(() => ({ news: window.__sw, els: (window.__swEl || []).map(s => s.slice(0, 45)), qvSwiper: document.querySelectorAll('[class*=quick] .swiper, .rtsb-modal .swiper, [class*=modal] .swiper').length }))));
for (const u of ['/product-category/silver/', '/shop/']) {
  await go(u); await sleep(2000); await p.evaluate(() => document.getElementById('cookiez-banner')?.remove());
  await p.evaluate(() => { const w = document.querySelector('.rtsb-quick-view'); const b = w.querySelector('a,button,[data-id]') || w; b.click(); }); await sleep(5000); await rep('QV ' + u);
}
await go('/product/14k-white-gold-diamond-ribbon-pendant/'); await sleep(2000);
await p.evaluate(() => { document.getElementById('cookiez-banner')?.remove(); document.querySelector('form.cart .single_add_to_cart_button').click(); }); await sleep(5000);
console.log('cart items', await p.evaluate(async () => (await (await fetch('/wp-json/wc/store/v1/cart')).json()).items_count));
await go('/shopping-cart/'); await sleep(2500); await rep('cart (1 item)');
await go('/my-checkout/'); await sleep(3000); await rep('checkout (1 item)');
await br.close();
