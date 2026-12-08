// Item 2 (7 Dec night) look check for cards13 (content-visibility on Shop / category cards 5+): live (A) vs page with the
// rule added (B), phone + desktop. Scrolls the whole page slowly (so every card gets drawn), then compares every card's
// position and size, the page height, the first-screen screenshot, and whether each card's photo loaded.
// Usage: node cv13.mjs <tmp> <path>...   (CV_LIVE=1, after going live: B = live page, A = live page with the rule taken out of our style files)
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs'; import { cards13 } from './xform13.mjs';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'cv13-' + Date.now()) });
const VP = { p390: { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 1 }, d1440: { width: 1440, height: 900 } };
async function grab(u, vn, mode) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  if (vn === 'p390') await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport(VP[vn]);
  if (mode === 'A' && process.env.CV_LIVE) { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + '/wp-content/uploads/tjs-css/*', resourceType: 'Stylesheet', requestStage: 'Response' }] });
    cdp.on('Fetch.requestPaused', async e => { try { const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const t = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body; const t2 = t.replace(/content-visibility:s*auto;s*contain-intrinsic-size:s*auto 300px;?/g, ''); if (t2 !== t) globalThis.__stripped = (globalThis.__stripped || 0) + 1;
      await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(t2, 'utf8').toString('base64') }); } catch (x) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (y) {} } }); }
  if (mode === 'B' && !process.env.CV_LIVE) { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u + '*', resourceType: 'Document', requestStage: 'Response' }] });
    cdp.on('Fetch.requestPaused', async e => { try { const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const t = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body;
      await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(cards13.htmlX(t), 'utf8').toString('base64') }); } catch (x) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (y) {} } }); }
  await p.goto(B + u, { waitUntil: 'load', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot check'); await sleep(3000);
  const h0 = await p.evaluate(() => document.documentElement.scrollHeight); const shot = await p.screenshot({ encoding: 'base64' });
  const cv = await p.evaluate(() => { const c = document.querySelector('.rtsb-row.rtsb-grid-layout1>.rtsb-col-grid:nth-child(6)'); return c ? getComputedStyle(c).contentVisibility : 'no card'; });
  for (let y = 0; y < 30000; y += 400) { await p.evaluate(y => scrollTo(0, y), y); await sleep(120); if (y > await p.evaluate(() => document.documentElement.scrollHeight)) break; }
  await sleep(2500); await p.evaluate(() => scrollTo(0, 0)); await sleep(800);
  const r = await p.evaluate(() => ({ h: document.documentElement.scrollHeight, cards: [...document.querySelectorAll('.rtsb-row.rtsb-grid-layout1>.rtsb-col-grid')].map(e => { const b = e.getBoundingClientRect(); const im = e.querySelector('img'); return [Math.round(b.left), Math.round(b.top + scrollY), Math.round(b.width), Math.round(b.height), im ? (im.complete && im.naturalWidth > 0 ? 1 : 0) : -1, (e.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 40)]; }) }));
  await c.close(); return { h0, shot, cv, ...r };
}
let bad = 0; const dp = await br.newPage();
async function pxdiff(x, y) { return dp.evaluate(async (x, y) => { const ld = s => new Promise(r => { const i = new Image(); i.onload = () => r(i); i.src = 'data:image/png;base64,' + s; }); const [a, b] = [await ld(x), await ld(y)];
  const cv = i => { const c = document.createElement('canvas'); c.width = i.width; c.height = i.height; const g = c.getContext('2d'); g.drawImage(i, 0, 0); return g.getImageData(0, 0, i.width, i.height).data; }; const A = cv(a), Bb = cv(b);
  let n = 0, x0 = 1e9, y0 = 1e9, x1 = -1, y1 = -1; for (let k = 0; k < A.length; k += 4) if (Math.abs(A[k] - Bb[k]) + Math.abs(A[k + 1] - Bb[k + 1]) + Math.abs(A[k + 2] - Bb[k + 2]) > 30) { n++; const p = k / 4, px = p % a.width, py = (p / a.width) | 0; x0 = Math.min(x0, px); y0 = Math.min(y0, py); x1 = Math.max(x1, px); y1 = Math.max(y1, py); }
  return { n, box: n ? x0 + ',' + y0 + '-' + x1 + ',' + y1 : '' }; }, x, y); }
for (const u of PAGES) for (const vn of Object.keys(VP)) {
  const a = await grab(u, vn, 'A'), b = await grab(u, vn, 'B'); const diffs = [];
  if (a.h !== b.h) diffs.push('height after scroll ' + a.h + ' vs ' + b.h);
  if (a.cards.length !== b.cards.length) diffs.push('cards ' + a.cards.length + ' vs ' + b.cards.length);
  a.cards.forEach((x, i) => { const y = b.cards[i]; if (y && x.slice(0, 5).join() !== y.slice(0, 5).join() && x[5] === y[5]) diffs.push('card ' + (i + 1) + ' ' + x.slice(0, 5).join(',') + ' vs ' + y.slice(0, 5).join(',')); });
  const a2 = await grab(u, vn, 'A'); const px = await pxdiff(a.shot, b.shot), px0 = await pxdiff(a.shot, a2.shot); const same = px.n <= px0.n * 1.5 + 50; fs.writeFileSync(path.join(TMP, 'cv13-' + vn + u.replace(/\W+/g, '_') + 'A.png'), Buffer.from(a.shot, 'base64')); fs.writeFileSync(path.join(TMP, 'cv13-' + vn + u.replace(/\W+/g, '_') + 'B.png'), Buffer.from(b.shot, 'base64'));
  const loaded = x => x.cards.filter(c => c[4] === 1).length + '/' + x.cards.length;
  console.log(u.padEnd(28), vn, '| content-visibility card 6:', a.cv, '->', b.cv, '| first height', a.h0, '->', b.h0, '| photos loaded', loaded(a), '->', loaded(b), '| first screen pixels differing', px.n, px.box, '(live vs live:', px0.n, px0.box + ')', '|', diffs.length ? 'DIFFS: ' + diffs.slice(0, 6).join('; ') : 'cards identical after scroll');
  if (diffs.length || !same) bad++;
}
if (process.env.CV_LIVE) console.log('rule taken out of', globalThis.__stripped || 0, 'style file loads in A'); await br.close(); console.log(bad ? 'CHECK ' + bad : 'ALL SAME');
