<?php
error_reporting(0);
session_start();
require "../data/head.php";
require "../data/session.php";
$sidmenu = "cx_list";
?>
<meta charset="utf-8">
<meta name="renderer" content="webkit|ie-comp|ie-stand">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?php
echo $cf["page_desc"];
?>">
<meta name="author" content="Mosaddek">
<meta name="keyword" content="";
echo $cf["page_keywords"];
?>">
<link rel="shortcut icon" href="../favicon.png">
<title><?php
echo $cf["site_name"];
?></title>
<!-- Bootstrap core CSS -->
<link href="<?php
echo $cf["manage_themes"];
?>/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php
echo $cf["manage_themes"];
?>/css/bootstrap-reset.css" rel="stylesheet">
<!--external css-->
<link href="<?php
echo $cf["manage_themes"];
?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-datepicker/css/datepicker.css" />
<link rel="stylesheet" type="text/css" href="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
<link rel="stylesheet" type="text/css" href="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-daterangepicker/daterangepicker.css" />
<!-- Custom styles for this template -->
<link href="<?php
echo $cf["manage_themes"];
?>/css/style.css" rel="stylesheet">
<link href="<?php
echo $cf["manage_themes"];
?>/css/style-responsive.css" rel="stylesheet" />
<!--弹窗JS --><script src="<?php
echo $cf["manage_themes"];
?>/layer/jquery-1.9.1.min.js"></script><script src="<?php
echo $cf["manage_themes"];
?>/layer/layer.js"></script>
</head><body>
<?php
$act = $_GET["act"];

if ($act == "cdl") {
	$submenu = "cdl";
	?>
    <section id="container" >
    <?php
  require "head.php";
  require "left.php";
  ?>
  <section id="main-content">
        <section class="wrapper"> 
        <?php
      $dlcx_list = array();
      $key = trim($_POST["key"]);
      $qupz = trim($_REQUEST["qupz"]);
      $sql = "select * from tgs_hisagent  where 1=1";
      
      if ($key != "") {
      $sql .= " and  keyword like '%$key%'";
      }
      
      $sql .= " order by id desc";
      $result = mysql_query($sql);
      
      if ($qupz == "") {
      $pagesize = $cf["list_num"];
      $qupz = $cf["list_num"];
      }
      else {
      $pagesize = $qupz;
      }
      
      $total = mysql_num_rows($result);
      $filename = "?act=cdl&keyword=" . $key . "&qupz=" . $qupz . "";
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
      
      $dlcx_list[] = $arr;
      }
      
     ?>
	  <SCRIPT language="javascript">

function CheckAll(form)

  {

  for (var i=0;i<form.elements.length;i++)

    {

    var e = form.elements[i];

    if (e.Name != "chkAll"&&e.disabled==false)

       e.checked = form.chkAll.checked;

    }

  }

function CheckAll2(form)

  {

  for (var i=0;i<form.elements.length;i++)

    {

    var e = form.elements[i];

    if (e.Name != "chkAll2"&&e.disabled==false)

       e.checked = form.chkAll2.checked;

    }

  }  

  

function ConfirmDel()

{

  if(document.myform.Action.value=="delete_history")

  {

    document.myform.action="?act=delete_history";

    if(confirm("确定要删除选中的记录吗？本操作不可恢复！"))

        return true;

    else

      return false;

  } 

}



