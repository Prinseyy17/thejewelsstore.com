// Do any of these selectors match an element on a captured page or state? (hover/focus/pseudo-elements stripped first)
// Usage: node selhits.mjs <tmp> <corpusDir> <selectors.json>   → prints the selectors that match, with one example page
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, CORPUS, SELS] = process.argv.slice(2);
const sels = JSON.parse(fs.readFileSync(SELS, 'utf8'));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sh-' + Date.now()), protocolTimeout: 1800000 });
const p = await br.newPage();
await p.evaluate(list => {
  const strip = s => s.replace(/::?(before|after|placeholder|marker|selection|first-letter|first-line|backdrop|-webkit-[a-z-]+|-moz-[a-z-]+)(\([^)]*\))?/g, '').replace(/:(hover|focus-visible|focus-within|focus|active|visited|checked|disabled|enabled|placeholder-shown|invalid|valid|target)\b/g, '').replace(/:not\(\s*\)/g, '').trim() || '*';
  window.__s = list.map(s => ({ s, q: strip(s), hit: null }));
}, sels);
for (const f of fs.readdirSync(CORPUS).filter(f => f.endsWith('.html'))) {
  const html = fs.readFileSync(path.join(CORPUS, f), 'utf8');
  await p.evaluate((h, f) => { const d = new DOMParser().parseFromString(h, 'text/html'); for (const v of window.__s) { if (v.hit) continue; try { if (d.querySelector(v.q)) v.hit = f; } catch (e) { v.hit = 'INVALID ' + e.message.slice(0, 60); } } }, html, f);
}
const res = await p.evaluate(() => window.__s.filter(v => v.hit).map(v => v.s + '  <=  ' + v.hit));
await br.close();
console.log('selectors', sels.length, 'matching something:', res.length); for (const r of res) console.log('  ' + r);
