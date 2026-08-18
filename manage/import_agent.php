<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
require('../data/reader.php');
?>
<?php 
$sidmenu="dlgl";
$submenu="improtdl";
$act = $_GET["act"];
$mydate=date('Y-m-d');
$shzt="1";
$hmd="no";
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
   <?php 
  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
  }
?>
<?php 
function __fgetcsv(&$handle, $length = NULL, $d = ",", $e = "\"")
{
	$d = preg_quote($d);
	$e = preg_quote($e);
	$_line = "";
	$eof = false;

	while ($eof != true) {
		$_line .= (empty($length) ? fgets($handle) : fgets($handle, $length));
		$itemcnt = preg_match_all("/" . $e . "/", $_line, $dummy);

		if (($itemcnt % 2) == 0) {
			$eof = true;
		}
	}

	$_csv_line = preg_replace("/(?: |[ ])?$/", $d, trim($_line));
	$_csv_pattern = "/(" . $e . "[^" . $e . "]*(?:" . $e . $e . "[^" . $e . "]*)*" . $e . "|[^" . $d . "]*)" . $d . "/";
	preg_match_all($_csv_pattern, $_csv_line, $_csv_matches);
	$_csv_data = $_csv_matches[1];

	for ($_csv_i = 0; $_csv_i < count($_csv_data); $_csv_i++) {
		$_csv_data[$_csv_i] = preg_replace("/^" . $e . "(.*)" . $e . "$/s", "\$1", $_csv_data[$_csv_i]);
		$_csv_data[$_csv_i] = str_replace($e . $e, $e, $_csv_data[$_csv_i]);
	}

	return empty($_line) ? false : $_csv_data;
}
?>
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3> 代理商批量导入</h3>
            </header>
           <div class="panel-body">
                             
							  <form name="form1" enctype="multipart/form-data" method="post" class="form-horizontal tasi-form"   action="?act=save_uplod">
                             
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">格式规范</label>
                                      
									   <div class="col-sm-10"> <p class="help-block">导入支持 XLS(XLSX),CSV,TXT格式的文档。请按范例制作适合导入的标准文档。</p></div>
                                  </div>
								  
								
								     <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">范例下载</label>
                                      <div class="col-sm-10">
									 <a href="../data/exemple/agent.xls"><span class="red"><b>XLS(XLSX)格式下载</b></span></a></b>    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   <a href="../data/exemple/agent.csv"> <b><span class="red">CSV格式下载</span></b></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b><a href="../data/exemple/agent.txt"><span class="red">TXT格式下载</span></a>
                                   
                                      </div>
									 
                                </div>
								
								
								<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">编码说明</label>
                                      <div class="col-sm-10">
									 <p class="help-block">上述三个文档均为 “ANSI” 简体中文编码文档，在导入时请选择 "简体中文(GBK)" 编码。</p>
                                   
                                      </div>
									 
                                </div>
								
								
								<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">文件大小说明</label>
                                      <div class="col-sm-10">
									 <p class="help-block">为了您服务器的稳定，上传文件限制8M以内，空间商一般限制为2M，所以上传的文件尽量小于2M,尽量分批上传。建议每次上传5万条以内。</p>
                                   
                                      </div>
									 
                                </div>
								
								
								<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">特别说明</label>
                                      <div class="col-sm-10">
									 <p class="help-block">txt和CSV文档均以英文逗号做为分隔符。三个模板格式文档第一行的标题栏请不要删除，程序在导入过程中自动省略第一行。</p>
                                   
                                      </div>
									 
                                </div>
								
								
								
									<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择编码</label>
                                      <div class="col-sm-5">
									 <select name="file_encoding"  class="form-control"  style="width:200px;">

			<option value="gbk">简体中文(GBK)</option>

			<option value="utf8">国际编码(UTF-8)</option>
		</select>
                                   
                                      </div>
									 
                                </div>
								
								
								
								
						<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择编码</label>
                                      <div class="col-sm-5">
									
	<input type="file" name="file" >
                                   
                                      </div>
									 
                                </div>		 
								 
								 
								 
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class="icon icon-retweet"></i> 确认导入</button>
                                             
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

//开始批量导入

