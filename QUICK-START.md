# Quick Start Guide - 5 Minutes to Your First Custom Post Type

Get up and running with a custom post type in 5 minutes!

## Prerequisites Checklist

- [ ] WordPress installed
- [ ] Theme uploaded and activated
- [ ] ACF plugin installed and activated
- [ ] Permalinks flushed (Settings → Permalinks → Save)

## Method 1: Using BasePostType (Recommended - Fastest!)

### Step 1: Create Your Post Type File (2 minutes)

Create: `inc/Classes/PostTypes/BookPostType.php`

```php
<?php
namespace YourTheme\PostTypes;

class BookPostType extends BasePostType {
    
    protected string $post_type = 'book';
    
    protected function get_singular_label(): string {
        return 'Book';
    }
    
    protected function get_plural_label(): string {
        return 'Books';
    }
    
    protected function get_menu_icon(): string {
        return 'dashicons-book';
    }
    
    public function registerFields(): void {
        $this->create_field_group('book_details', 'Book Details')
            ->addTextField('book_author', 'Author', 50)
            ->addTextField('book_isbn', 'ISBN', 50)
            ->addDatePicker('book_publish_date', 'Publish Date')
            ->addNumberField('book_pages', 'Number of Pages')
            ->addTextAreaField('book_description', 'Description')
            ->addImageField('book_cover', 'Book Cover')
            ->register();
    }
}
```

### Step 2: Register It (30 seconds)

Edit: `inc/Classes/PostTypes/CustomPostTypes.php`

```php
private function register_post_types(): void {
    $this->add_post_type(new PortfolioPostType());
    $this->add_post_type(new TeamMemberPostType());
    $this->add_post_type(new BookPostType()); // Add this line
}
```

### Step 3: Refresh & Test (30 seconds)

1. Go to **Settings → Permalinks** → Click **Save**
2. Check your admin menu - you'll see "Books"
3. Click "Add New Book" - your ACF fields are there!

**Done!** Your custom post type with ACF fields is live.

---

## Method 2: Using PostTypeInterface (More Control)

### Step 1: Create Your Post Type File (3 minutes)

Create: `inc/Classes/PostTypes/MoviePostType.php`

```php
<?php
namespace YourTheme\PostTypes;

use YourTheme\Interfaces\PostTypeInterface;
use YourTheme\ACF\FieldGroupGenerator;

class MoviePostType implements PostTypeInterface {
    
    private string $post_type = 'movie';
    
    public function __construct() {
        add_action('init', [$this, 'register']);
        add_action('acf/init', [$this, 'registerFields']);
    }
    
    public function register(): void {
        register_post_type($this->post_type, [
            'labels' => [
                'name' => 'Movies',
                'singular_name' => 'Movie',
            ],
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-video-alt3',
            'supports' => ['title', 'editor', 'thumbnail'],
        ]);
    }
    
    public function registerFields(): void {
        (new FieldGroupGenerator())
            ->key('movie_details')
            ->title('Movie Details')
            ->for('post_type', $this->post_type)
            ->addTextField('movie_director', 'Director', 50)
            ->addNumberField('movie_year', 'Release Year', '', [
                'min' => 1900,
                'max' => 2030,
            ])
            ->addNumberField('movie_duration', 'Duration (minutes)')
            ->addSelectField('movie_genre', 'Genre', '', [
                'action' => 'Action',
                'comedy' => 'Comedy',
                'drama' => 'Drama',
                'horror' => 'Horror',
                'scifi' => 'Sci-Fi',
            ])
            ->register();
    }
}
```

### Step 2: Register & Test (Same as Method 1)

---

## Using Your Post Type in Templates

### Display Books Archive

Create: `archive-book.php`

```php
<?php
get_header();
?>

<main class="site-main">
    <div class="container">
        <h1>Books</h1>
        
        <?php if (have_posts()) : ?>
            <div class="books-grid">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article class="book-item">
                        <?php echo your_theme_get_image('book_cover', get_the_ID(), 'medium'); ?>
                        
                        <h2><?php the_title(); ?></h2>
                        
                        <p class="author">
                            By <?php echo esc_html(your_theme_get_field('book_author')); ?>
                        </p>
                        
                        <p class="pages">
                            <?php echo esc_html(your_theme_get_field('book_pages')); ?> pages
                        </p>
                        
                        <a href="<?php the_permalink(); ?>">View Details</a>
                    </article>
                    
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
```

### Display Single Book

Create: `single-book.php`

