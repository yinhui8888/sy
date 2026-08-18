<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("session.php");
require_once "../wx/jssdk.php";
$jssdk = new JSSDK($cf['AppID'], $cf['AppSecret']);  
$signPackage = $jssdk->GetSignPackage();
$huiyuan=$_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";
	$result=mysql_query($sql);
	$arr=mysql_fetch_array($result);
	$acid      = $arr["id"];
	$agentid      = $arr["agentid"];
	$aname      = $arr["name"];
	$aweixin      = $arr["weixin"];
	$adengji      = $arr["dengji"];	
	$myphone    =$arr["phone"];
	$face     = $arr["face"];
$act = $_GET["act"];	
?>
<?php 
$sql="select * from tgs_dljb  where id=".$adengji."  limit 1";
	$result=mysql_query($sql);
	$arr2=mysql_fetch_array($result);
	$mydljb    =$arr2["dljb"];
	$checkper      = $arr2["checkper"];
	$editper      = $arr2["editper"];
	$delper      = $arr2["delper"];
	$sjcheckper     = $arr2["sjcheckper"];	
	$zxgl     = $arr2["zxgl"];	
	$fhgl     = $arr2["fhgl"];	
	$thgl     = $arr2["thgl"];	
	$lcgl     = $arr2["lcgl"];	
?>
<!DOCTYPE html>
<html>
<head>
		<meta http-equiv="Content-Type" content="text/html"; charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0 user-scalable=no">
        <meta name="format-detection" content="telephone=no">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<script src="layer/layer.js"></script>
<title>装箱操作</title>

<div class="page_topbar ">
<?php
 if($zxgl=="0"){  
   echo "<script>layer.open({
    content: '权限不足'
    ,btn: ['返回']
    ,yes: function(index){
     location.href='index.php';
    }
  });</script>";		 
	exit;
  }
  ?>
        <a href="index.php"><i class="fa fa-angle-left"></i></a>
        <div style="text-align:center; padding-top:10px">装箱操作</div>
    </div>
	<div class="t-line"></div>
    
<div id="containers">
    <div class="address_main">
	  <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="?act=add" >
       
      
		 <input type="hidden"  name="czy"  value="<?php echo "经销商[".$aname."]";?>" >
		 	<div class="line"> <input type="text"  name="minbox"  id="minbox"  placeholder="输入或扫描小箱条码" ><div class="vqrcode2"  onclick="vqrcode()">扫码</div ></div>
		
		<div class="line2">  <textarea  cols="20" rows="5"   name="txm"  id="txm" placeholder="输入物流码，一行一个，支持连扫录入 "   ></textarea>
		<div class="vqrcode"  onclick="vqrcode2()">扫码</div >
		</div>
	
      
		<div class="line"><span >装箱：</span><input type="text" class="input2" name="zxdate" value="<?php echo date('Y-m-d H:i:s');?>"></div>

		
	
		
    </div>

  
	 <div class="line"> <button class="address_sub1" type="submit" name="Submit" >确认操作</button></div>
   </div>
</form>
<?php
 
