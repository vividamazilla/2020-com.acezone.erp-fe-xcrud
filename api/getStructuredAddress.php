<?php header('Content-type: text/html; charset=utf-8');
$body = json_decode(file_get_contents('php://input'), true);
if (isset($body['long']) && isset($body['lat'])) {
    $headerArray = array("Content-type:application/json;", "Accept:application/json");
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://restapi.amap.com/v3/geocode/regeo?output=json&key=ff492a1ae8af43a961a0fb082ede6548&radius=1000&extensions=all&location=$body[long],$body[lat]");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
    $output = curl_exec($ch);
    curl_close($ch);
    $output = json_decode($output, true);
    $data = array();
    $data['longitude'] = $body['long'];
    $data['latitude'] = $body['lat'];
    $data['address'] = $output['regeocode']['formatted_address'];
    $data['province'] = $output['regeocode']['addressComponent']['province'];
    $data['district'] = $output['regeocode']['addressComponent']['district'];
    echo json_encode($data);
}
