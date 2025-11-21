<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

require_once 'config/connection.php';

echo "<h2>Database Setup</h2>";

// Check if database exists
$result = $mysqli->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'optw_db'");
if ($result->num_rows == 0) {
    echo "<p>Creating database 'optw_db'...</p>";
    if ($mysqli->query("CREATE DATABASE IF NOT EXISTS optw_db")) {
        echo "<p>Database created successfully.</p>";
        $mysqli->select_db('optw_db');
    } else {
        die("<p>Error creating database: " . $mysqli->error . "</p>");
    }
} else {
    echo "<p>Database 'optw_db' exists.</p>";
    $mysqli->select_db('optw_db');
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'club') NOT NULL,
    is_verified BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($mysqli->query($sql)) {
    echo "<p>Table 'users' created or already exists.</p>";
} else {
    echo "<p>Error creating users table: " . $mysqli->error . "</p>";
}

// Create settings table
$sql = "CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($mysqli->query($sql)) {
    echo "<p>Table 'settings' created or already exists.</p>";
} else {
    echo "<p>Error creating settings table: " . $mysqli->error . "</p>";
}

// Create audit_logs table
$sql = "CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    table_name VARCHAR(50) NOT NULL,
    record_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($mysqli->query($sql)) {
    echo "<p>Table 'audit_logs' created or already exists.</p>";
} else {
    echo "<p>Error creating audit_logs table: " . $mysqli->error . "</p>";
}

echo "<h3>Database setup completed. <a href='./'>Go to application</a></h3>";
?>
