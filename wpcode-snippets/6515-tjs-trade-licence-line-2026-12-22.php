/**
 * TJS Trade licence line (2026-12-22)
 *
 * Shows the operating company and its Dubai trade licence number:
 *  1. Footer copyright line (Elementor text widget 48979ca).
 *  2. Contact page "Location" info box (widget 1998afa), under the address.
 * Licence: RAYD TRADING L.L.C, Dubai DET licence no. 659500 (valid to 28 Sep 2027).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'elementor/widget/render_content', function ( $content, $widget ) {
	$id = $widget->get_id();
	if ( '48979ca' === $id && false === strpos( $content, '659500' ) ) {
		$content = preg_replace(
			'/Copyright\s*©\s*(\d{4})\s*Rayd Trading LLC/u',
			'Copyright © $1 RAYD TRADING L.L.C · Dubai trade licence no. 659500',
			$content,
			1
		);
	}
	if ( '1998afa' === $id && false === strpos( $content, '659500' ) ) {
		$content = preg_replace(
			'#(Gold Souq, Al Ras, Deira, Dubai, UAE)</p>#',
			'$1</p><p class="tjs-licence-line" style="margin-top:6px;font-size:.9em;opacity:.85">Operated by RAYD TRADING L.L.C<br>Dubai trade licence no. 659500</p>',
			$content,
			1
		);
	}
	return $content;
}, 20, 2 );
