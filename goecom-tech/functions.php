<?php
/**
 * GoEcom Tech functions.
 *
 * @package GoEcomTech
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'GOECOM_VERSION', '1.15.1' );
define( 'GOECOM_DIR', get_template_directory() );
define( 'GOECOM_URI', get_template_directory_uri() );

// Public GitHub repository ('owner/repo') used for automatic theme updates.
if ( ! defined( 'GOECOM_GITHUB_REPO' ) ) {
	define( 'GOECOM_GITHUB_REPO', 'goecomtech/Go-Ecom-Tech-WP-theme' );
}

require GOECOM_DIR . '/inc/setup.php';
require GOECOM_DIR . '/inc/enqueue.php';
require GOECOM_DIR . '/inc/widgets.php';
require GOECOM_DIR . '/inc/template-tags.php';
require GOECOM_DIR . '/inc/customizer.php';
require GOECOM_DIR . '/inc/schema.php';
require GOECOM_DIR . '/inc/ajax.php';
require GOECOM_DIR . '/inc/elementor.php';
require GOECOM_DIR . '/inc/patterns.php';
require GOECOM_DIR . '/inc/updater.php';
if ( is_admin() ) {
    require GOECOM_DIR . '/inc/template-importer.php';
}

if ( class_exists( 'WooCommerce' ) ) {
    require GOECOM_DIR . '/inc/woocommerce.php';
}

/** Register custom page templates. */
add_filter( 'theme_page_templates', function( $templates ) {
    $templates['page-templates/elementor-full-width.php'] = __( 'Elementor Full Width (GoEcom)', 'goecom-tech' );
    return $templates;
} );
