ALTER TABLE `#__joomtable_tables` ADD COLUMN `column_types` TEXT NULL;
CREATE TABLE IF NOT EXISTS `#__joomtable_settings` (`id` INT NOT NULL PRIMARY KEY, `custom_css` MEDIUMTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
