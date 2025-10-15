# WordPress OOP Theme with ACF Integration

A modern, object-oriented WordPress theme featuring Advanced Custom Fields integration, flexible content blocks, and a powerful field group generator.

## Features

✨ **Object-Oriented Architecture** - PSR-4 autoloading, interfaces, and singleton patterns  
🎨 **ACF Flexible Content** - Build pages with reusable content blocks  
🔧 **Field Group Generator** - Fluent interface for creating ACF fields programmatically  
📦 **Modular Post Types** - Interface-based custom post types with automatic registration  
🎯 **Clean Code** - WordPress coding standards, type hints, and comprehensive documentation  
♿ **Accessibility Ready** - ARIA labels, keyboard navigation, and screen reader support  
🌐 **Translation Ready** - i18n ready with proper text domain  
📱 **Responsive Design** - Mobile-first CSS with modern layouts

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Advanced Custom Fields PRO (or Free version)

## Quick Start

### 1. Installation

```bash
# Navigate to your WordPress themes directory
cd wp-content/themes/

# Clone or download this theme
# Rename the folder to your theme name

# Or upload via WordPress admin
# Appearance → Themes → Add New → Upload Theme
```

### 2. Activate Theme

Go to **Appearance → Themes** and activate your theme.

### 3. Install ACF Plugin

Install and activate **Advanced Custom Fields** from WordPress.org or upload ACF PRO.

### 4. Flush Permalinks

Go to **Settings → Permalinks** and click **Save Changes** (important for custom post types).

## Project Structure

```
your-theme/
├── functions.php              # Theme bootstrap & autoloader
├── style.css                  # Main stylesheet
├── inc/
│   ├── Classes/              # All OOP classes (PSR-4 autoloaded)
│   │   ├── Theme.php         # Main orchestrator
│   │   ├── ACF/              # ACF-related classes
│   │   │   ├── ACFManager.php
│   │   │   ├── FieldGroupGenerator.php
│   │   │   ├── FlexibleContentLayouts.php
│   │   │   └── Helpers.php
│   │   ├── Interfaces/
│   │   │   └── PostTypeInterface.php
│   │   ├── PostTypes/        # Custom post types
│   │   └── ...
│   └── helpers.php           # Global helper functions
├── template-parts/
│   ├── blocks/               # ACF flexible content blocks
│   └── content-*.php
└── assets/
    ├── css/
    ├── js/
    └── images/
```

## Documentation

📚 **[Complete Setup Guide](THEME-SETUP-GUIDE.md)** - Full theme documentation  
🔧 **[Field Generator Guide](FIELD-GENERATOR-GUIDE.md)** - ACF Field Group Generator reference  
📝 **[Implementation Summary](IMPLEMENTATION-SUMMARY.md)** - Architecture overview

## Creating Custom Post Types

### 1. Create Post Type Class

File: `inc/Classes/PostTypes/ProductPostType.php`

```php
<?php
namespace YourTheme\PostTypes;

use YourTheme\Interfaces\PostTypeInterface;
use YourTheme\ACF\FieldGroupGenerator;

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
    $this->add_post_type(new ProductPostType()); // Add this
}
```

**Done!** Your post type is registered with ACF fields.

## Using ACF Fields in Templates

```php
// Get field with fallback
$value = your_theme_get_field('field_name', get_the_ID(), 'Default');

// Get option field
$footer_text = your_theme_get_option('footer_text', '© 2024');

// Get image
echo your_theme_get_image('product_image', get_the_ID(), 'medium');

// Get image URL
$image_url = your_theme_get_image_url('hero_background', get_the_ID(), 'full');

// Render flexible content
your_theme_render_flexible_content('content_layout');
```

## ACF Field Group Generator

### Available Methods

