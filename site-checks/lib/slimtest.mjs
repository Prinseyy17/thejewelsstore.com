// Offline check of cssslim: the browser must read the slimmed file as exactly the same rules as the original,
// minus the selector parts naming gone page parts. Usage: node slimtest.mjs <tmp> <css>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path'; import zlib from 'zlib';
import { slim, GONE } from './cssslim.mjs';
const [TMP, ...CSS] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sl-' + Date.now()) });
const p = await br.newPage(); await p.goto('about:blank');
let bad = 0;
for (const f of CSS) {
  const a = fs.readFileSync(f, 'utf8'), b = slim(a);
  fs.writeFileSync(f.replace(/\.css$/, '.slim.css'), b);
  const res = await p.evaluate((a, b, gone) => {
    const re = new RegExp(gone);
    const flat = (t, prune) => { const sh = new CSSStyleSheet(); sh.replaceSync(t.replace(/^@charset[^;]+;/, '')); const out = [];
      const split = s => { const o = []; let d = 0, st = 0; for (let i = 0; i < s.length; i++) { const c = s[i]; if (c === '(' || c === '[') d++; else if (c === ')' || c === ']') d--; else if (c === ',' && !d) { o.push(s.slice(st, i).trim()); st = i + 1; } } o.push(s.slice(st).trim()); return o; };
      const walk = (list, ctx) => { let n = 0; for (const r of list) {
        if (r.selectorText !== undefined && r.style) { let sel = r.selectorText; if (prune) { const k = split(sel).filter(x => !re.test(x)); if (!k.length) continue; sel = k.join(', '); } out.push(ctx + sel + ' {' + r.style.cssText + '}' + (r.cssRules && r.cssRules.length ? '[nested ' + r.cssRules.length + ']' : '')); n++; }
        else if (r.cssRules && /^@(media|supports|container|layer)/.test(r.cssText)) { const before = out.length; const m = walk(r.cssRules, ctx + r.cssText.slice(0, r.cssText.indexOf('{')).trim() + ' > '); if (prune && !m) { out.length = before; continue; } n++; }
        else { out.push(ctx + r.cssText.replace(/\s+/g, ' ')); n++; } } return n; };
      walk(sh.cssRules, ''); return out; };
    const nz = x => x.map(s => s.replace(/\s*([,>:])\s*/g, "$1")); const A = nz(flat(a, true)), B = nz(flat(b, false)); const diffs = [];
    for (let i = 0; i < Math.max(A.length, B.length); i++) if (A[i] !== B[i]) { diffs.push([i, A[i], B[i]]); if (diffs.length > 5) break; }
    return { rulesA: flat(a, false).length, rulesExpected: A.length, rulesB: B.length, diffs };
  }, a, b, GONE.source);
  const gz = t => zlib.gzipSync(t).length;
  console.log(path.basename(f), 'bytes', a.length, '->', b.length, '| gzip', gz(a), '->', gz(b), '| rules', res.rulesA, 'expected', res.rulesExpected, 'slim', res.rulesB, res.diffs.length ? 'DIFF' : 'same');
  if (res.diffs.length) { bad++; console.log(JSON.stringify(res.diffs, null, 1).slice(0, 3000)); }
}
await br.close(); process.exit(bad ? 1 : 0);
