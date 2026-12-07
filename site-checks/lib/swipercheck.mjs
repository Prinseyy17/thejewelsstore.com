// Guest check: where is Swiper actually used? Usage: node swipercheck.mjs <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sw-' + Date.now()) });
const PAGES = ['/', '/shop/', '/product-category/rings/', '/product-category/silver/', '/product/14k-white-gold-diamond-ribbon-pendant/', '/faqs/', '/shopping-cart/', '/my-checkout/', '/about-us/', '/contact-us/', '/gift-ideas-your-girlfriend-will-actually-love/'];
for (const u of PAGES) {
  const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 });
  await p.evaluateOnNewDocument(() => { let S; window.__sw = 0; Object.defineProperty(window, 'Swiper', { configurable: true, get() { return S; }, set(v) { S = new Proxy(v, { construct(t, a) { window.__sw++; window.__swEl = (window.__swEl || []).concat([(a[0] && (a[0].className || a[0])) + '']); return Reflect.construct(t, a); } }); } }); });
  for (let a = 0; a < 3; a++) { try { const r = await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 90000 }); if (/sgcaptcha/.test(p.url())) throw 1; break; } catch (e) { await sleep(8000); } }
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } }); await sleep(2500);
  const r = await p.evaluate(() => ({ status: document.title.slice(0, 30), news: window.__sw, els: (window.__swEl || []).map(s => s.slice(0, 50)), swiperEls: document.querySelectorAll('.swiper, .swiper-container').length, init: document.querySelectorAll('.swiper-initialized, .swiper-container-initialized').length, slick: document.querySelectorAll('.slick-initialized').length, blockLib: !!document.getElementById('wp-block-library-css') }));
  console.log(u.padEnd(48), JSON.stringify(r)); await p.close();
}
await br.close();
