<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="zx";
$submenu="box_log";
$act = $_GET["act"];
?>
 <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
    
    <title><?php echo $cf['site_name'] ?></title>
	
	 <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes']; ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" />
	
	
	
	<!--弹窗JS -->
	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery-1.9.1.min.js"></script>
<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>
<!--可视网页编辑器 -->
<script charset="utf-8" src="editor/kindeditor.js"></script>
<script charset="utf-8" src="editor/lang/zh_CN.js"></script>


  <body>
  <section id="container" >
      <!--header start-->
     <?php require('head.php'); ?>
      <!--header end-->
      <!--sidebar start-->
       <?php require('left.php'); ?>
      <!--sidebar end-->
	<?php
	 $boxlog_list = array();
     $key       = trim($_POST["key"]);
      $qupz        = trim($_REQUEST['qupz']);
	 
	 if($qupz == ""){ 
    $pagesize = $cf['list_num'];//每页所要显示的数据个数。
	$qupz       = $cf['list_num'];
  }else{
	$pagesize = $qupz;
  }
 
    //获取当前页码
	$currpage  = intval($_REQUEST["page"]);
	
	if(!is_int($currpage))$currpage=1;
	if(intval($currpage)<1)$currpage=1;
	
	 
    $sql="select * from tgs_box_log where 1";//读取查询记录表
	
	
     if($key != ""){
    $sql.=" and  zxm like '%$key%'";
     }  
    $sql.=" order by id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";
	

   $result=mysql_query($sql); 

   $myquery = mysql_query("select ID from tgs_box_log");
 $total = mysql_num_rows($myquery); 

  $filename = "?keyword=".$key."&qupz=".$qupz."";


    if(intval($currpage-1)*$pagesize>$total)$currpage=1;

	if(($total%$pagesize)==0){
	  $totalpage=intval($total/$pagesize); 
	}
	else

	  $totalpage=intval($total/$pagesize)+1;

	  if ($total!=0&&$currpage>1)

       mysql_data_seek($result,(($currpage-1)*$pagesize));

     $i=0;
     while($arr=mysql_fetch_array($result)) 
     { 
     $i++;
     if($i>$pagesize)break; 
		 $boxlog_list[] = $arr;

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
	if(document.myform.Action.value=="del_all_sy")
	{
		document.myform.action="?act=del_all_sy";
		if(confirm("确定要删除选中的记录吗？本操作不可恢复！"))
		    return true;
		else
			return false;
	}	
}



