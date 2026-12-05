<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Promo_Banners extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-promo-banners'; }
    public function get_title() { return __( 'GoEcom Promo Banners', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-image-rollover'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Banners', 'goecom-tech' ) ) );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'title', array(
            'label' => __( 'Title', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Up to 40% off', 'goecom-tech' ),
        ) );
        $repeater->add_control( 'subtitle', array(
            'label' => __( 'Subtitle', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'On selected accessories', 'goecom-tech' ),
        ) );
        $repeater->add_control( 'image', array(
            'label' => __( 'Image', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::MEDIA,
        ) );
        $repeater->add_control( 'link', array(
            'label' => __( 'Link', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => '/shop' ),
        ) );
        $repeater->add_control( 'bg', array(
            'label' => __( 'Background color', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'default' => '#0066FF',
        ) );

        $this->add_control( 'banners', array(
            'label'   => __( 'Banners', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => array(
                array( 'title' => 'Up to 40% off', 'subtitle' => 'On audio gear', 'bg' => '#0066FF' ),
                array( 'title' => 'New arrivals',  'subtitle' => 'Latest gadgets', 'bg' => '#0F172A' ),
            ),
            'title_field' => '{{{ title }}}',
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ( empty( $s['banners'] ) ) return;
        ?>
        <section class="goecom-promos" style="display:grid;grid-template-columns:repeat(<?php echo min( count( $s['banners'] ), 3 ); ?>,1fr);gap:16px;">
            <?php foreach ( $s['banners'] as $b ) :
                $img  = ! empty( $b['image']['url'] ) ? esc_url( $b['image']['url'] ) : '';
                $link = ! empty( $b['link']['url'] ) ? esc_url( $b['link']['url'] ) : '#';
                $bg   = ! empty( $b['bg'] ) ? esc_attr( $b['bg'] ) : '#0066FF';
            ?>
                <a href="<?php echo $link; ?>" style="position:relative;overflow:hidden;border-radius:16px;padding:32px 24px;min-height:180px;display:flex;flex-direction:column;justify-content:flex-end;text-decoration:none;color:#fff;background:<?php echo $bg; ?> <?php if ( $img ) echo "url('{$img}') right center/cover no-repeat"; ?>;">
                    <h3 style="font-family:Poppins,sans-serif;font-size:22px;font-weight:700;margin:0 0 6px;"><?php echo esc_html( $b['title'] ); ?></h3>
                    <p style="margin:0;opacity:.9;font-size:14px;"><?php echo esc_html( $b['subtitle'] ); ?></p>
                </a>
            <?php endforeach; ?>
        </section>
        <style>@media(max-width:768px){.elementor-widget .goecom-promos{grid-template-columns:1fr !important;}}</style>
        <?php
    }
}
