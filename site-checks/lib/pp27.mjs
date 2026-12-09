// 9 Dec: phone product page: what sits between the top and Add to cart, and any bottom bar. Usage: <tmp> <ids...>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...IDS] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pp27-' + Date.now()) });
for (const id of IDS) { const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
  await p.goto('https://thejewelsstore.com/?p=' + id + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3500);
  console.log(id, await p.evaluate(() => { const lines = []; const g = document.querySelector('.rtwpvg-wrapper, .rtwpvg-images, .woocommerce-product-gallery');
    let e = g; const chain = []; while (e && e !== document.body) { const b = e.getBoundingClientRect(), s = getComputedStyle(e); chain.push(e.tagName + '.' + String(e.className).split(' ').slice(0, 3).join('.') + ' ' + Math.round(b.top + scrollY) + '+' + Math.round(b.height) + ' pad' + s.paddingTop + '/' + s.paddingBottom); e = e.parentElement; if (chain.length > 6) break; }
    lines.push('gallery chain: ' + chain.join(' < '));
    const kids = g ? [...g.querySelectorAll('*')].filter(x => x.children.length < 4).map(x => { const b = x.getBoundingClientRect(); return b.height > 30 && b.width > 50 ? x.tagName + '.' + String(x.className).split(' ').slice(0, 2).join('.') + ' ' + Math.round(b.top + scrollY) + '+' + Math.round(b.height) + 'x' + Math.round(b.width) : null; }).filter(Boolean).slice(0, 12) : [];
    lines.push('in gallery: ' + kids.join(' | '));
    const sum = document.querySelector('h1'); let s = sum; for (let i = 0; i < 4; i++) s = s.parentElement;
    const blocks = [...document.querySelectorAll('h1, .price, .woocommerce-product-details__short-description, .tjs-go, form.cart, .single_add_to_cart_button, .tjs-ai-grid, [class*=order-now], .quantity')].map(x => { const b = x.getBoundingClientRect(); return x.tagName + '.' + String(x.className).split(' ')[0] + ' @' + Math.round(b.top + scrollY) + '+' + Math.round(b.height); });
    lines.push('blocks: ' + blocks.join(' | '));
    const fixedBottom = [...document.querySelectorAll('body *')].filter(x => { const c = getComputedStyle(x); const b = x.getBoundingClientRect(); return c.position === 'fixed' && b.bottom > innerHeight - 120 && b.width > 200 && b.height > 30 && c.display !== 'none' && c.visibility !== 'hidden'; }).map(x => x.tagName + '#' + x.id + '.' + String(x.className).slice(0, 60) + ' ' + Math.round(x.getBoundingClientRect().top) + '+' + Math.round(x.getBoundingClientRect().height) + ' "' + x.innerText.replace(/\s+/g, ' ').slice(0, 60) + '"');
    lines.push('bottom bars: ' + fixedBottom.join(' | '));
    return lines.join('\n   '); }));
  await p.evaluate(() => scrollTo(0, 700)); await sleep(800);
  console.log('   after scroll, bottom bars:', await p.evaluate(() => [...document.querySelectorAll('body *')].filter(x => { const c = getComputedStyle(x); const b = x.getBoundingClientRect(); return c.position === 'fixed' && b.bottom > innerHeight - 120 && b.width > 200 && b.height > 30 && c.display !== 'none' && c.visibility !== 'hidden' && +c.opacity > 0.1; }).map(x => x.tagName + '#' + x.id + '.' + String(x.className).slice(0, 60) + ' "' + x.innerText.replace(/\s+/g, ' ').slice(0, 80) + '"').join(' | ')));
  await p.close(); }
await br.close();
