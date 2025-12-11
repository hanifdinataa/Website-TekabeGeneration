<?php
// admin/students_create.php
require_once __DIR__ . '/auth_check.php';
$pdo = getPDO();
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $angkatan = (int)($_POST['angkatan'] ?? 0);
    $jurusan = trim($_POST['jurusan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $filename = null;

    if($nama === '' || $angkatan < 1900){
        $err = "Nama dan angkatan wajib diisi dengan benar.";
    }

    // upload foto jika ada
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
                $filename = $newName;
            } else {
                $err = "Gagal mengunggah file.";
            }
        }
    }

    if(!$err){
        $stmt = $pdo->prepare("INSERT INTO students (nama,nim,angkatan,jurusan,email,telepon,foto) VALUES (:nama,:nim,:angkatan,:jurusan,:email,:telepon,:foto)");
        $stmt->execute([
            'nama'=>$nama, 'nim'=>$nim, 'angkatan'=>$angkatan, 'jurusan'=>$jurusan,
            'email'=>$email, 'telepon'=>$telepon, 'foto'=>$filename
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
<title>Tambah Mahasiswa</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Tambah Mahasiswa</h2>
    <?php if($err) echo "<p style='color:red'>$err</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Nama</label><input name="nama" required>
      <label>NIM</label><input name="nim">
      <label>Angkatan (tahun)</label><input name="angkatan" type="number" value="<?= date('Y') ?>">
      <label>Jurusan</label><input name="jurusan">
      <label>Email</label><input name="email" type="email">
      <label>Telepon</label><input name="telepon">
      <label>Foto (jpg/png/webp)</label><input name="foto" type="file" accept="image/*">
      <p>
        <button class="btn" type="submit">Simpan</button>
        <a href="students_list.php" class="btn" style="background:#333">Batal</a>
      </p>
    </form>
  </div>
</div>
</body>
</html>
