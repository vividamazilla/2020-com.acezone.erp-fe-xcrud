<?php
    header('Content-type: text/html; charset=utf-8');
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
    $framework->table_name('客戶店舖檢查附件');
    $framework->table('acz_kCheckAttachment');
    $framework->where('purged IS NULL');
    if (isset($_REQUEST['check'])) $framework->where('check = ' . $_REQUEST['check']);
    $framework->relation('check', 'acz_kStoreCheck', 'id', 'datetime');
    $framework->columns('reference, purged', true);
    $framework->order_by('made','asc');
    $framework->label(array('check' => '日期日間', 'attachment' => '附件', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('attachment', 'file', '', array('not_rename' => false));
    if (isset($_SESSION['acz_kMerchant'])) {
    } else if (isset($_SESSION['acz_kStaff'])) {
        $framework->unset_edit();
        // $framework->unset_remove();
    } else if (isset($_SESSION['acz_kDriver'])) {
        $framework->unset_edit();
        // $framework->unset_remove();
    } else if (isset($_SESSION['acz_kSales'])) {
        $framework->unset_edit();
        // $framework->unset_remove();
    }
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
