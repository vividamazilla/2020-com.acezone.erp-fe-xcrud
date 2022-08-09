<?php
header('Content-type: text/html; charset=utf-8');
include_once('../framework/framework.php');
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
// echo $framework->render();
// var_dump($framework);
?>

<!doctype html>
<html lang="zh">

<head>
    <title>客戶店舖分店照片</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"> -->
    <link href="/framework/plugins/bootstrap-4.5.0/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
</head>

<body>
    <div class="d-none">
        <?php
        echo  $framework->render('create');
        ?>
    </div>
    <!-- <div class="container-fluid h-100">
        <div class="row justify-content-center h-100">
            <div class="d-flex justify-content-center">
            </div>
        </div>
        <div class="row justify-content-center h-100">
        </div>
        <div class="row justify-content-center h-100">
            <div class="d-flex justify-content-center">
            </div>
        </div>
    </div> -->
    <div class="container-fluid" id="custom" style="height:100vh">
        <div class="row justify-content-center h-100">
            <div class="col-12">
                <div class="h-100 d-flex flex-column">
                    <div class="row d-flex flex-shrink-1">
                        <div class="d-flex justify-content-center flex-grow-1">
                            <button type="button" id="delete" class="m-0 w-100 btn btn-danger btn-lg btn-block" style="display: none;">
                                刪除
                            </button>
                            <button type="button" id="file" class="m-0 w-100 btn btn-success btn-lg btn-block">
                                選擇檔案
                            </button>
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center flex-grow-1">
                        <div id="uploaded" class="d-flex align-content-center flex-wrap"></div>
                    </div>
                    <div class="row d-flex flex-shrink-1">
                        <div class="d-flex justify-content-center flex-grow-1">
                            <button type="button" id="save" class="m-0 w-50 btn btn-info btn-lg btn-block">
                                儲存
                            </button>
                            <button type="button" id="cancel" class="m-0 w-50 btn btn-warning btn-lg btn-block">
                                取消
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        jQuery(document).ready(function() {
            jQuery('#custom button#file').click(function(e) {
                e.preventDefault();
                jQuery('input[type=file][data-type="image"][data-field="acz_kMerchantStorePhoto.photo"]').click();
            });
            jQuery('#custom button#save').click(function(e) {
                e.preventDefault();
                jQuery('a[data-after=list][data-task=save]').click();
            });
            jQuery('#custom button#cancel').click(function(e) {
                e.preventDefault();
                jQuery('a[data-task=list]').click();
            });

            jQuery('div.framework-ajax#framework-ajax').on("DOMSubtreeModified", function() {
                jQuery('#custom div#uploaded').html(jQuery('div.framework-ajax#framework-ajax form.parsley-form div.framework-upload-container>img').clone());
                jQuery('#custom button#delete').hide()
                if (jQuery('div.framework-ajax#framework-ajax form.parsley-form a.framework-remove-file.framework-button.framework-red').length == 1) {
                    jQuery('#custom button#delete').show()
                    jQuery('#custom button#delete').click(function(e) {
                        e.preventDefault();
                        jQuery('div.framework-ajax#framework-ajax form.parsley-form a.framework-remove-file.framework-button.framework-red').click();
                    });
                }
                if (jQuery('div.framework-list-container').length == 1) {
                    alert(1);
                }
            });
        });
    </script>
</body>

</html>