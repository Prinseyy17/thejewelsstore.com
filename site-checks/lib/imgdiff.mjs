import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';
const [SCR, A, B, OUT] = process.argv.slice(2);
const files = fs.readdirSync(A).filter(f => f.endsWith('.jpg'));
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(SCR, 'diff-' + Date.now()), args: ['--no-first-run', '--allow-file-access-from-files'] });
const p = await b.newPage(); await p.goto('about:blank');
const rows = [];
for (const f of files) {
  const ua = 'data:image/jpeg;base64,' + fs.readFileSync(path.join(A, f)).toString('base64'), ub = 'data:image/jpeg;base64,' + fs.readFileSync(path.join(B, f)).toString('base64');
  const r = await p.evaluate(async (ua, ub) => { const load = s => new Promise(res => { const i = new Image(); i.onload = () => res(i); i.src = s; }); const [x, y] = await Promise.all([load(ua), load(ub)]); const W = Math.min(x.width, y.width), H = Math.min(x.height, y.height); const c = document.createElement('canvas'); c.width = W; c.height = H; const g = c.getContext('2d'); g.drawImage(x, 0, 0); const da = g.getImageData(0, 0, W, H).data; g.drawImage(y, 0, 0); const db = g.getImageData(0, 0, W, H).data; let diff = 0; const n = W * H; let minY = H, maxY = 0; for (let k = 0, i = 0; k < da.length; k += 4, i++) { const dd = Math.abs(da[k] - db[k]) + Math.abs(da[k + 1] - db[k + 1]) + Math.abs(da[k + 2] - db[k + 2]); if (dd > 60) { diff++; const yy = Math.floor(i / W); if (yy < minY) minY = yy; if (yy > maxY) maxY = yy; } } return { pct: +(100 * diff / n).toFixed(2), rows: diff ? [minY, maxY] : null, size: [x.width, x.height, y.width, y.height].join('x') }; }, ua, ub);
  rows.push([f, r]); console.log(f.padEnd(22), JSON.stringify(r));
}
await b.close();
