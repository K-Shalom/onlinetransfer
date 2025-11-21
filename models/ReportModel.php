<?php
require_once '../config/connection.php';
class ReportModel {
    public static function exportCSV($params) {
        global $mysqli;
        $table = $params['table'] ?? 'players';
        $sql = "SELECT * FROM $table";
        $result = $mysqli->query($sql);
        $csv = '';
        if ($result) {
            $fields = array_keys($result->fetch_assoc() ?? []);
            $csv .= implode(',', $fields) . "\n";
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()) {
                $csv .= implode(',', array_map('addslashes', $row)) . "\n";
            }
        }
        return ['csv' => $csv];
    }
    public static function getAnalytics($params) {
        global $mysqli;
        $stats = [];
        $stats['player_count'] = $mysqli->query('SELECT COUNT(*) FROM players')->fetch_row()[0];
        $stats['club_count'] = $mysqli->query('SELECT COUNT(*) FROM clubs')->fetch_row()[0];
        $stats['transfer_count'] = $mysqli->query('SELECT COUNT(*) FROM transfers')->fetch_row()[0];
        $stats['total_market_value'] = $mysqli->query('SELECT SUM(market_value) FROM players')->fetch_row()[0];
        return $stats;
    }
}
?>