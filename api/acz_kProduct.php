<?php
// header('Content-type: text/html; charset=utf-8');
header('Content-Type: application/json; charset=utf-8');
$targetTable = 'acz_kProduct';
require 'engine.php';
$body = json_decode(file_get_contents('php://input'), true);
switch ($_REQUEST['target']) {
    case 'READ':
    case 'CAROUSEL':
    case 'RECOMMEND':
    case 'SALES':
    case 'NEW':
        $filters = array();
        if (isset($body['filter']) && is_array($body['filter'])) {
            $filters = $body['filter'];
        }
        $columns = array();
        if (isset($body['columns']) && is_array($body['columns'])) {
            $columns = $body['columns'];
        }
        $result = DBEngine::getJSON($targetTable, $filters, $columns);
        echo json_encode($result);
        break;

    default:
        echo json_encode(array("message" => "target is required", "success" => false));
        break;
}
