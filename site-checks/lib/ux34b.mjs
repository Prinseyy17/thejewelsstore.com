// 9 Dec: debug for ux34: reduced-motion state, mask candidates, option heads with and without injection. Usage: <tmp> <ux.html>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, INJ] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const add = fs.readFileSync(INJ, 'utf8');
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ux34b-' + Date.now()) });
for (const inj of [false, true]) { const p = await br.newPage(); await p.setViewport({ width: 1280, height: 900 }); const errs = []; p.on('pageerror', e => errs.push(e.message)); p.on('console', m => { if (m.type() === 'error') errs.push('console: ' + m.text().slice(0, 120)); });
  if (inj) { await p.setRequestInterception(true); p.on('request', async r => { if (r.resourceType() === 'document' && r.isNavigationRequest()) { const res = await fetch(r.url()); let h = await res.text(); h = h.replace('</body>', add + '</body>'); r.respond({ status: res.status, contentType: 'text/html; charset=utf-8', body: h }); } else r.continue(); }); }
  await p.goto('https://thejewelsstore.com/?p=4844&nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
  console.log(inj ? 'injected' : 'plain', await p.evaluate(() => JSON.stringify({ url: location.href, rm: matchMedia('(prefers-reduced-motion: reduce)').matches, heads: document.querySelectorAll('.tjs-go__head').length, cand: document.querySelectorAll('.elementor-widget-heading .elementor-heading-title').length, belowFold: [...document.querySelectorAll('.elementor-widget-heading .elementor-heading-title')].filter(e => e.getBoundingClientRect().top >= innerHeight).length, masks: document.querySelectorAll('.tjs-mask,.tjs-mask-img').length })), errs.slice(0, 5));
  await p.close(); }
await br.close();
