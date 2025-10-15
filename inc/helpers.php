<?php
/**
 * Helper Functions
 *
 * @package MindTree
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Get ACF field with fallback
 *
 * @param string $field_name
 * @param mixed $post_id
 * @param mixed $default
 * @return mixed
 */
function mindtree_get_field($field_name, $post_id = false, $default = '') {
	return \MindTree\ACF\Helpers::get_field($field_name, $post_id, $default);
}

/**
 * Get ACF option field with fallback
 *
 * @param string $field_name
 * @param mixed $default
 * @return mixed
 */
function mindtree_get_option($field_name, $default = '') {
	return \MindTree\ACF\Helpers::get_option($field_name, $default);
}

/**
 * Get ACF image field
 *
 * @param string $field_name
 * @param mixed $post_id
 * @param string $size
 * @param array $attr
 * @return string
 */
function mindtree_get_image($field_name, $post_id = false, $size = 'full', $attr = []) {
	return \MindTree\ACF\Helpers::get_image($field_name, $post_id, $size, $attr);
}

/**
 * Get ACF image URL
 *
 * @param string $field_name
 * @param mixed $post_id
 * @param string $size
 * @return string
 */
function mindtree_get_image_url($field_name, $post_id = false, $size = 'full') {
	return \MindTree\ACF\Helpers::get_image_url($field_name, $post_id, $size);
}

/**
 * Render ACF flexible content
 *
 * @param string $field_name
 * @param mixed $post_id
 * @param string $template_dir
 * @return void
 */
function mindtree_render_flexible_content($field_name = 'content_layout', $post_id = false, $template_dir = 'template-parts/blocks') {
	\MindTree\ACF\Helpers::render_flexible_content($field_name, $post_id, $template_dir);
}

/**
 * Display breadcrumbs
 *
 * @return void
 */
