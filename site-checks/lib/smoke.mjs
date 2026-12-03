// Guest smoke test: key pages at desktop + phone. Records errors, key UI facts, and screenshots. A test cart only; no orders.
// Usage: node smoke.mjs <scratch> <outDir>
import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';
const [SCR, OUT] = process.argv.slice(2);
const sleep = ms => new Promise(r => setTimeout(r, ms));
const PUA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1';
const DUA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36';
const PAGES = [['home', '/'], ['shop', '/shop/'], ['rings', '/product-category/rings/'], ['ready', '/shop/?tjs_track=instant&orderby=price'], ['search', '/?s=ring&post_type=product'], ['product', '/product/14k-white-gold-diamond-ribbon-pendant/'], ['vip', '/product/18k-white-gold-oval-and-pear-diamond-three-stone-ring/'], ['faq', '/faqs/'], ['cart', '/shopping-cart/'], ['checkout', '/my-checkout/'], ['404', '/no-such-page-tjs/']];
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(SCR, 'smoke-' + Date.now()), args: ['--no-first-run'] });
const result = {};
for (const ph of [false, true]) {
  const ctx = await b.createBrowserContext();
  for (const [tag, u] of PAGES) {
    const p = await ctx.newPage(); await p.setUserAgent(ph ? PUA : DUA); await p.setViewport(ph ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 900 });
    await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|wc\/store\/v1\/checkout|place_order/.test(r.url() + (r.postData() || ''))) r.abort(); else r.continue(); });
    const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 90))); p.on('console', m => { if (m.type() === 'error' && !/favicon|ERR_BLOCKED|net::/i.test(m.text())) errs.push('console: ' + m.text().slice(0, 90)); });
    let resp, ms; for (let a = 0; a < 4; a++) { try { const t0 = Date.now(); resp = await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 }); ms = Date.now() - t0; if (/sgcaptcha/.test(p.url())) throw new Error('bot check'); await p.evaluate(() => 1); break; } catch (e) { if (a === 3) throw e; await sleep(8000); } } // SiteGround's bot check can interrupt a page: retry
    await sleep(2500);
    if (tag === 'product') { // real add-to-cart click
      await p.evaluate(() => { document.getElementById('cookiez-banner')?.shadowRoot?.querySelector('.cc-dialog-container--box')?.remove(); document.documentElement.style.scrollBehavior = 'auto'; document.querySelector('form.cart .single_add_to_cart_button')?.scrollIntoView({ block: 'center' }); }); await sleep(700);
      const pos = await p.evaluate(() => { const e = document.querySelector('form.cart .single_add_to_cart_button'); if (!e) return null; const r = e.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; });
      if (pos) { if (ph) await p.touchscreen.tap(pos.x, pos.y); else await p.mouse.click(pos.x, pos.y); await sleep(4000); }
    }
    const info = await p.evaluate(() => { const vis = e => { const r = e.getBoundingClientRect(), s = getComputedStyle(e); return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none'; };
      const txt = document.body.innerText;
      return { h1count: document.querySelectorAll('h1').length, h1: (document.querySelector('h1') || {}).textContent?.trim().slice(0, 50), cards: document.querySelectorAll('.rtsb-product, li.product').length, brokenImg: [...document.images].filter(i => i.complete && i.getBoundingClientRect().width > 40 && !i.naturalWidth).length, overflowX: document.documentElement.scrollWidth > innerWidth + 1, atc: [...document.querySelectorAll('.single_add_to_cart_button')].filter(vis).length, quote: /GET (WHATSAPP|EXACT) QUOTE/i.test(txt), cartItems: (document.querySelector('.tjs-cart-count, .cart-count, .velvet-cart-count, [class*="cart"] .count') || {}).textContent?.trim(), placeOrder: !!document.querySelector('#place_order'), payments: [...document.querySelectorAll('.wc_payment_method label')].map(l => l.textContent.trim().replace(/\s+/g, ' ').slice(0, 30)), shipping: [...document.querySelectorAll('#shipping_method li, .woocommerce-shipping-totals td')].map(e => e.textContent.trim().replace(/\s+/g, ' ')).slice(0, 1), freeBar: /FREE UAE DELIVERY/.test(txt), styleFinder: !!document.getElementById('tjsStyleFinder'), font: getComputedStyle(document.body).fontFamily.split(',')[0] }; });
    if (tag === 'product') info.storeCart = await p.evaluate(async () => (await (await fetch('/wp-json/wc/store/v1/cart')).json()).items_count);
    const key = (ph ? 'phone/' : 'desk/') + tag; result[key] = { status: resp.status(), ms, errs, ...info };
    await p.evaluate(() => { document.getElementById('cookiez-banner')?.shadowRoot?.querySelector('.cc-dialog-container--box')?.remove(); document.documentElement.style.scrollBehavior = 'auto'; scrollTo(0, 0); }); await sleep(300);
    await p.screenshot({ path: path.join(OUT, `${ph ? 'phone' : 'desk'}-${tag}.jpg`), type: 'jpeg', quality: 60, captureBeyondViewport: false });
    await p.close();
  }
  await ctx.close();
}
await b.close();
fs.writeFileSync(path.join(OUT, 'smoke.json'), JSON.stringify(result, null, 1));
for (const [k, v] of Object.entries(result)) { const { errs, ...rest } = v; console.log(k.padEnd(16), JSON.stringify(rest), errs.length ? '\n    ERRS: ' + errs.join(' | ') : ''); }
