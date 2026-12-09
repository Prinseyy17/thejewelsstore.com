// 9 Dec: debug: the product form's buttons and action (to add the piece to the cart in ru31). Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'rub-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1280, height: 900 });
await p.goto('https://thejewelsstore.com/?p=4844&nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
console.log(await p.evaluate(() => [...document.querySelectorAll('form.cart')].map(f => 'FORM action=' + f.getAttribute('action') + ' method=' + f.method + ' :: ' + [...f.querySelectorAll('button, input[type=submit], a.tjs-order-now, [name=add-to-cart]')].map(b => b.tagName + '.' + b.className + ' name=' + b.name + ' val=' + (b.value || '') + ' "' + b.textContent.trim().slice(0, 30) + '"' + (b.offsetParent ? '' : ' (hidden)')).join(' || ')).join('\n')));
await br.close();
