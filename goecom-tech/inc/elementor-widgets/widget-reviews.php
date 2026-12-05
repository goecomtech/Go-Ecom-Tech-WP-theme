<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Reviews extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-reviews'; }
    public function get_title() { return __( 'GoEcom Reviews', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-testimonial'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Content', 'goecom-tech' ) ) );

        $this->add_control( 'heading', array(
            'label' => __( 'Heading', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'What our customers say', 'goecom-tech' ),
        ) );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'name', array( 'label' => __( 'Name', 'goecom-tech' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Rahim Uddin' ) );
        $repeater->add_control( 'location', array( 'label' => __( 'Location', 'goecom-tech' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Dhaka' ) );
        $repeater->add_control( 'rating', array( 'label' => __( 'Rating', 'goecom-tech' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 5 ) );
        $repeater->add_control( 'text', array( 'label' => __( 'Review', 'goecom-tech' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Excellent service and genuine products. Fast delivery!' ) );

        $this->add_control( 'reviews', array(
            'label'   => __( 'Reviews', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => array(
                array( 'name' => 'Rahim Uddin', 'location' => 'Dhaka', 'rating' => 5, 'text' => 'Excellent service and genuine products. Fast delivery within 24 hours.' ),
                array( 'name' => 'Sadia Akter', 'location' => 'Chattogram', 'rating' => 5, 'text' => 'Best price in BD market. Customer support is very responsive.' ),
                array( 'name' => 'Mehedi Hasan', 'location' => 'Sylhet', 'rating' => 4, 'text' => 'Good product, original packaging. Will buy again.' ),
            ),
            'title_field' => '{{{ name }}}',
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ( empty( $s['reviews'] ) ) return;
        ?>
        <section class="goecom-reviews">
            <?php if ( $s['heading'] ) : ?>
                <h2 style="font-family:Poppins,sans-serif;font-size:clamp(20px,2.5vw,26px);font-weight:700;color:#0F172A;margin:0 0 20px;text-align:center;"><?php echo esc_html( $s['heading'] ); ?></h2>
            <?php endif; ?>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;" class="goecom-reviews__row">
                <?php foreach ( $s['reviews'] as $r ) : ?>
                    <article style="border:1px solid #E5E7EB;border-radius:14px;padding:20px;background:#fff;">
                        <div style="color:#F59E0B;font-size:14px;letter-spacing:2px;margin-bottom:8px;"><?php echo str_repeat( '★', (int) $r['rating'] ) . str_repeat( '☆', 5 - (int) $r['rating'] ); ?></div>
                        <p style="font-size:14.5px;line-height:1.55;color:#0F172A;margin:0 0 14px;">"<?php echo esc_html( $r['text'] ); ?>"</p>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:36px;height:36px;border-radius:50%;background:#0066FF;color:#fff;display:grid;place-items:center;font-family:Poppins,sans-serif;font-weight:600;"><?php echo esc_html( mb_substr( $r['name'], 0, 1 ) ); ?></div>
                            <div>
                                <p style="margin:0;font-family:Poppins,sans-serif;font-weight:600;font-size:14px;color:#0F172A;"><?php echo esc_html( $r['name'] ); ?></p>
                                <p style="margin:0;font-size:12px;color:#64748B;"><?php echo esc_html( $r['location'] ); ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <style>@media(max-width:768px){.elementor-widget .goecom-reviews__row{grid-template-columns:1fr !important;}}</style>
        <?php
    }
}
