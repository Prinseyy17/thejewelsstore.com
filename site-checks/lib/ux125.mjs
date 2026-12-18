// Guest shopper and UI/UX check: node ux125.mjs <out dir>
// Visits the main pages as a guest (fresh browser, no sign-in) on a phone (390x844) and a desktop (1440x900).
// Records load timings, script errors, broken images, sideways scroll, small tap targets, small or faint text,
// unlabelled controls, heading structure, then screenshots the first screen and the full page. Clicks nothing.
import puppeteer from 'puppeteer-core'; import fs from 'fs';
const O = process.argv[2]; fs.mkdirSync(O, { recursive: true });
const B = 'https://thejewelsstore.com';
const PAGES = { home: '/', shop: '/shop/', rings: '/product-category/rings/', priced: '/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/', onrequest: '/product/18k-yellow-gold-pear-and-marquise-diamond-open-wreath-ring/', cart: '/shopping-cart/', contact: '/contact-us/', about: '/about-us/', returns: '/products-returns/', faqs: '/faqs/', bespoke: '/bespoke/', blog: '/blog/' };
const VIEWS = { m: { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 }, d: { width: 1440, height: 900, deviceScaleFactor: 1 } };
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
const R = {}; const links = new Set();
for (const [vk, vp] of Object.entries(VIEWS)) for (const [pk, path] of Object.entries(PAGES)) {
  const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(vp);
  if (vk === 'm') await p.setUserAgent('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36');
  const errs = [], bad = [];
  p.on('pageerror', e => errs.push('js: ' + e.message.slice(0, 140)));
  p.on('console', m => { if (m.type() === 'error') errs.push('console: ' + m.text().slice(0, 140)); });
  p.on('response', r => { if (r.status() >= 400 && r.url().startsWith(B)) bad.push(r.status() + ' ' + r.url().slice(B.length, B.length + 120)); });
  await p.evaluateOnNewDocument(() => { window.__cls = 0; window.__lcp = 0; new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) window.__cls += e.value; }).observe({ type: 'layout-shift', buffered: true }); new PerformanceObserver(l => { const e = l.getEntries(); window.__lcp = e[e.length - 1].startTime; }).observe({ type: 'largest-contentful-paint', buffered: true }); });
  const t0 = Date.now(); let ok = true;
  try { await p.goto(B + path, { waitUntil: 'networkidle2', timeout: 60000 }); } catch (e) { ok = false; errs.push('load: ' + e.message.slice(0, 100)); }
  await new Promise(r => setTimeout(r, 2500));
  const m = await p.evaluate((vw) => {
    const nav = performance.getEntriesByType('navigation')[0] || {};
    const vis = e => { const s = getComputedStyle(e), r = e.getBoundingClientRect(); return s.visibility !== 'hidden' && s.display !== 'none' && +s.opacity > 0.05 && r.width > 0 && r.height > 0; };
    const lum = c => { const v = c.match(/[\d.]+/g).slice(0, 3).map(x => { x = x / 255; return x <= .03928 ? x / 12.92 : ((x + .055) / 1.055) ** 2.4; }); return .2126 * v[0] + .7152 * v[1] + .0722 * v[2]; };
    const bgOf = e => { for (let n = e; n; n = n.parentElement) { const s = getComputedStyle(n); if (s.backgroundImage !== 'none') return null; const c = s.backgroundColor; const a = c.match(/[\d.]+/g); if (a && (a.length < 4 || +a[3] > .9)) return c; } return 'rgb(255,255,255)'; };
    // text: small and faint
    const small = [], faint = [];
    for (const e of document.querySelectorAll('body *')) {
      if (!vis(e)) continue; const own = [...e.childNodes].filter(n => n.nodeType === 3 && n.textContent.trim().length > 1).map(n => n.textContent.trim()).join(' '); if (!own) continue;
      const s = getComputedStyle(e), fs = parseFloat(s.fontSize);
      if (fs < 12 && own.length > 3) small.push(fs + 'px "' + own.slice(0, 50) + '"');
      const bg = bgOf(e); if (!bg) continue; const a = s.color.match(/[\d.]+/g); if (a.length > 3 && +a[3] < .9) continue;
      const L1 = lum(s.color), L2 = lum(bg), cr = (Math.max(L1, L2) + .05) / (Math.min(L1, L2) + .05), big = fs >= 24 || (fs >= 18.66 && +s.fontWeight >= 700);
      if (cr < (big ? 3 : 4.5)) faint.push(cr.toFixed(2) + ' ' + s.color + ' on ' + bg + ' ' + fs + 'px "' + own.slice(0, 40) + '"');
    }
    // taps
    const tiny = [], noname = [];
    for (const e of document.querySelectorAll('a[href],button,input:not([type=hidden]),select,textarea,[role=button]')) {
      if (!vis(e)) continue; const r = e.getBoundingClientRect();
      const name = (e.getAttribute('aria-label') || e.innerText || e.value || e.title || e.getAttribute('alt') || (e.querySelector('img[alt]')?.alt) || (e.labels && e.labels[0]?.innerText) || e.placeholder || '').trim();
      if (!name) noname.push(e.tagName.toLowerCase() + (e.className && typeof e.className === 'string' ? '.' + e.className.split(' ')[0] : '') + ' ' + (e.getAttribute('href') || '').slice(0, 50));
      if (vw < 500 && (r.width < 32 || r.height < 32) && r.top < 20000) tiny.push(Math.round(r.width) + 'x' + Math.round(r.height) + ' ' + (name || e.tagName).slice(0, 30));
    }
    const imgs = [...document.images].filter(i => vis(i)); const broken = imgs.filter(i => i.complete && i.naturalWidth === 0).map(i => (i.currentSrc || i.src).split('/').pop());
    const noalt = imgs.filter(i => !i.hasAttribute('alt')).map(i => (i.currentSrc || i.src).split('/').pop().slice(0, 50));
    const wide = [...document.querySelectorAll('body *')].filter(e => { const r = e.getBoundingClientRect(); return r.right > vw + 2 && vis(e) && r.width < 4000; }).slice(0, 5).map(e => e.tagName + '.' + (typeof e.className === 'string' ? e.className.split(' ')[0] : '') + ' ' + Math.round(e.getBoundingClientRect().right));
    const hs = [...document.querySelectorAll('h1,h2,h3')].filter(vis).map(h => h.tagName + ':' + h.innerText.trim().slice(0, 40));
    const links = [...document.querySelectorAll('a[href]')].map(a => a.href).filter(h => h.startsWith(location.origin) && !h.includes('#') && !/add-to-cart|wp-admin|logout|wp-login|\?/.test(h));
    return { ttfb: Math.round(nav.responseStart || 0), dcl: Math.round(nav.domContentLoadedEventEnd || 0), load: Math.round(nav.loadEventEnd || 0), lcp: Math.round(window.__lcp), cls: +window.__cls.toFixed(3), bytes: Math.round(performance.getEntriesByType('resource').reduce((a, r) => a + (r.transferSize || 0), 0) / 1024), reqs: performance.getEntriesByType('resource').length, sideScroll: document.documentElement.scrollWidth > vw + 1, docW: document.documentElement.scrollWidth, wide, h1: hs.filter(h => h.startsWith('H1')).length, heads: hs.slice(0, 12), small: small.slice(0, 12), smallN: small.length, faint: faint.slice(0, 12), faintN: faint.length, tiny: tiny.slice(0, 15), tinyN: tiny.length, noname: noname.slice(0, 10), nonameN: noname.length, broken, noalt: noalt.slice(0, 6), title: document.title, height: document.documentElement.scrollHeight, links };
  }, vp.width).catch(e => ({ err: e.message }));
  (m.links || []).forEach(l => links.add(l)); delete m.links;
  R[vk + ':' + pk] = { ok, wall: Date.now() - t0, ...m, errs: [...new Set(errs)].slice(0, 8), bad: [...new Set(bad)].slice(0, 8) };
  await p.screenshot({ path: `${O}/${vk}-${pk}-top.jpg`, type: 'jpeg', quality: 70 });
  await p.screenshot({ path: `${O}/${vk}-${pk}-full.jpg`, type: 'jpeg', quality: 55, fullPage: true, captureBeyondViewport: true }).catch(() => { });
  console.log(vk, pk, ok, R[vk + ':' + pk].lcp, R[vk + ':' + pk].errs.length);
  await ctx.close();
}
await br.close();
// internal links: every link found on those pages, fetched once as a guest
const L = [...links].slice(0, 400), dead = []; const q = L.slice();
const w = async () => { while (q.length) { const u = q.pop(); try { const r = await fetch(u, { method: 'GET', redirect: 'follow', headers: { 'user-agent': 'Mozilla/5.0' } }); if (r.status >= 400) dead.push(r.status + ' ' + u); } catch (e) { dead.push('fail ' + u); } } };
await Promise.all([w(), w(), w(), w(), w()]);
R.links = { checked: L.length, dead };
fs.writeFileSync(`${O}/ux.json`, JSON.stringify(R, null, 1)); console.log('links', L.length, 'dead', dead.length);
