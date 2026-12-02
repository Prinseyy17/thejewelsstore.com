add_action('wp_footer', function() {
    if (!function_exists('is_product') || !is_product()) {
        return;
    }
    global $product;
    if (!$product || !is_a($product, 'WC_Product')) {
        return;
    }

    $currency = get_woocommerce_currency();
    $price = $product->get_price();
    $availability = $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';
    $image_id = $product->get_image_id();
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : wc_placeholder_img_src('full');
    $sku = $product->get_sku();
    $raw_desc = $product->get_short_description();
    if (empty($raw_desc)) {
        $raw_desc = $product->get_description();
    }
    $description = wp_strip_all_tags($raw_desc);
    $description = mb_substr($description, 0, 500);

    $data = array(
        '@context' => 'https://schema.org/',
        '@type' => 'Product',
        'name' => $product->get_name(),
        'image' => $image_url,
        'description' => $description,
        'sku' => $sku ? $sku : (string) $product->get_id(),
        'url' => get_permalink($product->get_id()),
        'offers' => array(
            '@type' => 'Offer',
            'url' => get_permalink($product->get_id()),
            'priceCurrency' => $currency,
            'price' => $price,
            'availability' => $availability,
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
            ),
            /* 2026-11-12: free UAE delivery (checkout's only rate) and the 14-day return policy from /products-returns/,
               so Google can show "Free delivery" and "14-day returns" in results. Delivery times are left out until confirmed. */
            'shippingDetails' => array(
                '@type' => 'OfferShippingDetails',
                'shippingRate' => array( '@type' => 'MonetaryAmount', 'value' => 0, 'currency' => 'AED' ),
                'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'AE' ),
            ),
            'hasMerchantReturnPolicy' => array(
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'AE',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => 14,
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/FreeReturn',
            ),
        ),
    );

    $review_count = $product->get_review_count();
    $avg_rating = $product->get_average_rating();
    if ($review_count > 0 && $avg_rating > 0) {
        $data['aggregateRating'] = array(
            '@type' => 'AggregateRating',
            'ratingValue' => $avg_rating,
            'reviewCount' => $review_count,
        );
    }

    echo '<script type="application/ld+json">' . wp_json_encode($data) . '</' . 'script>' . "\n";
}, 20);