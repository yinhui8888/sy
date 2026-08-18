<?php
error_reporting(0);
require("../data/session.php");
require("../data/head.php");
$act = $_GET["act"];
$codeurl=$cf['site_url'];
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
	
	 <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="<?php echo $cf['manage_themes']; ?>/js/html5shiv.js"></script>
      <script src="<?php echo $cf['manage_themes']; ?>/js/respond.min.js"></script>
    <![endif]-->
	
	<!--弹窗JS -->
	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery-1.9.1.min.js"></script>
   <script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>
   

</head>
<body>
<?php ///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=3){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} ?>
<?php
///导出防伪码/////////////////////////////////////////////
if($act=="export_code")
{
	///如果选择的是csv导出 执行以下操作
	
	if($_POST['exprot_lx']=="CSV"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "防伪码";
		 $a        = 1;
		
		
		if($_POST['field_qrcode']=="1"){
		 $content .= ",二维码(印刷厂根据以下字符串即可印刷成二维码)";
		 $a        = 1;
		}
				
			
		if($_POST['field_txm']=="1"){
		 $content .= ",物流码";
		 $a        = 1;
		}
		
		if($_POST['field_riqi']=="1"){
		 $content .= ",生成批次";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= ",产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_zd1']=="1"){
		 $content .= ",代理商ID";
		 $a        = 1;
		}
		
		
		
		

		$content  .= "\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_code where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			  $content .= $arr["bianhao"];
			  
			  
			  if($_POST['field_qrcode']=="1"){
			  $content .= "," .$codeurl ."/ts/qrcode.php?bianhao=" .$arr["bianhao"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= ",".$arr["txm"];
			  }
			  
			  if($_POST['field_riqi']=="1"){
			  $content .= ",".$arr["riqi"];
			  }
			  
			  if($_POST['field_product']=="1"){
			  $content .= ",".$arr["product"];
			  }
			  
			  
			  
			  if($_POST['field_zd1']=="1"){
			  $content .= ",".$arr["zd1"];
			  }
			 
			  $content .= "\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商防伪防窜货和溯源系统";
 $content .= "微商软件  好用易用 功能强大    ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/fwm_csv_".date("YmdHis").".csv";///临时csv文件名称
		$fp = fopen($filename,'w+');//生成CSV文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('CSV文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载</b></span></a>，为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_fwm.php'</script>";
	   exit;
     }
}


///////////CSV执行完毕

///如果选择的是EXCLE导出 执行以下操作
	
	if($_POST['exprot_lx']=="EXCLE"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "防伪码";
		 $a        = 1;
		
		
		if($_POST['field_qrcode']=="1"){
		 $content .= "\t"."二维码(印刷厂根据以下字符串即可印刷成二维码)";
		 $a        = 1;
		}
				
			
		if($_POST['field_txm']=="1"){
		 $content .= "\t"."物流码";
		 $a        = 1;
		}
		
		if($_POST['field_riqi']=="1"){
		 $content .= "\t"."生成批次";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= "\t"."产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_zd1']=="1"){
		 $content .= "\t"."代理商ID";
		 $a        = 1;
		}
		
		
		
		

		$content  .= "\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_code where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			  $content .= $arr["bianhao"];
			  
			  
			  if($_POST['field_qrcode']=="1"){
			  $content .= "\t" .$codeurl ."/ts/qrcode.php?bianhao=" .$arr["bianhao"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= "\t".$arr["txm"];
			  }
			  
			  if($_POST['field_riqi']=="1"){
			  $content .= "\t".$arr["riqi"];
			  }
			  
			  if($_POST['field_product']=="1"){
			  $content .= "\t".$arr["product"];
			  }
			  
			  
			  
			  if($_POST['field_zd1']=="1"){
			  $content .= "\t".$arr["zd1"];
			  }
			 
			  $content .= "\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商防伪防窜货和溯源系统";
 $content .= "微商软件  好用易用 功能强大    ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/fwm_xls_".date("YmdHis").".xls";///临时xls文件名称
		$fp = fopen($filename,'w+');//生成xls文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('EXCLE文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载</b></span></a>，为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_fwm.php'</script>";
	   exit;
     }
}


///////////EXCLE导出执行完毕


///如果选择的是TXT导出 执行以下操作
	
	if($_POST['exprot_lx']=="TXT"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "防伪码";
		 $a        = 1;
		
		
		if($_POST['field_qrcode']=="1"){
		 $content .= ",二维码(印刷厂根据以下字符串即可印刷成二维码)";
		 $a        = 1;
		}
				
			
		if($_POST['field_txm']=="1"){
		 $content .= ",物流码";
		 $a        = 1;
		}
		
		if($_POST['field_riqi']=="1"){
		 $content .= ",生成批次";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= ",产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_zd1']=="1"){
		 $content .= ",代理商ID";
		 $a        = 1;
		}
		
		
		
		

		$content  .= "\r\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_code where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			  $content .= $arr["bianhao"];
			  
			  
			  if($_POST['field_qrcode']=="1"){
			  $content .= ",".$codeurl ."/ts/qrcode.php?bianhao=" .$arr["bianhao"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= ",".$arr["txm"];
			  }
			  
			  if($_POST['field_riqi']=="1"){
			  $content .= ",".$arr["riqi"];
			  }
			  
			  if($_POST['field_product']=="1"){
			  $content .=",".$arr["product"];
			  }
			  
			  
			  
			  if($_POST['field_zd1']=="1"){
			  $content .= ",".$arr["zd1"];
			  }
			 
			  $content .= "\r\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商防伪防窜货和溯源系统";
 $content .= "微商软件  好用易用 功能强大   ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/fwm_txt_".date("YmdHis").".txt";///临时txt文件名称
		$fp = fopen($filename,'w+');//生成txt文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('TXT文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载或右键选择目标另存为下载</b></span></a>，<br>为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_fwm.php'</script>";
	   exit;
     }
}


//////////防伪码导出结束
}
/////////////////////
///导出代理商信息/////////////////////////////////////////////
if($act=="export_agent")
{
	
	///如果选择的是csv导出 执行以下操作
	
	if($_POST['exprot_lx']=="CSV"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "代理商编号";
		 $a        = 1;
		
		
		if($_POST['field_name']=="1"){
		 $content .= ",姓名";
		 $a        = 1;
		}
				
			
		if($_POST['field_phone']=="1"){
		 $content .= ",手机号码";
		 $a        = 1;
		}
		
		if($_POST['field_weixin']=="1"){
		 $content .= ",微信号";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= ",产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_quyu']=="1"){
		 $content .= ",代理区域";
		 $a        = 1;
		}
		
		if($_POST['field_idcard']=="1"){
		 $content .= ",身份证号";
		 $a        = 1;
		}
		
		if($_POST['field_qq']=="1"){
		 $content .= ",QQ";
		 $a        = 1;
		}
		
		if($_POST['field_dengji']=="1"){
		 $content .= ",代理等级";
		 $a        = 1;
		}
		
		if($_POST['field_addtime']=="1"){
		 $content .= ",开始时间";
		 $a        = 1;
		}
		
		if($_POST['field_jietime']=="1"){
		 $content .= ",结束时间";
		 $a        = 1;
		}
		
		if($_POST['field_sjdl']=="1"){
		 $content .= ",上级代理";
		 $a        = 1;
		}
		
		if($_POST['field_hmd']=="1"){
		 $content .= ",黑名单";
		 $a        = 1;
		}
		
		if($_POST['field_shzt']=="1"){
		 $content .= ",审核状态";
		 $a        = 1;
		}
		
		

		$content  .= "\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_agent where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			  $content .= $arr["agentid"];
			  
			  
			  if($_POST['field_name']=="1"){
			  $content .= ",".$arr["name"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= ",".$arr["txm"];
			  }
			  
			  if($_POST['field_phone']=="1"){
			  $content .= ",".$arr["phone"];
			  }
			  
			  if($_POST['field_weixin']=="1"){
			  $content .= ",".$arr["weixin"];
			  }
			  
			  
			  
			  if($_POST['field_product']=="1"){
			  $content .= ",".$arr["product"];
			  }
			  
			   
			  if($_POST['field_quyu']=="1"){
			  $content .= ",".$arr["quyu"];
			  }
			  
			   
			  if($_POST['field_idcard']=="1"){
			  $content .= ",".$arr["idcard"];
			  }
			  
			  
			   
			  if($_POST['field_qq']=="1"){
			  $content .= ",".$arr["qq"];
			  }
			  
			   
			  if($_POST['field_dengji']=="1"){
			  $content .= ",".$arr["dengji"];
			  }
			  
			   
			  if($_POST['field_addtime']=="1"){
			  $content .= ",".$arr["addtime"];
			  }
			  
			    if($_POST['field_jietime']=="1"){
			  $content .= ",".$arr["jietime"];
			  }
			  
			    if($_POST['field_sjdl']=="1"){
			  $content .= ",".$arr["sjdl"];
			  }
			  
			    if($_POST['field_hmd']=="1"){
			  $content .= ",".$arr["hmd"];
			  }
			  
			    if($_POST['field_shzt']=="1"){
			  $content .= ",".$arr["shzt"];
			  }
			 
			  $content .= "\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商代理商管理系统";
 $content .= "微商软件  好用易用 功能强大   ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/agent_csv_".date("YmdHis").".csv";///临时csv文件名称
		$fp = fopen($filename,'w+');//生成CSV文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('CSV文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载</b></span></a>，为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_agent.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_agent.php'</script>";
	   exit;
     }
}


///////////CSV执行完毕

///如果选择的是EXCLE导出 执行以下操作
	
	if($_POST['exprot_lx']=="EXCLE"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "代理商编号";
		 $a        = 1;
		
		
		if($_POST['field_name']=="1"){
		 $content .= "\t"."姓名";
		 $a        = 1;
		}
				
			
		if($_POST['field_phone']=="1"){
		 $content .= "\t"."手机号码";
		 $a        = 1;
		}
		
		if($_POST['field_weixin']=="1"){
		 $content .= "\t"."微信号";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= "\t"."产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_quyu']=="1"){
		 $content .= "\t"."代理区域";
		 $a        = 1;
		}
		
		if($_POST['field_idcard']=="1"){
		 $content .= "\t"."身份证号";
		 $a        = 1;
		}
		
		if($_POST['field_qq']=="1"){
		 $content .= "\t"."QQ";
		 $a        = 1;
		}
		
		if($_POST['field_dengji']=="1"){
		 $content .= "\t"."代理等级";
		 $a        = 1;
		}
		
		if($_POST['field_addtime']=="1"){
		 $content .= "\t"."开始时间";
		 $a        = 1;
		}
		
		if($_POST['field_jietime']=="1"){
		 $content .= "\t"."结束时间";
		 $a        = 1;
		}
		
		if($_POST['field_sjdl']=="1"){
		 $content .= "\t"."上级代理";
		 $a        = 1;
		}
		
		if($_POST['field_hmd']=="1"){
		 $content .= "\t"."黑名单";
		 $a        = 1;
		}
		
		if($_POST['field_shzt']=="1"){
		 $content .= "\t"."审核状态";
		 $a        = 1;
		}
		

		$content  .= "\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_agent where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			 $content .= $arr["agentid"];
			  
			  
			  if($_POST['field_name']=="1"){
			  $content .= "\t".$arr["name"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= "\t".$arr["txm"];
			  }
			  
			  if($_POST['field_phone']=="1"){
			  $content .= "\t".$arr["phone"];
			  }
			  
			  if($_POST['field_weixin']=="1"){
			  $content .= "\t".$arr["weixin"];
			  }
			  
			  
			  
			  if($_POST['field_product']=="1"){
			  $content .= "\t".$arr["product"];
			  }
			  
			   
			  if($_POST['field_quyu']=="1"){
			  $content .= "\t".$arr["quyu"];
			  }
			  
			   
			  if($_POST['field_idcard']=="1"){
			  $content .= "\t".$arr["idcard"];
			  }
			  
			  
			   
			  if($_POST['field_qq']=="1"){
			  $content .= "\t".$arr["qq"];
			  }
			  
			   
			  if($_POST['field_dengji']=="1"){
			  $content .= "\t".$arr["dengji"];
			  }
			  
			   
			  if($_POST['field_addtime']=="1"){
			  $content .= "\t".$arr["addtime"];
			  }
			  
			    if($_POST['field_jietime']=="1"){
			  $content .= "\t".$arr["jietime"];
			  }
			  
			    if($_POST['field_sjdl']=="1"){
			  $content .= "\t".$arr["sjdl"];
			  }
			  
			    if($_POST['field_hmd']=="1"){
			  $content .= "\t".$arr["hmd"];
			  }
			  
			    if($_POST['field_shzt']=="1"){
			  $content .= "\t".$arr["shzt"];
			  }
			 
			  $content .= "\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商防伪防窜货和溯源系统";
 $content .= "微商软件  好用易用 功能强大  ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/agent_xls_".date("YmdHis").".xls";///临时xls文件名称
		$fp = fopen($filename,'w+');//生成xls文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('EXCLE文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载</b></span></a>，为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_agent.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_agent.php'</script>";
	   exit;
     }
}


///////////EXCLE导出执行完毕


///如果选择的是TXT导出 执行以下操作
	
	if($_POST['exprot_lx']=="TXT"){
	
	$chk = $_REQUEST["chk"];
	$chk = explode(",",$chk);///转化为数组
	$file_encoding = $_POST["file_encoding"];	
	$a   = 0;
	if(count($chk) > 0){
		
		
		 $content  = "代理商编号";
		 $a        = 1;
		
		
		if($_POST['field_name']=="1"){
		 $content .= ",姓名";
		 $a        = 1;
		}
				
			
		if($_POST['field_phone']=="1"){
		 $content .= ",手机号码";
		 $a        = 1;
		}
		
		if($_POST['field_weixin']=="1"){
		 $content .= ",微信号";
		 $a        = 1;
		}
		
		if($_POST['field_product']=="1"){
		 $content .= ",产品ID";
		 $a        = 1;
		}
		
		if($_POST['field_quyu']=="1"){
		 $content .= ",代理区域";
		 $a        = 1;
		}
		
		if($_POST['field_idcard']=="1"){
		 $content .= ",身份证号";
		 $a        = 1;
		}
		
		if($_POST['field_qq']=="1"){
		 $content .= ",QQ";
		 $a        = 1;
		}
		
		if($_POST['field_dengji']=="1"){
		 $content .= ",代理等级";
		 $a        = 1;
		}
		
		if($_POST['field_addtime']=="1"){
		 $content .= ",开始时间";
		 $a        = 1;
		}
		
		if($_POST['field_jietime']=="1"){
		 $content .= ",结束时间";
		 $a        = 1;
		}
		
		if($_POST['field_sjdl']=="1"){
		 $content .= ",上级代理";
		 $a        = 1;
		}
		
		if($_POST['field_hmd']=="1"){
		 $content .= ",黑名单";
		 $a        = 1;
		}
		
		if($_POST['field_shzt']=="1"){
		 $content .= ",审核状态";
		 $a        = 1;
		}
		
		
		
		
		

		$content  .= "\r\n";
		if($a == 0){
		    header("content-Type: text/html; charset=utf-8");
	        echo "<script language='javascript'>layer.msg('请至少选择一个字段！请关闭重新勾选。',{icon:1,time: -1,shift: -1});</script>";
	        exit;
		}
		$countchk = count($chk);
		for($i=0;$i<$countchk;$i++)  
		{ 
		  $sql="select * from tgs_agent where id='$chk[$i]' limit 1";
		  $res=mysql_query($sql);
		  while($arr=mysql_fetch_array($res)){
			  
			 
			$content .= $arr["agentid"];
			  
			  
			  if($_POST['field_name']=="1"){
			  $content .= ",".$arr["name"];
			  }
			  
			 if($_POST['field_txm']=="1"){
			  $content .= ",".$arr["txm"];
			  }
			  
			  if($_POST['field_phone']=="1"){
			  $content .= ",".$arr["phone"];
			  }
			  
			  if($_POST['field_weixin']=="1"){
			  $content .= ",".$arr["weixin"];
			  }
			  
			  
			  
			  if($_POST['field_product']=="1"){
			  $content .= ",".$arr["product"];
			  }
			  
			   
			  if($_POST['field_quyu']=="1"){
			  $content .= ",".$arr["quyu"];
			  }
			  
			   
			  if($_POST['field_idcard']=="1"){
			  $content .= ",".$arr["idcard"];
			  }
			  
			  
			   
			  if($_POST['field_qq']=="1"){
			  $content .= ",".$arr["qq"];
			  }
			  
			   
			  if($_POST['field_dengji']=="1"){
			  $content .= ",".$arr["dengji"];
			  }
			  
			   
			  if($_POST['field_addtime']=="1"){
			  $content .= ",".$arr["addtime"];
			  }
			  
			    if($_POST['field_jietime']=="1"){
			  $content .= ",".$arr["jietime"];
			  }
			  
			    if($_POST['field_sjdl']=="1"){
			  $content .= ",".$arr["sjdl"];
			  }
			  
			    if($_POST['field_hmd']=="1"){
			  $content .= ",".$arr["hmd"];
			  }
			  
			    if($_POST['field_shzt']=="1"){
			  $content .= ",".$arr["shzt"];
			  }
			 
			  $content .= "\r\n";
			  
		  }///while结束
		 
		}//for结束
 $content .= "微商防伪防窜货和溯源系统";
 $content .= "微商软件  好用易用 功能强大   ";
 
		if($file_encoding == "gbk"){
		 $content = iconv("utf-8", "gb2312"."//IGNORE", $content);
		}
		
		$filename = "../upload/export/agent_txt_".date("YmdHis").".txt";///临时txt文件名称
		$fp = fopen($filename,'w+');//生成txt文件
		if(fwrite($fp,$content)){		
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('TXT文档导出成功：<br><a href=".$filename." ><span class=green><b>点击下载或右键选择目标另存为下载</b></span></a>，<br>为了安全考虑，下载后请及时<a href=?act=dels&ew80com=".$filename."><span class=red><b>删除该文档</b></span></a>',{icon:1,time:-1,shift: -1}, function(){location.href='exprot_fwm.php';});</script>";
		}else{
		  header("content-Type: text/html; charset=utf-8");
		  echo "<script language='javascript'>layer.msg('导出失败，错误原因：<br>../upload/export文件夹无权限或不存在！',{icon:2,time: -1,shift: -1}, function(){location.href='exprot_agent.php';});</script>";
		}
		fclose($fp);
     }else{
	   header("content-Type: text/html; charset=utf-8");
	   echo "<script>alert('请选择要导出的防伪码');window.location.href='list_agent.php'</script>";
	   exit;
     }
}

}
?>
<?php 
if($act == "dels")
{ 
  $delfile=$_GET['ew80com'];
  unlink($delfile);
  echo "<script language='javascript'>layer.msg('成功删除导出文件".$delfile."！',{icon:1,time: -1,shift: -1});</script>";
  exit;
}
?>
</body>
</html>