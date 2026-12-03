// node sidecrop.mjs <scr> <a.jpg> <b.jpg> <y0> <h> <out.jpg> [scale]
import puppeteer from 'puppeteer-core'; import fs from 'fs'; import path from 'path';
const [SCR, A, B, Y0, H, OUT, SC = '1'] = process.argv.slice(2);
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(SCR, 'crop-' + Date.now()) });
const p = await b.newPage(); await p.goto('about:blank');
const d = s => 'data:image/jpeg;base64,' + fs.readFileSync(s).toString('base64');
const out = await p.evaluate(async (ua, ub, y0, h, sc) => { const load = s => new Promise(r => { const i = new Image(); i.onload = () => r(i); i.src = s; }); const [x, y] = await Promise.all([load(ua), load(ub)]);
  const w = x.width; const c = document.createElement('canvas'); c.width = (w * 2 + 20) * sc; c.height = h * sc; const g = c.getContext('2d'); g.fillStyle = '#f00'; g.fillRect(0, 0, c.width, c.height);
  g.drawImage(x, 0, y0 < 0 ? x.height + y0 : y0, w, h, 0, 0, w * sc, h * sc); g.drawImage(y, 0, y0 < 0 ? y.height + y0 : y0, w, h, (w + 20) * sc, 0, w * sc, h * sc); return c.toDataURL('image/jpeg', 0.75); }, d(A), d(B), +Y0, +H, +SC);
fs.writeFileSync(OUT, Buffer.from(out.split(',')[1], 'base64')); await b.close(); console.log('ok');
