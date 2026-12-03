// The Jewels Store — weekly guest check. Never places an order (checkout POSTs are blocked in every test).
// Usage: node weekly-check.mjs            -> runs every test, compares with the previous run, writes runs/<stamp>/summary.md
//        node weekly-check.mjs --keep 8   -> how many past runs to keep (default 8)
// Tests (all as a logged-out visitor): smoke (11 pages x desktop+phone, real add-to-cart, cart, checkout page),
// AED + USD prices on shop/product/cart/checkout, quick view (desktop+phone), 47 screenshots compared pixel by pixel.
import { execFileSync } from 'child_process'; import fs from 'fs'; import path from 'path'; import os from 'os'; import { fileURLToPath } from 'url';
const HERE = path.dirname(fileURLToPath(import.meta.url)); const LIB = path.join(HERE, 'lib'); const RUNS = path.join(HERE, 'runs');
const KEEP = +(process.argv[process.argv.indexOf('--keep') + 1] || 8) || 8;
const stamp = new Date().toISOString().slice(0, 16).replace(/[T:]/g, '-');
const OUT = path.join(RUNS, stamp); const TMP = fs.mkdtempSync(path.join(os.tmpdir(), 'tjs-check-'));
fs.mkdirSync(path.join(OUT, 'smoke'), { recursive: true });
const prev = fs.readdirSync(RUNS).filter(d => d !== stamp && fs.existsSync(path.join(RUNS, d, 'summary.json'))).sort().pop();
const PREV = prev ? path.join(RUNS, prev) : null;
const log = []; const run = (name, args, timeoutMin) => { const t0 = Date.now(); try { const o = execFileSync(process.execPath, args, { cwd: LIB, timeout: timeoutMin * 60000, maxBuffer: 64 << 20, encoding: 'utf8' }); log.push(`${name}: ok in ${Math.round((Date.now() - t0) / 1000)} s`); return { ok: true, out: o }; } catch (e) { log.push(`${name}: FAILED (${(e.message || '').split('\n')[0].slice(0, 160)})`); return { ok: false, out: (e.stdout || '') + (e.stderr || '') }; } };

const smoke = run('smoke', ['smoke.mjs', TMP, path.join(OUT, 'smoke')], 20);
const cur = run('prices', ['curcheck.mjs', TMP, path.join(OUT, 'prices.json')], 15);
const qv = run('quick view', ['qv.mjs', TMP, path.join(OUT, 'qv')], 10);
const shots = run('screenshots', ['shots.mjs', TMP, path.join(OUT, 'shots')], 40);

