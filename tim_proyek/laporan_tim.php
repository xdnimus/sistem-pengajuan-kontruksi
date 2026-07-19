<?php
session_start();
require_once '../connection.php'; // Pastikan path ini benar

// Cek Login & Role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    // header("Location: ../index.php"); // Uncomment jika login aktif
    // exit;
}

$nama_tim = $_SESSION['name'] ?? 'Anggota Tim';

// --- 1. Query Statistik ---
// Total Proyek
$q_total = mysqli_query($conn, "SELECT COUNT(*) as jum FROM pengajuan");
$total_proyek = mysqli_fetch_assoc($q_total)['jum'];

// Selesai
$q_selesai = mysqli_query($conn, "SELECT COUNT(*) as jum FROM pengajuan WHERE status_pengajuan = 'selesai'");
$selesai = mysqli_fetch_assoc($q_selesai)['jum'];

// Sedang Berjalan (Proses)
$q_proses = mysqli_query($conn, "SELECT COUNT(*) as jum FROM pengajuan WHERE status_pengajuan = 'proses'");
$proses = mysqli_fetch_assoc($q_proses)['jum'];

// Tertunda (Pending)
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jum FROM pengajuan WHERE status_pengajuan = 'pending'");
$pending = mysqli_fetch_assoc($q_pending)['jum'];


// --- 2. Query Tabel Laporan (JOIN 3 Tabel) ---
// Kita ambil data pengajuan + nama klien + progress terakhir
// --- 2. Query Tabel Laporan (PERBAIKAN) ---
// Menggunakan teknik JOIN ke ID progress terakhir agar data akurat
$query_laporan = "
    SELECT 
        p.id_pengajuan,
        p.tanggal_pengajuan,
        p.status_pengajuan,
        p.deskripsi_proyek,
        k.nama_klien,
        dok.file_desain,
        dok.file_rab,
        -- Ambil data progress jika ada, jika tidak ada set default 0
        COALESCE(pp.persentase, 0) as persentase,
        COALESCE(pp.minggu_ke, 'Belum Dimulai') as minggu_ke
    FROM pengajuan p
    JOIN klien k ON p.klien_id = k.klien_id
    LEFT JOIN dokumen_proyek dok ON p.id_pengajuan = dok.id_pengajuan
    
    -- Subquery untuk mencari ID Progress TERBARU per proyek
    LEFT JOIN (
        SELECT id_pengajuan, MAX(id_progress) as max_id
        FROM progress_proyek
        GROUP BY id_pengajuan
    ) latest_prog ON p.id_pengajuan = latest_prog.id_pengajuan
    
    -- Join balik ke tabel progress untuk ambil data lengkap berdasarkan ID terbaru tadi
    LEFT JOIN progress_proyek pp ON latest_prog.max_id = pp.id_progress
    
    ORDER BY p.tanggal_pengajuan DESC
";
$result_laporan = mysqli_query($conn, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Proyek - CV. Alkasva</title>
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
                    <a href="input_data_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-pen-to-square w-6"></i> Input Data
                    </a>
                    <a href="laporan_tim.php" class="nav-link active flex items-center px-4 py-3 rounded-xl font-medium transition-colors">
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
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Laporan Proyek</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Rekapitulasi Progress & Dokumen</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_tim); ?></p>
                        <p class="text-xs text-purple-600 font-medium">Tim Teknis</p>
                    </div>
                    
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-7xl mx-auto">
                    
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border-l-4 border-alkasva-purple flex justify-between items-center">
                        <div>
                            <h3 class="text-2xl font-bold text-alkasva-blue mb-1">Laporan Tim Proyek</h3>
                            <p class="text-gray-600 text-sm">Ringkasan data, desain, RAB, dan progress mingguan proyek</p>
                        </div>
                        <div class="hidden md:block">
                            <i class="fa-solid fa-chart-line text-4xl text-alkasva-purple opacity-20"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div class="flex gap-3 w-full md:w-auto">
                            <select id="statusFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-alkasva-purple" onchange="filterTable()">
                                <option value="">Semua Status</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>

                        <script>
                                               
                        function filterTable() {
                            const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();
                            const tableRows = document.querySelectorAll('tbody tr');
                            
                            tableRows.forEach(row => {
                                const statusCell = row.querySelector('td:nth-child(3)');
                                if (!statusCell) return;
                                
                                const rowStatus = statusCell.textContent.trim().toLowerCase();
                                
                                if (selectedStatus === '' || rowStatus.includes(selectedStatus)) {
                                    row.style.display = '';
                                } else {
                                    row.style.display = 'none';
                                }
                            });
                        }
                        </script>

                    <a href="download_laporan.php" class="w-full md:w-auto px-6 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2 shadow-md">
                        <i class="fa-solid fa-download"></i> Download Laporan
                    </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-alkasva-blue">
                            <p class="text-gray-500 text-sm font-medium mb-2">Total Proyek</p>
                            <p class="text-3xl font-bold text-alkasva-blue"><?= $total_proyek ?></p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-green-500">
                            <p class="text-gray-500 text-sm font-medium mb-2">Selesai</p>
                            <p class="text-3xl font-bold text-green-600"><?= $selesai ?></p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-yellow-500">
                            <p class="text-gray-500 text-sm font-medium mb-2">Sedang Berjalan</p>
                            <p class="text-3xl font-bold text-yellow-600"><?= $proses ?></p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-red-500">
                            <p class="text-gray-500 text-sm font-medium mb-2">Tertunda</p>
                            <p class="text-3xl font-bold text-red-600"><?= $pending ?></p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Nama Proyek</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Klien</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Progress</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Tgl Mulai</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold">Dokumen</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php
