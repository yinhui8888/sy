<?php
error_reporting(0);
session_start();
header('Content-type: text/html; charset=utf-8');
require(dirname(__FILE__)."/../data/head.php");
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
    
      <style>
        /* 样式可以根据需要进行调整 */
        
        
        #photoPopup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 30px; /* 调整弹窗内边距 */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            text-align: center;
            width: 80%; /* 调整弹窗宽度 */
            height: 80%; /* 调整弹窗高度 */
            max-width: 600px; /* 设置最大宽度 */
            max-height: 600px; /* 设置最大高度 */
        }

        #photoPopup img {
            max-width: 100%;
            max-height: 80%; /* 调整照片高度 */
            height: auto;
            margin-bottom: 10px;
        }

        #photoPopup p {
            font-size: 18px;
            color: #333; /* 设置文字颜色 */
            margin-top: 10px; /* 设置文字上边距 */
            text-align: center; /* 文字居中 */
        }

        /* 关闭按钮样式 */
        #closeButton {
            background-color: #4CAF50; /* 设置背景颜色 */
            color: white; /* 设置文字颜色 */
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-top: 10px;
            margin-left: auto; /* 将按钮移到右侧 */
            display: block; /* 使按钮单独占一行 */
            border-radius: 5px; /* 设置边框半径 */
        }
        
         .container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 5px 0;
            width: 100%;
            border-color:#D3D3D3;
        }

        /* 修改 section 的样式 */
        .container section {
            margin: 0; /* 清除默认的 margin */
            padding: 10px; /* 添加 padding */
            box-sizing: border-box; /* 防止 padding 影响元素宽度 */
            border: 2px solid#D3D3D3;
            background-color: rgba(89, 195, 249, 0.5); /* 半透明背景 */
            color: #333; /* 修改文字颜色 */
        }

        .bar1, .bar2, .bar3 {
            height: 36px;
            color: white;
            border-color:#D3D3D3;
            background-color:#D3D3D3;
        }

        .bar2 {
            padding: 0 30px 0 10px;
            line-height: 36px;
        }

        .triangle {
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-top: 18px solid#D3D3D3;
            border-bottom: 18px solid#D3D3D3;
            margin-right: 15px;
        }

        .skew-bar {
            width: 8px;
            height: 18px;
            margin-right: 5px;
            transform: skewX(40deg);
            background-color:#D3D3D3;
            
            
        }
        
        .agent {
     border: 2px solid #4CAF50;
    border-radius: 8px;
    padding: 10px; /* Adjusted padding to set the spacing between text and border to 10px */

    width: 95%;
    max-width: 400px;
    background-color: #f4f4f4;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }
  
  

    </style>
	
	 <link media="all" type="text/css" href="css/wap.css" rel="stylesheet" />
	 <script type="text/javascript" src="js/jquery-1.7.1.min.js"></script>
<script type="text/javascript" src="js/jquery.event.drag-1.5.min.js"></script>
<script type="text/javascript" src="js/jquery.touchSlider.js"></script>
<script src="layer/layer.js"></script>
<script type="text/javascript">
$(document).ready(function(){

	$(".main_visual").hover(function(){
		$("#btn_prev,#btn_next").fadeIn()
	},function(){
		$("#btn_prev,#btn_next").fadeOut()
	});
	
	$dragBln = false;
	
	$(".main_image").touchSlider({
		flexible : true,
		speed : 200,
		btn_prev : $("#btn_prev"),
		btn_next : $("#btn_next"),
		paging : $(".flicking_con a"),
		counter : function (e){
			$(".flicking_con a").removeClass("on").eq(e.current-1).addClass("on");
		}
	});
	
	$(".main_image").bind("mousedown", function() {
		$dragBln = false;
	});
	
	$(".main_image").bind("dragstart", function() {
		$dragBln = true;
	});
	
	$(".main_image a").click(function(){
		if($dragBln) {
			return false;
		}
	});
	
	timer = setInterval(function(){
		$("#btn_next").click();
	}, 5000);
	
	$(".main_visual").hover(function(){
		clearInterval(timer);
	},function(){
		timer = setInterval(function(){
			$("#btn_next").click();
		},5000);
	});
	
	$(".main_image").bind("touchstart",function(){
		clearInterval(timer);
	}).bind("touchend", function(){
		timer = setInterval(function(){
			$("#btn_next").click();
		}, 5000);
	});
	
});
</script> 
	</head>
	
	<body>
	
<div class="ajaxbox">
<?php

     $bianhao = trim($_GET["bianhao"]);	
	
	//如果没有输入防伪码	
	if($bianhao == ""){		
	
	echo "<script language='javascript'>layer.msg('查询条件不能为空！',{icon:0,time: 3000,shift: -1}, function(){location.href='../wap.php';});</script>";
	exit();
	  }

	 $addtime = $GLOBALS['tgs']['cur_time'];
     $addip = $GLOBALS['tgs']['cur_ip'];

	$sql="select * from tgs_code where bianhao='$bianhao' limit 1";
	$res=mysql_query($sql);
	   
		   $arr = mysql_fetch_array($res);
		   $fwm     =  $arr["bianhao"];
		   $txm     =  $arr["txm"];
		   $riqi        =  $arr["riqi"];
		   $product     =  $arr["product"];
		   $zd1         =  $arr["zd1"];
		   $suyuan      =  $arr["suyuan"];
		   $qiyong      =  $arr["qiyong"];
		   $query_time  = $arr["query_time"];
		   $hits        = $arr['hits'];	
		   if($query_time==""){
			 $query_time=date('Y-m-d H:i:s');
		   }
	   
 $cp = mysql_query("select * from tgs_pro where id='$product' limit 1");
 $arr = mysql_fetch_array($cp);
 $pro_name  = $arr['pro_name'];
 $cppic  = $arr['cppic'];
 $cppic2  = $arr['cppic2'];
 $cppic3  = $arr['cppic3'];
 $cppic4  = $arr['cppic4'];
 $cpms  = $arr['cpms'];
 
 $dls = mysql_query("select * from tgs_agent where id='$zd1' limit 1");
 $arr = mysql_fetch_array($dls);
 $agentid  = $arr['agentid'];
 $phone  = $arr['phone'];
 $weixin  = $arr['weixin'];
 $qq  = $arr['qq'];
 $dlname  = $arr['name'];
 $tel  = $arr['tel'];
 $about  = $arr['about'];
 $dizhi  = $arr['dizhi'];
	 	 
           
		   if ($hits == 0){
		   
		    $results     = "7";
		   $msg1        = str_replace("{{product}}",$pro_name,unstrreplace($cf['notice_1']));
		   
		   }

		   if($hits>0){		
			   $results = "8";
			   $msg1        = str_replace("{{product}}",$pro_name,unstrreplace($cf['notice_2']));
			
		   }
		    
	       $msg1        = str_replace("{{bianhao}}",$bianhao,$msg1);
		   $msg1        = str_replace("{{riqi}}",$riqi,$msg1);
		   $msg1        = str_replace("{{txm}}",$txm,$msg1);
		   $msg1        = str_replace("{{zd1}}",$dlname,$msg1);
		   $msg1        = str_replace("{{hits}}",$hits+1,$msg1);
		   $msg1        = str_replace("{{addtime}}",$addtime,$msg1);
		   $msg1        = str_replace("{{query_time}}",$query_time,$msg1);
	       $msg1        = str_replace("{{addip}}",$addip,$msg1);		      
		  mysql_query("update tgs_code set hits=hits+1,query_time='".$query_time."' where bianhao='".$bianhao."' limit 1");		  
		  
		  ////如果查询的防伪码不存在
		   if($fwm=="")
	       {
		 $results = "9";	 
		 $msg1   = str_replace("{{bianhao}}",$bianhao,unstrreplace($cf['notice_3']));
		 
	      }
		  
	   ?>
		
	  <!--如果产品轮翻图片不为空执行图片轮翻 否则不显示 -->  
	   <div class="banner">
	<?php if($cppic2 !="" ){ ?>
<div class="main_visual">
	<div class="flicking_con">
		<a href="#">1</a>
		<a href="#">2</a>
		<a href="#">3</a>
	</div>
	<div class="main_image">
		<ul>
			<li><img src="<?php echo $cppic2; ?>" class="img"></li>
			<li><img src="<?php echo $cppic3; ?>" class="img"></li>
			<li><img src="<?php echo $cppic4; ?>" class="img"></li>
		</ul>
		<a href="javascript:;" id="btn_prev"></a>
		<a href="javascript:;" id="btn_next"></a>
	</div>
</div>  
	</div>
	<?php } ?>
	
 <!--开始展示 -->  	
     <div class="fwm_box">
	 
	   
	   <?php if($hits>=$cf['fwm_max_so'] or $qiyong =="no"){ 
		$cf['notice_3']        = str_replace("{{bianhao}}",$bianhao,$cf['notice_3']);
	   echo $cf['notice_3'];
        exit;} ?>
	   
	  
      
	 <!--如果防伪码参数设置中，显示防伪码信息且防伪码状态为开启 -->
	   <?php if($cf['fwm_view']=="yes" ){ ?>	   
	   <?php echo $msg1; ?>    
	   <?php }  ?>
	   
	   
	   <!--如果防伪码参数设置中显示产品详细描述信息  -->
	   <div style="margin-top:20px;margin-bottom:20px;">
	  <?php if($cf['cp_view']=="yes"){ ?>
	   <?php
	   
        $cpms        = str_replace("{{bianhao}}",$bianhao,$cpms);	 
        $cpms        = str_replace("{{product}}",$pro_name,$cpms);	
		$cpms        = str_replace("{{txm}}",$txm,$cpms);	
		$cpms        = str_replace("{{zd1}}",$dlname,$cpms);	 
        $cpms        = str_replace("{{riqi}}",$riqi,$cpms);	
		$cpms        = str_replace("{{hits}}",$hits,$cpms);	 
        $cpms        = str_replace("{{query_time}}",$query_time,$cpms);	
		$cpms        = str_replace("{{addip}}",$addip,$cpms);	
		
      echo $cpms;
	   ?>
	   <?php }  ?>
	  </div>
	  

<!--展示流程记录信息  -->
	   <div style="margin-bottom:20px;">
	    <?php if($cf['lc_view']=="yes"){ ?>
	  <!--流程展示标题框样式  -->
     <div style="text-align: center; margin-top: 20px;">
  <hr style="width: 40%; display: inline-block; margin-right: 10px;">
  <span style="color: #4CAF50; font-size: 20px; font-weight: bold;">流程溯源记录</span>
  <hr style="width: 40%; display: inline-block; margin-left: 10px;">
</div>


<p>
    <br/>
</p>
 <!--标题框样式 end  -->
 
	  <div class="track-rcol">
			<div class="track-list">
				<ul>
					
					<?php $ew80 = mysql_query("SELECT * FROM  tgs_lc where txm='".$txm."' and zt='yes' order by czdate desc ");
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
						<span class="lcname">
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
	 
	  </div>
		<?php }?>	   
 <!--end -->  

	  
	   <!--如果溯源信息存在  -->
	   <div style="margin-bottom:20px;">
	  <?php if($suyuan!=""){ ?>
	  <?php	   
 $res = mysql_query("select * from tgs_suyuan where sid='$suyuan' limit 1");
 $arr = mysql_fetch_array($res);		
 $v_suyuan  = $arr['suyuan'];
 		$v_suyuan        = str_replace("{{bianhao}}",$bianhao,$v_suyuan);	 
        $v_suyuan        = str_replace("{{product}}",$pro_name,$v_suyuan);	
		$v_suyuan        = str_replace("{{txm}}",$txm,$v_suyuan);	
		$v_suyuan        = str_replace("{{zd1}}",$dlname,$v_suyuan);	 
        $v_suyuan        = str_replace("{{riqi}}",$riqi,$v_suyuan);	
		$v_suyuan        = str_replace("{{hits}}",$hits,$v_suyuan);	 
        $v_suyuan        = str_replace("{{query_time}}",$query_time,$v_suyuan);	
		$v_suyuan        = str_replace("{{addip}}",$addip,$v_suyuan);	
 echo $v_suyuan;
	   ?>
	   <?php }  ?>
	  </div>
	  
	  
	  
	  
	  
	  	<!--如果显示关联的代理商信息  -->
	   <div style="margin-bottom:20px;">
	  <?php if($cf['agent_view']=="yes" ){ ?>
	 <!--标题框样式  -->
    <!--流程展示标题框样式  -->
     <div style="text-align: center; margin-top: 20px;">
  <hr style="width: 40%; display: inline-block; margin-right: 10px;">
  <span style="color: #4CAF50; font-size: 20px; font-weight: bold;">溯源商详情</span>
  <hr style="width: 40%; display: inline-block; margin-left: 10px;">
</div>


 <div class="agent">
	      
	   所属溯源商：<?php echo $dlname; ?><br>
	   溯源商编号：<?php echo $agentid; ?><br>
	   手机号：<?php echo $phone; ?><br>
	   微信号：<?php echo $weixin; ?><br>
	   <!--QQ号：<?php echo $qq; ?><br>-->
	   <!--联系电话：<?php echo $tel; ?><br>-->
	   溯源商地址：<?php echo $dizhi; ?><br>
	   <?php echo $about; ?>
	   </div>
	   <?php }  ?>
	  </div>
<p>
    <br/>
</p>
 <!--标题框样式 end  -->
	 
	  
	   

	 <!--<a href="../wap.php" ><div class="goto">返回重查</div></a>-->
	 <div class="goto" style="border:0; width:100%; height:45px; text-align:center;color:#fff; line-height:45px;background:#00cc33; border-radius:10px; cursor:pointer;font-size:20px;font-family:"微软雅黑"; margin-top:20px;margin-bottom:20px;" id="myDiv" onclick="showPhotoPopup()">举报反馈</div>
     </div>	
     
     
  <div id="photoPopup">
    <img src="images/er.jpg" alt="Photo">
    <p id="popupText">长按识别，提交举报反馈信息</p >
    <button onclick="hidePhotoPopup()" id="closeButton">关闭</button>
</div>

<script>
    function showPhotoPopup() {
        // 显示弹窗
        document.getElementById('photoPopup').style.display = 'block';
    }

    function hidePhotoPopup() {
        // 隐藏弹窗
        document.getElementById('photoPopup').style.display = 'none';
    }
</script>

	
     </div>	
	
 <!--end -->  	
	 
	<div class="cl footer">技术支持：锡林浩特市梦创网络科技开发所  <a href = "mz.html">查看免责声明</a></div>
	
  
</BODY>
</HTML>
 <?php 
		  $sql = "insert into tgs_history  set  keyword='".$bianhao."' ,results='".$results."' ,addtime='".date('Y-m-d H:i:s')."' ,addip='".$GLOBALS['tgs']['cur_ip']."' ";
		mysql_query($sql);
        exit;
?>	   
	  

