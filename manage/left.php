<aside>
          <div id="sidebar"  class="nav-collapse ">
              <!-- sidebar menu start-->
              <ul class="sidebar-menu" id="nav-accordion">
                  
				  
				  
				  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="cpgl"){echo 'class="active"';}?> >
                          <i class=" icon-leaf"></i>
                          <span>产品管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="addcp"){echo 'class="active"';} ?> ><a  href="add_cp.php">新增产品</a></li>
                          <li <?php if($submenu =="listcp"){echo 'class="active"';} ?> ><a  href="list_cp.php">产品管理</a></li>
                      </ul>
                  </li>
				  
				  
				  
				  <li class="sub-menu" >
                      <a href="javascript:;" <?php if($sidmenu =="fwm"){echo 'class="active"';}?>>
                          <i class=" icon-qrcode"></i>
                          <span>防伪码管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="addfwm"){echo 'class="active"';} ?>><a  href="add_fwm.php">批量生成防伪码</a></li>
                          <li <?php if($submenu =="oneadd"){echo 'class="active"';} ?>><a  href="add_one_fwm.php">单个生成防伪码</a></li>	                       						  
                          <li <?php if($submenu =="edit_code"){echo 'class="active"';} ?>><a  href="edit_fwm_all.php">批量修改防伪码</a></li>
						  <li <?php if($submenu =="del_code"){echo 'class="active"';} ?>><a  href="del_fwm_all.php">批量删除防伪码</a></li>
						  <li <?php if($submenu =="zt_code"){echo 'class="active"';} ?>><a  href="zt_fwm.php">防伪码状态修改</a></li>
						  <li <?php if($submenu =="code_import"){echo 'class="active"';} ?>><a  href="import_fwm.php">批量导入防伪码</a></li>
						  <li <?php if($submenu =="code_export"){echo 'class="active"';} ?>><a  href="export_fwm.php">批量导出防伪码</a></li>
						  <li <?php if($submenu =="fwmlist"){echo 'class="active"';} ?>><a  href="list_fwm.php">防伪码管理列表</a></li>
                      </ul>
                  </li>

                  

				  
				 
<li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="lcgl"){echo 'class="active"';}?>>
                          <i class="icon-tags"></i>
                          <span>流程记录管理</span>
						 
                      </a>
                      <ul class="sub">
					   <li <?php if($submenu =="add_lcfl"){echo 'class="active"';} ?>><a  href="add_lc.php">新增流程类别</a></li>
                          <li <?php if($submenu =="lcfl"){echo 'class="active"';} ?>><a  href="list_lc.php">流程类别管理</a></li>
						  <li <?php if($submenu =="edit_lcsy"){echo 'class="active"';} ?>><a  href="add_lczs.php">录入流程记录</a></li>
                          <li <?php if($submenu =="list_lcsy"){echo 'class="active"';} ?>><a  href="list_lcsy.php">流程记录管理</a></li>
						 
                      </ul>
                  </li>
				  

				 
				  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="sygl"){echo 'class="active"';}?>>
                          <i class="icon-retweet"></i>
                          <span>溯源实例管理</span>
						 
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="add_sy"){echo 'class="active"';} ?>><a  href="add_suyuan.php">新增溯源实例</a></li>
						  <li <?php if($submenu =="list_suyuan"){echo 'class="active"';} ?>><a  href="list_suyuan.php">溯源实例管理</a></li>
                          <li <?php if($submenu =="edit_suyuan"){echo 'class="active"';} ?>><a  href="edit_suyuan_all.php">批量溯源操作</a></li>
						  
						  <li <?php if($submenu =="history_suyuan"){echo 'class="active"';} ?> ><a  href="history_suyuan.php">溯源操作记录</a></li>
                      </ul>
                  </li>
				  
                 
				 
				
				   
                  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="zx"){echo 'class="active"';}?> >
                          <i class="icon-th"></i>
                          <span>装箱管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="box_min"){echo 'class="active"';} ?>><a  href="box_min.php">产品单个装箱</a></li>
                          <li <?php if($submenu =="box_big"){echo 'class="active"';} ?>><a  href="box_big.php">大箱装小箱</a></li>
						 
                          <li <?php if($submenu =="list_box"){echo 'class="active"';} ?>><a  href="list_box.php">小箱列表管理</a></li>
						   <li <?php if($submenu =="list_box_big"){echo 'class="active"';} ?>><a  href="list_box_big.php">大箱列表管理</a></li>
                          <li <?php if($submenu =="box_log"){echo 'class="active"';} ?>><a  href="box_log.php">装箱记录管理</a></li>
                         
                      </ul>
                  </li>
				  
				  
				  <li class="sub-menu">
                    <a href="javascript:;" <?php if($sidmenu =="fh"){echo 'class="active"';}?> >
                          <i class="icon-truck"></i>
                          <span>发货管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="fh_dg"){echo 'class="active"';} ?>><a  href="fh_dg.php">单个发货</a></li>
                           <li <?php if($submenu =="fh_zx"){echo 'class="active"';} ?>><a  href="fh_zx.php">整箱发货</a></li>
                          <li <?php if($submenu =="fh_log"){echo 'class="active"';} ?>><a  href="fh_log.php">发货记录管理</a></li>
                         
                      </ul>
                  </li>
				  
				  
				   <li class="sub-menu">
                    <a href="javascript:;" <?php if($sidmenu =="th"){echo 'class="active"';}?> >
                          <i class=" icon-minus-sign"></i>
                          <span>退货管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="th_dg"){echo 'class="active"';} ?>><a  href="th_dg.php">单个退货</a></li>
                           <li <?php if($submenu =="th_zx"){echo 'class="active"';} ?>><a  href="th_zx.php">整箱退货</a></li>
                          <li <?php if($submenu =="th_log"){echo 'class="active"';} ?>><a  href="th_log.php">退货记录管理</a></li>
                         
                      </ul>
                  </li>
				  
				  
		
		 <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="dlgl"){echo 'class="active"';}?> >
                          <i class="icon-group"></i>
                          <span>代理商管理</span>
						  <?php  
						  $sql = "select * from tgs_agent where shzt>1 ";
