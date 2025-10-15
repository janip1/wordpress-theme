# ACF Field Group Generator - Quick Guide

A fluent PHP interface for creating ACF field groups programmatically.

## Basic Usage

```php
use YourTheme\ACF\FieldGroupGenerator;

$field_group = new FieldGroupGenerator();
$field_group
    ->key('my_field_group')
    ->title('My Field Group')
    ->for('post_type', 'post')
    ->addTextField('my_field', 'My Field Label')
    ->register();
```

## Location Rules

```php
// Post type
->for('post_type', 'post')
->for('post_type', 'page')

// Page template
->for('page_template', 'template-custom.php')

// Post taxonomy
->for('post_taxonomy', 'category:news')

// Options page
->for('options_page', 'acf-options-theme-settings')

// User role
->for('user_role', 'administrator')
```

## All Available Fields

### Text Fields
```php
->addTextField('key', 'Label', 50)  // width: 0-100
->addTextAreaField('key', 'Label')
->addWysiwygField('key', 'Label', 100)  // full width WYSIWYG
->addNumberField('key', 'Label')
->addUrlField('key', 'Label')
```

### Choice Fields
```php
->addSelectField('key', 'Label', '', [
    'value1' => 'Display Text 1',
    'value2' => 'Display Text 2',
])

->addCheckboxField('key', 'Label', '', [
    'option1' => 'Option 1',
    'option2' => 'Option 2',
])

->addChoiceField('key', 'Label')  // True/False toggle
```

### Media Fields
```php
->addImageField('key', 'Label')
->addFileField('key', 'Label', '', 'pdf,doc,docx')  // MIME types
```

### Date & Time
```php
->addDatePicker('key', 'Label')
```

### Relational
```php
// Single post relationship
->addRelation('key', 'Label', 'post_type')

// Multiple post relationship
->addRelation('key', 'Label', 'post_type', '', [
    'multiple' => 1,
])

// Multiple post types
->addRelation('key', 'Label', ['post', 'page'])
```

### Advanced Fields
```php
// Repeater
$sub_fields = [
    FieldGroupGenerator::createSubField('text', 'title', 'Title'),
    FieldGroupGenerator::createSubField('image', 'image', 'Image'),
];

->addRepeater('gallery', 'Gallery', $sub_fields, '', [
    'layout' => 'block',
    'button_label' => 'Add Item',
    'min' => 1,
    'max' => 10,
])
```

## Field Options

All field methods accept an `$options` array to customize:

```php
->addTextField('custom_field', 'Field Label', 50, '', [
    'required' => 1,
    'placeholder' => 'Enter text...',
    'maxlength' => 100,
    'default_value' => 'Default text',
    'prepend' => '$',
    'append' => '.00',
    'instructions' => 'Help text shown below field',
    'wrapper' => [
        'width' => 75,
        'class' => 'custom-css-class',
        'id' => 'custom-id',
    ],
])
```

### Common Options for All Fields
- `required` (0 or 1)
- `instructions` (string)
- `conditional_logic` (array)
- `wrapper` (array with width, class, id)
- `default_value`

### Field-Specific Options

**Number Field:**
```php
[
    'min' => 0,
    'max' => 100,
    'step' => 0.5,
    'prepend' => '$',
    'append' => 'USD',
]
```

**Select Field:**
```php
[
    'multiple' => 1,      // Allow multiple selections
    'ui' => 1,            // Use Select2 UI
    'ajax' => 1,          // Use AJAX for loading
    'allow_null' => 1,    // Allow empty value
    'placeholder' => 'Select an option...',
]
```

**Image Field:**
```php
[
    'return_format' => 'array',  // or 'url', 'id'
    'preview_size' => 'medium',
    'library' => 'all',          // or 'uploadedTo'
    'min_width' => 640,
    'min_height' => 480,
]
```

**File Field:**
```php
[
    'return_format' => 'array',  // or 'url', 'id'
    'library' => 'all',
    'mime_types' => 'pdf,doc,docx',
    'min_size' => '0.5',         // MB
    'max_size' => '10',          // MB
]
```

**Date Picker:**
```php
[
    'display_format' => 'd/m/Y',
    'return_format' => 'Y-m-d',
    'first_day' => 1,  // 0 = Sunday, 1 = Monday
]
```

## Field Group Configuration

