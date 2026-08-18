set charset utf8;
CREATE TABLE `tgs_admin` (
  `id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `password` varchar(40) NOT NULL,
  `glqx` varchar(255) NOT NULL,
  `glyxm` varchar(100) DEFAULT NULL,
  `admin_pic` varchar(255) DEFAULT NULL,
  `logins` mediumint(9) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
insert into `tgs_admin`(`id`,`username`,`password`,`glqx`,`glyxm`,`admin_pic`,`logins`) values('1','admin','00ba7ceab606427071d5d755ea99e976','1','管理员','','10');
CREATE TABLE `tgs_agent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agentid` varchar(50) DEFAULT NULL,
  `product` varchar(255) DEFAULT NULL,
  `quyu` varchar(100) DEFAULT NULL,
  `url` varchar(100) DEFAULT NULL,
  `about` longtext,
  `addtime` date DEFAULT NULL,
  `jietime` date DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `tel` varchar(100) DEFAULT NULL,
  `face` varchar(255) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `idcard` varchar(80) DEFAULT NULL,
  `qq` varchar(100) DEFAULT NULL,
  `weixin` varchar(100) DEFAULT NULL,
  `dizhi` varchar(255) DEFAULT NULL,
  `beizhu` varchar(255) DEFAULT NULL,
  `hits` int(11) DEFAULT '0',
  `query_time` datetime DEFAULT NULL,
  `dkpic` varchar(255) DEFAULT NULL,
  `sjdl` varchar(255) DEFAULT NULL,
  `hmd` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `sqtime` varchar(100) DEFAULT NULL,
  `sqdengji` varchar(255) DEFAULT NULL,
  `applytime` date DEFAULT NULL,
  `dengji` varchar(255) DEFAULT NULL,
  `shzt` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agentid` (`agentid`),
  UNIQUE KEY `phone` (`phone`),
  UNIQUE KEY `weixin` (`weixin`),
  KEY `product` (`product`),
  KEY `name` (`name`),
  KEY `quyu` (`quyu`),
  KEY `qq` (`qq`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
insert into `tgs_agent`(`id`,`agentid`,`product`,`quyu`,`url`,`about`,`addtime`,`jietime`,`name`,`tel`,`face`,`phone`,`idcard`,`qq`,`weixin`,`dizhi`,`beizhu`,`hits`,`query_time`,`dkpic`,`sjdl`,`hmd`,`password`,`sqtime`,`sqdengji`,`applytime`,`dengji`,`shzt`) values('1','WS2018012378','8','广东','','','2018-01-23','2019-01-23','欧普','','','13112345678','123456789012345678','12345678','oupu','','','0','','','','no','e10adc3949ba59abbe56e057f20f883e','','','','1','1');
CREATE TABLE `tgs_box` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txm` longtext,
  `box` longtext,
  `zxdate` datetime DEFAULT NULL,
  `fhdate` datetime DEFAULT NULL,
  `zxclass` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_box_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `czy` varchar(50) NOT NULL,
  `zxm` varchar(255) NOT NULL,
  `zxdate` datetime NOT NULL,
  `ip` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bianhao` varchar(50) DEFAULT NULL,
  `txm` varchar(50) DEFAULT NULL,
  `riqi` varchar(255) DEFAULT NULL,
  `product` varchar(100) DEFAULT NULL,
  `zd1` varchar(250) DEFAULT NULL,
  `zd2` varchar(250) DEFAULT 'www.baidu.com',
  `suyuan` varchar(255) DEFAULT NULL,
  `qiyong` varchar(20) DEFAULT 'yes',
  `hits` int(11) DEFAULT '0',
  `query_time` datetime DEFAULT NULL,
  `adddate` date DEFAULT NULL,
  `zbox` varchar(10) DEFAULT 'no',
  `fahuo` varchar(10) DEFAULT 'no',
  PRIMARY KEY (`id`),
  UNIQUE KEY `bianhao` (`bianhao`),
  KEY `txm` (`txm`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;
insert into `tgs_code`(`id`,`bianhao`,`txm`,`riqi`,`product`,`zd1`,`zd2`,`suyuan`,`qiyong`,`hits`,`query_time`,`adddate`,`zbox`,`fahuo`) values('12','7JG779PMY2NR7P','1142272766935','202106251029017','9','1','www.baidu.com','','yes','4','2021-06-25 10:31:44','2021-06-25','no','no');
insert into `tgs_code`(`id`,`bianhao`,`txm`,`riqi`,`product`,`zd1`,`zd2`,`suyuan`,`qiyong`,`hits`,`query_time`,`adddate`,`zbox`,`fahuo`) values('13','JK95FL8Z7DNR7Z','2754847319646','202106251040543','9','1','www.baidu.com','','yes','0','','2021-06-25','no','no');
insert into `tgs_code`(`id`,`bianhao`,`txm`,`riqi`,`product`,`zd1`,`zd2`,`suyuan`,`qiyong`,`hits`,`query_time`,`adddate`,`zbox`,`fahuo`) values('14','JUX6JPC5ZBWNJU','6847127127388','202106251045054','9','1','www.baidu.com','','yes','0','','2021-06-25','no','no');
insert into `tgs_code`(`id`,`bianhao`,`txm`,`riqi`,`product`,`zd1`,`zd2`,`suyuan`,`qiyong`,`hits`,`query_time`,`adddate`,`zbox`,`fahuo`) values('15','PETZJDHU29TR2Z','3398668442867','202106251046462','9','1','www.baidu.com','','yes','6','2021-06-25 10:47:01','2021-06-25','no','no');
CREATE TABLE `tgs_config` (
  `id` mediumint(9) NOT NULL AUTO_INCREMENT,
  `parentid` smallint(6) NOT NULL DEFAULT '1',
  `code` varchar(30) NOT NULL,
  `code_name` varchar(30) NOT NULL,
  `code_value` text,
  `store_range` varchar(50) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8;
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('1','1','site_url','系统网址','http://sy.dongdongdake.top','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('2','1','site_name','系统名称','牛羊肉批发防伪防窜货溯源系统','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('3','1','timezone','默认时间','0','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('4','1','time_format','系统日期格式','Y-m-d H:i:s','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('5','1','site_lang','系统语言','zh_cn','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('6','1','text_type','','1','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('7','1','site_themes','防伪系统皮肤','fw_01','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('8','1','agent_themes','代理商系统皮肤','agent','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('10','1','yzm_status','是否启用验证码','0','','checkbox');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('11','1','page_title','','','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('12','1','page_keywords','系统关键词','防伪防窜货,二维码防伪,农产品溯源,产品溯源','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('13','1','page_desc','系统描述','防伪防防窜货和溯源系统','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('14','1','site_close','网站是否关闭','','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('15','1','site_close_reason','网站关闭原因','','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('16','1','notices','防伪查询说明','<p>
	输入您要查询的防伪码(溯源码)内容。
</p>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('17','1','notice_1','防伪码首次查询','<p style=&quot;line-height:20.8px;&quot;>
	<span style=&quot;font-size:20px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>恭喜，您查询的是本公司正品！</strong></span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>您查询的防伪码是：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;line-height:20.8px;color:#C00000;&quot;>{{bianhao}}</span></span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>防伪码所属产品：{{product}}</span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>所属经销商：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;color:#3F3F3F;line-height:20.8px;&quot;>{{zd1}}</span></span> 
</p>
<p style=&quot;line-height:15px;&quot;>
	<span style=&quot;font-size:16px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>该防伪码为首次查询！</strong></span> 
</p>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('32','1','sms_qm','短信接口地址','阿里云短信测试专用','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('18','1','notice_2','防伪码非首次查询','<p style=&quot;line-height:20.8px;&quot;>
	<span style=&quot;font-size:20px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>恭喜，您查询的是本公司正品！</strong></span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>您查询的防伪码是：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;line-height:20.8px;color:#C00000;&quot;>{{bianhao}}</span></span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>防伪码所属产品：{{product}}</span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>所属经销商：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;color:#3F3F3F;line-height:20.8px;&quot;>{{zd1}}</span></span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>首次查询时间：{{query_time}}</span> 
</p>
<p style=&quot;line-height:2em;&quot;>
	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>查询次数：{{hits}}</span> 
</p>
<p>
	<br />
</p>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('19','1','notice_3','防伪码未找到','<p>
	没有找到您查询的防伪码，谨防假冒！
</p>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('20','1','agents','代理查询说明','<div style=&quot;text-align:left;&quot;>
	<span style=&quot;line-height:1.5;color:#000000;font-family:‘Microsoft YaHei‘;font-size:18px;&quot;>请输入查询条件。支持电脑/手机端自适</span> 
</div>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('21','1','agent_1','代理首次查询','<table width=&quot;800&quot; height=&quot;362&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>
  <tr>
    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/yes.png&quot; width=&quot;47&quot; height=&quot;47&quot; /></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>该代理商是本公司正规代理！</span></td>
  </tr>
  <tr>
    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>该代理信息是第<span class=&quot;red&quot;>{{hits}}</span>次查询！ </span></td>
  </tr>
  <tr>
    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>在证书上点右键，选择图片另存为 可保存证书到本地 </span></td>
  </tr>
  <tr>
    <td height=&quot;43&quot; align=&quot;left&quot; valign=&quot;middle&quot;>&nbsp;</td>
  </tr>
  <tr>
    <td height=&quot;43&quot; align=&quot;center&quot; valign=&quot;middle&quot;><img src=&quot;zs/myzs.php?keyword={{agentid}}&quot; /></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;><button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onclick=&quot;history.go(-1)&quot;>点击重新查询</button></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;left&quot; valign=&quot;top&quot;>&nbsp;</td>
  </tr>
</table>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('22','1','agent_2','代理查询非首次','<table width=&quot;800&quot; height=&quot;362&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>
  <tr>
    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/yes.png&quot; width=&quot;47&quot; height=&quot;47&quot; /></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>该代理商是本公司正规代理！</span></td>
  </tr>
  <tr>
    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>该代理信息是第<span class=&quot;red&quot;>{{hits}}</span>次查询！ </span></td>
  </tr>
  <tr>
    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>在证书上点右键，选择图片另存为 可保存证书到本地 </span></td>
  </tr>
  <tr>
    <td height=&quot;43&quot; align=&quot;left&quot; valign=&quot;middle&quot;>&nbsp;</td>
  </tr>
  <tr>
    <td height=&quot;43&quot; align=&quot;center&quot; valign=&quot;middle&quot;><img src=&quot;zs/myzs.php?keyword={{agentid}}&quot; /></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;><button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onclick=&quot;history.go(-1)&quot;>点击重新查询</button></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;left&quot; valign=&quot;top&quot;>&nbsp;</td>
  </tr>
</table>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('23','1','agent_3','代理未找到','<table width=&quot;800&quot; height=&quot;231&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>
  <tr>
    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/x.png&quot; width=&quot;47&quot; height=&quot;47&quot; ></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>对不起，没有找到相关的代理商信息！</span></td>
  </tr>
  <tr>
    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>如有疑问，请与我们联系</span></td>
  </tr>
  <tr>
    <td height=&quot;55&quot; align=&quot;center&quot;> <button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onClick=&quot;history.go(-1)&quot;>点击重新查询</button></td>
  </tr>
</table>','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('24','1','list_num','分页数','100','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('9','1','manage_themes','后台模板','../themes/manage','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('26','1','com_name','公司名称','内蒙古牛羊肉','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('27','1','agent_ew','证书编号前缀','WS','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('28','1','fwm_max_so','限制防伪码最大查询次数','100','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('29','1','fwm_view','是否显示防伪内容','yes','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('30','1','agent_view','是否显示代理信息','yes','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('31','1','cp_view','是否在防伪页显示产品描述','yes','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('33','1','sms_user','短信接口用户名','','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('34','1','sms_key','短信接口密钥','','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('35','1','sms_mb_shtg','代理审核通过短信模板','SMS_94715077','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('36','1','sms_mb_qxsh','代理审核被取消短信模板','SMS_94675069','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('37','1','sms_mb_hmd','代理被列为黑名单短信通知模板','SMS_94660070','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('38','1','sms_mb_qxhmd','代理被取消黑名短信通知模板','SMS_94735070','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('39','1','sms_mb_txsh','提醒上级代理审核代理申请短信通知','SMS_94765066','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('40','1','AppID','AppID','wx','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('41','1','AppSecret','AppSecret','3','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('42','1','lc_view','是否显示流程记录','yes','','text');
insert into `tgs_config`(`id`,`parentid`,`code`,`code_name`,`code_value`,`store_range`,`type`) values('43','1','admin_phone','管理员手机号','17648192075','','text');
CREATE TABLE `tgs_dljb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dljb` varchar(100) NOT NULL,
  `checkper` varchar(50) DEFAULT NULL,
  `editper` varchar(50) DEFAULT NULL,
  `jibie` varchar(50) DEFAULT NULL,
  `delper` varchar(50) DEFAULT NULL,
  `sjcheckper` varchar(50) DEFAULT NULL,
  `zxgl` varchar(50) DEFAULT NULL,
  `fhgl` varchar(50) DEFAULT NULL,
  `thgl` varchar(50) DEFAULT NULL,
  `lcgl` varchar(50) DEFAULT NULL,
  `zsid` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
insert into `tgs_dljb`(`id`,`dljb`,`checkper`,`editper`,`jibie`,`delper`,`sjcheckper`,`zxgl`,`fhgl`,`thgl`,`lcgl`,`zsid`) values('1','董事','1','1','10','1','1','1','1','1','1','2');
CREATE TABLE `tgs_fh_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `czsm` longtext,
  `czy` varchar(100) NOT NULL,
  `czdate` datetime NOT NULL,
  `czip` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_hisagent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keyword` varchar(50) DEFAULT NULL,
  `addtime` datetime DEFAULT '0000-00-00 00:00:00',
  `addip` varchar(40) DEFAULT NULL,
  `results` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_hissy` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `czmx` varchar(255) DEFAULT NULL,
  `czy` varchar(255) DEFAULT NULL,
  `czdate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keyword` varchar(50) DEFAULT NULL,
  `addtime` datetime DEFAULT '0000-00-00 00:00:00',
  `addip` varchar(40) DEFAULT NULL,
  `results` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('1','7JG779PMY2NR7P','2021-06-25 10:31:44','1.180.226.4','4');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('2','7JG779PMY2NR7P','2021-06-25 10:33:39','1.180.226.4','5');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('3','7JG779PMY2NR7P','2021-06-25 10:35:40','1.180.226.4','5');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('4','7JG779PMY2NR7P','2021-06-25 10:37:01','1.180.226.4','5');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('5','PETZJDHU29TR2Z','2021-06-25 10:47:01','1.180.226.4','7');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('6','PETZJDHU29TR2Z','2021-06-25 10:47:28','1.180.226.4','8');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('7','PETZJDHU29TR2Z','2021-06-25 10:47:37','1.180.226.4','8');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('8','PETZJDHU29TR2Z','2021-06-25 10:47:49','1.180.226.4','8');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('9','PETZJDHU29TR2Z','2021-06-25 10:48:01','1.180.226.4','8');
insert into `tgs_history`(`id`,`keyword`,`addtime`,`addip`,`results`) values('10','PETZJDHU29TR2Z','2021-06-25 10:48:02','61.151.178.225','8');
CREATE TABLE `tgs_lc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txm` varchar(255) DEFAULT NULL,
  `lcid` int(11) DEFAULT NULL,
  `zrr` varchar(100) DEFAULT NULL,
  `czy` varchar(100) DEFAULT NULL,
  `lcsm` varchar(255) DEFAULT NULL,
  `czdate` datetime DEFAULT NULL,
  `zt` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
insert into `tgs_lc`(`id`,`txm`,`lcid`,`zrr`,`czy`,`lcsm`,`czdate`,`zt`) values('1','1142272766935','1','小尹','管理员[admin]','效验','2021-06-25 10:35:04','yes');
insert into `tgs_lc`(`id`,`txm`,`lcid`,`zrr`,`czy`,`lcsm`,`czdate`,`zt`) values('2','1142272766935','2','管理员','管理员[admin]','发货','2021-06-25 10:35:17','yes');
CREATE TABLE `tgs_lcfl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lcname` varchar(100) NOT NULL,
  `paixi` int(11) NOT NULL,
  `adddate` datetime NOT NULL,
  `zt` varchar(10) NOT NULL DEFAULT 'yes',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
insert into `tgs_lcfl`(`id`,`lcname`,`paixi`,`adddate`,`zt`) values('1','装箱/打包','1','2017-08-26 19:22:35','yes');
insert into `tgs_lcfl`(`id`,`lcname`,`paixi`,`adddate`,`zt`) values('2','发货/出库','3','2017-08-26 19:22:06','yes');
insert into `tgs_lcfl`(`id`,`lcname`,`paixi`,`adddate`,`zt`) values('3','取消装箱','2','2017-08-26 19:22:01','yes');
insert into `tgs_lcfl`(`id`,`lcname`,`paixi`,`adddate`,`zt`) values('4','退货/取消发货','4','2017-08-26 19:22:47','yes');
CREATE TABLE `tgs_moban` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mb_lx` varchar(50) NOT NULL,
  `mb_en` varchar(255) DEFAULT NULL,
  `mb_cn` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
insert into `tgs_moban`(`id`,`mb_lx`,`mb_en`,`mb_cn`) values('1','fw','fw_01','农产品风格');
insert into `tgs_moban`(`id`,`mb_lx`,`mb_en`,`mb_cn`) values('2','fw','fw_02','化妆品风格');
insert into `tgs_moban`(`id`,`mb_lx`,`mb_en`,`mb_cn`) values('3','fw','default','默认风格');
insert into `tgs_moban`(`id`,`mb_lx`,`mb_en`,`mb_cn`) values('4','dl','agent','默认模板');
CREATE TABLE `tgs_pro` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pro_name` varchar(255) NOT NULL,
  `cpbh` varchar(255) DEFAULT NULL,
  `cptxm` varchar(255) DEFAULT NULL,
  `cppic` varchar(255) DEFAULT NULL,
  `cppic2` varchar(255) DEFAULT NULL,
  `cppic3` varchar(255) DEFAULT NULL,
  `cppic4` varchar(255) DEFAULT NULL,
  `cpms` longtext,
  PRIMARY KEY (`id`),
  KEY `pro_name` (`pro_name`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;
insert into `tgs_pro`(`id`,`pro_name`,`cpbh`,`cptxm`,`cppic`,`cppic2`,`cppic3`,`cppic4`,`cpms`) values('9','牛腩','1','213212315456465','/upload/image/20210625/20210625100716_98434.jpg','/upload/image/20210625/20210625100748_22323.jpg','/upload/image/20210625/20210625103311_90823.jpg','/upload/image/20210625/20210625103323_83045.jpg','牛腩肉');
CREATE TABLE `tgs_suyuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sid` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `suyuan` longtext,
  `czy` varchar(255) DEFAULT NULL,
  `add_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_th_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `czsm` longtext,
  `czy` varchar(100) NOT NULL,
  `czdate` datetime NOT NULL,
  `czip` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
CREATE TABLE `tgs_zsmb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mbname` varchar(255) CHARACTER SET ucs2 DEFAULT NULL,
  `zsbg` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
insert into `tgs_zsmb`(`id`,`mbname`,`zsbg`) values('2','默认证书模板','/upload/image/20180123/20180123115948_97379.png');
CREATE TABLE `tgs_zszdcs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mbid` int(11) DEFAULT NULL,
  `zdlx` varchar(50) DEFAULT NULL,
  `zdname` varchar(255) NOT NULL,
  `zdcode` varchar(255) DEFAULT NULL,
  `xzd` int(11) DEFAULT '0',
  `yzd` int(11) DEFAULT '0',
  `zdfont` varchar(255) NOT NULL DEFAULT 'Microsoft YaHei',
  `zdfontcode` varchar(255) DEFAULT NULL,
  `zdcolor` varchar(255) DEFAULT '#000000',
  `zdsize` varchar(255) DEFAULT '14',
  `zzhou` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
insert into `tgs_zszdcs`(`id`,`mbid`,`zdlx`,`zdname`,`zdcode`,`xzd`,`yzd`,`zdfont`,`zdfontcode`,`zdcolor`,`zdsize`,`zzhou`) values('1','2','bl','{姓名}','{{name}}','145','320','微软雅黑','msyh.ttf','rgba(235,9,9,1)','20','5');
insert into `tgs_zszdcs`(`id`,`mbid`,`zdlx`,`zdname`,`zdcode`,`xzd`,`yzd`,`zdfont`,`zdfontcode`,`zdcolor`,`zdsize`,`zzhou`) values('2','2','bl','{代理产品}','{{product}}','392','315','微软雅黑','msyh.ttf','#000000','25','3');
insert into `tgs_zszdcs`(`id`,`mbid`,`zdlx`,`zdname`,`zdcode`,`xzd`,`yzd`,`zdfont`,`zdfontcode`,`zdcolor`,`zdsize`,`zzhou`) values('3','2','text','兹授权','兹授权','64','322','仿宋','simfang.ttf','#000000','20','1');
insert into `tgs_zszdcs`(`id`,`mbid`,`zdlx`,`zdname`,`zdcode`,`xzd`,`yzd`,`zdfont`,`zdfontcode`,`zdcolor`,`zdsize`,`zzhou`) values('4','2','text','代理我司产品','代理我司产品','240','324','仿宋','simfang.ttf','#000000','20','1');
