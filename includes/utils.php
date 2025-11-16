<?php

namespace C5Tgk1PxI7\Includes;
use Exception;

if (!class_exists('\C5Tgk1PxI7\Includes\Utils')) :

    class Utils {


        public static function get_module_field($prop, $key, string $default = '')
        {
            return array_key_exists($key, $prop) ? $prop[$key] : $default;
        }

        public static function get_bol_input($prop, $key, string $compare = 'yes')
        {
            if (!array_key_exists($key, $prop)) return false;
            return isset($prop[$key]) && $prop[$key] === $compare ? true : false;
        }


        public static function get_txt_input($prop, $key, string $default = '', $default_arr = array(), $responsive = false)
        {


            // if (!array_key_exists($key, $prop)) return $default;
            // return isset($prop[$key]) && !empty($prop[$key]) ? esc_html($prop[$key]) : (array_key_exists($key, $default_arr) ? $default_arr[$key] : $default);


            if (!array_key_exists($key, $prop)) {

                $propValue = array_key_exists($key, $default_arr) ? $default_arr[$key] : $default;

                if(!$responsive) return $propValue;
                return [
                    'l' => $propValue, 
                    'm' => $propValue, 
                    's' => $propValue
                ];
            };


            $large = isset($prop[$key]) && !empty($prop[$key]) ? esc_html($prop[$key]) : (array_key_exists($key, $default_arr) ? $default_arr[$key] : $default);

            // if($key === 'x_axis_item') {
            //     echo '<pre>';
            //     var_dump($prop);
            //     echo '</pre>';
            //     echo '<br>';
            // }

            if(!$responsive) {
                return $large;
            }

            $medium = $large;
            $small = $medium;

            if(array_key_exists($key."_tablet", $prop) && !empty($prop[$key."_tablet"])) {
                $medium = esc_html($prop[$key."_tablet"]);
                $small = $medium;
            }

            if(array_key_exists($key."_mobile", $prop) && !empty($prop[$key."_mobile"])) {
                $small = esc_html($prop[$key."_mobile"]);
            }

            return [
                'l' => $large, 
                'm' => $medium, 
                's' => $small
            ];

        }


        public static function get_int_input($prop, $key, $default = 0, $default_arr = array(), $responsive = false)
        {
            // if (!array_key_exists($key, $prop)) return null;
            // return isset($prop[$key]) && $prop[$key] !== '' ? floatval($prop[$key]) : (array_key_exists($key, $default_arr) ? $default_arr[$key] : $default);

            if (!array_key_exists($key, $prop)) {

                $propValue = array_key_exists($key, $default_arr) ? $default_arr[$key] : $default;

                if(!$responsive) return null;
                return [
                    'l' => $propValue, 
                    'm' => $propValue, 
                    's' => $propValue
                ];
            };

            $large = isset($prop[$key]) && $prop[$key] !== '' ? floatval($prop[$key]) : (array_key_exists($key, $default_arr) ? $default_arr[$key] : $default);

            if(!$responsive) {
                return $large;
            }

            $medium = $large;
            $small = $medium;

            if(array_key_exists($key."_tablet", $prop) && !empty($prop[$key."_tablet"])) {
                $medium = floatval($prop[$key."_tablet"]);
                $small = $medium;
            }

            if(array_key_exists($key."_mobile", $prop) && !empty($prop[$key."_mobile"]) ) {
                $small = floatval($prop[$key."_mobile"]);
            }

            return [
                'l' => $large, 
                'm' => $medium, 
                's' => $small
            ];
        }

        public static function get_range_input($prop, $key, $default = 0, $default_arr = array(), $unit = '', $responsive = false)
        {

            // if (!array_key_exists($key, $prop)) return null;
            // if(isset($prop[$key]) && is_array($prop[$key])) {
            //     $unit_name = $prop[$key]['unit'];
            //     if($unit === false) return floatval($prop[$key]['size']);
            //     if($unit) $unit_name = $unit;
            //     return $prop[$key]['size'].$unit_name;
            // }
            // return $default;

            // if($key === 'chart_width') {
            //     echo '<pre>';
            //     var_dump($prop);
            //     echo '</pre>';
            //     echo '<br>';
            // }


            if (!array_key_exists($key, $prop)) {
                if(!$responsive) return null;
                return [
                    'l' => null, 
                    'm' => null, 
                    's' => null
                ];
            };


            $large = $default;

            if (isset($prop[$key]) && is_array($prop[$key]) &&  !empty($prop[$key]['size'])) {
                $unit_name = $prop[$key]['unit'];
                if (!$unit || empty($unit)) {
                    $large = floatval($prop[$key]['size']);
                }
                else {
                    $unit_name = $unit;
                    $large = floatval($prop[$key]['size']) . $unit_name;
                }
            }

            if(!$responsive) {
                return $large;
            }

            $medium = $large;
            $small = $medium;



            if (isset($prop[$key."_tablet"]) && is_array($prop[$key."_tablet"]) && !empty($prop[$key."_tablet"]['size']) ) {

                $unit_name = $prop[$key."_tablet"]['unit'];
                if (!$unit || empty($unit)) {
                    $medium = floatval($prop[$key."_tablet"]['size']);
                }
                else {
                    $unit_name = $unit;
                    $medium = floatval($prop[$key."_tablet"]['size']) . $unit_name;
                }

                $small = $medium;

            }


            if (isset($prop[$key."_mobile"]) && is_array($prop[$key."_mobile"]) && !empty($prop[$key."_mobile"]['size'])) {

                $unit_name = $prop[$key."_mobile"]['unit'];
                if (!$unit || empty($unit)) {
                    $small = floatval($prop[$key."_mobile"]['size']);
                }
                else {
                    $unit_name = $unit;
                    $small = floatval($prop[$key."_mobile"]['size']) . $unit_name;
                }
            }

            return [
                'l' => $large, 
                'm' => $medium, 
                's' => $small
            ];

        }


        public static function get_media_input($prop, $key, string $default = '', $default_arr = array())
        {


            // if (!array_key_exists($key, $prop)) return $default;
            // return isset($prop[$key]) && !empty($prop[$key]) ? esc_html($prop[$key]) : (array_key_exists($key, $default_arr) ? $default_arr[$key] : $default);

            $defalt_value = array_key_exists($key, $default_arr) ? $default_arr[$key] : $default;

            if (!array_key_exists($key, $prop)) {
                return $defalt_value;
            };

            $propValue = $prop[$key];

            if(!is_array($propValue)){
                return $defalt_value;
            }

            return $propValue['url'];

        }

        public static function check_is_int($num)
        {
            if (!is_numeric($num)) return false;
            if (!is_int((int)$num)) return false;
            return true;
        }


        public static function get_db_tables()
        {

            try {

                global $wpdb;

                $table_list = [];

                $tables = $wpdb->get_results($wpdb->prepare("SHOW TABLES"), ARRAY_N);

                if ($wpdb->last_error) {
                    throw new Exception('Failed to query');
                }

                foreach ($tables as $table) {

                    $table_name = $table[0];

                    array_push($table_list, $table_name);
                }

                return $table_list;
            } 
            catch (Exception $e) {
                return [];
            }
        }

        public static function db_columns_query($params)
        {
            try {

                // check parameter is exist
                if (
                    !array_key_exists('table_name', $params) || !array_key_exists('column_list', $params) ||
                    !$params['table_name'] || !is_array($params['column_list']) || count($params['column_list']) < 1
                ) {
                    throw new Exception('Invalid parameter');
                }

                $table_name = $params['table_name'];
                $column_input_list = $params['column_list'];

                $enable_limit = false;
                $enable_sorting = false;

                $row_limit = 100;
                $row_offset = 0;
                $row_sort_by = 'id';
                $row_sort_asc = true;

                // limit & offset
                if (array_key_exists('limit_enable', $params) && $params['limit_enable'] === true) {

                    $enable_limit = true;

                    if (
                        array_key_exists('limit_num', $params) &&  !empty($params['limit_num']) && self::check_is_int($params['limit_num'])
                    ) {
                        $row_limit = intVal($params['limit_num']);

                        if ($row_limit < 0) $row_limit = 100;
                    }


                    if (
                        array_key_exists('offset_num', $params) &&  !empty($params['offset_num']) && self::check_is_int($params['offset_num'])
                    ) {
                        $row_offset = intVal($params['offset_num']);

                        if ($row_offset < 0) $row_offset = 0;
                    }
                }


                global $wpdb;


                $db_columns = $wpdb->get_results($wpdb->prepare(
                    "SELECT COLUMN_NAME 
                     FROM INFORMATION_SCHEMA.COLUMNS 
                     WHERE TABLE_NAME = %s 
                     AND TABLE_SCHEMA = %s",
                    $table_name,
                    $wpdb->dbname
                ));

                if ($wpdb->last_error) {
                    throw new Exception('Failed to query');
                }

                if (!$db_columns || count($db_columns) == 0) {
                    throw new Exception('Invalid schema');
                }

                $db_columns_list = [];

                foreach ($db_columns as $db_column) {
                    $db_columns_list[$db_column->COLUMN_NAME] = 1;
                }

                // filter the input columns
                $selected_columns = [];

                foreach ($column_input_list as $column) {

                    if ($column == '*') continue;

                    if (array_key_exists($column, $db_columns_list)) {
                        $selected_columns[$column] = 1;
                    }
                }

                $column_list = array_keys($selected_columns);


                // sorting
                if (array_key_exists('sorting_column', $params) && $params['sorting_column'] &&  !empty($params['sorting_column'])) {

                    $row_sort_by = $params['sorting_column'];

                    if (array_key_exists($row_sort_by, $db_columns_list)) {
                        $enable_sorting = true;

                        if (array_key_exists('sorting_desc', $params) && $params['sorting_desc'] === true) {
                            $row_sort_asc = false;
                        }
                    }

                }

            
            $query = "
                SELECT 
            ";

            // Add selected columns to the query
            foreach ($column_list as $column_idx => $column) {
                if (count($column_list) === 1) {
                    $query .= "$column ";
                } else if ($column_idx + 1 < count($column_list)) {
                    $query .= "$column, ";
                } else {
                    $query .= "$column ";
                }
            }

            $query .= " FROM $table_name";

            // Sorting
            if ($enable_sorting) {
                $sort_type = $row_sort_asc ? 'ASC' : 'DESC';
                $query .= " ORDER BY $row_sort_by $sort_type";
            }

            // Limit and Offset
            if ($enable_limit) {
                $query .= " LIMIT %d OFFSET %d";
            }

            // Prepare the query with placeholders
            $results = $wpdb->get_results(
                // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
                $wpdb->prepare($query , $row_limit, $row_offset)
            );
           
            if ($wpdb->last_error) {
                throw new Exception('Failed to query');
            }

            return $results;
            } 
            catch (Exception $err) {
                return null;
            }
        }


        public static function process_db_data($parent, $chartType = null)
        {

            if(!array_key_exists('data_settings_db_table', $parent) || empty($parent['data_settings_db_table'])) {
                return '[]';
            }

            $childs = [];

            if(array_key_exists('child_options', $parent)) {
                $childs = $parent['child_options'];
            }


            $table_name = '';

            if(array_key_exists('data_settings_db_table', $parent)) {
                $table_name = $parent['data_settings_db_table'];
            }


            // prepare columns
            $column_list = [];

            $db_clm_x_str = '{}';
            if (array_key_exists('data_settings_db_x_axis_column', $parent) && !empty($db_clm_x_str)) {
                $db_clm_x_str = $parent['data_settings_db_x_axis_column'];
            }
            $db_clm_x_obj = json_decode($db_clm_x_str, true);


            if (
                $db_clm_x_obj && array_key_exists('column', $db_clm_x_obj) &&
                array_key_exists('table', $db_clm_x_obj) && $db_clm_x_obj['table'] === $table_name
            ) {
                $column_list[$db_clm_x_obj['column']] = 1;
            }

            // add column y for pie chart category
            if($chartType === 'pie') {

                $db_clm_y_str = '{}';
                if(array_key_exists('data_settings_db_y_axis_column', $parent) && !empty($parent['data_settings_db_y_axis_column']) ) {
                    $db_clm_y_str = $parent['data_settings_db_y_axis_column'];
                    $db_clm_y_obj = json_decode($db_clm_y_str, true);
    
                    $column_list[$db_clm_y_obj['column']] = 1;
                }
            }

            if($chartType !== 'pie' && $childs) {

                foreach ($childs as $child) {
                    if (array_key_exists('db_y_axis_column', $child) && !empty($child['db_y_axis_column'])) {
                        $column_item = json_decode($child['db_y_axis_column'], true);
    
                        if (
                            $column_item && array_key_exists('column', $column_item) &&
                            array_key_exists('table', $column_item) && $column_item['table'] === $table_name
                        ) {
                            $column_list[$column_item['column']] = 1;
                        }
                    }
                }
                unset($childs);
                unset($child);
            }


            // prepate sort
            $sort_column_str = '{}';
            if (array_key_exists('data_settings_db_sort_column', $parent) && !empty($sort_column_str)) {
                $sort_column_str = $parent['data_settings_db_sort_column'];
            }
            $sort_column_obj = json_decode($sort_column_str, true);

            $sort_column = '';
            $sorting_desc = false;

            if($sort_column_obj && array_key_exists('column', $sort_column_obj)) {
                $sort_column = $sort_column_obj['column'];
            }
            $sorting_type = self::get_txt_input($parent, 'data_settings_db_sort_order');

            if($sorting_type === 'desc') {
                $sorting_desc = true;
            }


            // prepare limit
            $limit_enable = !self::get_bol_input($parent, 'data_settings_db_row_limitless_enable');
            $limit_num = self::get_range_input($parent, 'data_settings_db_row_limit', 100, []);
            $offset_num = self::get_range_input($parent, 'data_settings_db_row_offset', 0, []);


            $db_data = self::db_columns_query([
                'table_name' => $parent['data_settings_db_table'],
                'column_list' => array_keys($column_list),
                'sorting_column' => $sort_column,
                'sorting_desc' => $sorting_desc,
                'limit_enable' => $limit_enable,
                'limit_num' => $limit_num,
                'offset_num' => $offset_num,
            ]);

            if ($db_data === null) {
                return '[]';
            }

            return wp_json_encode($db_data);
            // return json_encode($db_data);
        }


    }

endif;


