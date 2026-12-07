// Which selectors in our merged CSS match no element on any captured page or state?
// Documents: 220 server pages (raw HTML) + 66 interactive states (rendered DOM), all as a guest.
// Hover/focus/active/checked/disabled and pseudo-elements are stripped first (treated as matching), so a rule only
// counts as unused if its element never exists. Rules for account/admin-bar/libraries are kept (see KEEP).
// Usage: node nomatch.mjs <tmp> <corpusDir> <out.json> <css>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, CORPUS, OUT, ...CSS] = process.argv.slice(2);
const KEEP = /MyAccount|woocommerce-(Address|EditAccount|form|Input|Button|orders|downloads|account|payment|password|error|message|info|notice)|address|account|password|admin-?bar|wpadminbar|logged-in|customize|elementor-editor|elementor-edit|pswp|select2|ui-|tipsy|mfp-|ea11y|cookiez|blockUI|wc-block-components-notice/;
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'nm-' + Date.now()), protocolTimeout: 1800000 });
const p = await br.newPage();
await p.evaluate(() => { window.__sels = new Map(); window.__docs = 0; });
// 1. collect selectors from each CSS file
const fileRules = {};
for (const file of CSS) {
  const text = fs.readFileSync(file, 'utf8');
  fileRules[path.basename(file)] = await p.evaluate(t => {
    const sh = new CSSStyleSheet(); sh.replaceSync(t.replace(/^@charset[^;]+;/, ''));
    const out = []; const walk = (list, ctx) => { for (const r of list) { if (r.selectorText !== undefined && r.style) out.push({ ctx, sel: r.selectorText, len: r.cssText.length }); else if (r.cssRules) walk(r.cssRules, ctx + '@' + (r.conditionText || (r.media && r.media.mediaText) || r.name || '') + ' > '); } };
    walk(sh.cssRules, '');
    const strip = s => s.replace(/::?(before|after|placeholder|marker|selection|first-letter|first-line|backdrop|file-selector-button|-webkit-[a-z-]+|-moz-[a-z-]+|-ms-[a-z-]+)(\([^)]*\))?/g, '').replace(/:(hover|focus-visible|focus-within|focus|active|visited|checked|disabled|enabled|placeholder-shown|invalid|valid|target|autofill|-webkit-autofill)\b/g, '').replace(/:not\(\s*\)/g, '').trim() || '*';
    for (const r of out) { r.parts = r.sel.split(/,(?![^(]*\))/).map(s => s.trim()); for (const s of r.parts) { if (!window.__sels.has(s)) window.__sels.set(s, { q: strip(s), hit: false }); } }
    return out;
  }, text);
}
// 2. test every document
const files = fs.readdirSync(CORPUS).filter(f => f.endsWith('.html'));
for (const f of files) {
  const html = fs.readFileSync(path.join(CORPUS, f), 'utf8');
  await p.evaluate(h => { const d = new DOMParser().parseFromString(h, 'text/html'); window.__docs++; for (const [s, v] of window.__sels) { if (v.hit) continue; try { if (d.querySelector(v.q)) v.hit = true; } catch (e) { v.hit = true; v.invalid = true; } } }, html);
}
const sel = await p.evaluate(() => Object.fromEntries([...window.__sels].map(([s, v]) => [s, v.hit])));
await br.close();
// 3. report
const report = {};
for (const [file, rules] of Object.entries(fileRules)) {
  let unusedBytes = 0, total = 0; const unused = [], partial = [];
  for (const r of rules) {
    total += r.len;
    const dead = r.parts.filter(s => !sel[s] && !KEEP.test(s));
    if (dead.length === r.parts.length) { unused.push({ ctx: r.ctx, sel: r.sel, len: r.len }); unusedBytes += r.len; }
    else if (dead.length) partial.push({ ctx: r.ctx, sel: r.sel, dead });
  }
  report[file] = { rules: rules.length, totalBytes: total, unusedRules: unused.length, unusedBytes, partialRules: partial.length, unused, partial };
  console.log(file, 'rules', rules.length, 'unused', unused.length, 'bytes', unusedBytes, 'of', total, `(${(100 * unusedBytes / total).toFixed(0)}%)`, 'partly unused', partial.length);
}
console.log('documents', files.length);
fs.writeFileSync(OUT, JSON.stringify(report, null, 1));
