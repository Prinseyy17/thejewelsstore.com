/**
 * TJS Photo grid, 2026-12-24 (owner, with a Blue Nile product page: "can we have something like this?").
 * Product pages on computers (1280px and wider): pieces with two or more photos show them side by side, two in a row, instead of one
 * photo with small ones beside it. It is the same gallery laid out as a grid, so click to enlarge (6529) and the gold colour picker (5635)
 * work as before; the photo of the chosen gold colour moves to the front. An odd number of photos ends with a live video tile.
 * Pieces with one photo, tablets and phones are unchanged. Undo: deactivate.
 */
if ( ! function_exists( 'tjs_grid_n' ) ) {
	function tjs_grid_n() {
		if ( ! function_exists( 'is_product' ) || ! is_product() || isset( $_GET['tjs_nogrid'] ) ) {
			return 0;
		}
		$p = wc_get_product( get_queried_object_id() );
		return $p ? count( array_unique( array_filter( array_merge( array( (int) $p->get_image_id() ), array_map( 'intval', $p->get_gallery_image_ids() ) ) ) ) ) : 0;
	}
	add_filter( 'body_class', function ( $c ) {
		if ( tjs_grid_n() > 1 ) {
			$c[] = 'tjs-pg';
			if ( 2 === tjs_grid_n() ) {
				$c[] = 'tjs-pg2';
			}
			$p = wc_get_product( get_queried_object_id() );
			foreach ( array_merge( array( (int) $p->get_image_id() ), array_map( 'intval', $p->get_gallery_image_ids() ) ) as $i ) {
				$m = $i ? wp_get_attachment_metadata( $i ) : 0;
				if ( ! empty( $m['width'] ) && ! empty( $m['height'] ) && $m['height'] > 1.1 * $m['width'] ) {
					$c[] = 'tjs-pgt'; /* a tall photo: 4:5 tiles, so nothing is cut off at the top */
					break;
				}
			}
		}
		return $c;
	} );
	add_action( 'wp_head', function () {
		if ( tjs_grid_n() < 2 ) {
			return;
		}
		echo '<style id="tjs-photo-grid">' . <<<'TJSCSS'
.tjs-pg-live{display:none}
body.tjs-pgt{--tjspr:1.25}
@media (min-width:1280px){
html body.single-product.tjs-pg .elementor-434 .elementor-element.elementor-element-11c5887{width:57%!important;flex:0 0 57%!important}
html body.single-product.tjs-pg .elementor-434 .elementor-element.elementor-element-5d184aa{width:43%!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-thumbnail-wrapper,html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .rtwpvg-slider-prev-arrow,html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .rtwpvg-slider-next-arrow,html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper [class*="swiper-button"],html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-pagination{display:none!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper{flex:1 1 100%;width:100%!important;max-width:100%!important;border-radius:0;overflow:visible!important;container-type:inline-size}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .rtwpvg-slider{overflow:visible!important;width:100%!important;height:auto!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-wrapper{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:100%!important;height:auto!important;transform:none!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-slide{width:auto!important;height:auto!important;margin:0!important;left:auto!important;opacity:1!important;visibility:visible!important;pointer-events:auto!important;transform:none!important;aspect-ratio:1/var(--tjspr,1);border-radius:16px;overflow:hidden}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-slide-active{order:-1}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-slide .rtwpvg-single-image-container{display:block!important;width:100%!important;height:100%!important;aspect-ratio:auto!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-slider-wrapper .swiper-slide img.rtwpvg-post-image.rtwpvg-post-image{width:100%!important;height:100%!important;max-height:none!important;object-fit:cover!important}
html body.single-product.tjs-pg .tjs-zhint{display:none!important}
html body.single-product.tjs-pg .tjs-shp{bottom:auto!important;top:calc((100cqw - 12px) / 2 * var(--tjspr,1) - 12px)!important;transform:translateY(-100%);max-width:calc(50cqw - 40px)!important}
html body.single-product.tjs-pg2 .elementor-434 .elementor-element-11c5887>.elementor-widget-wrap{position:sticky;top:96px;align-self:flex-start}
html body.single-product .tjs-pg-live{display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;gap:8px;aspect-ratio:1/var(--tjspr,1);box-sizing:border-box;padding:28px;border-radius:16px;background:linear-gradient(155deg,#0D6F63,#043B35);color:#FFFDF8!important;text-decoration:none!important}
html body.single-product .tjs-pg-live b{font:600 26px/1.2 "Philosopher","Playfair Display",serif;color:#FFFDF8}
html body.single-product .tjs-pg-live span{font:500 15px/1.5 "DM Sans",sans-serif;color:#E5F0EC}
html body.single-product .tjs-pg-live i{margin-top:8px;padding:12px 20px;border-radius:999px;background:#F2C94C;color:#173B38;font:700 14px/1.2 "DM Sans",sans-serif}
html body.single-product .tjs-pg-live:hover i{background:#FFDC73}
html body.single-product .tjs-pg-live:focus-visible{outline:3px solid #B8873C;outline-offset:3px}
}
@media (max-width:767px){
/* 31 Dec 2026 (owner): phones get one photo to swipe, with dots; no thumbnails or arrows */
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-thumbnail-wrapper,html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-prev-arrow,html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-next-arrow{display:none!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container.rtwpvg-container{display:block!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper.rtwpvg-slider-wrapper{width:100%!important;max-width:100%!important;margin:0!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper .swiper-slide.swiper-slide,html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper .swiper-slide .rtwpvg-single-image-container{aspect-ratio:4/5!important;height:auto!important}
html body.single-product.tjs-pg .elementor-434 .rtwpvg-container .rtwpvg-slider-wrapper .rtwpvg-gallery-image .rtwpvg-single-image-container img.rtwpvg-post-image.rtwpvg-post-image{display:block;width:100%!important;height:100%!important;max-height:none!important;object-fit:contain!important}
.tjs-dots{display:flex;align-items:center;justify-content:center;gap:8px;padding:12px 0 10px}
.tjs-dots i{width:8px;height:8px;border-radius:99px;background:#C9D8D8;transition:width .2s,background .2s}.tjs-dots i.on{width:24px;background:#6FCFC7}
.tjs-dots b{margin-left:6px;font:600 13px/1 Philosopher,Georgia,serif;color:#10353F}
}
@media (min-width:768px){.tjs-dots{display:none}}
TJSCSS
		. '</style><script>(function(){function draw(s,w){var n=s.slides.length,a=s.activeIndex,h="",i;for(i=0;i<n;i++)h+="<i"+(i===a?" class=on":"")+"></i>";w.innerHTML=h+"<b>"+(a+1)+" of "+n+"</b>";w.style.display=n<2?"none":"";}
function go(){var e=document.querySelector(".single-product .rtwpvg-slider"),s=e&&e.swiper,c=e&&e.closest(".rtwpvg-container"),w;if(!s||!c||s.destroyed)return;w=c.querySelector(".tjs-dots");if(!w){w=document.createElement("div");w.className="tjs-dots";c.appendChild(w);}if(e._tjsD!==s){e._tjsD=s;["slideChange","slidesLengthChange","update"].forEach(function(k){s.on(k,function(){draw(s,w);});});}draw(s,w);}
document.addEventListener("DOMContentLoaded",function(){var k=0,t=setInterval(function(){go();if(++k>24)clearInterval(t);},400);document.addEventListener("change",function(){[300,1200].forEach(function(x){setTimeout(go,x);});});});})();</script>';
	}, 100020 );
	add_action( 'wp_footer', function () {
		$n = tjs_grid_n();
		if ( $n < 3 || 0 === $n % 2 ) {
			return;
		}
		$p = wc_get_product( get_queried_object_id() );
		$t = 'Hello, I would like to see a live video of: ' . html_entity_decode( wp_strip_all_tags( $p->get_name() ), ENT_QUOTES ) . ' (' . $p->get_sku() . ')';
		echo '<script id="tjs-photo-grid-live">(function(u){function go(){var w=document.querySelector(".rtwpvg-slider .swiper-wrapper");if(!w||w.querySelector(".tjs-pg-live"))return;var o=document.querySelector("a[href*=\"wa.me/\"]");if(!o)return;var a=document.createElement("a");a.className="tjs-pg-live";a.href=o.href.split("?")[0]+"?text="+encodeURIComponent(u);a.target="_blank";a.rel="noopener";a.innerHTML="<b>See it sparkle</b><span>We can show you this piece on a live video call.</span><i>Ask for a live video</i>";w.appendChild(a);}go();document.addEventListener("DOMContentLoaded",go);[600,2000].forEach(function(t){setTimeout(go,t);});})(' . wp_json_encode( $t ) . ');</script>';
	}, 100020 );
}
