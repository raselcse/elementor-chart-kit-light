<?php

namespace C5Tgk1PxI7\Controls;
use Elementor\Base_Control;
use Elementor\Plugin;


class Control_X_Axis extends Base_Control {

    public function get_type() {
        return 'c5tgk1pxi7_x_axis';
    }

    public function enqueue()
    {
        wp_enqueue_script( 'c5tgk1pxi7_x_axis_script', C5Tgk1PxI7_ROOTURL."./build/builderXAxis.js", [], '1.0.0', true );

        wp_enqueue_style('c5tgk1pxi7_x_axis_style', C5Tgk1PxI7_ROOTURL."./assests/styles/builder/builderXAxis.css");
    }

    public function content_template() {

        ?>

            <div>

                <div class="c5tgk1pxi7_control_xAxis_value" style="display: none;" > {{data.controlValue}} </div>

                <div class="c5tgk1pxi7_control_contentDiv">

                    <div class="c5tgk1pxi7_control_contentDiv_renderDiv"></div>

                    <div class="c5tgk1pxi7_control_contentDiv_actionDiv" >
                        <p> Insert X value </p>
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
            'value' => '[]',
        ];
    }

}

Plugin::instance()->controls_manager->register_control('c5tgk1pxi7_x_axis', new Control_X_Axis);
