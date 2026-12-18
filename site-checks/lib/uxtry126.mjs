// Try page changes before going live: the live HTML is fetched and changed in this headless browser only.
// node uxtry126.mjs <outdir>
import puppeteer from 'puppeteer-core'; import fs from 'fs';
const B = 'https://thejewelsstore.com', OUT = process.argv[2];
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
const M = { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 };
const UA = 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36';
async function page(path, change, fn, shot) {
  const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(M); await p.setUserAgent(UA);
  const c = await p.createCDPSession(); await c.send('Network.emulateNetworkConditions', { offline: false, latency: 150, downloadThroughput: 2e6, uploadThroughput: 1e6 });
  await c.send('Emulation.setCPUThrottlingRate', { rate: 4 });
  await p.setRequestInterception(true);
  p.on('request', async r => {
    if (change && r.isNavigationRequest() && r.url().startsWith(B + path)) {
      const res = await fetch(r.url(), { headers: { 'user-agent': UA } }); let h = await res.text(); h = change(h);
      return r.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: h });
    } r.continue();
  });
  await p.evaluateOnNewDocument(() => { window.__l = []; window.__ls = [];
    new PerformanceObserver(l => { for (const e of l.getEntries()) window.__l.push(Math.round(e.startTime) + ' ' + (e.element ? e.element.nodeName + '.' + (typeof e.element.className === 'string' ? e.element.className.split(' ')[0] : '') : '') + ' ' + e.size + ' ' + (e.url || '').slice(-40)); }).observe({ type: 'largest-contentful-paint', buffered: true });
    new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) window.__ls.push(+e.value.toFixed(3)); }).observe({ type: 'layout-shift', buffered: true }); });
  await p.goto(B + path, { waitUntil: 'networkidle2', timeout: 120000 }); await new Promise(r => setTimeout(r, 4000));
  if (shot) await p.screenshot({ path: OUT + '/' + shot + '.jpg', quality: 70 });
  const r = await p.evaluate(fn || (() => ({ lcp: window.__l, cls: window.__ls.reduce((a, b) => a + b, 0).toFixed(3) })));
  await ctx.close(); return r;
}
const mode = process.argv[3] || 'home';
if (mode === 'home') {
  for (let i = 0; i < 2; i++) {
    console.log('base', JSON.stringify(await page('/', null)));
    console.log('novideo', JSON.stringify(await page('/', h => h.replace(/data-m="[^"]*"/, 'data-m=""'))));
    console.log('preload', JSON.stringify(await page('/', h => { const m = h.match(/background-image:url\(([^)]*tjs-hero[^)]*)\)!important\}/); return m ? h.replace('</title>', '</title><link rel="preload" as="image" href="' + m[1] + '" fetchpriority="high" media="(max-width:767px)">') : h; })));
  }
}
if (mode === 'bespoke') {
  console.log(JSON.stringify(await page('/bespoke/', null, () => ({ cls: window.__ls, t: window.__tl }), 'bespoke-m')));
  // timeline of section heights
  const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(M); await p.setUserAgent(UA);
  await p.evaluateOnNewDocument(() => { window.__tl = []; const t0 = performance.now(); const snap = () => { const c = document.querySelector('.tjs-bespoke') || document.querySelector('#content'); if (c) window.__tl.push(Math.round(performance.now() - t0) + 'ms doc=' + document.documentElement.scrollHeight + ' ' + [...c.children].map(x => (x.id || x.className || x.nodeName).toString().slice(0, 22) + ':' + Math.round(x.getBoundingClientRect().height)).join(' | ')); }; const iv = setInterval(snap, 250); setTimeout(() => clearInterval(iv), 6000); });
  await p.goto(B + '/bespoke/', { waitUntil: 'networkidle2' }); await new Promise(r => setTimeout(r, 4000));
  console.log((await p.evaluate(() => window.__tl)).filter((x, i, a) => i === 0 || x.split(' ').slice(1).join(' ') !== a[i - 1].split(' ').slice(1).join(' ')).join('\n'));
  await ctx.close();
}
await br.close();
