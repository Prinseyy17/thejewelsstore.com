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
.tjs-budget{box-sizing:border-box;width:100%;display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 0 20px}.tjs-budget span{margin-right:6px;font:700 15px/1.3 "DM Sans",sans-serif;color:#173B38}html body .tjs-budget a{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;border:1px solid #0B574C;border-radius:999px;background:#fff;font:600 14px/1.2 "DM Sans",sans-serif;color:#0B4A41!important;text-decoration:none!important}html body .tjs-budget a:hover,html body .tjs-budget a.on{background:#173B38;border-color:#173B38;color:#fff!important}
@media (max-width:767px){.tjs-budget span{flex:1 1 100%;margin:0}html body .tjs-budget a{padding:0 13px}}
@media (min-width:1280px){#content.site-content{margin-top:96px}}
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
function bar(){var M=d.body&&d.body.classList.contains('woocommerce-shop')?'all':D.metal,c=M&&q('.elementor-element-a59823d>.elementor-widget-wrap');if(!c||!D.silver||q('.tjs-metal-bar'))return;
var b=el('div','tjs-metal-bar tjs-metal-'+M),n=el('nav');n.setAttribute('aria-label','Shop by metal');
[['all','All pieces','',location.origin+'/shop/'],['silver','Silver','s',D.silver],['gold','Gold','g',D.gold]].forEach(function(t){var a=el('a',t[0]===M?'on':'');a.href=t[3];if(t[2])a.appendChild(el('i',t[2]));a.appendChild(d.createTextNode(t[1]));if(t[0]===M)a.setAttribute('aria-current','page');n.appendChild(a);});
b.appendChild(n);var p=el('p','tjs-from'),f=el('span','',M==='gold'?'Gold and diamonds, with a price or a personal quote':M==='silver'?'925 sterling silver, priced by weight':'Silver is priced by weight');
if(M!=='gold'&&D.from>0){var r=el('span','tjs-from-price',', from ');r.appendChild(el('b','','AED '+(+D.from).toLocaleString('en-US',{minimumFractionDigits:D.from%1?2:0,maximumFractionDigits:2})));f.appendChild(r);}
p.appendChild(f);b.appendChild(p);c.insertBefore(b,c.firstChild);}
/* 24 Dec 2026: Shop by budget (only here; links come from 5635 through tjsEarly) */
function budget(){var L=D.budget||[],c=L.length&&q('.elementor-element-a59823d>.elementor-widget-wrap');if(!c||q('.tjs-budget'))return;
var n=el('nav','tjs-budget');n.setAttribute('aria-label','Shop by budget');n.appendChild(el('span','','Shop by budget'));
L.forEach(function(x){var a=el('a',x[2]?'on':'',x[0]);a.href=x[1];if(x[2])a.setAttribute('aria-current','page');n.appendChild(a);});c.insertBefore(n,c.firstChild);}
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
function run(){[search,bar,budget,heading,lists].forEach(function(f){try{f();}catch(e){}});}
var m=new MutationObserver(function(){if(!d.body)return;run();if(q('.rtsb-products-container .rtsb-grid-item'))m.disconnect();});m.observe(d,{childList:true,subtree:true});
d.addEventListener('DOMContentLoaded',function(){run();m.disconnect();});
window.addEventListener('load',function(){setTimeout(function(){H.classList.remove('tjs-early');},1500);});
})(document);
TJSJS
	. '</script>';
}, 100004 );

/* 15 Dec, owner: "Yes, fix home page". All pages: room for the two-row header is kept from the start (1280px and wider; 5519 fine-tunes it).
   Home: the theme no longer doubles that space while loading, no fade and slide after the page is already showing, and the
   banner text appears once it is complete. */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) {
		return;
	}
	echo '<style id="tjs-steady-all">@media (min-width:1280px){#content.site-content{margin-top:96px}html body.home .fixed-header-space{height:74px!important}}html.tjs-breakpoint-animate body.home .site-content{animation:none!important}.tjsh2 .hero-v:not(:has(>.hv-btn))>.w{visibility:hidden}</style>';
}, 100005 );

