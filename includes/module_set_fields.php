<?php

namespace C5Tgk1PxI7\Includes;

use Elementor\Controls_Manager;


if (!trait_exists('Module_Set_Fields')):

    trait  Module_Set_Fields
    {

        public function set_parent_chart_data_settings($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];

            // var_dump($chart_individual);


            $db_tables = Utils::get_db_tables();

            $db_table_options = [
                '' => 'Select Table'
            ];

            foreach ($db_tables as $db_table) {
                $db_table_options[$db_table] = $db_table;
            }


            // control fields
            $this->start_controls_section(
                'data_settings',
                [
                    'label' => __('Data Settings', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            if (in_array($chart_individual, ['candlestick', 'boxPlot'])) {
                $this->add_control('chart_data_type', [
                    'label' => 'Chart Data Source',
                    'type' => Controls_Manager::SELECT,
                    'default' => 'custom',
                    'options' => [
                        'custom'          => esc_html__('Custom', 'c5tgk1pxi7'),
                    ],
                ]);
            }
            else {
                $this->add_control('chart_data_type', [
                    'label' => 'Chart Data Source',
                    'type' => Controls_Manager::SELECT,
                    'default' => 'custom',
                    'options' => [
                        'custom'          => esc_html__('Custom', 'c5tgk1pxi7'),
                        'csv'             => esc_html__('CSV Upload', 'c5tgk1pxi7'),
                        'database'        => esc_html__('Database', 'c5tgk1pxi7'),
                        'google_sheet'    => esc_html__('Google Sheet', 'c5tgk1pxi7'),
                        'rest_api'        => esc_html__('Rest API', 'c5tgk1pxi7'),
                    ],
                ]);
            }

            // if (in_array($chart_individual, ['line', 'pie'])) {

            //     $this->add_control('chart_data_type', [
            //         'label' => 'Chart Data Source',
            //         'type' => Controls_Manager::SELECT,
            //         'default' => 'custom',
            //         'options' => [
            //             'custom'          => esc_html__('Custom', 'c5tgk1pxi7'),
            //             'csv'             => esc_html__('CSV Upload', 'c5tgk1pxi7'),
            //             'database'        => esc_html__('Database', 'c5tgk1pxi7'),
            //             'google_sheet'    => esc_html__('Google Sheet', 'c5tgk1pxi7'),
            //             'rest_api'        => esc_html__('Rest API', 'c5tgk1pxi7'),
            //         ],
            //     ]);

            // }
            // else {
            //     $this->add_control('chart_data_type', [
            //         'label' => 'Chart Data Source',
            //         'type' => Controls_Manager::SELECT,
            //         'default' => 'custom',
            //         'options' => [
            //             'custom' => esc_html__('Custom', 'c5tgk1pxi7'),
            //         ],
            //     ]);
            // }

            // custom
            if ($chart_type !== 'pie') {

                $this->add_control('x_axis_values', [
                    'label' => 'X Axis Values',
                    // 'type' => Controls_Manager::TEXT,
                    'type' => 'c5tgk1pxi7_x_axis',
                    'default' => Utils::get_module_field($default_arr, 'x_axis_values', '["Jan","Feb","Mar"]'),
                    'condition' => [
                        'chart_data_type' => 'custom',
                    ],
                ]);
            }

            // google sheet
            if(in_array($chart_individual, ['line', 'pie'])){

                $this->add_control('google_sheet_id', [
                    'label'       => 'Google Sheet URL (Public)',
                    'type'        => Controls_Manager::TEXT,
                    'default'     => 'https://docs.google.com/spreadsheets/d/1nVUrAPJ7oPmQMAq1QDvpTbDcQrgSdqaR2gQv-2RWnac/edit?gid=0',
                    'condition'   => [
                        'chart_data_type' => 'google_sheet',
                    ],
                ]);
    
                $this->add_control('google_sheet_x_axis_column_no', [
                    'label'       => 'Column Number (X Axis)',
                    'type'        => Controls_Manager::TEXT,
                    'default'     => 1,
                    'condition'   => [
                        'chart_data_type' => 'google_sheet',
                    ],
                ]);

                if ($chart_type === 'pie') {
    
                    $this->add_control('google_sheet_y_axis_column_no', [
                        'label'       => 'Column Number (Y Axis)',
                        'type'        => Controls_Manager::TEXT,
                        'default'     => 4,
                        'condition'   => [
                            'chart_data_type' => 'google_sheet',
                        ],
                    ]);
                }

            }


            // csv
            if(in_array($chart_individual, ['line', 'pie'])){

                $this->add_control(
                    'data_settings_csv_url',
                    [
                        'label' => esc_html__('CSV Upload', 'text-domain'),
                        'type' => Controls_Manager::MEDIA,
                        'media_types' => ['application/csv'],
                        'description' => esc_html__('Only CSV file will support'),
                        // 'default' => Utils::get_module_field($default_arr, 'data_settings_csv_url', ''),
                        'condition' => [
                            'chart_data_type' => 'csv',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_csv_separator',
                    [
                        'label' => esc_html__('Separator On CSV', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'data_settings_csv_separator', ','),
                        'condition' => [
                            'chart_data_type' => 'csv',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_csv_disable_header',
                    [
                        'label' => esc_html__('Use Column Number (X, Y Values)', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose zoom show or not show.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'data_settings_csv_disable_header', ''),
                        'condition' => [
                            'chart_data_type' => 'csv',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_csv_x_axis_name',
                    [
                        'label' => esc_html__('Column Title (X Axis Values)', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'description' => esc_html__('Define your data categories separated by commas, e.g., 1991, 1992, 1993.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'data_settings_csv_x_axis_name', 'Brand'),
                        'condition' => [
                            'chart_data_type' => 'csv',
                            'data_settings_csv_disable_header!' => 'yes',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_csv_x_axis_no',
                    [
                        'label' => esc_html__('Column Number (X Axis Values)', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'description' => esc_html__('Define your data categories separated by commas, e.g., 1991, 1992, 1993.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'data_settings_csv_x_axis_no', 1),
                        'condition' => [
                            'chart_data_type' => 'csv',
                            'data_settings_csv_disable_header' => 'yes',
                        ],
                    ]
                );

                if ($chart_type === 'pie') {
    
                    $this->add_control(
                        'data_settings_csv_y_axis_name',
                        [
                            'label' => esc_html__('Column Title (Y Axis Values)', 'text-domain'),
                            'type' => Controls_Manager::TEXT,
                            'description' => esc_html__('Define your data categories separated by commas. Ex. 1991,1992,1993 etc.', 'text-domain'),
                            'default' => Utils::get_module_field($default_arr, 'data_settings_csv_y_axis_name', 'Asia'),
                            'condition' => [
                                'chart_data_type' => 'csv',
                                'data_settings_csv_disable_header!' => 'yes',
                            ],
                        ]
                    );
        
                    $this->add_control(
                        'data_settings_csv_y_axis_no',
                        [
                            'label' => esc_html__('Column Number (Y Axis Values)', 'text-domain'),
                            'type' => Controls_Manager::TEXT,
                            'description' => esc_html__('Define your data categories separated by commas. Ex. 1991,1992,1993 etc.', 'text-domain'),
                            'default' => Utils::get_module_field($default_arr, 'data_settings_csv_y_axis_no', 4),
                            'condition' => [
                                'chart_data_type' => 'csv',
                                'data_settings_csv_disable_header' => 'yes',
                            ],
                        ]
                    );
    
                }

            }


            // rest api
            if(in_array($chart_individual, ['line', 'pie'])){

                $this->add_control(
                    'rest_api_url',
                    [
                        'label' => esc_html__('Rest API URL (Public)', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_url', 'https://fakestoreapi.com/products'),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_nested_property_enable',
                    [
                        'label' => esc_html__('Enable Nested Property', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose zoom show or not show.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'rest_api_nested_property_enable', ''),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_nested_property_separator',
                    [
                        'label' => esc_html__('Separator Of Nested Property', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_nested_property_separator', '.'),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                            'rest_api_nested_property_enable' => 'yes',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_data_is_on_property',
                    [
                        'label' => esc_html__('Data Source On A Property', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose zoom show or not show.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'rest_api_data_is_on_property', ''),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_data_property_name',
                    [
                        'label' => esc_html__('Data Source Property Name', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_data_property_name', 'data'),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                            'rest_api_data_is_on_property' => 'yes',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_x_axis_property',
                    [
                        'label' => esc_html__('Property Name (X Axis)', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_x_axis_property', 'id'),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                        ],
                    ]
                );
    
                $this->add_control(
                    'rest_api_y_axis_property',
                    [
                        'label' => esc_html__('Property Name (Y Axis)', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_y_axis_property', 'price'),
                        'condition' => [
                            'chart_data_type' => 'rest_api',
                        ],
                    ]
                );
            }
            


            // database
            if(in_array($chart_individual, ['line', 'pie'])){

                $this->add_control(
                    'data_settings_db_table',
                    [
                        'label' => esc_html__('Database Table', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_select_db_table',
                        // 'options' => $db_table_options,
                        'condition' => [
                            'chart_data_type' => 'database',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_db_x_axis_column',
                    [
                        'label' => esc_html__('Column Name (X Axis)', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_select_db_clm',
                        'default' => Utils::get_module_field($default_arr, 'data_settings_db_x_axis_column', '{}'),
                        'condition' => [
                            'chart_data_type' => 'database',
                            // Uncomment and adjust the following line if you need to conditionally hide when 'data_settings_db_table' is empty
                            // 'data_settings_db_table!' => '',
                        ],
                    ]
                );
    
                if ($chart_type === 'pie') {
                    $this->add_control(
                        'data_settings_db_y_axis_column',
                        [
                            'label' => esc_html__('Column Name (Y Axis)', 'c5tgk1pxi7'),
                            'type' => 'c5tgk1pxi7_select_db_clm',
                            'default' => Utils::get_module_field($default_arr, 'data_settings_db_y_axis_column', '{}'),
                            'condition' => [
                                'chart_data_type' => 'database',
                            ],
                        ]
                    );
                }
    
                $this->add_control(
                    'data_settings_db_sort_column',
                    [
                        'label' => esc_html__('Sort By', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_select_db_clm',
                        'default' => Utils::get_module_field($default_arr, 'data_settings_db_sort_column', '{}'),
                        'description' => esc_html__('Make sure selected column has index, Otherwise it will impact on query performance', 'c5tgk1pxi7'),
                        'condition' => [
                            'chart_data_type' => 'database',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_db_sort_order',
                    [
                        'label' => esc_html__('Sort Order', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SELECT,
                        'options' => [
                            'asc' => esc_html__('ASC', 'c5tgk1pxi7'),
                            'desc' => esc_html__('DESC', 'c5tgk1pxi7'),
                        ],
                        'default' => Utils::get_module_field($default_arr, 'data_settings_db_sort_order', 'asc'),
                        'condition' => [
                            'chart_data_type' => 'database',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_db_row_limitless_enable',
                    [
                        'label' => esc_html__('Query Full Table', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'return_value' => 'on',
                        'default' => Utils::get_module_field($default_arr, 'data_settings_db_row_limitless_enable', ''),
                        'condition' => [
                            'chart_data_type' => 'database',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_db_row_limit',
                    [
                        'label' => esc_html__('Total Rows To Query', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_settings_db_row_limit', 100),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 10000,
                                'step' => 10,
                            ],
                        ],
                        'condition' => [
                            'chart_data_type' => 'database',
                            'data_settings_db_row_limitless_enable!' => 'yes',
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_db_row_offset',
                    [
                        'label' => esc_html__('Total Rows To Skip', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_settings_db_row_offset', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 10000,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'chart_data_type' => 'database',
                            'data_settings_db_row_limitless_enable!' => 'yes',
                        ],
                    ]
                );
            }

            // pro version
            if(!in_array($chart_individual, ['line', 'pie'])){
                $this->add_control(
                    'get_pro',
                    [
                        'type' => Controls_Manager::RAW_HTML,
                        'condition' => [
                            'chart_data_type!' => 'custom',
                        ],
                        'raw'  => '<div style="padding: 10px 0; text-align: center;" >
                            <h4 style="font-size:14px; font-weight: 500;" >
                                Explore Exciting New Enhancements
                            </h4>
                            <p style="font-size: 12px; margin: 12px 0px 16px 0;">
                                Upgrade to Elementor Chart Kit Pro for these exciting features and beyond.
                            </p>
                            <button style="border: 1px solid #515962; background-color: #515962; font-size:12px; color: #fff; padding: 8px; border-radius: 3px;" >
                                <a href="https://wphoop.com/plugins/elementor-chart/" style="color: #fff; text-decoration: none;" target="_blank" >
                                    Get Pro
                                </a>
                            </button>
                        </div>',
                        'content_classes' => 'elementor-panel-alert',
                    ]
                );
            }

            // pagination
            if(in_array($chart_individual, ['line', 'pie'])){
                $this->add_control(
                    'data_settings_pagination_enable',
                    [
                        'label' => esc_html__('Use Pagination', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'data_settings_pagination_enable', 'yes'),
                        'condition' => [
                            'chart_data_type!' => 'custom'
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_pagination_limit',
                    [
                        'label' => esc_html__('Data Per Page', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'data_settings_pagination_limit', 10)],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_settings_pagination_enable' => 'yes',
                            'chart_data_type!' => 'custom'
                        ],
                    ]
                );
    
                $this->add_control(
                    'data_settings_pagination_show_current_page',
                    [
                        'label' => esc_html__('Show Current Page', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'data_settings_pagination_show_current_page', ''),
                        'condition' => [
                            'data_settings_pagination_enable' => 'yes',
                            'chart_data_type!' => 'custom',
                        ],
                    ]
                );
            }

            if ($chart_type === 'treemap') {

                $this->add_control(
                    'color_scale_range_enable',
                    [
                        'label' => __('Use Color Range', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => __('Yes', 'c5tgk1pxi7'),
                        'label_off' => __('No', 'c5tgk1pxi7'),
                        'description' => __('Here you can choose whether to use the color range.', 'c5tgk1pxi7'),
                    ]
                );
    
                $this->add_control(
                    'color_scale_range_list',
                    [
                        'label' => __('Color Scale Range List', 'c5tgk1pxi7'),
                        'description' => __('Enter comma-separated data for the color scale.', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_color_range',
                        'condition' => [
                            'color_scale_range_enable' => 'yes',
                        ],
                    ]
                );

            }

            $this->end_controls_section();
        }


        public function set_parent_chart_settings($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'chart_height' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'       => 'Chart Height',
                        'type'        => Controls_Manager::SLIDER,
                        'default'     => [
                            'size' => Utils::get_module_field($default_arr, 'chart_height', '0'),
                        ],
                        'range'       => [
                            'px' => [
                                'min'  => -1,
                                'max'  => 1000,
                                'step' => 1,
                            ],
                        ],
                    ]
                ],
                'chart_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => 'Chart Width',
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'unit' => '%',
                            'size' => Utils::get_module_field($default_arr, 'chart_width', '100'),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 1000,
                                'step' => 1,
                            ],
                            '%' => [
                                'min'  => 1,
                                'max'  => 1000,
                                'step' => 1,
                            ],
                        ],
                    ]
                ],
                'pie_donut_chart_hide_zeros' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Hide Zero/empty values', 'textdomain'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Show', 'textdomain'),
                        'label_off' => esc_html__('Hide', 'textdomain'),
                        'default'   => Utils::get_module_field($default_arr, 'pie_donut_chart_hide_zeros', 'yes'),
                    ]
                ],
                'fetch_spinner_hide' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Hide Spinner', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'fetch_spinner_show', ''),
                        'condition' => [
                            'chart_data_type!' => 'custom',
                        ],
                    ]
                ],
                'fetch_spinner_size' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Spinner Size', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'fetch_spinner_size', '60'),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 500,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'chart_data_type!'    => 'custom',
                            'fetch_spinner_hide!' => 'yes',
                        ],
                    ]
                ],
                'fetch_spinner_border_width' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Spinner Width', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'fetch_spinner_border_width', 3),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'chart_data_type!'    => 'custom',
                            'fetch_spinner_hide!' => 'yes',
                        ],
                    ]
                ],
                'fetch_spinner_color_top' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Spinner Color', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => '#2c3e50',
                        'condition' => [
                            'chart_data_type!'    => 'custom',
                            'fetch_spinner_hide!' => 'yes',
                        ],
                    ]
                ],
            ];

            if($chart_type !== 'pie') {
                unset($controls['pie_donut_chart_hide_zeros']);
            }

            $this->start_controls_section(
                'chart_general_settings',
                [
                    'label' => __('General Settings', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();


            // responsive
            $this->start_controls_section(
                'responsive_settings',
                [
                    'label' => __('Responsive Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            $this->add_control(
                'responsive_width_tab',
                [
                    'label' => esc_html__('Tablet Width', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => Utils::get_module_field($default_arr, 'responsive_width_tab', 900),
                    ],
                    'range' => [
                        'px' => [
                            'min' => 1,
                            'max' => 2000,
                            'step' => 10,
                        ],
                    ],
                ]
            );

            $this->add_control(
                'responsive_width_mobile',
                [
                    'label' => esc_html__('Phone Width', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => Utils::get_module_field($default_arr, 'responsive_width_mobile', 500),
                    ],
                    'range' => [
                        'px' => [
                            'min' => 1,
                            'max' => 2000,
                            'step' => 10,
                        ],
                    ],
                ]
            );


            $this->end_controls_section();
        }


        // public function set_parent_responsive_settings($params = [])
        // {

        //     $default_arr = [];
        //     $exclude = [];
        //     $chart_type = null;

        //     if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
        //     if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
        //     if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];

        //     $this->start_controls_section(
        //         'responsive_settings',
        //         [
        //             'label' => __('Responsive Options', 'my-elementor-widget'),
        //             'tab' => Controls_Manager::TAB_CONTENT,
        //         ]
        //     );


        //         $this->add_control(
        //             'responsive_width_tab',
        //             [
        //                 'label' => esc_html__('Tablet Width', 'c5tgk1pxi7'),
        //                 'type' => Controls_Manager::SLIDER,
        //                 'default' => [
        //                     'size' => Utils::get_module_field($default_arr, 'responsive_width_tab', 900),
        //                 ],
        //                 'range' => [
        //                     'px' => [
        //                         'min' => 1,
        //                         'max' => 2000,
        //                         'step' => 10,
        //                     ],
        //                 ],
        //             ]
        //         );

        //         $this->add_control(
        //             'responsive_width_mobile',
        //             [
        //                 'label' => esc_html__('Phone Width', 'c5tgk1pxi7'),
        //                 'type' => Controls_Manager::SLIDER,
        //                 'default' => [
        //                     'size' => Utils::get_module_field($default_arr, 'responsive_width_mobile', 500),
        //                 ],
        //                 'range' => [
        //                     'px' => [
        //                         'min' => 1,
        //                         'max' => 2000,
        //                         'step' => 10,
        //                     ],
        //                 ],
        //             ]
        //         );


        //     $this->end_controls_section();

        // }


        public function set_parent_toolbar_settings($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'use_toolbar' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Use Toolbar', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'use_toolbar', ''),
                    ],
                ],
                'toolbar_download' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Download', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_download', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'toolbar_selection' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Selection', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_selection', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'use_toolbar_zoom' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Selection', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'use_toolbar_zoom', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'toolbar_zoom_in' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Zoom In', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_zoom_in', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'toolbar_zoom_out' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Zoom Out', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_zoom_out', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'toolbar_pen' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Pen', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_pen', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
                'toolbar_reset' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Toolbar Reset', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => Utils::get_module_field($default_arr, 'toolbar_reset', 'yes'),
                        'condition' => [
                            'use_toolbar' => 'yes',
                        ],
                    ],
                ],
            ];

            if(!in_array($chart_individual, ['line', 'area', 'mixed', 'candlestick', 'boxPlot', 'scatter'])) {
                unset($controls['toolbar_selection']);
                unset($controls['use_toolbar_zoom']);
                unset($controls['toolbar_zoom_in']);
                unset($controls['toolbar_zoom_out']);
                unset($controls['toolbar_pen']);
                unset($controls['toolbar_reset']);
            }


            $this->start_controls_section(
                'chart_toolbar',
                [
                    'label' => __('ToolBar', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }

            $this->end_controls_section();


            // if(!in_array($chart_individual, ['line', 'area', 'mixed', 'candlestick', 'boxPlot', 'scatter'])) {
            //     unset($controls['toolbar_selection']);
            //     unset($controls['use_toolbar_zoom']);
            //     unset($controls['toolbar_zoom_in']);
            //     unset($controls['toolbar_zoom_out']);
            //     unset($controls['toolbar_pen']);
            //     unset($controls['toolbar_reset']);
            // }

        }


        public function set_parent_title_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'use_title' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Use Chart Title',
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'default'   => '',
                    ],
                ],

                'title_text' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Title Text',
                        'type'      => Controls_Manager::TEXT,
                        'default'   => Utils::get_module_field($default_arr, 'title_text', 'Fifa worlds cup winners'),
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_align' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'     => 'Title Align',
                        'type'      => Controls_Manager::CHOOSE,
                        'options'   => [
                            'left' => [
                                'title' => esc_html__('Left', 'divi_flash'),
                                'icon'  => 'eicon-text-align-left',
                            ],
                            'center' => [
                                'title' => esc_html__('Center', 'divi_flash'),
                                'icon'  => 'eicon-text-align-center',
                            ],
                            'right' => [
                                'title' => esc_html__('Right', 'divi_flash'),
                                'icon'  => 'eicon-text-align-right',
                            ],
                        ],
                        'default'   => Utils::get_module_field($default_arr, 'title_align', 'center'),
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'     => 'Title Font Size',
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => 14,
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Title Color',
                        'type'      => Controls_Manager::COLOR,
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Horizontal Spacing',
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'title_offset_x', 0),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Vertical Spacing',
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'title_offset_y', 0),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_margin' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => 'Space Between Title and Chart',
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'title_margin', 0),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

                'title_font_weight' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'     => 'Title Font Weight',
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => Utils::get_module_field($default_arr, 'title_font_weight', 600),
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 100,
                                'max'  => 900,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'use_title' => 'yes',
                        ],
                    ],
                ],

            ];


            $this->start_controls_section(
                'chart_title',
                [
                    'label' => __('Chart Title', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_column_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];

            $controls = [
                'column_item_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => 'Column Item Width',
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'column_item_width', 55),
                        ],
                        'range'   => [
                            '%' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],

                'bar_item_height' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => 'Bar item height',
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'bar_item_height', 98),
                        ],
                        'range'   => [
                            '%' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],

                'column_radius' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => 'Column Radius',
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'column_radius', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],

                'column_radius_application' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => 'Apply Radius',
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'column_radius_application', 'around'),
                        'options' => [
                            'around' => esc_html__('Around', 'c5tgk1pxi7'),
                            'end'    => esc_html__('End', 'c5tgk1pxi7'),
                        ],
                    ],
                ],

                'use_stacked_columns' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => 'Make Columns as Stacked',
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off'   => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Add Expected value to the column.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'use_stacked_columns', ''),
                    ],
                ],

                'stacked_column_100' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => 'Enable % Stack',
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off'   => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Add Expected value to the column.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'stacked_column_100', ''),
                        'condition'   => [
                            'use_stacked_columns' => 'yes',
                        ],
                    ],
                ],

                'stacked_column_radius_application' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => 'Apply radius to stacked column',
                        'type'        => Controls_Manager::SELECT,
                        'default'     => Utils::get_module_field($default_arr, 'stacked_column_radius_application', 'all'),
                        'options'     => [
                            'all'  => esc_html__('All', 'c5tgk1pxi7'),
                            'last' => esc_html__('Last', 'c5tgk1pxi7'),
                        ],
                        'condition'   => [
                            'use_stacked_columns' => 'yes',
                        ],
                    ],
                ],
            ];


            $this->start_controls_section(
                'column_design',
                [
                    'label' => __('Column Design', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_datalable_options_ny($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'data_label_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Data Label', 'text-domain'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'text-domain'),
                        'label_off'   => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether Data Label use or not.', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'data_label_enable', ''),
                    ]
                ],

                'data_label_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Data Label Font Size', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 14,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_font_weight' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Data Label Font Weight', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'data_label_font_weight', 'bold'),
                        'options' => [
                            'normal' => esc_html__('Normal', 'text-domain'),
                            'bold'   => esc_html__('Bold', 'text-domain'),
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Data Label Default Color/Background Color', 'text-domain'),
                        'type'    => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'data_label_font_color', '#fff'),
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_position' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Data Label Position', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'data_label_position', 'middle'),
                        'options' => [
                            'start'  => esc_html__('Start', 'text-domain'),
                            'middle' => esc_html__('Middle', 'text-domain'),
                            'end'    => esc_html__('End', 'text-domain'),
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_position_column' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Data Label Position', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'data_label_position_column', 'center'),
                        'options' => [
                            'top'    => esc_html__('Top', 'text-domain'),
                            'center' => esc_html__('Center', 'text-domain'),
                            'bottom' => esc_html__('Bottom', 'text-domain'),
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_offset_x' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Horizontal Spacing', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_offset_x', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Vertical Spacing', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_offset_y', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Use Data Label Background', 'text-domain'),
                        'type'      => Controls_Manager::SWITCHER,
                        'label_on'  => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default'   => Utils::get_module_field($default_arr, 'data_label_background_enable', ''),
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Data Label Font Color', 'text-domain'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => '',
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_border_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Data Label Border Color', 'text-domain'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => '',
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_padding' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Padding', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_background_padding', 4),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_border_radius' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Border Radius', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_background_border_radius', 2),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_border_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Border Width', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_background_border_width', 2),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_background_opacity' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Background Opacity', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'data_label_background_opacity', 0.8),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'data_label_enable'           => 'yes',
                            'data_label_background_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_prefix' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Prefix of Data Label', 'text-domain'),
                        'type'      => Controls_Manager::TEXT,
                        'default'   => '',
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

                'data_label_postfix' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Postfix of Data Label', 'text-domain'),
                        'type'      => Controls_Manager::TEXT,
                        'default'   => '',
                        'condition' => [
                            'data_label_enable' => 'yes',
                        ],
                    ]
                ],

            ];


            $this->start_controls_section(
                'data_label_settings',
                [
                    'label' => __('Data Label', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_chart_designs_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'chart_design_theme_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Theme', 'text-domain'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'text-domain'),
                        'label_off'   => esc_html__('No', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'chart_design_theme_enable', ''),
                    ]
                ],

                'chart_design_theme_mode' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Theme Mode', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'chart_design_theme_mode', 'light'),
                        'options' => [
                            'light' => esc_html__('Light', 'text-domain'),
                            'dark'  => esc_html__('Dark', 'text-domain'),
                        ],
                        'condition' => [
                            'chart_design_theme_enable' => 'yes',
                        ],
                    ]
                ],

                'chart_design_theme_use_theme_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Theme Color Over Custom Color', 'text-domain'),
                        'type'        => Controls_Manager::SWITCHER,
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'chart_design_theme_use_theme_color', 'no'),
                        'condition'   => [
                            'chart_design_theme_enable' => 'yes',
                        ],
                    ]
                ],

                'chart_design_theme_monochrome_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Monochrome Theme', 'text-domain'),
                        'type'        => Controls_Manager::SWITCHER,
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'theme_enable_monochrome', 'no'),
                        'condition'   => [
                            'chart_design_theme_enable'         => 'yes',
                            'chart_design_theme_use_theme_color' => 'yes',
                        ],
                    ]
                ],

                'chart_design_monochrome_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Monochrome Theme Color', 'text-domain'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => Utils::get_module_field($default_arr, 'chart_design_monochrome_color', '#0c71c3'),
                        'condition' => [
                            'chart_design_theme_enable'             => 'yes',
                            'chart_design_theme_monochrome_enable'  => 'yes',
                        ],
                    ]
                ],

                'chart_design_theme_monochrome_shade' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => esc_html__('Monochrome Theme Shade', 'text-domain'),
                        'type'      => Controls_Manager::SELECT,
                        'default'   => Utils::get_module_field($default_arr, 'chart_design_theme_monochrome_shade', 'light'),
                        'options'   => [
                            'light' => esc_html__('Light', 'text-domain'),
                            'dark'  => esc_html__('Dark', 'text-domain'),
                        ],
                        'condition' => [
                            'chart_design_theme_enable'             => 'yes',
                            'chart_design_theme_monochrome_enable'  => 'yes',
                        ],
                    ]
                ],

                'chart_design_theme_monochrome_intensity' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Marker Size', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_theme_monochrome_intensity', 0.5),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'chart_design_theme_enable'             => 'yes',
                            'chart_design_theme_monochrome_enable'  => 'yes',
                        ],
                    ]
                ],

                'chart_design_theme_palette' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Select Palette', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'chart_design_theme_palette', 'palette1'),
                        'options' => [
                            'palette1'  => esc_html__('Palette 1', 'text-domain'),
                            'palette2'  => esc_html__('Palette 2', 'text-domain'),
                            'palette3'  => esc_html__('Palette 3', 'text-domain'),
                            'palette4'  => esc_html__('Palette 4', 'text-domain'),
                            'palette5'  => esc_html__('Palette 5', 'text-domain'),
                            'palette6'  => esc_html__('Palette 6', 'text-domain'),
                            'palette7'  => esc_html__('Palette 7', 'text-domain'),
                            'palette8'  => esc_html__('Palette 8', 'text-domain'),
                            'palette9'  => esc_html__('Palette 9', 'text-domain'),
                            'palette10' => esc_html__('Palette 10', 'text-domain'),
                        ],
                        'condition' => [
                            'chart_design_theme_enable'            => 'yes',
                            'chart_design_theme_use_theme_color'   => 'yes',
                            'chart_design_theme_monochrome_enable!' => 'yes',
                        ],
                    ],
                ],

                'chart_design_background_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Chart Background Color', 'text-domain'),
                        'type'        => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your Line.', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'chart_design_background_color', ''),
                    ],
                ],

                'chart_design_fill_default_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Chart Item Default Color', 'text-domain'),
                        'type'        => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your Line.', 'text-domain'),
                        'default'     => Utils::get_module_field($default_arr, 'chart_design_fill_default_color', '#008ffb'),
                    ],
                ],

                'chart_design_fill_opacity' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Item Opacity', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_opacity', 1),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                    ],
                ],

                'chart_design_fill_img_width' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Image Width', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_img_width', 30),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 100,
                                'max'  => 2000,
                                'step' => 100,
                            ],
                        ],
                    ],
                ],

                'chart_design_fill_img_height' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Image Height', 'text-domain'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_img_height', 30),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 100,
                                'max'  => 2000,
                                'step' => 100,
                            ],
                        ],
                    ],
                ],

                'chart_design_fill_gradient_shade' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Gradient Shade Type', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'options' => [
                            'light' => esc_html__('Light', 'text-domain'),
                            'dark'  => esc_html__('Dark', 'text-domain'),
                        ],
                        'default' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_shade', 'light'),
                    ],
                ],

                'chart_design_fill_gradient_type' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Gradient Type', 'text-domain'),
                        'type'    => Controls_Manager::SELECT,
                        'options' => [
                            'horizontal' => esc_html__('Horizontal', 'text-domain'),
                            'vertical'   => esc_html__('Vertical', 'text-domain'),
                            'diagonal1'  => esc_html__('Diagonal 1', 'text-domain'),
                            'diagonal2'  => esc_html__('Diagonal 2', 'text-domain'),
                        ],
                        'default' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_type', 'horizontal'),
                    ],
                ],

                'chart_design_fill_gradient_shade_intensity' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Gradient Shade Intensity', 'text-domain'),
                        'description' => esc_html__('Set the Gradient Shade Intensity.', 'text-domain'),
                        'type'        => Controls_Manager::SLIDER,
                        'range'       => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'default'     => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_shade_intensity', 0.5),
                        ],
                    ],
                ],

                'chart_design_fill_gradient_stops_1' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Gradient Stops 1', 'text-domain'),
                        'description' => esc_html__('Set the Gradient Shade Intensity.', 'text-domain'),
                        'type'        => Controls_Manager::SLIDER,
                        'range'       => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 256,
                                'step' => 1,
                            ],
                        ],
                        'default'     => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_stops_1', 0),
                        ],
                    ],
                ],

                'chart_design_fill_gradient_stops_2' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Gradient Stops 2', 'text-domain'),
                        'description' => esc_html__('Set the Gradient Shade Intensity.', 'text-domain'),
                        'type'        => Controls_Manager::SLIDER,
                        'range'       => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 256,
                                'step' => 1,
                            ],
                        ],
                        'default'     => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_stops_2', 50),
                        ],
                    ],
                ],

                'chart_design_fill_gradient_stops_3' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Gradient Stops 3', 'text-domain'),
                        'description' => esc_html__('Set the Gradient Shade Intensity.', 'text-domain'),
                        'type'        => Controls_Manager::SLIDER,
                        'range'       => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 256,
                                'step' => 1,
                            ],
                        ],
                        'default'     => [
                            'size' => Utils::get_module_field($default_arr, 'chart_design_fill_gradient_stops_3', 100),
                        ],
                    ],
                ],
            ];


            $this->start_controls_section(
                'chart_design',
                [
                    'label' => __('Chart Design', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_legend_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];



            $controls = [
                'enable_legend' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Legend', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off'   => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'enable_legend', 'yes'),
                    ]
                ],

                'legend_position' => [
                    'type' => 'conditional',
                    'data' => [
                        'label'   => esc_html__('Legend Position', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'legend_position', 'bottom'),
                        'options' => [
                            'top'    => esc_html__('Top', 'c5tgk1pxi7'),
                            'bottom' => esc_html__('Bottom', 'c5tgk1pxi7'),
                            'right'  => esc_html__('Right', 'c5tgk1pxi7'),
                            'left'   => esc_html__('Left', 'c5tgk1pxi7'),
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_horizontal_align' => [
                    'type' => 'conditional',
                    'data' => [
                        'label'   => esc_html__('Legend Horizontal Align', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'legend_horizontal_align', 'center'),
                        'options' => [
                            'left'   => esc_html__('Left', 'c5tgk1pxi7'),
                            'center' => esc_html__('Center', 'c5tgk1pxi7'),
                            'right'  => esc_html__('Right', 'c5tgk1pxi7'),
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_inverse_order' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Enable Legend Inverse Order', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off'   => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'legend_inverse_order', ''),
                        'condition'   => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Legend Font Size', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_font_size', 14),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'use_series_color_for_legend' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Use Series Color for Legend', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off'   => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'use_series_color_for_legend', 'yes'),
                        'condition'   => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_level_color' => [
                    'type' => 'conditional',
                    'data' => [
                        'label'       => esc_html__('Legend Level Color', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your icon.', 'c5tgk1pxi7'),
                        'condition'   => [
                            'enable_legend' => 'yes',
                            'use_series_color_for_legend' => '',
                        ],
                    ]
                ],

                'legend_marker_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Legend Marker Size', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_marker_size', 6),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_marker_shape' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Legend Marker Shape', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'legend_marker_shape', 'circle'),
                        'options' => [
                            'circle' => esc_html__('Circle', 'c5tgk1pxi7'),
                            'square' => esc_html__('Square', 'c5tgk1pxi7'),
                            'line'   => esc_html__('Line', 'c5tgk1pxi7'),
                            'plus'   => esc_html__('Plus', 'c5tgk1pxi7'),
                            'cross'  => esc_html__('Cross', 'c5tgk1pxi7'),
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_marker_offset_x' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Marker Horizontal Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_marker_offset_x', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_marker_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Marker Vertical Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_marker_offset_y', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_offset_x' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Legend Horizontal Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_offset_x', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Legend Vertical Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_offset_y', 0),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_item_margin_x' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Item Horizontal Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_item_margin_x', 6),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

                'legend_item_margin_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Item Vertical Margin', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'legend_item_margin_y', 6),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -30,
                                'max'  => 30,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'enable_legend' => 'yes',
                        ],
                    ]
                ],

            ];


            $this->start_controls_section(
                'legend_settings',
                [
                    'label' => __('Legend', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_stroke_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'show_stroke' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Custom Stroke for all Item', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'show_stroke', ''),
                        'condition' => [],
                    ]
                ],

                'stroke_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Stroke Width', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'stroke_width', 1),
                        ],
                        'condition' => [
                            'show_stroke' => 'yes',
                        ],
                    ]
                ],

                'stroke_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Stroke Default Color', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your icon.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'stroke_color', '#000'),
                        'condition'   => [
                            'show_stroke' => 'yes',
                        ],
                    ]
                ],

                'stroke_dash_array' => [
                    'type' => 'responsive',
                    'data' => [
                        'label'   => esc_html__('Stroke Dash Array', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'stroke_dash_array', 0),
                        ],
                        'condition' => [
                            'show_stroke' => 'yes',
                        ],
                    ]
                ],
            ];

            // remove
            if($chart_type === 'treemap') {
                unset($controls['stroke_line_cap_type']);
                unset($controls['stroke_dash_array']);
            }


            $this->start_controls_section(
                'stroke_settings',
                [
                    'label' => __('Stroke', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_dropshadow_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'dropshadow_enabled' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Drop Shadow', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether Drop Shadow use or not.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'dropshadow_enabled', ''),
                        'condition' => [],
                    ]
                ],

                'dropshadow_position_top' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Position Top', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'dropshadow_position_top', 1),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'dropshadow_enabled' => 'yes',
                        ],
                    ]
                ],

                'dropshadow_position_left' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Position Left', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'dropshadow_position_left', 1),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'dropshadow_enabled' => 'yes',
                        ],
                    ]
                ],

                'dropshadow_blur' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Blur style', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'dropshadow_blur', 3),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'dropshadow_enabled' => 'yes',
                        ],
                    ]
                ],

                'dropshadow_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => esc_html__('Drop Shadow Color', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your icon.', 'c5tgk1pxi7'),
                        'default'     => Utils::get_module_field($default_arr, 'dropshadow_color', '#000'),
                        'condition'   => [
                            'dropshadow_enabled' => 'yes',
                        ],
                    ]
                ],

                'dropshadow_opacity' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Opacity', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'dropshadow_opacity', 0.8),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'dropshadow_enabled' => 'yes',
                        ],
                    ]
                ],
            ];



            $this->start_controls_section(
                'dropshadow_settings',
                [
                    'label' => __('Dropshadow', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_x_axis_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'x_axis_position' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Position', 'text-domain'),
                        'type'  => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_position', 'bottom'),
                        'options' => [
                            'bottom' => esc_html__('Bottom', 'text-domain'),
                            'top'    => esc_html__('Top', 'text-domain'),
                        ],
                        'condition' => [],
                    ]
                ],

                'x_axis_tick_placement' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Tick Placement', 'text-domain'),
                        'type'  => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_tick_placement', 'on'),
                        'options' => [
                            'between' => esc_html__('Between', 'text-domain'),
                            'on'      => esc_html__('On', 'text-domain'),
                        ],
                        'condition' => [],
                    ]
                ],

                'x_axis_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Vertical Spacing', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_offset_y', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -20,
                                'max'  => 20,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [],
                    ]
                ],

                'x_axis_offset_x' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Horizontal Spacing', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_offset_x', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -20,
                                'max'  => 20,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [],
                    ]
                ],

                'x_axis_border_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Border', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to use or not the Border of X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_border_show', ''),
                        'condition' => [
                            'x_axis_border_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_border_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Border Color', 'text-domain'),
                        'type'  => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for X Axis Border.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_border_color', '#000'),
                        'condition' => [
                            'x_axis_border_show' => 'yes',
                        ],
                    ]
                ],

                // label
                'x_axis_label_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Label', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or not Label of the X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_label_show', 'yes'),
                        'condition' => [],
                    ]
                ],

                'x_axis_label_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Font Color', 'text-domain'),
                        'type'  => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for Label text.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_label_font_color', '#000'),
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Label Font Size', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_label_font_size', 12),
                            'unit' => 'px',
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_font_weight' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Label Font Weight', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_label_font_weight', 400),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 100,
                                'max'  => 700,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_lable_always_rotate' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Always Label Rotate', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or not Label Rotate of the X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_lable_always_rotate', ''),
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_rotate' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Label Rotate', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_label_rotate', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -90,
                                'max'  => 90,
                                'step' => 10,
                            ],
                        ],
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_hide_overlap' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Hide Overlapping Labels', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to hide overlapping labels of the X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_label_hide_overlap', ''),
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_show_duplicate' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Duplicate Labels', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show duplicate labels on the X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_label_show_duplicate', 'yes'),
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_trim_enabled' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Trim on Label', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to use trim on the label of the X-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_label_trim_enabled', ''),
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_lable_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Horizontal Spacing', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_lable_offset_x', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_label_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Vertical Spacing', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_label_offset_y', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'x_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                // title
                'x_axis_title_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use X Axis Title', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_title_show', ''),
                        'description' => esc_html__('Here you can choose whether to show or not Title of the X-axis.', 'text-domain'),
                    ]
                ],

                'x_axis_title_text' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Text', 'text-domain'),
                        'type'  => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_title_text', 'Car brands'),
                        'description' => esc_html__('Here you can define a custom Title.', 'text-domain'),
                        'condition' => [
                            'x_axis_title_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_title_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Font Color', 'text-domain'),
                        'type'  => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for Title Text.', 'text-domain'),
                        'condition' => [
                            'x_axis_title_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_title_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Title Font Size', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_title_font_size', 14),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'x_axis_title_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_title_font_weight' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Title Font Weight', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_title_font_weight', 400),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 100,
                                'max'  => 700,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'x_axis_title_show' => 'yes',
                        ],
                    ]
                ],


                // axis ticks
                'x_axis_ticks_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Show Ticks', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_ticks_show', 'yes'),
                        'description' => esc_html__('Here you can choose whether to show or not Ticks of the X-axis.', 'text-domain'),
                    ]
                ],

                'x_axis_ticks_border_type' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ticks Border Type', 'text-domain'),
                        'type'  => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_ticks_border_type', 'solid'),
                        'options' => [
                            'solid' => esc_html__('Solid', 'text-domain'),
                            'dotted' => esc_html__('Dotted', 'text-domain'),
                        ],
                        'condition' => [
                            'x_axis_ticks_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_ticks_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ticks Color', 'text-domain'),
                        'type'  => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your icon.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'x_axis_ticks_color', '#000'),
                        'condition' => [
                            'x_axis_ticks_show' => 'yes',
                        ],
                    ]
                ],

                'x_axis_ticks_height' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Ticks Width', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'x_axis_ticks_height', 4),
                        ],
                        'range' => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'x_axis_ticks_show' => 'yes',
                        ],
                    ]
                ],

            ];


            $this->start_controls_section(
                'x_axis_settings',
                [
                    'label' => __('X axis', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $this->add_responsive_control($key, $value['data']);
                } else {
                    $this->add_control($key, $value['data']);
                }
            }


            $this->end_controls_section();
        }


        public function set_parent_y_axis_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'y_axis_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Y Axis', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Y-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_enable', 'yes'),
                    ]
                ],

                'y_axis_opposite' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Place Y at Opposite Direction', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Opposite Direction of Y-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_opposite', ''),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_reversed' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Place Y at Reversed Direction', 'text-domain'),
                        'type'  => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Reversed Direction of Y-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_reversed', ''),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_min' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Minimum Value of Range', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'default' => ['size' => ''],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_max' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Maximum Value of Range', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 1000,
                                'step' => 10,
                            ],
                        ],
                        'default' => ['size' => ''],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_step_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Y Axis Step Size', 'text-domain'),
                        'type'  => Controls_Manager::SLIDER,
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 5,
                            ],
                        ],
                        'default' => ['size' => ''],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                // Border Controls
                'y_axis_border_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Border', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Border of Y-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_border_show', 'yes'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_border_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Border Color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for Y Axis border.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_border_font_color', '#ccc'),
                        'condition' => [
                            'y_axis_border_show' => 'yes',
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                // Label Controls
                'y_axis_label_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Label', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Label of Y-axis.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_label_show', 'yes'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],

                'y_axis_label_align' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Align', 'text-domain'),
                        'type' => Controls_Manager::SELECT,
                        'default' => 'left',
                        'options' => [
                            'left' => esc_html__('Left', 'text-domain'),
                            'right' => esc_html__('Right', 'text-domain'),
                        ],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'y_axis_label_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Font Color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for the Y-axis label.', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_label_font_color', ''),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'y_axis_label_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Label Font Size', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => ['px'],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'y_axis_label_font_size', 12)
                        ],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                'y_axis_label_font_weight' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Label Font Weight', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'range' => [
                            'px' => [
                                'min' => 100,
                                'max' => 700,
                                'step' => 100,
                            ],
                        ],
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'y_axis_label_font_weight', 400)
                        ],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_label_show' => 'yes',
                        ],
                    ]
                ],

                // Label Rotate Controls
                'y_axis_label_rotate' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Label Rotate', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'range' => [
                            'px' => [
                                'min' => -90,
                                'max' => 90,
                                'step' => 10,
                            ],
                        ],
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'y_axis_label_rotate', 0)
                        ],
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_label_show' => 'yes',
                        ],
                    ]
                ],
            
                // Title Controls
                'y_axis_title_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Title', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => 'no',
                        'description' => esc_html__('Here you can choose whether to show or hide the Title of Y-axis.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                        ],
                    ]
                ],
            
                'y_axis_title_text' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Text', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'y_axis_title_text', 'Y Axis'),
                        'description' => esc_html__('Here you can define a custom Title.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_title_show' => 'yes',
                        ],
                    ]
                ],
            
                'y_axis_title_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Font Color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for Title.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_title_show' => 'yes',
                        ],
                    ]
                ],
            
                'y_axis_title_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Title Font Size', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'y_axis_title_font_size', 14),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'description' => esc_html__('Here you can set the font size for the Title.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_title_show' => 'yes',
                        ],
                    ]
                ],
            
                'y_axis_title_font_weight' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Font Weight', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => 400],
                        'range' => [
                            'px' => [
                                'min' => 100,
                                'max' => 700,
                                'step' => 100,
                            ],
                        ],
                        'description' => esc_html__('Here you can set the font weight for the Title.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_title_show' => 'yes',
                        ],
                    ]
                ],

                ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                 // Title Rotate Control
                 'y_axis_title_rotate' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Title Rotate', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => -90],
                        'range' => [
                            'unitless' => [
                                'min' => -90,
                                'max' => 90,
                                'step' => 10,
                            ],
                        ],
                        'description' => esc_html__('Here you can rotate the Title.', 'text-domain'),
                        'condition' => [
                            'y_axis_enable' => 'yes',
                            'y_axis_title_show' => 'yes',
                        ],
                    ]
                ],
            
                // Ticks Show Control
                'y_axis_ticks_show' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Ticks', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'y_axis_ticks_show', 'yes'),
                        'description' => esc_html__('Here you can choose whether to show or hide the Ticks of Y-axis.', 'text-domain'),
                        'condition' => [
                            'y_axis_show' => 'yes',
                        ],
                    ]
                ],
            
                // Ticks Border Type Control
                'y_axis_ticks_border_type' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ticks Border Type', 'text-domain'),
                        'type' => Controls_Manager::SELECT,
                        'default' => 'solid',
                        'options' => [
                            'solid' => esc_html__('Solid', 'text-domain'),
                            'dotted' => esc_html__('Dotted', 'text-domain'),
                        ],
                        'description' => esc_html__('Here you can choose the type of border for the Y-axis ticks.', 'text-domain'),
                        'condition' => [
                            'y_axis_ticks_show' => 'yes',
                            'y_axis_show' => 'yes',
                        ],
                    ]
                ],
            
                // Ticks Color Control
                'y_axis_ticks_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ticks Color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'y_axis_ticks_color', ''),
                        'description' => esc_html__('Here you can define a custom color for your ticks.', 'text-domain'),
                        'condition' => [
                            'y_axis_ticks_show' => 'yes',
                            'y_axis_show' => 'yes',
                        ],
                    ]
                ],
            
                // Ticks Width Control
                'y_axis_ticks_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Ticks Width', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => 4],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'description' => esc_html__('Here you can define the width of your ticks.', 'text-domain'),
                        'condition' => [
                            'y_axis_ticks_show' => 'yes',
                            'y_axis_show' => 'yes',
                        ],
                    ]
                ],

            ];


            $this->start_controls_section(
                'y_axis_settings',
                [
                    'label' => __('Y axis', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }


            $this->end_controls_section();
        }


        public function set_parent_pie_plot_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // Plot Option Start Angle
                'plot_option_start_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Start Angle', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_start_angle', 0)],
                        'range' => [
                            'px' => [
                                'min' => -360,
                                'max' => 360,
                                'step' => 5,
                            ],
                        ],
                    ]
                ],
            
                // Plot Option End Angle
                'plot_option_end_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('End Angle', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_end_angle', 360)],
                        'range' => [
                            'px' => [
                                'min' => -360,
                                'max' => 360,
                                'step' => 5,
                            ],
                        ],
                    ]
                ],
            
                // Plot Option Margin Horizontal (X)
                'plot_option_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Plot Option Margin Horizontal', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_offset_x', 0)],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                    ]
                ],
            
                // Plot Option Margin Vertical (Y)
                'plot_option_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Plot Option Margin Vertical', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_offset_y', 0)],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                    ]
                ],
            ];


            $controls = array_merge($controls, $this->set_parent_pie_plot_datalabel_option($params));

            
            $this->start_controls_section(
                'plot_option_ny_settings',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }


            $this->end_controls_section();
        }


        public function set_parent_pie_plot_datalabel_option($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];

            $controls = [
                // Plot Option Label Enable
                'plot_option_label_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Plot Options Label', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_enable', ''),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                    ]
                ],
            
                // Plot Option Label Name Enable
                'plot_option_label_name_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Item Name', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_name_enable', ''),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_total_enable!' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Name Font Size
                'plot_option_label_name_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Item Name font size', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_name_font_size', 18)],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_name_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Name Font Color
                'plot_option_label_name_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Item Name font color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_name_font_color', ''),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_name_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Name Font Weight
                'plot_option_label_name_font_weight' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Item Name Font Weight', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_name_font_weight', 400)],
                        'range' => [
                            'px' => [
                                'min' => 100,
                                'max' => 900,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_name_enable' => 'yes',
                        ],
                    ]
                ],

                // Plot Option Label Name Vertical Margin (Responsive)
                'plot_option_label_name_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Item Name Vertical Margin', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_name_offset_y', 0)],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_name_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Value Enable
                'plot_option_label_value_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Item Value', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_value_enable', ''),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Value Font Size (Responsive)
                'plot_option_label_value_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Item Value font size', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_value_font_size', 18)],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_value_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Value Font Color
                'plot_option_label_value_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Item Value font color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_value_font_color', ''),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_value_enable' => 'yes',
                        ],
                    ]
                ],

                // Plot Option Label Value Font Weight
                'plot_option_label_value_font_weight' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Item Value Font Weight', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_value_font_weight', 400)],
                        'range' => [
                            'px' => [
                                'min' => 100,
                                'max' => 900,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_value_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Value Vertical Margin (Responsive)
                'plot_option_label_value_offset_y' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Item Value Vertical Margin', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_value_offset_y', 15)],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_value_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Total Enable
                'plot_option_label_total_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use total value', 'text-domain'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'text-domain'),
                        'label_off' => esc_html__('No', 'text-domain'),
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_total_enable', ''),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'text-domain'),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Total Title
                'plot_option_label_total_title' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Data Label total title', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_total_title', ''),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_total_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Total Font Size (Responsive)
                'plot_option_label_total_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Data Label total font size', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_total_font_size', 18)],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_total_enable' => 'yes',
                        ],
                    ]
                ],

                // Plot Option Label Total Font Color
                'plot_option_label_total_font_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Data Label total font color', 'text-domain'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_label_total_font_color', '#000'),
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_total_enable' => 'yes',
                        ],
                    ]
                ],
            
                // Plot Option Label Total Font Weight
                'plot_option_label_total_font_weight' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Data Label total Font Weight', 'text-domain'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => Utils::get_module_field($default_arr, 'plot_option_label_total_font_weight', 400)],
                        'range' => [
                            'px' => [
                                'min' => 100,
                                'max' => 900,
                                'step' => 100,
                            ],
                        ],
                        'condition' => [
                            'plot_option_label_enable' => 'yes',
                            'plot_option_label_total_enable' => 'yes',
                        ],
                    ]
                ],

                

            ];


            return $controls;

        }

        public function set_parent_polar_plot_options($params = [])
        {
            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // Enable Plot Options
                'plot_option_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Plot Options', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                        'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'plot_option_enable', ''),
                    ],
                ],
            
                // Ring Stroke Width
                'plot_option_ring_width' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('Ring Stroke Width', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'plot_option_ring_width', 1),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_enable' => 'yes',
                        ],
                    ],
                ],
            
                // Ring Stroke Color
                'plot_option_ring_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ring Stroke Color', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_ring_color', '#e8e8e8'),
                        'condition' => [
                            'plot_option_enable' => 'yes',
                        ],
                    ],
                ],
            
                // Spoke Stroke Width
                'plot_option_spoke_width' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ring Stroke Width', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'plot_option_spoke_width', 1),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_enable' => 'yes',
                        ],
                    ],
                ],
            
                // Spoke Stroke Color
                'plot_option_spoke_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Ring Stroke Color', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'plot_option_spoke_color', '#e8e8e8'),
                        'condition' => [
                            'plot_option_enable' => 'yes',
                        ],
                    ],
                ],
            ];
            


            $this->start_controls_section(
                'plot_option_ny_settings',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }


            $this->end_controls_section();
        }


        public function set_parent_nodata_settings($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // No Data Text
                'nodata_text' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('No Data Text', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'nodata_text', 'No Data available'),
                    ],
                ],
            
                // No Data Font Size
                'nodata_font_size' => [
                    'type' => 'responsive',
                    'data' => [
                        'label' => esc_html__('No Data Font Size', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => ['size' => 14],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],
            
                // No Data Color
                'nodata_color' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('No Data Color', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::COLOR,
                        'description' => esc_html__('Here you can define a custom color for your icon.', 'c5tgk1pxi7'),
                    ],
                ],
            
                // No Data Align
                'nodata_align' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('No Data Align', 'divi_flash'),
                        'type' => Controls_Manager::SELECT,
                        'default' => 'center',
                        'options' => [
                            'left' => esc_html__('Left', 'c5tgk1pxi7'),
                            'center' => esc_html__('Center', 'c5tgk1pxi7'),
                            'right' => esc_html__('Right', 'c5tgk1pxi7'),
                        ],
                    ],
                ],
            
                // No Data Vertical Align
                'nodata_align_vertical' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('No Data Align', 'divi_flash'),
                        'type' => Controls_Manager::SELECT,
                        'default' => 'middle',
                        'options' => [
                            'top' => esc_html__('Top', 'c5tgk1pxi7'),
                            'middle' => esc_html__('Middle', 'c5tgk1pxi7'),
                            'bottom' => esc_html__('Bottom', 'c5tgk1pxi7'),
                        ],
                    ],
                ],
            
                // Horizontal Spacing
                'nodata_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Horizontal Spacing', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'nodata_offset_x', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],
            
                // Vertical Spacing
                'nodata_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Vertical Spacing', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'nodata_offset_y', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],
            ];


            $this->start_controls_section(
                'no_data_settings',
                [
                    'label' => __('No Data Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }

            $this->end_controls_section();
        }


        public function set_parent_marker_options_ny($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // Use Marker/Pointer
                'marker_enabled' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Use Marker/Pointer', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SWITCHER,
                        'description' => esc_html__('Here you can choose whether to use a marker or not.', 'c5tgk1pxi7'),
                        'default' => Utils::get_module_field($default_arr, 'marker_enabled', ''),
                        'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                        'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                    ],
                ],
            
                // Marker Hover Size
                'marker_hover_size' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Marker Hover Size', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'marker_hover_size', 8),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 1,
                                'max' => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'marker_enabled' => 'yes',
                        ],
                    ],
                ],
            
                // Marker Opacity
                'marker_opacity' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Marker Opacity', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'marker_opacity', 1),
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'marker_enabled' => 'yes',
                        ],
                    ],
                ],
            
                // Horizontal Spacing
                'marker_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Horizontal Spacing', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'marker_offset_x', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min' => -20,
                                'max' => 20,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'marker_enabled' => 'yes',
                        ],
                    ],
                ],
            
                // Vertical Spacing
                'marker_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Vertical Spacing', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'marker_offset_y', 0),
                        ],
                        'range' => [
                            'px' => [
                                'min' => -20,
                                'max' => 20,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'marker_enabled' => 'yes',
                        ],
                    ],
                ],
            ];
            


            $this->start_controls_section(
                'marker_settings',
                [
                    'label' => __('Marker', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }


            $this->end_controls_section();
        }


        public function set_parent_color_scale_range($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $this->start_controls_section(
                'color_scale_range',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            $this->add_control(
                'color_scale_range_enable',
                [
                    'label' => esc_html__('Use Color Range', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                    'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                    'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    'default' => Utils::get_module_field($default_arr, 'color_scale_range_enable', ''),
                ]
            );


            $this->add_control(
                'color_scale_range_list',
                [
                    'label' => esc_html__('', 'et_builder'),
                    'description' => esc_html__('Put Comma separated Data', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::TEXT,
                    'default' => Utils::get_module_field($default_arr, 'color_scale_range_enable', '[]'),
                    'condition' => [
                        'color_scale_range_enable' => 'yes',
                    ],
                ]
            );



            $this->end_controls_section();
        }


        public function set_parent_radar_plot_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $this->start_controls_section(
                'plot_option_ny_settings',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            $this->add_control(
                'plot_option_polygon_size',
                [
                    'label' => esc_html__('Radar Polygon Size', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => 0,
                    ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 500,
                            'step' => 10,
                        ],
                    ],
                ]
            );

            $this->add_control(
                'plot_option_polygon_offset_x',
                [
                    'label' => esc_html__('Radar Polygon Offset X', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => 0,
                    ],
                    'range' => [
                        'px' => [
                            'min' => -100,
                            'max' => 100,
                            'step' => 1,
                        ],
                    ],
                ]
            );

            $this->add_control(
                'plot_option_polygon_offset_y',
                [
                    'label' => esc_html__('Radar Polygon Offset Y', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => 0,
                    ],
                    'range' => [
                        'px' => [
                            'min' => -100,
                            'max' => 100,
                            'step' => 1,
                        ],
                    ],
                ]
            );


            $this->add_control(
                'plot_option_polygon_stroke_width',
                [
                    'label' => esc_html__('Radar Polygon Stroke Width', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => 1,
                    ],
                    'range' => [
                        'px' => [
                            'min' => 1,
                            'max' => 100,
                            'step' => 1,
                        ],
                    ],
                ]
            );

            $this->add_control(
                'plot_option_polygon_stroke_color',
                [
                    'label' => esc_html__('Radar Polygon Stroke Color', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::COLOR,
                    'default' => Utils::get_module_field($default_arr, 'plot_option_polygon_stroke_color', '#775DD0'),
                ]
            );

            $this->add_control(
                'plot_option_polygon_connector_color',
                [
                    'label' => esc_html__('Radar Polygon Connector Color', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::COLOR,
                    'default' => Utils::get_module_field($default_arr, 'plot_option_polygon_connector_color', '#775DD0'),
                ]
            );


            $this->add_control(
                'plot_option_polygon_fill_1_color',
                [
                    'label' => esc_html__('Radar Polygon Fill 1st Color', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::COLOR,
                    'default' => Utils::get_module_field($default_arr, 'plot_option_polygon_fill_1_color', '#fff'),
                ]
            );

            $this->add_control(
                'plot_option_polygon_fill_2_color',
                [
                    'label' => esc_html__('Radar Polygon Fill 2nd Color', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::COLOR,
                    'default' => Utils::get_module_field($default_arr, 'plot_option_polygon_fill_2_color', '#fff'),
                ]
            );


            $this->end_controls_section();
        }


        public function set_parent_heatmap_plot_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];

            $this->start_controls_section(
                'plot_option_ny_settings',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


            $this->add_control(
                'plot_option_radius',
                [
                    'label' => esc_html__('Plot Option Radius', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => Utils::get_module_field($default_arr, 'plot_option_radius', 0),
                    ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                        ],
                    ],
                ]
            );

            $this->add_control(
                'plot_option_shade_enable',
                [
                    'label' => esc_html__('Use Plot Options Shade', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                    'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                    'default' => Utils::get_module_field($default_arr, 'plot_option_shade_enable', 'yes'),
                    'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                ]
            );

            $this->add_control(
                'plot_option_shade_intensity',
                [
                    'label' => esc_html__('Shade Intensity', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SLIDER,
                    'default' => [
                        'size' => Utils::get_module_field($default_arr, 'plot_option_shade_intensity', 0.5),
                    ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1,
                            'step' => 0.1,
                        ],
                    ],
                    'condition' => [
                        'plot_option_shade_enable' => 'yes',
                    ],
                ]
            );

            $this->add_control(
                'plot_option_distributed_enable',
                [
                    'label' => esc_html__('Use Distributed Plot Options', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                    'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                    'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    'default' => Utils::get_module_field($default_arr, 'plot_option_distributed_enable', ''),
                ]
            );

            $this->add_control(
                'plot_option_fill_color_as_stroke_enable',
                [
                    'label' => esc_html__('Use Stroke Color AS Fill Color', 'c5tgk1pxi7'),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__('Yes', 'c5tgk1pxi7'),
                    'label_off' => esc_html__('No', 'c5tgk1pxi7'),
                    'description' => esc_html__('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    'default' => Utils::get_module_field($default_arr, 'plot_option_fill_color_as_stroke_enable', ''),
                ]
            );


            $this->end_controls_section();
        }


        public function set_parent_radial_plot_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'plot_option_inverse_order_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Use Plot Options Inverse Order', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'default'     => '',
                        'description' => __('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    ]
                ],
            
                'plot_option_start_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Start Angle', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -360,
                                'max'  => 360,
                                'step' => 5,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_end_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('End Angle', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 360,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -360,
                                'max'  => 360,
                                'step' => 5,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Margin Horizontal', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Margin Vertical', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min' => -100,
                                'max' => 100,
                                'step' => 1,
                            ]
                        ],
                    ]
                ],

                'plot_option_inverse_order_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Use Plot Options Inverse Order', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'default'     => '',
                        'description' => __('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    ]
                ],
            
                'plot_option_start_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Start Angle', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -360,
                                'max'  => 360,
                                'step' => 5,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_end_angle' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('End Angle', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 360,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -360,
                                'max'  => 360,
                                'step' => 5,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Margin Horizontal', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ]
                        ],
                    ]
                ],
            
                'plot_option_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Margin Vertical', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ]
                        ],
                    ]
                ],

                'plot_option_track_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Use Plot Options Track', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'default'     => 'off',
                        'description' => __('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    ]
                ],
            
                'plot_option_track_background' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Track Background', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::COLOR,
                        'default' => '#f2f2f2',
                        'condition' => [
                            'plot_option_track_enable' => 'yes'
                        ]
                    ]
                ],
            
                'plot_option_track_stroke_width' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Track Stroke Width', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 97,
                            'unit' => '%',
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ]
                        ],
                        'condition' => [
                            'plot_option_track_enable' => 'yes'
                        ]
                    ],
                ],
            
                'plot_option_track_stroke_opacity' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Background Opacity', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 1,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ]
                        ],
                        'condition' => [
                            'plot_option_track_enable' => 'yes'
                        ]
                    ]
                ],
            
                'plot_option_track_margin' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Hollow Image Margin Horizontal', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 5,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ]
                        ],
                        'condition' => [
                            'plot_option_track_enable' => 'yes'
                        ]
                    ]
                ],

                'plot_option_hollow_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Use Plot Options Hollow', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'default'     => '',
                        'description' => __('Here you can choose whether icon set below should be used.', 'c5tgk1pxi7'),
                    ]
                ],
            
                'plot_option_hollow_image_src' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Hollow Background Image/Icon', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::MEDIA,
                        'default'     => [
                            'url' => '',
                        ],
                        'description' => __('Here you can define a custom color for your Line.', 'c5tgk1pxi7'),
                        'condition'   => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_image_clip_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Enable Hollow Image Clip', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'return_value' => 'on',
                        'default'     => '',
                        'description' => __('Here you can choose whether the hollow image clip is used.', 'c5tgk1pxi7'),
                        'condition'   => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_background' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Plot Option Hollow Background', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::COLOR,
                        'default'     => '',
                        'condition'   => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_margin' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Margin Horizontal', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 5,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_size' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Plot Option Hollow Size', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 50,
                            'unit' => '%',
                        ],
                        'range'   => [
                            '%' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],


                'plot_option_hollow_image_width' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Hollow Image Width', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 150,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1000,
                                'step' => 5,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_image_height' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Hollow Image Height', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 150,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1000,
                                'step' => 5,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_image_offset_x' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Hollow Image Margin Horizontal', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_image_offset_y' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Hollow Image Margin Vertical', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 0,
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => -100,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'plot_option_hollow_enable' => 'yes',
                        ],
                    ]
                ],
            
                'plot_option_hollow_position' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => __('Item Pattern', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => 'front',
                        'options' => [
                            'front' => __('Front', 'c5tgk1pxi7'),
                            'back'  => __('Back', 'c5tgk1pxi7'),
                        ],
                    ]
                ],

            ];


            $controls = array_merge($controls, $this->set_parent_pie_plot_datalabel_option($params));


            $this->start_controls_section(
                'plot_option_ny_settings',
                [
                    'label' => __('Plot Options', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );


                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $this->add_responsive_control($key, $value['data']);
                    } else {
                        $this->add_control($key, $value['data']);
                    }
                }


            $this->end_controls_section();

        }

        // ================================================================================================================================
        // ============================================================= Child ============================================================

        public function set_child_column_options($params = [], $child_defaults = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // Item Label
                'item_label' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Item Label', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'item_label', 'Car Speed'),
                    ],
                ],
            
                // Y axis values
                'y_axis_values' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Y axis values', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_y_axis',
                        'default' => Utils::get_module_field($default_arr, 'y_axis_values', '{"Jan":140,"Feb":50,"Mar":155}'),
                        'label_block' => true,
                    ],
                ],
            
                // Column Number (Y axis) for Google Sheet
                'google_sheet_y_axis_column_no' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Column Number (Y axis)', 'c5tgk1pxi7'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'google_sheet_y_axis_column_no', 4),
                    ],
                ],
            
                // Column Name Of CSV For Y axis
                'csv_y_axis_column_name' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Column Name Of CSV For Y axis', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'csv_y_axis_column_name', 'Asia'),
                    ],
                ],
            
                // Column Number Of CSV For Y axis
                'csv_y_axis_column_no' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Column Number Of CSV For Y axis', 'text-domain'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'csv_y_axis_column_no', 4),
                    ],
                ],
            
                // Property Name (Y Axis) for REST API
                'rest_api_y_axis_property' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Property Name (Y Axis)', 'dich-divi-charts'),
                        'type' => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'rest_api_y_axis_property', 'price'),
                    ],
                ],
            
                // Column Name (Y Axis) for Database
                'db_y_axis_column' => [
                    'type' => 'general',
                    'data' => [
                        'label' => esc_html__('Column Name (Y Axis)', 'c5tgk1pxi7'),
                        'type' => 'c5tgk1pxi7_select_db_clm',
                        'default' => '{}',
                    ],
                ],

                'item_chart_type' => [
                        'type' => 'general',
                        'data' => [
                            'label'   => esc_html__('Chart Type', 'c5tgk1pxi7'),
                            'type'    => Controls_Manager::SELECT,
                            'default' => 'column',
                            'options' => [
                                'column'  => esc_html__('Column', 'c5tgk1pxi7'),
                                'area'    => esc_html__('Area', 'c5tgk1pxi7'),
                                'line'    => esc_html__('Line', 'c5tgk1pxi7'),
                                'scatter' => esc_html__('Scatter', 'c5tgk1pxi7'),
                            ],
                        ]
                ]

            ];


            $expected = [
                'expected_value_enable' => [
                    'type' => 'general',
                    'data' => [
                        'label'       => __('Add Expected Value', 'c5tgk1pxi7'),
                        'type'        => Controls_Manager::SWITCHER,
                        'label_on'    => __('Yes', 'c5tgk1pxi7'),
                        'label_off'   => __('No', 'c5tgk1pxi7'),
                        'default'     => '',
                        'description' => __('Add Expected value to the column.', 'c5tgk1pxi7'),
                    ],
                ],
            
                'expected_value_title' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Title of Expected Value', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::TEXT,
                        'default'   => 'Expected',
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            
                'expected_values' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Item Expected Values', 'c5tgk1pxi7'),
                        'type'      => 'c5tgk1pxi7_y_axis',
                        'default'   => '{"Jan":155,"Mar":165}',
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            
                'expected_stroke_type' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Expected Stroke Type', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SELECT,
                        'default'   => 'square',
                        'options'   => [
                            'square' => __('Square', 'c5tgk1pxi7'),
                            'round'  => __('Round', 'c5tgk1pxi7'),
                            'dashed' => __('Dashed', 'c5tgk1pxi7'),
                        ],
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            
                'expected_stroke_height' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Expected Stroke Height', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => 6,
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            
                'expected_stroke_width' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Expected Stroke Width', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::SLIDER,
                        'default'   => [
                            'size' => 6,
                        ],
                        'range'     => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            
                'expected_value_color' => [
                    'type' => 'general',
                    'data' => [
                        'label'     => __('Color of Expected Value', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => '#775DD0',
                        'condition' => [
                            'expected_value_enable' => 'yes',
                        ],
                    ],
                ],
            ];

            
            // if(in_array($chart_individual, ['bar', 'column'])){
            //     $controls = array_merge($controls, $expected);
            // }

            $controls = array_merge($controls, $this->set_child_design_options($params));


            if($chart_individual !== 'mixed'){
                unset($controls['item_chart_type']);
            }

            if(!in_array($chart_individual, ['line', 'pie'])){
                unset($controls['google_sheet_y_axis_column_no']);
                unset($controls['csv_y_axis_column_name']);
                unset($controls['csv_y_axis_column_no']);
                unset($controls['rest_api_y_axis_property']);
                unset($controls['db_y_axis_column']);
            }


            $this->start_controls_section(
                'childs_settings',
                [
                    'label' => __('Chart Item', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

            $repeater = new \Elementor\Repeater();


            foreach ($controls as $key => $value) {

                if(in_array($key, $exclude)) continue;

                if ($value['type'] === 'responsive') {
                    $repeater->add_responsive_control($key, $value['data']);
                } else {
                    $repeater->add_control($key, $value['data']);
                }
            }

            

            // design
            $this->add_control(
                'child_options',
                [
                    'label' => __('Child Items', 'my-elementor-widget'),
                    'type' => Controls_Manager::REPEATER,
                    'fields' => $repeater->get_controls(),
                    'default' => $child_defaults,
                    'title_field' => '{{{ item_label }}}',
                ]
            );

            $this->end_controls_section();
        }


        public function set_child_pie_general_options($params = [], $child_defaults = [])
        {

            $default_arr = [];
            $exclude = [];
            $include = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('include', $params)) $include = $params['include'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                'x_axis_item' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Item Title', 'text-domain'),
                        'type'    => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'x_axis_item', 'Spain'),
                    ]
                ],
                'y_axis_item' => [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Item value', 'text-domain'),
                        'type'    => Controls_Manager::TEXT,
                        'default' => Utils::get_module_field($default_arr, 'y_axis_item', 1),
                    ]
                ]
            ];

            if(count($include) > 0) {
                $controls = array_merge($controls, $include);
            }

            if($chart_individual === 'candlestick') {
                $controls['x_axis_item'] = [
                    'type' => 'general',
                    'data' => [
                        'label'   => esc_html__('Date Time', 'text-domain'),
                        'type'    => Controls_Manager::DATE_TIME,
                        'default' => '2024-01-01 12:00'
                    ]
                ];
            }

            if($chart_individual !== 'boxPlot' && $chart_individual !== 'candlestick') {
                $controls = array_merge($controls, $this->set_child_design_options($params));
            }

            
            $this->start_controls_section(
                'childs_settings',
                [
                    'label' => __('Chart Item', 'my-elementor-widget'),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

                $repeater = new \Elementor\Repeater();

                foreach ($controls as $key => $value) {

                    if(in_array($key, $exclude)) continue;

                    if ($value['type'] === 'responsive') {
                        $repeater->add_responsive_control($key, $value['data']);
                    } else {
                        $repeater->add_control($key, $value['data']);
                    }
                }


                $this->add_control(
                    'child_options',
                    [
                        'label' => __('Child Items', 'my-elementor-widget'),
                        'type' => Controls_Manager::REPEATER,
                        'fields' => $repeater->get_controls(),
                        'default' => $child_defaults,
                        'title_field' => '{{{ x_axis_item }}}',
                    ]
                );

            $this->end_controls_section();
        }


        public function set_child_design_options($params = [])
        {

            $default_arr = [];
            $exclude = [];
            $chart_type = null;
            $chart_individual = null;

            if (array_key_exists('default_arr', $params)) $default_arr = $params['default_arr'];
            if (array_key_exists('exclude', $params)) $exclude = $params['exclude'];
            if (array_key_exists('chart_type', $params)) $chart_type = $params['chart_type'];
            if (array_key_exists('chart_individual', $params)) $chart_individual = $params['chart_individual'];


            $controls = [
                // Item Color
                'item_design_color' => [
                    'type' => 'design',
                    'data' => [
                        'label'   => esc_html__('Item Color', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::COLOR,
                        'default' => Utils::get_module_field($default_arr, 'item_design_color', '#00b894'), // #6c5ce7
                    ],
                ],
            
                // Data Label Color/Background Color
                'item_design_font_color' => [
                    'type' => 'design',
                    'data' => [
                        'label' => esc_html__('Data Label Color/ Background Color', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::COLOR,
                    ],
                ],
            
                // Item Stroke Color
                'item_design_stroke_color' => [
                    'type' => 'design',
                    'data' => [
                        'label' => esc_html__('Item Stroke color', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::COLOR,
                    ],
                ],
            
                // Item Marker Color
                'item_design_marker_color' => [
                    'type' => 'design',
                    'data' => [
                        'label' => esc_html__('Item Marker color', 'c5tgk1pxi7'),
                        'type'  => Controls_Manager::COLOR,
                    ],
                ],
            
                // Item Stroke Width
                'item_design_stroke_width' => [
                    'type' => 'design',
                    'data' => [
                        'label'   => esc_html__('Item Stroke Width', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'item_design_stroke_width', 2),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],

                 // Item Fill Type
                 'item_design_fill_type' => [
                    'type' => 'fill',
                    'data' => [
                        'label'   => esc_html__('Item Fill Type', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'item_design_fill_type', 'solid'),
                        'options' => [
                            'solid'     => esc_html__('Color', 'c5tgk1pxi7'),
                            'pattern'   => esc_html__('Pattern', 'c5tgk1pxi7'),
                            'gradient'  => esc_html__('Gradient', 'c5tgk1pxi7'),
                            'image'     => esc_html__('Image', 'c5tgk1pxi7'),
                        ],
                    ],
                ],
            
                // Item Pattern
                'item_design_pattern' => [
                    'type' => 'fill',
                    'data' => [
                        'label'   => esc_html__('Item Pattern', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'item_design_pattern', 'verticalLines'),
                        'options' => [
                            'verticalLines'     => esc_html__('Vertical Lines', 'c5tgk1pxi7'),
                            'horizontalLines'   => esc_html__('Horizontal Lines', 'c5tgk1pxi7'),
                            'slantedLines'      => esc_html__('Slanted Lines', 'c5tgk1pxi7'),
                            'squares'           => esc_html__('Squares', 'c5tgk1pxi7'),
                            'circles'           => esc_html__('Circles', 'c5tgk1pxi7'),
                        ],
                        'condition' => [
                            'item_design_fill_type' => 'pattern',
                        ],
                    ],
                ],
            
                // Item Background Image
                'item_design_image' => [
                    'type' => 'fill',
                    'data' => [
                        'label'     => esc_html__('Item background image', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::MEDIA,
                        'condition' => [
                            'item_design_fill_type' => 'image',
                        ],
                    ],
                ],
            
                // Gradient To Color
                'item_design_gradient_to_color' => [
                    'type' => 'fill',
                    'data' => [
                        'label'     => esc_html__('Gradient To Color', 'c5tgk1pxi7'),
                        'type'      => Controls_Manager::COLOR,
                        'default'   => Utils::get_module_field($default_arr, 'item_design_gradient_to_color', ''),
                        'condition' => [
                            'item_design_fill_type' => 'gradient',
                        ],
                    ],
                ],
            
                // Gradient Opacity From
                'item_design_gradient_opacity_from' => [
                    'type' => 'fill',
                    'data' => [
                        'label'   => esc_html__('Gradient Opacity From', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'item_design_gradient_opacity_from', 0.6),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'item_design_fill_type' => 'gradient',
                        ],
                    ],
                ],

                // Gradient Opacity To
                'item_design_gradient_opacity_to' => [
                    'type' => 'fill',
                    'data' => [
                        'label'   => esc_html__('Gradient Opacity To', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'item_design_gradient_opacity_to', 0.3),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 0,
                                'max'  => 1,
                                'step' => 0.1,
                            ],
                        ],
                        'condition' => [
                            'item_design_fill_type' => 'gradient',
                        ],
                    ],
                ],
            
                // Stroke Curve Type
                'item_design_stroke_curve_type' => [
                    'type' => 'stroke',
                    'data' => [
                        'label'   => esc_html__('Stroke Curve Type', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'item_design_stroke_curve_type', 'smooth'),
                        'options' => [
                            'straight'       => esc_html__('Straight', 'c5tgk1pxi7'),
                            'smooth'         => esc_html__('Smooth', 'c5tgk1pxi7'),
                            'monotoneCubic'  => esc_html__('Monotone Cubic', 'c5tgk1pxi7'),
                            'stepline'       => esc_html__('Stepline', 'c5tgk1pxi7'),
                        ],
                    ],
                ],
            
                // Marker Shape
                'item_design_marker_shape' => [
                    'type' => 'stroke',
                    'data' => [
                        'label'   => esc_html__('Marker Shape', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => Utils::get_module_field($default_arr, 'item_design_marker_shape', 'circle'),
                        'options' => [
                            'circle'    => esc_html__('Circle', 'c5tgk1pxi7'),
                            'square'    => esc_html__('Square', 'c5tgk1pxi7'),
                            'line'      => esc_html__('Line', 'c5tgk1pxi7'),
                            'plus'      => esc_html__('Plus', 'c5tgk1pxi7'),
                            'cross'     => esc_html__('Cross', 'c5tgk1pxi7'),
                            'star'      => esc_html__('Star', 'c5tgk1pxi7'),
                            'sparkle'   => esc_html__('Sparkle', 'c5tgk1pxi7'),
                            'diamond'   => esc_html__('Diamond', 'c5tgk1pxi7'),
                            'triangle'  => esc_html__('Triangle', 'c5tgk1pxi7'),
                        ],
                    ],
                ],
            
                // Marker Size
                'item_design_marker_size' => [
                    'type' => 'stroke',
                    'data' => [
                        'label'   => esc_html__('Marker Size', 'c5tgk1pxi7'),
                        'type'    => Controls_Manager::SLIDER,
                        'default' => [
                            'size' => Utils::get_module_field($default_arr, 'item_design_marker_size', 6),
                        ],
                        'range'   => [
                            'px' => [
                                'min'  => 1,
                                'max'  => 100,
                                'step' => 1,
                            ],
                        ],
                    ],
                ],

            ];


            // update
            if($chart_type === 'line') {
                $controls['item_design_stroke_width']['data']['label'] = esc_html__( 'Item Width', 'c5tgk1pxi7' );
            }

            // remove
            if(in_array($chart_type, ['line', 'scatter'])) {
                unset($controls['item_design_stroke_color']);
            }

            if($chart_type === 'treemap') {
                unset($controls['item_design_fill_type']);
                unset($controls['item_design_pattern']);
                unset($controls['item_design_image']);
                unset($controls['item_design_stroke_curve_type']);
            }


            if(!in_array($chart_type, ['line', 'area', 'scatter', 'radar'])) {

                unset($controls['item_design_stroke_width']);
                unset($controls['item_design_marker_shape']);
                unset($controls['item_design_marker_size']);
                unset($controls['item_design_stroke_curve_type']);
            }


            // if($chart_type !== 'area') {
            //     unset($controls['item_design_marker_color']);
            // }

            if(!in_array($chart_type, ['area', 'radar'])) {
                unset($controls['item_design_marker_color']);
            }


            return $controls;
           
        }


    }

endif;
