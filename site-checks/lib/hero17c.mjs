// 8 Dec: measure the hero loop. Plays the live desktop and phone files, samples every decoded frame (requestVideoFrameCallback),
// and reports frame rate, length and the biggest frame-to-frame jumps; a bad loop shows as one big jump at the wrap. Also: what covers the pause button.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero17c-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required'] });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 });
await p.goto('https://thejewelsstore.com/?x=' + Date.now(), { waitUntil: 'load' }); await sleep(1500);
for (const f of ['tjs-hero-silk-1080.mp4', 'tjs-hero-silk-phone.mp4']) {
  const r = await p.evaluate(async f => { const v = document.createElement('video'); v.muted = true; v.loop = true; v.src = '/wp-content/uploads/2026/12/' + f; v.style.cssText = 'position:fixed;left:0;top:0;width:320px;z-index:99999'; document.body.appendChild(v); await v.play();
    const c = document.createElement('canvas'); c.width = 48; c.height = 27; const x = c.getContext('2d', { willReadFrequently: true }); let prev = null, prevT = null; const jumps = [], ts = []; let wraps = 0;
    await new Promise(res => { const step = (now, md) => { x.drawImage(v, 0, 0, 48, 27); const d = x.getImageData(0, 0, 48, 27).data; if (prev) { let s = 0; for (let i = 0; i < d.length; i += 4) s += Math.abs(d[i] - prev[i]) + Math.abs(d[i + 1] - prev[i + 1]); jumps.push([+(s / 1296).toFixed(1), +md.mediaTime.toFixed(2), md.mediaTime < prevT ? 'WRAP' : '']); if (md.mediaTime < prevT) wraps++; } ts.push(md.mediaTime); prev = d; prevT = md.mediaTime; if (wraps >= 2) return res(); v.requestVideoFrameCallback(step); }; v.requestVideoFrameCallback(step); setTimeout(res, 30000); });
    v.remove(); const sorted = [...jumps].sort((a, b) => b[0] - a[0]); const med = [...jumps].map(j => j[0]).sort((a, b) => a - b)[jumps.length >> 1];
    return { dur: v.duration, frames: jumps.length, maxMedia: Math.max(...ts).toFixed(2), median: med, top: sorted.slice(0, 6), wrap: jumps.filter(j => j[2]) }; }, f);
  console.log(f, JSON.stringify(r));
}
await p.evaluate(() => scrollTo(0, 0)); await sleep(800);
console.log('cover', await p.evaluate(() => { const b = document.querySelector('[data-tjs-hv] .hv-btn'); const r = b.getBoundingClientRect(); const e = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return JSON.stringify({ x: r.x, y: r.y, vh: innerHeight }) + ' ' + (!e ? 'nothing' : (e === b || b.contains(e)) ? 'button is on top' : (e.tagName + '.' + e.className + ' #' + e.id + ' parent ' + e.parentElement?.className).slice(0, 200)); }));
await br.close();
