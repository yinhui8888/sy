<?php
/***************
鼠标拖动事件后台处理程序
****************/
error_reporting(0);
session_start();
require('../data/head.php');
require("../data/session.php");

$id=$_GET['id'];
$x=$_GET['x'];
$y=$_GET['y'];
$count=$_GET['count'];
//--------------要执行的SQL语句
$sql="update tgs_zszdcs  set xzd='$x',yzd='$y',zzhou='$count' where id='$id'";
//--------------进行资料库的查询
$result=mysql_query($sql);

?>