<?php
error_reporting(0);
session_start();
header('Content-type: text/html; charset=utf-8');
require(dirname(__FILE__)."/../data/head.php");

// 获取查询参数
$bianhao = trim($_POST["bianhao"]);	
$yzm = trim($_POST["yzm"]);

// 验证查询条件
if($bianhao == ""){			
    echo "<script language='javascript'>layer.msg('查询条件不能为空！',{icon:0,time: 3000,shift: -1}, function(){location.href='../index.php';});</script>";
    exit();
}	  

// 验证码验证
if($cf['yzm_status'] == 1 && $yzm != $_SESSION['authnum_session']) {
    echo "<script language='javascript'>layer.msg('验证码错误！',{icon:0,time: 3000,shift: -1}, function(){location.href='../index.php';});</script>";	
    exit();
}

// 获取当前时间信息
$addtime = $GLOBALS['tgs']['cur_time'];
$addip = $GLOBALS['tgs']['cur_ip'];

// 查询溯源码信息
$sql = "SELECT * FROM tgs_code WHERE bianhao='$bianhao' LIMIT 1";
$res = mysql_query($sql);
$arr = mysql_fetch_array($res);

if($arr) {
    $fwm = $arr["bianhao"];
    $txm = $arr["txm"];
    $riqi = $arr["riqi"];
    $product = $arr["product"];
    $zd1 = $arr["zd1"];
    $suyuan = $arr["suyuan"];
    $qiyong = $arr["qiyong"];
    $query_time = $arr["query_time"] ?: date('Y-m-d H:i:s');
    $hits = $arr['hits'];
    
    // 查询产品信息
    $cp = mysql_query("SELECT * FROM tgs_pro WHERE id='$product' LIMIT 1");
    $pro_arr = mysql_fetch_array($cp);
    $pro_name = $pro_arr['pro_name'];
    $cppic = $pro_arr['cppic'];
    $cppic2 = $pro_arr['cppic2'];
    $cppic3 = $pro_arr['cppic3'];
    $cppic4 = $pro_arr['cppic4'];
    $cpms = $pro_arr['cpms'];
    
    // 查询代理商信息
    $dls = mysql_query("SELECT * FROM tgs_agent WHERE id='$zd1' LIMIT 1");
    $agent_arr = mysql_fetch_array($dls);
    $agentid = $agent_arr['agentid'];
    $phone = $agent_arr['phone'];
    $weixin = $agent_arr['weixin'];
    $qq = $agent_arr['qq'];
    $dlname = $agent_arr['name'];
    $tel = $agent_arr['tel'];
    $dizhi = $agent_arr['dizhi'];
    $about = $agent_arr['about'];
    
    // 确定查询结果类型
    if ($hits == 0) {
        $results = "1";
        $msg1 = str_replace("{{product}}", $pro_name, unstrreplace($cf['notice_1']));
    } else {
        $results = "2";
        $msg1 = str_replace("{{product}}", $pro_name, unstrreplace($cf['notice_2']));
    }
    
    // 替换消息中的变量
    $msg1 = str_replace("{{bianhao}}", $bianhao, $msg1);
    $msg1 = str_replace("{{riqi}}", $riqi, $msg1);
    $msg1 = str_replace("{{txm}}", $txm, $msg1);
    $msg1 = str_replace("{{zd1}}", $dlname, $msg1);
    $msg1 = str_replace("{{hits}}", $hits+1, $msg1);
    $msg1 = str_replace("{{addtime}}", $addtime, $msg1);
    $msg1 = str_replace("{{query_time}}", $query_time, $msg1);
    $msg1 = str_replace("{{addip}}", $addip, $msg1);
    
    // 更新查询次数
    mysql_query("UPDATE tgs_code SET hits=hits+1, query_time='".$query_time."' WHERE bianhao='".$bianhao."' LIMIT 1");
} else {
    // 溯源码不存在的情况
    $results = "3";	 
    $msg1 = str_replace("{{bianhao}}", $bianhao, unstrreplace($cf['notice_3']));
}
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
    <title><?php echo $cf['site_name']; ?> - 溯源查询结果</title>
    
    <!-- 引入Font Awesome图标 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 所有CSS样式保持不变，与之前相同 */
        :root {
            --primary: #1a73e8;
            --primary-light: #4a9eff;
            --primary-dark: #0d47a1;
            --secondary: #34a853;
            --accent: #fbbc05;
            --dark: #202124;
            --light: #f8f9fa;
            --gray: #5f6368;
            --border: #dadce0;
            --shadow: 0 4px 12px rgba(0,0,0,0.1);
            --card-shadow: 0 6px 16px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Microsoft YaHei', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* 顶部导航样式 */
        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo {
            height: 50px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }
        
        .brand h1 {
            font-size: 22px;
            font-weight: 600;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 6px;
            transition: var(--transition);
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
        }
        
        .login-btn {
            background: white;
            color: var(--primary);
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        
        /* 轮播图样式 */
        .banner {
            padding: 40px 0 20px;
        }
        
        .carousel {
            max-width: 900px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            position: relative;
        }
        
        .carousel-inner {
            position: relative;
            width: 100%;
            overflow: hidden;
        }
        
        .carousel-item {
            display: none;
            width: 100%;
        }
        
        .carousel-item.active {
            display: block;
        }
        
        .carousel-item img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 24px;
            cursor: pointer;
            opacity: 0.7;
            transition: var(--transition);
            z-index: 10;
        }
        
        .carousel-control:hover {
            opacity: 1;
            background: white;
        }
        
        .carousel-prev {
            left: 20px;
        }
        
        .carousel-next {
            right: 20px;
        }
        
        .carousel-indicators {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 10;
        }
        
        .carousel-indicator {
            width: 12px;
            height: 12px;
            background: rgba(255,255,255,0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .carousel-indicator.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* 查询结果区域 */
        .results-container {
            padding: 40px 0;
        }
        
        .result-card {
            background: white;
            border-radius: 16px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .result-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }
        
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 24px;
        }
        
        .card-title {
            font-size: 24px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            border-left: 4px solid var(--primary);
        }
        
        .info-label {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 18px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .product-desc {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-top: 25px;
            line-height: 1.8;
        }
        
        /* 时间轴样式 */
        .timeline {
            position: relative;
            padding: 30px 0 20px 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 3px;
            background: var(--primary-light);
            border-radius: 3px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: 30px;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-icon {
            position: absolute;
            left: -12px;
            top: 0;
            width: 24px;
            height: 24px;
            background: var(--primary);
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 2px var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        
        .timeline-title {
            font-weight: bold;
            font-size: 18px;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .timeline-desc {
            color: var(--gray);
            margin-bottom: 8px;
            line-height: 1.6;
        }
        
        .timeline-time {
            color: var(--gray);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* 代理商信息 */
        .agent-section {
            background: #e3f2fd;
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
        }
        
        .agent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .agent-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
        }
        
        .agent-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .agent-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 20px;
        }
        
        .agent-name {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .info-row {
            display: flex;
            margin-bottom: 15px;
        }
        
        .row-label {
            width: 100px;
            font-weight: 500;
            color: var(--gray);
        }
        
        .row-value {
            flex: 1;
            color: var(--dark);
            font-weight: 500;
        }
        
        /* 法律声明 */
        .legal-section {
            background: white;
            border-radius: 16px;
            padding: 35px;
            margin-top: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .legal-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .legal-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #5c6bc0, #3949ab);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 24px;
        }
        
        .legal-title {
            font-size: 22px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .legal-content {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            line-height: 1.8;
        }
        
        /* 页脚样式 */
        .footer {
            background: var(--dark);
            color: #aaa;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
            border-radius: 12px 12px 0 0;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .footer p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .tech-support {
            color: #fff;
            font-weight: 500;
            margin-top: 10px;
        }
        
        /* 响应式设计 */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .carousel-item img {
                height: 250px;
            }
            
            .info-grid, .agent-grid {
                grid-template-columns: 1fr;
            }
            
            .result-card {
                padding: 25px;
            }
            
            .timeline {
                padding-left: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .nav-links {
                flex-direction: column;
                width: 100%;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .card-icon {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- 顶部导航 -->
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <!--<img  alt="溯源系统" class="logo">-->
                    <div class="brand">
                        <h1><?php echo $cf['site_name']; ?></h1>
                    </div>
                </div>
                
                <div class="nav-links">
                    
                    <a href="/" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i> 返回重查
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 主内容区 -->
    <div class="container">
        <!-- 轮播图区域 -->
        <?php if(isset($cppic2) && $cppic2 != ""): ?>
        <div class="banner">
            <div class="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="<?php echo $cppic2; ?>" alt="产品图片">
                    </div>
                    <?php if($cppic3 != ""): ?>
                    <div class="carousel-item">
                        <img src="<?php echo $cppic3; ?>" alt="产品图片">
                    </div>
                    <?php endif; ?>
                    <?php if($cppic4 != ""): ?>
                    <div class="carousel-item">
                        <img src="<?php echo $cppic4; ?>" alt="产品图片">
                    </div>
                    <?php endif; ?>
                </div>
                
                <a class="carousel-control carousel-prev">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <a class="carousel-control carousel-next">
                    <i class="fas fa-chevron-right"></i>
                </a>
                
                <div class="carousel-indicators">
                    <div class="carousel-indicator active"></div>
                    <?php if($cppic3 != ""): ?>
                    <div class="carousel-indicator"></div>
                    <?php endif; ?>
                    <?php if($cppic4 != ""): ?>
                    <div class="carousel-indicator"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- 查询结果区域 -->
        <div class="results-container">
            <!-- 如果查询次数超过限制 -->
            <?php if(isset($hits) && ($hits >= $cf['fwm_max_so'] || (isset($qiyong) && $qiyong == "no"))):?>
                <div class="result-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h2 class="card-title">查询结果</h2>
                    </div>
                    <div class="result-content">
                        <div class="info-item" style="background: #ffebee; border-left-color: #f44336;">
                            <div class="info-label">溯源码状态</div>
                            <div class="info-value"><?php echo $cf['notice_3']; ?></div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- 产品基本信息 -->
                <div class="result-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <h2 class="card-title">产品溯源信息</h2>
                    </div>
                    
                    <div class="result-content">
                        <?php if($cf['fwm_view'] == "yes"): ?>   
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">产品名称</div>
                                <div class="info-value"><?php echo isset($pro_name) ? $pro_name : '未知产品'; ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">溯源码</div>
                                <div class="info-value"><?php echo $bianhao; ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">首次查询</div>
                                <div class="info-value"><?php echo isset($query_time) ? $query_time : '未知'; ?></div>
                            </div>
                             <div class="info-item">
                                <div class="info-label">溯源归属</div>
                                <div class="info-value"><?php echo isset($dlname) ? $dlname : '未知'; ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">查询次数</div>
                                <div class="info-value"><?php echo isset($hits) ? ($hits+1) : '1'; ?> 次</div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($cf['cp_view'] == "yes" && isset($cpms)): ?>
                        <div class="product-desc">
                            <?php 
                            $cpms = isset($cpms) ? $cpms : '';
                            $cpms = str_replace("{{bianhao}}", $bianhao, $cpms); 
                            $cpms = str_replace("{{product}}", isset($pro_name) ? $pro_name : '', $cpms); 
                            $cpms = str_replace("{{txm}}", isset($txm) ? $txm : '', $cpms); 
                            $cpms = str_replace("{{zd1}}", isset($dlname) ? $dlname : '', $cpms); 
                            $cpms = str_replace("{{riqi}}", isset($riqi) ? $riqi : '', $cpms); 
                            $cpms = str_replace("{{hits}}", isset($hits) ? $hits : '0', $cpms); 
                            $cpms = str_replace("{{query_time}}", isset($query_time) ? $query_time : '', $cpms); 
                            $cpms = str_replace("{{addip}}", $addip, $cpms); 
                            echo $cpms;
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 流程追溯记录 -->
                <?php if($cf['lc_view'] == "yes" && isset($txm)): ?>
                <div class="result-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h2 class="card-title">流程追溯记录</h2>
                    </div>
                    
                    <div class="timeline">
                        <?php 
                        if(isset($txm)) {
                            $ew80 = mysql_query("SELECT * FROM tgs_lc WHERE txm='".$txm."' AND zt='yes' ORDER BY czdate DESC");
                            $i = 0;
                            while($row = mysql_fetch_array($ew80)) {
                                $i++;
                                $lcid = $row['lcid'];
                                $zrr = $row['zrr'];
                                $czy = $row['czy'];
                                $czdate = $row['czdate'];
                                $lcsm = $row['lcsm'];
                                
                                $sql = "SELECT * FROM tgs_lcfl WHERE id=".$lcid." LIMIT 1";
                                $res = mysql_query($sql);
                                $arr = mysql_fetch_array($res);
                                $lc_name = $arr['lcname'];
                        ?>
                        <div class="timeline-item">
                            <div class="timeline-icon"><?php echo $i; ?></div>
                            <div class="timeline-title"><?php echo $lc_name; ?></div>
                            <div class="timeline-desc"><?php echo $lcsm; ?></div>
                            <div class="timeline-time">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo $czdate; ?> &nbsp;&nbsp;
                                <i class="fas fa-user"></i>
                                负责人: <?php echo $zrr; ?>
                            </div>
                        </div>
                        <?php 
                            }
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- 溯源信息 -->
                <?php if(isset($suyuan) && $suyuan != ""): ?>
                <div class="result-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h2 class="card-title">产品溯源详情</h2>
                    </div>
                    
                    <div class="result-content">
                        <?php 
                        $res = mysql_query("SELECT * FROM tgs_suyuan WHERE sid='$suyuan' LIMIT 1");
                        if($res && mysql_num_rows($res) > 0) {
                            $arr = mysql_fetch_array($res); 
                            $v_suyuan = $arr['suyuan'];
                            $v_suyuan = str_replace("{{bianhao}}", $bianhao, $v_suyuan); 
                            $v_suyuan = str_replace("{{product}}", isset($pro_name) ? $pro_name : '', $v_suyuan); 
                            $v_suyuan = str_replace("{{txm}}", isset($txm) ? $txm : '', $v_suyuan); 
                            $v_suyuan = str_replace("{{zd1}}", isset($dlname) ? $dlname : '', $v_suyuan); 
                            $v_suyuan = str_replace("{{riqi}}", isset($riqi) ? $riqi : '', $v_suyuan); 
                            $v_suyuan = str_replace("{{hits}}", isset($hits) ? $hits : '0', $v_suyuan); 
                            $v_suyuan = str_replace("{{query_time}}", isset($query_time) ? $query_time : '', $v_suyuan); 
                            $v_suyuan = str_replace("{{addip}}", $addip, $v_suyuan); 
                            echo $v_suyuan;
                        } else {
                            echo "<p>暂无溯源详细信息</p>";
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- 代理商信息 -->
                <?php if($cf['agent_view'] == "yes" && isset($dlname)): ?>
                <div class="result-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <h2 class="card-title">溯源商信息</h2>
                    </div>
                    
                    <div class="agent-section">
                        <div class="agent-grid">
                            <div class="agent-card">
                                <div class="agent-header">
                                    <div class="agent-icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="agent-name"><?php echo $dlname; ?></div>
                                </div>
                                
                                <div class="agent-info">
                                    <div class="info-row">
                                        <div class="row-label">溯源商编号</div>
                                        <div class="row-value"><?php echo $agentid; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">联系方式</div>
                                        <div class="row-value"><?php echo $phone; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">微信号</div>
                                        <div class="row-value"><?php echo $weixin; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">地址</div>
                                        <div class="row-value"><?php echo $dizhi; ?></div>
                                    </div>
                                </div>
                                
                                <div class="agent-about">
                                    <div class="info-row">
                                        <div class="row-label">简介</div>
                                        <div class="row-value"><?php echo $about; ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="agent-card">
                                <div class="agent-header">
                                    <div class="agent-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="agent-name">产品认证信息</div>
                                </div>
                                
                                <div class="agent-info">
                                    <div class="info-row">
                                        <div class="row-label">产品名称</div>
                                        <div class="row-value"><?php echo isset($pro_name) ? $pro_name : '未知产品'; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">溯源码</div>
                                        <div class="row-value"><?php echo $bianhao; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">生产日期</div>
                                        <div class="row-value"><?php echo isset($riqi) ? $riqi : '未知'; ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="row-label">查询时间</div>
                                        <div class="row-value"><?php echo $addtime; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- 法律声明 -->
            <div class="legal-section">
                <div class="legal-header">
                    <div class="legal-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h2 class="legal-title">法律免责声明</h2>
                </div>
                
                <div class="legal-content">
                    <p>欢迎访问我们的溯源查询系统。在使用本系统之前，请仔细阅读以下免责声明。通过访问和使用本系统，即表示您已同意遵守以下规定。</p>
                    <p>本系统提供的所有产品溯源信息均由相关企业提供，我们不对信息的准确性、完整性或及时性作出任何明示或暗示的保证。用户应自行判断信息的真实性，并承担因使用本系统信息而产生的所有风险。</p>
                    <p>在任何情况下，我们均不对因使用或无法使用本系统所导致的任何直接、间接、偶然、特殊或后果性损害承担任何责任，即使已被告知发生此类损害的可能性。</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 页脚 -->
    <div class="footer">
        <div class="footer-content">
            <p>版权所有：<?php echo $cf['com_name']; ?></p>
            <p class="tech-support">技术支持：锡林浩特市梦创网络科技开发所</p>
            <p>© <?php echo date('Y'); ?> 产品溯源查询系统 | 让每一件产品都有迹可循</p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // 简单的轮播图功能
        document.addEventListener('DOMContentLoaded', function() {
            // 轮播图功能
            const carouselItems = document.querySelectorAll('.carousel-item');
            const indicators = document.querySelectorAll('.carousel-indicator');
            let currentIndex = 0;
            
            function showSlide(index) {
                // 隐藏所有幻灯片
                carouselItems.forEach(item => item.classList.remove('active'));
                indicators.forEach(indicator => indicator.classList.remove('active'));
                
                // 显示当前幻灯片
                carouselItems[index].classList.add('active');
                indicators[index].classList.add('active');
                currentIndex = index;
            }
            
            // 下一张
            document.querySelector('.carousel-next').addEventListener('click', function() {
                let nextIndex = currentIndex + 1;
                if (nextIndex >= carouselItems.length) nextIndex = 0;
                showSlide(nextIndex);
            });
            
            // 上一张
            document.querySelector('.carousel-prev').addEventListener('click', function() {
                let prevIndex = currentIndex - 1;
                if (prevIndex < 0) prevIndex = carouselItems.length - 1;
                showSlide(prevIndex);
            });
            
            // 指示器点击
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', function() {
                    showSlide(index);
                });
            });
            
            // 自动轮播
            let carouselInterval = setInterval(() => {
                let nextIndex = currentIndex + 1;
                if (nextIndex >= carouselItems.length) nextIndex = 0;
                showSlide(nextIndex);
            }, 5000);
            
            // 鼠标悬停时暂停轮播
            const carousel = document.querySelector('.carousel');
            carousel.addEventListener('mouseenter', function() {
                clearInterval(carouselInterval);
            });
            
            carousel.addEventListener('mouseleave', function() {
                carouselInterval = setInterval(() => {
                    let nextIndex = currentIndex + 1;
                    if (nextIndex >= carouselItems.length) nextIndex = 0;
                    showSlide(nextIndex);
                }, 5000);
            });
        });
    </script>
</body>
</html>
<?php 
// 记录查询历史
if(isset($results)) {
    $sql = "INSERT INTO tgs_history SET keyword='".$bianhao."', results='".$results."', addtime='".date('Y-m-d H:i:s')."', addip='".$GLOBALS['tgs']['cur_ip']."'";
    mysql_query($sql);
}
exit;
?>