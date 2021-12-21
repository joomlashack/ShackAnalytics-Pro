-- MySQL Workbench Synchronization
-- Generated: 2021-12-15 15:49
-- Model: Shack Analytics
-- Version: 2.0.0
-- Project: Shack Analytics Pro
-- Author: Bill Tomczak

SET @OLD_UNIQUE_CHECKS = @@UNIQUE_CHECKS, UNIQUE_CHECKS = 0;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS = 0;

ALTER TABLE `#__pixtracker_content` DROP COLUMN `state`;
ALTER TABLE `#__pixtracker_content` DROP COLUMN `ordering`;
ALTER TABLE `#__pixtracker_content` CHANGE `checked_out` `checked_out` INT(11) NULL DEFAULT NULL;
ALTER TABLE `#__pixtracker_content` CHANGE `checked_out_time` `checked_out_time` DATETIME NULL DEFAULT NULL;
ALTER TABLE `#__pixtracker_content` CHANGE `created_by` `created_by` INT(11) NULL DEFAULT NULL;

ALTER TABLE `#__pixtracker_tags` CHANGE  `ordering` `ordering` INT(11) NOT NULL DEFAULT 0;
ALTER TABLE `#__pixtracker_tags` CHANGE  `state` `state` TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE `#__pixtracker_tags` CHANGE  `checked_out` `checked_out` INT(11) NULL DEFAULT NULL;
ALTER TABLE `#__pixtracker_tags` CHANGE  `checked_out_time` `checked_out_time` DATETIME NULL DEFAULT NULL;
ALTER TABLE `#__pixtracker_tags` CHANGE  `created_by` `created_by` INT(11) NULL DEFAULT NULL;
ALTER TABLE `#__pixtracker_tags` CHANGE  `script` `script` TEXT NULL DEFAULT NULL;


SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS = @OLD_UNIQUE_CHECKS;
