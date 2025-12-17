-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 12, 2025 at 03:41 AM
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
-- Database: `laptop_shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `price` int NOT NULL,
  `quantity` int NOT NULL,
  `image` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `number` varchar(12) COLLATE utf8mb4_general_ci NOT NULL,
  `message` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `number` varchar(12) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `total_products` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `total_price` int NOT NULL,
  `placed_on` date DEFAULT NULL,
  `payment_status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Đang duyệt',
  `order_type` enum('online','pos') COLLATE utf8mb4_general_ci DEFAULT 'online',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`, `order_type`) VALUES
(1, 1, 'hao', '0386353533', 'daikha2521@gmail.com', 'Thanh toán khi giao hàng', '5222, tee, reewww, my', ', Lenovo LOQ Gaming 15 i5 16GB RTX 4050 (1) ', 29000000, '2025-12-11', 'Đang duyệt', 'online'),
(2, 1, 'nguyễn đức hoàng', '0384141144', 'DH52200712@gmail.com', 'Thanh toán khi giao hàng', 'qwwe, qewqwqe, qwweqwe, rweqw', ', Lenovo LOQ Gaming 15 i5 16GB RTX 4050 (1) , Dell Vostro 3520 i3 8GB 256GB (1) , MacBook Air M2 13 inch 8GB 256GB (1) ', 68000000, '2025-12-12', '', 'online'),
(3, 1, 'nguyễn đức hoàng', '0384141144', 'DH52200712@gmail.com', 'Thanh toán khi giao hàng', 'aadas, qwqw, asdasasd, eqwwqeqw', ', MacBook Pro 14 inch M2 Pro 16GB 512GB (1) ', 48000000, '2025-12-12', 'Đang duyệt', 'online');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `price` int NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `sold` int NOT NULL DEFAULT '0',
  `image` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `cpu` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `ram` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `storage` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `vga` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `screen` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `os` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock`, `sold`, `image`, `cpu`, `ram`, `storage`, `vga`, `screen`, `os`, `description`) VALUES
