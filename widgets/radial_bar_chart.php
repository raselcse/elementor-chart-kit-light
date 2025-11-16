<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;

class C5Tgk1PxI7_RadialBar_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $chart_type = 'pie';
    private $DEFAULTLIST = [
        'data_label_enable' => 'yes',
        'chart_height' => 'auto',
        'chart_width' => 55,
        'plot_option_label_enable' => 'yes',
        'plot_option_label_name_enable' => 'yes',
        'plot_option_label_value_enable' => 'yes',
        'data_settings_csv_y_axis_name' => 'Australia',
        'data_settings_csv_y_axis_no' => 5,
        'x_axis_item'           => 'Network',
        'y_axis_item'           => 55
    ];

    private $child_defaults = [
        [
            'x_axis_item' => "Battery",
            'y_axis_item' => "70", 
            'item_design_color' => "#e09900"
        ]
    ];



    public function get_name()
    {
        return  'c5tgk1pxi7_chart_radialbar';
    }

    public function get_title()
    {
        return esc_html__('Radial Bar Chart', 'my-elementor-widget');
    }

    public function get_script_depends()
    {
        return [
            'c5tgk1pxi7_client_script'
        ];
    }

    public function get_icon()
    {
        return '';
    }

    public function get_categories()
    {
        return ['C5Tgk1PxI7_Category_Charts'];
    }

    public function _register_controls()
    {

        $exclude = [
            'x_axis_values'
        ];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'pie',
            'chart_individual'  => 'radialBar'
        ];

        // chart options
        $this->set_child_pie_general_options($param, $this->child_defaults);
        $this->set_parent_chart_data_settings($param);
        $this->set_parent_chart_settings($param);
        $this->set_parent_toolbar_settings($param);
        $this->set_parent_title_options($param);  
        $this->set_parent_chart_designs_options($param);
        $this->set_parent_legend_options($param);
        $this->set_parent_radial_plot_options($param);
        $this->set_parent_dropshadow_options($param);
        $this->set_parent_nodata_settings($param);
        // Style Tab
        $this->style_tab();
    }

    private function style_tab() {}


    protected function render()
    {

        $props = $this->get_settings_for_display();

        $series_list = '[]';
        $external_data = '[]';

        if ($props['chart_data_type'] === 'custom') {
            $series_list = $this->get_child_pie_options($props, $this->DEFAULTLIST);
        } 
        else if ($props['chart_data_type'] === 'database') {
            $external_data = \C5Tgk1PxI7\Includes\Utils::process_db_data($props, 'pie');
        }

        $option_settings = [

            'chartIndividual' => "radialBar",
            'chartGroup' => "pie",
            'chartApex' => "radialBar",

            'dataSettings' => $this->get_parent_chart_data_settings($props, $this->DEFAULTLIST),
            'chart' => $this->get_parent_chart_options($props, $this->DEFAULTLIST),
            'title' => $this->get_parent_title_options($props, $this->DEFAULTLIST),
            'animation' => $this->get_parent_animation_options($props, $this->DEFAULTLIST),
            'stroke' => $this->get_parent_stroke_options($props, $this->DEFAULTLIST),
            'legend' => $this->get_parent_legend_options($props, $this->DEFAULTLIST),
            'dataLable' => $this->get_parent_datalable_options_ny($props, $this->DEFAULTLIST),
            'dropShadow' => $this->get_parent_dropshadow_options($props, $this->DEFAULTLIST),
            'chartDesign' =>  $this->get_parent_chart_designs_options($props, $this->DEFAULTLIST),
            'toolbar' => $this->get_parent_toolbar_options($props, $this->DEFAULTLIST),
            'noData' => $this->get_parent_nodata_options($props),
            'plotOption' => $this->get_parent_radial_plot_options($props),

        ];


        require_once(C5Tgk1PxI7_ROOTPATH."/includes/chart_html.php");

        \C5Tgk1PxI7\Includes\chart_pie_html([
            'class_name' => 'l6NcX0Lc_radialbar_chart_container',
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);

    }

    protected function content_template() {
    }


}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_RadialBar_Chart());
