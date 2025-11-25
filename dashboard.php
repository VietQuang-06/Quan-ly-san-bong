<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();

// Thống kê cơ bản
$totalSan = $pdo->query("SELECT COUNT(*) FROM sanbong")->fetchColumn();
$totalUser = $pdo->query("SELECT COUNT(*) FROM nguoidung WHERE vaitro='khachhang'")->fetchColumn();
$totalDat = $pdo->query("SELECT COUNT(*) FROM datsan")->fetchColumn();
$totalDoanhThu = $pdo->query("SELECT COALESCE(SUM(so_tien),0) FROM hoadon")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Admin - Hệ thống quản lý sân bóng</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-body">

<div class="admin-container">
  <!-- Sidebar menu -->
  <aside class="sidebar">
    <h2>⚽ Quản lý sân bóng</h2>
    <ul>
      <li><a href="dashboard.php">🏠 Trang chủ</a></li>
      <li><a href="admin_sanbong.php">⚽ Quản lý sân bóng</a></li>
      <li><a href="admin_phienthue.php">⏰ Quản lý phiên thuê</a></li>
      <li><a href="admin_datsan.php">📅 Quản lý đặt sân</a></li>
      <li><a href="admin_dichvu.php">🛒 Quản lý dịch vụ</a></li>
      <li><a href="admin_dichvu_sudung.php">🧾 Quản lý dịch vụ đã mua</a></li>
      <li><a href="admin_hoadon.php">💵 Quản lý hóa đơn</a></li>
      <li><a href="admin_nguoidung.php">👤 Quản lý người dùng</a></li>
      <li><a href="logout.php">🚪 Đăng xuất</a></li>
    </ul>
  </aside>

  <!-- Nội dung chính -->
  <main class="main-content">
    <h1>Xin chào, <?= htmlspecialchars($_SESSION['user']['hoten']) ?> 👋</h1>
    <p>Chào mừng bạn đến hệ thống quản lý sân bóng</p>

    <div class="stats">
      <div class="stat-box"><h3><?= $totalSan ?></h3><p>Sân bóng</p></div>
      <div class="stat-box"><h3><?= $totalUser ?></h3><p>Khách hàng</p></div>
      <div class="stat-box"><h3><?= $totalDat ?></h3><p>Lượt đặt sân</p></div>
      <div class="stat-box"><h3><?= number_format($totalDoanhThu) ?> đ</h3><p>Tổng doanh thu</p></div>
    </div>

    <section class="admin-info">
      <h2>📌 Chức năng của Admin</h2>
      <ul>
        <li>Quản lý sân bóng: thêm, sửa, xóa, cập nhật tình trạng.</li>
        <li>Quản lý phiên thuê: thêm/sửa/xóa khung giờ.</li>
        <li>Quản lý đặt sân: xem, duyệt, hủy đặt sân, cập nhật tiền cọc.</li>
        <li>Quản lý dịch vụ: thêm, sửa, xóa dịch vụ; quản lý tồn kho.</li>
        <li>Quản lý dịch vụ đã mua: thêm, sửa, xóa dịch vụ khách hàng mua.</li>
        <li>Quản lý hóa đơn: lập hóa đơn, xem báo cáo doanh thu.</li>
        <li>Quản lý người dùng: thêm nhân viên/khách hàng, sửa, xóa tài khoản.</li>
      </ul>
    </section>
  </main>
</div>

</body>
</html>
