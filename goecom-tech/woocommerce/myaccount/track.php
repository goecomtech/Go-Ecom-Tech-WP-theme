<?php
/**
 * My Account — Order Tracking endpoint
 */
defined( 'ABSPATH' ) || exit;

$user_id = get_current_user_id();
$orders  = $user_id ? wc_get_orders( array(
	'customer_id' => $user_id,
	'limit'       => 20,
	'orderby'     => 'date',
	'order'       => 'DESC',
) ) : array();

$status_steps = array(
	'pending'    => array( 'label' => __( 'Pending', 'goecom-tech' ),    'pct' => 10 ),
	'on-hold'    => array( 'label' => __( 'On hold', 'goecom-tech' ),    'pct' => 20 ),
	'processing' => array( 'label' => __( 'Processing', 'goecom-tech' ), 'pct' => 50 ),
	'shipped'    => array( 'label' => __( 'Shipped', 'goecom-tech' ),    'pct' => 75 ),
	'completed'  => array( 'label' => __( 'Delivered', 'goecom-tech' ),  'pct' => 100 ),
	'cancelled'  => array( 'label' => __( 'Cancelled', 'goecom-tech' ),  'pct' => 0 ),
	'refunded'   => array( 'label' => __( 'Refunded', 'goecom-tech' ),   'pct' => 0 ),
	'failed'     => array( 'label' => __( 'Failed', 'goecom-tech' ),     'pct' => 0 ),
);
?>
<div class="ge-track-page">
	<div class="ge-track-hero">
		<div>
			<span class="ge-dash-eyebrow"><?php esc_html_e( 'Live updates', 'goecom-tech' ); ?></span>
			<h2 class="ge-dash-title"><?php esc_html_e( 'Track your orders', 'goecom-tech' ); ?></h2>
			<p class="ge-dash-sub"><?php esc_html_e( 'Real-time progress of every order you have placed.', 'goecom-tech' ); ?></p>
		</div>
		<svg class="ge-track-hero-ic" viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
			<path d="M3 7h11v10H3z"/><path d="M14 10h4l3 3v4h-7"/><circle cx="7.5" cy="17.5" r="2"/><circle cx="17.5" cy="17.5" r="2"/>
		</svg>
	</div>

	<form class="ge-track-lookup" method="get" action="" data-ge-track-form>
		<label for="ge-track-id"><?php esc_html_e( 'Quick lookup', 'goecom-tech' ); ?></label>
		<div class="ge-track-lookup-row">
			<input id="ge-track-id" type="text" name="order_id" placeholder="<?php esc_attr_e( 'Enter order # (e.g. 12345)', 'goecom-tech' ); ?>" value="<?php echo esc_attr( isset( $_GET['order_id'] ) ? wp_unslash( $_GET['order_id'] ) : '' ); ?>">
			<button type="submit" class="ge-btn-primary"><?php esc_html_e( 'Track', 'goecom-tech' ); ?></button>
		</div>
	</form>

	<!-- Skeleton loader: shown during lookup form submit; reserves height to prevent jump -->
	<div class="ge-track-skeleton" data-ge-track-skeleton hidden aria-hidden="true">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<div class="ge-track-skel-item">
				<div class="ge-track-skel-head">
					<span class="ge-skel ge-skel-thumb"></span>
					<span class="ge-skel-meta">
						<span class="ge-skel ge-skel-line w60"></span>
						<span class="ge-skel ge-skel-line w40"></span>
						<span class="ge-skel ge-skel-line w80"></span>
					</span>
					<span class="ge-skel ge-skel-badge"></span>
				</div>
				<span class="ge-skel ge-skel-bar"></span>
				<div class="ge-track-skel-steps">
					<span class="ge-skel ge-skel-dot"></span>
					<span class="ge-skel ge-skel-dot"></span>
					<span class="ge-skel ge-skel-dot"></span>
					<span class="ge-skel ge-skel-dot"></span>
				</div>
			</div>
		<?php endfor; ?>
	</div>

	<?php
	// Lookup result
	if ( ! empty( $_GET['order_id'] ) ) {
		$lookup = wc_get_order( absint( $_GET['order_id'] ) );
		if ( $lookup && $lookup->get_customer_id() === $user_id ) {
			$orders = array_merge( array( $lookup ), array_filter( $orders, function( $o ) use ( $lookup ) { return $o->get_id() !== $lookup->get_id(); } ) );
		} else {
			echo '<div class="ge-track-alert ge-track-alert-warn">' . esc_html__( 'No matching order found in your account.', 'goecom-tech' ) . '</div>';
		}
	}
	?>

	<?php if ( empty( $orders ) ) : ?>
		<div class="ge-empty ge-track-empty">
			<div class="ge-empty-illus" aria-hidden="true">
				<svg viewBox="0 0 120 100" width="120" height="100" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M10 40h60v40H10z" opacity=".55"/>
					<path d="M70 50h22l18 14v16H70z" opacity=".75"/>
					<circle cx="30" cy="82" r="7"/>
					<circle cx="86" cy="82" r="7"/>
					<path d="M22 28l16-12 16 12" opacity=".5"/>
				</svg>
			</div>
			<h3><?php esc_html_e( 'Nothing to track yet', 'goecom-tech' ); ?></h3>
			<p><?php esc_html_e( 'Once you place an order, its live progress will appear here — no refresh needed.', 'goecom-tech' ); ?></p>
			<div class="ge-empty-actions">
				<a class="ge-btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse products', 'goecom-tech' ); ?></a>
				<a class="ge-btn-ghost" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View orders', 'goecom-tech' ); ?></a>
			</div>
		</div>
	<?php else : ?>
		<ul class="ge-track-list">
			<?php foreach ( $orders as $order ) :
				$status   = $order->get_status();
				$step     = isset( $status_steps[ $status ] ) ? $status_steps[ $status ] : array( 'label' => wc_get_order_status_name( $status ), 'pct' => 30 );
				$tn       = $order->get_meta( '_tracking_number' );
				$tu       = $order->get_meta( '_tracking_url' );
				$courier  = $order->get_meta( '_tracking_provider' );
				$items    = $order->get_items();
				$first_img = '';
				foreach ( $items as $it ) {
					$img = get_the_post_thumbnail_url( $it->get_product_id(), 'thumbnail' );
					if ( $img ) { $first_img = $img; break; }
				}
				?>
				<li class="ge-track-item">
					<div class="ge-track-item-head">
						<?php if ( $first_img ) : ?>
							<img class="ge-track-thumb" src="<?php echo esc_url( $first_img ); ?>" alt="" loading="lazy">
						<?php else : ?>
							<div class="ge-track-thumb ge-track-thumb-ph">📦</div>
						<?php endif; ?>
						<div class="ge-track-item-meta">
							<span class="ge-track-item-num">#<?php echo esc_html( $order->get_order_number() ); ?></span>
							<span class="ge-track-item-date"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
							<span class="ge-track-item-total"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?> · <?php echo esc_html( sprintf( _n( '%d item', '%d items', $order->get_item_count(), 'goecom-tech' ), $order->get_item_count() ) ); ?></span>
						</div>
						<span class="ge-badge ge-st-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $step['label'] ); ?></span>
					</div>

					<div class="ge-track-progress" data-pct="<?php echo esc_attr( $step['pct'] ); ?>">
						<div class="ge-track-progress-bar" style="width:<?php echo esc_attr( $step['pct'] ); ?>%"></div>
					</div>

					<ol class="ge-track-steps">
						<?php
						$flow = array( 'pending' => __( 'Placed', 'goecom-tech' ), 'processing' => __( 'Processing', 'goecom-tech' ), 'shipped' => __( 'Shipped', 'goecom-tech' ), 'completed' => __( 'Delivered', 'goecom-tech' ) );
						$reached = false;
						foreach ( $flow as $k => $lab ) {
							$active = ( $status === $k );
							$done   = ! $reached;
							if ( $active ) { $reached = true; }
							echo '<li class="ge-track-step ' . ( $done ? 'is-done ' : '' ) . ( $active ? 'is-active' : '' ) . '"><span class="ge-track-dot"></span><span>' . esc_html( $lab ) . '</span></li>';
						}
						?>
					</ol>

					<?php if ( $tn ) : ?>
						<div class="ge-track-courier-row">
							<div>
								<?php if ( $courier ) : ?><strong><?php echo esc_html( $courier ); ?></strong> · <?php endif; ?>
								<?php esc_html_e( 'Tracking #', 'goecom-tech' ); ?> <code><?php echo esc_html( $tn ); ?></code>
							</div>
							<?php if ( $tu ) : ?>
								<a class="ge-btn-primary" href="<?php echo esc_url( $tu ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Live tracking', 'goecom-tech' ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="ge-track-actions-row">
						<a class="ge-btn-ghost" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'View details', 'goecom-tech' ); ?></a>
						<?php if ( $order->needs_payment() ) : ?>
							<a class="ge-btn-primary" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>"><?php esc_html_e( 'Pay now', 'goecom-tech' ); ?></a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
