<?php
/**
 * TJS Add-to-Cart Confirmation — 2026-11-10
 *
 * The Elementor/ShopBuilder product template never prints WooCommerce notices, so the
 * "added to your cart" message only showed on the next page a shopper opened.
 * On single product pages, print any pending notices as a toast with View cart / Checkout.
 * Styles and script are inline; nothing else depends on this snippet.
 *
 * WPCode: PHP snippet, Auto Insert, Frontend Only. (Omit the opening PHP tag when pasting.)
 */
add_action( 'wp_footer', function () {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	if ( ! function_exists( 'wc_notice_count' ) || ! function_exists( 'wc_print_notices' ) || wc_notice_count() < 1 ) {
		return;
	}
	$has_success = wc_notice_count( 'success' ) > 0;

	$css = <<<'TJSCSS'
.tjs-cart-toast{position:fixed;z-index:2147483000;left:12px;right:12px;top:calc(12px + env(safe-area-inset-top,0px));max-width:440px;margin:0 auto;box-sizing:border-box;background:#fffdf8;color:#13201e;border:1px solid rgba(7,108,100,.22);border-left:4px solid #0b665a;border-radius:14px;box-shadow:0 14px 36px rgba(0,43,40,.24);padding:14px 46px 14px 16px;font:500 15px/1.45 "DM Sans",Manrope,system-ui,-apple-system,sans-serif;animation:tjsToastIn .28s ease-out both}
.tjs-cart-toast.is-error{border-left-color:#b42318}
@media (min-width:768px){.tjs-cart-toast{left:auto;right:24px;top:110px;width:420px;margin:0}}
.tjs-cart-toast.is-hiding{animation:tjsToastOut .25s ease-in both}
@keyframes tjsToastIn{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:none}}
@keyframes tjsToastOut{to{opacity:0;transform:translateY(-12px)}}
@media (prefers-reduced-motion:reduce){.tjs-cart-toast,.tjs-cart-toast.is-hiding{animation:none}}
.tjs-cart-toast .woocommerce-message,.tjs-cart-toast .woocommerce-info,.tjs-cart-toast .woocommerce-error{margin:0!important;padding:0!important;border:0!important;background:none!important;box-shadow:none!important;color:inherit!important;font:inherit!important;list-style:none!important;outline:none!important}
.tjs-cart-toast .woocommerce-message::before,.tjs-cart-toast .woocommerce-info::before,.tjs-cart-toast .woocommerce-error::before{display:none!important;content:none!important}
.tjs-cart-toast .woocommerce-error li{margin:0!important;padding:0!important}
.tjs-cart-toast .woocommerce-message .button,.tjs-cart-toast .woocommerce-message .wc-forward{display:none!important}
.tjs-cart-toast .wc-block-components-notice-banner,.tjs-cart-toast .wc-block-components-notice-banner__content{display:block!important;margin:0!important;padding:0!important;border:0!important;background:none!important;box-shadow:none!important;color:inherit!important;font:inherit!important}
.tjs-cart-toast .wc-block-components-notice-banner>svg,.tjs-cart-toast .wc-block-components-notice-banner .button,.tjs-cart-toast .wc-block-components-notice-banner .wc-forward{display:none!important}
.tjs-cart-toast__title{display:flex;align-items:center;gap:8px;margin:0 0 4px;font-weight:800;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:#0b665a}
.tjs-cart-toast__title svg{width:16px;height:16px;flex:0 0 16px}
.tjs-cart-toast__actions{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
.tjs-cart-toast .tjs-cart-toast__btn{display:inline-flex!important;align-items:center;justify-content:center;min-height:40px;padding:0 18px!important;border-radius:999px!important;border:1px solid #0b665a!important;background:#0b665a!important;color:#fff!important;font:800 13px/1 "DM Sans",Manrope,system-ui,sans-serif!important;letter-spacing:.06em;text-transform:uppercase;text-decoration:none!important;box-shadow:none!important}
.tjs-cart-toast .tjs-cart-toast__btn--ghost{background:transparent!important;color:#0b665a!important}
.tjs-cart-toast .tjs-cart-toast__close{position:absolute!important;top:8px;right:8px;width:32px;height:32px;padding:0!important;margin:0!important;border:0!important;border-radius:50%!important;background:transparent!important;color:#56635f!important;font:400 22px/32px system-ui,sans-serif!important;cursor:pointer;box-shadow:none!important;min-width:0!important}
.tjs-cart-toast .tjs-cart-toast__close:hover,.tjs-cart-toast .tjs-cart-toast__close:focus-visible{background:#eef3f1!important;color:#13201e!important}
TJSCSS;

	$js = <<<'TJSJS'
(function(){var t=document.getElementById("tjs-cart-toast");if(!t)return;var timer=null,gone=false;function hide(){if(gone)return;gone=true;t.classList.add("is-hiding");setTimeout(function(){if(t.parentNode)t.parentNode.removeChild(t);},260);}function arm(){clearTimeout(timer);timer=setTimeout(hide,8000);}var c=t.querySelector(".tjs-cart-toast__close");if(c)c.addEventListener("click",hide);t.addEventListener("mouseenter",function(){clearTimeout(timer);});t.addEventListener("mouseleave",arm);t.addEventListener("focusin",function(){clearTimeout(timer);});t.addEventListener("focusout",arm);document.addEventListener("keydown",function(e){if(e.key==="Escape")hide();});arm();})();
TJSJS;

	echo '<style id="tjs-cart-toast-css">' . $css . '</style>';
	echo '<div id="tjs-cart-toast" class="tjs-cart-toast' . ( $has_success ? '' : ' is-error' ) . '" role="status" aria-live="polite">';
	echo '<button type="button" class="tjs-cart-toast__close" aria-label="Close">&times;</button>';
	if ( $has_success ) {
		echo '<p class="tjs-cart-toast__title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Added to cart</p>';
	}
	echo '<div class="tjs-cart-toast__body">';
	wc_print_notices();
	echo '</div>';
	if ( $has_success ) {
		echo '<div class="tjs-cart-toast__actions">';
		echo '<a class="tjs-cart-toast__btn tjs-cart-toast__btn--ghost" href="' . esc_url( wc_get_cart_url() ) . '">View cart</a>';
		echo '<a class="tjs-cart-toast__btn" href="' . esc_url( wc_get_checkout_url() ) . '">Checkout</a>';
		echo '</div>';
	}
	echo '</div>';
	echo '<script id="tjs-cart-toast-js">' . $js . '</script>';
}, 5 );
