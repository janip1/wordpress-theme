<?php
/**
 * Base Post Type
 * Abstract base class for custom post types
 *
 * @package MindTree
 */

namespace MindTree\PostTypes;

use MindTree\Interfaces\PostTypeInterface;
use MindTree\ACF\FieldGroupGenerator;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Base Post Type Abstract Class
 * Provides common functionality for custom post types
 */
abstract class BasePostType implements PostTypeInterface {

	/**
	 * Post type slug
	 * @var string
	 */
	protected string $post_type = '';

	/**
	 * Post type labels
	 * @var array
	 */
	protected array $labels = [];

	/**
	 * Post type arguments
	 * @var array
	 */
	protected array $args = [];

	/**
	 * Constructor
	 */
	public function __construct() {
		if (empty($this->post_type)) {
			return;
		}

		add_action('init', [$this, 'register']);
		add_action('acf/init', [$this, 'registerFields']);
	}

	/**
	 * Register the custom post type
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = $this->get_labels();
		$args = $this->get_args();

		$args['labels'] = $labels;

		register_post_type($this->post_type, $args);
	}

	/**
	 * Get post type labels
	 * Override this method to customize labels
	 *
	 * @return array
	 */
	protected function get_labels(): array {
		if (!empty($this->labels)) {
			return $this->labels;
		}

		$singular = $this->get_singular_label();
		$plural = $this->get_plural_label();

		return [
			'name'                  => $plural,
			'singular_name'         => $singular,
			'menu_name'             => $plural,
			'name_admin_bar'        => $singular,
			'add_new'               => sprintf(__('Add New', 'mindtree')),
			'add_new_item'          => sprintf(__('Add New %s', 'mindtree'), $singular),
			'new_item'              => sprintf(__('New %s', 'mindtree'), $singular),
			'edit_item'             => sprintf(__('Edit %s', 'mindtree'), $singular),
			'view_item'             => sprintf(__('View %s', 'mindtree'), $singular),
			'all_items'             => sprintf(__('All %s', 'mindtree'), $plural),
			'search_items'          => sprintf(__('Search %s', 'mindtree'), $plural),
			'parent_item_colon'     => sprintf(__('Parent %s:', 'mindtree'), $singular),
			'not_found'             => sprintf(__('No %s found.', 'mindtree'), strtolower($plural)),
			'not_found_in_trash'    => sprintf(__('No %s found in Trash.', 'mindtree'), strtolower($plural)),
		];
	}

	/**
	 * Get post type arguments
	 * Override this method to customize args
	 *
	 * @return array
	 */
	protected function get_args(): array {
		if (!empty($this->args)) {
			return $this->args;
		}

		return [
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => ['slug' => $this->post_type],
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => $this->get_menu_icon(),
			'show_in_rest'       => true,
			'supports'           => $this->get_supports(),
		];
	}

	/**
	 * Get post type supports
	 * Override this method to customize supports
	 *
	 * @return array
	 */
	protected function get_supports(): array {
		return ['title', 'editor', 'thumbnail', 'excerpt'];
	}

	/**
	 * Get menu icon
	 * Override this method to customize icon
	 *
	 * @return string
	 */
	protected function get_menu_icon(): string {
		return 'dashicons-admin-post';
	}

	/**
	 * Get singular label
	 * Override this method or set directly
	 *
	 * @return string
	 */
	abstract protected function get_singular_label(): string;

	/**
	 * Get plural label
	 * Override this method or set directly
	 *
	 * @return string
	 */
	abstract protected function get_plural_label(): string;

	/**
	 * Register ACF fields for this post type
	 * Override this method to add fields
	 *
	 * @return void
	 */
	public function registerFields(): void {
		// Override in child class to add ACF fields
	}

	/**
	 * Get the post type slug
	 *
	 * @return string
	 */
	public function get_post_type(): string {
		return $this->post_type;
	}

	/**
	 * Get FieldGroupGenerator instance for this post type
	 * Helper method to quickly create field groups
	 *
	 * @param string $key Field group key
	 * @param string $title Field group title
	 * @return FieldGroupGenerator
	 */
	protected function create_field_group(string $key, string $title): FieldGroupGenerator {
		return (new FieldGroupGenerator())
			->key($key)
			->title($title)
			->for('post_type', $this->post_type);
	}
}
