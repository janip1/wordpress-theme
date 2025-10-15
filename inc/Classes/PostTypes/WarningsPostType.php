<?php
/**
 * Warnings Post Type
 * Example custom post type implementation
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
 * Warnings Post Type Class
 * Example implementation of a custom post type with ACF fields
 */
class WarningsPostType implements PostTypeInterface {

	/**
	 * Post type slug
	 * @var string
	 */
	private string $post_type = 'warning';

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action('init', [$this, 'register']);
		add_action('acf/init', [$this, 'registerFields']);
	}

	/**
	 * Register the custom post type
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = [
			'name'                  => _x('Warnings', 'Post type general name', 'mindtree'),
			'singular_name'         => _x('Warning', 'Post type singular name', 'mindtree'),
			'menu_name'             => _x('Warnings', 'Admin Menu text', 'mindtree'),
			'name_admin_bar'        => _x('Warning', 'Add New on Toolbar', 'mindtree'),
			'add_new'               => __('Add New', 'mindtree'),
			'add_new_item'          => __('Add New Warning', 'mindtree'),
			'new_item'              => __('New Warning', 'mindtree'),
			'edit_item'             => __('Edit Warning', 'mindtree'),
			'view_item'             => __('View Warning', 'mindtree'),
			'all_items'             => __('All Warnings', 'mindtree'),
			'search_items'          => __('Search Warnings', 'mindtree'),
			'not_found'             => __('No warnings found.', 'mindtree'),
			'not_found_in_trash'    => __('No warnings found in Trash.', 'mindtree'),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => ['slug' => 'warnings'],
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 25,
			'menu_icon'          => 'dashicons-warning',
			'show_in_rest'       => true,
			'supports'           => ['title', 'editor', 'thumbnail', 'custom-fields'],
		];

		register_post_type($this->post_type, $args);
	}

	/**
	 * Register ACF fields for this post type
	 *
	 * @return void
	 */
	public function registerFields(): void {
		$field_group = new FieldGroupGenerator();
		$field_group
			->key('warning_fields')
			->title('Warning Details')
			->for('post_type', $this->post_type)
			->addWysiwygField('warning_address', 'Address', 100)
			->addWysiwygField('warning_subject', 'Subject', 100)
			->addRelation('warning_supervisor', 'Supervisor', 'supervisor')
			->addDatePicker('warning_start_date', 'Active From')
			->addDatePicker('warning_end_date', 'Active Until')
			->addFileField('warning_document', 'Document', '', 'pdf,doc,docx')
			->register();
	}
}
