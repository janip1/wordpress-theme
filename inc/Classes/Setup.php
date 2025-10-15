<?php
/**
 * Theme Setup Class
 *
 * @package MindTree
 */

namespace MindTree;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Handles theme setup and configuration
 */
class Setup {

	/**
	 * Instance of this class
	 * @var Setup
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Setup
	 */
	public static function get_instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		// Call setup immediately since we're already in after_setup_theme
		$this->setup_theme();

		// Register other hooks
		add_action('widgets_init', [$this, 'register_sidebars']);
		add_filter('excerpt_length', [$this, 'custom_excerpt_length']);
	}

	/**
	 * Setup theme features
	 */
	public function setup_theme() {
		// Make theme available for translation
		load_theme_textdomain('mindtree', THEME_DIR . '/languages');

		// Add default posts and comments RSS feed links to head
		add_theme_support('automatic-feed-links');

		// Let WordPress manage the document title
		add_theme_support('title-tag');

		// Enable support for Post Thumbnails
		add_theme_support('post-thumbnails');

		// Add custom image sizes
		add_image_size('featured-large', 1200, 600, true);
		add_image_size('featured-medium', 800, 400, true);
		add_image_size('featured-small', 400, 300, true);

		// Register navigation menus
		register_nav_menus([
			'primary' => __('Primary Menu', 'mindtree'),
			'footer'  => __('Footer Menu', 'mindtree'),
		]);

		// Switch default core markup to output valid HTML5
		add_theme_support('html5', [
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]);

		// Add theme support for selective refresh for widgets
		add_theme_support('customize-selective-refresh-widgets');

		// Add support for custom logo
		add_theme_support('custom-logo', [
			'height'      => 100,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		]);

		// Add support for editor styles
		add_theme_support('editor-styles');
		add_editor_style('assets/css/editor-style.css');

		// Add support for responsive embeds
		add_theme_support('responsive-embeds');

		// Add support for wide and full aligned images
		add_theme_support('align-wide');
	}

	/**
	 * Register widget areas
	 */
	public function register_sidebars() {
		register_sidebar([
			'name'          => __('Main Sidebar', 'mindtree'),
			'id'            => 'sidebar-1',
			'description'   => __('Add widgets here.', 'mindtree'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		]);

		register_sidebar([
			'name'          => __('Footer Widget Area', 'mindtree'),
			'id'            => 'footer-1',
			'description'   => __('Add widgets for footer.', 'mindtree'),
			'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		]);
	}

	/**
	 * Custom excerpt length
	 *
	 * @param int $length
	 * @return int
	 */
	public function custom_excerpt_length($length) {
		return 30;
	}
}
