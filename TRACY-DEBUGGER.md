# Tracy Debugger Integration

## Overview

Tracy is a powerful debugging tool from Nette Framework, now integrated into your WordPress theme. It provides a beautiful debug bar, error logging, and various debugging utilities.

## Features

- **Debug Bar**: Visual debug bar at the bottom of the page (development only)
- **Error Logging**: Automatic error logging with stack traces
- **WordPress Panels**: Custom panels for WordPress info, database queries, and hooks
- **Production-Safe**: Only shows debug bar in development, logs errors in production
- **Performance Monitoring**: Built-in timers and performance tracking

## Installation

Tracy is already added to `composer.json`. Install dependencies:

```bash
cd wp-content/themes/theme-dev
composer install
```

## Configuration

### wp-config.php Settings

Tracy respects WordPress debug constants:

```php
// Enable Tracy in development
define('WP_DEBUG', true);           // Enable debug mode
define('WP_DEBUG_DISPLAY', true);   // Show debug bar
define('WP_DEBUG_LOG', true);       // Enable logging

// Optional: Email for error notifications
define('TRACY_EMAIL', 'your@email.com');

// Optional: Enable query tracking
define('SAVEQUERIES', true);        // Track database queries
```

### Debug Modes

| WP_DEBUG | WP_DEBUG_DISPLAY | Result |
|----------|------------------|--------|
| `false` | `false` | Tracy disabled |
| `true` | `false` | Production mode (logs only) |
| `true` | `true` | Development mode (debug bar + logs) |

## WordPress-Specific Panels

### 1. WordPress Info Panel
Shows:
- WordPress version
- PHP version
- Active theme and version
- Number of active plugins
- Database query count
- Memory usage
- Debug settings

### 2. Database Queries Panel
Displays all database queries with:
- Query SQL
- Execution time
- Calling function
- Total query count

**Requirements**: Add to `wp-config.php`:
```php
define('SAVEQUERIES', true);
```

### 3. Hooks Panel
Lists all registered WordPress hooks:
- Hook names
- Number of callbacks
- Priority levels
- Shows first 50 hooks

## Helper Functions

### Quick Dump - `td()`
Dump variables with beautiful formatting:

```php
// Dump any variable
td($post);
td($_GET);
td(get_queried_object());

// Return output instead of displaying
$output = td($data, true);
```

### Bar Dump - `tbd()`
Dump variables to the debug bar:

```php
// Add to debug bar with optional title
tbd($user, 'Current User');
tbd($query_vars, 'Query Vars');
tbd(get_post_meta(get_the_ID()), 'Post Meta');
```

### Logging - `tlog()`
Log messages to Tracy log files:

```php
// Simple log
tlog('User logged in');

// With priority levels
tlog('Critical error occurred', 'error');
tlog('Something suspicious', 'warning');
tlog('Debug information', 'debug');
```

### Timer - `ttimer()`
Measure performance:

```php
// Start timer
ttimer('query');
// ... do something
$elapsed = ttimer('query'); // Returns elapsed time

// Multiple timers
ttimer('template-load');
get_template_part('complex-template');
tlog('Template load time: ' . ttimer('template-load'));
```

## Usage Examples

### In Templates (Latte)

```latte
{* Dump post data *}
{php td($post)}

{* Dump to bar *}
{php tbd(get_field('custom_field'), 'ACF Field')}

{* Time template rendering *}
{php ttimer('template')}
{include 'complex-section.latte'}
{php tlog('Section rendered in: ' . ttimer('template'))}
```

### In PHP Files

```php
// Debug ACF fields
function my_acf_function() {
    $fields = get_fields();
    tbd($fields, 'ACF Fields');
    return $fields;
}

// Track slow queries
add_action('pre_get_posts', function($query) {
    ttimer('query');
});

add_action('wp', function() {
    $time = ttimer('query');
    if ($time > 0.1) {
        tlog("Slow query detected: {$time}s", 'warning');
    }
});

// Debug REST API
add_filter('rest_pre_dispatch', function($result, $server, $request) {
    tbd([
        'route' => $request->get_route(),
        'params' => $request->get_params(),
    ], 'REST Request');
    return $result;
}, 10, 3);
```

