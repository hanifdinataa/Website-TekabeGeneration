<?php
// admin/docs_create.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? null);

    if ($judul === '') {
        $err = "Judul wajib diisi.";
    }

    // Validasi foto
    $files = $_FILES['gambar'] ?? null;
    if (!$files || empty($files['name'][0])) {
        $err = "Minimal 1 foto wajib diupload.";
    } else {
        $count = count($files['name']);
        if ($count < 1 || $count > 5) {
            $err = "Minimal 1 foto, maksimal 5 foto.";
        }
    }

    $uploaded = [];

    if (!$err) {
        for ($i = 0; $i < $count; $i++) {
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ext, $allowed)) {
                $err = "Tipe file tidak valid.";
                break;
            }

            if ($files['size'][$i] > 6 * 1024 * 1024) {
                $err = "Ukuran file maksimal 6MB per foto.";
                break;
            }

            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

            $new = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
            $dest = UPLOAD_DIR . $new;

            if (move_uploaded_file($files['tmp_name'][$i], $dest)) {
                $uploaded[] = $new;
            }
        }
    }

    if (!$err) {
        // Insert data ke dokumentasi
        $stmt = $pdo->prepare("INSERT INTO dokumentasi (judul, deskripsi, tanggal) 
                               VALUES (:judul, :deskripsi, :tanggal)");
        $stmt->execute([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'tanggal' => ($tanggal ?: null)
        ]);

        $doc_id = $pdo->lastInsertId();

        // Simpan foto
        foreach ($uploaded as $f) {
            $pdo->prepare("INSERT INTO dokumentasi_foto (dokumentasi_id, filename) 
                           VALUES (:id, :file)")
                ->execute(['id' => $doc_id, 'file' => $f]);
        }

        header("Location: docs_list.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tambah Dokumentasi</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Tambah Dokumentasi</h2>
    <?php if ($err) echo "<p style='color:red'>$err</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Judul</label>
      <input name="judul" required>

      <label>Deskripsi</label>
      <textarea name="deskripsi" rows="6"></textarea>

      <label>Tanggal</label>
      <input name="tanggal" type="date">

      <label>Foto (minimal 1, maksimal 5)</label>
      <input name="gambar[]" type="file" accept="image/*" multiple required>

      <p>
        <button class="btn" type="submit">Simpan</button>
        <a class="btn" href="docs_list.php" style="background:#333">Batal</a>
      </p>
    </form>
  </div>
</div>
</body>
</html>
