// When are style sheets added or removed after the page starts drawing? Each change after the first paint makes the
// browser re-match every CSS rule against the whole page. Guest, throttled phone. Usage: node sheets.mjs <tmp> <path> [query]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/shop/', Q = ''] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sheets-' + Date.now()) });
let out;
for (let t = 0; t < 3; t++) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 });
  await p.evaluateOnNewDocument(() => {
    window.__sh = []; let fcp = 0;
    try { new PerformanceObserver(l => { for (const e of l.getEntries()) if (e.name === 'first-contentful-paint') fcp = e.startTime; }).observe({ type: 'paint', buffered: true }); } catch (e) {}
    const where = () => { const s = (new Error().stack || '').split('\n').slice(3, 6).map(x => x.trim().replace(/^at /, '').replace(/https:\/\/thejewelsstore\.com/g, '').replace(/\?[^:)]*/g, '')).join(' < '); return s.slice(0, 160); };
    new MutationObserver(ms => { if (!fcp) return; for (const m of ms) { for (const n of m.addedNodes) if (n.nodeName === 'STYLE' || (n.nodeName === 'LINK' && /stylesheet/.test(n.rel))) window.__sh.push(['+', Math.round(performance.now()), n.nodeName, n.id || n.href || '', (n.textContent || '').length]); for (const n of m.removedNodes) if (n.nodeName === 'STYLE' || n.nodeName === 'LINK') window.__sh.push(['-', Math.round(performance.now()), n.nodeName, n.id || '', 0]); if (m.type === 'characterData' || (m.type === 'childList' && m.target.nodeName === 'STYLE')) window.__sh.push(['~', Math.round(performance.now()), 'STYLE', m.target.id || (m.target.parentNode && m.target.parentNode.id) || '', 0]); } }).observe(document, { childList: true, subtree: true, characterData: true });
    window.__fcp = () => fcp;
  });
  await p.goto('https://thejewelsstore.com' + U + (Q ? '?' + Q : ''), { waitUntil: 'load', timeout: 180000 }); await sleep(6000);
  if (/sgcaptcha/i.test(await p.content())) { await c.close(); continue; }
  out = await p.evaluate(() => ({ fcp: Math.round(window.__fcp()), list: window.__sh, styles: document.querySelectorAll('style').length, links: document.querySelectorAll('link[rel~=stylesheet]').length }));
  await c.close(); break;
}
await br.close();
console.log('first paint', out.fcp, 'ms; style blocks at end', out.styles, '; css links', out.links, '; sheet changes after first paint', out.list.length);
for (const r of out.list) console.log(r.join('  '));
