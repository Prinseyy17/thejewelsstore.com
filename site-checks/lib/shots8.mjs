// Step 8 look check: full-page screenshots of the live page (folder A) and with the late style blocks printed in the
// page (xform8 rewrite in flight, folder B), guest, phone + desktop, animations settled. Then: node imgdiff.mjs <tmp> A B
// Usage: TMP8=<tmp> node shots8.mjs <tmp> <outdir> <path>...
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path'; import { lean8 } from './xform8.mjs';
const [TMP, OUT, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
for (const d of ['A', 'B']) fs.mkdirSync(path.join(OUT, d), { recursive: true });
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'shots8-' + Date.now()) });
const VP = { p390: { width: 390, height: 844, deviceScaleFactor: 1, isMobile: true, hasTouch: true }, d1440: { width: 1440, height: 900 } };
for (const u of PAGES) for (const [vn, vp] of Object.entries(VP)) for (const dir of ['A', 'B']) {
  for (let a = 0; a < 4; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
    try {
      if (vn === 'p390') await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36');
      await p.setViewport(vp); p.on('pageerror', e => errs.push(e.message.slice(0, 100)));
      if (dir === 'B') {
        const cdp = await p.createCDPSession();
        await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }] });
        cdp.on('Fetch.requestPaused', async e => {
          try {
            if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId });
            const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body;
            const hdr = (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name));
            await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: hdr, body: Buffer.from(lean8(h), 'utf8').toString('base64') });
          } catch (err) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} }
        });
      }
      await p.goto(B + u, { waitUntil: 'load', timeout: 120000 });
      if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } scrollTo(0, 0); });
      await sleep(5000);
      await p.addStyleTag({ content: '*,*::before,*::after{animation:none!important;transition:none!important;caret-color:transparent!important}' }); await sleep(300);
      const file = vn + '-' + (u.replace(/\W+/g, '-').replace(/^-|-$/g, '') || 'home') + '.jpg';
      await p.screenshot({ path: path.join(OUT, dir, file), fullPage: true, type: 'jpeg', quality: 85 });
      const st = await p.evaluate(() => document.querySelectorAll('style[id^=tjs]').length + ' tjs styles, ' + document.querySelectorAll('style[data-tjs-pre]').length + ' pre-printed');
      console.log(dir, file, st, errs.length ? 'errors ' + JSON.stringify(errs) : ''); await c.close(); break;
    } catch (e) { await c.close(); if (a === 3) throw e; await sleep(8000); }
  }
}
await br.close();
