<?php
// Detail Koneksi Database MySQL
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // GANTI DENGAN USERNAME DATABASE ANDA
define('DB_PASSWORD', ''); // GANTI DENGAN PASSWORD DATABASE ANDA
define('DB_NAME', 'siskadb'); // GANTI DENGAN NAMA DATABASE ANDA

// (1) MEMBUAT KONEKSI DENGAN DATABASE
// $conn adalah variabel koneksi yang akan digunakan oleh file lain
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// (2) MENCEK KONEKSI
if ($conn->connect_error) {
    // Jika koneksi gagal, hentikan eksekusi script dan tampilkan pesan error
    die("Koneksi gagal: " . $conn->connect_error);
}

// Catatan: session_start() dihapus dari sini karena sudah dipanggil di login_admin.php
?>
