<?php
session_start();
include '../connection.php';

// Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'klien') {
    header("Location: ../index.php");
    exit;
}

$nama_klien = $_SESSION['name'];
$id_klien = $_SESSION['user_id'];

// --- LOGIKA DATA DUMMY (SEMENTARA) ---
// Nanti ini bisa diganti dengan Query Database "SELECT * FROM tagihan WHERE ..."
// Untuk sekarang kita set manual agar tombol bayar muncul.
$id_pengajuan_aktif = 1; // Contoh ID Proyek
$nama_tagihan = "Pembayaran Uang Muka (DP)";
$jumlah_tagihan = 5000000; // 5 Juta
$status_bayar = "Belum Lunas"; 
// -------------------------------------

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
            data-client-key="SB-Mid-client-i-tHW8mrYasckUW5"></script>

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
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-white shadow-xl z-20 hidden md:flex flex-col justify-between">
            <div>
                <div class="h-20 flex items-center justify-center border-b border-gray-100">
                    <a href="#" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Logo" class="h-10 w-auto">
                        <span class="text-lg hidden md:block">Alkasva</span>
                    </a>
                </div>

                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-pen w-6"></i> Pengajuan
                    </a>
                    <a href="monitoring_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-chart-line w-6"></i> Monitoring
                    </a>
                    <a href="pembayaran_klien.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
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
                <button class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Pembayaran</h2>
                    <p class="text-sm text-gray-500">Kelola Tagihan & Invoice Proyek</p>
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
                                    <span class="text-gray-600 font-medium">Jenis Pembayaran</span>
                                    <span class="font-bold text-gray-800"><?php echo $nama_tagihan; ?></span>
                                </div>
                                <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-4">
                                    <span class="text-gray-600 font-medium">ID Proyek</span>
                                    <span class="font-bold text-gray-800 font-mono">#PRJ-00<?php echo $id_pengajuan_aktif; ?></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 font-medium">Total Tagihan</span>
                                    <span class="text-2xl font-bold text-alkasva-blue">Rp <?php echo number_format($jumlah_tagihan, 0, ',', '.'); ?></span>
                                </div>
                            </div>

                            <button id="pay-button" 
                                    onclick="bayarSekarang(<?php echo $id_pengajuan_aktif; ?>, <?php echo $jumlah_tagihan; ?>, '<?php echo $nama_tagihan; ?>')"
                                    class="w-full bg-gradient-to-r from-alkasva-blue to-purple-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.01] transition transform flex items-center justify-center gap-2 group cursor-pointer">
                                <span>Bayar Sekarang</span>
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                            </button>
                            
                            <p class="text-center text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">
                                <i class="fa-solid fa-lock"></i> Pembayaran Aman & Terverifikasi Otomatis
                            </p>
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
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm">ID Transaksi</th>
                                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Keterangan</th>
                                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-center">Kode Bayar</th> <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Tanggal</th>
                                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-right">Nominal</th>
                                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            <?php
                            $query_trx = "SELECT * FROM transaksi WHERE klien_id = '$id_klien' ORDER BY waktu_transaksi DESC";
                            $result_trx = mysqli_query($conn, $query_trx);

                            if(mysqli_num_rows($result_trx) > 0) {
                                while($row = mysqli_fetch_assoc($result_trx)) {
                                    // Logika Warna Status
                                    if($row['status_transaksi'] == 'success') {
                                        $status_badge = '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">BERHASIL</span>';
                                    } else if($row['status_transaksi'] == 'pending') {
                                        $status_badge = '<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">MENUNGGU</span>';
                                    } else {
                                        $status_badge = '<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">GAGAL</span>';
                                    }

                               // Di dalam loop while ($row = mysqli_fetch_assoc($result_trx))
                                $nomor_va = $row['nomor_va'] ?? ''; 
                                $token_lama = $row['snap_token'] ?? '';
                                $order_id_lama = $row['order_id'];

                                if($row['status_transaksi'] == 'success') {
                                    $display_token = '<div class="flex items-center justify-center text-green-600 gap-1 text-xs font-bold">
                                                        <i class="fa-solid fa-circle-check"></i> LUNAS
                                                    </div>';
                                } else if($row['status_transaksi'] == 'pending') {
                                    if (!empty($nomor_va)) {
                                        // Jika VA sudah ada, tampilkan VA dan tombol copy
                                        $display_token = '
                                            <div class="inline-flex items-center gap-2 bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200 cursor-pointer" 
                                                onclick="copyToClipboard(\'' . $nomor_va . '\')">
                                                <span class="font-mono text-xs text-alkasva-blue font-bold">' . $nomor_va . '</span>
                                                <i class="fa-regular fa-copy text-alkasva-blue text-xs"></i>
                                            </div>';
                                    } else {
                                        // JIKA USER LUPA COPY / BELUM PILIH BANK: Tampilkan tombol Lanjutkan
                                        $display_token = '
                                            <button onclick="lanjutkanPembayaran(\'' . $token_lama . '\', \'' . $order_id_lama . '\')" 
                                                    class="bg-orange-500 text-white text-[10px] px-3 py-1.5 rounded-lg hover:bg-orange-600 transition shadow-sm font-bold flex items-center gap-1 mx-auto">
                                                <i class="fa-solid fa-external-link text-[8px]"></i> Bayar Ulang / Lanjut
                                            </button>';
                                    }
                                } else {
                                    $display_token = '<span class="text-gray-400 text-xs">-</span>';
                                }
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-mono text-gray-500"><?php echo substr($row['order_id'], 0, 10); ?>...</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?php echo $row['tipe_pembayaran']; ?></td>
                                
                                <td class="px-6 py-4 text-center">
                                    <?php echo $display_token; ?>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo date('d M Y H:i', strtotime($row['waktu_transaksi'])); ?></td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800 text-right">Rp <?php echo number_format($row['gross_amount'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4 text-center"><?php echo $status_badge; ?></td>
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
        </main>
        <script>
    // Fungsi Utama: Memulai Pembayaran Baru
    async function bayarSekarang(idPengajuan, jumlahBayar, tipeBayar) {
        const btn = document.getElementById('pay-button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...';
        btn.disabled = true;

        try {
            const response = await fetch('token_midtrans.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ id_pengajuan: idPengajuan, amount: jumlahBayar, tipe: tipeBayar })
            });
            const result = await response.json();

            if(result.token) {
                window.snap.pay(result.token, {
                    onSuccess: function(res){
                        let va = res.va_numbers ? res.va_numbers[0].va_number : '';
                        updateStatusDatabase(res.order_id, 'success', va);
                    },
                    onPending: function(res){
                        let va = res.va_numbers ? res.va_numbers[0].va_number : (res.permata_va_number || '');
                        updateStatusDatabase(res.order_id, 'pending', va);
                    },
                    onError: function(res){
                        updateStatusDatabase(res.order_id, 'failure');
                    },
                    onClose: function(){
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        location.reload();
                    }
                });
            }
        } catch (error) {
            console.error(error);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    // Fungsi Lanjutkan: Untuk Transaksi yang sudah ada di tabel (PENTING!)
    function lanjutkanPembayaran(token, orderId) {
        if (!token) {
            alert("Token tidak ditemukan.");
            return;
        }

        window.snap.pay(token, { // Perbaikan: Gunakan variabel 'token' dari parameter
            onSuccess: function(res) {
                let va = res.va_numbers ? res.va_numbers[0].va_number : '';
                updateStatusDatabase(res.order_id, 'success', va);
            },
            onPending: function(res) {
                let va = res.va_numbers ? res.va_numbers[0].va_number : (res.permata_va_number || '');
                updateStatusDatabase(res.order_id, 'pending', va);
            },
            onError: function(res) {
                updateStatusDatabase(res.order_id, 'failure');
            },
            onClose: function() {
                location.reload();
            }
        });
    }

    // Fungsi Helper: Redirect ke file PHP update
    function updateStatusDatabase(orderId, status, vaNumber = '') {
        window.location.href = `update_status_transaksi.php?order_id=${orderId}&status=${status}&va_number=${vaNumber}`;
    }

    function copyToClipboard(text) {
        if (!text || text === '-') return;
        navigator.clipboard.writeText(text).then(() => {
            alert("Nomor VA Berhasil Disalin!");
        });
    }
</script>
</body>
</html>