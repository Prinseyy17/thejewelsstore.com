/**
 * TJS Shop our Instagram — 2026-12-16 (WPCode PHP snippet, location: Run Everywhere).
 * Owner: "Tag the products in Instagram posts", then a screenshot of a brand's tagged post: "Yes, and please do it like this".
 * Instagram's own product tags are not offered to UAE businesses, so the same dark label sits on the store's own photos here:
 * page /shop-our-instagram/ = [tjs_shop_instagram]. Photos are copies of the store's posts (media 5964-5991); nothing is loaded
 * from Instagram. Each photo opens its product. A piece that is not published is left out by itself.
 * To add a post: upload the photo (864 x 1080) and add a line, newest first:
 *   product ID, photo media ID, label text, label position across %, label position down % (just under the piece).
 * Undo: deactivate, and set the page to draft.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_si_posts' ) ) {

	function tjs_si_posts() {
		return array(
			array( 5681, 5983, 'Garnet Panther Ring', 45, 79 ),
			array( 5878, 5986, 'Mixed-Cut Diamond Ring', 50, 73 ),
			array( 5550, 5984, 'Rose Gold Flower Ring', 48, 64 ),
			array( 5546, 5985, 'Mother-of-Pearl Ring', 50, 74 ),
			array( 5503, 5991, 'Light Blue Bypass Ring', 49, 62 ),
			array( 5502, 5990, 'Deep Red Marquise Ring', 62, 57 ),
			array( 5501, 5989, 'Light Blue Halo Ring', 60, 51 ),
			array( 5500, 5988, 'Green Heart Studs', 64, 49 ),
			array( 5482, 5987, 'Purple Square Studs', 50, 56 ),
			array( 5533, 5982, 'Icy Blue Silver Studs', 50, 67 ),
			array( 5003, 5966, 'Diamond Ribbon Pendant', 50, 82 ),
			array( 4939, 5973, 'Heart Diamond Ring', 50, 61 ),
			array( 5222, 5977, 'Floral Diamond Pendant', 48, 74 ),
			array( 5053, 5965, 'Pear Tennis Bracelet', 50, 65 ),
			array( 4871, 5968, 'Cushion Diamond Studs', 50, 64 ),
			array( 5039, 5964, 'Solitaire Diamond Studs', 48, 62 ),
			array( 4996, 5967, 'Oval Diamond Studs', 50, 60 ),
			array( 5007, 5972, 'Pear V Solitaire Ring', 50, 65 ),
			array( 4959, 5970, 'Radiant Diamond Studs', 42, 48 ),
			array( 4957, 5969, 'Marquise Diamond Studs', 49, 61 ),
			array( 4929, 5971, 'Chevron Diamond Ring', 50, 62 ),
			array( 5219, 5981, 'Tanzanite Halo Ring', 48, 68 ),
			array( 5214, 5980, 'Marquise Solitaire Ring', 48, 72 ),
			array( 5229, 5976, 'Rose Gold Drop Earrings', 50, 66 ),
			array( 5117, 5975, 'Marquise Pendant', 51, 78 ),
			array( 5130, 5974, 'Oval Ruby Halo Ring', 50, 65 ),
			array( 5204, 5978, 'Bridal Ring Set', 50, 65 ),
			array( 5210, 5979, 'Emerald-Cut Solitaire', 46, 60 ),
		);
	}

	add_shortcode( 'tjs_shop_instagram', function () {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return '';
		}
		$ig    = defined( 'TJS_INSTAGRAM_URL' ) ? TJS_INSTAGRAM_URL : 'https://www.instagram.com/thejewelsstoreuae/';
		$items = '';
		$n     = 0;
		foreach ( tjs_si_posts() as $p ) {
			$product = wc_get_product( $p[0] );
			if ( ! $product || 'publish' !== $product->get_status() ) {
				continue;
			}
			$n++;
			$img = wp_get_attachment_image( $p[1], 'full', false, array(
				'alt'      => '',
				'sizes'    => '(max-width:767px) 46vw, (max-width:1024px) 31vw, 290px',
				'loading'  => $n > 4 ? 'lazy' : 'eager',
				'decoding' => 'async',
				'class'    => 'si-img',
			) );
			if ( ! $img ) {
				continue;
			}
			$items .= '<li><a class="si-card" href="' . esc_url( get_permalink( $p[0] ) ) . '">'
				. '<span class="si-photo">' . $img
				. '<span class="si-tag" aria-hidden="true" style="left:' . (int) $p[3] . '%;top:' . (int) $p[4] . '%;max-width:calc(' . ( 2 * min( (int) $p[3], 100 - (int) $p[3] ) ) . '% - 12px)"><span>' . esc_html( $p[2] ) . '</span><i></i></span></span>'
				. '<span class="si-name">' . esc_html( $product->get_name() ) . '</span>'
				. '<span class="si-price">' . wp_kses_post( $product->get_price_html() ) . '</span></a></li>';
		}
		return '<style id="tjs-si-css">
.tjssi{--ink:#173B38;--gold-ink:#7A5A1C;--cream:#FBF7EF;background:var(--cream);color:var(--ink);font-family:"DM Sans",system-ui,sans-serif}
.tjssi .w{max-width:1240px;margin:0 auto;padding:48px 40px 72px}
.tjssi .si-eye{margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--gold-ink)}
.tjssi h1{font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-weight:700;font-size:clamp(32px,4.4vw,52px);line-height:1.08;margin:0 0 10px;color:var(--ink);text-wrap:balance}
.tjssi .si-lead{max-width:56ch;font-size:17px;line-height:1.55;margin:0 0 28px}
.tjssi ul.si-grid{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:28px 20px}
.tjssi .si-grid li{margin:0;padding:0;min-width:0}
.tjssi a.si-card{display:block;text-decoration:none;color:var(--ink)}
.tjssi .si-photo{position:relative;display:block;aspect-ratio:4/5;border-radius:16px;overflow:hidden;background:#EFE8DA}
.tjssi .si-photo img.si-img{position:absolute;inset:0;width:100%;height:100%;max-width:none;object-fit:cover;border-radius:0;margin:0;transition:transform .6s cubic-bezier(.2,.8,.2,1)}
.tjssi .si-tag{position:absolute;z-index:1;transform:translateX(-50%);display:flex;align-items:center;gap:8px;width:max-content;padding:9px 13px;border-radius:9px;background:rgba(28,28,28,.86);color:#fff;font-size:14px;font-weight:600;line-height:1.2;white-space:nowrap}
.tjssi .si-tag::before{content:"";position:absolute;left:50%;top:-6px;margin-left:-7px;border:7px solid transparent;border-top:0;border-bottom:6px solid rgba(28,28,28,.86)}
.tjssi .si-tag span{min-width:0;overflow:hidden;text-overflow:ellipsis}
.tjssi .si-tag i{flex:0 0 auto;width:6px;height:6px;border:solid #fff;border-width:1.6px 1.6px 0 0;transform:rotate(45deg);margin-right:2px}
.tjssi .si-name{display:block;margin-top:12px;font-size:15px;font-weight:600;line-height:1.35}
.tjssi .si-price{display:block;margin-top:4px;font-size:15px;font-weight:700}
.tjssi a.si-card:focus-visible{outline:3px solid #0B6B5C;outline-offset:4px;border-radius:16px}
.tjssi .si-more{margin:44px 0 0;text-align:center}
.tjssi a.si-btn{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border-radius:999px;background:var(--ink);color:#fff;font-size:15px;font-weight:700;text-decoration:none}
@media (hover:hover){.tjssi a.si-card:hover img.si-img{transform:scale(1.03)}.tjssi a.si-card:hover .si-name{text-decoration:underline;text-underline-offset:3px}}
@media (max-width:1024px){.tjssi ul.si-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media (max-width:767px){.tjssi .w{padding:28px 16px 56px}.tjssi .si-lead{font-size:16px;margin-bottom:20px}.tjssi ul.si-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 12px}.tjssi .si-photo{border-radius:12px}.tjssi .si-tag{padding:7px 9px;font-size:12px;gap:5px;border-radius:8px}.tjssi .si-name,.tjssi .si-price{font-size:14px}}
@media (prefers-reduced-motion:reduce){.tjssi .si-photo img.si-img{transition:none}.tjssi a.si-card:hover img.si-img{transform:none}}
</style>'
			. '<section class="tjssi"><div class="w"><p class="si-eye">@TheJewelsStoreUae</p><h1>Shop our Instagram</h1>'
			. '<p class="si-lead">Seen a piece you like in our posts? Tap its photo to see the details and price.</p>'
			. '<ul class="si-grid">' . $items . '</ul>'
			. '<p class="si-more"><a class="si-btn" href="' . esc_url( $ig ) . '" target="_blank" rel="noopener">Follow us on Instagram</a></p>'
			. '</div></section>';
	} );
}
