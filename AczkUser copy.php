<?php
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('系統用戶');
    $framework->table('acz_kUser');
    $framework->where('purged IS NULL');
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->columns('reference, locale, purged', true);
    $framework->order_by('made','desc');
    $framework->label(array('identifier' => '登入名稱', 'password' => '密碼', 'identity' => '登入身份', 'merchant' => '客戶身份', 'name' => '用戶名稱', 'email' => 'E-Mail', 'mobile' => '手機號碼', 'avatar' => '人頭像', 'activated' => '帳號是否激活', 'active' => '帳號是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->change_type('password','password', '', 40);
    $framework->fields('reference, locale, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->before_update('encrypt_password');
    $framework->before_insert('encrypt_password');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
