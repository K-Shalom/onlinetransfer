<?php
require_once '../config/connection.php';
require_once '../models/UserModel.php';
require_once '../config/constants.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController {
    public static function register($data) {
        try {
            // Enable error logging
            error_log('Registration attempt with data: ' . print_r($data, true));
            
            // Validate and sanitize input
            $name = htmlspecialchars(trim($data['name'] ?? ''));
            $email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $password = $data['password'] ?? '';
            $role = in_array($data['role'] ?? '', ['admin','club']) ? $data['role'] : 'club';
            
            error_log("Validating input - Name: '$name', Email: '$email', Password length: " . strlen($password));
            
            if (!$name || !$email || strlen($password) < 6) {
                $error = sprintf('Validation failed - Name: %s, Email valid: %s, Password length: %d', 
                    $name ? 'valid' : 'empty', 
                    $email ? 'valid' : 'invalid',
                    strlen($password)
                );
                error_log($error);
                return ['success' => false, 'message' => 'Invalid input. Please check your details.'];
            }
            
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+' . EMAIL_VERIFICATION_EXPIRY_HOURS . ' hours'));
            
            $result = UserModel::createUser($name, $email, $hashed, $role, $token, $expiry);
            error_log('UserModel::createUser result: ' . print_r($result, true));
            
            if ($result === 'exists') {
                error_log('Registration failed: Email already exists');
                return ['success' => false, 'message' => 'Email already registered.'];
            }
            
            if ($result) {
                error_log('User created successfully, getting user data');
                // Get the newly created user
                $user = UserModel::getUserByEmail($email);
                error_log('Retrieved user data: ' . print_r($user, true));
                
                if ($user) {
                    try {
                        require_once '../models/AuditModel.php';
                        $auditResult = AuditModel::log($user['user_id'], 'register', 'users', $user['user_id']);
                        error_log('Audit log result: ' . ($auditResult ? 'success' : 'failed'));
                    } catch (Exception $e) {
                        error_log('Error in audit log: ' . $e->getMessage());
                        // Continue even if audit log fails
                    }
                }
                
                // For testing purposes, we'll include the verification URL in the response
                $verifyUrl = SITE_URL . "/views/verify.php?token=" . urlencode($token);
                
                // In a production environment, you would send an email here
                error_log("Verification URL for $email: $verifyUrl");
                
                return [
                    'success' => true, 
                    'message' => 'Registration successful. Please check your email to verify your account.',
                    'verification_url' => $verifyUrl // For testing only
                ];
            }
            
            error_log('Registration failed - User creation returned false');
            return [
                'success' => false, 
                'message' => 'Registration failed. Please try again.'
            ];
            
        } catch (Exception $e) {
            error_log('Exception in registration: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            return [
                'success' => false, 
                'message' => 'Registration error: ' . $e->getMessage()
            ];
        }
    }

    public static function verifyEmail($token) {
        global $mysqli;
        
        try {
            error_log('Verification attempt for token: ' . $token);
            
            // First check the settings table (old method)
            $stmt = $mysqli->prepare("SELECT name, value FROM settings WHERE name LIKE 'verify_%' AND value = ?");
            $stmt->bind_param('s', $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Old method - get email from settings
                $row = $result->fetch_assoc();
                $email = substr($row['name'], 7); // after 'verify_'
                
                // Get expiry
                $expStmt = $mysqli->prepare("SELECT value FROM settings WHERE name = ?");
                $expName = 'expiry_' . $email;
                $expStmt->bind_param('s', $expName);
                $expStmt->execute();
                $expRes = $expStmt->get_result();
                $expiry = $expRes->fetch_assoc()['value'] ?? '';
                $expStmt->close();
                
                if ($expiry && strtotime($expiry) < time()) {
                    error_log('Verification failed: Token expired');
                    return ['success' => false, 'message' => 'Verification link has expired.'];
                }
                
                // Update user as verified
                $update = $mysqli->prepare('UPDATE users SET is_verified = 1 WHERE email = ?');
                $update->bind_param('s', $email);
                $update->execute();
                
                // Clean up old tokens
                $delStmt = $mysqli->prepare('DELETE FROM settings WHERE name = ? OR name = ?');
                $delStmt->bind_param('ss', $row['name'], $expName);
                $delStmt->execute();
                $delStmt->close();
                
                error_log('Email verified successfully for email (legacy): ' . $email);
                return ['success' => true, 'message' => 'Email verified successfully!'];
            }
            
            // New method - check users table directly
            $stmt = $mysqli->prepare('SELECT user_id, email, verification_expiry FROM users WHERE verification_token = ?');
            if (!$stmt) {
                throw new Exception('Database error: ' . $mysqli->error);
            }
            
            $stmt->bind_param('s', $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                error_log('Verification failed: Invalid token');
                return ['success' => false, 'message' => 'Invalid verification token.'];
            }
            
            $user = $result->fetch_assoc();
            
            // Check if token is expired
            if (strtotime($user['verification_expiry']) < time()) {
                error_log('Verification failed: Token expired');
                return ['success' => false, 'message' => 'Verification link has expired.'];
            }
            
            // Update user as verified
            $update = $mysqli->prepare('UPDATE users SET is_verified = 1, verification_token = NULL, verification_expiry = NULL WHERE user_id = ?');
            $update->bind_param('i', $user['user_id']);
            
            if (!$update->execute()) {
                throw new Exception('Failed to verify email. Please try again.');
            }
            
            error_log('Email verified successfully for user ID: ' . $user['user_id']);
            return ['success' => true, 'message' => 'Email verified successfully!'];
            
        } catch (Exception $e) {
            error_log('Verification error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public static function login($email, $password) {
        try {
            error_log('Login attempt for email: ' . $email);
            
            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                error_log('Invalid email format: ' . $email);
                return ['success' => false, 'message' => 'Please enter a valid email address.'];
            }
            
            // Get user from database
            $user = UserModel::getUserByEmail($email);
            
            if (!$user) {
                error_log('No user found with email: ' . $email);
                return ['success' => false, 'message' => 'Invalid email or password.'];
            }
            
            error_log('User found. User data: ' . print_r([
                'user_id' => $user['user_id'],
                'is_verified' => $user['is_verified'] ?? 'not set',
                'has_password' => !empty($user['password'])
            ], true));
            
            // Check if email is verified
            if (!isset($user['is_verified']) || !$user['is_verified']) {
                error_log('Login failed: Email not verified for user: ' . $user['user_id']);
                return [
                    'success' => false, 
                    'message' => 'Please verify your email before logging in. Check your email for the verification link.'
                ];
            }
            
            // Verify password
            if (!password_verify($password, $user['password'])) {
                error_log('Login failed: Invalid password for user: ' . $user['user_id']);
                return ['success' => false, 'message' => 'Invalid email or password.'];
            }
            
            // Start session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            
            // Log the login
            require_once '../models/AuditModel.php';
            AuditModel::log($user['user_id'], 'login', 'users', $user['user_id']);
            
            error_log('Login successful for user: ' . $user['user_id']);
            
            return [
                'success' => true, 
                'message' => 'Login successful.', 
                'role' => $user['role'],
                'user' => [
                    'id' => $user['user_id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ]
            ];
            
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            return [
                'success' => false, 
                'message' => 'An error occurred during login. Please try again.'
            ];
        }
    }

    public static function logout() {
            require_once '../models/AuditModel.php';
            $user_id = $_SESSION['user_id'] ?? null;
            AuditModel::log($user_id, 'logout', 'users', $user_id);
        // Destroy session
        // Return JSON response
    }

    public static function checkSession() {
        // Check session timeout
        // Return JSON response
    }
}
?>