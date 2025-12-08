# Task Tracker CMS — Laravel 12 

A complete Role-Based Task Management System with Projects, Tasks, Time Tracking, Calendar, Reports, and Team Management — fully optimized for Windows + WAMP development.

---

## ✅ Features

- Role-based access (Admin, PM, Developer, QA)
- Project & team management
- Task workflow (Backlog → In-Progress → Review → Done)
- Full time tracking (start/stop timers)
- Calendar with FullCalendar
- Reports & analytics (Chart.js)
- Livewire 3 + TailwindCSS
- File uploads, comments, attachments
- Real-time updates
- WAMP auto-setup script (1-click)

---

## ✅ 📦 Installation (NEW DEVELOPER — 1 CLICK)

### ✅ Prerequisites

- Windows 10/11  
- WAMP Server installed (Apache + MySQL running)  
- PHP 8.3+  
- Composer  
- Node.js 18+  

---

### ✅ STEP 1 — Clone

```bash
git clone https://github.com/pratham-ke/task-tracker.git
cd task-tracker
````

---

### ✅ STEP 2 — Run the auto setup

Just double-click:

✅ **setup-wamp.bat**

This script will automatically:

* ✅ Install Composer dependencies
* ✅ Install NPM dependencies
* ✅ Create .env
* ✅ Generate APP_KEY
* ✅ Create MySQL database
* ✅ Run full migrations
* ✅ Run all seeders
* ✅ Build frontend assets
* ✅ Optimize Laravel
* ✅ Start the server

---

### ✅ STEP 3 — Open the site

```
http://127.0.0.1:8000
```

---

## ✅ Default Login Accounts

| Role            | Email            | Password     |
| --------------- | -----------------| ------------ |
| Admin           | admin@local.test | Admin@1234   |
| Project Manager | pm@local.test    | Manager@1234 |
| Developer       | dev@local.test   | Dev@1234     |
| QA              | qa@local.test    | QA@1234      |

---

## ✅ Project Structure

```
task-tracker/
├── app/
│   ├── Http/Controllers/
│   ├── Livewire/
│   ├── Models/
│   └── Policies/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
└── DOCUMENTATION/
```

---

## ✅ Core Modules

### 📁 Project Management

* Assign team
* Color-coded projects
* Status tracking

### ✅ Task Management

* Priority
* Attachments
* Comments
* Developer assignment

### ⏱ Time Tracking

* Real-time timer
* Manual logs
* Weekly/monthly summaries

### 📅 Calendar

* Due dates
* Project milestones
* Interactive modals

### 📈 Reports

* Task analytics
* Time logs
* Team performance

---

## ✅ Development Commands

```bash
# Clear all caches
php artisan optimize:clear

# Fresh database migration with seeders
php artisan migrate:fresh --seed

# Run development server
npm run dev

# Build for production
npm run build

# Start Laravel server
php artisan serve

# Dump autoload after adding new classes
composer dump-autoload
```

---

## ✅ Troubleshooting

### ✅ WAMP MySQL not connecting?

* Make sure WAMP icon is Green
* Verify MySQL root password 
* Port must be **3306**

### ✅ Composer memory error?

```bash
php -d memory_limit=-1 composer.phar install
```

---

## ✅ 🤝 Contributing

We welcome contributions! Please feel free to submit a Pull Request.
For major changes, please open an issue first to discuss what you would like to change.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

⭐ **Star this repository if you find it helpful!**
