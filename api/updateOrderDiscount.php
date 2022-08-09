<?php
session_start();
$body = json_decode(file_get_contents('php://input'), true);
$response = false;
if (isset($_REQUEST['id']) && isset($_REQUEST['discount'])) {
    include_once('../framework/framework_config.php');
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kPurchase WHERE total >= $_REQUEST[discount] AND id='$_REQUEST[id]'");
    if ($result && $result->num_rows > 0) {
        $result = $connect->query("UPDATE acz_kPurchase SET discount=$_REQUEST[discount], grand_total=total-$_REQUEST[discount] WHERE id='$_REQUEST[id]'");
        $response = $result;
    }
}
echo json_encode($response);
