<?php
/**
 * File: data_prediksi.php
 * Halaman Administrasi untuk menampilkan dan memfilter data prediksi yang telah tersimpan.
 */

// =======================================================
// INTI: MEMULAI SESI
// Wajib ada di setiap halaman yang menggunakan $_SESSION
// =======================================================
session_start();

// Sertakan file konfigurasi dan koneksi
include 'config.php';

// =======================================================
// KEAMANAN: Cek apakah user sudah login
// =======================================================
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login_admin.php");
    exit;
}


// =======================================================
// LOGIKA LOGOUT
// =======================================================
if (isset($_POST['logout'])) {
    // Logika Pembersihan Sesi
    session_unset(); // Hapus semua variabel sesi
    session_destroy(); // Hancurkan sesi
    
    // Redirect ke halaman login_admin.php
    header("Location: login_admin.php");
    exit; 
}


// =======================================================
// LOGIKA PENGAMBILAN DATA DARI DATABASE
// =======================================================

// A. Ambil filter tanggal dari GET, gunakan nilai default jika tidak ada
$today = date('Y-m-d'); // Tanggal hari ini, selalu mutakhir

// Jika filter tanggal (start_date atau end_date) ada di URL (setelah user klik "Tampilkan")
if (isset($_GET['start_date']) && isset($_GET['end_date'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];
} else {
    // Jika tidak ada filter di URL (pengguna baru masuk/refresh)
    // KEDUA TANGGAL disetel ke HARI INI (sesuai permintaan)
    $start_date = $today; 
    $end_date = $today; 
}


// Pastikan tanggal valid (perbaikan minor)
if (!strtotime($start_date) || !strtotime($end_date)) {
    // Jika tanggal tidak valid, gunakan default hari ini
    $start_date = $today;
    $end_date = $today;
}

// B. Query ke database dengan filter tanggal
// Catatan: Jika 'tanggal_prediksi' bertipe TIMESTAMP, ia mencakup waktu.
// Query ini akan mengambil data DARI awal hari 'start_date' hingga akhir hari 'end_date'.
$sql = "SELECT tanggal_prediksi, jml_pasangan_seksual, jml_persalinan, riwayat_kb, riwayat_keluarga, perdarahan_abnormal, keputihan_abnormal, hasil_prediksi 
        FROM prediksi 
        WHERE DATE(tanggal_prediksi) BETWEEN ? AND ? 
        ORDER BY tanggal_prediksi ASC";

// Inisialisasi data array
$prediction_data_php = [];

// Tambahkan penanganan error sederhana
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ss", $start_date, $end_date);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        $no = 1;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Ambil data dan tambahkan nomor urut di awal
                $prediction_data_php[] = [
                    $no++,
                    $row['tanggal_prediksi'],
                    $row['jml_pasangan_seksual'],
                    $row['jml_persalinan'], 
                    $row['riwayat_kb'],
                    $row['riwayat_keluarga'],
                    $row['perdarahan_abnormal'],
                    $row['keputihan_abnormal'],
                    $row['hasil_prediksi']
                ];
            }
        }
    } else {
        // Handle error eksekusi
        // echo "ERROR: Could not execute query: " . $stmt->error;
    }
    $stmt->close();
} else {
    // Handle error prepare
    // echo "ERROR: Could not prepare statement: " . $conn->error;
}

$conn->close(); // Tutup koneksi setelah selesai mengambil data

// Encode data menjadi format JSON untuk digunakan oleh JavaScript DataTables
$prediction_data_json = json_encode($prediction_data_php);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin SISKA - Data Prediksi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Pastikan file data_prediksi.css tersedia -->
    <link rel="stylesheet" href="assets/data_prediksi.css"> 
    
    <!-- CSS DataTables & ColReorder -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/colreorder/1.6.2/css/colReorder.dataTables.min.css">
    
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    </head>
<body>

    <div class="header-main">
        <div class="header-left-group">
            <!-- Asumsi assets/logoku1.png dan assets/logo1.png ada -->
            <img src="assets/logoku1.png" alt="Logo Aplikasi" class="app-logo-header">
            <img src="assets/logo1.png" alt="Logo Kemenkes" class="kemenkes-logo">
        </div>
        
        <div class="header-title">
            <h2>Data Prediksi Risiko Kanker Serviks</h2>
        </div>
        
        <div class="header-right">
            <!-- Form Logout (Sudah benar menggunakan POST) -->
            <form method="POST" action=""> 
                <button type="submit" name="logout" class="btn btn-logout">
                    Keluar <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
    
    <div class="content-wrapper">

        <div class="filter-controls">
            <form action="data_prediksi.php" method="GET" class="filter-form">
                <label for="start_date">Dari Tanggal:</label>
                <input type="date" id="start_date" name="start_date" 
                        value="<?php echo htmlspecialchars($start_date); ?>" required> 
                
                <label for="end_date">Sampai Tanggal:</label>
                <input type="date" id="end_date" name="end_date" 
                        value="<?php echo htmlspecialchars($end_date); ?>" required> 
                
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                
                <button class="btn btn-export" onclick="exportData()" type="button">
                    Ekspor Excel
                </button>
            </form>
        </div>

        <div class="table-container">
            <div class="table-wrapper">
                <table id="prediction-table" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th> 
                            <th>Tanggal Prediksi</th> 
                            <th>Jml Pasangan Seksual</th> 
                            <th>Jml Persalinan</th> 
                            <th>Riwayat KB</th> 
                            <th>Riwayat Keluarga</th> 
                            <th>Perdarahan Abnormal</th> 
                            <th>Keputihan Abnormal</th> 
                            <th>Hasil Prediksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
