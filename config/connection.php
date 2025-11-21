<?php
// Database connection
require_once 'constants.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    error_log('DB Connection Error: ' . $mysqli->connect_error);
    die('Database connection failed.');
}
?>