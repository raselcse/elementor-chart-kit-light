<?php

namespace C5Tgk1PxI7\Controls;
use Elementor\Base_Control;
use Elementor\Plugin;


class Control_Y_Axis extends Base_Control {

    public function get_type() {
        return 'c5tgk1pxi7_y_axis';
    }

    public function enqueue()
    {
        wp_enqueue_script( 'c5tgk1pxi7_y_axis_script', C5Tgk1PxI7_ROOTURL."./build/builderYAxis.js", [], '1.0.0', true );

        wp_enqueue_style('c5tgk1pxi7_y_axis_style', C5Tgk1PxI7_ROOTURL."./assests/styles/builder/builderYAxis.css");
    }

    public function content_template() {

        ?>

            <div>

                <div class="c5tgk1pxi7_control_yAxis_value" style="display: none;" > {{data.controlValue}} </div>

                <div class="c5tgk1pxi7_control_contentDiv"> 

                    <div class="c5tgk1pxi7_control_contentDiv_renderDiv"></div>

                    <div class="c5tgk1pxi7_control_contentDiv_xAxisList_container">
                        <h4 class="c5tgk1pxi7_control_contentDiv_xAxisList_header"> Select an item to add: </h4>
                        <div class="c5tgk1pxi7_control_contentDiv_xAxisList"></div>
                    </div>


                    <div class="c5tgk1pxi7_control_contentDiv_actionDiv" >
                        <p> Insert Y value </p>
                        <div class="c5tgk1pxi7_control_contentDiv_actionDiv_content">
                            <input type="text" class="c5tgk1pxi7_control_contentDiv_actionDiv_input">
                            <button class="c5tgk1pxi7_control_contentDiv_actionDiv_btn"> Add </button>
                        </div>
                    </div>

                </div>
            
            </div>

        <?php

    }

    public function get_default_settings() {
        return [
            'value' => '{}',
        ];
    }

}

Plugin::instance()->controls_manager->register_control('c5tgk1pxi7_y_axis', new Control_Y_Axis);
