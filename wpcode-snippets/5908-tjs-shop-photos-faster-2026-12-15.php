/**
 * TJS Shop photos load faster, 2026-12-15 (owner: "Yes, shop images").
 * Speed Optimizer turns off WordPress's own lazy loading and skips ShopBuilder card photos, so every card photo
 * downloaded at once, each 720x800. This snippet, for ShopBuilder product cards only:
 *   1. lets the browser wait with photos below the screen (the first 4 products still load straight away);
 *   2. offers 360x400 and 540x600 copies (same crop as 720x800) so each screen picks the size it needs.
 *   3. stops the imagesLoaded helper (used by ShopBuilder to hide its loader) from fetching a second, full-size copy
 *      of every photo the browser is still holding back.
 * Copies are made from the original on first view, at most 6 per page view; WebP copies come from "TJS WebP Backfill".
 * Nothing existing is changed. Undo: deactivate. The extra -360x400 / -540x600 files can stay.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

add_filter( 'rtsb/loop/eager_image_count', function () {
	return 4;
} );

if ( ! function_exists( 'tjs_card_srcset' ) ) {
	/** srcset for a 720x800 card photo, or '' when the smaller copies are not available yet. */
	function tjs_card_srcset( $id ) {
		static $budget = 6, $memo = array();
		if ( isset( $memo[ $id ] ) ) {
			return $memo[ $id ];
		}
		$memo[ $id ] = '';
		$file        = get_attached_file( $id );
		$full        = wp_get_attachment_url( $id );
		if ( ! $file || ! $full || ! preg_match( '/^(.+)(\.(?:jpe?g|png|webp))$/i', $file, $f ) || ! preg_match( '/^(.+)(\.(?:jpe?g|png|webp))$/i', $full, $u ) || ! file_exists( $f[1] . '-720x800' . $f[2] ) ) {
			return '';
		}
		$set = array();
		foreach ( array( array( 360, 400 ), array( 540, 600 ) ) as $s ) {
			$name = '-' . $s[0] . 'x' . $s[1];
			if ( ! file_exists( $f[1] . $name . $f[2] ) ) {
				if ( $budget < 1 ) {
					return '';
				}
				$budget--;
				$editor = wp_get_image_editor( $file );
				if ( is_wp_error( $editor ) || is_wp_error( $editor->resize( $s[0], $s[1], true ) ) ) {
					return '';
				}
				$saved = $editor->save( $f[1] . $name . $f[2] );
				if ( is_wp_error( $saved ) || (int) $saved['width'] !== $s[0] || (int) $saved['height'] !== $s[1] ) {
					return '';
				}
				if ( ! wp_next_scheduled( 'tjs_webp_backfill_one', array( (int) $id ) ) ) {
					wp_schedule_single_event( time() + 60, 'tjs_webp_backfill_one', array( (int) $id ) );
				}
			}
			$set[] = $u[1] . $name . $u[2] . ' ' . $s[0] . 'w';
		}
		$set[]       = $u[1] . '-720x800' . $u[2] . ' 720w';
		$memo[ $id ] = implode( ', ', $set );
		return $memo[ $id ];
	}
}

add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment, $size ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || empty( $attr['class'] ) || false === strpos( $attr['class'], 'rtsb-product-image' ) ) {
		return $attr;
	}
	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	if ( false !== strpos( $attr['class'], 'rtsb-img-hover' ) ) {
		$attr['fetchpriority'] = 'low';
	}
	// ShopBuilder calls this filter a second time, without a src, only for its own 720x800 crop.
	if ( empty( $attr['src'] ) && is_object( $attachment ) ) {
		$set = tjs_card_srcset( (int) $attachment->ID );
		if ( $set ) {
			$attr['srcset'] = $set;
			$attr['sizes']  = '(max-width: 767px) 46vw, (max-width: 1024px) 34vw, 340px';
		}
	}
	return $attr;
}, 99, 3 );

add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<script id="tjs-lazy-cards">(function(w){var v=w.imagesLoaded;function fix(f){if(f&&f.prototype&&f.prototype.addImage&&!f.prototype.tjsLazy){var o=f.prototype.addImage;f.prototype.tjsLazy=1;f.prototype.addImage=function(i){if(i.loading==="lazy"&&!i.naturalWidth&&i.classList.contains("rtsb-product-image"))return;return o.call(this,i);};}return f;}fix(v);try{Object.defineProperty(w,"imagesLoaded",{configurable:true,enumerable:true,get:function(){return v;},set:function(f){v=fix(f);}});}catch(e){}})(window);</script>';
}, 1 );