/////保存新增
if($act == "add")
{
	
  
 
  $txm = str_replace("\r\n",";",trim($_POST["txm"]));////过滤掉所有空格,并替换成;
  $txms = explode(";",$txm); ///将每行转换成数组
  $box = trim($_POST['minbox']); //小箱条码
  $zxdate = $_POST['zxdate']; //操作时间
  $czy = $_POST['czy']; //操作员
  $zxm = "产品装箱，外箱码: ".$_POST['minbox']; //操作记录
  $lcsm="产品装箱，装入外箱码为:".$box."的箱内";///流程记录说明
  ////检测小箱码是否有重复  
  if($_POST['minbox'] == ""){
 echo "<script>layer.open({content: '请填写小箱码',skin: 'footer',time: 4});</script>";	
 exit;
}
  $dsql = "select * from  tgs_box   where  box='".$box."'   limit 1";
	$dres = mysql_query($dsql);
	$arr = mysql_fetch_array($dres);
	if(mysql_num_rows($dres)>0){     
	  echo "<script>layer.open({content: '小箱码有重复！。',skin: 'footer',time: 4});</script>";		 
	  exit;
	}

 /////小箱码检测结束 
  
	///开始写入数据
 if(count($txms)>0){
	  $countchk = count($txms);

		for($i=0;$i<$countchk;$i++)  

		{  
            
		 ///检测物流码是否存在
  $sql = "select * from tgs_code where txm='".trim($txms[$i])."' limit 1";
  $res = mysql_query($sql);
  $arr = mysql_fetch_array($res); 
  if(mysql_num_rows($res)<= 0){	
	
	 echo "<script>layer.open({content: '物流码 ".trim($txms[$i])." 不存在',skin: 'footer',time: 4});</script>";		 
	 exit;
	}

  if($arr['qiyong']=="no"){	
	
	  echo "<script>layer.open({content: ' ".$txms[$i]." 对应的防伪码未启用，请先启用！',skin: 'footer',time: 4});</script>";
	 exit;
	}	
 if($arr['fahuo']=="yes"){	
	
	   echo "<script>layer.open({content: '装箱失败：物流码 ".$txms[$i]." 已经发货',skin: 'footer',time: 4});</script>";
	 exit;
	}
	
	$sql = "select * from tgs_box  order by id desc";
  $res = mysql_query($sql);
  while($arr = mysql_fetch_array($res)){ 
  $xtxm= explode(";",$arr['txm']);
  if(in_array(trim($txms[$i]),$xtxm)){	
	
	  echo "<script>layer.open({content: '装箱失败,物流码".trim($txms[$i])."已装过箱！',skin: 'footer',time: 4});</script>";
	 exit;
	}		
  }
mysql_query("update tgs_code  set   zbox='yes' where txm='".$txms[$i]."' ");	
/////将发货记录写入流程记录中
  mysql_query("insert  into  tgs_lc  set   lcid = '1' ,czy='".$czy."' ,czdate='".$zxdate."',txm='".trim($txms[$i])."',zrr='".$czy."',lcsm='".$lcsm."',zt='yes'");	
	
		} 
 }
  mysql_query("insert  into  tgs_box   set  box='".$box."',zxdate='".$zxdate."',txm='".$txm."' ,zxclass='min' ");
  mysql_query("insert  into  tgs_box_log   set  zxm='".$zxm."',zxdate='".$zxdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");
  

   echo "<script>layer.open({content: '装箱成功!',time: 2});</script>";		
 


}

?>
</body>
<script src="http://res.wx.qq.com/open/js/jweixin-1.2.0.js"></script>
<script>
  /*
   * 注意：
   * 1. 所有的JS接口只能在公众号绑定的域名下调用，公众号开发者需要先登录微信公众平台进入“公众号设置”的“功能设置”里填写“JS接口安全域名”。
   * 2. 如果发现在 Android 不能分享自定义内容，请到官网下载最新的包覆盖安装，Android 自定义分享接口需升级至 6.0.2.58 版本及以上。
   * 3. 常见问题及完整 JS-SDK 文档地址：http://mp.weixin.qq.com/wiki/7/aaa137b55fb2e0456bf8dd9148dd613f.html
   *
   * 开发中遇到问题详见文档“附录5-常见错误及解决办法”解决，如仍未能解决可通过以下渠道反馈：
   * 邮箱地址：weixin-open@qq.com
   * 邮件主题：【微信JS-SDK反馈】具体问题
   * 邮件内容说明：用简明的语言描述问题所在，并交代清楚遇到该问题的场景，可附上截屏图片，微信团队会尽快处理你的反馈。
   */
  wx.config({
    debug: false,
    appId: '<?php echo $signPackage["appId"];?>',
    timestamp: <?php echo $signPackage["timestamp"];?>,
    nonceStr: '<?php echo $signPackage["nonceStr"];?>',
    signature: '<?php echo $signPackage["signature"];?>',
	url: '<?php echo $signPackage["url"];?>',
    jsApiList: [
      // 微信扫一扫
        'scanQRCode'
    ]
  });
   function vqrcode(){
	   wx.scanQRCode({
    needResult: 1, // 默认为0，扫描结果由微信处理，1则直接返回扫描结果，
    scanType: ["qrCode","barCode"], // 可以指定扫二维码还是一维码，默认二者都有
    success: function (res) {
    var result = res.resultStr; // 当needResult 为 1 时，扫码返回的结果
	var serial = result.split(",");
	serial = serial[serial.length-1];
	document.getElementById("minbox").value = serial
	
}
});
	   
   }
   
  function vqrcode2(){
	   wx.scanQRCode({
    needResult: 1, // 默认为0，扫描结果由微信处理，1则直接返回扫描结果，
    scanType: ["qrCode","barCode"], // 可以指定扫二维码还是一维码，默认二者都有
    success: function (res) {
    var result = res.resultStr; // 当needResult 为 1 时，扫码返回的结果
	var serial = result.split(",");
	serial = serial[serial.length-1];
	document.getElementById("txm").value += serial += '\r\n'
	
}
});
	   
   }   
 
</script>
</html>