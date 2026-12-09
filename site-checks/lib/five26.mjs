// 9 Dec: guest check of 9K/21K/24K, carat ranges + guarantee, colour/clarity preference (WhatsApp), budget helper (5635).
// Throwaway cart only; checkout POSTs are blocked. Usage: MSYS_NO_PATHCONV=1 node five26.mjs <tmp> <outdir> <product id> [phone]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID, PH] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'five-' + Date.now()) });
const p = await br.newPage(); const phone = PH === 'phone';
await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 1 } : { width: 1440, height: 1000 });
const errs = []; p.on('pageerror', e => errs.push(e.message));
await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /checkout/.test(r.url())) r.abort(); else r.continue(); });
const noBanner = () => p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
const open = async u => { await p.goto(u, { waitUntil: 'load', timeout: 120000 }); await sleep(3500); await noBanner(); };
const st = () => p.evaluate(() => { const b = document.getElementById('tjsGo'); if (!b) return null; const g = s => b.querySelector(s); const f = b.closest('form'); const vis = el => !!el && getComputedStyle(el).display !== 'none' && el.offsetParent !== null;
  const wa = document.querySelector('a[href*="wa.me/"]:not(.tjs-go-ask)'); const bar = document.querySelector('.tjs-go-bar a');
  return { karats: [...b.querySelectorAll('input[name=tjs_go_karat]')].map(i => i.value).join(','), range: g('[data-tjs-go-range]') && g('[data-tjs-go-range]').textContent, min: g('.tjs-go__minct') ? !g('.tjs-go__minct').hidden : null,
    no: g('[data-tjs-go-no]').textContent, sum: g('[data-tjs-go-sum]').textContent, grade: g('[data-tjs-go-label=grade]') && g('[data-tjs-go-label=grade]').textContent,
    quote: f.classList.contains('tjs-go-quote'), ask: vis(f.querySelector('.tjs-go-ask')), askHref: !!(f.querySelector('.tjs-go-ask') || {}).href, order: vis(f.querySelector('.tjs-order-now')), add: vis(f.querySelector('.single_add_to_cart_button')), bar: bar && bar.textContent,
    wa: wa ? decodeURIComponent(wa.href.split('text=')[1] || '').split('\n').filter(l => /Diamond|Design no|Gold|Price/.test(l)).join(' | ') : null,
    price: document.querySelector('.elementor-widget-rtsb-product-price p.price, .summary p.price').textContent.replace(/\s+/g, ' ').trim(), overflow: document.documentElement.scrollWidth - innerWidth }; });
const pick = (nm, v) => p.evaluate((nm, v) => { const L = [...document.querySelectorAll('input[name="' + nm + '"]')]; const i = v === 'LAST' ? L[L.length - 1] : L.find(x => x.value === v); if (!i) return null; i.checked = true; i.dispatchEvent(new Event('change', { bubbles: true })); return i.value; }, nm, v);
const sel = (nm, v) => p.evaluate((nm, v) => { const s = document.querySelector('select[name="' + nm + '"]'); if (!s) return null; s.value = v; s.dispatchEvent(new Event('change', { bubbles: true })); return s.value; }, nm, v);
const shot = async (name, selector, off = 160) => { await p.evaluate((s, o) => { const e = document.querySelector(s); if (e) scrollTo(0, e.getBoundingClientRect().top + scrollY - o); }, selector, off); await sleep(400); await p.screenshot({ path: path.join(OUT, name) }); };
const base = 'https://thejewelsstore.com/?p=' + PID; const tag = (phone ? 'p' : 'd') + PID;
await open(base + '&nocache=' + Date.now());
const s1 = await st(); console.log('1 original', JSON.stringify(s1)); if (!s1) { await br.close(); process.exit(0); }
const ct = await pick('tjs_go_ct', 'LAST'); await sleep(300); console.log('2 ct ' + ct, JSON.stringify(await st()));
if ((await st()).min) { await p.evaluate(() => document.querySelector('input[name=tjs_go_min]').click()); await sleep(300); console.log('3 guarantee on', JSON.stringify(await st())); }
await shot(`five-${tag}-range.png`, '.tjs-go__row[data-row=ct]');
await pick('tjs_go_karat', '21'); await sleep(200); console.log('4 21K', JSON.stringify(await st()));
await pick('tjs_go_karat', '9'); await sleep(200); console.log('5 9K', JSON.stringify(await st()));
if (await sel('tjs_go_color', 'DEF') !== null) { await sel('tjs_go_clarity', 'VVS'); await sleep(300); console.log('6 grades', JSON.stringify(await st()));
  await shot(`five-${tag}-grade.png`, '.tjs-go__row[data-row=grade]', 120);
  if (phone) { await p.evaluate(() => scrollTo(0, document.body.scrollHeight * 0.15)); await sleep(500); await p.screenshot({ path: path.join(OUT, `five-${tag}-bar.png`) }); } else await shot(`five-${tag}-ask.png`, 'form.cart .tjs-go-ask', 300);
  // server refuses a cart add with a grade preference
  const r = await p.evaluate(async () => { const f = document.querySelector('form.cart'); const fd = new FormData(f); const pid = f.querySelector('[name=add-to-cart]') ? f.querySelector('[name=add-to-cart]').value : fd.get('add-to-cart'); fd.set('add-to-cart', pid);
    const h = await (await fetch(location.pathname, { method: 'POST', body: fd, credentials: 'same-origin' })).text(); const d = new DOMParser().parseFromString(h, 'text/html'); const e = d.querySelector('.woocommerce-error, .woocommerce-notices-wrapper'); return e ? e.textContent.replace(/\s+/g, ' ').trim().slice(0, 220) : 'no notice'; });
  const cnt = await p.evaluate(async () => { const h = await (await fetch('/cart/?nocache=' + Date.now(), { credentials: 'same-origin' })).text(); return (h.match(/class="[^"]*cart_item/g) || []).length; });
  console.log('7 add with grades ->', r, '| cart lines', cnt);
  await sel('tjs_go_color', 'std'); await sel('tjs_go_clarity', 'std'); await sleep(300); console.log('8 grades back to listed', JSON.stringify(await st())); }
