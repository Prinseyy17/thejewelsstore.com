// 8 Dec: looks for the best loop points in a hero clip. Seeks every frame, keeps a small grey copy, then compares frames
// near the start with frames near the end (a low score = the two frames look alike, so the loop can join there).
// Also saves stills at 0/25/50/75/100%. Usage: MSYS_NO_PATHCONV=1 node hero20-loop.mjs <tmp with blank.html> <clip> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs'; import { pathToFileURL } from 'url';
const [TMP, CLIP, OUT] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero20-' + Date.now()), args: ['--allow-file-access-from-files'] });
const p = await br.newPage();
const URLF = pathToFileURL(path.resolve(CLIP)).href; await p.goto(pathToFileURL(path.join(TMP, 'blank.html')).href);
await p.evaluate(() => { document.body.innerHTML = '<video id=v muted preload=auto></video>'; });
const res = await p.evaluate(async (src) => {
  const v = document.getElementById('v'); v.src = src; await new Promise(r => v.addEventListener('loadeddata', r, { once: true }));
  const seek = t => new Promise(r => { v.addEventListener('seeked', r, { once: true }); v.currentTime = t; });
  const W = 96, H = 54, c = new OffscreenCanvas(W, H), x = c.getContext('2d', { willReadFrequently: true });
  const big = new OffscreenCanvas(640, 360), bx = big.getContext('2d');
  const FPS = 25, N = Math.floor(v.duration * FPS); const fr = []; const stills = {};
  for (let n = 0; n < N; n++) { await seek((n + 0.5) / FPS); x.drawImage(v, 0, 0, W, H); const d = x.getImageData(0, 0, W, H).data; const g = new Float32Array(W * H); let s = 0; for (let i = 0; i < W * H; i++) { g[i] = d[i * 4] * .3 + d[i * 4 + 1] * .59 + d[i * 4 + 2] * .11; s += g[i]; } fr.push({ g, lum: s / (W * H) });
    if ([0, Math.floor(N / 4), Math.floor(N / 2), Math.floor(3 * N / 4), N - 1].includes(n)) { bx.drawImage(v, 0, 0, 640, 360); const b = await big.convertToBlob({ type: 'image/jpeg', quality: .8 }); stills[n] = btoa(String.fromCharCode(...new Uint8Array(await b.arrayBuffer()))); } }
  const diff = (a, b) => { let s = 0; for (let i = 0; i < a.length; i++) s += Math.abs(a[i] - b[i]); return s / a.length; };
  const motion = fr.slice(1).map((f, i) => +diff(f.g, fr[i].g).toFixed(2));
  const best = []; for (let a = 0; a < Math.min(50, N); a++) for (let b = Math.max(a + 100, N - 60); b < N; b++) best.push([a, b, +diff(fr[a].g, fr[b].g).toFixed(2)]);
  best.sort((p, q) => p[2] - q[2]);
  return { dur: v.duration, N, lum: fr.map(f => Math.round(f.lum)), motion, best: best.slice(0, 12), stills };
}, URLF);
for (const [n, b] of Object.entries(res.stills)) fs.writeFileSync(path.join(OUT, `loop-still-${n}.jpg`), Buffer.from(b, 'base64'));
console.log('dur', res.dur, 'frames', res.N);
console.log('lum every 10f', res.lum.filter((_, i) => i % 10 === 0).join(' '));
console.log('motion every 5f', res.motion.filter((_, i) => i % 5 === 0).join(' '));
console.log('odd frames [i, motion i-1 to i]', JSON.stringify(res.motion.map((m, i) => [i + 1, m]).filter(([, m]) => m < 1 || m > 3.4)));
console.log('best loop pairs [start,end,diff]', JSON.stringify(res.best));
await br.close();
