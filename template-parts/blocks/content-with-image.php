<?php
/**
 * Content with Image Block
 *
 * ACF Fields for this block:
 * - section_title (Text)
 * - section_content (WYSIWYG)
 * - section_image (Image)
 * - image_position (Select: left, right)
 * - background_color (Color Picker or Select)
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

// Get ACF fields
$title = get_sub_field('section_title');
$content = get_sub_field('section_content');
$image = get_sub_field('section_image');
$image_position = get_sub_field('image_position') ?: 'right';
$background_color = get_sub_field('background_color');

// Build section classes
$section_classes = ['content-with-image-section'];
$section_classes[] = 'image-position-' . esc_attr($image_position);

// Build inline styles
$section_style = '';
if ($background_color) {
	$section_style = 'style="background-color: ' . esc_attr($background_color) . ';"';
}
?>

<section class="<?php echo esc_attr(implode(' ', $section_classes)); ?>" <?php echo $section_style; ?>>
	<div class="container">
		<div class="content-image-wrapper">

			<div class="content-column">
				<?php if ($title) : ?>
					<h2 class="section-title"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>

				<?php if ($content) : ?>
					<div class="section-content">
						<?php echo wp_kses_post($content); ?>
					</div>
				<?php endif; ?>
			</div><!-- .content-column -->

			<?php if ($image) : ?>
				<div class="image-column">
					<?php
					if (is_array($image)) {
						// ACF returns image array
						echo wp_get_attachment_image(
							$image['ID'],
							'featured-large',
							false,
							[
								'class' => 'section-image',
								'alt' => $image['alt'] ?: $title,
								'loading' => 'lazy',
							]
						);
					} else {
						// Image ID only
						echo wp_get_attachment_image(
							$image,
							'featured-large',
							false,
							[
								'class' => 'section-image',
								'alt' => $title,
								'loading' => 'lazy',
							]
						);
					}
					?>
				</div><!-- .image-column -->
			<?php endif; ?>

		</div><!-- .content-image-wrapper -->
	</div><!-- .container -->
</section><!-- .content-with-image-section -->
