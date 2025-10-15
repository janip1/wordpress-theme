<?php
/**
 * Custom Widgets Class
 *
 * @package MindTree
 */

namespace MindTree\Widgets;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Registers custom widgets
 */
class CustomWidgets {

	/**
	 * Instance of this class
	 * @var CustomWidgets
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return CustomWidgets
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
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_action('widgets_init', [$this, 'register_widgets']);
	}

	/**
	 * Register widgets
	 */
	public function register_widgets() {
		// Register custom widgets here
		// Example: register_widget('MindTree\Widgets\RecentPostsWidget');
	}
}
