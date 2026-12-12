<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
  header('location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin - Vendra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="../css/style-admin.css">
</head>

<body>

  <div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar" id="sidebar">
      <a href="dashboard.php" class="brand-link">
        <i class="fas fa-layer-group" style="color: #4da6ff;"></i>
        <div>VENDRA<span>.</span></div>
      </a>

      <!-- User Panel -->
      <div class="user-panel">
        <div class="user-avatar">
          <i class="fas fa-user"></i>
        </div>
        <div class="user-info">
          <div class="user-email"><?= htmlspecialchars($_SESSION['email']); ?></div>
          <div class="user-status">
            <span class="status-dot"></span> Online (ID #<?= htmlspecialchars($_SESSION['id_pengguna']); ?>)
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu">
        <li class="nav-header">Menu Utama</li>
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link active">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
          </a>
        </li>

        <li class="nav-header">Manajemen Konten (CRUD)</li>
        <li class="nav-item">
          <a href="#section-layanan" class="nav-link">
            <i class="fas fa-briefcase"></i>
            <span>Data Layanan</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="fas fa-folder-open"></i>
            <span>Data Portofolio</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="fas fa-comments"></i>
            <span>Data Testimoni</span>
          </a>
        </li>

        <li class="nav-header">Pengaturan</li>
        <li class="nav-item">
          <a href="../index.php" class="nav-link">
            <i class="fas fa-globe"></i>
            <span>Lihat Website</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link logout-link">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

      <!-- Top Navbar -->
      <nav class="main-header">
        <div class="navbar-left">
          <button type="button" class="btn-toggle" id="toggleSidebar" title="Toggle Menu">
            <i class="fas fa-bars"></i>
          </button>
          <a href="../index.php">Beranda Website</a>
        </div>
        <div class="navbar-right">
          <span class="badge-id">Admin #<?= htmlspecialchars($_SESSION['id_pengguna']); ?></span>
          <a href="logout.php" style="color: #dc2626; font-weight: 600;">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </div>
      </nav>

      <!-- Content Header -->
      <div class="content-header">
        <h1>Dashboard</h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php">Home</a></li>
          <li>/</li>
          <li>Dashboard</li>
        </ol>
      </div>

      <!-- Main Content -->
      <section class="content">

        <!-- Info Boxes (Statistik) -->
        <div class="stats-grid">
          <div class="small-box bg-primary">
            <h3>4</h3>
            <p>Total Layanan</p>
            <div class="icon"><i class="fas fa-briefcase"></i></div>
          </div>

          <div class="small-box bg-info">
            <h3>6</h3>
            <p>Total Portofolio</p>
            <div class="icon"><i class="fas fa-folder-open"></i></div>
          </div>

          <div class="small-box bg-success">
            <h3>3</h3>
            <p>Testimoni Klien</p>
            <div class="icon"><i class="fas fa-comments"></i></div>
          </div>

          <div class="small-box bg-warning">
            <h3>1</h3>
            <p>Admin Terdaftar</p>
            <div class="icon"><i class="fas fa-user-shield"></i></div>
          </div>
        </div>

        <!-- Card Tabel (Siap untuk Implementasi CRUD) -->
        <div class="card" id="section-layanan">
          <div class="card-header">
            <h3 class="card-title">Data Layanan Vendra (Preview CRUD)</h3>
            <a href="#" class="btn-add">
              <i class="fas fa-plus"></i> Tambah Data
            </a>
          </div>
          <div class="card-body">
            <table class="table">
              <thead>
                <tr>
                  <th style="width: 50px;">No</th>
                  <th>Nama Layanan</th>
                  <th>Deskripsi Singkat</th>
                  <th style="width: 160px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td><strong>Branding & Identity</strong></td>
                  <td>Bangun citra merk yang kuat dan berkesan.</td>
                  <td>
                    <a href="#" class="btn-sm btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="btn-sm btn-delete"><i class="fas fa-trash"></i> Hapus</a>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td><strong>UI/UX Design</strong></td>
                  <td>Desain antarmuka yang intuitif dan modern.</td>
                  <td>
                    <a href="#" class="btn-sm btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="btn-sm btn-delete"><i class="fas fa-trash"></i> Hapus</a>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td><strong>Motion Graphics</strong></td>
                  <td>Visual bergerak yang hidup dan menarik.</td>
                  <td>
                    <a href="#" class="btn-sm btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="btn-sm btn-delete"><i class="fas fa-trash"></i> Hapus</a>
                  </td>
                </tr>
                <tr>
                  <td>4</td>
                  <td><strong>Photography</strong></td>
                  <td>Abadikan momen terbaik dengan kualitas profesional.</td>
                  <td>
                    <a href="#" class="btn-sm btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="btn-sm btn-delete"><i class="fas fa-trash"></i> Hapus</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <!-- Footer -->
      <footer class="main-footer">
        <div><strong>Copyright &copy; <?= date('Y'); ?> Vendra.</strong> All rights reserved.</div>
        <div>Admin Panel v1.0</div>
      </footer>

    </div>
  </div>

  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', function() {
      if (window.innerWidth <= 768) {
        sidebar.classList.toggle('show');
      } else {
        sidebar.classList.toggle('collapsed');
      }
    });
  </script>

</body>

</html>