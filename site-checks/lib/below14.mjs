// 8 Dec: what shows below the footer on desktop for a guest? Lists visible boxes under footer.site-footer and saves a bottom screenshot.
// Usage: MSYS_NO_PATHCONV=1 node below14.mjs <tmp> <path> [width]
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/', W = '1916'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'below14-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: +W, height: 960 });
await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'networkidle2', timeout: 120000 });
await p.evaluate(async () => { for (let y = 0; y < document.documentElement.scrollHeight; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } scrollTo(0, document.documentElement.scrollHeight); });
await sleep(2500);
const r = await p.evaluate(() => {
  const ft = document.querySelector('footer.site-footer'); const fb = ft.getBoundingClientRect().bottom + scrollY; const H = document.documentElement.scrollHeight;
  const out = [];
  for (const el of document.querySelectorAll('body *')) { const rc = el.getBoundingClientRect(); const cs = getComputedStyle(el); if (rc.height < 4 || rc.width < 10 || cs.visibility === 'hidden' || cs.position === 'fixed') continue; const top = rc.top + scrollY; if (top < fb - 1 || rc.right < 0 || rc.left > innerWidth) continue; let tr = '', e = el; while (e && e !== document.body) { const t = getComputedStyle(e).transform; if (t !== 'none') tr += t.slice(0, 30) + ';'; e = e.parentElement; } out.push({ tag: el.tagName, cls: String(el.className).slice(0, 70), top: Math.round(top), left: Math.round(rc.left), w: Math.round(rc.width), h: Math.round(rc.height), bg: cs.backgroundColor, txt: el.textContent.trim().slice(0, 30), color: cs.color, tr: tr.slice(0, 60), par: String(el.parentElement.className).slice(0, 60) }); }
  return { fb: Math.round(fb), H, innerH: innerHeight, out: out.slice(0, 40) };
});
console.log(JSON.stringify(r, null, 1));
await p.screenshot({ path: path.join(TMP, 'below14.png') });
await br.close();
