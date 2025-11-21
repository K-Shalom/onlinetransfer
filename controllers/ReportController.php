<?php
require_once '../models/ReportModel.php';
class ReportController {
    public static function exportCSV($params) {
        return ReportModel::exportCSV($params);
    }
    public static function analytics($params) {
        return ReportModel::getAnalytics($params);
    }
}
?>