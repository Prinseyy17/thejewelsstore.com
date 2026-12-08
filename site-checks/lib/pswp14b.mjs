// 8 Dec after the fix: guest, desktop + phone. Non-gallery pages: no .pswp markup, nothing below the footer.
// Product page: clicking the main photo opens the lightbox (.pswp--open).
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pswp14b-' + Date.now()) });
const V = { desktop: { width: 1916, height: 960 }, phone: { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true } };
for (const [vn, vp] of Object.entries(V)) for (const u of ['/', '/about-us/', '/contact-us/', '/cart/', '/shop/', '/product/14k-white-gold-diamond-ribbon-pendant/']) {
  const p = await br.newPage(); await p.setViewport(vp);
  const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  await p.goto('https://thejewelsstore.com' + u + '?v=' + Date.now(), { waitUntil: 'networkidle2', timeout: 120000 });
  const r = await p.evaluate(() => { const ft = document.querySelector('footer.site-footer'); const fb = ft.getBoundingClientRect().bottom + scrollY; const H = document.documentElement.scrollHeight; const el = document.querySelector('.pswp'); return { pswp: !!el, pswpDisplay: el ? getComputedStyle(el).display : null, below: H - Math.round(fb) }; });
  if (/\/product\//.test(u)) { const img = await p.$('.woocommerce-product-gallery__trigger, .woocommerce-product-gallery__image a'); if (img) { await img.click(); await sleep(1500); r.lightboxOpen = await p.evaluate(() => !!document.querySelector('.pswp.pswp--open')); await p.keyboard.press('Escape'); } else r.lightboxOpen = 'no trigger'; }
  r.errors = errs; console.log(vn.padEnd(7), u.padEnd(48), JSON.stringify(r)); await p.close(); }
await br.close();
