<?php
/**
 * The template for displaying search forms
 *
 * @package YourTheme
 */

defined('ABSPATH') || exit;
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
	<label for="search-field" class="screen-reader-text">
		<?php esc_html_e('Search for:', 'your-theme'); ?>
	</label>
	<div class="search-form-wrapper">
		<input
			type="search"
			id="search-field"
			class="search-field"
			placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'your-theme'); ?>"
			value="<?php echo get_search_query(); ?>"
			name="s"
			required
		/>
		<button type="submit" class="search-submit">
			<span class="search-icon" aria-hidden="true">🔍</span>
			<span class="screen-reader-text"><?php esc_html_e('Search', 'your-theme'); ?></span>
		</button>
	</div>
</form>
