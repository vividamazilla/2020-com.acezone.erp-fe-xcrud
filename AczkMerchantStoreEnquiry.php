<?php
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
$framework->table_name('客戶查詢');
$framework->table('acz_kMerchantStoreEnquiry');
$framework->where('purged IS NULL');
if (isset($_SESSION['acz_kMerchant'])) $framework->where('merchant = ' . $_SESSION['acz_kMerchant']);
$framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
$framework->relation('store', 'acz_kMerchantStore', 'id', 'name');
$framework->relation('user', 'acz_kUser', 'id', 'name');
$framework->columns('reference, active, purged', true);
$framework->order_by('made', 'asc');
$framework->label(array('direction' => '發送自/發送至', 'merchant' => '客戶', 'store' => '客戶店舖分店', 'message' => '查詢/回覆內容', 'attachment' => '附件', 'user' => '工作人員回覆', 'note' => '日誌', 'datetime' => '日期時日間', 'read' => '是否已讀', 'made' => '創建時間', 'revised' => '最後修改時間'));
$framework->fields('reference, active, made, revised, purged', true);
$framework->order_by('made', 'desc');
$framework->change_type('message', 'textarea');
$framework->change_type('attachment', 'file', '', array('not_rename' => false));
$framework->before_update('aczkmerchantstoreenquiry_before');
$framework->before_insert('aczkmerchantstoreenquiry_before');
include_once('xcrud/functions.php');
if (isset($_SESSION['acz_kMerchant'])) {
    $framework->pass_default('direction', 'FROM');
    $framework->pass_default('merchant', $_SESSION['acz_kMerchant']);
    $framework->readonly('direction, merchant, user, read');
    $framework->unset_edit();
    $framework->unset_remove();
} else if (isset($_SESSION['acz_kStaff'])) {
} else if (isset($_SESSION['acz_kDriver'])) {
    $framework->unset_add();
    $framework->unset_edit();
    $framework->unset_remove();
} else if (isset($_SESSION['acz_kSales'])) {
    $framework->pass_default('direction', 'TO');
    $framework->pass_default('user', $_SESSION['acz_kUser']);
    $framework->readonly('direction, user, read');
}
echo $framework->render();
include('modal.php');
include('footer.php');
