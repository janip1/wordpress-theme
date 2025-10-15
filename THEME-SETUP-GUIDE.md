# WordPress OOP Theme Setup Guide

## Overview
This is a modern, object-oriented WordPress theme with ACF (Advanced Custom Fields) flexible content integration. The theme follows WordPress coding standards and best practices.

---

## Complete File Structure

```
your-theme/
├── functions.php                    # Theme bootstrap & autoloader
├── style.css                        # Main stylesheet with theme header
├── index.php                        # Blog listing template
├── page.php                         # Page template with ACF blocks
├── single.php                       # Single post template
├── header.php                       # Site header
├── footer.php                       # Site footer
├── sidebar.php                      # Sidebar widget area
├── 404.php                          # 404 error page
├── archive.php                      # Archive template
├── search.php                       # Search results
│
├── inc/                             # Include files
│   ├── Classes/                     # OOP Classes (PSR-4 autoloaded)
│   │   ├── Theme.php               # Main theme orchestrator
│   │   ├── Setup.php               # Theme setup & features
│   │   ├── Assets.php              # CSS/JS management
│   │   ├── ACF/
│   │   │   ├── ACFManager.php      # ACF configuration
│   │   │   └── FieldGroupGenerator.php # Fluent ACF field builder
│   │   ├── Interfaces/
│   │   │   └── PostTypeInterface.php # Post type interface
│   │   ├── PostTypes/
│   │   │   ├── CustomPostTypes.php # Post types manager
│   │   │   ├── PortfolioPostType.php # Portfolio example
│   │   │   ├── TeamMemberPostType.php # Team example
│   │   │   └── WarningsPostType.php # Warning example
│   │   ├── Taxonomies/
│   │   │   └── CustomTaxonomies.php # Custom taxonomies
│   │   └── Widgets/
│   │       └── CustomWidgets.php    # Custom widgets
│   ├── helpers.php                  # Helper functions
│   └── hooks.php                    # Custom hooks (optional)
│
├── template-parts/                  # Template parts
│   ├── content.php                 # Post content template
│   ├── content-single.php          # Single post content (optional)
│   ├── content-layout.php          # ACF flexible content loader
│   ├── author-bio.php              # Author bio box (optional)
│   ├── related-posts.php           # Related posts (optional)
│   └── blocks/                     # ACF flexible content blocks
│       ├── hero-section.php        # Hero block
│       ├── content-with-image.php  # Content + image block
│       ├── text-block.php          # Text block
│       ├── gallery-block.php       # Gallery block
│       └── [your-block].php        # Additional blocks
│
├── assets/                          # Theme assets
│   ├── css/
│   │   ├── style.css               # Compiled main styles
│   │   ├── editor-style.css        # Gutenberg editor styles
│   │   └── admin.css               # Admin area styles
│   ├── js/
│   │   ├── main.js                 # Main theme JavaScript
│   │   └── admin.js                # Admin JavaScript
│   ├── images/                     # Theme images
│   └── fonts/                      # Web fonts
│
├── languages/                       # Translation files (.po, .mo)
└── acf-json/                       # ACF field groups (auto-generated)
```

---

## Installation Steps

### 1. Upload Theme Files
Upload all files to `wp-content/themes/your-theme/`

### 2. Install Required Plugin
- **Advanced Custom Fields PRO** (or Free version)
- Install from WordPress.org or upload the PRO version

### 3. Activate Theme
Go to **Appearance → Themes** and activate your theme.

### 4. Configure Permalinks
Go to **Settings → Permalinks** and click "Save Changes" to flush rewrite rules (important for custom post types).

---

## Setting Up ACF Flexible Content

### Step 1: Create the Flexible Content Field

1. Go to **Custom Fields → Add New**
2. Name it: "Page Content Builder"
3. Add a **Flexible Content** field:
	- **Field Label:** Content Layout
	- **Field Name:** `content_layout`
