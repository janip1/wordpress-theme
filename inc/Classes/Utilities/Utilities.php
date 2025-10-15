<?php
/**
 * Utilities Class
 * Common utility methods for theme
 *
 * @package MindTree
 */

namespace MindTree\Utilities;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Utilities Class
 * Static utility methods for common operations
 */
class Utilities {

	/**
	 * Get current page URL
	 *
	 * @return string
	 */
	public static function get_current_url(): string {
		global $wp;
		return home_url(add_query_arg([], $wp->request));
	}

	/**
	 * Get excerpt by character count
	 *
	 * @param string $content Content to excerpt
	 * @param int $length Character count
	 * @param string $more Read more text
	 * @return string
	 */
	public static function get_excerpt(string $content, int $length = 150, string $more = '...'): string {
		$content = strip_tags($content);
		$content = strip_shortcodes($content);

		if (strlen($content) <= $length) {
			return $content;
		}

		$content = substr($content, 0, $length);
		$content = substr($content, 0, strrpos($content, ' '));

		return $content . $more;
	}

	/**
	 * Get reading time estimate
	 *
	 * @param string $content Post content
	 * @param int $words_per_minute Average reading speed
	 * @return int Minutes to read
	 */
	public static function get_reading_time(string $content, int $words_per_minute = 200): int {
		$word_count = str_word_count(strip_tags($content));
		$minutes = ceil($word_count / $words_per_minute);

		return max(1, $minutes);
	}

	/**
	 * Format reading time
	 *
	 * @param int|string $content Content or post ID
	 * @return string Formatted reading time
	 */
	public static function format_reading_time($content): string {
		if (is_numeric($content)) {
			$post = get_post($content);
			$content = $post ? $post->post_content : '';
		}

		$minutes = self::get_reading_time($content);

		if ($minutes === 1) {
			return __('1 minute read', 'your-theme');
		}

		return sprintf(__('%d minutes read', 'your-theme'), $minutes);
	}

	/**
	 * Get post views count
	 *
	 * @param int|null $post_id Post ID
	 * @return int View count
	 */
	public static function get_post_views(?int $post_id = null): int {
		if (!$post_id) {
			$post_id = get_the_ID();
		}

		$count = get_post_meta($post_id, '_post_views_count', true);
		return $count ? (int) $count : 0;
	}

	/**
	 * Set/increment post views
	 *
	 * @param int|null $post_id Post ID
	 * @return void
	 */
	public static function set_post_views(?int $post_id = null): void {
		if (!$post_id) {
			$post_id = get_the_ID();
		}

		// Don't count admin or bot views
		if (is_admin() || self::is_bot()) {
			return;
		}

		$count = self::get_post_views($post_id);
		$count++;

		update_post_meta($post_id, '_post_views_count', $count);
	}

