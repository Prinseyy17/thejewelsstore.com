<?php
/**
 * TheJewelsStore homepage optimizations.
 * Reference copy of the logic installed through WPCode on 15 September 2026.
 */

function tjs_homepage_unused_script_handles() {
    return array(
        'wpuf-elementor-frontend-forms', 'wpuf-account', 'wpuf-billing-address',
        'wpuf-upload', 'wpuf-frontend-form', 'wpuf-subscriptions',
        'wpuf-sweetalert2', 'moxiejs', 'plupload', 'plupload-handlers',
        'clipboard', 'wp-tinymce-root', 'wp-tinymce', 'editor', 'wplink',
        'thickbox', 'media-upload', 'shortcode'
    );
}

function tjs_homepage_unused_style_handles() {
    return array(
        'wpuf-elementor-frontend-forms', 'wpuf-account', 'wpuf-sweetalert2',
        'wpuf-jquery-ui', 'thickbox'
    );
}

function tjs_remove_unused_homepage_assets() {
    if (is_admin() || !is_front_page()) {
        return;
    }

    foreach (tjs_homepage_unused_script_handles() as $handle) {
        wp_dequeue_script($handle);
    }
    foreach (tjs_homepage_unused_style_handles() as $handle) {
        wp_dequeue_style($handle);
    }
}
add_action('wp_enqueue_scripts', 'tjs_remove_unused_homepage_assets', PHP_INT_MAX);
add_action('wp_footer', 'tjs_remove_unused_homepage_assets', 19);

function tjs_filter_unused_homepage_scripts($handles) {
    if (is_admin() || !is_front_page()) {
        return $handles;
    }
    return array_values(array_diff($handles, tjs_homepage_unused_script_handles()));
}

function tjs_filter_unused_homepage_styles($handles) {
    if (is_admin() || !is_front_page()) {
        return $handles;
    }
    return array_values(array_diff($handles, tjs_homepage_unused_style_handles()));
}
add_filter('print_scripts_array', 'tjs_filter_unused_homepage_scripts', PHP_INT_MAX);
add_filter('print_styles_array', 'tjs_filter_unused_homepage_styles', PHP_INT_MAX);

function tjs_rewrite_homepage_headings($html) {
    $html = preg_replace(
        '/<h1 class="site-title">(.*?)<\/h1>/is',
        '<div class="site-title">$1</div>',
        $html,
        1
    );
    $html = str_replace(
        '<h2 class="main-title middle ">Jewelry for every version of you.</h2>',
        '<h1 class="main-title middle ">Jewelry for every version of you.</h1>',
        $html
    );
    return str_replace(
        '<h1 id="link-modal-title">Insert/edit link</h1>',
        '<div id="link-modal-title">Insert/edit link</div>',
        $html
    );
}

add_action('template_redirect', function () {
    if (!is_admin() && is_front_page()) {
        ob_start('tjs_rewrite_homepage_headings');
    }
}, 0);

function tjs_homepage_social_image_tags($tags) {
    if (!is_front_page()) {
        return $tags;
    }

    $url = 'https://thejewelsstore.com/wp-content/uploads/2026/09/job-3668-yellow-gold-marquise-pave-ring-upload-1115x560.jpg';
    $tags['og:image'] = $url;
    $tags['og:image:secure_url'] = $url;
    $tags['og:image:width'] = '1115';
    $tags['og:image:height'] = '560';
    $tags['og:image:alt'] = 'The Jewels Store marquise diamond ring';
    return $tags;
}
add_filter('aioseo_facebook_tags', 'tjs_homepage_social_image_tags', 100);

function tjs_homepage_twitter_image_tags($tags) {
    if (!is_front_page()) {
        return $tags;
    }

    $url = 'https://thejewelsstore.com/wp-content/uploads/2026/09/job-3668-yellow-gold-marquise-pave-ring-upload-1115x560.jpg';
    $tags['twitter:card'] = 'summary_large_image';
    $tags['twitter:image'] = $url;
    $tags['twitter:image:alt'] = 'The Jewels Store marquise diamond ring';
    return $tags;
}
add_filter('aioseo_twitter_tags', 'tjs_homepage_twitter_image_tags', 100);
