<?php
/**
 * File: generate_hash.php
 * Script utilitas untuk menghasilkan hash password yang aman.
 * JANGAN biarkan file ini di lingkungan produksi!
 */

// Ganti nilai ini dengan password yang ingin Anda gunakan untuk login admin.
$plain_password = "cewekcantik"; // <-- GANTI INI!

// Menggunakan PASSWORD_BCRYPT adalah standar yang sangat aman.
$hashed_password = password_hash($plain_password, PASSWORD_BCRYPT);

echo "<h2>Hasil Hash Password untuk: " . htmlspecialchars($plain_password) . "</h2>";
echo "<p>Salin hash di bawah ini dan masukkan ke kolom 'password' di tabel 'admin_users' Anda:</p>";
echo "<strong>" . htmlspecialchars($hashed_password) . "</strong>";

// Contoh: Jika password Anda adalah 'siskakeren', Anda akan menyalin hash yang muncul.

?>
