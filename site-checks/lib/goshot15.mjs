// 8 Dec: screenshot of the gold options picker area on a product page (guest). Usage: node goshot15.mjs <tmp> <id> <out.png> [phone]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ID, OUT, PH] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'goshot-' + Date.now()) });
const p = await br.newPage(); await p.setViewport(PH ? { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true } : { width: 1400, height: 900 });
await p.goto('https://thejewelsstore.com/?p=' + ID, { waitUntil: 'networkidle2', timeout: 120000 });
await p.evaluate(() => { document.querySelectorAll('.cky-consent-container,.cky-overlay').forEach(e => e.remove()); });
await p.evaluate(() => { const b = document.getElementById('tjsGo'); window.scrollTo(0, b.getBoundingClientRect().top + scrollY - 140); });
await new Promise(r => setTimeout(r, 800));
await p.screenshot({ path: OUT });
await br.close(); console.log('saved', OUT);
