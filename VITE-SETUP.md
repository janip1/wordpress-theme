# Vite Build System Setup

This theme uses Vite for asset minification and versioning with hash-based cache busting.

## Directory Structure

```
your-theme/
├── assets/
│   ├── src/                  # Source files (you edit these)
│   │   ├── css/
│   │   │   ├── style.css    # Main frontend CSS
│   │   │   └── admin.css    # Admin CSS
│   │   └── js/
│   │       ├── main.js      # Main frontend JS
│   │       └── admin.js     # Admin JS
│   │
│   └── dist/                 # Built files (auto-generated, do NOT edit)
│       ├── .vite/
│       │   └── manifest.json
│       ├── css/
│       │   ├── style.[hash].css
│       │   └── admin.[hash].css
│       └── js/
│           ├── main.[hash].js
│           └── admin.[hash].js
│
├── package.json
├── vite.config.js
└── node_modules/             # (gitignored)
```

## Initial Setup

### 1. Create Source Directory Structure

```bash
# In your theme root
mkdir -p assets/src/css
mkdir -p assets/src/js
```

### 2. Move Your Existing Files

Move your current CSS and JS to the source directory:

```bash
# If you have assets/css/style.css
mv assets/css/style.css assets/src/css/style.css

# If you have assets/js/main.js
mv assets/js/main.js assets/src/js/main.js
```

Or create new files:

```bash
# Create empty source files
touch assets/src/css/style.css
touch assets/src/css/admin.css
touch assets/src/js/main.js
touch assets/src/js/admin.js
```

### 3. Install Dependencies

```bash
# Using npm
npm install

# Or using yarn
yarn install

# Or using pnpm
pnpm install
```

## Usage

### Development Mode (with file watching)

```bash
npm run dev
```

This will:
- Watch for changes in `assets/src/`
- Start a development server
- Auto-reload when files change
- Use source files directly (no hashing)

**Note:** In dev mode, the theme will load files from `assets/src/` directly.

### Production Build

```bash
npm run build
```

This will:
- Minify CSS and JavaScript
- Generate hashed filenames (e.g., `main.a1b2c3d4.js`)
- Create manifest.json for PHP to read
- Output to `assets/dist/`
- Remove console.log statements

**The theme automatically uses the hashed files when they exist.**

## How It Works

### Automatic Asset Loading

The `Assets.php` class automatically:

1. **Checks for manifest.json** in `assets/dist/.vite/`
2. **If manifest exists:** Loads hashed, minified files from `dist/`
3. **If no manifest:** Falls back to source files in `src/` (development)

### Example Flow

**Development:**
```
assets/src/js/main.js → Loaded directly
assets/src/css/style.css → Loaded directly
```

**Production (after npm run build):**
```
assets/src/js/main.js → Built to → assets/dist/js/main.a1b2c3d4.js
assets/src/css/style.css → Built to → assets/dist/css/style.e5f6g7h8.css
```

PHP reads manifest.json and automatically loads the hashed files.

## File Configuration

### Adding More Entry Points

Edit `vite.config.js`:

```javascript
rollupOptions: {
  input: {
    main: resolve(__dirname, 'assets/src/js/main.js'),
    style: resolve(__dirname, 'assets/src/css/style.css'),
    admin: resolve(__dirname, 'assets/src/js/admin.js'),
    adminStyle: resolve(__dirname, 'assets/src/css/admin.css'),
    // Add more files here
    customScript: resolve(__dirname, 'assets/src/js/custom.js'),
  },
}
```

Then update `Assets.php` to enqueue the new file:

```php
public function enqueue_frontend_assets() {
    // ... existing code ...
    
    // Add your custom script
    $custom_url = $this->get_asset_url('assets/src/js/custom.js');
    if ($custom_url) {
        wp_enqueue_script(
            'your-theme-custom',
            $custom_url,
            ['jquery'],
            $this->get_asset_version('assets/src/js/custom.js'),
            true
        );
    }
}
```

## Workflow

### Daily Development

