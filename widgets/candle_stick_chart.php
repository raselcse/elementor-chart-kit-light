<?php

namespace C5Tgk1PxI7\Widgets;


use Elementor\Widget_Base;
use Elementor\Plugin;
use Elementor\Controls_Manager;

class C5Tgk1PxI7_CandleStick_Chart extends Widget_Base
{

    use \C5Tgk1PxI7\Includes\Module_Set_Fields;
    use \C5Tgk1PxI7\Includes\Module_Get_Fields;

    private $chart_type = 'pie';
    private $DEFAULTLIST = [
        'title_text' => 'Smartphone Market Share',
        'show_stroke' => 'yes',
        'x_axis_item' => '2024-01-01 12:00'
    ];

    private $child_defaults = [
        [
            'x_axis_item' => '2024-09-01 00:00',
            'y_axis_item_1' => '29',
            'y_axis_item_2' => '50',
            'y_axis_item_3' => '23',
            'y_axis_item_4' => '33'
        ],
        [
            'x_axis_item' => '2024-09-02 00:00',
            'y_axis_item_1' => '30',
            'y_axis_item_2' => '48',
            'y_axis_item_3' => '23',
            'y_axis_item_4' => '35'
        ],
        [
            'x_axis_item' => '2024-09-03 00:00',
            'y_axis_item_1' => '35',
            'y_axis_item_2' => '51',
            'y_axis_item_3' => '29',
            'y_axis_item_4' => '38'
        ],
        [
            'x_axis_item' => '2024-09-04 00:00',
            'y_axis_item_1' => '38',
            'y_axis_item_2' => '40',
            'y_axis_item_3' => '20',
            'y_axis_item_4' => '24'
        ],
        [
            'x_axis_item' => '2024-09-05 00:00',
            'y_axis_item_1' => '24',
            'y_axis_item_2' => '36',
            'y_axis_item_3' => '21',
            'y_axis_item_4' => '23'
        ],
        [
            'x_axis_item' => '2024-09-06 00:00',
            'y_axis_item_1' => '24',
            'y_axis_item_2' => '32',
            'y_axis_item_3' => '17',
            'y_axis_item_4' => '26'
        ],
        [
            'x_axis_item' => '2024-09-07 00:00',
            'y_axis_item_1' => '27',
            'y_axis_item_2' => '28',
            'y_axis_item_3' => '50',
            'y_axis_item_4' => '23'
        ],
        [
            'x_axis_item' => '2024-09-08 00:30',
            'y_axis_item_1' => '55',
            'y_axis_item_2' => '58',
            'y_axis_item_3' => '38',
            'y_axis_item_4' => '34'
        ],
        [
            'x_axis_item' => '2024-09-09 00:00',
            'y_axis_item_1' => '28',
            'y_axis_item_2' => '30',
            'y_axis_item_3' => '20',
            'y_axis_item_4' => '27'
        ],
        [
            'x_axis_item' => '2024-09-10 00:00',
            'y_axis_item_1' => '48',
            'y_axis_item_2' => '58',
            'y_axis_item_3' => '48',
            'y_axis_item_4' => '52'
        ]
    ];


    public function get_name()
    {
        return  'c5tgk1pxi7_chart_candlestick';
    }

    public function get_title()
    {
        return esc_html__('Candlestick Chart', 'my-elementor-widget');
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
            'y_axis_item',
            'x_axis_values',
            'data_label_within_xy',
            'data_label_position',
            'data_label_position_column',
            'data_label_padding',
            'use_data_label_drop_shadow',
            'data_label_offset_x',
            'data_label_offset_y',
            'data_label_prefix',
            'data_label_postfix'
        ];

        $param = [
            'default_arr'       => $this->DEFAULTLIST,
            'exclude'           => $exclude,
            'chart_type'        => 'pie',
            'chart_individual'  => 'candlestick'
        ];

        // boxplot childs
        $child_data_items = [];

        $y_data_list = array(
            array(
                'title' => 'Open Value',
                'value' => 6629
            ),
            array(
                'title' => 'High Value',
                'value' => 6650
            ),
            array(
                'title' => 'Low Value',
                'value' => 6623
            ),
            array(
                'title' => 'Close Value',
                'value' => 6633
            )
        );

        foreach ($y_data_list as $key => $value) {

            $y_axis_idx = $key + 1;

            $child_data_items['y_axis_item_' . $y_axis_idx] = [
                'type' => 'general',
                'data' => [
                    'label' => esc_html__($value['title'], 'c5tgk1pxi7'),
                    'type' => Controls_Manager::TEXT,
                    'default' => $value['value']
                ],
            ];
        }