/* 15 Dec, owner: "Yes, fix both". Contact page and empty cart: the phone list, directions link, opening hours card, message
   buttons and "Good places to start" tiles are put in place while the page is being read. The older snippets (4891, 5534,
   5537, 5663) still hold the same parts and skip what is already there, so change both places. Cart with pieces in it,
   screens exactly 768px wide (an iPad held upright): the table used the phone and the desktop layout at once and squashed the name. */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || ! function_exists( 'is_cart' ) || ! ( is_cart() || is_page( 'contact-us' ) ) ) {
		return;
	}
	echo '<style id="tjs-steady-cc-css">' . <<<'TJSCSS'
.tjs-contact-actions{margin-top:30px;padding:30px;border:1px solid rgba(184,135,60,.25);border-radius:18px;background:linear-gradient(145deg,#FFF9F0,#F7EFE3);box-shadow:0 14px 34px rgba(4,59,53,.08)}.tjs-contact-actions p{max-width:520px;margin:0 0 22px;color:#42635F;font:400 15px/1.7 Manrope,sans-serif}.tjs-contact-actions>div{display:flex;flex-wrap:wrap;gap:12px}.tjs-contact-actions a{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 22px;border-radius:999px;font:700 12px/1.3 Manrope,sans-serif;letter-spacing:.04em;text-decoration:none!important;text-transform:uppercase;transition:transform .2s ease,box-shadow .2s ease}.tjs-contact-primary{background:#087E7A;color:#fff!important;box-shadow:0 10px 22px rgba(8,126,122,.18)}.tjs-contact-secondary{border:1px solid rgba(8,126,122,.35);background:#fff;color:#075047!important}@media(max-width:767px){.tjs-contact-actions{padding:22px}.tjs-contact-actions a{width:100%}}
@media (min-width:768px) and (max-width:768.98px){html body.woocommerce-cart .woocommerce-cart-form table.shop_table.cart{display:table!important}html body.woocommerce-cart .woocommerce-cart-form table.cart tbody{display:table-row-group!important}html body.woocommerce-cart .woocommerce-cart-form table.cart tr{display:table-row!important;width:auto!important}html body.woocommerce-cart .woocommerce-cart-form table.cart.cart tr td{display:table-cell!important;width:auto!important}html body.woocommerce-cart .woocommerce-cart-form table.cart.cart tr :is(td,th).product-thumbnail.product-thumbnail{display:table-cell!important;width:116px!important}}
TJSCSS
	. '</style><script id="tjs-steady-cc-js">' . <<<'TJSJS'
(function(d){function q(s,r){return (r||d).querySelector(s);}
function el(t,c,x){var e=d.createElement(t);if(c)e.className=c;if(x!=null)e.textContent=x;return e;}
function link(c,h,x){var a=el('a',c,x);a.href=h;return a;}
var NEW='+971 4 370 8132';function tel(n){return 'tel:'+n.replace(/[^\d+]/g,'');}
/* Contact: one number per line (same as 5534 phones() and 5663 phones()) */
var nums=[];
function phones(){var w=q('.elementor-element-2842fea'),p=w&&w.nextElementSibling&&q('.content-holder p',w);if(!p||p.getAttribute('data-tjs-ph'))return;nums=(p.textContent.match(/\+?\d[\d\s]{7,}\d/g)||[]).map(function(s){return s.trim();});if(!nums.length)return;
var l=nums.indexOf(NEW)<0?[NEW].concat(nums):nums;w.setAttribute('data-tjs-04','1');p.setAttribute('data-tjs-ph','1');p.textContent='';p.className=(p.className+' tjs-phone-list').trim();l.forEach(function(n){p.appendChild(link('',tel(n),n));});}
/* Contact: directions link and opening hours card (same as 5537 contact()) */
function state(){var r={};new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Dubai',weekday:'short',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date()).forEach(function(x){r[x.type]=x.value;});
var n=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(r.weekday),m=(+r.hour)*60+(+r.minute),k=n>=1&&n<=5;if(k&&m>=660&&m<1200)return [true,'Open now · until 20:00'];if(k&&m<660)return [false,'Closed · opens 11:00 today'];if(n>=1&&n<=4)return [false,'Closed · opens tomorrow 11:00'];return [false,'Closed · opens Mon 11:00'];}
function hours(){var l=q('.elementor-element-1998afa');if(!l||!q('.elementor-element-875e0d1')||l.getAttribute('data-tjs-c'))return;l.setAttribute('data-tjs-c','1');
var c=q('.content-holder',l),h=l.cloneNode(true),s=state();if(c){var a=link('tjs-map-link','https://www.google.com/maps/search/?api=1&query='+encodeURIComponent('Gold Souk, Al Ras, Deira, Dubai'),'Get directions →');a.target='_blank';a.rel='noopener';c.appendChild(a);}
h.removeAttribute('data-id');h.classList.add('tjs-hours-card');var g=q('.icon-wrap svg',h);if(g){g.setAttribute('viewBox','0 0 512 512');g.innerHTML='<path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm57.1 350.1L224.9 294c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h48c6.6 0 12 5.4 12 12v137.7l63.5 46.2c5.4 3.9 6.5 11.4 2.6 16.8l-28.2 38.8c-3.9 5.3-11.4 6.5-16.8 2.6z"></path>';}
var t=q('.info-title',h);if(t)t.textContent='Opening hours';c=q('.content-holder',h);if(c){c.textContent='';c.appendChild(el('p','','Mon – Fri, 11:00 – 20:00'));c.appendChild(el('span','tjs-open-badge'+(s[0]?' is-open':''),s[1]));}l.parentNode.insertBefore(h,l.nextSibling);}
/* Contact: message buttons (same as 4891 improveContactPage, 5537 contactCall() and 5663) */
function actions(){var m=q('.elementor-element-875e0d1'),f=m&&q('.elementor-element-f54bf03',m);if(!f||!nums.length||!q('.description p',f)||q('.tjs-contact-actions',m))return;var mob=nums.filter(function(n){return /^\+971 50/.test(n);})[0];if(!mob)return;
var b=el('div','tjs-contact-actions'),r=el('div');b.appendChild(el('p','','Tell us what you are looking for and our jewellery team will help you personally.'));var w=link('tjs-contact-primary','https://wa.me/'+mob.replace(/\D/g,''),'Chat on WhatsApp');w.target='_blank';w.rel='noopener';r.appendChild(w);
[NEW,mob].concat(nums.filter(function(n){return n!==mob&&n!==NEW;})).forEach(function(n){r.appendChild(link('tjs-contact-secondary',tel(n),'Call '+n));});r.setAttribute('data-tjs-2','1');b.appendChild(r);m.appendChild(b);m.classList.add('tjs-contact-center');}
/* Empty cart: places to start (same as 5534 emptyCart()) */
function empty(){var r=q('body.woocommerce-cart p.return-to-shop');if(!r||q('.tjs-empty-start'))return;function href(s,f){var a=q(s);return a&&a.href?a.href:f;}var o=location.origin,b=el('div','tjs-empty-start'),g=el('div','tjs-empty-tiles');b.appendChild(el('p','','Good places to start'));
[['s','Shop Silver','Sterling silver with coloured stones',href('#menu-item-5387>a',o+'/product-category/silver/')],['g','Shop Gold','Gold and diamond pieces',href('#menu-item-5408>a',o+'/product-category/gold/')],['n','New in','The latest pieces in the store',o+'/shop/?orderby=date']].filter(function(t){return t[0]!=='s'||q('#menu-item-5387');}).forEach(function(t){var a=link('',t[3]),c=el('div');a.appendChild(el('i',t[0]));c.appendChild(el('b','',t[1]));c.appendChild(el('span','',t[2]));a.appendChild(c);g.appendChild(a);});
b.appendChild(g);r.parentNode.insertBefore(b,r.nextSibling);}
function run(){[phones,hours,actions,empty].forEach(function(f){try{f();}catch(e){}});}
var m=new MutationObserver(function(){if(!d.body)return;run();if(q('footer.site-footer'))m.disconnect();});m.observe(d,{childList:true,subtree:true});d.addEventListener('DOMContentLoaded',function(){run();m.disconnect();});
})(document);
TJSJS
	. '</script>';
}, 100006 );

