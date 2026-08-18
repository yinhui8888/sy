<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="lcgl";
$act = $_GET["act"];
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc'] ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords'] ?>">
   
    <title><?php echo $cf['site_name'] ?></title>
	
	 <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes'] ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/style-responsive.css" rel="stylesheet" />
	
	 <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="<?php echo $cf['manage_themes'] ?>/js/html5shiv.js"></script>
      <script src="<?php echo $cf['manage_themes'] ?>/js/respond.min.js"></script>
    <![endif]-->
<style>
			
			ul li{list-style: none;}
			.track-rcol{width: 95%; border: 0px solid #eee;}
			.track-list{margin: 20px; padding-left: 5px; position: relative;}
			.track-list li{position: relative; padding: 20px 0 15px 40px; line-height:1.5; border-left: 1px solid #d9d9d9; color: #999;}
			.track-list li.first{color: red; padding-top: 0px; border-left-color: #fff;border-left: 1px solid #d9d9d9; }
			.track-list li .node-icon{position: absolute; left: -6px; top: 20px; width: 11px; height: 11px; background: url(images/order-icons.png)  -21px -72px no-repeat;}
			.track-list li.first .node-icon{background-position:0 -72px;top: 0px;}
			.track-list li .title{margin-right: 20px; font-size:16px;  position: relative; display: inline-block; vertical-align: middle;}
			.track-list li .time{margin-right: 20px; position: relative; top: 4px; display: inline-block; vertical-align: middle;}
			.track-list li .txt{max-width: 600px; position: relative; top: 4px; display: inline-block; vertical-align: middle;}
			.track-list li.first .time{margin-right: 20px; }
			.track-list li.first .txt{max-width: 600px; }
		</style>

</head>

  <body style="background: #ffffff">
 <?php 

if($act == "view"){ 
 $txm  = $_GET['txm'];
 $i=0;
	?>

  <div class="track-rcol">
			<div class="track-list">
				<ul>
					
					<?php $ew80 = mysql_query("SELECT * FROM  tgs_lc where txm='".$txm."' order by czdate desc ");
     while($row = mysql_fetch_array($ew80))
     {
	$i++;	
    $lcid  = $row['lcid'];
 $zrr  =  $row['zrr'];
 $czy  =  $row['czy'];
 $czdate  =  $row['czdate'];
 $lcsm  =  $row['lcsm'];
 $zt  =  $row['zt'];
 ?>
 
					<li <?php if($i==1){echo "class='first'";}?>>
						<i class="node-icon"></i>
						<!--如果该条记录设置了隐藏，在页面中提示-->
						<?php if($zt=="no"){echo "<span class='badge badge-sm label-danger'>隐</span>";}?><span class="title">
						<?php 
						$sql = "select * from tgs_lcfl where id=".$lcid." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $lc_name = $arr['lcname'];
 echo $lc_name;
						?>
						</span>
						
						
						<br>
						<span class="txt"><?php echo $lcsm; ?></span>
						<br>
						<span class="time"><?php echo $czdate;?>&nbsp; &nbsp;负责人:<?php echo $zrr;?> </span>
						
					</li>
					<?php 
	
	 }
?>
				</ul>
			</div>
		</div> 
 
  
 
  
	<?php 
	
	 }
?>
	
       
  

  
 
  </body>
</html>