	/**
	 * Check if request is from a bot
	 *
	 * @return bool
	 */
	public static function is_bot(): bool {
		if (!isset($_SERVER['HTTP_USER_AGENT'])) {
			return false;
		}

		$bots = [
			'bot', 'crawl', 'spider', 'slurp', 'facebook',
			'google', 'yahoo', 'bing', 'msn', 'yandex'
		];

		$user_agent = strtolower($_SERVER['HTTP_USER_AGENT']);

		foreach ($bots as $bot) {
			if (strpos($user_agent, $bot) !== false) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Generate unique slug
	 *
	 * @param string $title Title to slugify
	 * @param string $post_type Post type
	 * @return string Unique slug
	 */
	public static function generate_unique_slug(string $title, string $post_type = 'post'): string {
		$slug = sanitize_title($title);
		$original_slug = $slug;
		$counter = 1;

		while (get_page_by_path($slug, OBJECT, $post_type)) {
			$slug = $original_slug . '-' . $counter;
			$counter++;
		}

		return $slug;
	}

	/**
	 * Get related posts by taxonomy
	 *
	 * @param int|null $post_id Post ID
	 * @param string $taxonomy Taxonomy name
	 * @param int $limit Number of posts
	 * @return array Array of WP_Post objects
	 */
	public static function get_related_posts(?int $post_id = null, string $taxonomy = 'category', int $limit = 3): array {
		if (!$post_id) {
			$post_id = get_the_ID();
		}

		$terms = wp_get_post_terms($post_id, $taxonomy, ['fields' => 'ids']);

		if (empty($terms) || is_wp_error($terms)) {
			return [];
		}

		$args = [
			'post_type' => get_post_type($post_id),
			'posts_per_page' => $limit,
			'post__not_in' => [$post_id],
			'orderby' => 'rand',
			'tax_query' => [
				[
					'taxonomy' => $taxonomy,
					'field' => 'term_id',
					'terms' => $terms,
				],
			],
		];

		$query = new \WP_Query($args);
		return $query->posts;
	}

	/**
	 * Array to HTML attributes
	 *
	 * @param array $attributes Attributes array
	 * @return string HTML attributes string
	 */
	public static function array_to_attributes(array $attributes): string {
		$output = [];

		foreach ($attributes as $key => $value) {
			if (is_bool($value)) {
				if ($value) {
					$output[] = esc_attr($key);
				}
			} elseif (!is_null($value)) {
				$output[] = sprintf('%s="%s"', esc_attr($key), esc_attr($value));
			}
		}

		return implode(' ', $output);
	}

	/**
	 * Check if current page is a specific post type archive
	 *
	 * @param string $post_type Post type
	 * @return bool
	 */
	public static function is_post_type_archive(string $post_type): bool {
		return is_post_type_archive($post_type) ||
			(is_home() && $post_type === 'post');
	}

	/**
	 * Get attachment ID from URL
	 *
	 * @param string $url Attachment URL
	 * @return int|false Attachment ID or false
	 */
	public static function get_attachment_id_from_url(string $url) {
		global $wpdb;

		$attachment = $wpdb->get_col($wpdb->prepare(
			"SELECT ID FROM $wpdb->posts WHERE guid='%s';",
			$url
		));

		return $attachment ? (int) $attachment[0] : false;
	}

	/**
	 * Convert hex color to RGB
	 *
	 * @param string $hex Hex color code
	 * @return array RGB values
	 */
	public static function hex_to_rgb(string $hex): array {
		$hex = ltrim($hex, '#');

		if (strlen($hex) === 3) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		return [
			'r' => hexdec(substr($hex, 0, 2)),
			'g' => hexdec(substr($hex, 2, 2)),
			'b' => hexdec(substr($hex, 4, 2)),
		];
	}

	/**
	 * Get contrast color (black or white) for a given color
	 *
	 * @param string $hex Hex color code
	 * @return string '#000000' or '#ffffff'
	 */
	public static function get_contrast_color(string $hex): string {
		$rgb = self::hex_to_rgb($hex);

		// Calculate luminance
		$luminance = (0.299 * $rgb['r'] + 0.587 * $rgb['g'] + 0.114 * $rgb['b']) / 255;

		return $luminance > 0.5 ? '#000000' : '#ffffff';
	}

	/**
	 * Sanitize array recursively
	 *
	 * @param array $array Array to sanitize
	 * @return array Sanitized array
	 */
	public static function sanitize_array(array $array): array {
		foreach ($array as $key => $value) {
			if (is_array($value)) {
				$array[$key] = self::sanitize_array($value);
			} else {
				$array[$key] = sanitize_text_field($value);
			}
		}

		return $array;
	}

	/**
	 * Check if string is valid email
	 *
	 * @param string $email Email address
	 * @return bool
	 */
	public static function is_email(string $email): bool {
		return is_email($email) !== false;
	}

	/**
	 * Check if string is valid URL
	 *
	 * @param string $url URL
	 * @return bool
	 */
	public static function is_url(string $url): bool {
		return filter_var($url, FILTER_VALIDATE_URL) !== false;
	}

	/**
	 * Get file size in human readable format
	 *
	 * @param int $bytes File size in bytes
	 * @param int $precision Decimal precision
	 * @return string Formatted file size
	 */
	public static function format_file_size(int $bytes, int $precision = 2): string {
		$units = ['B', 'KB', 'MB', 'GB', 'TB'];

		$bytes = max($bytes, 0);
		$pow = floor(($bytes ? log($bytes) : 0) / log(1024));
		$pow = min($pow, count($units) - 1);

		$bytes /= pow(1024, $pow);

		return round($bytes, $precision) . ' ' . $units[$pow];
	}

	/**
	 * Get post thumbnail with fallback
	 *
	 * @param int|null $post_id Post ID
	 * @param string $size Image size
	 * @param string $fallback_url Fallback image URL
	 * @return string Image HTML or fallback
	 */
	public static function get_post_thumbnail($post_id = null, string $size = 'post-thumbnail', string $fallback_url = ''): string {
		if (!$post_id) {
			$post_id = get_the_ID();
		}

		if (has_post_thumbnail($post_id)) {
			return get_the_post_thumbnail($post_id, $size);
		}

		if ($fallback_url) {
			return sprintf(
				'<img src="%s" alt="%s" class="fallback-thumbnail">',
				esc_url($fallback_url),
				esc_attr(get_the_title($post_id))
			);
		}

		return '';
	}

	/**
	 * Truncate string to word boundary
	 *
	 * @param string $text Text to truncate
	 * @param int $length Maximum length
	 * @param string $suffix Suffix to append
	 * @return string Truncated text
	 */
	public static function truncate(string $text, int $length = 100, string $suffix = '...'): string {
		if (mb_strlen($text) <= $length) {
			return $text;
		}

		$text = mb_substr($text, 0, $length);
		$text = mb_substr($text, 0, mb_strrpos($text, ' '));

		return $text . $suffix;
	}

	/**
	 * Debug helper - print_r with pre tags
	 *
	 * @param mixed $data Data to debug
	 * @param bool $die Whether to die after output
	 * @return void
	 */
	public static function debug($data, bool $die = false): void {
		if (!WP_DEBUG) {
			return;
		}

		echo '<pre>';
		print_r($data);
		echo '</pre>';

		if ($die) {
			die();
		}
	}
}
