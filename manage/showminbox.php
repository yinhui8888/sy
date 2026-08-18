<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$act = $_GET["act"];
?>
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
<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#cpms', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
        });
});
		</script>
<script>
			KindEditor.ready(function(K) {
				var editor = K.editor({
				uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
                allowFileManager : true
				});
				K('#uppic').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic').val(url);
								editor.hideDialog();
							}
						});
					});
				});
							
			});
		</script>
</head>

  <body>
 <div style="padding:10px;">
 
  <?php    $sqlx = "select * from  tgs_box  where  box='".$act."'  and  zxclass='min'  limit 1";
 $restxm = mysql_query($sqlx);
 $arrtxm = mysql_fetch_array($restxm); 
 $xx_txm = $arrtxm['txm'];

 ?>
 <?php  
				
				  $txmss = explode(";",$xx_txm); ///将小箱内的条形码转成数组
				  $counttxm = count($txmss);
				   for($c=0;$c<$counttxm;$c++){
				  ?>
				  
				  <span onclick="s_box<?php echo $txmss[$c];?>()" class="ew80_ontext" style="font-size:12px;"><?php echo $txmss[$c]; ?></span>
				   <span style="color:#848484;font-size:10px;">&nbsp;&nbsp;||&nbsp;&nbsp;</span>
			 
				  <script>
				  
				  function s_box<?php echo $txmss[$c];?>(){
layer.open({
  type: 2,
  title: '预览物流码<?php echo $txmss[$c];?>对应产品查询结果',
  skin: 'layui-layer-rim', //加上边框
  area: ['90%', '90%'], //宽高
  content: "../ts/test.php?txm=<?php echo $txmss[$c];?>"
});  
				  }
</script>
				 <?php }?>  
				 
 </div>     
  <!-- js placed at the end of the document so the pages load faster -->
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.js"></script>
   
  </body>
</html>
