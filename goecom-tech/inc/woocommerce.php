<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


/** Helper: clean numeric price text for a product (no sr-only text) */
function goecom_clean_price( $product ) {
    if ( ! $product instanceof WC_Product ) return '';
    $price = $product->is_on_sale() ? $product->get_sale_price() : $product->get_price();
    return html_entity_decode( wp_strip_all_tags( wc_price( (float) $price ) ) );
}
function goecom_regular_price( $product ) {
    if ( ! $product instanceof WC_Product ) return '';
    if ( ! $product->is_on_sale() ) return '';
    $reg = $product->get_regular_price();
    if ( ! $reg ) return '';
    return html_entity_decode( wp_strip_all_tags( wc_price( (float) $reg ) ) );
}

/** Sale badge — mode: text | percent | save_percent | save_amount | hidden.
 *  Templates support {percent} {amount} {regular} {sale}. */
function goecom_render_sale_badge( $product ) {
    if ( ! $product instanceof WC_Product ) return '';
    $mode = get_theme_mod( 'goecom_badge_mode', 'percent' );
    if ( 'hidden' === $mode ) return '';
    if ( ! $product->is_on_sale() && in_array( $mode, array( 'percent', 'save_percent', 'save_amount' ), true ) ) return '';

    $regular = (float) $product->get_regular_price();
    $sale    = (float) ( $product->get_sale_price() !== '' ? $product->get_sale_price() : $product->get_price() );
    $percent = ( $regular > 0 && $sale > 0 && $regular > $sale ) ? (int) round( ( ( $regular - $sale ) / $regular ) * 100 ) : 0;
    $amount  = max( 0, $regular - $sale );

    $defaults = array(
        'text'         => __( 'Sale', 'goecom-tech' ),
        'percent'      => __( '-{percent}%', 'goecom-tech' ),
        'save_percent' => __( 'Save {percent}%', 'goecom-tech' ),
        'save_amount'  => __( 'Save {amount}', 'goecom-tech' ),
    );
    $template = trim( (string) get_theme_mod( 'goecom_badge_tpl_' . $mode, '' ) );
    if ( '' === $template ) {
        $template = isset( $defaults[ $mode ] ) ? $defaults[ $mode ] : $defaults['text'];
    }

    $label = strtr( $template, array(
        '{percent}' => (string) $percent,
        '{amount}'  => html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ) ),
        '{regular}' => html_entity_decode( wp_strip_all_tags( wc_price( $regular ) ) ),
        '{sale}'    => html_entity_decode( wp_strip_all_tags( wc_price( $sale ) ) ),
    ) );
    if ( '' === trim( $label ) ) return '';

    return '<span class="ge-badge ge-badge-sale ge-badge--' . esc_attr( $mode ) . '">' . esc_html( $label ) . '</span>';
}

/** Rating — visual stars + review count (renders even with 0 reviews). */
function goecom_render_rating( $product, $args = array() ) {
    if ( ! $product instanceof WC_Product ) return '';
    if ( 'yes' !== get_option( 'woocommerce_enable_review_rating' ) ) return '';
    $avg   = (float) $product->get_average_rating();
    $count = (int) $product->get_review_count();
    $full  = (int) floor( $avg );
    $half  = ( $avg - $full ) >= 0.25 && ( $avg - $full ) < 0.75;
    if ( ! $half && ( $avg - $full ) >= 0.75 ) $full++;
    $context = isset( $args['context'] ) ? $args['context'] : 'loop';

    $stars = '';
    for ( $i = 1; $i <= 5; $i++ ) {
        if ( $i <= $full )                    $stars .= '<span class="ge-rating__s is-full">★</span>';
        elseif ( $half && $i === $full + 1 )  $stars .= '<span class="ge-rating__s is-half">★</span>';
        else                                  $stars .= '<span class="ge-rating__s">★</span>';
    }
    return '<div class="ge-rating ge-rating--' . esc_attr( $context ) . '" aria-label="' . esc_attr( sprintf( __( 'Rated %1$s out of 5 based on %2$d reviews', 'goecom-tech' ), number_format_i18n( $avg, 1 ), $count ) ) . '">'
        . '<span class="ge-rating__stars" aria-hidden="true">' . $stars . '</span>'
        . '<span class="ge-rating__count">(' . esc_html( number_format_i18n( $count ) ) . ')</span>'
        . '</div>';
}

