# ⚡ QUICK REFERENCE - Commands & Setup

## 🚀 FASTEST SETUP (Copy-Paste Ready)

### Prerequisites
```bash
# Ensure Laragon is running with MySQL started!
```

### Complete Setup in 5 Steps
```bash
# Step 1: Navigate to project
cd c:\laragon\www\school-event

# Step 2: Run migrations & seeds
php artisan migrate --force
php artisan db:seed

# Step 3a: Terminal 1 - Start Laravel server
php artisan serve

# Step 3b: Terminal 2 (new terminal) - Start Vite dev server
npm run dev

# Step 4: Open in browser
http://localhost:8000

# Step 5: Test with provided accounts
Email: admin@example.com
Password: password123
```

---

## 📝 ESSENTIAL COMMANDS

### Database Setup
```bash
# Create tables
php artisan migrate --force

# Seed test data
php artisan db:seed

# Rollback last migration
php artisan migrate:rollback

# Fresh installation (reset + seed)
php artisan migrate:fresh --seed
```

### Cache & Optimization
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Rebuild class autoloader
composer dump-autoload

# Complete clear (for troubleshooting)
php artisan cache:clear && php artisan config:clear && composer dump-autoload
```

### Development
```bash
# Start Laravel dev server
php artisan serve

# Start Vite asset compiler (new terminal)
npm run dev

# Build for production
npm run build

# Run tests
php artisan test
```

### Artisan Useful Commands
```bash
# List all routes
php artisan route:list

# List all middleware
php artisan route:middleware

# Show application info
php artisan tinker

# Generate new migration
php artisan make:migration create_new_table

# Make new controller
php artisan make:controller MyController

# Make new middleware
php artisan make:middleware MyMiddleware
```

---

## 🔍 VERIFICATION COMMANDS

### Check Database
```bash
# Connect to MySQL and verify
mysql -u root -p school_event_db

# In MySQL:
SHOW TABLES;
SELECT * FROM users;
SELECT * FROM migrations;
```

### Check Files Exist
```bash
# Verify new files
dir app\Http\Middleware\Authenticate.php
dir database\seeders\UserSeeder.php
dir SETUP_AUTH.md
dir CHANGELOG_AUTH.md
dir VERIFICATION_CHECKLIST.md
```

### Check Laravel Routes
```bash
# List protected routes
php artisan route:list | findstr "middleware"

# List auth routes
php artisan route:list | findstr "auth"
```

---

## 🧪 QUICK TEST COMMANDS

### Login Test (Command Line)
```bash
# Use artisan tinker
php artisan tinker

# In tinker console:
> $user = App\Models\User::find(1);
> auth()->login($user);
> auth()->check();  // Should return true
> exit
```

### Generate New User
```bash
php artisan tinker

# In tinker:
> App\Models\User::create([
    'name' => 'New User',
    'email' => 'newuser@example.com',
    'password' => Hash::make('password123'),
  ]);
```

---

## 📊 STATUS CHECK COMMANDS

### Verify Setup
```bash
# 1. Check PHP version (should be 8.2+)
php --version

# 2. Check Composer
composer --version

# 3. Check npm
npm --version

# 4. Check MySQL
mysql --version

# 5. Check Laravel
php artisan --version

# 6. Check current environment
php artisan env

# 7. Check database connection
php artisan tinker
> DB::connection()->getPDO();
> exit
```

---

## 🛠️ TROUBLESHOOTING COMMANDS

### Fix Common Issues
```bash
# Clear everything
php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear && composer dump-autoload

# Reset database (WARNING: deletes data!)
php artisan migrate:fresh --seed

# Verify middleware registered
php artisan tinker
> app('Illuminate\Routing\Router')->getMiddlewareGroups();
> exit

# Check session configuration
php artisan tinker
> config('session');
> exit
```

### Debug Authentication
```bash
php artisan tinker

# Check if user can login
> $user = App\Models\User::where('email', 'admin@example.com')->first();
> $user;
> Hash::check('password123', $user->password);

# Check middleware
> Route::getRoutes()->getByAction(App\Http\Controllers\HomeController::class . '@index');

