<?php
session_start();
require_once "config.php";

// Chỉ admin được vào
if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();
$msg = "";

// Xóa người dùng
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM nguoidung WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_nguoidung.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa người dùng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taikhoan = $_POST['taikhoan'];
    $matkhau = !empty($_POST['matkhau']) ? password_hash($_POST['matkhau'], PASSWORD_BCRYPT) : null;
    $vaitro   = $_POST['vaitro'];
    $hoten    = $_POST['hoten'];
    $sdt      = $_POST['sdt'];
    $email    = $_POST['email'];

    if (!empty($_POST['id'])) {
        // cập nhật
        $id = (int)$_POST['id'];
        if ($matkhau) {
            $stmt = $pdo->prepare("UPDATE nguoidung 
                                   SET taikhoan=?, matkhau=?, vaitro=?, hoten=?, sdt=?, email=?, ngay_capnhat=NOW() 
                                   WHERE id=?");
            $stmt->execute([$taikhoan, $matkhau, $vaitro, $hoten, $sdt, $email, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE nguoidung 
                                   SET taikhoan=?, vaitro=?, hoten=?, sdt=?, email=?, ngay_capnhat=NOW() 
                                   WHERE id=?");
            $stmt->execute([$taikhoan, $vaitro, $hoten, $sdt, $email, $id]);
        }
        header("Location: admin_nguoidung.php?msg=updated");
        exit;
    } else {
        // thêm mới
        $stmt = $pdo->prepare("INSERT INTO nguoidung (taikhoan, matkhau, vaitro, hoten, sdt, email, ngay_tao) 
                               VALUES (?,?,?,?,?,?,NOW())");
        $stmt->execute([$taikhoan, $matkhau, $vaitro, $hoten, $sdt, $email]);
        header("Location: admin_nguoidung.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editUser = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE id=?");
    $stmt->execute([$id]);
    $editUser = $stmt->fetch();
}

// Danh sách người dùng
$users = $pdo->query("SELECT * FROM nguoidung ORDER BY id DESC")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa người dùng!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật người dùng thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm người dùng thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý người dùng</title>
  <style>
    body { font-family: Arial; margin:20px; background:#f4f6f9; }
    h2 { color:#0b2e59; }
    .top-bar { margin-bottom:15px; }
    .top-bar a { padding:6px 12px; background:#0b2e59; color:#fff; border-radius:4px; text-decoration:none; font-weight:bold; }
    .top-bar a:hover { background:#144d8a; }
    form { background:#fff; padding:15px; border-radius:6px; margin-bottom:20px; }
    label { display:block; margin:8px 0 4px; font-weight:bold; }
    input, textarea, select { padding:6px; width:100%; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
    button { padding:8px 14px; background:#0b2e59; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#144d8a; }
    table { width:100%; border-collapse:collapse; background:#fff; }
    th, td { border:1px solid #ccc; padding:10px; text-align:center; }
    th { background:#0b2e59; color:#fff; }
    .btn { padding:4px 8px; background:#0b2e59; color:#fff; border-radius:4px; text-decoration:none; margin:0 2px; }
    .btn:hover { background:#144d8a; }
    .msg { padding:10px; margin-bottom:15px; background:#e8f5e9; color:#2e7d32; border-radius:4px; }
  </style>
</head>
<body>
  <h2>👤 Quản lý người dùng</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editUser['id'] ?? '' ?>">

    <label>Tài khoản:</label>
    <input type="text" name="taikhoan" value="<?= $editUser['taikhoan'] ?? '' ?>" required>

    <label>Mật khẩu: (để trống nếu không đổi)</label>
    <input type="password" name="matkhau">

    <label>Vai trò:</label>
    <select name="vaitro" required>
      <option value="admin" <?= ($editUser['vaitro'] ?? '')=='admin'?'selected':'' ?>>Admin</option>
      <option value="nhanvien" <?= ($editUser['vaitro'] ?? '')=='nhanvien'?'selected':'' ?>>Nhân viên</option>
      <option value="khachhang" <?= ($editUser['vaitro'] ?? '')=='khachhang'?'selected':'' ?>>Khách hàng</option>
    </select>

    <label>Họ tên:</label>
    <input type="text" name="hoten" value="<?= $editUser['hoten'] ?? '' ?>">

    <label>Số điện thoại:</label>
    <input type="text" name="sdt" value="<?= $editUser['sdt'] ?? '' ?>">

    <label>Email:</label>
    <input type="email" name="email" value="<?= $editUser['email'] ?? '' ?>">

    <button type="submit"><?= $editUser ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách người dùng -->
  <table>
    <tr>
      <th>ID</th>
      <th>Tài khoản</th>
      <th>Vai trò</th>
      <th>Họ tên</th>
      <th>SĐT</th>
      <th>Email</th>
      <th>Ngày tạo</th>
      <th>Ngày cập nhật</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= htmlspecialchars($u['taikhoan']) ?></td>
      <td><?= $u['vaitro'] ?></td>
      <td><?= htmlspecialchars($u['hoten']) ?></td>
      <td><?= htmlspecialchars($u['sdt']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= $u['ngay_tao'] ?></td>
      <td><?= $u['ngay_capnhat'] ?></td>
      <td>
        <a href="admin_nguoidung.php?edit=<?= $u['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_nguoidung.php?delete=<?= $u['id'] ?>" class="btn" onclick="return confirm('Xóa người dùng này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
