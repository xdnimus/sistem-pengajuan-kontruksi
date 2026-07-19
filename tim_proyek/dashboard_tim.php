<?php
session_start();

// --- KONEKSI & LOGIC PHP ---
require_once '../connection.php'; // Pastikan path ini benar sesuai struktur folder Anda

// Cek Login & Role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    // header("Location: ../index.php"); // Uncomment jika sistem login sudah aktif
    // exit;
}

// Default nama session
$nama_tim = $_SESSION['name'] ?? 'Tim Proyek'; 

// --- 1. Query untuk Statistik (Stats Grid) ---
// Hitung Total Pengajuan
$q_total = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM pengajuan");
$total_pengajuan = mysqli_fetch_assoc($q_total)['jumlah'];

// Hitung Sedang Berjalan (Status = 'proses')
$q_proses = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM pengajuan WHERE status_pengajuan = 'proses'");
$sedang_berjalan = mysqli_fetch_assoc($q_proses)['jumlah'];

// Hitung Selesai (Status = 'selesai')
$q_selesai = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM pengajuan WHERE status_pengajuan = 'selesai'");
$selesai = mysqli_fetch_assoc($q_selesai)['jumlah'];

// Hitung Tertunda (Status = 'pending')
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM pengajuan WHERE status_pengajuan = 'pending'");
$tertunda = mysqli_fetch_assoc($q_pending)['jumlah'];

