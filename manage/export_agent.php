<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="dlgl";
$submenu="exportdl";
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
  
  
  
	

<!--全部导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>导出全部代理商</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_agent" target="_blank">
         <input type="hidden" name="export_fs"  value="all" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">特别说明</label>
        <div class="col-sm-5">
		<lable><span class="red">当数据非常大时，建议不要使用全部导出功能</span></lable>
         <input type="hidden" name="ew80com"  />
		 
       </div>
      </div>
		 
		 
		 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">常用导出项</label>
                                      <div class="col-sm-10">
									  
									   
									   
                                              <label class="checkbox-inline">
                                               <input type="checkbox" name="field_agentid"  id="field_agentid" value="1" checked="checked" disabled >代理商编号
											   </label>
											   
                                              <label class="checkbox-inline">
                                              <input  type="checkbox"  name="field_name" id="field_name"  value="1" checked="CHECKED" > 姓名 
											  </label>
											  
                                              <label class="checkbox-inline" >
                                              <input type="checkbox" name="field_phone"  id="field_phone"  value="1" checked="checked"> 手机号码
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_weixin"   id="field_weixin" value="1" checked="checked"> 微信号
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 代理产品
											  </label>
											  
											   <label class="checkbox-inline">
                                              <input type="checkbox" name="field_quyu"  id="field_quyu"  value="1" checked="checked"> 代理区域
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_idcard"  id="field_idcard"  value="1" checked="checked"> 身份证
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_qq"  id="field_qq"  value="1" checked="checked"> QQ号
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_dengji"  id="field_dengji"  value="1" checked="checked"> 代理等级
											  </label>
											  
											  
                                    
										
                                      </div>
									   
                                  </div>
								  
								  
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">备用导出项</label>
                                      <div class="col-sm-10">
									  
									   
									   
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_addtime"  id="field_addtime"  value="1" checked="checked"> 开始时间
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_jietime"  id="field_jietime"  value="1" checked="checked"> 结束时间
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_sjdl"  id="field_sjdl"  value="1" checked="checked"> 上级代理
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_hmd"  id="field_hmd"  value="1" checked="checked"> 是否黑名单
											  </label>

                                               <label class="checkbox-inline">
                                              <input type="checkbox" name="field_shzt"  id="field_shzt"  value="1" checked="checked"> 审核状态
											  </label>
                                    
										
                                      </div>
									   
                                  </div>
								  
								  
								  
								  
		<div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择导出格式</label>
        <div class="col-sm-3">
        <select name="exprot_lx" class="form-control">
        <option value="EXCLE">EXCLE电子表格</option>
        <option value="CSV">CSV格式</option>
		 <option value="TXT">TXT文本文档</option>
       </select>
       </div>
      </div>
								  
								  
								
								  <div class="form-group">
								   <label class="col-sm-2 col-sm-2 control-label">选择文件编辑</label>
                                          <div class="col-sm-3">
                                              <select name="file_encoding" class="form-control">
       <option value="gbk">简体中文(GBK)</option>
        <option value="utf8">国际编码(UTF-8)</option>
      </select>
                                             
                                          </div>
										  
                                      </div>
								  
								  
								  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认导出</button>
                                             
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
 

  </body>
</html>