4. **Location Rules:** Show this field group if:
	- Post Type is equal to Page

### Step 2: Add Layouts (Blocks)

Within the flexible content field, add layouts for each block type:

#### Hero Section Layout
- **Layout Name:** `hero_section`
- **Layout Label:** Hero Section
- **Fields:**
	- hero_title (Text)
	- hero_subtitle (Text)
	- hero_description (Textarea)
	- hero_button_text (Text)
	- hero_button_link (Link or URL)
	- hero_background_image (Image)

#### Content with Image Layout
- **Layout Name:** `content_with_image`
- **Layout Label:** Content with Image
- **Fields:**
	- section_title (Text)
	- section_content (WYSIWYG Editor)
	- section_image (Image)
	- image_position (Select: left, right)
	- background_color (Color Picker)

### Step 3: Use in Pages

1. Create or edit a page
2. You'll see the "Content Layout" flexible content field
3. Click "Add Row" to add blocks
4. Choose a layout type (Hero Section, Content with Image, etc.)
5. Fill in the fields
6. Publish the page

---

---

## Creating Custom Post Types with ACF Fields

The theme includes a powerful fluent interface for creating custom post types with ACF fields programmatically.

### Step 1: Create Your Post Type Class

Create a new file in `inc/Classes/PostTypes/` (e.g., `YourPostType.php`):

```php
<?php
namespace YourTheme\PostTypes;

use YourTheme\Interfaces\PostTypeInterface;
use YourTheme\ACF\FieldGroupGenerator;

class YourPostType implements PostTypeInterface {
    
    private string $post_type = 'your_post_type';
    
    public function __construct() {
        add_action('init', [$this, 'register']);
        add_action('acf/init', [$this, 'registerFields']);
    }
    
    public function register(): void {
        $labels = [
            'name'          => _x('Your Items', 'Post type general name', 'your-theme'),
            'singular_name' => _x('Your Item', 'Post type singular name', 'your-theme'),
            'menu_name'     => _x('Your Items', 'Admin Menu text', 'your-theme'),
            'add_new_item'  => __('Add New Item', 'your-theme'),
            // Add more labels as needed
        ];
        
        $args = [
            'labels'             => $labels,
            'public'             => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-admin-post',
            'supports'           => ['title', 'editor', 'thumbnail'],
            'has_archive'        => true,
            'show_in_rest'       => true,
        ];
        
        register_post_type($this->post_type, $args);
    }
    
    public function registerFields(): void {
        $field_group = new FieldGroupGenerator();
        $field_group
            ->key('your_post_type_fields')
            ->title('Your Post Type Fields')
            ->for('post_type', $this->post_type)
            ->addTextField('field_key', 'Field Label', 50)
            ->addWysiwygField('content_field', 'Content', 100)
            ->addImageField('image_field', 'Image')
            ->register();
    }
}
```

### Step 2: Register Your Post Type

Edit `inc/Classes/PostTypes/CustomPostTypes.php` and add your post type:

```php
private function register_post_types(): void {
    $this->add_post_type(new PortfolioPostType());
    $this->add_post_type(new TeamMemberPostType());
    
    // Add your custom post type here
    $this->add_post_type(new YourPostType());
}
```

### Available Field Methods in FieldGroupGenerator

The `FieldGroupGenerator` class provides these methods for adding fields:

#### Basic Fields
- `addTextField($key, $label, $width = 50, $name = '', $options = [])`
- `addTextAreaField($key, $label, $name = '', $options = [])`
- `addWysiwygField($key, $label, $width = 100, $name = '', $options = [])`
- `addNumberField($key, $label, $name = '', $options = [])`
- `addUrlField($key, $label, $name = '', $options = [])`

#### Choice Fields
- `addSelectField($key, $label, $name = '', $choices = [], $options = [])`
- `addCheckboxField($key, $label, $name = '', $choices = [], $options = [], $required = false)`
- `addChoiceField($key, $label, $name = '', $options = [])` (True/False)

