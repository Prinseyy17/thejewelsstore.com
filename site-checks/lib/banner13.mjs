// Item 3 (7 Dec night): the cookie banner (cookiez plugin) adds its CSS to <head> as <style id="cc-banner-main-styles">
// (webpack style-loader) only so it can copy the text into its shadow DOM. What is in that CSS, and how much page-wide
// restyle work does adding it cause? Guest phone, 4x CPU, first visit (banner shown). Usage: node banner13.mjs <tmp> [path]
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [TMP, U = '/shop/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'b13-' + Date.now()) });
const p = await br.newPage(); await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
const cdp = await p.createCDPSession(); await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 });
await p.evaluateOnNewDocument(() => { window.__ins = null; new MutationObserver(ms => { for (const m of ms) for (const n of m.addedNodes) if (n.id === 'cc-banner-main-styles' && !window.__ins) window.__ins = performance.now(); }).observe(document, { childList: true, subtree: true }); });
const file = path.join(TMP, 'b13.json'); await p.tracing.start({ path: file, categories: ['devtools.timeline', 'disabled-by-default-devtools.timeline', 'blink.user_timing'] });
await p.goto('https://thejewelsstore.com' + U, { waitUntil: 'load', timeout: 180000 }); await sleep(6000); await p.tracing.stop();
const info = await p.evaluate(() => { const s = document.getElementById('cc-banner-main-styles'); return { ins: window.__ins, len: s ? s.textContent.length : 0, css: s ? s.textContent : '', origin: performance.timeOrigin }; });
await br.close();
const sels = []; for (const x of info.css.replace(/\/\*[\s\S]*?\*\//g, '').matchAll(/([^{}@;]+)\{/g)) for (const q of x[1].split(/,(?![^(]*\))/)) { const t = q.trim(); if (t && !/^(from|to|\d+%)$/.test(t)) sels.push(t); }
const kind = {}; for (const q of sels) { const r = q.split(/[\s>+~]+/).pop(); const k = /\.[\w-]/.test(r) ? 'rightmost has a class' : /#/.test(r) ? 'rightmost has an id' : /^:host/.test(q) ? ':host' : 'NO class/id (checked against every element): ' + r.slice(0, 30); kind[k] = (kind[k] || 0) + 1; }
console.log('banner CSS in <head>:', info.len, 'chars,', sels.length, 'selectors; inserted at', Math.round(info.ins), 'ms'); console.log(kind);
const ev = JSON.parse(fs.readFileSync(file, 'utf8')).traceEvents; const main = ev.filter(e => e.name === 'thread_name' && e.args?.name === 'CrRendererMain').map(e => e.pid + ':' + e.tid);
const nav = ev.find(e => e.name === 'navigationStart' || e.name === 'NavigationStart' || (e.name === 'TracingStartedInBrowser')); const t0 = (ev.find(e => e.name === 'navigationStart')?.ts) || 0;
const rec = ev.filter(e => main.includes(e.pid + ':' + e.tid) && e.ph === 'X' && e.name === 'UpdateLayoutTree').sort((a, b) => a.ts - b.ts).map(e => ({ at: Math.round((e.ts - t0) / 1000), ms: Math.round(e.dur / 1000), els: e.args?.elementCount ?? e.args?.data?.elementCount }));
const after = rec.filter(r => r.at >= info.ins - 5).slice(0, 4); console.log('first restyles after the insertion (at ms / took ms / elements):', JSON.stringify(after));
console.log('all restyles > 50 ms:', JSON.stringify(rec.filter(r => r.ms > 50)));
