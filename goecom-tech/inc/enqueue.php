<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function goecom_enqueue() {
    $ver = GOECOM_VERSION;

    // Fonts. URL is filterable so the Customizer "Design" section can swap fonts.
    $fonts_url = apply_filters(
        'goecom_fonts_url',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&family=Hind+Siliguri:wght@400;500;600&display=swap'
    );
    wp_enqueue_style( 'goecom-fonts', $fonts_url, array(), null );

    wp_enqueue_style( 'goecom-base', GOECOM_URI . '/style.css', array(), $ver );
    wp_enqueue_style( 'goecom-theme', GOECOM_URI . '/assets/css/theme.css', array( 'goecom-base' ), $ver );

    if ( wp_is_mobile() ) {
        wp_enqueue_style( 'goecom-mobile', GOECOM_URI . '/assets/css/mobile.css', array( 'goecom-theme' ), $ver );
    } else {
        wp_enqueue_style( 'goecom-mobile', GOECOM_URI . '/assets/css/mobile.css', array( 'goecom-theme' ), $ver, '(max-width: 1023px)' );
    }

    if ( function_exists( 'is_woocommerce' ) ) {
        // Load WC card styles everywhere — product cards (and their order/add buttons)
        // can appear on the home page, landing pages, Elementor templates etc.,
        // not only on WooCommerce-owned pages.
        wp_enqueue_style( 'goecom-woo', GOECOM_URI . '/assets/css/woocommerce.css', array( 'goecom-theme' ), $ver );
    }

    wp_enqueue_script( 'goecom-theme', GOECOM_URI . '/assets/js/theme.js', array(), $ver, true );
    wp_script_add_data( 'goecom-theme', 'defer', true );

    if ( function_exists( 'is_woocommerce' ) ) {
        // Load WC country/state JS + select2 + checkout styles everywhere so the popup
        // checkout has working country/state dropdowns and standard WC field behaviour.
        if ( ! is_checkout() ) {
            wp_enqueue_script( 'wc-country-select' );
            wp_enqueue_script( 'wc-address-i18n' );
            wp_enqueue_script( 'selectWoo' );
            wp_enqueue_style( 'select2' );
        }

        wp_enqueue_script( 'goecom-cart', GOECOM_URI . '/assets/js/cart.js', array( 'jquery' ), $ver, true );
        wp_script_add_data( 'goecom-cart', 'defer', true );
        wp_localize_script( 'goecom-cart', 'GoEcomCart', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'wc_ajax_url' => function_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( '%%endpoint%%' ) : '',
            'nonce'    => wp_create_nonce( 'goecom-cart' ),
            'update_order_review_nonce' => wp_create_nonce( 'update-order-review' ),
            'i18n'     => array(
                'added'   => __( 'Added to cart', 'goecom-tech' ),
                'error'   => __( 'Could not add to cart', 'goecom-tech' ),
                'loading'       => __( 'Adding…', 'goecom-tech' ),
                'processing'    => __( 'Placing order…', 'goecom-tech' ),
                'selected'      => __( 'Selected product', 'goecom-tech' ),
                'order_now'     => __( 'Order Now', 'goecom-tech' ),
                'checkout_now'  => __( 'Checkout now', 'goecom-tech' ),
                'continue_shop' => __( 'Continue shopping', 'goecom-tech' ),
                'no_shipping'   => __( 'No shipping methods available for this address.', 'goecom-tech' ),
                'choose_shipping' => __( 'Please select a shipping method.', 'goecom-tech' ),
            ),
        ) );
    }

    if ( function_exists( 'is_product' ) && is_product() ) {
        wp_enqueue_script( 'goecom-gallery', GOECOM_URI . '/assets/js/gallery.js', array(), $ver, true );
        wp_script_add_data( 'goecom-gallery', 'defer', true );
    }

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'goecom_enqueue' );

/** Preconnect for Google Fonts */
function goecom_resource_hints( $hints, $relation ) {
    if ( 'preconnect' === $relation ) {
        $hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
    }
    return $hints;
}
add_filter( 'wp_resource_hints', 'goecom_resource_hints', 10, 2 );

/** Inline critical CSS in <head> for fast first paint */
function goecom_critical_css() {
    $file = GOECOM_DIR . '/assets/css/critical.css';
    if ( file_exists( $file ) ) {
        echo "<style id=\"goecom-critical\">" . file_get_contents( $file ) . "</style>\n";
    }
}
add_action( 'wp_head', 'goecom_critical_css', 2 );

/** Add defer attribute */
function goecom_script_loader_tag( $tag, $handle ) {
    if ( wp_scripts()->get_data( $handle, 'defer' ) ) {
        if ( false === stripos( $tag, ' defer' ) ) {
            $tag = str_replace( ' src=', ' defer src=', $tag );
        }
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'goecom_script_loader_tag', 10, 2 );

/** Lazy-load all images by default (WP already does, but ensure decoding=async) */
function goecom_image_attrs( $attr ) {
    if ( ! isset( $attr['decoding'] ) ) {
        $attr['decoding'] = 'async';
    }
    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'goecom_image_attrs' );
