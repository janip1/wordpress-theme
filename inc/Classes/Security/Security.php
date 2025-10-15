<?php
/**
 * Security Class
 * WordPress security enhancements
 *
 * @package YourTheme
 */

namespace MindTree\Security;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Security Class
 * Implements various security best practices
 */
class Security {

	/**
	 * Instance of this class
	 * @var Security
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Security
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
		// Remove WordPress version from head
		add_filter('the_generator', '__return_empty_string');
		remove_action('wp_head', 'wp_generator');

		// Remove version from scripts and styles
		add_filter('style_loader_src', [$this, 'remove_version_from_assets'], 9999);
		add_filter('script_loader_src', [$this, 'remove_version_from_assets'], 9999);

		// Disable XML-RPC if not needed
		add_filter('xmlrpc_enabled', '__return_false');

		// Remove RSD link
		remove_action('wp_head', 'rsd_link');

		// Remove Windows Live Writer manifest link
		remove_action('wp_head', 'wlwmanifest_link');

		// Remove shortlink
		remove_action('wp_head', 'wp_shortlink_wp_head');

		// Remove REST API links from head
		remove_action('wp_head', 'rest_output_link_wp_head');
		remove_action('wp_head', 'wp_oembed_add_discovery_links');

		// Disable file editing from admin
		if (!defined('DISALLOW_FILE_EDIT')) {
			define('DISALLOW_FILE_EDIT', true);
		}

		// Add security headers
		add_action('send_headers', [$this, 'add_security_headers']);

		// Sanitize file uploads
		add_filter('wp_handle_upload_prefilter', [$this, 'sanitize_file_upload']);
	}

	/**
	 * Remove version query strings from assets
	 *
	 * @param string $src Asset source URL
	 * @return string Modified URL
	 */
	public function remove_version_from_assets(string $src): string {
		if (strpos($src, 'ver=')) {
			$src = remove_query_arg('ver', $src);
		}
		return $src;
	}

	/**
	 * Add security headers
	 *
	 * @return void
	 */
	public function add_security_headers(): void {
		// Prevent clickjacking
		header('X-Frame-Options: SAMEORIGIN');

		// Prevent MIME sniffing
		header('X-Content-Type-Options: nosniff');

		// Enable XSS protection
		header('X-XSS-Protection: 1; mode=block');

		// Referrer policy
		header('Referrer-Policy: strict-origin-when-cross-origin');

		// Permissions policy (formerly Feature Policy)
		header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
	}

	/**
	 * Sanitize file upload
	 *
	 * @param array $file File array
	 * @return array Modified file array
	 */
	public function sanitize_file_upload(array $file): array {
		// Get file name and extension
		$filename = isset($file['name']) ? $file['name'] : '';
		$filetype = wp_check_filetype($filename);

		// Check if file type is allowed
		$allowed_types = get_allowed_mime_types();

		if (!in_array($filetype['type'], $allowed_types)) {
			$file['error'] = __('Sorry, this file type is not permitted for security reasons.', 'your-theme');
		}

		// Sanitize filename
		if (isset($file['name'])) {
			$file['name'] = sanitize_file_name($file['name']);
		}

		return $file;
	}

	/**
	 * Verify nonce
	 *
	 * @param string $nonce Nonce value
	 * @param string $action Nonce action
	 * @return bool
	 */
	public static function verify_nonce(string $nonce, string $action): bool {
		return wp_verify_nonce($nonce, $action) !== false;
	}

	/**
	 * Create nonce
	 *
	 * @param string $action Nonce action
	 * @return string Nonce value
	 */
	public static function create_nonce(string $action): string {
		return wp_create_nonce($action);
	}

	/**
	 * Check if current user has capability
	 *
	 * @param string $capability Capability to check
	 * @return bool
	 */
	public static function user_can(string $capability): bool {
		return current_user_can($capability);
	}

	/**
	 * Sanitize input
	 *
	 * @param mixed $input Input to sanitize
	 * @param string $type Sanitization type
	 * @return mixed Sanitized input
	 */
	public static function sanitize_input($input, string $type = 'text') {
		switch ($type) {
			case 'email':
				return sanitize_email($input);

			case 'url':
				return esc_url_raw($input);

			case 'int':
			case 'integer':
				return intval($input);

			case 'float':
				return floatval($input);

			case 'bool':
			case 'boolean':
				return (bool) $input;

			case 'html':
				return wp_kses_post($input);

			case 'textarea':
				return sanitize_textarea_field($input);

			case 'text':
			default:
				return sanitize_text_field($input);
		}
	}

	/**
	 * Escape output for HTML
	 *
	 * @param string $text Text to escape
	 * @return string Escaped text
	 */
	public static function escape_html(string $text): string {
		return esc_html($text);
	}

	/**
	 * Escape output for HTML attributes
	 *
	 * @param string $text Text to escape
	 * @return string Escaped text
	 */
	public static function escape_attr(string $text): string {
		return esc_attr($text);
	}

	/**
	 * Escape URL
	 *
	 * @param string $url URL to escape
	 * @return string Escaped URL
	 */
	public static function escape_url(string $url): string {
		return esc_url($url);
	}

	/**
	 * Check if request is AJAX
	 *
	 * @return bool
	 */
	public static function is_ajax(): bool {
		return wp_doing_ajax();
	}

	/**
	 * Check if user is logged in
	 *
	 * @return bool
	 */
	public static function is_user_logged_in(): bool {
		return is_user_logged_in();
	}

	/**
	 * Get current user ID
	 *
	 * @return int User ID or 0
	 */
	public static function get_current_user_id(): int {
		return get_current_user_id();
	}

	/**
	 * Sanitize and validate POST data
	 *
	 * @param string $key POST key
	 * @param string $type Sanitization type
	 * @param mixed $default Default value
	 * @return mixed Sanitized value
	 */
	public static function get_post(string $key, string $type = 'text', $default = '') {
		if (!isset($_POST[$key])) {
			return $default;
		}

		return self::sanitize_input($_POST[$key], $type);
	}

	/**
	 * Sanitize and validate GET data
	 *
	 * @param string $key GET key
	 * @param string $type Sanitization type
	 * @param mixed $default Default value
	 * @return mixed Sanitized value
	 */
	public static function get_request(string $key, string $type = 'text', $default = '') {
		if (!isset($_GET[$key])) {
			return $default;
		}

		return self::sanitize_input($_GET[$key], $type);
	}
}
