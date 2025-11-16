<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;

class C5Tgk1PxI7_Mixed_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $DEFAULTLIST = [
        'x_axis_values' => '["Jan","Feb","Mar","April"]',
        'x_axis_tick_placement' => 'between',
        'item_label' => 'Mix Chart Item',
        'y_axis_values' => '{"Jan":140,"Feb":50,"Mar":155,"April":105}',
    ];


    // mixed
    private $child_defaults = [
        [
            'item_label' => 'Line',
            'y_axis_values' => '{"Jan":155,"Feb":180,"Mar":125,"April":150}',
            'item_chart_type' => "line",
            'item_design_color' => "#EDF000",
            'item_design_stroke_width' => "5",
            'google_sheet_y_axis_column_no' => "2",
            'csv_y_axis_column_name' => "USA",
            'csv_y_axis_column_no' => "2"
        ],
        [
            'item_label' => 'Column',
            'y_axis_values' => '{"Jan":155,"Feb":185,"Mar":120,"April":145}',
            'item_design_color' => "#2980b9",
            'item_chart_type' => "column",
            'google_sheet_y_axis_column_no' => "3",
            'csv_y_axis_column_name' => "Europe",
            'csv_y_axis_column_no' => "3"
        ],
        [
            'item_label' => 'Area',
            'y_axis_values' => '{"Jan":100,"Feb":120,"Mar":145,"April":100}',
            'item_chart_type' => "area",
            'item_design_color' => "#E02B20",
            'item_design_fill_type' => "gradient",
            'google_sheet_y_axis_column_no' => "4",
            'csv_y_axis_column_name' => "Asia",
            'csv_y_axis_column_no' => "4"
        ],

    ];




    public function get_name()
    {
        return  'c5tgk1pxi7_chart_mixed';
    }

    public function get_title()
    {
        return esc_html__('Mixed Chart', 'my-elementor-widget');
    }

    public function get_script_depends()
    {
        return [
            'c5tgk1pxi7_client_script',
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

        // ==============================================================================================
        // check line 56 at, divi-mixedChartChild
        // ==============================================================================================

        $exclude = [
           'item_design_stroke_color'
        ];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'line',
            'chart_individual'  => 'mixed'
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

            'chartIndividual' => "mixed",
            'chartGroup' => "column",
            'chartApex' => "line",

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
            'class_name' => 'l6NcX0Lc_mixed_chart_container',
            'xaxis_list' => $xaxis_list,
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);
  
    }

    protected function content_template() {
    }


}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_Mixed_Chart());




