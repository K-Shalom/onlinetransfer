<?php
require_once '../models/AgreementModel.php';
require_once '../models/AuditModel.php';
class AgreementController {
    public static function upload($data, $file, $user_id) {
        $result = AgreementModel::uploadAgreement($data, $file);
        AuditModel::log($user_id, 'upload_agreement', 'transfers', $data['transfer_id'] ?? null);
        return $result;
    }
    public static function generatePDF($data, $user_id) {
        $result = AgreementModel::generatePDF($data);
        AuditModel::log($user_id, 'generate_agreement_pdf', 'transfers', $data['transfer_id'] ?? null);
        return $result;
    }
}
?>