// 9 Dec: debug: markup the motion/UX layer hooks into (shop card nesting, option panel toggling, header counts, scrollers). Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ux-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1280, height: 900 });
await p.goto('https://thejewelsstore.com/shop/?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2000);
console.log('shop:', await p.evaluate(() => { const c = document.querySelector('.rtsb-product'); const ch = []; let e = c; for (let i = 0; i < 4 && e; i++, e = e.parentElement) ch.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 3).join('.')); const ab = c.querySelector('.rtsb-action-buttons a, .rtsb-action-buttons button'); const r = ab && ab.getBoundingClientRect(); const cnt = [...document.querySelectorAll('header [class*=count], #masthead [class*=count]')].map(x => x.className + '=' + x.textContent.trim()).slice(0, 4); const sc = [...document.querySelectorAll('*')].filter(x => { const o = getComputedStyle(x).overflowX; return (o === 'auto' || o === 'scroll') && x.scrollWidth > x.clientWidth + 2; }).map(x => x.tagName + '.' + String(x.className).split(' ')[0]).slice(0, 6); return ch.join(' < ') + ' | action btn ' + (r ? Math.round(r.width) + 'x' + Math.round(r.height) : 'none') + ' | counts ' + cnt.join(', ') + ' | scrollers ' + sc.join(', '); }));
await p.goto('https://thejewelsstore.com/?p=4844&nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
console.log('product heads:', await p.evaluate(() => [...document.querySelectorAll('.tjs-go__head')].slice(0, 3).map(h => h.outerHTML.slice(0, 160) + ' next=' + (h.nextElementSibling ? h.nextElementSibling.tagName + '.' + h.nextElementSibling.className + (h.nextElementSibling.hidden ? '(hidden)' : '') : '-')).join('\n')));
await p.evaluate(() => { const hs = document.querySelectorAll('.tjs-go__head'); hs[1].click(); }); await sleep(300);
console.log('after clicking 2nd:', await p.evaluate(() => [...document.querySelectorAll('.tjs-go__head')].map(h => h.getAttribute('aria-expanded')).join(',')));
await p.evaluate(() => { const hs = document.querySelectorAll('.tjs-go__head'); hs[2].click(); }); await sleep(300);
console.log('after clicking 3rd:', await p.evaluate(() => [...document.querySelectorAll('.tjs-go__head')].map(h => h.getAttribute('aria-expanded')).join(',')));
await br.close();
