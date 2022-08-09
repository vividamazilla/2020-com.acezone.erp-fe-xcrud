<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include_once('framework/framework.php');
    ob_start();
    include('header.php');
    ob_end_clean();
    if (!isset($_REQUEST['identifier']) || !isset($_REQUEST['password'])) {
       print 'false';
       exit;
    }
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kUser WHERE identifier = '$_REQUEST[identifier]'");
    if($result && $result->num_rows != 0) {
        print "用戶 $_REQUEST[identifier] 已存在於系統中<script> function goBack() { window.location.href = 'AczkMerchant_Form_Add'; } setTimeout(function(){ goBack(); }, 2000); </script>";exit;
    }

    $password = sha1($_REQUEST['password'].md5($_REQUEST['password'].sha1($_REQUEST['password'])));
    $result = $connect->query("INSERT INTO acz_kMerchant VALUES (NULL, NULL, '$_REQUEST[name]', $_REQUEST[sales_referrer], $_REQUEST[sales_follow_up], '$_REQUEST[profile]', 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $merchant = $insert_id;
    $result2 = $connect->query("INSERT INTO acz_kMerchantStore VALUES (NULL, NULL, '$_REQUEST[name2]', '$_REQUEST[information]', '$_REQUEST[address_line]', '$_REQUEST[address_city]', '$_REQUEST[address_region]', NULL, NULL, '$_REQUEST[address_tel]', $merchant, 1, $_REQUEST[sales_follow_up], $_REQUEST[geo_latitude], $_REQUEST[geo_longitude], 'GOOGLE', NULL, 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $store = $insert_id;
    $result3 = $connect->query("INSERT INTO acz_kUser VALUES (NULL, NULL, '$_REQUEST[identifier]', '$password', 'MERCHANT', $merchant, '$_REQUEST[name]', NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL)");
    $insert_id = mysqli_insert_id($connect);
    $user = $insert_id;
    print $user;
    header("Location: AczkUser");
    exit;
?>
