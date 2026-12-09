// 9 Dec: product page picker (snippet 5635) with the header currency set to USD: top price, VAT line and WhatsApp price follow.
// Usage: MSYS_NO_PATHCONV=1 node gousd23.mjs <tmp> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'gu23-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 }); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 120)));
const url = 'https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now();
await p.goto(url, { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
const usd = await p.evaluate(() => { const b = [...document.querySelectorAll('header a, header button, header li, header span')].find(e => e.textContent.trim() === 'USD' && e.offsetParent); if (b) { b.click(); return b.tagName + '.' + b.className; } return null; });
console.log('clicked', usd); await p.waitForNavigation({ waitUntil: 'load', timeout: 30000 }).catch(() => {}); await sleep(3000);
const read = () => p.evaluate(() => { const t = s => (s || '').replace(/\s+/g, ' ').trim(); return { top: t(document.querySelector('.elementor-widget-rtsb-product-price p.price')?.textContent), incl: t(document.querySelector('.tjs-go-incl')?.textContent), wa: decodeURIComponent((document.querySelector('#tjsProductTrust a[href*="wa.me/"]')?.href || '').split('text=')[1] || '').split('\n').find(l => /^Price shown/.test(l)) }; });
console.log('before', JSON.stringify(await read()));
await p.evaluate(() => document.querySelector('input[name="tjs_go_karat"][value="14"]').closest('label').click()); await sleep(500);
console.log('14K', JSON.stringify(await read()));
await p.evaluate(() => document.querySelector('input[name="tjs_go_karat"][value="18"]').closest('label').click()); await sleep(500);
console.log('18K again', JSON.stringify(await read()));
console.log(errs.length ? 'JS errors: ' + errs.join('; ') : 'no JS errors'); await br.close();
