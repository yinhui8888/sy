<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="dlgl";
$submenu="dljbsys";
$act = $_GET["act"];
?>
 <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc']; ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords']; ?>">
    <link rel="shortcut icon" href="../favicon.png">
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
	
	  <script src="<?php echo $cf['manage_themes']; ?>/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo $cf['manage_themes']; ?>/js/jquery.searchableSelect.js"></script>
	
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
	 $dljb_list = array();
     $key       = trim($_POST["key"]);
     $qupz        = trim($_REQUEST['qupz']);
    $sql="select * from tgs_dljb  where 1";//读取查询记录表
     if($key != ""){
    $sql.=" and  dljb like '%$key%'";
     }  
    $sql.=" order by id desc";

   $result=mysql_query($sql); 

    if($qupz == ""){ 

    $pagesize = $cf['list_num'];//每页所要显示的数据个数。

	$qupz       = $cf['list_num'];

  }else{

	$pagesize = $qupz;

  }

  $total    = mysql_num_rows($result); 	

  $filename = "?keyword=".$key."&qupz=".$qupz."";

  $currpage  = intval($_REQUEST["page"]);

  if(!is_int($currpage))

	$currpage=1;

	if(intval($currpage)<1)$currpage=1;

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
		 $dljb_list[] = $arr;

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
	if(document.myform.Action.value=="del_all_jb")
	{
		document.myform.action="?act=del_all_jb";
		if(confirm("确定要删除选中的记录吗？本操作不可恢复！"))
		    return true;
		else
			return false;
	}	
}



