// Read a trace from prof.mjs and attribute main-thread time to individual functions: for each FunctionCall /
// TimerFire / EventDispatch / FireAnimationFrame / EvaluateScript, its own duration and the style recalc + layout nested
// inside it. Inline scripts are located by line in the page. Usage: node profn.mjs <trace.json> [top=30]
import fs from 'fs';
const [F, TOP = '30'] = process.argv.slice(2);
const ev = JSON.parse(fs.readFileSync(F, 'utf8')).traceEvents;
const main = ev.filter(e => e.name === 'thread_name' && e.args?.name === 'CrRendererMain').map(e => e.pid + ':' + e.tid);
const on = e => main.includes(e.pid + ':' + e.tid) && e.ph === 'X' && e.dur > 0;
const calls = ev.filter(e => on(e) && ['FunctionCall', 'EvaluateScript', 'TimerFire', 'FireAnimationFrame', 'EventDispatch'].includes(e.name)).sort((a, b) => a.ts - b.ts);
const recalc = ev.filter(e => on(e) && ['UpdateLayoutTree', 'Layout'].includes(e.name)).sort((a, b) => a.ts - b.ts);
const key = e => { const d = e.args?.data || {}; const u = (d.url || d.scriptName || '').replace('https://thejewelsstore.com', '').replace(/\?.*/, '').replace(/^.*\/(plugins|themes|uploads)\//, '$1/'); return (u || '(?)') + ':' + (d.lineNumber ?? '') + ' ' + (d.functionName || e.name); };
// keep only outermost calls (not nested in another call)
const outer = []; let lastEnd = 0; for (const c of calls) { if (c.ts >= lastEnd) { outer.push(c); lastEnd = c.ts + c.dur; } }
const agg = {}; let ri = 0;
for (const c of outer) {
  const end = c.ts + c.dur; let rc = 0, n = 0; while (ri < recalc.length && recalc[ri].ts < c.ts) ri++; let j = ri; while (j < recalc.length && recalc[j].ts < end) { rc += recalc[j].dur; n++; j++; }
  let k = key(c); if (['FireAnimationFrame','TimerFire','EventDispatch'].includes(c.name)) { const inner = calls.find(x => x !== c && x.ts >= c.ts && x.ts < end && x.name === 'FunctionCall' && (x.args?.data?.url || x.args?.data?.scriptName)); k = c.name + (c.name === 'EventDispatch' ? '(' + (c.args?.data?.type || '') + ')' : '') + ' -> ' + (inner ? key(inner) : '?'); } const a = agg[k] || (agg[k] = { ms: 0, rc: 0, n: 0, calls: 0 }); a.ms += c.dur / 1000; a.rc += rc / 1000; a.n += n; a.calls++;
}
console.log('  total ms | of which style+layout | recalcs | calls | function');
for (const [k, a] of Object.entries(agg).sort((x, y) => y[1].ms - x[1].ms).slice(0, +TOP)) console.log(String(Math.round(a.ms)).padStart(9), String(Math.round(a.rc)).padStart(9), String(a.n).padStart(7), String(a.calls).padStart(6), ' ', k.slice(0, 120));
