/**
 * TJS Category Search Titles — 2026-11-12 (WPCode PHP snippet, Run Everywhere).
 * All in One SEO Lite has no per-category title or description, so the 12 main product categories get theirs here,
 * via AIOSEO's own filters (page <title>, meta description, Open Graph and Twitter tags).
 * Wording approved by the owner on 12 Nov 2026 ("Jewellery" in search results; page text stays "jewelry").
 * Undo: deactivate this snippet (categories fall back to "Category - The Jewels Store").
 */
if ( ! function_exists( 'tjs_category_seo_map' ) ) {
	function tjs_category_seo_map() {
		return array(
			43  => array( 'Diamond, Gold & Silver Rings in Dubai, UAE | The Jewels Store', 'Diamond rings in 9K to 18K gold and gemstone rings in sterling silver: engagement, solitaire, halo and coloured-stone styles. Free UAE delivery, 14-day returns.' ),
			88  => array( 'Diamond Rings in Dubai, UAE | The Jewels Store', 'Diamond rings in 9K to 18K gold, including lab-grown stones, many with certificate numbers listed. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			84  => array( 'Diamond Engagement Rings in Dubai, UAE | The Jewels Store', 'Diamond engagement rings in 14K and 18K gold: solitaire, halo and three-stone styles, many with certificate numbers listed. Free UAE delivery, 14-day returns.' ),
			85  => array( 'Diamond Solitaire Rings in Dubai, UAE | The Jewels Store', 'Single-stone diamond rings in marquise, emerald, oval and round cuts, set in 14K and 18K gold. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			158 => array( 'Lab-Grown Diamond Jewellery in Dubai, UAE | The Jewels Store', 'Lab-grown diamond rings, earrings and pendants in 9K and 18K gold, many with certificate numbers listed. Free UAE delivery and 14-day returns.' ),
			35  => array( 'Diamond, Gold & Silver Earrings in Dubai, UAE | The Jewels Store', 'Diamond studs, drops, hoops and halo earrings in 9K to 18K gold, plus gemstone pairs in sterling silver. Free UAE delivery and 14-day returns.' ),
			94  => array( 'Diamond Earrings in Dubai, UAE | The Jewels Store', 'Diamond studs, drops and halo earrings in 9K to 18K gold, including lab-grown pairs. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			90  => array( 'Gold & Silver Stud Earrings in Dubai, UAE | The Jewels Store', 'Diamond stud earrings in 18K gold in round, emerald, cushion and pear cuts, plus gemstone studs in sterling silver. Free UAE delivery and 14-day returns.' ),
			52  => array( 'Diamond & Gold Pendants in Dubai, UAE | The Jewels Store', 'Diamond and coloured-stone pendants in 9K to 18K gold, from solitaires to statement designs. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			32  => array( 'Diamond & Gold Bracelets in Dubai, UAE | The Jewels Store', 'Diamond tennis bracelets, cuffs and gold bangles in 14K to 22K gold. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			141 => array( '18K Gold Jewellery in Dubai, UAE | The Jewels Store', '18K gold rings, earrings, pendants and bracelets set with diamonds and coloured stones. Free UAE delivery, 14-day returns and Tabby instalments.' ),
			83  => array( 'Diamond Jewellery Gifts in Dubai, UAE | The Jewels Store', 'Diamond and gold jewellery gifts for birthdays, anniversaries and proposals. Free UAE delivery, 14-day returns and Tabby instalments.' ),
		);
	}
	function tjs_category_seo_current() {
		if ( is_admin() || ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
			return null;
		}
		$map = tjs_category_seo_map();
		$id  = (int) get_queried_object_id();
		return isset( $map[ $id ] ) ? $map[ $id ] : null;
	}
}

add_filter( 'aioseo_title', function ( $title ) {
	$seo = tjs_category_seo_current();
	if ( ! $seo ) {
		return $title;
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? $seo[0] . ' – Page ' . $paged : $seo[0];
}, 20 );

add_filter( 'aioseo_description', function ( $description ) {
	$seo = tjs_category_seo_current();
	return $seo ? $seo[1] : $description;
}, 20 );

add_filter( 'aioseo_facebook_tags', function ( $tags ) {
	$seo = tjs_category_seo_current();
	if ( $seo && is_array( $tags ) ) {
		$tags['og:title']       = $seo[0];
		$tags['og:description'] = $seo[1];
	}
	return $tags;
}, 20 );

add_filter( 'aioseo_twitter_tags', function ( $tags ) {
	$seo = tjs_category_seo_current();
	if ( $seo && is_array( $tags ) ) {
		$tags['twitter:title']       = $seo[0];
		$tags['twitter:description'] = $seo[1];
	}
	return $tags;
}, 20 );
