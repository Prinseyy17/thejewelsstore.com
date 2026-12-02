/**
 * TJS Homepage Accessibility (replaces Ally page cache) — 2026-11-13 (WPCode PHP snippet, Run Everywhere).
 * Why: Elementor's Ally plugin (pojo-accessibility) applied its homepage remediations in an output buffer and then kept
 * serving one saved copy of the whole homepage to every visitor (old content, old prices, AED for USD shoppers, and
 * possibly another visitor's cart). This skips Ally's page-remediation step on the front page only and applies the
 * same fixes on every fresh build:
 *  1) Ally's 20 colour-contrast rules, copied verbatim from its #ea11y-remediation-styles block.
 *  2) aria-hidden="true" focusable="false" on decorative inline SVG icons that have no role or label
 *     (Ally added role="presentation" to the same kind of icons). <script> blocks are left untouched.
 *  Ally's one wrong fix (aria-label="Facebook" on the "Skip to content" arrow icon) is intentionally not repeated.
 * Ally's widget, skip link and scanner keep working. Other pages are unchanged (Ally had no remediations there).
 * Undo: deactivate this snippet, then clear Ally's cache (DELETE /wp-json/ea11y/v1/remediation/clear-cache).
 */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}
	global $wp_filter;
	if ( empty( $wp_filter['template_redirect'] ) ) {
		return;
	}
	foreach ( $wp_filter['template_redirect']->callbacks as $prio => $cbs ) {
		foreach ( $cbs as $key => $cb ) {
			$f = $cb['function'];
			if ( is_array( $f ) && is_object( $f[0] ) && false !== strpos( get_class( $f[0] ), 'Remediation_Runner' ) ) {
				unset( $wp_filter['template_redirect']->callbacks[ $prio ][ $key ] );
			}
		}
	}
	ob_start( function ( $html ) {
		if ( false === stripos( $html, '<svg' ) ) {
			return $html;
		}
		$parts = preg_split( '#(<script\b[^>]*>.*?</script>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( ! is_array( $parts ) ) {
			return $html;
		}
		foreach ( $parts as $i => $part ) {
			if ( 0 === stripos( $part, '<script' ) ) {
				continue;
			}
			$parts[ $i ] = preg_replace_callback( '#<svg\b([^>]*)>#i', function ( $m ) {
				if ( preg_match( '#\b(role|aria-hidden|aria-label|aria-labelledby)\s*=#i', $m[1] ) ) {
					return $m[0];
				}
				return '<svg' . $m[1] . ' aria-hidden="true" focusable="false">';
			}, $part );
		}
		return implode( '', $parts );
	} );
}, -10000 );

