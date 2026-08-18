<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="admin";
$submenu="addadmin";
$act = $_GET["act"];
?>
<!DOCTYPE html>
<html lang="zh">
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

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />

	<link href="<?php echo $cf['manage_themes'] ?>/css/jquery.searchableSelect.css" rel="stylesheet" type="text/css">
	
    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/style-responsive.css" rel="stylesheet" />
	
	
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
 
   <!--add start -->
   <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
  }
?>
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>新增管理员</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_admin">
                           
						 
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理帐号</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control" name="username"   style="width:200px;" placeholder="后台登陆的帐号"  required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">填写登陆后台的帐号                                        </p></div>
                                  </div>
								  		

									
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理密码</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control" name="password"   style="width:200px;" placeholder="后台登陆的密码"  required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">填写登陆后台的密码                                         </p></div>
                                  </div>
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理员姓名</label>
                                      <div class="col-sm-2">
									  
                                          <input type="text" class="form-control" name="glyxm"   style="width:160px;" placeholder="管理员姓名"  required >
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">填写管理员的姓名                                        </p></div>
                                  </div>
								  
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理员头像</label>
                                      <div class="col-sm-5">
									  
                                          <input type="text" class="form-control" name="admin_pic"   id="admin_pic"  style="width:420px;" placeholder="点击右侧上传按钮上传"   >
                                      </div>
									   <div class="col-sm-5">  <input type="button" id="uppic" class="btn btn-success" value="上传头像" /> </div>
                                  </div>
								  
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理权限</label>
                                      <div class="col-sm-2">
									  
                                        <select name="glqx" class="form-control"  style="width:160px;" >
  
	<option value="1" >超级管理员</option>
	<option value="2" >操作员</option>
	<option value="3" >查看员</option>
    </select>
									   
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">选择管理权限                                        </p></div>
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
    
    <script src="<?php echo $cf['manage_themes'] ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.nicescroll.js" type="text/javascript"></script>

    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/jquery.dcjqaccordion.2.7.js"></script>

  <!--custom switch-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/bootstrap-switch.js"></script>
  <!--custom tagsinput-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.tagsinput.js"></script>
  <!--custom checkbox & radio-->
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/ga.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/date.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/ckeditor/ckeditor.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
  <script src="<?php echo $cf['manage_themes'] ?>/js/respond.min.js" ></script>


  <!--common script for all pages-->
    <script src="<?php echo $cf['manage_themes'] ?>/js/common-scripts.js"></script>

  <!--script for this page-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/form-component.js"></script>
  

<?php

/////保存
////权限

if($act == "save_admin")
{
	
	 if ($glqx>=2){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！',{icon:0,time: -1,shift: -1});</script>";
exit;
} 


    $username    = trim($_POST['username']); //管理员帐号
	$password    = md5($_POST['password']); //密码
	$admin_pic = $_POST['admin_pic']; //头像
    $glyxm = $_POST['glyxm']; //管理员姓名
	$glqx = $_POST['glqx']; //管理权限
	
//开始对写入进行判断 

	
if($username == "")

	{

	 echo "<script language='javascript'>layer.msg('登陆帐号不能为空！');</script>";
	 exit;

	}

	
if($password == "")

	{

	 echo "<script language='javascript'>layer.msg('登陆密码不能为空！');</script>";
	 exit;

	}
	
 if(strlen($password)<4){

			   echo "<script language='javascript'>layer.msg('密码长度不能小于4位数！');</script>";

			   exit;

		   }

  $sql = "select * from tgs_admin where username='".$username."' limit 1";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>0){

	  echo "<script language='javascript'>layer.msg('登陆帐号有重复，请修改后填写!', function(){});</script>";

	  exit;

	}	

    mysql_query("insert into tgs_admin  set  username='".$username."' ,password='".$password."' ,glyxm='".$glyxm."' ,glqx='".$glqx."' ,admin_pic='".$admin_pic."' ");
   
	echo "<script language='javascript'>layer.msg('恭喜，管理员增加成功！',{icon:1,time: 2000,shift: -1});</script>";
	exit;

}
?>

  </body>
</html>
