<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
ob_start();
ob_end_clean();
include_once('../framework/framework_config.php');
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$body = json_decode(file_get_contents('php://input'), true);
$response = array("success" => false);
if (!isset($body['merchant']) || !isset($body['store'])) {
    // unset($_SESSION['acz_kMerchant']);
    if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) {
        unset($_SESSION['acz_kMerchant']);
    }
    unset($_SESSION['acz_kStore']);
    unset($_SESSION['acz_kMerchantGrade']);
    $response["success"] = true;
    echo json_encode($response);
    exit;
}
if (isset($_SESSION['acz_kMerchant'])) {
} else if (isset($_SESSION['acz_kStaff'])) {
} else if (isset($_SESSION['acz_kDriver'])) {
    echo json_encode($response);
    exit;
} else if (isset($_SESSION['acz_kSales'])) {
}
$store = NULL;
$result = $connect->query("SELECT * FROM acz_kMerchantStore WHERE merchant = $body[merchant] AND id = $body[store]" . (isset($_SESSION['acz_kSales']) ? (" AND sales_follow_up = $_SESSION[acz_kSales]") : ''));
if ($result && $result->num_rows != 0) {
    $row = $result->fetch_object();
    $_SESSION['acz_kMerchant'] = $row->merchant;
    $_SESSION['acz_kStore'] = $row->id;
    $result2 = $connect->query("SELECT * FROM acz_kMerchant WHERE id = $body[merchant]" . (isset($_SESSION['acz_kSales']) ? (" AND sales_follow_up = $_SESSION[acz_kSales]") : ''));
    if ($result2 && $result2->num_rows != 0) {
        $row2 = $result2->fetch_object();
        $_SESSION['acz_kMerchantGrade'] = $row2->grade;
    }
    $response["success"] = true;
}
echo json_encode($response);
exit;
