<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
include ('phpqrcode.php'); 
$codeurl=$cf['site_url'];
?>
<?php 
$sidmenu="fwm";
$submenu="fwmlist";
$act = $_GET["act"];
$ew80 = $_REQUEST["ew80"];
$pz    = trim($_REQUEST['pz']);
///获取每页数量
if($pz == ""){
$pagesize = $cf['list_num'];//每页所要显示的数据个数。
$pz = $cf['list_num'];
 }else{
$pagesize = $pz;
}
       
?>
<!DOCTYPE html>
<html lang="zh_cn">
    <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
   
    <title><?php echo $cf['site_name']; ?><?php echo $cf['list_num'];?></title>
	
	 <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes']; ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes']; ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />
	
	<link href="<?php echo $cf['manage_themes']; ?>/css/jquery.searchableSelect.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" /> 
  	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery.min.js"></script>
	
	
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.searchableSelect.js"></script>
	
<!--弹窗JS -->

<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>
<!--条码JS -->
<script src="/txm/JsBarcode.all.js"></script>
<script>
		Number.prototype.zeroPadding = function(){
			var ret = "" + this.valueOf();
			return ret.length == 1 ? "0" + ret : ret;
		};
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
       

	    $code_list = array();

		$bianhao = trim($_REQUEST["bianhao"]);

		$product = trim($_REQUEST['product']);
		
		$txm     = trim($_REQUEST['txm']);
		
		$riqi    = trim($_REQUEST['riqi']);
		
		$qiyong    = trim($_REQUEST['qiyong']);
		
		$fahuo    = trim($_REQUEST['fahuo']);
		
		$zbox    = trim($_REQUEST['zbox']);
		
		$zd1     = trim($_REQUEST['zd1']);
							
		$h       = trim($_REQUEST["h"]);

		
		
		
		
		////通过URL地址获取当前页码,并用intval取整 四舍五入
		$currpage  = intval($_REQUEST["page"]);
		//如果当前页面不为数字，则当前页码为1
		if(!is_int($currpage))
		$currpage=1;
		//用intval取整 四舍五入
		if(intval($currpage)<1)$currpage=1;

      	
		$sql="select id,bianhao,product,txm,riqi,qiyong,zd1,hits,zbox,fahuo  from tgs_code  where 1=1";		

		if($bianhao!=""){

		 $sql.=" and bianhao like '%$bianhao%'";

		}

		if($product != ""){

		 $sql.=" and product like '%$product%'";

		}

		if($zd1!=""){

		 $sql.=" and zd1 like '%$zd1%'";

		}


		
		if($txm!=""){

		 $sql.=" and txm like '%$txm%'";

		}


      if($riqi!=""){

		 $sql.=" and  riqi like '%$riqi%'";

		}
		
	if($zbox!=""){

		 $sql.=" and  zbox='".$zbox."' ";

		}
		
		if($fahuo!=""){

		 $sql.=" and  fahuo='".$fahuo."' ";

		}
		
      if($qiyong!=""){

		 $sql.=" and  qiyong='$qiyong'";

		}
		///如果是按查询数次高低排序则执行以下SQL
		
		if($h == "1"){

		$sql.=" order by hits desc,id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";
		
		///如果是按查询数次低高排序则执行以下SQL
		}elseif($h=="0"){

		$sql.=" order by hits asc,id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";

		}else{
			
		///如果没有按查询次数，那就默认分页显示
		
		$sql.=" order by id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";
	
		}


		$result = mysql_query($sql);
     
		$myquery = mysql_query("select ID from tgs_code");
		$total = mysql_num_rows($myquery); 

	
	

       $filename = "?ew80=ew80&bianhao=".$bianhao."&product=".$product."&zd1=".$zd1."&riqi=".$riqi."&h=".$h."&pz=".$pz."";
 
