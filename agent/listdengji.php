<?php
function get_str($id = 0)
{
    global $str;
    $sql = "select * from tgs_agent where sjdl= $id";
    $result = mysql_query($sql);
    if ($result && mysql_affected_rows()) {
        while ($row = mysql_fetch_array($result)) {
            $str .= "" . $row["sjdl"] . ",";
            get_str($row["id"]);
        }
    }

    return $str;
}

error_reporting(0);
require ("session.php");
require ("../data/head.php");
require ("../data/reader.php");
$huiyuan = $_SESSION["agentname"];
$sql = "select * from tgs_agent where phone='$huiyuan' limit 1";
$result = mysql_query($sql);
$arr = mysql_fetch_array($result);
$acid = $arr["id"];
$aname = $arr["name"];
$aweixin = $arr["weixin"];
$adengji = $arr["dengji"];
$aac = $acid;
$chaxuna = get_str($aac);
$chaxunb = 9999999;///防止上级ID重复
$chaxunc = "$chaxuna$chaxunb";
?>

<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>经销商中心--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --border: #e0e0e0;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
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
        
        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .header-title {
            flex: 1;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .back-button {
            background: rgba(255,255,255,0.2);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .back-button:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-3px);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            padding: 20px;
            background: white;
            border-radius: 12px;
            margin: 20px;
            box-shadow: var(--card-shadow);
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .user-level {
            background: rgba(52, 152, 219, 0.1);
            color: var(--primary);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        .section-title {
            padding: 15px 20px 10px;
            font-size: 1rem;
            color: var(--gray);
            font-weight: 500;
        }
        
        .agent-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 0 20px 20px;
        }
        
        .agent-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 1px solid var(--border);
        }
        
        .agent-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--secondary), #1a2530);
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
        }
        
        .card-title {
            font-size: 1rem;
            font-weight: 500;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .agent-count {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            text-align: center;
            margin: 10px 0;
        }
        
        .agent-label {
            text-align: center;
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .view-button {
            display: block;
            width: 100%;
            padding: 12px;
            background: var(--light);
            border: none;
            color: var(--primary);
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border-top: 1px solid var(--border);
        }
        
        .view-button:hover {
            background: rgba(52, 152, 219, 0.1);
            color: var(--primary-dark);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            padding: 0 20px 20px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid var(--border);
            display: flex;
            padding: 10px;
            z-index: 100;
        }
        
        .footer-button {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 8px;
            color: var(--gray);
            text-decoration: none;
            font-size: 0.8rem;
            transition: var(--transition);
        }
        
        .footer-button.active {
            color: var(--primary);
        }
        
        .footer-button i {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .agent-cards {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="toolbar">
            <button class="back-button" onclick="location.href='index.php'">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">我的下级代理</div>
            <div style="width: 36px;"></div> <!-- Spacer for symmetry -->
        </div>
    </div>

    <div class="user-info">
        <div class="user-avatar"><?php echo substr($aname, 0, 1); ?></div>
        <div class="user-details">
            <div class="user-name"><?php echo $aname; ?></div>
            <div class="user-level"><?php echo $adengji; ?>级代理</div>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                    $sql = "select * from tgs_agent where sjdl in ($chaxunc)";
                    $query = mysql_query($sql);
                    echo mysql_num_rows($query);
                ?>
            </div>
            <div class="stat-label">下级代理总数</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                    $sql = "select * from tgs_agent where sjdl in ($chaxunc) and sjdl='" . $acid . "'";
                    $query = mysql_query($sql);
                    echo mysql_num_rows($query);
                ?>
            </div>
            <div class="stat-label">直接代理</div>
        </div>
    </div>

    <div class="section-title">代理级别分布</div>
    <div class="agent-cards">
        <?php 
        $sqldj = "select dljb  from tgs_dljb where dljb<>'' order by id DESC";
        $resdj = mysql_query($sqldj);

        while ($arr = mysql_fetch_array($resdj)) {
            $dljb1 .= $arr["dljb"] . " ";
        }

        $dljb = $dljb1;

        $sql = "select * from tgs_dljb where dljb<>'' order by  id  DESC";
        $res = mysql_query($sql);
        while ($myarr = mysql_fetch_array($res)) { 
            $mydljb = $myarr["dljb"];
            $mydljbid = $myarr['id'];
            $sql = "select * from tgs_agent where sjdl in ($chaxunc) and dengji='".$mydljbid."'";
            $query = mysql_query($sql);
            $dltotal = mysql_num_rows($query);
            
            // Assign different colors based on level
            $colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6'];
            $color = $colors[$mydljbid % count($colors)];
        ?>  
        <div class="agent-card">
            <div class="card-header" style="background: linear-gradient(135deg, <?php echo $color; ?>, <?php echo adjustBrightness($color, -20); ?>);">
                <div class="card-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="card-title"><?php echo $mydljb; ?></div>
            </div>
            <div class="card-body">
                <div class="agent-count"><?php echo $dltotal; ?></div>
                <div class="agent-label">下级代理数量</div>
            </div>
            <a href="agentlist.php?udengji=<?php echo $mydljbid;?>" class="view-button">
                查看详情 <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <?php } ?>  
        
        <div class="agent-card">
            <div class="card-header" style="background: linear-gradient(135deg, #1abc9c, #16a085);">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-title">我的直接代理</div>
            </div>
            <div class="card-body">
                <div class="agent-count">
                    <?php 
                    $sql = "select * from tgs_agent where sjdl in ($chaxunc) and sjdl='" . $acid . "'";
                    $query = mysql_query($sql);
                    echo mysql_num_rows($query);
                    ?>
                </div>
                <div class="agent-label">直接代理数量</div>
            </div>
            <a href="agentlist.php?usjdl=<?php echo $acid;?>" class="view-button">
                查看详情 <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    

    <?php
    // Helper function to adjust color brightness
    function adjustBrightness($hex, $steps) {
        $steps = max(-255, min(255, $steps));
        $hex = str_replace('#', '', $hex);
        
        if (strlen($hex) == 3) {
            $hex = str_repeat(substr($hex, 0, 1), 2) . str_repeat(substr($hex, 1, 1), 2) . str_repeat(substr($hex, 2, 1), 2);
        }
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));
        
        $r_hex = str_pad(dechex($r), 2, '0', STR_PAD_LEFT);
        $g_hex = str_pad(dechex($g), 2, '0', STR_PAD_LEFT);
        $b_hex = str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
        
        return '#' . $r_hex . $g_hex . $b_hex;
    }
    ?>
</body>
</html>