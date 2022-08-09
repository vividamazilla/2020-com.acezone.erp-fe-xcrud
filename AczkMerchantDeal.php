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
    $framework->table_name('協議');
    $framework->table('acz_kMerchantDeal');
    $framework->where('purged IS NULL');
    if (isset($_REQUEST['merchant'])) $framework->where('merchant = ' . $_REQUEST['merchant']);
    if (isset($_SESSION['acz_kMerchant'])) $framework->where('merchant = ' . $_SESSION['acz_kMerchant']);
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->columns('reference, purged', true);
    $framework->order_by('made','asc');
    $framework->label(array('merchant' => '客戶', 'name' => '協議名稱', 'deal' => '協議內容', 'active_from' => '有效期由', 'active_til' => '有效期至', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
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
    $framework->button('javascript:modal(\'AczkMerchantDealAttachment?modal&deal={id}\')', '協議附件', 'fas fa-paperclip');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
