<?php
session_start();
require_once "config.php";

// Chỉ khách hàng được phép truy cập
if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'khachhang') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();
$user_id = $_SESSION['user']['id'];

// Lấy danh sách lịch sử đặt sân của người dùng
$sql = "SELECT d.id, d.ngay_dat, d.tien_coc, d.tong_tien, d.trang_thai,
               p.ngay, p.gio_batdau, p.gio_ketthuc,
               s.ten_san, s.loai_san
        FROM datsan d
        JOIN phienthue p ON d.phienthue_id = p.id
        JOIN sanbong s ON p.san_id = s.id
        WHERE d.khachhang_id = ?
        ORDER BY d.ngay_dat DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$lichsu = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Lịch sử đặt sân</title>
  <style>
    :root {
      --blue:#0b2e59;
      --blue2:#144d8a;
      --bg:#f4f6f9;
      --text:#333;
      --muted:#666;
    }
    body { margin:0; font-family:Arial,sans-serif; background:var(--bg); color:var(--text);}
    .container { padding:20px; }
    h2 { text-align:center; color:var(--blue); margin-bottom:20px; }

    table {
      width:100%;
      border-collapse:collapse;
      background:#fff;
      box-shadow:0 4px 10px rgba(0,0,0,0.08);
    }
    th, td {
      padding:12px;
      border:1px solid #ccc;
      text-align:center;
      font-size:14px;
    }
    th {
      background:var(--blue);
      color:#fff;
    }
    tr:nth-child(even) { background:#f9f9f9; }
    .status {
      font-weight:bold;
      padding:4px 8px;
      border-radius:6px;
    }
    .cho_xac_nhan { background:#fff3cd; color:#856404; }
    .da_duyet { background:#d4edda; color:#155724; }
    .huy { background:#f8d7da; color:#721c24; }
    .back-btn {
      display:inline-block;
      margin-bottom:15px;
      padding:8px 14px;
      background:var(--blue);
      color:#fff;
      text-decoration:none;
      border-radius:6px;
      font-weight:bold;
    }
    .back-btn:hover { background:var(--blue2); }
  </style>
</head>
<body>
  <div class="container">
    <a href="user_home.php" class="back-btn">⬅️ Quay lại Trang chủ</a>
    <h2>📜 Lịch sử đặt sân</h2>

    <?php if (!empty($lichsu)): ?>
    <table>
      <tr>
        <th>ID</th>
        <th>Sân</th>
        <th>Loại sân</th>
        <th>Ngày chơi</th>
        <th>Giờ</th>
        <th>Ngày đặt</th>
        <th>Tiền cọc</th>
        <th>Tổng tiền</th>
        <th>Trạng thái</th>
      </tr>
      <?php foreach ($lichsu as $row): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['ten_san']) ?></td>
        <td><?= htmlspecialchars($row['loai_san']) ?></td>
        <td><?= $row['ngay'] ?></td>
        <td><?= substr($row['gio_batdau'],0,5) ?> - <?= substr($row['gio_ketthuc'],0,5) ?></td>
        <td><?= $row['ngay_dat'] ?></td>
        <td><?= number_format((int)$row['tien_coc']) ?> đ</td>
        <td><?= number_format((int)$row['tong_tien']) ?> đ</td>
        <td>
          <span class="status <?= $row['trang_thai'] ?>">
            <?= ucfirst(str_replace("_"," ",$row['trang_thai'])) ?>
          </span>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php else: ?>
      <p style="text-align:center;color:var(--muted);font-style:italic;">Bạn chưa có lịch sử đặt sân nào.</p>
    <?php endif; ?>
  </div>
</body>
</html>
