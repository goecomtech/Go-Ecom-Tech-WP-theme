<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main">
    <div class="ge-container">
        <?php goecom_breadcrumbs(); ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'ge-page' ); ?>>
                <h1 class="ge-page__title"><?php the_title(); ?></h1>
                <div class="ge-page__content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
