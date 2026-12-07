// Desktop header search check (guest, 1440 wide): on non-home pages, does the header search icon open the search panel
// by click and by Enter, and how many search-restore style blocks / runtime scripts are on the page? Usage: node search9.mjs <tmp> <path>...
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...PAGES] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'search9-' + Date.now()) });
for (const u of PAGES) for (let a = 0; a < 3; a++) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 90)));
  try {
    await p.setViewport({ width: 1440, height: 900 }); await p.goto('https://thejewelsstore.com' + u + '?tjs_s9=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); if (/sgcaptcha/.test(p.url())) throw new Error('bot');
    await sleep(3000);
    const info = await p.evaluate(() => ({ icons: document.querySelectorAll('#masthead .item-icon.rt-search').length, visible: [...document.querySelectorAll('#masthead .item-icon.rt-search')].filter(e => e.offsetWidth > 0).length, restored: document.querySelectorAll('[data-tjs-search-restored]').length, styleBlocks: document.querySelectorAll('style#tjs-desktop-header-search-restore').length, runtime: document.querySelectorAll('script#tjs-desktop-header-search-runtime').length }));
    const sel = '[data-tjs-vis-search]'; const where = await p.evaluate(() => { const e = [...document.querySelectorAll('#masthead .item-icon.rt-search, #masthead .rt-search, .tjs-header-search-toggle, [aria-label*=earch i]')].find(x => x.offsetWidth > 0 && x.getBoundingClientRect().top < 200); if (!e) return 'none'; e.setAttribute('data-tjs-vis-search', '1'); return e.tagName + '.' + e.className + ' ' + (e.getAttribute('aria-label') || ''); });
    const state = () => p.evaluate(() => ({ open: [...document.querySelectorAll('.open,.active,.is-open,[aria-expanded=true]')].filter(e => /search/i.test(e.id + e.className)).map(e => e.id || e.className).slice(0, 3), focus: document.activeElement && (document.activeElement.type || document.activeElement.tagName), searchVisible: [...document.querySelectorAll('input[type=search]')].some(i => i.offsetWidth > 0 && getComputedStyle(i).visibility !== 'hidden') }));
    info.target = where; info.before = await state();
    await p.click(sel); await sleep(600); const byClick = JSON.stringify(await state());
    await p.keyboard.press('Escape'); await p.evaluate(() => document.querySelectorAll('.open').forEach(e => { if (/search/i.test(e.id + e.className)) e.classList.remove('open'); })); await sleep(400);
    await p.focus(sel); await p.keyboard.press('Enter'); await sleep(600); const byEnter = JSON.stringify(await state());
    console.log(u.padEnd(30), JSON.stringify(info), 'opens by click', byClick, 'by Enter', byEnter, errs.length ? 'errors ' + JSON.stringify(errs) : ''); await c.close(); break;
  } catch (e) { await c.close(); if (a === 2) console.log(u, 'failed', String(e).slice(0, 120)); await sleep(5000); }
}
await br.close();
