<?php
$response = array("success" => false);
session_start();
include_once('../framework/framework_config.php');
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
if (isset($_SESSION['acz_kUser'])) {
    $result = $connect->query("SELECT * FROM acz_kUser WHERE id = '$_SESSION[acz_kUser]'");
    if ($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        $response["success"] = true;
        $response["data"] = $row;
        $result->close();
    }
}
if (isset($_SESSION['acz_kMerchant']) && $_SESSION['acz_kMerchant'] !== true) {
    $result = $connect->query("SELECT * FROM acz_kMerchant WHERE id = '$_SESSION[acz_kMerchant]'");
    if ($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        $response["success"] = true;
        $response["MerchantData"] = $row;
        $result->close();
    }
} else {
    $response["MerchantData"] = false;
}
if (isset($_SESSION['acz_kStore']) && $_SESSION['acz_kStore'] !== true) {
    $result = $connect->query("SELECT * FROM acz_kMerchantStore WHERE id = '$_SESSION[acz_kStore]'");
    if ($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        $response["success"] = true;
        $response["StoreData"] = $row;
        $result->close();
    }
} else {
    $response["StoreData"] = false;
}
echo (json_encode($response));