#### Media Fields
- `addImageField($key, $label, $name = '', $options = [])`
- `addFileField($key, $label, $name = '', $mimes = '', $options = [])`

#### Date & Time
- `addDatePicker($key, $label, $name = '', $options = [])`

#### Relational
- `addRelation($key, $label, $post_type, $name = '', $options = [])` (Post Object)
- `addRepeater($key, $label, $sub_fields = [], $name = '', $options = [])`

#### Configuration Methods
- `key($key)` - Set field group key
- `title($title)` - Set field group title
- `for($param, $value, $operator = '==')` - Add location rule
- `position($position)` - Set position (normal, side, acf_after_title)
- `style($style)` - Set style (default, seamless)
- `menuOrder($order)` - Set menu order
- `description($description)` - Set description
- `showInRest($show = 1)` - Show in REST API

### Example: Complete Post Type with Repeater

```php
public function registerFields(): void {
    // Create sub-fields for repeater
    $gallery_items = [
        FieldGroupGenerator::createSubField('image', 'gallery_image', 'Image'),
        FieldGroupGenerator::createSubField('text', 'gallery_caption', 'Caption'),
    ];
    
    $field_group = new FieldGroupGenerator();
    $field_group
        ->key('product_fields')
        ->title('Product Information')
        ->for('post_type', 'product')
        ->position('normal')
        ->style('seamless')
        ->addTextField('product_sku', 'SKU', 50)
        ->addNumberField('product_price', 'Price', '', [
            'prepend' => '

### 1. Add Layout in ACF
Add a new layout to your flexible content field in ACF.

### 2. Create Block Template File
Create a new PHP file in `template-parts/blocks/` named after your layout:

```php
<?php
/**
 * Your Block Name
 *
 * @package YourTheme
 */

defined('ABSPATH') || exit;

// Get ACF fields
$your_field = get_sub_field('your_field_name');

// Output HTML
?>

<section class="your-block-class">
    <div class="container">
        <?php if ($your_field) : ?>
            <h2><?php echo esc_html($your_field); ?></h2>
        <?php endif; ?>
    </div>
</section>
```

**Important:** File naming convention:
- ACF Layout Name: `hero_section` → File: `hero-section.php`
- ACF Layout Name: `text_block` → File: `text-block.php`

---

## Customization Guide

### Understanding the Architecture

The theme uses a **modular OOP architecture** with these key components:

1. **PostTypeInterface** - Contract that all custom post types must implement
2. **FieldGroupGenerator** - Fluent interface for creating ACF field groups
3. **CustomPostTypes Manager** - Central registry for all post types
4. **Singleton Pattern** - Ensures only one instance of each manager class

### How Post Types Are Auto-Registered

When WordPress loads:
1. `Theme.php` initializes `CustomPostTypes::get_instance()`
2. `CustomPostTypes` constructor calls `register_post_types()`
3. Each post type class is instantiated (e.g., `new PortfolioPostType()`)
4. Post type constructor hooks into `init` and `acf/init` actions
5. WordPress fires `init` → `register()` method registers the post type
6. ACF fires `acf/init` → `registerFields()` method registers fields

**No manual hook registration needed!** Just add your post type to the manager.

### Changing Theme Name and Details

Edit the header in `style.css`:

```css
/*!
Theme Name: Your Custom Name
Theme URI: https://yoursite.com/
Author: Your Name
Description: Your theme description
Version: 1.0.0
Text Domain: your-theme
*/
```

Also update in these files:
- `functions.php` - Change the namespace prefix
- All PHP files - Update `@package YourTheme` to your theme name

### Adding Custom Post Types

Edit `inc/Classes/PostTypes/CustomPostTypes.php`:

```php
private function register_your_post_type() {
    $args = [
        'labels' => [ /* ... */ ],
        'public' => true,
        // ... more args
    ];
    register_post_type('your_post_type', $args);
}

