<?php
error_reporting(0);
session_start();
require(dirname(__FILE__).'/../data/head.php');
require(dirname(__FILE__).'/../data/session.php');
?>
<?php 
$sidmenu="fwm";
$submenu="index";
$act = $_GET["act"];
?>
<?php 
$sql = "select id  from tgs_code";
$query = mysql_query($sql);
$codezs = mysql_num_rows($query);

$sql = "select id  from tgs_pro";
$query = mysql_query($sql);
$productzs = mysql_num_rows($query);

$sql = "select id  from tgs_suyuan";
$query = mysql_query($sql);
$syzs = mysql_num_rows($query);
$sql = "select id  from tgs_agent";
$query = mysql_query($sql);
$agentzs = mysql_num_rows($query);



///未审核代理数
$sql = "select id from tgs_agent where shzt='2' ";
$query = mysql_query($sql);
$nodlsh = mysql_num_rows($query);

///黑名单代理数
$sql = "select id from tgs_agent where hmd='yes' ";
$query = mysql_query($sql);
$hmd = mysql_num_rows($query);

///待升级处理
$sql = "select id from tgs_agent where sqdengji<>'' ";
$query = mysql_query($sql);
$sjzs = mysql_num_rows($query);

?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
	 <meta name="renderer" content="webkit|ie-comp|ie-stand">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $cf['page_desc'] ?>">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="<?php echo $cf['page_keywords'] ?>">
    
    <title><?php echo $cf['site_name'] ?></title>
	
	 <!-- Bootstrap core CSS -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/bootstrap-reset.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo $cf['manage_themes'] ?>/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-colorpicker/css/colorpicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $cf['manage_themes'] ?>/assets/bootstrap-daterangepicker/daterangepicker.css" />

    <!-- Custom styles for this template -->
    <link href="<?php echo $cf['manage_themes'] ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $cf['manage_themes'] ?>/css/style-responsive.css" rel="stylesheet" />
	<!--图表插件 -->
	<script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/echarts.min.js"></script>
	
	
	<!--弹窗JS -->
	<script src="<?php echo $cf['manage_themes'] ?>/layer/jquery-1.9.1.min.js"></script>
<script src="<?php echo $cf['manage_themes'] ?>/layer/layer.js"></script>

</head>
  <body>
  
  <section id="container" >
      <!--header start-->
     <?php require('head.php'); ?>
      <!--header end-->
      <!--sidebar start-->
       <?php require('left.php'); ?>
      <!--sidebar end-->
	 
  <section id="main-content">
          <section class="wrapper">
	
<?php if($sjzs >0 ){?>
<div class="alert alert-block alert-danger fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong><i class=" icon-exclamation-sign"></i>  重要提醒!</strong> 有代理提交了： <strong>代理等级升级申请，</strong>请管理员及时处理。
                              </div>
<?php }?>

<?php if($nodlsh >0 ){?>
<div class="alert alert-warning fade in">
                                  <button data-dismiss="alert" class="close close-sm" type="button">
                                      <i class="icon-remove"></i>
                                  </button>
                                  <strong> <i class=" icon-bullhorn"></i>  重要提醒!</strong> 有新的代理申请： <strong>还没有审核，</strong>请管理员及时处理。
                              </div>
<?php }?>
         <!--state overview start-->
              <div class="row state-overview">


			  <div class="col-lg-3 col-sm-6">
                      <section class="panel">
                          <div class="symbol terques">
                              <i class="icon-tags"></i>
                          </div>
                          <div class="value">
                              <h1 class=" count2">
							  产品数 <span style="color:#000000;" id="number-1">  <?php echo $productzs; ?> </span>条
                               
                              </h1>
                              <p></p>
							  <p></p>
                          </div>
                      </section>
                  </div>
			  
			  
			  
			  

			  <div class="col-lg-3 col-sm-6">
                      <section class="panel">
                          <div class="symbol terques">
                              <i class=" icon-cloud"></i>
                          </div>
                          <div class="value">
                              <h1 class="count">
                                 防伪码 <span style="color:#000000;" id="number-2"><?php echo $codezs; ?></span> 条
                              </h1>
							 
							  
                          </div>
                      </section>
                  </div>
				  
				  
				      <div class="col-lg-3 col-sm-6">
                      <section class="panel">
                          <div class="symbol terques">
                              <i class="icon-user"></i>
                          </div>
                          <div class="value">
                              <h1 class=" count4">
							     代理商 <span style="color:#000000;" id="number-3">  <?php echo $agentzs; ?> </span>位
                                
                              </h1>
                             
							  
                          </div>
                      </section>
                  </div>
				  
				  
                  
                  <div class="col-lg-3 col-sm-6">
                      <section class="panel">
                          <div class="symbol terques">
                              <i class="icon-retweet"></i>
                          </div>
                          <div class="value">
                              <h1 class=" count3">
                              溯源实例 <span style="color:#000000;" id="number-4">  <?php echo $syzs; ?> </span>条   
                              </h1>
                              
                          </div>
                      </section>
                  </div>
              
              </div>
              <!--state overview end-->  
		


				  
				  
				  <!--代理图表分析 -->
				   <div class="row">	
	<!--代理级别统计 -->			   
	 <div class="col-lg-6">
                      <section class="panel">
                          <header class="panel-heading">
                             <h3>代理级别统计   </h3>
                          </header>
                          <div class="panel-body profile-activity">
                         
						
               <div id="tb_dljb" style="width: 100%;height:400px;"></div>  
