# Task Tracker CMS - Production Ready WAMP Application

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A comprehensive Role-Based Task Management System built with Laravel 11, featuring project management, task tracking, time logging, and team collaboration tools. Optimized for WAMP (Windows Apache MySQL PHP) environments.

## 📋 Table of Contents
- [Quick Start](#-quick-start-commands)
- [WAMP Features](#-wamp-specific-features)
- [System Architecture](#-system-architecture)
- [Core Features](#-core-features)
- [Installation](#-installation)
- [Usage](#-usage)
- [Testing](#-testing-suite)
- [Contributing](#-contributing)
- [License](#-license)

## 🚀 Quick Start Commands

```bash
# 1. Clone the repository
git clone https://github.com/pratham-ke/task-tracker.git
cd task-tracker

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
copy .env.example .env
php artisan key:generate

# 4. Setup database (ensure WAMP MySQL is running)
# Create database 'task_tracker' in phpMyAdmin first
php artisan migrate:fresh --seed

# 5. Build assets
npm run build

# 6. Start server
php artisan serve
```

**Access**: `http://localhost:8000`  
**Admin Login**: `admin@local.test` / `Admin@1234`

## 🎯 WAMP Specific Features

### Optimized for Windows Development
- **WAMP Ready** - Pre-configured for WAMP Server
- **MySQL Integration** - Seamless phpMyAdmin compatibility
- **Windows Paths** - Proper file handling for Windows
- **Environment Checker** - Built-in WAMP validation tool

### Database Setup for WAMP
1. Start WAMP Server (green icon)
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Create database: `task_tracker`
4. Run: `php artisan migrate:fresh --seed`

## 🏗️ System Architecture

### Core Technologies
- **Laravel 11** with PHP 8.3
- **MySQL 8.0** (WAMP compatible)
- **TailwindCSS** + **Alpine.js** + **Livewire 3**
- **Spatie Laravel Permission** for RBAC
- **Chart.js** for analytics
- **FullCalendar** for calendar views

### Role-Based Access Control
| Role | Email | Password | Permissions |
|------|-------|----------|-------------|
| **Admin** | admin@local.test | Admin@1234 | Full system access |
| **Project Manager** | pm@local.test | Manager@1234 | Project & team management |
| **Developer** | dev@local.test | Dev@1234 | Task execution & time tracking |
| **QA** | qa@local.test | QA@1234 | Quality assurance & testing |

## 📊 Core Features

### 🎛️ Dashboard
- Real-time project analytics with Chart.js
- Task status distribution (Doughnut charts)
- Personal task assignments
- Recent activity feed
- Quick action buttons

### 📁 Project Management
- **CRUD Operations** with role-based restrictions
- **Team Assignment** with user management
- **Progress Tracking** with visual indicators
- **Color Coding** for easy identification
- **Status Management** (Active, Completed, On Hold, Cancelled)

### ✅ Task Management
- **Priority Levels**: Low, Medium, Major, Critical
- **Status Workflow**: Backlog → In Progress → Review → Done
- **Time Estimation** and actual time tracking
- **Comments System** with user mentions
- **File Attachments** with secure upload
- **Due Date Management** with overdue alerts

### ⏱️ Time Tracking
- **Start/Stop Timers** with real-time updates
- **Manual Time Entry** for flexible logging
- **Project-wise Reports** with export options
- **Weekly/Monthly Summaries**
- **Performance Analytics**

### 👥 Team Management
- **User Profiles** with role assignments
- **Performance Metrics** and task completion rates
- **Project Assignments** with access control
- **Activity Tracking** and engagement metrics

### 📅 Calendar Integration
- **FullCalendar.js** with interactive events
- **Task Deadlines** visualization
- **Project Milestones** tracking
- **Color-coded Events** by priority/project
- **Modal Details** with quick actions

### 📈 Reports & Analytics
- **Task Analytics** with status/priority distribution
- **Project Reports** with completion metrics
- **Time Reports** with detailed breakdowns
- **PDF Export** functionality
- **Team Performance** dashboards

## 🔧 Technical Implementation

### Database Schema
```sql
-- Core Tables
users (id, name, email, password, avatar, phone, bio, is_active)
projects (id, name, description, start_date, end_date, status, color, created_by)
tasks (id, title, description, priority, status, estimated_time, actual_time, due_date, project_id, assigned_to, created_by)
time_logs (id, task_id, user_id, start_time, end_time, duration, description, is_running)

-- Relationship Tables
project_user (project_id, user_id)
task_comments (id, task_id, user_id, comment)
task_attachments (id, task_id, uploaded_by, filename, file_path, file_type, file_size)

-- Permission Tables (Spatie)
roles, permissions, model_has_roles, model_has_permissions, role_has_permissions
```

### Controller Architecture
- **Repository Pattern** for data access
- **Service Classes** for business logic
- **Form Requests** for validation
- **Policies** for authorization
- **API Resources** for JSON responses

### Frontend Stack
- **Blade Templates** with component architecture
- **TailwindCSS** for utility-first styling
- **Alpine.js** for lightweight interactivity
- **Livewire 3** for real-time updates
- **Chart.js** for data visualization
- **FullCalendar** for calendar functionality

## 🧪 Testing Suite

### Automated Tests
```bash
# Run all tests
php artisan test

# Run specific test categories
php artisan test --filter=AuthenticationTest
php artisan test --filter=ProjectManagementTest
```

### Test Coverage
- **Authentication Flow** - Login, logout, role-based access
- **Project Management** - CRUD operations, permissions
- **Task Management** - Creation, updates, assignments
- **Role Restrictions** - Access control validation
- **Database Integrity** - Relationship constraints

### Manual QA Checklist
- [ ] Login with all user roles
- [ ] Create/edit/delete projects (role-based)
- [ ] Task CRUD operations
- [ ] Time tracking start/stop
- [ ] Calendar event display
- [ ] Report generation and export
- [ ] Mobile responsiveness
- [ ] Cross-browser compatibility

## 🛠️ WAMP Environment Tools

### Built-in Environment Checker
```bash
php artisan env:check
```
Validates:
- PHP version and extensions
- Database connectivity
- File permissions
- WAMP service status
- Configuration settings

### Troubleshooting Commands
```bash
# Clear all caches
php artisan optimize:clear

# Refresh autoloader
composer dump-autoload

# Reset database
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status
```

## 📁 Project Structure

```
task-tracker/
├── app/
│   ├── Console/Commands/        # Custom Artisan commands
│   ├── Http/Controllers/        # Application controllers
│   ├── Livewire/               # Livewire components
│   ├── Models/                 # Eloquent models
│   └── Policies/               # Authorization policies
├── database/
│   ├── factories/              # Model factories for testing
│   ├── migrations/             # Database migrations
│   ├── seeders/               # Database seeders
│   └── dumps/                 # SQL dumps for WAMP
├── resources/
│   ├── views/                 # Blade templates
│   │   ├── layouts/           # Layout templates
│   │   ├── projects/          # Project views
│   │   ├── tasks/             # Task views
│   │   ├── team/              # Team management views
│   │   ├── calendar/          # Calendar views
│   │   ├── reports/           # Report views
│   │   └── livewire/          # Livewire component views
│   ├── css/                   # Stylesheets
│   └── js/                    # JavaScript files
├── DOCUMENTATION/             # Setup and troubleshooting guides
│   ├── SETUP.md              # Detailed setup instructions
│   └── TROUBLESHOOT.md       # Common issues and solutions
└── tests/                    # PHPUnit tests
    ├── Feature/              # Feature tests
    └── Unit/                 # Unit tests
```

## 🔒 Security Features

### Authentication & Authorization
- **Laravel Breeze** for secure authentication
- **Spatie Permission** for role-based access control
- **Policy-based Authorization** for fine-grained permissions
- **CSRF Protection** on all forms
- **XSS Protection** with proper output escaping

### Data Security
- **SQL Injection Prevention** with Eloquent ORM
- **Mass Assignment Protection** with fillable arrays
- **Secure File Uploads** with validation and storage
- **Password Hashing** with bcrypt
- **Session Security** with proper configuration

## 📱 Responsive Design

### Mobile-First Approach
- **Breakpoints**: sm (640px), md (768px), lg (1024px), xl (1280px)
- **Collapsible Sidebar** with hamburger menu
- **Touch-Friendly Interface** with proper tap targets
- **Adaptive Layouts** for different screen sizes
- **Optimized Performance** for mobile devices

### Accessibility Features
- **Keyboard Navigation** support
- **Screen Reader** compatibility
- **High Contrast** color schemes
- **Focus Indicators** for interactive elements
- **Semantic HTML** structure

## 🚀 Production Deployment

### Environment Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-production-host
DB_DATABASE=task_tracker_prod
DB_USERNAME=your-username
DB_PASSWORD=your-secure-password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-email-password
```

### Optimization Commands
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build
```

## 📞 Support & Documentation

### Documentation Files
- **SETUP.md** - Comprehensive setup guide
- **TROUBLESHOOT.md** - Common issues and solutions
- **API Documentation** - Endpoint reference
- **Database Schema** - Complete table structure

## 💻 Installation

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js 18.x or higher
- MySQL 8.0 or higher
- WAMP Server (for Windows development)

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/pratham-ke/task-tracker.git
   cd task-tracker
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   - Start WAMP Server
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Create database: `task_tracker`
   - Run migrations:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start the application**
   ```bash
   php artisan serve
   ```

## 🎮 Usage

### Default User Accounts
After seeding, you can login with these accounts:

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin | admin@local.test | Admin@1234 | Full system access |
| Project Manager | pm@local.test | Manager@1234 | Project & team management |
| Developer | dev@local.test | Dev@1234 | Task execution & time tracking |
| QA | qa@local.test | QA@1234 | Quality assurance & testing |

### Getting Help
1. Check `storage/logs/laravel.log` for errors
2. Run `php artisan env:check` for environment validation
3. Review troubleshooting guide in `DOCUMENTATION/TROUBLESHOOT.md`
4. Check WAMP service status

## 🔄 Version Information

**Current Version**: 1.0.0  
**Laravel Version**: 11.x  
**PHP Version**: 8.3+  
**MySQL Version**: 8.0+  
**Node Version**: 18.x+

### Recent Updates
- ✅ Fixed middleware() undefined error
- ✅ Added WAMP-specific configuration
- ✅ Implemented Livewire real-time updates
- ✅ Added comprehensive test suite
- ✅ Created environment checker tool
- ✅ Optimized for Windows development

## 🤝 Contributing

We welcome contributions! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework for the robust foundation
- TailwindCSS for the utility-first CSS framework
- Livewire for seamless real-time interactions
- Spatie for the excellent Laravel Permission package
- All contributors who help improve this project

## 📞 Support

If you encounter any issues or have questions:

1. Check the [Issues](https://github.com/pratham-ke/task-tracker/issues) page
2. Review the troubleshooting documentation
3. Create a new issue with detailed information

---

**🎯 Ready for Production | 🔧 WAMP Optimized | 🧪 Fully Tested | 📱 Mobile Responsive**

**Built with ❤️ using Laravel 11, TailwindCSS, Livewire, and modern web technologies.**

⭐ **Star this repository if you find it helpful!**