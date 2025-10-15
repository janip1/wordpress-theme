<?php
/**
 * Team Member Post Type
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
 * Team Member Post Type Class
 */
class TeamMemberPostType implements PostTypeInterface {

	/**
	 * Post type slug
	 * @var string
	 */
	private string $post_type = 'team_member';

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
			'name'               => _x('Team Members', 'post type general name', 'mindtree'),
			'singular_name'      => _x('Team Member', 'post type singular name', 'mindtree'),
			'menu_name'          => _x('Team', 'admin menu', 'mindtree'),
			'add_new'            => _x('Add New', 'team member', 'mindtree'),
			'add_new_item'       => __('Add New Team Member', 'mindtree'),
			'edit_item'          => __('Edit Team Member', 'mindtree'),
			'new_item'           => __('New Team Member', 'mindtree'),
			'view_item'          => __('View Team Member', 'mindtree'),
			'all_items'          => __('All Team Members', 'mindtree'),
			'search_items'       => __('Search Team Members', 'mindtree'),
			'not_found'          => __('No team members found', 'mindtree'),
			'not_found_in_trash' => __('No team members found in Trash', 'mindtree'),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => ['slug' => 'team'],
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 21,
			'menu_icon'          => 'dashicons-groups',
			'show_in_rest'       => true,
			'supports'           => ['title', 'editor', 'thumbnail'],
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
			->key('team_member_details')
			->title('Team Member Details')
			->for('post_type', $this->post_type)
			->addTextField('team_member_position', 'Position/Title', 50)
			->addTextField('team_member_email', 'Email Address', 50)
			->addTextField('team_member_phone', 'Phone Number', 50)
			->addTextField('team_member_linkedin', 'LinkedIn Profile', 100)
			->addTextField('team_member_twitter', 'Twitter Handle', 50)
			->addNumberField('team_member_order', 'Display Order')
			->register();
	}
}
