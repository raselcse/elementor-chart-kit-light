<?php

// TEMP_7rt

namespace C5Tgk1PxI7\Includes;

if (!trait_exists('Module_Get_Fields')):

    trait  Module_Get_Fields {


        public function get_parent_chart_xaxis_value($props, $defaults = array()) {

            // $x_axis_values_txt = Utils::get_txt_input($props, 'x_axis_values', '[]', $defaults);
            $x_axis_values_txt = Utils::get_txt_input($props, 'x_axis_values', '["Jan","Feb","Mar"]', $defaults);
            $x_axis_values_date = Utils::get_txt_input($props, 'x_axis_values_date', '["2024-01-01 10:00","2024-02-01 10:00","2024-03-01 10:00"]', $defaults);

            $date_enabled = false;
            // $date_enabled = Utils::get_bol_input($props, 'x_axis_date_type_enable');

            $xaxis_list = $x_axis_values_txt;
            if($date_enabled) {
                $xaxis_list = $x_axis_values_date;
            }

            return esc_attr($xaxis_list);

        }


        public function get_parent_chart_data_settings($props, $defaults = array(), $date_enabled = false) {

            $db_clm_x_str = '{}';
            if(array_key_exists('data_settings_db_x_axis_column', $props) && !empty($props['data_settings_db_x_axis_column'])) {
                $db_clm_x_str = $props['data_settings_db_x_axis_column'];
            }
            $db_clm_x_obj = json_decode($db_clm_x_str, true);

            $db_clm_y_str = '{}';
            if(array_key_exists('data_settings_db_y_axis_column', $props) && !empty($props['data_settings_db_y_axis_column'])) {
                $db_clm_y_str = $props['data_settings_db_y_axis_column'];
            }
            $db_clm_y_obj = json_decode($db_clm_y_str, true);


            return array(
                'chart_data_type' => Utils::get_txt_input($props, 'chart_data_type', 'custom', $defaults),
                'date_system_enabled' => $date_enabled,

                'x_axis_date_type_enable' => Utils::get_bol_input($props, 'x_axis_date_type_enable'),

                'google_sheet_id' => Utils::get_txt_input(
                    $props, 'google_sheet_id', 'https://docs.google.com/spreadsheets/d/1nVUrAPJ7oPmQMAq1QDvpTbDcQrgSdqaR2gQv-2RWnac/edit?gid=0', $defaults
                ),
                'google_sheet_x_axis_column_no' => Utils::get_int_input($props, 'google_sheet_x_axis_column_no', 1, $defaults),
                'google_sheet_y_axis_column_no' => Utils::get_int_input($props, 'google_sheet_y_axis_column_no', 4, $defaults),


                'rest_api_url' => Utils::get_txt_input($props, 'rest_api_url', 'https://fakestoreapi.com/products', $defaults),
                'rest_api_nested_property_enable' => Utils::get_bol_input($props, 'rest_api_nested_property_enable'),
                'rest_api_nested_property_separator' => Utils::get_txt_input($props, 'rest_api_nested_property_separator', '.', $defaults),
                'rest_api_data_is_on_property' => Utils::get_bol_input($props, 'rest_api_data_is_on_property'),
                'rest_api_data_property_name' => Utils::get_txt_input($props, 'rest_api_data_property_name', 'data', $defaults),
                'rest_api_x_axis_property' => Utils::get_txt_input($props, 'rest_api_x_axis_property', 'id', $defaults),
                'rest_api_y_axis_property' => Utils::get_txt_input($props, 'rest_api_y_axis_property', 'price', $defaults),


                'data_settings_csv_url' => isset($props['data_settings_csv_url']) && is_array($props['data_settings_csv_url']) && 
                array_key_exists('url', $props['data_settings_csv_url']) ? $props['data_settings_csv_url']['url'] : '',
                'data_settings_csv_separator' => Utils::get_txt_input($props, 'data_settings_csv_separator', ',', $defaults),
                'data_settings_csv_disable_header' => Utils::get_bol_input($props, 'data_settings_csv_disable_header'),
                'data_settings_csv_x_axis_name' => Utils::get_txt_input($props, 'data_settings_csv_x_axis_name', 'Brand', $defaults),
                'data_settings_csv_x_axis_no' => Utils::get_int_input($props, 'data_settings_csv_x_axis_no', 1, $defaults),
                'data_settings_csv_y_axis_name' => Utils::get_txt_input($props, 'data_settings_csv_y_axis_name', 'Asia', $defaults),
                'data_settings_csv_y_axis_no' => Utils::get_int_input($props, 'data_settings_csv_y_axis_no', 4, $defaults),


                'data_settings_db_table' => Utils::get_txt_input($props, 'data_settings_db_table', '', $defaults),
                'data_settings_db_x_axis_column' => $db_clm_x_obj,
                'data_settings_db_y_axis_column' => $db_clm_y_obj,


                'data_settings_pagination_enable' => Utils::get_bol_input($props, 'data_settings_pagination_enable'),
                'data_settings_pagination_limit' => Utils::get_range_input($props, 'data_settings_pagination_limit', 10, $defaults),
                'data_settings_pagination_show_current_page' => Utils::get_bol_input($props, 'data_settings_pagination_show_current_page'),
                'data_settings_pagination_align' => Utils::get_txt_input($props, 'data_settings_pagination_align', 'center', $defaults),

            );
        }


        public function get_parent_chart_options($props, $defaults = array()) {

            return array(
                'height'             => Utils::get_range_input($props, 'chart_height', '0', $defaults, '', true),
                'width'              => Utils::get_range_input($props, 'chart_width', '100', $defaults, '%', true),
                'pie_donut_chart_hide_zeros' => Utils::get_bol_input($props, 'pie_donut_chart_hide_zeros'),

                'fetch_spinner_hide' => Utils::get_bol_input($props, 'fetch_spinner_hide'),
                'fetch_spinner_size' => Utils::get_range_input($props, 'fetch_spinner_size', '60', $defaults, 'px'),
                'fetch_spinner_border_width' => Utils::get_range_input($props, 'fetch_spinner_border_width', 3, $defaults),
                'fetch_spinner_color_top' => Utils::get_txt_input($props, 'fetch_spinner_color_top', '#2c3e50', $defaults),

                'responsive_width_tab' => Utils::get_range_input($props, 'responsive_width_tab', 900, $defaults),
                'responsive_width_mobile' => Utils::get_range_input($props, 'responsive_width_mobile', 500, $defaults),

            );
        }
        

        public function get_parent_datalable_options_ny($props, $defaults = array()) {

            return array(
                'data_label_enable' => Utils::get_bol_input($props, 'data_label_enable'),       
                // 'data_label_total_enable' => Utils::get_bol_input($props, 'data_label_total_enable'),
                // 'data_label_total_title' => Utils::get_txt_input($props, 'data_label_total_title', '', $defaults),
                // 'data_label_total_font_size' => Utils::get_int_input($props, 'data_label_total_font_size', 18, $defaults),
                // 'data_label_total_font_weight' => Utils::get_int_input($props, 'data_label_total_font_weight', 400, $defaults),
                // 'data_label_total_font_color' => Utils::get_txt_input($props, 'data_label_total_font_color', '#000', $defaults),
                'data_label_within_xy' => Utils::get_bol_input($props, 'data_label_within_xy'),
                'data_label_font_size' => Utils::get_range_input($props, 'data_label_font_size', 14, $defaults, '', true),
                'data_label_font_color' => Utils::get_txt_input($props, 'data_label_font_color', '#fff', $defaults),
                'data_label_font_weight' => Utils::get_txt_input($props, 'data_label_font_weight', 'bold', $defaults),
                'data_label_position' => Utils::get_txt_input($props, 'data_label_position', 'middle', $defaults),
                'data_label_position_column' => Utils::get_txt_input($props, 'data_label_position_column', 'center', $defaults),
                'data_label_offset_x' => Utils::get_range_input($props, 'data_label_offset_x', 0, $defaults, '', true),
                'data_label_offset_y' => Utils::get_range_input($props, 'data_label_offset_y', 0, $defaults, '', true),
                'data_label_background_enable' => Utils::get_bol_input($props, 'data_label_background_enable'),       
                'data_label_background_font_color' =>  Utils::get_txt_input($props, 'data_label_background_font_color', '', $defaults),
                'data_label_background_border_color' =>  Utils::get_txt_input($props, 'data_label_background_border_color', '', $defaults),
                'data_label_background_padding' => Utils::get_range_input($props, 'data_label_background_padding', 4, $defaults, '', true),
                'data_label_background_border_radius' => Utils::get_range_input($props, 'data_label_background_border_radius', 2, $defaults, '', true),
                'data_label_background_border_width' => Utils::get_range_input($props, 'data_label_background_border_width', 2, $defaults, '', true),
                'data_label_background_opacity' => Utils::get_range_input($props, 'data_label_background_opacity', 0.8, $defaults),
                'data_label_prefix' => Utils::get_txt_input($props, 'data_label_prefix', '', $defaults),
                'data_label_postfix' => Utils::get_txt_input($props, 'data_label_postfix', '', $defaults),
            );

        }

        public function get_parent_stroke_options($props, $defaults = array()) {
            return  array(
                'show_stroke'               => Utils::get_bol_input($props, 'show_stroke'),
                'stroke_curve_type'         => Utils::get_txt_input($props, 'stroke_curve_type', 'smooth', $defaults),
                'stroke_line_cap_type'      => Utils::get_txt_input($props, 'stroke_line_cap_type', 'butt', $defaults),
                'stroke_width'              =>  Utils::get_range_input($props, 'stroke_width', 1, $defaults, '', true),
                'stroke_dash_array'         =>  Utils::get_range_input($props, 'stroke_dash_array', 0, $defaults),
                'stroke_color'              =>  Utils::get_txt_input($props, 'stroke_color', '#000',  $defaults),
            );
        }

        public function get_parent_chart_designs_options($props, $defaults= array()){

            return array(
                'chart_design_fill_default_color' => Utils::get_txt_input($props, 'chart_design_fill_default_color', '#008ffb', $defaults ),
                'chart_design_fill_opacity' =>  Utils::get_range_input($props, 'chart_design_fill_opacity', 1, $defaults),
                'chart_design_fill_img_width' => Utils::get_range_input($props, 'chart_design_fill_img_width', 30, $defaults ),
                'chart_design_fill_img_height' => Utils::get_range_input($props, 'chart_design_fill_img_height', 30, $defaults ),
                'chart_design_fill_gradient_shade' => Utils::get_txt_input($props, 'chart_design_fill_gradient_shade', 'light', $defaults ),
                'chart_design_fill_gradient_type' => Utils::get_txt_input($props, 'chart_design_fill_gradient_type', 'horizontal', $defaults ),
                'chart_design_fill_gradient_shade_intensity' => Utils::get_range_input($props, 'chart_design_fill_gradient_shade_intensity', 0.5, $defaults ),
                'chart_design_fill_gradient_stops_1' => Utils::get_range_input($props, 'chart_design_fill_gradient_stops_1', 0, $defaults ),
                'chart_design_fill_gradient_stops_2' => Utils::get_range_input($props, 'chart_design_fill_gradient_stops_2', 50, $defaults ),
                'chart_design_fill_gradient_stops_3' => Utils::get_range_input($props, 'chart_design_fill_gradient_stops_3', 100, $defaults ),

                'chart_design_theme_enable'     => Utils::get_bol_input($props, 'chart_design_theme_enable'),
                'chart_design_theme_use_theme_color'     => Utils::get_bol_input($props, 'chart_design_theme_use_theme_color'),
                'chart_design_theme_mode'          => Utils::get_txt_input($props, 'chart_design_theme_mode', 'light', $defaults), 
                'chart_design_theme_palette'          => Utils::get_txt_input($props, 'chart_design_theme_palette', 'palette1', $defaults), 
                'chart_design_theme_monochrome_enable'     => Utils::get_bol_input($props, 'chart_design_theme_monochrome_enable'),
                'chart_design_monochrome_color'          => Utils::get_txt_input($props, 'chart_design_monochrome_color', '#0c71c3', $defaults), 
                'chart_design_theme_monochrome_shade'          => Utils::get_txt_input($props, 'chart_design_theme_monochrome_shade', 'light', $defaults), 
                'chart_design_theme_monochrome_intensity'    =>  Utils::get_range_input($props, 'chart_design_theme_monochrome_intensity', 0.5, $defaults),
                'chart_design_background_color'    =>  Utils::get_txt_input($props, 'chart_design_background_color', '', $defaults),
            );
        }

        public Function get_parent_theme_options($props, $defaults= array()){
            return array(
                'theme_enable'                => Utils::get_bol_input($props, 'theme_enable'),
                'theme_mode'                  => Utils::get_txt_input($props, 'theme_mode', 'light', $defaults), 
                'theme_palette'               => Utils::get_txt_input($props, 'theme_palette', 'palette1', $defaults), 
                'theme_monochrome_enable'     => Utils::get_bol_input($props, 'theme_monochrome_enable'),
                'theme_monochrome_color'      => Utils::get_txt_input($props, 'theme_monochrome_color', '#0c71c3', $defaults), 
                'theme_monochrome_shade'      => Utils::get_txt_input($props, 'theme_monochrome_shade', 'light', $defaults), 
                'theme_monochrome_intensity'  =>  Utils::get_int_input($props, 'theme_monochrome_intensity', 0.5, $defaults),
            );  
        }

        public function get_parent_column_options($props, $defaults = array()) {

            return array(
                'column_radius' => Utils::get_range_input($props, 'column_radius', 0, $defaults, '', true),
                'column_item_width'  => Utils::get_range_input($props, 'column_item_width', '55', $defaults, '%', true),
                'bar_item_height'  => Utils::get_range_input($props, 'bar_item_height', '98', $defaults, '%', true),
                'use_stacked_columns' =>  Utils::get_bol_input($props, 'use_stacked_columns'),
                'stacked_column_100' => Utils::get_bol_input($props, 'stacked_column_100'),
                'column_radius_application'  => Utils::get_txt_input($props, 'column_radius_application', 'around', $defaults),
                'column_item_hide_zeros' => Utils::get_bol_input($props, 'column_item_hide_zeros'),
                'stacked_column_radius_application'  => Utils::get_txt_input($props, 'stacked_column_radius_application', 'all', $defaults),
            );
        }


        public function get_parent_color_scale_range($props) {

            $color_range_str = '{}';


            if(array_key_exists('color_scale_range_list', $props) && !empty($props['color_scale_range_list'])) {
                $color_range_str = $props['color_scale_range_list'];
            }

            $color_range_obj = json_decode($color_range_str, true);

            return array( 
                'color_scale_range_enable'  => Utils::get_bol_input($props, 'color_scale_range_enable'),
                'color_scale_range_list'    => $color_range_obj
            );
        }


        public function get_parent_toolbar_options($props, $defaults = array()) {
            return array( 
             
                'use_toolbar'       => Utils::get_bol_input($props, 'use_toolbar'),
                'toolbar_download'  => Utils::get_bol_input($props, 'toolbar_download'),
                'toolbar_selection' => Utils::get_bol_input($props, 'toolbar_selection'),
                'use_toolbar_zoom'  => Utils::get_bol_input($props, 'use_toolbar_zoom'),
                'toolbar_zoom_in'   => Utils::get_bol_input($props, 'toolbar_zoom_in'),
                'toolbar_zoom_out'  => Utils::get_bol_input($props, 'toolbar_zoom_out'),
                'toolbar_pen'       => Utils::get_bol_input($props, 'toolbar_pen'),
                'toolbar_reset'     => Utils::get_bol_input($props, 'toolbar_reset'),
                'show_stacked'      => Utils::get_bol_input($props, 'show_stacked'),
                'use_zoom'          => Utils::get_bol_input($props, 'use_zoom'),
            );
        }

        public function get_parent_title_options($props, $defaults = array()) {
            return array(
                'use_title'         => Utils::get_bol_input($props, 'use_title'),
                'title_text'        => Utils::get_txt_input($props, 'title_text', 'Fifa worlds cup winners', $defaults),
                'title_align'       => Utils::get_txt_input($props, 'title_align', 'center', $defaults, true),
                'title_offset_x'    => Utils::get_range_input($props, 'title_offset_x', 0, $defaults),
                'title_offset_y'    => Utils::get_range_input($props, 'title_offset_y', 0, $defaults),
                'title_margin'      => Utils::get_range_input($props, 'title_margin', 0, $defaults),
                'title_font_size'   => Utils::get_range_input($props, 'title_font_size', 14, $defaults, '', true),
                'title_color'       => Utils::get_txt_input($props, 'title_color', '', $defaults),
                'title_font_weight' => Utils::get_range_input($props, 'title_font_weight', 400, $defaults, '', true),
            );
        }

        
        public function get_parent_animation_options($props, $defaults = array()) {
            return array(
                'enable_animation'           =>Utils::get_bol_input($props, 'enable_animation'),
                'timing_function_type'       =>Utils::get_txt_input($props, 'timing_function_type', 'easeinout', $defaults),
                'animation_speed'            =>Utils::get_int_input($props, 'animation_speed', 800, $defaults),
                'enable_gradually_animation' =>Utils::get_bol_input($props, 'enable_gradually_animation'),
                'gradually_animation_delay'      =>Utils::get_int_input($props, 'gradually_animation_delay', 150, $defaults),
                'enable_dynamic_animation'      =>Utils::get_bol_input($props, 'enable_dynamic_animation'),
                'dynamic_animation_speed'      =>Utils::get_int_input($props, 'dynamic_animation_speed', 350, $defaults),
            );
        }


        public function get_parent_yaxis_options($props, $defaults = array()) {
            return array(
                'y_axis_enable' =>  Utils::get_bol_input($props, 'y_axis_enable'),
                'y_axis_show_always' =>  Utils::get_bol_input($props, 'y_axis_show_always'),
                'y_axis_opposite' =>  Utils::get_bol_input($props, 'y_axis_opposite'),
                'y_axis_reversed' =>  Utils::get_bol_input($props, 'y_axis_reversed'),
                'y_axis_min' =>  Utils::get_range_input($props, 'y_axis_min', null , $defaults),
                'y_axis_max' =>  Utils::get_range_input($props, 'y_axis_max', null, $defaults),
                'y_axis_step_size' =>  Utils::get_range_input($props, 'y_axis_step_size', null, $defaults, '', true),
                'y_axis_title_show' =>  Utils::get_bol_input($props, 'y_axis_title_show'),
                'y_axis_title_text'  => Utils::get_txt_input($props, 'y_axis_title_text', 'Speed (km/h)'),
                'y_axis_title_font_color'  => Utils::get_txt_input($props, 'y_axis_title_font_color', ''),
                'y_axis_title_font_size'  => Utils::get_range_input($props, 'y_axis_title_font_size', '14', $defaults, 'px', true),
                'y_axis_title_font_weight' =>  Utils::get_range_input($props, 'y_axis_title_font_weight', 400, $defaults),
                'y_axis_title_rotate' =>  Utils::get_range_input($props, 'y_axis_title_rotate', -90),
                'y_axis_label_show' =>  Utils::get_bol_input($props, 'y_axis_label_show'),
                'y_axis_label_align'  => Utils::get_txt_input($props, 'y_axis_label_align', 'right'),
                'y_axis_label_font_color'  => Utils::get_txt_input($props, 'y_axis_label_font_color'),
                'y_axis_label_font_size'  => Utils::get_range_input($props, 'y_axis_label_font_size', '12', $defaults, 'px', true),
                'y_axis_label_font_weight' =>  Utils::get_range_input($props, 'y_axis_label_font_weight', 400, $defaults, '', true),
                'y_axis_label_rotate' =>  Utils::get_range_input($props, 'y_axis_label_rotate', 0),
                'y_axis_border_show' =>  Utils::get_bol_input($props, 'y_axis_border_show'),
                'y_axis_border_font_color'  => Utils::get_txt_input($props, 'y_axis_border_font_color', '#ccc'),
                'y_axis_ticks_show' =>  Utils::get_bol_input($props, 'y_axis_ticks_show'),
                'y_axis_ticks_border_type' =>  Utils::get_txt_input($props, 'y_axis_ticks_border_type', 'solid'),
                'y_axis_ticks_color' =>  Utils::get_txt_input($props, 'y_axis_ticks_color'),
                'y_axis_ticks_width' =>  Utils::get_range_input($props, 'y_axis_ticks_width', 4, $defaults, '', true),
                'y_axis_tooltip_show' =>  Utils::get_bol_input($props, 'y_axis_tooltip_show'),
                'y_axis_tooltip_font_color' =>  Utils::get_txt_input($props, 'y_axis_tooltip_font_color'),
                'y_axis_tooltip_font_size' =>  Utils::get_txt_input($props, 'y_axis_tooltip_font_size', '14px'),
                'y_axis_tooltip_font_weight' =>  Utils::get_range_input($props, 'y_axis_tooltip_font_weight', 400),
                'y_axis_crosshairs_show' =>  Utils::get_bol_input($props, 'y_axis_crosshairs_show'),
                'y_axis_crosshairs_position_type' =>  Utils::get_txt_input($props, 'y_axis_crosshairs_position_type', 'front'),
                'y_axis_crosshairs_stroke_color' =>  Utils::get_txt_input($props, 'y_axis_crosshairs_stroke_color', '#454545'),
                'y_axis_crosshairs_stroke_width' =>  Utils::get_range_input($props, 'y_axis_crosshairs_stroke_width', 4),
                'y_axis_crosshairs_stroke_dash_array' =>  Utils::get_range_input($props, 'y_axis_crosshairs_stroke_dash_array', 0)

            );
        }


        public function get_parent_legend_options($props, $defaults = array()) {
            return array(
                'enable_legend'             => Utils::get_bol_input($props, 'enable_legend'),
                'legend_position'           => Utils::get_txt_input($props, 'legend_position', 'bottom'),
                'legend_horizontal_align'   =>  Utils::get_txt_input($props, 'legend_horizontal_align', 'center'),
                'legend_inverse_order'        => Utils::get_bol_input($props, 'legend_inverse_order'),
                'legend_font_size'            => Utils::get_range_input($props, 'legend_font_size', 14, $defaults, '', true),
                'legend_level_color'          => Utils::get_txt_input($props, 'legend_level_color'),
                'use_series_color_for_legend' => Utils::get_bol_input($props, 'use_series_color_for_legend'),
                'legend_marker_size'        => Utils::get_range_input($props, 'legend_marker_size', 6, $defaults, '', true),
                'legend_marker_color'       => Utils::get_txt_input($props, 'legend_marker_color'),
                'legend_marker_offset_x'        => Utils::get_range_input($props, 'legend_marker_offset_x', 0),
                'legend_marker_offset_y'        => Utils::get_range_input($props, 'legend_marker_offset_y', 0),
                'legend_marker_shape'       => Utils::get_txt_input($props, 'legend_marker_shape', 'round'),
                'legend_offset_x'           => Utils::get_range_input($props, 'legend_offset_x', 0),
                'legend_offset_y'           => Utils::get_range_input($props, 'legend_offset_y', 0),
                'legend_item_margin_x'       => Utils::get_range_input($props, 'legend_item_margin_x', 6),
                'legend_item_margin_y'       => Utils::get_range_input($props, 'legend_item_margin_y', 6, $defaults, '', true),
            );
        }


        public function get_parent_dropshadow_options($props, $defaults = array()) {
            return array(
                'dropshadow_enabled'        => Utils::get_bol_input($props, 'dropshadow_enabled'),
                'dropshadow_position_top'   =>  Utils::get_range_input($props, 'dropshadow_position_top', 1, $defaults),
                'dropshadow_position_left'   =>  Utils::get_range_input($props, 'dropshadow_position_left', 1, $defaults),
                'dropshadow_blur'   =>  Utils::get_range_input($props, 'dropshadow_blur', 1, $defaults),
                'dropshadow_color'   =>  Utils::get_txt_input($props, 'dropshadow_color', '#000', $defaults),
                'dropshadow_opacity'   =>  Utils::get_range_input($props, 'dropshadow_opacity', 1, $defaults),
            );
        }


        public function get_parent_xaxis_options($props, $defaults = array()) {
            return array(
                'x_axis_position' =>  Utils::get_txt_input($props, 'x_axis_position', 'bottom', $defaults),
                'x_axis_tick_placement' =>  Utils::get_txt_input($props, 'x_axis_tick_placement', 'on', $defaults),
                'x_axis_enable_custom_step'  => Utils::get_bol_input($props, 'x_axis_enable_custom_step'),
                'x_axis_step_size'  => Utils::get_range_input($props, 'x_axis_step_size', 5, $defaults, ''),
                'x_axis_decimals_front'  => Utils::get_range_input($props, 'x_axis_decimals_front', 0, $defaults, '', true),
                'x_axis_offset_y'  => Utils::get_range_input($props, 'x_axis_offset_y', 0, $defaults, '', true),
                'x_axis_offset_x'  => Utils::get_range_input($props, 'x_axis_offset_x', 0, $defaults, '', true),
                'x_axis_label_show' =>  Utils::get_bol_input($props, 'x_axis_label_show'),
                'x_axis_label_font_color'  => Utils::get_txt_input($props, 'x_axis_label_font_color', '', $defaults),
                'x_axis_label_font_size'  => Utils::get_range_input($props, 'x_axis_label_font_size', 12, $defaults, 'px', true),
                'x_axis_label_font_weight' =>  Utils::get_range_input($props, 'x_axis_label_font_weight', 400, $defaults, '', true),
                'x_axis_label_rotate' =>  Utils::get_range_input($props, 'x_axis_label_rotate', 0, $defaults, '', true),
                'x_axis_lable_always_rotate' =>  Utils::get_bol_input($props, 'x_axis_lable_always_rotate'),
                'x_axis_label_hide_overlapp' =>  Utils::get_bol_input($props, 'x_axis_label_hide_overlapp'),
                'x_axis_label_show_duplicate' =>  Utils::get_bol_input($props, 'x_axis_label_show_duplicate'),
                'x_axis_label_trim_enabled' =>  Utils::get_bol_input($props, 'x_axis_label_trim_enabled'),
                'x_axis_lable_offset_x' =>  Utils::get_range_input($props, 'x_axis_lable_offset_x', 0, $defaults, ''),
                'x_axis_label_offset_y' =>  Utils::get_range_input($props, 'x_axis_label_offset_y', 0, $defaults, ''),
                'x_axis_title_show' =>  Utils::get_bol_input($props, 'x_axis_title_show'),
                'x_axis_title_text'  => Utils::get_txt_input($props, 'x_axis_title_text', 'Car brands', $defaults),
                'x_axis_title_font_color'  => Utils::get_txt_input($props, 'x_axis_title_font_color', '#000', $defaults),
                'x_axis_title_font_size'  => Utils::get_range_input($props, 'x_axis_title_font_size', '14px', $defaults, 'px', true),
                'x_axis_title_font_weight' =>  Utils::get_range_input($props, 'x_axis_title_font_weight', 400, $defaults, '', true),
                'x_axis_border_show' =>  Utils::get_bol_input($props, 'x_axis_border_show'),
                'x_axis_border_color'  => Utils::get_txt_input($props, 'x_axis_border_color', '#000', $defaults),
                'x_axis_ticks_show' =>  Utils::get_bol_input($props, 'x_axis_ticks_show'),
                'x_axis_ticks_border_type' =>  Utils::get_txt_input($props, 'x_axis_ticks_border_type', 'solid', $defaults),
                'x_axis_ticks_color' =>  Utils::get_txt_input($props, 'x_axis_ticks_color', '#000', $defaults),
                'x_axis_ticks_height' =>  Utils::get_range_input($props, 'x_axis_ticks_height', 4, $defaults, '', true),
                'x_axis_tooltip_show' =>  Utils::get_bol_input($props, 'x_axis_tooltip_show'),
                'x_axis_tooltip_font_color' =>  Utils::get_txt_input($props, 'x_axis_tooltip_font_color', '', $defaults),
                'x_axis_tooltip_font_size' =>  Utils::get_txt_input($props, 'x_axis_tooltip_font_size', '12px', $defaults),
                'x_axis_crosshairs_show' =>  Utils::get_bol_input($props, 'x_axis_crosshairs_show'),
                'x_axis_crosshairs_position_type' =>  Utils::get_txt_input($props, 'x_axis_crosshairs_position_type', 'front', $defaults),
                'x_axis_crosshairs_stroke_color' =>  Utils::get_txt_input($props, 'x_axis_crosshairs_stroke_color', '', $defaults),
                'x_axis_crosshairs_stroke_width' =>  Utils::get_range_input($props, 'x_axis_crosshairs_stroke_width', 4,  $defaults),
                'x_axis_crosshairs_stroke_dash_array' =>  Utils::get_range_input($props, 'x_axis_crosshairs_stroke_dash_array', 0, $defaults),
            );
        }


        public function get_parent_pie_plot_options($props, $defaults = array()) {

            $options = array(
                'plot_option_start_angle'     => Utils::get_range_input($props, 'plot_option_start_angle', 0, $defaults),
                'plot_option_end_angle'       => Utils::get_range_input($props, 'plot_option_end_angle', 360, $defaults),
                'plot_option_offset_x'        => Utils::get_range_input($props, 'plot_option_offset_x', 0, $defaults),
                'plot_option_offset_y'        => Utils::get_range_input($props, 'plot_option_offset_y', 0, $defaults),
            );

            return array_merge($options, $this->get_parent_pie_plot_datalabel_option($props, $defaults));
        }

        public function get_parent_pie_plot_datalabel_option($props, $defaults = array()) {
            return array(
                'plot_option_label_enable' => Utils::get_bol_input($props, 'plot_option_label_enable'),
                'plot_option_label_name_enable' => Utils::get_bol_input($props, 'plot_option_label_name_enable'),
                'plot_option_label_name_font_size' => Utils::get_range_input($props, 'plot_option_label_name_font_size', 18, $defaults, '', true),
                'plot_option_label_name_font_color' => Utils::get_txt_input($props, 'plot_option_label_name_font_color', '', $defaults),
                'plot_option_label_name_font_weight' => Utils::get_range_input($props, 'plot_option_label_name_font_weight', 400, $defaults),
                'plot_option_label_name_offset_y' => Utils::get_range_input($props, 'plot_option_label_name_offset_y', 0, $defaults, '', true),
                'plot_option_label_value_enable' => Utils::get_bol_input($props, 'plot_option_label_value_enable'),
                'plot_option_label_value_font_size' => Utils::get_range_input($props, 'plot_option_label_value_font_size', 18, $defaults, '', true),
                'plot_option_label_value_font_color' => Utils::get_txt_input($props, 'plot_option_label_value_font_color', '', $defaults),
                'plot_option_label_value_font_weight' => Utils::get_range_input($props, 'plot_option_label_value_font_weight', 400, $defaults),
                'plot_option_label_value_offset_y' => Utils::get_range_input($props, 'plot_option_label_value_offset_y', 15, $defaults, '', true),
                'plot_option_label_total_enable' => Utils::get_bol_input($props, 'plot_option_label_total_enable'),
                'plot_option_label_total_title' => Utils::get_txt_input($props, 'plot_option_label_total_title', '', $defaults),
                'plot_option_label_total_font_size' => Utils::get_range_input($props, 'plot_option_label_total_font_size', 18, $defaults, '', true),
                'plot_option_label_total_font_color' => Utils::get_txt_input($props, 'plot_option_label_total_font_color', '#000', $defaults),
                'plot_option_label_total_font_weight' => Utils::get_range_input($props, 'plot_option_label_total_font_weight', 400, $defaults),

            );

        }

        public function get_parent_polar_plot_options($props, $defaults = array()) {
            return array(
                'plot_option_enable'            => Utils::get_bol_input($props, 'plot_option_enable'),
                'plot_option_ring_width'        => Utils::get_range_input($props, 'plot_option_ring_width', 1, $defaults, '', true),
                'plot_option_ring_color'        => Utils::get_txt_input($props, 'plot_option_ring_color', '#e8e8e8', $defaults),
                'plot_option_spoke_width'       => Utils::get_range_input($props, 'plot_option_spoke_width', 1, $defaults),
                'plot_option_spoke_color'       => Utils::get_txt_input($props, 'plot_option_spoke_color', '#e8e8e8', $defaults),
            );
        }


        public function get_parent_radial_plot_options($props, $defaults = array()) {
            $options = array(
                // 'plot_option_enable' => Utils::get_bol_input($props, 'plot_option_enable'),
                'plot_option_inverse_order_enable' => Utils::get_bol_input($props, 'plot_option_inverse_order_enable'),
                'plot_option_start_angle'        => Utils::get_range_input($props, 'plot_option_start_angle', 0, $defaults),
                'plot_option_end_angle'        => Utils::get_range_input($props, 'plot_option_end_angle', 360, $defaults),
                'plot_option_offset_x'        => Utils::get_range_input($props, 'plot_option_offset_x', 0, $defaults),
                'plot_option_offset_y'        => Utils::get_range_input($props, 'plot_option_offset_y', 0, $defaults),
                'plot_option_hollow_enable' => Utils::get_bol_input($props, 'plot_option_hollow_enable'),
                'plot_option_hollow_margin'        => Utils::get_range_input($props, 'plot_option_hollow_margin', 5, $defaults),
                'plot_option_hollow_size'        => Utils::get_range_input($props, 'plot_option_hollow_size', '50', $defaults, '%'),
                'plot_option_hollow_background'        => Utils::get_txt_input($props, 'plot_option_hollow_background', '', $defaults),
                'plot_option_hollow_image_src'        => Utils::get_txt_input($props, 'plot_option_hollow_image_src', '', $defaults),
                'plot_option_hollow_image_width'        => Utils::get_range_input($props, 'plot_option_hollow_image_width', 150, $defaults),
                'plot_option_hollow_image_height'        => Utils::get_range_input($props, 'plot_option_hollow_image_height', 150, $defaults),
                'plot_option_hollow_image_offset_x'        => Utils::get_range_input($props, 'plot_option_hollow_image_offset_x', 0, $defaults),
                'plot_option_hollow_image_offset_y'        => Utils::get_range_input($props, 'plot_option_hollow_image_offset_y', 0, $defaults),
                'plot_option_hollow_image_clip_enable'     => Utils::get_bol_input($props, 'plot_option_hollow_image_clip_enable'),
                'plot_option_hollow_position'        => Utils::get_txt_input($props, 'plot_option_hollow_position', 'front', $defaults),
                'plot_option_track_enable'     => Utils::get_bol_input($props, 'plot_option_track_enable'),
                'plot_option_track_background'        => Utils::get_txt_input($props, 'plot_option_track_background', '#f2f2f2', $defaults),
                'plot_option_track_stroke_width'        => Utils::get_range_input($props, 'plot_option_track_stroke_width', '97', $defaults, '%'),
                'plot_option_track_stroke_opacity'        => Utils::get_range_input($props, 'plot_option_track_stroke_opacity', 1, $defaults),
                'plot_option_track_margin'        => Utils::get_range_input($props, 'plot_option_track_margin', 5, $defaults),
            );
            return array_merge($options, $this->get_parent_pie_plot_datalabel_option($props, $defaults));

        }


        public function get_parent_nodata_options($props, $defaults = array()) {
            return array(
                'nodata_text'        => Utils::get_txt_input($props, 'nodata_text', 'No Data available', $defaults),
                'nodata_font_size'   => Utils::get_range_input($props, 'nodata_font_size', 14, $defaults, '', true),
                'nodata_color'       => Utils::get_txt_input($props, 'nodata_color', '', $defaults),
                'nodata_align'       => Utils::get_txt_input($props, 'nodata_align', 'center', $defaults),
                'nodata_align_vertical'  => Utils::get_txt_input($props, 'nodata_align_vertical', 'middle', $defaults),
                'nodata_offset_x'    => Utils::get_range_input($props, 'nodata_offset_x', 0, $defaults),
                'nodata_offset_y'    => Utils::get_range_input($props, 'nodata_offset_y', 0, $defaults),
            );
        }


        public Function get_parent_marker_options_ny($props, $defaults= array()){
            return array(
                'marker_enabled'     => Utils::get_bol_input($props, 'marker_enabled'),
                'marker_size'          => Utils::get_range_input($props, 'marker_size', 6, $defaults), 
                'marker_hover_size'    =>  Utils::get_range_input($props, 'marker_hover_size', 8, $defaults),
                'marker_color'         => Utils::get_txt_input($props, 'marker_color', '#fff'),
                'marker_shape'         =>  Utils::get_txt_input($props, 'marker_shape', 'circle', $defaults),
                'marker_opacity'    =>  Utils::get_range_input($props, 'marker_opacity', 1, $defaults),
                'marker_offset_x'    =>  Utils::get_range_input($props, 'marker_offset_x', 1, $defaults),
                'marker_offset_y'    =>  Utils::get_range_input($props, 'marker_offset_y', 1, $defaults),
            );  
        }


        public Function get_parent_radar_plot_options($props, $defaults= array()){
            return array(
                'plot_option_enable'        => Utils::get_bol_input($props, 'plot_option_enable'),
                'plot_option_polygon_size'  => Utils::get_range_input($props, 'plot_option_polygon_size', 0, $defaults), 
                'plot_option_polygon_offset_x' => Utils::get_range_input($props, 'plot_option_polygon_offset_x', 0, $defaults),
                'plot_option_polygon_offset_y'    =>  Utils::get_range_input($props, 'plot_option_polygon_offset_y', 0, $defaults),
                'plot_option_polygon_stroke_width' =>  Utils::get_range_input($props, 'plot_option_polygon_stroke_width', 1 , $defaults),
                'plot_option_polygon_stroke_color'=> Utils::get_txt_input($props, 'plot_option_polygon_stroke_color', '#775DD0' , $defaults),
                'plot_option_polygon_connector_color' => Utils::get_txt_input($props, 'plot_option_polygon_connector_color', '#775DD0' , $defaults),
                'plot_option_polygon_fill_1_color'=> Utils::get_txt_input($props, 'plot_option_polygon_fill_1_color', '#fff' , $defaults),
                'plot_option_polygon_fill_2_color'=> Utils::get_txt_input($props, 'plot_option_polygon_fill_2_color', '#fff' , $defaults),
            );
        }



        public function get_parent_heatmap_plot_options($props, $defaults= array()){
            return array(
                'plot_option_radius'        => Utils::get_range_input($props, 'plot_option_radius', 0, $defaults),
                'plot_option_shade_enable' => Utils::get_bol_input($props, 'plot_option_shade_enable'),
                'plot_option_shade_intensity'        => Utils::get_range_input($props, 'plot_option_shade_intensity', 0.5, $defaults),
                'plot_option_shade_reverse_negative_enable' => Utils::get_bol_input($props, 'plot_option_shade_reverse_negative_enable'),
                'plot_option_distributed_enable' => Utils::get_bol_input($props, 'plot_option_distributed_enable'),
                'plot_option_fill_color_as_stroke_enable' => Utils::get_bol_input($props, 'plot_option_fill_color_as_stroke_enable'),
                'plot_option_inverse_enable' => Utils::get_bol_input($props, 'plot_option_inverse_enable'),
            );
        }


        // =======================================================================================================
        // ============================================== Childrens ==============================================

        public function get_child_column_data($props, $defaults= array(), $enable_date = false){

            $data_arr = '{"Jan":140,"Feb":50,"Mar":155}';

            if(array_key_exists('y_axis_values', $props)) {
                $data_arr = $props['y_axis_values'];
            }
            else if(array_key_exists('y_axis_values', $defaults)) {
                $data_arr = $defaults['y_axis_values'];
            }

            // if(!$data_arr) {

            //     if($enable_date === true) {
            //         $data_arr = '{"date":{"2024-01-01 10:00":140,"2024-02-01 10:00":50,"2024-03-01 10:00":155},"text":{"Jan":140,"Feb":50,"Mar":155}}';
            //     }
            //     else {
            //         $data_arr = '{"Jan":140,"Feb":50,"Mar":155}';
            //     }

            // }


            $data_arr_obj = json_decode($data_arr, true);


            $db_clm_str = '{}';
            if(array_key_exists('db_y_axis_column', $props) && !empty($props['db_y_axis_column'])) {
                $db_clm_str = $props['db_y_axis_column'];
            }
            $db_clm_obj = json_decode($db_clm_str, true);


            return array (
                'child_item_label'   => Utils::get_txt_input($props, 'item_label', 'Chart Item', $defaults),
                'item_chart_type' => Utils::get_txt_input($props, 'item_chart_type', 'column', $defaults),
                'y_axis_values'         => $data_arr_obj,
                'google_sheet_y_axis_column_no' => Utils::get_int_input($props, 'google_sheet_y_axis_column_no', 4, $defaults),
                'csv_y_axis_column_name' => Utils::get_txt_input($props, 'csv_y_axis_column_name', 'Asia', $defaults),
                'csv_y_axis_column_no' => Utils::get_int_input($props, 'csv_y_axis_column_no', 4, $defaults),
                'rest_api_y_axis_property' => Utils::get_txt_input($props, 'rest_api_y_axis_property', 'price', $defaults),
                'db_y_axis_column' => $db_clm_obj,
            );
        }


        public function get_child_pie_data($props, $defaults= array()){

            return array(
                'x_axis_item'            => Utils::get_txt_input($props, 'x_axis_item', 'Spain', $defaults),
                'y_axis_item'            => Utils::get_int_input($props, 'y_axis_item', 1, $defaults),
            );
        }


        public function get_child_item_design_option($props, $defaults= array()){

            return array(
                'item_design_font_color'        => Utils::get_txt_input($props, 'item_design_font_color', '', $defaults),
                'item_design_color'             => Utils::get_txt_input($props, 'item_design_color', '#40739e', $defaults),
                'item_design_stroke_color'      => Utils::get_txt_input($props, 'item_design_stroke_color', '', $defaults),
                'item_design_stroke_width'      => Utils::get_range_input($props, 'item_design_stroke_width', 2, $defaults),
                'item_design_fill_type'         => Utils::get_txt_input($props, 'item_design_fill_type', 'solid', $defaults),
                'item_design_pattern'           => Utils::get_txt_input($props, 'item_design_pattern', 'verticalLines', $defaults),
                'item_design_stroke_curve_type' => Utils::get_txt_input($props, 'item_design_stroke_curve_type', 'smooth', $defaults),
                'item_design_marker_shape'      => Utils::get_txt_input($props, 'item_design_marker_shape', 'circle', $defaults),
                'item_design_marker_size'       => Utils::get_range_input($props, 'item_design_marker_size', 6, $defaults),
                'item_design_marker_color'      => Utils::get_txt_input($props, 'item_design_marker_color', '', $defaults),
                'item_design_image'             => Utils::get_txt_input($props, 'item_design_image', 'https://img.freepik.com/free-vector/abstract-hand-painted-background_23-2148426729.jpg?semt=ais_hybrid', $defaults),
                'item_design_gradient_to_color'        => Utils::get_txt_input($props, 'item_design_gradient_to_color', '', $defaults),
                'item_design_gradient_opacity_from'    => Utils::get_range_input($props, 'item_design_gradient_opacity_from', 0.6, $defaults),
                'item_design_gradient_opacity_to'    => Utils::get_range_input($props, 'item_design_gradient_opacity_to', 0.3, $defaults),

            );
        }



        public function get_child_column_options($props, $defaults= array(), $enable_date = false) {

            $child_options = [];

            if(array_key_exists('child_options', $props) && is_array($props['child_options'])) {
                $child_options = $props['child_options'];
            }

            $child_items = [];

            foreach($child_options as $child_option) {

                array_push($child_items, array(
                    'data' => $this->get_child_column_data($child_option, $defaults, $enable_date),
                    'design' => $this->get_child_item_design_option($child_option, $defaults)
                ));


            }

            return wp_json_encode($child_items);

        }


        public function get_child_pie_options($props, $defaults= array(), $chartIndividual = null) {

            $child_options = [];

            if(array_key_exists('child_options', $props) && is_array($props['child_options'])) {
                $child_options = $props['child_options'];
            }

            $child_items = [];

            foreach($child_options as $child_option) {

                $item_data = [];

                if($chartIndividual === 'boxPlot') {
                    $item_data = array(
                        'x_axis_item'            => Utils::get_txt_input($child_option, 'x_axis_item', 'January', $defaults),
                        'y_axis_item_1'          => Utils::get_int_input($child_option, 'y_axis_item_1'),
                        'y_axis_item_2'          => Utils::get_int_input($child_option, 'y_axis_item_2'),
                        'y_axis_item_3'          => Utils::get_int_input($child_option, 'y_axis_item_3'),
                        'y_axis_item_4'          => Utils::get_int_input($child_option, 'y_axis_item_4'),
                        'y_axis_item_5'          => Utils::get_int_input($child_option, 'y_axis_item_5')
                    );
                }
                else if($chartIndividual === 'candlestick') {
                    $item_data = array(
                        'x_axis_item'            => Utils::get_txt_input($child_option, 'x_axis_item', '2024-01-01 12:00', $defaults),
                        'y_axis_item_1'          => Utils::get_int_input($child_option, 'y_axis_item_1', 6629), // 45
                        'y_axis_item_2'          => Utils::get_int_input($child_option, 'y_axis_item_2', 6650), // 30
                        'y_axis_item_3'          => Utils::get_int_input($child_option, 'y_axis_item_3', 6623), // 52
                        'y_axis_item_4'          => Utils::get_int_input($child_option, 'y_axis_item_4', 6633) // 37
                    );
                }
                else {
                    $item_data = $this->get_child_pie_data($child_option, $defaults);
                }

                array_push($child_items, array(
                    'data' => $item_data,
                    'design' => $this->get_child_item_design_option($child_option, $defaults)
                ));

            }

            return wp_json_encode($child_items);

        }



    }

endif;