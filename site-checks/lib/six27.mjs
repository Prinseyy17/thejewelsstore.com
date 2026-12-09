// 9 Dec: probe for the six-item list: phone product photo height, floating buttons vs card controls, brooch shape default, phone numbers shown, category loading veil. Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'six27-' + Date.now()) });
const phone = { width: 390, height: 844, isMobile: true, hasTouch: true };
const open = async (u, vp = phone) => { const p = await br.newPage(); await p.setViewport(vp); await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000); return p; };
// 1 product page on phone
for (const id of [4844, 4988, 4937]) { const p = await open('https://thejewelsstore.com/?p=' + id);
  console.log('1 product', id, await p.evaluate(() => { const r = s => { const e = document.querySelector(s); if (!e) return null; const b = e.getBoundingClientRect(); return Math.round(b.top + scrollY) + '+' + Math.round(b.height); };
    const img = [...document.querySelectorAll('.woocommerce-product-gallery img, .rtsb-product-images img, [class*=gallery] img')].filter(i => i.getBoundingClientRect().width > 200)[0];
    return JSON.stringify({ img: img ? Math.round(img.getBoundingClientRect().top + scrollY) + '+' + Math.round(img.getBoundingClientRect().height) + ' ' + img.closest('[class]').className.slice(0, 60) : null, title: r('h1'), price: r('.price, .rtsb-product-price'), cart: r('.single_add_to_cart_button'), gallery: r('.woocommerce-product-gallery, .rtsb-product-images') }); }));
  if (id === 4844) await p.screenshot({ path: path.join(OUT, 'six-product-phone.png') }); await p.close(); }
// 2 floating buttons vs card controls on shop (phone)
{ const p = await open('https://thejewelsstore.com/shop/'); await p.evaluate(() => scrollTo(0, 900)); await sleep(1200);
  console.log('2 floats', await p.evaluate(() => { const fl = [...document.querySelectorAll('body *')].filter(e => getComputedStyle(e).position === 'fixed' && e.getBoundingClientRect().width < 90 && e.getBoundingClientRect().width > 30 && e.getBoundingClientRect().top > 400).map(e => { const b = e.getBoundingClientRect(); return [e.tagName + '#' + e.id + '.' + String(e.className).slice(0, 50), Math.round(b.left), Math.round(b.top), Math.round(b.width), Math.round(b.height), getComputedStyle(e).zIndex]; });
    const ctl = [...document.querySelectorAll('.rtsb-product-btn, .rtsb-action-btn, [class*=wishlist] a, [class*=quick-view], [class*=compare]')].filter(e => { const b = e.getBoundingClientRect(); return b.width > 10 && b.top > 0 && b.bottom < innerHeight; }).slice(0, 6).map(e => { const b = e.getBoundingClientRect(); return [String(e.className).slice(0, 40), Math.round(b.left), Math.round(b.top), Math.round(b.width)]; });
    return JSON.stringify({ fl, ctl, vw: innerWidth }); }));
  await p.screenshot({ path: path.join(OUT, 'six-shop-phone.png') }); await p.close(); }
// 4 brooch configurator
{ const p = await open('https://thejewelsstore.com/?p=4988');
  console.log('4 brooch', await p.evaluate(() => { const box = document.querySelector('.tjs-go'); const t = box ? box.innerText.replace(/\s+/g, ' ').slice(0, 900) : 'no .tjs-go'; const desc = (document.querySelector('.woocommerce-product-details__short-description, .tjs-specs') || {}).innerText; return t + '\n   SPECS/DESC: ' + (desc || '').replace(/\s+/g, ' ').slice(0, 400); }));
  await p.close(); }
// 5 phone numbers on pages
for (const u of ['https://thejewelsstore.com/', 'https://thejewelsstore.com/?p=4844', 'https://thejewelsstore.com/contact/', 'https://thejewelsstore.com/shop/']) { const p = await open(u);
  console.log('5 numbers', u.replace('https://thejewelsstore.com', ''), await p.evaluate(() => { const h = document.documentElement.outerHTML; const m = {}; (h.match(/(\+?971|0)[\s-]?(\(0\))?[\s-]?(4|5\d)[\s-]?\d{3}[\s-]?\d{4}/g) || []).forEach(x => { const k = x.replace(/\D/g, '').replace(/^0/, '971'); m[k] = (m[k] || 0) + 1; }); const tel = [...document.querySelectorAll('a[href^="tel:"], a[href*="wa.me"], a[href*="whatsapp"]')].map(a => a.getAttribute('href').replace(/\?.*/, '')).filter((v, i, a) => a.indexOf(v) === i); return JSON.stringify({ m, tel }); })); await p.close(); }
// 6 category first load veil
{ const p = await br.newPage(); await p.setViewport(phone); const t0 = Date.now(); const samples = [];
  const go = p.goto('https://thejewelsstore.com/product-category/rings/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 });
  for (let i = 0; i < 40; i++) { await sleep(150); try { samples.push([Date.now() - t0, await p.evaluate(() => { const v = [...document.querySelectorAll('body *')].filter(e => { const s = getComputedStyle(e); if (!/fixed|absolute/.test(s.position) || s.display === 'none' || s.visibility === 'hidden' || +s.opacity < 0.2) return false; const b = e.getBoundingClientRect(); return b.width >= innerWidth * 0.9 && b.height >= innerHeight * 0.8; }).map(e => e.tagName + '#' + e.id + '.' + String(e.className).slice(0, 60) + ' op' + getComputedStyle(e).opacity + ' z' + getComputedStyle(e).zIndex); return v.join(' | ') || '-'; })]); } catch (e) { samples.push([Date.now() - t0, 'nav']); } }
  await go; const seen = {}; samples.forEach(([t, v]) => { if (!(v in seen)) seen[v] = [t, t]; seen[v][1] = t; }); console.log('6 veil', JSON.stringify(seen, null, 1)); await p.close(); }
await br.close();
