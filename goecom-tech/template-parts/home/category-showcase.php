<?php if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'goecom_render_product_loop' ) ) return;

$idx = isset( $args['idx'] ) ? (int) $args['idx'] : 0;
if ( $idx < 1 || $idx > 6 ) return;

$cat   = trim( (string) get_theme_mod( "goecom_catsec_{$idx}_cat", '' ) );
if ( $cat === '' ) return;
if ( taxonomy_exists( 'product_cat' ) && ! term_exists( $cat, 'product_cat' ) ) return;

$count = (int) get_theme_mod( "goecom_catsec_{$idx}_count", 8 );
$title = trim( (string) get_theme_mod( "goecom_catsec_{$idx}_title", '' ) );
if ( $title === '' ) {
    $term  = get_term_by( 'slug', $cat, 'product_cat' );
    $title = ( $term && ! is_wp_error( $term ) ) ? $term->name : '';
}

$term_obj  = get_term_by( 'slug', $cat, 'product_cat' );
$view_all  = ( $term_obj && ! is_wp_error( $term_obj ) ) ? get_term_link( $term_obj ) : wc_get_page_permalink( 'shop' );

$q_args = array(
    'posts_per_page' => $count > 0 ? $count : 8,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( $cat ) ) ),
);
$q_args = function_exists( 'goecom_section_product_args' ) ? goecom_section_product_args( "goecom_catsec_{$idx}_products", $q_args, $count ) : $q_args;
?>
<section class="ge-section ge-section--catsec ge-section--catsec-<?php echo (int) $idx; ?>">
    <div class="ge-container">
        <header class="ge-section__head">
            <h2><?php echo esc_html( $title ); ?></h2>
            <a href="<?php echo esc_url( $view_all ); ?>" class="ge-section__more"><?php esc_html_e( 'View all', 'goecom-tech' ); ?></a>
        </header>
        <?php goecom_render_product_loop( $q_args ); ?>
    </div>
</section>
