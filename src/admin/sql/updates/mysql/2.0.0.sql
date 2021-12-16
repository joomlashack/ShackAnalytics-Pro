-- MySQL Workbench Synchronization
-- Generated: 2021-12-15 15:49
-- Model: Shack Analytics
-- Version: 2.0.0
-- Project: Shack Analytics Pro
-- Author: Bill Tomczak

SET @OLD_UNIQUE_CHECKS = @@UNIQUE_CHECKS, UNIQUE_CHECKS = 0;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS = 0;
SET @OLD_SQL_MODE = @@SQL_MODE, SQL_MODE = '''';

ALTER TABLE `analytics`.`#__pixtracker_content`
    DROP COLUMN `state`,
    DROP COLUMN `ordering`,
    CHANGE COLUMN `checked_out` `checked_out` INT(11) NULL DEFAULT NULL,
    CHANGE COLUMN `checked_out_time` `checked_out_time` DATETIME NULL DEFAULT NULL,
    CHANGE COLUMN `created_by` `created_by` INT(11) NULL DEFAULT NULL;

ALTER TABLE `analytics`.`#__pixtracker_tags`
    CHANGE COLUMN `ordering` `ordering` INT(11) NOT NULL DEFAULT 0,
    CHANGE COLUMN `state` `state` TINYINT(1) NOT NULL DEFAULT 1,
    CHANGE COLUMN `checked_out` `checked_out` INT(11) NULL DEFAULT NULL,
    CHANGE COLUMN `checked_out_time` `checked_out_time` DATETIME NULL DEFAULT NULL,
    CHANGE COLUMN `created_by` `created_by` INT(11) NULL DEFAULT NULL,
    CHANGE COLUMN `script` `script` TEXT NULL DEFAULT NULL;


SET SQL_MODE = @OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS = @OLD_UNIQUE_CHECKS;
