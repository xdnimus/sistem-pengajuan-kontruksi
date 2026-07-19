<?php
session_start();
include '../connection.php';

// 1. CEK LOGIN ADMIN
// Pastikan session admin diset saat login (misal: $_SESSION['admin_id'])
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$nama_admin = $_SESSION['name'] ?? 'Administrator';

// 2. HITUNG STATISTIK (Disesuaikan dengan tabel Anda)
// Total Proyek
$q_proyek = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan");
$d_proyek = mysqli_fetch_assoc($q_proyek);

// Total Klien (DARI TABEL KLIEN)
$q_klien = mysqli_query($conn, "SELECT COUNT(*) as total FROM klien");
$d_klien = mysqli_fetch_assoc($q_klien);

// Total Pemasukan
$q_duit = mysqli_query($conn, "SELECT SUM(gross_amount) as total FROM transaksi WHERE status_transaksi='success'");
$d_duit = mysqli_fetch_assoc($q_duit);
$total_duit = $d_duit['total'] ?? 0;

// Menunggu Konfirmasi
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
                    <a href="dashboard_admin.php" class="nav-link  flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="survei.php" class="nav-link  flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-calendar-check w-6"></i> Jadwal Survei
                    </a>
                    <a href="verifikasi.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-check-double w-6"></i> Verifikasi
                    </a>
                    <a href="pembayaran_admin.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-credit-card w-6"></i> Pembayaran
                    </a>
                    <a href="laporan.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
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
        <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Verifikasi Pembayaran</h2>
        <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Pantau dan kelola transaksi masuk dari klien.</p>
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

<div class="p-8 space-y-8 animate-slide-in">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl shadow-inner">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase">Total Pemasukan</p>
                <h3 class="text-xl font-extrabold text-gray-800">Rp <?php echo number_format($total_duit, 0, ',', '.'); ?></h3>
            </div>
        </div>
        </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-alkasva-blue"></i> Daftar Transaksi Terbaru
            </h3>
            <button onclick="location.reload()" class="text-xs bg-white border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition font-medium flex items-center gap-2">
                <i class="fa-solid fa-rotate"></i> Refresh Data
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-100 uppercase text-[11px] font-bold tracking-wider">
                        <th class="px-6 py-4">Klien / Order ID</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                    // Ambil semua data transaksi, gabungkan dengan tabel klien untuk mendapatkan nama
                    $q_trx = mysqli_query($conn, "SELECT t.*, k.nama_klien FROM transaksi t JOIN klien k ON t.klien_id = k.klien_id ORDER BY t.waktu_transaksi DESC LIMIT 20");
                    
                    if(mysqli_num_rows($q_trx) > 0) {
                        while($row = mysqli_fetch_assoc($q_trx)) {
                            $is_success = $row['status_transaksi'] == 'success';
                            $is_pending = $row['status_transaksi'] == 'pending';
                            
                            $row_bg = $is_pending ? 'bg-orange-50/30' : 'hover:bg-gray-50';
                    ?>
                    <tr class="<?php echo $row_bg; ?> transition">
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($row['nama_klien']); ?></p>
                            <p class="text-[10px] text-gray-400 font-mono">#<?php echo $row['order_id']; ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-600"><?php echo $row['tipe_pembayaran']; ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-800">Rp <?php echo number_format($row['gross_amount'], 0, ',', '.'); ?></span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">
                            <?php echo date('d/m/Y H:i', strtotime($row['waktu_transaksi'])); ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if($is_success): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold border border-green-200">SUCCESS</span>
                            <?php elseif($is_pending): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-[10px] font-bold border border-yellow-200 animate-pulse">PENDING</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold border border-red-200">FAILED</span>
                            <?php endif; ?>
                        </td>
                        
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">Belum ada transaksi terekam.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk memanggil pengecekan status ke Midtrans secara manual jika webhook telat
    function cekStatusMidtrans(orderId) {
        if(confirm("Lakukan sinkronisasi ulang status transaksi #" + orderId + "?")) {
            // Anda bisa membuat file 'sync_status.php' yang berisi API call ke Midtrans
            window.location.href = `sync_status.php?order_id=${orderId}`;
        }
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