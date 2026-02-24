# Complete Laravel Backend Structure

## Why These Directories Exist

### Essential Laravel Directories

```
backend/
├── app/                      # Application logic
│   ├── Http/
│   │   ├── Controllers/     # API Controllers
│   │   └── Middleware/      # Custom middleware
│   └── Models/              # Eloquent models
│
├── bootstrap/               # Application bootstrapping
│   ├── app.php             # Application bootstrap file
│   └── cache/              # Framework generated cache files
│       └── .gitignore
│
├── config/                  # Configuration files
│   ├── database.php        # Database configuration
│   ├── cors.php            # CORS settings
│   └── sanctum.php         # API authentication
│
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
│
├── public/                  # Web server document root
│   ├── index.php           # Application entry point
│   └── .htaccess           # Apache rewrite rules
│
├── resources/               # Views and raw assets
│   ├── views/              # Blade templates
│   ├── css/                # Raw CSS
│   └── js/                 # Raw JavaScript
│
├── routes/
│   ├── api.php             # API routes (what we're using)
│   ├── web.php             # Web routes
│   ├── console.php         # Artisan commands
│   └── auth.php            # Authentication routes
│
├── storage/                 # Generated files & logs
│   ├── app/                # Application generated files
│   │   └── public/         # User uploads (symlinked to public/storage)
│   ├── framework/          # Framework cache
│   │   ├── cache/          # Application cache
│   │   ├── sessions/       # Session files
│   │   └── views/          # Compiled views
│   └── logs/               # Application logs
│
├── vendor/                  # Composer dependencies (gitignored)
├── .env.example            # Environment template
├── .gitignore              # Git ignore rules
├── artisan                 # Artisan CLI tool
└── composer.json           # PHP dependencies
```

## Directory Purposes

### 1. **storage/** - Why it exists
- **storage/app/**: Stores user uploads, generated files
- **storage/framework/**: Caches compiled views, sessions, file-based cache
- **storage/logs/**: Application error and info logs
- **Must be writable** by web server

### 2. **public/** - Why it exists
- **Document Root**: Web server points here
- **index.php**: Single entry point for all requests
- **Security**: Only public directory accessible via web
- **Assets**: JS, CSS, images go here (or in public/storage symlink)

### 3. **artisan** - Why it exists
- **CLI Tool**: Command-line interface for Laravel
- **Usage**: 
  ```bash
  php artisan migrate
  php artisan db:seed
  php artisan serve
  php artisan make:controller
  ```

### 4. **bootstrap/** - Why it exists
- **Application Setup**: Initializes Laravel framework
- **Cache**: Stores optimized framework files for faster loading

## After Installation

### Set Permissions (Important!)

```bash
# Make storage and cache writable
chmod -R 775 storage bootstrap/cache

# If using Apache/Nginx
chown -R www-data:www-data storage bootstrap/cache
```

### Create Storage Symlink

```bash
# Link public/storage to storage/app/public
php artisan storage:link
```

This allows user uploads to be accessible via web:
- File stored: `storage/app/public/avatars/user1.jpg`
- Accessible at: `http://yoursite.com/storage/avatars/user1.jpg`

## What Gets Generated

After running `composer install`:
- **vendor/** - All PHP dependencies (huge directory)
- **bootstrap/cache/packages.php** - Cached package manifest
- **bootstrap/cache/services.php** - Cached services

After running `php artisan`:
- **storage/logs/laravel.log** - Application logs
- **storage/framework/sessions/** - Session files
- **storage/framework/views/** - Compiled Blade templates

## Important Files

### artisan
The Swiss Army knife of Laravel. Use it for:
- Database migrations
- Creating files (controllers, models, etc.)
- Running tests
- Clearing caches
- Starting dev server

### public/index.php
- **Entry point** for all HTTP requests
- Loads autoloader
- Bootstraps Laravel
- Handles request/response cycle

## Common Issues & Solutions

### "Permission denied" on storage
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:www-data storage bootstrap/cache
```

### "Symlink not created"
```bash
php artisan storage:link
```

### "Class not found"
```bash
composer dump-autoload
```

### "Config cached" errors
```bash
php artisan config:clear
php artisan cache:clear
```

## Production Optimization

Before deploying:

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

## Storage Usage Examples

### Upload File
```php
// Store uploaded file
$path = $request->file('avatar')->store('avatars', 'public');

// File saved to: storage/app/public/avatars/filename.jpg
// Accessible at: /storage/avatars/filename.jpg
```

### Read File
```php
use Illuminate\Support\Facades\Storage;

// Read file
$contents = Storage::disk('public')->get('avatars/user1.jpg');

// Check if exists
if (Storage::disk('public')->exists('avatars/user1.jpg')) {
    //
}
```

### Delete File
```php
Storage::disk('public')->delete('avatars/user1.jpg');
```

## Quick Reference

| Need to... | Command |
|------------|---------|
| Run dev server | `php artisan serve` |
| Run migrations | `php artisan migrate` |
| Seed database | `php artisan db:seed` |
| Clear cache | `php artisan cache:clear` |
| View routes | `php artisan route:list` |
| Make controller | `php artisan make:controller NameController` |
| Make model | `php artisan make:model ModelName` |
| Make migration | `php artisan make:migration create_table_name` |

## Environment Files

- `.env` - Your actual config (gitignored, create from .env.example)
- `.env.example` - Template with all keys
- Never commit `.env` to git!

## Now You're Ready!

Your backend structure is complete. Follow QUICK_START.md to:
1. Run `composer install`
2. Copy `.env.example` to `.env`
3. Run `php artisan key:generate`
4. Run `php artisan migrate --seed`
5. Run `php artisan serve`

🚀 Happy coding!
