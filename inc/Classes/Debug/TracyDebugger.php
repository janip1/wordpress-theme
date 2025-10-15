<?php
/**
 * Tracy Debugger Integration
 *
 * @package MindTree
 */

namespace MindTree\Debug;

use Tracy\Debugger;
use Tracy\ILogger;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Singleton Tracy Debugger Wrapper
 * Integrates Nette Tracy debugger with WordPress
 */
class TracyDebugger {

	/**
	 * Instance of this class
	 * @var TracyDebugger
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return TracyDebugger
	 */
	public static function get_instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 * Initialize Tracy debugger with WordPress-specific settings
	 */
	private function __construct() {
		// Check if Tracy is available
		if (!class_exists('Tracy\Debugger')) {
			return;
		}

		$this->init_tracy();
		$this->add_wordpress_panels();
		$this->setup_error_handling();
	}

	/**
	 * Initialize Tracy debugger
	 */
	private function init_tracy() {
		// Only enable Tracy in debug mode
		if (!WP_DEBUG) {
			return;
		}

		// Set log directory
		$log_dir = WP_CONTENT_DIR . '/tracy-logs';
		if (!file_exists($log_dir)) {
			wp_mkdir_p($log_dir);
		}

		// Enable Tracy
		// Use DETECT mode - shows debug bar for localhost/development, only logs on production
		Debugger::enable(
			WP_DEBUG_DISPLAY ? Debugger::Development : Debugger::Production,
			$log_dir
		);

		// Set email for error notifications (optional)
		if (defined('TRACY_EMAIL')) {
			Debugger::$email = TRACY_EMAIL;
		}

		// Configure Tracy
		Debugger::$strictMode = true; // Strict error reporting
		Debugger::$showBar = WP_DEBUG_DISPLAY; // Show debug bar only if WP_DEBUG_DISPLAY is true
		Debugger::$maxDepth = 6; // Maximum depth of nested structures
		Debugger::$maxLength = 500; // Maximum string length
		Debugger::$showLocation = true; // Show file location in dumps
	}

