<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fwm";
$submenu="del_code";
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
 
 
 
  
  <!--按批次删除-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按批次批量删除</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=pici" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择对应的批次</label>
        <div class="col-sm-2">
        <select name="riqi" id="s1" >  
  <?php 
	$ew801 = mysql_query("SELECT * FROM  tgs_code  group by riqi desc ");
     while($row = mysql_fetch_array($ew801))
     {
   $riqi = $row['riqi'];
 
	?>
	<option value="<?php echo $riqi; ?>"><?php echo $riqi; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s1').searchableSelect();
		});
    </script>
       </div >
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">选择要删除的防伪码对应的批次</span></p></div>
	   </div>
	   
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量删除</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!--end -->
	


<!--按产品名批量删除-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按产品名批量删除</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=cp" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择对应的产品</label>
        <div class="col-sm-2">
        <select name="product" id="cp" >  
  <?php 
	$ew803 = mysql_query("SELECT * FROM  tgs_pro  order by id desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $pro_name = $row['pro_name'];
    $cpid = $row['id'];
	?>
	<option value="<?php echo $cpid; ?>"><?php echo $pro_name; ?></option><?php }?> 
    </select>
   
    <script>
		$(function(){
			$('#cp').searchableSelect();
		});
    </script>
	</div>
	
       <div class="col-sm-8">
	   <p class="help-block"><span class="red">选择需要删除的防伪码的产品名</span></p>
	   </div>
	   </div>
	   
  
	  
	 
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量删除</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	

<!--按生成日期批量删除-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按生成日期删除</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=scdate" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择对应的日期</label>
        <div class="col-sm-2">
        <select name="adddate" id="s5" >  
  <?php 
	$ew808 = mysql_query("SELECT * FROM  tgs_code  group by adddate desc ");
     while($row = mysql_fetch_array($ew808))
     {
   $adddate = $row['adddate'];
   
	?>
	<option value="<?php echo $adddate; ?>"><?php echo $adddate; ?></option><?php }?> 
    </select>
   
	
    <script>
		$(function(){
			$('#s5').searchableSelect();
		});
    </script>
       </div >
	   <div class="col-sm-8"><p class="help-block"><span class="red">选择需要删除的防伪码的生成时间</span></p></div>
	   </div>
	   
	


	
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量删除</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	
	
	
<!--按查询次数批量删除-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按查询次数删除</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=hits" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">查询次数大于或等于</label>
		
        <div class="col-sm-2">
		<input type="text"  class=" form-control"  name="hits"   value="1000"  style="width:100px;" onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')" >
        </div>
		
       <div class="col-sm-8">
	   
	  <p class="help-block"><span class="red">将删除查询次数大于或等于该查询次数的防伪码</span></p>
   </div>	  
	  </div>
	   
	


	
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量删除</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	
<!--全部删除-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>删除全部防伪码</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=ew80com" >
		 <input type="hidden" name="zd2"  value="www.ew80.com" /> 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">全部删除郑重说明:</label>
		
        
       <div class="col-sm-10">
	   
	  <p class="help-block"><span class="red">将会在瞬间删除所有防伪码，请谨慎操作！</span></p>
   </div>	  
	  </div>
	   
	


	
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认全部删除</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	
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



/////按批次批量保存编辑的防伪码

if($act == "pici")
{
	
	 if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
	 }

  $riqi   = trim($_POST["riqi"]);
 
	$sql="delete from  tgs_code  where riqi='$riqi' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('<span class=red>".$riqi."</span>批次所属防伪码批量删除成功',{icon:1,time: 2000,shift: -1}, function(){location.href='del_fwm_all.php';});</script>";

}

/////按产品批量删除防伪码
if($act == "cp")
{
   if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
	 }
  $product   = trim($_POST["product"]);
	$sql="delete  from  tgs_code where product='$product' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('产品ID为<span class=red>".$product."</span>所对应的防伪码批量删除成功',{icon:1,time: 2000,shift: -1}, function(){location.href='del_fwm_all.php';});</script>";

}
/////按生成时间批量删除防伪码
if($act == "scdate")
{
      if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
	 }
    $adddate   = trim($_POST["adddate"]);

	$sql="delete from  tgs_code  where adddate='$adddate' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('<span class=red>".$adddate."</span>生成的防伪码批量删除成功',{icon:1,time: 2000,shift: -1}, function(){location.href='del_fwm_all.php';});</script>";

}

/////按查询次数批量删除防伪码
if($act == "hits")
{
   if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
	 }
    $hits   = trim($_POST["hits"]);

	$sql="delete from  tgs_code  where hits>='$hits' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('查询数>=<span class=red>".$hits."</span>的防伪码批量删除成功',{icon:1,time: 2000,shift: -1}, function(){location.href='del_fwm_all.php';});</script>";

}
/////全部删除防伪码
if($act == "ew80com")
{
   if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
	 }
    $zd2   = trim($_POST["zd2"]);

	$sql="delete from  tgs_code  where zd2='$zd2' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('防伪码已被全部删除！',{icon:1,time: 2000,shift: -1}, function(){location.href='del_fwm_all.php';});</script>";

}
?>

  </body>
</html>
