// Item 1 (7 Dec night): replace the page-wide :has() checks in our CSS with body classes the server sets.
//  - "is AED the selected currency?" body:has(#wcuCurrencySwitcherSimpleClassic li.wcuCurrent[data-currency="AED"])
//    -> body.tjs-aed-now (added by snippet 5378 when the switcher's AED item carries wcuCurrent in the page it sends)
//  - "does the page have the theme's header spacer?" body.has-sticky-header:has(.fixed-header-space)
//    -> body.has-sticky-header.tjs-has-header-space (5378 already adds that class when the spacer is in the page)
// htmlX rewrites a page (adds the class like the live change would, and swaps selectors in inline styles); cssX swaps
// selectors in a stylesheet file (our combined tjs-css files).
const AED = 'body:has(#wcuCurrencySwitcherSimpleClassic li.wcuCurrent[data-currency="AED"])';
// :has(#id li.class[attr]) counted as (1,2,1) in specificity; KEEP pads the class version by the same amount so no
// other rule starts winning (the first try without it changed a price <bdi> alignment).
export const KEEP = ':not(#tjs-z):not(.tjs-z):not(tjs-z)';
const swap = s => s.split('body.tjs-currency-aed:has(#wcuCurrencySwitcherSimpleClassic li.wcuCurrent[data-currency="AED"])').join('body.tjs-currency-aed.tjs-aed-now' + KEEP)
  .split(AED).join('body.tjs-aed-now' + KEEP)
  .split('body.has-sticky-header:has(.fixed-header-space)').join('body.has-sticky-header.tjs-has-header-space');
export function aedClass(h) {
  if (!/<li class="wcuCurrent" data-currency="AED">/.test(h)) return h;
  return h.replace(/(<body\b[^>]*\bclass=")/i, '$1tjs-aed-now ');
}
export const has12 = { htmlX: h => swap(aedClass(h)), cssX: swap };
