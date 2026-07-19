<?php
session_start();
include '../connection.php';

// 1. CEK LOGIN KLIEN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'klien') {
    header("Location: ../index.php");
    exit;
}

$nama_klien = $_SESSION['name'];
$id_klien = $_SESSION['user_id'];

// --- LOGIKA UTAMA: CARI TAGIHAN PENDING (Active Bill) ---
// Kita cari 1 transaksi terbaru milik klien ini yang statusnya 'pending'
$q_active = mysqli_query($conn, "SELECT * FROM transaksi 
                                 WHERE klien_id = '$id_klien' 
                                 AND status_transaksi = 'pending' 
                                 ORDER BY waktu_transaksi DESC LIMIT 1");

$ada_tagihan = false;
// Variabel default untuk display
$order_id_aktif = "";
$nama_tagihan_aktif = "";
$nominal_aktif = 0;
$id_pengajuan_aktif = 0;

if (mysqli_num_rows($q_active) > 0) {
    $row_active = mysqli_fetch_assoc($q_active);
    $ada_tagihan = true;
    
    $order_id_aktif = $row_active['order_id'];
    $id_pengajuan_aktif = $row_active['id_pengajuan'];
    $nama_tagihan_aktif = $row_active['tipe_pembayaran']; // Contoh: "DP 50%"
    $nominal_aktif = $row_active['gross_amount'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="SB-Mid-client-i-tHW8mrYasckUW5"></script> <script>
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
                    <a href="dashboard_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-pen w-6"></i> Pengajuan
                    </a>
                    <a href="monitoring_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-chart-line w-6"></i> Monitoring
                    </a>
                    <a href="pembayaran_klien.php" class="nav-link actives flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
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
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
                    <h2 class="text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Pembayaran</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Kelola Tagihan & Invoice Proyek</p>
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

            <div class="p-8 max-w-6xl mx-auto space-y-8">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden relative">
                        <div class="h-24 bg-gradient-to-r from-alkasva-blue to-purple-600 relative">
                            <div class="absolute -bottom-10 left-8 w-20 h-20 bg-white rounded-2xl shadow-md flex items-center justify-center text-3xl text-alkasva-blue border-4 border-white">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                        </div>

                        <div class="pt-12 px-8 pb-8">
                            
                            <?php if ($ada_tagihan): ?>
                                <div class="flex justify-between items-start mb-6">
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-800">Tagihan Aktif</h3>
                                        <p class="text-gray-500">Silakan selesaikan pembayaran untuk melanjutkan proyek.</p>
                                    </div>
                                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-xs font-bold shadow-sm animate-pulse">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i> BELUM DIBAYAR
                                    </span>
                                </div>

                                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 mb-6">
                                    <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-4">
                                        <span class="text-gray-600 font-medium">Keterangan</span>
                                        <span class="font-bold text-gray-800"><?php echo htmlspecialchars($nama_tagihan_aktif); ?></span>
                                    </div>
                                    <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-4">
                                        <span class="text-gray-600 font-medium">ID Order (Invoice)</span>
                                        <span class="font-bold text-gray-800 font-mono"><?php echo $order_id_aktif; ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 font-medium">Total Tagihan</span>
                                        <span class="text-2xl font-bold text-alkasva-blue">Rp <?php echo number_format($nominal_aktif, 0, ',', '.'); ?></span>
                                    </div>
                                </div>

                                <button id="pay-button" 
                                        onclick="prosesPembayaran('<?php echo $order_id_aktif; ?>', <?php echo $nominal_aktif; ?>, '<?php echo $nama_tagihan_aktif; ?>', <?php echo $id_pengajuan_aktif; ?>)"
                                        class="w-full bg-gradient-to-r from-alkasva-blue to-purple-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.01] transition transform flex items-center justify-center gap-2 group cursor-pointer">
                                    <span>Bayar Sekarang</span>
                                    <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                                </button>
                                
                                <p class="text-center text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">
                                    <i class="fa-solid fa-lock"></i> Pembayaran Aman & Terverifikasi Otomatis
                                </p>

                            <?php else: ?>
                                <div class="text-center py-8">
                                    <div class="bg-green-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fa-solid fa-check text-green-500 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Tagihan Aktif</h3>
                                    <p class="text-gray-500 text-sm">Terima kasih, Anda tidak memiliki tagihan yang perlu dibayar saat ini.</p>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                    <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100 h-fit">
                        <h4 class="font-bold text-alkasva-blue mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info"></i> Panduan Bayar
                        </h4>
                        <ul class="space-y-4 text-sm text-gray-600">
                            <li class="flex gap-3">
                                <span class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-alkasva-blue font-bold shadow-sm shrink-0">1</span>
                                Klik tombol "Bayar Sekarang".
                            </li>
                            <li class="flex gap-3">
                                <span class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-alkasva-blue font-bold shadow-sm shrink-0">2</span>
                                Pilih metode pembayaran (Transfer Bank, GoPay, ShopeePay, dll).
                            </li>
                            <li class="flex gap-3">
                                <span class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-alkasva-blue font-bold shadow-sm shrink-0">3</span>
                                Selesaikan pembayaran sesuai instruksi di layar.
                            </li>
                            <li class="flex gap-3">
                                <span class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-alkasva-blue font-bold shadow-sm shrink-0">4</span>
                                Status akan otomatis berubah menjadi "LUNAS".
                            </li>
                        </ul>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 border-l-4 border-purple-500 pl-3">Riwayat Transaksi</h3>
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left whitespace-nowrap">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Tanggal</th>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm">ID Order</th>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Keterangan</th>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-right">Nominal</th>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-center">Status</th>
                                        <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                <?php
                                // Query Riwayat: Ambil semua data dari tabel TRANSAKSI milik klien ini
                                $query_hist = "SELECT * FROM transaksi WHERE klien_id = '$id_klien' ORDER BY waktu_transaksi DESC";
                                $result_hist = mysqli_query($conn, $query_hist);

                                if(mysqli_num_rows($result_hist) > 0) {
                                    while($row = mysqli_fetch_assoc($result_hist)) {
                                        
                                        $st = $row['status_transaksi'];
                                        $order_id = $row['order_id'];
                                        
                                        // Badge Status
                                        if($st == 'success') {
                                            $status_badge = '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">LUNAS</span>';
                                        } else if($st == 'pending') {
                                            $status_badge = '<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">PENDING</span>';
                                        } else {
                                            $status_badge = '<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">GAGAL</span>';
                                        }
                                ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-500"><?php echo date('d M Y H:i', strtotime($row['waktu_transaksi'])); ?></td>
                                    <td class="px-6 py-4 text-sm font-mono text-gray-500"><?php echo $order_id; ?></td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800"><?php echo htmlspecialchars($row['tipe_pembayaran']); ?></td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-800 text-right">Rp <?php echo number_format($row['gross_amount'], 0, ',', '.'); ?></td>
                                    <td class="px-6 py-4 text-center"><?php echo $status_badge; ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if($st == 'pending'): ?>
                                            <button onclick="prosesPembayaran('<?php echo $order_id; ?>', <?php echo $row['gross_amount']; ?>, '<?php echo $row['tipe_pembayaran']; ?>', <?php echo $row['id_pengajuan']; ?>)" 
                                                    class="text-xs bg-orange-500 text-white px-3 py-1.5 rounded hover:bg-orange-600 transition shadow-sm font-bold">
                                                Bayar
                                            </button>
                                        <?php elseif($st == 'success'): ?>
                                            <div class="text-green-600 text-xs font-bold flex items-center justify-center gap-1">
                                                <i class="fa-solid fa-check-circle"></i> Selesai
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">Belum ada riwayat transaksi.</td></tr>';
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
        
        <script>
        async function prosesPembayaran(orderId, amount, tipe, idPengajuan) {
            const btn = document.getElementById('pay-button');
            // Jika tombol 'pay-button' ada (berarti klik dari kartu atas), ubah teksnya
            if(btn) {
                btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...';
                btn.disabled = true;
            } else {
                // Jika klik dari tabel bawah, ubah kursor
                document.body.style.cursor = 'wait';
            }

            try {
                // Panggil file token_midtrans.php untuk update/get snap_token
                const response = await fetch('token_midtrans.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    // Kirim ID Order yang sudah ada di database
                    body: JSON.stringify({ 
                        order_id: orderId, 
                        amount: amount, 
                        tipe: tipe,
                        id_pengajuan: idPengajuan
                    })
                });
                const result = await response.json();

                if(btn) { btn.disabled = false; btn.innerHTML = '<span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i>'; }
                document.body.style.cursor = 'default';

                if(result.token) {
                    window.snap.pay(result.token, {
                        onSuccess: function(res){
                            updateStatus(res.order_id, 'success', res.va_numbers ? res.va_numbers[0].va_number : '');
                        },
                        onPending: function(res){
                            updateStatus(res.order_id, 'pending', res.va_numbers ? res.va_numbers[0].va_number : '');
                        },
                        onError: function(res){
                            updateStatus(res.order_id, 'failure', '');
                        },
                        onClose: function(){
                            location.reload();
                        }
                    });
                } else {
                    alert("Gagal token: " + (result.error || "Unknown Error"));
                }
            } catch (error) {
                console.error(error);
                if(btn) { btn.disabled = false; btn.innerHTML = '<span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i>'; }
                document.body.style.cursor = 'default';
                alert("Terjadi kesalahan koneksi.");
            }
        }

        function updateStatus(orderId, status, va) {
            window.location.href = `update_status_transaksi.php?order_id=${orderId}&status=${status}&va=${va}`;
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
    </div>
</body>
</html>