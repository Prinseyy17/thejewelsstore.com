/**
 * TJS Page Polish 2, 2026-11-27 (owner: "Add it to the old menu too and continue with the rest").
 * Old menu: second phone number under Contact Info, both tappable.
 * 6. FAQ: new "How are silver pieces priced?" answer; questions tap to open on phones.
 * 7. Shop: All / Silver / Gold bar with "Silver from AED X + VAT"; the same line under "New in silver" on home.
 *    X is the lowest shown price (before VAT) of an in-stock silver piece, cached for an hour and refreshed when a product is saved.
 * 8. Product: icon row for weight, metal, free delivery and VAT in place of the plain text list.
 * 9. Contact: Get directions link and an Opening hours card (Mon to Fri, 11:00 to 20:00, from the footer) with an open-now badge.
 * 2 Dec (owner: "Do 2–6"): Reviews tab hidden while a piece has no reviews (still shown to a logged-in buyer of that piece);
 *    Contact gets a call button for +971 52 885 4793 and its message card is centred on desktop; less empty space on Shop/category
 *    pages on phones; the All / Silver / Gold bar also shows on the Silver and Gold category pages; slimmer cookie banner on phones
 *    (text shortened to two lines with Read more; buttons and wording unchanged).
 * Test without it: ?tjs_nopolish2=1. Undo: deactivate. Local copies: wpcode-page-polish2-2026-11-27.css/.js
 */
function tjs_pp2_silver_from() {
	$v = get_transient( 'tjs_silver_from2' );
	if ( false !== $v ) return (float) $v;
	global $wpdb;
	$min = 0;
	$t = get_term_by( 'slug', 'silver', 'product_cat' );
	if ( $t ) {
		$kids = get_term_children( $t->term_id, 'product_cat' );
		$ids = array_map( 'intval', array_merge( array( $t->term_id ), is_array( $kids ) ? $kids : array() ) );
		$in = implode( ',', $ids );
		$pid = (int) $wpdb->get_var( "SELECT l.product_id FROM {$wpdb->prefix}wc_product_meta_lookup l JOIN {$wpdb->term_relationships} tr ON tr.object_id = l.product_id JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id JOIN {$wpdb->posts} p ON p.ID = l.product_id WHERE tt.taxonomy = 'product_cat' AND tt.term_id IN ($in) AND l.min_price > 0 AND p.post_status = 'publish' AND l.stock_status = 'instock' ORDER BY l.min_price ASC LIMIT 1" );
		$p = $pid ? wc_get_product( $pid ) : null;
		$min = $p ? (float) wc_get_price_to_display( $p ) : 0;
	}
	set_transient( 'tjs_silver_from2', $min, HOUR_IN_SECONDS );
	return $min;
}
add_action( 'woocommerce_update_product', function () { delete_transient( 'tjs_silver_from2' ); } );
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( isset( $tabs['reviews'] ) && $product instanceof WC_Product && 0 === (int) $product->get_review_count() ) {
		$buyer = is_user_logged_in() && wc_customer_bought_product( '', get_current_user_id(), $product->get_id() );
		if ( ! $buyer ) unset( $tabs['reviews'] );
	}
	return $tabs;
}, 98 );
/* 3 Dec (owner: "Do 1 and 3"): with the default "Recommended" order, pieces with a price come first on Shop and category pages,
   including the Load More requests (ShopBuilder action rtsb_load_archive_template). Other sort choices are untouched. */
/* 3 Dec (owner: "Do 1 and 2", speed): the Google Ads tag (gtag.js, AW-18508821029, 151 KB, ~0.6 s of phone CPU on every page) is switched off.
   The Google Ads account behind it was never finished (stopped at billing), so it tracked nothing. Merchant Center listings do not use it.
   To switch it back on when Google Ads is set up: delete this line. */
add_filter( 'woocommerce_gla_disable_gtag_tracking', '__return_true' );
add_filter( 'posts_clauses', function ( $clauses, $q ) {
	$ajax = wp_doing_ajax() && isset( $_REQUEST['action'] ) && 'rtsb_load_archive_template' === $_REQUEST['action'];
	if ( is_admin() && ! $ajax ) return $clauses;
	$main = ! $ajax && $q->is_main_query() && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
	if ( $ajax ) {
		$pt = $q->get( 'post_type' );
		if ( 'product' !== $pt && ! ( is_array( $pt ) && in_array( 'product', $pt, true ) ) ) return $clauses;
	} elseif ( ! $main ) {
		return $clauses;
	}
	$req = isset( $_REQUEST['orderby'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['orderby'] ) ) : '';
	if ( '' !== $req && 'menu_order' !== $req ) return $clauses;
	$ob = $q->get( 'orderby' );
	if ( is_string( $ob ) && '' !== $ob && false === strpos( $ob, 'menu_order' ) ) return $clauses;
	if ( is_array( $ob ) && ! isset( $ob['menu_order'] ) ) return $clauses;
	global $wpdb;
	if ( false === strpos( $clauses['join'], 'tjs_pl' ) ) $clauses['join'] .= " LEFT JOIN {$wpdb->prefix}wc_product_meta_lookup tjs_pl ON tjs_pl.product_id = {$wpdb->posts}.ID";
	$clauses['orderby'] = '( COALESCE( tjs_pl.max_price, 0 ) > 0 ) DESC' . ( $clauses['orderby'] ? ', ' . $clauses['orderby'] : '' );
	return $clauses;
}, 20, 2 );
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nopolish2'] ) ) return;
	echo '<style id="tjs-page-polish2-css">' . <<<'TJSCSS'
