<?php

/*
Plugin Name: Elementor Chart Kit Light
Description: Elmentor Chart Kit Light Easily add customizable charts to Elementor websites, featuring various chart types (Line, Geo, Bar, Area, Pie, Donut, Funnel etc) and Elementor Builder integration.
Version:     1.0.0
Author:      WPHOOP
Author URI:  wphoop.com
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: elementor-chart-kit
Domain Path: /languages

Elementor Chart Kit Light is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
any later version.

Elementor Chart Kit Light is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with Elementor Chart Kit Light. If not, see https://www.gnu.org/licenses/gpl-2.0.html.
*/

// prefix: C5Tgk1PxI7_  c5tgk1pxi7

if (!defined('ABSPATH')) {
	exit;
}
if(!defined('ELEMENTOR_CHART_KIT_PLUGIN_VERSION')) {
	define('ELEMENTOR_CHART_KIT_PLUGIN_VERSION','1.0.0');
}
if (!defined('ELEMENTOR_CHART_KIT_PLUGIN_BASENAME')) {
	define('ELEMENTOR_CHART_KIT_PLUGIN_BASENAME', plugin_basename(__FILE__));
}
if (!defined('ELEMENTOR_CHART_KIT_PLUGIN_DIR')) {
	define('ELEMENTOR_CHART_KIT_PLUGIN_DIR', __DIR__);
}
if (!defined('ELEMENTOR_CHART_KIT_PLUGIN_FILE_PATH')) {
	define('ELEMENTOR_CHART_KIT_PLUGIN_FILE_PATH', __FILE__);
}


if (!defined('ELEMENTOR_CHART_KIT_ADMIN_DIR')) {
	define('ELEMENTOR_CHART_KIT_ADMIN_DIR', trailingslashit(plugin_dir_url(__FILE__)) . 'admin/');
}
if (!defined('ELEMENTOR_CHART_KIT_ADMIN_DIR_PATH')) {
	define('ELEMENTOR_CHART_KIT_ADMIN_DIR_PATH', plugin_dir_path(__FILE__) . 'admin/');
}


// defile global variable
if (!defined('ELEMENTOR_CHART_KIT_ROOT_URL')) {
	define('ELEMENTOR_CHART_KIT_ROOT_URL', plugin_dir_url(__FILE__));
}

add_action('activate_plugin', 'wphoop_prevent_free_plugin_activation');

function wphoop_prevent_free_plugin_activation($plugin) {
    // Define the basename of the Pro plugin
    $pro_plugin_basename = 'elementor-chart-kit/elementor-chart-kit.php';

    // Check if the current plugin being activated is the Free plugin
    if ($plugin === plugin_basename(__FILE__)) {
        // If the Pro plugin is active, prevent activation of the Free plugin
        if (is_plugin_active($pro_plugin_basename)) {
            deactivate_plugins(plugin_basename(__FILE__));
            wp_die(
                __('The free version cannot be activated while the Pro version is active.', 'text-domain'),
                __('Plugin Activation Error', 'text-domain'),
                array('back_link' => true)
            );
        }
    }
}


// Autoload classes (optional if using composer, otherwise require manually)

if(file_exists( plugin_dir_path(__FILE__) . 'admin/license/eck_license.php')) {
    require_once ( plugin_dir_path(__FILE__) . 'admin/license/eck_license.php');
} 

require_once plugin_dir_path(__FILE__) . 'admin/Dashboard.php';

// Initialize the dashboard class
add_action('plugins_loaded', function() {
    $dashboard = new \Admin\ECK_Light_Dashboard();
    $dashboard->init();
});

define('C5Tgk1PxI7_ROOTPATH', plugin_dir_path(__FILE__));
define('C5Tgk1PxI7_ROOTURL', plugin_dir_url(__FILE__));
// define('C5Tgk1PxI7_FILE', __FILE__);


// includes
require_once(C5Tgk1PxI7_ROOTPATH."includes/utils.php");
require_once(C5Tgk1PxI7_ROOTPATH."includes/module_set_fields.php");
require_once(C5Tgk1PxI7_ROOTPATH."includes/module_get_fields.php");
// require_once(C5Tgk1PxI7_ROOTPATH."includes/chart_childs.php");

// loader
require_once(C5Tgk1PxI7_ROOTPATH."plugin_loader.php");

add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'add_get_pro_link');

function add_get_pro_link($links) {
    $pro_link = '<a href="https://wphoop.com/plugins/elementor-chart/" target="_blank" style="color: #0073aa; font-weight: bold;">Get Pro</a>';
    array_push($links, $pro_link);
    return $links;
}
