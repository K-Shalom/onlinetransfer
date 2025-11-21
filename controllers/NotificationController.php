<?php
require_once '../models/NotificationModel.php';
require_once '../models/AuditModel.php';
class NotificationController {
    public static function push($data, $user_id) {
        $result = NotificationModel::pushNotification($data, $user_id);
        AuditModel::log($user_id, 'push_notification', 'notifications', $result['notif_id'] ?? null);
        return $result;
    }
    public static function fetch($user_id) {
        return NotificationModel::fetchNotifications($user_id);
    }
    public static function markAsRead($notif_id, $user_id) {
        return NotificationModel::markAsRead($notif_id, $user_id);
    }
}
?>