<?php
error_reporting(0);
require("session.php");
require("../data/head.php");
require('../data/reader.php');

$huiyuan=$_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";

// 数据库查询代码保持不变
$result=mysql_query($sql);
$arr=mysql_fetch_array($result);

$acid      = $arr["id"];
$aname      = $arr["name"];
$aweixin      = $arr["weixin"];
$aagentid      = $arr["agentid"];
$aqudao      = $arr["qudao"];
$adengji      = $arr["dengji"];

?>

<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>代理商中心--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'PingFang SC', 'Microsoft YaHei', sans-serif;
        }
        
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --border-radius: 12px;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding-bottom: 30px;
        }
        
        .header {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }
        
        .header-title {
            flex: 1;
            text-align: center;
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }
        
        .back-button {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .user-info {
            text-align: center;
            padding: 25px 20px;
            background: white;
            margin: 20px 20px 0;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .user-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--accent));
        }
        
        .user-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .user-id {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }
        
        .badge-container {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 15px;
        }
        
        .badge {
            background: linear-gradient(to right, #4cc9f0, #4895ef);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            margin: 20px;
            overflow: hidden;
        }
        
        .section-title {
            display: flex;
            align-items: center;
            padding: 18px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: var(--primary);
            font-weight: 600;
        }
        
        .section-title i {
            margin-right: 12px;
            font-size: 1.2rem;
        }
        
        .section-content {
            padding: 20px;
        }
        
        .qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px 0 20px;
        }
        
        .qr-code {
            width: 220px;
            height: 220px;
            padding: 15px;
            background: white;
            border: 1px solid #eaeaea;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .instruction {
            text-align: center;
            color: #6c757d;
            font-size: 0.95rem;
            max-width: 300px;
            margin: 0 auto;
            line-height: 1.7;
        }
        
        .url-container {
            background: #f8f9ff;
            border-radius: 10px;
            padding: 16px;
            margin-top: 15px;
            border: 1px solid #e6e9ff;
            position: relative;
        }
        
        .promo-url {
            color: var(--primary);
            font-weight: 500;
            word-break: break-all;
            padding-right: 40px;
        }
        
        .copy-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .copy-btn:hover {
            background: var(--secondary);
        }
        
        .tip-box {
            background: #e8f4fe;
            border-radius: 8px;
            padding: 14px;
            margin-top: 20px;
            border-left: 4px solid var(--accent);
            font-size: 0.95rem;
            color: #4a5568;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #f0f4ff, #e6eeff);
            border-radius: 12px;
            padding: 18px 15px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin: 8px 0;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 480px) {
            .qr-code {
                width: 200px;
                height: 200px;
            }
            
            .section {
                margin: 15px 15px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <button class="back-button" onclick="history.go(-1);">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div class="header-title">代理商中心</div>
    </div>
    
    <div class="user-info">
        <div class="user-name"><?php echo $aname; ?></div>
        <div class="user-id">ID: <?php echo $acid; ?></div>
        <div class="badge-container">
            <div class="badge">
                <i class="fas fa-user-tag"></i> <?php echo $adengji; ?>级代理
            </div>
            <div class="badge">
                <i class="fas fa-qrcode"></i> <?php echo $aweixin; ?>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">
            <i class="fas fa-qrcode"></i> 专属推广二维码
        </div>
        <div class="section-content">
            <div class="qr-container">
                <div class="qr-code">
                    <img src="url_qrcode.php?url=<?php echo $cf['site_url']; ?>/wapreg.php?yqm=<?php echo $aweixin; ?>" alt="专属推广二维码">
                </div>
                <div class="instruction">
                    长按二维码可保存图片，将此二维码分享给朋友，通过扫码注册的代理将自动成为您的下级代理
                </div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">
            <i class="fas fa-link"></i> 专属推广链接
        </div>
        <div class="section-content">
            <div class="url-container">
                <div class="promo-url" id="promoUrl">
                    <?php echo $cf['site_url']; ?>/wapreg.php?yqm=<?php echo $aweixin; ?>
                </div>
                <button class="copy-btn" onclick="copyToClipboard()">
                    <i class="fas fa-copy"></i> 复制
                </button>
            </div>
            <div class="tip-box">
                <i class="fas fa-info-circle"></i> 将此链接分享给朋友，通过此链接注册的代理将自动成为您的下级代理
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">
            <i class="fas fa-chart-line"></i> 推广数据统计
        </div>
        <div class="section-content">
            <div class="stats-container">
                <div class="stat-card">
                    <i class="fas fa-users" style="font-size: 1.8rem; color: #4895ef;"></i>
                    <div class="stat-value">28</div>
                    <div class="stat-label">下级代理数量</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-check" style="font-size: 1.8rem; color: #4895ef;"></i>
                    <div class="stat-value">12</div>
                    <div class="stat-label">本月新增代理</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <?php echo $cf['site_name']; ?> &copy; <?php echo date('Y'); ?> 版权所有
    </div>
    
    <script>
        function copyToClipboard() {
            const url = document.getElementById('promoUrl').innerText;
            navigator.clipboard.writeText(url).then(() => {
                const btn = document.querySelector('.copy-btn');
                btn.innerHTML = '<i class="fas fa-check"></i> 已复制';
                btn.style.background = '#4ade80';
                
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-copy"></i> 复制';
                    btn.style.background = '';
                }, 2000);
            });
        }
    </script>
</body>
</html>