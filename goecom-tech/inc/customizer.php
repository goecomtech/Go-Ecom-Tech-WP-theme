<?php
/**
 * GoEcom Tech – Customizer
 * One-stop control for the entire homepage, header, bottom nav and footer.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ---------- Helpers ---------- */
function goecom_cz_get_cat_choices() {
    $choices = array( '' => __( '— All products —', 'goecom-tech' ) );
    if ( taxonomy_exists( 'product_cat' ) ) {
        $terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $t ) { $choices[ $t->slug ] = $t->name; }
        }
    }
    return $choices;
}

function goecom_cz_get_product_choices( $limit = 400 ) {
    $choices = array();
    if ( post_type_exists( 'product' ) ) {
        $items = get_posts( array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => (int) $limit,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ) );
        foreach ( $items as $product_id ) {
            $title = get_the_title( $product_id );
            $choices[ (int) $product_id ] = $title ? sprintf( '%s (#%d)', $title, $product_id ) : sprintf( __( 'Product #%d', 'goecom-tech' ), $product_id );
        }
    }
    return $choices;
}

function goecom_sanitize_product_ids( $value ) {
    if ( is_array( $value ) ) {
        $raw = $value;
    } else {
        $raw = preg_split( '/[\s,]+/', (string) $value );
    }
    $ids = array();
    foreach ( $raw as $id ) {
        $id = absint( $id );
        if ( $id && ! in_array( $id, $ids, true ) ) {
            $ids[] = $id;
        }
    }
    return implode( ',', $ids );
}

function goecom_get_manual_product_ids( $setting_id ) {
    $value = get_theme_mod( $setting_id, '' );
    $clean = goecom_sanitize_product_ids( $value );
    if ( '' === $clean ) return array();
    return array_map( 'absint', explode( ',', $clean ) );
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'GoEcom_Product_Sorter_Control' ) ) {
    class GoEcom_Product_Sorter_Control extends WP_Customize_Control {
        public $type = 'goecom_product_sorter';

        public function render_content() {
            $products = goecom_cz_get_product_choices();
            ?>
            <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
            <?php if ( $this->description ) : ?>
                <span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
            <?php endif; ?>
            <div class="ge-product-sorter" data-empty-text="<?php esc_attr_e( 'No manual products selected.', 'goecom-tech' ); ?>">
                <input type="hidden" class="ge-product-sorter-value" value="<?php echo esc_attr( $this->value() ); ?>" <?php $this->link(); ?>>
                <div class="ge-product-sorter__pick">
                    <select class="ge-product-sorter__select">
                        <option value=""><?php esc_html_e( '— Select product —', 'goecom-tech' ); ?></option>
                        <?php foreach ( $products as $id => $title ) : ?>
                            <option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $title ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="button ge-product-sorter__add"><?php esc_html_e( 'Add', 'goecom-tech' ); ?></button>
                </div>
                <ul class="ge-product-sorter__list"></ul>
                <p class="description"><?php esc_html_e( 'Only selected products will show in this section. Drag to reorder; uncheck/remove to hide.', 'goecom-tech' ); ?></p>
            </div>
            <?php
        }
    }
}

add_action( 'customize_register', function() {
    if ( ! class_exists( 'WP_Customize_Control' ) || class_exists( 'GoEcom_Product_Sorter_Control' ) ) return;
    class GoEcom_Product_Sorter_Control extends WP_Customize_Control {
        public $type = 'goecom_product_sorter';

        public function render_content() {
            $products = goecom_cz_get_product_choices();
            ?>
            <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
            <?php if ( $this->description ) : ?>
                <span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
            <?php endif; ?>
            <div class="ge-product-sorter" data-empty-text="<?php esc_attr_e( 'No manual products selected.', 'goecom-tech' ); ?>">
                <input type="hidden" class="ge-product-sorter-value" value="<?php echo esc_attr( $this->value() ); ?>" <?php $this->link(); ?>>
                <div class="ge-product-sorter__pick">
                    <select class="ge-product-sorter__select">
                        <option value=""><?php esc_html_e( '— Select product —', 'goecom-tech' ); ?></option>
                        <?php foreach ( $products as $id => $title ) : ?>
                            <option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $title ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="button ge-product-sorter__add"><?php esc_html_e( 'Add', 'goecom-tech' ); ?></button>
                </div>
                <ul class="ge-product-sorter__list"></ul>
                <p class="description"><?php esc_html_e( 'Only selected products will show in this section. Drag to reorder; uncheck/remove to hide.', 'goecom-tech' ); ?></p>
            </div>
            <?php
        }
    }
}, 1 );

function goecom_cz_add_text( $wp, $id, $section, $label, $default = '', $type = 'text', $sanitize = 'sanitize_text_field' ) {
    $wp->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => $sanitize,
        'transport'         => 'refresh',
    ) );
    $wp->add_control( $id, array(
        'label'   => $label,
        'section' => $section,
        'type'    => $type,
    ) );
}

function goecom_cz_add_url( $wp, $id, $section, $label, $default = '' ) {
    goecom_cz_add_text( $wp, $id, $section, $label, $default, 'url', 'esc_url_raw' );
}

function goecom_cz_add_textarea( $wp, $id, $section, $label, $default = '' ) {
    goecom_cz_add_text( $wp, $id, $section, $label, $default, 'textarea', 'wp_kses_post' );
}

function goecom_cz_add_image( $wp, $id, $section, $label ) {
    $wp->add_setting( $id, array( 'sanitize_callback' => 'esc_url_raw' ) );
    $wp->add_control( new WP_Customize_Image_Control( $wp, $id, array(
        'label'   => $label,
        'section' => $section,
    ) ) );
}

function goecom_cz_add_select( $wp, $id, $section, $label, $choices, $default = '' ) {
    $wp->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp->add_control( $id, array(
        'label'   => $label,
        'section' => $section,
        'type'    => 'select',
        'choices' => $choices,
    ) );
}

function goecom_cz_add_number( $wp, $id, $section, $label, $default = 8 ) {
    $wp->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => 'absint',
    ) );
    $wp->add_control( $id, array(
        'label'   => $label,
        'section' => $section,
        'type'    => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 48, 'step' => 1 ),
    ) );
}

