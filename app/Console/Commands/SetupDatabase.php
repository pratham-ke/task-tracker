<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;

class SetupDatabase extends Command
{
    protected $signature = 'db:setup';
    protected $description = 'Setup database for WAMP environment';

    public function handle()
    {
        $this->info('🚀 Setting up database for WAMP...');

        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        // Try different common WAMP configurations
        $configurations = [
            ['username' => 'root', 'password' => ''],
            ['username' => 'root', 'password' => 'root'],
            ['username' => 'root', 'password' => 'mysql'],
            ['username' => $username, 'password' => $password],
        ];

        $connected = false;
        $workingConfig = null;

        foreach ($configurations as $config) {
            try {
                $this->info("Trying connection with user: {$config['username']}...");
                
                // Connect to MySQL without specifying database
                $pdo = new PDO("mysql:host={$host};port={$port}", $config['username'], $config['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Create database if it doesn't exist
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->info("✅ Database '{$database}' created successfully");

                $connected = true;
                $workingConfig = $config;
                break;

            } catch (PDOException $e) {
                $this->warn("Failed with {$config['username']}: " . $e->getMessage());
                continue;
            }
        }

        if (!$connected) {
            $this->error("❌ Could not connect with any common WAMP configuration");
            $this->info("\n🔧 Manual Setup Required:");
            $this->info("1. Start WAMP Server and ensure MySQL is running (green icon)");
            $this->info("2. Open phpMyAdmin: http://localhost/phpmyadmin");
            $this->info("3. Create database manually: CREATE DATABASE worksphere;");
            $this->info("4. Update .env file with correct MySQL credentials");
            return 1;
        }

        // Update .env file with working configuration
        if ($workingConfig && ($workingConfig['username'] !== $username || $workingConfig['password'] !== $password)) {
            $this->info("✅ Found working configuration, updating .env file...");
            $this->updateEnvFile($workingConfig);
        }

        // Test Laravel database connection
        try {
            DB::connection()->getPdo();
            $this->info("✅ Laravel database connection verified");
        } catch (\Exception $e) {
            $this->warn("⚠️  Laravel connection test failed, but database was created");
            $this->info("You may need to run: php artisan config:clear");
        }

        return 0;
    }

    private function updateEnvFile($config)
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            $envContent = preg_replace('/^DB_USERNAME=.*$/m', 'DB_USERNAME=' . $config['username'], $envContent);
            $envContent = preg_replace('/^DB_PASSWORD=.*$/m', 'DB_PASSWORD=' . $config['password'], $envContent);
            file_put_contents($envPath, $envContent);
            $this->info("Updated .env with working credentials");
        }
    }
}