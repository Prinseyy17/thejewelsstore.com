// Which CSS selectors cost the most style-recalc time? Guest, throttled phone, one first visit, Chrome's CSS selector
// stats (the DevTools "Enable CSS selector stats" option). Usage: node selstats.mjs <tmp> <path> [top=40]
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, U = '/shop/', TOP = '40'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sel-' + Date.now()) });
let ok = false, file;
for (let t = 0; t < 3 && !ok; t++) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 });
  file = path.join(TMP, 'sel-trace.json');
  await p.tracing.start({ path: file, categories: ['devtools.timeline', 'disabled-by-default-devtools.timeline', 'disabled-by-default-blink.debug'] });
  await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'load', timeout: 180000 }); await sleep(5000);
  ok = !/sgcaptcha|captcha/i.test(await p.content());
  await p.tracing.stop(); await c.close();
}
await br.close();
const ev = JSON.parse(fs.readFileSync(file, 'utf8')).traceEvents;
const agg = {}; let n = 0;
for (const e of ev) { const st = e.args?.selector_stats?.selector_timings; if (!st) continue; n++; for (const s of st) { const k = s.selector + '  @' + (s.style_sheet_id || ''); const a = agg[k] || (agg[k] = { us: 0, att: 0, mat: 0, fast: 0 }); a.us += s['elapsed (us)'] || 0; a.att += s.match_attempts || 0; a.mat += s.match_count || 0; a.fast += s.fast_reject_count || 0; } }
const all = Object.values(agg).reduce((x, a) => x + a.us, 0);
console.log('captcha-free:', ok, ' recalcs with stats:', n, ' total selector ms:', Math.round(all / 1000), ' selectors:', Object.keys(agg).length);
console.log('    ms  attempts   matches  selector');
for (const [k, a] of Object.entries(agg).sort((x, y) => y[1].us - x[1].us).slice(0, +TOP)) console.log(String(Math.round(a.us / 1000)).padStart(6), String(a.att).padStart(9), String(a.mat).padStart(9), ' ', k.slice(0, 150));
