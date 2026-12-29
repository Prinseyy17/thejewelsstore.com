if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Quote-only safety: never allow an unset or zero-priced piece to be ordered. */
function tjs_is_quote_only_product( $product ) {
    if ( ! $product instanceof WC_Product ) {
        return false;
    }
    $price = $product->get_price();
    return '' === $price || ( is_numeric( $price ) && (float) $price <= 0 );
}

add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
    return tjs_is_quote_only_product( $product ) ? false : $purchasable;
}, 20, 2 );

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
    if ( tjs_is_quote_only_product( $product ) ) {
        return '<span class="tjs-price-request">Price on request</span>';
    }
    return $html;
}, 20, 2 );

add_filter( 'woocommerce_product_is_on_sale', function ( $on_sale, $product ) {
    if ( $product instanceof WC_Product ) {
        $regular = $product->get_regular_price();
        $sale    = $product->get_sale_price();
        if ( '' !== $regular && '' !== $sale && abs( (float) $regular - (float) $sale ) < 0.00001 ) {
            return false;
        }
    }
    return $on_sale;
}, 20, 2 );

/* Clear equal regular/sale prices once so the catalogue data is correct at source. */
add_action( 'admin_init', function () {
    if ( ! current_user_can( 'manage_woocommerce' ) || get_option( 'tjs_equal_sale_cleanup_20261023' ) ) {
        return;
    }

    $ids = get_posts( array(
        'post_type'      => array( 'product', 'product_variation' ),
        'post_status'    => array( 'publish', 'draft', 'private' ),
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ) );

    $cleaned = 0;
    foreach ( $ids as $id ) {
        $product = wc_get_product( $id );
        if ( ! $product ) {
            continue;
        }
        $regular = $product->get_regular_price( 'edit' );
        $sale    = $product->get_sale_price( 'edit' );
        if ( '' !== $regular && '' !== $sale && abs( (float) $regular - (float) $sale ) < 0.00001 ) {
            $product->set_sale_price( '' );
            $product->set_price( $regular );
            $product->save();
            $cleaned++;
        }
    }

    if ( function_exists( 'wc_delete_product_transients' ) ) {
        wc_delete_product_transients();
    }
    update_option( 'tjs_equal_sale_cleanup_20261023', array( 'count' => $cleaned, 'time' => time() ), false );
} );

/* Only show the size-guide button on products where sizing is relevant. */
add_filter( 'body_class', function ( $classes ) {
    if ( function_exists( 'is_product' ) && is_product() ) {
        $product_id = get_queried_object_id();
        if ( has_term( array( 'rings', 'bracelets', 'bangles', 'necklaces' ), 'product_cat', $product_id ) ) {
            $classes[] = 'tjs-size-guide-product';
        }
    }
    return $classes;
} );

/* Keep every public search focused on products and give results a useful title. */
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', 'product' );
    }
} );

add_filter( 'document_title_parts', function ( $parts ) {
    if ( is_search() ) {
        $parts['title'] = sprintf( 'Jewellery search results for "%s"', get_search_query() );
    }
    return $parts;
} );

add_action( 'woocommerce_before_shop_loop', function () {
    if ( is_search() ) {
        printf(
            '<header class="tjs-search-heading"><p>THE JEWELS STORE</p><h1>Search results for "%s"</h1></header>',
            esc_html( get_search_query() )
        );
    }
}, 2 );

/* An empty checkout should return to the cart, not expose a broken order form. */
add_action( 'template_redirect', function () {
    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && ! is_wc_endpoint_url( 'order-pay' ) /* 2026-11-18: keep "Pay for this order" links working */ && WC()->cart && WC()->cart->is_empty() ) {
        wp_safe_redirect( wc_get_cart_url() );
        exit;
    }
} );

add_action( 'wp_footer', function () {
    if ( is_admin() ) {
        return;
    }

    echo <<<'TJSFIX'
<style id="tjs-site-consistency-repair">
/* Restore the theme's product search field; an older cleanup rule hid this list item. */
html body #masthead .header-search-wrap li.rt-advanced-search {
    display: block !important;
    flex: 1 1 100% !important;
    width: 100% !important;
    max-width: 100% !important;
}
html body #masthead .header-search-wrap .rt-search-box-wrap,
html body #masthead .header-search-wrap form,
html body #masthead .header-search-wrap .category-search-dropdown-js,
html body #masthead .header-search-wrap .rt-action-list-2,
html body #masthead .header-search-wrap .rt-input-group {
    width: 100% !important;
    height: auto !important;
    max-width: 960px !important;
}
html body #masthead .header-search-wrap .rt-search-box-wrap {
    margin: 0 auto !important;
    visibility: visible !important;
}
html body #masthead .header-search-wrap .rt-action-list-2 {
    display: flex !important;
    padding: 0 !important;
    margin: 0 !important;
}
html body #masthead .header-search-wrap .rt-input-group {
    display: flex !important;
    align-items: stretch !important;
    position: relative !important;
}
html body #masthead .header-search-wrap .product-search-form {
    display: block !important;
    flex: 1 1 auto !important;
    width: 100% !important;
    height: 58px !important;
    min-height: 58px !important;
    padding: 0 74px 0 22px !important;
    border: 1px solid #d8caa8 !important;
    border-radius: 2px !important;
    background: #fffdf7 !important;
    color: #14352f !important;
    font-size: 17px !important;
    visibility: visible !important;
}
html body #masthead .header-search-wrap .search-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 58px !important;
    height: 58px !important;
    min-width: 58px !important;
    margin-left: -58px !important;
    border: 0 !important;
    background: #09675f !important;
    color: #fff !important;
    visibility: visible !important;
}
html body #masthead .header-search-wrap .result {
    width: 100% !important;
    max-width: 960px !important;
    margin: 8px auto 0 !important;
}

