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

// Nếu user bấm thanh toán
if (isset($_GET['pay'])) {
    $datsan_id = (int)$_GET['pay'];
    $type = $_GET['type']; // coc hoặc full

    // Tính tiền cần thanh toán
    $phi_dv = getTienDichVu($pdo, $datsan_id);

    $sql = "SELECT ds.id AS datsan_id, ds.tien_coc, p.gio_batdau, p.gio_ketthuc, s.gia_mot_gio
            FROM datsan ds
            JOIN phienthue p ON ds.phienthue_id = p.id
            JOIN sanbong s ON p.san_id = s.id
            WHERE ds.id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$datsan_id]);
    $row = $stmt->fetch();

    $so_gio = (strtotime($row['gio_ketthuc']) - strtotime($row['gio_batdau']))/3600;
    $phi_san = $so_gio * $row['gia_mot_gio'];
    $tong = $phi_san + $phi_dv;

    if ($type == 'coc') {
        $sotien = $row['tien_coc'];
    } else {
        $sotien = $tong;
    }

    // Tạo hoadon
    $stmt = $pdo->prepare("INSERT INTO hoadon (datsan_id, nhanvien_id, so_tien, hinhthuc_thanhtoan, trang_thai) 
                           VALUES (?,?,?,?,'cho_xac_nhan')");
    $stmt->execute([$datsan_id, null, $sotien, 'tien_mat']); // mặc định tiền mặt

    header("Location: user_hoadon.php?msg=paying");
    exit;
}

// Hàm lấy phí dịch vụ
function getTienDichVu($pdo, $datsan_id) {
    $sql = "SELECT SUM(so_luong * don_gia) FROM dichvu_sudung WHERE datsan_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$datsan_id]);
    return (int)$stmt->fetchColumn();
}

// Lấy danh sách hóa đơn từ các lần đặt sân
$sql = "SELECT ds.id AS datsan_id, ds.ngay_dat, ds.tien_coc, ds.tong_tien, ds.trang_thai,
               p.ngay, p.gio_batdau, p.gio_ketthuc,
               s.ten_san, s.gia_mot_gio,
               h.so_tien AS hoadon_tien, h.trang_thai AS hoadon_trangthai
        FROM datsan ds
        JOIN phienthue p ON ds.phienthue_id = p.id
        JOIN sanbong s ON p.san_id = s.id
        LEFT JOIN hoadon h ON h.datsan_id = ds.id
        WHERE ds.khachhang_id = ?
        ORDER BY ds.ngay_dat DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$datsans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>💳 Hóa đơn</title>
  <style>
    :root { --blue:#0b2e59; --blue2:#144d8a; --bg:#f4f6f9; --text:#333; --muted:#666;}
    body { font-family:Arial,sans-serif; margin:0; padding:20px; background:var(--bg); color:var(--text);}
    .top-bar { margin-bottom:15px;}
    .back-btn { display:inline-block; padding:8px 14px; background:var(--blue); color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;}
    .back-btn:hover { background:var(--blue2);}
    h2 { text-align:center; color:var(--blue); margin-bottom:20px;}
    table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 4px 10px rgba(0,0,0,.08);}
    th,td { border:1px solid #ccc; padding:10px; text-align:center; font-size:14px;}
    th { background:var(--blue); color:#fff;}
    tr:nth-child(even){ background:#f9f9f9;}
    .highlight { font-weight:bold; color:var(--blue2);}
    .btn { padding:5px 10px; background:var(--blue); color:#fff; border-radius:4px; text-decoration:none;}
    .btn:hover { background:var(--blue2);}
  </style>
</head>
<body>
  <div class="top-bar">
    <a href="user_home.php" class="back-btn">⬅️ Quay lại Trang chủ</a>
  </div>

  <h2>💳 Hóa đơn của bạn</h2>

  <?php if (!empty($datsans)): ?>
    <table>
      <tr>
        <th>ID Đặt sân</th>
        <th>Sân</th>
        <th>Ngày chơi</th>
        <th>Giờ</th>
        <th>Phí sân</th>
        <th>Phí dịch vụ</th>
        <th>Tiền cọc</th>
        <th>Tổng tiền</th>
        <th>Thanh toán</th>
        <th>Trạng thái</th>
      </tr>
      <?php foreach ($datsans as $row): ?>
        <?php
          $so_gio = (strtotime($row['gio_ketthuc']) - strtotime($row['gio_batdau']))/3600;
          $phi_san = $so_gio * $row['gia_mot_gio'];
          $phi_dv = getTienDichVu($pdo, $row['datsan_id']);
          $tong = $phi_san + $phi_dv;
          $coc = (int)$row['tien_coc'];
          $hoadon_tt = $row['hoadon_trangthai'];
        ?>
        <tr>
          <td><?= $row['datsan_id'] ?></td>
          <td><?= htmlspecialchars($row['ten_san']) ?></td>
          <td><?= $row['ngay'] ?></td>
          <td><?= substr($row['gio_batdau'],0,5) ?> - <?= substr($row['gio_ketthuc'],0,5) ?></td>
          <td><?= number_format($phi_san) ?> đ</td>
          <td><?= number_format($phi_dv) ?> đ</td>
          <td><?= number_format($coc) ?> đ</td>
          <td class="highlight"><?= number_format($tong) ?> đ</td>
          <td>
            <?php if ($hoadon_tt == 'da_thanhtoan'): ?>
              ✅ Đã thanh toán
            <?php elseif ($hoadon_tt == 'cho_xac_nhan'): ?>
              ⏳ Đang chờ xác nhận
            <?php else: ?>
              <?php if ($coc > 0): ?>
                <a class="btn" href="user_hoadon.php?pay=<?= $row['datsan_id'] ?>&type=coc">Thanh toán cọc</a>
                <a class="btn" href="user_hoadon.php?pay=<?= $row['datsan_id'] ?>&type=full">Thanh toán toàn bộ</a>
              <?php else: ?>
                <a class="btn" href="user_hoadon.php?pay=<?= $row['datsan_id'] ?>&type=full">Thanh toán</a>
              <?php endif; ?>
            <?php endif; ?>
          </td>
          <td>
            <?= $hoadon_tt ? ucfirst(str_replace("_"," ",$hoadon_tt)) : "Chưa thanh toán" ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;color:var(--muted);font-style:italic;">Bạn chưa có hóa đơn nào.</p>
  <?php endif; ?>
</body>
</html>
