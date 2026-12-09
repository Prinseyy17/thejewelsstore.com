// 8 Dec: rank Pexels silk clips for a smooth hero loop. Streams each clip's 960-wide preview (nothing saved), steps through
// every frame and reports: motion per frame (median / 90th percentile of the grey-level change), mean brightness, hard cuts,
// and the longest clean stretch (no cut, not near-black). Lower motion per frame = smoother-looking film.
// Usage: MSYS_NO_PATHCONV=1 node hero19-motion.mjs <tmp with blank.html> <cands.json>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, CF] = process.argv.slice(2); const C = JSON.parse(fs.readFileSync(CF, 'utf8'));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'h19-' + Date.now()), args: ['--disable-web-security', '--allow-file-access-from-files'] });
const p = await br.newPage(); await p.goto('file:///' + TMP + '/blank.html');
for (const c of C) {
  const r = await p.evaluate(async (c) => { try {
    const b = await (await fetch(c.sd)).blob(); const v = document.createElement('video'); v.muted = true; v.src = URL.createObjectURL(b); await new Promise((ok, no) => { v.onloadeddata = ok; v.onerror = () => no(new Error('load')); });
    const N = Math.floor(v.duration * c.fps) - 1; const cv = document.createElement('canvas'); cv.width = 96; cv.height = 54; const x = cv.getContext('2d', { willReadFrequently: true });
    let prev = null; const D = [], Lm = [];
    for (let n = 0; n < N; n++) { await new Promise(ok => { v.onseeked = ok; v.currentTime = n / c.fps + 0.005; }); x.drawImage(v, 0, 0, 96, 54); const a = x.getImageData(0, 0, 96, 54).data; const g = new Float32Array(5184); let L = 0, s = 0; for (let i = 0; i < 5184; i++) { g[i] = (a[i * 4] + a[i * 4 + 1] + a[i * 4 + 2]) / 3; L += g[i]; if (prev) s += Math.abs(g[i] - prev[i]); } Lm.push(L / 5184); if (prev) D.push(s / 5184); prev = g; }
    const sd = [...D].sort((p, q) => p - q); const med = sd[sd.length >> 1]; const cutIdx = new Set(); D.forEach((d, i) => { if (d > med * 4 + 8) cutIdx.add(i + 1); });
    let best = [0, 0], st = 0; for (let i = 0; i <= Lm.length; i++) { const bad = i === Lm.length || Lm[i] < 12 || cutIdx.has(i); if (bad) { if (i - st > best[1] - best[0]) best = [st, i]; st = i + 1; } }
    const run = D.slice(best[0], best[1] - 1).sort((p, q) => p - q);
    return { dur: +v.duration.toFixed(1), motionMed: +med.toFixed(2), motionP90: +sd[Math.floor(sd.length * .9)].toFixed(2), lum: Math.round(Lm.reduce((p, q) => p + q, 0) / Lm.length), cuts: [...cutIdx].map(i => +(i / c.fps).toFixed(1)).slice(0, 6), clean: +(best[0] / c.fps).toFixed(1) + '-' + +(best[1] / c.fps).toFixed(1), cleanLen: +((best[1] - best[0]) / c.fps).toFixed(1), cleanMotionMed: run.length ? +run[run.length >> 1].toFixed(2) : null };
  } catch (e) { return 'err ' + e.message; } }, c);
  console.log(c.id, c.fps + 'fps', JSON.stringify(r));
}
await br.close();
