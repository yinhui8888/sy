<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="sygl";
$submenu="add_sy";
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
				filterMode: false,
				allowFileManager : true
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
  
     <div class="row">
	<div class="col-lg-12">
	<div class="alert alert-success fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong>友情提示：</strong> 溯源跟流程记录基本类似，如果需要精准记录每个产品的走向，推荐使用流程记录，如果是一批产品调用同一个溯源信息，推荐使用溯源实例。比如某果园同一品种的苹果，只需要使用同一个溯源实例展示即可，极大的方便了操作。
                              </div>
         <section class="panel">
		 
            <header class="panel-heading">
			
            <h3>新增溯源实例</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_sy">
                            <?php   
							$sql = mysql_query("SELECT * FROM  tgs_admin  where username='".$_SESSION[Adminname]."' limit 1 ");
                            $arr = mysql_fetch_array($sql);
							$glyxm  = $arr['glyxm'];
							?>
                        <?php 
					    ///将溯源内容分配一个独一无二的ID,命名为变量$CID
						$cid  = "SID".genRandomString(12,0);
	                   
						 ?> 
						 
							<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
							<input type="hidden" name="add_date"  value="<?php echo date('Y-m-d H:i:s');?>" />
							<!-- 将溯源ID分配给表单SID-->
							<input type="hidden" name="sid"  value="<?php echo $cid;?>" >
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">溯源实例名称</label>
                                      <div class="col-sm-4">
									  
                                          <input type="text" class="form-control" name="name"   style="width:360px;" placeholder="仅显示在列表中，方便维护管理"  required >
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">填写溯源实例名称，仅作分类识别之用                                        </p></div>
                                  </div>
								  		
						  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">溯源实例内容</label>
                                      <div class="col-sm-8">
                                     
										<textarea  name="suyuan"  id="suyuan" style="width:680px;height:600px;"></textarea>

                                      </div>
									  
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

/////保存溯源内容
////权限
 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 

if($act == "save_sy")
{

    $name    = trim($_POST['name']); //名称
	$sid    = $_POST['sid']; //溯源内容识别号
    $suyuan = $_POST['suyuan']; //溯源内容
	$add_date = $_POST['add_date']; //增加时间
	$czy = $_POST['czy']; //操作员
	$czmx = "新增名称为<span class=red >".$name."</span>的溯源信息"; //操作原因
	
//开始对写入进行判断 

	
if($name == "")

	{

	 echo "<script language='javascript'>layer.msg('溯源名称没有填写！');</script>";
	 exit;

	}

	
if($suyuan == "")

	{

	 echo "<script language='javascript'>layer.msg('还没有填写溯源内容！');</script>";
	 exit;

	}

	

    mysql_query("insert into tgs_suyuan  set  name='".$name."' ,sid='".$sid."' ,suyuan='".$suyuan."' ,add_date='".$add_date."' ,czy='".$czy."' ");
    mysql_query("insert  into   tgs_hissy   set    czmx = '".$czmx."' ,czy='".$czy."' ,czdate='".$add_date."' ");
	echo "<script language='javascript'>layer.msg('恭喜，溯源增加成功！',{icon:1,time: 2000,shift: -1});</script>";
	exit;

}
?>
 
  </body>
</html>
