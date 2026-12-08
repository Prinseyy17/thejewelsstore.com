// Item 1 (7 Dec night) strict look check for xform12 (page-wide :has() -> server body classes): every element's computed style,
// live (A) vs rewritten page + tjs-css files (B), phone + desktop. Usage: node cs12.mjs <tmp> <path>...  (VPS=p390 limits viewports)
import puppeteer from 'puppeteer-core'; import path from 'path'; import { has12 } from './xform12.mjs';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'cs8-' + Date.now()) });
const VP = { p390: { width: 390, height: 844, isMobile: true, hasTouch: true }, d1440: { width: 1440, height: 900 } };
async function grab(u, vn, dir) {
  for (let a = 0; a < 4; a++) {
    const c = await br.createBrowserContext(); const p = await c.newPage();
    try {
      if (vn === 'p390') await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport(VP[vn]);
      if (dir === 'B' && !process.env.QB) { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + u.split("?")[0] + '*', resourceType: 'Document', requestStage: 'Response' }, { urlPattern: B + '/wp-content/uploads/tjs-css/*', resourceType: 'Stylesheet', requestStage: 'Response' }] }); cdp.on('Fetch.requestPaused', async e => { try { if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId }); const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body; await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(e.resourceType === 'Document' ? has12.htmlX(h) : has12.cssX(h), 'utf8').toString('base64') }); } catch (err) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} } }); }
      await p.goto(B + u + (process.env.QB ? (u.includes('?') ? '&' : '?') + (dir === 'A' ? process.env.QA : process.env.QB) : ''), { waitUntil: 'load', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot check');
      await sleep(6000);
      const r = await p.evaluate(() => {
        const skip = /^(transition|animation|will-change)/; const out = [];
        for (const el of document.querySelectorAll('body *')) {
          if (el.closest('.related, .up-sells, #wpadminbar') || /^(SCRIPT|STYLE|NOSCRIPT|TEMPLATE)$/.test(el.tagName)) continue;
          const one = s => { const o = {}; for (let i = 0; i < s.length; i++) { const k = s[i]; if (!skip.test(k)) o[k] = s.getPropertyValue(k); } return o; };
          out.push({ k: el.tagName + (el.id ? '#' + el.id : '') + '.' + String(el.className && el.className.baseVal !== undefined ? el.className.baseVal : el.className).trim().split(/\s+/).slice(0, 3).join('.'), s: one(getComputedStyle(el)), b: getComputedStyle(el, '::before').content + '|' + getComputedStyle(el, '::after').content });
        }
        return out;
      });
      await c.close(); return r;
    } catch (e) { await c.close(); if (a === 3) throw e; await sleep(8000); }
  }
}
for (const u of PAGES) for (const vn of Object.keys(VP).filter(v => !process.env.VPS || process.env.VPS.includes(v))) {
  const A = await grab(u, vn, 'A'), Bv = await grab(u, vn, 'B');
  if (A.length !== Bv.length) { console.log(u, vn, 'element count differs', A.length, Bv.length); }
  const n = Math.min(A.length, Bv.length); let diff = 0; const props = {}; const ex = [];
  for (let i = 0; i < n; i++) { if (A[i].k !== Bv[i].k) continue; const d = Object.keys(A[i].s).filter(k => A[i].s[k] !== Bv[i].s[k]); if (A[i].b !== Bv[i].b) d.push('content'); if (d.length) { diff++; for (const k of d) props[k] = (props[k] || 0) + 1; if (ex.length < (+process.env.EX || 4)) ex.push(A[i].k.slice(0, 60) + ' ' + d.slice(0, 3).map(k => k + ':' + (A[i].s[k] ?? A[i].b) + '→' + (Bv[i].s[k] ?? Bv[i].b)).join('; ').slice(0, 200)); } }
  console.log(u.padEnd(48), vn, 'elements', n, 'differ', diff, JSON.stringify(Object.entries(props).sort((a, b) => b[1] - a[1]).slice(0, 8))); for (const x of ex) console.log('     ', x);
}
await br.close();
