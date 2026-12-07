// Which scripts does each page load, how big are they, and how much of each runs during load + a scroll + a tap?
// Guest, desktop. Usage: node jscov.mjs <tmp> <out.json>
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2);
const PAGES = ['/', '/shop/', '/product-category/rings/', '/product/14k-white-gold-diamond-ribbon-pendant/', '/shopping-cart/', '/checkout/', '/faqs/', '/wishlist/'];
const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'jc-' + Date.now()) });
const res = {};
for (const u of PAGES) {
  let entries, sizes = {};
  for (let a = 0; a < 4; a++) {
    const p = await br.newPage(); await p.setViewport({ width: 1366, height: 900 });
    p.on('response', async r => { if (r.request().resourceType() === 'script') { try { const h = r.headers(); sizes[r.url()] = { wire: +(h['content-length'] || 0), enc: h['content-encoding'] || '' }; } catch (e) {} } });
    await p.coverage.startJSCoverage({ resetOnNavigation: false, includeRawScriptCoverage: false });
    try {
      await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 });
      if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } scrollTo(0, 0); });
      await p.mouse.click(5, 300); await sleep(3000);
      entries = await p.coverage.stopJSCoverage(); await p.close(); break;
    } catch (e) { await p.close(); if (a === 3) throw e; await sleep(8000); }
  }
  const rows = {};
  for (const e of entries) {
    if (!/^https?:/.test(e.url)) continue; const key = e.url.replace(/\?.*/, '');
    const used = e.ranges.reduce((s, r) => s + r.end - r.start, 0);
    const r = rows[key] || (rows[key] = { bytes: 0, used: 0, wire: (sizes[e.url] || {}).wire || 0 });
    r.bytes += e.text.length; r.used += used;
  }
  res[u] = rows;
  const tot = Object.values(rows).reduce((s, r) => [s[0] + r.bytes, s[1] + r.used], [0, 0]);
  console.log(u.padEnd(48), 'scripts', Object.keys(rows).length, 'KB', (tot[0] / 1024).toFixed(0), 'used KB', (tot[1] / 1024).toFixed(0));
}
await br.close(); fs.writeFileSync(OUT, JSON.stringify(res, null, 1));
