// Guest screenshots for the site-look work. Usage: node lookshots.mjs <scratch> <outDir> [query]
// Captures: header crop + first screen at 1440/1920/390 for home, shop, rings, product; full-page product & shop at 1440 and 390.
import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';
const [SCR, OUT, Q = ''] = process.argv.slice(2);
fs.mkdirSync(OUT, { recursive: true });
const sleep = ms => new Promise(r => setTimeout(r, ms));
const PAGES = {
  home: 'https://thejewelsstore.com/',
  shop: 'https://thejewelsstore.com/shop/',
  rings: 'https://thejewelsstore.com/product-category/rings/',
  product: 'https://thejewelsstore.com/product/14k-white-gold-diamond-ribbon-pendant/',
  quote: 'https://thejewelsstore.com/product/18k-yellow-gold-emerald-cut-diamond-solitaire-ring/',
};
const VPS = { d1440: { width: 1440, height: 900 }, d1280: { width: 1280, height: 800 }, d1920: { width: 1920, height: 1080 }, p390: { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true } };
const PUA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1';
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(SCR, 'look-' + Date.now()), args: ['--no-first-run'] });
const errs = [];
const facts = {};
for (const [vk, vp] of Object.entries(VPS)) {
  const ctx = await b.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(vp);
  if (vp.isMobile) await p.setUserAgent(PUA);
  p.on('pageerror', e => errs.push(vk + ' ' + e.message.slice(0, 100)));
  for (const [pk, url] of Object.entries(PAGES)) {
    for (let a = 0; a < 4; a++) { try { await p.goto(url + (Q ? (url.includes('?') ? '&' : '?') + Q : ''), { waitUntil: 'networkidle2', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('captcha ' + p.url()); break; } catch (e) { console.error('retry', vk, pk, a, e.message.slice(0, 80)); await sleep(8000); } } await sleep(2500);
    await p.evaluate(() => { document.querySelectorAll('#cookiez-banner, .cookiez-banner, [class*="cookie-banner"], [id*="cookie"]').forEach(e => { if (getComputedStyle(e).position === 'fixed') e.style.display = 'none'; }); });
    const f = await p.evaluate(() => {
      const q = s => document.querySelector(s); const fs = e => e ? getComputedStyle(e).fontSize : null;
      const H = document.getElementById('masthead');
      return {
        headerH: H ? Math.round(H.getBoundingClientRect().height) : null,
        nav: [...document.querySelectorAll('#primary-menu > li > a')].filter(a => a.offsetParent).map(a => a.textContent.trim()).join('|'),
        navFs: fs(q('#primary-menu > li > a')), bodyFs: fs(q('.woocommerce-product-details__short-description, .tjs-shop-intro p, .tjsh2 .lead, p')),
        h1: (q('h1') || {}).textContent?.trim().slice(0, 40), h1Fs: fs(q('h1')),
        zoom: getComputedStyle(document.documentElement).zoom,
        overflowX: document.documentElement.scrollWidth > window.innerWidth + 1,
        retailValue: !!q('#tjsRetailValue:not([hidden])'), retailHead: !!q('#tjs-retail-value-title'), specs: !!q('#tjsRetailSpecs:not([hidden])'),
        ready: document.querySelectorAll('.tjs-ready-nav').length,
      };
    });
    facts[vk + '/' + pk] = f;
    const hh = Math.min(200, (f.headerH || 80) + 70);
    await p.screenshot({ path: path.join(OUT, `${vk}-${pk}-header.png`), clip: { x: 0, y: 0, width: vp.width, height: hh } });
    await p.screenshot({ path: path.join(OUT, `${vk}-${pk}.jpg`), type: 'jpeg', quality: 70 });
    if ((vk === 'd1440' || vk === 'p390') && (pk === 'product' || pk === 'shop' || pk === 'quote')) {
      // Since 7 Dec, Shop / category cards 5+ are drawn only near the screen (content-visibility:auto, 300px stand-in height),
      // so scroll the whole page first: each card is then drawn once and keeps its real height for the full-page capture.
      for (let y = 0; y < 40000; y += 500) { if (y > await p.evaluate(() => document.documentElement.scrollHeight)) break; await p.evaluate(y => scrollTo(0, y), y); await new Promise(r => setTimeout(r, 100)); }
      await p.evaluate(() => scrollTo(0, 0)); await new Promise(r => setTimeout(r, 800));
      await p.screenshot({ path: path.join(OUT, `${vk}-${pk}-full.jpg`), type: 'jpeg', quality: 60, fullPage: true });
    }
  }
  await ctx.close();
}
fs.writeFileSync(path.join(OUT, 'facts.json'), JSON.stringify({ facts, errs }, null, 1));
console.log(JSON.stringify({ facts, errs }, null, 1));
await b.close();
