<?php
// signin.php
require_once __DIR__ . '/config/config.php';
if(isLoggedIn()){
    header('Location: admin/dashboard.php');
    exit;
}
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if($username === '' || $password === ''){
        $error = 'Isi username dan password.';
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
        $stmt->execute(['username'=>$username]);
        $a = $stmt->fetch();
        if($a && password_verify($password, $a['password_hash'])){
            $_SESSION['admin_id'] = $a['id'];
            $_SESSION['admin_name'] = $a['name'];
            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Sign In - Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <div class="card" style="max-width:420px;margin:40px auto;">
    <h2>Admin Login</h2>
    <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button class="btn" type="submit">Sign In</button>
    </form>
    <p class="meta" style="margin-top:10px">Jika belum ada akun admin, tambahkan melalui database.</p>
  </div>
</div>
</body>
</html>
