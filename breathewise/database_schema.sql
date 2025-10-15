-- BreatheWise Database Schema
-- Complete database setup for BreatheWise air quality monitoring system

-- Create database
CREATE DATABASE IF NOT EXISTS breathewise_db;
USE breathewise_db;

-- Users table for regular users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    email_verified BOOLEAN DEFAULT FALSE,
    avatar TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Admin table for administrators (separate from users for security)
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'admin',
    email_verified BOOLEAN DEFAULT TRUE,
    avatar TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Sensor data table for storing complete sensor readings
CREATE TABLE IF NOT EXISTS sensor_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    temperature FLOAT NOT NULL,
    humidity FLOAT NOT NULL,
    voc INT NOT NULL,
    co2 INT NOT NULL,
    pm25 INT NOT NULL,
    pm10 INT NOT NULL,
    INDEX idx_timestamp (timestamp)
);

-- Notifications table for storing system alerts and notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'urgent') DEFAULT 'info',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
);

-- SMS logs table for tracking SMS alert history
CREATE TABLE IF NOT EXISTS sms_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    status ENUM('sent', 'delivered', 'failed') DEFAULT 'sent',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_phone_number (phone_number),
    INDEX idx_status (status),
    INDEX idx_sent_at (sent_at)
);

-- Password reset table for secure password recovery (email-link approach)
CREATE TABLE IF NOT EXISTS forget_password (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(200) NOT NULL,
    temp_key VARCHAR(200) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_temp_key (temp_key)
);

-- Insert sample data for testing (optional - remove in production)
-- Sample admin account (password: admin123)
INSERT IGNORE INTO admin (first_name, last_name, username, email, password, role) VALUES
('System', 'Administrator', 'admin', 'admin@breathewise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample notifications
INSERT IGNORE INTO notifications (message, type, created_at) VALUES
('System startup completed successfully', 'info', NOW() - INTERVAL 2 HOUR),
('Air quality monitoring active', 'info', NOW() - INTERVAL 1 HOUR),
('CO₂ levels approaching threshold', 'warning', NOW() - INTERVAL 30 MINUTE),
('All sensors functioning normally', 'info', NOW() - INTERVAL 15 MINUTE);

-- Sample SMS logs
INSERT IGNORE INTO sms_logs (message, phone_number, status, sent_at) VALUES
('ALERT: CO₂ levels exceeded 1000 ppm. Please check ventilation.', '+1234567890', 'delivered', NOW() - INTERVAL 2 HOUR),
('WARNING: VOC levels approaching threshold. Monitor air quality.', '+1234567890', 'delivered', NOW() - INTERVAL 1 HOUR),
('INFO: Daily air quality report generated successfully.', '+1234567890', 'delivered', NOW() - INTERVAL 30 MINUTE);

-- Clean up expired OTPs (run this periodically via cron job)
-- DELETE FROM password_reset_otp WHERE expires_at < NOW() OR token_expires < NOW();

-- Add avatar column to existing tables if it doesn't exist
ALTER TABLE users ADD COLUMN IF NOT EXISTS avatar TEXT NULL;
ALTER TABLE admin ADD COLUMN IF NOT EXISTS avatar TEXT NULL;
