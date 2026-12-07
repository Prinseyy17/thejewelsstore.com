// JS twin of tjs_css_slim() in the css-to-files snippet (same steps, same regexes), for testing offline.
// Usage: node cssslim.mjs <in.css> <out.css>   (or import { slim })
import fs from 'fs';
export const GONE = /[.#](?:elementor-element-(?:0aa3ed2|0b79726|21a6551|25a7fff|2a44b52|2d30709|373ef39|39164ff|3e086e8|429f668|512c31e|56c977b|58029a0|6711beb|67451d9|7a8339d|7ec6755|8d8bdd4|9c36918|9c7e456|a0b2fe4|b2c0878|b613e1a|b87419f|cb9daad|ceb4cb8|ceba158|cf56a9f|dad6026|ddc5051|e55e355|e59f1c6|f84f1fc|fb8e05b|fbc5930)|menu-item-4622)(?![\w-])/;
function splitTop(sel) { const out = []; let d = 0, st = 0; for (let i = 0; i < sel.length; i++) { const c = sel[i]; if (c === '(' || c === '[') d++; else if (c === ')' || c === ']') d--; else if (c === ',' && d === 0) { out.push(sel.slice(st, i)); st = i + 1; } } out.push(sel.slice(st)); return out; }
export function pruneList(s, re) {
  let out = '', i = 0; const n = s.length;
  while (i < n) {
    const o = s.indexOf('{', i); if (o < 0) { out += s.slice(i); break; }
    const semi = s.indexOf(';', i), cl = s.indexOf('}', i);
    if (cl >= 0 && cl < o) { out += s.slice(i, cl + 1); i = cl + 1; continue; }
    if (semi >= 0 && semi < o) { out += s.slice(i, semi + 1); i = semi + 1; continue; }
    let d = 0, j = o; for (; j < n; j++) { if (s[j] === '{') d++; else if (s[j] === '}') { d--; if (!d) break; } }
    if (j >= n) { out += s.slice(i); break; }
    const pre = s.slice(i, o), body = s.slice(o + 1, j); i = j + 1;
    const tp = pre.trimStart();
    if (tp[0] === '@') {
      if (/^@(media|supports|container|layer|document)\b/i.test(tp)) { const inner = pruneList(body, re); if (inner.trim() === '') continue; out += pre + '{' + inner + '}'; }
      else out += pre + '{' + body + '}';
      continue;
    }
    const parts = splitTop(pre), kept = parts.filter(p => !re.test(p));
    if (!kept.length) continue;
    out += (kept.length === parts.length ? pre : kept.join(',')) + '{' + body + '}';
  }
  return out;
}
export function slim(css) {
  const keep = [];
  let s = css.replace(/"(?:[^"\\\n]|\\.)*"|'(?:[^'\\\n]|\\.)*'|\/\*[\s\S]*?\*\//g, m => { if (m[0] === '/') return ' '; keep.push(m); return '\x01' + (keep.length - 1) + '\x02'; });
  if (s.includes('/*')) return css;
  s = s.replace(/\s+/g, ' ').replace(/\s*([{};,>])\s*/g, '$1').replace(/:\s+/g, ':').replace(/\s+!important/gi, '!important').split(';}').join('}');
  s = pruneList(s, GONE);
  s = s.replace(/\x01(\d+)\x02/g, (m, k) => keep[+k]);
  return s.trim();
}
if (process.argv[1] && process.argv[1].endsWith('cssslim.mjs') && process.argv[3]) fs.writeFileSync(process.argv[3], slim(fs.readFileSync(process.argv[2], 'utf8')));
