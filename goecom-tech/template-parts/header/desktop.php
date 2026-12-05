<?php if ( ! defined( 'ABSPATH' ) ) exit;
$show_top = (bool) get_theme_mod( 'goecom_top_show', true );

// Build LEFT items (text, optional url)
$top_left = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $t = trim( (string) get_theme_mod( 'goecom_top_left' . $i . '_text', '' ) );
    if ( $t === '' ) continue;
    $top_left[] = array(
        'text' => $t,
        'url'  => trim( (string) get_theme_mod( 'goecom_top_left' . $i . '_url', '' ) ),
    );
}
// Legacy fallback: old single message becomes left item 1
if ( empty( $top_left ) ) {
    $legacy_msg = trim( (string) get_theme_mod( 'goecom_top_message', __( 'Free delivery on orders over BDT 5,000', 'goecom-tech' ) ) );
    if ( $legacy_msg !== '' ) {
        $top_left[] = array( 'text' => $legacy_msg, 'url' => '' );
    }
}

// Build RIGHT items (text, url, icon, style)
$top_right = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $t = trim( (string) get_theme_mod( 'goecom_top_right' . $i . '_text', '' ) );
    if ( $t === '' ) continue;
    $top_right[] = array(
        'text'  => $t,
        'url'   => trim( (string) get_theme_mod( 'goecom_top_right' . $i . '_url', '' ) ),
        'icon'  => trim( (string) get_theme_mod( 'goecom_top_right' . $i . '_icon', '' ) ),
        'style' => get_theme_mod( 'goecom_top_right' . $i . '_style', 'link' ),
    );
}
// Legacy fallback: old link1/link2 become right items 1/2 as plain links
if ( empty( $top_right ) ) {
    $l1t = trim( (string) get_theme_mod( 'goecom_top_link1_text', __( 'Track order', 'goecom-tech' ) ) );
    $l1u = trim( (string) get_theme_mod( 'goecom_top_link1_url', '' ) );
    if ( ! $l1u ) { $l1u = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '#'; }
    if ( $l1t !== '' ) $top_right[] = array( 'text' => $l1t, 'url' => $l1u, 'icon' => '', 'style' => 'link' );
    $l2t = trim( (string) get_theme_mod( 'goecom_top_link2_text', __( 'Help', 'goecom-tech' ) ) );
    $l2u = trim( (string) get_theme_mod( 'goecom_top_link2_url', '#' ) );
    if ( $l2t !== '' ) $top_right[] = array( 'text' => $l2t, 'url' => $l2u, 'icon' => '', 'style' => 'link' );
}

$all_label     = get_theme_mod( 'goecom_search_all_label', __( 'All categories', 'goecom-tech' ) );
$search_ph     = get_theme_mod( 'goecom_search_placeholder', __( 'Search any product…', 'goecom-tech' ) );
if ( 'Search smartphones, laptops, accessories…' === $search_ph ) {
    $search_ph = __( 'Search any product…', 'goecom-tech' );
}

