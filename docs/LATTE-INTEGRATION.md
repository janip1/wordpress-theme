# Nette Latte Templating Engine Integration

## Overview

This theme now includes **Nette Latte**, a modern and secure templating engine with built-in caching capabilities. Latte provides better performance, automatic escaping for enhanced security, and a cleaner syntax compared to traditional PHP templates.

## Features

- **Automatic Caching**: Compiled templates are cached for optimal performance
- **Auto-escaping**: All output is automatically escaped by default, preventing XSS attacks
- **Clean Syntax**: More readable and maintainable template code
- **WordPress Integration**: Full access to WordPress functions and ACF fields
- **Backward Compatible**: Falls back to PHP templates if Latte versions don't exist

## Directory Structure

```
wp-content/themes/theme-dev/
├── templates/                    # Latte templates (.latte files)
│   ├── header.latte
│   ├── footer.latte
│   ├── index.latte
│   └── template-parts/
│       └── content.latte
├── inc/Classes/Templating/
│   └── LatteEngine.php          # Latte engine wrapper
└── wp-content/uploads/latte-cache/  # Auto-generated cache files
```

## Installation

1. **Install Latte via Composer** (in theme directory):
   ```bash
   cd wp-content/themes/theme-dev
   composer install
   ```

2. **The integration is automatically initialized** when the theme loads via `inc/Classes/Theme.php`

## Basic Usage

### Rendering Latte Templates

Use the helper function to render Latte templates:

```php
// Render a template
latte_render('index');

// Render with parameters
latte_render('archive', [
    'posts' => $posts,
    'title' => 'Archive Page'
]);

// Return output instead of echoing
$html = latte_render('content', ['post' => $post], true);
```

### Using Latte Functions

```php
// Get header (looks for templates/header.latte)
latte_get_header();

// Get footer (looks for templates/footer.latte)
latte_get_footer();

// Get template part
latte_get_template_part('template-parts/content', 'post');

// Clear cache (useful during development)
latte_clear_cache();

// Get Latte engine instance for advanced usage
$latte = get_latte();
```

## Latte Syntax Examples

### Variables and Escaping

```latte
{* Comment - not rendered *}

{* Output with automatic escaping *}
<h1>{$title}</h1>

{* Output without escaping (use carefully!) *}
<div>{$html_content|noescape}</div>

{* Escape for attributes *}
<a href="{$url}" title="{$title}">Link</a>
```

### Conditions

```latte
{if $user->isLoggedIn()}
    <p>Welcome, {$user->name}!</p>
{elseif $user->isGuest()}
    <p>Please log in</p>
{else}
    <p>Hello, stranger!</p>
{/if}
```

### Loops

```latte
{* While loop (WordPress Loop) *}
{while have_posts()}
    {php the_post()}
    <article>
        <h2>{php the_title()}</h2>
        {php the_content()}
    </article>
{/while}

{* Foreach loop *}
{foreach $posts as $post}
    <div>{$post->title}</div>
{/foreach}
```

### WordPress Functions

```latte
{* Translation functions *}
<h1>{__('Hello World', 'mindtree')}</h1>
<p>{esc_html__('Welcome', 'mindtree')}</p>

{* URL functions *}
<a href="{home_url('/')}">Home</a>
<img src="{get_template_directory_uri()}/assets/logo.png">

{* WordPress conditionals *}
{if is_home()}
    <p>This is the home page</p>
{/if}

{* Content functions *}
{if has_post_thumbnail()}
    {php the_post_thumbnail('large')}
{/if}
```

### ACF Fields (if ACF is active)

```latte
{* Get ACF field *}
{var $subtitle = get_field('subtitle')}
<h2>{$subtitle}</h2>

{* ACF Repeater *}
{if have_rows('team_members')}
    <div class="team">
        {while have_rows('team_members')}
            {php the_row()}
            <div class="member">
                <h3>{get_sub_field('name')}</h3>
                <p>{get_sub_field('position')}</p>
            </div>
        {/while}
    </div>
{/if}
```

### Include Templates

```latte
{* Include another template *}
{include 'header.latte'}

{* Include with parameters *}
{include 'components/card.latte', post: $post, showExcerpt: true}
```

### Filters

```latte
{* WordPress trim words *}
<p>{$long_text|wp_trim_words:20,'...'}</p>

{* Format date *}
<time>{$timestamp|date_i18n:'F j, Y'}</time>

{* Human readable time *}
<span>{$timestamp|human_time_diff}</span>

{* Uppercase *}
<h1>{$title|upper}</h1>

{* Truncate *}
<p>{$text|truncate:100}</p>
```

