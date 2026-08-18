<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="sys";
$submenu="sysset";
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
	<div class="alert alert-success fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong>公众号设置的说明：</strong> 系统已经为您整合了微信的JSSDK功能，可以在微信端实现唤起微信扫一扫查询。您需要设置好相关微信公众号参数，并在公众号后台设置好JS安全域名。<span onClick="wxhelp()" class="ew80_ontext">【设置教程】</span>
								  
								   <script>
				  
				  function wxhelp(){
layer.open({
  type: 1,
  title: '微信设置帮助',
  skin: 'layui-layer-rim', //加上边框
  area: ['600px', '200px'], //宽高
  content: "<div style='padding:10px;'><span class='green'>第一步：进入微信公众号管理后台<br>第二步：找到开发->基本配置，查看您的APPID和AppSecret，然后填写到本系统中。<p>第三步：找到设置->公众号设置选择功能设置，填写好JS安全域名。</span><br>第四步：设置IP白名单，将您的网址IP配置到IP白名单中。</p><span class='red'>为了安全保障，APPSecret在非超级管理员帐号下将以星号显示。</span> </div>"
});  
				  }
</script>
                              </div>
         <section class="panel">
            <header class="panel-heading">
            <h3> 系统全局配置</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_sys">
                             
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">系统名称</label>
                                      <div class="col-sm-3">
									  
                                          <input type="text" class="form-control"  name="cf[site_name]"  value="<?php echo $cf['site_name']?>"  required  >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">系统名称</p></div>
                                  </div>
								  
								
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">系统网址</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[site_url]" value="<?php echo $cf['site_url']?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block red "><span onClick="urlhelp()" class="ew80_ontext"><i class=" icon-question-sign"></i></span>  http开头，如果是子目录使用，需填写子目录名! 非常重要。请勿必填写正确！</p> </div>
                                </div>
								 
								
								 <script>
				  
				  function urlhelp(){
layer.open({
  type: 1,
  title: '系统网址设置帮助',
  skin: 'layui-layer-rim', //加上边框
  area: ['600px', '200px'], //宽高
  content: "<div style='padding:10px;'><span class='red'>如果您是顶级域名使用，请按样例填写如：http://www.ew80.com <br>如果您是二级域名使用，请按样例填写如：http://fw.ew80.net<br>如果您是放在子目录中使用，请按样例填写如：http://www.ew80.com/fw</span> <br><br><span class='green'>系统使用网址涉及到防伪码的正确生成，请勿必正确填写，http://开始，结尾不要加 ' / ' </span></div>"
});  
				  }
