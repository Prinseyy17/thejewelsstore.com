
/* 3 Dec (owner: "Do 1 and 2", lighter pages step 5).
   A) Pages with no product gallery and no quick view (home, cart, checkout, FAQs, About, Contact, blog, account, 404 …):
      for visitors who are not signed in, stop loading the variation-gallery files (rtwpvg CSS + JS), the dashicons
      icon font and the Swiper slider. Product pages, Shop, categories, tags, product search and the wishlist keep them.
   B) Elementor's Ally accessibility widget (widget.js from cdn.elementor.com + its two fix-up scripts) loads once the
      page has finished loading (about 1.5 s later, when the browser is idle), or straight away on the visitor's first
      tap, click or key press. Its icon-font stylesheet no longer holds up the first paint. The skip link is unchanged.
   Tested with an alternating with/without test on a throttled phone before going live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step5', 9999 );
add_action( 'wp_print_styles', 'tjs_lean_step5', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step5', 1 );
function tjs_lean_step5() {
	if ( is_admin() || is_user_logged_in() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	$gallery = is_product() || is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) || is_page( 'wishlist' );
	if ( $gallery ) {
		return;
	}
	wp_dequeue_style( 'rtwpvg' );
	wp_dequeue_script( 'rtwpvg' );
	wp_dequeue_style( 'dashicons' );
	wp_dequeue_style( 'swiper' );
	wp_dequeue_script( 'swiper' );
}

function tjs_ally_delay_handles() {
	return array( 'ea11y-widget', 'ea11y-remediation-module-chunk-lib-postcss', 'remediation-module' );
}
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || ! in_array( $handle, tjs_ally_delay_handles(), true ) ) {
		return $tag;
	}
	// Only the external <script … src=…> tag; any inline scripts printed with it stay as they are.
	return preg_replace_callback( '/<script(?=[^>]*\ssrc=)([^>]*)>/', function ( $m ) {
		$attrs = preg_replace( '/\s(defer|async)(?=[\s>]|$)/', '', $m[1] );
		$attrs = preg_replace( '/\ssrc=/', ' data-tjs-delay-src=', $attrs, 1 );
		return '<script type="text/plain" data-tjs-delay="1"' . $attrs . '>';
	}, $tag, 1 );
}, 20, 2 );
add_filter( 'style_loader_tag', function ( $tag, $handle ) {
	if ( 'ea11y-widget-fonts' !== $handle || is_admin() || isset( $_GET['elementor-preview'] ) ) {
		return $tag;
	}
	$late = preg_replace( "/media=(['\"])all\\1/", "media='print' onload=\"this.media='all'\"", $tag, 1 );
	return $late === $tag ? $tag : $late . '<noscript>' . $tag . '</noscript>';
}, 20, 2 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	echo <<<'TJSJS'
<script id="tjs-delay-loader">(function(){var done=false,ev=['pointerdown','keydown','touchstart'];function go(){if(done)return;done=true;ev.forEach(function(e){removeEventListener(e,go,true)});var s=[].slice.call(document.querySelectorAll('script[data-tjs-delay-src]'));(function next(i){if(i>=s.length)return;var o=s[i],n=document.createElement('script');n.id=o.id;n.src=o.getAttribute('data-tjs-delay-src');if(o.getAttribute('referrerpolicy'))n.setAttribute('referrerpolicy',o.getAttribute('referrerpolicy'));n.async=false;n.onload=n.onerror=function(){next(i+1)};o.parentNode.replaceChild(n,o)})(0)}ev.forEach(function(e){addEventListener(e,go,true)});function idle(){('requestIdleCallback' in window)?requestIdleCallback(go,{timeout:2500}):setTimeout(go,1)}if(document.readyState==='complete')setTimeout(idle,1500);else addEventListener('load',function(){setTimeout(idle,1500)})})();</script>
TJSJS;
}, 999 );
