// Step 7 debug (set Q=tjs_js_inline=1 for the old way): when does the snippet-4891 file run, and where do its "page ready" handlers go? Usage: node dcl7.mjs <tmp> <path>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dcl7-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true });
await p.evaluateOnNewDocument(() => {
  window.__log = []; const L = m => window.__log.push(Math.round(performance.now()) + ' ' + document.readyState + ' ' + m);
  document.addEventListener('readystatechange', () => L('readystatechange'));
  new MutationObserver(ms => { for (const m of ms) for (const n of m.addedNodes) if (n.nodeName === 'SCRIPT' && n.id && /polish/.test(n.id)) L('parsed ' + n.id); else if (n.nodeName === 'STYLE' && /find-piece-sizing|functionality-fixes|contact-qa|functional-finder|account-link/.test(n.id)) L('style ' + n.id + ' q=' + (window.__tjsPolishQ ? window.__tjsPolishQ.length : String(window.__tjsPolishQ))); }).observe(document, { childList: true, subtree: true });
  document.addEventListener('DOMContentLoaded', () => L('DCL (first listener) q=' + (window.__tjsPolishQ ? window.__tjsPolishQ.length : String(window.__tjsPolishQ))));
});
p.on('response', r => { if (/tjs-js\//.test(r.url())) p.evaluate(() => 0).catch(() => 0); });
await p.goto('https://thejewelsstore.com' + U + '?' + (process.env.Q || 'tjs_js_file=1'), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
console.log((await p.evaluate(() => window.__log)).join('\n'));
await br.close();
