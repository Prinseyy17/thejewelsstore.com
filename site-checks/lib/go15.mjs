// 8 Dec: guest check of the gold options picker (snippet 5635). For each product: picker present, default price = listed,
// pick other options -> shown price matches the formula, then Order now -> checkout; the checkout total must equal the
// formula price (incl. VAT) and the line must list the choices. Checkout POSTs are blocked (no order is placed).
// Usage: MSYS_NO_PATHCONV=1 node go15.mjs <tmp> <id>:<karat>:<origin>:<ctIndex> ...   (ctIndex = index in the weight list, or -1 for the last)
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...CASES] = process.argv.slice(2); const B = 'https://thejewelsstore.com'; const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'go15-' + Date.now()) });
const num = s => parseFloat(String(s).replace(/[^\d.]/g, ''));
for (const cs of CASES) {
  const [id, karat, origin, cti, mobile] = cs.split(':');
  const c = await br.createBrowserContext(); const p = await c.newPage();
  if (mobile) await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }); else await p.setViewport({ width: 1400, height: 900 });
  await p.setRequestInterception(true);
  p.on('request', r => { const u = r.url(); if (r.method() === 'POST' && (/wc-ajax=checkout/.test(u) || /\/checkout\/?\?/.test(u) && /place_order/.test(r.postData() || ''))) { console.log('  blocked checkout POST'); return r.abort(); } r.continue(); });
  const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 90)));
  await p.goto(B + '/?p=' + id, { waitUntil: 'networkidle2', timeout: 120000 });
  const info = await p.evaluate(() => { const b = document.getElementById('tjsGo'); if (!b) return null; const D = JSON.parse(b.getAttribute('data-tjs-go'));
    return { title: document.querySelector('h1')?.textContent.trim(), D, shown: b.querySelector('[data-tjs-go-price]').textContent.trim(), cts: [...b.querySelectorAll('[name=tjs_go_ct]')].map(i => +i.value), hasOrderNow: !!document.querySelector('form.cart .tjs-order-now'), ringSize: !!document.getElementById('tjs_ring_size'), sel: [...b.querySelectorAll('select')].map(s => s.name + '=' + s.value) }; });
  if (!info) { console.log(id, 'NO PICKER'); await c.close(); continue; }
  const D = info.D, r = D.r;
  const f = (k, o, ct) => (D.g * r.gold18 * k / 18 + ct * (o === 'lab' ? r.labdia : r.dia) + D.c * r.col + D.g * r.lab) * r.fx * r.mk;
  const ct = info.cts.length ? (cti === '-1' ? info.cts[info.cts.length - 1] : info.cts[+cti || 0]) : 0;
  const want = Math.round((D.price + f(+karat, origin, ct) - f(18, 'natural', D.def.ct)) * 100) / 100;
  const defaultOk = Math.abs(num(info.shown) - D.price / 1.05) < 0.02;
  // choose options
  await p.evaluate((k, o, ct) => { const set = (n, v) => { const el = document.querySelector('[name="' + n + '"][value="' + v + '"]'); if (el) { el.checked = true; el.dispatchEvent(new Event('change', { bubbles: true })); } };
    set('tjs_go_karat', k); set('tjs_go_origin', o); if (ct) set('tjs_go_ct', String(ct)); set('tjs_go_metal', 'rose');
    const sh = document.querySelector('select[name=tjs_go_shape]'); if (sh) { sh.value = 'Oval'; sh.dispatchEvent(new Event('change', { bubbles: true })); }
    const st = document.querySelector('select[name=tjs_go_setting]'); if (st) { st.value = 'Low profile'; st.dispatchEvent(new Event('change', { bubbles: true })); }
    const rs = document.getElementById('tjs_ring_size'); if (rs) rs.value = rs.options[1].value; }, karat, origin, ct);
  const after = await p.evaluate(() => ({ shown: document.querySelector('[data-tjs-go-price]').textContent.trim(), labels: [...document.querySelectorAll('[data-tjs-go-label]')].map(l => l.textContent) }));
  const shownOk = Math.abs(num(after.shown) - want / 1.05) < 0.02;
  // Order now
  await Promise.all([p.waitForNavigation({ waitUntil: 'networkidle2', timeout: 120000 }), p.click('form.cart .tjs-order-now')]);
  await sleep(1500);
  const co = await p.evaluate(() => ({ url: location.pathname, total: document.querySelector('.order-total .woocommerce-Price-amount')?.textContent.trim(), meta: [...document.querySelectorAll('.woocommerce-checkout-review-order-table .variation, .wc-item-meta, dl.variation')].map(e => e.textContent.replace(/\s+/g, ' ').trim()).join(' | ').slice(0, 220), errors: [...document.querySelectorAll('.woocommerce-error li')].map(e => e.textContent.trim()) }));
  const totalOk = Math.abs(num(co.total) - want) < 0.02;
  console.log(`${id} ${mobile ? '(phone) ' : ''}${info.title}\n  default shown ${info.shown} ok=${defaultOk} | options 18K→${karat}K ${origin} ${ct || '-'}ct: want ${want} incl VAT, shown ${after.shown} ok=${shownOk}\n  labels ${after.labels.join(' / ')} | orderNow ${info.hasOrderNow} ringSize ${info.ringSize} | weights ${info.cts.join(',')}\n  after Order now: ${co.url} total ${co.total} ok=${totalOk} | ${co.meta} ${co.errors.join(';')} ${errs.length ? 'JS errors: ' + errs.join(';') : ''}`);
  await c.close();
}
await br.close();
