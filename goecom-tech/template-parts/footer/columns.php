<?php if ( ! defined( 'ABSPATH' ) ) exit;

$col1_title = get_theme_mod( 'goecom_footer_col1_title', __( 'ক্যাটাগরি', 'goecom-tech' ) );
$col1_count = (int) get_theme_mod( 'goecom_footer_col1_count', 8 );
$col2_title = get_theme_mod( 'goecom_footer_col2_title', __( 'কাস্টমার কেয়ার', 'goecom-tech' ) );
$col3_title = get_theme_mod( 'goecom_footer_col3_title', __( 'যোগাযোগ', 'goecom-tech' ) );

$care_defaults = array(
    1 => array( 'অর্ডার ট্র্যাক করুন', '' ),
    2 => array( 'রিটার্ন ও রিফান্ড',     '#' ),
    3 => array( 'ওয়ারেন্টি পলিসি',       '#' ),
    4 => array( 'শিপিং তথ্য',             '#' ),
    5 => array( 'যোগাযোগ',                '#' ),
    6 => array( 'FAQ',                    '#' ),
);
?>
<footer class="ge-footer">
    <div class="ge-container ge-footer__grid">

        <div class="ge-footer__about">
            <?php goecom_branding(); ?>
            <p><?php echo wp_kses_post( get_theme_mod(
                'goecom_footer_about',
                __( 'digitaldokan.online — বাংলাদেশের বিশ্বস্ত গ্যাজেট স্টোর। CCTV ক্যামেরা, স্মার্ট ওয়াচ, ব্লুটুথ হেডফোন, নেকব্যান্ড সহ সব ধরনের প্রিমিয়াম টেক গ্যাজেট অরিজিনাল প্রোডাক্ট ও সারাদেশে দ্রুত ডেলিভারি।', 'goecom-tech' )
            ) ); ?></p>
            <div class="ge-social" aria-label="<?php esc_attr_e( 'Follow us', 'goecom-tech' ); ?>">
                <?php
                $socials = array(
                    'facebook'  => get_theme_mod( 'goecom_social_facebook',  'https://www.facebook.com/share/18oG8Y2m7Q/' ),
                    'instagram' => get_theme_mod( 'goecom_social_instagram', '' ),
                    'youtube'   => get_theme_mod( 'goecom_social_youtube',   '' ),
                    'whatsapp'  => get_theme_mod( 'goecom_social_whatsapp',  '' ),
                );
                foreach ( $socials as $key => $url ) :
                    if ( ! $url ) continue; ?>
                    <a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank" aria-label="<?php echo esc_attr( ucfirst( $key ) ); ?>" class="ge-social__btn ge-social__btn--<?php echo esc_attr( $key ); ?>">
                        <?php echo goecom_social_icon( $key ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="ge-footer__col">
            <h4><?php echo esc_html( $col1_title ); ?></h4>
            <ul>
                <?php
                $terms = array();
                if ( taxonomy_exists( 'product_cat' ) ) {
                    $terms = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'number'     => $col1_count > 0 ? $col1_count : 8,
                        'exclude'    => array( get_option( 'default_product_cat' ) ),
                    ) );
                }
                if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
                    foreach ( $terms as $t ) {
                        printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
                    }
                } else {
                    $fallback = array(
                        'cctv-camera'         => 'CCTV ক্যামেরা',
                        'smart-watch'         => 'স্মার্ট ওয়াচ',
                        'bluetooth-headphone' => 'ব্লুটুথ হেডফোন',
                        'wireless-earbuds'    => 'ওয়্যারলেস ইয়ারবাড',
                        'neckband'            => 'নেকব্যান্ড',
                        'bluetooth-speaker'   => 'ব্লুটুথ স্পিকার',
                    );
                    foreach ( $fallback as $slug => $label ) {
                        $url = home_url( '/?product_cat=' . $slug );
                        printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
                    }
                }
                ?>
            </ul>
        </div>

        <div class="ge-footer__col">
            <h4><?php echo esc_html( $col2_title ); ?></h4>
            <ul>
                <?php foreach ( $care_defaults as $i => $pair ) :
                    $text = get_theme_mod( "goecom_footer_col2_link{$i}_text", $pair[0] );
                    $url  = get_theme_mod( "goecom_footer_col2_link{$i}_url",  $pair[1] );
                    if ( ! $text ) continue;
                    if ( $i === 1 && ( ! $url || $url === '#' ) && function_exists( 'wc_get_page_permalink' ) ) {
                        $url = wc_get_page_permalink( 'myaccount' );
                    }
                    if ( ! $url ) { $url = '#'; }
                ?>
                    <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="ge-footer__col ge-footer__contact">
            <h4><?php echo esc_html( $col3_title ); ?></h4>
            <ul class="ge-contact-list">
                <?php
                $phone = goecom_support_phone();
                $email = get_theme_mod( 'goecom_support_email', 'support@digitaldokan.online' );
                $addr  = get_theme_mod( 'goecom_support_address', 'Dhaka, Bangladesh' );
                if ( $phone ) : ?>
                <li>
                    <?php echo goecom_icon( 'phone', 16 ); ?>
                    <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                </li>
                <?php endif; if ( $email ) : ?>
                <li>
                    <?php echo goecom_icon( 'mail', 16 ); ?>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                </li>
                <?php endif; if ( $addr ) : ?>
                <li>
                    <?php echo goecom_icon( 'map-pin', 16 ); ?>
                    <span><?php echo esc_html( $addr ); ?></span>
                </li>
                <?php endif; ?>
            </ul>
        </div>

    </div>
</footer>
