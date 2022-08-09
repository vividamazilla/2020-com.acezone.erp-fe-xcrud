<?php
    header('Content-type: text/html; charset=utf-8');
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('客戶採購單貨品列表');
    $framework->table('acz_kPurchaseProduct');
    $framework->where('purged IS NULL');
    if (isset($_REQUEST['purchase'])) $framework->where('purchase = ' . $_REQUEST['purchase']);
    if (isset($_SESSION['acz_kMerchant'])) $framework->where('merchant = ' . $_SESSION['acz_kMerchant']);
    $framework->relation('purchase', 'acz_kPurchase', 'id', 'id');
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->relation('deliver_to_store', 'acz_kMerchantStore', 'id', 'name');
    $framework->columns('reference, information, merchant, made, revised, purged', true);
    $framework->label(array('purchase' => '採購單號', 'photo' => '產品圖片', 'name' => '產品名稱', 'sku' => 'SKU', 'product_type' => '產品類型', 'price' => '價格', 'weight' => '重量', 'weight_class' => '重量單位', 'volumn' => '溶量', 'volumn_class' => '溶量單位', 'quantity' => '採購數量', 'deliver_to_store' => '送貨至分店', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('id, reference, purchase, merchant, deliver_to_store, made, revised, purged', true);
    $framework->order_by('revised','desc');
    $framework->change_type('photo', 'image', '', array('not_rename' => false));
    $framework->change_type('price', 'price', '',array('prefix'=>'$'));
    $framework->disabled('id, reference, purchase, name, information, photo, product_type, sku, weight, weight_class, volumn, volumn_class, price, merchant, deliver_to_store, made, revised, purged');
    $framework->readonly('id, reference, purchase, name, information, photo, product_type, sku, weight, weight_class, volumn, volumn_class, price, merchant, deliver_to_store, made, revised, purged');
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
        .framework img  {
            max-height: 255px !important;
        }
    </style><?php
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
