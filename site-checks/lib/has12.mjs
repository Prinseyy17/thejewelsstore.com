// Item 1 (7 Dec night): list CSS rules whose :has() hangs off html/body (any change anywhere in the page makes the
// browser re-check them), per stylesheet / inline block, for a guest page. Usage: node has12.mjs [path]
const B = 'https://thejewelsstore.com'; const U = process.argv[2] || '/shop/';
const UA = 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36';
const h = await (await fetch(B + U, { headers: { 'user-agent': UA } })).text();
const srcs = [];
for (const m of h.matchAll(/<link\b[^>]*rel=["']stylesheet["'][^>]*>/gi)) { const u = (m[0].match(/href=["']([^"']+)/) || [])[1]; if (u) srcs.push({ name: u.replace(B, '').replace(/\?.*/, ''), css: await (await fetch(u.replace(/&#038;/g, '&'), { headers: { 'user-agent': UA } })).text() }); }
for (const m of h.matchAll(/<style\b([^>]*)>([\s\S]*?)<\/style>/gi)) srcs.push({ name: 'inline#' + ((m[1].match(/id=["']([^"']+)/) || [])[1] || '?'), css: m[2] });
let tot = 0;
for (const s of srcs) {
  const sels = []; const css = s.css.replace(/\/\*[\s\S]*?\*\//g, '');
  for (const m of css.matchAll(/([^{}@;]+)\{/g)) for (const sel of m[1].split(/,(?![^(]*\))/)) { const t = sel.trim(); if (/^(html|body|:root)\b[^ ]*:has\(|^html\s+body[^ ]*:has\(|^:root\s+body[^ ]*:has\(/.test(t)) sels.push(t); }
  if (sels.length) { tot += sels.length; console.log(String(sels.length).padStart(4), s.name); const g = {}; for (const x of sels) { const k = (x.match(/:has\((.*)\)/) || [])[1]?.slice(0, 90) || x; g[k] = (g[k] || 0) + 1; } for (const [k, n] of Object.entries(g).sort((a, b) => b[1] - a[1]).slice(0, 12)) console.log('       ', String(n).padStart(3), ':has(' + k + ')'); }
}
console.log('total body/html-level :has() selectors:', tot);