	/**
	 * Add WordPress-specific panels to Tracy bar
	 */
	private function add_wordpress_panels() {
		if (!WP_DEBUG_DISPLAY || !class_exists('Tracy\Debugger')) {
			return;
		}

		$bar = Debugger::getBar();

		// WordPress Info Panel
		$bar->addPanel(new class implements \Tracy\IBarPanel {
			public function getTab() {
				return '<span title="WordPress Info">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="16" height="16">
						<path fill="#158CBA" d="M10 0C4.477 0 0 4.477 0 10s4.477 10 10 10 10-4.477 10-10S15.523 0 10 0zm0 18.5c-4.687 0-8.5-3.813-8.5-8.5S5.313 1.5 10 1.5s8.5 3.813 8.5 8.5-3.813 8.5-8.5 8.5z"/>
					</svg>
					WordPress
				</span>';
			}

			public function getPanel() {
				global $wpdb;

				ob_start();
				?>
				<h1>WordPress Info</h1>
				<div class="tracy-inner">
					<table>
						<tr><th>WP Version:</th><td><?php echo get_bloginfo('version'); ?></td></tr>
						<tr><th>PHP Version:</th><td><?php echo PHP_VERSION; ?></td></tr>
						<tr><th>Theme:</th><td><?php echo wp_get_theme()->get('Name'); ?> (<?php echo wp_get_theme()->get('Version'); ?>)</td></tr>
						<tr><th>Active Plugins:</th><td><?php echo count(get_option('active_plugins')); ?></td></tr>
						<tr><th>DB Queries:</th><td><?php echo $wpdb->num_queries; ?></td></tr>
						<tr><th>Memory Usage:</th><td><?php echo size_format(memory_get_usage()); ?> / <?php echo WP_MEMORY_LIMIT; ?></td></tr>
						<tr><th>WP_DEBUG:</th><td><?php echo WP_DEBUG ? 'Enabled' : 'Disabled'; ?></td></tr>
						<tr><th>WP_DEBUG_LOG:</th><td><?php echo WP_DEBUG_LOG ? 'Enabled' : 'Disabled'; ?></td></tr>
					</table>
				</div>
				<?php
				return ob_get_clean();
			}
		});

		// Query Monitor Panel
		$bar->addPanel(new class implements \Tracy\IBarPanel {
			public function getTab() {
				global $wpdb;
				return '<span title="Database Queries">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="16" height="16">
						<path fill="#4CAF50" d="M8 0C3.6 0 0 1.3 0 3v10c0 1.7 3.6 3 8 3s8-1.3 8-3V3c0-1.7-3.6-3-8-3zm0 2c3.3 0 6 .9 6 2s-2.7 2-6 2-6-.9-6-2 2.7-2 6-2zm0 12c-3.3 0-6-.9-6-2V9.5c1.5.9 3.7 1.5 6 1.5s4.5-.6 6-1.5V12c0 1.1-2.7 2-6 2z"/>
					</svg>
					DB: ' . $wpdb->num_queries . '
				</span>';
			}

			public function getPanel() {
				global $wpdb;

				ob_start();
				?>
				<h1>Database Queries (<?php echo $wpdb->num_queries; ?>)</h1>
				<div class="tracy-inner">
					<?php if (!empty($wpdb->queries)) : ?>
						<table>
							<thead>
								<tr>
									<th>#</th>
									<th>Query</th>
									<th>Time</th>
									<th>Caller</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($wpdb->queries as $i => $query) : ?>
									<tr>
										<td><?php echo $i + 1; ?></td>
										<td><code><?php echo esc_html($query[0]); ?></code></td>
										<td><?php echo number_format($query[1] * 1000, 2); ?> ms</td>
										<td><?php echo esc_html($query[2]); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php else : ?>
						<p>No queries tracked. Enable SAVEQUERIES in wp-config.php</p>
						<code>define('SAVEQUERIES', true);</code>
					<?php endif; ?>
				</div>
				<?php
				return ob_get_clean();
			}
		});

		// Latte Templates Panel
		$bar->addPanel(new class implements \Tracy\IBarPanel {
			public function getTab() {
				$templates = \MindTree\Templating\LatteEngine::get_rendered_templates();
				$count = count($templates);
				$total_time = array_sum(array_column($templates, 'time'));

				return '<span title="Latte Templates">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="16" height="16">
						<path fill="#E91E63" d="M2 2h12v2H2V2zm0 3h12v2H2V5zm0 3h12v2H2V8zm0 3h12v2H2v-2z"/>
					</svg>
					Templates: ' . $count . ' (' . number_format($total_time * 1000, 1) . ' ms)
				</span>';
			}

			public function getPanel() {
				$templates = \MindTree\Templating\LatteEngine::get_rendered_templates();

				ob_start();
				?>
				<h1>Latte Templates (<?php echo count($templates); ?>)</h1>
				<div class="tracy-inner">
					<?php if (!empty($templates)) : ?>
						<table>
							<thead>
								<tr>
									<th>#</th>
									<th>Template</th>
									<th>Render Time</th>
									<th>Size</th>
									<th>Parameters</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($templates as $i => $tpl) : ?>
									<tr>
										<td><?php echo $i + 1; ?></td>
										<td>
											<code><?php echo esc_html($tpl['template']); ?></code>
											<br><small style="color: #999;"><?php echo esc_html($tpl['path']); ?></small>
										</td>
										<td><?php echo number_format($tpl['time'] * 1000, 2); ?> ms</td>
										<td><?php echo size_format($tpl['size']); ?></td>
										<td><small><?php echo count($tpl['params']); ?> params</small></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
							<tfoot>
								<tr>
									<td colspan="2"><strong>Total</strong></td>
									<td><strong><?php echo number_format(array_sum(array_column($templates, 'time')) * 1000, 2); ?> ms</strong></td>
									<td><strong><?php echo size_format(array_sum(array_column($templates, 'size'))); ?></strong></td>
									<td></td>
								</tr>
							</tfoot>
						</table>
					<?php else : ?>
						<p>No Latte templates rendered on this page.</p>
					<?php endif; ?>
				</div>
				<?php
				return ob_get_clean();
			}
		});

		// Hooks Panel
		$bar->addPanel(new class implements \Tracy\IBarPanel {
			public function getTab() {
				global $wp_filter;
				return '<span title="WordPress Hooks">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="16" height="16">
						<path fill="#FF9800" d="M8 0L0 8l8 8 8-8L8 0zm0 2.8L13.2 8 8 13.2 2.8 8 8 2.8z"/>
					</svg>
					Hooks: ' . count($wp_filter) . '
				</span>';
			}

			public function getPanel() {
				global $wp_filter;

				ob_start();
				?>
				<h1>WordPress Hooks (<?php echo count($wp_filter); ?>)</h1>
				<div class="tracy-inner">
					<table>
						<thead>
							<tr>
								<th>Hook Name</th>
								<th>Callbacks</th>
								<th>Priority Levels</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$hooks = array_slice($wp_filter, 0, 50, true);
							foreach ($hooks as $hook_name => $hook) :
								$callback_count = 0;
								foreach ($hook->callbacks as $priority => $callbacks) {
									$callback_count += count($callbacks);
								}
							?>
								<tr>
									<td><code><?php echo esc_html($hook_name); ?></code></td>
									<td><?php echo $callback_count; ?></td>
									<td><?php echo count($hook->callbacks); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p><small>Showing first 50 hooks</small></p>
				</div>
				<?php
				return ob_get_clean();
			}
		});
	}

