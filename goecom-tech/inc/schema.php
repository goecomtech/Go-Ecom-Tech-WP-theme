<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function goecom_jsonld_org() {
    $data = array(
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => get_bloginfo( 'name' ),
        'url'      => home_url( '/' ),
    );
    if ( has_custom_logo() ) {
        $logo_id = get_theme_mod( 'custom_logo' );
        $logo    = wp_get_attachment_image_src( $logo_id, 'full' );
        if ( $logo ) { $data['logo'] = $logo[0]; }
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>';
}
add_action( 'wp_head', 'goecom_jsonld_org', 30 );

function goecom_jsonld_product() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
    global $product;
    if ( ! $product instanceof WC_Product ) {
        $product = wc_get_product( get_queried_object_id() );
    }
    if ( ! $product ) return;
    $data = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $product->get_name(),
        'description' => wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ),
        'sku'         => $product->get_sku(),
        'image'       => wp_get_attachment_url( $product->get_image_id() ),
        'offers'      => array(
            '@type'         => 'Offer',
            'price'         => $product->get_price(),
            'priceCurrency' => get_woocommerce_currency(),
            'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url'           => get_permalink( $product->get_id() ),
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>';
}
add_action( 'wp_head', 'goecom_jsonld_product', 30 );
