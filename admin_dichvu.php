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

// Xóa dịch vụ
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM dichvu WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_dichvu.php?msg=deleted");
    exit;
}

// Thêm hoặc sửa dịch vụ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['ten_dichvu'];
    $donvi = $_POST['don_vi'];
    $gia = (int)$_POST['gia'];
    $tonkho = (int)$_POST['ton_kho'];
    $mota = $_POST['mo_ta'];

    if (!empty($_POST['id'])) {
        // cập nhật
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("UPDATE dichvu 
                               SET ten_dichvu=?, don_vi=?, gia=?, ton_kho=?, mo_ta=?, ngay_capnhat=NOW() 
                               WHERE id=?");
        $stmt->execute([$ten, $donvi, $gia, $tonkho, $mota, $id]);
        header("Location: admin_dichvu.php?msg=updated");
        exit;
    } else {
        // thêm mới
        $stmt = $pdo->prepare("INSERT INTO dichvu (ten_dichvu, don_vi, gia, ton_kho, mo_ta, ngay_tao) 
                               VALUES (?,?,?,?,?,NOW())");
        $stmt->execute([$ten, $donvi, $gia, $tonkho, $mota]);
        header("Location: admin_dichvu.php?msg=added");
        exit;
    }
}

// Nếu click sửa → lấy dữ liệu lên form
$editDV = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM dichvu WHERE id=?");
    $stmt->execute([$id]);
    $editDV = $stmt->fetch();
}

// Danh sách dịch vụ
$dichvus = $pdo->query("SELECT * FROM dichvu ORDER BY id DESC")->fetchAll();

// Thông báo
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "🗑️ Đã xóa dịch vụ!";
    if ($_GET['msg'] === 'updated') $msg = "✏️ Cập nhật dịch vụ thành công!";
    if ($_GET['msg'] === 'added')   $msg = "➕ Thêm dịch vụ thành công!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý dịch vụ</title>
  <style>
    body { font-family: Arial; margin:20px; background:#f4f6f9; }
    h2 { color:#0b2e59; }
    .top-bar { margin-bottom:15px; }
    .top-bar a { padding:6px 12px; background:#0b2e59; color:#fff; border-radius:4px; text-decoration:none; font-weight:bold; }
    .top-bar a:hover { background:#144d8a; }
    form { background:#fff; padding:15px; border-radius:6px; margin-bottom:20px; }
    label { display:block; margin:8px 0 4px; font-weight:bold; }
    input, textarea { padding:6px; width:100%; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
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
  <h2>🛒 Quản lý dịch vụ</h2>

  <div class="top-bar">
    <a href="dashboard.php">⬅️ Quay lại Trang chủ</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <!-- Form thêm/sửa -->
  <form method="post">
    <input type="hidden" name="id" value="<?= $editDV['id'] ?? '' ?>">

    <label>Tên dịch vụ:</label>
    <input type="text" name="ten_dichvu" value="<?= $editDV['ten_dichvu'] ?? '' ?>" required>

    <label>Đơn vị:</label>
    <input type="text" name="don_vi" value="<?= $editDV['don_vi'] ?? '' ?>" placeholder="VD: chai, quả, bộ">

    <label>Giá:</label>
    <input type="number" name="gia" value="<?= $editDV['gia'] ?? '' ?>" required>

    <label>Tồn kho:</label>
    <input type="number" name="ton_kho" value="<?= $editDV['ton_kho'] ?? 0 ?>" required>

    <label>Mô tả:</label>
    <textarea name="mo_ta"><?= $editDV['mo_ta'] ?? '' ?></textarea>

    <button type="submit"><?= $editDV ? "Cập nhật" : "Thêm mới" ?></button>
  </form>

  <!-- Danh sách dịch vụ -->
  <table>
    <tr>
      <th>ID</th>
      <th>Tên dịch vụ</th>
      <th>Đơn vị</th>
      <th>Giá</th>
      <th>Tồn kho</th>
      <th>Mô tả</th>
      <th>Ngày tạo</th>
      <th>Ngày cập nhật</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($dichvus as $dv): ?>
    <tr>
      <td><?= $dv['id'] ?></td>
      <td><?= htmlspecialchars($dv['ten_dichvu']) ?></td>
      <td><?= htmlspecialchars($dv['don_vi']) ?></td>
      <td><?= number_format($dv['gia']) ?> đ</td>
      <td><?= $dv['ton_kho'] ?></td>
      <td><?= htmlspecialchars($dv['mo_ta']) ?></td>
      <td><?= $dv['ngay_tao'] ?></td>
      <td><?= $dv['ngay_capnhat'] ?></td>
      <td>
        <a href="admin_dichvu.php?edit=<?= $dv['id'] ?>" class="btn">✏️ Sửa</a>
        <a href="admin_dichvu.php?delete=<?= $dv['id'] ?>" class="btn" onclick="return confirm('Xóa dịch vụ này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
