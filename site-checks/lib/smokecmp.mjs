// Compare a smoke run against the baseline. Usage: node smokecmp.mjs <baseline.json> <new.json>
import fs from 'fs';
const [A, B] = process.argv.slice(2).map(f => JSON.parse(fs.readFileSync(f, 'utf8')));
const keys = ['status', 'h1', 'cards', 'brokenImg', 'overflowX', 'atc', 'quote', 'storeCart', 'placeOrder', 'payments', 'shipping', 'freeBar', 'styleFinder', 'font'];
let diffs = 0;
for (const k of Object.keys(A)) { const a = A[k], b = B[k]; if (!b) { console.log('MISSING', k); diffs++; continue; }
  for (const f of keys) if (JSON.stringify(a[f]) !== JSON.stringify(b[f])) { console.log('DIFF', k, f, JSON.stringify(a[f]), '→', JSON.stringify(b[f])); diffs++; }
  const ea = a.errs.join('|'), eb = b.errs.join('|'); if (ea !== eb) { console.log('ERRS', k, 'before:', ea || '-', ' after:', eb || '-'); diffs++; }
  if (b.ms > a.ms * 1.8 && b.ms - a.ms > 3000) console.log('SLOWER', k, a.ms, '→', b.ms); }
console.log(diffs ? diffs + ' differences' : 'NO DIFFERENCES from baseline');
