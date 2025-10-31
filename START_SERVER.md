# 🚀 How to Start Your WorkSphere Server

## Quick Start (If Already Set Up)

```bash
# 1. Start WAMP Server (ensure green icon)
# 2. Navigate to project directory
cd task-tracker

# 3. Start Laravel development server
php artisan serve

# 4. In a new terminal, start Vite for asset compilation (optional for development)
npm run dev
```

**Access your app**: http://localhost:8000

## First Time Setup

### Prerequisites
- WAMP Server installed and running (green icon)
- PHP 8.3+ (included with WAMP)
- Composer installed
- Node.js 18+ installed

### Step-by-Step Setup

1. **Start WAMP Server**
   - Ensure WAMP icon is green
   - If not green, check Apache and MySQL services

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   # Copy environment file
   copy .env.example .env
   
   # Generate application key
   php artisan key:generate
   ```

4. **Database Setup**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create database named: `task_tracker`
   - Run migrations:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Build Assets**
   ```bash
   npm run build
   ```

6. **Start Server**
   ```bash
   php artisan serve
   ```

## Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@local.test | Admin@1234 |
| **Project Manager** | pm@local.test | Manager@1234 |
| **Developer** | dev@local.test | Dev@1234 |
| **QA** | qa@local.test | QA@1234 |

## Development Commands

```bash
# Start development server with hot reload
npm run dev

# Build assets for production
npm run build

# Clear all caches
php artisan optimize:clear

# Check environment
php artisan env:check

# Run tests
php artisan test
```

## Troubleshooting

### Common Issues

1. **WAMP not green**
   - Check if ports 80 and 3306 are free
   - Restart WAMP services

2. **Database connection error**
   - Ensure MySQL is running in WAMP
   - Check database name is `task_tracker`
   - Verify .env database settings

3. **Assets not loading**
   - Run `npm run build`
   - Clear browser cache

4. **Permission errors**
   - Run as administrator
   - Check file permissions in storage/ and bootstrap/cache/

### Quick Fixes

```bash
# Reset everything
php artisan migrate:fresh --seed
php artisan optimize:clear
npm run build

# Check system status
php artisan env:check
```

## URLs

- **Application**: http://localhost:8000
- **phpMyAdmin**: http://localhost/phpmyadmin
- **WAMP Dashboard**: http://localhost

---

**Need help?** Check the full README.md or TROUBLESHOOT.md files.