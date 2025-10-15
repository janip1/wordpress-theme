<?php
/**
 * Post Type Interface
 * Interface for custom post type registration
 *
 * @package MindTree
 */

namespace MindTree\Interfaces;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Post Type Interface
 * Defines the contract for custom post type classes
 */
interface PostTypeInterface {

	/**
	 * Register the custom post type
	 *
	 * @return void
	 */
	public function register(): void;

	/**
	 * Register ACF fields for this post type
	 *
	 * @return void
	 */
	public function registerFields(): void;
}
