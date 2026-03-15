-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 15, 2026 at 01:58 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbquanlybanhang`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_url`, `link_url`, `sort_order`, `is_active`, `start_date`, `end_date`) VALUES
(1, 'Ưu đãi cuối tuần', 'Giảm đến 20% cho nhóm hàng thiết yếu.', 'https://placehold.co/1200x400', '/products', 1, 1, '2026-01-01', '2026-12-31'),
(2, 'Mua sắm nhanh cho gia đình', 'Khám phá danh mục rau củ, đồ uống và đồ khô bán chạy.', 'https://placehold.co/1200x400', '/categories', 2, 1, '2026-01-01', '2026-12-31');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image_url`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'Rau củ quả', 'rau-cu-qua', 'Nhóm hàng rau củ tươi, trái cây nội địa và nhập khẩu.', 'assets/images/danh_muc/rau_cu_qua.jpg', 1, 1, 1, '2026-03-14 17:49:50'),
(2, 'Đồ uống', 'do-uong', 'Nước giải khát, sữa, cà phê và các loại nước đóng chai.', 'assets/images/danh_muc/do_uong.jpg', 1, 2, 1, '2026-03-14 17:49:50'),
(3, 'Đồ khô', 'do-kho', 'Gạo, mì, gia vị và các sản phẩm dùng hằng ngày.', 'assets/images/danh_muc/do_kho.jpg', 1, 3, 1, '2026-03-14 17:49:50'),
(4, 'Chăm sóc cá nhân', 'cham-soc-ca-nhan', 'Sữa tắm, dầu gội, kem đánh răng và sản phẩm vệ sinh.', 'assets/images/danh_muc/cham_soc_ca_nhan.webp', 1, 4, 1, '2026-03-14 17:49:50'),
(5, 'Hàng gia dụng', 'hang-gia-dung', 'Khăn giấy, túi rác, hộp đựng và đồ dùng gia đình.', 'assets/images/hang_gia_dung.jpg', 0, 5, 1, '2026-03-14 17:49:50'),
(6, 'Thực phẩm đông lạnh', 'thuc-pham-dong-lanh', 'Thịt viên, xúc xích, hải sản và đồ ăn tiện lợi.', 'assets/images/thuc_pham_dong_lanh.jpg', 0, 6, 1, '2026-03-14 17:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `full_name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 'Khách demo', 'demo@ssm.com', '0909123456', 'Hỏi giờ mở cửa', 'Cho mình hỏi siêu thị có hỗ trợ nhận hàng tại quầy không?', '2026-03-14 17:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `excerpt`, `content`, `is_active`, `created_at`) VALUES
(1, 'gioi-thieu', 'Giới thiệu website', 'Website quản lý bán hàng siêu thị được xây dựng theo hướng MVC và tách API công khai.', 'SSM Website là đồ án mô phỏng bài toán bán hàng siêu thị trực tuyến.\n\nỞ Sprint 1, hệ thống tập trung vào nhóm chức năng nền tảng gồm trang chủ, danh mục, duyệt sản phẩm, tìm kiếm và lọc, đăng ký hoặc đăng nhập, quản lý hồ sơ cơ bản và các trang thông tin như giới thiệu, liên hệ.\n\nKiến trúc được tách theo mô hình MVC để backend có thể tái sử dụng khi nhóm bắt đầu thiết kế layout hoàn chỉnh hoặc xây frontend riêng tiêu thụ API JSON.', 1, '2026-03-14 17:49:50'),
(2, 'lien-he', 'Liên hệ', 'Kênh tiếp nhận góp ý và nhu cầu hỗ trợ từ khách hàng.', 'Siêu thị mẫu SSM\r\nĐịa chỉ: 123 Võ Văn Ngân, TP. Thủ Đức, TP.HCM\r\nHotline: 1900 1234\r\nEmail: support@ssm.com', 1, '2026-03-14 17:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` int UNSIGNED NOT NULL,
  `sku` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sku`, `slug`, `name`, `short_description`, `description`, `price`, `original_price`, `stock`, `image_url`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'RCQ-001', 'tao-envy-new-zealand', 'Táo Envy New Zealand', 'Táo nhập khẩu giòn ngọt, đóng khay 1kg.', 'Táo Envy loại 1, vị ngọt thanh, thích hợp ăn trực tiếp hoặc làm salad trái cây.', 145000.00, 165000.00, 32, 'assets/images/san_pham/tao_envy_new_zealand.jpg', 1, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(2, 1, 'RCQ-002', 'chuoi-gia-lua', 'Chuối già lụa', 'Chuối chín tự nhiên, bó 1kg.', 'Chuối già lụa được chọn lọc mỗi ngày, phù hợp cho bữa sáng và sinh tố.', 32000.00, 38000.00, 54, 'assets/images/san_pham/chuoi_gia_lua.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(3, 2, 'DU-001', 'sua-tuoi-tiet-trung-it-duong', 'Sữa tươi tiệt trùng ít đường', 'Lốc 4 hộp 180ml.', 'Sản phẩm phù hợp cho gia đình, cung cấp năng lượng và canxi hằng ngày.', 39000.00, 45000.00, 86, 'assets/images/san_pham/sua_tuoi_it_duong.jpg', 1, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(4, 2, 'DU-002', 'nuoc-cam-ep-nguyen-chat', 'Nước cam ép nguyên chất', 'Chai 1 lít, không chất bảo quản.', 'Nước cam vị tươi mát, dùng trực tiếp hoặc bảo quản lạnh trước khi uống.', 56000.00, 62000.00, 25, 'assets/images/san_pham/nuoc_cam_ep_nguyen_chat.jpg', 1, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(5, 3, 'DK-001', 'gao-st25-dac-san', 'Gạo ST25 đặc sản', 'Túi 5kg, hạt dài thơm tự nhiên.', 'Gạo mềm dẻo, phù hợp dùng hằng ngày cho gia đình 3-5 người.', 178000.00, 195000.00, 40, 'assets/images/san_pham/gao_st25.jpg', 1, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(6, 3, 'DK-002', 'mi-spaghetti-so-5', 'Mì Spaghetti số 5', 'Gói 500g.', 'Mì sợi dài chuẩn Ý, dễ chế biến với nhiều loại sốt khác nhau.', 42000.00, 48000.00, 61, 'assets/images/san_pham/mi_spaghetti_5.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(7, 4, 'CS-001', 'sua-tam-thao-duoc', 'Sữa tắm thảo dược', 'Chai 850ml dưỡng ẩm.', 'Mùi hương dịu nhẹ, tạo bọt tốt và hỗ trợ làm sạch da hiệu quả.', 119000.00, 135000.00, 22, 'assets/images/san_pham/sua_tam_thao_duoc.jpg', 1, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(8, 4, 'CS-002', 'dau-goi-buoi-phuc-hoi', 'Dầu gội bưởi phục hồi', 'Chai 650ml dành cho tóc yếu.', 'Sản phẩm hỗ trợ làm sạch da đầu và giảm gãy rụng.', 129000.00, 149000.00, 18, 'assets/images/san_pham/dau_goi_buoi.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(9, 5, 'GD-001', 'khan-giay-cao-cap', 'Khăn giấy cao cấp', 'Lốc 10 gói tiện dụng.', 'Giấy mềm, dai và phù hợp dùng trong gia đình hoặc văn phòng.', 68000.00, 76000.00, 73, 'assets/images/san_pham/khan_giay_cao_cap.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(10, 5, 'GD-002', 'hop-dung-thuc-pham-5-mon', 'Hộp đựng thực phẩm 5 món', 'Bộ hộp nhựa có nắp kín.', 'Giúp bảo quản thức ăn trong tủ lạnh và thuận tiện khi mang đi làm.', 89000.00, 99000.00, 27, 'assets/images/san_pham/hop_dung_thuc_pham.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(11, 6, 'DL-001', 'xuc-xich-heo-xong-khoi', 'Xúc xích heo xông khói', 'Gói 500g, bảo quản đông lạnh.', 'Phù hợp chiên, áp chảo hoặc dùng trong các món ăn nhanh.', 74000.00, 81000.00, 35, 'assets/images/san_pham/xuc_xich_heo_xong_khoi.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15'),
(12, 6, 'DL-002', 'ca-vien-tha-lau', 'Cá viên thả lẩu', 'Gói 400g.', 'Cá viên dai ngon, tiện dùng cho lẩu, mì hoặc chiên giòn.', 52000.00, 59000.00, 41, 'assets/images/san_pham/ca_vien_tha_lau.jpg', 0, 1, '2026-03-14 17:49:50', '2026-03-15 01:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` int UNSIGNED NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_product_images_product` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `sort_order`) VALUES
(13, 5, 'assets/images/san_pham/gao_st25.jpg', 1),
(12, 4, 'assets/images/san_pham/nuoc_cam_ep_nguyen_chat.jpg', 1),
(11, 3, 'assets/images/san_pham/sua_tuoi_it_duong.jpg', 1),
(22, 1, 'assets/images/san_pham/tao_envy_new_zealand.jpg', 1),
(10, 2, 'assets/images/san_pham/chuoi_gia_lua.jpg', 1),
(14, 5, 'assets/images/san_pham/gao_st25_1.jpg', 2),
(15, 6, 'assets/images/san_pham/mi_spaghetti_5.jpg', 1),
(16, 7, 'assets/images/san_pham/sua_tam_thao_duoc.jpg', 1),
(17, 8, 'assets/images/san_pham/dau_goi_buoi.jpg', 1),
(18, 9, 'assets/images/san_pham/khan_giay_cao_cap.jpg', 1),
(19, 10, 'assets/images/san_pham/hop_dung_thuc_pham.jpg', 1),
(20, 11, 'assets/images/san_pham/xuc_xich_heo_xong_khoi.jpg', 1),
(21, 12, 'assets/images/san_pham/ca_vien_tha_lau.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `label`) VALUES
(1, 'admin', 'Quản trị viên'),
(2, 'customer', 'Khách hàng');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int UNSIGNED NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_users_role` (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `password_hash`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Quản trị viên', 'admin@ssm.com', '$2y$10$LbZpfizj9cUOZkGfKtz7Su766nCPgUYT5WO2Oq01YPrBCHcOZ.zHi', '0909000001', 'Thủ Đức, TP.HCM', 'active', '2026-03-14 17:49:50', '2026-03-15 01:49:47'),
(2, 2, 'Nguyễn Văn A', 'khachhang1@ssm.com', '$2y$10$VuUyY6k04EHIvqsEXaqZR.dsaK6.fkUG9YGklSY7uA2sNh/TIGrMW', '0909000002', 'Quận 9, TP.HCM', 'active', '2026-03-14 17:49:50', '2026-03-15 01:57:22');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