function mindtree_breadcrumbs() {
	if (is_front_page()) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
	echo '<ol class="breadcrumb-list">';
	echo '<li><a href="' . home_url('/') . '">' . __('Home', 'mindtree') . '</a></li>';

	if (is_category() || is_single()) {
		$category = get_the_category();
		if ($category) {
			$cat = $category[0];
			echo '<li><a href="' . get_category_link($cat->term_id) . '">' . $cat->name . '</a></li>';
		}

		if (is_single()) {
			echo '<li class="active">' . get_the_title() . '</li>';
		}
	} elseif (is_page()) {
		echo '<li class="active">' . get_the_title() . '</li>';
	} elseif (is_archive()) {
		echo '<li class="active">' . post_type_archive_title('', false) . '</li>';
	} elseif (is_search()) {
		echo '<li class="active">' . __('Search Results', 'mindtree') . '</li>';
	} elseif (is_404()) {
		echo '<li class="active">' . __('404 Not Found', 'mindtree') . '</li>';
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Get responsive image
 *
 * @param int $image_id
 * @param string $size
 * @param array $attr
 * @return string
 */
function mindtree_get_responsive_image($image_id, $size = 'full', $attr = []) {
	if (!$image_id) {
		return '';
	}

	$default_attr = [
		'loading' => 'lazy',
		'class'   => 'responsive-image',
	];

	$attr = wp_parse_args($attr, $default_attr);

	return wp_get_attachment_image($image_id, $size, false, $attr);
}

/**
 * Get post views count
 *
 * @param int $post_id
 * @return int
 */
function mindtree_get_post_views($post_id = null) {
	if (!$post_id) {
		$post_id = get_the_ID();
	}

	$count = get_post_meta($post_id, '_post_views_count', true);
	return $count ? (int) $count : 0;
}

/**
 * Set post views count
 *
 * @param int $post_id
 * @return void
 */
function mindtree_set_post_views($post_id = null) {
	if (!$post_id) {
		$post_id = get_the_ID();
	}

	$count = mindtree_get_post_views($post_id);
	$count++;
	update_post_meta($post_id, '_post_views_count', $count);
}

/**
 * Sanitize SVG output
 *
 * @param string $svg
 * @return string
 */
function mindtree_sanitize_svg($svg) {
	// Remove script tags
	$svg = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $svg);

	// Remove event handlers
	$svg = preg_replace('/on\w+="[^"]*"/i', '', $svg);

	return $svg;
}

/**
 * Get social sharing buttons
 *
 * @param int $post_id
 * @return string
 */
function mindtree_get_social_share($post_id = null) {
	if (!$post_id) {
		$post_id = get_the_ID();
	}

	$url = get_permalink($post_id);
	$title = get_the_title($post_id);

	ob_start();
	?>
	<div class="social-share">
		<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($url); ?>"
		   target="_blank"
		   rel="noopener noreferrer"
		   aria-label="<?php esc_attr_e('Share on Facebook', 'mindtree'); ?>">
			Facebook
		</a>
		<a href="https://twitter.com/intent/tweet?url=<?php echo esc_url($url); ?>&text=<?php echo esc_attr($title); ?>"
		   target="_blank"
		   rel="noopener noreferrer"
		   aria-label="<?php esc_attr_e('Share on Twitter', 'mindtree'); ?>">
			Twitter
		</a>
		<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_url($url); ?>"
		   target="_blank"
		   rel="noopener noreferrer"
		   aria-label="<?php esc_attr_e('Share on LinkedIn', 'mindtree'); ?>">
			LinkedIn
		</a>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Truncate text to specified length
 *
 * @param string $text
 * @param int $length
 * @param string $more
 * @return string
 */
function mindtree_truncate_text($text, $length = 100, $more = '...') {
	if (strlen($text) <= $length) {
		return $text;
	}

	$text = substr($text, 0, $length);
	$text = substr($text, 0, strrpos($text, ' '));

	return $text . $more;
}

/**
 * Render a Latte template
 *
 * @param string $template Template name (without .latte extension)
 * @param array $params Parameters to pass to the template
 * @param bool $return Whether to return the output or echo it
 * @return string|void
 */
function latte_render($template, $params = [], $return = false) {
	return \MindTree\Templating\LatteEngine::get_instance()->render($template, $params, $return);
}

/**
 * Get Latte engine instance
 *
 * @return \MindTree\Templating\LatteEngine
 */
function get_latte() {
	return \MindTree\Templating\LatteEngine::get_instance();
}

/**
 * Clear Latte cache
 *
 * @return bool
 */
function latte_clear_cache() {
	return \MindTree\Templating\LatteEngine::get_instance()->clear_cache();
}

/**
 * Override WordPress get_header to support Latte templates
 *
 * @param string $name Optional. Name of the specific header file.
 * @param array $args Optional. Additional arguments passed to the header template.
 * @return void
 */
function latte_get_header($name = null, $args = []) {
	$template = $name ? "header-{$name}" : 'header';
	latte_render($template, $args);
}

/**
 * Override WordPress get_footer to support Latte templates
 *
 * @param string $name Optional. Name of the specific footer file.
 * @param array $args Optional. Additional arguments passed to the footer template.
 * @return void
 */
function latte_get_footer($name = null, $args = []) {
	$template = $name ? "footer-{$name}" : 'footer';
	latte_render($template, $args);
}

/**
 * Override WordPress get_template_part to support Latte templates
 *
 * @param string $slug The slug name for the generic template.
 * @param string $name Optional. The name of the specialized template.
 * @param array $args Optional. Additional arguments passed to the template.
 * @return void
 */
function latte_get_template_part($slug, $name = null, $args = []) {
	$template = $name ? "{$slug}-{$name}" : $slug;
	latte_render($template, $args);
}

/**
 * Tracy debugging helpers
 */

/**
 * Dump a variable using Tracy
 *
 * @param mixed $var Variable to dump
 * @param bool $return Whether to return the output
 * @return string|void
 */
function td($var, $return = false) {
	return \MindTree\Debug\TracyDebugger::dump($var, $return);
}

/**
 * Dump variable to Tracy bar
 *
 * @param mixed $var Variable to dump
 * @param string $title Optional title
 */
function tbd($var, $title = null) {
	\MindTree\Debug\TracyDebugger::barDump($var, $title);
}

/**
 * Log a message using Tracy
 *
 * @param mixed $message Message to log
 * @param string $priority Priority level
 */
function tlog($message, $priority = 'info') {
	\MindTree\Debug\TracyDebugger::log($message, $priority);
}

/**
 * Start/measure a timer using Tracy
 *
 * @param string $name Timer name
 * @return float Elapsed time
 */
function ttimer($name = null) {
	return \MindTree\Debug\TracyDebugger::timer($name);
}
