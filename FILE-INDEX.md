# Complete File Index

A comprehensive reference of all theme files with descriptions and purposes.

## 📁 Root Files

| File | Purpose | Status |
|------|---------|--------|
| `functions.php` | Theme bootstrap with PSR-4 autoloader | ✅ Core |
| `style.css` | Main stylesheet with theme header | ✅ Core |
| `index.php` | Blog listing template | ✅ Core |
| `page.php` | Page template with flexible content | ✅ Core |
| `single.php` | Single post template | ✅ Core |
| `header.php` | Site header | ✅ Core |
| `footer.php` | Site footer | ✅ Core |
| `sidebar.php` | Sidebar widget area | ✅ Core |
| `404.php` | 404 error page | Optional |
| `archive.php` | Archive template | Optional |
| `search.php` | Search results template | Optional |

---

## 📁 inc/Classes/ - PHP Classes

### Core Classes

| File | Class | Purpose | Status |
|------|-------|---------|--------|
| `Theme.php` | `Theme` | Main theme orchestrator (Singleton) | ✅ Core |
| `Setup.php` | `Setup` | Theme features and configuration | ✅ Core |
| `Assets.php` | `Assets` | CSS/JS asset management | ✅ Core |

### ACF Classes (`inc/Classes/ACF/`)

| File | Class | Purpose | Status |
|------|-------|---------|--------|
| `ACFManager.php` | `ACFManager` | ACF configuration, blocks, options | ✅ Core |
| `FieldGroupGenerator.php` | `FieldGroupGenerator` | Fluent interface for ACF fields | ✅ Core (Your refactored class) |
| `FlexibleContentLayouts.php` | `FlexibleContentLayouts` | Programmatic flexible content | ⚙️ Optional |
| `Helpers.php` | `Helpers` | Static ACF utility methods | ✅ Core |

### Interface (`inc/Classes/Interfaces/`)

| File | Interface | Purpose | Status |
|------|-----------|---------|--------|
| `PostTypeInterface.php` | `PostTypeInterface` | Contract for custom post types | ✅ Core (Your refactored interface) |

### Post Types (`inc/Classes/PostTypes/`)

| File | Class | Purpose | Status |
|------|-------|---------|--------|
| `CustomPostTypes.php` | `CustomPostTypes` | Post type manager (Singleton) | ✅ Core |
| `BasePostType.php` | `BasePostType` | Abstract base class for post types | ⚙️ Optional but Recommended |
| `PortfolioPostType.php` | `PortfolioPostType` | Portfolio post type example | 📝 Example |
| `TeamMemberPostType.php` | `TeamMemberPostType` | Team members example | 📝 Example |
| `WarningsPostType.php` | `WarningsPostType` | Warnings example (your code) | 📝 Example (Your refactored class) |

### Taxonomies (`inc/Classes/Taxonomies/`)

| File | Class | Purpose | Status |
|------|-------|---------|--------|
| `CustomTaxonomies.php` | `CustomTaxonomies` | Taxonomy manager | ✅ Core |

### Widgets (`inc/Classes/Widgets/`)

| File | Class | Purpose | Status |
|------|-------|---------|--------|
| `CustomWidgets.php` | `CustomWidgets` | Widget manager | ✅ Core |

---

## 📁 inc/ - Include Files

| File | Purpose | Status |
|------|---------|--------|
| `helpers.php` | Global helper functions | ✅ Core |
| `hooks.php` | Custom action/filter hooks | ⚙️ Optional |

---

## 📁 template-parts/ - Template Parts

### Main Templates

| File | Purpose | Status |
|------|---------|--------|
| `content.php` | Post loop template | ✅ Core |
| `content-single.php` | Single post content | ⚙️ Optional |
| `content-layout.php` | Flexible content loader | ✅ Core (Your improved version) |
| `author-bio.php` | Author bio box | ⚙️ Optional |
| `related-posts.php` | Related posts section | ⚙️ Optional |