<!-- JQuery, DataTables, dan SheetJS (sudah benar) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        // Variabel global dari PHP (Ditambahkan htmlspecialchars untuk keamanan XSS)
        const startDate = '<?php echo htmlspecialchars($start_date); ?>';
        const endDate = '<?php echo htmlspecialchars($end_date); ?>';
        // Data dari database yang di-encode oleh PHP
        const predictionData = <?php echo $prediction_data_json; ?>; 
        
        let dataTableInstance;

        $(document).ready(function() {
            
            // --- 1. Inisialisasi DataTables ---
            dataTableInstance = $('#prediction-table').DataTable({
                "data": predictionData, // Menggunakan data dari database
                "dom": 't', // Hanya menampilkan tabel
                "language": {
                    "search": "", // Hapus teks di search box
                    "lengthMenu": "",
                    "info": "",
                    "infoEmpty": "",
                    "infoFiltered": "",
                    "zeroRecords": "Tidak ada data yang cocok ditemukan",
                    "paginate": {
                        "previous": "", // Hapus teks di tombol previous
                        "next": ""      // Hapus teks di tombol next
                    }
                },
                "paging": false,    // Nonaktifkan pagination
                "searching": false,  // Nonaktifkan searching
                "info": false,      // Nonaktifkan info data
                "lengthChange": false, // Nonaktifkan pilihan jumlah baris
                "order": [], // Nonaktifkan order default
                "columnDefs": [
                    { 
                        "orderable": false, 
                        "targets": [0] // Kolom No tidak bisa di-sort
                    }, 
                    { 
                        "orderable": true, 
                        "targets": [1] // Kolom Tanggal Prediksi bisa di-sort
                    },
                    { 
                        "orderable": false, 
                        "targets": [2, 3, 4, 5, 6, 7] // Kolom atribut lainnya tidak bisa di-sort
                    }, 
                    { 
                        "searchable": false, 
                        "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8] // Semua kolom tidak perlu dicari jika searching nonaktif
                    },
                    { 
                        "targets": [8], 
                        "render": function(data, type, row) {
                            if (type === 'display') {
                                // Menggunakan .toUpperCase() untuk memastikan konsistensi dengan format database
                                if (data && data.toUpperCase().includes("TINGGI")) { // Tambahkan cek null/undefined
                                    return `<span class="result-positive">${data}</span>`;
                                } else if (data) { // Cek jika data ada
                                    return `<span class="result-negative">${data}</span>`;
                                }
                                return data;
                            }
                            return data; 
                        }
                    }
                ]
            });
        });


        // Fungsi untuk Ekspor Data ke Excel (Menggunakan SheetJS)
        window.exportData = function() {
            if (!dataTableInstance) {
                console.error("DataTables belum diinisialisasi.");
                return;
            }

            // Dapatkan header tabel yang sudah diperbarui
            const exportHeaders = [];
            $('#prediction-table thead th').each(function() {
                exportHeaders.push($(this).text());
            });

            // Data yang diekspor adalah data yang sudah diambil, difilter, dan diberi nomor urut oleh PHP
            let exportDataArray = [exportHeaders].concat(predictionData); 

            const ws = XLSX.utils.aoa_to_sheet(exportDataArray);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Data Prediksi");

            // Menggunakan variabel tanggal yang sudah difilter oleh PHP
            const fileName = `Data_Prediksi_Serviks_${startDate}_to_${endDate}.xlsx`; 
            XLSX.writeFile(wb, fileName);
            
            console.log(`Data berhasil diekspor ke ${fileName}`);
        };
    </script>
</body>
</html>