SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='';

CREATE TABLE IF NOT EXISTS `#__pixtracker_content` (
  `pixtracker_content_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pixtracker_tag_id` INT(11) NOT NULL,
  `content_id` INT(11) UNSIGNED NULL DEFAULT NULL,
  `menu_id` INT(11) UNSIGNED NULL DEFAULT NULL,
  `ordering` INT(11) NOT NULL,
  `state` TINYINT(1) NOT NULL,
  `checked_out` INT(11) NOT NULL DEFAULT 0,
  `checked_out_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` INT(11) NOT NULL,
  PRIMARY KEY (`pixtracker_content_id`),
  INDEX `idx__tag` (`pixtracker_tag_id` ASC),
  INDEX `idx_content` (`content_id` ASC),
  INDEX `idx_menu` (`menu_id` ASC))
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `#__pixtracker_tags` (
  `pixtracker_tag_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `ordering` INT(11) NOT NULL,
  `state` TINYINT(1) NOT NULL,
  `checked_out` INT(11) NOT NULL DEFAULT 0,
  `checked_out_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` INT(11) NOT NULL,
  `script` TEXT NOT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `head_script` TEXT NULL DEFAULT NULL,
  `head_custom` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`pixtracker_tag_id`))
DEFAULT CHARACTER SET = utf8;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
