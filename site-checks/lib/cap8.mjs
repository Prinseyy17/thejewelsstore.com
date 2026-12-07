// Which style blocks does the polish file (WPCode 4891) add to <head> after the page is parsed, and is their CSS the
// same on every page? Guest, unthrottled. Writes the union to <tmp>/late-styles.json. Usage: node cap8.mjs <tmp> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs'; import crypto from 'crypto';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'cap8-' + Date.now()) });
const all = {}; const per = {};
for (const u of PAGES) for (let t = 0; t < 3; t++) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true });
  await p.evaluateOnNewDocument(() => { window.__late = []; const go = () => { const a = document.getElementById('tjs-polish-file'); if (!a) return; window.__late = 'armed'; }; new MutationObserver(ms => { for (const m of ms) for (const n of m.addedNodes) if (n.nodeName === 'STYLE' && n.parentNode === document.head && document.readyState !== 'loading' || (n.nodeName === 'STYLE' && document.getElementById('tjs-polish-file') && document.getElementById('tjs-polish-file').compareDocumentPosition(n) & 2 && n.parentNode === document.head && document.body && document.body.lastElementChild)) (window.__lateIds = window.__lateIds || []).push(n.id); }).observe(document, { childList: true, subtree: true }); });
  await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
  if (/sgcaptcha/.test(p.url()) || /sgcaptcha/.test(await p.content())) { await c.close(); await sleep(5000); continue; }
  const r = await p.evaluate(() => [...new Set(window.__lateIds || [])].filter(id => /^tjs-/.test(id)).map(id => { const els = document.querySelectorAll('style#' + id); return { id, n: els.length, css: els[els.length - 1]?.textContent || '' }; }));
  per[u] = r.map(x => x.id + (x.n > 1 ? '(x' + x.n + ')' : '') + ':' + crypto.createHash('md5').update(x.css).digest('hex').slice(0, 6));
  for (const x of r) { if (all[x.id] && all[x.id] !== x.css) console.log('DIFFERENT CSS on', u, 'for', x.id); all[x.id] ??= x.css; }
  await c.close(); break;
}
await br.close();
for (const [u, l] of Object.entries(per)) console.log(u.padEnd(48), l.join(' '));
fs.writeFileSync(path.join(TMP, 'late-styles.json'), JSON.stringify(all)); console.log('ids', Object.keys(all).length, 'bytes', Object.values(all).join('').length);
