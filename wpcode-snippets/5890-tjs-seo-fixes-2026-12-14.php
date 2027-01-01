/**
 * TJS SEO fixes — 2026-12-14 (WPCode PHP snippet, Run Everywhere). Owner: "FIX SEO's please".
 * Found by a Googlebot crawl of all 202 sitemap URLs on 14 Dec:
 *  1. 3 pages and 44 product categories had no meta description; categories also had no Open Graph tags (AIOSEO Lite outputs none for terms).
 *  2. Duplicate titles: the 22K Gold page and the 22K Gold category; blog categories vs product categories (Diamonds, Necklaces).
 *  3. Blog category archives (/category/...) are thin pages with no h1 or description; two noindexed product categories were in the sitemap.
 *  4. /blog/ and /payment-methods/ had no h1.
 *  5. Long titles (product name + " - The Jewels Store" over 60 characters) and descriptions over 160 characters get cut in search results.
 * 5355 (12 main categories, owner-approved wording) is unchanged; this only covers what 5355 does not.
 * Undo: deactivate this snippet.
 */
if ( ! function_exists( 'tjs_seo14_term_map' ) ) {
	function tjs_seo14_term_map() {
		$t = ' Free UAE delivery.';
		return array(
			145 => array( '22K Gold Rings & Bangles | The Jewels Store', 'Pieces made in 22K gold, set with diamonds and coloured stones.' . $t ),
			153 => array( 'Baguette Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants set with baguette-cut diamonds in gold.' . $t ),
			101 => array( 'Gold & Diamond Bangles in Dubai, UAE | The Jewels Store', 'Gold bangles in 18K and 22K gold, plain, engraved or set with diamonds and coloured stones.' . $t ),
			278 => array( 'Three-Stone Diamond Rings in Gold | The Jewels Store', 'Three-stone diamond rings in 18K gold, with a centre diamond and a matching stone on each side.' . $t ),
			279 => array( 'Statement & Cocktail Rings in Gold | The Jewels Store', 'Cocktail, cluster and statement rings in 18K and 22K gold, with diamonds and gemstones.' . $t ),
			277 => array( 'Wedding Bands in Gold & Diamond, Dubai | The Jewels Store', 'Diamond eternity bands and gold wedding bands in 18K gold.' . $t ),
			160 => array( 'Gold Brooches | The Jewels Store', 'Fine jewellery brooches and decorative pins in gold.' . $t ),
			106 => array( 'Gemstone Bracelets in Gold | The Jewels Store', 'Gold bracelets set with coloured gemstones and diamonds.' . $t ),
			95  => array( 'Gemstone Earrings in Gold & Silver | The Jewels Store', 'Coloured gemstone earrings in gold and 925 sterling silver, from studs to drops.' . $t ),
			100 => array( 'Gemstone Pendants in Gold | The Jewels Store', 'Gold pendants set with coloured gemstones and diamonds.' . $t ),
			89  => array( 'Gemstone Rings in Gold & Silver | The Jewels Store', 'Coloured gemstone rings in gold and 925 sterling silver: halo, solitaire, bypass and cocktail styles.' . $t ),
			152 => array( 'Cushion-Cut Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants with cushion-cut diamonds, set in gold.' . $t ),
			105 => array( 'Diamond Bracelets in Gold | The Jewels Store', 'Diamond tennis, statement and cuff bracelets in gold.' . $t ),
			108 => array( 'Diamond Necklaces in Gold | The Jewels Store', 'Diamond necklaces in gold, from fine chains to statement designs.' . $t ),
			99  => array( 'Diamond Pendants in Gold | The Jewels Store', 'Diamond pendants in gold: solitaires, halos, hearts and statement designs.' . $t ),
			34  => array( 'Diamond Rings, Earrings & Pendants, Dubai | The Jewels Store', 'Diamond rings, earrings, pendants and bracelets in gold, in round, oval, pear, emerald and more cuts.' . $t ),
			92  => array( 'Drop Earrings in Gold & Silver | The Jewels Store', 'Diamond and gemstone drop earrings in gold and 925 sterling silver.' . $t ),
			150 => array( 'Emerald-Cut Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants with emerald-cut diamonds, set in gold.' . $t ),
			38  => array( 'Fashion Jewellery | The Jewels Store', 'Statement fashion jewellery from The Jewels Store in the UAE.' . $t ),
			87  => array( 'Diamond Halo Rings in Gold | The Jewels Store', 'Halo rings with a centre stone framed by diamonds, set in gold.' . $t ),
			77  => array( 'Heart Jewellery in Gold | The Jewels Store', 'Heart-shaped rings, earrings and pendants in gold with diamonds.' . $t ),
			97  => array( 'Heart Pendants in Gold | The Jewels Store', 'Heart pendants in gold set with diamonds, a classic gift.' . $t ),
			154 => array( 'Heart-Cut Diamond Jewellery | The Jewels Store', 'Jewellery set with heart-cut diamonds in gold.' . $t ),
			80  => array( 'Hip-Hop Jewellery in Gold | The Jewels Store', 'Bold hip-hop jewellery in gold with diamonds.' . $t ),
			91  => array( 'Hoop Earrings in Gold | The Jewels Store', 'Gold hoop earrings, some set with diamonds.' . $t ),
			41  => array( 'Investment Gold Jewellery | The Jewels Store', 'Investment gold jewellery from The Jewels Store in the UAE.' . $t ),
			71  => array( 'Karat Gold Jewellery in Dubai | The Jewels Store', 'Karat gold jewellery in 9K to 22K yellow, white and rose gold.' . $t ),
			156 => array( 'Kite-Cut Diamond Jewellery | The Jewels Store', 'Jewellery set with kite-cut diamonds in gold.' . $t ),
			148 => array( 'Marquise Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants with marquise-cut diamonds, set in gold.' . $t ),
			112 => array( "Men's Gold Pendants | The Jewels Store", "Men's pendants in gold, some set with diamonds." . $t ),
			157 => array( 'Mixed-Cut Diamond Jewellery | The Jewels Store', 'Jewellery combining diamonds of different cuts, set in gold.' . $t ),
			159 => array( 'Natural Diamond Jewellery | The Jewels Store', 'Jewellery set with natural, earth-mined diamonds in gold.' . $t ),
			147 => array( 'Oval Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants with oval diamonds, set in gold.' . $t ),
			149 => array( 'Pear Diamond Jewellery | The Jewels Store', 'Rings, earrings and pendants with pear-shaped diamonds, set in gold.' . $t ),
			76  => array( 'Pearl Jewellery in Gold | The Jewels Store', 'Pearl and mother-of-pearl jewellery in gold, some set with diamonds.' . $t ),
			110 => array( 'Pendant Necklaces in Gold | The Jewels Store', 'Gold pendant necklaces set with diamonds.' . $t ),
			86  => array( 'Promise Rings in Gold | The Jewels Store', 'Promise rings in gold with diamonds.' . $t ),
			151 => array( 'Radiant-Cut Diamond Jewellery | The Jewels Store', 'Jewellery set with radiant-cut diamonds in gold.' . $t ),
			146 => array( 'Round Diamond Jewellery | The Jewels Store', 'Rings, earrings, pendants and bracelets with round brilliant diamonds, set in gold.' . $t ),
			123 => array( 'Jewellery Sets in Gold | The Jewels Store', 'Matching jewellery sets in gold with diamonds: earrings, rings and pendants together.' . $t ),
			227 => array( 'Sterling Silver Earrings | The Jewels Store', 'Gemstone stud and drop earrings in 925 sterling silver.' . $t ),
			225 => array( 'Sterling Silver Rings | The Jewels Store', 'Gemstone rings in 925 sterling silver: halo, bypass, three-stone and eternity styles.' . $t ),
			79  => array( 'Tennis Jewellery in Gold | The Jewels Store', 'Diamond tennis bracelets and necklaces in gold.' . $t ),
			102 => array( 'Diamond Tennis Bracelets | The Jewels Store', 'Diamond tennis bracelets in gold, set with a continuous line of diamonds.' . $t ),
			161 => array( 'Trillion-Cut Diamond Jewellery | The Jewels Store', 'Jewellery set with trillion-cut diamonds in gold.' . $t ),
			/* Added 24 Dec: design types. */
			323 => array( 'Bypass & Wave Diamond Rings | The Jewels Store', 'Diamond rings in gold with bands that sweep, curve or wrap around the centre stone.' . $t ),
			324 => array( 'Floral Gold & Diamond Rings | The Jewels Store', 'Gold rings shaped like flowers, petals and leaves, most set with diamonds.' . $t ),
			325 => array( 'Pavé Diamond Rings in Gold | The Jewels Store', 'Gold rings with rows of small diamonds or gemstones along the band or design.' . $t ),
			326 => array( 'Diamond Eternity Bands in Gold | The Jewels Store', 'Gold bands set with a row of diamonds, all the way around or across the front.' . $t ),
			327 => array( 'Half-Eternity Diamond Bands | The Jewels Store', 'Gold bands with a row of diamonds across the front.' . $t ),
			328 => array( 'Diamond Bands in Gold | The Jewels Store', 'Gold bands set with diamonds, to wear alone or stacked.' . $t ),
			329 => array( 'Diamond Solitaire Pendants in Gold | The Jewels Store', 'Pendants with one diamond, set in gold.' . $t ),
			330 => array( 'Floral Diamond Pendants in Gold | The Jewels Store', 'Flower and clover pendants with diamonds and gemstones, set in gold.' . $t ),
			331 => array( 'Heart & Symbol Pendants in Gold | The Jewels Store', 'Heart, ribbon, infinity, Africa and teddy bear pendants in gold with diamonds.' . $t ),
			332 => array( 'Diamond Tennis Necklaces in Gold | The Jewels Store', 'Necklaces with an unbroken line of diamonds, set in gold.' . $t ),
			333 => array( 'Infinity Necklaces in Gold | The Jewels Store', 'Gold necklaces with a diamond infinity symbol.' . $t ),
			334 => array( 'Gold Cuff Bracelets | The Jewels Store', 'Open gold cuffs set with diamonds and gemstones.' . $t ),
			335 => array( 'Multi-Row Diamond Bracelets | The Jewels Store', 'Wide bracelets with several rows of diamonds, set in gold.' . $t ),
			336 => array( '22K Gold Bangles in the UAE | The Jewels Store', 'Bangles in 22K gold: textured, engraved or set with stones.' . $t ),
			337 => array( 'Gold Cuff Bangles | The Jewels Store', 'Open cuff bangles in 18K gold with diamonds, gemstones or mother-of-pearl.' . $t ),
			/* Added 16 Dec. */
			144 => array( "14K Gold Jewellery in Dubai, UAE | The Jewels Store", "Rings, earrings and pendants in 14K yellow and white gold, set with diamonds, sapphires and rubies." . $t ),
			155 => array( "Asscher-Cut Diamond Jewellery | The Jewels Store", "Jewellery set with square, step-cut Asscher diamonds in gold." . $t ),
			37  => array( "Gold Jewellery in Dubai, UAE | The Jewels Store", "Fine jewellery in yellow, white and rose gold, from 9K to 22K: rings, earrings, pendants, bracelets and necklaces." . $t ),
			93  => array( "Halo Earrings in Gold | The Jewels Store", "Gold halo earrings with coloured centre stones framed by diamonds." . $t ),
			98  => array( "Halo Pendants in Gold | The Jewels Store", "Gold halo pendants with coloured centre stones framed by diamonds." . $t ),
			39  => array( "Gold & Diamond Necklaces in Dubai, UAE | The Jewels Store", "Diamond necklaces in white and yellow gold, from a fine pendant necklace to a marquise tennis necklace." . $t ),
			73  => array( "Sterling Silver Jewellery in Dubai, UAE | The Jewels Store", "Sterling silver rings and earrings set with coloured gemstones, priced online." . $t ),
			74  => array( "Men's Gold Jewellery in the UAE | The Jewels Store", "Men's gold and diamond jewellery for everyday wear and gifts." . $t ),
			344 => array( 'Gifts for Her in Gold & Diamonds | The Jewels Store', 'Hearts, flowers, studs and pendants in gold with lab-grown diamonds, chosen as gifts for her. Certified, made to order in Dubai.' . $t ),
			345 => array( 'Gifts for Him in Gold | The Jewels Store', 'Signet rings, bands, bracelets and more in gold, chosen as gifts for him. Certified, made to order in Dubai.' . $t ),
			139 => array( "Women's Gold & Diamond Jewellery | The Jewels Store", "Women's rings, earrings, pendants, bracelets and necklaces in gold, with diamonds and gemstones." . $t ),
			81  => array( "New Jewellery Arrivals in the UAE | The Jewels Store", "The latest gold, diamond and silver pieces: new rings, earrings, pendants, bracelets and necklaces." . $t ),
		);
	}
	function tjs_seo14_page_map() {
		return array(
			5660 => array( 'Bespoke Jewellery in Dubai, UAE | The Jewels Store', 'Tell us about the piece you have in mind: a new design, a change to one of ours, or a remake of jewellery you own. We reply to talk through design and price.' ),
			2076 => array( 'Payment Methods | The Jewels Store UAE', 'Pay by credit or debit card through our secure checkout, or by bank transfer. Prices can be viewed in AED or USD.' ),
			326  => array( 'About Us | Custom Jewellery Dubai | The Jewels Store', 'From our home in Dubai we curate and create gold and sterling silver jewellery, with personal help on styling, gifting, sizing and custom designs.' ),
			6724 => array( 'Loose IGI Certified Diamonds in Dubai | The Jewels Store', 'Loose lab-grown diamonds with IGI reports: round, oval, pear, emerald and more, from 1.10 to 2.02 ct. Ask for a price, or have one set in gold.' ),
			6682 => array( 'Buy Gold in Dubai: PAMP, RG & Rizan | The Jewels Store', 'Buy or sell PAMP, RG Refinery and Rizan gold bullion in Dubai. Choose a size and ask on WhatsApp for a price based on the day\'s gold rate. Visits by appointment in Deira.' ),
			5669 => array( '22K Gold Jewellery in Dubai, UAE | The Jewels Store', 'Our 22K yellow gold rings and bangles, each priced on request: 91.6% gold for a richer yellow. Free UAE delivery.' ),
			2065 => array( 'Returns & Repairs Policy | The Jewels Store UAE', 'All sales are final. How we repair or re-purpose your piece after payment, and what to do if a piece arrives faulty.' ),
			5671 => function_exists( 'tjs_xm_on' ) && tjs_xm_on() ? array( tjs_xm_words()['seo'], tjs_xm_words()['desc'] ) : ( function_exists( 'tjs_vl_on' ) && tjs_vl_on() ? array( tjs_vl_words()['seo'], tjs_vl_words()['desc'] ) : array( 'Holiday Jewellery Specials in the UAE | The Jewels Store', 'Special prices on chosen pieces for Christmas and New Year, Ramadan and Eid, and UAE National Day. Free delivery across the UAE.' ) ),
			5670 => array( 'Jewellery Offers in the UAE | The Jewels Store', 'Selected diamond, gold and silver jewellery at special prices for a limited time. Free delivery across the UAE.' ),
		);
	}
	/* The two empty parent product categories (Diamond Shapes, Diamond Origin): already noindex, now also out of the sitemap.
	   Blog categories are not listed here: excluding a term also drops its posts from AIOSEO's sitemap. */
	function tjs_seo14_hidden_terms() {
		return array( 142, 143 );
	}
	function tjs_seo14_current() {
		if ( is_admin() ) {
			return null;
		}
		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$term = get_queried_object();
			$map  = tjs_seo14_term_map();
			return ( $term && isset( $map[ $term->term_id ] ) ) ? $map[ $term->term_id ] : null;
		}
		if ( is_page() ) {
			$map = tjs_seo14_page_map();
			$id  = (int) get_queried_object_id();
			return isset( $map[ $id ] ) ? $map[ $id ] : null;
		}
		return null;
	}
	function tjs_seo14_trim( $s, $max = 160 ) {
		$s = trim( (string) $s );
		if ( function_exists( 'mb_strlen' ) && mb_strlen( $s ) > $max ) {
			$cut = mb_substr( $s, 0, $max - 1 );
			$sp  = mb_strrpos( $cut, ' ' );
			$s   = rtrim( mb_substr( $cut, 0, $sp ? $sp : $max - 1 ), " ,.;:-" ) . '…';
		}
		return $s;
	}
}

