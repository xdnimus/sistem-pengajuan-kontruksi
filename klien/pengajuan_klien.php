<?php
session_start();
include '../connection.php';

// ==========================================
// 1. CEK LOGIN & KEAMANAN
// ==========================================

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'klien') {
    header("Location: ../index.php");
    exit;
}

$nama_klien = $_SESSION['name'];
$id_klien   = $_SESSION['user_id']; 

// ==========================================
// 2. LOGIKA PENGAJUAN
// ==========================================
$pesan_sukses = "";
$pesan_error  = "";

if (isset($_POST['kirim_pengajuan'])) {

    // --- SANITASI INPUT ---
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal   = $_POST['tanggal'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    
    $luas_tanah    = (int) $_POST['luas_tanah'];
    $luas_bangunan = (int) $_POST['luas_bangunan'];
    
    // Bersihkan format Rupiah (hanya ambil angka untuk database)
    $budget_raw      = $_POST['estimasi_budget'];
    $estimasi_budget = preg_replace('/[^0-9]/', '', $budget_raw);

    // --- PERSIAPAN UPLOAD ---
    $upload_dir = "uploads/"; 
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    // Fungsi Cek File Aman
    function cekFileAman($file) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        $file_name   = $file['name'];
        $file_size   = $file['size'];
        $file_ext    = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_ext)) {
            return "Format file tidak valid. Gunakan PDF, JPG, atau PNG.";
        }
        if ($file_size > 5 * 1024 * 1024) { // 5MB
            return "Ukuran file terlalu besar (Maksimal 5MB).";
        }
        return "OK";
    }

    // Cek File KTP & Lokasi
    $cek_ktp    = cekFileAman($_FILES['file_ktp']);
    $cek_lokasi = cekFileAman($_FILES['file_lokasi']);

    if ($cek_ktp !== "OK") {
        $pesan_error = "File KTP: " . $cek_ktp;
    } elseif ($cek_lokasi !== "OK") {
        $pesan_error = "File Lokasi: " . $cek_lokasi;
    } 
    
    // Jika Aman, Proses Upload & Insert
    if (empty($pesan_error)) {
        
        $file_ktp = time() . "_KTP_" . uniqid() . "." . pathinfo($_FILES['file_ktp']['name'], PATHINFO_EXTENSION);
        $file_lok    = time() . "_LOK_" . uniqid() . "." . pathinfo($_FILES['file_lokasi']['name'], PATHINFO_EXTENSION);

        if (move_uploaded_file($_FILES['file_ktp']['tmp_name'], $upload_dir . $file_ktp) && 
            move_uploaded_file($_FILES['file_lokasi']['tmp_name'], $upload_dir . $file_lok)) {
            
            $query = "INSERT INTO pengajuan (klien_id, alamat, kategori_proyek, luas_tanah, luas_bangunan, estimasi_budget, tanggal_pengajuan, deskripsi_proyek, file_ktp, file_lokasi, status_pengajuan) 
                      VALUES ('$id_klien', '$alamat', '$kategori', '$luas_tanah', '$luas_bangunan', '$estimasi_budget', '$tanggal', '$deskripsi', '$file_ktp', '$file_lok', 'Pending')";
            
            if (mysqli_query($conn, $query)) {
                $id_pengajuan = mysqli_insert_id($conn);
                $kode_pengajuan = "#PRJ-" . str_pad($id_pengajuan, 5, "0", STR_PAD_LEFT);
                
                $_SESSION['popup_success'] = true;
                $_SESSION['kode_pengajuan'] = $kode_pengajuan;
                
                header("Location: pengajuan_klien.php");
                exit;
            } else {
                $pesan_error = "Database Error: " . mysqli_error($conn);
            }
        } else {
            $pesan_error = "Gagal mengupload file ke server.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Proyek - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { alkasva: { blue: '#1a237e', light: '#e8eaf6' } },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        .custom-input {
            width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db;
            border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease;
        }
        .custom-input:focus {
            outline: none; border-color: #1a237e; box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }
        /* Style untuk file input custom */
        input[type=file]::file-selector-button {
            margin-right: 10px; border: none; background: #1a237e;
            padding: 8px 12px; border-radius: 6px; color: #fff; cursor: pointer; transition: background .2s ease-in-out;
        }
        input[type=file]::file-selector-button:hover { background: #0d47a1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-64 bg-white shadow-xl z-40 hidden md:flex flex-col justify-between absolute md:relative h-full">
            <div>
                <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">
                    <a href="#" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Logo" class="h-10 w-auto">
                        <span class="text-lg font-bold text-alkasva-blue">Alkasva</span>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium bg-alkasva-blue text-white shadow-md transition-colors">
                        <i class="fa-solid fa-file-pen w-6"></i> Pengajuan
                    </a>
                    <a href="monitoring_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fa-solid fa-chart-line w-6"></i> Monitoring
                    </a>
                    <a href="pembayaran_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fa-solid fa-wallet w-6"></i> Pembayaran
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-gray-100">
                <a href="../logout.php" class="flex items-center justify-center w-full py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-red-50 hover:text-red-600 transition">
                    <i class="fa-solid fa-sign-out-alt mr-2"></i> Log Out
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto relative">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Pengajuan Proyek</h2>
                    <p class="hidden md:block text-sm text-gray-500">Isi detail kebutuhan proyek Anda</p>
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

            <div class="flex-1 overflow-y-auto bg-gray-50 p-6 md:p-8">
                
                <?php if ($pesan_error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-sm flex items-start gap-3">
                        <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                        <div>
                            <p class="font-bold">Gagal Menyimpan</p>
                            <p class="text-sm"><?php echo htmlspecialchars($pesan_error); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 max-w-5xl mx-auto">
                    
                    <div class="p-6 md:p-8 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <i class="fa-regular fa-pen-to-square text-alkasva-blue"></i> Formulir Data Proyek
                        </h3>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                        
                        <div>
                            <div class="flex justify-between items-end mb-2">
                                <label class="block text-gray-700 font-bold ml-1 text-sm md:text-base">Alamat Lengkap Proyek</label>
                                <a href="http://maps.google.com" target="_blank" class="text-xs text-sm md:text-base text-alkasva-blue font-semibold hover:underline bg-blue-50 px-2 py-1 rounded">
                                    <i class="fa-solid fa-map-location-dot"></i> Buka Maps
                                </a>
                            </div>
                            <textarea name="alamat" rows="2" required class="custom-input resize-none" placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan..."></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm md:text-base font-bold mb-2 ml-1">Kategori Proyek</label>
                                <div class="relative ">
                                    <select name="kategori" required class="custom-input appearance-none cursor-pointer">
                                        <option value="" disabled selected>Pilih Kategori...</option>
                                        <optgroup label="Hunian">
                                            <option value="Rumah Tinggal">Rumah Tinggal</option>
                                            <option value="Perumahan / Cluster">Perumahan / Cluster</option>
                                        </optgroup>
                                        <optgroup label="Komersial & Umum">
                                            <option value="Ruko / Komersial">Ruko / Komersial</option>
                                            <option value="Gedung Kantor">Gedung Kantor</option>
                                            <option value="Fasilitas Umum">Fasilitas Umum</option>
                                        </optgroup>
                                        <option value="Renovasi Bangunan">Renovasi Bangunan</option>
                                        <option value="Desain Interior">Desain Interior</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <div class="text-sm md:text-base absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                        <i class="fa-solid fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm md:text-base font-bold mb-2 ml-1">Tanggal Pengajuan</label>
                                <input type="date" name="tanggal" required class="custom-input" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>

                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-300 pb-2">Detail Teknis</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2 text-sm">Luas Tanah</label>
                                    <div class="relative">
                                        <input type="number" name="luas_tanah" required placeholder="0" class="custom-input pr-10">
                                        <span class="absolute right-3 top-2.5 text-gray-500 text-sm font-bold">m²</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2 text-sm">Luas Bangunan</label>
                                    <div class="relative">
                                        <input type="number" name="luas_bangunan" required placeholder="0" class="custom-input pr-10">
                                        <span class="absolute right-3 top-2.5 text-gray-500 text-sm font-bold">m²</span>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">*Estimasi awal</p>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2 text-sm">Estimasi Budget</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2.5 text-gray-700 font-bold text-sm">Rp</span>
                                        <input type="text" id="budgetInput" name="estimasi_budget" required placeholder="0" class="custom-input pl-10" onkeyup="formatRupiah(this)">
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">*Otomatis diformat</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2 ml-1">Deskripsi & Keinginan Khusus</label>
                            <textarea name="deskripsi" rows="4" required class="custom-input resize-none" placeholder="Jelaskan detail ruangan, gaya desain (minimalis/klasik), atau kebutuhan khusus lainnya..."></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition">
                                <div class="mb-3"><i class="fa-solid fa-id-card text-3xl text-gray-400"></i></div>
                                <label class="block text-gray-700 font-bold mb-2">Upload KTP</label>
                                <input type="file" name="file_ktp" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100" accept=".pdf,.jpg,.png,.jpeg">
                                <p class="text-[10px] text-gray-400 mt-2">Maks. 5MB (PDF/JPG)</p>
                            </div>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition">
                                <div class="mb-3"><i class="fa-solid fa-map text-3xl text-gray-400"></i></div>
                                <label class="block text-gray-700 font-bold mb-2">Foto Lokasi / Denah</label>
                                <input type="file" name="file_lokasi" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100" accept=".pdf,.jpg,.png,.jpeg">
                                <p class="text-[10px] text-gray-400 mt-2">Maks. 5MB (PDF/JPG)</p>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit" name="kirim_pengajuan" class="bg-alkasva-blue text-white mx-auto font-bold py-3 px-12 rounded-lg shadow-lg hover:bg-blue-900 transition transform hover:-translate-y-1">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pengajuan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>

    <?php if (isset($_SESSION['popup_success'])): ?>
    <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 relative transform scale-100 transition-transform duration-300 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                <i class="fa-solid fa-check text-4xl text-green-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Berhasil!</h2>
            <p class="text-gray-500 mb-6">Pengajuan proyek Anda telah kami terima.</p>
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6">
                <p class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">Kode Pengajuan</p>
                <div class="text-3xl font-mono font-bold text-alkasva-blue tracking-wider cursor-pointer" onclick="copyCode(this)">
                    <?php echo $_SESSION['kode_pengajuan']; ?>
                </div>
            </div>
            <button onclick="closeModal()" class="w-full bg-alkasva-blue text-white font-bold py-3 rounded-lg hover:bg-blue-900 transition">Tutup</button>
        </div>
    </div>
    <?php unset($_SESSION['popup_success']); unset($_SESSION['kode_pengajuan']); ?>
    <?php endif; ?>

    <script>
        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Script Format Rupiah
        function formatRupiah(angka) {
            var number_string = angka.value.replace(/[^,\d]/g, '').toString(),
                split   = number_string.split(','),
                sisa    = split[0].length % 3,
                rupiah  = split[0].substr(0, sisa),
                ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            angka.value = rupiah;
        }

        // Copy Code Script
        function copyCode(element) {
            navigator.clipboard.writeText(element.innerText);
            alert("Kode berhasil disalin!");
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
            }
        }
    </script>

</body>
</html>