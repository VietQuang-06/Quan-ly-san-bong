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

$san_id = isset($_GET['san_id']) ? (int)$_GET['san_id'] : 0;
$msg = "";

// Nếu chưa có sân → lấy danh sách sân còn trống
if ($san_id == 0) {
    $sanbongs = $pdo->query("SELECT * FROM sanbong WHERE tinhtrang='con_trong'")->fetchAll();
}

// Nếu có sân → lấy thông tin sân
$san = null;
$lichthue = [];
if ($san_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM sanbong WHERE id=?");
    $stmt->execute([$san_id]);
    $san = $stmt->fetch();

    // Lấy lịch thuê của sân này (chỉ lấy từ hôm nay trở đi, đã được đặt)
    $stmt = $pdo->prepare("SELECT * FROM phienthue 
                           WHERE san_id=? AND ngay >= CURDATE() AND trang_thai='da_dat'
                           ORDER BY ngay, gio_batdau");
    $stmt->execute([$san_id]);
    $lichthue = $stmt->fetchAll();
}

// Xử lý khi người dùng đặt sân
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $san_id   = (int)$_POST['san_id'];
    $ngay     = $_POST['ngay'];
    $gio_bd   = $_POST['gio_batdau'];
    $gio_kt   = $_POST['gio_ketthuc'];
    $tien_coc = (int)$_POST['tien_coc'];

    // Lấy giá sân
    $stmt = $pdo->prepare("SELECT gia_mot_gio FROM sanbong WHERE id=?");
    $stmt->execute([$san_id]);
    $gia = (int)$stmt->fetchColumn();

    // Tính số giờ & phí sân
    $so_gio = (strtotime($gio_kt) - strtotime($gio_bd)) / 3600;
    $phi_san = $so_gio * $gia;
    $tong_tien = $phi_san; // dịch vụ sẽ cộng thêm sau

    // kiểm tra trùng lịch
    $sql = "SELECT COUNT(*) FROM phienthue 
            WHERE san_id=? AND ngay=? AND trang_thai='da_dat'
              AND ((gio_batdau < ? AND gio_ketthuc > ?) 
                OR (gio_batdau < ? AND gio_ketthuc > ?) 
                OR (gio_batdau >= ? AND gio_ketthuc <= ?))";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$san_id, $ngay, $gio_kt, $gio_bd, $gio_bd, $gio_kt, $gio_bd, $gio_kt]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $msg = "❌ Khung giờ này đã có người đặt. Vui lòng chọn khung giờ khác.";
    } else {
        // Tạo phiên thuê
        $stmt = $pdo->prepare("INSERT INTO phienthue (san_id, ngay, gio_batdau, gio_ketthuc, trang_thai) 
                               VALUES (?,?,?,?, 'da_dat')");
        $stmt->execute([$san_id, $ngay, $gio_bd, $gio_kt]);
        $phienthue_id = $pdo->lastInsertId();

        // Tạo đặt sân
        $stmt = $pdo->prepare("INSERT INTO datsan (khachhang_id, phienthue_id, ngay_dat, tien_coc, tong_tien, trang_thai) 
                               VALUES (?,?,NOW(),?,?,'cho_xac_nhan')");
        $stmt->execute([$user_id, $phienthue_id, $tien_coc, $tong_tien]);

        $msg = "✅ Đặt sân thành công! Tiền cọc: " . number_format($tien_coc) . " đ, Tổng tiền: " . number_format($tong_tien) . " đ.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>⚽ Đặt sân</title>
  <style>
    :root { --blue:#0b2e59; --blue2:#144d8a; --bg:#f4f6f9; --text:#333; --muted:#666;
            --green:#2e7d32; --red:#c62828; }
    body { font-family: Arial, sans-serif; margin:0; padding:20px; background:var(--bg); color:var(--text);}
    .top-bar { margin-bottom:15px; }
    .back-btn { display:inline-block; padding:8px 14px; background:var(--blue); color:#fff;
                text-decoration:none; border-radius:6px; font-weight:bold; }
    .back-btn:hover { background:var(--blue2); }
    h2 { color:var(--blue); text-align:center; margin-bottom:20px; }
    .form-container { max-width:500px; margin:auto; background:#fff; padding:25px;
                      border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.1); }
    label { display:block; margin:12px 0 6px; font-weight:bold; color:var(--muted); }
    select, input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
    button { margin-top:20px; width:100%; padding:12px; background:var(--blue); color:#fff;
             font-size:16px; font-weight:bold; border:none; border-radius:6px; cursor:pointer; }
    button:hover { background:var(--blue2); }
    .msg { padding:12px; border-radius:6px; margin-bottom:15px; text-align:center; }
    .msg.success { background:#e8f5e9; color:var(--green); }
    .msg.error { background:#fdecea; color:var(--red); }
    table { border-collapse:collapse; width:100%; margin-top:15px; background:#fff; }
    th,td { border:1px solid #ccc; padding:8px; text-align:center; }
    th { background:var(--blue); color:#fff; }
  </style>
  <script>
    function tinhTienCoc() {
      let gioBD = document.querySelector("[name='gio_batdau']").value;
      let gioKT = document.querySelector("[name='gio_ketthuc']").value;
      let gia = <?= $san ? (int)$san['gia_mot_gio'] : 0 ?>;

      if (gioBD && gioKT && gia > 0) {
        let start = new Date("1970-01-01T" + gioBD + ":00");
        let end   = new Date("1970-01-01T" + gioKT + ":00");
        let diff  = (end - start) / (1000*60*60); // số giờ
        if (diff > 0) {
          let tong = diff * gia;
          let coc = Math.round(tong * 0.3); // 30%
          document.querySelector("[name='tien_coc']").value = coc;
          document.getElementById("tongTien").innerText = "💰 Tổng tiền sân dự kiến: " + tong.toLocaleString() + " đ";
        }
      }
    }
  </script>
</head>
<body>
  <div class="top-bar">
    <a href="user_home.php" class="back-btn">⬅️ Quay lại Trang chủ</a>
  </div>

  <h2>⚽ Đặt sân</h2>

  <div class="form-container">
    <?php if ($msg): ?>
      <div class="msg <?= strpos($msg,'❌')!==false ? 'error' : 'success' ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
      <?php if ($san_id == 0): ?>
        <label>Chọn sân:</label>
        <select name="san_id" required>
          <option value="">-- Chọn sân --</option>
          <?php foreach ($sanbongs as $s): ?>
            <option value="<?= $s['id'] ?>">
              <?= htmlspecialchars($s['ten_san']) ?> - <?= number_format($s['gia_mot_gio']) ?> đ/giờ
            </option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <label>Sân đã chọn:</label>
        <input type="text" value="<?= htmlspecialchars($san['ten_san']) ?> (<?= number_format($san['gia_mot_gio']) ?> đ/giờ)" readonly>
        <input type="hidden" name="san_id" value="<?= $san['id'] ?>">
      <?php endif; ?>

      <label>Ngày:</label>
      <input type="date" name="ngay" required>

      <label>Giờ bắt đầu:</label>
      <input type="time" name="gio_batdau" required onchange="tinhTienCoc()">

      <label>Giờ kết thúc:</label>
      <input type="time" name="gio_ketthuc" required onchange="tinhTienCoc()">

      <label>Tiền cọc (VNĐ):</label>
      <input type="number" name="tien_coc" min="0" required>

      <p id="tongTien" style="margin-top:10px;font-weight:bold;color:#0b2e59;"></p>

      <button type="submit">✅ Xác nhận đặt sân & Đặt cọc</button>
    </form>
  </div>

  <?php if ($san_id > 0): ?>
    <h3 style="margin-top:30px;color:#0b2e59;">📅 Lịch thuê đã có của sân <?= htmlspecialchars($san['ten_san']) ?></h3>
    <?php if (!empty($lichthue)): ?>
      <table>
        <tr>
          <th>Ngày</th>
          <th>Giờ bắt đầu</th>
          <th>Giờ kết thúc</th>
          <th>Trạng thái</th>
        </tr>
        <?php foreach ($lichthue as $lt): ?>
          <tr>
            <td><?= htmlspecialchars($lt['ngay']) ?></td>
            <td><?= htmlspecialchars($lt['gio_batdau']) ?></td>
            <td><?= htmlspecialchars($lt['gio_ketthuc']) ?></td>
            <td><?= htmlspecialchars($lt['trang_thai']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p style="color:#666;">Hiện chưa có ai đặt sân này.</p>
    <?php endif; ?>
  <?php endif; ?>
</body>
</html>
