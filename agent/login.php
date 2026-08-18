<?php
//error_reporting(0);
session_start();
require("../data/head.php");
?>
<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>经销商平台--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Microsoft YaHei', sans-serif;
        }

        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2ecc71;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --border-radius: 8px;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        body {
            background: linear-gradient(135deg, #3498db, #8e44ad);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-x: hidden;
            position: relative;
        }

        /* 背景装饰 */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 15s infinite ease-in-out;
            z-index: 0;
        }

        .bubble:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .bubble:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 70%;
            left: 10%;
            animation-delay: 2s;
        }

        .bubble:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 30%;
            right: 10%;
            animation-delay: 4s;
        }

        .bubble:nth-child(4) {
            width: 100px;
            height: 100px;
            bottom: 10%;
            right: 5%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(10px); }
            50% { transform: translateY(-10px) translateX(20px); }
            75% { transform: translateY(10px) translateX(-10px); }
        }

        /* 登录卡片 */
        .login-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .login-header {
            background: var(--primary);
            color: white;
            text-align: center;
            padding: 30px 20px;
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            border: 15px solid transparent;
            border-top-color: var(--primary);
        }

        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .login-logo img {
            max-width: 70%;
            max-height: 70%;
        }

        .login-title {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .login-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .login-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 18px;
        }

        .form-control {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
            transition: all 0.3s;
            background-color: #f9f9f9;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
            background-color: white;
        }

        .captcha-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .captcha-container .form-group {
            flex: 1;
            margin-bottom: 0;
        }

        .captcha-img {
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            height: 50px;
            cursor: pointer;
            background: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .captcha-img img {
            height: 100%;
            width: auto;
        }

        .login-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 14px;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        .login-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.4);
        }

        .login-footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: var(--gray);
            border-top: 1px solid #eee;
            background: #f9f9f9;
        }

        .waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            z-index: 1;
        }

        /* 响应式调整 */
        @media (max-width: 480px) {
            .login-body {
                padding: 20px;
            }
            
            .captcha-container {
                flex-direction: column;
            }
            
            .login-header {
                padding: 20px;
            }
            
            .login-logo {
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>
<body>
    <!-- 背景装饰 -->
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">
                <img src="images/ui-logo/logo.png" alt="平台Logo">
            </div>
            <h1 class="login-title">经销商登录平台</h1>
            <p class="login-subtitle"><?php echo $cf['site_name']; ?></p>
        </div>
        
        <form name="Login" action="?act=adminlogin" method="post" class="login-body">
            <div class="form-group">
                <i class="fas fa-mobile-alt"></i>
                <input type="text" name="Username" class="form-control" placeholder="手机号" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="Password" class="form-control" placeholder="登录密码" required>
            </div>
            
            <?php if($cf['yzm_status']==1): ?>
            <div class="captcha-container">
                <div class="form-group">
                    <i class="fas fa-shield-alt"></i>
                    <input type="text" name="yzm" class="form-control" placeholder="验证码" required>
                </div>
                <div class="captcha-img">
                    <img src="../data/code.php" alt="验证码" title="点击刷新" onclick="this.src='../data/code.php?d='+Math.random();">
                </div>
            </div>
            <?php endif; ?>
            
            <button type="submit" class="login-btn">登 录</button>
        </form>
        
        <div class="login-footer">
            <p>© <?php echo date('Y'); ?> <?php echo $cf['site_name']; ?> 经销商平台</p>
        </div>
    </div>

    <canvas id="waves" class="waves"></canvas>
    <script src="layer/layer.js"></script>
    <script>
        // 波浪效果
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('waves');
            const ctx = canvas.getContext('2d');
            
            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = 60;
                drawWaves();
            }
            
            function drawWaves() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                ctx.fillStyle = 'rgba(255, 255, 255, 0.15)';
                ctx.beginPath();
                
                const time = Date.now() / 2000;
                
                for(let x = 0; x < canvas.width; x++) {
                    const y = Math.sin(x * 0.01 + time) * 10 + 
                              Math.sin(x * 0.02 + time * 1.5) * 5 + 35;
                    if(x === 0) {
                        ctx.moveTo(x, y);
                    } else {
                        ctx.lineTo(x, y);
                    }
                }
                
                ctx.lineTo(canvas.width, canvas.height);
                ctx.lineTo(0, canvas.height);
                ctx.closePath();
                ctx.fill();
                
                requestAnimationFrame(drawWaves);
            }
            
            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
        });
    </script>
    
    <?php
    $act = $_REQUEST["act"];
    if ($act == "adminlogin") {
        $username = trim($_POST["Username"]);
        $password = md5(trim($_POST["Password"]));
        $yzm = trim($_POST["yzm"]);
        $sql = "select * from tgs_agent where phone='".$username."' and password='".$password."'";
        $res = mysql_query($sql);
        $ewsaas = mysql_fetch_array($res);
        $result = mysql_query($sql);
        $arr = mysql_fetch_array($result);
        $hmd = $arr["hmd"];
        $shzt = $arr["shzt"];
        $jietime = $arr["jietime"];
        $zero1 = date("y-m-d h:i:s");   
        $zero2 = $jietime;  
        
        if(!$ewsaas[0]) {
            echo "<script>layer.open({content: '您的帐号或密码错误！',skin: 'msg',time: 2});</script>";         
            exit;
        }
        
        if($cf['yzm_status'] == 1 && $yzm != $_SESSION["authnum_session"]) {
            echo "<script>layer.open({content: '验证码错误！',skin: 'msg',time: 2});</script>";
            exit();
        }
        
        if($shzt == 2) {
            echo "<script>layer.open({content: '对不起，代理还在审核中！',skin: 'msg',time: 2});</script>";
            exit();
        }
        
        if($hmd == 1) {
            echo "<script>layer.open({content: '对不起，你已被加入黑名单，无法登录，请联系管理员或上级代理！',skin: 'msg',time: 2});</script>";
            exit();
        }
        
        if(strtotime($zero2) < strtotime($zero1)) {
            echo "<script>layer.open({content: '对不起，代理授权已过期，请联系管理员或上级代理！',skin: 'msg',time: 2});</script>";
            exit();
        } else {
            $_SESSION["agentname"] = $username;
            mysql_query("update tgs_admin set logins=logins+1 where username='$username' limit 1");          
            echo "<script>location.href='index.php';</script>"; 
            exit;
        }
    } 

    // 退出后台
    if ($act == "logout") {
        $_SESSION["agentname"] = "";
        echo "<script>location.href='login.php';</script>"; 
    } 
    ?>
</body>
</html>