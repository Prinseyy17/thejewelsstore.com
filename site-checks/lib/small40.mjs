// 10 Dec small fixes: visible "quote" wording, price, alt text and buttons on the two priced rings, as a guest.
import puppeteer from 'puppeteer-core';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true }); const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
for (const w of [1280, 390]) for (const id of [5542, 5546]) { await p.setViewport({ width: w, height: 850 }); await p.goto('https://thejewelsstore.com/?p=' + id + '&nc=' + Date.now(), { waitUntil: 'domcontentloaded' }); await new Promise(r => setTimeout(r, 4000));
 console.log(w, id, JSON.stringify(await p.evaluate(() => ({ quote: document.body.innerText.split('\n').filter(l => /quot/i.test(l)), price: [...document.querySelectorAll('.price')].filter(x => x.getClientRects().length).slice(0, 1).map(x => x.innerText), hasNew: /Message us on WhatsApp for sizing help/.test(document.body.innerText), noalt: [...document.querySelectorAll('.woocommerce-product-gallery img,.rtsb-product-images img,[class*=rtwpvg] img')].filter(i => !i.alt).length })))); }
console.log('errors', errs.length ? errs : 'none'); await br.close();
