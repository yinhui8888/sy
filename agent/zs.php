<?php
error_reporting(0);
require("session.php");
require("../data/head.php");
require('../data/reader.php');
$zsbh = $_GET["zsbh"];
$sql="select * from tgs_agent where agentid='".$zsbh."' limit 1";
$res=mysql_query($sql);
$arr = mysql_fetch_array($res);
$agentid  =  $arr["agentid"];
$hmd      =  $arr["hmd"];		
$shzt    =  $arr["shzt"];	
$addtime = $arr["addtime"];
$jietime =$arr["jietime"];
$dqts = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="zh-cn">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>代理商中心--<?php echo $cf['site_name'];?></title>
	<link rel="stylesheet" type="text/css" href="css/ui.css">
	<script src="layer/layer.js"></script>
	
</head>
<body>
<div class="header">
	<div class="header-background"></div>
	<div class="toolbar statusbar-padding">
		<button class="bar-button back-button" onclick="history.go(-1);" dwz-event-on-click="click"><i class="icon icon-back"></i></button>
		<div class="header-title">
			<div class="title">查看授权证书</div>
		</div>
	</div>
</div>
<div style="height:44px"></div>
<?php  

  if($shzt == "2"){
			 echo "<script> layer.open({
    content: '该代理还在审核中!'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";	 
		 exit;
	
	}	
	    if($hmd == "yes"){
			 echo "<script> layer.open({
    content: '该代理已被列为黑名单！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";	 
		exit;
	
	}	
	
		if( $jietime < $dqts){
			 echo "<script> layer.open({
    content: '该代理授权已超期！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";	 
		exit;
		  }   
?>
<div class="aui-list-cells">
<img src="../zs/myzs.php?&act=query&keyword=<?php echo $_GET['zsbh']; ?>" alt="myImage" width="100%" />	
</div>

</body>
</html>