/* 24 Dec 2026, owner: "Fix the categories as well". Investment and Fashion Jewellery held one piece each; the pieces moved to their proper categories and the old addresses lead somewhere useful. */
add_action( 'template_redirect', function () {
	if ( function_exists( 'is_product_category' ) && is_product_category( array( 41, 38 ) ) ) {
		wp_safe_redirect( home_url( is_product_category( 41 ) ? '/gold-bullion/' : '/product-category/rings/statement-rings/' ), 301 );
		exit;
	}
}, 0 );

add_filter( 'aioseo_title', function ( $title ) {
	$seo = tjs_seo14_current();
	if ( $seo ) {
		$paged = (int) get_query_var( 'paged' );
		return $paged > 1 ? $seo[0] . ' – Page ' . $paged : $seo[0];
	}
	/* Products: drop the " - The Jewels Store" ending when the full title would be cut off in search results. */
	if ( function_exists( 'is_product' ) && is_product() && function_exists( 'mb_strlen' ) && mb_strlen( (string) $title ) > 60 ) {
		$name = wp_strip_all_tags( get_the_title( get_queried_object_id() ) );
		if ( '' !== $name && mb_strlen( $name ) < mb_strlen( (string) $title ) ) {
			return $name;
		}
	}
	return $title;
}, 25 );

