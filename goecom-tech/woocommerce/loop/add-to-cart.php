<?php if ( ! defined( 'ABSPATH' ) ) exit;
global $product; if ( ! $product ) return; ?>
<button type="button" class="ge-btn ge-btn-primary ge-add-to-cart" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
    <?php echo esc_html( $product->add_to_cart_text() ); ?>
</button>
