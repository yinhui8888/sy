<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("session.php");
include_once("../sms/Sms.php");
$act = $_GET["act"];	
$huiyuan=$_SESSION["agentname"];
$sql = "select * from tgs_agent where  phone='$huiyuan' limit 1";
$result = mysql_query($sql);
$arr = mysql_fetch_array($result);
$cid =$arr["id"];
$agentid = $arr["agentid"];
$idcard =$arr["idcard"];
$dengji = $arr["dengji"];
$weixin = $arr["weixin"];
$phone = $arr["phone"];
$name = $arr["name"];
$sjdl = $arr["sjdl"];
$dkpic = $arr["dkpic"];
$qq  =$arr["qq"];
$addtime =$arr["addtime"];
$jietime = $arr["jietime"];	
$quyu  =$arr["quyu"];
$product =$arr["product"];

////获取上级代理手机号
$sql = "select * from tgs_agent  where  id='$sjdl' limit 1";
$sj_res = mysql_query($sql);
$sj_arr = mysql_fetch_array($sj_res);
$sjphone =$sj_arr["phone"];
$mysjdl  =$sj_arr["name"];

////获取关联代理产品
$sql = "select * from tgs_pro  where  id=$product limit 1";
$cp_res = mysql_query($sql);
$cp_arr = mysql_fetch_array($cp_res);
$myproduct =$cp_arr["pro_name"];
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html"; charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="format-detection" content="telephone=no">
    <title>等级提升申请</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="layer/theme/default/layer.css">
    <script src="layer/layer.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'PingFang SC', 'Microsoft YaHei', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            padding-bottom: 30px;
        }
        
        .header {
            background: linear-gradient(to right, #4361ee, #3f37c9);
            color: white;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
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
        
        .header-title {
            flex: 1;
            text-align: center;
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            margin: 20px;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, #4361ee, #4895ef);
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
            display: flex;
            align-items: center;
        }
        
        .form-group label i {
            margin-right: 10px;
            color: #4895ef;
            width: 20px;
            text-align: center;
        }
        
        .input-field {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 14px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafc;
        }
        
        .input-field:focus {
            border-color: #4895ef;
            box-shadow: 0 0 0 3px rgba(72, 149, 239, 0.2);
            outline: none;
            background: white;
        }
        
        .input-field[readonly] {
            background: #f0f4ff;
            color: #666;
        }
        
        .select-field {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 14px 15px;
            font-size: 1rem;
            background: #f9fafc;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234561ee' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
            transition: all 0.3s ease;
        }
        
        .select-field:focus {
            border-color: #4895ef;
            box-shadow: 0 0 0 3px rgba(72, 149, 239, 0.2);
            outline: none;
            background-color: white;
        }
        
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 25px 15px;
            background: #f9fafc;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-label:hover {
            border-color: #4895ef;
            background: #f0f7ff;
        }
        
        .file-upload-label i {
            font-size: 2.5rem;
            color: #4895ef;
            margin-bottom: 12px;
        }
        
        .file-upload-label span {
            color: #666;
            font-size: 0.95rem;
        }
        
        .file-upload-label .hint {
            color: #999;
            font-size: 0.85rem;
            margin-top: 8px;
        }
        
        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .submit-btn {
            background: linear-gradient(to right, #4361ee, #4895ef);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            display: block;
            width: 100%;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            background: linear-gradient(to right, #3f37c9, #4361ee);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .info-box {
            background: #e8f4fe;
            border-radius: 12px;
            padding: 15px;
            margin-top: 25px;
            border-left: 4px solid #4895ef;
            font-size: 0.95rem;
        }
        
        .info-box p {
            margin-bottom: 8px;
            line-height: 1.6;
        }
        
        .info-box i {
            color: #4895ef;
            margin-right: 8px;
        }
        
        @media (max-width: 480px) {
            .card {
                margin: 15px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <button class="back-button" onclick="history.go(-1);">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div class="header-title">等级提升申请</div>
    </div>
    
    <div class="card">
        <form class="form-horizontal tasi-form" enctype="multipart/form-data" method="post" action="?act=save_sjdengji">
            <input type="hidden" name="cid" class="input-field" value="<?php echo $cid;?>">
            
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> 代理编号</label>
                <input type="text" name="agentid" class="input-field" value="<?php echo $agentid;?>" readonly>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-user"></i> 姓名</label>
                <input type="text" name="name" class="input-field" value="<?php echo $name;?>" readonly>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-mobile-alt"></i> 手机</label>
                <input type="text" name="phone" class="input-field" value="<?php echo $phone;?>" readonly>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-star"></i> 当前等级</label>
                <?php 
                    $sql = "select * from tgs_dljb where id='$dengji' limit 1";
                    $result = mysql_query($sql);
                    $arra = mysql_fetch_array($result);
                    $mydengji = $arra['dljb'];
                ?>
                <input type="text" class="input-field" value="<?php echo $mydengji;?>" disabled>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-level-up-alt"></i> 申请等级</label>
                <select name="sqdengji" id="sqdengji" class="select-field">
                    <?php 
                        $dljbs = mysql_query("SELECT * FROM tgs_dljb ORDER BY id DESC");
                        while($row = mysql_fetch_array($dljbs)) {
                            $sqid = $row['id'];
                            $sdljb = $row['dljb'];
                    ?>
                    <option value="<?php echo $sqid; ?>"><?php echo $sdljb; ?></option>
                    <?php } ?> 
                </select>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-file-upload"></i> 上传资质</label>
                <div class="file-upload">
                    <label class="file-upload-label" for="fileField">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>点击选择文件或拖放文件到这里</span>
                        <span class="hint">支持格式：JPG, PNG, PDF (最大5MB)</span>
                    </label>
                    <input type="file" name="upfile" id="fileField" class="file-input">
                </div>
            </div>
            
            <button class="submit-btn" type="submit" name="Submit" id="tj">
                <i class="fas fa-paper-plane"></i> 确认提交申请
            </button>
        </form>
        
        <div class="info-box">
            <p><i class="fas fa-info-circle"></i> 提交申请后，系统将自动通知管理员审核</p>
            <p><i class="fas fa-clock"></i> 审核通常需要1-2个工作日</p>
            <p><i class="fas fa-envelope"></i> 审核结果将通过短信通知您</p>
        </div>
    </div>
    
    <?php
    if ($act == "save_sjdengji") {
        include ("upload_pic.php");
    
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (is_uploaded_file($_FILES["upfile"]["tmp_name"])) {
                $upfile = $_FILES["upfile"];
                $name = $upfile["name"];
                $type = $upfile["type"];
                $size = $upfile["size"];
                $tmp_name = $upfile["tmp_name"];
                $error = $upfile["error"];
    
                if ($max_file_size < $size) {
                    echo "<script> layer.open({title: ['上传失败', 'background-color: #e74c3c; color:#fff;' ],content: '上传文件太大',time: 2});</script>";	
                    exit();
                }
    
                if (!in_array($type, $uptypes)) {
                    echo "<script> layer.open({title: ['上传失败', 'background-color: #e74c3c; color:#fff;' ],content: '上传文件类型不符',time: 2});</script>";	
                    exit();
                }
    
                if (!file_exists($destination_folder)) {
                    mkdir($destination_folder);
                }
    
                if (file_exists("../upload/" . $_FILES["file"]["name"])) {
                }
                else {
                    move_uploaded_file($_FILES["file"]["tmp_name"], "../upload/" . $_FILES["file"]["name"]);
                }
    
                $pinfo = pathinfo($name);
                $ftype = $pinfo["extension"];
                $destination = $destination_folder . time() . "." . $ftype;
                if (file_exists($destination) && ($overwrite != true)) {
                    echo "<script> layer.open({title: ['上传失败', 'background-color: #e74c3c; color:#fff;' ],content: '同名的文件已经存在',time: 2});</script>";	
                    exit();
                }
    
                if (!move_uploaded_file($tmp_name, $destination)) {
                    echo "<script> layer.open({title: ['上传失败', 'background-color: #e74c3c; color:#fff;' ],content: '移动文件出错',time: 2});</script>";	
                    exit();
                }
    
                $pinfo = pathinfo($destination);
                $fname = $pinfo[basename];
    
                if ($watermark == 1) {
                    $iinfo = getimagesize($destination, $iinfo);
                    $nimage = imagecreatetruecolor($image_size[0], $image_size[1]);
                    $white = imagecolorallocate($nimage, 255, 255, 255);
                    $black = imagecolorallocate($nimage, 0, 0, 0);
                    $red = imagecolorallocate($nimage, 255, 0, 0);
                    imagefill($nimage, 0, 0, $white);
    
                    switch ($iinfo[2]) {
                    case 1:
                        $simage = imagecreatefromgif($destination);
                        break;
    
                    case 2:
                        $simage = imagecreatefromjpeg($destination);
                        break;
    
                    case 3:
                        $simage = imagecreatefrompng($destination);
                        break;
    
                    case 6:
                        $simage = imagecreatefromwbmp($destination);
                        break;
    
                    default:
                        exit("不支持的文件类型");
                        exit();
                    }
    
                    imagecopy($nimage, $simage, 0, 0, 0, 0, $image_size[0], $image_size[1]);
                    imagefilledrectangle($nimage, 1, $image_size[1] - 15, 80, $image_size[1], $white);
    
                    switch ($watertype) {
                    case 1:
                        imagestring($nimage, 2, 3, $image_size[1] - 15, $waterstring, $black);
                        break;
    
                    case 2:
                        $simage1 = imagecreatefromgif("xplore.gif");
                        imagecopy($nimage, $simage1, 0, 0, 0, 0, 85, 15);
                        imagedestroy($simage1);
                        break;
                    }
    
                    switch ($iinfo[2]) {
                    case 1:
                        imagejpeg($nimage, $destination);
                        break;
    
                    case 2:
                        imagejpeg($nimage, $destination);
                        break;
    
                    case 3:
                        imagepng($nimage, $destination);
                        break;
    
                    case 6:
                        imagewbmp($nimage, $destination);
                        break;
                    }
    
                    imagedestroy($nimage);
                    imagedestroy($simage);
                }
            }
        }	
      
        $dkpic = $destination_folder . $fname;
        $sqdengji = trim($_REQUEST["sqdengji"]);
        $sqtime = date("y-m-d h:i:s");
        $agentid = trim($_REQUEST["agentid"]);
        $sql = "update tgs_agent set sqdengji = '" . $sqdengji . "',sqtime = '" . $sqtime . "',dkpic = '" . $dkpic . "' where id='$cid' limit 1";
        mysql_query($sql);
        
        ////获取选择的代理级别，以便短信模板调用显示
        $sqsql = "select * from tgs_dljb where id='$sqdengji' limit 1";
        $sq_dj = mysql_query($sqsql);
        $sq_arr = mysql_fetch_array($sq_dj);
        $mydljb = $sq_arr['dljb'];
        
        ///短信通知开始，调用阿里大于短信
        if($sjphone == ""){$sjphone = $cf['admin_phone'];}		
        $demo = new SmsDemo(
            $cf['sms_user'],
            $cf['sms_key']
        );
        $response = $demo->sendSms(
            $cf['sms_qm'], // 短信签名
            $cf['sms_mb_txsh'], // 短信模板编号
            $sjphone, // 短信接收者
            Array(  // 短信模板中字段的值
                "name"=> $name,
                "phone"=> $phone,
                "sjdl"=> $mysjdl,
                "dljb"=> $mydljb,
                "dlbh"=> $agentid,
                "weixin"=>$weixin,
                "product"=>$myproduct,
                "quyu"=>$quyu,
                "kssj"=>$addtime,
                "dqsj"=>$jietime,
                "sfz"=>$idcard,
                "qq"=>$qq
            ),
            "123"
        );
        $response = $demo->queryDetails(
            $sjphone,  // phoneNumbers 电话号码
            date("Y-m-d"), // sendDate 发送时间
            10, // pageSize 分页大小
            1 // currentPage 当前页码
            // "abcd" // bizId 短信发送流水号，选填
        );
        ////短信发送完成。
        
        echo "<script> 
            layer.open({
                title: ['申请成功', 'background-color: #28a745; color:#fff;'],
                content: '您的等级提升申请已提交成功，请等待审核。审核结果将通过短信通知您。',
                time: 5000,
                skin: 'success-notify',
                btn: ['确定']
            });
        </script>";	
    }
    ?>   
    
    <script>
        // 文件上传样式反馈
        document.getElementById('fileField').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '未选择文件';
            const fileLabel = document.querySelector('.file-upload-label span:first-child');
            fileLabel.textContent = fileName;
            fileLabel.style.color = '#4361ee';
            fileLabel.style.fontWeight = '500';
            
            // 添加成功反馈
            document.querySelector('.file-upload-label').style.borderColor = '#28a745';
            document.querySelector('.file-upload-label').style.backgroundColor = '#e8f5e9';
            document.querySelector('.file-upload-label i').style.color = '#28a745';
        });
        
        // 提交按钮点击效果
        document.getElementById('tj').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 提交中...';
            this.disabled = true;
        });
    </script>
</body>
</html>