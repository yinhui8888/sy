<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fh";
$submenu="fh_zx";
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
			
            <h3>整箱发货</h3>
            </header>
           <div class="panel-body">
            
        <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=add" >
		
		
							
		<input type="hidden" name="czy"  value="<?php echo $glyxm."[".$_SESSION[Adminname]."]";?>" />
		
		
		
	  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">所属产品</label>
                                      <div class="col-sm-2">
																	 
 <select name="product" id="s1"  >
 <option value="">选择产品名称</option>
   <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_pro order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $pro_name = $row['pro_name'];
    $cpid = $row['id'];
	?>
	<option value="<?php echo $cpid; ?>"><?php echo $pro_name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s1').searchableSelect();
		});
    </script>

									  
									  
                                         
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">选择防伪码对应的产品，不选择则保持初始值。</p></div>
                                  </div>  
	  
	  
<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择代理商</label>
        <div class="col-sm-3">
       <select name="zd1" id="s001" >
	      <option value="">零售出库</option>
   <?php 
	$ew803 = mysql_query("SELECT * FROM  tgs_agent order by id desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $name = $row["name"];
   $dlid = $row["id"];
	?>
	<option value="<?php echo $dlid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s001').searchableSelect();
		});
    </script>	   
	   
       </div>
	   
	<div class="col-sm-7"> <p class="help-block">选择需要将货发给哪个代理商或零售出库</p></div>
	   
      </div>
	  						  
		
	  
	  	 <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">外箱条码</label>
	
      
	    <div class="col-sm-4">
		<textarea cols="20" rows="5"   class="form-control"  name="box"  id="box" placeholder="录入外箱码,一行一个。支持扫描枪。" ></textarea>
      	
       </div>
	   
	   <div class="col-sm-6">
	 <p class="help-block"><span class="red">录入外箱条码，支持扫描枪!</span></p></div>
	   </div>

	
	  <div class="form-group">		 
		<label class="col-sm-2 col-sm-2 control-label">发货时间</label>
		
      
	    <div class="col-sm-3">
      
		  <input type="text" class="form-control" name="czdate"   onclick="laydate({istime: true, format: 'YYYY-MM-DD hh:mm:ss'})"   value="<?php echo date('Y-m-d H:i:s');?>"  required   >
       </div>
	   
	   <div class="col-sm-7">
	 <p class="help-block">选择发货时间。</p></div>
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
 
  $boxs = str_replace("\r\n",";",trim($_POST["box"]));////外箱码过滤掉所有空格,并替换成;
  $box = explode(";",$boxs); ///将每行转换成数组
  
  $czdate = $_POST["czdate"];///操作时间
  $zd1 = $_POST["zd1"];///所属代理商
  
  $czy = $_POST['czy']; //操作员 
  $product = $_POST["product"];///所属产品
  if($zd1!=""){
  ////获取代理商的姓名 
  $sql = "select * from   tgs_agent  where id='$zd1'  limit 1";
  $dlres = mysql_query($sql);
  $dlarr = mysql_fetch_array($dlres); 
  $lcsm="发货给加盟商：".$dlarr["name"]."。操作员：".$glyxm;///流程记录说明
  }else{
  $lcsm="产品零售出库。操作员：".$glyxm;   	  
  }
  
  	///开始写入数据
 if(count($box)>0){
 $boxzs = count($box);

for($b=0;$b<$boxzs;$b++)  

{  

  $czsm  = "整箱发货，外箱码：".$box[$b];////小箱整箱发货
  $czsm2  = "整箱（大箱）发货，大箱条码：".$box[$b];////大箱整箱发货
		
  $ress = mysql_query("select *  from  tgs_box  where  box='".$box[$b]."' limit 1");
  $arrs = mysql_fetch_array($ress);
  $txm = $arrs["txm"]; 
  $txms = explode(";",$txm);
  if(count($txms)>0){
  $countchk = count($txms);
  }  
   if(mysql_num_rows($ress)<= 0){	
	 echo "<script language='javascript'>layer.msg('外箱码 ".$box[$b]." 不存在', function(){});</script>";
	 exit;
	}
	
	
	
	  
  ////如果是小箱
  if ($arrs["zxclass"]=="min"){
	
		for($i=0;$i<$countchk;$i++)  
		{  
		////将发货记录写入到防伪码表中
		if($product !=""){
		mysql_query("update tgs_code  set   fahuo='yes'  ,zd1='".$zd1."' ,product='".$product."'  where  txm='".$txms[$i]."' ");}else{mysql_query("update tgs_code  set   fahuo='yes'  ,zd1='".$zd1."'  where  txm='".$txms[$i]."' ");}
		/////将发货记录写入流程记录中
		mysql_query("insert  into  tgs_lc  set   lcid = '2' ,czy='".$czy."' ,czdate='".$czdate."',txm='".trim($txms[$i])."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");			
	    /////将发货记录写入发货记录表
		mysql_query("insert  into  tgs_fh_log    set  czy='".$czy."' ,czdate='".$czdate."',czsm='".$czsm."' ,czip='".$GLOBALS['tgs']['cur_ip']."'  ");	
		////更新装箱列中的发货时间
		mysql_query("update tgs_box  set   fhdate='".$czdate."'  where  txm='".$txms[$i]."' ");
		
		}
	  }
     ////如果是大箱
  if ($arrs["zxclass"]=="big"){
	  
	   /////循环大箱中的小箱码
		for($i=0;$i<$countchk;$i++)  
		{  
		 $minres = mysql_query("select * from  tgs_box  where  box='".$txms[$i]."'   limit 1");
		 $minarr = mysql_fetch_array($minres);
		 $mintxm = $minarr["txm"]; 
		 $mintxms = explode(";",$mintxm);
				if(count($mintxms)>0){
					$mincountchk = count($mintxms);
					///循环小箱中的物流码
					for($w=0;$w<$mincountchk;$w++)  
					{ 
					/////将发货记录更新写入防伪码表
					if($product !=""){
					mysql_query("update tgs_code   set   fahuo='yes' ,zd1='".$zd1."' ,product='".$product."' where  txm='".$mintxms[$w]."'  limit 1");	}else{mysql_query("update tgs_code   set   fahuo='yes' ,zd1='".$zd1."'  where  txm='".$mintxms[$w]."'  limit 1");}
					/////将发货记录写入发货记录表
					mysql_query("insert  into  tgs_fh_log    set  czy='".$czy."'   , czdate='".$czdate."',czsm='".$czsm2."' ,czip='".$GLOBALS['tgs']['cur_ip']."'  ");	
					/////将发货记录写入流程记录中
					mysql_query("insert  into  tgs_lc  set   lcid = '2' ,czy='".$czy."' ,czdate='".$czdate."',txm='".trim($mintxms[$w])."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");
					
					}
				
				}					
		////更新装箱列中的发货时间
				mysql_query("update tgs_box  set   fhdate='".$czdate."'  where  box='".$txms[$i]."' ");	
		}
		
	  }
	  
	  
	  
   
   ////把发货日期写入装箱表中
  mysql_query("update tgs_box  set  fhdate='".$czdate."' where  box='".$box[$b]."' ");
  
///FOR end  
}
 }
  echo "<script language='javascript'>layer.msg('整箱发货成功！',{ icon:1,time: 2000,shift: -1}, function(){});</script>";

}
?>

  </body>
</html>
