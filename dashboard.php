<?php
    include('header.php');
    include_once('framework/framework.php');
    if (isset($_SESSION['acz_kMerchant'])) {
        exit;
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        exit;
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    $framework = Xcrud::get_instance();
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT acz_kMerchant.id AS merchant_id, acz_kMerchant.name AS merchant_name, acz_kMerchantStore.id AS store_id, acz_kMerchantStore.name AS store_name, acz_kMerchantStore.geo_latitude AS geo_latitude, acz_kMerchantStore.geo_longitude AS geo_longitude FROM acz_kMerchantStore LEFT JOIN acz_kMerchant ON acz_kMerchantStore.merchant = acz_kMerchant.id" . (isset($_SESSION['acz_kSales']) ? (' WHERE acz_kMerchantStore.sales_follow_up = ' . $_SESSION['acz_kSales']) : ''));
    $stores = array();
    if($result && $result->num_rows != 0) {
        while ($row = $result->fetch_assoc()) {
            $stores[] = $row;
        }
        $result->close();
    }
?>
<div id="container" style="height: 90vh;"></div>
<!-- 加载地图JSAPI脚本 -->
<script src="https://webapi.amap.com/maps?v=1.4.15&key=ff492a1ae8af43a961a0fb082ede6548"></script>
<script>
    var map = new AMap.Map('container', {
        resizeEnable: true, //是否监控地图容器尺寸变化
        zoom: 5.5, //初始化地图层级
        center: [110.941289, 30.232564] //初始化地图中心点
    });

    <?php foreach ($stores as $key => $store) { ?>
    var marker<?php print $store['store_id']; ?> = new AMap.Marker({
        position: new AMap.LngLat(<?php print $store['geo_longitude']; ?>, <?php print $store['geo_latitude']; ?>),
        title: '<?php print $store['store_name']; ?>'
    });
    marker<?php print $store['store_id']; ?>.setLabel({
        offset: new AMap.Pixel(-80, -30),  //设置文本标注偏移量
        content: "<div class='info'><?php print $store['merchant_name'].$store['store_name']; ?></div>", //设置文本标注内容
        direction: 'right' //设置文本标注方位
    });
    marker<?php print $store['store_id']; ?>.on('click', function() {
        window.location.href = './AczkUserRole_Dispose_Change?merchant=<?php print $store['merchant_id']; ?>&store=<?php print $store['store_id']; ?>';
        // alert('./AczkUserRole_Dispose_Change?merchant=<?php print $store['merchant_id']; ?>&store=<?php print $store['store_id']; ?>');
    });
    map.add(marker<?php print $store['store_id']; ?>);
    <?php } ?>
</script>
<script src="./framework/plugins/jquery.min.js"></script>
<script src="./framework/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="./framework/plugins/jcrop/jquery.Jcrop.min.js"></script>
<script src="./framework/plugins/timepicker/jquery-ui-timepicker-addon.js"></script>
<script src="./editors/tinymce/tinymce.min.js"></script>
<script src="//maps.google.com/maps/api/js?sensor=false&language=zh-HK"></script>
<script src="./framework/plugins/framework.js"></script>
<script src="./framework/languages/datepicker/jquery.ui.datepicker-zh-HK.js"></script><style>
#iframe{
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

  <script src="assets/js/vendor~app~dashboard_analytics~dashboard_ecommerce~demo_add_product~demo_calendar~demo_datatable~dem~699a60a5.js"></script>
  <script src="assets/js/vendor~app~demo_form_wizard.js"></script>
  <script src="assets/js/app.js"></script>
  <script>
      jQuery('body').attr('data-theme-color', 'app-theme-charcoal')
  </script>
<?php
    include('modal.php');
    include('footer.php');
?>
