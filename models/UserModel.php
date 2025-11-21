<?php
require_once '../config/connection.php';

class UserModel {
    public static function createUser($name, $email, $password, $role, $token, $expiry) {
        global $mysqli;
        
        try {
            error_log("Starting user creation for email: $email");
            
            // Check if email exists
            $stmt = $mysqli->prepare('SELECT user_id FROM users WHERE email = ?');
            if (!$stmt) {
                error_log("Prepare failed for email check: " . $mysqli->error);
                return false;
            }
            
            $stmt->bind_param('s', $email);
            if (!$stmt->execute()) {
                error_log("Email check query failed: " . $stmt->error);
                $stmt->close();
                return false;
            }
            
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                error_log("Email already exists: $email");
                $stmt->close();
                return 'exists';
            }
            $stmt->close();
            
            // Start transaction
            $mysqli->begin_transaction();
            
            try {
                // Insert user with verification token
                $stmt = $mysqli->prepare('INSERT INTO users (name, email, password, role, is_verified, verification_token, verification_expiry) VALUES (?, ?, ?, ?, 0, ?, ?)');
                if (!$stmt) {
                    throw new Exception("Prepare failed for user insert: " . $mysqli->error);
                }
                
                $stmt->bind_param('ssssss', $name, $email, $password, $role, $token, $expiry);
                if (!$stmt->execute()) {
                    throw new Exception("User insert failed: " . $stmt->error);
                }
                $userId = $mysqli->insert_id;
                $stmt->close();
                
                error_log("User created with verification token: " . substr($token, 0, 10) . "...");
                
                error_log("User inserted with ID: $userId");
                
                // Store token and expiry in settings table
                $verifyName = 'verify_' . $email;
                $expiryName = 'expiry_' . $email;
                
                // First, delete any existing tokens for this email
                $delStmt = $mysqli->prepare('DELETE FROM settings WHERE name IN (?, ?)');
                $delStmt->bind_param('ss', $verifyName, $expiryName);
                if (!$delStmt->execute()) {
                    throw new Exception("Failed to clean old tokens: " . $delStmt->error);
                }
                $delStmt->close();
                
                // Insert new token and expiry
                $setStmt = $mysqli->prepare('INSERT INTO settings (name, value) VALUES (?, ?), (?, ?)');
                if (!$setStmt) {
                    throw new Exception("Prepare failed for settings insert: " . $mysqli->error);
                }
                
                $setStmt->bind_param('ssss', $verifyName, $token, $expiryName, $expiry);
                if (!$setStmt->execute()) {
                    throw new Exception("Settings insert failed: " . $setStmt->error);
                }
                $setStmt->close();
                
                // Commit transaction
                $mysqli->commit();
                error_log("User $email registered successfully");
                return true;
                
            } catch (Exception $e) {
                $mysqli->rollback();
                error_log("Error in user creation transaction: " . $e->getMessage());
                return false;
            }
            
        } catch (Exception $e) {
            error_log("Unexpected error in createUser: " . $e->getMessage());
            return false;
        }
    }

    public static function getUserByEmail($email) {
        global $mysqli;
        $stmt = $mysqli->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function verifyUser($token) {
        global $mysqli;
        // For demo, assume token is stored in settings table with name 'verify_' . email
        $stmt = $mysqli->prepare("SELECT name, value FROM settings WHERE name LIKE 'verify_%'");
        $stmt->execute();
        $res = $stmt->get_result();
        $found = false;
        $email = '';
        $expiry = '';
        while ($row = $res->fetch_assoc()) {
            if ($row['value'] === $token) {
                $found = true;
                $email = substr($row['name'], 7); // after 'verify_'
                // Get expiry
                $expStmt = $mysqli->prepare("SELECT value FROM settings WHERE name = ?");
                $expName = 'expiry_' . $email;
                $expStmt->bind_param('s', $expName);
                $expStmt->execute();
                $expRes = $expStmt->get_result();
                $expiry = $expRes->fetch_assoc()['value'] ?? '';
                $expStmt->close();
                break;
            }
        }
        $stmt->close();
        if (!$found) return 'notfound';
        if ($expiry && strtotime($expiry) < time()) return 'expired';
        // Activate user
        $userStmt = $mysqli->prepare('UPDATE users SET is_verified = 1 WHERE email = ?');
        $userStmt->bind_param('s', $email);
        $ok = $userStmt->execute();
        $userStmt->close();
        // Remove token and expiry from settings
        $delStmt = $mysqli->prepare('DELETE FROM settings WHERE name = ? OR name = ?');
        $verifyName = 'verify_' . $email;
        $expiryName = 'expiry_' . $email;
        $delStmt->bind_param('ss', $verifyName, $expiryName);
        $delStmt->execute();
        $delStmt->close();
        return $ok;
    }

    // Add more user-related DB methods as needed
}
?>