// Call it in register_post_types() method
public function register_post_types() {
    $this->register_portfolio();
    $this->register_team_members();
    $this->register_your_post_type(); // Add this
}
```

### Adding Helper Functions

Edit `inc/helpers.php` to add your own helper functions:

```php
function your_theme_custom_function() {
    // Your code here
}
```

### Adding Assets (CSS/JS)

Edit `inc/Classes/Assets.php` to enqueue additional files:

```php
public function enqueue_frontend_assets() {
    // Existing code...
    
    // Your custom CSS
    wp_enqueue_style(
        'your-custom-style',
        THEME_URI . '/assets/css/custom.css',
        ['your-theme-style'],
        THEME_VERSION
    );
}
```

---

## Using Helper Functions in Templates

```php
// Get ACF field with fallback
$hero_title = your_theme_get_field('hero_title', get_the_ID(), 'Default Title');

// Get ACF option
$footer_text = your_theme_get_option('footer_copyright_text', '© 2024');

// Display breadcrumbs
your_theme_breadcrumbs();

// Get responsive image
echo your_theme_get_responsive_image($image_id, 'featured-large');

// Social sharing
echo your_theme_get_social_share();
```

---

## ACF Options Pages

The theme automatically creates options pages for theme settings:

1. Go to **Theme Settings** in WordPress admin
2. Add fields to these pages in ACF:
	- Main Theme Settings
	- Header Settings
	- Footer Settings

Use in templates:
```php
$site_logo = your_theme_get_option('site_logo');
$footer_text = your_theme_get_option('footer_copyright_text');
```

---

## Menus

Register menus in `inc/Classes/Setup.php`. Two menus are registered by default:
- **Primary Menu** - Main navigation
- **Footer Menu** - Footer links

Assign menus: **Appearance → Menus**

---

## Widgets

Register widget areas in `inc/Classes/Setup.php`. Two areas by default:
- **Main Sidebar** (sidebar-1)
- **Footer Widget Area** (footer-1)

Add widgets: **Appearance → Widgets**

---

## Styling Your Theme

Main CSS file: `assets/css/style.css`

The theme uses a mobile-first approach. Key breakpoints:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

---

## JavaScript Functionality

Main JS file: `assets/js/main.js`

Included features:
- Mobile menu toggle
- Smooth scroll for anchor links
- Accessible dropdown menus
- Sticky header
- Lazy loading images
- Form validation
- Back to top button
- AJAX load more posts

Access theme data in JavaScript:
```javascript
themeData.ajaxUrl  // WordPress AJAX URL
themeData.nonce    // Security nonce
themeData.siteUrl  // Site home URL
```

---

## Development Tips

### Debugging ACF Blocks
Enable WordPress debug mode in `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Missing block templates will show error messages in debug mode.

### ACF JSON Sync
ACF field groups are automatically saved to `acf-json/` directory. This allows:
- Version control of field groups
- Easy sync between environments
- Faster field loading

To sync: **Custom Fields → Sync Available**

### Cache Clearing
After making changes to:
- Custom post types: Flush permalinks (**Settings → Permalinks → Save**)
- Styles/Scripts: Hard refresh browser (Ctrl+F5 or Cmd+Shift+R)

---

## Troubleshooting

### Block Template Not Loading
- Check file naming: `hero_section` → `hero-section.php`
- Verify file exists in `template-parts/blocks/`
- Enable WP_DEBUG to see error messages

### ACF Fields Not Showing
- Ensure ACF plugin is active
- Check field group location rules
- Verify field names match in template

### Styles Not Updating
- Hard refresh browser
- Check if CSS file is being enqueued
- Clear any caching plugins

### Custom Post Type 404 Errors
- Go to **Settings → Permalinks**
- Click "Save Changes" to flush rewrite rules

---

## Best Practices

