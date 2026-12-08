// Which inline style block (before snippet 5374 combines them) holds a given text? Usage: node hasfind12.mjs <path> <text>...
const B = 'https://thejewelsstore.com'; const [U, ...T] = process.argv.slice(2);
const h = await (await fetch(B + U + (U.includes('?') ? '&' : '?') + 'tjs_inline_css=1', { headers: { 'user-agent': 'Mozilla/5.0 (Linux; Android 13; Pixel 7) Mobile' } })).text();
for (const t of T) for (const m of h.matchAll(/<style\b([^>]*)>([\s\S]*?)<\/style>/gi)) { const i = m[2].indexOf(t); if (i >= 0) console.log(JSON.stringify(t), '->', (m[1].match(/id=["']([^"']+)/) || [])[1], '|', m[2].slice(Math.max(0, i - 150), i + 120).replace(/\s+/g, ' ')); }
