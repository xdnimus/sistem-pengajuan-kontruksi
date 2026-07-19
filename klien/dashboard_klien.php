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

$id_klien_login = $_SESSION['user_id'];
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
        
        <aside id="sidebar" class="w-64 bg-white shadow-xl z-40 hidden md:flex flex-col justify-between absolute md:relative h-full">
            <div>
                <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">
                    <a href="#" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Alkasva Logo" class="h-10 w-auto">
                        <span class="text-lg font-bold text-alkasva-blue">Alkasva</span>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="fa-solid fa-times"></i>
                    </button>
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
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h2 class="text-xl font-bold text-gray-800 md:-ml-15">Dashboard</h2>
                    <p class="hidden md:block text-sm text-gray-500">Welcome to the klien Dashboard, <?php echo htmlspecialchars($nama_klien); ?>!</p>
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
            

                    <?php
                    // --- 1. AMBIL DATA PROYEK & DOKUMEN (LOGIKA DIPINDAH KE ATAS) ---
                    $id_klien = $_SESSION['user_id'];

                    // Ambil Data Proyek Terakhir (Termasuk tanggal_survei & status_pengajuan)
                    $query_proyek = "SELECT id_pengajuan, tanggal_survei, status_pengajuan FROM pengajuan WHERE klien_id = ? ORDER BY id_pengajuan DESC LIMIT 1";
                    $stmt_p = $conn->prepare($query_proyek);
                    $stmt_p->bind_param("i", $id_klien);
                    $stmt_p->execute();
                    $res_p = $stmt_p->get_result();
                    $row_p = $res_p->fetch_assoc();

                    $id_pengajuan_aktif = $row_p['id_pengajuan'] ?? null;
                    $tgl_survei         = $row_p['tanggal_survei'] ?? null; // Bisa NULL
                    
                    // Cek Dokumen (Untuk status desain)
                    $dokumen = null;
                    if ($id_pengajuan_aktif) {
                        $query_doc = "SELECT * FROM dokumen_proyek WHERE id_pengajuan = ? LIMIT 1";
                        $stmt_d = $conn->prepare($query_doc);
                        $stmt_d->bind_param("i", $id_pengajuan_aktif);
                        $stmt_d->execute();
                        $res_d = $stmt_d->get_result();
                        $dokumen = $res_d->fetch_assoc();
                    }
                    ?>

                    <div class="space-y-4">
                        <?php if ($id_pengajuan_aktif): ?>
                        <div class="flex justify-between items-center px-2 mb-2">
                            <span class="text-sm font-bold text-gray-800">ID Pengajuan:</span>
                            <span class="font-mono font-bold text-alkasva-blue bg-blue-50 px-3 py-1 rounded text-sm">
                                #PRJ-<?php echo str_pad($id_pengajuan_aktif, 5, "0", STR_PAD_LEFT); ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <?php
                        // Logika Tampilan Survei
                        if ($tgl_survei) {
                            // Jika tanggal survei ADA (Tidak Null)
                            $survei_bg      = "bg-green-50 border-green-200";
                            $survei_icon    = "fa-circle-check text-green-600";
                            $survei_msg     = "Selesai pada " . date('d M Y', strtotime($tgl_survei));
                            $survei_badge   = "SELESAI";
                            $survei_badge_c = "text-green-600 bg-green-100";
                        } else {
                            // Jika tanggal survei NULL
                            $survei_bg      = "bg-yellow-50 border-yellow-200";
                            $survei_icon    = "fa-clock text-yellow-600";
                            $survei_msg     = "Menunggu jadwal dari admin";
                            $survei_badge   = "PENDING";
                            $survei_badge_c = "text-yellow-600 bg-yellow-100";
                        }
                        ?>
                        <div class="flex items-center justify-between p-4 <?php echo $survei_bg; ?> border rounded-xl shadow-sm transition hover:shadow-md w-full">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-white flex-shrink-0 flex items-center justify-center shadow-sm">
                                    <i class="fa-solid <?php echo $survei_icon; ?> text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">Survei Lokasi</p>
                                    <p class="text-xs text-gray-500 hidden md:block"><?php echo $survei_msg; ?></p>
                                </div>
                            </div>
                            <span class="text-[10px] md:text-xs font-bold <?php echo $survei_badge_c; ?> px-2 md:px-3 py-1 rounded-full tracking-wide whitespace-nowrap flex-shrink-0">
                                <?php echo $survei_badge; ?>
                            </span>
                        </div>

                        <?php
                        // Logika Tampilan Desain
                        if ($dokumen) {
                            // KONDISI 1: Dokumen Ada -> SELESAI
                            $desain_bg      = "bg-green-50 border-green-200";
                            $desain_icon    = "fa-circle-check text-green-600";
                            $desain_msg     = "Desain & RAB Tersedia";
                            $desain_badge   = "SELESAI";
                            $desain_badge_c = "text-green-600 bg-green-100";
                        } elseif ($tgl_survei && !$dokumen) {
                            // KONDISI 2: Survei Sudah, Dokumen Belum -> PROSES
                            $desain_bg      = "bg-blue-50 border-blue-200";
                            $desain_icon    = "fa-pen-ruler text-blue-600";
                            $desain_msg     = "Sedang dalam pengerjaan";
                            $desain_badge   = "PROSES";
                            $desain_badge_c = "text-blue-600 bg-blue-100";
                        } else {
                            // KONDISI 3: Survei Belum -> MENUNGGU
                            $desain_bg      = "bg-gray-50 border-gray-200";
                            $desain_icon    = "fa-lock text-gray-400";
                            $desain_msg     = "Menunggu survei selesai";
                            $desain_badge   = "TERKUNCI";
                            $desain_badge_c = "text-gray-500 bg-gray-200";
                        }
                        ?>

                        <div class="flex items-center justify-between p-4 <?php echo $desain_bg; ?> border rounded-xl shadow-sm transition hover:shadow-md w-full">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-white flex-shrink-0 flex items-center justify-center shadow-sm">
                                    <i class="fa-solid <?php echo $desain_icon; ?> text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">Status Desain</p>
                                    <p class="text-xs text-gray-500 hidden md:block"><?php echo $desain_msg; ?></p>
                                </div>
                            </div>
                            <span class="text-[10px] md:text-xs font-bold <?php echo $desain_badge_c; ?> px-2 md:px-3 py-1 rounded-full tracking-wide whitespace-nowrap flex-shrink-0">
                                <?php echo $desain_badge; ?>
                            </span>
                        </div>

                        <?php
                        // Query Progress (Tetap sama seperti sebelumnya)
                        $query_progress = "SELECT prog.persentase, prog.status_pekerjaan 
                                            FROM progress_proyek prog
                                            JOIN pengajuan p ON prog.id_pengajuan = p.id_pengajuan
                                            WHERE p.klien_id = ? 
                                            ORDER BY prog.id_progress DESC 
                                            LIMIT 1";

                            $stmt_prog = $conn->prepare($query_progress);
                            $stmt_prog->bind_param("i", $id_klien);
                            $stmt_prog->execute();
                            $res_prog = $stmt_prog->get_result();
                            $data_prog = $res_prog->fetch_assoc();

                        $persen = 0;
                        $status_teks = "Belum dimulai";
                        $bg_class = "bg-gray-50 border-gray-200";
                        $icon_color = "text-gray-400";
                        $badge_color = "text-gray-600 bg-gray-100";
                        $badge_label = "PENDING";

                        if ($data_prog) {
                            $persen = (int) $data_prog['persentase'];
                            $status_teks = htmlspecialchars($data_prog['status_pekerjaan']);
                            
                            if ($persen == 100) {
                                $bg_class = "bg-green-50 border-green-200";
                                $icon_color = "text-green-600";
                                $badge_color = "text-green-700 bg-green-100";
                                $badge_label = "SELESAI";
                            } elseif ($persen > 0) {
                                $bg_class = "bg-blue-50 border-blue-200";
                                $icon_color = "text-blue-600";
                                $badge_color = "text-blue-700 bg-blue-100";
                                $badge_label = "ON PROCESS";
                            }
                        }
                        ?>

                        <div class="flex items-center justify-between p-4 <?php echo $bg_class; ?> border rounded-xl shadow-sm transition hover:shadow-md w-full">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="w-10 h-10 rounded-full bg-white flex-shrink-0 flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-chart-line <?php echo $icon_color; ?> text-xl"></i>
                                </div>
                                <div class="w-full mr-4"> 
                                    <p class="font-bold text-gray-800 text-sm">Status Konstruksi</p>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-xs font-bold <?php echo ($persen == 100) ? 'text-green-600' : 'text-blue-600'; ?>">
                                            <?php echo $persen; ?>%
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mb-2 hidden md:block truncate"><?php echo $status_teks; ?></p>
                                    <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full <?php echo ($persen == 100) ? 'bg-green-500' : 'bg-blue-500'; ?> transition-all duration-1000" style="width: <?php echo $persen; ?>%"></div>
                                    </div>
                                </div>
                                <span class="text-[10px] md:text-xs font-bold <?php echo $badge_color; ?> px-2 md:px-3 py-1 rounded-full tracking-wide whitespace-nowrap flex-shrink-0">
                                    <?php echo $badge_label; ?>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <div class="animate-slide-in" style="animation-delay: 0.1s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Laporan Progress Mingguan</h3>

                    <?php
                    // QUERY: Ambil data progress milik klien ini
                    $query_prog = "SELECT prog.*, p.alamat 
                                   FROM progress_proyek prog
                                   JOIN pengajuan p ON prog.id_pengajuan = p.id_pengajuan
                                   WHERE p.klien_id = '$id_klien_login'
                                   ORDER BY prog.id_progress DESC";
                    
                    $result_prog = mysqli_query($conn, $query_prog);

                    if (mysqli_num_rows($result_prog) > 0) {
                        while ($row_prog = mysqli_fetch_assoc($result_prog)) {
                            $minggu = htmlspecialchars($row_prog['minggu_ke']);
                            $tgl_lapor = date('d M Y', strtotime($row_prog['tanggal_laporan']));
                            $status = htmlspecialchars($row_prog['status_pekerjaan']);
                            $persen = (int) $row_prog['persentase'];
                            $file_bukti = htmlspecialchars($row_prog['file_bukti']);
                            
                            // Tentukan Warna Bar berdasarkan persentase
                            $bar_color = 'bg-alkasva-blue';
                            if($persen == 100) $bar_color = 'bg-green-500';
                            elseif($persen < 30) $bar_color = 'bg-yellow-500';
                    ?>

                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 relative overflow-hidden mb-6 group transition hover:-translate-y-1 hover:shadow-xl">
                        
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800"><?php echo $minggu; ?></h3>
                                <p class="text-xs text-gray-500 mt-1 font-mono bg-gray-100 px-2 py-1 rounded inline-block">
                                    <i class="fa-regular fa-calendar mr-1"></i> <?php echo $tgl_lapor; ?>
                                </p>
                            </div>
                            <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold uppercase rounded-full tracking-wide border border-purple-100">
                                Update Terbaru
                            </span>
                        </div>

                        <div class="mb-2 flex justify-between text-sm font-semibold text-gray-600">
                            <span>Status: <span class="text-gray-800 font-normal"><?php echo $status; ?></span></span>
                            <span class="<?php echo ($persen == 100) ? 'text-green-600' : 'text-alkasva-blue'; ?>"><?php echo $persen; ?>% Selesai</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 mb-6 overflow-hidden shadow-inner">
                            <div class="progress-bar-fill <?php echo $bar_color; ?> h-4 rounded-full relative transition-all duration-1000 ease-out" style="width: <?php echo $persen; ?>%;">
                                <div class="absolute inset-0 bg-white/20 animate-[shimmer_2s_infinite]"></div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row md:items-center gap-4 pt-4 border-t border-gray-100 text-sm">
                            <div class="flex flex-col">
                                <span class="text-gray-400 text-xs">Lokasi Proyek</span>
                                <span class="font-bold text-gray-700 text-xs truncate max-w-[200px]"><?php echo $row_prog['alamat']; ?></span>
                            </div>
                            
                            <div class="md:ml-auto">
                                <a href="../uploads/progress/<?php echo $file_bukti; ?>" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition text-xs font-bold shadow-md hover:shadow-lg">
                                    <i class="fa-solid fa-camera"></i> Lihat Bukti Lapangan
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php 
                        } // End While Progress
                    } else { 
                    ?>
                        <div class="bg-purple-50 border border-purple-100 rounded-xl p-8 text-center">
                            <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                                <i class="fa-solid fa-person-digging"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Belum Ada Laporan</h3>
                            <p class="text-gray-600 text-sm mt-2">Tim proyek belum menginput laporan progress mingguan untuk saat ini.</p>
                        </div>
                    <?php } ?>
                </div>

            </div>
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

    <div id="chatBox" class="fixed bottom-24 right-4 md:right-8 z-50 hidden w-80 md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col" style="height: 400px; max-height: 70vh;">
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
