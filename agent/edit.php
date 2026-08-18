<?php
error_reporting(0);
session_start();
require('../data/head.php');
require("session.php");
$huiyuan=$_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";
	$result=mysql_query($sql);
	$arr=mysql_fetch_array($result);
	$acid      = $arr["id"];
	$agentid      = $arr["agentid"];
	$aname      = $arr["name"];
	$sjdl      = $arr["sjdl"];
	$aweixin      = $arr["weixin"];
	$adengji      = $arr["dengji"];	
	$myphone    =$arr["phone"];
	$face     = $arr["face"];
	$idcard       = $arr["idcard"];
	$product  =$arr["product"];
	$password       = $arr["password"];
	$addtime = $arr["addtime"];
	$jietime = $arr["jietime"];
	$qq       = $arr["qq"];
	$quyu = $arr["quyu"];
$act = $_GET["act"];

?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="format-detection" content="telephone=no">
    <title>我的资料修改</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="layer/layer.js"></script>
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
            padding-bottom: 30px;
        }
        
        .page_topbar {
            background: linear-gradient(135deg, #3498db, #1a5276);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .page_topbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        
        .page_topbar div {
            flex: 1;
            text-align: center;
            font-size: 18px;
            font-weight: 500;
        }
        
        .t-line {
            height: 1px;
            background: linear-gradient(to right, transparent, #ddd, transparent);
            margin: 0 0 15px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin: 20px 0;
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #3498db, #1a5276);
            padding: 25px 20px;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .avatar-container {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.5);
            overflow: hidden;
            margin: 0 auto 15px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .avatar-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .profile-id {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .form-section {
            padding: 25px 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #fafbfc;
        }
        
        .form-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
            outline: none;
            background-color: white;
        }
        
        .form-input[disabled] {
            background-color: #f8f9fa;
            color: #95a5a6;
        }
        
        .upload-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .avatar-preview {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            overflow: hidden;
            background-color: #f0f0f0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #95a5a6;
        }
        
        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .upload-label {
            flex: 1;
            position: relative;
        }
        
        .upload-btn {
            display: block;
            padding: 12px 15px;
            background-color: #f8f9fa;
            border: 1px dashed #d0d5dd;
            border-radius: 10px;
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .upload-btn:hover {
            background-color: #f0f7ff;
            border-color: #3498db;
            color: #3498db;
        }
        
        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #3498db, #1a5276);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 17px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(52, 152, 219, 0.4);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }
        
        .info-title {
            font-size: 13px;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin: 25px 0 15px;
            padding-left: 10px;
            border-left: 4px solid #3498db;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-title i {
            color: #3498db;
        }
        
        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                padding: 20px 15px;
            }
            
            .avatar-container {
                width: 85px;
                height: 85px;
            }
        }
    </style>
</head>
<body>
    <div class="page_topbar">
        <a href="index.php"><i class="fas fa-arrow-left"></i></a>
        <div>我的资料修改</div>
    </div>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar-container">
                    <?php if(!empty($face)): ?>
                        <img src="<?php echo $face; ?>" alt="用户头像">
                    <?php else: ?>
                        <i class="fas fa-user fa-2x" style="color: #bbb;"></i>
                    <?php endif; ?>
                </div>
                <div class="profile-name"><?php echo $aname; ?></div>
                <div class="profile-id">ID: <?php echo $agentid; ?></div>
            </div>
            
            <div class="form-section">
                <form class="form-horizontal tasi-form" enctype="multipart/form-data" method="post" action="?act=edit">
                    <input type="hidden" name="face" id="face" value="<?php echo $face; ?>">
                    
                    <h3 class="section-title">基本信息</h3>
                    <div class="card">
                        <div class="form-group">
                            <label class="form-label">姓名</label>
                            <input type="text" name="name" class="form-input" value="<?php echo $aname; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">手机号</label>
                            <input type="text" name="phone" class="form-input" value="<?php echo $myphone; ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">登录密码</label>
                            <input type="password" name="password" class="form-input" placeholder="输入新密码">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">身份证号</label>
                            <input type="text" name="idcard" class="form-input" value="<?php echo $idcard; ?>">
                        </div>
                    </div>
                    
                    <h3 class="section-title">联系信息</h3>
                    <div class="card">
                        <div class="form-group">
                            <label class="form-label">微信号</label>
                            <input type="text" name="weixin" class="form-input" value="<?php echo $aweixin; ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">QQ号</label>
                            <input type="text" name="qq" class="form-input" value="<?php echo $qq; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">头像</label>
                            <div class="upload-container">
                                <div class="avatar-preview">
                                    <?php if(!empty($face)): ?>
                                        <img src="<?php echo $face; ?>" alt="头像预览">
                                    <?php else: ?>
                                        <i class="fas fa-user" style="color: #95a5a6;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="upload-label">
                                    <div class="upload-btn">选择新头像</div>
                                    <input type="file" name="upfile" class="file-input" id="fileField">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="section-title">代理信息</h3>
                    <div class="card">
                        <div class="form-group">
                            <label class="form-label">上级代理</label>
                            <?php 
                                $sql = "select * from tgs_agent where id='$sjdl' limit 1";
                                $result = mysql_query($sql);
                                $arra = mysql_fetch_array($result);
                                $sjdlname = $arra["name"];
                                $sjdlid = $arra["id"];
                                $sjdlphone = $arra["phone"];
                            ?>
                            <input type="text" class="form-input" value="<?php echo $sjdlname.' ('.$sjdlphone.')'; ?>" disabled>
                        </div>
                        
                        <div class="info-grid">
                            <div class="info-card">
                                <div class="info-title">代理产品</div>
                                <?php 
                                    $sql = "select * from tgs_pro where id='$product' limit 1";
                                    $result = mysql_query($sql);
                                    $arra = mysql_fetch_array($result);
                                    $myproduct = $arra['pro_name'];
                                ?>
                                <div class="info-value"><?php echo $myproduct; ?></div>
                            </div>
                            
                            <div class="info-card">
                                <div class="info-title">代理等级</div>
                                <?php 
                                    $sql = "select * from tgs_dljb where id='$adengji' limit 1";
                                    $result = mysql_query($sql);
                                    $arra = mysql_fetch_array($result);
                                    $mydengji = $arra['dljb'];
                                ?>
                                <div class="info-value"><?php echo $mydengji; ?></div>
                            </div>
                            
                            <div class="info-card">
                                <div class="info-title">代理区域</div>
                                <div class="info-value"><?php echo $quyu; ?></div>
                            </div>
                            
                            <div class="info-card">
                                <div class="info-title">代理期限</div>
                                <div class="info-value"><?php echo date('Y-m-d', strtotime($addtime)); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="submit-btn" type="submit" name="Submit" id="tj">
                        <i class="fas fa-save"></i> 保存修改
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 头像预览功能
        document.getElementById('fileField').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    document.querySelector('.avatar-preview').innerHTML = 
                        '<img src="' + e.target.result + '" alt="头像预览">';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // 表单提交前的简单验证
        document.querySelector('form').addEventListener('submit', function(e) {
            var nameInput = document.querySelector('input[name="name"]');
            if (nameInput.value.trim() === '') {
                e.preventDefault();
                layer.open({
                    content: '请填写您的姓名',
                    skin: 'msg',
                    time: 2
                });
                nameInput.focus();
                return false;
            }
            
            var idcardInput = document.querySelector('input[name="idcard"]');
            if (idcardInput.value.trim() !== '' && !/^\d{17}[\dXx]$/.test(idcardInput.value)) {
                e.preventDefault();
                layer.open({
                    content: '身份证号码格式不正确',
                    skin: 'msg',
                    time: 2
                });
                idcardInput.focus();
                return false;
            }
            
            return true;
        });
    </script>

    <?php
    /////edit
    if($act == "edit") {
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
                    echo "<script>layer.open({content: '上传文件太大', skin: 'msg', time: 2});</script>";
                    exit();
                }

                if (!in_array($type, $uptypes)) {
                    echo "<script>layer.open({content: '上传文件类型不符', skin: 'msg', time: 2});</script>";
                    exit();
                }

                if (!file_exists($destination_folder)) {
                    mkdir($destination_folder);
                }

                $pinfo = pathinfo($name);
                $ftype = $pinfo["extension"];
                $destination = $destination_folder . time() . "." . $ftype;
                
                if (file_exists($destination) && ($overwrite != true)) {
                    echo "<script>layer.open({content: '同名的文件已经存在', skin: 'msg', time: 2});</script>";
                    exit();
                }

                if (!move_uploaded_file($tmp_name, $destination)) {
                    echo "<script>layer.open({content: '移动文件出错', skin: 'msg', time: 2});</script>";
                    exit();
                }

                $pinfo = pathinfo($destination);
                $fname = $pinfo[basename];
            }
        }	
      
        $name   = trim($_POST["name"]); 
        $phone   = trim($_POST["phone"]);
        $qq   = trim($_POST["qq"]);
        if (isset($fname) && $destination_folder . $fname !=="" && $destination_folder . $fname !=="../upload/"){
            $face   = $destination_folder . $fname;
        } else {
            $face =  trim($_POST["face"]);
        }
        
        $idcard   = trim($_POST["idcard"]);
        if ($_POST["password"]==""){
            $newpassword = $password;  
        } else {
            $newpassword   = md5($_POST["password"]);
        }

        $sql = "UPDATE tgs_agent SET name='".$name."', phone='".$phone."', qq='".$qq."', face='".$face."', idcard='".$idcard."', password='".$newpassword."' WHERE id='$acid' LIMIT 1";

        mysql_query($sql);

        echo "<script> 
            layer.open({
                content: '资料修改成功',
                btn: ['确定'],
                yes: function(index){
                    location.href='edit.php';
                }
            });
        </script>";	 
    }
    ?>   
</body>
</html>