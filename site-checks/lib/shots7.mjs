// Step 7 look check: full-page screenshots with the snippet-4891 script inline (?tjs_js_inline=1, folder A) and as a
// deferred file (?tjs_js_file=1, folder B), guest, phone + desktop, animations settled. Then: node imgdiff.mjs <tmp> A B
// Usage: node shots7.mjs <tmp> <outdir> <path>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, OUT, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
for (const d of ['A', 'B']) fs.mkdirSync(path.join(OUT, d), { recursive: true });
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'shots7-' + Date.now()) });
const VP = { p390: { width: 390, height: 844, deviceScaleFactor: 1, isMobile: true, hasTouch: true }, d1440: { width: 1440, height: 900 } };
for (const u of PAGES) for (const [vn, vp] of Object.entries(VP)) for (const [dir, q] of [['A', 'tjs_js_inline=1'], ['B', 'tjs_js_file=1']]) {
  for (let a = 0; a < 4; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
    try {
      if (vn === 'p390') await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36');
      await p.setViewport(vp); p.on('pageerror', e => errs.push(e.message.slice(0, 100)));
      await p.goto('https://thejewelsstore.com' + u + (u.includes('?') ? '&' : '?') + q, { waitUntil: 'load', timeout: 120000 });
      if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } scrollTo(0, 0); });
      await sleep(5000);
      await p.addStyleTag({ content: '*,*::before,*::after{animation:none!important;transition:none!important;caret-color:transparent!important}' }); await sleep(300);
      const file = vn + '-' + (u.replace(/\W+/g, '-').replace(/^-|-$/g, '') || 'home') + '.jpg';
      await p.screenshot({ path: path.join(OUT, dir, file), fullPage: true, type: 'jpeg', quality: 85 });
      const st = await p.evaluate(() => [...document.querySelectorAll('style[id^=tjs]')].length + ' tjs styles, file ' + !!document.getElementById('tjs-polish-file'));
      console.log(dir, file, st, errs.length ? 'errors ' + JSON.stringify(errs) : ''); await c.close(); break;
    } catch (e) { await c.close(); if (a === 3) throw e; await sleep(8000); }
  }
}
await br.close();
