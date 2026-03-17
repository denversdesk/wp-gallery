<?php
/**
 * Plugin Name: AMK Media Gallery
 * Plugin URI: https://actionaid.org
 * Description: An Elementor widget for creating interactive media galleries with images and YouTube videos. Features a lightbox with slide animations and thumbnail navigation.
 * Version: 1.0.0
 * Author: Action Aid
 * Author URI: https://actionaid.org
 * Text Domain: amk-gallery
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Elementor tested up to: 3.20
 * Elementor Pro tested up to: 3.20
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Main AMK Media Gallery Class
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
    const MINIMUM_PHP_VERSION = '7.0';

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
        add_action( 'plugins_loaded', [ $this, 'init' ] );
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

        // Register Widget Styles
        add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'widget_styles' ] );

        // Register Widget Scripts
        add_action( 'elementor/frontend/after_register_scripts', [ $this, 'widget_scripts' ] );
    }

    /**
     * Admin notice for missing Elementor
     */
    public function admin_notice_missing_main_plugin() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'amk-gallery' ),
            '<strong>' . esc_html__( 'AMK Media Gallery', 'amk-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'amk-gallery' ) . '</strong>'
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice for minimum Elementor version
     */
    public function admin_notice_minimum_elementor_version() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'amk-gallery' ),
            '<strong>' . esc_html__( 'AMK Media Gallery', 'amk-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'amk-gallery' ) . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice for minimum PHP version
     */
    public function admin_notice_minimum_php_version() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'amk-gallery' ),
            '<strong>' . esc_html__( 'AMK Media Gallery', 'amk-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'PHP', 'amk-gallery' ) . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Register Widgets
     */
    public function register_widgets( $widgets_manager ) {
        require_once( __DIR__ . '/widgets/class-amk-gallery-widget.php' );
        $widgets_manager->register( new \AMK_Gallery_Widget() );
    }

    /**
     * Register Widget Styles
     */
    public function widget_styles() {
        wp_register_style( 'amk-gallery-style', plugins_url( 'assets/css/gallery-style.css', __FILE__ ), [], self::VERSION );
        wp_enqueue_style( 'amk-gallery-style' );

        // Enqueue Google Material Icons
        wp_enqueue_style( 'material-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons', [], null );
    }

    /**
     * Register Widget Scripts
     */
    public function widget_scripts() {
        wp_register_script( 'amk-gallery-script', plugins_url( 'assets/js/gallery-script.js', __FILE__ ), [ 'jquery' ], self::VERSION, true );
        wp_enqueue_script( 'amk-gallery-script' );
    }
}

AMK_Media_Gallery::instance();

/**
 * Extract YouTube Video ID from various URL formats
 */
function amk_extract_youtube_id( $url ) {
    if ( empty( $url ) ) {
        return false;
    }

    // Remove whitespace
    $url = trim( $url );

    // Pattern 1: youtube.com/watch?v=VIDEO_ID
    if ( preg_match( '/youtube\.com\/watch\?v=([^\&\?\/]+)/', $url, $match ) ) {
        return $match[1];
    }

    // Pattern 2: youtube.com/embed/VIDEO_ID
    if ( preg_match( '/youtube\.com\/embed\/([^\&\?\/]+)/', $url, $match ) ) {
        return $match[1];
    }

    // Pattern 3: youtu.be/VIDEO_ID
    if ( preg_match( '/youtu\.be\/([^\&\?\/]+)/', $url, $match ) ) {
        return $match[1];
    }

    // Pattern 4: youtube.com/v/VIDEO_ID
    if ( preg_match( '/youtube\.com\/v\/([^\&\?\/]+)/', $url, $match ) ) {
        return $match[1];
    }

    return false;
}

/**
 * Get YouTube Thumbnail URL
 */
function amk_get_youtube_thumbnail( $video_id ) {
    if ( empty( $video_id ) ) {
        return '';
    }
    return 'https://img.youtube.com/vi/' . esc_attr( $video_id ) . '/maxresdefault.jpg';
}
