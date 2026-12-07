// Where are the variation-gallery files (rtwpvg) and the dashicons font actually used? Guest, desktop + phone; cart filled with one item.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'gu-' + Date.now()) });
const PAGES = ['/', '/shopping-cart/', '/my-checkout/', '/faqs/', '/about-us/', '/contact-us/', '/gift-ideas-your-girlfriend-will-actually-love/', '/my-account/', '/blog/', '/no-such-page-tjs/'];
for (const ph of [false, true]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(ph ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 900 });
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /wc-ajax=checkout|place_order/.test(r.url() + (r.postData() || ''))) r.abort(); else r.continue(); });
  await p.goto('https://thejewelsstore.com/product/14k-white-gold-diamond-ribbon-pendant/', { waitUntil: 'networkidle2', timeout: 120000 }); await sleep(1500);
  await p.evaluate(() => { document.getElementById('cookiez-banner')?.remove(); document.querySelector('form.cart .single_add_to_cart_button').click(); }); await sleep(5000);
  for (const u of PAGES) {
    await p.goto('https://thejewelsstore.com' + u, { waitUntil: 'networkidle2', timeout: 120000 }).catch(() => {}); await sleep(2000);
    // open any off-canvas cart / menu so their icons are counted too
    const r = await p.evaluate(() => {
      const dash = []; for (const e of document.querySelectorAll('body *')) for (const pse of ['::before', '::after', null]) { const cs = getComputedStyle(e, pse); if (/dashicons/i.test(cs.fontFamily) && (pse ? cs.content && cs.content !== 'none' && cs.content !== 'normal' : e.textContent.trim())) { const r = e.getBoundingClientRect(); dash.push((e.className + '').slice(0, 40) + (pse || '') + (r.width ? '' : '(hidden)')); } }
      return { dash: [...new Set(dash)].slice(0, 8), rtwpvgEls: document.querySelectorAll('[class*=rtwpvg]').length, qv: document.querySelectorAll('.rtsb-quick-view').length, galleryObj: typeof window.RTWPVG !== 'undefined' || typeof window.rtwpvg !== 'undefined' };
    });
    console.log((ph ? 'phone ' : 'desk  ') + u.padEnd(50), JSON.stringify(r));
  }
  await c.close();
}
await br.close();
