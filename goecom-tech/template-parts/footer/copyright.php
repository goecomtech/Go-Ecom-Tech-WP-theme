<?php if ( ! defined( 'ABSPATH' ) ) exit;
$tpl   = get_theme_mod( 'goecom_copyright_text', __( '© {year} {site}. All rights reserved.', 'goecom-tech' ) );
$text  = strtr( $tpl, array(
    '{year}' => date_i18n( 'Y' ),
    '{site}' => get_bloginfo( 'name' ),
) );
$pay_csv = get_theme_mod( 'goecom_payments_list', 'bKash, Nagad, Rocket, Visa, Mastercard' );
$payments = array_filter( array_map( 'trim', explode( ',', $pay_csv ) ) );
?>
<div class="ge-copyright">
    <div class="ge-container ge-copyright__inner">
        <p><?php echo esc_html( $text ); ?></p>
        <?php if ( ! empty( $payments ) ) : ?>
        <div class="ge-payments" aria-label="<?php esc_attr_e( 'Payment methods', 'goecom-tech' ); ?>">
            <?php foreach ( $payments as $p ) : ?><span><?php echo esc_html( $p ); ?></span><?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
