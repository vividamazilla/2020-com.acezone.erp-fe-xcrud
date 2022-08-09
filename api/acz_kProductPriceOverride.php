<?php
header('Content-type: text/html; charset=utf-8');
$targetTable = 'acz_kProductPriceOverride';
require 'engine.php';
$body = json_decode(file_get_contents('php://input'), true);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['acz_kUser'])) {
    switch ($_REQUEST['target']) {
        case 'READ':
            $filters = array();
            if (isset($body['filter']) && is_array($body['filter'])) {
                $filters = $body['filter'];
            }
            if (isset($_SESSION['acz_kMerchantGrade'])) {
                $filters['merchant_grade'] = $_SESSION['acz_kMerchantGrade'];
            }
            $columns = array();
            if (isset($body['columns']) && is_array($body['columns'])) {
                $columns = $body['columns'];
            }
            echo json_encode(DBEngine::getJSON($targetTable, $filters, $columns));
            break;

        default:
            echo json_encode(array("message" => "target is required", "success" => false));
            break;
    }
}
