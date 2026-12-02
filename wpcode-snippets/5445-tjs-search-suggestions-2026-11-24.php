/**
 * TJS Search Suggestions — 2026-11-24 (WPCode PHP snippet, Run Everywhere). Owner: "Do the search suggestions next"
 * (redesign plan: "Improve search with useful suggestions and clear results").
 * The header search pop-up (snippet 5231, #tjs-product-search-input) now suggests as you type: matching categories
 * (with piece counts), up to six matching pieces (thumbnail, name, type) and "See all results". With an empty box it shows
 * quick links. Arrow keys / Enter / Escape work; the input is an ARIA combobox. No prices (they would ignore the AED/USD switch).
 * Data: GET /wp-json/tjs/v1/search-index — published, visible products and useful categories, cached 12 h in a transient,
 * cleared when a product or category is saved or deleted. Matching runs in the browser (instant; ~100 products).
 * TJS_SEARCH_SUGGEST_LIVE: while false, only admins with ?tjs_suggest=1 see it. Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}
if ( ! defined( 'TJS_SEARCH_SUGGEST_LIVE' ) ) {
	define( 'TJS_SEARCH_SUGGEST_LIVE', true );
}

if ( ! function_exists( 'tjs_search_index_build' ) ) {
	function tjs_search_index_build() {
		$skip  = array( 'uncategorized', 'new-arrivals', 'gold', 'kt-gold', 'diamonds', 'womens-collection', 'diamond-shapes', 'diamond-origin', 'promos', 'bundles' );
		$types = array( 'rings', 'earrings', 'pendants', 'necklaces', 'bracelets', 'brooches', 'combos', 'mens-collection' );
		$cats  = array();
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $t ) {
			if ( in_array( $t->slug, $skip, true ) ) {
				continue;
			}
			$link = get_term_link( $t );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$cats[] = array( 'n' => html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ), 'u' => $link, 'c' => (int) $t->count, 's' => $t->slug );
		}
		$items = array();
		$ids   = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 500, 'return' => 'ids', 'orderby' => 'date', 'order' => 'DESC' ) );
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			$kw   = array();
			$type = '';
			foreach ( wp_get_post_terms( $id, 'product_cat' ) as $t ) {
				$kw[] = html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' );
				if ( ! $type && in_array( $t->slug, $types, true ) ) {
					$type = html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' );
				}
			}
			foreach ( array( 'pa_gold-purity', 'pa_metal-colour', 'pa_diamond-shape', 'pa_diamond-origin' ) as $tax ) {
				foreach ( wp_get_post_terms( $id, $tax, array( 'fields' => 'names' ) ) as $n ) {
					if ( ! is_wp_error( $n ) ) {
						$kw[] = $n;
					}
				}
			}
			$img     = $p->get_image_id() ? wp_get_attachment_image_url( $p->get_image_id(), 'thumbnail' ) : '';
			$items[] = array(
				'n' => html_entity_decode( $p->get_name(), ENT_QUOTES, 'UTF-8' ),
				'u' => get_permalink( $id ),
				'i' => $img ? $img : '',
				't' => $type,
				'k' => implode( ' ', array_unique( $kw ) ),
			);
		}
		return array( 'v' => 1, 'cats' => $cats, 'items' => $items );
	}
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'tjs/v1', '/search-index', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$data = get_transient( 'tjs_search_index_v1' );
			if ( ! is_array( $data ) ) {
				$data = tjs_search_index_build();
				set_transient( 'tjs_search_index_v1', $data, 12 * HOUR_IN_SECONDS );
			}
			$res = new WP_REST_Response( $data );
			$res->header( 'Cache-Control', 'public, max-age=1800' );
			return $res;
		},
	) );
} );

$tjs_search_index_flush = function () {
	delete_transient( 'tjs_search_index_v1' );
};
add_action( 'save_post_product', $tjs_search_index_flush );
add_action( 'deleted_post', $tjs_search_index_flush );
add_action( 'edited_product_cat', $tjs_search_index_flush );
add_action( 'created_product_cat', $tjs_search_index_flush );
add_action( 'delete_product_cat', $tjs_search_index_flush );

add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	$on = TJS_SEARCH_SUGGEST_LIVE || ( isset( $_GET['tjs_suggest'] ) && current_user_can( 'manage_options' ) );
	if ( ! $on ) {
		return;
	}
	?>
<style id="tjs-search-suggest-css">
#tjs-product-search-overlay .tjs-suggest{margin-top:14px;max-height:max(180px,min(calc(100vh - 400px),480px));overflow:auto;text-align:left}
#tjs-product-search-overlay .tjs-suggest[hidden]{display:none}
#tjs-product-search-overlay .tjs-sg-h{margin:12px 0 6px;font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#7A5A1C}
#tjs-product-search-overlay .tjs-sg-chips{display:flex;flex-wrap:wrap;gap:8px}
#tjs-product-search-overlay .tjs-sg-chip{display:inline-flex;align-items:center;gap:6px;min-height:40px;padding:8px 14px;border:1px solid #DCE6E2;border-radius:999px;background:#fff;color:#173B38;font-size:14px;font-weight:500;text-decoration:none}
#tjs-product-search-overlay .tjs-sg-chip small{color:#45605B;font-size:12px}
#tjs-product-search-overlay .tjs-sg-list{list-style:none;margin:0;padding:0}
#tjs-product-search-overlay .tjs-sg-item{display:flex;align-items:center;gap:12px;padding:8px;border-radius:12px;color:#173B38;text-decoration:none}
#tjs-product-search-overlay .tjs-sg-item img,#tjs-product-search-overlay .tjs-sg-ph{width:52px;height:52px;flex:0 0 52px;border-radius:10px;object-fit:cover;background:#F4EEE2}
#tjs-product-search-overlay .tjs-sg-item span{display:flex;flex-direction:column;gap:2px;min-width:0}
#tjs-product-search-overlay .tjs-sg-item b{font-size:15px;font-weight:500;line-height:1.35}
#tjs-product-search-overlay .tjs-sg-item i{font-style:normal;font-size:12px;color:#45605B}
#tjs-product-search-overlay .tjs-sg-item mark{background:transparent;color:#173B38;font-weight:700}
#tjs-product-search-overlay [aria-selected="true"],#tjs-product-search-overlay .tjs-sg-item:hover,#tjs-product-search-overlay .tjs-sg-chip:hover{background:#F5FBF9;border-color:#0b665a}
#tjs-product-search-overlay .tjs-sg-all{display:flex;justify-content:center;align-items:center;width:100%;min-height:44px;margin-top:10px;border:1px solid #0b665a;border-radius:999px;background:#fff;color:#0b665a;font-size:13px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;cursor:pointer}
#tjs-product-search-overlay .tjs-sg-none{margin:8px 0 0;color:#45605B;font-size:14px}
@media (max-width:767px){#tjs-product-search-overlay .tjs-suggest{max-height:calc(100vh - 430px)}}
body.tjs-search-open #ea11y-root{visibility:hidden!important}
</style>
<script id="tjs-search-suggest-js">(function(){
var API=<?php echo wp_json_encode( esc_url_raw( rest_url( 'tjs/v1/search-index' ) ) ); ?>;
var QUICK=['rings','engagement-rings','earrings','lab-grown-diamonds','18k-gold'];
var data=null,loading=null,active=-1,opts=[];
function norm(s){return (s||'').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/jewelry/g,'jewellery').replace(/colour/g,'color');}
var STOP=/^(jewellery|jewelery|jewel|the|and|for|with|in|of|an|on|my|women|womens|woman|ladies|lady|shop|buy)$/;
function sing(t){t=t.replace(/^(9|10|14|18|21|22|24)(kt|ct|karat|carat)$/,'$1k');if(t==='him'||t==='man'||t==='mens')return 'men';if(t==='earing'||t==='earings')return 'earring';return (t.length>3&&/s$/.test(t)&&!/ss$/.test(t))?t.slice(0,-1):t;}
function wordAt(t){return new RegExp('(^|[^a-z0-9])'+reEsc(t));}
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function load(){if(data)return Promise.resolve(data);if(loading)return loading;loading=fetch(API,{credentials:'omit'}).then(function(r){return r.json();}).then(function(d){d.items.forEach(function(it){it._n=norm(it.n);it._k=norm(it.k+' '+it.t);});d.cats.forEach(function(c){c._n=norm(c.n);});data=d;return d;}).catch(function(){loading=null;return null;});return loading;}
function reEsc(t){return t.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');}
function hl(name,toks){var out=esc(name);toks.forEach(function(t){if(t.length<2)return;out=out.replace(new RegExp('('+reEsc(esc(t))+')','ig'),'<mark>$1</mark>');});return out;}
function score(it,toks){var s=0;for(var i=0;i<toks.length;i++){var t=toks[i],w=wordAt(t);if(w.test(it._n)){s+=new RegExp('(^|[^a-z0-9])'+reEsc(t)+'s?($|[^a-z0-9])').test(it._n)?6:4;continue;}if(w.test(it._k)){s+=1;continue;}return 0;}return s;}
function setup(){
var input=document.getElementById('tjs-product-search-input');if(!input||input.dataset.tjsSuggest)return;input.dataset.tjsSuggest='1';
var form=input.form,card=input.closest('.tjs-search-card');
var box=document.createElement('div');box.className='tjs-suggest';box.id='tjs-suggest-list';box.setAttribute('role','listbox');box.setAttribute('aria-label','Search suggestions');box.hidden=true;card.appendChild(box);
input.setAttribute('role','combobox');input.setAttribute('aria-autocomplete','list');input.setAttribute('aria-controls','tjs-suggest-list');input.setAttribute('aria-expanded','false');
function show(html){box.innerHTML=html;box.hidden=!html;input.setAttribute('aria-expanded',html?'true':'false');opts=[].slice.call(box.querySelectorAll('[role=option]'));active=-1;input.removeAttribute('aria-activedescendant');}
function chip(c){return '<a class="tjs-sg-chip" role="option" id="tjs-sg-c-'+esc(c.s)+'" href="'+esc(c.u)+'">'+esc(c.n)+' <small>'+c.c+'</small></a>';}
function render(){var q=norm(input.value).trim();if(!data){return;}
if(!q){var quick=QUICK.map(function(s){return data.cats.filter(function(c){return c.s===s;})[0];}).filter(Boolean);show(quick.length?'<p class="tjs-sg-h">Popular</p><div class="tjs-sg-chips">'+quick.map(chip).join('')+'</div>':'');return;}
var toks=q.split(/[^a-z0-9.]+/).filter(Boolean).map(sing).filter(function(t){return !STOP.test(t);});
var cats=!toks.length?QUICK.map(function(s){return data.cats.filter(function(c){return c.s===s;})[0];}).filter(Boolean):data.cats.filter(function(c){return toks.every(function(t){return wordAt(t).test(c._n);});}).sort(function(a,b){return b.c-a.c;}).slice(0,4);
var items=!toks.length?data.items.map(function(it){return [1,it];}):data.items.map(function(it){return [score(it,toks),it];}).filter(function(x){return x[0]>0;}).sort(function(a,b){return b[0]-a[0]||a[1].n.localeCompare(b[1].n);});
var total=items.length;items=items.slice(0,6);
var html='';
if(cats.length)html+='<p class="tjs-sg-h">Categories</p><div class="tjs-sg-chips">'+cats.map(chip).join('')+'</div>';
if(items.length)html+='<p class="tjs-sg-h">Pieces</p><ul class="tjs-sg-list">'+items.map(function(x,i){var it=x[1];return '<li><a class="tjs-sg-item" role="option" id="tjs-sg-i-'+i+'" href="'+esc(it.u)+'">'+(it.i?'<img src="'+esc(it.i)+'" alt="" width="52" height="52" loading="lazy">':'<em class="tjs-sg-ph"></em>')+'<span><b>'+hl(it.n,toks)+'</b>'+(it.t?'<i>'+esc(it.t)+'</i>':'')+'</span></a></li>';}).join('')+'</ul>';
if(!cats.length&&!items.length)html+='<p class="tjs-sg-none">No exact matches. Try “ring”, “18K” or “pear”, or search anyway.</p>';
html+='<button type="button" class="tjs-sg-all" role="option" id="tjs-sg-all">'+(total?'See all '+total+' result'+(total>1?'s':'')+' for “'+esc(input.value.trim())+'”':'Search for “'+esc(input.value.trim())+'”')+'</button>';
show(html);}
var t;input.addEventListener('input',function(){clearTimeout(t);t=setTimeout(function(){load().then(render);},90);});
input.addEventListener('focus',function(){load().then(render);});
box.addEventListener('click',function(e){if(e.target.closest('.tjs-sg-all')){e.preventDefault();if(input.value.trim())form.requestSubmit?form.requestSubmit():form.submit();}});
input.addEventListener('keydown',function(e){if(box.hidden||!opts.length)return;
if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();if(active>-1)opts[active].setAttribute('aria-selected','false');active=e.key==='ArrowDown'?(active+1)%opts.length:(active<=0?opts.length-1:active-1);opts[active].setAttribute('aria-selected','true');input.setAttribute('aria-activedescendant',opts[active].id);opts[active].scrollIntoView({block:'nearest'});}
else if(e.key==='Enter'&&active>-1){e.preventDefault();opts[active].click();}});
}
function init(){setup();if(!document.getElementById('tjs-product-search-input')){var mo=new MutationObserver(function(){if(document.getElementById('tjs-product-search-input')){setup();mo.disconnect();}});mo.observe(document.body,{childList:true});}
document.addEventListener('click',function(e){if(e.target.closest('#masthead .rt-search,.tjs-mobile-search-button'))load();},true);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script>
	<?php
}, 200 );
