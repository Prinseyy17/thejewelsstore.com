// Item 5 (7 Dec): how much inline script does each guest page carry, and how much of it is the same on every page (so it
// could live in a cached file instead)? Fetches pages as a guest phone, lists every inline <script> (not JSON-LD /
// templates), groups by id (or first 60 chars), and reports raw + brotli sizes, per page and shared across all pages.
// Usage: node inl12.mjs [path...]
import zlib from 'zlib';
const B = 'https://thejewelsstore.com';
const PAGES = process.argv.slice(2).length ? process.argv.slice(2) : ['/', '/shop/', '/product-category/rings/', '/product/14k-white-gold-diamond-ribbon-pendant/', '/contact-us/'];
const UA = 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36';
const br = s => zlib.brotliCompressSync(Buffer.from(s), { params: { [zlib.constants.BROTLI_PARAM_QUALITY]: 5 } }).length;
const kb = n => (n / 1024).toFixed(1);
const per = {}; const all = {};
for (const u of PAGES) {
  const r = await fetch(B + u, { headers: { 'user-agent': UA, 'accept': 'text/html' } }); const h = await r.text();
  const re = /<script\b([^>]*)>([\s\S]*?)<\/script>/gi; let m; const list = [];
  while ((m = re.exec(h))) {
    const a = m[1]; if (/\bsrc=/.test(a)) continue; if (/type=["'](application\/(ld\+)?json|text\/template|text\/x-template|text\/html)/i.test(a)) continue;
    const body = m[2]; if (!body.trim()) continue;
    const id = (a.match(/\bid=["']([^"']+)/) || [])[1] || '(no id) ' + body.trim().slice(0, 50).replace(/\s+/g, ' ');
    list.push({ id, body });
  }
  const inl = list.map(x => x.body).join('\n');
  per[u] = { html: h.length, htmlBr: br(h), n: list.length, raw: inl.length, br: br(inl) };
  for (const x of list) { const k = x.id; (all[k] ||= { pages: new Set(), sizes: new Set(), bodies: new Set(), len: 0 }); all[k].pages.add(u); all[k].bodies.add(x.body); all[k].len = Math.max(all[k].len, x.body.length); }
}
console.log('page | HTML raw KB | HTML br KB | inline scripts | inline raw KB | inline br KB');
for (const [u, p] of Object.entries(per)) console.log(u.padEnd(50), kb(p.html).padStart(7), kb(p.htmlBr).padStart(7), String(p.n).padStart(4), kb(p.raw).padStart(7), kb(p.br).padStart(7));
const N = PAGES.length; let same = '', sameN = 0; for (const v of Object.values(all)) if (v.pages.size === N && v.bodies.size === 1) { same += [...v.bodies][0]; sameN++; }
console.log('\nlargest inline scripts (KB raw, pages seen on / ' + N + ', identical on every page?)');
for (const [k, v] of Object.entries(all).sort((a, b) => b[1].len - a[1].len).slice(0, 40)) {
  const ident = v.pages.size === N && v.bodies.size === 1;
  console.log(kb(v.len).padStart(7), String(v.pages.size).padStart(3), ident ? 'same ' : 'diff ', k.slice(0, 90));
}
console.log('\nidentical on all pages:', sameN, 'scripts,', kb(same.length), 'KB raw,', kb(br(same)), 'KB brotli (what a cached file would save on every repeat page view)');