if(intval($currpage-1)*$pagesize>$total)$currpage=1;



	  if(($total%$pagesize)==0)

	   {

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
		 $code_list[] = $arr;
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
	if(document.myform.Action.value=="delete")

	{
		document.myform.action="?act=delete";

		if(confirm("确定要删除选中的记录吗？本操作不可恢复！"))

		    return true;
		else
			return false;

	}else if(document.myform.Action.value=="export_code"){

	  document.myform.action="?act=export_code";
	}


  if(document.myform.Action.value=="export_code2"){

	  document.myform.action="export_fwm.php";
	}
}

</SCRIPT>
  <section id="main-content">
  <section class="wrapper">
  
  <?php if ($act==""){?>
   <!--page start -->
   
    <!--顶部快速搜索 -->
	<div class="row">
      <div class="col-md-12">
       <section class="panel">
	    <header class="panel-heading">
                            <h3> 防伪码管理</h3>
                          </header>
        <div class="panel-body">
        <form action="?ew80=ew80page=1" method="post" name="form1" class="form-inline">
          <div class="form-group" style="width:210px;">
           <label class="sr-only" >防伪码</label>          
		   <input type="text" name="bianhao"  class="form-control"   placeholder="输入防伪码"/>		   
            </div>
			<div class="form-group" style="width:210px;">
           <label class="sr-only" >物流码</label>          
		   <input type="text" name="txm"  class="form-control"    placeholder="输入或扫描物流码"/>		   
            </div>
			<div class="form-group">
           <label class="sr-only" >所属产品</label>          
		  <select name="product" id="s1" >
		    <option value="">不限产品</option>
   <?php 
	$ew80 = mysql_query("SELECT id,pro_name FROM  tgs_pro order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $pro_name = $row["pro_name"];
    $cpid = $row["id"];
	?>
	<option value="<?php echo $cpid; ?>"><?php echo $pro_name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function (){
			$('#s1').searchableSelect();
		});
    </script>	   
            </div>
			
			
			<div class="form-group">
           <label class="sr-only" >所属代理</label>          
		  <select name="zd1" id="s2" >
		   <option value="">不限代理</option>
  <?php 
	$ew802 = mysql_query("SELECT id,name  FROM  tgs_agent order by id desc ");
     while($row = mysql_fetch_array($ew802))
     {
   $name = $row["name"];
   $dlid = $row["id"];
	?>
	<option value="<?php echo $dlid; ?>"><?php echo $name; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s2').searchableSelect();
		});
    </script>
					
            </div>
			
			
			<div class="form-group">
           <label class="sr-only" >生成批次</label>          
		  <select name="riqi" id="s3" >
		   <option value="">不限批次</option>
  <?php 
	$ew803 = mysql_query("SELECT id,riqi FROM  tgs_code  group by riqi desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $riqi = $row["riqi"];
	?>
	<option value="<?php echo $riqi; ?>"><?php echo $riqi; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s3').searchableSelect();
		});
    </script>
					
            </div>
			
			
			<div class="form-group">
           <label class="sr-only" >是否启用</label>          
		  <select name="qiyong" class="form-control" >
		   <option value="">不限启用状态</option>
 
	<option value="yes">启用</option> 
	<option value="no">未启用</option> 
    </select>
	
  
					
            </div>
			
			 <!--换行 -->
			<div style="height:15px;"></div>
		
