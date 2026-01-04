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

    $query_update = "UPDATE pengajuan SET tanggal_survei = '$tgl_survei', status_pengajuan = 'Proses' WHERE id_pengajuan = '$id_pengajuan'";
    
    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Jadwal survei berhasil disimpan!'); window.location='survei.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "');</script>";
    }
}

// 3. AMBIL DATA PENGAJUAN
$query = "SELECT p.*, k.nama_klien, k.email_klien 
          FROM pengajuan p 
          JOIN klien k ON p.klien_id = k.klien_id 
          ORDER BY p.created_at DESC";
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
        
        <aside class="w-64 bg-white shadow-xl z-20 hidden md:flex flex-col justify-between">
            <div>
                <div class="h-20 flex items-center justify-center border-b border-gray-100">
                    <a href="dashboard_admin.php" class="flex items-center gap-2 text-2xl font-bold text-alkasva-blue">
                        <i class="fa-solid fa-shield-halved text-3xl"></i> 
                        <span>Admin Panel</span>
                    </a>
                </div>

                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_admin.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="survei.php" class="nav-link  flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-calendar-check w-6"></i> Jadwal Survei
                    </a>
                    <a href="verifikasi.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-check-double w-6"></i> Verifikasi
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
                <h2 class="text-xl font-bold text-gray-800">Manajemen Survei</h2>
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



                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleDetail(id) {
            const detailBox = document.getElementById('detail-' + id);
            if (detailBox.classList.contains('hidden')) {
                detailBox.classList.remove('hidden');
            } else {
                detailBox.classList.add('hidden');
            }
        }
    </script>
</body>
</html>