<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class GoEcom_Widget_Flash_Sale extends GoEcom_Widget_Base {

    public function get_name()  { return 'goecom-flash-sale'; }
    public function get_title() { return __( 'GoEcom Flash Sale', 'goecom-tech' ); }
    public function get_icon()  { return 'eicon-countdown'; }

    protected function register_controls() {
        $this->start_controls_section( 'content', array( 'label' => __( 'Content', 'goecom-tech' ) ) );

        $this->add_control( 'heading', array(
            'label' => __( 'Heading', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Flash Sale', 'goecom-tech' ),
        ) );
        $this->add_control( 'subheading', array(
            'label' => __( 'Subheading', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Limited time offers', 'goecom-tech' ),
        ) );
        $this->add_control( 'end_date', array(
            'label' => __( 'Sale ends', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::DATE_TIME,
            'default' => date( 'Y-m-d H:i', strtotime( '+3 days' ) ),
        ) );
        $this->add_control( 'count', array(
            'label' => __( 'Products to show', 'goecom-tech' ),
            'type'  => \Elementor\Controls_Manager::NUMBER,
            'min' => 2, 'max' => 12, 'default' => 4,
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        if ( ! function_exists( 'wc_get_products' ) ) {
            echo '<p>' . esc_html__( 'WooCommerce is required.', 'goecom-tech' ) . '</p>';
            return;
        }
        $s = $this->get_settings_for_display();
        $end_ts = ! empty( $s['end_date'] ) ? strtotime( $s['end_date'] ) * 1000 : ( time() + 86400 * 3 ) * 1000;
        $uid = 'goecom-flash-' . $this->get_id();
        ?>
        <section class="goecom-flash" style="background:linear-gradient(135deg,#0066FF,#0F172A);border-radius:18px;padding:24px;color:#fff;">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px;">
                <div>
                    <h2 style="font-family:Poppins,sans-serif;font-size:24px;font-weight:700;margin:0;"><?php echo esc_html( $s['heading'] ); ?></h2>
                    <p style="opacity:.8;margin:4px 0 0;font-size:14px;"><?php echo esc_html( $s['subheading'] ); ?></p>
                </div>
                <div id="<?php echo esc_attr( $uid ); ?>" data-end="<?php echo esc_attr( $end_ts ); ?>" style="display:flex;gap:8px;font-family:Poppins,sans-serif;font-weight:700;">
                    <?php foreach ( array( 'd' => 'Days', 'h' => 'Hrs', 'm' => 'Min', 's' => 'Sec' ) as $k => $label ) : ?>
                        <div style="background:rgba(255,255,255,.15);backdrop-filter:blur(8px);border-radius:10px;padding:8px 12px;text-align:center;min-width:54px;">
                            <div data-unit="<?php echo $k; ?>" style="font-size:20px;line-height:1;">00</div>
                            <div style="font-size:10px;opacity:.7;margin-top:4px;text-transform:uppercase;letter-spacing:.05em;"><?php echo $label; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="background:#fff;border-radius:14px;padding:14px;">
                <?php echo do_shortcode( '[products limit="' . (int) $s['count'] . '" columns="' . (int) $s['count'] . '" on_sale="true"]' ); ?>
            </div>
        </section>
        <script>
        (function(){
            var el = document.getElementById('<?php echo esc_js( $uid ); ?>');
            if(!el) return;
            var end = parseInt(el.dataset.end,10);
            function tick(){
                var diff = Math.max(0, end - Date.now());
                var d = Math.floor(diff/86400000),
                    h = Math.floor(diff%86400000/3600000),
                    m = Math.floor(diff%3600000/60000),
                    s = Math.floor(diff%60000/1000);
                var pad=function(n){return n<10?'0'+n:n;};
                el.querySelector('[data-unit="d"]').textContent = pad(d);
                el.querySelector('[data-unit="h"]').textContent = pad(h);
                el.querySelector('[data-unit="m"]').textContent = pad(m);
                el.querySelector('[data-unit="s"]').textContent = pad(s);
            }
            tick(); setInterval(tick, 1000);
        })();
        </script>
        <?php
    }
}
