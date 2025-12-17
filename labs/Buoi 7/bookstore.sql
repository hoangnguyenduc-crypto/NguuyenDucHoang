-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 01, 2025 at 07:29 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitietdh`
--

DROP TABLE IF EXISTS `chitietdh`;
CREATE TABLE IF NOT EXISTS `chitietdh` (
  `mahd` int NOT NULL,
  `masach` varchar(15) NOT NULL,
  `soluong` tinyint DEFAULT NULL,
  `gia` float DEFAULT NULL,
  PRIMARY KEY (`mahd`,`masach`),
  KEY `FK_CHITIETDH_SACH` (`masach`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hoadon`
--

DROP TABLE IF EXISTS `hoadon`;
CREATE TABLE IF NOT EXISTS `hoadon` (
  `mahd` int NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `ngayhd` datetime DEFAULT NULL,
  `tennguoinhan` varchar(50) DEFAULT NULL,
  `diachinguoinhan` varchar(80) DEFAULT NULL,
  `ngaynhan` date DEFAULT NULL,
  `dienthoainguoinhan` varchar(11) DEFAULT NULL,
  `trangthai` tinyint DEFAULT NULL,
  PRIMARY KEY (`mahd`),
  KEY `FK_HOADON_KHACHHANG` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

DROP TABLE IF EXISTS `khachhang`;
CREATE TABLE IF NOT EXISTS `khachhang` (
  `email` varchar(50) NOT NULL,
  `matkhau` varchar(32) DEFAULT NULL,
  `tenkh` varchar(50) DEFAULT NULL,
  `diachi` varchar(100) DEFAULT NULL,
  `dienthoai` varchar(11) DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loai`
--

DROP TABLE IF EXISTS `loai`;
CREATE TABLE IF NOT EXISTS `loai` (
  `maloai` varchar(5) NOT NULL,
  `tenloai` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`maloai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nhaxb`
--

DROP TABLE IF EXISTS `nhaxb`;
CREATE TABLE IF NOT EXISTS `nhaxb` (
  `manxb` varchar(5) NOT NULL,
  `tennxb` text,
  PRIMARY KEY (`manxb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sach`
--

DROP TABLE IF EXISTS `sach`;
CREATE TABLE IF NOT EXISTS `sach` (
  `masach` varchar(15) NOT NULL,
  `tensach` varchar(250) DEFAULT NULL,
  `mota` text,
  `gia` float DEFAULT NULL,
  `hinh` varchar(50) DEFAULT NULL,
  `manxb` varchar(5) DEFAULT NULL,
  `maloai` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`masach`),
  KEY `FK_SACH_NHAXB` (`manxb`),
  KEY `FK_SACH_LOAI` (`maloai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chitietdh`
--
ALTER TABLE `chitietdh`
  ADD CONSTRAINT `FK_CHITIETDH_HOADON` FOREIGN KEY (`mahd`) REFERENCES `hoadon` (`mahd`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_CHITIETDH_SACH` FOREIGN KEY (`masach`) REFERENCES `sach` (`masach`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `FK_HOADON_KHACHHANG` FOREIGN KEY (`email`) REFERENCES `khachhang` (`email`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `sach`
--
ALTER TABLE `sach`
  ADD CONSTRAINT `FK_SACH_LOAI` FOREIGN KEY (`maloai`) REFERENCES `loai` (`maloai`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_SACH_NHAXB` FOREIGN KEY (`manxb`) REFERENCES `nhaxb` (`manxb`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
