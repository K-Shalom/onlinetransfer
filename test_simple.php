<?php
// 1. Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Test basic PHP
echo "<h2>1️⃣ PHP is working</h2>";

// 3. Test MySQL connection
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die("<h2>❌ MySQL Connection Failed: " . $conn->connect_error . "</h2>");
}
echo "<h2>2️⃣ ✅ Connected to MySQL</h2>";

// 4. Test database
if (!mysqli_select_db($conn, 'optw_db')) {
    die("<h2>❌ Database 'optw_db' not found</h2>");
}
echo "<h2>3️⃣ ✅ Database 'optw_db' exists</h2>";

// 5. Test table
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows == 0) {
    die("<h2>❌ 'users' table not found</h2>");
}
echo "<h2>4️⃣ ✅ 'users' table exists</h2>";

// 6. Test insert
$test_email = 'test_' . time() . '@example.com';
$sql = "INSERT INTO users (name, email, password, role) 
        VALUES ('Test User', '$test_email', 'hashedpass', 'club')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>5️⃣ ✅ Test user created successfully!</h2>";
    echo "<p>Email: $test_email</p>";
} else {
    echo "<h2>❌ Error creating user: " . $conn->error . "</h2>";
}

$conn->close();
?>