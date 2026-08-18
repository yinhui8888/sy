<header class="header white-bg">
            
            <!--logo start-->
            <a href="main.php" class="logo"><img src="<?php echo $cf['manage_themes'] ?>/img/admin_logo.png" style="margin-top:-15px;margin-left:-15px;"></img></a>
            <!--logo end-->
			 <div class="sidebar-toggle-box">
              <div data-original-title="Toggle Navigation" data-placement="right" class="icon-reorder tooltips"></div>
          </div>
            <div class="nav notify-row" id="top_menu">
                <!--  notification start -->
                <ul class="nav top-menu">
                   
                   
                  
                   
				   
				    
					
					<!-- 切换前后台开始 -->
                  
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon-tasks"></i> <span style="font-size:15px">前台浏览</span>
                            
                        </a>
                        <ul class="dropdown-menu extended tasks-bar">
                            <div class="notify-arrow notify-arrow-red"></div>
                            <li>
                                <p class="red">可以快速切换到前台浏览</p>
                            </li>
							
                            <li>
                                <a  href="../index.php" target="_blank">
                                    <span class="label label-warning"><i class="icon-bolt"></i></span>
                                  
                                     <span class="small italic" style="color:#999999; font-size:14px;">前台防伪溯源查询</span>
                                </a>
                            </li>
							
                             <li>
                                <a  href="../agent.php" target="_blank">
                                    <span class="label label-warning"><i class="icon-bolt"></i></span>
                                  
                                     <span class="small italic" style="color:#999999; font-size:14px;">前台代理商授权查询</span>
                                </a>
                            </li>
                         
                             <li>
                                <a  href="../reg.php" target="_blank">
                                    <span class="label label-warning"><i class="icon-bolt"></i></span>
                                  
                                     <span class="small italic" style="color:#999999; font-size:14px;">前台代理商申请</span>
                                </a>
                            </li>
							
                           
                        </ul>
                    </li>
                    <!-- settings end -->
                    <!-- 切换前后台结束-->
					
                </ul>
                <!--  notification end -->
            </div>
            <div class="top-nav ">
                <!--search & user info start-->
                <ul class="nav pull-right top-menu">
                   <!--  <li>
                        <input type="text" class="form-control search" placeholder="Search">
                    </li>-->
                    <!-- user login dropdown start-->
					 <?php   
							$sql = mysql_query("SELECT * FROM  tgs_admin  where username='".$_SESSION[Adminname]."' limit 1 ");
                            $arr = mysql_fetch_array($sql);
							$glyxm  = $arr['glyxm'];
							$admin_pic  = $arr['admin_pic'];
							$myids  = $arr['id'];
							?>
                    <li class="dropdown">
                        <a  data-toggle="dropdown"  class="dropdown-toggle" href="#">
                            <img src="<?php if ($admin_pic=="") {echo "/upload/image/noface.jpg"; }else{echo $admin_pic;}?>" alt="管理员头像"  style="width:25px; height:25px;border-radius:50%" >
                            <span class="username">
							
							
							<?php echo $glyxm;?>
							<?php
							$glqx=$_SESSION[glqx];
							 switch($glqx){
							  case 1:
							  echo '[ 超级管理员 ]';
							  break;
							  case 2:
							  echo '[ 操作员 ]';
							  break;
						     case 3:
							 echo '[ 信息员 ]';
							 break;
							 default:
							 echo "<script>location.href='index.php' ;</script>";
							 }
							 
							 ?></span>
                            <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu extended logout">
                            <div class="log-arrow-up"></div>
                            <li><a href="edit_admin.php?act=edit_admin&id=<?php echo $myids;?>"><i class=" icon-suitcase"></i>资料修改</a></li>
                            <li><a href="set_sys.php"><i class="icon-cog"></i> 系统配置</a></li>
                         <li><a href="/index.php" target="blank"><i class=" icon-home"></i>系统前台</a></li>
                            <li><a href="index.php?act=logout"><i class="icon-key"></i>安全退出</a></li>
                        </ul>
                    </li>
                    <!-- user login dropdown end -->
                </ul>
                <!--search & user info end-->
            </div>
        </header>