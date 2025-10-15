<?php
/**
 * ACF Field Group Generator
 * Fluent interface for creating ACF field groups programmatically
 *
 * @package MindTree
 */

namespace MindTree\ACF;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Field Group Generator Class
 * Provides a fluent interface for building ACF field groups
 */
class FieldGroupGenerator {

	/**
	 * Field group key
	 * @var string
	 */
	private string $key;

	/**
	 * Field group title
	 * @var string
	 */
	private string $title;

	/**
	 * Field group fields
	 * @var array
	 */
	private array $fields = [];

	/**
	 * Field group location rules
	 * @var array
	 */
	private array $location = [];

	/**
	 * Menu order
	 * @var int
	 */
	private int $menu_order = 0;

	/**
	 * Position (normal, side, acf_after_title)
	 * @var string
	 */
	private string $position = 'normal';

	/**
	 * Style (default, seamless)
	 * @var string
	 */
	private string $style = 'default';

	/**
	 * Label placement
	 * @var string
	 */
	private string $label_placement = 'top';

	/**
	 * Instruction placement
	 * @var string
	 */
	private string $instruction_placement = 'label';

	/**
	 * Hide on screen elements
	 * @var array
	 */
	private array $hide_on_screen = [];

	/**
	 * Active status
	 * @var bool
	 */
	private bool $active = true;

	/**
	 * Description
	 * @var string
	 */
	private string $description = '';

	/**
	 * Show in REST API
	 * @var int
	 */
	private int $show_in_rest = 0;

	/**
	 * Constructor
	 *
	 * @param string $key Field group key
	 * @param string $title Field group title
	 */
	public function __construct(string $key = '', string $title = '') {
		$this->key = $key;
		$this->title = $title;
	}

	/**
	 * Set field group key
	 *
	 * @param string $key
	 * @return self
	 */
	public function key(string $key): self {
		$this->key = $key;
		return $this;
	}

	/**
	 * Set field group title
	 *
	 * @param string $title
	 * @return self
	 */
	public function title(string $title): self {
		$this->title = $title;
		return $this;
	}

	/**
	 * Add location rule
	 *
	 * @param string $param Parameter (post_type, page_template, etc.)
	 * @param string $value Value to match
	 * @param string $operator Comparison operator (==, !=)
	 * @return self
	 */
	public function for(string $param, string $value, string $operator = '=='): self {
		$this->location[] = [
			[
				'param' => $param,
				'operator' => $operator,
				'value' => $value
			]
		];
		return $this;
	}

