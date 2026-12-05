<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function goecom_setup() {
    load_theme_textdomain( 'goecom-tech', GOECOM_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'customize-selective-refresh-widgets' );

    add_image_size( 'goecom-card', 480, 480, true );
    add_image_size( 'goecom-card-sm', 320, 320, true );
    add_image_size( 'goecom-hero', 1600, 720, true );
    add_image_size( 'goecom-banner', 800, 360, true );

    register_nav_menus( array(
        'primary'    => __( 'Primary Menu', 'goecom-tech' ),
        'mobile'     => __( 'Mobile Menu', 'goecom-tech' ),
        'footer-1'   => __( 'Footer Column 1', 'goecom-tech' ),
        'footer-2'   => __( 'Footer Column 2', 'goecom-tech' ),
        'footer-3'   => __( 'Footer Column 3', 'goecom-tech' ),
        'bottom-nav' => __( 'Mobile Bottom Nav', 'goecom-tech' ),
    ) );
}
add_action( 'after_setup_theme', 'goecom_setup' );

function goecom_content_width() {
    $GLOBALS['content_width'] = 1280;
}
add_action( 'after_setup_theme', 'goecom_content_width', 0 );

/* === v1.9.9 — Auto-create all theme pages on activation (and self-heal) === */
function goecom_create_theme_pages() {
    // 1) Wishlist (custom template)
    $wishlist = get_page_by_path( 'wishlist' );
    if ( ! $wishlist || 'trash' === $wishlist->post_status ) {
        $page_id = wp_insert_post( array(
            'post_title'   => __( 'Wishlist', 'goecom-tech' ),
            'post_name'    => 'wishlist',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ) );
        if ( $page_id && ! is_wp_error( $page_id ) ) {
            update_post_meta( $page_id, '_wp_page_template', 'page-templates/template-wishlist.php' );
        }
    } else {
        // Heal: ensure template assignment is correct
        $tpl = get_post_meta( $wishlist->ID, '_wp_page_template', true );
        if ( $tpl !== 'page-templates/template-wishlist.php' ) {
            update_post_meta( $wishlist->ID, '_wp_page_template', 'page-templates/template-wishlist.php' );
        }
        if ( 'publish' !== $wishlist->post_status ) {
            wp_update_post( array( 'ID' => $wishlist->ID, 'post_status' => 'publish' ) );
        }
    }

    // 2) Offers page
    if ( ! get_page_by_path( 'offers' ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'অফার', 'goecom-tech' ),
            'post_name'    => 'offers',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[products limit="12" columns="3" orderby="date" order="DESC" on_sale="true"]',
        ) );
    }

    // 3) Generic pages: About, Contact, Privacy, Terms
    $generic = array(
        'about' => array(
            'title'   => __( 'About Us', 'goecom-tech' ),
            'content' => "<h2>" . esc_html__( 'About our store', 'goecom-tech' ) . "</h2>\n<p>" . esc_html__( 'Welcome! We deliver premium tech products across the country with fast shipping and trusted support. Edit this page from Pages → About to tell your own story.', 'goecom-tech' ) . "</p>",
        ),
        'contact' => array(
            'title'   => __( 'Contact', 'goecom-tech' ),
            'content' => "<h2>" . esc_html__( 'Get in touch', 'goecom-tech' ) . "</h2>\n<p>" . esc_html__( 'Email: support@example.com', 'goecom-tech' ) . "<br>" . esc_html__( 'Phone: +880 1XXX-XXXXXX', 'goecom-tech' ) . "</p>\n<p>" . esc_html__( 'Edit this page from Pages → Contact to add a contact form.', 'goecom-tech' ) . "</p>",
        ),
        'privacy-policy' => array(
            'title'   => __( 'Privacy Policy', 'goecom-tech' ),
            'content' => "<h2>" . esc_html__( 'Privacy Policy', 'goecom-tech' ) . "</h2>\n<p>" . esc_html__( 'This is a placeholder privacy policy. Replace it with your own from Pages → Privacy Policy.', 'goecom-tech' ) . "</p>",
        ),
        'terms' => array(
            'title'   => __( 'Terms & Conditions', 'goecom-tech' ),
            'content' => "<h2>" . esc_html__( 'Terms & Conditions', 'goecom-tech' ) . "</h2>\n<p>" . esc_html__( 'This is a placeholder terms & conditions page. Replace it with your own from Pages → Terms.', 'goecom-tech' ) . "</p>",
        ),
    );
    foreach ( $generic as $slug => $info ) {
        if ( ! get_page_by_path( $slug ) ) {
            $new_id = wp_insert_post( array(
                'post_title'   => $info['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => $info['content'],
            ) );
            if ( 'privacy-policy' === $slug && $new_id && ! is_wp_error( $new_id ) ) {
                update_option( 'wp_page_for_privacy_policy', (int) $new_id );
            }
        }
    }

    // 4) Home page — set front page if not configured
    if ( 'page' !== get_option( 'show_on_front' ) ) {
        $home = get_page_by_path( 'home' );
        if ( ! $home ) {
            $home_id = wp_insert_post( array(
                'post_title'   => __( 'Home', 'goecom-tech' ),
                'post_name'    => 'home',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ) );
            if ( $home_id && ! is_wp_error( $home_id ) ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', (int) $home_id );
            }
        } else {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', (int) $home->ID );
        }
    }
}
add_action( 'after_switch_theme', 'goecom_create_theme_pages' );

