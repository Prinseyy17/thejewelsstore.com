/**
 * TJS Homepage v2 — 2026-11-19 (WPCode PHP snippet, Run Everywhere). Built from the owner-edited mockup
 * https://claude.ai/artifact/HLQ97d8WWdv4VzxTy1HU8a ("Choose how you shop", the gold heading and "Shop by category" removed).
 * Shortcode: [tjs_home_v2 hero_id="5214" gold_ids="5210,5229,5222,5053"] — renders, between the site header and footer:
 * hero (Shop Silver / Request a Gold Quote), "New in silver" (live from Silver, term 73, newest 4; an empty-state note
 * while there are none), the three gold-quote steps + "Featured gold" (the products in gold_ids, "Price on request",
 * linking to the product's quote form), the trust band, personal styling (WhatsApp), FAQ, and a phone-only bottom bar
 * (class tjs-mobile-conversion so the corner buttons stack above it). All CSS is scoped under .tjsh2.
 * Owner wording (19 Nov): gold quotes answered within 24 to 48 hours; UAE VAT 5%. Undo: deactivate.
 * v2 (19 Nov, going live): a featured gold piece that has a real price (and is not in quote mode) shows that price and
 * "View piece"; "#tjsQuote" is only added where the quote form exists; FAQPage data for the visible FAQ is printed when
 * this is the front page (snippet 5079 skips its old FAQ data then, via tjs_home_v2_is_front()); admins can load any
 * page as the front page with /?tjs_home_preview=<page id>.
 * v3 (23 Nov, redesign step 6, owner: "Homepage additions"): "Shop by category" cards (6 categories, each with the newest
 * product photo in it, cached for an hour), "Our story" and "Designed around you" (custom requests → Contact Us), both
 * worded from the About page. Shown when TJS_HOME_ADDS_LIVE is true; while false, admins see them with ?tjs_home_adds=1.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'TJS_HOME_ADDS_LIVE' ) ) {
	define( 'TJS_HOME_ADDS_LIVE', true );
}
if ( ! defined( 'TJS_HOME_GOLD_LEAD_LIVE' ) ) {
	define( 'TJS_HOME_GOLD_LEAD_LIVE', true );
}

if ( ! function_exists( 'tjs_home_v2_categories' ) ) {
	/* Category cards: [term id, label]. Each card uses the newest product photo in that category not used by an earlier card
	   or by the hero / featured gold pieces ($exclude). */
	function tjs_home_v2_categories( $exclude = array() ) {
		$key    = 'tjs_home_v2_cats_v8_' . md5( implode( ',', $exclude ) );
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		/* 2026-12-22: owner's list. A category with no products (Chains, 264, for now) is skipped until pieces are added. */
		$list = array( array( 43, 'Rings' ), array( 35, 'Earrings' ), array( 39, 'Necklaces' ), array( 52, 'Pendants' ), array( 32, 'Bracelets' ), array( 101, 'Bangles' ), array( 264, 'Chains' ) );
		/* 2026-12-24: photos on the same teal silk, so the tiles match (owner: "consistently teal-green"). Remove a line to go back to the newest piece. */
		$same = array( 43 => 6555, 35 => 6565, 39 => 6719, 52 => 6720, 32 => 6721, 101 => 6576 );
		$used = array_map( 'intval', $exclude );
		$out  = array();
		foreach ( $list as $c ) {
			$term = get_term( $c[0], 'product_cat' );
			$link = get_term_link( $c[0], 'product_cat' );
			if ( ! $term || is_wp_error( $term ) || is_wp_error( $link ) || $term->count < 1 ) {
				continue;
			}
			$ids = get_posts( array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'meta_key'       => '_thumbnail_id',
				'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( $c[0] ) ) ),
			) );
			$pick = 0;
			foreach ( $ids as $pid ) {
				if ( ! in_array( $pid, $used, true ) ) {
					$pick = $pid;
					break;
				}
			}
			if ( ! $pick && $ids ) {
				$pick = $ids[0];
			}
			$used[] = $pick;
			$out[]  = array( 'label' => $c[1], 'url' => $link, 'count' => (int) $term->count, 'img' => isset( $same[ $c[0] ] ) && wp_attachment_is_image( $same[ $c[0] ] ) ? $same[ $c[0] ] : ( $pick ? (int) get_post_thumbnail_id( $pick ) : 0 ) );
		}
		set_transient( $key, $out, HOUR_IN_SECONDS );
		return $out;
	}
}

if ( ! function_exists( 'tjs_home_v2_is_front' ) ) {
	function tjs_home_v2_is_front() {
		if ( ! is_front_page() ) {
			return false;
		}
		$p = get_post( (int) get_option( 'page_on_front' ) );
		return $p && has_shortcode( $p->post_content, 'tjs_home_v2' );
	}
}

add_filter( 'pre_option_page_on_front', function ( $v ) {
	if ( is_admin() || empty( $_GET['tjs_home_preview'] ) || ! did_action( 'init' ) || ! current_user_can( 'manage_options' ) ) {
		return $v;
	}
	$id = absint( $_GET['tjs_home_preview'] );
	return ( $id && 'page' === get_post_type( $id ) ) ? $id : $v;
} );

add_shortcode( 'tjs_home_v2', function ( $atts ) {
	$a = shortcode_atts( array( 'hero_id' => '5214', 'gold_ids' => '5210,5229,5222,5053' ), $atts );
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$silver_url = get_term_link( 73, 'product_cat' );
	$silver_url = is_wp_error( $silver_url ) ? home_url( '/product-category/silver/' ) : $silver_url;
	$gold_url   = get_term_link( 37, 'product_cat' );
	$gold_url   = is_wp_error( $gold_url ) ? home_url( '/product-category/gold/' ) : $gold_url;
	$wa         = 'https://wa.me/971585273600';
	$img        = function ( $product, $size = 'woocommerce_single' ) {
		$id = $product ? $product->get_image_id() : 0;
		return $id ? wp_get_attachment_image_url( $id, $size ) : wc_placeholder_img_src( $size );
	};

	$adds = TJS_HOME_ADDS_LIVE || ( isset( $_GET['tjs_home_adds'] ) && current_user_can( 'manage_options' ) );
	$hero = wc_get_product( absint( $a['hero_id'] ) );

	/* 3 Dec (owner: "Do 1 and 2"): look at the 24 newest silver pieces and show priced ones first, so "New in silver" and the hero's silver card lead with pieces that can be bought online */
	$silver_q = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( 73 ), 'include_children' => true ) ),
	) );
	$silver_all    = array_filter( array_map( 'wc_get_product', wp_list_pluck( $silver_q->posts, 'ID' ) ) );
	$silver_priced = array_filter( $silver_all, function ( $p ) { return (float) $p->get_price() > 0; } );
	$silver        = array_slice( array_merge( $silver_priced, array_diff_key( $silver_all, $silver_priced ) ), 0, 4 );
	$silver_hero = $silver ? reset( $silver ) : null;

	$gold = array();
	foreach ( array_filter( array_map( 'absint', explode( ',', $a['gold_ids'] ) ) ) as $gid ) {
		$p = wc_get_product( $gid );
		if ( $p && 'publish' === $p->get_status() ) {
			$gold[] = $p;
		}
	}

	/* v4 (24 Nov): while Silver has no products, the page leads with gold — the hero's left panel shows the newest gold
	   piece that is priced online (not one of the featured pieces), the empty silver section and silver buttons are hidden,
	   and the first FAQ answer drops the silver wording. All of it switches back by itself once Silver has products. */
	$gold_lead  = TJS_HOME_GOLD_LEAD_LIVE || ( isset( $_GET['tjs_gold_lead'] ) && current_user_can( 'manage_options' ) );
	$has_silver = ! empty( $silver ); /* 24 Dec 2026, owner: "There must be no more silver items" */
	$exclude    = array_merge( array( absint( $a['hero_id'] ) ), array_map( 'absint', explode( ',', $a['gold_ids'] ) ) );
	$lead_piece = null;
	if ( empty( $silver ) ) {
		$lead_ids = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'meta_key'       => '_thumbnail_id',
			'post__not_in'   => $exclude,
			'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( 37 ) ) ),
		) );
		foreach ( $lead_ids as $lid ) {
			$lp = wc_get_product( $lid );
			if ( $lp && $lp->is_purchasable() && (float) $lp->get_price() > 0 && ! ( function_exists( 'tjs_quote_applies' ) && tjs_quote_applies( $lid ) ) ) {
				$lead_piece = $lp;
				$exclude[]  = $lid;
				break;
			}
		}
	}
	$cats = $adds ? tjs_home_v2_categories( $exclude ) : array();

	$steps = array(
		array( '1', 'Choose your piece and size', 'Pick a design, then tell us your ring size, gold colour and karat.' ),
		array( '2', 'We reply with today’s price', 'By WhatsApp, email or phone, within 24 to 48 hours. Ask for a live video of the piece.' ),
		array( '3', 'Pay securely, invoice by email', 'Card, Tabby or bank transfer by secure link. Your PDF invoice follows automatically.' ),
	);
	$trust = array(
		array( 'DEIRA, DUBAI', '210, Al Ahmadiya Building, Al Ras, Deira.' ),
		array( 'CERTIFIED DIAMONDS', 'Natural or lab-grown. Every piece comes with a certificate.' ), /* 24 Dec 2026, owner */
		array( 'FREE UAE DELIVERY', 'Tracked and carefully packed.' ),
		array( 'SECURE PAYMENT', 'Card, Tabby instalments or bank transfer.' ),
	);
	$faq = array(
		array( 'What is the difference between Silver Items and Gold Items?', 'Silver pieces have prices and you buy them online. Gold pieces are priced personally: you request a quote with your size and preferences, and we reply with today’s price and a secure payment link.' ),
		array( 'How quickly will I get a gold quote?', 'Within 24 to 48 hours. We reply by WhatsApp, email or phone with today’s price and a secure payment link.' ),
		array( 'How do I find my ring size?', 'Use the size guide on any ring, or choose “Not sure – help me choose” and we’ll help you find it.' ),
		array( 'Will I get an invoice?', 'Yes. A PDF invoice is attached to your order email and can be downloaded from your account. UAE VAT is charged at 5%.' ),
		array( 'Do you deliver across the UAE?', 'Yes, delivery is free across the UAE, tracked and carefully packed. Every order takes 10 working days total, from making till delivery.' ),
	);
	if ( empty( $silver ) ) {
		$faq[0] = array( 'Can I buy online, or do I need a quote?', 'Pieces that show a price can be bought online. Pieces marked “Price on request” are priced personally: you request a quote with your size and preferences, and we reply with today’s price and a secure payment link.' );
	}

	$faq = array( $faq[0], $faq[2], $faq[4] ); /* 28 Dec 2026: three on the homepage, the rest are on /faqs/ */

	/* 8 Dec: hero video files (desktop film, phone film, desktop still, phone still) */
	$tjs_hv = array( 'd' => wp_get_attachment_url( 5653 ), 'm' => wp_get_attachment_url( 5657 ), 'pd' => wp_get_attachment_url( 5655 ), 'pm' => wp_get_attachment_url( 5656 ) );
	ob_start();
	?>
