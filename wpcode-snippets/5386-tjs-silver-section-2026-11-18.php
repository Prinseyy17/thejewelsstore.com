/**
 * TJS Silver Section — 2026-11-18 (WPCode PHP snippet, Run Everywhere). Owner: "Just have a Silver added" → set it up,
 * show it later. The Silver category (term 73) has sub-categories Silver Rings 225, Pendants 226, Earrings 227,
 * Bracelets 228, Necklaces 229.
 *
 * Menu links: WordPress 7.1 drops menu items that don't exist in the database, so the links must be real items in the
 * header menu (menu 48, "primary"): a top-level link to the Silver category (e.g. "SILVER ITEMS") and, optionally, a
 * "Silver" link inside SHOP → MATERIAL. This snippet then:
 *  - hides every menu item that points to the Silver category while no silver product is published;
 *  - once one is published, shows them and moves the top-level one (item 5387 "SILVER ITEMS") just before SHOP (item
 *    4639); the existing MATERIAL → Silver link (item 4623) stays where it is in the menu editor.
 * The published-silver count is cached for 10 minutes and cleared whenever a product is saved or changes status.
 * Admins can preview with ?tjs_silver_preview=1. Undo: deactivate this snippet (the menu items then show as placed).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_silver_has_products' ) ) {
	function tjs_silver_has_products() {
		/* 24 Dec 2026, owner: "There must be no more silver items". Silver shows only while a silver product is published. */
		if ( isset( $_GET['tjs_silver_preview'] ) && current_user_can( 'manage_options' ) ) {
			return true;
		}
		$count = get_transient( 'tjs_silver_count' );
		if ( false === $count ) {
			$q     = new WP_Query( array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( 73 ), 'include_children' => true ) ),
			) );
			$count = (int) $q->found_posts;
			set_transient( 'tjs_silver_count', $count, 10 * MINUTE_IN_SECONDS );
		}
		return (int) $count > 0;
	}
}

add_action( 'save_post_product', function () {
	delete_transient( 'tjs_silver_count' );
} );
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( $post && 'product' === $post->post_type && $new !== $old ) {
		delete_transient( 'tjs_silver_count' );
	}
}, 10, 3 );

add_filter( 'wp_nav_menu_objects', function ( $items ) {
	$is_silver = function ( $it ) {
		return 'product_cat' === $it->object && 73 === (int) $it->object_id;
	};
	$silver = array_filter( $items, $is_silver );
	if ( ! $silver ) {
		return $items;
	}
	if ( ! tjs_silver_has_products() ) {
		$drop = array();
		foreach ( $silver as $it ) {
			$drop[] = (int) $it->ID;
		}
		return array_values( array_filter( $items, function ( $it ) use ( $drop ) {
			return ! in_array( (int) $it->ID, $drop, true ) && ! in_array( (int) $it->menu_item_parent, $drop, true );
		} ) );
	}
	$top = null;
	$sub = null;
	foreach ( $silver as $it ) {
		if ( 0 === (int) $it->menu_item_parent && ! $top ) {
			$top = $it;
		}
		/* 2026-11-18: the MATERIAL → Silver link (item 4623) already exists between KT Gold and Pure Gold; it keeps its place. */
	}
	$top = null; /* 2026-11-23: the menu itself now orders NEW IN, SILVER ITEMS, GOLD ITEMS, SHOP; no reordering here. */
	$rest = array_values( array_filter( $items, function ( $it ) use ( $top, $sub ) {
		return $it !== $top && $it !== $sub;
	} ) );
	$out = array();
	foreach ( $rest as $it ) {
		if ( $top && 4639 === (int) $it->ID ) {
			$out[] = $top;
			$top   = null;
		}
		$out[] = $it;
		if ( $sub && 4624 === (int) $it->ID ) {
			$sub->menu_item_parent = $it->menu_item_parent;
			$out[]                 = $sub;
			$sub                   = null;
		}
	}
	if ( $top ) {
		$out[] = $top;
	}
	if ( $sub ) {
		$out[] = $sub;
	}
	return $out;
}, 20 );

/* 24 Dec 2026, owner: "There must be no more silver items". The silver products are drafts. While none is published: their
   pages and the silver categories lead to the shop, and public pages are printed without the silver wording. Nothing stored is
   changed: publish a silver product, purge the cache, and silver is back. */
if ( ! function_exists( 'tjs_no_silver' ) ) {
	function tjs_no_silver( $html ) {
		if ( ! is_string( $html ) || false === stripos( $html, 'silver' ) ) {
			return $html;
		}
		$and = '(?:&amp;|&\x230?38;|&)';
		$map = array(
			'#<article\b[^>]*>\s*<h3[^>]*>\s*Do you sell silver as well as gold\?.*?</article>#s' => '',
			'#<div\b[^>]*>\s*<h3[^>]*>\s*Sterling silver\s*</h3>\s*<p[^>]*>[^<]*</p>\s*</div>#' => '',
			'#, (<a\b[^>]*>diamond rings</a>) or <a\b[^>]*>silver rings</a>#'                  => ' or $1',
			'#\s*Silver can darken with time[^.<]*\.#'                                         => '',
			'#(gold) and sterling silver#i'                                                    => '$1',
			'#gold, sterling silver, diamonds#i'                                               => 'gold, diamonds',
			'#Explore gold(?:,| or) silver, stones#'                                           => 'Explore gold, stones',
			'#gold, silver and diamonds#'                                                      => 'gold and diamonds',
			'#Diamond, Gold (' . $and . ') Silver#'                                            => 'Diamond $1 Gold',
			'#Gold, Silver (' . $and . ') Diamond#'                                            => 'Gold $1 Diamond',
			'#Gold ' . $and . ' Silver#'                                                       => 'Gold',
			'#(?:, plus|,? and)(?: a)? gemstone (?:rings|pairs?|studs) in sterling silver#'      => '',
			'# and 925 sterling silver#'                                                       => '',
			'#gold, diamond and silver#'                                                       => 'gold and diamond',
			'#diamond, gold and silver#'                                                       => 'diamond and gold',
		);
		foreach ( $map as $find => $put ) {
			$new = preg_replace( $find, $put, $html );
			if ( is_string( $new ) ) {
				$html = $new;
			}
		}
		return $html;
	}
}

add_action( 'template_redirect', function () {
	if ( is_admin() || tjs_silver_has_products() ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	if ( is_product_category( array( 73, 225, 226, 227, 228, 229 ) ) || ( is_404() && preg_match( '#^/product/(?:925-)?silver-#', $path ) ) ) {
		wp_safe_redirect( home_url( '/shop/' ), 302 );
		exit;
	}
	ob_start( 'tjs_no_silver' );
}, 0 );

/* Descriptions AIOSEO writes to files such as /llms.txt, which are not printed through a page. */
add_filter( 'aioseo_description', function ( $text ) {
	return tjs_silver_has_products() ? $text : tjs_no_silver( $text );
}, 999 );
