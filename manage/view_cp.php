<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");
?>
<?php 
$sidmenu="cpgl";
$submenu="editcp";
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
<style type="text/css">
<!--
img{
	width: 100%;
}
-->
</style>	

</head>

  <body style="background: #ffffff">
 
   
 
  <?php 

if($act == "view_pro"){ 
 $id  = $_GET['id'];
 $sql = "select * from tgs_pro where id=".$id." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $pro_name  = $arr['pro_name'];
 $cpms  = $arr['cpms'];
 $cppic  = $arr['cppic'];
?>
 
   <!--page start -->
   
	<div  >
         <section >
           
           <div style="padding:5px;">
		   <?php echo $cpms; ?>   
        </div>
                             
     </section>
	
	</div>
	<!--page end -->
	<?php 
	 }
?>
	
   </section>
   </section>
   </section>          
  

  
 
  </body>
</html>