if($act == "save_uplod"){

    if($_FILES['file']['size']>0 && $_FILES['file']['name']!=""){
	    $file_size_max    = 8072000; //8000k

		$store_dir        = "../upload/export/";

		$ext_arr          = array('csv','xls','xlsx','txt');

		$accept_overwrite = true;

		$date1            = date("Y-m-d-His");

		$file_type        = extend($_FILES['file']['name']);

		$newname          = $date1.".".$file_type;

		//判断格式		

		if (in_array($file_type,$ext_arr) === false){

	echo "<script language='javascript'>layer.msg('上传的文件格式不对！',{icon:0,time: 1000,shift: -1}, function(){location.href='import_fwm.php';});</script>";


		  exit;

	   }

	    //判断文件的大小

		if ($_FILES['file']['size'] > $file_size_max) {

		echo "<script language='javascript'>layer.msg('文件过大！！',{icon:0,time: 1000,shift: -1}, function(){location.href='import_fwm.php';});</script>";


		  exit;

		}

		if (file_exists($store_dir.$_FILES['file']['name'])&&!$accept_overwrite)

		{

		echo "<script language='javascript'>layer.msg('文件已存在！',{icon:0,time: 1000,shift: -1}, function(){location.href='import_fwm.php';});</script>";

		  exit;

		}

		if (!move_uploaded_file($_FILES['file']['tmp_name'],$store_dir.$newname)) {

		echo "<script language='javascript'>layer.msg('文件复制失败！请检查文件权限!',{icon:0,time: 1000,shift: -1}, function(){location.href='import_fwm.php';});</script>";

		  exit;

		}

	  $filepath = $store_dir.$newname;

	 }
	 
	 else{

	   $filepath = "";

	   

	 }

	 if($filepath == ""){


		echo "<script language='javascript'>layer.msg('请选择文件！',{icon:0,time: 1000,shift: -1}, function(){location.href='import_fwm.php';});</script>";

		exit;

	 }


	$file_encoding = $_POST["file_encoding"];

   /////开始导入XLS或XLSX格式的文件
   /////非专业人士请勿修改以下代码，如需修改请确保与模板中的字段和顺序是否一致，否则会产生错误。

	if($file_type == "xls"  ||  $file_type == "xlsx"){
   
		$data = new Spreadsheet_Excel_Reader();		
		$data->setOutputEncoding('utf-8');
		$data->read($filepath);

	for ($i = 2;  $i < $data->sheets[0]['numRows']+1;  $i++) {

		    //判断上传的是否有重复

			$sql = "select id from tgs_agent where agentid='".$data->sheets[0]['cells'][$i][1]."' limit 1";	

			$res = mysql_query($sql);	

			$arr = mysql_fetch_array($res);	

			if(mysql_num_rows($res)>0){

			echo "<script language='javascript'>layer.msg('代理编号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";
			exit;

			}
			
			$sql = "select * from tgs_agent where weixin='".$data->sheets[0]['cells'][$i][4]."' limit 1";

	        $res = mysql_query($sql);

	        $arr = mysql_fetch_array($res);

	       if(mysql_num_rows($res)>0){

	      echo "<script language='javascript'>layer.msg('微信号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	        exit;

	            }
			
	
	        $sql = "select * from tgs_agent where phone='".$data->sheets[0]['cells'][$i][3]."' limit 1";

	       $res = mysql_query($sql);

	         $arr = mysql_fetch_array($res);

	         if(mysql_num_rows($res)>0){

	     echo "<script language='javascript'>layer.msg('手机号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	       exit;
		   }
		   

			mysql_query("insert into tgs_agent (agentid,name,phone,weixin,hmd,shzt) values ('".

			$data->sheets[0]['cells'][$i][1]."','".

			$data->sheets[0]['cells'][$i][2]."','".

			$data->sheets[0]['cells'][$i][3]."','".	
			
			$data->sheets[0]['cells'][$i][4]."','".	

			$hmd."','".			

            $shzt."')");				
					
		}
		

	  $k=$i-2;

	}
	elseif($file_type == "csv"){
	  setlocale(LC_ALL, 'zh_CN.UTF-8');
	   $file  = fopen($filepath,"r");
	   $k = 1;
	   while(!feof($file) && $data = __fgetcsv($file))
	   {
     
		 $result = array();

		   if($k>1 && !empty($data))
		   {
			   for($i=0;$i<5;$i++)
			    {
				  array_push($result,$data[$i]);
			    }
		      if($file_encoding == "gbk")
			  {
			   $result_1 = iconv("gbk", "utf-8"."//IGNORE", $result[1]);
			   $result_2 = iconv("gbk", "utf-8"."//IGNORE", $result[2]);
			   $result_3 = iconv("gbk", "utf-8"."//IGNORE", $result[3]);
			  
			   
			  }
			  else{
			   $result_1 = $result[1];
			   $result_2 = $result[2];
			   $result_3 = $result[3];
			  
			  
		}
			$sql = "select id from tgs_agent where bianhao='".$result[0]."' limit 1";

			$res = mysql_query($sql);

			$arr = mysql_fetch_array($res);

			if(mysql_num_rows($res)>0){

			echo "<script>alert('代理商编号重复，请修改！');location.href='?act=edit&id=".$arr["id"]."'</script>";
			exit;
			
			}
			
			$sql = "select * from tgs_agent where weixin='".$data->sheets[0]['cells'][$i][4]."' limit 1";

	        $res = mysql_query($sql);

	        $arr = mysql_fetch_array($res);

	       if(mysql_num_rows($res)>0){

	      echo "<script language='javascript'>layer.msg('微信号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	        exit;

	            }
			
	
	        $sql = "select * from tgs_agent where phone='".$data->sheets[0]['cells'][$i][3]."' limit 1";

	       $res = mysql_query($sql);

	         $arr = mysql_fetch_array($res);

	         if(mysql_num_rows($res)>0){

	     echo "<script language='javascript'>layer.msg('手机号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	       exit;
		   }
		   
			else{
			$sql = "insert  into  tgs_agent(agentid,name,phone,weixin,hmd,shzt)values('".$result[0]."','".$result_1."','".$result_2."','".$result_3."','".$hmd."','".$shzt."')";
			
		mysql_query($sql) || exit("ERR:" . $sql);
			
			}
			
		 }  
			

		 $k++;  
		 
		 	}
			
		 $k=$k-2;
		 fclose($file);
		 
		 
     //////导入txt文件//////////////////////////////

	}elseif($file_type == "txt"){	    

		$row = file($filepath); //读出文件中内容到一个数组当中

		$k   = 1;//统计表中的记录数

		for ($i=1;$i<count($row);$i++)//开始导入记录 

		{ 

			$result = explode(",",$row[$i]);//读取数据到数组中，以英文逗号为分格符

			if($file_encoding == "gbk"){			   

			   $result_1 = iconv("gbk", "utf-8"."//IGNORE", $result[1]);

			   $result_2 = iconv("gbk", "utf-8"."//IGNORE", $result[2]);

			   $result_3 = iconv("gbk", "utf-8"."//IGNORE", $result[3]);

			   $result_4 = iconv("gbk", "utf-8"."//IGNORE", $result[4]);	
			   
			  
		  

		    }else{			  

			   $result_1 = $result[1];

			   $result_2 = $result[2];

			   $result_3 = $result[3];

			   $result_4 = $result[4];
			   
			  
		    }  

			

			//判断上传的是否有重复

			$sql = "select id from tgs_code where bianhao='".$result[0]."' limit 1";	

			$res = mysql_query($sql);	

			$arr = mysql_fetch_array($res);	

			if(mysql_num_rows($res)>0){

			echo "<script>alert('该防伪码已存在，请修正你的防伪码！');location.href='?act=edit&id=".$arr["id"]."'</script>";

			exit;
			
			$sql = "select * from tgs_agent where weixin='".$data->sheets[0]['cells'][$i][4]."' limit 1";

	        $res = mysql_query($sql);

	        $arr = mysql_fetch_array($res);

	       if(mysql_num_rows($res)>0){

	      echo "<script language='javascript'>layer.msg('微信号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	        exit;

	            }
			
	
	        $sql = "select * from tgs_agent where phone='".$data->sheets[0]['cells'][$i][3]."' limit 1";

	       $res = mysql_query($sql);

	         $arr = mysql_fetch_array($res);

	         if(mysql_num_rows($res)>0){

	     echo "<script language='javascript'>layer.msg('手机号有重复！',{icon:0,time: 3000,shift: -1}, function(){location.href='edit_agent.php?id=".$arr["id"]."';});</script>";

	       exit;
		   }

			}else{

			$sql = "insert  into  tgs_agent(agentid,name,phone,weixin,hmd,shzt)values('".$result[0]."','".$result_1."','".$result_2."','".$result_3."','".$result_4."','".$hdm."','".$shzt."')";

			mysql_query($sql);

			$k++;

			}

		}

		$k=$k-1;

		fclose($row);

	}

	
	$msg= "恭喜，成功导入".$k."条代理商";

	@unlink($filepath);

	
	echo "<script language='javascript'>layer.msg('".$msg."',{icon:1,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";

				

	exit;
}
?> 
  </body>
</html>
