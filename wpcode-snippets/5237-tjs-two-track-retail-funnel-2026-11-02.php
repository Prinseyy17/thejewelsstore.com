/**
 * The Jewels Store — two-track retail funnel.
 *
 * Staged as a separate WPCode PHP snippet so it can be enabled or rolled back
 * without touching the existing site-repair snippet.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tjs_retail_product_max_price( $product ) {
    if ( ! $product instanceof WC_Product ) {
        return 0.0;
    }
    if ( $product->is_type( 'variable' ) ) {
        return (float) $product->get_variation_price( 'max', false );
    }
    if ( $product->is_type( 'grouped' ) ) {
        $prices = array_map( function ( $child_id ) {
            return tjs_retail_product_max_price( wc_get_product( $child_id ) );
        }, $product->get_children() );
        return empty( $prices ) ? 0.0 : max( $prices );
    }
    return is_numeric( $product->get_price() ) ? (float) $product->get_price() : 0.0;
}

function tjs_retail_track_for_product( $product ) {
    if ( ! $product instanceof WC_Product ) {
        return '';
    }

    $raw_price = $product->get_price();
    $price     = tjs_retail_product_max_price( $product );

    if ( '' !== $raw_price && $price > 0 && $price <= 1500 && $product->is_in_stock() ) {
        return 'instant';
    }

    return 'concierge';
}

add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'tjs_track';
    return $vars;
} );

/* Filter the main WooCommerce product query without changing product data. */
add_filter( 'woocommerce_product_query_meta_query', function ( $meta_query ) {
    if ( is_admin() || empty( $_GET['tjs_track'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return $meta_query;
    }

    $track = sanitize_key( wp_unslash( $_GET['tjs_track'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

    if ( 'instant' === $track ) {
        $meta_query[] = array(
            'key'     => '_price',
            'value'   => array( 0.01, 1500 ),
            'compare' => 'BETWEEN',
            'type'    => 'DECIMAL(12,2)',
        );
        $meta_query[] = array(
            'key'     => '_stock_status',
            'value'   => 'instock',
            'compare' => '=',
        );
    } elseif ( 'concierge' === $track ) {
        $meta_query[] = array(
            'relation' => 'OR',
            array( 'key' => '_price', 'compare' => 'NOT EXISTS' ),
            array( 'key' => '_price', 'value' => '', 'compare' => '=' ),
            array( 'key' => '_price', 'value' => 0, 'compare' => '<=', 'type' => 'DECIMAL(12,2)' ),
            array( 'key' => '_price', 'value' => 1500, 'compare' => '>', 'type' => 'DECIMAL(12,2)' ),
        );
    }

    return $meta_query;
}, 30 );

/* Give each shop track an explicit retail heading and a way to switch paths. */
add_action( 'woocommerce_before_shop_loop', function () {
    if ( ! is_shop() || empty( $_GET['tjs_track'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return;
    }

    $track = sanitize_key( wp_unslash( $_GET['tjs_track'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( ! in_array( $track, array( 'instant', 'concierge' ), true ) ) {
        return;
    }

    $instant_url   = add_query_arg( array( 'tjs_track' => 'instant', 'orderby' => 'price' ), wc_get_page_permalink( 'shop' ) );
    $concierge_url = add_query_arg( 'tjs_track', 'concierge', wc_get_page_permalink( 'shop' ) );
    $is_instant    = 'instant' === $track;

    printf(
        '<section class="tjs-track-heading" aria-labelledby="tjs-track-title"><p>%1$s</p><h1 id="tjs-track-title">%2$s</h1><div>%3$s</div><nav aria-label="Choose shopping experience"><a class="%4$s" href="%5$s">Buy online</a><a class="%6$s" href="%7$s">Price on request</a></nav></section>',
        esc_html( $is_instant ? 'FIXED-PRICE FINE JEWELLERY' : 'HIGH JEWELLERY & CUSTOM SERVICE' ),
        esc_html( $is_instant ? 'Instant checkout collection' : 'VIP jewellery concierge' ),
        esc_html( $is_instant ? 'In-stock pieces priced up to AED 1,500, ready for secure online checkout.' : 'High-value and made-to-order pieces with personal quotation, WhatsApp guidance and a live video option.' ),
        $is_instant ? 'is-active' : '',
        esc_url( $instant_url ),
        $is_instant ? '' : 'is-active',
        esc_url( $concierge_url )
    );
}, 3 );

add_filter( 'body_class', function ( $classes ) {
    if ( is_product() ) {
        $product = wc_get_product( get_queried_object_id() );
        $track   = tjs_retail_track_for_product( $product );
        if ( $track ) {
            $classes[] = 'tjs-retail-' . $track;
        }
    }
    return $classes;
}, 80 );

/* Reduce checkout friction for retail buyers without removing payment choices. */
add_filter( 'woocommerce_ship_to_different_address_checked', function () {
    return false;
}, 99 );

add_filter( 'woocommerce_default_gateway', function ( $gateway ) {
    if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
        return $gateway;
    }
    $available = WC()->payment_gateways()->get_available_payment_gateways();
    return isset( $available['paytabs_all'] ) ? 'paytabs_all' : $gateway;
}, 99 );

add_action( 'woocommerce_review_order_before_payment', function () {
    if ( function_exists( 'tjs_co2_on' ) && tjs_co2_on() ) { return; } /* 10 Dec: snippet 5689 shows this */
    ?>
    <section class="tjs-checkout-assurance" aria-label="Secure checkout information">
      <strong>Secure checkout</strong>
      <span>Pay online by card, choose Tabby when available, or use bank transfer. Your order is only submitted after you review it and press Place Order.</span>
      <span class="tjs-checkout-returns">All sales are final. After payment, we do not offer refunds. We can repair or re-purpose your piece. If a piece arrives faulty, your rights under UAE law still apply.</span>
    </section>
    <?php
}, 5 );

/* Replace the dead-end quotation label with a clear service promise. */
add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
    if ( $product instanceof WC_Product && $product->is_type( 'grouped' ) ) {
        $child_prices = array();
        foreach ( $product->get_children() as $child_id ) {
            $child = wc_get_product( $child_id );
            if ( $child instanceof WC_Product && '' !== $child->get_price() && (float) $child->get_price() > 0 ) {
                $child_prices[] = (float) $child->get_price();
            }
        }
        if ( $child_prices ) {
            $minimum = min( $child_prices );
            $maximum = max( $child_prices );
            $range   = $minimum === $maximum ? wc_price( $minimum ) : wc_price( $minimum ) . ' – ' . wc_price( $maximum );
            return '<span class="tjs-retail-quote-price">Individual pieces: ' . wp_kses_post( $range ) . '</span><small class="tjs-retail-quote-note">Choose each included piece below.</small>';
        }
    }
    if ( 'concierge' === tjs_retail_track_for_product( $product ) && ( '' === $product->get_price() || (float) $product->get_price() <= 0 ) ) {
        return '<span class="tjs-retail-quote-price">Price on request</span><small class="tjs-retail-quote-note">Personal quotation &amp; live video</small>';
    }
    return $html;
}, PHP_INT_MAX, 2 );

/* Keep recommendations inside the shopper's selected buying journey. */
add_filter( 'woocommerce_related_products', function ( $related, $product_id, $args ) {
    $current = wc_get_product( $product_id );
    $track   = tjs_retail_track_for_product( $current );
    if ( ! $track ) {
        return $related;
    }

    $limit = ! empty( $args['posts_per_page'] ) ? absint( $args['posts_per_page'] ) : 8;
    $terms = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
    $meta  = array();

    if ( 'instant' === $track ) {
        $meta = array(
            array( 'key' => '_price', 'value' => array( 0.01, 1500 ), 'compare' => 'BETWEEN', 'type' => 'DECIMAL(12,2)' ),
            array( 'key' => '_stock_status', 'value' => 'instock', 'compare' => '=' ),
        );
    } else {
        $meta = array(
            'relation' => 'OR',
            array( 'key' => '_price', 'compare' => 'NOT EXISTS' ),
            array( 'key' => '_price', 'value' => '', 'compare' => '=' ),
            array( 'key' => '_price', 'value' => 0, 'compare' => '<=', 'type' => 'DECIMAL(12,2)' ),
            array( 'key' => '_price', 'value' => 1500, 'compare' => '>', 'type' => 'DECIMAL(12,2)' ),
        );
    }

    $matched = get_posts( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'fields'         => 'ids',
        'post__not_in'   => array( $product_id ),
        'orderby'        => 'date',
        'order'          => 'DESC',
        'tax_query'      => empty( $terms ) || is_wp_error( $terms ) ? array() : array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $terms ) ),
        'meta_query'     => $meta,
    ) );

    $same_track = array_filter( $related, function ( $id ) use ( $track ) {
        return $track === tjs_retail_track_for_product( wc_get_product( $id ) );
    } );

    return array_slice( array_values( array_unique( array_merge( $matched, $same_track ) ) ), 0, $limit );
}, 90, 3 );

add_action( 'wp_head', function () {
    if ( is_admin() ) { return; }
    ?>
    <style id="tjs-two-track-retail-css">
    .tjs-two-track{width:min(1180px,calc(100% - 40px));margin:54px auto;padding:42px;border:1px solid rgba(5,100,91,.16);background:linear-gradient(135deg,#fffaf0 0%,#f2faf8 100%)}
    .tjs-two-track__intro{max-width:760px;margin:0 auto 28px;text-align:center}.tjs-two-track__intro>p,.tjs-track-heading>p{margin:0 0 8px;color:#a87322;font-size:12px;font-weight:800;letter-spacing:.16em}.tjs-two-track h2,.tjs-track-heading h1{margin:0;color:#064f49;font-family:inherit;font-size:clamp(32px,4vw,52px);line-height:1.08}.tjs-two-track__intro>div,.tjs-track-heading>div{margin:14px auto 0;color:#536965;line-height:1.7}
    .tjs-two-track__grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.tjs-two-track__card{padding:30px;border:1px solid rgba(5,100,91,.15);background:#fff}.tjs-two-track__card:last-child{color:#fff;background:#075e57}.tjs-two-track__card span{color:#b27d22;font-size:12px;font-weight:800;letter-spacing:.14em}.tjs-two-track__card:last-child span{color:#f5c84b}.tjs-two-track__card h3{margin:9px 0;color:#064f49;font-size:28px}.tjs-two-track__card:last-child h3,.tjs-two-track__card:last-child p{color:#fff!important}.tjs-two-track__card p{min-height:52px;margin:0 0 22px;line-height:1.65}.tjs-two-track__card a,.tjs-track-heading nav a{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:11px 20px;border:1px solid #07685f;background:#07685f;color:#fff!important;font-weight:800;text-decoration:none}.tjs-two-track__card:last-child a{border-color:#f5c84b;background:#f5c84b;color:#173c38!important}
    .tjs-track-heading{grid-column:1/-1;width:100%;margin:0 0 28px;padding:30px;border-left:4px solid #c49a39;background:#f8f5ec}.tjs-track-heading nav{display:flex;flex-wrap:wrap;gap:9px;margin-top:20px}.tjs-track-heading nav a{border-radius:999px;background:transparent;color:#07685f!important}.tjs-track-heading nav a.is-active{background:#07685f;color:#fff!important}
    .tjs-track-collection{width:min(1240px,calc(100% - 40px));margin:42px auto 70px}.tjs-track-collection__header{display:grid;grid-template-columns:1fr auto;gap:24px;align-items:end;margin-bottom:28px;padding:34px;border:1px solid rgba(5,100,91,.15);border-top:4px solid #c49a39;background:linear-gradient(135deg,#fffaf0,#f1faf8)}.tjs-track-collection__eyebrow{margin:0 0 8px;color:#a87322;font-size:12px;font-weight:800;letter-spacing:.16em}.tjs-track-collection h1{margin:0;color:#064f49;font-size:clamp(34px,5vw,58px);line-height:1.05}.tjs-track-collection__lede{max-width:720px;margin:12px 0 0;color:#536965;font-size:16px;line-height:1.7}.tjs-track-collection__switch{display:flex;gap:8px}.tjs-track-collection__switch a{display:inline-flex;min-height:44px;padding:10px 17px;border:1px solid #07685f;border-radius:999px;align-items:center;color:#07685f!important;font-size:13px;font-weight:800;text-decoration:none}.tjs-track-collection__switch a.is-active{background:#07685f;color:#fff!important}.tjs-track-collection__count{margin:0 0 18px;color:#6b7a77;font-size:13px;font-weight:700}.tjs-track-collection__grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}.tjs-track-product{overflow:hidden;border:1px solid rgba(5,100,91,.13);background:#fff;transition:transform .2s ease,box-shadow .2s ease}.tjs-track-product:hover{transform:translateY(-3px);box-shadow:0 14px 34px rgba(8,73,67,.11)}.tjs-track-product__image{display:block;aspect-ratio:1/1;overflow:hidden;background:#f7f5ef}.tjs-track-product__image img{width:100%;height:100%;object-fit:cover;transition:transform .35s ease}.tjs-track-product:hover .tjs-track-product__image img{transform:scale(1.035)}.tjs-track-product__body{padding:18px}.tjs-track-product__meta{margin:0 0 7px;color:#a87322;font-size:11px;font-weight:800;letter-spacing:.11em;text-transform:uppercase}.tjs-track-product h2{min-height:48px;margin:0 0 12px;color:#143c39;font-size:17px;line-height:1.42}.tjs-track-product h2 a{color:inherit!important;text-decoration:none}.tjs-track-product__price{min-height:44px;color:#07685f;font-size:16px;font-weight:800}.tjs-track-product__price small{display:block;margin-top:4px;color:#7a8885;font-size:11px;letter-spacing:.06em;text-transform:uppercase}.tjs-track-product__cta{display:flex;margin-top:14px;color:#07685f!important;font-size:13px;font-weight:900;text-decoration:none}.tjs-track-pagination ul{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:34px 0 0;padding:0;list-style:none}.tjs-track-pagination a,.tjs-track-pagination span{display:grid;min-width:42px;height:42px;padding:0 10px;border:1px solid #d7e2df;place-items:center;color:#07685f!important;text-decoration:none}.tjs-track-pagination .current{border-color:#07685f;background:#07685f;color:#fff!important}
    .tjs-track-product__actions{display:grid;gap:8px;margin-top:14px}.tjs-track-product__actions .tjs-track-product__cta{min-height:42px;margin:0;padding:9px 12px;align-items:center;justify-content:center;border:1px solid #07685f}.tjs-track-product__buy{display:flex;min-height:44px;padding:10px 12px;align-items:center;justify-content:center;border:1px solid #c89a2b;background:#f2c94c;color:#173c38!important;font-size:12px;font-weight:900;text-decoration:none}.tjs-track-product__price .woocommerce-Price-currencySymbol{display:inline!important;position:static!important;width:auto!important;height:auto!important;margin-left:.3em!important;overflow:visible!important;clip:auto!important;visibility:visible!important;opacity:1!important;color:inherit!important;font-size:.85em!important}.tjs-track-product .rtsb-promotion{display:none!important}#primary-menu .tjs-ready-nav>a,#rt-offcanvas-menu .tjs-ready-nav>a{color:#a87322!important;font-weight:900}#primary-menu .tjs-ready-nav>a::after{content:"";display:block;width:100%;height:2px;margin-top:3px;background:#f2c94c}
    body.page-id-1317 .site-footer .elementor-element-48979ca .elementor-text-editor::before,body.page-id-1317 .site-footer .elementor-element-48979ca p::before{display:none!important;content:none!important}
    .tjs-checkout-assurance{margin:0 0 18px;padding:18px;border:1px solid rgba(5,100,91,.16);border-left:4px solid #c89a2b;background:#f5fbf9}.tjs-checkout-assurance strong{display:block;margin-bottom:5px;color:#075e57;font-size:15px}.tjs-checkout-assurance span{display:block;color:#586c68;font-size:13px;line-height:1.55}body.woocommerce-checkout #payment ul.payment_methods{display:flex!important;flex-direction:column}body.woocommerce-checkout #payment li.payment_method_paytabs_all{order:1}body.woocommerce-checkout #payment li.payment_method_paytabs_tabby{order:2}body.woocommerce-checkout #payment li.payment_method_bacs{order:3}body.woocommerce-checkout .woocommerce-Price-currencySymbol{display:inline!important;position:static!important;width:auto!important;height:auto!important;margin-left:.3em!important;overflow:visible!important;clip:auto!important;visibility:visible!important;opacity:1!important;color:inherit!important;font-size:.85em!important}
    .tjs-retail-quote-price{display:block;color:#07685f;font-weight:800}.tjs-retail-quote-note{display:block;margin-top:5px;color:#6f7d79;font-size:12px;font-weight:600}.products .tjs-retail-quote-note,.rtsb-container .tjs-retail-quote-note{display:none}
    .tjs-retail-value{width:min(1180px,calc(100% - 40px));margin:42px auto;padding:38px;border:1px solid rgba(5,100,91,.16);border-top:4px solid #c49a39;background:linear-gradient(135deg,#fffaf0 0%,#f1faf8 100%)}.tjs-retail-value__eyebrow{margin:0 0 8px;color:#a87322;font-size:12px;font-weight:800;letter-spacing:.16em}.tjs-retail-value h2{max-width:760px;margin:0;color:#064f49;font-size:clamp(30px,4vw,48px);line-height:1.08}.tjs-retail-value__intro{max-width:760px;margin:13px 0 0;color:#536965;line-height:1.7}.tjs-retail-value__grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:26px}.tjs-retail-value__point{padding:22px;border:1px solid rgba(5,100,91,.14);background:#fff}.tjs-retail-value__point b{display:block;margin-bottom:7px;color:#075e57;font-size:15px}.tjs-retail-value__point span{color:#596c68;font-size:13px;line-height:1.6}.tjs-retail-specs{margin-top:20px;padding:22px;background:#075e57;color:#fff}.tjs-retail-specs>p{margin:0 0 12px;color:#f5c84b;font-size:11px;font-weight:800;letter-spacing:.15em}.tjs-retail-specs__list{display:flex;flex-wrap:wrap;gap:8px}.tjs-retail-specs__list span{display:inline-flex;padding:9px 12px;border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.08);color:#fff;font-size:12px;line-height:1.35}.tjs-retail-specs small{display:block;margin-top:12px;color:rgba(255,255,255,.72);font-size:11px}.tjs-retail-value__actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:22px}.tjs-retail-value__actions a{display:inline-flex;min-height:48px;padding:12px 20px;align-items:center;justify-content:center;border:1px solid #07685f;background:#07685f;color:#fff!important;font-size:13px;font-weight:900;text-decoration:none}.tjs-retail-value__actions span{color:#60716e;font-size:12px}
    .tjs-retail-value__actions .tjs-live-video{background:transparent;color:#07685f!important}.tjs-retail-concierge .tjs-retail-value__actions .tjs-live-video{background:#07685f;color:#fff!important}.tjs-retail-value__actions span{flex-basis:100%}.tjs-buy-now--inline{display:none;min-height:52px;margin:10px 0 0;padding:13px 22px;align-items:center;justify-content:center;border:1px solid #c89a2b;background:#f2c94c;color:#173c38!important;font-size:13px;font-weight:900;letter-spacing:.03em;text-decoration:none}.tjs-mobile-conversion{display:none}
    body.single-product .rtsb-product-price p.price span.woocommerce-Price-amount bdi>span.woocommerce-Price-currencySymbol{display:inline-block!important;position:static!important;width:auto!important;height:auto!important;margin-left:.35em!important;overflow:visible!important;clip:auto!important;visibility:visible!important;opacity:1!important;color:inherit!important;font-size:1em!important;line-height:inherit!important}
    body.single-product .rtsb-product-price p.price{display:inline-flex!important;flex-direction:row!important;align-items:baseline!important;gap:.35em!important;direction:ltr!important}
    .single-product .tjs-price-currency{display:inline;color:inherit;font:inherit}
    body.single-product.tjs-retail-instant #tjsProductTrust .tjs-trust-grid>div:last-of-type b::after{content:" · INSTANT CHECKOUT";color:#a87322}
    @media(max-width:980px){.tjs-track-collection__grid{grid-template-columns:repeat(2,minmax(0,1fr))}.tjs-track-collection__header{grid-template-columns:1fr}.tjs-track-collection__switch{flex-wrap:wrap}.tjs-retail-value__grid{grid-template-columns:1fr}}
    @media(max-width:720px){.tjs-two-track{width:calc(100% - 24px);margin:30px auto;padding:25px 16px}.tjs-two-track__grid{grid-template-columns:1fr}.tjs-two-track__card{padding:24px}.tjs-two-track__card p{min-height:0}.tjs-track-heading{padding:24px 18px}.tjs-track-heading nav{flex-direction:column}.tjs-track-heading nav a{width:100%}.tjs-track-collection{width:calc(100% - 24px);margin:24px auto 50px}.tjs-track-collection__header{padding:24px 18px}.tjs-track-collection__switch{flex-direction:column}.tjs-track-collection__switch a{justify-content:center}.tjs-track-collection__grid{grid-template-columns:1fr;gap:14px}.tjs-track-product h2{min-height:0}.tjs-retail-value{width:calc(100% - 24px);margin:26px auto;padding:25px 18px}.tjs-retail-value__point{padding:18px}.tjs-retail-value__actions{align-items:stretch;flex-direction:column}.tjs-retail-value__actions a{width:100%}}
    @media(max-width:720px){.tjs-buy-now--inline{width:100%;margin:10px 0 0}.tjs-mobile-conversion{position:fixed;z-index:99990;right:0;bottom:0;left:0;display:flex;gap:14px;align-items:center;justify-content:space-between;min-height:72px;padding:10px 12px calc(10px + env(safe-area-inset-bottom));border-top:1px solid rgba(5,100,91,.2);background:rgba(255,252,245,.97);box-shadow:0 -8px 30px rgba(5,58,54,.14);backdrop-filter:blur(12px)}.tjs-mobile-conversion__copy{min-width:0}.tjs-mobile-conversion__copy small{display:block;color:#a87322;font-size:9px;font-weight:900;letter-spacing:.13em}.tjs-mobile-conversion__copy strong{display:block;overflow:hidden;margin-top:3px;color:#16443f;font-size:13px;line-height:1.2;text-overflow:ellipsis;white-space:nowrap}.tjs-mobile-conversion>a{display:inline-flex;min-width:132px;min-height:48px;padding:10px 16px;align-items:center;justify-content:center;background:#07685f;color:#fff!important;font-size:12px;font-weight:900;text-decoration:none}.tjs-mobile-conversion--instant>a{background:#f2c94c;color:#173c38!important}body.single-product{padding-bottom:84px!important}body.single-product #tjsWhatsappFloat,body.single-product .tjs-whatsapp-float,body.single-product a[href*="wa.me"][style*="fixed"]{bottom:88px!important}}
    </style>
    <?php
}, 150 );

/*
 * ShopBuilder owns the archive query on this site, so render the two retail
 * tracks with a dedicated, deterministic collection loop. This keeps the
 * track pages accurate without changing the normal shop archive.
 */
add_action( 'wp_footer', function () {
    if ( ! is_shop() || empty( $_GET['tjs_track'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return;
    }

    $track = sanitize_key( wp_unslash( $_GET['tjs_track'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( ! in_array( $track, array( 'instant', 'concierge' ), true ) ) {
        return;
    }

    $page        = ! empty( $_GET['track_page'] ) ? max( 1, absint( $_GET['track_page'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $per_page    = 24;
    $all_products = wc_get_products( array(
        'status'  => 'publish',
        'limit'   => -1,
        'orderby' => 'date',
        'order'   => 'DESC',
        'return'  => 'objects',
    ) );
    $matching = array_values( array_filter( $all_products, function ( $product ) use ( $track ) {
        return $product instanceof WC_Product && $product->is_visible() && $track === tjs_retail_track_for_product( $product );
    } ) );
    if ( 'instant' === $track ) {
        usort( $matching, function ( $a, $b ) {
            $a_price = tjs_retail_product_max_price( $a );
            $b_price = tjs_retail_product_max_price( $b );
            return (float) $a_price <=> (float) $b_price;
        } );
    }
    $collection_total = count( $matching );
    $total_pages      = max( 1, (int) ceil( $collection_total / $per_page ) );
    $page             = min( $page, $total_pages );
    $page_products    = array_slice( $matching, ( $page - 1 ) * $per_page, $per_page );
    $instant_url        = add_query_arg( array( 'tjs_track' => 'instant', 'orderby' => 'price' ), wc_get_page_permalink( 'shop' ) );
    $concierge_url      = add_query_arg( 'tjs_track', 'concierge', wc_get_page_permalink( 'shop' ) );
    $is_instant         = 'instant' === $track;
    ?>
    <main class="tjs-track-collection" id="tjsTrackCollection" hidden>
      <header class="tjs-track-collection__header">
        <div>
          <p class="tjs-track-collection__eyebrow"><?php echo esc_html( $is_instant ? 'FIXED-PRICE FINE JEWELLERY' : 'HIGH JEWELLERY & PERSONAL SERVICE' ); ?></p>
          <h1><?php echo esc_html( $is_instant ? 'Instant checkout collection' : 'VIP jewellery concierge' ); ?></h1>
          <p class="tjs-track-collection__lede"><?php echo esc_html( $is_instant ? 'In-stock pieces up to AED 1,500 with transparent pricing, free UAE delivery and secure online checkout.' : 'High jewellery, statement sets and custom requests supported by personal quotation and a live WhatsApp video option.' ); ?></p>
        </div>
        <nav class="tjs-track-collection__switch" aria-label="Choose shopping experience">
          <a class="<?php echo $is_instant ? 'is-active' : ''; ?>" href="<?php echo esc_url( $instant_url ); ?>">Instant checkout</a>
          <a class="<?php echo $is_instant ? '' : 'is-active'; ?>" href="<?php echo esc_url( $concierge_url ); ?>">Price on request</a>
        </nav>
      </header>
      <p class="tjs-track-collection__count"><?php echo esc_html( sprintf( _n( '%s piece available', '%s pieces available', $collection_total, 'the-jewels-store' ), number_format_i18n( $collection_total ) ) ); ?></p>
      <div class="tjs-track-collection__grid">
        <?php foreach ( $page_products as $product ) :
            $terms = get_the_terms( $product->get_id(), 'product_cat' );
            $category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Fine jewellery';
            // Retail cards show one clear checkout price. WooCurrency can render
            // equal regular/sale values after conversion, so never expose the
            // crossed-out wholesale markup inside the instant collection.
            $price = ( $is_instant && '' !== $product->get_price() )
                ? wc_price( $product->get_price() )
                : $product->get_price_html();
            $can_quick_buy = $is_instant && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
            $needs_options = $is_instant && ! $can_quick_buy && $product->is_type( 'variable' ) && $product->is_purchasable() && $product->is_in_stock();
            $quick_buy_url = $can_quick_buy ? add_query_arg( array( 'add-to-cart' => $product->get_id(), 'quantity' => 1 ), wc_get_checkout_url() ) : '';
            ?>
            <article class="tjs-track-product">
              <a class="tjs-track-product__image" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="View <?php echo esc_attr( $product->get_name() ); ?>"><?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) ); ?></a>
              <div class="tjs-track-product__body">
                <p class="tjs-track-product__meta"><?php echo esc_html( $category ); ?></p>
                <h2><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
                <div class="tjs-track-product__price">
                  <?php if ( $price && (float) $product->get_price() > 0 ) : ?>
                    <?php echo wp_kses_post( $price ); ?>
                    <small><?php echo esc_html( $is_instant ? get_woocommerce_currency() . ' · incl. 5% VAT' : 'Personal quotation available' ); ?></small>
                  <?php else : ?>
                    Price on request<small>Personal quotation &amp; live video</small>
                  <?php endif; ?>
                </div>
                <div class="tjs-track-product__actions">
                  <?php if ( $can_quick_buy ) : ?><a class="tjs-track-product__buy" href="<?php echo esc_url( $quick_buy_url ); ?>">BUY NOW — SECURE CHECKOUT</a><?php endif; ?>
                  <?php if ( $needs_options ) : ?><a class="tjs-track-product__buy" href="<?php echo esc_url( $product->get_permalink() ); ?>">SELECT OPTIONS TO BUY →</a><?php endif; ?>
                  <a class="tjs-track-product__cta" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $is_instant ? 'VIEW DETAILS →' : 'EXPLORE WITH CONCIERGE →' ); ?></a>
                </div>
              </div>
            </article>
        <?php endforeach; ?>
      </div>
      <?php if ( $total_pages > 1 ) : ?>
        <nav class="tjs-track-pagination" aria-label="Collection pages">
          <?php echo wp_kses_post( paginate_links( array(
              'base'      => add_query_arg( 'track_page', '%#%' ),
              'format'    => '',
              'current'   => $page,
              'total'     => $total_pages,
              'type'      => 'list',
              'prev_text' => '←',
              'next_text' => '→',
          ) ) ); ?>
        </nav>
      <?php endif; ?>
    </main>
    <script id="tjs-track-collection-js">
    (function(){
      function mountTrackCollection(){
        var panel=document.getElementById('tjsTrackCollection');if(!panel||panel.dataset.mounted==='1')return;
        var archive=document.querySelector('.rtsb-builder-content');if(!archive)return;
        archive.parentNode.insertBefore(panel,archive);archive.style.display='none';panel.hidden=false;panel.dataset.mounted='1';document.body.classList.add('tjs-track-page');
      }
      mountTrackCollection();document.addEventListener('DOMContentLoaded',mountTrackCollection);window.addEventListener('load',mountTrackCollection);
    })();
    </script>
    <?php
}, 175 );

/* Insert the two-track selector directly after the homepage hero. */
add_action( 'wp_footer', function () {
    if ( ! is_front_page() ) { return; }

    $instant_url   = add_query_arg( array( 'tjs_track' => 'instant', 'orderby' => 'price' ), wc_get_page_permalink( 'shop' ) );
    $concierge_url = add_query_arg( 'tjs_track', 'concierge', wc_get_page_permalink( 'shop' ) );
    ?>
    <section class="tjs-two-track" id="tjsTwoTrack" hidden>
      <div class="tjs-two-track__intro"><p>CHOOSE HOW YOU SHOP</p><h2>Two paths. One trusted jewellery destination.</h2><div>Checkout instantly on clearly priced everyday pieces, or receive personal guidance for high jewellery and custom requests.</div></div>
      <div class="tjs-two-track__grid">
        <article class="tjs-two-track__card"><span>01 · FIXED PRICE</span><h3>Instant Checkout</h3><p>In-stock fine jewellery up to AED 1,500 with transparent pricing and secure online checkout.</p><a href="<?php echo esc_url( $instant_url ); ?>">SHOP FIXED-PRICE PIECES →</a></article>
        <article class="tjs-two-track__card"><span>02 · PERSONAL SERVICE</span><h3>VIP Concierge</h3><p>High jewellery, matching sets and custom requests with a personal quote and live WhatsApp video.</p><a href="<?php echo esc_url( $concierge_url ); ?>">EXPLORE WITH A CONCIERGE →</a></article>
      </div>
    </section>
    <script id="tjs-two-track-retail-js">
    (function(){
      function mountTracks(){
        var panel=document.getElementById('tjsTwoTrack');if(!panel)return;
        var heroTitle=Array.prototype.find.call(document.querySelectorAll('h1'),function(h){return /Jewellery for every version of you/i.test(h.textContent)});
        var hero=heroTitle&&(heroTitle.closest('.e-con.e-parent,section.elementor-section')||heroTitle.closest('section,.e-con,.elementor-section'));
        if(!hero)return;
        var heroActions=Array.prototype.filter.call(hero.querySelectorAll('a'),function(a){return /SHOP WOMEN|SHOP MEN|READY TO SHIP|VIP CONCIERGE/i.test((a.textContent||'').trim())});
        function relabelHeroAction(link,label,url){
          if(!link)return;
          link.href=url;link.removeAttribute('target');link.removeAttribute('rel');
          var textNode=Array.prototype.find.call(link.childNodes,function(node){return node.nodeType===3&&(node.nodeValue||'').trim()});
          if(textNode)textNode.nodeValue=' '+label+' ';else link.insertBefore(document.createTextNode(label+' '),link.firstChild);
        }
        relabelHeroAction(heroActions[0],'READY TO SHIP',<?php echo wp_json_encode( $instant_url ); ?>);
        relabelHeroAction(heroActions[1],'VIP CONCIERGE',<?php echo wp_json_encode( $concierge_url ); ?>);
        if(panel.previousElementSibling!==hero)hero.insertAdjacentElement('afterend',panel);
        panel.hidden=false;panel.dataset.mounted='1';
      }
      mountTracks();document.addEventListener('DOMContentLoaded',mountTracks);window.addEventListener('load',mountTracks);
      [250,900,2200].forEach(function(delay){window.setTimeout(mountTracks,delay)});
    })();
    </script>
    <?php
}, 180 );

/* Put the fixed-price collection directly in the desktop and mobile navigation. */
add_action( 'wp_footer', function () {
    if ( is_admin() ) { return; }
    return; /* 2026-11-19: "READY TO SHIP" header/menu link removed at the owner's request (delete this line to restore). */
    $instant_url = add_query_arg( array( 'tjs_track' => 'instant', 'orderby' => 'price' ), wc_get_page_permalink( 'shop' ) );
    ?>
    <script id="tjs-ready-to-ship-nav-js">
    (function(){
      function addReadyToShipLink(){
        Array.prototype.forEach.call(document.querySelectorAll('#primary-menu,#rt-offcanvas-menu'),function(menu){
          if(menu.querySelector('.tjs-ready-nav'))return;
          var shop=Array.prototype.find.call(menu.querySelectorAll('a'),function(link){return /^shop$/i.test((link.textContent||'').trim())});
          if(!shop)return;
          var item=document.createElement('li');item.className='menu-item tjs-ready-nav';
          var link=document.createElement('a');link.href=<?php echo wp_json_encode( $instant_url ); ?>;link.textContent='READY TO SHIP';
          item.appendChild(link);shop.closest('li')?.insertAdjacentElement('beforebegin',item);
        });
      }
      addReadyToShipLink();document.addEventListener('DOMContentLoaded',addReadyToShipLink);window.addEventListener('load',addReadyToShipLink);
      [250,900,2200].forEach(function(delay){window.setTimeout(addReadyToShipLink,delay)});
    })();
    </script>
    <?php
}, 182 );

/* Add a retail-friendly value and specification layer to every product view. */
add_action( 'wp_footer', function () {
    if ( ! is_product() ) { return; }

    $product = wc_get_product( get_queried_object_id() );
    if ( ! $product instanceof WC_Product ) { return; }

    $track     = tjs_retail_track_for_product( $product );
    $is_ready  = 'instant' === $track;
    $can_buy_now = $is_ready && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
    $buy_now_url = $can_buy_now ? add_query_arg( array( 'add-to-cart' => $product->get_id(), 'quantity' => 1 ), wc_get_checkout_url() ) : '';
    $sku       = $product->get_sku() ? $product->get_sku() : 'online listing';
    /* Keep the pre-filled WhatsApp message plain-text and readable. */
    $price     = $product->get_price()
        ? get_woocommerce_currency() . ' ' . number_format_i18n( (float) $product->get_price(), wc_get_price_decimals() )
        : '';
    $message   = $is_ready
        ? sprintf( 'Hello, I would like a live video of %1$s (%2$s). The website price is %3$s. Please confirm availability.', $product->get_name(), $sku, $price )
        : sprintf( 'Hello, I would like the exact price and a live video for %1$s (%2$s). Please confirm availability and specifications.', $product->get_name(), $sku );
    $whatsapp  = 'https://wa.me/971506513677?text=' . rawurlencode( $message );

    /* Build one consistent, evidence-based facts row from the product's own data. */
    $spec_text   = html_entity_decode( wp_strip_all_tags( $product->get_name() . ' ' . $product->get_short_description() . ' ' . $product->get_description() ), ENT_QUOTES, get_bloginfo( 'charset' ) );
    $piece_specs = array();

    if ( preg_match( '/\b((?:9|10|14|18|21|22|24)K(?:\s+(?:rose|white|yellow))?\s+gold)\b/i', $spec_text, $match ) ) {
        $metal_label = ucwords( strtolower( $match[1] ) );
        $metal_label = preg_replace_callback( '/\b([0-9]+)k\b/i', function ( $parts ) { return $parts[1] . 'K'; }, $metal_label );
        $piece_specs[] = 'Metal: ' . $metal_label;
    }
    if ( preg_match( '/(?:gold|gross|net)\s*(?:weight|wt)\s*[:\-]?\s*([0-9]+(?:\.[0-9]+)?\s*(?:g|grams?))/i', $spec_text, $match ) ) {
        $piece_specs[] = 'Gold weight: ' . preg_replace( '/\s*grams?$/i', ' g', trim( $match[1] ) );
    }

    if ( preg_match( '/\blab[\s-]*grown\b|\bcreated\s+diamond/i', $spec_text ) ) {
        $piece_specs[] = 'Diamond type: Created diamond';
    } elseif ( preg_match( '/\bnatural\s+(?:[a-z-]+\s+){0,2}diamonds?\b/i', $spec_text ) ) {
        $piece_specs[] = 'Diamond type: Natural';
    }

    $diamond_weight = '';
    $diamond_patterns = array(
        '/([0-9]+(?:\.[0-9]+)?)\s*ct\s+total(?:\s+(?:lab[\s-]*grown|natural))?\s+diamonds?/i',
        '/([0-9]+(?:\.[0-9]+)?)\s*ct\s+total(?:\s+diamond)?\s+weight/i',
        '/total(?:\s+(?:lab[\s-]*grown|natural))?\s+diamond\s+weight[^0-9]*([0-9]+(?:\.[0-9]+)?)\s*ct/i',
        '/diamonds?\s+total(?:ing|ling)[^0-9]*([0-9]+(?:\.[0-9]+)?)\s*ct/i',
    );
    foreach ( $diamond_patterns as $pattern ) {
        if ( preg_match( $pattern, $spec_text, $match ) ) {
            $diamond_weight = $match[1] . ' ct';
            break;
        }
    }
    if ( ! $diamond_weight && false !== stripos( $spec_text, 'diamond' ) && preg_match( '/\b([0-9]+(?:\.[0-9]+)?)\s*ct\b/i', $product->get_name(), $match ) ) {
        $diamond_weight = $match[1] . ' ct listed';
    }
    if ( $diamond_weight ) {
        $piece_specs[] = 'Diamond weight: ' . $diamond_weight;
    }
    if ( $product->get_sku() ) {
        $piece_specs[] = 'SKU: ' . $product->get_sku();
    }
    $piece_specs = array_values( array_unique( array_filter( $piece_specs ) ) );
    ?>
    <section class="tjs-retail-value" id="tjsRetailValue" hidden aria-label="Piece details">
      <?php /* 2026-11-19: eyebrow, heading, intro and the three value cards removed at the owner's request; Piece details and the buttons stay. */ ?>
      <div class="tjs-retail-specs" id="tjsRetailSpecs"<?php echo $piece_specs ? '' : ' hidden'; ?>>
        <p>PIECE DETAILS</p>
        <div class="tjs-retail-specs__list" id="tjsRetailSpecsList"><?php foreach ( $piece_specs as $piece_spec ) : ?><span><?php echo esc_html( $piece_spec ); ?></span><?php endforeach; ?></div>
      </div>
      <div class="tjs-retail-value__actions">
        <?php if ( $can_buy_now ) : ?><a class="tjs-buy-now" href="<?php echo esc_url( $buy_now_url ); ?>">BUY NOW — SECURE CHECKOUT →</a><?php endif; ?>
        <a class="tjs-live-video" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $is_ready ? 'ASK FOR A LIVE VIDEO →' : 'GET EXACT QUOTE & LIVE VIDEO →' ); ?></a>
        <span><?php echo esc_html( $is_ready ? ( $can_buy_now ? 'Buy Now goes straight to checkout. Add to Cart remains available above.' : 'Choose the required options above before adding this piece to your cart.' ) : 'The message is pre-filled with this product and SKU.' ); ?></span>
      </div>
    </section>
    <?php if ( $can_buy_now ) : ?>
      <a class="tjs-buy-now--inline" id="tjsBuyNowInline" href="<?php echo esc_url( $buy_now_url ); ?>" hidden>BUY NOW — SECURE CHECKOUT</a>
      <aside class="tjs-mobile-conversion tjs-mobile-conversion--instant" aria-label="Quick purchase">
        <div class="tjs-mobile-conversion__copy"><small>READY TO SHIP</small><strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong></div>
        <a href="<?php echo esc_url( $buy_now_url ); ?>">BUY NOW</a>
      </aside>
    <?php elseif ( ! $is_ready ) : ?>
      <aside class="tjs-mobile-conversion tjs-mobile-conversion--concierge" aria-label="Personal quotation"> <div class="tjs-mobile-conversion__copy"><small>PRICE ON REQUEST</small><strong>Exact quote &amp; live video</strong></div>
        <a href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">GET QUOTE</a>
      </aside>
    <?php endif; ?>
    <script id="tjs-retail-value-js">
    (function(){
      function mountRetailValue(){
        var panel=document.getElementById('tjsRetailValue');if(!panel)return;
        var trust=document.querySelector('#tjsProductTrust,.tjs-product-trust');
        var hero=trust&&trust.closest('.e-con.e-parent');
        if(hero&&panel.previousElementSibling!==hero)hero.insertAdjacentElement('afterend',panel);
        var buyNow=document.getElementById('tjsBuyNowInline');
        if(buyNow&&!buyNow.dataset.mounted){
          var cartButton=document.querySelector('.single_add_to_cart_button,.rtsb-product-add-to-cart button[type="submit"],form.cart button[type="submit"]');
          if(cartButton){cartButton.insertAdjacentElement('afterend',buyNow);buyNow.hidden=false;buyNow.style.display='inline-flex';buyNow.dataset.mounted='1';}
        }
        var source=document.querySelector('#tab-description,.woocommerce-Tabs-panel--description');
        var list=document.getElementById('tjsRetailSpecsList');
        var specs=document.getElementById('tjsRetailSpecs');
        if(source&&list&&specs&&!list.dataset.tjsParsed){ /* 2026-11-17: parse the description once, after the page is parsed (was re-read with innerText on all 6 runs) */
          var seen={};var items=[];var chipByIdentity={};
          function specKey(text){return String(text||'').toLowerCase().replace(/grams?\b/g,'g').replace(/\s+/g,' ').trim()}
          function specIdentity(text){
            var key=specKey(text);
            if(/^metal\s*:/.test(key))return 'metal';
            if(/^(?:total\s+)?diamond weight\s*:/.test(key))return 'diamond-weight';
            if(/^diamonds?\s*:/.test(key))return 'diamond-count';
            if(/^(?:total\s+)?sapphire weight\s*:/.test(key))return 'sapphire-weight';
            if(/^sapphires?\s*:/.test(key))return 'sapphire-count';
            if(/^sku\s*:/.test(key))return 'sku';
            if(/^(?:total\s+)?(?:gross|net|gold)?\s*weight\s*:/.test(key))return 'piece-weight';
            return key;
          }
          Array.prototype.forEach.call(list.children,function(item){var key=specKey(item.textContent);seen[key]=1;chipByIdentity[specIdentity(item.textContent)]=item});
          Array.prototype.forEach.call(source.querySelectorAll('li'),function(li){
            var text=(li.textContent||'').replace(/\s+/g,' ').trim();
            var key=specKey(text),identity=specIdentity(text);
            if(text&&text.length<=100&&chipByIdentity[identity]){if(chipByIdentity[identity].textContent!==text)chipByIdentity[identity].textContent=text;seen[key]=1}
            else if(text&&text.length<=100&&!seen[key]){seen[key]=1;items.push(text)}
          });
          if(!items.length){
            String(source.innerText||source.textContent||'').split(/\n+/).forEach(function(line){
              var marked=/^\s*[•–-]/.test(line);var text=line.replace(/^\s*[•–-]\s*/,'').replace(/\s+/g,' ').trim();
              var key=specKey(text),identity=specIdentity(text);
              if(marked&&text&&text.length<=100&&chipByIdentity[identity]){if(chipByIdentity[identity].textContent!==text)chipByIdentity[identity].textContent=text;seen[key]=1}
              else if(marked&&text&&text.length<=100&&!seen[key]){seen[key]=1;items.push(text)}
            });
          }
          items.slice(0,Math.max(0,8-list.children.length)).forEach(function(text){var chip=document.createElement('span');chip.textContent=text;list.appendChild(chip)});
          if(list.children.length)specs.hidden=false;
          if(document.readyState!=='loading')list.dataset.tjsParsed='1';
        }
        panel.hidden=false;panel.dataset.mounted='1';
      }
      mountRetailValue();document.addEventListener('DOMContentLoaded',mountRetailValue);window.addEventListener('load',mountRetailValue);
      [250,900,2200].forEach(function(delay){window.setTimeout(mountRetailValue,delay)});
    })();
    </script>
    <?php
}, 185 );

/* Make the concierge CTA explicit on quote-only product pages. */
add_action( 'wp_footer', function () {
    if ( ! is_product() ) { return; }
    ?>
    <script id="tjs-product-track-cta-js">
    (function(){
      function updateTrackCta(){
        if(document.body.classList.contains('tjs-retail-concierge')){
          var trust=document.querySelector('#tjsProductTrust,.tjsProductTrust');
          if(trust){Array.prototype.forEach.call(trust.querySelectorAll('a[href*="wa.me"]'),function(link){link.textContent='GET WHATSAPP QUOTE & LIVE VIDEO'});}
        }
        if(document.body.classList.contains('single-product')){
          Array.prototype.forEach.call(document.querySelectorAll('.rtsb-product-price .woocommerce-Price-currencySymbol'),function(symbol){
            symbol.style.setProperty('display','inline-block','important');symbol.style.setProperty('width','auto','important');symbol.style.setProperty('height','auto','important');symbol.style.setProperty('font-size','1em','important');symbol.style.setProperty('margin-left','.35em','important');
          });
          var title=document.querySelector('h1.product_title,h1');var host=title&&title.parentElement;var price=null;
          var directText=host&&Array.prototype.find.call(host.childNodes,function(node){var value=(node.nodeValue||'').trim();return node.nodeType===3&&/^[\d,.]+$/.test(value)&&/\d/.test(value);});
          if(directText&&!host.querySelector(':scope > .tjs-price-currency')){
            var directUsd=document.querySelector('input[aria-label*="USD"]:checked,input[value="USD"]:checked');
            var directLabel=document.createElement('span');directLabel.className='tjs-price-currency';directLabel.textContent=directUsd?'USD ':'AED ';host.insertBefore(directLabel,directText);
          }
          var candidates=[];if(title&&title.nextElementSibling)candidates.push(title.nextElementSibling);
          if(host)candidates=candidates.concat(Array.prototype.slice.call(host.querySelectorAll('*')));
          price=Array.prototype.find.call(candidates,function(el){return el&&el.childElementCount===0&&/^[\s\d,.]+$/.test(el.textContent||'')&&/\d/.test(el.textContent||'');});
          if(price&&/^[\s\d,.]+$/.test(price.textContent)&&!price.querySelector('.tjs-price-currency')){
            var usd=document.querySelector('input[aria-label*="USD"]:checked,input[value="USD"]:checked');
            var label=document.createElement('span');label.className='tjs-price-currency';label.textContent=usd?'USD ':'AED ';price.insertBefore(label,price.firstChild);
          }
        }
      }
      updateTrackCta();document.addEventListener('DOMContentLoaded',updateTrackCta);window.addEventListener('load',updateTrackCta);
      [250,900,2200].forEach(function(delay){window.setTimeout(updateTrackCta,delay)});
      window.setTimeout(function(){var title=document.querySelector('h1.product_title,h1');var host=title&&title.parentElement;if(host&&window.MutationObserver){new MutationObserver(updateTrackCta).observe(host,{childList:true,subtree:true,characterData:true});}},100);
    })();
    </script>
    <?php
}, 190 );



/* Give product imagery a useful fallback description when Media Library alt text is blank. */
add_filter( 'wp_get_attachment_image_attributes', function ( $attributes, $attachment ) {
    if ( empty( $attributes['alt'] ) ) {
        $product_id = is_singular( 'product' ) ? get_queried_object_id() : get_the_ID();
        if ( $product_id && 'product' === get_post_type( $product_id ) ) {
            $attributes['alt'] = wp_strip_all_tags( get_the_title( $product_id ) );
        } elseif ( $attachment instanceof WP_Post && $attachment->post_title ) {
            $attributes['alt'] = wp_strip_all_tags( $attachment->post_title );
        }
    }
    return $attributes;
}, 20, 2 );


add_action( 'wp_footer', function () { if ( ! is_singular( 'product' ) ) { return; } $fallback_alt = wp_json_encode( wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) ); echo '<script>(function(){var alt=' . $fallback_alt . ';function apply(){document.querySelectorAll(".rtwpvg-wrapper img:not([role=presentation])").forEach(function(img){if(!img.getAttribute("alt")){img.setAttribute("alt",alt);}});}apply();document.addEventListener("DOMContentLoaded",apply);window.addEventListener("load",apply);[250,900].forEach(function(delay){window.setTimeout(apply,delay);});var root=document.querySelector(".rtwpvg-wrapper");if(root&&window.MutationObserver){new MutationObserver(apply).observe(root,{childList:true,subtree:true});}})();</script>'; }, PHP_INT_MAX );




/* UAE checkout: remove postcode friction for local retail orders. */
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
    if ( isset( $locale['AE']['postcode'] ) ) {
        $locale['AE']['postcode']['required'] = false;
        $locale['AE']['postcode']['hidden']   = true;
    }
    return $locale;
}, 20 );



/* Checkout: present fast online payments before bank transfer. */
add_filter( 'woocommerce_available_payment_gateways', function ( $gateways ) {
    if ( ! is_checkout() || is_wc_endpoint_url() ) {
        return $gateways;
    }
    $priority = array( 'paytabs_all', 'paytabs_tabby', 'bacs' );
    $ordered  = array();
    foreach ( $priority as $id ) {
        if ( isset( $gateways[ $id ] ) ) {
            $ordered[ $id ] = $gateways[ $id ];
        }
    }
    foreach ( $gateways as $id => $gateway ) {
        if ( ! isset( $ordered[ $id ] ) ) {
            $ordered[ $id ] = $gateway;
        }
    }
    return $ordered;
}, 99 );


/* Variable products: direct checkout after the shopper chooses options. */
add_action( 'woocommerce_after_add_to_cart_button', function () {
    global $product;
    if ( ! ( $product instanceof WC_Product ) || ! $product->is_type( 'variable' ) ) {
        return;
    }
    echo '<button type="button" class="button alt tjs-variable-buy-now">BUY NOW — SECURE CHECKOUT</button>';
}, 30 );

add_action( 'wp_footer', function () {    if ( ! is_product() ) {        return;    }    $checkout_url = wp_json_encode( wc_get_checkout_url() );    echo '<script>(function(){var checkout=' . $checkout_url . ';document.addEventListener("click",function(event){var button=event.target.closest(".tjs-variable-buy-now");if(!button){return;}var form=button.closest("form.variations_form");if(!form){return;}var variation=form.querySelector("input.variation_id");var product=form.querySelector("input[name=\"add-to-cart\"]");var quantity=form.querySelector("input.qty");if(!variation||!variation.value||variation.value==="0"||!product||!product.value){var primary=form.querySelector(".single_add_to_cart_button");if(primary){primary.click();}return;}var params=new URLSearchParams();params.set("add-to-cart",product.value);params.set("variation_id",variation.value);params.set("quantity",quantity&&quantity.value?quantity.value:"1");form.querySelectorAll("[name^=\"attribute_\"]").forEach(function(field){if(field.value){params.set(field.name,field.value);}});window.location.href=checkout+"?"+params.toString();});})();</script>';}, 130 );

add_action( 'wp_head', function () {
    if ( ! is_product() ) {
        return;
    }
    echo '<style>.single-product form.variations_form .tjs-variable-buy-now{display:flex!important;width:100%!important;min-height:50px;margin:12px 0 0!important;align-items:center;justify-content:center;background:#d6ad36!important;border-color:#d6ad36!important;color:#063f39!important;font-weight:750;letter-spacing:.04em}.single-product form.variations_form .tjs-variable-buy-now:hover{background:#e2bf52!important;border-color:#e2bf52!important;color:#063f39!important}</style>';
}, 120 );


/* Keep the free UAE delivery promise consistent across storefront trust areas. */
add_action( 'wp_footer', function () {
    echo '<script>(function(){function applyFreeDelivery(){document.querySelectorAll(".tjs-announcement span,#tjsDeliveryPromise span,#tjsProductTrust b").forEach(function(node){if(node.textContent.trim().toUpperCase()==="UAE DELIVERY"){node.textContent="FREE UAE DELIVERY";}});}[100,700,1500,3000,5800].forEach(function(delay){window.setTimeout(applyFreeDelivery,delay);});applyFreeDelivery();})();</script>';
}, PHP_INT_MAX );
