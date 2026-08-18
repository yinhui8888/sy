<?php
error_reporting(0);
require ("head.php");
include_once("../sms/Sms.php");
$act = $_GET["act"];
?>

<!DOCTYPE html>
<html lang="zh-cn">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>经销商中心--<?php echo $cf['site_name'];?></title>
	<link rel="stylesheet" type="text/css" href="css/ui.css">
	<script src="layer/layer.js"></script>
	<script src="js/jquery-2.0.0.js"></script>
    <script text="type/javascript" src="js/input.js"></script>
</head>
<body>

<div class="header">
	<div class="header-background"></div>
	<div class="toolbar statusbar-padding">
	
		<button class="bar-button back-button" onClick="location.href='index.php'"   dwz-event-on-click="click"><i class="icon icon-back"></i></button>
		<div class="header-title">
			<div class="title">代理升级审核</div>
		</div>
	</div>
</div>
<div style="height:44px"></div>
<?php if($sjcheckper!="1"){
	
	 echo "<script> layer.open({
    content: '没有审核权限！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";
}
?>
<?php

if ($act == "") {
	$agent_list = array();
	$agentid = trim($_REQUEST["agentid"]);
	$product = trim($_REQUEST["product"]);
	$weixin = trim($_REQUEST["weixin"]);
	$phone = trim($_REQUEST["phone"]);
	$name = trim($_REQUEST["name"]);
	$quyu = trim($_REQUEST["quyu"]);
	$shuyu = trim($_REQUEST["shuyu"]);
	$h = trim($_REQUEST["h"]);
	$pz = trim($_REQUEST["pz"]);
	$sql = "select * from tgs_agent where sjdl in ($chaxunc) and  sqdengji <>''";

	if ($agentid != "") {
		$sql .= " and agentid like '%$agentid%'";
	}

	if ($phone != "") {
		$sql .= " and phone like '%$phone%'";
	}

	if ($name != "") {
		$sql .= " and name like '%$name%'";
	}

	if ($weixin != "") {
		$sql .= " and weixin like '%$weixin%'";
	}

	if ($h == "1") {
		$sql .= " order by hits desc,id desc";
	}
	else if ($h == "0") {
		$sql .= " order by hits asc,id desc";
	}
	else {
		$sql .= " order by id desc";
	}

	$result = mysql_query($sql);

	if ($pz == "") {
		$pagesize = $cf["list_num"];
		$pz = $cf["list_num"];
	}
	else {
		$pagesize = $pz;
	}

	$total = mysql_num_rows($result);
	$filename = "?agentid=" . $agentid . "&product=" . $product . "&quyu=" . $quyu . "&shuyu=" . $shuyu . "&h=" . $h . "&pz=" . $pz . "";
	$currpage = intval($_REQUEST["page"]);

	if (!is_int($currpage)) {
		$currpage = 1;
	}

	if (intval($currpage) < 1) {
		$currpage = 1;
	}

	if ($total < (intval($currpage - 1) * $pagesize)) {
		$currpage = 1;
	}

	if (($total % $pagesize) == 0) {
		$totalpage = intval($total / $pagesize);
	}
	else {
		$totalpage = intval($total / $pagesize) + 1;
	}

	if (($total != 0) && (1 < $currpage)) {
		mysql_data_seek($result, ($currpage - 1) * $pagesize);
	}

	$i = 0;

	while ($arr = mysql_fetch_array($result)) {
		$i++;

		if ($pagesize < $i) {
			break;
		}

		$agent_list[] = $arr;
	}
?>
<SCRIPT language="javascript">

function CheckAll(form)

  {

  for (var i=0;i<form.elements.length;i++)

    {

    var e = form.elements[i];

    if (e.Name != "chkAll"&&e.disabled==false)

       e.checked = form.chkAll.checked;

    }

  }

function CheckAll2(form)

  {

  for (var i=0;i<form.elements.length;i++)

    {

    var e = form.elements[i];

    if (e.Name != "chkAll2"&&e.disabled==false)

       e.checked = form.chkAll2.checked;

    }

  }  

  

function ConfirmDel()
{
	if(document.myform.Action.value=="del_all")
	{
		document.myform.action="?act=delagent";
		if(confirm("确认删除吗？"))
		    return true;
		else
			return false;
	}	
}



</SCRIPT>
<div>

<form method="post" name="myform" id="myform" action="?"  onsubmit="return ConfirmDel();">		
	<div class="main_con" style="margin-bottom:0;">
		<div class="main_con">
			<div class="main_con_allchoose ">
				  <?php if ($delper == '1') {?>
		
		 <button type="submit" name="check" id="del"  style="color:#ffffff;border:1px solid #555; padding:2px 5px;font-size:12px; border-radius:3px;background-color: #555;"  onClick="document.myform.Action.value='del_all'"> 删除已选 </button>
		 <input name="Action" type="hidden" id="Action" value="">
		
		<?php }?><span class="circle"><i class='input_style checkbox_bg  mychk'><INPUT TYPE="checkbox"  NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></i></span> 

			</div>
			
		<div class="main_con_goods">
			<ul>
			<?php for ($i = 0; $i < count($agent_list); $i++) {?>
				<li >
				<div style="left:-10px;">
			

				
				
					<section class="aui-crl" >
				
					
					<i class='input_style checkbox_bg  mychk'><input name="chk[]" type="checkbox" id="chk[]"  value="<?php echo $agent_list[$i]["id"];?>"></i>
						<img src="<?php  if ($agent_list[$i]["face"]!=""){echo $agent_list[$i]["face"];}else{echo "/upload/image/noface.jpg";};?>" style="width:55px; height:55px;">
					</section>
				</div>	
					<div style="width:auto; padding-left:10px">
						<h2><?php echo $agent_list[$i]["name"];?> (<?php echo $agent_list[$i]["phone"];?>)</h2>
						<p class="aui-o">编号:
						<?php
						echo $agent_list[$i]["agentid"];
        ////代理级别名称获取
		$djids = $agent_list[$i]['dengji'];
		$sql="select * from tgs_dljb  where  id='$djids' ";
		$query = mysql_query($sql);
		$arr = mysql_fetch_array($query);
		$xdengji = $arr['dljb'];
		echo "&nbsp;&nbsp;&nbsp;&nbsp;".$xdengji;
	
		?>
		  
						</p>
						<?php 
						$sjdlaa = $agent_list[$i]["sjdl"];
		$sql = "select * from tgs_agent where id='$sjdlaa' limit 1";
		$result = mysql_query($sql);
		$arra = mysql_fetch_array($result);
		$sjdlname = $arra["name"];///上家姓名
		$sjdlid = $arra["id"];
		$sjdlweixin = $arra["weixin"];///上家微信号
		$sjdlphone = $arra["phone"];///上家手机号
						?>
						 <?php  
						 ///获取代理产品名称
						 $dl_pro =$agent_list[$i]["product"];
						 $psql = "select * from tgs_pro  where id=$dl_pro  limit 1";
 $pres = mysql_query($psql);
 $parr = mysql_fetch_array($pres);
 $cp_name  = $parr['pro_name'];
 ?>  
						<p class="aui-o">上级：<?php echo $sjdlname;?> (<?php echo $sjdlphone;?>)</p>
						
						<?php 
						////获取申请的等级的名
						$ew80_sqdj = $agent_list[$i]["sqdengji"];
		$sql = "select * from tgs_dljb where id='$ew80_sqdj' limit 1";
		$ew80net_res = mysql_query($sql);
		$ew80net_arrs= mysql_fetch_array($ew80net_res);
		$sq_djname = $ew80net_arrs["dljb"];///申请的等级名称
	
						?>
						
						<p class="aui-o" style="color:red;">申请等级：<?php echo $sq_djname;?>  &nbsp;&nbsp;时间：<?php echo $agent_list[$i]["sqtime"];?>  </p>
						<p class="money">
							<?php
if ($agent_list[$i]["dkpic"] != "") {
			$dkpicaa = $agent_list[$i]["dkpic"];?>
			<a href="../<?php echo $dkpicaa;?>" style="color:#ffffff;border:1px solid #1cbb7f; padding:2px 5px;font-size:12px; border-radius:3px;background-color: #1cbb7f;" target="_blank">查看凭据</a>
         
		<?php } ?>
						
		
						
						
						
						
						
						
						<a href="?act=save_sqdengji&sqdj=<?php echo $agent_list[$i]["sqdengji"];?>&product=<?php echo $cp_name;?>&dljb=<?php echo $sq_djname;?>&sjdl=<?php echo $sjdlname;?>&editid=<?php echo $agent_list[$i]["id"];?>" style="color:#ffffff;border:1px solid #F70909; padding:2px 5px;font-size:12px; border-radius:3px;background-color: #F70909;">确认升级</a>
						
						<a href="?act=del_sqdengji&sqdj=<?php echo $agent_list[$i]["sqdengji"];?>&product=<?php echo $cp_name;?>&dljb=<?php echo $sq_djname;?>&sjdl=<?php echo $sjdlname;?>&editid=<?php echo $agent_list[$i]["id"];?>" style="color:#ffffff;border:1px solid #888; padding:2px 5px;font-size:12px; border-radius:3px;background-color: #888;">取消升级</a>
						
					
					
						
						</p>
					</div>
				</li>
				
				
				
				
				
				
			<?php } ?>
			</ul>
		</div>
		
	</div>
	
	
</div>
<?php }?>