	/**
	 * Setup error handling integration with WordPress
	 */
	private function setup_error_handling() {
		if (!class_exists('Tracy\Debugger')) {
			return;
		}

		// Log WordPress errors to Tracy
		add_action('wp_error_added', function($code, $message, $data, $wp_error) {
			Debugger::log($wp_error, ILogger::ERROR);
		}, 10, 4);

		// Log failed login attempts
		add_action('wp_login_failed', function($username) {
			Debugger::log("Failed login attempt for user: {$username}", ILogger::WARNING);
		});

		// Log PHP errors in AJAX requests
		add_action('wp_ajax_nopriv_*', function() {
			set_error_handler(function($severity, $message, $file, $line) {
				Debugger::log("AJAX Error: {$message} in {$file}:{$line}", ILogger::ERROR);
				return false;
			});
		}, 0);
	}

	/**
	 * Log a message to Tracy
	 *
	 * @param mixed $message Message to log
	 * @param string $priority Priority level (error, warning, info, debug)
	 */
	public static function log($message, $priority = ILogger::INFO) {
		if (!class_exists('Tracy\Debugger')) {
			return;
		}
		Debugger::log($message, $priority);
	}

	/**
	 * Dump a variable (only shows in debug mode)
	 *
	 * @param mixed $var Variable to dump
	 * @param bool $return Whether to return the output
	 * @return string|void
	 */
	public static function dump($var, $return = false) {
		if (!class_exists('Tracy\Debugger')) {
			return;
		}
		return Debugger::dump($var, $return);
	}

	/**
	 * Dump and die
	 *
	 * @param mixed $var Variable to dump
	 */
	public static function barDump($var, $title = null) {
		if (!class_exists('Tracy\Debugger')) {
			return;
		}
		Debugger::barDump($var, $title);
	}

	/**
	 * Start timing
	 *
	 * @param string $name Timer name
	 */
	public static function timer($name = null) {
		if (!class_exists('Tracy\Debugger')) {
			return;
		}
		return Debugger::timer($name);
	}

	/**
	 * Prevent cloning
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing
	 */
	public function __wakeup() {}
}