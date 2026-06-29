CREATE TABLE IF NOT EXISTS `#__canonical_urls` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(2048) NOT NULL,
  `canonical_url` varchar(2048) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `meta_robots` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
