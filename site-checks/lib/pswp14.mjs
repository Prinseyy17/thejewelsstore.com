// 8 Dec: is the PhotoSwipe (photo zoom viewer) markup hidden on each page? Guest, desktop.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...P] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pswp14-' + Date.now()) });
for (const u of P) { const p = await br.newPage(); await p.setViewport({ width: 1916, height: 960 });
  await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 });
  const r = await p.evaluate(() => { const el = document.querySelector('.pswp'); const cs = el && getComputedStyle(el);
    const sheets = [...document.styleSheets].map(s => s.href || '').filter(h => /photoswipe|pswp/i.test(h));
    let rule = null; for (const s of document.styleSheets) { try { for (const r of s.cssRules) if (r.selectorText === '.pswp' ) { rule = (s.href || 'inline').split('/').slice(-2).join('/') + ' ' + r.cssText.slice(0, 80); } } catch (e) {} }
    return { has: !!el, display: cs?.display, pos: cs?.position, h: el ? Math.round(el.getBoundingClientRect().height) : 0, sheets, rule, preload: [...document.querySelectorAll('link[rel=preload][as=style],link[media=print],noscript')].filter(l => /photoswipe/i.test(l.outerHTML)).map(l => l.outerHTML.slice(0, 160)) }; });
  console.log(u, JSON.stringify(r)); await p.close(); }
await br.close();
