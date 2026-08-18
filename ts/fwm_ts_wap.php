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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
    <title><?php echo $cf['site_name']; ?></title>
    
    <!-- 引入Font Awesome图标 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'PingFang SC', 'Microsoft YaHei', sans-serif;
        }
        
        :root {
            --primary: #1a73e8;
            --primary-light: #4a9eff;
            --secondary: #34a853;
            --accent: #fbbc05;
            --dark: #202124;
            --light: #f8f9fa;
            --gray: #5f6368;
            --border: #e0e0e0;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --section-spacing: 20px;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding-bottom: 60px;
        }
        
        .ajaxbox {
            max-width: 100%;
            overflow-x: hidden;
        }
        
        /* 顶部区域 */
        .top-bar {
            background: linear-gradient(135deg, var(--primary), #0d47a1);
            color: white;
            padding: 15px;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .top-bar h1 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .top-bar p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* 轮播图样式 */
        .banner {
            padding: 15px;
        }
        
        .carousel {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            max-width: 500px;
            margin: 0 auto;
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
            height: 250px;
            object-fit: cover;
            display: block;
        }
        
        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
            cursor: pointer;
            opacity: 0.7;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .carousel-control:hover {
            opacity: 1;
            background: white;
        }
        
        .carousel-prev {
            left: 10px;
        }
        
        .carousel-next {
            right: 10px;
        }
        
        .carousel-indicators {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 8px;
            z-index: 10;
        }
        
        .carousel-indicator {
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .carousel-indicator.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* 主内容区域 */
        .content-area {
            padding: 0 15px;
        }
        
        .section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: var(--section-spacing);
            box-shadow: var(--card-shadow);
        }
        
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }
        
        .section-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: white;
            font-size: 18px;
        }
        
        .section-title {
            font-size: 18px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 15px;
        }
        
        .info-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            border-left: 3px solid var(--primary);
        }
        
        .info-label {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 16px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .description {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            line-height: 1.7;
            font-size: 15px;
        }
        
        /* 时间轴样式 */
        .timeline {
            position: relative;
            padding: 10px 0 10px 20px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 2px;
            background: var(--primary-light);
            border-radius: 2px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 25px;
            margin-bottom: 20px;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-icon {
            position: absolute;
            left: -10px;
            top: 0;
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }
        
        .timeline-title {
            font-weight: bold;
            font-size: 16px;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .timeline-desc {
            color: var(--gray);
            margin-bottom: 5px;
            line-height: 1.5;
            font-size: 14px;
        }
        
        .timeline-time {
            color: var(--gray);
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* 代理商信息 */
        .agent-section {
            background: #e3f2fd;
            border-radius: 12px;
            padding: 15px;
        }
        
        .agent-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        
        .agent-card {
            background: white;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        /* 按钮样式 */
        .action-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--secondary), #2d8c4a);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            margin-top: 15px;
            box-shadow: 0 4px 8px rgba(52, 168, 83, 0.3);
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            background: linear-gradient(135deg, #2d8c4a, var(--secondary));
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(52, 168, 83, 0.4);
        }
        
        .action-btn i {
            margin-right: 8px;
        }
        
        /* 弹窗样式 */
        #photoPopup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            text-align: center;
            width: 85%;
            max-width: 400px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        #photoPopup img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        #popupText {
            font-size: 16px;
            color: var(--dark);
            margin-bottom: 15px;
            font-weight: 500;
        }
        
        #closeButton {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            width: auto;
        }
        
        #closeButton:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
        }
        
        /* 页脚样式 */
        .footer {
            background: var(--dark);
            color: #aaa;
            padding: 20px 15px;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }
        
        .footer a {
            color: #4a9eff;
            text-decoration: none;
        }
        
        .tech-support {
            margin-top: 8px;
            color: #ccc;
        }
        
        /* 响应式调整 */
        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .agent-info {
                grid-template-columns: 1fr;
            }
            
            .carousel-item img {
                height: 200px;
            }
        }
    </style>
    
    <script type="text/javascript" src="js/jquery-1.7.1.min.js"></script>
    <script src="layer/layer.js"></script>