<div class="form-group">
           <label class="sr-only" >是否装箱</label>          
		  <select name="zbox" class="form-control" >
		   <option value="">不限装箱</option>
 
	<option value="yes">已装箱</option> 
	<option value="no">未装箱</option> 
    </select>
	
  
					
            </div>

		
			<div class="form-group">
           <label class="sr-only" >是否发货</label>          
		  <select name="fahuo" class="form-control" >
		   <option value="">不限发货</option>
 
	<option value="yes">已发货</option> 
	<option value="no">未发货</option> 
    </select>
	
  
					
            </div>
			
			
         <button type="submit" class="btn btn-success"><i class="icon-zoom-in"></i> 开始搜索</button>
		
       </form>
        </div>
       </section>
     </div>
  </div>
  <!--顶部快速搜索结束 -->
  <form method="post" name="myform" id="myform" action="?" onSubmit="return ConfirmDel();">	

	<input type="hidden" name="bianhao" value="<?php echo $bianhao; ?>" />

	<input type="hidden" name="product" value="<?php echo $product; ?>" />

	<input type="hidden" name="zd1" value="<?php echo $zd1; ?>" />

	<input type="hidden" name="riqi" value="<?php echo $qiqi; ?>" />

	<input type="hidden" name="h" value="<?php echo $h; ?>" />
     <div class="row">
	<div class="col-md-12">
         <section class="panel">
            <header class="panel-heading">
          <!--顶部相关操作 -->
		  <button  name="check" type='submit' class="btn btn-danger" onClick="document.myform.Action.value='delete'" > <i class="icon  icon-remove"></i> 删除选定</button>
		 
 <button  name="check" type='submit' class="btn btn-primary" onClick="document.myform.Action.value='export_code'"  > <i class="icon- icon-reply-all"></i> 导出选定</button>
		 <a href="export_fwm.php"  name="check" type='submit' class="btn btn-success"  > <i class="icon  icon-share"></i> 批量导出</a> 
		  <a href="import_fwm.php" class="btn btn-info"><i class="icon   icon-retweet"></i> 批量导入</a>
		  
		    </header>
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
				   <th >ID</th>
				  <th >防伪码</th>
				  <th >二维码</th>
                  <th>物流码</th>
                  <th>产品名称</th>
				  <th>生成批次</th>
				  <th>经销商</th>				  
				  <th>发货状态</th>
				  <th>
				 <?php if($_GET["h"]==1){?>
				 <a href="?bianhao=<?php echo $bianhao;?>&product=<?php echo $product;?>&zd1=<?php echo $zd1;?>&h=0&pz=<?php echo $pz;?>&page=<?php echo $currpage;?>">查询次 <i class="  icon-angle-up"></i></a>
              <?php  }else{ ?>
              <a href="?bianhao=<?php echo $bianhao; ?>&product=<?php echo $product; ?>&zd1=<?php echo $zd1; ?>&h=1&pz=<?php echo $pz; ?>&page=<?php echo $currpage; ?>">查询次 <i class="  icon-angle-down"></i></a>
			  <?php } ?>
			  </th>
				 <th>操作</th> 
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($code_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php  echo $code_list[$i]["id"];?>"></td>
				  
				   <td>
				   
				   <?php  echo $code_list[$i]["id"];?>
				  
				   </td>
				  
				  
				    <td>
					
					
					
					<?php echo $code_list[$i]["bianhao"];?>
					
					 <?php if($code_list[$i]["qiyong"]=="yes"){?>
				     <?php if($code_list[$i]["hits"]>=$cf['fwm_max_so'] ) { ?>
				      <span class='red' title="查询次数异常" ><i class="  icon-exclamation-sign " style="font-size:14px;"></i></span>
				     <?php }else{ ?>
					
				     <?php } ?>
				  <?php }else{ ?>
				  <span class='red' title="该防伪码未启用"><i class=" icon-remove-sign" style="font-size:14px;"></i></span>
				  <?php } ?>
				  
				   </td>
                  <td>
				  
				  <a onclick="ew80_qrcode<?php echo $code_list[$i]["bianhao"];?>()" class="ew80_ontext"><i class=" icon-qrcode" style="font-size:22px; color:#949ba3;"></i> <a>
				 
				  
	<?php $qrcode_bh=$code_list[$i]["bianhao"];?>
	
<script>
  function ew80_qrcode<?php echo $code_list[$i]["bianhao"];?>(){
layer.open({
  type: 2,
  title:'防伪码：<?php echo $code_list[$i]["bianhao"];?>',
  skin: 'layui-layer-rim', //加上边框
  shadeClose: true,
  shade: 0.3,
  area: ['340px', '360px'],
  content: 'view_code.php?bianhao=<?php echo $qrcode_bh; ?>'
}); 
 }
</script>	
				  
				  </td>
                  	  
				  
                  <td ><a onclick="ew80_txm<?php echo $code_list[$i]["txm"];?>()" class="ew80_ontext"><?php echo $code_list[$i]["txm"];?><a>
	
	<?php $code_txm=$code_list[$i]["txm"];?>

 <script>
 function ew80_txm<?php echo $code_list[$i]["txm"];?>(){
layer.open({
  type: 2,
  title: '物流码：<?php echo $code_txm; ?>',
  skin: 'layui-layer-rim', //加上边框
  shadeClose: true,
  shade: 0.3,
  area: ['420px', '340px'],
  content: '../txm.php?txm=<?php echo $code_txm; ?>'
}); 
 }
</script>					  
				  
				  </td>
                  <td>
				  
				  <?php 
				  $cpids=$code_list[$i]["product"];
	$ew80_cp = "SELECT * FROM  tgs_pro where id=".$cpids." limit 1";
    	$res = mysql_query($ew80_cp);
 $arr = mysql_fetch_array($res);
 $cpname  = $arr["pro_name"];  
	?>
	
	<?php 
	$cpname2 = strlen($cpname);
if($cpname2>=18){

	?>
	
	 <span  data-content="<?php echo $cpname;?>" data-placement="top" data-trigger="hover" class="popovers"><?php echo substr($cpname,0,18)."...";?></span>	
	
<?php } else{ 
echo  $cpname;
}
?> 
				 
				  
				  </td>
                  <td><?php $pici=$code_list[$i]["riqi"]; ?>
				  
				  <?php 
	$mypici = strlen($pici);
if($mypici>=18){

	?>
	
	 <span  data-content="<?php echo $pici;?>" data-placement="top" data-trigger="hover" class="popovers"><?php echo substr($pici,0,18)."...";?></span>	
	
<?php } else{ 
echo  $pici;
}
?> 
				  
				  
				  </td>
				 
				  <td>
				   <?php 
				  $dlids=$code_list[$i]["zd1"];
	$ew80_dl = "SELECT * FROM  tgs_agent where id=".$dlids." limit 1";
    	$res = mysql_query($ew80_dl);
 $arr = mysql_fetch_array($res);
 $dlname  = $arr["name"];  
	?>
	
		<?php 
	$dlname2 = strlen($dlname);
if($dlname2>=18){

	?>
	
	 <span  data-content="<?php echo $dlname;?>" data-placement="top" data-trigger="hover" class="popovers"><?php echo substr($dlname,0,18)."...";?></span>	
	
<?php } else{ 
echo  $dlname;
}
?> 
			
	
	
				   
			
				</td>
				 <td>
				 <?php if($code_list[$i]["zbox"]=="yes"   and   $code_list[$i]["fahuo"]=="no"){echo "<span class='btn btn-info btn-xs'>已装箱</span>";}?>
				 <?php if($code_list[$i]["fahuo"]=="yes"){echo "<span class='btn btn-success btn-xs'>已发货</span>";}?>
				 </td>
				   <!--<td><?php if($code_list[$i]["qiyong"]=="yes"){echo "<span class=green>启用</span>";} else {echo "<span class=red>未启用</span>";}?></td>-->
				  <td><?php  echo $code_list[$i]["hits"];?></td>
				  <td><a href="edit_fwm.php?id=<?php  echo $code_list[$i]["id"];?>" title="编辑本条防伪码">修改</a>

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
		<!--底部相关操作 -->
		  <button  name="check" type='submit' class="btn btn-danger" onClick="document.myform.Action.value='delete'" > <i class="icon  icon-remove"></i> 删除选定</button>
		  <input name="Action" type="hidden" id="Action" value="">
 <button  name="check" type='submit' class="btn btn-primary" onClick="document.myform.Action.value='export_code'"  > <i class="icon- icon-reply-all"></i> 导出选定</button>
		 <a href="export_fwm.php"  name="check" type='submit' class="btn btn-success"  > <i class="icon  icon-share"></i> 批量导出</a> 
		  <a href="import_fwm.php" class="btn btn-info"><i class="icon   icon-retweet"></i> 批量导入</a>
		  </header>
		  

		   <!--分页开始 -->
		  <div class='text-center'>
		  <ul class='pagination'>
		  <li><a>每页显示：<?php echo $pagesize;?>条 共<?php echo $totalpage;?>页&nbsp;&nbsp;当前第<?php echo $currpage;?>页,&nbsp;共<?php  echo $total;?>条记录&nbsp;</a></li>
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
  <?php } ?>

