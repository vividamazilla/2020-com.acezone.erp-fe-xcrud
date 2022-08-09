<?php header('Content-type: text/html; charset=utf-8');
$body = json_decode(file_get_contents('php://input'), true);
if (isset($body['long']) && isset($body['lat'])) {
    $headerArray = array("Content-type:application/json;", "Accept:application/json");
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://restapi.amap.com/v3/assistant/coordinate/convert?key=ff492a1ae8af43a961a0fb082ede6548&coordsys=gps&locations=$body[long],$body[lat]");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
    $output = curl_exec($ch);
    curl_close($ch);
    $output = json_decode($output, true);
    if (isset($output['locations'])) {
        $output['longitude'] = explode(',',$output['locations'])[0];
        $output['latitude'] = explode(',',$output['locations'])[1];
    }
    echo json_encode($output);
}
