/**
 * TJS Category Intros — 2026-11-13 (WPCode PHP snippet, Run Everywhere). Owner-approved text, stored as each product
 * category's own description (Products > Categories), shown under the category heading so shoppers and Google get a
 * short, factual summary. The heading itself is added on the server by snippet 5231 (tjs-archive-heading); this
 * buffer starts earlier (priority 0) so it runs after that heading is in place. Categories without a description
 * show nothing extra. Undo: deactivate this snippet (descriptions stay in the categories).
 */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! function_exists( 'is_product_category' ) || ! is_product_category() || is_paged() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term || is_wp_error( $term ) || '' === trim( (string) $term->description ) ) {
		return;
	}
	$intro = '<p class="tjs-archive-intro">' . esc_html( wp_strip_all_tags( $term->description ) ) . '</p>';
	ob_start( function ( $html ) use ( $intro ) {
		if ( false !== strpos( $html, '<p class="tjs-archive-intro"' ) ) {
			return $html;
		}
		return preg_replace( '#(<header class="tjs-page-heading tjs-archive-heading">.*?</h1>)#s', '$1' . $intro, $html, 1 );
	} );
}, 0 );

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return;
	}
	echo '<style id="tjs-archive-intro-css">html body .tjs-archive-heading .tjs-archive-intro{max-width:720px;width:100%;margin:12px auto 0 !important;align-self:center !important;justify-self:center !important;padding:0 8px;font-family:"DM Sans",sans-serif;font-size:16px;line-height:1.65;font-weight:400;letter-spacing:0;text-transform:none;color:#5c5c5c;text-align:center}@media (max-width:767px){html body .tjs-archive-heading .tjs-archive-intro{font-size:15px;line-height:1.6;margin-top:8px}}</style>';
}, 99 );

/*
 * 30 Dec 2026 (owner: "For these page headers, can we have them as videos, with their diamond shapes?"). Each diamond shape page
 * shows a turning diamond in its own cut: two in the heading on computers, one above the title on phones and tablets.
 * The films are our own 3D drawings (TheJewelsStore/site-checks/lib/gems.html + gemvid.mjs), black behind, blended into the green.
 * Nothing plays for people who ask for less motion or save data; there is a pause button.
 */
