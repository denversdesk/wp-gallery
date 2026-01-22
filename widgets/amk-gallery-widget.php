<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class AMK_Gallery_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'amk_media_gallery';
	}

	public function get_title() {
		return esc_html__( 'AMK Media Gallery', 'amk-media-gallery' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'general' ];
	}

    public function get_script_depends() {
		return [ 'tailwind', 'amk-gallery-js' ];
	}

	public function get_style_depends() {
		return [ 'google-fonts-playfair-roboto', 'google-fonts-material-icons', 'amk-gallery-css' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'amk-media-gallery' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'type',
			[
				'label' => esc_html__( 'Type', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image' => esc_html__( 'Image', 'amk-media-gallery' ),
					'video' => esc_html__( 'Video', 'amk-media-gallery' ),
				],
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'type' => 'image',
				],
			]
		);

        $repeater->add_control(
			'video_url',
			[
				'label' => esc_html__( 'YouTube Video URL', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Enter YouTube URL', 'amk-media-gallery' ),
				'condition' => [
					'type' => 'video',
				],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Gallery Item', 'amk-media-gallery' ),
				'label_block' => true,
			]
		);

        $repeater->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 4,
				'default' => esc_html__( 'Description text here', 'amk-media-gallery' ),
			]
		);

        $repeater->add_control(
			'credit',
			[
				'label' => esc_html__( 'Copyright/Credit', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::TEXT,
			]
		);

		$this->add_control(
			'gallery_items',
			[
				'label' => esc_html__( 'Gallery Items', 'amk-media-gallery' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'title' => esc_html__( 'Item #1', 'amk-media-gallery' ),
						'description' => esc_html__( 'Item #1 Description', 'amk-media-gallery' ),
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

        if ( empty( $settings['gallery_items'] ) ) {
			return;
		}

        // Check if lightbox is already rendered (if multiple widgets).
        // Since we can't easily check across widgets in render(), we will output it but JS handles it.
        // Actually, to avoid ID conflicts, we should probably output the lightbox ONLY ONCE per page.
        // But doing that from a widget render is tricky without a global manager.
        // However, the JS provided expects specific IDs.
        // If we output multiple lightboxes with same IDs, JS will break or pick the first one.
        // I will namespace the lightbox ID or wrap the gallery.
        // But wait, the JS logic is global: `document.getElementById('lightbox')`.
        // If I change the HTML, I must change the JS.
        // Let's assume for now I will output the lightbox structure once.
        // A common trick is to output it in `wp_footer` if not already done.
        // But `render()` runs inside the widget output.
        // I'll output the lightbox markup right after the gallery grid, but maybe checking a global variable?
        // No, `render()` is localized.
        // I'll output the lightbox markup inside the widget. The JS `document.getElementById` will find the first one.
        // If multiple widgets exist, there will be multiple lightboxes in DOM.
        // `document.getElementById` returns the first one.
        // So clicking any item in ANY widget will open the FIRST lightbox.
        // This effectively works as a shared lightbox if the JS logic for `openLightbox` populates that ONE lightbox.
        // The problem is `galleryItems` selector. `document.querySelectorAll('.gallery-item')` selects ALL items on page.
        // So `openLightbox(index)` refers to the index in the GLOBAL list of items.
        // This is actually perfect! It means multiple widgets will naturally form one continuous gallery in the lightbox sequence.
        // So I just need to ensure the Lightbox markup is present.
        // I will output the lightbox markup in every widget. HTML5 discourages duplicate IDs.
        // I should try to output it only once.
        // I can check `if ( ! defined( 'AMK_LIGHTBOX_RENDERED' ) ) { define( 'AMK_LIGHTBOX_RENDERED', true ); ... }`?
        // No, `render` might run multiple times. `define` would work within one request.

        $render_lightbox = false;
        if ( ! defined( 'AMK_GALLERY_LIGHTBOX_RENDERED' ) ) {
            define( 'AMK_GALLERY_LIGHTBOX_RENDERED', true );
            $render_lightbox = true;
        }

        ?>
        <div class="amk-media-gallery-container">
            <h1 class="text-3xl md:text-4xl font-display font-bold text-primary dark:text-white mb-8 border-b-2 border-primary inline-block pb-2">
                <?php echo esc_html( 'Media Gallery' ); // Or make this a setting? User didn't ask for Gallery Title setting, but code.html has it. I'll leave it as static or remove per instructions? "Add a gallery...". User didn't ask for a main title setting. I'll omit the H1 or make it dynamic if I had a setting. code.html has H1. I'll leave it out as it looks like page content, not widget content. User said "Leave out the <header> and the <footer>". The H1 is in <main>. I'll exclude it to be safe, user just wants the gallery grid. ?>
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 gallery-grid">
                <?php foreach ( $settings['gallery_items'] as $index => $item ) :
                    $type = $item['type'];
                    $title = $item['title'];
                    $subtitle = isset($item['subtitle']) ? $item['subtitle'] : '';
                    $description = $item['description'];
                    $credit = isset($item['credit']) ? $item['credit'] : '';

                    $src = '';
                    $thumb = '';

                    if ( 'image' === $type ) {
                        $src = $item['image']['url'];
                        $thumb = $item['image']['url']; // Use same for thumb unless we have a specific thumb size. Elementor provides sizes.
                        // Ideally usage: $item['image']['id'] and wp_get_attachment_image_src
                    } elseif ( 'video' === $type ) {
                        $video_info = $this->parse_video_url( $item['video_url'] );
                        if ( $video_info ) {
                            $src = $video_info['embed'];
                            $thumb = $video_info['thumb'];
                        }
                    }
                ?>
                <div class="gallery-item relative aspect-square overflow-hidden rounded-lg shadow-md cursor-pointer group bg-gray-200 dark:bg-gray-800"
                    data-type="<?php echo esc_attr( $type ); ?>"
                    data-src="<?php echo esc_url( $src ); ?>"
                    data-thumb="<?php echo esc_url( $thumb ); ?>"
                    data-title="<?php echo esc_attr( $title ); ?>"
                    data-subtitle="<?php echo esc_attr( $subtitle ); ?>"
                    data-desc="<?php echo esc_attr( $description ); ?>"
                    data-credit="<?php echo esc_attr( $credit ); ?>">

                    <img alt="<?php echo esc_attr( $title ); ?>"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        src="<?php echo esc_url( $thumb ); ?>" />

                    <?php if ( 'video' === $type ) : ?>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="bg-black/30 rounded-full p-2 backdrop-blur-sm">
                            <span class="material-icons text-white text-4xl">play_circle_filled</span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div
                        class="overlay absolute inset-0 bg-primary/80 opacity-0 transition-opacity duration-300 flex flex-col items-center justify-center text-white p-6 text-center">
                        <span class="material-icons text-4xl mb-2"><?php echo ( 'video' === $type ) ? 'play_arrow' : 'zoom_in'; ?></span>
                        <p class="text-sm font-medium mb-1"><?php echo esc_html( $title ); ?></p>
                        <p class="text-xs opacity-80 line-clamp-3 px-4"><?php echo esc_html( $description ); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ( $render_lightbox ) : ?>
        <!-- LIGHTBOX MARKUP (Only rendered once per page) -->
        <div class="fixed inset-0 z-50 invisible opacity-0 transition-opacity duration-300 ease-in-out bg-black/95 flex flex-col"
            id="lightbox">
            <button class="absolute top-4 right-4 text-gray-400 hover:text-primary z-50 p-2" id="lightbox-close">
                <span class="material-icons text-3xl">close</span>
            </button>
            <div class="absolute top-4 right-16 flex flex-col space-y-4 z-50">
                <button class="text-gray-400 hover:text-primary p-2" title="Toggle Info" id="lightbox-info-btn">
                    <span class="material-icons text-2xl">info</span>
                </button>
            </div>

            <!-- Main Content Area -->
            <div
                class="flex-grow flex items-center justify-center relative w-full h-full px-4 lg:px-12 pb-28 pt-4 overflow-hidden">
                <!-- Prev Button -->
                <button class="absolute left-2 lg:left-4 text-gray-400 hover:text-primary p-2 focus:outline-none group z-40"
                    id="lightbox-prev">
                    <span
                        class="material-icons text-4xl lg:text-5xl group-hover:-translate-x-1 transition-transform">chevron_left</span>
                </button>

                <!-- Media Container -->
                <div id="lightbox-media-container"
                    class="relative w-full h-full flex items-center justify-center opacity-100 transition-opacity duration-300">
                    <!-- Image or Video will be injected here -->
                    <img id="lightbox-img" class="max-h-full max-w-full object-contain shadow-2xl hidden" src="" alt="" />
                    <iframe id="lightbox-video" class="w-full h-full max-w-[1000px] max-h-[560px] shadow-2xl hidden"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>

                <!-- Next Button -->
                <button
                    class="absolute right-2 lg:right-4 text-gray-400 hover:text-primary p-2 focus:outline-none group z-40"
                    id="lightbox-next">
                    <span
                        class="material-icons text-4xl lg:text-5xl group-hover:translate-x-1 transition-transform">chevron_right</span>
                </button>
            </div>

            <!-- Description Panel (Floating) -->
            <div id="lightbox-desc-panel"
                class="bg-white dark:bg-surface-dark border-t border-gray-200 dark:border-gray-700 p-4 absolute bottom-[100px] left-0 w-full shadow-lg transition-all duration-300 transform translate-y-[100%] opacity-0 z-40">
                <div class="container mx-auto flex justify-between items-start">
                    <div class="max-w-3xl">
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="material-icons text-sm text-gray-500">copyright</span>
                            <span class="text-xs font-bold uppercase text-gray-500 tracking-wide"
                                id="lightbox-credit"></span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1" id="lightbox-title"></h3>
                        <p class="text-gray-800 dark:text-gray-200 text-sm leading-relaxed" id="lightbox-desc"></p>
                    </div>
                    <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                        onclick="toggleDescription()"> <!-- Note: toggleDescription must be global -->
                        <span class="material-icons">close</span>
                    </button>
                </div>
            </div>

            <!-- Thumbnails Strip -->
            <div
                class="h-[100px] w-full bg-black border-t border-gray-800 flex items-center justify-center z-50 flex-shrink-0">
                <div class="w-full max-w-6xl px-8 relative">
                    <button class="absolute left-0 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white"
                        id="thumbs-scroll-left">
                        <span class="material-icons">chevron_left</span>
                    </button>
                    <div class="flex space-x-2 overflow-x-auto thumb-scroll py-2 px-1 scroll-smooth"
                        id="lightbox-thumbnails">
                        <!-- Thumbnails injected via JS -->
                    </div>
                    <button class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white"
                        id="thumbs-scroll-right">
                        <span class="material-icons">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php
	}

    private function parse_video_url( $url ) {
        $video_id = '';
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        if ( preg_match( $pattern, $url, $matches ) ) {
            $video_id = $matches[1];
        }

        if ( empty( $video_id ) ) {
            return false;
        }

        return [
            'id' => $video_id,
            'embed' => 'https://www.youtube.com/embed/' . $video_id . '?autoplay=1',
            'thumb' => 'https://img.youtube.com/vi/' . $video_id . '/maxresdefault.jpg',
        ];
    }
}
