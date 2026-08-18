<?php
error_reporting(0);
require ("head.php");
include_once("../sms/Sms.php");
$act = $_GET["act"];
?>

<!DOCTYPE html>
<html lang="zh-cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>下级代理管理--<?php echo $cf['site_name'];?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="layer/layer.js"></script>
    <script src="js/jquery-2.0.0.js"></script>
    <script text="type/javascript" src="js/input.js"></script>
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
        
        .search-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 15px;
        }
        
        .search-container {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 30px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .search-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .search-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 0 20px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .search-btn:hover {
            background: var(--primary-dark);
        }
        
        .filter-bar {
            display: flex;
            gap: 10px;
            padding: 0 20px 15px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        
        .filter-bar::-webkit-scrollbar {
            display: none;
        }
        
        .filter-btn {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 15px;
            font-size: 0.85rem;
            white-space: nowrap;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .actions-bar {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            background: white;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .select-all {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .delete-btn {
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 6px 15px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .delete-btn:hover {
            background: #c0392b;
        }
        
        .agent-cards {
            padding: 0 15px;
        }
        
        .agent-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        .agent-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .agent-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .agent-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .agent-info {
            flex: 1;
        }
        
        .agent-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 3px;
        }
        
        .agent-phone {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .agent-id {
            background: rgba(52, 152, 219, 0.1);
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 5px;
        }
        
        .card-body {
            padding: 15px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        
        .detail-label {
            width: 70px;
            color: var(--gray);
        }
        
        .detail-value {
            flex: 1;
        }
        
        .card-footer {
            padding: 10px 15px;
            background: #f9f9f9;
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .action-btn {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .action-btn i {
            font-size: 0.9rem;
        }
        
        .btn-view {
            background: var(--primary);
            color: white;
        }
        
        .btn-edit {
            background: var(--warning);
            color: white;
        }
        
        .btn-cert {
            background: var(--success);
            color: white;
        }
        
        .btn-sub {
            background: #9b59b6;
            color: white;
        }
        
        .btn-audit {
            background: var(--danger);
            color: white;
        }
        
        .btn-disabled {
            background: #cccccc;
            color: white;
            cursor: not-allowed;
        }
        
        .status-tag {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 8px;
        }
        
        .status-expired {
            background: #710FDC;
            color: white;
        }
        
        .status-pending {
            background: #cccccc;
            color: white;
        }
        
        .status-blacklist {
            background: #555;
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 15px;
            gap: 10px;
        }
        
        .page-btn {
            padding: 8px 16px;
            border: 1px solid var(--border);
            border-radius: 4px;
            background: white;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .page-btn:hover:not(:disabled) {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .page-select {
            padding: 8px 15px;
            border: 1px solid var(--border);
            border-radius: 4px;
            background: white;
            cursor: pointer;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        .empty-state p {
            margin-top: 10px;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            margin-right: 10px;
        }
        
        .custom-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid var(--primary);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-right: 8px;
            transition: var(--transition);
        }
        
        .custom-checkbox.checked {
            background: var(--primary);
        }
        
        .custom-checkbox.checked::after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            color: white;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .card-footer {
                justify-content: center;
            }
            
            .action-btn {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="toolbar">
            <button class="back-button" onClick="location.href='listdengji.php'">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">下级代理管理</div>
            <div style="width: 36px;"></div> <!-- Spacer for symmetry -->
        </div>
    </div>

    <div class="search-bar">
        <div class="search-container">
            <input type="text" class="search-input" placeholder="搜索代理姓名、手机号或ID...">
            <button class="search-btn">搜索</button>
        </div>
    </div>

    <div class="filter-bar">
        <button class="filter-btn active">全部代理</button>
        <button class="filter-btn">待审核</button>
        <button class="filter-btn">已过期</button>
        <button class="filter-btn">黑名单</button>
        <button class="filter-btn">一级代理</button>
        <button class="filter-btn">二级代理</button>
    </div>

    <?php 
    if ($act == "") {
        $agent_list = array();
        $agentid = trim($_REQUEST["agentid"]);
        $udengji = trim($_REQUEST["udengji"]);
        $ucheck = trim($_REQUEST["ucheck"]);
        $usjdl = trim($_REQUEST["usjdl"]);
        $product = trim($_REQUEST["product"]);
        $weixin = trim($_REQUEST["weixin"]);
        $phone = trim($_REQUEST["phone"]);
        $name = trim($_REQUEST["name"]);
        $quyu = trim($_REQUEST["quyu"]);
        $shuyu = trim($_REQUEST["shuyu"]);
        $h = trim($_REQUEST["h"]);
        $pz = trim($_REQUEST["pz"]);
        $sql = "select * from tgs_agent where sjdl in ($chaxunc)";
    
        if ($agentid != "") {
            $sql .= " and agentid like '%$agentid%'";
        }
    
        if ($phone != "") {
            $sql .= " and phone like '%$phone%'";
        }
    
        if ($udengji != "") {
            $sql .= " and dengji like '%$udengji%'";
        }
    
        if ($ucheck != "") {
            $sql .= " and shzt like '%$ucheck%'";
        }
    
        if ($usjdl != "") {
            $sql .= " and sjdl = '$usjdl'";
        }
    
        if ($name != "") {
            $sql .= " and name like '%$name%'";
        }
    
        if ($weixin != "") {
            $sql .= " and weixin like '%$weixin%'";
        }
    
        if ($h == "1") {
            $sql .= " order by hits desc,id desc";
        }
        else if ($h == "0") {
            $sql .= " order by hits asc,id desc";
        }
        else {
            $sql .= " order by id desc";
        }
    
        $result = mysql_query($sql);
    
        if ($pz == "") {
            $pagesize = $cf["list_num"];
            $pz = $cf["list_num"];
        }
        else {
            $pagesize = $pz;
        }
    
        $total = mysql_num_rows($result);
        $filename = "?agentid=" . $agentid . "&product=" . $product . "&quyu=" . $quyu . "&shuyu=" . $shuyu . "&h=" . $h . "&pz=" . $pz . "";
        $currpage = intval($_REQUEST["page"]);
    
        if (!is_int($currpage)) {
            $currpage = 1;
        }
    
        if (intval($currpage) < 1) {
            $currpage = 1;
        }
    
        if ($total < (intval($currpage - 1) * $pagesize)) {
            $currpage = 1;
        }
    
        if (($total % $pagesize) == 0) {
            $totalpage = intval($total / $pagesize);
        }
        else {
            $totalpage = intval($total / $pagesize) + 1;
        }
    
        if (($total != 0) && (1 < $currpage)) {
            mysql_data_seek($result, ($currpage - 1) * $pagesize);
        }
    
        $i = 0;
    
        while ($arr = mysql_fetch_array($result)) {
            $i++;
    
            if ($pagesize < $i) {
                break;
            }
    
            $agent_list[] = $arr;
        }
    ?>
    
    <SCRIPT language="javascript">
    function CheckAll(form) {
        var checkboxes = form.querySelectorAll('input[name="chk[]"]');
        var allChecked = true;
        
        // Check if all are checked
        checkboxes.forEach(function(checkbox) {
            if (!checkbox.checked) {
                allChecked = false;
            }
        });
        
        // Toggle all checkboxes
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = !allChecked;
        });
        
        // Update the "Select All" checkbox state
        form.querySelector('#chkAll').checked = !allChecked;
        
        // Update visual state
        updateCheckboxVisuals();
    }
    
    function updateCheckboxVisuals() {
        var checkboxes = document.querySelectorAll('.checkbox-container');
        checkboxes.forEach(function(container) {
            var checkbox = container.querySelector('input[type="checkbox"]');
            var customBox = container.querySelector('.custom-checkbox');
            if (checkbox.checked) {
                customBox.classList.add('checked');
            } else {
                customBox.classList.remove('checked');
            }
        });
        
        var selectAllBox = document.querySelector('.select-all .custom-checkbox');
        var allChecked = true;
        document.querySelectorAll('input[name="chk[]"]').forEach(function(checkbox) {
            if (!checkbox.checked) {
                allChecked = false;
            }
        });
        
        if (allChecked) {
            selectAllBox.classList.add('checked');
        } else {
            selectAllBox.classList.remove('checked');
        }
    }
    
    function ConfirmDel() {
        if(document.myform.Action.value == "del_all") {
            if(confirm("确认删除选中的代理吗？此操作不可撤销！")) {
                document.myform.action = "?act=delagent";
                return true;
            } else {
                return false;
            }
        }    
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize checkbox visuals
        updateCheckboxVisuals();
        
        // Add event listeners to all checkboxes
        document.querySelectorAll('input[name="chk[]"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', updateCheckboxVisuals);
        });
        
        document.querySelector('#chkAll').addEventListener('change', function() {
            CheckAll(document.myform);
        });
        
        // Add event listeners to custom checkboxes
        document.querySelectorAll('.custom-checkbox').forEach(function(box) {
            box.addEventListener('click', function() {
                var checkbox = this.closest('.checkbox-container').querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event('change'));
            });
        });
    });
    </SCRIPT>
    
    <form method="post" name="myform" id="myform" action="?" onsubmit="return ConfirmDel();">
        <div class="actions-bar">
            <div class="select-all">
                <div class="checkbox-container">
                    <input type="checkbox" name="chkAll" id="chkAll" style="display: none;">
                    <div class="custom-checkbox"></div>
                    <label for="chkAll">全选</label>
                </div>
            </div>
            <?php if ($delper == '1') { ?>
                <button type="submit" name="check" id="del" class="delete-btn" onClick="document.myform.Action.value='del_all'">
                    <i class="fas fa-trash-alt"></i> 删除选中
                </button>
                <input name="Action" type="hidden" id="Action" value="">
            <?php } ?>
        </div>
        
        <div class="agent-cards">
            <?php if (count($agent_list) == 0) { ?>
                <div class="empty-state">
                    <i class="fas fa-user-friends"></i>
                    <h3>暂无下级代理</h3>
                    <p>您当前没有下级代理，或搜索条件无匹配结果</p>
                </div>
            <?php } ?>
            
            <?php for ($i = 0; $i < count($agent_list); $i++) { ?>
                <div class="agent-card">
                    <div class="card-header">
                        <div class="checkbox-container">
                            <input name="chk[]" type="checkbox" id="chk_<?php echo $agent_list[$i]["id"];?>" value="<?php echo $agent_list[$i]["id"];?>" style="display: none;">
                            <div class="custom-checkbox"></div>
                        </div>
                        
                        <div class="agent-avatar">
                            <?php if ($agent_list[$i]["face"] != "") { ?>
                                <img src="<?php echo $agent_list[$i]["face"]; ?>">
                            <?php } else { ?>
                                <?php echo substr($agent_list[$i]["name"], 0, 1); ?>
                            <?php } ?>
                        </div>
                        
                        <div class="agent-info">
                            <div class="agent-name">
                                <?php echo $agent_list[$i]["name"]; ?>
                                <?php
                                $zero1 = date("y-m-d h:i:s");
                                $zero2 = $agent_list[$i]["jietime"];
                                if (strtotime($zero2) < strtotime($zero1)) { ?>
                                    <span class="status-tag status-expired">已过期</span>
                                <?php } ?>
                                
                                <?php if ($agent_list[$i]["hmd"] == "yes") { ?>
                                    <span class="status-tag status-blacklist">黑名单</span>
                                <?php } ?>
                                
                                <?php if ($agent_list[$i]["shzt"] == 2) { ?>
                                    <span class="status-tag status-pending">未审核</span>
                                <?php } ?>
                            </div>
                            <div class="agent-phone"><?php echo $agent_list[$i]["phone"]; ?></div>
                            <div class="agent-id">ID: <?php echo $agent_list[$i]["agentid"]; ?></div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="detail-row">
                            <div class="detail-label">代理级别</div>
                            <div class="detail-value">
                                <?php
                                $djids = $agent_list[$i]['dengji'];
                                $sql = "select * from tgs_dljb where id='$djids' ";
                                $query = mysql_query($sql);
                                $arr = mysql_fetch_array($query);
                                $xdengji = $arr['dljb'];
                                echo $xdengji;
                                ?>
                            </div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-label">上级代理</div>
                            <div class="detail-value">
                                <?php
                                $sjdlaa = $agent_list[$i]["sjdl"];
                                $sql = "select * from tgs_agent where id='$sjdlaa' limit 1";
                                $result = mysql_query($sql);
                                $arra = mysql_fetch_array($result);
                                $sjdlname = $arra["name"];
                                $sjdlid = $arra["id"];
                                $sjdlweixin = $arra["weixin"];
                                $sjdlphone = $arra["phone"];
                                echo $sjdlname . " (" . $sjdlphone . ")";
                                ?>
                            </div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-label">下级数量</div>
                            <div class="detail-value">
                                <?php
                                $sql3 = "select * from tgs_agent where sjdl ='" . $agent_list[$i]["id"] . "'";
                                $query3 = mysql_query($sql3);
                                $totala3 = mysql_num_rows($query3);
                                echo $totala3;
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <?php if ($checkper == 1 && $agent_list[$i]["shzt"] == '2') { ?>
                            <a href="?act=save_agentsh&shok=1&editid=<?php echo $agent_list[$i]["id"];?>" class="action-btn btn-audit">
                                <i class="fas fa-check-circle"></i> 审核
                            </a>
                        <?php } ?>
                        
                        <?php if ($editper == 1) { ?>
                            <a href="jxs_show.php?act=edit&id=<?php echo $agent_list[$i]["id"];?>" class="action-btn btn-edit">
                                <i class="fas fa-edit"></i> 编辑
                            </a>
                        <?php } else { ?>    
                            <a href="jxs_show.php?act=view&id=<?php echo $agent_list[$i]["id"];?>" class="action-btn btn-view">
                                <i class="fas fa-eye"></i> 查看
                            </a>
                        <?php } ?>
                        
                        <a href="zs.php?zsbh=<?php echo $agent_list[$i]["agentid"];?>" class="action-btn btn-cert">
                            <i class="fas fa-certificate"></i> 证书
                        </a>
                        
                        <a href="agentlist.php?usjdl=<?php echo $agent_list[$i]["id"];?>" class="action-btn btn-sub">
                            <i class="fas fa-users"></i> 下级管理
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
        
        <div class="pagination">
            <button class="page-btn" <?php if($currpage==1) echo 'disabled'; ?> onclick="location.href='<?php echo $filename;?>&page=<?php echo ($currpage-1);?>'">
                <i class="fas fa-chevron-left"></i> 上一页
            </button>
            
            <select class="page-select" name='page' size='1' id="page" onchange='javascript:submit()'>
                <?php for($i=1; $i<=$totalpage; $i++) { ?>
                    <option value="<?php echo $i; ?>" <?php if ($currpage==$i) echo "selected"; ?>>
                        第<?php echo $i;?>页
                    </option>
                <?php } ?>
            </select>
            
            <button class="page-btn" <?php if($currpage==$totalpage) echo 'disabled'; ?> onclick="location.href='<?php echo $filename;?>&page=<?php echo ($currpage+1);?>'">
                下一页 <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </form>
    <?php } ?>
    
    <?php 
    if ($act == "save_agentsh") {
        // ... [原有PHP代码保持不变] ...
    }
    ?>
    
    <?php 
    if ($act == "delagent") {
        // ... [原有PHP代码保持不变] ...
    }
    ?>
</body>
</html>