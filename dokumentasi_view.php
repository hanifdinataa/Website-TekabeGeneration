<?php
// dokumentasi_view.php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Data utama
$stmt = $pdo->prepare("SELECT * FROM dokumentasi WHERE id = :id");
$stmt->execute(['id'=>$id]);
$d = $stmt->fetch();

// Ambil semua foto
$foto_stmt = $pdo->prepare("SELECT filename FROM dokumentasi_foto WHERE dokumentasi_id = :id ORDER BY id ASC");
$foto_stmt->execute(['id'=>$id]);
$fotos = $foto_stmt->fetchAll();
?>

<style>
.back-link {
  text-decoration: none;
  color: #8B1A1A;
  font-size: 16px;
  font-weight: 600;
}

.gallery {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 14px;
  margin-top: 18px;
}

.gallery img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 10px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.15);
  transition: 0.3s;
}

.gallery img:hover {
  transform: scale(1.05);
}
</style>


<div class="card">

<?php if(!$d): ?>

  <p>Dokumentasi tidak ditemukan.</p>

<?php else: ?>

  <p style="margin-bottom:15px;">
    <a href="javascript:history.back()" class="back-link">← Kembali</a>
  </p>

  <h2 class="doc-title"><?= htmlspecialchars($d['judul']) ?></h2>

  <p class="doc-meta">📅 <?= htmlspecialchars($d['tanggal']) ?></p>

  <div class="doc-description">
    <?= nl2br(htmlspecialchars($d['deskripsi'])) ?>
  </div>

  <h3 style="margin-top:20px;color:#8B1A1A;">Foto Dokumentasi</h3>

  <div class="gallery">
    <?php foreach($fotos as $f): ?>
      <img src="assets/uploads/<?= htmlspecialchars($f['filename']) ?>">
    <?php endforeach; ?>
  </div>

<?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
