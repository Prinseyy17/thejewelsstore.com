<?php
/*
 * TJS footer link to the Jewellery Guides — 2026-12-21 (owner: "Link the Blog from the site"). Run Everywhere.
 * The footer is Elementor template 3019; its HELP column is a text widget (5d91b55) with a list FAQs / Returns & Repairs /
 * Terms & Conditions / Privacy Policy. This adds "Jewellery Guides" (the Blog page) right after FAQs when the footer is
 * printed, without editing the Elementor design. If the FAQs line is ever changed, nothing is added.
 * Undo: deactivate this snippet.
 */
if ( ! function_exists( 'tjs_footer_guides_link' ) ) {
	function tjs_footer_guides_link( $html ) {
		if ( ! is_string( $html ) || false === strpos( $html, 'tjs-footer-links' ) || false !== strpos( $html, 'tjs-guides-link' ) ) {
			return $html;
		}
		$faq  = '<li><a href="' . esc_url( home_url( '/faqs/' ) ) . '">FAQs</a></li>';
		$blog = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '';
		if ( ! $blog || false === strpos( $html, $faq ) ) {
			return $html;
		}
		return str_replace( $faq, $faq . '<li class="tjs-guides-link"><a href="' . esc_url( $blog ) . '">Jewellery Guides</a></li>', $html );
	}
}
add_filter( 'elementor/frontend/the_content', 'tjs_footer_guides_link', 20 );
add_filter( 'elementor/widget/render_content', function ( $content, $widget ) {
	return ( is_object( $widget ) && method_exists( $widget, 'get_id' ) && '5d91b55' === $widget->get_id() ) ? tjs_footer_guides_link( $content ) : $content;
}, 20, 2 );
