// Guest diagnosis for the UI/UX fixes: node uxdiag126.mjs <out.json>
// Finds what the largest paint is, what loads before it, what moves on Bespoke, and the exact elements behind each finding. Clicks nothing.
import puppeteer from 'puppeteer-core'; import fs from 'fs';
const B = 'https://thejewelsstore.com', out = {};
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
const run = async (key, path, vp, mobile, fn) => {
  const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(vp);
  if (mobile) { await p.setUserAgent('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36'); const c = await p.createCDPSession(); await c.send('Network.emulateNetworkConditions', { offline: false, latency: 150, downloadThroughput: 1.6e6 / 8 * 10, uploadThroughput: 750e3 / 8 * 10 }); }
  await p.evaluateOnNewDocument(() => {
    window.__ls = []; window.__lcpE = null;
    new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) window.__ls.push({ v: +e.value.toFixed(4), t: Math.round(e.startTime), src: (e.sources || []).map(s => { const n = s.node; return n ? (n.nodeName + '.' + (n.className && typeof n.className === 'string' ? n.className.split(' ').slice(0, 2).join('.') : '') + '#' + (n.id || '') + ' ' + JSON.stringify(s.previousRect) + '>' + JSON.stringify(s.currentRect)) : '?'; }) }); }).observe({ type: 'layout-shift', buffered: true });
    new PerformanceObserver(l => { const e = l.getEntries().pop(); const n = e.element; window.__lcpE = { t: Math.round(e.startTime), size: e.size, url: (e.url || '').slice(0, 140), el: n ? n.nodeName + '.' + (typeof n.className === 'string' ? n.className.split(' ').slice(0, 3).join('.') : '') : '' }; }).observe({ type: 'largest-contentful-paint', buffered: true });
  });
  await p.goto(B + path, { waitUntil: 'networkidle2', timeout: 90000 }); await new Promise(r => setTimeout(r, 3000));
  out[key] = await p.evaluate(fn).catch(e => ({ err: e.message })); console.log(key, JSON.stringify(out[key]).slice(0, 300)); await ctx.close();
};
const M = { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 }, D = { width: 1440, height: 900 };
const perf = () => { const l = window.__lcpE; const rs = performance.getEntriesByType('resource'); const before = rs.filter(r => r.responseEnd < (l ? l.t : 1e9)); return { lcp: l, before: before.length, kb: Math.round(before.reduce((a, r) => a + (r.transferSize || 0), 0) / 1024), big: before.sort((a, b) => b.transferSize - a.transferSize).slice(0, 10).map(r => Math.round(r.transferSize / 1024) + 'KB ' + r.initiatorType + ' ' + r.name.replace(location.origin, '').slice(0, 90) + ' ' + Math.round(r.responseEnd)), blocking: rs.filter(r => r.renderBlockingStatus === 'blocking').map(r => r.name.replace(location.origin, '').slice(0, 80)), preload: [...document.querySelectorAll('link[rel=preload]')].map(l => l.href.slice(-60) + ' ' + l.as) }; };
await run('m:home', '/', M, true, perf);
await run('m:shop', '/shop/', M, true, perf);
await run('m:bespoke', '/bespoke/', M, true, () => ({ shifts: window.__ls.slice(0, 12) }));
await run('d:bespoke', '/bespoke/', D, false, () => ({ shifts: window.__ls.slice(0, 12) }));
const sel = e => { let s = []; for (let n = e, i = 0; n && i < 4 && n !== document.body; n = n.parentElement, i++) s.unshift(n.nodeName.toLowerCase() + (n.id ? '#' + n.id : '') + (typeof n.className === 'string' && n.className.trim() ? '.' + n.className.trim().split(/\s+/).slice(0, 2).join('.') : '')); return s.join('>'); };
const find = () => {
  const vis = e => { const s = getComputedStyle(e), r = e.getBoundingClientRect(); return s.visibility !== 'hidden' && s.display !== 'none' && r.width > 0 && r.height > 0; };
  const sel = e => { let s = []; for (let n = e, i = 0; n && i < 4 && n !== document.body; n = n.parentElement, i++) s.unshift(n.nodeName.toLowerCase() + (n.id ? '#' + n.id : '') + (typeof n.className === 'string' && n.className.trim() ? '.' + n.className.trim().split(/\s+/).slice(0, 2).join('.') : '')); return s.join('>'); };
  const g = {}; const add = (k, e, x = '') => { const s = sel(e) + x; g[k] = g[k] || {}; g[k][s] = (g[k][s] || 0) + 1; };
  for (const e of document.querySelectorAll('body *')) {
    if (!vis(e)) continue; const own = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim().length > 1); if (!own) continue; const s = getComputedStyle(e);
    if (parseFloat(s.fontSize) < 12) add('small', e, ' ' + s.fontSize);
    if (/184, 135, 60|132, 132, 132/.test(s.color)) add('faint', e, ' ' + s.color + ' "' + e.textContent.trim().slice(0, 25) + '"');
  }
  for (const e of document.querySelectorAll('a[href],button,[role=button],input:not([type=hidden]),select')) {
    if (!vis(e)) continue; const r = e.getBoundingClientRect(); const b = getComputedStyle(e, '::before'), a = getComputedStyle(e, '::after');
    const hit = [b, a].some(x => x.content !== 'none' && x.position === 'absolute' && (parseFloat(x.width) >= 40 || parseFloat(x.height) >= 40 || x.inset !== 'auto'));
    if (innerWidth < 500 && (r.width < 32 || r.height < 32)) add('tiny', e, ' ' + Math.round(r.width) + 'x' + Math.round(r.height) + (hit ? ' HIT' : ''));
    const name = (e.getAttribute('aria-label') || e.innerText || e.value || e.title || e.querySelector('img[alt]')?.alt || '').trim(); if (!name) add('noname', e);
  }
  const ck = [...document.querySelectorAll('*')].find(e => e.shadowRoot && /cky|cookie|consent/i.test(e.nodeName + e.id + e.className)); g.cookie = ck ? { host: ck.nodeName + '#' + ck.id + '.' + ck.className, inner: [...ck.shadowRoot.querySelectorAll('[class]')].slice(0, 40).map(x => x.nodeName + '.' + (typeof x.className === 'string' ? x.className : '')).join(' | ').slice(0, 1500), h: Math.round(ck.shadowRoot.querySelector('[class]')?.getBoundingClientRect().height || 0) } : [...document.querySelectorAll('[class*=cky],[id*=cky],[class*=cookie],[id*=cookie]')].slice(0, 5).map(e => sel(e) + ' ' + Math.round(e.getBoundingClientRect().height));
  const bar = document.querySelector('.tjs-mobile-conversion'); g.buybar = bar ? { vis: vis(bar), rect: JSON.stringify(bar.getBoundingClientRect()), html: bar.innerText.slice(0, 120) } : null;
  g.h1 = [...document.querySelectorAll('h1')].map(sel);
  for (const k of ['small', 'faint', 'tiny', 'noname']) if (g[k]) g[k] = Object.entries(g[k]).sort((a, b) => b[1] - a[1]).slice(0, 18);
  return g;
};
for (const [k, path] of [['home', '/'], ['shop', '/shop/'], ['priced', '/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/'], ['cart', '/shopping-cart/']]) { await run('fm:' + k, path, M, true, find); await run('fd:' + k, path, D, false, find); }
await br.close(); fs.writeFileSync(process.argv[2], JSON.stringify(out, null, 1));
