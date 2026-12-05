<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main">
    <div class="ge-container">
        <?php goecom_breadcrumbs(); ?>
        <?php if ( have_posts() ) : ?>
            <div class="ge-posts">
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'ge-post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>" class="ge-post-card__media"><?php the_post_thumbnail( 'goecom-banner' ); ?></a>
                    <?php endif; ?>
                    <h2 class="ge-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="ge-post-card__excerpt"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'Nothing here yet.', 'goecom-tech' ); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
