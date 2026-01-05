<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class AlphaList_Widget extends Widget_Base { 

    public function get_name() {
        return 'alphalist';
    }

    public function get_title() {
        return 'AlphaList — ویجت الفبایی';
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return [ 'general' ];
    }
    
    
    private function get_post_type_categories($post_type) {
        if (empty($post_type)) {
            return ['' => 'بدون دسته بندی'];
        }
        $taxonomies = get_object_taxonomies($post_type, 'objects');

        $options = ['' => 'بدون دسته بندی'];

        foreach ($taxonomies as $taxonomy) {
            if ($taxonomy->hierarchical) {
                $terms = get_terms([
                    'taxonomy' => $taxonomy->name,
                    'hide_empty' => false,
                ]);

                foreach ($terms as $term) {
                    $options[$term->term_id] = $term->name . ' (' . $taxonomy->labels->singular_name . ')';
                }
            }
        }

        return $options;
    }
    
    private function get_post_types() {
        $types = get_post_types( [ 'public' => true ], 'objects' );
        $options = [];
        foreach ( $types as $type ) {
            $options[ $type->name ] = $type->labels->singular_name;
        }
        return $options;
    }
    

    protected function register_controls() {
        $this->start_controls_section( 'section_source', [
            'label' => 'تنظیمات منبع',
        ]);

        $post_types = get_post_types( [ 'public' => true ], 'objects' );
        $pt_options = [];
        foreach ( $post_types as $pt ) {
            $pt_options[ $pt->name ] = $pt->labels->singular_name ?: $pt->name;
        }

        $this->add_control( 'post_type', [
            'label' => 'Post Type',
            'type' => Controls_Manager::SELECT,
            'options' => $pt_options,
            'default' => 'post',
        ]);
        
        foreach ($this->get_post_types() as $key => $post) {
            $this->add_control(
                'category_' . $key,
                [
                    'label' => __( 'انتخاب دسته', 'persian-demo2-core' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'options' => $this->get_post_type_categories($key),
                    'default' => '',
                    'condition' => [
                        'post_type' => $key,
                    ],
                ]
            );
        }



        $this->add_control( 'posts_per_page', [
            'label' => 'تعداد پست‌ها (–1 = همه)',
            'type' => Controls_Manager::NUMBER,
            'default' => -1,
        ]);

        $this->end_controls_section();

        $this->start_controls_section( 'section_alphabet_style', [
            'label' => 'استایل نوار حروف',
            'tab' => Controls_Manager::TAB_STYLE,
        ]);


        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'alphabet_font_family',
                'label' =>  'فونت لیست حروف',
                'selector' => '{{WRAPPER}} .alphalist-nav, {{WRAPPER}} .alphabet-nav span',
            ]
        );

        $this->add_control( 'alphabet_active_color', [
            'label' => 'رنگ حروف فعال',
            'type' => Controls_Manager::COLOR,
            'default' => '#0073aa',
        ]);

        $this->add_control( 'alphabet_inactive_color', [
            'label' => 'رنگ حروف غیرفعال',
            'type' => Controls_Manager::COLOR,
            'default' => '#999999',
        ]);

        $this->end_controls_section();

        $this->start_controls_section( 'section_title_style', [
            'label' => 'استایل عنوان گروه (alphabet-title)',
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_font_family',
                'label' =>  'فونت حروف نوار',
                'selector' => '{{WRAPPER}} .alphabet-title, {{WRAPPER}} .alphabet-nav span',
            ]
        );



        $this->add_control( 'title_color', [
            'label' => 'رنگ متن عنوان',
            'type' => Controls_Manager::COLOR,
            'default' => '#222222',
        ]);

        $this->end_controls_section();

        $this->start_controls_section( 'section_loop_template', [
            'label' => 'قالب لوپ المنتوری',
        ]);

        $templates = \Elementor\Plugin::$instance->templates_manager->get_source( 'local' )->get_items();

        $options = [];
        if ( ! empty( $templates ) ) {
            foreach ( $templates as $template ) {
                $options[ $template['template_id'] ] = $template['title'] . ' (' . $template['type'] . ')';
            }
        }

        $this->add_control(
            'loop_template',
            [
                'label' => __( 'Select Template', 'your-plugin' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'options' => $options,
                'default' => array_key_first( $options ),
            ]
        );

        $this->add_responsive_control(
            'loop_gap_horizontal',
            [
                'label' => esc_html__( 'فاصله افقی (Gap X)', 'alphabet-posts-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .alphalist-loop-items' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'loop_gap_vertical',
            [
                'label' => esc_html__( 'فاصله عمودی (Gap Y)', 'alphabet-posts-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .alphalist-loop-items' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'loop_columns',
            [
                'label' => esc_html__( 'تعداد آیتم در هر ردیف', 'alphabet-posts-widget' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'default' => 3,
                'selectors' => [
                    '{{WRAPPER}} .alphalist-loop-items' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );
        $this->end_controls_section();
    }

    protected function get_elementor_loop_templates() {
        $list = [];
        $args = [
            'post_type' => 'elementor_library',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_query' => [
                [
                    'key' => '_elementor_template_type',
                    'value' => 'loop',
                    'compare' => '=',
                ],
            ],
        ];
        $q = new WP_Query( $args );
        if ( $q->have_posts() ) {
            foreach ( $q->posts as $p ) {
                $list[ $p->ID ] = sprintf( '%s (ID: %d)', $p->post_title, $p->ID );
            }
        }
        wp_reset_postdata();
        return $list;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $post_type = ! empty( $settings['post_type'] ) ? $settings['post_type'] : 'post';
        $taxonomy = ! empty( $settings['taxonomy'] ) ? sanitize_text_field( $settings['taxonomy'] ) : '';
        $term_slug = ! empty( $settings['term'] ) ? sanitize_text_field( $settings['term'] ) : '';
        $posts_per_page = isset( $settings['posts_per_page'] ) ? intval( $settings['posts_per_page'] ) : -1;
        $loop_template = ! empty( $settings['loop_template'] ) ? intval( $settings['loop_template'] ) : 0;

        $args = [
            'post_type' => $post_type,
            'posts_per_page' => $posts_per_page,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        if ( !empty($settings['category_'.$settings['post_type']]) ) {
            $args['cat'] = $settings['category_'.$settings['post_type']];
        }

        $query = new WP_Query( $args );

        if ( ! $query->have_posts() ) {
            echo '<p>هیچ نوشته‌ای یافت نشد.</p>';
            return;
        }

        $persian_letters = array('آ','ب','پ','ت','ث','ج','چ','ح','خ','د','ذ','ر','ز','ژ','س','ش','ص','ض','ط','ظ','ع','غ','ف','ق','ک','گ','ل','م','ن','و','ه','ی');

        $groups = [];

        while ( $query->have_posts() ) {
            $query->the_post();
            $title = get_the_title();
            $first_char = mb_substr( trim( $title ), 0, 1, 'UTF-8' );

            if ( $first_char === 'ا' ) {
                $first_char = 'آ';
            }

            if ( in_array( $first_char, $persian_letters ) ) {
                $group_key = $first_char;
            } else {
                $group_key = '#';
            }

            $groups[ $group_key ][] = get_post();
        }
        wp_reset_postdata();

        $ordered_groups = [];
        if ( isset( $groups['#'] ) ) {
            $ordered_groups['#'] = $groups['#'];
        }
        foreach ( $persian_letters as $ltr ) {
            if ( isset( $groups[ $ltr ] ) ) {
                $ordered_groups[ $ltr ] = $groups[ $ltr ];
            }
        }

        $alphabet_font = ! empty( $settings['alphabet_font_family'] ) ? $settings['alphabet_font_family'] : 'Tahoma, sans-serif';
        $alphabet_active = ! empty( $settings['alphabet_active_color'] ) ? $settings['alphabet_active_color'] : '#0073aa';
        $alphabet_inactive = ! empty( $settings['alphabet_inactive_color'] ) ? $settings['alphabet_inactive_color'] : '#999999';
        $title_font = ! empty( $settings['title_font_family'] ) ? $settings['title_font_family'] : 'Tahoma, sans-serif';
        $title_color = ! empty( $settings['title_color'] ) ? $settings['title_color'] : '#222222';

        ?>
        <div class="alphalist-wrapper">
            <style>
                .alphalist-nav { 
                    margin-bottom:15px; font-family: <?php echo esc_html( $alphabet_font ); ?>; direction: rtl;
                    display: flex;
                    justify-content: space-between;
                    width: 100%;
                    padding: 20px 0;
                }
                .alphalist-nav a { margin:0 6px; text-decoration:none; color: <?php echo esc_html( $alphabet_active ); ?>; font-weight:600; }
                .alphalist-nav .disabled { margin:0 6px; color: <?php echo esc_html( $alphabet_inactive ); ?>; }
                .alphalist-group .alphabet-title { font-family: <?php echo esc_html( $title_font ); ?>; color: <?php echo esc_html( $title_color ); ?>; margin-bottom:8px; border-bottom:1px solid #eee; padding-bottom:6px; }
                .alphalist-list { list-style:none; padding:0; margin:0; }
                .alphalist-list li { margin:6px 0; }
                @media (max-width:600px) {
                    .alphalist-nav a, .alphalist-nav .disabled { margin:0 4px; font-size:14px; }
                }
                .alphalist-loop-items {
                  display: grid;
                  grid-template-columns: repeat(3, 1fr);
                  column-gap: 20px;
                  row-gap: 20px;
                }
                
                @media (max-width: 1024px) {
                  .alphalist-loop-items {
                    grid-template-columns: repeat(2, 1fr);
                  }
                }
                
                @media (max-width: 767px) {
                  .alphalist-loop-items {
                    grid-template-columns: repeat(1, 1fr);
                  }
                  .alphalist-nav { 
                    overflow-x: auto;
                    gap: 20px;
                }
                }
                
            </style>

            <div class="alphalist-nav">
                <?php
                if ( isset( $groups['#'] ) ) {
                    echo '<a href="#letter-#" class="alphalist-link">#</a>';
                } else {
                    echo '<span class="disabled">#</span>';
                }

                foreach ( $persian_letters as $letter ) {
                    if ( isset( $groups[ $letter ] ) ) {
                        echo '<a href="#letter-' . esc_attr( $letter ) . '" class="alphalist-link">' . esc_html( $letter ) . '</a>';
                    } else {
                        echo '<span class="disabled">' . esc_html( $letter ) . '</span>';
                    }
                }
                ?>
            </div>

            <div class="alphalist-groups">
                <?php
                foreach ( $ordered_groups as $letter => $posts_in_group ) {
                    echo '<div id="letter-' . esc_attr( $letter ) . '" class="alphalist-group" style="margin-bottom:40px;">';
                    echo '<h3 class="alphabet-title">' . esc_html( $letter ) . '</h3>';

                    if ( $loop_template ) {
                        echo '<div class="alphalist-loop-items">';
                        foreach ( $posts_in_group as $p ) {
                            $current_post_backup = $GLOBALS['post'];
                            $GLOBALS['post'] = $p;
                            setup_postdata( $p );

                            if ( class_exists( '\Elementor\Plugin' ) ) {
                                echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($loop_template,true);
                            } else {
                                echo '<div class="alphalist-item"><a href="' . get_permalink( $p->ID ) . '">' . get_the_title( $p ) . '</a></div>';
                            }

                            wp_reset_postdata();
                            $GLOBALS['post'] = $current_post_backup;
                        }
                        echo '</div>';
                    } else {
                        echo '<ul class="alphalist-list">';
                        foreach ( $posts_in_group as $p ) {
                            echo '<li><a href="' . get_permalink( $p->ID ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
                        }
                        echo '</ul>';
                    }

                    echo '</div>';
                }
                ?>
            </div>
        </div>
        <?php
    }

    protected function _content_template() {
        ?>
        <#
        var persian = ['آ','ب','پ','ت','ث','ج','چ','ح','خ','د','ذ','ر','ز','ژ','س','ش','ص','ض','ط','ظ','ع','غ','ف','ق','ک','گ','ل','م','ن','و','ه','ی'];
        #>
        <div class="alphalist-wrapper">
            <div class="alphalist-nav">
                <# if ( settings.loop_template ) { #>
                    <a>#</a>
                <# } else { #>
                    <span class="disabled">#</span>
                <# } #>
                <# _.each( persian, function(letter){ #>
                    <span class="disabled">{{{ letter }}}</span>
                <# } ); #>
            </div>
            <div class="alphalist-groups">
                <div class="alphalist-group">
                    <h2 class="alphabet-title">آ</h2>
                    <ul class="alphalist-list">
                        <li>نمونه عنوان...</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }
}
