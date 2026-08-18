<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fwm";
$submenu="edit_code";
$act = $_GET["act"];
?>
<!DOCTYPE html>
<html lang="zh_cn">
<head>
   <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
   
    <title><?php echo $cf['site_name']; ?></title>
	
	 <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes']; ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />
	
	<link href="<?php echo $cf['manage_themes']; ?>/css/jquery.searchableSelect.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" /> 
  	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery.min.js"></script>
	
	
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.searchableSelect.js"></script>
	
<!--弹窗JS -->

<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>

</head>

  <body>
  
   <section id="container" >
      <!--header start-->
     <?php require('head.php'); ?>
      <!--header end-->
      <!--sidebar start-->
       <?php require('left.php'); ?>
      <!--sidebar end-->
	 
  <section id="main-content">
  <section class="wrapper">
   
 <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
?>
  
	
	
   </section>
   </section>
   </section>          
 
 <!-- js placed at the end of the document so the pages load faster -->
  
    <script src="<?php echo $cf['manage_themes']; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.nicescroll.js" type="text/javascript"></script>

    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/js/jquery.dcjqaccordion.2.7.js"></script>

  <!--custom switch-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/bootstrap-switch.js"></script>
  <!--custom tagsinput-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.tagsinput.js"></script>
  <!--custom checkbox & radio-->
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/js/ga.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/date.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/ckeditor/ckeditor.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
  <script src="<?php echo $cf['manage_themes']; ?>/js/respond.min.js" ></script>


  <!--common script for all pages-->
    <script src="<?php echo $cf['manage_themes']; ?>/js/common-scripts.js"></script>

  <!--script for this page-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/form-component.js"></script>

 
<?php

/////按条形码批量保存编辑的防伪码
if($act == "txm")
{
  
  $txm = preg_replace('# #', '', $_POST["txm"]);////过滤掉所有空格
  $chk = explode("\r\n",$txm); ///将每行转换成数组
  $product   = trim($_POST["product"]);
  $zd1   = trim($_POST["zd1"]);
  if(count($chk)>0){
	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)  

		{  

		  mysql_query("update tgs_code set  zd1='$zd1',product='$product' where txm='$chk[$i]' limit 1");		  

		} 

    echo "<script language='javascript'>layer.msg('批量修改成功',{icon:1,time: 2000,shift: -1}, function(){location.href='edit_fwm_all.php';});</script>";

}
}





/////按防伪码ID段批量保存编辑的防伪码
if($act == "myid")
{
  
  $sid   = trim($_POST["sid"]);
  $eid   = trim($_POST["eid"]);
  $product   = trim($_POST["product"]);
  $zd1   = trim($_POST["zd1"]);

	$sql="update tgs_code set  zd1='$zd1',product='$product' where id>='$sid' and  id<='$eid' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('指定ID段防伪码批量修改成功',{icon:1,time: 2000,shift: -1}, function(){location.href='edit_fwm_all.php';});</script>";

}

/////按批次批量保存编辑的防伪码

if($act == "pici")
{
  $riqi   = trim($_POST["riqi"]);
  $product   = trim($_POST["product"]);
  $zd1   = trim($_POST["zd1"]);

	$sql="update tgs_code set  product='$product',zd1='$zd1' where riqi='$riqi' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('按批次批量修改成功',{icon:1,time: 2000,shift: -1}, function(){location.href='edit_fwm_all.php';});</script>";

}

/////按产品批量保存编辑的防伪码
if($act == "cp")
{
  
  $product   = trim($_POST["product"]);
  $zd1   = trim($_POST["zd1"]);

	$sql="update tgs_code set  zd1='$zd1' where product='$product' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('按产品批量修改成功',{icon:1,time: 2000,shift: -1}, function(){location.href='edit_fwm_all.php';});</script>";

}
/////按生成时间批量保存编辑的防伪码
if($act == "scdate")
{
  
  $adddate   = trim($_POST["adddate"]);
  $product   = trim($_POST["product"]);
  $zd1   = trim($_POST["zd1"]);

	$sql="update tgs_code set  zd1='$zd1',product='$product' where adddate='$adddate' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('按生成时间批量修改成功',{icon:1,time: 2000,shift: -1}, function(){location.href='edit_fwm_all.php';});</script>";

}

?>
  
  </body>
</html>
