<?php
require_once '../config/cors.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verified Successfully - Online Transfer</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
        }
        .container {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        .success-icon {
            color: #4CAF50;
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }
        h1 {
            color: #2c3e50;
            margin: 0 0 1rem 0;
            font-size: 1.8rem;
        }
        p {
            color: #666;
            margin: 0 0 2rem 0;
            font-size: 1.1rem;
        }
        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background-color: #45a049;
            text-decoration: none;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #4CAF50;
            padding: 1rem;
            margin: 1.5rem 0;
            text-align: left;
            border-radius: 0 4px 4px 0;
        }
        @media (max-width: 480px) {
            .container {
                padding: 1.5rem;
            }
            h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Email Verified Successfully!</h1>
        <p>Your email has been successfully verified. You can now log in to your account.</p>
        
        <div class="info-box">
            <strong>Next Steps:</strong>
            <ul style="margin: 0.5rem 0 0 1.2rem; padding-left: 0.5rem;">
                <li>Return to the login page</li>
                <li>Enter your email and password</li>
                <li>Click "Login" to access your account</li>
            </ul>
        </div>
        
        <a href="/login" class="btn">Go to Login Page</a>
    </div>
</body>
</html>