while($row = mysqli_fetch_assoc($result_laporan)) {
    
    // --- 1. DEFINISIKAN VARIABLE $status (PENTING) ---
    // Pastikan baris ini ada agar error "Undefined variable" hilang
    $status = strtolower($row['status_pengajuan']); 
    $persen = (int) $row['persentase'];

    // --- 2. Tentukan Warna Badge Berdasarkan $status ---
    // Default (Pending)
    $badgeClass = 'bg-yellow-100 text-yellow-800'; 
    $status_text = 'Pending'; // Teks untuk ditampilkan

    if ($status == 'selesai') {
        $badgeClass = 'bg-green-100 text-green-800';
        $status_text = 'Selesai';
        // Trik visual: Jika status selesai tapi progress belum 100, paksa jadi 100
        if($persen < 100) $persen = 100; 
    } 
    elseif ($status == 'proses') {
        $badgeClass = 'bg-blue-100 text-blue-800';
        $status_text = 'Proses';
    }
    elseif ($status == 'ditolak') {
        $badgeClass = 'bg-red-100 text-red-800';
        $status_text = 'Ditolak';
    }

    // --- 3. Tentukan Warna Progress Bar ---
    $barColor = 'bg-blue-500';
    if ($persen == 100) {
        $barColor = 'bg-green-500';
    } elseif ($persen == 0) {
        $barColor = 'bg-gray-300';
    } elseif ($persen < 30) {
        $barColor = 'bg-yellow-500';
    }

    $nama_proyek = $row['deskripsi_proyek'] ?? 'Proyek #' . $row['id_pengajuan'];
?>
    <tr class="hover:bg-gray-50 transition">
        <td class="px-6 py-4 text-sm font-medium text-gray-900">
            <?= htmlspecialchars($nama_proyek) ?>
            <div class="text-xs text-gray-400 mt-1">Minggu ke-<?= htmlspecialchars($row['minggu_ke']) ?></div>
        </td>
        <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row['nama_klien']) ?></td>
        <td class="px-6 py-4">
            <span class="px-3 py-1 text-xs font-semibold rounded-full capitalize <?= $badgeClass ?>">
                <?= htmlspecialchars($status_text) ?>
            </span>
        </td>
        <td class="px-6 py-4">
            <div class="flex items-center gap-2">
                <div class="w-24 bg-gray-200 rounded-full h-2">
                    <div class="<?= $barColor ?> h-2 rounded-full" style="width: <?= $persen ?>%"></div>
                </div>
                <span class="text-xs font-bold text-gray-600"><?= $persen ?>%</span>
            </div>
        </td>
        <td class="px-6 py-4 text-sm text-gray-600"><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></td>
        <td class="px-6 py-4 text-center">
            <div class="flex justify-center gap-2">
                <?php if(!empty($row['file_desain'])): ?>
                    <a href="../uploads/desain/<?= $row['file_desain'] ?>" target="_blank" title="Download Desain" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-lg transition">
                        <i class="fa-solid fa-image"></i>
                    </a>
                <?php endif; ?>
                
                <?php if(!empty($row['file_rab'])): ?>
                    <a href="../uploads/rab/<?= $row['file_rab'] ?>" target="_blank" title="Download RAB" class="text-green-500 hover:text-green-700 bg-green-50 p-2 rounded-lg transition">
                        <i class="fa-solid fa-file-excel"></i>
                    </a>
                <?php endif; ?>

                <?php if(empty($row['file_desain']) && empty($row['file_rab'])): ?>
                    <span class="text-xs text-gray-400 italic">Kosong</span>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php 
}if (mysqli_num_rows($result_laporan) == 0) {
    echo '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic bg-gray-50">Belum ada data proyek.</td></tr>';
}
?>
                                </tbody>
                            </table>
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