<style id="tjs-home-v2-css">
.tjsh2{background:#FBF7EF;color:#173B38;font-family:'DM Sans',system-ui,sans-serif}
.tjsh2 *{box-sizing:border-box}
.tjsh2 a{color:#173B38}
.tjsh2 .w{max-width:1240px;margin:0 auto;padding:0 40px}
.tjsh2 .serif{font-family:Philosopher,'Cormorant Garamond',Georgia,serif;font-weight:700}
.tjsh2 .eyebrow{margin:0 0 10px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#7A5A1C}
.tjsh2 .hero{padding:64px 0 56px}
.tjsh2 .hero .w{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:56px;align-items:center}
.tjsh2 h1{margin:0 0 18px;font-size:64px;line-height:1.04;color:#173B38}
.tjsh2 .lead{margin:0 0 28px;font-size:18px;line-height:1.6;color:#45605B;max-width:520px}
.tjsh2 .btns{display:flex;gap:14px;flex-wrap:wrap}
.tjsh2 .btn{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border-radius:999px;font-weight:700;font-size:14px;letter-spacing:.08em;text-transform:uppercase;text-decoration:none}
.tjsh2 .btn-dark{background:#173B38;color:#fff!important}
.tjsh2 .btn-gold{background:#F2C84B;color:#173B38!important}
.tjsh2 .btn-wa{background:#1F6F63;color:#fff!important}
.tjsh2 .small{margin:22px 0 0;font-size:14px;color:#45605B}
.tjsh2 .media{position:relative;height:520px}
.tjsh2 .media .sv{position:absolute;left:0;top:40px;width:52%;height:78%;border-radius:22px;background:#EEF1F3;border:1px solid #D9DFE4;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:20px}
.tjsh2 .media .sv img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.tjsh2 .tag{position:relative;align-self:flex-start;font-size:12px;font-weight:700;letter-spacing:.12em;color:#3E5566;background:#fff;padding:6px 10px;border-radius:999px}
.tjsh2 .media .gd{position:absolute;right:0;top:0;width:54%;height:100%;border-radius:22px;overflow:hidden;background:#F4EEE2;box-shadow:0 24px 48px rgba(23,59,56,.14)}
.tjsh2 .media .gd img{width:100%;height:100%;object-fit:cover;display:block}
.tjsh2 .cap{position:absolute;left:16px;right:16px;bottom:16px;background:rgba(255,253,248,.94);border-radius:14px;padding:12px 14px}
.tjsh2 .cap b{display:block;font-size:11px;letter-spacing:.12em;color:#7A5A1C}
.tjsh2 .cap span{display:block;margin-top:4px;font-size:14px;font-weight:600;color:#173B38}
.tjsh2 .cap b,.tjsh2 .cap span{line-height:1.35}
.tjsh2 .sec{padding:64px 0}
.tjsh2 .silver{background:#F3F5F6}
.tjsh2 .head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.tjsh2 h2{margin:0;font-size:40px;line-height:1.15}
.tjsh2 h3{margin:0}
.tjsh2 .more{font-weight:700;font-size:14px;letter-spacing:.06em}
.tjsh2 .grid4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.tjsh2 .grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.tjsh2 .card{background:#fff;border-radius:18px;overflow:hidden;border:1px solid #ECE3D2;display:flex;flex-direction:column}
.tjsh2 .silver .card{border-color:#DDE3E7}
.tjsh2 .card img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block;background:#F4EEE2}
.tjsh2 .card .b{padding:16px;display:flex;flex-direction:column;gap:6px;flex-grow:1}
.tjsh2 .card .t{font-size:12px;font-weight:700;letter-spacing:.1em;color:#3E5566}
.tjsh2 .card .n{font-size:15px;font-weight:600;line-height:1.35;text-decoration:none}
.tjsh2 .card .p{font-size:15px;font-weight:700}
.tjsh2 .card .q{font-size:14px;font-weight:700;color:#7A5A1C}
.tjsh2 .card .go{margin-top:auto;display:inline-flex;justify-content:center;align-items:center;min-height:44px;border-radius:999px;font-size:13px;font-weight:700;letter-spacing:.06em;text-decoration:none}
.tjsh2 .card .go.o{border:1.5px solid #173B38}
.tjsh2 .card .go.y{background:#F2C84B;color:#173B38}
.tjsh2 .empty{background:#fff;border:1px dashed #C9D2D8;border-radius:18px;padding:32px;text-align:center;color:#45605B;font-size:16px}
.tjsh2 .step{background:#fff;border:1px solid #ECE3D2;border-radius:20px;padding:26px;display:flex;flex-direction:column;gap:10px}
.tjsh2 .step .num{width:40px;height:40px;border-radius:50%;background:#173B38;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700}
.tjsh2 .step h3{font-size:22px}
.tjsh2 .step p{margin:0;color:#45605B;line-height:1.6;font-size:15px}
.tjsh2 .trust{background:#173B38;color:#FFF9EE;padding:56px 0}
.tjsh2 .trust .w{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:28px}
.tjsh2 .trust b{display:block;font-size:13px;letter-spacing:.12em;color:#F2C84B;margin-bottom:8px}
.tjsh2 .trust span{font-size:15px;line-height:1.6;color:#E4EDEA}
.tjsh2 .style{background:#fff;border:1px solid #ECE3D2;border-radius:22px;padding:32px;display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between}
.tjsh2 .style h2{font-size:30px;margin-bottom:8px}
.tjsh2 .style p.t{margin:0;color:#45605B;font-size:16px;line-height:1.6}
.tjsh2 .faq{max-width:900px}
.tjsh2 details{border-bottom:1px solid #E3D9C4;padding:18px 4px}
.tjsh2 summary{cursor:pointer;font-size:17px;font-weight:700}
.tjsh2 details p{margin:10px 0 0;color:#45605B;line-height:1.6;font-size:15px}
.tjsh2 .catg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.tjsh2 .cat{position:relative;display:block;border-radius:18px;overflow:hidden;background:#F4EEE2;border:1px solid #ECE3D2;text-decoration:none}
.tjsh2 .cat img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;transition:transform .5s ease}
.tjsh2 .cat:hover img,.tjsh2 .cat:focus-visible img{transform:scale(1.04)}
.tjsh2 .cat .cl{position:absolute;left:14px;right:14px;bottom:14px;background:rgba(255,253,248,.95);border-radius:14px;padding:12px 16px;display:flex;justify-content:space-between;align-items:baseline;gap:10px}
.tjsh2 .cat .cl b{font-family:Philosopher,'Cormorant Garamond',Georgia,serif;font-size:21px;line-height:1.2;color:#173B38}
.tjsh2 .cat .cl span{font-size:13px;font-weight:600;color:#45605B;white-space:nowrap}
.tjsh2 .story{background:#FFFDF8;border-top:1px solid #ECE3D2;border-bottom:1px solid #ECE3D2}
.tjsh2 .storyg{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:56px;align-items:center}
.tjsh2 .story p.t,.tjsh2 .t2{margin:14px 0 18px;color:#45605B;font-size:17px;line-height:1.7;max-width:560px}
.tjsh2 .vals{list-style:none;margin:0;padding:0;display:grid;gap:14px}
.tjsh2 .vals li{background:#fff;border:1px solid #ECE3D2;border-radius:16px;padding:18px 20px}
.tjsh2 .vals b{display:block;font-size:16px;margin-bottom:4px;color:#173B38}
.tjsh2 .vals span{font-size:15px;line-height:1.6;color:#45605B}
.tjsh2 .bar,.tjsh2 .pad{display:none}
.tjsh2 .media .gd{display:block}
@media (max-width:1024px){.tjsh2 .storyg{gap:32px}.tjsh2 .grid4{grid-template-columns:repeat(2,minmax(0,1fr))}.tjsh2 .trust .w{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:767px){
.tjsh2 .w{padding:0 18px}
.tjsh2 .hero{padding:32px 0 40px}
.tjsh2 .hero .w{grid-template-columns:1fr;gap:28px}
.tjsh2 h1{font-size:40px}
.tjsh2 h2{font-size:30px}
.tjsh2 .media{height:360px}
.tjsh2 .btn{width:100%}
.tjsh2 .grid4{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.tjsh2 .grid3{grid-template-columns:1fr}
.tjsh2 .catg{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.tjsh2 .cat img{aspect-ratio:1/1}
.tjsh2 .cat{background:#FFFDF8}
.tjsh2 .cat .cl{position:static;background:#FFFDF8;padding:10px 12px;border-radius:0;flex-direction:column;gap:2px}
.tjsh2 .cat .cl b{font-size:16px}
.tjsh2 .cat .cl span{font-size:12px}
.tjsh2 .storyg{grid-template-columns:1fr;gap:24px}
.tjsh2 .story p.t,.tjsh2 .t2{font-size:16px}
.tjsh2 #tjsh2-bespoke .btn{margin-top:4px}
.tjsh2 .trust .w{grid-template-columns:1fr;gap:18px}
.tjsh2 .sec{padding:48px 0}
.tjsh2 .bar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:50;gap:10px;background:#FFFDF8;border-top:1px solid #E3D9C4;padding:10px 12px}
.tjsh2 .bar a{flex:1 1 0;display:flex;align-items:center;justify-content:center;min-height:48px;border-radius:999px;font-weight:700;font-size:13px;letter-spacing:.06em;text-decoration:none}
.tjsh2 .pad{display:block;height:70px}
html body .tjsh2 .bar a.btn-dark{background:#173B38!important;border:1px solid #173B38!important;color:#fff!important}
.tjsh2 .cap{left:10px;right:10px;bottom:10px;padding:9px 11px;border-radius:12px}
.tjsh2 .cap b{font-size:10px;letter-spacing:.08em}
.tjsh2 .cap span{font-size:12.5px}
html body .tjsh2 .bar a.btn-gold{background:#F2C84B!important;border:1px solid #F2C84B!important;color:#173B38!important}
}
/* 8 Dec (owner: a video hero, dark and cinematic, in the site's colours; then real jewellery footage, not silk): a
   full-width looping film of loose diamonds (Pexels video 8971890, Pexels licence) in natural colour, its blacks lifted
   to the site's teal, a teal shade for legible text, one solid gold button. The film loads only after the page (poster first), never with reduced motion or data saver, and has a
   pause button. Files: media 5653 (desktop 1920x1080, 1.8 MB), 5657 (phone 540x960, 0.9 MB), stills 5655 / 5656 — a
   seamless 6.4 s loop at normal speed, rendered frame by frame (the last 1 s crossfades into the start). */
.tjsh2 .hero.hero-v{display:flex;align-items:center;min-height:clamp(560px,82vh,780px);padding:96px 0!important;background:#05302B url(<?php echo esc_url( $tjs_hv['pd'] ); ?>) 50% 50%/cover no-repeat!important}
.tjsh2 .hero.hero-v::after{display:none!important}
.tjsh2 .hero.hero-v>.hv,.tjsh2 .hero.hero-v>.hv-shade{position:absolute!important;inset:0;width:100%;height:100%;z-index:0!important}
.tjsh2 .hero.hero-v>.hv{object-fit:cover;opacity:0;transition:opacity 1.2s ease}
.tjsh2 .hero.hero-v.is-playing>.hv{opacity:1}
.tjsh2 .hero.hero-v>.hv-shade{background:linear-gradient(90deg,rgba(4,38,34,.9) 0%,rgba(4,38,34,.66) 42%,rgba(4,38,34,.18) 100%),linear-gradient(0deg,rgba(4,38,34,.55),rgba(4,38,34,0) 40%)}
.tjsh2 .hero.hero-v>.w{display:block;width:100%;z-index:1}
.tjsh2 .hero-v .hv-copy{max-width:640px}
.tjsh2 .hero-v .eyebrow{display:flex;align-items:center;gap:12px;margin-bottom:18px}
.tjsh2 .hero-v .eyebrow::before{content:"";width:36px;height:1px;background:#E9C25A}
.tjsh2 .hero.hero-v h1{font-size:clamp(44px,5.6vw,80px);line-height:1.02;margin-bottom:22px;letter-spacing:-.01em}
.tjsh2 .hero.hero-v .lead{font-size:18px;max-width:500px;color:rgba(241,248,245,.86)!important}
html body .tjsh2 .hero.hero-v .btn-dark{background:transparent!important;border:1.5px solid rgba(255,249,234,.72)!important;color:#FFF9EA!important}
html body .tjsh2 .hero.hero-v .btn-dark:hover{background:rgba(255,249,234,.1)!important}
.tjsh2 .hero.hero-v .small{color:rgba(241,248,245,.72)!important;font-size:13px;letter-spacing:.02em}
.tjsh2 .hero.hero-v>.hv-btn{position:absolute!important;right:24px;top:24px;z-index:2!important;width:40px;height:40px;padding:0;border-radius:50%;border:1px solid rgba(255,249,234,.55);background:rgba(4,38,34,.45);color:#FFF9EA;display:flex;align-items:center;justify-content:center;cursor:pointer}
.tjsh2 .hero.hero-v>.hv-btn[hidden]{display:none}
.tjsh2 .hero.hero-v>.hv-btn:focus-visible{outline:2px solid #F2C84B;outline-offset:3px}
.tjsh2 .hv-btn .i-play{display:none}.tjsh2 .hero-v.is-paused .hv-btn .i-play{display:block}.tjsh2 .hero-v.is-paused .hv-btn .i-pause{display:none}
@media (max-width:767px){
.tjsh2 .hero.hero-v{align-items:flex-end;min-height:clamp(520px,80svh,700px);padding:120px 0 36px!important;background-image:url(<?php echo esc_url( $tjs_hv['pm'] ); ?>)!important}
.tjsh2 .hero.hero-v>.hv-shade{background:linear-gradient(0deg,rgba(4,38,34,.94) 0%,rgba(4,38,34,.72) 48%,rgba(4,38,34,.25) 100%)}
.tjsh2 .hero.hero-v h1{font-size:40px}
.tjsh2 .hero.hero-v .lead{font-size:16px}
.tjsh2 .hero.hero-v>.hv-btn{right:14px;top:14px;width:36px;height:36px}
}
@media (prefers-reduced-motion:reduce){.tjsh2 .hero.hero-v>.hv{display:none}}
</style>
<div class="tjsh2">
<?php
/* 24 Dec 2026 (owner: purity, offers and seasons in a segmented carousel/hero; highlight Custom Design and Repair & Repurposing;
   take off "Deira"): the hero is one carousel with a segment per slide. Purity, Offers and Season come from tjs_cx_pages()
   (snippet 5668); Offers returns by itself when its page is published again.
   Films (owner: "Change videos to what it matches"): Repair = jeweller polishing a ring 6531 (phone 6540), 22K = gold link necklace 6685 (phone 6686), cut so the clasp never shows (before: bracelet film 6532),
   Season = wrapped gifts 6538 (phone 6539), New Year (26 Dec - 2 Jan) = gift wrapping 5691. 'po' / 'pm' = still shown until the film plays. */
$tjs_bespoke = home_url( '/bespoke/' );
$tjs_slides  = array(
	/* 30 Dec 2026 (owner): lab-grown certified diamonds and natural diamonds. "For sale", not "on sale": no prices are reduced. Film: diamond tennis bracelet 7578, still 7579. */
	array( 'tab' => 'Certified diamonds', 'k' => 'Certified diamonds', 'h' => 'We offer lab‑grown certified diamonds & natural diamonds.', 'p' => 'Lab-grown diamonds are for sale online, and natural diamonds are available on request.', 'b' => array( 'Shop lab-grown diamonds', home_url( '/shop/?tjs_diamond=lab-grown' ) ), 'b2' => array( 'Ask for natural diamonds', $wa . '?text=' . rawurlencode( 'Hello, I would like a price for natural diamonds.' ) ), 'd' => wp_get_attachment_url( 7578 ), 'm' => wp_get_attachment_url( 7578 ), 'po' => wp_get_attachment_url( 7579 ), 'pm' => wp_get_attachment_url( 7579 ), 'cls' => 'side cert' ),
	/* 31 Dec 2026, later (owner: "Use teal dress"): a silent film of hands on a teal dress (stock footage, so no claim that the ring is ours) plays instead of
	   the photos. To go back to the photos, take out 'd', 'm', 'po' and 'pm' and put the 'pool' list from the notes back. */
	/* 31 Dec 2026 (owner: "New Hero Idea": Explore, with a hand showing a ring, necklace, pendant, earring, bracelet or bangle, randomized): one worn photo
	   is picked at random, and a new one each time the slide comes back. 'pool' = media ID => how far down the photo is centred, in percent. */
	array( 'tab' => 'Explore', 'k' => '', 'h' => 'Explore', 'p' => 'See the luxury that we offer.', 'b' => array( 'See Designs', home_url( '/shop/' ) ), 'd' => wp_get_attachment_url( 7749 ), 'm' => wp_get_attachment_url( 7750 ), 'po' => wp_get_attachment_url( 7751 ), 'pm' => wp_get_attachment_url( 7752 ), 'cls' => 'side xp' ),
	array( 'tab' => 'Custom design', 'k' => 'Custom design', 'h' => 'Jewellery designed around you.', 'p' => 'Bring a photo, a sketch or just an idea. We design it with you in gold, diamonds and gemstones, then make it.', 'b' => array( 'Start your design', $tjs_bespoke ), 'b2' => array( 'Shop jewellery', home_url( '/shop/' ) ), 'd' => $tjs_hv['d'], 'm' => $tjs_hv['m'], 'cls' => 'full', 'small' => true ),
	array( 'tab' => 'Repair & repurposing', 'k' => 'Repair & repurposing', 'h' => 'Give old jewellery a new life.', 'p' => 'We repair the pieces you love, and remake the ones you no longer wear into something you will.', 'b' => array( 'Repair or remake a piece', $tjs_bespoke ), 'b2' => array( 'Ask on WhatsApp', $wa ), 'd' => wp_get_attachment_url( 6531 ), 'm' => wp_get_attachment_url( 6540 ), 'po' => wp_get_attachment_url( 6534 ), 'pm' => wp_get_attachment_url( 6543 ), 'cls' => 'side' ),
);
/* Pictures for the Explore slide: large file, phone file, centre, description. */
$tjs_pool = function ( $ids ) {
	$o = array();
	foreach ( $ids as $id => $y ) {
		$f = wp_get_attachment_image_url( $id, 'full' );
		if ( $f ) {
			$o[] = array( $f, wp_get_attachment_image_url( $id, 'large' ), (int) $y, (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		}
	}
	return $o;
};
$tjs_cxp = function_exists( 'tjs_cx_pages' ) ? tjs_cx_pages() : array();
if ( isset( $tjs_cxp['purity'] ) ) {
	$tjs_slides[] = array( 'tab' => '22K gold', 'k' => 'Higher purity gold', 'h' => 'Our 22K pieces.', 'p' => 'Richer colour and more gold in every gram. Each 22K piece is priced on request.', 'b' => array( 'See 22K gold', $tjs_cxp['purity']['url'] ), 'd' => wp_get_attachment_url( 6685 ), 'm' => wp_get_attachment_url( 6686 ), 'po' => wp_get_attachment_url( 6687 ), 'pm' => wp_get_attachment_url( 6688 ), 'cls' => 'side' );
}
if ( isset( $tjs_cxp['offers'] ) ) {
	$tjs_slides[] = array( 'tab' => 'Offers', 'k' => 'Offers', 'h' => 'Jewellery on offer.', 'p' => $tjs_cxp['offers']['lead'], 'b' => array( 'See offers', $tjs_cxp['offers']['url'] ), 'd' => tjs_cx_video_url( $tjs_cxp['offers']['video'] ), 'm' => tjs_cx_video_url( $tjs_cxp['offers']['video'] ), 'cls' => 'side' );
}
if ( isset( $tjs_cxp['holiday'] ) ) {
	$tjs_ny       = function_exists( 'tjs_cx_is_new_year' ) && tjs_cx_is_new_year();
	/* 24 Dec (owner's colleague: one heart or cross piece, the lowest priced, not the whole range): the slide shows one pendant, JOB-3764 (product 5003): a film made from its own photos, 6689 wide and 6690 phone.
	   If that product is ever unpublished, the wrapped-gifts film and the link to all gifts come back. */
	$tjs_gift     = 'publish' === get_post_status( 5003 ) ? wp_get_attachment_url( 6603 ) : '';
	$tjs_slides[] = array( 'tab' => $tjs_ny ? 'New Year' : 'The season', 'k' => $tjs_cxp['holiday']['eyebrow'], 'h' => $tjs_cxp['holiday']['tile'] . '.', 'p' => $tjs_gift ? 'A diamond ribbon pendant in 18K white gold, with a soft cross shape. Delivery is free across the UAE.' : 'Something to unwrap, keep and wear for years. Delivery is free across the UAE.', 'b' => $tjs_gift ? array( 'See the pendant', get_permalink( 5003 ) ) : array( 'Explore the season', $tjs_cxp['holiday']['url'] ), 'd' => wp_get_attachment_url( $tjs_gift ? 6689 : ( $tjs_ny ? 5691 : 6538 ) ), 'm' => wp_get_attachment_url( $tjs_gift ? 6690 : ( $tjs_ny ? 5691 : 6539 ) ), 'po' => wp_get_attachment_url( $tjs_gift ? 6691 : ( $tjs_ny ? 6537 : 6541 ) ), 'pm' => wp_get_attachment_url( $tjs_gift ? 6692 : ( $tjs_ny ? 6537 : 6542 ) ), 'cls' => 'side' );
	/* 24 Dec 2026 (owner: "Make everything festive"): while the Christmas and New Year promotion runs, this slide opens the page. */
	if ( function_exists( 'tjs_xm_on' ) && tjs_xm_on() ) {
		$tjs_s        = array_pop( $tjs_slides );
		$tjs_s['tab'] = tjs_xm_ny() ? 'New Year' : 'Christmas';
		$tjs_s['ms']  = tjs_xm_ny() ? 8000 : 4000; /* 27 Dec, owner: longer fireworks; the other slides stay at 4 seconds */
		$tjs_s['h']   = tjs_xm_ny() ? 'Happy New Year.' : 'Christmas & New Year.';
		$tjs_s['p']   = 'We gift wrap every order for free until 2 January, with a note written by hand in your own words.';
		if ( $tjs_gift ) {
			$tjs_s['b2'] = $tjs_s['b'];
		}
		$tjs_s['b'] = array( tjs_xm_ny() ? 'See New Year gifts' : 'See Christmas gifts', tjs_xm_url() );
		array_unshift( $tjs_slides, $tjs_s );
	} elseif ( function_exists( 'tjs_vl_on' ) && tjs_vl_on() ) {
		/* 1 Jan 2027: Valentine's slide first, 3 January to 14 February; its film is made from the heart ring and heart earring photos */
		array_pop( $tjs_slides );
		$tjs_v = tjs_vl_words();
		array_unshift( $tjs_slides, array( 'tab' => 'Valentine’s', 'k' => $tjs_v['slide_k'], 'h' => $tjs_v['tile'] . '.', 'p' => $tjs_v['slide_p'], 'b' => array( 'See Valentine’s gifts', tjs_xm_url() ), 'd' => wp_get_attachment_url( 8172 ), 'm' => wp_get_attachment_url( 8173 ), 'po' => wp_get_attachment_url( 8174 ), 'pm' => wp_get_attachment_url( 8175 ), 'cls' => 'side vl' ) );
	}
}
?>
<style id="tjs-hero-seg-css">
.tjsh2 .hero.hero-v.hs{display:block;min-height:0;padding:0!important;background-image:none!important;background:#05302B!important}
.tjsh2 .hs-track{position:relative;z-index:1;display:grid}
.tjsh2 .hs-slide{grid-area:1/1;position:relative;display:flex;align-items:center;min-height:clamp(540px,76vh,720px);padding:72px 0 132px;opacity:0;visibility:hidden;transition:opacity .7s ease,visibility 0s linear .7s}
.tjsh2 .hs-slide.on{opacity:1;visibility:visible;transition:opacity .7s ease}
.tjsh2 .hs-media{position:absolute;inset:0;overflow:hidden;background:#05302B 50% 50%/cover no-repeat}
.tjsh2 .hs-slide.side .hs-media{left:46%}
.tjsh2 .hs-media video,.tjsh2 .hs-media img{position:absolute;inset:0;width:100%;height:100%;max-width:none;object-fit:cover}
.tjsh2 .hs-media img{object-position:50% 56%}
.tjsh2 .hs-media::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(4,38,34,.9) 0%,rgba(4,38,34,.62) 42%,rgba(4,38,34,.12) 100%),linear-gradient(0deg,rgba(4,38,34,.7),rgba(4,38,34,0) 34%)}
.tjsh2 .hs-slide.side .hs-media::after{background:linear-gradient(90deg,#05302B 0%,rgba(5,48,43,.35) 30%,rgba(5,48,43,0) 60%),linear-gradient(0deg,rgba(4,38,34,.75),rgba(4,38,34,0) 34%)}
.tjsh2 .hero.hs .hs-slide>.w{display:block;position:relative;z-index:1;width:100%}
.tjsh2 .hero.hs .hv-copy{max-width:600px}
.tjsh2 .hero.hs .side .hv-copy{max-width:min(520px,44vw)}
.tjsh2 .hero.hs .hs-h{margin:0 0 20px;font-size:clamp(42px,5.2vw,74px);line-height:1.04;letter-spacing:-.01em;color:#FFF9EA!important;text-wrap:balance}
.tjsh2 .hero.hs h2.hs-h::after{display:none!important}
.tjsh2 .hero.hs .hs-links a{color:#FBE9B4;font-weight:700}
.tjsh2 .hs-seg{position:absolute!important;left:0;right:0;bottom:0;z-index:3!important}
.tjsh2 .hs-seg .w{display:flex!important;gap:8px;padding-top:0;padding-bottom:26px}
html body .tjsh2 .hs-seg button{position:relative;flex:1 1 0;min-width:0;min-height:52px;margin:0;padding:12px 4px 0;border:0!important;border-radius:0!important;background:none!important;box-shadow:none!important;color:rgba(255,249,234,.72)!important;font:700 13px/1.3 'DM Sans',system-ui,sans-serif;letter-spacing:.04em;text-align:left;text-transform:none;cursor:pointer}
.tjsh2 .hs-seg button::before,.tjsh2 .hs-seg button i{content:"";position:absolute;left:0;top:0;height:3px;width:100%;border-radius:3px;background:rgba(255,249,234,.28)}
.tjsh2 .hs-seg button i{width:0;background:#F2C84B}
html body .tjsh2 .hs-seg button[aria-selected=true]{color:#FFF9EA!important}
.tjsh2 .hs-seg button[aria-selected=true] i{width:100%}
.tjsh2 .hs.auto .hs-seg button[aria-selected=true] i{animation:tjsHs var(--hs-t,4s) linear both}
.tjsh2 .hs-seg button:focus-visible{outline:2px solid #F2C84B!important;outline-offset:4px}
@keyframes tjsHs{from{width:0}to{width:100%}}
@media (max-width:767px){
.tjsh2 .hs-slide{align-items:flex-end;min-height:clamp(520px,78svh,660px);padding:120px 0 104px}
.tjsh2 .hs-slide.side .hs-media{left:0;bottom:30%}
.tjsh2 .hs-slide.side .hs-media img{inset:-32% 0 auto;height:140%}
.tjsh2 .hs-media::after{background:linear-gradient(0deg,rgba(4,38,34,.95) 0%,rgba(4,38,34,.74) 48%,rgba(4,38,34,.2) 100%)}
.tjsh2 .hs-slide.side .hs-media::after{background:linear-gradient(0deg,#05302B 0%,rgba(5,48,43,.75) 35%,rgba(5,48,43,.05) 80%)}
.tjsh2 .hero.hs .side .hv-copy{max-width:none}
.tjsh2 .hero.hs .hs-h{font-size:36px;margin-bottom:12px}
.tjsh2 .hero.hs .lead{margin-bottom:18px}
.tjsh2 .hs-seg .w{gap:6px;padding-bottom:14px}
html body .tjsh2 .hs-seg button{flex:1 1 auto;padding-right:0;padding-left:0;font-size:12px;letter-spacing:0;min-height:48px;padding-top:10px}
}
.tjsh2 .hs-media .xpi:not([src]){visibility:hidden}.tjsh2 .hs-slide.side.xp .hs-media .xpi{inset:0;height:100%}html body .tjsh2 .hero.hs .xp .hs-h{font-size:clamp(56px,7vw,104px)}.tjsh2 .hero.hs .xp .lead{font-size:clamp(19px,1.6vw,23px)}@media (max-width:767px){html body .tjsh2 .hero.hs .xp .hs-h{font-size:52px}.tjsh2 .hs-slide.side.xp .hs-media::after{background:linear-gradient(0deg,#05302B 0%,rgba(5,48,43,.72) 15%,rgba(5,48,43,.12) 34%,rgba(5,48,43,0) 48%)}html body .tjsh2 .hs-seg .w{gap:9px!important}html body .tjsh2 .hs-seg button{flex:1 1 auto!important;width:min-content;min-width:min-content!important}}@media (max-width:374px){html body .tjsh2 .hs-seg .w{gap:6px!important}html body .tjsh2 .hs-seg button{font-size:11px!important}}
html body .tjsh2 .hero.hs .cert .hs-h{font-size:clamp(34px,3.5vw,52px);line-height:1.14}.tjsh2 .hs-slide.cert .hs-media video{object-position:50% 58%}
@media (max-width:767px){html body .tjsh2 .hero.hs .cert .hs-h{font-size:30px}.tjsh2 .hs-slide.cert .hs-media video{transform:translateY(-21%)}}
.tjsh2 .wb-old{display:flex;align-items:center;justify-content:space-between;gap:32px;margin:40px 0 0;padding:40px 44px;border-radius:26px;background:#05302B}html body .tjsh2 .wb-old h2{margin:0 0 12px;font-size:clamp(26px,2.8vw,40px);line-height:1.2;color:#fff}html body .tjsh2 .wb-old p{max-width:56ch;margin:0;font-size:17px;line-height:1.55;color:#E6F0EC}html body .tjsh2 .wb-old a{flex:none;display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border-radius:999px;background:#F2C84B;color:#173B38!important;font:700 16px/1.2 "DM Sans",system-ui,sans-serif;text-decoration:none!important}html body .tjsh2 .wb-old a:hover{background:#FFDC6E}html body .tjsh2 .wb-old a:focus-visible{outline:3px solid #F2C84B;outline-offset:4px}
@media (max-width:900px){.tjsh2 .wb-old{flex-direction:column;align-items:flex-start;gap:22px;margin-top:28px;padding:30px 22px}}
@supports ((-webkit-background-clip:text) or (background-clip:text)){.tjsh2 .hero.hs h2.hs-h{background:linear-gradient(100deg,#FFFDF6 20%,#F8E29A 88%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;padding-bottom:.06em}}
.tjsh2 .xl{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px}
html body .tjsh2 .xl a{display:inline-flex;align-items:center;gap:6px;min-height:46px;padding:0 20px;border:1px solid #0B574C;border-radius:999px;background:#FFFDF8;color:#0B4A41!important;font-size:15px;font-weight:600;text-decoration:none}
html body .tjsh2 .xl a:hover{background:#0B574C;color:#fff!important}
@media (max-width:767px){.tjsh2 .xl{gap:8px}html body .tjsh2 .xl a{flex:1 1 100%;justify-content:space-between}}
@media (prefers-reduced-motion:reduce){.tjsh2 .hs-slide,.tjsh2 .hs-slide.on{transition:none}.tjsh2 .hs-seg button i{animation:none!important}}
</style>
<section class="hero hero-v hs" data-tjs-hs aria-roledescription="carousel" aria-label="Our services and collections">
<div class="hs-track">
<?php foreach ( $tjs_slides as $i => $s ) : $tag = 0 === $i ? 'h1' : 'h2'; ?>
<div class="hs-slide <?php echo esc_attr( $s['cls'] . ( 0 === $i ? ' on' : '' ) ); ?>" id="tjsHs<?php echo (int) $i; ?>" role="tabpanel"<?php echo empty( $s['ms'] ) ? '' : ' data-ms="' . (int) $s['ms'] . '"'; ?> aria-labelledby="tjsHsT<?php echo (int) $i; ?>"<?php echo $i ? ' inert' : ''; ?>>
<div class="hs-media"<?php echo 0 === $i ? ' data-first' : ''; ?>><?php if ( ! empty( $s['pool'] ) ) : ?><img class="xpi" alt="" decoding="async" data-pool="<?php echo esc_attr( wp_json_encode( $tjs_pool( $s['pool'] ) ) ); ?>"><?php elseif ( ! empty( $s['img'] ) ) : ?><img src="<?php echo esc_url( $s['img'] ); ?>" alt="" loading="lazy" decoding="async"><?php elseif ( ! empty( $s['d'] ) ) : ?><video muted loop playsinline preload="none" disablepictureinpicture aria-hidden="true" tabindex="-1" data-d="<?php echo esc_url( $s['d'] ); ?>" data-m="<?php echo esc_url( $s['m'] ); ?>"<?php if ( ! empty( $s['po'] ) ) : ?> data-p="<?php echo esc_url( $s['po'] ); ?>" data-pm="<?php echo esc_url( isset( $s['pm'] ) ? $s['pm'] : $s['po'] ); ?>"<?php endif; ?>></video><?php endif; ?></div>
<div class="w"><div class="hv-copy">
<?php if ( $s['k'] ) : ?><p class="eyebrow"><?php echo esc_html( $s['k'] ); ?></p>
<?php endif; ?><<?php echo $tag; // phpcs:ignore ?> class="serif hs-h"><?php echo esc_html( $s['h'] ); ?></<?php echo $tag; // phpcs:ignore ?>>
<p class="lead"><?php echo esc_html( $s['p'] ); ?></p>
<div class="btns"><a class="btn btn-gold" href="<?php echo esc_url( $s['b'][1] ); ?>"><?php echo esc_html( $s['b'][0] ); ?></a><?php if ( ! empty( $s['b2'] ) ) : ?><a class="btn btn-dark" href="<?php echo esc_url( $s['b2'][1] ); ?>"><?php echo esc_html( $s['b2'][0] ); ?></a><?php endif; ?></div>
<?php if ( ! empty( $s['small'] ) ) : ?><p class="small hs-links"><a href="<?php echo esc_url( $gold_url ); ?>">Gold</a> · <?php if ( $has_silver ) : ?><a href="<?php echo esc_url( $silver_url ); ?>">Silver</a> · <?php endif; ?><a href="#tjsh2-gold">Request a gold quote</a></p><?php endif; ?>
</div></div>
</div>
<?php endforeach; ?>
</div>
<div class="hs-seg"><div class="w" role="tablist" aria-label="Choose a slide"><?php foreach ( $tjs_slides as $i => $s ) : ?><button type="button" role="tab" id="tjsHsT<?php echo (int) $i; ?>" aria-controls="tjsHs<?php echo (int) $i; ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><i aria-hidden="true"></i><?php echo esc_html( $s['tab'] ); ?></button><?php endforeach; ?></div></div>
<button type="button" class="hv-btn" aria-label="Pause slides and video" aria-pressed="false" hidden><svg class="i-pause" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><rect x="2" y="1" width="3.5" height="12" rx="1" fill="currentColor"/><rect x="8.5" y="1" width="3.5" height="12" rx="1" fill="currentColor"/></svg><svg class="i-play" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M3 1.5v11l9-5.5z" fill="currentColor"/></svg></button>
</section>
<?php /* The still behind the first slide is that slide's own (24 Dec: the first slide changes with the season). */ $tjs_s0 = $tjs_slides[0]; ?><style>.tjsh2 .hs-media[data-first]{background-image:url(<?php echo esc_url( ! empty( $tjs_s0['po'] ) ? $tjs_s0['po'] : $tjs_hv['pd'] ); ?>)}@media (max-width:767px){.tjsh2 .hs-media[data-first]{background-image:url(<?php echo esc_url( ! empty( $tjs_s0['pm'] ) ? $tjs_s0['pm'] : $tjs_hv['pm'] ); ?>)}}</style>
<script>(function(){var s=document.querySelector('[data-tjs-hs]');if(!s)return;
var P=[].slice.call(s.querySelectorAll('.hs-slide')),T=[].slice.call(s.querySelectorAll('[role=tab]')),b=s.querySelector('.hv-btn'),cur=0,timer=0,seen=true,ready=false,paused=false,auto=true;
var c=navigator.connection,still=(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)||(c&&c.saveData);if(still)auto=false;var kb=false,hold=false;/* 24 Dec 2026, owner: the slides must move by themselves, also on phones and under the mouse. The pause button stays. */
function vid(i){return P[i].querySelector('video');}
var X=s.querySelector('[data-pool]'),XS=X&&X.closest('.hs-slide'),XP=[],xi=-1;try{XP=X?JSON.parse(X.getAttribute('data-pool')):[];}catch(e){}
function xnext(){if(!XP.length)return;var i;do{i=Math.floor(Math.random()*XP.length);}while(XP.length>1&&i===xi);xi=i;var e=XP[i],m=new Image();m.onload=function(){if(XS===P[cur]&&X.src)return;X.src=m.src;X.alt=e[3];X.style.objectPosition='50% '+e[2]+'%';};m.src=window.innerWidth<768&&e[1]?e[1]:e[0];}
function media(){P.forEach(function(p,i){var v=vid(i);if(!v)return;if(i===cur&&ready&&!v.poster&&v.getAttribute('data-p'))v.poster=v.getAttribute(window.innerWidth<768?'data-pm':'data-p');if(i===cur&&ready&&seen&&!paused&&!still){if(!v.src)v.src=v.getAttribute(window.innerWidth<768?'data-m':'data-d');var q=v.play();if(q&&q.catch)q.catch(function(){});}else if(!v.paused)v.pause();});}
function tick(){clearTimeout(timer);var go=auto&&ready&&seen&&!paused&&!kb;s.classList.remove('auto');if(go&&hold){timer=setTimeout(function(){hold=false;tick();},5000);}else if(go){var ms=+P[cur].getAttribute('data-ms')||4000;s.style.setProperty('--hs-t',ms+'ms');void s.offsetWidth;s.classList.add('auto');timer=setTimeout(function(){show((cur+1)%P.length);},ms);}}
function show(i,focus){if(XS&&P[cur]===XS&&P[i]!==XS)setTimeout(xnext,900);cur=i;P.forEach(function(p,n){p.classList.toggle('on',n===i);p.inert=n!==i;});T.forEach(function(t,n){t.setAttribute('aria-selected',n===i?'true':'false');t.tabIndex=n===i?0:-1;});if(focus)T[i].focus();media();tick();}
function user(i,focus){hold=true;show((i+P.length)%P.length,focus);}
T.forEach(function(t,i){t.addEventListener('click',function(){user(i);});t.addEventListener('keydown',function(e){var k=e.key;if(k==='ArrowRight')user(i+1,true);else if(k==='ArrowLeft')user(i-1,true);else return;e.preventDefault();});});
s.addEventListener('focusin',function(e){var k=false;try{k=e.target!==b&&e.target.matches(':focus-visible');}catch(x){}if(k!==kb){kb=k;tick();}});s.addEventListener('focusout',function(e){if(kb&&!s.contains(e.relatedTarget)){kb=false;tick();}});
var x0=null,y0=0;s.addEventListener('touchstart',function(e){x0=e.touches.length===1?e.touches[0].clientX:null;y0=e.touches[0].clientY;},{passive:true});
s.addEventListener('touchend',function(e){if(x0===null)return;var d=e.changedTouches[0].clientX-x0,y=e.changedTouches[0].clientY-y0;x0=null;if(Math.abs(d)>45&&Math.abs(d)>Math.abs(y)*1.4)user(cur+(d<0?1:-1));},{passive:true});
b.addEventListener('click',function(){paused=!paused;s.classList.toggle('is-paused',paused);b.setAttribute('aria-pressed',paused?'true':'false');b.setAttribute('aria-label',paused?'Play slides and video':'Pause slides and video');media();tick();});
function go(){ready=true;xnext();if(!still)b.hidden=false;media();tick();if('IntersectionObserver' in window)new IntersectionObserver(function(e){var v=e[0].isIntersecting;if(v===seen)return;seen=v;media();tick();},{threshold:.25}).observe(s);}
if(document.readyState==='complete')go();else window.addEventListener('load',go,{once:true});})();</script>

<?php if ( $cats ) : ?>
<section class="sec" id="tjsh2-cats"><div class="w">
<div class="head"><div><h2 class="serif">Explore</h2></div><a class="more" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop all →</a></div>
<div class="catg" style="--n:<?php echo count( $cats ); ?>">
<?php foreach ( $cats as $c ) : $src = $c['img'] ? wp_get_attachment_image_url( $c['img'], 'woocommerce_single' ) : ''; ?>
<a class="cat" href="<?php echo esc_url( $c['url'] ); ?>"><?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $c['label'] ); ?>" loading="lazy" width="600" height="450"><?php endif; ?><i class="sp" aria-hidden="true"></i><span class="cl"><b><?php echo esc_html( $c['label'] ); ?></b></span></a>
<?php endforeach; ?>
</div>
</div></section>
<?php endif; ?>

<?php /* 25 Dec 2026 (owner: "put this in a header instead"): Shop by budget moved to the header menu, snippet 6695. */ ?>

<section class="sec" id="tjsh2-gold"><div class="w">
<?php /* 2026-11-19: the three gold-quote step cards were removed at the owner's request ($steps is no longer printed). */ ?>
<div class="head"><div><h2 class="serif">Featured gold</h2></div><a class="more" href="<?php echo esc_url( $gold_url ); ?>">View all gold →</a></div>
<div class="grid4">
<?php foreach ( $gold as $p ) :
	$has_form = function_exists( 'tjs_quote_applies' ) && tjs_quote_applies( $p->get_id() );
	$priced   = ! $has_form && $p->is_purchasable() && (float) $p->get_price() > 0;
	?>
<article class="card">
<a href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><img src="<?php echo esc_url( $img( $p ) ); ?>" alt="<?php echo esc_attr( $p->get_name() ); ?>" loading="lazy"></a>
<div class="b">
<a class="n" href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
<?php if ( $priced ) : ?>
<span class="p"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
<?php else : ?>
<span class="q">Price on request</span>
<a class="go y" href="<?php echo esc_url( get_permalink( $p->get_id() ) . ( $has_form ? '#tjsQuote' : '' ) ); ?>">Request a quote</a>
<?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</div>
</div></section>

<?php if ( $has_silver ) : ?>
<section class="sec silver" id="tjsh2-silver"><div class="w">
<div class="head"><div><p class="eyebrow" style="color:#3E5566">Silver items</p><h2 class="serif">New in silver</h2></div><a class="more" href="<?php echo esc_url( $silver_url ); ?>">View all silver →</a></div>
<?php if ( $silver ) : ?>
<div class="grid4">
<?php foreach ( $silver as $p ) : $ring = function_exists( 'tjs_ring_size_applies' ) && tjs_ring_size_applies( $p->get_id() ); ?>
<article class="card">
<a href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><img src="<?php echo esc_url( $img( $p ) ); ?>" alt="<?php echo esc_attr( $p->get_name() ); ?>" loading="lazy"></a>
<div class="b">
<span class="t">STERLING SILVER</span>
<a class="n" href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
<span class="p"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
<a class="go o" href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><?php echo $ring ? 'Choose size' : 'View piece'; ?></a>
</div>
</article>
<?php endforeach; ?>
</div>
<?php else : ?>
<div class="agrid"><?php foreach ( array( 225 => 'Silver rings', 226 => 'Silver pendants', 227 => 'Silver earrings', 228 => 'Silver bracelets', 229 => 'Silver necklaces' ) as $sid => $sl ) : $su = get_term_link( $sid, 'product_cat' ); if ( is_wp_error( $su ) ) continue; ?><a href="<?php echo esc_url( $su ); ?>"><?php echo esc_html( $sl ); ?></a><?php endforeach; ?></div>
<p class="note">Our silver collection is being added. Message us on <a href="<?php echo esc_url( $wa ); ?>">WhatsApp</a> to hear when it arrives.</p>
<?php endif; ?>
</div></section>
<?php endif; ?>

<?php /* 28 Dec 2026 (owner: "Make the homepage shorter, do it however we can"): the story, the three custom-request steps, "Not sure what suits you?" and the extra links are now one band. The full story is on About, the steps on Bespoke. */ ?>
<section class="sec" id="tjsh2-bespoke"><div class="w">
<div class="hb"><div><h2 class="serif">Designed around you</h2><p>Bring a reference, a favourite stone or just an idea, and we’ll guide you on design, material and budget. Not sure what suits you? Send us a photo of your look on WhatsApp.</p></div><div class="bt"><a class="btn btn-dark" href="<?php echo esc_url( home_url( '/bespoke/' ) ); ?>">Start a custom request</a><a class="btn btn-wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></div></div>
<?php /* 30 Dec 2026 (owner: "Re-title this, and put this under 'Designed around you'"): it was on the New Year page as "New year, new life for old gold". */ ?><div class="wb-old"><div><h2 class="serif">Old gold, made new</h2><p>Have jewellery you no longer wear? Send us a photo and we’ll suggest how to repair it or turn it into a new piece.</p></div><a href="<?php echo esc_url( home_url( '/bespoke/?way=remake#tjs-start' ) ); ?>">Start with a photo</a></div>
<nav class="xl" aria-label="More to explore"><?php foreach ( $tjs_slides as $xi => $x ) : if ( ! $xi || 'Custom design' === $x['tab'] ) { continue; } ?><a href="<?php echo esc_url( $x['b'][1] ); ?>"><?php echo esc_html( 'The season' === $x['tab'] ? 'Gifts for the season' : ( 'New Year' === $x['tab'] ? 'New Year gifts' : $x['tab'] ) ); ?><span aria-hidden="true"> →</span></a><?php endforeach; ?><?php if ( isset( $tjs_cxp['bullion'] ) && 'publish' === get_post_status( 6682 ) ) : ?><a href="<?php echo esc_url( $tjs_cxp['bullion']['url'] ); ?>">Buy gold<span aria-hidden="true"> →</span></a><?php endif; ?><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Our story<span aria-hidden="true"> →</span></a></nav>
</div></section>

<section class="trust"><div class="w">
<?php foreach ( $trust as $t ) : ?><div><b><?php echo esc_html( $t[0] ); ?></b><span><?php echo esc_html( $t[1] ); ?></span></div><?php endforeach; ?>
</div></section>

<section class="sec last"><div class="w faq">
<div class="head"><h2 class="serif">Questions, answered</h2><a class="more" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">All questions →</a></div>
<div class="fqs"><?php foreach ( $faq as $f ) : ?><details><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details><?php endforeach; ?></div>
</div></section>
<style id="tjs-home-short-css">
/* 28 Dec 2026 (owner: "Make the homepage shorter"): one compact layout for every section below the banner. */
.tjsh2.tjsh2 .sec.sec.sec{padding:34px 0 0}
.tjsh2.tjsh2 .sec .head.head{margin-bottom:16px}
.tjsh2.tjsh2 .catg.catg.catg{grid-template-columns:repeat(var(--n,6),minmax(0,1fr));gap:14px}
html body .tjsh2.tjsh2 .cat.cat img{aspect-ratio:1/1}
/* 29 Dec 2026 (owner: "Add it to Explore"): the hover of the round style pictures, on the Explore tiles. The tile lifts, the picture zooms, a gold line draws round the edge, light sweeps across, a sparkle pops and the name gets a gold line. */
@property --txr{syntax:"<angle>";inherits:false;initial-value:0deg}
html body .tjsh2.tjsh2 .cat.cat{transition:transform .45s cubic-bezier(.2,.8,.3,1.2),box-shadow .35s}
html body .tjsh2.tjsh2 .cat.cat img{transition:transform .9s cubic-bezier(.2,.7,.2,1)}
.tjsh2.tjsh2 .cat.cat::before{content:"";position:absolute;z-index:3;inset:0;padding:3px;border-radius:17px;background:conic-gradient(from -40deg,#8F6420,#F6DD98 calc(var(--txr) * .45),#C99A2E var(--txr),transparent var(--txr));-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask:linear-gradient(#000 0 0) content-box exclude,linear-gradient(#000 0 0);transition:--txr .8s cubic-bezier(.4,0,.2,1);pointer-events:none}
.tjsh2.tjsh2 .cat.cat::after{content:"";position:absolute;z-index:1;top:0;left:0;width:100%;aspect-ratio:1/1;background:linear-gradient(115deg,transparent 42%,rgba(255,255,255,.16) 46%,rgba(255,255,255,.7) 50%,rgba(255,255,255,.16) 54%,transparent 58%);transform:translateX(-100%);pointer-events:none}
.tjsh2.tjsh2 .cat.cat .cl{position:relative;inset:auto;z-index:2}
.tjsh2.tjsh2 .cat.cat .cl b{padding-bottom:4px;background:linear-gradient(90deg,#B8873C,#E2B64E,#B8873C) 50% 100%/0 2px no-repeat;transition:background-size .4s,color .3s}
.tjsh2.tjsh2 .cat.cat .sp{position:absolute;z-index:2;top:12px;right:12px;width:26px;height:26px;background:linear-gradient(135deg,#FFF6D6,#E2B64E 55%,#B8873C);clip-path:polygon(50% 0,58% 42%,100% 50%,58% 58%,50% 100%,42% 58%,0 50%,42% 42%);transform:scale(0) rotate(-90deg);transition:transform .3s;pointer-events:none}
@media (hover:hover){html body .tjsh2.tjsh2 .cat.cat:hover{transform:translateY(-6px);box-shadow:0 18px 30px -12px rgba(4,50,44,.45)}
html body .tjsh2.tjsh2 .cat.cat:hover img{transform:scale(1.1) rotate(-1.5deg)}
.tjsh2.tjsh2 .cat.cat:hover::before{--txr:360deg}
.tjsh2.tjsh2 .cat.cat:hover::after{transform:translateX(100%);transition:transform .95s .1s ease-in-out}
.tjsh2.tjsh2 .cat.cat:hover .sp{transform:scale(1) rotate(0deg);transition:transform .55s .42s cubic-bezier(.3,1.7,.5,1)}
.tjsh2.tjsh2 .cat.cat:hover .cl b{color:#0B574C;background-size:100% 2px}}
html body .tjsh2.tjsh2 .cat.cat:focus-visible img{transform:scale(1.1) rotate(-1.5deg)}.tjsh2.tjsh2 .cat.cat:focus-visible::before{--txr:360deg}.tjsh2.tjsh2 .cat.cat:focus-visible .sp{transform:scale(1) rotate(0deg)}.tjsh2.tjsh2 .cat.cat:focus-visible .cl b{background-size:100% 2px}
html body .tjsh2.tjsh2 .cat.cat:active{transform:scale(.97);transition-duration:.12s}
@media (max-width:767px){.tjsh2.tjsh2 .cat.cat .sp{top:8px;right:8px;width:18px;height:18px}}
@media (prefers-reduced-motion:reduce){html body .tjsh2.tjsh2 .cat.cat,html body .tjsh2.tjsh2 .cat.cat img,.tjsh2.tjsh2 .cat.cat::before,.tjsh2.tjsh2 .cat.cat .sp{transform:none!important;transition:none!important}.tjsh2.tjsh2 .cat.cat::after,.tjsh2.tjsh2 .cat.cat .sp{display:none}}
.tjsh2.tjsh2 .cat.cat .cl{position:static;background:#FFFDF8;border-radius:0;padding:10px 8px;justify-content:center;text-align:center}
.tjsh2.tjsh2 .cat.cat .cl b{font-size:18px}
.tjsh2.tjsh2 .card.card .b{padding:14px 16px 16px}
.tjsh2.tjsh2 .hb{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:14px 36px;align-items:center;padding:26px 30px;background:#fff;border:1px solid #ECE3D2;border-radius:22px}
.tjsh2.tjsh2 .hb h2{margin:0 0 8px;font-size:30px}
.tjsh2.tjsh2 .hb p{margin:0;max-width:62ch;font-size:16px;line-height:1.6;color:#45605B}
.tjsh2.tjsh2 .hb .bt{display:flex;flex-wrap:wrap;gap:10px}
.tjsh2.tjsh2 .hb .btn.btn{margin:0;width:auto}
.tjsh2.tjsh2 .hb+.xl{margin-top:14px;justify-content:center}
.tjsh2.tjsh2 .trust.trust.trust{margin-top:34px;padding:26px 0}
.tjsh2.tjsh2 .faq.faq{max-width:1240px}
.tjsh2.tjsh2 .fqs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;align-items:start}
.tjsh2.tjsh2 .fqs details{margin:0}
.tjsh2.tjsh2 .sec.sec.sec.last{padding-bottom:36px}
.tjsh2.tjsh2 .more.more{white-space:nowrap}
@media (min-width:768px) and (max-width:1100px){.tjsh2.tjsh2 #tjsh2-gold .grid4.grid4{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.tjsh2.tjsh2 #tjsh2-gold .card.card .b{padding:12px}.tjsh2.tjsh2 .hb{grid-template-columns:1fr}.tjsh2.tjsh2 .cat.cat .cl b{font-size:16px}.tjsh2.tjsh2 .catg.catg.catg{gap:10px}}
@media (max-width:767px){
.tjsh2.tjsh2 .sec.sec.sec{padding:26px 0 0}
.tjsh2.tjsh2 .sec .head.head{margin-bottom:12px;flex-wrap:nowrap;align-items:center}
.tjsh2.tjsh2 .catg.catg.catg{grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.tjsh2.tjsh2 .cat.cat .cl{padding:8px 4px}
.tjsh2.tjsh2 .cat.cat .cl b{font-size:15px}
.tjsh2.tjsh2 #tjsh2-gold .grid4{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x proximity;margin:0 -18px;padding:2px 18px 12px;scrollbar-width:none}
.tjsh2.tjsh2 #tjsh2-gold .grid4::-webkit-scrollbar{display:none}
.tjsh2.tjsh2 #tjsh2-gold .card.card{flex:0 0 44%;min-width:158px;scroll-snap-align:center}
.tjsh2.tjsh2 .card.card .b{padding:12px}
.tjsh2.tjsh2 .hb{grid-template-columns:1fr;padding:20px 18px;gap:14px}
.tjsh2.tjsh2 .hb h2{font-size:25px}
.tjsh2.tjsh2 .hb p{font-size:15px}
.tjsh2.tjsh2 .hb .btn.btn{flex:1 1 100%}
html body .tjsh2.tjsh2 .hb+.xl a{flex:1 1 calc(50% - 8px);justify-content:center;padding:0 10px;font-size:14px}
.tjsh2.tjsh2 .hb+.xl a span{display:none}
.tjsh2.tjsh2 .trust.trust.trust{margin-top:26px;padding:22px 0}
.tjsh2.tjsh2 .trust.trust .w{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 18px}
.tjsh2.tjsh2 .trust.trust b{font-size:12px;letter-spacing:.08em;margin-bottom:4px}
.tjsh2.tjsh2 .trust.trust span{font-size:14px;line-height:1.5}
.tjsh2.tjsh2 .fqs{grid-template-columns:1fr;gap:8px}
.tjsh2.tjsh2 .sec.sec.sec.last{padding-bottom:26px}
.tjsh2.tjsh2 .sec .head.head h2{font-size:25px}
}
</style>
<?php
if ( is_front_page() ) {
	$entities = array();
	foreach ( $faq as $f ) {
		$entities[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
?>
<?php /* 31 Dec 2026 (owner): no bottom buttons on phones; the bar only comes back with silver */ ?><nav class="bar<?php echo $has_silver ? ' tjs-mobile-conversion' : ''; ?>" aria-label="Shop by path"<?php echo $has_silver ? '' : ' hidden style="display:none"'; ?>><?php if ( $has_silver ) : ?><a class="btn-gold" href="<?php echo esc_url( $gold_url ); ?>">SHOP GOLD</a><a class="btn-dark" href="<?php echo esc_url( $silver_url ); ?>">SHOP SILVER</a><?php endif; ?></nav>
</div>
	<?php
	return ob_get_clean();
} );
