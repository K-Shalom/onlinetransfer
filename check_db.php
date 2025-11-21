<?php
require_once 'config/connection.php';

// Check users table structure
$result = $mysqli->query("SHOW COLUMNS FROM users");
if ($result) {
    echo "Users table columns:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    $result->close();
} else {
    echo "Error checking users table: " . $mysqli->error . "\n";
}

// Check if verification columns exist
$result = $mysqli->query("SHOW COLUMNS FROM users LIKE 'verification_token'");
if ($result->num_rows === 0) {
    echo "\nAdding verification_token column to users table...\n";
    if ($mysqli->query("ALTER TABLE users ADD COLUMN verification_token VARCHAR(255) NULL AFTER role")) {
        echo "Added verification_token column\n";
    } else {
        echo "Error adding verification_token column: " . $mysqli->error . "\n";
    }
}

$result = $mysqli->query("SHOW COLUMNS FROM users LIKE 'verification_expiry'");
if ($result->num_rows === 0) {
    echo "\nAdding verification_expiry column to users table...\n";
    if ($mysqli->query("ALTER TABLE users ADD COLUMN verification_expiry DATETIME NULL AFTER verification_token")) {
        echo "Added verification_expiry column\n";
    } else {
        echo "Error adding verification_expiry column: " . $mysqli->error . "\n";
    }
}

// Check if is_verified column exists
$result = $mysqli->query("SHOW COLUMNS FROM users LIKE 'is_verified'");
if ($result->num_rows === 0) {
    echo "\nAdding is_verified column to users table...\n";
    if ($mysqli->query("ALTER TABLE users ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER verification_expiry")) {
        echo "Added is_verified column\n";
    } else {
        echo "Error adding is_verified column: " . $mysqli->error . "\n";
    }
}

// Show current users table structure
echo "\nCurrent users table structure:\n";
$result = $mysqli->query("SHOW CREATE TABLE users");
if ($result) {
    $row = $result->fetch_assoc();
    echo $row['Create Table'] . "\n";
    $result->close();
}

$mysqli->close();
?>
