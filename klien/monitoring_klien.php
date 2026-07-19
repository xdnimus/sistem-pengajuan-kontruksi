<?php
session_start();
include '../connection.php';

// Cek Login & Role
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'klien') {
    echo "Akses Ditolak!";
    exit;
}

$nama_klien = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Proyek - CV. Alkasva</title>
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
        
        /* Animasi Progress Bar */
        .progress-bar-fill {
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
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
                    <a href="dashboard_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="pengajuan_klien.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-pen w-6"></i> Pengajuan
                    </a>
                    <a href="monitoring_klien.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors">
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

        <main class="flex-1 overflow-y-auto relative bg-gray-50">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
                    <h2 class="text-xl md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Monitoring Progress</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Pantau perkembangan proyek Anda secara real-time</p>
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

            <h3 class="text-xl font-bold text-gray-800 mt-8 mb-4 border-l-4 border-alkasva-blue pl-3 hidden md:block">Dokumen Proyek Anda</h3>

                <div class="p-8 max-w-5xl mx-auto space-y-8">

                <?php
                // Pastikan koneksi database sudah ada
                // include '../connection.php'; 
                
                $id_klien_login = $_SESSION['user_id']; 
                ?>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 border-l-4 border-alkasva-blue pl-3 flex items-center gap-2">
                        <i class="fa-solid fa-folder-open text-alkasva-blue"></i> Dokumen Proyek
                    </h3>

                  <div class="space-y-4">
    <?php
    // 1. QUERY JOIN TABEL TIM_PROYEK
    // Kita ambil t.nama_tim_proyek lewat LEFT JOIN agar jika id_tim kosong (uploadan admin), query tidak error
    $query_dokumen = "SELECT d.*, 
                             p.alamat, 
                             p.deskripsi_proyek, 
                             t.nama_tim_proyek 
                      FROM dokumen_proyek d
                      JOIN pengajuan p ON d.id_pengajuan = p.id_pengajuan
                      LEFT JOIN tim_proyek t ON d.id_tim = t.id_tim 
                      WHERE p.klien_id = '$id_klien_login'
                      ORDER BY d.uploaded_at DESC";
    
    $result_dokumen = mysqli_query($conn, $query_dokumen);

    if (!$result_dokumen) {
        echo '<div class="p-4 bg-red-100 text-red-700 rounded">Error: ' . mysqli_error($conn) . '</div>';
    } else {
        if (mysqli_num_rows($result_dokumen) > 0) {
            while ($row = mysqli_fetch_assoc($result_dokumen)) {
                $tgl_upload = date('d M Y', strtotime($row['uploaded_at']));
                $lokasi_proyek = htmlspecialchars($row['alamat']);
                
                // 2. LOGIKA PENENTUAN PENGIRIM
                // Cek apakah kolom nama_tim_proyek ada isinya?
                if (!empty($row['nama_tim_proyek'])) {
                    // Jika ada, pakai nama dari tabel tim_proyek
                    $nama_pengirim = htmlspecialchars($row['nama_tim_proyek']);
                } else {
                    // Jika kosong (NULL) atau string kosong, pakai default Admin
                    $nama_pengirim = 'Admin / Tim Teknis';
                }
    ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 relative overflow-hidden hover:shadow-md transition card-hover mb-4 group-card">
                
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Paket Dokumen Teknis</h3>
                        <div class="flex flex-col gap-1 mt-1">
                            <p class="text-xs text-gray-500 font-mono flex items-center">
                                <i class="fa-solid fa-location-dot mr-1.5 w-3 text-center"></i> <?php echo $lokasi_proyek; ?>
                            </p>
                            
                            <p class="text-xs text-alkasva-blue font-medium flex items-center">
                                <i class="fa-solid fa-user-shield mr-1.5 w-3 text-center"></i> 
                                Dikirim oleh: <strong><?php echo $nama_pengirim; ?></strong>
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-3 py-1 bg-blue-50 text-alkasva-blue text-xs font-bold uppercase rounded-full border border-blue-100">
                            PRJ-<?php echo str_pad($row['id_pengajuan'], 4, '0', STR_PAD_LEFT); ?>
                        </span>
                        <span class="text-[10px] text-gray-400"><?php echo $tgl_upload; ?></span>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5 pt-4 border-t border-gray-50">
                    
                    <?php if(!empty($row['file_desain'])): ?>
                    <a href="../uploads/desain/<?php echo $row['file_desain']; ?>" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-alkasva-blue hover:bg-blue-50 transition group">
                        <div class="w-10 h-10 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-lg shadow-sm group-hover:scale-110 transition">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-gray-700 group-hover:text-alkasva-blue transition">File Desain</span>
                            <span class="text-[10px] text-gray-400">Download PDF</span>
                        </div>
                    </a>
                    <?php else: ?>
                        <div class="flex items-center gap-3 p-3 rounded-lg border border-dashed border-gray-300 bg-gray-50 opacity-60 cursor-not-allowed">
                            <div class="w-10 h-10 bg-gray-200 text-gray-400 rounded-full flex items-center justify-center text-lg"><i class="fa-solid fa-file-excel"></i></div>
                            <span class="text-xs font-bold text-gray-400">Desain Kosong</span>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($row['file_rab'])): ?>
                    <a href="../uploads/rab/<?php echo $row['file_rab']; ?>" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-green-600 hover:bg-green-50 transition group">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-lg shadow-sm group-hover:scale-110 transition">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-gray-700 group-hover:text-green-600 transition">File RAB</span>
                            <span class="text-[10px] text-gray-400">Download RAB</span>
                        </div>
                    </a>
                    <?php else: ?>
                        <div class="flex items-center gap-3 p-3 rounded-lg border border-dashed border-gray-300 bg-gray-50 opacity-60 cursor-not-allowed">
                            <div class="w-10 h-10 bg-gray-200 text-gray-400 rounded-full flex items-center justify-center text-lg"><i class="fa-solid fa-file-excel"></i></div>
                            <span class="text-xs font-bold text-gray-400">RAB Kosong</span>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
    <?php 
            } 
        } else { 
            echo '<div class="p-8 text-center text-gray-500 bg-gray-50 rounded-xl border border-gray-200">Belum ada dokumen yang diupload.</div>';
        }
    } 
    ?>
