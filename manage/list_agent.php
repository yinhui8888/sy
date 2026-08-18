<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
//include_once("../sms/Sms.php");
$codeurl=$cf['site_url'];
?>
<?php 
$sidmenu="dlgl";
$submenu="listagent";
$act = $_GET["act"];
$mysjdl = $_GET["sjdl"];
if ($mysjdl==""){$myshjdl="-";}
$myproduct = $_GET["product"];
if ($myproduct==""){$myproduct="-";}
$mydljb = $_GET["dljb"];
if ($mydljb==""){$mydljb="-";}
?>
<!DOCTYPE html>
<html lang="zh_cn">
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
	
	<link href="<?php echo $cf['manage_themes']; ?>/css/jquery.searchableSelect.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes']; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes']; ?>/css/style-responsive.css" rel="stylesheet" /> 
  	<script src="<?php echo $cf['manage_themes']; ?>/layer/jquery.min.js"></script>
	
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.searchableSelect.js"></script>
	
<!--弹窗JS -->

<script src="<?php echo $cf['manage_themes']; ?>/layer/layer.js"></script>
<!--日期插件JS -->
<script src="<?php echo $cf['manage_themes']; ?>/laydate/laydate.js"></script>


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
       
       $agent_list = array();
		$id = trim($_REQUEST["id"]); 
		$agentid = trim($_REQUEST["agentid"]);     //代理商编号
		$product = trim($_REQUEST['product']);     //代理产品
		$quyu     = trim($_REQUEST['quyu']);      //代理区域
		$weixin    = trim($_REQUEST['weixin']); //代理商微信号
		$name     = trim($_REQUEST['name']);      //代理商姓名
		$qq     = trim($_REQUEST['qq']);          //代理商QQ
		$tel     = trim($_REQUEST['tel']);        //代理商电话
		$phone     = trim($_REQUEST['phone']);///代理商手机号
		$face     = trim($_REQUEST['face']);///代理商头像
		///$qudao     = trim($_REQUEST['qudao']);
		$url     = trim($_REQUEST['url']);///代理商官网
		///$shuyu     = trim($_REQUEST['shuyu']);
		$beizhu     = trim($_REQUEST['beizhu']);///备注
		$idcard     = trim($_REQUEST['idcard']);///身份证号
		$sqdengji    = trim($_REQUEST['sqdengji']);////申请等级
		///$paipai     = trim($_REQUEST['paipai']);
		$dengji     = trim($_REQUEST['dengji']);///等级
		$shzt     = trim($_REQUEST['shzt']);///审核状态
		$hmd     = trim($_REQUEST['hmd']);///黑名单
		$addtime     = $_REQUEST['addtime'];///开始时间
		$jietime     = $_REQUEST['jieime'];///结束时间
		$h       = trim($_REQUEST["h"]);
		$pz      = trim($_REQUEST['pz']);
		
		///获取每页数量
if($pz == ""){
$pagesize = $cf['list_num'];//每页所要显示的数据个数。
$pz = $cf['list_num'];
 }else{
$pagesize = $pz;
}

//获取当前页码
	$currpage  = intval($_REQUEST["page"]);
	
	if(!is_int($currpage))$currpage=1;
	if(intval($currpage)<1)$currpage=1;
		
		$sql="select *  from  tgs_agent  where 1=1";

		if($agentid != ""){

		 $sql.= " and agentid like '%$agentid%'";

		 }
        if($weixin != ""){

		 $sql.=" and weixin like '%$weixin%'";
		}

		if($product != ""){

		 $sql.=" and product like '%$product%'";

		}

		if($phone != ""){

		 $sql.=" and phone like '%$phone%'";

		}

		
		if($name != ""){

		 $sql.=" and name like '%$name%'";

		}

		if($qq != ""){

		 $sql.=" and qq like '%$qq%'";

		}

		if($tel != ""){

		 $sql.=" and tel like '%$tel%'";

		}

		if($quyu != ""){

		 $sql.=" and quyu like '%$quyu%'";

		}

		if($dengji != ""){

		 $sql.=" and dengji like '%$dengji%'";

		}

		if($addtime != ""){

		 $sql.=" and  addtime>='$addtime' ";

		}
		
		if($jietime != ""){

		 $sql.=" and jietime<='$jietime'";

		}
		
		

		if($idcard != ""){

		 $sql.=" and idcard like '%$idcard%'";

		}
		if($sjdl != ""){

		 $sql.=" and sjdl like '%$sjdl%'";

		}

		if($sqdengji!=""){

		 $sql.=" and sqdengji<>''";

		}
		
		if($shzt != ""){

		 $sql.=" and shzt='$shzt' ";

		}
		
		if($hmd != ""){

		 $sql.=" and hmd='$hmd' ";

		}
		if($id!=""){

		 $sql.=" and id like '%$id%'";

		}

		if($h == "1"){

		 $sql.=" order by hits desc,id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";

		}

		elseif($h=="0"){

		 $sql.=" order by hits asc,id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";

		}

		else{

		 $sql.=" order by id desc limit ".($currpage-1)*$pagesize.",".$pagesize."";

		}

		///echo $sql;

		$result = mysql_query($sql);


