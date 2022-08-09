<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include_once('framework/framework.php');
    ob_start();
    include('header.php');
    ob_end_clean();
    if (!isset($_REQUEST['product']) || !isset($_REQUEST['quantity'])) {
       print 'false';
       exit;
    }
    $store = NULL;
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kMerchantStore WHERE merchant = '$_SESSION[acz_kMerchant]'");
    if($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        $store = $row->id;
    }
    $result = $connect->query("INSERT INTO acz_kCart VALUES (NULL, NULL, $_REQUEST[product], $_REQUEST[quantity], $_SESSION[acz_kMerchant], $store, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    print $insert_id;
    exit;
?>