	/**
	 * Add text field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param int $width Field width (0-100)
	 * @param string $name Field name (defaults to key)
	 * @param array $options Additional field options
	 * @return self
	 */
	public function addTextField(string $key, string $label, int $width = 50, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'text',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => $width,
				'class' => '',
				'id' => '',
			],
			'default_value' => '',
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add textarea field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addTextAreaField(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'textarea',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'default_value' => '',
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'rows' => 4,
			'placeholder' => '',
			'new_lines' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add WYSIWYG editor field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param int $width Field width
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addWysiwygField(string $key, string $label, int $width = 100, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'wysiwyg',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => $width,
				'class' => '',
				'id' => '',
			],
			'default_value' => '',
			'tabs' => 'all',
			'toolbar' => 'full',
			'media_upload' => 1,
			'delay' => 0,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add URL field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addUrlField(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'url',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'default_value' => '',
			'placeholder' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add number field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addNumberField(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'number',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'default_value' => '',
			'min' => '',
			'max' => '',
			'step' => '',
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add date picker field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addDatePicker(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'display_format' => 'd/m/Y',
			'return_format' => 'd/m/Y',
			'first_day' => 1,
			'allow_in_bindings' => 0,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add file field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param string $mimes Allowed MIME types
	 * @param array $options Additional options
	 * @return self
	 */
	public function addFileField(string $key, string $label, string $name = '', string $mimes = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'type' => 'file',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'return_format' => 'array',
			'library' => 'all',
			'min_size' => '',
			'max_size' => '',
			'mime_types' => $mimes,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add image field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addImageField(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'return_format' => 'array',
			'preview_size' => 'medium',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'max_width' => '',
			'max_height' => '',
			'mime_types' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add true/false (choice) field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addChoiceField(string $key, string $label, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => $label,
			'type' => 'true_false',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => 50,
				'class' => '',
				'id' => '',
			],
			'message' => '',
			'default_value' => 0,
			'allow_in_bindings' => 0,
			'ui_on_text' => 'Yes',
			'ui_off_text' => 'No',
			'ui' => 1,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add select field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $choices Field choices
	 * @param array $options Additional options
	 * @return self
	 */
	public function addSelectField(string $key, string $label, string $name = '', array $choices = [], array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => $label,
			'type' => 'select',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'choices' => $choices,
			'default_value' => false,
			'return_format' => 'value',
			'multiple' => 0,
			'allow_null' => 0,
			'allow_in_bindings' => 0,
			'ui' => 0,
			'ajax' => 0,
			'placeholder' => '',
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add checkbox field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string $name Field name
	 * @param array $choices Field choices
	 * @param array $options Additional options
	 * @param bool $required Is required
	 * @return self
	 */
	public function addCheckboxField(string $key, string $label, string $name = '', array $choices = [], array $options = [], bool $required = false): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => $label,
			'type' => 'checkbox',
			'instructions' => '',
			'required' => $required ? 1 : 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => 50,
				'class' => '',
				'id' => '',
			],
			'choices' => $choices,
			'default_value' => [],
			'return_format' => 'value',
			'allow_custom' => 0,
			'layout' => 'vertical',
			'toggle' => 0,
			'save_custom' => 0,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add repeater field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param array $sub_fields Sub fields
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addRepeater(string $key, string $label, array $sub_fields = [], string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => 'repeater',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '',
				'class' => '',
				'id' => '',
			],
			'allow_in_bindings' => 0,
			'collapsed' => '',
			'min' => 0,
			'max' => 0,
			'layout' => 'table',
			'button_label' => 'Add Row',
			'rows_per_page' => 20,
			'sub_fields' => $sub_fields,
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Add relationship/post object field
	 *
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param string|array $post_type Post type(s)
	 * @param string $name Field name
	 * @param array $options Additional options
	 * @return self
	 */
	public function addRelation(string $key, string $label, $post_type, string $name = '', array $options = []): self {
		if (empty($name)) {
			$name = $key;
		}

		// Ensure post_type is an array
		if (!is_array($post_type)) {
			$post_type = [$post_type];
		}

		$field = array_merge([
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => $label,
			'type' => 'post_object',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '50',
				'class' => '',
				'id' => '',
			],
			'post_type' => $post_type,
			'post_status' => '',
			'taxonomy' => '',
			'return_format' => 'object',
			'multiple' => 0,
			'allow_null' => 0,
			'allow_in_bindings' => 0,
			'bidirectional' => 0,
			'ui' => 1,
			'bidirectional_target' => [],
		], $options);

		$this->fields[] = $field;
		return $this;
	}

	/**
	 * Set field group position
	 *
	 * @param string $position Position (normal, side, acf_after_title)
	 * @return self
	 */
	public function position(string $position): self {
		$this->position = $position;
		return $this;
	}

	/**
	 * Set field group style
	 *
	 * @param string $style Style (default, seamless)
	 * @return self
	 */
	public function style(string $style): self {
		$this->style = $style;
		return $this;
	}

	/**
	 * Set menu order
	 *
	 * @param int $order Menu order
	 * @return self
	 */
	public function menuOrder(int $order): self {
		$this->menu_order = $order;
		return $this;
	}

	/**
	 * Set label placement
	 *
	 * @param string $placement Placement (top, left)
	 * @return self
	 */
	public function labelPlacement(string $placement): self {
		$this->label_placement = $placement;
		return $this;
	}

	/**
	 * Set instruction placement
	 *
	 * @param string $placement Placement (label, field)
	 * @return self
	 */
	public function instructionPlacement(string $placement): self {
		$this->instruction_placement = $placement;
		return $this;
	}

	/**
	 * Hide elements on screen
	 *
	 * @param array $screens Elements to hide
	 * @return self
	 */
	public function hideOnScreen(array $screens): self {
		$this->hide_on_screen = $screens;
		return $this;
	}

	/**
	 * Set active status
	 *
	 * @param bool $active Active status
	 * @return self
	 */
	public function active(bool $active = true): self {
		$this->active = $active;
		return $this;
	}

	/**
	 * Set description
	 *
	 * @param string $description Description
	 * @return self
	 */
	public function description(string $description): self {
		$this->description = $description;
		return $this;
	}

	/**
	 * Show in REST API
	 *
	 * @param int $show Show in REST (1 or 0)
	 * @return self
	 */
	public function showInRest(int $show = 1): self {
		$this->show_in_rest = $show;
		return $this;
	}

	/**
	 * Build the field group array
	 *
	 * @return array
	 */
	public function build(): array {
		return [
			'key' => $this->key,
			'title' => $this->title,
			'fields' => $this->fields,
			'location' => $this->location,
			'menu_order' => $this->menu_order,
			'position' => $this->position,
			'style' => $this->style,
			'label_placement' => $this->label_placement,
			'instruction_placement' => $this->instruction_placement,
			'hide_on_screen' => $this->hide_on_screen,
			'active' => $this->active,
			'description' => $this->description,
			'show_in_rest' => $this->show_in_rest,
		];
	}

	/**
	 * Register the field group with ACF
	 *
	 * @return self
	 */
	public function register(): self {
		if (function_exists('acf_add_local_field_group')) {
			acf_add_local_field_group($this->build());
		}
		return $this;
	}

	/**
	 * Create a sub field for use in repeaters, groups, etc.
	 *
	 * @param string $type Field type
	 * @param string $key Field key
	 * @param string $label Field label
	 * @param mixed $post_type Post type for relationships
	 * @param string $name Field name
	 * @param string $mimes MIME types for files
	 * @param array $options Additional options
	 * @return array
	 */
	public static function createSubField(string $type, string $key, string $label, $post_type = '', string $name = '', string $mimes = '', array $options = []): array {
		if (empty($name)) {
			$name = $key;
		}

		$base_field = [
			'key' => $key,
			'label' => $label,
			'name' => $name,
			'aria-label' => '',
			'type' => $type,
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => [
				'width' => '',
				'class' => '',
				'id' => '',
			],
			'allow_in_bindings' => 0,
		];

		// Add type-specific fields
		switch ($type) {
			case 'text':
				$base_field = array_merge($base_field, [
					'default_value' => '',
					'maxlength' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				]);
				break;

			case 'textarea':
				$base_field = array_merge($base_field, [
					'default_value' => '',
					'maxlength' => '',
					'rows' => '',
					'placeholder' => '',
					'new_lines' => '',
				]);
				break;

			case 'number':
				$base_field = array_merge($base_field, [
					'default_value' => '',
					'min' => '',
					'max' => '',
					'step' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				]);
				break;

			case 'email':
				$base_field = array_merge($base_field, [
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				]);
				break;

			case 'url':
				$base_field = array_merge($base_field, [
					'default_value' => '',
					'placeholder' => '',
				]);
				break;

			case 'date_picker':
				$base_field = array_merge($base_field, [
					'display_format' => 'd/m/Y',
					'return_format' => 'd/m/Y',
					'first_day' => 1,
				]);
				break;

			case 'select':
				$base_field = array_merge($base_field, [
					'choices' => [],
					'default_value' => '',
					'return_format' => 'value',
					'multiple' => 0,
					'ui' => 0,
					'ajax' => 0,
					'placeholder' => '',
				]);
				break;

			case 'file':
				$base_field = array_merge($base_field, [
					'return_format' => 'array',
					'library' => 'all',
					'min_size' => '',
					'max_size' => '',
					'mime_types' => $mimes,
				]);
				break;

			case 'image':
				$base_field = array_merge($base_field, [
					'return_format' => 'array',
					'preview_size' => 'medium',
					'library' => 'all',
					'min_width' => '',
					'min_height' => '',
					'max_width' => '',
					'max_height' => '',
					'mime_types' => '',
				]);
				break;

			case 'relationship':
			case 'post_object':
				$base_field['type'] = 'post_object';
				$base_field = array_merge($base_field, [
					'post_type' => is_array($post_type) ? $post_type : [$post_type],
					'post_status' => '',
					'taxonomy' => '',
					'return_format' => 'object',
					'multiple' => 0,
					'allow_null' => 0,
					'bidirectional' => 0,
					'ui' => 1,
					'bidirectional_target' => [],
				]);
				break;
		}

		return array_merge($base_field, $options);
	}
}
