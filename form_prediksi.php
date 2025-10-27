<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Prediksi</title>
    <link rel="stylesheet" href="assets/form_prediksi_tanpa_login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        .error-message {
            color: #dc3545; /* Warna merah untuk teks peringatan */
            font-size: 0.85em;
            margin-top: 5px;
            display: none; /* Sembunyikan secara default */
            font-weight: 500;
        }
        .form-group.error .error-message {
            display: block; /* Tampilkan jika ada error */
        }
        /* Mengganti warna border input teks/number yang error menjadi merah */
        .form-group.error input[type="number"] {
            border: 1px solid #dc3545; /* Border merah hanya untuk input box */
        }
        /* Memastikan group radio button tidak memiliki border merah */
        .input-radio-group {
            border: none !important; /* Pastikan tidak ada border */
            padding: 0 !important;
        }
    </style>
</head>
<body>

<main class="main-content">
    <a href="halaman_awal.php" class="back-link">Kembali</a>

    <div class="header-tanpa-login-new">
        <div class="logo-container">
            <img src="assets/logoku.png" alt="Logo SISKA Shield" class="logo-form-main">
        </div>

        <h1 class="text-form-main">SISKA</h1>

        <p class="text-form-tagline">
            Masa Depan Sehat, Dimulai Hari Ini
        </p>
    </div>
        
    </div>
        <div class="detection-title-group">
            <h1 class="detection-title-main">Formulir Prediksi Risiko</h1>
            <h2 class="detection-title-sub">Kanker Serviks</h2>
        </div>
    </div>
    </main> 

<div class="form-container">
    <form action="proses_prediksi.php" method="POST" onsubmit="return validatePredictionForm(event)">
        
            <div class="form-group" id="group-jumlah_pasangan_seksual">
                <label>Berapa jumlah pasangan seksual yang Anda miliki sepanjang hidup Anda?</label>
                <div class="input-radio-group two-options-group">
                    <label class="radio-label">
                        <input type="radio" name="jumlah_pasangan_seksual" value="Tidak Ada"> Tidak Ada
                    </label>    
                    <label class="radio-label">
                        <input type="radio" name="jumlah_pasangan_seksual" value="Satu"> Satu
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="jumlah_pasangan_seksual" value="Lebih dari Satu"> Lebih dari Satu
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <div class="form-group" id="group-jumlah-persalinan">
                <label>Berapa kali Anda melahirkan?</label>
                <div class="input-radio-group two-options-group">
                    <label class="radio-label">
                        <input type="radio" name="jumlah-persalinan" value="Kurang atau sama dengan 2 kali"> Kurang atau sama dengan 2 kali
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="jumlah-persalinan" value="Lebih dari 2 kali"> Lebih dari 2 kali
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <div class="form-group" id="group-kb">
                <label>Apakah Anda pernah atau sedang menggunakan alat kontrasepsi?</label>
                <div class="input-radio-group two-options-group">
                    <label class="radio-label">
                        <input type="radio" name="riwayat_kb" value="Iya"> Iya
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="riwayat_kb" value="Tidak"> Tidak
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <div class="form-group" id="group-keluarga">
                <label>Apakah anggota keluarga Anda ada yang pernah atau sedang mengalami kanker serviks?</label>
                <div class="input-radio-group three-options-group">
                    <label class="radio-label">
                        <input type="radio" name="riwayat_keluarga" value="Iya"> Iya
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="riwayat_keluarga" value="Tidak"> Tidak
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="riwayat_keluarga" value="Tidak Tahu"> Tidak Tahu
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <div class="form-group" id="group-perdarahan">
                <label>Apakah Anda mengalami perdarahan yang tidak normal dari jalan lahir?</label>
                <small class="form-text text-muted">
                    Perdarahan tidak normal seperti perdarahan setelah berhubungan seksual, perdarahan di luar siklus menstruasi, atau perdarahan setelah menopause.
                </small>
                <div class="input-radio-group two-options-group">
                    <label class="radio-label">
                        <input type="radio" name="perdarahan_abnormal" value="Iya"> Iya
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="perdarahan_abnormal" value="Tidak"> Tidak
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <div class="form-group" id="group-keputihan">
                <label>Apakah Anda mengalami masalah keputihan yang tidak normal?</label>
                <small class="form-text text-muted">
                    Keputihan tidak normal seperti keputihan berlebihan, warna dan bau tidak biasa bahkan gatal.
                </small>
                <div class="input-radio-group two-options-group">
                    <label class="radio-label">
                        <input type="radio" name="keputihan_abnormal" value="Iya"> Iya
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="keputihan_abnormal" value="Tidak"> Tidak
                    </label>
                </div>
                <span class="error-message">Mohon diisi.</span>
            </div>

            <button type="submit" class="submit-button">KIRIM</button>
        </form>
    </div>
