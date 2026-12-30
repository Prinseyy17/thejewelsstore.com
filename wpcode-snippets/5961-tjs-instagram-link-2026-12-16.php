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

/* 30 Dec 2026 (owner: "Add Instagram here please"): Instagram beside the share icons on product pages. Instagram has no share address for websites, so it opens the store's page. */
add_filter( 'elementor/widget/render_content', function ( $html, $widget ) {
	if ( ! is_object( $widget ) || 'rtsb-social-share' !== $widget->get_name() || false !== strpos( $html, 'instagram.com' ) || false === ( $p = strrpos( $html, '</ul>' ) ) ) {
		return $html;
	}
	$item = '<li class="rtsb-share-item"><a class="rtsb-share-btn instagram" href="' . esc_url( TJS_INSTAGRAM_URL ) . '" target="_blank" rel="nofollow noopener noreferrer" title="Follow us on Instagram" aria-label="Follow us on Instagram"><span class="rtsb-share-icon-label"><span class="rtsb-share-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M7.5 1.5h9a6 6 0 0 1 6 6v9a6 6 0 0 1-6 6h-9a6 6 0 0 1-6-6v-9a6 6 0 0 1 6-6zm0 2.2a3.8 3.8 0 0 0-3.8 3.8v9a3.8 3.8 0 0 0 3.8 3.8h9a3.8 3.8 0 0 0 3.8-3.8v-9a3.8 3.8 0 0 0-3.8-3.8zM12 6.7a5.3 5.3 0 1 1 0 10.6 5.3 5.3 0 0 1 0-10.6zm0 2.2a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2zm5.6-3.8a1.3 1.3 0 1 1 0 2.6 1.3 1.3 0 0 1 0-2.6z"/></svg></span></span></a></li>';
	return substr( $html, 0, $p ) . $item . substr( $html, $p );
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
