<?php
/**
 * My Account page wrapper - GoEcom Tech (modern grid, dashboard-safe)
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_navigation' );
?>
<div class="ge-account-layout">
	<?php wc_get_template( 'myaccount/navigation.php' ); ?>
	<div class="woocommerce-MyAccount-content ge-account-content">
		<?php
		// Standard WC dispatch — fires the matching endpoint or default dashboard.
		do_action( 'woocommerce_account_content' );
		?>
	</div>
</div>
