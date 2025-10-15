# MindTree WordPress Theme

A modern, high-performance WordPress theme built with cutting-edge technologies including Nette Latte templating, Tracy debugger, Vite asset compilation, and comprehensive ACF integration.

## ✨ Key Features

- 🎨 **Nette Latte Templating** - Modern template engine with automatic caching for better performance
- 🐛 **Tracy Debugger** - Advanced debugging with WordPress-specific panels (queries, hooks, templates)
- ⚡ **Vite Asset Compilation** - Lightning-fast development with hot module replacement
- 🎯 **ACF Integration** - Flexible content blocks and programmatic field generation
- 🔒 **Security Hardened** - Built-in security enhancements and best practices
- 📦 **Object-Oriented Architecture** - PSR-4 autoloading with singleton patterns
- ♿ **Accessibility Ready** - WCAG compliant with ARIA labels
- 🌐 **Translation Ready** - i18n ready with proper text domain
- 📱 **Responsive Design** - Mobile-first CSS approach

## 🚀 Quick Start

```bash
# 1. Install PHP dependencies
composer install

# 2. Install Node dependencies
npm install

# 3. Start development server
npm run dev

# 4. Build for production
npm run build
```

**Important:** After activation, go to **Settings → Permalinks** and click **Save Changes** to flush rewrite rules.

For detailed setup instructions, see the **[Quick Start Guide](docs/QUICK-START.md)**.

## 📋 Requirements

- **WordPress:** 5.9 or higher
- **PHP:** 7.4 or higher
- **Node.js:** 16 or higher
- **Composer:** 2.0 or higher
- **ACF Plugin:** Advanced Custom Fields (Free or PRO)

## 📚 Documentation

### Getting Started
- **[Quick Start Guide](docs/QUICK-START.md)** - Get up and running in minutes
- **[Theme Setup Guide](docs/THEME-SETUP-GUIDE.md)** - Comprehensive setup and configuration
- **[Deployment Guide](docs/DEPLOYMENT.md)** - Production deployment checklist

### Core Features
- **[Latte Templating Integration](docs/LATTE-INTEGRATION.md)** - Using Latte templates in WordPress
- **[Latte Translation Functions](docs/LATTE-TRANSLATION-FUNCTIONS.md)** - WordPress i18n in Latte templates
- **[Tracy Debugger Guide](docs/TRACY-DEBUGGER.md)** - Advanced debugging and performance monitoring
- **[Vite Setup](docs/VITE-SETUP.md)** - Asset compilation and development workflow

### Development Reference
- **[ACF Field Generator Guide](docs/FIELD-GENERATOR-GUIDE.md)** - Programmatic field creation
- **[File Index](docs/FILE-INDEX.md)** - Theme file structure reference
- **[Implementation Summary](docs/IMPLEMENTATION-SUMMARY.md)** - Architecture overview

## 🗂️ Directory Structure

```
theme-dev/
├── assets/                  # Source assets (processed by Vite)
│   ├── css/                # Stylesheets (SCSS)
│   ├── js/                 # JavaScript files
│   └── images/             # Images and media
├── dist/                   # Compiled assets (auto-generated)
├── docs/                   # Documentation files
├── inc/                    # PHP includes
│   ├── Classes/            # Theme classes (PSR-4 autoloaded)
│   │   ├── ACF/           # ACF integration
│   │   ├── Debug/         # Tracy debugger integration
│   │   ├── PostTypes/     # Custom post types
│   │   ├── Security/      # Security features
│   │   ├── Taxonomies/    # Custom taxonomies
│   │   ├── Templating/    # Latte engine wrapper
│   │   ├── Widgets/       # Custom widgets
│   │   ├── Assets.php     # Asset management
│   │   ├── Setup.php      # Theme setup
│   │   └── Theme.php      # Main orchestrator
│   └── helpers.php         # Global helper functions
├── templates/              # Latte template files
│   └── template-parts/     # Template partials and blocks
├── vendor/                 # Composer dependencies (auto-generated)
├── node_modules/           # NPM dependencies (auto-generated)
├── acf-json/              # ACF field group JSON files
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
├── vite.config.js          # Vite configuration
├── functions.php           # Theme initialization
└── style.css              # Theme metadata
```

## 🛠️ Development Commands

```bash
# Development
npm run dev          # Start Vite dev server with HMR
npm run build        # Build production assets
npm run preview      # Preview production build

# Dependencies
composer install     # Install PHP packages
composer update      # Update PHP packages
npm install          # Install Node packages
```

## 💡 Helper Functions

### Latte Templating

```php
// Render a Latte template
latte_render('template-name', ['param' => 'value']);

// Template hierarchy functions
latte_get_header();              // Renders templates/header.latte
latte_get_footer();              // Renders templates/footer.latte
latte_get_template_part('slug', 'name', $args);

// Get Latte engine instance
$latte = get_latte();

// Clear Latte template cache
latte_clear_cache();
```

### Tracy Debugging

```php
// Dump variable (beautiful formatting)
td($post);
td($data, true);  // Return instead of output

// Dump to debug bar
tbd($user, 'Current User');
tbd($query_vars, 'Query Vars');

// Log messages
tlog('User logged in');
tlog('Critical error', 'error');

// Performance timing
ttimer('operation');
// ... do something
$elapsed = ttimer('operation');
```

