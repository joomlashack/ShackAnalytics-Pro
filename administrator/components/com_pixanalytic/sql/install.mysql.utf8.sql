CREATE TABLE IF NOT EXISTS `#__pixanalytic_tags` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`pixanalytic_tag_id` INT(11)  NOT NULL ,
`name` VARCHAR(255)  NOT NULL ,
`ordering` INT(11)  NOT NULL ,
`state` TINYINT(1)  NOT NULL ,
`checked_out` INT(11)  NOT NULL ,
`checked_out_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
`created_by` INT(11)  NOT NULL ,
`script` TEXT NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

