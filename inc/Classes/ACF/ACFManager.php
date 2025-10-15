<?php
/**
 * ACF Manager Class
 *
 * @package MindTree
 */

namespace MindTree\ACF;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Manages Advanced Custom Fields integration
 */
class ACFManager {

	/**
	 * Instance of this class
	 * @var ACFManager
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return ACFManager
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
		$this->init_hooks();
		$this->setup_acf_json();
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_filter('acf/settings/save_json', [$this, 'set_acf_json_save_path']);
		add_filter('acf/settings/load_json', [$this, 'set_acf_json_load_path']);

		// Hide ACF menu in admin (optional - uncomment if you want to hide it)
		// add_filter('acf/settings/show_admin', '__return_false');

		// Register ACF Blocks (if using ACF Blocks)
		add_action('acf/init', [$this, 'register_acf_blocks']);

		// Add theme options page (if needed)
		add_action('acf/init', [$this, 'register_options_page']);

		// Initialize flexible content layouts (programmatic approach)
		// Uncomment the line below to register flexible content programmatically
		// FlexibleContentLayouts::get_instance();
	}

	/**
	 * Setup ACF JSON for version control
	 */
	private function setup_acf_json() {
		// Create acf-json directory if it doesn't exist
		$acf_json_dir = THEME_DIR . '/acf-json';
		if (!file_exists($acf_json_dir)) {
			wp_mkdir_p($acf_json_dir);
		}
	}

	/**
	 * Set ACF JSON save path
	 *
	 * @param string $path
	 * @return string
	 */
	public function set_acf_json_save_path($path) {
		return THEME_DIR . '/acf-json';
	}

	/**
	 * Set ACF JSON load path
	 *
	 * @param array $paths
	 * @return array
	 */
	public function set_acf_json_load_path($paths) {
		$paths[] = THEME_DIR . '/acf-json';
		return $paths;
	}

	/**
	 * Register ACF Blocks
	 */
	public function register_acf_blocks() {
		// Check if function exists
		if (!function_exists('acf_register_block_type')) {
			return;
		}

		// Example block registration
		acf_register_block_type([
			'name'              => 'hero-section',
			'title'             => __('Hero Section', 'mindtree'),
			'description'       => __('A custom hero section block.', 'mindtree'),
			'render_template'   => 'template-parts/blocks/hero-section.php',
			'category'          => 'formatting',
			'icon'              => 'cover-image',
			'keywords'          => ['hero', 'banner', 'header'],
			'supports'          => [
				'align' => ['wide', 'full'],
				'mode'  => false,
			],
		]);

		// Add more blocks as needed
	}

	/**
	 * Register ACF Options Page
	 */
	public function register_options_page() {
		// Check if function exists
		if (!function_exists('acf_add_options_page')) {
			return;
		}

		// Main options page
		acf_add_options_page([
			'page_title'    => __('Theme Settings', 'mindtree'),
			'menu_title'    => __('Theme Settings', 'mindtree'),
			'menu_slug'     => 'theme-settings',
			'capability'    => 'edit_posts',
			'redirect'      => false,
			'icon_url'      => 'dashicons-admin-generic',
			'position'      => 60,
		]);

		// Add sub-pages if needed
		acf_add_options_sub_page([
			'page_title'    => __('Header Settings', 'mindtree'),
			'menu_title'    => __('Header', 'mindtree'),
			'parent_slug'   => 'theme-settings',
		]);

		acf_add_options_sub_page([
			'page_title'    => __('Footer Settings', 'mindtree'),
			'menu_title'    => __('Footer', 'mindtree'),
			'parent_slug'   => 'theme-settings',
		]);
	}
}
