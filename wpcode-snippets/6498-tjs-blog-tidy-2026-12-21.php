<?php
/*
 * TJS blog tidy — 2026-12-21 (owner: "Publish the blog drafts"). Run Everywhere; prints only on the blog,
 * category/tag archives and single posts.
 * - Hides the author line ("by <name>") in post lists, single posts and related posts: the guides speak for the store.
 * - Hides "Comments: 0" and the empty "Tags" row on single posts (comments are closed on the guides).
 * - Hides the "Recent Comments" box ("No comments to show") and the blog page's second search box.
 * - On wider screens keeps long titles clear of the category label in the top-right corner of each blog card.
 * - 28 Dec: on phones the category label sits above the title, inside the card (it covered part of every title).
 * Undo: deactivate this snippet.
 */
add_action( 'wp_head', function () {
	if ( ! ( is_home() || is_category() || is_tag() || is_singular( 'post' ) ) ) {
		return;
	}
	echo '<style id="tjs-blog-tidy">'
		. '.velvet-post-card .entry-meta li.author,.rt-related-post .entry-meta li.author,.single-post .entry-meta li.comment,.single-post .entry-footer .post-tags{display:none!important}'
		. '.widget:has(.wp-block-latest-comments){display:none!important}'
		. '.blog .widget_velvet_search,.category .widget_velvet_search{display:none!important}'
		. '@media (min-width:768px){.blog .velvet-post-card .entry-title,.category .velvet-post-card .entry-title,.tag .velvet-post-card .entry-title{padding-right:230px}}'
		. '@media (max-width:767px){.velvet-post-card .not-thumbnail .title-above-meta{top:22px;left:25px;right:auto}.velvet-post-card .not-thumbnail .entry-wrapper{padding-top:66px}}'
		. '</style>';
}, 99 );
/*
 * 30 Dec 2026 (owner: "make it prettier", "Do these pages as well"): every guide has its own page layout: a photo heading, cards with
 * photos of our pieces, small drawings where they help, a ring size calculator on the ring size guide, and "More guides" with photos.
 * The words still come from the post itself, so they are edited in Posts as before: each Heading 2 starts a card.
 */
