<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="cpgl";
$submenu="listcp";
$act = $_GET["act"];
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
	 $pro_list = array();
    $pro_name = trim($_REQUEST['pro_name']);	
	$cptxm     = trim($_REQUEST['cptxm']);		
	$cpbh    = trim($_REQUEST['cpbh']);
     $qupz        = trim($_REQUEST['qupz']);
    $sql="select * from tgs_pro where 1";//读取查询记录表
     if($pro_name != ""){
    $sql.=" and  pro_name like '%$pro_name%'";
     } 
 if($cptxm != ""){
    $sql.=" and  cptxm like '%$cptxm%'";
     } 
 if($cpbh != ""){
    $sql.=" and  cpbh like '%$cpbh%'";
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
		 $pro_list[] = $arr;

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
        <div class="panel-body">
        <form action="?" method="post" name="form1" class="form-inline">
		
          <div class="form-group">
           <label class="sr-only" >产品名称</label>          
		   <input type="text" name="pro_name"  class="form-control"   style="width:220px;"  placeholder="产品名称"/>		   
            </div>
			<div class="form-group">
           <label class="sr-only" >产品编号</label>          
		   <input type="text" name="cpbh"  class="form-control"    style="width:220px;"  placeholder="产品编号"/>		   
            </div>
			
			<div class="form-group">
           <label class="sr-only" >产品条码</label>          
		   <input type="text" name="cptxm"  class="form-control"   style="width:220px;" placeholder="输入或扫描条形码"/>		   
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
          <h4>产品列表
		 </h4>
		    </header>
            <table class="table table-striped table-advance table-hover">
              <thead>
                <tr>
                  <th><INPUT TYPE="checkbox" NAME="chkAll" id="chkAll" title="全选"  onclick="CheckAll(this.form)"></th>
                  <th >ID</th>
                  <th>产品图片</th>
                  <th>产品名称</th>
				  <th>产品编号</th>
				  <th>产品条形码</th>
                  <th>产品介绍</th>
				  <th>操作</th>
                </tr>
              </thead>
             
              <tbody>
			  <?php for($i=0;$i<count($pro_list);$i++){?>
                <tr>
                  <td><input name="chk[]" type="checkbox" id="chk[]" value="<?php echo $pro_list[$i]["id"];?>"></td>
                  <td><?php echo $pro_list[$i]["id"];?></td>
                  <td >
				  <div class="cppic-heading alt ">
			  <a ><img src="<?php if ($pro_list[$i]["cppic"]=="") {echo "/upload/image/nopic.jpg"; }else{echo $pro_list[$i]["cppic"];}?>" alt="产品图片" > </a>
</div>                  </td>

                  <td ><a href="edit_cp.php?act=edit_pro&id=<?php echo $pro_list[$i]["id"];?>" title="编辑"><?php echo $pro_list[$i]["pro_name"];?></a></td>
                  <td><?php echo $pro_list[$i]["cpbh"];?></td>
<td><?php echo $pro_list[$i]["cptxm"];?></td>
				  <td><span onclick="ew80_cplist<?php echo $pro_list[$i]["id"];?>()" class="ew80_ontext "><i class="icon-eye-open" ></i>预览</span></td>
				   <script>
				  
				  function ew80_cplist<?php echo $pro_list[$i]["id"];?>(){
layer.open({
  type: 2,
  title: '预览',
  skin: 'layui-layer-rim', //加上边框
  area: ['600px', '640px'], //宽高
  content: "view_cp.php?act=view_pro&id=<?php echo $pro_list[$i]["id"];?>"
});  
				  }
</script>
				  
				  
                  <td><a href="edit_cp.php?act=edit_pro&id=<?php echo $pro_list[$i]["id"];?>" class="label label-success label-mini" ><i class="icon-ok"></i> 编辑</a>
                     <span  class="label label-danger label-mini  ew80_ontext" onclick ="delcp<?php echo $pro_list[$i]["id"];?>()"> <i class=" icon-remove-sign"></i> 删除</span>           

<script>
 //询问框
function delcp<?php echo $pro_list[$i]["id"];?>(){

layer.confirm('真的要删除该产品吗？', {
  btn: ['确认','取消'] //按钮
}, function(){
 location.href='?act=delete_pro&id=<?php echo $pro_list[$i]["id"];?>'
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
		 <button type="submit" name="check" id="del" class="btn btn-danger"  onClick="document.myform.Action.value='del_all_cp'"> <i class=" icon-remove-sign"></i> 删除已选产品 </button>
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
if($act == "del_all_cp")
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

		  mysql_query("delete from tgs_pro where id='$chk[$i]' limit 1");		  

		} 

		echo "<script>alert('删除成功');location.href=''</script>";

	}

}

?>
  <?php
////单个删除产品//////////////////////////////////////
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
	 
	  $sql="delete from tgs_pro where id=".$id." limit 1";

	  mysql_query($sql) or die("err:".$sql);
	echo "<script language='javascript'>layer.msg('产品删除成功！',{icon:1,time: 1000,shift: -1}, function(){location.href='list_cp.php';});</script>";
	  exit; 
}
?>
  </body>
</html>