exit
```

---

## 📦 DEPENDENCY CHECK

### Verify Laravel UI Installed
```bash
composer show laravel/ui

# Should show: laravel/ui v4.6.3 (or newer)
```

### Verify Bootstrap Files
```bash
# Check if Bootstrap CSS compiled
dir public/css/app.css

# Check if Bootstrap JS exists
dir public/js/app.js
```

---

## 🔄 GIT COMMANDS (Optional)

### Commit Changes
```bash
git status
git add .
git commit -m "Implement Login & Register with Auth Middleware"
git log --oneline
```

---

## 🌐 BROWSER DEV TOOLS CHECKS

### Network Tab (F12)
```
✅ Check logout request: Method should be POST
✅ Check CSRF token: _token parameter in requests
✅ Check session cookie: Look for LARAVEL_SESSION
```

### Console Tab (F12)
```
✅ No JavaScript errors
✅ No 403 CSRF token mismatch errors
✅ No 401 Unauthorized errors
```

### Application Tab (F12)
```
✅ Cookies section: Look for LARAVEL_SESSION
✅ Session storage: Check for stored data
✅ Local storage: Check for any data
```

---

## 📋 PRE-DEPLOYMENT CHECKLIST

### Before Going to Production
```bash
# 1. Update environment
cp .env.example .env.production

# 2. Cache configuration
php artisan config:cache
php artisan route:cache

# 3. Optimize composer
composer install --optimize-autoloader --no-dev

# 4. Build assets
npm run build

# 5. Run migrations on production
php artisan migrate --force --env=production

# 6. Create admin user (if needed)
php artisan tinker
> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@prod.com', 'password' => Hash::make('secure-password')]);
> exit

# 7. Set correct permissions
chmod -R 755 bootstrap/cache
chmod -R 755 storage

# 8. Enable HTTPS and update APP_URL
# Edit .env: APP_URL=https://yourdomain.com

# 9. Final verification
php artisan config:show
```

---

## 🔐 SECURITY COMMANDS

### Generate New App Key
```bash
php artisan key:generate
```

### Hash Password
```bash
php artisan tinker
> Hash::make('your-password');
> exit
```

### Check Vulnerabilities
```bash
composer audit
npm audit
```

---

## 📞 EMERGENCY RESET (If Something Breaks)

### Nuclear Reset (WARNING: DESTROYS ALL DATA)
```bash
# 1. Drop all tables and recreate from scratch
php artisan migrate:fresh

# 2. Seed test data
php artisan db:seed

# 3. Clear all caches
php artisan cache:clear && php artisan config:clear && php artisan route:clear

# 4. Rebuild autoloader
composer dump-autoload

# 5. Restart servers
# Kill all php/npm processes and restart
```

---

## 📊 PERFORMANCE COMMANDS

### Check Query Performance
```bash
php artisan tinker

# Enable query logging
> DB::enableQueryLog();
> App\Models\User::all();
> dd(DB::getQueryLog());
```

### Profile Application
```bash
# With Laravel Debugbar installed
composer require barryvdh/laravel-debugbar --dev

# It will show query count, timing, etc
```

---

## ⚡ USEFUL SHORTCUTS

### Quick Commands
```bash
# Shorthand for common operations
alias artisan='php artisan'
alias dev='npm run dev'
alias serve='php artisan serve'
alias fresh='php artisan migrate:fresh --seed'
```

### Windows Batch File (save as `run.bat`)
```batch
@echo off
cd c:\laragon\www\school-event
start "Laravel Server" php artisan serve
timeout /t 3
start "Vite Dev" npm run dev
echo Application running on http://localhost:8000
pause
```

Then just double-click `run.bat` to start everything!

---

## 📚 DOCUMENTATION QUICK LINKS

```
Main Setup Guide:        SETUP_AUTH.md
Change Details:          CHANGELOG_AUTH.md
Testing Checklist:       VERIFICATION_CHECKLIST.md
Implementation Summary:  AUTH_IMPLEMENTATION_SUMMARY.md
This File:              QUICK_REFERENCE.md
```

---

**Last Updated**: 22 May 2026  
**Version**: 1.0  
**Status**: ✅ Ready to Use
