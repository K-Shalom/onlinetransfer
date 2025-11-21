<?php
require_once '../models/PlayerModel.php';
require_once '../models/AuditModel.php';
class PlayerController {
    public static function list($params) {
        // Search, sort, filter, paginate
        return PlayerModel::getPlayers($params);
    }
    public static function batchDelete($ids, $user_id) {
        $result = PlayerModel::deletePlayers($ids);
        AuditModel::log($user_id, 'batch_delete', 'players', null);
        return $result;
    }
}
?>