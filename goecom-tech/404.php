<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="primary" class="ge-main ge-404">
    <div class="ge-container">
        <h1>404</h1>
        <p><?php esc_html_e( "The page you're looking for doesn't exist or has moved.", 'goecom-tech' ); ?></p>
        <a class="ge-btn ge-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'goecom-tech' ); ?></a>
    </div>
</main>
<?php get_footer(); ?>
