<?php
/**
 * Flexible Content Layout Loader
 * Loads ACF flexible content blocks
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

// Check if ACF flexible content field exists and has rows
if (function_exists('have_rows') && have_rows('content_layout')) :

	// Loop through the flexible content blocks
	while (have_rows('content_layout')) :
		the_row();

		// Get the layout name
		$layout = get_row_layout();

		// Convert underscore to hyphen for file naming consistency
		$layout_file = str_replace('_', '-', $layout);

		// Build the block file path
		$block_path = get_template_directory() . '/template-parts/blocks/' . $layout_file . '.php';

		// Check if the block file exists before including it
		if (file_exists($block_path)) {
			include($block_path);
		} else {
			// Display error message in development/debug mode
			if (defined('WP_DEBUG') && WP_DEBUG) {
				echo '<div class="block-error" style="padding: 20px; background: #f8d7da; color: #721c24; margin: 20px 0;">';
				echo '<strong>Block Template Missing:</strong> ';
				echo esc_html($layout_file . '.php');
				echo '</div>';
			}
		}

	endwhile;

else :

	// No flexible content blocks found
	?>
	<div class="no-content-message">
		<div class="container">
			<p><?php esc_html_e('There are no content blocks defined for this page.', 'mindtree'); ?></p>

			<?php
			// Show edit link for users who can edit the page
			if (current_user_can('edit_post', get_the_ID())) :
				?>
				<p>
					<a href="<?php echo esc_url(get_edit_post_link()); ?>" class="button">
						<?php esc_html_e('Add Content Blocks', 'mindtree'); ?>
					</a>
				</p>
			<?php
			endif;
			?>
		</div>
	</div>
<?php

endif;