</div>


                <div>
                    <h3 class="text-xl mt-10 font-bold text-gray-800 mb-4 border-l-4 border-purple-600 pl-3 flex items-center gap-2">
                        <i class="fa-solid fa-bars-progress text-purple-600"></i> Laporan Progress Lapangan
                    </h3>

                    
                    <?php
                    // QUERY: Ambil data progress + Nama Pengirim (Tim Proyek)
                    $query_prog = "SELECT prog.*, 
                                        p.alamat, 
                                        COALESCE(t.nama_tim_proyek, 'Admin / Tim Teknis') AS nama_pelapor
                                FROM progress_proyek prog
                                JOIN pengajuan p ON prog.id_pengajuan = p.id_pengajuan
                                LEFT JOIN tim_proyek t ON prog.id_tim = t.id_tim 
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
                            $nama_pelapor = htmlspecialchars($row_prog['nama_pelapor']); // Ambil nama pelapor
                            
                            // Tentukan Warna Bar berdasarkan persentase
                            $bar_color = 'bg-alkasva-blue';
                            if($persen == 100) $bar_color = 'bg-green-500';
                            elseif($persen < 30) $bar_color = 'bg-yellow-500';
                    ?>

                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 relative overflow-hidden mb-6 group transition hover:-translate-y-1 hover:shadow-xl">
                            
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800"><?php echo $minggu; ?></h3>
                                    
                                    <div class="flex flex-col gap-1 mt-1">
                                        <p class="text-xs text-gray-500 font-mono bg-gray-100 px-2 py-1 rounded w-fit">
                                            <i class="fa-regular fa-calendar mr-1"></i> <?php echo $tgl_lapor; ?>
                                        </p>

                                        <p class="text-xs text-alkasva-blue font-medium flex items-center mt-1">
                                            <i class="fa-solid fa-user-pen mr-1.5 w-3 text-center"></i> 
                                            Dilaporkan oleh: <strong><?php echo $nama_pelapor; ?></strong>
                                        </p>
                                    </div>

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
                    <?php 
                    } 
                    ?>
                    
                </div>

            </div>

        </main>
    </div>

    <script>
        // Animasi Progress Bar saat halaman dimuat
        document.addEventListener("DOMContentLoaded", () => {
            const bars = document.querySelectorAll('.progress-bar-fill');
            bars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0'; // Reset ke 0 dulu
                setTimeout(() => {
                    bar.style.width = width; // Animasi ke width asli
                }, 300);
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
</body>
</html>