(1, 'MacBook Air M2 13 inch 8GB 256GB', 27000000, 20, 0, 'macbook-air-m2-13-256.png', 'Apple M2 8-core', '8GB Unified', '256GB SSD', 'Apple GPU 8-core', '13.6\" Retina 2560x1664', 'macOS', 'MacBook Air M2 mang lại hiệu năng vượt trội, thiết kế mỏng nhẹ, pin lâu.'),
(2, 'MacBook Pro 14 inch M2 Pro 16GB 512GB', 48000000, 10, 0, 'macbook-pro-14-m2-pro-512.png', 'Apple M2 Pro 12-core', '16GB Unified', '512GB SSD', 'Apple GPU 19-core', '14.2\" Liquid Retina XDR', 'macOS', 'MacBook Pro 14 M2 Pro dành cho dân chuyên nghiệp, màn XDR cực đẹp.'),
(3, 'Dell XPS 13 9315 i7 16GB 512GB', 39000000, 15, 0, 'dell-xps-13-9315-i7-16-512.png', 'Intel Core i7-1250U', '16GB LPDDR5', '512GB SSD', 'Intel Iris Xe Graphics', '13.4\" FHD+', 'Windows 11', 'Dell XPS 13 siêu mỏng nhẹ, màn hình sắc nét, build cao cấp.'),
(4, 'Dell Inspiron 15 3520 i5 8GB 512GB', 19000000, 25, 0, 'dell-inspiron-15-3520-i5-8-512.png', 'Intel Core i5-1235U', '8GB DDR4', '512GB SSD', 'Intel Iris Xe', '15.6\" FHD 120Hz', 'Windows 11', 'Dell Inspiron 15 phù hợp học tập – văn phòng.'),
(5, 'Asus TUF Gaming F15 i7 16GB RTX 4060', 32000000, 18, 0, 'asus-tuf-gaming-f15-i7-16-4060.png', 'Intel Core i7-12700H', '16GB DDR5', '512GB SSD', 'NVIDIA RTX 4060 8GB', '15.6\" FHD 144Hz', 'Windows 11', 'Asus TUF Gaming F15 hiệu năng mạnh, tản nhiệt tốt.'),
(6, 'Asus Vivobook 14 X1404 i5 8GB 512GB', 16000000, 30, 0, 'asus-vivobook-14-x1404-i5-8-512.png', 'Intel Core i5-1335U', '8GB DDR4', '512GB SSD', 'Intel Iris Xe', '14\" FHD', 'Windows 11', 'Asus Vivobook 14 nhỏ gọn, pin trâu, phù hợp sinh viên.'),
(7, 'Lenovo ThinkPad X1 Carbon Gen 11 i7 16GB', 52000000, 8, 0, 'lenovo-thinkpad-x1-carbon-gen11.png', 'Intel Core i7-1365U', '16GB LPDDR5', '512GB SSD', 'Intel Iris Xe', '14\" 2.8K OLED', '', 'ThinkPad X1 Carbon Gen 11 – dòng doanh nhân cao cấp bền bỉ.'),
(8, 'Lenovo IdeaPad 3 15IAU7 i5 8GB 512GB', 15500000, 35, 0, 'lenovo-ideapad-3-15iau7-i5-8-512.png', 'Intel Core i5-1235U', '8GB DDR4', '512GB SSD', 'Intel Iris Xe', '15.6\" FHD', 'Windows 11', 'IdeaPad 3 – laptop phổ thông giá rẻ hiệu quả.'),
(9, 'Acer Aspire 7 A715 i5 8GB GTX 1650', 18500000, 22, 0, 'acer-aspire-7-a715-i5-8-1650.png', 'Intel Core i5-12450H', '8GB DDR4', '512GB SSD', 'NVIDIA GTX 1650 4GB', '15.6\" FHD 144Hz', 'Windows 11', 'Acer Aspire 7 – laptop gaming giá rẻ phổ biến nhất.'),
(10, 'Acer Nitro 5 AN515 i7 16GB RTX 3050', 29500000, 16, 0, 'acer-nitro-5-an515-i7-16-3050.png', 'Intel Core i7-11800H', '16GB DDR4', '512GB SSD', 'NVIDIA RTX 3050 4GB', '15.6\" FHD 144Hz', 'Windows 11', 'Acer Nitro 5 – hiệu năng mạnh, tản tốt, phù hợp gaming & đồ họa.'),
(11, 'MSI Gaming GF63 Thin i5 16GB RTX 3050', 26000000, 14, 0, 'msi-gf63-thin-i5-16-3050.png', 'Intel Core i5-11400H', '16GB DDR4', '512GB SSD', 'NVIDIA RTX 3050 4GB', '15.6\" FHD 144Hz', 'Windows 11', 'MSI GF63 Thin – gaming mỏng nhẹ giá tốt.'),
(12, 'MSI Modern 14 C7M Ryzen 5 8GB 512GB', 15000000, 28, 0, 'msi-modern-14-c7m-r5-8-512.png', 'AMD Ryzen 5 7530U', '8GB DDR4', '512GB SSD', 'AMD Radeon Graphics', '14\" FHD', 'Windows 11', 'MSI Modern 14 – laptop học tập – văn phòng giá rẻ.'),
(13, 'HP Pavilion 14 dv2074TU i5 8GB 512GB', 17500000, 26, 0, 'hp-pavilion-14-dv2074tu-i5-8-512.png', 'Intel Core i5-1235U', '8GB DDR4', '512GB SSD', 'Intel Iris Xe', '14\" FHD', 'Windows 11', 'HP Pavilion 14 – máy đẹp, hiệu năng ổn, phù hợp sinh viên.'),
(14, 'HP Omen 16 Gaming i7 16GB RTX 4060', 42000000, 9, 0, 'hp-omen-16-i7-16-4060.png', 'Intel Core i7-13700H', '16GB DDR5', '512GB SSD', 'NVIDIA RTX 4060 8GB', '16.1\" QHD 165Hz', 'Windows 11', 'HP Omen 16 – gaming cao cấp của HP.'),
(15, 'Gigabyte G5 GE i5 16GB RTX 3050', 24500000, 12, 0, 'gigabyte-g5-ge-i5-16-3050.png', 'Intel Core i5-12500H', '16GB DDR4', '512GB SSD', 'NVIDIA RTX 3050 6GB', '15.6\" FHD 144Hz', 'Windows 11', 'Gigabyte G5 GE – gaming hiệu năng tốt giá mềm.'),
(16, 'LG Gram 16Z90R i7 16GB 512GB', 48000000, 7, 0, 'lg-gram-16z90r-i7-16-512.png', 'Intel Core i7-1360P', '16GB LPDDR5', '512GB SSD', 'Intel Iris Xe', '16\" WQXGA', 'Windows 11', 'LG Gram 16 – siêu nhẹ, pin trâu, hướng đến dân văn phòng.'),
(17, 'Surface Laptop 5 13.5 i5 8GB 256GB', 31000000, 10, 0, 'surface-laptop-5-13-i5-8-256.png', 'Intel Core i5-1235U', '8GB LPDDR5', '256GB SSD', 'Intel Iris Xe', '13.5\" PixelSense', 'Windows 11', 'Surface Laptop 5 – thiết kế đẹp, sang trọng, cảm ứng mượt.'),
(18, 'Surface Pro 9 i5 8GB 256GB', 33000000, 11, 0, 'surface-pro-9-i5-8-256.png', 'Intel Core i5-1245U', '8GB LPDDR5', '256GB SSD', 'Intel Iris Xe', '13\" PixelSense 120Hz', 'Windows 11', 'Surface Pro 9 – máy tính bảng lai laptop mạnh mẽ.'),
(19, 'Asus ROG Strix G15 i7 16GB RTX 4070', 52000000, 6, 0, 'asus-rog-strix-g15-i7-16-4070.png', 'Intel Core i7-13650HX', '16GB DDR5', '512GB SSD', 'NVIDIA RTX 4070 8GB', '15.6\" FHD 300Hz', 'Windows 11', 'ROG Strix G15 hiệu năng cực mạnh, gaming cao cấp.'),
(20, 'Dell Vostro 3520 i3 8GB 256GB', 12000000, 40, 0, 'dell-vostro-3520-i3-8-256.png', 'Intel Core i3-1115G4', '8GB DDR4', '256GB SSD', 'Intel UHD Graphics', '15.6\" FHD', 'Windows 11', 'Dell Vostro 3520 – laptop văn phòng giá rẻ.'),
(21, 'Lenovo LOQ Gaming 15 i5 16GB RTX 4050', 29000000, 13, 0, 'lenovo-loq-15-i5-16-4050.png', 'Intel Core i5-13450HX', '16GB DDR5', '512GB SSD', 'NVIDIA RTX 4050 6GB', '15.6\" FHD 144Hz', 'Windows 11', 'Lenovo LOQ Gaming 15 – gaming quốc dân 2024–2025.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`) VALUES
(1, 'Khách hàng demo', 'user@example.com', '123456', 'user'),
(2, 'Quản trị viên', 'admin@example.com', '654321', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
