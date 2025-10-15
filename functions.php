<?php
/**
 * Theme Functions
 *
 * @package MindTree
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

// Define theme constants
define('THEME_VERSION', '1.0.0');
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_INC', THEME_DIR . '/inc');
define('THEME_CLASSES', THEME_INC . '/Classes');

// Load Composer autoloader
if (file_exists(THEME_DIR . '/vendor/autoload.php')) {
	require_once THEME_DIR . '/vendor/autoload.php';
}

/**
 * PSR-4 Autoloader
 * Automatically loads classes from the inc/Classes directory
 */
spl_autoload_register(function ($class) {
	// Project namespace prefix
	$prefix = 'MindTree\\';

	// Base directory for the namespace prefix
	$base_dir = THEME_CLASSES . '/';

	// Check if the class uses the namespace prefix
	$len = strlen($prefix);
	if (strncmp($prefix, $class, $len) !== 0) {
		return;
	}

	// Get the relative class name
	$relative_class = substr($class, $len);

	// Replace namespace separators with directory separators
	// Add .php extension
	$file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

	// If the file exists, require it
	if (file_exists($file)) {
		require_once $file;
	}
});

/**
 * Initialize the theme
 */
function mindtree_init() {
	// Initialize the main theme class
	\MindTree\Theme::get_instance();
}
add_action('after_setup_theme', 'mindtree_init');

/**
 * Include helper functions
 */
require_once THEME_INC . '/helpers.php';

/**
 * Include custom hooks (optional)
 */
if (file_exists(THEME_INC . '/hooks.php')) {
	require_once THEME_INC . '/hooks.php';
}
