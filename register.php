<?php
session_start();
require_once "config.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taikhoan = trim($_POST['taikhoan'] ?? '');
    $matkhau  = trim($_POST['matkhau'] ?? ''); 
    $hoten    = trim($_POST['hoten'] ?? ''); 
    $sdt      = trim($_POST['sdt'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if ($taikhoan === '' || $matkhau === '') {
        $error = "Vui lòng nhập tài khoản và mật khẩu";
    } else {
        try {
            $pdo = Database::pdo();
            // Kiểm tra tài khoản trùng
            $stmt = $pdo->prepare("SELECT id FROM nguoidung WHERE taikhoan = ?");
            $stmt->execute([$taikhoan]);
            if ($stmt->fetch()) {
                $error = "Tài khoản đã tồn tại!";
            } else {
                // Lưu mật khẩu trực tiếp (không hash)
                $stmt = $pdo->prepare(
                    "INSERT INTO nguoidung (taikhoan, matkhau, vaitro, hoten, sdt, email) 
                     VALUES (?, ?, 'khachhang', ?, ?, ?)"
                );
                $stmt->execute([$taikhoan, $matkhau, $hoten, $sdt, $email]);
                header("Location: login.php?registered=1");
                exit;
            }
        } catch (Exception $e) {
            $error = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký hệ thống quản lý sân bóng</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

  <div class="login-container">
    <div class="login-box animate-slide">
      <h1 class="login-title">Đăng ký hệ thống quản lý sân bóng</h1>
      <p class="subtitle">Đăng ký tài khoản để sử dụng phần mềm quản lý</p>

      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="form-group">
          <div class="input-icon">
            <span>👤</span>
            <input type="text" name="taikhoan" placeholder="Tài khoản" required>
          </div>
        </div>
        <div class="form-group">
          <div class="input-icon">
            <span>🔒</span>
            <input type="password" name="matkhau" placeholder="Mật khẩu" required>
          </div>
        </div>
        <div class="form-group">
          <div class="input-icon">
            <span>📛</span>
            <input type="text" name="hoten" placeholder="Họ và tên">
          </div>
        </div>
        <div class="form-group">
          <div class="input-icon">
            <span>📞</span>
            <input type="text" name="sdt" placeholder="Số điện thoại">
          </div>
        </div>
        <div class="form-group">
          <div class="input-icon">
            <span>✉️</span>
            <input type="email" name="email" placeholder="Email">
          </div>
        </div>
        <button type="submit">Đăng ký</button>
      </form>

      <p class="extra-link">
        Đã có tài khoản? <a href="login.php">Đăng nhập</a>
      </p>
    </div>
  </div>

</body>
</html>