</main>

<script>
    // --- FUNGSI VALIDASI INLINE ---
    function validatePredictionForm(event) {
        // Daftar semua ID group form yang perlu divalidasi
        const formGroups = [
            // PERBAIKAN DI SINI: Sesuaikan ID dengan yang ada di HTML Anda.
            'group-jumlah_pasangan_seksual', // ID yang BENAR
            'group-jumlah-persalinan',       // ID yang BENAR
            
            // ID grup form lainnya
            'group-kb', 
            'group-keluarga', 
            'group-perdarahan', 
            'group-keputihan'
            
            // 'group-pernikahan', 'group-hubungan-seksual', 'group-pasangan-seksual', 'group-persalinan' (ID lama, tidak ada di HTML)
        ];

        let isValid = true; // Anggapan awal form valid

        // Bersihkan semua kelas error dari submit sebelumnya
        formGroups.forEach(id => {
            const group = document.getElementById(id);
            if (group) {
                group.classList.remove('error');
            }
        });

        // Loop melalui setiap grup untuk melakukan validasi
        formGroups.forEach(id => {
            const group = document.getElementById(id);
            if (!group) return; 

            // Cek apakah ini grup radio button (jumlah_pasangan_seksual dan jumlah-persalinan adalah radio)
            const radioGroupElements = group.querySelectorAll('input[type="radio"]');
            
            let isFieldFilled = true;

            if (radioGroupElements.length > 0) {
                // Validasi untuk radio button group
                let isRadioChecked = false;
                radioGroupElements.forEach(radio => {
                    if (radio.checked) {
                        isRadioChecked = true;
                    }
                });
                if (!isRadioChecked) {
                    isFieldFilled = false;
                }
            } else {
                // Logika validasi untuk input number/text (yang tidak ada di form ini, tapi untuk amannya)
                const inputElement = group.querySelector('input[type="number"], input[type="text"]');
                if (inputElement && (inputElement.value.trim() === '' || isNaN(inputElement.value))) {
                     isFieldFilled = false;
                }
            }

            // Jika field tidak terisi, tampilkan error dan set isValid = false
            if (!isFieldFilled) {
                group.classList.add('error');
                isValid = false;
            }
        });

        // Jika form tidak valid, cegah pengiriman form
        if (!isValid) {
            event.preventDefault(); 
            // Opsional: Scroll ke elemen error pertama
            const firstError = document.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
        
        return isValid; 
    }    
    // --- FUNGSI UNTUK MENGATUR WARNA ACTIVE DAN MENGHAPUS ERROR ---
    document.addEventListener('DOMContentLoaded', () => {
        
        function updateRadioActiveClass(input) {
            const name = input.name;
            const groupInputs = document.querySelectorAll(`input[name="${name}"]`);
            
            // Hapus kelas 'active' dari semua label di grup yang sama
            groupInputs.forEach(groupInput => {
                const parentLabel = groupInput.closest('.radio-label');
                if (parentLabel) {
                    parentLabel.classList.remove('active'); 
                }
            });
            
            // Tambahkan kelas 'active' HANYA pada label yang sedang diceklis
            if (input.checked) {
                input.closest('.radio-label').classList.add('active');
            }

            // Hapus kelas error dari form-group saat radio dipilih
            const formGroup = input.closest('.form-group');
            if (formGroup) {
                formGroup.classList.remove('error');
            }
        }

        const radioInputs = document.querySelectorAll('.radio-label input[type="radio"]');
        
        radioInputs.forEach(input => {
            // Pasang listener untuk mengupdate tampilan active saat dipilih
            input.addEventListener('change', () => {
                updateRadioActiveClass(input);
            });

            // Inisialisasi tampilan active jika input sudah checked
            if (input.checked) {
                updateRadioActiveClass(input);
            }
        });

        // Hapus kelas error saat input teks/number mulai diisi
        const numberInputs = document.querySelectorAll('input[type="number"], input[type="text"]');
        numberInputs.forEach(input => {
            input.addEventListener('input', () => {
                // Hapus kelas error jika input sudah terisi (lebih dari spasi)
                if (input.value.trim() !== '') {
                    input.closest('.form-group').classList.remove('error');
                }
            });
        });
    });
</script>

</body>
</html>