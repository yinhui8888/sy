<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
include_once("../sms/TopSdk.php");
?>
<?php 
$sidmenu="dlgl";
$submenu="listagent";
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

<!--日期插件JS -->
<script src="<?php echo $cf['manage_themes']; ?>/laydate/laydate.js"></script>

<!--可视网页编辑器 -->
<script charset="utf-8" src="editor/kindeditor.js"></script>
<script charset="utf-8" src="editor/lang/zh_CN.js"></script>
<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#cpms', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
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
				K('#upface').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#face').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#face').val(url);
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
////编辑代理商
  $editid = $_GET["id"];

	$sql="select * from tgs_agent where id='$editid' limit 1";

	//echo $sql;

	$result=mysql_query($sql);

	$arr=mysql_fetch_array($result);

	$agentid      = $arr["agentid"];

	$product      = $arr["product"];

	$quyu         = $arr["quyu"];


	$about        = $arr["about"];

	$addtime      = $arr["addtime"];

	$jietime      = $arr["jietime"];

	$name         = $arr["name"];

	$tel          = $arr["tel"];

	$phone        = $arr["phone"];

	$url          = $arr["url"];

	$qq           = $arr["qq"];

	$weixin       = $arr["weixin"];

	$face     = $arr["face"];


	$dizhi          = $arr["dizhi"];

	$beizhu       = $arr["beizhu"];
	
	$sjdl       = $arr["sjdl"];
	
	$idcard       = $arr["idcard"];
	
	$dengji       = $arr["dengji"];
	
	$hmd       = $arr["hmd"];
	
	$password       = $arr["password"];
	
	$shzt       = $arr["shzt"];


?>
 <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}
?>
   <!-- start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
             <header class="panel-heading">
			 <h3>代理商修改</h3>
			 </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  name="form1" method="post" action="?act=save_agent">
                               <input type="hidden" name="editid" id="editid" value="<?php echo $editid; ?>" />
								<input type="hidden" name="oldpw"  value="<?php echo $password; ?>" />
						 
						 
						  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商编号</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control" name="agentid"  style="width:260px" value="<?php echo $agentid;?>"  required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">自动生成也可手动填写（前缀可自定义)。</p></div>
                                  </div>
								
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商姓名</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control"   name="name"  style="width:260px" value="<?php echo $name;?>"  required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">个人填写姓名,公司填写公司名</p></div>
                                  </div>
								  
                                  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">手机号码</label>
                                      <div class="col-sm-2">
                                          <input type="text" class="form-control" name="phone" id="phone"  value="<?php echo $phone;?>"  onKeyUp="value=value.replace(/[^12.34567890-]+/g,'')" style="width:160px"  required>
                                      </div>
									   <div class="col-sm-8"> <p class="help-block red">非常重要,请正确填写！</p></div>
                                  </div>

                                 
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商微信号</label>
                                      <div class="col-sm-3">
									  
									  <input type="text" class="form-control"    name="weixin"  value="<?php echo $weixin;?>"  style="width:220px"   required >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block red">非常重要，请正确填写！</p></div>
                                  </div>
								 
								 
								      <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商密码</label>
                                      <div class="col-sm-2">
									  
									  <input type="text" class="form-control"    name="password" value="" style="width:180px"   >
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block ">如不修改，则留空！</p></div>
                                  </div>
								 
								  
								 
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商QQ</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control"   name="qq"  value="<?php echo $qq;?>"  style="width:260px"   required >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">代理商的QQ号</p></div>
                                  </div> 
								  
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理产品</label>
                                      <div class="col-sm-2">
<select name="product" id="s1" >
   <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_pro order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $pro_name = $row['pro_name'];
   $proid = $row['id'];
	?>
	<option value="<?php echo $proid; ?>" <?php if($proid==$product){echo "selected";} ?>><?php echo $pro_name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s1').searchableSelect();
		});
    </script>


	
                                         
                                      </div>
									 <div class="col-sm-8"> <p class="help-block">选择代理的产品。</p></div>
                                  </div>
								  																		
					
 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理区域</label>
                                      <div class="col-sm-3">
									  
									  <input type="text" class="form-control"    name="quyu"    value="<?php echo $quyu;?>"   required >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">如江西南昌！</p></div>
                                  </div>
								 