const problems = [], changes = [], notes = [];
const readJ = f => { try { return JSON.parse(fs.readFileSync(f, 'utf8')); } catch (e) { return null; } };
// 1. Smoke: hard checks on this run, then differences from last run
const S = readJ(path.join(OUT, 'smoke', 'smoke.json'));
if (!S) problems.push('Smoke test did not finish.'); else {
  for (const [k, v] of Object.entries(S)) {
    if (k.endsWith('/404')) { if (v.status !== 404) problems.push(`${k}: expected a 404 page, got ${v.status}`); }
    else if (v.status !== 200) problems.push(`${k}: page returned ${v.status}`);
    if (v.errs && v.errs.length && !k.endsWith('/404')) problems.push(`${k}: script errors: ${v.errs.join(' | ').slice(0, 200)}`);
    if (v.brokenImg) problems.push(`${k}: ${v.brokenImg} broken image(s)`);
    if (v.overflowX) problems.push(`${k}: page scrolls sideways`);
    if (k.endsWith('/product') && !(v.storeCart > 0)) problems.push(`${k}: add to cart did not put the item in the basket`);
  }
  const PS = PREV && readJ(path.join(PREV, 'smoke', 'smoke.json'));
  if (PS) { const o = execFileSync(process.execPath, ['smokecmp.mjs', path.join(PREV, 'smoke', 'smoke.json'), path.join(OUT, 'smoke', 'smoke.json')], { cwd: LIB, encoding: 'utf8' }).trim(); if (!/NO DIFFERENCES/.test(o)) changes.push('Smoke test vs last run:\n' + o.split('\n').map(l => '    ' + l).join('\n')); }
}
// 2. Prices: must be present in both currencies; differences from last run listed
const P = readJ(path.join(OUT, 'prices.json'));
if (!P) problems.push('Price check did not finish.'); else {
  for (const c of ['AED', 'USD']) { const r = P[c] || {}; if (!r.product) problems.push(`${c}: no product price found`); if (!(r.checkout || {}).total) problems.push(`${c}: no checkout total found`); if (!((r.checkout || {}).payments || []).length) problems.push(`${c}: no payment options at checkout`); }
  const PP = PREV && readJ(path.join(PREV, 'prices.json'));
  if (PP) { const d = []; const w = (x, y, p) => { if (/cookies/.test(p)) return; if (typeof x !== 'object' || x === null) { if (JSON.stringify(x) !== JSON.stringify(y)) d.push(`${p}: ${JSON.stringify(x)} -> ${JSON.stringify(y)}`); return; } for (const k of new Set([...Object.keys(x), ...Object.keys(y || {})])) w(x[k], (y || {})[k], p ? p + '.' + k : k); }; w(PP, P, ''); if (d.length) changes.push('Prices vs last run:\n' + d.map(l => '    ' + l).join('\n')); }
}
// 3. Quick view
const Q = readJ(path.join(OUT, 'qv', 'qv.json'));
if (!Q) problems.push('Quick view check did not finish.'); else for (const [k, v] of Object.entries(Q)) { if (!v.modal) problems.push(`Quick view (${k}) did not open`); else if (!v.hasPrice) problems.push(`Quick view (${k}) shows no price`); if (v.errs && v.errs.length) problems.push(`Quick view (${k}) script errors: ${v.errs.join(' | ').slice(0, 200)}`); }
// 4. Screenshots vs last run
let shotRows = [];
const nShots = fs.existsSync(path.join(OUT, 'shots')) ? fs.readdirSync(path.join(OUT, 'shots')).filter(f => f.endsWith('.jpg')).length : 0;
if (nShots < 26) problems.push(`Only ${nShots} of 26 screenshots were taken.`);
if (PREV && nShots && fs.existsSync(path.join(PREV, 'shots'))) {
  const o = run('screenshot compare', ['imgdiff.mjs', TMP, path.join(PREV, 'shots'), path.join(OUT, 'shots'), path.join(OUT, 'diff')], 10).out;
  shotRows = o.split('\n').map(l => l.match(/^(\S+\.jpg)\s+(\{.*\})/)).filter(Boolean).map(m => ({ file: m[1], ...JSON.parse(m[2]) }));
  const changed = shotRows.filter(r => r.pct >= 0.5 || (r.size && r.size.split('x')[1] !== r.size.split('x')[3]));
  if (changed.length) changes.push('Screenshots that changed since last run (percent of pixels; heights old→new):\n' + changed.map(r => { const s = r.size.split('x'); return `    ${r.file}: ${r.pct}%` + (s[1] !== s[3] ? `, height ${s[1]} → ${s[3]} px` : '') + (r.rows ? `, rows ${r.rows[0]}–${r.rows[1]}` : ''); }).join('\n'));
  notes.push('"related products" on product pages are picked at random, so small product-page changes there are normal.');
}
if (!PREV) notes.push('First run: nothing to compare with yet. Next week\'s run compares against this one.');

const status = problems.length ? 'PROBLEMS' : changes.length ? 'CHANGES' : 'ALL OK';
const md = [`# Weekly site check — ${stamp.replace(/-(\d\d)-(\d\d)$/, ' $1:$2')}`, '', `**Result: ${status}**` + (PREV ? ` (compared with the run of ${prev})` : ''), '',
  '## Problems', problems.length ? problems.map(p => '- ' + p).join('\n') : '- none', '',
  '## Changes since last run', changes.length ? changes.map(c => '- ' + c).join('\n') : '- none', '',
  '## Notes', notes.length ? notes.map(n => '- ' + n).join('\n') : '- none', '',
  '## Steps', log.map(l => '- ' + l).join('\n'), '',
  `Files: ${OUT}`].join('\n');
fs.writeFileSync(path.join(OUT, 'summary.md'), md);
fs.writeFileSync(path.join(OUT, 'summary.json'), JSON.stringify({ stamp, status, prev: prev || null, problems, changes, notes, steps: log, shots: shotRows }, null, 1));
fs.writeFileSync(path.join(RUNS, 'latest.txt'), stamp);
// tidy: browser profiles and old runs
try { fs.rmSync(TMP, { recursive: true, force: true }); } catch (e) { }
const all = fs.readdirSync(RUNS).filter(d => /^\d{4}-/.test(d)).sort(); for (const d of all.slice(0, Math.max(0, all.length - KEEP))) fs.rmSync(path.join(RUNS, d), { recursive: true, force: true });
console.log(md);
