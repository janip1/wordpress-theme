<?php
/**
 * Latte Template Engine Integration
 *
 * @package MindTree
 */

namespace MindTree\Templating;

use Latte\Engine;
use Latte\Runtime\Html;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Singleton Latte Engine Wrapper
 * Integrates Nette Latte templating with WordPress
 */
class LatteEngine {

	/**
	 * Instance of this class
	 * @var LatteEngine
	 */
	private static $instance = null;

	/**
	 * Latte Engine instance
	 * @var Engine
	 */
	private $latte;

	/**
	 * Cache directory
	 * @var string
	 */
	private $cache_dir;

	/**
	 * Templates directory
	 * @var string
	 */
	private $templates_dir;

	/**
	 * Rendered templates log
	 * @var array
	 */
	private static $rendered_templates = [];

	/**
	 * Get singleton instance
	 *
	 * @return LatteEngine
	 */
	public static function get_instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Get rendered templates log
	 *
	 * @return array
	 */
	public static function get_rendered_templates() {
		return self::$rendered_templates;
	}

	/**
	 * Constructor
	 * Initialize Latte engine with WordPress-specific settings
	 */
	private function __construct() {
		// Check if Latte is available
		if (!class_exists('Latte\Engine')) {
			add_action('admin_notices', function() {
				echo '<div class="notice notice-error"><p>';
				echo '<strong>Latte Templating Engine Error:</strong> Latte library is not installed. ';
				echo 'Please run <code>composer install</code> in the theme directory.';
				echo '</p></div>';
			});
			return;
		}

		$this->setup_directories();
		$this->init_latte();
		$this->register_functions();
		$this->register_filters();
	}

	/**
	 * Setup cache and templates directories
	 */
	private function setup_directories() {
		// Cache directory in wp-content/cache/latte
		$upload_dir = wp_upload_dir();
		$this->cache_dir = $upload_dir['basedir'] . '/latte-cache';

		// Templates directory
		$this->templates_dir = get_template_directory() . '/templates';

		// Create directories if they don't exist
		if (!file_exists($this->cache_dir)) {
			wp_mkdir_p($this->cache_dir);
		}

		if (!file_exists($this->templates_dir)) {
			wp_mkdir_p($this->templates_dir);
		}
	}

	/**
	 * Initialize Latte engine
	 */
	private function init_latte() {
		$this->latte = new Engine();
		$this->latte->setTempDirectory($this->cache_dir);
		$this->latte->setAutoRefresh(WP_DEBUG);

		// Set strict mode in development
		if (WP_DEBUG) {
			$this->latte->setStrictTypes(true);
		}
	}

	/**
	 * Register WordPress functions for use in Latte templates
	 */
	private function register_functions() {
		// WordPress core functions
		$this->latte->addFunction('wp_head', 'wp_head');
		$this->latte->addFunction('wp_footer', 'wp_footer');
		$this->latte->addFunction('body_class', 'body_class');
		$this->latte->addFunction('get_header', 'get_header');
		$this->latte->addFunction('get_footer', 'get_footer');
		$this->latte->addFunction('get_sidebar', 'get_sidebar');
		$this->latte->addFunction('get_template_part', 'get_template_part');

		// Content functions
		$this->latte->addFunction('the_title', 'the_title');
		$this->latte->addFunction('the_content', 'the_content');
		$this->latte->addFunction('the_excerpt', 'the_excerpt');
		$this->latte->addFunction('the_permalink', 'the_permalink');
		$this->latte->addFunction('the_post_thumbnail', 'the_post_thumbnail');
		$this->latte->addFunction('has_post_thumbnail', 'has_post_thumbnail');
		$this->latte->addFunction('get_the_post_thumbnail_url', 'get_the_post_thumbnail_url');

		// Loop functions
		$this->latte->addFunction('have_posts', 'have_posts');
		$this->latte->addFunction('the_post', 'the_post');
		$this->latte->addFunction('wp_reset_postdata', 'wp_reset_postdata');

		// Translation functions (wrapped because Latte doesn't allow __ as function name)
		$this->latte->addFunction('translate', function($text, $domain = 'default') {
			return __($text, $domain);
		});
		$this->latte->addFunction('translate_e', function($text, $domain = 'default') {
			_e($text, $domain);
		});
		$this->latte->addFunction('esc_html_translate', function($text, $domain = 'default') {
			return esc_html__($text, $domain);
		});
		$this->latte->addFunction('esc_html_translate_e', function($text, $domain = 'default') {
			esc_html_e($text, $domain);
		});
		$this->latte->addFunction('esc_attr_translate', function($text, $domain = 'default') {
			return esc_attr__($text, $domain);
		});

		// URL functions
		$this->latte->addFunction('home_url', 'home_url');
		$this->latte->addFunction('site_url', 'site_url');
		$this->latte->addFunction('admin_url', 'admin_url');
		$this->latte->addFunction('get_template_directory_uri', 'get_template_directory_uri');
		$this->latte->addFunction('get_stylesheet_directory_uri', 'get_stylesheet_directory_uri');

		// Escaping functions
		$this->latte->addFunction('esc_url', 'esc_url');
		$this->latte->addFunction('esc_attr', 'esc_attr');
		$this->latte->addFunction('esc_html', 'esc_html');
		$this->latte->addFunction('wp_kses_post', 'wp_kses_post');

		// ACF functions
		if (function_exists('get_field')) {
			$this->latte->addFunction('get_field', 'get_field');
			$this->latte->addFunction('the_field', 'the_field');
			$this->latte->addFunction('have_rows', 'have_rows');
			$this->latte->addFunction('the_row', 'the_row');
			$this->latte->addFunction('get_sub_field', 'get_sub_field');
		}

		// Custom function for safe HTML output
		$this->latte->addFunction('html', function($content) {
			return new Html($content);
		});
	}

