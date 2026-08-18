<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fwm";
$submenu="zt_code";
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
 
 <!--扫码修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按物流码批量修改</h3>
            </header>
           <div class="panel-body">
            
         <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=txm" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入物流码</label>
		
        <div class="col-sm-4">
		 <textarea rows="8"   class="form-control"  name="txm"   id="txm"  required ></textarea>
       
       </div>
	
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">支持扫描枪, 每行一个物流码，回车换行。</span></p></div>
	   </div>
	   
	  
	  
	    <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>
	   
	  
	  
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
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
			
            <h3>按批次批量修改</h3>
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
    $riqi = $row[riqi];
    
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
	  <p class="help-block"><span class="red">选择对应的批次</span></p></div>
	   </div>
	   
	   
	    <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>
	   
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!--end -->
	
<!--按代理商-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按代理商批量修改</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=agent" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择代理商</label>
       
		<div class="col-sm-2">
        <select name="agent" id="sdl" >  
  <?php 
	$ew80dl = mysql_query("SELECT * FROM  tgs_agent  order by id desc ");
     while($row = mysql_fetch_array($ew80dl))
     {
	$dlid = $row['id'];	 
   $name = $row['name'];
 
	?>
	<option value="<?php echo $dlid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#sdl').searchableSelect();
		});
    </script>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">选择对应的批次</span></p></div>
	   </div>
	   
	   
	    <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>
	   
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!--end -->
	

<!--按产品名-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按产品名批量修改</h3>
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
	   <p class="help-block"><span class="red">选择对应的产品名</span></p>
	   </div>
	   </div>
	   
     <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>
	  
	 
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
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
			
            <h3>按生成日期修改</h3>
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
	   <div class="col-sm-8"><p class="help-block"><span class="red">选择对应的生成时间</span></p></div>
	   </div>
	   
	
   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>

	
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	
	
	
<!--按查询次数-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>按查询次数批量修改</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=hits" >
		 
		 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">查询次数大于或等于</label>
		
        <div class="col-sm-2">
		<input type="text"  class=" form-control"  name="hits"   value="1000"  style="width:100px;" onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')" >
        </div>
		
       <div class="col-sm-8">
	   
	  <p class="help-block"><span class="red">输入相应的数值</span></p>
   </div>	  
	  </div>
	   
	

   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
	   </div>
	
	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认批量修改</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end -->
	
<!--全部-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	
         <section class="panel">
            <header class="panel-heading">
			
            <h3>全部启用或不启用</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=ew80com" >
		 <input type="hidden" name="zd2"  value="www.ew80.com" /> 
		
   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">选择状态</label>
       
		<div class="col-sm-2">
         <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
       </div >
	   
	   
	   <div class="col-sm-8">
	  <p class="help-block"><span class="red">只有启用的防伪码才能查询到</span></p></div>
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

/////按条形码批量保存编辑的防伪码
if($act == "txm")
{
  
  $txm = preg_replace('# #', '', $_POST["txm"]);////过滤掉所有空格
  $chk = explode("\r\n",$txm); ///将每行转换成数组
  $qiyong = $_POST["qiyong"];
  if(count($chk)>0){
	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)  

		{  

		mysql_query("update tgs_code  set  qiyong='$qiyong'  where txm='$chk[$i]' ");		  

		} 

   echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";

}
}


/////按批次

if($act == "pici")
{
  $riqi   = trim($_POST["riqi"]);
 $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where riqi='$riqi' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";

}

/////按产品
if($act == "cp")
{
  
  $product   = trim($_POST["product"]);
 $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where product='$product' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";

}
/////按代理商
if($act == "agent")
{
  
  $agent   = trim($_POST["agent"]);
 $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where zd1='$agent' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";

}
/////按生成时间
if($act == "scdate")
{
  
  $adddate   = trim($_POST["adddate"]);
 $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where adddate='$adddate' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1}, function(){location.href='zt_fwm.php';});</script>";

}

/////按查询次
if($act == "hits")
{
  
  $hits   = trim($_POST["hits"]);
 $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where hits=$hits ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1}, function(){location.href='zt_fwm.php';});</script>";

}
/////全部
if($act == "ew80com")
{
  
    $zd2   = trim($_POST["zd2"]);
    $qiyong  = trim($_POST["qiyong"]);
	$sql="update tgs_code  set  qiyong='$qiyong'  where zd2='$zd2' ";
	mysql_query($sql);

    echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";

}
?>

  </body>
</html>
