<?php
/**
 * AMK Gallery Widget
 */
class AMK_Gallery_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'amk_media_gallery';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __( 'AMK Media Gallery', 'amk-gallery' );
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return [ 'general' ];
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Gallery Items', 'amk-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        // Media Type Selector
        $repeater->add_control(
            'media_type',
            [
                'label' => __( 'Media Type', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'image',
                'options' => [
                    'image' => __( 'Image', 'amk-gallery' ),
                    'video' => __( 'YouTube Video', 'amk-gallery' ),
                ],
            ]
        );

        // IMAGE CONTROLS
        $repeater->add_control(
            'image',
            [
                'label' => __( 'Choose Image', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'media_type' => 'image',
                ],
            ]
        );

        // VIDEO CONTROLS
        $repeater->add_control(
            'youtube_url',
            [
                'label' => __( 'YouTube Video URL', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'https://www.youtube.com/watch?v=VIDEO_ID', 'amk-gallery' ),
                'description' => __( 'Enter any YouTube URL format (watch, embed, or short URL)', 'amk-gallery' ),
                'condition' => [
                    'media_type' => 'video',
                ],
            ]
        );

        // COMMON CONTROLS (for both image and video)
        $repeater->add_control(
            'title',
            [
                'label' => __( 'Title', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Gallery Item', 'amk-gallery' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => __( 'Description', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Add your description here', 'amk-gallery' ),
                'rows' => 4,
            ]
        );

        $repeater->add_control(
            'copyright',
            [
                'label' => __( 'Copyright', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => __( 'Photo credit or copyright', 'amk-gallery' ),
            ]
        );

        $this->add_control(
            'gallery_items',
            [
                'label' => __( 'Gallery Items', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'media_type' => 'image',
                        'title' => __( 'Gallery Item #1', 'amk-gallery' ),
                        'description' => __( 'Description for item 1', 'amk-gallery' ),
                    ],
                    [
                        'media_type' => 'image',
                        'title' => __( 'Gallery Item #2', 'amk-gallery' ),
                        'description' => __( 'Description for item 2', 'amk-gallery' ),
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Gallery Style', 'amk-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'gallery_items_heading',
            [
                'label' => __( 'Gallery Items', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'item_height',
            [
                'label' => __( 'Item Height', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 800,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 300,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-gallery-item' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'background_size',
            [
                'label' => __( 'Thumbnail Size', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'auto' => __( 'Auto', 'amk-gallery' ),
                    'contain' => __( 'Contain', 'amk-gallery' ),
                    'cover' => __( 'Cover', 'amk-gallery' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-gallery-item' => 'background-size: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'background_position',
            [
                'label' => __( 'Thumbnail Position', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => [
                    'left top' => __( 'Left Top', 'amk-gallery' ),
                    'left center' => __( 'Left Center', 'amk-gallery' ),
                    'left bottom' => __( 'Left Bottom', 'amk-gallery' ),
                    'center top' => __( 'Center Top', 'amk-gallery' ),
                    'center center' => __( 'Center Center', 'amk-gallery' ),
                    'center bottom' => __( 'Center Bottom', 'amk-gallery' ),
                    'right top' => __( 'Right Top', 'amk-gallery' ),
                    'right center' => __( 'Right Center', 'amk-gallery' ),
                    'right bottom' => __( 'Right Bottom', 'amk-gallery' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-gallery-item' => 'background-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'grid_heading',
            [
                'label' => __( 'Grid Layout', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __( 'Columns', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-gallery-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => __( 'Gap', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 24,
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-gallery-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_section_heading',
            [
                'label' => __( 'Lightbox Thumbnails', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'thumbnail_strip_height',
            [
                'label' => __( 'Thumbnail Strip Height', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 60,
                        'max' => 200,
                    ],
                ],
                'default' => [
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-lightbox' => '--thumbnail-strip-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumbnail_height',
            [
                'label' => __( 'Thumbnail Height', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 40,
                        'max' => 150,
                    ],
                ],
                'default' => [
                    'size' => 64,
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-lightbox' => '--thumbnail-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumbnail_width',
            [
                'label' => __( 'Thumbnail Width', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 40,
                        'max' => 150,
                    ],
                ],
                'default' => [
                    'size' => 80,
                ],
                'selectors' => [
                    '{{WRAPPER}} .amk-lightbox' => '--thumbnail-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'description_panel_heading',
            [
                'label' => __( 'Description Panel', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'copyright_icon_typography',
                'label' => __( 'Copyright Icon', 'amk-gallery' ),
                'selector' => '{{WRAPPER}} .amk-copyright .material-icons',
            ]
        );

        $this->add_control(
            'copyright_icon_color',
            [
                'label' => __( 'Copyright Icon Color', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amk-copyright .material-icons' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'copyright_text_typography',
                'label' => __( 'Copyright Text', 'amk-gallery' ),
                'selector' => '{{WRAPPER}} .amk-copyright .amk-credit-text',
            ]
        );

        $this->add_control(
            'copyright_text_color',
            [
                'label' => __( 'Copyright Text Color', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amk-copyright .amk-credit-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'lightbox_title_typography',
                'label' => __( 'Title', 'amk-gallery' ),
                'selector' => '{{WRAPPER}} .amk-lightbox-title',
            ]
        );

        $this->add_control(
            'lightbox_title_color',
            [
                'label' => __( 'Title Color', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amk-lightbox-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'lightbox_desc_typography',
                'label' => __( 'Description', 'amk-gallery' ),
                'selector' => '{{WRAPPER}} .amk-lightbox-desc',
            ]
        );

        $this->add_control(
            'lightbox_desc_color',
            [
                'label' => __( 'Description Color', 'amk-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .amk-lightbox-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $gallery_items = $settings['gallery_items'];

        if ( empty( $gallery_items ) ) {
            return;
        }

        $unique_id = 'amk-gallery-' . $this->get_id();
        ?>

        <div class="amk-gallery-wrapper">
            <div class="amk-gallery-grid">
                <?php foreach ( $gallery_items as $index => $item ) : 
                    $media_type = $item['media_type'];
                    $title = $item['title'];
                    $description = $item['description'];
                    $copyright = $item['copyright'];
                    
                    if ( $media_type === 'video' ) {
                        // YouTube Video
                        $youtube_url = $item['youtube_url'];
                        $video_id = amk_extract_youtube_id( $youtube_url );
                        
                        if ( ! $video_id ) {
                            continue; // Skip if invalid URL
                        }
                        
                        $thumbnail_url = amk_get_youtube_thumbnail( $video_id );
                        $embed_url = 'https://www.youtube.com/embed/' . esc_attr( $video_id ) . '?autoplay=1&rel=0&modestbranding=1';
                        ?>
                        <div class="amk-gallery-item" 
                             data-type="video"
                             data-src="<?php echo esc_url( $embed_url ); ?>"
                             data-thumb="<?php echo esc_url( $thumbnail_url ); ?>"
                             data-title="<?php echo esc_attr( $title ); ?>"
                             data-desc="<?php echo esc_attr( $description ); ?>"
                             data-credit="<?php echo esc_attr( $copyright ); ?>"
                             style="background-image: url('<?php echo esc_url( $thumbnail_url ); ?>');">
                            <div class="amk-play-icon">
                                <span class="material-icons">play_circle_filled</span>
                            </div>
                            <div class="amk-overlay">
                                <span class="material-icons amk-overlay-icon">play_arrow</span>
                                <p class="amk-overlay-title"><?php echo esc_html( $title ); ?></p>
                                <p class="amk-overlay-desc"><?php echo esc_html( wp_trim_words( $description, 20 ) ); ?></p>
                            </div>
                        </div>
                        <?php
                    } else {
                        // Image
                        $image = $item['image'];
                        $image_url = $image['url'];
                        ?>
                        <div class="amk-gallery-item" 
                             data-type="image"
                             data-src="<?php echo esc_url( $image_url ); ?>"
                             data-thumb="<?php echo esc_url( $image_url ); ?>"
                             data-title="<?php echo esc_attr( $title ); ?>"
                             data-desc="<?php echo esc_attr( $description ); ?>"
                             data-credit="<?php echo esc_attr( $copyright ); ?>"
                             style="background-image: url('<?php echo esc_url( $image_url ); ?>');">
                            <div class="amk-overlay">
                                <span class="material-icons amk-overlay-icon">zoom_in</span>
                                <p class="amk-overlay-title"><?php echo esc_html( $title ); ?></p>
                                <p class="amk-overlay-desc"><?php echo esc_html( wp_trim_words( $description, 20 ) ); ?></p>
                            </div>
                        </div>
                        <?php
                    }
                endforeach; ?>
            </div>

            <!-- LIGHTBOX -->
            <div class="amk-lightbox" id="<?php echo esc_attr( $unique_id ); ?>">
                <button class="amk-lightbox-close" aria-label="Close">
                    <span class="material-icons">close</span>
                </button>
                <button class="amk-lightbox-info-btn" title="Toggle Info">
                    <span class="material-icons">info</span>
                </button>

                <div class="amk-lightbox-content">
                    <button class="amk-lightbox-prev" aria-label="Previous">
                        <span class="material-icons">chevron_left</span>
                    </button>

                    <div class="amk-lightbox-media-container">
                        <img class="amk-lightbox-img" src="" alt="" style="display: none;">
                        <iframe class="amk-lightbox-video" 
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="display: none;">
                        </iframe>
                    </div>

                    <button class="amk-lightbox-next" aria-label="Next">
                        <span class="material-icons">chevron_right</span>
                    </button>
                </div>

                <div class="amk-lightbox-desc-panel">
                    <div class="amk-desc-content">
                        <div class="amk-desc-header">
                            <div class="amk-copyright">
                                <span class="material-icons">copyright</span>
                                <span class="amk-credit-text"></span>
                            </div>
                            <button class="amk-desc-close">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <h3 class="amk-lightbox-title"></h3>
                        <p class="amk-lightbox-desc"></p>
                    </div>
                </div>

                <div class="amk-thumbnails-strip">
                    <div class="amk-thumbnails-wrapper">
                        <button class="amk-thumbs-scroll-left">
                            <span class="material-icons">chevron_left</span>
                        </button>
                        <div class="amk-thumbnails-container"></div>
                        <button class="amk-thumbs-scroll-right">
                            <span class="material-icons">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php
    }
}
