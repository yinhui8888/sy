<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="sygl";
$submenu="list_suyuan";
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

	<link href="<?php echo $cf['manage_themes'] ?>/css/jquery.searchableSelect.css" rel="stylesheet" type="text/css">
	
    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" />
	
	 <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="<?php echo $cf['manage_themes']; ?>/js/html5shiv.js"></script>
      <script src="<?php echo $cf['manage_themes']; ?>/js/respond.min.js"></script>
    <![endif]-->
	
	
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery-1.11.1.min.js"></script>

    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.searchableSelect.js"></script>
	
<!--弹窗JS -->

<script src="<?php echo $cf['manage_themes'] ?>/layer/layer.js"></script>
<!--可视网页编辑器 -->
<script charset="utf-8" src="editor/kindeditor.js"></script>
<script charset="utf-8" src="editor/lang/zh_CN.js"></script>
<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#suyuan', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false,
				allowFileManager : true
        });
});
		</script>
		


</head>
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
////编辑溯源
if($act == "edit_suyuan"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_suyuan where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $name  = $arr['name'];
 $suyuan  = $arr['suyuan'];
 $sid  = $arr['sid'];
 $czy  = $arr['czy'];
 $add_date  = $arr['add_date'];
?>

<!--易排版引导 -->
  <div class="epp"><a href="http://y.ewsaas.com" target="_blank" >
    <image src="images/epp.png"></a></div>
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 修改溯源实例</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit_sy">
                            	<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
							<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" />
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
								 <input type="hidden" name="sid"  value="<?php echo $sid;?>" >
								  
								
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">溯源实例名称</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control" name="name"  value="<?php echo $name?>"   >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">填写溯源实例名称，仅作分类识别之用</p></div>
                                  </div>
								  
			 
								 
								  
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">详细描述</label>
                                      <div class="col-sm-10">
                                     
												<textarea  name="suyuan" id="suyuan" style="width:680px;height:600px;"><?php echo $suyuan; ?></textarea>

                                      </div>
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
if($act == "save_edit_sy"){
	
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
	
       $id         = $_POST['id'];
	   $name   = trim($_POST["name"]);
	   $suyuan       = $_POST["suyuan"];	 
       $sid  = $_POST['sid'];
       $czy  = $_POST['czy'];
       $add_date  = $_POST['add_date'];
	   $czmx = "更新名称：<span class=red>".$name."</span>的溯源信息"; //操作原因
	  
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	  	if($name == "")

	{

	 echo "<script language='javascript'>layer.msg('溯源实例名称没有填写！');</script>";
	 exit;

	}
	
if($suyuan == "")

	{

	 echo "<script language='javascript'>layer.msg('还没有填写溯源实例内容！');</script>";
	 exit;

	}


	      $sql="update tgs_suyuan set  name='$name',sid='$sid',suyuan='$suyuan',add_date='$add_date',czy='$czy' where id=$id  limit 1";
	      mysql_query($sql);
          mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
	echo "<script language='javascript'>layer.msg('溯源更新成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_suyuan.php';});</script>";
}
 ?>
 
  </body>
</html>
