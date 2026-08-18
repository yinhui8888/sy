<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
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
	  <link href="<?php echo $cf['manage_themes']; ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
   
	<!--在线排版JS -->
	 <script src="paiban.js"></script>
	<!--弹窗JS -->
	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery-1.9.1.min.js"></script>
<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>



</head>

  <body style="margin:0;">

  <?php 
////获取编辑证书
if($act == "pb_zs"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_zsmb where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $mbname  = $arr['mbname'];
 $zsbg  = $arr['zsbg'];

?>
 
  

	
	 <!--在线编辑区 start -->
    
			
			<img src="<?php echo $zsbg ?>"></img>
			
			<?php
$sql="select * from  tgs_zszdcs  where mbid='".$id."'  order by id asc";
$result=mysql_query($sql);
$i=10;
while( $row=mysql_fetch_array($result) )
{
//print_r($row[2]);
?>  

<DIV  onmouseup=upDrag('<?php echo $row['id'];?>') onmousedown=initDrag(event) 
style="z-index: <?php echo $i;?>; position:absolute;left: <?php echo $row['xzd']; ?>px; top: <?php echo $row['yzd'];?>px;">
 <DIV class='yc' id="<?php echo $row['id'];?>" align="center">
<div id="<?php echo $row['id']; ?>a" class="content" align="left" onmouseout="return out('<?php echo $row['id'];?>a')" onmouseover="return over('<?php echo $row['id'];?>a')"><span style="font-size:<?php echo $row['zdsize'];?>px; font-family:<?php echo $row['zdfont'];?>;color:<?php echo $row['zdcolor'];?>;"><?php echo $row['zdname'];?></span></div>
<div class="cs" align="center"> <a href="edit_zszd.php?act=<?php if($row['zdlx']=="bl"){?>bl<?php }else{?>text<?php }?>&id=<?php echo $row['id']; ?>&cid=<?php echo $id;?>" target="_parent" class="text" ><i class="icon-pencil"></i>修改</a> &nbsp;&nbsp;<a href="?act=del&id=<?php echo $row['id']; ?>&cid=<?php echo $id;?>" class="del" target="_top"><i class="icon-remove"></i>删除</a></div>
 </DIV>
</DIV>

<?php  
$i++;
}

?>


	
<?php
$sql1="select max(zzhou) from tgs_zszdcs";   //求出层的最大值
$result1=mysql_query($sql1);
$row1=mysql_fetch_row($result1);

?>

<input type="hidden" name="count" value="<?=$row1['id']+1?>" id="count"/>

			
			
		
			
			
			
			
<!--在线编辑区 end -->	
	<?php 
	 }
?>
	
 

 <?php 
 
////删除//////////////////////////////////////

if ($act=='del'){
	$id = $_GET['id'];
	$cid = $_GET['cid'];
	///检测操作权限(只有操作员或管理员有该权限）
	 if ($glqx>=2){
	 echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系！。',{icon:2,time: -1,shift: -1});</script>";
exit;
} 
mysql_query("delete from tgs_zszdcs  where id=".$id." limit 1");
echo "<script language='javascript'>layer.msg('该元素已被删除！',{icon:1,time: 1000,shift: -1}, function(){location.href='pb_zs.php?act=pb_zs&id=$cid';});</script>";
}

 ?>
 
 
  </body>
</html>
