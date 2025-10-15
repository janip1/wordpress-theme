<?php
/**
 * Custom Post Types Manager
 * Manages registration of all custom post types
 *
 * @package MindTree
 */

namespace MindTree\PostTypes;

use MindTree\Interfaces\PostTypeInterface;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Custom Post Types Manager Class
 * Initializes all custom post type classes
 */
class CustomPostTypes {

	/**
	 * Instance of this class
	 * @var CustomPostTypes
	 */
	private static $instance = null;

	/**
	 * Registered post type classes
	 * @var array
	 */
	private array $post_types = [];

	/**
	 * Get singleton instance
	 *
	 * @return CustomPostTypes
	 */
	public static function get_instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 * Register all post type classes
	 */
	private function __construct() {
		$this->register_post_types();
	}

	/**
	 * Register all custom post type classes
	 * Add your custom post type classes here
	 *
	 * @return void
	 */
	private function register_post_types(): void {
		// Register built-in example post types
		$this->add_post_type(new PortfolioPostType());
		$this->add_post_type(new TeamMemberPostType());

		// Register your custom post types here
		// Example: $this->add_post_type(new WarningsPostType());

		/**
		 * Allow other plugins/themes to register post types
		 *
		 * @param CustomPostTypes $this Instance of this class
		 */
		do_action('mindtree_register_post_types', $this);
	}

	/**
	 * Add a post type class
	 *
	 * @param PostTypeInterface $post_type Post type instance
	 * @return void
	 */
	public function add_post_type(PostTypeInterface $post_type): void {
		$this->post_types[] = $post_type;
	}

	/**
	 * Get all registered post types
	 *
	 * @return array
	 */
	public function get_post_types(): array {
		return $this->post_types;
	}
}
