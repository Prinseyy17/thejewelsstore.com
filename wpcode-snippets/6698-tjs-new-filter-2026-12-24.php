/**
 * TJS New filter, 2026-12-24 (owner: "Fix the filters and the tags for everything, APPLY everything with a new filter please.").
 * One filter for the shop, every category, search and budget pages, in place of the ShopBuilder side panel (widget 909fc80 of template 486):
 * budget, type, style, gold colour, gold purity, diamond shape, gemstone and natural / lab-grown. Computers: a bar of buttons above the
 * pieces, four in a row. Tablets and phones: a Filter button that opens a full screen. Numbers follow what is already chosen, and choices with no pieces are hidden.
 * Addresses: ?tjs_type=rings,earrings&tjs_gold=white-gold&tjs_budget=3000-5000. Old ?filter_... addresses are sent to the new ones.
 * The homepage block "Shop by budget" uses the same data: tjs_nf_quick().
 * A piece's choices come from its categories, its details (Gold Purity, Metal Colour, Diamond Shape, Diamond Origin, Gemstone) and, for budgets, snippet 5635.
 * Undo: deactivate (the old side panel comes back). One page without it: ?tjs_oldfilter=1.
 */
if ( ! function_exists( 'tjs_nf_on' ) ) {
	function tjs_nf_on() {
		return ! isset( $_GET['tjs_oldfilter'] ) && ! isset( $_GET['elementor-preview'] ) && ! is_admin();
	}
	/* Filter key => title, choices (address word => label). Order here = order on the page. */
	function tjs_nf_groups() {
		static $g = null;
		if ( null !== $g ) {
			return $g;
		}
		$g = array(
			'budget'  => array( 'Budget', function_exists( 'tjs_go_budgets' ) ? tjs_go_budgets() : array() ),
			'type'    => array( 'Type', array( 'rings' => 'Rings', 'earrings' => 'Earrings', 'pendants' => 'Pendants', 'necklaces' => 'Necklaces', 'bracelets' => 'Bracelets', 'bangles' => 'Bangles', 'combos' => 'Sets' ) ),
			'style'   => array( 'Style', array( 'engagement-rings' => 'Engagement', 'bridal-rings' => 'Bridal', 'wedding-bands' => 'Wedding bands', 'solitaire-rings' => 'Solitaire', 'halo' => 'Halo', 'three-stone-rings' => 'Three-stone', 'bypass-wave-rings' => 'Bypass & wave', 'floral' => 'Floral', 'pave-rings' => 'Pavé', 'statement-rings' => 'Statement', 'eternity-bands' => 'Eternity bands', 'studs-earrings' => 'Studs', 'drop-earrings' => 'Drops', 'hoops-earrings' => 'Hoops & huggies', 'heart' => 'Hearts & symbols', 'tennis' => 'Tennis', 'infinity-necklaces' => 'Infinity', 'cuffs' => 'Cuffs', 'multi-row-bracelets' => 'Multi-row' ) ),
			'gold'    => array( 'Gold colour', array( 'white-gold' => 'White gold', 'yellow-gold' => 'Yellow gold', 'rose-gold' => 'Rose gold' ) ),
			'karat'   => array( 'Gold purity', array( '18k' => '18K gold', '22k' => '22K gold' ) ),
			'shape'   => array( 'Diamond shape', array() ),
			'stone'   => array( 'Gemstone', array() ),
			'diamond' => array( 'Diamond type', array( 'natural' => 'Natural', 'lab-grown' => 'Lab-Grown' ) ),
		);
		$sh = array( 'round', 'oval', 'pear', 'marquise', 'emerald-cut', 'cushion-cut', 'radiant-cut', 'heart-cut', 'asscher-cut', 'baguette', 'kite-cut', 'trillion-cut' );
		foreach ( $sh as $s ) {
			$g['shape'][1][ $s ] = ucfirst( str_replace( '-cut', '', $s ) );
		}
		$t = taxonomy_exists( 'pa_gemstone' ) ? get_terms( array( 'taxonomy' => 'pa_gemstone', 'hide_empty' => true, 'orderby' => 'name' ) ) : array();
		$last = array();
		foreach ( is_wp_error( $t ) ? array() : $t as $x ) {
			if ( 0 === strpos( $x->slug, 'other' ) ) {
				$last[ $x->slug ] = $x->name;
			} else {
				$g['stone'][1][ $x->slug ] = $x->name;
			}
		}
		$g['stone'][1] += $last;
		return $g;
	}
	/* The stored list has its own name for each set of choices, so a changed choice is never read from an old list. */
	function tjs_nf_key() {
		return 'tjs_nf_' . substr( md5( wp_json_encode( tjs_nf_groups() ) ), 0, 12 );
	}
	/* Every piece on sale: id => list of "key:choice". Kept 10 minutes, and cleared when a piece or category changes. */
	function tjs_nf_index() {
		$out = get_transient( tjs_nf_key() );
		if ( is_array( $out ) ) {
			return $out;
		}
		$out = array();
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true, 'suppress_filters' => true ) );
		$tax = array( 'gold' => 'pa_metal-colour', 'karat' => 'pa_gold-purity', 'shape' => 'pa_diamond-shape', 'stone' => 'pa_gemstone', 'diamond' => 'pa_diamond-origin' );
		$g   = tjs_nf_groups();
		foreach ( $ids as $id ) {
			$cats = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
			$cats = is_wp_error( $cats ) ? array() : $cats;
			$same = array( 'solitaire-pendants' => 'solitaire-rings', 'floral-rings' => 'floral', 'floral-pendants' => 'floral', 'symbol-pendants' => 'heart', 'cuff-bracelets' => 'cuffs', 'cuff-bangles' => 'cuffs' );
			if ( false !== stripos( get_the_title( $id ), 'floral' ) ) {
				$cats[] = 'floral'; /* floral earrings have no category of their own */
			}
			foreach ( $cats as $c ) {
				if ( isset( $same[ $c ] ) ) {
					$cats[] = $same[ $c ];
				}
				if ( 0 === strpos( $c, 'halo-' ) ) {
					$cats[] = 'halo';
				}
				if ( 0 === strpos( $c, 'tennis-' ) ) {
					$cats[] = 'tennis';
				}
			}
			$row = array();
			foreach ( array( 'type', 'style' ) as $k ) {
				foreach ( array_intersect( array_keys( $g[ $k ][1] ), $cats ) as $c ) {
					$row[] = $k . ':' . $c;
				}
			}
			foreach ( $tax as $k => $x ) {
				$s = taxonomy_exists( $x ) ? wp_get_post_terms( $id, $x, array( 'fields' => 'slugs' ) ) : array();
				foreach ( is_wp_error( $s ) ? array() : $s as $c ) {
					if ( isset( $g[ $k ][1][ $c ] ) ) {
						$row[] = $k . ':' . $c;
					}
				}
			}
			$out[ (int) $id ] = $row;
		}
		foreach ( array_keys( $g['budget'][1] ) as $b ) {
			foreach ( tjs_go_budget_ids( $b ) as $id ) {
				if ( isset( $out[ $id ] ) ) {
					$out[ $id ][] = 'budget:' . $b;
				}
			}
		}
		set_transient( tjs_nf_key(), $out, 10 * MINUTE_IN_SECONDS );
		return $out;
	}
	foreach ( array( 'save_post_product', 'woocommerce_update_product', 'edited_product_cat', 'delete_product_cat', 'edited_pa_gemstone' ) as $tjs_h ) {
		add_action( $tjs_h, function () {
			delete_transient( tjs_nf_key() );
		}, 99 );
	}
	/* What is chosen now, from the address (or, for the Load more button, from the page it was pressed on). */
	function tjs_nf_sel( $budget = true ) {
		$q = $_GET;
		if ( function_exists( 'tjs_go_is_more' ) && tjs_go_is_more() ) {
			parse_str( (string) wp_parse_url( (string) wp_get_raw_referer(), PHP_URL_QUERY ), $q );
		}
		$s = array();
		foreach ( tjs_nf_groups() as $k => $g ) {
			if ( ( 'budget' === $k && ! $budget ) || empty( $q[ 'tjs_' . $k ] ) || ! is_string( $q[ 'tjs_' . $k ] ) ) {
				continue;
			}
			$v = array_values( array_intersect( array_map( 'strval', array_keys( $g[1] ) ), explode( ',', sanitize_text_field( wp_unslash( $q[ 'tjs_' . $k ] ) ) ) ) );
			if ( $v ) {
				$s[ $k ] = 'budget' === $k ? array_slice( $v, 0, 1 ) : $v;
			}
		}
		return $s;
	}
	function tjs_nf_ids( $sel ) {
		$ids = array();
		foreach ( tjs_nf_index() as $id => $row ) {
			foreach ( $sel as $k => $v ) {
				$hit = false;
				foreach ( $v as $x ) {
					if ( in_array( $k . ':' . $x, $row, true ) ) {
						$hit = true;
						break;
					}
				}
				if ( ! $hit ) {
					continue 2;
				}
			}
			$ids[] = $id;
		}
		return $ids;
	}
	/* The list itself. Budgets are applied by snippet 5635, which runs after this. */
	$tjs_nq = function ( $q ) {
		if ( ! tjs_nf_on() && ! ( function_exists( 'tjs_go_is_more' ) && tjs_go_is_more() ) ) {
			return;
		}
		$s = tjs_nf_sel( false );
		if ( $s ) {
			$ids = tjs_nf_ids( $s );
			$had = array_filter( (array) $q->get( 'post__in' ) );
			$ids = $had ? array_values( array_intersect( $had, $ids ) ) : $ids;
			$q->set( 'post__in', $ids ? $ids : array( 0 ) );
		}
	};
	add_action( 'woocommerce_product_query', $tjs_nq, 40 );
	add_action( 'pre_get_posts', function ( $q ) use ( $tjs_nq ) {
		if ( function_exists( 'tjs_go_is_more' ) && tjs_go_is_more() && in_array( 'product', (array) $q->get( 'post_type' ), true ) && ! $q->get( 'tjs_map' ) && (int) $q->get( 'posts_per_page' ) > 0 ) {
			$tjs_nq( $q );
		}
	}, 40 );
	/* Old filter addresses */
	add_action( 'template_redirect', function () {
		if ( ! tjs_nf_on() || ! function_exists( 'tjs_is_listing' ) || ! tjs_is_listing() ) {
			return;
		}
		$m = array( 'filter_metal-colour' => 'gold', 'filter_gold-purity' => 'karat', 'filter_diamond-shape' => 'shape', 'filter_diamond-origin' => 'diamond' );
		$a = array();
		foreach ( $m as $o => $k ) {
			if ( ! empty( $_GET[ $o ] ) && is_string( $_GET[ $o ] ) ) {
				$a[ 'tjs_' . $k ] = sanitize_text_field( wp_unslash( $_GET[ $o ] ) );
			}
		}
		if ( $a ) {
			$u = remove_query_arg( array_merge( array_keys( $m ), array_map( function ( $o ) {
				return str_replace( 'filter_', 'query_type_', $o );
			}, array_keys( $m ) ), array( 'product_cat', 'min_price', 'max_price', 'rtsb_active_filter' ) ) );
			wp_safe_redirect( add_query_arg( $a, $u ), 302 );
			exit;
		}
	}, 5 );
	/* The pieces of this page before any filter */
	function tjs_nf_base() {
		$all = array_keys( tjs_nf_index() );
		$o   = is_product_taxonomy() ? get_queried_object() : null;
		if ( $o && isset( $o->term_id ) ) {
			$t = get_objects_in_term( array_merge( array( $o->term_id ), (array) get_term_children( $o->term_id, $o->taxonomy ) ), $o->taxonomy );
			return array_values( array_intersect( $all, array_map( 'intval', is_wp_error( $t ) ? array() : $t ) ) );
		}
		if ( is_search() ) {
			global $wp_query, $wpdb;
			$in  = array_map( 'absint', array_filter( (array) $wp_query->get( 'post__in' ) ) );
			$sql = str_replace( " AND {$wpdb->posts}.ID IN (" . implode( ',', $in ) . ')', '', (string) $wp_query->request );
			$sql = preg_replace( array( '/\bSQL_CALC_FOUND_ROWS\b/', '/\sLIMIT\s+\d+\s*(,\s*\d+)?\s*$/i' ), '', trim( $sql ) );
			return $sql ? array_values( array_intersect( $all, array_map( 'intval', (array) $wpdb->get_col( $sql ) ) ) ) : $all;
		}
		return $all;
	}
	function tjs_nf_mark( $k, $v, $l ) {
		if ( 'gold' === $k ) {
			$c = array( 'white-gold' => '#F7F8F8,#A9B3B2', 'yellow-gold' => '#F7DE8A,#C9922E', 'rose-gold' => '#F6CDB9,#C9826B' );
			return '<i class="dot" style="background:linear-gradient(135deg,' . $c[ $v ] . ')"></i>';
		}
		if ( 'shape' === $k && function_exists( 'tjs_go_shape_paths' ) ) {
			$p = tjs_go_shape_paths();
			$p += array( 'Kite' => 'M50 6L80 40L50 94L20 40Z', 'Trillion' => 'M50 88C34 74 16 46 10 18C36 10 64 10 90 18C84 46 66 74 50 88Z' );
			if ( isset( $p[ $l ] ) ) {
				return '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path d="' . esc_attr( $p[ $l ] ) . '"/><path class="t" d="' . esc_attr( $p[ $l ] ) . '" transform="translate(50 50) scale(.5) translate(-50 -50)"/></svg>';
			}
		}
		return '';
	}
	function tjs_nf_options( $k, $g, $on ) {
		$h = '';
		foreach ( $g[1] as $v => $l ) {
			$v  = (string) $v;
			$h .= '<label class="o"><input type="checkbox" name="tjs_' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '"' . checked( in_array( $v, $on, true ), true, false ) . '><span>' . tjs_nf_mark( $k, $v, $l ) . '<b>' . esc_html( $l ) . '</b><em></em></span></label>';
		}
		return $h;
	}
	function tjs_nf_data( $base ) {
		$ix = tjs_nf_index();
		$t  = array();
		$p  = array();
		foreach ( $base as $id ) {
			$r = array();
			foreach ( $ix[ $id ] as $x ) {
				if ( ! isset( $t[ $x ] ) ) {
					$t[ $x ] = count( $t );
				}
				$r[] = $t[ $x ];
			}
			$p[] = $r;
		}
		return array( 't' => array_keys( $t ), 'p' => $p );
	}
	function tjs_nf_bar() {
		$sel = tjs_nf_sel();
		$h   = '<div class="tjs-nf" data-nf="' . esc_attr( wp_json_encode( tjs_nf_data( tjs_nf_base() ) ) ) . '"><button type="button" class="nf-open" aria-haspopup="dialog"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg><span>Filter pieces</span></button>';
		$h  .= '<div class="nf-box"><div class="nf-head"><strong>Filter pieces</strong><button type="button" class="nf-x" aria-label="Close filter">×</button></div><div class="nf-gs" role="group" aria-label="Filter pieces">';
		foreach ( tjs_nf_groups() as $k => $g ) {
			if ( ! $g[1] ) {
				continue;
			}
			$h .= '<div class="g" data-k="' . esc_attr( $k ) . '"><button type="button" class="gh" aria-expanded="false" aria-controls="nf-' . esc_attr( $k ) . '"><span>' . esc_html( $g[0] ) . '</span><i class="n"></i></button><div class="gp" id="nf-' . esc_attr( $k ) . '" role="group" aria-label="' . esc_attr( $g[0] ) . '">' . tjs_nf_options( $k, $g, isset( $sel[ $k ] ) ? $sel[ $k ] : array() ) . ( 'budget' === $k ? '<p>Includes the 9K gold and smaller diamond versions of each design.</p>' : '' ) . '</div></div>';
		}
		$h .= '</div><div class="nf-foot"><button type="button" class="nf-clear">Clear</button><button type="button" class="nf-show">Show pieces</button></div></div><div class="nf-chips" aria-label="Chosen filters"></div><p class="nf-live screen-reader-text" role="status" aria-live="polite"></p></div>';
		return $h;
	}
	add_filter( 'elementor/widget/render_content', function ( $html, $w ) {
		return '909fc80' === $w->get_id() && tjs_nf_on() && ! wp_doing_ajax() && ( is_shop() || is_product_taxonomy() || is_search() ) ? tjs_nf_bar() : $html;
	}, 99, 2 );
	/* Design types (owner, 24 Dec: "Yes, set them up"): a row of photo links under the heading of each main category and its types.
	 * Group page => types (category address word => label, piece whose photo is shown, own picture if it has one: rings are all on teal satin, owner 29 Dec). A type with no pieces on sale is left out. */
	function tjs_ty_groups() {
		return array(
			'rings'         => array( 'All rings', array( 'bridal-rings' => array( 'Bridal', 5204 ), 'solitaire-rings' => array( 'Solitaire', 5025, 7339 ), 'halo-rings' => array( 'Halo', 5219, 7340 ), 'three-stone-rings' => array( 'Three-stone', 5891 ), 'bypass-wave-rings' => array( 'Bypass & wave', 4939 ), 'floral-rings' => array( 'Floral', 6472 ), 'pave-rings' => array( 'Pavé', 5009, 7341 ), 'statement-rings' => array( 'Statement', 5681 ), 'color-stone-rings' => array( 'Gemstone', 5936 ) ) ),
			'wedding-bands' => array( 'All bands', array( 'eternity-bands' => array( 'Eternity bands', 6470 ), 'bridal-rings' => array( 'Bridal rings', 5204 ) ) ),
			'earrings'      => array( 'All earrings', array( 'studs-earrings' => array( 'Studs', 4864, 7344 ), 'halo-earrings' => array( 'Halo', 6468 ), 'drop-earrings' => array( 'Drops', 5029, 7345 ), 'hoops-earrings' => array( 'Hoops & huggies', 4990, 7346 ) ) ),
			'pendants'      => array( 'All pendants', array( 'solitaire-pendants' => array( 'Solitaire', 4953, 7347 ), 'halo-pendants' => array( 'Halo', 6025, 6720 ), 'floral-pendants' => array( 'Floral', 5222, 7348 ), 'symbol-pendants' => array( 'Hearts & symbols', 5003, 6602 ) ) ),
			'necklaces'     => array( 'All necklaces', array( 'tennis-necklaces' => array( 'Tennis', 4961, 6719 ), 'infinity-necklaces' => array( 'Infinity', 4923, 7349 ) ) ),
			'bracelets'     => array( 'All bracelets', array( 'tennis-bracelets' => array( 'Tennis', 5053, 7350 ), 'cuff-bracelets' => array( 'Cuffs', 5132, 6721 ), 'multi-row-bracelets' => array( 'Multi-row', 4846, 7351 ) ) ),
			'bangles'       => array( 'All bangles', array( '22k-gold-bangles' => array( '22K gold', 5923 ), 'cuff-bangles' => array( 'Cuffs', 5132, 6721 ) ) ),
		);
	}
	/* 30 Dec 2026 (owner: "Keep this all as Eternity Bands instead"): the two old band types now open Eternity Bands. */
	add_action( 'template_redirect', function () {
		if ( function_exists( 'is_product_category' ) && is_product_category( array( 'half-eternity-bands', 'diamond-bands' ) ) ) {
			$to = get_term_link( 'eternity-bands', 'product_cat' );
			if ( ! is_wp_error( $to ) ) {
				wp_safe_redirect( $to, 301 );
				exit;
			}
		}
	}, 1 );
	function tjs_ty_row( $now ) {
		foreach ( tjs_ty_groups() as $top => $g ) {
			if ( $now !== $top && ! isset( $g[1][ $now ] ) ) {
				continue;
			}
			$h = '';
			foreach ( $g[1] as $slug => $t ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( ! $term || $term->count < 1 ) {
					continue;
				}
				$img = wp_get_attachment_image( (int) ( $t[2] ?? get_post_thumbnail_id( $t[1] ) ), 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'eager', 'sizes' => '130px' ) );
				$h  .= '<a href="' . esc_url( get_term_link( $term ) ) . '"' . ( $slug === $now ? ' aria-current="page"' : '' ) . '><i>' . $img . '</i><span>' . esc_html( $t[0] ) . '</span></a>';
			}
			if ( ! $h ) {
				return '';
			}
			$all = $now === $top ? '' : '<a class="all" href="' . esc_url( get_term_link( $top, 'product_cat' ) ) . '"><i>All</i><span>' . esc_html( $g[0] ) . '</span></a>';
			return '<nav class="tjs-ty" aria-label="Shop by type"><div>' . $all . $h . '</div>' . ( $all ? '<script>(function(n){var a=n&&n.querySelector("[aria-current]"),d=n&&n.firstChild;if(a&&d)d.scrollLeft=a.offsetLeft-d.offsetLeft-(d.clientWidth-a.offsetWidth)/2;})(document.currentScript.parentNode)</script>' : '' ) . '</nav>'; /* phones: open on the current type */
		}
		return '';
	}
	add_action( 'template_redirect', function () {
		if ( ! tjs_nf_on() || ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
			return;
		}
		$o = get_queried_object();
		$r = $o && isset( $o->slug ) ? tjs_ty_row( $o->slug ) : '';
		if ( $r ) {
			ob_start( function ( $html ) use ( $r ) {
				$new = preg_replace_callback( '#<header class="tjs-page-heading tjs-archive-heading">.*?</header>#s', function ( $m ) use ( $r ) {
					return $m[0] . $r;
				}, $html, 1 );
				return is_string( $new ) ? $new : $html;
			} );
		}
	}, -1 );
	/* Homepage "Shop by budget": budgets only, each a plain link (owner, 24 Dec: "only the Budget please"). */
	function tjs_nf_quick() {
		$h = '<nav class="tjs-nq" aria-label="Shop by budget">';
		foreach ( tjs_go_budget_links() as $l ) {
			$h .= '<a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
		}
		return $h . '</nav>';
	}
	add_action( 'wp_head', function () {
		if ( ! tjs_nf_on() || ! ( is_front_page() || ( function_exists( 'tjs_is_listing' ) && tjs_is_listing() ) ) ) {
			return;
		}
		echo '<style id="tjs-nf-css">' . <<<'TJSCSS'
.tjs-nf,.tjs-nq,.tjs-nfd{--g:#0B574C;--d:#173B38;--l:rgba(11,87,76,.28);font-family:"DM Sans",system-ui,sans-serif;color:var(--d)}
.tjs-nf *,.tjs-nq *,.tjs-nfd *{box-sizing:border-box}
html body :is(.tjs-nf,.tjs-nq,.tjs-nfd) .o{position:relative;display:inline-flex;margin:0;padding:0;cursor:pointer}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o[hidden]{display:none!important}
html body :is(.tjs-nf,.tjs-nq,.tjs-nfd) .o input{position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;cursor:pointer;appearance:none}
html body :is(.tjs-nf,.tjs-nq,.tjs-nfd) .o>span{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;border:1px solid var(--l);border-radius:999px;background:#fff;font-size:15px;line-height:1.2;color:var(--d);transition:background .15s,border-color .15s}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o b{font-weight:500}:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o em{font-style:normal;font-size:13px;color:#5F706C}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o:hover>span{border-color:var(--g);background:#F3F8F5}
html body :is(.tjs-nf,.tjs-nq,.tjs-nfd) .o input:checked+span{background:var(--g);border-color:var(--g);color:#fff}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o input:checked+span em{color:#CFE4DD}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .o input:focus-visible+span{outline:3px solid #B8873C;outline-offset:2px}
:is(.tjs-nf,.tjs-nq,.tjs-nfd) .dot{flex:none;width:18px;height:18px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.14)}
:is(.tjs-nf,.tjs-nfd) .o svg{flex:none;width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:5;stroke-linejoin:round}:is(.tjs-nf,.tjs-nfd) .o svg .t{stroke-width:5;opacity:.5}
html body :is(.tjs-nf,.tjs-nfd) button{font-family:inherit;text-transform:none;letter-spacing:0;box-shadow:none;cursor:pointer}
:is(.tjs-nf,.tjs-nfd) .g[hidden]{display:none!important}
.tjs-nf .nf-chips{display:flex;flex-wrap:wrap;align-items:center;gap:8px}.tjs-nf .nf-chips:empty{display:none}
html body .tjs-nf .nf-chips button{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 14px;border:1px solid var(--d);border-radius:999px;background:#fff;color:var(--d);font-size:14px;font-weight:600}
html body .tjs-nf .nf-chips button:hover{background:#F3F8F5;color:var(--d)}
html body .tjs-nf .nf-chips button.all{border-color:transparent;background:none;color:var(--g);text-decoration:underline;text-underline-offset:4px}
.tjs-ty{margin:30px 44px 0;font-family:"DM Sans",system-ui,sans-serif}
.tjs-ty>div{display:flex;flex-wrap:wrap;justify-content:center;gap:18px 8px}
html body .tjs-ty a{display:flex;flex:none;flex-direction:column;align-items:center;gap:10px;width:116px;color:#173B38!important;font-size:15px;font-weight:600;line-height:1.3;text-align:center;text-decoration:none!important}
.tjs-ty i{display:flex;align-items:center;justify-content:center;width:92px;height:92px;overflow:hidden;border-radius:50%;background:#FFFDF8;box-shadow:0 0 0 1px rgba(217,177,84,.6);font-style:normal;transition:box-shadow .15s}
html body .tjs-ty i img{display:block;width:100%!important;height:100%!important;max-width:none!important;object-fit:cover!important;border-radius:0!important}
html body .tjs-ty a[aria-current] span{color:#0B574C;text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:5px}
html body .tjs-ty a:focus-visible{outline:3px solid #B8873C;outline-offset:4px;border-radius:12px}
@media (max-width:767px){.tjs-ty{margin:20px 0 4px}.tjs-ty>div{flex-wrap:nowrap;justify-content:safe center;gap:8px;overflow-x:auto;scrollbar-width:none;padding:7px 15px 8px;scroll-padding:0 15px}.tjs-ty>div::-webkit-scrollbar{display:none}html body .tjs-ty a{width:88px;gap:8px;font-size:14px}.tjs-ty i{width:70px;height:70px}}
/* 29 Dec 2026 (owner: "add some creative flare" on hover): the picture lifts and zooms, a gold ring draws itself round it, light sweeps across like a facet catching light, a sparkle pops and the name gets a gold line. Same on keyboard focus; a small press on phones; no movement for people who ask for less motion. */
@property --tyr{syntax:"<angle>";inherits:false;initial-value:0deg}
html body .tjs-ty a{--d:92px;position:relative}
.tjs-ty i{position:relative;transition:transform .45s cubic-bezier(.2,.8,.3,1.2),box-shadow .35s}
html body .tjs-ty i img{transition:transform .9s cubic-bezier(.2,.7,.2,1)!important}
.tjs-ty i::after{content:"";position:absolute;inset:-20%;background:linear-gradient(115deg,transparent 42%,rgba(255,255,255,.18) 46%,rgba(255,255,255,.78) 50%,rgba(255,255,255,.18) 54%,transparent 58%);transform:translateX(-75%);pointer-events:none}
.tjs-ty a::before{content:"";position:absolute;top:-6px;left:50%;box-sizing:border-box;width:calc(var(--d) + 12px);height:calc(var(--d) + 12px);margin-left:calc(var(--d) / -2 - 6px);border-radius:50%;background:conic-gradient(from -40deg,#8F6420,#F6DD98 calc(var(--tyr) * .45),#C99A2E var(--tyr),transparent var(--tyr));-webkit-mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));transition:--tyr .7s cubic-bezier(.4,0,.2,1),transform .45s cubic-bezier(.2,.8,.3,1.2);pointer-events:none}
.tjs-ty a::after{content:"";position:absolute;z-index:1;top:-7px;left:50%;width:24px;height:24px;margin-left:calc(var(--d) * .26);background:linear-gradient(135deg,#FFF6D6,#E2B64E 55%,#B8873C);clip-path:polygon(50% 0,58% 42%,100% 50%,58% 58%,50% 100%,42% 58%,0 50%,42% 42%);transform:translateY(0) scale(0) rotate(-90deg);transition:transform .3s;pointer-events:none}
.tjs-ty a span{padding-bottom:5px;background:linear-gradient(90deg,#B8873C,#E2B64E,#B8873C) 50% 100%/0 2px no-repeat;transition:background-size .4s,color .3s}
@media (hover:hover){html body .tjs-ty a:hover i{box-shadow:0 0 0 1px rgba(217,177,84,.6),0 16px 26px -10px rgba(4,50,44,.55);transform:translateY(-6px)}
html body .tjs-ty a:hover i img{transform:scale(1.17) rotate(-3deg)}
html body .tjs-ty a:hover i::after{transform:translateX(75%);transition:transform .85s .12s ease-in-out}
html body .tjs-ty a:hover::before{--tyr:360deg;transform:translateY(-6px)}
html body .tjs-ty a:hover::after{transform:translateY(-6px) scale(1) rotate(0deg);transition:transform .55s .42s cubic-bezier(.3,1.7,.5,1)}
html body .tjs-ty a:hover span{color:#0B574C;background-size:72% 2px}}
html body .tjs-ty a:focus-visible i img{transform:scale(1.17) rotate(-3deg)}html body .tjs-ty a:focus-visible i::after{transform:translateX(75%);transition:transform .85s .12s ease-in-out}
html body .tjs-ty a:focus-visible::before{--tyr:360deg}html body .tjs-ty a:focus-visible::after{transform:translateY(0) scale(1) rotate(0deg)}html body .tjs-ty a:focus-visible span{background-size:72% 2px}
html body .tjs-ty a[aria-current]::before{display:none}html body .tjs-ty a[aria-current] i{box-shadow:0 0 0 3px #FFFDF8,0 0 0 6px #0B574C}html body .tjs-ty a[aria-current] span{background:none}
html body .tjs-ty a.all i::after{display:none}
html body .tjs-ty a:active i{transform:scale(.94);transition-duration:.12s}
@media (max-width:767px){html body .tjs-ty a{--d:70px}}
@media (prefers-reduced-motion:reduce){html body .tjs-ty a i,html body .tjs-ty a i img,html body .tjs-ty a::before,html body .tjs-ty a::after{transform:none!important;transition:none!important}html body .tjs-ty i::after,html body .tjs-ty a::after{display:none}}
/* the bar stays at the top of the list, and its open choices sit above the pieces */
html body .elementor-486 .elementor-element.elementor-element-df2ea54{position:relative!important;top:auto!important;z-index:40!important}
/* loading: grey cards hold the place of the pieces on their way */
.rtsb-products-container.nf-wait{pointer-events:none}.rtsb-products-container.nf-wait :is(.rtsb-row>.rtsb-product,.rtsb-load-more,.nf-prog){display:none!important}
.nf-sk{display:flex;min-width:0}.nf-sk>span{display:flex;flex:1;flex-direction:column;min-width:0;padding:6px 6px 22px;border:1px solid rgba(217,177,84,.28);border-radius:20px;background:#FFFDF8}
.nf-sk i,.nf-sk b{display:block;border-radius:10px;background:#EFE9DC linear-gradient(100deg,transparent 30%,rgba(255,255,255,.75) 50%,transparent 70%) 150% 0/220% 100% no-repeat;animation:nfShine 1.3s ease-in-out infinite}
.nf-sk i{flex:1 0 auto;aspect-ratio:9/10;border-radius:14px}.nf-sk b{flex:none;height:14px;margin:26px auto 0;width:78%}.nf-sk b+b{margin-top:10px;width:54%}.nf-sk b+b+b{height:18px;margin:30px 10px 0;width:38%}
@keyframes nfShine{to{background-position:-60% 0}}
.rtsb-products-container .rtsb-product-img{background:#F3EEE3}
.rtsb-products-container .rtsb-product.nf-in{animation:nfIn .4s ease-out both!important}@keyframes nfIn{from{opacity:0;transform:translateY(10px)}}
.nf-prog{grid-column:1/-1;max-width:280px;margin:34px auto 0;text-align:center;font:500 15px/1.5 "DM Sans",system-ui,sans-serif;color:#45605B}.nf-prog p{margin:0 0 10px!important}
.nf-prog div{height:4px;overflow:hidden;border-radius:4px;background:rgba(11,87,76,.16)}.nf-prog div i{display:block;height:100%;border-radius:4px;background:#0B574C;transition:width .4s}
.nf-prog .er{margin:12px 0 0!important;color:#8A2A1C;font-weight:600}
html body .rtsb-load-more button[aria-busy=true]{opacity:1!important;cursor:progress}
html body :is(.tjs-nf .gh,.tjs-nf .nf-chips button,.rtsb-load-more button,.tjs-nq a):active{transform:scale(.97)}
.tjs-nf .nf-live{position:absolute}
html body .tjs-metal-bar+.tjs-budget,html body nav.tjs-budget{display:none!important}
@media (min-width:1024px){
html body .elementor-486 .elementor-element-489072c>.elementor-container{flex-wrap:wrap}
html body .elementor-486 .elementor-element.elementor-element-df2ea54,html body .elementor-486 .elementor-element.elementor-element-a59823d{width:100%!important;max-width:100%!important;flex:0 0 100%!important}
html body .elementor-486 .elementor-element-df2ea54>.elementor-widget-wrap{padding-bottom:0!important}
html body.woocommerce .elementor-486 .rtsb-products-container .rtsb-row.rtsb-row{grid-template-columns:repeat(3,minmax(0,1fr))!important}
.tjs-nf .nf-open,.tjs-nf .nf-head,.tjs-nf .nf-foot{display:none!important}
.tjs-nf{position:relative;z-index:30;margin:0 13px 14px;padding:14px 16px;border:1px solid rgba(217,177,84,.45);border-radius:18px;background:rgba(255,253,248,.94)}
.tjs-nf .nf-gs{display:flex;flex-wrap:wrap;gap:8px}
.tjs-nf .g{position:relative}
html body .tjs-nf .gh{display:inline-flex;align-items:center;gap:9px;min-height:46px;padding:0 16px;border:1px solid var(--l);border-radius:999px;background:#fff;color:var(--d);font-size:15px;font-weight:600;line-height:1.2}
html body .tjs-nf .gh::after{content:"";width:7px;height:7px;margin-top:-4px;border-right:2px solid var(--g);border-bottom:2px solid var(--g);transform:rotate(45deg)}
html body .tjs-nf .gh[aria-expanded=true]::after{margin-top:4px;transform:rotate(-135deg)}
html body .tjs-nf .gh:hover,html body .tjs-nf .gh[aria-expanded=true],html body .tjs-nf .has .gh{border-color:var(--g);background:#F3F8F5;color:var(--d)}
html body .tjs-nf .gh:focus-visible{outline:3px solid #B8873C;outline-offset:2px}
.tjs-nf .gh .n:empty{display:none}.tjs-nf .gh .n{min-width:20px;padding:3px 5px;border-radius:999px;background:var(--g);color:#fff;font:700 12px/1.2 "DM Sans",sans-serif;text-align:center}
.tjs-nf .gp{display:none;position:absolute;left:0;top:calc(100% + 10px);z-index:40;width:max-content;max-width:430px;padding:18px;border:1px solid rgba(217,177,84,.6);border-radius:16px;background:#FFFDF8;box-shadow:0 18px 44px rgba(23,59,56,.18)}
.tjs-nf .is-open .gp{display:flex;flex-wrap:wrap;gap:8px}
.tjs-nf .g.end .gp{left:auto;right:0}
.tjs-nf .gp p{flex:1 1 100%;width:0;min-width:100%;margin:6px 0 0;font-size:14px;line-height:1.45;color:#4F625E}
.tjs-nf .nf-chips{margin-top:12px}
}
@media (min-width:1280px){html body.woocommerce .elementor-486 .rtsb-products-container .rtsb-row.rtsb-row{grid-template-columns:repeat(4,minmax(0,1fr))!important}}
@media (max-width:1023px){
.tjs-nf .nf-box{display:none}
html body .tjs-nf .nf-open{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:50px;border:1px solid var(--d);border-radius:999px;background:#fff;color:var(--d);font-size:16px;font-weight:700}
.tjs-nf .nf-open svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round}
.tjs-nf{padding:0 15px}.tjs-nf .nf-chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:10px -15px 0;padding:2px 15px 4px}.tjs-nf .nf-chips::-webkit-scrollbar{display:none}.tjs-nf .nf-chips button{flex:none}
html body .elementor-486 .elementor-element-df2ea54,html body .elementor-486 .elementor-element-df2ea54>.elementor-widget-wrap{background:none!important;border:0!important;box-shadow:none!important}
}
.tjs-nfd{width:100%;max-width:560px;height:100%;max-height:none;margin:0 auto 0 0;padding:0;border:0;background:#FFFDF8}
.tjs-nfd::backdrop{background:rgba(8,40,36,.5)}
.tjs-nfd .nf-box{display:flex;flex-direction:column;height:100%}
.tjs-nfd .nf-head{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #E6DCC8;font-size:20px}
html body .tjs-nfd .nf-x{width:46px;height:46px;min-height:0;padding:0;border:1px solid var(--l);border-radius:50%;background:#fff;color:var(--d);font-size:26px;line-height:1}
.tjs-nfd .nf-gs{flex:1;overflow-y:auto;overscroll-behavior:contain;padding:0 20px 20px}
.tjs-nfd .g{border-bottom:1px solid #E6DCC8}
html body .tjs-nfd .gh{display:flex;align-items:center;gap:10px;width:100%;min-height:56px;padding:0;border:0;border-radius:0;background:none;color:var(--d);font-size:17px;font-weight:700;text-align:left}
html body .tjs-nfd .gh::after{content:"";width:8px;height:8px;margin:-4px 6px 0 auto;border-right:2px solid var(--g);border-bottom:2px solid var(--g);transform:rotate(45deg)}
html body .tjs-nfd .gh[aria-expanded=true]::after{margin-top:4px;transform:rotate(-135deg)}
.tjs-nfd .gh .n:empty{display:none}.tjs-nfd .gh .n{min-width:22px;padding:4px 6px;border-radius:999px;background:var(--g);color:#fff;font:700 12px/1.2 "DM Sans",sans-serif;text-align:center}
.tjs-nfd .gp{display:none;flex-wrap:wrap;gap:8px;padding:2px 0 18px}.tjs-nfd .is-open .gp{display:flex}
.tjs-nfd .gp p{flex:1 1 100%;margin:4px 0 0;font-size:14px;line-height:1.45;color:#4F625E}
.tjs-nfd .nf-foot{display:flex;gap:10px;padding:12px 20px calc(14px + env(safe-area-inset-bottom,0px));border-top:1px solid #E6DCC8;background:#FFFDF8}
html body .tjs-nfd .nf-foot button{min-height:50px;padding:0 22px;border-radius:999px;font-size:16px;font-weight:700}
html body .tjs-nfd .nf-clear{border:1px solid var(--d);background:#fff;color:var(--d)}
html body .tjs-nfd .nf-show{flex:1;border:0;background:var(--g);color:#fff}
.tjs-nq{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:24px}
html body .tjs-nq a{display:flex;align-items:center;justify-content:center;min-height:84px;padding:12px 14px;border:1px solid var(--l);border-radius:18px;background:#fff;color:var(--d)!important;font-size:19px;font-weight:600;line-height:1.3;text-align:center;text-decoration:none!important;transition:background .15s,border-color .15s}
html body .tjs-nq a:hover{border-color:var(--g);background:#F3F8F5}html body .tjs-nq a:focus-visible{outline:3px solid #B8873C;outline-offset:2px}
@media (max-width:767px){.tjs-nq{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}html body .tjs-nq a{min-height:72px;font-size:16px}}
@media (prefers-reduced-motion:reduce){:is(.tjs-nf,.tjs-nq,.tjs-nfd,.nf-prog) *{transition:none!important}.nf-sk i,.nf-sk b,.rtsb-products-container .rtsb-product.nf-in{animation:none!important}}
TJSCSS
		. '</style>';
	}, 100030 );
	add_action( 'wp_footer', function () {
		if ( ! tjs_nf_on() || ! ( is_front_page() || ( function_exists( 'tjs_is_listing' ) && tjs_is_listing() ) ) ) {
			return;
		}
		echo '<script id="tjs-nf-js">' . <<<'TJSJS'
(function(){
function all(s,r){return [].slice.call((r||document).querySelectorAll(s));}
function read(el){var D=JSON.parse(el.getAttribute('data-nf'));return D.p.map(function(r){return r.map(function(k){return D.t[k];});});}
function chosen(root){var s={};all('.o input:checked',root).forEach(function(i){var k=i.name.slice(4);(s[k]=s[k]||[]).push(i.value);});return s;}
function hit(p,s,skip){for(var k in s){if(k!==skip&&!s[k].some(function(v){return p.indexOf(k+':'+v)>-1;}))return false;}return true;}
function count(root,P){var s=chosen(root),n=P.filter(function(p){return hit(p,s);}).length;
all('[data-k]',root).forEach(function(g){var k=g.getAttribute('data-k'),shown=0,on=0;all('.o',g).forEach(function(o){var i=o.querySelector('input'),v=k+':'+i.value,c=P.filter(function(p){return p.indexOf(v)>-1&&hit(p,s,k);}).length;o.querySelector('em').textContent=c;o.hidden=!c&&!i.checked;if(!o.hidden)shown++;if(i.checked)on++;});
if(g.classList.contains('g')){g.hidden=shown<2&&!on;g.classList.toggle('has',!!on);g.querySelector('.n').textContent=on||'';}});return n;}
function one(i){if(i.name==='tjs_budget'&&i.checked)all('input[name=tjs_budget]',i.closest('[data-k]')).forEach(function(x){if(x!==i)x.checked=false;});}
function put(u,s){Array.from(u.searchParams.keys()).forEach(function(k){if(/^tjs_(budget|type|style|gold|karat|shape|stone|diamond)$/.test(k)||k==='nc'||k==='paged')u.searchParams.delete(k);});for(var k in s)u.searchParams.set('tjs_'+k,s[k].join(','));return u.href.replace(/%2C/g,',');}
function bones(row,n){var o=[],m=row.querySelector('.rtsb-product'),pad=m?getComputedStyle(m):null;pad=pad?pad.paddingTop+' '+pad.paddingRight+' '+pad.paddingBottom+' '+pad.paddingLeft:'0';for(var i=0;i<n;i++){var e=document.createElement('div');e.className='nf-sk';e.setAttribute('aria-hidden','true');e.style.padding=pad;e.innerHTML='<span><i></i><b></b><b></b><b></b></span>';row.appendChild(e);o.push(e);}return o;}
function word(n){return n+(n===1?' piece':' pieces');}
/* homepage */
/* shop, categories, search */
var f=document.querySelector('.tjs-nf');if(!f)return;
var P=read(f),box=f.querySelector('.nf-box'),chips=f.querySelector('.nf-chips'),live=f.querySelector('.nf-live'),opener=f.querySelector('.nf-open'),dg=null,busy=0;
function wide(){return matchMedia('(min-width:1024px)').matches;}
function paint(){var n=count(box,P),k=0;chips.textContent='';
if(!dg||!dg.open){all('.o input:checked',box).forEach(function(i){k++;var b=document.createElement('button');b.type='button';b.textContent=i.parentNode.querySelector('b').textContent+' ×';b.setAttribute('aria-label','Remove '+i.parentNode.querySelector('b').textContent);b.onclick=function(){i.checked=false;paint();apply();};chips.appendChild(b);});
if(k){var c=document.createElement('button');c.type='button';c.className='all';c.textContent='Clear all';c.onclick=clear;chips.appendChild(c);}
opener.querySelector('span').textContent=k?'Filter pieces ('+k+')':'Filter pieces';}
box.querySelector('.nf-show').textContent='Show '+word(n);return n;}
function clear(){all('.o input:checked',box).forEach(function(i){i.checked=false;});var n=paint();if(!dg||!dg.open)apply();return n;}
var sorted=0;
function address(){var u=new URL(location.href),s=document.querySelector('select.orderby');u.pathname=u.pathname.replace(/\/page\/\d+\/?$/,'/');u.hash='';if(s&&sorted){if(/^(menu_order|relevance)$/.test(s.value))u.searchParams.delete('orderby');else u.searchParams.set('orderby',s.value);}return put(u,chosen(box));}
function apply(){var href=address(),n=count(box,P),me=++busy,grid=document.querySelector('.rtsb-products-container');
var row=grid&&grid.querySelector('.rtsb-row');if(!row||!window.jQuery){location.assign(href);return;}
all('.nf-sk',row).forEach(function(e){e.remove();});grid.classList.add('nf-wait');grid.setAttribute('aria-busy','true');bones(row,Math.min(n,12));live.textContent='Loading '+word(n);
jQuery.ajax({url:href,dataType:'html',timeout:20000}).done(function(h,t,x){if(me!==busy)return;var d=new DOMParser().parseFromString(h,'text/html'),g=d.querySelector('.rtsb-products-container');
if(!g||!d.querySelector('.tjs-nf')){location.assign(href);return;}
grid.innerHTML=g.innerHTML;['data-rtsb-ajax','data-rtsb-posts'].forEach(function(a){if(g.hasAttribute(a))grid.setAttribute(a,g.getAttribute(a));});
all('.rtsb-content-loader',grid).forEach(function(e){e.classList.remove('element-loading','rtsb-pre-loader');});all('.rtsb-elements-loading',grid).forEach(function(e){e.remove();});
var a=document.querySelector('.rtsb-archive-result-count'),b=d.querySelector('.rtsb-archive-result-count');if(a&&b)a.innerHTML=b.innerHTML;
history.pushState({nf:1},'',href);live.textContent=word(n)+' found';grid.classList.remove('nf-wait');grid.removeAttribute('aria-busy');fresh(all('.rtsb-row>.rtsb-product',grid));prog();}).fail(function(){if(me===busy)location.assign(href);});}
function fresh(L){L.forEach(function(e,i){e.classList.add('nf-in');e.style.animationDelay=Math.min(i,8)*35+'ms';setTimeout(function(){e.classList.remove('nf-in');e.style.animationDelay='';},1000);});}
function prog(err){var grid=document.querySelector('.rtsb-products-container'),m=grid&&grid.querySelector('.rtsb-load-more');if(!m)return;var p=grid.querySelector('.nf-prog'),c=all('.rtsb-row>.rtsb-product',grid).length,n=count(box,P);if(!p){p=document.createElement('div');p.className='nf-prog';p.innerHTML='<p></p><div aria-hidden="true"><i></i></div>';m.parentNode.insertBefore(p,m);}
p.querySelector('p').textContent=c>=n?'You’ve seen all '+word(n):'You’ve seen '+c+' of '+word(n);p.querySelector('i').style.width=Math.min(100,c/n*100)+'%';var x=p.querySelector('.er');if(x)x.remove();if(err){x=document.createElement('p');x.className='er';x.setAttribute('role','alert');x.textContent='Couldn’t load more pieces. Check your connection and try again.';p.appendChild(x);}}
function openG(g,o){g.classList.toggle('is-open',o);g.querySelector('.gh').setAttribute('aria-expanded',o?'true':'false');if(o&&wide()){g.classList.remove('end');var r=g.querySelector('.gp').getBoundingClientRect();if(r.right>f.getBoundingClientRect().right)g.classList.add('end');}}
function shut(x){all('.g.is-open',box).forEach(function(g){if(g!==x)openG(g,false);});}
box.addEventListener('click',function(e){var h=e.target.closest('.gh');if(!h)return;var g=h.closest('.g'),o=!g.classList.contains('is-open');if(wide())shut(g);openG(g,o);});
box.addEventListener('change',function(e){one(e.target);paint();if(!dg||!dg.open)apply();});
document.addEventListener('click',function(e){if(wide()&&!e.target.closest('.tjs-nf .g'))shut();});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&wide()){var g=box.querySelector('.g.is-open');if(g){openG(g,false);g.querySelector('.gh').focus();}}});
var was='';
opener.addEventListener('click',function(){if(!window.HTMLDialogElement)return;if(!dg){dg=document.createElement('dialog');dg.className='tjs-nfd';dg.setAttribute('aria-label','Filter pieces');document.body.appendChild(dg);
dg.addEventListener('close',function(){f.insertBefore(box,chips);shut();document.documentElement.style.overflow='';paint();var now=JSON.stringify(chosen(box));if(now!==was)apply();opener.focus({preventScroll:true});});
dg.addEventListener('click',function(e){if(e.target===dg)dg.close();});}
was=JSON.stringify(chosen(box));dg.appendChild(box);document.documentElement.style.overflow='hidden';dg.showModal();all('.g',box).forEach(function(g){openG(g,/budget|type|gold/.test(g.getAttribute('data-k'))||g.classList.contains('has'));});paint();box.querySelector('.nf-x').focus({preventScroll:true});box.querySelector('.nf-gs').scrollTop=0;});
box.querySelector('.nf-x').onclick=function(){dg.close();};
box.querySelector('.nf-show').onclick=function(){dg.close();var r=document.querySelector('.rtsb-archive-result-count');if(r)scrollTo({top:r.getBoundingClientRect().top+scrollY-210});};
box.querySelector('.nf-clear').onclick=clear;
/* Load more: the next page of the same address (the plugin's own button does not survive a filtered list) */
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('.rtsb-products-container .rtsb-load-more button');if(!b||!window.jQuery)return;e.preventDefault();e.stopImmediatePropagation();if(b.disabled)return;var n=+b.getAttribute('data-paged')||2,max=+b.getAttribute('data-max-page')||n,grid=b.closest('.rtsb-products-container'),row=grid.querySelector('.rtsb-row'),u=new URL(location.href),me=busy;u.hash='';u.pathname=u.pathname.replace(/\/page\/\d+\/?$/,'/').replace(/\/?$/,'/')+'page/'+n+'/';b.disabled=true;b.setAttribute('aria-busy','true');var s=b.querySelector('span')||b,old='Load more',c0=row.querySelectorAll(':scope>.rtsb-product').length,sk=bones(row,Math.max(1,Math.min(24,count(box,P)-c0))),key=e.detail===0;s.textContent='Loading…';live.textContent='Loading more pieces';
function idle(){sk.forEach(function(x){x.remove();});b.disabled=false;b.removeAttribute('aria-busy');s.textContent=old;}
jQuery.ajax({url:u.href,dataType:'html',timeout:20000}).done(function(h){if(me!==busy)return;var d=new DOMParser().parseFromString(h,'text/html'),got=all('.rtsb-products-container .rtsb-row>.rtsb-product',d).map(function(x){return document.importNode(x,true);});if(!got.length){idle();prog(1);return;}
got.forEach(function(x,i){if(sk[i])row.replaceChild(x,sk[i]);else row.appendChild(x);});idle();fresh(got);var a=document.querySelector('.rtsb-archive-result-count'),tot=a&&(a.textContent.match(/of (\d+)/)||[])[1],c=row.querySelectorAll(':scope>.rtsb-product').length;if(tot)a.textContent='Showing 1–'+c+' of '+tot+' results';live.textContent='Showing '+c+' pieces';b.setAttribute('data-paged',n+1);if(n>=max)b.closest('.rtsb-load-more').style.display='none';prog();if(key){var l=got[0].querySelector('a[href]');if(l)l.focus({preventScroll:true});}}).fail(function(){if(me!==busy)return;idle();prog(1);});},true);
/* sorting: one handler, or WooCommerce's and the plugin's own cancel each other out */
document.addEventListener('change',function(e){var s=e.target;if(!s.matches||!s.matches('.woocommerce-ordering select.orderby'))return;e.stopImmediatePropagation();sorted=1;apply();},true);
/* 30 Dec 2026: the plugin's own "×" and "Clear all" beside a search look for the plugin's filter, which this bar replaced, and showed "Filtering error". They now open the list without the search. */
function drop(e){var x=e.target.closest&&e.target.closest('.rtsb-active-filters .remove-filter,.rtsb-active-filters .rtsb-clear-filters');if(!x)return;e.preventDefault();e.stopImmediatePropagation();var u=new URL(address());if(x.classList.contains('rtsb-clear-filters'))u=new URL(put(u,{}));u.searchParams.delete('s');u.searchParams.delete('post_type');if(u.pathname==='/')u.pathname='/shop/';location.assign(u.href);}
document.addEventListener('click',drop,true);document.addEventListener('keydown',function(e){if((e.key==='Enter'||e.key===' ')&&e.target.matches&&e.target.matches('.remove-filter'))drop(e);},true);
all('.rtsb-active-filters .remove-filter').forEach(function(x){x.tabIndex=0;x.setAttribute('role','button');x.setAttribute('aria-label',x.title);});
window.addEventListener('popstate',function(){location.reload();});
function same(){var u=new URL(location.href),s=chosen(box),ok=1;all('[data-k]',box).forEach(function(g){var k=g.getAttribute('data-k');if((u.searchParams.get('tjs_'+k)||'').split(',').sort().join()!==(s[k]||['']).slice().sort().join())ok=0;});return ok;}
/* coming back from a piece keeps the list and the place in it */
window.addEventListener('pageshow',function(e){if(e.persisted&&!same())location.reload();});
paint();prog();})();
TJSJS
		. '</script>';
	}, 100030 );
}
