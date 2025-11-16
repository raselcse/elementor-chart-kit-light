<?php

namespace Admin;

class ECK_Light_Dashboard {
    /**
     * Initialize the class and register hooks
     */
    public function init() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('wp_ajax_eck_toggle_module', [$this, 'handle_toggle_module']);
        add_action('wp_ajax_eck_save_settings', [$this, 'handle_save_settings']);
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            'Elementor Chart',
            'Elementor Chart',
            'manage_options',
            'elementor-chart-kit',
            [$this, 'render_dashboard'],
            esc_url(plugin_dir_url(__FILE__)) . 'images/elementor-chart-kit-icon.png',  // 'dashicons-chart-pie', 
            6
        );
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_assets() {
        wp_enqueue_style('eck-admin-style', plugin_dir_url(__FILE__) . 'css/admin-style.css');
        wp_enqueue_script('eck-admin-script', plugin_dir_url(__FILE__) . 'js/admin-script.js', ['jquery'], null, true);
    }

   /**
     * Register settings for license key and enabled modules
     */
    public function register_settings() {
        register_setting('eck_license_settings', 'eck_license_key');
        register_setting('eck_module_settings', 'eck_enabled_modules', [
            'sanitize_callback' => [$this, 'sanitize_module_settings'],
        ]);
    }

    /**
     * Sanitize the module settings (make sure it's an array)
     */
    public function sanitize_module_settings($input) {
        if (is_array($input)) {
            return array_map('sanitize_text_field', $input);
        }
        return [];
    }

    /**
     * Render the dashboard
     */
    public function render_dashboard() {
        $nonce = wp_create_nonce('tab_switch_action');
        if (isset($_GET['_wpnonce'])) {
            $nonce = sanitize_key($_GET['_wpnonce']);
            if (wp_verify_nonce($nonce, 'tab_switch_action')) {
                // Nonce is valid, proceed
                $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'getting-started';
            } else {
                // Nonce is invalid
                $active_tab = 'getting-started'; // Default tab
                echo '<div class="error"><p>' . esc_html__('Security check failed, reverting to default tab.', 'text-domain') . '</p></div>';
            }
        } else {
            // Handle case where nonce is not set
            $active_tab = 'getting-started'; // Default tab
        }

        ?>
        <div class="wphoop_plugin_dashboard elementor-chart-kit">
            <div class="logo-row">
                <!-- <h1><?php echo esc_html(get_admin_page_title()); ?></h1> -->
                 <div class="inner">
                    <a href="#"><img src="<?php echo esc_url(plugin_dir_url(__FILE__)) . 'images/elementor-chart-kit.png'; ?>"/></a>
                 </div>
            </div>

            <div class="menu-row">
                <div class="nav-tab-wrapper">
                    <a href="?page=elementor-chart-kit&tab=getting-started&_wpnonce=<?php echo esc_attr($nonce); ?>" class="nav-tab <?php echo $active_tab == 'getting-started' ? 'nav-tab-active' : ''; ?>">Getting Started</a>
                    <a href="?page=elementor-chart-kit&tab=module&_wpnonce=<?php echo esc_attr($nonce); ?>" class="nav-tab <?php echo $active_tab == 'module' ? 'nav-tab-active' : ''; ?>">Module</a>
                    <a href="?page=elementor-chart-kit&tab=settings&_wpnonce=<?php echo esc_attr($nonce); ?>" class="nav-tab <?php echo $active_tab == 'settings' ? 'nav-tab-active' : ''; ?>">Settings</a>
                </div>
            </div>

            <?php $this->render_tab_content($active_tab); ?>
        </div>
        <?php
    }

    /**
     * Render content based on the active tab
     */
    private function render_tab_content($active_tab) {
        switch ($active_tab) {
            case 'getting-started':
                $this->render_getting_started();
                break;

            case 'module':
                $this->render_module();
                break;

            case 'settings':
                $this->render_settings();
                break;
        }
    }

    /**
     * Render the Getting Started tab
     */
    private function render_getting_started() {
        ?>
        <div class="eck-getting-started">
            <!-- Hero Section -->
            <div class="eck-hero-section">
                <div class="left-area"> 
                    <h2> Transform Your Data into Stunning Visuals</h2>
                    <p>Create stunning, interactive charts and graphs effortlessly with Elementor Chart Kit, enhancing data visualization for your website or projects.</p>
                    <ul>
                        <li>16 Modules</li>
                        <li>Many more animation</li>
                        <li>24x7 Support</li>
                        <li>Ton of Feature Added</li>
                    </ul>
                    <a class="licence_activate_btn" href="https://wphoop.com" target="blink">View Website</a>
                </div>
                <div class="right-area"> 
                    <img src="<?php echo esc_url(plugin_dir_url(__FILE__)) . 'images/elementor_chart_plugin_feature.png'; ?>" alt="Divi Chart Kit Hero Image" class="Divi Chart" />
                
                </div>
           
    
             </div>

             <div class="eck-feature-box">
                <div class="items">
                    <h3>
                    Need Support?
                    </h3>
                    <p> Our dedicated support team is here to help you with any issues or questions regarding our products. Contact us for prompt assistance!</p>
                    <a href="https://wphoop.com" target="blink"> Read More </a>
                </div>
                <div class="items">
                    <h3>
                    Stay Updated
                    </h3>
                    <p> Subscribe to our newsletter to receive the latest updates, feature releases, and product enhancements directly to your inbox.</p>
                    <a  href="https://wphoop.com" target="blink"> Read More </a>
                </div>
                <div class="items">
                    <h3>
                    Join Community
                    </h3>
                    <p> Connect with fellow users, share tips, and gain insights by joining our community forums. Engage with others and expand your knowledge!</p>
                    <a  href="https://wphoop.com" target="blink"> Read More </a>
                </div>
                <div class="items">
                    <h3>
                    Documentation
                    </h3>
                    <p> Access our comprehensive guides and resources to help you get the most out of our products. Find step-by-step instructions and troubleshooting tips.</p>
                    <a  href="https://wphoop.com" target="blink"> Read More </a>
                </div>
            </div>

             <!-- <div class="eck-features">
                <h3>Features</h3>
                <ul class="eck-feature-list">
                    <li><strong>Easy Integration:</strong> Seamlessly integrate charts into your Divi layouts.</li>
                    <li><strong>Multiple Chart Types:</strong> Line charts, column charts, area charts, pie charts, and more.</li>
                    <li><strong>Responsive Design:</strong> Charts are fully responsive and adapt to any screen size.</li>
                    <li><strong>Customizable Options:</strong> Extensive customization options for chart colors, labels, and data.</li>
                    <li><strong>Extensibility:</strong> Add extensions to enhance functionality.</li>
                </ul>
            </div> -->
        <?php
    }

    /**
     * Render the Module tab
     */
    private function render_module() {
        // Define the chart modules
        $modules = $this->fetch_chart_kit_modules();
        $saved_modules = get_option('eck_enabled_modules', []);
        $toggle_all = count($modules) == count($saved_modules) ? 'true' : 'false';
        ?>
        <div class="modules-section">
            <form method="post" action="options.php">
          
                <?php settings_fields('eck_module_settings'); ?>
                <div class="module-top">
                        <div>
                            <input type="submit" class="button-primary" value="Save Changes" />
                        </div>
                    </div>
          
                <div class="module-grid">
                      
                    <?php foreach ($modules as $module_key => $module_name): ?>
                        <div class="module-item">
                        <img src="<?php echo esc_url(plugin_dir_url(__FILE__) . 'images/' . $this->convert_to_snake_case($module_key) . '.png'); ?>" alt="<?php echo esc_attr($module_name); ?>" class="module-image" />
                            <label  class="module-label">
                            <?php echo esc_html($module_name); ?>
                                <input type="checkbox" name="eck_enabled_modules[]" value="<?php echo esc_attr($module_key); ?>"
                                    <?php echo in_array($module_key, $saved_modules) ? 'checked' : ''; ?> />
                              
                                <span class="toggle-switch"></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <input type="submit" class="button-primary" value="Save Changes" />
            </form>
        </div>
        <?php
    }

    /**
     * Render the Settings tab with a left sidebar design for Extension and License settings
     */
    private function render_settings() {
        ?>
        <div class="eck-settings-page">
            <!-- Sidebar -->
            <div class="eck-settings-sidebar">
                <ul class="eck-settings-menu">
                    <?php   if(class_exists('ECK_Light_License_Core_Update')) {
                     echo '<li><a href="#" class="eck-settings-link active" data-tab="license-tab">License</a></li>';
                    }
                    ?>
                    
                    <li><a href="#" class="eck-settings-link" data-tab="extension-tab">Extension</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="eck-settings-content">

                    <?php   
                    if(class_exists('ECK_Light_License_Core_Update')) {
                        
                        echo '<div id="license-tab" class="eck-settings-tab active">';
                            eck_license_page();
                        echo '</div>';
                    }
                    ?>
               
                <!-- Extension Content -->
                <div id="extension-tab" class="eck-settings-tab">
                    <div class="wrap elementor-chart-kit-license">
                        <h3 class="title"><?php esc_html_e('Divi Chart Extension'); ?></h3>
                        <p><?php esc_html_e('There are no Extension right now!'); ?> </p>
                        <!-- <form method="post" action="options.php">
                            <?php
                            settings_fields('eck_extension_settings');
                            do_settings_sections('eck_extension_settings');
                            submit_button();
                            ?>
                        </form> -->
                    </div>
                </div>


            </div>
        </div>

        <script>
            // document.addEventListener('DOMContentLoaded', function() {
            //     const links = document.querySelectorAll('.eck-settings-link');
            //     const tabs = document.querySelectorAll('.eck-settings-tab');

            //     links.forEach(link => {
            //         link.addEventListener('click', function(e) {
            //             e.preventDefault();

            //             // Remove active class from all links and tabs
            //             links.forEach(link => link.classList.remove('active'));
            //             tabs.forEach(tab => tab.classList.remove('active'));

            //             // Add active class to the clicked link and corresponding tab
            //             this.classList.add('active');
            //             const tabId = this.getAttribute('data-tab');
            //             document.getElementById(tabId).classList.add('active');
            //         });
            //     });

            //     // Initialize the state of the "All Module On/Off" toggle based on existing checked modules
   
            // });

        //     document.addEventListener('DOMContentLoaded', function () {
        //     const links = document.querySelectorAll('.eck-settings-link');
        //     const tabs = document.querySelectorAll('.eck-settings-tab');
        //     const allModuleToggle = document.getElementById('all-modules-toggle'); // Toggle for all modules
        //     const moduleCheckboxes = document.querySelectorAll('.module-checkbox'); // Individual module checkboxes

        //     // Tab switching functionality
        //     links.forEach(link => {
        //         link.addEventListener('click', function (e) {
        //             e.preventDefault();

        //             // Remove active class from all links and tabs
        //             links.forEach(link => link.classList.remove('active'));
        //             tabs.forEach(tab => tab.classList.remove('active'));

        //             // Add active class to the clicked link and corresponding tab
        //             this.classList.add('active');
        //             const tabId = this.getAttribute('data-tab');
        //             document.getElementById(tabId).classList.add('active');
        //         });
        //     });

        //     // "All Module On/Off" functionality
        //     allModuleToggle.addEventListener('change', function () {
        //         const isChecked = this.checked; // Check if the toggle is turned on
        //         moduleCheckboxes.forEach(checkbox => {
        //             checkbox.checked = isChecked; // Set all checkboxes to the same state as the toggle
        //         });
        //     });

        //     // Initialize "All Module On/Off" toggle state based on individual checkboxes
        //     const updateToggleState = () => {
        //         const allChecked = Array.from(moduleCheckboxes).every(checkbox => checkbox.checked);
        //         const noneChecked = Array.from(moduleCheckboxes).every(checkbox => !checkbox.checked);

        //         // Update the "All Module On/Off" toggle based on individual states
        //         allModuleToggle.indeterminate = !allChecked && !noneChecked; // Show indeterminate state if mixed
        //         allModuleToggle.checked = allChecked; // Mark checked if all are checked
        //     };

        //     // Listen to changes on individual checkboxes to update the toggle
        //     moduleCheckboxes.forEach(checkbox => {
        //         checkbox.addEventListener('change', updateToggleState);
        //     });

        //     // Initialize toggle state on page load
        //     updateToggleState();
        // });

        
        </script>
        <?php
    }

    /**
     * Handle module toggle via AJAX
     */
    public function handle_toggle_module() {
        // Verify nonce for security
        check_ajax_referer('eck_nonce_action', 'nonce');

        $module_key = isset($_POST['module']) ? sanitize_text_field($_POST['module']) : '';
        $state = isset($_POST['state']) ? filter_var($_POST['state'], FILTER_VALIDATE_BOOLEAN) : false;

        if ($module_key) {

            $settings = get_option('eck_plugin_settings', []);

            $settings['modules'][$module_key] = $state;

            update_option('eck_plugin_settings', $settings);

            wp_send_json_success(['message' => 'Module updated successfully']);
        } else {
            wp_send_json_error(['message' => 'Invalid module']);
        }

        wp_die();
    }
    /**
     * Handle saving settings via AJAX
     */
    public function handle_save_settings() {
        // Verify nonce for security
        check_ajax_referer('eck_nonce_action', 'nonce');

        $license_key = isset($_POST['license_key']) ? sanitize_text_field($_POST['license_key']) : '';
      //  $other_settings = isset($_POST['other_settings']) ? $_POST['other_settings'] : [];
        $other_settings = isset($_POST['other_settings']) ? array_map('sanitize_text_field', $_POST['other_settings']) : [];
        $settings = get_option('eck_plugin_settings', []);

        // Update license key and other settings
        $settings['license_key'] = $license_key;
        $settings['other'] = $other_settings;

        // Save updated settings to the database
        update_option('eck_plugin_settings', $settings);

        wp_send_json_success(['message' => 'Settings updated successfully']);
        wp_die();
    }

    public function get_active_modules() {
        $active_modules = get_option('eck_enabled_modules');

        if (is_array($active_modules)) {
            return $active_modules;
        }

        return [];
    }

    public function eck_module_include() {
     
        $modules = array_keys($this->fetch_chart_kit_modules());
        if (empty($modules) || !class_exists('\Elementor\Plugin')) {
            return;
        }
        $allActiveModules = $this->get_active_modules();
   
        foreach ($allActiveModules as $moduleName) {
            if (in_array($moduleName, $modules)) {
    
                $this->registerModule($this->convert_to_snake_case($moduleName));
             
            }
        }
    }

    public function fetch_chart_kit_modules(){
        $modules = [
            'LineChart' => 'Line Chart',
            'ColumnChart' => 'Column Chart',
            'AreaChart' => 'Area Chart',
            'PieChart' => 'Pie Chart',
            'BarChart' => 'Bar Chart',
            'DonutChart' => 'Donut Chart',
            'RadarChart' => 'Radar Chart',
            'FunnelChart' => 'Funnel Chart',
            'PolarAreaChart' => 'Polar Area Chart',
            'MixedChart' => 'Mixed Chart',
            'RadialBarChart' => 'Radial Bar Chart',
            'TreeMapChart' => 'Tree Map Chart',
            'HeatMapChart' => 'Heat Map Chart',
            'BoxPlotChart' => 'Box Plot Chart',
            'CandleStickChart' => 'Candle Stick Chart',
            'ScatterChart'  => 'Scatter Chart',
            'SlopeChart'    => 'Slope Chart',
        ];

        return $modules;
    }
    function convert_to_snake_case($module_name) {
        
        return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $module_name));
    }
    
    protected function registerModule($moduleName) {
        $moduleFile = ELEMENTOR_CHART_KIT_PLUGIN_DIR . '/widgets/'. $moduleName . '.php';
        
        if (is_readable($moduleFile)) {
            require_once $moduleFile;
        }
    }

}