function goecom_cz_add_checkbox( $wp, $id, $section, $label, $default = true ) {
    $wp->add_setting( $id, array(
        'default'           => (bool) $default,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp->add_control( $id, array(
        'label'   => $label,
        'section' => $section,
        'type'    => 'checkbox',
    ) );
}

/* ---------- Font choices ---------- */
function goecom_cz_font_choices() {
    return array(
        "'Inter','Hind Siliguri',system-ui,sans-serif"           => 'Inter',
        "'Poppins','Hind Siliguri',system-ui,sans-serif"         => 'Poppins',
        "'Hind Siliguri',system-ui,sans-serif"                   => 'Hind Siliguri (Bangla)',
        "'Roboto','Hind Siliguri',system-ui,sans-serif"          => 'Roboto',
        "'Open Sans','Hind Siliguri',system-ui,sans-serif"       => 'Open Sans',
        "'Manrope','Hind Siliguri',system-ui,sans-serif"         => 'Manrope',
        "'Outfit','Hind Siliguri',system-ui,sans-serif"          => 'Outfit',
        "'DM Sans','Hind Siliguri',system-ui,sans-serif"         => 'DM Sans',
        "'Plus Jakarta Sans','Hind Siliguri',system-ui,sans-serif"=> 'Plus Jakarta Sans',
        "'Sora','Hind Siliguri',system-ui,sans-serif"            => 'Sora',
        "'Space Grotesk','Hind Siliguri',system-ui,sans-serif"   => 'Space Grotesk',
        "'Montserrat','Hind Siliguri',system-ui,sans-serif"      => 'Montserrat',
        "'Nunito','Hind Siliguri',system-ui,sans-serif"          => 'Nunito',
        "'Work Sans','Hind Siliguri',system-ui,sans-serif"       => 'Work Sans',
        "'Bebas Neue','Hind Siliguri',system-ui,sans-serif"      => 'Bebas Neue',
        "'Tiro Bangla',serif"                                    => 'Tiro Bangla',
        "system-ui,-apple-system,Segoe UI,Roboto,sans-serif"     => 'System default',
    );
}

function goecom_cz_sanitize_font( $value ) {
    $choices = goecom_cz_font_choices();
    return isset( $choices[ $value ] ) ? $value : '';
}

/* ---------- Register ---------- */
function goecom_customize( $wp_customize ) {

    /* ===== PANEL ===== */
    $wp_customize->add_panel( 'goecom_panel', array(
        'title'       => __( 'GoEcom Tech – Site Builder', 'goecom-tech' ),
        'description' => __( 'Edit every part of the homepage, header and footer from here.', 'goecom-tech' ),
        'priority'    => 30,
    ) );

    /* ===== BRANDING ===== */
    $wp_customize->add_section( 'goecom_branding', array(
        'title' => __( 'Branding (Logo)', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_image( $wp_customize, 'goecom_logo_image', 'goecom_branding', __( 'Logo image (overrides default)', 'goecom-tech' ) );
    goecom_cz_add_text(  $wp_customize, 'goecom_logo_alt',   'goecom_branding', __( 'Logo alt / brand name', 'goecom-tech' ), 'Your Store' );
    goecom_cz_add_number($wp_customize, 'goecom_logo_height','goecom_branding', __( 'Logo height (px)', 'goecom-tech' ), 40 );

    /* ===== HEADER – TOP BAR ===== */
    $wp_customize->add_section( 'goecom_header_top', array(
        'title' => __( 'Header – Top Bar', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_top_show', 'goecom_header_top', __( 'Show top bar', 'goecom-tech' ), true );
    goecom_cz_add_text( $wp_customize, 'goecom_top_message', 'goecom_header_top', __( 'Top bar message', 'goecom-tech' ), __( 'Free delivery on orders over BDT 5,000', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_top_link1_text', 'goecom_header_top', __( 'Link 1 text', 'goecom-tech' ), __( 'Track order', 'goecom-tech' ) );
    goecom_cz_add_url(  $wp_customize, 'goecom_top_link1_url',  'goecom_header_top', __( 'Link 1 URL', 'goecom-tech' ), '' );
    goecom_cz_add_text( $wp_customize, 'goecom_top_link2_text', 'goecom_header_top', __( 'Link 2 text', 'goecom-tech' ), __( 'Help', 'goecom-tech' ) );
    goecom_cz_add_url(  $wp_customize, 'goecom_top_link2_url',  'goecom_header_top', __( 'Link 2 URL', 'goecom-tech' ), '' );

    /* ===== HEADER – SEARCH ===== */
    $wp_customize->add_section( 'goecom_header_search', array(
        'title' => __( 'Header – Search', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_text( $wp_customize, 'goecom_search_all_label',   'goecom_header_search', __( '"All categories" label', 'goecom-tech' ), __( 'All categories', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_search_placeholder', 'goecom_header_search', __( 'Search placeholder', 'goecom-tech' ), __( 'Search any product…', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_mobile_search_placeholder', 'goecom_header_search', __( 'Mobile search placeholder', 'goecom-tech' ), __( 'Search any product…', 'goecom-tech' ) );

    /* ===== HEADER – ICONS ===== */
    $wp_customize->add_section( 'goecom_header_icons', array(
        'title' => __( 'Header – Action Icons', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_icon_wishlist_show', 'goecom_header_icons', __( 'Show Wishlist icon (desktop)', 'goecom-tech' ), true );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_icon_cart_show',     'goecom_header_icons', __( 'Show Cart icon', 'goecom-tech' ), true );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_icon_account_show',  'goecom_header_icons', __( 'Show Account icon (desktop)', 'goecom-tech' ), true );
    goecom_cz_add_url( $wp_customize, 'goecom_icon_wishlist_url', 'goecom_header_icons', __( 'Wishlist URL (override)', 'goecom-tech' ), '' );

    /* ===== HEADER – PRIMARY NAV (menu + categories bar) ===== */
    $wp_customize->add_section( 'goecom_header_nav', array(
        'title' => __( 'Header – Navigation Bar', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_nav_show', 'goecom_header_nav', __( 'Show navigation bar', 'goecom-tech' ), true );
    goecom_cz_add_select( $wp_customize, 'goecom_nav_order', 'goecom_header_nav', __( 'What to show & order', 'goecom-tech' ), array(
        'menu_cats' => __( 'Menu first, then Categories', 'goecom-tech' ),
        'cats_menu' => __( 'Categories first, then Menu', 'goecom-tech' ),
        'menu_only' => __( 'Menu only', 'goecom-tech' ),
        'cats_only' => __( 'Categories only', 'goecom-tech' ),
    ), 'menu_cats' );

    // Menu picker — list of saved nav menus
    $menu_choices = array( '0' => __( '— Use Primary location —', 'goecom-tech' ) );
    $saved_menus  = wp_get_nav_menus();
    if ( ! is_wp_error( $saved_menus ) && ! empty( $saved_menus ) ) {
        foreach ( $saved_menus as $m ) { $menu_choices[ (string) $m->term_id ] = $m->name; }
    }
    goecom_cz_add_select( $wp_customize, 'goecom_nav_menu_id', 'goecom_header_nav', __( 'Choose menu', 'goecom-tech' ), $menu_choices, '0' );

    // Category multi-pick (up to 12 individual selects)
    $nav_cat_choices       = goecom_cz_get_cat_choices();
    $nav_cat_choices['']   = __( '— None —', 'goecom-tech' );
    for ( $i = 1; $i <= 12; $i++ ) {
        goecom_cz_add_select( $wp_customize, "goecom_nav_cat_{$i}", 'goecom_header_nav', sprintf( __( 'Category #%d', 'goecom-tech' ), $i ), $nav_cat_choices, '' );
    }

    /* ===== BOTTOM NAV (MOBILE) ===== */
    $wp_customize->add_section( 'goecom_bottom_nav', array(
        'title' => __( 'Mobile Bottom Nav', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    $bn_items = array(
        'home'    => array( 'Home', '' ),
        'shop'    => array( 'Shop', '' ),
        'offers'  => array( 'অফার', '' ),
        'cart'    => array( 'Cart', '' ),
        'account' => array( 'Account', '' ),
    );
    foreach ( $bn_items as $key => $pair ) {
        goecom_cz_add_text( $wp_customize, "goecom_bn_{$key}_label", 'goecom_bottom_nav', sprintf( __( '%s – Label', 'goecom-tech' ), ucfirst( $key ) ), $pair[0] );
        goecom_cz_add_url(  $wp_customize, "goecom_bn_{$key}_url",   'goecom_bottom_nav', sprintf( __( '%s – URL (override)', 'goecom-tech' ), ucfirst( $key ) ), $pair[1] );
        goecom_cz_add_checkbox( $wp_customize, "goecom_bn_{$key}_show", 'goecom_bottom_nav', sprintf( __( 'Show %s', 'goecom-tech' ), ucfirst( $key ) ), true );
    }
    // Backward compat: keep goecom_offers_url too.
    goecom_cz_add_url( $wp_customize, 'goecom_offers_url', 'goecom_bottom_nav', __( 'Legacy: Offers URL (kept for compatibility)', 'goecom-tech' ), '' );

    /* ===== HERO ===== */
    $wp_customize->add_section( 'goecom_hero', array(
        'title' => __( 'Homepage – Hero', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_hero_show', 'goecom_hero', __( 'Show hero', 'goecom-tech' ), true );
    goecom_cz_add_select( $wp_customize, 'goecom_hero_mode', 'goecom_hero', __( 'Hero display mode', 'goecom-tech' ), array(
        'full'       => __( 'Image + Text (full hero)', 'goecom-tech' ),
        'image_only' => __( 'Image only (no text)', 'goecom-tech' ),
    ), 'full' );
    goecom_cz_add_text( $wp_customize, 'goecom_hero_title',       'goecom_hero', __( 'Title line 1', 'goecom-tech' ), __( 'নিরাপত্তা হোক', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_hero_title2',      'goecom_hero', __( 'Title line 2 (accent)', 'goecom-tech' ), __( 'আপনার হাতের মুঠোয়', 'goecom-tech' ) );
    goecom_cz_add_textarea( $wp_customize, 'goecom_hero_subtitle','goecom_hero', __( 'Subtitle', 'goecom-tech' ), __( 'স্মার্ট আইপি ক্যামেরা দিয়ে বাঁধুন আপনার পরিবার, বাড়ি ও ব্যবসার উপর ২৪/৭ নজরদারি', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_hero_cta_text',    'goecom_hero', __( 'CTA button text', 'goecom-tech' ), __( 'এখনই অর্ডার করুন', 'goecom-tech' ) );
    goecom_cz_add_url(  $wp_customize, 'goecom_hero_cta_url',     'goecom_hero', __( 'CTA URL', 'goecom-tech' ), '' );
    goecom_cz_add_image($wp_customize, 'goecom_hero_image',       'goecom_hero', __( 'Hero image (slide 1)', 'goecom-tech' ) );
    for ( $si = 2; $si <= 6; $si++ ) {
        goecom_cz_add_image( $wp_customize, "goecom_hero_image_{$si}", 'goecom_hero', sprintf( __( 'Hero image (slide %d) — optional', 'goecom-tech' ), $si ) );
    }
    goecom_cz_add_number( $wp_customize, 'goecom_hero_slider_interval', 'goecom_hero', __( 'Carousel autoplay interval (ms, 0 = off)', 'goecom-tech' ), 4500 );
    goecom_cz_add_text( $wp_customize, 'goecom_hero_trust_title', 'goecom_hero', __( 'Trust title', 'goecom-tech' ), __( '২৪/৭ নিরাপত্তা, সম্পূর্ণ শান্তি', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_hero_trust_sub',   'goecom_hero', __( 'Trust subtitle', 'goecom-tech' ), __( 'স্মার্ট প্রযুক্তিতে সুরক্ষিত থাকুন, সব সময়, সব জায়গায়', 'goecom-tech' ) );
    for ( $i = 1; $i <= 5; $i++ ) {
        goecom_cz_add_text( $wp_customize, "goecom_hero_feat{$i}_label", 'goecom_hero', sprintf( __( 'Feature %d label (use \\n for new line)', 'goecom-tech' ), $i ), '' );
    }

    /* ===== CATEGORIES ===== */
    $wp_customize->add_section( 'goecom_cats', array(
        'title' => __( 'Homepage – Featured Categories', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_cats_show', 'goecom_cats', __( 'Show section', 'goecom-tech' ), true );
    goecom_cz_add_text( $wp_customize, 'goecom_cats_title', 'goecom_cats', __( 'Section title', 'goecom-tech' ), __( 'Featured categories', 'goecom-tech' ) );
    goecom_cz_add_select( $wp_customize, 'goecom_cats_mode', 'goecom_cats', __( 'Selection mode', 'goecom-tech' ), array(
        'auto'   => __( 'Automatic (latest categories)', 'goecom-tech' ),
        'manual' => __( 'Manual (pick below)', 'goecom-tech' ),
    ), 'auto' );
    goecom_cz_add_number( $wp_customize, 'goecom_cats_count', 'goecom_cats', __( 'Number of categories (Automatic mode)', 'goecom-tech' ), 12 );
    $cat_choices = goecom_cz_get_cat_choices();
    $cat_choices[''] = __( '— None —', 'goecom-tech' );
    for ( $i = 1; $i <= 12; $i++ ) {
        goecom_cz_add_select( $wp_customize, "goecom_cats_pick_{$i}", 'goecom_cats', sprintf( __( 'Category #%d (Manual mode)', 'goecom-tech' ), $i ), $cat_choices, '' );
    }

    /* ===== PROMO BANNERS ===== */
    $wp_customize->add_section( 'goecom_promo', array(
        'title' => __( 'Promo Banners', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    for ( $i = 1; $i <= 2; $i++ ) {
        goecom_cz_add_image( $wp_customize, "goecom_promo_{$i}_image", 'goecom_promo', sprintf( __( 'Banner %d Image', 'goecom-tech' ), $i ) );
        goecom_cz_add_url(   $wp_customize, "goecom_promo_{$i}_url",   'goecom_promo', sprintf( __( 'Banner %d Link', 'goecom-tech' ), $i ) );
    }

    /* ===== PRODUCT SECTIONS (Trending / Flash / Best / New) ===== */
    $cat_choices = goecom_cz_get_cat_choices();

    $sections = array(
        'trending'     => array( 'title' => __( 'Trending now', 'goecom-tech' ), 'cat_id' => 'goecom_section_trending_cat' ),
        'flash'        => array( 'title' => __( 'Flash sale', 'goecom-tech' ),   'cat_id' => 'goecom_section_flash_cat' ),
        'best_sellers' => array( 'title' => __( 'Best sellers', 'goecom-tech' ), 'cat_id' => 'goecom_section_best_cat' ),
        'new_arrivals' => array( 'title' => __( 'New arrivals', 'goecom-tech' ), 'cat_id' => 'goecom_section_new_arrivals_cat' ),
    );
    foreach ( $sections as $key => $cfg ) {
        $sec_id = "goecom_sec_{$key}";
        $wp_customize->add_section( $sec_id, array(
            'title' => sprintf( __( 'Homepage – %s', 'goecom-tech' ), $cfg['title'] ),
            'panel' => 'goecom_panel',
        ) );
        goecom_cz_add_checkbox( $wp_customize, "{$sec_id}_show",  $sec_id, __( 'Show section', 'goecom-tech' ), true );
        goecom_cz_add_text(     $wp_customize, "{$sec_id}_title", $sec_id, __( 'Section title', 'goecom-tech' ), $cfg['title'] );
        goecom_cz_add_number(   $wp_customize, "{$sec_id}_count", $sec_id, __( 'Number of products', 'goecom-tech' ), 8 );
        goecom_cz_add_select(   $wp_customize, $cfg['cat_id'],    $sec_id, __( 'Filter by category', 'goecom-tech' ), $cat_choices, '' );
        if ( class_exists( 'GoEcom_Product_Sorter_Control' ) ) {
            $wp_customize->add_setting( "{$sec_id}_products", array(
                'default'           => '',
                'sanitize_callback' => 'goecom_sanitize_product_ids',
                'transport'         => 'refresh',
            ) );
            $wp_customize->add_control( new GoEcom_Product_Sorter_Control( $wp_customize, "{$sec_id}_products", array(
                'label'       => __( 'Manual products & order', 'goecom-tech' ),
                'description' => __( 'Use the dropdown/checkbox list to choose exactly which products appear here. Drag selected products to set first, second, third order. Leave empty for automatic products above.', 'goecom-tech' ),
                'section'     => $sec_id,
            ) ) );
        }
        if ( $key === 'flash' ) {
            goecom_cz_add_number( $wp_customize, 'goecom_sec_flash_days', $sec_id, __( 'Countdown duration (days)', 'goecom-tech' ), 2 );
        }
    }

    /* ===== REVIEWS ===== */
    $wp_customize->add_section( 'goecom_reviews', array(
        'title' => __( 'Homepage – Customer Reviews', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_reviews_show',  'goecom_reviews', __( 'Show section', 'goecom-tech' ), true );
    goecom_cz_add_text( $wp_customize, 'goecom_reviews_title',     'goecom_reviews', __( 'Section title', 'goecom-tech' ), __( 'কাস্টমার রিভিউ', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_reviews_subtitle',  'goecom_reviews', __( 'Section subtitle', 'goecom-tech' ), __( 'হাজারো সন্তুষ্ট গ্রাহকের আস্থা — বাস্তব অভিজ্ঞতা পড়ুন', 'goecom-tech' ) );
    $review_defaults = array(
        1 => array( 'রাকিব হাসান',  'ঢাকা',      'বাতির হোল্ডারে লাগিয়েই ক্যামেরা চালু — কোনো ঝামেলা নেই! মেমোরি কার্ড লাগিয়ে রেকর্ডিং পাচ্ছি, ছবির মান দারুণ।' ),
        2 => array( 'তানিয়া আক্তার','চট্টগ্রাম','Single Lens CC ক্যামেরাটি Wi-Fi দিয়ে মোবাইলে কানেক্ট করেছি। রাতের ভিডিও পরিষ্কার দেখা যায়।' ),
        3 => array( 'ইমরান খান',     'সিলেট',     'Dual Lens IP Camera নিয়েছি — বিদেশ থেকে ইন্টারনেটে লাইভ ফুটেজ দেখি। মোশন ডিটেকশন দারুণ।' ),
        4 => array( 'সাবরিনা ইসলাম','রাজশাহী',   'অর্ডারের ২ দিনেই ডেলিভারি, প্যাকেজিং প্রিমিয়াম। অ্যাপ দিয়ে নিজেই সেটআপ করতে পেরেছি।' ),
    );
    foreach ( $review_defaults as $i => $r ) {
        goecom_cz_add_text(     $wp_customize, "goecom_review_{$i}_name", 'goecom_reviews', sprintf( __( 'Review %d – Name', 'goecom-tech' ), $i ), $r[0] );
        goecom_cz_add_text(     $wp_customize, "goecom_review_{$i}_city", 'goecom_reviews', sprintf( __( 'Review %d – City', 'goecom-tech' ), $i ), $r[1] );
        goecom_cz_add_textarea( $wp_customize, "goecom_review_{$i}_text", 'goecom_reviews', sprintf( __( 'Review %d – Text', 'goecom-tech' ), $i ), $r[2] );
        goecom_cz_add_number(   $wp_customize, "goecom_review_{$i}_stars",'goecom_reviews', sprintf( __( 'Review %d – Stars (1–5)', 'goecom-tech' ), $i ), 5 );
    }

    /* ===== NEWSLETTER ===== */
    $wp_customize->add_section( 'goecom_newsletter', array(
        'title' => __( 'Homepage – Newsletter', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_checkbox( $wp_customize, 'goecom_newsletter_show', 'goecom_newsletter', __( 'Show section', 'goecom-tech' ), true );
    goecom_cz_add_text( $wp_customize, 'goecom_newsletter_title', 'goecom_newsletter', __( 'Title', 'goecom-tech' ), __( 'Get launch alerts and offers', 'goecom-tech' ) );
    goecom_cz_add_textarea( $wp_customize, 'goecom_newsletter_sub','goecom_newsletter', __( 'Subtitle', 'goecom-tech' ), __( 'Subscribe for product launches, flash deals, and exclusive coupons.', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_newsletter_placeholder', 'goecom_newsletter', __( 'Email placeholder', 'goecom-tech' ), __( 'Your email address', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_newsletter_button', 'goecom_newsletter', __( 'Button text', 'goecom-tech' ), __( 'Subscribe', 'goecom-tech' ) );

    /* ===== FOOTER ===== */
    $wp_customize->add_section( 'goecom_footer', array(
        'title' => __( 'Footer', 'goecom-tech' ),
        'panel' => 'goecom_panel',
    ) );
    goecom_cz_add_textarea( $wp_customize, 'goecom_footer_about', 'goecom_footer', __( 'About text', 'goecom-tech' ),
        __( 'digitaldokan.online — বাংলাদেশের বিশ্বস্ত গ্যাজেট স্টোর। CCTV ক্যামেরা, স্মার্ট ওয়াচ, ব্লুটুথ হেডফোন, নেকব্যান্ড সহ সব ধরনের প্রিমিয়াম টেক গ্যাজেট অরিজিনাল প্রোডাক্ট ও সারাদেশে দ্রুত ডেলিভারি।', 'goecom-tech' ) );

    foreach ( array( 'facebook', 'instagram', 'youtube', 'whatsapp' ) as $s ) {
        goecom_cz_add_url( $wp_customize, "goecom_social_{$s}", 'goecom_footer', ucfirst( $s ) . ' URL' );
    }

    // Categories column
    goecom_cz_add_text( $wp_customize, 'goecom_footer_col1_title', 'goecom_footer', __( 'Column 1 title (Categories)', 'goecom-tech' ), __( 'ক্যাটাগরি', 'goecom-tech' ) );
    goecom_cz_add_number( $wp_customize, 'goecom_footer_col1_count', 'goecom_footer', __( 'Column 1: number of categories', 'goecom-tech' ), 8 );

    // Customer care column with editable links
    goecom_cz_add_text( $wp_customize, 'goecom_footer_col2_title', 'goecom_footer', __( 'Column 2 title (Customer Care)', 'goecom-tech' ), __( 'কাস্টমার কেয়ার', 'goecom-tech' ) );
    $care_defaults = array(
        1 => array( 'অর্ডার ট্র্যাক করুন', '' ),
        2 => array( 'রিটার্ন ও রিফান্ড',     '#' ),
        3 => array( 'ওয়ারেন্টি পলিসি',       '#' ),
        4 => array( 'শিপিং তথ্য',             '#' ),
        5 => array( 'যোগাযোগ',                '#' ),
        6 => array( 'FAQ',                    '#' ),
    );
    foreach ( $care_defaults as $i => $pair ) {
        goecom_cz_add_text( $wp_customize, "goecom_footer_col2_link{$i}_text", 'goecom_footer', sprintf( __( 'Link %d text', 'goecom-tech' ), $i ), $pair[0] );
        goecom_cz_add_url(  $wp_customize, "goecom_footer_col2_link{$i}_url",  'goecom_footer', sprintf( __( 'Link %d URL', 'goecom-tech' ), $i ), $pair[1] );
    }

    // Contact column
    goecom_cz_add_text( $wp_customize, 'goecom_footer_col3_title', 'goecom_footer', __( 'Column 3 title (Contact)', 'goecom-tech' ), __( 'যোগাযোগ', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_support_phone',   'goecom_footer', __( 'Support phone', 'goecom-tech' ), '+880 1XXX-XXXXXX' );
    goecom_cz_add_text( $wp_customize, 'goecom_support_email',   'goecom_footer', __( 'Support email', 'goecom-tech' ), 'support@digitaldokan.online' );
    goecom_cz_add_textarea( $wp_customize, 'goecom_support_address', 'goecom_footer', __( 'Support address', 'goecom-tech' ), 'Dhaka, Bangladesh' );

    // Copyright
    goecom_cz_add_text( $wp_customize, 'goecom_copyright_text', 'goecom_footer', __( 'Copyright text (use {year} and {site})', 'goecom-tech' ), __( '© {year} {site}. All rights reserved.', 'goecom-tech' ) );
    goecom_cz_add_text( $wp_customize, 'goecom_payments_list',  'goecom_footer', __( 'Payment badges (comma separated)', 'goecom-tech' ), 'bKash, Nagad, Rocket, Visa, Mastercard' );
}
add_action( 'customize_register', 'goecom_customize' );

/* ===== DESIGN – COLORS & TYPOGRAPHY (registered alongside main panel) ===== */
add_action( 'customize_register', function( $wp_customize ) {

    $wp_customize->add_section( 'goecom_design', array(
        'title'    => __( 'Design – Colors & Typography', 'goecom-tech' ),
        'panel'    => 'goecom_panel',
        'priority' => 5,
    ) );

    $colors = array(
        'goecom_color_primary'     => array( __( 'Primary blue', 'goecom-tech' ),    '#0066FF' ),
        'goecom_color_primary_600' => array( __( 'Primary (hover/600)', 'goecom-tech' ), '#0052CC' ),
        'goecom_color_navy'        => array( __( 'Dark navy (text/header top)', 'goecom-tech' ), '#0F172A' ),
        'goecom_color_surface'     => array( __( 'Surface gray (cards/inputs)', 'goecom-tech' ), '#F1F5F9' ),
        'goecom_color_border'      => array( __( 'Border', 'goecom-tech' ),          '#E2E8F0' ),
        'goecom_color_muted'       => array( __( 'Muted text', 'goecom-tech' ),      '#64748B' ),
    );
    foreach ( $colors as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
            'label'   => $cfg[0],
            'section' => 'goecom_design',
        ) ) );
    }

    $font_choices = goecom_cz_font_choices();
    foreach ( array(
        'goecom_font_heading' => array( __( 'Heading font', 'goecom-tech' ), "'Poppins','Hind Siliguri',system-ui,sans-serif" ),
        'goecom_font_body'    => array( __( 'Body font', 'goecom-tech' ),    "'Inter','Hind Siliguri',system-ui,-apple-system,Segoe UI,Roboto,sans-serif" ),
    ) as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'goecom_cz_sanitize_font',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $cfg[0],
            'section' => 'goecom_design',
            'type'    => 'select',
            'choices' => $font_choices,
        ) );
    }

    $wp_customize->add_setting( 'goecom_font_base_size', array(
        'default'           => 16,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'goecom_font_base_size', array(
        'label'       => __( 'Base body size (px)', 'goecom-tech' ),
        'section'     => 'goecom_design',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 12, 'max' => 22, 'step' => 1 ),
    ) );
}, 11 );

/* ---------- Output inline overrides ---------- */
function goecom_design_inline_css() {
    $primary  = get_theme_mod( 'goecom_color_primary',     '#0066FF' );
    $primary6 = get_theme_mod( 'goecom_color_primary_600', '#0052CC' );
    $navy     = get_theme_mod( 'goecom_color_navy',        '#0F172A' );
    $surface  = get_theme_mod( 'goecom_color_surface',     '#F1F5F9' );
    $border   = get_theme_mod( 'goecom_color_border',      '#E2E8F0' );
    $muted    = get_theme_mod( 'goecom_color_muted',       '#64748B' );
    $head     = get_theme_mod( 'goecom_font_heading',      "'Poppins','Hind Siliguri',system-ui,sans-serif" );
    $body     = get_theme_mod( 'goecom_font_body',         "'Inter','Hind Siliguri',system-ui,-apple-system,Segoe UI,Roboto,sans-serif" );
    $base     = (int) get_theme_mod( 'goecom_font_base_size', 16 );
    if ( $base < 12 || $base > 22 ) { $base = 16; }

    // RGB triple for translucent shadows.
    $rgb = '0,102,255';
    if ( preg_match( '/^#([0-9a-f]{6})$/i', $primary, $m ) ) {
        $rgb = sprintf( '%d,%d,%d', hexdec( substr( $m[1], 0, 2 ) ), hexdec( substr( $m[1], 2, 2 ) ), hexdec( substr( $m[1], 4, 2 ) ) );
    }

    $css = ':root{'
         . '--ge-primary:' . esc_attr( $primary ) . ';'
         . '--ge-primary-600:' . esc_attr( $primary6 ) . ';'
         . '--ge-primary-rgb:' . esc_attr( $rgb ) . ';'
         . '--ge-navy:' . esc_attr( $navy ) . ';'
         . '--ge-text:' . esc_attr( $navy ) . ';'
         . '--ge-gray:' . esc_attr( $surface ) . ';'
         . '--ge-border:' . esc_attr( $border ) . ';'
         . '--ge-muted:' . esc_attr( $muted ) . ';'
         . '--ge-font-head:' . $head . ';'
         . '--ge-font-body:' . $body . ';'
         . '}'
         . 'html,body{font-family:var(--ge-font-body);font-size:' . $base . 'px}'
         . 'h1,h2,h3,h4,h5,h6,.ge-section__head h2,.ge-hero__title{font-family:var(--ge-font-head)}';

    wp_add_inline_style( 'goecom-theme', $css );
}
add_action( 'wp_enqueue_scripts', 'goecom_design_inline_css', 30 );

/* ---------- Swap Google Fonts URL based on selection ---------- */
function goecom_design_fonts_url() {
    $head = get_theme_mod( 'goecom_font_heading', '' );
    $body = get_theme_mod( 'goecom_font_body',    '' );
    $families = array( 'Hind+Siliguri:wght@400;500;600' );
    $extract = function( $stack ) {
        if ( preg_match( "/'([^']+)'/", (string) $stack, $m ) ) { return $m[1]; }
        return '';
    };
    $h = $extract( $head );
    $b = $extract( $body );
    $google_safe = array(
        'Inter' => 'Inter:wght@400;500;600;700',
        'Poppins' => 'Poppins:wght@500;600;700',
        'Roboto' => 'Roboto:wght@400;500;700',
        'Open Sans' => 'Open+Sans:wght@400;500;600;700',
        'Manrope' => 'Manrope:wght@400;500;600;700',
        'Outfit' => 'Outfit:wght@400;500;600;700',
        'DM Sans' => 'DM+Sans:wght@400;500;700',
        'Plus Jakarta Sans' => 'Plus+Jakarta+Sans:wght@400;500;600;700',
        'Sora' => 'Sora:wght@400;500;600;700',
        'Space Grotesk' => 'Space+Grotesk:wght@400;500;600;700',
        'Montserrat' => 'Montserrat:wght@400;500;600;700',
        'Nunito' => 'Nunito:wght@400;500;600;700',
        'Work Sans' => 'Work+Sans:wght@400;500;600;700',
        'Bebas Neue' => 'Bebas+Neue',
        'Tiro Bangla' => 'Tiro+Bangla',
        'Hind Siliguri' => '',
    );
    foreach ( array( $h, $b ) as $name ) {
        if ( $name && isset( $google_safe[ $name ] ) && $google_safe[ $name ] && ! in_array( $google_safe[ $name ], $families, true ) ) {
            $families[] = $google_safe[ $name ];
        }
    }
    if ( ! $h && ! $b ) {
        // Defaults
        $families[] = 'Inter:wght@400;500;600';
        $families[] = 'Poppins:wght@600;700';
    }
    return 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';
}
add_filter( 'goecom_fonts_url', 'goecom_design_fonts_url' );

/* ===== DARK MODE settings ===== */
add_action( 'customize_register', function( $wp_customize ) {
    $wp_customize->add_section( 'goecom_dark', array(
        'title'    => __( 'Dark Mode', 'goecom-tech' ),
        'panel'    => 'goecom_panel',
        'priority' => 6,
    ) );
    $wp_customize->add_setting( 'goecom_dark_toggle_show', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp_customize->add_control( 'goecom_dark_toggle_show', array(
        'label'   => __( 'Show dark mode toggle in header', 'goecom-tech' ),
        'section' => 'goecom_dark',
        'type'    => 'checkbox',
    ) );
    $wp_customize->add_setting( 'goecom_dark_default', array(
        'default'           => 'auto',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'goecom_dark_default', array(
        'label'   => __( 'Default mode (first-time visitors)', 'goecom-tech' ),
        'section' => 'goecom_dark',
        'type'    => 'select',
        'choices' => array(
            'auto'  => __( 'Auto (follow system)', 'goecom-tech' ),
            'light' => __( 'Always start in Light', 'goecom-tech' ),
            'dark'  => __( 'Always start in Dark', 'goecom-tech' ),
        ),
    ) );
}, 12 );


/* ===== Product button labels (Add to Cart / Order Now) ===== */
add_action( 'customize_register', function( $wp_customize ) {
    $wp_customize->add_section( 'goecom_buttons', array(
        'title'    => __( 'Product Buttons', 'goecom-tech' ),
        'panel'    => 'goecom_panel',
        'priority' => 7,
        'description' => __( 'Customize the text shown on product call-to-action buttons. Leave blank to use the default.', 'goecom-tech' ),
    ) );

    $wp_customize->add_setting( 'goecom_btn_add_to_cart_text', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'goecom_btn_add_to_cart_text', array(
        'label'       => __( '"Add to Cart" button label', 'goecom-tech' ),
        'description' => __( 'Example: কার্টে যোগ করুন', 'goecom-tech' ),
        'section'     => 'goecom_buttons',
        'type'        => 'text',
        'input_attrs' => array( 'placeholder' => __( 'Add to cart', 'goecom-tech' ) ),
    ) );

    $wp_customize->add_setting( 'goecom_btn_order_now_text', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'goecom_btn_order_now_text', array(
        'label'       => __( '"Order Now" / "Buy Now" button label', 'goecom-tech' ),
        'description' => __( 'Example: এখনই অর্ডার করুন', 'goecom-tech' ),
        'section'     => 'goecom_buttons',
        'type'        => 'text',
        'input_attrs' => array( 'placeholder' => __( 'Order Now', 'goecom-tech' ) ),
    ) );

    // Button layout on product cards (inline vs stacked)
    $wp_customize->add_setting( 'goecom_btn_layout', array(
        'default'           => 'inline',
        'sanitize_callback' => function( $v ) { return in_array( $v, array( 'inline', 'stacked' ), true ) ? $v : 'inline'; },
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'goecom_btn_layout', array(
        'label'       => __( 'Product card button layout', 'goecom-tech' ),
        'description' => __( 'Show "Add to Cart" and "Order Now" side-by-side on one line, or stacked on separate lines.', 'goecom-tech' ),
        'section'     => 'goecom_buttons',
        'type'        => 'radio',
        'choices'     => array(
            'inline'  => __( 'Same line (side-by-side)', 'goecom-tech' ),
            'stacked' => __( 'Separate lines (stacked)', 'goecom-tech' ),
        ),
    ) );

    /* --- Custom Single Product Extra CTA Buttons (WhatsApp, Call, Messenger, etc.) --- */
    $extra_icon_choices = array(
        'whatsapp'  => __( 'WhatsApp', 'goecom-tech' ),
        'phone'     => __( 'Phone / Call', 'goecom-tech' ),
        'messenger' => __( 'Facebook Messenger', 'goecom-tech' ),
        'telegram'  => __( 'Telegram', 'goecom-tech' ),
        'facebook'  => __( 'Facebook', 'goecom-tech' ),
        'instagram' => __( 'Instagram', 'goecom-tech' ),
        'mail'      => __( 'Email', 'goecom-tech' ),
        'cart'      => __( 'Shopping Cart', 'goecom-tech' ),
        'store'     => __( 'Store', 'goecom-tech' ),
        'tag'       => __( 'Tag / Offer', 'goecom-tech' ),
        'shield'    => __( 'Shield', 'goecom-tech' ),
        'link'      => __( 'External Link', 'goecom-tech' ),
        'none'      => __( 'No Icon', 'goecom-tech' ),
    );
    $extra_color_modes = array(
        'official' => __( 'Official brand color (Auto)', 'goecom-tech' ),
        'custom'   => __( 'Custom solid color', 'goecom-tech' ),
        'outline'  => __( 'Custom outline style', 'goecom-tech' ),
    );
    $slot_defaults = array(
        1 => array( 'icon' => 'whatsapp', 'bg' => '#25D366', 'ph_text' => __( 'WhatsApp-এ অর্ডার করুন', 'goecom-tech' ), 'ph_url' => 'https://wa.me/8801XXXXXXXXX?text={product}%20{url}' ),
        2 => array( 'icon' => 'phone',    'bg' => '#059669', 'ph_text' => __( 'কল করে অর্ডার করুন', 'goecom-tech' ),     'ph_url' => 'tel:+8801XXXXXXXXX' ),
        3 => array( 'icon' => 'messenger','bg' => '#0084FF', 'ph_text' => __( 'মেসেঞ্জারে অর্ডার করুন', 'goecom-tech' ), 'ph_url' => 'https://m.me/yourpage' ),
    );

    foreach ( $slot_defaults as $idx => $def ) {
        $prefix = "goecom_single_extra_btn_{$idx}";

        $is_enabled = function() use ( $wp_customize, $prefix ) {
            $setting = $wp_customize->get_setting( "{$prefix}_show" );
            return $setting ? (bool) $setting->value() : false;
        };
        $is_custom_color = function() use ( $wp_customize, $prefix, $is_enabled ) {
            if ( ! $is_enabled() ) return false;
            $mode = $wp_customize->get_setting( "{$prefix}_color_mode" );
            return $mode && 'official' !== $mode->value();
        };

        $wp_customize->add_setting( "{$prefix}_show", array(
            'default'           => false,
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_show", array(
            'label'       => sprintf( __( 'Single Product — Enable Extra Button #%d', 'goecom-tech' ), $idx ),
            'description' => 1 === $idx ? __( 'Shows right below "Order Now" on single product pages (e.g. WhatsApp, Call, Messenger, or any custom link).', 'goecom-tech' ) : '',
            'section'     => 'goecom_buttons',
            'type'        => 'checkbox',
        ) );

        $wp_customize->add_setting( "{$prefix}_text", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_text", array(
            'label'           => sprintf( __( 'Button #%d Label', 'goecom-tech' ), $idx ),
            'section'         => 'goecom_buttons',
            'type'            => 'text',
            'input_attrs'     => array( 'placeholder' => $def['ph_text'] ),
            'active_callback' => $is_enabled,
        ) );

        $wp_customize->add_setting( "{$prefix}_url", array(
            'default'           => '',
            'sanitize_callback' => 'goecom_sanitize_extra_btn_url',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_url", array(
            'label'           => sprintf( __( 'Button #%d Link / URL', 'goecom-tech' ), $idx ),
            'description'     => __( 'Supports https://, tel:, mailto:, wa.me/... and optional {product} {price} {url} placeholders.', 'goecom-tech' ),
            'section'         => 'goecom_buttons',
            'type'            => 'text',
            'input_attrs'     => array( 'placeholder' => $def['ph_url'] ),
            'active_callback' => $is_enabled,
        ) );

        $wp_customize->add_setting( "{$prefix}_icon", array(
            'default'           => $def['icon'],
            'sanitize_callback' => 'sanitize_key',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_icon", array(
            'label'           => sprintf( __( 'Button #%d Icon', 'goecom-tech' ), $idx ),
            'section'         => 'goecom_buttons',
            'type'            => 'select',
            'choices'         => $extra_icon_choices,
            'active_callback' => $is_enabled,
        ) );

        $wp_customize->add_setting( "{$prefix}_custom_icon", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "{$prefix}_custom_icon", array(
            'label'           => sprintf( __( 'Button #%d Custom Icon Image (Optional)', 'goecom-tech' ), $idx ),
            'description'     => __( 'Upload your own icon (PNG/SVG/WebP) to override the preset icon.', 'goecom-tech' ),
            'section'         => 'goecom_buttons',
            'active_callback' => $is_enabled,
        ) ) );

        $wp_customize->add_setting( "{$prefix}_color_mode", array(
            'default'           => 'official',
            'sanitize_callback' => function( $v ) { return in_array( $v, array( 'official', 'custom', 'outline' ), true ) ? $v : 'official'; },
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_color_mode", array(
            'label'           => sprintf( __( 'Button #%d Color Style', 'goecom-tech' ), $idx ),
            'description'     => __( '"Official brand color" automatically uses WhatsApp green, Messenger blue, Call emerald, etc.', 'goecom-tech' ),
            'section'         => 'goecom_buttons',
            'type'            => 'select',
            'choices'         => $extra_color_modes,
            'active_callback' => $is_enabled,
        ) );

        $wp_customize->add_setting( "{$prefix}_bg", array(
            'default'           => $def['bg'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, "{$prefix}_bg", array(
            'label'           => sprintf( __( 'Button #%d Custom Color', 'goecom-tech' ), $idx ),
            'section'         => 'goecom_buttons',
            'active_callback' => $is_custom_color,
        ) ) );

        $wp_customize->add_setting( "{$prefix}_color", array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, "{$prefix}_color", array(
            'label'           => sprintf( __( 'Button #%d Text & Icon Color', 'goecom-tech' ), $idx ),
            'section'         => 'goecom_buttons',
            'active_callback' => $is_custom_color,
        ) ) );

        $wp_customize->add_setting( "{$prefix}_newtab", array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "{$prefix}_newtab", array(
            'label'           => sprintf( __( 'Button #%d Open in new tab', 'goecom-tech' ), $idx ),
            'section'         => 'goecom_buttons',
            'type'            => 'checkbox',
            'active_callback' => $is_enabled,
        ) );
    }
}, 13 );

function goecom_sanitize_extra_btn_url( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '';
    }
    if ( preg_match( '/^wa\.me\//i', $value ) ) {
        $value = 'https://' . $value;
    }
    return sanitize_text_field( $value );
}

/* ---------- Product Sale Badge ---------- */
add_action( 'customize_register', function( $wp_customize ) {
    $wp_customize->add_section( 'goecom_badges', array(
        'title'       => __( 'Product Sale Badge', 'goecom-tech' ),
        'panel'       => 'goecom_panel',
        'priority'    => 8,
        'description' => __( 'Customize the badge shown on the top-left of every product card. Use {percent} {amount} {regular} {sale} as placeholders.', 'goecom-tech' ),
    ) );

    $wp_customize->add_setting( 'goecom_badge_mode', array(
        'default'           => 'percent',
        'sanitize_callback' => function( $v ) { return in_array( $v, array( 'text', 'percent', 'save_percent', 'save_amount', 'hidden' ), true ) ? $v : 'percent'; },
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'goecom_badge_mode', array(
        'label'   => __( 'Badge style', 'goecom-tech' ),
        'section' => 'goecom_badges',
        'type'    => 'radio',
        'choices' => array(
            'text'         => __( 'Simple text (e.g. "Sale")', 'goecom-tech' ),
            'percent'      => __( 'Discount percent (e.g. "-20%")', 'goecom-tech' ),
            'save_percent' => __( 'Save percent (e.g. "Save 20%")', 'goecom-tech' ),
            'save_amount'  => __( 'Save amount (e.g. "Save ৳500")', 'goecom-tech' ),
            'hidden'       => __( 'Hide badge', 'goecom-tech' ),
        ),
    ) );

    $tpl_fields = array(
        'goecom_badge_tpl_text'         => array( __( 'Simple text template', 'goecom-tech' ),   __( 'Sale', 'goecom-tech' ) ),
        'goecom_badge_tpl_percent'      => array( __( 'Percent-off template', 'goecom-tech' ),   '-{percent}%' ),
        'goecom_badge_tpl_save_percent' => array( __( 'Save-percent template', 'goecom-tech' ), __( 'Save {percent}%', 'goecom-tech' ) ),
        'goecom_badge_tpl_save_amount'  => array( __( 'Save-amount template', 'goecom-tech' ),  __( 'Save {amount}', 'goecom-tech' ) ),
    );
    foreach ( $tpl_fields as $sid => $info ) {
        $wp_customize->add_setting( $sid, array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $sid, array(
            'label'       => $info[0],
            'description' => sprintf( __( 'Placeholders: {percent}, {amount}, {regular}, {sale}. Leave blank for default: %s', 'goecom-tech' ), $info[1] ),
            'section'     => 'goecom_badges',
            'type'        => 'text',
            'input_attrs' => array( 'placeholder' => $info[1] ),
        ) );
    }
}, 14 );



if ( ! function_exists( 'goecom_get_add_to_cart_text' ) ) {
    function goecom_get_add_to_cart_text() {
        $val = trim( (string) get_theme_mod( 'goecom_btn_add_to_cart_text', '' ) );
        return $val !== '' ? $val : __( 'Add to cart', 'goecom-tech' );
    }
}
if ( ! function_exists( 'goecom_get_order_now_text' ) ) {
    function goecom_get_order_now_text() {
        $val = trim( (string) get_theme_mod( 'goecom_btn_order_now_text', '' ) );
        return $val !== '' ? $val : __( 'Order Now', 'goecom-tech' );
    }
}
if ( ! function_exists( 'goecom_get_btn_layout' ) ) {
    function goecom_get_btn_layout() {
        $val = get_theme_mod( 'goecom_btn_layout', 'inline' );
        return in_array( $val, array( 'inline', 'stacked' ), true ) ? $val : 'inline';
    }
}

/* Apply custom label to WooCommerce native add-to-cart buttons */
add_filter( 'woocommerce_product_add_to_cart_text', function( $text ) {
    $custom = trim( (string) get_theme_mod( 'goecom_btn_add_to_cart_text', '' ) );
    return $custom !== '' ? $custom : $text;
}, 20 );
add_filter( 'woocommerce_product_single_add_to_cart_text', function( $text ) {
    $custom = trim( (string) get_theme_mod( 'goecom_btn_add_to_cart_text', '' ) );
    return $custom !== '' ? $custom : $text;
}, 20 );

/* ===== HEADER – TOP BAR (extended slots) ===== */
add_action( 'customize_register', function( $wp_customize ) {
    // Icon choices for right-side buttons
    $icon_choices = array(
        ''         => __( '— None —', 'goecom-tech' ),
        'truck'    => 'Truck',
        'phone'    => 'Phone',
        'mail'     => 'Mail',
        'pin'      => 'Pin / Location',
        'user'     => 'User',
        'heart'    => 'Heart',
        'cart'     => 'Cart',
        'tag'      => 'Tag',
        'store'    => 'Store',
        'shield'   => 'Shield',
        'refresh'  => 'Refresh',
        'star'     => 'Star',
    );
    $style_choices = array(
        'link'    => __( 'Plain link', 'goecom-tech' ),
        'button'  => __( 'Solid button', 'goecom-tech' ),
        'outline' => __( 'Outline button', 'goecom-tech' ),
    );

    // LEFT side: 3 text/link slots
    for ( $i = 1; $i <= 3; $i++ ) {
        $tid = 'goecom_top_left' . $i . '_text';
        $uid = 'goecom_top_left' . $i . '_url';
        $wp_customize->add_setting( $tid, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $tid, array(
            'label' => sprintf( __( 'Left item %d — Text', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'text',
            'description' => $i === 1 ? __( 'Left side items show as plain text. Leave URL blank for non-clickable text.', 'goecom-tech' ) : '',
        ) );
        $wp_customize->add_setting( $uid, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $uid, array(
            'label' => sprintf( __( 'Left item %d — URL (optional)', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'url',
        ) );
    }

    // RIGHT side: 3 button/link slots
    for ( $i = 1; $i <= 3; $i++ ) {
        $tid = 'goecom_top_right' . $i . '_text';
        $uid = 'goecom_top_right' . $i . '_url';
        $iid = 'goecom_top_right' . $i . '_icon';
        $sid = 'goecom_top_right' . $i . '_style';
        $wp_customize->add_setting( $tid, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $tid, array(
            'label' => sprintf( __( 'Right item %d — Text', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'text',
            'description' => $i === 1 ? __( 'Right side items appear after the text. Pick an icon and style to render as a button.', 'goecom-tech' ) : '',
        ) );
        $wp_customize->add_setting( $uid, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $uid, array(
            'label' => sprintf( __( 'Right item %d — URL', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'url',
        ) );
        $wp_customize->add_setting( $iid, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $iid, array(
            'label' => sprintf( __( 'Right item %d — Icon', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'select',
            'choices' => $icon_choices,
        ) );
        $wp_customize->add_setting( $sid, array( 'default' => 'link', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $sid, array(
            'label' => sprintf( __( 'Right item %d — Style', 'goecom-tech' ), $i ),
            'section' => 'goecom_header_top',
            'type' => 'select',
            'choices' => $style_choices,
        ) );
    }
}, 14 );

/* ===== HOMEPAGE – CUSTOM CATEGORY SHOWCASE SECTIONS ===== */
add_action( 'customize_register', function( $wp_customize ) {
    $cat_choices = function_exists( 'goecom_cz_get_cat_choices' ) ? goecom_cz_get_cat_choices() : array( '' => __( '— Select —', 'goecom-tech' ) );

    $wp_customize->add_section( 'goecom_catsecs', array(
        'title'       => __( 'Homepage – Category Sections', 'goecom-tech' ),
        'panel'       => 'goecom_panel',
        'priority'    => 50,
        'description' => __( 'Add up to 6 category-based product sections on the homepage. Toggle each on/off, pick a category, set a title and product count.', 'goecom-tech' ),
    ) );

    for ( $i = 1; $i <= 6; $i++ ) {
        $show = "goecom_catsec_{$i}_show";
        $cat  = "goecom_catsec_{$i}_cat";
        $ttl  = "goecom_catsec_{$i}_title";
        $cnt  = "goecom_catsec_{$i}_count";

        $wp_customize->add_setting( $show, array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        $wp_customize->add_control( $show, array(
            'label'       => sprintf( __( 'Section %d — Show', 'goecom-tech' ), $i ),
            'description' => $i === 1 ? __( 'Turn each category section on/off. Pick a category below — the section only renders when both are set.', 'goecom-tech' ) : '',
            'section'     => 'goecom_catsecs',
            'type'        => 'checkbox',
        ) );

        $wp_customize->add_setting( $cat, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $cat, array(
            'label'   => sprintf( __( 'Section %d — Category', 'goecom-tech' ), $i ),
            'section' => 'goecom_catsecs',
            'type'    => 'select',
            'choices' => $cat_choices,
        ) );

        $wp_customize->add_setting( $ttl, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $ttl, array(
            'label'       => sprintf( __( 'Section %d — Title (optional)', 'goecom-tech' ), $i ),
            'description' => __( 'Leave blank to use the category name.', 'goecom-tech' ),
            'section'     => 'goecom_catsecs',
            'type'        => 'text',
        ) );

        $wp_customize->add_setting( $cnt, array( 'default' => 8, 'sanitize_callback' => 'absint' ) );
        $wp_customize->add_control( $cnt, array(
            'label'       => sprintf( __( 'Section %d — Number of products', 'goecom-tech' ), $i ),
            'section'     => 'goecom_catsecs',
            'type'        => 'number',
            'input_attrs' => array( 'min' => 2, 'max' => 24, 'step' => 1 ),
        ) );

        $products = "goecom_catsec_{$i}_products";
        if ( class_exists( 'GoEcom_Product_Sorter_Control' ) ) {
            $wp_customize->add_setting( $products, array(
                'default'           => '',
                'sanitize_callback' => 'goecom_sanitize_product_ids',
                'transport'         => 'refresh',
            ) );
            $wp_customize->add_control( new GoEcom_Product_Sorter_Control( $wp_customize, $products, array(
                'label'       => sprintf( __( 'Section %d — Manual products & order', 'goecom-tech' ), $i ),
                'description' => __( 'Selected products override the category auto-list and show only these products in this drag/drop order.', 'goecom-tech' ),
                'section'     => 'goecom_catsecs',
            ) ) );
        }
    }
}, 15 );

add_action( 'customize_controls_enqueue_scripts', function() {
    wp_enqueue_script( 'goecom-product-sorter', GOECOM_URI . '/assets/js/customizer-product-sorter.js', array(), GOECOM_VERSION, true );
} );

add_action( 'customize_controls_print_styles', function() {
    ?>
    <style>
        .ge-product-sorter{border:1px solid #dcdcde;background:#fff;border-radius:8px;padding:10px;margin-top:8px}
        .ge-product-sorter__pick{display:grid;grid-template-columns:1fr auto;gap:8px;margin-bottom:10px}
        .ge-product-sorter__select{width:100%;min-height:34px}
        .ge-product-sorter__list{display:flex;flex-direction:column;gap:7px;margin:0 0 8px;padding:0;min-height:38px}
        .ge-product-sorter__list.is-empty:before{content:attr(data-empty);display:block;color:#646970;font-size:12px;padding:10px;border:1px dashed #c3c4c7;border-radius:7px;text-align:center}
        .ge-product-sorter__list li{display:grid;grid-template-columns:1fr auto;align-items:center;gap:6px;margin:0;padding:8px 8px 8px 10px;border:1px solid #c3c4c7;border-radius:7px;background:#f6f7f7;cursor:grab}
        .ge-product-sorter__list li.is-dragging{opacity:.55;cursor:grabbing}
        .ge-product-sorter__list label{display:flex;align-items:flex-start;gap:7px;font-weight:600;color:#1d2327;line-height:1.35}
        .ge-product-sorter__list button{border:0;background:#fff;color:#b32d2e;border-radius:999px;width:24px;height:24px;line-height:20px;cursor:pointer;font-size:18px}
    </style>
    <?php
} );

/* ===== Product variation display ===== */
add_action( 'customize_register', function( $wp_customize ) {
    $wp_customize->add_section( 'goecom_variations', array(
        'title'       => __( 'Product Variations', 'goecom-tech' ),
        'panel'       => 'goecom_panel',
        'priority'    => 9,
        'description' => __( 'Choose how size, color and every other product variation is shown.', 'goecom-tech' ),
    ) );
    $wp_customize->add_setting( 'goecom_variation_style', array(
        'default'           => 'buttons',
        'sanitize_callback' => function( $v ) { return in_array( $v, array( 'dropdown', 'buttons', 'radio' ), true ) ? $v : 'buttons'; },
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'goecom_variation_style', array(
        'label'   => __( 'Variation style', 'goecom-tech' ),
        'section' => 'goecom_variations',
        'type'    => 'radio',
        'choices' => array(
            'dropdown' => __( 'Dropdown (select box)', 'goecom-tech' ),
            'buttons'  => __( 'Option buttons (color swatches)', 'goecom-tech' ),
            'radio'    => __( 'Radio options', 'goecom-tech' ),
        ),
    ) );
}, 14 );
