<?php
session_start();
include '../connection.php';

// ==========================================
// 1. CEK LOGIN (Pastikan Session ID Benar)
// ==========================================

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'klien') {
    die("Akses Ditolak! Anda bukan Klien.");
}

$nama_klien = $_SESSION['name'];
$id_klien   = $_SESSION['user_id']; 

// ==========================================
// 2. LOGIKA PENGAJUAN (DENGAN DEBUG)
// ==========================================
$pesan_sukses = "";
$pesan_error  = "";

// Cek apakah tombol ditekan
if (isset($_POST['kirim_pengajuan'])) {
    
    // --- AREA DEBUGGING (Akan muncul teks di atas layar) ---
    // echo "<pre>";
    // print_r($_POST);
    // print_r($_FILES);
    // echo "</pre>";
    // -------------------------------------------------------

    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp     = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $tanggal   = $_POST['tanggal'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Persiapan Folder Upload
    $upload_dir = "uploads/";
    
    // Cek/Buat folder secara manual jika script gagal membuatnya
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0777, true)) {
            $pesan_error = "Gagal membuat folder 'uploads/'. Silakan buat folder ini secara manual di dalam folder proyek Anda.";
        }
    }

    // Validasi File Upload Error dari PHP
    if ($_FILES['file_ktp']['error'] !== 0 || $_FILES['file_lokasi']['error'] !== 0) {
        $pesan_error = "Terjadi error saat upload file. Kemungkinan file terlalu besar (Maksimal biasanya 2MB).";
    }

    // Jika tidak ada error folder & file, lanjut proses
    if (empty($pesan_error)) {
        
        // Rename File agar unik
        $ktp_name = time() . "_KTP_" . basename($_FILES['file_ktp']['name']);
        $ktp_tmp  = $_FILES['file_ktp']['tmp_name'];

        $lokasi_name = time() . "_LOK_" . basename($_FILES['file_lokasi']['name']);
        $lokasi_tmp  = $_FILES['file_lokasi']['tmp_name'];

        // Coba Pindahkan File
        if (move_uploaded_file($ktp_tmp, $upload_dir . $ktp_name) && move_uploaded_file($lokasi_tmp, $upload_dir . $lokasi_name)) {
            
            // Simpan ke Database
            $query = "INSERT INTO pengajuan (klien_id, alamat, no_hp, tanggal_pengajuan, deskripsi_proyek, file_ktp, file_lokasi, status_pengajuan) 
                      VALUES ('$id_klien', '$alamat', '$no_hp', '$tanggal', '$deskripsi', '$ktp_name', '$lokasi_name', 'Pending')";
            
            if (mysqli_query($conn, $query)) {
                $id_pengajuan = mysqli_insert_id($conn);
                
                // --- FORMAT KODE STANDAR (SESUAI DB) ---
                // Format: #PRJ-00005 (Padding 0 di depan ID)
                $kode_pengajuan = "#PRJ-" . str_pad($id_pengajuan, 5, "0", STR_PAD_LEFT);
                
                // Simpan ke Session untuk Popup
                $_SESSION['popup_success'] = true;
                $_SESSION['kode_pengajuan'] = $kode_pengajuan;
                
                header("Location: pengajuan_klien.php");
                exit;
            } else {
                $pesan_error = "Gagal menyimpan ke database: " . mysqli_error($conn);
            }
        } else {
            $pesan_error = "Gagal memindahkan file ke folder 'uploads/'. Cek permission folder.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Klien - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: {
                            blue: '#1a237e',
                            light: '#e8eaf6',
                            accent: '#3949ab'
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body { font-family: 'Poppins', sans-serif; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c7c7c7; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #1a237e; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slide-in { animation: slideIn 0.6s ease-out forwards; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); 
        }

        .nav-link.active {
            background-color: #1a237e;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(26, 35, 126, 0.4);
        }
        .nav-link:not(.active):hover {
            background-color: #e8eaf6;
            color: #1a237e;
        }

        .custom-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .custom-input:focus {
            outline: none;
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-white shadow-xl z-20 hidden md:flex flex-col justify-between">
            <div>
                <div class="h-20 flex items-center justify-center border-b border-gray-100">
                    <a href="#" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Alkasva Logo" class="h-10 w-auto">
                        <span class="text-lg hidden md:block">Alkasva</span>
                    </a>
                </div>

                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-pen w-6"></i> Pengajuan
                    </a>
                    <a href="monitoring_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-chart-line w-6"></i> Monitoring
                    </a>
                    <a href="pembayaran_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-wallet w-6"></i> Pembayaran
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <a href="../logout.php" class="flex items-center justify-center w-full py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-red-50 hover:text-red-600 transition duration-300">
                    <i class="fa-solid fa-sign-out-alt mr-2"></i> Log Out
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto relative">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
                <button class="md:hidden text-alkasva-blue text-2xl">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h2 class="text-xl font-bold text-gray-800">Form Pengajuan Proyek</h2>
                    <p class="text-sm text-gray-500">Lengkapi data di bawah ini untuk memulai proyek baru.</p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_klien); ?></p>
                        <p class="text-xs text-alkasva-blue font-medium">Klien Project</p>
                    </div>
                    <div class="w-10 h-10 bg-alkasva-blue text-white rounded-full flex items-center justify-center font-bold text-lg shadow-md border-2 border-blue-100">
                        <?php echo strtoupper(substr($nama_klien, 0, 1)); ?>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto bg-gray-50 p-8">
                
                <?php if ($pesan_sukses): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <?php echo htmlspecialchars($pesan_sukses); ?>
                    </div>
                <?php endif; ?>
                <?php if ($pesan_error): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <?php echo htmlspecialchars($pesan_error); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-10 max-w-4xl mx-auto">
                    
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">Alamat</label>
                            <input type="text" name="alamat" required class="custom-input" placeholder="Masukkan alamat lokasi proyek...">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">Nomor Handphone</label>
                            <input type="number" name="no_hp" required class="custom-input" placeholder="Contoh: 08123456789">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">Tanggal</label>
                            <input type="date" name="tanggal" required class="custom-input text-gray-700">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">Deskripsi Proyek</label>
                            <textarea name="deskripsi" rows="4" required class="custom-input resize-none" placeholder="Jelaskan detail kebutuhan proyek Anda..."></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">File KTP</label>
                            <input type="file" name="file_ktp" required class="custom-input py-2 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-600 file:text-white hover:file:bg-gray-700" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">File Foto Lokasi dan Denah</label>
                            <input type="file" name="file_lokasi" required class="custom-input py-2 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-600 file:text-white hover:file:bg-gray-700" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <div class="bg-gray-100 p-6 rounded-xl border border-gray-200 mt-8">
                            <h3 class="font-bold text-gray-800 mb-3">Ketentuan</h3>
                            <ul class="list-disc list-inside text-sm text-gray-600 space-y-2 leading-relaxed">
                                <li>Semua File keperluan pengajuan proyek harus di upload dengan format <strong>PDF, PNG, atau JPG</strong>.</li>
                                <li>Pastikan semua form diisi dengan benar dan tidak ada pemalsuan data.</li>
                                <li>Setelah melengkapi semua form pastikan menyimpan pengajuan dengan menekan tombol simpan di bawah.</li>
                            </ul>
                        </div>

                        <div class="flex justify-end pt-6">
                            <button type="submit" name="kirim_pengajuan" class="bg-alkasva-blue text-white font-bold py-3 px-12 rounded-lg shadow-md hover:bg-blue-900 transition transform hover:scale-105">
                                Simpan Pengajuan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>

    <!-- modal popup notif kode pengajuan -->

        <?php if (isset($_SESSION['popup_success'])): ?>
        <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity duration-300">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 relative transform scale-100 transition-transform duration-300 text-center border-t-8 border-green-500">
            
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-check text-4xl text-green-600"></i>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-2">Pengajuan Berhasil!</h2>
            <p class="text-gray-500 mb-6">Data proyek Anda telah kami terima.</p>

            <div class="bg-gray-100 p-4 rounded-xl border border-gray-200 mb-8">
                <p class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">Kode Pengajuan Anda</p>
                <div class="text-3xl font-mono font-bold text-alkasva-blue tracking-wider select-all cursor-pointer relative" onclick="copyCode(this)">
                <?php echo $_SESSION['kode_pengajuan']; ?>
                </div>
                <p class="text-[10px] text-gray-400 mt-2">*Simpan kode ini untuk pengecekan status berkala</p>
            </div>

            <button onclick="closeModal()" class="w-full bg-alkasva-blue text-white font-bold py-3 rounded-lg shadow hover:bg-blue-900 transition transform hover:scale-105">
                Mengerti, Tutup
            </button>
            </div>
        </div>

        <?php unset($_SESSION['popup_success']); unset($_SESSION['kode_pengajuan']); ?>
        
        <script>
            function closeModal() {
            const modal = document.getElementById('successModal');
            modal.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => { modal.style.display = 'none'; }, 300);
            }

            // Fitur Salin Kode dengan Toast Notif
            function copyCode(element) {
            const text = element.innerText;
            navigator.clipboard.writeText(text).then(() => {
                showCopyNotif();
            });
            }

            function showCopyNotif() {
            const notif = document.createElement('div');
            notif.className = 'fixed bottom-6 right-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-slide-in z-50';
            notif.innerHTML = '<i class="fa-solid fa-check"></i> Kode berhasil disalin';
            document.body.appendChild(notif);

            setTimeout(() => {
                notif.style.opacity = '0';
                notif.style.transition = 'opacity 0.3s ease';
                setTimeout(() => notif.remove(), 300);
            }, 2000);
            }
        </script>
        <?php endif; ?>

</body>
</html>

</body>
</html>
