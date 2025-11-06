<?php
session_start();
require_once __DIR__ . '/../core/db_connect.php'; 
require_once __DIR__ . '/../core/auth.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

try {
    $stmt = $pdo->prepare("SELECT id, password, role, username FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // LOGIN BERHASIL: Buat Sesi
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Arahkan ke Dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        // Gagal
        $_SESSION['error'] = "Username atau password salah.";
        header("Location: index.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Terjadi kesalahan sistem database.";
    header("Location: index.php");
    exit();
}