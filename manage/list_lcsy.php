<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="lcgl";
$submenu="list_lcsy";
$act = $_GET["act"];
$ew80 = $_REQUEST["ew80"];

?>
 <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
   
    <title><?php echo $cf['site_name']; ?></title>
	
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
</head>

  <body>
  <section id="container" >
      <!--header start-->
     <?php require('head.php'); ?>
      <!--header end-->
      <!--sidebar start-->
       <?php require('left.php'); ?>
      <!--sidebar end-->
	<?php
	
	 $lc_list = array();
	 $txm = trim($_REQUEST['txm']);	
	 
	 $qupz        = trim($_REQUEST['qupz']); 
///获取每页数量
if($qupz == ""){
$pagesize = $cf['list_num'];//每页所要显示的数据个数。
$qupz = $cf['list_num'];
 }else{
$pagesize = $qupz;
}
	 
    if(!is_int($currpage))

	$currpage=1;

	if(intval($currpage)<1)$currpage=1;
	 
	 
    $sql="select * from tgs_lc where 1";//读取查询记录表
     if($txm != ""){
    $sql.=" and  txm like '%$txm%'";
     } 
 
    $sql.=" order by id desc  limit ".($currpage-1)*$pagesize.",".$pagesize."";

   $result=mysql_query($sql); 

   

 $myquery = mysql_query("select ID from tgs_lc");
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
		 $lc_list[] = $arr;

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
	if(document.myform.Action.value=="del_all")
	{
		document.myform.action="?act=del_all";
		if(confirm("删除后将不可恢复，如果想暂时不显示，可修改成状态为隐藏！"))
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
        <div class="panel-body">
        <form action="?" method="post" name="form1" class="form-inline">
		
          <div class="form-group">
           <label class="sr-only" >条形码</label>          
		   <input type="text" name="txm"  class="form-control"   style="width:400px;"  placeholder="录入或扫码条形码"/>		   
            </div>
			<div class="form-group">
          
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
            <header class="panel-heading">
          <h4>流程记录列表</h4>
		    </header>
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                 
                
				   <th >流程记录</th>
				   
                  <th>负责人</th>	
  <th>物流码</th>				  
				  <th>操作员</th>
                  <th>录入时间</th>
				   <th>状态</th>
				  <th>操作</th>
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($lc_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php echo $lc_list[$i]["id"];?>"></td>
                  <td>
				    <div class="activity  blue" style="width:60px;"> <span > &nbsp;<i class=" icon-time"></i>&nbsp;</span>  </div>
				   <?php  $sql = "select * from tgs_lcfl  where id=".$lc_list[$i]["lcid"]."   limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $lcname  = $arr['lcname'];
 ?> 
 <span class="green"><b><?php echo $lcname;?></b></span>
				  <br>
				  
	<?php 
	$lcsm = $lc_list[$i]["lcsm"];
	$lcsmzs = strlen($lc_list[$i]["lcsm"]);
if($lcsmzs>30){

	?>
				  <div data-original-title="流程记录详情" data-content="<?php echo $lc_list[$i]["lcsm"];?>" data-placement="top" data-trigger="hover" class="popovers">
				  <p class="help-block"><?php echo substr($lcsm,0,30)."...";?></p>
<?php }else { ?>
				   <p class="help-block"><?php echo $lcsm;?></p>
				  <?php }?>
				   
				  </div>
				  
				  
				  </td>
				    <td > <?php echo $lc_list[$i]["zrr"];?></td>
                  <td >
				<span onclick="lclist<?php echo $lc_list[$i]["id"];?>()" class="ew80_ontext "><?php echo $lc_list[$i]["txm"];?>  </span>
				  
				  </td>
 <script>
				  
				  function lclist<?php echo $lc_list[$i]["id"];?>(){
layer.open({
  type: 2,
  title: '流程记录列表预览',
  skin: 'layui-layer-rim', //加上边框
  area: ['460px', '600px'], //宽高
  content: "view_lc.php?act=view&txm=<?php echo $lc_list[$i]["txm"];?>"
});  
				  }
</script>
                
                  <td><?php echo $lc_list[$i]["czy"];?></td>
				  <td><?php echo $lc_list[$i]["czdate"];?></td>
				  <td><?php if($lc_list[$i]["zt"]=="yes"){echo "<span class=green><i class=icon-ok></i> 显示中</span>";}else{echo "<span class=red><i class=icon-remove-sign></i> 已隐藏</span> ";}?></td>
				  
				  <td><a href="edit_lcsy.php?act=edit&id=<?php echo $lc_list[$i]["id"];?>" class="label label-success label-mini" ><i class="icon-ok"></i> 编辑</a>
				  
				     <span  class="label label-danger label-mini  ew80_ontext" onclick ="del<?php echo $lc_list[$i]["id"];?>()"> <i class=" icon-remove-sign"></i> 删除</span>  
                    
<script>
 //询问框
function del<?php echo $lc_list[$i]["id"];?>(){

layer.confirm('真的要删除吗？删除后将无法恢复!<br>如果想暂时不显示，可修改状态为隐藏！', {
  btn: ['确认','取消'] //按钮
}, function(){
 location.href='?act=delete&id=<?php echo $lc_list[$i]["id"];?>'
}, function(){
  
});

 }
</script>

					 </td>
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
		 <button type="submit" name="check" id="del" class="btn btn-danger"  onClick="document.myform.Action.value='del_all'"> <i class=" icon-remove-sign"></i> 删除已选 </button>
			  <input name="Action" type="hidden" id="Action" value="">
		  </header>
		  

		   <!--分页开始 -->
		  <div class='text-center'>
		  <ul class='pagination'>
		  <li><a>共有:<?php echo $totalpage;?>页&nbsp;&nbsp;当前第<?php echo $currpage;?>页,&nbsp;共有:<?php  echo $total;?>个记录&nbsp;</a></li>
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
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.nicescroll.js" type="text/javascript"></script>

    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/js/jquery.dcjqaccordion.2.7.js"></script>

  <!--custom switch-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/bootstrap-switch.js"></script>
  <!--custom tagsinput-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.tagsinput.js"></script>
  <!--custom checkbox & radio-->
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/js/ga.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/date.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/ckeditor/ckeditor.js"></script>

  <script type="text/javascript" src="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
  <script src="<?php echo $cf['manage_themes']; ?>/js/respond.min.js" ></script>


  <!--common script for all pages-->
    <script src="<?php echo $cf['manage_themes']; ?>/js/common-scripts.js"></script>

  <!--script for this page-->
  <script src="<?php echo $cf['manage_themes']; ?>/js/form-component.js"></script>
 
 
<?php 
  /////批量删除查询记录
if($act == "del_all")
{
	

  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){
	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)  

		{  

		 //echo  $chk[$i]."<br>"; 

		  mysql_query("delete from tgs_lc where id='$chk[$i]' limit 1");		  

		} 

		echo "<script language='javascript'>layer.msg('批量删除成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_lcsy.php';});</script>";

	}

}

?>
  <?php
////单个删除//////////////////////////////////////
if($act == "delete"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}


      $id         = $_GET['id'];
	  if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，删除失败!');</script>";
			   exit;
	  }
	 
	  $sql="delete from tgs_lc where id=".$id." limit 1";

	  mysql_query($sql) or die("err:".$sql);
	echo "<script language='javascript'>layer.msg('删除成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_lcsy.php';});</script>";
	exit; 
}
?>
  </body>
</html>
