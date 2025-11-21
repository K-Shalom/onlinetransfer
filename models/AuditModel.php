<?php
require_once '../config/connection.php';
class AuditModel {
    public static function log($user_id, $action, $target_table, $target_id = null) {
        global $mysqli;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $stmt = $mysqli->prepare('INSERT INTO audit_logs (user_id, action, target_table, target_id, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ississ', $user_id, $action, $target_table, $target_id, $ip, $ua);
        $stmt->execute();
        $stmt->close();
    }
}
?>