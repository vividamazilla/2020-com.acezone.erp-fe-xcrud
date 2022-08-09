<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once('framework/framework.php');
ob_start();
include('header.php');
ob_end_clean();
if (!isset($_REQUEST['merchant']) || !isset($_REQUEST['store'])) {
    unset($_SESSION['acz_kMerchant']);
    header("Location: AczkProduct");
    exit;
}
if (isset($_SESSION['acz_kMerchant'])) {
    exit;
} else if (isset($_SESSION['acz_kStaff'])) {
} else if (isset($_SESSION['acz_kDriver'])) {
    exit;
} else if (isset($_SESSION['acz_kSales'])) {
}
$store = NULL;
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$result = $connect->query("SELECT * FROM acz_kMerchantStore WHERE merchant = $_REQUEST[merchant] AND id = $_REQUEST[store]" . (isset($_SESSION['acz_kSales']) ? (" AND sales_follow_up = $_SESSION[acz_kSales]") : ''));
// print "SELECT * FROM acz_kMerchantStore WHERE merchant = $_REQUEST[merchant] AND id = $_REQUEST[store]" . (isset($_SESSION['acz_kSales']) ? (" AND sales_follow_up = $_SESSION[acz_kSales]") : '');
if ($result && $result->num_rows != 0) {
    $row = $result->fetch_object();
    $_SESSION['acz_kMerchant'] = $row->merchant;
    $_SESSION['acz_kStore'] = $row->id;
    $result2 = $connect->query("SELECT * FROM acz_kMerchant WHERE id = $_REQUEST[merchant]" . (isset($_SESSION['acz_kSales']) ? (" AND sales_follow_up = $_SESSION[acz_kSales]") : ''));
    if ($result2 && $result2->num_rows != 0) {
        $row2 = $result2->fetch_object();
        $_SESSION['acz_kMerchantGrade'] = $row2->grade;
    }
    header("Location: AczkProduct");
}
exit;
