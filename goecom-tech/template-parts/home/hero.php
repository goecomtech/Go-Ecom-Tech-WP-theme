<?php if ( ! defined( 'ABSPATH' ) ) exit;
$title    = get_theme_mod( 'goecom_hero_title', __( 'নিরাপত্তা হোক', 'goecom-tech' ) );
$title2   = get_theme_mod( 'goecom_hero_title2', __( 'আপনার হাতের মুঠোয়', 'goecom-tech' ) );
$subtitle = get_theme_mod( 'goecom_hero_subtitle', __( 'স্মার্ট আইপি ক্যামেরা দিয়ে বাঁধুন আপনার পরিবার, বাড়ি ও ব্যবসার উপর ২৪/৭ নজরদারি', 'goecom-tech' ) );
$cta      = get_theme_mod( 'goecom_hero_cta_text', __( 'এখনই অর্ডার করুন', 'goecom-tech' ) );
$cta_url  = get_theme_mod( 'goecom_hero_cta_url', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#' );
$image    = get_theme_mod( 'goecom_hero_image' );
$slides = array();
if ( $image ) { $slides[] = $image; }
for ( $si = 2; $si <= 6; $si++ ) {
    $extra = get_theme_mod( "goecom_hero_image_{$si}" );
    if ( $extra ) { $slides[] = $extra; }
}
if ( empty( $slides ) ) { $slides[] = GOECOM_URI . '/assets/images/hero-cctv-products.webp'; }
$slide_interval = max( 0, (int) get_theme_mod( 'goecom_hero_slider_interval', 4500 ) );
$trust_t  = get_theme_mod( 'goecom_hero_trust_title', __( '২৪/৭ নিরাপত্তা, সম্পূর্ণ শান্তি', 'goecom-tech' ) );
$trust_s  = get_theme_mod( 'goecom_hero_trust_sub', __( 'স্মার্ট প্রযুক্তিতে সুরক্ষিত থাকুন, সব সময়, সব জায়গায়', 'goecom-tech' ) );
$hero_mode = get_theme_mod( 'goecom_hero_mode', 'full' );
$image_only = ( $hero_mode === 'image_only' );


$features = array(
    array( 'label' => __( "মোবাইল থেকে\nলাইভ দেখুন", 'goecom-tech' ),  'icon' => '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><line x1="11" y1="18.5" x2="13" y2="18.5"/>' ),
    array( 'label' => __( "নাইট\nভিশন", 'goecom-tech' ),                'icon' => '<circle cx="12" cy="12" r="3"/><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>' ),
    array( 'label' => __( "মোশন\nডিটেকশন", 'goecom-tech' ),             'icon' => '<polyline points="3 12 7 12 10 4 14 20 17 12 21 12"/>' ),
    array( 'label' => __( "ক্লাউড\nস্টোরেজ", 'goecom-tech' ),           'icon' => '<path d="M17.5 19a4.5 4.5 0 0 0 .5-8.97A6 6 0 0 0 6.18 11 4 4 0 0 0 7 19h10.5z"/>' ),
    array( 'label' => __( "নির্ভরযোগ্য\nনিরাপত্তা", 'goecom-tech' ),    'icon' => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"/><polyline points="9 12 11 14 15 10"/>' ),
);
foreach ( $features as $i => $f ) {
    $custom = get_theme_mod( 'goecom_hero_feat' . ( $i + 1 ) . '_label', '' );
    if ( $custom !== '' ) { $features[ $i ]['label'] = str_replace( '\\n', "\n", $custom ); }
}
?>
<section class="ge-hero<?php echo $image_only ? ' ge-hero--image-only' : ''; ?>">
    <span class="ge-hero__dots" aria-hidden="true">
        <?php for ( $i = 0; $i < 9; $i++ ) echo '<i></i>'; ?>
    </span>
    <div class="ge-container ge-hero__inner">
        <?php if ( ! $image_only ) : ?>
        <div class="ge-hero__copy">
            <h1 class="ge-hero__title">
                <?php echo esc_html( $title ); ?><br>
                <span class="ge-hero__title-accent"><?php echo esc_html( $title2 ); ?></span>
            </h1>
            <p class="ge-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>

            <ul class="ge-hero__features" role="list">
                <?php foreach ( $features as $f ) : ?>
                    <li class="ge-hero__feature">
                        <span class="ge-hero__feature-ic" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $f['icon']; // phpcs:ignore ?></svg>
                        </span>
                        <span class="ge-hero__feature-label"><?php echo nl2br( esc_html( $f['label'] ) ); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p class="ge-hero__cta">
                <a class="ge-hero__btn" href="<?php echo esc_url( $cta_url ); ?>">
                    <span><?php echo esc_html( $cta ); ?></span>
                    <span class="ge-hero__btn-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </a>
            </p>

            <div class="ge-hero__trust">
                <span class="ge-hero__trust-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"/><polyline points="9 12 11 14 15 10"/></svg>
                </span>
                <span class="ge-hero__trust-text">
                    <strong><?php echo esc_html( $trust_t ); ?></strong>
                    <em><?php echo esc_html( $trust_s ); ?></em>
                </span>
            </div>
        </div>
        <?php endif; ?>



        <div class="ge-hero__media<?php echo count( $slides ) > 1 ? ' ge-hero__media--carousel' : ''; ?>"<?php if ( count( $slides ) > 1 ) : ?> data-ge-hero-slider data-interval="<?php echo esc_attr( $slide_interval ); ?>"<?php endif; ?>>
            <?php if ( count( $slides ) === 1 ) : ?>
                <img src="<?php echo esc_url( $slides[0] ); ?>" alt="<?php esc_attr_e( 'স্মার্ট সিসিটিভি ক্যামেরা কালেকশন', 'goecom-tech' ); ?>" fetchpriority="high" decoding="async" />
            <?php else : ?>
                <div class="ge-hero__slides">
                    <?php foreach ( $slides as $idx => $src ) : ?>
                        <div class="ge-hero__slide<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-index="<?php echo (int) $idx; ?>" aria-hidden="<?php echo $idx === 0 ? 'false' : 'true'; ?>">
                            <img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( sprintf( __( 'স্লাইড %d', 'goecom-tech' ), $idx + 1 ) ); ?>" <?php echo $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async" />
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="ge-hero__nav ge-hero__nav--prev" aria-label="<?php esc_attr_e( 'পূর্ববর্তী স্লাইড', 'goecom-tech' ); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button type="button" class="ge-hero__nav ge-hero__nav--next" aria-label="<?php esc_attr_e( 'পরবর্তী স্লাইড', 'goecom-tech' ); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
                <div class="ge-hero__dots-nav" role="tablist" aria-label="<?php esc_attr_e( 'স্লাইড নেভিগেশন', 'goecom-tech' ); ?>">
                    <?php foreach ( $slides as $idx => $src ) : ?>
                        <button type="button" class="ge-hero__dot<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-index="<?php echo (int) $idx; ?>" role="tab" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'স্লাইডে যান %d', 'goecom-tech' ), $idx + 1 ) ); ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
