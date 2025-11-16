<?php

namespace C5Tgk1PxI7\Includes;

if (!class_exists('Chart_Childs')):

    class  Chart_Childs {

        private static $instance = null;

        public static function get_instance()
        {
            if (! isset(self::$instance)) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function chart_child_column($self) {

            $self->start_controls_section(
                'childs_settings',
                [
                    'label' => __( 'Child Settings', 'my-elementor-widget' ),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
            );
                // Slider Repeater
                $repeater = new \Elementor\Repeater();
                $repeater->add_control(
                    'child_title',
                    [
                        'label' => __( 'Title', 'my-elementor-widget' ),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => __( 'Child Title #1', 'my-elementor-widget' ),
                        'label_block' => true
                    ]
                );
    
                $self->add_control(
                    'childs',
                    [
                        'label' => __( 'Child Items', 'my-elementor-widget' ),
                        'type' => \Elementor\Controls_Manager::REPEATER,
                        'fields' => $repeater->get_controls(),
                        'default' => [
                            [
                                'child_title' => __( 'Child title #1', 'my-elementor-widget' ),
                            ],
                        ],
                        'title_field' => '{{{ child_title }}}',
                    ]
                );

            $self->end_controls_section();
        }

    }

endif;