// Capture the rendered DOM in many interactive states (guest; orders blocked) for the unused-CSS analysis.
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); fs.mkdirSync(OUT, { recursive: true });
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'st-' + Date.now()) });
let n = 0; const dump = async (p, tag) => { for (let a = 0; a < 3; a++) { try { return await dump1(p, tag); } catch (e) { await sleep(4000); } } console.log('dump failed', tag); }; const dump1 = async (p, tag) => { const h = await p.evaluate(() => { const parts = [document.documentElement.outerHTML]; document.querySelectorAll('*').forEach(e => { if (e.shadowRoot) parts.push(e.shadowRoot.innerHTML); }); return parts.join('\n'); }); fs.writeFileSync(path.join(OUT, `state-${n++}-${tag}.html`), h); };
const clickSel = async (p, sels) => p.evaluate(s => { for (const q of s) { const e = [...document.querySelectorAll(q)].find(x => { const r = x.getBoundingClientRect(); return r.width && r.height; }); if (e) { e.click(); return q; } } return null; }, sels).catch(() => 'click-failed');
for (const [k, vp] of [['desk', { width: 1440, height: 900 }], ['tab', { width: 900, height: 1100, isMobile: true, hasTouch: true }], ['phone', { width: 390, height: 844, isMobile: true, hasTouch: true }]]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(vp);
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|place_order/.test(r.url() + (r.postData() || ''))) r.abort(); else r.continue(); });
  const go = async u => { for (let a = 0; a < 4; a++) { try { await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 }); if (!/sgcaptcha/.test(p.url())) { await sleep(2500); await p.evaluate(() => 1); return; } } catch (e) { } await sleep(8000); } };
  const log = [];
  await go('/'); await dump(p, k + '-home');
  log.push(await clickSel(p, ['.tjs-mm-burger', '.tjs-burger', '[class*=burger]', '.velvet-mobile-menu-toggle', '.menu-toggle', '[aria-label*=menu i]'])); await sleep(1500); await dump(p, k + '-home-menu');
  await go('/'); log.push(await clickSel(p, ['[class*=search-toggle]', '.tjs-search-btn', '[aria-label*=search i]', '.search-icon'])); await sleep(1200);
  const inp = await p.$('input[type=search]:not([hidden]), input[name=s]'); if (inp) { try { await inp.type('ring', { delay: 60 }); } catch (e) { } await sleep(3000); } await dump(p, k + '-home-search');
  await go('/shop/'); await dump(p, k + '-shop');
  log.push(await clickSel(p, ['.tjs-filter-btn', '[class*=filter-toggle]', '[class*=filter-btn]', '.rtsb-filter-toggle', 'button[class*=filter]'])); await sleep(1500); await dump(p, k + '-shop-filter');
  await go('/product-category/silver/'); await p.evaluate(() => document.getElementById('cookiez-banner')?.remove());
  log.push(await clickSel(p, ['.rtsb-quick-view a', '.rtsb-quick-view button', '.rtsb-quick-view'])); await sleep(4500); await dump(p, k + '-quickview');
  await go('/product-category/silver/'); log.push(await clickSel(p, ['.rtsb-product a.add_to_cart_button', 'a.add_to_cart_button', '.rtsb-add-to-cart-btn'])); await sleep(4500); await dump(p, k + '-card-added');
  log.push(await clickSel(p, ['.rtsb-mini-cart', '[class*=mini-cart] a', '.tjs-cart-btn', '[class*=cart-icon]', 'a[href*=shopping-cart]'])); await sleep(2500); await dump(p, k + '-minicart');
  await go('/product/14k-white-gold-diamond-ribbon-pendant/'); await p.evaluate(() => document.getElementById('cookiez-banner')?.remove()); await dump(p, k + '-product');
  log.push(await clickSel(p, ['form.cart .single_add_to_cart_button'])); await sleep(4500); await dump(p, k + '-product-added');
  log.push(await clickSel(p, ['.rtwpvg-trigger', '[class*=zoom] a', '.woocommerce-product-gallery__trigger'])); await sleep(2500); await dump(p, k + '-product-lightbox');
  await go('/product/18k-white-gold-oval-and-pear-diamond-three-stone-ring/'); await dump(p, k + '-quote-product');
  log.push(await clickSel(p, ['[class*=quote] a', 'a[href*=wa\.me]', '[class*=whatsapp]'])); await sleep(1500); await dump(p, k + '-quote-click');
  await go('/shopping-cart/'); await dump(p, k + '-cart');
  await p.evaluate(() => { const i = document.querySelector('#coupon_code, input[name=coupon_code]'); if (i) { i.value = 'NOSUCHCODE'; } document.querySelector('[name=apply_coupon]')?.click(); }); await sleep(4000); await dump(p, k + '-cart-coupon');
  await go('/my-checkout/'); await dump(p, k + '-checkout');
  await p.evaluate(() => { document.querySelectorAll('.validate-required input').forEach(i => { i.focus(); i.blur(); i.dispatchEvent(new Event('change', { bubbles: true })); }); document.querySelector('.wc_payment_method:nth-child(2) input')?.click(); }); await sleep(2500); await dump(p, k + '-checkout-invalid');
  await p.evaluate(async () => { const r = await fetch('/wp-json/wc/store/v1/cart'); const j = await r.json(); const nonce = r.headers.get('Nonce'); for (const it of j.items) await fetch('/wp-json/wc/store/v1/cart/remove-item?key=' + it.key, { method: 'POST', headers: { Nonce: nonce } }); }); await go('/shopping-cart/'); await dump(p, k + '-cart-empty');
  await go('/my-account/'); await dump(p, k + '-account'); await go('/wishlist/'); await dump(p, k + '-wishlist'); await go('/no-such-page-tjs/'); await dump(p, k + '-404'); await go('/?s=zzzz&post_type=product'); await dump(p, k + '-search-none');
  console.log(k, 'clicked:', JSON.stringify(log)); await c.close();
}
await br.close(); console.log('states', n);