### PHP Blocks (when needed)

```latte
{* Execute PHP code *}
{php wp_head()}

{* Complex PHP operations *}
{php
    $custom_query = new WP_Query(['post_type' => 'portfolio']);
}

{* Access global variables *}
{var $wp_globals = $wp}
{if $wp_globals.is_home}
    <p>Home page</p>
{/if}
```

## Available Global Variables

Every Latte template automatically receives these global variables:

```php
$wp = [
    'is_home' => is_home(),
    'is_front_page' => is_front_page(),
    'is_single' => is_single(),
    'is_page' => is_page(),
    'is_archive' => is_archive(),
    'is_search' => is_search(),
    'is_404' => is_404(),
]

$theme_uri          // get_template_directory_uri()
$site_name          // get_bloginfo('name')
$site_description   // get_bloginfo('description')
```

## Cache Management

### Auto-refresh in Development

Cache is automatically refreshed when `WP_DEBUG` is enabled:

```php
// wp-config.php
define('WP_DEBUG', true);
```

### Manual Cache Clearing

```php
// Clear cache programmatically
latte_clear_cache();

// Or via WP-CLI
wp eval "latte_clear_cache();"
```

### Cache Location

Cached templates are stored in:
```
wp-content/uploads/latte-cache/
```

## Creating New Templates

1. Create a `.latte` file in the `templates/` directory:

```latte
{**
 * My Custom Template
 * @package MindTree
 *}

{include 'header.latte'}

<main>
    <h1>{$page_title}</h1>
    {$content|noescape}
</main>

{include 'footer.latte'}
```

2. Use it in your PHP files:

```php
latte_render('my-custom-template', [
    'page_title' => 'My Page',
    'content' => get_the_content()
]);
```

## Migration from PHP to Latte

### Before (PHP):
```php
<?php get_header(); ?>

<main>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <div><?php the_content(); ?></div>
    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
```

### After (Latte):
```latte
{include 'header.latte'}

<main>
    {if have_posts()}
        {while have_posts()}
            {php the_post()}
            <h1>{php the_title()}</h1>
            <div>{php the_content()}</div>
        {/while}
    {/if}
</main>

{include 'footer.latte'}
```

## Best Practices

1. **Use Auto-escaping**: Let Latte escape output automatically
2. **Organize Templates**: Keep templates in logical subdirectories
3. **Pass Data**: Pass specific data to templates rather than relying on globals
4. **Clear Cache**: Clear cache after template changes in production
5. **Use Filters**: Leverage Latte's filters for formatting
6. **Comment Code**: Use `{* *}` for template comments
7. **Validate Output**: Always validate and sanitize data before passing to templates

## Advanced Features

### Custom Filters

Add custom filters in `inc/Classes/Templating/LatteEngine.php`:

```php
$this->latte->addFilter('myFilter', function($value, $param) {
    return strtoupper($value) . $param;
});
```

Use in templates:
```latte
{$text|myFilter:'!'}
```

### Custom Functions

Add custom functions in `inc/Classes/Templating/LatteEngine.php`:

```php
$this->latte->addFunction('myFunction', function($param) {
    return "Custom: " . $param;
});
```

Use in templates:
```latte
{myFunction('test')}
```

## Troubleshooting

### Template Not Found
- Ensure the template exists in `templates/` directory
- Check file extension is `.latte`
- Verify file permissions

### Cache Issues
- Enable `WP_DEBUG` for auto-refresh during development
- Manually clear cache with `latte_clear_cache()`
- Check write permissions on `wp-content/uploads/latte-cache/`

### PHP Errors
- Check Composer dependencies are installed
- Verify PHP version >= 7.4
- Review error logs in `wp-content/debug.log`

## Resources

- [Latte Documentation](https://latte.nette.org/en/)
- [Latte Syntax Guide](https://latte.nette.org/en/syntax)
- [Latte Filters](https://latte.nette.org/en/filters)
- [WordPress Template Hierarchy](https://developer.wordpress.org/themes/basics/template-hierarchy/)

## Support

For issues or questions about Latte integration, refer to:
- Theme documentation in `README.md`
- Latte engine class: `inc/Classes/Templating/LatteEngine.php`
- Helper functions: `inc/helpers.php`