add_filter( 'aioseo_description', function ( $description ) {
	$seo = tjs_seo14_current();
	if ( $seo ) {
		return $seo[1];
	}
	/* 31 Dec 2026: very short product descriptions get the facts a buyer looks for in search results. */
	if ( function_exists( 'is_product' ) && is_product() && function_exists( 'mb_strlen' ) && mb_strlen( (string) $description ) < 100 ) {
		$description = rtrim( trim( (string) $description ), '.' ) . '. Certified, made to order in Dubai, with free UAE delivery.';
	}
	/* 16 Dec: the home and shop descriptions saved in AIOSEO still mention the old returns policy. */
	return tjs_seo14_trim( str_replace( ', 14-day returns and Tabby', ' and Tabby', (string) $description ) );
}, 25 );
foreach ( array( 'aioseo_facebook_tags', 'aioseo_twitter_tags' ) as $tjs_seo14_f ) {
	add_filter( $tjs_seo14_f, function ( $tags ) {
		return is_array( $tags ) ? str_replace( ', 14-day returns and Tabby', ' and Tabby', $tags ) : $tags;
	}, 30 );
}

add_filter( 'aioseo_facebook_tags', function ( $tags ) {
	$seo = tjs_seo14_current();
	if ( $seo && is_array( $tags ) ) {
		$tags['og:title']       = $seo[0];
		$tags['og:description'] = $seo[1];
	}
	return $tags;
}, 25 );

