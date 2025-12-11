<?php
// admin/docs_list.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();

// Hapus dokumentasi
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Foto2 akan terhapus otomatis via ON DELETE CASCADE
    $stmt = $pdo->prepare("DELETE FROM dokumentasi WHERE id = :id");
    $stmt->execute(['id'=>$id]);

    header('Location: docs_list.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM dokumentasi ORDER BY tanggal DESC, id DESC");
$list = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Kelola Dokumentasi</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Kelola Dokumentasi</h2>
    <p><a class="btn" href="docs_create.php">Tambah Dokumentasi</a> | <a href="dashboard.php">Kembali</a></p>

    <?php if(!$list): ?>
      <p>Tidak ada dokumentasi.</p>
    <?php else: ?>
      <table style="width:100%; border-collapse:collapse">
        <thead>
          <tr>
            <th>#</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Foto</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

        <?php foreach($list as $i => $r): ?>

          <?php
          // Ambil thumbnail
          $f = $pdo->prepare("SELECT filename FROM dokumentasi_foto 
                              WHERE dokumentasi_id = :id ORDER BY id ASC LIMIT 1");
          $f->execute(['id'=>$r['id']]);
          $foto = $f->fetchColumn();

          $thumb = $foto ? BASE_URL."assets/uploads/$foto" : BASE_URL."assets/uploads/default.png";

          // Hitung jumlah foto
          $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM dokumentasi_foto WHERE dokumentasi_id = :id");
          $count_stmt->execute(['id'=>$r['id']]);
          $foto_count = $count_stmt->fetchColumn();
          ?>

          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['judul']) ?></td>
            <td><?= htmlspecialchars($r['tanggal']) ?></td>
            <td>
              <img src="<?= $thumb ?>" 
                   style="width:80px;height:56px;object-fit:cover;border-radius:6px">
              <br><small><?= $foto_count ?> foto</small>
            </td>
            <td>
              <a href="docs_edit.php?id=<?= $r['id'] ?>">Edit</a> |
              <a href="docs_list.php?delete=<?= $r['id'] ?>" 
                 onclick="return confirm('Hapus dokumentasi ini?')">Hapus</a>
            </td>
          </tr>

        <?php endforeach; ?>

        </tbody>
      </table>
    <?php endif; ?>

  </div>
</div>
</body>
</html>