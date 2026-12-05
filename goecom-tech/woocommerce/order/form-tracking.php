<?php
/**
 * Order tracking form - guest tracking - GoEcom Tech
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="ge-guest-track">
	<div class="ge-track-hero" style="border-radius:18px;background:linear-gradient(135deg,var(--ge-primary),var(--ge-navy));color:#fff;border:none">
		<div>
			<span class="ge-dash-eyebrow" style="opacity:.85">Track your shipment</span>
			<h2 style="color:#fff;margin:0">Where is my order?</h2>
			<p class="ge-dash-sub" style="opacity:.9">Enter your order number and email to see live status.</p>
		</div>
		<span style="font-size:54px">🚚</span>
	</div>

	<form action="<?php echo esc_url( wc_get_endpoint_url( 'order-tracking' ) ); ?>" method="post" class="woocommerce-form woocommerce-form-track-order track_order ge-panel" style="margin-top:14px">
		<p class="form-row form-row-first">
			<label for="orderid"><?php esc_html_e( 'Order ID', 'woocommerce' ); ?></label>
			<input class="input-text" type="text" name="orderid" id="orderid" value="<?php echo isset( $_REQUEST['orderid'] ) ? esc_attr( wp_unslash( $_REQUEST['orderid'] ) ) : ''; ?>" placeholder="<?php esc_attr_e( 'Found in your order confirmation email.', 'woocommerce' ); ?>" />
		</p>
		<p class="form-row form-row-last">
			<label for="order_email"><?php esc_html_e( 'Billing email', 'woocommerce' ); ?></label>
			<input class="input-text" type="text" name="order_email" id="order_email" value="<?php echo isset( $_REQUEST['order_email'] ) ? esc_attr( wp_unslash( $_REQUEST['order_email'] ) ) : ''; ?>" placeholder="<?php esc_attr_e( 'Email you used during checkout.', 'woocommerce' ); ?>" />
		</p>
		<div class="clear"></div>
		<p class="form-row" style="margin-top:14px">
			<?php wp_nonce_field( 'woocommerce-order_tracking', 'woocommerce-order-tracking-nonce' ); ?>
			<button type="submit" class="ge-btn-primary" name="track" style="padding:14px 28px"><?php esc_html_e( 'Track', 'woocommerce' ); ?></button>
		</p>
	</form>
</div>
