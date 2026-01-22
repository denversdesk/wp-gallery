<?php
/**
 * Plugin Name: AMK Media Gallery
 * Description: An Elementor widget for a responsive media gallery with lightbox.
 * Version: 1.0.0
 * Author: Jules
 * Text Domain: amk-media-gallery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Plugin Class
 */
final class AMK_Media_Gallery {

	/**
	 * Plugin Version
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Minimum PHP Version
	 */
	const MINIMUM_PHP_VERSION = '7.3';

	/**
	 * Instance
	 */
	private static $_instance = null;

	/**
	 * Instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'i18n' ] );
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	/**
	 * Load Textdomain
	 */
	public function i18n() {
		load_plugin_textdomain( 'amk-media-gallery' );
	}

	/**
	 * Initialize the plugin
	 */
	public function init() {
		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		// Register Widget
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );

        // Register Assets
        add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ] );
        add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_styles' ] );
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have Elementor installed or activated.
	 */
	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'amk-media-gallery' ),
			'<strong>' . esc_html__( 'AMK Media Gallery', 'amk-media-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'amk-media-gallery' ) . '</strong>'
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have a minimum required Elementor version.
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'amk-media-gallery' ),
			'<strong>' . esc_html__( 'AMK Media Gallery', 'amk-media-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'amk-media-gallery' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have a minimum required PHP version.
	 */
	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'amk-media-gallery' ),
			'<strong>' . esc_html__( 'AMK Media Gallery', 'amk-media-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'amk-media-gallery' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Register Widgets
	 *
	 * Load widgets files and register them with Elementor.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once( __DIR__ . '/widgets/amk-gallery-widget.php' );
		$widgets_manager->register( new \AMK_Gallery_Widget() );
	}

    public function register_scripts() {
        // Enqueue Tailwind (CDN)
        wp_register_script( 'tailwind', 'https://cdn.tailwindcss.com?plugins=forms,typography', [], null, false );

        // Tailwind Config
        $tailwind_config = '
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        colors: {
                            primary: "#FF914D",
                            secondary: "#D4AF37",
                            "background-light": "#F9FAFB",
                            "background-dark": "#121212",
                            "surface-light": "#FFFFFF",
                            "surface-dark": "#1E1E1E",
                            "overlay-dark": "rgba(0, 0, 0, 0.85)",
                        },
                        fontFamily: {
                            display: ["Playfair Display", "serif"],
                            sans: ["Roboto", "sans-serif"],
                        },
                        borderRadius: {
                            DEFAULT: "0.25rem",
                            lg: "0.5rem",
                            xl: "1rem",
                        },
                        spacing: {
                            "128": "32rem",
                        }
                    },
                },
            };
        ';
        // Add config BEFORE Tailwind loads
        wp_add_inline_script( 'tailwind', $tailwind_config, 'before' );

        // Gallery JS
        wp_register_script( 'amk-gallery-js', plugins_url( 'assets/js/gallery.js', __FILE__ ), ['jquery'], '1.0.0', true );
    }

    public function register_styles() {
        // Google Fonts
        wp_register_style( 'google-fonts-playfair-roboto', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500;700&display=swap', [], null );
        wp_register_style( 'google-fonts-material-icons', 'https://fonts.googleapis.com/css2?family=Material+Icons&display=swap', [], null );

        // Gallery CSS
        wp_register_style( 'amk-gallery-css', plugins_url( 'assets/css/gallery.css', __FILE__ ), [], '1.0.0' );
    }

}

AMK_Media_Gallery::instance();
