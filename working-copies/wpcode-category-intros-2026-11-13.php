/**
 * TJS Category Intros — 2026-11-13 (WPCode PHP snippet, Run Everywhere). Owner-approved text, stored as each product
 * category's own description (Products > Categories), shown under the category heading so shoppers and Google get a
 * short, factual summary. The heading itself is added on the server by snippet 5231 (tjs-archive-heading); this
 * buffer starts earlier (priority 0) so it runs after that heading is in place. Categories without a description
 * show nothing extra. Undo: deactivate this snippet (descriptions stay in the categories).
 */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! function_exists( 'is_product_category' ) || ! is_product_category() || is_paged() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term || is_wp_error( $term ) || '' === trim( (string) $term->description ) ) {
		return;
	}
	$intro = '<p class="tjs-archive-intro">' . esc_html( wp_strip_all_tags( $term->description ) ) . '</p>';
	ob_start( function ( $html ) use ( $intro ) {
		if ( false !== strpos( $html, '<p class="tjs-archive-intro"' ) ) {
			return $html;
		}
		return preg_replace( '#(<header class="tjs-page-heading tjs-archive-heading">.*?</h1>)#s', '$1' . $intro, $html, 1 );
	} );
}, 0 );

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return;
	}
	echo '<style id="tjs-archive-intro-css">html body .tjs-archive-heading .tjs-archive-intro{max-width:720px;width:100%;margin:12px auto 0 !important;align-self:center !important;justify-self:center !important;padding:0 8px;font-family:"DM Sans",sans-serif;font-size:16px;line-height:1.65;font-weight:400;letter-spacing:0;text-transform:none;color:#5c5c5c;text-align:center}@media (max-width:767px){html body .tjs-archive-heading .tjs-archive-intro{font-size:15px;line-height:1.6;margin-top:8px}}</style>';
}, 99 );
