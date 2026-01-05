<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class AlphaList_Elementor_Widget {

    public function __construct() {
        add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
    }

    public function register_widget( $widgets_manager ) {
        require_once __DIR__ . '/widgets/alphalist-widget.php';
        $widgets_manager->register( new \AlphaList_Widget() );
    }
}

new AlphaList_Elementor_Widget();
