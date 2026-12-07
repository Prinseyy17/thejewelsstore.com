// Which rules make the Shop filter panel a hidden slide-out (position / visibility / transform), and at which widths.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'filt11b-' + Date.now()) });
for (const w of [390, 768, 1024, 1025, 1280]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport({ width: w, height: 900 });
  await p.goto('https://thejewelsstore.com/shop/?tjs_f11b=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
  const r = await p.evaluate(() => { const el = document.querySelector('.rtsb-archive-filters-wrapper'); const s = getComputedStyle(el); const out = []; const walk = (rules, media) => { for (const r of rules) { if (r.cssRules && !r.selectorText) { walk(r.cssRules, r.media ? r.media.mediaText : media); continue; } if (!r.selectorText) continue; let m = false; try { m = el.matches(r.selectorText); } catch (e) {} if (m && (r.style.getPropertyValue('visibility') === 'hidden' || r.style.getPropertyValue('position') === 'fixed')) out.push((media ? '@' + media + ' ' : '') + r.selectorText.slice(0, 100)); } }; for (const sh of document.styleSheets) { try { walk(sh.cssRules, ''); } catch (e) {} } return { pos: s.position, vis: s.visibility, toggle: !!document.querySelector('button.product-filter-toggle')?.offsetWidth, rules: out.slice(0, 5) }; });
  console.log(w, JSON.stringify(r)); await c.close();
}
await br.close();