/* TJS page polish 2, 2026-11-27 (owner: "Add it to the old menu too and continue with the rest"). */
/* 6. FAQ: tap-to-open questions on phones; desktop keeps the open cards */
.tjs-faq-q{display:block;width:100%;margin:0;padding:0;background:none;border:0;font:inherit;color:inherit;text-align:left;letter-spacing:inherit;text-transform:none;cursor:default;pointer-events:none}
@media (max-width:767px){
html body .tjs-faq article{padding-top:0!important;padding-bottom:0!important;gap:0!important}
html body .tjs-faq .tjs-faq-q{display:flex;justify-content:space-between;align-items:center;gap:14px;min-height:60px;padding:16px 0;cursor:pointer;pointer-events:auto}
html body .tjs-faq .tjs-faq-q::after{content:"";flex:0 0 30px;width:30px;height:30px;border-radius:50%;border:1px solid #EADFC6;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2.5 4.5 6 8l3.5-3.5' fill='none' stroke='%23173B38' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/12px no-repeat;transition:transform .2s ease}
html body .tjs-faq article.tjs-open .tjs-faq-q::after{transform:rotate(180deg);border-color:#D9B768}
html body .tjs-faq article>p{display:none!important;margin:0!important;padding:0 0 18px!important}
html body .tjs-faq article.tjs-open>p{display:block!important}
}
/* 7. Silver from AED X: shop bar (All / Silver / Gold) and a line under "New in silver" on home */
.tjs-metal-bar{box-sizing:border-box;width:100%;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px 20px;margin:0 0 22px;padding:12px 14px 12px 12px;border:1px solid #ECE3D2;border-radius:999px;background:#fff}
.tjs-metal-bar nav{display:flex;flex-wrap:wrap;gap:6px}
.tjs-metal-bar nav a{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 18px;border-radius:999px;border:1px solid transparent;font:700 12.5px/1 "DM Sans",sans-serif;letter-spacing:.12em;text-transform:uppercase;color:#173B38!important;text-decoration:none!important;transition:background .2s ease,border-color .2s ease}
.tjs-metal-bar nav a:hover{border-color:#D9B768}
.tjs-metal-bar nav a.on{background:#173B38;color:#fff!important}
.tjs-metal-bar nav i{width:10px;height:10px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.1)}
.tjs-metal-bar nav i.s{background:linear-gradient(135deg,#F4F6F6,#A9B3B2)}
.tjs-metal-bar nav i.g{background:linear-gradient(135deg,#F7DE8A,#C9922E)}
.tjs-metal-bar .tjs-from{margin:0;padding-right:8px;font:400 14px/1.35 "DM Sans",sans-serif;color:#5B6F6B}
.tjs-from b{color:#173B38;font-weight:700}
@media (max-width:767px){.tjs-metal-bar{border-radius:20px;padding:10px}.tjs-metal-bar nav{width:100%}.tjs-metal-bar nav a{flex:1 1 0;justify-content:center;padding:0 10px;font-size:11.5px}.tjs-metal-bar .tjs-from{width:100%;padding:0 4px 2px;text-align:center}}
.tjs-from-line{margin:-6px 0 22px;font:400 15px/1.45 "DM Sans",sans-serif;color:#5B6F6B}
.tjs-from-price b{white-space:nowrap}
body:not(.tjs-currency-aed) .tjs-from-price{display:none}
/* 8. Product: icon row for weight, metal, delivery and VAT (replaces the plain text list) */
html body .tjs-product-assurance.tjs-ai>div:not(.tjs-product-assurance__links):not(.tjs-ai-grid){display:none!important}
.tjs-ai-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:0 0 4px}
.tjs-ai-grid>div{display:flex;align-items:center;gap:12px;min-width:0;padding:12px;border-radius:14px;background:#fff;border:1px solid #F0E6D3}
.tjs-ai-grid svg{flex:0 0 38px;width:38px;height:38px;padding:9px;border-radius:50%;background:#FBF3E2;stroke:#173B38;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;box-sizing:border-box}
.tjs-ai-grid b{display:block;font:700 14.5px/1.2 "DM Sans",sans-serif;color:#173B38;overflow-wrap:anywhere}
.tjs-ai-grid span{display:block;margin-top:2px;font:400 12.5px/1.3 "DM Sans",sans-serif;color:#5B6F6B}
/* 9. Contact: Google Maps link and opening hours with an open-now badge */
.tjs-map-link{display:inline-block;margin-top:8px;font:700 13px/1.3 "DM Sans",sans-serif;color:#9A6B1F!important;text-decoration:none!important;border-bottom:1px solid rgba(154,107,31,.35)}
.tjs-map-link:hover{color:#173B38!important;border-color:#173B38}
.tjs-hours-card .content-holder p{margin:0 0 8px!important}
.tjs-open-badge{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:999px;font:700 12px/1.2 "DM Sans",sans-serif;background:#F3EEE4;color:#6B5A3A}
.tjs-open-badge::before{content:"";width:8px;height:8px;border-radius:50%;background:#B9A57E}
.tjs-open-badge.is-open{background:#E5F2EC;color:#14583F}
.tjs-open-badge.is-open::before{background:#1F9D63;box-shadow:0 0 0 3px rgba(31,157,99,.18)}
html body .tjs-ai-grid svg,html body .tjs-ai-grid svg *{fill:none!important;stroke:#173B38!important}
@media (max-width:767px){.tjs-ai-grid{gap:8px}.tjs-ai-grid>div{gap:9px;padding:10px 9px}.tjs-ai-grid svg{flex-basis:32px;width:32px;height:32px;padding:7px}.tjs-ai-grid b{font-size:13.5px}.tjs-ai-grid span{font-size:12px}}
.tjs-map-link{white-space:nowrap}
html body .tjs-product-assurance.tjs-ai>.tjs-ai-grid{grid-column:1/-1!important;width:100%!important;max-width:none!important}
/* 2 Dec: Shop and category pages on phones, less empty space around the bar, result count and sort */
@media (max-width:767px){
html body .tjs-metal-bar{margin:12px 0 12px!important}
html body .elementor-element-224e942{margin-top:0!important;padding-bottom:8px!important}
html body .elementor-element-f09cec0{margin-top:6px!important}
}
/* 2 Dec: Contact, message card content centred on desktop */
@media (min-width:1025px){html body .elementor-element-875e0d1.tjs-contact-center{justify-content:center!important}}
html body .tjs-contact-actions>div{flex-wrap:wrap!important}
/* 2 Dec (owner: "Take off the marquee in every page" and "make the header flush up when scrolling, and it won't block the content"):
   the two strips are removed and the header sits at the very top. On inner pages the delivery strip's top margin is kept as an
   invisible 0-height spacer, so page content still starts below the fixed header on phones and tablets. */
html body #page>div.tjs-announcement.tjs-announcement{display:none!important}
html body #page>#tjsDeliveryPromise#tjsDeliveryPromise{visibility:hidden!important;height:0!important;min-height:0!important;padding-top:0!important;padding-bottom:0!important;border:0!important;overflow:hidden!important}
html body.home:not(.admin-bar) #masthead.site-header.site-header{top:0!important}
/* 3 Dec: cart and checkout, "(ex. VAT)" sits on its own line under the price instead of breaking in two */
html body .shop_table small.tax_label,html body .woocommerce-checkout-review-order-table small.tax_label{display:block!important;white-space:nowrap!important;font-size:12px!important;line-height:1.3!important;margin-top:2px!important}
TJSCSS
	. '</style>';
	echo '<script id="tjs-cc-slim-early">' . <<<'TJSCC'
(function(){
var CSS='@media (max-width:600px){'+
'.cc-dialog-container--box .cc-dialog-paper{width:100%!important;max-width:none!important;margin:0!important;border-radius:18px 18px 0 0!important}'+
'.cc-dialog-container--box{padding:0!important;align-items:flex-end!important}'+
'.cc-dialog-container--box .cc-typography--title{font-size:15px!important}'+
'.cc-dialog-container--box #cookiez-description{font-size:13px!important;line-height:1.45!important}'+
'.cc-dialog-container--box #cookiez-description:not(.tjs-cc-full){display:-webkit-box!important;-webkit-line-clamp:2!important;-webkit-box-orient:vertical!important;overflow:hidden!important}'+
'.tjs-cc-more{display:inline-block;margin:2px 0 0;padding:4px 0;background:none;border:0;font:700 12.5px/1.2 "DM Sans",sans-serif;color:#9A6B1F;text-decoration:underline;cursor:pointer}'+
'.cc-dialog-container--box .cc-copyright{padding-top:2px!important;padding-bottom:4px!important}'+
'.cc-dialog-container--box .cc-copyright .cc-link{min-height:0!important;font-size:11px!important}'+
'}@media (min-width:601px){.tjs-cc-more{display:none}}';
window.__tjsCcSlim=function(r){try{
if(!r.getElementById('tjs-cc-slim')){var s=document.createElement('style');s.id='tjs-cc-slim';s.textContent=CSS;r.appendChild(s);}
var d=r.getElementById('cookiez-description');if(!d||r.querySelector('.tjs-cc-more'))return !!d;
var b=document.createElement('button');b.type='button';b.className='tjs-cc-more';b.textContent='Read more';b.setAttribute('aria-expanded','false');
b.addEventListener('click',function(){var on=d.classList.toggle('tjs-cc-full');b.textContent=on?'Show less':'Read more';b.setAttribute('aria-expanded',on?'true':'false');});
d.parentNode.insertBefore(b,d.nextSibling);return true;}catch(e){return true;}};
var orig=Element.prototype.attachShadow;if(!orig||orig.__tjsCcSlim)return;
var w=function(init){var root=orig.call(this,init);try{if(this.id==='cookiez-banner'){var n=0;var t=setInterval(function(){if(window.__tjsCcSlim(root)||++n>60)clearInterval(t);},100);}}catch(e){}return root;};
w.__tjsCcSlim=true;Element.prototype.attachShadow=w;
})();
TJSCC
	. '</script>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nopolish2'] ) ) return;
	$s = get_term_by( 'slug', 'silver', 'product_cat' );
	$g = get_term_by( 'slug', 'gold', 'product_cat' );
	$metal = '';
	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$q = get_queried_object();
		foreach ( array( 'silver' => $s, 'gold' => $g ) as $k => $tt ) {
			if ( $tt && $q && ( (int) $q->term_id === (int) $tt->term_id || term_is_ancestor_of( $tt, $q, 'product_cat' ) ) ) $metal = $k;
		}
	}
	$d = array(
		'metal'  => $metal,
		'from'   => tjs_pp2_silver_from(),
		'silver' => ( $s && ! is_wp_error( get_term_link( $s ) ) ) ? get_term_link( $s ) : home_url( '/product-category/silver/' ),
		'gold'   => ( $g && ! is_wp_error( get_term_link( $g ) ) ) ? get_term_link( $g ) : home_url( '/product-category/gold/' ),
	);
	echo '<script id="tjs-page-polish2-data">window.tjsPP2=' . wp_json_encode( $d ) . ';</script>';
	echo '<script id="tjs-page-polish2-js">' . <<<'TJSJS'
(function(){
var D=window.tjsPP2||{};var o=location.origin;
var SILVER=D.silver||o+'/product-category/silver/',GOLD=D.gold||o+'/product-category/gold/';
function el(t,c,txt){var e=document.createElement(t);if(c)e.className=c;if(txt!=null)e.textContent=txt;return e;}
function money(n){n=+n||0;return 'AED '+n.toLocaleString('en-US',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2});}
/* Old menu: second phone number under Contact Info */
function oldMenu(){
document.querySelectorAll('.offcanvas-info').forEach(function(ul){
if(ul.getAttribute('data-tjs-ph'))return;var a=ul.querySelector('a[href^="tel:"]');if(!a)return;
ul.setAttribute('data-tjs-ph','1');var li=a.closest('li');
a.href='tel:+971506513677';a.textContent='+971 50 651 3677';
var li2=li.cloneNode(true);var a2=li2.querySelector('a');a2.href='tel:+971528854793';a2.textContent='+971 52 885 4793';
li.parentNode.insertBefore(li2,li.nextSibling);});
}
/* 6. FAQ: a silver pricing answer, and tap-to-open questions on phones */
function faq(){
var box=document.querySelector('.elementor-element-9f2a135');if(!box||box.getAttribute('data-tjs-faq'))return;
var arts=[].slice.call(box.querySelectorAll(':scope>article'));if(!arts.length)return;
box.setAttribute('data-tjs-faq','1');box.classList.add('tjs-faq');
var sv=arts.filter(function(a){var h=a.querySelector('h3');return h&&/silver as well as gold/i.test(h.textContent);})[0];
if(sv){var n=sv.cloneNode(true);[n].concat([].slice.call(n.querySelectorAll('*'))).forEach(function(x){x.removeAttribute('data-id');x.removeAttribute('data-interaction-id');});
n.querySelector('h3').textContent='How are silver pieces priced?';
n.querySelector('p').textContent='Each silver piece is priced by its weight in grams. You can see the weight on the piece’s page. Prices are shown before VAT, and 5% UAE VAT is added in the cart.';
sv.parentNode.insertBefore(n,sv.nextSibling);arts.splice(arts.indexOf(sv)+1,0,n);}
arts.forEach(function(a,i){var h=a.querySelector('h3'),p=a.querySelector('p');if(!h||!p)return;
var id='tjs-faq-a'+i;p.id=id;var b=el('button','tjs-faq-q',h.textContent.trim());b.type='button';b.setAttribute('aria-controls',id);b.setAttribute('aria-expanded','false');
h.textContent='';h.appendChild(b);
b.addEventListener('click',function(){var on=!a.classList.contains('tjs-open');a.classList.toggle('tjs-open',on);b.setAttribute('aria-expanded',on?'true':'false');});});
}
/* 7. Silver from AED X */
function fromText(lead){var f=el('span');f.appendChild(document.createTextNode(lead));
if(D.from>0){var pr=el('span','tjs-from-price');pr.appendChild(document.createTextNode(', from '));pr.appendChild(el('b','',money(D.from)));pr.appendChild(document.createTextNode(' + VAT'));f.appendChild(pr);}
return f;}
function silverStrip(){
/* shown on Shop and on the Silver and Gold category pages (and their sub-categories) */
var M=document.body.classList.contains('woocommerce-shop')?'all':(D.metal||'');
var col=M&&document.querySelector('.elementor-element-a59823d>.elementor-widget-wrap');
if(col&&!document.querySelector('.tjs-metal-bar')){
var bar=el('div','tjs-metal-bar tjs-metal-'+M),nav=el('nav');nav.setAttribute('aria-label','Shop by metal');
[['all','All pieces','',o+'/shop/'],['silver','Silver','s',SILVER],['gold','Gold','g',GOLD]].forEach(function(t){var a=el('a',t[0]===M?'on':'');a.href=t[3];if(t[2])a.appendChild(el('i',t[2]));a.appendChild(document.createTextNode(t[1]));if(t[0]===M)a.setAttribute('aria-current','page');nav.appendChild(a);});
bar.appendChild(nav);var p=el('p','tjs-from');
if(M==='gold')p.appendChild(el('span','','Gold and diamonds, with a price or a personal quote'));
else if(M==='silver'){p.appendChild(fromText('925 sterling silver, priced by weight'));}
else p.appendChild(fromText('Silver is priced by weight'));
bar.appendChild(p);col.insertBefore(bar,col.firstChild);}
var head=document.querySelector('#tjsh2-silver .head');
if(head&&!document.querySelector('.tjs-from-line')){var l=el('p','tjs-from-line tjs-from');l.appendChild(fromText('Sterling silver, priced online by weight'));head.parentNode.insertBefore(l,head.nextSibling);}
}
/* 8. Product: icon row */
var IC={w:'<path d="M7 8h10l3 12H4z"/><circle cx="12" cy="5.5" r="2.5"/>',m:'<path d="M6.5 4h11L21 9l-9 11L3 9z"/><path d="M3 9h18M9 4l3 5 3-5M12 20 9 9m3 11 3-11"/>',d:'<path d="M2.5 6.5h11v9h-11zM13.5 9.5h4l3 3v3h-7"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',v:'<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',l:'<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>'};
function productIcons(){
var box=document.querySelector('body.single-product .tjs-product-assurance');if(!box||box.classList.contains('tjs-ai'))return;
var wt='',mt='';var wc=document.querySelector('.woocommerce-product-attributes-item--weight td');if(wc)wt=wc.textContent.replace(/\s+/g,' ').trim();
var desc=document.querySelector('#tab-description');if(desc){var t=desc.innerHTML.replace(/<br\s*\/?>|<\/(p|li|div|h\d)>/gi,'\n').replace(/<[^>]+>/g,'');var m=t.match(/Metal:\s*([^\n]+)/i);if(m)mt=m[1].replace(/&amp;/g,'&').replace(/\s+/g,' ').trim();}
var tiles=[];
if(wt)tiles.push(['w',wt,'Weight']);
if(mt)tiles.push(/silver/i.test(mt)&&!/gold/i.test(mt)?['m','Sterling silver','925 silver']:['m',mt.length>30?mt.slice(0,28)+'…':mt,'Metal']);
tiles.push(['d','Free delivery','Across the UAE']);
tiles.push(['v','5% VAT','Added in the cart']);
if(tiles.length<4)tiles.push(['l','Secure checkout','Card, Tabby or bank transfer']);
var g=el('div','tjs-ai-grid');tiles.forEach(function(t){var c=el('div');c.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true">'+IC[t[0]]+'</svg>';var d=el('div');d.appendChild(el('b','',t[1]));d.appendChild(el('span','',t[2]));c.appendChild(d);g.appendChild(c);});
box.insertBefore(g,box.firstChild);box.classList.add('tjs-ai');
}
/* 9. Contact: map link and opening hours (Mon to Fri, 11:00 to 20:00 Dubai time, as in the footer) */
function dubaiNow(){var f=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Dubai',weekday:'short',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date());var r={};f.forEach(function(x){r[x.type]=x.value;});return {d:['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(r.weekday),m:(+r.hour)*60+(+r.minute)};}
function status(){var n=dubaiNow(),wk=n.d>=1&&n.d<=5,O=660,C=1200;
if(wk&&n.m>=O&&n.m<C)return [true,'Open now · until 20:00'];
if(wk&&n.m<O)return [false,'Closed · opens 11:00 today'];
if(n.d>=1&&n.d<=4)return [false,'Closed · opens tomorrow 11:00'];
return [false,'Closed · opens Mon 11:00'];}
function contact(){
var loc=document.querySelector('.elementor-element-1998afa');if(!loc||loc.getAttribute('data-tjs-c'))return;loc.setAttribute('data-tjs-c','1');
var ch=loc.querySelector('.content-holder');if(ch){var a=el('a','tjs-map-link','Get directions →');a.href='https://www.google.com/maps/search/?api=1&query='+encodeURIComponent('Gold Souk, Al Ras, Deira, Dubai');a.target='_blank';a.rel='noopener';ch.appendChild(a);}
var hc=loc.cloneNode(true);hc.removeAttribute('data-id');hc.classList.add('tjs-hours-card');
var lm=hc.querySelector('.tjs-map-link');if(lm)lm.remove();
var sv=hc.querySelector('.icon-wrap svg');if(sv){sv.setAttribute('viewBox','0 0 512 512');sv.innerHTML='<path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm57.1 350.1L224.9 294c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h48c6.6 0 12 5.4 12 12v137.7l63.5 46.2c5.4 3.9 6.5 11.4 2.6 16.8l-28.2 38.8c-3.9 5.3-11.4 6.5-16.8 2.6z"></path>';}
var h=hc.querySelector('.info-title');if(h)h.textContent='Opening hours';
var c2=hc.querySelector('.content-holder');if(c2){c2.textContent='';c2.appendChild(el('p','','Mon – Fri, 11:00 – 20:00'));var s=status();var b=el('span','tjs-open-badge'+(s[0]?' is-open':''),s[1]);c2.appendChild(b);}
loc.parentNode.insertBefore(hc,loc.nextSibling);
}
/* Contact: the second number gets its own call button; the message card's content is centred on desktop */
function contactCall(){
var act=document.querySelector('.tjs-contact-actions>div');if(!act||act.getAttribute('data-tjs-2'))return;var a1=act.querySelector('a[href^="tel:"]');if(!a1)return;
act.setAttribute('data-tjs-2','1');var a2=a1.cloneNode(true);a2.href='tel:+971528854793';a2.textContent='Call +971 52 885 4793';a1.parentNode.insertBefore(a2,a1.nextSibling);
var m=document.querySelector('.elementor-element-875e0d1');if(m)m.classList.add('tjs-contact-center');
}
/* Cookie banner on phones: slimmer (the head script does this first; this is the fallback) */
function cookie(){var h=document.getElementById('cookiez-banner');if(h&&h.shadowRoot&&window.__tjsCcSlim)window.__tjsCcSlim(h.shadowRoot);}
function run(){[oldMenu,faq,silverStrip,productIcons,contact,contactCall,cookie].forEach(function(f){try{f();}catch(e){}});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',function(){setTimeout(run,0);});else run();
window.addEventListener('load',function(){run();setTimeout(run,800);setTimeout(run,2500);});
})();
TJSJS
	. '</script>';
}, 99999 );

/* 3 Dec (owner: "Do all 3", lighter pages step 4): stop loading two files where nothing uses them.
   - WordPress block styles (138 KB): dropped on the home page and WooCommerce pages (shop, categories, product search,
     products, cart, checkout). Nothing there is built from blocks; the blog posts are, and keep them.
   - Swiper slider files (140 KB JS + CSS): dropped on cart and checkout only. Product pages (gallery, related products)
     and every product listing (ShopBuilder's quick view gallery) still need them.
   Tested first with an alternating with/without test on a throttled phone, then live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step4', 9999 );
add_action( 'wp_print_styles', 'tjs_lean_step4', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step4', 1 );
function tjs_lean_step4() {
	if ( is_admin() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	if ( is_front_page() || is_woocommerce() || is_cart() || is_checkout() ) {
		wp_dequeue_style( 'wp-block-library' );
	}
	if ( is_cart() || is_checkout() ) {
		wp_dequeue_script( 'swiper' );
		wp_dequeue_style( 'swiper' );
	}
}

/* 3 Dec (owner: "Do 1 and 2", lighter pages step 5).
   A) Pages with no product gallery and no quick view (home, cart, checkout, FAQs, About, Contact, blog, account, 404 …):
      for visitors who are not signed in, stop loading the variation-gallery files (rtwpvg CSS + JS), the dashicons
      icon font and the Swiper slider. Product pages, Shop, categories, tags, product search and the wishlist keep them.
   B) Elementor's Ally accessibility widget (widget.js from cdn.elementor.com + its two fix-up scripts) loads once the
      page has finished loading (about 1.5 s later, when the browser is idle), or straight away on the visitor's first
      tap, click or key press. Its icon-font stylesheet no longer holds up the first paint. The skip link is unchanged.
   Tested with an alternating with/without test on a throttled phone before going live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step5', 9999 );
add_action( 'wp_print_styles', 'tjs_lean_step5', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step5', 1 );
function tjs_lean_step5() {
	if ( is_admin() || is_user_logged_in() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	$gallery = is_product() || is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) || is_page( 'wishlist' );
	if ( $gallery ) {
		return;
	}
	wp_dequeue_style( 'rtwpvg' );
	wp_dequeue_script( 'rtwpvg' );
	wp_dequeue_style( 'dashicons' );
	wp_dequeue_style( 'swiper' );
	wp_dequeue_script( 'swiper' );
}

function tjs_ally_delay_handles() {
	return array( 'ea11y-widget', 'ea11y-remediation-module-chunk-lib-postcss', 'remediation-module' );
}
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || ! in_array( $handle, tjs_ally_delay_handles(), true ) ) {
		return $tag;
	}
	// Only the external <script … src=…> tag; any inline scripts printed with it stay as they are.
	return preg_replace_callback( '/<script(?=[^>]*\ssrc=)([^>]*)>/', function ( $m ) {
		$attrs = preg_replace( '/\s(defer|async)(?=[\s>]|$)/', '', $m[1] );
		$attrs = preg_replace( '/\ssrc=/', ' data-tjs-delay-src=', $attrs, 1 );
		return '<script type="text/plain" data-tjs-delay="1"' . $attrs . '>';
	}, $tag, 1 );
}, 20, 2 );
add_filter( 'style_loader_tag', function ( $tag, $handle ) {
	if ( 'ea11y-widget-fonts' !== $handle || is_admin() || isset( $_GET['elementor-preview'] ) ) {
		return $tag;
	}
	$late = preg_replace( "/media=(['\"])all\\1/", "media='print' onload=\"this.media='all'\"", $tag, 1 );
	return $late === $tag ? $tag : $late . '<noscript>' . $tag . '</noscript>';
}, 20, 2 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	echo <<<'TJSJS'
<script id="tjs-delay-loader">(function(){var done=false,ev=['pointerdown','keydown','touchstart'];function go(){if(done)return;done=true;ev.forEach(function(e){removeEventListener(e,go,true)});var s=[].slice.call(document.querySelectorAll('script[data-tjs-delay-src]'));(function next(i){if(i>=s.length)return;var o=s[i],n=document.createElement('script');n.id=o.id;n.src=o.getAttribute('data-tjs-delay-src');if(o.getAttribute('referrerpolicy'))n.setAttribute('referrerpolicy',o.getAttribute('referrerpolicy'));n.async=false;n.onload=n.onerror=function(){next(i+1)};o.parentNode.replaceChild(n,o)})(0)}ev.forEach(function(e){addEventListener(e,go,true)});function idle(){('requestIdleCallback' in window)?requestIdleCallback(go,{timeout:2500}):setTimeout(go,1)}if(document.readyState==='complete')setTimeout(idle,1500);else addEventListener('load',function(){setTimeout(idle,1500)})})();</script>
TJSJS;
}, 999 );

/* 7 Dec (owner: "Do all please", lighter pages step 6). For visitors who are not signed in:
   A) Pages with no product gallery (same rule as step 5: everything except products, Shop, categories, tags, product
      search and the wishlist) stop loading WooCommerce's single-product scripts: photo zoom, the lightbox (+ its two
      stylesheets), the photo slider, the variation form and the single-product script. Nothing on those pages uses them.
   B) Cart and checkout stop loading ThemeHigh Multiple Addresses (its address book is only for signed-in customers) and
      what only it needs: eight jQuery UI widget scripts, its own copy of select2 and its stylesheets. WooCommerce's own
      selectWoo dropdown and its select2 styles stay.
   Tested with an alternating with/without test on a throttled phone before going live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step6', 9999 );
add_action( 'wp_print_scripts', 'tjs_lean_step6', 1 );
add_action( 'wp_print_styles', 'tjs_lean_step6', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step6', 1 );
function tjs_lean_step6() {
	if ( is_admin() || is_user_logged_in() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	$gallery = is_product() || is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) || is_page( 'wishlist' );
	if ( ! $gallery ) {
		foreach ( array( 'wc-flexslider', 'wc-zoom', 'wc-photoswipe', 'wc-photoswipe-ui-default', 'wc-single-product', 'wc-add-to-cart-variation' ) as $h ) {
			wp_dequeue_script( $h );
		}
		wp_dequeue_style( 'photoswipe' );
		wp_dequeue_style( 'photoswipe-default-skin' );
	}
	if ( is_cart() || is_checkout() ) {
		foreach ( array( 'thmaf-public-script', 'wc-select2', 'jquery-ui-accordion', 'jquery-ui-dialog', 'jquery-ui-button', 'jquery-ui-checkboxradio', 'jquery-ui-controlgroup', 'jquery-ui-draggable', 'jquery-ui-resizable', 'jquery-ui-mouse' ) as $h ) {
			wp_dequeue_script( $h );
		}
		foreach ( array( 'thmaf-public-style', 'thmaf-feather', 'jquery-ui-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	}
}

/* 7 Dec (owner: "Do all", lighter pages step 7). For visitors who are not signed in, the 90 KB script from WPCode snippet
   4891 ("TJS polished motion interactions") is no longer printed inline in every page's <head>. It loads from a file
   (uploads/tjs-js/<content hash>.js, made from the snippet's own code, so an edit to 4891 makes a new file) with
   "defer": it no longer holds up the first paint, and browsers keep it between pages. Almost all of it already waited
   for the page to be ready. Signed-in users, wp-admin and the Elementor editor keep the inline copy.
   TJS_JS_FILE_MODE: 'test' = only with ?tjs_js_file=1; 'on' = all guest pages (?tjs_js_inline=1 shows the old way).
   If the file can't be written, the inline copy stays. Undo: delete this block. */
if ( ! defined( 'TJS_JS_FILE_MODE' ) ) {
	define( 'TJS_JS_FILE_MODE', 'on' ); /* 7 Dec: on after the phone tests */
}
function tjs_js_file_wanted() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	$on = false;
	if ( is_admin() || is_user_logged_in() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_js_inline'] ) || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $on;
	}
	$on = ( 'on' === TJS_JS_FILE_MODE ) || ( 'test' === TJS_JS_FILE_MODE && isset( $_GET['tjs_js_file'] ) );
	return $on;
}
function tjs_js_file_url_4891() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}
	$url = false;
	$code = get_post_field( 'post_content', 4891, 'raw' );
	if ( ! is_string( $code ) || strlen( $code ) < 1000 || 'publish' !== get_post_status( 4891 ) ) {
		return $url;
	}
	/* While the script's own top-level code runs, it sees the page as still loading (as it did inline in <head>), so
	   its "when ready" parts wait for DOMContentLoaded as before; those go into the queue of the small placeholder
	   printed where the inline copy was, which registered first, so they run in the same turn as before. Style blocks
	   it adds at that moment go where the inline copy put them (just before this file's tag), keeping the same style
	   order. All three are undone right after. */
	$code = "(function(){var d=document,h=d.head,a=d.getElementById('tjs-polish-file'),o=h.appendChild,ae=d.addEventListener;"
		. "try{Object.defineProperty(d,'readyState',{configurable:true,get:function(){return 'loading';}});}catch(e){}"
		. "if(a&&a.parentNode===h){h.appendChild=function(n){return n&&n.nodeName==='STYLE'?h.insertBefore(n,a):o.call(h,n);};}"
		. "d.addEventListener=function(t,f,x){if(t==='DOMContentLoaded'&&window.__tjsPolishQ&&typeof f==='function'){window.__tjsPolishQ.push(f);return;}return ae.call(d,t,f,x);};"
		. "window.__tjsPolishDone=function(){try{delete d.readyState;}catch(e){}try{delete h.appendChild;}catch(e){}try{delete d.addEventListener;}catch(e){}};})();\ntry{\n"
		. $code . "\n}finally{window.__tjsPolishDone&&window.__tjsPolishDone();}\n";
	$up = wp_get_upload_dir();
	if ( ! empty( $up['error'] ) ) {
		return $url;
	}
	$dir  = trailingslashit( $up['basedir'] ) . 'tjs-js';
	$name = '4891-' . substr( md5( $code ), 0, 16 ) . '.js';
	$file = $dir . '/' . $name;
	if ( ! file_exists( $file ) ) {
		if ( ! ( is_dir( $dir ) || wp_mkdir_p( $dir ) ) ) {
			return $url;
		}
		$tmp = $file . '.' . wp_generate_password( 8, false, false ) . '.tmp';
		if ( false === @file_put_contents( $tmp, $code, LOCK_EX ) || ! @rename( $tmp, $file ) ) {
			@unlink( $tmp );
			return $url;
		}
	}
	$url = set_url_scheme( trailingslashit( $up['baseurl'] ) . 'tjs-js/' . $name, 'https' );
	return $url;
}
add_filter( 'wpcode_get_snippets_for_location', function ( $snippets, $location = '' ) {
	if ( ! tjs_js_file_wanted() || ! is_array( $snippets ) || ! tjs_js_file_url_4891() ) {
		return $snippets;
	}
	foreach ( $snippets as $k => $s ) {
		if ( is_object( $s ) && method_exists( $s, 'get_id' ) && 4891 === (int) $s->get_id() ) {
			unset( $snippets[ $k ] );
			$GLOBALS['tjs_js_file_4891_pulled'] = true;
		}
	}
	return $snippets;
}, 20, 2 );
add_action( 'wp_head', function () {
	if ( tjs_js_file_wanted() && ! empty( $GLOBALS['tjs_js_file_4891_pulled'] ) && ( $u = tjs_js_file_url_4891() ) ) {
		echo '<script id="tjs-polish-queue">window.__tjsPolishQ=[];document.addEventListener("DOMContentLoaded",function(e){var q=window.__tjsPolishQ||[];window.__tjsPolishQ=null;for(var i=0;i<q.length;i++){try{q[i].call(document,e);}catch(x){(function(x){setTimeout(function(){throw x;});})(x);}}});</script>' . "\n";
		echo '<script src="' . esc_url( $u ) . '" defer id="tjs-polish-file"></script>' . "\n";
	}
}, 99 );