</script>


 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">管理员手机号</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[admin_phone]" value="<?php echo $cf['admin_phone'];?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block red ">管理员手机号，请正确填写，用于接收代理审核审核等消息。</p> </div>
                                </div>
								
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">公众号APPID</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[AppID]" value="<?php echo $cf['AppID']; ?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block red ">填写微信公众号的APPID。</p> </div>
                                </div>
								
								<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">公众号AppSecret</label>
                                      <div class="col-sm-4">
									  <input <?php if($glqx=="1"){?>type="text" <?php }else{?>type="password"<?php }?> class=" form-control"   name="cf[AppSecret]" value="<?php echo $cf['AppSecret'];?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block red ">填写公众号的AppSecret。</p> </div>
                                </div>

								
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">公司名称</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[com_name]" value="<?php echo $cf['com_name'];?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block red ">您公司的名称!</p> </div>
                                </div>
								
								
								
								 
								 
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">系统关键字</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[page_keywords]"   value="<?php echo $cf['page_keywords'];?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block  ">系统的关键词，便于搜索网站收录!</p> </div>
                                </div>
								
								
								
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">系统描述</label>
                                      <div class="col-sm-4">
									  <input type="text"  class=" form-control"   name="cf[page_desc]"   value="<?php echo $cf['page_desc'];?>"    style="width:100%;" >
                                   
                                      </div>
									  
									   <div class="col-sm-6"> <p class="help-block  ">系统的描述，便于搜索网站收录!</p> </div>
                                </div>
								 
								 
								    
								
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label"> 验证码</label>
                                      <div class="col-sm-2">
									  <input type="radio" name="cf[yzm_status]" value="1"  <?php if($cf['yzm_status']==1) echo "checked='checked'" ;?>/>
              启用 
              <input type="radio" name="cf[yzm_status]" value="0" <?php if($cf['yzm_status']==0) echo "checked='checked'"?> />
             不启用
                                   
                                      </div>
									  
									   <div class="col-sm-8"> <p class="help-block  "> <?php $arr1_gd_info = gd_info();

			       if(!$arr1_gd_info['PNG Support'])

					   {

					   echo "(<span class='red'>当前操作系统的GD库不支持PNG格式的图片,验证码无法生成</span>)";

					   }

			 ?>查询操作是否启用验证码!</p> </div>
                                </div>
								 
								 
								 
								 
								  <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">每页显示条数</label>
                                      <div class="col-sm-2">
									  <input type="text"  class=" form-control"   name="cf[list_num]" id="list_num" value="<?php echo $cf['list_num'];?>" style="width:100px;;" >
                                   
                                      </div>
									  
									   <div class="col-sm-8"> <p class="help-block  ">防伪码/代理商/产品等列表每页显示的数量!</p> </div>
                                </div>
								 
								 
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">查询次数预警</label>
                                      <div class="col-sm-2">
									  <input type="text"  class=" form-control "   name="cf[fwm_max_so]" id="list_num" value="<?php echo $cf['fwm_max_so'];?>" style="width:100px;;" >
                                   
                                      </div>
									  
									   <div class="col-sm-8"> <p class="help-block  red ">当查询次数超过指定次数后，系统预警，提示小心假货!</p> </div>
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
if($act == "save_sys"){
	
	 if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
}

    $arr = array();

    $sql = "SELECT id, value FROM tgs_config";

    $res = mysql_query($sql);

    while($row = mysql_fetch_array($res))

    {

        $arr[$row['id']] = $row['value'];

    }

	 foreach ($_POST['cf'] AS $key => $val)

    {

        if($arr[$key] != $val)

        { 

		  ///变量格式化

		  if($key=='notices' or $key=='notice_1' or $key == 'notice_2' or $key=='notice_3' or $key=='agents' or $key=='agent_1' or $key=='agent_2' or $key=='agent_3'){

              $val = strreplace($val);

		  }

		  if($key=='site_close_reason'){

              $val = strreplace($val);

		  }



	      $sql="update tgs_config set code_value='".trim($val)."' where code='".$key."' limit 1";

		  mysql_query($sql) or die("err:".$sql);

		}

	}



	/* 处理上传文件 */

    $file_var_list = array();

    $sql = "SELECT * FROM tgs_config WHERE parentid > 0 AND type = 'file'";

	$res = mysql_query($sql);



	while($row = mysql_fetch_array($res))

    {

        $file_var_list[$row['code']] = $row;

    }

	foreach ($_FILES AS $code => $file)

    {

		/* 判断用户是否选择了文件 */

        if ((isset($file['error']) && $file['error'] == 0) || (!isset($file['error']) && $file['tmp_name'] != 'none'))

        {   

			

			$file_size_max    = 307200; //300k

			$accept_overwrite = true;

			$ext_arr          = array('gif','jpg','png');//定义允许上传的文件扩展名

			$add              = true;

			$ext              = extend($file['name']);

			

			//检查扩展名

			if (in_array($ext,$ext_arr) === false) {

				   $msg .= $_LANG["page"]["_you_upload_pic_type_"]."<br />";

				   

			}else if ($file['size'] > $file_size_max) {

				  $msg .= $_LANG["page"]["_you_upload_pic_larger_than_300k_"]."<br />";

				  

			}else{

				

				if($code == 'site_logo'){

					$date1       =  "logo".date("His");

					$store_dir   = "../upload/logo/";

					$newname     = $date1.".".$ext;



					if (!move_uploaded_file($file['tmp_name'],$store_dir.$newname)) {

					  $msg .= $_LANG['page']['_Copy_file_failed_']."<br />";

					  

					}else{

						///删除原图

						if (file_exists($store_dir.$file_var_list[$code]['value']))

                        {

                          

						  @unlink($store_dir.$file_var_list[$code]['value']);

                        }



						$sql = "UPDATE tgs_config SET code_value = '$newname' WHERE code = '$code' limit 1";

                        mysql_query($sql);

					}



				}

			}

		}



	}

	echo "<script language='javascript'>layer.msg('恭喜，修改成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='?';});</script>";

	   exit; 

}
?>

  </body>
</html>
