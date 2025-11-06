<?php
// Mencegah akses langsung
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die("Akses langsung tidak diizinkan.");
}

// Fungsi untuk memastikan user sudah login (Dipanggil di dashboard.php)
function check_login() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        // Jika belum login, arahkan ke halaman login
        header("Location: index.php");
        exit();
    }
}

// Fungsi untuk logout
function logout() {
    session_start();
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}