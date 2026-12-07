import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'gd-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
const html = await (await fetch('https://thejewelsstore.com' + U)).text();
const raw = [...html.matchAll(/<img[^>]*(?:wp-post-image|rtwpvg|zoom)[^>]*>/g)].map(m => m[0].replace(/srcset="[^"]*"/, 'srcset=…').slice(0, 330));
console.log('RAW HTML imgs:', raw.length); raw.slice(0, 4).forEach(r => console.log('  ', r));
for (let a = 0; a < 4; a++) { try { await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'networkidle2', timeout: 120000 }); if (!/sgcaptcha/.test(p.url())) break; } catch (e) { } await sleep(8000); }
await sleep(2000);
console.log(JSON.stringify(await p.evaluate(() => [...document.images].filter(i => /JOB-3764|ribbon-pendant/.test(i.currentSrc)).map(i => ({ src: i.currentSrc.split('/').pop(), cls: (i.className + '').slice(0, 70), parent: (i.parentElement.className + '').slice(0, 60), loading: i.getAttribute('loading'), inRawHTML: false, w: Math.round(i.getBoundingClientRect().width) }))), null, 0));
await br.close();
