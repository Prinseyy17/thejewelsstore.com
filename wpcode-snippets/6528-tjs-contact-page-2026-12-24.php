/**
 * TJS Contact page — 2026-12-24 (WPCode PHP snippet, Run Everywhere). Owner: "Layout for Contact Us page should not be too
 * crowded", with one phone number only. Replaces the content of the Contact page (Elementor page 28) with one short panel;
 * the other numbers in the footer and menu are hidden on this page only. Undo: deactivate (the old page comes back).
 */
if ( ! function_exists( 'tjs_contact_html' ) ) {
	function tjs_contact_html() {
		$n   = '+971 58 527 3600';
		$tel = preg_replace( '/[^0-9]/', '', $n );
		return '<style id="tjs-contact-css">
.tjs-ct{max-width:920px;margin:0 auto;padding:clamp(40px,7vw,88px) 20px;color:#173B38;font-family:"DM Sans",system-ui,sans-serif;text-align:center}
.tjs-ct h1{margin:0 0 14px;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-weight:700;font-size:clamp(38px,5vw,58px);line-height:1.08;color:#173B38}
.tjs-ct .ld{max-width:46ch;margin:0 auto 30px;font-size:18px;line-height:1.6;color:#45605B}
.tjs-ct .ph{display:inline-block;margin:0 0 24px;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-size:clamp(30px,5.4vw,46px);line-height:1.2;color:#173B38!important;text-decoration:none!important;white-space:nowrap;font-variant-numeric:lining-nums}
.tjs-ct .bt{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.tjs-ct .bt a{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 30px;border-radius:999px;font-size:15px;font-weight:700;text-decoration:none!important;border:1.5px solid #173B38;color:#173B38!important}
.tjs-ct .bt a.p{background:#173B38;color:#fff!important}
.tjs-ct dl{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:32px;max-width:640px;margin:56px auto 0;padding-top:36px;border-top:1px solid rgba(184,135,60,.35);text-align:left}
.tjs-ct dt{margin:0 0 6px;font-size:16px;font-weight:700;color:#173B38}
.tjs-ct dd{margin:0;font-size:16px;line-height:1.6;color:#45605B}
.tjs-ct dd a{color:#1F6F63!important;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.tjs-ct .lic{margin:40px 0 0;font-size:13px;line-height:1.6;color:#5C6F6B}
@media (max-width:600px){.tjs-ct dl{grid-template-columns:1fr;gap:24px;margin-top:40px;text-align:center}.tjs-ct .bt a{width:100%}}
.tjs-ct .cf{position:relative;max-width:640px;margin:48px auto 0;padding:30px 32px 26px;border:1px solid rgba(184,135,60,.35);border-radius:22px;background:rgba(255,253,248,.85);text-align:left}
.tjs-ct .cf h2{margin:0 0 20px;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-size:28px;line-height:1.2;color:#173B38}
.tjs-ct .cg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.tjs-ct .cg .w{grid-column:1/-1}.tjs-ct .cg label{display:block;margin:0}
.tjs-ct .cg span{display:block;margin:0 0 7px;font-size:15px;font-weight:600;color:#173B38}
.tjs-ct .cg input,.tjs-ct .cg textarea{box-sizing:border-box;width:100%;min-height:50px;margin:0;padding:12px 16px;border:1px solid #9FB3AD;border-radius:12px;background:#fff;color:#173B38;font:inherit;font-size:16px;box-shadow:none}
.tjs-ct .cg textarea{min-height:112px;resize:vertical}.tjs-ct .cg input:focus,.tjs-ct .cg textarea:focus{outline:2px solid #1F6F63;outline-offset:2px}.tjs-ct .cg [aria-invalid=true]{border-color:#B3261E}
.tjs-ct .cf button{min-height:52px;margin:20px 0 0;padding:0 34px;border:0;border-radius:999px;background:#0C6B5D;color:#fff;font:inherit;font-size:15px;font-weight:700;letter-spacing:0;text-transform:none;cursor:pointer}.tjs-ct .cf button:hover{background:#173B38;color:#fff}.tjs-ct .cf button[disabled]{opacity:.65;cursor:wait}
.tjs-ct .st{margin:14px 0 0;font-size:16px;line-height:1.5}.tjs-ct .st:empty{display:none}.tjs-ct .st.ok{color:#0C6B5D;font-weight:600}.tjs-ct .st.no{color:#B3261E}.tjs-ct .pv{margin:14px 0 0;font-size:13px;color:#5C6F6B}.tjs-ct .pv a{color:#1F6F63!important;text-decoration:underline}
.tjs-ct .hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
@media (max-width:600px){.tjs-ct .cf{margin-top:36px;padding:24px 20px 22px}.tjs-ct .cg{grid-template-columns:1fr}.tjs-ct .cf button{width:100%}}
body.page-id-28 footer li:has(>a[href^="tel:"]),body.page-id-28 .offcanvas-info li:has(>a[href^="tel:"]){display:none!important}
</style><section class="tjs-ct"><h1>Contact us</h1><p class="ld">Call or message us about a piece, a custom design or a repair.</p>'
			. '<a class="ph" href="tel:+' . $tel . '">' . esc_html( $n ) . '</a>'
			. '<div class="bt"><a class="p" href="https://wa.me/' . $tel . '" target="_blank" rel="noopener">Chat on WhatsApp</a><a href="tel:+' . $tel . '">Call us</a></div>'
			. tjs_contact_form_html()
			. '<dl><div><dt>Visit us</dt><dd><strong>By appointment only</strong><br>Gold Souq, Al Ras, Deira, Dubai<br><a href="https://www.google.com/maps/search/?api=1&amp;query=' . rawurlencode( 'Gold Souk, Al Ras, Deira, Dubai' ) . '" target="_blank" rel="noopener">Get directions</a></dd></div>'
			. '<div><dt>Opening hours</dt><dd>Monday to Friday<br>11:00 to 20:00</dd></div></dl>'
			. '<p class="lic">Operated by RAYD TRADING L.L.C. Dubai trade licence no. 659500</p></section>';
	}
}
add_filter( 'elementor/frontend/the_content', function ( $content ) {
	return is_page( 28 ) && false !== strpos( $content, 'elementor-element-875e0d1' ) ? tjs_contact_html() : $content;
}, 30 );

/*
 * 31 Dec 2026 (owner: "Add the forms as well"): a short enquiry form with name, WhatsApp number and message.
 * Each message is saved under Enquiries in WordPress and emailed to the shop's order inbox. No page nonce, because the
 * page is cached: a hidden field, a minimum time and a limit per visitor keep spam out.
 */
if ( ! function_exists( 'tjs_contact_form_html' ) ) {
	function tjs_contact_form_html() {
		return '<form class="cf" novalidate><h2>Send us a message</h2><input type="hidden" name="action" value="tjs_contact"><input type="hidden" name="t" value="0">'
			. '<div class="hp" aria-hidden="true"><label>Website <input type="text" name="tjs_site" tabindex="-1" autocomplete="off"></label></div>'
			. '<div class="cg"><label for="tjs-cn"><span>Name</span><input id="tjs-cn" type="text" name="name" required maxlength="80" autocomplete="name"></label>'
			. '<label for="tjs-cw"><span>WhatsApp number</span><input id="tjs-cw" type="tel" name="phone" required maxlength="30" autocomplete="tel" placeholder="+971"></label>'
			. '<label for="tjs-cm" class="w"><span>Message</span><textarea id="tjs-cm" name="message" required rows="4" maxlength="1000"></textarea></label></div>'
			. '<button type="submit">Send message</button><p class="st" role="status" aria-live="polite"></p>'
			. '<p class="pv">We use your details only to reply to you. <a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">Privacy policy</a></p></form>';
	}
	function tjs_contact_send() {
		$say = function ( $ok, $m ) {
			$ok ? wp_send_json_success( array( 'message' => $m ) ) : wp_send_json_error( array( 'message' => $m ) );
		};
		$get = function ( $k ) {
			return isset( $_POST[ $k ] ) && is_string( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '';
		};
		$done = 'Thank you. Your message is with us and we will reply on WhatsApp.';
		if ( '' !== $get( 'tjs_site' ) || (int) $get( 't' ) < 3 ) {
			$say( '' !== $get( 'tjs_site' ), '' !== $get( 'tjs_site' ) ? $done : 'Please wait a moment and send it again.' );
		}
		$name = mb_substr( sanitize_text_field( $get( 'name' ) ), 0, 80 );
		$tel  = mb_substr( preg_replace( '/[^0-9+ ()-]/', '', $get( 'phone' ) ), 0, 30 );
		$msg  = mb_substr( sanitize_textarea_field( $get( 'message' ) ), 0, 1000 );
		$dig  = preg_replace( '/[^0-9]/', '', $tel );
		if ( '' === $name || strlen( $dig ) < 8 || strlen( $dig ) > 15 || '' === $msg ) {
			$say( false, 'Please add your name, a full WhatsApp number and a message.' );
		}
		if ( substr_count( strtolower( $msg ), 'http' ) > 2 ) {
			$say( false, 'Please send your message without so many links.' );
		}
		$key = 'tjs_ct_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' );
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			$say( false, 'You have sent several messages already. Please message us on WhatsApp instead.' );
		}
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
		$id = wp_insert_post( array( 'post_type' => 'tjs_enquiry', 'post_status' => 'private', 'post_title' => $name . ', ' . $tel, 'post_content' => $msg ) );
		$wa = 0 === strpos( $dig, '00' ) ? substr( $dig, 2 ) : ( 0 === strpos( $dig, '05' ) ? '971' . substr( $dig, 1 ) : $dig );
		$to = get_option( 'woocommerce_new_order_settings', array() );
		/* 31 Dec 2026 (owner): the order inbox and the site admin address both get it */
		$to = array_values( array_unique( array_filter( array_map( 'trim', explode( ',', ( ! empty( $to['recipient'] ) ? $to['recipient'] : '' ) . ',' . get_option( 'admin_email' ) ) ), 'is_email' ) ) );
		$sj = 'Website enquiry from ' . $name;
		$bd = "Name: $name\nWhatsApp: $tel\nReply: https://wa.me/$wa\n\n$msg\n\nSent from the Contact page.";
		if ( current_user_can( 'manage_options' ) && '1' === $get( 'dry' ) ) {
			wp_send_json_success( array( 'message' => $done, 'saved' => $id, 'subject' => $sj, 'body' => $bd, 'to' => $to ) );
		}
		$ok = wp_mail( $to, $sj, $bd );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_tjs_emailed', $ok ? 'yes' : 'no' );
		} elseif ( ! $ok ) {
			$say( false, 'Sorry, that did not send. Please message us on WhatsApp instead.' );
		}
		$say( true, $done );
	}
}
/* The Enquiries list shows the message and whether its email was handed over. */
add_filter( 'manage_tjs_enquiry_posts_columns', function ( $c ) {
	return array( 'cb' => isset( $c['cb'] ) ? $c['cb'] : '', 'title' => 'From', 'tjs_msg' => 'Message', 'tjs_mail' => 'Emailed', 'date' => 'Date' );
} );
add_action( 'manage_tjs_enquiry_posts_custom_column', function ( $c, $id ) {
	if ( 'tjs_msg' === $c ) {
		echo esc_html( wp_trim_words( get_post_field( 'post_content', $id ), 30 ) );
	} elseif ( 'tjs_mail' === $c ) {
		echo 'yes' === get_post_meta( $id, '_tjs_emailed', true ) ? 'Yes' : 'No';
	}
}, 10, 2 );
add_action( 'wp_ajax_tjs_contact', 'tjs_contact_send' );
add_action( 'wp_ajax_nopriv_tjs_contact', 'tjs_contact_send' );
add_action( 'init', function () {
	register_post_type( 'tjs_enquiry', array(
		'labels'              => array( 'name' => 'Enquiries', 'singular_name' => 'Enquiry' ),
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'menu_icon'           => 'dashicons-email',
		'menu_position'       => 57,
		'supports'            => array( 'title', 'editor' ),
		'capabilities'        => array( 'create_posts' => 'do_not_allow', 'edit_posts' => 'manage_woocommerce', 'edit_others_posts' => 'manage_woocommerce', 'read_private_posts' => 'manage_woocommerce', 'publish_posts' => 'manage_woocommerce', 'delete_posts' => 'manage_woocommerce', 'delete_others_posts' => 'manage_woocommerce', 'delete_private_posts' => 'manage_woocommerce', 'edit_private_posts' => 'manage_woocommerce' ),
		'map_meta_cap'        => true,
	) );
} );
add_action( 'wp_footer', function () {
	if ( ! is_page( 28 ) ) {
		return;
	}
	?>
<script id="tjs-contact-js">
(function(){var f=document.querySelector('.tjs-ct .cf');if(!f)return;var t0=Date.now(),st=f.querySelector('.st'),b=f.querySelector('button');
function say(c,m){st.className='st '+c;st.textContent=m}
f.addEventListener('submit',function(e){e.preventDefault();var bad=null;f.querySelectorAll('[required]').forEach(function(i){var ok=i.value.trim()&&(i.type!=='tel'||i.value.replace(/\D/g,'').length>=8);i.setAttribute('aria-invalid',ok?'false':'true');if(!ok&&!bad)bad=i});
if(bad){say('no',bad.name==='phone'&&bad.value.trim()?'Please enter your full WhatsApp number, for example +971 50 123 4567.':'Please fill in every field.');bad.focus();return}
f.elements.t.value=Math.round((Date.now()-t0)/1000);b.disabled=true;b.textContent='Sending…';say('','');
fetch(<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,{method:'POST',body:new FormData(f),credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){say(j.success?'ok':'no',(j.data&&j.data.message)||'Sorry, that did not send.');if(j.success)f.querySelectorAll('[required]').forEach(function(i){i.value=''})}).catch(function(){say('no','That did not send. Please check your connection, or message us on WhatsApp.')}).then(function(){b.disabled=false;b.textContent='Send message'})})})();
</script>
	<?php
}, 30 );