$myquery = mysql_query("select ID from tgs_agent");
 $total = mysql_num_rows($myquery); 
      

       $filename = "?agentid=".$agentid." &weixin=".$weixin." &product=".$product." &qq=".$qq." &quyu=".$quyu." &h=".$h."  &pz=".$pz." ";



    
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

     if($i>$pagesize)
	 break;

      $agent_list[] = $arr;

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

		document.myform.action="?act=delagent";

		if(confirm("确定要删除选中的记录吗？本操作不可恢复！"))

		    return true;

		else

			return false;
			

	}
	
	if(document.myform.Action.value=="dlsh")

	{

		document.myform.action="?act=dlsh2";

		if(confirm("确认要将选中的代理批量审核吗？"))

		    return true;

		else

			return false;
			

	}
	
	else if(document.myform.Action.value=="export_agent"){

	  document.myform.action="?act=export_agent";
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
          <h3>代理商管理</h3>
		    </header>
        <div class="panel-body">
        <form action="?" method="post" name="form1" class="form-inline">
          <div class="form-group">
           <label class="sr-only" >代理商编号</label>          
		   <input type="text" name="agentid"  class="form-control"    placeholder="代理商编号"/>		   
            </div>
			<div class="form-group">
           <label class="sr-only" >代理商姓名</label>          
		   <input type="text" name="name"  class="form-control"    placeholder="输入代理商姓名"/>		   
            </div>
			<div class="form-group">
           <label class="sr-only" >所属产品</label>          
		  <select name="product" id="s1" >
		    <option value="">不限产品</option>
   <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_pro order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $pro_name = $row[pro_name];
    $cpid = $row[id];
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
           <label class="sr-only" >代理区域</label>          
		  <select name="quyu" id="s2" >
		   <option value="">不限区域</option>
  <?php 
	$ew803 = mysql_query("SELECT * FROM  tgs_agent  group by quyu desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $quyuname = $row[quyu];
  
	?>
	<option value="<?php echo $quyuname; ?>"><?php echo $quyuname; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s2').searchableSelect();
		});
    </script>
					
            </div>

	
			
			
			<div class="form-group">
           <label class="sr-only" >代理等级</label>          
		  <select name="dengji" id="s3" >
		   <option value="">不限等级</option>
  <?php 
	$ew803 = mysql_query("SELECT * FROM  tgs_dljb  order by id desc ");
     while($row = mysql_fetch_array($ew803))
     {
   $dljb = $row['dljb'];
   $jbid = $row['id'];
	?>
	<option value="<?php echo $jbid; ?>"><?php echo $dljb; ?></option><?php }?> 
    </select>
	
    <script>
		$(function(){
			$('#s3').searchableSelect();
		});
    </script>
					
            </div>
			
			<div class="form-group">
           <label class="sr-only" >代理商QQ号</label>          
		   <input type="text" name="qq"  class="form-control"    placeholder="代理商QQ号"/>		   
            </div>
		
			 <!--换行 -->
			<div style="height:15px;"></div>
			
		 <div class="form-group">
           <label class="sr-only" >代理商微信号</label>          
		   <input type="text" name="weixin"  class="form-control"    placeholder="代理商微信号"/>		   
            </div>
		
          <div class="form-group">
           <label class="sr-only" >代理商手机号</label>          
		   <input type="text" name="phone"  class="form-control"    placeholder="代理商手机号"/>		   
            </div>
			
		<div class="form-group">
           <label class="sr-only" >开始时间</label>          
		   <input type="text" name="addtime" id="addtime" class="form-control"    style="width:120px;"  onClick="laydate()"  placeholder="开始时间"/>		   
            </div>
			
			<div class="form-group">
           <label class="sr-only" >结束时间</label>          
		   <input type="text" name="jietime"  id="jietime" class="form-control"   onClick="laydate()" style="width:120px;" placeholder="结束时间"/>		   
            </div>
		
	<div class="form-group">
           <label class="sr-only" >状态筛选</label>          
		  <select name="shzt" class="form-control" >
		   <option value="">审核状态</option>
 
	<option value="2">未审核</option> 
	<option value="1">已审核</option> 
	
	
    </select>
	</div>
	
	<div class="form-group">
           <label class="sr-only" >黑名单</label>          
		  <select name="hmd" class="form-control" >
		   <option value="">代理状态</option>
 
	<option value="yes">黑名单</option> 
	<option value="no">白名单</option> 
	
	
	
    </select>
	</div>
	
	<div class="form-group">
           <label class="sr-only" >升级处理</label>          
		  <select name="sqdengji" class="form-control" >
		   <option value="">升级处理</option>
     <option value="2">待处理</option> 
	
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

	<input type="hidden" name="zd2" value="<?php echo $zd2; ?>" />

	<input type="hidden" name="h" value="<?php echo $h; ?>" />
     <div class="row">
	<div class="col-md-12">
         <section class="panel">
            <header class="panel-heading">
          <!--顶部相关操作 -->
		  <button  name="check"  type="submit" class="btn btn-default"  onClick="document.myform.Action.value='dlsh'" > <i class=" icon-ok"></i> 审核选定代理</button>
		  <button  name="check" type='submit' class="btn btn-danger" onClick="document.myform.Action.value='delete'" > <i class="icon  icon-remove"></i> 删除选定</button>
		 
 <button  name="check" type='submit' class="btn btn-primary" onClick="document.myform.Action.value='export_agent'"  > <i class="icon- icon-reply-all"></i> 导出选定</button>
		 <a href="export_agent.php"  name="check" type='submit' class="btn btn-success"  > <i class="icon  icon-share"></i> 全部导出</a> 
		  <a href="import_agent.php" class="btn btn-info"><i class="icon   icon-retweet"></i> 批量导入</a>
		  
		    </header>
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                   <th >头像</th>
				  <th >姓名</th>
                  <th>代理级别</th>
                  <th>微信/手机</th>
                  <th>代理产品</th>
				  <th>上级代理</th>
				  <th>下级代理</th>				  
				  <th>升级处理</th>
				  <th>
				 状态
			  </th>
				 <th>操作</th> 
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($agent_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php  echo $agent_list[$i]["id"];?>"></td>
				  <!--头像-->
				  <td>		   
				   <div class="user-heading alt ">
				   <a><img src="<?php  if ($agent_list[$i]["face"]!=""){echo $agent_list[$i]["face"];}else{echo "/upload/image/noface.jpg";};?>" style="width:50px; height:50px;"></a>
				   </div>
				   </td>
				   <!--代理姓名和编号-->
                  <td><b><?php  echo $agent_list[$i]["name"];?></b><br><p class="help-block"><?php  echo $agent_list[$i]["agentid"];?></p></td>
				  <!--代理级别-->
                  <td >
				 <?php  $sql = "select * from tgs_dljb  where id=".$agent_list[$i]["dengji"]." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $dljb  = $arr['dljb'];
 echo $dljb;
 ?>
                  </td>
				    <!--微信和手机-->
                  <td ><?php  echo $agent_list[$i]["weixin"];?><br><?php  echo $agent_list[$i]["phone"];?></td>
                  <!--代理产品-->
				 <td>
				 <?php  $sql2 = "select * from tgs_pro  where id=".$agent_list[$i]["product"]." limit 1";
 $res = mysql_query($sql2);
 $arr = mysql_fetch_array($res);
 $cpname  = $arr['pro_name'];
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
				    <!--上级代理-->
                  <td>
				  <?php  
$sjdlss = $agent_list[$i]["sjdl"];
$sql = "select * from tgs_agent where id='$sjdlss' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$sjdlname = $arra["name"];
	$sjdlid = $arra["id"];
	$sjdlweixin = $arra["weixin"];

 ?>
<?php  
////获取申请的等级名
$sql = "select * from tgs_dljb where id=".$agent_list[$i]["sqdengji"]." limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$mysqdengji = $arra["dljb"];
	

 ?>
				  
				  </i><?php echo $sjdlname ?><br>
		  <?php echo $sjdlweixin ?> </td>
				 <!--下级代理数-->
				 <td >
				 <?php  $sql3 = "select * from tgs_agent where sjdl ='" . $agent_list[$i]["id"] . "'";
		$query3 = mysql_query($sql3);
		$totala3 = mysql_num_rows($query3);
		  ?> 
		  <?php echo $totala3; ?>个 
				</td>
				
				
				  <td>
				  
				  <?php if ($agent_list[$i]["dkpic"] != "") {
			$dkpicaa = $agent_list[$i]["dkpic"];
			echo "<span onclick='sqmx".$agent_list[$i]['id']."()'   class='btn btn-success btn-xs'  title='查看升级申请明细' ><i class='icon-eye-open' ></i> 查看升级申请明细 </span>";
		}
		else {
			echo "--";
		}?> 
<div style='height:5px;'></div>
  <script>
				  
				  function sqmx<?php echo $agent_list[$i]["id"];?>(){
layer.open({
  type: 1,
  title: '查看升级申请明细',
  skin: 'layui-layer-rim', //加上边框
  area: ['460px', '460px'], //宽高
  content: "<div style='margin:20px;'><h3>以下为申请明细：</h3><br> <h4>申请时间：<?php echo $agent_list[$i]["sqtime"];?><br><br>申请等级：<?php if($mysqdengji==""){echo $dljb;}else{echo $mysqdengji;}?><br><br>打款截图或凭据:</h4><br><img src='<?php echo "../agent/".$agent_list[$i]["dkpic"];?>'><br></div>"
});  
				  }
</script>
		<?php 
		if ($agent_list[$i]["sqdengji"] != "") {
			echo "<a href=\"?act=save_sqdengji&sqdj=";
			echo $agent_list[$i]["sqdengji"];
			echo "&editid=";
			echo $agent_list[$i]["id"];
			echo "&product=$cpname&dldj=$mysqdengji&sjdl=$sjdlname\" title=\"点击确认升级\"><span class='btn btn-danger btn-xs' title='点击确认升级' ><i class='icon-ok' ></i> 确认升级</a>    <a href=\"?act=cz_sqdengji&sqdj=";
			echo $agent_list[$i]["sqdengji"];
			echo "&editid=";
			echo $agent_list[$i]["id"];
			echo "&product=$cpname&dldj=$mysqdengji&sjdl=$sjdlname\" title=\"取消升级\"> <span class='btn btn-default btn-xs' title='取消此次升级' ><i class='icon-remove' ></i>  取消升级</a><br>\r\n";
		}

		
		?>		
				  
				 </td>
				  <td>
				  
				  <?php if($agent_list[$i]["shzt"] == "1"){ ?> 
				  
				   <a href="?act=qxsh&id=<?php echo $agent_list[$i]["id"];?>&product=<?php echo $cpname;?>&dldj=<?php echo $dljb; ?>&sjdl=<?php echo $sjdlname;?>" onClick="return window.confirm('确认取消该代理审核状态吗?');"  >
				  <span class="btn btn-success btn-xs" title="点击取消审核" ><i class=" icon-ok" ></i> 已审</span></a>
				 
				 <?php } else {?>
				 
				  
				  <a href="?act=dlsh&id=<?php echo $agent_list[$i]["id"];?>&product=<?php echo $cpname;?>&dldj=<?php echo $dljb; ?>&sjdl=<?php echo $sjdlname;?> " onClick="return window.confirm('确认审核该代理吗?');" >
				  <span class="btn btn-danger btn-xs" title="点击审核" ><i class="icon-info" ></i> 待审</span></a> 
				 
			     <?php }?>
				 <div style="height:5px;"></div>
				  <?php if($agent_list[$i]["hmd"] == "yes"){ ?>
				   <a href="?act=hmd&id=<?php echo $agent_list[$i]["id"];?>&product=<?php echo $cpname;?>&dldj=<?php echo $dljb; ?>&sjdl=<?php echo $sjdlname;?>" onClick="return window.confirm('是否取消黑名单限制?');"  ><span class="btn btn-default btn-xs" title="黑名单代理，点击加入白名单！" ><i class=" icon-frown" ></i> 黑名单</span></a>
				 <?php } else {?>
				 <a href="?act=sethmd&id=<?php echo $agent_list[$i]["id"];?>&product=<?php echo $cpname;?>&dldj=<?php echo $dljb; ?>&sjdl=<?php echo $sjdlname;?>" onClick="return window.confirm('确认将该代理拉入黑名单吗?');"  ><span class="btn btn-info btn-xs" title="白名单代理，点击拉黑！" ><i class=" icon-ok" ></i> 白名单</span></a>
				  <?php }?>
				  </td>
				  <td><a href="edit_agent.php?id=<?php  echo $agent_list[$i]["id"];?>" title="编辑本条防伪码">修改</a>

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
		<button  name="check"  type="submit" class="btn btn-default"  onClick="document.myform.Action.value='dlsh'" > <i class=" icon-ok"></i> 审核选定代理</button>
		  <button  name="check" type='submit' class="btn btn-danger" onClick="document.myform.Action.value='delete'" > <i class="icon  icon-remove"></i> 删除选定</button>
		  
		  <input name="Action" type="hidden" id="Action" value="">
 <button  name="check" type='submit' class="btn btn-primary" onClick="document.myform.Action.value='export_agent'"  > <i class="icon- icon-reply-all"></i> 导出选定</button>
		 <a href="export_agent.php"  name="check" type='submit' class="btn btn-success"  > <i class="icon  icon-share"></i> 全部导出</a> 
		  <a href="import_agent.php" class="btn btn-info"><i class="icon   icon-retweet"></i> 批量导入</a>
		  </header>
		  

		   <!--分页开始 -->
		  <div class='text-center'>
		  <ul class='pagination'>
		  <li><a>每页显示：<?php echo $pagesize;?>条 共<?php echo $totalpage;?>页&nbsp;&nbsp;当前第<?php echo $currpage;?>页,&nbsp;共<?php  echo $total;?>个记录&nbsp;</a></li>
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
////代理商导出，可选择导出项

if($act == "export_agent")

{

?>

<!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>导出选定的代理商</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form"  enctype="multipart/form-data" method="post" action="export.php?act=export_agent" target="_blank">
                             
								<input type="hidden" name="chk" id="chk" value="<?php echo implode(",",$_POST['chk']);?>" />
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">常用导出项</label>
                                      <div class="col-sm-10">
									  
									   
									   
                                              <label class="checkbox-inline">
                                               <input type="checkbox" name="field_agentid"  id="field_agentid" value="1" checked="checked" disabled >代理商编号
											   </label>
											   
                                              <label class="checkbox-inline">
                                              <input  type="checkbox"  name="field_name" id="field_name"  value="1" checked="CHECKED" > 姓名 
											  </label>
											  
                                              <label class="checkbox-inline" >
                                              <input type="checkbox" name="field_phone"  id="field_phone"  value="1" checked="checked"> 手机号码
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_weixin"   id="field_weixin" value="1" checked="checked"> 微信号
											  </label>
											  
											  <label class="checkbox-inline">
                                              <input type="checkbox" name="field_product"  id="field_product" value="1" checked="checked"> 代理产品
											  </label>
											  
											   <label class="checkbox-inline">
                                              <input type="checkbox" name="field_quyu"  id="field_quyu"  value="1" checked="checked"> 代理区域
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_idcard"  id="field_idcard"  value="1" checked="checked"> 身份证
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_qq"  id="field_qq"  value="1" checked="checked"> QQ号
											  </label>
											  
											    <label class="checkbox-inline">
                                              <input type="checkbox" name="field_dengji"  id="field_dengji"  value="1" checked="checked"> 代理等级
											  </label>
											  
											  
                                    
										
                                      </div>
									   
                                  </div>
								  
								  
								  
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">备用导出项</label>
                                      <div class="col-sm-10">
									  
									   
									   
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_addtime"  id="field_addtime"  value="1" checked="checked"> 开始时间
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_jietime"  id="field_jietime"  value="1" checked="checked"> 结束时间
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_sjdl"  id="field_sjdl"  value="1" checked="checked"> 上级代理
											  </label>
											  
											      <label class="checkbox-inline">
                                              <input type="checkbox" name="field_hmd"  id="field_hmd"  value="1" checked="checked"> 是否黑名单
											  </label>

                                               <label class="checkbox-inline">
                                              <input type="checkbox" name="field_shzt"  id="field_shzt"  value="1" checked="checked"> 审核状态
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
	

  if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){
	  $countchk = count($chk);
		for($i=0;$i<=$countchk;$i++)  
		{  
		  mysql_query("delete from tgs_agent where id='$chk[$i]' limit 1");		  
		} 
		echo "<script>alert('批量删除成功');location.href='list_agent.php'</script>";

	}
}

