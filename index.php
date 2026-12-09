<?php
session_start();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vendra Landing Page</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body>
  <header>
    <div class="container nav-container">
      <div class="logo">
        <h2>VENDRA</h2>
      </div>
      <nav>
        <ul>
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#tentang-kami">Tentang Kami</a></li>
          <li><a href="#portofolio">Portofolio</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#testimoni">Testimoni</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <a href="#kontak" class="btn-hubungi">Hubungi Kami</a>
        <?php if (isset($_SESSION['id_pengguna'])): ?>
          <a href="admin/dashboard.php" class="btn-primary">Dashboard</a>
        <?php else: ?>
          <a href="admin/login.php" class="btn-primary">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <section id="beranda" class="hero">
    <div class="container hero-content">
      <div class="hero-text">
        <span class="badge">NEXT GENERATION SOLUTION</span>
        <h1>Build Digital Experiences That <br>Make an Impact</h1>
        <p>Kami menghadirkan solusi digital modern untuk membantu bisnis Anda lebih cepat, efisien, dan berkelanjutan di era teknologi.</p>
        <div class="hero-buttons">
          <a href="#portofolio" class="btn-primary">Jelajahi Portofolio &rarr;</a>
          <a href="#tentang-kami" class="btn-secondary">Tentang Kami</a>
        </div>
      </div>
    </div>
  </section>

  <section id="tentang-kami" class="tentang-kami">
    <div class="container tentang-container">
      <div class="tentang-text">
        <span class="subtitle">Tentang Kami</span>
        <h2>Wujudkan Karya di level tertinggi.</h2>
        <p>Kami adalah tim yang kreatif yang menggabungkan teknologi, desain, dan strategi untuk menghasilkan karya digital yang berdampak.</p>
        <button class="btn-outline">Pelajari Lebih Lanjut &rarr;</button>
      </div>
      <div class="tentang-image">
        <img src="assets/TentangKami.png" alt="Tentang Kami Vendra" class="img-tentang" />
      </div>
    </div>
  </section>

  <section id="layanan" class="layanan">
    <div class="container">
      <span class="subtitle">Layanan Kami</span>
      <h2>Solusi kreatif untuk kebutuhan digital Anda.</h2>
      <div class="grid-layanan">
        <div class="card-layanan">
          <img src="assets/layananKami1.png" alt="Branding" class="card-img" />
          <h3>Branding & Identity</h3>
          <p>Bangun citra merk yang kuat dan berkesan.</p>
        </div>
        <div class="card-layanan">
          <img src="assets/layananKami2.png" alt="UI/UX" class="card-img" />
          <h3>UI/UX Design</h3>
          <p>Desain antarmuka yang intuitif dan modern.</p>
        </div>
        <div class="card-layanan">
          <img src="assets/layananKami3.png" alt="Motion Graphics" class="card-img" />
          <h3>Motion Graphics</h3>
          <p>Visual bergerak yang hidup dan menarik.</p>
        </div>
        <div class="card-layanan">
          <img src="assets/layananKami4.png" alt="Photography" class="card-img" />
          <h3>Photography</h3>
          <p>Abadikan momen terbaik dengan kualitas profesional.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="portofolio" class="portofolio-cta">
    <div class="container">
      <div class="cta-box">
        <div class="cta-text">
          <span class="badge">PORTOFOLIO</span>
          <h2>Karya terbaik kami,<br />untuk berbagai industri.</h2>
          <p>Dari brand besar hingga startup, kami telah membantu banyak klien mewujudkan ide mereka melalui desain, video, dan teknologi.</p>
          <button class="btn-outline-white">Lihat Portofolio &rarr;</button>
        </div>
        <div class="cta-nav">
          <button class="btn-circle">&larr;</button>
          <button class="btn-circle btn-circle-white">&rarr;</button>
        </div>
      </div>
    </div>
  </section>

  <section id="testimoni" class="testimoni">
    <div class="container">
      <span class="subtitle">Testimoni Klien</span>
      <h2>Apa kata mereka tentang kami.</h2>
      <div class="grid-testimoni">
        <div class="card-testimoni">
          <span class="quote-icon">“</span>
          <p class="quote">"Timnya sangat profesional dan hasilnya melebihi ekspektasi kami. Sangat direkomendasikan!"</p>
          <div class="profil">
            <img src="assets/testi1.png" alt="Andi" class="avatar" />
            <div>
              <h4>Andi Pratama</h4>
              <p>CEO, PT Maju Bersama</p>
            </div>
          </div>
        </div>
        <div class="card-testimoni">
          <span class="quote-icon">“</span>
          <p class="quote">"Desainnya modern dan sesuai dengan kebutuhan bisnis kami. Sangat recommended!"</p>
          <div class="profil">
            <img src="assets/testi2.png" alt="John" class="avatar" />
            <div>
              <h4>John Doe</h4>
              <p>Owner, Toko Kita</p>
            </div>
          </div>
        </div>
        <div class="card-testimoni">
          <span class="quote-icon">“</span>
          <p class="quote">"Proses pengerjaan cepat dan kualitas hasilnya luar biasa. Kami akan terus bekerja sama!"</p>
          <div class="profil">
            <img src="assets/testi3.png" alt="Budi" class="avatar" />
            <div>
              <h4>Budi Santoso</h4>
              <p>Founder, The Prime</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer id="kontak">
    <div class="container footer-container">
      <div class="footer-brand">
        <h2>VENDRA</h2>
        <p>Solusi digital untuk bisnis yang lebih baik. Bersama kami, wujudkan ide Anda menjadi produk nyata.</p>
        <div class="sosmed">
          <a href="#"><i class="fa-brands fa-facebook"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#"><i class="fa-brands fa-youtube"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>
      <div class="footer-links">
        <h4>Tautan Cepat</h4>
        <ul>
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#tentang-kami">Tentang Kami</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#portofolio">Portofolio</a></li>
        </ul>
      </div>
      <div class="footer-links">
        <h4>Layanan Kami</h4>
        <ul>
          <li><a href="#">Web Development</a></li>
          <li><a href="#">Mobile App Developer</a></li>
          <li><a href="#">UI/UX Design</a></li>
          <li><a href="#">Maintenance & Support</a></li>
        </ul>
      </div>
      <div class="footer-contact">
        <h4>Hubungi Kami</h4>
        <div class="contact-info">
          <p>+62 812 3456 7890</p>
          <p>hello@vendra.com</p>
          <p>Jl. Sudirman No. 123, Jakarta</p>
        </div>
        <button class="btn-primary">Kirim Pesan &rarr;</button>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y'); ?> Vendra. All rights reserved.</p>
      <div class="legal"><a href="#">Privacy Policy</a> <span class="divider">|</span> <a href="#">Terms of Service</a></div>
    </div>
  </footer>
</body>

</html>