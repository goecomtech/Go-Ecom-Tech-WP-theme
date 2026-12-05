<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main">
    <div class="ge-container">
        <?php goecom_breadcrumbs(); ?>
        <h1 class="ge-archive__title"><?php the_archive_title(); ?></h1>
        <?php if ( have_posts() ) : ?>
            <div class="ge-posts">
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'ge-post-card' ); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(); ?>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