add_filter( 'aioseo_twitter_tags', function ( $tags ) {
	$seo = tjs_seo14_current();
	if ( $seo && is_array( $tags ) ) {
		$tags['twitter:title']       = $seo[0];
		$tags['twitter:description'] = $seo[1];
	}
	return $tags;
}, 25 );

/* Open Graph / Twitter tags for product categories (AIOSEO Lite prints none for terms), so shared category links get a preview. */
add_action( 'wp_head', function () {
	if ( is_admin() || ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term || is_wp_error( $term ) ) {
		return;
	}
	$seo = tjs_seo14_current();
	if ( ! $seo && function_exists( 'tjs_category_seo_map' ) ) {
		$m   = tjs_category_seo_map();
		$seo = isset( $m[ $term->term_id ] ) ? $m[ $term->term_id ] : null;
	}
	$title = $seo ? $seo[0] : $term->name . ' | The Jewels Store';
	$desc  = $seo ? $seo[1] : tjs_seo14_trim( wp_strip_all_tags( term_description( $term ) ) );
	$url   = get_term_link( $term );
	$img   = '';
	$ids   = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id ) ) ) );
	if ( $ids ) {
		$img = (string) get_the_post_thumbnail_url( $ids[0], 'large' );
	}
	echo "\n<!-- TJS category social tags -->\n";
	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta property="og:site_name" content="The Jewels Store" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	}
	if ( ! is_wp_error( $url ) ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	}
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '" />' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	if ( $desc ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	}
	if ( $img ) {
		echo '<meta name="twitter:image" content="' . esc_url( $img ) . '" />' . "\n";
	}
}, 5 );

