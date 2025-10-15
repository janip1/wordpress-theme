<?php
/**
 * EXAMPLE: Event Post Type using BasePostType
 * This shows how simple it is to create a post type with the base class
 *
 * Compare this to the standard implementation - much less code!
 */

namespace YourTheme\PostTypes;

/**
 * Event Post Type
 * Simplified using BasePostType
 */
class EventPostType extends BasePostType {

	/**
	 * Post type slug
	 * @var string
	 */
	protected string $post_type = 'event';

	/**
	 * Get singular label
	 * @return string
	 */
	protected function get_singular_label(): string {
		return __('Event', 'your-theme');
	}

	/**
	 * Get plural label
	 * @return string
	 */
	protected function get_plural_label(): string {
		return __('Events', 'your-theme');
	}

	/**
	 * Get menu icon
	 * @return string
	 */
	protected function get_menu_icon(): string {
		return 'dashicons-calendar-alt';
	}

	/**
	 * Register ACF fields
	 * @return void
	 */
	public function registerFields(): void {
		$this->create_field_group('event_details', 'Event Details')
			->addDatePicker('event_date', 'Event Date', '', [
				'required' => 1,
				'wrapper' => ['width' => '50'],
			])
			->addTextField('event_time', 'Event Time', 50, '', [
				'placeholder' => '7:00 PM',
			])
			->addTextField('event_location', 'Location', 100)
			->addNumberField('event_capacity', 'Capacity', '', [
				'min' => 0,
				'placeholder' => '100',
			])
			->addTextField('event_ticket_url', 'Ticket URL', 100)
			->addChoiceField('event_featured', 'Featured Event')
			->register();
	}
}

/*
 * COMPARISON:
 *
 * Using BasePostType: ~60 lines (including comments and formatting)
 * Standard approach: ~120+ lines
 *
 * Benefits:
 * - Automatic label generation
 * - Default sensible arguments
 * - Helper method for field groups
 * - Less repetitive code
 * - Easier to maintain
 * - Consistent structure
 */

/**
 * EVEN SIMPLER VERSION
 * If you only need basic setup with fields:
 */
class SimpleEventPostType extends BasePostType {

	protected string $post_type = 'simple_event';

	protected function get_singular_label(): string {
		return 'Simple Event';
	}

	protected function get_plural_label(): string {
		return 'Simple Events';
	}

	public function registerFields(): void {
		$this->create_field_group('simple_event_info', 'Event Information')
			->addDatePicker('event_date', 'Date')
			->addTextField('event_location', 'Location')
			->register();
	}
}

/**
 * ADVANCED CUSTOMIZATION
 * Override methods for full control:
 */
class AdvancedEventPostType extends BasePostType {

	protected string $post_type = 'advanced_event';

	protected function get_singular_label(): string {
		return 'Advanced Event';
	}

	protected function get_plural_label(): string {
		return 'Advanced Events';
	}

	// Override default arguments
	protected function get_args(): array {
		$args = parent::get_args();

		// Customize specific args
		$args['hierarchical'] = true;  // Enable parent/child
		$args['menu_position'] = 5;    // Position in menu
		$args['rewrite'] = [
			'slug' => 'events',        // Custom slug
			'with_front' => false,
		];

		return $args;
	}

	// Customize supports
	protected function get_supports(): array {
		return ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions'];
	}

	// Custom labels
	protected function get_labels(): array {
		$labels = parent::get_labels();

		// Override specific labels
		$labels['featured_image'] = 'Event Banner';
		$labels['set_featured_image'] = 'Set event banner';

		return $labels;
	}

	public function registerFields(): void {
		// Complex field setup with multiple field groups

		// Main details
		$this->create_field_group('event_main', 'Event Details')
			->position('normal')
			->style('seamless')
			->addDatePicker('event_date', 'Event Date')
			->addTextField('event_location', 'Location')
			->register();

		// Pricing options
		$this->create_field_group('event_pricing', 'Pricing')
			->position('side')
			->addNumberField('ticket_price', 'Ticket Price', '', [
				'prepend' => '$',
			])
			->addChoiceField('free_event', 'Free Event')
			->register();
	}
}