/* 15 Dec, owner: "Yes, put it live". Shop, category, tag and product search pages: first photo shows sooner.
   a) ShopBuilder no longer keeps the products hidden for 200 ms; b) seven small style files not needed for the first
   view load just after it (kept, because quick view uses some); c) no page fade-in after the products are showing. */
if ( ! function_exists( 'tjs_is_listing' ) ) {
	function tjs_is_listing() {
		return ! is_admin() && ! isset( $_GET['elementor-preview'] ) && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) );
	}
}

add_filter( 'rtsb/builder/content_reveal_delay', function ( $ms ) {
	return tjs_is_listing() ? 0 : $ms;
} );

add_filter( 'style_loader_tag', function ( $tag, $handle, $href ) {
	if ( ! tjs_is_listing() || ! preg_match( '/dashicons|photoswipe|default-skin|rtwpvg|nouislider|magnific-popup|table-of-contents/', $href ) ) {
		return $tag;
	}
	$late = preg_replace( "/media=(['\"])all\\1/", "media='print' onload=\"this.media='all'\"", $tag, 1 );
	return $late === $tag ? $tag : $late . '<noscript>' . $tag . '</noscript>';
}, 30, 3 );

add_action( 'wp_head', function () {
	if ( tjs_is_listing() ) {
		echo '<style id="tjs-listing-first-view">.rtsb-builder-content.content-invisible{visibility:visible!important;opacity:1!important;animation:none!important}.rtsb-content-loader.element-loading{visibility:visible!important;opacity:1!important}.rtsb-content-loader.element-loading~.rtsb-elements-loading{opacity:0!important}html.tjs-breakpoint-animate body .site-content{animation:none!important}</style>';
	}
}, 100 );

/* 15 Dec, owner: "Yes, fix the jumping". Shop, category, tag and product search pages: the phone search button, the
   All / Silver / Gold bar, the search heading and the filter lists are put in place while the page is being read, not after
   it is showing, and room is kept for the filter heading and the header. The older snippets (5231, 5474, 5537) still hold the same code
   and skip what is already there, so a change to one of those parts must be made here too. */