### Blocks (`template-parts/blocks/`)

| File | Purpose | Status |
|------|---------|--------|
| `hero-section.php` | Hero banner block | 📝 Example |
| `content-with-image.php` | Content + image block | 📝 Example |
| `text-block.php` | Text content block | 📝 Example |
| `call-to-action.php` | CTA block | 📝 Example |
| `team-grid.php` | Team members grid | 📝 Example |

---

## 📁 assets/ - Theme Assets

### CSS (`assets/css/`)

| File | Purpose | Status |
|------|---------|--------|
| `style.css` | Main theme styles | ✅ Core |
| `editor-style.css` | Gutenberg editor styles | ⚙️ Optional |
| `admin.css` | Admin area styles | ⚙️ Optional |
| `custom.css` | Custom client styles | ⚙️ Optional |

### JavaScript (`assets/js/`)

| File | Purpose | Status |
|------|---------|--------|
| `main.js` | Main theme JavaScript | ✅ Core |
| `admin.js` | Admin area JavaScript | ⚙️ Optional |

### Other

| Directory | Purpose | Status |
|-----------|---------|--------|
| `assets/images/` | Theme images | ⚙️ Optional |
| `assets/fonts/` | Web fonts | ⚙️ Optional |

---

## 📁 Documentation Files

| File | Description | Audience |
|------|-------------|----------|
| `README.md` | Main theme documentation | Everyone |
| `THEME-SETUP-GUIDE.md` | Complete setup guide | Developers |
| `FIELD-GENERATOR-GUIDE.md` | ACF Field Generator reference | Developers |
| `IMPLEMENTATION-SUMMARY.md` | Architecture overview | Developers |
| `QUICK-START.md` | 5-minute quick start | New Developers |
| `MIGRATION-COMPARISON.md` | Old vs new comparison | You (migration) |
| `FILE-INDEX.md` | This file | Everyone |

---

## 📁 Other Directories

| Directory | Purpose | Created By |
|-----------|---------|------------|
| `acf-json/` | ACF field group JSON files | ACF Plugin (auto) |
| `languages/` | Translation files (.po, .mo) | You (if needed) |

---

## File Status Legend

| Icon | Status | Meaning |
|------|--------|---------|
| ✅ | Core | Required for theme to function |
| ⚙️ | Optional | Recommended but not required |
| 📝 | Example | Template/example you can modify or delete |

---

## Your Refactored Files

These are YOUR original classes that were refactored and integrated:

### 1. FieldGroupGenerator.php
**Original:** `ACF_Field_Group_Generator.php`  
**New Location:** `inc/Classes/ACF/FieldGroupGenerator.php`  
**Changes:**
- Added namespace `YourTheme\ACF`
- PascalCase naming
- Full type hints
- Added `addImageField()` method
- Better documentation

### 2. PostTypeInterface.php
**Original:** `Register_Post_Type` interface  
**New Location:** `inc/Classes/Interfaces/PostTypeInterface.php`  
**Changes:**
- Added namespace `YourTheme\Interfaces`
- Removed constructor from interface
- Generic method names
- Simplified contract

### 3. WarningsPostType.php
**Original:** `Opozorila_Post_Type` class  
**New Location:** `inc/Classes/PostTypes/WarningsPostType.php`  
**Changes:**
- Added namespace `YourTheme\PostTypes`
- Uses WordPress hooks
- Implements PostTypeInterface
- Translation-ready
- Better organization

---

## Quick Navigation

### For Theme Setup
1. Start with `README.md`
2. Follow `QUICK-START.md`
3. Reference `THEME-SETUP-GUIDE.md`

### For Custom Post Types
1. Read `QUICK-START.md`
2. Look at example files:
	- `PortfolioPostType.php`
	- `TeamMemberPostType.php`
	- `WarningsPostType.php`
3. Use `BasePostType.php` for simplicity

