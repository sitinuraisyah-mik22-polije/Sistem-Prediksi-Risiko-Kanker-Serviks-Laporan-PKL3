<?php
/**
 * File: login_admin.php
 * Halaman Login Admin dengan mekanisme password hashing (password_verify) dan sesi.
 * Login HANYA menggunakan Username dan Password.
 */

// Wajib dipanggil di awal skrip
session_start();

// Sertakan file konfigurasi dan koneksi
include 'config.php'; 

// Pesan error default
$login_error = '';

// =======================================================
// LOGIKA LOGIN DENGAN HASHING
// =======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_login'])) {
    
    // 1. Ambil dan sanitasi input
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? ''; 
    
    if (empty($username) || empty($password)) {
        $login_error = "Username atau Kata Sandi tidak boleh kosong.";
    } else {

        // 2. Query data user: HANYA mengambil ID, Username, dan Password (HASH)
// Ganti 'password' dengan 'password_hash'
$sql = "SELECT id, username, password_hash FROM admin_users WHERE username = ?";        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = $username;
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                // Cek apakah username ada di database
                if ($stmt->num_rows == 1) {
                    
                    // Bind hasil query ke variabel
                    // HANYA ada id, username, dan hashed_password
                    $stmt->bind_result($id, $db_username, $hashed_password);
                    $stmt->fetch();
                    
                    // 3. Verifikasi password dengan HASH
                    if (password_verify($password, $hashed_password)) {
                        
                        // Password benar, buat sesi
                        $_SESSION['loggedin'] = true;
                        $_SESSION['id'] = $id;
                        $_SESSION['username'] = $db_username; // HANYA menyimpan username
                        
                        // Redirect ke halaman admin
                        header("Location: data_prediksi.php");
                        exit;
                    } else {
                        // Password salah
                        $login_error = "Username atau Kata Sandi salah.";
                    }
                } else {
                    // Username tidak ditemukan
                    $login_error = "Username atau Kata Sandi salah.";
                }
            } else {
                $login_error = "Oops! Terjadi kesalahan pada server. Silakan coba lagi.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISKA</title>
    <link rel="stylesheet" href="assets/login_admin.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="login">

    <header class="logo-header">
        <img src="assets/logo1.png" alt="Logo Kemenkes RSUP dr. Kariadi" class="logo-top-small" id="logo-kemenkes">
    </header>

    <div class="login-container">

        <img src="assets/logoku1.png" alt="Logo SISKA Shield" class="logo-siska-login" id="logo-siska">

        <h1 class="login-text-main">SISKA</h1>

        <p class="login-text-tagline">
            Masa Depan Sehat, Dimulai Hari Ini
        </p>

        <h1 class="login-title">Login</h1>

        <div class="login-box">
            <form action="" method="post">

                <label for="username">Username</label>
                <input type="text" id="username" name="username"> <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="********">

                <button type="submit" name="submit_login" class="btn-login">LOGIN</button>

            </form>
        </div>
    </div>

<script>
function validateForm() {
    // Ambil nilai dari input (ID disesuaikan ke 'username')
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    
    // Pesan kesalahan
    let errorMessage = '';

    // Cek apakah username kosong
    if (username === "") {
        errorMessage += "Masukkan username anda terlebih dahulu!\n";
    }

    // Cek apakah kata sandi kosong
    if (password === "") {
        errorMessage += "Masukkan kata sandi anda terlebih dahulu!\n";
    }

    // Jika ada pesan kesalahan, tampilkan alert dan batalkan pengiriman form
    if (errorMessage !== "") {
        alert(errorMessage);
        return false; // Mencegah form dikirim
    }

    // Jika semua terisi, izinkan form dikirim
    return true;
}
</script>

</body>
</html>