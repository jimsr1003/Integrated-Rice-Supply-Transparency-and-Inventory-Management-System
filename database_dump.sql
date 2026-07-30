-- SQL dump for the Rice MS mock dataset
-- Import this file into phpMyAdmin or MySQL on XAMPP.

CREATE DATABASE IF NOT EXISTS `rice_ms`;
USE `rice_ms`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` VARCHAR(64) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(64) NOT NULL,
  `company` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(64) DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `verified` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `stocks`;
CREATE TABLE `stocks` (
  `id` VARCHAR(64) NOT NULL,
  `userId` VARCHAR(64) NOT NULL,
  `variety` VARCHAR(128) NOT NULL,
  `quantity` DECIMAL(10,2) NOT NULL,
  `unit` VARCHAR(32) NOT NULL,
  `unitPrice` DECIMAL(10,2) NOT NULL,
  `source` VARCHAR(64) NOT NULL,
  `countryOfOrigin` VARCHAR(128) NOT NULL,
  `status` VARCHAR(64) NOT NULL,
  `createdAt` DATETIME NOT NULL,
  `updatedAt` DATETIME NOT NULL,
  `supplierName` VARCHAR(255) NOT NULL,
  `description` TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `requests`;
CREATE TABLE `requests` (
  `id` VARCHAR(64) NOT NULL,
  `stockId` VARCHAR(64) NOT NULL,
  `requesterId` VARCHAR(64) NOT NULL,
  `supplierId` VARCHAR(64) NOT NULL,
  `variety` VARCHAR(128) NOT NULL,
  `quantityRequested` DECIMAL(10,2) NOT NULL,
  `unit` VARCHAR(32) NOT NULL,
  `notes` TEXT,
  `status` VARCHAR(64) NOT NULL,
  `createdAt` DATETIME NOT NULL,
  `updatedAt` DATETIME NOT NULL,
  `requesterName` VARCHAR(255) NOT NULL,
  `supplierName` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `documents`;
CREATE TABLE `documents` (
  `id` VARCHAR(64) NOT NULL,
  `userId` VARCHAR(64) NOT NULL,
  `documentType` VARCHAR(128) NOT NULL,
  `fileName` VARCHAR(255) NOT NULL,
  `fileUrl` VARCHAR(255) NOT NULL,
  `status` VARCHAR(64) NOT NULL,
  `businessName` VARCHAR(255) DEFAULT NULL,
  `permitNumber` VARCHAR(128) DEFAULT NULL,
  `expiryDate` DATE DEFAULT NULL,
  `uploadedAt` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` VARCHAR(64) NOT NULL,
  `userId` VARCHAR(64) NOT NULL,
  `type` VARCHAR(64) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `read` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAt` DATETIME NOT NULL,
  `relatedId` VARCHAR(64) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `email`, `name`, `role`, `company`, `phone`, `location`, `verified`) VALUES
('supplier1', 'supplier@example.com', 'Juan Santos', 'supplier', 'Santos Rice Trading', '+63-2-1234-5678', 'Manila, Philippines', 1),
('farmer1', 'farmer@example.com', 'Maria''s Farm', 'farmer', 'Maria''s Rice Farm', '+63-917-123-4567', 'Nueva Ecija, Philippines', 1),
('importer1', 'importer@example.com', 'Global Rice Ltd', 'importer', 'Global Rice Imports', '+63-2-9876-5432', 'Quezon City, Philippines', 1),
('admin1', 'admin@example.com', 'Admin User', 'admin', '', NULL, NULL, 1);

INSERT INTO `stocks` (`id`, `userId`, `variety`, `quantity`, `unit`, `unitPrice`, `source`, `countryOfOrigin`, `status`, `createdAt`, `updatedAt`, `supplierName`, `description`) VALUES
('stock1', 'farmer1', 'Dinorado', 500.00, 'kg', 18.00, 'local', 'Philippines', 'available', '2024-07-15 10:00:00', '2024-07-20 14:30:00', 'Maria''s Farm', 'Premium quality local Dinorado rice, fresh harvest'),
('stock2', 'farmer1', 'Sinandomeng', 250.00, 'sack', 22.00, 'local', 'Philippines', 'available', '2024-07-10 09:15:00', '2024-07-20 10:00:00', 'Luzon Rice Co.', 'Certified local Sinandomeng rice'),
('stock3', 'farmer1', 'Jasmine', 100.00, 'ton', 25.00, 'local', 'Philippines', 'low_stock', '2024-07-05 08:30:00', '2024-07-20 11:45:00', 'Delta Farms', 'Local jasmine rice, premium grade'),
('stock4', 'importer1', 'Jasmine', 300.00, 'ton', 28.00, 'imported', 'Thailand', 'available', '2024-07-18 07:00:00', '2024-07-20 15:20:00', 'Global Rice Ltd', 'Thai jasmine rice, Grade A quality'),
('stock5', 'importer1', 'Basmati', 150.00, 'ton', 35.00, 'imported', 'India', 'available', '2024-07-14 06:45:00', '2024-07-20 13:00:00', 'Premium Imports', 'Indian Basmati rice, authentic aroma'),
('stock6', 'importer1', 'Carnaroli', 50.00, 'ton', 45.00, 'imported', 'Italy', 'available', '2024-07-12 05:30:00', '2024-07-20 09:00:00', 'Italian Grains', 'Italian Carnaroli rice for risotto'),
('stock7', 'importer1', 'Arborio', 75.00, 'ton', 42.00, 'imported', 'Italy', 'available', '2024-07-11 04:15:00', '2024-07-20 12:30:00', 'Mediterranean Trade', 'Italian Arborio rice, excellent cooking properties'),
('stock8', 'supplier1', 'Sinandomeng', 400.00, 'sack', 23.00, 'local', 'Philippines', 'available', '2024-07-16 11:00:00', '2024-07-20 14:00:00', 'Santos Rice Trading', 'Premium Sinandomeng from trusted supplier');

INSERT INTO `requests` (`id`, `stockId`, `requesterId`, `supplierId`, `variety`, `quantityRequested`, `unit`, `notes`, `status`, `createdAt`, `updatedAt`, `requesterName`, `supplierName`) VALUES
('req1', 'stock1', 'supplier1', 'farmer1', 'Dinorado', 100.00, 'kg', 'Need for wholesale distribution', 'pending', '2024-07-19 10:30:00', '2024-07-20 10:30:00', 'Juan Santos', 'Maria''s Farm'),
('req2', 'stock4', 'supplier1', 'importer1', 'Jasmine', 50.00, 'ton', 'Export quality, wholesale order', 'accepted', '2024-07-18 09:00:00', '2024-07-19 14:20:00', 'Juan Santos', 'Global Rice Ltd');

INSERT INTO `documents` (`id`, `userId`, `documentType`, `fileName`, `fileUrl`, `status`, `businessName`, `permitNumber`, `expiryDate`, `uploadedAt`) VALUES
('doc1', 'farmer1', 'business_registration', 'business_cert_2024.pdf', '/docs/business_cert.pdf', 'verified', 'Maria''s Rice Farm', 'BR-2024-001', '2025-12-31', '2024-07-10 08:00:00'),
('doc2', 'importer1', 'permit', 'import_permit.pdf', '/docs/import_permit.pdf', 'pending', NULL, 'IMP-2024-123', '2024-12-31', '2024-07-15 10:00:00');

INSERT INTO `notifications` (`id`, `userId`, `type`, `title`, `message`, `read`, `createdAt`, `relatedId`) VALUES
('notif1', 'supplier1', 'stock_match', 'New Stock Match Found', 'Thai Jasmine rice at ₱28/kg matches your criteria', 0, '2024-07-20 15:00:00', 'stock4'),
('notif2', 'farmer1', 'request_status', 'Procurement Request Accepted', 'Your request for 100 kg Dinorado has been accepted', 1, '2024-07-19 12:00:00', 'req1');
