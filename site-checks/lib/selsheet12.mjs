// Re-read the trace selstats.mjs left (<tmp>/sel-trace.json): selector time per stylesheet, and the top rules of each.
import fs from 'fs'; import path from 'path'; const [TMP, TOP = '12'] = process.argv.slice(2);
const ev = JSON.parse(fs.readFileSync(path.join(TMP, 'sel-trace.json'), 'utf8')).traceEvents; const sh = {};
for (const e of ev) for (const s of e.args?.selector_stats?.selector_timings || []) { const k = s.style_sheet_id || '?'; const a = sh[k] ||= { us: 0, n: 0, sel: {} }; a.us += s['elapsed (us)'] || 0; a.sel[s.selector] = (a.sel[s.selector] || 0) + (s['elapsed (us)'] || 0); }
const all = Object.values(sh).reduce((x, a) => x + a.us, 0);
for (const [k, a] of Object.entries(sh).sort((x, y) => y[1].us - x[1].us).slice(0, 14)) { console.log(String(Math.round(a.us / 1000)).padStart(6), 'ms', (100 * a.us / all).toFixed(1).padStart(5) + '%', k, Object.keys(a.sel).length, 'rules'); for (const [s, us] of Object.entries(a.sel).sort((x, y) => y[1] - x[1]).slice(0, +TOP)) console.log('       ', String(Math.round(us / 1000)).padStart(5), s.slice(0, 140)); }
