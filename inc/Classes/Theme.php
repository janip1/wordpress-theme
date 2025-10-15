<?php
/**
 * Main Theme Class
 *
 * @package MindTree
 */

namespace MindTree;

use MindTree\Security\Security;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Singleton Theme Class
 * Orchestrates all theme functionality
 */
class Theme {

	/**
	 * Instance of this class
	 * @var Theme
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Theme
	 */
	public static function get_instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 * Initialize all theme components
	 */
	private function __construct() {
		$this->init_classes();
	}

	/**
	 * Initialize theme classes
	 */
	private function init_classes() {
		// Tracy Debugger (only in debug mode)
		if (WP_DEBUG) {
			Debug\TracyDebugger::get_instance();
		}

		// Core theme setup
		Setup::get_instance();

		// Assets management
		Assets::get_instance();

		// Security enhancements
		Security::get_instance();

		// Latte templating engine
		Templating\LatteEngine::get_instance();

		// ACF integration
		if (class_exists('ACF')) {
			ACF\ACFManager::get_instance();
			ACF\FlexibleContentLayouts::get_instance();
		}

		// Custom Post Types
		PostTypes\CustomPostTypes::get_instance();

		// Custom Taxonomies
		Taxonomies\CustomTaxonomies::get_instance();

		// Widgets
		Widgets\CustomWidgets::get_instance();
	}

	/**
	 * Prevent cloning
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing
	 */
	public function __wakeup() {}
}
