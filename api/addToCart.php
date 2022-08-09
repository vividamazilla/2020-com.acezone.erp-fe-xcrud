<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once('../framework/framework.php');
ob_start();
ob_end_clean();
$response = array('success' => false);
$body = json_decode(file_get_contents('php://input'), true);
if (isset($body['product']) && isset($body['quantity']) && isset($_SESSION['acz_kMerchant']) && isset($_SESSION['acz_kStore'])) {
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("INSERT INTO acz_kCart VALUES (NULL, NULL, '$body[product]', '$body[quantity]', '$_SESSION[acz_kMerchant]', '$_SESSION[acz_kStore]', NULL, NULL, NULL)");
    $response['success'] = $result;
    $connect->query("UPDATE acz_kProduct SET click = click + quantity WHERE id = $body[product]");
    $connect->query("UPDATE acz_kProduct SET purchase_add = purchase_add + quantity WHERE id = $body[product]");
}
echo json_encode($response);
