<?php
header('Content-type: text/html; charset=utf-8');
include('header.php');
include_once('framework/framework.php');
$framework = Xcrud::get_instance();
$framework->language('zh-HK');
$framework->table_name('客戶店舖分店照片');
$framework->table('acz_kMerchantStorePhoto');
$framework->where('purged IS NULL');
if (isset($_REQUEST['store'])) {
    $framework->where('store = ' . $_REQUEST['store']);
    $framework->pass_default('store', $_REQUEST['store']);
}
$framework->relation('store', 'acz_kMerchantStore', 'id', 'name');
$framework->columns('reference, purged', true);
$framework->order_by('made', 'desc');
$framework->label(array('store' => '客戶店舖分店', 'photo' => '照片', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
$framework->fields('reference, made, revised, purged', true);
$framework->order_by('made', 'desc');
$framework->change_type('photo', 'image', '', array('not_rename' => false));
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
?><style>
    .framework img {
        max-height: 255px !important;
    }
</style><?php
        echo $framework->render();
        include('modal.php');
        include('footer.php');
        ?>