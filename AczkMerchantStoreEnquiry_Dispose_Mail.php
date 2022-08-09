<?php
date_default_timezone_set('Asia/Hong_Kong');
$connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
$result_name = $connect->query("SELECT name FROM acz_kUser WHERE id = " . $postdata->get('user'))->fetch_all()[0][0];
$result_store = $connect->query("SELECT name FROM acz_kMerchantStore WHERE id = " . $postdata->get('store'))->fetch_all()[0][0];
$result_merchant = $connect->query("SELECT name FROM acz_kMerchant WHERE id = " . $postdata->get('merchant'))->fetch_all()[0][0];

$mailcontent = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=big5"><style type="text/css" style="display:none;"> P{margin-top:0;margin-bottom:0;}</style></head><body dir="ltr"><div dir="ltr"><table cellspacing="0" cellpadding="0" border="0" width="100%" align="center" style="object-fit:contain; max-width:600px; border-color:rgb(230,230,230); width:600px"><tbody><tr><td><table style="margin:0px; padding:0px; width:600px"><tbody><tr><td><p style="margin-top:0px; margin-bottom:0px; overflow:hidden; text-overflow:ellipsis; padding:16px; background-color:rgb(88,87,87); color:rgb(255,255,255)">Acezone - ERP System</p></td></tr><tr><td style="padding-left:32px; padding-top:20px; font-size:18px; font-stretch:normal; font-weight:bold; line-height:1.79; color:rgb(37,36,36)">' . $result_name . '，您好</td></tr><tr><td style="padding-left:33px; font-size:14px; font-stretch:normal; line-height:1.79; color:rgb(92,91,91)">您的客戶正嘗試透過ERP System與您連絡</td></tr></tbody></table></td></tr><tr><td style="padding-left:22px; padding-top:24px; padding-right:32px"><table cellspacing="0" cellpadding="0" border="0" width="100%" style="min-width:150px; width:546px"><tbody><tr><td width="14" style="width:14px"></td><td width="20" style="width:20px"><br></td><td><table cellspacing="0" cellpadding="0" border="0" width="100%" style="width:500px; max-width:500px; font-size:14px; font-stretch:normal"><tbody><tr><td width="100%" style="width:500px; color:rgb(92,91,91)"><table cellspacing="0" cellpadding="0" width="100%"><tbody><tr><td valign="top" style="font-weight:bold; font-stretch:normal; padding-bottom:8px"><p style="margin-top:0px; width:500px; margin-bottom:0px">' . $result_store . '在聊天中傳送訊息</p></td></tr><tr><td style="max-width:100%; background-color:rgb(247,247,247); padding:12px 33px 16px 19px; word-break:break-word; border-radius:4px"><div style="margin-top:0px; width:448px; overflow:hidden; text-overflow:ellipsis; margin-bottom:0px"><div style="color:rgb(34,34,34); font-family:Arial,Helvetica,sans-serif; font-size:small; display:flex; overflow-x:hidden; box-sizing:border-box; padding:0px; margin:0px"><div style="display:flex; box-sizing:border-box; min-width:0px; padding:0px; margin:0px"><div style="overflow:hidden; font-size:14px; color:rgb(33,33,33); font-weight:600; line-height:18.62px; white-space:nowrap; text-overflow:ellipsis; box-sizing:border-box"><p style="margin-top:0px; margin-bottom:0px; width:56.0469px; overflow:hidden; text-overflow:ellipsis"><span style="color:rgb(92, 91, 91);font-family:Roboto, RobotoDraft, Helvetica, Arial, sans-serif;font-weight:400;background-color:rgb(247, 247, 247);display:inline !important">' . $result_merchant . '</span></p></div></div><div style="width:16px; overflow:hidden; display:flex; margin-right:0px; margin-left:0px"></div><div style="display:inline-flex; box-sizing:border-box; min-width:0px; padding:0px; margin:0px"><div style="overflow:hidden; font-size:12px; color:rgb(112,112,112); line-height:15.96px; white-space:nowrap; text-overflow:ellipsis; box-sizing:border-box"><div style="margin-top:0px; margin-bottom:0px; width:111.438px; overflow:hidden; text-overflow:ellipsis">' . date('Y-m-d H:i:s') . '<br></div></div></div></div></div><div style="box-sizing:border-box; line-height:18px; max-height:36px; max-width:500px; overflow:hidden">' . $postdata->get('message') . '</div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></body></html>';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->CharSet = 'UTF-8';
$mail->Mailer = "smtp";
$mail->SMTPDebug  = 1;
$mail->SMTPAuth   = TRUE;
$mail->SMTPSecure = "tls";
$mail->Port       = 587;
$mail->Host       = "smtp.gmail.com";
$mail->Username   = "vividamazilla.dev@gmail.com";
$mail->Password   = "X%;T2KbV7qb^sdR4";
$mail->AddAddress("benjamin.cheung@vividamazilla.com", "benjamin.cheung@vividamazilla.com");
$mail->Subject = $result_merchant . " 傳送了訊息";
$mail->MsgHTML($mailcontent);
