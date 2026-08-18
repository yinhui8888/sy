<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="zx";
$act = $_GET["act"];
if($act=="edit_min"){$submenu="box_min";}
if($act=="edit_big"){$submenu="box_big";}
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
	<!--日期插件JS -->
<script src="<?php echo $cf['manage_themes']; ?>/laydate/laydate.js"></script>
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
////编辑装小箱
if($act == "edit_min"){ 

 $id  = $_GET['id'];
 $sql = "select * from tgs_box where id=".$id."  and  zxclass='min' limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $oldtxm  = $arr['txm'];
 $box  = $arr['box'];
 $zxdate  = $arr['zxdate'];
 $oldtxms =str_replace(";","\r\n",$oldtxm);///将原有物流码转换成一行一行显示
?>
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
            <h3> 修改产品装小箱</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_min">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" >
								  <input type="hidden" name="oldtxms" id="oldtxms" value="<?php echo $oldtxm; ?>" >
								    <input type="hidden" name="oldbox" id="oldbox" value="<?php echo $box; ?>" >
									 <input type="hidden" name="olddate" id="olddate" value="<?php echo $zxdate; ?>" >
								 		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" >
		
		
						
								  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入物流码</label>
		
      
	    <div class="col-sm-4">
       <textarea  cols="20" rows="5"   class="form-control"  name="txm"   required ><?php echo $oldtxms;?></textarea>
		
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">录入物流码，支持扫描枪!</span></p></div>
	   </div>
	   
	  
	  
	 
		
	  
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">小箱条码</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="minbox"  value="<?php echo $box;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">录入小箱条码!支持扫描枪。</p></div>
	   </div>
		
		
	
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">装箱时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="zxdate"   onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"   value="<?php echo $zxdate;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择装箱时间。</p></div>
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




 <?php 
////编辑小箱装入大箱
if($act == "edit_big"){ 

 $id  = $_GET['id'];
 $sql = "select * from tgs_box where id=".$id."  and  zxclass='big' limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $oldtxm  = $arr['txm'];
 $box  = $arr['box'];
 $zxdate  = $arr['zxdate'];
 $oldtxms =str_replace(";","\r\n",$oldtxm);///将原有小箱码转换成一行一行显示
?>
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
            <h3> 修改大箱装小箱</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_big">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" >
								  <input type="hidden" name="oldtxms" id="oldtxms" value="<?php echo $oldtxm; ?>" >
								    <input type="hidden" name="oldbox" id="oldbox" value="<?php echo $box; ?>" >
									 <input type="hidden" name="olddate" id="olddate" value="<?php echo $zxdate; ?>" >
								 		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" >
		
		
						
								  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入小箱条码</label>
		
      
	    <div class="col-sm-4">
       <textarea  cols="20" rows="5"   class="form-control"  name="txm"   required ><?php echo $oldtxms;?></textarea>
		
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">录入小箱条码，支持扫描枪!</span></p></div>
	   </div>
	   
	  
	  
	 
		
	  
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">大箱条码</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="bigbox"  value="<?php echo $box;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">录入大箱条码!支持扫描枪。</p></div>
	   </div>
		
		
	
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">装箱时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="zxdate"   onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"   value="<?php echo $zxdate;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择装箱时间。</p></div>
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
////保存编辑装小箱//////////////////////////////////////
if($act == "save_min"){
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
	
		$id         = $_POST['id'];
		$txm = str_replace("\r\n",";",trim($_POST["txm"]));////过滤掉所有空格,并替换成;
		$txms = explode(";",$txm); ///将每行转换成数组
		$box = $_POST['minbox']; //小箱条码
		$zxdate = $_POST['zxdate']; //操作时间
		$czy = $_POST['czy']; //操作员
		$zxm = "修改产品装箱，外箱码: ".$_POST['minbox']; //操作记录
		
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	  
	  	if($txm == "")

	{

	 echo "<script language='javascript'>layer.msg('请输入或扫描物流码！');</script>";
	 exit;

	}
	
	if($box == "")

	{

	 echo "<script language='javascript'>layer.msg('请输入小箱条码！');</script>";
	 exit;

	}
	
   /////分析修改前的防伪码状态	 
$mytxm =str_replace(";","\r\n",$_POST['oldtxms']);
$myoldtxms = explode("\r\n",$mytxm);

if (count($myoldtxms)>0){
	for($d=0;$d<count($myoldtxms);$d++){
		
	 mysql_query("update tgs_code  set   zbox='no'  where  txm='".$myoldtxms[$d]."' ");	
		
	}
} 
 
 mysql_query("update  tgs_box  set   box='0',zxdate='".$zxdate."',txm='0' ,zxclass='min' where id='".$id."' "); 
////分析小箱码是否已经存在 
  $sql = "select * from tgs_box where box='".$box."' limit 1";

	$res = mysql_query($sql);

	$arr = mysql_fetch_array($res);

	if(mysql_num_rows($res)>0){
        mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='min' where id='".$id."' "); 	
	  echo "<script language='javascript'>layer.msg('小箱码有重复!', function(){history.back(-1);});</script>";

	  exit;

	}
////小箱码重复检测结束 
	
	///开始写入数据
 if(count($txms)>0){
	  $countchk = count($txms);

		for($i=0;$i<$countchk;$i++)  

		{  
			
 
 ///检测物流码是否存在
  $sql = "select * from tgs_code where txm='".trim($txms[$i])."' limit 1";
  $res = mysql_query($sql);
  $arr = mysql_fetch_array($res); 
  if(mysql_num_rows($res)<= 0){	
      mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='min' where id='".$id."' "); 	
	 echo "<script language='javascript'>layer.msg('物流码".$txms[$i]."不存在',{icon:2,time: 2000,shift: -1}, function(){history.back(-1);});</script>";
	 exit;
	}	
	
////检测防伪码是否启用了
	 $sql = "select * from tgs_code where txm='".trim($txms[$i])."' limit 1";
  $res = mysql_query($sql);
  $arr = mysql_fetch_array($res); 
  if($arr['qiyong']=="no"){	
   mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='min' where id='".$id."' "); 	
	 echo "<script language='javascript'>layer.msg(' ".$txms[$i]." 对应的防伪码未启用，请先启用！', function(){history.back(-1);});</script>";
	 exit;
	}
	
	
////检测是否已装箱	
	$sql = "select * from tgs_box  order by id desc";
  $res = mysql_query($sql);
  while($arr = mysql_fetch_array($res)){ 
  $xtxm= explode(";",$arr['txm']);
  if(in_array(trim($txms[$i]),$xtxm)){	
     
	 mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='min' where id='".$id."' "); 	
	 echo "<script language='javascript'>layer.msg('装箱失败,物流码".trim($txms[$i])."已装过箱！', function(){history.back(-1);});</script>";
	 exit;
	}		
  } 
///同步更新防伪码状态	
mysql_query("update tgs_code  set   zbox='yes' where txm='".$txms[$i]."' ");	

		} 
//////////////////////////////////		

 }

  mysql_query("update  tgs_box   set  box='".$box."',zxdate='".$zxdate."',txm='".$txm."' ,zxclass='min' where id='".$id."' ");
  mysql_query("insert  into  tgs_box_log   set  zxm='<span class=green>".$zxm."</span>',zxdate='".$zxdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");
 echo "<script language='javascript'>layer.msg('修改装箱成功！',{ icon:1,time: 2000,shift: -1}, function(){location.href='list_box.php';});</script>";


}
 ?>
 
 
 
 
 
 
 
  <?php 
 ///////////////////////
 ///////////////////////////////////////
 /////////////////////////////////////////////////////
 ///////////////////////////////////////////////////////////////////////////////
////保存编辑大箱装小箱////////////////////////////////////////////////////////////////////
if($act == "save_big"){
	
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
	
		$id         = $_POST['id'];
		$txm = str_replace("\r\n",";",trim($_POST["txm"]));////过滤掉所有空格,并替换成;
		$txms = explode(";",$txm); ///将每行转换成数组
		$box = $_POST['bigbox']; //大箱条码
		$zxdate = $_POST['zxdate']; //操作时间
		$czy = $_POST['czy']; //操作员
		$zxm = "修改大箱装小箱，大箱码: ".$_POST['bigbox']; //操作记录
		

		
	   if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，修改失败!');</script>";
			   exit;
	  }
	  
	  
	  	if($txm == "")

	{

	 echo "<script language='javascript'>layer.msg('请输入或扫描小箱码！');</script>";
	 exit;

	}
	
	if($box == "")

	{

	 echo "<script language='javascript'>layer.msg('请输入大箱条码！');</script>";
	 exit;

	}
	
	
mysql_query("update  tgs_box  set   box='0',zxdate='".$zxdate."',txm='0' ,zxclass='big' where id='".$id."' "); 	
////分析大箱码是否已经在 
  $sql = "select * from tgs_box where box='".$box."' limit 1";
	$res = mysql_query($sql);
	$arr = mysql_fetch_array($res);
	if(mysql_num_rows($res)>0){  
	 mysql_query("update  tgs_box  set   box='<span class=green>".$_POST['oldbox']."</span>',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='big' where id='".$id."' "); 	
	  echo "<script language='javascript'>layer.msg('大箱码有重复!', function(){history.back(-1);});</script>";
	  exit;

	}
////大箱码重复检测结束		
	///开始写入数据
 if(count($txms)>0){
	  $countchk = count($txms);

		for($i=0;$i<$countchk;$i++)  

		{  
			
 
 		 ///检测小箱码是否存在
  $sql = "select * from tgs_box where box='".trim($txms[$i])."' limit 1";
  $res = mysql_query($sql);
  $arr = mysql_fetch_array($res); 
  if(mysql_num_rows($res)<= 0){	
     mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='big' where id='".$id."' "); 	
	 echo "<script language='javascript'>layer.msg('小箱码:".$txms[$i]." 不存在!', function(){history.back(-1);});</script>";
	 exit;
	}	
	
////检测小箱码是否已装过箱	
	$sql = "select * from tgs_box  order by id desc";
  $res = mysql_query($sql);
  while($arr = mysql_fetch_array($res)){
  $xtxm= explode(";",$arr['txm']);
  if(in_array(trim($txms[$i]),$xtxm)){	
	mysql_query("update  tgs_box  set   box='".$_POST['oldbox']."',zxdate='".$_POST['olddate']."',txm='".$_POST['oldtxms']."' ,zxclass='big' where id='".$id."' "); 	
	 echo "<script language='javascript'>layer.msg('装箱失败,小箱码".trim($txms[$i])."已装过箱！', function(){history.back(-1);});</script>";
	 exit;
	}	
  }
 	
   ///////////FOR循环结束
	}
/////if写入结束
 }
   mysql_query("update  tgs_box   set  box='".$box."',zxdate='".$zxdate."',txm='".$txm."' ,zxclass='big' where id='".$id."' ");
  mysql_query("insert  into  tgs_box_log   set  zxm='<span class=green>".$zxm."</span>',zxdate='".$zxdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");
 echo "<script language='javascript'>layer.msg('修改装箱成功！',{ icon:1,time: 2000,shift: -1}, function(){location.href='list_box_big.php';});</script>";
 //////保存结束
}
 ?>
 
  </body>
</html>