/* 15 Dec, owner: "Yes, fix checkout". The steps line and the folded "Your order" bar are put in place while the page is
   being read, and room is kept for the bar until it arrives. Snippet 5689 still holds the same parts and skips what is
   already there, so change both places. */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || ! function_exists( 'tjs_co2_is_checkout' ) || ! tjs_co2_on() || ! tjs_co2_is_checkout() ) {
		return;
	}
	echo '<style id="tjs-steady-co-css">' . <<<'TJSCSS'
@media (max-width:1023px){html body.tjs-co2 .elementor-3570 .elementor-element-993f829>.elementor-container:not(:has(.rtsb-checkout-order-review))::before{content:"";display:block;order:-1;flex:0 0 auto;width:100%;height:104px}}
@media (max-width:767px){html body.tjs-co2 .elementor-3570 .elementor-element-993f829>.elementor-container:not(:has(.rtsb-checkout-order-review))::before{height:68px}}
TJSCSS
	. '</style><script id="tjs-steady-co-js">' . str_replace( '__CART__', esc_url( wc_get_cart_url() ), <<<'TJSJS'
(function(d){function q(s,r){return (r||d).querySelector(s);}
function steps(){var h=q('.elementor-element-557864f');if(!h||!q('h1',h)||q('.tjs-co-steps')||(d.readyState==='loading'&&!q('.elementor-element-993f829')))return;h.insertAdjacentHTML('beforeend','<ol class="tjs-co-steps" aria-label="Checkout steps"><li><a href="__CART__">Bag</a></li><li aria-current="step">Details and payment</li><li>Order placed</li></ol>');}
function fold(){var w=q('.rtsb-checkout-order-review');if(!w)return;var b=q('.tjs-co-fold',w);
if(!b){b=d.createElement('button');b.type='button';b.className='tjs-co-fold';b.setAttribute('aria-expanded','false');b.setAttribute('aria-controls','order_review');b.innerHTML='<span>Your order<i aria-hidden="true"></i></span><b></b>';w.insertBefore(b,w.firstChild);w.classList.add('tjs-co-folded');b.onclick=function(){var o=w.classList.toggle('tjs-co-folded');b.setAttribute('aria-expanded',o?'false':'true');};}
var t=q('.order-total .amount',w),x=t?t.textContent.replace(/\s+/g,' ').trim().replace(/(\d)([A-Z])/,'$1 $2'):'';if(x&&b.lastChild.textContent!==x)b.lastChild.textContent=x;}
function run(){try{steps();fold();}catch(e){}}
var m=new MutationObserver(run);m.observe(d,{childList:true,subtree:true});d.addEventListener('DOMContentLoaded',function(){m.disconnect();run();});
})(document);
TJSJS
	) . '</script>';
}, 100007 );

