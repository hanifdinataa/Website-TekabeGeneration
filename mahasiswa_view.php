<?php
// mahasiswa_view.php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id'=>$id]);
$s = $stmt->fetch();
?>
<div class="card">
<?php if(!$s): ?>
  <p>Mahasiswa tidak ditemukan.</p>
<?php else: 
    $foto = $s['foto'] ? 'assets/uploads/' . htmlspecialchars($s['foto']) : 'assets/uploads/default.png';
    ?>
  <h2><?= htmlspecialchars($s['nama']) ?></h2>
  <div class="clearfix">
    <img src="<?= $foto ?>" style="width:160px;height:160px;object-fit:cover;border-radius:8px;float:right;margin-left:12px">
    <p><strong>NIM:</strong> <?= htmlspecialchars($s['nim']) ?></p>
    <p><strong>Angkatan:</strong> <?= htmlspecialchars($s['angkatan']) ?></p>
    <p><strong>Jurusan:</strong> <?= htmlspecialchars($s['jurusan']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($s['email']) ?></p>
    <p><strong>Telepon:</strong> <?= htmlspecialchars($s['telepon']) ?></p>
  </div>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
