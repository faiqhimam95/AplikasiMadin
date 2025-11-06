<?php
session_start();
require_once __DIR__ . '/../core/auth.php';
// Panggil fungsi cek login
check_login(); 

// Panggil header dan navbar
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$role = $_SESSION['role'];
?>

<div class="container mt-4">
    <div class="alert alert-info" role="alert">
      Selamat datang, **<?= htmlspecialchars($_SESSION['username']) ?>**! Anda login sebagai **<?= strtoupper($role) ?>**.
    </div>
    
    <h3 class="mb-3">Dashboard Administrator Madrasah Diniyah</h3>
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Santri</h5>
                    <p class="card-text fs-2">...</p>
                    <a href="santri.php" class="text-white">Lihat Detail &rarr;</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Rekap Absensi</h5>
                    <p class="card-text fs-2">Hari Ini</p>
                    <a href="absensi.php" class="text-white">Input Absensi &rarr;</a>
                </div>
            </div>
        </div>
        
        </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>