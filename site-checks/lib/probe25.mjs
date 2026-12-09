// 9 Dec: find the cookie notice element and the shape-label sizes on a phone (for 5635 styles and screenshots).
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, URL] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pr25-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
await p.goto(URL + '&nocache=' + Date.now(), { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 4000)); await p.evaluate(() => document.querySelector('.tjs-go__row[data-row="shape"] .tjs-go__head')?.click());
console.log(JSON.stringify(await p.evaluate(() => {
  const fixed = [...document.querySelectorAll('body *')].filter(e => ['fixed', 'sticky'].includes(getComputedStyle(e).position) && e.offsetHeight > 30 && getComputedStyle(e).display !== 'none').map(e => e.tagName + '#' + e.id + '.' + [...e.classList].slice(0, 3).join('.') + ' sr=' + !!e.shadowRoot + ' ' + Math.round(e.getBoundingClientRect().top));
  const em = document.querySelector('.tjs-go__shape input[value="Marquise"]')?.closest('label').querySelector('em'); const cs = em && getComputedStyle(em);
  return { fixed, em: em && { fs: cs.fontSize, fw: cs.fontWeight, w: em.offsetWidth, sw: em.scrollWidth, ls: cs.letterSpacing, pad: getComputedStyle(em.closest('label').firstElementChild || em).padding } };
}), null, 1));
await br.close();
