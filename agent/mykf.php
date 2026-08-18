<?php
error_reporting(0);
require("session.php");
require("../data/head.php");
require('../data/reader.php');

$huiyuan=$_SESSION["agentname"];
$sqls="select * from tgs_agent where phone='$huiyuan' limit 1";
$myress=mysql_query($sqls);
$myarrs=mysql_fetch_array($myress);
$mysjdl = $myarrs['sjdl'];

$sql="select * from tgs_agent where  id='$mysjdl' limit 1";
	$result=mysql_query($sql);
	$arr=mysql_fetch_array($result);
	$acid      = $arr["id"];
	$aname      = $arr["name"];
	$aweixin      = $arr["weixin"];
	$aphone      = $arr["phone"];
	$aagentid      = $arr["agentid"];
	$adengji      = $arr["dengji"];
$ewsaas=mysql_query("select * from tgs_dljb where id=$adengji limit 1");
$arr2=mysql_fetch_array($ewsaas);
$mydljb=$arr2['dljb'];
?>
<!DOCTYPE html>
<html lang="zh-cn">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>代理商中心--<?php echo $cf['site_name'];?></title>
	<link rel="stylesheet" type="text/css" href="css/ui.css">
	</head>
<body>
<div class="header">
	<div class="header-background"></div>
	<div class="toolbar statusbar-padding">
		<button class="bar-button back-button" onclick="history.go(-1);" dwz-event-on-click="click"><i class="icon icon-back"></i></button>
		<div class="header-title">
			<div class="title">我的专属客服</div>
		</div>
	</div>
</div>
<div style="height:44px"></div>
<div class="aui-list-cells">
	<a href="javascript:;" class="aui-list-cell aui-list-cell-s">
		<div class="aui-list-cell-fl"><img src="images/icon_mykf.svg"></div>
		<div class="aui-list-cell-cn">客服姓名</div>
		<div class="aui-list-cell-fr"><?php echo $aname;?></div>
	</a>
	<a href="wtai://wp/mc;<?php echo $aphone;?>" class="aui-list-cell aui-list-cell-s">
		<div class="aui-list-cell-fl"><img src="images/icon_phone.svg"></div>
		<div class="aui-list-cell-cn">手机号码</div>
		<div class="aui-list-cell-fr"><?php echo $aphone;?></div>
	</a>
	<a href="javascript:;" class="aui-list-cell aui-list-cell-s">
		<div class="aui-list-cell-fl"><img src="images/icon_weixin.svg"></div>
		<div class="aui-list-cell-cn">微信号</div>
		<div class="aui-list-cell-fr"><?php echo $aweixin;?></div>
	</a>
	
</div>

</body>
</html>
