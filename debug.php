<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

// Test database connection
require_once 'config/connection.php';
if ($mysqli->connect_error) {
    error_log('Database connection failed: ' . $mysqli->connect_error);
    die('Database connection failed: ' . $mysqli->connect_error);
} else {
    error_log('Database connection successful');
    echo 'Database connection successful!';
}

// Test if users table exists
$result = $mysqli->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    error_log('Users table exists');
    echo '<br>Users table exists!';
} else {
    error_log('Users table does not exist');
    echo '<br>Users table does not exist! Creating it now...';
    // You might want to run your database schema here
}
?>
