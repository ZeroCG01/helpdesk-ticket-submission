-- GF Culinary Helpdesk Ticket Submission
-- MySQL Database Schema and Sample Data

CREATE DATABASE IF NOT EXISTS `gfc_helpdesk`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `gfc_helpdesk`;

DROP TABLE IF EXISTS `tickets`;

CREATE TABLE `tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `subject` VARCHAR(255) NOT NULL,
  `category` ENUM('Hardware', 'Software', 'Network', 'Others') NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('Open', 'In Progress', 'Closed') NOT NULL DEFAULT 'Open',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_tickets_status` (`status`),
  INDEX `idx_tickets_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tickets` (`subject`, `category`, `description`, `status`, `created_at`) VALUES
('Receipt printer jammed at cashier station 2', 'Hardware', 'Thermal paper jams after printing two orders. Restarting the printer clears the error briefly before jamming again.', 'Open', '2026-12-20 09:15:00'),
('POS menu sync failing after price update', 'Software', 'Updated seasonal menu prices in back-office portal are not syncing to front-of-house POS terminals.', 'In Progress', '2026-12-21 11:30:00'),
('Office Wi-Fi drops frequently in finance room', 'Network', 'Staff laptops on the second floor disconnect from the corporate Wi-Fi every 15 to 20 minutes during spreadsheet uploads.', 'Open', '2026-12-22 14:05:00'),
('Request access to inventory reporting portal', 'Others', 'New procurement staff member needs read-only access to the weekly kitchen stock report dashboard.', 'Closed', '2026-12-23 08:40:00'),
('Barcode scanner not reading warehouse labels', 'Hardware', 'Handheld USB scanner beeps once on power-up but fails to transmit scanned SKU codes to the stock receiving form.', 'In Progress', '2026-12-24 10:22:00'),
('HR leave form shows blank page on submit', 'Software', 'Submitting annual leave requests through the internal HR web app returns an empty white screen in Chrome.', 'Open', '2026-12-25 13:50:00'),
('VPN connection times out for remote payroll sync', 'Network', 'Remote accounting workstation fails to establish VPN tunnel with error code 789 since Tuesday morning.', 'Closed', '2026-12-26 16:10:00'),
('Meeting room projector HDMI cable damaged', 'Hardware', 'Display flickers and drops signal in Meeting Room B whenever the HDMI connector is touched.', 'Closed', '2026-12-27 09:45:00'),
('Email signature template missing new office number', 'Others', 'Need updated HTML email signature file reflecting the revised main reception phone line for new hires.', 'Open', '2026-12-28 11:05:00'),
('Accounting spreadsheet macro freezes on export', 'Software', 'Monthly outlet sales consolidation workbook stops responding when generating the PDF summary sheet.', 'In Progress', '2026-12-29 15:20:00'),
('Kitchen display tablet cannot reach local server', 'Network', 'Order display tablet near the prep counter shows connection refused when loading the local kitchen queue URL.', 'Open', '2026-12-30 10:00:00'),
('Replacement keyboard needed for front desk PC', 'Hardware', 'Several number pad keys on the reception desktop keyboard stick and register double digits.', 'Open', '2026-12-31 08:30:00');
