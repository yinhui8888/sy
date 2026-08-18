<?php
error_reporting(0);
require("session.php");
require("../data/head.php");

// 无限树形获取所有下级代理（功能不变）
function get_str($id = 0) { 
    global $str; 
    $sql = "select * from tgs_agent where sjdl= $id";  
    $result = mysql_query($sql);
    if($result && mysql_affected_rows()){   
        while ($row = mysql_fetch_array($result)) { 
            $str .= "" . $row['sjdl'] . ","; 
            get_str($row['id']);
        }  
    } 
    return $str; 	
}

$huiyuan = $_SESSION["agentname"];
$sql = "select * from tgs_agent where phone='".$huiyuan."' limit 1";
$result = mysql_query($sql);
$arr = mysql_fetch_array($result);
$acid = $arr["id"];
$agentid = $arr["agentid"];
$aname = $arr["name"];
$aweixin = $arr["weixin"];
$adengji = $arr["dengji"];	
$myphone = $arr["phone"];
$face = $arr["face"];		
$aac = $acid;
$chaxuna = get_str($aac);
$chaxunb = 1000000;
$chaxunc = "$chaxuna$chaxunb";

$sql = "select * from tgs_dljb where id=".$adengji." limit 1";
$result = mysql_query($sql);
$arr2 = mysql_fetch_array($result);
$mydljb = $arr2["dljb"];
$checkper = $arr2["checkper"];
$editper = $arr2["editper"];
$delper = $arr2["delper"];
$sjcheckper = $arr2["sjcheckper"];	
?>

