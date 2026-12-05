<?php if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'goecom_render_product_loop' ) ) return;
$cat   = get_theme_mod( 'goecom_section_best_cat', '' );
$count = (int) get_theme_mod( 'goecom_sec_best_sellers_count', 8 );
$title = get_theme_mod( 'goecom_sec_best_sellers_title', __( 'Best sellers', 'goecom-tech' ) );
if ( $cat && taxonomy_exists( 'product_cat' ) && ! term_exists( $cat, 'product_cat' ) ) return;
$args = array(
    'posts_per_page' => $count > 0 ? $count : 8,
    'meta_key'       => 'total_sales',
    'orderby'        => 'meta_value_num',
);
if ( $cat ) {
    $args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( $cat ) ) );
}
$args = function_exists( 'goecom_section_product_args' ) ? goecom_section_product_args( 'goecom_sec_best_sellers_products', $args, $count ) : $args;
?>
<section class="ge-section">
    <div class="ge-container">
        <header class="ge-section__head"><h2><?php echo esc_html( $title ); ?></h2></header>
        <?php goecom_render_product_loop( $args ); ?>
    </div>
</section>
