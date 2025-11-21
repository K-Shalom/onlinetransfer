<?php
require_once '../config/connection.php';
class OfferModel {
    public static function getOffers($params) {
        global $mysqli;
        $transfer_id = $params['transfer_id'] ?? null;
        $sql = 'SELECT * FROM offers';
        $binds = [];
        if ($transfer_id) {
            $sql .= ' WHERE transfer_id = ?';
            $binds[] = $transfer_id;
        }
        $stmt = $mysqli->prepare($sql);
        if ($binds) {
            $stmt->bind_param('i', ...$binds);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $offers = [];
        while ($row = $result->fetch_assoc()) {
            $offers[] = $row;
        }
        $stmt->close();
        return ['offers' => $offers];
    }
    public static function createOffer($data) {
        global $mysqli;
        $stmt = $mysqli->prepare('INSERT INTO offers (transfer_id, buyer_club_id, offered_amount, status) VALUES (?, ?, ?, "pending")');
        $stmt->bind_param('iid', $data['transfer_id'], $data['buyer_club_id'], $data['offered_amount']);
        $stmt->execute();
        $offer_id = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'offer_id' => $offer_id];
    }
    public static function updateOffer($data) {
        global $mysqli;
        $stmt = $mysqli->prepare('UPDATE offers SET status = ? WHERE offer_id = ?');
        $stmt->bind_param('si', $data['status'], $data['offer_id']);
        $res = $stmt->execute();
        $stmt->close();
        return ['success' => $res];
    }
}
?>