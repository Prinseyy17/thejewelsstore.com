/**
 * TJS Homepage Layout, server-rendered — 2026-11-17 (WPCode PHP snippet, Run Everywhere; acts on the front page only).
 * Snippet 4891 (applyLayout + finalizeReferenceLayout) rearranged the homepage AFTER it had rendered: it inserted the
 * "Made for your style." For Her / For Him section after the hero, moved the categories section (3aa0346) and New In
 * (3028e62) up under it, and renamed "Top Categories" to "Find your piece." Meanwhile section 7384249 (still near the top
 * until the reorder) grew by ~700 px when its content initialised. Together: desktop layout shift ~0.11.
 * This prints that final arrangement from the start, with the same markup, links and (final) card images; 4891 sees
 * .tjs-gender-edit and only re-appends the sections in the order they already have.
 * Also gives the theme's header spacer its final homepage height from the first paint (the theme script sets the same
 * height = header height after load; its inline style still wins).
 * ?tjs_nohome=1 skips all of this (testing). Undo: deactivate this snippet.
 */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_front_page() || isset( $_GET['tjs_nohome'] ) || isset( $_GET['elementor-preview'] ) || is_customize_preview() ) {
		return;
	}
	ob_start( function ( $html ) {
		if ( false !== strpos( $html, 'class="tjs-gender-edit"' ) ) {
			return $html;
		}
		// Start offsets of the page's top-level Elementor containers.
		$starts = array();
		if ( preg_match_all( '#<div class="elementor-element elementor-element-([0-9a-f]+)[^"]*\be-parent\b[^"]*"#', $html, $mm, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $mm[1] as $k => $id ) {
				$starts[ $id[0] ] = $mm[0][ $k ][1];
			}
		}
		$order = array_map( 'strval', array_keys( $starts ) ); /* PHP turns all-digit keys such as "7384249" into integers */
		$need  = array( 'd8149df', '7384249', '3028e62', '3aa0346', '9795e41' );
		$pos   = array();
		foreach ( $need as $id ) {
			$i = array_search( $id, $order, true );
			if ( false === $i ) {
				return $html;
			}
			$pos[ $id ] = $i;
		}
		// Only act on the exact layout 4891 expects: hero, 7384249, New In, categories, 9795e41 as consecutive siblings.
		if ( $pos['7384249'] !== $pos['d8149df'] + 1 || $pos['3028e62'] !== $pos['7384249'] + 1 || $pos['3aa0346'] !== $pos['3028e62'] + 1 || $pos['9795e41'] !== $pos['3aa0346'] + 1 ) {
			return $html;
		}
		$s7384 = substr( $html, $starts['7384249'], $starts['3028e62'] - $starts['7384249'] );
		$s3028 = substr( $html, $starts['3028e62'], $starts['3aa0346'] - $starts['3028e62'] );
		$s3aa  = substr( $html, $starts['3aa0346'], $starts['9795e41'] - $starts['3aa0346'] );
		$link  = function ( $label, $fallback ) use ( $html ) {
			$m = stripos( $html, '<header id="masthead"' );
			$e = strpos( $html, '</header><!-- #masthead -->' );
			$head = ( false !== $m && false !== $e ) ? substr( $html, $m, $e - $m ) : '';
			return preg_match( '#<a href="([^"]+)"[^>]*>\s*' . preg_quote( $label, '#' ) . '\s*<#', $head, $lm ) ? $lm[1] : $fallback;
		};
		$women  = $link( 'WOMEN', '#' );
		$men    = $link( 'MEN', '#' );
		$gender = '<section class="tjs-gender-edit"><p class="tjs-section-kicker">Choose your edit</p><h2>Made for your style.</h2>'
			. '<div class="tjs-gender-grid">'
			. '<a class="tjs-gender-card" href="' . esc_url( $women ) . '" style="background-image: url(&quot;https://thejewelsstore.com/wp-content/uploads/2026/01/necklace-category.png&quot;) !important;"><span class="tjs-gender-copy"><small>Rings · Necklaces · Earrings</small><strong>For Her</strong><em>Shop Women →</em></span></a>'
			. '<a class="tjs-gender-card" href="' . esc_url( $men ) . '" style="background-image: url(&quot;https://thejewelsstore.com/wp-content/uploads/2026/08/mens-collection-jacob-vega-unsplash.jpg&quot;) !important;"><span class="tjs-gender-copy"><small>Chains · Bracelets · Pendants</small><strong>For Him</strong><em>Shop Men →</em></span></a>'
			. '</div></section>';
		// Same heading text 4891 sets.
		$s3aa = preg_replace( '#(data-id="cd1368b"[\s\S]*?<h2\b[^>]*>)[^<]*(</h2>)#', '$1Find your piece.$2', $s3aa, 1 );
		$html = substr_replace( $html, $gender . $s3aa . $s3028 . $s7384, $starts['7384249'], $starts['9795e41'] - $starts['7384249'] );
		return $html;
	} );
}, 6 );

add_action( 'wp_head', function () {
	if ( ! is_front_page() || isset( $_GET['tjs_nohome'] ) ) {
		return;
	}
	echo '<style id="tjs-home-header-space">'
		. '@media (min-width:768px) and (max-width:991px){html body.home .fixed-header-space{height:72px}}'
		. '@media (min-width:992px){html body.home .fixed-header-space{height:74px}}'
		. '</style>' . "\n";
}, 99 );
