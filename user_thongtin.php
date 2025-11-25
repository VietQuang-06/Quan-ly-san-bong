<?php
session_start();
require_once "config.php";

// Chỉ cho khách hàng đăng nhập
if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'khachhang') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();
$user_id = $_SESSION['user']['id'];
$msg = "";

// Lấy thông tin user
$stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $re_pass  = $_POST['re_pass'];

    if (empty($old_pass) || empty($new_pass) || empty($re_pass)) {
        $msg = "❌ Vui lòng nhập đầy đủ thông tin.";
    } elseif ($new_pass !== $re_pass) {
        $msg = "❌ Mật khẩu nhập lại không khớp.";
    } else {
        // Kiểm tra mật khẩu cũ (so sánh trực tiếp, không hash)
        if ($old_pass !== $user['matkhau']) {
            $msg = "❌ Mật khẩu cũ không đúng.";
        } else {
            // Cập nhật mật khẩu mới (không hash)
            $stmt = $pdo->prepare("UPDATE nguoidung SET matkhau=?, ngay_capnhat=NOW() WHERE id=?");
            $stmt->execute([$new_pass, $user_id]);

            $msg = "✅ Đổi mật khẩu thành công!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>👤 Thông tin cá nhân</title>
  <style>
    :root { --blue:#0b2e59; --blue2:#144d8a; --bg:#f4f6f9; --text:#333; --muted:#666;
            --green:#2e7d32; --red:#c62828; }
    body { font-family: Arial, sans-serif; margin:0; padding:20px; background:var(--bg); color:var(--text);}
    .top-bar { margin-bottom:15px; }
    .back-btn { display:inline-block; padding:8px 14px; background:var(--blue); color:#fff;
                text-decoration:none; border-radius:6px; font-weight:bold; }
    .back-btn:hover { background:var(--blue2); }
    h2 { color:var(--blue); margin-bottom:20px; text-align:center; }
    .card { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:12px;
            box-shadow:0 6px 18px rgba(0,0,0,0.1); margin-bottom:20px; }
    .info p { margin:6px 0; font-size:15px; }
    .info span { font-weight:bold; color:var(--blue); }
    label { display:block; margin:10px 0 5px; font-weight:bold; }
    input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; }
    button { margin-top:15px; width:100%; padding:12px; background:var(--blue); color:#fff;
             border:none; border-radius:6px; font-weight:bold; cursor:pointer; }
    button:hover { background:var(--blue2); }
    .msg { padding:12px; border-radius:6px; margin-bottom:15px; text-align:center; }
    .msg.success { background:#e8f5e9; color:var(--green); }
    .msg.error { background:#fdecea; color:var(--red); }
  </style>
</head>
<body>
  <div class="top-bar">
    <a href="user_home.php" class="back-btn">⬅️ Quay lại Trang chủ</a>
  </div>

  <h2>👤 Thông tin cá nhân</h2>

  <?php if ($msg): ?>
    <div class="msg <?= strpos($msg,'❌')!==false ? 'error' : 'success' ?>"><?= $msg ?></div>
  <?php endif; ?>

  <div class="card info">
    <p><span>Họ tên:</span> <?= htmlspecialchars($user['hoten']) ?></p>
    <p><span>Tài khoản:</span> <?= htmlspecialchars($user['taikhoan']) ?></p>
    <p><span>Số điện thoại:</span> <?= htmlspecialchars($user['sdt'] ?? 'Chưa cập nhật') ?></p>
    <p><span>Email:</span> <?= htmlspecialchars($user['email'] ?? 'Chưa cập nhật') ?></p>
  </div>

  <div class="card">
    <h3>🔑 Đổi mật khẩu</h3>
    <form method="post">
      <label>Mật khẩu cũ:</label>
      <input type="password" name="old_pass" required>

      <label>Mật khẩu mới:</label>
      <input type="password" name="new_pass" required>

      <label>Nhập lại mật khẩu mới:</label>
      <input type="password" name="re_pass" required>

      <button type="submit">Cập nhật mật khẩu</button>
    </form>
  </div>
</body>
</html>
