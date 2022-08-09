<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'engine.php';
ob_start();
ob_end_clean();
$targetTable = 'acz_kPurchase';
$response = array("success" => false);
$filters = array();
if (isset($_SESSION['acz_kMerchant'])) {
    $filters['merchant'] = $_SESSION['acz_kMerchant'];
}
if (isset($_SESSION['acz_kStore'])) {
    $filters['store'] = $_SESSION['acz_kStore'];
}
$result = DBEngine::getJSON($targetTable, $filters, array());
if ($result && count($result) > 0) {
    foreach ($result as &$purchase) {
        $purchase['search'] = 'AZ' . $purchase['id'] . $purchase['deliver_status'];
        $purchase['products'] = array();
        $result2 = DBEngine::getJSON('acz_kPurchaseProduct', array('purchase' => $purchase['id']), array());
        if ($result2 && count($result2) > 0) {
            $purchase['products'] = $result2;
            foreach ($result2 as $row2) {
                $purchase['search'] .= $row2['name'];
            }
        }
        $result2 = DBEngine::getJSON('acz_lPaymentStatus', array('id' => $purchase['payment_status']), array());
        if ($result2 && count($result2) > 0) {
            $purchase['payment_status'] = $result2[0]['name'];
        }
        $result2 = DBEngine::getJSON('acz_lDeliverStatus', array('id' => $purchase['deliver_status']), array());
        if ($result2 && count($result2) > 0) {
            $purchase['deliver_status'] = $result2[0]['name'];
        }
        $purchase['dbid'] = $purchase['id'];
        $purchase['id'] = 'AZ' . $purchase['id'];
    }
}
$response['success'] = true;
$response['data'] = $result == false ? null : $result;
echo json_encode($response);
