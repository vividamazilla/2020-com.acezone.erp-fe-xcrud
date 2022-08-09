<?php
    header('Content-type: text/html; charset=utf-8');
    if (!isset($_SESSION['acz_kMerchant']) && (!isset($_REQUEST['longitude']) || !isset($_REQUEST['latitude']))) {
        header("Location: ./geolocation?redirect=".$_SERVER['REQUEST_URI']);
        exit;
    }
    include('header.php');
    include_once('framework/framework.php');
    $framework = Xcrud::get_instance();
    $framework->language('zh-HK');
    $framework->table_name('客戶店舖分店');
    $framework->table('acz_kMerchantStore');
    $framework->where('purged IS NULL');
    if (isset($_SESSION['acz_kMerchant'])) $framework->where('merchant = ' . $_SESSION['acz_kMerchant']);
    $framework->relation('merchant', 'acz_kMerchant', 'id', 'name');
    $framework->relation('grade', 'acz_lMerchantGrade', 'id', 'name');
    $framework->relation('sales_follow_up', 'acz_kUser', 'id', 'name');
    $framework->columns('reference, address_city, address_region, address_country_code, address_postal, geo_system, m2_id, purged', true);
    $framework->order_by('name','asc');
    $framework->label(array('name' => '客戶名稱', 'information' => '相關信息', 'address_line' => '地址信息', 'address_city' => '城市', 'address_region' => '地區', 'address_country_code' => '國家代碼', 'address_postal' => '郵政編碼', 'address_tel' => '電話號碼', 'merchant' => '所屬客戶', 'grade' => '客戶級別', 'sales_follow_up' => '客戶經理', 'geo_latitude' => '緯度', 'geo_longitude' => '經度', 'geo_pin' => '地圖圖標', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
    $framework->column_pattern('address_line', '<span style="white-space: nowrap">地址:{address_line}<br>
                                    城市: {address_city}<br>
                                    地區: {address_region}<br>
                                    國家代碼: {address_country_code}<br>
                                    郵政編碼: {address_postal}</span>');
    $framework->fields('reference, geo_system, made, revised, purged', true);
    $framework->order_by('made', 'desc');
    $framework->change_type('geo_pin', 'image', '', array('not_rename' => false));
    if (isset($_REQUEST['longitude']) && isset($_REQUEST['latitude'])) {
        $framework->pass_default(array(
          'address_line' => $_REQUEST['address'],
          'address_city' => $_REQUEST['province'],
          'address_region' => $_REQUEST['district'],
          'geo_longitude' => $_REQUEST['longitude'], 'geo_latitude' => $_REQUEST['latitude']));
    }
    // $framework->readonly('geo_longitude, geo_latitude');
    if (isset($_SESSION['acz_kMerchant'])) {
        $framework->columns('reference, grade, address_city, address_region, address_country_code, address_postal, geo_system, geo_pin, purged', true);
        $framework->fields('reference, grade, geo_system, geo_pin, made, revised, purged', true);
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
    $framework->button('javascript:window.location.href=\'AczkUserRole_Dispose_Change?merchant={merchant}&store={id}\'', '登陸', 'fas fa-sign-in-alt');
    $framework->button('javascript:modal(\'AczkMerchantStorePhoto?modal&store={id}\')', '客戶店舖分店照片', 'far fa-images');
    echo $framework->render();
    include('modal.php');
    include('footer.php');
?>
