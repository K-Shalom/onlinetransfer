<?php
require_once '../models/ClubModel.php';
require_once '../models/AuditModel.php';
class ClubController {
    public static function list($params) {
        return ClubModel::getClubs($params);
    }
    public static function batchDelete($ids, $user_id) {
        $result = ClubModel::deleteClubs($ids);
        AuditModel::log($user_id, 'batch_delete', 'clubs', null);
        return $result;
    }
}
?>