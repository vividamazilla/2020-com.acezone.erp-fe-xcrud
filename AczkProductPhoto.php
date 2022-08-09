<?php
    header('Content-type: text/html; charset=utf-8');
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('產品圖片');
    $framework->table('acz_kProductPhoto');
    $framework->where('purged IS NULL');
    $framework->relation('product', 'acz_kProduct', 'id', 'name');
    $framework->columns('reference, product, made, revised, purged', true);
    $framework->order_by('made','desc');
    $framework->label(array('product' => '產品', 'photo' => '圖片', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    // $framework->column_pattern('photo', '{photo}');
    $framework->fields('reference, product, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('photo', 'image', '', array('not_rename' => false));
    ?><style>
        .framework img  {
            max-height: 255px !important;
        }
    </style><?php
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
