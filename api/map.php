<?php
include_once('../framework/framework.php');
if (isset($_SESSION['acz_kMerchant'])) {
    exit;
} else if (isset($_SESSION['acz_kStaff'])) {
} else if (isset($_SESSION['acz_kDriver'])) {
    exit;
} else if (isset($_SESSION['acz_kSales'])) {
}
$framework = Xcrud::get_instance();
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$result = $connect->query("SELECT acz_kMerchant.id AS merchant_id, acz_kMerchant.name AS merchant_name, acz_kMerchantStore.id AS store_id, acz_kMerchantStore.name AS store_name, acz_kMerchantStore.geo_latitude AS geo_latitude, acz_kMerchantStore.geo_longitude AS geo_longitude, acz_kMerchantStore.geo_system AS geo_system FROM acz_kMerchantStore LEFT JOIN acz_kMerchant ON acz_kMerchantStore.merchant = acz_kMerchant.id" . (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) ? '' : (isset($_SESSION['acz_kSales']) ? (' WHERE acz_kMerchantStore.sales_follow_up = ' . $_SESSION['acz_kUser']) : (isset($_SESSION['acz_kDriver']) ? ' LIMIT 0' : (' WHERE acz_kMerchantStore.merchant = ' . $_SESSION['acz_kMerchant'])))));
$stores = array();
if ($result && $result->num_rows != 0) {
    while ($row = $result->fetch_assoc()) {
        $stores[] = $row;
    }
    $result->close();
}
?>
<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <style>
        * {
            -webkit-user-select: none;
        }
    </style>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <script src="/framework/plugins/jquery.min.js"></script>
    <script src="/framework/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="/framework/plugins/jcrop/jquery.Jcrop.min.js"></script>
    <!-- <script src="/framework/plugins/timepicker/jquery-ui-timepicker-addon.js"></script> -->
    <!-- <script src="/editors/tinymce/tinymce.min.js"></script> -->
    <!-- <script src="//maps.google.com/maps/api/js?sensor=false&language=zh-HK"></script> -->
    <!-- <script src="/framework/plugins/framework.js"></script> -->
    <!-- <script src="/framework/languages/datepicker/jquery.ui.datepicker-zh-HK.js"></script> -->
    <!-- <script src="/assets/js/vendor~app~dashboard_analytics~dashboard_ecommerce~demo_add_product~demo_calendar~demo_datatable~dem~699a60a5.js"></script> -->
    <!-- <script src="/assets/js/vendor~app~demo_form_wizard.js"></script> -->
    <!-- <script src="/assets/js/app.js"></script> -->
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <!-- 加载地图JSAPI脚本 -->
    <script src="https://webapi.amap.com/maps?v=1.4.15&key=ff492a1ae8af43a961a0fb082ede6548"></script>
</head>

