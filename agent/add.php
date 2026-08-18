<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("session.php");
require_once "../wx/jssdk.php";
$jssdk = new JSSDK($cf['AppID'], $cf['AppSecret']);  
$signPackage = $jssdk->GetSignPackage();
$huiyuan=$_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";
    $result=mysql_query($sql);
    $arr=mysql_fetch_array($result);
    $acid      = $arr["id"];
    $agentid      = $arr["agentid"];
    $aname      = $arr["name"];
    $aweixin      = $arr["weixin"];
    $adengji      = $arr["dengji"];    
    $myphone    =$arr["phone"];
    $face     = $arr["face"];
$act = $_GET["act"];    
?>
<?php 
$sql="select * from tgs_dljb  where id=".$adengji."  limit 1";
    $result=mysql_query($sql);
    $arr2=mysql_fetch_array($result);
    $mydljb    =$arr2["dljb"];
    $checkper      = $arr2["checkper"];
    $editper      = $arr2["editper"];
    $delper      = $arr2["delper"];
    $sjcheckper     = $arr2["sjcheckper"];    
    $zxgl     = $arr2["zxgl"];    
    $fhgl     = $arr2["fhgl"];    
    $thgl     = $arr2["thgl"];    
    $lcgl     = $arr2["lcgl"];    
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html"; charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="format-detection" content="telephone=no">
    <title>录入流程记录</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="layer/layer.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans SC', sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding-bottom: 60px;
        }
        
        .header {
            background: linear-gradient(135deg, #4c6ef5 0%, #3b5bdb 100%);
            color: white;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header i {
            font-size: 20px;
            margin-right: 15px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: 500;
            flex: 1;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            background: white;
            padding: 15px;
            margin: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e0e7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            overflow: hidden;
        }
        
        .avatar i {
            font-size: 24px;
            color: #4f46e5;
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 3px;
            color: #1e293b;
        }
        
        .user-id {
            font-size: 13px;
            color: #64748b;
        }
        
        .user-level {
            background: linear-gradient(to right, #6366f1, #4f46e5);
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 5px;
            display: inline-block;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            margin: 15px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            color: #4f46e5;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #475569;
        }
        
        .input-field {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8fafc;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: white;
        }
        
        .textarea-field {
            width: 100%;
            height: 120px;
            padding: 14px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            resize: vertical;
            background: #f8fafc;
            transition: all 0.3s;
        }
        
        .textarea-field:focus {
            outline: none;
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: white;
        }
        
        .scan-btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }
        
        .scan-btn i {
            margin-right: 8px;
            font-size: 16px;
        }
        
        .scan-btn:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(79, 70, 229, 0.3);
        }
        
        .tip-box {
            background: #f0f9ff;
            border-left: 4px solid #38bdf8;
            padding: 12px 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            color: #0c4a6e;
        }
        
        .tip-box i {
            color: #38bdf8;
            margin-right: 8px;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #4c6ef5 0%, #3b5bdb 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            display: block;
            width: calc(100% - 30px);
            margin: 30px 15px 20px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 12px rgba(59, 91, 219, 0.25);
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(59, 91, 219, 0.35);
        }
        
        .info-panel {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            background: #f0f9ff;
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .info-item {
            text-align: center;
            flex: 1;
        }
        
        .info-value {
            font-weight: 700;
            font-size: 18px;
            color: #2563eb;
        }
        
        .info-label {
            font-size: 12px;
            color: #64748b;
            margin-top: 3px;
        }
        
        .code-counter {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #4f46e5;
            color: white;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 10px;
        }
        
        .step-indicator {
            display: flex;
            margin-bottom: 25px;
            position: relative;
        }
        
        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .step-number {
            width: 28px;
            height: 28px;
            background: #e2e8f0;
            color: #64748b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .step.active .step-number {
            background: #4f46e5;
            color: white;
        }
        
        .step-label {
            font-size: 12px;
            color: #64748b;
        }
        
        .step.active .step-label {
            color: #4f46e5;
            font-weight: 500;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 14px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #e2e8f0;
            z-index: 1;
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 20px;
        }
        
        .hidden-fields {
            display: none;
        }
        
        .workflow-info {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .workflow-info p {
            margin-bottom: 8px;
            font-size: 14px;
            color: #334155;
        }
        
        .workflow-info strong {
            color: #1e40af;
        }
        
        .info-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #dbeafe;
            border-radius: 50%;
            margin-right: 15px;
            color: #3b82f6;
            font-size: 18px;
        }
        
        .info-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 16px;
            }
            
            .card {
                margin: 10px;
                padding: 15px;
            }
            
            .input-field, .textarea-field {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php" style="color: white;"><i class="fas fa-arrow-left"></i></a>
        <h1>录入流程记录</h1>
    </div>
    
    <?php
    if($lcgl=="0"){  
        echo "<script>layer.open({
            content: '权限不足',
            skin: 'msg',
            time: 2
        });</script>";         
        exit;
    }
    ?>
    
    <div class="user-info">
        <div class="avatar">
            <?php if($face): ?>
                <img src="<?php echo $face; ?>" alt="用户头像" style="width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
                <i class="fas fa-user"></i>
            <?php endif; ?>
        </div>
        <div class="user-details">
            <div class="user-name"><?php echo $aname; ?></div>
            <div class="user-id">ID: <?php echo $agentid; ?> | 电话: <?php echo $myphone; ?></div>
            <div class="user-level">代理等级: <?php echo $mydljb; ?></div>
        </div>
    </div>
    
    <div class="workflow-info">
        <div class="info-row">
            <div class="info-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <p><strong>流程管理权限</strong></p>
                <p>您拥有录入和管理流程记录的权限</p>
            </div>
        </div>
    </div>
    
    <form class="form-horizontal tasi-form" enctype="multipart/form-data" method="post" action="?act=add">
        <div class="card">
            <div class="step-indicator">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">录入物流码</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">填写说明</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">完成录入</div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fas fa-barcode"></i> 物流码录入 <span class="code-counter" id="codeCount">0 个</span></label>
                <textarea name="txm" id="txm" class="textarea-field" placeholder="请录入物流码，每行一个，支持扫码录入"></textarea>
            </div>
            
            <button type="button" class="scan-btn" onclick="vqrcode()">
                <i class="fas fa-qrcode"></i> 扫码录入物流码
            </button>
            
            <div class="tip-box">
                <i class="fas fa-info-circle"></i> 
                提示：请确保每个物流码独占一行，系统会自动识别多个物流码
            </div>
        </div>
        
        <div class="card">
            <div class="form-group">
                <label class="form-label"><i class="fas fa-edit"></i> 流程记录说明</label>
                <input type="text" name="lcsm" class="input-field" placeholder="请简要描述流程记录内容">
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fas fa-user-tie"></i> 负责人</label>
                <input type="text" name="zrr" class="input-field" value="<?php echo $aname; ?>" placeholder="负责人姓名">
            </div>
            
            <div class="hidden-fields">
                <input type="hidden" name="czdate" value="<?php echo date('Y-m-d H:i:s'); ?>">
                <input type="hidden" name="czy" value="<?php echo "经销商[".$aname."]"; ?>">
                <input type="hidden" name="sid[]" value="7">
                <input type="hidden" name="sid[]" value="9">
                <input type="hidden" name="sid[]" value="1005">
                <input type="hidden" name="sid[]" value="11">
                <input type="hidden" name="sid[]" value="1">
                <input type="hidden" name="sid[]" value="5">
                <input type="hidden" name="sid[]" value="1003">
            </div>
        </div>
        
        <button type="submit" name="Submit" class="submit-btn">确认录入流程记录</button>
    </form>
    
    <div class="footer">
        <p>© 2023 流程管理系统 | 当前版本 v1.2.0</p>
    </div>
    
    <script>
        // 物流码计数器
        document.getElementById('txm').addEventListener('input', function() {
            const content = this.value.trim();
            const lines = content.split('\n').filter(line => line.trim() !== '');
            document.getElementById('codeCount').textContent = lines.length + ' 个';
        });
        
        // 表单提交前验证
        document.querySelector('form').addEventListener('submit', function(e) {
            const txm = document.getElementById('txm').value.trim();
            const lcsm = document.querySelector('input[name="lcsm"]').value.trim();
            
            if (!txm) {
                e.preventDefault();
                layer.open({
                    content: '请至少录入一个物流码',
                    skin: 'msg',
                    time: 2
                });
                return;
            }
            
            if (!lcsm) {
                e.preventDefault();
                layer.open({
                    content: '请填写流程记录说明',
                    skin: 'msg',
                    time: 2
                });
            }
        });
    </script>
    
    <script src="http://res.wx.qq.com/open/js/jweixin-1.2.0.js"></script>
    <script>
        wx.config({
            debug: false,
            appId: '<?php echo $signPackage["appId"];?>',
            timestamp: <?php echo $signPackage["timestamp"];?>,
            nonceStr: '<?php echo $signPackage["nonceStr"];?>',
            signature: '<?php echo $signPackage["signature"];?>',
            url: '<?php echo $signPackage["url"];?>',
            jsApiList: [
                'scanQRCode'
            ]
        });
        
        function vqrcode(){
            wx.scanQRCode({
                needResult: 1,
                scanType: ["qrCode","barCode"],
                success: function (res) {
                    var result = res.resultStr;
                    var serial = result.split(",");
                    serial = serial[serial.length-1];
                    
                    const textarea = document.getElementById('txm');
                    // 添加新行（如果不是第一行）
                    if (textarea.value.trim() !== '') {
                        textarea.value += '\n';
                    }
                    textarea.value += serial;
                    
                    // 触发计数器更新
                    const event = new Event('input', { bubbles: true });
                    textarea.dispatchEvent(event);
                    
                    layer.open({
                        content: '成功添加物流码: ' + serial,
                        skin: 'msg',
                        time: 1
                    });
                },
                fail: function (res) {
                    layer.open({
                        content: '扫码失败，请重试',
                        skin: 'msg',
                        time: 2
                    });
                }
            });
        }
    </script>
    
    <?php
    /////保存新增
    if($act == "add") {
        $sid = $_POST['sid'];
        $txm = trim($_POST["txm"]);
        $txms = explode("\r\n",$txm);
        $zrr = $_POST['zrr'];
        $lcsm = $_POST['lcsm'];
        $czdate = $_POST['czdate'];
        $czy = $_POST['czy'];
        $zt ="yes";
        
        if(count($txms) > 0) {
            $countchk = count($txms);
            $ci = count($sid);
            
            for($m = 0; $m < $ci; $m++) {
                $dateTime = new DateTime($czdate);
                $randomMinutes = array(20,36,46,78,85,95,100,110);
                $dateTime->add(new DateInterval("PT{$randomMinutes[$m]}M"));
                $czdate = $dateTime->format('Y-m-d H:i:s');
                
                for($i = 0; $i < $countchk; $i++) {
                    $sql = "select * from tgs_code where txm='".trim($txms[$i])."' limit 1";
                    $res = mysql_query($sql);
                    
                    if(mysql_num_rows($res) <= 0) {    
                        echo "<script>layer.open({
                            content: '物流码 ".$txms[$i]." 不存在！',
                            skin: 'msg',
                            time: 2
                        });</script>";
                        exit;
                    }
                    
                    mysql_query("insert into tgs_lc set lcid = '".$sid[$m]."', czy='".$czy."', czdate='".$czdate."', txm='".trim($txms[$i])."', zrr='".$zrr."', lcsm='".$lcsm."', zt='".$zt."'");
                }
            }
        }
        
        echo "<script>
            layer.open({
                title: '操作成功',
                content: '恭喜，流程记录录入成功！',
                skin: 'success',
                time: 2,
                end: function() {
                    document.querySelector('form').reset();
                    document.getElementById('codeCount').textContent = '0 个';
                }
            });
        </script>";
    }
    ?>  
</body>
</html>