?>
<?php
 /////代理审核//////////////
if($act == "dlsh"){
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}
     	   
 $dlid = $_GET["id"];
 mysql_query("update  tgs_agent set  shzt='1'  where id=$dlid limit 1");
 $sql = "select * from tgs_agent where id=$dlid  limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $myname  = $arr['name'];
 $myagentid  = $arr['agentid'];
 $myweixin  = $arr['weixin'];
 $myaddtime  = $arr['addtime'];
 $myjietime  = $arr['jietime'];
 $myquyu  = $arr['quyu'];
 $myqq  = $arr['qq'];
 $myphone  = $arr['phone'];
 $myidcard  = $arr['idcard'];


///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_shtg'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
////短信发送完成后，提示审核结果。
 echo "<script language='javascript'>layer.msg('<span class=red>审核成功</span><BR>如果开通了短信功能，系统会自动向用户下发审核成功短信！',{icon:1,time: 5000,shift: -1}, function(){location.href='list_agent.php';});</script>";
}


 /////取消代理审核//////////////
if($act == "qxsh"){
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}
     
  $dlid = $_GET["id"];
  mysql_query("update  tgs_agent set  shzt='2'  where id=$dlid limit 1");
  $sql = "select * from tgs_agent where id=$dlid  limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $myname  = $arr['name'];
 $myagentid  = $arr['agentid'];
 $myweixin  = $arr['weixin'];
 $myaddtime  = $arr['addtime'];
 $myjietime  = $arr['jietime'];
 $myquyu  = $arr['quyu'];
 $myqq  = $arr['qq'];
 $myphone  = $arr['phone'];
 $myidcard  = $arr['idcard'];
