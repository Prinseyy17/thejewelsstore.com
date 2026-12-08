// Gold formula prices (7 Dec night): guest check of what a shopper sees and pays for one updated piece: product page,
// basket and checkout totals (AED). Never places an order (checkout POSTs are blocked). Usage: node price13.mjs <tmp> <product path> [product id]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U] = process.argv.slice(2); const B = 'https://thejewelsstore.com'; const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'price13-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1280, height: 900 }); await p.setRequestInterception(true);
p.on('request', r => (r.method() === 'POST' && /wc-ajax=checkout|place_order|store\/v1\/checkout/.test(r.url() + (r.postData() || ''))) ? r.abort() : r.continue());
await p.goto(B + U, { waitUntil: 'networkidle2', timeout: 120000 });
const page = await p.evaluate(() => document.querySelector('.rtsb-product-price .price, .summary .price, p.price')?.textContent.replace(/\s+/g, ' ').trim());
const id = process.argv[4] || await p.evaluate(() => document.querySelector('form.cart [name=add-to-cart], form.cart button[name=add-to-cart]')?.value);
const size = await p.evaluate(() => [...document.querySelectorAll('select[name=tjs_ring_size] option')].map(o => o.value).find(Boolean) || '');
const cart = await p.evaluate(async (id, size) => { const f = new FormData(); f.set('product_id', id); f.set('quantity', '1'); if (size) f.set('tjs_ring_size', size); const ar = await (await fetch('/?wc-ajax=add_to_cart', { method: 'POST', body: f })).text(); const c = await (await fetch('/wp-json/wc/store/v1/cart')).json(); return { add: ar.slice(0, 200), items: c.items.map(i => i.name + ' ' + i.prices.price), total: c.totals.total_price, tax: c.totals.total_tax }; }, id, size);
await p.goto(B + '/my-checkout/', { waitUntil: 'networkidle2', timeout: 120000 }); await sleep(2000);
const co = await p.evaluate(() => [...document.querySelectorAll('.order-total, .tax-rate, .cart-subtotal, .woocommerce-checkout-review-order-table tfoot tr')].map(e => e.textContent.replace(/\s+/g, ' ').trim()).filter((x, i, a) => a.indexOf(x) === i).join(' | '));
console.log('product page:', page); console.log('basket:', JSON.stringify(cart)); console.log('checkout:', co);
await br.close();
