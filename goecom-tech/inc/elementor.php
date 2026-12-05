<?php
/**
 * Elementor integration for GoEcom Tech.
 *
 * - Registers a "GoEcom Tech" widget category
 * - Loads custom widgets (Hero, Category Grid, Product Grid, Flash Sale, Promo Banners, Reviews)
 * - Declares Elementor Pro theme builder location support (header/footer/single/archive)
 * - Adds full-width & canvas page templates so Elementor designs render edge-to-edge
 *
 * @package GoEcomTech
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Elementor {

    public static function init() {
        // Bail if Elementor not active.
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', array( __CLASS__, 'notice_missing_elementor' ) );
            return;
        }

        // Minimum Elementor version check.
        if ( ! version_compare( ELEMENTOR_VERSION, '3.5.0', '>=' ) ) {
            add_action( 'admin_notices', array( __CLASS__, 'notice_minimum_elementor' ) );
            return;
        }

        // Widget category.
        add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_category' ) );

        // Widgets.
        add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widgets' ) );

        // Theme support — lets Elementor edit pages full-screen using theme styles.
        add_action( 'after_setup_theme', array( __CLASS__, 'theme_support' ) );

        // Elementor Pro Theme Builder locations (header, footer, single, archive).
        add_action( 'elementor/theme/register_locations', array( __CLASS__, 'register_locations' ) );

        // Editor stylesheet so previews match the front-end.
        add_action( 'elementor/editor/after_enqueue_styles', array( __CLASS__, 'editor_styles' ) );
    }

    public static function theme_support() {
        add_theme_support( 'elementor' );
        add_theme_support( 'elementor-pro' );
    }

    public static function register_category( $elements_manager ) {
        $elements_manager->add_category(
            'goecom-tech',
            array(
                'title' => __( 'GoEcom Tech', 'goecom-tech' ),
                'icon'  => 'fa fa-shopping-bag',
            )
        );
    }

    public static function register_widgets( $widgets_manager ) {
        $dir = GOECOM_DIR . '/inc/elementor-widgets/';

        require_once $dir . 'class-base-widget.php';
        require_once $dir . 'widget-hero.php';
        require_once $dir . 'widget-category-grid.php';
        require_once $dir . 'widget-product-grid.php';
        require_once $dir . 'widget-flash-sale.php';
        require_once $dir . 'widget-promo-banners.php';
        require_once $dir . 'widget-reviews.php';

        $widgets_manager->register( new GoEcom_Widget_Hero() );
        $widgets_manager->register( new GoEcom_Widget_Category_Grid() );
        $widgets_manager->register( new GoEcom_Widget_Product_Grid() );
        $widgets_manager->register( new GoEcom_Widget_Flash_Sale() );
        $widgets_manager->register( new GoEcom_Widget_Promo_Banners() );
        $widgets_manager->register( new GoEcom_Widget_Reviews() );
    }

    public static function register_locations( $manager ) {
        $manager->register_all_core_location();
    }

    public static function editor_styles() {
        wp_enqueue_style( 'goecom-elementor-editor', GOECOM_URI . '/assets/css/elementor-editor.css', array(), GOECOM_VERSION );
    }

    public static function notice_missing_elementor() {
        if ( ! current_user_can( 'activate_plugins' ) ) return;
        echo '<div class="notice notice-warning"><p><strong>GoEcom Tech</strong> ' .
            esc_html__( 'recommends installing Elementor to unlock drag-and-drop editing for the homepage and shop pages.', 'goecom-tech' ) .
            '</p></div>';
    }

    public static function notice_minimum_elementor() {
        if ( ! current_user_can( 'activate_plugins' ) ) return;
        echo '<div class="notice notice-warning"><p><strong>GoEcom Tech</strong> ' .
            esc_html__( 'requires Elementor 3.5.0 or higher. Please update Elementor.', 'goecom-tech' ) .
            '</p></div>';
    }
}

GoEcom_Elementor::init();