1. **Always use helper functions** for ACF fields to handle missing plugin gracefully
2. **Escape output** using `esc_html()`, `esc_url()`, `wp_kses_post()`
3. **Sanitize input** when processing form data
4. **Use child themes** for client-specific customizations
5. **Keep ACF blocks simple** - one block = one purpose
6. **Test without plugins** to ensure theme doesn't break
7. **Use version control** for acf-json files

---

## Quick Reference

### Creating a New Custom Post Type

1. **Create the class file:** `inc/Classes/PostTypes/YourPostType.php`
2. **Implement the interface:** `implements PostTypeInterface`
3. **Add constructor hooks:**
   ```php
   public function __construct() {
       add_action('init', [$this, 'register']);
       add_action('acf/init', [$this, 'registerFields']);
   }
   ```
4. **Implement register() method** - Register the post type
5. **Implement registerFields() method** - Use `FieldGroupGenerator`
6. **Register in manager:** Add to `CustomPostTypes::register_post_types()`

### FieldGroupGenerator Cheat Sheet

```php
$field_group = new FieldGroupGenerator();
$field_group
    ->key('unique_key')              // Required: unique field group key
    ->title('Field Group Title')     // Required: display title
    ->for('post_type', 'post_slug')  // Location rule
    
    // Basic Fields
    ->addTextField('key', 'Label', 50)
    ->addTextAreaField('key', 'Label')
    ->addWysiwygField('key', 'Label', 100)
    ->addNumberField('key', 'Label')
    ->addUrlField('key', 'Label')
    
    // Choice Fields
    ->addSelectField('key', 'Label', '', ['key' => 'Value'])
    ->addCheckboxField('key', 'Label', '', ['key' => 'Value'])
    ->addChoiceField('key', 'Label')  // True/False
    
    // Media
    ->addImageField('key', 'Label')
    ->addFileField('key', 'Label', '', 'pdf,doc,docx')
    
    // Date & Relations
    ->addDatePicker('key', 'Label')
    ->addRelation('key', 'Label', 'post_type')
    
    // Advanced
    ->addRepeater('key', 'Label', $sub_fields)
    
    // Configuration
    ->position('normal')             // normal, side, acf_after_title
    ->style('seamless')              // default, seamless
    ->menuOrder(10)
    
    ->register();                    // Register with ACF
```

### Common Tasks

**Get ACF field with fallback:**
```php
$value = your_theme_get_field('field_name', get_the_ID(), 'Default');
```

**Get ACF option:**
```php
$option = your_theme_get_option('option_name', 'Default');
```

**Check if ACF is active:**
```php
if (function_exists('get_field')) {
    // ACF is active
}
```

**Loop through repeater:**
```php
if (have_rows('repeater_name')) {
    while (have_rows('repeater_name')) {
        the_row();
        $field = get_sub_field('sub_field_name');
    }
}
```

**Get relationship posts:**
```php
$related = get_field('relation_field');
if ($related) {
    foreach ($related as $post) {
        setup_postdata($post);
        the_title();
    }
    wp_reset_postdata();
}
```

### File Naming Conventions

- **Classes:** PascalCase (e.g., `CustomPostTypes.php`)
- **Namespaces:** Match file structure (e.g., `YourTheme\PostTypes`)
- **Field keys:** snake_case (e.g., `portfolio_client`)
- **ACF layouts:** snake_case (e.g., `hero_section`)
- **Block files:** kebab-case (e.g., `hero-section.php`)
- **Functions:** snake_case with prefix (e.g., `your_theme_get_field()`)

### Directory Structure Quick Reference

```
Theme Root
├── functions.php          → Bootstrap & autoloader
├── inc/Classes/           → All OOP classes (autoloaded)
│   ├── Theme.php         → Main orchestrator
│   ├── ACF/              → ACF-related classes
│   ├── Interfaces/       → Interface definitions
│   ├── PostTypes/        → Custom post types
│   └── ...
├── template-parts/        → Reusable templates
│   ├── blocks/           → ACF flexible content blocks
│   └── content-*.php     → Content templates
└── assets/               → CSS, JS, images
```

