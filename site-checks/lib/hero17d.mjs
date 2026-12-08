// 8 Dec: find cuts in the Pexels source clip (frame-to-frame change over the whole 22 s, played at normal speed).
// Usage: MSYS_NO_PATHCONV=1 node hero17d.mjs <tmp with a blank.html> <path to 7677320-hd_1920_1080_25fps.mp4>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, CLIP] = process.argv.slice(2); // CLIP: full path to the downloaded Pexels source file
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero17d-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required', '--allow-file-access-from-files', '--disable-web-security'] });
const p = await br.newPage(); await p.goto('file:///' + TMP + '/blank.html');
const r = await p.evaluate(async (CLIP) => { const v = document.createElement('video'); v.muted = true; v.src = 'file:///' + CLIP; document.body.appendChild(v); await v.play();
  const c = document.createElement('canvas'); c.width = 48; c.height = 27; const x = c.getContext('2d', { willReadFrequently: true }); let prev = null; const j = [];
  await new Promise(res => { const step = (n, md) => { x.drawImage(v, 0, 0, 48, 27); const d = x.getImageData(0, 0, 48, 27).data; if (prev) { let s = 0; for (let i = 0; i < d.length; i += 4) s += Math.abs(d[i] - prev[i]) + Math.abs(d[i + 1] - prev[i + 1]); j.push([+(s / 1296).toFixed(1), +md.mediaTime.toFixed(2)]); } prev = d; if (v.ended) return res(); v.requestVideoFrameCallback(step); }; v.requestVideoFrameCallback(step); v.onended = res; });
  const med = j.map(a => a[0]).sort((a, b) => a - b)[j.length >> 1]; const per = []; for (let s = 0; s < 22; s++) { const w = j.filter(a => a[1] >= s && a[1] < s + 1).map(a => a[0]); per.push(s + ':' + (w.length ? Math.max(...w) : '-')); }
  return { frames: j.length, dur: v.duration, median: med, top: [...j].sort((a, b) => b[0] - a[0]).slice(0, 8), perSecondMax: per.join(' ') }; }, CLIP);
console.log(JSON.stringify(r)); await br.close();
