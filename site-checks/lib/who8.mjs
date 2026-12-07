// Step 8 debug: for an element (text match), which CSS rules set a property, in cascade order, live (A) vs rewritten (B).
// Usage: TMP8=<tmp> node who8.mjs <tmp> <path> <text> <prop>
import puppeteer from 'puppeteer-core'; import path from 'path'; import { lean8 } from './xform8.mjs';
const [TMP, U, TXT, PROP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms)); const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'who8-' + Date.now()) });
for (const dir of ['A', 'B']) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setUserAgent('Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36'); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
  if (dir === 'B') { const cdp = await p.createCDPSession(); await cdp.send('Fetch.enable', { patterns: [{ urlPattern: B + U + '*', resourceType: 'Document', requestStage: 'Response' }] }); cdp.on('Fetch.requestPaused', async e => { try { if (!(e.responseStatusCode >= 200 && e.responseStatusCode < 300)) return cdp.send('Fetch.continueRequest', { requestId: e.requestId }); const b = await cdp.send('Fetch.getResponseBody', { requestId: e.requestId }); const h = b.base64Encoded ? Buffer.from(b.body, 'base64').toString('utf8') : b.body; await cdp.send('Fetch.fulfillRequest', { requestId: e.requestId, responseCode: e.responseStatusCode, responseHeaders: (e.responseHeaders || []).filter(x => !/^(content-length|content-encoding)$/i.test(x.name)), body: Buffer.from(lean8(h), 'utf8').toString('base64') }); } catch (err) { try { await cdp.send('Fetch.continueRequest', { requestId: e.requestId }); } catch (x) {} } }); }
  await p.goto(B + U, { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
  const r = await p.evaluate((TXT, PROP) => {
    const el = [...document.querySelectorAll('body *')].filter(e => e.children.length === 0 && e.textContent.includes(TXT))[0]; if (!el) return 'not found';
    const out = [el.tagName + '.' + el.className + ' => ' + getComputedStyle(el)[PROP]]; let si = 0;
    const walk = (rules, owner, media) => { for (const r of rules) { if (r.cssRules && !r.selectorText) { if (!r.media || matchMedia(r.media.mediaText).matches) walk(r.cssRules, owner, (r.media && r.media.mediaText) || media); continue; } if (!r.selectorText || !r.style.getPropertyValue(PROP)) continue; let m = false; try { m = el.matches(r.selectorText); } catch (e) {} if (m) out.push(si + ' ' + owner + (media ? ' @' + media : '') + ' | ' + r.selectorText.slice(0, 110) + ' { ' + PROP + ': ' + r.style.getPropertyValue(PROP) + (r.style.getPropertyPriority(PROP) ? ' !important' : '') + ' }'); } };
    for (const s of document.styleSheets) { si++; let rules; try { rules = s.cssRules; } catch (e) { continue; } const o = s.ownerNode; walk(rules, o ? (o.id || o.href || o.nodeName).toString().replace(/^.*\//, '').slice(0, 40) : '?', ''); }
    return out.join('\n');
  }, TXT, PROP);
  console.log('== ' + dir + '\n' + r); await c.close();
}
await br.close();
