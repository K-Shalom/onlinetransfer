<?php
// Setup script for OPTW database initialization
require_once 'config/constants.php';

echo "<h2>OPTW Database Setup</h2>";

// Create database if it doesn't exist
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "<p>Database created successfully or already exists.</p>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db(DB_NAME);

// Read and execute the schema file
$sql = file_get_contents('config/optw_schema.sql');
if ($sql === false) {
    die("Error reading schema file");
}

// Execute multi query
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Prepare next result set
    } while ($conn->next_result());
    
    if ($conn->error) {
        die("<p>Error executing SQL: " . $conn->error . "</p>");
    }
    
    echo "<p>Database tables created successfully.</p>";
} else {
    die("<p>Error creating tables: " . $conn->error . "</p>");
}

// Create initial admin user
$admin_email = 'admin@optw.com';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$admin_name = 'System Administrator';

// Check if admin already exists
$result = $conn->query("SELECT user_id FROM users WHERE email = '$admin_email'");
if ($result->num_rows === 0) {
    // Create admin user
    $sql = "INSERT INTO users (name, email, password, role, is_verified) 
            VALUES (?, ?, ?, 'admin', 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $admin_name, $admin_email, $admin_password);
    
    if ($stmt->execute()) {
        $admin_id = $stmt->insert_id;
        echo "<p>Admin user created successfully.</p>";
        echo "<p>Email: $admin_email</p>";
        echo "<p>Password: admin123</p>";
        echo "<p style='color: red;'>IMPORTANT: Change this password after first login!</p>";
        
        // Create a default club for admin (optional)
        $club_name = "Admin Club";
        $sql = "INSERT INTO clubs (user_id, club_name, status) VALUES (?, ?, 'active')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $admin_id, $club_name);
        $stmt->execute();
    } else {
        echo "<p>Error creating admin user: " . $stmt->error . "</p>";
    }
} else {
    echo "<p>Admin user already exists.</p>";
}

$conn->close();

echo "<h3>Setup completed!</h3>";
echo "<p>You can now access the application at: <a href='http://localhost/onlinetransfer/client'>http://localhost/onlinetransfer/client</a></p>";
?>