### ACF Helpers

```php
// Get field with fallback
$value = mindtree_get_field('field_name', get_the_ID(), 'Default');

// Get option field
$footer_text = mindtree_get_option('footer_text', '© 2025');

// Get image
echo mindtree_get_image('product_image', get_the_ID(), 'medium');

// Get image URL
$url = mindtree_get_image_url('hero_bg', get_the_ID(), 'full');

// Render flexible content
mindtree_render_flexible_content('content_layout');
```

## ⚙️ Configuration

### WordPress Constants (wp-config.php)

#### Development Environment
```php
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', true);
define('WP_DEBUG_LOG', true);
define('SAVEQUERIES', true);        // Enable query tracking for Tracy
define('SCRIPT_DEBUG', true);
```

#### Production Environment
```php
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', false);  // Hide debug bar, errors logged only
define('WP_DEBUG_LOG', true);
define('TRACY_EMAIL', 'admin@example.com');  // Error notifications
```

### Vite Configuration

Environment is automatically detected:
- Development: `npm run dev` enables HMR and source maps
- Production: `npm run build` minifies and optimizes assets

## 🎨 Creating Custom Post Types

### 1. Create Post Type Class

File: `inc/Classes/PostTypes/ProductPostType.php`

```php
<?php
namespace MindTree\PostTypes;

use MindTree\Interfaces\PostTypeInterface;
use MindTree\ACF\FieldGroupGenerator;

class ProductPostType implements PostTypeInterface {

    private string $post_type = 'product';

    public function __construct() {
        add_action('init', [$this, 'register']);
        add_action('acf/init', [$this, 'registerFields']);
    }

    public function register(): void {
        register_post_type($this->post_type, [
            'labels' => [
                'name' => 'Products',
                'singular_name' => 'Product',
            ],
            'public' => true,
            'has_archive' => true,
            'supports' => ['title', 'editor', 'thumbnail'],
            'show_in_rest' => true,
        ]);
    }

    public function registerFields(): void {
        (new FieldGroupGenerator())
            ->key('product_fields')
            ->title('Product Details')
            ->for('post_type', $this->post_type)
            ->addTextField('product_sku', 'SKU', 50)
            ->addNumberField('product_price', 'Price', '', [
                'prepend' => '$',
                'min' => 0,
            ])
            ->addImageField('product_gallery', 'Product Image')
            ->register();
    }
}
```

### 2. Register in Manager

File: `inc/Classes/PostTypes/CustomPostTypes.php`

```php
private function register_post_types(): void {
    $this->add_post_type(new PortfolioPostType());
    $this->add_post_type(new ProductPostType()); // Add your post type
}
```

## 🎭 Creating Latte Templates

### Basic Template

File: `templates/custom-template.latte`

```latte
{* Extend base layout *}
{extends 'header.latte'}

{block content}
    <article class="post">
        <h1>{the_title()}</h1>

        {if has_post_thumbnail()}
            {the_post_thumbnail('large')}
        {/if}

        <div class="content">
            {the_content()}
        </div>

        {* ACF fields *}
        {var $subtitle = get_field('subtitle')}
        {if $subtitle}
            <h2 class="subtitle">{$subtitle}</h2>
        {/if}
    </article>
{/block}
```

### Using in PHP

```php
<?php
// In your template file (e.g., page-custom.php)
latte_render('custom-template', [
    'custom_var' => 'value',
]);
```

## 🔍 Tracy Debug Panels

When `WP_DEBUG` and `WP_DEBUG_DISPLAY` are enabled, Tracy shows:

1. **WordPress Info** - Version, theme, plugins, memory usage
2. **Database Queries** - All queries with execution time (requires `SAVEQUERIES`)
3. **Latte Templates** - Rendered templates with timing and size
4. **Hooks** - Registered WordPress hooks and callbacks

## 📦 Built-in Post Types

- **Portfolio** - Project showcase with client info and details
- **Team Members** - Staff directory with contact and social links

## 🔒 Security Features

- XSS protection and sanitization
- CSRF protection for forms
- SQL injection prevention
- File upload restrictions
- REST API hardening
- Admin security enhancements

## 🧪 Troubleshooting

### Latte Template Not Found
- Verify file exists in `templates/` directory
- Check file has `.latte` extension
- Clear Latte cache: `latte_clear_cache()`

### Tracy Bar Not Showing
- Verify `WP_DEBUG` and `WP_DEBUG_DISPLAY` are both `true`
- Check Composer dependencies are installed
- Clear browser cache

### Post Type 404 Errors
- Go to **Settings → Permalinks** and click **Save Changes**
- Verify post type registration in `CustomPostTypes.php`

### Assets Not Loading
- Run `npm run build` for production
- Verify `dist/` directory exists
- Check `vite.config.js` settings

## 📄 License

This theme is proprietary software. All rights reserved.

## 🤝 Support

For detailed information on specific features, please refer to the documentation files in the [docs/](docs/) folder.

---

**Built with ❤️ using modern WordPress development practices**