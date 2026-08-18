<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="fwm";
$submenu="code_export";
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
  
  
  <!--按生成批次导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>按批次批量导出</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="pici" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择生成的批次</label>
        <div class="col-sm-3">
        <select name="ew80com" id="s3" >  
  <?php 
	$ew803 = mysql_query("SELECT * FROM  tgs_code  group by riqi desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $riqi = $row['riqi'];
 
	?>
	<option value="<?php echo $riqi; ?>"><?php echo $riqi; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s3').searchableSelect();
		});
    </script>
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
	<!--按批次批量导出 end -->
	


<!--按产品名称导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>按产品名称批量导出</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="pro" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择产品名称</label>
        <div class="col-sm-3">
        <select name="ew80com" id="s4" >  
  <?php 
	$ew804 = mysql_query("SELECT * FROM  tgs_pro  order by id desc ");
     while($row = mysql_fetch_array($ew804))
     {
   $pro_name = $row['pro_name'];
  $cpid = $row['id'];
	?>
	<option value="<?php echo $cpid; ?>"><?php echo $pro_name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s4').searchableSelect();
		});
    </script>
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
	<!--按产品批量导出 end -->
	
	
	
<!--按所属代理商导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>按所属代理商批量导出</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="dl" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择代理商</label>
        <div class="col-sm-3">
        <select name="ew80com" id="s5" >  
  <?php 
	$ew805 = mysql_query("SELECT * FROM  tgs_agent  order by id desc ");
     while($row = mysql_fetch_array($ew805))
     {
   $name = $row['name'];
  $dlid = $row['id'];
	?>
	<option value="<?php echo $dlid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s5').searchableSelect();
		});
    </script>
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
	<!--按所属代理商批量导出 end -->
	
	

<!--按生成日期导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>按生成日期批量导出</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="adddate" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择生成日期</label>
        <div class="col-sm-3">
        <select name="ew80com" id="s6" >  
  <?php 
	$ew806 = mysql_query("SELECT * FROM  tgs_code  group by adddate desc ");
     while($row = mysql_fetch_array($ew806))
     {
   $adddate = $row['adddate'];

	?>
	<option value="<?php echo $adddate; ?>"><?php echo $adddate; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s6').searchableSelect();
		});
    </script>
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
	<!--按生成日期批量导出 end -->


	
<!--按启用状态导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>按启用状态批量导出</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="qiyong" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">选择启用状态</label>
        <div class="col-sm-3">
        <select name="ew80com" class="form-control"  >  
 
	<option value="yes">只导出启用的防伪码</option> 
	<option value="no">只导出未启用的防伪码</option> 
    </select>
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
	

<!--全部导出-->	
   <!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>导出全部防伪码</h3>
            </header>
           <div class="panel-body">
            <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export_all.php?act=export_code" target="_blank">
         <input type="hidden" name="export_fs"  value="all" />
		 
		 <div class="form-group">
		<label class="col-sm-2 col-sm-2 control-label">特别说明</label>
        <div class="col-sm-5">
		<lable><span class="red">当数据非常大时，建议不要使用全部导出功能</span></lable>
         <input type="hidden" name="ew80com"  value="www.ew80.com" />
		 
       </div>
      </div>
		 
		 
		<div class="form-group">
          <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
         <div class="col-sm-10">
	     <label class="checkbox-inline">
         <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
		</label>
		<label class="checkbox-inline">
        <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
		</label>
											  
       <label class="checkbox-inline" >
        <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
		</label>
											  
		<label class="checkbox-inline">
         <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
		</label>
											  
		<label class="checkbox-inline">
        <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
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