$show_wish     = (bool) get_theme_mod( 'goecom_icon_wishlist_show', true );
$show_cart     = (bool) get_theme_mod( 'goecom_icon_cart_show', true );
$show_acct     = (bool) get_theme_mod( 'goecom_icon_account_show', true );
$wishlist_url  = get_theme_mod( 'goecom_icon_wishlist_url', '' );
if ( ! $wishlist_url ) { $wishlist_url = home_url( '/wishlist/' ); }
?>
<header class="ge-header ge-header--desktop" role="banner">
    <?php if ( $show_top && ( ! empty( $top_left ) || ! empty( $top_right ) ) ) : ?>
    <div class="ge-header__top">
        <div class="ge-container ge-header__top-inner">
            <div class="ge-header__top-left">
                <?php foreach ( $top_left as $it ) : ?>
                    <?php if ( ! empty( $it['url'] ) ) : ?>
                        <a class="ge-header__top-text" href="<?php echo esc_url( $it['url'] ); ?>"><?php echo esc_html( $it['text'] ); ?></a>
                    <?php else : ?>
                        <span class="ge-header__top-text"><?php echo esc_html( $it['text'] ); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <nav class="ge-header__top-nav" aria-label="<?php esc_attr_e( 'Top', 'goecom-tech' ); ?>">
                <?php foreach ( $top_right as $it ) :
                    $style = in_array( $it['style'], array( 'link', 'button', 'outline' ), true ) ? $it['style'] : 'link';
                    $cls   = 'ge-header__top-item ge-header__top-item--' . $style;
                    if ( ! empty( $it['icon'] ) ) $cls .= ' has-icon';
                    $url   = ! empty( $it['url'] ) ? $it['url'] : '#';
                ?>
                    <a class="<?php echo esc_attr( $cls ); ?>" href="<?php echo esc_url( $url ); ?>">
                        <?php if ( ! empty( $it['icon'] ) ) echo goecom_icon( $it['icon'], 14 ); ?>
                        <span><?php echo esc_html( $it['text'] ); ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
    <?php endif; ?>

    <div class="ge-container ge-header__main">
        <div class="ge-header__brand">
            <?php goecom_branding(); ?>
        </div>
        <form role="search" method="get" class="ge-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="hidden" name="post_type" value="product" />
            <select name="product_cat" class="ge-search__cat" aria-label="<?php esc_attr_e( 'Category', 'goecom-tech' ); ?>">
                <option value=""><?php echo esc_html( $all_label ); ?></option>
                <?php
                if ( taxonomy_exists( 'product_cat' ) ) {
                    $terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'number' => 50 ) );
                    if ( ! is_wp_error( $terms ) ) {
                        foreach ( $terms as $t ) {
                            printf( '<option value="%s">%s</option>', esc_attr( $t->slug ), esc_html( $t->name ) );
                        }
                    }
                }
                ?>
            </select>
            <input type="search" name="s" class="ge-search__input" placeholder="<?php echo esc_attr( $search_ph ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
            <button type="submit" class="ge-search__btn" aria-label="<?php esc_attr_e( 'Search', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'search', 20 ); ?></button>
        </form>
        <div class="ge-header__actions">
            <?php if ( get_theme_mod( 'goecom_dark_toggle_show', true ) ) : ?>
                <button type="button" class="ge-icon-btn ge-theme-toggle" data-ge-theme-toggle aria-label="<?php esc_attr_e( 'Toggle dark mode', 'goecom-tech' ); ?>" title="<?php esc_attr_e( 'Toggle dark mode', 'goecom-tech' ); ?>">
                    <svg class="ge-theme-toggle__sun" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                    <svg class="ge-theme-toggle__moon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
            <?php endif; ?>
            <?php if ( $show_wish ) : ?>
                <a href="<?php echo esc_url( $wishlist_url ); ?>" class="ge-icon-btn ge-wishlist-link" aria-label="<?php esc_attr_e( 'Wishlist', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'heart', 22 ); ?><span class="ge-cart-count" data-ge-wishlist-count hidden>0</span></a>
            <?php endif; ?>
            <?php if ( $show_cart ) : ?>
                <a href="<?php echo function_exists( 'wc_get_cart_url' ) ? esc_url( wc_get_cart_url() ) : '#'; ?>" class="ge-icon-btn ge-cart-btn" aria-label="<?php esc_attr_e( 'Cart', 'goecom-tech' ); ?>">
                    <?php echo goecom_icon( 'cart', 22 ); ?>
                    <span class="ge-cart-count" data-ge-cart-count><?php echo esc_html( goecom_cart_count() ); ?></span>
                </a>
            <?php endif; ?>
            <?php if ( $show_acct ) : ?>
                <a href="<?php echo function_exists( 'wc_get_page_permalink' ) ? esc_url( wc_get_page_permalink( 'myaccount' ) ) : '#'; ?>" class="ge-icon-btn" aria-label="<?php esc_attr_e( 'Account', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'user', 22 ); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php
    $nav_show  = (bool) get_theme_mod( 'goecom_nav_show', true );
    $nav_order = get_theme_mod( 'goecom_nav_order', 'menu_cats' );
    $nav_menu  = (int) get_theme_mod( 'goecom_nav_menu_id', 0 );

    // Collect picked categories
    $nav_cat_items = array();
    for ( $i = 1; $i <= 12; $i++ ) {
        $slug = get_theme_mod( "goecom_nav_cat_{$i}", '' );
        if ( $slug && taxonomy_exists( 'product_cat' ) ) {
            $term = get_term_by( 'slug', $slug, 'product_cat' );
            if ( $term && ! is_wp_error( $term ) ) { $nav_cat_items[] = $term; }
        }
    }

    $render_menu = function() use ( $nav_menu ) {
        $args = array(
            'container'   => false,
            'menu_class'  => 'ge-nav__list',
            'items_wrap'  => '%3$s',
            'fallback_cb' => function() {
                echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'হোম', 'goecom-tech' ) . '</a></li>';
                if ( function_exists( 'wc_get_page_permalink' ) ) {
                    echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'সব প্রোডাক্ট', 'goecom-tech' ) . '</a></li>';
                }
            },
        );
        if ( $nav_menu > 0 ) { $args['menu'] = $nav_menu; } else { $args['theme_location'] = 'primary'; }
        wp_nav_menu( $args );
    };

    $render_cats = function() use ( $nav_cat_items ) {
        foreach ( $nav_cat_items as $t ) {
            printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
        }
    };

    if ( $nav_show ) :
    ?>
    <nav class="ge-nav" aria-label="<?php esc_attr_e( 'Primary', 'goecom-tech' ); ?>">
        <div class="ge-container">
            <ul class="ge-nav__list">
            <?php
            switch ( $nav_order ) {
                case 'menu_only':
                    $render_menu();
                    break;
                case 'cats_only':
                    $render_cats();
                    break;
                case 'cats_menu':
                    $render_cats();
                    $render_menu();
                    break;
                case 'menu_cats':
                default:
                    $render_menu();
                    $render_cats();
            }
            ?>
            </ul>
        </div>
    </nav>
    <?php endif; ?>
</header>
