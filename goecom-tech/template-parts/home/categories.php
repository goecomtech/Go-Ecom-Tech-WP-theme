<?php if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! taxonomy_exists( 'product_cat' ) ) return;
$count = (int) get_theme_mod( 'goecom_cats_count', 12 );
$title = get_theme_mod( 'goecom_cats_title', __( 'Featured categories', 'goecom-tech' ) );
$mode  = get_theme_mod( 'goecom_cats_mode', 'auto' );

$terms = array();
if ( 'manual' === $mode ) {
    for ( $i = 1; $i <= 12; $i++ ) {
        $slug = get_theme_mod( "goecom_cats_pick_{$i}", '' );
        if ( ! $slug ) continue;
        $term = get_term_by( 'slug', $slug, 'product_cat' );
        if ( $term && ! is_wp_error( $term ) ) { $terms[] = $term; }
    }
} else {
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => $count > 0 ? $count : 12,
        'parent'     => 0,
    ) );
    if ( is_wp_error( $terms ) ) $terms = array();
}
if ( empty( $terms ) ) return; ?>
<section class="ge-section">
    <div class="ge-container">
        <header class="ge-section__head"><h2><?php echo esc_html( $title ); ?></h2></header>
        <ul class="ge-cats">
            <?php foreach ( $terms as $term ) :
                $thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
                $thumb    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'goecom-card-sm' ) : GOECOM_URI . '/assets/images/placeholder.svg';
            ?>
                <li class="ge-cat">
                    <a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
                        <span class="ge-cat__img"><img src="<?php echo esc_url( $thumb ); ?>" alt="" width="120" height="120" loading="lazy" decoding="async" /></span>
                        <span class="ge-cat__name"><?php echo esc_html( $term->name ); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
