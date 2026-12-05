<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ge-offcanvas" data-ge-offcanvas hidden>
    <div class="ge-offcanvas__overlay" data-ge-toggle="offcanvas"></div>
    <aside class="ge-offcanvas__panel" role="dialog" aria-label="<?php esc_attr_e( 'Mobile menu', 'goecom-tech' ); ?>">
        <div class="ge-offcanvas__head">
            <?php goecom_branding(); ?>
            <button type="button" class="ge-icon-btn" data-ge-toggle="offcanvas" aria-label="<?php esc_attr_e( 'Close', 'goecom-tech' ); ?>"><?php echo goecom_icon( 'close', 22 ); ?></button>
        </div>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'mobile',
            'container'      => false,
            'menu_class'     => 'ge-offcanvas__menu',
            'fallback_cb'    => function() {
                echo '<ul class="ge-offcanvas__menu">';
                echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'হোম', 'goecom-tech' ) . '</a></li>';
                if ( function_exists( 'wc_get_page_permalink' ) ) {
                    echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'সব প্রোডাক্ট', 'goecom-tech' ) . '</a></li>';
                }
                if ( taxonomy_exists( 'product_cat' ) ) {
                    $terms = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'number'     => 20,
                        'exclude'    => array( get_option( 'default_product_cat' ) ),
                        'orderby'    => 'name',
                    ) );
                    if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
                        echo '<li class="ge-offcanvas__heading">' . esc_html__( 'ক্যাটাগরি', 'goecom-tech' ) . '</li>';
                        foreach ( $terms as $t ) {
                            printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
                        }
                    }
                }
                if ( function_exists( 'wc_get_page_permalink' ) ) {
                    echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'My account', 'goecom-tech' ) . '</a></li>';
                }
                echo '</ul>';
            },
        ) );
        ?>
    </aside>
</div>
