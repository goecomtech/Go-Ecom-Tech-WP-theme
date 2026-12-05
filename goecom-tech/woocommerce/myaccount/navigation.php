<?php
/**
 * My Account navigation - GoEcom Tech modern sidebar
 */
defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$avatar       = get_avatar_url( $current_user->ID, array( 'size' => 96 ) );
$display      = $current_user->display_name ?: $current_user->user_login;
$icons = array(
	'dashboard'       => 'M3 12l9-9 9 9M5 10v10h14V10',
	'orders'          => 'M3 7h18M6 7v13h12V7M9 7V4h6v3',
	'track'           => 'M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1118 0z|M12 13a3 3 0 100-6 3 3 0 000 6z',
	'downloads'       => 'M12 3v12m0 0l-4-4m4 4l4-4M4 21h16',
	'edit-address'    => 'M3 12l2-2 4 4 8-8 4 4-12 12H3v-10z',
	'payment-methods' => 'M2 8h20M2 8v10a2 2 0 002 2h16a2 2 0 002-2V8M2 8V6a2 2 0 012-2h16a2 2 0 012 2v2',
	'edit-account'    => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM19 8v6M22 11h-6',
	'customer-logout' => 'M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9',
);
?>
<nav class="woocommerce-MyAccount-navigation ge-account-nav" aria-label="<?php esc_attr_e( 'Account menu', 'goecom-tech' ); ?>">
	<div class="ge-account-card">
		<img class="ge-account-avatar" src="<?php echo esc_url( $avatar ); ?>" alt="">
		<div class="ge-account-meta">
			<span class="ge-account-hi"><?php esc_html_e( 'Welcome back', 'goecom-tech' ); ?></span>
			<strong class="ge-account-name"><?php echo esc_html( $display ); ?></strong>
		</div>
	</div>
	<ul>
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) :
			$svg = isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : '';
			?>
			<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>">
					<span class="ge-nav-ic" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<?php foreach ( explode( '|', $svg ) as $d ) : ?>
								<path d="<?php echo esc_attr( $d ); ?>"></path>
							<?php endforeach; ?>
						</svg>
					</span>
					<span class="ge-nav-lb"><?php echo esc_html( $label ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
