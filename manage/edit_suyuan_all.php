<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="sygl";
$submenu="edit_suyuan";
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
							$sql = mysql_query("SELECT * FROM  tgs_admin  where username='".$_SESSION[Adminname]."' limit 1 ");
                            $arr = mysql_fetch_array($sql);
							$glyxm  = $arr['glyxm'];
							?>
 
 
 <!--扫码修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按物流码批量操作</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=txm" >
		
		
							
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" /> 
		
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入物流码</label>
		
      
	    <div class="col-sm-3">
        <textarea rows="8"   class="form-control"  name="txm"   id="txm"  required ></textarea>
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block"><span class="red">支持扫描枪, 每行一个物流码，回车换行!</span></p></div>
	   </div>
	   
	  
	  
	  						  
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择溯源实例名称</label>
        <div class="col-sm-3">
       <select name="sid" id="s001" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_suyuan order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row[name];
   $sid = $row['sid'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s001').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择溯源实例的名称</p></div>
	   
      </div>
	  
	  
	  

	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量操作</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end --> 
 
 
 
 <!--按ID段修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按防伪码ID号段批量操作</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=myid" >
		
		
							
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" /> 
		
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择防伪码ID段</label>
		
        <div class="col-sm-2">
       <input type="text"  class=" form-control"  name="strid" style="width:150px;" placeholder="开始ID" > 
       </div>
	   
	    <div class="col-sm-2">
       <input type="text"  class=" form-control"  name="endid" style="width:150px;" placeholder="结束ID" > 
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">正确输入防伪码ID号段</span></p></div>
	   </div>
	   
	  
	  
	  						  
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择溯源名称</label>
        <div class="col-sm-3">
       <select name="sid" id="s00" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_suyuan order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row['name'];
   $sid = $row['sid'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s00').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择溯源内容的名称</p></div>
	   
      </div>
	  
	  
	  

	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量操作</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end --> 
 
 
 
  
  <!--按批次-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按防伪码批次批量操作</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=pici" >
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" />  
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择防伪码批次</label>
        <div class="col-sm-3">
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
	   <div class="col-sm-7">
	  <p class="help-block"><span class="red">选择需要批量操作的防伪码批次号</span></p></div>
	   </div>
	   
	  
	  
	  						  
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择溯源名称</label>
        <div class="col-sm-3">
       <select name="sid" id="s01" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_suyuan order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row['name'];
   $sid = $row['sid'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s01').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择溯源内容的名称</p></div>
	   
      </div>
	  
	  
	  

	  
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量操作</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!--end -->
	


<!--按产品修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按产品名称批量操作</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=cp" >
		
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" /> 
		
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择要溯源的产品</label>
        <div class="col-sm-3">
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
       </div class="col-sm-7">
	   <div><p class="help-block"><span class="red">选择防伪码对应的产品名进行溯源操作</span></p></div>
	   </div>
	   
	  
	  
	  						  
	<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择溯源名称</label>
        <div class="col-sm-3">
       <select name="sid" id="s03" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_suyuan order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row['name'];
   $sid = $row['sid'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s03').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择溯源内容的名称</p></div>
	   
      </div>
	  
	  
  
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量操作</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	

<!--按生成日期-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按生成日期批量溯源</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=scdate" >
		 <input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" /> 
		
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择生成日期</label>
        <div class="col-sm-3">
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
       </div class="col-sm-7">
	   <div><p class="help-block"><span class="red">选择需要操作溯源的时间</span></p></div>
	   </div>
	   
	


	  						  
	<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择溯源名称</label>
        <div class="col-sm-3">
       <select name="sid" id="s04" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_suyuan order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row['name'];
   $sid = $row['sid'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s04').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择溯源内容的名称</p></div>
	   
      </div>
	  
	  
  
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量溯源</button>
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
 
/////按物流码批量操作
if($act == "txm")
{
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
  
  $txm = preg_replace('# #', '', $_POST["txm"]);////过滤掉所有空格
  $chk = explode("\r\n",$txm); ///将物流码替换成数组  
  $sid   = trim($_POST["sid"]);///溯源内容唯一编号
  $add_date = $_POST['add_date']; //增加时间
  $czy = $_POST['czy']; //操作员
  
  
  /////获取溯源名称
  
  	$ew80sy = mysql_query("SELECT * FROM  tgs_suyuan where sid='".$sid."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80sy);
    $syname  = $arr['name'];
	
 $czmx = "将名称为：<span class=red>".$syname."</span> 的溯源实例赋给条形码<span class=green>".$chk[0].",".$chk[1]."......</span>等"; //操作原因  
  
  /////将数据写入数据库
  if(count($chk)>0){
	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)  

		{  

		
         mysql_query("update tgs_code set  suyuan='$sid'  where txm='$chk[$i]' limit 1 ");		  

		} 
 
  mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
  echo "<script language='javascript'>layer.msg('恭喜，溯源批量操作成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='edit_suyuan_all.php';});</script>";


}
}

/////按防伪码ID段批量操作
if($act == "myid")
{
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
  
  $strid   = trim($_POST["strid"]);///开始ID
  $endid   = trim($_POST["endid"]);///结束ID
  $sid   = trim($_POST["sid"]);///溯源内容唯一编号
  $add_date = $_POST['add_date']; //增加时间
  $czy = $_POST['czy']; //操作员
  
  
  /////获取溯源名称
  
  	$ew80sy = mysql_query("SELECT * FROM  tgs_suyuan where sid='".$sid."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80sy);
    $syname  = $arr['name'];
	
 $czmx = "将名称为：<span class=red>".$syname."</span> 的溯源实例赋给ID为<span class=green >".$strid."-".$endid."</span>的防伪码"; //操作原因  
  
  /////将数据写入数据库
  mysql_query("update tgs_code set  suyuan='$sid'  where id>='$strid' and id<='$endid' ");
  mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
  echo "<script language='javascript'>layer.msg('恭喜，溯源批量操作成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='edit_suyuan_all.php';});</script>";


}

/////按批次

if($act == "pici")
{
	
///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！',{icon:2,time: -1,shift: -1});</script>";
exit;
} 	
	
  $pici   = trim($_POST["riqi"]);///批次 
  $sid   = trim($_POST["sid"]);///溯源内容唯一编号
  $add_date = $_POST['add_date']; //增加时间
  $czy = $_POST['czy']; //操作员

/////获取溯源名称
  
  	$ew80sy = mysql_query("SELECT * FROM  tgs_suyuan where sid='".$sid."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80sy);
    $syname  = $arr['name'];
	
 $czmx = "将名称为：<span class=red>".$syname."</span> 的溯源实例赋给批次为<span class=green >".$pici."</span>的防伪码"; //操作原因  
  
  /////将数据写入数据库
  mysql_query("update tgs_code set  suyuan='$sid'  where riqi='$pici' ");
  mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
  echo "<script language='javascript'>layer.msg('恭喜，溯源批量操作成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='edit_suyuan_all.php';});</script>";

}

/////按产品
if($act == "cp")
{
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
  
  $product   = trim($_POST["product"]);///产品名 
  $sid   = trim($_POST["sid"]);///溯源内容唯一编号
  $add_date = $_POST['add_date']; //增加时间
  $czy = $_POST['czy']; //操作员

/////获取溯源名称
  
  	$ew80sy = mysql_query("SELECT * FROM  tgs_suyuan where sid='".$sid."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80sy);
    $syname  = $arr['name'];
	
/////获取产品名称
  
  	$ew80pro = mysql_query("SELECT * FROM  tgs_pro where id='".$product."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80pro);
    $pro_name  = $arr['pro_name'];	
	
 $czmx = "将名称为：<span class=red>".$syname."</span> 的溯源实例赋给产品名称为<span class=green >".$pro_name."</span>的防伪码"; //操作原因  
  
  /////将数据写入数据库
  mysql_query("update tgs_code set  suyuan='$sid'  where product='$product' ");
  mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
  echo "<script language='javascript'>layer.msg('恭喜，溯源批量操作成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='edit_suyuan_all.php';});</script>";

}


/////按生成时间
if($act == "scdate")
{
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
  
  $adddate   = trim($_POST["adddate"]);
  $sid   = trim($_POST["sid"]);///溯源内容唯一编号
  $add_date = $_POST['add_date']; //增加时间
  $czy = $_POST['czy']; //操作员
  
  /////获取溯源名称
  
  	$ew80sy = mysql_query("SELECT * FROM  tgs_suyuan where sid='".$sid."'  limit 1 ");   
    $arr = mysql_fetch_array($ew80sy);
    $syname  = $arr['name'];
	

   $czmx = "将名称为：<span class=red>".$syname."</span> 的溯源实例赋给<span class=green >".$adddate."</span>生成的防伪码"; //操作原因  
  
  /////将数据写入数据库
  mysql_query("update tgs_code set  suyuan='$sid'  where  adddate='$adddate' ");
  mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
  echo "<script language='javascript'>layer.msg('恭喜，溯源批量操作成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='edit_suyuan_all.php';});</script>";

}

?>

  </body>
</html>
