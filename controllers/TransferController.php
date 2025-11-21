<?php
require_once '../models/TransferModel.php';
require_once '../models/AuditModel.php';
class TransferController {
    public static function list($params) {
        return TransferModel::getTransfers($params);
    }
    public static function batchDelete($ids, $user_id) {
        $result = TransferModel::deleteTransfers($ids);
        AuditModel::log($user_id, 'batch_delete', 'transfers', null);
        return $result;
    }
}
?>