### In Plugin Development

```php
// Track plugin initialization
class MyPlugin {
    public function __construct() {
        ttimer('plugin-init');
        $this->init();
        tlog('Plugin init: ' . ttimer('plugin-init') . 's');
    }

    public function debug_action() {
        td($this->options);
        tlog('Action triggered', 'info');
    }
}
```

## Log Files

Logs are stored in:
```
wp-content/tracy-logs/
```

Log files include:
- Full error details
- Stack traces
- Request information
- Timestamp

### Log Priorities

```php
use Tracy\ILogger;

tlog($message, ILogger::DEBUG);     // Debug information
tlog($message, ILogger::INFO);      // Informational
tlog($message, ILogger::WARNING);   // Warning
tlog($message, ILogger::ERROR);     // Error
tlog($message, ILogger::EXCEPTION); // Exception
tlog($message, ILogger::CRITICAL);  // Critical
```

## Production Use

On production servers (when `WP_DEBUG_DISPLAY` is `false`):
- Debug bar is **hidden**
- Errors are **logged only**
- Email notifications sent (if `TRACY_EMAIL` is defined)
- No performance impact on frontend

## Security

**Important**:
- Never enable `WP_DEBUG_DISPLAY` on production!
- Protect log directory via `.htaccess`:

```apache
# wp-content/tracy-logs/.htaccess
Require all denied
```

- Add to `.gitignore`:
```gitignore
/wp-content/tracy-logs/
```

## Advanced Features

### Custom Panels

Add custom panels in `inc/Classes/Debug/TracyDebugger.php`:

```php
$bar->addPanel(new class implements \Tracy\IBarPanel {
    public function getTab() {
        return '<span>My Panel</span>';
    }

    public function getPanel() {
        return '<h1>My Custom Panel</h1><div>Content here</div>';
    }
});
```

### Error Handlers

Tracy automatically catches:
- PHP errors
- Exceptions
- Fatal errors
- WordPress errors (via `wp_error_added` hook)
- Failed login attempts

### AJAX Debugging

Tracy works with AJAX requests:
- Errors logged automatically
- Use `tbd()` to inspect AJAX data
- Check Network tab in browser DevTools for Tracy headers

## Troubleshooting

### Debug bar not showing

1. Check `WP_DEBUG` and `WP_DEBUG_DISPLAY` are both `true`
2. Clear browser cache
3. Check if output has already started before Tracy init
4. Verify Composer dependencies are installed

### Permission errors

```bash
chmod -R 755 wp-content/tracy-logs/
chown -R www-data:www-data wp-content/tracy-logs/
```

### Tracy disabled on production

This is expected and correct! Tracy only shows the debug bar when:
- `WP_DEBUG` is `true` AND
- `WP_DEBUG_DISPLAY` is `true`

On production, errors are logged to `wp-content/tracy-logs/`

## Recommended wp-config.php

### Development
```php
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', true);
define('WP_DEBUG_LOG', true);
define('SAVEQUERIES', true);
define('SCRIPT_DEBUG', true);
```

### Production
```php
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', true);
define('TRACY_EMAIL', 'admin@example.com');
```

## Resources

- [Tracy Documentation](https://tracy.nette.org/)
- [Tracy on GitHub](https://github.com/nette/tracy)
- WordPress error constants: [Debugging in WordPress](https://wordpress.org/documentation/article/debugging-in-wordpress/)

## Quick Reference

| Function | Purpose | Example |
|----------|---------|---------|
| `td($var)` | Dump variable | `td($post)` |
| `tbd($var, $title)` | Dump to bar | `tbd($query, 'Query')` |
| `tlog($msg, $level)` | Log message | `tlog('Error', 'error')` |
| `ttimer($name)` | Time operation | `ttimer('db')` |

---

**Note**: Tracy is only active when `WP_DEBUG` is enabled. This ensures zero performance impact on production sites with debugging disabled.