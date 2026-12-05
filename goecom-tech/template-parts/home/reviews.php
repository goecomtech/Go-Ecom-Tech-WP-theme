<?php if ( ! defined( 'ABSPATH' ) ) exit;
$title    = get_theme_mod( 'goecom_reviews_title', __( 'কাস্টমার রিভিউ', 'goecom-tech' ) );
$subtitle = get_theme_mod( 'goecom_reviews_subtitle', __( 'হাজারো সন্তুষ্ট গ্রাহকের আস্থা — বাস্তব অভিজ্ঞতা পড়ুন', 'goecom-tech' ) );

$defaults = array(
    1 => array( 'রাকিব হাসান',  'ঢাকা',      'বাতির হোল্ডারে লাগিয়েই ক্যামেরা চালু — কোনো ঝামেলা নেই! মেমোরি কার্ড লাগিয়ে রেকর্ডিং পাচ্ছি, ছবির মান দারুণ।' ),
    2 => array( 'তানিয়া আক্তার','চট্টগ্রাম','Single Lens CC ক্যামেরাটি Wi-Fi দিয়ে মোবাইলে কানেক্ট করেছি। রাতের ভিডিও পরিষ্কার দেখা যায়।' ),
    3 => array( 'ইমরান খান',     'সিলেট',     'Dual Lens IP Camera নিয়েছি — বিদেশ থেকে ইন্টারনেটে লাইভ ফুটেজ দেখি। মোশন ডিটেকশন দারুণ।' ),
    4 => array( 'সাবরিনা ইসলাম','রাজশাহী',   'অর্ডারের ২ দিনেই ডেলিভারি, প্যাকেজিং প্রিমিয়াম। অ্যাপ দিয়ে নিজেই সেটআপ করতে পেরেছি।' ),
);
$reviews = array();
foreach ( $defaults as $i => $d ) {
    $name  = get_theme_mod( "goecom_review_{$i}_name", $d[0] );
    $city  = get_theme_mod( "goecom_review_{$i}_city", $d[1] );
    $text  = get_theme_mod( "goecom_review_{$i}_text", $d[2] );
    $stars = (int) get_theme_mod( "goecom_review_{$i}_stars", 5 );
    if ( ! $name && ! $text ) continue;
    $reviews[] = compact( 'name', 'city', 'text', 'stars' );
}
?>
<section class="ge-section ge-reviews">
    <div class="ge-container">
        <header class="ge-section__head">
            <h2><?php echo esc_html( $title ); ?></h2>
            <?php if ( $subtitle ) : ?><p class="ge-section__sub"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
        </header>
        <ul class="ge-reviews__grid" data-ge-reviews-carousel>
            <?php foreach ( $reviews as $r ) :
                $stars = max( 1, min( 5, (int) $r['stars'] ) );
            ?>
                <li class="ge-review">
                    <div class="ge-review__stars" aria-label="<?php echo esc_attr( $stars ); ?> stars">
                        <?php for ( $i = 0; $i < $stars; $i++ ) echo function_exists( 'goecom_icon' ) ? goecom_icon( 'star', 16 ) : '★'; ?>
                    </div>
                    <p class="ge-review__text">&ldquo;<?php echo esc_html( $r['text'] ); ?>&rdquo;</p>
                    <p class="ge-review__name">
                        <strong><?php echo esc_html( $r['name'] ); ?></strong>
                        <?php if ( $r['city'] ) : ?><span><?php echo esc_html( $r['city'] ); ?></span><?php endif; ?>
                    </p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
