# Task Tracker CMS - WAMP Setup Guide

## 🚀 Quick Start for WAMP

### Prerequisites
- **WAMP Server** (Windows Apache MySQL PHP) - Download from [wampserver.com](http://www.wampserver.com/)
- **PHP 8.3+** (included with WAMP)
- **MySQL 8.0+** (included with WAMP)
- **Composer** - Download from [getcomposer.org](https://getcomposer.org/)
- **Node.js & NPM** - Download from [nodejs.org](https://nodejs.org/)

### Step 1: WAMP Server Setup

1. **Install and Start WAMP**
   - Download and install WAMP Server
   - Start WAMP (green icon in system tray)
   - Ensure Apache and MySQL services are running

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click "New" to create a database
   - Database name: `task_tracker`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

### Step 2: Project Setup

1. **Clone/Download Project**
   ```bash
   # If using Git
   git clone <repository-url>
   cd task-tracker
   
   # Or extract downloaded ZIP file
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   ```bash
   # Copy environment file
   copy .env.example .env
   
   # Generate application key
   php artisan key:generate
   ```

4. **Configure Database in .env**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_tracker
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Install Node Dependencies**
   ```bash
   npm install
   ```

6. **Build Assets**
   ```bash
   npm run build
   ```

7. **Run Database Migrations**
   ```bash
   php artisan migrate --seed
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

### Step 3: Access the Application

- **URL**: `http://localhost:8000`
- **Admin Login**: `admin@local.test` / `Admin@1234`

## 🔧 Environment Checker

Run the built-in environment checker to verify your setup:

```bash
php artisan env:check
```

This will verify:
- PHP version and extensions
- Database connectivity
- File permissions
- Configuration settings

## 👥 Default User Accounts

| Role | Email | Password | Description |
|------|-------|----------|-------------|
| Admin | admin@local.test | Admin@1234 | Full system access |
| Project Manager | pm@local.test | Manager@1234 | Project management |
| Developer | dev@local.test | Dev@1234 | Task execution |
| Developer | dev2@local.test | Dev@1234 | Task execution |
| QA | qa@local.test | QA@1234 | Quality assurance |

## 🗂️ Project Structure

```
task-tracker/
├── app/
│   ├── Console/Commands/     # Custom Artisan commands
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── Policies/            # Authorization policies
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/            # Database seeders
│   └── dumps/              # SQL dumps for WAMP
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # Stylesheets
│   └── js/                 # JavaScript files
├── routes/
│   ├── web.php             # Web routes
│   └── api.php             # API routes
├── DOCUMENTATION/          # Setup and troubleshooting guides
└── tests/                  # PHPUnit tests
```

## 🎯 Key Features

### Dashboard
- Project overview with progress indicators
- Task status distribution charts
- Personal task assignments
- Recent activity feed

### Project Management
- Create and manage projects
- Assign team members
- Track progress with visual indicators
- Color-coded project identification

### Task Management
- Full CRUD operations
- Priority levels (Low, Medium, Major, Critical)
- Status tracking (Backlog, In Progress, Review, Done)
- Time estimation and tracking
- Comments and attachments

### Time Tracking
- Start/stop timers for tasks
- Manual time entry
- Comprehensive time reports
- Project-wise time breakdown

### Team Management
- View team members and roles
- Performance metrics
- Project assignments

### Calendar View
- Task deadlines visualization
- Project milestones
- Interactive calendar interface

### Reports & Analytics
- Task and project analytics
- Time tracking reports
- Export functionality (PDF)
- Performance dashboards

## 🔐 Security Features

- Role-based access control (RBAC)
- Policy-based authorization
- CSRF protection
- XSS protection
- SQL injection prevention
- Secure password hashing

## 📱 Responsive Design

- Mobile-first approach
- Tablet and desktop optimized
- Touch-friendly interface
- Collapsible navigation
- Adaptive layouts

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

Available test categories:
- Authentication tests
- Role-based access tests
- Project management tests
- Task management tests
- API endpoint tests

## 🚀 Production Deployment

### Environment Settings
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### Optimization Commands
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Security Checklist
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Configure firewall rules
- [ ] Set up regular backups
- [ ] Update dependencies regularly

## 📞 Support

For issues and questions:
1. Check the troubleshooting guide: `DOCUMENTATION/TROUBLESHOOT.md`
2. Review the application logs: `storage/logs/laravel.log`
3. Run the environment checker: `php artisan env:check`
4. Verify WAMP services are running

---

**Built with ❤️ using Laravel 11, TailwindCSS, and modern web technologies.**