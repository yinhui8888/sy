<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="zsmb";
$submenu="zslist";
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
	<!--在线排版JS -->
	 <script src="paiban.js"></script>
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
							imageUrl : K('#zsbg').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#zsbg').val(url);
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
////获取编辑证书
if($act == "pb_zs"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_zsmb where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $mbname  = $arr['mbname'];
 $zsbg  = $arr['zsbg'];
 $myzsbg=$cf['site_url'].$zsbg;
 $img_info = getimagesize($myzsbg); ///自动获取上传的证书高和宽

?>
 
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 【<?php echo $mbname ?>】证书模板在线编辑</h3>
            </header>
           <div class="panel-body">
                    
			 <a href="add_zszd.php?act=bl&id=<?php echo $id;?>" class="btn btn-success"  > <i class="icon-th-large"></i> 新增变量</a> 	 
		     <a href="add_zszd.php?act=text&id=<?php echo $id;?>" class="btn btn-info"><i class="icon-font"></i> 新增文字</a>				
             <a href="" class="btn btn-danger"><i class="icon-ok-circle"></i> 保存</a>	
								  
								 
                                 </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	

	
	 <!--在线编辑区 start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
           
           <div class="panel-body" >
                             
			<div class="editzsbox" >
			
			<iframe src="zspaiban.php?act=pb_zs&id=<?php echo $id;?>"  width="<?php echo $img_info[0]; ?>px"  height="<?php echo $img_info[1]; ?>px"   scrolling="no" frameborder="0" name="kj">  </iframe>

</div>


			
			</div>
                            
     </section>
	</div>
	</div>
	
<?php
$sql1="select max(zzhou) from tgs_zszdcs";   //求出层的最大值
$result1=mysql_query($sql1);
$row1=mysql_fetch_row($result1);

?>

<input type="hidden" name="count" value="<?=$row1['id']+1?>" id="count"/>

			
			
		
			
			
			
			
<!--在线编辑区 end -->	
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
 
////删除//////////////////////////////////////

if ($act=='del'){
	$id = $_GET['id'];
	$cid = $_GET['cid'];
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=2){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
mysql_query("delete from tgs_zszdcs  where id=".$id." limit 1");
echo "<script language='javascript'>layer.msg('该元素删除成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='pb_zs.php?act=pb_zs&id=$cid';});</script>";
}

 ?>
 
 
  </body>
</html>
