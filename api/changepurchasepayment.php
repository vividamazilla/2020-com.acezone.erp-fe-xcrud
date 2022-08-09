<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once('../framework/framework.php');
require_once 'engine.php';
ob_start();
ob_end_clean();
$targetTable = 'acz_kPurchase';
$response = false;
$body = json_decode(file_get_contents('php://input'), true);
if (isset($body['newStatus']) && isset($body['id'])) {
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = false;
    $result = DBEngine::getJSON("acz_lPaymentStatus", array("id"=>$body['newStatus']), array());
    if (!$result) {
        $result=$connect->query("UPDATE acz_kPurchase SET payment_status=$body[newStatus] WHERE id=$body[id]");
    }
    $response = $result;
}
echo json_encode($response);
