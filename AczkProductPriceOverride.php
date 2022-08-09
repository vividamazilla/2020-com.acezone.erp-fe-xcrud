<?php
    header('Content-type: text/html; charset=utf-8');
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('特別價格');
    $framework->table('acz_kProductPriceOverride');
    $framework->where('purged IS NULL');
    if (isset($_REQUEST['product'])) $framework->where('product = ' . $_REQUEST['product']);
    $framework->relation('product', 'acz_kProduct', 'id', 'name');
    $framework->relation('merchant_grade', 'acz_lMerchantGrade', 'id', 'name');
    $framework->columns('reference, made, revised, purged', true);
    $framework->order_by('made','desc');
    $framework->label(array('product' => '產品', 'merchant_grade' => '客戶級別', 'price' => '特別價格', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    // $framework->column_pattern('photo', '{photo}');
    $framework->fields('reference, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('price', 'price', '',array('prefix'=>'$'));
    $framework->readonly('product');
    $framework->pass_default('product', $_REQUEST['product']);
    ?><style>
        .framework img  {
            max-height: 255px !important;
        }
    </style><?php
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
