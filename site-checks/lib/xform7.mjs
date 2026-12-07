// Step 7 (proposed): the 90 KB head script from WPCode snippet 4891 ("TJS polished motion interactions") loads as a
// cached file with `defer` instead of being printed inline in every page's <head>. Used only in test browsers: the
// harness serves FILE_URL itself with the exact same script text.
export const FILE_URL = 'https://thejewelsstore.com/wp-content/uploads/tjs-js/test-4891.js';
const MARK = '/* 2026-11-16: viewport-width checks via media queries.';
export const store = { body: null };
export function lean7(h) {
  const re = /<script\b([^>]*)>([\s\S]*?)<\/script>/g; let m;
  while ((m = re.exec(h))) {
    if (/\bsrc=/.test(m[1]) || !m[2].trimStart().startsWith(MARK)) continue;
    if (store.body && store.body !== m[2]) console.log('xform7: script text differs between pages');
    store.body = store.body || m[2];
    return h.slice(0, m.index) + `<script src="${FILE_URL}" defer id="tjs-polish-file"></script>` + h.slice(m.index + m[0].length);
  }
  console.log('xform7: script not found'); return h;
}
