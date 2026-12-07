// What does the Ally accessibility widget load, and when? Guest phone, no throttling.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ap-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
const cdp = await p.createCDPSession(); await cdp.send('Network.enable'); const sizes = {};
cdp.on('Network.loadingFinished', e => { sizes[e.requestId] = e.encodedDataLength; }); const urls = {};
cdp.on('Network.requestWillBeSent', e => { urls[e.requestId] = e.request.url; });
await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'networkidle0', timeout: 120000 }); await sleep(3000);
const rows = Object.entries(urls).filter(([id, u]) => /elementor\.com|ea11y|pojo-accessibility|a11y/i.test(u)).map(([id, u]) => `${Math.round((sizes[id] || 0) / 1024)} KB  ${u.slice(0, 110)}`);
console.log(rows.join('\n'));
const t = await p.evaluate(() => performance.getEntriesByType('resource').filter(r => /elementor\.com|pojo-accessibility/.test(r.name)).map(r => `${Math.round(r.startTime)}–${Math.round(r.responseEnd)} ms decoded ${Math.round(r.decodedBodySize / 1024)} KB ${r.name.split('?')[0].split('/').slice(-2).join('/')}`));
console.log(t.join('\n')); console.log('root:', await p.evaluate(() => !!document.getElementById('ea11y-root')), 'longtasks n/a');
await br.close();