/** Theme support */
add_action( 'after_setup_theme', function() {
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 480,
        'single_image_width'    => 800,
        'product_grid' => array(
            'default_columns' => 4,
            'default_rows'    => 3,
            'min_columns'     => 1,
            'max_columns'     => 6,
            'min_rows'        => 1,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
} );

/** Wrappers */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', function() {
    echo '<main id="primary" class="ge-main ge-shop"><div class="ge-container">';
}, 10 );
add_action( 'woocommerce_after_main_content', function() {
    echo '</div></main>';
}, 10 );

/** Sidebar off on shop by default; user can re-enable */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/** Loop columns */
add_filter( 'loop_shop_columns', function() { return 4; } );
add_filter( 'loop_shop_per_page', function() { return 12; } );

/** Loop product card structure */
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

add_action( 'woocommerce_before_shop_loop_item', function() {
    global $product;
    echo '<div class="ge-card-media">';
    echo '<a href="' . esc_url( get_permalink() ) . '" class="ge-card-link">';
    echo woocommerce_get_product_thumbnail( 'goecom-card' );
    echo '</a>';
    if ( $product ) {
        echo goecom_render_sale_badge( $product );
    }
    echo '<button type="button" class="ge-wishlist-btn" data-product-id="' . esc_attr( $product ? $product->get_id() : 0 ) . '" aria-label="' . esc_attr__( 'Add to wishlist', 'goecom-tech' ) . '">' . goecom_icon( 'heart', 18 ) . '</button>';
    echo '</div>';
    echo '<div class="ge-card-body">';
}, 10 );

add_action( 'woocommerce_shop_loop_item_title', function() {
    echo '<h3 class="ge-card-title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
}, 10 );

add_action( 'woocommerce_after_shop_loop_item_title', function() {
    global $product;
    if ( $product ) echo goecom_render_rating( $product, array( 'context' => 'loop' ) );
}, 5 );
add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );

add_action( 'woocommerce_after_shop_loop_item', function() {
    global $product;
    if ( ! $product ) return;
    $product_id = $product->get_id();

    $layout_class = 'ge-card-actions--' . ( function_exists( 'goecom_get_btn_layout' ) ? goecom_get_btn_layout() : 'inline' );
    echo '<div class="ge-card-actions ' . esc_attr( $layout_class ) . '">';
    if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
        echo '<button type="button" class="ge-btn ge-btn-primary ge-add-to-cart" data-product-id="' . esc_attr( $product_id ) . '">' . esc_html( goecom_get_add_to_cart_text() ) . '</button>';
        echo '<button type="button" class="ge-btn ge-btn-outline ge-order-now" data-ge-order-now data-product-id="' . esc_attr( $product_id ) . '" data-product-title="' . esc_attr( $product->get_name() ) . '" data-product-price="' . esc_attr( goecom_clean_price( $product ) ) . '" data-product-regular="' . esc_attr( goecom_regular_price( $product ) ) . '" data-product-image="' . esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) ) . '">' . esc_html( goecom_get_order_now_text() ) . '</button>';
    } else {
        echo '<a class="ge-btn ge-btn-primary ge-select-options" href="' . esc_url( get_permalink( $product_id ) ) . '">' . esc_html__( 'View product', 'goecom-tech' ) . '</a>';
    }
    echo '</div>';
    echo '</div>'; // .ge-card-body
}, 10 );

