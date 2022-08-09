<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once('../framework/framework.php');
ob_start();
ob_end_clean();
$store = NULL;
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$body = json_decode(file_get_contents('php://input'), true);

$cart = array();
$cart_total = array();
$result = $connect->query("SELECT * FROM acz_kCart LEFT JOIN acz_kProduct ON acz_kCart.product = acz_kProduct.id WHERE store = '$_SESSION[acz_kStore]'");
if ($result && $result->num_rows != 0) {
    while ($row = $result->fetch_assoc()) {
        if (!isset($cart[$row['store']])) {
            $cart[$row['store']] = array();
            $cart_total[$row['store']] = 0;
        }
        $result2 = $connect->query("SELECT price FROM acz_kProductPriceOverride WHERE product = $row[product] AND merchant_grade = '$_SESSION[acz_kMerchantGrade]'");
        if ($result2 && $result2->num_rows != 0) {
            $row2 = $result2->fetch_assoc();
            if ($row['price'] > $row2['price']) {
                $row['price'] = $row2['price'];
            }
        }
        $cart[$row['store']][] = $row;
        $cart_total[$row['store']] += $row['price'] * $row['quantity'];
    }
}

foreach ($cart as $store => $items) {
    $discount = 0;
    if (isset($body['discount']) && $body['discount'] > 0) {
        $discount = $body['discount'];
    }
    $result = $connect->query("INSERT INTO acz_kPurchase VALUES (NULL, NULL, $_SESSION[acz_kMerchant], $cart_total[$store], $discount, $cart_total[$store] - $discount, 1, $store, NULL, 1, NULL, NULL, NULL)");
    $purchase_id = mysqli_insert_id($connect);
    foreach ($items as $key => $item) {
        $result = $connect->query("SELECT * FROM acz_kProduct WHERE id = $item[product] AND active = 1 AND purged IS NULL");
        if ($result && $result->num_rows != 0) {
            $row = $result->fetch_assoc();
            $result2 = $connect->query("SELECT price FROM acz_kProductPriceOverride WHERE product = $item[product] AND merchant_grade = '$_SESSION[acz_kMerchantGrade]'");
            if ($result2 && $result2->num_rows != 0) {
                $row2 = $result2->fetch_assoc();
                $row['price'] = $row2['price'];
            }
            $result3 = $connect->query("INSERT INTO acz_kPurchaseProduct VALUES (NULL, NULL, $purchase_id, '$row[name]', '$row[information]', '$row[photo]', $row[product_type], '$row[sku]', $row[weight], '$row[weight_class]', $row[volumn], '$row[volumn_class]', $row[price], $item[quantity], $_SESSION[acz_kMerchant], $store, NULL, NULL, NULL)");
        }
    }
}

$result = $connect->query("DELETE FROM acz_kCart WHERE merchant = '$_SESSION[acz_kMerchant]'");
echo "true";
exit;
