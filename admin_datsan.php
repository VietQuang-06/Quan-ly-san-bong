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
        case 'da_dat': return 'Đã đặt';
        case 'da_huy': return 'Đã hủy';
        case 'da_thanh_toan': return 'Đã thanh toán';
        default: return $tt;
    }
}

// Lấy danh sách khách hàng
$khachhangs = $pdo->query("SELECT id, hoten FROM nguoidung WHERE vaitro='khachhang' ORDER BY hoten")->fetchAll();

// Lấy danh sách phiên thuê
$phienthues = $pdo->query("
    SELECT p.id, s.ten_san, p.ngay, p.gio_batdau, p.gio_ketthuc
    FROM phienthue p
    JOIN sanbong s ON p.san_id = s.id
    ORDER BY p.ngay DESC, p.gio_batdau
")->fetchAll();

// Xóa đặt sân
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM datsan WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_datsan.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa đặt sân
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $khachhang_id = (int)$_POST['khachhang_id'];
    $phienthue_id = (int)$_POST['phienthue_id'];
    $tien_coc = (int)$_POST['tien_coc'];
    $tong_tien = (int)$_POST['tong_tien'];
    $trang_thai = $_POST['trang_thai'];

    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE datsan SET khachhang_id=?, phienthue_id=?, tien_coc=?, tong_tien=?, ghi_chu=?, trang_thai=? WHERE id=?");
        $stmt->execute([$khachhang_id, $phienthue_id, $tien_coc, $tong_tien, $ghi_chu, $trang_thai, $id]);
        header("Location: admin_datsan.php?msg=updated");
        exit;
    } else {
        $stmt = $pdo->prepare("INSERT INTO datsan (khachhang_id, phienthue_id, tien_coc, tong_tien, ghi_chu, trang_thai) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$khachhang_id, $phienthue_id, $tien_coc, $tong_tien, $ghi_chu, $trang_thai]);
        header("Location: admin_datsan.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editDat = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM datsan WHERE id=?");
    $stmt->execute([$id]);
    $editDat = $stmt->fetch();
}

// Danh sách đặt sân (join khách hàng + phiên thuê + sân bóng)
$datsans = $pdo->query("
    SELECT d.*, n.hoten, s.ten_san, p.ngay, p.gio_batdau, p.gio_ketthuc
    FROM datsan d
    JOIN nguoidung n ON d.khachhang_id = n.id
    JOIN phienthue p ON d.phienthue_id = p.id
    JOIN sanbong s ON p.san_id = s.id
    ORDER BY d.ngay_dat DESC
")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa đặt sân!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật đặt sân thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm đặt sân thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý đặt sân</title>
  <style>
    body { font-family: Arial; margin:20px; background:#f4f6f9; }
    h2 { color:#0b2e59; }
    .top-bar { margin-bottom:15px; }
    .top-bar a { padding:6px 12px; background:#0b2e59; color:#fff; border-radius:4px; text-decoration:none; font-weight:bold; }
    .top-bar a:hover { background:#144d8a; }
    form { background:#fff; padding:15px; border-radius:6px; margin-bottom:20px; }
    label { display:block; margin:8px 0 4px; font-weight:bold; }
    input, select, textarea { padding:6px; width:100%; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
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
  <h2>📅 Quản lý đặt sân</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editDat['id'] ?? '' ?>">

    <label>Khách hàng:</label>
    <select name="khachhang_id" required>
      <option value="">-- Chọn khách hàng --</option>
      <?php foreach ($khachhangs as $k): ?>
        <option value="<?= $k['id'] ?>" <?= ($editDat['khachhang_id'] ?? '')==$k['id']?'selected':'' ?>>
          <?= htmlspecialchars($k['hoten']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Phiên thuê:</label>
    <select name="phienthue_id" required>
      <option value="">-- Chọn phiên thuê --</option>
      <?php foreach ($phienthues as $p): ?>
        <option value="<?= $p['id'] ?>" <?= ($editDat['phienthue_id'] ?? '')==$p['id']?'selected':'' ?>>
          <?= htmlspecialchars($p['ten_san'])." - ".$p['ngay']." ".$p['gio_batdau']."-".$p['gio_ketthuc'] ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Tiền cọc:</label>
    <input type="number" name="tien_coc" value="<?= $editDat['tien_coc'] ?? 0 ?>" required>

    <label>Tổng tiền:</label>
    <input type="number" name="tong_tien" value="<?= $editDat['tong_tien'] ?? 0 ?>" required>

    <label>Ghi chú:</label>
    <textarea name="ghi_chu"><?= $editDat['ghi_chu'] ?? '' ?></textarea>

    <label>Trạng thái:</label>
    <?php $tt = $editDat['trang_thai'] ?? ''; ?>
    <select name="trang_thai" required>
      <option value="da_dat" <?= $tt=='da_dat'?'selected':'' ?>>Đã đặt</option>
      <option value="da_huy" <?= $tt=='da_huy'?'selected':'' ?>>Đã hủy</option>
      <option value="da_thanh_toan" <?= $tt=='da_thanh_toan'?'selected':'' ?>>Đã thanh toán</option>
    </select>

    <button type="submit"><?= $editDat ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách đặt sân -->
  <table>
    <tr>
      <th>ID</th>
      <th>Khách hàng</th>
      <th>Sân</th>
      <th>Ngày thuê</th>
      <th>Giờ</th>
      <th>Tiền cọc</th>
      <th>Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($datsans as $d): ?>
    <tr>
      <td><?= $d['id'] ?></td>
      <td><?= htmlspecialchars($d['hoten']) ?></td>
      <td><?= htmlspecialchars($d['ten_san']) ?></td>
      <td><?= $d['ngay'] ?></td>
      <td><?= $d['gio_batdau']."-".$d['gio_ketthuc'] ?></td>
      <td><?= number_format($d['tien_coc']) ?> đ</td>
      <td><?= number_format($d['tong_tien']) ?> đ</td>
      <td><?= hienThiTrangThai($d['trang_thai']) ?></td>
      <td>
        <a href="admin_datsan.php?edit=<?= $d['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_datsan.php?delete=<?= $d['id'] ?>" class="btn" onclick="return confirm('Xóa đặt sân này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