<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>经销商中心--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2ecc71;
            --accent: #9b59b6;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Microsoft YaHei', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding-bottom: 60px;
        }

        /* 顶部导航 */
        .top-nav {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-nav .logo {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .top-nav .logo i {
            margin-right: 10px;
            font-size: 24px;
        }

        .top-nav .user-info {
            display: flex;
            align-items: center;
        }

        .top-nav .user-info img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* 用户信息卡片 */
        .user-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .user-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .user-card .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 20px;
            border: 3px solid var(--light-gray);
        }

        .user-card .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-card .info {
            flex: 1;
        }

        .user-card .info .name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .user-card .info .level {
            background: linear-gradient(to right, var(--primary), var(--accent));
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .user-card .info .phone {
            font-size: 14px;
            color: var(--gray);
        }

        /* 功能区域 */
        .section-title {
            padding: 15px 20px 10px;
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            color: var(--primary);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            padding: 0 20px 20px;
        }

        .action-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 15px 10px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .action-card .icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-card .icon i {
            color: white;
            font-size: 24px;
        }

        .action-card .name {
            font-size: 13px;
            font-weight: 500;
            color: var(--dark);
        }

        /* 功能列表 */
        .function-list {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin: 20px;
            overflow: hidden;
        }

        .list-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid var(--light-gray);
            transition: var(--transition);
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .list-item:hover {
            background-color: #f8f9ff;
        }

        .list-item .icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .list-item .icon i {
            color: var(--primary);
            font-size: 18px;
        }

        .list-item .content {
            flex: 1;
        }

        .list-item .content .title {
            font-weight: 500;
            color: var(--dark);
        }

        .list-item .content .desc {
            font-size: 12px;
            color: var(--gray);
            margin-top: 3px;
        }

        .list-item .badge {
            background: var(--primary);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            min-width: 30px;
            text-align: center;
        }

        .list-item .arrow {
            color: var(--gray);
            margin-left: 10px;
        }

        /* 底部导航 */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08);
            z-index: 100;
        }

        .nav-item {
            text-align: center;
            padding: 5px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .nav-item.active {
            color: var(--primary);
        }

        .nav-item i {
            font-size: 20px;
            display: block;
            margin-bottom: 3px;
        }

        .nav-item .label {
            font-size: 12px;
        }

        /* 响应式调整 */
        @media (max-width: 480px) {
            .quick-actions {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .user-card {
                flex-direction: column;
                text-align: center;
            }
            
            .user-card .avatar {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- 顶部导航 -->
    <div class="top-nav">
        <div class="logo">
            <i class="fas fa-store"></i>
            <span>经销商平台</span>
        </div>
        <div class="user-info">
            <img src="<?php echo $face ? $face : '/upload/image/noface.jpg'; ?>" alt="头像">
            <span><?php echo $aname; ?></span>
        </div>
    </div>
    
    <!-- 用户信息卡片 -->
    <a href="edit.php">
        <div class="user-card">
            <div class="avatar">
                <img src="<?php echo $face ? $face : '/upload/image/noface.jpg'; ?>" alt="头像">
            </div>
            <div class="info">
                <div class="name"><?php echo $aname; ?></div>
                <div class="level">级别：<?php echo $mydljb; ?></div>
                <div class="phone">手机：<?php echo $myphone; ?></div>
            </div>
        </div>
    </a>
    
    <!-- 快捷操作区域 -->
    <div class="section-title">
        <i class="fas fa-bolt"></i>
        <span>快捷操作</span>
    </div>
    <div class="quick-actions">
        <a href="fahuo.php" class="action-card">
            <div class="icon">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="name">发货</div>
        </a>
        
        <a href="add.php" class="action-card">
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="name">流程录入</div>
        </a>
        
        <a href="edit.php" class="action-card">
            <div class="icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <div class="name">我的资料</div>
        </a>
        
        <a href="login.php?act=logout" class="action-card">
            <div class="icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="name">安全退出</div>
        </a>
    </div>
    
    <!-- 功能列表 -->
    <div class="section-title">
        <i class="fas fa-th-list"></i>
        <span>管理功能</span>
    </div>
    <div class="function-list">
        <a href="shouquan.php" class="list-item">
            <div class="icon">
                <i class="fas fa-id-card"></i>
            </div>
            <div class="content">
                <div class="title">我的授权信息</div>
                <div class="desc">查看您的授权详情</div>
            </div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        
        <a href="share.php" class="list-item">
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="content">
                <div class="title">下级代理生成</div>
                <div class="desc">创建新的下级代理</div>
            </div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        
        <?php
        $sql = "select * from tgs_agent where sjdl in ($chaxunc)";
        $query = mysql_query($sql);
        $total = mysql_num_rows($query);
        ?>
        <a href="listdengji.php" class="list-item">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="content">
                <div class="title">我的下级代理</div>
                <div class="desc">管理您的下级代理</div>
            </div>
            <div class="badge"><?php echo $total; ?></div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        
        <?php
        $sql = "select * from tgs_agent where sjdl in ($chaxunc) and shzt=2";
        $query = mysql_query($sql);
        $shtotal = mysql_num_rows($query);
        ?>
        <a href="agentlist.php?ucheck=2" class="list-item">
            <div class="icon">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="content">
                <div class="title">我的待审代理</div>
                <div class="desc">审核新代理申请</div>
            </div>
            <div class="badge"><?php echo $shtotal; ?></div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        
        <?php if ($sjcheckper == 1): ?>
        <?php
        $sql = "select * from tgs_agent where sjdl in ($chaxunc) and sqdengji <>''";
        $query = mysql_query($sql);
        $sqtotal = mysql_num_rows($query);
        ?>
        <a href="dengjish.php?" class="list-item">
            <div class="icon">
                <i class="fas fa-level-up-alt"></i>
            </div>
            <div class="content">
                <div class="title">代理升级审核</div>
                <div class="desc">处理代理升级请求</div>
            </div>
            <div class="badge"><?php echo $sqtotal; ?></div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        <?php endif; ?>
        
        <a href="djup.php" class="list-item">
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="content">
                <div class="title">我要提升等级</div>
                <div class="desc">申请更高级别代理</div>
            </div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        
        <a href="edit.php" class="list-item">
            <div class="icon">
                <i class="fas fa-edit"></i>
            </div>
            <div class="content">
                <div class="title">修改我的资料</div>
                <div class="desc">更新个人信息</div>
            </div>
            <div class="arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
    </div>
    
    <!-- 底部导航 -->
    <!--<div class="bottom-nav">-->
    <!--    <div class="nav-item active">-->
    <!--        <i class="fas fa-home"></i>-->
    <!--        <div class="label">首页</div>-->
    <!--    </div>-->
    <!--    <div class="nav-item">-->
    <!--        <i class="fas fa-user-edit"></i>-->
    <!--        <div class="label">资料修改</div>-->
    <!--    </div>-->
    <!--    <div class="nav-item">-->
    <!--        <i class="fas fa-chart-line"></i>-->
    <!--        <div class="label">等级提升</div>-->
    <!--    </div>-->
    <!--    <div class="nav-item">-->
    <!--        <i class="fas fa-search"></i>-->
    <!--        <div class="label">代理查询</div>-->
    <!--    </div>-->
    <!--</div>-->

    <script>
        // 添加交互效果
        document.addEventListener('DOMContentLoaded', function() {
            // 为所有可点击元素添加点击效果
            const clickables = document.querySelectorAll('a, .action-card, .nav-item');
            clickables.forEach(item => {
                item.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });
            
            // 底部导航激活状态
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>