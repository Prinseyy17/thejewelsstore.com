// Shop filter panel on phones: how is it hidden while closed, how many elements, and what opens it. Usage: node filt11.mjs <tmp> [path]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/shop/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'filt11-' + Date.now()) });
const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com' + U + '?tjs_f11=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
const r = await p.evaluate(() => {
  const w = document.querySelector('.rtsb-archive-filters-wrapper'); if (!w) return 'no wrapper';
  const chain = []; for (let e = w; e && e !== document.body; e = e.parentElement) { const s = getComputedStyle(e); chain.push((e.id ? '#' + e.id : '') + '.' + [...e.classList].slice(0, 3).join('.') + ' disp=' + s.display + ' vis=' + s.visibility + ' pos=' + s.position + ' tf=' + (s.transform === 'none' ? '' : s.transform) + ' left=' + s.left + ' cv=' + s.contentVisibility + ' rect=' + JSON.stringify(e.getBoundingClientRect().toJSON ? [Math.round(e.getBoundingClientRect().left), Math.round(e.getBoundingClientRect().width)] : 0)); }
  const toggles = [...document.querySelectorAll('[class*=filter-toggle], [class*=filter-btn], .rtsb-filter-toggle, .product-filter-toggle, [class*=mobile-filter]')].filter(e => e.offsetWidth > 0).map(e => e.tagName + '.' + e.className.slice(0, 60) + ' "' + e.textContent.trim().slice(0, 20) + '"');
  return { els: w.querySelectorAll('*').length, chain: chain.slice(0, 7), toggles };
});
console.log(JSON.stringify(r, null, 1));
const snap = () => p.evaluate(() => { const w = document.querySelector('.rtsb-archive-filters-wrapper'); const s = getComputedStyle(w); return { wcls: w.className, pcls: w.parentElement.className, body: document.body.className.split(/s+/).filter(c => /filter|open|overlay|rtsb/i.test(c)).join(' '), vis: s.visibility, tf: s.transform, tr: s.transition, overlay: [...document.querySelectorAll('[class*=overlay]')].filter(e => e.offsetWidth > 0).map(e => e.className.slice(0, 50)) }; });
console.log('closed', JSON.stringify(await snap()));
await p.click('button.product-filter-toggle'); await sleep(1200); console.log('open  ', JSON.stringify(await snap()));
const closer = await p.evaluate(() => { const c = [...document.querySelectorAll('.rtsb-archive-filters-wrapper [class*=close], .rtsb-filter-close, [class*=overlay]')].find(e => e.offsetWidth > 0); if (!c) return 'none'; c.setAttribute('data-f11-close', '1'); return c.tagName + '.' + c.className.slice(0, 60); });
console.log('closer', closer); if (closer !== 'none') { await p.click('[data-f11-close]'); await sleep(1200); console.log('closed2', JSON.stringify(await snap())); }
await br.close();