/* Blog category archives: noindex, follow (thin pages that duplicate product category names). */
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	if ( is_array( $attributes ) && ! is_admin() && is_category() ) {
		$attributes['noindex'] = 'noindex';
		$attributes['follow']  = 'follow';
	}
	return $attributes;
}, 25 );
add_action( 'template_redirect', function () {
	if ( is_category() && ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
} );
add_filter( 'aioseo_sitemap_exclude_terms', function ( $ids ) {
	return array_values( array_unique( array_merge( (array) $ids, tjs_seo14_hidden_terms() ) ) );
} );
/* Blog category archives (noindex) out of the sitemap index; the blog posts stay in post-sitemap.xml. */
add_filter( 'aioseo_sitemap_indexes', function ( $indexes ) {
	if ( ! is_array( $indexes ) ) {
		return $indexes;
	}
	return array_values( array_filter( $indexes, function ( $i ) {
		$loc = ( is_array( $i ) && isset( $i['loc'] ) ) ? (string) $i['loc'] : '';
		return false === strpos( $loc, '/category-sitemap' );
	} ) );
} );

/* Missing h1s: the blog index and the Payment Methods page. */
add_action( 'loop_start', function ( $q ) {
	static $done = false;
	if ( $done || is_admin() || ! $q->is_main_query() || ! is_home() ) {
		return;
	}
	$done = true;
	echo '<h1 class="tjs-page-h1">Jewellery Blog</h1>';
} );
add_filter( 'elementor/frontend/the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || ! is_page( 2076 ) || ! in_the_loop() ) {
		return $content;
	}
	$done = true;
	return '<h1 class="tjs-page-h1">Payment Methods</h1>' . $content;
} );
add_action( 'wp_head', function () {
	if ( is_home() || is_page( 2076 ) ) {
		echo '<style id="tjs-page-h1-css">.tjs-page-h1{text-align:center;margin:36px auto 18px;padding:0 16px;max-width:1240px;font-size:clamp(30px,4vw,46px);line-height:1.15;color:#043B35}</style>';
	}
} );

