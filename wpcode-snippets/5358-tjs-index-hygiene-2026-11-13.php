/**
 * TJS Index Hygiene — 2026-11-13 (WPCode PHP snippet, Run Everywhere). From the 13 Nov site crawl.
 * 1) Redirects two broken internal links found on blog pages:
 *    /product-category/sets/ -> /product-category/combos/ (the Sets category's real address) and /author/ -> /blog/.
 * 2) Tells search engines not to index pages that should never rank: cart (3558), checkout (3555), wishlist (14),
 *    the theme's leftover /brands/ demo page (1882), empty product categories and date archives. Uses an
 *    X-Robots-Tag header (always honoured) plus AIOSEO's robots meta, and drops the four pages from AIOSEO's sitemap.
 * Undo: deactivate this snippet.
 */
if ( ! function_exists( 'tjs_index_hygiene_noindex' ) ) {
	function tjs_index_hygiene_noindex() {
		if ( is_admin() ) {
			return false;
		}
		if ( is_page( array( 3558, 3555, 14, 1882 ) ) || is_date() ) {
			return true;
		}
		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$term = get_queried_object();
			if ( $term && ! is_wp_error( $term ) && 0 === (int) $term->count ) {
				return true;
			}
		}
		return false;
	}
}

add_action( 'template_redirect', function () {
	if ( is_404() ) {
		$path = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
		$map  = array(
			'/product-category/sets/' => '/product-category/combos/',
			'/author/'                => '/blog/',
			'/shop-our-instagram/'    => '/shop/', /* 24 Dec 2026: page taken off at the owner's request */
			/* 18 Nov: product 5128 (JOB-4047) trashed at the owner's request; its address goes to 4860 (JOB-3828; was 5125 until that was trashed on 10 Dec). */
			'/product/18k-white-gold-2-02ct-radiant-cut-and-pear-diamond-three-stone-ring/' => '/product/18k-white-gold-radiant-pear-diamond-three-stone-ring/',
			/* 18 Nov: 5226 (JOB-4392), 5224 (JOB-4417) and 5105 (JOB-4103) trashed at the owner's request (photos on dark stands). */
			'/product/18k-white-gold-blue-pear-stone-ring-earrings-and-pendant-set/' => '/product-category/combos/',
			'/product/18k-white-gold-red-oval-stone-ring-earrings-and-pendant-set/' => '/product-category/combos/',
			'/product/18k-rose-gold-0-62ct-diamond-drop-earrings-job-4103/' => '/product-category/earrings/drop-earrings/',
		);
		if ( isset( $map[ $path ] ) ) {
			wp_safe_redirect( home_url( $map[ $path ] ), 301 );
			exit;
		}
	}
	if ( tjs_index_hygiene_noindex() && ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
}, 1 );

add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	if ( is_array( $attributes ) && tjs_index_hygiene_noindex() ) {
		unset( $attributes['index'] );
		$attributes['noindex'] = 'noindex';
	}
	return $attributes;
} );

add_filter( 'aioseo_sitemap_exclude_posts', function ( $ids ) {
	return array_values( array_unique( array_merge( (array) $ids, array( 3558, 3555, 14, 1882 ) ) ) );
} );

/* 3) Blog posts (13 Nov): the theme prints the post title as <h2 class="entry-title">, so posts had no main heading.
      Output it as <h1> with the same classes (computed styles are identical: Philosopher 40px/26px). */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'post' ) ) {
		return;
	}
	ob_start( function ( $html ) {
		if ( preg_match( '#<h1[\s>]#i', $html ) ) {
			return $html;
		}
		return preg_replace( '#<h2(\s+class="entry-title[^"]*"[^>]*)>(.*?)</h2>#s', '<h1$1>$2</h1>', $html, 1 );
	} );
}, 5 );

/* 4) Author address (17 Nov, owner approved). The only author's public address, /author/[owner-gmail-derived-slug]/, was built
      from a Gmail address and was also listed by the public REST user list and reached via ?author=1. The author slug
      was changed once to "the-jewels-store" (REST, as admin). Author archives and ?author=N lookups now 301 to /blog/
      (on a one-author blog the archive only duplicates it), author links point to /blog/, and the REST user list is
      hidden from logged-out visitors (the admin and Elementor still see it). */
add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/blog/' ), 301 );
		exit;
	}
}, 0 );
add_filter( 'author_link', function () {
	return home_url( '/blog/' );
} );
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

