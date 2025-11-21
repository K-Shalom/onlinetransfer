<?php
require_once '../config/cors.php';
$error = $_GET['error'] ?? 'Invalid or expired verification link';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verification Failed</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .error { color: #d32f2f; font-size: 24px; margin: 20px 0; }
        .home-link { 
            display: inline-block; 
            margin-top: 20px; 
            padding: 10px 20px; 
            background-color: #f0f0f0; 
            color: #333; 
            text-decoration: none; 
            border-radius: 4px; 
        }
    </style>
</head>
<body>
    <div class="error">✗ Verification Failed</div>
    <p><?php echo htmlspecialchars($error); ?></p>
    <a href="/" class="home-link">Return to Home</a>
</body>
</html>
