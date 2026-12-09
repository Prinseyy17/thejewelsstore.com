// 9 Dec: debug: heights from the phone photo up to the gallery after the cap. Usage: <tmp> <inject-file>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, INJ] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const css = fs.readFileSync(INJ, 'utf8').match(/<style[^>]*>([\s\S]*?)<\/style>/)[1];
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dbg27b-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/?p=4988&nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500); await p.addStyleTag({ content: css }); await sleep(500);
console.log(await p.evaluate(() => { let e = document.querySelector('.rtwpvg-slider-wrapper img.rtwpvg-post-image'), out = []; while (e && !e.classList.contains('rtwpvg-wrapper')) { const s = getComputedStyle(e); out.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 2).join('.') + ' h' + Math.round(e.getBoundingClientRect().height) + ' style="' + (e.getAttribute('style') || '') .slice(0, 80) + '" ar:' + s.aspectRatio + ' pad:' + s.paddingTop + '/' + s.paddingBottom + ' minh:' + s.minHeight); e = e.parentElement; } return out.join('\n'); }));
await br.close();
