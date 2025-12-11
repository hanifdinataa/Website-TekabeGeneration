<?php
// admin/students_list.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();

// delete action via GET (simple approach) - safer to use POST but keep simple
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    // ambil nama file untuk dihapus
    $s = $pdo->prepare("SELECT foto FROM students WHERE id = :id");
    $s->execute(['id'=>$id]);
    $row = $s->fetch();
    if($row && $row['foto']){
        $fpath = UPLOAD_DIR . $row['foto'];
        if(is_file($fpath)) @unlink($fpath);
    }
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
    $stmt->execute(['id'=>$id]);
    header('Location: students_list.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM students ORDER BY angkatan DESC, nama ASC");
$list = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Kelola Mahasiswa</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Kelola Mahasiswa</h2>
    <p><a class="btn" href="students_create.php">Tambah Mahasiswa</a> | <a href="dashboard.php">Kembali</a></p>
    <?php if(!$list): ?>
      <p>Tidak ada data mahasiswa.</p>
    <?php else: ?>
      <table style="width:100%; border-collapse:collapse">
        <thead style="text-align:left">
          <tr><th>#</th><th>Nama</th><th>NIM</th><th>Angkatan</th><th>Foto</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach($list as $i=>$r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['nim']) ?></td>
            <td><?= htmlspecialchars($r['angkatan']) ?></td>
            <td><?php if($r['foto']): ?><img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($r['foto']) ?>" style="width:56px;height:40px;object-fit:cover;border-radius:6px"><?php endif; ?></td>
            <td>
              <a href="students_edit.php?id=<?= $r['id'] ?>">Edit</a> |
              <a href="students_list.php?delete=<?= $r['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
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
