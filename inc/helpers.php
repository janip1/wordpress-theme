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
