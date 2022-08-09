<?php
session_start();
$body = json_decode(file_get_contents('php://input'), true);
$response = array("success" => false);
if (isset($body['user_name']) && isset($body['password'])) {
    include_once('../framework/framework_config.php');
    $username = $body['user_name'];
    $password = sha1($body['password'] . md5($body['password'] . sha1($body['password']))); // echo $password;exit;
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kUser WHERE identifier = '$username'");
    if ($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        if ($row->password == $password) {
            $response["success"] = true;
            $response["identity"] = $row->identity;
            $response["name"] = $row->name;
            $_SESSION['acz_kUser'] = $row->id;
            if ($row->identity == 'ADMIN') {
                $_SESSION['acz_kAdmin'] = true;
            } else if ($row->identity == 'MERCHANT') {
                $_SESSION['acz_kMerchant'] = $row->merchant;
                $result = $connect->query("SELECT * FROM acz_kMerchant WHERE id = '$_SESSION[acz_kMerchant]'");
                if ($result && $result->num_rows != 0) {
                    $row = $result->fetch_object();
                    $_SESSION['acz_kMerchantGrade'] = $row->grade;
                }
            } else if ($row->identity == 'STAFF') {
                $_SESSION['acz_kStaff'] = $row->id;
            } else if ($row->identity == 'DRIVER') {
                $_SESSION['acz_kDriver'] = $row->id;
            } else if ($row->identity == 'SALES') {
                $_SESSION['acz_kSales'] = $row->id;
            }
        } else {
            $_SESSION['password_invalud'] = true;
        }
        $result->close();
    }
}
echo(json_encode($response));