<!--数据库读取 -->   			   
<?php  
$sql_t1 = "select * from tgs_dljb order by id desc";
$query = mysql_query($sql_t1);
?>

<script type="text/javascript">
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('tb_dljb'));

        // 指定图表的配置项和数据

        var 

option = {
    tooltip: {
        trigger: 'item',
        formatter: "{a} <br/>{b}: {c} ({d}%)"
    },
    legend: {
        orient: 'vertical',
        x: 'left',
        data:[
		
	<?php 
		$sql_t2 = "select * from tgs_dljb order by id desc";
$query2 = mysql_query($sql_t1);
         while($n_row = mysql_fetch_array($query2)){
			 
			$n_dljb = $n_row['dljb'];
			 
			echo "'{$n_dljb}',"; 
		 }

		?>
		
		]
    },
    series: [
        {
            name:'代理数',
            type:'pie',
            radius: ['50%', '70%'],
            avoidLabelOverlap: false,
            label: {
                normal: {
                    show: false,
                    position: 'center'
                },
                emphasis: {
                    show: true,
                    textStyle: {
                        fontSize: '30',
                        fontWeight: 'bold'
                    }
                }
            },
            labelLine: {
                normal: {
                    show: false
                }
            },
            data:[
               
		<?php 


		while($t_row = mysql_fetch_array($query)){
	
		$jbname = $t_row['dljb'];
		$jbids = $t_row['id'];
	   $sql = "select * from tgs_agent where dengji=$jbids ";
       $a = mysql_query($sql);
       $c1 = mysql_num_rows($a);
	   echo "{value:".$c1.", name:'".$jbname."'},";
	  
		
	
}
		?>
			
			   
            ]
        }
    ]
};


        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
    </script>		


				  
                             
                            
                          </div>
                      </section>
                  </div>
				  
		<!--代理区域图表分析 -->		  
	 <div class="col-lg-6">
                      <section class="panel">
                          <header class="panel-heading">
                             <h3>代理商分布图   </h3>
                          </header>
                          <div class="panel-body profile-activity">
				
              <div id="tb_quyu" style="width: 100%;height:400px;"></div>  
 <script type="text/javascript">
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('tb_quyu'));

        // 指定图表的配置项和数据
        var option = {
    title : {
        text: '代理商区域分布',
        subtext: '各区域代理分布动态图表分析报告',
        x:'center'
    },
    tooltip : {
        trigger: 'item',
        formatter: "{a} <br/>{b} : {c} ({d}%)"
    },
   
    series : [
        {
            name: '代理分布:',
            type: 'pie',
            radius : '55%',
            center: ['50%', '60%'],
            data:[
			
			 <?php 
   
         $sql = "select * from tgs_agent group by quyu desc";
         $query = mysql_query($sql);
		 while($row = mysql_fetch_array($query)){
		 $quyun = $row['quyu'];
	  
	     $qsql = "select * from tgs_agent where quyu='$quyun' ";
         $tj_qy = mysql_query($qsql);
         $tj_qyzs = mysql_num_rows($tj_qy);
	      echo "{value:".$tj_qyzs.", name:'".$quyun."'},";

}
		?>  
               
            ],
            itemStyle: {
                emphasis: {
                    shadowBlur: 10,
                    shadowOffsetX: 0,
                    shadowColor: 'rgba(0, 0, 0, 0.5)'
                }
            }
        }
    ]
};


        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
    </script>
	  
			   		

	
                          </div>
                      </section>
                  </div>			 
				  		  
				</div>  
    <!--end -->
	
	
	
		
		  
		<!--常见问题解答 -->		 
		   <div class="row">		
