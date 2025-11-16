<?php

namespace C5Tgk1PxI7\Controls;
use Elementor\Base_Control;
use Elementor\Plugin;


class Control_Select_Db_Column extends Base_Control {

    public function get_type() {
        return 'c5tgk1pxi7_select_db_clm';
    }

    public function enqueue()
    {
        wp_enqueue_script( 'c5tgk1pxi7_select_db_clm_script', C5Tgk1PxI7_ROOTURL."./build/builderDbClm.js", [], '1.0.0', true );

        wp_enqueue_style('c5tgk1pxi7_select_db_clm_style', C5Tgk1PxI7_ROOTURL."./assests/styles/builder/builderDbClm.css");
    }

    public function content_template() {

        ?>

            <div class="c5tgk1pxi7_control_dbClm_root" >

                <h3 > {{data.label}} </h3>

                <div class="c5tgk1pxi7_control_variables" style="display: none;" 
                    nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>"
                    site-url="<?php echo esc_url(site_url()); ?>"
                >
                </div>

                <div class="c5tgk1pxi7_control_dbClm_value" style="display: none;" > {{data.controlValue}} </div>

                <p class="c5tgk1pxi7_control_contentDiv_renderItem"></p>

                <select class="c5tgk1pxi7_control_contentDiv_actionDiv_select">
                    <option value="" > Select a column </option>
                </select>
            
            </div>

        <?php

    }

    public function get_default_settings() {
        return [
            'value' => '[]',
        ];
    }

}

Plugin::instance()->controls_manager->register_control('c5tgk1pxi7_select_db_clm', new Control_Select_Db_Column);
