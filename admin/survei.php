<?php
session_start();
include '../connection.php';

// 1. CEK LOGIN ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$nama_admin = $_SESSION['name'] ?? 'Admin';

// 2. PROSES SIMPAN JADWAL
if (isset($_POST['simpan_jadwal'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $tgl_survei   = $_POST['tgl_survei'];
    $estimasi     = mysqli_real_escape_string($conn, $_POST['estimasi_budget']); // Ambil data estimasi

    // Update data
    $query_update = "UPDATE pengajuan SET tanggal_survei = '$tgl_survei', status_pengajuan = 'Proses', estimasi_budget = '$estimasi' WHERE id_pengajuan = '$id_pengajuan'";
    
    if (mysqli_query($conn, $query_update)) {
        // Set Session Sukses untuk Popup
        $_SESSION['notif_sukses'] = "Jadwal survei berhasil ditetapkan pada tanggal " . date('d M Y', strtotime($tgl_survei));
        header("Location: survei.php");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "');</script>";
    }
}

// 3. AMBIL DATA PENGAJUAN
// Pastikan melakukan JOIN antara tabel 'pengajuan' (p) dan 'klien' (k)
$query = "SELECT p.*, k.nama_klien, k.no_hp, k.email_klien, p.estimasi_budget
          FROM pengajuan p 
          JOIN klien k ON p.klien_id = k.klien_id 
          ORDER BY p.tanggal_pengajuan DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Survei - Panel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: {
                            blue: '#1a237e', /* Navy Blue khas Alkasva */
                            light: '#e8eaf6',
                            accent: '#3949ab'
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
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c7c7c7; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #1a237e; }

        /* Sidebar Styles (Sama dengan Dashboard Klien tapi konten beda) */
        .nav-link.active {
            background-color: #1a237e;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(26, 35, 126, 0.4);
        }
        .nav-link:not(.active):hover {
            background-color: #e8eaf6;
            color: #1a237e;
        }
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
                    <a href="survei.php" class="nav-link flex active items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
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
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Manajemen Survei</h2>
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

            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-gray-700 border-l-4 border-alkasva-blue pl-3">Daftar Pengajuan Survei</h2>
                    <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded-full shadow-sm">Total: <?php echo mysqli_num_rows($result); ?></span>
                </div>

                <div class="space-y-4">

                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            
                            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 text-lg">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800"><?php echo htmlspecialchars($row['nama_klien']); ?></h4>
                                            <p class="text-sm text-gray-500 flex items-center gap-2">
                                                <i class="fa-solid fa-phone text-xs"></i> <?php echo htmlspecialchars($row['no_hp']); ?>
                                            </p>
                                            <p class="text-sm text-gray-500 flex items-center gap-2">
                                                <i class="fa-solid fa-envelope text-xs"></i> <?php echo htmlspecialchars($row['email_klien']); ?>
                                            </p>
                                        <div class="mt-3 flex items-center gap-2">
                                            <span class="text-sm font-bold text-gray-800 hidden md:block">ID Pengajuan:</span>
                                            <span id="id-pengajuan-<?php echo $row['id_pengajuan']; ?>" class="font-semibold text-alkasva-blue whitespace-nowrap">#PRJ-<?php echo str_pad($row['id_pengajuan'], 5, '0', STR_PAD_LEFT); ?></span>
                                            <button onclick="copyToClipboard('#PRJ-<?php echo str_pad($row['id_pengajuan'], 5, '0', STR_PAD_LEFT); ?>')" class="left md:ml-4 text-xs text-white bg-alkasva-blue hover:bg-blue-900 px-3 py-1.5 rounded transition shadow-sm">
                                                Copy
                                            </button>
                                        </div>

                                        <script>
                                            function copyToClipboard(text) {
                                                navigator.clipboard.writeText(text).then(() => {
                                                    alert('ID Pengajuan berhasil disalin: ' + text);
                                                }).catch(err => {
                                                    alert('Gagal menyalin: ', err);
                                                });
                                            }
                                        </script>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-semibold text-gray-400 block hidden md:block">Diajukan pada</span>
                                        <span class="text-sm font-bold text-alkasva-blue whitespace-nowrap -ml-4 md:ml-0"><?php echo date('d M Y', strtotime($row['tanggal_pengajuan'])); ?></span>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center mb-2 bg-gray-50 p-3 rounded-lg">
                                    <p class="text-gray-600 text-sm flex items-center gap-2 w-3/4 truncate">
                                        <i class="fa-solid fa-location-dot text-red-500"></i>
                                        <?php echo htmlspecialchars($row['alamat']); ?>
                                    </p>
                                    <button onclick="toggleDetail(<?php echo $row['id_pengajuan']; ?>)" class="text-xs font-bold text-alkasva-blue bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-full transition">
                                        Lihat Detail <i class="fa-solid fa-chevron-down ml-1"></i>
                                    </button>
                                </div>

                                <div id="detail-<?php echo $row['id_pengajuan']; ?>" class="hidden mt-4 pt-4 border-t border-gray-100 animate-fade-in">
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <h5 class="text-sm font-bold text-gray-700 mb-2">Deskripsi Proyek</h5>
                                            <p class="text-sm text-gray-600 leading-relaxed mb-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                                <?php echo nl2br(htmlspecialchars($row['deskripsi_proyek'])); ?>
                                            </p>

                                            <h5 class="text-sm font-bold text-gray-700 mb-2">Lampiran File</h5>
                                            <div class="flex gap-3">
                                                <a href="../klien/uploads/<?php echo $row['file_ktp']; ?>" target="_blank" class="flex items-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-semibold hover:bg-red-100 transition">
                                                    <i class="fa-solid fa-file-pdf"></i> KTP
                                                </a>
                                                <a href="../klien/uploads/<?php echo $row['file_lokasi']; ?>" target="_blank" class="flex items-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-semibold hover:bg-red-100 transition">
                                                    <i class="fa-solid fa-file-pdf"></i> Lokasi
                                                </a>
                                            </div>

                                            <h5 class="text-sm font-bold text-gray-700 mb-2 mt-4">Estimasi Budget</h5>
                                            <p class="text-sm text-gray-600 leading-relaxed mb-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                                Rp <?php echo number_format($row['estimasi_budget'], 0, ',', '.'); ?>
                                            </p>
                                        </div>

                                        <div class="bg-alkasva-light/30 p-5 rounded-xl border border-blue-100">
                                            <h5 class="text-sm font-bold text-alkasva-blue mb-3 flex items-center gap-2">
                                                <i class="fa-regular fa-calendar-check"></i> Atur Jadwal Survei
                                            </h5>
                                            
                                            <form method="POST" action="">
                                                <input type="hidden" name="id_pengajuan" value="<?php echo $row['id_pengajuan']; ?>">
                                                
                                                <div class="mb-3">
                                                    <input type="date" name="tgl_survei" 
                                                           value="<?php echo $row['tanggal_survei']; ?>" 
                                                           required
                                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-alkasva-blue text-sm">
                                                </div>
                                                
                                                <button type="submit" name="simpan_jadwal" class="w-full bg-alkasva-blue hover:bg-blue-900 text-white font-bold py-2 rounded-lg text-sm shadow-md transition transform hover:scale-105">
                                                    Simpan Jadwal & Proses
                                                </button>
                                            </form>

                                            <?php if($row['status_pengajuan'] == 'Proses'): ?>
                                                <div class="mt-3 text-center">
                                                    <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                                                        <i class="fa-solid fa-check-circle mr-1"></i> Terjadwal: <?php echo date('d M Y', strtotime($row['tanggal_survei'])); ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                                </div>
                            <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-10 bg-white rounded-xl shadow-sm">
                            <div class="text-gray-300 text-5xl mb-4"><i class="fa-regular fa-folder-open"></i></div>
                            <p class="text-gray-500 italic">Belum ada pengajuan survei baru.</p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </main>
    </div>
<?php if (isset($_SESSION['notif_sukses'])): ?>
        <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity duration-300">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative transform scale-100 transition-transform duration-300 text-center border-t-4 border-green-500">
                
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
                    <i class="fa-solid fa-check text-3xl text-green-600"></i>
                </div>

                <h3 class="text-xl font-bold text-gray-800 mb-2">Berhasil!</h3>
                <p class="text-gray-600 text-sm mb-6">
                    <?php echo $_SESSION['notif_sukses']; ?>
                </p>

                <button onclick="closeModal()" class="w-full bg-alkasva-blue text-white font-bold py-2 rounded-lg hover:bg-blue-900 transition">
                    Tutup
                </button>
            </div>
        </div>

        <?php unset($_SESSION['notif_sukses']); ?>
        
        <script>
            function closeModal() {
                const modal = document.getElementById('successModal');
                modal.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => { modal.style.display = 'none'; }, 300);
            }
        </script>
    <?php endif; ?>

    <script>
        function toggleDetail(id) {
            const detailBox = document.getElementById('detail-' + id);
            if (detailBox.classList.contains('hidden')) {
                detailBox.classList.remove('hidden');
            } else {
                detailBox.classList.add('hidden');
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