<div class="aui-links">
<?php if($currpage==1){?>
	<a>上一页</a>
	 <?php } else {?>
	  <a href="<?php echo $filename;?>&page=<?php echo ($currpage-1);?>">上一页</a><?php }?>
	<a >
	<select name='page' size='1' id="page" onchange='javascript:submit()'  >
  <?php

			  for($i=1;$i<=$totalpage;$i++)

			  {

			  ?>
  <option value="<?php echo $i; ?>" <?php if ($currpage==$i) echo "selected"; ?>> 第<?php echo $i;?>页</option>
  <?php }?>
</select>
  </a>
  <?php 
   if($currpage==$totalpage)
	{?>
	
	<a >下一页</a>
	 <?php }else{?>
	 <a href="<?php echo $filename;?>&page=<?php echo ($currpage+1);?>">下一页</a>
	 <?php }?>
	

</div>
		
</form>
<?php

if ($act == "save_sqdengji") {
	$editid = $_REQUEST["editid"];
	$sqdj = $_REQUEST["sqdj"];
	$agentid = trim($_REQUEST["agentid"]);
	$myproduct = $_REQUEST["product"];
	$mydljb = $_REQUEST["dljb"];
	$mysjdl = $_REQUEST["sjdl"];
	
	$sql = "select * from tgs_agent where id=$editid  limit 1";
	$smsres = mysql_query($sql);
	$smsarr = mysql_fetch_array($smsres);
	$myname  = $smsarr['name'];
	$myagentid  = $smsarr['agentid'];
	$myweixin  = $smsarr['weixin'];
	$myaddtime  = $smsarr['addtime'];
	$myjietime  = $smsarr['jietime'];
	$myquyu  = $smsarr['quyu'];
	$myqq  = $smsarr['qq'];
	$myphone  = $smsarr['phone'];
	$myidcard  = $smsarr['idcard'];

	if ($editid == "") {
		echo "<script>alert('ID参数有误');location.href='?'</script>";
		exit();
	}

	if ($editid == "") {
		echo "<script>alert('代理商编号不能为空');location.href='?act=edit&id=" . $editid . "'</script>";
		exit();
	}

	$sql = "update tgs_agent set dengji='$sqdj',sqdengji='' where id='$editid' limit 1";
	mysql_query($sql);
		//////开始调用审核通过短信
	///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_shtg'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
////短信发送完成后，提示审核结果。

	echo "<script> layer.open({
    content: '升级成功！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href='dengjish.php';
    }
  });</script>";
	exit();
}

