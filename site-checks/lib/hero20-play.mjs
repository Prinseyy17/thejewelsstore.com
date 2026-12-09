// 8 Dec: second opinion on hero20-loop's stall finding. Plays the clip at quarter speed and grabs every presented frame with
// requestVideoFrameCallback (no seeking), then prints the frame-to-frame change, flagging repeats and jumps, plus the change
// across the loop join (last frame back to the first). Usage: MSYS_NO_PATHCONV=1 node hero20-play.mjs <tmp with blank.html> <clip>
import puppeteer from 'puppeteer-core'; import path from 'path'; import { pathToFileURL } from 'url';
const [TMP, CLIP] = process.argv.slice(2);
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero20p-' + Date.now()), args: ['--allow-file-access-from-files', '--autoplay-policy=no-user-gesture-required'], protocolTimeout: 300000 });
const p = await br.newPage(); await p.goto(pathToFileURL(path.join(TMP, 'blank.html')).href);
const res = await p.evaluate(async (src) => {
  const v = document.createElement('video'); v.muted = true; v.src = src; document.body.append(v);
  await new Promise(r => v.addEventListener('loadeddata', r, { once: true }));
  const W = 96, H = 54, c = new OffscreenCanvas(W, H), x = c.getContext('2d', { willReadFrequently: true });
  const got = new Map();
  await new Promise(done => {
    const cb = (now, md) => { x.drawImage(v, 0, 0, W, H); const d = x.getImageData(0, 0, W, H).data; const g = new Float32Array(W * H); for (let i = 0; i < W * H; i++) g[i] = d[i * 4] * .3 + d[i * 4 + 1] * .59 + d[i * 4 + 2] * .11; got.set(Math.round(md.mediaTime * 25), g); if (!v.ended) v.requestVideoFrameCallback(cb); };
    v.requestVideoFrameCallback(cb); v.addEventListener('ended', () => setTimeout(done, 300), { once: true }); v.playbackRate = 0.25; v.play();
  });
  const idx = [...got.keys()].sort((a, b) => a - b);
  const diff = (a, b) => { let s = 0; for (let i = 0; i < a.length; i++) s += Math.abs(a[i] - b[i]); return s / a.length; };
  const mot = []; for (let k = 1; k < idx.length; k++) if (idx[k] === idx[k - 1] + 1) mot.push([idx[k], +diff(got.get(idx[k]), got.get(idx[k - 1])).toFixed(2)]);
  const ms = mot.map(m => m[1]).sort((a, b) => a - b);
  return { frames: idx.length, first: idx[0], last: idx[idx.length - 1], missing: idx.length ? idx[idx.length - 1] - idx[0] + 1 - idx.length : 0, med: ms[ms.length >> 1], odd: mot.filter(m => m[1] < ms[ms.length >> 1] * 0.4 || m[1] > ms[ms.length >> 1] * 1.7), wrap: +diff(got.get(idx[0]), got.get(idx[idx.length - 1])).toFixed(2) };
}, pathToFileURL(path.resolve(CLIP)).href);
console.log(path.basename(CLIP), JSON.stringify(res));
await br.close();
