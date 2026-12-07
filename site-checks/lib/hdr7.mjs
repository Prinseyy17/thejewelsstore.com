// Step 7 check: header look with the snippet-4891 script inline (?tjs_js_inline=1) vs as a deferred file (?tjs_js_file=1),
// guest, phone. Prints the computed background of the header and the style rules that set it. Usage: node hdr7.mjs <tmp> <path>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hdr7-' + Date.now()) });
for (const q of (process.env.Q || 'tjs_js_inline=1,tjs_js_file=1').split(',')) {
  const c = await br.createBrowserContext(); const p = await c.newPage();
  await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 120)));
  await p.goto('https://thejewelsstore.com' + U + (U.includes('?') ? '&' : '?') + q, { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
  const r = await p.evaluate(() => {
    const pt = document.elementFromPoint(200, 20); const chain = []; let e = pt;
    while (e && chain.length < 8) { const cs = getComputedStyle(e); chain.push((e.tagName + '.' + [...e.classList].slice(0, 4).join('.')).slice(0, 90) + ' bg=' + cs.backgroundColor + ' img=' + cs.backgroundImage.slice(0, 60)); e = e.parentElement; }
    return { file: !!document.getElementById('tjs-polish-file'), html: document.documentElement.className.slice(0, 200), body: document.body.className.split(/\s+/).filter(c => /tjs|header|scroll|sticky/.test(c)).join(' '), chain, styleIds: [...document.querySelectorAll('style[id*=tjs]')].map(s => s.id).join(' ') };
  });
  await p.screenshot({ path: path.join(TMP, 'hdr7-' + q.split('=')[0] + '.png'), clip: { x: 0, y: 0, width: 390, height: 90 } });
  console.log(q, JSON.stringify(r, null, 1), 'errors', JSON.stringify(errs)); await c.close();
}
await br.close();
