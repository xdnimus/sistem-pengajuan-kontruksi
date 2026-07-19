<?php
session_start();
include '../connection.php';

// 1. CEK LOGIN ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$nama_admin = $_SESSION['name'] ?? 'Administrator';
$pesan_sukses = "";
$pesan_error = "";

// --- 2. LOGIKA PROSES (INSERT, UPDATE, DELETE KE TABEL TRANSAKSI) ---

// A. PROSES TAMBAH TAGIHAN (INSERT TRANSAKSI PENDING)
if (isset($_POST['tambah_tagihan'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $keterangan = $_POST['keterangan']; // Masuk ke kolom tipe_pembayaran
    $nominal = preg_replace('/[^0-9]/', '', $_POST['nominal']); // Masuk ke gross_amount

    // Ambil Klien ID dari Pengajuan
    $cek_klien = mysqli_query($conn, "SELECT klien_id FROM pengajuan WHERE id_pengajuan = '$id_pengajuan'");
    $d_klien = mysqli_fetch_assoc($cek_klien);
    $klien_id = $d_klien['klien_id'];

    // Generate Order ID Unik (INV-TIMESTAMP-RANDOM)
    $order_id = "INV-" . time() . rand(100, 999);

    if (!empty($id_pengajuan) && !empty($nominal)) {
        $query = "INSERT INTO transaksi (order_id, id_pengajuan, klien_id, gross_amount, tipe_pembayaran, status_transaksi) 
                  VALUES ('$order_id', '$id_pengajuan', '$klien_id', '$nominal', '$keterangan', 'pending')";
        
        if (mysqli_query($conn, $query)) {
            $pesan_sukses = "Tagihan berhasil dibuat.";
        } else {
            $pesan_error = "Gagal membuat tagihan: " . mysqli_error($conn);
        }
    } else {
        $pesan_error = "Mohon lengkapi semua data.";
    }
}

// B. PROSES UPDATE TAGIHAN
if (isset($_POST['update_tagihan'])) {
    $order_id = $_POST['order_id']; // Primary Key
    $keterangan = $_POST['keterangan'];
    $nominal = preg_replace('/[^0-9]/', '', $_POST['nominal']);

    // Cek dulu apakah statusnya masih pending
    $cek = mysqli_query($conn, "SELECT status_transaksi FROM transaksi WHERE order_id='$order_id'");
    $d_cek = mysqli_fetch_assoc($cek);

    if ($d_cek['status_transaksi'] == 'pending') {
        $query = "UPDATE transaksi SET tipe_pembayaran='$keterangan', gross_amount='$nominal' WHERE order_id='$order_id'";
        if (mysqli_query($conn, $query)) $pesan_sukses = "Tagihan berhasil diperbarui.";
        else $pesan_error = "Gagal update: " . mysqli_error($conn);
    } else {
        $pesan_error = "Tagihan yang sudah dibayar tidak bisa diedit.";
    }
}

// C. PROSES HAPUS TAGIHAN
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    $cek = mysqli_query($conn, "SELECT status_transaksi FROM transaksi WHERE order_id='$id_hapus'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        
        if ($data['status_transaksi'] == 'pending' || $data['status_transaksi'] == 'failure') {
            if (mysqli_query($conn, "DELETE FROM transaksi WHERE order_id='$id_hapus'")) {
                $pesan_sukses = "Tagihan berhasil dihapus.";
            } else {
                $pesan_error = "Gagal hapus: " . mysqli_error($conn);
            }
        } else {
            $pesan_error = "Tagihan yang sudah LUNAS tidak bisa dihapus.";
        }
    } else {
        $pesan_error = "Data transaksi tidak ditemukan.";
    }
}


// 3. AMBIL DATA
// Dropdown Proyek
$q_proyek = mysqli_query($conn, "SELECT p.id_pengajuan, k.nama_klien, p.deskripsi_proyek FROM pengajuan p JOIN klien k ON p.klien_id = k.klien_id WHERE p.status_pengajuan NOT IN ('Pending', 'Ditolak')");

// Tabel Riwayat (Dari Tabel Transaksi)
$q_riwayat = mysqli_query($conn, "SELECT t.*, k.nama_klien, p.deskripsi_proyek 
                                  FROM transaksi t 
                                  JOIN pengajuan p ON t.id_pengajuan = p.id_pengajuan 
                                  JOIN klien k ON t.klien_id = k.klien_id 
                                  ORDER BY t.waktu_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tagihan - Admin Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { alkasva: { blue: '#1a237e', light: '#e8eaf6', accent: '#3949ab' } }, fontFamily: { sans: ['Poppins', 'sans-serif'] } }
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
                    <a href="dashboard_admin.php" class="flex items-center gap-2 text-2xl font-bold text-alkasva-blue">
                        <img src="../img/logo.png" alt="Logo" class="h-8 w-auto"> 
                        <span class="text-sm md:text-xl whitespace-nowrap">Admin Panel</span>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>  
                <nav class="mt-6 px-4 space-y-2">
                    <a href="dashboard_admin.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors"><i class="fa-solid fa-house w-6"></i> Dashboard</a>
                    <a href="survei.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors"><i class="fa-solid fa-calendar-check w-6"></i> Jadwal Survei</a>
                    <a href="verifikasi.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors"><i class="fa-solid fa-check-double w-6"></i> Verifikasi</a>
                    <a href="pembayaran_admin.php" class="nav-link active flex items-center px-4 py-3 rounded-lg font-medium transition-colors"><i class="fa-solid fa-credit-card w-6"></i> Pembayaran & Harga</a>
                    <a href="laporan.php" class="nav-link flex items-center px-4 py-3 rounded-lg font-medium text-gray-600 transition-colors"><i class="fa-solid fa-file-invoice w-6"></i> Laporan</a>
                </nav>
            </div>
            <div class="p-4 border-t border-gray-100">
                <a href="../logout.php" class="flex items-center justify-center w-full py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-red-50 hover:text-red-600 transition duration-300"><i class="fa-solid fa-sign-out-alt mr-2"></i> Log Out</a>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center mb-8">
                <button onclick="toggleSidebar()" class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="absolute left-1/2 transform -translate-x-1/2 md:relative md:left-0 md:transform-none pointer-events-none md:pointer-events-auto">
                    <h2 class="text-lg md:text-xl font-bold text-gray-800 pointer-events-auto whitespace-nowrap">Kelola Tagihan Klien</h2>
                    <p class="text-sm text-gray-500 hidden md:block pointer-events-auto">Buat tagihan baru yang akan muncul di dashboard klien.</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_admin); ?></p>
                        <p class="text-xs text-alkasva-blue font-medium">Administrator</p>
                    </div>
                    <div class="h-10 w-10 bg-alkasva-blue text-white rounded-full flex items-center justify-center text-lg font-bold"><?php echo substr($nama_admin, 0, 1); ?></div>
                </div>
            </header>

            <div class="p-8">

            <?php if ($pesan_sukses): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm relative">
                <p class="font-bold">Sukses!</p>
                <p><?php echo $pesan_sukses; ?></p>
                <button onclick="this.parentElement.style.display='none'" class="absolute top-4 right-4 text-green-700"><i class="fa-solid fa-times"></i></button>
            </div>
            <?php endif; ?>

            <?php if ($pesan_error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm relative">
                <p class="font-bold">Error!</p>
                <p><?php echo $pesan_error; ?></p>
                <button onclick="this.parentElement.style.display='none'" class="absolute top-4 right-4 text-red-700"><i class="fa-solid fa-times"></i></button>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 sticky top-8">
                        <h3 class="font-bold text-lg text-alkasva-blue mb-4 flex items-center gap-2"><i class="fa-solid fa-file-invoice-dollar"></i> Buat Tagihan Baru</h3>
                        <form action="" method="POST" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Proyek / Klien</label>
                                <div class="relative">
                                    <select name="id_pengajuan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-alkasva-blue focus:border-transparent appearance-none">
                                        <option value="">-- Pilih Proyek --</option>
                                        <?php mysqli_data_seek($q_proyek, 0); while($row = mysqli_fetch_assoc($q_proyek)): ?>
                                            <option value="<?php echo $row['id_pengajuan']; ?>"><?php echo htmlspecialchars($row['nama_klien']) . " - " . htmlspecialchars($row['deskripsi_proyek']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700"><i class="fa-solid fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Tipe Pembayaran)</label>
                                <input type="text" name="keterangan" placeholder="Contoh: DP 50%" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-alkasva-blue focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                                <input type="number" name="nominal" placeholder="0" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-alkasva-blue focus:border-transparent font-mono">
                            </div>
                            <button type="submit" name="tambah_tagihan" class="w-full bg-alkasva-blue hover:bg-alkasva-accent text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex justify-center items-center gap-2"><i class="fa-solid fa-paper-plane"></i> Kirim Tagihan</button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                            <h3 class="font-bold  text-gray-800 whitespace-nowrap">Riwayat Tagihan <span class="hidden md:inline">& Transaksi</span> </h3>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full whitespace-nowrap">Real-time</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider whitespace-nowrap">
                                        <th class="p-4 font-semibold">Tanggal</th>
                                        <th class="p-4 font-semibold">Klien / Proyek</th>
                                        <th class="p-4 font-semibold">Keterangan</th>
                                        <th class="p-4 font-semibold text-right">Nominal</th>
                                        <th class="p-4 font-semibold text-center">Status</th>
                                        <th class="p-4 font-semibold text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (mysqli_num_rows($q_riwayat) > 0): ?>
                                        <?php while($bill = mysqli_fetch_assoc($q_riwayat)): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="p-4 text-sm text-gray-500 whitespace-nowrap"><?php echo date('d/m/Y', strtotime($bill['waktu_transaksi'])); ?></td>
                                            <td class="p-4 whitespace-nowrap">
                                                <p class="font-bold text-gray-800 text-sm"><?php echo htmlspecialchars($bill['nama_klien']); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo htmlspecialchars($bill['deskripsi_proyek']); ?></p>
                                                <p class="text-[10px] text-gray-400 font-mono mt-1"><?php echo $bill['order_id']; ?></p>
                                            </td>
                                            <td class="p-4 text-sm text-gray-600 whitespace-nowrap"><?php echo htmlspecialchars($bill['tipe_pembayaran']); ?></td>
                                            <td class="p-4 text-sm font-mono font-bold text-gray-800 text-right whitespace-nowrap">Rp <?php echo number_format($bill['gross_amount'], 0, ',', '.'); ?></td>
                                            <td class="p-4 text-center whitespace-nowrap">
                                                <?php 
                                                    $st = $bill['status_transaksi'];
                                                    if ($st == 'success') {
                                                        $cls = 'bg-green-100 text-green-700 border-green-200';
                                                        $lbl = 'LUNAS';
                                                    } elseif ($st == 'pending') {
                                                        $cls = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                                        $lbl = 'BELUM DIBAYAR';
                                                    } else {
                                                        $cls = 'bg-red-100 text-red-700 border-red-200';
                                                        $lbl = 'GAGAL';
                                                    }
                                                ?>
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold border <?php echo $cls; ?>"><?php echo $lbl; ?></span>
                                            </td>
                                            <td class="p-4 text-center whitespace-nowrap">
                                                <?php if($st == 'pending'): ?>
                                                    <button onclick="openEditModal('<?php echo $bill['order_id']; ?>', '<?php echo $bill['tipe_pembayaran']; ?>', '<?php echo $bill['gross_amount']; ?>')" class="text-gray-400 hover:text-alkasva-blue transition mr-2" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <a href="?hapus=<?php echo $bill['order_id']; ?>" onclick="return confirm('Yakin ingin menghapus tagihan ini?')" class="text-gray-400 hover:text-red-500 transition" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <i class="fa-solid fa-check-circle text-green-500 text-lg"></i>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Belum ada data tagihan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="editModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-96 p-6 transform transition-all scale-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Tagihan</h3>
            <form action="" method="POST">
                <input type="hidden" name="order_id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" id="edit_keterangan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" id="edit_nominal" required class="w-full px-4 py-2 border border-gray-300 rounded-lg font-mono">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" name="update_tagihan" class="px-4 py-2 bg-alkasva-blue text-white rounded-lg hover:bg-blue-900">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, ket, nom) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_keterangan').value = ket;
            document.getElementById('edit_nominal').value = nom;
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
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