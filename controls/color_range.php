<?php

namespace C5Tgk1PxI7\Controls;
use Elementor\Base_Control;
use Elementor\Plugin;


class Control_Color_Range extends Base_Control {

    public function get_type() {
        return 'c5tgk1pxi7_color_range';
    }

    public function enqueue()
    {
        wp_enqueue_script( 'c5tgk1pxi7_color_range_script', C5Tgk1PxI7_ROOTURL."./build/builderColorRange.js", [], '1.0.0', true );

        wp_enqueue_style('c5tgk1pxi7_color_range_style', C5Tgk1PxI7_ROOTURL."./assests/styles/builder/builderXAxis.css");
    }

    public function content_template() {

        ?>

            <div>

                <div class="c5tgk1pxi7_control_colorRange_value" style="display: none;" > {{data.controlValue}} </div>


                <div class="c5tgk1pxi7_control_contentDiv">

                    <div class="c5tgk1pxi7_colorScale_contentDiv_renderDiv"></div>

                    <div class="c5tgk1pxi7_control_contentDiv_actionDiv">

                        <p> Add New Range </p>

                        <div class="c5tgk1pxi7_control_contentDiv_actionDiv_content c5tgk1pxi7_colorScale_contentDiv_actionDiv_content">

                            <div class="c5tgk1pxi7_control_contentDiv_actionDiv_content_item">
                                <input type="text" placeholder="Group name" class="c5tgk1pxi7_control_contentDiv_actionDiv_input c5tgk1pxi7_colorScale_groupName">
                            </div>

                            <div class="c5tgk1pxi7_control_contentDiv_actionDiv_content_item">
                                <input type="number" placeholder="From" class="c5tgk1pxi7_control_contentDiv_actionDiv_input c5tgk1pxi7_colorScale_from">
                                <input type="number" placeholder="To" class="c5tgk1pxi7_control_contentDiv_actionDiv_input c5tgk1pxi7_colorScale_to">
                            </div>

                            <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 10px;" >
                                <p class="c5tgk1pxi7_colorScale_colorPicker"></p>
                                <button class="c5tgk1pxi7_control_contentDiv_actionDiv_btn"> Add </button>
                            </div>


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

Plugin::instance()->controls_manager->register_control('c5tgk1pxi7_color_range', new Control_Color_Range);
