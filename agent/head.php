<?php
error_reporting(0);
require("session.php");
require("../data/head.php");
require('../data/reader.php');
//树形获取
function get_str($id = 0) { 
    global $str; 
    $sql = "select * from tgs_agent where sjdl= $id";  
    $result = mysql_query($sql);//查询子类的分类 
    if($result && mysql_affected_rows()){//如果有子类 
      
        while ($row = mysql_fetch_array($result)) { //循环记录集
		   
            $str .= "" . $row['sjdl'] . ","; //构建字符串 
            get_str($row['id']); //调用get_str()，将记录集中的id参数传入函数中，继续查询下级 
        } 
        
    } 
    return $str; 
	
}
 //获取后台登录用户及下级以及下级代理ID

$huiyuan = $_SESSION["agentname"];
$sql="select * from tgs_agent where phone='$huiyuan' limit 1";

	$result=mysql_query($sql);
	$arr=mysql_fetch_array($result);
	$acid      = $arr["id"];
	$aac      = $acid;
	$chaxuna=get_str($aac);
	$chaxunb=1000000;
	$chaxunc ="$chaxuna$chaxunb";	
	$aname      = $arr["name"];
	$adengji      = $arr["dengji"];
	$aweixin      = $arr["weixin"];
	$adengji      = $arr["dengji"];
?>

<?php 
$sql="select * from tgs_dljb where id='$adengji' limit 1";
	$result=mysql_query($sql);
	$arr=mysql_fetch_array($result);
	$checkper      = $arr["checkper"];
	$editper      = $arr["editper"];
	$sjcheckper   =$arr["sjcheckper"];
	$delper      = $arr["delper"];
	$zxgl     = $arr2["zxgl"];	
	$fhgl     = $arr2["fhgl"];	
	$thgl     = $arr2["thgl"];	
	$lcgl     = $arr2["lcgl"];		
?>