if ( ! function_exists( 'tjs_gem_key' ) ) {
	function tjs_gem_key() {
		static $k = null;
		if ( null !== $k ) {
			return $k;
		}
		$k = '';
		if ( ! is_admin() && function_exists( 'is_product_category' ) && is_product_category() ) {
			$t   = get_queried_object();
			$map = array(
				'diamond-shapes' => 'round', 'round-diamonds' => 'round', 'oval-diamonds' => 'oval', 'pear-diamonds' => 'pear', 'marquise-diamonds' => 'marquise',
				'emerald-cut-diamonds' => 'emerald', 'cushion-cut-diamonds' => 'cushion', 'radiant-cut-diamonds' => 'radiant', 'asscher-cut-diamonds' => 'asscher',
				'heart-cut-diamonds' => 'heart', 'baguette-diamonds' => 'baguette',
			);
			$k   = $t && isset( $t->slug, $map[ $t->slug ] ) ? $map[ $t->slug ] : '';
		}
		return $k;
	}
	add_filter( 'body_class', function ( $c ) {
		if ( tjs_gem_key() ) {
			$c[] = 'tjs-has-gem';
		}
		return $c;
	} );
	add_action( 'template_redirect', function () {
		$k = tjs_gem_key();
		if ( ! $k ) {
			return;
		}
		$up  = wp_get_upload_dir();
		$u   = set_url_scheme( $up['baseurl'] . '/2026/12/tjs-shape-' . $k );
		$v   = '<video class="tjs-gem %s" muted loop playsinline preload="none" width="560" height="560" poster="' . esc_url( $u . '-still.jpg' ) . '" data-src="' . esc_url( $u . '.mp4' ) . '"></video>';
		$add = '<div class="tjs-gems" aria-hidden="true">' . sprintf( $v, 'l' ) . sprintf( $v, 'r' ) . '</div><button type="button" class="tjs-gem-b" aria-label="Pause the diamond video" hidden></button>';
		ob_start( function ( $html ) use ( $add ) {
			return preg_replace_callback( '#<header class="tjs-page-heading tjs-archive-heading">.*?(?=</header>)#s', function ( $m ) use ( $add ) {
				return $m[0] . $add;
			}, $html, 1 ) ?? $html;
		} );
	}, 0 );
	add_action( 'wp_head', function () {
		if ( ! tjs_gem_key() ) {
			return;
		}
		echo '<style id="tjs-gem-css">' . <<<'TJSCSS'
html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading{isolation:isolate}
html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading::after{display:none}
html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading>.tjs-gems{position:absolute;inset:0;z-index:0;margin:0;max-width:none;width:auto;pointer-events:none;mix-blend-mode:screen}
.tjs-gems .tjs-gem{position:absolute;top:50%;width:clamp(190px,20vw,310px);height:auto;aspect-ratio:1;object-fit:cover;transform:translateY(-50%)}
.tjs-gems .r{right:1.5%}.tjs-gems .l{left:1.5%;transform:translateY(-50%) scaleX(-1)}
html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading>.tjs-gem-b{position:absolute;z-index:2;right:10px;bottom:10px;width:36px;height:36px;min-height:0;margin:0;padding:0;border:1px solid rgba(246,222,151,.55);border-radius:50%;background:rgba(5,48,43,.72);cursor:pointer}
.tjs-gem-b[hidden]{display:none!important}
.tjs-gem-b::before{content:"";position:absolute;left:12px;top:11px;height:12px;border:solid #FBE9B4;border-width:0 3px;box-sizing:content-box;width:4px}
.tjs-gem-b.is-off::before{left:14px;width:0;height:0;border-width:6px 0 6px 10px;border-color:transparent transparent transparent #FBE9B4}
.tjs-gem-b:focus-visible{outline:2px solid #FBE9B4;outline-offset:2px}
@media (min-width:1024px){html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading{min-height:264px!important;display:flex!important;flex-direction:column;justify-content:center;align-items:center}html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading>.tjs-archive-intro{max-width:calc(100% - 2*clamp(190px,20vw,310px) - 24px)!important;text-wrap:balance}}
@media (max-width:1023px){
html body.tjs-has-gem .tjs-page-heading.tjs-archive-heading{padding-top:176px!important}
.tjs-gems .l{display:none}.tjs-gems .r{right:auto;left:50%;top:4px;width:184px;transform:translateX(-50%)}
}
TJSCSS
		. '</style>';
	}, 100020 );
	add_action( 'wp_footer', function () {
		if ( ! tjs_gem_key() ) {
			return;
		}
		echo '<script id="tjs-gem-js">' . <<<'TJSJS'
(function(){'use strict';var b=document.querySelector('.tjs-gem-b'),v=[].slice.call(document.querySelectorAll('.tjs-gem')),h=b&&b.parentNode,off=false,seen=true;if(!b||!v.length)return;
var c=navigator.connection||{};if(c.saveData||matchMedia('(prefers-reduced-motion:reduce)').matches)off=true;
function show(x){return getComputedStyle(x).display!=='none';}
function run(){v.forEach(function(x,i){if(off||!seen||!show(x)){x.pause();return;}if(!x.src){x.src=x.getAttribute('data-src');if(!i)x.addEventListener('loadedmetadata',function(){x.currentTime=x.duration/2;},{once:true});}var p=x.play();if(p&&p.catch)p.catch(function(){});});
b.classList.toggle('is-off',off);b.setAttribute('aria-label',off?'Play the diamond video':'Pause the diamond video');b.hidden=false;}
b.addEventListener('click',function(){off=!off;run();});
if('IntersectionObserver' in window)new IntersectionObserver(function(e){seen=e[e.length-1].isIntersecting;if(ready)run();}).observe(h);
var ready=false;function go(){ready=true;run();}
if(document.readyState==='complete')go();else window.addEventListener('load',go);window.addEventListener('resize',function(){if(ready)run();});
})();
TJSJS
		. '</script>';
	}, 100020 );
}