// --- 2. Query untuk Daftar Pengajuan Aktif ---
// Mengambil pengajuan yang statusnya 'proses', diurutkan dari yang terbaru
$q_pengajuan_aktif = mysqli_query($conn, "SELECT * FROM pengajuan WHERE status_pengajuan = 'proses' ORDER BY tanggal_pengajuan DESC LIMIT 3");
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
                        },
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
                    <a href="dashboard_tim.php" class="nav-link active flex items-center px-4 py-3 rounded-xl font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="input_data_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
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
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Dashboard Overview</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Ringkasan aktivitas dan status proyek</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_tim); ?></p>
                        <p class="text-xs text-purple-600 font-medium">Tim Teknis</p>
                    </div>
                   
                </div>
            </header>

            <div class="p-8">
                
                <div class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white rounded-2xl p-8 mb-8 shadow-lg">
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, <?php echo htmlspecialchars($nama_tim); ?>!</h1>
                    <p class="text-alkasva-light">Kelola semua proyek dan laporan Anda dari satu dashboard</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    
                    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-alkasva-blue">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium mb-1">Total Proyek</p>
                                <p class="text-3xl font-bold text-alkasva-blue"><?= $total_pengajuan ?></p>
                            </div>
                            <i class="fa-solid fa-briefcase text-4xl text-alkasva-blue/20"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-alkasva-purple">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium mb-1">Sedang Berjalan</p>
                                <p class="text-3xl font-bold text-alkasva-purple"><?= $sedang_berjalan ?></p>
                            </div>
                            <i class="fa-solid fa-hourglass-start text-4xl text-alkasva-purple/20"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-alkasva-teal">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium mb-1">Selesai</p>
                                <p class="text-3xl font-bold text-alkasva-teal"><?= $selesai ?></p>
                            </div>
                            <i class="fa-solid fa-check-circle text-4xl text-alkasva-teal/20"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-orange-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium mb-1">Tertunda</p>
                                <p class="text-3xl font-bold text-orange-500"><?= $tertunda ?></p>
                            </div>
                            <i class="fa-solid fa-exclamation-circle text-4xl text-orange-500/20"></i>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-alkasva-blue/10 to-alkasva-purple/10 px-6 py-4 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-tasks text-alkasva-blue"></i> Proyek Aktif (Proses)
                            </h3>
                        </div>
                        
                        <div class="p-6 space-y-4">
    <?php 
    // Cek jika ada data pengajuan
    if(mysqli_num_rows($q_pengajuan_aktif) > 0) {
        while($row = mysqli_fetch_assoc($q_pengajuan_aktif)) { 
            
            // 1. Ambil ID Pengajuan
            $id_p = $row['id_pengajuan'];

            // 2. QUERY TAMBAHAN: Ambil data progress terakhir dari tabel progress_proyek
            // Kita ambil 1 data terbaru (ORDER BY id DESC / tanggal DESC)
            $q_prog = mysqli_query($conn, "SELECT * FROM progress_proyek WHERE id_pengajuan = '$id_p' ORDER BY tanggal_laporan DESC LIMIT 1");
            $row_prog = mysqli_fetch_assoc($q_prog);

            // 3. DEFINISIKAN VARIABEL (Dengan nilai default jika belum ada progress)
            if ($row_prog) {
                // Jika ada data progress di database
                $persen = (int) $row_prog['persentase'];
                $file_bukti = htmlspecialchars($row_prog['file_bukti']);
            } else {
                // Jika belum ada laporan progress sama sekali (Default 0)
                $persen = 0;
                $file_bukti = '';
            }

            // FORMAT TANGGAL
            $tgl_pengajuan = date('d M Y', strtotime($row['tanggal_pengajuan']));
            
            // NAMA/DESKRIPSI PROYEK
            $nama_proyek = $row['deskripsi_proyek'] ?? 'Pengajuan ID #' . $row['id_pengajuan'];
            
            // Tentukan Warna Bar berdasarkan persentase
            $bar_color = 'bg-alkasva-blue'; // Default Biru (Normal)
            
            if($persen == 100) {
                $bar_color = 'bg-green-500'; // Hijau jika selesai
            } elseif($persen < 30) {
                $bar_color = 'bg-yellow-500'; // Kuning jika masih awal
            }
    ?>
        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-white">
            <div class="flex justify-between items-start mb-2">
                <h4 class="font-semibold text-gray-800 line-clamp-1" title="<?= htmlspecialchars($nama_proyek) ?>">
                    <?= htmlspecialchars($nama_proyek) ?>
                </h4>
                <span class="<?= str_replace('bg-', 'text-', $bar_color) ?> bg-opacity-10 text-xs font-bold px-3 py-1 rounded-full">
                    <?= $persen ?>%
                </span>
            </div>
            
            <p class="text-sm text-gray-500 mb-3">
                <i class="fa-regular fa-calendar mr-1"></i> <?= $tgl_pengajuan ?>
            </p>
            
            <div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
                <div class="<?= $bar_color ?> h-2.5 rounded-full transition-all duration-500" style="width: <?= $persen ?>%;"></div>
            </div>

            <div class="flex justify-end gap-2 text-xs font-medium">
                <?php if($file_bukti): ?>
                    <a href="../uploads/progress/<?= $file_bukti ?>" target="_blank" class="text-blue-600 hover:underline">
                        <i class="fa-solid fa-image"></i> Lihat Bukti
                    </a>
                <?php endif; ?>
            </div>
        </div>

    <?php 
        } // End While
    } else { 
    ?>
        <div class="text-center py-8 text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <i class="fa-solid fa-folder-open text-4xl mb-2 opacity-50"></i>
            <p>Tidak ada proyek yang sedang berjalan.</p>
        </div>
    <?php } ?>

    <a href="input_data_tim.php" class="block w-full text-center py-3 text-alkasva-blue font-bold hover:bg-alkasva-light rounded-xl transition border border-transparent hover:border-alkasva-blue/20">
        Kelola Proyek <i class="fa-solid fa-arrow-right ml-1"></i>
    </a>
</div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-alkasva-blue/10 to-alkasva-purple/10 px-6 py-4 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-file-lines text-alkasva-purple"></i> Laporan Terbaru
                            </h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-file-pdf text-red-500 text-xl"></i>
                                    <div>
                                        <p class="font-semibold text-gray-800 text-sm">Progress Minggu Ini</p>
                                        <p class="text-xs text-gray-500">Belum ada laporan baru</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrow-right text-gray-300"></i>
                            </div>

                            <a href="laporan_tim.php" class="block w-full text-center py-2 text-alkasva-blue font-semibold hover:bg-alkasva-light rounded-lg transition">
                                Lihat Semua Laporan →
                            </a>
                        </div>
                    </div>

                </div> 
            </div> 
        </main> 
    </div> 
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