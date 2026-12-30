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
/* Data for the All / Silver / Gold bar (15 Dec: also used by snippet 5908, which adds the bar before the page is drawn) */
function tjs_pp2_data() {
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
	if ( function_exists( 'tjs_silver_has_products' ) && ! tjs_silver_has_products() ) {
		$d['silver'] = ''; /* 24 Dec 2026: no silver on sale, so no All / Silver / Gold bar */
		$d['from']   = 0;
	}
	/* 24 Dec 2026: "Shop by budget" links on the Shop page (snippet 5635 works them out, 5908 puts them in place) */
	if ( function_exists( 'tjs_go_budget_links' ) && function_exists( 'is_shop' ) && is_shop() && ! is_search() && ! ( function_exists( 'tjs_nf_on' ) && tjs_nf_on() ) ) {
		$d['budget'] = tjs_go_budget_links();
	}
	return $d;
}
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
var w=function(init){var root=orig.call(this,init);try{if(this.id==='cookiez-banner'){var n=0;var t=setInterval(function(){if(window.__tjsCcSlim(root)||++n>60)clearInterval(t);},100);var mo=new MutationObserver(function(){if(window.__tjsCcSlim(root))mo.disconnect();});mo.observe(root,{childList:true,subtree:true});}}catch(e){}return root;};
w.__tjsCcSlim=true;Element.prototype.attachShadow=w;
})();
TJSCC
	. '</script>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nopolish2'] ) ) return;
	$d = tjs_pp2_data();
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
n.querySelector('p').textContent='Each silver piece is priced by its weight in grams. You can see the weight on the piece’s page. Prices include 5% UAE VAT.';
sv.parentNode.insertBefore(n,sv.nextSibling);arts.splice(arts.indexOf(sv)+1,0,n);}
arts.forEach(function(a,i){var h=a.querySelector('h3'),p=a.querySelector('p');if(!h||!p)return;
var id='tjs-faq-a'+i;p.id=id;var b=el('button','tjs-faq-q',h.textContent.trim());b.type='button';b.setAttribute('aria-controls',id);b.setAttribute('aria-expanded','false');
h.textContent='';h.appendChild(b);
b.addEventListener('click',function(){var on=!a.classList.contains('tjs-open');a.classList.toggle('tjs-open',on);b.setAttribute('aria-expanded',on?'true':'false');});});
}
/* 7. Silver from AED X */
function fromText(lead){var f=el('span');f.appendChild(document.createTextNode(lead));
if(D.from>0){var pr=el('span','tjs-from-price');pr.appendChild(document.createTextNode(', from '));pr.appendChild(el('b','',money(D.from)));/* 9 Dec: no "+ VAT" after the price (owner: "Hide the \"+ VAT\" text next to prices"). */f.appendChild(pr);}
return f;}
function silverStrip(){
if(!D.silver)return;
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
var IC={w:'<path d="M7 8h10l3 12H4z"/><circle cx="12" cy="5.5" r="2.5"/>',m:'<path d="M6.5 4h11L21 9l-9 11L3 9z"/><path d="M3 9h18M9 4l3 5 3-5M12 20 9 9m3 11 3-11"/>',d:'<path d="M2.5 6.5h11v9h-11zM13.5 9.5h4l3 3v3h-7"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',v:'<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',t:'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',l:'<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>'};
function productIcons(){
var box=document.querySelector('body.single-product .tjs-product-assurance');if(!box||box.classList.contains('tjs-ai'))return;
var wt='',mt='';var wc=document.querySelector('.woocommerce-product-attributes-item--weight td');if(wc)wt=wc.textContent.replace(/\s+/g,' ').trim();
var desc=document.querySelector('#tab-description');if(desc){var t=desc.innerHTML.replace(/<br\s*\/?>|<\/(p|li|div|h\d)>/gi,'\n').replace(/<[^>]+>/g,'');var m=t.match(/Metal:\s*([^\n]+)/i);if(m)mt=m[1].replace(/&amp;/g,'&').replace(/\s+/g,' ').trim();}
var tiles=[];
if(wt)tiles.push(['w',wt,'Weight']);
if(mt)tiles.push(/silver/i.test(mt)&&!/gold/i.test(mt)?['m','Sterling silver','925 silver']:['m',mt.length>30?mt.slice(0,28)+'…':mt,'Metal']);
tiles.push(['d','Free delivery','Across the UAE']);
tiles.push(['t','10 days in total','Making and delivery']); /* 30 Dec 2026 (owner: the whole process to deliver takes 10 days) */
tiles.push(['v','5% VAT','Included in the price']);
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
		// 8 Dec: WooCommerce still printed the lightbox's buttons at the foot of these pages; without its stylesheet they
		// showed as six empty gold bars under the footer. Leave the markup out too (nothing here can open it). WooCommerce
		// adds it at priority 10, ShopBuilder's quick view again at 15.
		remove_action( 'wp_footer', 'woocommerce_photoswipe' );
		remove_action( 'wp_footer', 'woocommerce_photoswipe', 15 );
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

/* 7 Dec (owner: "Do all", Shop loading). Step 8: since step 7, the polish script (4891) runs after the page is parsed,
   and it then adds ten style blocks (22 KB) to <head> in two batches, after the page has started drawing. Each batch
   makes the phone re-match every CSS rule (about 5,000) against the whole page; on Shop that is a long freeze.
   For guests on the file version, those ten blocks are now printed with the page, in the same style order as
   before: the five its top-level code adds go just before the file's tag in <head> (where it put them); the five its
   "page ready" code adds landed at the very end of <head>, after Additional CSS and other scripts' styles, so they are
   printed as the last thing in <body> (wp_footer, last); 5374 moves them to the end of <head>, after the other moved
   styles, which is where the script used to add them. Exact same CSS (copied from what the script adds; base64 below so it stays byte-for-byte the same). A small guard
   (which knows the ten ids and a fingerprint of each one's CSS) makes the script's own later copy a no-op. Snippet 5374
   then treats these like our other blocks: the head ones go into its cached files (an empty placeholder keeps the id),
   and the body ones are moved to the end of <head>, after everything else moved there. TJS_PRE_STYLES_FOR is the 4891 file the copy was
   taken from: once 4891 is edited (new file name) the copies are no longer printed and the script adds its own as
   before, so an edit can never be hidden by an old copy. To refresh: node site-checks/lib/cap8.mjs, then
   node gen-step8.cjs. Undo: delete this block. */
if ( ! defined( 'TJS_PRE_STYLES_MODE' ) ) {
	define( 'TJS_PRE_STYLES_MODE', 'on' ); /* 7 Dec: on after the phone tests. 'test' = only with ?tjs_pre=1; 'on' = all guest pages on the file version (?tjs_no_pre=1 shows without) */
}
if ( ! defined( 'TJS_PRE_STYLES_FOR' ) ) {
	define( 'TJS_PRE_STYLES_FOR', '085432492d4e88d3' );
}
function tjs_pre_styles_4891() {
	return array(
		'tjs-account-link-styles' => array( 'head', 'LnRqcy1hY2NvdW50LWxpbmt7ZGlzcGxheTppbmxpbmUtZmxleCFpbXBvcnRhbnQ7YWxpZ24taXRlbXM6Y2VudGVyO2p1c3RpZnktY29udGVudDpjZW50ZXI7d2lkdGg6NDBweDtoZWlnaHQ6NDBweDtmbGV4OjAgMCA0MHB4O2JvcmRlci1yYWRpdXM6NTAlO2NvbG9yOiMwNDNCMzUhaW1wb3J0YW50O3RleHQtZGVjb3JhdGlvbjpub25lIWltcG9ydGFudDt0cmFuc2l0aW9uOmJhY2tncm91bmQtY29sb3IgLjJzIGVhc2UsdHJhbnNmb3JtIC4ycyBlYXNlfS50anMtYWNjb3VudC1saW5rIHN2Z3tkaXNwbGF5OmJsb2NrfS50anMtYWNjb3VudC1saW5rOmhvdmVye2JhY2tncm91bmQ6cmdiYSgxMSwxMDIsOTAsLjA5KTt0cmFuc2Zvcm06dHJhbnNsYXRlWSgtMXB4KX1AbWVkaWEobWF4LXdpZHRoOjc2N3B4KXsudGpzLWFjY291bnQtbGlua3t3aWR0aDozNnB4O2hlaWdodDozNnB4O2ZsZXgtYmFzaXM6MzZweH19' ),
		'tjs-brand-logo-202609' => array( 'head', 'LnNpdGUtdGl0bGUgYS5oYXMtbW9iaWxlLWxvZ297ZGlzcGxheTpmbGV4IWltcG9ydGFudDthbGlnbi1pdGVtczpjZW50ZXIhaW1wb3J0YW50O21pbi13aWR0aDowIWltcG9ydGFudH0uc2l0ZS10aXRsZSAudGpzLXdvcmRtYXJre2Rpc3BsYXk6bm9uZSFpbXBvcnRhbnR9I3J0LXNpdGUtbG9nbywjcnQtbW9iaWxlLWxvZ297b2JqZWN0LWZpdDpjb250YWluIWltcG9ydGFudDtvYmplY3QtcG9zaXRpb246bGVmdCBjZW50ZXIhaW1wb3J0YW50fSNydC1zaXRlLWxvZ297d2lkdGg6Mjg2cHghaW1wb3J0YW50O2hlaWdodDphdXRvIWltcG9ydGFudDttYXgtaGVpZ2h0OjU4cHghaW1wb3J0YW50fSNydC1tb2JpbGUtbG9nb3t3aWR0aDoyMThweCFpbXBvcnRhbnQ7aGVpZ2h0OmF1dG8haW1wb3J0YW50O21heC1oZWlnaHQ6NTJweCFpbXBvcnRhbnR9Zm9vdGVyIC5lbGVtZW50b3ItZWxlbWVudC00YzU5YWFkIGltZywuc2l0ZS1mb290ZXIgLmVsZW1lbnRvci1lbGVtZW50LTRjNTlhYWQgaW1ne3dpZHRoOm1pbigxMDAlLDMzMHB4KSFpbXBvcnRhbnQ7aGVpZ2h0OmF1dG8haW1wb3J0YW50O21heC1oZWlnaHQ6MTEycHghaW1wb3J0YW50O29iamVjdC1maXQ6Y29udGFpbiFpbXBvcnRhbnQ7b2JqZWN0LXBvc2l0aW9uOmxlZnQgY2VudGVyIWltcG9ydGFudH1AbWVkaWEobWF4LXdpZHRoOjEwMjRweCl7I3J0LXNpdGUtbG9nb3t3aWR0aDoyNDBweCFpbXBvcnRhbnQ7bWF4LWhlaWdodDo1NHB4IWltcG9ydGFudH1mb290ZXIgLmVsZW1lbnRvci1lbGVtZW50LTRjNTlhYWQgaW1nLC5zaXRlLWZvb3RlciAuZWxlbWVudG9yLWVsZW1lbnQtNGM1OWFhZCBpbWd7d2lkdGg6bWluKDEwMCUsMjkwcHgpIWltcG9ydGFudH19QG1lZGlhKG1heC13aWR0aDo3NjdweCl7LnNpdGUtdGl0bGUgYS5oYXMtbW9iaWxlLWxvZ297bWF4LXdpZHRoOm1pbig2MnZ3LDIzMHB4KSFpbXBvcnRhbnR9I3J0LW1vYmlsZS1sb2dve3dpZHRoOm1pbig2MnZ3LDIxOHB4KSFpbXBvcnRhbnQ7bWF4LWhlaWdodDo0OHB4IWltcG9ydGFudH1mb290ZXIgLmVsZW1lbnRvci1lbGVtZW50LTRjNTlhYWQgaW1nLC5zaXRlLWZvb3RlciAuZWxlbWVudG9yLWVsZW1lbnQtNGM1OWFhZCBpbWd7d2lkdGg6bWluKDEwMCUsMjYwcHgpIWltcG9ydGFudDtvYmplY3QtcG9zaXRpb246Y2VudGVyIWltcG9ydGFudDttYXJnaW4taW5saW5lOmF1dG8haW1wb3J0YW50fX0=' ),
		'tjs-brand-logo-sizing-202609' => array( 'head', 'LnNpdGUtaGVhZGVyIC5zaXRlLWJyYW5kaW5ne2ZsZXg6MCAwIDIwMHB4IWltcG9ydGFudDt3aWR0aDoyMDBweCFpbXBvcnRhbnQ7bWF4LXdpZHRoOjIwMHB4IWltcG9ydGFudH0uc2l0ZS1oZWFkZXIgLnNpdGUtdGl0bGV7d2lkdGg6MjAwcHghaW1wb3J0YW50O21heC13aWR0aDoyMDBweCFpbXBvcnRhbnR9LnNpdGUtaGVhZGVyIC5zaXRlLXRpdGxlIGEuaGFzLW1vYmlsZS1sb2dve3dpZHRoOjIwMHB4IWltcG9ydGFudDttYXgtd2lkdGg6MjAwcHghaW1wb3J0YW50fSNydC1zaXRlLWxvZ28sI3J0LW1vYmlsZS1sb2dve2ZsZXg6MCAwIGF1dG8haW1wb3J0YW50O21pbi13aWR0aDowIWltcG9ydGFudDttYXgtd2lkdGg6bm9uZSFpbXBvcnRhbnQ7d2lkdGg6MTgwcHghaW1wb3J0YW50O2hlaWdodDphdXRvIWltcG9ydGFudDttYXgtaGVpZ2h0OjYwcHghaW1wb3J0YW50fUBtZWRpYShtYXgtd2lkdGg6MTAyNHB4KXsuc2l0ZS1oZWFkZXIgLnNpdGUtYnJhbmRpbmcsLnNpdGUtaGVhZGVyIC5zaXRlLXRpdGxlLC5zaXRlLWhlYWRlciAuc2l0ZS10aXRsZSBhLmhhcy1tb2JpbGUtbG9nb3tmbGV4LWJhc2lzOjE4MHB4IWltcG9ydGFudDt3aWR0aDoxODBweCFpbXBvcnRhbnQ7bWF4LXdpZHRoOjE4MHB4IWltcG9ydGFudH0jcnQtc2l0ZS1sb2dvLCNydC1tb2JpbGUtbG9nb3t3aWR0aDoxNzBweCFpbXBvcnRhbnQ7bWF4LWhlaWdodDo1NnB4IWltcG9ydGFudH19QG1lZGlhKG1heC13aWR0aDo3NjdweCl7LnNpdGUtaGVhZGVyIC5zaXRlLWJyYW5kaW5nLC5zaXRlLWhlYWRlciAuc2l0ZS10aXRsZSwuc2l0ZS1oZWFkZXIgLnNpdGUtdGl0bGUgYS5oYXMtbW9iaWxlLWxvZ297ZmxleC1iYXNpczoxNjBweCFpbXBvcnRhbnQ7d2lkdGg6MTYwcHghaW1wb3J0YW50O21heC13aWR0aDoxNjBweCFpbXBvcnRhbnR9I3J0LXNpdGUtbG9nbywjcnQtbW9iaWxlLWxvZ297d2lkdGg6MTUycHghaW1wb3J0YW50O21heC1oZWlnaHQ6NTBweCFpbXBvcnRhbnR9fQ==' ),
		'tjs-warm-turquoise-v1' => array( 'head', 'Cjpyb290ewogIC0tdGpzLXR1cnF1b2lzZTojMEE4Rjg3OwogIC0tdGpzLXR1cnF1b2lzZS1kZWVwOiMwNTY0NUY7CiAgLS10anMtdHVycXVvaXNlLWRhcms6IzAzNEQ0OTsKICAtLXRqcy15ZWxsb3c6I0Y0Qzg0QTsKICAtLXRqcy15ZWxsb3ctc29mdDojRkJFN0EzOwogIC0tdGpzLXdhcm0td2hpdGU6I0ZGRjlFRTsKICAtLXRqcy1jcmVhbTojRjhFRURDOwogIC0tdGpzLXdoaXRlOiNGRkZGRkY7CiAgLS10anMtaW5rOiMxNzNFM0E7CiAgLS10anMtbXV0ZWQ6IzcxNkU2NTsKfQpib2R5e2JhY2tncm91bmQ6dmFyKC0tdGpzLXdhcm0td2hpdGUpO2NvbG9yOnZhcigtLXRqcy1pbmspfQoudGpzLWFubm91bmNlbWVudHsKICBtaW4taGVpZ2h0OjM0cHg7cGFkZGluZzo3cHggMjRweDtiYWNrZ3JvdW5kOmxpbmVhci1ncmFkaWVudCg5MGRlZyx2YXIoLS10anMtdHVycXVvaXNlLWRhcmspLHZhcigtLXRqcy10dXJxdW9pc2UpKTsKICBjb2xvcjojZmZmO2Rpc3BsYXk6ZmxleDthbGlnbi1pdGVtczpjZW50ZXI7anVzdGlmeS1jb250ZW50OmNlbnRlcjtnYXA6MjhweDsKICBmb250OjcwMCAxMHB4LzEuNCBNYW5yb3BlLHNhbnMtc2VyaWY7bGV0dGVyLXNwYWNpbmc6LjEyZW07dGV4dC10cmFuc2Zvcm06dXBwZXJjYXNlO3Bvc2l0aW9uOnJlbGF0aXZlO3otaW5kZXg6OTk5Owp9Ci50anMtYW5ub3VuY2VtZW50IHNwYW57ZGlzcGxheTppbmxpbmUtZmxleDthbGlnbi1pdGVtczpjZW50ZXI7Z2FwOjI4cHg7d2hpdGUtc3BhY2U6bm93cmFwfQoudGpzLWFubm91bmNlbWVudCBzcGFuOm5vdCg6bGFzdC1jaGlsZCk6OmFmdGVye2NvbnRlbnQ6J+KXhic7Zm9udC1zaXplOjZweDtjb2xvcjp2YXIoLS10anMteWVsbG93KX0KI21hc3RoZWFkLnNpdGUtaGVhZGVyewogIGJhY2tncm91bmQ6cmdiYSgyNTUsMjQ5LDIzOCwuOTcpIWltcG9ydGFudDtib3JkZXItYm90dG9tOjFweCBzb2xpZCByZ2JhKDEwLDE0MywxMzUsLjE2KSFpbXBvcnRhbnQ7CiAgYm94LXNoYWRvdzowIDhweCAyNHB4IHJnYmEoMyw3Nyw3MywuMDcpIWltcG9ydGFudDtiYWNrZHJvcC1maWx0ZXI6Ymx1cigxNHB4KTsKfQojbWFzdGhlYWQgLm1haW4tbmF2aWdhdGlvbiBhLCNtYXN0aGVhZCAubWVudSBhe2NvbG9yOnZhcigtLXRqcy1pbmspIWltcG9ydGFudH0KI21hc3RoZWFkIC5tYWluLW5hdmlnYXRpb24gYTpob3ZlciwjbWFzdGhlYWQgLm1lbnUgYTpob3Zlcntjb2xvcjp2YXIoLS10anMtdHVycXVvaXNlKSFpbXBvcnRhbnR9CiNtYXN0aGVhZCAuaGVhZGVyLWljb24tYXJlYSBhLCNtYXN0aGVhZCBidXR0b257Ym9yZGVyLWNvbG9yOnJnYmEoMTAsMTQzLDEzNSwuMTgpIWltcG9ydGFudH0KLnRqcy1nZW5kZXItZWRpdHttYXgtd2lkdGg6MTI0MHB4O21hcmdpbjoyOHB4IGF1dG8gMzRweDtwYWRkaW5nOjUycHggMjhweDtiYWNrZ3JvdW5kOnZhcigtLXRqcy13YXJtLXdoaXRlKX0KLnRqcy1zZWN0aW9uLWtpY2tlcnttYXJnaW46MCAwIDlweDtjb2xvcjp2YXIoLS10anMtdHVycXVvaXNlKTtmb250OjgwMCAxMXB4LzEuMiBNYW5yb3BlLHNhbnMtc2VyaWY7bGV0dGVyLXNwYWNpbmc6LjE4ZW07dGV4dC10cmFuc2Zvcm06dXBwZXJjYXNlfQoudGpzLWdlbmRlci1lZGl0IGgye21hcmdpbjowIDAgMjRweDtjb2xvcjp2YXIoLS10anMtaW5rKTtmb250OjYwMCBjbGFtcCgzNHB4LDR2dyw1OHB4KS8xLjAyIFBoaWxvc29waGVyLHNlcmlmfQoudGpzLWdlbmRlci1ncmlke2Rpc3BsYXk6Z3JpZDtncmlkLXRlbXBsYXRlLWNvbHVtbnM6MWZyIDFmcjtnYXA6MThweH0KLnRqcy1nZW5kZXItY2FyZHtwb3NpdGlvbjpyZWxhdGl2ZTttaW4taGVpZ2h0OjIzMHB4O2JvcmRlci1yYWRpdXM6MjRweDtvdmVyZmxvdzpoaWRkZW47YmFja2dyb3VuZC1zaXplOmNvdmVyO2JhY2tncm91bmQtcG9zaXRpb246Y2VudGVyO3RleHQtZGVjb3JhdGlvbjpub25lIWltcG9ydGFudDtib3gtc2hhZG93OjAgMTZweCAzNHB4IHJnYmEoMyw3Nyw3MywuMTIpO2lzb2xhdGlvbjppc29sYXRlfQoudGpzLWdlbmRlci1jYXJkOjpiZWZvcmV7Y29udGVudDonJztwb3NpdGlvbjphYnNvbHV0ZTtpbnNldDowO2JhY2tncm91bmQ6bGluZWFyLWdyYWRpZW50KDkwZGVnLHJnYmEoMyw1Myw1MCwuODQpLHJnYmEoMyw3Nyw3MywuMTYpKTt6LWluZGV4Oi0xfQoudGpzLWdlbmRlci1jb3B5e3Bvc2l0aW9uOmFic29sdXRlO2xlZnQ6MjhweDtib3R0b206MjZweDtjb2xvcjojZmZmfQoudGpzLWdlbmRlci1jb3B5IHNtYWxse2Rpc3BsYXk6YmxvY2s7bWFyZ2luLWJvdHRvbTo4cHg7Y29sb3I6dmFyKC0tdGpzLXllbGxvdy1zb2Z0KTtmb250OjcwMCAxMHB4IE1hbnJvcGUsc2Fucy1zZXJpZjtsZXR0ZXItc3BhY2luZzouMTVlbTt0ZXh0LXRyYW5zZm9ybTp1cHBlcmNhc2V9Ci50anMtZ2VuZGVyLWNvcHkgc3Ryb25ne2Rpc3BsYXk6YmxvY2s7Zm9udDo2MDAgMzZweC8xIFBoaWxvc29waGVyLHNlcmlmfQoudGpzLWdlbmRlci1jb3B5IGVte2Rpc3BsYXk6YmxvY2s7bWFyZ2luLXRvcDoxMnB4O2NvbG9yOiNmZmY7Zm9udDo3MDAgMTFweCBNYW5yb3BlLHNhbnMtc2VyaWY7bGV0dGVyLXNwYWNpbmc6LjFlbTt0ZXh0LXRyYW5zZm9ybTp1cHBlcmNhc2U7Zm9udC1zdHlsZTpub3JtYWx9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtZDgxNDlkZnsKICBtYXgtd2lkdGg6MTI0MHB4IWltcG9ydGFudDttaW4taGVpZ2h0OjYyMHB4IWltcG9ydGFudDttYXJnaW46MjZweCBhdXRvIDAhaW1wb3J0YW50O2JvcmRlci1yYWRpdXM6MjhweCFpbXBvcnRhbnQ7b3ZlcmZsb3c6aGlkZGVuIWltcG9ydGFudDsKICBiYWNrZ3JvdW5kOnJhZGlhbC1ncmFkaWVudChjaXJjbGUgYXQgODAlIDE4JSxyZ2JhKDI0NCwyMDAsNzQsLjI2KSx0cmFuc3BhcmVudCAzMHJlbSksbGluZWFyLWdyYWRpZW50KDEyMGRlZywjRkZGN0U3IDAlLCNGN0U4QzcgNDglLCNGRkZERjcgMTAwJSkhaW1wb3J0YW50OwogIGJvcmRlcjoxcHggc29saWQgcmdiYSgyNDQsMjAwLDc0LC4zNSkhaW1wb3J0YW50O2JveC1zaGFkb3c6MCAyMnB4IDYwcHggcmdiYSgzLDc3LDczLC4xMSkhaW1wb3J0YW50Owp9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtZDgxNDlkZj4uZS1jb24taW5uZXJ7cGFkZGluZzo1NHB4IDQycHghaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LWQ4MTQ5ZGYgaDEsYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kODE0OWRmIGgye2NvbG9yOnZhcigtLXRqcy1pbmspIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kODE0OWRmIHAsYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kODE0OWRmIC5ydC10aXRsZS1zdWJ7Y29sb3I6IzQyNjM1RiFpbXBvcnRhbnR9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtZDgxNDlkZiBpbWd7Ym9yZGVyLXJhZGl1czoyMnB4IWltcG9ydGFudDtib3gtc2hhZG93OjAgMThweCAzOHB4IHJnYmEoMyw3Nyw3MywuMTQpfQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LWQ4MTQ5ZGYgYS5lbGVtZW50b3ItYnV0dG9uLGJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtZDgxNDlkZiAucnQtYnV0dG9uIGF7CiAgYmFja2dyb3VuZDp2YXIoLS10anMteWVsbG93KSFpbXBvcnRhbnQ7Y29sb3I6dmFyKC0tdGpzLWluaykhaW1wb3J0YW50O2JvcmRlci1jb2xvcjp2YXIoLS10anMteWVsbG93KSFpbXBvcnRhbnQ7Ym9yZGVyLXJhZGl1czo5OTlweCFpbXBvcnRhbnQ7CiAgYm94LXNoYWRvdzowIDEwcHggMjJweCByZ2JhKDI0NCwyMDAsNzQsLjI1KSFpbXBvcnRhbnQKfQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTNhYTAzNDZ7YmFja2dyb3VuZDpsaW5lYXItZ3JhZGllbnQoMTgwZGVnLHZhcigtLXRqcy13YXJtLXdoaXRlKSwjRkZGNERFKSFpbXBvcnRhbnQ7cGFkZGluZy10b3A6ODZweCFpbXBvcnRhbnQ7cGFkZGluZy1ib3R0b206OTBweCFpbXBvcnRhbnR9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtY2QxMzY4YiBoMntjb2xvcjp2YXIoLS10anMtaW5rKSFpbXBvcnRhbnR9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMGU1ZDEwOCAucnRzYi1yb3d7CiAgZGlzcGxheTpncmlkIWltcG9ydGFudDtncmlkLXRlbXBsYXRlLWNvbHVtbnM6cmVwZWF0KDYsbWlubWF4KDAsMWZyKSkhaW1wb3J0YW50O2dhcDoxNHB4IWltcG9ydGFudAp9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMGU1ZDEwOCAucnRzYi1jYXRlZ29yeS1ncmlke3dpZHRoOmF1dG8haW1wb3J0YW50O21heC13aWR0aDpub25lIWltcG9ydGFudDtwYWRkaW5nOjAhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBlNWQxMDggLmNhdGVnb3J5LXdyYXBwZXJ7Ym9yZGVyLXJhZGl1czoyMHB4IWltcG9ydGFudDtvdmVyZmxvdzpoaWRkZW4haW1wb3J0YW50O2JhY2tncm91bmQ6I2ZmZiFpbXBvcnRhbnQ7Ym94LXNoYWRvdzowIDEycHggMjhweCByZ2JhKDMsNzcsNzMsLjA5KSFpbXBvcnRhbnR9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMGU1ZDEwOCBmaWd1cmUsYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5ydHNiLXByb2R1Y3QtaW1ne2hlaWdodDoyMjBweCFpbXBvcnRhbnQ7bWFyZ2luOjAhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBlNWQxMDggaW1ne3dpZHRoOjEwMCUhaW1wb3J0YW50O2hlaWdodDoxMDAlIWltcG9ydGFudDtvYmplY3QtZml0OmNvdmVyIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5jYXRlZ29yeS10aXRsZXsKICBwb3NpdGlvbjphYnNvbHV0ZSFpbXBvcnRhbnQ7bGVmdDowIWltcG9ydGFudDtyaWdodDowIWltcG9ydGFudDtib3R0b206MCFpbXBvcnRhbnQ7bWFyZ2luOjAhaW1wb3J0YW50O3BhZGRpbmc6MTNweCAxMHB4IWltcG9ydGFudDsKICBiYWNrZ3JvdW5kOmxpbmVhci1ncmFkaWVudCg5MGRlZyx2YXIoLS10anMtdHVycXVvaXNlLWRlZXApLHZhcigtLXRqcy10dXJxdW9pc2UpKSFpbXBvcnRhbnQ7dGV4dC1hbGlnbjpjZW50ZXIhaW1wb3J0YW50Cn0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5jYXRlZ29yeS10aXRsZSBhe2NvbG9yOiNmZmYhaW1wb3J0YW50O2ZvbnQ6NjAwIDE4cHggUGhpbG9zb3BoZXIsc2VyaWYhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTMwMjhlNjJ7CiAgYmFja2dyb3VuZDpyYWRpYWwtZ3JhZGllbnQoY2lyY2xlIGF0IDkwJSAwJSxyZ2JhKDI0NCwyMDAsNzQsLjE4KSx0cmFuc3BhcmVudCAyNXJlbSksbGluZWFyLWdyYWRpZW50KDEzMGRlZyx2YXIoLS10anMtdHVycXVvaXNlLWRhcmspLHZhcigtLXRqcy10dXJxdW9pc2UtZGVlcCkpIWltcG9ydGFudDsKICBwYWRkaW5nLXRvcDo4NnB4IWltcG9ydGFudDtwYWRkaW5nLWJvdHRvbTo5NHB4IWltcG9ydGFudAp9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMzAyOGU2MiBoMixib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTMwMjhlNjIgcHtjb2xvcjojZmZmIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0zMDI4ZTYyIC5ydHNiLXByb2R1Y3R7CiAgYmFja2dyb3VuZDojZmZmIWltcG9ydGFudDtib3JkZXItcmFkaXVzOjIwcHghaW1wb3J0YW50O292ZXJmbG93OmhpZGRlbiFpbXBvcnRhbnQ7Ym94LXNoYWRvdzowIDE2cHggMzRweCByZ2JhKDEsNDMsNDAsLjIpIWltcG9ydGFudDt0cmFuc2l0aW9uOnRyYW5zZm9ybSAuMjVzIGVhc2UsYm94LXNoYWRvdyAuMjVzIGVhc2UKfQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTMwMjhlNjIgLnJ0c2ItcHJvZHVjdCBoMyBhe2NvbG9yOnZhcigtLXRqcy1pbmspIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0zMDI4ZTYyIC5wcmljZXtjb2xvcjp2YXIoLS10anMtdHVycXVvaXNlLWRlZXApIWltcG9ydGFudDtmb250LXdlaWdodDo4MDAhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTk3OTVlNDF7YmFja2dyb3VuZDpsaW5lYXItZ3JhZGllbnQoMTIwZGVnLCNGRkYxQ0YsI0ZGRjlFRSkhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTk3OTVlNDEgaDJ7Y29sb3I6dmFyKC0tdGpzLWluaykhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTk3OTVlNDEgLmVsZW1lbnRvci1idXR0b257YmFja2dyb3VuZDp2YXIoLS10anMteWVsbG93KSFpbXBvcnRhbnQ7Y29sb3I6dmFyKC0tdGpzLWluaykhaW1wb3J0YW50O2JvcmRlci1yYWRpdXM6OTk5cHghaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTk4MGZiNDV7YmFja2dyb3VuZDpsaW5lYXItZ3JhZGllbnQoMTgwZGVnLCNGRkY5RUUsI0Y1RjdFRCkhaW1wb3J0YW50O3BhZGRpbmctdG9wOjg4cHghaW1wb3J0YW50O3BhZGRpbmctYm90dG9tOjk2cHghaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTk4MGZiNDUgLnJ0c2ItcHJvZHVjdHtib3JkZXItcmFkaXVzOjIwcHghaW1wb3J0YW50O292ZXJmbG93OmhpZGRlbiFpbXBvcnRhbnQ7YmFja2dyb3VuZDojZmZmIWltcG9ydGFudDtib3gtc2hhZG93OjAgMTJweCAyOHB4IHJnYmEoMyw3Nyw3MywuMDkpIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kZWZjZjUze2dhcDoxNHB4IWltcG9ydGFudDtwYWRkaW5nOjE0cHghaW1wb3J0YW50O2JhY2tncm91bmQ6dmFyKC0tdGpzLXdhcm0td2hpdGUpIWltcG9ydGFudH0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kZWZjZjUzPi5lLWNvbntib3JkZXItcmFkaXVzOjIycHghaW1wb3J0YW50O292ZXJmbG93OmhpZGRlbiFpbXBvcnRhbnR9CmJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtOTJlOTRjMHsKICBtYXgtd2lkdGg6MTI0MHB4IWltcG9ydGFudDttYXJnaW46NDRweCBhdXRvIWltcG9ydGFudDtib3JkZXItcmFkaXVzOjI4cHghaW1wb3J0YW50OwogIGJhY2tncm91bmQ6cmFkaWFsLWdyYWRpZW50KGNpcmNsZSBhdCA5MCUgMCUscmdiYSgyNDQsMjAwLDc0LC4yMiksdHJhbnNwYXJlbnQgMjRyZW0pLGxpbmVhci1ncmFkaWVudCgxMjBkZWcsdmFyKC0tdGpzLXR1cnF1b2lzZS1kZWVwKSx2YXIoLS10anMtdHVycXVvaXNlKSkhaW1wb3J0YW50OwogIGJveC1zaGFkb3c6MCAxOHB4IDQycHggcmdiYSgzLDc3LDczLC4xOCkhaW1wb3J0YW50Cn0KYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC05MmU5NGMwIGgyLGJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtOTJlOTRjMCBwe2NvbG9yOiNmZmYhaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTkyZTk0YzAgLmVsZW1lbnRvci1idXR0b257YmFja2dyb3VuZDp2YXIoLS10anMteWVsbG93KSFpbXBvcnRhbnQ7Y29sb3I6dmFyKC0tdGpzLWluaykhaW1wb3J0YW50O2JvcmRlci1yYWRpdXM6OTk5cHghaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBmY2YyOTB7bWF4LXdpZHRoOjEyNDBweCFpbXBvcnRhbnQ7YmFja2dyb3VuZDp2YXIoLS10anMtd2FybS13aGl0ZSkhaW1wb3J0YW50O3BhZGRpbmctdG9wOjkwcHghaW1wb3J0YW50O3BhZGRpbmctYm90dG9tOjkwcHghaW1wb3J0YW50fQpib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBmY2YyOTAgLnJ0c2ItZmFxLWl0ZW0sYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZmNmMjkwIC5mYXEtaXRlbXsKICBiYWNrZ3JvdW5kOiNmZmYhaW1wb3J0YW50O2JvcmRlcjoxcHggc29saWQgcmdiYSgxMCwxNDMsMTM1LC4xMikhaW1wb3J0YW50O2JvcmRlci1yYWRpdXM6MTZweCFpbXBvcnRhbnQ7Ym94LXNoYWRvdzowIDEwcHggMjRweCByZ2JhKDMsNzcsNzMsLjA2KSFpbXBvcnRhbnQKfQouc2l0ZS1mb290ZXIsZm9vdGVyLnNpdGUtZm9vdGVye2JhY2tncm91bmQ6bGluZWFyLWdyYWRpZW50KDEzNWRlZyx2YXIoLS10anMtdHVycXVvaXNlLWRhcmspLHZhcigtLXRqcy10dXJxdW9pc2UtZGVlcCkpIWltcG9ydGFudH0KLnNpdGUtZm9vdGVyIGgxLC5zaXRlLWZvb3RlciBoMiwuc2l0ZS1mb290ZXIgaDMsLnNpdGUtZm9vdGVyIGg0LC5zaXRlLWZvb3RlciAud2lkZ2V0LXRpdGxle2NvbG9yOnZhcigtLXRqcy15ZWxsb3ctc29mdCkhaW1wb3J0YW50fQouc2l0ZS1mb290ZXIgYSwuc2l0ZS1mb290ZXIgcCwuc2l0ZS1mb290ZXIgbGl7Y29sb3I6I2ZmZiFpbXBvcnRhbnR9CkBtZWRpYShtYXgtd2lkdGg6MTAyNHB4KXsKICAudGpzLWFubm91bmNlbWVudHtqdXN0aWZ5LWNvbnRlbnQ6ZmxleC1zdGFydDtvdmVyZmxvdzpoaWRkZW59CiAgLnRqcy1hbm5vdW5jZW1lbnQgc3BhbjpudGgtY2hpbGQobis0KXtkaXNwbGF5Om5vbmV9CiAgYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5ydHNiLXJvd3tncmlkLXRlbXBsYXRlLWNvbHVtbnM6cmVwZWF0KDMsbWlubWF4KDAsMWZyKSkhaW1wb3J0YW50fQogIGJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMGU1ZDEwOCBmaWd1cmUsYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5ydHNiLXByb2R1Y3QtaW1ne2hlaWdodDoyNDBweCFpbXBvcnRhbnR9Cn0KQG1lZGlhKG1heC13aWR0aDo3NjdweCl7CiAgLnRqcy1hbm5vdW5jZW1lbnR7bWluLWhlaWdodDozMHB4O3BhZGRpbmc6N3B4IDEycHg7Z2FwOjE4cHg7Zm9udC1zaXplOjlweH0KICAudGpzLWFubm91bmNlbWVudCBzcGFuOm50aC1jaGlsZChuKzMpe2Rpc3BsYXk6bm9uZX0KICBib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LWQ4MTQ5ZGZ7bWFyZ2luOjEycHggMTJweCAwIWltcG9ydGFudDtib3JkZXItcmFkaXVzOjIycHghaW1wb3J0YW50O21pbi1oZWlnaHQ6YXV0byFpbXBvcnRhbnR9CiAgYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC1kODE0OWRmPi5lLWNvbi1pbm5lcntwYWRkaW5nOjM0cHggMjBweCFpbXBvcnRhbnR9CiAgLnRqcy1nZW5kZXItZWRpdHttYXJnaW46MTJweCBhdXRvIDIycHg7cGFkZGluZzozOHB4IDE0cHh9CiAgLnRqcy1nZW5kZXItZ3JpZHtncmlkLXRlbXBsYXRlLWNvbHVtbnM6MWZyfQogIC50anMtZ2VuZGVyLWNhcmR7bWluLWhlaWdodDoxOTBweH0KICAudGpzLWdlbmRlci1jb3B5e2xlZnQ6MjJweDtib3R0b206MjJweH0KICAudGpzLWdlbmRlci1jb3B5IHN0cm9uZ3tmb250LXNpemU6MzBweH0KICBib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTNhYTAzNDZ7cGFkZGluZy10b3A6NTRweCFpbXBvcnRhbnQ7cGFkZGluZy1ib3R0b206NThweCFpbXBvcnRhbnR9CiAgYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5ydHNiLXJvd3sKICAgIGRpc3BsYXk6ZmxleCFpbXBvcnRhbnQ7b3ZlcmZsb3cteDphdXRvIWltcG9ydGFudDtnYXA6MTJweCFpbXBvcnRhbnQ7cGFkZGluZzowIDE0cHggMTRweCFpbXBvcnRhbnQ7c2Nyb2xsLXNuYXAtdHlwZTp4IG1hbmRhdG9yeQogIH0KICBib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBlNWQxMDggLnJ0c2ItY2F0ZWdvcnktZ3JpZHtmbGV4OjAgMCA3MiUhaW1wb3J0YW50O3Njcm9sbC1zbmFwLWFsaWduOnN0YXJ0fQogIGJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtMGU1ZDEwOCBmaWd1cmUsYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0wZTVkMTA4IC5ydHNiLXByb2R1Y3QtaW1ne2hlaWdodDoyMjBweCFpbXBvcnRhbnR9CiAgYm9keS5ob21lIC5lbGVtZW50b3ItZWxlbWVudC0zMDI4ZTYyLGJvZHkuaG9tZSAuZWxlbWVudG9yLWVsZW1lbnQtOTgwZmI0NXtwYWRkaW5nLXRvcDo1OHB4IWltcG9ydGFudDtwYWRkaW5nLWJvdHRvbTo2NHB4IWltcG9ydGFudH0KICBib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTkyZTk0YzB7bWFyZ2luOjI0cHggMTJweCFpbXBvcnRhbnQ7Ym9yZGVyLXJhZGl1czoyMnB4IWltcG9ydGFudH0KICBib2R5LmhvbWUgLmVsZW1lbnRvci1lbGVtZW50LTBmY2YyOTB7cGFkZGluZzo1OHB4IDE2cHghaW1wb3J0YW50fQp9CkBtZWRpYShwcmVmZXJzLXJlZHVjZWQtbW90aW9uOnJlZHVjZSl7LnRqcy1nZW5kZXItY2FyZCxib2R5LmhvbWUgLnJ0c2ItcHJvZHVjdHt0cmFuc2l0aW9uOm5vbmUhaW1wb3J0YW50fX0K' ),
		'tjs-responsive-motion-currency' => array( 'head', 'CiN3Y3VDdXJyZW5jeVN3aXRjaGVyU2ltcGxlQ2xhc3NpYyB7CiAgZGlzcGxheTogaW5saW5lLWZsZXggIWltcG9ydGFudDsKICBhbGlnbi1pdGVtczogY2VudGVyICFpbXBvcnRhbnQ7CiAgbWluLWhlaWdodDogNDJweCAhaW1wb3J0YW50OwogIHBhZGRpbmc6IDNweCAhaW1wb3J0YW50OwogIGJvcmRlcjogMXB4IHNvbGlkIHJnYmEoOCwxMjYsMTIyLC4yNCkgIWltcG9ydGFudDsKICBib3JkZXItcmFkaXVzOiAxMHB4ICFpbXBvcnRhbnQ7CiAgYmFja2dyb3VuZDogI0ZGRkRGOCAhaW1wb3J0YW50OwogIGJveC1zaGFkb3c6IDAgNXB4IDE2cHggcmdiYSgzLDc3LDczLC4wOCkgIWltcG9ydGFudDsKICBvdmVyZmxvdzogaGlkZGVuICFpbXBvcnRhbnQ7CiAgdHJhbnNpdGlvbjogYm9yZGVyLWNvbG9yIC4yMnMgZWFzZSwgYm94LXNoYWRvdyAuMjJzIGVhc2UsIHRyYW5zZm9ybSAuMjJzIGVhc2UgIWltcG9ydGFudDsKfQojd2N1Q3VycmVuY3lTd2l0Y2hlclNpbXBsZUNsYXNzaWMgdWwgewogIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDsKICBhbGlnbi1pdGVtczogY2VudGVyICFpbXBvcnRhbnQ7CiAgZ2FwOiAwICFpbXBvcnRhbnQ7CiAgbWFyZ2luOiAwICFpbXBvcnRhbnQ7CiAgcGFkZGluZzogMCAhaW1wb3J0YW50OwogIGJhY2tncm91bmQ6IHRyYW5zcGFyZW50ICFpbXBvcnRhbnQ7Cn0KI3djdUN1cnJlbmN5U3dpdGNoZXJTaW1wbGVDbGFzc2ljIGxpIHsKICBkaXNwbGF5OiBmbGV4ICFpbXBvcnRhbnQ7CiAgYWxpZ24taXRlbXM6IGNlbnRlciAhaW1wb3J0YW50OwogIGp1c3RpZnktY29udGVudDogY2VudGVyICFpbXBvcnRhbnQ7CiAgbWluLXdpZHRoOiA0MnB4ICFpbXBvcnRhbnQ7CiAgaGVpZ2h0OiAzNnB4ICFpbXBvcnRhbnQ7CiAgbWFyZ2luOiAwICFpbXBvcnRhbnQ7CiAgcGFkZGluZzogMCA4cHggIWltcG9ydGFudDsKICBib3JkZXI6IDAgIWltcG9ydGFudDsKICBib3JkZXItcmFkaXVzOiA3cHggIWltcG9ydGFudDsKICBiYWNrZ3JvdW5kOiAjRkZGOUYwICFpbXBvcnRhbnQ7CiAgY29sb3I6ICMwNDNCMzUgIWltcG9ydGFudDsKICBmb250LWZhbWlseTogTWFucm9wZSwgQXJpYWwsIHNhbnMtc2VyaWYgIWltcG9ydGFudDsKICBmb250LXNpemU6IDEycHggIWltcG9ydGFudDsKICBmb250LXdlaWdodDogNzAwICFpbXBvcnRhbnQ7CiAgbGluZS1oZWlnaHQ6IDEgIWltcG9ydGFudDsKICBsZXR0ZXItc3BhY2luZzogLjAyZW0gIWltcG9ydGFudDsKICBjdXJzb3I6IHBvaW50ZXIgIWltcG9ydGFudDsKICB0cmFuc2l0aW9uOiBiYWNrZ3JvdW5kLWNvbG9yIC4yMnMgZWFzZSwgY29sb3IgLjIycyBlYXNlLCB0cmFuc2Zvcm0gLjIycyBlYXNlICFpbXBvcnRhbnQ7Cn0KI3djdUN1cnJlbmN5U3dpdGNoZXJTaW1wbGVDbGFzc2ljIGxpLndjdUN1cnJlbnQgewogIGJhY2tncm91bmQ6ICMwODdFN0EgIWltcG9ydGFudDsKICBjb2xvcjogI0ZGRjlGMCAhaW1wb3J0YW50OwogIGJveC1zaGFkb3c6IGluc2V0IDAgMCAwIDFweCByZ2JhKDI1NSwyNTUsMjU1LC4xNCkgIWltcG9ydGFudDsKfQpAbWVkaWEgKGhvdmVyOmhvdmVyKSB7CiAgI3djdUN1cnJlbmN5U3dpdGNoZXJTaW1wbGVDbGFzc2ljOmhvdmVyIHsKICAgIGJvcmRlci1jb2xvcjogcmdiYSg4LDEyNiwxMjIsLjQyKSAhaW1wb3J0YW50OwogICAgYm94LXNoYWRvdzogMCA4cHggMjJweCByZ2JhKDMsNzcsNzMsLjEyKSAhaW1wb3J0YW50OwogIH0KICAjd2N1Q3VycmVuY3lTd2l0Y2hlclNpbXBsZUNsYXNzaWMgbGk6bm90KC53Y3VDdXJyZW50KTpob3ZlciB7CiAgICBiYWNrZ3JvdW5kOiAjRUFGOEY2ICFpbXBvcnRhbnQ7CiAgICBjb2xvcjogIzAzNEQ0OSAhaW1wb3J0YW50OwogIH0KfQoud29vY29tbWVyY2UtUHJpY2UtYW1vdW50LmFtb3VudCB7CiAgd2hpdGUtc3BhY2U6IG5vd3JhcCAhaW1wb3J0YW50OwogIGZvbnQtdmFyaWFudC1udW1lcmljOiB0YWJ1bGFyLW51bXMgIWltcG9ydGFudDsKfQpAa2V5ZnJhbWVzIHRqc1ZpZXdwb3J0U2V0dGxlIHsKICAwJSB7IG9wYWNpdHk6IC43MjsgdHJhbnNmb3JtOiB0cmFuc2xhdGVZKDEycHgpIHNjYWxlKC45OTIpOyB9CiAgMTAwJSB7IG9wYWNpdHk6IDE7IHRyYW5zZm9ybTogbm9uZTsgfQp9Cmh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAjbWFzdGhlYWQsCmh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAuc2l0ZS1jb250ZW50LApodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgLmVsZW1lbnRvci1sb2NhdGlvbi1mb290ZXIsCmh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAud29vY29tbWVyY2UtY2FydC1mb3JtLApodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgLndvb2NvbW1lcmNlLWNoZWNrb3V0LApodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgLndvb2NvbW1lcmNlLWFjY291bnQgewogIGFuaW1hdGlvbjogdGpzVmlld3BvcnRTZXR0bGUgLjQ2cyBjdWJpYy1iZXppZXIoLjIsLjcyLC4yMiwxKSBib3RoICFpbXBvcnRhbnQ7Cn0KaHRtbFtkYXRhLXRqcy12aWV3cG9ydD0idGFibGV0Il0gLnJ0c2ItcHJvZHVjdHMtY29udGFpbmVyIC5ydHNiLXJvdywKaHRtbFtkYXRhLXRqcy12aWV3cG9ydD0ibW9iaWxlIl0gLnJ0c2ItcHJvZHVjdHMtY29udGFpbmVyIC5ydHNiLXJvdywKaHRtbFtkYXRhLXRqcy12aWV3cG9ydD0idGFibGV0Il0gLnJ0c2ItY2F0ZWdvcmllcy1jb250YWluZXIgLnJ0c2Itcm93LApodG1sW2RhdGEtdGpzLXZpZXdwb3J0PSJtb2JpbGUiXSAucnRzYi1jYXRlZ29yaWVzLWNvbnRhaW5lciAucnRzYi1yb3cgewogIHRyYW5zaXRpb246IGdhcCAuM3MgZWFzZSwgcGFkZGluZyAuM3MgZWFzZSAhaW1wb3J0YW50Owp9CkBtZWRpYSAobWF4LXdpZHRoOjc2N3B4KSB7CiAgI3djdUN1cnJlbmN5U3dpdGNoZXJTaW1wbGVDbGFzc2ljIHsKICAgIG1pbi1oZWlnaHQ6IDQwcHggIWltcG9ydGFudDsKICAgIHBhZGRpbmc6IDNweCAhaW1wb3J0YW50OwogICAgYm9yZGVyLXJhZGl1czogOXB4ICFpbXBvcnRhbnQ7CiAgfQogICN3Y3VDdXJyZW5jeVN3aXRjaGVyU2ltcGxlQ2xhc3NpYyBsaSB7CiAgICBtaW4td2lkdGg6IDM2cHggIWltcG9ydGFudDsKICAgIGhlaWdodDogMzRweCAhaW1wb3J0YW50OwogICAgcGFkZGluZzogMCA2cHggIWltcG9ydGFudDsKICAgIGJvcmRlci1yYWRpdXM6IDZweCAhaW1wb3J0YW50OwogICAgZm9udC1zaXplOiAxMXB4ICFpbXBvcnRhbnQ7CiAgfQp9CkBtZWRpYSAocHJlZmVycy1yZWR1Y2VkLW1vdGlvbjpyZWR1Y2UpIHsKICBodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgI21hc3RoZWFkLAogIGh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAuc2l0ZS1jb250ZW50LAogIGh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAuZWxlbWVudG9yLWxvY2F0aW9uLWZvb3RlciwKICBodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgLndvb2NvbW1lcmNlLWNhcnQtZm9ybSwKICBodG1sLnRqcy1icmVha3BvaW50LWFuaW1hdGUgLndvb2NvbW1lcmNlLWNoZWNrb3V0LAogIGh0bWwudGpzLWJyZWFrcG9pbnQtYW5pbWF0ZSAud29vY29tbWVyY2UtYWNjb3VudCwKICAjd2N1Q3VycmVuY3lTd2l0Y2hlclNpbXBsZUNsYXNzaWMsCiAgI3djdUN1cnJlbmN5U3dpdGNoZXJTaW1wbGVDbGFzc2ljIGxpIHsKICAgIGFuaW1hdGlvbjogbm9uZSAhaW1wb3J0YW50OwogICAgdHJhbnNpdGlvbjogbm9uZSAhaW1wb3J0YW50OwogICAgdHJhbnNmb3JtOiBub25lICFpbXBvcnRhbnQ7CiAgfQp9' ),
		'tjs-polish-styles' => array( 'body', 'aHRtbHtzY3JvbGwtYmVoYXZpb3I6c21vb3RofWJvZHkudGpzLXNjcm9sbGVkIGhlYWRlcixib2R5LnRqcy1zY3JvbGxlZCAuc2l0ZS1oZWFkZXIsYm9keS50anMtc2Nyb2xsZWQgLmVsZW1lbnRvci1sb2NhdGlvbi1oZWFkZXJ7Ym94LXNoYWRvdzowIDEwcHggMzBweCByZ2JhKDQsNTksNTMsLjEwKX1oZWFkZXIsLnNpdGUtaGVhZGVyLC5lbGVtZW50b3ItbG9jYXRpb24taGVhZGVye3RyYW5zaXRpb246Ym94LXNoYWRvdyAuM3MgZWFzZSxiYWNrZ3JvdW5kLWNvbG9yIC4zcyBlYXNlfS50anMtcmV2ZWFse29wYWNpdHk6MDt0cmFuc2Zvcm06dHJhbnNsYXRlWSgyNHB4KTt0cmFuc2l0aW9uOm9wYWNpdHkgLjdzIGN1YmljLWJlemllciguMiwuNywuMiwxKSx0cmFuc2Zvcm0gLjdzIGN1YmljLWJlemllciguMiwuNywuMiwxKX0udGpzLXJldmVhbC50anMtdmlzaWJsZXtvcGFjaXR5OjE7dHJhbnNmb3JtOm5vbmV9Lndvb2NvbW1lcmNlIHVsLnByb2R1Y3RzIGxpLnByb2R1Y3QsLnByb2R1Y3RzIC5wcm9kdWN0e3RyYW5zaXRpb246dHJhbnNmb3JtIC4zcyBlYXNlLGJveC1zaGFkb3cgLjNzIGVhc2V9Lndvb2NvbW1lcmNlIHVsLnByb2R1Y3RzIGxpLnByb2R1Y3QgaW1nLC5wcm9kdWN0cyAucHJvZHVjdCBpbWd7dHJhbnNpdGlvbjp0cmFuc2Zvcm0gLjQ1cyBjdWJpYy1iZXppZXIoLjIsLjcsLjIsMSl9YS5idXR0b24sYnV0dG9uLC5lbGVtZW50b3ItYnV0dG9ue3Bvc2l0aW9uOnJlbGF0aXZlO292ZXJmbG93OmhpZGRlbn0udGpzLXJpcHBsZXtwb3NpdGlvbjphYnNvbHV0ZTtib3JkZXItcmFkaXVzOjUwJTtwb2ludGVyLWV2ZW50czpub25lO2JhY2tncm91bmQ6cmdiYSgyNTUsMjQ5LDI0MCwuMzQpO3RyYW5zZm9ybTp0cmFuc2xhdGUoLTUwJSwtNTAlKSBzY2FsZSgwKTthbmltYXRpb246dGpzUmlwcGxlIC42NXMgZWFzZS1vdXQgZm9yd2FyZHN9QGtleWZyYW1lcyB0anNSaXBwbGV7dG97dHJhbnNmb3JtOnRyYW5zbGF0ZSgtNTAlLC01MCUpIHNjYWxlKDEpO29wYWNpdHk6MH19YTpmb2N1cy12aXNpYmxlLGJ1dHRvbjpmb2N1cy12aXNpYmxlLGlucHV0OmZvY3VzLXZpc2libGUsc2VsZWN0OmZvY3VzLXZpc2libGUsdGV4dGFyZWE6Zm9jdXMtdmlzaWJsZXtvdXRsaW5lOjJweCBzb2xpZCAjQjg4NzNDIWltcG9ydGFudDtvdXRsaW5lLW9mZnNldDozcHh9QG1lZGlhIChwcmVmZXJzLXJlZHVjZWQtbW90aW9uOnJlZHVjZSl7aHRtbHtzY3JvbGwtYmVoYXZpb3I6YXV0b30udGpzLXJldmVhbHtvcGFjaXR5OjE7dHJhbnNmb3JtOm5vbmU7dHJhbnNpdGlvbjpub25lfS53b29jb21tZXJjZSB1bC5wcm9kdWN0cyBsaS5wcm9kdWN0LC5wcm9kdWN0cyAucHJvZHVjdCwud29vY29tbWVyY2UgdWwucHJvZHVjdHMgbGkucHJvZHVjdCBpbWcsLnByb2R1Y3RzIC5wcm9kdWN0IGltZ3t0cmFuc2l0aW9uOm5vbmUhaW1wb3J0YW50O3RyYW5zZm9ybTpub25lIWltcG9ydGFudH0udGpzLXJpcHBsZXtkaXNwbGF5Om5vbmV9fQ==' ),
		'tjs-storefront-essentials-styles' => array( 'body', 'LnRqcy1wcm9kdWN0LWFzc3VyYW5jZXttYXJnaW46MjJweCAwIDA7cGFkZGluZzoxOHB4IDIwcHg7Ym9yZGVyOjFweCBzb2xpZCByZ2JhKDE4NCwxMzUsNjAsLjMwKTtiYWNrZ3JvdW5kOiNGRkY5RjA7ZGlzcGxheTpncmlkO2dyaWQtdGVtcGxhdGUtY29sdW1uczpyZXBlYXQoMyxtaW5tYXgoMCwxZnIpKTtnYXA6MTZweDtjb2xvcjojMTQyMzFGfS50anMtcHJvZHVjdC1hc3N1cmFuY2U+ZGl2e2Rpc3BsYXk6ZmxleDtmbGV4LWRpcmVjdGlvbjpjb2x1bW47Z2FwOjNweH0udGpzLXByb2R1Y3QtYXNzdXJhbmNlIHN0cm9uZ3tmb250OjYwMCAxMnB4LzEuNCBNYW5yb3BlLHNhbnMtc2VyaWY7bGV0dGVyLXNwYWNpbmc6LjA4ZW07dGV4dC10cmFuc2Zvcm06dXBwZXJjYXNlO2NvbG9yOiMwNzUwNDd9LnRqcy1wcm9kdWN0LWFzc3VyYW5jZSBzcGFue2ZvbnQ6NDAwIDEzcHgvMS41IE1hbnJvcGUsc2Fucy1zZXJpZjtjb2xvcjojNzc3NDZGfS50anMtcHJvZHVjdC1hc3N1cmFuY2VfX2xpbmtze2dyaWQtY29sdW1uOjEvLTEhaW1wb3J0YW50O2Rpc3BsYXk6ZmxleCFpbXBvcnRhbnQ7ZmxleC1kaXJlY3Rpb246cm93IWltcG9ydGFudDtnYXA6MThweCFpbXBvcnRhbnQ7cGFkZGluZy10b3A6MTJweDtib3JkZXItdG9wOjFweCBzb2xpZCByZ2JhKDE4NCwxMzUsNjAsLjIyKX0udGpzLXByb2R1Y3QtYXNzdXJhbmNlX19saW5rcyBhe2ZvbnQ6NjAwIDEycHgvMS40IE1hbnJvcGUsc2Fucy1zZXJpZjtsZXR0ZXItc3BhY2luZzouMDRlbTtjb2xvcjojOEM2MjI4O3RleHQtZGVjb3JhdGlvbjp1bmRlcmxpbmU7dGV4dC11bmRlcmxpbmUtb2Zmc2V0OjNweH1ib2R5LmhvbWUgaW1nW2FsdD0nVGhlIEpld2VscyBTdG9yZSBqZXdlbGxlcnkgY29sbGVjdGlvbidde2JhY2tncm91bmQ6IzA3NTA0NztvYmplY3QtZml0OmNvdmVyfUBtZWRpYShtYXgtd2lkdGg6NzY3cHgpey50anMtcHJvZHVjdC1hc3N1cmFuY2V7Z3JpZC10ZW1wbGF0ZS1jb2x1bW5zOjFmcjtwYWRkaW5nOjE2cHh9LnRqcy1wcm9kdWN0LWFzc3VyYW5jZV9fbGlua3N7Z3JpZC1jb2x1bW46MSFpbXBvcnRhbnQ7ZmxleC13cmFwOndyYXB9fQ==' ),
		'tjs-final-footer-brand-styles' => array( 'body', 'LnRqcy1maW5hbC1mb290ZXItYnJhbmR7ZGlzcGxheTpmbGV4IWltcG9ydGFudDthbGlnbi1pdGVtczpjZW50ZXIhaW1wb3J0YW50O2dhcDoxOHB4IWltcG9ydGFudDt3aWR0aDpmaXQtY29udGVudCFpbXBvcnRhbnQ7bWF4LXdpZHRoOjEwMCUhaW1wb3J0YW50O21pbi1oZWlnaHQ6OTZweCFpbXBvcnRhbnQ7Y29sb3I6I0ZGRjlFRSFpbXBvcnRhbnQ7dGV4dC1kZWNvcmF0aW9uOm5vbmUhaW1wb3J0YW50fS50anMtZmluYWwtZm9vdGVyLW1hcmt7ZGlzcGxheTpibG9jayFpbXBvcnRhbnQ7ZmxleDowIDAgNTZweCFpbXBvcnRhbnQ7d2lkdGg6NTZweCFpbXBvcnRhbnQ7aGVpZ2h0OjgycHghaW1wb3J0YW50O2JhY2tncm91bmQtaW1hZ2U6dXJsKGh0dHBzOi8vdGhlamV3ZWxzc3RvcmUuY29tL3dwLWNvbnRlbnQvdXBsb2Fkcy8yMDI2LzA5L3RoZS1qZXdlbHMtc3RvcmUtbG9nby1wcmltYXJ5LTYwMHgyMDAucG5nKSFpbXBvcnRhbnQ7YmFja2dyb3VuZC1yZXBlYXQ6bm8tcmVwZWF0IWltcG9ydGFudDtiYWNrZ3JvdW5kLXBvc2l0aW9uOmxlZnQgY2VudGVyIWltcG9ydGFudDtiYWNrZ3JvdW5kLXNpemU6MjQ2cHggODJweCFpbXBvcnRhbnQ7ZmlsdGVyOmJyaWdodG5lc3MoMCkgaW52ZXJ0KDk1JSkgc2VwaWEoMTYlKSBzYXR1cmF0ZSg0NzAlKSBodWUtcm90YXRlKDMzMmRlZykgYnJpZ2h0bmVzcygxMDglKSFpbXBvcnRhbnR9LnRqcy1maW5hbC1mb290ZXItd29yZG1hcmt7ZGlzcGxheTpibG9jayFpbXBvcnRhbnQ7cGFkZGluZy1sZWZ0OjE4cHghaW1wb3J0YW50O2JvcmRlci1sZWZ0OjFweCBzb2xpZCByZ2JhKDIzMSwxODUsNjMsLjY1KSFpbXBvcnRhbnQ7Y29sb3I6I0ZGRjlFRSFpbXBvcnRhbnQ7Zm9udC1mYW1pbHk6UGhpbG9zb3BoZXIsc2VyaWYhaW1wb3J0YW50O2ZvbnQtc2l6ZToyN3B4IWltcG9ydGFudDtmb250LXdlaWdodDo3MDAhaW1wb3J0YW50O2xpbmUtaGVpZ2h0OjEuMDUhaW1wb3J0YW50O2xldHRlci1zcGFjaW5nOi4wMzVlbSFpbXBvcnRhbnQ7d2hpdGUtc3BhY2U6bm93cmFwIWltcG9ydGFudH0udGpzLWZpbmFsLWZvb3Rlci1icmFuZDpob3Zlcntjb2xvcjojRjRDODRBIWltcG9ydGFudH1AbWVkaWEobWF4LXdpZHRoOjc2N3B4KXsudGpzLWZpbmFsLWZvb3Rlci1icmFuZHtnYXA6MTJweCFpbXBvcnRhbnQ7bWluLWhlaWdodDo4MnB4IWltcG9ydGFudDttYXJnaW4taW5saW5lOmF1dG8haW1wb3J0YW50fS50anMtZmluYWwtZm9vdGVyLW1hcmt7ZmxleC1iYXNpczo0N3B4IWltcG9ydGFudDt3aWR0aDo0N3B4IWltcG9ydGFudDtoZWlnaHQ6NjhweCFpbXBvcnRhbnQ7YmFja2dyb3VuZC1zaXplOjIwNHB4IDY4cHghaW1wb3J0YW50fS50anMtZmluYWwtZm9vdGVyLXdvcmRtYXJre3BhZGRpbmctbGVmdDoxMnB4IWltcG9ydGFudDtmb250LXNpemU6MjFweCFpbXBvcnRhbnR9fQ==' ),
		'tjs-contact-qa-styles' => array( 'body', 'LnRqcy1jb250YWN0LWFjdGlvbnN7bWFyZ2luLXRvcDozMHB4O3BhZGRpbmc6MzBweDtib3JkZXI6MXB4IHNvbGlkIHJnYmEoMTg0LDEzNSw2MCwuMjUpO2JvcmRlci1yYWRpdXM6MThweDtiYWNrZ3JvdW5kOmxpbmVhci1ncmFkaWVudCgxNDVkZWcsI0ZGRjlGMCwjRjdFRkUzKTtib3gtc2hhZG93OjAgMTRweCAzNHB4IHJnYmEoNCw1OSw1MywuMDgpfS50anMtY29udGFjdC1hY3Rpb25zIHB7bWF4LXdpZHRoOjUyMHB4O21hcmdpbjowIDAgMjJweDtjb2xvcjojNDI2MzVGO2ZvbnQ6NDAwIDE1cHgvMS43IE1hbnJvcGUsc2Fucy1zZXJpZn0udGpzLWNvbnRhY3QtYWN0aW9ucz5kaXZ7ZGlzcGxheTpmbGV4O2ZsZXgtd3JhcDp3cmFwO2dhcDoxMnB4fS50anMtY29udGFjdC1hY3Rpb25zIGF7ZGlzcGxheTppbmxpbmUtZmxleDthbGlnbi1pdGVtczpjZW50ZXI7anVzdGlmeS1jb250ZW50OmNlbnRlcjttaW4taGVpZ2h0OjQ4cHg7cGFkZGluZzoxMnB4IDIycHg7Ym9yZGVyLXJhZGl1czo5OTlweDtmb250OjcwMCAxMnB4LzEuMyBNYW5yb3BlLHNhbnMtc2VyaWY7bGV0dGVyLXNwYWNpbmc6LjA0ZW07dGV4dC1kZWNvcmF0aW9uOm5vbmUhaW1wb3J0YW50O3RleHQtdHJhbnNmb3JtOnVwcGVyY2FzZTt0cmFuc2l0aW9uOnRyYW5zZm9ybSAuMnMgZWFzZSxib3gtc2hhZG93IC4ycyBlYXNlfS50anMtY29udGFjdC1wcmltYXJ5e2JhY2tncm91bmQ6IzA4N0U3QTtjb2xvcjojZmZmIWltcG9ydGFudDtib3gtc2hhZG93OjAgMTBweCAyMnB4IHJnYmEoOCwxMjYsMTIyLC4xOCl9LnRqcy1jb250YWN0LXNlY29uZGFyeXtib3JkZXI6MXB4IHNvbGlkIHJnYmEoOCwxMjYsMTIyLC4zNSk7YmFja2dyb3VuZDojZmZmO2NvbG9yOiMwNzUwNDchaW1wb3J0YW50fS50anMtY29udGFjdC1hY3Rpb25zIGE6aG92ZXJ7dHJhbnNmb3JtOnRyYW5zbGF0ZVkoLTJweCl9QG1lZGlhKG1heC13aWR0aDo3NjdweCl7LnRqcy1jb250YWN0LWFjdGlvbnN7cGFkZGluZzoyMnB4fS50anMtY29udGFjdC1hY3Rpb25zIGF7d2lkdGg6MTAwJX19' ),
		'tjs-functionality-fixes' => array( 'body', 'Zm9vdGVyIFtkYXRhLWlkPSI0ODk3OWNhIl0gcDo6YmVmb3Jle2NvbnRlbnQ6bm9uZSFpbXBvcnRhbnR9LnRqcy1jb250YWN0LXByaWNlIGF7Y29sb3I6IzA4N2U3YSFpbXBvcnRhbnQ7Zm9udC13ZWlnaHQ6NzAwO2xldHRlci1zcGFjaW5nOi4wNGVtO3RleHQtdHJhbnNmb3JtOnVwcGVyY2FzZTt0ZXh0LWRlY29yYXRpb246bm9uZX0udGpzLWNvbnRhY3QtcHJpY2UgYTpob3Zlcntjb2xvcjojMDc1MDQ3IWltcG9ydGFudDt0ZXh0LWRlY29yYXRpb246dW5kZXJsaW5lfS5ydHNiLXNhbGUtZmlsdGVye2Rpc3BsYXk6bm9uZSFpbXBvcnRhbnR9' ),
	);
}
function tjs_pre_styles_ok() {
	static $ok = null;
	if ( null === $ok ) {
		$u  = ( tjs_js_file_wanted() && ! empty( $GLOBALS['tjs_js_file_4891_pulled'] ) && ! isset( $_GET['tjs_no_pre'] ) && ( 'on' === TJS_PRE_STYLES_MODE || ( 'test' === TJS_PRE_STYLES_MODE && isset( $_GET['tjs_pre'] ) ) ) ) ? tjs_js_file_url_4891() : false;
		$ok = $u && false !== strpos( $u, '/4891-' . TJS_PRE_STYLES_FOR . '.js' );
	}
	return $ok;
}
function tjs_pre_styles_print( $where ) {
	foreach ( tjs_pre_styles_4891() as $id => $s ) {
		if ( $where === $s[0] ) {
			echo '<style id="' . esc_attr( $id ) . '" data-tjs-pre>' . base64_decode( $s[1] ) . '</style>' . PHP_EOL;
		}
	}
}
add_action( 'wp_head', function () {
	if ( tjs_pre_styles_ok() ) {
		echo '<script id="tjs-style-pre-guard">(function(){var L={"tjs-account-link-styles":300265798,"tjs-brand-logo-202609":3250421197,"tjs-brand-logo-sizing-202609":651828109,"tjs-warm-turquoise-v1":2268251812,"tjs-responsive-motion-currency":283995134,"tjs-polish-styles":2073088398,"tjs-storefront-essentials-styles":3565829372,"tjs-final-footer-brand-styles":1693927506,"tjs-contact-qa-styles":3392043084,"tjs-functionality-fixes":1591655822},P=HTMLHeadElement.prototype,N=Node.prototype;function f(s){for(var h=0,i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))>>>0;return h;}function d(n){return !!(n&&n.nodeName==="STYLE"&&n.id&&L.hasOwnProperty(n.id)&&document.getElementById(n.id)&&f(n.textContent)===L[n.id]);}P.appendChild=function(n){return d(n)?n:N.appendChild.call(this,n);};P.insertBefore=function(n,r){return d(n)?n:N.insertBefore.call(this,n,r);};})();</script>' . PHP_EOL;
		tjs_pre_styles_print( 'head' );
	}
}, 98 );
add_action( 'wp_footer', function () {
	if ( tjs_pre_styles_ok() ) {
		tjs_pre_styles_print( 'body' );
	}
}, PHP_INT_MAX );