.tjs-search-heading {
    grid-column: 1 / -1;
    margin: 0 0 30px;
    padding: 26px 30px;
    background: #f7f0de;
    border-left: 4px solid #c69b3c;
}
.tjs-search-heading p { margin: 0 0 6px; color: #8a641a; font-size: 12px; font-weight: 700; letter-spacing: .16em; }
.tjs-search-heading h1 { margin: 0; color: #073f3a; font-size: clamp(28px, 4vw, 46px); line-height: 1.1; }
.tjs-price-request { color: #086d64; font-weight: 700; letter-spacing: .02em; }

/* Product cards should wrap rather than cut names off mid-word. */
.rtsb-product-title,
.rtsb-product-title a,
.woocommerce-loop-product__title,
.woocommerce-loop-product__title a {
    display: block !important;
    height: auto !important;
    max-height: none !important;
    min-height: 0 !important;
    overflow: visible !important;
    white-space: normal !important;
    text-overflow: clip !important;
    -webkit-line-clamp: unset !important;
}

/* Reduce the oversized empty band below the header on commerce templates. */
body.woocommerce:not(.home) #content.site-content {
    padding-top: 32px !important;
}

/* Size guide, 28 Dec 2026 (owner: "Make this bigger, and have a button per jewelry"): one large panel at a time, chosen with a button. */
html body .tjs-size-dialog{width:min(1080px,100%);max-height:calc(100vh - 32px);max-height:calc(100dvh - 32px);padding:44px 52px 36px}
html body .tjs-size-dialog .tjs-size-close{top:18px;right:20px;width:48px;height:48px;font-size:30px}
html body .tjs-size-dialog .sz-tabs{display:flex;flex-wrap:wrap;gap:10px;margin:22px 0 24px}
html body .tjs-size-dialog .sz-tabs button{min-height:52px;margin:0;padding:0 28px;border:1.5px solid rgba(11,87,76,.35);border-radius:999px;background:#fff;color:#173B38;font:700 18px/1.2 "DM Sans",system-ui,sans-serif;letter-spacing:0;text-transform:none;box-shadow:none;cursor:pointer}
html body .tjs-size-dialog .sz-tabs button:hover{border-color:#0B574C;background:#F3F8F5}html body .tjs-size-dialog .sz-tabs button[aria-selected=true]{border-color:#0B574C;background:#0B574C;color:#fff}
html body .tjs-size-dialog .sz-tabs button:focus-visible,html body .tjs-size-dialog .tjs-size-help a:focus-visible{outline:3px solid #B8873C;outline-offset:3px}
html body .tjs-size-dialog .sz-p{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:44px;align-items:center;min-height:392px;padding:30px 34px;border:1px solid var(--tjs-soft-border);border-radius:20px;background:#fff}html body .tjs-size-dialog .sz-p[hidden]{display:none}
html body .tjs-size-dialog .sz-p svg{display:block;width:150px;height:150px;margin:0 0 16px;fill:none;stroke-linecap:round;stroke-linejoin:round}
html body .tjs-size-dialog .sz-p h3{margin:0 0 10px;color:#0B574C;font:700 34px/1.15 Philosopher,Georgia,serif}html body .tjs-size-dialog .sz-p p{margin:0;color:#45605B;font:500 18px/1.6 "DM Sans",system-ui,sans-serif}
html body .tjs-size-dialog .tjs-size-table{margin:0;border-radius:14px}html body .tjs-size-dialog .tjs-size-table b,html body .tjs-size-dialog .tjs-size-table span{padding:13px 20px;font:700 18px/1.4 "DM Sans",system-ui,sans-serif;color:#173B38}html body .tjs-size-dialog .tjs-size-table span{font-weight:500;color:#45605B}
html body .tjs-size-dialog .tjs-size-help{margin:20px 0 0;padding:16px 20px;border-radius:14px;color:#0B574C;font:500 17px/1.5 "DM Sans",system-ui,sans-serif}html body .tjs-size-dialog .tjs-size-help a{color:#0B574C;font-weight:700;text-decoration:underline;text-underline-offset:3px}
@media (max-width:767px){html body .tjs-size-dialog{padding:30px 18px 22px}html body .tjs-size-dialog h2{padding-right:52px;font-size:34px}html body .tjs-size-dialog .tjs-size-close{top:14px;right:14px}html body .tjs-size-dialog .sz-tabs{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:16px 0}html body .tjs-size-dialog .sz-tabs button{padding:0 8px;font-size:17px}html body .tjs-size-dialog .sz-p{grid-template-columns:minmax(0,1fr);gap:20px;min-height:0;padding:20px 16px}html body .tjs-size-dialog .sz-p svg{display:none}html body .tjs-size-dialog .sz-p h3{font-size:28px}html body .tjs-size-dialog .sz-p p{font-size:17px}html body .tjs-size-dialog .tjs-size-table b,html body .tjs-size-dialog .tjs-size-table span{padding:12px 14px;font-size:17px}}

/* Keep general size controls relevant to the product type. */
body.single-product:not(.tjs-size-guide-product) [data-tjs-size] {
    display: none !important;
}

/* Mobile account navigation and 404 artwork must stay inside the viewport. */
@media (max-width: 782px) {
    body.woocommerce:not(.home) #content.site-content { padding-top: 20px !important; }
    .woocommerce-MyAccount-navigation ul {
        display: flex !important;
        gap: 8px !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }
    .woocommerce-MyAccount-navigation li { flex: 0 0 auto !important; }
    body.error404 img[src*="404"],
    body.error404 .error-404 img {
        display: block !important;
        width: auto !important;
        max-width: 100% !important;
        height: auto !important;
        margin-left: auto !important;
        margin-right: auto !important;
        transform: none !important;
    }
    #tjsWhatsappFloat { right: 16px !important; bottom: 20px !important; }
    footer, .site-footer, .elementor-location-footer { padding-bottom: 82px !important; }
}
</style>
<script id="tjs-site-consistency-repair-js">
(function () {
    'use strict';

    function repairSearch() {
        document.querySelectorAll('.header-search-wrap form').forEach(function (form) {
            var field = form.querySelector('input[name="s"]');
            var type  = form.querySelector('input[name="post_type"]');
            if (field) {
                field.type = 'search';
                field.required = true;
                field.setAttribute('aria-label', 'Search jewellery products');
                field.placeholder = 'Search rings, necklaces, earrings and more';
            }
            if (type) type.value = 'product';
        });
    }

    repairSearch();
    document.addEventListener('click', function (event) {
        if (event.target.closest('.rt-search')) {
            window.setTimeout(function () {
                repairSearch();
                var field = document.querySelector('.header-search-wrap input[name="s"]');
                if (field) field.focus();
            }, 120);
        }
    });

    /* Remove legacy logo placeholders from Recently Viewed and record the real gallery image. */
    window.setTimeout(function () {
        try {
            /* 2026-11-18: Recently viewed hidden at the owner's request; clear any saved list and stop here. */
            localStorage.removeItem('tjsRecentlyViewed');
            return;
            var raw = JSON.parse(localStorage.getItem('tjsRecentlyViewed') || '[]');
            var clean = raw.filter(function (item) {
                return item && item.image && !/logo-primary|goldage-logo/i.test(item.image);
            });

            if (document.body.classList.contains('single-product')) {
                var image = document.querySelector('.woocommerce-product-gallery__image img, .woocommerce-product-gallery img');
                var title = document.querySelector('.product_title');
                var price = document.querySelector('.summary .price');
                if (image && title && image.src && !/logo-primary|goldage-logo/i.test(image.src)) {
                    var current = {
                        title: title.textContent.trim(),
                        url: location.href.split('?')[0],
                        image: image.currentSrc || image.src,
                        price: price ? price.innerText.trim() : '',
                        seen: Date.now()
                    };
                    clean = clean.filter(function (item) { return item.url !== current.url; });
                    clean.unshift(current);
                }
            }

            localStorage.setItem('tjsRecentlyViewed', JSON.stringify(clean.slice(0, 8)));
            if (raw.length !== clean.length && document.getElementById('tjsRecentlyViewed')) {
                document.getElementById('tjsRecentlyViewed').remove();
            }
        } catch (error) {}
    }, 500);

    /* Remove dead footer links instead of leaving keyboard users on a no-op target. */
    document.querySelectorAll('footer a, .site-footer a, .elementor-location-footer a').forEach(function (link) {
        var href = (link.getAttribute('href') || '').trim();
        if (!href && /accessibility/i.test(link.textContent || '')) {
            link.hidden = true;
        }
    });
})();
</script>
TJSFIX;
}, 100 );

/* Final storefront pass: repair cached equal-price promos and make shop searches self-explanatory. */
add_action( 'wp_footer', function () {
    echo <<<'TJSFIX2'
<script id="tjs-catalogue-search-final-repair">
(function () {
    function amountNumber(node) {
        if (!node) return NaN;
        var raw = (node.textContent || '').replace(/[^0-9.,-]/g, '').replace(/,/g, '');
        return parseFloat(raw);
    }

    function repairEqualPricePromos(root) {
        (root || document).querySelectorAll('.price').forEach(function (price) {
            var oldPrice = price.querySelector('del .woocommerce-Price-amount, del .amount');
            var newPrice = price.querySelector('ins .woocommerce-Price-amount, ins .amount');
            var oldValue = amountNumber(oldPrice);
            var newValue = amountNumber(newPrice);
            if (!Number.isFinite(oldValue) || !Number.isFinite(newValue) || Math.abs(oldValue - newValue) > 0.009) return;

            var currentMarkup = price.querySelector('ins');
            if (currentMarkup) price.innerHTML = currentMarkup.innerHTML;

            var item = price.closest('.rtsb-grid-item, li.product, .product');
            if (item) {
                item.querySelectorAll('.rtsb-badge.index-sale, .onsale').forEach(function (badge) {
                    var promotion = badge.closest('.rtsb-promotion');
                    (promotion || badge).remove();
                });
            }
        });
    }

    function repairSearchPresentation() {
        var params = new URLSearchParams(window.location.search);
        var term = (params.get('s') || '').trim();
        if (!term) return;

        document.title = 'Jewellery search results for "' + term + '" | The Jewels Store UAE';
        if (document.querySelector('.tjs-search-heading')) return;

        var resultCount = document.querySelector('.rtsb-archive-result-count');
        var toolbar = resultCount ? resultCount.closest('.elementor-section') : null;
        if (!toolbar || !toolbar.parentNode) return;

        var header = document.createElement('header');
        header.className = 'tjs-search-heading';
        var eyebrow = document.createElement('p');
        eyebrow.textContent = 'THE JEWELS STORE';
        var heading = document.createElement('h1');
        heading.textContent = 'Search results for "' + term + '"';
        header.appendChild(eyebrow);
        header.appendChild(heading);
        toolbar.parentNode.insertBefore(header, toolbar);
    }

    function runTjsFinalRepair() {
        repairEqualPricePromos(document);
        repairSearchPresentation();
    }

    runTjsFinalRepair();
    document.addEventListener('DOMContentLoaded', runTjsFinalRepair);
    window.addEventListener('load', runTjsFinalRepair);

    var repairTimer = 0;
    new MutationObserver(function () {
        window.clearTimeout(repairTimer);
        repairTimer = window.setTimeout(runTjsFinalRepair, 80);
    }).observe(document.documentElement, { childList: true, subtree: true });
})();
</script>
TJSFIX2;
}, 110 );


/* Product page QA repair — 2026-10-23. */
add_action( 'wp_head', function () {
    if ( ! is_product() ) return;
    echo <<<'TJSQAHEAD'
<script id="tjs-shopbuilder-compat">window.console=window.console||{};window.console.cog=window.console.cog||window.console.log||function(){};</script>
<style id="tjs-product-qa-css">
body.single-product .pswp{z-index:1000000!important;top:0!important;height:100vh!important}
body.single-product .pswp__button--close{top:12px!important;right:12px!important;z-index:1000001!important}
body.single-product #rtsb-builder-content>.product>.elementor>.e-con:first-child>.e-con-inner{padding-top:52px!important}
body.single-product .elementor-widget-rtsb-product-price .woocommerce-Price-currencySymbol{display:inline!important;margin-inline-start:.3em!important;font-size:.52em!important;font-weight:700!important;vertical-align:middle!important}
body.single-product.tjs-quote-only .tjs-product-assurance>div:nth-child(2),body.single-product.tjs-quote-only .tjs-product-assurance>div:nth-child(3){display:none!important}
@media(min-width:992px){body.single-product #masthead .item-icon.rt-search{display:none!important}}
@media(max-width:780px){body.single-product #rtsb-builder-content>.product>.elementor>.e-con:first-child>.e-con-inner{padding-top:24px!important}}
</style>
TJSQAHEAD;
}, 0 );

add_filter( 'body_class', function ( $classes ) {
    if ( is_product() ) {
        $p = wc_get_product( get_queried_object_id() );
        if ( $p && tjs_is_quote_only_product( $p ) ) $classes[] = 'tjs-quote-only';
    }
    return $classes;
} );

add_filter( 'woocommerce_structured_data_product', function ( $markup, $product ) {
    if ( $product instanceof WC_Product && tjs_is_quote_only_product( $product ) ) unset( $markup['offers'] );
    return $markup;
}, 30, 2 );

add_filter( 'the_content', function ( $content ) {
    if ( is_singular( 'product' ) ) {
        $content = str_replace( '<p>Diamond colour and clarity were not supplied with the manufacturing record; the final grading should be confirmed before publication.</p>', '', $content );
        $content = str_replace( 'Diamond colour and clarity were not supplied with the manufacturing record; the final grading should be confirmed before publication.', '', $content );
    }
    return $content;
}, 30 );

add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {
    if ( is_product() ) {
        $alt = isset( $attr['alt'] ) ? trim( $attr['alt'] ) : '';
        if ( '' === $alt || preg_match( '/^(img|image|dsc|untitled|whatsapp)[-_ ]?[0-9]*/i', $alt ) ) $attr['alt'] = get_the_title() . ' – alternate product view';
    }
    return $attr;
}, 30 );

add_filter( 'woocommerce_related_products', function ( $related, $product_id, $args ) {
    $terms = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'slugs' ) );
    if ( is_wp_error( $terms ) || empty( $terms ) ) return $related;
    $family = '';
    foreach ( array( 'bangles', 'earrings', 'rings', 'necklaces', 'pendants', 'sets', 'bracelets' ) as $slug ) {
        if ( in_array( $slug, $terms, true ) ) { $family = $slug; break; }
    }
    if ( ! $family ) return $related;
    $limit = ! empty( $args['posts_per_page'] ) ? absint( $args['posts_per_page'] ) : 8;
    $matched = get_posts( array( 'post_type'=>'product', 'post_status'=>'publish', 'posts_per_page'=>$limit, 'fields'=>'ids', 'post__not_in'=>array($product_id), 'orderby'=>'date', 'order'=>'DESC', 'tax_query'=>array(array('taxonomy'=>'product_cat','field'=>'slug','terms'=>$family)) ) );
    return array_slice( array_values( array_unique( array_merge( $matched, $related ) ) ), 0, $limit );
}, 30, 3 );

add_action( 'wp_footer', function () {
    if ( ! is_product() ) return;
    echo <<<'TJSQABODY'
<script id="tjs-product-qa-repair">
(function(){
function replaceTag(el,tag){if(!el||el.tagName.toLowerCase()===tag)return el;var n=document.createElement(tag);Array.prototype.forEach.call(el.attributes,function(a){n.setAttribute(a.name,a.value)});while(el.firstChild)n.appendChild(el.firstChild);el.replaceWith(n);return n}
function headings(){replaceTag(document.querySelector('h1.site-title'),'div');replaceTag(document.querySelector('h3.product_title.entry-title'),'h1')}
function quantity(){document.querySelectorAll('.quantity').forEach(function(q){var b=q.querySelectorAll('button');if(b[0]&&!b[0].getAttribute('aria-label'))b[0].setAttribute('aria-label','Decrease quantity');if(b[b.length-1]&&!b[b.length-1].getAttribute('aria-label'))b[b.length-1].setAttribute('aria-label','Increase quantity')})}
function badges(){document.querySelectorAll('.rtsb-grid-item,li.product').forEach(function(i){var p=i.querySelector('.price');if(!p||(p.querySelector('del')&&p.querySelector('ins')))return;i.querySelectorAll('.rtsb-badge.index-sale,.onsale').forEach(function(b){var x=b.closest('.rtsb-promotion');(x||b).remove()})})}
function quote(){if(!document.body.classList.contains('tjs-quote-only'))return;document.querySelectorAll('#tjsProductTrust .tjs-trust-grid>div').forEach(function(i){var b=i.querySelector('b'),s=i.querySelector('span');if(b&&/SHOP SECURELY/i.test(b.textContent)){b.textContent='PERSONAL QUOTATION';if(s)s.textContent='Final price confirmed before payment'}})}
function sizes(){var m=document.querySelector('#tjsSizeGuideModal,.tjs-size-modal'),g=m&&m.querySelector('.tjs-size-grid');if(!g||m.dataset.tjsSz)return;m.dataset.tjsSz='1';
var T='stroke="#0B574C" stroke-width="3"',G='stroke="#C99A2E" stroke-width="3"',A='<path '+G+' d="M35 75H115M45 66L35 75L45 84M105 66L115 75L105 84"/>';
var L=[['Rings','Measure across the inside of a ring that already fits you, from edge to edge. Then find the closest size.',[['US 5 / EU 49','15.7 mm'],['US 6 / EU 52','16.5 mm'],['US 7 / EU 54','17.3 mm'],['US 8 / EU 57','18.1 mm'],['US 9 / EU 59','18.9 mm'],['US 10 / EU 62','19.8 mm']],'<circle '+T+' cx="75" cy="75" r="54"/><circle '+T+' cx="75" cy="75" r="42"/>'+A],
['Bracelets','Measure your wrist snugly and add 1–1.5 cm for a comfortable fit or 2 cm for a relaxed fit.',[['Small','15–16 cm'],['Medium','16–17.5 cm'],['Large','17.5–19 cm']],'<path '+T+' d="M50 12C54 45 52 105 46 138M100 12C96 45 98 105 104 138"/><path '+G+' d="M51 70C62 82 88 82 99 70M51 82C62 94 88 94 99 82M51 70V82M99 70V82M67 78V85M83 78V85"/>'],
['Bangles','Measure across the inside of a bangle that fits you. No bangle? Bring your thumb to your little finger and measure around the widest part of your hand. Between two sizes, choose the larger.',[['Size','Across','Around'],['2.2','54.0 mm','17.0 cm'],['2.4','57.2 mm','18.0 cm'],['2.6','60.3 mm','19.0 cm'],['2.8','63.5 mm','19.9 cm'],['2.10','66.7 mm','20.9 cm'],['2.12','69.9 mm','21.9 cm']],'<circle '+T+' cx="75" cy="75" r="60"/><circle '+T+' cx="75" cy="75" r="50"/><path '+G+' d="M27 75H123M37 66L27 75L37 84M113 66L123 75L113 84"/>'],
['Necklaces','Use a soft tape around your neck, then choose the drop you prefer.',[['Choker','35–40 cm'],['Everyday','42–46 cm'],['Long','50–60 cm']],'<path '+T+' d="M52 14V44C52 56 22 58 14 72M98 14V44C98 56 128 58 136 72"/><path '+G+' d="M50 52C54 74 96 74 100 52M38 58C46 104 104 104 112 58M28 63C38 142 112 142 122 63"/>']];
var h=document.querySelector('h1'),n=h?h.textContent:'',k=/bangle|cuff/i.test(n)?2:/bracelet/i.test(n)?1:/necklace|chain/i.test(n)?3:0;
var t=document.createElement('div');t.className='sz-tabs';t.setAttribute('role','tablist');t.setAttribute('aria-label','Type of jewellery');
t.innerHTML=L.map(function(x,i){return '<button type="button" role="tab" id="szT'+i+'" aria-controls="szP'+i+'">'+x[0]+'</button>';}).join('');
g.className='sz-ps';g.innerHTML=L.map(function(x,i){return '<div class="sz-p" role="tabpanel" id="szP'+i+'" aria-labelledby="szT'+i+'"><div><svg viewBox="0 0 150 150" aria-hidden="true">'+x[3]+'</svg><h3>'+x[0]+'</h3><p>'+x[1]+'</p></div><div class="tjs-size-table"'+(x[2][0][2]?' style="grid-template-columns:.8fr 1fr 1fr"':'')+'>'+x[2].map(function(r){return '<b>'+r[0]+'</b><span>'+r.slice(1).join('</span><span>')+'</span>';}).join('')+'</div></div>';}).join('');
g.parentNode.insertBefore(t,g);var B=[].slice.call(t.children);
function pick(i,f){B.forEach(function(b,j){b.setAttribute('aria-selected',j===i?'true':'false');b.tabIndex=j===i?0:-1;g.children[j].hidden=j!==i;});if(f)B[i].focus();}
B.forEach(function(b,i){b.addEventListener('click',function(){pick(i);});b.addEventListener('keydown',function(e){var d=e.key==='ArrowRight'?1:e.key==='ArrowLeft'?-1:0;if(d){e.preventDefault();pick((i+d+B.length)%B.length,true);}});});pick(k);
var w=document.querySelector('a[href*="wa.me/"]'),q=m.querySelector('.tjs-size-help');if(w&&q){q.innerHTML='Still unsure? <a target="_blank" rel="noopener">Send us your measurement on WhatsApp</a> and we will help.';var u=w.href.split('?')[0]+'?text='+encodeURIComponent('Hello, I need help with my size'+(n?' for '+n.trim():'')+'. My measurement is: '),l=q.firstElementChild;l.href=u;l.addEventListener('click',function(){l.href=u;});/* the design-your-own script rewrites every WhatsApp link */}}
function run(){window.console=window.console||{};window.console.cog=window.console.cog||window.console.log||function(){};headings();quantity();badges();quote();sizes()}
run();document.addEventListener('DOMContentLoaded',run);window.addEventListener('load',run);document.addEventListener('click',function(e){if(e.target.closest('[data-tjs-size],.tjs-tool-button'))window.setTimeout(sizes,30)})
})();
</script>
TJSQABODY;
}, 120 );


/* Late-stage cleanup for cached product schema and asynchronously rendered cards. */
add_filter( 'woocommerce_structured_data_product', function ( $markup, $product ) {
    if ( $product instanceof WC_Product && tjs_is_quote_only_product( $product ) ) unset( $markup['offers'] );
    return $markup;
}, 999, 2 );

add_action( 'wp_footer', function () {
    if ( ! is_product() ) return;
    echo <<<'TJSQALATE'
<script id="tjs-product-qa-late">
(function(){
var timer=0;
function clean(){
 document.querySelectorAll('.rtsb-col-grid.product,.rtsb-grid-item').forEach(function(item){
  var price=item.querySelector('.price');
  if(!price||(price.querySelector('del')&&price.querySelector('ins')))return;
  item.querySelectorAll('.rtsb-badge.index-sale,.onsale').forEach(function(badge){var group=badge.closest('.rtsb-promotion');(group||badge).remove()});
 });
}
clean();window.addEventListener('load',clean);window.setTimeout(clean,400);window.setTimeout(clean,1200);
new MutationObserver(function(){clearTimeout(timer);timer=setTimeout(clean,60)}).observe(document.documentElement,{childList:true,subtree:true});
})();
</script>
TJSQALATE;
}, 130 );


/* tjs-product-qa-final */
add_filter( 'woocommerce_structured_data_product', function ( $markup ) {
    if ( is_product() ) {
        $page_product = wc_get_product( get_queried_object_id() );
        if ( $page_product && tjs_is_quote_only_product( $page_product ) ) {
            unset( $markup['offers'] );
        }
    }
    return $markup;
}, PHP_INT_MAX );

add_action( 'wp', function () {
    if ( ! is_product() || ! function_exists( 'WC' ) ) return;
    $page_product = wc_get_product( get_queried_object_id() );
    if ( ! $page_product || ! tjs_is_quote_only_product( $page_product ) ) return;
    $woocommerce = WC();
    if ( $woocommerce && $woocommerce->structured_data ) {
        remove_action( 'woocommerce_single_product_summary', array( $woocommerce->structured_data, 'generate_product_data' ), 60 );
    }
}, 999 );

add_action( 'wp_footer', function () {
    if ( ! is_product() ) return;
    echo <<<'TJSQAFINAL'
<script id="tjs-product-qa-final">
(function(){
var timer=0;
function numberFrom(text){return parseFloat(String(text||'').replace(/[^0-9.,]/g,'').replace(/,/g,''))||0;}
function cleanCards(){
 document.querySelectorAll('.rtsb-col-grid.rtsb-product,.rtsb-grid-item').forEach(function(item){
  var card=item.matches('.rtsb-grid-item')?item:(item.querySelector('.rtsb-grid-item')||item);
  var amounts=Array.prototype.map.call(card.querySelectorAll('.woocommerce-Price-amount'),function(el){return numberFrom(el.textContent);});
  if(amounts.some(function(value){return value>0;})){
   card.querySelectorAll('.tjs-price-on-request,.tjs-price-request').forEach(function(el){el.remove();});
  }
  var price=card.querySelector('.price');
  var realSale=price&&price.querySelector('del')&&price.querySelector('ins');
  if(!realSale){
   card.querySelectorAll('.rtsb-tag-fill,.rtsb-badge.index-sale,.onsale').forEach(function(badge){
    if(!badge.matches('.onsale,.rtsb-badge.index-sale')&&!/^sale!?$/i.test((badge.textContent||'').trim()))return;
    var promotion=badge.closest('.rtsb-promotion');
    var listItem=badge.closest('li');
    if(promotion&&promotion.querySelectorAll('.rtsb-tag-fill,.rtsb-badge.index-sale,.onsale').length===1)promotion.remove();
    else (listItem||badge).remove();
   });
  }
 });
}
cleanCards();window.addEventListener('load',cleanCards);window.setTimeout(cleanCards,350);window.setTimeout(cleanCards,1200);
new MutationObserver(function(){clearTimeout(timer);timer=setTimeout(cleanCards,60);}).observe(document.documentElement,{childList:true,subtree:true});
})();
</script>
TJSQAFINAL;
}, 150 );


/* tjs-quote-schema-output-guard */
add_action( 'wp', function () {
    if ( ! is_product() || ! function_exists( 'WC' ) ) return;
    $page_product = wc_get_product( get_queried_object_id() );
    if ( ! $page_product || ! tjs_is_quote_only_product( $page_product ) ) return;
    $woocommerce = WC();
    if ( $woocommerce && $woocommerce->structured_data ) {
        remove_action( 'wp_footer', array( $woocommerce->structured_data, 'output_structured_data' ), 10 );
    }
}, PHP_INT_MAX );


/* tjs-audit-repairs-20261026 */

/* Keep empty catalogue destinations out of the public navigation. */
add_filter( 'wp_nav_menu_objects', function ( $items ) {
    /* 2026-11-19: once silver products are published, snippet 5386 "TJS Silver Section" shows and places the Silver links; until then it hides them too. */
    if ( function_exists( 'tjs_silver_has_products' ) && tjs_silver_has_products() ) {
        return $items;
    }
    foreach ( $items as $key => $item ) {
        if ( isset( $item->url ) && false !== stripos( $item->url, '/product-category/silver' ) ) {
            unset( $items[ $key ] );
        }
    }
    return $items;
}, 30 );

/* Give catalogue, category, account, cart and empty-result views one useful H1. */
function tjs_archive_heading_20261026() {
    if ( is_search() ) {
        return;
    }

    if ( is_shop() ) {
        $title = 'Shop fine jewellery';
        $eyebrow = 'THE JEWELS STORE';
    } elseif ( is_product_category() ) {
        $term = get_queried_object();
        $title = $term && ! is_wp_error( $term ) ? $term->name : 'Jewellery collection';
        $eyebrow = 'EXPLORE THE COLLECTION';
    } else {
        return;
    }

    printf(
        '<header class="tjs-page-heading tjs-archive-heading"><p>%s</p><h1>%s</h1></header>',
        esc_html( $eyebrow ),
        esc_html( $title )
    );
}
add_action( 'woocommerce_before_shop_loop', 'tjs_archive_heading_20261026', 1 );

add_action( 'woocommerce_before_account_navigation', function () {
    echo '<header class="tjs-page-heading"><p>YOUR ACCOUNT</p><h1>My Account</h1></header>';
}, 1 );

add_action( 'woocommerce_before_cart', function () {
    echo '<header class="tjs-page-heading"><p>YOUR SELECTION</p><h1>Shopping Cart</h1></header>';
}, 1 );

add_action( 'woocommerce_cart_is_empty', function () {
    echo '<header class="tjs-page-heading"><p>YOUR SELECTION</p><h1>Your cart is empty</h1></header>';
}, 1 );

/* Turn empty catalogue/search screens into useful recovery paths. */
add_action( 'wp', function () {
    remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );
} );

add_action( 'woocommerce_no_products_found', function () {
    if ( is_search() ) {
        $title = sprintf( 'No results for “%s”', get_search_query() );
        $copy  = 'Try a broader search or browse one of our most popular jewellery categories.';
    } elseif ( is_product_category( 'silver' ) ) {
        $title = 'Silver pieces are available by request';
        $copy  = 'Our online silver collection is being prepared. Contact our jewellery team for current designs and availability.';
    } else {
        $title = 'No pieces found';
        $copy  = 'Try another category or return to the complete collection.';
    }

    printf(
        '<section class="tjs-empty-results"><p>LET US HELP</p><h1>%s</h1><div>%s</div><nav aria-label="Continue shopping"><a href="%s">Shop all jewellery</a><a href="%s">Browse rings</a><a href="%s">Browse earrings</a><a href="%s">Ask on WhatsApp</a></nav></section>',
        esc_html( $title ),
        esc_html( $copy ),
        esc_url( wc_get_page_permalink( 'shop' ) ),
        esc_url( get_term_link( 'rings', 'product_cat' ) ),
        esc_url( get_term_link( 'earrings', 'product_cat' ) ),
        esc_url( 'https://wa.me/971506513677' )
    );
}, 20 );

/* Place quote-only products after genuinely priced pieces when sorting by price. */
add_filter( 'posts_clauses', function ( $clauses, $query ) {
    if ( is_admin() || empty( $_GET['orderby'] ) ) {
        return $clauses;
    }

    $orderby = sanitize_key( wp_unslash( $_GET['orderby'] ) );
    if ( ! in_array( $orderby, array( 'price', 'price-desc' ), true ) ) {
        return $clauses;
    }

    $post_type = $query->get( 'post_type' );
    $is_product_query = 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) ) || 'product_query' === $query->get( 'wc_query' ); /* category pages carry no post type */
    if ( ! $is_product_query ) {
        return $clauses;
    }

    global $wpdb;
    if ( false === strpos( $clauses['join'], 'tjs_sort_price' ) ) {
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS tjs_sort_price ON ({$wpdb->posts}.ID = tjs_sort_price.post_id AND tjs_sort_price.meta_key = '_price') ";
    }

    $direction = 'price-desc' === $orderby ? 'DESC' : 'ASC';
    $clauses['orderby'] = "CASE WHEN tjs_sort_price.meta_value IS NULL OR tjs_sort_price.meta_value = '' OR CAST(tjs_sort_price.meta_value AS DECIMAL(20,4)) <= 0 THEN 1 ELSE 0 END ASC, CAST(tjs_sort_price.meta_value AS DECIMAL(20,4)) {$direction}, {$wpdb->posts}.ID DESC";
    $clauses['groupby'] = ! empty( $clauses['groupby'] ) ? $clauses['groupby'] : "{$wpdb->posts}.ID";
    return $clauses;
}, 999, 2 );

/* Presentation and robust fallbacks for the ShopBuilder controls. */
add_action( 'wp_head', function () {
    ?>
    <style id="tjs-audit-repairs-20261026-css">
    .tjs-page-heading{width:min(1180px,calc(100% - 40px));margin:34px auto 24px;padding:28px 32px;border:1px solid rgba(5,100,91,.14);border-radius:20px;background:linear-gradient(135deg,#fffaf0 0%,#f5fbf9 100%);text-align:center}
    .tjs-page-heading p,.tjs-empty-results>p{margin:0 0 7px;color:#a87322;font-size:12px;font-weight:700;letter-spacing:.16em}
    .tjs-page-heading h1,.tjs-empty-results h1{margin:0;color:#064f49;font-size:clamp(32px,4vw,54px);line-height:1.08}
    .tjs-empty-results{width:min(900px,calc(100% - 40px));margin:32px auto 60px;padding:44px;border:1px solid rgba(5,100,91,.14);border-radius:24px;background:#fffaf0;text-align:center}
    .tjs-empty-results>div{max-width:620px;margin:14px auto 24px;color:#556b68;line-height:1.7}
    .tjs-empty-results nav{display:flex;flex-wrap:wrap;justify-content:center;gap:10px}
    .tjs-empty-results nav a{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:11px 18px;border:1px solid #086b62;border-radius:999px;color:#086b62;text-decoration:none;font-weight:700}
    .tjs-empty-results nav a:first-child{background:#086b62;color:#fff}
    .rtsb-product-filters.rtsb-ratings{display:none!important}
    .tjs-filter-hidden{display:none!important}
    @media(max-width:680px){.tjs-page-heading{width:calc(100% - 24px);margin:20px auto 18px;padding:22px 18px}.tjs-empty-results{width:calc(100% - 24px);margin:20px auto 40px;padding:30px 18px}.tjs-empty-results nav{flex-direction:column}.tjs-empty-results nav a{width:100%}}
    </style>
    <?php
}, 120 );

add_action( 'wp_footer', function () {
    ?>
    <script id="tjs-audit-repairs-20261026-js">
    (function(){
      function cleanFilters(){
        document.querySelectorAll('.rtsb-product-filters').forEach(function(block){
          var title=block.querySelector('.widget-title');
          if(!title||title.textContent.trim()!=='Filter by Prices')return;
          var sliders=block.querySelectorAll('input[type="range"],[role="slider"]');
          if(sliders.length<2)return;
          var first=parseFloat(sliders[0].value||sliders[0].getAttribute('aria-valuenow'));
          var second=parseFloat(sliders[1].value||sliders[1].getAttribute('aria-valuenow'));
          block.classList.toggle('tjs-filter-hidden',Number.isFinite(first)&&Number.isFinite(second)&&first===second);
        });
      }

      /* 24 Nov 2026: removed the label-click redirect that sent every filter click to a single-filter page (it blocked
         combining filters and the in-page update). ShopBuilder's own AJAX filtering now handles the clicks. */

      cleanFilters();
      window.addEventListener('load',cleanFilters);
      new MutationObserver(function(){window.clearTimeout(window.tjsFilterRepairTimer);window.tjsFilterRepairTimer=window.setTimeout(cleanFilters,80);}).observe(document.documentElement,{childList:true,subtree:true});
    })();
    </script>
    <?php
}, 160 );

/* tjs-cart-title-repair-20261026 */
add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_cart() || 525 === (int) get_queried_object_id() ) {
        return 'Shopping Cart | The Jewels Store UAE';
    }
    return $title;
}, 999 );


/* tjs-page-rewriter-20261210: one pass over the finished page. Replaces six separate rewriters (document headings, quote-only
   product schema, shop/category heading fallback, cart page title, and two copies of the search-heading clean-up). */
add_action( 'template_redirect', function () {
    if ( is_admin() ) {
        return;
    }

    $cart  = is_cart() || 525 === (int) get_queried_object_id();
    $quote = false;
    if ( is_product() ) {
        $page_product = wc_get_product( get_queried_object_id() );
        $quote        = $page_product && tjs_is_quote_only_product( $page_product );
    }

    ob_start( function ( $html ) use ( $cart, $quote ) {
        /* Shop and category pages: one heading. Search results: none (the results block prints its own). */
        $heading_tag = '<header class="tjs-page-heading tjs-archive-heading"';
        if ( is_search() ) {
            $html = preg_replace( '#<header class="tjs-page-heading tjs-archive-heading">.*?</header>#is', '', $html, 1 );
        } elseif ( ( is_shop() || is_product_category() ) && false === strpos( $html, $heading_tag ) ) {
            if ( is_shop() ) {
                $title   = 'Shop fine jewellery';
                $eyebrow = 'THE JEWELS STORE';
            } else {
                $term    = get_queried_object();
                $title   = $term && ! is_wp_error( $term ) ? $term->name : 'Jewellery collection';
                $eyebrow = 'EXPLORE THE COLLECTION';
            }
            $heading = sprintf( $heading_tag . '><p>%s</p><h1>%s</h1></header>', esc_html( $eyebrow ), esc_html( $title ) );
            $html    = preg_replace( '#(<div\b[^>]*id=["\x27]rtsb-builder-content["\x27][^>]*>)#i', '$1' . $heading, $html, 1 );
        }

        if ( $cart ) {
            $html = preg_replace( '#<title\b[^>]*>.*?</title>#is', '<title>Shopping Cart | The Jewels Store UAE</title>', $html, 1 );
        }

        /* Price-on-request products: no zero price in the product schema. */
        if ( $quote ) {
            $html = preg_replace_callback(
                '#(<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>)(.*?)</script>#is',
                function ( $matches ) {
                    $data = json_decode( trim( $matches[2] ), true );
                    if ( ! is_array( $data ) || ( $data['@type'] ?? '' ) !== 'Product' || ! isset( $data['offers'] ) || ! is_array( $data['offers'] ) ) {
                        return $matches[0];
                    }
                    $price = $data['offers']['price'] ?? null;
                    if ( $price === null || (float) $price !== 0.0 ) {
                        return $matches[0];
                    }
                    unset( $data['offers'] );
                    return $matches[1] . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
                },
                $html
            );
        }

        /* Headings: the site title in the header is not the page's H1. */
        $html = preg_replace_callback(
            '#<h1\b([^>]*)>(.*?)</h1>#is',
            function ( $matches ) {
                if ( false === stripos( $matches[1], 'site-title' ) ) {
                    return $matches[0];
                }
                return '<div' . $matches[1] . '>' . $matches[2] . '</div>';
            },
            $html,
            1
        );
        if ( is_page( 'contact-us' ) ) {
            $html = preg_replace( '#<h2([^>]*)>\s*Contact Information\s*</h2>#i', '<h1$1>Contact Information</h1>', $html, 1 );
            $html = str_replace( '>Send a message<', '>Speak with our jewellery team<', $html );
        }
        if ( is_404() ) {
            $html = preg_replace( '#<h2([^>]*\berror-title\b[^>]*)>(.*?)</h2>#is', '<h1$1>$2</h1>', $html, 1 );
        }
        return $html;
    } );
}, 2 ); /* after priority 0, so the category intro (5359) finds the heading this adds */


/* tjs-product-detail-meta-cleanup-live-20261027 */
add_action( 'wp_head', function () {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
    echo '<style id="tjs-product-detail-meta-cleanup-live">
    .single-product .elementor-widget-rtsb-product-categories,
    .single-product .elementor-widget-rtsb-product-meta .product_meta .posted_in,
    .single-product .elementor-widget-rtsb-product-meta .product_meta .tagged_as{display:none!important}
    .single-product .elementor-widget-rtsb-product-meta .product_meta{display:flex!important;align-items:center;flex-wrap:wrap;gap:8px 12px;margin-top:22px;padding:13px 16px;border:1px solid rgba(11,94,86,.16);border-radius:12px;background:#fbfaf6;color:#5c6461;line-height:1.45}
    .single-product .elementor-widget-rtsb-product-meta .product_meta .sku_wrapper{display:inline-flex!important;align-items:center;gap:8px;margin:0!important;font-size:13px;letter-spacing:.06em;text-transform:uppercase}
    .single-product .elementor-widget-rtsb-product-meta .product_meta .rtsb-meta-label{color:#767d79;font-weight:600}
    .single-product .elementor-widget-rtsb-product-meta .product_meta .sku{color:#083f3b;font-weight:700;letter-spacing:.04em}
    .single-product .elementor-widget-rtsb-social-share{margin-top:12px}
    .single-product .elementor-widget-rtsb-social-share .rtsb-social-share-container{display:flex;align-items:center;flex-wrap:wrap;gap:10px}
    .single-product .elementor-widget-rtsb-social-share .share-title{margin:0 4px 0 0!important;color:#67716d;font-size:13px;font-weight:600}
    .single-product .elementor-widget-rtsb-social-share .rtsb-social-share{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin:0!important;padding:0!important}
    .single-product .elementor-widget-rtsb-social-share .rtsb-share-item{margin:0!important}
    @media(max-width:767px){.single-product .elementor-widget-rtsb-product-meta .product_meta{margin-top:18px;padding:12px 14px}}
    </style>';
}, 175 );

/* tjs-variable-currency-consistency-live-20261027 */
add_filter( 'woocommerce_variable_price_html', function ( $html, $product ) {
    if ( is_admin() && ! wp_doing_ajax() ) {
        return $html;
    }
    if ( ! $product instanceof WC_Product_Variable ) {
        return $html;
    }

    $raw = $product->get_variation_prices( true );
    if ( empty( $raw['price'] ) ) {
        return $html;
    }

    $raw_prices = array_map( 'floatval', array_values( $raw['price'] ) );
    $raw_regular_prices = ! empty( $raw['regular_price'] )
        ? array_map( 'floatval', array_values( $raw['regular_price'] ) )
        : $raw_prices;

    $base_reference = min( $raw_prices );
    $converted_reference = (float) $product->get_price();
    if ( $base_reference <= 0 || $converted_reference <= 0 ) {
        return $html;
    }

    $rate = $converted_reference / $base_reference;
    $prices = array_map(
        static function ( $price ) use ( $rate ) {
            return (float) $price * $rate;
        },
        $raw_prices
    );
    $regular_prices = array_map(
        static function ( $price ) use ( $rate ) {
            return (float) $price * $rate;
        },
        $raw_regular_prices
    );

    $min_price = min( $prices );
    $max_price = max( $prices );
    $min_regular = min( $regular_prices );
    $max_regular = max( $regular_prices );

    if ( abs( $min_price - $max_price ) > 0.00001 ) {
        $html = wc_format_price_range( $min_price, $max_price );
    } elseif (
        $product->is_on_sale()
        && abs( $min_regular - $max_regular ) <= 0.00001
        && $min_regular > $min_price
    ) {
        $html = wc_format_sale_price(
            wc_price( $min_regular ),
            wc_price( $min_price )
        );
    } else {
        $html = wc_price( $min_price );
    }

    return $html . $product->get_price_suffix();
}, 9999, 2 );

add_filter( 'woocommerce_available_variation', function ( $data, $product, $variation ) {
    if ( is_admin() && ! wp_doing_ajax() ) {
        return $data;
    }
    if ( ! isset( $data['display_price'], $data['display_regular_price'] ) ) {
        return $data;
    }

    $price = (float) $data['display_price'];
    $regular_price = (float) $data['display_regular_price'];
    if ( $price <= 0 ) {
        return $data;
    }

    if ( $regular_price > $price + 0.00001 ) {
        $price_html = wc_format_sale_price(
            wc_price( $regular_price ),
            wc_price( $price )
        );
    } else {
        $price_html = wc_price( $price );
    }

    $data['price_html'] = '<span class="price">'
        . $price_html
        . $variation->get_price_suffix()
        . '</span>';

    return $data;
}, 9999, 3 );

/* tjs-spec-unit-cleanup-live-20261027 */
add_action( 'admin_init', function () {
    if ( ! current_user_can( 'manage_woocommerce' ) || get_option( 'tjs_spec_unit_cleanup_20261027' ) ) {
        return;
    }

    $updated_count = 0;
    foreach ( array( 3991, 3996, 3989, 3987 ) as $product_id ) {
        $excerpt = get_post_field( 'post_excerpt', $product_id, 'raw' );
        if ( ! is_string( $excerpt ) || '' === $excerpt ) {
            continue;
        }

        $corrected = preg_replace(
            array(
                '~(<strong>(?:Total\s+)?Diamond Wt</strong>:\s*[0-9.]+)g\b~i',
                '~(<strong>Total Stone Wt</strong>:\s*[0-9.]+)g\b~i',
                '~<strong>Total Store Wt</strong>:\s*([0-9.]+)(?:g|ct)?\b~i',
            ),
            array(
                '$1ct',
                '$1ct',
                '<strong>Total Stone Wt</strong>: $1ct',
            ),
            $excerpt
        );

        if ( $corrected !== $excerpt ) {
            wp_update_post( array(
                'ID'           => $product_id,
                'post_excerpt' => $corrected,
            ) );
            clean_post_cache( $product_id );
            $updated_count++;
        }
    }

    update_option(
        'tjs_spec_unit_cleanup_20261027',
        array( 'count' => $updated_count, 'time' => time() ),
        false
    );
} );


/* tjs-shopbuilder-json-repair-live-20261027
 * ShopBuilder escapes apostrophes as \' inside data-rtsb-filter JSON.
 * JSON.parse rejects that sequence, so normalize only those filter attributes
 * before ShopBuilder's footer scripts initialize.
 */
add_action( 'wp_footer', function () {
    if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
        return;
    }

    $repair_script = <<<'HTML'
<script id="tjs-shopbuilder-json-repair">
(function () {
    document.querySelectorAll('[data-rtsb-filter]').forEach(function (node) {
        var raw = node.getAttribute('data-rtsb-filter');
        if (raw && raw.indexOf("\\'") !== -1) {
            node.setAttribute('data-rtsb-filter', raw.replace(/\\'/g, "'"));
        }
    });
}());
</script>
HTML;
    echo $repair_script; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 1 );


/* tjs-shop-sticky-filter-live-20261028
 * Keep ShopBuilder filters available while visitors browse a long catalogue.
 * Desktop only; mobile keeps its existing off-canvas filter behavior.
 */
add_action( 'wp_head', function () {
    /* 24 Dec 2026: the new filter bar (6698) stays at the top of the list; owner: "put it somewhere that it doesnt cover up content" */
    if ( ( function_exists( 'tjs_nf_on' ) && tjs_nf_on() ) || ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
        return;
    }

    echo <<<'HTML'
<style id="tjs-shop-sticky-filter">
@media (min-width: 1025px) {
    body.woocommerce.archive {
        overflow-x: clip !important;
        overflow-y: visible !important;
    }

    body.woocommerce.archive .elementor-element-df2ea54 {
        position: sticky !important;
        top: 96px !important;
        align-self: flex-start !important;
        z-index: 40 !important;
    }

    body.woocommerce.archive .elementor-element-df2ea54 .rtsb-archive-filters {
        max-height: calc(100vh - 116px) !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        padding-right: 8px;
    }

    body.logged-in.admin-bar.woocommerce.archive .elementor-element-df2ea54 {
        top: 128px !important;
    }

    body.logged-in.admin-bar.woocommerce.archive .elementor-element-df2ea54 .rtsb-archive-filters {
        max-height: calc(100vh - 148px) !important;
    }
}

@media (max-width: 1024px) {
    body.woocommerce.archive .elementor-element-df2ea54 {
        position: relative !important;
        top: auto !important;
        z-index: auto !important;
    }

    body.woocommerce.archive .elementor-element-df2ea54 .rtsb-archive-filters {
        max-height: none !important;
        overflow: visible !important;
        padding-right: 0;
    }
}
</style>
HTML;
}, 99 );

// tjs-cart-fragment-sync-live-20261028
add_action( 'wp_footer', function () {
    if ( is_admin() || ! class_exists( 'WooCommerce' ) ) return;
    echo <<<'TJS_CART_SYNC'
<script id="tjs-cart-fragment-sync-live-20261028">
(function ($) {
    if (!$ || window.tjsCartFragmentSync) return;
    window.tjsCartFragmentSync = true;
    var lastRefresh = 0;
    var refreshTimer = 0;
    function refreshCartState() {
        if (document.visibilityState === 'hidden') return;
        window.clearTimeout(refreshTimer);
        refreshTimer = window.setTimeout(function () {
            var now = Date.now();
            if (now - lastRefresh < 2500) return;
            lastRefresh = now;
            $(document.body).trigger('wc_fragment_refresh');
        }, 180);
    }
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') refreshCartState();
    });
    window.addEventListener('focus', refreshCartState);
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) refreshCartState();
    });
    window.addEventListener('storage', function (event) {
        if (event.key && /wc_cart_hash|wc_fragments/.test(event.key)) refreshCartState();
    });
})(window.jQuery);
</script>
TJS_CART_SYNC;
}, 190 );


// tjs-mobile-shop-layout-live-20261028
add_action( 'wp_footer', function () {
    if ( is_admin() ) return;
    echo <<<'TJS_MOBILE_SHOP'
<style id="tjs-mobile-shop-layout-live-20261028">
@media (max-width: 767px) {
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 {
        grid-auto-rows: auto !important;
        gap: 18px 12px !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 > .rtsb-col-grid {
        height: auto !important;
        min-height: 0 !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-grid-item,
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-content {
        height: auto !important;
        min-height: 0 !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-swatches {
        display: none !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-content {
        justify-content: flex-start !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .product-price {
        margin-top: 12px !important;
    }
}
@media (max-width: 480px) {
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 16px !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-grid-item {
        display: grid !important;
        grid-template-columns: minmax(130px, 42%) minmax(0, 1fr) !important;
        min-height: 210px !important;
        overflow: hidden !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-img,
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-img figure,
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-img-link {
        width: 100% !important;
        height: 100% !important;
        min-height: 210px !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-image {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-content {
        padding: 18px 14px !important;
        justify-content: center !important;
        align-items: flex-start !important;
        text-align: left !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-title-wrapper,
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .product-price {
        width: 100% !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .rtsb-product-title-wrapper {
        margin: 8px 0 0 !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .product-title {
        margin: 0 !important;
        font-size: 15px !important;
        line-height: 1.35 !important;
    }
    body.woocommerce-shop .rtsb-row.rtsb-grid-layout1 .price {
        justify-content: flex-start !important;
    }
}
</style>
<script id="tjs-search-label-decode-live-20261028">
(function () {
    function decodeSearchLabels() {
        document.querySelectorAll('.filter-item [data-filter-name="search"]').forEach(function (remove) {
            var item = remove.closest('.filter-item');
            if (!item) return;
            Array.prototype.forEach.call(item.childNodes, function (node) {
                if (node.nodeType !== 3 || node.nodeValue.indexOf('%') === -1) return;
                try { node.nodeValue = decodeURIComponent(node.nodeValue.replace(/\+/g, ' ')); } catch (e) {}
            });
            try {
                var rawValue = (remove.dataset.filterValue || '').replace(/\+/g, ' ');
                remove.title = 'Remove ' + decodeURIComponent(rawValue);
            } catch (e) {}
        });
    }

    function startSearchLabelRepair() {
        decodeSearchLabels();
        var host = document.querySelector('.rtsb-active-filters-wrapper') || document.body;
        new MutationObserver(function (mutations) {
            if (mutations.some(function (mutation) { return mutation.addedNodes.length; })) {
                decodeSearchLabels();
            }
        }).observe(host, { childList: true, subtree: true });
        window.addEventListener('load', decodeSearchLabels, { once: true });
        if (window.jQuery) window.jQuery(document).ajaxComplete(decodeSearchLabels);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startSearchLabelRepair, { once: true });
    } else {
        startSearchLabelRepair();
    }
})();
</script>
TJS_MOBILE_SHOP;
}, 191 );

/* TJS header wishlist link repair: route the theme icon to the Wishlist page. */
add_action( 'wp_footer', function () {
    $wishlist_url = get_permalink( 14 );
    if ( ! $wishlist_url ) {
        $wishlist_url = home_url( '/wishlist/' );
    }
    ?>
    <script id="tjs-header-wishlist-link-repair">
    (function () {
        function repairWishlistLinks() {
            document.querySelectorAll('a[aria-label="Wishlist"]').forEach(function (link) {
                if (link.getAttribute('href') === '#') {
                    link.setAttribute('href', <?php echo wp_json_encode( esc_url( $wishlist_url ) ); ?>);
                }
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', repairWishlistLinks, { once: true });
        } else {
            repairWishlistLinks();
        }
    })();
    </script>
    <?php
}, 192 );


/* TJS ShopBuilder sale-filter route repair — 2026-10-29. */
add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'tjs_sale_filter';
    return $vars;
} );

add_action( 'init', function () {
    add_rewrite_rule(
        '^shop/sale_filter/(onsale|regular)/?$',
        'index.php?post_type=product&tjs_sale_filter=$matches[1]',
        'top'
    );

    if ( ! get_option( 'tjs_sale_filter_rewrite_20261029' ) ) {
        flush_rewrite_rules( false );
        update_option( 'tjs_sale_filter_rewrite_20261029', 1, false );
    }
}, 20 );

add_action( 'pre_get_posts', function ( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'product' ) ) {
        return;
    }

    $filter = get_query_var( 'tjs_sale_filter' );
    if ( ! in_array( $filter, array( 'onsale', 'regular' ), true ) ) {
        return;
    }

    $sale_ids = array_values( array_unique( array_map( 'absint', wc_get_product_ids_on_sale() ) ) );
    if ( 'onsale' === $filter ) {
        $query->set( 'post__in', $sale_ids ? $sale_ids : array( 0 ) );
        return;
    }

    if ( $sale_ids ) {
        $excluded = array_values( array_unique( array_merge( (array) $query->get( 'post__not_in' ), $sale_ids ) ) );
        $query->set( 'post__not_in', $excluded );
    }
} );

add_filter( 'document_title_parts', function ( $parts ) {
    $filter = get_query_var( 'tjs_sale_filter' );
    if ( 'onsale' === $filter ) {
        $parts['title'] = 'Jewellery on sale';
    } elseif ( 'regular' === $filter ) {
        $parts['title'] = 'Regular-price jewellery';
    }
    return $parts;
}, 30 );


/* tjs-header-stack-and-archive-

/* tjs-header-stack-and-archive-spacing-20261104 */
add_action( 'wp_head', function () {
    echo <<<'HTML'
<style id="tjs-header-stack-and-archive-spacing">
body:not(.home) .tjs-announcement {
    display: none !important;
}
body:not(.home) #tjsDeliveryPromise {
    margin-top: 76px !important;
}
body:not(.home) .fixed-header-space {
    display: none !important;
    height: 0 !important;
}
body.woocommerce:not(.home) #content.site-content {
    padding-top: 16px !important;
}
body.woocommerce:not(.home) .tjs-archive-heading {
    margin-top: 0 !important;
}
@media (max-width: 782px) {
    body:not(.home) #tjsDeliveryPromise {
        margin-top: 72px !important;
    }
    body.woocommerce:not(.home) #content.site-content {
        padding-top: 12px !important;
    }
}
</style>
HTML;
}, 99 );


/* tjs-shop-heading-and-currency-20261104 */
add_action( 'wp', function () {
    if ( function_exists( 'tjs_archive_heading_20261026' ) ) {
        remove_action( 'woocommerce_before_shop_loop', 'tjs_archive_heading_20261026', 1 );
        add_action( 'woocommerce_before_main_content', 'tjs_archive_heading_20261026', 25 );
    }
}, 99 );

add_action( 'wp_head', function () {
    echo <<<'HTML'
<style id="tjs-shop-currency-label-fix">
.woocommerce .price .woocommerce-Price-currencySymbol {
    display: inline !important;
    width: auto !important;
    height: auto !important;
    margin-left: .35em !important;
    font-size: .72em !important;
    font-weight: 700 !important;
    line-height: inherit !important;
    letter-spacing: .05em !important;
    vertical-align: baseline !important;
}
</style>
HTML;
}, 100 );


/* tjs-shop-heading-currency-robust-20261104 */
add_action( 'wp_head', function () {
    echo <<<'HTML'
<style id="tjs-shop-currency-label-robust">
html body.tjs-currency-aed.tjs-aed-now:not(#tjs-z):not(.tjs-z):not(tjs-z) .woocommerce-Price-currencySymbol {
    display: inline !important;
    width: auto !important;
    height: auto !important;
    margin-left: .35em !important;
    font-size: .72em !important;
    font-weight: 700 !important;
    line-height: inherit !important;
    letter-spacing: .05em !important;
    vertical-align: baseline !important;
}
</style>
HTML;
}, 110 );

add_action( 'wp_footer', function () {
    if ( is_shop() ) {
        $title = 'Shop fine jewellery';
        $eyebrow = 'THE JEWELS STORE';
    } elseif ( is_product_category() ) {
        $term = get_queried_object();
        $title = $term && ! is_wp_error( $term ) ? $term->name : 'Jewellery collection';
        $eyebrow = 'EXPLORE THE COLLECTION';
    } else {
        return;
    }

    $payload = wp_json_encode( array( 'title' => $title, 'eyebrow' => $eyebrow ) );
    printf( '<script id="tjs-archive-heading-fallback">(function(d){function mount(){var root=document.querySelector(".rtsb-builder-content");if(!root||root.querySelector(".tjs-archive-heading")){return;}var header=document.createElement("header");header.className="tjs-page-heading tjs-archive-heading";var eyebrow=document.createElement("p");eyebrow.textContent=d.eyebrow;var heading=document.createElement("h1");heading.textContent=d.title;header.appendChild(eyebrow);header.appendChild(heading);root.insertBefore(header,root.firstChild);}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",mount);}else{mount();}})(%s);</script>', $payload );
}, 99 );


/* tjs-search-results-and-product-header-20261105 */
add_action( 'wp_head', function () {
    echo <<<'HTML'
<style id="tjs-product-header-search-visibility">
@media (min-width: 992px) {
    body.single-product .rt-header-bottom .rt-shop-icons .item-icon.rt-search {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 44px !important;
        height: 43px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 1px solid #ad7b36 !important;
        border-radius: 50% !important;
        background: #e7d4ae !important;
        box-shadow: 0 2px 8px rgba(7, 61, 54, .10) !important;
        cursor: pointer !important;
    }
}
</style>
HTML;
}, 120 );

add_action( 'wp_footer', function () {
    if ( ! is_search() ) {
        return;
    }
    echo '<script id="tjs-search-duplicate-heading-fix">(function(){function clean(){var root=document.querySelector(".rtsb-builder-content");if(!root){return;}var duplicate=root.querySelector(":scope > .tjs-archive-heading");if(duplicate){duplicate.remove();}}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",clean);}else{clean();}})();</script>';
}, 120 );


/* tjs-product-search-specificity-20261105 */
add_action( 'wp_head', function () {
    echo <<<'HTML'
<style id="tjs-product-search-specificity-fix">
@media (min-width: 992px) {
    body.single-product #masthead .rt-header-bottom .rt-shop-icons .item-icon.rt-search {
        display: flex !important;
    }
}
</style>
HTML;
}, 130 );


/* tjs-empty-wishlist-ux-20261105 */
add_action( 'wp_head', function () {
    if ( ! is_page( 'wishlist' ) ) {
        return;
    }
    echo <<<'HTML'
<style id="tjs-empty-wishlist-ux">
.rtsb-wishlist-table.tjs-wishlist-empty {
    width: min(760px, calc(100% - 32px)) !important;
    margin: 0 auto 72px !important;
    border: 0 !important;
    background: transparent !important;
}
.rtsb-wishlist-table.tjs-wishlist-empty thead {
    display: none !important;
}
.rtsb-wishlist-table.tjs-wishlist-empty tbody,
.rtsb-wishlist-table.tjs-wishlist-empty tr,
.rtsb-wishlist-table.tjs-wishlist-empty td {
    display: block !important;
    width: 100% !important;
}
.rtsb-wishlist-table.tjs-wishlist-empty .rtsb-wl-empty-text {
    padding: 44px 24px !important;
    border: 1px solid rgba(8, 92, 84, .14) !important;
    border-radius: 22px !important;
    background: #fffdf8 !important;
    box-shadow: 0 16px 36px rgba(20, 42, 38, .07) !important;
    text-align: center !important;
}
.tjs-wishlist-empty-title {
    display: block;
    margin-bottom: 8px;
    color: #083d36;
    font-family: Georgia, serif;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    line-height: 1.15;
}
.tjs-wishlist-empty-copy {
    display: block;
    max-width: 520px;
    margin: 0 auto 24px;
    color: #60706c;
    line-height: 1.65;
}
.tjs-wishlist-empty-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    padding: 0 26px;
    border-radius: 999px;
    background: #0b6f67;
    color: #fff !important;
    font-size: .82rem;
    font-weight: 800;
    letter-spacing: .06em;
    text-decoration: none !important;
}
</style>
HTML;
}, 140 );

add_action( 'wp_footer', function () {
    if ( ! is_page( 'wishlist' ) ) {
        return;
    }
    $shop_url = esc_url( wc_get_page_permalink( 'shop' ) );
    printf( '<script id="tjs-empty-wishlist-content">(function(){function enhance(){var empty=document.querySelector(".rtsb-wl-empty-text");if(!empty){return;}var table=empty.closest("table");if(table){table.classList.add("tjs-wishlist-empty");}empty.innerHTML="<strong class=\"tjs-wishlist-empty-title\">Your wishlist is empty.</strong><span class=\"tjs-wishlist-empty-copy\">Save the pieces you love and return to them whenever you are ready.</span><a class=\"tjs-wishlist-empty-action\" href=\"%s\">DISCOVER JEWELLERY</a>";}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",enhance);}else{enhance();}})();</script>', $shop_url );
}, 140 );


/* tjs-mobile-home-spacing-and-utility-separation-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-mobile-home-spacing-and-utility-separation">@media (max-width:767px){html body.home #tjsDeliveryPromise{display:none!important}html body.home .fixed-header-space{height:72px!important}html body .tjs-utility-dock-backdrop{display:none!important}html body #tjsWhatsappFloat,html body.elementor-page-1317 a#tjsWhatsappFloat{right:14px!important;bottom:16px!important}}</style>'; }, 999 );

/* tjs-footer-copyright-visible-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-footer-copyright-visible">html body footer.site-footer .elementor-element-48979ca p{margin:0!important;color:#fff9f0!important;font-family:Manrope,Arial,sans-serif!important;font-size:12px!important;font-weight:500!important;line-height:1.6!important;letter-spacing:.01em!important}html body footer.site-footer .elementor-element-48979ca p::before{content:none!important;display:none!important}</style>'; }, 1000 );

/* tjs-footer-copyright-home-specificity-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-footer-copyright-home-specificity">html body.page-id-1317 #page footer.site-footer .elementor-element-48979ca p{margin:0!important;color:#fff9f0!important;font-family:Manrope,Arial,sans-serif!important;font-size:12px!important;font-weight:500!important;line-height:1.6!important;letter-spacing:.01em!important}html body.page-id-1317 #page footer.site-footer .elementor-element-48979ca p::before,html body.page-id-1317 #page footer.site-footer .elementor-element-48979ca p::after{content:none!important;display:none!important}</style>'; }, 1001 );

/* tjs-mobile-sticky-shop-filter-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-mobile-sticky-shop-filter">@media (max-width:767px){html body.woocommerce.archive.woocommerce-shop{overflow-x:clip!important;overflow-y:visible!important}html body.woocommerce.archive.woocommerce-shop .elementor-element-df2ea54{position:sticky!important;top:calc(72px + var(--wp-admin--admin-bar--height,0px) + 8px)!important;z-index:9990!important;align-self:flex-start!important;background:#fff9f0!important;border-radius:16px!important;box-shadow:0 10px 28px rgba(4,59,53,.12)!important}html body.woocommerce.archive.woocommerce-shop .elementor-element-909fc80{position:relative!important;top:auto!important;z-index:auto!important}html body.woocommerce.archive.woocommerce-shop .elementor-element-909fc80 .rtsb-archive-filters{margin:0!important}html body.woocommerce.archive.woocommerce-shop .rtsb-archive-filters-wrapper{max-height:calc(100vh - 224px - var(--wp-admin--admin-bar--height,0px))!important;overflow-y:auto!important;overscroll-behavior:contain!important}}</style>'; }, 1002 );

/* tjs-mobile-quick-buy-price-a11y-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-mobile-quick-buy-price-a11y">(function(){function clean(){document.querySelectorAll(".tjs-mobile-conversion__copy strong").forEach(function(target){var amount=target.querySelector("ins .woocommerce-Price-amount")||target.querySelector(".woocommerce-Price-amount");if(!amount)return;var clone=amount.cloneNode(true);clone.querySelectorAll(".woocommerce-Price-currencySymbol").forEach(function(node){node.remove();});var value=(clone.textContent||"").trim().replace(/\s+/g," ");var symbol=amount.querySelector(".woocommerce-Price-currencySymbol");var code="AED";target.querySelectorAll(".screen-reader-text:not(.tjs-quick-price-a11y)").forEach(function(node){node.setAttribute("aria-hidden","true");});var exact=target.querySelector(".tjs-quick-price-a11y");if(!exact){exact=document.createElement("span");exact.className="screen-reader-text tjs-quick-price-a11y";target.appendChild(exact);}var label="Price "+value+" "+code;if(exact.textContent!==label){exact.textContent=label;}});}clean();new MutationObserver(clean).observe(document.body,{childList:true,subtree:true});})();</script>'; }, 1402 );
/* tjs-mobile-quick-buy-single-price-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-mobile-quick-buy-single-price">@media (max-width:767px){.tjs-mobile-conversion__copy strong>del{display:none!important}.tjs-mobile-conversion__copy strong>ins{text-decoration:none!important}.tjs-mobile-conversion__copy strong>ins .woocommerce-Price-amount{display:inline-flex!important}}</style>'; }, 1003 );
/* tjs-desktop-header-home-match-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-home-match">@media (min-width:1024px){html body .tjs-announcement{display:flex!important}html body #tjsDeliveryPromise{display:none!important}html body:not(.home) #masthead img.custom-logo{max-height:60px!important;height:auto!important;width:auto!important}html body:not(.home) #masthead .rt-header-bottom .top-right-content{flex:0 0 auto!important;width:auto!important}html body:not(.home) #masthead .rt-header-bottom .rt-header-cat-inner{width:auto!important}html body:not(.home) #header-search{flex:0 0 46px!important;width:46px!important;max-width:46px!important;transition:width .25s ease,max-width .25s ease,flex-basis .25s ease!important}html body:not(.home) #header-search .header-search-wrap,html body:not(.home) #header-search .rt-search-box-wrap,html body:not(.home) #header-search .rt-input-group{width:100%!important}html body:not(.home) #header-search .product-search-form{width:100%!important;padding:0!important;opacity:0!important;pointer-events:none!important;border-color:transparent!important;transition:opacity .18s ease,padding .25s ease,border-color .25s ease!important}html body:not(.home) #header-search .input-group-append{width:46px!important;right:0!important}html body:not(.home) #header-search .search-btn{width:44px!important;height:44px!important;border-radius:50%!important;box-shadow:0 5px 15px rgba(4,59,53,.14)!important}html body:not(.home) #header-search:hover,html body:not(.home) #header-search:focus-within{flex-basis:260px!important;width:260px!important;max-width:260px!important}html body:not(.home) #header-search:hover .product-search-form,html body:not(.home) #header-search:focus-within .product-search-form{padding:0 58px 0 18px!important;opacity:1!important;pointer-events:auto!important;border-color:#d8caa8!important}}</style>'; }, 1004 );
/* tjs-desktop-header-home-match-correction-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-home-match-correction">@media (min-width:1024px){html body:not(.home) #page>.tjs-announcement{display:flex!important}html body:not(.home) #masthead #rt-site-logo{max-height:80px!important;height:auto!important;width:auto!important}}</style>'; }, 1005 );
/* tjs-desktop-header-home-layout-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-home-layout">@media (min-width:1024px){html body:not(.home) #masthead{top:var(--wp-admin--admin-bar--height,0px)!important}html body:not(.home) #tjsDeliveryPromise{display:flex!important}html body:not(.home) .fixed-header-space{display:block!important;height:74px!important}html body:not(.home) #masthead #rt-site-logo{width:240px!important;max-width:240px!important;height:80px!important;max-height:80px!important;object-fit:contain!important}}</style>'; }, 1006 );
/* tjs-desktop-header-home-runtime-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-home-runtime">(function(){if(document.body.classList.contains("home"))return;function sync(){var desktop=window.matchMedia("(min-width:1024px)").matches;var mast=document.getElementById("masthead"),logo=document.getElementById("rt-site-logo"),delivery=document.getElementById("tjsDeliveryPromise"),space=document.querySelector(".fixed-header-space");if(!desktop){[mast,logo,delivery,space].forEach(function(e){if(e)e.removeAttribute("style");});return;}if(mast)mast.style.setProperty("top","var(--wp-admin--admin-bar--height, 0px)","important");if(logo){var lw=window.matchMedia("(max-width:1024px)").matches?["190px","64px"]:["240px","80px"];logo.style.setProperty("width",lw[0],"important");logo.style.setProperty("max-width",lw[0],"important");logo.style.setProperty("height",lw[1],"important");logo.style.setProperty("max-height",lw[1],"important");}if(delivery)delivery.style.setProperty("display","none","important");if(space){space.style.setProperty("display","block","important");space.style.setProperty("height","74px","important");}}sync();window.addEventListener("resize",sync,{passive:true});})();</script>'; }, 1404 );
/* tjs-desktop-header-home-guard-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-home-guard">(function(){if(document.body.classList.contains("home")||!window.matchMedia("(min-width:1024px)").matches)return;var mast=document.getElementById("masthead"),logo=document.getElementById("rt-site-logo"),delivery=document.getElementById("tjsDeliveryPromise"),space=document.querySelector(".fixed-header-space");function set(e,p,v){if(e&&(e.style.getPropertyValue(p)!==v||e.style.getPropertyPriority(p)!=="important"))e.style.setProperty(p,v,"important");}function sync(){set(mast,"top","var(--wp-admin--admin-bar--height, 0px)");var lw=window.matchMedia("(max-width:1024px)").matches?["190px","64px"]:["240px","80px"];set(logo,"width",lw[0]);set(logo,"max-width",lw[0]);set(logo,"height",lw[1]);set(logo,"max-height",lw[1]);set(delivery,"display","none");set(space,"display","block");set(space,"height","74px");}sync();[mast,logo,delivery,space].forEach(function(e){if(e)new MutationObserver(sync).observe(e,{attributes:true,attributeFilter:["style","class"]});});})();</script>'; }, 1405 );
/* tjs-desktop-header-hide-duplicate-strip-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-hide-duplicate-strip">@media (min-width:1024px){html body:not(.home) #page>#tjsDeliveryPromise{display:none!important}}</style>'; }, 1007 );
/* tjs-desktop-header-single-search-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-single-search">@media (min-width:1024px){html body:not(.home) #masthead .item-icon.rt-search{display:none!important}}</style>'; }, 1008 );
/* tjs-desktop-header-single-search-guard-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-single-search-guard">(function(){if(document.body.classList.contains("home")||!window.matchMedia("(min-width:1024px)").matches)return;var e=document.querySelector("#masthead .item-icon.rt-search");if(!e)return;function hide(){if(e.style.getPropertyValue("display")!=="none"||e.style.getPropertyPriority("display")!=="important")e.style.setProperty("display","none","important");}hide();new MutationObserver(hide).observe(e,{attributes:true,attributeFilter:["style","class"]});})();</script>'; }, 1406 );
/* tjs-desktop-header-search-restore-20261105 */ add_action( 'wp_head', function () { echo '<style id="tjs-desktop-header-search-restore">@media (min-width:1024px){html body:not(.home) #masthead .header-top-content .rt-shop-icons .item-icon.rt-search[data-tjs-search-restored="1"]{display:flex!important;align-items:center!important;justify-content:center!important;width:44px!important;height:44px!important;margin:0!important;padding:0!important;border:0!important;border-radius:50%!important;background:#fff!important;box-shadow:0 5px 15px rgba(4,59,53,.14)!important;cursor:pointer!important}html body:not(.home) #masthead .rt-header-bottom .top-right-content>#header-search{display:none!important}}</style>'; }, 1009 );
/* tjs-desktop-header-search-runtime-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-search-runtime">(function(){if(document.body.classList.contains("home")||!window.matchMedia("(min-width:1024px)").matches)return;var old=document.querySelector("#masthead .header-top-content .rt-shop-icons .item-icon.rt-search");if(!old)return;var fresh=old.cloneNode(true);fresh.removeAttribute("style");fresh.setAttribute("data-tjs-search-restored","1");old.parentNode.replaceChild(fresh,old);function panel(){return document.querySelector("#masthead > #header-search");}function openSearch(){var p=panel();if(!p)return;p.classList.add("open");var input=p.querySelector("input[type=search]");if(input)setTimeout(function(){input.focus();},40);}function closeSearch(){var p=panel();if(p)p.classList.remove("open");}fresh.addEventListener("click",openSearch);fresh.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();openSearch();}});var close=panel()&&panel().querySelector(".close");if(close)close.addEventListener("click",closeSearch);})();</script>'; }, 1407 );

/* tjs-desktop-header-search-native-click-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-search-native-click">(function(){if(document.body.classList.contains("home")||!window.matchMedia("(min-width:1024px)").matches)return;var old=document.querySelector("#masthead .header-top-content .rt-shop-icons .item-icon.rt-search[data-tjs-search-restored]");if(!old)return;var fresh=old.cloneNode(true);fresh.removeAttribute("style");fresh.setAttribute("data-tjs-search-restored","1");old.parentNode.replaceChild(fresh,old);fresh.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();fresh.click();}});})();</script>'; }, 1409 );