<?php
session_start();
if (isset($_REQUEST['user_name']) && isset($_REQUEST['password'])) {
    include_once('framework/framework_config.php');
    $username = $_REQUEST['user_name'];
    $password = sha1($_REQUEST['password'].md5($_REQUEST['password'].sha1($_REQUEST['password']))); // echo $password;exit;
    $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
    $result = $connect->query("SELECT * FROM acz_kUser WHERE identifier = '$username'");
    if($result && $result->num_rows != 0) {
        $row = $result->fetch_object();
        if ($row->password == $password) {
            $_SESSION['acz_kUser'] = $row->id;
            if ($row->identity == 'ADMIN') {
                $_SESSION['acz_kAdmin'] = true;
            } else if ($row->identity == 'MERCHANT') {
                $_SESSION['acz_kMerchant'] = $row->merchant;
                $result = $connect->query("SELECT * FROM acz_kMerchant WHERE id = '$_SESSION[acz_kMerchant]'");
                if($result && $result->num_rows != 0) {
                    $row = $result->fetch_object();
                    $_SESSION['acz_kMerchantGrade'] = $row->grade;
                }
            } else if ($row->identity == 'STAFF') {
                $_SESSION['acz_kStaff'] = $row->id;
            } else if ($row->identity == 'DRIVER') {
                $_SESSION['acz_kDriver'] = $row->id;
            } else if ($row->identity == 'SALES') {
                $_SESSION['acz_kSales'] = $row->id;
            }
            // }
            header("Location: AczkProduct");
        } else {
            $_SESSION['password_invalud'] = true;
        }
        $result->close();
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>歡迎來到Acezone - ERP System</title>
            <link rel="icon" href="./favicon.ico" type="image/png">
        <!-- =============== VENDOR STYLES ===============-->
    <!-- FONT AWESOME-->
    <link rel="stylesheet" href="./assets/css/font-awesome.min.css">
    <!-- Toastr-->
    <link rel="stylesheet" href="./assets/css/toastr.min.css">
    <!-- =============== BOOTSTRAP STYLES ===============-->
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css" id="bscss">
    <!-- =============== APP STYLES ===============-->
    <link rel="stylesheet" href="./assets/css/app.min.css" id="maincss">

    <!-- JQUERY-->
    <script src="./assets/js/jquery.min.js"></script>

            <style>
    body {
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;
            }

    .left-login {
        height: auto;
        min-height: 100%;
        /*background: #fff;*/
        background: rgba(255,255,225,0.6);
        -webkit-box-shadow: 2px 0px 7px 1px rgba(0, 0, 0, 0.08);
        -moz-box-shadow: 2px 0px 7px 1px rgba(0, 0, 0, 0.08);
        box-shadow: 2px 0px 7px 1px rgba(0, 0, 0, 0.08);
    }

    .left-login-panel {
        -webkit-box-shadow: 0px 0px 28px -9px rgba(0, 0, 0, 0.74);
        -moz-box-shadow: 0px 0px 28px -9px rgba(0, 0, 0, 0.74);
        box-shadow: 0px 0px 28px -9px rgba(0, 0, 0, 0.74);
    }

    .apply_jobs {
        position: absolute;
        z-index: 1;
        left: 0;
        top: 0
    }

    .login-center {
        background: #fff;
        width: 400px;
        margin: 0 auto;
    }

    @media only screen and (max-width: 380px) {
        .login-center {
            width: 320px;
            padding: 10px;
        }

        .wd-xl {
            width: 260px;
        }
    }
</style></head>

<body>
<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
    <img src="https://picsum.photos/1920/1080" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='assets/images/bg.jpg';">
</div>
<div class="col-lg-4 col-sm-6 left-login" style="float: right;">
        <div class="wrapper" style="margin: 30% 0 0 auto">
        <div class="block-center mt-xl wd-xl">
            <!-- <div class="text-center" style="margin-bottom: 20px">
                <img style="width: 100%;"
                     src="http://192.168.0.100/vividamazillamis/uploads/logo.png" class="m-r-sm">
            </div> -->
                                    <div class="error_login">
                                            </div>
            <!-- START panel-->
                        <div class="panel panel-dark panel-flat left-login-panel">
                <div class="panel-heading text-center" style="background-color: #585757">
                    <a href="" style="color: #ffffff">
                   <span style="font-size: 15px;">ERP System</span></a>
                </div>
                                <div class="text-center" style="margin: 20px; margin-bottom: 0px">
                    <img style="width: 100%;" src="./assets/images/logo.png" class="m-r-sm">
                </div>
                <div class="panel-body">
                                        <p class="text-center pv">請登錄以繼續。</p>
<form data-parsley-validate="" novalidate="" action="" method="post">
    <div class="form-group has-feedback">
        <input type="text" name="user_name" required="true" class="form-control" placeholder="Username" data-parsley-id="4">
        <span class="fa fa-envelope form-control-feedback text-muted"></span>
    </div>
    <div class="form-group has-feedback">
        <input type="password" name="password" required="true" class="form-control" placeholder="Password" data-parsley-id="6">
        <span class="fa fa-lock form-control-feedback text-muted"></span>
    </div>
    <div class="clearfix">
        <div class="checkbox c-checkbox pull-left mt0">
            <label>
                <input type="checkbox" value="" name="remember" data-parsley-multiple="remember" data-parsley-id="9">
                <span class="fa fa-check"></span>記住我</label>
        </div>
        <div class="pull-right">
          <!-- <a href="http://192.168.0.100/vividamazillamis/login/forgot_password" class="text-muted">Forgot password?</a> -->
        </div>
    </div>
        <button type="submit" class="btn btn-primary  btn-flat" style="width: 100%; background-color: #f0b64f;">登錄<i class="fa fa-arrow-right"></i></button>
            <!-- <button type="submit" name="mark_attendance" value="mark_attendance" class="btn btn-purple btn-flat pull-right">
            <i class="fa fa-clock-o"></i> Mark Attendance </button> -->
    </form>
<?php if (isset($_SESSION['password_invalud']) && $_SESSION['password_invalud']) { ?>
    <p class="pt-lg text-center" style="color:red;">登錄失敗！</p>
<?php } ?>
    <!-- <p class="pt-lg text-center">Do not have an account?</p>
    <a href="http://192.168.0.100/vividamazillamis/login/register" class="btn btn-block btn-default"><i class="fa fa-sign-in"></i> Get Your Account</a> -->
                                    </div>
                <div class="p-lg text-center">
                    <span>©</span>
                    <span><a href="https://www.acezone.com" style="color: #000000"> Acezone</a></span>
                    <br>
                    <span>2021-2021</span>
                    <!-- <span>-</span> -->
                    <!-- <span>Version 3.0.4</span> -->
                </div>
            </div>
                    <!-- END panel-->

        </div>
    </div>
</div>
<div class="col-lg-8 col-sm-6 hidden-xs">
    </div>

<!-- =============== VENDOR SCRIPTS ===============-->

<!-- =============== Toastr ===============-->
<script src="./assets/js/toastr.min.js"></script>
<!-- BOOTSTRAP-->
<script src="./assets/js/bootstrap.min.js"></script>
<!-- STORAGE API-->
<script src="./assets/js/jquery.storageapi.min.js"></script>
<script src="./assets/js/parsley.min.js"></script>




</body></html>
