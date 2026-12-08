// Items 2 and 5 (7 Dec night), test-only page rewrites for the Shop / category grid (24 cards, .rtsb-col-grid).
//  cards13: let the browser skip product cards after the first 4 until they come near the screen
//           (content-visibility:auto; contain-intrinsic-size: a stand-in height below the real card height, since the grid rows are all as tall as the tallest card).
//  fewerN:  remove cards after the first N from the page sent (what "N products per page" would look like; the
//           pagination numbers are not changed, so this measures the page weight only).
const CARD = /<div class="rtsb-col-grid[\s"]/g;
function cardEnd(h, start) { // end index of the <div> that opens at start (div-depth count)
  const re = /<div\b|<\/div>/g; re.lastIndex = start; let depth = 0, m;
  while ((m = re.exec(h))) { depth += m[0] === '</div>' ? -1 : 1; if (depth === 0) return m.index + 6; }
  return -1;
}
export function fewer(h, keep) {
  const starts = [...h.matchAll(CARD)].map(m => m.index); if (starts.length <= keep) return h;
  const from = starts[keep], end = cardEnd(h, starts[starts.length - 1]); if (end < 0) return h;
  return h.slice(0, from) + h.slice(end);
}
export const CARDS_CSS = '<style id="tjs-cards-cv">html body .rtsb-row.rtsb-grid-layout1>.rtsb-col-grid:nth-child(n+5){content-visibility:auto;contain-intrinsic-size:auto 300px}</style>';
export const cards13 = { htmlX: h => h.replace('</head>', CARDS_CSS + '</head>'), cssX: s => s };
export const fewer16 = { htmlX: h => fewer(h, 16), cssX: s => s };
export const fewer12 = { htmlX: h => fewer(h, 12), cssX: s => s };