/** Single product layout tweaks */
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
add_action( 'woocommerce_single_product_summary', function() {
    echo '<div class="ge-trust">';
    echo '<div class="ge-trust-item">' . goecom_icon( 'truck', 18 ) . '<span>' . esc_html__( 'Fast delivery', 'goecom-tech' ) . '</span></div>';
    echo '<div class="ge-trust-item">' . goecom_icon( 'shield', 18 ) . '<span>' . esc_html__( 'Secure payment', 'goecom-tech' ) . '</span></div>';
    echo '<div class="ge-trust-item">' . goecom_icon( 'refresh', 18 ) . '<span>' . esc_html__( '7-day return', 'goecom-tech' ) . '</span></div>';
    echo '</div>';
}, 35 );

/** Sticky mobile add-to-cart bar */
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
    global $product;
    if ( ! $product instanceof WC_Product ) {
        $product = wc_get_product( get_queried_object_id() );
    }
    if ( ! $product || ! in_array( $product->get_type(), array( 'simple', 'variable' ), true ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) return;
    ?>
    <div class="ge-sticky-buy ge-sticky-buy--single" aria-hidden="false">
        <div class="ge-sticky-buy__price"><?php echo $product->get_price_html(); ?></div>
        <div class="ge-sticky-buy__actions">
            <button type="button" class="ge-btn ge-btn-primary ge-sticky-buy__btn ge-sticky-buy__btn--full" data-ge-order-now data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" data-product-title="<?php echo esc_attr( $product->get_name() ); ?>" data-product-price="<?php echo esc_attr( goecom_clean_price( $product ) ); ?>" data-product-regular="<?php echo esc_attr( goecom_regular_price( $product ) ); ?>" data-product-image="<?php echo esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) ); ?>"><?php echo esc_html( goecom_get_order_now_text() ); ?></button>
        </div>
    </div>
    <?php
} );

