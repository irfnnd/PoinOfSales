-- Database: pos_db
-- Dibuat otomatis untuk Point of Sales (CodeIgniter 4)

CREATE DATABASE IF NOT EXISTS `pos_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pos_db`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `level` int(1) NOT NULL COMMENT '1: Admin, 2: Kasir',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `suppliers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `suppliers` (
  `supplier_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`supplier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `customers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `customers` (
  `customer_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `units`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `units` (
  `unit_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `items`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `items` (
  `item_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `barcode` varchar(100) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `category_id` int(11) UNSIGNED NOT NULL,
  `unit_id` int(11) UNSIGNED NOT NULL,
  `price` bigint(20) NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`item_id`),
  UNIQUE KEY `barcode` (`barcode`),
  KEY `fk_items_category` (`category_id`),
  KEY `fk_items_unit` (`unit_id`),
  CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_items_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`unit_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `stocks`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `stocks` (
  `stock_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `item_id` int(11) UNSIGNED NOT NULL,
  `type` varchar(10) NOT NULL COMMENT 'in / out',
  `detail` varchar(255) DEFAULT NULL,
  `supplier_id` int(11) UNSIGNED DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`stock_id`),
  KEY `fk_stocks_item` (`item_id`),
  KEY `fk_stocks_supplier` (`supplier_id`),
  KEY `fk_stocks_user` (`user_id`),
  CONSTRAINT `fk_stocks_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_stocks_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_stocks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `sales`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sales` (
  `sale_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice` varchar(50) NOT NULL,
  `customer_id` int(11) UNSIGNED DEFAULT NULL,
  `total_price` bigint(20) NOT NULL DEFAULT 0,
  `discount` bigint(20) NOT NULL DEFAULT 0,
  `final_price` bigint(20) NOT NULL DEFAULT 0,
  `cash` bigint(20) NOT NULL DEFAULT 0,
  `remaining` bigint(20) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`sale_id`),
  UNIQUE KEY `invoice` (`invoice`),
  KEY `fk_sales_customer` (`customer_id`),
  KEY `fk_sales_user` (`user_id`),
  CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `transactions`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transactions` (
  `transaction_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) UNSIGNED DEFAULT NULL,
  `transaction_date` datetime DEFAULT NULL,
  `sub_total` bigint(20) NOT NULL DEFAULT 0,
  `discount` bigint(20) NOT NULL DEFAULT 0,
  `grand_total` bigint(20) NOT NULL DEFAULT 0,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`transaction_id`),
  KEY `fk_transactions_customer` (`customer_id`),
  CONSTRAINT `fk_transactions_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `transaction_items`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaction_items` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) UNSIGNED NOT NULL,
  `item_id` int(11) UNSIGNED DEFAULT NULL,
  `item_name` varchar(150) DEFAULT NULL,
  `unit_name` varchar(100) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` bigint(20) NOT NULL DEFAULT 0,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `total` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_trans_items_trans` (`transaction_id`),
  KEY `fk_trans_items_item` (`item_id`),
  CONSTRAINT `fk_trans_items_trans` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_trans_items_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================================
-- SEED DATA
-- ========================================================

-- Users (admin: admin123, kasir: kasir123 via sha1)
INSERT INTO `users` (`user_id`, `username`, `password`, `name`, `address`, `level`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Administrator', 'Kantor Pusat', 1, NOW(), NOW()),
(2, 'kasir', '86909e46a788879684347710c0e5a6ef67daffc6', 'Kasir Toko', 'Toko Cabang', 2, NOW(), NOW())
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Suppliers
INSERT INTO `suppliers` (`supplier_id`, `name`, `phone`, `address`, `description`, `created_at`, `updated_at`) VALUES
(1, 'PT Sumber Makmur Sejahtera', '081234567890', 'Jl. Industri No. 12, Jakarta Barat', 'Supplier snack, biskuit, dan makanan ringan', NOW(), NOW()),
(2, 'CV Bintang Niaga Jaya', '082198765432', 'Jl. Pahlawan No. 45, Surabaya', 'Distributor minuman botol, kaleng, dan serbuk', NOW(), NOW()),
(3, 'UD Harapan Sukses', '085712344321', 'Jl. Sudirman No. 88, Bandung', 'Supplier kebutuhan perlengkapan rumah tangga dan toiletries', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Customers
INSERT INTO `customers` (`customer_id`, `name`, `gender`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Umum', 'L', '-', 'Pelanggan Umum / Non-Member', NOW(), NOW()),
(2, 'Budi Santoso', 'L', '081377889900', 'Jl. Mawar No. 5, Jakarta Timur', NOW(), NOW()),
(3, 'Siti Aminah', 'P', '085211223344', 'Jl. Kenanga No. 17, Depok', NOW(), NOW()),
(4, 'Ahmad Kurniawan', 'L', '087855667788', 'Jl. Dahlia No. 23, Tangerang', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Categories
INSERT INTO `categories` (`category_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Makanan Ringan', NOW(), NOW()),
(2, 'Minuman', NOW(), NOW()),
(3, 'Sembako & Kebutuhan Pokok', NOW(), NOW()),
(4, 'Kebutuhan Rumah Tangga', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Units
INSERT INTO `units` (`unit_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Pcs', NOW(), NOW()),
(2, 'Pack', NOW(), NOW()),
(3, 'Botol', NOW(), NOW()),
(4, 'Dus / Karton', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Items
INSERT INTO `items` (`item_id`, `barcode`, `name`, `category_id`, `unit_id`, `price`, `stock`, `image`, `created_at`, `updated_at`) VALUES
(1, 'A001', 'Indomie Goreng Spesial', 3, 1, 3500, 100, NULL, NOW(), NOW()),
(2, 'A002', 'Teh Botol Sosro 450ml', 2, 3, 6000, 50, NULL, NOW(), NOW()),
(3, 'A003', 'Chitato Sapi Panggang 68g', 1, 2, 11500, 40, NULL, NOW(), NOW()),
(4, 'A004', 'Aqua Air Mineral 600ml', 2, 3, 4000, 80, NULL, NOW(), NOW()),
(5, 'A005', 'Sabun Mandi Lifebuoy Total 10', 4, 1, 4500, 60, NULL, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Stocks (In)
INSERT INTO `stocks` (`stock_id`, `item_id`, `type`, `detail`, `supplier_id`, `qty`, `date`, `user_id`, `created_at`) VALUES
(1, 1, 'in', 'Kulakan awal dari supplier', 1, 100, CURDATE(), 1, NOW()),
(2, 2, 'in', 'Kulakan awal dari distributor minuman', 2, 50, CURDATE(), 1, NOW()),
(3, 3, 'in', 'Kulakan awal dari supplier snack', 1, 40, CURDATE(), 1, NOW())
ON DUPLICATE KEY UPDATE `stock_id`=`stock_id`;
