<?php
/**
 * View order - GoEcom Tech modern tracking timeline
 */
defined( 'ABSPATH' ) || exit;

$order = wc_get_order( $order_id );
if ( ! $order ) { return; }

$status         = $order->get_status();
$status_label   = wc_get_order_status_name( $status );
$created        = $order->get_date_created();
$paid           = $order->get_date_paid();
$completed      = $order->get_date_completed();
$shipping_addr  = $order->get_formatted_shipping_address();
$billing_addr   = $order->get_formatted_billing_address();
$payment_method = $order->get_payment_method_title();

// Define tracking steps
$steps = array(
	'pending'    => array( 'label' => __( 'Order placed', 'goecom-tech' ), 'icon' => '📝' ),
	'processing' => array( 'label' => __( 'Confirmed & packed', 'goecom-tech' ), 'icon' => '📦' ),
	'on-hold'    => array( 'label' => __( 'Shipped', 'goecom-tech' ), 'icon' => '🚚' ),
	'completed'  => array( 'label' => __( 'Delivered', 'goecom-tech' ), 'icon' => '✅' ),
);

$progress_map = array(
	'pending'    => 1,
	'on-hold'    => 2,
	'processing' => 2,
	'completed'  => 4,
	'cancelled'  => 0,
	'refunded'   => 0,
	'failed'     => 0,
);
$current_step = isset( $progress_map[ $status ] ) ? $progress_map[ $status ] : 1;

// Tracking number meta (compatible with common plugins)
$tracking_number = $order->get_meta( '_tracking_number' );
$tracking_url    = $order->get_meta( '_tracking_url' );
$courier         = $order->get_meta( '_tracking_provider' );
?>

<div class="ge-track-wrap">

	<div class="ge-track-hero">
		<div>
			<span class="ge-dash-eyebrow"><?php esc_html_e( 'Order tracking', 'goecom-tech' ); ?></span>
			<h2><?php printf( esc_html__( 'Order #%s', 'goecom-tech' ), esc_html( $order->get_order_number() ) ); ?></h2>
			<p class="ge-dash-sub"><?php printf( esc_html__( 'Placed on %s', 'goecom-tech' ), esc_html( wc_format_datetime( $created ) ) ); ?></p>
		</div>
		<span class="ge-badge ge-badge-lg ge-st-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $status_label ); ?></span>
	</div>

	<?php if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) : ?>
		<div class="ge-track-alert">
			<?php printf( esc_html__( 'This order has been %s.', 'goecom-tech' ), esc_html( $status_label ) ); ?>
		</div>
	<?php else : ?>
		<div class="ge-timeline" data-step="<?php echo esc_attr( $current_step ); ?>">
			<?php $i = 0; foreach ( $steps as $key => $step ) : $i++;
				$state = $i < $current_step ? 'done' : ( $i === $current_step ? 'active' : 'todo' ); ?>
				<div class="ge-tl-step ge-tl-<?php echo esc_attr( $state ); ?>">
					<div class="ge-tl-dot"><span><?php echo $state === 'done' ? '✓' : esc_html( $i ); ?></span></div>
					<div class="ge-tl-content">
						<span class="ge-tl-icon"><?php echo esc_html( $step['icon'] ); ?></span>
						<strong><?php echo esc_html( $step['label'] ); ?></strong>
						<small>
							<?php
							if ( $key === 'pending' && $created ) echo esc_html( wc_format_datetime( $created ) );
							elseif ( $key === 'processing' && $paid ) echo esc_html( wc_format_datetime( $paid ) );
							elseif ( $key === 'completed' && $completed ) echo esc_html( wc_format_datetime( $completed ) );
							elseif ( $state === 'todo' ) esc_html_e( 'Pending', 'goecom-tech' );
							?>
						</small>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $tracking_number ) : ?>
		<div class="ge-track-courier">
			<div>
				<span class="ge-dash-eyebrow"><?php esc_html_e( 'Courier', 'goecom-tech' ); ?></span>
				<strong><?php echo esc_html( $courier ?: __( 'Shipment', 'goecom-tech' ) ); ?></strong>
				<code><?php echo esc_html( $tracking_number ); ?></code>
			</div>
			<?php if ( $tracking_url ) : ?>
				<a class="ge-btn-primary" href="<?php echo esc_url( $tracking_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Live tracking', 'goecom-tech' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="ge-track-grid">
		<div class="ge-panel">
			<h3><?php esc_html_e( 'Items', 'goecom-tech' ); ?></h3>
			<ul class="ge-track-items">
				<?php foreach ( $order->get_items() as $item_id => $item ) :
					$product = $item->get_product();
					$img = $product ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
					?>
					<li>
						<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt=""><?php endif; ?>
						<div class="ge-ti-meta">
							<strong><?php echo esc_html( $item->get_name() ); ?></strong>
							<small><?php printf( esc_html__( 'Qty: %d', 'goecom-tech' ), (int) $item->get_quantity() ); ?></small>
						</div>
						<span class="ge-ti-price"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="ge-track-totals">
				<?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
					<div class="ge-tt-row<?php echo $key === 'order_total' ? ' is-total' : ''; ?>">
						<span><?php echo esc_html( $total['label'] ); ?></span>
						<span><?php echo wp_kses_post( $total['value'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ge-panel">
			<h3><?php esc_html_e( 'Shipping address', 'goecom-tech' ); ?></h3>
			<address><?php echo $shipping_addr ? wp_kses_post( $shipping_addr ) : esc_html__( 'N/A', 'goecom-tech' ); ?></address>
			<?php if ( $order->get_billing_phone() ) : ?>
				<p>📞 <a href="tel:<?php echo esc_attr( $order->get_billing_phone() ); ?>"><?php echo esc_html( $order->get_billing_phone() ); ?></a></p>
			<?php endif; ?>

			<h3 style="margin-top:18px"><?php esc_html_e( 'Payment', 'goecom-tech' ); ?></h3>
			<p><?php echo esc_html( $payment_method ?: __( 'N/A', 'goecom-tech' ) ); ?></p>

			<?php if ( $order->get_customer_note() ) : ?>
				<h3 style="margin-top:18px"><?php esc_html_e( 'Order note', 'goecom-tech' ); ?></h3>
				<p><?php echo wp_kses_post( wpautop( $order->get_customer_note() ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<?php
	$notes = $order->get_customer_order_notes();
	if ( $notes ) : ?>
		<div class="ge-panel">
			<h3><?php esc_html_e( 'Updates from us', 'goecom-tech' ); ?></h3>
			<ol class="ge-notes">
				<?php foreach ( $notes as $note ) : ?>
					<li>
						<time><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $note->comment_date ) ) ); ?></time>
						<p><?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<div class="ge-track-actions">
		<a class="ge-btn-ghost" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">← <?php esc_html_e( 'Back to orders', 'goecom-tech' ); ?></a>
		<?php if ( $order->needs_payment() ) : ?>
			<a class="ge-btn-primary" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>"><?php esc_html_e( 'Pay now', 'goecom-tech' ); ?></a>
		<?php endif; ?>
	</div>
</div>
