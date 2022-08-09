<?php
    include('header.php');
    include_once('framework/framework.php');
    if (isset($_SESSION['acz_kMerchant'])) {
        exit;
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        exit;
    } else if (isset($_SESSION['acz_kSales'])) {
        exit;
    }
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('物流狀態選項');
    $framework->table('acz_lDeliverStatus');
    $framework->where('purged IS NULL');
    $framework->columns('reference, purged', true);
    $framework->order_by('name','asc');
    $framework->label(array('name' => '物流狀態名稱', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
