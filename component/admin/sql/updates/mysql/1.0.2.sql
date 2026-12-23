-- AAJ 1.0.2 (AAWP 5.1.3 sync): Keyword Auto Linker
CREATE TABLE IF NOT EXISTS `#__aaj_keywords` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keyword` varchar(255) NOT NULL DEFAULT '',
  `target_type` varchar(20) NOT NULL DEFAULT 'asin',
  `target_value` varchar(255) NOT NULL DEFAULT '',
  `max_replacements` int(11) unsigned NOT NULL DEFAULT 0,
  `status` tinyint(1) unsigned NOT NULL DEFAULT 1,
  `date_created` datetime DEFAULT NULL, `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `keyword` (`keyword`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
