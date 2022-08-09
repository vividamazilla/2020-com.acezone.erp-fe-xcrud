<?php
    header('Content-type: text/html; charset=utf-8');
    if (!isset($_SESSION['acz_kMerchant']) && (!isset($_REQUEST['longitude']) || !isset($_REQUEST['latitude']))) {
        // header("Location: ./geolocation?redirect=".$_SERVER['REQUEST_URI']);
        // exit;
    }
    include('header.php');
    include_once('framework/framework.php');
    if (isset($_SESSION['acz_kMerchant'])) {
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        exit;
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('客戶');
    $framework->table('acz_kMerchant');
    $framework->where('purged IS NULL');
    if (isset($_SESSION['acz_kMerchant'])) $framework->where('id = ' . $_SESSION['acz_kMerchant']);
    $framework->relation('sales_referrer', 'acz_kUser', 'id', 'name');
    $framework->relation('sales_follow_up', 'acz_kUser', 'id', 'name');
    $framework->relation('grade', 'acz_lMerchantGrade', 'id', 'name');
    $framework->columns('reference, purged', true);
    $framework->order_by('name','asc');
    $framework->label(array('name' => '客戶名稱', 'sales_referrer' => '客戶引薦銷售員', 'sales_follow_up' => '客戶經理', 'profile' => '客戶資料', 'grade' => '客戶級別', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    if (isset($_SESSION['acz_kMerchant'])) {
        $framework->disabled('name, sales_referrer, sales_follow_up, active');
        $framework->unset_add();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        $framework->unset_add();
        $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    $framework->button('javascript:modal(\'AczkMerchantStore?modal&merchant={id}\')', '客戶店舖分店', 'fad fa-store-alt');
    $framework->button('javascript:modal(\'AczkMerchantDeal?modal&merchant={id}\')', '協議', 'fas fa-handshake');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
