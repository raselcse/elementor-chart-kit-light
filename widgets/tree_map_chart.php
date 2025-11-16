<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;

class C5Tgk1PxI7_Treemap_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $DEFAULTLIST = [
        'x_axis_values' => '["Brazil","Argentina","France","Germany","Spain"]',
        'data_label_enable' => 'yes',
        'legend_offset_y' => 12,
        'y_axis_values' => '{"Brazil":4,"Argentina":1,"France":2,"Germany":1,"Spain":3}',
        'item_design_color' => '#e02b20',
        'item_label' => 'Treemap Item'
    ];

    private $child_defaults = [
        [
            'item_label' => 'Fifa Men WC',
            'y_axis_values' => '{"Brazil":5,"Argentina":3,"France":2,"Germany":4,"Spain":1}',
            'item_design_color' => "#0c71c3",
            'google_sheet_y_axis_column_no' => "2",
            'csv_y_axis_column_name' => "USA",
            'csv_y_axis_column_no' => "2"
        ],

    ];


    public function get_name()
    {
        return  'c5tgk1pxi7_chart_treemap';
    }

    public function get_title()
    {
        return esc_html__('Treemap Chart', 'my-elementor-widget');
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

        $exclude = [
            'data_label_within_xy', 'data_label_position_column', 'data_label_background_enable', 'data_label_background_font_color',
            'data_label_background_border_color', 'data_label_background_padding', 'data_label_background_border_radius',
            'data_label_background_border_width', 'data_label_background_opacity',
            'plot_option_radius'
        ];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'treemap',
            'chart_individual'  => 'treemap'
        ];

        // chart options
        $this->set_child_column_options($param, $this->child_defaults);
        $this->set_parent_chart_data_settings($param, 'treemap');
        $this->set_parent_chart_settings($param);
        $this->set_parent_color_scale_range($param);
        $this->set_parent_toolbar_settings($param);
        $this->set_parent_title_options($param);
        $this->set_parent_datalable_options_ny($param);
        $this->set_parent_legend_options($param);
        $this->set_parent_stroke_options($param);
        $this->set_parent_heatmap_plot_options($param);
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

            'chartIndividual' => "treemap",
            'chartGroup' => "treemap",
            'chartApex' => "treemap",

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
            'toolbar' => $this->get_parent_toolbar_options($props, $this->DEFAULTLIST),
            'noData' => $this->get_parent_nodata_options($props),
            'theme' => $this->get_parent_theme_options($props, $this->DEFAULTLIST),
            'plotOption' => $this->get_parent_heatmap_plot_options($props, $this->DEFAULTLIST),
            'color_scale_range' => $this->get_parent_color_scale_range($props, $this->DEFAULTLIST),

        ];


        require_once(C5Tgk1PxI7_ROOTPATH."/includes/chart_html.php");

        \C5Tgk1PxI7\Includes\chart_column_html([
            'class_name' => 'l6NcX0Lc_treemap_chart_container',
            'xaxis_list' => $xaxis_list,
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);
  
    }

    protected function content_template() {
    }


}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_Treemap_Chart());




