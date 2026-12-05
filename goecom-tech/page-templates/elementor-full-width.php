<?php
/**
 * Template Name: Elementor Full Width (GoEcom)
 *
 * Keeps theme header & footer; removes container/padding so Elementor sections go edge-to-edge.
 *
 * @package GoEcomTech
 */
get_header(); ?>
<main id="primary" class="goecom-elementor-full">
    <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer();
