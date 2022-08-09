<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'engine.php';
ob_start();
ob_end_clean();
$targetTable = 'acz_kMerchantStore';
$response = array("success" => false);
$filters = array();
if (isset($_SESSION['acz_kMerchant'])) {
    $filters['merchant'] = $_SESSION['acz_kMerchant'];
}
$result = DBEngine::getJSON($targetTable, $filters, array());
if ($result && count($result) > 0) {
    foreach ($result as &$store) {
        $result2 = DBEngine::getJSON('acz_kUser', array('id' => $store['sales_follow_up']), array());
        if ($result2 && count($result2) > 0) {
            $store['sales_follow_up'] = $result2[0]['name'];
        }

        $result2 = DBEngine::getJSON('acz_kMerchant', array('id' => $store['merchant']), array());
        if ($result2 && count($result2) > 0) {
            $store['merchantid'] = $store['merchant'];
            $store['merchant'] = $result2[0]['name'];
        }

        $result2 = DBEngine::getJSON('acz_lMerchantStoreGrade', array('id' => $store['grade']), array());
        if ($result2 && count($result2) > 0) {
            $store['grade'] = $result2[0]['name'];
        }
    }
}
$response['success'] = true;
$response['data'] = $result == false ? null : $result;
echo json_encode($response);
