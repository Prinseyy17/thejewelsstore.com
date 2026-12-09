/*
 * TEMPORARY, one-time (9 Dec): creates the Forminator "Bespoke request" form and the Bespoke jewellery page.
 * Runs only for an administrator visiting /wp-admin/?tjs_bespoke_setup=1, and only once. Deactivate after use.
 */
add_action( 'admin_init', function () {
	if ( empty( $_GET['tjs_bespoke_setup'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! class_exists( 'Forminator_API' ) ) {
		wp_die( 'TJS: Forminator not loaded' );
	}
	if ( get_option( 'tjs_bespoke_form_id' ) ) {
		wp_die( 'TJS: already done, form ' . (int) get_option( 'tjs_bespoke_form_id' ) . ', page ' . (int) get_option( 'tjs_bespoke_page_id' ) );
	}
	$opts = function ( $list ) {
		$o = array();
		foreach ( $list as $v => $l ) {
			$o[] = array( 'label' => $l, 'value' => $v, 'limit' => '', 'key' => forminator_unique_key() );
		}
		return $o;
	};
	$row = function ( $n, $f ) {
		return array( 'wrapper_id' => 'wrapper-90912' . $n . '-' . ( 1000 + $n ), 'fields' => array( $f ) );
	};
	$fields = array(
		$row( 1, array( 'element_id' => 'name-1', 'type' => 'name', 'cols' => '12', 'required' => 'true', 'field_label' => 'Your name' ) ),
		$row( 2, array( 'element_id' => 'email-1', 'type' => 'email', 'cols' => '12', 'required' => 'true', 'field_label' => 'Email', 'validation' => true, 'validation_text' => '' ) ),
		$row( 3, array( 'element_id' => 'phone-1', 'type' => 'phone', 'cols' => '12', 'required' => false, 'field_label' => 'Phone or WhatsApp (optional)', 'validation' => 'none', 'phone_validation_type' => 'standard', 'validation_text' => '' ) ),
		$row( 4, array( 'element_id' => 'select-1', 'type' => 'select', 'cols' => '12', 'required' => 'true', 'value_type' => 'single', 'field_label' => 'What would you like?', 'options' => $opts( array( 'new' => 'A new design', 'change' => 'A change to one of your pieces', 'remake' => 'A remake of jewellery I own' ) ) ) ),
		$row( 5, array( 'element_id' => 'select-2', 'type' => 'select', 'cols' => '12', 'required' => 'true', 'value_type' => 'single', 'field_label' => 'Type of piece', 'options' => $opts( array( 'ring' => 'Ring', 'earrings' => 'Earrings', 'necklace' => 'Necklace or pendant', 'bracelet' => 'Bracelet or bangle', 'other' => 'Something else' ) ) ) ),
		$row( 6, array( 'element_id' => 'text-1', 'type' => 'text', 'cols' => '12', 'required' => false, 'input_type' => 'line', 'limit' => '80', 'limit_type' => 'characters', 'field_label' => 'Your budget (optional)', 'description' => 'In AED or your own currency.' ) ),
		$row( 7, array( 'element_id' => 'textarea-1', 'type' => 'textarea', 'cols' => '12', 'required' => 'true', 'input_type' => 'paragraph', 'limit' => '2000', 'limit_type' => 'characters', 'field_label' => 'Describe your idea', 'description' => 'For example: gold colour and karat, diamonds or other stones, ring size, and when you need it.' ) ),
		$row( 8, array( 'element_id' => 'upload-1', 'type' => 'upload', 'cols' => '12', 'required' => false, 'field_label' => 'Reference photos (optional)', 'description' => 'Photos, sketches or screenshots: up to 5 files, 10 MB each (JPG, PNG, WEBP, HEIC or PDF).', 'file-type' => 'multiple', 'file-limit' => 'custom', 'file-limit-input' => '5', 'upload-limit' => '10', 'filesize' => 'MB', 'custom-files' => 'true', 'filetypes' => array( 'jpg|jpeg|jpe', 'png', 'webp', 'heic', 'pdf' ) ) ),
	);
	$settings = array(
		'formName'             => 'Bespoke request',
		'form-type'            => 'default',
		'submission-behaviour' => 'behaviour-thankyou',
		'thankyou-message'     => 'Thank you. Your request has been sent, and we will reply by email or WhatsApp.',
		'submitData'           => array( 'custom-submit-text' => 'Send my request', 'custom-invalid-form-message' => 'Please check the highlighted fields.' ),
		'enable-ajax'          => 'true',
		'validation-inline'    => true,
		'honeypot'             => 'true',
		'fields-style'         => 'open',
		'basic-fields-style'   => 'open',
		'form-expire'          => 'no_expire',
		'submission-file'      => 'delete',
		'cform-color-option'   => 'theme',
	);
	$id = Forminator_API::add_form( 'Bespoke request', $fields, $settings, 'publish' );
	if ( is_wp_error( $id ) ) {
		wp_die( 'TJS: form error ' . esc_html( $id->get_error_message() ) );
	}
	update_option( 'tjs_bespoke_form_id', (int) $id, false );
	$content  = '<!-- wp:paragraph --><p>Have a piece in mind that you can&#8217;t find in the shop? Tell us about it here: a new design, a change to one of our pieces, or a new life for jewellery you already own.</p><!-- /wp:paragraph -->';
	$content .= '<!-- wp:paragraph --><p>Add photos, sketches or screenshots if you have them. We&#8217;ll reply to talk through the design, the gold and stones, and the price.</p><!-- /wp:paragraph -->';
	$content .= '<!-- wp:shortcode -->[forminator_form id="' . (int) $id . '"]<!-- /wp:shortcode -->';
	$pid = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Bespoke jewellery', 'post_name' => 'bespoke', 'post_content' => $content, 'comment_status' => 'closed' ), true );
	update_option( 'tjs_bespoke_page_id', is_wp_error( $pid ) ? 0 : (int) $pid, false );
	wp_die( 'TJS: form ' . (int) $id . ', page ' . ( is_wp_error( $pid ) ? esc_html( $pid->get_error_message() ) : (int) $pid . ' ' . esc_url( get_permalink( $pid ) ) ) );
} );