<body>
    <div class="progress" style="position: absolute;z-index: 999;width:100vw;">
        <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <div id="container" style="height: 100vh;width:100vw;"></div>
    <script>
        var map = new AMap.Map('container', {
            resizeEnable: true, //是否监控地图容器尺寸变化
            zoom: 5.5, //初始化地图层级
            center: [110.941289, 30.232564] //初始化地图中心点
        });
        var stores = <?php print(json_encode($stores)) ?>;

        <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) { ?>
            var newStore = new AMap.Marker({
                position: new AMap.LngLat(110, 30),
                title: "新建商店"
            });
            newStore.setLabel({
                content: "<div class='info'>新建商店</div>", //设置文本标注内容
                offset: new AMap.Pixel(0, -30),
                direction: 'center' //设置文本标注方位
            })

            map.on('click', function(e) {
                newStore.setPosition(e.lnglat);
                newStore.on('click', function() {
                    flutter.postMessage(`\{\"new\"\:\"new\"\,\"long\"\:${e.lnglat.getLng()}\,\"lat\"\:${e.lnglat.getLat()}\}`);
                });
                map.add(newStore);
            });

        <?php } ?>
        AddMarker = (store, geolocation) => {
            markers[store.store_id] = new AMap.Marker({
                position: geolocation,
                title: store.store_name
            });
            markers[store.store_id].setLabel({
                offset: new AMap.Pixel(-80, -30), //设置文本标注偏移量
                content: `<div class='info'>${store.merchant_name}${store.store_name}</div>`, //设置文本标注内容
                direction: 'right' //设置文本标注方位
            });
            markers[store.store_id].on('click', function() {
                flutter.postMessage(`\{\"merchant\"\: ${store.merchant_id}\,\"store\"\: ${store.store_id}\}`);
            });
            map.add(markers[store.store_id]);
            $('div.progress-bar').css('width', `${100*Object.keys(markers).length/stores.length}%`);
            $('div.progress-bar').html(`Loading ${Object.keys(markers).length} / ${stores.length}`);
            if (Object.keys(markers).length == stores.length) {
                $('div.progress').remove();
            }
        }
        $(function() {
            markers = {};
            jQuery.each(stores, function(i, store) {
                var geolocation = new AMap.LngLat(parseFloat(store.geo_longitude), parseFloat(store.geo_latitude));
                if (store.geo_system == "GOOGLE") {
                    jQuery.getJSON(`https://restapi.amap.com/v3/assistant/coordinate/convert?key=ff492a1ae8af43a961a0fb082ede6548&coordsys=gps&locations=${store.geo_longitude},${store.geo_latitude}`).then(
                        function(data, textStatus, jqXHR) {
                            AddMarker(store, new AMap.LngLat(data.locations.split(',')[0], data.locations.split(',')[1]));
                        });
                } else if (store.geo_system == "BAIDU") {
                    jQuery.getJSON(`https://restapi.amap.com/v3/assistant/coordinate/convert?key=ff492a1ae8af43a961a0fb082ede6548&coordsys=baidu&locations=${store.geo_longitude},${store.geo_latitude}`).then(
                        function(data, textStatus, jqXHR) {
                            AddMarker(store, new AMap.LngLat(data.locations.split(',')[0], data.locations.split(',')[1]));
                        });
                } else {
                    AddMarker(store, new AMap.LngLat(parseFloat(store.geo_longitude), parseFloat(store.geo_latitude)));
                }
            });
        });
    </script>
    <style>
        #iframe {
            width: 100%;
            height: 100%;
        }
    </style>
    <script>
        function modal(href) {
            jQuery('#dialog').dialog({
                width: "95%",
                show: {
                    effect: 'slide',
                    complete: function() {
                        console.log('animation complete');
                    }
                },
                open: function(event, ui) {
                    jQuery('#iframe').attr('src', href + '&modal=1');
                    jQuery('#iframe').style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';

                }
            });
        }

        function resize(iframe) {
            iframe.style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';
        }
    </script>
</body>

</html>
<!-- <script>
        <?php foreach ($stores as $key => $store) {
            $geolocation = "$store[geo_longitude], $store[geo_latitude]";

            // if ($store['geo_system'] == "GOOGLE") {
            //     $headerArray = array("Content-type:application/json;", "Accept:application/json");
            //     $ch = curl_init();
            //     curl_setopt($ch, CURLOPT_URL, "https://restapi.amap.com/v3/assistant/coordinate/convert?key=ff492a1ae8af43a961a0fb082ede6548&coordsys=gps&locations=$store[geo_longitude],$store[geo_latitude]");
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
            //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
            //     $google = curl_exec($ch);
            //     curl_close($ch);
            //     $google = json_decode($google, true);

            //     $geolocation = $google['locations'];
            // }

            // if ($store['geo_system'] == "BAIDU") {
            //     $headerArray = array("Content-type:application/json;", "Accept:application/json");
            //     $ch = curl_init();
            //     curl_setopt($ch, CURLOPT_URL, "https://restapi.amap.com/v3/assistant/coordinate/convert?key=ff492a1ae8af43a961a0fb082ede6548&coordsys=baidu&locations=$store[geo_longitude],$store[geo_latitude]");
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
            //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
            //     $baidu = curl_exec($ch);
            //     curl_close($ch);
            //     $baidu = json_decode($baidu, true);

            //     $geolocation = $baidu['locations'];
            // }
        ?>
            var marker<?php print $store['store_id']; ?> = new AMap.Marker({
                // position: new AMap.LngLat(<?php print $store['geo_longitude']; ?>, <?php print $store['geo_latitude']; ?>),
                position: new AMap.LngLat(<?php print $geolocation; ?>),
                title: '<?php print $store['store_name']; ?>'
            });
            marker<?php print $store['store_id']; ?>.setLabel({
                offset: new AMap.Pixel(-80, -30), //设置文本标注偏移量
                content: "<div class='info'><?php print $store['merchant_name'] . $store['store_name']; ?></div>", //设置文本标注内容
                direction: 'right' //设置文本标注方位
            });
            marker<?php print $store['store_id']; ?>.on('click', function() {
                // window.location.href = './AczkUserRole_Dispose_Change?merchant=<?php print $store['merchant_id']; ?>&store=<?php print $store['store_id']; ?>';
                // alert('./AczkUserRole_Dispose_Change?merchant=<?php print $store['merchant_id']; ?>&store=<?php print $store['store_id']; ?>');
                flutter.postMessage(`\{\"merchant\"\: <?php print $store['merchant_id'] ?>\,\"store\"\: <?php print $store['store_id'] ?>\}`);
            });
            map.add(marker<?php print $store['store_id']; ?>);
        <?php } ?>
    </script> -->