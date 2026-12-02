add_action('wp_footer', function () {
    if (!is_front_page() || !class_exists('WooCommerce')) {
        return;
    }

    $hero_query = new WP_Query(array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'tax_query'      => array(array(
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => array('hero-featured'),
        )),
    ));

    $hero_products = array();
    while ($hero_query->have_posts()) {
        $hero_query->the_post();
        $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
        if ($image) {
            $hero_products[] = array(
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'image' => $image,
            );
        }
    }
    wp_reset_postdata();

    if (count($hero_products) < 3) {
        return;
    }
    ?>
    <style id="tjs-live-product-hero-css">
      .tjs-live-hero-card .rt-image-layout,
      .tjs-live-hero-card .rt-image{overflow:hidden!important;border-radius:26px!important;background:radial-gradient(circle at 82% 18%,rgba(231,212,174,.34),transparent 45%),linear-gradient(145deg,#fffaf2 0%,#f4eee3 100%)!important;box-shadow:0 22px 55px rgba(4,59,53,.15)!important}
      .tjs-live-hero-link{position:relative;display:block;width:100%;overflow:hidden;border-radius:inherit;isolation:isolate}
      .elementor-element-bfcf510 .tjs-live-hero-link{aspect-ratio:1/1}
      .elementor-element-b2318d4 .tjs-live-hero-link{aspect-ratio:1.10/1}
      .elementor-element-1a1cae3 .tjs-live-hero-link{aspect-ratio:1.47/1}
      .tjs-live-hero-link img{position:absolute!important;inset:0!important;width:100%!important;height:100%!important;max-width:none!important;object-fit:contain!important;padding:5%!important;background:transparent!important;opacity:1!important;visibility:visible!important;transition:transform .55s cubic-bezier(.2,.7,.2,1),filter .35s ease!important}
      .tjs-live-hero-link:after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(180deg,transparent 55%,rgba(3,47,43,.5) 100%);opacity:.75;transition:opacity .35s ease}
      .tjs-live-hero-label{position:absolute;left:16px;right:16px;bottom:14px;z-index:2;color:#fff9f0;text-align:left;text-shadow:0 1px 14px rgba(3,47,43,.42)}
      .tjs-live-hero-label small{display:block;margin-bottom:4px;color:#e7d4ae;font:700 10px/1.2 Manrope,sans-serif;letter-spacing:.16em;text-transform:uppercase}
      .tjs-live-hero-label strong{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2;font:600 15px/1.18 Philosopher,serif}
      .elementor-element-b2318d4 .tjs-live-hero-label strong,.elementor-element-1a1cae3 .tjs-live-hero-label strong{font-size:12px}
      .tjs-live-hero-link:hover img,.tjs-live-hero-link:focus-visible img{transform:scale(1.045);filter:saturate(1.04) contrast(1.02)}
      .tjs-live-hero-link:hover:after,.tjs-live-hero-link:focus-visible:after{opacity:.95}
      .tjs-live-hero-link:focus-visible{outline:3px solid #e7d4ae;outline-offset:4px}
      @media(max-width:767px){.tjs-live-hero-card .rt-image-layout,.tjs-live-hero-card .rt-image{border-radius:18px!important}.tjs-live-hero-label{left:11px;right:11px;bottom:10px}.tjs-live-hero-label small{font-size:8px}.tjs-live-hero-label strong{font-size:11px!important}}
      @media(prefers-reduced-motion:reduce){.tjs-live-hero-link img{transition:none!important}.tjs-live-hero-link:hover img{transform:none!important}}
    </style>
    <script id="tjs-live-product-hero-js">
      (function(){
        var products = <?php echo wp_json_encode($hero_products, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
        var selectors = ['.elementor-element-bfcf510','.elementor-element-b2318d4','.elementor-element-1a1cae3'];
        function applyProductHero(){
          selectors.forEach(function(selector,index){
            var widget=document.querySelector(selector);
            var product=products[index];
            var img=widget && widget.querySelector('img');
            if(!widget || !product || !img) return;
            widget.classList.add('tjs-live-hero-card');
            var link=img.closest('.tjs-live-hero-link');
            if(!link){
              link=document.createElement('a');
              link.className='tjs-live-hero-link';
              img.parentNode.insertBefore(link,img);
              link.appendChild(img);
            }
            link.href=product.url;
            link.setAttribute('aria-label','View '+product.title);
            img.src=product.image;
            img.setAttribute('data-src',product.image);
            img.removeAttribute('srcset');
            img.removeAttribute('sizes');
            img.alt=product.title;
            img.loading=index===0?'eager':'lazy';
            var label=link.querySelector('.tjs-live-hero-label');
            if(!label){
              label=document.createElement('span');
              label.className='tjs-live-hero-label';
              link.appendChild(label);
            }
            label.innerHTML='<small>Featured piece</small><strong></strong>';
            label.querySelector('strong').textContent=product.title;
          });
        }
        if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',applyProductHero);
        else applyProductHero();
        window.addEventListener('load',applyProductHero,{once:true});
        setTimeout(applyProductHero,1200);
      })();
    </script>
    <?php
});