<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="zx";
$submenu="box_min";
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
							$sql = mysql_query("SELECT * FROM  tgs_admin  where username='".$_SESSION[Adminname]."' limit 1 ");
                            $arr = mysql_fetch_array($sql);
							$glyxm  = $arr['glyxm'];
							$box_min  = genRandomString(18,4);
							?>
 
 
 <!--修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">

         <section class="panel">
            <header class="panel-heading">
			
            <h3>产品单个装箱
			
			</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post"  action="?act=add" >
		
		
							
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		
		
								  
		
	  
	  	 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入物流码</label>
		
      
	    <div class="col-sm-4">
       <textarea  cols="20" rows="5"   class="form-control"   name="txm"    placeholder="支持批量单个产品装箱，一行一个，回车换行 "   required ></textarea>
		
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">录入物流码，支持扫描枪扫码录入!</span></p></div>
	   </div>
	   
	  
	  
	 
		
	 
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">小箱条码</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control"  name="minbox"   id="minbox"    placeholder="扫描或输入外箱条码"  required   >
       </div>
	   
	   <div class="col-sm-7">
	   <input  type="button" class="btn btn-info " value="随机生成" onClick="newminbox();"> 
	</div>
	   </div>
		
		
   <script>
function newminbox()
	{
		$("#minbox").val("<?php echo genRandomString(18,4) ?>");

	}
</script>
	
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">装箱时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="zxdate"   onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"   value="<?php echo date('Y-m-d H:i:s');?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择装箱时间。</p></div>
	   </div>
	  
	 

	  
	     <div class="form-group">
         <div class="col-lg-offset-2 col-lg-10">
        <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认操作</button>
        </div>
        </div>
	  
	</form> 	 
		 

     </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<!-- end --> 
 
 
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
 
/////保存新增
if($act == "add")
{
	
  
 
  $txm = str_replace("\r\n",";",trim($_POST["txm"]));////过滤掉所有空格,并替换成;
  $txms = explode(";",$txm); ///将每行转换成数组
  $box = trim($_POST['minbox']); //小箱条码
  $zxdate = $_POST['zxdate']; //操作时间
  $czy = $_POST['czy']; //操作员
  $zxm = "产品装箱，外箱码: ".$_POST['minbox']; //操作记录
  $lcsm="产品装箱，装入外箱码为:".$box."的箱内";///流程记录说明
  
   if($box==""){
  echo "<script language='javascript'>layer.msg('小箱码还没有填写!', function(){history.back(-1);});</script>";
}

  ////检测小箱码是否有重复  
  $dsql = "select * from  tgs_box   where  box='".$box."'   limit 1";
	$dres = mysql_query($dsql);
	$arr = mysql_fetch_array($dres);
	if(mysql_num_rows($dres)>0){     
	  echo "<script language='javascript'>layer.msg('小箱条码有重复!', function(){history.back(-1);});</script>";
	  exit;
	}
 /////小箱码检测结束 
  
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
	 echo "<script language='javascript'>layer.msg('物流码 ".trim($txms[$i])." 不存在', function(){});</script>";
	 exit;
	}

  if($arr['qiyong']=="no"){	
	 echo "<script language='javascript'>layer.msg(' ".$txms[$i]." 对应的防伪码未启用，请先启用！', function(){});</script>";
	 exit;
	}	
 if($arr['fahuo']=="yes"){	
	 echo "<script language='javascript'>layer.msg('装箱失败：物流码 ".$txms[$i]." 已经发货!', function(){});</script>";
	 exit;
	}
	
	$sql = "select * from tgs_box  order by id desc";
  $res = mysql_query($sql);
  while($arr = mysql_fetch_array($res)){ 
  $xtxm= explode(";",$arr['txm']);
  if(in_array(trim($txms[$i]),$xtxm)){	
	 echo "<script language='javascript'>layer.msg('装箱失败,物流码".trim($txms[$i])."已装过箱！', function(){});</script>";
	 exit;
	}		
  }
mysql_query("update tgs_code  set   zbox='yes' where txm='".$txms[$i]."' ");	
/////将发货记录写入流程记录中
  mysql_query("insert  into  tgs_lc  set   lcid = '1' ,czy='".$czy."' ,czdate='".$zxdate."',txm='".trim($txms[$i])."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");	
	
		} 
 }
  mysql_query("insert  into  tgs_box   set  box='".$box."',zxdate='".$zxdate."',txm='".$txm."' ,zxclass='min' ");
  mysql_query("insert  into  tgs_box_log   set  zxm='".$zxm."',zxdate='".$zxdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");
  
 echo "<script language='javascript'>layer.msg('装箱成功！',{ icon:1,time: 2000,shift: -1}, function(){});</script>";


}

?>

  </body>
</html>
