<?php
// dokumentasi.php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

// Ambil semua dokumentasi
$stmt = $pdo->query("SELECT * FROM dokumentasi ORDER BY tanggal DESC, id DESC");
$docs = $stmt->fetchAll();
?>

<style>
/* === GRID KHUSUS DOKUMENTASI (tidak bentrok card global) === */
.doc-wrapper {
    margin-top: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
    gap: 26px;
}

.doc-card {
    display: flex;
    gap: 18px;
    background: #FFF4F4;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid #E8DED2;
    box-shadow: 0 4px 14px rgba(139, 26, 26, 0.15);
    transition: 0.3s;
    align-items: flex-start;
}

.doc-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 8px 22px rgba(139, 26, 26, 0.25);
}

.doc-thumb {
    width: 140px;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    flex-shrink: 0;
}

.doc-info h3 {
    color: var(--primary);
    margin-bottom: 4px;
    font-size: 1.2rem;
    font-weight: 700;
}

.doc-info a {
    text-decoration: none;
    color: var(--primary);
}

.doc-info a:hover {
    color: var(--primary-dark);
}

.doc-meta {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 6px;
    font-style: italic;
}

.doc-desc {
    color: var(--text-secondary);
    font-size: 0.95rem;
    margin-bottom: 10px;
    line-height: 1.5;
}

/* Tombol kecil */
.btn-small {
    padding: 8px 14px;
    font-size: 0.9rem;
}

/* RESPONSIVE: mobile — jadi vertical */
@media (max-width: 640px) {
    .doc-card {
        flex-direction: column;
        padding: 18px;
    }

    .doc-thumb {
        width: 100%;
        height: 180px;
    }
}
</style>

<div class="card">
  <h2>Dokumentasi</h2>
</div>

<div class="doc-wrapper">

<?php foreach($docs as $d): ?>

  <?php
  // Ambil foto pertama
  $f = $pdo->prepare("SELECT filename FROM dokumentasi_foto 
                       WHERE dokumentasi_id = :id ORDER BY id ASC LIMIT 1");
  $f->execute(['id'=>$d['id']]);
  $foto = $f->fetchColumn();
  $thumb = $foto ? "assets/uploads/$foto" : "assets/uploads/default.png";
  ?>

  <div class="doc-card fade-in">
    
    <!-- Gambar kiri -->
    <img src="<?= $thumb ?>" class="doc-thumb">

    <!-- Info kanan -->
    <div class="doc-info">

      <h3>
        <a href="dokumentasi_view.php?id=<?= $d['id'] ?>">
          <?= htmlspecialchars($d['judul']) ?>
        </a>
      </h3>

      <p class="doc-meta">Tanggal: <?= htmlspecialchars($d['tanggal']) ?></p>

      <p class="doc-desc">
        <?= nl2br(htmlspecialchars(substr($d['deskripsi'], 0, 120))) ?>...
      </p>

      <a href="dokumentasi_view.php?id=<?= $d['id'] ?>" class="btn btn-small">
        Lihat selengkapnya
      </a>

    </div>
  </div>

<?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
