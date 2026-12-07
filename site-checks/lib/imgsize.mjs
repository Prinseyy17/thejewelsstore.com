// Photo sizes: for each visible image, displayed CSS size × DPR vs the file actually downloaded; plus the LCP element. Guest.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'is-' + Date.now()) });
for (const [k, vp] of [['phone', { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }], ['desk', { width: 1440, height: 900, deviceScaleFactor: 1 }]]) for (const u of PAGES) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(vp);
  await p.evaluateOnNewDocument(() => { window.__lcpEl = null; new PerformanceObserver(l => { for (const e of l.getEntries()) { window.__lcpEl = e.element; window.__lcpT = e.startTime; window.__lcpUrl = e.url; window.__lcpSize = e.size; } }).observe({ type: 'largest-contentful-paint', buffered: true }); });
  for (let a = 0; a < 4; a++) { try { await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 }); if (!/sgcaptcha/.test(p.url())) break; } catch (e) { } await sleep(8000); }
  await sleep(1500);
  const r = await p.evaluate(() => { const dpr = devicePixelRatio; const res = performance.getEntriesByType('resource'); const sz = u => { const e = res.find(x => x.name === u); return e ? Math.round(e.encodedBodySize / 1024) : null; };
    const imgs = [...document.images].filter(i => { const b = i.getBoundingClientRect(); return b.width > 60 && b.top < innerHeight * 1.5 && b.bottom > 0 && i.currentSrc; }).slice(0, 8).map(i => { const b = i.getBoundingClientRect(); return { file: i.currentSrc.split('/').pop().slice(0, 60), shown: Math.round(b.width * dpr) + 'x' + Math.round(b.height * dpr), natural: i.naturalWidth + 'x' + i.naturalHeight, kb: sz(i.currentSrc), loading: i.loading, fetchpriority: i.getAttribute('fetchpriority'), srcset: !!i.srcset, sizes: (i.sizes || '').slice(0, 40) }; });
    const l = window.__lcpEl; return { lcp: Math.round(window.__lcpT), lcpEl: l ? l.tagName + '.' + (l.className + '').slice(0, 50) : null, lcpUrl: (window.__lcpUrl || '').split('/').pop().slice(0, 60), lcpKB: sz(window.__lcpUrl), imgs }; });
  console.log('\n== ' + k + ' ' + u + ' LCP ' + r.lcp + ' ms ' + r.lcpEl + ' ' + r.lcpUrl + ' ' + r.lcpKB + ' KB'); for (const i of r.imgs) console.log('   ', JSON.stringify(i));
  await c.close();
}
await br.close();
