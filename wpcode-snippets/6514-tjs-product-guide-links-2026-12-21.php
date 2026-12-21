<?php
/**
 * TJS product guide links (2026-12-21, owner: "Link the guides").
 *
 * Adds a short "Helpful guides" line at the end of each product's Description tab: three guides chosen from the
 * piece's categories plus a link to all guides (/blog/). Server-rendered, so Google can follow the links to the guides,
 * and the guides link back to the matching shop categories (edited in the posts themselves).
 * Products without a description get a small "Guides" tab instead. Undo: deactivate this snippet.
 */

if ( ! function_exists( 'tjs_product_guide_links_html' ) ) {
	function tjs_product_guide_links_html( $product_id ) {
		$slugs = array();
		$ids   = wc_get_product_term_ids( $product_id, 'product_cat' );
		foreach ( $ids as $id ) {
			foreach ( array_merge( array( $id ), get_ancestors( $id, 'product_cat', 'taxonomy' ) ) as $tid ) {
				$term = get_term( $tid, 'product_cat' );
				if ( $term && ! is_wp_error( $term ) ) {
					$slugs[ $term->slug ] = true;
				}
			}
		}
		$has = function ( $list ) use ( $slugs ) {
			foreach ( (array) $list as $s ) {
				if ( isset( $slugs[ $s ] ) ) {
					return true;
				}
			}
			return false;
		};

		$guides = array();
		$guides[] = $has( 'rings' ) || $has( 'silver-rings' )
			? array( '/find-your-ring-size-at-home/', 'Find your ring size at home' )
			: array( '/caring-for-diamond-jewellery/', 'Caring for diamond jewellery' );
		$guides[] = $has( array( 'diamonds', 'diamond-shapes', 'diamond-rings', 'diamond-earrings', 'diamond-pendants', 'diamond-bracelets', 'engagement-rings', 'solitaire-rings' ) )
			? array( '/4cs-of-diamonds-explained/', 'The 4Cs of diamonds explained' )
			: array( '/yellow-white-or-rose-gold/', 'Yellow, white or rose gold?' );
		$guides[] = $has( array( 'silver', '22k-gold' ) )
			? array( '/guide-to-gifting-fine-jewellery/', 'A guide to gifting fine jewellery' )
			: array( '/18k-14k-9k-gold-guide/', '18K, 14K or 9K gold?' );

		$blog  = (int) get_option( 'page_for_posts' );
		$all   = $blog ? get_permalink( $blog ) : home_url( '/blog/' );
		$links = array();
		foreach ( $guides as $g ) {
			$links[] = '<a href="' . esc_url( home_url( $g[0] ) ) . '">' . esc_html( $g[1] ) . '</a>';
		}
		return '<p class="tjs-guide-links"><strong>Helpful guides:</strong> ' . implode( ' · ', $links )
			. ' · <a href="' . esc_url( $all ) . '">All jewellery guides</a></p>';
	}
}

add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	if ( ! is_product() ) {
		return $tabs;
	}
	$product_id = get_queried_object_id();
	if ( isset( $tabs['description']['callback'] ) && is_callable( $tabs['description']['callback'] ) ) {
		$orig = $tabs['description']['callback'];
		$tabs['description']['callback'] = function ( $key = '', $tab = array() ) use ( $orig, $product_id ) {
			call_user_func( $orig, $key, $tab );
			echo tjs_product_guide_links_html( $product_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		};
	} else {
		$tabs['tjs_guides'] = array(
			'title'    => 'Guides',
			'priority' => 60,
			'callback' => function () use ( $product_id ) {
				echo tjs_product_guide_links_html( $product_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
			},
		);
	}
	return $tabs;
}, 98 );

add_action( 'wp_head', function () {
	if ( ! is_product() ) {
		return;
	}
	echo '<style id="tjs-guide-links">.tjs-guide-links{margin:18px 0 0;padding-top:14px;border-top:1px solid rgba(0,0,0,.08);font-size:14px;line-height:1.7}'
		. '.tjs-guide-links strong{font-weight:600;margin-right:4px}.tjs-guide-links a{text-decoration:underline;text-underline-offset:3px}</style>';
}, 99 );
