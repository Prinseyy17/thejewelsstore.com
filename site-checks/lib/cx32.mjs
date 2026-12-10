// 9 Dec: the collection tiles (home) and the three pages (21K-22K, Offers, Holiday specials) as a guest: screenshots, video state, cards, errors. Usage: <tmp> <outdir> [width]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, WS] = process.argv.slice(2); const W = +(WS || 1280); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'cx-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required'] });
const vp = W < 768 ? { width: W, height: 844, isMobile: true, hasTouch: true } : { width: W, height: 900 };
for (const [name, u] of [['home', 'https://thejewelsstore.com/'], ['purity', 'https://thejewelsstore.com/higher-purity-gold/'], ['offers', 'https://thejewelsstore.com/offers/'], ['holiday', 'https://thejewelsstore.com/holiday-specials/']]) {
  const p = await br.newPage(); await p.setViewport(vp); const errs = []; p.on('pageerror', e => errs.push(e.message));
  await p.goto(u + '?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
  await p.evaluate(() => { const c = document.getElementById('cookiez-banner'); if (c) c.remove(); });
  if (name === 'home') await p.evaluate(() => { const s = document.getElementById('tjsh2-collections'); if (s) s.scrollIntoView({ block: 'start' }); });
  await sleep(2500);
  const info = await p.evaluate(() => ({ title: (document.querySelector('.tjscx h1, #tjsh2-collections h2') || {}).textContent, videos: [...document.querySelectorAll('video[data-cx-src]')].map(v => (v.src ? 'loaded' : 'not loaded') + (v.paused ? '/paused' : '/playing') + ' ' + v.readyState), cards: document.querySelectorAll('.tjscx .card').length, firstCard: (document.querySelector('.tjscx .card') || {}).innerText, empty: (document.querySelector('.tjscx .empty h2') || {}).textContent, hol: [...document.querySelectorAll('.tjscx .hol div')].map(d => d.innerText.replace(/\n/g, ': ')).join(' | '), hscroll: document.documentElement.scrollWidth > innerWidth }));
  console.log(name, JSON.stringify(info), 'errors', errs.length ? errs : 'none');
  await p.screenshot({ path: path.join(OUT, 'cx-' + name + '-' + W + '.png') }); await p.close(); }
await br.close();
