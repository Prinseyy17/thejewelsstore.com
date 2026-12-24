/**
 * TJS Friendly Filters, 2026-11-25 (owner: "Fix the product filtering as well. Make everything very user friendly.").
 * Shop/category filters: useful order, show more, live counts, dead ends greyed out, "Show N pieces" bar on phones, clearer names.
 * Phones: the quote form comes after the piece's name and price. Undo: deactivate.
 */
function tjs_ff_index() {
	$out = get_transient( 'tjs_ff_index3' );
	if ( is_array( $out ) ) return $out;
	$out = array( 't' => array(), 'p' => array(), 'id' => array(), 'c' => array() );
	$dict = array();
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true ) );
	foreach ( $ids as $id ) {
		$set = array();
		foreach ( array( 'product_cat', 'pa_gold-purity', 'pa_metal-colour', 'pa_diamond-shape', 'pa_diamond-origin' ) as $tax ) {
			$terms = taxonomy_exists( $tax ) ? get_the_terms( $id, $tax ) : false;
			if ( ! is_array( $terms ) ) continue;
			foreach ( $terms as $t ) {
				$set[ $tax . ':' . $t->slug ] = 1;
				foreach ( get_ancestors( $t->term_id, $tax, 'taxonomy' ) as $a ) {
					$at = get_term( $a, $tax );
					if ( $at && ! is_wp_error( $at ) ) $set[ $tax . ':' . $at->slug ] = 1;
				}
			}
		}
		$row = array();
		foreach ( array_keys( $set ) as $k ) {
			if ( ! isset( $dict[ $k ] ) ) { $dict[ $k ] = count( $out['t'] ); $out['t'][] = $k; }
			$row[] = $dict[ $k ];
		}
		$out['p'][] = $row;
		$out['id'][] = (int) $id;
		$pr = wc_get_product( $id );
		$out['c'][] = $pr && '' !== $pr->get_price() ? (float) wc_get_price_to_display( $pr ) : -1;
	}
	set_transient( 'tjs_ff_index3', $out, 10 * MINUTE_IN_SECONDS );
	return $out;
}
add_action( 'save_post_product', function () { delete_transient( 'tjs_ff_index3' ); delete_transient( 'tjs_ring_ids' ); } );
/* 24 Dec 2026: also after categories or filter details change, so the counts are never old */
foreach ( array( 'woocommerce_update_product', 'edited_product_cat', 'delete_product_cat' ) as $tjs_ff_h ) {
	add_action( $tjs_ff_h, function () { delete_transient( 'tjs_ff_index3' ); }, 99 );
}
add_filter( 'woocommerce_catalog_orderby', function ( $o ) {
	unset( $o['rating'], $o['popularity'] );
	$n = array( 'menu_order' => 'Recommended', 'date' => 'Newest first', 'price' => 'Price: low to high', 'price-desc' => 'Price: high to low' );
	foreach ( $n as $k => $v ) { if ( isset( $o[ $k ] ) ) $o[ $k ] = $v; }
	return $o;
}, 99 );
add_action( 'wp_head', function () {
	if ( is_admin() ) return;
	?>
<style id="tjs-friendly-filters-css">
@media (max-width:1023px){body.single-product .elementor-434 .elementor-element-5d184aa>#tjsQuote{order:5}}
html body .rtsb-archive-filters .rtsb-product-filters.active>.filter-content{max-height:none!important;height:auto!important;overflow:visible!important}
html body .rtsb-archive-filters .filter-content>ul.product-filters{max-height:none!important;height:auto!important;overflow:visible!important}
html body .rtsb-archive-filters .rtsb-filter-group{min-height:36px;align-items:center}
html body .rtsb-archive-filters .rtsb-filter-group label{cursor:pointer}
html body .elementor-element.elementor-element-39d7e0e.elementor-element-39d7e0e,html body .elementor-element.elementor-element-c84e844.elementor-element-c84e844,html body .elementor-element.elementor-element-e4ff6ce.elementor-element-e4ff6ce,html body .elementor-element.elementor-element-52abf93.elementor-element-52abf93{background:radial-gradient(60% 100% at 84% 10%,rgba(38,176,152,.28),transparent 70%),radial-gradient(55% 95% at 4% 104%,rgba(26,160,142,.30),transparent 70%),linear-gradient(125deg,#05302B 0%,#0A5148 52%,#0B6257 100%)!important;border-color:rgba(246,222,151,.45)!important}
html body :is(.elementor-element-39d7e0e,.elementor-element-c84e844,.elementor-element-e4ff6ce,.elementor-element-52abf93):is(.elementor-element.e-con) h1{color:#FFF9EA!important}
html body :is(.elementor-element-39d7e0e,.elementor-element-c84e844,.elementor-element-e4ff6ce,.elementor-element-52abf93):is(.elementor-element.e-con)>div>p:not(#x){color:#F1F8F5!important}
html body :is(.elementor-element-39d7e0e,.elementor-element-c84e844,.elementor-element-e4ff6ce,.elementor-element-52abf93):is(.elementor-element.e-con)>div>p:first-child:not(#x):not(#y){color:#FBE9B4!important}
html body :is(.elementor-element-e4ff6ce,.elementor-element-52abf93):is(.elementor-element.e-con) a:first-child:not(#x){background:linear-gradient(100deg,#F8E29A,#EDBE45 48%,#F7DC84)!important;color:#173B38!important;border-color:transparent!important}
html body :is(.elementor-element-e4ff6ce,.elementor-element-52abf93):is(.elementor-element.e-con) a:nth-child(2):not(#x){background:transparent!important;color:#FFF9EA!important;border-color:rgba(246,222,151,.75)!important}
html body.page-id-2065 .elementor-element-104fd8b{display:none!important}
html body .rtsb-archive-filters li.tjs-more{display:none!important}
html body .rtsb-archive-filters .tjs-open>li.tjs-more{display:block!important}
html body .rtsb-archive-filters li.tjs-zero,html body .rtsb-archive-filters .rtsb-product-filters.tjs-gone,html body .rtsb-archive-filters .tjs-more-btn[hidden]{display:none!important}
html body .rtsb-archive-filters button.tjs-more-btn.tjs-more-btn{display:inline-flex;align-items:center;min-height:40px;padding:0!important;border:0!important;background:none!important;color:#0A6B5F!important;font-weight:700;font-size:15px;text-decoration:underline;text-underline-offset:3px;box-shadow:none!important;text-transform:none!important;letter-spacing:0!important;cursor:pointer}
html body .rtsb-archive-filters .product-filter-reset.product-filter-reset{background:#fff!important;color:#173B38!important;border:1.5px solid #173B38!important;border-radius:999px!important;min-height:46px;font-weight:700}
html body .rtsb-active-filters-wrapper .rtsb-active-filters{background:rgba(255,255,255,.75)!important;border:1px solid rgba(217,177,84,.45)!important;border-radius:16px!important}
html body .rtsb-active-filters .filter-item{border-radius:999px!important;background:#fff!important;border:1px solid #173B38!important;color:#173B38!important;padding:7px 34px 7px 14px!important;font-weight:600;position:relative}
html body .rtsb-active-filters .filter-item .remove-filter{position:absolute!important;top:50%!important;left:auto!important;right:6px!important;transform:translateY(-50%)!important;width:24px!important;height:24px!important;margin:0!important;display:flex!important;align-items:center;justify-content:center;background:#173B38!important;color:#fff!important;border-radius:50%!important;cursor:pointer}
html body .rtsb-active-filters .filter-item .remove-filter i,html body .rtsb-active-filters .filter-item .remove-filter i::before{position:static!important;background:none!important;color:#fff!important;font-size:11px!important;margin:0!important;border:0!important;box-shadow:none!important}
html body .rtsb-archive-filters .rtsb-archive-filters-wrapper,html body .rtsb-archive-filters .rtsb-product-filters:not(.rtsb-ratings):not(.rtsb-sale-filter),html body .rtsb-archive-filters .rtsb-product-filters.active>.filter-content{opacity:1!important;animation:none!important}
html body .rtsb-active-filters .rtsb-clear-filters{color:#0A6B5F!important;font-weight:700}
.tjs-filter-foot{display:none}
.tjs-none-btn{display:inline-flex;margin:14px auto 0;padding:13px 26px;border-radius:999px;border:0;background:#0A554C;color:#fff;font-weight:700;cursor:pointer}
@media (max-width:1023px){
html body.woocommerce.archive .elementor-element-df2ea54{background:transparent!important;box-shadow:none!important;border:0!important}
html body.woocommerce.archive .elementor-element-df2ea54>.elementor-widget-wrap{padding:0!important;margin:0!important}
html body .tjs-mobile-filter-panel .tjs-filter-foot{display:flex;gap:10px;position:sticky;bottom:-28px;z-index:5;margin:18px -20px -28px;padding:12px 20px calc(14px + env(safe-area-inset-bottom,0px));background:#FFFDF8;border-top:1px solid #E6DCC8}
html body .tjs-filter-foot button.tjs-ff-show.tjs-ff-show{flex:1;min-height:50px;border:0!important;border-radius:999px!important;background:linear-gradient(120deg,#0D7265,#063C36)!important;color:#fff!important;font-weight:700;font-size:15px}
html body .tjs-filter-foot button.tjs-ff-clear.tjs-ff-clear{min-height:50px;padding:0 18px!important;border:1.5px solid #173B38!important;border-radius:999px!important;background:#fff!important;color:#173B38!important;font-weight:700;font-size:15px}
html body .tjs-mobile-filter-panel .rtsb-product-filters.rtsb-reset{display:none!important}
html body .tjs-mobile-filter-panel .rtsb-filter-group{min-height:44px}
html body:not(#x1):not(#x2) .elementor-column:has(>.elementor-widget-wrap .rtsb-archive-filters.has-mobile-toggle){background:transparent!important;background-color:transparent!important;box-shadow:none!important;border:0!important}
html body.tjs-filter-open .rtsb-filter-mobile-toggle{opacity:.22!important;filter:blur(2px);pointer-events:none!important}
}
</style>
	<?php
}, 100003 );
add_action( 'wp_footer', function () {
	if ( is_admin() || ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_taxonomy() || is_search() ) ) return;
	if ( function_exists( 'tjs_nf_on' ) && tjs_nf_on() ) return; /* 24 Dec 2026: replaced by the new filter (6698) */
	$q = is_product_taxonomy() ? get_queried_object() : null;
	$base = $q && isset( $q->taxonomy ) && 'product_tag' !== $q->taxonomy ? $q->taxonomy . ':' . $q->slug : '';
	$counts = true;
	$only = null;
	if ( is_search() || ( $q && 'product_tag' === $q->taxonomy ) ) {
		/* The pieces this search (or tag) finds, before any filter: the main query without its LIMIT. */
		global $wp_query, $wpdb;
		$filtered = false;
		foreach ( array_keys( $_GET ) as $k ) { if ( 0 === strpos( $k, 'filter_' ) || in_array( $k, array( 'product_cat', 'min_price', 'max_price' ), true ) ) $filtered = true; }
		$counts = false;
		if ( ! $filtered && ! empty( $wp_query->request ) ) {
			$sql = preg_replace( array( '/\bSQL_CALC_FOUND_ROWS\b/', '/\sLIMIT\s+\d+\s*(,\s*\d+)?\s*$/i' ), '', trim( $wp_query->request ) );
			$only = array_map( 'intval', (array) $wpdb->get_col( $sql ) );
			$counts = count( $only ) === (int) $wp_query->found_posts;
		}
	} elseif ( function_exists( 'tjs_go_budget_now' ) && tjs_go_budget_now() ) {
		$only = array_map( 'intval', tjs_go_budget_ids( tjs_go_budget_now() ) ); /* 24 Dec 2026: counts follow the chosen budget */
	}
	?>
<script id="tjs-friendly-filters">
(function(){var D=<?php echo wp_json_encode( $counts ? tjs_ff_index() : array( 't' => array(), 'p' => array(), 'id' => array(), 'c' => array() ) ); ?>,ONLY=<?php echo wp_json_encode( $only ); ?>,IDX=D.p.map(function(p,n){var x=p.map(function(k){return D.t[k];});x.c=D.c[n];x.id=D.id[n];return x;}).filter(function(x){return !ONLY||ONLY.indexOf(x.id)>-1;}),BASE=<?php echo wp_json_encode( $base ); ?>;
var ORDER=['9k','14k','18k','22k','24k','rings','earrings','pendants','necklaces','bracelets','sets','brooches'];
function $$(s,r){return [].slice.call((r||document).querySelectorAll(s));}
function tax(i){var u=i.closest('ul[data-taxonomy-name]');if(!u)return '';try{return Object.keys(JSON.parse(u.getAttribute('data-taxonomy-name')))[0];}catch(e){return '';}}
function inputs(){return $$('.rtsb-archive-filters input.rtsb-checkbox-filter').filter(function(i){return /^(product_cat|pa_)/.test(tax(i))&&!i.closest('.rtsb-sale-filter');});}
function on(i){return i.classList.contains('checked');}
function groupOf(i){var t=tax(i);return t;}
function sel(){var s={};inputs().forEach(function(i){if(on(i)){var g=groupOf(i);(s[g]=s[g]||[]).push(g+':'+i.value);}});return s;}
function range(){var q=new URLSearchParams(location.search),a=q.get('min_price'),b=q.get('max_price');if(a===null&&b===null)return null;return [a===null?0:+a,b===null?1e9:+b];}
var RG=null;
function usd(){return document.body.dataset.tjsCurrency==='USD';}
function match(p,s,skip){if(BASE&&p.indexOf(BASE)<0)return false;if(RG&&(p.c<0||p.c<RG[0]||p.c>RG[1]))return false;for(var g in s){if(g===skip)continue;if(!s[g].some(function(v){return p.indexOf(v)>-1;}))return false;}return true;}
function counts(){if(!IDX.length)return null;RG=usd()?null:range();var s=sel(),n=0;IDX.forEach(function(p){if(match(p,s))n++;});
inputs().forEach(function(i){var g=groupOf(i),v=g+':'+i.value,c=0;IDX.forEach(function(p){if(p.indexOf(v)>-1&&match(p,s,g))c++;});var li=i.closest('li'),e=i.parentElement.querySelector('.rtsb-count');if(e){var t='('+c+')';if(e.textContent!==t)e.textContent=t;}var z=c===0&&!on(i);li.classList.toggle('tjs-zero',z);i.disabled=z;});return n;}
function layout(){$$('.rtsb-archive-filters .filter-content>ul.product-filters').forEach(function(u){if(u.dataset.tjsFf)return;var lis=$$(':scope>li',u);if(!lis.length||!lis[0].querySelector('input.rtsb-checkbox-filter'))return;u.dataset.tjsFf='1';
var key=function(l){return l.querySelector('input').value;};if(/product_cat|gold-purity/.test(u.getAttribute('data-taxonomy-name')||'')&&!u.closest('.rtsb-sale-filter')){lis.sort(function(a,b){var x=ORDER.indexOf(key(a)),y=ORDER.indexOf(key(b));return (x<0?99:x)-(y<0?99:y);}).forEach(function(l){u.appendChild(l);});}
var max=u.closest('.rtsb-sale-filter')?99:7;if(lis.length>max+1){lis.forEach(function(l,k){if(k>=max)l.classList.add('tjs-more');});var b=document.createElement('button');b.type='button';b.className='tjs-more-btn';var set=function(){var o=u.classList.contains('tjs-open');b.textContent=o?'Show less':'Show '+(lis.length-max)+' more';b.setAttribute('aria-expanded',o);};b.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();u.classList.toggle('tjs-open');set();});if(lis.some(function(l,k){return k>=max&&l.querySelector('input.checked');}))u.classList.add('tjs-open');set();u.after(b);}});
$$('.rtsb-archive-filters .rtsb-price .title').forEach(function(t){t.textContent='Price';});
$$('.rtsb-archive-filters input.rtsb-checkbox-filter').forEach(function(i){var l=i.parentElement.querySelector('.plus-icon');if(l&&!l.hasAttribute('role')){l.setAttribute('role','button');l.setAttribute('aria-label','Show types of '+(i.parentElement.querySelector('.name')||{}).textContent);}});}
function foot(n){var w=document.querySelector('.rtsb-archive-filters-wrapper');if(!w)return;var f=w.querySelector('.tjs-filter-foot');if(!f){f=document.createElement('div');f.className='tjs-filter-foot';f.innerHTML='<button type="button" class="tjs-ff-clear">Clear</button><button type="button" class="tjs-ff-show"></button>';w.appendChild(f);f.querySelector('.tjs-ff-show').addEventListener('click',function(){var c=document.querySelector('.tjs-filter-close');if(c)c.click();setTimeout(function(){var r=document.querySelector('.rtsb-products-container');if(r)window.scrollTo({top:r.getBoundingClientRect().top+scrollY-190,behavior:'smooth'});},250);});f.querySelector('.tjs-ff-clear').addEventListener('click',clear);}
var price=usd()&&/min_price|max_price/.test(location.search);f.querySelector('.tjs-ff-show').textContent=(n===null||price)?'Show pieces':'Show '+n+(n===1?' piece':' pieces');
var k=0;inputs().forEach(function(i){if(on(i))k++;});var t=document.querySelector('.product-filter-toggle .text');if(t){var x=k?'Filters ('+k+')':'Filter pieces';if(t.textContent!==x)t.textContent=x;}}
function clear(){var r=document.querySelector('.rtsb-clear-filters')||document.querySelector('.product-filter-reset');if(r)r.click();[800,2500].forEach(function(t){setTimeout(all,t);});}
function none(){var c=document.querySelector('.rtsb-products-container');var m=$$('.woocommerce-info,.woocommerce-no-products-found,.rtsb-notice').filter(function(e){return /No products were found/i.test(e.textContent);})[0];if(!m||m.querySelector('.tjs-none-btn')||!inputs().some(function(i){return on(i);}))return;m.style.flexDirection='column';var b=document.createElement('button');b.type='button';b.className='tjs-none-btn';b.textContent='Clear all filters';b.addEventListener('click',clear);m.appendChild(document.createElement('br'));m.appendChild(b);}
/* 24 Dec 2026: choices with no pieces are hidden, "Show more" counts only real ones, and a filter with nothing left goes away */
function trim(){$$('.rtsb-archive-filters ul.product-filters[data-tjs-ff]').forEach(function(u){var lis=[].slice.call(u.children),v=lis.filter(function(l){return !l.classList.contains('tjs-zero');}),b=u.nextElementSibling,g=u.closest('.rtsb-product-filters');if(!b||!b.classList.contains('tjs-more-btn'))b=null;
lis.forEach(function(l){l.classList.remove('tjs-more');});if(b){b.hidden=v.length<=8;if(!b.hidden)v.forEach(function(l,k){if(k>=7)l.classList.add('tjs-more');});var o=u.classList.contains('tjs-open');b.textContent=o?'Show less':'Show '+(v.length-7)+' more';}
if(g&&!g.classList.contains('rtsb-sale-filter'))g.classList.toggle('tjs-gone',!v.length);});
$$('.rtsb-archive-filters .rtsb-sale-filter').forEach(function(g){g.classList.toggle('tjs-gone',!document.querySelector('.rtsb-products-container .onsale,.rtsb-products-container .rtsb-tag-sale')&&!/on_sale|sale_filter/.test(location.search));});}
function all(){layout();var n=counts();if(n!==null)trim();foot(n);none();}
document.addEventListener('click',function(e){if(e.target.closest&&e.target.closest('.tjs-more-btn'))setTimeout(function(){if(IDX.length)trim();},0);});
function go(){all();[700,2500].forEach(function(t){setTimeout(all,t);});document.addEventListener('change',function(e){if(e.target.matches&&e.target.matches('input.rtsb-checkbox-filter'))setTimeout(all,30);});
document.addEventListener('click',function(e){if(e.target.closest&&e.target.closest('.remove-filter,.rtsb-clear-filters,.product-filter-reset'))[300,1500,3500].forEach(function(t){setTimeout(all,t);});});
if(window.jQuery)jQuery(document).on('ajaxComplete',function(){[50,500].forEach(function(t){setTimeout(all,t);});});window.addEventListener('popstate',function(){setTimeout(all,1500);});}
if(document.readyState==='complete'){go();}else{window.addEventListener('load',go);}})();
</script>
	<?php
}, 99999 );
