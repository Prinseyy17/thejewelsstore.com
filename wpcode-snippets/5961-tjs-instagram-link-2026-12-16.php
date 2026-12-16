/**
 * TJS Instagram link — 2026-12-16 (WPCode PHP snippet, location: Run Everywhere).
 * Owner: "Can you connect this website to the instagram page?" / "@TheJewelsStoreUae".
 * 1. Footer, Contact column: "Instagram" under "Chat on WhatsApp" (Elementor footer widget aedf69e, changed as it is printed).
 * 2. Contact page: a "Follow us on Instagram" button after the call buttons.
 * 3. Google: the page is listed as the store's own profile (sameAs on AIOSEO's Organization).
 * Plain links only: nothing is loaded from Instagram and no visitor data is sent to it. Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! defined( 'TJS_INSTAGRAM_URL' ) ) {
	define( 'TJS_INSTAGRAM_URL', 'https://www.instagram.com/thejewelsstoreuae/' );
}

add_filter( 'elementor/widget/render_content', function ( $html, $widget ) {
	if ( ! is_object( $widget ) || 'aedf69e' !== $widget->get_id() || false !== strpos( $html, 'instagram.com' ) ) {
		return $html;
	}
	$item = '<li><a href="' . esc_url( TJS_INSTAGRAM_URL ) . '" target="_blank" rel="noopener">Instagram</a></li>';
	return preg_replace( '#(<li><a href="https://wa\.me/[^>]*>[^<]*</a></li>)#', '$1' . $item, $html, 1 );
}, 20, 2 );

add_action( 'wp_footer', function () {
	if ( ! is_page( 'contact-us' ) ) {
		return;
	}
	?>
<script id="tjs-instagram-contact">
(function(){
	function add(){
		var row=document.querySelector('.tjs-contact-actions>div');
		if(!row)return false;
		if(row.querySelector('a[href*="instagram.com"]'))return true;
		var a=document.createElement('a');
		a.className='tjs-contact-secondary';a.href=<?php echo wp_json_encode( TJS_INSTAGRAM_URL ); ?>;a.target='_blank';a.rel='noopener';a.textContent='Follow us on Instagram';
		row.appendChild(a);return true;
	}
	if(!add()){var n=0,t=setInterval(function(){if(add()||++n>40)clearInterval(t);},150);}
})();
</script>
	<?php
}, 99 );

add_filter( 'aioseo_schema_output', function ( $graphs ) {
	if ( ! is_array( $graphs ) ) {
		return $graphs;
	}
	foreach ( $graphs as $i => $g ) {
		if ( is_array( $g ) && isset( $g['@type'] ) && in_array( 'Organization', (array) $g['@type'], true ) ) {
			$same = isset( $g['sameAs'] ) ? (array) $g['sameAs'] : array();
			$graphs[ $i ]['sameAs'] = array_values( array_unique( array_merge( $same, array( TJS_INSTAGRAM_URL ) ) ) );
		}
	}
	return $graphs;
}, 20 );
