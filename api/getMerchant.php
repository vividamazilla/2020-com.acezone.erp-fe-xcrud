<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'engine.php';
ob_start();
ob_end_clean();
$targetTable = 'acz_kMerchant';
$response = array("success" => false);
$filters = array();
if (isset($_SESSION['acz_kMerchant'])) {
    $filters['id'] = $_SESSION['acz_kMerchant'];
}
$result = DBEngine::getJSON($targetTable, $filters, array());
if ($result && count($result) > 0) {
    foreach ($result as &$merchant) {
        $result2 = DBEngine::getJSON('acz_kUser', array('id' => $merchant['sales_referrer']), array());
        if ($result2 && count($result2) > 0) {
            $merchant['sales_referrer'] = $result2[0]['name'];
        }

        $result2 = DBEngine::getJSON('acz_kUser', array('id' => $merchant['sales_follow_up']), array());
        if ($result2 && count($result2) > 0) {
            $merchant['sales_follow_up'] = $result2[0]['name'];
        }

        $result2 = DBEngine::getJSON('acz_lMerchantGrade', array('id' => $merchant['grade']), array());
        if ($result2 && count($result2) > 0) {
            $merchant['grade'] = $result2[0]['name'];
        }
    }
}
$response['success'] = true;
$response['data'] = $result == false ? null : $result;
echo json_encode($response);
