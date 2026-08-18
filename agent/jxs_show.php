<?php
error_reporting(0);
require ("head.php");
$act = $_GET["act"];
?>
<!DOCTYPE html>
<html>
<head>
		<meta http-equiv="Content-Type" content="text/html"; charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0 user-scalable=no">
        <meta name="format-detection" content="telephone=no">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<script src="layer/layer.js"></script>
		</head>
		<body>

<?php 
	
	$editid = $_GET["id"];
	$sql = "select * from tgs_agent where id='$editid' and sjdl in ($chaxunc) limit 1";
	$result = mysql_query($sql);
	$arr = mysql_fetch_array($result);
	$agentid = $arr["agentid"];
	$idcard = $arr["idcard"];
	$dengji = $arr["dengji"];
	$product = $arr["product"];
	$quyu = $arr["quyu"];
	$shuyu = $arr["shuyu"];
	$hmd = $arr["hmd"];
	$sjdl = $arr["sjdl"];
	$password = $arr["password"];
	$qudao = $arr["qudao"];
	$about = $arr["about"];
	$addtime = $arr["addtime"];
	$jietime = $arr["jietime"];
	$name = $arr["name"];
	$tel = $arr["tel"];
	$fax = $arr["fax"];
	$phone = $arr["phone"];
	$danwei = $arr["danwei"];
	$email = $arr["email"];
	$url = $arr["url"];
	$qq = $arr["qq"];
	$weixin = $arr["weixin"];
	$wangwang = $arr["wangwang"];
	$paipai = $arr["paipai"];
	$zip = $arr["zip"];
	$dizhi = $arr["dizhi"];
	$beizhu = $arr["beizhu"];
	$rn = "修改代理商信息";
	
	///关联产品名获取
	$sql ="select * from tgs_pro where id='$product'  limit 1";
	$result = mysql_query($sql);
	$arr = mysql_fetch_array($result);
	$cp_name = $arr['pro_name'];
	///关联代理级别名获取
	$sql ="select * from tgs_dljb where id='$dengji'  limit 1";
	$result = mysql_query($sql);
	$arr = mysql_fetch_array($result);
	$mydengji = $arr['dljb'];
