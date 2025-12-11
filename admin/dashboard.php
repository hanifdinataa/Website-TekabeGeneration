<?php
// admin/dashboard.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['admin_name']) ?> | <a href="<?= BASE_URL ?>logout.php">Logout</a></p>
    <ul class="simple-list">
      <li><a href="students_create.php">Tambah Mahasiswa</a></li>
      <li><a href="students_list.php">Kelola Mahasiswa</a></li>
      <li><a href="docs_create.php">Tambah Dokumentasi</a></li>
      <li><a href="docs_list.php">Kelola Dokumentasi</a></li>
    </ul>
  </div>
</div>
</body>
</html>
