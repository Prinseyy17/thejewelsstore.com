/**
 * TJS Retired Product Redirects — 2026-11-11
 *
 * 301-redirect URLs that no longer exist to the closest live page, so old Instagram, Google and bookmark links,
 * and people typing the usual shop addresses, still land on a real page.
 * Runs at priority 1 so it wins over WordPress's own 404 "guess the URL" redirect. Only runs on 404s.
 * Query strings (for example utm tags) are kept.
 *
 * WPCode: PHP snippet, Auto Insert, Frontend Only. (Omit the opening PHP tag when pasting.)
 * To add another URL, add a line to $map: 'old/path' => '/new/path/'.
 */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
	$map  = array(
		// Heart & Sparkle Diamond Combo set to Draft on 2026-11-11 (its bangle was trashed). It first pointed to the Heart Pendant,
		// which was also removed on 2026-11-11, so it now goes to Pendants.
		'product/heart-sparkle-diamond-combo'         => '/product-category/pendants/',
		// Products removed by the owner on 2026-11-10/11: send old links to the closest category.
		'product/18k-gold-diamond-heart-pendant'      => '/product-category/pendants/',
		'product/elegant-gold-diamond-ring'           => '/product-category/rings/',
		'product/18k-yellow-gold-diamond-emerald-ring' => '/product-category/rings/color-stone-rings/',
		'product/18k-white-gold-diamond-necklace'     => '/product-category/necklaces/',
		'product/18k-gold-diamond-sapphire-earrings'  => '/product-category/earrings/',
		'product/18k-gold-diamond-emerald-bangle'     => '/product-category/bracelets/',
		// 2026-12-10: 14 repeat designs trashed at the owner's request; each address goes to the one listing kept for that design.
		'product/18k-white-gold-pear-diamond-pave-wrap-ring' => '/product/18k-white-gold-2-01ct-pear-diamond-pave-wrap-ring/',
		'product/silver-mauve-baguette-infinity-accent-ring' => '/product/silver-mauve-baguette-infinity-ring-warm-tone/',
		'product/18k-white-gold-diamond-halo-stud-earrings' => '/product/18k-white-gold-diamond-heart-stud-earrings/',
		'product/18k-white-gold-2-20ct-emerald-diamond-stud-earrings' => '/product/18k-white-gold-3-20ct-emerald-diamond-stud-earrings/',
		'product/18k-white-gold-certified-emerald-cut-diamond-stud-earrings' => '/product/18k-white-gold-3-20ct-emerald-diamond-stud-earrings/',
		'product/18k-white-gold-4-01ct-marquise-diamond-solitaire-ring' => '/product/igi-certified-3-07-ct-marquise-lab-grown-diamond-solitaire-ring/',
		'product/18k-white-gold-2-09ct-marquise-diamond-solitaire-ring' => '/product/igi-certified-3-07-ct-marquise-lab-grown-diamond-solitaire-ring/',
		'product/18k-white-gold-certified-marquise-diamond-solitaire-ring' => '/product/igi-certified-3-07-ct-marquise-lab-grown-diamond-solitaire-ring/',
		'product/18k-rose-gold-1-01ct-marquise-diamond-solitaire-ring' => '/product/igi-certified-3-07-ct-marquise-lab-grown-diamond-solitaire-ring/',
		'product/18k-white-gold-4-60ct-radiant-pear-diamond-ring' => '/product/18k-white-gold-radiant-pear-diamond-three-stone-ring/',
		'product/18k-white-gold-radiant-pear-three-stone-diamond-ring' => '/product/18k-white-gold-radiant-pear-diamond-three-stone-ring/',
		'product/18k-white-gold-radiant-cut-and-pear-diamond-three-stone-ring' => '/product/18k-white-gold-radiant-pear-diamond-three-stone-ring/',
		'product/18k-white-gold-certified-emerald-cut-diamond-ring' => '/product/18k-white-gold-9-48ct-emerald-cut-diamond-solitaire-ring/',
		'product/18k-white-gold-marquise-pear-diamond-three-stone-ring' => '/product/18k-white-gold-marquise-and-pear-diamond-three-stone-ring/',
		// 2026-12-21 (owner: "Fix the broken links"): addresses Google Search Console lists as "Not found (404)".
		// Two old products no longer in the store (not in drafts or trash), a misspelt pendant category, and the old theme's
		// Compare page (draft) go to the closest live page.
		'product/18k-white-gold-pear-round-diamond-hand-bracelet-ring' => '/product-category/bracelets/',
		'product/14k-white-gold-blue-marquise-diamond-ring' => '/product-category/rings/color-stone-rings/',
		'product-category/pendants/hall-pendants' => '/product-category/pendants/halo-pendants/',
		'compare' => '/shop/',
		// 2026-11-11: the WooCommerce cart and checkout pages live at /shopping-cart/ and /my-checkout/. Typed /cart/ and
		// /checkout/ used to fall through to ShopBuilder templates and then the homepage.
		'cart'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/shopping-cart/',
		'checkout' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '/my-checkout/',
	);
	if ( isset( $map[ $path ] ) ) {
		$target = 0 === strpos( $map[ $path ], 'http' ) ? $map[ $path ] : home_url( $map[ $path ] );
		$query  = (string) wp_parse_url( $uri, PHP_URL_QUERY );
		if ( '' !== $query ) {
			$target .= ( false === strpos( $target, '?' ) ? '?' : '&' ) . $query;
		}
		// Never redirect a path to itself (for example if the cart page is ever renamed to /cart/).
		if ( untrailingslashit( strtok( $target, '?' ) ) !== untrailingslashit( home_url( '/' . $path ) ) ) {
			wp_safe_redirect( $target, 301 );
			exit;
		}
	}
}, 1 );
