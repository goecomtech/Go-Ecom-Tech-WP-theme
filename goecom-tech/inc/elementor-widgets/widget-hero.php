<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Hero extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-hero'; }
    public function get_title() { return __( 'GoEcom Hero', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-banner'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Content', 'goecom-tech' ) ) );

        $this->add_control( 'eyebrow', array(
            'label'       => __( 'Eyebrow', 'goecom-tech' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => __( 'New arrivals', 'goecom-tech' ),
        ) );
        $this->add_control( 'title', array(
            'label'       => __( 'Title', 'goecom-tech' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'rows'        => 2,
            'default'     => __( 'Premium tech, delivered fast.', 'goecom-tech' ),
        ) );
        $this->add_control( 'subtitle', array(
            'label'       => __( 'Subtitle', 'goecom-tech' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'rows'        => 2,
            'default'     => __( 'Smartphones, laptops & accessories at honest prices. Genuine products with nationwide delivery.', 'goecom-tech' ),
        ) );
        $this->add_control( 'cta_label', array(
            'label'   => __( 'CTA Label', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Shop now', 'goecom-tech' ),
        ) );
        $this->add_control( 'cta_link', array(
            'label'         => __( 'CTA Link', 'goecom-tech' ),
            'type'          => \Elementor\Controls_Manager::URL,
            'default'       => array( 'url' => '/shop' ),
        ) );
        $this->add_control( 'image', array(
            'label'   => __( 'Hero Image', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
        ) );

        $this->end_controls_section();

        $this->start_controls_section( 'style', array(
            'label' => __( 'Style', 'goecom-tech' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'bg_color', array(
            'label'     => __( 'Background', 'goecom-tech' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#0F172A',
            'selectors' => array( '{{WRAPPER}} .goecom-hero' => 'background:{{VALUE}}' ),
        ) );
        $this->add_control( 'text_color', array(
            'label'     => __( 'Text color', 'goecom-tech' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#FFFFFF',
            'selectors' => array( '{{WRAPPER}} .goecom-hero' => 'color:{{VALUE}}' ),
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $img = ! empty( $s['image']['url'] ) ? esc_url( $s['image']['url'] ) : '';
        $link = ! empty( $s['cta_link']['url'] ) ? esc_url( $s['cta_link']['url'] ) : '#';
        $target = ! empty( $s['cta_link']['is_external'] ) ? ' target="_blank"' : '';
        $rel    = ! empty( $s['cta_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        ?>
        <section class="goecom-hero" style="border-radius:18px;padding:48px 28px;display:grid;grid-template-columns:1.1fr 1fr;gap:32px;align-items:center;overflow:hidden;">
            <div>
                <?php if ( $s['eyebrow'] ) : ?>
                    <p style="font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;opacity:.8;margin:0 0 12px;"><?php echo esc_html( $s['eyebrow'] ); ?></p>
                <?php endif; ?>
                <h1 style="font-family:Poppins,system-ui,sans-serif;font-size:clamp(28px,4vw,44px);font-weight:700;line-height:1.1;margin:0 0 14px;"><?php echo esc_html( $s['title'] ); ?></h1>
                <p style="font-size:16px;line-height:1.55;opacity:.85;margin:0 0 24px;max-width:520px;"><?php echo esc_html( $s['subtitle'] ); ?></p>
                <?php if ( $s['cta_label'] ) : ?>
                    <a href="<?php echo $link; ?>"<?php echo $target . $rel; ?> style="display:inline-flex;align-items:center;gap:8px;height:48px;padding:0 24px;border-radius:12px;background:#0066FF;color:#fff;font-family:Poppins,sans-serif;font-weight:600;text-decoration:none;">
                        <?php echo esc_html( $s['cta_label'] ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php if ( $img ) : ?>
                <div style="aspect-ratio:1/1;border-radius:16px;background:url('<?php echo $img; ?>') center/cover;"></div>
            <?php endif; ?>
        </section>
        <style>@media(max-width:768px){.elementor-widget .goecom-hero{grid-template-columns:1fr !important;padding:32px 20px !important;}}</style>
        <?php
    }
}
