<?php
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('客戶採購單');
    $framework->table('acz_kPurchase');
    $framework->where('purged IS NULL');
    if (isset($_SESSION['acz_kMerchant'])) $framework->where('merchant = ' . $_SESSION['acz_kMerchant']);
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->relation('deliver_to_store', 'acz_kMerchantStore', 'id', 'name', isset($_SESSION['acz_kMerchant']) ? array('merchant' => $_SESSION['acz_kMerchant']) : array());
    $framework->relation('deliver_status', 'acz_lDeliverStatus', 'id', 'name');
    $framework->relation('payment_status', 'acz_lPaymentStatus', 'id', 'name');
    $framework->columns('reference, purged', true);
    $framework->order_by('made','desc');
    $framework->column_pattern('id', '<span style="white-space: nowrap">AZ{id}</span>');
    $framework->label(array('id' => '採購單號', 'merchant' => '客戶名稱', 'total' => '採購產品總金額', 'discount' => '折扣金額', 'grand_total' => '採購單折後總金額', 'payment_status' => '支付狀態', 'deliver_to_store' => '送貨至', 'delvier_estimated' => '預計交貨日期', 'deliver_status' => '送貨狀態', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('total', 'price', '',array('prefix'=>'$'));
    $framework->change_type('discount', 'price', '',array('prefix'=>'$'));
    $framework->change_type('grand_total', 'price', '',array('prefix'=>'$'));
    $framework->readonly('merchant, email');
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
    $framework->disabled('merchant');
    $framework->show_primary_ai_column(true);
    $framework->button('javascript:modal(\'AczkPurchaseProduct?modal&purchase={id}\')', '客戶採購單貨品列表', 'fas fa-list');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
