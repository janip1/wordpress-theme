<?php
/**
 * Text Block
 * Simple text content block with alignment options
 *
 * @package YourTheme
 */

defined('ABSPATH') || exit;

// Get ACF fields
$title = get_sub_field('text_title');
$content = get_sub_field('text_content');
$alignment = get_sub_field('text_alignment') ?: 'left';
$width = get_sub_field('text_width') ?: 'medium';

// Build CSS classes
$block_classes = ['text-block', 'text-align-' . $alignment, 'width-' . $width];
?>

<section class="<?php echo esc_attr(implode(' ', $block_classes)); ?>">
	<div class="container">
		<div class="text-block-inner">

			<?php if ($title) : ?>
				<h2 class="text-block-title"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if ($content) : ?>
				<div class="text-block-content">
					<?php echo wpautop(wp_kses_post($content)); ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
