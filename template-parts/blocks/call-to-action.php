<?php
/**
 * Call to Action Block
 * CTA section with customizable styling
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

// Get ACF fields
$title = get_sub_field('cta_title');
$description = get_sub_field('cta_description');
$button_text = get_sub_field('cta_button_text');
$button_link = get_sub_field('cta_button_link');
$style = get_sub_field('cta_style') ?: 'primary';
$background = get_sub_field('cta_background');

// Build background style
$bg_style = '';
if ($background) {
	$bg_url = is_array($background) ? $background['url'] : $background;
	$bg_style = 'style="background-image: url(' . esc_url($bg_url) . ');"';
}

// Build CSS classes
$block_classes = ['cta-block', 'cta-style-' . $style];
if ($background) {
	$block_classes[] = 'has-background';
}
?>

<section class="<?php echo esc_attr(implode(' ', $block_classes)); ?>" <?php echo $bg_style; ?>>
	<div class="cta-overlay"></div>
	<div class="container">
		<div class="cta-content">

			<?php if ($title) : ?>
				<h2 class="cta-title"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if ($description) : ?>
				<div class="cta-description">
					<?php echo wpautop(wp_kses_post($description)); ?>
				</div>
			<?php endif; ?>

			<?php if ($button_text && $button_link) : ?>
				<div class="cta-button-wrap">
					<a href="<?php echo esc_url($button_link); ?>" class="cta-button button button-<?php echo esc_attr($style); ?>">
						<?php echo esc_html($button_text); ?>
					</a>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
