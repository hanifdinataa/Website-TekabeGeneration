<?php
// index.php
require_once __DIR__ . '/includes/header.php';
?>

<style>
.hero-section {
    background: linear-gradient(135deg, var(--primary, #8B1A1A) 0%, var(--primary-dark, #6B0F0F) 100%);
    color: white;
    padding: 48px 32px;
    border-radius: 20px;
    margin-bottom: 32px;
    box-shadow: 0 12px 40px rgba(139, 26, 26, 0.3);
    text-align: center;
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.8s ease-out;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-section h1 {
    font-size: 2.8rem;
    font-weight: 900;
    margin-bottom: 16px;
    color: white;
    text-shadow: 0 4px 12px rgba(0,0,0,0.3);
    position: relative;
    z-index: 1;
    background: none;
    -webkit-text-fill-color: white;
}

.hero-section p {
    font-size: 1.2rem;
    line-height: 1.7;
    color: rgba(255,255,255,0.95);
    max-width: 800px;
    margin: 0 auto 24px;
    position: relative;
    z-index: 1;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin: 28px 0;
}

.feature-card {
    background: white;
    padding: 28px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(139, 26, 26, 0.1);
    border: 2px solid var(--border, #E8DED2);
    transition: all 0.4s ease;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary, #8B1A1A) 0%, var(--accent, #D4AF37) 100%);
}

.feature-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(139, 26, 26, 0.2);
    border-color: var(--primary, #8B1A1A);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 16px;
    display: block;
}

.feature-card h3 {
    color: var(--primary, #8B1A1A);
    font-size: 1.3rem;
    margin-bottom: 12px;
    font-weight: 700;
}

.feature-card p {
    color: var(--text-secondary, #6B5D54);
    line-height: 1.6;
    margin-bottom: 0;
}

.cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 28px;
    position: relative;
    z-index: 1;
}

.info-highlight {
    background: linear-gradient(135deg, rgba(139, 26, 26, 0.05) 0%, rgba(212, 175, 55, 0.05) 100%);
    padding: 28px;
    border-radius: 16px;
    border-left: 5px solid var(--primary, #8B1A1A);
    margin-top: 24px;
}

.info-highlight h2 {
    color: var(--primary, #8B1A1A);
    font-size: 1.8rem;
    margin-bottom: 14px;
}

.info-highlight p {
    color: var(--text-secondary, #6B5D54);
    font-size: 1.05rem;
    line-height: 1.7;
}

@media(max-width: 768px) {
    .hero-section h1 {
        font-size: 2rem;
    }
    
    .hero-section p {
        font-size: 1.05rem;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .cta-buttons .btn {
        width: 100%;
    }
}
</style>

<div class="hero-section">
  <h1>Selamat Datang di TEKABE GENERATION</h1>
  <p>Komunitas mahasiswa TEKABE — Bersatu dalam kekeluargaan dari angkatan TEKABE'17 sampai TEKABE'25. Platform digital untuk berbagi informasi, dokumentasi kegiatan, dan mempererat silaturahmi antar angkatan.</p>
  
  <div class="cta-buttons">
    <a class="btn" href="dokumentasi.php">📸 Lihat Dokumentasi</a>
    <a class="btn" href="mahasiswa.php">👥 Lihat Mahasiswa</a>
  </div>
</div>

<div class="features-grid">
  <div class="feature-card">
    <span class="feature-icon">👥</span>
    <h3>Profil Komunitas</h3>
    <p>Informasi lengkap tentang TEKABE GENERATION dan angkatan-angkatan yang tergabung di dalamnya</p>
  </div>
  
  <div class="feature-card">
    <span class="feature-icon">📸</span>
    <h3>Dokumentasi</h3>
    <p>Kumpulan foto dan cerita dari berbagai kegiatan komunitas yang telah dilaksanakan</p>
  </div>
  
  <div class="feature-card">
    <span class="feature-icon">📍</span>
    <h3>Lokasi Basecamp</h3>
    <p>Informasi lokasi basecamp sebagai pusat kegiatan dan pertemuan komunitas</p>
  </div>
</div>

<div class="card info-highlight">
  <h2>Tentang TEKABE GENERATION</h2>
  <p>TEKABE GENERATION adalah wadah bagi mahasiswa dari berbagai angkatan untuk saling berbagi ilmu, pengalaman, dan membangun jejaring yang solid. Melalui platform ini, kami mendokumentasikan perjalanan dan pencapaian bersama.</p>
  
  <!-- <h3 style="margin-top: 24px; color: var(--primary, #8B1A1A);">Yang Kami Tawarkan:</h3>
  <ul class="simple-list" style="margin-top: 16px;">
    <li>Database mahasiswa per angkatan yang lengkap dan terorganisir</li>
    <li>Dokumentasi kegiatan komunitas dengan foto dan deskripsi</li>
    <li>Informasi kontak dan lokasi untuk memudahkan koordinasi</li>
    <li>Platform komunikasi yang menghubungkan seluruh anggota</li>
  </ul> -->
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>