<?php
header('Content-type: text/html; charset=utf-8');
if (!isset($_SESSION['acz_kMerchant']) && (!isset($_REQUEST['longitude']) || !isset($_REQUEST['latitude']))) {
   header("Location: ./geolocation?redirect=" . $_SERVER['REQUEST_URI']);
   exit;
}
include('header.php');
include_once('framework/framework.php');
if (isset($_SESSION['acz_kMerchant'])) {
} else if (isset($_SESSION['acz_kStaff'])) {
} else if (isset($_SESSION['acz_kDriver'])) {
   exit;
} else if (isset($_SESSION['acz_kSales'])) {
}
$framework = Xcrud::get_instance();
$framework->language('zh-HK');
$framework->table_name('客戶');
$framework->table('acz_kMerchant');
?><div style="display: none;"><?php
                                    echo $framework->render();
                                    ?></div><?php
            ?><h3>
   </h2>
   <div class="framework">
      <!-- <div style="display:none;" class="framework-main-tab">客戶<small> - 快速開戶 </small></div> -->
      <div class="framework-container">
         <div class="framework-ajax">
            <h2>客戶<small> - 快速開戶</small></h2>
            <div class="framework-top-actions">
               <a href="javascript:;" class="framework-button framework-purple" onclick="var empty=false;$('form [required]').each(function(){empty =($(this).val().trim()=='')? true:empty});if(empty==false){merchant.submit();}else{alert('必須填入所有加星號(*)的欄位')}">保存</a>
            </div>
            <div class="framework-view">
               <form name="merchant" action="AczkMerchant_Dispose_Add" method="POST">
                  <table class="framework-details-table">
                     <tbody>
                        <tr>
                           <td>客戶名稱*</td>
                           <td><input class="framework-input" type="text" data-type="text" value="" name="name" maxlength="128" required></td>
                        </tr>
                        <tr style="display: none;">
                           <td>客戶引薦銷售員</td>
                           <td><input class="framework-input" type="text" data-type="text" value="<?php print $_SESSION['acz_kUser']; ?>" name="sales_referrer" maxlength="128"></td>
                        </tr>
                        <tr style="display: none;">
                           <td>客戶經理</td>
                           <td><input class="framework-input" type="text" data-type="text" value="<?php print $_SESSION['acz_kUser']; ?>" name="sales_follow_up" maxlength="128"></td>
                        </tr>
                        <tr>
                           <td>客戶資料</td>
                           <td>
                              <textarea class="framework-input framework-texteditor editor-loaded" data-type="texteditor" name="profile" aria-hidden="true"></textarea>
                           </td>
                        </tr>
                        <tr>
                           <td>客戶店舖分店相關信息</td>
                           <td>
                              <textarea class="framework-input framework-texteditor editor-loaded" data-type="texteditor" name="information" aria-hidden="true"></textarea>
                           </td>
                        </tr>
                        <tr>
                           <td>客戶店舖分店名稱</td>
                           <td><input class="framework-input" type="text" data-type="text" value="" name="name2" maxlength="128"></td>
                        </tr>
                        <tr>
                           <td>地址信息</td>
                           <td><input class="framework-input" type="text" data-type="text" value="<?php print $_REQUEST['address']; ?>" name="address_line" maxlength="128"></td>
                        </tr>
                        <tr>
                           <td>城市</td>
                           <td><input class="framework-input" type="text" data-type="text" value="<?php print $_REQUEST['province']; ?>" name="address_city" maxlength="128"></td>
                        </tr>
                        <tr>
                           <td>地區</td>
                           <td><input class="framework-input" type="text" data-type="text" value="<?php print $_REQUEST['district']; ?>" name="address_region" maxlength="128"></td>
                        </tr>
                        <tr>
                           <td>電話號碼</td>
                           <td><input class="framework-input" type="text" data-type="text" value="" name="address_tel" data-pattern="numeric" maxlength="32"></td>
                        </tr>
                        <tr>
                           <td>緯度*</td>
                           <td><input class="framework-input" type="text" data-type="float" value="<?php print $_REQUEST['latitude']; ?>" name="geo_latitude" data-pattern="numeric" maxlength="10" required></td>
                        </tr>
                        <tr>
                           <td>經度*</td>
                           <td><input class="framework-input" type="text" data-type="float" value="<?php print $_REQUEST['longitude']; ?>" name="geo_longitude" data-pattern="numeric" maxlength="10" required></td>
                        </tr>
                        <tr>
                           <td>登入名稱*</td>
                           <td><input class="framework-input" type="text" data-type="text" value="" name="identifier" maxlength="254" required></td>
                        </tr>
                        <tr>
                           <td>密碼*</td>
                           <td><input class="framework-input" type="password" data-type="text" value="" name="password" maxlength="40" required></td>
                        </tr>
                     </tbody>
                  </table>
               </form>
            </div>
            <div class="framework-nav">
            </div>
         </div>
      </div>
   </div>
   <?php
   include('modal.php');
   include('footer.php');
   ?>