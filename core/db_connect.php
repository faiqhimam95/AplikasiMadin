<?php
// Mencegah akses langsung ke file ini
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die("Akses langsung tidak diizinkan.");
}

// Tentukan lokasi file database SQLite (di luar folder public untuk keamanan!)
$db_file = __DIR__ . '/madin_data.sqlite'; 

try {
    // Membuat objek PDO
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // --- Pembuatan Tabel Awal ---
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY,
            username TEXT UNIQUE,
            password TEXT, -- HASHED PASSWORD
            role TEXT DEFAULT 'wali' -- admin, guru, wali
        );
        CREATE TABLE IF NOT EXISTS santri (
            id INTEGER PRIMARY KEY,
            nama TEXT NOT NULL,
            nis TEXT UNIQUE,
            kelas TEXT,
            wali_id INTEGER
        );
        CREATE TABLE IF NOT EXISTS absensi (
            id INTEGER PRIMARY KEY,
            santri_id INTEGER,
            tanggal TEXT,
            status TEXT -- hadir, izin, sakit, alpa
        );
    ");

    // Tambahkan user admin pertama jika belum ada (username: adminmadin, pass: 123)
    $password_admin = password_hash('123', PASSWORD_DEFAULT);
    // Menggunakan INSERT OR IGNORE untuk mencegah duplikasi jika sudah ada
    $pdo->prepare("
        INSERT OR IGNORE INTO users (id, username, password, role) 
        VALUES (1, 'adminmadin', ?, 'admin')
    ")->execute([$password_admin]);

} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// Fungsi helper sederhana untuk query data
function query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}