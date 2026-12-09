// 9 Dec: shape picker defaults ("As designed" for mixed-cut pieces), summary wording, desktop + phone, no errors (5635). Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'brooch27-' + Date.now()) });
for (const [id, want] of [[4988, 'Mixed'], [4986, 'Mixed'], [4916, 'Mixed'], [5029, 'Mixed'], [5035, 'Baguette'], [4844, 'Marquise'], [4854, 'Pear'], [5023, 'Round'], [5229, 'Round']]) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message)); await p.setViewport({ width: 1440, height: 1000 });
  await p.goto('https://thejewelsstore.com/?p=' + id + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
  const r = await p.evaluate(() => { const c = document.querySelector('input[name="tjs_go_shape"]:checked'); const opts = [...document.querySelectorAll('input[name="tjs_go_shape"]')].map(i => i.getAttribute('data-label')); const sum = (document.querySelector('.tjs-go__sum, [data-tjs-go-sum]') || document.querySelector('.tjs-go') || {}).innerText || ''; return { v: c && c.value, opts: opts.join(','), sum: (sum.match(/YOUR DESIGN[\s\S]{0,120}/) || [''])[0].replace(/\s+/g, ' ') }; });
  let after = '';
  if (r.v === 'Mixed') { await p.evaluate(() => { const i = document.querySelector('input[name="tjs_go_shape"][value="Pear"]'); i.checked = true; i.dispatchEvent(new Event('change', { bubbles: true })); }); await sleep(300); after = await p.evaluate(() => ((document.querySelector('.tjs-go').innerText.match(/YOUR DESIGN[\s\S]{0,120}/) || [''])[0]).replace(/\s+/g, ' ')); }
  console.log(id, r.v === want ? 'OK' : 'WANT ' + want, '| default', r.v, '| options', r.opts, '\n   ', r.sum, after ? '\n    picking Pear: ' + after : '', '| errors', errs.length ? errs : 'none');
  if (id === 4988) { await p.evaluate(() => { const e = document.querySelector('.tjs-go'); scrollTo(0, e.getBoundingClientRect().top + scrollY - 120); }); await p.evaluate(() => { const i = document.querySelector('input[name="tjs_go_shape"][value="Mixed"]'); i.checked = true; i.dispatchEvent(new Event('change', { bubbles: true })); const h = document.getElementById('cookiez-banner'); if (h) h.style.display = 'none'; }); await sleep(400); await p.screenshot({ path: path.join(OUT, 'fix-brooch.png') }); }
  await p.close(); }
await br.close();
