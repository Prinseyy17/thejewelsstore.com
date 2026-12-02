/**
 * TJS Journey Tidy, 2026-11-24 (owner: "Tidy up everything after this from homepage till cart page"). Styles only.
 * Preview before switching on: TJS_JOURNEY_TIDY_LIVE false + admin ?tjs_tidy=1. Undo: deactivate.
 */
if ( ! defined( 'TJS_JOURNEY_TIDY_LIVE' ) ) define( 'TJS_JOURNEY_TIDY_LIVE', true );
add_action( 'wp_head', function () {
	if ( ! TJS_JOURNEY_TIDY_LIVE && ! ( isset( $_GET['tjs_tidy'] ) && current_user_can( 'manage_options' ) ) ) return;
	?>
<style id="tjs-journey-tidy">
/* ===== TJS journey tidy, 24 Nov 2026: homepage to cart ===== */
/* Product photo grew on every scroll: the sticky script wrote the zoomed width back. Native sticky instead. */
@media (min-width:1024px){
html body.single-product .rtsb-sticky-element>.theiaStickySidebar{position:static!important;transform:none!important;width:auto!important;top:auto!important;left:auto!important;bottom:auto!important}
html body.single-product.single-product .elementor-434 .elementor-element.elementor-element-f4790ca,html body.single-product.single-product .elementor-434 .elementor-element-f4790ca>.theiaStickySidebar,html body.single-product .elementor-434 .elementor-element-f4790ca .rtsb-product-images{padding-top:0!important;margin-top:0!important;min-height:0!important;height:auto!important}
}
@media (min-width:1025px){
html:has(body.single-product){overflow-x:clip!important;overflow-y:visible!important}
body.single-product{overflow:visible!important}
html body.single-product .elementor-434 .elementor-element-11c5887{position:sticky!important;top:110px!important;align-self:flex-start!important}
}
/* Phone product page: name, price and buttons before the specifications */
@media (max-width:1023px){body.single-product .elementor-434 .elementor-element-5d184aa>.tjs-specs{order:6}}
@media (max-width:767px){body.single-product .elementor-434 .elementor-element-5d184aa>.tjs-specs{padding-bottom:10px;min-height:0}}
/* Related pieces on phones and tablets: a 2 x 2 grid (the slider cut pieces off) */
@media (max-width:1024px){
html body.single-product .rtsb-slider-layout1.rtsb-row{display:block!important;margin-left:0!important;margin-right:0!important}
html body.single-product .rtsb-slider-layout1.rtsb-row>.rtsb-carousel-slider{width:100%!important;max-width:100%!important}
html body.single-product .rtsb-slider-layout1 .swiper-wrapper{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:14px!important;transform:none!important;height:auto!important}
html body.single-product .rtsb-slider-layout1 .swiper-slide{width:auto!important;max-width:100%!important;min-width:0!important;margin:0!important;padding:0!important;height:auto!important}
html body.single-product .rtsb-slider-layout1 .swiper-slide-duplicate{display:none!important}
}
/* Product buy area */
body.single-product form.cart .quantity .rtsb-quantity-box-group{border:0!important}
body.single-product form.cart .quantity{border:1px solid #D8CDB8!important}
body.single-product .tjs-product-assurance{border-radius:16px}
body.single-product .elementor-element-9d0631b{margin-top:8px!important}
/* Header cart icon: centred in its circle */
#masthead .rt-cart-icon .icon-rt-cart-2::before,.rt-header-menu .icon-rt-cart-2::before{content:none!important}
.rt-cart-float-inner .rt-cart-icon,.rt-cart-float-inner .icon-rt-cart-2{display:flex!important;align-items:center;justify-content:center}
.rt-cart-float-inner .icon-rt-cart-2 svg{flex:0 0 auto;width:18px!important;height:18px!important;margin:0!important;position:static!important}
@media (max-width:1279px){.tjs-announcement{justify-content:center!important}}
/* Small laptops and landscape tablets: filters beside the pieces, not above them */
@media (width:1024px){
html body .elementor-486 .elementor-top-section>.elementor-container:has(.elementor-element-909fc80){flex-wrap:nowrap!important}
html body .elementor-486 .elementor-top-column:has(.elementor-element-909fc80){width:29%!important;flex:0 0 29%!important}
html body .elementor-486 .elementor-top-column:has(.rtsb-products-container){width:71%!important;flex:0 0 71%!important}
}
/* Top bar on phones: one centred line */
@media (max-width:767px){.tjs-announcement,#tjsDeliveryPromise{justify-content:center!important}.tjs-announcement span::after,.tjs-announcement span::before{content:none!important}}
/* Footer: same side margins as the page */
html body .elementor-3019 .elementor-element-eddc989>.e-con-inner{max-width:1250px!important;margin-left:auto!important;margin-right:auto!important;padding-left:14px!important;padding-right:14px!important}
html body .elementor-3019 .elementor-element-6003c0b{padding-right:0!important;text-align:left!important}
html body .elementor-3019 .elementor-element-6003c0b img{display:block;margin:0!important}
@media (min-width:1024px){html body .elementor-3019 .elementor-element-fce1796 img{max-width:min(100%,290px)!important;height:auto!important}}
@media (max-width:767px){html body .elementor-3019 .elementor-element-eddc989>.e-con-inner{padding-left:10px!important;padding-right:10px!important}html body .elementor-3019 .elementor-element-fce1796 .elementor-widget-image,html body .elementor-3019 .elementor-element-fce1796 .elementor-widget-theme-site-logo{text-align:left!important;align-self:flex-start!important}}
@media (min-width:1280px){html body .elementor-3019 .elementor-icon-list-text,html body .elementor-3019 li,html body .elementor-3019 li a{white-space:nowrap}}
@media (min-width:1024px){html body .elementor-3019 .tjs-final-footer-wordmark{font-size:20px!important}html body .elementor-3019 .tjs-final-footer-brand{gap:12px!important}}
@media (min-width:768px) and (max-width:1023px){html body .elementor-3019 .elementor-element-60849d1>.e-con-inner{flex-wrap:wrap!important}html body .elementor-3019 .elementor-element-fce1796{width:100%!important;max-width:100%!important}html body .elementor-3019 .elementor-element-1af8f20,html body .elementor-3019 .elementor-element-6924963,html body .elementor-3019 .elementor-element-4e9ff78{width:auto!important;max-width:none!important;flex:1 1 0!important}html body .elementor-3019 li a{white-space:nowrap}}
/* Shop and category: one left edge, even gaps, one toolbar */
.rtsb-archive-view-mode{display:none!important}
html body .elementor-element-f4e926d>.elementor-widget-container{border:0!important;padding-left:0!important;margin-right:0!important}
html body .rtsb-archive-catalog-ordering select.orderby{font-size:14px!important;font-weight:600!important;color:#173B38!important;border:1px solid #D8CDB8!important;border-radius:12px!important;background-color:#fff!important;padding-left:16px!important}
@media (min-width:768px){html body .rtsb-row.rtsb-grid-layout1{column-gap:0!important}}
/* Desktop side margins match the header */
@media (min-width:1280px){
html body .rtsb-builder-content .elementor-486,html body.single-product .elementor-434{padding-left:32px!important;padding-right:32px!important;box-sizing:border-box}
html body .tjs-page-heading.tjs-archive-heading{width:auto!important;max-width:none!important;left:auto!important;transform:none!important;margin:0 44px!important}
html body.woocommerce-cart .elementor-525{padding-left:20px;padding-right:20px;box-sizing:border-box}
}
@media (min-width:768px) and (max-width:1024px){html body .elementor-element-b00d08f>.elementor-widget-wrap{justify-content:flex-end!important}html body .elementor-element-f0d56ce,html body .elementor-element-b00d08f{width:50%!important}}
@media (max-width:1023px){html body .rtsb-archive-filters.has-mobile-toggle{padding:8px 0!important;background:transparent!important;border:0!important;box-shadow:none!important}}
@media (max-width:767px){
html body .elementor-element-f4e926d>.elementor-widget-container{margin-bottom:0!important}
html body .rtsb-archive-filters.has-mobile-toggle{padding:8px 0!important;background:transparent!important;border:0!important;box-shadow:none!important}
}
/* Cart */
html body.woocommerce-cart .elementor-element-a48d8c8>.elementor-widget-container{border:0!important}
body.woocommerce-cart .order-total .includes_tax{display:block;margin-top:2px;font-size:13px}
body.woocommerce-cart .order-total .includes_tax .amount,body.woocommerce-cart .order-total .includes_tax .woocommerce-Price-currencySymbol{font-size:13px!important;color:inherit!important;line-height:1.4!important}
body.woocommerce-cart .woocommerce-cart-form table.cart{margin-bottom:0!important}
@media (min-width:768px) and (max-width:1023px){html body.woocommerce-cart .elementor-525 .elementor-top-column:has(.woocommerce-cart-form),html body.woocommerce-cart .elementor-525 .elementor-top-column:has(.cart_totals){width:100%!important}html body.woocommerce-cart .elementor-525 .elementor-top-column:has(.cart_totals){margin-top:28px}html body.woocommerce-cart .elementor-525 .elementor-top-column:has(.woocommerce-cart-form) *:has(>.elementor-element-a48d8c8){padding-right:0!important;margin-right:0!important}}
@media (min-width:768px){html body.woocommerce-cart .woocommerce-cart-form td.product-thumbnail{padding-left:20px!important;padding-right:0!important}html body.woocommerce-cart .woocommerce-cart-form .product-name .table-column-wrapper{padding-left:16px!important}}
@media (max-width:767px){
body.woocommerce-cart .woocommerce-cart-form thead{display:none!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item{display:grid!important;grid-template-columns:76px minmax(0,1fr) auto!important;grid-template-areas:none!important;gap:4px 14px!important;padding:16px!important;align-items:center}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td{grid-area:auto;padding:0!important;width:auto!important;display:block!important;border:0!important;background:transparent!important;position:static!important;text-align:left!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td::before{content:none!important;display:none!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item.cart_item td.product-thumbnail.product-thumbnail.hide-image-on-mobile.hide-image-on-mobile{display:block!important;grid-column:1!important;grid-row:1/3!important;align-self:start}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-thumbnail img{width:76px!important;height:76px!important;object-fit:cover;border-radius:12px;display:block!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-name{grid-column:2!important;grid-row:1!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-price{grid-column:2!important;grid-row:2!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-remove{grid-column:3!important;grid-row:1!important;align-self:start;justify-self:end}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-remove a.remove{margin:0!important;width:32px!important;height:32px!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-quantity{grid-column:1/3!important;grid-row:3!important;margin-top:10px}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-quantity .quantity{display:flex!important;justify-content:flex-start!important;margin:0!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal{grid-column:3!important;grid-row:3!important;margin-top:10px;justify-self:end;pointer-events:none}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal .amount{padding-right:0!important;font-weight:700}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal .amount::after,html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal *::after,html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal .amount::before,html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal .table-column-wrapper::after,html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-subtotal::after,html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td.product-name .table-column-wrapper::after{content:none!important}
html body.woocommerce-cart .woocommerce-cart-form table.cart tr.cart_item td .table-column-wrapper{text-align:left!important;justify-content:flex-start!important}
html body.woocommerce-cart .woocommerce-cart-form tfoot,html body.woocommerce-cart .woocommerce-cart-form tfoot td.actions{display:block!important}
html body.woocommerce-cart .woocommerce-cart-form tfoot tr{padding:0!important;border:0!important}
html body.woocommerce-cart .woocommerce-cart-form .actions-button-wrapper{padding:16px!important;gap:10px!important}
body.woocommerce-cart .woocommerce-cart-form .actions-button-wrapper .coupon{width:100%;padding:0!important;gap:10px}
body.woocommerce-cart .woocommerce-cart-form .actions-button-wrapper button.button.button,body.woocommerce-cart .woocommerce-cart-form .actions-button-wrapper input.input-text{margin:0!important;width:100%!important;max-width:100%!important}
}
</style>
	<?php
}, 99999 );
