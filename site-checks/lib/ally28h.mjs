// 9 Dec: debug: where two texts reach the right edge (home phone "Bring us a reference", shop 1280 "Mon – Fri"). Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'allyh-' + Date.now()) });
for (const [W, u, t] of [[390, 'https://thejewelsstore.com/', 'Bring us a reference'], [1280, 'https://thejewelsstore.com/shop/', 'Mon – Fri']]) {
  const p = await br.newPage(); await p.setViewport(W < 768 ? { width: W, height: 844, isMobile: true, hasTouch: true } : { width: W, height: 900 });
  await p.goto(u + '?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
  console.log(W, t, await p.evaluate(t => { const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT); let n; const out = []; while ((n = w.nextNode())) if (n.nodeValue.includes(t)) { const r = document.createRange(); r.selectNodeContents(n); const q = [...r.getClientRects()]; let e = n.parentElement, ch = []; for (let i = 0; i < 4 && e; i++, e = e.parentElement) { const s = getComputedStyle(e); ch.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 2).join('.') + ' ov:' + s.overflowX + ' pos:' + s.position + ' r' + Math.round(e.getBoundingClientRect().right)); } out.push('text right ' + Math.max(...q.map(x => Math.round(x.right))) + ' vw ' + document.documentElement.clientWidth + ' :: ' + ch.join(' < ')); } return out.join('\n'); }, t));
  await p.close(); }
await br.close();
