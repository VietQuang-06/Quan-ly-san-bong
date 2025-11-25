<?php
session_start();
$user = $_SESSION['user'] ?? null;

// Nếu đã login thì tự động điều hướng
if ($user) {
    if ($user['vaitro'] === 'admin') {
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: user_home.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Hệ thống quản lý sân bóng</title>
  <link rel="stylesheet" href="css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <!-- Header -->
  <header class="site-header">
    <div class="logo">
      <img src="image/sanbong_icon.png" alt="Logo" />
      <h1>Hệ thống quản lý sân bóng</h1>
    </div>
    <nav>
      <a href="login.php" class="btn-login">Đăng nhập</a>
    </nav>
  </header>

  <!-- Banner -->
  <section class="banner">
    <div class="banner-text">
      <h2>Đặt sân bóng trực tuyến nhanh chóng</h2>
      <p>Quản lý – Thanh toán – Dịch vụ tích hợp</p>
      <a href="login.php" class="btn-primary">Bắt đầu ngay</a>
    </div>
    <div class="banner-image">
      <img src="image/dat_san_bong_online.png" alt="Đặt sân online">
    </div>
  </section>

  <!-- Giới thiệu -->
  <section class="features">
    <h3>Tính năng nổi bật</h3>
    <div class="feature-list">
      <div class="feature">
        <img src="image/dat_san_bong_online.png" alt="Đặt sân">
        <h4>Đặt sân online</h4>
        <p>Xem lịch trống, chọn giờ và đặt sân tiện lợi.</p>
      </div>
      <div class="feature">
        <img src="image/quan_ly_san_bong_tong_quan.png" alt="Quản lý tổng quan">
        <h4>Quản lý tổng quan</h4>
        <p>Theo dõi doanh thu, đặt sân, dịch vụ trong một giao diện.</p>
      </div>
      <div class="feature">
        <img src="image/img5.png" alt="Hỗ trợ khách hàng">
        <h4>Hỗ trợ khách hàng</h4>
        <p>Dễ dàng quản lý thông tin khách và chăm sóc khách hàng.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <p>&copy; <?= date("Y") ?> Hệ thống quản lý sân bóng</p>
      <p>Email: contact@sanbong.vn | Điện thoại: 0123 456 789</p>
    </div>
  </footer>
</body>
</html>
