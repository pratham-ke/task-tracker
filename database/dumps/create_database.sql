-- Task Tracker Database Setup for WAMP
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS `task_tracker` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Grant privileges (if needed)
GRANT ALL PRIVILEGES ON `task_tracker`.* TO 'root'@'localhost';
FLUSH PRIVILEGES;

-- Use the database
USE `task_tracker`;