<?php
/**
 * Assets Management Class
 *
 * @package MindTree
 */

namespace MindTree;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Handles enqueueing of styles and scripts
 */
class Assets {

	/**
	 * Instance of this class
	 * @var Assets
	 */
	private static $instance = null;

	/**
	 * Manifest data
	 * @var array|null
	 */
	private $manifest = null;

	/**
	 * Get singleton instance
	 *
	 * @return Assets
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
		$this->load_manifest();
		$this->init_hooks();
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
		add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
	}

	/**
	 * Load Vite manifest file
	 */
	private function load_manifest() {
		$manifest_path = THEME_DIR . '/assets/dist/.vite/manifest.json';

		if (file_exists($manifest_path)) {
			$manifest_content = file_get_contents($manifest_path);
			$this->manifest = json_decode($manifest_content, true);
		}
	}

	/**
	 * Get asset URL from manifest
	 *
	 * @param string $entry Entry name from vite.config.js
	 * @return string|false Asset URL or false if not found
	 */
	private function get_asset_url(string $entry) {
		// If manifest exists, use hashed filename
		if ($this->manifest && isset($this->manifest[$entry])) {
			$file = $this->manifest[$entry]['file'];
			return THEME_URI . '/assets/dist/' . $file;
		}

		// Fallback to source files in development
		$source_map = [
			'assets/src/js/main.js' => '/assets/src/js/main.js',
			'assets/src/css/style.css' => '/assets/src/css/style.css',
			'assets/src/js/admin.js' => '/assets/src/js/admin.js',
			'assets/src/css/admin.css' => '/assets/src/css/admin.css',
		];

		if (isset($source_map[$entry])) {
			$source_path = THEME_DIR . $source_map[$entry];
			if (file_exists($source_path)) {
				return THEME_URI . $source_map[$entry];
			}
		}

		return false;
	}

	/**
	 * Get asset version from manifest
	 *
	 * @param string $entry Entry name
	 * @return string Version string
	 */
	private function get_asset_version(string $entry): string {
		// If we have a manifest with hashed files, we don't need version query string
		if ($this->manifest && isset($this->manifest[$entry])) {
			return ''; // Hash is in filename, no version needed
		}

		// In development, use theme version with timestamp
		return THEME_VERSION . '.' . time();
	}

	/**
	 * Enqueue frontend styles and scripts
	 */
	public function enqueue_frontend_assets() {
		// Main stylesheet
		$style_url = $this->get_asset_url('assets/src/css/style.css');
		if ($style_url) {
			wp_enqueue_style(
				'mindtree-style',
				$style_url,
				[],
				$this->get_asset_version('assets/src/css/style.css')
			);
		}

		// Main JavaScript file
		$script_url = $this->get_asset_url('assets/src/js/main.js');
		if ($script_url) {
			wp_enqueue_script(
				'mindtree-scripts',
				$script_url,
				['jquery'],
				$this->get_asset_version('assets/src/js/main.js'),
				true
			);

			// Localize script for AJAX
			wp_localize_script('mindtree-scripts', 'themeData', [
				'ajaxUrl' => admin_url('admin-ajax.php'),
				'nonce'   => wp_create_nonce('mindtree_nonce'),
				'siteUrl' => home_url('/'),
			]);
		}

		// Comment reply script for threaded comments
		if (is_singular() && comments_open() && get_option('thread_comments')) {
			wp_enqueue_script('comment-reply');
		}
	}

	/**
	 * Enqueue admin styles and scripts
	 */
	public function enqueue_admin_assets($hook) {
		// Admin CSS
		$admin_style_url = $this->get_asset_url('assets/src/css/admin.css');
		if ($admin_style_url) {
			wp_enqueue_style(
				'mindtree-admin',
				$admin_style_url,
				[],
				$this->get_asset_version('assets/src/css/admin.css')
			);
		}

		// Admin JavaScript
		$admin_script_url = $this->get_asset_url('assets/src/js/admin.js');
		if ($admin_script_url) {
			wp_enqueue_script(
				'mindtree-admin',
				$admin_script_url,
				['jquery'],
				$this->get_asset_version('assets/src/js/admin.js'),
				true
			);
		}
	}
}
