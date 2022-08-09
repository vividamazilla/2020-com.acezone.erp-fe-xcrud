<?php
// $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['acz_kUser'])) {
  header("Location: login");
  exit;
}
define('acz_kUser', $_SESSION['acz_kUser']);
// var_dump($_SESSION);exit;
if (!isset($_REQUEST['modal'])) {
?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="E-commerce Dashboard">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no, minimal-ui">
    <meta property="og:image" content="https://www.teachprod.com/wp-content/uploads/2020/10/carrot.jpg">
    <title>Acezone - ERP System</title>
    <link href="assets/css/app.css" rel="stylesheet">
    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=UA-180917586-1"></script> -->
    <style>
      .page-content {
        padding-top: 6px;
        padding-bottom: 0;
      }

      select[readonly] {
        pointer-events: none;
      }

      body,
      html,
      #container {
        width: 100%;
        height: 100%;
        /* overflow: hidden; */
        margin: 0;
      }
    </style>
    <script>
      window.dataLayer = window.dataLayer || [];

      function gtag() {
        dataLayer.push(arguments);
      }
      // gtag('js', new Date());
      // gtag('config', 'UA-180917586-1');
    </script>
  </head>
  <!-- Possible Body Attributes
    * data-theme-header-fixed = 'true'       - For fixed Header
    * data-theme-header-fixed = 'false'      - For static Header
    * data-theme-sidebar-fixed = 'true'      - For fixed Left Navigation
    * data-theme-sidebar-fixed = 'false'     - For static Left Navigation
    * data-theme-sidebar-shrinked = 'true'   - For shrinking Left Navigation
    * data-theme-footer-fixed = 'true'       - For fixed Footer
    * data-theme-footer-fixed = 'false'      - For static Footer
    * data-theme-mode = 'dark-mode'          - For Dark Mode
