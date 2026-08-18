<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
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
  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
  }
?>
 <?php 

if($act == "bl"){ 
 $id  = $_GET['id'];
?>
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 新增变量</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_zszd">
                              <input type="hidden" name="mbid" id="mbid" value="<?php echo $id; ?>" >
							  <input type="hidden" name="zdlx" value="bl" >
								 
 
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择变量内容</label>
                                      <div class="col-sm-10">
									  
								

 
									  <select  class="form-control" name="myzd"  style="width:220px;">
									  
    
	 <option value="{代理编号},{{agentid}}">代理编号</option>
     <option value="{姓名},{{name}}">代理商姓名</option>
     <option value="{手机号},{{phone}}">代理商手机号</option>
     <option value="{微信号},{{weixin}}">代理商微信号</option>
	 <option value="{QQ号},{{qq}}">代理商QQ号</option>
	 <option value="{身份证号},{{idcard}}">代理商身份证号</option>
	 <option value="{代理产品},{{product}}">代理产品</option>
	 <option value="{代理区域},{{quyu}}">代理区域</option>
	 <option value="{代理等级},{{dengji}}">代理等级</option>
	 <option value="{上级代理},{{sjdl}}">上级代理</option>
	 <option value="{开始时间},{{addtime}}">授权开始时间</option>
	 <option value="{结束时间},{{jietime}}">授权结束时间</option>
   </select>
  
                                         
                                      </div>
									 
                                  </div>
								  
								  
													  
								  
								  
		<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择字体</label>
                                      <div class="col-sm-3">
									  <select  class="form-control" name="myfont"   style="width:220px;">
     <option value="仿宋,simfang.ttf">仿宋 [simfang.ttf]</option>
     <option value="微软雅黑,msyh.ttf">微软雅黑 [msyh.ttf]</option>
     <option value="黑体,simhei.ttf">黑体 [simhei.ttf]</option>
     <option value="楷体,simkai.ttf">楷体 [simkai.ttf]</option>
	 <option value="隶书,SIMLI.ttf">隶书 [SIMLI.ttf]</option>
	 <option value="幼圆,SIMYOU.ttf">幼圆 [SIMYOU.ttf]</option>
   </select>
                                         
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">需要在font文件夹中存在对应的字体文件。如选择了微软雅黑，那么font文件夹中需要有msyh.ttf字体文件。<a href="http://kf.ewsaas.com/index.php?s=/4" target="_blank">[更多帮助?]</a></p></div>
                                  </div>	

			
			 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">字体大小</label>
                                      <div class="col-sm-2">
									   <input type="text" value="35"  name="zdsize" class="form-control" onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')" >
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">字体的大小，只能填写数字，单位px</p></div>
                                  </div> 
			
			
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">字体颜色</label>
                                      <div class="col-sm-2">
									   <input type="text" value="#000000"  name="zdcolor"  data-color-format="rgba"   class="cp2  form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">字段显示的颜色</p></div>
                                  </div> 
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">X坐标值</label>
                                      <div class="col-sm-2">
									   <input type="text" value="0"  name="xzd" class="form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">该变量位于证书中的X坐标值</p></div>
                                  </div> 
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">Y坐标值</label>
                                      <div class="col-sm-2">
									   <input type="text" value="0"  name="yzd" class="form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">该变量位于证书中的Y坐标值</p></div>
                                  </div> 
								
								    
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认新增变量</button>
                                             
                                          </div>
                                 </div>
									  
			  </form>      
            </div>
								 
								 
								 
							 
                             
     </section>
	</div>
	</div>
<?php }?>
	<!--add end -->
	
	
	
 <?php 

