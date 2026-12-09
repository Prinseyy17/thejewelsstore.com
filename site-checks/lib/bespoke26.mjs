// 9 Dec: guest check of /bespoke/ (Forminator form 5659): fields, upload limits, empty-submit errors. Sends nothing.
// Usage: MSYS_NO_PATHCONV=1 node bespoke26.mjs <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'besp-' + Date.now()) });
for (const phone of [false, true]) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message)); const posts = [];
  await p.setRequestInterception(true); p.on('request', r => { if (r.method() === 'POST' && /admin-ajax/.test(r.url()) && /forminator_submit/.test(r.postData() || '')) { posts.push('submit blocked'); r.abort(); } else r.continue(); });
  await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  const res = await p.goto('https://thejewelsstore.com/bespoke/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3500);
  await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
  const info = await p.evaluate(() => { const f = document.querySelector('form.forminator-custom-form'); if (!f) return { form: false, title: document.title };
    return { status: 'ok', title: document.title, h1: (document.querySelector('h1') || {}).textContent, robots: (document.querySelector('meta[name=robots]') || {}).content,
      labels: [...f.querySelectorAll('.forminator-label')].map(l => l.textContent.replace(/\s+/g, ' ').trim()), descs: [...f.querySelectorAll('.forminator-description')].map(l => l.textContent.trim()),
      upload: (() => { const i = f.querySelector('input[type=file]'); return i ? { multiple: i.multiple, accept: i.accept, name: i.name } : null; })(), honeypot: !!f.querySelector('input[name^=input_][class*=hidden], .forminator-hidden input, input[name*=honeypot]'),
      submit: (f.querySelector('.forminator-button-submit') || {}).textContent, overflow: document.documentElement.scrollWidth - innerWidth, inMenu: [...document.querySelectorAll('nav a, header a')].some(a => /bespoke/.test(a.href)) }; });
  console.log(phone ? 'phone' : 'desktop', res.status(), JSON.stringify(info));
  await p.evaluate(() => { const f = document.querySelector('form.forminator-custom-form'); scrollTo(0, 0); }); await sleep(400);
  await p.screenshot({ path: path.join(OUT, `bespoke-${phone ? 'phone' : 'desktop'}.png`), fullPage: false });
  await p.evaluate(() => document.querySelector('form.forminator-custom-form .forminator-button-submit').click()); await sleep(1500);
  console.log('  empty submit ->', JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('.forminator-error-message, .forminator-response-message')].map(e => e.textContent.trim()).filter(Boolean))), posts.length ? posts : 'no submit sent', 'errors', errs.length ? errs : 'none');
  if (phone) { await p.evaluate(() => { const f = document.querySelector('form.forminator-custom-form'); scrollTo(0, f.getBoundingClientRect().top + scrollY - 120); }); await sleep(300); await p.screenshot({ path: path.join(OUT, 'bespoke-phone-errors.png') }); }
  await p.close();
}
await br.close();
