<?php
session_start();
include '../connection.php';

// 1. CEK LOGIN ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$nama_admin = $_SESSION['name'] ?? 'Administrator';

// --- LOGIKA FILTER TANGGAL ---
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

// Buat kondisi tambahan untuk SQL
$filter_sql = "";
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    // Kita gunakan DATE() agar jam/menit diabaikan, fokus ke tanggal saja
    $filter_sql = " AND DATE(t.waktu_transaksi) BETWEEN '$tgl_awal' AND '$tgl_akhir' ";
}

// 2. HITUNG STATISTIK

// Total Proyek (Tetap)
$q_proyek = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan");
$d_proyek = mysqli_fetch_assoc($q_proyek);

// Total Klien (Tetap)
$q_klien = mysqli_query($conn, "SELECT COUNT(*) as total FROM klien");
$d_klien = mysqli_fetch_assoc($q_klien);

// -----------------------------------------------------------
// PERBAIKAN DI SINI (Memasukkan $filter_sql)
// -----------------------------------------------------------
// Kita beri alias 't' pada tabel transaksi agar cocok dengan $filter_sql
$q_duit = mysqli_query($conn, "SELECT SUM(gross_amount) as total 
                               FROM transaksi t 
                               WHERE t.status_transaksi='success' 
                               $filter_sql"); 

$d_duit = mysqli_fetch_assoc($q_duit);
$total_duit = $d_duit['total'] ?? 0;

// Menunggu Konfirmasi (Tetap)
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan WHERE status_pengajuan='Pending'");
$d_pending = mysqli_fetch_assoc($q_pending);



// 3. AMBIL DATA MINI INBOX (Disesuaikan dengan tabel KLIEN)
// Mengambil 5 klien terakhir yang mengirim pesan
$query_inbox = "SELECT c.klien_id, k.nama_klien, MAX(c.waktu) as waktu_terbaru,
                (SELECT pesan FROM chat WHERE klien_id = c.klien_id ORDER BY waktu DESC LIMIT 1) as pesan_terakhir,
                (SELECT COUNT(*) FROM chat WHERE klien_id = c.klien_id AND status_baca = 0 AND pengirim = 'klien') as belum_dibaca
                FROM chat c
                JOIN klien k ON c.klien_id = k.klien_id
                GROUP BY c.klien_id
                ORDER BY waktu_terbaru DESC LIMIT 5";
$result_inbox = mysqli_query($conn, $query_inbox);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: { blue: '#1a237e', light: '#e8eaf6', accent: '#3949ab' }
                    },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        .nav-link.active { background-color: #1a237e; color: white; box-shadow: 0 4px 6px -1px rgba(26, 35, 126, 0.4); }
        .nav-link:not(.active):hover { background-color: #e8eaf6; color: #1a237e; }
        .animate-slide-in { animation: slideIn 0.5s ease-out forwards; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-64 bg-white shadow-xl z-40 hidden md:flex flex-col justify-between absolute md:relative h-full">
            <div>
                <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">
                    <a href="dashboard_admin.php" class="flex items-center gap-2 text-2xl font-bold text-alkasva-blue">
                        <img src="../img/logo.png" alt="Logo" class="h-8 w-auto"> 
                        <span class="text-sm md:text-xl whitespace-nowrap">Admin Panel</span>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_admin.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="survei.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-calendar-check w-6"></i> Jadwal Survei
                    </a>
                    <a href="verifikasi.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-check-double w-6"></i> Verifikasi
                    </a>
                    <a href="pembayaran_admin.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-credit-card w-6"></i> Pembayaran
                    </a>
                    <a href="laporan.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-invoice w-6"></i> Laporan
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
        <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
        <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
            <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Laporan Keuangan <span class="hidden md:inline">& Proyek</span> </h2>
            <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Rekapitulasi aktivitas bisnis CV. Alkasva</p>
        </div>
        <div class="flex items-center gap-4">
        <div class="text-right hidden md:block">
            <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_admin); ?></p>
            <p class="text-xs text-alkasva-blue font-medium">Administrator</p>
        </div>
        <div class="w-10 h-10 bg-alkasva-blue text-white rounded-full flex items-center justify-center font-bold text-lg shadow-md">
            <?php echo strtoupper(substr($nama_admin, 0, 1)); ?>
        </div>
    </div>
       
    </header>

    <div class="p-8 max-w-7xl mx-auto space-y-8 animate-slide-in">
        
        <form method="GET" action="" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-wrap items-center justify-between gap-4 no-print">
            
            <div class="flex items-center gap-4">
                <div class="flex flex-col">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>" required 
                           class="border-gray-200 rounded-lg text-sm focus:ring-alkasva-blue focus:border-alkasva-blue">
                </div>
                <div class="flex flex-col">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" required 
                           class="border-gray-200 rounded-lg text-sm focus:ring-alkasva-blue focus:border-alkasva-blue">
                </div>
            </div>

            <div class="flex gap-2">
                <?php if(!empty($tgl_awal)): ?>
                    <a href="laporan.php" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg hover:bg-gray-200 transition font-bold text-sm flex items-center justify-center">
                        Reset
                    </a>
                <?php endif; ?>

                <button type="submit" class="bg-alkasva-blue text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition font-bold text-sm h-fit shadow-md">
                    Filter Data
                </button>
            </div>

        </form>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl border-l-4 border-green-500 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Pendapatan</p>
                <h3 class="text-2xl font-black text-gray-800 mt-1">Rp <?php echo number_format($total_duit, 0, ',', '.'); ?></h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-blue-500 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Proyek</p>
                <h3 class="text-2xl font-black text-gray-800 mt-1"><?php echo $d_proyek['total']; ?> <span class="text-sm font-normal text-gray-400">Proyek</span></h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-purple-500 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Klien Aktif</p>
                <h3 class="text-2xl font-black text-gray-800 mt-1"><?php echo $d_klien['total']; ?> <span class="text-sm font-normal text-gray-400">Orang</span></h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-orange-500 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Rata-rata Transaksi</p>
                <?php 
                    $avg = ($d_proyek['total'] > 0) ? $total_duit / $d_proyek['total'] : 0;
                ?>
                <h3 class="text-2xl font-black text-gray-800 mt-1">Rp <?php echo number_format($avg, 0, ',', '.'); ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-black text-gray-800 text-lg text-sm whitespace-nowrap text-sm md:text-xl">Rincian Transaksi </h3>
                <span class="text-xs text-gray-400 font-medium whitespace-nowrap"><?php echo date('d M Y, H:i'); ?></span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50">
                        <tr class="text-gray-400 text-[11px] uppercase font-bold tracking-widest border-b border-gray-100">
                            <th class="px-8 py-4">ID Transaksi</th>
                            <th class="px-8 py-4">Klien</th>
                            <th class="px-8 py-4">Keterangan</th>
                            <th class="px-8 py-4">Tanggal</th>
                            <th class="px-8 py-4 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    <?php
                    // QUERY 2: DATA TABEL (Mengikuti Filter)
                    $query_tabel = "SELECT t.*, k.nama_klien 
                                    FROM transaksi t 
                                    JOIN klien k ON t.klien_id = k.klien_id 
                                    WHERE t.status_transaksi = 'success' 
                                    $filter_sql  
                                    ORDER BY t.waktu_transaksi DESC";
                    
                    $q_laporan = mysqli_query($conn, $query_tabel);
                    
                    if(mysqli_num_rows($q_laporan) > 0) {
                        while($row = mysqli_fetch_assoc($q_laporan)) {
                    ?>
                    
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="5" class="px-8 py-12 text-center text-gray-400 italic font-medium">Tidak ada data pada periode tanggal tersebut.</td></tr>';
                    }
                    ?>
                <tbody class="divide-y divide-gray-100">
    <?php
    // QUERY DATA TABEL (Sudah benar mengikuti filter)
    $query_tabel = "SELECT t.*, k.nama_klien 
                    FROM transaksi t 
                    JOIN klien k ON t.klien_id = k.klien_id 
                    WHERE t.status_transaksi = 'success' 
                    $filter_sql  
                    ORDER BY t.waktu_transaksi DESC";
    
    $q_laporan = mysqli_query($conn, $query_tabel);
    
    if(mysqli_num_rows($q_laporan) > 0) {
        while($row = mysqli_fetch_assoc($q_laporan)) {
    ?>
        <tr class="hover:bg-gray-50 transition">
            <td class="px-8 py-4 font-medium text-gray-700">#<?php echo $row['order_id']; ?></td>
            <td class="px-8 py-4 text-gray-600"><?php echo htmlspecialchars($row['nama_klien']); ?></td>
            <td class="px-8 py-4 text-gray-500 text-sm"><?php echo htmlspecialchars($row['keterangan'] ?? 'Pembayaran Proyek'); ?></td>
            <td class="px-8 py-4 text-gray-500 text-sm">
                <?php echo date('d/m/Y', strtotime($row['waktu_transaksi'])); ?>
            </td>
            <td class="px-8 py-4 text-right font-bold text-gray-800">
                Rp <?php echo number_format($row['gross_amount'], 0, ',', '.'); ?>
            </td>
        </tr>
    <?php 
        } // Penutup while
    } else {
        echo '<tr><td colspan="5" class="px-8 py-12 text-center text-gray-400 italic font-medium">Tidak ada data pada periode tanggal tersebut.</td></tr>';
    }
    ?>
</tbody>
            </div>
        </div>
        <div class="flex justify-center md:justify-start mt-6 w-full ">
            <a href="cetak_laporan_admin.php" target="_blank" class="flex items-center justify-center gap-2 bg-alkasva-blue text-white px-6 py-3 md:-ml-8 rounded-lg hover:bg-blue-900 transition shadow-md font-medium text-sm cursor-pointer w-full md:w-auto">
                <i class="fa-solid fa-file-pdf"></i> Cetak Laporan
            </a>
        </div>
    </div>
</main>

<style>
    @media print {
        .no-print, aside, header button, .nav-link { display: none !important; }
        main { margin: 0 !important; padding: 0 !important; }
        .bg-gray-50 { background-color: white !important; }
        .shadow-sm, .shadow-md { shadow: none !important; border: 1px solid #eee !important; }
        body { font-size: 12pt; }
    }
</style>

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