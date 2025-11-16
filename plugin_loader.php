<?php

namespace C5Tgk1PxI7;
use Elementor\Plugin;
use Elementor\Elements_Manager;

if (! defined('ABSPATH')) exit();

class Plugin_Loader
{

    private static $instance = null;

    /**
    * Construct Method
    * @since 1.0.0
    */
    public function __construct() {
        // add_action( 'admin_init', [ $this, 'admin_register_script_css' ] );
        // add_action( 'admin_enqueue_scripts', [ $this, 'admin_register_script_css' ] );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'admin_register_script_css' ) );
        add_action( 'wp_enqueue_scripts', [ $this, 'register_script_css' ] );
        add_action( 'init', [ $this, 'i18n' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );
        add_action('rest_api_init', [$this, 'register_rest_api']);
        // add_action('elementor/icons_manager/additional_tabs', [$this, 'register_icons']);
    }

    public static function get_instance()
    {
        if (! isset(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }


    public function register_script_css() {

        wp_enqueue_script(
            'c5tgk1pxi7_client_script',
            // C5Tgk1PxI7_ROOTURL . 'scripts/column_chart.js',
            C5Tgk1PxI7_ROOTURL . 'build/client.js',
            array()
        );

        wp_enqueue_style( 'c5tgk1pxi7_chart_style', C5Tgk1PxI7_ROOTURL. 'assests/styles/chart.css' );

        // wp_enqueue_script('c5tgk1pxi7_crt_spt_bldr', C5Tgk1PxI7_ROOTURL . 'assests/scripts/localizeVar.js', []);
        // wp_enqueue_script('c5tgk1pxi7_crt_spt_bldr', C5Tgk1PxI7_ROOTURL."./build/builderDbTable.js", []);
        

        // wp_localize_script('c5tgk1pxi7_column_chart', 'test_var', [
        //     'nonce' => wp_create_nonce('wp_rest'),
        //     'site_url' => site_url(),
        //     'plugin_url' => plugin_dir_url(__FILE__)
        // ]);

    }

    public function admin_register_script_css() {

        wp_enqueue_script(
            'c5tgk1pxi7_admin',
            C5Tgk1PxI7_ROOTURL . 'build/admin.js',
            array()
        );

		wp_enqueue_style( 
            'c5tgk1pxi7_font_awesome', 
            C5Tgk1PxI7_ROOTURL . 'assests/styles/fontawesome-all.min.css'
        );
    }



    /**
    * Load Text Domain
    * @since 1.0.0
    */
    public function i18n() {
        // load_plugin_textdomain( 'e7r1cw0d', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }


    /**
    * Initialize the plugin
    * @since 1.0.0
    */
    public function init() {
        // Check if the ELementor installed and activated
        // if( ! did_action( 'elementor/loaded' ) ) {
        //     add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
        //     return;
        // }

        // if( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
        //     add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
        //     return;
        // }

        // if( ! version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '>=' ) ) {
        //     add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
        //     return;
        // }

        add_action( 'elementor/init', [ $this, 'init_category' ] );
        add_action( 'elementor/widgets/widgets_registered', [ $this, 'init_widgets' ] );
        add_action( 'elementor/controls/controls_registered', [ $this, 'init_controls' ] );
    }


    /**
    * Init Widgets
    * @since 1.0.0
    */
    public function init_widgets() {
        $Chart_kit_Module =  new \Admin\ECK_Light_Light_Light_Dashboard();
        $Chart_kit_Module->eck_module_include(); 
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/column_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/bar_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/line_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/area_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/radar_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/scatter_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/slope_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/funnel_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/pie_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/donut_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/polararea_chart.php');
        // require_once (C5Tgk1PxI7_ROOTPATH . '/widgets/radial_bar_chart.php');
    }

    public function init_controls() {
        require_once (C5Tgk1PxI7_ROOTPATH . '/controls/x_axis.php');
        require_once (C5Tgk1PxI7_ROOTPATH . '/controls/y_axis.php');
        require_once (C5Tgk1PxI7_ROOTPATH . '/controls/select_db_table.php');
        require_once (C5Tgk1PxI7_ROOTPATH . '/controls/select_db_clm.php');
        require_once (C5Tgk1PxI7_ROOTPATH . '/controls/color_range.php');
    }


    /**
    * Init Category Section
    * @since 1.0.0
    */
    public function init_category() {
        Plugin::instance()->elements_manager->add_category(
            'C5Tgk1PxI7_Category_Charts',
            [
                'title' => 'WPHOOP Charts'
            ],
            1
        );
    }

    public function register_rest_api() {

        require_once(C5Tgk1PxI7_ROOTPATH. 'includes/rest_api/get_db_schema.php');

        register_rest_route('c5tgk1pxi7', 'getDbSchema', array(
            'methods' => 'GET',
            'callback' => '\C5Tgk1PxI7\Includes\RestApi\get_db_schema',
            // 'permission_callback' => function () {
            //     return \current_user_can('manage_options');
            // }
        ));
    
        // register_rest_route('c5tgk1pxi7', 'dbQuery', array(
        //     'methods' => 'POST',
        //     'callback' => 'dck_cl6m3_db_query',
        //     'permission_callback' => function () {
        //         return current_user_can('manage_options');
        //     }
        // ));

    }


    public function register_icons() {

    }



}

Plugin_Loader::get_instance();
