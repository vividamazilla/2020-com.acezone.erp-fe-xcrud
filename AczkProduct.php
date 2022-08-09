<?php
include('header.php');
include_once('framework/framework.php');
$framework = Xcrud::get_instance();
$framework->language('zh-HK');
$framework->table_name('貨品');
$framework->table('acz_kProduct');
$framework->where('purged IS NULL');
$framework->relation('product_type', 'acz_lProductType', 'id', 'name');
if (isset($_SESSION['acz_kMerchant'])) {
    $framework->relation('price_override', 'acz_kProductPriceOverride', 'product', 'price', 'acz_kProductPriceOverride.grade = ' . $_SESSION['acz_kMerchantGrade']);
    $framework->columns('click, details, purchase_add, purchase_remove, reference, weight_class, volumn_class, purged', true);
} else {
    $framework->columns('click, details, purchase_add, purchase_remove, reference, price_override, weight_class, volumn_class, purged', true);
}
$framework->column_pattern('price_override', '<span style="white-space: nowrap">${rel.acz_kProduct.price_override}</span>');
$framework->column_pattern('weight', '<span style="white-space: nowrap">{weight} {weight_class}</span>');
$framework->column_pattern('volumn', '<span style="white-space: nowrap">{volumn} {volumn_class}</span>');
$framework->label(array('name' => '產品名稱', 'information' => '相關信息', 'photo' => '產品圖片', 'product_type' => '分類', 'sku' => 'SKU', 'price' => '價格', 'price_override' => '會員價格', 'weight' => '重量', 'weight_class' => '重量單位', 'volumn' => '溶量', 'volumn_class' => '溶量單位', 'stock_quantity' => '庫存', 'stock_status' => '庫存状况', 'active' => '是否可用', 'made' => '創建時間', 'revised' => '最後修改時間'));
$framework->fields('reference, price_override, made, revised, purged', true);
$framework->order_by('revised', 'desc');
$framework->change_type('photo', 'image', '', array('not_rename' => false));
$framework->change_type('price', 'price', '', array('prefix' => '$'));
$framework->button('javascript:cart(\'{id}\')', '加入購物車', 'fas fa-cart-arrow-down');
if (isset($_SESSION['acz_kMerchant'])) {
    $framework->unset_add();
    $framework->unset_edit();
    $framework->unset_remove();
} else if (isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kAdmin'])) {
    $framework->button('javascript:modal(\'AczkProductPriceOverride?product={id}\')', '特別價格設定', 'fas fa-usd-circle');
} else if (isset($_SESSION['acz_kDriver'])) {
    $framework->unset_add();
    $framework->unset_edit();
    $framework->unset_remove();
} else if (isset($_SESSION['acz_kSales'])) {
    $framework->button('javascript:modal(\'AczkProductPriceOverride?product={id}\')', '特別價格設定', 'fas fa-usd-circle');
    $framework->unset_add();
    $framework->unset_edit();
    $framework->unset_remove();
}
?><style>
    .framework img {
        max-height: 255px !important;
    }
</style>
<script>
    function cart(product) {
        let quantity = prompt("輸入採購數量", "");
        if (quantity == null) return;
        if (quantity == "") return;
        if (!(!isNaN(quantity) && parseInt(Number(quantity)) == quantity && !isNaN(parseInt(quantity, 10)))) cart();
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'AczkCart_Dispose_Add', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        let response = xhr.send('product=' + product + '&quantity=' + quantity);
        if (response !== false) alert('加入完成');
        console.log(response);
    }
</script>
<?php
$framework->fields_inline('product_type');
$framework->fields_inline('stock_status');

echo $framework->render();
include('modal.php');
include('footer.php');
?>