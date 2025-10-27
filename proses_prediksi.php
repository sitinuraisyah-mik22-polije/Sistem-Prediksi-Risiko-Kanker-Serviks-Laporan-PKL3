<?php
/**
 * Skrip Prediksi Kanker Serviks
 * Implementasi Rules Klasifikasi Berbasis Logika Pohon Keputusan (Mirip J48)
 * Aturan dikembangkan berdasarkan asumsi kriteria risiko dari data set.
 */

// 1. SERTAKAN FILE KONFIGURASI DAN KONEKSI DATABASE
include 'config.php'; 


// Pastikan skrip ini hanya dapat diakses melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. PENGAMBILAN DAN NORMALISASI DATA DARI FORMULIR ---

    // A. Mengambil nilai atribut dari Radio Buttons yang tersedia di form
    $jml_ps_seksual_str    = $_POST['jumlah_pasangan_seksual'] ?? 'Tidak Ada';
    $jml_persalinan_str    = $_POST['jumlah-persalinan'] ?? 'Kurang atau sama dengan 2 kali';
    $riwayat_kb            = $_POST['riwayat_kb'] ?? 'Tidak';
    $riwayat_keluarga      = $_POST['riwayat_keluarga'] ?? 'Tidak Tahu';
    $perdarahan_abnormal   = $_POST['perdarahan_abnormal'] ?? 'Tidak';
    $keputihan_abnormal    = $_POST['keputihan_abnormal'] ?? 'Tidak';

    // B. Normalisasi Input (Konversi string ke nilai sederhana untuk logika)

    // Normalisasi Jumlah Pasangan Seksual:
    // 0 = Tidak Ada, 1 = Satu, 2 = Lebih dari Satu
    $jml_ps_seksual = match ($jml_ps_seksual_str) {
        'Tidak Ada' => 0,
        'Satu'      => 1,
        'Lebih dari Satu' => 2,
        default     => 0,
    };

    // Normalisasi Jumlah Persalinan:
    // 0 = Kurang atau sama dengan 2 kali, 1 = Lebih dari 2 kali
    $jml_persalinan = ($jml_persalinan_str === 'Lebih dari 2 kali') ? 1 : 0;

    // Normalisasi Atribut Biner (Riwayat KB, Perdarahan, Keputihan)
    $kb_pakai     = ($riwayat_kb === 'Iya') ? 'Iya' : 'Tidak';
    $p_abnormal   = ($perdarahan_abnormal === 'Iya') ? 'Iya' : 'Tidak';
    $k_abnormal   = ($keputihan_abnormal === 'Iya') ? 'Iya' : 'Tidak';
    
    // Riwayat Keluarga tetap string: Tidak, Tidak Tahu, Iya

    // --- 2. FUNGSI KLASIFIKASI BERBASIS RULES J48 ---

    /**
     * Melakukan klasifikasi berdasarkan serangkaian Rules (Pohon Keputusan).
     * @return bool True jika Berisiko Tinggi, False jika Berisiko Rendah.
     */
    function klasifikasi_risiko(
        $p_abnormal, 
        $jml_ps_seksual, 
        $k_abnormal, 
        $jml_persalinan, 
        $kb_pakai, 
        $riwayat_keluarga
    ): bool {
        
        // ... (Logika Klasifikasi Anda) ...
        if ($p_abnormal === 'Iya') {
            return true;
        } 
        if ($k_abnormal === 'Iya') {
            if ($jml_ps_seksual >= 1) { 
                return true; 
            } else {
                return false;
            }
        }
        if ($jml_ps_seksual >= 2) {
             return true; 
        }
        if ($kb_pakai === 'Iya') {
            if ($riwayat_keluarga === 'Iya') {
                return true;
            } else {
                if ($jml_persalinan === 1) {
                    return true;
                }
            }
        }
        return false;
    }

    // --- 3. PROSES PREDIKSI ---
    
    $risiko_tinggi = klasifikasi_risiko(
        $p_abnormal, 
        $jml_ps_seksual, 
        $k_abnormal, 
        $jml_persalinan, 
        $kb_pakai, 
        $riwayat_keluarga
    );

    // Tentukan Hasil Prediksi dalam bentuk teks
    $hasil_prediksi = $risiko_tinggi ? "BERISIKO TINGGI" : "BERISIKO RENDAH";


    // 3.5. PENYIMPANAN DATA KE DATABASE
    
    // Query INSERT: Ada 7 kolom yang diisi dari PHP. Kolom tanggal_prediksi/waktu_input diisi otomatis oleh DB.
    $stmt = $conn->prepare("INSERT INTO prediksi (jml_pasangan_seksual, jml_persalinan, riwayat_kb, riwayat_keluarga, perdarahan_abnormal, keputihan_abnormal, hasil_prediksi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // Binding parameters: sssssss (7 string)
    // Menggunakan nilai string asli dari form untuk memudahkan pembacaan di admin
    $stmt->bind_param("sssssss", 
        $jml_ps_seksual_str, 
        $jml_persalinan_str, 
        $riwayat_kb, 
        $riwayat_keluarga, 
        $perdarahan_abnormal, 
        $keputihan_abnormal, 
        $hasil_prediksi
    );

    $stmt->execute();
    
    $stmt->close();
    $conn->close(); // Tutup koneksi setelah selesai berinteraksi dengan database

    // --- 4. PENENTUAN HASIL DAN PENGALIHAN HALAMAN (REDIRECT) ---
    
    if ($risiko_tinggi) {
        // Pengalihan ke halaman hasil risiko tinggi
        header("Location: hasil_tinggi.php");
        exit();
    } else {
        // Pengalihan ke halaman hasil risiko rendah
        header("Location: hasil_rendah.php");
        exit();
    }

} else {
    // Pengalihan jika diakses langsung tanpa submit formulir
    header("Location: form_prediksi.php");
    exit();
}

?>