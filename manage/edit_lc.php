<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="lcgl";
$submenu="lcfl";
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
	
	 <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="<?php echo $cf['manage_themes']; ?>/js/html5shiv.js"></script>
      <script src="<?php echo $cf['manage_themes']; ?>/js/respond.min.js"></script>
    <![endif]-->
	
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
   
 
  <?php 
////编辑产品
if($act == "edit"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_lcfl where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $lcname  = $arr['lcname'];
 $paixi  = $arr['paixi'];
 $zt  = $arr['zt'];
?>
 <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
?>
<!--易排版引导 -->
 
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 修改流程类别</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程类别名称</label>
                                      <div class="col-sm-3">
<input type="text" class="form-control" name="lcname"  value="<?php echo $lcname?>"  <?php if($id==1 || $id==2 ||  $id==3  ||  $id==4){echo "readonly";}?> >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">流程类别名称</p></div>
                                  </div>
								  
								 
								 
								 
								  
								      <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程类别排序</label>
                                      <div class="col-sm-2">
									  
                                          <input type="text" class="form-control" name="paixi"  onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')"  value="<?php echo $paixi?>"  required   >
                                      </div>
									  <div class="col-sm-8"> <p class="help-block">流程编辑时，选择流程类别时的排序，越大越后面</p></div>
                                  </div>
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">流程类别排序</label>
                                      <div class="col-sm-2">
									  
                                        <select name="zt" class="form-control" id="zt"  >
										   <option value="yes" <?php  if($zt=="yes"){echo "Selected";} ?> >启用</option>
     <option value="no" <?php  if($zt=="no"){echo "Selected";} ?> >禁用</option>   
    
   </select>
                                      </div>
									  <div class="col-sm-8"> <p class="help-block">禁用的类别将不会出现在流程编辑的下拉列表中</p></div>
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
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.nicescroll.js" type="text/javascript"></script>

    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/jquery.dcjqaccordion.2.7.js"></script>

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
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
	
       $id         = $_POST['id'];
	   $lcname   = trim($_POST["lcname"]);
	   $paixi       = $_POST["paixi"];
	   $zt       = $_POST["zt"];
	   $adddate   =date('Y-m-d H:i:s'); 
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	  	if($lcname == "")

	{

	 echo "<script language='javascript'>layer.msg('名称没有填写！');</script>";
	 exit;

	}
	

$sql = "select * from tgs_lcfl where lcname='".$lcname."' limit 1";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>1){

	  echo "<script language='javascript'>layer.msg('流程分类有重复!', function(){});</script>";

	  exit;

	}


	      $sql="update tgs_lcfl  set  lcname='$lcname',paixi='$paixi',adddate='$adddate',zt='$zt' where id=$id  limit 1";
	      mysql_query($sql);
	echo "<script language='javascript'>layer.msg('更新成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_lc.php';});</script>";
}
 ?>
 
  </body>
</html>
