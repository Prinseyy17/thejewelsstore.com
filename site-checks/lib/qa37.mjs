// 10 Dec: product QA: enlarge chosen photos; picker effect of "Lab-grown" on lab-grown pieces. Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const want = [[5107,0],[5109,0],[4971,0],[4982,0],[4873,0],[4875,0],[5546,0],[5546,2],[5546,3],[5550,0],[5550,3],[4988,2],[5130,0],[5506,0],[5509,0],[4841,0]];
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'qz-' + Date.now()) });
const list = []; for (const [id, k] of want) { const x = await (await fetch('https://thejewelsstore.com/wp-json/wc/store/v1/products/' + id)).json(); list.push({ id: id + '.' + (k + 1), src: x.images[k].src, name: x.name }); }
const p = await br.newPage(); await p.setViewport({ width: 1600, height: 900 }); await p.setContent('<body style="background:#fff;margin:6px;font:13px Arial;display:grid;grid-template-columns:repeat(4,1fr);gap:6px">' + list.map(x => '<div><img style="width:100%;height:390px;object-fit:contain;background:#eee" src="' + x.src + '"><b>' + x.id + '</b> ' + x.name + '</div>').join(''), { waitUntil: 'domcontentloaded' });
await p.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 1 : new Promise(r => { i.onload = i.onerror = r; })))); await p.screenshot({ path: path.join(OUT, 'qa-zoom.jpg'), type: 'jpeg', quality: 85, fullPage: true });
await p.setViewport({ width: 1280, height: 900 });
for (const id of [4836, 4978]) { await p.goto('https://thejewelsstore.com/?p=' + id + '&nc=' + Date.now(), { waitUntil: 'domcontentloaded', timeout: 120000 }); await sleep(4000); console.log(id, JSON.stringify(await p.evaluate(async () => { const pr = () => { const e = [...document.querySelectorAll('.price')].find(x => x.getClientRects().length); return e && e.innerText.replace(/\s+/g, ' '); }; const a = pr(); document.querySelector('input[name=tjs_go_origin][value=lab]').click(); await new Promise(r => setTimeout(r, 600)); return { natural: a, lab: pr(), h1: document.querySelector('h1').innerText }; }))); }
await br.close();