// budget
await p.evaluate(() => { const d = document.querySelector('[data-tjs-go-budget]'); if (d) d.open = true; });
const lo = await p.evaluate(() => { const t = document.querySelector('.elementor-widget-rtsb-product-price p.price, .summary p.price').textContent.replace(/[^\d.]/g, ''); return +t; });
for (const b of [String(Math.round(lo * 1.6)), String(Math.round(lo * 0.5)), '1000000']) {
  await p.evaluate(v => { const i = document.getElementById('tjsGoBudget'); i.value = v; }, b); await p.evaluate(() => document.querySelector('[data-tjs-go-bgo]').click()); await sleep(300);
  console.log('9 budget ' + b, JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('[data-tjs-go-bout] > *')].map(e => e.innerText.replace(/\s+/g, ' ')))));
  if (b === String(Math.round(lo * 1.6))) await shot(`five-${tag}-budget.png`, '[data-tjs-go-budget]', 200);
}
await p.evaluate(v => { document.getElementById('tjsGoBudget').value = v; }, String(Math.round(lo * 1.6))); await p.evaluate(() => document.querySelector('[data-tjs-go-bgo]').click()); await sleep(200);
const want = await p.evaluate(() => { const c = document.querySelector('.tjs-go__bcard'); return c ? c.innerText.replace(/\s+/g, ' ') : null; });
if (want) { await p.click('.tjs-go__bcard .tjs-go__buse'); await sleep(400); console.log('10 used card', want, '->', JSON.stringify(await st())); }
// cart with guarantee (only on rings: needs a size)
await open(base + '&nocache=' + Date.now()); await pick('tjs_go_ct', 'LAST'); await sleep(200);
if (await p.evaluate(() => { const m = document.querySelector('input[name=tjs_go_min]'); if (m && !m.closest('label').hidden) { m.click(); return true; } return false; })) {
  await p.evaluate(() => { const s = document.getElementById('tjs_ring_size'); if (s) { s.value = s.options[3].value; s.dispatchEvent(new Event('change', { bubbles: true })); } }); await sleep(300);
  const no = (await st()).no;
  await Promise.all([p.waitForNavigation({ timeout: 60000 }).catch(() => null), p.click('form.cart .single_add_to_cart_button')]); await sleep(2500);
  await open('https://thejewelsstore.com/cart/?nocache=' + Date.now());
  console.log('11 cart', no, JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('.cart_item')].map(r => r.innerText.replace(/\s+/g, ' ').slice(0, 420)))));
  await open('https://thejewelsstore.com/checkout/?nocache=' + Date.now()); console.log('12 checkout', await p.evaluate(() => { const t = document.querySelector('#order_review'); return t ? t.innerText.replace(/\s+/g, ' ').slice(0, 500) : 'none'; }));
}
console.log('errors', errs.length ? errs : 'none'); await br.close();