        // chart options
        $this->set_child_pie_general_options(array_merge($param, ['include' => $child_data_items]), $this->child_defaults);
        $this->set_parent_chart_data_settings($param);
        $this->set_parent_chart_settings($param);
        $this->register_ctrls();
        $this->set_parent_toolbar_settings($param);
         $this->set_parent_datalable_options_ny($param);
        $this->set_parent_title_options($param);
        $this->set_parent_chart_designs_options($param);
        $this->set_parent_legend_options($param);
        $this->set_parent_stroke_options($param);
        $this->set_parent_x_axis_options($param);
        $this->set_parent_y_axis_options($param);
        $this->set_parent_dropshadow_options($param);
        $this->set_parent_nodata_settings($param);


        // Style Tab
        $this->style_tab();
    }

    public function register_ctrls()
    {

        $this->start_controls_section(
            'chart_design',
            [
                'label' => __('Chart Design', 'my-elementor-widget'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Upper Color
        $this->add_control(
            'chart_design_plot_option_color_upper',
            [
                'label' => esc_html__('Upper Color', 'c5tgk1pxi7'),
                'type' => Controls_Manager::COLOR,
                'description' => esc_html__('Here you can define a custom color for your Line.', 'c5tgk1pxi7'),
            ]
        );

        // Lower Color
        $this->add_control(
            'chart_design_plot_option_color_lower',
            [
                'label' => esc_html__('Lower Color', 'c5tgk1pxi7'),
                'type' => Controls_Manager::COLOR,
                'description' => esc_html__('Here you can define a custom color for your Line.', 'c5tgk1pxi7'),
            ]
        );

        // Enable Theme
        $this->add_control(
            'chart_design_theme_enable',
            [
                'label' => esc_html__('Enable Theme', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                'default' => '',
            ]
        );

        // Theme Mode
        $this->add_control(
            'chart_design_theme_mode',
            [
                'label' => esc_html__('Theme Mode', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SELECT,
                'default' => 'light',
                'options' => [
                    'light' => esc_html__('Light', 'c5tgk1pxi7'),
                    'dark' => esc_html__('Dark', 'c5tgk1pxi7'),
                ],
                'condition' => [
                    'chart_design_theme_enable' => 'yes'
                ],
            ]
        );

        // Chart Fill Type
        $this->add_control(
            'chart_design_fill_type',
            [
                'label' => esc_html__('Chart Fill Type', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => esc_html__('Solid Color', 'c5tgk1pxi7'),
                    'pattern' => esc_html__('Pattern', 'c5tgk1pxi7'),
                    'image' => esc_html__('Image', 'c5tgk1pxi7'),
                ],
            ]
        );

        // Chart Pattern
        $this->add_control(
            'chart_design_pattern',
            [
                'label' => esc_html__('Item Pattern', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SELECT,
                'default' => 'verticalLines',
                'options' => [
                    'verticalLines' => esc_html__('Vertical Lines', 'c5tgk1pxi7'),
                    'horizontalLines' => esc_html__('Horizontal Lines', 'c5tgk1pxi7'),
                    'slantedLines' => esc_html__('Slanted Lines', 'c5tgk1pxi7'),
                    'squares' => esc_html__('Squares', 'c5tgk1pxi7'),
                    'circles' => esc_html__('Circles', 'c5tgk1pxi7'),
                ],
                'condition' => [
                    'chart_design_fill_type'   => 'pattern'
                ],
            ]
        );

        // Item Background Image
        $this->add_control(
            'chart_design_image',
            [
                'label' => esc_html__('Item Background Image', 'c5tgk1pxi7'),
                'type' => Controls_Manager::MEDIA,
                'description' => esc_html__('Here you can define a custom image for your Line.', 'c5tgk1pxi7'),
                'condition' => [
                    'chart_design_fill_type'   => 'image'
                ],
            ]
        );

        // Image Width
        $this->add_control(
            'chart_design_fill_img_width',
            [
                'label' => esc_html__('Image Width', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 500,
                        'step' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'condition' => [
                    'chart_design_fill_type'   => 'image'
                ],
            ]
        );

        // Image Height
        $this->add_control(
            'chart_design_fill_img_height',
            [
                'label' => esc_html__('Image Height', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 500,
                        'step' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'condition' => [
                    'chart_design_fill_type'   => 'image'
                ],
            ]
        );


        $this->add_control(
            'chart_design_fill_opacity',
            [
                'label' => __('Item Opacity', 'c5tgk1pxi7'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 1,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
            ]
        );


        $this->end_controls_section();
    }

    private function style_tab() {}


    protected function render()
    {

        $props = $this->get_settings_for_display();

        $series_list = '[]';
        $external_data = '[]';

        if ($props['chart_data_type'] === 'custom') {
            $series_list = $this->get_child_pie_options($props, $this->DEFAULTLIST, 'candlestick');
        }
        // else if ($props['chart_data_type'] === 'database') {
        //     $external_data = \C5Tgk1PxI7\Includes\Utils::process_db_data($props, 'pie');
        // }


        $chart_designs = array(
            'chart_design_plot_option_color_upper' => \C5Tgk1PxI7\Includes\Utils::get_txt_input($props, 'chart_design_plot_option_color_upper'),
            'chart_design_plot_option_color_lower' => \C5Tgk1PxI7\Includes\Utils::get_txt_input($props, 'chart_design_plot_option_color_lower'),
            'chart_design_plot_wick_color_enable'     => \C5Tgk1PxI7\Includes\Utils::get_bol_input($props, 'chart_design_plot_wick_color_enable'),
            'chart_design_theme_enable'     => \C5Tgk1PxI7\Includes\Utils::get_bol_input($props, 'chart_design_theme_enable'),
            'chart_design_theme_mode'          => \C5Tgk1PxI7\Includes\Utils::get_txt_input($props, 'chart_design_theme_mode', 'light'),
            'chart_design_fill_type' => \C5Tgk1PxI7\Includes\Utils::get_txt_input($props, 'chart_design_fill_type', 'solid'),
            'chart_design_pattern' => \C5Tgk1PxI7\Includes\Utils::get_txt_input($props, 'chart_design_pattern', 'verticalLines'),
            'chart_design_image' => \C5Tgk1PxI7\Includes\Utils::get_media_input($props, 'chart_design_image'),
            'chart_design_fill_img_width' => \C5Tgk1PxI7\Includes\Utils::get_range_input($props, 'chart_design_fill_img_width', 30),
            'chart_design_fill_img_height' => \C5Tgk1PxI7\Includes\Utils::get_range_input($props, 'chart_design_fill_img_height', 30),
            'chart_design_fill_opacity' =>  \C5Tgk1PxI7\Includes\Utils::get_range_input($props, 'chart_design_fill_opacity', 1)
        );

        $option_settings = [

            'chartIndividual' => "candlestick",
            'chartGroup' => "pie",
            'chartApex' => "candlestick",

            'dataSettings' => $this->get_parent_chart_data_settings($props, $this->DEFAULTLIST),
            'chart' => $this->get_parent_chart_options($props, $this->DEFAULTLIST),
            'title' => $this->get_parent_title_options($props, $this->DEFAULTLIST),
            'animation' => $this->get_parent_animation_options($props, $this->DEFAULTLIST),
            'stroke' => $this->get_parent_stroke_options($props, $this->DEFAULTLIST),
            'legend' => $this->get_parent_legend_options($props, $this->DEFAULTLIST),
            'dataLable' => $this->get_parent_datalable_options_ny($props, $this->DEFAULTLIST),
            'dropShadow' => $this->get_parent_dropshadow_options($props, $this->DEFAULTLIST),
            'chartDesign' => $chart_designs,
            'toolbar' => $this->get_parent_toolbar_options($props, $this->DEFAULTLIST),
            'plotOption' => $this->get_parent_pie_plot_options($props, $this->DEFAULTLIST),
            'noData' => $this->get_parent_nodata_options($props),
            'x_axis' =>  $this->get_parent_xaxis_options($props, $this->DEFAULTLIST),
            'y_axis' =>  $this->get_parent_yaxis_options($props, $this->DEFAULTLIST),

        ];


        require_once(C5Tgk1PxI7_ROOTPATH . "/includes/chart_html.php");

        \C5Tgk1PxI7\Includes\chart_pie_html([
            'class_name' => 'l6NcX0Lc_candlestick_chart_container',
            'option_settings' => $option_settings,
            'series_list' => $series_list,
            'external_data' => $external_data
        ]);
    }

    protected function content_template() {}
}


Plugin::instance()->widgets_manager->register_widget_type(new C5Tgk1PxI7_CandleStick_Chart());
