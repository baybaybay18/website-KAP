CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menjadikan `setting_key` sebagai Primary Key
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);
COMMIT;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('footer_copyright', '© 2025 KAP DR. KARSAM CPA & PARTNER. All Rights Reserved.'),
('logo_url', ''),
('primary_color', '#0d6efd'),
('site_title', 'KAP DR. KARSAM CPA');

CREATE TABLE `visits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text NOT NULL,
  `page_url` varchar(255) NOT NULL,
  `visit_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;