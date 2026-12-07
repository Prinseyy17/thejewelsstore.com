// Step 6 (proposed): HTML rewrites that simulate dequeuing scripts for guests (used only in test browsers).
// A) Pages without a product gallery (same rule as step 5): WooCommerce's single-product scripts (zoom, lightbox,
//    photo slider, variation form, single-product) and the lightbox styles.
// B) Cart + checkout: ThemeHigh Multiple Addresses (address book for signed-in customers only) and what only it needs:
//    jQuery UI widgets, its select2 copy and its styles. WooCommerce's own selectWoo and select2 styles stay.
import { GALLERY } from './xform5.mjs';
export const NONGALLERY = ['wc-flexslider', 'wc-zoom', 'wc-photoswipe', 'wc-photoswipe-ui-default', 'wc-single-product', 'wc-add-to-cart-variation'];
export const NONGALLERY_CSS = ['photoswipe', 'photoswipe-default-skin'];
export const CARTCHK = ['thmaf-public-script', 'wc-select2', 'jquery-ui-mouse', 'jquery-ui-resizable', 'jquery-ui-draggable', 'jquery-ui-controlgroup', 'jquery-ui-checkboxradio', 'jquery-ui-button', 'jquery-ui-dialog', 'jquery-ui-accordion'];
export const CARTCHK_CSS = ['thmaf-public-style', 'thmaf-feather', 'jquery-ui-style'];
const esc = s => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
function drop(h, js, css) {
  for (const id of js) h = h.replace(new RegExp(`<script\\b[^>]*\\bid=['"]${esc(id)}-js(?:-extra|-before|-after)?['"][^>]*>[\\s\\S]*?<\\/script>\\n?`, 'g'), '');
  for (const id of css) h = h.replace(new RegExp(`<link\\b[^>]*\\bid=['"]${esc(id)}-css['"][^>]*>\\n?`, 'g'), '');
  return h;
}
export function lean6(h, u) {
  if (!GALLERY(u)) h = drop(h, NONGALLERY, NONGALLERY_CSS);
  if (/^\/(shopping-cart|my-checkout|checkout)\//.test(u)) h = drop(h, CARTCHK, CARTCHK_CSS);
  return h;
}