```php
$field_group = new FieldGroupGenerator();
$field_group
    ->key('unique_key')
    ->title('Field Group Title')
    ->for('post_type', 'post')
    
    // Add fields
    ->addTextField('key', 'Label', 50)
    ->addTextAreaField('key', 'Label')
    ->addWysiwygField('key', 'Label', 100)
    ->addNumberField('key', 'Label')
    ->addImageField('key', 'Label')
    ->addFileField('key', 'Label', '', 'pdf,doc')
    ->addDatePicker('key', 'Label')
    ->addSelectField('key', 'Label', '', ['value' => 'Label'])
    ->addChoiceField('key', 'Label')  // True/False
    ->addRelation('key', 'Label', 'post_type')
    
    // Configuration
    ->position('normal')    // normal, side, acf_after_title
    ->style('seamless')     // default, seamless
    
    ->register();
```

### With Custom Options

```php
->addTextField('custom_field', 'Field Label', 50, '', [
    'required' => 1,
    'placeholder' => 'Enter value...',
    'maxlength' => 100,
    'instructions' => 'Help text',
])
```

## Creating Flexible Content Blocks

### 1. Add Layout in ACF

Create flexible content field in ACF or use the programmatic approach (see `FlexibleContentLayouts.php`).

### 2. Create Block Template

File: `template-parts/blocks/your-block.php`

```php
<?php
$title = get_sub_field('block_title');
$content = get_sub_field('block_content');
?>

<section class="your-block">
    <div class="container">
        <?php if ($title) : ?>
            <h2><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        
        <?php if ($content) : ?>
            <div class="content">
                <?php echo wp_kses_post($content); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
```

### 3. Use in Page Template

The `page.php` template automatically loads flexible content via `template-parts/content-layout.php`.

## Customization

### Change Theme Name

1. Update `style.css` header
2. Replace `YourTheme` namespace in all PHP files
3. Update `your-theme` text domain
4. Replace function prefixes `your_theme_`

### Add Custom Helper Function

File: `inc/helpers.php`

```php
function your_theme_custom_function() {
    // Your code here
}
```

### Enqueue Custom Assets

File: `inc/Classes/Assets.php`

```php
public function enqueue_frontend_assets() {
    // Add your CSS/JS here
}
```

## Built-in Features

### Post Types
- Portfolio (with client info, project details)
- Team Members (with contact info, social links)

### ACF Integration
- Field Group Generator with fluent interface
- ACF Helpers class with static utility methods
- Flexible content loader
- ACF JSON sync for version control

### Template System
- Modular template parts
- Flexible content block system
- Reusable components

### JavaScript Features
- Mobile menu toggle
- Smooth scroll
- Sticky header
- Lazy loading
- Form validation
- Back to top button

## Development

### Enable Debug Mode

File: `wp-config.php`

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### ACF JSON Sync

ACF field groups are automatically saved to `acf-json/` directory for version control.

To sync: **Custom Fields → Sync Available**

### Cache Clearing

- **Permalinks:** Settings → Permalinks → Save
- **Browser:** Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)
- **Clear plugin caches** if using caching plugins

## Troubleshooting

### Post Type 404 Errors
**Solution:** Flush permalinks at Settings → Permalinks → Save Changes

### ACF Fields Not Showing
**Check:**
- ACF plugin is active
- Field group location rules are correct
- Field names match in template

### Block Template Not Loading
**Check:**
- File exists in `template-parts/blocks/`
- File naming: `hero_section` → `hero-section.php`
- Enable WP_DEBUG to see error messages

## Best Practices

✅ Use helper functions for ACF fields  
✅ Always escape output (`esc_html()`, `esc_url()`)  
✅ Sanitize user input  
✅ Prefix all functions and classes  
✅ Use child themes for client customizations  
✅ Keep ACF blocks simple and focused  
✅ Version control `acf-json/` files  
✅ Test without plugins active

## Support

- [WordPress Developer Handbook](https://developer.wordpress.org/)
- [ACF Documentation](https://www.advancedcustomfields.com/resources/)
- [PHP-FIG PSR-4](https://www.php-fig.org/psr/psr-4/)

## License

This theme is licensed under the GPL v2 or later.

---

**Ready to build?** Start by creating your first custom post type! 🚀
