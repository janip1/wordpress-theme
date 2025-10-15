# Deployment Guide - Latte Integration

## Deploying to Your Server

Since you're getting the error `Class "Latte\Engine" not found`, it means the Composer dependencies (including Latte) aren't installed on your server. Here are your deployment options:

### Option 1: Upload the `vendor` Directory (Recommended for Quick Fix)

1. **Upload the entire `vendor` directory** from your local theme to your server:
   ```
   Local: wp-content/themes/theme-dev/vendor/
   Server: /var/www/html/wp-content/themes/theme-dev/vendor/
   ```

2. Make sure all files in the `vendor` directory are uploaded, including:
   - `vendor/latte/`
   - `vendor/autoload.php`
   - `vendor/composer/`

3. Clear your site cache and reload

### Option 2: Run Composer on the Server (Best Practice)

1. **SSH into your server**:
   ```bash
   ssh your-user@your-server
   ```

2. **Navigate to the theme directory**:
   ```bash
   cd /var/www/html/wp-content/themes/theme-dev
   ```

3. **Install Composer dependencies** (production only, no dev dependencies):
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

4. If Composer is not installed on your server, install it first:
   ```bash
   # Download Composer
   curl -sS https://getcomposer.org/installer | php

   # Install dependencies
   php composer.phar install --no-dev --optimize-autoloader
   ```

### Option 3: Include vendor in Git (Simple but Not Ideal)

If you're using Git for deployment:

1. **Remove `vendor/` from .gitignore** (temporarily or permanently):
   ```bash
   # Edit .gitignore and comment out or remove:
   # /vendor/
   ```

2. **Commit the vendor directory**:
   ```bash
   git add vendor/
   git commit -m "Add vendor dependencies for production"
   git push
   ```

3. **Deploy to your server** using your usual deployment method

**Note**: This will increase your repository size significantly.

## Post-Deployment Verification

After deploying, verify the installation:

1. **Check if the vendor directory exists**:
   ```bash
   ls -la /var/www/html/wp-content/themes/theme-dev/vendor/
   ```

2. **Check if Latte is installed**:
   ```bash
   ls -la /var/www/html/wp-content/themes/theme-dev/vendor/latte/
   ```

3. **Check file permissions** (should be readable by web server):
   ```bash
   chmod -R 755 /var/www/html/wp-content/themes/theme-dev/vendor/
   ```

4. **Visit your WordPress site** - the error should be gone!

## Troubleshooting

### Error persists after uploading vendor directory

**Check Composer autoload**:
```bash
cd /var/www/html/wp-content/themes/theme-dev
composer dump-autoload --optimize
```

### Permission denied errors

**Fix permissions**:
```bash
sudo chown -R www-data:www-data /var/www/html/wp-content/themes/theme-dev/vendor/
sudo chmod -R 755 /var/www/html/wp-content/themes/theme-dev/vendor/
```

### Different PHP version on server

Ensure your server has PHP 7.4 or higher:
```bash
php -v
```

If needed, specify PHP version when running Composer:
```bash
php7.4 /usr/local/bin/composer install --no-dev
```

## Automated Deployment

### Using Deployer, Capistrano, or similar

Add this to your deployment script:

```php
// After code deployment
task('composer:install', function() {
    run('cd {{release_path}}/wp-content/themes/theme-dev && composer install --no-dev --optimize-autoloader');
});
```

### Using GitHub Actions or CI/CD

Add this to your workflow:

```yaml
- name: Install Composer dependencies
  working-directory: wp-content/themes/theme-dev
  run: composer install --no-dev --optimize-autoloader
```

## Cache Directories

After deployment, ensure these directories are writable:

```bash
# Latte cache directory (will be created automatically)
mkdir -p /var/www/html/wp-content/uploads/latte-cache
chmod 755 /var/www/html/wp-content/uploads/latte-cache
chown www-data:www-data /var/www/html/wp-content/uploads/latte-cache
```

## Security Considerations

### Protect vendor directory

Add to your `.htaccess` or server config:

```apache
# Apache
<Directory "/var/www/html/wp-content/themes/theme-dev/vendor">
    Require all denied
</Directory>
```

```nginx
# Nginx
location ~* /wp-content/themes/theme-dev/vendor/ {
    deny all;
    return 404;
}
```

### Recommended .gitignore

```gitignore
# Dependencies
/vendor/

# Cache
/wp-content/uploads/latte-cache/

# Composer
composer.lock
```

**However**, for production deployments without shell access, you may want to commit `vendor/` or use Option 1 (upload vendor directory).

## Quick Reference

| What to Upload | Local Path | Server Path |
|----------------|------------|-------------|
| Theme files | `wp-content/themes/theme-dev/` | `/var/www/html/wp-content/themes/theme-dev/` |
| Vendor dependencies | `wp-content/themes/theme-dev/vendor/` | `/var/www/html/wp-content/themes/theme-dev/vendor/` |
| Templates | `wp-content/themes/theme-dev/templates/` | `/var/www/html/wp-content/themes/theme-dev/templates/` |

## Support

If you continue to have issues:

1. Check PHP error logs: `/var/log/php-error.log` or `/var/www/html/wp-content/debug.log`
2. Enable WordPress debug mode in `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```
3. Clear all caches (WordPress, server, CDN)