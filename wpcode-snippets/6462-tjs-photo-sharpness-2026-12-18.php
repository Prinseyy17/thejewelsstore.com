<?php
/*
 * TJS product photo sharpness — 2026-12-18 (owner: "Fix the photos"). Run Everywhere. Undo: deactivate this snippet.
 *  1 Product pages: phones and sharp screens are asked to load the full 1200 px photo (sent as the original JPEG)
 *    instead of the 768 px size, which the speed optimizer sends as a heavily compressed WebP (~32 KB).
 *    Since 24 Dec desktop loads the full photo too: the frame is 711 px wide, so the 600 px size looked soft.
 *  2 Touch screens: the gallery's touch zoom is switched off. It showed the photo at full size inside the small frame
 *    (about 3.6x on a phone), which made stones look blurred. The expand button still opens the full-screen photo,
 *    where it can be pinched. Desktop hover zoom is unchanged.
 */
add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment, $size ) {
	if ( function_exists( 'is_product' ) && is_product() && 'woocommerce_single' === $size && ! empty( $attr['srcset'] ) ) {
		$attr['sizes'] = '(max-width: 600px) 200vw, 1200px';
	}
	return $attr;
}, 20, 3 );
// The gallery builds its own image tags, so the same rule is also set where WordPress works out the sizes value.
add_filter( 'wp_calculate_image_sizes', function ( $sizes, $size ) {
	if ( function_exists( 'is_product' ) && is_product() && is_array( $size ) && 600 === (int) $size[0] ) {
		return '(max-width: 600px) 200vw, 1200px';
	}
	return $sizes;
}, 20, 2 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	?>
<style id="tjs-photo-sharpness">@media (hover: none) { .rtwpvg-gallery-image .zoomImg { display: none !important; } }</style>
<script id="tjs-photo-sharpness-js">
(function () {
	if (!window.matchMedia || !matchMedia('(hover: none)').matches || !window.jQuery) return;
	var off = function () {
		document.querySelectorAll('.rtwpvg-gallery-image').forEach(function (g) {
			if (g.querySelector('.zoomImg')) jQuery(g).trigger('zoom.destroy');
		});
	};
	var start = function () {
		off();
		var w = document.querySelector('.rtwpvg-wrapper, .rtwpvg-gallery');
		if (w && window.MutationObserver) new MutationObserver(off).observe(w, { childList: true, subtree: true });
	};
	if (document.readyState === 'complete') start(); else window.addEventListener('load', start);
})();
</script>
	<?php
}, 99 );
