CREATE TABLE IF NOT EXISTS `#__pixtracker_content` (
  `pixtracker_content_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `pixtracker_tag_id` int(11) NOT NULL,
  `content_id` int(11) unsigned DEFAULT NULL,
  `menu_id` int(11) unsigned DEFAULT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`pixtracker_content_id`),
  KEY `idx__tag` (`pixtracker_tag_id`),
  KEY `idx_content` (`content_id`),
  KEY `idx_menu` (`menu_id`)
) DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `#__pixtracker_tags` (
  `pixtracker_tag_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  `script` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `head_script` text,
  `head_custom` text,
  PRIMARY KEY (`pixtracker_tag_id`)
) DEFAULT CHARSET=utf8;