```php
<?php
get_header();

while (have_posts()) : the_post();
?>

<article class="book-single">
    <div class="container">
        
        <div class="book-header">
            <div class="book-cover">
                <?php echo your_theme_get_image('book_cover', get_the_ID(), 'large'); ?>
            </div>
            
            <div class="book-info">
                <h1><?php the_title(); ?></h1>
                
                <div class="book-meta">
                    <p><strong>Author:</strong> <?php echo esc_html(your_theme_get_field('book_author')); ?></p>
                    <p><strong>ISBN:</strong> <?php echo esc_html(your_theme_get_field('book_isbn')); ?></p>
                    <p><strong>Published:</strong> <?php echo esc_html(your_theme_get_field('book_publish_date')); ?></p>
                    <p><strong>Pages:</strong> <?php echo esc_html(your_theme_get_field('book_pages')); ?></p>
                </div>
            </div>
        </div>
        
        <div class="book-description">
            <h2>Description</h2>
            <?php echo wp_kses_post(your_theme_get_field('book_description')); ?>
        </div>
        
    </div>
</article>

<?php
endwhile;

get_footer();
```

---

## Quick Field Reference

### Common Fields

```php
// Text input
->addTextField('key', 'Label', 50)

// Text area
->addTextAreaField('key', 'Label')

// WYSIWYG editor
->addWysiwygField('key', 'Label', 100)

// Number
->addNumberField('key', 'Label', '', [
    'min' => 0,
    'max' => 100,
])

// Image
->addImageField('key', 'Label')

// File
->addFileField('key', 'Label', '', 'pdf,doc,docx')

// Date
->addDatePicker('key', 'Label')

// Select dropdown
->addSelectField('key', 'Label', '', [
    'value1' => 'Label 1',
    'value2' => 'Label 2',
])

// True/False toggle
->addChoiceField('key', 'Label')

// Relationship (post picker)
->addRelation('key', 'Label', 'post_type')
```

### Field Options

```php
->addTextField('key', 'Label', 50, '', [
    'required' => 1,                // Make required
    'placeholder' => 'Enter...',    // Placeholder text
    'maxlength' => 100,             // Max characters
    'default_value' => 'Default',   // Default value
    'prepend' => '$',               // Text before input
    'append' => '.00',              // Text after input
    'instructions' => 'Help text',  // Instructions below field
])
```

---

## Dashicons Reference (Menu Icons)

Common icons for `get_menu_icon()`:

- `dashicons-book` - Book
- `dashicons-video-alt3` - Video/Movie
- `dashicons-cart` - Shopping/Product
- `dashicons-calendar-alt` - Calendar/Event
- `dashicons-portfolio` - Portfolio
- `dashicons-groups` - Team/People
- `dashicons-location-alt` - Location
- `dashicons-admin-post` - Generic post
- `dashicons-format-gallery` - Gallery
- `dashicons-businessman` - Business/Professional

[View all Dashicons](https://developer.wordpress.org/resource/dashicons/)

---

## Common Mistakes & Solutions

### ❌ Post Type Not Showing

**Problem:** Added post type but don't see it in menu

**Solution:**
1. Check you registered it in `CustomPostTypes.php`
2. Flush permalinks: Settings → Permalinks → Save
3. Check for PHP errors in debug log

### ❌ ACF Fields Not Appearing

**Problem:** Post type shows but no custom fields

**Solution:**
1. Make sure ACF plugin is active
2. Check field group location rule matches post type
3. Verify `registerFields()` method is being called
4. Check for JavaScript errors in browser console

### ❌ 404 on Single Posts

**Problem:** Single post pages show 404 error

**Solution:** Flush permalinks at Settings → Permalinks → Save

### ❌ Namespace Errors

**Problem:** "Class not found" errors

**Solution:**
1. Check namespace matches file structure
2. Ensure `functions.php` autoloader is working
3. Check for typos in class names

---

## Next Steps

1. ✅ Create your first post type (5 minutes)
2. 📝 Add some test content
3. 🎨 Style your templates
4. 🔧 Add more fields as needed
5. 📚 Read full documentation for advanced features

## Need Help?

- 📖 [Full Documentation](THEME-SETUP-GUIDE.md)
- 🔧 [Field Generator Guide](FIELD-GENERATOR-GUIDE.md)
- 📝 [Implementation Details](IMPLEMENTATION-SUMMARY.md)

---

**Pro Tip:** Start simple! You can always add more fields and features later. The beauty of this architecture is how easy it is to extend and modify.
