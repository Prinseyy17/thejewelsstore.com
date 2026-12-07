// Find style rules in our merged CSS files that can never match: a selector naming a class/id that appears nowhere in
// the site's HTML (220 pages + 66 interactive states, inline <style> removed) or any script, not even as a prefix.
// Usage: node deadcss.mjs <tmp> <corpusDir> <out.json> <css>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, CORPUS, OUT, ...CSS] = process.argv.slice(2);
let corpus = ''; for (const f of fs.readdirSync(CORPUS)) { let t = fs.readFileSync(path.join(CORPUS, f), 'utf8'); if (f.endsWith('.html')) t = t.replace(/<style[^>]*>[\s\S]*?<\/style>/gi, ''); corpus += '\n' + t; }
const words = new Set(corpus.match(/[A-Za-z0-9_-]+/g));
console.log('corpus MB', (corpus.length / 1048576).toFixed(1), 'distinct words', words.size);
const KEEP = /MyAccount|woocommerce-(Address|EditAccount|form|Input|Button|orders|downloads|account|payment|password|error|message|info|notice)|address|account|password|admin-?bar|wpadminbar|logged-in|customize|elementor-editor|elementor-edit|e-con-|swiper|pswp|select2|ui-|tipsy|mfp-|ea11y|cookiez|cc-|wcu|blockUI|loading|processing|added|is-active|active|open|show|hidden|sticky|fixed|scrolled|visible/;
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dc-' + Date.now()) });
const p = await br.newPage(); const report = {};
for (const file of CSS) {
  const text = fs.readFileSync(file, 'utf8');
  const rules = await p.evaluate(t => { const sh = new CSSStyleSheet(); sh.replaceSync(t.replace(/^@charset[^;]+;/, '')); const out = []; const walk = (list, ctx) => { for (const r of list) { if (r.selectorText !== undefined && r.style) out.push({ ctx, sel: r.selectorText, len: r.cssText.length }); else if (r.cssRules) walk(r.cssRules, ctx + (r.conditionText || r.media?.mediaText || r.name || '') + ' > '); } }; walk(sh.cssRules, ''); return out; }, text);
  let dead = [], partial = [], deadBytes = 0, total = 0;
  for (const r of rules) {
    total += r.len;
    const parts = r.sel.split(/,(?![^(]*\))/).map(s => s.trim());
    const deadParts = parts.filter(s => {
      if (/:is\(|:where\(|:has\([^)]*,/.test(s) || KEEP.test(s)) return false;
      const scan = s.replace(/:not\((?:[^()]|\([^()]*\))*\)/g, '');
      const toks = [...scan.matchAll(/[.#]((?:\\.|[A-Za-z0-9_-])+)/g)].map(m => m[1].replace(/\\(.)/g, '$1')).filter(t => !/^\d/.test(t));
      return toks.some(t => { if (words.has(t)) return false; const stem = t.replace(/[-_]+[^-_]*$/, ''); if (stem && stem !== t && corpus.includes(stem + t.slice(stem.length).match(/^[-_]+/)[0])) return false; return true; });
    });
    if (deadParts.length === parts.length) { dead.push({ ctx: r.ctx, sel: r.sel, len: r.len }); deadBytes += r.len; }
    else if (deadParts.length) partial.push({ ctx: r.ctx, sel: r.sel, dead: deadParts });
  }
  report[path.basename(file)] = { rules: rules.length, totalBytes: total, deadRules: dead.length, deadBytes, partialRules: partial.length, dead, partial };
  console.log(path.basename(file), 'rules', rules.length, 'dead', dead.length, 'bytes', deadBytes, 'of', total, `(${(100 * deadBytes / total).toFixed(0)}%)`, 'partial', partial.length);
}
await br.close(); fs.writeFileSync(OUT, JSON.stringify(report, null, 1));
