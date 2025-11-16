<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;

class C5Tgk1PxI7_Area_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $DEFAULTLIST = [
        'title_text' => 'Monthly Sales Comparison',
        'x_axis_values' => '["Jan","Feb","Mar","April","May","June","July"]',
        'show_stroke' => 'yes',
        'chart_design_fill_gradient_type' => 'vertical',

        'item_label' => 'Area Item',
        'y_axis_values' => '{"Jan":24,"Feb":50,"Mar":60,"April":62,"May":25,"June":18,"July":16}',
        'item_design_fill_type' => 'gradient',
        'item_design_color' => '#e02b20',
        'item_design_stroke_color' => '#e02b20'
    ];

    private $child_defaults = [
        [
            'item_label' => 'USA',
            'y_axis_values' => '{"Jan":31,"Feb":40,"Mar":28,"April":51,"May":42,"June":70,"July":65}',
            'item_design_color' => "#0C71C3",
            'item_design_fill_type' => "gradient",
            'item_design_stroke_color' => "#0C71C3",
            'google_sheet_y_axis_column_no' => "2",
            'csv_y_axis_column_name' => "USA",
            'csv_y_axis_column_no' => "2"
        ],
        [
            'item_label' => 'Canada',
            'y_axis_values' => '{"Jan":11,"Feb":32,"Mar":45,"April":32,"May":34,"June":52,"July":41}',
            'item_design_color' => "#8300E9",
            'item_design_fill_type' => "gradient",
            'item_design_stroke_color' => "#8300E9",
            'google_sheet_y_axis_column_no' => "3",
            'csv_y_axis_column_name' => "Europe",
            'csv_y_axis_column_no' => "3"
        ]

    ];


    public function get_name()
    {
        return  'c5tgk1pxi7_chart_area';
    }

    public function get_title()
    {
        return esc_html__('Area Chart', 'my-elementor-widget');
    }

    public function get_script_depends()
    {
        return [
            'c5tgk1pxi7_client_script',
        ];
    }

    public function get_icon()
    {
        return 'fa fa-chart-area';
    }

    public function get_categories()
    {
        return ['C5Tgk1PxI7_Category_Charts'];
    }

    public function _register_controls()
    {

        $exclude = [
            'data_label_position_column', 'data_label_enable_total', 'stroke_width',
            'x_axis_step_size', 'x_axis_decimals_front', 'x_axis_crosshairs_show', 'x_axis_crosshairs_position_type', 'x_axis_crosshairs_stroke_color',
            'x_axis_crosshairs_stroke_width', 'x_axis_crosshairs_stroke_dash_array',
            'y_axis_tooltip_show', 'y_axis_tooltip_font_color', 'y_axis_tooltip_font_size', 'y_axis_tooltip_font_weight',
            'y_axis_crosshairs_show', 'y_axis_crosshairs_position_type', 'y_axis_crosshairs_stroke_color', 'y_axis_crosshairs_stroke_width',
            'y_axis_crosshairs_stroke_dash_array'
        ];

        $exclude = [];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'area',
            'chart_individual'  => 'area'
        ];


        // chart options
        $this->set_child_column_options($param, $this->child_defaults);
        $this->set_parent_chart_data_settings($param);
        $this->set_parent_chart_settings($param);
        $this->set_parent_chart_designs_options($param);
        $this->set_parent_toolbar_settings($param);
        $this->set_parent_title_options($param);
        $this->set_parent_datalable_options_ny($param);
        $this->set_parent_legend_options($param);
        $this->set_parent_stroke_options($param);
        $this->set_parent_x_axis_options($param);
        $this->set_parent_y_axis_options($param);
        $this->set_parent_dropshadow_options($param);
        $this->set_parent_nodata_settings($param);
        // Style Tab
        $this->style_tab();
    }

    private function style_tab() {}

    protected function render()
    {

        $props = $this->get_settings_for_display();
        $xaxis_list = $this->get_parent_chart_xaxis_value($props, $this->DEFAULTLIST);
        $series_list = $this->get_child_column_options($props, $this->DEFAULTLIST);

        $external_data = '[]';
        if ($props['chart_data_type'] === 'database') {
            $external_data = \C5Tgk1PxI7\Includes\Utils::process_db_data($props);
        }


        $option_settings = [

            'chartIndividual' => "area",
            'chartGroup' => "column",
            'chartApex' => "area",

            'dataSettings' => $this->get_parent_chart_data_settings($props, $this->DEFAULTLIST),
            'chart' => $this->get_parent_chart_options($props, $this->DEFAULTLIST),
            'title' => $this->get_parent_title_options($props, $this->DEFAULTLIST),
            'animation' => $this->get_parent_animation_options($props, $this->DEFAULTLIST),
            'stroke' => $this->get_parent_stroke_options($props, $this->DEFAULTLIST),
            'legend' => $this->get_parent_legend_options($props, $this->DEFAULTLIST),
            'dataLable' => $this->get_parent_datalable_options_ny($props, $this->DEFAULTLIST),
            'column' => $this->get_parent_column_options($props, $this->DEFAULTLIST),
            'x_axis' =>  $this->get_parent_xaxis_options($props, $this->DEFAULTLIST),
            'y_axis' =>  $this->get_parent_yaxis_options($props, $this->DEFAULTLIST),
            'dropShadow' => $this->get_parent_dropshadow_options($props, $this->DEFAULTLIST),
            'chartDesign' =>  $this->get_parent_chart_designs_options($props, $this->DEFAULTLIST),
            'toolbar' => $this->get_parent_toolbar_options($props, $this->DEFAULTLIST),
            'noData' => $this->get_parent_nodata_options($props)
        ];



        require_once(C5Tgk1PxI7_ROOTPATH."/includes/chart_html.php");

        \C5Tgk1PxI7\Includes\chart_column_html([
            'class_name' => 'l6NcX0Lc_area_chart_container',
            'xaxis_list' => $xaxis_list,
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);
  
    }

    protected function content_template() {
    }


}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_Area_Chart());