/* 16 Dec (owner: "Yes, fix it"): cards with two photos showed the second one on top of the front one, because the card styles
   force every card photo to full opacity. The front photo now shows first; the second fades in only under a mouse. */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="tjs-card-front-photo">'
		. 'html body .rtsb-product.rtsb-double-img .rtsb-product-img img.rtsb-product-image.rtsb-img-hover.rtsb-img-hover.rtsb-img-hover{opacity:0!important;transition:opacity .35s ease!important}'
		. '@media (hover:hover) and (pointer:fine){html body .rtsb-product.rtsb-double-img:hover .rtsb-product-img img.rtsb-product-image.rtsb-img-hover.rtsb-img-hover.rtsb-img-hover{opacity:1!important}}'
		. '</style>';
}, 999 );

/* 17 Dec (owner: "New changes for all of the images, please put all of it in this", with the store's Instagram grid): product photos now have a
   silk-and-stone scene instead of plain cream, so they fill their frames: shop cards, home tiles and the product page. */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="tjs-silk-photos">'
		. 'html body .rtsb-product .rtsb-product-img a.rtsb-img-link img.rtsb-product-image.rtsb-product-image.rtsb-product-image{object-fit:cover!important;width:100%!important;max-width:none!important;height:100%!important;max-height:none!important;inset:0!important;margin:0!important;padding:0!important}'
		. 'html body .catg.catg a.cat img.tjs-mask-img.tjs-mask-img{object-fit:cover!important}'
		. 'html body .rtwpvg-single-image-container.rtwpvg-single-image-container img.rtwpvg-post-image.rtwpvg-post-image{object-fit:cover!important}'
		. '</style>';
}, 1000 );
