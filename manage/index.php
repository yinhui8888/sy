<?php
error_reporting(0);
session_start();
require('../data/head.php');
?>
<?php 
$act = $_REQUEST["act"]; 

?>
<!DOCTYPE html>
<html lang="zh_cn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
    

    <title><?php echo $cf['site_name']; ?></title>

    <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes'] ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/style-responsive.css" rel="stylesheet" />

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
    <script src="<?php echo $cf['manage_themes']?>/js/html5shiv.js"></script>
    <script src="<?php echo $cf['manage_themes']?>/js/respond.min.js"></script>
    <![endif]-->
	<script src="<?php echo $cf['manage_themes'] ?>/layer/jquery-1.9.1.min.js"></script>
<script src="<?php echo $cf['manage_themes'] ?>/layer/layer.js"></script>
    <style>
        /* 自定义样式优化 */
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 35px 30px;
            position: relative;
            z-index: 1;
            transform: translateY(0);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        
        .logo-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo-header i {
            font-size: 60px;
            color: #2575fc;
            background: rgba(37, 117, 252, 0.1);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            border: 3px solid #e6f0ff;
        }
        
        .logo-header h2 {
            color: #2c3e50;
            font-weight: 600;
            font-size: 22px;
            margin-top: 10px;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .form-group i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #7e8c9a;
            font-size: 18px;
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            padding-left: 45px;
            border: 2px solid #e1e5eb;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 0 3px rgba(37, 117, 252, 0.2);
        }
        
        .captcha-group {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .captcha-input {
            flex: 1;
        }
        
        .captcha-img {
            height: 50px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid #e1e5eb;
            transition: all 0.3s;
        }
        
        .captcha-img:hover {
            border-color: #2575fc;
        }
        
        .btn-login {
            background: linear-gradient(to right, #2575fc, #6a11cb);
            border: none;
            height: 50px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s;
            text-transform: uppercase;
        }
        
        .btn-login:hover {
            background: linear-gradient(to right, #1c6de8, #5a0bc0);
            transform: translateY(-2px);
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #fff;
            font-size: 16px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        
        .footer h2 {
            font-weight: 400;
            margin: 0;
            font-size: 16px;
        }
        
        .copyright {
            margin-top: 15px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
        }
        
        /* 添加动画效果 */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .login-card {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* 响应式调整 */
        @media (max-width: 576px) {
            .login-container {
                padding: 15px;
            }
            
            .login-card {
                padding: 25px 20px;
            }
            
            .captcha-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body class="body-login">
<?php
if ($act == "adminlogin")
{
  $username = trim($_POST["Username"]);
  $password = trim($_POST["Password"]);
  $yzm = trim($_POST["yzm"]);
  
   $sql="select * from tgs_admin where username='".$username."' and password='".md5($password)."'";
   $res=mysql_query($sql);
   $ewsaas=mysql_fetch_array($res);
   $glqx=$ewsaas[glqx];
   if(!$ewsaas[0])
	{
	     echo "<script language='javascript'>layer.msg('您输入的帐号或密码有误！',{icon:2,time: 2000,shift: -1}, function(){location.href='index.php';});</script>";
	     exit();
    }
	if($yzm != $_SESSION["authnum_session"]){
	    
		  echo "<script language='javascript'>layer.msg('验证码错误！',{icon:2,time: 2000,shift: -1}, function(){location.href='index.php';});</script>";
	     exit();
	
	}
		 $_SESSION["Adminname"] = $username;
		 $_SESSION["glqx"] = $glqx;
		 mysql_query( "update tgs_admin set logins=logins+1 where username='$username' limit 1");
		 echo "<script>location.href='main.php';</script>"; 
	
} 

//退出后台操作

if ($act == "logout" )
{
$_SESSION["Adminname"] = array(); //清除SESSION用户名
$_SESSION["glqx"]= array(); //清除SESSION管理权限
session_destroy();//注销SESSION
echo "<script>location.href='index.php';</script>"; 
} 
?>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-header">
                <i class="fa fa-lock"></i>
                <h2><?php echo $cf['site_name']; ?> 后台管理系统</h2>
            </div>
            
            <form name="Login" action="?act=adminlogin" method="post">
                <div class="form-group">
                    <i class="fa fa-user"></i>
                    <input type="text" class="form-control" name="Username" placeholder="管理员帐号" required>
                </div>
                
                <div class="form-group">
                    <i class="fa fa-key"></i>
                    <input type="password" class="form-control" name="Password" placeholder="管理员密码" required>
                </div>
                
                <div class="captcha-group">
                    <div class="form-group captcha-input">
                        <i class="fa fa-shield"></i>
                        <input type="text" class="form-control" name="yzm" placeholder="验证码" required>
                    </div>
                    <img src="../data/code.php" class="captcha-img" alt="验证码" title="点击刷新" onclick="this.src='/data/code.php?d='+Math.random();">
                </div>
                
                <input type="submit" name="Submit" value="登录系统" class="btn btn-login btn-block">
            </form>
        </div>
        
        <div class="footer">
            <h2>安全登录 · 专业管理</h2>
            <div class="copyright">版权所有：<?php echo $cf['com_name']?></div>
        </div>
    </div>

    <script>
        // 添加简单的输入框交互效果
        $(document).ready(function() {
            $('.form-control').focus(function() {
                $(this).parent().find('i').css('color', '#2575fc');
            }).blur(function() {
                $(this).parent().find('i').css('color', '#7e8c9a');
            });
            
            // 表单提交动画
            $('form').submit(function(e) {
                $('.btn-login').html('<i class="fa fa-spinner fa-spin"></i> 登录中...').prop('disabled', true);
            });
        });
    </script>
</body>
</html>