/** Number of related products */
add_filter( 'woocommerce_output_related_products_args', function( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

/** Cart / checkout page design without overriding WooCommerce templates. */
add_action( 'woocommerce_before_cart', function() {
    ?>
    <section class="ge-cart-hero">
        <div>
            <span class="ge-cart-eyebrow"><?php esc_html_e( 'Shopping cart', 'goecom-tech' ); ?></span>
            <h1><?php esc_html_e( 'Review your selected items', 'goecom-tech' ); ?></h1>
        </div>
        <a class="ge-btn ge-btn-outline" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue shopping', 'goecom-tech' ); ?></a>
    </section>
    <?php
}, 5 );

add_action( 'woocommerce_before_checkout_form', function() {
    ?>
    <section class="ge-checkout-hero">
        <div class="ge-checkout-hero__text">
            <span class="ge-cart-eyebrow"><?php esc_html_e( 'Secure checkout', 'goecom-tech' ); ?></span>
            <h1><?php esc_html_e( 'Complete your order', 'goecom-tech' ); ?></h1>
            <p><?php esc_html_e( 'Just a few details and your order is on its way.', 'goecom-tech' ); ?></p>
        </div>
        <ol class="ge-checkout-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'goecom-tech' ); ?>">
            <li class="ge-ck-step ge-ck-step--done"><span class="ge-ck-step__num">1</span><span class="ge-ck-step__label"><?php esc_html_e( 'Cart', 'goecom-tech' ); ?></span></li>
            <li class="ge-ck-step ge-ck-step--active"><span class="ge-ck-step__num">2</span><span class="ge-ck-step__label"><?php esc_html_e( 'Details', 'goecom-tech' ); ?></span></li>
            <li class="ge-ck-step"><span class="ge-ck-step__num">3</span><span class="ge-ck-step__label"><?php esc_html_e( 'Done', 'goecom-tech' ); ?></span></li>
        </ol>
    </section>
    <?php
}, 5 );

/** Pagination */
add_filter( 'woocommerce_pagination_args', function( $args ) {
    $args['prev_text'] = '&larr; ' . __( 'Prev', 'goecom-tech' );
    $args['next_text'] = __( 'Next', 'goecom-tech' ) . ' &rarr;';
    return $args;
} );

/** Helper: render a product loop by query args */
function goecom_section_product_args( $manual_setting_id, $fallback_args, $count = 8 ) {
    $ids = function_exists( 'goecom_get_manual_product_ids' ) ? goecom_get_manual_product_ids( $manual_setting_id ) : array();
    if ( empty( $ids ) ) {
        return $fallback_args;
    }
    return array(
        'post_type'           => 'product',
        'post_status'         => 'publish',
        'posts_per_page'      => count( $ids ),
        'post__in'            => $ids,
        'orderby'             => 'post__in',
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    );
}

function goecom_render_product_loop( $args, $columns = 4 ) {
    $defaults = array(
        'post_type'      => 'product',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'ignore_sticky_posts' => true,
    );
    $q = new WP_Query( wp_parse_args( $args, $defaults ) );
    if ( ! $q->have_posts() ) {
        echo '<p class="ge-empty">' . esc_html__( 'No products yet.', 'goecom-tech' ) . '</p>';
        return;
    }
    woocommerce_product_loop_start();
    while ( $q->have_posts() ) {
        $q->the_post();
        wc_get_template_part( 'content', 'product' );
    }
    woocommerce_product_loop_end();
    wp_reset_postdata();
}


/** Single product Order Now button beside Add to Cart */
add_action( 'woocommerce_after_add_to_cart_button', function() {
    global $product;
    if ( ! $product instanceof WC_Product ) return;
    if ( ! in_array( $product->get_type(), array( 'simple', 'variable' ), true ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) return;
    echo '<button type="button" class="button ge-single-order-now" data-ge-order-now data-product-id="' . esc_attr( $product->get_id() ) . '" data-product-title="' . esc_attr( $product->get_name() ) . '" data-product-price="' . esc_attr( goecom_clean_price( $product ) ) . '" data-product-regular="' . esc_attr( goecom_regular_price( $product ) ) . '" data-product-image="' . esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) ) . '">' . esc_html( goecom_get_order_now_text() ) . '</button>';
} );

/** Custom Single Product Extra CTA buttons (WhatsApp, Call, Messenger, etc.) below Order Now */
function goecom_get_official_btn_palette( $icon ) {
    $palettes = array(
        'whatsapp'  => array( 'bg' => '#25D366', 'gradient' => 'linear-gradient(135deg,#25D366,#128C7E)', 'color' => '#ffffff', 'shadow' => 'rgba(37,211,102,.35)' ),
        'phone'     => array( 'bg' => '#059669', 'gradient' => 'linear-gradient(135deg,#10B981,#047857)', 'color' => '#ffffff', 'shadow' => 'rgba(5,150,105,.35)' ),
        'messenger' => array( 'bg' => '#0084FF', 'gradient' => 'linear-gradient(135deg,#00B2FF,#006AFF)', 'color' => '#ffffff', 'shadow' => 'rgba(0,132,255,.35)' ),
        'telegram'  => array( 'bg' => '#26A5E4', 'gradient' => 'linear-gradient(135deg,#2AABEE,#229ED9)', 'color' => '#ffffff', 'shadow' => 'rgba(38,165,228,.35)' ),
        'facebook'  => array( 'bg' => '#1877F2', 'gradient' => 'linear-gradient(135deg,#1877F2,#0C5DC7)', 'color' => '#ffffff', 'shadow' => 'rgba(24,119,242,.35)' ),
        'instagram' => array( 'bg' => '#DD2A7B', 'gradient' => 'linear-gradient(135deg,#F58529,#DD2A7B,#8134AF)', 'color' => '#ffffff', 'shadow' => 'rgba(221,42,123,.35)' ),
        'mail'      => array( 'bg' => '#4F46E5', 'gradient' => 'linear-gradient(135deg,#6366F1,#4338CA)', 'color' => '#ffffff', 'shadow' => 'rgba(79,70,229,.35)' ),
        'cart'      => array( 'bg' => '#0066FF', 'gradient' => 'linear-gradient(135deg,var(--ge-primary),var(--ge-primary-600))', 'color' => '#ffffff', 'shadow' => 'rgba(0,102,255,.30)' ),
        'store'     => array( 'bg' => '#0F172A', 'gradient' => 'linear-gradient(135deg,#1E293B,#0F172A)', 'color' => '#ffffff', 'shadow' => 'rgba(15,23,42,.28)' ),
        'tag'       => array( 'bg' => '#EA580C', 'gradient' => 'linear-gradient(135deg,#F97316,#C2410C)', 'color' => '#ffffff', 'shadow' => 'rgba(234,88,12,.32)' ),
        'shield'    => array( 'bg' => '#0D9488', 'gradient' => 'linear-gradient(135deg,#14B8A6,#0F766E)', 'color' => '#ffffff', 'shadow' => 'rgba(13,148,136,.32)' ),
    );
    return isset( $palettes[ $icon ] ) ? $palettes[ $icon ] : array(
        'bg'       => 'var(--ge-primary)',
        'gradient' => 'var(--ge-primary)',
        'color'    => '#ffffff',
        'shadow'   => 'rgba(0,102,255,.28)',
    );
}

add_action( 'woocommerce_after_add_to_cart_form', function() {
    global $product;
    if ( ! $product instanceof WC_Product ) return;

    $buttons = array();
    $allowed_protocols = array( 'http', 'https', 'tel', 'mailto', 'sms', 'whatsapp', 'viber' );

    for ( $idx = 1; $idx <= 3; $idx++ ) {
        $prefix = "goecom_single_extra_btn_{$idx}";
        if ( ! get_theme_mod( "{$prefix}_show", false ) ) continue;

        $label = trim( (string) get_theme_mod( "{$prefix}_text", '' ) );
        $raw_url = trim( (string) get_theme_mod( "{$prefix}_url", '' ) );
        if ( '' === $label || '' === $raw_url ) continue;

        $resolved_url = strtr( $raw_url, array(
            '{product}' => rawurlencode( $product->get_name() ),
            '{price}'   => rawurlencode( goecom_clean_price( $product ) ),
            '{url}'     => rawurlencode( get_permalink( $product->get_id() ) ),
        ) );
        $href = esc_url( $resolved_url, $allowed_protocols );
        if ( '' === $href ) continue;

        $icon        = sanitize_key( (string) get_theme_mod( "{$prefix}_icon", 1 === $idx ? 'whatsapp' : ( 2 === $idx ? 'phone' : 'messenger' ) ) );
        $custom_icon = trim( (string) get_theme_mod( "{$prefix}_custom_icon", '' ) );
        $color_mode  = (string) get_theme_mod( "{$prefix}_color_mode", 'official' );
        $custom_bg   = (string) get_theme_mod( "{$prefix}_bg", '#25D366' );
        $custom_fg   = (string) get_theme_mod( "{$prefix}_color", '#ffffff' );
        $new_tab     = (bool) get_theme_mod( "{$prefix}_newtab", true );

        if ( preg_match( '/^(tel|mailto|sms):/i', $href ) ) {
            $new_tab = false;
        }

        $palette = goecom_get_official_btn_palette( $icon );
        if ( 'custom' === $color_mode ) {
            $bg     = $custom_bg ?: $palette['bg'];
            $fg     = $custom_fg ?: '#ffffff';
            $border = $bg;
            $shadow = '0 10px 22px -14px rgba(15,23,42,.4)';
        } elseif ( 'outline' === $color_mode ) {
            $accent = $custom_bg ?: $palette['bg'];
            $bg     = 'transparent';
            $fg     = ( $custom_fg && '#ffffff' !== strtolower( $custom_fg ) ) ? $custom_fg : $accent;
            $border = $accent;
            $shadow = 'none';
        } else {
            $bg     = $palette['gradient'];
            $fg     = $palette['color'];
            $border = 'transparent';
            $shadow = '0 10px 22px -12px ' . $palette['shadow'];
        }

        $buttons[] = array(
            'label'       => $label,
            'href'        => $href,
            'icon'        => $icon,
            'custom_icon' => $custom_icon,
            'mode'        => $color_mode,
            'style'       => sprintf( '--ge-eb-bg:%s;--ge-eb-fg:%s;--ge-eb-bd:%s;--ge-eb-sh:%s', $bg, $fg, $border, $shadow ),
            'new_tab'     => $new_tab,
        );
    }

    if ( empty( $buttons ) ) return;

    echo '<div class="ge-single-extra-btns ge-single-extra-btns--count-' . count( $buttons ) . '">';
    foreach ( $buttons as $b ) {
        $target = $b['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : '';
        echo '<a class="ge-extra-btn ge-extra-btn--' . esc_attr( $b['mode'] ) . ' ge-extra-btn--icon-' . esc_attr( $b['icon'] ) . '" href="' . $b['href'] . '" style="' . esc_attr( $b['style'] ) . '"' . $target . '>';
        if ( $b['custom_icon'] ) {
            echo '<span class="ge-extra-btn__ic ge-extra-btn__ic--img"><img src="' . esc_url( $b['custom_icon'] ) . '" alt="" loading="lazy" /></span>';
        } elseif ( 'none' !== $b['icon'] && function_exists( 'goecom_extra_btn_icon' ) ) {
            $svg = goecom_extra_btn_icon( $b['icon'], 20 );
            if ( $svg ) {
                echo '<span class="ge-extra-btn__ic" aria-hidden="true">' . $svg . '</span>';
            }
        }
        echo '<span class="ge-extra-btn__txt">' . esc_html( $b['label'] ) . '</span>';
        echo '</a>';
    }
    echo '</div>';
}, 15 );

/** Quick checkout modal markup — v1.7.4: native WooCommerce fields + WC shipping zones */
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'WC' ) ) return;
    if ( is_admin() ) return;

    // Make sure the checkout fields are loaded (so Checkout Field Editor & WC core filters apply)
    if ( ! WC()->checkout ) return;
    $checkout       = WC()->checkout();
    $billing_fields = $checkout->get_checkout_fields( 'billing' );
    $order_fields   = $checkout->get_checkout_fields( 'order' );

    // Available payment gateways
    $gateways = array();
    if ( WC()->payment_gateways ) {
        foreach ( WC()->payment_gateways->get_available_payment_gateways() as $gw ) {
            $gateways[ $gw->id ] = $gw;
        }
    }
    ?>
    <div class="ge-quick-modal" data-ge-quick-modal hidden>
        <div class="ge-quick-modal__backdrop" data-ge-quick-close></div>
        <section class="ge-quick-modal__panel" role="dialog" aria-modal="true" aria-labelledby="ge-quick-title">
            <button type="button" class="ge-quick-modal__close" data-ge-quick-close aria-label="<?php esc_attr_e( 'Close', 'goecom-tech' ); ?>">&times;</button>

            <header class="ge-quick-modal__head">
                <span class="ge-quick-modal__eyebrow"><?php esc_html_e( 'Instant Checkout', 'goecom-tech' ); ?></span>
                <h2 id="ge-quick-title"><?php esc_html_e( 'Complete your order', 'goecom-tech' ); ?></h2>
                <p><?php esc_html_e( 'Fill in your details below. We will deliver right to your door.', 'goecom-tech' ); ?></p>
            </header>

            <div class="ge-quick-modal__body">
                <form class="ge-quick-form<?php echo ! is_checkout() ? ' checkout woocommerce-checkout' : ''; ?>" data-ge-quick-form method="post" enctype="multipart/form-data" novalidate>

                    <!-- Step 1 — Billing details (uses standard WooCommerce fields, respects Checkout Field Editor) -->
                    <div class="ge-qf-section">
                        <h4 class="ge-qf-section__title"><span class="ge-qf-step">1</span><?php esc_html_e( 'Your details', 'goecom-tech' ); ?></h4>
                        <div class="ge-qf-wc woocommerce-billing-fields">
                            <?php
                            // Sort by priority just like WC checkout
                            if ( function_exists( 'wc_checkout_fields_uasort_comparison' ) ) {
                                uasort( $billing_fields, 'wc_checkout_fields_uasort_comparison' );
                            }
                            foreach ( $billing_fields as $key => $field ) {
                                $value = $checkout->get_value( $key );
                                woocommerce_form_field( $key, $field, $value );
                            }
                            // Order notes (respects "Enable order notes" setting)
                            if ( isset( $order_fields['order_comments'] ) ) {
                                woocommerce_form_field( 'order_comments', $order_fields['order_comments'], $checkout->get_value( 'order_comments' ) );
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Step 2 — Real WooCommerce shipping methods (zones / rates) -->
                    <div class="ge-qf-section ge-qf-shipping" data-ge-shipping-section hidden>
                        <h4 class="ge-qf-section__title"><span class="ge-qf-step">2</span><?php esc_html_e( 'Shipping method', 'goecom-tech' ); ?></h4>
                        <div class="ge-qf-shipping-list" data-ge-shipping-methods>
                            <p class="ge-qf-shipping-empty" data-ge-shipping-empty><?php esc_html_e( 'Enter your address to see shipping options.', 'goecom-tech' ); ?></p>
                        </div>
                    </div>

                    <?php if ( $gateways ) : ?>
                    <!-- Step 3 — Payment method -->
                    <div class="ge-qf-section ge-qf-pay">
                        <h4 class="ge-qf-section__title"><span class="ge-qf-step">3</span><?php esc_html_e( 'Payment method', 'goecom-tech' ); ?></h4>
                        <div class="ge-qf-pay-grid">
                            <?php $i = 0; foreach ( $gateways as $id => $gw ) : ?>
                                <label class="ge-qf-pay-opt">
                                    <input type="radio" name="payment_method" value="<?php echo esc_attr( $id ); ?>" <?php checked( $i, 0 ); ?>>
                                    <span class="ge-qf-pay-card">
                                        <strong><?php echo esc_html( $gw->get_title() ); ?></strong>
                                        <small><?php echo wp_kses_post( $gw->get_description() ); ?></small>
                                    </span>
                                </label>
                            <?php $i++; endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="ge-qf-error" data-ge-qf-error hidden></div>
                    <button type="submit" class="ge-btn ge-btn-primary ge-qf-submit" data-ge-qf-submit>
                        <span class="ge-qf-submit-text"><?php esc_html_e( 'Place order', 'goecom-tech' ); ?></span>
                    </button>
                    <p class="ge-qf-secure">🔒 <?php esc_html_e( 'Your information is safe and encrypted.', 'goecom-tech' ); ?></p>
                </form>

                <aside class="ge-quick-summary" data-ge-quick-summary>
                    <h4><?php esc_html_e( 'Order Summary', 'goecom-tech' ); ?></h4>
                    <div class="ge-quick-product">
                        <div class="ge-quick-product__img"><img src="" alt="" data-ge-quick-image></div>
                        <div class="ge-quick-product__meta">
                            <strong data-ge-quick-title></strong>
                            <div class="ge-quick-product__price">
                                <span class="ge-price-sale" data-ge-quick-price></span>
                                <del class="ge-price-regular" data-ge-quick-regular hidden></del>
                            </div>
                            <div class="ge-quick-qty-stepper" data-ge-qty-stepper>
                                <button type="button" class="ge-quick-qty-btn" data-ge-qty-dec aria-label="<?php esc_attr_e( 'Decrease quantity', 'goecom-tech' ); ?>">−</button>
                                <span class="ge-quick-qty-num" data-ge-quick-qty>1</span>
                                <button type="button" class="ge-quick-qty-btn" data-ge-qty-inc aria-label="<?php esc_attr_e( 'Increase quantity', 'goecom-tech' ); ?>">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="ge-quick-coupon">
                        <input type="text" placeholder="<?php esc_attr_e( 'Coupon code', 'goecom-tech' ); ?>" data-ge-coupon-input>
                        <button type="button" class="ge-btn ge-btn-outline" data-ge-coupon-apply><?php esc_html_e( 'Apply', 'goecom-tech' ); ?></button>
                    </div>
                    <div class="ge-quick-coupon-msg" data-ge-coupon-msg hidden></div>

                    <ul class="ge-quick-totals" data-ge-quick-totals></ul>
                </aside>
            </div>
        </section>
    </div>
    <?php
} );

