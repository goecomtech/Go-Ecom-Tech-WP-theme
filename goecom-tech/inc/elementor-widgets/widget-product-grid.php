<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Product_Grid extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-product-grid'; }
    public function get_title() { return __( 'GoEcom Product Grid', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-products'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Content', 'goecom-tech' ) ) );

        $this->add_control( 'heading', array(
            'label'   => __( 'Heading', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Featured products', 'goecom-tech' ),
        ) );
        $this->add_control( 'source', array(
            'label'   => __( 'Source', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'recent'   => __( 'Latest', 'goecom-tech' ),
                'featured' => __( 'Featured', 'goecom-tech' ),
                'sale'     => __( 'On Sale', 'goecom-tech' ),
                'best'     => __( 'Best selling', 'goecom-tech' ),
                'top'      => __( 'Top rated', 'goecom-tech' ),
                'category' => __( 'By category', 'goecom-tech' ),
            ),
            'default' => 'recent',
        ) );
        $this->add_control( 'category', array(
            'label'    => __( 'Category', 'goecom-tech' ),
            'type'     => \Elementor\Controls_Manager::SELECT2,
            'multiple' => true,
            'options'  => $this->get_category_options(),
            'condition' => array( 'source' => 'category' ),
        ) );
        $this->add_control( 'count', array(
            'label' => __( 'Number of products', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::NUMBER,
            'min'   => 2, 'max' => 24, 'default' => 8,
        ) );
        $this->add_control( 'columns', array(
            'label'   => __( 'Columns', 'goecom-tech' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array( '2' => '2', '3' => '3', '4' => '4', '5' => '5' ),
            'default' => '4',
        ) );
        $this->end_controls_section();
    }

    private function get_category_options() {
        $opts = array();
        if ( ! taxonomy_exists( 'product_cat' ) ) return $opts;
        $terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $t ) $opts[ $t->slug ] = $t->name;
        }
        return $opts;
    }

    protected function render() {
        if ( ! function_exists( 'wc_get_products' ) ) {
            echo '<p>' . esc_html__( 'WooCommerce is required for this widget.', 'goecom-tech' ) . '</p>';
            return;
        }
        $s = $this->get_settings_for_display();
        $shortcode = '[products limit="' . (int) $s['count'] . '" columns="' . (int) $s['columns'] . '"';

        switch ( $s['source'] ) {
            case 'featured': $shortcode .= ' visibility="featured"'; break;
            case 'sale':     $shortcode .= ' on_sale="true"'; break;
            case 'best':     $shortcode .= ' best_selling="true"'; break;
            case 'top':      $shortcode .= ' top_rated="true"'; break;
            case 'category':
                if ( ! empty( $s['category'] ) ) {
                    $cats = is_array( $s['category'] ) ? implode( ',', $s['category'] ) : $s['category'];
                    $shortcode .= ' category="' . esc_attr( $cats ) . '"';
                }
                break;
            default: $shortcode .= ' orderby="date" order="DESC"';
        }
        $shortcode .= ']';
        ?>
        <section class="goecom-product-grid">
            <?php if ( $s['heading'] ) : ?>
                <h2 style="font-family:Poppins,sans-serif;font-size:clamp(20px,2.5vw,26px);font-weight:700;color:#0F172A;margin:0 0 20px;"><?php echo esc_html( $s['heading'] ); ?></h2>
            <?php endif; ?>
            <?php echo do_shortcode( $shortcode ); ?>
        </section>
        <?php
    }
}
