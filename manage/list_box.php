<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="zx";
$submenu="list_box";
$act = $_GET["act"];
$czdate = date("Y-m-d H:i:s"); 
$sql = mysql_query("SELECT * FROM  tgs_admin  where username='".$_SESSION[Adminname]."' limit 1 ");
$glyarr = mysql_fetch_array($sql);
$glyxm  = $glyarr['glyxm'];
$czy =$glyxm."[".$_SESSION[Adminname]."]";
$lcsm ="取消装箱操作";
$zxm  = "取消装箱，外箱码：".$_REQUEST['zxm'];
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
<script>
// PHP版可视编辑器
KindEditor.ready(function(K) {
        K.create('#cpms', {
                uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
				filterMode: false
        });
});
		</script>
<script>
			KindEditor.ready(function(K) {
				var editor = K.editor({
				uploadJson : 'editor/php/upload_json.php',
                fileManagerJson : 'editor/php/file_manager_json.php',
                allowFileManager : true
				});
				K('#uppic').click(function() {
					editor.loadPlugin('image', function() {
						editor.plugin.imageDialog({
							imageUrl : K('#cppic').val(),
							clickFn : function(url, title, width, height, border, align) {
								K('#cppic').val(url);
								editor.hideDialog();
							}
						});
					});
				});
							
			});
		</script>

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
	 $box_list = array();
    $txm = trim($_REQUEST['txm']);	
	$box     = trim($_REQUEST['box']);		
	
	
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
	
	 
    $sql="select * from tgs_box where zxclass='min' ";//读取查询记录表
     if($txm != ""){
    $sql.=" and  txm like '%$txm%'";
     } 
 if($box != ""){
    $sql.=" and  box like '%$box%'";
     } 
 
    $sql.=" order by id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";

   $result=mysql_query($sql); 

  
 $myquery = mysql_query("select ID from tgs_box where zxclass='min'");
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
		 $box_list[] = $arr;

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
	if(document.myform.Action.value=="del_all_cp")
	{
		document.myform.action="?act=del_all_cp";
		if(confirm("确定要批量取消选中的装箱吗？本操作不可恢复！"))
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
           <label class="sr-only" >小箱码</label>          
		   <input type="text" name="box"  class="form-control"   style="width:220px;"  placeholder="输入或扫描小箱外箱上的条码"/>		   
            </div>
			<div class="form-group">
           <label class="sr-only" >物流码</label>          
		   <input type="text" name="txm"  class="form-control"    style="width:220px;"  placeholder="输入或扫描箱内产品物流码"/>		   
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
            <header class="panel-heading">
          <h3>小箱列表
		  
		 
		  </h3>
		    </header>
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                 
                  <th>小箱条码  </th>
                  <th width="30%">箱内条码</th>
				  <th>数量</th>
				  <th>归属大箱码</th>
                  <th>装箱和发箱时间</th>
				  <th>操作</th>
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($box_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php echo $box_list[$i]["id"];?>"></td>
                
                  <td><span style="font-size:13px; color:#444;"><?php echo $box_list[$i]["box"];?></span></td>

                  <td >
				  <?php  
				
				  $txmss = explode(";",$box_list[$i]["txm"]); ///将小箱内的条形码转成数组
				  $counttxm = count($txmss);
				   for($c=0;$c<$counttxm;$c++){
				  ?>
				  
				  <span onclick="v_box<?php echo $txmss[$c];?>()" class="ew80_ontext" style="font-size:10px;"><?php echo $txmss[$c]; ?></span>
				   <span style="color:#848484;font-size:10px;">&nbsp;||&nbsp;</span>
			 
				  <script>
				  
				  function v_box<?php echo $txmss[$c];?>(){
layer.open({
  type: 2,
  title: '预览物流码<?php echo $txmss[$c];?>对应产品查询结果',
  skin: 'layui-layer-rim', //加上边框
  area: ['600px', '640px'], //宽高
  content: "../ts/test.php?txm=<?php echo $txmss[$c];?>"
});  
				  }
</script>
				 <?php }?>  
				  </td>
                  <td><span style="font-size:12px;"><?php  echo $counttxm;?></span>	</td>
				    <td>
					<?php 
						$sql2 = "select * from tgs_box  where  zxclass='big' order by id desc";
						$res2 = mysql_query($sql2);
						
     while($arr2=mysql_fetch_array($res2)) 
     { 
 
		$txtxm = explode(";",$arr2['txm']);
		if(in_array($box_list[$i]["box"],$txtxm)){	
		echo "<span style='font-size:12px; color:#444;'>".$arr2['box']."</span>";
	
	}	

	 }
				
				
				
					?>
				
				
					
					</td>
				  <td><span style="font-size:12px; color:#444;line-height:25px;"><i class=" icon-time"></i> 装箱： <?php echo $box_list[$i]["zxdate"];?><br><i class=" icon-time"></i> 发货： <?php if ($box_list[$i]["fhdate"]==""){echo "--";}else{echo $box_list[$i]["fhdate"];}?></span></td>
				   
				  
                  <td>
				  <?php if($box_list[$i]["fhdate"]!=""){?>
					   <span class="label label-primary label-mini"  >已发货</span>
					  

                         <span  class="label label-default label-mini  ew80_ontext" onclick ="del<?php echo $box_list[$i]["id"];?>()"> <i class=" icon-mail-reply-all"></i> 取消发货</span>  
                    
<script>
 //询问框
function del<?php echo $box_list[$i]["id"];?>(){

layer.confirm('真的要取消发货吗?', {
  btn: ['确认','不取消'] //按钮
}, function(){
 location.href='?act=del_fh&mybox=<?php echo $box_list[$i]["box"];?>&id=<?php echo $box_list[$i]["id"];?>'
}, function(){
  
});
 }
</script>
					  
				  <?php } else{?>
				  <a href="edit_box.php?act=edit_min&id=<?php echo $box_list[$i]["id"];?>" class="label label-success label-mini" ><i class=" icon-ellipsis-horizontal"></i> 修改</a>
                    
			    
 <span  class="label label-danger label-mini  ew80_ontext"  onclick ="del<?php echo $box_list[$i]["id"];?>()"> <i class=" icon-remove-sign"></i> 取消装箱</span>           

<script>
 //询问框
function  del<?php echo $box_list[$i]["id"];?>(){

layer.confirm('确认要取消此次装箱吗？', {
  btn: ['确认','关闭'] //按钮
}, function(){
 location.href='?act=delete_pro&zxm=<?php echo $box_list[$i]["box"];?>&id=<?php echo $box_list[$i]["id"];?>'
},

 function(){
  
});

 }
</script>

			 <?php }?>					 </td>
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
		 <button type="submit" name="check" id="del"  class="btn btn-danger"  onClick="document.myform.Action.value='del_all_cp'"> <i class=" icon-remove-sign"></i> 批量取消装箱 </button>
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
  /////批量取消装箱
if($act == "del_all_cp")
{
	

  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){
	  $countchk = count($chk);

	  
	  for($i=0;$i<$countchk;$i++)  
		{ 

		
		$all_res = mysql_query("select * from tgs_box  where id='$chk[$i]'  limit 1");///读取到条形码
		$all_arr = mysql_fetch_array($all_res);
		
		 ////检测是否已装大箱
			$ysql = "select * from tgs_box  where  zxclass='big' order by id desc";
			$yres = mysql_query($ysql);					
			while($yarr=mysql_fetch_array($yres)) 
			{ 
				$txtxm = explode(";",$yarr['txm']);
				if(in_array($all_arr['box'],$txtxm))
				{	
			echo "<script language='javascript'>layer.msg('小箱".$arr['box']."已装大箱，请先操作大箱!');</script>";
			exit;
				}	
			}	
	 ////大箱检测结束
	 
	 ////检测是否已经发过货
	 
	 if($all_arr['fhdate'] != ""){
		 
	echo "<script language='javascript'>layer.msg('取消装箱失败，产品已经发货!');</script>";
			exit;	 
	 }
	 
	 ///检测发货END
	 
	 
			$arr2 = explode(";",$all_arr['txm']);///将条形码拆分成数组
			$counttxm =count($arr2);
			
			///开始循环更新防伪码状态
			for($d=0;$d<$counttxm;$d++)
			{
			mysql_query("update tgs_code  set  zbox='no'  where  txm=".$arr2[$d]." limit 1");
            /////同步加入到流程记录
			mysql_query("insert  into  tgs_lc  set   lcid = '3' ,czy='".$czy."' ,czdate='".$czdate."',txm='".$arr2[$d]."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");	
			}

		  mysql_query("delete from tgs_box where id='$chk[$i]' limit 1");	
			
		

		////同步到装箱记录中
		mysql_query("insert  into  tgs_box_log   set  zxm='<span class=red>取消装箱，外箱码： ".$all_arr['box']."</span>',zxdate='".$czdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");		
		
	}
	
	echo "<script language='javascript'>layer.msg('装箱已被取消！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_box.php';});</script>";
		  	  
    ////如果选中的记录大于0循环结束
	}
////批量取消if结果	
}
?>
  <?php
////单箱取消
if($act == "delete_pro"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}


    $id         = $_GET['id'];
	  if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，删除失败!');</script>";
			   exit;
	  }

	
	////同步将防伪码中的装箱状态更新
	 $res = mysql_query("select * from tgs_box  where id=".$id." limit 1");///读取到条形码
	 $arr = mysql_fetch_array($res);
	 
	////检测是否已装大箱
	$ysql = "select * from tgs_box  where  zxclass='big' order by id desc";
	$yres = mysql_query($ysql);					
     while($yarr=mysql_fetch_array($yres)) 
     { 
		$txtxm = explode(";",$yarr['txm']);
		if(in_array($arr['box'],$txtxm)){	
	 echo "<script language='javascript'>layer.msg('小箱已装大箱，请先操作大箱!');</script>";
	exit;
	}	
	 }	
	 ////大箱检测结束
	 
	 $arr2 = explode(";",$arr['txm']);///将条形码拆分成数组
     $counttxm =count($arr2);
	 for($d=0;$d<$counttxm;$d++){
		 ///开始循环更新防伪码状态	 
	 mysql_query("update tgs_code  set  zbox='no'  where  txm=".$arr2[$d]." limit 1");
	 /////同步加入到流程记录
	mysql_query("insert  into  tgs_lc  set   lcid = '3' ,czy='".$czy."' ,czdate='".$czdate."',txm='".$arr2[$d]."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");	
	
  
	}
	
	
	////同步到装箱记录中
	mysql_query("insert  into  tgs_box_log   set  zxm='<span class=red>".$zxm."</span>',zxdate='".$czdate."',czy='".$czy."',ip='".$GLOBALS['tgs']['cur_ip']."'");
	 $sql="delete from tgs_box where id=".$id." limit 1";
	 mysql_query($sql) or die("err:".$sql);
	echo "<script language='javascript'>layer.msg('装箱已被取消！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_box.php';});</script>";
	
}
?>


