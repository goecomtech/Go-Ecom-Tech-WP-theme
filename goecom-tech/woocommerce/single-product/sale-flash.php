<?php if ( ! defined( 'ABSPATH' ) ) exit;
global $product;
if ( function_exists( 'goecom_render_sale_badge' ) ) {
    echo goecom_render_sale_badge( $product );
} else { ?>
    <span class="ge-badge ge-badge-sale"><?php esc_html_e( 'Sale', 'goecom-tech' ); ?></span>
<?php }
