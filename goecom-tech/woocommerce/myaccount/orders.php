<?php
/**
 * Orders list - GoEcom Tech modern card layout
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
?>

<?php if ( $has_orders ) : ?>
	<div class="ge-orders">
		<?php
		foreach ( $customer_orders->orders as $customer_order ) :
			$order      = wc_get_order( $customer_order );
			$item_count = $order->get_item_count() - $order->get_item_count_refunded();
			$status     = $order->get_status();
			$items      = $order->get_items();
			$first_img  = '';
			foreach ( $items as $it ) {
				$pid = $it->get_product_id();
				$img = get_the_post_thumbnail_url( $pid, 'thumbnail' );
				if ( $img ) { $first_img = $img; break; }
			}
			?>
			<article class="ge-order-card">
				<header class="ge-order-card-head">
					<div>
						<span class="ge-order-card-num">#<?php echo esc_html( $order->get_order_number() ); ?></span>
						<time class="ge-order-card-date"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></time>
					</div>
					<span class="ge-badge ge-st-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( wc_get_order_status_name( $status ) ); ?></span>
				</header>
				<div class="ge-order-card-body">
					<?php if ( $first_img ) : ?>
						<img class="ge-order-card-img" src="<?php echo esc_url( $first_img ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<div class="ge-order-card-info">
						<p class="ge-order-card-items"><?php echo esc_html( sprintf( _n( '%d product', '%d products', $item_count, 'goecom-tech' ), $item_count ) ); ?></p>
						<p class="ge-order-card-total"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></p>
					</div>
				</div>
				<footer class="ge-order-card-foot">
					<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="ge-btn-primary"><?php esc_html_e( 'Track / View', 'goecom-tech' ); ?></a>
					<?php if ( $order->needs_payment() ) : ?>
						<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="ge-btn-ghost"><?php esc_html_e( 'Pay', 'goecom-tech' ); ?></a>
					<?php endif; ?>
				</footer>
			</article>
		<?php endforeach; ?>
	</div>

	<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>

	<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
		<div class="woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">
			<?php if ( 1 !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--previous button ge-btn-ghost" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php esc_html_e( 'Previous', 'goecom-tech' ); ?></a>
			<?php endif; ?>
			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--next button ge-btn-primary" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><?php esc_html_e( 'Next', 'goecom-tech' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

<?php else : ?>
	<div class="ge-empty">
		<div class="ge-empty-ic">📦</div>
		<h3><?php esc_html_e( 'No orders yet', 'goecom-tech' ); ?></h3>
		<p><?php esc_html_e( 'When you place your first order it will appear here with live tracking.', 'goecom-tech' ); ?></p>
		<a class="ge-btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Start shopping', 'goecom-tech' ); ?></a>
	</div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
