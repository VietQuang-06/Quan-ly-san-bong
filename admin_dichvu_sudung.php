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

// Xóa dịch vụ sử dụng
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM dichvu_sudung WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_dichvu_sudung.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa dịch vụ sử dụng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datsan_id = (int)$_POST['datsan_id'];
    $dichvu_id = (int)$_POST['dichvu_id'];
    $so_luong  = (int)$_POST['so_luong'];
    $don_gia   = (int)$_POST['don_gia'];

    if (!empty($_POST['id'])) {
        // cập nhật
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE dichvu_sudung 
                               SET datsan_id=?, dichvu_id=?, so_luong=?, don_gia=? 
                               WHERE id=?");
        $stmt->execute([$datsan_id, $dichvu_id, $so_luong, $don_gia, $id]);
        header("Location: admin_dichvu_sudung.php?msg=updated");
        exit;
    } else {
        // thêm mới
        $stmt = $pdo->prepare("INSERT INTO dichvu_sudung (datsan_id, dichvu_id, so_luong, don_gia) 
                               VALUES (?,?,?,?)");
        $stmt->execute([$datsan_id, $dichvu_id, $so_luong, $don_gia]);
        header("Location: admin_dichvu_sudung.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editDVSD = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM dichvu_sudung WHERE id=?");
    $stmt->execute([$id]);
    $editDVSD = $stmt->fetch();
}

// Danh sách dịch vụ + đặt sân để chọn
$datsans = $pdo->query("SELECT id FROM datsan ORDER BY id DESC")->fetchAll();
$dichvus = $pdo->query("SELECT id, ten_dichvu FROM dichvu ORDER BY id DESC")->fetchAll();

// Danh sách dịch vụ sử dụng
$sql = "SELECT dvs.id, dvs.datsan_id, dv.ten_dichvu, dvs.so_luong, dvs.don_gia, dvs.thanh_tien
        FROM dichvu_sudung dvs
        JOIN dichvu dv ON dv.id = dvs.dichvu_id
        ORDER BY dvs.id DESC";
$dvs = $pdo->query($sql)->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa dịch vụ sử dụng!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật dịch vụ sử dụng thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm dịch vụ sử dụng thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý dịch vụ sử dụng</title>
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
  <h2>🛒 Quản lý dịch vụ sử dụng</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editDVSD['id'] ?? '' ?>">

    <label>Mã đặt sân:</label>
    <select name="datsan_id" required>
      <option value="">-- Chọn --</option>
      <?php foreach ($datsans as $ds): ?>
        <option value="<?= $ds['id'] ?>" <?= (isset($editDVSD['datsan_id']) && $editDVSD['datsan_id']==$ds['id']) ? 'selected' : '' ?>>
          <?= $ds['id'] ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Dịch vụ:</label>
    <select name="dichvu_id" required>
      <option value="">-- Chọn --</option>
      <?php foreach ($dichvus as $dv): ?>
        <option value="<?= $dv['id'] ?>" <?= (isset($editDVSD['dichvu_id']) && $editDVSD['dichvu_id']==$dv['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($dv['ten_dichvu']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Số lượng:</label>
    <input type="number" name="so_luong" value="<?= $editDVSD['so_luong'] ?? 1 ?>" required>

    <label>Đơn giá:</label>
    <input type="number" name="don_gia" value="<?= $editDVSD['don_gia'] ?? 0 ?>" required>

    <button type="submit"><?= $editDVSD ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách dịch vụ sử dụng -->
  <table>
    <tr>
      <th>ID</th>
      <th>Mã đặt sân</th>
      <th>Tên dịch vụ</th>
      <th>Số lượng</th>
      <th>Đơn giá</th>
      <th>Thành tiền</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($dvs as $row): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['datsan_id'] ?></td>
      <td><?= htmlspecialchars($row['ten_dichvu']) ?></td>
      <td><?= $row['so_luong'] ?></td>
      <td><?= number_format($row['don_gia']) ?> đ</td>
      <td><?= number_format($row['thanh_tien']) ?> đ</td>
      <td>
        <a href="admin_dichvu_sudung.php?edit=<?= $row['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_dichvu_sudung.php?delete=<?= $row['id'] ?>" class="btn" onclick="return confirm('Xóa dịch vụ sử dụng này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
