<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="lcgl";
$submenu="add_lcfl";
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

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" />
	
	
	
	<!--弹窗JS -->
	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery-1.9.1.min.js"></script>
<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>
<!--可视网页编辑器 -->
<script charset="utf-8" src="editor/kindeditor.js"></script>
<script charset="utf-8" src="editor/lang/zh_CN.js"></script>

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
 
   <!--add start -->
   <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
  }
?>
     <div class="row">
	<div class="col-lg-12">
	<div class="alert alert-danger fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong>注意：</strong> 系统自带了<b>[装箱]  [取消装箱]</b> <b>[发货]  [退货/取消发货] </b>流程类别，在装箱和发货操作时会自动录入相关流程。系统自带流程可以修改排序和状态，但不能删除。
                              </div>
         <section class="panel">
            <header class="panel-heading">
            <h3>新增流程类别</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save">
                             
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程类别</label>
                                      <div class="col-sm-4">
									  
                                          <input type="text" class="form-control" name="lcname"  placeholder="如：原料入库"  required  >
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">流程类别名称</p></div>
                                  </div>
								  
								  
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程类别排序</label>
                                      <div class="col-sm-2">
									  
                                          <input type="text" class="form-control" name="paixi"  onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')"   required   >
                                      </div>
									  <div class="col-sm-8"> <p class="help-block">流程编辑时，选择流程类别时的排序，越大越后面</p></div>
                                  </div>
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程状态</label>
                                      <div class="col-sm-2">
									  
                                        <select name="zt" class="form-control" id="zt"  >
     <option value="yes">启用</option>
     <option value="no">禁用</option>   
   </select>
                                      </div>
									  <div class="col-sm-8"> <p class="help-block">禁用的类别将不会出现在流程编辑的下拉列表中</p></div>
                                  </div>
								  
								  
								  
	  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认新增</button>
                                             
                                          </div>
                                 </div>
									  
			  </form>      
            </div>
								 
								 
								 
							 
                             
     </section>
	</div>
	</div>
	<!--add end -->
	
   </section>
   </section>
   </section>  
      
 <!-- js placed at the end of the document so the pages load faster -->
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.js"></script>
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

/////保存

if($act == "save")
{

    $lcname    = trim($_POST['lcname']); 
	$paixi    = trim($_POST['paixi']); 
	$zt    = trim($_POST['zt']); 
    $adddate   =date('Y-m-d H:i:s'); 

//开始对写入进行判断 


	if($lcname == "")

	{

	 echo "<script language='javascript'>layer.msg('类别名不能为空！');</script>";
	 exit;

	}
	
if($paixi == "")

	{

	 echo "<script language='javascript'>layer.msg('请填写排序！');</script>";
	 exit;

	}

$sql = "select * from tgs_lcfl where lcname='".$lcname."' limit 1";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>0){

	  echo "<script language='javascript'>layer.msg('流程类别名有重复!', function(){});</script>";

	  exit;

	}
	
	$sql = "insert into tgs_lcfl set  lcname='".$lcname."',paixi='".$paixi."',adddate='".$adddate."',zt='".$zt."'";
	   mysql_query($sql);
	echo "<script language='javascript'>layer.msg('操作成功！',{icon:1,time: 2000,shift: -1});</script>";
	exit;

}
?>
 
  </body>
</html>
