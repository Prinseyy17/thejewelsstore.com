// Live: does the delayed Ally widget appear, open, and load at once on a key press? Guest, desktop + phone.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const go = async (p, u, w) => { for (let a = 0; a < 4; a++) { try { await p.goto('https://thejewelsstore.com' + u, { waitUntil: w, timeout: 120000 }); await sleep(500); if (!/sgcaptcha/.test(p.url())) { await p.evaluate(() => 1); return; } } catch (e) { } await sleep(8000); } };
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'al-' + Date.now()) });
for (const [k, vp] of [['desk', { width: 1440, height: 900 }], ['phone', { width: 390, height: 844, isMobile: true, hasTouch: true }]]) for (const u of ['/', '/shop/', '/shopping-cart/']) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(vp); const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 80)));
  await go(p, u, 'load');
  const atLoad = await p.evaluate(() => !!document.querySelector('#ea11y-root'));
  await sleep(6000); await p.evaluate(() => document.getElementById('cookiez-banner')?.remove());
  const btn = await p.evaluate(() => { const root = document.querySelector('#ea11y-root'); if (!root) return null; const host = root.shadowRoot || root; const b = host.querySelector('button'); if (!b) return 'no-button'; const r = b.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2, label: b.getAttribute('aria-label') }; });
  let opened = null; if (btn && btn.x) { await p.mouse.click(btn.x, btn.y); await sleep(1500); opened = await p.evaluate(() => { const root = document.querySelector('#ea11y-root'); const host = root.shadowRoot || root; return !!window.ea11yWidget?.widget?.isOpen?.() || [...host.querySelectorAll('*')].some(e => /dialog/i.test(e.getAttribute('role') || '') && e.getBoundingClientRect().height > 200); }); if (u === '/') await p.screenshot({ path: path.join(OUT, `ally-${k}.png`) }); }
  // key press right after load
  const c2 = await br.createBrowserContext(); const p2 = await c2.newPage(); await p2.setViewport(vp); await go(p2, u, 'domcontentloaded'); await p2.keyboard.press('Tab'); const t0 = Date.now(); let fast = false; for (let i = 0; i < 40 && !fast; i++) { fast = await p2.evaluate(() => !!document.querySelector('#ea11y-root')); if (!fast) await sleep(250); } const keyMs = Date.now() - t0; await c2.close();
  console.log(k.padEnd(6), u.padEnd(16), JSON.stringify({ rootAtLoad: atLoad, button: btn && (btn.label || btn), opened, afterTabKey: fast ? keyMs + ' ms' : 'not within 10 s', errs }));
  await c.close();
}
await br.close();
