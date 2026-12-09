// 9 Dec: debug: which CSS rules set the WhatsApp button's width/right/radius. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'wad-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/shop/?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
console.log('snippet css present:', await p.evaluate(() => (document.getElementById('tjs-fix-0912b') || {}).textContent.includes('tjsWhatsappFloat')));
const c = await p.target().createCDPSession(); await c.send('DOM.enable'); await c.send('CSS.enable');
const { root } = await c.send('DOM.getDocument'); const { nodeId } = await c.send('DOM.querySelector', { nodeId: root.nodeId, selector: '#tjsWhatsappFloat' });
const m = await c.send('CSS.getMatchedStylesForNode', { nodeId });
for (const r of m.matchedCSSRules) { const pr = r.rule.style.cssProperties.filter(x => /^(width|right|border-radius|height)$/.test(x.name) && x.value).map(x => x.name + ':' + x.value + (x.important ? '!' : '')); if (pr.length) console.log(r.rule.selectorList.text.slice(0, 140), ' => ', pr.join(' ')); }
await br.close();
