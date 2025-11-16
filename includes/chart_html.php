<?php

namespace C5Tgk1PxI7\Includes;

function chart_column_html($param) {

    $class_name = $param['class_name'];
    $xaxis_list = $param['xaxis_list'];
    $option_settings = $param['option_settings'];
    $series_list = $param['series_list'];
    $external_data = $param['external_data'];

    ?>

        <div class="<?php echo esc_attr($class_name);?> l6NcX0Lc_chart_container">
            <div class="l6NcX0Lc_loader_div"> <span class="l6NcX0Lc_loader"></span> </div>
            <div class="l6NcX0Lc_error_div" style="display: none;"> Failed to show chart </div>

            <div class="l6NcX0Lc_settings_data" style="display: none;"
                data-xaxis="<?php echo esc_attr($xaxis_list); ?>"
            >
                <?php
                    $json_output = wp_json_encode($option_settings);
                    echo esc_html($json_output);
                ?>
            </div>

            <div class="l6NcX0Lc_series_data" style="display: none;"><?php echo esc_html($series_list); ?> </div>
            <div style="display:none;" class="l6NcX0Lc_external_data" > <?php echo esc_html($external_data); ?> </div>

            <div style="display:none;" class="l6NcX0Lc_external_data"> </div>
            <div class="l6NcX0Lc_chart-wrapper">
                <div class="l6NcX0Lc_chart_root"></div>
                <div class="l6NcX0Lc_chart_paginate" style="display: none;">
                    <button class="l6NcX0Lc_chart-paginate-prev-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M16.67 0l2.83 2.829-9.339 9.175 9.339 9.167-2.83 2.829-12.17-11.996z" />
                        </svg>
                    </button>
                    <p class="l6NcX0Lc_chart-paginate-page-index"> </p>
                    <button class="l6NcX0Lc_chart-paginate-next-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M7.33 24l-2.83-2.829 9.339-9.175-9.339-9.167 2.83-2.829 12.17 11.996z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

    <?php
}



function chart_pie_html($param) {

    $class_name = $param['class_name'];
    $option_settings = $param['option_settings'];
    $series_list = $param['series_list'];
    $external_data = $param['external_data'];

    ?>

        <div class="<?php echo esc_attr($class_name);?>">
            <div class="l6NcX0Lc_loader_div"> <span class="l6NcX0Lc_loader"></span> </div>
            <div class="l6NcX0Lc_error_div" style="display: none;"> Failed to show chart </div>

            <div class="l6NcX0Lc_settings_data" style="display: none;"
            >
                <?php
                    $json_output = wp_json_encode($option_settings);
                    echo esc_html($json_output);
                ?>
            </div>

            <div class="l6NcX0Lc_series_data" style="display: none;"><?php echo esc_html($series_list); ?> </div>
            <div style="display:none;" class="l6NcX0Lc_external_data" > <?php echo esc_html($external_data); ?> </div>


            <div style="display:none;" class="l6NcX0Lc_external_data"> </div>
            <div class="l6NcX0Lc_chart-wrapper">
                <div class="l6NcX0Lc_chart_root"></div>
                <div class="l6NcX0Lc_chart_paginate" style="display: none;">
                    <button class="l6NcX0Lc_chart-paginate-prev-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M16.67 0l2.83 2.829-9.339 9.175 9.339 9.167-2.83 2.829-12.17-11.996z" />
                        </svg>
                    </button>
                    <p class="l6NcX0Lc_chart-paginate-page-index"> </p>
                    <button class="l6NcX0Lc_chart-paginate-next-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M7.33 24l-2.83-2.829 9.339-9.175-9.339-9.167 2.83-2.829 12.17 11.996z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

    <?php

}