///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_qxsh'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
		 
		 echo "<script language='javascript'>layer.msg('<span class=red>取消审核成功</span><BR>如果开通了短信功能，系统会自动向用户下发取消审核短信！',{icon:1,time: 5000,shift: -1}, function(){location.href='list_agent.php';});</script>";
}
		
/////加入黑名单//////////////
if($act == "sethmd"){
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}
     
 $dlid = $_GET["id"];	
 mysql_query("update  tgs_agent set  hmd='yes'  where id=$dlid limit 1");
 $sql = "select * from tgs_agent where id=$dlid  limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $myname  = $arr['name'];
 $myagentid  = $arr['agentid'];
 $myweixin  = $arr['weixin'];
 $myaddtime  = $arr['addtime'];
 $myjietime  = $arr['jietime'];
 $myquyu  = $arr['quyu'];
 $myqq  = $arr['qq'];
 $myphone  = $arr['phone'];
 $myidcard  = $arr['idcard'];
///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
   $cf['sms_mb_hmd'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。

	 
		 echo "<script language='javascript'>layer.msg('<span class=red>该代理已被列为黑名单!</span><BR>如果开通了短信功能，系统会自动向用户下发被列为黑名单的通知短信！！',{icon:1,time: 5000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		}
		
/////取消黑名单//////////////
if($act == "hmd"){
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}
     
 $dlid = $_GET["id"];	
 mysql_query("update  tgs_agent set  hmd='no'  where id=$dlid limit 1");
 $sql = "select * from tgs_agent where id=$dlid  limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $myname  = $arr['name'];
 $myagentid  = $arr['agentid'];
 $myweixin  = $arr['weixin'];
 $myaddtime  = $arr['addtime'];
 $myjietime  = $arr['jietime'];
 $myquyu  = $arr['quyu'];
 $myqq  = $arr['qq'];
 $myphone  = $arr['phone'];
 $myidcard  = $arr['idcard'];
///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
   $cf['sms_mb_qxhmd'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。

		 echo "<script language='javascript'>layer.msg('<span class=red>黑名单取消成功</span><BR>如果开通了短信功能，系统会自动向用户下发黑名单已移除的短信！！',{icon:1,time: 5000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		}

 /////批量审核//////////////
if($act == "dlsh2"){
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){

	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)

		{

		  $dlid = $chk[$i];		 
		  mysql_query("update  tgs_agent set  shzt='1'  where id='$chk[$i]' limit 1");
		  $sql = "select * from tgs_agent where id=$dlid  limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $myname  = $arr['name'];
 $myagentid  = $arr['agentid'];
 $myweixin  = $arr['weixin'];
 $myaddtime  = $arr['addtime'];
 $myjietime  = $arr['jietime'];
 $myquyu  = $arr['quyu'];
 $myqq  = $arr['qq'];
 $myphone  = $arr['phone'];
 $myidcard  = $arr['idcard'];
 $e_product  = $arr['product'];
 $e_dljb  = $arr['dengji'];
 $e_sjdl  = $arr['sjdl'];
 
 $sql2 = "select * from tgs_pro  where id=".$e_product." limit 1";
 $res = mysql_query($sql2);
 $arr = mysql_fetch_array($res);
 $myproduct  = $arr['pro_name'];
 
 $sql = "select * from tgs_dljb  where id=".$e_dljb." limit 1";
 $res = mysql_query($sql);
 $arr = mysql_fetch_array($res);
 $mydljb  = $arr['dljb'];

 $sjdlss = $agent_list[$i]["sjdl"];
$sql = "select * from tgs_agent where id='$e_sjdl' limit 1";
	$result = mysql_query($sql);
	$arra = mysql_fetch_array($result);
	$mysjdl = $arra["name"];

 
///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
	$cf['sms_mb_shtg'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。

		}

		echo "<script language='javascript'>layer.msg('<span class=red>批量审核成功!</span><BR>如果开通了短信功能，系统会自动向用户下发审核通过短信！！',{icon:1,time: 5000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	}

}




 /////多选或全选删除功能//////////////

if($act == "delagent"){
	
	if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}

	$chk = $_REQUEST["chk"];

	if(count($chk)>0){

	  $countchk = count($chk);

		for($i=0;$i<=$countchk;$i++)

		{

		 //echo  $chk[$i]."<br>";

		  mysql_query("delete from tgs_agent where id='$chk[$i]' limit 1");

		}

		echo "<script language='javascript'>layer.msg('删除代理成功！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";

	}

}
?>

<?php
if ($act == "save_sqdengji") {
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}

	$editid = $_REQUEST["editid"];
	$sqdj = $_REQUEST["sqdj"];
	$agentid = trim($_REQUEST["agentid"]);
	$myproduct = $_REQUEST["product"];
	$mydljb = $_REQUEST["dldj"];
	$mysjdl = $_REQUEST["sjdl"];
	if($mysjdl==""){$mysjdl="--";}
	
	$sql = "select * from tgs_agent where id=$editid  limit 1";
	$smsres = mysql_query($sql);
	$smsarr = mysql_fetch_array($smsres);
	$myname  = $smsarr['name'];
	$myagentid  = $smsarr['agentid'];
	$myweixin  = $smsarr['weixin'];
	$myaddtime  = $smsarr['addtime'];
	$myjietime  = $smsarr['jietime'];
	$myquyu  = $smsarr['quyu'];
	$myqq  = $smsarr['qq'];
	$myphone  = $smsarr['phone'];
	$myidcard  = $smsarr['idcard'];

	if ($editid == "") {
				echo "<script language='javascript'>layer.msg('参数错误！',{icon:0,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		exit();
	}

	if ($editid == "") {
	echo "<script language='javascript'>layer.msg('代理商编号不能不空！',{icon:2,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		exit();
	}

	$sql = "update tgs_agent set dengji='$sqdj',sqdengji='' where id='$editid' limit 1";
	mysql_query($sql);
	
	//////开始调用审核通过短信
	///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_shtg'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
////短信发送完成后，提示审核结果。
	
	
	echo "<script language='javascript'>layer.msg('代理申请审核通过！如果开通了短信功能，系统会自动向代理下发审核通过短信。',{icon:1,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
	exit();
}