<?php
////防伪码导出，可选择导出项

if($act == "export_code")

{

?>

<!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>导出选定的防伪码</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export.php?act=export_code" target="_blank">
                             
								<input type="hidden" name="chk" id="chk" value="<?php echo implode(",",$_POST['chk']);?>" />
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">选择导出项</label>
                                      <div class="col-sm-10">
									  
									   
									   
                                              <label class="checkbox-inline">
                                               <input type="checkbox" name="field_bianhao"  id="field_bianhao" value="1" checked="checked" disabled >防伪码
											   </label>
											   
                                              <label class="checkbox-inline">
                                              <input  type="checkbox"  name="field_qrcode" id="field_qrcode"  value="1" checked="CHECKED" > 二维码 
											  </label>
											  
                                              <label class="checkbox-inline" >
                                              <input type="checkbox" name="field_txm"  id="field_txm"  value="1" checked="checked"> 物流码
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_riqi"   id="field_riqi" value="1" checked="checked"> 生成批次
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 产品名
											  </label>
											  
											   <label class="checkbox-inline">
                                              <input type="checkbox" name="field_zd1"  id="field_zd1"  value="1" checked="checked"> 所属代理
											  </label>

                                       
                                    
										
                                      </div>
									   
                                  </div>
								  
								  
								  
								  <div class="form-group">
								   <label class="col-sm-2 col-sm-2 control-label">选择导出格式</label>
                                          <div class="col-sm-3">
                                              <select name="exprot_lx" class="form-control">
        <option value="EXCLE">EXCLE电子表格</option>
        <option value="CSV">CSV格式</option>
		 <option value="TXT">TXT文本文档</option>
      </select>
                                             
                                          </div>
                                      </div>
								  
								  
								
								  <div class="form-group">
								   <label class="col-sm-2 col-sm-2 control-label">选择文件编辑</label>
                                          <div class="col-sm-3">
                                              <select name="file_encoding" class="form-control">
        <option value="gbk">简体中文(GBK)</option>
        <option value="utf8">国际编码(UTF-8)</option>
      </select>
                                             
                                          </div>
										  
                                      </div>
								  
								  
								  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger"   type="submit" name="Submit" ><i class=" icon-ok"></i> 确认导出</button>
                                             
                                          </div>
                                      </div>
									  
								  </form>      
                                 </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->

<?php 
}
?>
	
	
   </section>
   </section>  
   </section>          
 
 
  <!-- js placed at the end of the document so the pages load faster -->
  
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
  /////批量删除防伪码