add_action( 'wp_head', function () {
	if ( ! tjs_is_listing() || ! function_exists( 'tjs_pp2_data' ) ) {
		return;
	}
	echo '<style id="tjs-steady-css">' . <<<'TJSCSS'
@media (min-width:1280px){#content.site-content{margin-top:76px}}
@media (min-width:1024px){html.tjs-early .rtsb-archive-filters-wrapper:not(.tjs-mobile-filter-panel)::before{content:"";display:block;height:71px}
html.tjs-early .rtsb-archive-filters-wrapper.expand-all .rtsb-product-filters:not(.active)>.filter-content{max-height:none!important;height:auto!important;overflow:visible!important;opacity:1!important;transition:none!important}}
@media (min-width:1024px){.tjs-filter-drawer-head strong{white-space:nowrap}}
@media (max-width:1023px){html.tjs-early body .rtsb-archive-filters.has-mobile-toggle .rtsb-archive-filters-wrapper:not(.tjs-mobile-filter-panel){display:none!important}html.tjs-early body .rtsb-archive-filters.has-mobile-toggle .rtsb-filter-mobile-toggle{display:block!important}}
TJSCSS
	. '</style><script id="tjs-steady-js">window.tjsEarly=' . wp_json_encode( tjs_pp2_data() ) . ';' . <<<'TJSJS'
(function(d){var D=window.tjsEarly||{},H=d.documentElement;H.classList.add('tjs-early');
function q(s,r){return (r||d).querySelector(s);}
function el(t,c,x){var e=d.createElement(t);if(c)e.className=c;if(x!=null)e.textContent=x;return e;}
/* Phone header: search button (same as 5231 makeMobileSearchButton) */
function search(){var s=q('#masthead .rt-shop-icons'),m=s&&q('.header-offcanvas-menu',s);if(!m||!m.nextElementSibling||q('.tjs-mobile-search-button',s))return;
var b=el('button','tjs-mobile-search-button');b.type='button';b.setAttribute('aria-label','Search jewellery');b.innerHTML='<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"></circle><path d="m16.3 16.3 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>';s.insertBefore(b,m.nextSibling);}
/* All pieces / Silver / Gold bar (same as 5537 silverStrip) */
function bar(){var M=d.body&&d.body.classList.contains('woocommerce-shop')?'all':D.metal,c=M&&q('.elementor-element-a59823d>.elementor-widget-wrap');if(!c||q('.tjs-metal-bar'))return;
var b=el('div','tjs-metal-bar tjs-metal-'+M),n=el('nav');n.setAttribute('aria-label','Shop by metal');
[['all','All pieces','',location.origin+'/shop/'],['silver','Silver','s',D.silver],['gold','Gold','g',D.gold]].forEach(function(t){var a=el('a',t[0]===M?'on':'');a.href=t[3];if(t[2])a.appendChild(el('i',t[2]));a.appendChild(d.createTextNode(t[1]));if(t[0]===M)a.setAttribute('aria-current','page');n.appendChild(a);});
b.appendChild(n);var p=el('p','tjs-from'),f=el('span','',M==='gold'?'Gold and diamonds, with a price or a personal quote':M==='silver'?'925 sterling silver, priced by weight':'Silver is priced by weight');
if(M!=='gold'&&D.from>0){var r=el('span','tjs-from-price',', from ');r.appendChild(el('b','','AED '+(+D.from).toLocaleString('en-US',{minimumFractionDigits:D.from%1?2:0,maximumFractionDigits:2})));f.appendChild(r);}
p.appendChild(f);b.appendChild(p);c.insertBefore(b,c.firstChild);}
/* "Search results for" heading (same as 5231 repairSearchPresentation) */
function heading(){var t=(new URLSearchParams(location.search).get('s')||'').trim(),r=t&&q('.rtsb-archive-result-count'),s=r&&r.closest('.elementor-section');if(!s||q('.tjs-search-heading'))return;
var h=el('header','tjs-search-heading');h.appendChild(el('p','','THE JEWELS STORE'));h.appendChild(el('h1','','Search results for "'+t+'"'));s.parentNode.insertBefore(h,s);}
/* Filter lists: useful order and "Show more" (same as 5474 layout(), which skips lists marked tjsFf) */
var O=['9k','14k','18k','22k','24k','rings','earrings','pendants','necklaces','bracelets','sets','brooches'],MAX=7;
function lists(){[].forEach.call(d.querySelectorAll('.rtsb-archive-filters .filter-content>ul.product-filters:not([data-tjs-ff])'),function(u){var g=u.closest('.rtsb-product-filters'),l=[].slice.call(u.children);
if(!g||!g.nextElementSibling||g.classList.contains('rtsb-sale-filter')||!l.length||!q('input.rtsb-checkbox-filter',l[0]))return;u.setAttribute('data-tjs-ff','1');
var k=function(x){return O.indexOf(q('input',x).value);};
if(/product_cat|gold-purity/.test(u.getAttribute('data-taxonomy-name')||''))l.sort(function(a,b){var x=k(a),y=k(b);return (x<0?99:x)-(y<0?99:y);}).forEach(function(x){u.appendChild(x);});
if(l.length<=MAX+1)return;l.forEach(function(x,i){if(i>=MAX)x.classList.add('tjs-more');});
var b=el('button','tjs-more-btn');b.type='button';function set(){var o=u.classList.contains('tjs-open');b.textContent=o?'Show less':'Show '+(l.length-MAX)+' more';b.setAttribute('aria-expanded',o);}
b.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();u.classList.toggle('tjs-open');set();});
if(l.some(function(x,i){return i>=MAX&&q('input.checked',x);}))u.classList.add('tjs-open');set();u.after(b);});}
function run(){[search,bar,heading,lists].forEach(function(f){try{f();}catch(e){}});}
var m=new MutationObserver(function(){if(!d.body)return;run();if(q('.rtsb-products-container .rtsb-grid-item'))m.disconnect();});m.observe(d,{childList:true,subtree:true});
d.addEventListener('DOMContentLoaded',function(){run();m.disconnect();});
window.addEventListener('load',function(){setTimeout(function(){H.classList.remove('tjs-early');},1500);});
})(document);
TJSJS
	. '</script>';
}, 100004 );
