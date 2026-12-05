<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

abstract class GoEcom_Widget_Base extends \Elementor\Widget_Base {
    public function get_categories() { return array( 'goecom-tech' ); }
    public function get_keywords()   { return array( 'goecom', 'tech', 'shop', 'woocommerce' ); }
    public function get_style_depends()  { return array( 'goecom-theme' ); }
    public function get_script_depends() { return array( 'goecom-theme' ); }
}
