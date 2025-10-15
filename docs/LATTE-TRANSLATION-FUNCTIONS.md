# Latte Translation Functions

## Important: Changed Function Names

Due to Latte's restrictions on function names (it doesn't allow `__` or `_e` as function names), the WordPress translation functions have been renamed in Latte templates.

## Function Mapping

| WordPress Function | Latte Function | Usage |
|-------------------|----------------|-------|
| `__()` | `translate()` | Translate and return |
| `_e()` | `translate_e()` | Translate and echo |
| `esc_html__()` | `esc_html_translate()` | Translate and escape HTML |
| `esc_html_e()` | `esc_html_translate_e()` | Translate, escape HTML and echo |
| `esc_attr__()` | `esc_attr_translate()` | Translate and escape for attributes |

## Examples

### Before (PHP/WordPress):
```php
<?php _e('Hello World', 'mindtree'); ?>
<?php echo __('Welcome', 'mindtree'); ?>
<?php echo esc_html__('Safe Text', 'mindtree'); ?>
<a href="#" title="<?php esc_attr_e('Link Title', 'mindtree'); ?>">Link</a>
```

### After (Latte):
```latte
{translate_e('Hello World', 'mindtree')}
{translate('Welcome', 'mindtree')}
{esc_html_translate('Safe Text', 'mindtree')}
<a href="#" title="{esc_attr_translate('Link Title', 'mindtree')}">Link</a>
```

## Using in PHP Blocks

When using translation functions inside `{php}` blocks, use the original WordPress functions:

```latte
{php printf(
    esc_html__('Posted on %s', 'mindtree'),
    get_the_date()
)}
```

## Default Domain

All translation functions default to `'default'` domain if not specified:

```latte
{* These are equivalent *}
{translate('Text')}
{translate('Text', 'default')}
```

## Common Patterns

### Page Titles
```latte
<h1 class="page-title">{translate('Latest Posts', 'mindtree')}</h1>
```

### Buttons
```latte
<button>{translate('Submit', 'mindtree')}</button>
<a href="#" class="button">{translate('Read More', 'mindtree')}</a>
```

### Form Labels
```latte
<label for="email">{esc_html_translate('Email Address', 'mindtree')}</label>
```

### Attributes
```latte
<input type="text" placeholder="{esc_attr_translate('Enter your name', 'mindtree')}">
<img src="image.jpg" alt="{esc_attr_translate('Description', 'mindtree')}">
```

### Screen Reader Text
```latte
<span class="screen-reader-text">{translate('Skip to content', 'mindtree')}</span>
```

## All Templates Updated

The following templates have been updated to use the new translation functions:

- ✅ `templates/header.latte`
- ✅ `templates/footer.latte`
- ✅ `templates/index.latte`
- ✅ `templates/page.latte`
- ✅ `templates/single.latte`
- ✅ `templates/archive.latte`
- ✅ `templates/search.latte`
- ✅ `templates/404.latte`
- ✅ `templates/template-parts/content.latte`

## Notes

- All translation functions automatically escape output appropriately
- The `'mindtree'` text domain matches your theme's text domain
- These functions work exactly like their WordPress counterparts, just with different names
- Translation files (.po/.mo) remain unchanged - only the Latte template syntax is different