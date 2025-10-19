-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 11:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bannuochoadb_v2`
--

-- --------------------------------------------------------

--
-- Table structure for table `bai_viet`
--

CREATE TABLE `bai_viet` (
  `bai_viet_id` int(11) NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `noi_dung` text NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `tac_gia` varchar(100) DEFAULT NULL,
  `ngay_dang` datetime DEFAULT current_timestamp(),
  `trang_thai` tinyint(1) DEFAULT 1,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bai_viet`
--

INSERT INTO `bai_viet` (`bai_viet_id`, `tieu_de`, `noi_dung`, `hinh_anh`, `tac_gia`, `ngay_dang`, `trang_thai`, `meta_title`, `meta_description`) VALUES
(1, 'Top 5 Nước Hoa Nam Được Yêu Thích Nhất 2025', 'Nội dung bài viết về top 5 nước hoa nam...', 'uploads/articles/top-5-nam.jpg', 'Admin', '2025-09-13 04:34:58', 1, NULL, NULL),
(2, 'Cách Phân Biệt Nước Hoa Thật và Giả', 'Nội dung bài viết về cách phân biệt nước hoa...', 'uploads/articles/real-vs-fake.jpg', 'Admin', '2025-09-13 04:34:58', 1, NULL, NULL),
(3, 'Nước Hoa Niche Là Gì? Tại Sao Lại Đắt Đỏ?', 'Nội dung bài viết giải thích về nước hoa niche...', 'uploads/articles/what-is-niche.jpg', 'Trần Thị Bích', '2025-09-13 04:34:58', 1, NULL, NULL),
(4, 'Chọn Nước Hoa Theo Mùa: Bí Quyết Lưu Hương Bền Lâu', 'Nội dung bài viết về cách chọn nước hoa theo mùa...', 'uploads/articles/perfume-by-season.jpg', 'Admin', '2025-09-13 04:34:58', 1, NULL, NULL),
(5, 'Lịch Sử Thương Hiệu Chanel Và Chai Nước Hoa No.5 Huyền Thoại', 'Nội dung bài viết về lịch sử Chanel...', 'uploads/articles/history-of-chanel.jpg', 'Khách', '2025-09-13 04:34:58', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `banner_id` int(11) NOT NULL,
  `tieu_de` varchar(200) DEFAULT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `duong_dan` varchar(255) DEFAULT NULL,
  `vi_tri` varchar(50) DEFAULT NULL,
  `thu_tu` int(11) DEFAULT 0,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`banner_id`, `tieu_de`, `hinh_anh`, `duong_dan`, `vi_tri`, `thu_tu`, `trang_thai`) VALUES
