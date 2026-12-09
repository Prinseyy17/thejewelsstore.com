// 9 Dec: guest check of the product-page update in snippet 5635 (live title, one price + VAT line, shape icons, carat
// drawing, hints, WhatsApp message + design link, phone folding rows and bottom bar). Picks options on a piece, then adds
// it with Order now and reads the checkout line price (no order is placed: the checkout POST is never sent).
// Usage: MSYS_NO_PATHCONV=1 node go23.mjs <tmp> <outdir> <product id> [phone]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID, MODE] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'go23-' + Date.now()) });
const phone = MODE === 'phone';
const p = await br.newPage(); await p.setViewport(phone ? { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true } : { width: 1440, height: 900 });
const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 120)));
await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|\/checkout\/?$/.test(r.url())) r.abort(); else r.continue(); });
const clean = () => p.evaluate(() => document.querySelectorAll('.cky-consent-container,.cky-overlay,.cky-btn-revisit-wrapper').forEach(e => e.remove()));
await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await clean(); await sleep(3500);
const read = () => p.evaluate(() => { const t = s => (s || '').replace(/\s+/g, ' ').trim(); const box = document.getElementById('tjsGo'); if (!box) return null;
  const bar = document.querySelector('.tjs-mobile-conversion');
  return { body: document.body.classList.contains('tjs-go-page'), h1: t(document.querySelector('h1.product_title')?.textContent), top: t(document.querySelector('.elementor-widget-rtsb-product-price p.price')?.textContent), incl: t(document.querySelector('.tjs-go-incl')?.textContent),
    sum: t(box.querySelector('[data-tjs-go-sum]')?.textContent), hints: [...box.querySelectorAll('[data-tjs-go-hint]')].map(h => t(h.textContent)), shapes: box.querySelectorAll('.tjs-go__shape').length, cmp: box.querySelectorAll('[data-tjs-go-cmp] g').length,
    yourPriceLine: !!box.querySelector('.tjs-go__price'), fold: box.classList.contains('is-fold'), open: [...box.querySelectorAll('.tjs-go__row.is-open')].map(r => r.dataset.row),
    bar: bar ? t(bar.textContent) + ' | visible ' + (getComputedStyle(bar).display !== 'none') : null, buyNow: [...document.querySelectorAll('.tjs-buy-now,.tjs-buy-now--inline')].filter(e => e.offsetParent).length,
    wa: [...new Set([...document.querySelectorAll('a[href*="wa.me/"]')].map(a => decodeURIComponent(a.href.split('text=')[1] || '')))].map(s => s.slice(0, 400)) }; });
const r0 = await read(); console.log('DEFAULT', JSON.stringify(r0, null, 1));
if (!r0) { console.log('no picker', errs); await br.close(); process.exit(); }
await p.screenshot({ path: path.join(OUT, `go23-${PID}-${phone ? 'phone' : 'desktop'}-top.png`) });
const pick = async (name, value) => p.evaluate((n, v) => { const box = document.getElementById('tjsGo'); const i = box.closest('form').querySelector(`[name="${n}"][value="${v}"]`); if (!i) return false; const row = i.closest('.tjs-go__row'); if (box.classList.contains('is-fold') && !row.classList.contains('is-open')) row.querySelector('.tjs-go__head').click(); i.closest('label').click(); return i.checked; }, name, value);
const res = {};
for (const [n, v] of [['tjs_go_metal', 'white'], ['tjs_go_karat', '14'], ['tjs_go_origin', 'lab'], ['tjs_go_shape', 'Pear'], ['tjs_go_setting', 'Low profile']]) res[n] = await pick(n, v);
const cts = await p.evaluate(() => [...document.querySelectorAll('input[name="tjs_go_ct"]')].map(i => i.value)); if (cts.length) res.ct = await pick('tjs_go_ct', cts[cts.length - 1]);
const hasSize = await p.evaluate(() => !!document.querySelector('select[name="tjs_ring_size"]'));
if (phone && hasSize) { await p.evaluate(() => scrollTo(0, 0)); await p.evaluate(() => document.querySelector('.tjs-mobile-conversion a').click()); await sleep(900); res.barNoSize = await p.evaluate(() => document.activeElement && document.activeElement.name); }
if (hasSize) await p.select('select[name="tjs_ring_size"]', await p.evaluate(() => document.querySelector('select[name="tjs_ring_size"]').options[7].value));
await sleep(400); const r1 = await read(); console.log('PICKED', JSON.stringify(res), JSON.stringify(r1, null, 1));
const fp = path.join(OUT, `go23-${PID}-${phone ? 'phone' : 'desktop'}-picked.png`);
await p.evaluate(() => { const b = document.getElementById('tjsGo'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 90); }); await sleep(500); await p.screenshot({ path: fp });
const link = await p.evaluate(() => { const m = [...document.querySelectorAll('a[href*="wa.me/"]')].map(a => decodeURIComponent(a.href)).find(h => h.includes('Design link: ')); return m ? m.split('Design link: ')[1].split('\n')[0] : null; });
// shared link reopens with the same choices
const p2 = await br.newPage(); await p2.setViewport({ width: 1200, height: 900 }); await p2.goto(link + '&nocache=' + Date.now(), { waitUntil: 'load' }); await sleep(2500);
const r2 = await p2.evaluate(() => ({ h1: document.querySelector('h1.product_title')?.textContent.trim(), top: document.querySelector('.elementor-widget-rtsb-product-price p.price')?.textContent.replace(/\s+/g, ' ').trim(), sum: document.querySelector('[data-tjs-go-sum]')?.textContent }));
console.log('LINK', link, '\n  reopened', JSON.stringify(r2)); await p2.close();
// Order now -> checkout line price (no order placed)
if (phone) { await p.evaluate(() => document.querySelector('.tjs-mobile-conversion a').click()); } else { await p.evaluate(() => document.querySelector('form.cart .tjs-order-now').click()); }
await p.waitForNavigation({ waitUntil: 'load', timeout: 60000 }).catch(() => {}); await clean(); await sleep(2500);
const co = await p.evaluate(() => ({ url: location.pathname, lines: [...document.querySelectorAll('.cart_item, .wc-block-components-order-summary-item, .woocommerce-checkout-review-order-table tr')].map(e => e.textContent.replace(/\s+/g, ' ').trim()).filter(Boolean).slice(0, 6) }));
console.log('CHECKOUT', JSON.stringify(co, null, 1));
console.log(errs.length ? 'JS errors: ' + errs.join('; ') : 'no JS errors');
await br.close();
