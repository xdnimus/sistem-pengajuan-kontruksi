<?php
session_start();
include '../connection.php';
// Cek Login & Role (Pastikan user adalah Tim Proyek)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    header("Location: ../index.php");
    exit;
}

$nama_tim = $_SESSION['name'] ?? 'Anggota Tim';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Tim Proyek - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: {
                            blue: '#1a237e',
                            purple: '#7c3aed',
                            teal: '#14b8a6',
                            light: '#e8eaf6'
                        }
                    },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        
        .nav-link.active {
            background: linear-gradient(to right, #1a237e, #7c3aed);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(124, 58, 237, 0.4);
        }
        .nav-link:not(.active):hover {
            background-color: #f3f4f6;
            color: #1a237e;
        }

        /* Custom File Input */
        .file-upload-box {
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
        }
        .file-upload-box:hover {
            border-color: #7c3aed;
            background-color: #f5f3ff;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-64 bg-white shadow-xl z-40 hidden md:flex flex-col justify-between absolute md:relative h-full">
            <div>
                <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">
                    <a href="dashboard_tim.php" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Logo" class="h-8 w-auto"> 
                        <span class="text-sm md:text-lg whitespace-nowrap">Admin Panel</span>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-alkasva-blue/5 to-alkasva-purple/5">
                    <h3 class="text-xs font-bold text-alkasva-blue uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-compass"></i> Menu Navigasi
                    </h3>
                    <p class="text-xs text-gray-500">Kelola proyek Anda</p>
                </div>

                <nav class="mt-2 px-4 space-y-2">
                    <a href="dashboard_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="input_data_tim.php" class="nav-link active flex items-center px-4 py-3 rounded-xl font-medium transition-colors">
                        <i class="fa-solid fa-pen-to-square w-6"></i> Input Data
                    </a>
                    <a href="laporan_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-contract w-6"></i> Laporan
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <a href="../logout.php" class="flex items-center justify-center w-full py-2.5 bg-red-50 text-red-600 font-semibold rounded-xl hover:bg-red-100 transition duration-300">
                    <i class="fa-solid fa-sign-out-alt mr-2"></i> Log Out
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto relative bg-gray-50">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Input Data Proyek</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Kelola Desain, RAB, dan Progress Mingguan</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_tim); ?></p>
                        <p class="text-xs text-purple-600 font-medium">Tim Teknis</p>
                    </div>
                    
                </div>
            </header>

            <div class="p-8 max-w-5xl mx-auto">
                
                <div class="flex space-x-4 mb-8 bg-white p-1 rounded-xl shadow-sm border border-gray-100 w-fit">
                    <button onclick="switchTab('desain')" id="btn-desain" class="px-6 py-2.5 rounded-lg font-bold text-sm transition-all shadow-md bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white">
                        <i class="fa-solid fa-layer-group mr-2"></i> Input Desain & RAB
                    </button>
                    <button onclick="switchTab('progress')" id="btn-progress" class="px-6 py-2.5 rounded-lg font-bold text-sm transition-all text-gray-500 hover:bg-gray-50 hover:text-alkasva-blue">
                        <i class="fa-solid fa-chart-pie mr-2"></i> Update Progress
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden relative min-h-[500px]">
                    
                    <div class="h-1.5 w-full bg-gradient-to-r from-alkasva-blue via-alkasva-purple to-alkasva-teal"></div>

                    <div class="p-8 md:p-10">

                        <div id="tab-desain" class="animate-fade-in block">
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Upload Dokumen Proyek</h3>
                            
                            <form action="proses_upload_tim.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                                
                                                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Proyek</label>
                                            <div class="relative group">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-alkasva-blue">
                                                    <i class="fa-solid fa-building-circle-check"></i>
                                                </div>
                                                <select name="id_pengajuan" required 
                                                class="w-full pl-11 pr-10 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition cursor-pointer font-medium text-gray-700 appearance-none">
                                                <option value="" disabled selected>-- Pilih Proyek Aktif --</option>
                                                <?php
                                                
                                                // PERBAIKAN: Menggunakan JOIN ke tabel 'klien' karena tabel 'pengajuan' tidak punya kolom 'nama_proyek'
                                                // Kita ambil Nama Klien dan Alamat sebagai identitas proyek
                                                $query = "SELECT p.id_pengajuan, p.alamat, k.nama_klien 
                                                        FROM pengajuan p
                                                        JOIN klien k ON p.klien_id = k.klien_id
                                                        WHERE p.status_pengajuan != 'Ditolak' 
                                                        ORDER BY p.tanggal_pengajuan DESC"; // Urutkan dari proyek terbaru

                                                $result = mysqli_query($conn, $query);

                                                // Cek jika query berhasil
                                                if ($result) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        // Format Tampilan: "Nama Klien - Alamat Proyek (#ID)"
                                                        // Contoh: "Budi Santoso - Jl. Merdeka No. 10 (#15)"
                                                        $label = htmlspecialchars($row['nama_klien']) . " - " . htmlspecialchars(substr($row['alamat'], 0, 30)) . "...";
                                                        
                                                        echo '<option value="' . $row['id_pengajuan'] . '">' . $label . ' (#' . $row['id_pengajuan'] . ')</option>';
                                                    }
                                                } else {
                                                    // Fallback jika query error (untuk debugging)
                                                    echo '<option disabled>Error memuat data: ' . mysqli_error($conn) . '</option>';
                                                }
                                                ?>
                                            </select>
                                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                                </div>
                                            </div>
                                        </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">File Desain (PDF/JPG)</label>
                                        <input type="file" name="file_desain" id="file_desain" class="hidden" onchange="updateFileName(this, 'label_desain')">
                                        <label for="file_desain" id="label_desain" class="file-upload-box w-full flex flex-col items-center justify-center px-4 py-8 rounded-xl cursor-pointer text-center">
                                            <div class="w-12 h-12 bg-blue-50 text-alkasva-blue rounded-full flex items-center justify-center mb-2 text-xl">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                            <span class="text-sm font-medium text-gray-600">Klik untuk upload Desain</span>
                                            <span class="text-xs text-gray-400 mt-1">Maks. 5MB</span>
                                        </label>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">File RAB (Excel/PDF)</label>
                                        <input type="file" name="file_rab" id="file_rab" class="hidden" onchange="updateFileName(this, 'label_rab')">
                                        <label for="file_rab" id="label_rab" class="file-upload-box w-full flex flex-col items-center justify-center px-4 py-8 rounded-xl cursor-pointer text-center">
                                            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-2 text-xl">
                                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                            </div>
                                            <span class="text-sm font-medium text-gray-600">Klik untuk upload RAB</span>
                                            <span class="text-xs text-gray-400 mt-1">Maks. 5MB</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="pt-4 flex justify-end">
                                    <button type="submit" class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transition transform flex items-center gap-2">
                                        <i class="fa-solid fa-paper-plane"></i> Kirim Data
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div id="tab-progress" class="hidden animate-fade-in">
                            
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 whitespace-nowrap">Update Progress Mingguan</h3>
                                
                            </div>

                            <form action="proses_progress_tim.php" method="POST" enctype="multipart/form-data">
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12">
                                    
                                    <div class="md:col-span-2 space-y-6">
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Proyek</label>
                                            <div class="relative group">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-alkasva-blue">
                                                    <i class="fa-solid fa-building-circle-check"></i>
                                                </div>
                                                <select name="id_pengajuan" required 
                                                class="w-full pl-11 pr-10 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition cursor-pointer font-medium text-gray-700 appearance-none">
                                                <option value="" disabled selected>-- Pilih Proyek Aktif --</option>
                                                <?php
                                                
                                                // PERBAIKAN: Menggunakan JOIN ke tabel 'klien' karena tabel 'pengajuan' tidak punya kolom 'nama_proyek'
                                                // Kita ambil Nama Klien dan Alamat sebagai identitas proyek
                                                $query = "SELECT p.id_pengajuan, p.alamat, k.nama_klien 
                                                        FROM pengajuan p
                                                        JOIN klien k ON p.klien_id = k.klien_id
                                                        WHERE p.status_pengajuan != 'Ditolak' 
                                                        ORDER BY p.tanggal_pengajuan DESC"; // Urutkan dari proyek terbaru

                                                $result = mysqli_query($conn, $query);

                                                // Cek jika query berhasil
                                                if ($result) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        // Format Tampilan: "Nama Klien - Alamat Proyek (#ID)"
                                                        // Contoh: "Budi Santoso - Jl. Merdeka No. 10 (#15)"
                                                        $label = htmlspecialchars($row['nama_klien']) . " - " . htmlspecialchars(substr($row['alamat'], 0, 30)) . "...";
                                                        
                                                        echo '<option value="' . $row['id_pengajuan'] . '">' . $label . ' (#' . $row['id_pengajuan'] . ')</option>';
                                                    }
                                                } else {
                                                    // Fallback jika query error (untuk debugging)
                                                    echo '<option disabled>Error memuat data: ' . mysqli_error($conn) . '</option>';
                                                }
                                                ?>
                                            </select>
                                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Minggu Pengerjaan</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                                    <i class="fa-regular fa-calendar-days"></i>
                                                </div>
                                                <input type="text" name="minggu_ke" placeholder="Contoh: Minggu ke-4" required
                                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition font-medium">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Laporan</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                                    <i class="fa-solid fa-clock"></i>
                                                </div>
                                                <input type="date" name="tanggal" required
                                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition font-medium text-gray-600">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-3 gap-4">
                                            <div class="col-span-2">
                                                <label class="block text-sm font-bold text-gray-700 mb-2">Status Pekerjaan</label>
                                                <input type="text" name="status_progress" placeholder="Contoh: Pemasangan Atap Selesai" required
                                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 mb-2 whitespace-nowrap">Persen (%)</label>
                                                <div class="relative">
                                                    <input type="number" name="persen" min="0" max="100" placeholder="0-100" required
                                                        class="w-full pl-4 pr-8 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-alkasva-purple focus:bg-white transition font-bold text-center text-alkasva-blue">
                                                    <span class="absolute right-3 top-3.5 text-gray-400 font-bold">%</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="flex flex-col justify-between h-full bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-3">File Bukti Lapangan</label>
                                            <input type="file" name="file_pendukung" id="file_pendukung" class="hidden" onchange="updateFileName(this, 'label_pendukung')">
                                            
                                            <label for="file_pendukung" id="label_pendukung" 
                                                class="file-upload-box w-full flex flex-col items-center justify-center px-4 py-10 rounded-xl cursor-pointer text-center bg-white border-2 border-dashed border-gray-300 hover:border-alkasva-purple hover:bg-purple-50 transition group">
                                                
                                                <div class="w-14 h-14 bg-blue-50 text-alkasva-blue rounded-full flex items-center justify-center mb-3 text-xl group-hover:scale-110 transition duration-300 shadow-sm">
                                                    <i class="fa-solid fa-camera"></i>
                                                </div>
                                                <span class="text-sm font-bold text-gray-700">Upload Foto/Dokumen</span>
                                                <span class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF (Max 5MB)</span>
                                            </label>
                                        </div>

                                        <div class="mt-8">
                                            <button type="submit" 
                                                class="w-full bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.02] transition transform flex items-center justify-center gap-2 group">
                                                <span>Kirim Laporan</span>
                                                <i class="fa-solid fa-paper-plane group-hover:translate-x-1 transition"></i>
                                            </button>
                                            <p class="text-center text-xs text-gray-400 mt-3">Pastikan data sudah benar sebelum dikirim.</p>
                                        </div>

                                    </div>

                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function switchTab(tabName) {
            const btnDesain = document.getElementById('btn-desain');
            const btnProgress = document.getElementById('btn-progress');
            const tabDesain = document.getElementById('tab-desain');
            const tabProgress = document.getElementById('tab-progress');

            // Style Classes
            const activeClass = "bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white shadow-md";
            const inactiveClass = "text-gray-500 hover:bg-gray-50 hover:text-alkasva-blue";

            if(tabName === 'desain') {
                btnDesain.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + activeClass;
                btnProgress.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + inactiveClass;
                tabDesain.classList.remove('hidden');
                tabProgress.classList.add('hidden');
            } else {
                btnDesain.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + inactiveClass;
                btnProgress.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + activeClass;
                tabDesain.classList.add('hidden');
                tabProgress.classList.remove('hidden');
            }
        }

        function updateFileName(input, labelId) {
            const label = document.getElementById(labelId);
            if (input.files && input.files.length > 0) {
                // Ganti isi label dengan nama file dan icon sukses
                label.innerHTML = `
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-2 text-xl animate-bounce">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <span class="text-sm font-bold text-gray-800">${input.files[0].name}</span>
                    <span class="text-xs text-green-600 mt-1">Siap diupload</span>
                `;
                label.classList.add('border-green-400', 'bg-green-50');
            }
        }
    </script>
<script>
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