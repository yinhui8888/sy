<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="cpgl";
$submenu="editcp";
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
<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#cpms', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false,
				allowFileManager : true
        });
});
		</script>
<script>
			KindEditor.ready(function(K) {
				var editor = K.editor({
				uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
                allowFileManager : true
				});
				K('#uppic').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic').val(url);
								editor.hideDialog();
							}
						});
					});
				});
				K('#uppic2').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic2').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic2').val(url);
								editor.hideDialog();
							}
						});
					});
				});	
K('#uppic3').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic3').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic3').val(url);
								editor.hideDialog();
							}
						});
					});
				});
K('#uppic4').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic4').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic4').val(url);
								editor.hideDialog();
							}
						});
					});
				});				
			});
		</script>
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
if($act == "edit_pro"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_pro where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $pro_name  = $arr['pro_name'];
 $cpbh  = $arr['cpbh'];
 $cptxm  = $arr['cptxm'];
 $cpms  = $arr['cpms'];
 $cppic  = $arr['cppic'];
 $cppic2  = $arr['cppic2'];
 $cppic3  = $arr['cppic3'];
 $cppic4  = $arr['cppic4'];
?>
 <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
?>
<!--易排版引导 -->
  <div class="epp"><a href="http://y.ewsaas.com" target="_blank" >
    <image src="images/epp.png"></a></div>
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 修改产品</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit_pro">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品名称</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control" name="pro_name"  value="<?php echo $pro_name?>"   >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">输入产品的名称</p></div>
                                  </div>
								  
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品编号</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control" name="cpbh"   value="<?php echo $cpbh ?>" >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">产品编号，方便查询。不能有重复</p></div>
                                  </div>
								  
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品条形码</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control" name="cptxm"   value="<?php echo $cptxm ?>" >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">产品条形码，不能有重复</p></div>
                                  </div>
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品主图</label>
                                      <div class="col-sm-4">
									  <input type="text" id="cppic" class=" form-control"  name="cppic"  value="<?php echo $cppic ?>" style="width:100%;" >
                                   
                                      </div>
									   <div class="col-sm-1">  <input type="button" id="uppic" class="btn btn-primary" value="选择主图" /> </div>
									 <div class="col-sm-3"> <p class="help-block">产品的主图,展示在产品列表中！</p> </div>
                                </div>
								
								
								 
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">全屏轮翻图一</label>
                                      <div class="col-sm-4">
									  <input type="text" id="cppic2" class=" form-control"  name="cppic2"  value="<?php echo $cppic2 ?>" style="width:100%;" >
                                   
                                      </div>
									   <div class="col-sm-1">  <input type="button" id="uppic2" class="btn btn-success" value="选择图片" /> </div>
									 <div class="col-sm-3"> <p class="help-block">1920*800比例，全部留空则不显示！</p> </div>
                                </div>
								 
								 
								 
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">全屏轮翻图二</label>
                                      <div class="col-sm-4">
									  <input type="text" id="cppic3" class=" form-control"  name="cppic3"  value="<?php echo $cppic3 ?>" style="width:100%;" >
                                   
                                      </div>
									   <div class="col-sm-1">  <input type="button" id="uppic3" class="btn btn-success" value="选择图片" /> </div>
									 <div class="col-sm-3"> <p class="help-block">1920*800比例，全部留空则不显示！</p> </div>
                                </div>
								 
								 
								 
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">全屏轮翻图三</label>
                                      <div class="col-sm-4">
									  <input type="text" id="cppic4" class=" form-control"  name="cppic4"  value="<?php echo $cppic4 ?>" style="width:100%;" >
                                   
                                      </div>
									   <div class="col-sm-1">  <input type="button" id="uppic4" class="btn btn-success" value="选择图片" /> </div>
									 <div class="col-sm-3"> <p class="help-block">1920*800比例，全部留空则不显示！</p> </div>
                                </div>
								 
								 
								  
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品详细描述</label>
                                      <div class="col-sm-10">
                                     
										
										<textarea  name="cpms" id="cpms"  style="width:680px;height:600px;"><?php echo $cpms; ?></textarea>

                                      </div>
								     </div>
								  	  
								  
									   
								  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认修改产品</button>
                                             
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
////保存编辑的产品//////////////////////////////////////
if($act == "save_edit_pro"){
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
	
       $id         = $_POST['id'];
	   $pro_name   = trim($_POST["pro_name"]);
	   $cpbh       = $_POST["cpbh"];
	   $cptxm       = $_POST["cptxm"];
	   $cpms       = $_POST["cpms"];
	   $cppic      = trim($_POST["cppic"]);
	   $cppic2 = trim($_POST['cppic2']); //产品的图片二
	  $cppic3 = trim($_POST['cppic3']); //产品的图片三
	  $cppic4 = trim($_POST['cppic4']); //产品的图片四
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	  	if($pro_name == "")

	{

	 echo "<script language='javascript'>layer.msg('产品名称没有填写！');</script>";
	 exit;

	}
	
if($cpms == "")

	{

	 echo "<script language='javascript'>layer.msg('还没有对产品进行描述！');</script>";
	 exit;

	}
$sql = "select * from tgs_pro where cpbh='".$cpbh."' limit 1";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>1){

	  echo "<script language='javascript'>layer.msg('产品编号有重复!', function(){});</script>";

	  exit;

	}
$sql = "select * from   tgs_pro   where  cptxm='".$cptxm."'  or cpbh='".$cpbh."' ";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>1){

	  echo "<script language='javascript'>layer.msg('产品条码有重复!', function(){history.back(-1);});</script>";

	  exit;

	}

	      $sql="update tgs_pro set  pro_name='$pro_name',cpbh='$cpbh',cptxm='$cptxm',cppic='$cppic',cpms='$cpms',cppic2='$cppic2',cppic3='$cppic3',cppic4='$cppic4'  where id=$id  limit 1";
	      mysql_query($sql);
	echo "<script language='javascript'>layer.msg('产品更新成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_cp.php';});</script>";
}
 ?>
 
  </body>
</html>
