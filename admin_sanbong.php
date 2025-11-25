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

// Hàm hiển thị trạng thái đẹp
function hienThiTinhTrang($tt) {
    switch ($tt) {
        case 'con_trong':    return 'Còn trống';
        case 'da_dat':       return 'Đã đặt';
        case 'dang_bao_tri': return 'Đang bảo trì';
        default: return $tt;
    }
}

// Xóa sân bóng
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM sanbong WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_sanbong.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa sân bóng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = trim($_POST['ten_san']);
    $loai = trim($_POST['loai_san']);
    $gia = (int)$_POST['gia_mot_gio'];
    $tinhtrang = $_POST['tinhtrang'];

    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE sanbong SET ten_san=?, loai_san=?, gia_mot_gio=?, tinhtrang=? WHERE id=?");
        $stmt->execute([$ten, $loai, $gia, $tinhtrang, $id]);
        header("Location: admin_sanbong.php?msg=updated");
        exit;
    } else {
        $stmt = $pdo->prepare("INSERT INTO sanbong (ten_san, loai_san, gia_mot_gio, tinhtrang) VALUES (?,?,?,?)");
        $stmt->execute([$ten, $loai, $gia, $tinhtrang]);
        header("Location: admin_sanbong.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editSan = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM sanbong WHERE id=?");
    $stmt->execute([$id]);
    $editSan = $stmt->fetch();
}

// Danh sách sân
$sanbongs = $pdo->query("SELECT * FROM sanbong ORDER BY id DESC")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa sân bóng!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật sân thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm sân thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý sân bóng</title>
  <style>
    body { font-family: Arial; margin:20px; background:#f4f6f9; }
    h2 { color:#0b2e59; }
    .top-bar { margin-bottom:15px; }
    .top-bar a { padding:6px 12px; background:#0b2e59; color:#fff; border-radius:4px; text-decoration:none; font-weight:bold; }
    .top-bar a:hover { background:#144d8a; }
    form { background:#fff; padding:15px; border-radius:6px; margin-bottom:20px; }
    label { display:block; margin:8px 0 4px; font-weight:bold; }
    input, select { padding:6px; width:100%; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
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
  <h2>⚽ Quản lý sân bóng</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editSan['id'] ?? '' ?>">

    <label>Tên sân:</label>
    <input type="text" name="ten_san" placeholder="Nhập tên sân" value="<?= $editSan['ten_san'] ?? '' ?>" required>

    <label>Loại sân:</label>
    <input type="text" name="loai_san" placeholder="Ví dụ: 5, 7, 11 người" value="<?= $editSan['loai_san'] ?? '' ?>">

    <label>Giá mỗi giờ:</label>
    <input type="number" name="gia_mot_gio" placeholder="Nhập giá thuê (VNĐ)" value="<?= $editSan['gia_mot_gio'] ?? '' ?>" required>

    <label>Tình trạng:</label>
    <?php $tt = $editSan['tinhtrang'] ?? ''; ?>
    <select name="tinhtrang" required>
      <option value="">-- Chọn tình trạng --</option>
      <option value="con_trong" <?= $tt=='con_trong'?'selected':'' ?>>Còn trống</option>
      <option value="da_dat" <?= $tt=='da_dat'?'selected':'' ?>>Đã đặt</option>
      <option value="dang_bao_tri" <?= $tt=='dang_bao_tri'?'selected':'' ?>>Đang bảo trì</option>
    </select>

    <button type="submit"><?= $editSan ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách sân -->
  <table>
    <tr>
      <th>ID</th>
      <th>Tên sân</th>
      <th>Loại sân</th>
      <th>Giá/giờ</th>
      <th>Tình trạng</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($sanbongs as $sb): ?>
    <tr>
      <td><?= $sb['id'] ?></td>
      <td><?= htmlspecialchars($sb['ten_san']) ?></td>
      <td><?= htmlspecialchars($sb['loai_san']) ?></td>
      <td><?= number_format($sb['gia_mot_gio']) ?> đ</td>
      <td><?= hienThiTinhTrang($sb['tinhtrang']) ?></td>
      <td>
        <a href="admin_sanbong.php?edit=<?= $sb['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_sanbong.php?delete=<?= $sb['id'] ?>" class="btn" onclick="return confirm('Xóa sân này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
