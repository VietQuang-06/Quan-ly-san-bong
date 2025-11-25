<?php
session_start();
require_once "config.php";

// Chỉ cho khách hàng truy cập
if (!isset($_SESSION['user']) || $_SESSION['user']['vaitro'] !== 'khachhang') {
    header("Location: login.php");
    exit;
}

$pdo = Database::pdo();

// Lấy danh sách sân bóng còn trống
$sanbongs = $pdo->query("SELECT * FROM sanbong WHERE tinhtrang='con_trong'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Trang người dùng - Hệ thống quản lý sân bóng</title>

  <style>
    :root {
      --blue:#0b2e59;
      --blue2:#144d8a;
      --bg:#f4f6f9;
      --text:#333;
      --muted:#555;
      --gold:#ffd700;
    }
    *{box-sizing:border-box;}
    body {
      margin:0;
      font-family:Arial,Helvetica,sans-serif;
      background:var(--bg);
      color:var(--text);
    }

    .user-container {
      display:flex;
      min-height:100vh;
    }

    /* Sidebar */
    .sidebar {
      width:240px;
      background:var(--blue);
      color:#fff;
      padding:20px;
    }
    .sidebar h2 {
      margin:0 0 20px;
      font-size:20px;
      color:var(--gold);
      text-align:center;
    }
    .sidebar ul {
      list-style:none;
      padding:0;
      margin:0;
    }
    .sidebar li { margin-bottom:14px; }
    .sidebar a {
      color:#fff;
      text-decoration:none;
      font-weight:600;
      display:block;
      padding:8px 12px;
      border-radius:6px;
      transition:background .25s ease;
    }
    .sidebar a:hover {
      background:var(--blue2);
    }

    /* Main content */
    .main-content {
      flex:1;
      padding:25px;
    }
    .main-content h1 { font-size:24px; margin:0 0 6px; }
    .main-content p { margin:0 0 18px; color:var(--muted); }
    .main-content h2 { margin:18px 0 12px; font-size:20px; }

    /* Stats */
    .stats {
      display:flex;
      gap:20px;
      margin:20px 0;
      flex-wrap:wrap;
    }
    .stat-box {
      flex:1;
      min-width:200px;
      background:#fff;
      border-radius:10px;
      padding:20px;
      text-align:center;
      box-shadow:0 4px 10px rgba(0,0,0,0.08);
    }
    .stat-box h3 { margin:0; font-size:22px; color:var(--blue); }
    .stat-box p { margin:8px 0 0; color:var(--muted); }

    /* Cards */
    .card-container { display:flex; flex-wrap:wrap; gap:20px; }
    .card {
      background:#fff;
      border-radius:12px;
      padding:18px;
      width:260px;
      box-shadow:0 4px 12px rgba(0,0,0,.1);
      transition:transform .25s ease, box-shadow .25s ease;
    }
    .card:hover {
      transform:translateY(-6px);
      box-shadow:0 10px 22px rgba(0,0,0,.15);
    }
    .card h3 { margin:0 0 10px; color:var(--blue); font-size:18px; }
    .card p { margin:6px 0; color:var(--muted); font-size:14px; }
    .btn {
      display:inline-block;
      margin-top:10px;
      padding:9px 14px;
      border-radius:6px;
      background:var(--blue);
      color:#fff;
      text-decoration:none;
      font-weight:600;
      transition:background .25s ease;
    }
    .btn:hover { background:var(--blue2); }
    .empty { color:#888; font-style:italic; }

    /* Responsive */
    @media (max-width: 768px) {
      .user-container { flex-direction:column; }
      .sidebar { width:100%; }
      .stats { flex-direction:column; }
      .card { width:100%; }
    }
  </style>
</head>
<body>

<div class="user-container">
  <!-- Sidebar -->
  <aside class="sidebar">
    <h2>⚽ Sân bóng</h2>
    <ul>
      <li><a href="user_home.php">🏠 Trang chủ</a></li>
      <li><a href="user_dichvu.php">🛒 Dịch vụ</a></li>
      <li><a href="user_hoadon.php">💳 Hóa đơn</a></li>
       <li><a href="user_lichsu.php">📜 Lịch sử đặt</a></li>
      <li><a href="user_thongtin.php">👤 Thông tin cá nhân</a></li>
      <li><a href="logout.php">🚪 Đăng xuất</a></li>
    </ul>
  </aside>

  <!-- Main content -->
  <main class="main-content">
    <h1>Xin chào, <?= htmlspecialchars($_SESSION['user']['hoten']) ?> 👋</h1>
    <p>Chào mừng bạn đến với hệ thống quản lý sân bóng</p>

    <!-- Thống kê -->
    <div class="stats">
      <div class="stat-box"><h3><?= count($sanbongs) ?></h3><p>Sân còn trống</p></div>
      <!-- Các box khác có thể thêm nếu muốn -->
    </div>

    <h2>Danh sách sân bóng còn trống</h2>
    <div class="card-container">
      <?php if (!empty($sanbongs)): ?>
        <?php foreach ($sanbongs as $san): ?>
          <div class="card">
            <h3><?= htmlspecialchars($san['ten_san']) ?></h3>
            <p>Loại sân: <?= htmlspecialchars($san['loai_san'] ?: 'Chưa cập nhật') ?></p>
            <p>Giá: <?= number_format((int)$san['gia_mot_gio']) ?> đ / giờ</p>
            <a class="btn" href="user_datsan.php?san_id=<?= (int)$san['id'] ?>">Đặt ngay</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="empty">Hiện không có sân nào trống.</p>
      <?php endif; ?>
    </div>
  </main>
</div>

</body>
</html>
