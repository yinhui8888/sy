<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("session.php");

?>
<!DOCTYPE html>
<html>
<head>
		<meta http-equiv="Content-Type" content="text/html"; charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0 user-scalable=no">
        <meta name="format-detection" content="telephone=no">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<script src="layer/layer.js"></script>
<title>我的查询代理</title>

<div class="page_topbar ">
        <a href="index.php"><i class="fa fa-angle-left"></i></a>
        <div style="text-align:center; padding-top:10px">我的代理商查询</div>
    </div>
	<div class="t-line"></div>
    
<div id="containers">
    <div class="address_main">
	  <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="agentlist.php?" >
     		
      
		 <div class="line"><span >代理编号</span>  <input  type="text"  name="agentid"  class="input2" ></div>
      
		<div class="line">  <span >代理手机号</span><input  type="text"  name="phone"  class="input2"  ></div>
		
       <div class="line"><span >代理姓名</span>  <input  type="text"  name="name"  class="input2" ></div>
	    <div class="line"><span>身份证号</span>  <input  type="text"  name="idcard"  class="input2" ></div>
		 <div class="line"><span >代理微信号</span>  <input  type="text"  name="weixin"  class="input2" ></div>
    <div class="line"><span ></span><p style="color:green;font-size:12px;">以上条件可任意查询也可组合查询。</p></div>
    </div>

  
	 <div class="line"> <button class="address_sub1" type="submit" name="Submit" id="tj" >确认搜索</button></div>
   </div>
</form>
   
   
</body>

</html>