<?php
/**
 * The footer for our theme
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;
?>

<footer id="colophon" class="site-footer">
	<?php if (is_active_sidebar('footer-1')) : ?>
		<div class="footer-widgets">
			<div class="footer-container">
				<?php dynamic_sidebar('footer-1'); ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="site-info">
		<div class="footer-container">
			<div class="footer-info-inner">
				<div class="footer-copyright">
					<?php
					$copyright_text = mindtree_get_option('footer_copyright_text');
					if ($copyright_text) {
						echo wp_kses_post($copyright_text);
					} else {
						?>
						<p>
							&copy; <?php echo date('Y'); ?>
							<a href="<?php echo esc_url(home_url('/')); ?>">
								<?php bloginfo('name'); ?>
							</a>
							<?php esc_html_e('All rights reserved.', 'mindtree'); ?>
						</p>
						<?php
					}
					?>
				</div><!-- .footer-copyright -->

				<?php
				// Footer navigation menu (if exists)
				if (has_nav_menu('footer')) {
					wp_nav_menu([
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'menu_class'     => 'footer-menu',
						'container'      => 'nav',
						'container_class' => 'footer-navigation',
						'depth'          => 1,
						'fallback_cb'    => false,
					]);
				}
				?>
			</div><!-- .footer-info-inner -->
		</div><!-- .footer-container -->
	</div><!-- .site-info -->
</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
