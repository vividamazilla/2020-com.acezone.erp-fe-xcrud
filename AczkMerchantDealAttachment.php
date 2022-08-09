<?php
    header('Content-type: text/html; charset=utf-8');
    include('header.php');
    include_once('framework/framework.php');
    if (isset($_SESSION['acz_kMerchant'])) {
    } else if (!isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        exit;
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('協議附件');
    $framework->table('acz_kDealAttachment');
    $framework->where('purged IS NULL');
    if (isset($_REQUEST['deal'])) $framework->where('deal = ' . $_REQUEST['deal']);
    $framework->relation('deal', 'acz_kMerchantDeal', 'id', 'name');
    $framework->columns('reference, purged', true);
    $framework->order_by('made','desc');
    $framework->label(array('deal' => '協議名稱', 'attachment' => '附件', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('attachment', 'file', '', array('not_rename' =>   false));
    if (isset($_SESSION['acz_kMerchant'])) {
        $framework->unset_add();
        $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kStaff'])) {
    } else if (isset($_SESSION['acz_kDriver'])) {
        $framework->unset_add();
        $framework->unset_edit();
        $framework->unset_remove();
    } else if (isset($_SESSION['acz_kSales'])) {
    }
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
