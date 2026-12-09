// 9 Dec: screenshots of the two edge tabs (phone, desktop) and the WhatsApp tab's link. Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'wac-' + Date.now()) });
for (const vp of [{ width: 390, height: 844, isMobile: true, hasTouch: true }, { width: 1440, height: 900 }]) { const p = await br.newPage(); await p.setViewport(vp);
  await p.goto('https://thejewelsstore.com/shop/?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5500);
  await p.evaluate(() => { const sr = document.getElementById('cookiez-banner').shadowRoot; sr.querySelectorAll('.cc-dialog-container--box, .cc-dialog-container').forEach(e => e.remove()); scrollTo(0, 700); }); await sleep(1500);
  const w = await p.evaluate(() => { const a = document.getElementById('tjsWhatsappFloat'), r = a.getBoundingClientRect(); return a.href + ' ' + Math.round(r.left) + ',' + Math.round(r.top) + ' ' + Math.round(r.width) + 'x' + Math.round(r.height); });
  const clip = vp.width < 768 ? { x: 190, y: 420, width: 200, height: 424 } : { x: 1040, y: 500, width: 400, height: 400 };
  await p.screenshot({ path: path.join(OUT, 'tabs-' + vp.width + '.png') }); console.log(vp.width, 'WhatsApp', w); await p.close(); }
await br.close();
