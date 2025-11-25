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

// Lấy danh sách dịch vụ
$dichvus = $pdo->query("SELECT * FROM dichvu ORDER BY ten_dichvu ASC")->fetchAll();

// Nếu submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dichvu_id = (int)$_POST['dichvu_id'];
    $so_luong  = (int)$_POST['so_luong'];
    $datsan_id = (int)$_POST['datsan_id'];

    // Lấy đơn giá dịch vụ
    $stmt = $pdo->prepare("SELECT gia FROM dichvu WHERE id=?");
    $stmt->execute([$dichvu_id]);
    $gia = (int)$stmt->fetchColumn();

    if ($gia > 0 && $so_luong > 0) {
        $thanhtien = $gia * $so_luong;

        $stmt = $pdo->prepare("INSERT INTO dichvu_sudung (datsan_id, dichvu_id, so_luong, don_gia) 
                               VALUES (?,?,?,?)");
        $stmt->execute([$datsan_id, $dichvu_id, $so_luong, $gia]);

        $msg = "✅ Đã thêm dịch vụ thành công!";
    } else {
        $msg = "❌ Vui lòng chọn dịch vụ và số lượng hợp lệ.";
    }
}

// Lấy danh sách dịch vụ khách đã chọn
$sql = "SELECT ds.id, d.ten_dichvu, ds.so_luong, ds.don_gia, (ds.so_luong*ds.don_gia) AS thanh_tien
        FROM dichvu_sudung ds
        JOIN dichvu d ON ds.dichvu_id = d.id
        JOIN datsan dat ON ds.datsan_id = dat.id
        WHERE dat.khachhang_id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$dichvu_da_chon = $stmt->fetchAll();

// Lấy danh sách đặt sân của user để gắn dịch vụ
$datsans = $pdo->prepare("SELECT ds.id, s.ten_san, p.ngay, p.gio_batdau, p.gio_ketthuc
                          FROM datsan ds
                          JOIN phienthue p ON ds.phienthue_id = p.id
                          JOIN sanbong s ON p.san_id = s.id
                          WHERE ds.khachhang_id=?
                          ORDER BY ds.id DESC");
$datsans->execute([$user_id]);
$datsans = $datsans->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>🛒 Dịch vụ</title>
  <style>
    :root { --blue:#0b2e59; --blue2:#144d8a; --bg:#f4f6f9; --text:#333; --muted:#666; }
    body { font-family:Arial,sans-serif; margin:0; padding:20px; background:var(--bg); color:var(--text);}
    .top-bar { margin-bottom:15px; }
    .back-btn {
      display:inline-block; padding:8px 14px; background:var(--blue);
      color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;
    }
    .back-btn:hover { background:var(--blue2); }
    h2 { text-align:center; color:var(--blue); margin-bottom:20px; }
    .form-container {
      max-width:600px; margin:auto; background:#fff; padding:20px;
      border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.1);
      margin-bottom:25px;
    }
    label { display:block; margin:10px 0 5px; font-weight:bold; color:var(--muted);}
    select,input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; margin-bottom:10px;}
    button {
      width:100%; padding:12px; background:var(--blue); color:#fff;
      border:none; border-radius:6px; font-size:15px; font-weight:bold;
    }
    button:hover { background:var(--blue2);}
    .msg { padding:12px; border-radius:6px; margin-bottom:15px; text-align:center;}
    .msg.success { background:#e8f5e9; color:#2e7d32;}
    .msg.error { background:#fdecea; color:#c62828;}
    table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 4px 10px rgba(0,0,0,.08);}
    th,td { border:1px solid #ccc; padding:10px; text-align:center; font-size:14px;}
    th { background:var(--blue); color:#fff;}
    tr:nth-child(even){ background:#f9f9f9;}
  </style>
</head>
<body>
  <div class="top-bar">
    <a href="user_home.php" class="back-btn">⬅️ Quay lại Trang chủ</a>
  </div>

  <h2>🛒 Chọn dịch vụ</h2>

  <div class="form-container">
    <?php if ($msg): ?>
      <div class="msg <?= strpos($msg,'❌')!==false ? 'error':'success' ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
      <label>Chọn dịch vụ:</label>
      <select name="dichvu_id" required>
        <option value="">-- Chọn dịch vụ --</option>
        <?php foreach($dichvus as $dv): ?>
          <option value="<?= $dv['id'] ?>">
            <?= htmlspecialchars($dv['ten_dichvu']) ?> (<?= number_format($dv['gia']) ?> đ/<?= $dv['don_vi'] ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <label>Số lượng:</label>
      <input type="number" name="so_luong" min="1" required>

      <label>Gắn vào đặt sân:</label>
      <select name="datsan_id" required>
        <option value="">-- Chọn đặt sân --</option>
        <?php foreach($datsans as $ds): ?>
          <option value="<?= $ds['id'] ?>">
            Đặt sân #<?= $ds['id'] ?> - <?= htmlspecialchars($ds['ten_san']) ?> (<?= $ds['ngay'] ?> <?= substr($ds['gio_batdau'],0,5) ?>-<?= substr($ds['gio_ketthuc'],0,5) ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit">➕ Thêm dịch vụ</button>
    </form>
  </div>

  <h2>📋 Dịch vụ đã chọn</h2>
  <?php if (!empty($dichvu_da_chon)): ?>
    <table>
      <tr>
        <th>ID</th>
        <th>Tên dịch vụ</th>
        <th>Số lượng</th>
        <th>Đơn giá</th>
        <th>Thành tiền</th>
      </tr>
      <?php foreach($dichvu_da_chon as $row): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['ten_dichvu']) ?></td>
          <td><?= $row['so_luong'] ?></td>
          <td><?= number_format($row['don_gia']) ?> đ</td>
          <td><?= number_format($row['thanh_tien']) ?> đ</td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;color:var(--muted);font-style:italic;">Bạn chưa chọn dịch vụ nào.</p>
  <?php endif; ?>
</body>
</html>
