<?php
session_start();
require_once "config.php";

// Chỉ admin
if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();
$msg = "";

// Xóa hóa đơn
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM hoadon WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_hoadon.php?msg=deleted");
    exit;
}

// Cập nhật trạng thái đã thanh toán
if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    $stmt = $pdo->prepare("UPDATE hoadon SET trang_thai='da_thanhtoan' WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_hoadon.php?msg=confirmed");
    exit;
}

// Thêm hoặc sửa hóa đơn
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datsan_id = $_POST['datsan_id'];
    $nhanvien_id = $_POST['nhanvien_id'];
    $so_tien = $_POST['so_tien']; // tiền sân
    $hinhthuc = $_POST['hinhthuc_thanhtoan'];
    $trang_thai = $_POST['trang_thai'];

    if (!empty($_POST['id'])) {
        // cập nhật
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE hoadon 
                               SET datsan_id=?, nhanvien_id=?, so_tien=?, hinhthuc_thanhtoan=?, trang_thai=? 
                               WHERE id=?");
        $stmt->execute([$datsan_id, $nhanvien_id, $so_tien, $hinhthuc, $trang_thai, $id]);
        header("Location: admin_hoadon.php?msg=updated");
        exit;
    } else {
        // thêm mới
        $stmt = $pdo->prepare("INSERT INTO hoadon (datsan_id, nhanvien_id, so_tien, hinhthuc_thanhtoan, trang_thai) 
                               VALUES (?,?,?,?,?)");
        $stmt->execute([$datsan_id, $nhanvien_id, $so_tien, $hinhthuc, $trang_thai]);
        header("Location: admin_hoadon.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editHD = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM hoadon WHERE id=?");
    $stmt->execute([$id]);
    $editHD = $stmt->fetch();
}

// Danh sách hóa đơn
$hoadons = $pdo->query("SELECT * FROM hoadon ORDER BY id DESC")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa hóa đơn!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật hóa đơn thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm hóa đơn thành công!";
    if ($_GET['msg'] === 'confirmed') $msg = "✅ Đã xác nhận thanh toán!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý hóa đơn</title>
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
  <h2>💵 Quản lý hóa đơn</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editHD['id'] ?? '' ?>">

    <label>ID Đặt sân:</label>
    <input type="number" name="datsan_id" value="<?= $editHD['datsan_id'] ?? '' ?>" required>

    <label>ID Nhân viên:</label>
    <input type="number" name="nhanvien_id" value="<?= $editHD['nhanvien_id'] ?? '' ?>">

    <label>Tiền sân:</label>
    <input type="number" name="so_tien" value="<?= $editHD['so_tien'] ?? '' ?>" required>

    <label>Hình thức thanh toán:</label>
    <select name="hinhthuc_thanhtoan">
      <option value="tien_mat" <?= ($editHD['hinhthuc_thanhtoan'] ?? '')=='tien_mat'?'selected':'' ?>>Tiền mặt</option>
      <option value="chuyen_khoan" <?= ($editHD['hinhthuc_thanhtoan'] ?? '')=='chuyen_khoan'?'selected':'' ?>>Chuyển khoản</option>
      <option value="qr" <?= ($editHD['hinhthuc_thanhtoan'] ?? '')=='qr'?'selected':'' ?>>QR</option>
    </select>

    <label>Trạng thái:</label>
    <select name="trang_thai">
      <option value="chua_thanh_toan" <?= ($editHD['trang_thai'] ?? '')=='chua_thanh_toan'?'selected':'' ?>>Chưa thanh toán</option>
      <option value="da_coc" <?= ($editHD['trang_thai'] ?? '')=='da_coc'?'selected':'' ?>>Đã đặt cọc</option>
      <option value="da_thanhtoan" <?= ($editHD['trang_thai'] ?? '')=='da_thanhtoan'?'selected':'' ?>>Đã thanh toán</option>
    </select>

    <button type="submit"><?= $editHD ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách hóa đơn -->
  <table>
    <tr>
      <th>ID</th>
      <th>Đặt sân</th>
      <th>Nhân viên</th>
      <th>Thời gian</th>
      <th>Tiền sân</th>
      <th>Tiền dịch vụ</th>
      <th>Tổng thanh toán</th>
      <th>Hình thức</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($hoadons as $hd): ?>
    <?php
      // Tính tiền dịch vụ theo datsan_id
      $stmt = $pdo->prepare("SELECT COALESCE(SUM(thanh_tien),0) FROM dichvu_sudung WHERE datsan_id=?");
      $stmt->execute([$hd['datsan_id']]);
      $tien_dichvu = $stmt->fetchColumn();
      $tong = $hd['so_tien'] + $tien_dichvu;
    ?>
    <tr>
      <td><?= $hd['id'] ?></td>
      <td><?= $hd['datsan_id'] ?></td>
      <td><?= $hd['nhanvien_id'] ?></td>
      <td><?= $hd['thoigian_thanhtoan'] ?></td>
      <td><?= number_format($hd['so_tien']) ?> đ</td>
      <td><?= number_format($tien_dichvu) ?> đ</td>
      <td><b><?= number_format($tong) ?> đ</b></td>
      <td><?= $hd['hinhthuc_thanhtoan'] ?></td>
      <td><?= $hd['trang_thai'] ?></td>
      <td>
        <a href="admin_hoadon.php?edit=<?= $hd['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_hoadon.php?delete=<?= $hd['id'] ?>" class="btn" onclick="return confirm('Xóa hóa đơn này?')">🗑️ Xóa</a>
        <?php if ($hd['trang_thai'] != 'da_thanhtoan'): ?>
          <a href="admin_hoadon.php?confirm=<?= $hd['id'] ?>" class="btn">✅ Xác nhận thanh toán</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
