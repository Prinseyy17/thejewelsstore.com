/**
 * TJS UAE Emirates, 2026-11-25 (owner: "Yes, add the list").
 * Checkout and account addresses: "State / County" free text becomes "Emirate", a list of the seven emirates
 * (ISO 3166-2 codes). Required (owner: "Yes, require it"). Delivery (zone country:AE) and VAT (AE, no state) do not use it.
 * Undo: deactivate; the free-text box returns. Orders placed meanwhile keep the saved code.
 */
if ( ! defined( 'TJS_EMIRATES_LIVE' ) ) define( 'TJS_EMIRATES_LIVE', true );
function tjs_emirates_on() {
	return (bool) TJS_EMIRATES_LIVE;
}
add_filter( 'woocommerce_states', function ( $states ) {
	if ( ! tjs_emirates_on() ) return $states;
	$states['AE'] = array(
		'AZ' => 'Abu Dhabi',
		'AJ' => 'Ajman',
		'DU' => 'Dubai',
		'FU' => 'Fujairah',
		'RK' => 'Ras Al Khaimah',
		'SH' => 'Sharjah',
		'UQ' => 'Umm Al Quwain',
	);
	return $states;
} );
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
	if ( ! tjs_emirates_on() ) return $locale;
	if ( ! isset( $locale['AE'] ) ) $locale['AE'] = array();
	$locale['AE']['state'] = array_merge( isset( $locale['AE']['state'] ) ? (array) $locale['AE']['state'] : array(), array( 'label' => 'Emirate', 'required' => true, 'hidden' => false ) );
	return $locale;
} );
add_filter( 'woocommerce_get_country_locale_base', function ( $base ) {
	if ( tjs_emirates_on() && isset( $base['state'] ) ) $base['state']['label'] = 'Emirate';
	return $base;
} );
/* Seven choices: the browser's own list. The searchable pop-up opened out of place because the page is zoomed on desktop. */
add_action( 'wp_footer', function () {
	if ( ! tjs_emirates_on() || ! function_exists( 'is_checkout' ) || ! ( is_checkout() || is_account_page() ) ) return;
	?>
<style id="tjs-emirates-css">select.state_select{appearance:auto!important;-webkit-appearance:auto!important;width:100%!important;max-width:100%!important;min-height:50px;padding:10px 13px!important;border:1px solid rgba(8,126,122,.24)!important;border-radius:12px!important;background:#FFFDF8!important;color:#14231F!important;font-size:16px!important;line-height:1.4!important}</style>
<script id="tjs-emirates-js">
(function(){function go(){var $=window.jQuery;if(!$||!$.fn)return;
function plain(){$('select.state_select').each(function(){var e=$(this);if(e.hasClass('select2-hidden-accessible')&&e.selectWoo){try{e.selectWoo('destroy');}catch(x){}}e.siblings('.select2-container').remove();e.css('display','').show();});}
['selectWoo','select2'].forEach(function(n){var o=$.fn[n];if(!o||o.tjsEm)return;var w=function(a){if(a!=='destroy'&&this.is&&this.is('select.state_select')){return this;}return o.apply(this,arguments);};for(var k in o){w[k]=o[k];}w.tjsEm=1;$.fn[n]=w;});
plain();$(document.body).on('country_to_state_changed updated_checkout',function(){setTimeout(plain,0);});}
if(document.readyState==='complete'){go();}else{window.addEventListener('load',go);}document.addEventListener('DOMContentLoaded',go);})();
</script>
	<?php
}, 9999 );
