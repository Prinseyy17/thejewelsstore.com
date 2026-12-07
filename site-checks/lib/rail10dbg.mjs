// Debug: which elements get the translate writes, and from where (stack), live page, desktop Shop, banner removed at 8 s.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/shop/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'rail10d-' + Date.now()) });
const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport({ width: 1440, height: 900 });
await p.evaluateOnNewDocument(() => { window.__w = {}; const sp = CSSStyleDeclaration.prototype.setProperty; CSSStyleDeclaration.prototype.setProperty = function (k, v, pr) { if (k === 'translate') { const st = (new Error().stack || '').split('\n').slice(2, 5).map(s => s.trim().replace(/https:\/\/thejewelsstore\.com/g, '').replace(/\?[^:)]*/g, '').slice(0, 70)).join(' < '); window.__w[st] = (window.__w[st] || 0) + 1; } return sp.call(this, k, v, pr); }; });
await p.goto('https://thejewelsstore.com' + U + '?tjs_r10d=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(8000);
console.log(JSON.stringify(await p.evaluate(() => window.__w), null, 1));
const info = await p.evaluate(() => { const scripts = [...document.scripts].filter(s => s.textContent.includes('function moveTo(')); return scripts.map(s => (s.id || '(no id)') + ' ' + s.textContent.length + ' ' + s.textContent.slice(0, 80).replace(/\s+/g, ' ')); });
console.log(info.join('\n')); await br.close();
