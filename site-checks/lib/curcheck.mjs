// node curcheck.mjs <scratch> <out.json> : guest price check in AED and USD on shop, product, cart, checkout. Never places an order.
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [SCR, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const B = 'https://thejewelsstore.com';
const PROD = B + '/product/14k-white-gold-diamond-ribbon-pendant/';
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(SCR, 'cc-' + Date.now()), args: ['--no-first-run'] });
const txt = s => (s || '').replace(/\s+/g, ' ').trim();
const go = async (p, u) => { for (let a = 0; a < 4; a++) { try { await p.goto(u, { waitUntil: 'networkidle2', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('captcha'); return; } catch (e) { console.error('retry', u, e.message.slice(0, 60)); await sleep(8000); } } };
const res = {}; const errs = [];
for (const cur of ['AED', 'USD']) {
  const ctx = await b.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport({ width: 1440, height: 900 }); 
  await p.setRequestInterception(true); p.on('request', r => { if (/wc-ajax=checkout|wc\/store\/v1\/checkout/.test(r.url())) r.abort(); else r.continue(); });
  p.on('pageerror', e => errs.push(cur + ' ' + e.message.slice(0, 100)));
  const r = {};
  await go(p, B + '/shop/'); await sleep(1500);
  if (cur === 'USD') {
    await p.evaluate(() => { const el = [...document.querySelectorAll('a, button, li, span')].find(e => e.textContent.trim() === 'USD' && e.getBoundingClientRect().width > 0); if (el) el.click(); });
    await sleep(4000); try { await p.waitForNetworkIdle({ timeout: 10000 }); } catch (e) { }
    await go(p, B + '/shop/'); await sleep(1500);
  }
  r.url = p.url(); r.title = await p.title();
  r.shop = await p.evaluate(() => [...document.querySelectorAll('.rtsb-product .price')].slice(0, 4).map(e => e.textContent.replace(/\s+/g, ' ').trim()));
  await go(p, PROD); await sleep(1500);
  r.product = await p.evaluate(() => (document.querySelector('.summary .price, .rtsb-product-price, p.price') || {}).textContent?.replace(/\s+/g, ' ').trim());
  await p.evaluate(() => { const bt = document.querySelector('form.cart .single_add_to_cart_button'); if (bt) bt.click(); });
  await sleep(5000); try { await p.waitForNetworkIdle({ timeout: 10000 }); } catch (e) { }
  await go(p, B + '/cart/'); await sleep(1500);
  r.cart = await p.evaluate(() => { const q = s => (document.querySelector(s) || {}).textContent?.replace(/\s+/g, ' ').trim(); return { line: q('.woocommerce-cart-form .product-subtotal, .cart_item .product-subtotal'), subtotal: q('.cart-subtotal td'), tax: q('.tax-rate td, .tax-total td'), total: q('.order-total td') }; });
  await go(p, B + '/checkout/'); await sleep(2500);
  r.checkout = await p.evaluate(() => { const q = s => (document.querySelector(s) || {}).textContent?.replace(/\s+/g, ' ').trim(); return { subtotal: q('.woocommerce-checkout-review-order-table .cart-subtotal td'), tax: q('.woocommerce-checkout-review-order-table .tax-rate td, .woocommerce-checkout-review-order-table .tax-total td'), total: q('.woocommerce-checkout-review-order-table .order-total td'), payments: [...document.querySelectorAll('.wc_payment_methods > li > label')].map(l => l.textContent.replace(/\s+/g, ' ').trim()) }; });
  r.cookies = (await p.cookies()).map(c => c.name).filter(n => /cur|wcu|wbw|wmc/i.test(n));
  res[cur] = r; await ctx.close();
}
res.errors = errs; fs.writeFileSync(OUT, JSON.stringify(res, null, 1)); console.log(JSON.stringify(res, null, 1)); await b.close();
