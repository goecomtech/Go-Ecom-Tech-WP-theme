<?php
/**
 * GoEcom Tech — Ready-to-use Gutenberg block patterns
 * Header / Footer patterns appear in: Editor → "+" → Patterns → "GoEcom Tech".
 *
 * @package GoEcomTech
 * @since 1.7.3
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function() {

    if ( ! function_exists( 'register_block_pattern' ) ) return;

    // Register a custom category so patterns are easy to find.
    if ( function_exists( 'register_block_pattern_category' ) ) {
        register_block_pattern_category( 'goecom-tech', array(
            'label' => __( 'GoEcom Tech', 'goecom-tech' ),
        ) );
    }

    /* ============================================================
     *  HEADER PATTERNS
     * ============================================================ */

    // 1. Minimal Header — logo + nav + cart icon
    register_block_pattern( 'goecom-tech/header-minimal', array(
        'title'       => __( 'Header — Minimal', 'goecom-tech' ),
        'description' => __( 'Clean centered logo with horizontal navigation and cart icon.', 'goecom-tech' ),
        'categories'  => array( 'goecom-tech', 'header' ),
        'blockTypes'  => array( 'core/template-part/header' ),
        'content'     => '<!-- wp:group {"layout":{"type":"constrained","contentSize":"1240px"},"style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"20px","right":"20px"}},"border":{"bottom":{"color":"#eef2f7","width":"1px"}}}} -->
<div class="wp-block-group" style="border-bottom-color:#eef2f7;border-bottom-width:1px;padding-top:18px;padding-right:20px;padding-bottom:18px;padding-left:20px"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":120} /-->

<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"},"fontSize":"medium"} /-->

<!-- wp:html -->
<a href="' . esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( "/cart/" ) ) . '" class="ge-pattern-cart-icon" style="display:inline-flex;align-items:center;gap:8px;color:#0f172a;text-decoration:none;font-weight:600">
  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
  <span>' . esc_html__( "Cart", "goecom-tech" ) . '</span>
</a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
    ) );

    // 2. Topbar + Header — promo bar + logo + search + nav
    register_block_pattern( 'goecom-tech/header-with-topbar', array(
        'title'       => __( 'Header — Topbar + Search', 'goecom-tech' ),
        'description' => __( 'Promo top bar, logo, search, account & cart row, and primary nav.', 'goecom-tech' ),
        'categories'  => array( 'goecom-tech', 'header' ),
        'blockTypes'  => array( 'core/template-part/header' ),
        'content'     => '<!-- wp:group {"style":{"color":{"background":"#0f172a","text":"#ffffff"},"spacing":{"padding":{"top":"8px","bottom":"8px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group has-text-color has-background" style="color:#fff;background-color:#0f172a;padding-top:8px;padding-bottom:8px"><!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">🚚 ' . esc_html__( "Free Shipping Inside Dhaka • Cash on Delivery Available", "goecom-tech" ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"20px","right":"20px"}},"border":{"bottom":{"color":"#eef2f7","width":"1px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="border-bottom-color:#eef2f7;border-bottom-width:1px;padding-top:16px;padding-right:20px;padding-bottom:16px;padding-left:20px"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":140} /-->

<!-- wp:search {"label":"","placeholder":"' . esc_attr__( "Search any product…", "goecom-tech" ) . '","buttonText":"' . esc_attr__( "Search", "goecom-tech" ) . '","buttonPosition":"button-inside","buttonUseIcon":true,"style":{"border":{"radius":"999px","color":"#e2e8f0","width":"1px"}}} /-->

<!-- wp:group {"layout":{"type":"flex","justifyContent":"flex-end"}} -->
<div class="wp-block-group"><!-- wp:loginout /-->

<!-- wp:html -->
<a href="' . esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( "/cart/" ) ) . '" style="display:inline-flex;align-items:center;gap:6px;color:#0f172a;text-decoration:none;font-weight:600">
  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
</a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"8px","bottom":"8px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:8px;padding-bottom:8px"><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} /--></div>
<!-- /wp:group -->',
    ) );

    /* ============================================================
     *  FOOTER PATTERNS
     * ============================================================ */

    // 1. Simple Footer — copyright only
    register_block_pattern( 'goecom-tech/footer-simple', array(
        'title'       => __( 'Footer — Simple Copyright', 'goecom-tech' ),
        'description' => __( 'Minimal one-line footer with copyright and social icons.', 'goecom-tech' ),
        'categories'  => array( 'goecom-tech', 'footer' ),
        'blockTypes'  => array( 'core/template-part/footer' ),
        'content'     => '<!-- wp:group {"style":{"color":{"background":"#0f172a","text":"#cbd5e1"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"20px","right":"20px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group has-text-color has-background" style="color:#cbd5e1;background-color:#0f172a;padding-top:24px;padding-right:20px;padding-bottom:24px;padding-left:20px"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">© ' . esc_html( gmdate( "Y" ) ) . ' ' . esc_html( get_bloginfo( "name" ) ) . '. ' . esc_html__( "All rights reserved.", "goecom-tech" ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"white","iconColorValue":"#fff","size":"has-small-icon-size"} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color"><!-- wp:social-link {"url":"#","service":"facebook"} /--><!-- wp:social-link {"url":"#","service":"instagram"} /--><!-- wp:social-link {"url":"#","service":"youtube"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
    ) );

    // 2. Mega Footer — 4 columns with newsletter
    register_block_pattern( 'goecom-tech/footer-mega', array(
        'title'       => __( 'Footer — 4 Column Mega', 'goecom-tech' ),
        'description' => __( 'Four-column footer with shop links, support, newsletter signup and copyright.', 'goecom-tech' ),
        'categories'  => array( 'goecom-tech', 'footer' ),
        'blockTypes'  => array( 'core/template-part/footer' ),
        'content'     => '<!-- wp:group {"style":{"color":{"background":"#0f172a","text":"#cbd5e1"},"spacing":{"padding":{"top":"56px","bottom":"24px","left":"20px","right":"20px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group has-text-color has-background" style="color:#cbd5e1;background-color:#0f172a;padding-top:56px;padding-right:20px;padding-bottom:24px;padding-left:20px"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:site-logo {"width":140} /-->

<!-- wp:paragraph {"style":{"color":{"text":"#94a3b8"}},"fontSize":"small"} -->
<p class="has-text-color has-small-font-size" style="color:#94a3b8">' . esc_html__( "Bangladesh\'s premium tech & gadget store. Trusted delivery nationwide.", "goecom-tech" ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4,"style":{"color":{"text":"#ffffff"}},"fontSize":"medium"} -->
<h4 class="wp-block-heading has-text-color has-medium-font-size" style="color:#fff">' . esc_html__( "Shop", "goecom-tech" ) . '</h4>
<!-- /wp:heading -->

<!-- wp:list {"style":{"typography":{"fontSize":"14px"}}} -->
<ul style="font-size:14px"><!-- wp:list-item --><li><a href="/shop/">' . esc_html__( "All Products", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/shop/?category=phones">' . esc_html__( "Smartphones", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/shop/?category=accessories">' . esc_html__( "Accessories", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/shop/?category=audio">' . esc_html__( "Audio", "goecom-tech" ) . '</a></li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4,"style":{"color":{"text":"#ffffff"}},"fontSize":"medium"} -->
<h4 class="wp-block-heading has-text-color has-medium-font-size" style="color:#fff">' . esc_html__( "Support", "goecom-tech" ) . '</h4>
<!-- /wp:heading -->

<!-- wp:list {"style":{"typography":{"fontSize":"14px"}}} -->
<ul style="font-size:14px"><!-- wp:list-item --><li><a href="/contact/">' . esc_html__( "Contact Us", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/track-order/">' . esc_html__( "Track Order", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/refund-policy/">' . esc_html__( "Refund Policy", "goecom-tech" ) . '</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/faq/">' . esc_html__( "FAQ", "goecom-tech" ) . '</a></li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4,"style":{"color":{"text":"#ffffff"}},"fontSize":"medium"} -->
<h4 class="wp-block-heading has-text-color has-medium-font-size" style="color:#fff">' . esc_html__( "Newsletter", "goecom-tech" ) . '</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#94a3b8"}},"fontSize":"small"} -->
<p class="has-text-color has-small-font-size" style="color:#94a3b8">' . esc_html__( "Get exclusive deals straight to your inbox.", "goecom-tech" ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<form class="ge-footer-newsletter" style="display:flex;gap:6px"><input type="email" placeholder="' . esc_attr__( "your@email.com", "goecom-tech" ) . '" style="flex:1;padding:10px 12px;border-radius:8px;border:1px solid #334155;background:#1e293b;color:#fff"><button type="submit" style="padding:10px 14px;border-radius:8px;border:0;background:#3b82f6;color:#fff;font-weight:600">' . esc_html__( "Join", "goecom-tech" ) . '</button></form>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"style":{"color":{"background":"#334155"}}} -->
<hr class="wp-block-separator has-text-color has-alpha-channel-opacity has-background" style="background-color:#334155;color:#334155"/>
<!-- /wp:separator -->

<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">© ' . esc_html( gmdate( "Y" ) ) . ' ' . esc_html( get_bloginfo( "name" ) ) . '. ' . esc_html__( "All rights reserved.", "goecom-tech" ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"white","iconColorValue":"#fff","size":"has-small-icon-size"} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color"><!-- wp:social-link {"url":"#","service":"facebook"} /--><!-- wp:social-link {"url":"#","service":"instagram"} /--><!-- wp:social-link {"url":"#","service":"youtube"} /--><!-- wp:social-link {"url":"#","service":"whatsapp"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
    ) );

} );
