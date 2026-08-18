<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="admin";
$submenu="editadmin";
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
        K.create('#suyuan', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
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
							imageUrl : K('#admin_pic').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#admin_pic').val(url);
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
////编辑管理员
if($act == "edit_admin"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_admin where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $username  = $arr['username'];
 $oldpw  = $arr['password'];
 $glyxm  = $arr['glyxm'];
 $t_glqx  = $arr['glqx'];
 $admin_pic  = $arr['admin_pic'];
 
?>

   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 修改管理员</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit_admin">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
						         <input type="hidden" name="oldpw"  value="<?php echo $oldpw; ?>" />
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理帐号</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control"  name="username"   style="width:200px;"  value="<?php echo $username; ?>"    readonly >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">登陆后台的帐号                                        </p></div>
                                  </div>
								  		

									
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理密码</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control" name="password"   style="width:200px;"     >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">如果不修改密码，请留空！                                         </p></div>
                                  </div>
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理员姓名</label>
                                      <div class="col-sm-2">
									  
                                          <input type="text" class="form-control" name="glyxm"   style="width:160px;"   value="<?php echo $glyxm; ?>"    placeholder="管理员姓名"  required >
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">管理员的姓名                                        </p></div>
                                  </div>
								  
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理员头像</label>
                                      <div class="col-sm-5">
									  
                                          <input type="text" class="form-control" name="admin_pic"   id="admin_pic"  style="width:420px;"  value="<?php echo $admin_pic; ?>"    placeholder="点击右侧上传按钮重新上传"   >
                                      </div>
									   <div class="col-sm-5">  <input type="button" id="uppic" class="btn btn-success" value="上传头像" /> </div>
                                  </div>
								   <!--如果管理权限非超级管理员，不显示权限设置项-->
								  
								    <?php if($glqx>=2){ ?>
									  <input type="hidden" class="form-control"  name="glqx"   style="width:200px;"  value="<?php echo $t_glqx; ?>"    readonly >
									    <?php }else{ ?>
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理权限</label>
                                      <div class="col-sm-2">
									
									  
									 
									  
									
                                        <select name="glqx" class="form-control"  style="width:160px;" >
  
	<option value="1" <?php if($t_glqx==1){echo "selected";}?>  >超级管理员</option>
	<option value="2"  <?php if($t_glqx==2){echo "selected";}?>>操作员</option>
	<option value="3" <?php if($t_glqx==3){echo "selected";}?> >查看员</option>
    </select>
									
									   
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">选择相应的管理权限                                        </p></div>
                                  </div>
								  			
								   <?php } ?>
								  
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
if($act == "save_edit_admin"){
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:0,time: 3000,shift: -1},function(){location.href='list_admin.php';});</script>";
exit;
} 

    
	
    $id         = $_POST['id'];
	$username    = trim($_POST['username']); //管理员帐号
	
	
	
	if ($_POST['password']==""){	
	$password = $_POST['oldpw'];///如果不填写，就默认老密码
	}else{
	$password    = md5($_POST['password']); //密码
	}
	
	$admin_pic = $_POST['admin_pic']; //头像
    $glyxm = $_POST['glyxm']; //管理员姓名
	$t_glqx = $_POST['glqx']; //管理权限
	
	///检测操作权限(如果非超级管理员，只能修改自己的资料）
	 if ($glqx>=2  and  $username != $_SESSION[Adminname] ){
	 echo "<script language='javascript'>layer.msg('非超级管理员，只能修改自己的资料！。',{icon:0,time: 3000,shift: -1},function(){location.href='list_admin.php';});</script>";
exit;
} 
	
	if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	if($username == "")

	{

	 echo "<script language='javascript'>layer.msg('管理员帐号没有填写！');</script>";
	 exit;

	}
	
	
	

	$sql="update tgs_admin set  username='$username',admin_pic='$admin_pic',password='$password',glyxm='$glyxm',glqx='$t_glqx'  where id=$id  limit 1";
	mysql_query($sql);
	echo "<script language='javascript'>layer.msg('管理员更新成功".$oldpw."！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_admin.php';});</script>";
}
 ?>
 
  </body>
</html>
