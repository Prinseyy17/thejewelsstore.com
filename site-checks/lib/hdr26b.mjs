// 9 Dec: header hides on scroll down and returns on scroll up (snippet 5662). Usage: <tmp> <outdir> <inject: 0|1> <urls...> (1 injects scratch hdr.css/hdr.js for trying changes)
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, OUT, INJ, ...U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const css = INJ === '1' ? fs.readFileSync(path.join(TMP, '..', 'hdr.css'), 'utf8') : ''; const js = INJ === '1' ? fs.readFileSync(path.join(TMP, '..', 'hdr.js'), 'utf8') : '';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hdrb-' + Date.now()) });
for (const phone of [false, true]) for (const u of U) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
  await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
  if (css) { await p.addStyleTag({ content: css }); await p.addScriptTag({ content: js }); }
  await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
  const st = () => p.evaluate(() => { const h = document.getElementById('masthead'), r = h.getBoundingClientRect(); const f = document.querySelector('.elementor-element-df2ea54, .elementor-434 .elementor-element-11c5887'); return 'y' + Math.round(scrollY) + ' hdr ' + Math.round(r.top) + '..' + Math.round(r.bottom) + ' ' + (h.className.match(/headroom--(un)?pinned/) || ['-'])[0] + (f ? ' sticky@' + Math.round(f.getBoundingClientRect().top) : ''); });
  const L = ['snippet in page: ' + await p.evaluate(() => !!document.getElementById('tjs-header-retract'))]; const wheel = async (dy, n) => { for (let i = 0; i < n; i++) { await p.mouse.wheel({ deltaY: dy }); await sleep(120); } await sleep(500); };
  await p.mouse.move(600, 500); L.push('top ' + await st());
  await wheel(120, 3); L.push('down 360 ' + await st());
  await wheel(120, 10); L.push('down more ' + await st());
  await p.screenshot({ path: path.join(OUT, `hdr-${phone ? 'p' : 'd'}-${INJ}-${U.indexOf(u)}-down.png`) });
  await wheel(-60, 1); L.push('up 60 ' + await st());
  await p.screenshot({ path: path.join(OUT, `hdr-${phone ? 'p' : 'd'}-${INJ}-${U.indexOf(u)}-up.png`) });
  await wheel(120, 2); L.push('down again ' + await st());
  await p.keyboard.press('Tab'); await sleep(400); L.push('tab ' + await st());
  await p.evaluate(() => scrollTo(0, 0)); await sleep(600); L.push('back to top ' + await st());
  console.log((phone ? 'phone ' : 'desktop ') + u.replace('https://thejewelsstore.com', ''), '\n   ' + L.join('\n   '), '\n   errors', errs.length ? errs : 'none'); await p.close();
}
await br.close();
