<?php
require_once '../config/connection.php';
class PlayerModel {
    public static function getPlayers($params) {
        global $mysqli;
        $search = $params['search'] ?? '';
        $sort = $params['sort'] ?? 'created_at';
        $order = $params['order'] ?? 'DESC';
        $page = max(1, intval($params['page'] ?? 1));
        $limit = max(1, intval($params['limit'] ?? 10));
        $offset = ($page - 1) * $limit;
        $where = '';
        $binds = [];
        if ($search) {
            $where = "WHERE name LIKE ? OR nationality LIKE ? OR position LIKE ?";
            $searchTerm = "%$search%";
            $binds = [$searchTerm, $searchTerm, $searchTerm];
        }
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM players $where ORDER BY $sort $order LIMIT ? OFFSET ?";
        $stmt = $mysqli->prepare($sql);
        if ($where) {
            $stmt->bind_param(str_repeat('s', count($binds)) . 'ii', ...$binds, $limit, $offset);
        } else {
            $stmt->bind_param('ii', $limit, $offset);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $players = [];
        while ($row = $result->fetch_assoc()) {
            $players[] = $row;
        }
        $stmt->close();
        $total = $mysqli->query('SELECT FOUND_ROWS()')->fetch_row()[0];
        return ['players' => $players, 'total' => $total, 'page' => $page, 'limit' => $limit];
    }
    public static function deletePlayers($ids) {
        global $mysqli;
        $in = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        $stmt = $mysqli->prepare("DELETE FROM players WHERE player_id IN ($in)");
        $stmt->bind_param($types, ...$ids);
        $res = $stmt->execute();
        $stmt->close();
        return ['success' => $res, 'deleted' => $stmt->affected_rows];
    }
}
?>