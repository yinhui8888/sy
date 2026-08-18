<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fwm";
$submenu="oneadd";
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
   <!--add start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 生成单个防伪码</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  name="form1" method="post" action="?act=save_code">
                               
								 <?php 
						$codepc=date("YmdHis", time()). rand(0,9) ; 
						$code_pici=$codepc;
						
						$bianhao  = genRandomString(14,4);
	                    $txm  = genRandomString(13,2);
						 ?> 
						 
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">生成批次</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control" name="riqi"  style="width:260px" value="<?php echo $code_pici;?>"  required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">自动按时间生成,也可手工指定，方便溯源按批次调用等。</p></div>
                                  </div>
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">防伪码</label>
                                      <div class="col-sm-4">
                                          <input type="text" class="form-control" name="bianhao"  value="<?php echo $bianhao;?>" style="width:300px;" required  >
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">随机生成也可以手工指定。</p></div>
                                  </div>
								 
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">物流码</label>
                                      <div class="col-sm-4">
                                          <input type="text" class="form-control" name="txm"  value="<?php echo $txm;?>" style="width:300px;" required  >
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">物流码可用于扫码发货，流程记录和溯源管理等</p></div>
                                  </div>
								  
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">防伪码所属产品</label>
                                      <div class="col-sm-2">
																	 
 <select name="product" id="s1"  >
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
									   <div class="col-sm-8"> <p class="help-block red">可以在发货时重新选择,或者批量修改。</p></div>
                                  </div>
								  
								
								 
								
								
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">产品所属代理商</label>
                                      <div class="col-sm-2">
                                   									 
 <select name="zd1" id="s2" style="width:360px;">
  <?php 
	$ew802 = mysql_query("SELECT * FROM  tgs_agent order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row['name'];
   $dlid = $row['id'];
	?>
	<option value="<?php echo $dlid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s2').searchableSelect();
		});
    </script>
					
										 
	 
	
                                      </div>
									   <div class="col-sm-8"> <p class="help-block red">可以在发货时重新选择,或者批量修改。</p></div>
                                  </div>
	  
								 
								   <div class="form-group">
								    <label class="col-sm-2 col-sm-2 control-label">是否启用防伪码</label>
                                     <div class="col-sm-2">
									 
									  <select name="qiyong" class="form-control" id="qiyong"  >
     <option value="yes">启用</option>
     <option value="no">不启用</option>   
   </select>
									
									</div>	  
									 <div class="col-sm-8"> <p class="help-block">只有启用的防伪码才能查询到。</p></div>  
                                  </div>
								  
								  <div class="form-group">							
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 开始批量生成</button>
                                             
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

/////保存生成的防伪码

if($act == "save_code")
{
	
	 if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
	
    $riqi    = trim($_POST['riqi']); //生成批次
	$bianhao  = $_POST['bianhao']; //防伪码
	$txm   = $_POST['txm']; //条形码
	$product     = strreplace(trim($_POST['product']));  //所属产品	
	$zd1         = strreplace($_POST['zd1']); //代理商
	$qiyong   = $_POST['qiyong']; //是否启用防伪码
	$adddate     =date('Y-m-d');//生成时间
	
//开始对写入进行判断 
	
	if($product == "")

	{

	 echo "<script language='javascript'>layer.msg('请先添加产品');</script>";
	 exit;

	}
	
	
	/////开始判断是否有重复的防伪码和物流码
	
	$res = mysql_query("select bianhao from tgs_code  where  bianhao='".$bianhao."' limit 1");
	$arr = mysql_fetch_array($res);
	if(mysql_num_rows($res)>0){
	echo "<script language='javascript'>layer.msg('防伪码有重复！!', function(){});</script>";
	exit;
	}
	
	

	$res = mysql_query("select txm from tgs_code  where  txm='".$txm."' limit 1");
	$arr = mysql_fetch_array($res);
	if(mysql_num_rows($res)>0){
	echo "<script language='javascript'>layer.msg('物流码有重复！!', function(){});</script>";
	exit;
	}
	
	////检测重复完成 开始批量生成

	$sql = "insert into tgs_code set bianhao = '".$bianhao."',product='".$product."',txm='".$txm."',qiyong='".$qiyong."',riqi='".$riqi."',zd1='".$zd1."',adddate='".$adddate."'";
	   mysql_query($sql);

	echo "<script language='javascript'>layer.msg('恭喜，成功生成一个防伪码！',{icon:1,time: 2000,shift: -1});</script>";
	

}
?>
  
  </body>
</html>
