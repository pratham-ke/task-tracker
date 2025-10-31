<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class EnvChecker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'env:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check environment configuration for WAMP setup';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Task Tracker Environment Checker');
        $this->info('=====================================');

        // Check PHP version
        $phpVersion = PHP_VERSION;
        $this->info("✅ PHP Version: {$phpVersion}");
        
        if (version_compare($phpVersion, '8.3.0', '<')) {
            $this->warn('⚠️  PHP 8.3+ recommended for Laravel 11');
        }

        // Check required extensions
        $requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath'];
        $this->info("\n📦 Checking PHP Extensions:");
        
        foreach ($requiredExtensions as $extension) {
            if (extension_loaded($extension)) {
                $this->info("  ✅ {$extension}");
            } else {
                $this->error("  ❌ {$extension} - MISSING");
            }
        }

        // Check environment variables
        $this->info("\n🔧 Environment Configuration:");
        $this->info("  APP_NAME: " . config('app.name'));
        $this->info("  APP_ENV: " . config('app.env'));
        $this->info("  APP_DEBUG: " . (config('app.debug') ? 'true' : 'false'));
        $this->info("  APP_URL: " . config('app.url'));

        // Check database configuration
        $this->info("\n🗄️  Database Configuration:");
        $this->info("  Connection: " . config('database.default'));
        $this->info("  Host: " . config('database.connections.mysql.host'));
        $this->info("  Port: " . config('database.connections.mysql.port'));
        $this->info("  Database: " . config('database.connections.mysql.database'));
        $this->info("  Username: " . config('database.connections.mysql.username'));

        // Test database connection
        $this->info("\n🔌 Testing Database Connection:");
        try {
            DB::connection()->getPdo();
            $this->info("  ✅ Database connection successful");
            
            // Check if tables exist
            $tables = DB::select('SHOW TABLES');
            $tableCount = count($tables);
            $this->info("  📊 Tables found: {$tableCount}");
            
            if ($tableCount === 0) {
                $this->warn("  ⚠️  No tables found. Run 'php artisan migrate --seed'");
            }
            
        } catch (\Exception $e) {
            $this->error("  ❌ Database connection failed: " . $e->getMessage());
            $this->info("\n🔧 Troubleshooting Steps:");
            $this->info("  1. Ensure WAMP/XAMPP MySQL service is running");
            $this->info("  2. Check database credentials in .env file");
            $this->info("  3. Create database: CREATE DATABASE task_tracker;");
            $this->info("  4. Verify MySQL port (default: 3306)");
        }

        // Check storage permissions
        $this->info("\n📁 Storage Permissions:");
        $storagePath = storage_path();
        if (is_writable($storagePath)) {
            $this->info("  ✅ Storage directory is writable");
        } else {
            $this->error("  ❌ Storage directory is not writable");
            $this->info("  Fix: chmod -R 775 storage/ (Linux/Mac) or check folder permissions (Windows)");
        }

        // Check cache directory
        $cachePath = storage_path('framework/cache');
        if (is_dir($cachePath) && is_writable($cachePath)) {
            $this->info("  ✅ Cache directory is writable");
        } else {
            $this->warn("  ⚠️  Cache directory issues - run 'php artisan optimize:clear'");
        }

        // Check if key is generated
        if (config('app.key')) {
            $this->info("\n🔑 Application key is set");
        } else {
            $this->error("\n❌ Application key not set - run 'php artisan key:generate'");
        }

        // Final recommendations
        $this->info("\n🚀 Quick Setup Commands:");
        $this->info("  php artisan key:generate");
        $this->info("  php artisan migrate --seed");
        $this->info("  npm install && npm run build");
        $this->info("  php artisan serve");

        $this->info("\n✨ Environment check complete!");
        
        return 0;
    }
}