```php
$field_group
    ->position('normal')              // normal, side, acf_after_title
    ->style('seamless')               // default, seamless
    ->menuOrder(10)                   // Order in edit screen
    ->labelPlacement('top')           // top, left
    ->instructionPlacement('label')   // label, field
    ->hideOnScreen(['the_content'])   // Hide WP elements
    ->description('Field group description')
    ->showInRest(1)                   // Show in REST API
    ->active(true);                   // Active status
```

## Creating Sub-Fields for Repeaters

```php
// Basic sub-field
$sub_field = FieldGroupGenerator::createSubField(
    'text',           // type
    'field_key',      // key
    'Field Label'     // label
);

// Sub-field with options
$sub_field = FieldGroupGenerator::createSubField(
    'text', 
    'field_key', 
    'Field Label',
    '',               // post_type (for relationships)
    '',               // name (defaults to key)
    '',               // mimes (for files)
    [                 // options
        'required' => 1,
        'placeholder' => 'Enter value...',
    ]
);

// Available sub-field types
$types = [
    'text', 'textarea', 'number', 'email', 'url',
    'date_picker', 'select', 'file', 'image',
    'relationship', 'post_object'
];
```

## Complete Example

```php
use YourTheme\ACF\FieldGroupGenerator;

public function registerFields(): void {
    // Create repeater sub-fields
    $team_member_fields = [
        FieldGroupGenerator::createSubField('text', 'member_name', 'Name'),
        FieldGroupGenerator::createSubField('text', 'member_position', 'Position'),
        FieldGroupGenerator::createSubField('image', 'member_photo', 'Photo'),
    ];
    
    // Build field group
    $field_group = new FieldGroupGenerator();
    $field_group
        ->key('company_info')
        ->title('Company Information')
        ->for('post_type', 'company')
        ->position('normal')
        ->style('seamless')
        
        // Basic info
        ->addTextField('company_name', 'Company Name', 50, '', [
            'required' => 1,
        ])
        ->addTextField('company_website', 'Website', 50, '', [
            'placeholder' => 'https://example.com',
        ])
        
        // Contact details
        ->addTextField('company_email', 'Email', 50)
        ->addTextField('company_phone', 'Phone', 50)
        
        // Description
        ->addWysiwygField('company_description', 'Description', 100)
        
        // Category
        ->addSelectField('company_industry', 'Industry', '', [
            'tech' => 'Technology',
            'finance' => 'Finance',
            'retail' => 'Retail',
            'healthcare' => 'Healthcare',
        ])
        
        // Logo
        ->addImageField('company_logo', 'Company Logo', '', [
            'return_format' => 'array',
            'preview_size' => 'medium',
        ])
        
        // Team members (repeater)
        ->addRepeater('team_members', 'Team Members', $team_member_fields, '', [
            'layout' => 'block',
            'button_label' => 'Add Team Member',
            'min' => 1,
        ])
        
        // Related companies
        ->addRelation('related_companies', 'Related Companies', 'company', '', [
            'multiple' => 1,
            'return_format' => 'object',
        ])
        
        // Featured status
        ->addChoiceField('company_featured', 'Featured Company', '', [
            'ui' => 1,
            'ui_on_text' => 'Yes',
            'ui_off_text' => 'No',
        ])
        
        ->register();
}
```

## Tips & Best Practices

1. **Use unique keys:** Prefix field keys with post type (e.g., `company_name`)
2. **Set field widths:** Balance form layout with appropriate widths
3. **Add instructions:** Help users understand what to enter
4. **Use validation:** Set required fields and min/max values
5. **Return formats:** Choose appropriate format (array, url, id) for your needs
6. **Repeater layouts:** Use 'table' for simple fields, 'block' for complex ones
7. **Test without ACF:** Use helper functions to handle missing ACF plugin

## Retrieving Field Values

```php
// In templates
$value = get_field('field_key');

// With fallback
$value = your_theme_get_field('field_key', get_the_ID(), 'Default');

// From options page
$option = get_field('field_key', 'option');
$option = your_theme_get_option('field_key', 'Default');

// Image field (array return format)
$image = get_field('company_logo');
if ($image) {
    echo '<img src="' . esc_url($image['url']) . '" alt="' . esc_attr($image['alt']) . '">';
}

// Relationship field
$related = get_field('related_companies');
if ($related) {
    foreach ($related as $post) {
        setup_postdata($post);
        echo get_the_title();
    }
    wp_reset_postdata();
}
```