<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">身份证号码</label>
                                      <div class="col-sm-3">
									  
									  <input type="text" class="form-control"    name="idcard"   value="<?php echo $idcard;?>"   required >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">代理商身份证号，系统有身份证隐私保护功能</p></div>
                                  </div>
								 
					
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理等级</label>
                                      <div class="col-sm-3">
									  
									  
 <select name="dengji" id="s2" >
   <?php 
	$ew80s = mysql_query("SELECT * FROM  tgs_dljb order by id desc ");
     while($row = mysql_fetch_array($ew80s))
     {
   $mydljb = $row['dljb'];
   $jbid = $row['id'];
	?>
	<option value="<?php echo $jbid; ?>" <?php if($jbid==$dengji){echo "selected";} ?>><?php echo $mydljb; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s2').searchableSelect();
		});
    </script>		
										 
	 
	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block"><span class="red">选择代理等级。</span></p></div>
                                  </div>
								  
	<?php
			$sql = "select * from tgs_agent where id='$sjdl' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$sjdlweixin = $arra["weixin"];
	?>

                                    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">上级代理</label>
                                      <div class="col-sm-3">
									  
									  
									  <input type="text" class="form-control"   name="sjdls"  value="<?php echo $sjdlweixin;?>"   >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">填写上级代理的微信号</p></div>
                                  </div>
								  
								  
						  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">开始时间</label>
                                      <div class="col-sm-3">
									  
									  <input type="text" class="form-control"   name="addtime"  id="addtime"   onClick="laydate()" value="<?php echo $addtime;?>"  required >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">选择代理开始时间</p></div>
                                  </div>	

								  
						  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">结束时间</label>
                                      <div class="col-sm-3">
									  
									  <input type="text" class="form-control"  name="jietime" id="jietime"   value="<?php echo $jietime;?>"   onClick="laydate()" required >
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">选择代理结束时间</p></div>
                                  </div>
								  
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否黑名单</label>
                                      <div class="col-sm-3">
									  
									  <select  class="form-control" name="hmd"  style="width:150px;"  >
     <option value="no" <?php if($hmd=="no"){echo "selected";}?> >白名单</option>
     <option value="yes" <?php if($hmd=="yes"){echo "selected";}?>>黑名单</option>   
   </select> 
                                        
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">选择是否黑名单</p></div>
                                  </div>
								  
							
      
 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label"><p class="help-block "><h4>以下为选填项</h4></label>
                                     
									   <div class="col-sm-10"> </p></div>
                                  </div>


								  
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商头像</label>
                                      <div class="col-sm-4">
									  
									  <input type="text" class="form-control"  name="face" id="face" value="<?php echo $face;?>"  style="width:360px;" >
                                        
                                      </div>
									   <div class="col-sm-6">  <input type="button" id="upface" class="btn btn-success" value="选择图片" /></div>
                                  </div>  
								  
								  

	  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">联系地址</label>
                                      <div class="col-sm-4">
									  
									  <input type="text" class="form-control"  name="dizhi" value="<?php echo $dizhi;?>"  style="width:360px;" >
                                        
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">选填项,代理商联系地址</p></div>
                                  </div>

								  
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">联系电话</label>
                                      <div class="col-sm-2">
									  
									  <input type="text" class="form-control"  name="tel" value="<?php echo $tel;?>"  >
                                        
                                      </div>
									   <div class="col-sm-8"> <p class="help-block">选填项,代理商联系电话</p></div>
                                  </div>

								  
								  
		  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商网站</label>
                                      <div class="col-sm-4">
									  
									  <input type="text" class="form-control"  name="url" value="<?php echo $url;?>"  style="width:360px;" >
                                        
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">选填项,代理商的网站</p></div>
                                  </div>

					<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商备注</label>
                                      <div class="col-sm-4">
									  
									  <input type="text" class="form-control"  name="beizhu"  value="<?php echo $beizhu;?>"  style="width:360px;" >
                                        
                                      </div>
									   <div class="col-sm-6"> <p class="help-block">选填项,可以填写代理商的备注信息</p></div>
                                  </div>
								  
								  
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理商介绍</label>
                                      <div class="col-sm-6">
									  
									
									 <textarea rows="5"   class="form-control"  name="about"  ><?php echo $about; ?></textarea>
                                        
                                      </div>
									   <div class="col-sm-4"> </div>
                                  </div>
			  
								  
								  <div class="form-group">							
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i>确认修改</button>
                                             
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