add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$css = <<<'CSS'
header#masthead > div.velvet-offcanvas-drawer:nth-of-type(3) > div.rt-canva-common.rt-canva-logo-inner:nth-of-type(2) > a {color: #936125 !important;}
header#masthead > div.velvet-offcanvas-drawer:nth-of-type(3) > div.rt-canva-common.rt-canva-logo-inner:nth-of-type(2) > div.rt_canva_description {color: #5C5C5C !important;}
header#masthead > div.velvet-offcanvas-drawer:nth-of-type(3) > div.rt-canva-common.offcanvas-address:nth-of-type(3) > ul.offcanvas-info > li:nth-of-type(1) {color: #5C5C5C !important;}
header#masthead > div.velvet-offcanvas-drawer:nth-of-type(3) > div.rt-canva-common.offcanvas-address:nth-of-type(3) > ul.offcanvas-info > li:nth-of-type(2) > a {color: #5C5C5C !important;}
div#content > div.elementor.elementor-1317 > div.elementor-element.elementor-element-3028e62.e-flex.e-con-boxed.e-con.e-parent.e-lazyloaded:nth-of-type(4) > div.e-con-inner > div.elementor-element.elementor-element-0f942cc.e-con-full.e-flex.e-con.e-child > div.elementor-element.elementor-element-0f139ce.elementor-widget.elementor-widget-rt-title:nth-of-type(1) > div.elementor-widget-container > div.section-title-wrapper > div.title-inner-wrapper > div.top-sub-title-wrap > span.top-sub-title {color: #936125 !important;}
div#rtsb-container-2812558159 > div.rtsb-tab-filters:nth-of-type(1) > div.rtsb-filter-item-wrap.rtsb-tax-filter.top-slider-nav.type-button > span.rtsb-filter-button-item.selected:nth-of-type(1) {background-color: #835621 !important;}
div#rtsb-container-2812558159 > div.rtsb-tab-filters:nth-of-type(1) > div.rtsb-filter-item-wrap.rtsb-tax-filter.top-slider-nav.type-button > span.rtsb-filter-button-item:nth-of-type(3) {color: #5C5C5C !important;}
div#rtsb-container-2812558159 > div.rtsb-row.rtsb-content-loader.rtsb-mobile-flex-row.rtsb-grid-layout1.rtsb-even:nth-of-type(2) > div.rtsb-col-grid.row-last.tablet-row-last.mobile-row-last.even-grid-item.rtsb-product.animated.rtFadeIn.no-qc-title.product.type-product.post-4287.status-publish.instock.product_cat-bundles.has-post-thumbnail.shipping-taxable.product-type-grouped:nth-of-type(2) > div.rtsb-grid-item > div.rtsb-product-content:nth-of-type(2) > div.rtsb-product-category:nth-of-type(2) > ul.rtsb-category-list.rtsb-category-outline > li.rtsb-category-list-item > a {color: #5C5F66 !important;}
div#rtsb-container-2812558159 > div.rtsb-row.rtsb-content-loader.rtsb-mobile-flex-row.rtsb-grid-layout1.rtsb-even:nth-of-type(2) > div.rtsb-col-grid.row-last.desktop-row-last.tablet-row-last.mobile-row-last.even-grid-item.rtsb-product.animated.rtFadeIn.no-qc-title.rtwpvg-product.rtwpvs-product.product.type-product.post-3996.status-publish.instock.product_cat-earrings.has-post-thumbnail.sale.shipping-taxable.purchasable.product-type-variable.has-default-attributes:nth-of-type(4) > div.rtsb-grid-item > div.rtsb-product-content:nth-of-type(2) > div.rtsb-product-category:nth-of-type(2) > ul.rtsb-category-list.rtsb-category-outline > li.rtsb-category-list-item > a {color: #575A60 !important;}
div#rtsb-container-2812558159 > div.rtsb-row.rtsb-content-loader.rtsb-mobile-flex-row.rtsb-grid-layout1.rtsb-even:nth-of-type(2) > div.rtsb-col-grid.row-last.tablet-row-last.mobile-row-last.even-grid-item.rtsb-product.animated.rtFadeIn.no-qc-title.rtwpvg-product.rtwpvs-product.product.type-product.post-3991.status-publish.last.instock.product_cat-bracelets.has-post-thumbnail.shipping-taxable.purchasable.product-type-variable.has-default-attributes:nth-of-type(6) > div.rtsb-grid-item > div.rtsb-product-content:nth-of-type(2) > div.rtsb-product-category:nth-of-type(2) > ul.rtsb-category-list.rtsb-category-outline > li.rtsb-category-list-item > a {color: #575A60 !important;}
div#rtsb-container-2812558159 > div.rtsb-row.rtsb-content-loader.rtsb-mobile-flex-row.rtsb-grid-layout1.rtsb-even:nth-of-type(2) > div.rtsb-col-grid.row-last.desktop-row-last.tablet-row-last.mobile-row-last.even-grid-item.rtsb-product.animated.rtFadeIn.no-qc-title.rtwpvg-product.rtwpvs-product.product.type-product.post-3987.status-publish.instock.product_cat-rings.has-post-thumbnail.shipping-taxable.purchasable.product-type-variable.has-default-attributes:nth-of-type(8) > div.rtsb-grid-item > div.rtsb-product-content:nth-of-type(2) > div.rtsb-product-category:nth-of-type(2) > ul.rtsb-category-list.rtsb-category-outline > li.rtsb-category-list-item > a {color: #575A60 !important;}
div#content > div.elementor.elementor-1317 > div.elementor-element.elementor-element-83fe794.e-flex.e-con-boxed.e-con.e-parent.e-lazyloaded:nth-of-type(6) > div.e-con-inner > div.elementor-element.elementor-element-adee7a3.elementor-widget.elementor-widget-rt-title:nth-of-type(1) > div.elementor-widget-container > div.section-title-wrapper > div.title-inner-wrapper > div.top-sub-title-wrap > span.top-sub-title {color: #8B5C23 !important;}
div#content > div.elementor.elementor-1317 > div.elementor-element.elementor-element-9795e41.e-flex.e-con-boxed.e-con.e-parent.e-lazyloaded:nth-of-type(7) > div.e-con-inner > div.elementor-element.elementor-element-b12337a.e-con-full.e-flex.e-con.e-child > div.elementor-element.elementor-element-95751b8.e-con-full.e-flex.e-con.e-child:nth-of-type(2) > div.elementor-element.elementor-element-803f306.elementor-widget__width-initial.elementor-widget.elementor-widget-text-editor:nth-of-type(2) > p {color: #5C5C5C !important;}
div#content > div.elementor.elementor-1317 > div.elementor-element.elementor-element-980fb45.e-con-full.e-flex.e-con.e-parent.e-lazyloaded:nth-of-type(9) > div.elementor-element.elementor-element-2f2a71d.elementor-widget.elementor-widget-rt-title:nth-of-type(1) > div.elementor-widget-container > div.section-title-wrapper > div.title-inner-wrapper > div.top-sub-title-wrap > span.top-sub-title {color: #936125 !important;}
div#wcuCurrencySwitcherRotating > ul > li:nth-of-type(2) {background-color: #99661A !important;}
div#rtsb-cart-float-menu > div.rtsb-cart-float-inner > span.cart-icon:nth-of-type(1) > span.cart-number-wrapper:nth-of-type(2) > span.rtsb-cart-icon-num:nth-of-type(1) {background-color: #8B5C23 !important;}
div#rtsb-side-content-area-id > h3.mini-cart-header-wrapper > div.mini-cart-title > span.rtsb-clear-cart:nth-of-type(2) {color: #5C5C5C !important;}
div#rtsb-cart-float-menu > div.rtsb-cart-float-inner > span.cart-icon:nth-of-type(1) > span.cart-number-wrapper:nth-of-type(2) > span.item-label:nth-of-type(2) {background-color: #8B5C23 !important;}
div#rtsb-side-content-area-id > ul.woocommerce-mini-cart.cart_list.product_list_widget.empty-cart > li.woocommerce-mini-cart__empty-message > a.rbsb-button {background-color: #8B5C23 !important;}
div#rtsb-side-content-area-id > div.mini-cart-bottom > div.rtsb-apply-coupon-toggle:nth-of-type(1) > a {color: #835621 !important;}
CSS;
	echo '<style id="tjs-homepage-a11y-contrast">' . $css . '</style>' . "\n";
}, 99 );
