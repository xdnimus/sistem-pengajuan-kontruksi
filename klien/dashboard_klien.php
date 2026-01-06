<?php
session_start();
include '../connection.php';

// PERBAIKAN: Gunakan 'user_id' (bukan 'id')
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'klien') {
    echo "Akses Ditolak! Halaman ini khusus untuk Klien.";
    echo "<br><a href='logout.php'>Logout</a>";
    exit;
}

$nama_klien = $_SESSION['name'];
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
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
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

        .progress-fill { transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1); }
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
                    <a href="dashboard_klien.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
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
                    <h2 class="text-xl font-bold text-gray-800">Dashboard Overview</h2>
                    <p class="text-sm text-gray-500">Welcome to the klien Dashboard, <?php echo htmlspecialchars($nama_klien); ?>!</p>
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

            <div class="p-8">

                <section class="mb-10 animate-slide-in" style="animation-delay: 0.05s;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Status Proyek</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-circle-check text-green-600 text-xl"></i>
                                    <div>
                                        <p class="font-semibold text-gray-800">Survei Lokasi</p>
                                        <p class="text-sm text-gray-600">Selesai pada 15 Nov 2025</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-green-600 bg-green-100 px-3 py-1 rounded-full">SELESAI</span>
                            </div>

                            <?php
                                // 1. Ambil ID Klien dari Session
                                $id_klien = $_SESSION['user_id'];

                                // 2. Cari ID Pengajuan TERBARU milik klien ini
                                // (Kita butuh ID ini karena tabel dokumen_proyek hanya menyimpan id_pengajuan)
                                $query_proyek = "SELECT id_pengajuan FROM pengajuan WHERE klien_id = ? ORDER BY id_pengajuan DESC LIMIT 1";
                                $stmt_p = $conn->prepare($query_proyek);
                                $stmt_p->bind_param("i", $id_klien);
                                $stmt_p->execute();
                                $res_p = $stmt_p->get_result();
                                $row_p = $res_p->fetch_assoc();

                                // Simpan ID Pengajuan (jika ada proyek)
                                $id_pengajuan_aktif = $row_p['id_pengajuan'] ?? null;

                                // 3. Cek Tabel Dokumen berdasarkan id_pengajuan saja
                                $dokumen = null;
                                if ($id_pengajuan_aktif) {
                                    $query_doc = "SELECT * FROM dokumen_proyek WHERE id_pengajuan = ? LIMIT 1";
                                    $stmt_d = $conn->prepare($query_doc);
                                    $stmt_d->bind_param("i", $id_pengajuan_aktif);
                                    $stmt_d->execute();
                                    $res_d = $stmt_d->get_result();
                                    $dokumen = $res_d->fetch_assoc();
                                }

                                // 4. Tentukan Status (Logic Tampilan)
                                // Jika $dokumen ada isinya, berarti 'Selesai'. Jika kosong/null, berarti 'Proses'.
                                $is_finished = ($dokumen !== null); 

                                $status_desain = $is_finished ? 'selesai' : 'proses';
                                $bg_color      = $is_finished ? 'bg-green-50' : 'bg-blue-50';
                                $border_color  = $is_finished ? 'border-green-200' : 'border-blue-200';
                                $icon_color    = $is_finished ? 'text-green-600' : 'text-blue-600';
                                $icon_class    = $is_finished ? 'fa-circle-check' : 'fa-hourglass-half';
                                $keterangan    = $is_finished ? 'Desain & RAB Selesai' : 'Sedang dalam pengerjaan';
                                $status_badge  = $is_finished ? 'SELESAI' : 'PROSES';
                                $status_color  = $is_finished ? 'text-green-600 bg-green-100' : 'text-blue-600 bg-blue-100';
                                ?>

                                <div class="flex items-center justify-between p-4 <?php echo $bg_color; ?> border <?php echo $border_color; ?> rounded-lg shadow-sm transition-all duration-300 hover:shadow-md">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white shadow-sm">
                                            <i class="fa-solid <?php echo $icon_class; ?> <?php echo $icon_color; ?> text-xl"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-800">Status Desain</p>
                                            <p class="text-sm text-gray-600"><?php echo $keterangan; ?></p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold <?php echo $status_color; ?> px-3 py-1.5 rounded-full border border-opacity-20 tracking-wide">
                                        <?php echo $status_badge; ?>
                                    </span>
                                </div>

                                <!-- tampilan status proyek -->
                                <?php
                                // 1. Ambil ID Klien
                                $id_klien = $_SESSION['user_id'];

                                // 2. Query untuk mengambil Progress TERBARU
                                // Kita gabungkan (JOIN) tabel progress_proyek dengan pengajuan
                                // agar bisa difilter berdasarkan klien_id
                                $query_progress = "SELECT prog.persentase, prog.status_pekerjaan 
                                                FROM progress_proyek prog
                                                JOIN pengajuan p ON prog.id_pengajuan = p.id_pengajuan
                                                WHERE p.klien_id = ? 
                                                ORDER BY prog.tanggal_laporan DESC, prog.id_progress DESC 
                                                LIMIT 1";

                                $stmt_prog = $conn->prepare($query_progress);
                                $stmt_prog->bind_param("i", $id_klien);
                                $stmt_prog->execute();
                                $res_prog = $stmt_prog->get_result();
                                $data_prog = $res_prog->fetch_assoc();

                                // 3. Tentukan Variabel Tampilan Default
                                $persen = 0;
                                $status_teks = "Belum dimulai";
                                $bg_class = "bg-gray-50";
                                $border_class = "border-gray-200";
                                $icon_color = "text-gray-400";
                                $badge_color = "text-gray-600 bg-gray-100";
                                $badge_label = "PENDING";

                                // 4. Jika Data Ditemukan, Update Variabel
                                if ($data_prog) {
                                    $persen = (int) $data_prog['persentase'];
                                    $status_teks = htmlspecialchars($data_prog['status_pekerjaan']);

                                    if ($persen == 100) {
                                        // Jika Selesai (100%)
                                        $bg_class = "bg-green-50";
                                        $border_class = "border-green-200";
                                        $icon_color = "text-green-600";
                                        $badge_color = "text-green-700 bg-green-100";
                                        $badge_label = "SELESAI";
                                    } elseif ($persen > 0) {
                                        // Jika Sedang Berjalan (1% - 99%)
                                        $bg_class = "bg-blue-50";
                                        $border_class = "border-blue-200";
                                        $icon_color = "text-blue-600";
                                        $badge_color = "text-blue-700 bg-blue-100";
                                        $badge_label = "ON PROCESS";
                                    }
                                }
                                ?>

                                <div class="flex items-center justify-between p-4 <?php echo $bg_class; ?> border <?php echo $border_class; ?> rounded-lg shadow-sm transition hover:shadow-md w-full">
    
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="w-10 h-10 rounded-full bg-white flex-shrink-0 flex items-center justify-center shadow-sm">
                                        <i class="fa-solid fa-chart-line <?php echo $icon_color; ?> text-xl"></i>
                                    </div>
                                    
                                    <div class="w-full mr-4"> <div class="flex justify-between mb-1">
                                            <p class="font-bold text-gray-800 text-sm">Status Proyek</p>
                                            <span class="text-xs font-bold <?php echo ($persen == 100) ? 'text-green-600' : 'text-blue-600'; ?>">
                                                <?php echo $persen; ?>%
                                            </span>
                                        </div>
                                        
                                        <p class="text-xs text-gray-500 mb-2 truncate"><?php echo $status_teks; ?></p>
                                        
                                        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full <?php echo ($persen == 100) ? 'bg-green-500' : 'bg-blue-500'; ?> transition-all duration-1000" style="width: <?php echo $persen; ?>%"></div>
                                        </div>
                                    </div>
                                </div>

                                <span class="text-xs font-bold <?php echo $badge_color; ?> px-3 py-1 rounded-full tracking-wide flex-shrink-0">
                                    <?php echo $badge_label; ?>
                                </span>
                            </div>

                        </div>
                    </div>
                </section>

                <section class="mb-10 animate-slide-in" style="animation-delay: 0.1s;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                        <div class="flex justify-between items-end mb-6">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Estimasi Penyelesaian Proyek</h3>
                                <p class="text-sm text-gray-500 mt-1">Rumah Tinggal Type 45 - Palembang</p>
                            </div>
                            <span class="text-3xl font-bold text-alkasva-blue">50%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div class="progress-fill bg-gradient-to-r from-alkasva-blue to-blue-500 h-full rounded-full shadow-lg relative" style="width: 0%;" data-width="50">
                                <div class="absolute top-0 left-0 bottom-0 right-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-[shimmer_2s_infinite]"></div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-4 text-sm font-medium text-gray-600">
                            <span>Mulai: 10 Nov 2025</span>
                            <span>Estimasi: 20 Feb 2026</span>
                        </div>
                    </div>
                </section>

                <section style="animation-delay: 0.2s;" class="animate-slide-in">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-gray-700">Proyek Aktif</h2>
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-semibold transition">Lihat Semua →</a>
                    </div>

                    <!-- PROJECT CARD 1 -->
                    <div class="bg-white rounded-lg p-6 card-hover shadow-sm mb-4 border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="text-md font-bold text-gray-800 hover:text-blue-600 cursor-pointer transition">Membangun Pondasi Rumah</h3>
                                <p class="text-xs text-gray-500 mt-1">Lokasi: Jl. Sudirman, Jakarta</p>
                            </div>
                            <span class="text-sm font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-full">78%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden mb-4">
                            <div class="progress-fill bg-gradient-to-r from-green-400 to-green-500 h-full rounded-full" style="width: 0%;" data-width="78"></div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="flex gap-4 text-sm text-gray-600">
                                <span><i class="fa-solid fa-calendar-days mr-1"></i>25 Nov 2025</span>
                                <span><i class="fa-solid fa-user-tie mr-1"></i>Tim A</span>
                            </div>
                            <span class="px-4 py-1 bg-green-500 text-white text-xs font-bold rounded-full hover:bg-green-600 transition">
                                <i class="fa-solid fa-circle-check mr-1"></i> Aktif
                            </span>
                        </div>
                    </div>

                    <!-- PROJECT CARD 2 -->
                    <div class="bg-white rounded-lg p-6 card-hover shadow-sm mb-4 border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="text-md font-bold text-gray-800 hover:text-blue-600 cursor-pointer transition">Renovasi Kantor</h3>
                                <p class="text-xs text-gray-500 mt-1">Lokasi: Gedung Merkuri, Surabaya</p>
                            </div>
                            <span class="text-sm font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-full">45%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden mb-4">
                            <div class="progress-fill bg-gradient-to-r from-yellow-400 to-yellow-500 h-full rounded-full" style="width: 0%;" data-width="45"></div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="flex gap-4 text-sm text-gray-600">
                                <span><i class="fa-solid fa-calendar-days mr-1"></i>10 Des 2025</span>
                                <span><i class="fa-solid fa-user-tie mr-1"></i>Tim B</span>
                            </div>
                            <span class="px-4 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full hover:bg-yellow-600 transition">
                                <i class="fa-solid fa-hourglass-half mr-1"></i> Proses
                            </span>
                        </div>
                    </div>

                    <!-- PROJECT CARD 3 -->
                    <div class="bg-white rounded-lg p-6 card-hover shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="text-md font-bold text-gray-800 hover:text-blue-600 cursor-pointer transition">Pembangunan Mall</h3>
                                <p class="text-xs text-gray-500 mt-1">Lokasi: Pusat Kota, Bandung</p>
                            </div>
                            <span class="text-sm font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-full">20%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden mb-4">
                            <div class="progress-fill bg-gradient-to-r from-blue-400 to-blue-500 h-full rounded-full" style="width: 0%;" data-width="20"></div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="flex gap-4 text-sm text-gray-600">
                                <span><i class="fa-solid fa-calendar-days mr-1"></i>30 Jan 2026</span>
                                <span><i class="fa-solid fa-user-tie mr-1"></i>Tim C</span>
                            </div>
                            <span class="px-4 py-1 bg-blue-500 text-white text-xs font-bold rounded-full hover:bg-blue-600 transition">
                                <i class="fa-solid fa-play-circle mr-1"></i> Dimulai
                            </span>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('nav a').forEach(a => a.classList.remove('active'));
                this.classList.add('active');
            });
        });

        window.addEventListener('load', () => {
            document.querySelectorAll('.progress-fill').forEach(bar => {
                const width = bar.getAttribute('data-width');
                setTimeout(() => {
                    bar.style.width = width + '%';
                }, 100);
            });
        });
    </script>

    <!-- Floating Chat Button -->

    <a href="javascript:void(0)" class="fixed bottom-8 right-8 z-50 group animate-slide-in" style="animation-delay: 0.5s;" onclick="openChatBox()">
        <div class="relative w-16 h-16 bg-gradient-to-r from-alkasva-blue to-purple-600 rounded-full flex items-center justify-center shadow-2xl hover:scale-110 transition-transform duration-300">
            <i class="fa-solid fa-comments text-white text-2xl group-hover:rotate-6 transition-transform"></i>
            <span class="absolute top-0 right-0 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white"></span>
            </span>
        </div>
        <span class="absolute right-full mr-4 top-1/2 -translate-y-1/2 bg-gray-900 text-white text-xs font-medium px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap shadow-lg pointer-events-none">
            Hubungi Admin
            <div class="absolute top-1/2 -right-1 -mt-1 w-2 h-2 bg-gray-900 rotate-45"></div>
        </span>
    </a>

    <div id="chatBox" class="fixed bottom-24 right-8 z-50 hidden w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col" style="height: 500px;">
        <div class="bg-gradient-to-r from-alkasva-blue to-purple-600 text-white p-4 rounded-t-2xl flex justify-between items-center shadow-md">
            <h3 class="font-bold text-lg flex items-center gap-2"><i class="fa-solid fa-headset"></i> Admin Support</h3>
            <button onclick="closeChatBox()" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
            <div class="bg-blue-100 text-gray-800 p-3 rounded-lg rounded-tl-none text-sm max-w-xs shadow-sm border border-blue-200">
                Halo! Ada yang bisa kami bantu terkait proyek Anda?
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 flex gap-2 bg-white rounded-b-2xl">
            <input type="text" id="chatInput" placeholder="Ketik pesan..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue text-sm transition">
            <button onclick="sendMessage()" class="bg-alkasva-blue text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition shadow-md">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        // --- 1. LOGIK NAVIGASI & PROGRESS BAR ---
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Biarkan default behavior
            });
        });

        window.addEventListener('load', () => {
            document.querySelectorAll('.progress-fill').forEach(bar => {
                const width = bar.getAttribute('data-width');
                setTimeout(() => { bar.style.width = width + '%'; }, 100);
            });
        });

        // --- 2. LOGIKA CHAT REAL-TIME ---
        let chatInterval; 

        function openChatBox() {
            document.getElementById('chatBox').classList.remove('hidden');
            loadChat(); // Load pesan saat dibuka
            chatInterval = setInterval(loadChat, 2000); // Auto-refresh setiap 2 detik
        }

        function closeChatBox() {
            document.getElementById('chatBox').classList.add('hidden');
            clearInterval(chatInterval); // Stop auto-refresh biar hemat memori
        }

        // Fungsi Kirim Pesan
        async function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message) {
                try {
                    await fetch('chat/send_chat.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ pesan: message })
                    });

                    input.value = ''; // Kosongkan input
                    loadChat(); // Refresh chat box langsung agar pesan muncul
                    
                } catch (error) {
                    console.error('Error:', error);
                    alert("Gagal mengirim pesan. Pastikan koneksi internet lancar.");
                }
            }
        }

        // Fungsi Ambil Pesan dari Database
        function loadChat() {
            const messagesDiv = document.getElementById('chatMessages');
            
                 fetch('chat/get_chat.php')
                .then(response => response.text())
                .then(data => {
                    // Cek apakah user sedang scroll di bawah (agar tidak loncat saat baca chat lama)
                    const isScrolledToBottom = messagesDiv.scrollHeight - messagesDiv.clientHeight <= messagesDiv.scrollTop + 100;

                    messagesDiv.innerHTML = data;

                    // Jika user di posisi bawah, auto scroll ke pesan baru
                    if (isScrolledToBottom || messagesDiv.scrollTop === 0) {
                        messagesDiv.scrollTop = messagesDiv.scrollHeight;
                    }
                })
                .catch(err => console.error(err));
        }

        // Event Listener untuk Tombol Enter
        document.getElementById('chatInput')?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>
</body>
</html>
