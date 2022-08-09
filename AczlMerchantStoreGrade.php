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
    $framework->table_name('客戶級別');
    $framework->table('acz_lMerchantGrade');
    $framework->where('purged IS NULL');
    $framework->columns('reference, purged', true);
    $framework->label(array('name' => '級別名稱', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
