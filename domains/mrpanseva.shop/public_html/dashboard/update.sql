CREATE TABLE IF NOT EXISTS `ration_pdf_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `application_no` varchar(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `rcid` varchar(50) NOT NULL,
  `fps_id` varchar(50) DEFAULT NULL,
  `head_family` varchar(150) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `pdf` longtext NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;