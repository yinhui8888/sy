<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="sys";
$submenu="sysfw";
$act = $_GET["act"];
?>
<!DOCTYPE html>
<html lang="zh">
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

<!--可视网页编辑器 -->
<script charset="utf-8" src="editor/kindeditor2.js"></script>
<script charset="utf-8" src="editor/lang/zh_CN.js"></script>


<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#notices', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
        });
});
KindEditor.ready(function(K) {
        K.create('#notice_1', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
        });
});
KindEditor.ready(function(K) {
        K.create('#notice_2', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
        });
});
KindEditor.ready(function(K) {
        K.create('#notice_3', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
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
 
   <!--add start -->
  
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>防伪溯源配置 </h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data"  name="form1" method="post" action="?act=save_sys">
							   
							   
							   
							   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">防伪查询模板</label>
                                      <div class="col-sm-3">
									  
                                     <select name="cf[site_themes]"   id="s1" >
   <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_moban  where  mb_lx='fw'  order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $mb_en = $row[mb_en];
   $mb_cn = $row[mb_cn];
	?>
	<option value="<?php echo $mb_en;?>" <?php  if($cf['site_themes'] == $mb_en) { echo "selected" ;}?> ><?php echo $mb_cn; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s1').searchableSelect();
		});
    </script>   
													  
                                      </div>
									   <div class="col-sm-7"> <p class="help-block red ">系统自带的防伪查询界面风格！模板文件在根目录下的themes文件夹中</p></div>
                                  </div>
                             
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否显示防伪结果</label>
                                      <div class="col-sm-2">
									  
                                        
										 <select  class="form-control" name="cf[fwm_view]"  style="width:150px;"  >
     <option value="yes" <?php if($cf['fwm_view']=="yes"){echo "selected";}?> >显示</option>
     <option value="no" <?php if($cf['fwm_view']=="no"){echo "selected";}?>>隐藏</option>   
   </select> 
										  
                                      </div>
									   <div class="col-sm-8"> <p class="help-block red ">是否显示防伪结果。方便扫码只显示溯源信息的用户。</p></div>
                                  </div>
								  
								
								   
								 
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否展示产品介绍</label>
                                      <div class="col-sm-2">
									 
                                    <select  class="form-control"   name="cf[cp_view]"  style="width:150px;"  >
     <option value="yes" <?php if($cf['cp_view']=="yes"){echo "selected";}?> >显示</option>
     <option value="no" <?php if($cf['cp_view']=="no"){echo "selected";}?>>隐藏</option>   
   </select> 
                                      </div>
									  
									   <div class="col-sm-8"> <p class="help-block red ">查询后是否显示产品详细描述!</p> </div>
                                </div>
								
								
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否显示流程记录</label>
                                      <div class="col-sm-2">
									  
                                        
										 <select  class="form-control" name="cf[lc_view]"  style="width:150px;"  >
     <option value="yes" <?php if($cf['lc_view']=="yes"){echo "selected";}?> >显示</option>
     <option value="no" <?php if($cf['lc_view']=="no"){echo "selected";}?>>隐藏</option>   
   </select> 
										  
                                      </div>
									   <div class="col-sm-8"> <p class="help-block red ">开启后将会在查询结果页显示存在的流程记录列表。</p></div>
                                  </div>
								
								
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">是否显示代理商详情</label>
                                      <div class="col-sm-2">
									 
                                    <select  class="form-control"   name="cf[agent_view]"  style="width:150px;"  >
     <option value="yes" <?php if($cf['agent_view']=="yes"){echo "selected";}?> >显示</option>
     <option value="no" <?php if($cf['agent_view']=="no"){echo "selected";}?>>隐藏</option>   
   </select> 
                                      </div>
									  
									   <div class="col-sm-8"> <p class="help-block red ">查询后是否显示关联的代理商详情!</p> </div>
                                </div>
								
								
								
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">查询界面提示内容</label>
                                      <div class="col-sm-8">
									 <textarea name="cf[notices]"   id="notices"  rows="6" style="width:680px;height:280px;"><?php echo ($cf['notices'])?></textarea>
                                      </div>
									  
									  
                                </div>
								 
								
								
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">首次查询提示</label>
                                      <div class="col-sm-8">
									
                                     <textarea name="cf[notice_1]"   id="notice_1" style="width:680px;height:300px;" rows="6"><?php echo ($cf['notice_1'])?></textarea>
                                      </div>
									
                                </div>
								 
								 
								 
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">非首次查询提示</label>
                                      <div class="col-sm-8">
									 <textarea name="cf[notice_2]"  id="notice_2" style="width:680px;height:300px;" rows="6"><?php echo ($cf['notice_2'])?></textarea>
                                      </div>
									  
									  
                                </div>
								
								
								   <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">未找到查询提示</label>
                                      <div class="col-sm-8">
									 <textarea name="cf[notice_3]"   id="notice_3" style="width:680px;height:300px;"   rows="6"><?php echo ($cf['notice_3'])?></textarea>
                                      
									  </div>
									  
									  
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


	

	echo "<script language='javascript'>layer.msg('恭喜，修改成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='?';});</script>";

	   exit; 

}
?>
 
  </body>
</html>
