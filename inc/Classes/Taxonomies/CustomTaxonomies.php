<?php
/**
 * Custom Taxonomies Class
 *
 * @package MindTree
 */

namespace MindTree\Taxonomies;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Registers custom taxonomies
 */
class CustomTaxonomies {

	/**
	 * Instance of this class
	 * @var CustomTaxonomies
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return CustomTaxonomies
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
		add_action('init', [$this, 'register_taxonomies']);
	}

	/**
	 * Register custom taxonomies
	 */
	public function register_taxonomies() {
		// Example: Portfolio Category
		$this->register_portfolio_category();

		// Add more taxonomies as needed
	}

	/**
	 * Register Portfolio Category taxonomy
	 */
	private function register_portfolio_category() {
		$labels = [
			'name'              => _x('Portfolio Categories', 'taxonomy general name', 'mindtree'),
			'singular_name'     => _x('Portfolio Category', 'taxonomy singular name', 'mindtree'),
			'search_items'      => __('Search Portfolio Categories', 'mindtree'),
			'all_items'         => __('All Portfolio Categories', 'mindtree'),
			'parent_item'       => __('Parent Portfolio Category', 'mindtree'),
			'parent_item_colon' => __('Parent Portfolio Category:', 'mindtree'),
			'edit_item'         => __('Edit Portfolio Category', 'mindtree'),
			'update_item'       => __('Update Portfolio Category', 'mindtree'),
			'add_new_item'      => __('Add New Portfolio Category', 'mindtree'),
			'new_item_name'     => __('New Portfolio Category Name', 'mindtree'),
			'menu_name'         => __('Categories', 'mindtree'),
		];

		$args = [
			'hierarchical'      => true,
			'labels'            => $labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => ['slug' => 'portfolio-category'],
		];

		register_taxonomy('portfolio_category', ['portfolio'], $args);
	}
}