if ($act == "edit") {
	?>
		
		<title>代理资料修改</title>

<div class="page_topbar ">
        <a href="listdengji.php"><i class="fa fa-angle-left"></i></a>
        <div style="text-align:center; padding-top:10px">代理商资料修改</div>
    </div>
	<div class="t-line"></div>
    
<div id="containers">
    <div class="address_main">
	  <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=save_agentedit" >
     		
     <input  type="hidden"  name="editid"   value="<?php echo  $editid;?>"  >
	 <input  type="hidden"  name="oldpw"   value="<?php echo  $password;?>"  >
		 <div class="line"><span >代理编号</span>  <input  type="text"  name="agentidaa"  class="input2" value="<?php echo $agentid;?>"  disabled="disabled" ></div>
      	<div class="line"> <span >姓名</span> <input type="text" name="name" class="input2" value="<?php echo $name;?>" ></div>
		<div class="line">  <span >手机</span><input  type="text"  name="phone"  class="input2" value="<?php echo $phone;?>" readonly ></div>
		<div class="line"><span >密码</span><input type="password" name="password" class="input2" placeholder="********"  ></div>
       <div class="line"><span >身份证</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $idcard;?>" ></div>
        
      
        <div class="line"><span >微信号</span><input type="text" name="weixin" class="input2" value="<?php echo $weixin;?>"  disabled="disabled" ></div>
		<div class="line"><span >QQ号</span><input type="text" name="qq" class="input2" value="<?php echo $qq;?>" ></div>
		
		 <?php 
		 ///获取代理产品名
	$sql = "select * from tgs_pro where id='$product' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$myproduct = $arra['pro_name'];
		 ?>
	   <div class="line"><span >代理产品</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $myproduct;?>" disabled="disabled" ></div>
	   <?php ///获取等级名
	$sql = "select * from tgs_dljb where id='$dengji' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$mydengji = $arra['dljb'];
	?>
	   <div class="line"><span >代理等级</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $mydengji;?>"  disabled="disabled" ></div>
	   
	    <div class="line"><span >代理区域</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $quyu;?>"  disabled="disabled" ></div>
		
		<?php $sql = "select * from tgs_agent where id='$sjdl' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$sjdlname = $arra["name"];
	$sjdlid = $arra["id"];
	$sjdlphone = $arra["phone"];
		?>
	<div class="line"><span >所属上级</span><input type="text" name="sjdl" class="input2" value="<?php echo $sjdlname."(".$sjdlphone.")";?>" disabled="disabled" ></div>	
	
	 <div class="line"><span >代理开始</span><input  type="text"  name="addtime"  class="input2" value="<?php echo $addtime;?>"  readonly ></div>
	  <div class="line"><span >代理结束</span><input  type="text"  name="jietime"  class="input2" value="<?php echo $jietime;?>"   readonly></div>

	   </div>

  
	 <div class="line"> <button class="address_sub1" type="submit" name="Submit" id="tj" >确认修改</button></div>
   </div>
</form>
<?php
}
?>
 

 <?php if($act == "view") {?>
 		
		<title>查看代理商详情</title>

<div class="page_topbar ">
        <a href="javascript:history.back()"><i class="fa fa-angle-left"></i></a>
        <div style="text-align:center; padding-top:10px">查看代理商详情</div>
    </div>
	<div class="t-line"></div>
    
<div id="containers">
    <div class="address_main">
	  <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="" >
     		
     <input  type="hidden"  name="editid"   value="<?php echo  $editid;?>"  >
	 <input  type="hidden"  name="oldpw"   value="<?php echo  $password;?>"  >
		 <div class="line"><span >代理编号</span>  <input  type="text"  name="agentidaa"  class="input2" value="<?php echo $agentid;?>"  disabled="disabled" ></div>
      	<div class="line"> <span >姓名</span> <input type="text" name="name" class="input2" value="<?php echo $name;?>" readonly></div>
		<div class="line">  <span >手机</span><input  type="text"  name="phone"  class="input2" value="<?php echo $phone;?>" readonly ></div>
	       <div class="line"><span >身份证</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $idcard;?>" readonly></div>
        
      
        <div class="line"><span >微信号</span><input type="text" name="weixin" class="input2" value="<?php echo $weixin;?>"  disabled="disabled" ></div>
		<div class="line"><span >QQ号</span><input type="text" name="qq" class="input2" value="<?php echo $qq;?>" readonly></div>
		
		 <?php 
		 ///获取代理产品名
	$sql = "select * from tgs_pro where id='$product' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$myproduct = $arra['pro_name'];
		 ?>
	   <div class="line"><span >代理产品</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $myproduct;?>" disabled="disabled" ></div>
	   <?php ///获取等级名
	$sql = "select * from tgs_dljb where id='$dengji' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$mydengji = $arra['dljb'];
	?>
	   <div class="line"><span >代理等级</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $mydengji;?>"  disabled="disabled" ></div>
	   
	    <div class="line"><span >代理区域</span>  <input  type="text"  name="idcard"  class="input2" value="<?php echo $quyu;?>"  disabled="disabled" ></div>
		
		<?php $sql = "select * from tgs_agent where id='$sjdl' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$sjdlname = $arra["name"];
	$sjdlid = $arra["id"];
	$sjdlphone = $arra["phone"];
		?>
	<div class="line"><span >所属上级</span><input type="text" name="sjdl" class="input2" value="<?php echo $sjdlname."(".$sjdlphone.")";?>" disabled="disabled" ></div>	
	
	 <div class="line"><span >代理开始</span><input  type="text"  name="addtime"  class="input2" value="<?php echo $addtime;?>"  readonly ></div>
	  <div class="line"><span >代理结束</span><input  type="text"  name="jietime"  class="input2" value="<?php echo $jietime;?>"   readonly></div>

	   </div>

   </div>
</form>
<?php
}
?>
 
<?php
////////保存修改的下级代理资料
if ($act == "save_agentedit") {
	$password = trim($_POST["password"]);
	$editid = $_REQUEST["editid"];
	$agentid = trim($_REQUEST["agentid"]);
	$idcard = trim($_REQUEST["idcard"]);
	$dengji = trim($_REQUEST["dengji"]);
	$product = trim($_REQUEST["product"]);
	$quyu = trim($_REQUEST["quyu"]);
	$hmd = trim($_REQUEST["hmd"]);
	$newpassword = md5(trim($_REQUEST["password"]));
	$repassword =md5(trim($_REQUEST["repassword"]));
	$addtime = trim($_REQUEST["addtime"]);
	$jietime = trim($_REQUEST["jietime"]);
	$name = trim($_REQUEST["name"]);
	$phone = trim($_REQUEST["phone"]);
	$qq = trim($_REQUEST["qq"]);
	$weixin = trim($_REQUEST["weixin"]);


	if ($_POST["password"]==""){
	$newpassword = $_POST["oldpw"];
  }else{
  $newpassword   = md5($_POST["password"]);}


	if (strlen($newpassword) < 4) {
		
		 echo "<script> layer.open({
    content: '密码长度不能小于4位'
    ,btn: ['确定']
    ,yes: function(index){
     location.href='?act=per&id=".$editid."';
    }
  });</script>";
	exit;
	}

	if ($editid == "") {
		echo "<script>alert('ID参数有误');location.href='?'</script>";
		exit();
	}


	$sql = "update tgs_agent  set  password = '" . $newpassword . "',idcard = '" . $idcard . "',name='" . $name . "',phone='" . $phone . "',qq='" . $qq . "'  where id='$editid' limit 1";
	mysql_query($sql);
	
	 echo "<script> layer.open({
    content: '资料修改成功'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";	 

}

?>
 
</body>

</html>