</SCRIPT> <!--page start --> <!--顶部快速搜索 -->
      <div class="row">
            <div class="col-md-12">
          <section class="panel">
                <div class="panel-body">
              <form action="?act=cdl" method="post" name="form1" class="form-inline">
                    <div class="form-group">
                  <label class="sr-only" >确认搜索</label>
                  <input name="key" type="text" id="key"  class="form-control"  style="width:350px" placeholder="请输入关键词"  >
                </div>
                    <button type="submit" class="btn btn-success"><i class="icon-zoom-in"></i> 开始搜索</button>
                  </form>
            </div>
              </section>
        </div>
          </div>
      <!--顶部快速搜索结束 -->
      <form method="post" name="myform" id="myform" action="?act=cdl" onSubmit="return ConfirmDel();">
            <div class="row">
            <div class="col-md-12">
            <section class="panel">
            <header class="panel-heading">
          <button  name="check"  type="submit" class="btn btn-danger" onClick="document.myform.Action.value='delete_history'"> <i class="icon-remove-sign"></i> 删除选定记录</button>
          <a href="?act=delete_jl" class="btn btn-danger"  > <i class=" icon-remove-sign"></i> 全部清空 </a> </header>
            <table class="table table-striped table-advance table-hover">
          <thead>
                <tr>
              <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)">&nbsp;全选</th>
              <th >ID</th>
              <th>关键 词</th>
              <th>查询时间</th>
              <th>查询结果</th>
              <th>来源</th>
            </tr>
           
              <?php
          
          for ($i = 0; $i < count($dlcx_list); $i++) {
          ?>
          <tr>
                <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php
		echo $dlcx_list[$i]["id"];
		?>"></td>
                <td><?php
              echo $dlcx_list[$i]["id"];
              ?></td>
                <td ><?php
              echo $dlcx_list[$i]["keyword"];
              ?></td>
                <td ><?php
              echo $dlcx_list[$i]["addtime"];
              ?></td>
                <td><?php
              $cxlist = $dlcx_list[$i]["results"];
              
              switch ($cxlist) {
              case 1:
              echo "<span class=green><i class=icon-laptop ></i> 【真】 首次查询</span>";
              break;
              
              case 2:
              echo "<span class=blue><i class=icon-laptop ></i> 【真】 非首次查询</span>";
              break;
              
              case 3:
              echo "<span class=red><i class=icon-laptop ></i> 【假】 无此防伪码</span>";
              break;
              
              case 4:
              echo "<span class=green><i class=icon-mobile-phone ></i> 【真】 首次查询</span>";
              break;
              
              case 5:
              echo "<span class=blue><i class=icon-mobile-phone ></i> 【真】 非首次查询</span>";
              break;
              
              case 6:
              echo "<span class=red><i class=icon-mobile-phone ></i> 【假】 无此防伪码</span>";
              break;
              
              case 7:
              echo "<span class=green><i class= icon-qrcode ></i> 【真】 首次查询</span>";
              break;
              
              case 8:
              echo "<span class=blue><i class= icon-qrcode ></i> 【真】 非首次查询</span>";
              break;
              
              case 9:
              echo "<span class=red><i class= icon-qrcode ></i> 【假】 无此防伪码</span>";
              break;
              
              default:
              echo "---";
			  
              }
              
              ?></td>
                <td>来自：<script src="http://int.dpool.sina.com.cn/iplookup/iplookup.php?format=js&ip=<?php
		echo $dlcx_list[$i]["addip"];
		?>"></script> <script>document.write(remote_ip_info.country + ' - ' + remote_ip_info.province + ' - ' + remote_ip_info.city);</script> IP地址： <a href="http://www.ip138.com/ips138.asp?ip=<?php
		echo $dlcx_list[$i]["addip"];
		?>" title="点击查看地区" target="_blank"><?php
              echo $dlcx_list[$i]["addip"];
              ?></a></td>
              </tr>
          <?php
          }
          
         ?>
  </tbody>
          
        </table>
            <!--底部 -->
            <div style="margin-top:10px;"></div>
            <section class="panel">
          <header class="panel-heading">
                <button  name="check"  type="submit" class="btn btn-danger" onClick="document.myform.Action.value='delete_history'"> <i class="icon-remove-sign"></i> 删除选定记录</button>
                <a href="?act=delete_jl" class="btn btn-danger"  > <i class=" icon-remove-sign"></i> 全部清空 </a>
                <input name="Action" type="hidden" id="Action" value="">
              </header>
          <!--分页开始 -->
          <div class='text-center'>
                <ul class='pagination'>
              <li><a>共有:<?php
                echo $totalpage;
                ?>页&nbsp;&nbsp;当前第<?php
                echo $currpage;
                ?>页,&nbsp;共有:<?php
                echo $total;
                ?>个记录&nbsp;</a></li>
              <li><?php
                    
                    if ($currpage == 1) {
                    ?> <a >首页</a>&nbsp; </li>
              </li>
              <li><a >上页</a></li>
              <?php
              }
              else {
              ?>
              <li><a href="<?php
		echo $filename;
		?>&page=1">首页</a></li>
              <li><a href="<?php
		echo $filename;
		?>&page=<?php
		echo $currpage - 1;
		?>">上一页</a></li>
              <?php
              }
              
              if ($currpage == $totalpage) {
              ?>
              <li><a >下页</a></li>
              </li>
              <li><a >尾页</a></li>
             <?php
              }
              else {
             ?>
              <li> <a href="<?php
		echo $filename;
		echo "&page=";
		echo $currpage + 1;
		?>">下一页</a></li>
              <li><a href="<?php
		echo $filename;
		echo "&page=";
		echo $totalpage;
		?>">尾页</a></li>
              <?php
              }
              
            ?>
            </ul>
              </div>
        </section>
            <!--分页END --><!--底部结束 -->
          </form>
    </section>
        </div>
        </div>
        <!--page end -->
        <?php
        }
        
      ?> </section>