(1, 'Sale Mùa Hè', 'uploads/banners/summer-sale-banner.jpg', '/chien-dich/chao-he-ruc-ro', 'trang-chu-slider', 1, 1),
(2, 'Nước Hoa Niche', 'uploads/banners/niche-perfume-banner.jpg', '/danh-muc/nuoc-hoa-niche', 'trang-chu-slider', 2, 1),
(3, 'Miễn Phí Vận Chuyển', 'uploads/banners/free-ship-banner.jpg', '/chinh-sach/van-chuyen', 'trang-chu-duoi-slider', 1, 1),
(4, 'Thương hiệu Dior', 'uploads/banners/dior-brand-banner.jpg', '/thuong-hieu/dior', 'trang-danh-muc', 1, 1),
(5, 'Gift Set Sang Trọng', 'uploads/banners/gift-set-banner.jpg', '/danh-muc/gift-set', 'trang-chu-slider', 3, 1),
(6, 'Chanel No.5 Huyền Thoại', 'uploads/banners/chanel-no5-banner.jpg', '/san-pham/chanel-no5', 'trang-chu-slider', 4, 1),
(7, 'Khuyến Mãi 20/10', 'uploads/banners/womens-day-banner.jpg', '/chien-dich/phu-nu-viet-nam', 'trang-chu-slider', 5, 1),
(8, 'Black Friday Siêu Sale', 'uploads/banners/black-friday-banner.jpg', '/chien-dich/black-friday-2025', 'trang-chu-duoi-slider', 2, 1),
(9, 'BST Unisex Hot', 'uploads/banners/unisex-banner.jpg', '/danh-muc/nuoc-hoa-unisex', 'trang-danh-muc', 2, 1),
(10, 'Giáng Sinh An Lành', 'uploads/banners/christmas-banner.jpg', '/chien-dich/giang-sinh-an-lanh', 'trang-chu-slider', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `bien_the_san_pham`
--

CREATE TABLE `bien_the_san_pham` (
  `bien_the_id` int(11) NOT NULL,
  `san_pham_id` int(11) DEFAULT NULL,
  `dung_tich` int(11) DEFAULT NULL,
  `ma_sku` varchar(50) DEFAULT NULL,
  `gia` decimal(18,2) NOT NULL,
  `gia_khuyen_mai` decimal(18,2) DEFAULT NULL,
  `so_luong_ton` int(11) DEFAULT 0,
  `ma_vach` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bien_the_san_pham`
--

INSERT INTO `bien_the_san_pham` (`bien_the_id`, `san_pham_id`, `dung_tich`, `ma_sku`, `gia`, `gia_khuyen_mai`, `so_luong_ton`, `ma_vach`) VALUES
(1, 1, 100, 'CHA-BLE-PAR-100', 4200000.00, NULL, 50, NULL),
(2, 1, 50, 'CHA-BLE-PAR-50', 3100000.00, 2950000.00, 30, NULL),
(3, 2, 100, 'DIO-SAU-EDP-100', 3500000.00, NULL, 80, NULL),
(4, 3, 100, 'CRE-AVE-EDP-100', 7500000.00, NULL, 25, NULL),
(5, 4, 50, 'TOM-BLO-EDP-50', 3800000.00, NULL, 39, NULL),
(6, 5, 100, 'GUC-BLO-EDP-100', 3300000.00, 3150000.00, 60, NULL),
(7, 2, 60, 'DIO-SAU-EDP-60', 2800000.00, NULL, 15, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `binh_luan_bai_viet`
--

CREATE TABLE `binh_luan_bai_viet` (
  `binh_luan_id` int(11) NOT NULL,
  `bai_viet_id` int(11) DEFAULT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `noi_dung` varchar(1000) DEFAULT NULL,
  `ngay_binh_luan` datetime DEFAULT current_timestamp(),
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `binh_luan_bai_viet`
--

INSERT INTO `binh_luan_bai_viet` (`binh_luan_id`, `bai_viet_id`, `nguoi_dung_id`, `noi_dung`, `ngay_binh_luan`, `trang_thai`) VALUES
(1, 1, 3, 'Bài viết rất hay và hữu ích, cảm ơn admin!', '2025-09-13 04:34:58', 1),
(2, 1, 4, 'Mình đang dùng Dior Sauvage, công nhận là rất thơm.', '2025-09-13 04:34:58', 1),
(3, 2, 3, 'Cảm ơn shop đã chia sẻ kiến thức bổ ích. Nhờ bài viết này mình đã tự tin hơn khi mua hàng.', '2025-09-13 04:34:58', 1),
(4, 2, 5, 'Khó phân biệt thật, tốt nhất là mua ở shop uy tín.', '2025-09-13 04:34:58', 0),
(5, 3, 4, 'Giờ thì mình đã hiểu tại sao Creed Aventus lại đắt như vậy.', '2025-09-13 04:34:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `chien_dich_khuyen_mai`
--

CREATE TABLE `chien_dich_khuyen_mai` (
  `chien_dich_id` int(11) NOT NULL,
  `ten_chien_dich` varchar(200) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ngay_bat_dau` datetime DEFAULT NULL,
  `ngay_ket_thuc` datetime DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chien_dich_khuyen_mai`
--

INSERT INTO `chien_dich_khuyen_mai` (`chien_dich_id`, `ten_chien_dich`, `mo_ta`, `hinh_anh`, `ngay_bat_dau`, `ngay_ket_thuc`, `trang_thai`) VALUES
(1, 'Back to School Sale', 'Giảm giá đặc biệt cho mùa tựu trường.', 'uploads/campaigns/back-to-school.jpg', '2025-08-15 00:00:00', '2025-09-15 23:59:59', 1),
(2, 'Black Friday 2025', 'Siêu sale lớn nhất năm.', 'uploads/campaigns/black-friday.jpg', '2025-11-28 00:00:00', '2025-11-30 23:59:59', 1),
(3, 'Chào hè rực rỡ', 'Khuyến mãi nước hoa mùa hè.', 'uploads/campaigns/summer-sale.jpg', '2025-06-01 00:00:00', '2025-06-30 23:59:59', 1),
(4, 'Mừng ngày Phụ nữ Việt Nam 20/10', 'Ưu đãi đặc biệt cho phái đẹp.', 'uploads/campaigns/womens-day.jpg', '2025-10-15 00:00:00', '2025-10-21 23:59:59', 1),
(5, 'Giáng Sinh An Lành', 'Quà tặng ý nghĩa mùa Giáng Sinh.', 'uploads/campaigns/christmas.jpg', '2025-12-01 00:00:00', '2025-12-25 23:59:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `chien_dich_san_pham`
--

CREATE TABLE `chien_dich_san_pham` (
  `chien_dich_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chien_dich_san_pham`
--

INSERT INTO `chien_dich_san_pham` (`chien_dich_id`, `san_pham_id`) VALUES
(1, 2),
(1, 5),
(2, 1),
(2, 3),
(2, 4),
(4, 5);

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `chi_tiet_id` int(11) NOT NULL,
  `don_hang_id` int(11) DEFAULT NULL,
  `bien_the_id` int(11) DEFAULT NULL,
  `so_luong` int(11) NOT NULL,
  `don_gia` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`chi_tiet_id`, `don_hang_id`, `bien_the_id`, `so_luong`, `don_gia`) VALUES
(1, 1, 3, 1, 3500000.00),
(2, 2, 4, 1, 7500000.00),
(3, 3, 6, 1, 3150000.00),
(4, 4, 1, 1, 4200000.00),
(5, 5, 5, 1, 3800000.00),
(6, 1, 5, 1, 3800000.00);

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_gio_hang`
--

CREATE TABLE `chi_tiet_gio_hang` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `bien_the_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chi_tiet_gio_hang`
--

INSERT INTO `chi_tiet_gio_hang` (`id`, `cart_id`, `bien_the_id`, `so_luong`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(13, 1, 4, 1, '2025-09-15 22:34:43', '2025-09-15 22:34:43');

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia`
--

CREATE TABLE `danh_gia` (
  `danh_gia_id` int(11) NOT NULL,
  `san_pham_id` int(11) DEFAULT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `so_sao` int(11) DEFAULT NULL CHECK (`so_sao` between 1 and 5),
  `noi_dung` varchar(1000) DEFAULT NULL,
  `ngay_danh_gia` datetime DEFAULT current_timestamp(),
  `trang_thai` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_gia`
--

INSERT INTO `danh_gia` (`danh_gia_id`, `san_pham_id`, `nguoi_dung_id`, `so_sao`, `noi_dung`, `ngay_danh_gia`, `trang_thai`) VALUES
(1, 2, 3, 5, 'Mùi hương rất nam tính và cuốn hút. Rất hài lòng!', '2025-09-13 04:34:58', 1),
(2, 3, 4, 5, 'Aventus thực sự đẳng cấp. Mùi hương sang trọng và lưu hương lâu.', '2025-09-13 04:34:58', 1),
(3, 1, 4, 4, 'Mùi hương tuyệt vời, nhưng giá hơi cao.', '2025-09-13 04:34:58', 1),
(4, 5, 3, 3, 'Mùi hương hoa cỏ nhẹ nhàng, phù hợp dùng hàng ngày nhưng lưu hương không lâu lắm.', '2025-09-13 04:34:58', 0),
(5, 4, 4, 5, 'Hương thơm độc đáo và bí ẩn, thực sự khác biệt. Tôi rất thích.', '2025-09-13 04:34:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `danh_muc`
--

CREATE TABLE `danh_muc` (
  `danh_muc_id` int(11) NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL,
  `duong_dan` varchar(200) DEFAULT NULL,
  `danh_muc_cha_id` int(11) DEFAULT NULL,
  `mo_ta` varchar(500) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_muc`
--

INSERT INTO `danh_muc` (`danh_muc_id`, `ten_danh_muc`, `duong_dan`, `danh_muc_cha_id`, `mo_ta`, `meta_title`, `meta_description`) VALUES
(1, 'Nước hoa Nam', 'nuoc-hoa-nam', NULL, 'Các loại nước hoa dành cho phái mạnh.', NULL, NULL),
(2, 'Nước hoa Nữ', 'nuoc-hoa-nu', NULL, 'Các loại nước hoa dành cho phái đẹp.', NULL, NULL),
(3, 'Nước hoa Unisex', 'nuoc-hoa-unisex', NULL, 'Nước hoa phù hợp cho cả nam và nữ.', NULL, NULL),
(4, 'Nước hoa Niche', 'nuoc-hoa-niche', NULL, 'Dòng nước hoa độc đáo, cao cấp từ các nhà hương niche.', NULL, NULL),
(5, 'Gift Set', 'gift-set', NULL, 'Bộ quà tặng nước hoa sang trọng.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

CREATE TABLE `don_hang` (
  `don_hang_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `dia_chi_id` int(11) DEFAULT NULL,
  `ngay_dat` datetime DEFAULT current_timestamp(),
  `tong_tien_hang` decimal(18,2) DEFAULT NULL,
  `phi_van_chuyen` decimal(18,2) DEFAULT NULL,
  `giam_gia` decimal(18,2) DEFAULT NULL,
  `tong_thanh_toan` decimal(18,2) DEFAULT NULL,
  `ma_giam_gia_id` int(11) DEFAULT NULL,
  `trang_thai_don_hang_id` int(11) DEFAULT NULL,
  `trang_thai_thanh_toan_id` int(11) DEFAULT NULL,
  `phuong_thuc_thanh_toan_id` int(11) DEFAULT NULL,
  `phuong_thuc_van_chuyen_id` int(11) DEFAULT NULL,
  `ma_van_don` varchar(100) DEFAULT NULL,
  `don_vi_van_chuyen_id` int(11) DEFAULT NULL,
  `ghi_chu` varchar(500) DEFAULT NULL,
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `don_hang`
--

INSERT INTO `don_hang` (`don_hang_id`, `nguoi_dung_id`, `dia_chi_id`, `ngay_dat`, `tong_tien_hang`, `phi_van_chuyen`, `giam_gia`, `tong_thanh_toan`, `ma_giam_gia_id`, `trang_thai_don_hang_id`, `trang_thai_thanh_toan_id`, `phuong_thuc_thanh_toan_id`, `phuong_thuc_van_chuyen_id`, `ma_van_don`, `don_vi_van_chuyen_id`, `ghi_chu`, `ngay_cap_nhat`) VALUES
(1, 3, 1, '2025-09-13 04:34:58', 3500000.00, 30000.00, 50000.00, 3480000.00, 1, 4, 2, 1, 1, 'GHN123456', 1, 'Vui lòng gọi trước khi giao', '2025-09-13 04:34:58'),
(2, 4, 2, '2025-09-13 04:34:58', 7500000.00, 30000.00, 750000.00, 6780000.00, 3, 3, 2, 2, 1, 'GHTK78910', 2, 'Giao hàng giờ hành chính', '2025-09-13 04:34:58'),
(3, 3, 5, '2025-09-13 04:34:58', 3150000.00, 0.00, 0.00, 3150000.00, NULL, 2, 1, 1, 1, NULL, 1, '', '2025-09-13 04:34:58'),
(4, 4, 3, '2025-09-13 04:34:58', 4200000.00, 50000.00, 0.00, 4250000.00, NULL, 1, 1, 3, 2, NULL, 1, '', '2025-09-13 04:34:58'),
(5, 5, 4, '2025-09-13 04:34:58', 3800000.00, 30000.00, 0.00, 3830000.00, NULL, 5, 1, 1, 1, NULL, 2, 'Khách hàng boom hàng', '2025-09-13 04:34:58'),
(6, NULL, NULL, '2025-09-15 09:23:01', 3800000.00, 30000.00, 0.00, 3800000.00, NULL, 1, 1, 1, 2, NULL, NULL, '', '2025-09-15 09:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `don_vi_van_chuyen`
--

CREATE TABLE `don_vi_van_chuyen` (
  `don_vi_van_chuyen_id` int(11) NOT NULL,
  `ten_don_vi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `don_vi_van_chuyen`
--

INSERT INTO `don_vi_van_chuyen` (`don_vi_van_chuyen_id`, `ten_don_vi`) VALUES
(1, 'Giao Hàng Nhanh'),
(2, 'Giao Hàng Tiết Kiệm'),
(3, 'Viettel Post'),
(4, 'VNPost - EMS');

-- --------------------------------------------------------

--
-- Table structure for table `gio_hang`
--

CREATE TABLE `gio_hang` (
  `cart_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gio_hang`
--

INSERT INTO `gio_hang` (`cart_id`, `nguoi_dung_id`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 6, '2025-09-15 13:08:06', '2025-09-15 13:08:06');

-- --------------------------------------------------------

--
-- Table structure for table `hinh_anh_san_pham`
--

CREATE TABLE `hinh_anh_san_pham` (
  `hinh_anh_id` int(11) NOT NULL,
  `san_pham_id` int(11) DEFAULT NULL,
  `duong_dan_anh` varchar(255) DEFAULT NULL,
  `la_anh_dai_dien` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hinh_anh_san_pham`
--

INSERT INTO `hinh_anh_san_pham` (`hinh_anh_id`, `san_pham_id`, `duong_dan_anh`, `la_anh_dai_dien`) VALUES
(1, 1, 'uploads/products/bleu-chanel-1.jpg', 1),
(2, 1, 'uploads/products/bleu-chanel-2.jpg', 0),
(3, 2, 'uploads/products/dior-sauvage-1.jpg', 1),
(4, 3, 'uploads/products/creed-aventus-1.jpg', 1),
(5, 4, 'uploads/products/tomford-black-orchid-1.jpg', 1),
(6, 5, 'uploads/products/gucci-bloom-1.jpg', 1),
(7, 5, 'uploads/products/gucci-bloom-2.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `lich_su_kho`
--

CREATE TABLE `lich_su_kho` (
  `lich_su_id` int(11) NOT NULL,
  `bien_the_id` int(11) DEFAULT NULL,
  `so_luong_thay_doi` int(11) DEFAULT NULL,
  `ly_do` varchar(255) DEFAULT NULL,
  `nguoi_thuc_hien_id` int(11) DEFAULT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lich_su_kho`
--

INSERT INTO `lich_su_kho` (`lich_su_id`, `bien_the_id`, `so_luong_thay_doi`, `ly_do`, `nguoi_thuc_hien_id`, `thoi_gian`) VALUES
(1, 1, 100, 'Nhập hàng đầu kỳ', 1, '2025-09-13 04:34:58'),
(2, 3, 120, 'Nhập hàng đợt mới', 1, '2025-09-13 04:34:58'),
(3, 3, -1, 'Bán hàng - Đơn hàng ID 1', 2, '2025-09-13 04:34:58'),
(4, 4, -1, 'Bán hàng - Đơn hàng ID 2', 2, '2025-09-13 04:34:58'),
(5, 2, 50, 'Nhập hàng đợt mới', 1, '2025-09-13 04:34:58');

-- --------------------------------------------------------

--
-- Table structure for table `lien_he`
--

CREATE TABLE `lien_he` (
  `lien_he_id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `noi_dung` text NOT NULL,
  `ngay_gui` datetime DEFAULT current_timestamp(),
  `trang_thai` varchar(50) DEFAULT 'Chưa xử lý'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lien_he`
--

INSERT INTO `lien_he` (`lien_he_id`, `ho_ten`, `email`, `so_dien_thoai`, `noi_dung`, `ngay_gui`, `trang_thai`) VALUES
(1, 'Trần Văn Hùng', 'hung.tran@email.com', '0915123456', 'Tôi muốn hỏi về chính sách sỉ của cửa hàng.', '2025-09-13 04:34:58', 'Đã xử lý'),
(2, 'Lê Thị Mai', 'mai.le@email.com', '0984987654', 'Sản phẩm Dior Sauvage có hàng bản 200ml không?', '2025-09-13 04:34:58', 'Đã trả lời'),
(3, 'Nguyễn Anh Tuấn', 'tuan.nguyen@email.com', '0909555666', 'Tôi muốn khiếu nại về chất lượng sản phẩm.', '2025-09-13 04:34:58', 'Chưa xử lý'),
(4, 'Phạm Ngọc Bích', 'bich.pham@email.com', '0933777888', 'Cảm ơn shop đã tư vấn nhiệt tình.', '2025-09-13 04:34:58', 'Đã xem'),
(5, 'Hoàng Minh Đức', 'duc.hoang@email.com', '0966111222', 'Tôi muốn hợp tác kinh doanh với shop.', '2025-09-13 04:34:58', 'Chưa xử lý');

-- --------------------------------------------------------

--
-- Table structure for table `ma_giam_gia`
--

CREATE TABLE `ma_giam_gia` (
  `ma_giam_gia_id` int(11) NOT NULL,
  `ma_code` varchar(50) NOT NULL,
  `mo_ta` varchar(500) DEFAULT NULL,
  `loai_giam_gia` varchar(20) NOT NULL,
  `gia_tri_giam` decimal(18,2) NOT NULL,
  `dieu_kien_ap_dung` decimal(18,2) DEFAULT NULL,
  `so_luong_phat_hanh` int(11) DEFAULT NULL,
  `da_su_dung` int(11) DEFAULT 0,
  `ngay_bat_dau` datetime DEFAULT NULL,
  `ngay_ket_thuc` datetime DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ma_giam_gia`
--

INSERT INTO `ma_giam_gia` (`ma_giam_gia_id`, `ma_code`, `mo_ta`, `loai_giam_gia`, `gia_tri_giam`, `dieu_kien_ap_dung`, `so_luong_phat_hanh`, `da_su_dung`, `ngay_bat_dau`, `ngay_ket_thuc`, `trang_thai`) VALUES
(1, 'WELCOME50', 'Giảm 50k cho khách hàng mới', 'fixed', 50000.00, 500000.00, 1000, 0, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 1),
(2, 'FREESHIP', 'Miễn phí vận chuyển', 'shipping', 30000.00, 300000.00, 5000, 0, '2025-09-01 00:00:00', '2025-09-30 23:59:59', 1),
(3, 'SALE10', 'Giảm 10% tổng đơn hàng', 'percentage', 10.00, 1000000.00, 500, 0, '2025-09-09 00:00:00', '2025-09-15 23:59:59', 1),
(4, 'TET2025', 'Giảm 200k mừng Tết Nguyên Đán', 'fixed', 200000.00, 2000000.00, 200, 0, '2026-01-20 00:00:00', '2026-02-10 23:59:59', 1),
(5, 'BIRTHDAY', 'Giảm 15% mừng sinh nhật shop', 'percentage', 15.00, 1500000.00, 100, 0, '2025-10-10 00:00:00', '2025-10-10 23:59:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `nguoi_dung_id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `mat_khau_hash` varchar(255) NOT NULL,
  `gioi_tinh` varchar(10) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`nguoi_dung_id`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau_hash`, `gioi_tinh`, `ngay_sinh`, `anh_dai_dien`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Nguyễn Văn An', 'admin@perfume.com', '0987654321', '$2y$10$N..4oV/PVSx/3S.vGeiF2u0Q2c.8rXG0jC8L5u.0c.6eG4H8fE3iK', 'Nam', '1990-01-15', 'uploads/avatars/admin.jpg', 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(2, 'Trần Thị Bích', 'nhanvien@perfume.com', '0912345678', '$2y$10$N..4oV/PVSx/3S.vGeiF2u0Q2c.8rXG0jC8L5u.0c.6eG4H8fE3iK', 'Nữ', '1995-05-20', 'uploads/avatars/nhanvien.jpg', 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(3, 'Lê Minh Cường', 'cuong.le@email.com', '0905112233', '$2y$10$N..4oV/PVSx/3S.vGeiF2u0Q2c.8rXG0jC8L5u.0c.6eG4H8fE3iK', 'Nam', '1998-11-30', 'uploads/avatars/user3.jpg', 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(4, 'Phạm Thuỳ Dương', 'duong.pham@email.com', '0978445566', '$2y$10$N..4oV/PVSx/3S.vGeiF2u0Q2c.8rXG0jC8L5u.0c.6eG4H8fE3iK', 'Nữ', '2000-02-10', 'uploads/avatars/user4.jpg', 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(5, 'Hoàng Văn Em', 'em.hoang@email.com', '0934778899', '$2y$10$N..4oV/PVSx/3S.vGeiF2u0Q2c.8rXG0jC8L5u.0c.6eG4H8fE3iK', 'Nam', '1999-07-25', 'uploads/avatars/user5.jpg', 0, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(6, 'Nguyễn Hoàng Nhật Huy', 'Nguyenhuy4435@gmail.com', '0867909722', '$2y$10$mE.gETiYXfg6o6d9gDjhsOb5fQGdGlFxnB80oTHpb4X93l8bzkDiS', 'Nam', '2004-12-08', NULL, 1, '2025-09-14 15:19:06', '2025-09-15 21:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung_vai_tro`
--

CREATE TABLE `nguoi_dung_vai_tro` (
  `nguoi_dung_id` int(11) NOT NULL,
  `vai_tro_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoi_dung_vai_tro`
--

INSERT INTO `nguoi_dung_vai_tro` (`nguoi_dung_id`, `vai_tro_id`) VALUES
(1, 1),
(1, 2),
(2, 2),
(3, 3),
(4, 3),
(5, 3),
(6, 3);

-- --------------------------------------------------------

--
-- Table structure for table `nhat_ky_quan_tri`
--

CREATE TABLE `nhat_ky_quan_tri` (
  `nhat_ky_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `hanh_dong` varchar(100) DEFAULT NULL,
  `chi_tiet` varchar(500) DEFAULT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhat_ky_quan_tri`
--

INSERT INTO `nhat_ky_quan_tri` (`nhat_ky_id`, `nguoi_dung_id`, `hanh_dong`, `chi_tiet`, `thoi_gian`) VALUES
(1, 1, 'Cập nhật sản phẩm', 'Cập nhật giá sản phẩm ID 2', '2025-09-13 04:34:58'),
(2, 2, 'Xác nhận đơn hàng', 'Xác nhận đơn hàng ID 3', '2025-09-13 04:34:58'),
(3, 1, 'Thêm mã giảm giá', 'Thêm mã giảm giá mới: SALE10', '2025-09-13 04:34:58'),
(4, 1, 'Khóa người dùng', 'Khóa tài khoản người dùng ID 5 do vi phạm', '2025-09-13 04:34:58'),
(5, 2, 'Trả lời liên hệ', 'Trả lời liên hệ ID 2', '2025-09-13 04:34:58');

-- --------------------------------------------------------

--
-- Table structure for table `nhom_huong`
--

CREATE TABLE `nhom_huong` (
  `nhom_huong_id` int(11) NOT NULL,
  `ten_nhom_huong` varchar(100) NOT NULL,
  `mo_ta` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhom_huong`
--

INSERT INTO `nhom_huong` (`nhom_huong_id`, `ten_nhom_huong`, `mo_ta`) VALUES
(1, 'Hương Gỗ thơm (Aromatic Woody)', 'Sự kết hợp giữa hương gỗ và các nốt hương thơm mát như lavender, thảo mộc.'),
(2, 'Hương Hoa cỏ Trái cây (Floral Fruity)', 'Nhóm hương ngọt ngào, tươi mát từ hoa và trái cây.'),
(3, 'Hương Cam chanh (Citrus)', 'Nhóm hương tươi mát, sảng khoái từ các loại quả họ cam chanh.'),
(4, 'Hương Thảo mộc (Aromatic)', 'Nhóm hương xanh, sạch sẽ từ các loại thảo mộc, oải hương, hương thảo.'),
(5, 'Hương Phương Đông (Oriental)', 'Nhóm hương ấm áp, nồng nàn và quyến rũ từ hổ phách, xạ hương, vani.');

-- --------------------------------------------------------

--
-- Table structure for table `phuong_thuc_thanh_toan`
--

CREATE TABLE `phuong_thuc_thanh_toan` (
  `phuong_thuc_thanh_toan_id` int(11) NOT NULL,
  `ten_phuong_thuc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phuong_thuc_thanh_toan`
--

INSERT INTO `phuong_thuc_thanh_toan` (`phuong_thuc_thanh_toan_id`, `ten_phuong_thuc`) VALUES
(1, 'Thanh toán khi nhận hàng (COD)'),
(2, 'Chuyển khoản ngân hàng'),
(3, 'Thanh toán qua ví MoMo'),
(4, 'Thanh toán qua VNPay');

-- --------------------------------------------------------

--
-- Table structure for table `phuong_thuc_van_chuyen`
--

CREATE TABLE `phuong_thuc_van_chuyen` (
  `phuong_thuc_van_chuyen_id` int(11) NOT NULL,
  `ten_phuong_thuc_vc` varchar(100) NOT NULL,
  `phi_van_chuyen` decimal(18,2) NOT NULL,
  `mo_ta` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phuong_thuc_van_chuyen`
--

INSERT INTO `phuong_thuc_van_chuyen` (`phuong_thuc_van_chuyen_id`, `ten_phuong_thuc_vc`, `phi_van_chuyen`, `mo_ta`) VALUES
(1, 'Giao hàng tiêu chuẩn', 30000.00, 'Giao hàng từ 2-5 ngày làm việc'),
(2, 'Giao hàng nhanh', 50000.00, 'Giao hàng trong 24h (áp dụng nội thành)');

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `san_pham_id` int(11) NOT NULL,
  `ten_san_pham` varchar(200) NOT NULL,
  `duong_dan` varchar(200) DEFAULT NULL,
  `danh_muc_id` int(11) DEFAULT NULL,
  `thuong_hieu_id` int(11) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `gioi_tinh` varchar(20) DEFAULT NULL,
  `nam_ra_mat` int(11) DEFAULT NULL,
  `nong_do` varchar(50) DEFAULT NULL,
  `do_luu_huong` varchar(100) DEFAULT NULL,
  `do_toa_huong` varchar(100) DEFAULT NULL,
  `thoi_diem_khuyen_dung` varchar(100) DEFAULT NULL,
  `huong_dau` varchar(500) DEFAULT NULL,
  `huong_giua` varchar(500) DEFAULT NULL,
  `huong_cuoi` varchar(500) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`san_pham_id`, `ten_san_pham`, `duong_dan`, `danh_muc_id`, `thuong_hieu_id`, `mo_ta`, `gioi_tinh`, `nam_ra_mat`, `nong_do`, `do_luu_huong`, `do_toa_huong`, `thoi_diem_khuyen_dung`, `huong_dau`, `huong_giua`, `huong_cuoi`, `meta_title`, `meta_description`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Bleu de Chanel Parfum', 'bleu-de-chanel-parfum', 1, 1, 'Bleu de Chanel Parfum là một phiên bản có nồng độ đậm đặc nhất trong bộ ba Bleu de Chanel.', 'Nam', 2018, 'Parfum', 'Rất lâu - Trên 12 giờ', 'Gần - Toả hương trong vòng một cánh tay', 'Ngày, Đêm, Xuân, Hạ, Thu, Đông', 'Vỏ chanh, Cam Bergamot, Cây bạc hà, Ngải', 'Hoa Oải Hương, Hoa phong lữ, Hương lục, Quả dứa', 'Gỗ tuyết tùng, Gỗ đàn hương, Đậu Tonka, Amberwood', NULL, NULL, 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(2, 'Dior Sauvage Eau de Parfum', 'dior-sauvage-edp', 1, 2, 'Sauvage Eau de Parfum là một sáng tạo lấy cảm hứng từ sa mạc vào thời khắc hoàng hôn huyền diệu.', 'Nam', 2018, 'Eau de Parfum', 'Lâu - 7 giờ đến 12 giờ', 'Xa - Toả hương trong vòng bán kính 2 mét', 'Ngày, Đêm, Xuân, Thu', 'Cam Bergamot', 'Hoa oải hương, Xuyên tiêu, Đại hồi, Nhục đậu khấu', 'Hương Ambroxan, Hương Va ni', NULL, NULL, 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(3, 'Creed Aventus', 'creed-aventus', 1, 3, 'Creed Aventus là mùi hương dành cho nam giới lấy cảm hứng từ cuộc đời đầy kịch tính của hoàng đế Napoleon.', 'Nam', 2010, 'Eau de Parfum', 'Lâu - 7 giờ đến 12 giờ', 'Gần - Toả hương trong vòng một cánh tay', 'Ngày, Đêm, Xuân, Hạ', 'Cam Bergamot, Quả lý chua đen, Quả dứa, Quả táo xanh', 'Gỗ Bu-lô, Cây hoắc hương, Hoa hồng, Hoa nhài Morocco', 'Xạ hương, Rêu cây sồi, Hương Va ni, Long diên hương', NULL, NULL, 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(4, 'Tom Ford Black Orchid', 'tom-ford-black-orchid', 3, 4, 'Black Orchid là một mùi hương sang trọng và gợi cảm của hoa lan đen và gia vị.', 'Unisex', 2006, 'Eau de Parfum', 'Rất lâu - Trên 12 giờ', 'Xa - Toả hương trong vòng bán kính 2 mét', 'Đêm, Thu, Đông', 'Hoa nhài, Hoa sơn chi, Hoa ngọc lan tây, Cam Bergamot, Chanh vàng Amalfi, Quýt hồng, Quả lý chua đen, Nấm cục', 'Gia vị, Hương trái cây, Hoa sen, Hoa phong lan, Hoa sơn chi, Hoa nhài, Hoa ngọc lan tây', 'Cỏ hương bài, Gỗ đàn hương, Cây hoắc hương, Hổ phách, Nhang, Hương Va ni, Sô cô la Mexico, Xạ hương trắng', NULL, NULL, 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58'),
(5, 'Gucci Bloom Eau de Parfum', 'gucci-bloom-edp', 2, 5, 'Gucci Bloom được tạo ra để mở ra như tên của nó, thu hút hương thơm phong phú của một khu vườn rực rỡ đầy hoa.', 'Nữ', 2017, 'Eau de Parfum', 'Tạm ổn - 3 giờ đến 6 giờ', 'Gần - Toả hương trong vòng một cánh tay', 'Ngày, Xuân', 'Hoa nhài Sambac', 'Hoa huệ trắng', 'Rễ cây diên vĩ', NULL, NULL, 1, '2025-09-13 04:34:58', '2025-09-13 04:34:58');

-- --------------------------------------------------------

--
-- Table structure for table `san_pham_nhom_huong`
--

CREATE TABLE `san_pham_nhom_huong` (
  `san_pham_id` int(11) NOT NULL,
  `nhom_huong_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `san_pham_nhom_huong`
--

INSERT INTO `san_pham_nhom_huong` (`san_pham_id`, `nhom_huong_id`) VALUES
(1, 1),
(1, 4),
(2, 4),
(2, 5),
(3, 2),
(4, 5),
(5, 2);

-- --------------------------------------------------------

--
-- Table structure for table `so_dia_chi`
--

CREATE TABLE `so_dia_chi` (
  `dia_chi_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) DEFAULT NULL,
  `ho_ten_nguoi_nhan` varchar(100) DEFAULT NULL,
  `so_dien_thoai_nguoi_nhan` varchar(20) DEFAULT NULL,
  `tinh_thanh` varchar(100) DEFAULT NULL,
  `quan_huyen` varchar(100) DEFAULT NULL,
  `phuong_xa` varchar(100) DEFAULT NULL,
  `dia_chi_cu_the` varchar(255) DEFAULT NULL,
  `la_dia_chi_mac_dinh` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `so_dia_chi`
--

INSERT INTO `so_dia_chi` (`dia_chi_id`, `nguoi_dung_id`, `ho_ten_nguoi_nhan`, `so_dien_thoai_nguoi_nhan`, `tinh_thanh`, `quan_huyen`, `phuong_xa`, `dia_chi_cu_the`, `la_dia_chi_mac_dinh`) VALUES
(1, 3, 'Lê Minh Cường', '0905112233', 'TP. Hồ Chí Minh', 'Quận 1', 'Phường Bến Nghé', '123 Đường Đồng Khởi', 1),
(2, 4, 'Phạm Thuỳ Dương', '0978445566', 'Hà Nội', 'Quận Hoàn Kiếm', 'Phường Hàng Bài', '456 Phố Huế', 1),
(3, 4, 'Nguyễn Văn Ba (Bố)', '0988111222', 'Hà Nội', 'Quận Hai Bà Trưng', 'Phường Bạch Mai', '789 Đường Lê Duẩn', 0),
(4, 5, 'Hoàng Văn Em', '0934778899', 'Đà Nẵng', 'Quận Hải Châu', 'Phường Bình Hiên', '101 Đường 2 tháng 9', 1),
(5, 3, 'Văn phòng Cường', '0905112233', 'TP. Hồ Chí Minh', 'Quận 3', 'Phường 6', 'Tòa nhà Bitexco, Tầng 10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `thuong_hieu`
--

CREATE TABLE `thuong_hieu` (
  `thuong_hieu_id` int(11) NOT NULL,
  `ten_thuong_hieu` varchar(100) NOT NULL,
  `quoc_gia` varchar(50) DEFAULT NULL,
  `mo_ta` varchar(500) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thuong_hieu`
--

INSERT INTO `thuong_hieu` (`thuong_hieu_id`, `ten_thuong_hieu`, `quoc_gia`, `mo_ta`, `logo`) VALUES
(1, 'Chanel', 'Pháp', 'Thương hiệu thời trang và nước hoa cao cấp của Pháp, thành lập bởi Coco Chanel.', 'uploads/logos/chanel.png'),
(2, 'Dior', 'Pháp', 'Christian Dior SE, thường được gọi là Dior, là một thương hiệu xa xỉ của Pháp.', 'uploads/logos/dior.png'),
(3, 'Creed', 'Anh', 'Creed là một nhà sản xuất nước hoa niche đa quốc gia có trụ sở tại Paris.', 'uploads/logos/creed.png'),
(4, 'Tom Ford', 'Mỹ', 'Thương hiệu thời trang cao cấp được thành lập bởi nhà thiết kế Tom Ford.', 'uploads/logos/tomford.png'),
(5, 'Gucci', 'Ý', 'Gucci là một thương hiệu thời trang và đồ da cao cấp của Ý.', 'uploads/logos/gucci.png');

-- --------------------------------------------------------

--
-- Table structure for table `trang_noi_dung`
--

CREATE TABLE `trang_noi_dung` (
  `trang_id` int(11) NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `noi_dung` text NOT NULL,
  `duong_dan` varchar(200) DEFAULT NULL,
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trang_noi_dung`
--

INSERT INTO `trang_noi_dung` (`trang_id`, `tieu_de`, `noi_dung`, `duong_dan`, `ngay_cap_nhat`, `trang_thai`) VALUES
(1, 'Giới thiệu', 'Nội dung trang giới thiệu về cửa hàng...', '/gioi-thieu', '2025-09-13 04:34:58', 1),
(2, 'Chính sách bảo mật', 'Nội dung trang chính sách bảo mật...', '/chinh-sach-bao-mat', '2025-09-13 04:34:58', 1),
(3, 'Chính sách đổi trả', 'Nội dung trang chính sách đổi trả...', '/chinh-sach-doi-tra', '2025-09-13 04:34:58', 1),
(4, 'Hướng dẫn mua hàng', 'Nội dung trang hướng dẫn mua hàng...', '/huong-dan-mua-hang', '2025-09-13 04:34:58', 1),
(5, 'Điều khoản dịch vụ', 'Nội dung trang điều khoản dịch vụ...', '/dieu-khoan-dich-vu', '2025-09-13 04:34:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `trang_thai_don_hang`
--

CREATE TABLE `trang_thai_don_hang` (
  `trang_thai_don_hang_id` int(11) NOT NULL,
  `ten_trang_thai` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trang_thai_don_hang`
--

INSERT INTO `trang_thai_don_hang` (`trang_thai_don_hang_id`, `ten_trang_thai`) VALUES
(1, 'Chờ xác nhận'),
(2, 'Đã xác nhận'),
(3, 'Đang giao hàng'),
(4, 'Giao hàng thành công'),
(5, 'Đã hủy'),
(6, 'Yêu cầu trả hàng');

-- --------------------------------------------------------

--
-- Table structure for table `trang_thai_thanh_toan`
--

CREATE TABLE `trang_thai_thanh_toan` (
  `trang_thai_thanh_toan_id` int(11) NOT NULL,
  `ten_trang_thai_tt` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trang_thai_thanh_toan`
--

INSERT INTO `trang_thai_thanh_toan` (`trang_thai_thanh_toan_id`, `ten_trang_thai_tt`) VALUES
(1, 'Chưa thanh toán'),
(2, 'Đã thanh toán'),
(3, 'Thanh toán thất bại');

-- --------------------------------------------------------

--
-- Table structure for table `vai_tro`
--

CREATE TABLE `vai_tro` (
  `vai_tro_id` int(11) NOT NULL,
  `ten_vai_tro` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vai_tro`
--

INSERT INTO `vai_tro` (`vai_tro_id`, `ten_vai_tro`) VALUES
(3, 'Khách hàng'),
(2, 'Nhân viên'),
(1, 'Quản trị viên');

-- --------------------------------------------------------

--
-- Table structure for table `yeu_thich`
--

CREATE TABLE `yeu_thich` (
  `nguoi_dung_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `yeu_thich`
--

INSERT INTO `yeu_thich` (`nguoi_dung_id`, `san_pham_id`, `ngay_tao`) VALUES
(3, 1, '2025-09-13 04:34:58'),
(3, 3, '2025-09-13 04:34:58'),
(4, 1, '2025-09-13 04:34:58'),
(4, 2, '2025-09-13 04:34:58'),
(4, 5, '2025-09-13 04:34:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bai_viet`
--
ALTER TABLE `bai_viet`
  ADD PRIMARY KEY (`bai_viet_id`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`banner_id`);

--
-- Indexes for table `bien_the_san_pham`
--
ALTER TABLE `bien_the_san_pham`
  ADD PRIMARY KEY (`bien_the_id`),
  ADD UNIQUE KEY `ma_sku` (`ma_sku`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Indexes for table `binh_luan_bai_viet`
--
ALTER TABLE `binh_luan_bai_viet`
  ADD PRIMARY KEY (`binh_luan_id`),
  ADD KEY `bai_viet_id` (`bai_viet_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `chien_dich_khuyen_mai`
--
ALTER TABLE `chien_dich_khuyen_mai`
  ADD PRIMARY KEY (`chien_dich_id`);

--
-- Indexes for table `chien_dich_san_pham`
--
ALTER TABLE `chien_dich_san_pham`
  ADD PRIMARY KEY (`chien_dich_id`,`san_pham_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Indexes for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`chi_tiet_id`),
  ADD KEY `don_hang_id` (`don_hang_id`),
  ADD KEY `bien_the_id` (`bien_the_id`);

--
-- Indexes for table `chi_tiet_gio_hang`
--
ALTER TABLE `chi_tiet_gio_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `bien_the_id` (`bien_the_id`);

--
-- Indexes for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`danh_gia_id`),
  ADD KEY `san_pham_id` (`san_pham_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`danh_muc_id`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`),
  ADD KEY `danh_muc_cha_id` (`danh_muc_cha_id`);

--
-- Indexes for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`don_hang_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`),
  ADD KEY `dia_chi_id` (`dia_chi_id`),
  ADD KEY `ma_giam_gia_id` (`ma_giam_gia_id`),
  ADD KEY `trang_thai_don_hang_id` (`trang_thai_don_hang_id`),
  ADD KEY `trang_thai_thanh_toan_id` (`trang_thai_thanh_toan_id`),
  ADD KEY `phuong_thuc_thanh_toan_id` (`phuong_thuc_thanh_toan_id`),
  ADD KEY `phuong_thuc_van_chuyen_id` (`phuong_thuc_van_chuyen_id`),
  ADD KEY `don_vi_van_chuyen_id` (`don_vi_van_chuyen_id`);

--
-- Indexes for table `don_vi_van_chuyen`
--
ALTER TABLE `don_vi_van_chuyen`
  ADD PRIMARY KEY (`don_vi_van_chuyen_id`);

--
-- Indexes for table `gio_hang`
--
ALTER TABLE `gio_hang`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `hinh_anh_san_pham`
--
ALTER TABLE `hinh_anh_san_pham`
  ADD PRIMARY KEY (`hinh_anh_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Indexes for table `lich_su_kho`
--
ALTER TABLE `lich_su_kho`
  ADD PRIMARY KEY (`lich_su_id`),
  ADD KEY `bien_the_id` (`bien_the_id`),
  ADD KEY `nguoi_thuc_hien_id` (`nguoi_thuc_hien_id`);

--
-- Indexes for table `lien_he`
--
ALTER TABLE `lien_he`
  ADD PRIMARY KEY (`lien_he_id`);

--
-- Indexes for table `ma_giam_gia`
--
ALTER TABLE `ma_giam_gia`
  ADD PRIMARY KEY (`ma_giam_gia_id`),
  ADD UNIQUE KEY `ma_code` (`ma_code`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`nguoi_dung_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `nguoi_dung_vai_tro`
--
ALTER TABLE `nguoi_dung_vai_tro`
  ADD PRIMARY KEY (`nguoi_dung_id`,`vai_tro_id`),
  ADD KEY `vai_tro_id` (`vai_tro_id`);

--
-- Indexes for table `nhat_ky_quan_tri`
--
ALTER TABLE `nhat_ky_quan_tri`
  ADD PRIMARY KEY (`nhat_ky_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `nhom_huong`
--
ALTER TABLE `nhom_huong`
  ADD PRIMARY KEY (`nhom_huong_id`);

--
-- Indexes for table `phuong_thuc_thanh_toan`
--
ALTER TABLE `phuong_thuc_thanh_toan`
  ADD PRIMARY KEY (`phuong_thuc_thanh_toan_id`);

--
-- Indexes for table `phuong_thuc_van_chuyen`
--
ALTER TABLE `phuong_thuc_van_chuyen`
  ADD PRIMARY KEY (`phuong_thuc_van_chuyen_id`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`san_pham_id`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`),
  ADD KEY `danh_muc_id` (`danh_muc_id`),
  ADD KEY `thuong_hieu_id` (`thuong_hieu_id`);

--
-- Indexes for table `san_pham_nhom_huong`
--
ALTER TABLE `san_pham_nhom_huong`
  ADD PRIMARY KEY (`san_pham_id`,`nhom_huong_id`),
  ADD KEY `nhom_huong_id` (`nhom_huong_id`);

--
-- Indexes for table `so_dia_chi`
--
ALTER TABLE `so_dia_chi`
  ADD PRIMARY KEY (`dia_chi_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Indexes for table `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  ADD PRIMARY KEY (`thuong_hieu_id`);

--
-- Indexes for table `trang_noi_dung`
--
ALTER TABLE `trang_noi_dung`
  ADD PRIMARY KEY (`trang_id`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`);

--
-- Indexes for table `trang_thai_don_hang`
--
ALTER TABLE `trang_thai_don_hang`
  ADD PRIMARY KEY (`trang_thai_don_hang_id`);

--
-- Indexes for table `trang_thai_thanh_toan`
--
ALTER TABLE `trang_thai_thanh_toan`
  ADD PRIMARY KEY (`trang_thai_thanh_toan_id`);

--
-- Indexes for table `vai_tro`
--
ALTER TABLE `vai_tro`
  ADD PRIMARY KEY (`vai_tro_id`),
  ADD UNIQUE KEY `ten_vai_tro` (`ten_vai_tro`);

--
-- Indexes for table `yeu_thich`
--
ALTER TABLE `yeu_thich`
  ADD PRIMARY KEY (`nguoi_dung_id`,`san_pham_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bai_viet`
--
ALTER TABLE `bai_viet`
  MODIFY `bai_viet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `banner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bien_the_san_pham`
--
ALTER TABLE `bien_the_san_pham`
  MODIFY `bien_the_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `binh_luan_bai_viet`
--
ALTER TABLE `binh_luan_bai_viet`
  MODIFY `binh_luan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chien_dich_khuyen_mai`
--
ALTER TABLE `chien_dich_khuyen_mai`
  MODIFY `chien_dich_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  MODIFY `chi_tiet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `chi_tiet_gio_hang`
--
ALTER TABLE `chi_tiet_gio_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `danh_gia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `danh_muc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `don_hang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `don_vi_van_chuyen`
--
ALTER TABLE `don_vi_van_chuyen`
  MODIFY `don_vi_van_chuyen_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gio_hang`
--
ALTER TABLE `gio_hang`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hinh_anh_san_pham`
--
ALTER TABLE `hinh_anh_san_pham`
  MODIFY `hinh_anh_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lich_su_kho`
--
ALTER TABLE `lich_su_kho`
  MODIFY `lich_su_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lien_he`
--
ALTER TABLE `lien_he`
  MODIFY `lien_he_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ma_giam_gia`
--
ALTER TABLE `ma_giam_gia`
  MODIFY `ma_giam_gia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `nguoi_dung_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `nhat_ky_quan_tri`
--
ALTER TABLE `nhat_ky_quan_tri`
  MODIFY `nhat_ky_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nhom_huong`
--
ALTER TABLE `nhom_huong`
  MODIFY `nhom_huong_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `phuong_thuc_thanh_toan`
--
ALTER TABLE `phuong_thuc_thanh_toan`
  MODIFY `phuong_thuc_thanh_toan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `phuong_thuc_van_chuyen`
--
ALTER TABLE `phuong_thuc_van_chuyen`
  MODIFY `phuong_thuc_van_chuyen_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `san_pham_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `so_dia_chi`
--
ALTER TABLE `so_dia_chi`
  MODIFY `dia_chi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  MODIFY `thuong_hieu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trang_noi_dung`
--
ALTER TABLE `trang_noi_dung`
  MODIFY `trang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trang_thai_don_hang`
--
ALTER TABLE `trang_thai_don_hang`
  MODIFY `trang_thai_don_hang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trang_thai_thanh_toan`
--
ALTER TABLE `trang_thai_thanh_toan`
  MODIFY `trang_thai_thanh_toan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vai_tro`
--
ALTER TABLE `vai_tro`
  MODIFY `vai_tro_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bien_the_san_pham`
--
ALTER TABLE `bien_the_san_pham`
  ADD CONSTRAINT `bien_the_san_pham_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`);

--
-- Constraints for table `binh_luan_bai_viet`
--
ALTER TABLE `binh_luan_bai_viet`
  ADD CONSTRAINT `binh_luan_bai_viet_ibfk_1` FOREIGN KEY (`bai_viet_id`) REFERENCES `bai_viet` (`bai_viet_id`),
  ADD CONSTRAINT `binh_luan_bai_viet_ibfk_2` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `chien_dich_san_pham`
--
ALTER TABLE `chien_dich_san_pham`
  ADD CONSTRAINT `chien_dich_san_pham_ibfk_1` FOREIGN KEY (`chien_dich_id`) REFERENCES `chien_dich_khuyen_mai` (`chien_dich_id`),
  ADD CONSTRAINT `chien_dich_san_pham_ibfk_2` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`);

--
-- Constraints for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`don_hang_id`),
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_2` FOREIGN KEY (`bien_the_id`) REFERENCES `bien_the_san_pham` (`bien_the_id`);

--
-- Constraints for table `chi_tiet_gio_hang`
--
ALTER TABLE `chi_tiet_gio_hang`
  ADD CONSTRAINT `chi_tiet_gio_hang_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `gio_hang` (`cart_id`),
  ADD CONSTRAINT `chi_tiet_gio_hang_ibfk_2` FOREIGN KEY (`bien_the_id`) REFERENCES `bien_the_san_pham` (`bien_the_id`);

--
-- Constraints for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `danh_gia_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`),
  ADD CONSTRAINT `danh_gia_ibfk_2` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD CONSTRAINT `danh_muc_ibfk_1` FOREIGN KEY (`danh_muc_cha_id`) REFERENCES `danh_muc` (`danh_muc_id`);

--
-- Constraints for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`),
  ADD CONSTRAINT `don_hang_ibfk_2` FOREIGN KEY (`dia_chi_id`) REFERENCES `so_dia_chi` (`dia_chi_id`),
  ADD CONSTRAINT `don_hang_ibfk_3` FOREIGN KEY (`ma_giam_gia_id`) REFERENCES `ma_giam_gia` (`ma_giam_gia_id`),
  ADD CONSTRAINT `don_hang_ibfk_4` FOREIGN KEY (`trang_thai_don_hang_id`) REFERENCES `trang_thai_don_hang` (`trang_thai_don_hang_id`),
  ADD CONSTRAINT `don_hang_ibfk_5` FOREIGN KEY (`trang_thai_thanh_toan_id`) REFERENCES `trang_thai_thanh_toan` (`trang_thai_thanh_toan_id`),
  ADD CONSTRAINT `don_hang_ibfk_6` FOREIGN KEY (`phuong_thuc_thanh_toan_id`) REFERENCES `phuong_thuc_thanh_toan` (`phuong_thuc_thanh_toan_id`),
  ADD CONSTRAINT `don_hang_ibfk_7` FOREIGN KEY (`phuong_thuc_van_chuyen_id`) REFERENCES `phuong_thuc_van_chuyen` (`phuong_thuc_van_chuyen_id`),
  ADD CONSTRAINT `don_hang_ibfk_8` FOREIGN KEY (`don_vi_van_chuyen_id`) REFERENCES `don_vi_van_chuyen` (`don_vi_van_chuyen_id`);

--
-- Constraints for table `gio_hang`
--
ALTER TABLE `gio_hang`
  ADD CONSTRAINT `gio_hang_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `hinh_anh_san_pham`
--
ALTER TABLE `hinh_anh_san_pham`
  ADD CONSTRAINT `hinh_anh_san_pham_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`);

--
-- Constraints for table `lich_su_kho`
--
ALTER TABLE `lich_su_kho`
  ADD CONSTRAINT `lich_su_kho_ibfk_1` FOREIGN KEY (`bien_the_id`) REFERENCES `bien_the_san_pham` (`bien_the_id`),
  ADD CONSTRAINT `lich_su_kho_ibfk_2` FOREIGN KEY (`nguoi_thuc_hien_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `nguoi_dung_vai_tro`
--
ALTER TABLE `nguoi_dung_vai_tro`
  ADD CONSTRAINT `nguoi_dung_vai_tro_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`),
  ADD CONSTRAINT `nguoi_dung_vai_tro_ibfk_2` FOREIGN KEY (`vai_tro_id`) REFERENCES `vai_tro` (`vai_tro_id`);

--
-- Constraints for table `nhat_ky_quan_tri`
--
ALTER TABLE `nhat_ky_quan_tri`
  ADD CONSTRAINT `nhat_ky_quan_tri_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `san_pham_ibfk_1` FOREIGN KEY (`danh_muc_id`) REFERENCES `danh_muc` (`danh_muc_id`),
  ADD CONSTRAINT `san_pham_ibfk_2` FOREIGN KEY (`thuong_hieu_id`) REFERENCES `thuong_hieu` (`thuong_hieu_id`);

--
-- Constraints for table `san_pham_nhom_huong`
--
ALTER TABLE `san_pham_nhom_huong`
  ADD CONSTRAINT `san_pham_nhom_huong_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`),
  ADD CONSTRAINT `san_pham_nhom_huong_ibfk_2` FOREIGN KEY (`nhom_huong_id`) REFERENCES `nhom_huong` (`nhom_huong_id`);

--
-- Constraints for table `so_dia_chi`
--
ALTER TABLE `so_dia_chi`
  ADD CONSTRAINT `so_dia_chi_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`);

--
-- Constraints for table `yeu_thich`
--
ALTER TABLE `yeu_thich`
  ADD CONSTRAINT `yeu_thich_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`nguoi_dung_id`),
  ADD CONSTRAINT `yeu_thich_ibfk_2` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`san_pham_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
