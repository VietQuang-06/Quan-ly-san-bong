-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 25, 2025 lúc 04:12 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlysanbong`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `datsan`
--

CREATE TABLE `datsan` (
  `id` int(11) NOT NULL,
  `khachhang_id` int(11) NOT NULL,
  `phienthue_id` int(11) NOT NULL,
  `ngay_dat` datetime DEFAULT current_timestamp(),
  `tien_coc` int(11) DEFAULT 0,
  `tong_tien` int(11) DEFAULT 0,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` enum('da_dat','da_huy','da_thanh_toan') DEFAULT 'da_dat'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `datsan`
--

INSERT INTO `datsan` (`id`, `khachhang_id`, `phienthue_id`, `ngay_dat`, `tien_coc`, `tong_tien`, `ghi_chu`, `trang_thai`) VALUES
(3, 2, 5, '2025-10-01 22:44:23', 90000, 300000, NULL, ''),
(4, 3, 6, '2025-10-04 07:44:24', 50000, -1500000, NULL, '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dichvu`
--

CREATE TABLE `dichvu` (
  `id` int(11) NOT NULL,
  `ten_dichvu` varchar(100) NOT NULL,
  `don_vi` varchar(50) DEFAULT NULL,
  `gia` int(11) NOT NULL,
  `ton_kho` int(11) DEFAULT 0,
  `mo_ta` text DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_capnhat` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dichvu`
--

INSERT INTO `dichvu` (`id`, `ten_dichvu`, `don_vi`, `gia`, `ton_kho`, `mo_ta`, `ngay_tao`, `ngay_capnhat`) VALUES
(1, 'nước lọc', 'chai', 10000, 100, '', '2025-09-30 23:49:36', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dichvu_sudung`
--

CREATE TABLE `dichvu_sudung` (
  `id` int(11) NOT NULL,
  `datsan_id` int(11) NOT NULL,
  `dichvu_id` int(11) NOT NULL,
  `so_luong` int(11) DEFAULT 1,
  `don_gia` int(11) NOT NULL,
  `thanh_tien` int(11) GENERATED ALWAYS AS (`so_luong` * `don_gia`) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dichvu_sudung`
--

INSERT INTO `dichvu_sudung` (`id`, `datsan_id`, `dichvu_id`, `so_luong`, `don_gia`) VALUES
(2, 4, 1, 3, 10000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `id` int(11) NOT NULL,
  `datsan_id` int(11) NOT NULL,
  `nhanvien_id` int(11) DEFAULT NULL,
  `thoigian_thanhtoan` datetime DEFAULT current_timestamp(),
  `so_tien` int(11) NOT NULL,
  `hinhthuc_thanhtoan` enum('tien_mat','chuyen_khoan','qr') DEFAULT 'tien_mat',
  `trang_thai` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoadon`
--

INSERT INTO `hoadon` (`id`, `datsan_id`, `nhanvien_id`, `thoigian_thanhtoan`, `so_tien`, `hinhthuc_thanhtoan`, `trang_thai`) VALUES
(2, 3, NULL, '2025-10-01 23:13:59', 300000, 'tien_mat', 'da_thanhtoan'),
(3, 4, NULL, '2025-10-04 07:45:22', -1470000, 'tien_mat', 'da_thanhtoan');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL,
  `taikhoan` varchar(50) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `vaitro` enum('admin','nhanvien','khachhang') DEFAULT 'khachhang',
  `hoten` varchar(100) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_capnhat` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `taikhoan`, `matkhau`, `vaitro`, `hoten`, `sdt`, `email`, `ngay_tao`, `ngay_capnhat`) VALUES
(1, 'admin', '123456', 'admin', 'Quản trị viên', '0123456789', 'admin@sanbong.vn', '2025-09-29 09:11:50', '2025-09-29 09:25:54'),
(2, 'Quang', '12345678', 'khachhang', 'Nguyễn Việt Quang', '0368128690', 'vietnguyenquang244@gmail.com', '2025-09-29 22:50:16', '2025-09-30 23:58:50'),
(3, 'Thắng', '123', 'khachhang', 'Nguyễn Doãn Thắng', '0399808082', '', '2025-10-04 07:41:29', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phienthue`
--

CREATE TABLE `phienthue` (
  `id` int(11) NOT NULL,
  `san_id` int(11) NOT NULL,
  `ngay` date NOT NULL,
  `gio_batdau` time NOT NULL,
  `gio_ketthuc` time NOT NULL,
  `trang_thai` enum('con_trong','da_dat','da_hoan_thanh') DEFAULT 'con_trong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phienthue`
--

INSERT INTO `phienthue` (`id`, `san_id`, `ngay`, `gio_batdau`, `gio_ketthuc`, `trang_thai`) VALUES
(5, 5, '2025-10-02', '08:00:00', '10:00:00', 'da_dat'),
(6, 5, '2025-10-04', '10:00:00', '00:00:00', 'da_dat');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanbong`
--

CREATE TABLE `sanbong` (
  `id` int(11) NOT NULL,
  `ten_san` varchar(100) NOT NULL,
  `loai_san` varchar(50) DEFAULT NULL,
  `gia_mot_gio` int(11) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `tinhtrang` enum('con_trong','da_dat','dang_bao_tri') DEFAULT 'con_trong',
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_capnhat` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanbong`
--

INSERT INTO `sanbong` (`id`, `ten_san`, `loai_san`, `gia_mot_gio`, `mo_ta`, `tinhtrang`, `ngay_tao`, `ngay_capnhat`) VALUES
(5, 'Phùng Khoang', '7', 150000, NULL, 'con_trong', '2025-09-30 22:28:09', '2025-09-30 23:55:57');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `datsan`
--
ALTER TABLE `datsan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khachhang_id` (`khachhang_id`),
  ADD KEY `phienthue_id` (`phienthue_id`);

--
-- Chỉ mục cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `dichvu_sudung`
--
ALTER TABLE `dichvu_sudung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `datsan_id` (`datsan_id`),
  ADD KEY `dichvu_id` (`dichvu_id`);

--
-- Chỉ mục cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`id`),
  ADD KEY `datsan_id` (`datsan_id`),
  ADD KEY `nhanvien_id` (`nhanvien_id`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `taikhoan` (`taikhoan`),
  ADD KEY `idx_nguoidung_taikhoan` (`taikhoan`);

--
-- Chỉ mục cho bảng `phienthue`
--
ALTER TABLE `phienthue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_phienthue_san_ngay` (`san_id`,`ngay`);

--
-- Chỉ mục cho bảng `sanbong`
--
ALTER TABLE `sanbong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sanbong_ten` (`ten_san`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `datsan`
--
ALTER TABLE `datsan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `dichvu_sudung`
--
ALTER TABLE `dichvu_sudung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `phienthue`
--
ALTER TABLE `phienthue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `sanbong`
--
ALTER TABLE `sanbong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `datsan`
--
ALTER TABLE `datsan`
  ADD CONSTRAINT `datsan_ibfk_1` FOREIGN KEY (`khachhang_id`) REFERENCES `nguoidung` (`id`),
  ADD CONSTRAINT `datsan_ibfk_2` FOREIGN KEY (`phienthue_id`) REFERENCES `phienthue` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `dichvu_sudung`
--
ALTER TABLE `dichvu_sudung`
  ADD CONSTRAINT `dichvu_sudung_ibfk_1` FOREIGN KEY (`datsan_id`) REFERENCES `datsan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dichvu_sudung_ibfk_2` FOREIGN KEY (`dichvu_id`) REFERENCES `dichvu` (`id`);

--
-- Các ràng buộc cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`datsan_id`) REFERENCES `datsan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hoadon_ibfk_2` FOREIGN KEY (`nhanvien_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `phienthue`
--
ALTER TABLE `phienthue`
  ADD CONSTRAINT `phienthue_ibfk_1` FOREIGN KEY (`san_id`) REFERENCES `sanbong` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
