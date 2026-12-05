<?php
/**
 * My Account Dashboard - GoEcom Tech
 */
defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$customer_id  = get_current_user_id();

$orders_count = wc_get_customer_order_count( $customer_id );
$processing   = count( wc_get_orders( array( 'customer_id' => $customer_id, 'status' => array( 'processing', 'on-hold', 'pending' ), 'limit' => -1, 'return' => 'ids' ) ) );
$completed    = count( wc_get_orders( array( 'customer_id' => $customer_id, 'status' => array( 'completed' ), 'limit' => -1, 'return' => 'ids' ) ) );
$total_spent  = wc_price( wc_get_customer_total_spent( $customer_id ) );

$recent_orders = wc_get_orders( array( 'customer_id' => $customer_id, 'limit' => 5, 'orderby' => 'date', 'order' => 'DESC' ) );
?>

<div class="ge-dash">
	<div class="ge-dash-hero">
		<div>
			<span class="ge-dash-eyebrow"><?php esc_html_e( 'My Account', 'goecom-tech' ); ?></span>
			<h2 class="ge-dash-title"><?php printf( esc_html__( 'Hello, %s 👋', 'goecom-tech' ), '<span>' . esc_html( $current_user->display_name ) . '</span>' ); ?></h2>
			<p class="ge-dash-sub"><?php esc_html_e( 'Manage your orders, track shipments and update your details — all in one place.', 'goecom-tech' ); ?></p>
		</div>
		<a class="ge-dash-cta" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
			<?php esc_html_e( 'Continue shopping', 'goecom-tech' ); ?>
			<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
		</a>
	</div>

	<div class="ge-dash-stats">
		<div class="ge-stat">
			<span class="ge-stat-ic ge-c1"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18M6 7v13h12V7M9 7V4h6v3"/></svg></span>
			<div><span class="ge-stat-num"><?php echo esc_html( $orders_count ); ?></span><span class="ge-stat-lb"><?php esc_html_e( 'Total orders', 'goecom-tech' ); ?></span></div>
		</div>
		<div class="ge-stat">
			<span class="ge-stat-ic ge-c2"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1118 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
			<div><span class="ge-stat-num"><?php echo esc_html( $processing ); ?></span><span class="ge-stat-lb"><?php esc_html_e( 'In progress', 'goecom-tech' ); ?></span></div>
		</div>
		<div class="ge-stat">
			<span class="ge-stat-ic ge-c3"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span>
			<div><span class="ge-stat-num"><?php echo esc_html( $completed ); ?></span><span class="ge-stat-lb"><?php esc_html_e( 'Delivered', 'goecom-tech' ); ?></span></div>
		</div>
		<div class="ge-stat">
			<span class="ge-stat-ic ge-c4"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></span>
			<div><span class="ge-stat-num"><?php echo wp_kses_post( $total_spent ); ?></span><span class="ge-stat-lb"><?php esc_html_e( 'Total spent', 'goecom-tech' ); ?></span></div>
		</div>
	</div>

	<div class="ge-dash-grid">
		<div class="ge-panel ge-panel-orders">
			<div class="ge-panel-head">
				<h3><?php esc_html_e( 'Recent orders', 'goecom-tech' ); ?></h3>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all', 'goecom-tech' ); ?> →</a>
			</div>
			<?php if ( $recent_orders ) : ?>
				<ul class="ge-order-list">
					<?php foreach ( $recent_orders as $order ) :
						$status = $order->get_status();
						$status_label = wc_get_order_status_name( $status );
						?>
						<li class="ge-order-row">
							<div class="ge-order-id">
								<span class="ge-order-num">#<?php echo esc_html( $order->get_order_number() ); ?></span>
								<span class="ge-order-date"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
							</div>
							<div class="ge-order-items"><?php echo esc_html( sprintf( _n( '%d item', '%d items', $order->get_item_count(), 'goecom-tech' ), $order->get_item_count() ) ); ?></div>
							<div class="ge-order-total"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></div>
							<span class="ge-badge ge-st-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $status_label ); ?></span>
							<a class="ge-order-view" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'Track', 'goecom-tech' ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<div class="ge-empty">
					<p><?php esc_html_e( 'You haven\'t placed any orders yet.', 'goecom-tech' ); ?></p>
					<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse products', 'goecom-tech' ); ?></a>
				</div>
			<?php endif; ?>
		</div>

		<div class="ge-panel ge-panel-quick">
			<h3><?php esc_html_e( 'Quick actions', 'goecom-tech' ); ?></h3>
			<div class="ge-quick-grid">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="ge-quick">
					<span class="ge-quick-ic">📦</span>
					<span><strong><?php esc_html_e( 'My Orders', 'goecom-tech' ); ?></strong><small><?php esc_html_e( 'View order history', 'goecom-tech' ); ?></small></span>
				</a>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="ge-quick">
					<span class="ge-quick-ic">📍</span>
					<span><strong><?php esc_html_e( 'Addresses', 'goecom-tech' ); ?></strong><small><?php esc_html_e( 'Shipping & billing', 'goecom-tech' ); ?></small></span>
				</a>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>" class="ge-quick">
					<span class="ge-quick-ic">⚙️</span>
					<span><strong><?php esc_html_e( 'Profile', 'goecom-tech' ); ?></strong><small><?php esc_html_e( 'Edit details & password', 'goecom-tech' ); ?></small></span>
				</a>
				<a href="<?php echo esc_url( wc_get_endpoint_url( 'order-tracking', '', wc_get_page_permalink( 'shop' ) ) ); ?>" class="ge-quick">
					<span class="ge-quick-ic">🚚</span>
					<span><strong><?php esc_html_e( 'Track Order', 'goecom-tech' ); ?></strong><small><?php esc_html_e( 'Live shipment status', 'goecom-tech' ); ?></small></span>
				</a>
			</div>
		</div>
	</div>
</div>

<?php do_action( 'woocommerce_account_dashboard' ); ?>
<?php do_action( 'woocommerce_before_my_account' ); ?>
<?php do_action( 'woocommerce_after_my_account' ); ?>
