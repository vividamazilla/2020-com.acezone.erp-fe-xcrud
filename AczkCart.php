<?php
    include('header.php');
    include_once('framework/framework.php');
    if (!isset($_SESSION['acz_kMerchant'])) {
        exit;
    }
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT acz_kCart.product, acz_kProduct.price, acz_kCart.quantity FROM acz_kCart LEFT JOIN acz_kProduct ON acz_kCart.product = acz_kProduct.id WHERE acz_kCart.merchant = '$_SESSION[acz_kMerchant]'");
    $total = 0;
    if($result && $result->num_rows != 0) {
        while ($row = $result->fetch_object()) {
            $product = $row->product;
            $price = $row->price;
            $quantity = $row->quantity;
            $result2 = $connect->query("SELECT price FROM acz_kProductPriceOverride WHERE product = $product AND merchant_grade = '$_SESSION[acz_kMerchantGrade]'");
            if($result2 && $result2->num_rows != 0) {
                $row2 = $result2->fetch_object();

                $total += ($row2->price * $quantity);
            } else {
                $total += ($price * $quantity);
            }
        }
    }
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('購物車 <br /><br />總金額: $' . ($total != NULL ? $total : '0.00') . ($total >= 0 ? ' <button type="button" onclick="window.location.href=\'AczkCart_Dispose_Checkout\'">轉採購單</button>' : ''));
    $framework->table('acz_kCart');
    $framework->where('acz_kCart.purged IS NULL AND acz_kCart.merchant = ' . $_SESSION['acz_kMerchant']);
    $framework->join('acz_kCart.product', 'acz_kProduct', 'id', null, true);
    $framework->relation('product', 'acz_kProduct', 'id', 'name');
    $framework->relation('acz_kProduct.product_type', 'acz_lProductType', 'id', 'name');
    $framework->relation('acz_kProduct.price_override', 'acz_kProductPriceOverride', 'product', 'price', 'acz_kProductPriceOverride.grade = ' . $_SESSION['acz_kMerchantGrade']);
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->relation('store', 'acz_kMerchantStore', 'id', 'name');
    $framework->columns('acz_kProduct.photo, acz_kProduct.name, acz_kProduct.information, acz_kProduct.sku, acz_kProduct.product_type, acz_kProduct.price_override, acz_kCart.quantity, acz_kCart.store');
    $framework->column_pattern('acz_kProduct.price_override', '<span style="white-space: nowrap">${rel.acz_kProduct.price_override}</span>');
    $framework->label(array('acz_kProduct.photo' => '產品圖片', 'product' => '產品名稱', 'acz_kProduct.name' => '產品名稱', 'acz_kProduct.information' => '相關信息', 'acz_kProduct.sku' => 'SKU', 'acz_kProduct.product_type' => '產品類型', 'acz_kProduct.price_override' => '價格', 'quantity' => '採購數量', 'merchant' => '客戶', 'store' => '送貨至分店', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->fields('product, quantity, merchant, store');
    $framework->order_by('revised','desc');
    $framework->change_type('acz_kProduct.photo', 'image', '', array('not_rename' => false));
    $framework->change_type('acz_kProduct.price_override', 'price', '',array('prefix'=>'$'));
    if (isset($_SESSION['acz_kMerchant'])) {
        $framework->readonly('product, merchant');
        $framework->unset_add();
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
