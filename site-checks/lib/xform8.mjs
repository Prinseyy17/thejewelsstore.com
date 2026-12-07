// Lean step 8 test rewrite: print the polish file's (WPCode 4891) ten always-present style blocks in the page, marked
// data-tjs-pre, in the same style order the file gives them: the five its top-level code adds go just before the file's
// tag in <head>; the five its "page ready" code adds (they land at the very end of <head>, after Additional CSS and
// after styles other scripts add) go at the start of <body>, which keeps them after every <head> style. A small guard
// makes head.appendChild / insertBefore skip a later copy with the same id and identical CSS. CSS from late-styles.json (cap8.mjs).
import fs from 'fs'; import path from 'path';
export const TOP_IDS = ['tjs-account-link-styles', 'tjs-brand-logo-202609', 'tjs-brand-logo-sizing-202609', 'tjs-warm-turquoise-v1', 'tjs-responsive-motion-currency'];
export const READY_IDS = ['tjs-polish-styles', 'tjs-storefront-essentials-styles', 'tjs-final-footer-brand-styles', 'tjs-contact-qa-styles', 'tjs-functionality-fixes'];
export const PRE_IDS = [...TOP_IDS, ...READY_IDS];
export const GUARD = '<script id="tjs-style-pre-guard">(function(){var P=HTMLHeadElement.prototype,N=Node.prototype;function d(n){if(!n||n.nodeName!=="STYLE"||!n.id)return false;var e=document.getElementById(n.id);return !!(e&&e!==n&&e.hasAttribute("data-tjs-pre")&&e.textContent===n.textContent);}P.appendChild=function(n){return d(n)?n:N.appendChild.call(this,n);};P.insertBefore=function(n,r){return d(n)?n:N.insertBefore.call(this,n,r);};})();</script>';
let CSS = null;
const tags = ids => ids.map(id => '<style id="' + id + '" data-tjs-pre>' + CSS[id] + '</style>').join('\n');
export function lean8(h) {
  CSS ??= JSON.parse(fs.readFileSync(path.join(process.env.TMP8, 'late-styles.json'), 'utf8'));
  const i = h.indexOf('<script id="tjs-polish-queue">'); if (i < 0) return h;
  const b = h.slice(i).search(/<body[\s>][^>]*>/); if (b < 0) return h; const m = h.slice(i + b).match(/^<body[\s>][^>]*>/)[0]; const j = i + b + m.length;
  return h.slice(0, i) + GUARD + '\n' + tags(TOP_IDS) + '\n' + h.slice(i, j) + '\n' + tags(READY_IDS) + h.slice(j);
}
