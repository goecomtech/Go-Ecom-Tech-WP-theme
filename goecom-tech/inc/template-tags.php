<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Branding: logo icon + wordmark (Customizer-driven) */
function goecom_branding() {
    $custom_logo = get_theme_mod( 'goecom_logo_image', '' );
    $name        = get_theme_mod( 'goecom_logo_alt', get_bloginfo( 'name' ) );
    if ( ! $name || stripos( $name, 'site title' ) !== false || 'digitaldokan.online' === strtolower( $name ) ) {
        $name = 'Your Store';
    }
    $height = (int) get_theme_mod( 'goecom_logo_height', 40 );
    if ( $height < 16 ) { $height = 40; }

    if ( $custom_logo ) {
        $img = $custom_logo;
    } elseif ( has_custom_logo() ) {
        the_custom_logo();
        return;
    } else {
        $img = GOECOM_URI . '/assets/images/logo.svg';
    }
    printf(
        '<a href="%1$s" class="ge-logo ge-logo--image" rel="home" aria-label="%2$s">
            <img src="%3$s" alt="%2$s" class="ge-logo__img" style="height:%4$dpx;width:auto" />
        </a>',
        esc_url( home_url( '/' ) ),
        esc_attr( $name ),
        esc_url( $img ),
        $height
    );
}

/** Use a clearly fictional number when the old theme demo number is still saved. */
function goecom_support_phone() {
    $phone = get_theme_mod( 'goecom_support_phone', '+880 1XXX-XXXXXX' );
    if ( '01964531567' === trim( (string) $phone ) ) {
        return '+880 1XXX-XXXXXX';
    }
    return $phone;
}

/** Breadcrumbs (lightweight) */
function goecom_breadcrumbs() {
    if ( is_front_page() ) return;
    echo '<nav class="ge-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'goecom-tech' ) . '">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'goecom-tech' ) . '</a>';
    if ( function_exists( 'is_shop' ) && is_shop() ) {
        echo ' / <span>' . esc_html__( 'Shop', 'goecom-tech' ) . '</span>';
    } elseif ( is_singular() ) {
        echo ' / <span>' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_archive() ) {
        echo ' / <span>' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
    } elseif ( is_search() ) {
        echo ' / <span>' . esc_html( get_search_query() ) . '</span>';
    }
    echo '</nav>';
}

/** Cart count bubble */
function goecom_cart_count() {
    if ( ! function_exists( 'WC' ) ) return 0;
    return WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

/** Social icon SVGs (brand glyphs) */
function goecom_social_icon( $name ) {
    $icons = array(
        'facebook'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.5 2.9h-2.4v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
        'whatsapp'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A10.4 10.4 0 0 0 3.2 16.3L2 22l5.9-1.2A10.4 10.4 0 1 0 20.5 3.5zM12 20.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3.5.7.7-3.4-.2-.3a8.3 8.3 0 1 1 7.5 4.3zm4.7-6.2c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.2.2-.3.2-.5.1-.3-.1-1.2-.4-2.2-1.4-.8-.7-1.3-1.6-1.5-1.9-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.7-1.7c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.1 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.6-.3z"/></svg>',
    );
    return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/** SVG icon helper */
function goecom_icon( $name, $size = 22 ) {
    $icons = array(
        'search'   => '<path d="M21 21l-4.3-4.3M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>',
        'cart'     => '<path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>',
        'heart'    => '<path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1l1.7 1.7L12 21.5l7.1-7.1 1.7-1.7a5 5 0 0 0 0-7.1z"/>',
        'user'     => '<path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>',
        'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'    => '<path d="M18 6L6 18M6 6l12 12"/>',
        'home'     => '<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
        'chevron'  => '<path d="M9 6l6 6-6 6"/>',
        'star'     => '<path d="M12 17.3l-6.2 3.7 1.6-7L2 9.3l7.1-.6L12 2l2.9 6.7 7.1.6-5.4 4.7 1.6 7z"/>',
        'truck'    => '<rect x="1" y="6" width="14" height="11"/><path d="M15 10h4l3 3v4h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>',
        'shield'   => '<path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6z"/>',
        'tag'      => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0l-7.2-7.2a2 2 0 0 1-.6-1.4V4a1 1 0 0 1 1-1h8a2 2 0 0 1 1.4.6l7.4 7.4a2 2 0 0 1 0 2.4z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'store'    => '<path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M9 22v-6h6v6"/>',
        'refresh'  => '<path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M3 21v-5h5"/>',
        'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/>',
        'mail'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 6l10 7 10-7"/>',
        'pin'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    );
    if ( ! isset( $icons[ $name ] ) ) return '';
    return sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
        (int) $size,
        $icons[ $name ]
    );
}

/** SVG icon helper for single-product custom CTA buttons (supports brand glyphs + UI icons). */
function goecom_extra_btn_icon( $name, $size = 20 ) {
    $size = max( 14, (int) $size );
    $brand = array(
        'whatsapp'  => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A10.4 10.4 0 0 0 3.2 16.3L2 22l5.9-1.2A10.4 10.4 0 1 0 20.5 3.5zM12 20.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3.5.7.7-3.4-.2-.3a8.3 8.3 0 1 1 7.5 4.3zm4.7-6.2c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.2.2-.3.2-.5.1-.3-.1-1.2-.4-2.2-1.4-.8-.7-1.3-1.6-1.5-1.9-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.7-1.7c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.1 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.6-.3z"/></svg>',
        'messenger' => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true"><path d="M12 2C6.36 2 2 6.13 2 11.7c0 2.91 1.19 5.44 3.14 7.17.16.14.26.35.27.57l.05 1.78c.02.57.61.94 1.13.71l1.98-.87c.17-.08.36-.1.55-.05.91.25 1.88.39 2.88.39 5.64 0 10-4.13 10-9.7C22 6.13 17.64 2 12 2zm5.98 7.46-2.94 4.66a1.5 1.5 0 0 1-2.17.4l-2.34-1.75a.6.6 0 0 0-.72 0l-3.16 2.4c-.42.32-.97-.18-.69-.63l2.94-4.66a1.5 1.5 0 0 1 2.17-.4l2.34 1.75a.6.6 0 0 0 .72 0l3.16-2.4c.42-.32.97.18.69.63z"/></svg>',
        'telegram'  => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true"><path d="M21.9 4.2 18.8 19c-.2 1-.8 1.3-1.6.8l-4.4-3.2-2.1 2c-.2.2-.4.4-.9.4l.3-4.5 8.2-7.4c.4-.3-.1-.5-.5-.2L7.7 13.3l-4.4-1.4c-1-.3-1-.9.2-1.4l17-6.6c.8-.3 1.5.2 1.4 1.3z"/></svg>',
        'facebook'  => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.5 2.9h-2.4v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
        'link'      => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>',
    );
    if ( isset( $brand[ $name ] ) ) {
        return $brand[ $name ];
    }
    return goecom_icon( $name, $size );
}
