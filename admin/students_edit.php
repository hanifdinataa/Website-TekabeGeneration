<?php
// admin/students_edit.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id'=>$id]);
$student = $stmt->fetch();
if(!$student){
    header('Location: students_list.php');
    exit;
}
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $angkatan = (int)($_POST['angkatan'] ?? 0);
    $jurusan = trim($_POST['jurusan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $filename = $student['foto'];

    if($nama === '' || $angkatan < 1900){
        $err = "Nama dan angkatan wajib diisi dengan benar.";
    }

    if(!$err && isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK){
        $f = $_FILES['foto'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if(!in_array($ext, $allowed)){
            $err = "Tipe file tidak diizinkan. (jpg,png,webp)";
        } elseif($f['size'] > 4 * 1024 * 1024){
            $err = "Ukuran file maksimal 4MB.";
        } else {
            if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            $newName = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
            $dest = UPLOAD_DIR . $newName;
            if(move_uploaded_file($f['tmp_name'], $dest)){
                // hapus file lama jika ada
                if($student['foto'] && is_file(UPLOAD_DIR . $student['foto'])) @unlink(UPLOAD_DIR . $student['foto']);
                $filename = $newName;
            } else {
                $err = "Gagal mengunggah file.";
            }
        }
    }

    if(!$err){
        $upd = $pdo->prepare("UPDATE students SET nama=:nama,nim=:nim,angkatan=:angkatan,jurusan=:jurusan,email=:email,telepon=:telepon,foto=:foto WHERE id=:id");
        $upd->execute([
            'nama'=>$nama, 'nim'=>$nim, 'angkatan'=>$angkatan, 'jurusan'=>$jurusan,
            'email'=>$email, 'telepon'=>$telepon, 'foto'=>$filename, 'id'=>$id
        ]);
        header('Location: students_list.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Mahasiswa</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Edit Mahasiswa</h2>
    <?php if($err) echo "<p style='color:red'>$err</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Nama</label><input name="nama" required value="<?= htmlspecialchars($student['nama']) ?>">
      <label>NIM</label><input name="nim" value="<?= htmlspecialchars($student['nim']) ?>">
      <label>Angkatan (tahun)</label><input name="angkatan" type="number" value="<?= htmlspecialchars($student['angkatan']) ?>">
      <label>Jurusan</label><input name="jurusan" value="<?= htmlspecialchars($student['jurusan']) ?>">
      <label>Email</label><input name="email" type="email" value="<?= htmlspecialchars($student['email']) ?>">
      <label>Telepon</label><input name="telepon" value="<?= htmlspecialchars($student['telepon']) ?>">
      <label>Foto (kosongkan jika tidak ganti)</label>
      <?php if($student['foto']): ?>
        <div><img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($student['foto']) ?>" style="width:120px;height:90px;object-fit:cover;border-radius:6px"></div>
      <?php endif; ?>
      <input name="foto" type="file" accept="image/*">
      <p>
        <button class="btn" type="submit">Simpan Perubahan</button>
        <a class="btn" href="students_list.php" style="background:#333">Batal</a>
      </p>
    </form>
  </div>
</div>
</body>
</html>
