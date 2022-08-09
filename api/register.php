<?php
session_start();
$body = json_decode(file_get_contents('php://input'), true);
$response = array("success" => false);
// echo json_encode($response);
// exit;
if (isset($body['identifier']) && isset($body['password']) && isset($body['name']) && isset($body['geo_latitude']) && isset($body['geo_longitude']) && isset($body['merchantgrade']) && isset($body['merchantstoregrade'])) {
    include_once('../framework/framework_config.php');
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $password = sha1($body['password'] . md5($body['password'] . sha1($body['password'])));
    $result = $connect->query("INSERT INTO acz_kMerchant VALUES (NULL, NULL, '$body[name]', $_SESSION[acz_kUser], $_SESSION[acz_kUser], '$body[profile]', '$body[merchantgrade]', 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $merchant = $insert_id;
    $result2 = $connect->query("INSERT INTO acz_kMerchantStore VALUES (NULL, NULL, '$body[name2]', '$body[information]', '$body[address_line]', '$body[address_city]', '$body[address_region]', NULL, NULL, '$body[address_tel]', $merchant, '$body[merchantstoregrade]', $_SESSION[acz_kUser], $body[geo_latitude], $body[geo_longitude], 'AUTONAVI', NULL, 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $store = $insert_id;
    $result3 = $connect->query("INSERT INTO acz_kUser VALUES (NULL, NULL, '$body[identifier]', '$password', 'MERCHANT', $merchant, '$body[name]', NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $user = $insert_id;

    $response["success"] = $result && $result2 && $result3;
}
echo json_encode($response);
