/**
 * TJS Site Look v2 — 2026-11-19 (WPCode PHP snippet, Run Everywhere; front end only).
 * Owner: "Apply new updates globally" (new homepage look site-wide), "Make the header look better".
 * Brings the header, shop/category cards and product pages in line with the new homepage (snippet 5388):
 * ink #173B38, muted #45605B, gold #F2C84B, brown #7A5A1C, warm line #ECE3D2, cream #FBF7EF, paper #FFFDF8.
 *  - Header: calmer nav (logo size: snippet 5231 now sets 180x60 on desktop, matching the homepage), one style for the round icon buttons, the cart icon fixed
 *    (its SVG was squeezed to 1.3 px wide, so the cart circle looked empty), pill-shaped USD/AED switch, the extra
 *    inline search box on the homepage hidden (the search icon stays).
 *  - Shop/category/related cards: warm border, softer shadow, larger price.
 *  - Product pages: larger title and price in the site fonts, warm borders, rounded quantity box, the trimmed
 *    "Piece details" box (snippet 5237) restyled to match.
 *  - 19 Nov defect sweep: readable small text, contrast fixes, account page style, product-tab padding, names for
 *    icon-only buttons (quantity +/-, gallery zoom, grid/list, card add-to-cart, search).
 * Layout and content are unchanged. ?tjs_nolook=1 skips it (testing). Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['tjs_nolook'] ) || isset( $_GET['elementor-preview'] ) || is_customize_preview() ) {
		return;
	}
	?>
<style id="tjs-site-look-v2">
/* ---------- Header (all pages) ---------- */
html body #masthead{background:rgba(255,253,248,.98)!important;border-bottom:1px solid #ECE3D2!important;box-shadow:0 6px 18px rgba(23,59,56,.04)!important}
html body #masthead #primary-menu>li>a{color:#173B38!important;font-weight:600!important;letter-spacing:.08em!important}
html body #masthead #primary-menu>li>a:hover,html body #masthead #primary-menu>li.current-menu-item>a{color:#7A5A1C!important}
@media (min-width:992px){html body:not(.tjs-x):not(.tjs-y) #masthead .header-search-wrap li.rt-advanced-search.rt-advanced-search{display:none!important}}
html body:not(.tjs-x):not(.tjs-y) .tjs-mobile-search-button.tjs-mobile-search-button{box-shadow:none!important;border:1px solid #E6DCC8!important;background:#fff!important}
html body #masthead .menu-icon-wrapper .item-icon{width:44px!important;height:44px!important;min-width:44px!important;border-radius:50%!important;background:#fff!important;border:1px solid #E6DCC8!important;box-shadow:none!important;display:flex!important;align-items:center!important;justify-content:center!important;transition:border-color .2s,background .2s}
html body #masthead .menu-icon-wrapper .item-icon:hover{border-color:#173B38!important;background:#FBF7EF!important}
/* Desktop cart icon: its SVG was squeezed to 1.3 px (phones show the icon-font glyph instead, so leave them alone) */
@media (min-width:992px){
html body #masthead .rt-cart-float-inner .rt-cart-icon,html body #masthead .rt-cart-float-inner .rt-cart-icon i{display:flex!important;align-items:center;justify-content:center;width:18px!important;height:18px!important;flex:0 0 18px!important}
html body #masthead .rt-cart-float-inner svg{width:18px!important;min-width:18px!important;height:18px!important;flex:0 0 18px!important}
}
html body:not(.tjs-x):not(.tjs-y) #masthead .header-top-content .rt-shop-icons .item-icon.rt-search.rt-search,html body:not(.tjs-x):not(.tjs-y) #masthead .menu-icon-wrapper .item-icon.rt-search.rt-search{box-shadow:none!important;background:#fff!important;border:1px solid #E6DCC8!important}
html body #masthead .rtsb-cart-icon-num{background:#173B38!important;color:#fff!important}
html body #wcuCurrencySwitcherSimpleClassic.wcuCurrencySwitcher ul{border:1px solid #D9CDB5!important;border-radius:999px!important;padding:3px!important;background:#fff!important;box-shadow:none!important}
html body #wcuCurrencySwitcherSimpleClassic.wcuCurrencySwitcher li{border-radius:999px!important;padding:6px 14px!important;font-weight:700!important;letter-spacing:.06em!important;color:#173B38!important}
html body #wcuCurrencySwitcherSimpleClassic.wcuCurrencySwitcher li.wcuCurrent{background:#173B38!important;color:#fff!important;box-shadow:none!important}
@media (min-width:992px){
html body #masthead #primary-menu>li>a{font-size:14px!important}
}

/* ---------- Product cards: shop, categories, search, related ---------- */
html body .rtsb-grid-item{border:1px solid #ECE3D2!important;box-shadow:0 8px 22px rgba(23,59,56,.06)!important}
html body .rtsb-grid-item:hover{box-shadow:0 14px 30px rgba(23,59,56,.10)!important}
html body .rtsb-product-content .product-title a{color:#173B38!important}
html body .rtsb-product-content .product-price .price,html body .rtsb-product-content .product-price .amount{font-family:"DM Sans",system-ui,sans-serif!important;font-size:16px!important;font-weight:700!important;color:#173B38!important}
@media (max-width:767px){
html body .rtsb-product-content .product-title,html body .rtsb-product-content .product-title a{font-size:16px!important;line-height:1.3!important}
}

/* ---------- Product page ---------- */
html body.single-product h1.product_title{font-size:clamp(28px,2.4vw,36px)!important;line-height:1.15!important;color:#173B38!important}
html body.single-product .rtsb-product-price,html body.single-product .rtsb-product-price .price,html body.single-product .rtsb-product-price .amount{font-family:"DM Sans",system-ui,sans-serif!important;font-size:22px!important;font-weight:700!important;color:#173B38!important}
html body.single-product .rtsb-short-description,html body.single-product .rtsb-short-description p{font-size:17px!important;line-height:1.65!important;color:#45605B!important}
html body.single-product .sidebar-sticky{border-color:#ECE3D2!important}
html body.single-product #tjsProductTrust{border-color:#ECE3D2!important}
html body.single-product .quantity{border:0!important;box-shadow:inset 0 0 0 1px #D9CDB5!important;border-radius:999px!important;overflow:hidden!important;background:#fff!important}
html body.single-product .quantity input.qty{border:0!important;background:transparent!important}
html body.single-product:not(.tjs-x):not(.tjs-y) .single_add_to_cart_button.button.alt.alt.alt.alt{background:#173B38!important;background-color:#173B38!important;border-color:#173B38!important;color:#fff!important}
html body.single-product .rtsb-product-tabs{border-color:#ECE3D2!important}
html body.single-product .rtsb-product-tabs .tabs a,html body.single-product .rtsb-product-tabs li a{color:#173B38!important}
html body.single-product .woocommerce-Tabs-panel{color:#45605B!important;font-size:16px!important;line-height:1.7!important}
/* Piece details box (trimmed in snippet 5237) */
html body #tjsRetailValue{background:#fff!important;border:1px solid #ECE3D2!important;border-radius:22px!important;box-shadow:none!important;padding:28px!important}
html body #tjsRetailValue::before,html body #tjsRetailValue::after{display:none!important}
html body #tjsRetailSpecs{background:#FBF7EF!important;border:1px solid #ECE3D2!important;border-radius:16px!important;color:#173B38!important;margin-top:0!important}
html body #tjsRetailSpecs>p{color:#7A5A1C!important;font-size:12px!important;font-weight:700!important;letter-spacing:.14em!important}
html body #tjsRetailSpecsList span{background:#fff!important;border:1px solid #ECE3D2!important;border-radius:999px!important;color:#173B38!important;font-size:14px!important;padding:8px 14px!important}
html body .tjs-retail-value__actions .tjs-buy-now{background:#173B38!important;border-color:#173B38!important;color:#fff!important}
html body .tjs-retail-value__actions .tjs-live-video{background:#fff!important;border-color:#173B38!important;color:#173B38!important}
html body.tjs-retail-concierge .tjs-retail-value__actions .tjs-live-video{background:#173B38!important;border-color:#173B38!important;color:#fff!important}
html body .tjs-retail-value__actions>span{color:#45605B!important;font-size:14px!important}
@media (max-width:767px){
html body.single-product h1.product_title{font-size:26px!important}
html body #tjsRetailValue{padding:20px!important;border-radius:18px!important}
}

/* ---------- Fixes from the 19 Nov defect sweep (owner: "Fix problems") ---------- */
/* Small text made readable (was 9-10 px) */
html body .tjs-announcement span,html body #tjsDeliveryPromise span{font-size:11.5px!important}
@media (max-width:767px){html body .tjs-announcement span,html body #tjsDeliveryPromise span{font-size:11px!important}}
html body.single-product:not(.tjs-x) #tjsProductTrust .tjs-trust-grid b{font-size:11.5px!important}
html body .tjs-mobile-conversion__copy small{font-size:11px!important}
html body .tjsh2 .cap b{font-size:11px!important}
/* Text contrast (was 2.85-4.45:1) */
html body .tjs-product-assurance span{color:#5C5852!important}
html body .tjs-archive-intro,html body .section-title-wrapper .description p,html body .error-404 .error-info p{color:#45605B!important}
html body .tjs-empty-results>p:first-child,html body .elementor-element-4a9d7df p.e-paragraph-base{color:#7A5A1C!important}
html body .includes_tax,html body .includes_tax .amount{color:#45605B!important}
html body .velvet-post-meta .prefix{color:#45605B!important}
html body .wp-block-search__button{background:#173B38!important;border-color:#173B38!important;color:#fff!important}
html body .posts-navigation a,html body .nav-links a{color:#7A5A1C!important}
/* Account page: labels, headings and buttons in the site style */
html body.woocommerce-account .woocommerce form label,html body.woocommerce-account:not(.tjs-x):not(.tjs-y) .rtsb-myacount-page form label{color:#45605B!important}
html body.woocommerce-account .woocommerce h2{color:#173B38!important}
html body.woocommerce-account:not(.tjs-x) .woocommerce form .woocommerce-button.button.button,html body.woocommerce-account:not(.tjs-x) .woocommerce form .woocommerce-Button.button.button{background:#173B38!important;border-color:#173B38!important;color:#fff!important;border-radius:999px!important;padding:14px 32px!important}
/* Product tabs: text no longer touches the card edge */
html body.single-product .rtsb-product-tabs{padding:22px 28px!important}
@media (max-width:767px){html body.single-product .rtsb-product-tabs{padding:16px 18px!important}}
html body.single-product .rtsb-product-tabs .woocommerce-tabs.wc-tabs-wrapper{border:0!important;box-shadow:none!important;background:transparent!important}
/* Silver and other categories: WooCommerce printed the description a second time under our intro */
html body .tjs-archive-heading~.woocommerce-products-header .term-description{display:none!important}

/* ---------- Visual batch 2 (19 Nov, owner: "Yes do it") ---------- */
/* Product page: one trust panel. The vague 4-item grid is hidden (the delivery / 5% VAT / secure checkout box stays);
   "Save to wishlist & enable reminder" duplicated "Add to wishlist"; on priced pieces "Ask about this piece" duplicated
   "Ask on WhatsApp". Secondary actions become text links; on price-on-request pieces the quote button stays the main button. */
html body.single-product #tjsProductTrust .tjs-trust-grid{display:none!important}
html body.single-product:not(.tjs-x) #tjsProductTrust{border:0!important;background:transparent!important;box-shadow:none!important;padding:0!important;min-height:0!important;margin:8px 0 12px!important}
html body.single-product #tjsProductTrust .tjs-remind-button{display:none!important}
html body.single-product.tjs-retail-instant #tjsProductTrust .tjs-whatsapp-button{display:none!important}
html body.single-product:not(.tjs-x) #tjsProductTrust .tjs-product-tools{display:flex!important;flex-wrap:wrap!important;align-items:center!important;gap:12px 22px!important;margin:0!important;padding:0!important;border:0!important}
html body.single-product:not(.tjs-x):not(.tjs-y) #tjsProductTrust .tjs-tool-button{background:transparent!important;border:0!important;box-shadow:none!important;padding:0!important;min-height:0!important;width:auto!important;color:#173B38!important;text-decoration:underline!important;text-underline-offset:4px!important;font-size:13px!important;letter-spacing:.06em!important}
html body.single-product.tjs-retail-concierge:not(.tjs-x):not(.tjs-y) #tjsProductTrust .tjs-whatsapp-button{background:#173B38!important;color:#fff!important;text-decoration:none!important;padding:14px 26px!important;border-radius:999px!important;min-height:48px!important;display:inline-flex!important;align-items:center!important}
/* Product page: gallery no longer starts ~80 px below the details panel (sticky wrapper had 76 px top padding) */
@media (min-width:1025px){html body.single-product .elementor-434 .elementor-element-f4790ca.rtsb-sticky-element{padding-top:16px!important}}
/* Product page: quiet SKU and share line */
html body.single-product:not(.tjs-x) .product_meta{background:transparent!important;border:0!important;padding:0!important;text-align:left!important;justify-content:flex-start!important;align-items:flex-start!important;font-size:13px!important;color:#45605B!important}
html body.single-product .product_meta .sku{color:#173B38!important;font-weight:600!important}
html body.single-product:not(.tjs-x) .product_meta .sku_wrapper{margin:0!important}
html body.single-product .elementor-element-b401d4c p{font-size:13px!important;color:#45605B!important}
/* Shop, category, search and related cards: photo fills the card (was inset in a cream frame) */
html body:not(.tjs-x) .rtsb-grid-item .rtsb-product-img img{padding:0!important;object-fit:contain!important;background:#F7EFE3!important} /* 2026-12-14: whole photo shows, no cropping */
/* 14 Dec (owner: "fix the frame"): product photos are now on cream, so the gallery frame is cream too and the photo fills it (was a white glow with 26px padding, made for white-background photos). */
html body:not(.tjs-x) .rtwpvg-container,html body:not(.tjs-x) .rtwpvg-slider-wrapper,html body:not(.tjs-x) .rtwpvg-slider-wrapper .rtwpvg-gallery-image,html body:not(.tjs-x) .rtwpvg-slider-wrapper .rtwpvg-single-image-container,html body:not(.tjs-x) .rtwpvg-slider-wrapper img.rtwpvg-post-image,html body:not(.tjs-x) .rtwpvg-thumbnail-image img{background:#F7EFE3!important}
html body:not(.tjs-x) .rtwpvg-slider-wrapper img.rtwpvg-post-image{padding:0!important}
/* 14 Dec (owner: "make the zoom button cream, and make this consistent"): the photo zoom button matches the round header buttons, in cream. */
html body:not(.tjs-x) .rtwpvg-slider-wrapper .rtwpvg-trigger{width:44px!important;height:44px!important;top:14px!important;right:14px!important;display:flex!important;align-items:center!important;justify-content:center!important;padding:0!important;background:#FFFBF4!important;border:1px solid #EADFC6!important;border-radius:50%!important;box-shadow:0 2px 8px rgba(23,59,56,.05)!important;color:#043B35!important;transition:background .2s,transform .2s}
html body:not(.tjs-x) .rtwpvg-slider-wrapper .rtwpvg-trigger:hover{background:#F7EFE3!important;transform:scale(1.05)}
html body:not(.tjs-x) .rtwpvg-slider-wrapper .rtwpvg-trigger svg{width:18px!important;height:18px!important}
/* Desktop: the filter panel's close button only makes sense on phones */
@media (min-width:992px){html body:not(.tjs-x) .tjs-filter-drawer-head .tjs-filter-close{display:none!important}}
/* Phone header: menu button matches the other round buttons */
@media (max-width:991px){
html body:not(.tjs-x) #masthead .header-offcanvas-menu.trigger-off-canvas{width:44px!important;height:44px!important;background:#fff!important;border:1px solid #E6DCC8!important;box-shadow:none!important}
html body #masthead .header-offcanvas-menu.trigger-off-canvas svg rect{fill:#173B38!important}
}
/* Cart: remove icon in brand colour, smaller gap above the footer */
html body.woocommerce-cart:not(.tjs-x) td.product-remove a,html body.woocommerce-cart:not(.tjs-x) td.product-remove a i,html body.woocommerce-cart:not(.tjs-x) a.remove{color:#7A5A1C!important;background:transparent!important}
html body.woocommerce-cart .site-content{padding-bottom:40px!important}
/* Account page: less blank space above Login / Register */
@media (min-width:1025px){html body.woocommerce-account .elementor-507 .elementor-element-aaf5d55>.e-con-inner{padding-top:40px!important}}
/* Product page with the Specifications table (snippet 5415, body.tjs-has-specs): the SKU line and the lower Piece details box repeat it */
html body.tjs-has-specs .elementor-element-d71378e,html body.tjs-has-specs #tjsRetailValue{display:none!important}
/* Price-on-request pieces with the quote form (snippet 5384, body.tjs-has-quote): WhatsApp becomes the secondary option */
html body.tjs-has-quote.tjs-retail-concierge:not(.tjs-x):not(.tjs-y):not(.tjs-z) #tjsProductTrust .tjs-whatsapp-button{background:transparent!important;color:#173B38!important;border:1px solid #173B38!important}
/* Cart and checkout (redesign step 5, 23 Nov) */
/* Cart: less empty space above the title and above the footer */
html body.woocommerce-cart:not(.tjs-x) #content.site-content{padding-top:28px!important}
html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-c32c662{padding-top:24px!important}
html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-f7db940{margin-bottom:0!important}
html body.woocommerce-cart:not(.tjs-x) .elementor-525{padding-bottom:32px!important}
/* Cart: one card for the totals (the grey panel behind it is gone) */
html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-6602d3c>.elementor-widget-wrap{background:transparent!important;box-shadow:none!important;padding:0!important}
html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-6602d3c .cart_totals{padding:28px!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals h2{font-size:26px!important;font-weight:600!important;margin:0 0 14px!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals table th,html body.woocommerce-cart:not(.tjs-x) .cart_totals table td{border:0!important;border-bottom:1px solid rgba(8,126,122,.12)!important;padding:14px 0!important;vertical-align:top!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals table tr:last-child th,html body.woocommerce-cart:not(.tjs-x) .cart_totals table tr:last-child td{border-bottom:0!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals table th{font-size:13px!important;letter-spacing:.06em!important;text-transform:uppercase!important;color:#4a5552!important;font-weight:600!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals .woocommerce-shipping-destination,html body.woocommerce-cart:not(.tjs-x) .cart_totals .woocommerce-shipping-calculator{display:none!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals #shipping_method li label{color:#173B38!important;font-weight:500!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals tr.order-total th{font-size:15px!important;color:#173B38!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals tr.order-total td{font-size:14px!important;color:#4a5552!important;line-height:1.5!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals tr.order-total td strong .amount{font-size:24px!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals .wc-proceed-to-checkout{padding-top:8px!important}
html body.woocommerce-cart:not(.tjs-x) .cart_totals .wc-proceed-to-checkout a.checkout-button.button.button{min-height:54px!important;display:flex!important;align-items:center!important;justify-content:center!important;margin:0!important}
html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-060d442{margin-top:22px!important}
/* Cart: the items table */
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart thead th{padding:16px 10px!important;font-size:13px!important;letter-spacing:.06em!important;text-transform:uppercase!important;font-weight:600!important;color:#4a5552!important}
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart thead th.product-thumbnail .table-column-wrapper{font-size:0!important}
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart td.product-thumbnail img{width:96px!important;height:96px!important;object-fit:cover!important;border-radius:12px!important;border:1px solid rgba(8,126,122,.12)!important}
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart td.product-name a{font-size:17px!important;font-weight:500!important;color:#173B38!important;line-height:1.4!important}
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart td.product-name .product-attributes-wrapper:has(ul:empty){display:none!important}
html body.woocommerce-cart:not(.tjs-x) table.shop_table.cart td.product-subtotal .amount{font-weight:600!important;color:#173B38!important}
/* Checkout: less empty space above the title */
html body.woocommerce-checkout:not(.tjs-x) #content.site-content{padding-top:28px!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-15792d5{margin-top:24px!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-ad26b11{margin-bottom:24px!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570{padding-bottom:64px!important}
/* Checkout: right column = order summary, secure checkout note, payment (no grey panel) */
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-d03adc1>.elementor-widget-wrap{background:transparent!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-e8954bf>.elementor-widget-container{padding:0!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .rtsb-checkout-order-review{background:#fff!important;border:1px solid rgba(8,126,122,.11)!important;border-radius:20px!important;box-shadow:0 14px 34px rgba(3,77,73,.07)!important;padding:26px 28px!important;margin:0 0 18px!important}
html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 #order_review_heading{font-size:26px!important;margin:0 0 10px!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table{border:0!important;border-radius:0!important;margin:0!important;width:100%!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table th,html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table td{border:0!important;border-bottom:1px solid rgba(8,126,122,.12)!important;padding:13px 0!important;background:transparent!important;vertical-align:top!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table thead th{font-size:13px!important;letter-spacing:.06em!important;text-transform:uppercase!important;font-weight:600!important;color:#4a5552!important;padding-top:4px!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tfoot th{font-size:13px!important;letter-spacing:.06em!important;text-transform:uppercase!important;font-weight:600!important;color:#4a5552!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table .product-total,html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tfoot td{text-align:right!important;padding-left:16px!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table td.product-name{color:#173B38!important;font-weight:500!important;line-height:1.45!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tr.order-total th,html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tr.order-total td{border-bottom:0!important;padding-top:16px!important;color:#173B38!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tr.order-total td{font-size:14px!important;color:#4a5552!important;line-height:1.5!important}
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-checkout-review-order-table tr.order-total td strong .amount{font-size:22px!important}
html body.woocommerce-checkout:not(.tjs-x) .tjs-checkout-assurance{border-radius:14px!important}
/* Checkout: "Ship to a different address?" reads as an option, not a heading */
html body.woocommerce-checkout:not(.tjs-x) .woocommerce-shipping-fields{padding:18px 22px!important;border-radius:14px!important;box-shadow:none!important}
html body.woocommerce-checkout:not(.tjs-x) #ship-to-different-address,html body.woocommerce-checkout:not(.tjs-x) #ship-to-different-address label{font-family:"DM Sans",sans-serif!important;font-size:16px!important;font-weight:500!important;color:#173B38!important;margin:0!important;line-height:1.4!important}
html body.woocommerce-checkout:not(.tjs-x) #ship-to-different-address label{display:flex!important;align-items:center!important;gap:10px!important;cursor:pointer!important}
/* Checkout: checkboxes that can be seen */
html body.woocommerce-checkout:not(.tjs-x) #ship-to-different-address-checkbox,html body.woocommerce-checkout:not(.tjs-x) #createaccount,html body.woocommerce-checkout:not(.tjs-x) #terms{width:20px!important;height:20px!important;margin:0 10px 0 0!important;accent-color:#0b665a!important;background:#fff!important;border:1.5px solid rgba(8,126,122,.6)!important;border-radius:4px!important;flex:0 0 20px!important;vertical-align:middle!important}
@media (max-width:767px){
 html body.woocommerce-cart:not(.tjs-x) #content.site-content{padding-top:12px!important}
 html body.woocommerce-checkout:not(.tjs-x) #content.site-content{padding-top:20px!important}
 html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-15792d5{margin-top:72px!important}
 html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-c32c662{padding-top:8px!important}
 html body.woocommerce-cart:not(.tjs-x) .elementor-525 .elementor-element-6602d3c .cart_totals,html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .rtsb-checkout-order-review{padding:20px!important}
 html body.woocommerce-checkout:not(.tjs-x) .elementor-3570 .elementor-element-d03adc1{margin-top:28px!important}
}
/* Header and filter fixes (24 Nov, owner: "the filter not working properly, and the header, please fix") */
/* Tablets (768–1023px): an old monogram-era rule squeezed the logo to 34px wide; show the full logo */
@media (min-width:768px) and (max-width:1023px){
 html body #masthead.site-header .site-branding #rt-site-logo{width:170px!important;max-width:170px!important;height:56px!important;max-height:56px!important;object-fit:contain!important;object-position:left center!important}
}
/* Tablets and small laptops (768–1279px, menu behind the menu button): currency and icons sit on the right,
   the menu button is last and styled like the other round icons (it was a filled gold circle in the middle) */
@media (min-width:768px) and (max-width:1279px){
 html body #masthead.site-header .header-top-content .rt-header-bottom{margin-left:auto!important}
 html body #masthead.site-header .rt-shop-icons .header-offcanvas-menu{order:99!important;margin:0 0 0 10px!important;background:#fff!important;border:1px solid rgb(230,220,200)!important;box-shadow:none!important}
 html body #masthead.site-header .rt-shop-icons .header-offcanvas-menu svg rect{fill:#173B38!important}
}
/* SHOP mega menu: keep it inside the screen on 1280–1400px screens (it ran past both edges) */
@media (min-width:1280px){
 html body #masthead .velvet-navbar > li.mega-menu > ul.dropdown-menu{width:min(1280px,calc(100% - 32px))!important}
}
/* Filters: on laptops and desktops the "Filter jewellery" heading belongs to the sidebar, not a pinned drawer bar
   (it stuck mid-panel over the options while scrolling); the extra "Filter By:" title is hidden */
@media (min-width:1024px){
 html body .rtsb-archive-filters-wrapper .tjs-filter-drawer-head{position:static!important;margin-bottom:6px!important}
}
html body .rtsb-archive-filters-wrapper .rtsb-filter-header{display:none!important}
/* Phone/tablet menu: SHOP opens straight to its links (Rings, 18K Gold…) under small group headings, instead of a second
   row of MATERIAL / CATEGORY / … that each had to be opened (three taps to reach a category) */
html body .velvet-offcanvas-drawer #rt-offcanvas-menu > li.mega-menu > ul.dropdown-menu > li > ul.sub-menu{display:block!important;height:auto!important;position:static!important;opacity:1!important;visibility:visible!important;padding:2px 0 10px 0!important;margin:0!important;box-shadow:none!important;background:transparent!important;border:0!important}
html body .velvet-offcanvas-drawer #rt-offcanvas-menu > li.mega-menu > ul.dropdown-menu > li > a{pointer-events:none!important;font-size:11px!important;font-weight:700!important;letter-spacing:.14em!important;color:#7A5A1C!important;padding:14px 0 4px!important;min-height:0!important}
html body .velvet-offcanvas-drawer #rt-offcanvas-menu > li.mega-menu > ul.dropdown-menu > li > a .caret{display:none!important}
html body .velvet-offcanvas-drawer #rt-offcanvas-menu > li.mega-menu > ul.dropdown-menu > li > ul.sub-menu > li > a{display:flex!important;align-items:center!important;min-height:40px!important;padding:6px 0!important;font-size:15px!important;color:#173B38!important;text-transform:none!important;letter-spacing:normal!important}
/* Checkout note: the returns line (snippet 5237) on its own line with a little space */
html body .tjs-checkout-assurance .tjs-checkout-returns{margin-top:8px!important}
/* 24 Dec 2026, owner: "Make the images a little smaller", then "enlarge it a little bit". The whole product photo fits between the header and the order bar;
   on computers the small photos stand beside it. --tjsz repeats the page zoom steps in snippet 5378: change both together. */
:root{--tjsz:1}
@media (min-width:1280px){:root{--tjsz:1.04}}@media (min-width:1366px){:root{--tjsz:1.06}}@media (min-width:1440px){:root{--tjsz:1.08}}@media (min-width:1536px){:root{--tjsz:1.11}}@media (min-width:1600px){:root{--tjsz:1.13}}@media (min-width:1760px){:root{--tjsz:1.18}}@media (min-width:1920px){:root{--tjsz:1.25}}@media (min-width:2240px){:root{--tjsz:1.35}}@media (min-width:2560px){:root{--tjsz:1.45}}
@media (min-width:1025px){
html body.single-product .elementor-434 .elementor-element-11c5887{--tjsph:clamp(350px,calc((100vh / var(--tjsz) - 176px) * .8),680px)}
html body.single-product .elementor-434 .rtwpvg-images.rtwpvg-images,html body.single-product .elementor-434 .rtwpvg-wrapper.rtwpvg-wrapper{background:transparent!important;border-color:transparent!important;box-shadow:none!important}
html body.single-product .elementor-434 .rtwpvg-container.rtwpvg-container{display:flex!important;flex-direction:row!important;justify-content:center;background:transparent!important;border-color:transparent!important;box-shadow:none!important;border-radius:0!important;align-items:flex-start;gap:12px}
html body.single-product .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper{flex:0 1 var(--tjsph);width:var(--tjsph)!important;max-width:var(--tjsph)!important;min-width:0;margin:0!important;border-radius:22px}
html body.single-product .elementor-434 .rtwpvg-slider-wrapper .rtwpvg-slider{height:auto!important}
html body.single-product .elementor-434 .rtwpvg-container .rtwpvg-thumbnail-wrapper{order:-1;flex:0 0 84px;width:84px!important;margin:0!important;padding:0!important;max-height:calc(var(--tjsph) * 1.25);overflow:hidden auto;scrollbar-width:thin}
html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .rtwpvg-thumbnail-slider{height:auto!important;overflow:visible!important}
html body.single-product .elementor-434 .elementor-element.elementor-element-11c5887{width:47%!important;flex:0 0 47%!important}
html body.single-product .elementor-434 .elementor-element.elementor-element-5d184aa{width:53%!important;flex:1 1 0!important;min-width:0}
html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .swiper-wrapper{flex-direction:column!important;transform:none!important;gap:10px;height:auto!important}
html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .swiper-slide{width:84px!important;height:84px!important;margin:0!important}
html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .swiper-slide .rtwpvg-thumbnail-image-inner,html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .swiper-slide img{width:100%!important;height:100%!important;object-fit:cover}
html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .rtwpvg-thumbnail-prev-arrow,html body.single-product .elementor-434 .rtwpvg-thumbnail-wrapper .rtwpvg-thumbnail-next-arrow{display:none!important}
html body.single-product.single-product #tjsWhatsappFloat#tjsWhatsappFloat{bottom:124px!important}
}
@media (min-width:768px) and (max-width:1024px){html body.single-product .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper{width:clamp(330px,calc((100vh - 240px) * .8),560px)!important;max-width:100%!important;margin-left:auto!important;margin-right:auto!important}}
@media (max-width:767px){html body.single-product .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper{width:clamp(230px,34vh,320px)!important;max-width:100%!important;margin-left:auto!important;margin-right:auto!important}
html body.single-product .elementor-434 .rtwpvg-slider-wrapper .rtwpvg-gallery-image img.rtwpvg-post-image.rtwpvg-post-image{max-height:none!important}}
@media (max-width:1199px){html body .tjs-go__copy{display:inline-flex!important;align-items:center;min-height:44px}html body .tjs-go__head,html body .tjs-faq .tjs-faq-q{min-height:44px}html body a.tjs-cookie-settings-link{display:inline-flex!important;align-items:center;min-height:44px}}
html body li.wcuCurrent,html body li[data-currency]{font-size:12px!important}
html body.single-product .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper{background:transparent!important}
@media (min-width:1025px){html body.single-product .elementor.elementor-434{margin-top:-74px!important}}
html body .tjs-empty-start .tjs-empty-tiles{grid-template-columns:repeat(auto-fit,minmax(220px,1fr))!important}
/* 30 Dec 2026 (owner: "Fix any visual issue and spacing issues") */
html body .rtsb-product-content .product-price .price-wrapper .price{justify-content:center!important}
html body .rtsb-products-container .rtsb-grid-item>.rtsb-product-img{margin-bottom:4px!important}
html body .rtsb-products-container .product-price .price>.tjs-lo:last-child{min-height:2.8em}
html body .rtsb-products-container .rtsb-archive-pagination-wrap{flex-direction:column!important;align-items:center!important}
html body .rtsb-products-container .rtsb-archive-pagination-wrap .nf-prog{width:280px;max-width:100%}
html body .rtsb-products-container .rtsb-archive-pagination-wrap .rtsb-load-more{margin:18px 0 0!important}
html body.single-product .tjs-go.is-fold .tjs-go__budget,html body.single-product .tjs-go.is-fold .tjs-go__note{margin-top:10px}
@media (min-width:1025px) and (max-width:1599px){
html body.single-product form.cart>.single_add_to_cart_button{width:calc(100% - 170px)!important;max-width:none!important}
html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) form.cart>button.button.alt.tjs-order-now{box-sizing:border-box!important;clear:both;width:100%!important;max-width:none!important;margin:10px 0 0!important}
}
@media (min-width:768px){html body.single-product:not(.tjs-x){padding-bottom:0!important}html body.single-product .elementor-3019>.elementor-element-eddc989{padding-bottom:96px!important}}
@media (max-width:767px){
html body:not(.tjs-x):has(.elementor-element-eddc989){padding-bottom:0!important}
html body .rtsb-products-container .product-price .price>.tjs-lo:last-child{min-height:4.2em}
html body .elementor-widget-rtsb-archive-result-count .rtsb-archive-result-count{margin:12px 0 10px}
html body.page-id-2065 .elementor-element-310e32c{padding-left:0!important;padding-right:0!important}
html body.page-id-2065 .elementor-element-310e32c .elementor-widget-button,html body.page-id-2065 .elementor-element-310e32c .elementor-button{width:100%!important}
}
</style>
	<?php
}, 1000 );

/* Names for icon-only controls (screen readers), re-applied when the mini-cart refreshes. */
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['tjs_nolook'] ) ) {
		return;
	}
	?>
<script id="tjs-control-labels">(function(){
var L=[['button.decrement,.rtsb-quantity-minus','Decrease quantity'],['button.increment,.rtsb-quantity-plus','Increase quantity'],['.rtwpvg-trigger','View larger image'],['.rtsb-search-submit,button.item-btn','Search']];
function run(){
L.forEach(function(p){document.querySelectorAll(p[0]).forEach(function(e){if(!e.getAttribute('aria-label')&&!(e.innerText||'').trim())e.setAttribute('aria-label',p[1]);});});
document.querySelectorAll('a.rtsb-mode-switcher').forEach(function(e){if(!e.getAttribute('aria-label'))e.setAttribute('aria-label',/displayview=list/.test(e.href)?'List view':'Grid view');});
document.querySelectorAll('a.rtsb-add-to-cart-btn.no-text').forEach(function(e){if(e.getAttribute('aria-label'))return;var c=e.closest('.rtsb-grid-item,.rtsb-list-item,li.product');var t=c&&c.querySelector('.product-title');e.setAttribute('aria-label','Add to cart'+(t?': '+t.textContent.trim():''));});
}
var tm;function soon(){clearTimeout(tm);tm=setTimeout(run,150);}
if(document.readyState!=='loading')run();else document.addEventListener('DOMContentLoaded',run);
window.addEventListener('load',run);
if(window.jQuery)jQuery(document.body).on('wc_fragments_refreshed wc_fragments_loaded added_to_cart updated_cart_totals updated_wc_div',soon);
})();</script>
	<?php
}, 1000 );
