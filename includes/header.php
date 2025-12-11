<?php
// includes/header.php
require_once __DIR__ . '/../config/config.php';
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TEKABE GENERATION</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>

<body>
  <header class="site-header">
    <nav class="navbar">
      <a class="brand" href="<?= BASE_URL ?>index.php">TEKABE GENERATION</a>

      <!-- HAMBURGER BUTTON -->
      <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>

      <ul class="nav-links" id="nav-menu">
        <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
        <li><a href="<?= BASE_URL ?>about.php">About</a></li>
        <li><a href="<?= BASE_URL ?>dokumentasi.php">Dokumentasi</a></li>
        <li><a href="<?= BASE_URL ?>lokasi.php">Lokasi BC</a></li>

        <li class="dropdown">
          <a href="<?= BASE_URL ?>mahasiswa.php">Mahasiswa ▾</a>
          <ul class="dropdown-menu">
            <?php for ($y = 2017; $y <= 2025; $y++): ?>
              <li><a href="<?= BASE_URL ?>mahasiswa.php?angkatan=<?= $y ?>">TEKABE'<?= substr($y, 2) ?></a></li>
            <?php endfor; ?>
          </ul>
        </li>
      </ul>
    </nav>

  </header>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const burger = document.querySelector(".hamburger");
    const menu = document.querySelector(".nav-links");

    burger.addEventListener("click", () => {
        burger.classList.toggle("active");
        menu.classList.toggle("active");
    });
});
</script>


  <main class="container">