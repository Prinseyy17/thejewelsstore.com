// 9 Dec: guest check of the six additions in 5635 (restore original, save design, design number, edit design from the
// cart, ring size helper, changes vs the original). Adds to a throwaway cart only; checkout POSTs are blocked.
// Usage: MSYS_NO_PATHCONV=1 node six26.mjs <tmp> <outdir> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'six-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 1000 }); const errs = []; p.on('pageerror', e => errs.push(e.message));
await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /checkout/.test(r.url())) r.abort(); else r.continue(); });
const noBanner = () => p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
const open = async (u) => { await p.goto(u, { waitUntil: 'load', timeout: 120000 }); await sleep(3500); await noBanner(); };
const state = () => p.evaluate(() => { const b = document.getElementById('tjsGo'); const g = s => b.querySelector(s); const wa = document.querySelector('a[href*="wa.me/"]');
  return { no: g('[data-tjs-go-no]').textContent, diff: g('[data-tjs-go-diff]').innerText.replace(/\s+/g, ' ').trim(), reset: !g('[data-tjs-go-reset]').hidden, saved: g('[data-tjs-go-saved]').hidden ? 0 : g('[data-tjs-go-saved] li') ? b.querySelectorAll('[data-tjs-go-saved] li').length : 0,
    waNo: wa ? (decodeURIComponent(wa.href).match(/Design no\. (TJS-[\w-]+)/) || [])[1] : null, price: document.querySelector('.elementor-widget-rtsb-product-price p.price, .summary p.price').textContent.replace(/\s+/g, ' ').trim(), edit: !!g('.tjs-go__edit'), size: (document.getElementById('tjs_ring_size') || {}).value }; });
const pick = (nm, v) => p.evaluate((nm, v) => { const i = [...document.querySelectorAll('input[name="' + nm + '"]')].find(x => x.value === v) || document.querySelectorAll('input[name="' + nm + '"]')[v === 'LAST' ? document.querySelectorAll('input[name="' + nm + '"]').length - 1 : 0]; i.checked = true; i.dispatchEvent(new Event('change', { bubbles: true })); return i.value; }, nm, v);
const base = 'https://thejewelsstore.com/?p=' + PID;
await open(base + '&nocache=' + Date.now());
console.log('1 original', JSON.stringify(await state()));
await pick('tjs_go_karat', '14'); await pick('tjs_go_origin', 'lab'); const ct = await pick('tjs_go_ct', 'LAST'); await pick('tjs_go_shape', 'Pear'); await pick('tjs_go_setting', 'Low profile'); await pick('tjs_go_metal', 'white'); await sleep(300);
const s2 = await state(); console.log('2 changed (ct ' + ct + ')', JSON.stringify(s2));
await p.click('[data-tjs-go-save]'); await sleep(400); console.log('3 saved', JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('[data-tjs-go-saved] li')].map(l => l.innerText.replace(/\s+/g, ' ')))));
await p.evaluate(() => document.getElementById('tjsGo').scrollIntoView({ block: 'center' })); await sleep(300);
await p.evaluate(() => { const b = document.querySelector('.tjs-go__sum'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 260); }); await sleep(300);
await p.screenshot({ path: path.join(OUT, `six-${PID}-desktop-changed.png`) });
// ring size helper
const hasRing = await p.evaluate(() => !!document.getElementById('tjsRingSize'));
if (hasRing) {
  await p.click('.tjs-rs-toggle'); await p.type('#tjsRsMm', '17.3'); await sleep(200);
  const o = await p.evaluate(() => document.querySelector('.tjs-rs-out').textContent); await p.click('.tjs-rs-use'); await sleep(200);
  console.log('4 size helper', o, '| select =', await p.evaluate(() => document.getElementById('tjs_ring_size').value), '| sum =', await p.evaluate(() => document.querySelector('[data-tjs-go-sum]').textContent));
  for (const v of ['13', '24', '5']) { await p.evaluate(() => { document.getElementById('tjsRsMm').value = ''; }); await p.type('#tjsRsMm', v); await sleep(100); console.log('   ', v, 'mm ->', await p.evaluate(() => document.querySelector('.tjs-rs-out').textContent)); }
  await p.evaluate(() => { const b = document.getElementById('tjsRingSize'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 200); }); await sleep(300);
  await p.screenshot({ path: path.join(OUT, `six-${PID}-desktop-size.png`) });
}
// reload: saved list persists; restore original
await open(base + '&nocache=' + Date.now()); console.log('5 after reload, saved =', (await state()).saved);
await pick('tjs_go_karat', '22'); await p.click('[data-tjs-go-reset]'); await sleep(300); console.log('6 restored', JSON.stringify(await state()));
// cart: add the changed design via its link
const u = await p.evaluate(() => document.querySelector('[data-tjs-go-saved] li a').href);
await open(u + (hasRing ? '' : '') ); if (hasRing) await p.evaluate(() => { const s = document.getElementById('tjs_ring_size'); s.value = 'US 7 (EU 54)'; s.dispatchEvent(new Event('change', { bubbles: true })); });
const pageNo = (await state()).no; console.log('7 design link reopened', JSON.stringify(await state()));
await Promise.all([p.waitForNavigation({ timeout: 60000 }).catch(() => null), p.click('form.cart .single_add_to_cart_button')]); await sleep(2500);
const cart = async () => { await open('https://thejewelsstore.com/cart/?nocache=' + Date.now()); return p.evaluate(() => [...document.querySelectorAll('.woocommerce-cart-form__cart-item, .cart_item')].map(r => ({ text: r.innerText.replace(/\s+/g, ' ').slice(0, 400), edit: (r.querySelector('a.tjs-go-editlink') || {}).href || null, qty: (r.querySelector('input.qty') || {}).value }))); };
let c = await cart(); console.log('8 cart', pageNo, JSON.stringify(c, null, 1));
await p.screenshot({ path: path.join(OUT, `six-${PID}-cart.png`), fullPage: false });
if (c[0] && c[0].edit) {
  await open(c[0].edit); console.log('9 edit opened', JSON.stringify(await state()));
  await pick('tjs_go_karat', '22'); await sleep(200);
  await Promise.all([p.waitForNavigation({ timeout: 60000 }).catch(() => null), p.click('form.cart .single_add_to_cart_button')]); await sleep(2500);
  c = await cart(); console.log('10 after edit + add', JSON.stringify(c.map(x => [x.text.slice(0, 260), x.qty])));
  await open(c[0].edit); await Promise.all([p.waitForNavigation({ timeout: 60000 }).catch(() => null), p.click('form.cart .single_add_to_cart_button')]); await sleep(2500);
  c = await cart(); console.log('11 re-add unchanged', JSON.stringify(c.map(x => [x.text.slice(0, 120), x.qty])));
}
await open('https://thejewelsstore.com/checkout/?nocache='+Date.now()); console.log('12 checkout review', await p.evaluate(() => { const t = document.querySelector('.woocommerce-checkout-review-order-table, #order_review'); return t ? t.innerText.replace(/\s+/g, ' ').slice(0, 500) : 'no review table'; }));
console.log('errors', errs.length ? errs : 'none');
await br.close();
