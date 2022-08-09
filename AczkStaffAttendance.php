<?php
    if (!isset($_REQUEST['longitude']) && !isset($_REQUEST['latitude'])) {
        header("Location: ./geolocation?redirect=".$_SERVER['REQUEST_URI']);
        exit;
    }
    include('header.php');
    include_once('framework/framework.php');
    if (isset($_SESSION['acz_kMerchant'])) {
        exit;
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('人員出勤記錄');
    $framework->table('acz_kStaffAttendance');
    $framework->where('purged IS NULL');
    $framework->relation('user', 'acz_kUser', 'id', 'name', array('id' => $_SESSION['acz_kUser']));
    $framework->columns('reference, geo_system, active, purged', true);
    $framework->order_by('made','desc');
    $framework->label(array('user' => '人員', 'geo_latitude' => '緯度', 'geo_longitude' => '經度', 'photo' => '所在位置照片', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, geo_system, active, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('photo', 'image', '', array('not_rename' => false));
    $framework->pass_default(array('user' => $_SESSION['acz_kUser'], 'geo_longitude' => $_REQUEST['longitude'], 'geo_latitude' => $_REQUEST['latitude']));
    $framework->readonly('geo_longitude, geo_latitude');
    $framework->pass_default('user', $_SESSION['acz_kUser']);
    if (isset($_SESSION['acz_kMerchant'])) {
    } else if (isset($_SESSION['acz_kStaff'])) {
        $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kDriver'])) {
        $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kSales'])) {
        $framework->unset_edit();
        $framework->unset_remove();
    }
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
