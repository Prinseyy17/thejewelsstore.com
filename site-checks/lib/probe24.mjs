// 9 Dec: which element is the top WhatsApp quote button, and how the theme sizes price parts (for 5635 styles).
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, URL] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pr24-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 });
await p.goto(URL + '&nocache=' + Date.now(), { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 2500));
console.log(JSON.stringify(await p.evaluate(() => {
  const path = e => { const a = []; while (e && e !== document.body && a.length < 6) { a.push(e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (e.classList.length ? '.' + [...e.classList].slice(0, 3).join('.') : '')); e = e.parentElement; } return a.join(' < '); };
  const wa = [...document.querySelectorAll('a')].filter(a => /WHATSAPP QUOTE/i.test(a.textContent)).map(a => ({ path: path(a), href: a.href.slice(0, 40), bg: getComputedStyle(a).backgroundColor, bgi: getComputedStyle(a).backgroundImage.slice(0, 40) }));
  const inc = document.querySelector('.tjs-go-incl'); const parts = inc ? [...inc.querySelectorAll('*')].map(e => e.tagName + '.' + e.className + ' ' + getComputedStyle(e).fontSize + ' ' + getComputedStyle(e).fontFamily.slice(0, 20)) : [];
  return { wa, incPath: inc && path(inc), parts, incFont: inc && getComputedStyle(inc).fontSize };
}), null, 1));
await br.close();
