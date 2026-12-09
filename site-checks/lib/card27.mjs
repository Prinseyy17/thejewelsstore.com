// 9 Dec: phone product card: where the action icons and badges sit, and what the floating buttons are. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'card27-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/shop/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3500);
console.log(await p.evaluate(() => { const b = document.querySelector('.rtsb-wishlist-btn'); let e = b, chain = []; for (let i = 0; i < 5 && e; i++, e = e.parentElement) { const r = e.getBoundingClientRect(), s = getComputedStyle(e); chain.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 3).join('.') + ` pos:${s.position} t:${s.top} r:${s.right} l:${s.left} ${Math.round(r.left)},${Math.round(r.top)} ${Math.round(r.width)}x${Math.round(r.height)} flex:${s.flexDirection}`); }
  const card = b.closest('.rtsb-product, li.product, .product, [class*=product-item]'); const badges = card ? [...card.querySelectorAll('[class*=badge], [class*=onsale], [class*=label]')].map(x => String(x.className).slice(0, 50) + ' ' + Math.round(x.getBoundingClientRect().left) + ',' + Math.round(x.getBoundingClientRect().top)) : [];
  const ally = [...document.querySelectorAll('body *')].filter(x => /ally|accessib|ea11y|pojo/i.test(String(x.id) + ' ' + String(x.className)) && getComputedStyle(x).position === 'fixed').map(x => x.tagName + '#' + x.id + '.' + String(x.className).slice(0, 60) + ' ' + Math.round(x.getBoundingClientRect().left) + ',' + Math.round(x.getBoundingClientRect().top) + ' ' + Math.round(x.getBoundingClientRect().width));
  const wa = document.getElementById('tjsWhatsappFloat'), ws = getComputedStyle(wa);
  return 'icons: ' + chain.join('\n  < ') + '\ncard: ' + (card && card.className.slice(0, 80)) + '\nbadges: ' + badges.join(' | ') + '\nally: ' + ally.join(' | ') + '\nwa: right ' + ws.right + ' bottom ' + ws.bottom; }));
await br.close();
