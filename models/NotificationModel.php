<?php
require_once '../config/connection.php';
class NotificationModel {
    public static function pushNotification($data, $user_id) {
        global $mysqli;
        $stmt = $mysqli->prepare('INSERT INTO notifications (user_id, message, type, is_read, sent_at) VALUES (?, ?, ?, 0, NOW())');
        $stmt->bind_param('iss', $user_id, $data['message'], $data['type']);
        $stmt->execute();
        $notif_id = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'notif_id' => $notif_id];
    }
    public static function fetchNotifications($user_id) {
        global $mysqli;
        $stmt = $mysqli->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY sent_at DESC LIMIT 50');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
        $stmt->close();
        return ['notifications' => $notifications];
    }
    public static function markAsRead($notif_id, $user_id) {
        global $mysqli;
        $stmt = $mysqli->prepare('UPDATE notifications SET is_read = 1 WHERE notif_id = ? AND user_id = ?');
        $stmt->bind_param('ii', $notif_id, $user_id);
        $res = $stmt->execute();
        $stmt->close();
        return ['success' => $res];
    }
}
?>