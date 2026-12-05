<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main ge-home">
    <?php
    if ( get_theme_mod( 'goecom_hero_show',          true ) ) get_template_part( 'template-parts/home/hero' );
    if ( get_theme_mod( 'goecom_cats_show',          true ) ) get_template_part( 'template-parts/home/categories' );
    if ( get_theme_mod( 'goecom_sec_trending_show',  true ) ) get_template_part( 'template-parts/home/trending' );
    if ( get_theme_mod( 'goecom_sec_flash_show',     true ) ) get_template_part( 'template-parts/home/flash-sale' );
    if ( get_theme_mod( 'goecom_sec_best_sellers_show', true ) ) get_template_part( 'template-parts/home/best-sellers' );
    if ( get_theme_mod( 'goecom_sec_new_arrivals_show', true ) ) get_template_part( 'template-parts/home/new-arrivals' );

    // Custom category showcase sections (up to 6)
    for ( $i = 1; $i <= 6; $i++ ) {
        if ( get_theme_mod( "goecom_catsec_{$i}_show", false ) ) {
            get_template_part( 'template-parts/home/category-showcase', null, array( 'idx' => $i ) );
        }
    }

    if ( get_theme_mod( 'goecom_reviews_show',       true ) ) get_template_part( 'template-parts/home/reviews' );
    if ( get_theme_mod( 'goecom_newsletter_show',    true ) ) get_template_part( 'template-parts/home/newsletter' );
    ?>
</main>
<?php get_footer(); ?>
