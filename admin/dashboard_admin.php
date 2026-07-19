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
                    <a href="dashboard_admin.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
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
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Dashboard Overview</h2>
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

            <div class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full animate-slide-in">
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-row items-center gap-6 hover:shadow-md transition w-full">
                    <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl shadow-inner shrink-0">
                        <i class="fa-solid fa-building "></i>
                    </div>
                    <div class="text-left">
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Proyek</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo $d_proyek['total']; ?></h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-row items-center gap-6 hover:shadow-md transition w-full">
                    <div class="w-14 h-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-2xl shadow-inner shrink-0">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Klien</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo $d_klien['total']; ?></h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-row items-center gap-6 hover:shadow-md transition w-full">
                    <div class="w-14 h-14 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-2xl shadow-inner shrink-0">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Perlu Tindakan</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo $d_pending['total']; ?></h3>
                    </div>
                </div>

            </div>
        </div>

                <div class="bg-white md:mx-0 mx-8 mb-5 rounded-xl shadow-sm border border-gray-100 overflow-hidden animate-slide-in" style="animation-delay: 0.1s;">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">Proyek Terbaru</h3>
                        <a href="survei.php" class="text-xs text-blue-600 font-bold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500">
                                <tr>
                                    <th class="px-6 py-3">Klien</th>
                                    <th class="px-6 py-3">Lokasi</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                // JOIN KE TABEL KLIEN (Bukan Users)
                                $q_recent = mysqli_query($conn, "SELECT p.*, k.nama_klien FROM pengajuan p JOIN klien k ON p.klien_id = k.klien_id ORDER BY p.created_at DESC LIMIT 5");
                                if(mysqli_num_rows($q_recent) > 0){
                                    while($rp = mysqli_fetch_assoc($q_recent)){
                                        $status_color = ($rp['status_pengajuan'] == 'Pending') ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600';
                                ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-medium text-gray-800"><?php echo htmlspecialchars($rp['nama_klien']); ?></td>
                                    <td class="px-6 py-3 text-gray-500 truncate max-w-[150px]"><?php echo htmlspecialchars($rp['alamat']); ?></td>
                                    <td class="px-6 py-3 text-gray-500"><?php echo date('d M Y', strtotime($rp['created_at'])); ?></td>
                                    <td class="px-6 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $status_color; ?>">
                                            <?php echo $rp['status_pengajuan']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo '<tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada pengajuan proyek.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- box room chat -->
    <button onclick="toggleChatBox()" class="fixed bottom-8 right-8 z-50 group animate-slide-in hover:scale-105 transition-transform duration-300">
        <div class="relative w-16 h-16 bg-gradient-to-r from-alkasva-blue to-purple-600 rounded-full flex items-center justify-center shadow-2xl border-2 border-white">
            <i class="fa-solid fa-comments text-white text-2xl"></i>
            
            <?php 
            // Hitung notifikasi pesan belum dibaca
            $cek_notif = mysqli_query($conn, "SELECT COUNT(*) as total FROM chat WHERE status_baca = 0 AND pengirim = 'klien'");
            $data_notif = mysqli_fetch_assoc($cek_notif);
            if($data_notif['total'] > 0): 
            ?>
            <span class="absolute top-0 right-0 flex h-5 w-5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-5 w-5 bg-red-500 border-2 border-white items-center justify-center text-[10px] text-white font-bold">
                    <?php echo $data_notif['total']; ?>
                </span>
            </span>
            <?php endif; ?>
        </div>
    </button>

    <div id="chatBoxInbox" class="fixed bottom-24 right-8 z-50 hidden w-80 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden animate-slide-in" style="height: 500px;">
        <div class="bg-gradient-to-r from-alkasva-blue to-purple-600 text-white p-4 flex justify-between items-center shadow-md">
            <h3 class="font-bold text-sm flex items-center gap-2">
                <i class="fa-solid fa-inbox"></i> Pesan Masuk
            </h3>
            <button onclick="toggleChatBox()" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto bg-gray-50">
            <?php if(mysqli_num_rows($result_inbox) > 0): ?>
                <ul class="divide-y divide-gray-100">
                    <?php while($chat = mysqli_fetch_assoc($result_inbox)): 
                        $badge_unread = ($chat['belum_dibaca'] > 0) ? '<span class="w-2 h-2 bg-red-500 rounded-full"></span>' : '';
                        $bg_item = ($chat['belum_dibaca'] > 0) ? 'bg-blue-50' : 'bg-white';
                    ?>
                    <li>
                        <a href="javascript:void(0)" onclick="openConversation(<?php echo $chat['klien_id']; ?>, '<?php echo htmlspecialchars($chat['nama_klien']); ?>')" class="block p-4 <?php echo $bg_item; ?> hover:bg-gray-100 transition duration-150 relative">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                                    <?php echo htmlspecialchars($chat['nama_klien']); ?>
                                    <?php echo $badge_unread; ?>
                                </h4>
                                <span class="text-[10px] text-gray-400"><?php echo date('H:i', strtotime($chat['waktu_terbaru'])); ?></span>
                            </div>
                            <p class="text-xs text-gray-500 truncate w-full">
                                <?php echo htmlspecialchars($chat['pesan_terakhir']); ?>
                            </p>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="p-8 text-center text-gray-400">
                    <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fa-regular fa-comment-dots text-2xl text-gray-300"></i>
                    </div>
                    <p class="text-xs">Belum ada pesan masuk.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="p-3 bg-white border-t border-gray-100 text-center">
            <a href="daftar_chat.php" class="text-xs font-bold text-alkasva-blue hover:underline">Lihat Semua Pesan</a>
        </div>
    </div>

    <div id="chatBoxConversation" class="fixed bottom-24 right-8 z-50 hidden w-80 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden animate-slide-in" style="height: 500px;">
        <div class="bg-white p-3 border-b border-gray-200 flex items-center justify-between shadow-sm z-10">
            <div class="flex items-center gap-3">
                <button onclick="backToInbox()" class="text-gray-500 hover:text-alkasva-blue transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <div>
                    <h3 id="chatClientName" class="font-bold text-sm text-gray-800">Nama Klien</h3>
                    <p class="text-[10px] text-green-600 flex items-center gap-1"><i class="fa-solid fa-circle text-[6px]"></i> Online</p>
                </div>
            </div>
            <button onclick="toggleChatBox()" class="text-gray-400 hover:text-red-500 transition">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <div id="adminChatMessages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
            </div>

        <div class="p-3 bg-white border-t border-gray-200 flex gap-2">
            <input type="text" id="adminChatInput" placeholder="Balas pesan..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-alkasva-blue text-sm">
            <button onclick="sendAdminMessage()" class="bg-alkasva-blue text-white px-3 py-2 rounded-lg hover:bg-blue-900 transition">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
// Variabel Global
    let currentKlienId = null;
    let adminChatInterval;

    // 1. Toggle Buka/Tutup Chat Utama
    function toggleChatBox() {
        const inbox = document.getElementById('chatBoxInbox');
        const conv = document.getElementById('chatBoxConversation');
        
        // Jika salah satu terbuka, tutup semua
        if (!inbox.classList.contains('hidden') || !conv.classList.contains('hidden')) {
            inbox.classList.add('hidden');
            conv.classList.add('hidden');
            clearInterval(adminChatInterval); // Stop update realtime
        } else {
            // Jika tertutup, buka inbox default
            inbox.classList.remove('hidden');
        }
    }

    // 2. Buka Percakapan Spesifik (Dari Inbox -> Room)
    function openConversation(id, nama) {
        currentKlienId = id;
        document.getElementById('chatClientName').innerText = nama;

        // Swap View: Sembunyikan Inbox, Tampilkan Room
        document.getElementById('chatBoxInbox').classList.add('hidden');
        document.getElementById('chatBoxConversation').classList.remove('hidden');

        // Load chat pertama kali & set interval
        loadAdminChat();
        adminChatInterval = setInterval(loadAdminChat, 2000);
    }

    // 3. Kembali ke Inbox (Dari Room -> Inbox)
    function backToInbox() {
        currentKlienId = null;
        clearInterval(adminChatInterval); // Stop update room ini

        // Swap View: Sembunyikan Room, Tampilkan Inbox
        document.getElementById('chatBoxConversation').classList.add('hidden');
        document.getElementById('chatBoxInbox').classList.remove('hidden');
    }

    // 4. Fetch Pesan dari Database (AJAX)
    function loadAdminChat() {
        if (!currentKlienId) return;

        const messagesDiv = document.getElementById('adminChatMessages');
        
        // Pastikan file 'get_chat_admin.php' ada di folder admin/chat/
        fetch(`chat/get_chat_admin.php?id=${currentKlienId}`)
            .then(response => response.text())
            .then(data => {
                const isScrolledToBottom = messagesDiv.scrollHeight - messagesDiv.clientHeight <= messagesDiv.scrollTop + 100;
                
                messagesDiv.innerHTML = data;

                if (isScrolledToBottom || messagesDiv.scrollTop === 0) {
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                }
            })
            .catch(err => console.error(err));
    }

    // 5. Kirim Pesan Admin (AJAX)
    async function sendAdminMessage() {
        const input = document.getElementById('adminChatInput');
        const message = input.value.trim();
        
        if (message && currentKlienId) {
            try {
                // Pastikan file 'send_chat_admin.php' ada di folder admin/chat/
                await fetch('chat/send_chat_admin.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ klien_id: currentKlienId, pesan: message })
                });

                input.value = ''; 
                loadAdminChat(); // Refresh langsung
            } catch (error) {
                console.error('Error:', error);
            }
        }
    }

    // Enter Key Listener untuk Admin
    document.getElementById('adminChatInput')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendAdminMessage();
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
</body>
</html>