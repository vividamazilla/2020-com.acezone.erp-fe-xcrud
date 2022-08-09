<?php
include('header.php');
include_once('framework/framework_config.php');
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$result = $connect->query("SELECT name, SUM(quantity) as total FROM app_20__acezone_erp.acz_kPurchaseProduct GROUP BY name ORDER BY total desc");
$json = array();
$json[] = array('產品名稱', '購買次數');
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $json[] = array($row['name'], intval($row['total']));
    }
}
?>
<div id="columnchart_values" style="width: 100%; height: calc(100vh - 140px);"></div>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript" src="/assets/js/jquery.min.js"></script>
<script type="text/javascript">
    google.charts.load("current", {
        packages: ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable(<?php echo json_encode($json); ?>);

        var view = new google.visualization.DataView(data);
        view.setColumns([0, 1 ]);

        var options = {
            title: "採購流程實施",
            bar: {
                groupWidth: "90%"
            },
            legend: {
                position: "none"
            },
        };
        var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values"));
        chart.draw(view, options);
    }
</script>
<?php
include('modal.php');
include('footer.php');
?>