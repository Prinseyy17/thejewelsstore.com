// 8 Dec: guest check after the karat tidy-up. Desktop + phone: no 9K/14K/22K category links, phone menu label,
// quote form karat options on a price-on-request piece, and no script errors.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'karat16-' + Date.now()) });
for (const [vn, vp] of [['desktop', { width: 1400, height: 900 }], ['phone', { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }]]) for (const u of ['/', '/?p=5142', '/?p=4844']) {
  const p = await br.newPage(); await p.setViewport(vp); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  await p.goto('https://thejewelsstore.com' + u + (u.includes('?') ? '&' : '?') + 'v=' + Date.now(), { waitUntil: 'networkidle2', timeout: 120000 });
  const r = await p.evaluate(() => ({
    karatLinks: [...document.querySelectorAll('a')].filter(a => /\/(9k|14k|22k|pure)-gold\/?$/.test(a.getAttribute('href') || '')).length,
    goldMenu: [...document.querySelectorAll('a')].filter(a => /\/18k-gold\/?$/.test(a.getAttribute('href') || '')).length,
    mmLabel: (document.documentElement.innerHTML.match(/Shop Gold<\/b><span>([^<]+)/) || [])[1] || '-',
    quoteKarat: [...document.querySelectorAll('select[name="karat"] option')].map(o => o.value).join(',') || '-' }));
  console.log(vn.padEnd(7), u.padEnd(10), JSON.stringify(r), errs.length ? 'ERR ' + errs.join(';') : ''); await p.close(); }
await br.close();