### For ACF Fields
1. Reference `FIELD-GENERATOR-GUIDE.md`
2. Check `FieldGroupGenerator.php` source
3. Look at `FlexibleContentLayouts.php` for examples

### For Migration
1. Read `MIGRATION-COMPARISON.md`
2. Follow the step-by-step migration guide
3. Compare your old code with examples

---

## Creating New Files

### New Post Type
Location: `inc/Classes/PostTypes/YourPostType.php`

```php
<?php
namespace YourTheme\PostTypes;

class YourPostType extends BasePostType {
    // Implementation
}
```

### New ACF Block
Location: `template-parts/blocks/your-block.php`

```php
<?php
// No class needed, just template code
$field = get_sub_field('field_name');
?>
<section><?php echo esc_html($field); ?></section>
```

### New Helper Function
Location: `inc/helpers.php`

```php
function your_theme_your_function() {
    // Implementation
}
```

### New Template
Location: `template-parts/your-template.php` or root for WordPress templates

---

## File Relationships

### Class Dependencies

```
Theme (Main)
├── Setup
├── Assets
├── ACFManager
│   ├── FieldGroupGenerator
│   ├── FlexibleContentLayouts
│   └── Helpers
├── CustomPostTypes
│   ├── PostTypeInterface
│   ├── BasePostType (optional)
│   ├── PortfolioPostType
│   ├── TeamMemberPostType
│   └── WarningsPostType
├── CustomTaxonomies
└── CustomWidgets
```

### Template Flow

```
page.php
└── header.php
└── content-layout.php
    └── template-parts/blocks/*.php
└── footer.php
```

---

## Autoloading Map

The PSR-4 autoloader in `functions.php` maps:

| Namespace | Directory |
|-----------|-----------|
| `YourTheme\` | `inc/Classes/` |
| `YourTheme\ACF\` | `inc/Classes/ACF/` |
| `YourTheme\Interfaces\` | `inc/Classes/Interfaces/` |
| `YourTheme\PostTypes\` | `inc/Classes/PostTypes/` |
| `YourTheme\Taxonomies\` | `inc/Classes/Taxonomies/` |
| `YourTheme\Widgets\` | `inc/Classes/Widgets/` |

**Example:**  
Class: `YourTheme\PostTypes\ProductPostType`  
File: `inc/Classes/PostTypes/ProductPostType.php`

---

## File Size Estimates

| File Type | Typical Size | Lines of Code |
|-----------|-------------|---------------|
| Core classes | 5-15 KB | 150-400 lines |
| Post type | 2-5 KB | 60-150 lines |
| ACF block template | 1-3 KB | 30-100 lines |
| Helper functions | 2-8 KB | 50-200 lines |
| Documentation | 10-50 KB | N/A |

---

## Checklist for Complete Theme

### ✅ Essential Files (Must Have)
- [ ] `functions.php`
- [ ] `style.css`
- [ ] `index.php`
- [ ] `page.php`
- [ ] `single.php`
- [ ] `header.php`
- [ ] `footer.php`
- [ ] `inc/Classes/Theme.php`
- [ ] `inc/Classes/Setup.php`
- [ ] `inc/Classes/Assets.php`
- [ ] `inc/helpers.php`

### ⚙️ Recommended Files
- [ ] `sidebar.php`
- [ ] `inc/Classes/ACF/FieldGroupGenerator.php`
- [ ] `inc/Classes/Interfaces/PostTypeInterface.php`
- [ ] `inc/Classes/PostTypes/CustomPostTypes.php`
- [ ] `template-parts/content.php`
- [ ] `template-parts/content-layout.php`
- [ ] `assets/css/style.css`
- [ ] `assets/js/main.js`

### 📚 Documentation
- [ ] `README.md`
- [ ] At least one guide (QUICK-START or THEME-SETUP-GUIDE)

---

This index should help you navigate the theme structure and understand where everything lives! 🗺️
