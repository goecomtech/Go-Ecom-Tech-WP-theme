<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main">
    <div class="ge-container ge-single">
        <?php goecom_breadcrumbs(); ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'goecom-hero' ); ?>
                <div class="ge-content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
