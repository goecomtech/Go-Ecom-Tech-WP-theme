<?php if ( ! defined( 'ABSPATH' ) ) exit;
$mob_search_ph = get_theme_mod( 'goecom_mobile_search_placeholder', __( 'Search any product…', 'goecom-tech' ) );
if ( 'Search products…' === $mob_search_ph ) {
    $mob_search_ph = __( 'Search any product…', 'goecom-tech' );
}
$show_cart     = (bool) get_theme_mod( 'goecom_icon_cart_show', true );
?>
<header class="ge-header ge-header--mobile" role="banner">
    <div class="ge-header__mobile-bar">
        <button type="button" class="ge-icon-btn" data-ge-toggle="offcanvas" aria-label="<?php esc_attr_e( 'Menu', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'menu', 24 ); ?></button>
        <div class="ge-header__brand"><?php goecom_branding(); ?></div>
        <div class="ge-header__mobile-actions">
            <?php if ( get_theme_mod( 'goecom_dark_toggle_show', true ) ) : ?>
                <button type="button" class="ge-icon-btn ge-theme-toggle" data-ge-theme-toggle aria-label="<?php esc_attr_e( 'Toggle dark mode', 'goecom-tech' ); ?>">
                    <svg class="ge-theme-toggle__sun" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                    <svg class="ge-theme-toggle__moon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
            <?php endif; ?>
            <button type="button" class="ge-icon-btn" data-ge-toggle="search" aria-label="<?php esc_attr_e( 'Search', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'search', 22 ); ?></button>
            <?php if ( $show_cart ) : ?>
            <a href="<?php echo function_exists( 'wc_get_cart_url' ) ? esc_url( wc_get_cart_url() ) : '#'; ?>" class="ge-icon-btn ge-cart-btn" aria-label="<?php esc_attr_e( 'Cart', 'goecom-tech' ); ?>">
                <?php echo goecom_icon( 'cart', 22 ); ?>
                <span class="ge-cart-count" data-ge-cart-count><?php echo esc_html( goecom_cart_count() ); ?></span>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="ge-mobile-search" data-ge-mobile-search hidden>
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="hidden" name="post_type" value="product" />
            <input type="search" name="s" placeholder="<?php echo esc_attr( $mob_search_ph ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" autofocus />
            <button type="submit" aria-label="<?php esc_attr_e( 'Search', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'search', 20 ); ?></button>
        </form>
    </div>
</header>