/* Self-heal: re-run on every admin load if the version marker is missing.
 * Keeps users who upgraded the theme (without re-activating) from missing
 * the new pages — runs once per version bump.
 */
add_action( 'admin_init', function() {
    $marker = 'goecom_pages_built_v199';
    if ( get_option( $marker ) ) return;
    goecom_create_theme_pages();
    update_option( $marker, 1, false );
} );

/* === WooCommerce pages (Cart / Checkout / My Account) === */
function goecom_ensure_wc_pages() {
    if ( ! function_exists( 'wc_get_page_id' ) ) return;

    $pages = array(
        'cart'      => array( 'title' => __( 'Cart', 'goecom-tech' ),       'slug' => 'cart',       'shortcode' => '[woocommerce_cart]' ),
        'checkout'  => array( 'title' => __( 'Checkout', 'goecom-tech' ),   'slug' => 'checkout',   'shortcode' => '[woocommerce_checkout]' ),
        'myaccount' => array( 'title' => __( 'My account', 'goecom-tech' ), 'slug' => 'my-account', 'shortcode' => '[woocommerce_my_account]' ),
    );
    $placeholder_signals = array( 'coming soon', 'edit চলতেছে', 'edit চলছে', 'under construction', 'work in progress' );

    foreach ( $pages as $key => $info ) {
        $page_id = (int) wc_get_page_id( $key );
        $page    = $page_id > 0 ? get_post( $page_id ) : null;

        if ( ! $page || 'trash' === $page->post_status ) {
            $page = get_page_by_path( $info['slug'] );
            if ( $page ) {
                $page_id = (int) $page->ID;
                update_option( 'woocommerce_' . $key . '_page_id', $page_id );
            }
        }
        if ( ! $page ) {
            $new_id = wp_insert_post( array(
                'post_title'   => $info['title'],
                'post_name'    => $info['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => $info['shortcode'],
            ) );
            if ( $new_id && ! is_wp_error( $new_id ) ) {
                update_option( 'woocommerce_' . $key . '_page_id', (int) $new_id );
            }
            continue;
        }

        $content       = (string) $page->post_content;
        $has_shortcode = ( false !== strpos( $content, $info['shortcode'] ) )
            || ( false !== strpos( $content, 'wp:woocommerce/' . $key ) )
            || ( 'myaccount' === $key && false !== strpos( $content, 'wp:woocommerce/my-account' ) );

        $is_placeholder = trim( wp_strip_all_tags( $content ) ) === '';
        if ( ! $is_placeholder ) {
            $lower = mb_strtolower( wp_strip_all_tags( $content ) );
            foreach ( $placeholder_signals as $needle ) {
                if ( false !== mb_strpos( $lower, mb_strtolower( $needle ) ) ) { $is_placeholder = true; break; }
            }
        }
        if ( ! $has_shortcode && $is_placeholder ) {
            wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish', 'post_content' => $info['shortcode'] ) );
        } elseif ( 'publish' !== $page->post_status ) {
            wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
        }
    }
}
add_action( 'after_switch_theme', 'goecom_ensure_wc_pages', 20 );

add_action( 'woocommerce_loaded', function() {
    if ( get_option( 'goecom_wc_pages_repaired_v191' ) ) return;
    goecom_ensure_wc_pages();
    update_option( 'goecom_wc_pages_repaired_v191', 1, false );
} );