</section>
    </section>
    <!-- js placed at the end of the document so the pages load faster --> <script src="<?php
echo $cf["manage_themes"];
?>/js/jquery.js"></script> <script src="<?php
echo $cf["manage_themes"];
?>/js/bootstrap.min.js"></script> <script src="<?php
echo $cf["manage_themes"];
?>/js/jquery.scrollTo.min.js"></script> <script src="<?php
echo $cf["manage_themes"];
?>/js/jquery.nicescroll.js" type="text/javascript"></script> <script src="<?php
echo $cf["manage_themes"];
?>/js/jquery-ui-1.9.2.custom.min.js"></script> <script class="include" type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/js/jquery.dcjqaccordion.2.7.js"></script> <!--custom switch--> <script src="<?php
echo $cf["manage_themes"];
?>/js/bootstrap-switch.js"></script> <!--custom tagsinput--> <script src="<?php
echo $cf["manage_themes"];
?>/js/jquery.tagsinput.js"></script> <!--custom checkbox & radio--> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/js/ga.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-daterangepicker/date.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-daterangepicker/daterangepicker.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/ckeditor/ckeditor.js"></script> <script type="text/javascript" src="<?php
echo $cf["manage_themes"];
?>/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script> <script src="<?php
echo $cf["manage_themes"];
?>/js/respond.min.js" ></script> <!--common script for all pages--> <script src="<?php
echo $cf["manage_themes"];
?>/js/common-scripts.js"></script> <!--script for this page--> <script src="<?php
echo $cf["manage_themes"];
?>/js/form-component.js"></script> <?php

if ($act == "delete_history") {
	if (2 <= $glqx) {
		echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
		exit();
	}

	$chk = $_REQUEST["chk"];

	if (0 < count($chk)) {
		$countchk = count($chk);

		for ($i = 0; $i <= $countchk; $i++) {
			mysql_query("delete from tgs_hisagent where id='$chk[$i]' limit 1");
		}

		echo "<script language='javascript'>layer.msg('批量删除成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_cx_dl.php?act=cdl';});</script>";
	}
}

echo "  ";

if ($act == "delete_jl") {
	if (2 <= $glqx) {
		echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
		exit();
	}

	$sql = "delete from tgs_hisagent ";
	mysql_query($sql) || exit("err:" . $sql);
	echo "<script language='javascript'>layer.msg('全部清空成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_cx_dl.php?act=cdl';});</script>";
}

?>
</body>
</html>";