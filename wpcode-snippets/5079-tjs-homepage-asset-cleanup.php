/**
 * Remove WPUF/editor assets that are not used on the public homepage.
 * Scoped to the front page only so account and form pages remain untouched.
 */
function tjs_homepage_unused_script_handles() {
    return [
        'wpuf-elementor-frontend-forms', 'wpuf-account', 'wpuf-billing-address',
        'wpuf-upload', 'wpuf-frontend-form', 'wpuf-subscriptions',
        'wpuf-sweetalert2', 'moxiejs', 'plupload', 'plupload-handlers',
        'clipboard', 'wp-tinymce-root', 'wp-tinymce', 'editor', 'wplink',
        'thickbox', 'media-upload', 'shortcode',
    ];
}

function tjs_homepage_unused_style_handles() {
    $handles = [
        'wpuf-elementor-frontend-forms', 'wpuf-account', 'wpuf-sweetalert2',
        'wpuf-jquery-ui', 'thickbox',
    ];

    if ( ! is_user_logged_in() ) {
        $handles[] = 'dashicons';
    }

    return $handles;
}

function tjs_remove_unused_homepage_assets() {
    if ( is_admin() || ! is_front_page() ) {
        return;
    }

    foreach ( tjs_homepage_unused_script_handles() as $handle ) {
        wp_dequeue_script( $handle );
    }

    foreach ( tjs_homepage_unused_style_handles() as $handle ) {
        wp_dequeue_style( $handle );
    }
}

function tjs_filter_unused_homepage_scripts( $handles ) {
    if ( is_admin() || ! is_front_page() ) {
        return $handles;
    }

    return array_values( array_diff( $handles, tjs_homepage_unused_script_handles() ) );
}

function tjs_filter_unused_homepage_styles( $handles ) {
    if ( is_admin() || ! is_front_page() ) {
        return $handles;
    }

    return array_values( array_diff( $handles, tjs_homepage_unused_style_handles() ) );
}

add_action( 'wp_enqueue_scripts', 'tjs_remove_unused_homepage_assets', PHP_INT_MAX );
add_action( 'wp_footer', 'tjs_remove_unused_homepage_assets', 19 );
add_filter( 'print_scripts_array', 'tjs_filter_unused_homepage_scripts', PHP_INT_MAX );
add_filter( 'print_styles_array', 'tjs_filter_unused_homepage_styles', PHP_INT_MAX );

/** Correct the homepage heading hierarchy without changing the visible design. */
function tjs_rewrite_homepage_headings( $html ) {
    $html = preg_replace(
        '~<h1([^>]*class="[^"]*\bsite-title\b[^"]*"[^>]*)>(.*?)</h1>~is',
        '<div$1>$2</div>',
        $html,
        1
    );

    $html = preg_replace(
        '~<h2([^>]*class="[^"]*\bmain-title\b[^"]*"[^>]*)>\s*Jewellery for every version of you\.\s*</h2>~is',
        '<h1$1>Jewellery for every version of you.</h1>',
        $html,
        1
    );

    return str_replace(
        '<h1 id="link-modal-title">Insert/edit link</h1>',
        '<div id="link-modal-title">Insert/edit link</div>',
        $html
    );
}

add_action( 'template_redirect', function () {
    if ( ! is_admin() && is_front_page() ) {
        ob_start( 'tjs_rewrite_homepage_headings' );
    }
}, 0 );

/** Use a real TheJewelsStore product image for homepage social previews. */
function tjs_homepage_social_image_tags( $tags ) {
    if ( ! is_front_page() ) {
        return $tags;
    }

    $image = 'https://thejewelsstore.com/wp-content/uploads/2026/09/job-3668-yellow-gold-marquise-pave-ring-upload-1115x560.jpg';

    $tags['og:image']            = $image;
    $tags['og:image:secure_url'] = $image;
    $tags['og:image:width']      = '1115';
    $tags['og:image:height']     = '560';
    $tags['og:image:alt']        = 'The Jewels Store marquise diamond ring';
    $tags['twitter:card']        = 'summary_large_image';
    $tags['twitter:image']       = $image;
    $tags['twitter:image:alt']   = 'The Jewels Store marquise diamond ring';

    return $tags;
}

add_filter( 'aioseo_facebook_tags', 'tjs_homepage_social_image_tags', 100 );
add_filter( 'aioseo_twitter_tags', 'tjs_homepage_social_image_tags', 100 );

/**
 * Add homepage FAQ structured data for search engines.
 */
add_action( 'wp_head', function () {
    if ( ! is_front_page() ) {
        return;
    }
    /* 2026-11-19: the new homepage (snippet 5388) prints FAQ data for its own visible FAQ. */
    if ( function_exists( 'tjs_home_v2_is_front' ) && tjs_home_v2_is_front() ) {
        return;
    }

    $faq_items = [
        [
            '@type'          => 'Question',
            'name'           => 'Is The Jewels Store fine jewellery?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => 'Yes. Every piece is crafted in genuine gold and set with real diamonds and gemstones.',
            ],
        ],
        [
            '@type'          => 'Question',
            'name'           => 'Do prices include VAT?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => 'Yes, all prices shown include 5% VAT.',
            ],
        ],
        [
            '@type'          => 'Question',
            'name'           => 'Where do you deliver?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => 'We currently deliver across the UAE.',
            ],
        ],
        [
            '@type'          => 'Question',
            'name'           => 'Can I return or exchange a piece?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => 'Yes, please contact us via WhatsApp within 14 days of delivery to arrange a return or exchange.',
            ],
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode(
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $faq_items,
        ],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    ) . '</script>';
}, 20 );	

/**
 * Ensure the footer payment-method image has useful alternative text.
 */
add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment ) {
    if ( isset( $attachment->ID ) && 151 === (int) $attachment->ID ) {
        $attr['alt'] = 'Accepted payment methods';
    }
    return $attr;
}, 10, 2 );	

/**
 * Treat only genuine WooCommerce reductions as sale prices on the homepage.
 * This prevents stale sale classes and equal-price strike-through markup.
 */
add_filter( 'woocommerce_product_is_on_sale', function ( $is_on_sale, $product ) {
    if ( is_admin() || ! is_front_page() || ! $product instanceof WC_Product || ! $product->is_type( 'simple' ) ) {
        return $is_on_sale;
    }

    $regular_price = get_post_meta( $product->get_id(), '_regular_price', true );
    $sale_price    = get_post_meta( $product->get_id(), '_sale_price', true );

    if ( '' === $sale_price || ! is_numeric( $sale_price ) ) {
        return false;
    }

    if ( is_numeric( $regular_price ) && (float) $sale_price >= (float) $regular_price ) {
        return false;
    }

    return $is_on_sale;
}, 999, 2 );


/**
 * Ensure the accepted-payment logo has useful alternative text even when the
 * footer template emits an empty alt attribute.
 */
function tjs_add_payment_image_alt_to_markup( $html ) {
    return preg_replace_callback(
        '~<img\b[^>]*\bsrc=["\'][^"\']*payment_image-1\.png[^"\']*["\'][^>]*>~i',
        function ( $matches ) {
            return preg_replace(
                '~\balt=(["\'])(?:.*?)\1~i',
                'alt="Accepted payment methods"',
                $matches[0],
                1
            );
        },
        $html
    );
}

add_action( 'template_redirect', function () {
    if ( ! is_admin() ) {
        ob_start( 'tjs_add_payment_image_alt_to_markup' );
    }
}, 2 );
