/**
 * TJS Wide Menus, 2026-12-24 (owner, with Blue Nile screenshots: "Can we do something like this for the headers?").
 * Later that day: Wedding Bands, and "Design your own ring / earrings / pendant" under Diamonds. /bespoke/?piece=ring&start=diamond fills in the form.
 * Computers: the main menu becomes nine links; most open a wide panel with columns, diamond shape icons and two photos.
 * The links come from the list in tjs_mm_menu() below, not from Appearance > Menus. That menu still runs the phone menu.
 * A link is left out by itself while no published piece is behind it, and comes back when there is one.
 * Link codes: 'cat:slug' category, 'cat:slug?diamond-shape=oval' category with a filter, 'shop?...' shop with a filter,
 * 's:word' search in titles, 'b:0-3000' budget, '/page/' any page.
 * Test without it: ?tjs_oldmenu=1. Undo: deactivate.
 */
if ( ! function_exists( 'tjs_mm_menu' ) ) {
	/* The stored menu is named after the links below, so a changed link shows at once. */
	if ( ! defined( 'TJS_DYO_SHOW' ) ) {
		define( 'TJS_DYO_SHOW', false );
	}
	function tjs_mm_key() {
		return 'tjs_mm_' . substr( md5( wp_json_encode( tjs_mm_menu() ) ), 0, 12 );
	}
	function tjs_mm_menu() {
		$shape = function ( $base, $list ) {
			$o = array();
			foreach ( $list as $slug => $l ) {
				$o[] = array( $l[0], $base ? $base . $slug : 'cat:' . $l[1], 'i:' . $l[2] );
			}
			return $o;
		};
		$shapes = array(
			'round'       => array( 'Round', 'round-diamonds', 'round' ),
			'oval'        => array( 'Oval', 'oval-diamonds', 'oval' ),
			'pear'        => array( 'Pear', 'pear-diamonds', 'pear' ),
			'marquise'    => array( 'Marquise', 'marquise-diamonds', 'marquise' ),
			'emerald-cut' => array( 'Emerald', 'emerald-cut-diamonds', 'emerald' ),
			'cushion-cut' => array( 'Cushion', 'cushion-cut-diamonds', 'cushion' ),
			'radiant-cut' => array( 'Radiant', 'radiant-cut-diamonds', 'radiant' ),
			'asscher-cut' => array( 'Asscher', 'asscher-cut-diamonds', 'asscher' ),
			'heart-cut'   => array( 'Heart', 'heart-cut-diamonds', 'heart' ),
			'baguette'    => array( 'Baguette', 'baguette-diamonds', 'baguette' ),
		);
		$y = 'd:linear-gradient(135deg,#F7DE8A,#C9922E)';
		$w = 'd:linear-gradient(135deg,#F7F8F8,#A9B3B2)';
		$r = 'd:linear-gradient(135deg,#F6CDB9,#C9826B)';
		/* label, link, columns (each column: group title => links), photos (label, link, product ids: the first one on sale is used) */
		$menu = array(
			array( 'New In', '/shop/?orderby=date' ),
			array( 'Engagement Rings', 'cat:engagement-rings', array(
				array(
					'Design your own'  => array( array( 'Start your design', '/bespoke/' ), array( 'Repair or remake a ring', '/bespoke/' ) ),
					'Shop all'         => array( array( 'All engagement rings', 'cat:engagement-rings' ), array( 'All rings', 'cat:rings' ) ),
				),
				array(
					'Shop by style'    => array( array( 'Bridal rings', 'cat:bridal-rings' ), array( 'Solitaire', 'cat:solitaire-rings' ), array( 'Halo', 'cat:halo-rings' ), array( 'Three-stone', 'cat:three-stone-rings' ), array( 'Bypass & wave', 'cat:bypass-wave-rings' ), array( 'Floral', 'cat:floral-rings' ), array( 'Pavé', 'cat:pave-rings' ), array( 'Colour stone', 'cat:color-stone-rings' ), array( 'Diamond rings', 'cat:diamond-rings' ) ),
				),
				array(
					'Shop by shape'    => $shape( 'cat:engagement-rings?diamond-shape=', $shapes ),
					'Guides'           => array( array( 'Find your ring size', '/find-your-ring-size-at-home/' ), array( 'Choose a diamond shape', '/choosing-a-diamond-shape/' ) ),
				),
			), array( array( 'Solitaire rings', 'cat:solitaire-rings', array( 5214, 5210 ) ), array( 'Halo rings', 'cat:halo-rings', array( 5204, 5891 ) ) ) ),
			array( 'Wedding Bands', 'cat:wedding-bands', array(
				array(
					'Shop by style'    => array( array( 'All wedding bands', 'cat:wedding-bands' ), array( 'Eternity bands', 'cat:eternity-bands' ), array( 'Bridal rings', 'cat:bridal-rings' ) ),
				),
				array(
					'Made to order'    => array( array( "Women's bands", '/bespoke/?piece=ring&start=her-band' ), array( "Men's bands", '/bespoke/?piece=ring&start=his-band' ), array( 'Matching pairs', '/bespoke/?piece=ring&start=pair' ), array( 'Band to fit my ring', '/bespoke/?piece=ring&start=fit' ) ),
				),
				array(
					'Guides'           => array( array( 'Find your ring size', '/find-your-ring-size-at-home/' ), array( '18K, 14K or 9K gold', '/18k-14k-9k-gold-guide/' ), array( 'Yellow, white or rose', '/yellow-white-or-rose-gold/' ) ),
				),
			), array( array( 'Eternity bands', 'cat:eternity-bands', array( 6470, 4963 ) ), array( 'Bridal rings', 'cat:bridal-rings', array( 5204, 6472 ) ) ) ),
			array( 'Diamonds', 'cat:diamonds', array(
				array(
					'Shop diamonds by shape' => $shape( '', $shapes ),
				),
				array(
					'Diamond essentials' => array( array( 'Diamond rings', 'cat:diamond-rings' ), array( 'Stud earrings', 'cat:studs-earrings' ), array( 'Diamond earrings', 'cat:diamond-earrings' ), array( 'Diamond pendants', 'cat:diamond-pendants' ), array( 'Diamond necklaces', 'cat:diamond-necklace' ), array( 'Diamond bracelets', 'cat:diamond-bracelets' ), array( 'Tennis bracelets', 'cat:tennis-bracelets' ), array( 'Eternity bands', 'cat:eternity-bands' ) ),
				),
				array(
					'Shop by type'     => array( array( 'Certified loose diamonds', '/certified-diamonds/' ), array( 'Natural diamonds', 'shop?diamond-origin=natural' ), array( 'Lab-Grown diamonds', 'shop?diamond-origin=lab-grown' ) ),
					'Diamond guides'   => array( array( 'The 4Cs explained', '/4cs-of-diamonds-explained/' ), array( 'Reading a grading report', '/diamond-grading-report-explained/' ), array( 'Choose a diamond shape', '/choosing-a-diamond-shape/' ) ),
				),
			), array( array( 'Lab-Grown diamonds', 'shop?diamond-origin=lab-grown', array( 5053 ) ), array( 'Shop diamonds', 'cat:diamonds', array( 4996, 5910 ) ) ) ),
			/* 30 Dec 2026 (owner: "Fix the spacing for this please"): Diamonds has three columns again, and the Engagement Rings guides sit under the shapes, so no column is far off or touching. */
			/* 30 Dec 2026 (owner: "Make new header for this"): these three groups were a column of the Diamonds menu. */
			array( 'Design Your Own', '/bespoke/', array(
				array(
					'Design your own ring'     => array( array( 'Start with a diamond', '/bespoke/?piece=ring&start=diamond' ), array( 'Start with a setting', 'cat:solitaire-rings' ) ),
					'Design your own band'     => array( array( "Women's bands", '/bespoke/?piece=ring&start=her-band' ), array( "Men's bands", '/bespoke/?piece=ring&start=his-band' ), array( 'Matching pairs', '/bespoke/?piece=ring&start=pair' ) ),
				),
				array(
					'Design your own earrings' => array( array( 'Start with a diamond', '/bespoke/?piece=earrings&start=diamond' ), array( 'Start with a setting', 'cat:studs-earrings' ) ),
					'Anything else'            => array( array( 'Bracelet, bangle or chain', '/bespoke/' ), array( 'Repair or remake a piece', '/bespoke/' ) ),
				),
				array(
					'Design your own pendant'  => array( array( 'Start with a diamond', '/bespoke/?piece=necklace&start=diamond' ), array( 'Start with a setting', 'cat:pendants' ) ),
					'Guides'                   => array( array( 'Choose a diamond shape', '/choosing-a-diamond-shape/' ), array( 'The 4Cs explained', '/4cs-of-diamonds-explained/' ), array( 'Find your ring size', '/find-your-ring-size-at-home/' ) ),
				),
			), array( array( 'Ring settings', 'cat:solitaire-rings', array( 5214, 5210 ) ), array( 'Pendant settings', 'cat:pendants', array( 5117, 5000 ) ) ) ),
			array( 'Jewellery', '/shop/', array(
				array(
					'Rings'            => array( array( 'All rings', 'cat:rings' ), array( 'Engagement', 'cat:engagement-rings' ), array( 'Bridal rings', 'cat:bridal-rings' ), array( 'Wedding bands', 'cat:wedding-bands' ), array( 'Solitaire', 'cat:solitaire-rings' ), array( 'Halo', 'cat:halo-rings' ), array( 'Colour stone', 'cat:color-stone-rings' ) ),
					'Earrings'         => array( array( 'All earrings', 'cat:earrings' ), array( 'Studs', 'cat:studs-earrings' ), array( 'Halo', 'cat:halo-earrings' ), array( 'Drops', 'cat:drop-earrings' ), array( 'Hoops & huggies', 'cat:hoops-earrings' ) ),
				),
				array(
					'Pendants & necklaces' => array( array( 'All pendants', 'cat:pendants' ), array( 'Solitaire pendants', 'cat:solitaire-pendants' ), array( 'Floral pendants', 'cat:floral-pendants' ), array( 'Hearts & symbols', 'cat:symbol-pendants' ), array( 'Necklaces', 'cat:necklaces' ), array( 'Chains', 'cat:chains' ) ),
					'Bracelets & bangles'  => array( array( 'All bracelets', 'cat:bracelets' ), array( 'Tennis bracelets', 'cat:tennis-bracelets' ), array( 'Cuffs', 'cat:cuff-bracelets' ), array( 'Bangles', 'cat:bangles' ), array( '22K gold bangles', 'cat:22k-gold-bangles' ) ),
				),
				array(
					'Collections'      => array( array( 'Heart', 'cat:heart' ), array( 'Tennis', 'cat:tennis' ), array( 'Pearl', 'cat:pearl' ), array( 'Hip-Hop', 'cat:hip-hop' ), array( 'For Him', 'cat:mens-collection' ), array( 'Shop all', '/shop/' ) ),
				),
			), array( array( 'Drop earrings', 'cat:drop-earrings', array() ), array( 'Pendants', 'cat:pendants', array( 5117, 5000 ) ) ) ),
			array( 'Gold', 'cat:gold', array(
				array(
					'Shop by purity'   => array( array( '22K gold', 'cat:22k-gold' ), array( '18K gold', 'cat:18k-gold' ), array( 'All gold jewellery', 'cat:gold' ) ),
					'Buy gold'         => array( array( 'PAMP, RG Refinery, Rizan', '/gold-bullion/' ), array( 'Sell your gold', '/gold-bullion/' ) ),
				),
				array(
					'Shop by colour'   => array( array( 'Yellow gold', 'shop?metal-colour=yellow-gold', $y ), array( 'White gold', 'shop?metal-colour=white-gold', $w ), array( 'Rose gold', 'shop?metal-colour=rose-gold', $r ) ),
				),
				array(
					'Gold guides'      => array( array( '18K, 14K or 9K gold', '/18k-14k-9k-gold-guide/' ), array( 'Yellow, white or rose', '/yellow-white-or-rose-gold/' ) ),
				),
			), array( array( '22K gold', 'cat:22k-gold', array( 5923, 4937 ) ), array( 'Bangles', 'cat:bangles', array( 5684, 4842 ) ) ), 'menu-item-5408' ),
			array( 'Gemstones', 'cat:color-stone-rings', array(
				array(
					'Gemstone jewellery' => array( array( 'Gemstone rings', 'cat:color-stone-rings' ), array( 'Gemstone earrings', 'cat:color-stone-earrings' ), array( 'Gemstone pendants', 'cat:color-stone-pendants' ), array( 'Gemstone bracelets', 'cat:color-stone-bracelets' ) ),
				),
				array(
					'Shop by stone'    => array( array( 'Sapphire', 'shop?gemstone=sapphire', 'd:radial-gradient(circle at 35% 30%,#6E8FE0,#14307F)' ), array( 'Ruby', 'shop?gemstone=ruby', 'd:radial-gradient(circle at 35% 30%,#EE6A7C,#8E0F26)' ), array( 'Garnet', 'shop?gemstone=garnet', 'd:radial-gradient(circle at 35% 30%,#C2465A,#5A0B1B)' ), array( 'Tanzanite', 'shop?gemstone=tanzanite', 'd:radial-gradient(circle at 35% 30%,#9A8BE6,#3B2C92)' ), array( 'Onyx', 'shop?gemstone=onyx', 'd:radial-gradient(circle at 35% 30%,#6A6A6A,#0E0E0E)' ), array( 'Mother-of-pearl', 'shop?gemstone=mother-of-pearl', 'd:radial-gradient(circle at 35% 30%,#FFFFFF,#D5D9D6)' ), array( 'Navratna', 'shop?gemstone=navratna', 'd:conic-gradient(#C0263B,#E9B949,#2E8B57,#2F5FC4,#F1F1F1,#C0263B)' ) ),
				),
				array(
					'Design your own'  => array( array( 'Start with a gemstone', '/bespoke/' ) ),
					'Care'             => array( array( 'Caring for your jewellery', '/caring-for-diamond-jewellery/' ) ),
				),
			), array( array( 'Sapphire', 'shop?gemstone=sapphire', array( 6023, 6018 ) ), array( 'Ruby', 'shop?gemstone=ruby', array( 5130, 6025 ) ) ) ),
			array( 'Gifts', 'cat:gift-items', array(
				array(
					'Gifts by budget'  => array( array( 'Under 3,000 AED', 'b:0-3000' ), array( '3,000 to 5,000 AED', 'b:3000-5000' ), array( '5,000 to 10,000 AED', 'b:5000-10000' ) ),
				),
				array(
					'Gift ideas'       => array( array( 'Gifts for Her', 'cat:gifts-for-her' ), array( 'Gifts for Him', 'cat:gifts-for-him' ), array( 'All gift items', 'cat:gift-items' ), array( 'Heart jewellery', 'cat:heart' ), array( 'Stud earrings', 'cat:studs-earrings' ), array( 'Pendants', 'cat:pendants' ) ),
				),
				array(
					'Gift help'        => array( array( 'Gifting guide', '/guide-to-gifting-fine-jewellery/' ), array( function_exists( 'tjs_xm_on' ) && tjs_xm_on() ? tjs_xm_words()['title'] : ( function_exists( 'tjs_vl_on' ) && tjs_vl_on() ? tjs_vl_words()['title'] : 'Holiday specials' ), '/holiday-specials/' ), array( 'Find a ring size', '/find-your-ring-size-at-home/' ) ),
				),
			), array( array( 'Heart jewellery', 'cat:heart', array( 5000, 4971 ) ), array( 'Gift items', 'cat:gift-items', array( 5003 ) ) ) ),
			/* 25 Dec 2026 (owner): Shop by budget, moved here from the homepage */
			array( 'Budget', '/shop/#budget', array(
				array(
					'Shop by budget'   => array( array( 'Under 3,000 AED', 'b:0-3000' ), array( '3,000 to 5,000 AED', 'b:3000-5000' ), array( '5,000 to 10,000 AED', 'b:5000-10000' ), array( 'Over 10,000 AED', 'b:10000-999999' ) ),
				),
			), array( array( 'Under 3,000 AED', 'b:0-3000', array( 5003 ) ), array( '3,000 to 5,000 AED', 'b:3000-5000', array( 5000 ) ), array( '5,000 to 10,000 AED', 'b:5000-10000', array( 4923, 4996 ) ), array( 'Over 10,000 AED', 'b:10000-999999', array( 5053, 4992 ) ) ) ),
			array( 'About', '/about-us/', array(
				array(
					'About us'         => array( array( 'Our story', '/about-us/' ), array( 'Contact us', '/contact-us/' ), array( 'Leave a review', '/leave-a-review/' ) ),
				),
				array(
					'Services'         => array( array( 'Custom design', '/bespoke/' ), array( 'Repair & repurposing', '/bespoke/' ), array( 'Returns & repairs', '/products-returns/' ), array( 'Payment methods', '/payment-methods/' ), array( 'FAQs', '/faqs/' ), array( 'Terms & conditions', '/terms-conditions/' ) ),
				),
				array(
					'Guides'           => array( array( 'All jewellery guides', '/blog/' ), array( 'The 4Cs explained', '/4cs-of-diamonds-explained/' ), array( 'Find your ring size', '/find-your-ring-size-at-home/' ), array( 'Caring for your jewellery', '/caring-for-diamond-jewellery/' ) ),
				),
			), array( array( 'Custom design', '/bespoke/', array( 6029, 5214 ) ), array( 'New in', '/shop/?orderby=date', array( 6468, 5923 ) ) ) ),
		);
		/* 31 Dec 2026 (owner: "Hide it for now"): set TJS_DYO_SHOW to true to bring Design Your Own back. */
		return TJS_DYO_SHOW ? $menu : array_values( array_filter( $menu, function ( $m ) {
			return 'Design Your Own' !== $m[0];
		} ) );
	}
	/* The real address behind a link code, or '' when no published piece is behind it. */
	function tjs_mm_url( $c ) {
		static $seen = array();
		if ( isset( $seen[ $c ] ) ) {
			return $seen[ $c ];
		}
		$seen[ $c ] = '';
		if ( '/' === $c[0] ) {
			return $seen[ $c ] = home_url( $c );
		}
		if ( 0 === strpos( $c, 'b:' ) ) {
			$k   = substr( $c, 2 );
			$shop = wc_get_page_permalink( 'shop' );
			if ( function_exists( 'tjs_go_budget_links' ) ) {
				foreach ( (array) tjs_go_budget_links() as $b ) {
					if ( false !== strpos( wp_json_encode( $b, JSON_UNESCAPED_SLASHES ), 'tjs_budget=' . $k ) ) {
						$seen[ $c ] = add_query_arg( 'tjs_budget', $k, $shop );
					}
				}
			}
			return $seen[ $c ];
		}
		$q = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true, 'suppress_filters' => true );
		if ( 0 === strpos( $c, 's:' ) ) {
			$q['s']              = substr( $c, 2 );
			$q['search_columns'] = array( 'post_title' );
			$url                 = add_query_arg( array( 's' => rawurlencode( substr( $c, 2 ) ), 'post_type' => 'product' ), home_url( '/' ) );
		} else {
			$p    = explode( '?', $c, 2 );
			$tax  = array( 'relation' => 'AND' );
			$url  = wc_get_page_permalink( 'shop' );
			if ( 0 === strpos( $p[0], 'cat:' ) ) {
				$slug = substr( $p[0], 4 );
				$url  = get_term_link( $slug, 'product_cat' );
				if ( is_wp_error( $url ) ) {
					return '';
				}
				$tax[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $slug );
			}
			if ( ! empty( $p[1] ) ) {
				list( $a, $v ) = explode( '=', $p[1], 2 );
				$tax[] = array( 'taxonomy' => 'pa_' . $a, 'field' => 'slug', 'terms' => $v );
				$new   = array( 'metal-colour' => 'gold', 'gold-purity' => 'karat', 'diamond-shape' => 'shape', 'diamond-origin' => 'diamond', 'gemstone' => 'stone' );
				$url   = add_query_arg( function_exists( 'tjs_nf_on' ) && isset( $new[ $a ] ) ? 'tjs_' . $new[ $a ] : 'filter_' . $a, $v, $url );
			}
			$q['tax_query'] = $tax;
		}
		return $seen[ $c ] = get_posts( $q ) ? $url : '';
	}
	function tjs_mm_mark( $m ) {
		if ( 0 === strpos( $m, 'd:' ) ) {
			return '<i class="tjs-mm-dot" style="background:' . esc_attr( substr( $m, 2 ) ) . '"></i>';
		}
		$s = array(
			'round'    => '<circle cx="12" cy="12" r="9"/><path d="M9 6.8h6l2.2 3.7L12 17l-5.2-6.5zM6.8 10.5h10.4"/>',
			'oval'     => '<ellipse cx="12" cy="12" rx="6.6" ry="9.2"/><path d="M10 7h4l1.8 3.8L12 17l-3.800-6.200zM8.200 10.800h7.600"/>',
			'pear'     => '<path d="M12 2.800C14 7 18.200 10.400 18.200 15a6.200 6.200 0 0 1-12.400 0C5.800 10.400 10 7 12 2.800zM9.600 12h4.800l1.500 2.500L12 18.600l-3.900-4.100zM8.100 14.500h7.800"/>',
			'marquise' => '<path d="M12 2.300c5 4.900 5 14.500 0 19.400-5-4.900-5-14.500 0-19.400zM10.300 8.500h3.400l1.300 3-3 5.300-3-5.300zM9 11.500h6"/>',
			'emerald'  => '<path d="M9 3h6l2.600 2.600v12.800L15 21H9l-2.600-2.600V5.600zM10.300 6.800h3.400l.8.8v8.800l-.8.8h-3.400l-.8-.8V7.600z"/>',
			'cushion'  => '<rect x="3.600" y="3.600" width="16.800" height="16.800" rx="5.400"/><path d="M9 7.300h6l2 3.400-5 6-5-6zM7 10.700h10"/>',
			'radiant'  => '<path d="M7.500 3.800h9l3.700 3.700v9l-3.700 3.700h-9l-3.700-3.700v-9zM8.500 8.500h7v7h-7zM5.600 5.600l2.900 2.900M18.400 5.600l-2.900 2.900M5.600 18.400l2.900-2.900M18.400 18.400l-2.900-2.900"/>',
			'asscher'  => '<path d="M8 3.800h8L20.200 8v8L16 20.200H8L3.800 16V8zM9.600 7.700h4.800l1.900 1.900v4.800l-1.900 1.900H9.600l-1.900-1.900V9.600z"/>',
			'heart'    => '<path d="M12 20.500C5.200 15.600 3.300 12 3.300 8.900A4.500 4.500 0 0 1 12 7.200a4.500 4.500 0 0 1 8.700 1.700c0 3.100-1.900 6.700-8.700 11.600zM8.500 10h7L12 15.500z"/>',
			'baguette' => '<rect x="8" y="2.800" width="8" height="18.400"/><rect x="10.200" y="6" width="3.600" height="12"/>',
		);
		$k = substr( $m, 2 );
		return isset( $s[ $k ] ) ? '<svg class="tjs-mm-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $s[ $k ] . '</svg>' : '';
	}
	/* 30 Dec 2026 (owner: "Change images, make it randomized if you can"): the pieces a menu photo can show, up to eight, from the group it opens. The page picks one at random. */
	function tjs_mm_pool( $code, $ids ) {
		$q = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 60, 'fields' => 'ids', 'orderby' => 'rand', 'no_found_rows' => true, 'suppress_filters' => true );
		if ( 0 === strpos( $code, 'cat:' ) ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => strtok( substr( $code, 4 ), '?' ) ) );
		} elseif ( preg_match( '/^shop\?([a-z-]+)=([a-z0-9-]+)$/', $code, $m ) ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'pa_' . $m[1], 'field' => 'slug', 'terms' => $m[2] ) );
		} elseif ( 0 === strpos( $code, 'b:' ) ) {
			$r               = array_map( 'intval', explode( '-', substr( $code, 2 ) ) );
			$q['meta_query'] = array( array( 'key' => '_regular_price', 'value' => array( max( 1, $r[0] ), $r[1] ), 'type' => 'NUMERIC', 'compare' => 'BETWEEN' ) );
		} else {
			return $ids;
		}
		$more = array_diff( get_posts( $q ), array( 4923 ) ); /* the long infinity necklace is too small to see in a menu photo */
		return array_slice( $more ? $more : $ids, 0, 8 );
	}
	function tjs_mm_html() {
		$h = get_transient( tjs_mm_key() );
		if ( is_string( $h ) && '' !== $h ) {
			return $h;
		}
		$h = '';
		foreach ( tjs_mm_menu() as $n => $top ) {
			$url = tjs_mm_url( $top[1] );
			if ( ! $url ) {
				continue;
			}
			$cols = '';
			foreach ( isset( $top[2] ) ? $top[2] : array() as $col ) {
				$c = '';
				foreach ( $col as $title => $links ) {
					$li = '';
					$ic = false;
					foreach ( $links as $l ) {
						$u = tjs_mm_url( $l[1] );
						if ( ! $u ) {
							continue;
						}
						$mark = isset( $l[2] ) ? tjs_mm_mark( $l[2] ) : '';
						$ic   = $ic || ( isset( $l[2] ) && 0 === strpos( $l[2], 'i:' ) );
						$li  .= '<li><a href="' . esc_url( $u ) . '">' . $mark . '<span>' . esc_html( $l[0] ) . '</span></a></li>';
					}
					if ( $li ) {
						$c .= '<div class="tjs-mm-g' . ( $ic ? ' is-shapes' : '' ) . '"><p class="tjs-mm-h">' . esc_html( $title ) . '</p><ul>' . $li . '</ul></div>';
					}
				}
				if ( $c ) {
					$cols .= '<div class="tjs-mm-c">' . $c . '</div>';
				}
			}
			$pics = '';
			foreach ( isset( $top[3] ) ? $top[3] : array() as $f ) {
				$u   = tjs_mm_url( $f[1] );
				$ids = $f[2];
				if ( ! $ids && 0 === strpos( $f[1], 'cat:' ) ) {
					$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 4, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => substr( $f[1], 4 ) ) ) ) );
				}
				$im = array();
				foreach ( $u ? tjs_mm_pool( $f[1], $ids ) : array() as $id ) {
					$img = 'publish' === get_post_status( $id ) ? wp_get_attachment_image_url( get_post_thumbnail_id( $id ), array( 600, 750 ) ) : '';
					if ( $img ) {
						$im[] = esc_url( $img );
					}
				}
				if ( $im ) {
					$pics .= '<a class="tjs-mm-p" href="' . esc_url( $u ) . '"><img data-src="' . $im[0] . '" data-pool="' . implode( ' ', $im ) . '" alt="" width="240" height="288" decoding="async"><span>' . esc_html( $f[0] ) . '</span></a>';
				}
			}
			$has = '' !== $cols;
			$h  .= '<li' . ( isset( $top[4] ) ? ' id="' . esc_attr( $top[4] ) . '"' : '' ) . ' class="menu-item tjs-mm-i tjs-mm-' . esc_attr( sanitize_title( $top[0] ) ) . ( $has ? ' tjs-mm-has' : '' ) . '"><a href="' . esc_url( $url ) . '">' . esc_html( $top[0] ) . '</a>';
			if ( $has ) {
				$h .= '<button type="button" class="tjs-mm-b" aria-expanded="false" aria-controls="tjsMm' . (int) $n . '" aria-label="' . esc_attr( 'Open the ' . $top[0] . ' menu' ) . '"></button><div class="tjs-mm" id="tjsMm' . (int) $n . '"><div class="tjs-mm-in"><div class="tjs-mm-cs">' . $cols . '</div>' . ( $pics ? '<div class="tjs-mm-ps">' . $pics . '</div>' : '' ) . '</div></div>';
			}
			$h .= '</li>';
		}
		set_transient( tjs_mm_key(), $h, 6 * HOUR_IN_SECONDS );
		return $h;
	}
	foreach ( array( 'save_post_product', 'woocommerce_update_product', 'edited_product_cat', 'created_product_cat', 'delete_product_cat' ) as $tjs_mm_k ) {
		add_action( $tjs_mm_k, function () {
			delete_transient( tjs_mm_key() );
		}, 99 );
	}
	function tjs_mm_off() {
		return is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldmenu'] ) || ! function_exists( 'wc_get_page_permalink' );
	}
	add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
		if ( tjs_mm_off() || ! is_object( $args ) || empty( $args->menu_id ) || 'primary-menu' !== $args->menu_id ) {
			return $items;
		}
		$h = tjs_mm_html();
		if ( ! $h ) {
			return $items;
		}
		$path = trailingslashit( strtok( home_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/' ), '?' ) );
		return preg_replace_callback( '#class="(menu-item tjs-mm-i[^"]*)"><a href="([^"?]*)"#', function ( $m ) use ( $path ) {
			return trailingslashit( $m[2] ) === $path ? 'class="' . $m[1] . ' current-menu-item"><a aria-current="page" href="' . $m[2] . '"' : $m[0];
		}, $h );
	}, 999, 2 );
	/* The same item in the phone and tablet menu, right before Gifts. */
	add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
		if ( ! TJS_DYO_SHOW || tjs_mm_off() || ! is_object( $args ) || empty( $args->menu_id ) || 'rt-offcanvas-menu' !== $args->menu_id || false !== strpos( $items, 'tjs-dyo' ) ) {
			return $items;
		}
		$arrow = preg_match( '#<b class="caret">.*?</b>#s', $items, $m ) ? $m[0] : '';
		$sub   = '';
		foreach ( tjs_mm_menu() as $top ) {
			if ( 'Design Your Own' !== $top[0] ) {
				continue;
			}
			foreach ( $top[2] as $col ) {
				foreach ( $col as $title => $links ) {
					if ( 0 !== strpos( $title, 'Design your own' ) ) {
						continue;
					}
					$li = '';
					foreach ( $links as $l ) {
						$u   = tjs_mm_url( $l[1] );
						$li .= $u ? '<li class="menu-item"><a href="' . esc_url( $u ) . '">' . esc_html( $l[0] ) . '</a></li>' : '';
					}
					$sub .= '<li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">' . esc_html( strtoupper( substr( $title, 16 ) ) ) . ' ' . $arrow . '</a><ul class="dropdown-menu sub-menu depth_1">' . $li . '</ul></li>';
				}
			}
		}
		$new = '<li class="menu-item menu-item-has-children dropdown mega-menu mega-menu-col-4 tjs-dyo"><a href="' . esc_url( home_url( '/bespoke/' ) ) . '" class="dropdown-toggle" data-toggle="dropdown">DESIGN YOUR OWN ' . $arrow . '</a><ul class="dropdown-menu depth_0">' . $sub . '</ul></li>';
		$out = preg_replace( '#<li[^>]*menu-item-4632\b#', str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $new ) . '$0', $items, 1, $n );
		return $n ? $out : $items . $new;
	}, 999, 2 );
	add_action( 'wp_head', function () {
		if ( tjs_mm_off() ) {
			return;
		}
		echo '<style id="tjs-wide-menu-css">' . <<<'TJSCSS'
#primary-menu .tjs-mm,#primary-menu .tjs-mm-b{display:none}
@media (min-width:1024px){
html body header#masthead#masthead #primary-menu>li.tjs-mm-i{position:static!important}
html body header#masthead#masthead #primary-menu>li.tjs-mm-i>a{white-space:nowrap!important}
html body header#masthead#masthead #primary-menu>li.tjs-mm-i.is-open>a{color:#9A6B1F!important}
html body header#masthead#masthead #primary-menu>li.tjs-mm-i.is-open>a::after{left:0;right:0}
html body header#masthead#masthead #primary-menu .tjs-mm-b{display:block;position:absolute;width:26px;height:26px;margin:-38px 0 0 100%;padding:0;border:0;border-radius:50%;background:#0A554C;opacity:0;pointer-events:none}
html body header#masthead#masthead #primary-menu>li.tjs-mm-has{display:flex!important;align-items:center}
html body header#masthead#masthead #primary-menu .tjs-mm-b{position:relative;margin:0 -26px 0 0}
html body header#masthead#masthead #primary-menu .tjs-mm-b::before{content:"";position:absolute;left:9px;top:8px;width:7px;height:7px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}
html body header#masthead#masthead #primary-menu .tjs-mm-b:focus-visible{opacity:1;z-index:2;outline:2px solid #B8873C;outline-offset:2px}
html body header#masthead#masthead #primary-menu>li.is-open>.tjs-mm{display:block;position:absolute;left:0;right:0;top:100%;z-index:60;background:#FFFDF8;border:1px solid #EADFC6;border-top:2px solid #D9B768;border-radius:0 0 18px 18px;box-shadow:0 26px 50px rgba(23,59,56,.16);max-height:calc(100vh - 150px);overflow:auto;overscroll-behavior:contain;text-align:left;cursor:default}
#primary-menu .tjs-mm-in{display:flex;gap:clamp(24px,3vw,48px);justify-content:space-between;padding:28px clamp(24px,2.6vw,40px) 30px}
#primary-menu .tjs-mm-cs{display:flex;flex:1 1 auto;gap:clamp(22px,2.6vw,44px);justify-content:space-between;padding-right:clamp(0px,2.4vw,44px);min-width:0}
#primary-menu .tjs-mm-c{flex:0 1 auto;min-width:0;display:flex;flex-direction:column;gap:24px}
html body header#masthead#masthead #primary-menu .tjs-mm-h{margin:0 0 8px!important;font:700 12.5px/1.4 "DM Sans",sans-serif!important;letter-spacing:.1em!important;text-transform:uppercase!important;color:#7A5418!important;white-space:nowrap}
html body header#masthead#masthead #primary-menu .tjs-mm-g ul{display:block!important;position:static!important;list-style:none!important;margin:0!important;padding:0!important;width:auto!important;min-width:0!important;background:none!important;box-shadow:none!important;border:0!important;opacity:1!important;visibility:visible!important;transform:none!important}
html body header#masthead#masthead #primary-menu .tjs-mm-g.is-shapes ul{display:grid!important;grid-template-columns:auto auto;column-gap:22px}
html body header#masthead#masthead #primary-menu .tjs-mm-g li{display:block!important;margin:0!important;padding:0!important;border:0!important;width:auto!important}
html body header#masthead#masthead #primary-menu .tjs-mm-g li>a{display:inline-flex!important;align-items:center!important;gap:9px!important;min-height:32px!important;height:auto!important;padding:3px 0!important;margin:0!important;border:0!important;background:none!important;font:500 15px/1.35 "DM Sans",sans-serif!important;letter-spacing:0!important;text-transform:none!important;color:#173B38!important;white-space:nowrap!important}
html body header#masthead#masthead #primary-menu .tjs-mm-g li>a::before,html body header#masthead#masthead #primary-menu .tjs-mm-g li>a::after{display:none!important}
html body header#masthead#masthead #primary-menu .tjs-mm-g li>a:hover span,html body header#masthead#masthead #primary-menu .tjs-mm-g li>a:focus-visible span{color:#8A5F1B;text-decoration:underline;text-underline-offset:4px}
#primary-menu .tjs-mm-ic{width:21px;height:21px;flex:0 0 21px;color:#0A554C}
#primary-menu .tjs-mm-dot{width:15px;height:15px;flex:0 0 15px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(23,59,56,.18)}
#primary-menu .tjs-mm-ps{display:flex;gap:16px;flex:0 0 auto}
html body header#masthead#masthead #primary-menu a.tjs-mm-p{display:block!important;width:clamp(150px,14.5vw,225px);height:auto!important;padding:0!important;color:#173B38!important;text-decoration:none!important}
#primary-menu a.tjs-mm-p img{display:block;width:100%!important;height:auto!important;aspect-ratio:5/6;object-fit:cover;border-radius:12px;background:#EFE6D3}
#primary-menu a.tjs-mm-p span{display:block;margin-top:10px;font:700 12.5px/1.4 "DM Sans",sans-serif;letter-spacing:.08em;text-transform:uppercase}
#primary-menu a.tjs-mm-p:hover span{color:#8A5F1B;text-decoration:underline;text-underline-offset:4px}
}
@media (min-width:1280px){html body header#masthead#masthead #primary-menu{gap:clamp(18px,2.1vw,36px)!important}html body header#masthead#masthead #primary-menu>li>a{letter-spacing:.11em!important}}
/* Scrolled, smaller computers: the search becomes a round button so the eight links fit */
@media (min-width:1280px){
html body header#masthead#masthead.headroom--not-top{--tjs-sw:46px!important}
html body header#masthead#masthead.headroom--not-top .header-top-content .menu-icon-wrapper .rt-search{justify-content:center!important;padding:0!important}
html body header#masthead#masthead.headroom--not-top .header-top-content .menu-icon-wrapper .rt-search::after{display:none!important}
}
@media (min-width:1024px) and (max-width:1279px){
html body header#masthead#masthead #primary-menu .tjs-mm-ps a+a{display:none!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li.tjs-mm-about,html body header#masthead#masthead.headroom--not-top #primary-menu>li.tjs-mm-gemstones{display:none!important}
}
@media (min-width:1280px){html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{letter-spacing:.05em!important}html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(12px,1.3vw,26px)!important}}
@media (min-width:1024px) and (max-width:1140px){html body header#masthead#masthead.headroom--not-top #primary-menu>li.tjs-mm-new-in{display:none!important}}
@media (min-width:1280px) and (max-width:1535px){html body header#masthead#masthead.headroom--not-top #primary-menu>li.tjs-mm-about,html body header#masthead#masthead.headroom--not-top #primary-menu>li.tjs-mm-gemstones{display:none!important}}
@media (max-width:1023px){html body header#masthead#masthead #primary-menu>li.tjs-mm-jewellery,html body header#masthead#masthead #primary-menu>li.tjs-mm-gemstones,html body header#masthead#masthead #primary-menu>li.tjs-mm-gifts,html body header#masthead#masthead #primary-menu>li.tjs-mm-budget,html body header#masthead#masthead #primary-menu>li.tjs-mm-about{display:none!important}}
/* 25 Dec (owner: "Fix header please"): all ten links show from 1536px, but 1536 to about 1600 was too narrow and New In went under the search button. Tighter links there; the heart and the bag also sat 2px off the line. */
@media (min-width:1536px){html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(14px,1.05vw,26px)!important}html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{letter-spacing:.03em!important}}
@media (min-width:1536px) and (max-width:1719px){html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{font-size:12px!important}}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .header-wishlist-icon,html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-cart-float-inner{top:0!important}
/* 30 Dec 2026 (owner: "Make new header for this"): Design Your Own is the eleventh link, so the row sits closer together. */
@media (min-width:1280px) and (max-width:1719px){html body header#masthead#masthead #primary-menu{gap:clamp(13px,1.35vw,24px)!important}html body header#masthead#masthead #primary-menu>li>a{letter-spacing:.06em!important}}
@media (min-width:1280px) and (max-width:1535px){html body header#masthead#masthead.headroom--not-top #primary-menu:has(>li.tjs-mm-design-your-own)>li.tjs-mm-new-in{display:none!important}html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{letter-spacing:.04em!important}}
@media (min-width:1536px) and (max-width:1719px){html body header#masthead#masthead.headroom--not-top #primary-menu:has(>li.tjs-mm-design-your-own)>li.tjs-mm-about{display:none!important}}
@media (min-width:1720px){html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(13px,.9vw,20px)!important}}
@media (min-width:1024px) and (max-width:1279px){html body header#masthead#masthead.headroom--not-top #primary-menu{gap:12px!important}html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{letter-spacing:.03em!important}}
@media (max-width:1023px){html body header#masthead#masthead #primary-menu>li.tjs-mm-design-your-own{display:none!important}}
@media (prefers-reduced-motion:no-preference){#primary-menu>li.is-open>.tjs-mm>.tjs-mm-in{animation:tjsMmIn .22s ease}}
@keyframes tjsMmIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
TJSCSS
		. '</style>';
	}, 100010 );
	add_action( 'wp_footer', function () {
		if ( tjs_mm_off() ) {
			return;
		}
		echo '<script id="tjs-wide-menu-js">' . <<<'TJSJS'
(function(){'use strict';
var m=document.getElementById('primary-menu');if(!m||window.__tjsMm)return;window.__tjsMm=true;
var L=[].slice.call(m.querySelectorAll(':scope>li.tjs-mm-i')),cur=null,t=0,touch=false;
function wide(){return window.innerWidth>=1024;}
function show(li){clearTimeout(t);if(cur===li)return;hide();if(!li||!li.classList.contains('tjs-mm-has')||!wide())return;cur=li;li.classList.add('is-open');li.querySelector('.tjs-mm-b').setAttribute('aria-expanded','true');var had=[];[].forEach.call(li.querySelectorAll('img[data-src]'),function(i){var a=(i.getAttribute('data-pool')||i.getAttribute('data-src')).split(' '),b=a.filter(function(x){return had.indexOf(x)<0;}),u;b=b.length?b:a;u=b[Math.floor(Math.random()*b.length)];had.push(u);i.src=u;i.removeAttribute('data-src');});}
function hide(){clearTimeout(t);if(!cur)return;cur.classList.remove('is-open');cur.querySelector('.tjs-mm-b').setAttribute('aria-expanded','false');cur=null;}
L.forEach(function(li){var a=li.querySelector(':scope>a'),b=li.querySelector(':scope>.tjs-mm-b');
li.addEventListener('pointerenter',function(e){if(e.pointerType==='touch')return;clearTimeout(t);t=setTimeout(function(){show(li);},cur?70:130);});
li.addEventListener('pointerleave',function(e){if(e.pointerType==='touch')return;clearTimeout(t);t=setTimeout(hide,260);});
a.addEventListener('pointerdown',function(e){touch=e.pointerType==='touch';});
a.addEventListener('click',function(e){if(touch&&b&&wide()&&cur!==li){e.preventDefault();show(li);}touch=false;});
if(b)b.addEventListener('click',function(e){e.preventDefault();if(cur===li)hide();else show(li);});});
m.addEventListener('keydown',function(e){if(e.key==='Escape'&&cur){var b=cur.querySelector('.tjs-mm-b');hide();b.focus();}});
m.addEventListener('focusout',function(e){if(cur&&e.relatedTarget&&!cur.contains(e.relatedTarget))hide();});
document.addEventListener('pointerdown',function(e){if(cur&&!cur.contains(e.target))hide();});
window.addEventListener('resize',function(){if(!wide())hide();});
/* /shop/#budget opens the budget filter */
function bud(){if(location.hash!=='#budget'||!wide())return;var g=document.querySelector('.tjs-nf .g[data-k=budget]'),b=g&&g.querySelector('.gh');if(b&&!g.classList.contains('is-open')){hide();b.click();}}
window.addEventListener('hashchange',bud);window.addEventListener('load',function(){setTimeout(bud,300);});
})();
TJSJS
		. '</script>';
		if ( is_page( 'bespoke' ) && isset( $_GET['piece'] ) ) {
			echo '<script id="tjs-bespoke-start">' . <<<'TJSJS'
(function(){var q=new URLSearchParams(location.search),p=q.get('piece'),n={ring:'ring',earrings:'earrings',necklace:'pendant'}[p],s=q.get('start');if(!n)return;
var T={diamond:'I would like to start with the diamond for my '+n+'.\nShape: \nCarat: \nNatural or lab-grown: ','her-band':"I would like a women's wedding band.\nGold colour: \nRing size: ",'his-band':"I would like a men's wedding band.\nGold colour: \nRing size: ",pair:'I would like a matching pair of wedding bands.\nGold colour: \nRing sizes: ',fit:'I would like a band to fit a ring I already have.\nAbout my ring: '};
function fill(){var f=document.getElementById('forminator-module-5659');if(!f||f.getAttribute('data-tjs-start'))return;var a=f.querySelector('[name="select-1"]'),b=f.querySelector('[name="select-2"]'),t=f.querySelector('[name="textarea-1"]');if(!b||!t)return;f.setAttribute('data-tjs-start','1');
[[a,'new'],[b,p]].forEach(function(x){if(!x[0]||x[0].value)return;x[0].value=x[1];if(window.jQuery)jQuery(x[0]).trigger('change');else x[0].dispatchEvent(new Event('change',{bubbles:true}));});
if(!t.value&&T[s]){t.value=T[s];t.dispatchEvent(new Event('input',{bubbles:true}));t.dispatchEvent(new Event('change',{bubbles:true}));}}
[0,600,1800,4000].forEach(function(d){setTimeout(fill,d);});window.addEventListener('load',function(){setTimeout(fill,300);});})();
TJSJS
			. '</script>';
		}
	}, 100010 );
}
