CREATE TABLE IF NOT EXISTS `#__pixanalytic_content` (
  `pixanalytic_content_id` int(11) NOT NULL AUTO_INCREMENT,
  `pixanalytic_tag_id` int(11) NOT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`pixanalytic_content_id`),
  UNIQUE KEY `idx_content_tag` (`pixanalytic_content_id`,`pixanalytic_tag_id`)
) DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `#__pixanalytic_tags` (
  `pixanalytic_tag_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  `script` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`pixanalytic_tag_id`)
) DEFAULT CHARSET=utf8;


