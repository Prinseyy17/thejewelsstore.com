// 9 Dec: debug: Ally button's position chain inside its shadow root. Usage: <tmp> <url>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'allyc-' + Date.now()) });
for (const phone of [true, false]) { const p = await br.newPage(); await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
await p.goto(U + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
console.log(phone ? 'PHONE' : 'DESKTOP', await p.evaluate(() => { const root = document.getElementById('ea11y-root'); let e = root.shadowRoot.querySelector('.ea11y-widget-open-button, .ea11y-widget-button'); const out = [];
  while (e) { const s = getComputedStyle(e), r = e.getBoundingClientRect(); out.push(`${e.tagName}.${String(e.className).slice(0, 60)} pos:${s.position} l:${s.left} r:${s.right} t:${s.top} b:${s.bottom} inset-inline:${s.insetInlineStart}/${s.insetInlineEnd} tf:${s.transform.slice(0, 40)} rect:${Math.round(r.left)},${Math.round(r.top)} ${Math.round(r.width)}x${Math.round(r.height)} style="${(e.getAttribute && e.getAttribute('style') || '').slice(0, 200)}"`); e = e.parentElement || (e.getRootNode() !== document && e.getRootNode().host) || null; if (out.length > 6) break; }
  return '\n' + out.join('\n'); })); await p.close(); }
await br.close();
