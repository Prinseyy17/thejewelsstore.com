add_action( 'wp_head', function () {
    ob_start();
}, -9999 );

add_action( 'wp_head', function () {
    $head = ob_get_clean();

    if ( ! is_string( $head ) || '' === $head ) {
        return;
    }

    $seen = array();
    $singletons = array(
        'og:locale',
        'og:site_name',
        'og:type',
        'og:title',
        'og:description',
        'og:url',
        'twitter:card',
        'twitter:title',
        'twitter:description',
    );
    $image_keys = array( 'og:image', 'og:image:secure_url', 'twitter:image' );

    $head = preg_replace_callback(
        '/<meta\b[^>]*>\s*/i',
        function ( $matches ) use ( &$seen, $singletons, $image_keys ) {
            $tag = $matches[0];

            if ( ! preg_match( '/\b(?:property|name)\s*=\s*"([^"]+)"/i', $tag, $key_match ) ) {
                return $tag;
            }

            $key = strtolower( $key_match[1] );

            if ( in_array( $key, $singletons, true ) ) {
                $fingerprint = $key;
            } elseif ( in_array( $key, $image_keys, true ) ) {
                if ( ! preg_match( '/\bcontent\s*=\s*"([^"]*)"/i', $tag, $content_match ) ) {
                    return $tag;
                }
                $fingerprint = $key . '|' . html_entity_decode( $content_match[1], ENT_QUOTES, 'UTF-8' );
            } else {
                return $tag;
            }

            if ( isset( $seen[ $fingerprint ] ) ) {
                return '';
            }

            $seen[ $fingerprint ] = true;
            return $tag;
        },
        $head
    );

    echo is_string( $head ) ? $head : '';
}, PHP_INT_MAX );