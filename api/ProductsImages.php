<?php
header('Content-type: text/html; charset=utf-8');
require 'engine.php';
$body = json_decode(file_get_contents('php://input'), true);
$response = array("success" => false);
if (isset($body['id'])) {
    $orgPhoto =  DBEngine::getJSON('acz_kProduct', array('id' => $body['id']), array('photo'));
    include_once('../framework/framework_config.php');
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $connect->query("UPDATE acz_kProduct SET details = details + 1 WHERE id = $body[id]");
    $connect->query("UPDATE acz_kProduct SET click = click + 1 WHERE id = $body[id]");
    $extraPhoto = DBEngine::getJSON('acz_kProductPhoto', array('product' => $body['id']), array('photo'));
    if (is_array($extraPhoto) &&  count($extraPhoto) > 0) {
        $response['success'] = true;

        $response['data'] = array();
        $response['data'][] =  $orgPhoto[0]['photo'];
        foreach ($extraPhoto as $key => $value) {
            $response['data'][] = $value['photo'];
        }
    }
}
echo json_encode($response);
