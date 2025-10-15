<?php
/**
 * Hero Section Block
 *
 * ACF Fields for this block:
 * - hero_title (Text)
 * - hero_subtitle (Text)
 * - hero_description (Textarea)
 * - hero_button_text (Text)
 * - hero_button_link (Link)
 * - hero_background_image (Image)
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

// Get ACF fields
$title = get_sub_field('hero_title');
$subtitle = get_sub_field('hero_subtitle');
$description = get_sub_field('hero_description');
$button_text = get_sub_field('hero_button_text');
$button_link = get_sub_field('hero_button_link');
$background_image = get_sub_field('hero_background_image');

// Set background image style
$bg_style = '';
if ($background_image) {
	$bg_url = is_array($background_image) ? $background_image['url'] : $background_image;
	$bg_style = 'style="background-image: url(' . esc_url($bg_url) . ');"';
}
?>

<section class="hero-section" <?php echo $bg_style; ?>>
	<div class="hero-overlay"></div>
	<div class="container">
		<div class="hero-content">

			<?php if ($subtitle) : ?>
				<p class="hero-subtitle"><?php echo esc_html($subtitle); ?></p>
			<?php endif; ?>

			<?php if ($title) : ?>
				<h1 class="hero-title"><?php echo esc_html($title); ?></h1>
			<?php endif; ?>

			<?php if ($description) : ?>
				<div class="hero-description">
					<?php echo wp_kses_post($description); ?>
				</div>
			<?php endif; ?>

			<?php if ($button_text && $button_link) : ?>
				<div class="hero-button-wrap">
					<?php
					// Handle ACF Link field (array) or simple URL (string)
					if (is_array($button_link)) {
						$link_url = $button_link['url'];
						$link_target = $button_link['target'] ? $button_link['target'] : '_self';
						$link_title = $button_link['title'] ? $button_link['title'] : $button_text;
					} else {
						$link_url = $button_link;
						$link_target = '_self';
						$link_title = $button_text;
					}
					?>
					<a href="<?php echo esc_url($link_url); ?>"
					   class="hero-button button button-primary"
					   target="<?php echo esc_attr($link_target); ?>"
						<?php echo ($link_target === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>>
						<?php echo esc_html($button_text); ?>
					</a>
				</div>
			<?php endif; ?>

		</div><!-- .hero-content -->
	</div><!-- .container -->
</section><!-- .hero-section -->
