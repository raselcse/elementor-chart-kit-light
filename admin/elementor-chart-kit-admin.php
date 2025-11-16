<?php


class Elementor_Chart_Kit_Admin {

    private $plugin_name;

    private $version;

    public function __construct( $plugin_name, $version ) {

        $this->plugin_name = $plugin_name;
        $this->version     = $version;

    }

    public function enqueue_styles() {

        wp_register_style( 'elementor-chart-kit-admin', plugin_dir_url( __FILE__ ) . 'css/elementor-chart-kit-admin.css', array(), $this->version, 'all' );
        wp_enqueue_style( 'elementor-chart-kit-admin');
    }


    public function enqueue_scripts() {

        wp_register_script( 'wphoop-dashboard', plugin_dir_url( __FILE__ ) . 'js/', array(), $this->version, true );
		wp_enqueue_script('wphoop-dashboard');
		
        wp_localize_script('wphoop-dashboard', 'ajax_var', array(
			'url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('wphoop_save_module_settings')
		));

    }

}
