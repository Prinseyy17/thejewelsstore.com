/**
 * TJS Checkout Tidy, 2026-11-24 (owner: "Tidy up the checkout page next"). Styles only, checkout page only.
 * Preview before switching on: TJS_CHECKOUT_TIDY_LIVE false + admin ?tjs_co=1. Undo: deactivate.
 */
if ( ! defined( 'TJS_CHECKOUT_TIDY_LIVE' ) ) define( 'TJS_CHECKOUT_TIDY_LIVE', true );
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) return;
	if ( ! TJS_CHECKOUT_TIDY_LIVE && ! ( isset( $_GET['tjs_co'] ) && current_user_can( 'manage_options' ) ) ) return;
	?>
<style id="tjs-checkout-tidy">
/* ===== TJS checkout tidy, 24 Nov 2026 (checkout form template 3570 only) ===== */
/* Heading clear of the fixed header on tablets */
@media (min-width:768px) and (max-width:1023px){html body.woocommerce-checkout .elementor-3570 .elementor-element-15792d5{padding-top:76px!important}}
/* Fields: one grid, even gaps, full-width country box */
html body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields__field-wrapper,html body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields__field-wrapper{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields__field-wrapper::before,body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields__field-wrapper::after,body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields__field-wrapper::before,body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields__field-wrapper::after{content:none!important}
html body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields__field-wrapper>.form-row,html body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields__field-wrapper>.form-row{float:none!important;width:auto!important;padding:0!important;grid-column:1/-1}
html body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields__field-wrapper>.form-row:not(#x),html body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields__field-wrapper>.form-row:not(#x){margin:0!important}
html body.woocommerce-checkout .elementor-3570 .form-row label:not(.checkbox){color:#2B3A37!important;margin:0 0 6px!important;line-height:1.4!important;font-size:15px!important}
html body.woocommerce-checkout .elementor-3570 .form-row .woocommerce-input-wrapper{display:block!important;width:100%!important}
html body.woocommerce-checkout .elementor-3570 select.country_to_state{width:100%!important;max-width:100%!important}
@media (min-width:768px){
html body.woocommerce-checkout .elementor-3570 [id$="_first_name_field"].form-row,html body.woocommerce-checkout .elementor-3570 [id$="_last_name_field"].form-row,html body.woocommerce-checkout .elementor-3570 [id$="_city_field"].form-row,html body.woocommerce-checkout .elementor-3570 [id$="_state_field"].form-row,html body.woocommerce-checkout .elementor-3570 #billing_phone_field.form-row,html body.woocommerce-checkout .elementor-3570 #billing_email_field.form-row{grid-column:auto!important}
}
html body.woocommerce-checkout .elementor-3570 .woocommerce-account-fields{margin-top:20px}
html body.woocommerce-checkout .elementor-3570 .woocommerce-account-fields .form-row,html body.woocommerce-checkout .elementor-3570 .woocommerce-additional-fields .form-row{padding:0!important}
html body.woocommerce-checkout .elementor-3570 .woocommerce-account-fields label.checkbox{display:inline-flex!important;align-items:center;gap:10px}
html body.woocommerce-checkout .elementor-3570 .woocommerce-account-fields label.checkbox input{margin:0!important;flex:0 0 auto}
html body.woocommerce-checkout .elementor-3570 .woocommerce-account-fields .create-account .form-row{margin-top:14px!important}
html body.woocommerce-checkout .elementor-3570 .woocommerce-additional-fields{margin-top:20px}
html body.woocommerce-checkout .elementor-3570 textarea#order_comments{min-height:96px}
html body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields{margin-top:16px;border:1px solid #E4DAC6!important;border-radius:14px!important}
html body.woocommerce-checkout .elementor-3570 .woocommerce-shipping-fields .shipping_address{padding-top:18px}
html body.woocommerce-checkout .elementor-3570 #ship-to-different-address label span{margin-left:0!important}
html body.woocommerce-checkout .elementor-3570 .woocommerce-billing-fields>h3:not(#x){margin-bottom:20px!important}
html body.woocommerce-checkout .elementor-3570 #order_review_heading{font-size:24px!important}
html body.woocommerce-checkout .elementor-3570 #payment::before{font-size:24px!important}
/* Tick boxes: show the tick */
html body.woocommerce-checkout .elementor-3570 input[type=checkbox]:not(#x){appearance:auto!important;-webkit-appearance:checkbox!important;accent-color:#0B665A!important;width:20px!important;height:20px!important;min-width:20px!important}
/* Fields that need attention */
html body.woocommerce-checkout .elementor-3570 .form-row.woocommerce-invalid input.input-text:not(#x),html body.woocommerce-checkout .elementor-3570 .form-row.woocommerce-invalid select:not(#x),html body.woocommerce-checkout .elementor-3570 .form-row.woocommerce-invalid textarea:not(#x){border-color:#B3261E!important;box-shadow:0 0 0 1px #B3261E!important}
html body.woocommerce-checkout .elementor-3570 .form-row.woocommerce-invalid label:not(.checkbox):not(#x){color:#B3261E!important}
/* Your order: one card, not a box in a box */
html body.woocommerce-checkout .elementor-3570 #order_review{border:0!important;border-radius:0!important;box-shadow:none!important;background:transparent!important;padding:0!important;overflow:visible!important}
html body.woocommerce-checkout .elementor-3570 #order_review table.shop_table{width:100%!important;margin:0!important;border:0!important}
html body.woocommerce-checkout .elementor-3570 #order_review th.product-name,html body.woocommerce-checkout .elementor-3570 #order_review td.product-name{display:table-cell!important}
html body.woocommerce-checkout .elementor-3570 #order_review td.product-name .product-quantity{display:inline!important;margin-left:0!important;white-space:nowrap}
html body.woocommerce-checkout .elementor-3570 #order_review tbody td,html body.woocommerce-checkout .elementor-3570 #order_review tfoot th,html body.woocommerce-checkout .elementor-3570 #order_review tfoot td{vertical-align:middle!important}
html body.woocommerce-checkout .elementor-3570 #order_review .order-total th{vertical-align:top!important}
html body.woocommerce-checkout .elementor-3570 #order_review #shipping_method,html body.woocommerce-checkout .elementor-3570 #order_review #shipping_method li{justify-content:flex-end!important;text-align:right!important;margin:0!important;padding:0!important;width:100%}
html body.woocommerce-checkout .elementor-3570 #order_review #shipping_method label{white-space:nowrap;margin:0!important;padding:0!important;font-weight:500!important}
html body.woocommerce-checkout .elementor-3570 .order-total .includes_tax{white-space:nowrap;display:block!important;margin-top:2px;font-size:13px!important;line-height:1.4}
html body.woocommerce-checkout .elementor-3570 .order-total .includes_tax .amount,html body.woocommerce-checkout .elementor-3570 .order-total .includes_tax .woocommerce-Price-currencySymbol{font-size:13px!important;line-height:1.4!important;color:inherit!important}
/* Payment */
html body.woocommerce-checkout .elementor-3570 #payment .place-order{background:transparent!important;float:none!important;width:100%!important}
html body.woocommerce-checkout .elementor-3570 #payment input[type=radio]:not(#x){appearance:auto!important;-webkit-appearance:radio!important;accent-color:#0B665A!important}
html body.woocommerce-checkout .elementor-3570 #payment input[type=radio]:not(#x)::before,html body.woocommerce-checkout .elementor-3570 #payment input[type=radio]:not(#x)::after{content:none!important;display:none!important}
html body.woocommerce-checkout .elementor-3570 #payment .wc_payment_methods{margin-top:0!important}
html body.woocommerce-checkout .elementor-3570 #payment .woocommerce-terms-and-conditions-wrapper .form-row{padding:0!important;margin:0!important}
html body.woocommerce-checkout .elementor-3570 #payment .woocommerce-terms-and-conditions-wrapper label.checkbox{display:block!important;position:relative!important;padding-left:32px!important;line-height:1.5}
html body.woocommerce-checkout .elementor-3570 #payment .woocommerce-terms-and-conditions-wrapper label.checkbox input{position:absolute!important;left:0!important;top:2px!important;margin:0!important}
html body.woocommerce-checkout .elementor-3570 #payment #place_order{margin:0!important;float:none!important;width:100%!important}
html body.woocommerce-checkout .elementor-3570 #payment::before{color:#14231F!important}
/* Phone and tablet: no blank band before the order */
@media (max-width:1023px){html body.woocommerce-checkout .elementor-3570 .elementor-element-d03adc1{margin-top:0!important}html body.woocommerce-checkout .elementor-3570 .elementor-element-d03adc1>.elementor-widget-wrap{margin-top:28px!important}}
</style>
	<?php
}, 99999 );