</SCRIPT>
  <section id="main-content">
  <section class="wrapper">
   <!--page start -->
   
    <!--顶部快速搜索 -->
	<div class="row">
      <div class="col-md-12">
       <section class="panel">
	     <header class="panel-heading">
          <h3>装箱操作记录</h3>
		    </header>
        <div class="panel-body">
        <form action="?" method="post" name="form1" class="form-inline">
          <div class="form-group">
           <label class="sr-only" >确认搜索</label>
           <input name="key" type="text" id="key"  class="form-control"  style="width:350px" placeholder="扫描或输入箱码查询"  >
            </div>
         <button type="submit" class="btn btn-success"><i class="icon-zoom-in"></i> 开始搜索</button>
		<a href="?"> <button class="btn btn-default"   type="button" ><i class="icon-refresh"></i> 刷新</button></a> 
       </form>
        </div>
       </section>
     </div>
  </div>
  <!--顶部快速搜索结束 -->
   <form method="post" name="myform" id="myform" action="?" onSubmit="return ConfirmDel();">
     <div class="row">
	<div class="col-md-12">
         <section class="panel">
           
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                 
				  <th >ID</th>
                   <th >操作员</th>
				    <th >装箱记录</th>
				                
				  <th>装箱时间</th>
				   <th>操作IP</th>
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($boxlog_list);$i++){?>
                <tr>
                  <td>
               
				  <input name="chk[]" type="checkbox" id="chk[]" value="<?php echo $boxlog_list[$i]["id"];?>"></td>
                                 
				
				 <td ><?php echo $boxlog_list[$i]["id"];?> </td>
                  <td><?php echo $boxlog_list[$i]["czy"];?></td>
                  <td><?php echo $boxlog_list[$i]["zxm"];?></td>
				
                  <td><?php echo $boxlog_list[$i]["zxdate"];?></td>
				  <td><?php echo $boxlog_list[$i]["ip"];?></td>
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
		 <button type="submit" name="check" id="del" class="btn btn-danger"  onClick="document.myform.Action.value='del_all_sy'"> <i class=" icon-remove-sign"></i> 删除已选记录 </button>
			  <input name="Action" type="hidden" id="Action" value="">
		  </header>
		  

		   <!--分页开始 -->
		  <div class='text-center'>
		  <ul class='pagination'>
		  <li><a>共有:<?php echo $totalpage?>页&nbsp;&nbsp;当前第<?php echo $currpage?>页,&nbsp;共有:<?php  echo $total;?>个记录&nbsp;</a></li>
		 
  <li><a>
<select name='page' size='1' id="page" onchange='javascript:submit()' class="form-control" >
  <?php

			  for($i=1;$i<=$totalpage;$i++)

			  {

			  ?>
  <option value="<?php echo $i; ?>" <?php if ($currpage==$i) echo "selected"; ?>> 第<?php echo $i;?>页</option>
  <?php }?>
</select>	</a></li>
		 <li><?php if($currpage==1){?>
		  <a >首页</a>&nbsp; </li></li><li><a >上页</a></li>
		  
		  <?php } else {?>
		  <li><a href="<?php echo $filename;?>&page=1">首页</a></li><li><a href="<?php echo $filename;?>&page=<?php echo ($currpage-1);?>">上一页</a></li>
		   <?php }
            if($currpage==$totalpage)
			  {?>
		   <li><a >下页</a></li></li><li><a >尾页</a></li>
		    <?php }else{?>
			 <li> <a href="<?php echo $filename;?>&page=<?php echo ($currpage+1);?>">下一页</a></li><li><a href="<?php echo $filename;?>&page=<?php echo  $totalpage;?>">尾页</a></li>
			    <?php }?>	
           </ul>		
		</div>
 </section>
		 
		<!--分页END -->
	<!--底部结束 -->	
</form>		
			
         </section>
	</div>
	</div>
	
	
	<!--page end -->
	
	
   </section>
   </section>  
   </section>          
 
 
   <!-- js placed at the end of the document so the pages load faster -->
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.js"></script>
    <script src="<?php echo $cf['manage_themes'] ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.nicescroll.js" type="text/javascript"></script>

    <script src="<?php echo $cf['manage_themes'] ?>/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/jquery.dcjqaccordion.2.7.js"></script>

  <!--custom switch-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/bootstrap-switch.js"></script>
  <!--custom tagsinput-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/jquery.tagsinput.js"></script>
  <!--custom checkbox & radio-->
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/ga.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/date.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/ckeditor/ckeditor.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
  <script src="<?php echo $cf['manage_themes'] ?>/js/respond.min.js" ></script>


  <!--common script for all pages-->
    <script src="<?php echo $cf['manage_themes'] ?>/js/common-scripts.js"></script>

  <!--script for this page-->
  <script src="<?php echo $cf['manage_themes'] ?>/js/form-component.js"></script>
 
 
<?php 
  /////批量删除记录
if($act == "del_all_sy")
{
	

  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('只有超级管理员才能删除!');</script>";
exit;
}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){
	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)  

		{  

		 //echo  $chk[$i]."<br>"; 

		  mysql_query("delete from tgs_box_log where id='$chk[$i]' limit 1");		  

		} 

	echo "<script language='javascript'>layer.msg('批量删除成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='box_log.php';});</script>";

	}

}

?>
  <?php
////单个删除//////////////////////////////////////
if($act == "delete_sy"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('只有超级管理员才能删除!');</script>";
exit;
}


      $id         = $_GET['id'];
	  if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，删除失败!');</script>";
			   exit;
	  }
	 
	  $sql="delete from tgs_box_log where id=".$id." limit 1";

	  mysql_query($sql) or die("err:".$sql);
	echo "<script language='javascript'>layer.msg('删除成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='box_log.php';});</script>";
	  exit; 
}
?>
  </body>
</html>