-->

  <body>
    <!-- apply javascript before page content be loaded -->
    <script>
      'use strict';
      var defaultConfig = {
        fixedLeftSidebar: true,
        fixedHeader: false,
        fixedFooter: false,
        isShrinked: false,
        themeColor: 'app-theme-forest',
        themeMode: 'default-mode'
      };
      var globalConfigs = JSON.parse(localStorage.getItem('ABCADMIN_CONFIG')) || defaultConfig;
      var appThemeMode = globalConfigs.themeMode;
      var isShrinked = globalConfigs.isShrinked;
      var body = document.getElementsByTagName("body")[0];
      body.setAttribute("data-theme-mode", appThemeMode);
      body.setAttribute("data-theme-sidebar-shrinked", isShrinked)
    </script>
    <nav id="left-sidebar" class="left-sidebar">
      <!-- start sidebar-header -->
      <div class="sidebar-header">
        <div class="logo">
          <h3><a href="https://www.acezone.com">
              <span class="fw-700"><img style="width: 95%; margin-top: -6px;" src="./assets/images/logo-fff.png" /></span>
              <!-- <img style="width: 95%;" src="./assets/images/logo-fff.png"> -->
            </a></h3>
        </div>
        <a class="sidebar-toggle-btn">
          <i class="far fa-bars" style="width: 30px; margin-left: 8px;"></i>
        </a>
      </div>
      <!-- end sidebar-header -->
      <div class="sidebar-wrapper">
        <!-- start sidebar-body -->
        <div class="sidebar-body">
          <!-- <div class="nav-filter align-items-center justify-content-center flex-row mb-4 p-2">
            <input type="text" placeholder="Quick search" class="w-100 form-control" tabindex="0">
          </div> -->
          <!-- end nav-profile -->
          <!-- start sidebar-block -->
          <div style="margin-top: 20px;"></div>
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">儀錶盤</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="dashboard" class="">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>儀錶盤</span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
          <!-- start sidebar-block -->
          <div class="sidebar-block">
            <div class="sidebar-title">採購管理</div>
            <ul class="list-unstyled sidebar-content">
              <?php if (isset($_SESSION['acz_kMerchant'])) { ?>
                <li class="sidebar-item">
                  <a href="AczkCart" class="">
                    <i class="fad fa-shopping-cart"></i>
                    <span>購物車</span>
                  </a>
                </li>
              <?php } ?>
              <li class="sidebar-item">
                <a href="AczkProduct" class="">
                  <i class="far fa-fish-cooked"></i>
                  <span>貨品</span>
                </a>
              </li>
            </ul>
          </div>
          <!-- end sidebar-block -->
          <!-- start sidebar-block -->
          <div class="sidebar-block">
            <div class="sidebar-title">採購單管理</div>
            <ul class="list-unstyled sidebar-content">
              <li class="sidebar-item">
                <a href="AczkPurchase" class="">
                  <i class="fas fa-file-invoice-dollar"></i>
                  <span>客戶採購單</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a href="AczkPurchaseProduct" class="">
                  <i class="fas fa-list"></i>
                  <span>客戶採購單貨品列表</span>
                </a>
              </li>
            </ul>
          </div>
          <!-- end sidebar-block -->
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">客户管理</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="AczkMerchantStoreEnquiry">
                    <i class="fad fa-comments"></i>
                    <span>客戶查詢</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchant" class="">
                    <i class="fas fa-user-tie"></i>
                    <span>客戶</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchantDeal">
                    <i class="fas fa-handshake"></i>
                    <span>協議</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchantDealAttachment">
                    <i class="fas fa-paperclip"></i>
                    <span>協議附件</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchantStore" class="">
                    <i class="fad fa-store-alt"></i>
                    <span>客戶店舖分店</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchantStorePhoto" class="">
                    <i class="far fa-images"></i>
                    <span>客戶店舖分店照片</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkMerchant_Form_Add" class="">
                    <i class="fas fa-user-plus"></i>
                    <span>快速開戶</span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">系統用戶管理</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="AczkUser" class="">
                    <i class="fas fa-user"></i>
                    <span>系統用戶</span>
                  </a>
                </li>
                <!-- <li class="sidebar-item">
                <a href="AczkUserRole" class="">
                  <i class="fas fa-user-tag"></i>
                  <span>系統用戶身份</span>
                </a>
              </li> -->
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">分析工具</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="AczkPurchase_analyse" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>採購流程實施</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkPurchase_click" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>商品點擊率</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkPurchase_details" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>商品詳細信息</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkPurchase_add" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>商品添加到採購</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkPurchase_remove" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>商品從採購中刪除</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkPurchase_export" class="">
                    <i class="fas fa-chart-bar"></i>
                    <span>導出報告</span>
                  </a>
                </li>
                <!-- <li class="sidebar-item">
                <a href="AczkUserRole" class="">
                  <i class="fas fa-user-tag"></i>
                  <span>系統用戶身份</span>
                </a>
              </li> -->
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales']) || isset($_SESSION['acz_kDriver'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">出勤管理</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="AczkStaffAttendance" class="">
                    <i class="far fa-business-time"></i>
                    <span>人員出勤記錄</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkStoreCheck">
                    <i class="fas fa-telescope"></i>
                    <span>客戶店舖檢查</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczkStoreCheckAttachment">
                    <i class="fas fa-paperclip"></i>
                    <span>客戶店舖檢查附件</span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
          <?php if (isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff'])) { ?>
            <!-- start sidebar-block -->
            <div class="sidebar-block">
              <div class="sidebar-title">選項管理</div>
              <ul class="list-unstyled sidebar-content">
                <li class="sidebar-item">
                  <a href="AczlProductType" class="">
                    <i class="fas fa-th-large"></i>
                    <span>產品分類選項</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczlMerchantStoreGrade">
                    <<i class="fas fa-star-half-alt"></i>
                      <span>客戶級別選項</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczlDeliverStatus" class="">
                    <i class="fas fa-shipping-fast"></i>
                    <span>物流狀態選項</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczlPaymentStatus" class="">
                    <i class="fas fa-money-bill"></i>
                    <span>支付狀態選項</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczlCountry">
                    <i class="fas fa-globe-asia"></i>
                    <span>國家選項</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="AczlRegion" class="">
                    <i class="fas fa-map-pin"></i>
                    <span>地區選項</span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- end sidebar-block -->
          <?php } ?>
        </div>
        <!-- end sidebar-body -->
        <div class="align-items-center justify-content-center sidebar-footer">
          <ul class="d-flex justify-content-around list-unstyled">
            <li>
              <a href="https://www.acezone.com" target="_blank">
                <i class="fal fa-question-circle" data-bs-original-title="關於" data-bs-toggle="tooltip"></i>
              </a>
            </li>
            <li>
              <a href="#" onclick="alert('電郵：support@acezone.com\n電話：(852) 2334 3375');return false;">
                <i class="fal fa-life-ring" data-bs-original-title="技術支援" data-bs-toggle="tooltip"></i>
              </a>
            </li>
            <li>
              <a href="#" onclick="alert('電郵：support@acezone.com\n電話：(852) 2334 3375');return false;">
                <i class="fal fa-comments" data-bs-original-title="聯絡方式" data-bs-toggle="tooltip"></i>
              </a>
            </li>
          </ul>
        </div>
        <!-- end sidebar-footer -->
      </div><!-- end sidebar-wrapper -->
    </nav>
    <div class="page-container">
      <nav class="navbar topbar">
        <div class="top-left-menu">
          <?php if (isset($_SESSION['acz_kMerchant'])) {
            include_once('framework/framework.php');
            $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
            $result = $connect->query("SELECT * FROM acz_kMerchant WHERE id = $_SESSION[acz_kMerchant]");
            if ($result && $result->num_rows != 0) {
              $row = $result->fetch_object();
              print '<h4>當前角色：' . $row->name . ((isset($_SESSION['acz_kAdmin']) || isset($_SESSION['acz_kStaff']) || isset($_SESSION['acz_kSales'])) ? ' <button type="button" onclick="window.location.href=\'AczkUserRole_Dispose_Change\'">註銷</button>' : '') . '</h2>';
            }
          } ?>
        </div>
        <ul class="list-unstyled top-right-menu">
          <li class="nav-item user-setting-list topbar-dropdown">
            <a class="nav-link dropdown-toggle nav-profile" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
              <img src="assets/images/avatar.png" alt="user-image" class="rounded-circle">
              <span class="ms-1 d-none d-lg-inline">
                <span class="user-name">歡迎來到管理平台</span>
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right profile-dropdown dropdown-animate">
              <div class="dropdown-header">
                <h6 class="text-center">你好！</h6>
              </div>
              <a href="logout" class="dropdown-item">
                <i class="fal fa-sign-out me-1"></i>
                <span>登出</span>
              </a>
            </div>
          </li>
        </ul>
      </nav>
      <!-- end navbar -->
      <div class="page-content">
      <?php } ?>