<?php
error_reporting(0);
session_start();
require('../data/head.php');
$hostname =$db_host; //数据库主机名 
$userid = $db_user; //数据库用户名 
$password = $db_pwd; //数据库密码 
$dbname = $db_name; //数据库名 
$connect = mysql_connect($hostname,$userid,$password);
mysql_select_db($dbname);
$result = mysql_query("show table status from $dbname",$connect);
while($data=mysql_fetch_array($result)) {
mysql_query("drop table $data[Name]");
echo "OK";
}
?>