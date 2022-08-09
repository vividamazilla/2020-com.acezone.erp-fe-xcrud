<?php
session_start();
$body = json_decode(file_get_contents('php://input'), true);
$response = array("success" => false);
if (isset($body['identifier'])) {
    include_once('../framework/framework_config.php');
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kUser WHERE identifier = '$body[identifier]'");
    $response['success'] = true;
    $response['exist'] = ($result && $result->num_rows != 0);
}
echo json_encode($response);
