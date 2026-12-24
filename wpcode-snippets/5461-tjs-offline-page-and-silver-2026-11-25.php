/**
 * TJS Offline Page and Silver, 2026-11-25 (owner: "Make the website not live for a bit", "add the silver segment everywhere").
 * 1) While WooCommerce > Settings > Site visibility is "Coming soon", visitors get this page (503, no prices, right logo); staff see the site.
 * 2) "Silver" first in the footer SHOP list; silver section styling on the homepage.
 * Undo: deactivate. To reopen the shop, set Site visibility to Live.
 */
add_action( 'template_redirect', function () {
	if ( 'yes' !== get_option( 'woocommerce_coming_soon' ) || current_user_can( 'manage_woocommerce' ) || current_user_can( 'edit_posts' ) || is_robots() || wp_doing_ajax() ) return;
	$logo = wp_get_attachment_image_url( 4906, 'medium' );
	status_header( 503 );
	nocache_headers();
	header( 'Retry-After: 86400' );
	header( 'Content-Type: text/html; charset=utf-8' );
	?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>The Jewels Store: back soon</title>
<style>html,body{margin:0}body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:radial-gradient(60% 52% at 6% 2%,rgba(246,205,96,.36),transparent 70%),radial-gradient(52% 58% at 102% 20%,rgba(38,160,143,.30),transparent 70%),radial-gradient(56% 52% at 92% 104%,rgba(226,150,124,.30),transparent 70%),linear-gradient(140deg,#FFF6E1,#F7FBF6 48%,#FCEFE6);font-family:"DM Sans",system-ui,sans-serif;color:#173B38}main{text-align:center;padding:40px 24px;max-width:560px}img{max-width:240px;height:auto;margin-bottom:28px}h1{font-family:Philosopher,Georgia,serif;font-size:clamp(34px,6vw,52px);line-height:1.1;margin:0 0 16px}p{font-size:18px;line-height:1.6;margin:0 0 28px;color:#45605B}a{display:inline-block;padding:16px 30px;border-radius:999px;background:linear-gradient(120deg,#0D7265,#063C36);color:#fff;text-decoration:none;font-weight:700}</style></head><body><main><?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="The Jewels Store"><?php endif; ?><h1>We’ll be back soon</h1><p>We’re updating our collection. For an order or a question, message us on WhatsApp.</p><a href="https://wa.me/971506513677">Chat on WhatsApp</a></main></body></html><?php
	exit;
}, 1 );
add_filter( 'elementor/widget/render_content', function ( $html ) {
	if ( is_admin() || ( function_exists( 'tjs_silver_has_products' ) && ! tjs_silver_has_products() ) || false === strpos( $html, '/product-category/sets/' ) || false === strpos( $html, '/product-category/rings/' ) || false !== strpos( $html, '/product-category/silver/' ) ) return $html;
	return preg_replace_callback( '#<li\b(?:(?!</li>).)*/product-category/rings/(?:(?!</li>).)*</li>#s', function ( $m ) {
		return str_replace( array( '/product-category/rings/', 'Rings' ), array( '/product-category/silver/', 'Silver' ), $m[0] ) . $m[0];
	}, $html, 1 );
}, 20 );
add_action( 'wp_head', function () {
	if ( is_admin() ) return;
	?>
<style id="tjs-silver-look">
html body .tjsh2 .silver.silver{background:linear-gradient(115deg,rgba(226,234,238,.9),rgba(255,255,255,.85) 50%,rgba(214,226,232,.9))!important;border-top:1px solid #D3DDE3;border-bottom:1px solid #D3DDE3}
.tjsh2 .silver h2.serif::after{background:linear-gradient(90deg,#8FA3AE,#E6EEF2)!important}
.tjsh2 .silver .agrid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}
.tjsh2 .silver .agrid a{display:flex;align-items:center;justify-content:center;min-height:92px;padding:14px;text-align:center;border-radius:16px;border:1px solid #C9D5DC;background:linear-gradient(150deg,#FFFFFF,#DFE8ED 60%,#F7FAFB);font-family:Philosopher,Georgia,serif;font-weight:700;font-size:19px;color:#173B38;text-decoration:none}
.tjsh2 .silver .note{margin:16px 0 0;color:#45605B;font-size:15px}
@media (max-width:767px){.tjsh2 .silver .agrid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.tjsh2 .silver .agrid a{min-height:64px;font-size:17px}.tjsh2 .silver .agrid a:last-child{grid-column:1/-1}}
</style>
	<?php
}, 100002 );
