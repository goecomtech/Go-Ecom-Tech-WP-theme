<?php if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'goecom_render_product_loop' ) ) return;
$cat   = get_theme_mod( 'goecom_section_flash_cat', '' );
$count = (int) get_theme_mod( 'goecom_sec_flash_count', 8 );
$title = get_theme_mod( 'goecom_sec_flash_title', __( 'Flash sale', 'goecom-tech' ) );
$days  = (int) get_theme_mod( 'goecom_sec_flash_days', 2 );
if ( $cat && taxonomy_exists( 'product_cat' ) && ! term_exists( $cat, 'product_cat' ) ) return;
$end = strtotime( '+' . max( 1, $days ) . ' days' );
$args = array(
    'posts_per_page' => $count > 0 ? $count : 8,
    'meta_query'     => array( array( 'key' => '_sale_price', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC' ) ),
);
if ( $cat ) {
    $args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( $cat ) ) );
}
$args = function_exists( 'goecom_section_product_args' ) ? goecom_section_product_args( 'goecom_sec_flash_products', $args, $count ) : $args;
?>
<section class="ge-section ge-flash">
    <div class="ge-container">
        <header class="ge-section__head ge-flash__head">
            <h2><?php echo esc_html( $title ); ?></h2>
            <div class="ge-flash__timer" data-ge-countdown="<?php echo esc_attr( $end ); ?>" aria-live="polite">
                <span data-d>00</span>d <span data-h>00</span>h <span data-m>00</span>m <span data-s>00</span>s
            </div>
        </header>
        <?php goecom_render_product_loop( $args ); ?>
    </div>
</section>
