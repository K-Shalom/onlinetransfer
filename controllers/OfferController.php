<?php
require_once '../models/OfferModel.php';
require_once '../models/AuditModel.php';
class OfferController {
    public static function list($params) {
        return OfferModel::getOffers($params);
    }
    public static function create($data, $user_id) {
        $result = OfferModel::createOffer($data);
        AuditModel::log($user_id, 'create_offer', 'offers', $result['offer_id'] ?? null);
        return $result;
    }
    public static function update($data, $user_id) {
        $result = OfferModel::updateOffer($data);
        AuditModel::log($user_id, 'update_offer', 'offers', $data['offer_id'] ?? null);
        return $result;
    }
}
?>