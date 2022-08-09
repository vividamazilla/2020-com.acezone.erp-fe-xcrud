<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once('../framework/framework.php');
ob_start();
ob_end_clean();
$targetTable = 'acz_kCart';
$response = false;
$body = json_decode(file_get_contents('php://input'), true);
if (isset($body['newQty']) && isset($body['id'])) {
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = false;
    $result1 = $connect->query("SELECT * FROM $targetTable WHERE id=$body[id]");
    if ($result1 && $result1->num_rows == 1) {
        $change =   $body['newQty'] - $result1->fetch_assoc()['quantity'];
        var_dump($change);
        if ($change > 0) {
            $connect->query("UPDATE acz_kCart LEFT JOIN acz_kProduct ON acz_kProduct.id = product SET purchase_add = purchase_add + $change WHERE acz_kCart.id = $body[id]");
            $connect->query("UPDATE acz_kCart LEFT JOIN acz_kProduct ON acz_kProduct.id = product SET click = click + $change WHERE acz_kCart.id = $body[id]");
        } else {
            $change = -$change;
            $connect->query("UPDATE acz_kCart LEFT JOIN acz_kProduct ON acz_kProduct.id = product SET purchase_remove = purchase_remove + $change WHERE acz_kCart.id = $body[id]");
        }
    }
    if ($body['newQty'] == 0) {
        $result = $connect->query("DELETE FROM $targetTable WHERE id=$body[id]");
    } else {
        // $response = "UPDATE $targetTable SET quantity=$body[newQty] WHERE id=$body[id]";
        $result = $connect->query("UPDATE $targetTable SET quantity=$body[newQty] WHERE id=$body[id]");
    }
    $response = $result;
}
echo json_encode($response);