/* Images in post content with an empty alt (the 8 blog posts share 3 photos): use the photo's alt text from the media library. */
add_filter( 'wp_content_img_tag', function ( $img, $context, $id ) {
	if ( ! $id || false === strpos( $img, ' alt=""' ) ) {
		return $img;
	}
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	return '' === $alt ? $img : preg_replace( '/ alt=""/', ' alt="' . esc_attr( $alt ) . '"', $img, 1 );
}, 10, 3 );

/* 16 Dec: the 8 blog posts still hold the theme's "Lorem ipsum" sample text. Until they are rewritten or removed, Google is told to ignore them and the
   blog index, and they leave the sitemap. A new post is not affected. Once a post has real text, take its ID out of this list. */
function tjs_seo16_sample_posts() {
	return array( 681, 683, 685, 687, 689, 691, 693, 3394 );
}
function tjs_seo16_only_samples() {
	static $only = null;
	if ( null === $only ) {
		$only = ! get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'post__not_in' => tjs_seo16_sample_posts() ) );
	}
	return $only;
}
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	if ( is_array( $attributes ) && ! is_admin() && ( is_single( tjs_seo16_sample_posts() ) || ( is_home() && tjs_seo16_only_samples() ) ) ) {
		$attributes['noindex'] = 'noindex';
		$attributes['follow']  = 'follow';
	}
	return $attributes;
}, 30 );
add_filter( 'aioseo_sitemap_exclude_posts', function ( $ids ) {
	return array_values( array_unique( array_merge( (array) $ids, tjs_seo16_sample_posts() ) ) );
} );
add_filter( 'aioseo_sitemap_indexes', function ( $indexes ) {
	if ( ! is_array( $indexes ) || ! tjs_seo16_only_samples() ) {
		return $indexes;
	}
	return array_values( array_filter( $indexes, function ( $i ) {
		$loc = ( is_array( $i ) && isset( $i['loc'] ) ) ? (string) $i['loc'] : '';
		return false === strpos( $loc, '/post-sitemap' );
	} ) );
}, 20 );