</head>
<body>
    <div class="ajaxbox">
        <?php
        $bianhao = trim($_POST["bianhao"]);    
        $yzm = trim($_POST["yzm"]);
        // 如果没有输入防伪码    
        if($bianhao == ""){        
            echo "<script language='javascript'>layer.msg('查询条件不能为空！',{icon:0,time: 3000,shift: -1}, function(){location.href='../wap.php';});</script>";
            exit();
        }
          
        if($cf['yzm_status'] == 1 && $yzm != $_SESSION['authnum_session']) {
            echo "<script language='javascript'>layer.msg('验证码错误！',{icon:0,time: 3000,shift: -1}, function(){location.href='../wap.php';});</script>";    
            exit();
        }   
        
        $addtime = $GLOBALS['tgs']['cur_time'];
        $addip = $GLOBALS['tgs']['cur_ip'];

        $sql = "SELECT * FROM tgs_code WHERE bianhao='$bianhao' LIMIT 1";
        $res = mysql_query($sql);
        $arr = mysql_fetch_array($res);
        
        if ($arr) {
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
            $about = $agent_arr['about'];
            $dizhi = $agent_arr['dizhi'];
            
            // 确定查询结果类型
            if ($hits == 0) {
                $results = "4";
                $msg1 = str_replace("{{product}}", $pro_name, unstrreplace($cf['notice_1']));
            } else {
                $results = "5";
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
            $results = "6";     
            $msg1 = str_replace("{{bianhao}}", $bianhao, unstrreplace($cf['notice_3']));
        }
        ?>
        
        <!-- 顶部信息栏 -->
        <div class="top-bar">
            <h1><?php echo $cf['site_name']; ?></h1>
            <p>产品溯源查询系统</p>
        </div>
        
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
        
        <!-- 主内容区域 -->
        <div class="content-area">
            <?php if(isset($hits) && ($hits >= $cf['fwm_max_so'] || (isset($qiyong) && $qiyong == "no"))): ?>
                <div class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h2 class="section-title">查询结果</h2>
                    </div>
                    <div class="info-item" style="background: #ffebee; border-left-color: #f44336;">
                        <div class="info-label">溯源码状态</div>
                        <div class="info-value"><?php echo $cf['notice_3']; ?></div>
                    </div>
                </div>
            <?php else: ?>
                <!-- 产品基本信息 -->
                <div class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <h2 class="section-title">产品溯源信息</h2>
                    </div>
                    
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
                    <div class="description">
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
                
                <!-- 流程追溯记录 -->
                <?php if($cf['lc_view'] == "yes" && isset($txm)): ?>
                <div class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h2 class="section-title">流程追溯记录</h2>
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
                <div class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h2 class="section-title">产品溯源详情</h2>
                    </div>
                    
                    <div class="description">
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
                <div class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <h2 class="section-title">溯源商信息</h2>
                    </div>
                    
                    <div class="agent-section">
                        <div class="agent-info">
                            <div class="agent-card">
                                <div class="info-label">溯源商名称</div>
                                <div class="info-value"><?php echo $dlname; ?></div>
                            </div>
                            <div class="agent-card">
                                <div class="info-label">溯源商编号</div>
                                <div class="info-value"><?php echo $agentid; ?></div>
                            </div>
                            <div class="agent-card">
                                <div class="info-label">联系电话</div>
                                <div class="info-value"><?php echo $phone; ?></div>
                            </div>
                            <div class="agent-card">
                                <div class="info-label">地址</div>
                                <div class="info-value"><?php echo $dizhi; ?></div>
                            </div>
                        </div>
                        
                        <?php if($about): ?>
                        <div class="description" style="margin-top: 15px;">
                            <div class="info-label">简介</div>
                            <div><?php echo $about; ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- 举报反馈按钮 -->
            <button class="action-btn" onclick="showPhotoPopup()">
                <i class="fas fa-flag"></i> 举报反馈
            </button>
        </div>
        
        <!-- 弹窗 -->
        <div id="photoPopup">
            <img src="images/er.jpg" alt="举报二维码">
            <p id="popupText">长按识别二维码，提交举报反馈信息</p>
            <button id="closeButton" onclick="hidePhotoPopup()">关闭</button>
        </div>
        
        <!-- 页脚 -->
        <div class="footer">
            <p>技术支持：锡林浩特市梦创网络科技开发所</p>
            <p class="tech-support">© <?php echo date('Y'); ?> 产品溯源查询系统 | 让每一件产品都有迹可循</p>
        </div>
    </div>

    <script>
        // 轮播图功能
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
        
        // 弹窗功能
        function showPhotoPopup() {
            document.getElementById('photoPopup').style.display = 'block';
        }

        function hidePhotoPopup() {
            document.getElementById('photoPopup').style.display = 'none';
        }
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