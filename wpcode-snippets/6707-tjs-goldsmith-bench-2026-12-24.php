/**
 * TJS Goldsmith bench, 2026-12-24. Owner: "Put these in the About pages" (their own bench clips and photo) and, for /bespoke/,
 * "I want something like this please goldsmithing in the likes of it".
 * About page: the theme's two stock photos give way to the real bench clips and photo; "Start a custom request" opens /bespoke/.
 * Bespoke page: a goldsmith opening, three ways to start (each fills in the form's first question), how a piece is made, then the form (Forminator 5659).
 * Clips are silent loops, play only while on screen, and stay still for visitors who switch motion off. Media ids: 6700, 6701, 6702, 6703, 6704, 6705, 6706.
 * Undo: deactivate (both pages go back to what they were; nothing in the pages themselves was changed).
 */
if ( ! function_exists( 'tjs_wb_clip' ) ) {
	function tjs_wb_clip( $n, $alt, $cls = '' ) {
		$m = array( 'film' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-about-film.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-about-film-still.jpg', 1080, 608 ), 'bench-pave' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-pave.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-pave-still.jpg', 848, 540 ), 'bench-shape' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-shape.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-shape-still.jpg', 576, 720 ), 'bench-stones' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-stones.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-bench-stones-still.jpg', 576, 720 ), 'setting' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-setting.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-setting-still.jpg', 848, 540 ), 'filing' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-filing.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-filing-still.jpg', 418, 522 ), 'flowers' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-flowers.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-workshop-flowers-still.jpg', 636, 416 ), 'pro-setting' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-goldsmith-stone-setting.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-goldsmith-stone-setting-still.jpg', 1080, 688 ), 'pro-filing' => array( 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-goldsmith-ring-filing.mp4', 'https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-goldsmith-ring-filing-still.jpg', 720, 900 ) );
		$c = $m[ $n ];
		return '<video class="wb-v ' . esc_attr( $cls ) . '" muted loop playsinline preload="none" width="' . $c[2] . '" height="' . $c[3] . '" poster="' . esc_url( $c[1] ) . '" data-clip="' . esc_url( $c[0] ) . '" role="img" aria-label="' . esc_attr( $alt ) . '"></video>';
	}
	function tjs_wb_photo( $cls = '' ) {
		return '<img class="' . esc_attr( $cls ) . '" src="https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-goldsmith-setting-diamond-flowers.jpeg" width="960" height="1280" loading="lazy" decoding="async" alt="A goldsmith setting diamonds in flower-shaped pieces by hand">';
	}
	add_filter( 'elementor/widget/render_content', function ( $h, $w ) {
		if ( ! is_page( 'about-us' ) ) {
			return $h;
		}
		if ( in_array( $w->get_name(), array( 'image', 'e-image' ), true ) && false !== strpos( $h, 'service-2-1' ) ) {
			/* 25 Dec: the owner's own film (flower-shaped diamond piece), one wide frame with a vignette and a film look; a taller cut on phones. Before: two Pexels clips (pro-setting, pro-filing). */
			return '<div class="wb-bench"><div class="wb-film">' . str_replace( '<video ', '<video data-m="https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-about-film-phone.mp4" data-mp="https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-about-film-phone-still.jpg" ', tjs_wb_clip( 'film', 'A jeweller setting diamonds in a flower-shaped piece' ) ) . '</div><button type="button" class="wb-pp" aria-label="Pause the video" aria-pressed="false" hidden><svg class="a" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><rect x="2" y="1" width="3.5" height="12" rx="1" fill="currentColor"/><rect x="8.5" y="1" width="3.5" height="12" rx="1" fill="currentColor"/></svg><svg class="b" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M3 1.5v11l9-5.5z" fill="currentColor"/></svg></button></div>';
		}
		if ( in_array( $w->get_name(), array( 'image', 'e-image' ), true ) && false !== strpos( $h, 'colaboration_img2-1' ) ) {
			/* 25 Dec: a stock clip instead of the workshop photo, smaller and with the same vignette as the film above (owner). */
			return '<div class="wb-phw">' . tjs_wb_clip( 'pro-filing', 'A jeweller shaping a gold ring by hand' ) . '</div>';
		}
		if ( false !== strpos( $h, 'START A CUSTOM REQUEST' ) ) {
			$h = str_replace( '/contact-us/', '/bespoke/', $h );
		}
		return str_replace( array( 'favorite', 'Color adds', 'you—the' ), array( 'favourite', 'Colour adds', 'you, the' ), $h );
	}, 98, 2 );
	add_filter( 'the_content', function ( $c ) {
		if ( ! is_page( 'bespoke' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $c, 'class="wb"' ) || false === strpos( $c, 'class="tjs-bespoke"' ) ) {
			return $c;
		}
		$i = strpos( $c, '<h1' );
		$j = strpos( $c, '[forminator_form' );
		if ( false === $i || false === $j ) {
			return $c;
		}
		$w = array(
			array( 'new', 'A new design', 'Bring a photo, a sketch or just an idea. We draw it with you in gold and stones.' ),
			array( 'change', 'A change to one of our pieces', 'Another gold colour, stone, shape or size on a design you already like.' ),
			array( 'remake', 'New life for your own jewellery', 'Reset the stones or remake the gold you no longer wear into something you will.' ),
		);
		$s = array(
			array( 'You share the idea', 'Send photos or sketches, your budget and when you need it.' ),
			array( 'We agree the design and price', 'We talk through the gold, the stones and the size. Nothing is made until you say yes.' ),
			array( 'It is made at the bench', 'The gold is shaped and filed, and the stones are set by hand.' ),
			array( 'You wear it', 'Your piece is finished, checked and handed over to you.' ),
		);
		$h = '<div class="wb"><section class="wb-hero"><div><p class="wb-k">Bespoke jewellery</p><h1>Made by hand, at the goldsmith’s bench.</h1><p>Have a piece in mind that you can’t find in the shop? Tell us about it. We work out the design, the gold and stones, and the price with you, then make it.</p><a class="wb-go" href="#tjs-start">Start your design</a></div>' . tjs_wb_clip( 'bench-pave', 'Small stones being set in a gold piece at the bench' ) . '</section>';
		$h .= '<section class="wb-ways" aria-label="Ways to start">';
		foreach ( $w as $x ) {
			$h .= '<a href="#tjs-start" data-way="' . $x[0] . '"><strong>' . $x[1] . '</strong><span>' . $x[2] . '</span></a>';
		}
		$h .= '</section><section class="wb-how"><div class="wb-pics">' . tjs_wb_clip( 'bench-stones', 'A small diamond being placed in a gold setting' ) . tjs_wb_clip( 'bench-shape', 'A goldsmith filing a ring by hand' ) . '</div><div><h2>How your piece is made</h2><ol>';
		foreach ( $s as $x ) {
			$h .= '<li><strong>' . $x[0] . '</strong><span>' . $x[1] . '</span></li>';
		}
		$h .= '</ol></div></section></div>';
		$p = strpos( $c, '<div class="tjs-bespoke"' );
		/* 28 Dec 2026 (owner: "Put this above the bespoke page"): the form comes first, then the banner, the three ways to start and the steps. */
		return substr( $c, 0, $i ) . '<h2 id="tjs-start">Tell us about your piece</h2><p class="ff-in">A few details are enough. We’ll reply to talk through the design and the price.</p>' . substr( $c, $j ) . $h;
	}, 5 );
	add_action( 'wp_head', function () {
		if ( ! is_page( array( 'about-us', 'bespoke' ) ) ) {
			return;
		}
		echo '<style id="tjs-wb-css">' . <<<'TJSCSS'
.wb-v,.wb img,.wb-ph{display:block;width:100%;object-fit:cover;background:#0B2F2B}
.wb-bench{width:100%}.wb-trio{display:grid;grid-template-columns:minmax(0,1.96fr) minmax(0,1fr);gap:14px;width:100%}.wb-trio .wb-v{height:100%!important;border-radius:18px}.wb-trio .a{aspect-ratio:848/540}.wb-trio .b{aspect-ratio:auto;min-height:0}
.wb-film{position:relative;overflow:hidden;border-radius:20px;background:#04110F;box-shadow:0 30px 70px rgba(0,12,10,.5)}.wb-film .wb-v{height:auto!important;aspect-ratio:16/9;border-radius:0;background:#04110F;filter:contrast(1.1) saturate(.8) brightness(.96) sepia(.07)}
.wb-film::after{content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;background:radial-gradient(ellipse 72% 76% at 50% 48%,rgba(3,14,12,0) 42%,rgba(3,14,12,.46) 74%,rgba(3,14,12,.9) 100%),linear-gradient(180deg,rgba(3,14,12,.34),rgba(3,14,12,0) 24%,rgba(3,14,12,0) 74%,rgba(3,14,12,.5));box-shadow:inset 0 0 0 1px rgba(233,205,140,.18)}
html body .wb-cap{margin:14px 4px 0!important;font-size:15px!important;line-height:1.5;color:#D8E8E2!important}
.wb-phw{position:relative;overflow:hidden;width:100%;max-width:400px;margin:0 auto;align-self:center;border-radius:20px;background:#04110F;box-shadow:0 18px 44px rgba(5,47,42,.22)}.wb-phw .wb-v{height:auto!important;aspect-ratio:4/5;border-radius:0;filter:contrast(1.08) saturate(.92) brightness(1.12) sepia(.05)}
.wb-phw::after{content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;background:radial-gradient(ellipse 78% 74% at 50% 50%,rgba(3,14,12,0) 44%,rgba(3,14,12,.4) 76%,rgba(3,14,12,.84) 100%);box-shadow:inset 0 0 0 1px rgba(233,205,140,.18)}
@media (max-width:767px){.wb-phw{max-width:290px}}
/* About opening: the homepage banner's look, edge to edge, the film behind the words (owner, 25 Dec) */
html body.page-id-326.page:not(.home) #content.site-content{padding-top:0!important}
html body .elementor-326>.elementor-element-a930e04.elementor-element-a930e04{max-width:none;margin:0;padding-top:0;padding-right:0;padding-left:0}
html body .elementor-326>.elementor-element-a930e04.elementor-element-a930e04>.e-con:not(.elementor-element-05af35a){align-self:center;width:min(1144px,calc(100% - max(32px,8%)));max-width:none}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a{display:flex;flex-direction:row;align-items:center;width:100%;max-width:none;margin:0;min-height:clamp(520px,60vh,640px);padding:72px max(40px,calc((100% - 1160px)/2));border:0!important;border-radius:0;background:#05302B!important;box-shadow:none}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417{flex:0 1 auto;width:100%;max-width:min(600px,46vw);padding:0;gap:0}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417>p:first-child{display:flex;align-items:center;gap:14px;margin:0 0 16px;font:700 12px/1.6 "DM Sans",system-ui,sans-serif;letter-spacing:.16em}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417>p:first-child::before{content:"";flex:none;width:36px;height:1px;background:#E9C25A}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a h1{margin:0 0 20px;font-size:clamp(42px,5.2vw,74px);line-height:1.04;letter-spacing:-.01em;text-wrap:balance}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417>p:not(:first-child){margin:0 0 28px;max-width:500px;font-size:18px;line-height:1.6;color:rgba(241,248,245,.9)!important}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a .elementor-element-2afc70a{padding:0;gap:14px;flex-wrap:wrap}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a .elementor-element-2afc70a a{display:inline-flex;align-items:center;justify-content:center;min-height:56px;padding:0 28px;font-size:14px;font-weight:700!important;letter-spacing:.08em}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.wb-bench{position:absolute;z-index:0;inset:0 0 0 30%;width:auto}
.elementor-element.elementor-element-05af35a.elementor-element-05af35a .wb-film{height:100%;border-radius:0;box-shadow:none;background:#05302B}
.elementor-element.elementor-element-05af35a.elementor-element-05af35a .wb-film .wb-v{position:absolute;inset:0;width:100%;height:100%!important;aspect-ratio:auto;filter:contrast(1.06) saturate(.85) brightness(1.12)}
.elementor-element.elementor-element-05af35a.elementor-element-05af35a .wb-film::after{background:linear-gradient(90deg,#05302B 0%,rgba(5,48,43,.72) 24%,rgba(5,48,43,.12) 58%,rgba(5,48,43,.2) 100%),linear-gradient(0deg,rgba(4,38,34,.7),rgba(4,38,34,0) 34%);box-shadow:none}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a::after{content:"";z-index:0!important;inset:-400px 0 0!important;width:auto!important;height:auto!important;opacity:.75;transform:none;background:var(--sn,none)!important;background-size:300px 400px!important;animation:xmSn 14s linear infinite}
.wb-pp{position:absolute;z-index:2;right:24px;top:24px;display:flex;align-items:center;justify-content:center;width:44px;height:44px;padding:0;border:1px solid rgba(255,249,234,.55);border-radius:50%;background:rgba(4,38,34,.45);color:#FFF9EA;cursor:pointer}.wb-pp[hidden]{display:none}.wb-pp:focus-visible{outline:2px solid #F2C84B;outline-offset:3px}
.wb-pp .b,.wb-pp[aria-pressed=true] .a{display:none}.wb-pp[aria-pressed=true] .b{display:block}
@supports ((-webkit-background-clip:text) or (background-clip:text)){html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a h1{background:linear-gradient(100deg,#FFFDF6 20%,#F8E29A 88%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;padding-bottom:.06em}}
@media (min-width:1280px){html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a{min-height:clamp(500px,calc(100vh - 264px),640px);padding-top:52px;padding-bottom:52px}}
@media (max-width:767px){html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a{align-items:flex-end;min-height:0;padding:330px 18px 44px}html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417{max-width:none}html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a h1{margin-bottom:12px;font-size:36px}html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.elementor-element-3e15417>p:not(:first-child){margin-bottom:22px;font-size:16px}html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a .elementor-element-2afc70a a{width:100%;min-height:52px}
html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>.wb-bench{inset:0 0 auto;height:440px}.elementor-element.elementor-element-05af35a.elementor-element-05af35a .wb-film::after{background:linear-gradient(0deg,#05302B 0%,rgba(5,48,43,.78) 24%,rgba(5,48,43,.06) 62%)}.wb-pp{right:14px;top:14px}}
@media (prefers-reduced-motion:reduce){html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a::after{animation:none!important}}
.elementor-widget:has(>.elementor-widget-container>.wb-ph),.elementor-widget:has(.wb-phw),.elementor-widget:has(.wb-trio),.elementor-widget:has(.wb-film){opacity:1!important;visibility:visible!important;width:100%}
@media (max-width:767px){.wb-film .wb-v{aspect-ratio:4/5}.wb-trio{grid-template-columns:1fr}.wb-trio .b{aspect-ratio:1}}
.wb{box-sizing:border-box;max-width:1270px;margin:0 auto;padding:40px 20px 0;color:#173B38;font-family:"DM Sans",system-ui,sans-serif}.wb *{box-sizing:border-box}
.wb-hero{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);align-items:stretch;overflow:hidden;border-radius:28px;background:linear-gradient(140deg,#052F2A,#0B5A4E)}
.wb-hero>div{align-self:center;padding:56px clamp(24px,4.4vw,64px)}
html body .wb .wb-k{margin:0 0 14px;color:#F2D58A;font-size:16px;font-weight:600}
html body .wb-hero h1{margin:0 0 18px;color:#FFFDF8;font-size:clamp(34px,3.7vw,54px);line-height:1.12;text-wrap:balance}
html body .wb-hero p:not(.wb-k){margin:0 0 28px;max-width:46ch;color:#E5F0EC;font-size:18px;line-height:1.6}
.wb-hero .wb-v{height:100%;min-height:430px}
html body .wb a.wb-go{display:inline-flex;align-items:center;min-height:52px;padding:0 28px;border-radius:999px;background:#F2C94C;color:#173B38!important;font-size:16px;font-weight:700;text-decoration:none!important}html body .wb a.wb-go:hover{background:#FFDC73}
.wb a:focus-visible{outline:3px solid #B8873C;outline-offset:3px}
.wb-ways{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin:16px 0 0}
html body .wb-ways a{display:block;padding:26px 28px;border:1px solid rgba(217,177,84,.5);border-radius:20px;background:#FFFDF8;color:#173B38!important;text-decoration:none!important;transition:border-color .2s,background .2s}html body .wb-ways a:hover{border-color:#0B574C;background:#F3F8F5}
.wb-ways strong{display:block;margin-bottom:8px;font:600 22px/1.25 "Philosopher","Playfair Display",serif}.wb-ways span{font-size:16px;line-height:1.55;color:#45605B}
.wb-how{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(28px,5vw,72px);align-items:center;margin:72px 0 24px}
.wb-pics{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;align-items:end}.wb-pics img,.wb-pics .wb-v{height:auto;aspect-ratio:4/5;border-radius:20px}.wb-pics .wb-v{margin-bottom:-34px}
html body .wb-how h2{margin:0 0 24px;font-size:clamp(28px,2.8vw,40px);line-height:1.2;color:#173B38}
.wb-how ol{display:grid;gap:20px;margin:0;padding:0;list-style:none;counter-reset:s}.wb-how li{position:relative;margin:0;padding:0 0 0 58px;counter-increment:s}
.wb-how li::before{content:counter(s);position:absolute;left:0;top:0;display:grid;place-items:center;width:40px;height:40px;border:1px solid #B8873C;border-radius:50%;color:#7A5616;font:600 18px/1 "Philosopher",serif}
.wb-how strong{display:block;font-size:18px;line-height:1.35}.wb-how span{font-size:16px;line-height:1.55;color:#45605B}
html body #tjs-start{margin:0 0 14px;scroll-margin-top:120px;font-size:clamp(28px,2.8vw,40px)}
@media (max-width:900px){.wb{padding:20px 15px 0}.wb-hero{grid-template-columns:minmax(0,1fr);border-radius:22px}.wb-hero .wb-v{order:-1;min-height:0;aspect-ratio:848/540}.wb-hero>div{padding:30px 22px 34px}.wb-ways{grid-template-columns:minmax(0,1fr);gap:12px}html body .wb-ways a{padding:20px 22px}.wb-how{grid-template-columns:minmax(0,1fr);margin:48px 0 8px}.wb-pics .wb-v{margin-bottom:0}}
/* the form: one card, choices to tap instead of lists, contact details last */
html body .tjs-bespoke+.wb,html body .tjs-bespoke~.wb{padding-top:0;padding-bottom:64px}html body .tjs-bespoke{max-width:860px!important;margin:44px auto 44px!important;padding:52px clamp(22px,6vw,72px) 56px!important;border:1px solid rgba(217,177,84,.5);border-radius:28px;background:#FFFDF8;box-shadow:0 18px 50px rgba(5,47,42,.08)}
html body .tjs-bespoke #tjs-start{margin:0 0 10px;text-align:center;color:#173B38}
html body .tjs-bespoke>p.ff-in{max-width:none;margin:0 auto 34px!important;text-align:center;font-size:17px;line-height:1.55;color:#45605B!important}
html body #forminator-module-5659.ff:not([style*="none"]){display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 20px}
html body #forminator-module-5659.ff>*{grid-column:1/-1}html body #forminator-module-5659.ff>.forminator-row{margin:0!important}html body #forminator-module-5659.ff>.forminator-hidden{display:none!important}
html body #forminator-module-5659.ff .forminator-label{display:block;margin:0 0 10px!important;font-size:16px!important;font-weight:600!important;line-height:1.35!important;color:#173B38!important}
html body #forminator-module-5659.ff .forminator-description{font-size:14px!important;color:#5C564C!important}html body #forminator-module-5659.ff .forminator-description span[data-limit],html body #forminator-module-5659.ff .ff-quiet .forminator-description{display:none!important}
html body #forminator-module-5659.ff .forminator-input,html body #forminator-module-5659.ff .forminator-textarea{min-height:52px;padding:13px 16px!important;border:1px solid #C9BFA9!important;border-radius:14px!important;background:#fff!important;font-size:16px!important;line-height:1.5!important;color:#173B38!important;box-shadow:none!important}
html body #forminator-module-5659.ff .forminator-textarea{min-height:120px!important}
html body #forminator-module-5659.ff .forminator-input:focus,html body #forminator-module-5659.ff .forminator-textarea:focus{border-color:#0B574C!important;outline:2px solid #0B574C!important;outline-offset:1px}
html body #forminator-module-5659.ff ::placeholder{color:#767061;opacity:1}
.ff-pick .select2-container{display:none!important}.ff-pick select{position:absolute!important;width:1px!important;height:1px!important;min-height:0!important;padding:0!important;border:0!important;opacity:0;pointer-events:none;clip-path:inset(50%)}
.ff-chips{display:flex;flex-wrap:wrap;gap:10px}.ff-chips label{position:relative;margin:0!important;cursor:pointer}.ff-chips input{position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;cursor:pointer}
.ff-chips span{display:flex;align-items:center;min-height:46px;padding:0 20px;border:1px solid #C9BFA9;border-radius:999px;background:#fff;color:#173B38;font:500 16px/1.3 "DM Sans",system-ui,sans-serif;transition:background .15s,border-color .15s,color .15s}
.ff-chips label:hover span{border-color:#0B574C}.ff-chips input:checked+span{border-color:#0B574C;background:#0B574C;color:#fff}.ff-chips input:focus-visible+span{outline:3px solid #B8873C;outline-offset:2px}
html body #forminator-module-5659.ff .forminator-multi-upload{min-height:0!important;padding:22px 16px!important;border:1.5px dashed #B9AD93!important;border-radius:14px!important;background:#FBF7EE!important}html body #forminator-module-5659.ff .forminator-multi-upload:hover{border-color:#0B574C!important}
html body #forminator-module-5659.ff .forminator-multi-upload p{margin:0!important;font-size:16px!important;color:#45605B!important}html body #forminator-module-5659.ff .forminator-multi-upload a{color:#0B574C!important;font-weight:600}html body #forminator-module-5659.ff .forminator-multi-upload .forminator-icon-upload{color:#0B574C!important}
html body #forminator-module-5659.ff .forminator-button-submit{display:block!important;width:100%!important;min-height:56px;margin:4px 0 0!important;border-radius:999px!important;font-size:17px!important;font-weight:700!important}
html body #forminator-module-5659.ff .forminator-error-message{margin-top:8px!important;padding:0!important;border:0!important;background:none!important;font-size:14px!important;color:#A3231B!important}
@media (min-width:640px){html body #forminator-module-5659.ff>.ff-half{grid-column:span 1}}
@media (max-width:639px){html body .tjs-bespoke{margin:22px 15px 28px!important;padding:32px 18px 34px!important;border-radius:22px}html body #forminator-module-5659.ff{gap:22px}.ff-chips{gap:8px}.ff-chips span{padding:0 16px}}
@media (prefers-reduced-motion:reduce){.wb a{transition:none!important}.ff-chips span{transition:none}}
TJSCSS
		. '</style>';
	}, 100010 );
	/* 28 Dec 2026 (owner: "Make the Bespoke Page Whatsapp mandatory when sending a request"): the form's own phone field is required (set once in Forminator, so
	   the server refuses a request without it), and the answer must have 7 to 15 digits. */
	add_action( 'admin_init', function () {
		if ( '1' === get_option( 'tjs_bespoke_wa' ) || ! class_exists( 'Forminator_API' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$r = Forminator_API::update_form_field( 5659, 'phone-1', array(
			'required'         => 'true',
			'required_message' => 'Please enter your WhatsApp number so we can reply.',
			'field_label'      => 'WhatsApp number',
			'placeholder'      => '+971 50 123 4567',
		) );
		if ( ! is_wp_error( $r ) ) {
			update_option( 'tjs_bespoke_wa', '1', false );
		}
	} );
	add_filter( 'forminator_custom_form_submit_errors', function ( $e, $form_id ) {
		if ( 5659 === (int) $form_id && ! empty( $_POST['phone-1'] ) ) {
			$n = strlen( preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['phone-1'] ) ) ) );
			if ( $n < 7 || $n > 15 ) {
				$e[]['phone-1'] = 'Please enter a full WhatsApp number, for example +971 50 123 4567.';
			}
		}
		return $e;
	}, 10, 2 );
	add_action( 'wp_footer', function () {
		if ( ! is_page( array( 'about-us', 'bespoke' ) ) ) {
			return;
		}
		echo '<script id="tjs-wb-js">' . <<<'TJSJS'
(function(){var V=[].slice.call(document.querySelectorAll('.wb-v'));V.forEach(function(v){var m=v.getAttribute('data-m');if(!m)return;v.defaultPlaybackRate=v.playbackRate=.85;if(matchMedia('(max-width:767px)').matches){v.setAttribute('data-clip',m);v.poster=v.getAttribute('data-mp');}});if(!matchMedia('(prefers-reduced-motion: reduce)').matches&&window.IntersectionObserver){var o=new IntersectionObserver(function(E){E.forEach(function(e){var v=e.target;if(e.isIntersecting){if(v.stopped)return;if(!v.src)v.src=v.getAttribute('data-clip');/* not data-src: the host's lazy loader would load it again and stop it */var p=v.play();if(p&&p.catch)p.catch(function(){});}else if(v.src)v.pause();});},{rootMargin:'120px'});V.forEach(function(v){v.muted=true;o.observe(v);});
[].forEach.call(document.querySelectorAll('.wb-pp'),function(b){var v=b.parentNode.querySelector('video');b.hidden=false;b.addEventListener('click',function(){v.stopped=!v.stopped;b.setAttribute('aria-pressed',v.stopped);if(v.stopped)v.pause();else{var p=v.play();if(p&&p.catch)p.catch(function(){});}});});}
[].forEach.call(document.querySelectorAll('[data-way]'),function(a){a.addEventListener('click',function(){var s=document.querySelector('#forminator-module-5659 [name="select-1"]');if(!s)return;s.value=a.getAttribute('data-way');if(window.jQuery)jQuery(s).trigger('change');else s.dispatchEvent(new Event('change',{bubbles:true}));});});})();
/* the form */
(function(){var F=document.getElementById('forminator-module-5659'),N=F&&F.querySelector('#name-1');if(!N)return;var top=N.closest('.forminator-row');
function row(n){var e=F.querySelector('#'+n);return e?e.closest('.forminator-row'):null;}function say(n,t){var l=F.querySelector('#'+n+' .forminator-label');if(l&&l.firstChild)l.firstChild.nodeValue=t+' ';}
['select-1','select-2','textarea-1','upload-1'].forEach(function(n){var r=row(n);if(r)top.parentNode.insertBefore(r,top);});['name-1','email-1','phone-1','text-1'].forEach(function(n){var r=row(n);if(r)r.classList.add('ff-half');});
['text-1','textarea-1'].forEach(function(n){var r=row(n);if(r)r.classList.add('ff-quiet');});
say('select-2','What kind of piece?');say('textarea-1','Tell us your idea');say('upload-1','Photos or sketches (optional)');say('text-1','Budget in AED (optional)');
var h=F.querySelector('[name="phone-1"]');if(h){h.type='tel';h.setAttribute('autocomplete','tel');h.setAttribute('inputmode','tel');}
var t=F.querySelector('[name="textarea-1"]');if(t)t.placeholder='For example: an oval diamond ring in yellow gold, needed by March';
var d=F.querySelector('#upload-1 .forminator-description');if(d)d.textContent='Up to 5 files, 10 MB each.';
var p=F.querySelector('#upload-1 .forminator-multi-upload p');if(p&&p.firstChild){p.firstChild.nodeValue='Drop files here, or ';var a=p.querySelector('a');if(a)a.textContent='choose them from your device';}
['select-1','select-2'].forEach(function(n){var s=F.querySelector('[name="'+n+'"]'),r=row(n);if(!s||!r)return;var l=r.querySelector('.forminator-label'),g=document.createElement('div');g.className='ff-chips';g.setAttribute('role','radiogroup');g.setAttribute('aria-required','true');if(l){g.setAttribute('aria-labelledby',l.id);l.removeAttribute('for');}
[].forEach.call(s.options,function(o){if(!o.value)return;var w=document.createElement('label'),i=document.createElement('input'),b=document.createElement('span');i.type='radio';i.name='ff-'+n;i.value=o.value;i.setAttribute('form','ff-none');b.textContent=o.textContent.trim();w.appendChild(i);w.appendChild(b);g.appendChild(w);i.addEventListener('change',function(){s.value=i.value;if(window.jQuery)jQuery(s).trigger('change');else s.dispatchEvent(new Event('change',{bubbles:true}));});});
function sync(){[].forEach.call(g.querySelectorAll('input'),function(i){i.checked=i.value===s.value;});}
if(window.jQuery)jQuery(s).on('change',sync);else s.addEventListener('change',sync);r.querySelector('.forminator-field').insertBefore(g,l?l.nextSibling:null);r.classList.add('ff-pick');s.setAttribute('tabindex','-1');s.setAttribute('aria-hidden','true');sync();});
F.classList.add('ff');})();
TJSJS
		. '</script>';
	}, 40 );
}
