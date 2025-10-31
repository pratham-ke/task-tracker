# Task Tracker CMS - Troubleshooting Guide

## 🔧 Common Issues and Solutions

### 1. "Call to undefined method ...::middleware()" Error

**Cause**: The base Controller class is missing required traits or parent class.

**Solution**:
```php
// Ensure app/Http/Controllers/Controller.php contains:
<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
```

**Additional Steps**:
```bash
composer dump-autoload
php artisan optimize:clear
```

### 2. Database Connection Issues

#### Error: "Access denied for user 'root'@'localhost'"

**Causes & Solutions**:

1. **WAMP MySQL not running**
   - Check WAMP icon is green
   - Restart WAMP services
   - Verify MySQL service in Windows Services

2. **Incorrect database credentials**
   ```env
   # Check .env file
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_tracker
   DB_USERNAME=root
   DB_PASSWORD=          # Usually empty for WAMP
   ```

3. **Database doesn't exist**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create database: `task_tracker`
   - Or run SQL: `CREATE DATABASE task_tracker;`

4. **Port conflicts**
   - Check if port 3306 is in use
   - Try alternative port (3307, 3308)
   - Update .env accordingly

#### Error: "SQLSTATE[HY000] [2002] Connection refused"

**Solutions**:
1. Ensure MySQL service is running
2. Check Windows Firewall settings
3. Verify MySQL port in WAMP settings
4. Restart WAMP completely

### 3. Migration Issues

#### Error: "Nothing to migrate"

**Solution**:
```bash
php artisan migrate:status
php artisan migrate --force
```

#### Error: "Class 'Spatie\Permission\Models\Role' not found"

**Solution**:
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
composer dump-autoload
```

### 4. Asset Compilation Issues

#### Error: "npm: command not found"

**Solution**:
1. Install Node.js from [nodejs.org](https://nodejs.org/)
2. Restart command prompt
3. Verify: `node --version` and `npm --version`

#### Error: "Vite build fails"

**Solutions**:
```bash
# Clear npm cache
npm cache clean --force

# Delete node_modules and reinstall
rmdir /s node_modules
del package-lock.json
npm install

# Build assets
npm run build
```

### 5. Permission Issues

#### Error: "The stream or file could not be opened"

**Solution (Windows)**:
1. Right-click project folder → Properties → Security
2. Give "Full Control" to current user
3. Apply to all subfolders

**Alternative**:
```bash
# Create missing directories
mkdir storage\framework\cache
mkdir storage\framework\sessions
mkdir storage\framework\views
mkdir storage\logs
```

### 6. Seeder Issues

#### Error: "Class 'Database\Seeders\RolePermissionSeeder' not found"

**Solution**:
```bash
composer dump-autoload
php artisan db:seed --class=RolePermissionSeeder
```

#### Error: "Integrity constraint violation"

**Solution**:
```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed
```

### 7. Route Issues

#### Error: "Route not found" or 404 errors

**Solutions**:
```bash
# Clear route cache
php artisan route:clear

# List all routes
php artisan route:list

# Check route definitions
php artisan route:cache
```

### 8. Session Issues

#### Error: "Session store not set on request"

**Solution**:
```bash
# Clear all caches
php artisan optimize:clear

# Check session configuration
php artisan config:clear
```

### 9. WAMP Specific Issues

#### Apache won't start

**Solutions**:
1. Check port 80 is not in use (Skype, IIS)
2. Run WAMP as Administrator
3. Check Windows Services for conflicts
4. Change Apache port in WAMP settings

#### MySQL won't start

**Solutions**:
1. Check port 3306 availability
2. Stop other MySQL services
3. Check Windows Event Viewer for errors
4. Reinstall MySQL service in WAMP

#### phpMyAdmin access denied

**Solutions**:
1. Check MySQL is running
2. Reset MySQL root password
3. Check phpMyAdmin configuration
4. Use alternative: Adminer or HeidiSQL

### 10. Performance Issues

#### Slow page loads

**Solutions**:
```bash
# Enable caching
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

#### Memory limit errors

**Solution**:
1. Increase PHP memory limit in `php.ini`:
   ```ini
   memory_limit = 512M
   ```
2. Restart WAMP

### 11. Development Tools

#### Debugging Commands

```bash
# Check environment
php artisan env:check

# View logs
php artisan log:clear
tail -f storage/logs/laravel.log

# Database status
php artisan migrate:status

# Clear everything
php artisan optimize:clear
```

#### Useful WAMP Paths

- **WAMP Directory**: `C:\wamp64\`
- **Apache Config**: `C:\wamp64\bin\apache\apache2.x.x\conf\httpd.conf`
- **PHP Config**: `C:\wamp64\bin\php\php8.x.x\php.ini`
- **MySQL Config**: `C:\wamp64\bin\mysql\mysql8.x.x\my.ini`
- **Logs**: `C:\wamp64\logs\`

### 12. Emergency Reset

If everything fails, try this complete reset:

```bash
# 1. Stop WAMP
# 2. Delete database and recreate
# 3. Clear all Laravel caches
php artisan optimize:clear
composer dump-autoload

# 4. Reset environment
copy .env.example .env
php artisan key:generate

# 5. Fresh installation
php artisan migrate:fresh --seed
npm install
npm run build

# 6. Start server
php artisan serve
```

## 🆘 Getting Help

### Log Files to Check

1. **Laravel Logs**: `storage/logs/laravel.log`
2. **Apache Error Log**: `C:\wamp64\logs\apache_error.log`
3. **MySQL Error Log**: `C:\wamp64\logs\mysql.log`
4. **PHP Error Log**: `C:\wamp64\logs\php_error.log`

### Environment Information

Run this to get system info:
```bash
php artisan env:check
php artisan about
```

### Common Commands Reference

```bash
# Environment
php artisan env:check
php artisan key:generate

# Database
php artisan migrate:fresh --seed
php artisan migrate:status

# Cache
php artisan optimize:clear
php artisan config:cache

# Assets
npm install
npm run build
npm run dev

# Server
php artisan serve
php artisan serve --host=0.0.0.0 --port=8080
```

---

**💡 Pro Tip**: Always check the Laravel logs first - they contain detailed error information that makes troubleshooting much easier!