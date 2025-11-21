<?php
require_once '../config/connection.php';
// If using Dompdf, require_once '../lib/dompdf/autoload.inc.php';
class AgreementModel {
    public static function uploadAgreement($data, $file) {
        $transfer_id = $data['transfer_id'] ?? null;
        if (!$transfer_id || !$file) return ['success' => false, 'message' => 'Missing data.'];
        $allowed = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!in_array($file['type'], $allowed) || $file['size'] > MAX_UPLOAD_SIZE_BYTES) {
            return ['success' => false, 'message' => 'Invalid file type or size.'];
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('agreement_') . '.' . $ext;
        $target = '../uploads/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['success' => false, 'message' => 'Upload failed.'];
        }
        global $mysqli;
        $stmt = $mysqli->prepare('UPDATE transfers SET agreement_url = ? WHERE transfer_id = ?');
        $stmt->bind_param('si', $target, $transfer_id);
        $stmt->execute();
        $stmt->close();
        return ['success' => true, 'url' => $target];
    }
    public static function generatePDF($data) {
        // Stub: integrate Dompdf for real PDF generation
        // $pdf = new Dompdf();
        // $pdf->loadHtml($data['html']);
        // $pdf->render();
        // $output = $pdf->output();
        // $filename = uniqid('agreement_') . '.pdf';
        // file_put_contents('../uploads/' . $filename, $output);
        // return ['success' => true, 'url' => '../uploads/' . $filename];
        return ['success' => false, 'message' => 'PDF generation not implemented.'];
    }
}
?>