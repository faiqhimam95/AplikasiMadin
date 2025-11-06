<?php
// Mencegah akses langsung
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die("Akses langsung tidak diizinkan.");
}

// Link keluar (logout)
$logout_link = 'logout.php';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">🎓 MADIN App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="santri.php">Santri</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="absensi.php">Absensi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="nilai.php">Nilai</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pengumuman.php">Pengumuman</a>
        </li>
      </ul>
      <a href="<?= $logout_link ?>" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>