<?php
////取消发货
if($act == "del_fh"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}


      $id         = $_GET['id'];
	  $mybox     =$_GET['mybox'];
	  $lcsm    ="取消发货，操作员:".$glyxm;
	  
	  if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，取消失败!');</script>";
			   exit;
	  }

	
	////同步将防伪码中的装箱状态更新
	 $res = mysql_query("select * from  tgs_box  where id='$id' limit 1");///读取到条形码
	 $arr = mysql_fetch_array($res);
	 
	///检测是否已装大箱
	$ysql = "select * from tgs_box  where  zxclass='big' order by id desc";
	$yres = mysql_query($ysql);					
     while($yarr=mysql_fetch_array($yres)) 
    { 
	$txtxm = explode(";",$yarr['txm']);
		if(in_array($arr['box'],$txtxm)){	
	 echo "<script language='javascript'>layer.msg('小箱已装大箱，请先操作大箱!',function(){location.href='list_box.php';});</script>";
	exit;
	}	
	 }	
	 ////大箱检测结束
	 
	 $arr2 = explode(";",$arr['txm']);///将条形码拆分成数组
     $counttxm =count($arr2);
	 for($d=0;$d<$counttxm;$d++){///开始循环更新防伪码状态
	 ////更新防伪码为未发货
	 mysql_query("update tgs_code  set  fahuo='no'  ,zd1='".$zd1."'  where  txm=".$arr2[$d]." limit 1");
	////更新流程记录
	mysql_query("insert  into  tgs_lc  set   lcid = '4' ,czy='".$czy."' ,czdate='".$czdate."',txm='".$arr2[$d]."',zrr='".$glyxm."',lcsm='".$lcsm."',zt='yes'");	
	
	}
	////将取消发货写入发货记录
	mysql_query("insert  into  tgs_fh_log    set  czy='".$czy."'   , czdate='".$czdate."',czsm='<span class=red>取消发货，外箱码：".$mybox."。</span>' ,czip='".$GLOBALS['tgs']['cur_ip']."'  ");	
	 ///更新装箱表的发货时间为空
	  
	  mysql_query("update  tgs_box  set  fhdate=NULL  where  id='$id'  limit 1");
	  
	echo "<script language='javascript'>layer.msg('发货已被取消！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_box.php';});</script>";
	
}
?>
  </body>
</html>
