<?php
session_start();
require_once "config.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taikhoan = trim($_POST['taikhoan'] ?? '');
    $matkhau  = trim($_POST['matkhau'] ?? '');

    if ($taikhoan === '' || $matkhau === '') {
        $error = "Vui lòng nhập tài khoản và mật khẩu";
    } else {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE taikhoan = ? LIMIT 1");
        $stmt->execute([$taikhoan]);
        $user = $stmt->fetch();

        // So sánh trực tiếp (không hash)
        if ($user && $matkhau === $user['matkhau']) {
            $_SESSION['user'] = [
                'id'    => $user['id'],
                'hoten' => $user['hoten'],
                'vaitro'=> $user['vaitro'],
            ];

            if ($user['vaitro'] === 'admin') {
                header("Location: dashboard.php");
            } else { // Mặc định là khách hàng
                header("Location: user_home.php");
            }
            exit;
        } else {
            $error = "Sai tài khoản hoặc mật khẩu";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập hệ thống quản lý sân bóng</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

  <div class="login-container">
    <div class="login-box animate-slide">
      <h1 class="login-title">Đăng nhập hệ thống quản lý sân bóng</h1>
      <h2>Đăng nhập</h2>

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
        <button type="submit">Đăng nhập</button>
      </form>

      <p class="extra-link">
        Chưa có tài khoản? <a href="register.php">Đăng ký</a>
      </p>
    </div>
  </div>

</body>
</html>