$query = mysql_query($sql);
if(mysql_num_rows($query)>0)
{	
$ysh="yes";
}
?>	
<?php 

$sql = "select * from tgs_agent where sqdengji<>'' ";
$query = mysql_query($sql);
$sjzs = mysql_num_rows($query);

?>
							  
					
						 <?php if ($ysh=="yes"){?><span class="badge bg-important" style="font-size:10px;">审</span><?php }?>
						  <?php if ($sjzs > 0){?><span class="badge bg-important" style="font-size:10px;">升</span><?php }?>
						

                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="add_dl"){echo 'class="active"';} ?>><a  href="add_agent.php">新增代理商</a></li>
                          <li <?php if($submenu =="listagent"){echo 'class="active"';} ?>> <a  href="list_agent.php">代理商管理 </a></li>
						  
                         
						 <li <?php if($submenu =="dljbsys"){echo 'class="active"';} ?>><a  href="sys_dljb.php">代理级别设置</a></li>
						 
						  <li <?php if($submenu =="improtdl"){echo 'class="active"';} ?>><a  href="import_agent.php">代理商导入</a></li>
                         <li <?php if($submenu =="exportdl"){echo 'class="active"';} ?>><a  href="export_agent.php">代理商导出</a></li>
                      </ul>
                  </li>
				 
                   <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="zsmb"){echo 'class="active"';}?> >
                          <i class="icon-magic"></i>
                          <span>证书管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="addzs"){echo 'class="active"';} ?> ><a  href="add_zs.php">新增证书分类</a></li>
						
                         <li <?php if($submenu =="zslist"){echo 'class="active"';} ?>><a  href="list_zs.php">证书分类管理</a></li>
						  
						 
                         
                      </ul>
                  </li>
                  
		
               
				  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="cx_list"){echo 'class="active"';}?>>
                          <i class="icon-zoom-in"></i>
                          <span>查询记录</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="cfw"){echo 'class="active"';} ?>><a  href="list_cx_fw.php?act=cfw">防伪码查询记录</a></li>
                          <li <?php if($submenu =="cdl"){echo 'class="active"';} ?>><a  href="list_cx_dl.php?act=cdl">代理商查询记录</a></li>
              
                         
                      </ul>
                  </li>

                 
				  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="sys"){echo 'class="active"';}?> >
                          <i class="icon-wrench"></i>
                          <span>系统参数设置</span>
                      </a>
                      <ul class="sub">
                         <li <?php if($submenu =="sysset"){echo 'class="active"';} ?>><a  href="set_sys.php">系统全局配置</a></li>
						    <li <?php if($submenu =="sysfw"){echo 'class="active"';} ?> ><a  href="set_fw.php">防伪参数配置</a></li>
                         <li <?php if($submenu =="sysdl"){echo 'class="active"';} ?>><a  href="set_agent.php">代理参数配置</a></li>
						  
						  
						 
                        
                      </ul>
                  </li>
				  
				    <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="admin"){echo 'class="active"';}?>>
                          <i class="icon-lock"></i>
                          <span>管理和帐号</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="listadmin"){echo 'class="active"';} ?>><a  href="list_admin.php">管理员列表</a></li>
                         <li <?php if($submenu =="addadmin"){echo 'class="active"';} ?> ><a  href="add_admin.php">新增管理员</a></li>
                      </ul>
                  </li>
				  
				  <li class="sub-menu">
                      <a href="javascript:;" <?php if($sidmenu =="db"){echo 'class="active"';}?>>
                          <i class=" icon-tasks"></i>
                          <span>数据管理</span>
                      </a>
                      <ul class="sub">
                          <li <?php if($submenu =="sysbf"){echo 'class="active"';} ?>><a  href="dbback.php">数据库备份</a></li>
                         <!--<li <?php if($submenu =="addadmin"){echo 'class="active"';} ?> ><a  href="add_admin.php">文件管理</a></li> -->
                      </ul>
                  </li>

              </ul>
			  <div style="height:20px;"></div>
              <!-- sidebar menu end-->
          </div>
      </aside>
  
  