if($act == "text"){ 
 $id  = $_GET['id'];
?>
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 新增文本</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_textzd">
                              <input type="hidden" name="mbid" id="mbid" value="<?php echo $id; ?>" >
								<input type="hidden" name="zdlx" value="text" > 
 
						<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">文本内容</label>
                                      <div class="col-sm-5">
									   <textarea type="text"  name="zdname" class="form-control" style="height:80px;" required></textarea>
                                        
                                      </div>
									 
                                  </div> 		
								  
													  
								  
								  
	<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择字体</label>
                                      <div class="col-sm-3">
									  <select  class="form-control" name="myfont"   style="width:220px;">
     <option value="仿宋,simfang.ttf">仿宋 [simfang.ttf]</option>
     <option value="微软雅黑,msyh.ttf">微软雅黑 [msyh.ttf]</option>
     <option value="黑体,simhei.ttf">黑体 [simhei.ttf]</option>
     <option value="楷体,simkai.ttf">楷体 [simkai.ttf]</option>
	 <option value="隶书,SIMLI.ttf">隶书 [SIMLI.ttf]</option>
	 <option value="幼圆,SIMYOU.ttf">幼圆 [SIMYOU.ttf]</option>
   </select>
                                         
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">需要在font文件夹中存在对应的字体文件。如选择了微软雅黑，那么font文件夹中需要有msyh.ttf字体文件。<a href="http://kf.ewsaas.com/index.php?s=/4" target="_blank">[更多帮助?]</a></p></div>
                                  </div>	
			
			 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">字体大小</label>
                                      <div class="col-sm-2">
									   <input type="text" value="35"  name="zdsize" class="form-control" onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')" >
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">字体的大小，只能填写数字，单位px</p></div>
                                  </div> 
			
			
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">字体颜色</label>
                                      <div class="col-sm-2">
									   <input type="text" value="#000000"  name="zdcolor" data-color-format="rgba"  class="cp2  form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">字段显示的颜色</p></div>
                                  </div> 
								
								   
 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">X坐标值</label>
                                      <div class="col-sm-2">
									   <input type="text" value="0"  name="xzd" class="form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">该文本块位于证书中的X坐标值</p></div>
                                  </div> 
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">Y坐标值</label>
                                      <div class="col-sm-2">
									   <input type="text" value="0"  name="yzd" class="form-control">
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">该文本块位于证书中的Y坐标值</p></div>
                                  </div> 
								   
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认新增文本</button>
                                             
                                          </div>
                                 </div>
									  
			  </form>      
            </div>
								 
								 
								 
							 
                             
     </section>
	</div>
	</div>
<?php }?>
	<!--add end -->	
	
   </section>
   </section>
   </section>  
      
 <!-- js placed at the end of the document so the pages load faster -->
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.js"></script>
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

/////保存变量

if($act == "save_zszd")
{
	
    $mbid=$_POST['mbid'];///所属证书分类ID
	$myzd =explode(',',$_POST['myzd']);
	$myfont =explode(',',$_POST['myfont']);
	$zdcode=$myzd[1];//字段变量值
	$zdname=$myzd[0];///字段变量名
	$zdcolor=$_POST['zdcolor'];//颜色
	$zdfont=$myfont[0];//字体名
    $zdfontcode=$myfont[1];//字体值
	$zdsize=$_POST['zdsize'];//字体大小
	$xzd=$_POST['xzd'];//X坐标值
	$yzd=$_POST['yzd'];//y坐标值
	$zdlx=$_POST['zdlx'];//字段类型
	
//开始对写入进行判断 


	if($zdname == "")

	{

	echo "<script language='javascript'>layer.msg('变量名没有填写！',{icon:0,time: 1000,shift: -1},function(){location.href='pb_zs.php?act=pb_zs&id=$mbid';});</script>";
	

	}
	
	$sql = "insert into tgs_zszdcs set  zdname='".$zdname."',mbid='".$mbid."',zdcode='".$zdcode."',zdcolor='".$zdcolor."',zdfont='".$zdfont."',zdlx='".$zdlx."',zdfontcode='".$zdfontcode."',zdsize='".$zdsize."',xzd='".$xzd."',yzd='".$yzd."' ";
    mysql_query($sql);
	echo "<script language='javascript'>layer.msg('成功新增变量！',{icon:1,time: 1000,shift: -1}, function(){location.href='pb_zs.php?act=pb_zs&id=$mbid';});</script>";
	

}



/////保存证新增文本

if($act == "save_textzd")
{
	
    $mbid=$_POST['mbid'];///所属证书分类ID
	$myfont =explode(',',$_POST['myfont']);
	$zdcode=$_POST['zdname'];//字段值
	$zdname=$_POST['zdname'];///字段名
	$zdcolor=$_POST['zdcolor'];//颜色
    $zdfont=$myfont[0];//字体名
    $zdfontcode=$myfont[1];//字体值
	$zdsize=$_POST['zdsize'];//字体大小
	$xzd=$_POST['xzd'];//X坐标值
	$yzd=$_POST['yzd'];//y坐标值
	$zdlx=$_POST['zdlx'];//字段类型
//开始对写入进行判断 


	if($zdname == "")

	{

	 echo "<script language='javascript'>layer.msg('没有填写内容！',{icon:0,time: 1000,shift: -1},function(){location.href='pb_zs.php?act=pb_zs&id=$mbid';});</script>";
	 exit;

	}
	
	$sql = "insert into tgs_zszdcs set  zdname='".$zdname."',mbid='".$mbid."',zdcode='".$zdcode."',zdcolor='".$zdcolor."',zdlx='".$zdlx."',zdfont='".$zdfont."',zdfontcode='".$zdfontcode."',zdsize='".$zdsize."',xzd='".$xzd."',yzd='".$yzd."' ";
    mysql_query($sql);
	echo "<script language='javascript'>layer.msg('成功新增文本！',{icon:1,time: 1000,shift: -1}, function(){location.href='pb_zs.php?act=pb_zs&id=$mbid';});</script>";
	

}
?>
 
  </body>
</html>
