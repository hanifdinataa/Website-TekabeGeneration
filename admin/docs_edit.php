<?php
// admin/docs_edit.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil dokumentasi
$stmt = $pdo->prepare("SELECT * FROM dokumentasi WHERE id = :id");
$stmt->execute(['id' => $id]);
$d = $stmt->fetch();

if (!$d) {
    header('Location: docs_list.php');
    exit;
}

// Ambil foto lama
$foto_stmt = $pdo->prepare("SELECT * FROM dokumentasi_foto WHERE dokumentasi_id = :id");
$foto_stmt->execute(['id' => $id]);
$fotos = $foto_stmt->fetchAll();


// HAPUS FOTO
if (isset($_GET['delete_foto'])) {
    $fid = (int)$_GET['delete_foto'];

    // Ambil filename
    $f = $pdo->prepare("SELECT filename FROM dokumentasi_foto WHERE id = :fid AND dokumentasi_id = :id");
    $f->execute(['fid' => $fid, 'id' => $id]);
    $file = $f->fetchColumn();

    if ($file && is_file(UPLOAD_DIR . $file)) {
        unlink(UPLOAD_DIR . $file);
    }

    $pdo->prepare("DELETE FROM dokumentasi_foto WHERE id = :fid")->execute(['fid' => $fid]);

    header("Location: docs_edit.php?id=$id");
    exit;
}


// UPDATE DATA
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal = trim($_POST['tanggal']);

    if ($judul === '') {
        $err = "Judul wajib diisi.";
    }

    // Foto tambahan
    $files = $_FILES['gambar'] ?? null;
    $existingCount = count($fotos);

    if (!$err && $files && !empty($files['name'][0])) {
        $newCount = count($files['name']);

        if ($existingCount + $newCount > 5) {
            $err = "Total foto tidak boleh lebih dari 5.";
        }
    }

    $uploaded = [];

    if (!$err && $files && !empty($files['name'][0])) {
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if (!in_array($ext, $allowed)) {
                $err = "Tipe file tidak valid.";
                break;
            }

            if ($files['size'][$i] > 6 * 1024 * 1024) {
                $err = "Ukuran file maksimal 6MB.";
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
        // update dokumentasi
        $upd = $pdo->prepare("UPDATE dokumentasi SET judul=:judul, deskripsi=:deskripsi, tanggal=:tanggal WHERE id=:id");
        $upd->execute([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'tanggal' => ($tanggal ?: null),
            'id' => $id
        ]);

        // Simpan foto baru
        foreach ($uploaded as $f) {
            $pdo->prepare("INSERT INTO dokumentasi_foto (dokumentasi_id, filename)
                           VALUES (:id, :file)")
                ->execute(['id' => $id, 'file' => $f]);
        }

        header("Location: docs_edit.php?id=$id");
        exit;
    }
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Dokumentasi</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Edit Dokumentasi</h2>

    <?php if($err) echo "<p style='color:red'>$err</p>"; ?>

    <form method="post" enctype="multipart/form-data">

      <label>Judul</label>
      <input name="judul" required value="<?= htmlspecialchars($d['judul']) ?>">

      <label>Deskripsi</label>
      <textarea name="deskripsi" rows="6"><?= htmlspecialchars($d['deskripsi']) ?></textarea>

      <label>Tanggal</label>
      <input name="tanggal" type="date" value="<?= htmlspecialchars($d['tanggal']) ?>">

      <label>Foto Lama</label>
      <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:12px;">
        <?php foreach($fotos as $f): ?>
            <div style="text-align:center;">
                <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($f['filename']) ?>" 
                     style="width:150px;height:120px;object-fit:cover;border-radius:6px;">
                <br>
                <a href="docs_edit.php?id=<?= $id ?>&delete_foto=<?= $f['id'] ?>"
                   style="color:red;font-size:0.9rem;">Hapus</a>
            </div>
        <?php endforeach; ?>
      </div>

      <label>Tambah Foto Baru (opsional)</label>
      <small>Maks total foto: 5</small>
      <input name="gambar[]" type="file" accept="image/*" multiple>

      <p style="margin-top:15px;">
        <button class="btn" type="submit">Simpan Perubahan</button>
        <a class="btn" href="docs_list.php" style="background:#333">Batal</a>
      </p>

    </form>
  </div>
</div>
</body>
</html>
