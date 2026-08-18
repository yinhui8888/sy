<?php
session_start();
if($_SESSION["agentname"]=="")//如果代理商SESSION丢失，要求重新登陆。
{
 echo "<script>location.href='login.php' ;</script>";
 exit;
}
?>
