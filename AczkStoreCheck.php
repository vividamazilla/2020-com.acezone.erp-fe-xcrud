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
    $framework->table_name('客戶店舖檢查');
    $framework->table('acz_kStoreCheck');
    $framework->where('purged IS NULL');
    $framework->relation('store', 'acz_kMerchantStore', 'id', 'name', array('sales_follow_up' => $_SESSION['acz_kUser']));
    $framework->relation('user', 'acz_kUser', 'id', 'name', array('id' => $_SESSION['acz_kUser']));
    $framework->columns('reference, active, purged', true);
    $framework->order_by('made','asc');
    $framework->change_type('note', 'textarea');
    $framework->label(array('store' => '客戶店舖分店', 'user' => '職員名稱', 'note' => '日誌', 'datetime' => '日期時間', 'geo_latitude' => '緯度', 'geo_longitude' => '經度', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, geo_system, active, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    if (isset($_REQUEST['longitude']) && isset($_REQUEST['latitude'])) {
        $framework->pass_default(array('user' => $_SESSION['acz_kUser'], 'geo_longitude' => $_REQUEST['longitude'], 'geo_latitude' => $_REQUEST['latitude']));
    }
    $framework->readonly('geo_longitude, geo_latitude');
    if (isset($_SESSION['acz_kMerchant'])) {
    } else if (isset($_SESSION['acz_kStaff'])) {
        // $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kDriver'])) {
        // $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kSales'])) {
        // $framework->unset_edit();
        $framework->unset_remove();
    }
    $framework->button('javascript:modal(\'AczkStoreCheckAttachment?modal&check={id}\')', '客戶店舖檢查附件', 'fas fa-paperclip');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
