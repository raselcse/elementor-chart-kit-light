<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;

class C5Tgk1PxI7_Scatter_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $DEFAULTLIST = [
        'marker_enabled' => 'yes',
        'x_axis_values' => '["11","12","13","14","15","16","17","18","19","20"]',
        'item_label' => 'Scatter Item',
        'y_axis_values' => '{"12":269,"13":372,"15":198,"17":310,"19":240,"20":413}'
    ];


    private $child_defaults = [
        [
            'item_label' => 'Summer',
            'y_axis_values' => '{"11":215,"12":325,"13":185,"14":332,"16":232,"17":412,"18":266,"20":500}',
            'item_design_color' => "#e02b20",
            'google_sheet_y_axis_column_no' => "2",
            'csv_y_axis_column_name' => "USA",
            'csv_y_axis_column_no' => "2",
            'item_design_marker_size' => 2
        ],
        [
            'item_label' => 'Winter',
            'y_axis_values' => '{"12":247,"14":420,"15":280,"16":377,"18":333,"19":367}',
            'item_design_color' => "#0c71c3",
            'google_sheet_y_axis_column_no' => "3",
            'csv_y_axis_column_name' => "Europe",
            'csv_y_axis_column_no' => "3",
            'item_design_marker_size' => 2
        ]
    ];


    public function get_name()
    {
        return  'c5tgk1pxi7_chart_scatter';
    }

    public function get_title()
    {
        return esc_html__('Scatter Chart', 'my-elementor-widget');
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

        $exclude = [];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'column',
            'chart_individual'  => 'scatter'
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

            'chartIndividual' => "scatter",
            'chartGroup' => "column",
            'chartApex' => "scatter",

            'dataSettings' => $this->get_parent_chart_data_settings($props, $this->DEFAULTLIST),
            'chart' => $this->get_parent_chart_options($props, $this->DEFAULTLIST),
            'title' => $this->get_parent_title_options($props, $this->DEFAULTLIST),
            'animation' => $this->get_parent_animation_options($props, $this->DEFAULTLIST),
            'stroke' => $this->get_parent_stroke_options($props, $this->DEFAULTLIST),
            'legend' => $this->get_parent_legend_options($props, $this->DEFAULTLIST),
            'dataLable' => $this->get_parent_datalable_options_ny($props, $this->DEFAULTLIST),
            // 'column' => $this->get_parent_column_options($props, $this->DEFAULTLIST),
            'x_axis' =>  $this->get_parent_xaxis_options($props, $this->DEFAULTLIST),
            'y_axis' =>  $this->get_parent_yaxis_options($props, $this->DEFAULTLIST),
            'dropShadow' => $this->get_parent_dropshadow_options($props, $this->DEFAULTLIST),
            'chartDesign' =>  $this->get_parent_chart_designs_options($props, $this->DEFAULTLIST),
            'toolbar' => $this->get_parent_toolbar_options($props, $this->DEFAULTLIST),
            'noData' => $this->get_parent_nodata_options($props),
            'marker' =>  $this->get_parent_marker_options_ny($props, $this->DEFAULTLIST),
        ];


        require_once(C5Tgk1PxI7_ROOTPATH."/includes/chart_html.php");

        \C5Tgk1PxI7\Includes\chart_column_html([
            'class_name' => 'l6NcX0Lc_scatter_chart_container',
            'xaxis_list' => $xaxis_list,
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);
  
    }

    protected function content_template() {
    }


}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_Scatter_Chart());




