<?php
/**
 * Flexible Content Layouts
 * Register flexible content field group with layouts programmatically
 *
 * @package MindTree
 */

namespace MindTree\ACF;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Flexible Content Layouts Class
 * Example of setting up flexible content programmatically
 */
class FlexibleContentLayouts {

	/**
	 * Instance of this class
	 * @var FlexibleContentLayouts
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return FlexibleContentLayouts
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
		add_action('acf/init', [$this, 'register_flexible_content']);
	}

	/**
	 * Register flexible content field group
	 *
	 * @return void
	 */
	public function register_flexible_content(): void {
		if (!function_exists('acf_add_local_field_group')) {
			return;
		}

		// Register the flexible content field group
		acf_add_local_field_group([
			'key' => 'group_page_builder',
			'title' => 'Page Builder',
			'fields' => [
				[
					'key' => 'field_content_layout',
					'label' => 'Content Layout',
					'name' => 'content_layout',
					'type' => 'flexible_content',
					'instructions' => 'Add content blocks to build your page',
					'required' => 0,
					'layouts' => [
						// Hero Section Layout
						$this->get_hero_layout(),

						// Content with Image Layout
						$this->get_content_image_layout(),

						// Text Block Layout
						$this->get_text_block_layout(),

						// Call to Action Layout
						$this->get_cta_layout(),

						// Team Grid Layout
						$this->get_team_grid_layout(),

						// Add more layouts here
					],
					'button_label' => 'Add Block',
					'min' => '',
					'max' => '',
				],
			],
			'location' => [
				[
					[
						'param' => 'post_type',
						'operator' => '==',
						'value' => 'page',
					],
				],
			],
			'menu_order' => 0,
			'position' => 'normal',
			'style' => 'seamless',
			'label_placement' => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen' => ['the_content'],
		]);
	}

	/**
	 * Get hero section layout
	 *
	 * @return array
	 */
	private function get_hero_layout(): array {
		return [
			'key' => 'layout_hero_section',
			'name' => 'hero_section',
			'label' => 'Hero Section',
			'display' => 'block',
			'sub_fields' => [
				FieldGroupGenerator::createSubField('text', 'hero_subtitle', 'Subtitle'),
				FieldGroupGenerator::createSubField('text', 'hero_title', 'Title', '', '', '', [
					'required' => 1,
					'wrapper' => ['width' => '100'],
				]),
				FieldGroupGenerator::createSubField('textarea', 'hero_description', 'Description'),
				FieldGroupGenerator::createSubField('text', 'hero_button_text', 'Button Text'),
				FieldGroupGenerator::createSubField('url', 'hero_button_link', 'Button Link'),
				FieldGroupGenerator::createSubField('image', 'hero_background_image', 'Background Image'),
			],
			'min' => '',
			'max' => '',
		];
	}

	/**
	 * Get content with image layout
	 *
	 * @return array
	 */
	private function get_content_image_layout(): array {
		return [
			'key' => 'layout_content_with_image',
			'name' => 'content_with_image',
			'label' => 'Content with Image',
			'display' => 'block',
			'sub_fields' => [
				FieldGroupGenerator::createSubField('text', 'section_title', 'Section Title', '', '', '', [
					'wrapper' => ['width' => '100'],
				]),
				FieldGroupGenerator::createSubField('textarea', 'section_content', 'Content', '', '', '', [
					'wrapper' => ['width' => '100'],
					'rows' => 6,
				]),
				FieldGroupGenerator::createSubField('image', 'section_image', 'Image'),
				FieldGroupGenerator::createSubField('select', 'image_position', 'Image Position', '', '', '', [
					'choices' => [
						'left' => 'Left',
						'right' => 'Right',
					],
					'default_value' => 'right',
					'wrapper' => ['width' => '50'],
				]),
				FieldGroupGenerator::createSubField('text', 'background_color', 'Background Color', '', '', '', [
					'wrapper' => ['width' => '50'],
					'placeholder' => '#ffffff',
				]),
			],
		];
	}

	/**
	 * Get text block layout
	 *
	 * @return array
	 */
	private function get_text_block_layout(): array {
		return [
			'key' => 'layout_text_block',
			'name' => 'text_block',
			'label' => 'Text Block',
			'display' => 'block',
			'sub_fields' => [
				FieldGroupGenerator::createSubField('text', 'text_title', 'Title', '', '', '', [
					'wrapper' => ['width' => '100'],
				]),
				FieldGroupGenerator::createSubField('textarea', 'text_content', 'Content', '', '', '', [
					'required' => 1,
					'wrapper' => ['width' => '100'],
					'rows' => 8,
				]),
				FieldGroupGenerator::createSubField('select', 'text_alignment', 'Text Alignment', '', '', '', [
					'choices' => [
						'left' => 'Left',
						'center' => 'Center',
						'right' => 'Right',
					],
					'default_value' => 'left',
					'wrapper' => ['width' => '50'],
				]),
				FieldGroupGenerator::createSubField('select', 'text_width', 'Content Width', '', '', '', [
					'choices' => [
						'narrow' => 'Narrow',
						'medium' => 'Medium',
						'full' => 'Full Width',
					],
					'default_value' => 'medium',
					'wrapper' => ['width' => '50'],
				]),
			],
		];
	}

	/**
	 * Get call to action layout
	 *
	 * @return array
	 */
	private function get_cta_layout(): array {
		return [
			'key' => 'layout_call_to_action',
			'name' => 'call_to_action',
			'label' => 'Call to Action',
			'display' => 'block',
			'sub_fields' => [
				FieldGroupGenerator::createSubField('text', 'cta_title', 'Title', '', '', '', [
					'required' => 1,
				]),
				FieldGroupGenerator::createSubField('textarea', 'cta_description', 'Description'),
				FieldGroupGenerator::createSubField('text', 'cta_button_text', 'Button Text', '', '', '', [
					'required' => 1,
					'wrapper' => ['width' => '50'],
				]),
				FieldGroupGenerator::createSubField('url', 'cta_button_link', 'Button Link', '', '', '', [
					'required' => 1,
					'wrapper' => ['width' => '50'],
				]),
				FieldGroupGenerator::createSubField('select', 'cta_style', 'CTA Style', '', '', '', [
					'choices' => [
						'primary' => 'Primary (Blue)',
						'secondary' => 'Secondary (Gray)',
						'success' => 'Success (Green)',
					],
					'default_value' => 'primary',
					'wrapper' => ['width' => '50'],
				]),
				FieldGroupGenerator::createSubField('image', 'cta_background', 'Background Image', '', '', '', [
					'wrapper' => ['width' => '50'],
				]),
			],
		];
	}

	/**
	 * Get team grid layout
	 *
	 * @return array
	 */
	private function get_team_grid_layout(): array {
		return [
			'key' => 'layout_team_grid',
			'name' => 'team_grid',
			'label' => 'Team Grid',
			'display' => 'block',
			'sub_fields' => [
				FieldGroupGenerator::createSubField('text', 'grid_title', 'Section Title'),
				FieldGroupGenerator::createSubField('textarea', 'grid_description', 'Section Description'),
				FieldGroupGenerator::createSubField('relationship', 'team_members', 'Select Team Members', 'team_member', '', '', [
					'required' => 1,
					'wrapper' => ['width' => '100'],
					'return_format' => 'object',
					'multiple' => 1,
				]),
				FieldGroupGenerator::createSubField('select', 'grid_columns', 'Columns', '', '', '', [
					'choices' => [
						'2' => '2 Columns',
						'3' => '3 Columns',
						'4' => '4 Columns',
					],
					'default_value' => '3',
				]),
			],
		];
	}
}
