<?php
session_start();
$body = json_decode(file_get_contents('php://input'), true);
$response = false;
if (isset($_REQUEST['id']) && isset($_REQUEST['status'])) {
    include_once('../framework/framework_config.php');
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("UPDATE acz_kPurchase SET deliver_status='$_REQUEST[status]' WHERE id='$_REQUEST[id]'");
    $response = $result;
}
echo json_encode($response);
