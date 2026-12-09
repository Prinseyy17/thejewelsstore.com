// 9 Dec: which CSS rules set the Order now text colour, and where the accessibility (Ally) button sits vs the phone bar.
// Usage: MSYS_NO_PATHCONV=1 node probe27.mjs <tmp> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pr27-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(6000);
const info = await p.evaluate(() => {
  const o = document.querySelector('form.cart .tjs-order-now'); const rules = [];
  const scan = (list, href) => { for (const r of list) { if (r.cssRules && !r.selectorText) { try { if (!r.media || matchMedia(r.media.mediaText).matches) scan(r.cssRules, href); } catch (e) {} continue; } if (!r.selectorText || !r.style) continue; let m = false; try { m = o.matches(r.selectorText); } catch (e) {} if (m && (r.style.color || r.style.getPropertyValue('-webkit-text-fill-color'))) rules.push({ href, sel: r.selectorText.slice(0, 300), color: r.style.color, pri: r.style.getPropertyPriority('color'), fill: r.style.getPropertyValue('-webkit-text-fill-color') }); } };
  for (const s of document.styleSheets) { try { scan(s.cssRules, (s.href || (s.ownerNode && s.ownerNode.id) || 'inline').slice(-60)); } catch (e) {} }
  const fixed = []; const walk = (root, host) => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot, e.tagName + (e.id ? '#' + e.id : '')); const cs = getComputedStyle(e); if (cs.position === 'fixed' && cs.display !== 'none') { const r = e.getBoundingClientRect(); if (r.width > 0 && r.height > 0) fixed.push({ host, tag: e.tagName, id: e.id, cls: String(e.className).slice(0, 120), rect: [r.left, r.top, r.width, r.height].map(Math.round), bottom: cs.bottom, right: cs.right, z: cs.zIndex, aria: e.getAttribute('aria-label') }); } } };
  walk(document, 'doc');
  return { inline: o.getAttribute('style'), rules, fixed }; });
console.log(JSON.stringify(info, null, 1)); await br.close();
