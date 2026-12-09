// 9 Dec: the cart refuses a design with a colour/clarity preference, and accepts the same design "as listed". Usage: <tmp> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'fivec-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 1000 });
await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /checkout/.test(r.url())) r.abort(); else r.continue(); });
await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
const add = (c, q) => p.evaluate(async (c, q) => { const f = document.querySelector('form.cart'); f.querySelector('[name=tjs_go_color]').value = c; f.querySelector('[name=tjs_go_clarity]').value = q;
  const fd = new FormData(f); if (!fd.get('add-to-cart')) fd.set('add-to-cart', f.querySelector('[name=add-to-cart]') ? f.querySelector('[name=add-to-cart]').value : document.querySelector('[data-product_id]').getAttribute('data-product_id'));
  await fetch(location.href, { method: 'POST', body: fd, credentials: 'same-origin' });
  const d = new DOMParser().parseFromString(await (await fetch('/cart/?nocache=' + Date.now(), { credentials: 'same-origin' })).text(), 'text/html');
  const n = d.querySelector('.woocommerce-error, .wc-block-components-notice-banner.is-error, .woocommerce-notices-wrapper');
  return { lines: d.querySelectorAll('.cart_item').length, notice: n ? n.textContent.replace(/\s+/g, ' ').trim().slice(0, 240) : '' }; }, c, q);
console.log('DEF + VVS ->', JSON.stringify(await add('DEF', 'VVS')));
console.log('std + SI  ->', JSON.stringify(await add('std', 'SI')));
console.log('as listed ->', JSON.stringify(await add('std', 'std')));
await br.close();
