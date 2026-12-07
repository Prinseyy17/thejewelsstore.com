// Where does a page's main-thread time go? Guest, throttled phone (4x CPU, 9/1.5 Mbps, 60 ms), first visit, trace from
// navigation until 6 s after load. Sums script evaluation / function calls by script URL (self time of the top-level
// task), plus style, layout, paint and HTML parsing. Usage: node prof.mjs <tmp> <path> [runs=2]
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, U = '/shop/', RUNS = '2'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'prof-' + Date.now()) });
const tot = {}; const cat = {}; let longs = [];
for (let run = 0; run < +RUNS; run++) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  const file = path.join(TMP, 'trace-' + run + '.json');
  await p.tracing.start({ path: file, categories: ['devtools.timeline', 'disabled-by-default-devtools.timeline', 'v8.execute', 'toplevel'] });
  await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'load', timeout: 180000 }); await sleep(6000);
  await p.tracing.stop(); await c.close();
  const ev = JSON.parse(fs.readFileSync(file, 'utf8')).traceEvents;
  const main = ev.find(e => e.name === 'TracingStartedInBrowser')?.args?.data?.frames?.find(f => !f.parent)?.processId;
  const tid = ev.filter(e => e.name === 'thread_name' && e.args?.name === 'CrRendererMain' && (!main || e.pid === main)).map(e => e.pid + ':' + e.tid);
  const onMain = e => tid.includes(e.pid + ':' + e.tid);
  // top-level tasks -> attribute to the first script URL found inside (EvaluateScript / FunctionCall / TimerFire etc.)
  const tasks = ev.filter(e => onMain(e) && e.ph === 'X' && (e.name === 'RunTask' || e.name === 'ThreadControllerImpl::RunTask') && e.dur > 0).sort((a, b) => a.ts - b.ts);
  const inner = ev.filter(e => onMain(e) && e.ph === 'X' && e.dur > 0 && e.name !== 'RunTask' && e.name !== 'ThreadControllerImpl::RunTask').sort((a, b) => a.ts - b.ts);
  let k = 0;
  for (const t of tasks) {
    const end = t.ts + t.dur; const kids = []; while (k < inner.length && inner[k].ts < t.ts) k++; let j = k; while (j < inner.length && inner[j].ts < end) { kids.push(inner[j]); j++; }
    const scr = kids.find(e => ['EvaluateScript', 'FunctionCall', 'v8.compile', 'v8.run', 'TimerFire', 'EventDispatch', 'FireAnimationFrame', 'v8.callFunction'].includes(e.name) && (e.args?.data?.url || e.args?.data?.scriptName || e.args?.data?.stackTrace?.[0]?.url));
    const url = scr ? (scr.args.data.url || scr.args.data.scriptName || scr.args.data.stackTrace[0].url) : '';
    const top = kids.find(e => ['ParseHTML', 'UpdateLayoutTree', 'Layout', 'Paint', 'ParseAuthorStyleSheet', 'Decode Image', 'ImageDecodeTask'].includes(e.name));
    const key = url ? url.replace('https://thejewelsstore.com', '').replace(/\?.*/, '').replace(/^.*\/plugins\//, 'plugins/').replace(/^.*\/themes\//, 'themes/') || '(inline)' : '[' + (top ? top.name : (kids[0]?.name || 'other')) + ']';
    tot[key] = (tot[key] || 0) + t.dur / 1000 / +RUNS;
    if (t.dur > 50000) longs.push(Math.round(t.dur / 1000) + 'ms ' + key);
    for (const e of kids) if (['UpdateLayoutTree', 'Layout', 'ParseHTML', 'Paint', 'ParseAuthorStyleSheet', 'EvaluateScript', 'FunctionCall', 'v8.compile', 'GCEvent', 'MinorGC', 'MajorGC'].includes(e.name)) cat[e.name] = (cat[e.name] || 0) + e.dur / 1000 / +RUNS;
  }
}
await br.close();
console.log('main-thread time by category (ms, avg per load, nested so overlapping):'); console.log(Object.entries(cat).sort((a, b) => b[1] - a[1]).map(([k, v]) => '  ' + k.padEnd(22) + Math.round(v)).join('\n'));
console.log('top-level task time by first script / activity (ms, avg per load):'); console.log(Object.entries(tot).sort((a, b) => b[1] - a[1]).slice(0, 30).map(([k, v]) => '  ' + String(Math.round(v)).padStart(6) + '  ' + k.slice(0, 110)).join('\n'));
const lc = {}; for (const l of longs) { const k = l.replace(/^\d+ms /, ''); lc[k] = (lc[k] || 0) + 1; } console.log('long tasks >50 ms by source (count over all runs):', JSON.stringify(Object.entries(lc).sort((a, b) => b[1] - a[1]).slice(0, 15)));