</SCRIPT>
  <section id="main-content">
  <section class="wrapper">
  
 <?php  if($act == ""){ ?>
   <!--page start -->
   
    <!--顶部快速新增 -->
	<div class="row">
      <div class="col-md-12">
       <section class="panel">
	     <header class="panel-heading">
          <h3>代理级别设置</h3>
		    </header>
        <div class="panel-body">
        <form action="?act=save_add_jb" method="post" name="form1" class="form-inline">
          <div class="form-group">
           <label class="sr-only" >级别名称</label>
           <input name="dljb" type="text"   class="form-control"  style="width:300px" placeholder="输入代理级别名称"  required >
            </div>
			
			<div class="form-group">
           <label class="sr-only" >级别高低</label>          
		   	
             <select name="jibie" class="form-control"  id="jibie" required >
			 <option value="">级别高低</option>
                 <option value="1">1</option>
                 <option value="2">2</option>
                 <option value="3">3</option>
                 <option value="4">4</option>
                 <option value="5">5</option>
                 <option value="6">6</option>
                 <option value="7">7</option>
                 <option value="8">8</option>
                 <option value="9">9</option>
                 <option value="10">10</option>
               </select>		   
            </div>
			
           <div class="form-group">
           <label class="sr-only" >审核权限</label>          
		   	
              <select name="checkper" class="form-control" id="checkper" required>
			   <option value="">审核代理权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
			 <div class="form-group">
           <label class="sr-only" >升级权限</label>          
		   	
              <select name="sjcheckper" class="form-control" id="sjcheckper" required>
			   <option value="">升级代理权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
		 <div class="form-group">
           <label class="sr-only" >编辑权限</label>          
		   	
              <select name="editper" class="form-control" id="editper" required>
			   <option value="">编辑代理权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
		 <div class="form-group">
           <label class="sr-only" >删除权限</label>          
		   	
              <select name="delper" class="form-control" id="delper" required>
			   <option value="">删除代理权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
		
			 <div class="form-group">
           <label class="sr-only" >选择证书</label>          
		   	
              <select name="zsid" class="form-control" id="zsid" required>
			   <option value="">选择证书类别</option>
               
			 
   <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_zsmb order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $mbname = $row[mbname];
   $ezsid = $row[id];
	?>
	<option value="<?php echo $ezsid; ?>"><?php echo $mbname; ?></option><?php }?> 
    </select>
	
   
            </div>	
				
		 <!--换行 -->
			<div style="height:15px;"></div>
			
			 <div class="form-group">
           <label class="sr-only" >装箱权限</label>          
		   	
              <select name="zxgl" class="form-control" id="zxgl" required>
			   <option value="">装箱操作权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
			 <div class="form-group">
           <label class="sr-only" >发货操作权限</label>          
		   	
              <select name="fhgl" class="form-control" id="fhgl" required>
			   <option value="">发货操作权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
			 <div class="form-group">
           <label class="sr-only" >退货操作权限</label>          
		   	
              <select name="thgl" class="form-control" id="thgl" required>
			   <option value="">退货操作权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
			 <div class="form-group">
           <label class="sr-only" >流程记录操作权限</label>          
		   	
              <select name="lcgl" class="form-control" id="lcgl" required>
			   <option value="">流程操作权限</option>
                 <option value="1">有</option>
                 <option value="0">无</option>
                 </select>
            </div>	
			
         <button type="submit" class="btn btn-success"><i class="icon-ok"></i> 确认新增</button>
		
       </form>
        </div>
       </section>
     </div>
  </div>
  <!--顶部新增结束 -->
   <form method="post" name="myform" id="myform" action="?" onSubmit="return ConfirmDel();">
     <div class="row">
	<div class="col-md-12">
         <section class="panel">
           
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                  <th >#</th>
                  <th>代理级别</th>
                  <th>级别高低</th>
                  <th>审核操作</th>
				  <th>升级操作</th>
				  <th>编辑代理</th>
				  <th>删除代理</th>
				  <th>装箱操作</th>
				  <th>发货操作</th>
				  <th>退货操作</th>
				  <th>流程操作</th>
				  <th>所选证书</th>
				  <th>操作</th>
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($dljb_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php echo $dljb_list[$i]["id"];?>"></td>
                  <td><?php echo $dljb_list[$i]["id"];?></td>
                  <td ><?php echo $dljb_list[$i]["dljb"];?> </td>
                  <td ><?php echo $dljb_list[$i]["jibie"];?></td>
                  <td><?php if($dljb_list[$i]["checkper"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["sjcheckper"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["editper"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
                  <td><?php if($dljb_list[$i]["delper"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["zxgl"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["fhgl"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["thgl"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td><?php if($dljb_list[$i]["lcgl"]=="1"){echo "<span class=green><i class=icon-ok></span>";}else{echo "<span class=red><i class=icon-remove-sign></span>";} ?></td>
				  <td>
				 
				 <?php  
                 $ress = mysql_query("select * from tgs_zsmb where id=".$dljb_list[$i]["zsid"]." limit 1");
                 $ew80com = mysql_fetch_array($ress);
				 echo $ew80com['mbname'];
				 ?>
				  
				  
				  </td>				  
                  <td><a href="?act=edit_jb&id=<?php echo $dljb_list[$i]["id"];?>" class="label label-success label-mini" ><i class="icon-ok"></i> 编辑</a>
                     <a href="?act=delete_jb&id=<?php echo $dljb_list[$i]["id"];?>" class="label label-danger label-mini" > <i class=" icon-remove-sign"></i> 删除</a>                    </td>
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
		 <button type="submit" name="check" id="del" class="btn btn-danger"  onClick="document.myform.Action.value='del_all_jb'"> <i class=" icon-remove-sign"></i> 删除已选级别 </button>
			  <input name="Action" type="hidden" id="Action" value="">
		  </header>
		  

		   <!--分页开始 -->
		  <div class='text-center'>
		  <ul class='pagination'>
		  <li><a>共有:<?php echo $totalpage;?>页&nbsp;&nbsp;当前第<?php echo $currpage;?>页,&nbsp;共有:<?php  echo $total;?>个记录&nbsp;</a></li>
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
	
 <?php } ?>	
	<!--page end -->
	
<?php 
////编辑

if($act == "edit_jb"){ 

 $id  = $_GET['id'];

 $sql = "select * from tgs_dljb  where id=".$id." limit 1";

 $res = mysql_query($sql);

 $arr = mysql_fetch_array($res);

 $dljb  = $arr['dljb'];
 $jibie  = $arr['jibie'];
 $delper  = $arr['delper'];
 $editper  = $arr['editper'];
 $checkper  = $arr['checkper'];
 $sjcheckper  = $arr['sjcheckper'];
 $zxgl = $arr['zxgl'];
 $fhgl = $arr['fhgl'];
 $thgl = $arr['thgl'];
 $lcgl  = $arr['lcgl'];
 $zsid  = $arr['zsid'];
?>

<!--page start -->
     <div class="row">
	<div class="col-lg-12">
         <section class="panel">
            <header class="panel-heading">
            <h3>代理级别修改</h3>
            </header>
           <div class="panel-body">
                             
							   <form class="form-horizontal tasi-form" enctype="multipart/form-data"  name="form1" method="post" action="?act=save_edit_jb">
                             
								 <input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
						
								    <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理级别名称</label>
                                      <div class="col-sm-3">
                                          <input type="text" class="form-control" name="dljb"  value="<?php echo $dljb?>"   >
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">代理级别名称</p></div>
                                  </div>
								  
								
								 <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">代理级别高低</label>
                                      <div class="col-sm-3">
                                        <select name="jibie" class="form-control"  id="jibie" required >
			
                 <option value="1"  <?php if($jibie=="1"){echo "selected" ;}?>>1</option>
                 <option value="2" <?php if($jibie=="2"){echo "selected" ;} ?>>2</option>
                 <option value="3" <?php if($jibie=="3"){echo "selected" ;} ?> >3</option>
                 <option value="4" <?php if($jibie=="4"){echo "selected" ;} ?> >4</option>
                 <option value="5" <?php if($jibie=="5"){echo "selected" ;} ?> >5</option>
                 <option value="6" <?php if($jibie=="6"){echo "selected" ;} ?> >6</option>
                 <option value="7" <?php if($jibie=="7"){echo "selected" ;} ?> >7</option>
                 <option value="8" <?php if($jibie=="8"){echo "selected" ;} ?> >8</option>
                 <option value="9" <?php if($jibie=="9"){echo "selected" ;} ?> >9</option>
                 <option value="10" <?php if($jibie=="10"){echo "selected" ;} ?> >10</option>
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">数字越大，级别越高，</p></div>
                                  </div>
								  
						<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">审核权限</label>
                                      <div class="col-sm-3">
                                        <select name="checkper" class="form-control"  required >
			
                 <option value="1"  <?php if($checkper=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($checkper=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台的审核下级代理权限，</p></div>
                                  </div>	


       <div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">升级权限</label>
                                      <div class="col-sm-3">
                                        <select name="sjcheckper" class="form-control" id="sjcheckper" required >
			
                 <option value="1"  <?php if($sjcheckper=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($sjcheckper=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台的自助提交升级的权限，</p></div>
                                  </div>								  
								  
					
<div class="form-group">
                                      <label class="col-sm-2 col-sm-2 control-label">编辑权限</label>
                                      <div class="col-sm-3">
                                        <select name="editper" class="form-control" id="editper" required>
			
                 <option value="1"  <?php if($editper=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($editper=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台是否可以编辑下级代理资料的权限，</p></div>
                                  </div>								  
								  
<div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">删除权限</label>
                                      <div class="col-sm-3">
                                        <select name="delper" class="form-control" id="delper" required>
			
                 <option value="1"  <?php if($delper=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($delper=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台是否可以删除下级代理的权限，</p></div>
                                  </div>	


<div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">装箱操作权限</label>
                                      <div class="col-sm-3">
                                        <select name="zxgl" class="form-control" id="zxgl" required>
			
                 <option value="1"  <?php if($zxgl=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($zxgl=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台经销商是否可以进行装箱操作，</p></div>
                                  </div>	


<div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">发货操作权限</label>
                                      <div class="col-sm-3">
                                        <select name="fhgl" class="form-control" id="fhgl" required>
			
                 <option value="1"  <?php if($fhgl=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($fhgl=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台经销商是否可以进行发货操作，</p></div>
                                  </div>	


<div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">退货操作权限</label>
                                      <div class="col-sm-3">
                                        <select name="thgl" class="form-control" id="thgl" required>
			
                 <option value="1"  <?php if($thgl=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($thgl=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台经销商是否可以进行退货操作，</p></div>
                                  </div>	


<div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">流程录入操作权限</label>
                                      <div class="col-sm-3">
                                        <select name="lcgl" class="form-control" id="lcgl" required>
			
                 <option value="1"  <?php if($lcgl=="1"){echo "selected" ;}?>>有</option>
                 <option value="0" <?php if($lcgl=="0"){echo "selected" ;} ?>>无</option>
                
               </select>	
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">本功能针对经销商平台经销商是否可以进行流程录入操作，</p></div>
                                  </div>									  
								  
								  
								  
								  <div class="form-group">
				  <label class="col-sm-2 col-sm-2 control-label">选择证书类别</label>
                                      <div class="col-sm-3">
                                        <select name="zsid" class="form-control" id="zsid"  required>
			
                  <?php 
	$ew80 = mysql_query("SELECT * FROM  tgs_zsmb order by id desc ");
     while($row = mysql_fetch_array($ew80))
     {
   $mbname = $row[mbname];
   $ezsid = $row[id];
	?>
	<option value="<?php echo $ezsid;?>" <?php if($zsid==$ezsid){echo "selected";} ?>><?php echo $mbname;?></option><?php }?> 
    </select>
                
             
                                      </div>
									   <div class="col-sm-7"> <p class="help-block">选择合适的证书类别，如没有，请先到证书管理中新增。</p></div>
                                  </div>	
								  
								  
								  <div class="form-group">
                                          <div class="col-lg-offset-2 col-lg-10">
                                              <button class="btn btn-danger" type="submit"><i class=" icon-ok"></i> 确认修改</button>
                                             
                                          </div>
                                      </div>
									  
								  </form>      
                                 </div>
                             
     </section>
	</div>
	</div>
	<!--page end -->
	<?php } ?>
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
////新增代理级别
if($act == "save_add_jb"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}

       $dljb   = trim($_POST["dljb"]);
	   $jibie   = trim($_POST["jibie"]);
	   $checkper   = trim($_POST["checkper"]);
	   $sjcheckper   = trim($_POST["sjcheckper"]);
	   $editper   = trim($_POST["editper"]);
	   $delper   = trim($_POST["delper"]);
	   $zxgl   = trim($_POST["zxgl"]);
	   $fhgl   = trim($_POST["fhgl"]);
	   $thgl   = trim($_POST["thgl"]);
	   $lcgl   = trim($_POST["lcgl"]);
	   $nzsid   = trim($_POST["zsid"]);
	   $a          = 0;
	   if($dljb==""){

	   echo "<script language='javascript'>layer.msg('级别名称不能为空！');</script>";
		   exit;
	   }	  


	   $sql="insert into tgs_dljb (dljb,jibie,checkper,sjcheckper,editper,delper,zxgl,fhgl,thgl,lcgl,zsid)values('$dljb','$jibie','$checkper','$sjcheckper','$editper','$delper','$zxgl','$fhgl','$thgl','$lcgl','$nzsid')";

	   mysql_query($sql);

    	     echo "<script language='javascript'>layer.msg('新增代理级别成功！',{icon:1,time: 2000,shift: -1}, function(){location.href='sys_dljb.php';});</script>";



	   exit; 

}


  /////批量删除
if($act == "del_all_jb")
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

		  mysql_query("delete from tgs_dljb where id='$chk[$i]' limit 1");		  

		} 

	 echo "<script language='javascript'>layer.msg('批量删除成功！');</script>";

	   echo "<script>window.location.href='sys_dljb.php'</script>";

	}

}

?>
  <?php
////单个删除//////////////////////////////////////
if($act == "delete_jb"){
	
	  if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}


      $id         = $_GET['id'];
	  if(!$id){
			   echo "<script language='javascript'>layer.msg('参数错误，删除失败!');</script>";
			   exit;
	  }
	 
	  $sql="delete from tgs_dljb where id=".$id." limit 1";

	  mysql_query($sql) or die("err:".$sql);
	echo "<script language='javascript'>layer.msg('删除成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='sys_dljb.php';});</script>";
	  exit; 
}
?>
<?php 
  ////保存编辑的代理级别名称//////////////////////////////////////

if($act == "save_edit_jb"){
	
	   if ($glqx>=2){
echo "<script language='javascript'>layer.msg('您的权限不足，如需操作，请与管理员联系!');</script>";
exit;
}

       $id         = $_POST['id'];
	   $dljb   = trim($_POST["dljb"]);
	   $jibie   = trim($_POST["jibie"]);
	   $sjcheckper   = trim($_POST["sjcheckper"]);
	   $checkper   = trim($_POST["checkper"]);
	   $editper   = trim($_POST["editper"]);
	   $delper   = trim($_POST["delper"]);
	    $zxgl   = trim($_POST["zxgl"]);
	   $fhgl   = trim($_POST["fhgl"]);
	   $thgl   = trim($_POST["thgl"]);
	   $lcgl   = trim($_POST["lcgl"]);
	   $nzsid   = trim($_POST["zsid"]);
	 
	   if(!$id){

			   echo "<script language='javascript'>layer.msg('参数错误!');</script>";

			   exit;

	  }

	      $sql="update tgs_dljb set  dljb='".$dljb."',jibie='".$jibie."',sjcheckper='".$sjcheckper."',checkper='".$checkper."',editper='".$editper."',delper='".$delper."',zxgl='".$zxgl."', fhgl='".$fhgl."',thgl='".$thgl."',lcgl='".$lcgl."', zsid='".$nzsid."'  where id=$id  limit 1";

	      mysql_query($sql);
	     echo "<script language='javascript'>layer.msg('修改成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='sys_dljb.php';});</script>";
}

 
  ?>
  </body>
</html>