if($act == "delete")
{
	

  if ($glqx>=2){
    echo "<script language='javascript'>layer.msg('您的权限不足，如需操作请与管理员联系！',{icon:2,time: -1,shift: -1});</script>";
exit;
}


	$chk = $_REQUEST["chk"];

	if(count($chk)>0){
	  $countchk = count($chk);
		for($i=0;$i<=$countchk;$i++)  
		{  

	       ///检测是否装箱或发货
		$sql = "select * from tgs_code  where  id='$chk[$i]' ";
		$res = mysql_query($sql);
		$arrs =mysql_fetch_array($res);
		if($arrs["zbox"]=="yes"){
			
			 echo "<script language='javascript'>layer.msg('删除失败 防伪码：".$arrs["bianhao"]." 已装过箱！', function(){history.back(-1);});</script>";
			exit;
		}
		if($arrs["fahuo"]=="yes"){
			
			 echo "<script language='javascript'>layer.msg('删除失败 防伪码：".$arrs["bianhao"]." 已发货！', function(){history.back(-1);});</script>";
			exit;
		}
  
		  mysql_query("delete from tgs_code where id='$chk[$i]' limit 1");		  
		} 
    echo "<script language='javascript'>layer.msg('防伪码批量删除成功',{icon:1,time: 2000,shift: -1}, function(){location.href='list_fwm.php';});</script>";

	}
}

?>
 
  </body>
</html>