	/**
	 * Register custom filters for Latte templates
	 */
	private function register_filters() {
		// WordPress-specific filters can be added here
		$this->latte->addFilter('wp_trim_words', function($text, $num_words = 55, $more = '...') {
			return wp_trim_words($text, $num_words, $more);
		});

		$this->latte->addFilter('date_i18n', function($format, $timestamp = null) {
			return date_i18n($format, $timestamp);
		});

		$this->latte->addFilter('human_time_diff', function($from, $to = '') {
			return human_time_diff($from, $to);
		});
	}

	/**
	 * Render a Latte template
	 *
	 * @param string $template Template name (without .latte extension)
	 * @param array $params Parameters to pass to the template
	 * @param bool $return Whether to return the output or echo it
	 * @return string|void
	 */
	public function render($template, $params = [], $return = false) {
		// Check if Latte is initialized
		if (!$this->latte) {
			// Fallback to PHP template
			$php_template = str_replace('.latte', '.php', $template);
			$php_path = get_template_directory() . '/' . $php_template;

			if (file_exists($php_path)) {
				if ($return) {
					ob_start();
					load_template($php_path, false, $params);
					return ob_get_clean();
				} else {
					load_template($php_path, false, $params);
					return;
				}
			}

			if (WP_DEBUG) {
				wp_die('Latte templating engine is not available. Please run <code>composer install</code> in the theme directory.');
			}
			return $return ? '' : null;
		}

		// Add .latte extension if not present
		if (substr($template, -6) !== '.latte') {
			$template .= '.latte';
		}

		// Check if template exists in templates directory
		$template_path = $this->templates_dir . '/' . $template;

		// Fallback to legacy PHP templates if Latte template doesn't exist
		if (!file_exists($template_path)) {
			// Try to find corresponding PHP template
			$php_template = str_replace('.latte', '.php', $template);
			$php_path = get_template_directory() . '/' . $php_template;

			if (file_exists($php_path)) {
				if ($return) {
					ob_start();
					load_template($php_path, false, $params);
					return ob_get_clean();
				} else {
					load_template($php_path, false, $params);
					return;
				}
			}

			// Template not found
			if (WP_DEBUG) {
				trigger_error("Template not found: " . $template, E_USER_WARNING);
			}
			return $return ? '' : null;
		}

		// Add global WordPress data
		$params = array_merge([
			'wp' => [
				'is_home' => is_home(),
				'is_front_page' => is_front_page(),
				'is_single' => is_single(),
				'is_page' => is_page(),
				'is_archive' => is_archive(),
				'is_search' => is_search(),
				'is_404' => is_404(),
			],
			'theme_uri' => get_template_directory_uri(),
			'site_name' => get_bloginfo('name'),
			'site_description' => get_bloginfo('description'),
		], $params);

		// Log template rendering (for Tracy debugger)
		$start_time = microtime(true);

		// Render the template
		if ($return) {
			$result = $this->latte->renderToString($template_path, $params);
		} else {
			ob_start();
			$this->latte->render($template_path, $params);
			$result = ob_get_clean();
			echo $result;
		}

		// Record rendered template
		$render_time = microtime(true) - $start_time;
		self::$rendered_templates[] = [
			'template' => $template,
			'path' => str_replace(get_template_directory(), '', $template_path),
			'time' => $render_time,
			'params' => array_keys($params),
			'size' => strlen($result ?? ''),
		];

		return $return ? $result : null;
	}

	/**
	 * Clear Latte cache
	 *
	 * @return bool
	 */
	public function clear_cache() {
		if (!file_exists($this->cache_dir)) {
			return true;
		}

		$files = glob($this->cache_dir . '/*');
		foreach ($files as $file) {
			if (is_file($file)) {
				unlink($file);
			}
		}

		return true;
	}

	/**
	 * Get Latte engine instance for advanced usage
	 *
	 * @return Engine
	 */
	public function get_engine() {
		return $this->latte;
	}

	/**
	 * Get templates directory
	 *
	 * @return string
	 */
	public function get_templates_dir() {
		return $this->templates_dir;
	}

	/**
	 * Get cache directory
	 *
	 * @return string
	 */
	public function get_cache_dir() {
		return $this->cache_dir;
	}

	/**
	 * Prevent cloning
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing
	 */
	public function __wakeup() {}
}