/////保存修改的代理商信息

if($act == "save_agent")
{
	
	 if ($glqx>=3){
 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
}


    $editid     = $_REQUEST["editid"];

	$agentid      = trim($_REQUEST["agentid"]);////代理编号

	$product      = trim($_REQUEST["product"]);///代理产品

	$quyu         = trim($_REQUEST["quyu"]);///代理区域
	
	$url          = strreplace(trim($_REQUEST["url"]));///代理商网址
	
	$face          = strreplace(trim($_REQUEST["face"]));	///代理商头像

	$about        = strreplace($_REQUEST["about"]);///代理商介绍

	$addtime      = trim($_REQUEST["addtime"]);///开始时间

	$jietime      = trim($_REQUEST["jietime"]);///结束时间

	$name         = trim($_REQUEST["name"]);///姓名

	$tel          = trim($_REQUEST["tel"]);///代理商电话

	$phone        = trim($_REQUEST["phone"]);///手机号码

	$qq           = trim($_REQUEST["qq"]);///代理商QQ

	$weixin       = trim($_REQUEST["weixin"]);////微信号

	$dizhi        = strreplace(trim($_REQUEST["dizhi"]));///代理商地址

	$beizhu       = strreplace(trim($_REQUEST["beizhu"]));///代理商备注
	
	$idcard       = strreplace(trim($_REQUEST["idcard"]));///身份证号码
	
	$sjdls       = trim($_REQUEST["sjdls"]);///上级代理
	
	$hmd       = trim($_REQUEST["hmd"]);///是否黑名单
	
	if($_POST["password"]==""){$newpassword = $_POST["oldpw"];}else{
	
	$newpassword  =  md5(trim($_REQUEST["password"]));///登陆密码
	}
	
    $dengji      = trim($_REQUEST["dengji"]);///代理等级
	

	if($editid == "")

	{

	echo "<script language='javascript'>layer.msg('ID读取错误！',{icon:0,time: 2000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	  exit;

	}
	
	$sql="select * from tgs_agent where weixin='$sjdls' limit 1";


	$result=mysql_query($sql);

	$arr=mysql_fetch_array($result);

	$sjdlid      = $arr["id"];
	if(empty($sjdls)){
}
else{

	if($sjdlid=="")

	{

	echo "<script language='javascript'>layer.msg('上级代理微信号不存在！',{icon:0,time: 2000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	  exit;

	}
}

	if($agentid=="")

	{

	echo "<script language='javascript'>layer.msg('代理商编号不能为空！',{icon:0,time: 2000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	  exit;

	}



	$sql="update tgs_agent  set  agentid='".$agentid."' ,product='".$product."' ,quyu='".$quyu."' ,face='".$face."' ,about='".$about."' ,addtime='".$addtime."' ,jietime='".$jietime."' ,name='".$name."',tel='".$tel."' ,phone='".$phone."' ,url='".$url."',qq='".$qq."' ,weixin='".$weixin."'  ,dizhi='".$dizhi."',beizhu='".$beizhu."' ,dengji='".$dengji."' ,sjdl='".$sjdlid."' ,idcard='".$idcard."' ,hmd='".$hmd."' ,password='".$newpassword."'  where id='$editid' limit 1";

	mysql_query($sql);



	echo "<script language='javascript'>layer.msg('恭喜，代理商修改成功！',{icon:1,time: 2000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	exit;

}
?>
  
  </body>
</html>
