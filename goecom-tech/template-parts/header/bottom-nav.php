<?php if ( ! defined( 'ABSPATH' ) ) exit;

$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$cart_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'cart' ) : home_url( '/cart/' );
$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$home_url    = home_url( '/' );

$offers_page = get_page_by_path( 'offers' );
$offers_url  = get_theme_mod( 'goecom_bn_offers_url', '' );
if ( ! $offers_url ) { $offers_url = get_theme_mod( 'goecom_offers_url', '' ); }
if ( ! $offers_url ) { $offers_url = $offers_page ? get_permalink( $offers_page ) : home_url( '/offers/' ); }

$active_key = '';
if ( function_exists( 'is_cart' ) && is_cart() ) {
    $active_key = 'cart';
} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
    $active_key = 'account';
} elseif ( $offers_page && is_page( $offers_page->ID ) ) {
    $active_key = 'offers';
} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
    $active_key = 'shop';
} elseif ( function_exists( 'is_product_category' ) && ( is_product_category() || is_product_tag() || is_product() ) ) {
    $active_key = 'shop';
} elseif ( is_front_page() || is_home() ) {
    $active_key = 'home';
}

$defaults = array(
    'home'    => array( 'label' => 'Home',    'url' => $home_url,    'icon' => 'home' ),
    'shop'    => array( 'label' => 'Shop',    'url' => $shop_url,    'icon' => 'store' ),
    'offers'  => array( 'label' => 'অফার',    'url' => $offers_url,  'icon' => 'tag' ),
    'cart'    => array( 'label' => 'Cart',    'url' => $cart_url,    'icon' => 'cart', 'cart' => true ),
    'account' => array( 'label' => 'Account', 'url' => $account_url, 'icon' => 'user' ),
);

$items = array();
foreach ( $defaults as $key => $d ) {
    if ( ! (bool) get_theme_mod( "goecom_bn_{$key}_show", true ) ) continue;
    $label = get_theme_mod( "goecom_bn_{$key}_label", $d['label'] );
    $url   = get_theme_mod( "goecom_bn_{$key}_url", '' );
    if ( ! $url ) { $url = $d['url']; }
    $items[] = array(
        'key'   => $key,
        'url'   => $url,
        'icon'  => $d['icon'],
        'label' => $label,
        'cart'  => ! empty( $d['cart'] ),
    );
}
?>
<div class="ge-bottom-spacer" aria-hidden="true"></div>
<nav class="ge-bottom-nav" aria-label="<?php esc_attr_e( 'Mobile bottom', 'goecom-tech' ); ?>">
    <div class="ge-bn-bar">
        <?php foreach ( $items as $item ) :
            $active  = ( $item['key'] === $active_key ) ? ' is-active' : '';
            $is_cart = ! empty( $item['cart'] );
        ?>
            <a href="<?php echo esc_url( $item['url'] ); ?>" class="ge-bn-item<?php echo $active; ?><?php echo $is_cart ? ' ge-cart-btn' : ''; ?>">
                <span class="ge-bn-ico">
                    <?php echo goecom_icon( $item['icon'], 22 ); ?>
                    <?php if ( $is_cart ) : ?>
                        <span class="ge-cart-count" data-ge-cart-count><?php echo esc_html( goecom_cart_count() ); ?></span>
                    <?php endif; ?>
                </span>
                <span class="ge-bn-label"><?php echo esc_html( $item['label'] ); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
