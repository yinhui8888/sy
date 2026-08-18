<?php
error_reporting(0);
require("session.php");
require("../data/head.php");
require('../data/reader.php');

$huiyuan=$_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";

$result=mysql_query($sql);
$arr=mysql_fetch_array($result);

$acid      = $arr["id"];
$aname      = $arr["name"];
$aweixin      = $arr["weixin"];
$aphone      = $arr["phone"];
$aagentid      = $arr["agentid"];
$adengji      = $arr["dengji"];

$ewsaas=mysql_query("select * from tgs_dljb where id=$adengji limit 1");
$arr2=mysql_fetch_array($ewsaas);
$mydljb=$arr2['dljb'];
?>
<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>代理商中心--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans SC', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            padding-bottom: 30px;
        }
        
        .header {
            background: linear-gradient(135deg, #3498db, #1a5276);
            color: white;
            padding: 15px 20px;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 0 0 20px 20px;
            z-index: 10;
        }
        
        .header-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,160L48,149.3C96,139,192,117,288,128C384,139,480,181,576,181.3C672,181,768,139,864,128C960,117,1056,139,1152,149.3C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
            opacity: 0.8;
            border-radius: 0 0 20px 20px;
        }
        
        .toolbar {
            position: relative;
            display: flex;
            align-items: center;
            padding: 10px 0;
        }
        
        .bar-button {
            background: rgba(255,255,255,0.2);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .bar-button:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .header-title {
            flex: 1;
            text-align: center;
            padding: 0 15px;
        }
        
        .title {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .user-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin: 25px 20px;
            padding: 30px;
            text-align: center;
            position: relative;
            z-index: 5;
            overflow: hidden;
        }
        
        .user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #3498db, #1a5276);
        }
        
        .user-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #1a5276);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .user-name {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .user-id {
            color: #7f8c8d;
            font-size: 15px;
            background: #f8f9fa;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin: 25px 20px;
        }
        
        .info-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 25px;
            position: relative;
            transition: all 0.3s;
            border-left: 4px solid #3498db;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3498db, #1a5276);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .card-content {
            padding-left: 65px;
        }
        
        .card-label {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .card-value {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .card-action {
            display: inline-block;
            background: #f0f7ff;
            color: #3498db;
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .card-action:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
        }
        
        .certificate-card {
            background: linear-gradient(135deg, #ffd700, #ffa500);
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(255, 165, 0, 0.3);
            margin: 25px 20px;
            padding: 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: #5e4200;
        }
        
        .certificate-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.2)" d="M0,128L48,117.3C96,107,192,85,288,80C384,75,480,85,576,101.3C672,117,768,139,864,138.7C960,139,1056,117,1152,101.3C1248,85,1344,75,1392,69.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center;
        }
        
        .certificate-icon {
            font-size: 50px;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
            color: #5e4200;
        }
        
        .certificate-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }
        
        .certificate-text {
            font-size: 16px;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }
        
        .certificate-btn {
            display: inline-block;
            background: #5e4200;
            color: #ffd700;
            padding: 12px 35px;
            border-radius: 30px;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 600;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(94, 66, 0, 0.3);
        }
        
        .certificate-btn:hover {
            background: #3d2a00;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(94, 66, 0, 0.4);
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .user-card {
                margin: 15px;
                padding: 20px;
            }
            
            .user-avatar {
                width: 80px;
                height: 80px;
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-background"></div>
        <div class="toolbar">
            <button class="bar-button back-button" onclick="history.go(-1);">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">
                <div class="title">代理商授权信息</div>
            </div>
        </div>
    </div>
    
    <div class="user-card">
        <div class="user-avatar">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="user-name"><?php echo $aname; ?></div>
        <div class="user-id">ID: <?php echo $aagentid; ?></div>
    </div>
    
    <div class="info-grid">
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <div class="card-title">授权编号</div>
            </div>
            <div class="card-content">
                <div class="card-value"><?php echo $aagentid; ?></div>
                <div class="card-label">您的唯一授权标识</div>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="card-title">手机号码</div>
            </div>
            <div class="card-content">
                <div class="card-value"><?php echo $aphone; ?></div>
                <div class="card-label">账户绑定的手机号</div>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fab fa-weixin"></i>
                </div>
                <div class="card-title">微信号</div>
            </div>
            <div class="card-content">
                <div class="card-value"><?php echo $aweixin; ?></div>
                <div class="card-label">官方客服联系微信号</div>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-user-tag"></i>
                </div>
                <div class="card-title">代理级别</div>
            </div>
            <div class="card-content">
                <div class="card-value"><?php echo $mydljb; ?></div>
                <div class="card-label">您的当前代理等级</div>
            </div>
        </div>
    </div>
    
    <div class="certificate-card">
        <div class="certificate-icon">
            <i class="fas fa-award"></i>
        </div>
        <div class="certificate-title">我的代理证书</div>
        <div class="certificate-text">查看您的官方授权证书，证明您的代理商身份</div>
        <a href="<?php echo "zs.php?zsbh=".$aagentid; ?>" class="certificate-btn">
            查看证书 <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <script>
        // 添加简单的动画效果
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.info-card, .user-card, .certificate-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = "1";
                    card.style.transform = "translateY(0)";
                }, index * 150);
            });
        });
    </script>
</body>
</html>