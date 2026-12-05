<?php if ( ! defined( 'ABSPATH' ) ) exit;
$title = get_theme_mod( 'goecom_newsletter_title', __( 'Get launch alerts and offers', 'goecom-tech' ) );
$sub   = get_theme_mod( 'goecom_newsletter_sub',   __( 'Subscribe for product launches, flash deals, and exclusive coupons.', 'goecom-tech' ) );
$ph    = get_theme_mod( 'goecom_newsletter_placeholder', __( 'Your email address', 'goecom-tech' ) );
$btn   = get_theme_mod( 'goecom_newsletter_button',      __( 'Subscribe', 'goecom-tech' ) );
?>
<section class="ge-section ge-newsletter">
    <div class="ge-container ge-newsletter__inner">
        <div>
            <h2><?php echo esc_html( $title ); ?></h2>
            <?php if ( $sub ) : ?><p><?php echo esc_html( $sub ); ?></p><?php endif; ?>
        </div>
        <form class="ge-newsletter__form" action="#" method="post">
            <input type="email" name="email" required placeholder="<?php echo esc_attr( $ph ); ?>" aria-label="<?php esc_attr_e( 'Email', 'goecom-tech' ); ?>" />
            <button type="submit" class="ge-btn ge-btn-primary"><?php echo esc_html( $btn ); ?></button>
        </form>
    </div>
</section>
