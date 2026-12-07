// Item 5 (7 Dec): how much phone time do the page's inline scripts cost? Guest, throttled phone (4x CPU, 9/1.5 Mbps,
// 60 ms). For each page: a first visit and then a repeat visit in the same browser (cache warm), traced. Sums, for
// scripts that live inside the page (url = the page itself), compile time (v8.compile) and run time (EvaluateScript),
// and the same for scripts loaded from files, for comparison. Usage: node inl12t.mjs <tmp> [runs=3] [path...]
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, RUNS = '3', ...P] = process.argv.slice(2); const PAGES = P.length ? P : ['/', '/shop/', '/product/14k-white-gold-diamond-ribbon-pendant/'];
const B = 'https://thejewelsstore.com'; const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'inl12t-' + Date.now()) });
const out = {};
for (let run = 0; run < +RUNS; run++) for (const u of PAGES) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 }); await cdp.send('Network.enable'); await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 60, downloadThroughput: 9e6 / 8, uploadThroughput: 1.5e6 / 8 });
  for (const visit of ['first', 'repeat']) {
    const file = path.join(TMP, 'inl12t.json');
    await p.tracing.start({ path: file, categories: ['devtools.timeline', 'disabled-by-default-devtools.timeline', 'v8', 'v8.execute', 'toplevel'] });
    await p.goto(B + u, { waitUntil: 'load', timeout: 180000 }); await sleep(3000); await p.tracing.stop();
    if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
    const ev = JSON.parse(fs.readFileSync(file, 'utf8')).traceEvents;
    const main = ev.filter(e => e.name === 'thread_name' && e.args?.name === 'CrRendererMain').map(e => e.pid + ':' + e.tid);
    const on = e => main.includes(e.pid + ':' + e.tid) && e.ph === 'X' && e.dur > 0;
    const page = (B + u).replace(/\/$/, '');
    const isInline = url => url && url.replace(/[?#].*/, '').replace(/\/$/, '') === page;
    const s = { inCompile: 0, inRun: 0, fileCompile: 0, fileRun: 0 };
    for (const e of ev) if (on(e)) {
      const url = e.args?.data?.url || e.args?.data?.scriptName || e.args?.fileName; if (!url || !/^https?:/.test(url)) continue;
      const k = isInline(url) ? 'in' : 'file';
      if (e.name === 'v8.compile') s[k + 'Compile'] += e.dur / 1000; else if (e.name === 'EvaluateScript') s[k + 'Run'] += e.dur / 1000;
    }
    const k = u + ' ' + visit; (out[k] ||= []).push(s);
  }
  await c.close();
}
await br.close();
const med = a => { const s = [...a].sort((x, y) => x - y); return Math.round(s[Math.floor(s.length / 2)]); };
console.log('median ms on a throttled phone | inline: compile / compile+run | from files: compile / compile+run');
for (const [k, a] of Object.entries(out)) console.log(k.padEnd(62), String(med(a.map(x => x.inCompile))).padStart(5), String(med(a.map(x => x.inRun))).padStart(6), ' |', String(med(a.map(x => x.fileCompile))).padStart(5), String(med(a.map(x => x.fileRun))).padStart(6));