<!--使用问题 -->
	<!--<div class="col-lg-6">-->
 <!--                     <section class="panel">-->
 <!--                         <header class="panel-heading">-->
 <!--                         <h3>防伪码常见问题  </h3>-->
 <!--                         </header>-->
 <!--                         <div class="panel-body profile-activity">-->
                           
 <!--                             <div class="activity terques">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-bullhorn"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>系统如何实现扫码查询的？</h4>-->
 <!--                                             <p>系统提供电脑端和手机端输入防伪码(溯源码)查询，也可以通过二维码免输入扫码直接出结果。一个防伪码对应一个二维码，真正一物一码。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->
 <!--                             <div class="activity alt purple">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-book"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>如何导出二维码和印刷二维码？</h4>-->
 <!--                                             <p>二维码是根据防伪码数据自动生成的。一个防伪码自动对应一个二维码，您只需要在导出时选择导出二维码（导出的是一个二维码字符串），印刷厂或标签打印机会根据这个二维码字符串自动生成二维码。您只需要将导出的数据发给印刷厂即可。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->
 <!--                             <div class="activity blue">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-bullhorn"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>可不可以提前印好防伪码？</h4>-->
 <!--                                             <p>可以的。先生成好防伪码，然后拿到印刷厂印刷好，后台可批量实现防伪码对应的内容修改，包括产品内容，溯源信息，代理所属情况等。真正的实现在防伪码不变的情况下，非常方便的批量修改防伪码内容，比如按物流码，按批次，按ID段等批量修改！</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->

 <!--                             <div class="activity alt green">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-book"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow-alt"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>我只想做追溯查询可以吗？</h4>-->
 <!--                                             <p>可以的。在防伪码参数设置中，可以设置不显示防伪结果，只显示溯源内容。用户通过查询防伪码即可显示溯源内容。溯源信息可以分批增加，可以按批次，按ID，按产品等赋值给防伪码。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->

 <!--                         </div>-->
						  
 <!--                     </section>-->
 <!--                 </div>-->
				  <!--使用问题 -->	
				  
				  
				  <!--使用问题 -->
	<!--<div class="col-lg-6">-->
 <!--                     <section class="panel">-->
 <!--                         <header class="panel-heading">-->
 <!--                            <h3>代理管理常见问题     </h3>-->
 <!--                         </header>-->
 <!--                         <div class="panel-body profile-activity">-->
                         
						 
	<!--					   <div class="activity alt green">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-beer"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow-alt"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>代理级别相关说明</h4>-->
 <!--                                             <p>系统除了可以设置代理的级别外，还可以定义级别的高低，数字越大，级别越高。 您还可以定义级别的权限，比如是否可以审核下级代理，或者删除修改下级代理信息等。您还可以为每个等级指定不同的证书模板哦。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->

						 
						 
 <!--                             <div class="activity terques">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-shopping-cart"></i>-->
 <!--                                 </span>-->
								  
						
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>可以实现邀请注册发展下级代理吗？</h4>-->
 <!--                                             <p>可以的。系统可以实现无限下级功能，在代理商平台可以获得自己专属邀请注册链接，通过该链接注册的代理即自动成为您的下级代理。下级代理再发展的代理，同样也是您的下级，无限循环。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->
 <!--                             <div class="activity alt purple">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-rocket"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow-alt"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>有没有注册了或审核成功后短信提醒？</h4>-->
 <!--                                             <p>没有的。该功能需付费，通用版本没有该功能。</p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->
 <!--                             <div class="activity blue">-->
 <!--                                 <span>-->
 <!--                                     <i class="icon-bullhorn"></i>-->
 <!--                                 </span>-->
 <!--                                 <div class="activity-desk">-->
 <!--                                     <div class="panel">-->
 <!--                                         <div class="panel-body">-->
 <!--                                             <div class="arrow"></div>-->
 <!--                                             <i class=" icon-time"></i>-->
 <!--                                             <h4>代理证书可以自己设计吗？</h4>-->
 <!--                                             <p>可以的。为了更方便您设计代理证书，我们的系统采用拖拉排版的方式在线设计证书，您只需要动动鼠标，就可以完成证书的编辑。证书上的字段可以自由删除或增加，自动对应相应代理信息。甚至您还可以增加任意文本进行排版。字体，字号，颜色可自由定义。 </p>-->
 <!--                                         </div>-->
 <!--                                     </div>-->
 <!--                                 </div>-->
 <!--                             </div>-->

                            
 <!--                         </div>-->
 <!--                     </section>-->
 <!--                 </div>-->
				  <!--使用问题 -->	
				  		  
				</div>  
    <!--常见问题结束 -->  
		  
		  
		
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
  
  <!--数据展示文字滚动js-->
		<script type="text/javascript" src="<?php echo $cf['manage_themes'] ?>/js/countUp.js"></script>
		<script type="text/javascript">
			var options = {
				useEasing: true,
				useGrouping: true,
				separator: ',',
				decimal: '',
			};
			var num =  new CountUp("number-1",  0, <?php echo $productzs; ?>,      0, 2, options);
			var num2 = new CountUp("number-2", 0, <?php echo $codezs; ?>,      0, 2, options);
			var num3 = new CountUp("number-3", 0, <?php echo $agentzs; ?>, 0, 2, options);
			var num4 = new CountUp("number-4", 0, <?php echo $syzs; ?>, 0, 2, options);
			//-------CountUp("id","初始化"，"结束"，"小数"，"数字滚动时间","options")
			num.start();
			num2.start();
			num3.start();
			num4.start();
		</script>
  

 
  </body>
</html>
