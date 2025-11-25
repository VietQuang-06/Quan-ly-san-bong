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

// Hàm hiển thị trạng thái
function hienThiTrangThai($tt) {
    switch ($tt) {
        case 'con_trong': return 'Còn trống';
        case 'da_dat': return 'Đã đặt';
        case 'da_hoan_thanh': return 'Đã hoàn thành';
        default: return $tt;
    }
}

// Lấy danh sách sân để chọn
$sanbongs = $pdo->query("SELECT id, ten_san FROM sanbong ORDER BY ten_san")->fetchAll();

// Xóa phiên thuê
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM phienthue WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_phienthue.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa phiên thuê
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $san_id = (int)$_POST['san_id'];
    $ngay = $_POST['ngay'];
    $gio_batdau = $_POST['gio_batdau'];
    $gio_ketthuc = $_POST['gio_ketthuc'];
    $trang_thai = $_POST['trang_thai'];

    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE phienthue SET san_id=?, ngay=?, gio_batdau=?, gio_ketthuc=?, trang_thai=? WHERE id=?");
        $stmt->execute([$san_id, $ngay, $gio_batdau, $gio_ketthuc, $trang_thai, $id]);
        header("Location: admin_phienthue.php?msg=updated");
        exit;
    } else {
        $stmt = $pdo->prepare("INSERT INTO phienthue (san_id, ngay, gio_batdau, gio_ketthuc, trang_thai) VALUES (?,?,?,?,?)");
        $stmt->execute([$san_id, $ngay, $gio_batdau, $gio_ketthuc, $trang_thai]);
        header("Location: admin_phienthue.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editPhien = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM phienthue WHERE id=?");
    $stmt->execute([$id]);
    $editPhien = $stmt->fetch();
}

// Danh sách phiên thuê (join tên sân)
$phienthues = $pdo->query("
    SELECT p.*, s.ten_san 
    FROM phienthue p 
    JOIN sanbong s ON p.san_id = s.id 
    ORDER BY p.ngay DESC, p.gio_batdau
")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa phiên thuê!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật phiên thuê thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm phiên thuê thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý phiên thuê</title>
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
  <h2>⏰ Quản lý phiên thuê</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editPhien['id'] ?? '' ?>">

    <label>Sân bóng:</label>
    <select name="san_id" required>
      <option value="">-- Chọn sân --</option>
      <?php foreach ($sanbongs as $s): ?>
        <option value="<?= $s['id'] ?>" <?= ($editPhien['san_id'] ?? '')==$s['id']?'selected':'' ?>>
          <?= htmlspecialchars($s['ten_san']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Ngày:</label>
    <input type="date" name="ngay" value="<?= $editPhien['ngay'] ?? '' ?>" required>

    <label>Giờ bắt đầu:</label>
    <input type="time" name="gio_batdau" value="<?= $editPhien['gio_batdau'] ?? '' ?>" required>

    <label>Giờ kết thúc:</label>
    <input type="time" name="gio_ketthuc" value="<?= $editPhien['gio_ketthuc'] ?? '' ?>" required>

    <label>Trạng thái:</label>
    <?php $tt = $editPhien['trang_thai'] ?? ''; ?>
    <select name="trang_thai" required>
      <option value="con_trong" <?= $tt=='con_trong'?'selected':'' ?>>Còn trống</option>
      <option value="da_dat" <?= $tt=='da_dat'?'selected':'' ?>>Đã đặt</option>
      <option value="da_hoan_thanh" <?= $tt=='da_hoan_thanh'?'selected':'' ?>>Đã hoàn thành</option>
    </select>

    <button type="submit"><?= $editPhien ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách phiên thuê -->
  <table>
    <tr>
      <th>ID</th>
      <th>Sân bóng</th>
      <th>Ngày</th>
      <th>Giờ bắt đầu</th>
      <th>Giờ kết thúc</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($phienthues as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= htmlspecialchars($p['ten_san']) ?></td>
      <td><?= $p['ngay'] ?></td>
      <td><?= $p['gio_batdau'] ?></td>
      <td><?= $p['gio_ketthuc'] ?></td>
      <td><?= hienThiTrangThai($p['trang_thai']) ?></td>
      <td>
        <a href="admin_phienthue.php?edit=<?= $p['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_phienthue.php?delete=<?= $p['id'] ?>" class="btn" onclick="return confirm('Xóa phiên thuê này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
