<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#0066FF" />
    <link rel="profile" href="https://gmpg.org/xfn/11" />
    <script>window.GOECOM_DEFAULT_THEME=<?php echo wp_json_encode( get_theme_mod( 'goecom_dark_default', 'auto' ) ); ?>;(function(){try{var d=window.GOECOM_DEFAULT_THEME||'auto';var userSet=localStorage.getItem('ge-theme-userset')==='1';var t=null;if(userSet){t=localStorage.getItem('ge-theme');}if(!t){t=(d==='light'||d==='dark')?d:((window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light');}document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'goecom-tech' ); ?></a>

<?php get_template_part( 'template-parts/header/desktop' ); ?>
<?php get_template_part( 'template-parts/header/mobile' ); ?>
<?php get_template_part( 'template-parts/header/offcanvas' ); ?>
