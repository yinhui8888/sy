<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="lcgl";
$submenu="edit_lcsy";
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
							?>
 
 
 <!--修改-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
	<div class="alert alert-success fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong>友情提示：</strong> 通过流程记录用户可以查看到详细的生产流程记录信息。操作员或经销商通过后台将每个流程按物流码录入，系统会根据物流码自动显示在对应的防伪码查询结果页面。
                              </div>
         <section class="panel">
            <header class="panel-heading">
			
            <h3>录入流程记录</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=add" >
		
		
							
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		
		
								  
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择流程类别</label>
        <div class="col-sm-3">
       <select name="sid" id="s001" >
   <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_lcfl where zt='yes' order by paixi  ");
     while($row = mysql_fetch_array($ew802))
     {
   $lcname = $row['lcname'];
   $sid = $row['id'];
	?>
	<option value="<?php echo $sid; ?>"><?php echo $lcname; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s001').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	 <div class="col-sm-7"> <p class="help-block red">请正确选择流程分类名称</p></div>
	   
      </div>
	  
	  	 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">录入物流码</label>
		
      
	    <div class="col-sm-4">
       <textarea  cols="20" rows="5"   class="form-control"  name="txm"   placeholder="一行一个，回车换行 , 支持扫描枪"   required ></textarea>
		
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">录入物流码，支持扫描枪!</span></p></div>
	   </div>
	   
	  
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">流程记录说明</label>
		
      
	    <div class="col-sm-6">
        <input type="text" class="form-control" name="lcsm"   placeholder="在此输入流程记录的简要说明"      >
		 
       </div>
	   
	   <div class="col-sm-4">
	</div>
	   </div>
		
	  
	  
	   <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">责任人或工号</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="zrr"  value="<?php echo $glyxm;?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">填写负责人姓名或工号!</p></div>
	   </div>
		
		
	
	  
	  
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">操作时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="czdate"  id="czdate"    onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"  value="<?php echo date('Y-m-d H:i:s');?>"   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择流程发生的时间！将会展示在流程追溯内容和列表中</p></div>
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
	
  
  $sid   = trim($_POST["sid"]); 
  $txm = trim($_POST["txm"]);////过滤掉所有空格
  $txms = explode("\r\n",$txm); ///将每行转换成数组
  $zrr = $_POST['zrr']; //负责人或工号
  $lcsm = $_POST['lcsm']; //流程发生时间
  $czdate = $_POST['czdate']; //操作时间
  $czy = $_POST['czy']; //操作员
  $zt ="yes";//默认状态是启用
  
  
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
	 echo "<script language='javascript'>layer.msg('物流码不存在', function(){});</script>";
	 exit;
	}	
		
		 mysql_query("insert  into  tgs_lc  set   lcid = '".$sid."' ,czy='".$czy."' ,czdate='".$czdate."',txm='".trim($txms[$i])."',zrr='".$zrr."',lcsm='".$lcsm."',zt='".$zt."'");

		} 
	
	
 }
 echo "<script language='javascript'>layer.msg('操作成功！',{ icon:1,time: 2000,shift: -1}, function(){});</script>";


}

?>

  </body>
</html>
