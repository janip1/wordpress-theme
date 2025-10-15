<?php
/**
 * ACF Helpers
 * Static helper methods for working with ACF fields
 *
 * @package MindTree
 */

namespace MindTree\ACF;

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * ACF Helpers Class
 * Provides static utility methods for ACF operations
 */
class Helpers {

	/**
	 * Check if ACF is active
	 *
	 * @return bool
	 */
	public static function is_acf_active(): bool {
		return function_exists('get_field');
	}

	/**
	 * Get field with fallback
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID (default: current post)
	 * @param mixed $default Default value if field is empty
	 * @return mixed
	 */
	public static function get_field(string $field_name, $post_id = false, $default = '') {
		if (!self::is_acf_active()) {
			return $default;
		}

		$value = get_field($field_name, $post_id);
		return $value ?: $default;
	}

	/**
	 * Get option field with fallback
	 *
	 * @param string $field_name Field name
	 * @param mixed $default Default value
	 * @return mixed
	 */
	public static function get_option(string $field_name, $default = '') {
		if (!self::is_acf_active()) {
			return $default;
		}

		$value = get_field($field_name, 'option');
		return $value ?: $default;
	}

	/**
	 * Get image field with size
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @param string $size Image size
	 * @param array $attr Image attributes
	 * @return string HTML img tag or empty string
	 */
	public static function get_image(string $field_name, $post_id = false, string $size = 'full', array $attr = []): string {
		if (!self::is_acf_active()) {
			return '';
		}

		$image = get_field($field_name, $post_id);

		if (!$image) {
			return '';
		}

		// Handle array return format
		if (is_array($image)) {
			$image_id = $image['ID'];
		} else {
			$image_id = $image;
		}

		$default_attr = [
			'loading' => 'lazy',
			'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
		];

		$attr = wp_parse_args($attr, $default_attr);

		return wp_get_attachment_image($image_id, $size, false, $attr);
	}

	/**
	 * Get image URL
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @param string $size Image size
	 * @return string Image URL or empty string
	 */
	public static function get_image_url(string $field_name, $post_id = false, string $size = 'full'): string {
		if (!self::is_acf_active()) {
			return '';
		}

		$image = get_field($field_name, $post_id);

		if (!$image) {
			return '';
		}

		// Handle different return formats
		if (is_array($image)) {
			if (isset($image['sizes'][$size])) {
				return $image['sizes'][$size];
			}
			return $image['url'] ?? '';
		} elseif (is_numeric($image)) {
			$image_url = wp_get_attachment_image_url($image, $size);
			return $image_url ?: '';
		}

		return $image;
	}

	/**
	 * Get file field
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @param string $return_format Return 'url', 'array', or 'id'
	 * @return mixed File data
	 */
	public static function get_file(string $field_name, $post_id = false, string $return_format = 'array') {
		if (!self::is_acf_active()) {
			return null;
		}

		$file = get_field($field_name, $post_id);

		if (!$file) {
			return null;
		}

		if ($return_format === 'url') {
			return is_array($file) ? ($file['url'] ?? '') : $file;
		} elseif ($return_format === 'id') {
			return is_array($file) ? ($file['ID'] ?? 0) : $file;
		}

		return $file;
	}

	/**
	 * Check if repeater has rows
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @return bool
	 */
	public static function has_repeater(string $field_name, $post_id = false): bool {
		if (!self::is_acf_active()) {
			return false;
		}

		return have_rows($field_name, $post_id);
	}

	/**
	 * Get repeater count
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @return int
	 */
	public static function get_repeater_count(string $field_name, $post_id = false): int {
		if (!self::is_acf_active()) {
			return 0;
		}

		$rows = get_field($field_name, $post_id);
		return is_array($rows) ? count($rows) : 0;
	}

	/**
	 * Get relationship posts
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @return array Array of WP_Post objects
	 */
	public static function get_relationship(string $field_name, $post_id = false): array {
		if (!self::is_acf_active()) {
			return [];
		}

		$posts = get_field($field_name, $post_id);
		return is_array($posts) ? $posts : [];
	}