---

## Support & Resources

- [WordPress Developer Resources](https://developer.wordpress.org/)
- [ACF Documentation](https://www.advancedcustomfields.com/resources/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)

---

## License

This theme is licensed under the GPL v2 or later.
,
'min' => 0,
'step' => 0.01
])
->addWysiwygField('product_description', 'Description', 100)
->addSelectField('product_category', 'Category', '', [
'electronics' => 'Electronics',
'clothing' => 'Clothing',
'books' => 'Books',
])
->addChoiceField('product_featured', 'Featured Product')
->addRepeater('product_gallery', 'Product Gallery', $gallery_items, '', [
'layout' => 'block',
'button_label' => 'Add Image',
])
->addRelation('related_products', 'Related Products', 'product', '', [
'multiple' => 1,
])
->register();
}
```

### Using Custom Options in Fields

All field methods accept an `$options` array as the last parameter to override defaults:

```php
->addTextField('custom_field', 'Custom Field', 50, '', [
    'required' => 1,
    'placeholder' => 'Enter value...',
    'maxlength' => 100,
    'prepend' => 'Prefix:',
    'append' => 'suffix',
    'instructions' => 'Helper text for this field',
    'wrapper' => [
        'width' => 75,
        'class' => 'custom-class',
    ],
])
```

### Accessing Fields in Templates

```php
// Get field value
$field_value = get_field('field_key');

// Or use helper function with fallback
$field_value = your_theme_get_field('field_key', get_the_ID(), 'Default Value');

// Repeater example
if (have_rows('product_gallery')) {
    while (have_rows('product_gallery')) {
        the_row();
        $image = get_sub_field('gallery_image');
        $caption = get_sub_field('gallery_caption');
    }
}
```

---

## Creating New ACF Blocks

### 1. Add Layout in ACF
Add a new layout to your flexible content field in ACF.

### 2. Create Block Template File
Create a new PHP file in `template-parts/blocks/` named after your layout:

```php
<?php
/**
 * Your Block Name
 *
 * @package YourTheme
 */

defined('ABSPATH') || exit;

// Get ACF fields
$your_field = get_sub_field('your_field_name');

// Output HTML
?>

<section class="your-block-class">
    <div class="container">
        <?php if ($your_field) : ?>
            <h2><?php echo esc_html($your_field); ?></h2>
        <?php endif; ?>
    </div>
</section>
```

**Important:** File naming convention:
- ACF Layout Name: `hero_section` → File: `hero-section.php`
- ACF Layout Name: `text_block` → File: `text-block.php`

---

## Customization Guide

### Changing Theme Name and Details

Edit the header in `style.css`:

```css
/*!
Theme Name: Your Custom Name
Theme URI: https://yoursite.com/
Author: Your Name
Description: Your theme description
Version: 1.0.0
Text Domain: your-theme
*/
```

Also update in these files:
- `functions.php` - Change the namespace prefix
- All PHP files - Update `@package YourTheme` to your theme name

### Adding Custom Post Types

Edit `inc/Classes/PostTypes/CustomPostTypes.php`:

```php
private function register_your_post_type() {
    $args = [
        'labels' => [ /* ... */ ],
        'public' => true,
        // ... more args
    ];
    register_post_type('your_post_type', $args);
}

// Call it in register_post_types() method
public function register_post_types() {
    $this->register_portfolio();
    $this->register_team_members();
    $this->register_your_post_type(); // Add this
}
```

### Adding Helper Functions

Edit `inc/helpers.php` to add your own helper functions:

```php
function your_theme_custom_function() {
    // Your code here
}
```

### Adding Assets (CSS/JS)

Edit `inc/Classes/Assets.php` to enqueue additional files:

```php
public function enqueue_frontend_assets() {
    // Existing code...
    
    // Your custom CSS
    wp_enqueue_style(
        'your-custom-style',
        THEME_URI . '/assets/css/custom.css',
        ['your-theme-style'],
        THEME_VERSION
    );
}
```

---

## Using Helper Functions in Templates

```php
// Get ACF field with fallback
$hero_title = your_theme_get_field('hero_title', get_the_ID(), 'Default Title');

