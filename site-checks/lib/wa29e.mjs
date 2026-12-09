// 9 Dec: debug: the home page "Shop all" link on a phone (element chain, right edge, padding). Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'wae-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
console.log(await p.evaluate(() => [...document.querySelectorAll('a')].filter(a => /Shop all/.test(a.textContent)).map(a => { const r = a.getBoundingClientRect(); let e = a, ch = []; for (let i = 0; i < 4 && e; i++, e = e.parentElement) { const s = getComputedStyle(e); ch.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 3).join('.') + ' r' + Math.round(e.getBoundingClientRect().right) + ' pr' + s.paddingRight); } return a.textContent.trim() + ' L' + Math.round(r.left) + ' R' + Math.round(r.right) + ' top(doc)' + Math.round(r.top + scrollY) + ' :: ' + ch.join(' < '); }).join('\n')));
await br.close();