/* === v1.6.2 — Bulletproof remove of default WC loop add-to-cart === */
/* Some shortcodes/widgets re-add the default button. Strip it at multiple safety points. */
add_action( 'wp_loaded', function() {
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
}, 99 );
add_action( 'woocommerce_before_shop_loop', function() {
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
}, 1 );
add_action( 'woocommerce_shortcode_before_products_loop', function() {
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
}, 1 );
/* Last-resort CSS-level hide if any 3rd-party still injects it */
add_action( 'wp_head', function() {
    echo '<style id="ge-hide-default-atc">ul.products li.product .ge-card-actions ~ .button.add_to_cart_button,ul.products li.product .ge-card-actions ~ a.add_to_cart_button,ul.products li.product .ge-card-body > .button.add_to_cart_button,ul.products li.product .ge-card-body > a.add_to_cart_button,ul.products li.product .ge-card-body > .added_to_cart{display:none!important}</style>';
}, 99 );

/* === v1.6.4 — Custom My-Account "Order Tracking" endpoint =================== */

/** Register the rewrite endpoint */
add_action( 'init', function() {
	add_rewrite_endpoint( 'track', EP_ROOT | EP_PAGES );
} );

/** Make WC aware of the new query var so it dispatches the action */
add_filter( 'woocommerce_get_query_vars', function( $vars ) {
	$vars['track'] = 'track';
	return $vars;
} );