1. **Start development mode:**
   ```bash
   npm run dev
   ```

2. **Edit source files** in `assets/src/`
	- Changes are reflected immediately
	- No need to rebuild

3. **When done developing:**
	- Press Ctrl+C to stop dev server
	- Just save your files

### Before Deployment

1. **Build for production:**
   ```bash
   npm run build
   ```

2. **Commit everything:**
   ```bash
   git add assets/src/
   git commit -m "Update source files"
   ```

   **Note:** `assets/dist/` is gitignored. Build on server or in CI/CD.

3. **Deploy to server**

4. **Build on production server:**
   ```bash
   ssh your-server
   cd /path/to/theme
   npm install
   npm run build
   ```

## Troubleshooting

### Assets Not Loading

**Problem:** Files not found (404)

**Solution:**
```bash
# Make sure you've built the assets
npm run build

# Or in development, make sure source files exist
ls -la assets/src/css/
ls -la assets/src/js/
```

### Changes Not Showing

**Problem:** Edits not reflected on site

**Solutions:**

1. **In development:**
   ```bash
   # Restart dev server
   npm run dev
   ```

2. **In production:**
   ```bash
   # Rebuild assets
   npm run build
   
   # Clear WordPress cache
   # Clear browser cache (Ctrl+Shift+R)
   ```

### Old Hashed Files

**Problem:** Multiple hashed files accumulating

**Solution:**
```bash
# Clean and rebuild
rm -rf assets/dist
npm run build
```

The build automatically empties `dist/` before building.

### Manifest Not Found

**Problem:** Theme can't find manifest.json

**Solution:**
```bash
# Ensure you've run build at least once
npm run build

# Check if file exists
ls -la assets/dist/.vite/manifest.json
```

## Production Checklist

Before going live:

- [ ] Run `npm run build`
- [ ] Test all pages load correctly
- [ ] Check browser console for errors
- [ ] Verify minified files are loaded
- [ ] Test JavaScript functionality
- [ ] Check CSS rendering
- [ ] Verify admin area works

## CI/CD Integration

### GitHub Actions Example

```yaml
name: Build Assets

on:
  push:
    branches: [ main ]

jobs:
  build:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup Node
      uses: actions/setup-node@v3
      with:
        node-version: '18'
    
    - name: Install dependencies
      run: npm install
    
    - name: Build assets
      run: npm run build
    
    - name: Deploy
      # Your deployment steps here
```

## Benefits

### Cache Busting
- Hash in filename changes when content changes
- Browsers automatically get new version
- No need to manually update version numbers

### Performance
- Minified CSS and JS (smaller file sizes)
- Removed console.log statements
- Optimized for production

### Development
- Fast development with immediate changes
- No build step during development
- Easy to debug with source files

## Advanced Configuration

### Disable Console Removal

Edit `vite.config.js`:

```javascript
terserOptions: {
  compress: {
    drop_console: false, // Keep console.log
  },
},
```

### Enable Source Maps

Edit `vite.config.js`:

```javascript
build: {
  sourcemap: true, // Generate source maps
},
```

### Change Output Directory

Edit `vite.config.js`:

```javascript
build: {
  outDir: 'assets/build', // Change from 'dist' to 'build'
},
```

Then update `Assets.php`:

```php
private function load_manifest() {
    $manifest_path = THEME_DIR . '/assets/build/.vite/manifest.json';
    // ...
}
```

## File Naming

Vite generates files with this pattern:

- **CSS:** `css/[name].[hash].css`
- **JS:** `js/[name].[hash].js`
- **Assets:** `assets/[name].[hash].[ext]`

Example:
- `style.css` → `css/style.3a4b5c6d.css`
- `main.js` → `js/main.7e8f9a0b.js`

## NPM Scripts

| Command | Purpose |
|---------|---------|
| `npm run dev` | Development mode with watching |
| `npm run build` | Production build with minification |
| `npm run preview` | Preview production build locally |

---

**You're all set!** Edit files in `assets/src/`, run `npm run build` before deployment. 🚀
