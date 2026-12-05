<?php
/**
 * Thankyou page — GoEcom Tech v1.7.6
 * Beautiful order confirmation with product details, status tracking timeline.
 *
 * @package goecom-tech
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** @var WC_Order $order */
?>

<main id="primary" class="ge-main">
    <div class="ge-container">
        <section class="ge-thankyou">

            <?php if ( $order ) :
                $status         = $order->get_status();
                $status_name    = wc_get_order_status_name( $status );
                $payment_method = $order->get_payment_method_title();
                $items          = $order->get_items();
                $billing_phone  = $order->get_billing_phone();
                $billing_name   = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
                $support_phone  = goecom_support_phone();

                // Status timeline definition
                $steps = [
                    'pending'    => [ 'icon' => '📝', 'label' => 'অর্ডার গ্রহণ',     'desc' => 'আপনার অর্ডার আমরা পেয়েছি' ],
                    'processing' => [ 'icon' => '📞', 'label' => 'কনফার্মেশন কল', 'desc' => 'আমরা ফোনে কনফার্ম করব' ],
                    'on-hold'    => [ 'icon' => '📦', 'label' => 'প্যাকেজিং',       'desc' => 'প্রোডাক্ট প্যাক করা হবে' ],
                    'shipped'    => [ 'icon' => '🚚', 'label' => 'কুরিয়ারে পাঠানো', 'desc' => 'আপনার ঠিকানায় পৌঁছাবে' ],
                    'completed'  => [ 'icon' => '✅', 'label' => 'ডেলিভারি সম্পন্ন', 'desc' => 'উপভোগ করুন!' ],
                ];

                // Map current status to timeline progress
                $progress_map = [
                    'pending' => 1, 'on-hold' => 2, 'processing' => 2,
                    'shipped' => 4, 'completed' => 5, 'cancelled' => 0, 'failed' => 0, 'refunded' => 0,
                ];
                $current_step = $progress_map[ $status ] ?? 1;
            ?>

                <!-- ===== Hero / Welcome ===== -->
                <div class="ge-ty-hero">
                    <div class="ge-ty-hero__check" aria-hidden="true">
                        <svg viewBox="0 0 64 64" width="64" height="64" fill="none">
                            <circle cx="32" cy="32" r="30" fill="#dcfce7" stroke="#16a34a" stroke-width="2"/>
                            <path d="M20 33 L29 42 L46 24" stroke="#16a34a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        </svg>
                    </div>
                    <h1 class="ge-ty-hero__title">ধন্যবাদ<?php echo $billing_name ? ', ' . esc_html( $billing_name ) : ''; ?>! 🎉</h1>
                    <p class="ge-ty-hero__sub">আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমাদের প্রতিনিধি শীঘ্রই আপনাকে কনফার্মেশনের জন্য কল করবেন।</p>

                    <div class="ge-ty-hero__meta">
                        <div class="ge-ty-meta-item">
                            <span class="ge-ty-meta-label">অর্ডার নং</span>
                            <span class="ge-ty-meta-val">#<?php echo esc_html( $order->get_order_number() ); ?></span>
                        </div>
                        <div class="ge-ty-meta-item">
                            <span class="ge-ty-meta-label">তারিখ</span>
                            <span class="ge-ty-meta-val"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
                        </div>
                        <div class="ge-ty-meta-item">
                            <span class="ge-ty-meta-label">মোট</span>
                            <span class="ge-ty-meta-val"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
                        </div>
                        <div class="ge-ty-meta-item">
                            <span class="ge-ty-meta-label">পেমেন্ট</span>
                            <span class="ge-ty-meta-val"><?php echo esc_html( $payment_method ); ?></span>
                        </div>
                    </div>
                </div>

                <!-- ===== Confirmation Call Banner ===== -->
                <div class="ge-ty-callout">
                    <div class="ge-ty-callout__icon">📞</div>
                    <div class="ge-ty-callout__body">
                        <strong>কনফার্মেশন কলের অপেক্ষায়</strong>
                        <p>আমাদের টিম <strong><?php echo esc_html( $billing_phone ); ?></strong> নাম্বারে কল করে অর্ডার কনফার্ম করবে। দয়া করে ফোন কাছে রাখুন।</p>
                    </div>
                    <a href="tel:<?php echo esc_attr( $support_phone ); ?>" class="ge-ty-callout__btn">সাহায্য চাই</a>
                </div>

                <!-- ===== Status Timeline ===== -->
                <div class="ge-ty-card">
                    <h2 class="ge-ty-card__title">📍 অর্ডার ট্র্যাকিং</h2>
                    <p class="ge-ty-card__sub">বর্তমান স্ট্যাটাস: <span class="ge-ty-status-pill"><?php echo esc_html( $status_name ); ?></span></p>

                    <ol class="ge-ty-timeline">
                        <?php $i = 1; foreach ( $steps as $key => $step ) :
                            $state = $i < $current_step ? 'done' : ( $i === $current_step ? 'active' : 'pending' );
                        ?>
                            <li class="ge-ty-step ge-ty-step--<?php echo esc_attr( $state ); ?>">
                                <div class="ge-ty-step__dot"><?php echo $step['icon']; ?></div>
                                <div class="ge-ty-step__body">
                                    <div class="ge-ty-step__label"><?php echo esc_html( $step['label'] ); ?></div>
                                    <div class="ge-ty-step__desc"><?php echo esc_html( $step['desc'] ); ?></div>
                                </div>
                            </li>
                        <?php $i++; endforeach; ?>
                    </ol>
                </div>

                <!-- ===== Order Items with Images ===== -->
                <div class="ge-ty-card">
                    <h2 class="ge-ty-card__title">🛍 আপনার প্রোডাক্ট (<?php echo count( $items ); ?>)</h2>
                    <ul class="ge-ty-items">
                        <?php foreach ( $items as $item_id => $item ) :
                            $product = $item->get_product();
                            if ( ! $product ) continue;
                            $img = $product->get_image( [ 96, 96 ] );
                            $qty = $item->get_quantity();
                            $line_total = $order->get_formatted_line_subtotal( $item );
                        ?>
                            <li class="ge-ty-item">
                                <div class="ge-ty-item__media"><?php echo $img; ?></div>
                                <div class="ge-ty-item__body">
                                    <div class="ge-ty-item__name"><?php echo esc_html( $item->get_name() ); ?></div>
                                    <div class="ge-ty-item__meta">পরিমাণ: <strong><?php echo esc_html( $qty ); ?></strong></div>
                                </div>
                                <div class="ge-ty-item__price"><?php echo wp_kses_post( $line_total ); ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <dl class="ge-ty-totals">
                        <?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
                            <div class="ge-ty-totals__row<?php echo $key === 'order_total' ? ' is-grand' : ''; ?>">
                                <dt><?php echo esc_html( $total['label'] ); ?></dt>
                                <dd><?php echo wp_kses_post( $total['value'] ); ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>

                <!-- ===== Shipping & Billing ===== -->
                <div class="ge-ty-grid">
                    <div class="ge-ty-card">
                        <h3 class="ge-ty-card__title">🚚 ডেলিভারি ঠিকানা</h3>
                        <address class="ge-ty-addr">
                            <strong><?php echo esc_html( $billing_name ); ?></strong><br>
                            <?php echo wp_kses_post( $order->get_formatted_billing_address() ); ?><br>
                            📞 <a href="tel:<?php echo esc_attr( $billing_phone ); ?>"><?php echo esc_html( $billing_phone ); ?></a>
                            <?php if ( $order->get_billing_email() ) : ?>
                                <br>✉️ <?php echo esc_html( $order->get_billing_email() ); ?>
                            <?php endif; ?>
                        </address>
                    </div>

                    <div class="ge-ty-card">
                        <h3 class="ge-ty-card__title">💡 এরপর কী হবে?</h3>
                        <ol class="ge-ty-next">
                            <li>আমাদের প্রতিনিধি ১-২ ঘণ্টার মধ্যে কল করবে</li>
                            <li>অর্ডার কনফার্মেশনের পর প্যাকেজিং শুরু হবে</li>
                            <li>২৪-৪৮ ঘণ্টায় কুরিয়ারে হস্তান্তর</li>
                            <li>ঢাকার ভেতরে ১-২ দিন, বাইরে ৩-৫ দিনে ডেলিভারি</li>
                        </ol>
                    </div>
                </div>

                <!-- ===== Action Buttons ===== -->
                <div class="ge-ty-actions">
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ge-btn ge-btn-primary">আরও কেনাকাটা করুন</a>
                    <?php if ( $order->get_view_order_url() ) : ?>
                        <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="ge-btn ge-btn-ghost">অর্ডার বিস্তারিত</a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ge-btn ge-btn-ghost">হোমে ফিরে যান</a>
                </div>

            <?php else : ?>
                <div class="ge-ty-card ge-ty-empty">
                    <h1>অর্ডার পাওয়া যায়নি</h1>
                    <p>দুঃখিত, আমরা এই অর্ডারটি খুঁজে পাইনি।</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ge-btn ge-btn-primary">হোমে ফিরে যান</a>
                </div>
            <?php endif; ?>

        </section>
    </div>
</main>
