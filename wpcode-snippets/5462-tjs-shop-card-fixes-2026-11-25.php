/**
 * TJS Shop Card Fixes, 2026-11-25 (owner: "Yes, fix them").
 * Ring cards: the cart icon opens the piece so a size can be chosen (ShopBuilder showed "Product Added" and added nothing).
 * Quick view: AED symbol, full-width text on phones, close button clear of the header. Cart drawer: heading above the header, side padding.
 * Undo: deactivate.
 */
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) ) return;
	$ids = get_transient( 'tjs_ring_ids' );
	if ( ! is_array( $ids ) ) {
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true, 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( 43 ), 'include_children' => true ) ) ) );
		set_transient( 'tjs_ring_ids', $ids, 10 * MINUTE_IN_SECONDS );
	}
	?>
<style id="tjs-shop-card-fixes-css">
div.tipsy:has(>.tipsy-inner),.tipsy-inner,.tipsy-arrow{pointer-events:none!important}
@media (hover:none),(max-width:1023px){div.tipsy:has(>.tipsy-inner){display:none!important}}
html body .rtsb-ui-modal:has(.quick-view-modal){z-index:100010!important}
html body .rtsb-drawer-container.rtsb-minicart-drawer{z-index:100005!important}
html body .rtsb-minicart-drawer .tjs-dr-row{padding-left:18px!important;padding-right:18px!important;box-sizing:border-box!important}
@media (max-width:767px){
html body .quick-view-modal .product>.summary.entry-summary,html body .quick-view-modal .summary-content,html body .quick-view-modal .product>.rtwpvg-images{width:100%!important;max-width:100%!important;float:none!important}
html body .quick-view-modal .product{flex-direction:column!important}
html body .quick-view-modal .rtsb-modal-body{padding:28px 20px!important}
html body .quick-view-modal .rtsb-modal-close{top:8px!important;right:8px!important;width:40px!important;height:40px!important;z-index:20!important}
html body .quick-view-modal h1.product_title{font-size:26px!important;line-height:1.2!important}
html body .quick-view-modal .product_meta{flex-wrap:wrap!important}
html body .quick-view-modal .product_meta>span{width:auto!important;max-width:100%!important;white-space:normal!important;flex-wrap:wrap!important}
html body .quick-view-modal #tjsRingSize select{width:100%!important;max-width:100%!important;min-height:48px}
}
</style>
<script id="tjs-shop-card-fixes">
(function(){var rings=<?php echo wp_json_encode( array_map( 'intval', $ids ) ); ?>;
function ring(b){return rings.indexOf(parseInt(b.getAttribute('data-product_id'),10))>-1;}
function url(b){return (b.getAttribute('href')||'').split('?')[0];}
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('a.rtsb-add-to-cart-btn');if(!b||!ring(b)||!url(b))return;e.preventDefault();e.stopImmediatePropagation();location.href=url(b);},true);
function label(){document.querySelectorAll('a.rtsb-add-to-cart-btn').forEach(function(b){if(!ring(b))return;var a=b.getAttribute('aria-label')||'';if(a.indexOf('Add to cart')===0)b.setAttribute('aria-label',a.replace('Add to cart','Choose size'));});}
function symbols(){var w=document.body.dataset.tjsCurrency==='USD'?'$':'AED';document.querySelectorAll('.quick-view-modal .woocommerce-Price-currencySymbol').forEach(function(s){if(s.textContent.trim()!==w)s.textContent=w;});}
function rows(){document.querySelectorAll('.rtsb-minicart-drawer strong,.rtsb-minicart-drawer span,.rtsb-minicart-drawer th,.rtsb-minicart-drawer td,.rtsb-minicart-drawer div,.rtsb-minicart-drawer p').forEach(function(x){if(!/^(Subtotal|Total):?$/i.test(x.textContent.trim()))return;var r=x.parentElement;if(r&&r.textContent.trim().length<90&&parseFloat(getComputedStyle(r).paddingLeft)<10&&r.getBoundingClientRect().width>200)r.classList.add('tjs-dr-row');});}
function all(){label();symbols();rows();}
function go(){all();[600,2000,4000].forEach(function(t){setTimeout(all,t);});
if(window.jQuery){jQuery(document).on('ajaxComplete',function(){[0,150,600].forEach(function(t){setTimeout(all,t);});});}}
if(document.readyState==='complete'){go();}else{window.addEventListener('load',go);}})();
</script>
	<?php
}, 99998 );
