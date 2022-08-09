<?php
header('Content-type: text/html; charset=utf-8');
$targetTable = 'acz_kCart';
require 'engine.php';
$body = json_decode(file_get_contents('php://input'), true);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$response = array('success' => false);
if (isset($_SESSION['acz_kMerchant']) && isset($_SESSION['acz_kStore'])) {
    switch ($_REQUEST['target']) {
        case 'READ':
            $filters = array();
            if (isset($body['filter']) && is_array($body['filter'])) {
                $filters = $body['filter'];
            }
            $filters['merchant'] = $_SESSION['acz_kMerchant'];
            $filters['store'] = $_SESSION['acz_kStore'];
            $columns = array();
            if (isset($body['columns']) && is_array($body['columns'])) {
                $columns = $body['columns'];
            }
            $result = DBEngine::getJSON($targetTable, $filters, $columns);
            $response['success'] = true;
            $response['data'] = $result == false ? null : $result;
            break;
        default:
            echo json_encode(array("message" => "target is required", "success" => false));
            break;
    }
}
echo json_encode($response);
