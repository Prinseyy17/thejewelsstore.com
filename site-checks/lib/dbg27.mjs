// 9 Dec: debug: which rules win on the phone photo and the card icons. Usage: <tmp> <inject-file>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, INJ] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const css = fs.readFileSync(INJ, 'utf8').match(/<style[^>]*>([\s\S]*?)<\/style>/)[1];
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dbg27-' + Date.now()) });
for (const [u, sel] of [['https://thejewelsstore.com/?p=4988', '.rtwpvg-slider-wrapper img.rtwpvg-post-image'], ['https://thejewelsstore.com/shop/', '.rtsb-product-img .rtsb-action-buttons']]) {
  const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500); await p.addStyleTag({ content: css }); await sleep(500);
  const c = await p.target().createCDPSession(); await c.send('DOM.enable'); await c.send('CSS.enable');
  const { root } = await c.send('DOM.getDocument'); const { nodeId } = await c.send('DOM.querySelector', { nodeId: root.nodeId, selector: sel });
  const m = await c.send('CSS.getMatchedStylesForNode', { nodeId });
  const props = /^(max-height|height|left|right|width|object-fit)$/;
  const rows = m.matchedCSSRules.map(r => [r.rule.selectorList.text.slice(0, 120), r.rule.style.cssProperties.filter(x => props.test(x.name) && x.value).map(x => x.name + ':' + x.value + (x.important ? '!' : '')).join(' ')]).filter(r => r[1]);
  const inline = (await c.send('CSS.getInlineStylesForNode', { nodeId })).inlineStyle; 
  console.log(sel, '\n ', rows.map(r => r.join('  =>  ')).join('\n  '), '\n  inline:', inline && inline.cssText, '\n  computed:', await p.evaluate(s => { const e = document.querySelector(s), st = getComputedStyle(e); return [st.maxHeight, st.height, st.left, st.right].join(' '); }, sel));
  await p.close(); }
await br.close();