/** Auto-flush rewrite rules once after activation/upgrade */
add_action( 'after_switch_theme', function() { flush_rewrite_rules(); } );
add_action( 'init', function() {
	if ( get_option( 'goecom_flush_164' ) !== '1' ) {
		flush_rewrite_rules( false );
		update_option( 'goecom_flush_164', '1' );
	}
}, 99 );

/** Insert "Order Tracking" into the My Account menu (after Orders) */
add_filter( 'woocommerce_account_menu_items', function( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['track'] = __( 'Order Tracking', 'goecom-tech' );
		}
	}
	if ( ! isset( $new['track'] ) ) {
		// Fallback if 'orders' wasn't present
		$logout = isset( $new['customer-logout'] ) ? $new['customer-logout'] : null;
		if ( $logout ) unset( $new['customer-logout'] );
		$new['track'] = __( 'Order Tracking', 'goecom-tech' );
		if ( $logout ) $new['customer-logout'] = $logout;
	}
	return $new;
} );

/** Endpoint title */
add_filter( 'woocommerce_endpoint_track_title', function() {
	return __( 'Order Tracking', 'goecom-tech' );
} );

/** Render the endpoint content */
add_action( 'woocommerce_account_track_endpoint', function() {
	wc_get_template( 'myaccount/track.php' );
} );

/** Variation display mode (dropdown | buttons | radio); JS builds controls synced to native selects. */
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', function( $html, $args ) {
    $mode = get_theme_mod( 'goecom_variation_style', 'buttons' );
    if ( ! in_array( $mode, array( 'dropdown', 'buttons', 'radio' ), true ) ) $mode = 'buttons';
    $name = isset( $args['attribute'] ) ? wc_attribute_label( $args['attribute'] ) . ' ' . $args['attribute'] : '';
    $is_color = (bool) preg_match( '/colou?r|রং|রঙ|কালার/iu', $name );
    return '<div class="ge-variation" data-ge-variation="' . esc_attr( $mode ) . '" data-ge-color="' . ( $is_color ? '1' : '0' ) . '">' . $html . '</div>';
}, 20, 2 );