if ($act == "cz_sqdengji") {
	
	if ($glqx>=3){
echo "<script language='javascript'>layer.msg('您的权限不足，请与管理员联系!');</script>";
exit;
	}
	
	$editid = $_REQUEST["editid"];
	$sqdj = $_REQUEST["sqdj"];
	$agentid = trim($_REQUEST["agentid"]);
	$myproduct = $_REQUEST["product"];
	$mydljb = $_REQUEST["dldj"];
	$mysjdl = $_REQUEST["sjdl"];
	if($mysjdl==""){$mysjdl="--";}
	
	$sql = "select * from tgs_agent where id=$editid  limit 1";
	$smsres = mysql_query($sql);
	$smsarr = mysql_fetch_array($smsres);
	$myname  = $smsarr['name'];
	$myagentid  = $smsarr['agentid'];
	$myweixin  = $smsarr['weixin'];
	$myaddtime  = $smsarr['addtime'];
	$myjietime  = $smsarr['jietime'];
	$myquyu  = $smsarr['quyu'];
	$myqq  = $smsarr['qq'];
	$myphone  = $smsarr['phone'];
	$myidcard  = $smsarr['idcard'];

	if ($editid == "") {
				echo "<script language='javascript'>layer.msg('ID错误！',{icon:0,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		exit();
	}

	if ($editid == "") {
	echo "<script language='javascript'>layer.msg('代理商编号不能为空！',{icon:0,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
		exit();
	}

	$sqldel = "update tgs_agent set sqdengji='' where id='$editid' limit 1";
	mysql_query($sqldel);
	
	//////开始调用取消审核短信
	///短信通知开始，调用阿里大于短信	
$demo = new SmsDemo(
    $cf['sms_user'],
    $cf['sms_key']
);
$response = $demo->sendSms(
    $cf['sms_qm'], // 短信签名
    $cf['sms_mb_qxsh'], // 短信模板编号
	$myphone, // 短信接收者
    Array(  // 短信模板中字段的值
        "name"=> $myname,
        "phone"=> $myphone,
		"sjdl"=> $mysjdl,
        "dljb"=> $mydljb,
		"dlbh"=> $myagentid,
		"weixin"=>$myweixin,
		"product"=>$myproduct,
        "quyu"=>$myquyu,
		"kssj"=>$myaddtime,
		"dqsj"=>$myjietime,
        "sfz"=>$myidcard,
		"qq"=>$myqq
    ),
    "123"
);
$response = $demo->queryDetails(
    $myphone,  // phoneNumbers 电话号码
    date("Y-m-d"), // sendDate 发送时间
    10, // pageSize 分页大小
    1 // currentPage 当前页码
    // "abcd" // bizId 短信发送流水号，选填
);
////短信发送完成。
	
	
	echo "<script language='javascript'>layer.msg('取消申请成功,如果开通了短信功能，系统会自动向用户下发取消审核短信！！',{icon:1,time: 3000,shift: -1}, function(){location.href='list_agent.php';});</script>";
	exit();
}
?>

  </body>
</html>
