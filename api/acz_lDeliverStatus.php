<?php
header('Content-type: text/html; charset=utf-8');
$targetTable = 'acz_lDeliverStatus';
require 'engine.php';
$body = json_decode(file_get_contents('php://input'), true);
$response = array('success' => false);
switch ($_REQUEST['target']) {
    case 'READ':
        $filters = array();
        if (isset($body['filter']) && is_array($body['filter'])) {
            $filters = $body['filter'];
        }
        $columns = array();
        if (isset($body['columns']) && is_array($body['columns'])) {
            $columns = $body['columns'];
        }
        $result = DBEngine::getJSON($targetTable, $filters, $columns);
        if ($result == false) {
            $response['success'] = false;
        } else {
            $response['success'] = true;
            $response['data'] = $result;
        }
        echo json_encode($response);
        break;

    default:
        echo json_encode(array("message" => "target is required", "success" => false));
        break;
}
