<?php
/**
 * Portfolio Post Type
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
 * Portfolio Post Type Class
 */
class PortfolioPostType implements PostTypeInterface {

	/**
	 * Post type slug
	 * @var string
	 */
	private string $post_type = 'portfolio';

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
			'name'                  => _x('Portfolio', 'Post type general name', 'mindtree'),
			'singular_name'         => _x('Portfolio Item', 'Post type singular name', 'mindtree'),
			'menu_name'             => _x('Portfolio', 'Admin Menu text', 'mindtree'),
			'name_admin_bar'        => _x('Portfolio Item', 'Add New on Toolbar', 'mindtree'),
			'add_new'               => __('Add New', 'mindtree'),
			'add_new_item'          => __('Add New Portfolio Item', 'mindtree'),
			'new_item'              => __('New Portfolio Item', 'mindtree'),
			'edit_item'             => __('Edit Portfolio Item', 'mindtree'),
			'view_item'             => __('View Portfolio Item', 'mindtree'),
			'all_items'             => __('All Portfolio', 'mindtree'),
			'search_items'          => __('Search Portfolio', 'mindtree'),
			'parent_item_colon'     => __('Parent Portfolio:', 'mindtree'),
			'not_found'             => __('No portfolio items found.', 'mindtree'),
			'not_found_in_trash'    => __('No portfolio items found in Trash.', 'mindtree'),
			'featured_image'        => _x('Portfolio Image', 'Overrides the "Featured Image" phrase', 'mindtree'),
			'set_featured_image'    => _x('Set portfolio image', 'Overrides the "Set featured image" phrase', 'mindtree'),
			'remove_featured_image' => _x('Remove portfolio image', 'Overrides the "Remove featured image" phrase', 'mindtree'),
			'use_featured_image'    => _x('Use as portfolio image', 'Overrides the "Use as featured image" phrase', 'mindtree'),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => ['slug' => 'portfolio'],
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-portfolio',
			'show_in_rest'       => true,
			'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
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
			->key('portfolio_details')
			->title('Portfolio Details')
			->for('post_type', $this->post_type)
			->addTextField('portfolio_client', 'Client Name', 50)
			->addUrlField('portfolio_url', 'Project URL')
			->addDatePicker('portfolio_completion_date', 'Completion Date')
			->addTextAreaField('portfolio_services', 'Services Provided')
			->addImageField('portfolio_featured_work', 'Featured Work Image')
			->register();
	}
}
