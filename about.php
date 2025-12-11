<?php
// about.php
require_once __DIR__ . '/includes/header.php';
?>

<style>
.wa-btn {
    display: inline-block;
    background: linear-gradient(135deg, #25D366 0%, #1ebe5d 100%);
    color: white !important;
    padding: 14px 28px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    margin-top: 16px;
    font-size: 1.05rem;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.3);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.wa-btn::before {
    content: '📱';
    margin-right: 10px;
    font-size: 1.2rem;
}

.wa-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1ebe5d 0%, #25D366 100%);
    transition: all 0.3s ease;
    z-index: -1;
}

.wa-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(37, 211, 102, 0.4);
    border-color: rgba(255, 255, 255, 0.3);
}

.wa-btn:hover::after {
    left: 0;
}

.about-section {
    display: grid;
    gap: 20px;
    margin: 24px 0;
}

.info-box {
    background: linear-gradient(135deg, rgba(139, 26, 26, 0.05) 0%, rgba(212, 175, 55, 0.05) 100%);
    padding: 20px;
    border-radius: 12px;
    border-left: 4px solid var(--primary, #8B1A1A);
    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateX(6px);
    box-shadow: 0 4px 16px rgba(139, 26, 26, 0.1);
}

.contact-section {
    background: white;
    padding: 24px;
    border-radius: 14px;
    border: 2px solid var(--border, #E8DED2);
    margin-top: 20px;
    box-shadow: 0 4px 12px rgba(139, 26, 26, 0.08);
}

.contact-section h3 {
    color: var(--primary, #8B1A1A);
    margin-bottom: 12px;
    font-size: 1.5rem;
}

@media (max-width: 768px) {
    .wa-btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<div class="card">
  <h2>Tentang Kami</h2>
  
  <div class="about-section">
    <div class="info-box">
      <p><strong>TEKABE GENERATION</strong> adalah komunitas mahasiswa yang terdiri dari angkatan TEKABE'17 hingga TEKABE'25. Kami bertujuan untuk mempererat silaturahmi antar angkatan, berbagi informasi akademik, dan mendokumentasikan kegiatan-kegiatan komunitas.</p>
    </div>
    
    <div class="info-box">
      <p>Melalui platform ini, kami menyediakan informasi lengkap mengenai profil mahasiswa, dokumentasi kegiatan, dan lokasi basecamp sebagai pusat kegiatan bersama.</p>
    </div>
  </div>

  <div class="contact-section">
    <h3>📞 Hubungi Kami</h3>
    <p class="meta">Untuk informasi lebih lanjut, pertanyaan, atau ingin bergabung dengan kegiatan komunitas, silakan hubungi admin kami atau kunjungi lokasi basecamp.</p>

    <!-- Tombol WhatsApp -->
    <a class="wa-btn" href="https://wa.me/6285264398539" target="_blank">
        Hubungi Admin via WhatsApp
    </a>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>