if ( ! function_exists( 'tjs_gd_conf' ) ) {
	/* Address word => heading photo (picture id), then a photo or drawing for each card, in order: 'p' + product id, 's:' + drawing, '' for none. */
	function tjs_gd_conf() {
		return array(
			'find-your-ring-size-at-home'      => array( 6658, array( 's:ring', 's:finger', '' ) ),
			'choosing-a-diamond-shape'         => array( 'p4836', array( 'p5039', 'p5009', 'p5007', 'p5214', 'p5025', 'p4864' ) ),
			'4cs-of-diamonds-explained'        => array( 'p5025', array( 's:cut', 's:colour', 's:clarity', 's:carat', '' ) ),
			'diamond-grading-report-explained' => array( 'p5039', array( '', 'p5009' ) ),
			'yellow-white-or-rose-gold'        => array( 'p5023', array( 'p5214', 'p5009', 'p5023', '' ) ),
			'18k-14k-9k-gold-guide'            => array( 'p5923', array( 's:karat', '' ) ),
			'caring-for-diamond-jewellery'     => array( 'p5053', array( 6561, 'p4996', 'p5000', 'p5051' ) ),
			'guide-to-gifting-fine-jewellery'  => array( 'p5000', array( 'p4996', 'p5053', 'p4937', 'p7411', '' ) ),
		);
	}
	function tjs_gd_img( $c, $size, $sizes, $eager = false ) {
		$id = is_int( $c ) ? $c : ( 'p' === substr( (string) $c, 0, 1 ) && 'publish' === get_post_status( (int) substr( $c, 1 ) ) ? (int) get_post_thumbnail_id( (int) substr( $c, 1 ) ) : 0 );
		return $id ? wp_get_attachment_image( $id, $size, false, array( 'alt' => '', 'loading' => $eager ? 'eager' : 'lazy', 'sizes' => $sizes ) ) : '';
	}
	function tjs_gd_art( $k ) {
		$t = 'font-family="DM Sans,sans-serif" text-anchor="middle"';
		$a = array(
			'ring'    => '<circle cx="160" cy="100" r="74" fill="none" stroke="#D9B154" stroke-width="14"/><circle cx="160" cy="100" r="80" fill="none" stroke="#A8781F" stroke-width="1.500"/><circle cx="160" cy="100" r="67" fill="none" stroke="#A8781F" stroke-width="1.500"/><path d="M95 100H225M103 93l-8 7 8 7M217 93l8 7-8 7" fill="none" stroke="#034D49" stroke-width="2.500" stroke-linecap="round" stroke-linejoin="round"/><text x="160" y="88" ' . $t . ' font-size="14" font-weight="700" fill="#034D49">inside diameter</text>',
			'finger'  => '<path d="M20 66H238C274 66 290 82 290 102S274 138 238 138H20" fill="#F6E3D0" stroke="#A8781F" stroke-width="2"/><path d="M262 82c14 2 20 10 20 20s-6 18-20 20c-5-12-5-28 0-40z" fill="#FFF6EC" stroke="#C99A5B" stroke-width="1.500"/><path d="M176 84c3 11 3 25 0 36" fill="none" stroke="#C99A5B" stroke-width="1.500"/><path d="M84 60c10 24 10 60 0 84h26c10-24 10-60 0-84z" fill="#fff" stroke="#034D49" stroke-width="2.500"/><path d="M96 66v72" stroke="#0B665A" stroke-width="2" stroke-dasharray="4 5"/><path d="M110 60l34-26 10 14-41 30z" fill="#fff" stroke="#034D49" stroke-width="2.500" stroke-linejoin="round"/><text x="222" y="36" ' . $t . ' font-size="14" font-weight="700" fill="#034D49">mark, then measure</text>',
			'cut'     => '<path d="M100 60H220L262 98 160 176 58 98z" fill="#EAF5F1" stroke="#034D49" stroke-width="2.500" stroke-linejoin="round"/><path d="M58 98H262M100 60l24 38 36-38 36 38 24-38M124 98l36 78 36-78" fill="none" stroke="#034D49" stroke-width="1.500" stroke-linejoin="round"/><path d="M130 14v26M160 8v32M190 14v26" stroke="#D9B154" stroke-width="3" stroke-linecap="round"/>',
			'colour'  => '<defs><linearGradient id="gdc"><stop stop-color="#FDFEFF"/><stop offset=".45" stop-color="#FFFBEA"/><stop offset="1" stop-color="#F3DD8E"/></linearGradient></defs><rect x="24" y="74" width="272" height="44" rx="22" fill="url(#gdc)" stroke="#034D49" stroke-width="2"/><g ' . $t . ' font-size="17" font-weight="700" fill="#034D49"><text x="44" y="102">D</text><text x="104" y="102">G</text><text x="152" y="102">J</text><text x="204" y="102">M</text><text x="276" y="102">Z</text></g><g ' . $t . ' font-size="13" fill="#45605B"><text x="62" y="142">colourless</text><text x="256" y="142">faint yellow</text></g>',
			'clarity' => '<g ' . $t . ' font-size="13" font-weight="700" fill="#034D49"><text x="62" y="160">Very clean</text><text x="160" y="160">Tiny marks</text><text x="258" y="160">Visible marks</text></g><g fill="#EAF5F1" stroke="#034D49" stroke-width="2"><circle cx="62" cy="90" r="40"/><circle cx="160" cy="90" r="40"/><circle cx="258" cy="90" r="40"/></g><g fill="#A8781F"><circle cx="150" cy="80" r="1.800"/><circle cx="172" cy="102" r="1.800"/><circle cx="244" cy="74" r="4"/><circle cx="272" cy="96" r="5"/><circle cx="250" cy="108" r="3.500"/></g>',
			'carat'   => '<g fill="#EAF5F1" stroke="#034D49" stroke-width="2"><circle cx="50" cy="92" r="19"/><circle cx="116" cy="92" r="24"/><circle cx="191" cy="92" r="30"/><circle cx="273" cy="92" r="35"/></g><g ' . $t . ' font-size="14" font-weight="700" fill="#034D49"><text x="50" y="156">0.5 ct</text><text x="116" y="156">1 ct</text><text x="191" y="156">2 ct</text><text x="273" y="156">3 ct</text></g>',
			'karat'   => '<g fill="#F3EBD8"><rect x="80" y="34" width="216" height="30" rx="15"/><rect x="80" y="84" width="216" height="30" rx="15"/><rect x="80" y="134" width="216" height="30" rx="15"/></g><g fill="#D9B154"><rect x="80" y="34" width="162" height="30" rx="15"/><rect x="80" y="84" width="126" height="30" rx="15"/><rect x="80" y="134" width="81" height="30" rx="15"/></g><g ' . $t . ' font-size="18" font-weight="700" fill="#034D49"><text x="44" y="55">18K</text><text x="44" y="105">14K</text><text x="44" y="155">9K</text></g><g ' . $t . ' font-size="14" font-weight="700" fill="#173B38"><text x="160" y="54">75% gold</text><text x="143" y="104">58.5%</text><text x="120" y="154">37.5%</text></g>',
		);
		return isset( $a[ $k ] ) ? '<svg viewBox="0 0 320 200" aria-hidden="true" focusable="false">' . $a[ $k ] . '</svg>' : '';
	}
	/* Same formula as the helper on product pages: US size = (inside mm - 11.63) / 0.8128. EU size = the inside circumference in mm. */
	function tjs_gd_tool() {
		return '<section class="tool" aria-labelledby="gd-t"><div class="tl"><p class="k">Ring size calculator</p><h2 id="gd-t">Find your size now</h2><fieldset><legend class="screen-reader-text">What did you measure?</legend><label><input type="radio" name="gdm" value="d" checked><span>A ring I own</span></label><label><input type="radio" name="gdm" value="c"><span>My finger</span></label></fieldset><label class="mm" for="gd-n"><b>Inside diameter</b><span><input id="gd-n" type="number" inputmode="decimal" step="0.1" min="14" max="23" value="17.3"> mm</span></label><input id="gd-r" type="range" step="0.1" min="14" max="23" value="17.3" aria-label="Inside diameter in millimetres"><p class="er" role="alert"></p></div><div class="tr" aria-live="polite"><p>Your size is about</p><div><span><b data-us>7</b>US</span><span><b data-eu>54</b>EU</span></div><p class="sm" data-more></p><a href="' . esc_url( home_url( '/product-category/rings/' ) ) . '">Shop rings</a></div></section>';
	}
	function tjs_gd_page( $post ) {
		$conf = tjs_gd_conf();
		$c    = isset( $conf[ $post->post_name ] ) ? $conf[ $post->post_name ] : array( (int) get_post_thumbnail_id( $post ), array() );
		$html = apply_filters( 'the_content', get_the_content( null, false, $post ) );
		$end  = '';
		$html = preg_replace_callback( '#<p[^>]*data-tjs-guide-links[^>]*>.*?</p>#s', function ( $m ) use ( &$end ) {
			$end .= $m[0];
			return '';
		}, $html );
		$part = preg_split( '#(?=<h2\b)#', $html );
		$lead = array_shift( $part );
		if ( $part ) {
			$n = count( $part ) - 1;
			if ( preg_match( '#^(.*</(?:p|ul|ol)>\s*)(<p\b(?:(?!<p\b).)*</p>)\s*$#s', $part[ $n ], $m ) ) {
				$part[ $n ] = $m[1];
				$end       .= $m[2];
			}
		}
		$blog = (int) get_option( 'page_for_posts' );
		$h    = '<main id="main" class="tjg" role="main"><div class="w"><header class="hd"><div><a class="k" href="' . esc_url( $blog ? get_permalink( $blog ) : home_url( '/blog/' ) ) . '">Jewellery guides</a><h1>' . esc_html( get_the_title( $post ) ) . '</h1><div class="ld">' . $lead . '</div></div><figure>' . tjs_gd_img( $c[0], 'large', '(max-width:767px) 92vw, 560px', true ) . '</figure></header>';
		if ( 'find-your-ring-size-at-home' === $post->post_name ) {
			$h .= tjs_gd_tool();
		}
		$cards = array();
		foreach ( $part as $i => $s ) {
			$v   = isset( $c[1][ $i ] ) ? $c[1][ $i ] : '';
			$pic = 0 === strpos( (string) $v, 's:' ) ? tjs_gd_art( substr( $v, 2 ) ) : ( $v ? tjs_gd_img( $v, 'woocommerce_single', '(max-width:767px) 92vw, 380px' ) : '' );
			$cards[] = '<section class="c' . ( $pic ? '' : ' txt' ) . '">' . ( $pic ? '<figure' . ( 0 === strpos( (string) $v, 's:' ) ? ' class="art"' : '' ) . '>' . $pic . '</figure>' : '' ) . '<div>' . $s . '</div></section>';
		}
		$np = count( preg_grep( '/^<section class="c">/', $cards ) );
		$h .= '<div class="cs n' . ( 1 === $np ? 1 : ( 0 === $np % 3 || $np > 4 ? 3 : 2 ) ) . '">' . implode( '', $cards ) . '</div>';
		if ( $end ) {
			$h .= '<aside class="nx">' . $end . '</aside>';
		}
		$all = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 30, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ids', 'no_found_rows' => true ) );
		$at  = array_search( $post->ID, $all, true );
		$all = array_slice( array_merge( array_slice( $all, (int) $at + 1 ), array_slice( $all, 0, (int) $at ) ), 0, 3 );
		if ( $all ) {
			$h .= '<nav class="mr" aria-label="More guides"><h2>More guides</h2><div>';
			foreach ( $all as $id ) {
				$s  = get_post_field( 'post_name', $id );
				$h .= '<a href="' . esc_url( get_permalink( $id ) ) . '"><figure>' . tjs_gd_img( isset( $conf[ $s ] ) ? $conf[ $s ][0] : (int) get_post_thumbnail_id( $id ), 'woocommerce_single', '(max-width:767px) 40vw, 380px' ) . '</figure><b>' . esc_html( get_the_title( $id ) ) . '</b></a>';
			}
			$h .= '</div></nav>';
		}
		return $h . '</div></main>';
	}
	add_action( 'wp_head', function () {
		if ( ! is_singular( 'post' ) && ! is_home() && ! is_category() ) {
			return;
		}
		echo '<style id="tjs-guides">' . <<<'CSS'
html body .tjg{display:block;padding:34px 0 80px;font-family:"DM Sans",system-ui,sans-serif;color:#173B38;background:none}
.tjg *{box-sizing:border-box}.tjg .w{width:min(1200px,calc(100% - 40px));margin:0 auto}.tjg figure{margin:0}
html body .tjg h1,html body .tjg h2,html body .tjg .mr b{font-family:Philosopher,'Cormorant Garamond',Georgia,serif;letter-spacing:0;text-transform:none}
html body .tjg p,html body .tjg li{font-size:17px;line-height:1.65;color:#36524D;margin:0 0 14px}html body .tjg p:last-child,html body .tjg li:last-child{margin-bottom:0}
.tjg .hd{display:grid;grid-template-columns:1.1fr .9fr;border-radius:26px;overflow:hidden;background:radial-gradient(60% 100% at 84% 10%,rgba(38,176,152,.28),transparent 70%),linear-gradient(135deg,#032F2B,#0B665A);box-shadow:0 18px 40px rgba(6,60,54,.18)}
.tjg .hd>div{padding:clamp(28px,5vw,64px);align-self:center}.tjg .hd figure{min-height:420px;position:relative}.tjg .hd img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
html body .tjg .k{display:inline-block;margin:0 0 14px;font:700 13px/1.4 "DM Sans",sans-serif;letter-spacing:.14em;text-transform:uppercase;color:#8A6420}html body .tjg .hd .k{padding:4px 0;color:#F1D999}html body .tjg .hd .k:hover{text-decoration:underline;text-underline-offset:4px}
html body .tjg h1{margin:0 0 16px;font-size:clamp(32px,4vw,52px);line-height:1.12;color:#FFF9EA;text-wrap:balance}html body .tjg .ld p{font-size:18px;color:#DDEDE8;max-width:52ch}
.tjg .cs{display:grid;gap:24px;margin-top:34px;grid-template-columns:repeat(6,minmax(0,1fr))}.tjg .c{grid-column:span 3;display:flex;flex-direction:column;border:1px solid #E9DDC3;border-radius:22px;overflow:hidden;background:#FFFDF8;box-shadow:0 10px 26px rgba(23,59,56,.06)}.tjg .n3 .c{grid-column:span 2}.tjg .cs .c.txt{grid-column:1/-1}
.tjg .c>div{padding:26px 28px 30px}.tjg .c figure{position:relative;flex:none;overflow:hidden;aspect-ratio:4/3;background:#0A4B45}.tjg .n3 .c figure{aspect-ratio:1/1}.tjg .c figure img{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:cover}.tjg .cs .c figure.art{aspect-ratio:16/10;display:grid;place-items:center;padding:14px;background:linear-gradient(160deg,#FBF4E4,#EEF6F2)}.tjg .art svg{width:100%;max-width:400px;height:100%}
@media (min-width:768px){.tjg .n1 .c:not(.txt){grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr;align-items:center}.tjg .n1 .c:not(.txt)>div{padding:32px 40px}.tjg .n1 .c figure{height:100%}}
html body .tjg .c h2{margin:0 0 10px;font-size:clamp(23px,2.2vw,29px);line-height:1.2;color:#034D49}
html body .tjg .c ul{list-style:none;margin:0;padding:0;display:grid;gap:12px}html body .tjg .c.txt ul{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 34px}
html body .tjg .c li{position:relative;margin:0;padding:0 0 0 34px}html body .tjg .c li::before{content:"";position:absolute;left:0;top:4px;width:20px;height:20px;border-radius:50%;background:#0B665A url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 10.500l2.700 2.700L14 7.500'/%3E%3C/svg%3E") center/20px}
html body .tjg .c li strong{color:#034D49}
html body .tjg .c a,html body .tjg .nx a{color:#0B665A;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.tjg .nx{margin-top:24px;padding:28px 32px;border-radius:22px;border-left:4px solid #B98A35;background:#F7F0DF}
.tjg .mr{margin-top:64px}html body .tjg .mr h2{margin:0 0 22px;font-size:clamp(27px,3vw,36px);color:#173B38}.tjg .mr>div{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
html body .tjg .mr a{display:block;border:1px solid #E9DDC3;border-radius:22px;overflow:hidden;background:#FFFDF8;color:#173B38;text-decoration:none;transition:transform .25s,box-shadow .25s}.tjg .mr figure{aspect-ratio:16/11;overflow:hidden;background:#0A4B45}.tjg .mr img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .5s}html body .tjg .mr b{display:block;padding:20px 22px 24px;font-size:21px;line-height:1.25;font-weight:700}
@media (hover:hover){html body .tjg .mr a:hover{transform:translateY(-4px);box-shadow:0 18px 34px rgba(23,59,56,.14)}.tjg .mr a:hover img{transform:scale(1.05)}}
html body .tjg a:focus-visible,html body .tjg input:focus-visible,html body .tjg input:focus-visible+span{outline:3px solid #B98A35;outline-offset:3px}
.tjg .tool{display:grid;grid-template-columns:1.25fr .75fr;margin-top:34px;border:1px solid #E3CF9F;border-radius:26px;overflow:hidden;background:#FFFDF8;box-shadow:0 14px 34px rgba(23,59,56,.08)}.tjg .tl{padding:clamp(24px,4vw,44px)}html body .tjg .tl h2{margin:0 0 22px;font-size:clamp(27px,3vw,36px);color:#034D49}
.tjg .tool fieldset{display:flex;gap:10px;margin:0 0 24px;padding:0;border:0}.tjg .tool fieldset label{position:relative;flex:1;margin:0;cursor:pointer}.tjg .tool fieldset input{position:absolute;opacity:0;inset:0;width:100%;height:100%;margin:0}.tjg .tool fieldset span{display:grid;place-items:center;min-height:52px;padding:8px 14px;border:1.500px solid #B9CFC9;border-radius:999px;font-size:16px;font-weight:700;text-align:center;color:#173B38}.tjg .tool fieldset input:checked+span{background:#034D49;border-color:#034D49;color:#fff}
.tjg .tool .mm{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 12px;font-size:16px;color:#173B38}.tjg .tool .mm span{white-space:nowrap}html body .tjg #gd-n{display:inline-block;width:104px;height:50px;margin:0 6px 0 0;padding:0 10px;border:1.500px solid #6F8F88;border-radius:12px;background:#fff;font:700 20px/1 "DM Sans",sans-serif;text-align:center;color:#034D49}
html body .tjg #gd-r{display:block;width:100%;height:32px;margin:0;padding:0;border:0;background:none;box-shadow:none;accent-color:#0B665A;cursor:pointer}html body .tjg .er{min-height:22px;margin:8px 0 0;font-size:15px;color:#9B1C1C}
.tjg .tr{display:flex;flex-direction:column;justify-content:center;align-items:center;gap:14px;padding:32px 24px;text-align:center;background:linear-gradient(150deg,#032F2B,#0B665A)}html body .tjg .tr p{margin:0;color:#DDEDE8}html body .tjg .tr .sm{font-size:15px;line-height:1.5;max-width:28ch}.tjg .tr>div{display:flex;gap:14px}.tjg .tr span{min-width:96px;padding:14px 12px 12px;border:1px solid rgba(241,217,153,.55);border-radius:18px;font-size:14px;font-weight:700;letter-spacing:.1em;color:#F1D999}.tjg .tr span b{display:block;font:700 40px/1.1 Philosopher,Georgia,serif;letter-spacing:0;color:#FFF9EA}
html body .tjg .tr a{display:inline-flex;align-items:center;min-height:48px;padding:0 28px;border-radius:999px;background:#F1D999;color:#032F2B;font-weight:700;text-decoration:none}html body .tjg .tr a:hover{background:#FFF0C4}
@media (max-width:1023px){.tjg .n3 .c{grid-column:span 3}}
@media (max-width:767px){html body .tjg{padding:20px 0 56px}.tjg .w{width:calc(100% - 32px)}.tjg .hd,.tjg .tool{grid-template-columns:minmax(0,1fr)}.tjg .hd figure{order:-1;min-height:0;aspect-ratio:4/3}.tjg .cs,.tjg .mr>div{gap:16px}.tjg .cs .c,.tjg .n3 .c{grid-column:1/-1}html body .tjg .c.txt ul{grid-template-columns:minmax(0,1fr)}.tjg .n3 .c figure{aspect-ratio:4/3}.tjg .c>div{padding:22px 20px 24px}.tjg .nx{padding:22px 20px}.tjg .mr{margin-top:46px}.tjg .mr>div{grid-template-columns:minmax(0,1fr)}html body .tjg .mr a{display:grid;grid-template-columns:38% 1fr;align-items:center}.tjg .mr figure{aspect-ratio:1/1}html body .tjg .mr b{padding:14px 16px;font-size:19px}}
.tjg.ix .mr{margin-top:34px}
@media (min-width:1024px){.tjg.ix .mr>div{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media (prefers-reduced-motion:reduce){.tjg *{transition:none!important}}
CSS
			. '</style>';
	}, 100 );
	/* The Jewellery Blog page: every guide as a photo card. */
	function tjs_gd_index() {
		$conf = tjs_gd_conf();
		$h    = '<main id="main" class="tjg ix" role="main"><div class="w"><header class="hd"><div><p class="k">The Jewels Store</p><h1>Jewellery Guides</h1><div class="ld"><p>Simple advice on diamonds, gold, sizes and care, to help you choose a piece you will love.</p></div></div><figure>' . tjs_gd_img( 6561, 'large', '(max-width:767px) 92vw, 560px', true ) . '</figure></header><nav class="mr" aria-label="All guides"><div>';
		foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 60, 'no_found_rows' => true ) ) as $p ) {
			$h .= '<a href="' . esc_url( get_permalink( $p ) ) . '"><figure>' . tjs_gd_img( isset( $conf[ $p->post_name ] ) ? $conf[ $p->post_name ][0] : (int) get_post_thumbnail_id( $p ), 'woocommerce_single', '(max-width:767px) 40vw, 380px' ) . '</figure><b>' . esc_html( get_the_title( $p ) ) . '</b></a>';
		}
		return $h . '</div></nav></div></main>';
	}
	add_action( 'template_redirect', function () {
		if ( is_feed() || is_paged() || ! ( ( is_home() && ! is_front_page() ) || is_category( 'jewellery-guides' ) ) ) {
			return;
		}
		get_header();
		echo tjs_gd_index(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		get_footer();
		exit;
	}, PHP_INT_MAX );
	/* Prints the guide in place of the theme's blog page. */
	add_action( 'template_redirect', function () {
		if ( ! is_singular( 'post' ) || is_preview() || is_feed() || is_embed() || post_password_required() ) {
			return;
		}
		the_post();
		get_header();
		echo tjs_gd_page( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts and the post's own content.
		if ( 'find-your-ring-size-at-home' === get_post_field( 'post_name' ) ) {
			echo <<<'JS'
<script id="tjs-gd-js">(function(){var t=document.querySelector('.tjg .tool');if(!t)return;var n=t.querySelector('#gd-n'),r=t.querySelector('#gd-r'),q=function(s){return t.querySelector(s);},d=1;
function show(v){var lo=+n.min,hi=+n.max,ok=v>=lo&&v<=hi;q('.er').textContent=ok?'':'Please enter a measurement from '+lo+' to '+hi+' mm.';if(!ok)return;var mm=d?v:v/Math.PI,us=Math.round((mm-11.63)/0.8128*2)/2;q('[data-us]').textContent=us;q('[data-eu]').textContent=Math.round(mm*Math.PI);q('[data-more]').textContent=(d?'That is about '+(mm*Math.PI).toFixed(1)+' mm around the finger.':'That is about '+mm.toFixed(1)+' mm across the inside of the ring.')+' Between two sizes? Choose the larger one.';}
n.addEventListener('input',function(){var v=parseFloat(n.value);if(v>=+n.min&&v<=+n.max)r.value=v;show(v);});r.addEventListener('input',function(){n.value=r.value;show(+r.value);});
[].forEach.call(t.querySelectorAll('[name=gdm]'),function(i){i.addEventListener('change',function(){var was=parseFloat(n.value),old=d;d=t.querySelector('[name=gdm]:checked').value==='d';if(!(was>0))was=old?17.3:54.3;var v=old===d?was:d?was/Math.PI:was*Math.PI,lo=d?14:44,hi=d?23:72;[n,r].forEach(function(e){e.min=lo;e.max=hi;});v=Math.min(hi,Math.max(lo,Math.round(v*10)/10));n.value=v;r.value=v;q('.mm b').textContent=d?'Inside diameter':'Around my finger';r.setAttribute('aria-label',(d?'Inside diameter':'Around my finger')+' in millimetres');show(v);});});show(+n.value);})();</script>
JS;
		}
		get_footer();
		exit;
	}, PHP_INT_MAX );
}
