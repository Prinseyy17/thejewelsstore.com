// Filter panel check, phone 390, live (A) vs filt11 rewrite (B): closed page shot, open the panel (Filter pieces), shot of
// the open panel, price slider + checkbox counts, then tick the first category/attribute checkbox and read the product
// count after the AJAX update. Usage: node filt11c.mjs <tmp> <outdir> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs'; import { filt11 } from './xform11.mjs';
const [TMP, OUT, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
for (const d of ['A', 'B']) fs.mkdirSync(path.join(OUT, d), { recursive: true });
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'filt11c-' + Date.now()) });
for (const u of PAGES) for (const dir of ['A', 'B']) for (let a = 0; a < 3; a++) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  try {
    await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
    if (dir === 'B') { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }] }); cdp.on('Fetch.requestPaused', async e => { try { if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId }); const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body; await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(filt11(h), 'utf8').toString('base64') }); } catch (err) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} } }); }
    await p.goto(B + u + '?tjs_f11c=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot'); await sleep(5000);
    const f = (u.replace(/\W+/g, '-').replace(/^-|-$/g, '')) ;
    await p.addStyleTag({ content: '#cookiez-banner,#ea11y-root{display:none!important}' });
    await p.screenshot({ path: path.join(OUT, dir, f + '-closed.png') });
    const cv = await p.evaluate(() => getComputedStyle(document.querySelector('.rtsb-archive-filters-wrapper')).contentVisibility);
    await p.click('button.product-filter-toggle'); await sleep(150); await p.screenshot({ path: path.join(OUT, dir, f + '-opening.png') }); await sleep(1200);
    await p.screenshot({ path: path.join(OUT, dir, f + '-open.png') });
    const st = await p.evaluate(() => { const w = document.querySelector('.rtsb-archive-filters-wrapper'); const hs = [...w.querySelectorAll('.noUi-handle')].map(h => Math.round(h.getBoundingClientRect().left)); return { cv: getComputedStyle(w).contentVisibility, handles: hs, boxes: w.querySelectorAll('input[type=checkbox]').length, visibleItems: [...w.querySelectorAll('li, label')].filter(e => e.getBoundingClientRect().height > 0).length, h: Math.round(w.scrollHeight) }; });
    const before = await p.evaluate(() => document.querySelectorAll('.rtsb-product, li.product, .rtsb-grid-item').length);
    const lab = await p.evaluate(() => { const w = document.querySelector('.rtsb-archive-filters-wrapper'); const i = [...w.querySelectorAll('input[type=checkbox]')].find(x => x.closest('label, li') && x.closest('label, li').getBoundingClientRect().height > 0); if (!i) return null; const l = i.closest('label') || i.closest('li'); l.setAttribute('data-f11', '1'); return l.textContent.trim().replace(/\s+/g, ' ').slice(0, 40); });
    let after = null; if (lab) { await p.click('[data-f11]'); await sleep(5000); after = await p.evaluate(() => document.querySelectorAll('.rtsb-product, li.product, .rtsb-grid-item').length); }
    await p.screenshot({ path: path.join(OUT, dir, f + '-filtered.png') });
    console.log(u.padEnd(26), dir, 'closed cv', cv, '| open', JSON.stringify(st), '| tick', JSON.stringify(lab), before, '->', after, errs.length ? 'errors ' + JSON.stringify(errs) : '');
    await c.close(); break;
  } catch (e) { await c.close(); if (a === 2) console.log(u, dir, 'failed', String(e).slice(0, 120)); await sleep(5000); }
}
await br.close();
