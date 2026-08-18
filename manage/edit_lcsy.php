<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="lcgl";
$submenu="list_lcsy";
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
<!--日期插件JS -->
<script src="<?php echo $cf['manage_themes']; ?>/laydate/laydate.js"></script>		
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
////编辑产品
if($act == "edit"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_lc where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $txm  = $arr['txm'];
 $lcid  = $arr['lcid'];
 $czdate  = $arr['czdate'];
 $czy  = $arr['czy'];
 $zrr  = $arr['zrr'];
 $lcsm  = $arr['lcsm'];
 $zt  = $arr['zt'];
?>
 <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
?>

 
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 修改流程记录</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
								  	<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		
						
		
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择流程类别</label>
        <div class="col-sm-3">
       <select name="lcid" id="s001" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_lcfl where zt='yes' order by paixi  ");
     while($row = mysql_fetch_array($ew802))
     {
   $lcname = $row['lcname'];
   $sid = $row['id'];
  
	?>
	<option value="<?php echo $sid; ?>" <?php if($sid==$lcid){echo "selected";} ?>><?php echo $lcname; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s001').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择流程分类名称</p></div>
	   
      </div>
								 
								 
		
<div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">物流码</label>
		
      
	    <div class="col-sm-4">
      
	    <input type="text" class="form-control"   name="txm"  required   value="<?php echo $txm; ?>"    >
		
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">所属物流码，支持扫描枪!</span></p></div>
	   </div>
	   
	  
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">流程记录说明</label>
		
      
	    <div class="col-sm-6">
        <input type="text" class="form-control" name="lcsm"   value="<?php echo $lcsm; ?>"   >
		 
       </div>
	   
	   <div class="col-sm-4">
	</div>
	   </div>







								  	  
						 
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">责任人或工号</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="zrr"  value="<?php echo $zrr;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">填写负责人姓名或工号!</p></div>
	   </div>
		
		
	<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否显示</label>
                                      <div class="col-sm-2">
									  
                                        <select name="zt" class="form-control" id="zt"  >
     <option value="yes" <?php if($zt=="yes"){echo "selected";} ?>>显示</option>
     <option value="no" <?php if($zt=="no"){echo "selected";} ?> >隐藏</option>   
   </select>
                                      </div>
									  <div class="col-sm-8"> <p class="help-block">隐藏的记录将不会出现在查询结果的流程记录列表中</p></div>
                                  </div>
								  
								  
	  
	  
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">操作时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="czdate"  id="czdate"    onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"  value="<?php echo $czdate;?>"   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择流程发生的时间！将会展示在流程追溯内容和列表中</p></div>
	   </div>
		  
									   
								  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认修改</button>
                                             
                                          </div>
                                      </div>
									  
								  </form>      
                                 </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<?php 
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
////保存编辑//////////////////////////////////////
if($act == "save_edit"){
	
	
	
    $id   = trim($_POST["id"]);
	$lcid   = trim($_POST["lcid"]);
	$txm   = trim($_POST["txm"]);///对应的条码
	$zrr = $_POST['zrr']; //负责人或工号
	$lcsm = $_POST['lcsm']; //流程发生时间
	$czdate = $_POST['czdate']; //操作时间
	$czy = $_POST['czy']; //操作员
	$zt = $_POST['zt'];//状态是启用
  
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  


 ///检测物流码是否存在
  $sql = "select * from tgs_code where txm='".$txm."'";
  $res = mysql_query($sql);
  $arr = mysql_fetch_array($res); 
  if($arr['txm']=="")
	{  
	 echo "<script language='javascript'>layer.msg('物流码不存在', function(){history.go(-1);});</script>";
	 exit;
	}


	      $sql="update tgs_lc  set  txm='$txm',zrr='$zrr',lcid='$lcid',czy='$czy',lcsm='$lcsm',czdate='$czdate',zt='$zt'  where id=$id  limit 1";
	      mysql_query($sql);
	echo "<script language='javascript'>layer.msg('更新成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_lcsy.php';});</script>";
}
 ?>
 
  </body>
</html>
