// 9 Dec: after the header has retracted and come back, the phone menu drawer and the search still open in view (snippet 5662). Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hdrd-' + Date.now()) });
const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/shop/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
await p.mouse.move(200, 500); for (let i = 0; i < 10; i++) { await p.mouse.wheel({ deltaY: 120 }); await sleep(100); } await sleep(500);
await p.mouse.wheel({ deltaY: -60 }); await sleep(600);
const vis = sel => p.evaluate(s => { const e = document.querySelector(s); if (!e) return 'missing'; const r = e.getBoundingClientRect(), c = getComputedStyle(e); return Math.round(r.top) + '..' + Math.round(r.bottom) + ' w' + Math.round(r.width) + ' ' + c.visibility + '/' + c.display; }, sel);
const L = ['header ' + await vis('#masthead')];
await p.evaluate(() => { const b = document.querySelector('#masthead .menu-bar, #masthead .offcanvas-menu-btn, #masthead [class*=offcanvas] button, #masthead .ham-burger, #masthead .menu-toggle'); (b || {}).click && b.click(); return b && b.className; }).then(c => L.push('menu button ' + c));
await sleep(900); L.push('drawer ' + await vis('.velvet-offcanvas-drawer')); await p.screenshot({ path: path.join(OUT, 'hdr-phone-menu.png') });
console.log(L.join('\n'), '\nerrors', errs.length ? errs : 'none'); await br.close();
