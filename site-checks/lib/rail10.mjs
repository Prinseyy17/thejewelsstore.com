// Utility-rail check: where do the accessibility button and WhatsApp button end up, and how many position writes happen,
// live (A) vs rail10 rewrite (B); phone + desktop, cookie banner open, then after the banner dialog is removed (stands in
// for closing it; nothing is clicked or accepted). Usage: node rail10.mjs <tmp> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path'; import { rail10 } from './xform10.mjs';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'rail10-' + Date.now()) });
const VP = { p390: { width: 390, height: 844, isMobile: true, hasTouch: true }, d1440: { width: 1440, height: 900 } };
for (const u of PAGES) for (const vn of Object.keys(VP)) { const row = {};
  for (const dir of ['A', 'B']) for (let a = 0; a < 3; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
    try {
      if (vn === 'p390') await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport(VP[vn]);
      await p.evaluateOnNewDocument(() => { window.__w = 0; const sp = CSSStyleDeclaration.prototype.setProperty; CSSStyleDeclaration.prototype.setProperty = function (k, v, pr) { if (k === 'translate') window.__w++; return sp.call(this, k, v, pr); }; });
      if (dir === 'B') { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }] }); cdp.on('Fetch.requestPaused', async e => { try { if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId }); const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body; await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(rail10(h), 'utf8').toString('base64') }); } catch (err) { console.log('rewrite failed', String(err).slice(0, 120)); try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} } }); }
      await p.goto(B + u + '?tjs_r10=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot');
      await sleep(8000);
      const pos = () => p.evaluate(() => { const r = el => { if (!el) return null; const b = el.getBoundingClientRect(); return [Math.round(b.left), Math.round(innerHeight - b.bottom), Math.round(b.width)]; }; const ea = document.getElementById('ea11y-root'); const ab = ea && ea.shadowRoot && ea.shadowRoot.querySelector('button[aria-label="Accessibility Options"]'); const ck = document.getElementById('cookiez-banner'); const dlg = ck && ck.shadowRoot && ck.shadowRoot.querySelector('.cc-dialog-container--box .cc-dialog-paper'); return { a11y: r(ab), wa: r(document.getElementById('tjsWhatsappFloat')), banner: !!(dlg && dlg.getBoundingClientRect().height), writes: window.__w, patched: [...document.scripts].some(s => s.textContent.includes("tjsRun")) }; });
      const open = await pos();
      await p.evaluate(() => { const ck = document.getElementById('cookiez-banner'); const box = ck && ck.shadowRoot && ck.shadowRoot.querySelector('.cc-dialog-container--box'); if (box) box.remove(); }); await sleep(2500);
      const closed = await pos();
      row[dir] = { open, closed, errs }; await c.close(); break;
    } catch (e) { await c.close(); if (a === 2) row[dir] = 'failed ' + String(e).slice(0, 80); await sleep(5000); }
  }
  const same = k => JSON.stringify(row.A?.[k]?.a11y) === JSON.stringify(row.B?.[k]?.a11y) && JSON.stringify(row.A?.[k]?.wa) === JSON.stringify(row.B?.[k]?.wa);
  console.log(u.padEnd(28), vn, 'banner open: same place', same('open'), '| banner gone: same place', same('closed'), '\n   A', JSON.stringify(row.A), '\n   B', JSON.stringify(row.B));
}
await br.close();