if ($act == "del_sqdengji") {
	$editid = $_REQUEST["editid"];
	$sqdj = $_REQUEST["sqdj"];
	$agentid = trim($_REQUEST["agentid"]);
	$myproduct = $_REQUEST["product"];
	$mydljb = $_REQUEST["dljb"];
	$mysjdl = $_REQUEST["sjdl"];
	
	$sql = "select * from tgs_agent where id=$editid  limit 1";
	$smsres = mysql_query($sql);
	$smsarr = mysql_fetch_array($smsres);
	$myname  = $smsarr['name'];
	$myagentid  = $smsarr['agentid'];
	$myweixin  = $smsarr['weixin'];
	$myaddtime  = $smsarr['addtime'];
	$myjietime  = $smsarr['jietime'];
	$myquyu  = $smsarr['quyu'];
	$myqq  = $smsarr['qq'];
	$myphone  = $smsarr['phone'];
	$myidcard  = $smsarr['idcard'];
	
	if ($editid == "") {
		echo "<script>alert('ID参数有误');location.href='?'</script>";
		exit();
	}

	if ($editid == "") {
		echo "<script>alert('代理商编号不能为空');location.href='?act=edit&id=" . $editid . "'</script>";
		exit();
	}

	$sql = "update tgs_agent set sqdengji='' where id='$editid' limit 1";
	mysql_query($sql);
		//////开始调用审核通过短信
	///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_qxsh'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
////短信发送完成后，提示审核结果。
	 echo "<script> layer.open({
    content: '升级请求被取消！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href='dengjish.php';
    }
  });</script>";
	exit();
}
?>
<?php 
if ($act == "delagent") {
	
	$chk = $_REQUEST["chk"];

	if (0 < count($chk)) {
		$countchk = count($chk);

		for ($i = 0; $i <= $countchk; $i++) {
			mysql_query("delete from tgs_agent where id='$chk[$i]' limit 1");
		}

	 echo "<script> layer.open({
    content: '删除成功！'
    ,btn: ['确定']
    ,yes: function(index){
     location.href=history.back();
    }
  });</script>";	
	}
}
?>
</body>
</html>
