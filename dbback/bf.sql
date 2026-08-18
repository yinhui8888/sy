-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: 2018-01-24 19:24:28
-- 服务器版本： 5.5.57-log
-- PHP Version: 5.4.45

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;


--
-- Database: `zl`
--

-- --------------------------------------------------------

--
-- 表的结构 `tgs_admin`
--

CREATE TABLE IF NOT EXISTS `tgs_admin` (
  `id` tinyint(3) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(40) NOT NULL,
  `glqx` varchar(255) NOT NULL,
  `glyxm` varchar(100) DEFAULT NULL,
  `admin_pic` varchar(255) DEFAULT NULL,
  `logins` mediumint(8) DEFAULT '1'
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_admin`
--

INSERT INTO `tgs_admin` (`id`, `username`, `password`, `glqx`, `glyxm`, `admin_pic`, `logins`) VALUES
(1, 'admin', '00ba7ceab606427071d5d755ea99e976', '1', '管理员', '', 3);

-- --------------------------------------------------------

--
-- 表的结构 `tgs_agent`
--

CREATE TABLE IF NOT EXISTS `tgs_agent` (
  `id` int(11) NOT NULL,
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
  `hits` int(8) DEFAULT '0',
  `query_time` datetime DEFAULT NULL,
  `dkpic` varchar(255) DEFAULT NULL,
  `sjdl` varchar(255) DEFAULT NULL,
  `hmd` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `sqtime` varchar(100) DEFAULT NULL,
  `sqdengji` varchar(255) DEFAULT NULL,
  `applytime` date DEFAULT NULL,
  `dengji` varchar(255) DEFAULT NULL,
  `shzt` varchar(50) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_agent`
--

INSERT INTO `tgs_agent` (`id`, `agentid`, `product`, `quyu`, `url`, `about`, `addtime`, `jietime`, `name`, `tel`, `face`, `phone`, `idcard`, `qq`, `weixin`, `dizhi`, `beizhu`, `hits`, `query_time`, `dkpic`, `sjdl`, `hmd`, `password`, `sqtime`, `sqdengji`, `applytime`, `dengji`, `shzt`) VALUES
(1, 'WS2018012378', '8', '广东', '', '', '2018-01-23', '2019-01-23', '欧普', '', '', '13112345678', '123456789012345678', '12345678', 'oupu', '', '', 0, NULL, NULL, '', 'no', 'e10adc3949ba59abbe56e057f20f883e', NULL, NULL, NULL, '1', '1');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_box`
--

CREATE TABLE IF NOT EXISTS `tgs_box` (
  `id` int(4) NOT NULL,
  `txm` longtext,
  `box` longtext,
  `zxdate` datetime DEFAULT NULL,
  `fhdate` datetime DEFAULT NULL,
  `zxclass` varchar(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_box_log`
--

CREATE TABLE IF NOT EXISTS `tgs_box_log` (
  `id` int(4) NOT NULL,
  `czy` varchar(50) NOT NULL,
  `zxm` varchar(255) NOT NULL,
  `zxdate` datetime NOT NULL,
  `ip` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_code`
--

CREATE TABLE IF NOT EXISTS `tgs_code` (
  `id` int(11) NOT NULL,
  `bianhao` varchar(50) DEFAULT NULL,
  `txm` varchar(50) DEFAULT NULL,
  `riqi` varchar(255) DEFAULT NULL,
  `product` varchar(100) DEFAULT NULL,
  `zd1` varchar(250) DEFAULT NULL,
  `zd2` varchar(250) DEFAULT 'www.baidu.com',
  `suyuan` varchar(255) DEFAULT NULL,
  `qiyong` varchar(20) DEFAULT 'yes',
  `hits` int(8) DEFAULT '0',
  `query_time` datetime DEFAULT NULL,
  `adddate` date DEFAULT NULL,
  `zbox` varchar(10) DEFAULT 'no',
  `fahuo` varchar(10) DEFAULT 'no'
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_code`
--

INSERT INTO `tgs_code` (`id`, `bianhao`, `txm`, `riqi`, `product`, `zd1`, `zd2`, `suyuan`, `qiyong`, `hits`, `query_time`, `adddate`, `zbox`, `fahuo`) VALUES
(1, 'SN2949829351', '73696643', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(2, 'SN6641958144', '81841558', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(3, 'SN6436261924', '29721867', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(4, 'SN2455967789', '47692424', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(5, 'SN5884238515', '88738791', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(6, 'SN4167538927', '46393194', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(7, 'SN5287193772', '74822322', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(8, 'SN3411561684', '34351727', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(9, 'SN7212711245', '12118886', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no'),
(10, 'SN5391515589', '86742361', '201801232046425', '8', '1', 'shop139933623.taobao.com', NULL, 'yes', 0, NULL, '2018-01-23', 'no', 'no');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_config`
--

CREATE TABLE IF NOT EXISTS `tgs_config` (
  `id` mediumint(6) NOT NULL,
  `parentid` smallint(5) NOT NULL DEFAULT '1',
  `code` varchar(30) NOT NULL,
  `code_name` varchar(30) NOT NULL,
  `code_value` text,
  `store_range` varchar(50) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_config`
--

INSERT INTO `tgs_config` (`id`, `parentid`, `code`, `code_name`, `code_value`, `store_range`, `type`) VALUES
(1, 1, 'site_url', '系统网址', 'http://127.0.0.1', '', 'text'),
(2, 1, 'site_name', '系统名称', '微商助理防伪防窜货溯源系统', '', 'text'),
(3, 1, 'timezone', '默认时间', '0', '', 'text'),
(4, 1, 'time_format', '系统日期格式', 'Y-m-d H:i:s', '', 'text'),
(5, 1, 'site_lang', '系统语言', 'zh_cn', '', 'text'),
(6, 1, 'text_type', '', '1', '', 'text'),
(7, 1, 'site_themes', '防伪系统皮肤', 'fw_02', '', 'text'),
(8, 1, 'agent_themes', '代理商系统皮肤', 'agent', '', 'text'),
(10, 1, 'yzm_status', '是否启用验证码', '1', '', 'checkbox'),
(11, 1, 'page_title', '', '', '', 'text'),
(12, 1, 'page_keywords', '系统关键词', '防伪防窜货,二维码防伪,农产品溯源,产品溯源', '', 'text'),
(13, 1, 'page_desc', '系统描述', '防伪防防窜货和溯源系统', '', 'text'),
(14, 1, 'site_close', '网站是否关闭', '', '', 'text'),
(15, 1, 'site_close_reason', '网站关闭原因', '', '', 'text'),
(16, 1, 'notices', '防伪查询说明', '<p>\r\n	输入您要查询的防伪码(溯源码)内容。\r\n</p>', '', 'text'),
(17, 1, 'notice_1', '防伪码首次查询', '<p style=&quot;line-height:20.8px;&quot;>\r\n	<span style=&quot;font-size:20px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>恭喜，您查询的是本公司正品！</strong></span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>您查询的防伪码是：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;line-height:20.8px;color:#C00000;&quot;>{{bianhao}}</span></span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>防伪码所属产品：{{product}}</span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>所属经销商：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;color:#3F3F3F;line-height:20.8px;&quot;>{{zd1}}</span></span> \r\n</p>\r\n<p style=&quot;line-height:15px;&quot;>\r\n	<span style=&quot;font-size:16px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>该防伪码为首次查询！</strong></span> \r\n</p>', '', 'text'),
(32, 1, 'sms_qm', '短信接口地址', '阿里云短信测试专用', '', 'text'),
(18, 1, 'notice_2', '防伪码非首次查询', '<p style=&quot;line-height:20.8px;&quot;>\r\n	<span style=&quot;font-size:20px;color:#00B050;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;><strong>恭喜，您查询的是本公司正品！</strong></span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>您查询的防伪码是：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;line-height:20.8px;color:#C00000;&quot;>{{bianhao}}</span></span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>防伪码所属产品：{{product}}</span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>所属经销商：<span style=&quot;font-family:微软雅黑, ‘Microsoft YaHei‘;font-size:16px;color:#3F3F3F;line-height:20.8px;&quot;>{{zd1}}</span></span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>首次查询时间：{{query_time}}</span> \r\n</p>\r\n<p style=&quot;line-height:2em;&quot;>\r\n	<span style=&quot;line-height:20.8px;color:#3F3F3F;font-size:16px;font-family:微软雅黑, ‘Microsoft YaHei‘;&quot;>查询次数：{{hits}}</span> \r\n</p>\r\n<p>\r\n	<br />\r\n</p>', '', 'text'),
(19, 1, 'notice_3', '防伪码未找到', '<p>\r\n	没有找到您查询的防伪码，谨防假冒！\r\n</p>', '', 'text'),
(20, 1, 'agents', '代理查询说明', '<div style=&quot;text-align:left;&quot;>\r\n	<span style=&quot;line-height:1.5;color:#000000;font-family:‘Microsoft YaHei‘;font-size:18px;&quot;>请输入查询条件。支持电脑/手机端自适</span> \r\n</div>', '', 'text'),
(21, 1, 'agent_1', '代理首次查询', '<table width=&quot;800&quot; height=&quot;362&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>\r\n  <tr>\r\n    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/yes.png&quot; width=&quot;47&quot; height=&quot;47&quot; /></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>该代理商是本公司正规代理！</span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>该代理信息是第<span class=&quot;red&quot;>{{hits}}</span>次查询！ </span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>在证书上点右键，选择图片另存为 可保存证书到本地 </span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;43&quot; align=&quot;left&quot; valign=&quot;middle&quot;>&nbsp;</td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;43&quot; align=&quot;center&quot; valign=&quot;middle&quot;><img src=&quot;zs/myzs.php?keyword={{agentid}}&quot; /></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;><button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onclick=&quot;history.go(-1)&quot;>点击重新查询</button></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;left&quot; valign=&quot;top&quot;>&nbsp;</td>\r\n  </tr>\r\n</table>', '', 'text'),
(22, 1, 'agent_2', '代理查询非首次', '<table width=&quot;800&quot; height=&quot;362&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>\r\n  <tr>\r\n    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/yes.png&quot; width=&quot;47&quot; height=&quot;47&quot; /></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>该代理商是本公司正规代理！</span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>该代理信息是第<span class=&quot;red&quot;>{{hits}}</span>次查询！ </span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>在证书上点右键，选择图片另存为 可保存证书到本地 </span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;43&quot; align=&quot;left&quot; valign=&quot;middle&quot;>&nbsp;</td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;43&quot; align=&quot;center&quot; valign=&quot;middle&quot;><img src=&quot;zs/myzs.php?keyword={{agentid}}&quot; /></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;><button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onclick=&quot;history.go(-1)&quot;>点击重新查询</button></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;left&quot; valign=&quot;top&quot;>&nbsp;</td>\r\n  </tr>\r\n</table>', '', 'text'),
(23, 1, 'agent_3', '代理未找到', '<table width=&quot;800&quot; height=&quot;231&quot; border=&quot;0&quot; align=&quot;center&quot; cellpadding=&quot;0&quot; cellspacing=&quot;0&quot;>\r\n  <tr>\r\n    <td height=&quot;76&quot; align=&quot;center&quot;><img src=&quot;themes/default/images/x.png&quot; width=&quot;47&quot; height=&quot;47&quot; ></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;><span class=&quot;fw_ts&quot;>对不起，没有找到相关的代理商信息！</span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;45&quot; align=&quot;center&quot;><span class=&quot;fw_ts2&quot;>如有疑问，请与我们联系</span></td>\r\n  </tr>\r\n  <tr>\r\n    <td height=&quot;55&quot; align=&quot;center&quot;> <button type=&quot;submit&quot; class=&quot;fw_btn btn-primary&quot; onClick=&quot;history.go(-1)&quot;>点击重新查询</button></td>\r\n  </tr>\r\n</table>', '', 'text'),
(24, 1, 'list_num', '分页数', '100', '', 'text'),
(9, 1, 'manage_themes', '后台模板', '../themes/manage', '', 'text'),
(26, 1, 'com_name', '公司名称', '微商助理', '', 'text'),
(27, 1, 'agent_ew', '证书编号前缀', 'WS', '', 'text'),
(28, 1, 'fwm_max_so', '限制防伪码最大查询次数', '100', '', 'text'),
(29, 1, 'fwm_view', '是否显示防伪内容', 'yes', '', 'text'),
(30, 1, 'agent_view', '是否显示代理信息', 'yes', '', 'text'),
(31, 1, 'cp_view', '是否在防伪页显示产品描述', 'yes', '', 'text'),
(33, 1, 'sms_user', '短信接口用户名', '', '', 'text'),
(34, 1, 'sms_key', '短信接口密钥', '', '', 'text'),
(35, 1, 'sms_mb_shtg', '代理审核通过短信模板', 'SMS_94715077', '', 'text'),
(36, 1, 'sms_mb_qxsh', '代理审核被取消短信模板', 'SMS_94675069', '', 'text'),
(37, 1, 'sms_mb_hmd', '代理被列为黑名单短信通知模板', 'SMS_94660070', '', 'text'),
(38, 1, 'sms_mb_qxhmd', '代理被取消黑名短信通知模板', 'SMS_94735070', '', 'text'),
(39, 1, 'sms_mb_txsh', '提醒上级代理审核代理申请短信通知', 'SMS_94765066', '', 'text'),
(40, 1, 'AppID', 'AppID', 'wx', '', 'text'),
(41, 1, 'AppSecret', 'AppSecret', '3', '', 'text'),
(42, 1, 'lc_view', '是否显示流程记录', 'yes', '', 'text'),
(43, 1, 'admin_phone', '管理员手机号', '18012345678', '', 'text');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_dljb`
--

CREATE TABLE IF NOT EXISTS `tgs_dljb` (
  `id` int(11) NOT NULL,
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
  `zsid` int(11) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_dljb`
--

INSERT INTO `tgs_dljb` (`id`, `dljb`, `checkper`, `editper`, `jibie`, `delper`, `sjcheckper`, `zxgl`, `fhgl`, `thgl`, `lcgl`, `zsid`) VALUES
(1, '董事', '1', '1', '10', '1', '1', '1', '1', '1', '1', 2);

-- --------------------------------------------------------

--
-- 表的结构 `tgs_fh_log`
--

CREATE TABLE IF NOT EXISTS `tgs_fh_log` (
  `id` int(11) NOT NULL,
  `czsm` longtext,
  `czy` varchar(100) NOT NULL,
  `czdate` datetime NOT NULL,
  `czip` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_hisagent`
--

CREATE TABLE IF NOT EXISTS `tgs_hisagent` (
  `id` int(11) NOT NULL,
  `keyword` varchar(50) DEFAULT NULL,
  `addtime` datetime DEFAULT '0000-00-00 00:00:00',
  `addip` varchar(40) DEFAULT NULL,
  `results` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_hissy`
--

CREATE TABLE IF NOT EXISTS `tgs_hissy` (
  `id` int(11) NOT NULL,
  `czmx` varchar(255) DEFAULT NULL,
  `czy` varchar(255) DEFAULT NULL,
  `czdate` datetime DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_history`
--

CREATE TABLE IF NOT EXISTS `tgs_history` (
  `id` int(11) NOT NULL,
  `keyword` varchar(50) DEFAULT NULL,
  `addtime` datetime DEFAULT '0000-00-00 00:00:00',
  `addip` varchar(40) DEFAULT NULL,
  `results` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_lc`
--

CREATE TABLE IF NOT EXISTS `tgs_lc` (
  `id` int(11) NOT NULL,
  `txm` varchar(255) DEFAULT NULL,
  `lcid` int(4) DEFAULT NULL,
  `zrr` varchar(100) DEFAULT NULL,
  `czy` varchar(100) DEFAULT NULL,
  `lcsm` varchar(255) DEFAULT NULL,
  `czdate` datetime DEFAULT NULL,
  `zt` varchar(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_lcfl`
--

CREATE TABLE IF NOT EXISTS `tgs_lcfl` (
  `id` int(4) NOT NULL,
  `lcname` varchar(100) NOT NULL,
  `paixi` int(4) NOT NULL,
  `adddate` datetime NOT NULL,
  `zt` varchar(10) NOT NULL DEFAULT 'yes'
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_lcfl`
--

INSERT INTO `tgs_lcfl` (`id`, `lcname`, `paixi`, `adddate`, `zt`) VALUES
(1, '装箱/打包', 1, '2017-08-26 19:22:35', 'yes'),
(2, '发货/出库', 3, '2017-08-26 19:22:06', 'yes'),
(3, '取消装箱', 2, '2017-08-26 19:22:01', 'yes'),
(4, '退货/取消发货', 4, '2017-08-26 19:22:47', 'yes');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_moban`
--

CREATE TABLE IF NOT EXISTS `tgs_moban` (
  `id` int(11) NOT NULL,
  `mb_lx` varchar(50) NOT NULL,
  `mb_en` varchar(255) DEFAULT NULL,
  `mb_cn` varchar(255) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_moban`
--

INSERT INTO `tgs_moban` (`id`, `mb_lx`, `mb_en`, `mb_cn`) VALUES
(1, 'fw', 'fw_01', '农产品风格'),
(2, 'fw', 'fw_02', '化妆品风格'),
(3, 'fw', 'default', '默认风格'),
(4, 'dl', 'agent', '默认模板');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_pro`
--

CREATE TABLE IF NOT EXISTS `tgs_pro` (
  `id` int(11) NOT NULL,
  `pro_name` varchar(255) NOT NULL,
  `cpbh` varchar(255) DEFAULT NULL,
  `cptxm` varchar(255) DEFAULT NULL,
  `cppic` varchar(255) DEFAULT NULL,
  `cppic2` varchar(255) DEFAULT NULL,
  `cppic3` varchar(255) DEFAULT NULL,
  `cppic4` varchar(255) DEFAULT NULL,
  `cpms` longtext
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_pro`
--

INSERT INTO `tgs_pro` (`id`, `pro_name`, `cpbh`, `cptxm`, `cppic`, `cppic2`, `cppic3`, `cppic4`, `cpms`) VALUES
(8, '枇杷膏', '2011', '2011', '/upload/image/20180123/20180123204103_39902.jpg', '', '', '', '枇杷膏');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_suyuan`
--

CREATE TABLE IF NOT EXISTS `tgs_suyuan` (
  `id` int(11) NOT NULL,
  `sid` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `suyuan` longtext,
  `czy` varchar(255) DEFAULT NULL,
  `add_date` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_th_log`
--

CREATE TABLE IF NOT EXISTS `tgs_th_log` (
  `id` int(11) NOT NULL,
  `czsm` longtext,
  `czy` varchar(100) NOT NULL,
  `czdate` datetime NOT NULL,
  `czip` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- 表的结构 `tgs_zsmb`
--

CREATE TABLE IF NOT EXISTS `tgs_zsmb` (
  `id` int(11) NOT NULL,
  `mbname` varchar(255) CHARACTER SET ucs2 DEFAULT NULL,
  `zsbg` varchar(255) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_zsmb`
--

INSERT INTO `tgs_zsmb` (`id`, `mbname`, `zsbg`) VALUES
(2, '默认证书模板', '/upload/image/20180123/20180123115948_97379.png');

-- --------------------------------------------------------

--
-- 表的结构 `tgs_zszdcs`
--

CREATE TABLE IF NOT EXISTS `tgs_zszdcs` (
  `id` int(11) NOT NULL,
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
  `zzhou` varchar(255) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- 转存表中的数据 `tgs_zszdcs`
--

INSERT INTO `tgs_zszdcs` (`id`, `mbid`, `zdlx`, `zdname`, `zdcode`, `xzd`, `yzd`, `zdfont`, `zdfontcode`, `zdcolor`, `zdsize`, `zzhou`) VALUES
(1, 2, 'bl', '{姓名}', '{{name}}', 145, 320, '微软雅黑', 'msyh.ttf', 'rgba(235,9,9,1)', '20', '5'),
(2, 2, 'bl', '{代理产品}', '{{product}}', 392, 315, '微软雅黑', 'msyh.ttf', '#000000', '25', '3'),
(3, 2, 'text', '兹授权', '兹授权', 64, 322, '仿宋', 'simfang.ttf', '#000000', '20', '1'),
(4, 2, 'text', '代理我司产品', '代理我司产品', 240, 324, '仿宋', 'simfang.ttf', '#000000', '20', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tgs_admin`
--
ALTER TABLE `tgs_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_agent`
--
ALTER TABLE `tgs_agent`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `agentid` (`agentid`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `weixin` (`weixin`),
  ADD KEY `product` (`product`),
  ADD KEY `name` (`name`),
  ADD KEY `quyu` (`quyu`),
  ADD KEY `qq` (`qq`);

--
-- Indexes for table `tgs_box`
--
ALTER TABLE `tgs_box`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_box_log`
--
ALTER TABLE `tgs_box_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_code`
--
ALTER TABLE `tgs_code`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bianhao` (`bianhao`),
  ADD KEY `txm` (`txm`);

--
-- Indexes for table `tgs_config`
--
ALTER TABLE `tgs_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_dljb`
--
ALTER TABLE `tgs_dljb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_fh_log`
--
ALTER TABLE `tgs_fh_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_hisagent`
--
ALTER TABLE `tgs_hisagent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_hissy`
--
ALTER TABLE `tgs_hissy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_history`
--
ALTER TABLE `tgs_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_lc`
--
ALTER TABLE `tgs_lc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_lcfl`
--
ALTER TABLE `tgs_lcfl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_moban`
--
ALTER TABLE `tgs_moban`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_pro`
--
ALTER TABLE `tgs_pro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pro_name` (`pro_name`);

--
-- Indexes for table `tgs_suyuan`
--
ALTER TABLE `tgs_suyuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_th_log`
--
ALTER TABLE `tgs_th_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_zsmb`
--
ALTER TABLE `tgs_zsmb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tgs_zszdcs`
--
ALTER TABLE `tgs_zszdcs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tgs_admin`
--
ALTER TABLE `tgs_admin`
  MODIFY `id` tinyint(3) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tgs_agent`
--
ALTER TABLE `tgs_agent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tgs_box`
--
ALTER TABLE `tgs_box`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_box_log`
--
ALTER TABLE `tgs_box_log`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_code`
--
ALTER TABLE `tgs_code`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `tgs_config`
--
ALTER TABLE `tgs_config`
  MODIFY `id` mediumint(6) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=44;
--
-- AUTO_INCREMENT for table `tgs_dljb`
--
ALTER TABLE `tgs_dljb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tgs_fh_log`
--
ALTER TABLE `tgs_fh_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_hisagent`
--
ALTER TABLE `tgs_hisagent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_hissy`
--
ALTER TABLE `tgs_hissy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tgs_history`
--
ALTER TABLE `tgs_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_lc`
--
ALTER TABLE `tgs_lc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_lcfl`
--
ALTER TABLE `tgs_lcfl`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tgs_moban`
--
ALTER TABLE `tgs_moban`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tgs_pro`
--
ALTER TABLE `tgs_pro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `tgs_suyuan`
--
ALTER TABLE `tgs_suyuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_th_log`
--
ALTER TABLE `tgs_th_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tgs_zsmb`
--
ALTER TABLE `tgs_zsmb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tgs_zszdcs`
--
ALTER TABLE `tgs_zszdcs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
