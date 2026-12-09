// 9 Dec: after tapping Save, the text buttons keep a plain background (theme focus style overridden). Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sixc-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 1000 }); const errs = []; p.on('pageerror', e => errs.push(e.message));
await p.goto('https://thejewelsstore.com/?p=4844&tjs_go_karat=14&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(4000);
await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
await p.evaluate(() => { const b = document.querySelector('.tjs-go__sum'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 200); }); await sleep(300);
await p.click('[data-tjs-go-save]'); await sleep(300);
console.log(JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('.tjs-go__copy:not([hidden]), .tjs-go__saved li button')].map(b => [b.textContent, getComputedStyle(b).backgroundColor, getComputedStyle(b).color]))), 'errors', errs.length ? errs : 'none');
await p.screenshot({ path: path.join(OUT, 'six-4844-desktop-saved.png') }); await br.close();
