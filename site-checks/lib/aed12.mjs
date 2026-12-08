// After item 1 went live: AED price styling applies in AED and not in USD; body padding unchanged. Usage: node aed12.mjs <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'aed12-' + Date.now()) });
for (const u of ['/shop/', '/shop/?currency=USD', '/product/14k-white-gold-diamond-ribbon-pendant/', '/']) for (const vp of [{ width: 390, height: 844, isMobile: true }, { width: 1440, height: 900 }]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(vp);
  await p.goto(B + u, { waitUntil: 'load', timeout: 120000 }); await new Promise(r => setTimeout(r, 3000));
  console.log(u.padEnd(50), vp.width, JSON.stringify(await p.evaluate(() => { const s = document.querySelector('.woocommerce-Price-currencySymbol'); const cs = s && getComputedStyle(s); const b = s && s.closest('.woocommerce-Price-amount')?.querySelector('bdi'); return { aedNow: document.body.classList.contains('tjs-aed-now'), sym: s && s.textContent.trim(), symMargin: cs?.marginLeft, symSize: cs?.fontSize, symBefore: s && getComputedStyle(s, '::before').content, bdi: b && getComputedStyle(b).display + '/' + getComputedStyle(b).alignItems, bodyPad: getComputedStyle(document.body).paddingTop }; })));
  await c.close();
}
await br.close();