// Get ACF option
$footer_text = your_theme_get_option('footer_copyright_text', '© 2024');

// Display breadcrumbs
your_theme_breadcrumbs();

// Get responsive image
echo your_theme_get_responsive_image($image_id, 'featured-large');

// Social sharing
echo your_theme_get_social_share();
```

---

## ACF Options Pages

The theme automatically creates options pages for theme settings:

1. Go to **Theme Settings** in WordPress admin
2. Add fields to these pages in ACF:
	- Main Theme Settings
	- Header Settings
	- Footer Settings

Use in templates:
```php
$site_logo = your_theme_get_option('site_logo');
$footer_text = your_theme_get_option('footer_copyright_text');
```

---

## Menus

Register menus in `inc/Classes/Setup.php`. Two menus are registered by default:
- **Primary Menu** - Main navigation
- **Footer Menu** - Footer links

Assign menus: **Appearance → Menus**

---

## Widgets

Register widget areas in `inc/Classes/Setup.php`. Two areas by default:
- **Main Sidebar** (sidebar-1)
- **Footer Widget Area** (footer-1)

Add widgets: **Appearance → Widgets**

---

## Styling Your Theme

Main CSS file: `assets/css/style.css`

The theme uses a mobile-first approach. Key breakpoints:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

---

## JavaScript Functionality

Main JS file: `assets/js/main.js`

Included features:
- Mobile menu toggle
- Smooth scroll for anchor links
- Accessible dropdown menus
- Sticky header
- Lazy loading images
- Form validation
- Back to top button
- AJAX load more posts

Access theme data in JavaScript:
```javascript
themeData.ajaxUrl  // WordPress AJAX URL
themeData.nonce    // Security nonce
themeData.siteUrl  // Site home URL
```

---

## Development Tips

### Debugging ACF Blocks
Enable WordPress debug mode in `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Missing block templates will show error messages in debug mode.

### ACF JSON Sync
ACF field groups are automatically saved to `acf-json/` directory. This allows:
- Version control of field groups
- Easy sync between environments
- Faster field loading

To sync: **Custom Fields → Sync Available**

### Cache Clearing
After making changes to:
- Custom post types: Flush permalinks (**Settings → Permalinks → Save**)
- Styles/Scripts: Hard refresh browser (Ctrl+F5 or Cmd+Shift+R)

---

## Troubleshooting

### Block Template Not Loading
- Check file naming: `hero_section` → `hero-section.php`
- Verify file exists in `template-parts/blocks/`
- Enable WP_DEBUG to see error messages

### ACF Fields Not Showing
- Ensure ACF plugin is active
- Check field group location rules
- Verify field names match in template

### Styles Not Updating
- Hard refresh browser
- Check if CSS file is being enqueued
- Clear any caching plugins

### Custom Post Type 404 Errors
- Go to **Settings → Permalinks**
- Click "Save Changes" to flush rewrite rules

---

## Best Practices

1. **Always use helper functions** for ACF fields to handle missing plugin gracefully
2. **Escape output** using `esc_html()`, `esc_url()`, `wp_kses_post()`
3. **Sanitize input** when processing form data
4. **Use child themes** for client-specific customizations
5. **Keep ACF blocks simple** - one block = one purpose
6. **Test without plugins** to ensure theme doesn't break
7. **Use version control** for acf-json files

---

## Support & Resources

- [WordPress Developer Resources](https://developer.wordpress.org/)
- [ACF Documentation](https://www.advancedcustomfields.com/resources/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)

---

## License

This theme is licensed under the GPL v2 or later.