	/**
	 * Get select field label
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @return string Label text
	 */
	public static function get_select_label(string $field_name, $post_id = false): string {
		if (!self::is_acf_active()) {
			return '';
		}

		$field = get_field_object($field_name, $post_id);
		$value = $field['value'] ?? '';
		$choices = $field['choices'] ?? [];

		return $choices[$value] ?? $value;
	}

	/**
	 * Render flexible content
	 *
	 * @param string $field_name Flexible content field name
	 * @param mixed $post_id Post ID
	 * @param string $template_dir Directory containing block templates
	 * @return void
	 */
	public static function render_flexible_content(string $field_name = 'content_layout', $post_id = false, string $template_dir = 'template-parts/blocks'): void {
		if (!self::is_acf_active() || !have_rows($field_name, $post_id)) {
			return;
		}

		while (have_rows($field_name, $post_id)) {
			the_row();

			$layout = get_row_layout();
			$layout_file = str_replace('_', '-', $layout);
			$block_path = get_template_directory() . '/' . $template_dir . '/' . $layout_file . '.php';

			if (file_exists($block_path)) {
				include($block_path);
			} elseif (defined('WP_DEBUG') && WP_DEBUG) {
				echo '<div class="block-error" style="padding: 20px; background: #f8d7da; color: #721c24; margin: 20px 0;">';
				echo '<strong>Block Template Missing:</strong> ' . esc_html($layout_file . '.php');
				echo '</div>';
			}
		}
	}

	/**
	 * Get link field as HTML
	 *
	 * @param string $field_name Field name
	 * @param mixed $post_id Post ID
	 * @param array $classes CSS classes for the link
	 * @return string HTML anchor tag
	 */
	public static function get_link(string $field_name, $post_id = false, array $classes = []): string {
		if (!self::is_acf_active()) {
			return '';
		}

		$link = get_field($field_name, $post_id);

		if (!$link) {
			return '';
		}

		// Handle link field (array) or simple URL
		if (is_array($link)) {
			$url = $link['url'] ?? '';
			$title = $link['title'] ?? '';
			$target = $link['target'] ?? '_self';
		} else {
			$url = $link;
			$title = '';
			$target = '_self';
		}

		if (empty($url)) {
			return '';
		}

		$class_attr = !empty($classes) ? ' class="' . esc_attr(implode(' ', $classes)) . '"' : '';
		$target_attr = $target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';

		return sprintf(
			'<a href="%s"%s%s>%s</a>',
			esc_url($url),
			$class_attr,
			$target_attr,
			esc_html($title ?: $url)
		);
	}

	/**
	 * Check if flexible content has specific layout
	 *
	 * @param string $layout_name Layout name to check for
	 * @param string $field_name Flexible content field name
	 * @param mixed $post_id Post ID
	 * @return bool
	 */
	public static function has_layout(string $layout_name, string $field_name = 'content_layout', $post_id = false): bool {
		if (!self::is_acf_active()) {
			return false;
		}

		$layouts = get_field($field_name, $post_id);

		if (!is_array($layouts)) {
			return false;
		}

		foreach ($layouts as $layout) {
			if (isset($layout['acf_fc_layout']) && $layout['acf_fc_layout'] === $layout_name) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Get YouTube video ID from URL
	 *
	 * @param string $url YouTube URL
	 * @return string|false Video ID or false
	 */
	public static function get_youtube_id(string $url) {
		preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $url, $matches);
		return $matches[1] ?? false;
	}

	/**
	 * Get YouTube embed HTML
	 *
	 * @param string $video_url YouTube URL
	 * @param array $args Additional arguments
	 * @return string Embed HTML
	 */
	public static function get_youtube_embed(string $video_url, array $args = []): string {
		$video_id = self::get_youtube_id($video_url);

		if (!$video_id) {
			return '';
		}

		$defaults = [
			'width' => '100%',
			'height' => '400',
			'class' => 'youtube-embed',
			'autoplay' => false,
		];

		$args = wp_parse_args($args, $defaults);
		$autoplay = $args['autoplay'] ? '?autoplay=1' : '';

		return sprintf(
			'<iframe width="%s" height="%s" src="https://www.youtube.com/embed/%s%s" class="%s" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>',
			esc_attr($args['width']),
			esc_attr($args['height']),
			esc_attr($video_id),
			$autoplay,
			esc_attr($args['class'])
		);
	}
}
