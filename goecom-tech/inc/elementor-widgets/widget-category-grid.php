<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Category_Grid extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-category-grid'; }
    public function get_title() { return __( 'GoEcom Category Grid', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-product-categories'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Content', 'goecom-tech' ) ) );

        $this->add_control( 'heading', array(
            'label' => __( 'Heading', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Shop by category', 'goecom-tech' ),
        ) );
        $this->add_control( 'count', array(
            'label'   => __( 'Number of categories', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'min'     => 2, 'max' => 12, 'default' => 6,
        ) );
        $this->add_control( 'columns', array(
            'label'   => __( 'Columns (desktop)', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array( '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
            'default' => '6',
        ) );
        $this->add_control( 'hide_empty', array(
            'label' => __( 'Hide empty', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        if ( ! taxonomy_exists( 'product_cat' ) ) {
            echo '<p>' . esc_html__( 'WooCommerce is required for this widget.', 'goecom-tech' ) . '</p>';
            return;
        }
        $s = $this->get_settings_for_display();

        $terms = get_terms( array(
            'taxonomy'   => 'product_cat',
            'number'     => (int) $s['count'],
            'hide_empty' => 'yes' === $s['hide_empty'],
            'orderby'    => 'count',
            'order'      => 'DESC',
        ) );

        if ( empty( $terms ) || is_wp_error( $terms ) ) {
            echo '<p>' . esc_html__( 'No product categories found.', 'goecom-tech' ) . '</p>';
            return;
        }
        ?>
        <section class="goecom-cat-grid">
            <?php if ( $s['heading'] ) : ?>
                <h2 style="font-family:Poppins,sans-serif;font-size:clamp(20px,2.5vw,26px);font-weight:700;color:#0F172A;margin:0 0 20px;"><?php echo esc_html( $s['heading'] ); ?></h2>
            <?php endif; ?>
            <div style="display:grid;grid-template-columns:repeat(<?php echo (int) $s['columns']; ?>,minmax(0,1fr));gap:14px;" class="goecom-cat-grid__row">
                <?php foreach ( $terms as $term ) :
                    $thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
                    $img      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'goecom-card-sm' ) : wc_placeholder_img_src( 'goecom-card-sm' );
                    ?>
                    <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" style="text-decoration:none;color:inherit;display:block;border:1px solid #E5E7EB;border-radius:14px;padding:14px;text-align:center;background:#fff;transition:.15s;">
                        <div style="aspect-ratio:1/1;border-radius:10px;background:url('<?php echo esc_url( $img ); ?>') center/cover #F1F5F9;margin-bottom:10px;"></div>
                        <p style="font-family:Poppins,sans-serif;font-size:13.5px;font-weight:600;color:#0F172A;margin:0;line-height:1.3;"><?php echo esc_html( $term->name ); ?></p>
                        <p style="font-size:12px;color:#64748B;margin:2px 0 0;"><?php echo (int) $term->count; ?> <?php esc_html_e( 'items', 'goecom-tech' ); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <style>@media(max-width:768px){.elementor-widget .goecom-cat-grid__row{grid-template-columns:repeat(3,1fr) !important;}}</style>
        <?php
    }
}
